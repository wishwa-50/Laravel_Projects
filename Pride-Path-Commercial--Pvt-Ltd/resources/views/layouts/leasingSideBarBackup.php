<li class="nav-item">
    <a class="nav-link menu-link {{ in_array($controllerName, $leasingArray) ? 'active' : '' }}" href="#sidebarLeasing" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="sidebarLeasing">
        <i class="ri-car-washing-line"></i> <span>Leasing</span>
    </a>
    <div class="collapse menu-dropdown {{ in_array($controllerName, $leasingArray) ? 'mega-dropdown-menu show' : '' }}" id="sidebarLeasing">
        <ul class="nav nav-sm flex-column">
            <li class="nav-item">
                <a href="#leasingApplication" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="leasingApplication">Application</a>
                <div class="collapse menu-dropdown {{ in_array($controllerName, $leasingArray) ? 'mega-dropdown-menu show' : '' }}" id="leasingApplication">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="{{ route('leasing.leasing_customer_family_details.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_customer_family_details.index') ? 'active' : '' }}">Family Details</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('leasing.leasing_guarantor_details.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_guarantor_details.index') ? 'active' : '' }}">Guarantors</a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('leasing.leasing_credit_evaluation.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_credit_evaluation.index') ? 'active' : '' }}">@lang('translation.credit_evaluation')</a>
                        </li>
                        <li class="nav-item">
                            <a <a href="{{ route('leasing.leasing_vehicle_details.index') }}" class="nav-link menu-link {{ request()->routeIs('leasing.leasing_vehicle_details.index') ? 'active' : '' }}">Vehicle
                                Details</a>
                        </li>
                        <li class="nav-item">
                            <a {{--                                            <a href="{{ route('leasing.facility_details.index') }}"--}} class="nav-link menu-link {{ request()->routeIs('leasing.facility_details.index') ? 'active' : '' }}">Facility
                                Details</a>
                        </li>
                        <li class="nav-item">
                            <a {{--                                            <a href="{{ route('leasing.pdc_security.index') }}"--}} class="nav-link menu-link {{ request()->routeIs('leasing.pdc_security.index') ? 'active' : '' }}">@lang('translation.pdc_security')</a>
                        </li>
                        <li class="nav-item">
                            <a {{--                                            <a href="{{ route('leasing.introducer.index') }}"--}} class="nav-link menu-link {{ request()->routeIs('leasing.introducer.index') ? 'active' : '' }}">Introducer</a>
                        </li>
                        <li class="nav-item">
                            <a {{--                                            <a href="{{ route('leasing.cheque_define.index') }}"--}} class="nav-link menu-link {{ request()->routeIs('leasing.cheque_define.index') ? 'active' : '' }}">Cheque
                                Define</a>
                        </li>
                        <li class="nav-item">
                            <a {{--                                            <a href="{{ route('leasing.cr_update.index') }}"--}} class="nav-link menu-link {{ request()->routeIs('leasing.cr_update.index') ? 'active' : '' }}">CR
                                Update</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a href="#leasingOperation" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="leasingOperation">Operation</a>
                <div class="collapse menu-dropdown" id="leasingOperation">
                    <ul class="nav nav-sm flex-column">
                        {{-- <li class="nav-item">--}}
                        {{-- <a href="{{ route('personal_loans.routes.index') }}"--}}
                        {{-- class="nav-link menu-link {{ request()->routeIs('personal_loans.routes.index') ? 'active' : '' }}">@lang('translation.routes')</a>--}}
                        {{-- </li>--}}
                        <li class="nav-item">
                            <a {{--                                            <a href="{{ route('leasing.add_change_cro.index') }}"--}} class="nav-link menu-link {{ request()->routeIs('leasing.add_change_cro.index') ? 'active' : '' }}">@lang('translation.add_change_cro')</a>
                        </li>
                        <li class="nav-item">
                            <a {{--                                            <a href="{{ route('leasing.skip_due_date.index') }}"--}} class="nav-link menu-link {{ request()->routeIs('leasing.skip_due_date.index') ? 'active' : '' }}">@lang('translation.skip_due_date')</a>
                        </li>
                        <li class="nav-item">
                            <a {{--                                            <a href="{{ route('leasing.settlement_and_rebate.index') }}"--}} class="nav-link menu-link {{ request()->routeIs('leasing.settlement_and_rebate.index') ? 'active' : '' }}">@lang('translation.settlement_and_rebate')</a>
                        </li>
                        <li class="nav-item">
                            <a {{--                                            <a href="{{ route('leasing.default_write_off.index') }}"--}} class="nav-link menu-link {{ request()->routeIs('leasing.default_write_off.index') ? 'active' : '' }}">@lang('translation.default_write_off')</a>
                        </li>
                        <li class="nav-item">
                            <a {{--                                            <a href="{{ route('leasing.reschedule.index') }}"--}} class="nav-link menu-link {{ request()->routeIs('leasing.reschedule.index') ? 'active' : '' }}">Re-schedule</a>
                        </li>
                        <li class="nav-item">
                            <a {{--                                            <a href="{{ route('leasing.loan_cancel.index') }}"--}} class="nav-link menu-link {{ request()->routeIs('leasing.loan_cancel.index') ? 'active' : '' }}">@lang('translation.loan_cancel')</a>
                        </li>
                        <li class="nav-item">
                            <a {{--                                            <a href="{{ route('leasing.customer_follow_ups.index') }}"--}} class="nav-link menu-link {{ request()->routeIs('leasing.customer_follow_ups.index') ? 'active' : '' }}">@lang('translation.customer_follow_ups')</a>
                        </li>
                        <li class="nav-item">
                            <a {{--                                            <a href="#"--}} class="nav-link menu-link ">Vehicle Acquisition</a>
                        </li>
                        <li class="nav-item">
                            <a {{--                                            <a href="{{ route('leasing.credit_debit_note.index') }}"--}} class="nav-link menu-link {{ request()->routeIs('leasing.credit_debit_note.index') ? 'active' : '' }}">@lang('translation.credit_debit_note')</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a href="#leasingDocuments" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="leasingDocuments">Documents</a>
                <div class="collapse menu-dropdown" id="leasingDocuments">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="#" class="nav-link menu-link">Reminder Letters</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link menu-link">Closure Request</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link menu-link">No Objection</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link menu-link">Notice Letter</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link menu-link">PO</a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link menu-link">Registration Request</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a href="#leasingApprovals" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="leasingApprovals">Approvals</a>
                <div class="collapse menu-dropdown" id="leasingApprovals">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            {{-- <a href="/leasing/branch_manager_approval"--}}
                            <a class="nav-link menu-link {{ request()->routeIs('leasing.branch_manager_approval.index') ? 'active' : '' }}">Branch
                                Manager</a>
                        </li>
                        <li class="nav-item">
                            {{-- <a href="/leasing/final_approval"--}}
                            <a class="nav-link menu-link {{ request()->routeIs('leasing.final_approval.index') ? 'active' : '' }}">@lang('translation.final_approval')</a>
                        </li>
                        <li class="nav-item">
                            {{-- <a href="/leasing/loan_cancellation_approval"--}}
                            <a class="nav-link menu-link {{ request()->routeIs('leasing.loan_cancellation_approval.index') ? 'active' : '' }}">Loan
                                Cancellation</a>
                        </li>
                        <li class="nav-item">
                            {{-- <a href="/leasing/settlement_and_rebate_approval"--}}
                            <a class="nav-link menu-link {{ request()->routeIs('leasing.settlement_and_rebate_approval.index') ? 'active' : '' }}">Settlement
                                & Rebate</a>
                        </li>
                        <li class="nav-item">
                            {{-- <a href="/leasing/default_write_off_approval"--}}
                            <a class="nav-link menu-link {{ request()->routeIs('leasing.default_write_off_approval.index') ? 'active' : '' }}">Default
                                Write Off</a>
                        </li>
                        <li class="nav-item">
                            {{-- <a href="/leasing/reschedule_approval"--}}
                            <a class="nav-link menu-link {{ request()->routeIs('leasing.reschedule_approval.index') ? 'active' : '' }}">Reschedule</a>
                        </li>
                        <li class="nav-item">
                            {{-- <a href="/leasing/loan_cancellation_receipt"--}}
                            <a class="nav-link menu-link {{ request()->routeIs('leasing.loan_cancellation_receipt.index') ? 'active' : '' }}">Cancellation
                                Receipt</a>
                        </li>
                    </ul>
                </div>
            </li>


            <li class="nav-item">
                <a href="#leasingReportsMenu" class="nav-link" data-bs-toggle="collapse" role="button" aria-expanded="false" aria-controls="leasingReportsMenu">Reports</a>
                <div class="collapse menu-dropdown" id="leasingReportsMenu">
                    <ul class="nav nav-sm flex-column">
                        <li class="nav-item">
                            <a href="#" class="nav-link menu-link {{ request()->routeIs('personal_loans.first_approval.index') ? 'active' : '' }}">Arrears
                                Detail</a>
                        </li>
                        <li class="nav-item">
                            <a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Customer
                                Detail</a>
                        </li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Guarantor
                                Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Financial
                                Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Loan
                                Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Root
                                Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Family
                                Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Collection
                                Report</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Customer
                                Ledger Card</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Not
                                Paid Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Receipt
                                Cancel Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Recovery
                                Holiday Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Other
                                Charges Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">CRO
                                Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Loan
                                Cancel Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Due
                                Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Customer
                                History Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Credit
                                or Debit Note Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Rebate
                                Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Reminder
                                Letter Details</a></li>
                        <li class="nav-item"><a href=#" class="nav-link menu-link {{ request()->routeIs('personal_loans.final_approval.index') ? 'active' : '' }}">Portfolio
                                Details</a></li>
                    </ul>
                </div>
            </li>
        </ul>
    </div>
</li>
