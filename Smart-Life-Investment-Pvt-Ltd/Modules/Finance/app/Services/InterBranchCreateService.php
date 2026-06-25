<?php

namespace Modules\Finance\app\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceBranchToBranchGlAccount;
use Modules\Finance\app\Models\FinanceCategory;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceMainCategory;
use Modules\Finance\app\Models\FinanceSubCategory;

class InterBranchCreateService
{
    /**
     * Create Inter Branch GL Account
     *
     * @param string $branch_id Created branch_id
     * @return \Illuminate\Http\Response
     */
    public function create(string $branch_id)
    {
        DB::beginTransaction();
        try {
            $created_branch = Branch::find($branch_id);
            if (!$created_branch) {
                return response()->json(['message' => 'Branch not found', 'status' => false], 404);
            }

            $categoryData = $this->getOrCreateInterBranchCategory();
            $other_branches = Branch::whereNot('id', $branch_id)->get();

            foreach ($other_branches as $other_branch) {
                $this->createBranchAccounts($created_branch, $other_branch, $categoryData);
                $this->createBranchAccounts($other_branch, $created_branch, $categoryData);
            }

            DB::commit();
            return response()->json(['message' => 'Successfully Created Chart of Accounts', 'status' => true]);
        } catch (\Throwable $th) {
            DB::rollBack();
            \Log::error('Inter Branch Creation Failed: ' . $th->getMessage());
            return response()->json(['message' => $th->getMessage(), 'status' => false], 500);
        }
    }

    /**
     * Retrieve or create the Inter Branch category, subcategory, and main category.
     *
     * @return array
     */
    private function getOrCreateInterBranchCategory()
    {
        $inter_branch_category = FinanceCategory::where('name', 'Inter Branch')->first();

        if (!$inter_branch_category) {
            $maincategory = FinanceMainCategory::create([
                'main_category_type_id' => 2,
                'name' => 'Inter Branch',
                'code' => FinanceMainCategory::mainCatCode(),
            ]);

            $subcategory = FinanceSubCategory::create([
                'main_category_id' => $maincategory->id,
                'name' => 'Inter Branch',
                'code' => FinanceSubCategory::subCatCode($maincategory->id),
            ]);

            $category = FinanceCategory::create([
                'sub_category_id' => $subcategory->id,
                'name' => 'Inter Branch',
                'code' => FinanceCategory::catCode($subcategory->id),
            ]);
        } else {
            $category = $inter_branch_category;
            $subcategory = $category->sub_category;
        }

        return ['category' => $category, 'subcategory' => $subcategory];
    }

    /**
     * Create the necessary GL accounts for inter-branch transactions.
     *
     * @param Branch $from_branch
     * @param Branch $to_branch
     * @param array $categoryData
     */
    private function createBranchAccounts(Branch $from_branch, Branch $to_branch, array $categoryData)
    {
        $category = $categoryData['category'];
        $subcategory = $categoryData['subcategory'];
        $account_name = "{$from_branch->name} To {$to_branch->name} (Inter Branch Acc) at {$from_branch->name} side";

        $gl_account = FinanceChartOfAccount::firstOrCreate(
            ['sub_category_id' => $subcategory->id, 'category_id' => $category->id, 'name' => $account_name],
            ['gl_code' => FinanceChartOfAccount::glCode($category->id), 'is_cash_bank' => 0, 'show_to_branch' => 0, 'inter_branch' => 1]
        );

        $is_exist = FinanceBranchToBranchGlAccount::where([['from_branch_id', $from_branch->id], ['to_branch_id', $to_branch->id]])->first();
        
        if (!$is_exist) {
            FinanceBranchToBranchGlAccount::create([
                'from_branch_id' => $from_branch->id,
                'to_branch_id' => $to_branch->id,
                'gl_id' => $gl_account->id,
                'created_by' => 1,
            ]);
        }

    }
}
