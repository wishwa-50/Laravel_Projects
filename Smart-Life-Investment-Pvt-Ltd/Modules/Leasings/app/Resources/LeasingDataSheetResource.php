<?php

namespace Modules\Leasings\app\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class LeasingDataSheetResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     */
    public function toArray($request): array
    {
        $additionalPayees = [];

        foreach ($this->facility->cheque_define->hasPayees as $payee) {
            if (!empty($payee->account_number)) {
                $additionalPayees[] = [
                    'payee_account_no' => (string) $payee->account_number ?? '',
                    'payee_bank' => $payee->bank->name ?? '',
                    'payee_bank_code' => $payee->bank->bank_code ?? '',
                    'payee_branch' => $payee->branch->bank_branch_code ?? '',
                    'payee_name' => ucwords(str_replace(['.', ' '], '', $payee->payee_name)) ?? '',
                    'payment_amount' => $payee->payment_amount ?? '',
                    'nic_br_no' => ucwords(str_replace('/', '', $this->facility->facility_code) . $payee->nic_br_no) ?? '',
                ];
            }
        }

        $result = [
            'facility_id' => $this->facility->facility_code ?? '',
            'bank_acc_name' => (string) $this->details->account_no ?? '',
            'bank_no' => $this->details->account_name ?? '',
            'value_date' => date('d/m/Y') ?? '',
            'facility_amount' => 0,
            'particular' => '',
            'loan_code' => ucwords(str_replace('/', '', $this->facility->facility_code)) ?? '',
        ];

        if (count($additionalPayees) > 0) {
            $result['beneficiary_payee_details'] = [];
            foreach ($additionalPayees as $payee) {
                $result['beneficiary_payee_details'][] = [
                    'beneficiary_payee_bank' => $payee['payee_bank_code'],
                    'beneficiary_payee_branch' => $payee['payee_branch'],
                    'beneficiary_payee_account_no' => $payee['payee_account_no'],
                    'beneficiary_payee_name' => $payee['payee_name'],
                    'facility_amount' => $payee['payment_amount'],
                    'particular' => $payee['nic_br_no'],
                ];

                $result['facility_amount'] += $payee['payment_amount'];
                $result['particular'] .= $payee['nic_br_no'] . ', ';
            }

            $result['particular'] = rtrim($result['particular'], ', ');
        }

        return $result;
    }
}
