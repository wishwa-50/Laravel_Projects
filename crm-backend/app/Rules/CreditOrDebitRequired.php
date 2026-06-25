<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;

class CreditOrDebitRequired implements Rule
{
    protected $key;

    public function __construct($key)
    {
        $this->key = $key;
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string  $attribute
     * @param  mixed  $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $creditAmount = request()->input("credit_amount.{$this->key}");
        $debitAmount = request()->input("debit_amount.{$this->key}");

        return !is_null($creditAmount) || !is_null($debitAmount);
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'Either credit amount or debit amount must be provided.';
    }
}
