<?php

namespace App\Services\Api\V1;

use App\Models\CashCollection;
use App\Models\CashierDelimitation;


use App\Models\CashierHasUser;
use App\Models\CashRegister;
use App\Services\FilterService\QueryFilter;
use App\Traits\GetCollectionSummary;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Hash;


class CashierDelimitationService
{
    use GetCollectionSummary;
    public function filter(array $filter): Collection
    {
        try {
            $filters = [
                ['field' => 'name', 'operator' => 'like', 'type' => 'or', 'value' => $filter['name'] ?? null],
            ];

            $query = CashierDelimitation::query();
            $cashierDelimitationService = new QueryFilter();
            $cashierDelimitations = $cashierDelimitationService->apply($query, $filters)->get();

            return $cashierDelimitations;
        } catch (\Throwable $th) {
            Log::error('cashierDelimitations filter failed', ['error' => $th]);
            throw $th;
        }
    }

    public function create(array $data)
    {

        try {
            $cash_register = CashRegister::where('user_id', auth()->user()->id)->latest('id')->first();

            if ($cash_register->status == 1) {
                $input = [
                    'cash_register_id' => $cash_register->id,
                    'installment_payments' => $data['installment_payments'],
                    'full_payments' => $data['full_payments'],
                    'total_cash_in_hand' => $data['total_cash_in_hand'],
                    'excess_cash' => $data['excess_cash'],
                ];
                $collection_data = CashCollection::create($input);
                foreach ($data['value'] as $index => $value) {
                    $input2 = [
                        'cash_collection_id' => $collection_data->id,
                        'count' => $data['count'][$index],
                        'type' => $data['type'][$index],
                        'value' => $data['value'][$index],
                        'cash_blance' => $data['count'][$index] * $data['value'][$index]
                    ];
                    $cashierDelimitation = CashierDelimitation::create($input2);
                }
            } else {
                return 1;
            }

            $cash_register->update([
                'status' => '0',
                'closing_blance' => $data['total_cash_in_hand'],
                'cheque_closing_balance' => floatval(str_replace(',', '', $data['total_cheque_in_hand']))
            ]);
            $cashier_user = CashierHasUser::where('user_id', auth()->user()->id)
                ->where('cashier_id', $cash_register->cashier_id)
                ->first();

            if ($cashier_user) {
                $cashier_user->update(['status' => 'inactive']);
            }

            return $cashierDelimitation;
        } catch (\Throwable $th) {
            Log::error('CashierDelimitation creation failed', ['error' => $th]);
            throw $th;
        }
    }

    public function update(CashierDelimitation $cashierDelimitation, array $data): CashierDelimitation
    {
        try {

            $cashierDelimitation->update($data);
            $cashierDelimitation = CashierDelimitation::find($cashierDelimitation->id);

            return $cashierDelimitation;
        } catch (\Throwable $th) {
            Log::error('CashierDelimitation update failed', ['error' => $th]);
            throw $th;
        }
    }
    public function delete(CashierDelimitation $cashierDelimitation): bool
    {
        try {
            return $cashierDelimitation->delete();
        } catch (\Throwable $th) {
            Log::error('CashierDelimitation deletion failed', ['error' => $th]);
            throw $th;
        }
    }

    public function get_collection_data(array $data)
    {
        $startDate = Carbon::parse($data['date'])->startOfDay();
        $endDate = Carbon::parse($data['date'])->endOfDay();

        $user_id = $data['user_id'] ?? auth()->user()->id;

        $cash_register = CashRegister::where('user_id', $user_id)
            ->where('status', '1')
            ->latest('id')
            ->first();

        if (!$cash_register) {
            return 1;
        }

        // Get collection summary
        $collection_data = $this->get_collection_summary($startDate, $endDate, $cash_register->id, $user_id);

        // Opening balances
        $opening_cash_balance = $this->opening_balance('cash', $user_id);
        $opening_cheque_balance = $this->opening_balance('cheque', $user_id);

        // Total collections (installment + full payments)
        $total_cash_collection = $collection_data['installment_payments']['cash'] + $collection_data['full_payments']['cash'];
        $total_cheque_collection = $collection_data['installment_payments']['cheque'] + $collection_data['full_payments']['cheque'];
        $total_transfer_collection = $collection_data['installment_payments']['transfer'] + $collection_data['full_payments']['transfer'];

        // Other totals
        $total_cashier_top_up = $this->total_cashier_topup($startDate, $endDate, $cash_register->cashier_id, $cash_register->id, $user_id);
        $total_cash_banked = $this->cash_bank($startDate, $endDate, $cash_register->id, $user_id);
        $total_cash_in_hand = $total_cash_collection - $total_cash_banked;

        $total_cheques_banked = $this->total_cheques_banked($startDate, $endDate, $cash_register->id, $user_id);
        $total_cheque_in_hand = $opening_cheque_balance - $total_cheques_banked;

        $installment_payments = $collection_data['installment_payments']['cash'] + $collection_data['installment_payments']['cheque'] + $collection_data['installment_payments']['transfer'];
        $full_payments = $collection_data['full_payments']['cash'] + $collection_data['full_payments']['cheque'] + $collection_data['full_payments']['transfer'];

        // Prepare response data
        $data = [
            'opening_cash_balance' => number_format($opening_cash_balance, 2, '.', ','),
            'total_cash_collection' => number_format($total_cash_collection, 2, '.', ','),
            'total_cheque_collection' => number_format($total_cheque_collection, 2, '.', ','),
            'total_transfer_collection' => number_format($total_transfer_collection, 2, '.', ','),
            'total_cashier_top_up' => number_format($total_cashier_top_up, 2, '.', ','),
            'total_cash_banked' => number_format($total_cash_banked, 2, '.', ','),
            'total_cash_in_hand' => number_format($total_cash_in_hand, 2, '.', ','),
            'total_cash_in_hand_with_open_balance' => number_format(($total_cashier_top_up + $total_cash_in_hand + $opening_cash_balance), 2, '.', ','),
            'total_cheques_banked' => number_format($total_cheques_banked, 2, '.', ','),
            'total_cheque_in_hand' => number_format($total_cheque_in_hand, 2, '.', ','),
            'opening_cheque_balance' => number_format($opening_cheque_balance, 2, '.', ','),
            'installment_payments' => number_format($installment_payments, 2, '.', ','),
            'full_payments' => number_format($full_payments, 2, '.', ','),
        ];

        return response()->json($data);
    }

}
