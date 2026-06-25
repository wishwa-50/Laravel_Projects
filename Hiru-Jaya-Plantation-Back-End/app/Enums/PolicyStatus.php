<?php

namespace App\Enums;

enum PolicyStatus: string
{
    case PROPOSAL_ISSUED = 'proposal_issued';
    case PROPOSAL_APPROVED = 'proposal_approved';
    case AGREEMENT_ISSUED = 'agreement_issued';
    case AGREEMENT_APPROVED = 'agreement_approved';
    case OWNERSHIP_CERTIFICATE_ISSUED = 'ownership_certificate_issued';
    case OWNERSHIP_CERTIFICATE_APPROVED = 'ownership_certificate_approved';
    case REJECTED = 'rejected';
}
