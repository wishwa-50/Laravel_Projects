<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\DB;


class UniqueVoucherNo implements Rule
{
    public function passes($attribute, $value)
    {
        $exists = DB::table('finance_advance_payment')->where('voucher_no', $value)->exists() ||
            DB::table('finance_other_payment_headers')->where('voucher_no', $value)->exists() ||
            DB::table('finance_petty_cash_payments')->where('voucher_no', $value)->exists() ||
            DB::table('finance_supplier_payments')->where('voucher_no', $value)->exists();

        return !$exists;
    }

    public function message()
    {
        return 'The voucher number has already exist';
    }
}
