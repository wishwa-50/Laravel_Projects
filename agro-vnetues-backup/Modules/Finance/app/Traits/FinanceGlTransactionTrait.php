<?php

namespace Modules\Finance\app\Traits;

use Illuminate\Support\Facades\Auth;
use Modules\Admin\app\Models\Branch;
use Modules\Finance\app\Models\FinanceBranchToBranchGlAccount;
use Modules\Finance\app\Models\FinanceChartOfAccount;
use Modules\Finance\app\Models\FinanceEntryPostingCategory;
use Modules\Finance\app\Models\FinanceGlTransaction;

trait FinanceGlTransactionTrait
{
    public function storeGlTransaction($gl_id, $branch_id, $reference_no, $description, $transaction_type, $transaction_category, $transaction_amount, $cheque_no, $date = null)
    {
        try {
            if (!$gl_id) {
                return [
                    'success' => false,
                    'message' => 'Failed to store GL Transaction. GL Account doesn\'t exist',
                ];
            }
            if (!$branch_id) {
                return [
                    'success' => false,
                    'message' => 'Failed to store GL Transaction. Branch doesn\'t exist',
                ];
            }
            if ($transaction_amount > 0) {
                $gl_transaction = FinanceGlTransaction::create([
                    'gl_id' => $gl_id,
                    'branch_id' => $branch_id,
                    'reference_no' => $reference_no,
                    'description' => $description,
                    'transaction_type' => $transaction_type,
                    'transaction_category' => $transaction_category,
                    'transaction_amount' => $transaction_amount,
                    'cheque_no' => $cheque_no,
                    'status' => null,
                    'transaction_date' => $date ?? now(),
                    'created_by' => Auth::user()->id ?? 1,
                ]);
    
                $coa = FinanceChartOfAccount::find($gl_id);
                if (!$coa) {
                    return [
                        'success' => false,
                        'message' => 'Failed to store GL Transaction. GL Account doesn\'t exist',
                    ];
                }
                $mainCatgory = $coa->main_category_id;
                if ($mainCatgory == 4 || $mainCatgory == 5) {
                    $pnl_id = FinanceChartOfAccount::where('name', 'pnl')->first()->id;
                    $gl_transaction = FinanceGlTransaction::create([
                        'gl_id' => $pnl_id,
                        'branch_id' => $branch_id,
                        'reference_no' => $reference_no,
                        'description' => $description,
                        'transaction_type' => $transaction_type,
                        'transaction_category' => 'PNL',
                        'transaction_amount' => $transaction_amount,
                        'cheque_no' => null,
                        'status' => null,
                        'transaction_date' => $date ?? now(),
                        'created_by' => Auth::user()->id ?? 1,
                    ]);

                    // $re_id = FinanceChartOfAccount::where('sub_category_id', 6)->first()->id;
                    // $gl_transaction = FinanceGlTransaction::create([
                    //     'gl_id' => $re_id,
                    //     'branch_id' => $branch_id,
                    //     'reference_no' => $reference_no,
                    //     'description' => $description,
                    //     'transaction_type' => $transaction_type,
                    //     'transaction_category' => 'PNLE',
                    //     'transaction_amount' => $transaction_amount,
                    //     'cheque_no' => null,
                    //     'status' => 1,
                    //     'transaction_date' => now(),
                    //     'created_by' =>  Auth::user()->id ?? 1,
                    // ]);
                }

                if ($gl_transaction) {
                    return ['success' => true];
                }
            } else {
                return ['success' => true];
            }
        } catch (\Throwable $th) {
            dd($th);
            return [
                'success' => false,
                'message' => 'Failed to store GL Transaction.',
                'error' => $th->getMessage(),
            ];
        }
    }

    public function deleteGlTransaction($reference_no)
    {
        try {
            $gl_transaction = FinanceGlTransaction::where('reference_no', $reference_no)->get();
            foreach ($gl_transaction as $key => $item) {
                $item->deleted_by =  Auth::user()->id ?? 1;
                $item->save();
                $item->delete();
            }
            if ($gl_transaction) {
                return ['success' => true];
            }
        } catch (\Throwable $th) {
            return [
                'success' => false,
                'message' => 'Failed to delete GL Transaction.',
                'error' => $th->getMessage(),
            ];
        }
    }

