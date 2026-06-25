<?php

namespace Modules\Finance\database\seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Modules\Finance\app\Models\FinanceTermsOfPayment;

class FinanceTermsOfPaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $terms_of_payments = [
            [
                'name' => 'Net 30',
                'description' => 'Payment is due in full within 30 days from the invoice date.',
            ],
            [
                'name' => 'Net 60',
                'description' => 'Payment is due in full within 60 days from the invoice date.',
            ],
            [
                'name' => 'Net 90',
                'description' => 'Payment is due in full within 90 days from the invoice date.',
            ],
            [
                'name' => 'Cash on Delivery (COD)',
                'description' => 'Payment is made when the goods are delivered',
            ],
            [
                'name' => 'Cash Before Delivery (CBD)',
                'description' => 'Payment is made before the goods are shipped or delivered',
            ],
            [
                'name' => 'Advance Payment',
                'description' => 'A portion of the payment is made upfront, with the balance due upon delivery',
            ],
            [
                'name' => 'Letter of Credit (LC)',
                'description' => 'A bank guarantee for payment, commonly used in international transactions ',
            ],
            [
                'name' => 'Installment Payments',
                'description' => 'Payments are made in installments over a set period',
            ],
            [
                'name' => 'Discount Terms',
                'description' => 'Payment may be discounted if made early, such as "2/10 Net 30," meaning a 2% discount is given if paid within 10 days, otherwise the full amount is due in 30 days',
            ]
        ];

        foreach ($terms_of_payments as $term_of_payment) {
            FinanceTermsOfPayment::create($term_of_payment);
        }
    }
}
