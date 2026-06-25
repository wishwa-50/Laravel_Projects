<?php

namespace App\Repositories;

use App\Models\Customer;
use Illuminate\Database\Eloquent\Collection;

class CustomerRepository
{
    /**
     * Get full data for a customer with formatted loan details.
     *
     * @param int $id
     * @param int|null $branchId
     * @return array|null
     */
    public function getFullDataByCustomerId(int $id, ?int $branchId = null): ?array
    {
        $customer = Customer::with([
            'loans' => function ($query) use ($branchId) {
                if ($branchId) {
                    $query->where('branch_id', $branchId);
                }
                $query->with([
                    'installments',
                    'documents',
                    'guarantors',
                    'otherCharges',
                    'product',
                    'payments'
                ]);
            }
        ])->find($id);

        if (!$customer) {
            return null;
        }

        $formattedLoans = $customer->loans->map(function ($loan) {
            return $this->formatLoanData($loan);
        });

        return [
            'customer' => $customer,
            'loans'    => $formattedLoans
        ];
    }

    /**
     * Format loan data for presentation.
     *
     * @param \App\Models\CustomerLoan $loan
     * @return array
     */
    protected function formatLoanData($loan)
    {
        $statusBadge = $this->getStatusBadge($loan->loan_status);
        
        return [
            'id'                => $loan->id,
            'loan_no'           => $loan->loan_no,
            'loan_status'       => $loan->loan_status,
            'status_badge'      => $statusBadge,
            'loan_type'         => ucwords(str_replace('_', ' ', $loan->loan_type)),
            'loan_amount'       => number_format($loan->loan_amount, 2),
            'total_loan_amount' => number_format($loan->total_loan_amount, 2),
            'created_at'        => $loan->created_date_time ? \Carbon\Carbon::parse($loan->created_date_time)->format('M d, Y h:i A') : 'N/A',
            'period'            => $loan->loan_period . ' ' . ucwords($loan->loan_period_type),
            'installments'      => $loan->installments,
            'documents'         => $loan->documents,
            'guarantors'        => $loan->guarantors,
            'other_charges'     => $loan->otherCharges,
            'product'           => $loan->product,
            'payments'          => $loan->payments,
        ];
    }

    /**
     * Get status badge class/color.
     *
     * @param string $status
     * @return array
     */
    protected function getStatusBadge($status)
    {
        $status = strtoupper((string)$status);
        $badgeClass = 'bg-secondary';
        
        if ($status == 'ACTIVE') $badgeClass = 'bg-success';
        elseif ($status == 'SETTLED') $badgeClass = 'bg-info';
        elseif ($status == 'WRITE_OFF') $badgeClass = 'bg-danger';
        elseif ($status == 'ARREARS') $badgeClass = 'bg-warning text-dark';

        return [
            'text'  => $status,
            'class' => $badgeClass
        ];
    }
}