    public function approveOrRejectGlTransaction($reference_no, $status)
    {
        try {
            $gl_transaction = FinanceGlTransaction::where('reference_no', $reference_no);
            $gl_transaction->update([
                'status' => $status,
            ]);
            if ($gl_transaction) {
                return ['success' => true];
            }
        } catch (\Throwable $th) {
            return [
                'success' => false,
                'message' => 'Failed to approve or Reject GL Transaction.',
                'error' => $th->getMessage(),
            ];
        }
    }

    public function returnGlTransaction($reference_no, $new_reference_no)
    {
        try {
            $gl_transactions = FinanceGlTransaction::where('reference_no', $reference_no)->get();
            foreach ($gl_transactions as $key => $gl_transaction) {
                $gl_transaction = FinanceGlTransaction::create([
                    'gl_id' => $gl_transaction->gl_id,
                    'branch_id' => $gl_transaction->branch_id,
                    'reference_no' => $new_reference_no,
                    'description' => $gl_transaction->description,
                    'transaction_type' => $gl_transaction->transaction_type == 'CR' ? 'DR' : 'CR',
                    'transaction_category' => $gl_transaction->transaction_category . 'R',
                    'transaction_amount' => $gl_transaction->transaction_amount,
                    'cheque_no' => $gl_transaction->cheque_no,
                    'status' => null,
                    'transaction_date' => now(),
                    'created_by' =>  Auth::user()->id ?? 1,
                ]);
            }
            if ($gl_transaction) {
                return ['success' => true];
            }
        } catch (\Throwable $th) {
            return [
                'success' => false,
                'message' => 'Failed to return GL Transaction.',
                'error' => $th->getMessage(),
            ];
        }
    }

    public function interBranchGlTransaction($from_branch, $to_branch, $from_branch_transaction_type, $reference_no, $description, $transaction_category, $transaction_amount, $status = null, $date = null)
    {
        try {
            $from_branch_gl_account = FinanceBranchToBranchGlAccount::where([['from_branch_id', $from_branch], ['to_branch_id', $to_branch]])->first();
            $to_branch_gl_account = FinanceBranchToBranchGlAccount::where([['from_branch_id', $to_branch], ['to_branch_id', $from_branch]])->first();

            if (!$from_branch_gl_account) {
                $from_branch_name = Branch::find($from_branch)->name;
                $to_branch_name = Branch::find($to_branch)->name;
                return [
                    'success' => false,
                    'message' => 'Failed Inter Branch GL Transaction. ' . $from_branch_name . ' to ' . $to_branch_name . ' (Inter Branch Account) Not Found',
                ];
            }

            if (!$to_branch_gl_account) {
                $from_branch_name = Branch::find($from_branch)->name;
                $to_branch_name = Branch::find($to_branch)->name;
                return [
                    'success' => false,
                    'message' => 'Failed Inter Branch GL Transaction. ' . $to_branch_name . ' to ' . $from_branch_name . ' (Inter Branch Account) Not Found',
                ];
            }

            $from_branch_gl_transaction = FinanceGlTransaction::create([
                'gl_id' => $from_branch_gl_account->gl_id,
                'branch_id' => $from_branch,
                'reference_no' => $reference_no,
                'description' => $description,
                'transaction_type' => $from_branch_transaction_type,
                'transaction_category' => $transaction_category,
                'transaction_amount' => $transaction_amount,
                'transaction_date' => $date ?? now(),
                'status' => $status,
                'created_by' =>  Auth::user()->id ?? 1,
            ]);

            $to_branch_gl_transaction = FinanceGlTransaction::create([
                'gl_id' => $to_branch_gl_account->gl_id,
                'branch_id' => $to_branch,
                'reference_no' => $reference_no,
                'description' => $description,
                'transaction_type' => $from_branch_transaction_type == 'CR' ? 'DR' : 'CR',
                'transaction_category' => $transaction_category,
                'transaction_amount' => $transaction_amount,
                'transaction_date' => $date ?? now(),
                'status' => $status,
                'created_by' =>  Auth::user()->id ?? 1,
            ]);

            if ($from_branch_gl_transaction && $to_branch_gl_transaction) {
                return ['success' => true];
            }
        } catch (\Throwable $th) {
            return [
                'success' => false,
                'message' => 'Failed Inter Branch GL Transaction.',
                'error' => $th->getMessage(),
            ];
        }
    }


