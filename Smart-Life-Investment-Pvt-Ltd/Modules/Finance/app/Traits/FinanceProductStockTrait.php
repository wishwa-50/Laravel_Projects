<?php

namespace Modules\Finance\app\Traits;

use Illuminate\Support\Facades\Auth;
use Modules\Finance\app\Models\FinanceGlTransaction;
use Modules\Finance\app\Models\FinanceProductStock;
use Modules\Finance\app\Models\FinanceProductStockHistory;

trait FinanceProductStockTrait
{
    public function productStock($gl_id, $branch_id, $supplier_id, $product_id, $cost_price, $selling_price, $qty, $add, $type, $type_id)
    {
        try {
            $total_stock = FinanceProductStock::where('gl_id', $gl_id)
                ->where('product_id', $product_id)
                ->when($branch_id, fn($q) => $q->where('branch_id', $branch_id))
                ->when($supplier_id, fn($q) => $q->where('supplier_id', $supplier_id))
                ->sum('remaining_qty');

            if ($add === 'add') {
                $product_stock = FinanceProductStock::where('gl_id', $gl_id)
                    ->where('product_id', $product_id)
                    ->when($branch_id, fn($q) => $q->where('branch_id', $branch_id))
                    ->when($supplier_id, fn($q) => $q->where('supplier_id', $supplier_id))
                    ->first();

                if ($product_stock) {
                    $product_stock->increment('remaining_qty', $qty);
                } else if (in_array($type, [1, 3])) {
                    $product_stock = FinanceProductStock::create([
                        'branch_id'      => $branch_id,
                        'supplier_id'    => $supplier_id,
                        'gl_id'          => $gl_id,
                        'product_id'     => $product_id,
                        'cost_price'     => $cost_price,
                        'selling_price'  => $selling_price,
                        'type_id'        => $type_id,
                        'remaining_qty'  => $qty,
                    ]);
                } else {
                    return 'Stock not found.';
                }

                return $this->productStockHistory(
                    $product_stock->id, $gl_id, $branch_id, $supplier_id, 
                    $product_id, $type, $type_id, $product_stock->remaining_qty, $add, $qty
                ) ? true : 'Error in stock history update.';
            }

            if ($total_stock < $qty) {
                return 'Insufficient stock to deduct the requested quantity.';
            }

            $stocks = FinanceProductStock::where('gl_id', $gl_id)
                ->where('product_id', $product_id)
                ->when($branch_id, fn($q) => $q->where('branch_id', $branch_id))
                ->orderBy('remaining_qty', 'desc') 
                ->get();

            $remainingQtyToDeduct = $qty;
            foreach ($stocks as $stock) {
                if ($remainingQtyToDeduct <= 0) {
                    break;
                }

                $deduct = min($stock->remaining_qty, $remainingQtyToDeduct);
                $stock->decrement('remaining_qty', $deduct);
                $remainingQtyToDeduct -= $deduct;

                $historyResult = $this->productStockHistory(
                    $stock->id, $gl_id, $branch_id, $supplier_id, 
                    $product_id, $type, $type_id, $stock->remaining_qty, $add, $deduct
                );

                if ($historyResult !== true) {
                    return 'Error in stock history update.';
                }
            }

            return true;
        } catch (\Throwable $th) {
            \Log::error('Product Stock Error: ' . $th->getMessage());
            return 'An error occurred while updating product stock.';
        }
    }

    public function productStockHistory($id, $gl_id, $branch_id, $supplier_id, $product_id, $type, $type_id, $remaining_qty, $add, $qty)
    {
        try {
            FinanceProductStockHistory::create([
                'product_stock_id' => $id,
                'gl_id' => $gl_id,
                'branch_id' => $branch_id,
                'supplier_id' => $supplier_id,
                'type' => $type,
                'type_id' => $type_id,
                'product_id' => $product_id,
                'qty' => $add == 'add' ? $qty : -$qty,
                'remaining_qty' => $remaining_qty,
                'update_by' => Auth::user()->id,
            ]);
        } catch (\Throwable $th) {
            \Log::error($th->getMessage());
            return 'An error occurred while creating product stock history.';
        }

        return true;
    }
}
