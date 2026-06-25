<?php

namespace Modules\Hr\app\Enums;

enum CandidateStatus: string
{
    case PENDING = 'pending';
    case SHORTLISTED = 'shortlisted';
    case NOT_SHORTLISTED = 'not_shortlisted';
    case INTERVIEW_SCHEDULED = 'interview_scheduled';
    case NO_SHOW = 'no_show';
    case INTERVIEW_ATTENDED = 'interview_attended';
    case INTERVIEW_PASSED = 'interview_passed';
    case INTERVIEW_FAILED = 'interview_failed';
    case OFFER_EXTENDED = 'offer_extended';
    case OFFER_ACCEPTED = 'offer_accepted';
    case OFFER_DECLINED = 'offer_declined';
    case HIRED = 'hired';
}
