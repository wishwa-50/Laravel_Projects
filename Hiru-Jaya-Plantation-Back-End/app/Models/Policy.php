<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Policy extends Model
{
    protected $fillable = [
        'policy_code',
        'proposal_id',
        'agreement_status',
        'ownership_cerificate_status',
        'agreement_issue_date',
        'policy_status'
    ];

    //relations
    public function proposal()
    {
        return $this->belongsTo(Proposal::class, 'proposal_id');
    }

    //methods
    public function agreementStatus()
    {
        if ($this->agreement_status == 1) {
            return 'Approved';
        } else {
            return 'Not Approved';
        }
    }

    public function ownershipcerificatestatus()
    {
        if ($this->ownership_cerificate_status == 1) {
            return 'Approved';
        } else {
            return 'Not Approved';
        }
    }

    public function agreementIssueDate()
    {
        if ($this->agreement_issue_date == null) {
            return 'Agreement not issued yet';
        } else {
            return $this->agreement_issue_date;
        }
    }

    public static function generateCode(int $plantPlanId)
    {
        $prefix = match ($plantPlanId) {
            2 => 'KE-HJT-',
            default => '',
        };

        $last = self::where('policy_code', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $next = $last ? (int) preg_replace('/\D/', '', $last->policy_code) + 1 : 1;
        return $prefix . str_pad($next, 4, '0', STR_PAD_LEFT);
    }


}