    public function loanGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, $dr_gl_id = null, $cr_gl_id = null)
    {
        try {
            $debit_entry_posting_id = FinanceEntryPostingCategory::where('name', $debit_entry)->first()->id ?? null;
            $credit_entry_posting_id = FinanceEntryPostingCategory::where('name', $credit_entry)->first()->id ?? null;

            if ((is_null($debit_entry_posting_id) && is_null($dr_gl_id)) || (is_null($credit_entry_posting_id) && is_null($cr_gl_id))) {
                return [
                    'success' => false,
                    'message' => 'Invalid debit or credit entry posting ID or GL Accounts.',
                ];
            }

            $glAccountDebit = $model::where([
                ['product_id', $facility->product_id],
                ['entry_posting_id', $debit_entry_posting_id],
                ['status', 1],
                ['is_npl', 0]
            ])->first();

            $glAccountCredit = $model::where([
                ['product_id', $facility->product_id],
                ['entry_posting_id', $credit_entry_posting_id],
                ['status', 1],
                ['is_npl', 0]
            ])->first();

            if ((!$glAccountDebit && !$dr_gl_id) || (!$glAccountCredit && !$cr_gl_id)) {
                return [
                    'success' => false,
                    'message' => 'GL Account not found for debit or credit entry.',
                ];
            }

            $debitTransaction = $this->storeMigrationGlTransaction(
                $glAccountDebit->gl_id ?? $dr_gl_id,
                $dr_branch,
                $ref_no,
                $description,
                'DR',
                $category,
                $amount,
                $cheque_no,
                $date,
                $created_by
            );

            $creditTransaction = $this->storeMigrationGlTransaction(
                $glAccountCredit->gl_id ?? $cr_gl_id,
                $cr_branch,
                $ref_no,
                $description,
                'CR',
                $category,
                $amount,
                $cheque_no,
                $date,
                $created_by
            );

            if ($debitTransaction['success'] && $creditTransaction['success']) {
                return ['success' => true];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to store one or more GL Transactions.',
                ];
            }
        } catch (\Throwable $th) {
            return [
                'success' => false,
                'message' => 'Failed to store GL Transaction.',
                'error' => $th->getMessage(),
            ];
        }
    }

    public function loanMultiGlTransactions($debit_entry, $credit_entry, $model, $facility, $description, $category, $dramount, $cramount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, $dr_gl_id = null, $cr_gl_id = null)
    {
        try {
            if (!empty($debit_entry)) {
                foreach ($debit_entry as $index => $debit) {
                    $debit_entry_posting_id = FinanceEntryPostingCategory::where('name', $debit)->first()->id ?? null;

                    if (is_null($debit_entry_posting_id)) {
                        return [
                            'success' => false,
                            'message' => 'Invalid debit entry posting ID for ' . $debit,
                        ];
                    }

                    $glAccountDebit = $model::where([
                        ['product_id', $facility->product_id],
                        ['entry_posting_id', $debit_entry_posting_id],
                        ['status', 1],
                        ['is_npl', 0]
                    ])->first();

                    if (!$glAccountDebit->gl_id) {
                        return [
                            'success' => false,
                            'message' => 'GL Account not found for debit entry ' . $debit,
                        ];
                    }

                    $debitTransaction = $this->storeMigrationGlTransaction(
                        $glAccountDebit->gl_id,
                        $dr_branch,
                        $ref_no,
                        $description,
                        'DR',
                        $category,
                        $dramount[$index],
                        $cheque_no,
                        $date,
                        $created_by
                    );

                    if (!$debitTransaction['success']) {
                        return [
                            'success' => false,
                            'message' => 'Failed to store debit transaction for ' . $debit,
                        ];
                    }
                }
            }
            if (!empty($dr_gl_id)) {
                foreach ($dr_gl_id as $index => $drglid) {
                    $debitTransaction = $this->storeMigrationGlTransaction(
                        $drglid,
                        $dr_branch,
                        $ref_no,
                        $description,
                        'DR',
                        $category,
                        $dramount[$index],
                        $cheque_no,
                        $date,
                        $created_by
                    );

                    if (!$debitTransaction['success']) {
                        return [
                            'success' => false,
                            'message' => 'Failed to store debit transaction for ' . $drglid,
                        ];
                    }
                }
            }

            if (!empty($credit_entry)) {
                foreach ($credit_entry as $index => $credit) {
                    $credit_entry_posting_id = FinanceEntryPostingCategory::where('name', $credit)->first()->id ?? null;

                    if (is_null($credit_entry_posting_id)) {
                        return [
                            'success' => false,
                            'message' => 'Invalid credit entry posting ID for ' . $credit,
                        ];
                    }

                    $glAccountCredit = $model::where([
                        ['product_id', $facility->product_id],
                        ['entry_posting_id', $credit_entry_posting_id],
                        ['status', 1],
                        ['is_npl', 0]
                    ])->first();

                    if (!$glAccountCredit->gl_id) {
                        return [
                            'success' => false,
                            'message' => 'GL Account not found for credit entry ' . $credit,
                        ];
                    }

                    $creditTransaction = $this->storeMigrationGlTransaction(
                        $glAccountCredit->gl_id,
                        $cr_branch,
                        $ref_no,
                        $description,
                        'CR',
                        $category,
                        $cramount[$index],
                        $cheque_no,
                        $date,
                        $created_by
                    );

                    if (!$creditTransaction['success']) {
                        return [
                            'success' => false,
                            'message' => 'Failed to store credit transaction for ' . $credit,
                        ];
                    }
                }
            }

            if (!empty($cr_gl_id)) {
                foreach ($cr_gl_id as $index => $crglid) {
                    $creditTransaction = $this->storeMigrationGlTransaction(
                        $crglid,
                        $cr_branch,
                        $ref_no,
                        $description,
                        'CR',
                        $category,
                        $cramount[$index],
                        $cheque_no,
                        $date,
                        $created_by
                    );

                    if (!$creditTransaction['success']) {
                        return [
                            'success' => false,
                            'message' => 'Failed to store credit transaction for ' . $crglid,
                        ];
                    }
                }
            }

            return ['success' => true];
        } catch (\Throwable $th) {
            dd($th);
            return [
                'success' => false,
                'message' => 'Failed to store multi GL Transaction.',
                'error' => $th->getMessage(),
            ];
        }
    }

    public function savingGlTransactions($debit_entry, $credit_entry, $model, $account, $description, $category, $amount, $ref_no, $dr_branch, $cr_branch, $cheque_no, $date, $created_by, $dr_gl_id = null, $cr_gl_id = null)
    {
        try {
            $debit_entry_posting_id = FinanceEntryPostingCategory::where('name', $debit_entry)->first()->id ?? null;
            $credit_entry_posting_id = FinanceEntryPostingCategory::where('name', $credit_entry)->first()->id ?? null;

            if ((is_null($debit_entry_posting_id) && is_null($dr_gl_id)) || (is_null($credit_entry_posting_id) && is_null($cr_gl_id))) {
                return [
                    'success' => false,
                    'message' => 'Invalid debit or credit entry posting ID or GL Accounts.',
                ];
            }

            $glAccountDebit = $model::where([
                ['product_id', $account->product_id],
                ['entry_posting_id', $debit_entry_posting_id],
                ['status', 1],
                ['is_npl', 0]
            ])->first();

            $glAccountCredit = $model::where([
                ['product_id', $account->product_id],
                ['entry_posting_id', $credit_entry_posting_id],
                ['status', 1],
                ['is_npl', 0]
            ])->first();

            if ((!$glAccountDebit && !$dr_gl_id) || (!$glAccountCredit && !$cr_gl_id)) {
                return [
                    'success' => false,
                    'message' => 'GL Account not found for debit or credit entry.',
                ];
            }

            $debitTransaction = $this->storeMigrationGlTransaction(
                $glAccountDebit->gl_id ?? $dr_gl_id,
                $dr_branch,
                $ref_no,
                $description,
                'DR',
                $category,
                $amount,
                $cheque_no,
                $date,
                $created_by
            );

            $creditTransaction = $this->storeMigrationGlTransaction(
                $glAccountCredit->gl_id ?? $cr_gl_id,
                $cr_branch,
                $ref_no,
                $description,
                'CR',
                $category,
                $amount,
                $cheque_no,
                $date,
                $created_by
            );

            if ($debitTransaction['success'] && $creditTransaction['success']) {
                return ['success' => true];
            } else {
                return [
                    'success' => false,
                    'message' => 'Failed to store one or more GL Transactions.',
                ];
            }
        } catch (\Throwable $th) {
            return [
                'success' => false,
                'message' => 'Failed to store GL Transaction.',
                'error' => $th->getMessage(),
            ];
        }
    }

    public function storeMigrationGlTransaction($gl_id, $branch_id, $reference_no, $description, $transaction_type, $transaction_category, $transaction_amount, $cheque_no, $transaction_date, $created_by)
    {
        try {
            if (!$gl_id) {
                return [
                    'success' => false,
                    'message' => 'Failed to store GL Transaction. GL Account doesn\'t exist',
                ];
            }
            if (!$branch_id) {
                return [
                    'success' => false,
                    'message' => 'Failed to store GL Transaction. Branch doesn\'t exist',
                ];
            }
            $gl_transaction = FinanceGlTransaction::create([
                'gl_id' => $gl_id,
                'branch_id' => $branch_id,
                'reference_no' => $reference_no,
                'description' => $description,
                'transaction_type' => $transaction_type,
                'transaction_category' => $transaction_category,
                'transaction_amount' => $transaction_amount,
                'cheque_no' => $cheque_no,
                'status' => 1,
                'transaction_date' => $transaction_date ?? now(),
                'created_by' => $created_by ??  Auth::user()->id ?? 1,
            ]);

            $mainCatgory = FinanceChartOfAccount::with('sub_category')->find($gl_id)->sub_category->main_category_id;
            if ($mainCatgory == 4 || $mainCatgory == 5) {
                $pnl_id = FinanceChartOfAccount::where('name', 'pnl')->first()->id;
                $gl_transaction = FinanceGlTransaction::create([
                    'gl_id' => $pnl_id,
                    'branch_id' => $branch_id,
                    'reference_no' => $reference_no,
                    'description' => $description,
                    'transaction_type' => $transaction_type,
                    'transaction_category' => 'PNL',
                    'transaction_amount' => $transaction_amount,
                    'cheque_no' => null,
                    'status' => 1,
                    'transaction_date' => now(),
                    'created_by' =>  Auth::user()->id ?? 1,
                ]);

                // $re_id = FinanceChartOfAccount::where('sub_category_id', 6)->first()->id;
                // $gl_transaction = FinanceGlTransaction::create([
                //     'gl_id' => $re_id,
                //     'branch_id' => $branch_id,
                //     'reference_no' => $reference_no,
                //     'description' => $description,
                //     'transaction_type' => $transaction_type,
                //     'transaction_category' => 'PNLE',
                //     'transaction_amount' => $transaction_amount,
                //     'cheque_no' => null,
                //     'status' => 1,
                //     'transaction_date' => now(),
                //     'created_by' =>  Auth::user()->id ?? 1,
                // ]);
            }

            if ($gl_transaction) {
                return ['success' => true];
            }
        } catch (\Throwable $th) {
            dd($th);
            return [
                'success' => false,
                'message' => 'Failed to store GL Transaction.',
                'error' => $th->getMessage(),
            ];
        }
    }

    public function rejectCancelGlTransaction($reference_no)
    {
        try {
            $gl_transaction = FinanceGlTransaction::where('reference_no', $reference_no);
            foreach ($gl_transaction as $key => $item) {
                $item->deleted_by = null;
                $item->save();
                $item->restore();
            }
            if ($gl_transaction) {
                return ['success' => true];
            }
        } catch (\Throwable $th) {
            return [
                'success' => false,
                'message' => 'Failed to restore GL Transaction.',
                'error' => $th->getMessage(),
            ];
        }
    }
}
