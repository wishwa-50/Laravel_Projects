@extends('layout.admin')

@section('head')
    <link href="/css/pages/customer.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

    {{-- ✅ Make sure Select2 + DataTables CSS already included globally in layout.
        If not, include them here. --}}

    <style>
        /* Sticky Header Logic */
        .sticky-action-bar {
            position: sticky;
            top: 0;
            z-index: 1020;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            margin-left: -1.5rem;
            margin-right: -1.5rem;
            padding: 1rem 1.5rem;
            transition: all 0.3s ease;
        }

        .card-modern {
            border-radius: 16px !important;
            border: none !important;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04) !important;
            transition: transform 0.2s ease;
        }

        .filter-card {
            background: #fff;
            border-radius: 12px;
            border: 1px solid #f1f5f9;
        }

        .form-label-modern {
            font-weight: 600;
            font-size: 0.8rem;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 0.025em;
            margin-bottom: 0.5rem;
            display: block;
        }

        .table-modern thead th {
            background-color: #f8fafc;
            color: #475569;
            font-weight: 700;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.05em;
            padding: 1rem;
            border-bottom: 2px solid #f1f5f9;
        }

        .btn-action-sm {
            padding: 0.4rem 0.8rem;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.85rem;
            transition: all 0.2s;
        }

        .btn-orange {
            background-color: #fff7ed;
            color: #c2410c;
            border: 1px solid #ffedd5;
        }

        .btn-orange:hover {
            background-color: #ffedd5;
            color: #9a3412;
        }

        /* Modern Modal Styling */
        .modal-content {
            border-radius: 20px !important;
            border: none !important;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
        }

        .modal-header {
            padding: 1.5rem 2rem !important;
            background: #fff !important;
            border-bottom: 1px solid #f1f5f9 !important;
        }

        .modal-body {
            padding: 2rem !important;
            background: #fff !important;
        }

        .loan-info-grid {
            background: #fff;
            border-radius: 16px;
            padding: 1.75rem;
            border: 1px solid #f1f5f9;
            height: 100%;
        }

        .info-label {
            color: #64748b;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .info-value {
            color: #1e293b;
            font-weight: 600;
            font-size: 0.95rem;
        }

        .value-critical {
            color: #ef4444 !important;
            font-weight: 700;
        }

        .form-control,
        .form-select {
            border: 1px solid #e2e8f0 !important;
            border-radius: 12px !important;
            padding: 0.6rem 1rem !important;
            background-color: #fff !important;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #3b82f6 !important;
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.1) !important;
        }

        #pay-input-amount {
            height: 70px !important;
            font-size: 2rem !important;
            font-weight: 800 !important;
            color: #1e293b !important;
            border: 2px solid #e2e8f0 !important;
        }

        #btn-confirm-payment {
            height: 70px;
            border-radius: 14px !important;
            font-size: 1.25rem !important;
            font-weight: 700 !important;
            background: #3b82f6 !important;
            box-shadow: 0 10px 15px -3px rgba(59, 130, 246, 0.3) !important;
        }

        /* Smooth closing animation for Bootstrap modal */
        .modal.modal-closing .modal-dialog {
            transform: translateY(10px) scale(0.98);
            opacity: 0;
            transition: all 180ms ease;
        }

        .modal .modal-dialog {
            transition: all 180ms ease; /* ensures open/close smooth */
        }

        /* ✅ 88mm receipt styles */
        .receipt-88{
            width: 80mm;                 /* safe printable width for 88mm paper */
            font-family: Arial, sans-serif;
            font-size: 12px;
            color:#000;
        }
        .r-header{text-align:center}
        .r-company{font-size:14px;font-weight:700}
        .r-sub{font-size:12px}
        .r-small{font-size:10px}
        .r-line{border-top:1px dashed #000;margin:8px 0}
        .r-section{margin:6px 0}
        .r-title{font-weight:700;margin-bottom:4px;text-transform:uppercase;font-size:11px}
        .r-row{display:flex;justify-content:space-between;gap:8px;line-height:1.4}
        .r-row span:last-child{font-weight:600;text-align:right;white-space:nowrap}
        .r-total span{font-size:13px;font-weight:800}
        /* ✅ Print only receipt area via iframe */
        @media print {
            body { -webkit-print-color-adjust: exact; print-color-adjust: exact; }
        }

    </style>
@endsection

@section('content')
    <div class="px-2 px-md-4 pb-5 pt-4 mt-1">
        <!-- Sticky Header -->
        <div class="sticky-action-bar mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-2">
                    <div class="row">
                        <div class="col-sm-6">
                            <h4 class="mb-0 fw-bold">Single Repayment</h4>
                            <small class="text-muted">Direct loan collection and payment processing</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="card card-modern mb-4">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-2">
                        <label class="form-label-modern">Loan No</label>
                        <select class="form-control select2" id="filter-loan-no">
                            <option value="">ALL</option>
                            @foreach($active_loans as $loan)
                                <option value="{{ $loan->loan_no }}">{{ $loan->loan_no }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Route</label>
                        <select class="form-control select2" id="filter-route">
                            <option value="">ALL ROUTES</option>
                            @foreach($routes as $route)
                                <option value="{{ $route->id }}">{{ $route->route_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Center</label>
                        <select class="form-control select2" id="filter-center">
                            <option value="">ALL CENTERS</option>
                            @foreach($centers as $center)
                                <option value="{{ $center->id }}">{{ $center->center_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Group</label>
                        <select class="form-control select2" id="filter-group">
                            <option value="">ALL GROUPS</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->group_code }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Credit Officer</label>
                        <select class="form-control select2" id="filter-officer">
                            <option value="">ALL OFFICERS</option>
                            @foreach($officers as $officer)
                                {{-- keep your original (you had empty options in your code) --}}
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Customer</label>
                        <select class="form-control select2" id="filter-customer">
                            <option value="">ALL CUSTOMERS</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">
                                    {{ $customer->full_name ?? ($customer->first_name . ' ' . $customer->last_name) }} - {{ $customer->new_nic ?? $customer->old_nic }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Status</label>
                        <select class="form-control select2" id="filter-status">
                            <option value="" selected>ALL</option>
                            <option value="today">TODAY PAYMENTS</option>
                        </select>
                    </div>

                </div>
            </div>
        </div>

        <!-- Data Table -->
        <div class="card card-modern">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern table-hover align-middle mb-0" id="repayment-table">
                        <thead>
                        <tr>
                            <th>Loan No</th>
                            <th>Member</th>
                            <th>Member No</th>
                            <th>Principal</th>
                            <th>Today Due</th>
                            <th>Total Due</th>
                            <th class="text-center">Action</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Totals Bar -->
        <div class="card card-modern mt-3">
            <div class="card-body py-3">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted fw-semibold">Total Principal</span>
                            <span class="fw-bold text-dark" id="t-total-principal">0.00</span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted fw-semibold">Total Today Due</span>
                            <span class="fw-bold text-danger" id="t-total-today-due">0.00</span>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted fw-semibold">Total Due</span>
                            <span class="fw-bold text-primary" id="t-total-due">0.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>


        <!-- Make Payment Modal -->
        <div class="modal fade" id="paymentModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-xl">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-secondary bg-opacity-10 py-2 border-bottom">
                        <h6 class="modal-title fw-bold mx-auto text-dark">Make a Payment</h6>
                        <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-5">
                            <!-- Left Column: Loan Information -->
                            <div class="col-lg-5 border-end">
                                <div class="loan-info-grid">
                                    <div class="row mb-2">
                                        <div class="col-5 text-dark fw-semibold">Loan No</div>
                                        <div class="col-7 text-dark">: <span id="pay-loan-no" class="fw-bold">-</span></div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-dark fw-semibold">Customer No</div>
                                        <div class="col-7 text-dark">: <span id="pay-cus-no">-</span></div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-5 text-dark fw-semibold">Customer Name</div>
                                        <div class="col-7 text-dark">: <span id="pay-cus-name">-</span></div>
                                    </div>

                                    <div class="row mb-2">
                                        <div class="col-5 text-dark fw-semibold">Loan Amount</div>
                                        <div class="col-7 text-dark">: <span id="pay-loan-amt">0.00</span></div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-dark fw-semibold">Total Loan Amount</div>
                                        <div class="col-7 text-dark">: <span id="pay-total-loan-amt">0.00</span></div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-dark fw-semibold">Total Due Amount</div>
                                        <div class="col-7 text-danger fw-bold">: <span id="pay-total-due-display">0.00</span></div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-dark fw-semibold">Penalty Balance</div>
                                        <div class="col-7 text-dark">: <span id="pay-penalty">0.00</span></div>
                                    </div>
                                    <div class="row mb-2">
                                        <div class="col-5 text-dark fw-semibold">Other Charge Balance</div>
                                        <div class="col-7 text-dark">: <span id="pay-other-chg">0.00</span></div>
                                    </div>
                                    <div class="row mb-4">
                                        <div class="col-5 text-dark fw-semibold">Total Outstanding</div>
                                        <div class="col-7 text-danger fw-bold">: <span id="pay-outstanding">0.00</span></div>
                                    </div>

                                    <div class="row mt-4">
                                        <div class="col-5 text-dark fw-semibold fs-5">Installment Amount</div>
                                        <div class="col-7 text-dark fw-bold fs-5">: <span id="pay-inst-amt">0.00</span></div>
                                    </div>
                                </div>
                            </div>

                            <!-- Right Column: Payment Details -->
                            <div class="col-lg-7">
                                <form id="payment-form">
                                    <input type="hidden" name="customer_loan_id" id="pay-loan-id">

                                    <div class="row mb-3 align-items-center">
                                        <div class="col-4 text-dark fw-semibold">Payment Date</div>
                                        <div class="col-8">
                                            <input type="text"
                                                   name="payment_date"
                                                   id="pay-date"
                                                   class="form-control border-dark rounded-0 flatpickr"
                                                   value="{{ date('Y-m-d') }}">
                                        </div>
                                    </div>

                                    <div class="row mb-3 align-items-center">
                                        <div class="col-4 text-dark fw-semibold">Payment Method</div>
                                        <div class="col-8">
                                            <select class="form-select border-dark rounded-0 pay-method-select"
                                                    id="pay-method"
                                                    name="payment_method">
                                                <option value="Cash" selected>Cash</option>
                                                <option value="Bank Transfer">Bank Transfer</option>
                                                <option value="Bank Deposit">Bank Deposit</option>
                                                <option value="Cheque">Cheque</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Conditional Cheque Fields -->
                                    <div id="cheque-fields" style="display:none;">
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <div class="row align-items-center">
                                                    <div class="col-4 text-info fw-semibold small">Cheque Type</div>
                                                    <div class="col-8">
                                                        <select class="form-select form-select-sm border-dark rounded-0" name="cheque_type" id="cheque-type">

                                                        <option value="Crossed">Crossed</option>
                                                            <option value="Bearer">Bearer</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="row align-items-center">
                                                    <div class="col-4 text-info fw-semibold small text-end">Cheque No</div>
                                                    <div class="col-8">
                                                        <input type="text" class="form-control form-control-sm border-dark rounded-0" name="cheque_no">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row mb-3">
                                            <div class="col-6">
                                                <div class="row align-items-center">
                                                    <div class="col-4 text-info fw-semibold small">Cheque Date</div>
                                                    <div class="col-8">
                                                        <input type="text" class="form-control form-control-sm border-dark rounded-0 flatpickr" name="cheque_date">
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-6">
                                                <div class="row align-items-center">
                                                    <div class="col-4 text-info fw-semibold small text-end">Name on the Cheque</div>
                                                    <div class="col-8">
                                                        <input type="text" class="form-control form-control-sm border-dark rounded-0" name="name_on_cheque">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Conditional Bank Fields -->
                                    <div id="bank-fields" style="display:none;">
                                        <div class="row mb-3 align-items-center">
                                            <div class="col-4 text-success fw-semibold small">Collected Account</div>
                                            <div class="col-8">
                                                <select class="form-select form-select-sm border-dark rounded-0"
                                                        id="company-bank-select"
                                                        name="company_bank_id">
                                                    <option value="">Loading...</option>
                                                </select>
                                                <small class="text-muted d-block mt-1" id="bank-load-hint"></small>
                                            </div>
                                        </div>

                                        <div class="row mb-3 align-items-center">
                                            <div class="col-4 text-success fw-semibold small">Payment Slip</div>
                                            <div class="col-8">
                                                <input type="file" name="slip" class="form-control form-control-sm border-dark rounded-0" id="upload-slip">
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row mt-5 align-items-end">
                                        <div class="col-3 text-dark fw-semibold fs-5 mb-2">Paid Amount</div>
                                        <div class="col-6">
                                            <input type="number" name="paid_amount"
                                                   class="form-control border-dark border-2 rounded-0 fs-2 fw-bold text-center py-2"
                                                   id="pay-input-amount" style="height: 70px;">
                                        </div>
                                        <div class="col-3">
                                            <button type="button" class="btn btn-primary w-100 rounded-3 fs-3 fw-bold shadow-sm py-3 mb-0"
                                                    id="btn-confirm-payment">PAY</button>
                                        </div>
                                    </div>

                                    <!-- ✅ Saving amount row (hidden by default) -->
                                    <div class="row mt-3 align-items-end" id="saving-separate-row" style="display:none;">
                                        <div class="col-3 text-dark fw-semibold fs-5 mb-2">Saving</div>
                                        <div class="col-6">
                                            <input type="number" step="0.01" min="0"
                                                   name="saving_amount"
                                                   class="form-control border-dark border-2 rounded-0 fs-2 fw-bold text-center py-2"
                                                   id="pay-saving-amount" style="height: 70px;">
                                            <small class="text-muted d-block mt-1">
                                                This amount will be deposited to the Saving Account and will settle Saving Balance only.
                                            </small>
                                        </div>
                                        <div class="col-3"></div>
                                    </div>

                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Loan Detail Modal -->
        <div class="modal fade" id="loanDetailsModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header border-0 pb-0 px-4 pt-4">
                        <h5 class="modal-title fw-bold">Loan Overview</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="space-y-4">
                            <div class="d-flex justify-content-between border-bottom pb-2">
                                <span class="text-muted small">Loan Number</span>
                                <span class="fw-bold" id="view-loan-no">-</span>
                            </div>
                            <div class="d-flex justify-content-between border-bottom pb-2">
                                <span class="text-muted small">Principal Amount</span>
                                <span class="fw-bold" id="view-loan-amt">0.00</span>
                            </div>
                            <div class="d-flex justify-content-between border-bottom pb-2 text-danger">
                                <span class="fw-bold small">Outstanding Balance</span>
                                <span class="fw-bold" id="view-outstanding">0.00</span>
                            </div>
                            <div class="d-flex justify-content-between border-bottom pb-2 text-primary">
                                <span class="fw-bold small">Installment Amount</span>
                                <span class="fw-bold" id="view-inst-amt">0.00</span>
                            </div>
                            <div class="d-flex justify-content-between">
                                <span class="text-muted small">Penalty Balance</span>
                                <span class="fw-bold" id="view-penalty">0.00</span>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer border-0 pt-0 pb-4">
                        <button type="button" class="btn btn-outline-secondary rounded-pill w-100" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Comments Modal -->
        <div class="modal fade" id="commentsModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow rounded-4">
                    <div class="modal-header">
                        <h5 class="modal-title fw-bold">Loan Notes</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body p-4 text-center py-5">
                        <div class="bg-light rounded-circle d-inline-flex p-4 mb-3">
                            <i class="ri-chat-history-line fs-2 text-primary"></i>
                        </div>
                        <p class="text-muted small">No recent logs or comments found for this loan.</p>
                    </div>
                </div>
            </div>
        </div>
        @php
            $company = user_data('company') ?? null;
            $logo = $company['Logo'] ?? null;
            $companyName = user_data()['company']['Company_Name'] ?? 'Asipiya';
        @endphp
        <!-- ✅ Receipt Modal (Same Page) -->
        <div class="modal fade" id="receiptModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" style="max-width: 420px;">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header bg-light py-2">
                        <h6 class="modal-title fw-bold mx-auto">Payment Print</h6>
                        <button type="button" class="btn-close ms-0" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-3">

                        <!-- ✅ this is the printable area -->
                        <div id="receiptPrintable" class="receipt-88">

                            <div class="r-header">
                                {{-- ✅ Logo --}}
                                @if(!empty($logo))
                                    <div class="mb-1">
                                        <img
                                                id="r-company-logo"
                                                src="{{ $logo }}"
                                                alt="Logo"
                                                style="max-width: 60mm; max-height: 18mm; object-fit: contain;">
                                    </div>
                                @else
                                    <div class="mb-1">
                                        <img
                                                id="r-company-logo"
                                                src="https://accountcenter.asipiya.com/asipiya.svg"
                                                alt="Logo"
                                                style="max-width: 60mm; max-height: 18mm; object-fit: contain;">
                                    </div>

                                @endif

                                {{-- ✅ Company Name --}}
                                <div class="r-company" id="r-company-name">{{ $companyName }}</div>

                                <div class="r-sub" id="r-company-sub">Payment Receipt</div>
                                <div class="r-line"></div>
                            </div>

                            <div class="r-section">
                                <div class="r-title">Customer</div>
                                <div class="r-row"><span>Customer No</span><span id="r-cus-no">-</span></div>
                                <div class="r-row"><span>Name</span><span id="r-cus-name">-</span></div>
                            </div>

                            <div class="r-line"></div>

                            <div class="r-section">
                                <div class="r-title">Loan</div>
                                <div class="r-row"><span>Loan No</span><span id="r-loan-no">-</span></div>
                                <div class="r-row"><span>Loan Amount</span><span id="r-loan-amt">0.00</span></div>
                                <div class="r-row"><span>Total Loan</span><span id="r-total-loan">0.00</span></div>
                                <div class="r-row"><span>Outstanding</span><span id="r-outstanding">0.00</span></div>
                                <div class="r-row"><span>Today Due</span><span id="r-today-due">0.00</span></div>
                            </div>

                            <div class="r-line"></div>

                            <div class="r-section">
                                <div class="r-title">Payment</div>
                                <div class="r-row"><span>Date</span><span id="r-pay-date">-</span></div>
                                <div class="r-row"><span>Method</span><span id="r-pay-method">-</span></div>
                                <div class="r-row"><span>Paid Amount</span><span id="r-paid-amount">0.00</span></div>
                            </div>

                            <div class="r-line"></div>

                            <div class="r-section">
                                <div class="r-title">Allocation</div>
                                <div class="r-row"><span>Penalty</span><span id="r-penalty">0.00</span></div>
                                <div class="r-row"><span>Other</span><span id="r-other">0.00</span></div>
                                <div class="r-row"><span>Interest</span><span id="r-interest">0.00</span></div>
                                <div class="r-row"><span>Capital</span><span id="r-capital">0.00</span></div>
                                <div class="r-row"><span>Saving</span><span id="r-saving">0.00</span></div>
                                <div class="r-line"></div>
                                <div class="r-row r-total"><span>Total</span><span id="r-total">0.00</span></div>
                            </div>

                            <div class="r-line"></div>

                            <div class="r-footer text-center">
                                <div>Thank you!</div>
                                <div class="r-small">Printed: <span id="r-printed-at"></span></div>
                            </div>

                        </div>

                    </div>

                    <div class="modal-footer d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary w-50" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary w-50" id="btn-print-receipt">
                            <i class="ri-printer-line me-1"></i> Print
                        </button>
                    </div>
                </div>
            </div>
        </div>



    </div>
@endsection

@section('script')
    {{-- ✅ flatpickr --}}
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

    <script>

        function initCompanyBankSelect2() {
            const $sel = $('#company-bank-select');
            if (!$sel.length) return;

            if ($sel.hasClass('select2-hidden-accessible')) {
                $sel.select2('destroy');
            }
            $sel.next('.select2').remove();

            $sel.select2({
                dropdownParent: $('#paymentModal'),
                width: '100%',
                placeholder: 'Select Collected Account',
                allowClear: true
            });
        }

        function forceNativeChequeType() {
            // target by name first (works even if id is missing)
            const $ct = $('#paymentModal').find('select[name="cheque_type"]');
            if (!$ct.length) return;

            // If select2 already applied, destroy
            if ($ct.hasClass('select2-hidden-accessible')) {
                $ct.select2('destroy');
            }

            // Remove any select2 container next to it
            $ct.next('.select2').remove();

            // Hard reset element (kills any plugin bindings)
            const $clone = $ct.clone(false);
            $ct.replaceWith($clone);
        }



        function destroyCompanyBankSelect2() {
            const $sel = $('#company-bank-select');
            if (!$sel.length) return;

            if ($sel.hasClass('select2-hidden-accessible')) {
                $sel.select2('destroy');
            }
            $sel.next('.select2').remove();
        }

        function renderAccountsToSelect(payload) {
            const accounts = payload?.accounts || payload?.data?.accounts || [];
            let html = `<option value="">Select Collected Account</option>`;

            if (!accounts.length) {
                html += `<option value="">No accounts found</option>`;
            } else {
                accounts.forEach(acc => {
                    html += `<option value="${acc.idAccounting_Accounts}">
                    ${acc.Account_Code ?? ''} - ${acc.Account_Name} (${acc.Account_Number ?? ''})
                </option>`;
                });
            }

            const $sel = $('#company-bank-select');
            $sel.html(html);

            if ($sel.hasClass('select2-hidden-accessible')) {
                $sel.trigger('change.select2');
            } else {
                $sel.trigger('change');
            }
        }

        function loadCashAndBankAccounts() {
            const $sel = $('#company-bank-select');

            $sel.html('<option value="">Loading accounts...</option>');

            $.ajax({
                url: "{{ route('customer-payments.cash-bank-accounts') }}",
                type: 'GET',
                success: function(res) {
                    if (!res?.success || !res?.data?.success) {
                        Swal.fire({
                            icon: 'error',
                            title: 'Account Center Error',
                            text: res?.data?.message ?? res?.message ?? 'Failed to load accounts'
                        });
                        $sel.html('<option value="">Failed to load</option>');
                        return;
                    }

                    renderAccountsToSelect(res.data);

                },
                error: function() {
                    $sel.html('<option value="">Failed to load accounts</option>');
                    $('#bank-load-hint').text('Error loading accounts');

                    Swal.fire({
                        icon: 'error',
                        title: 'API Error',
                        text: 'Unable to fetch company bank accounts.'
                    });
                }
            });
        }

        function forceNativeSelectPayMethod() {
            const $pm = $('#pay-method');
            if (!$pm.length) return;

            if ($pm.hasClass('select2-hidden-accessible')) {
                $pm.select2('destroy');
            }
            $pm.next('.select2').remove();

            const $clone = $pm.clone(false);
            $pm.replaceWith($clone);
        }

        $(document).ready(function() {
            console.log({{session('branch_id')}});
            // ✅ flatpickr init (works for both modal + page)
            $(".flatpickr").flatpickr({
                dateFormat: "Y-m-d",
                allowInput: true
            });

            // run once on page load
            forceNativeSelectPayMethod();

            // run again every time modal opens
            $('#paymentModal').on('shown.bs.modal', function () {
                forceNativeSelectPayMethod();

                destroyCompanyBankSelect2();
                initCompanyBankSelect2();
                forceNativeChequeType();
// run again after global scripts (some layouts apply select2 after modal open)
                setTimeout(forceNativeChequeType, 50);
                $('#pay-method').val('Cash');
                $('#cheque-fields, #bank-fields').hide();
            });

            // ✅ IMPORTANT FIX: store datatable globally for reload after payment
            window.repaymentTable = $('#repayment-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('customer-payments.data') }}",
                    data: function(d) {
                        d.route_id = $('#filter-route').val();
                        d.center_id = $('#filter-center').val();
                        d.group_id = $('#filter-group').val();
                        d.officer_id = $('#filter-officer').val();
                        d.customer_id = $('#filter-customer').val();
                        d.loan_no = $('#filter-loan-no').val();
                        d.status_filter = $('#filter-status').val();
                    },
                    dataSrc: function (json) {
                        const t = json.totals || {};
                        const f2 = (v) => (parseFloat(v || 0)).toLocaleString(undefined,{minimumFractionDigits:2, maximumFractionDigits:2});

                        $('#t-total-principal').text(f2(t.principal));
                        $('#t-total-today-due').text(f2(t.today_due));
                        $('#t-total-due').text(f2(t.total_due));

                        return json.data;
                    }
                },
                columns: [
                    { data: 'loan_no', name: 'loan_no' },
                    { data: 'member_name', name: 'member_name', orderable: false, searchable: false },
                    { data: 'cus_number', name: 'cus_number', orderable: false, searchable: false },
                    { data: 'loan_amount', name: 'loan_amount' },
                    { data: 'today_due', name: 'today_due', orderable: false, searchable: false },
                    { data: 'total_due', name: 'total_due', orderable: false, searchable: false },
                    { data: 'action', name: 'action', orderable: false, searchable: false }
                ],
                language: {
                    paginate: {
                        previous: "<i class='ri-arrow-left-s-line'>",
                        next: "<i class='ri-arrow-right-s-line'>"
                    }
                },
                drawCallback: function() {
                    $(".dataTables_paginate > .pagination").addClass("pagination-rounded");
                }
            });

            // filter changes -> redraw table
            $('.select2').on('change', function() {
                window.repaymentTable.draw();
            });

            // Sticky Header Shadow
            $(window).scroll(function() {
                if ($(this).scrollTop() > 10) {
                    $('.sticky-action-bar').addClass('shadow-sm border-bottom');
                } else {
                    $('.sticky-action-bar').removeClass('shadow-sm border-bottom');
                }
            });

            // Payment Modal Trigger
            $(document).on('click', '.btn-payment', function() {
                var id = $(this).data('id');
                $('#paymentModal').modal('show');

                $.ajax({
                    url: "{{ url('/customer-payments') }}/" + id,
                    type: 'GET',
                    success: function(res) {

                        $('#pay-loan-no').text(res.loan_no);
                        $('#pay-cus-name').text(res.cus_name);
                        $('#pay-cus-no').text(res.cus_no);

                        $('#pay-loan-amt').text(res.loan_amt);
                        $('#pay-total-loan-amt').text(res.total_loan_amt);

                        // show today due OR total due (your original)
                        $('#pay-total-due-display').text(res.today_due);

                        // balances
                        $('#pay-penalty').text(res.penalty_balance);
                        $('#pay-other-chg').text(res.additional_balance);
                        $('#pay-outstanding').text(res.outstanding);
                        $('#pay-inst-amt').text(res.inst_amt);

                        $('#pay-loan-id').val(res.loan_id);

                        // set payment date from backend
                        $('#pay-date').val(res.today);

                        // ✅ Default paid amount logic (installment vs balance)
                        const num = (v) => {
                            if (v === null || v === undefined) return 0;
                            return parseFloat(String(v).replace(/,/g, '')) || 0;
                        };

                        const instAmt     = num(res.inst_amt);
                        const outstanding = num(res.outstanding);
                        const todayDue    = num(res.today_due);
                        const totalDue    = num(res.total_due);

                        let balanceNow = 0;
                        if (todayDue > 0) balanceNow = todayDue;
                        else if (totalDue > 0) balanceNow = totalDue;
                        else balanceNow = outstanding;

                        const defaultPay = Math.max(0, (instAmt > 0) ? Math.min(instAmt, balanceNow) : balanceNow);
                        $('#pay-input-amount').val(defaultPay.toFixed(2));

                        // ✅ savings separate condition
                        const savingActive  = String(res.saving_account_status || '').toLowerCase() === 'active';
                        const collectSep    = String(res.saving_collection_type || '') === 'collect_separately';
                        const isSepSaving   = savingActive && collectSep;

                        if (isSepSaving) {
                            $('#saving-separate-row').show();

                            // default saving amount = today_breakdown.saving (if any)
                            const sv = num(res.today_breakdown?.saving || 0);
                            $('#pay-saving-amount').val(sv.toFixed(2));
                        } else {
                            $('#saving-separate-row').hide();
                            $('#pay-saving-amount').val('');
                        }
                    }
                });
            });

            $(document).on('change', '#pay-method', function () {
                const val = $(this).val();

                $('#cheque-fields, #bank-fields').hide();
                $('#bank-load-hint').text('');

                if (val === 'Cash') {
                    destroyCompanyBankSelect2();
                    return;
                }

                if (val === 'Cheque') {
                    $('#cheque-fields').show();
                    toggleChequeAccountSection();
                    destroyCompanyBankSelect2();
                    forceNativeChequeType();
                    setTimeout(forceNativeChequeType, 50);
                    return;
                }

                if (val === 'Bank Transfer' || val === 'Bank Deposit') {
                    $('#bank-fields').show();
                    initCompanyBankSelect2();
                    loadCashAndBankAccounts();
                }
            });
            $(document).on('change', '#paymentModal select[name="cheque_type"]', function () {
                toggleChequeAccountSection();
            });


            $(document).on('change', '#upload-slip', function() {
                var fileName = $(this).val().split('\\').pop();
                if (fileName) {
                    $(this).next('button')
                        .html('<i class="bi bi-file-earmark-check me-1"></i> ' + fileName)
                        .removeClass('btn-outline-success')
                        .addClass('btn-success');
                }
            });

            // Loan Details Modal Trigger
            $(document).on('click', '.btn-loan-view', function() {
                var id = $(this).data('id');
                $('#loanDetailsModal').modal('show');
                $.ajax({
                    url: "{{ url('/customer-payments') }}/" + id,
                    type: 'GET',
                    success: function(res) {
                        $('#view-loan-no').text(res.loan_no);
                        $('#view-loan-amt').text(res.loan_amt);
                        $('#view-outstanding').text(res.outstanding);
                        $('#view-inst-amt').text(res.inst_amt);
                        $('#view-penalty').text(res.penalty);
                    }
                });
            });

            $(document).on('click', '.btn-comment, .btn-loan-log', function() {
                $('#commentsModal').modal('show');
            });

            // PAY button
            $('#btn-confirm-payment').on('click', function () {

                const form = $('#payment-form')[0];
                const formData = new FormData(form);

                Swal.fire({
                    title: 'Confirm Payment?',
                    text: "Are you sure you want to process this payment?",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#3b82f6',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: 'Yes, Pay Now!',
                    reverseButtons: true
                }).then((result) => {

                    if (!result.isConfirmed) return;

                    Swal.fire({
                        title: 'Processing Payment...',
                        text: 'Please wait',
                        allowOutsideClick: false,
                        allowEscapeKey: false,
                        didOpen: () => Swal.showLoading()
                    });

                    $('#btn-confirm-payment').prop('disabled', true);

                    $.ajax({
                        url: "{{ route('customer-payments.store') }}",
                        type: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },

                        success: function (res) {
                            Swal.close();

                            if (!res || !res.success) {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Payment Failed',
                                    text: res?.message ?? 'Unknown error',
                                    confirmButtonColor: '#ef4444'
                                });
                                $('#btn-confirm-payment').prop('disabled', false);
                                return;
                            }

                            // ✅ immediate reload (no page jump)
                            if (window.repaymentTable) {
                                window.repaymentTable.ajax.reload(null, false);
                            }

                            const b = res.breakdown || {};
                            const to2 = (v) => (parseFloat(v || 0)).toLocaleString(undefined, {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });

                            const breakdownHtml = `
                            <div class="text-start">
                                <div class="mb-2" style="font-weight:700;">Allocation Breakdown</div>
                                <table class="table table-sm mb-0">
                                    <tbody>
                                        <tr>
                                            <td class="text-muted">Penalty</td>
                                            <td class="text-end fw-bold">${to2(b.penalty)}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Other Charges</td>
                                            <td class="text-end fw-bold">${to2(b.other)}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Interest</td>
                                            <td class="text-end fw-bold">${to2(b.interest)}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Capital</td>
                                            <td class="text-end fw-bold">${to2(b.capital)}</td>
                                        </tr>
                                        <tr>
                                            <td class="text-muted">Saving</td>
                                            <td class="text-end fw-bold">${to2(b.saving)}</td>
                                        </tr>
                                        <tr class="border-top">
                                            <td class="text-dark fw-bold">Total Paid</td>
                                            <td class="text-end text-primary fw-bold">${to2(b.total)}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        `;

                            Swal.fire({
                                icon: 'success',
                                title: 'Payment Successful',
                                html: `
        <div class="mb-2">${res.message ?? 'Payment processed successfully.'}</div>
        ${breakdownHtml}
    `,
                                showCancelButton: true,
                                confirmButtonText: 'Print Receipt',
                                cancelButtonText: 'Close',
                                confirmButtonColor: '#3b82f6',
                                cancelButtonColor: '#64748b'
                            }).then((r) => {

                                if (r.isConfirmed) {

                                    const receiptData = {
                                        customer: {
                                            cus_no: $('#pay-cus-no').text(),
                                            cus_name: $('#pay-cus-name').text(),
                                        },
                                        loan: {
                                            loan_no: $('#pay-loan-no').text(),
                                            loan_amt: $('#pay-loan-amt').text(),
                                            total_loan_amt: $('#pay-total-loan-amt').text(),
                                            outstanding: $('#pay-outstanding').text(),
                                            today_due: $('#pay-total-due-display').text(),
                                        },
                                        payment: {
                                            date: $('#pay-date').val(),
                                            method: $('#pay-method').val(),
                                            paid_amount: $('#pay-input-amount').val(),
                                        },
                                        breakdown: res.breakdown || {}
                                    };

                                    fillReceiptModal(receiptData);

                                    // ✅ open receipt modal (same page)
                                    $('#receiptModal').modal('show');
                                }

                                // ✅ close payment modal smoothly
                                const $modal = $('#paymentModal');
                                $modal.addClass('modal-closing');
                                setTimeout(() => $modal.modal('hide'), 160);
                            });



                        },

                        error: function (xhr) {
                            Swal.close();

                            let msg = 'Something went wrong. Please try again.';
                            if (xhr.responseJSON) {
                                if (xhr.responseJSON.message) msg = xhr.responseJSON.message;
                                if (xhr.responseJSON.errors) msg = Object.values(xhr.responseJSON.errors)[0][0];
                            }

                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: msg,
                                confirmButtonColor: '#ef4444'
                            });

                            $('#btn-confirm-payment').prop('disabled', false);
                        }
                    });

                });
            });

            // ✅ When modal fully closed -> reload table again + reset form
            $('#paymentModal').on('hidden.bs.modal', function () {
                $(this).removeClass('modal-closing');

                if (window.repaymentTable) {
                    window.repaymentTable.ajax.reload(null, false);
                }

                $('#payment-form')[0].reset();
                $('#pay-method').val('Cash').trigger('change');
                $('#cheque-fields, #bank-fields').hide();
                $('#bank-load-hint').text('');
                $('#company-bank-select').html('<option value="">Select Collected Account</option>');
                $('#btn-confirm-payment').prop('disabled', false);

                // re-init flatpickr for modal inputs if needed
                $(".flatpickr").flatpickr({
                    dateFormat: "Y-m-d",
                    allowInput: true
                });
            });
        });

        // ✅ helper
        const num = (v) => parseFloat(String(v ?? 0).replace(/,/g,'')) || 0;
        const to2 = (v) => (parseFloat(v || 0)).toLocaleString(undefined,{minimumFractionDigits:2, maximumFractionDigits:2});

        // ✅ Fill receipt modal with data
        function fillReceiptModal(payload) {
            const b = payload.breakdown || {};

            $('#r-cus-no').text(payload.customer?.cus_no ?? '-');
            $('#r-cus-name').text(payload.customer?.cus_name ?? '-');

            $('#r-loan-no').text(payload.loan?.loan_no ?? '-');
            $('#r-loan-amt').text(to2(num(payload.loan?.loan_amt)));
            $('#r-total-loan').text(to2(num(payload.loan?.total_loan_amt)));
            $('#r-outstanding').text(to2(num(payload.loan?.outstanding)));
            $('#r-today-due').text(to2(num(payload.loan?.today_due)));

            $('#r-pay-date').text(payload.payment?.date ?? '-');
            $('#r-pay-method').text(payload.payment?.method ?? '-');
            $('#r-paid-amount').text(to2(num(payload.payment?.paid_amount)));

            $('#r-penalty').text(to2(b.penalty));
            $('#r-other').text(to2(b.other));
            $('#r-interest').text(to2(b.interest));
            $('#r-capital').text(to2(b.capital));
            $('#r-saving').text(to2(b.saving));
            $('#r-total').text(to2(b.total));

            $('#r-printed-at').text(new Date().toLocaleString());
        }

        // ✅ Print receipt in SAME page using hidden iframe (no new tab)
        function printReceiptSamePage() {
            const receiptHtml = document.getElementById('receiptPrintable').outerHTML;

            // remove old iframe if exists
            $('#print-iframe').remove();

            const iframe = document.createElement('iframe');
            iframe.id = 'print-iframe';
            iframe.style.position = 'fixed';
            iframe.style.right = '0';
            iframe.style.bottom = '0';
            iframe.style.width = '0';
            iframe.style.height = '0';
            iframe.style.border = '0';
            document.body.appendChild(iframe);

            const doc = iframe.contentWindow.document;
            doc.open();
            doc.write(`
        <!doctype html>
        <html>
        <head>
            <meta charset="utf-8">
            <title>Receipt</title>
            <style>
                @page { size: 88mm auto; margin: 4mm; }
                body { margin:0; padding:0; }
                ${$('style').map((i,s)=>s.innerHTML).get().join('\n')}
                .receipt-88{ width:80mm; }
            </style>
        </head>
        <body>
            ${receiptHtml}
            <script>
                window.onload = function(){
                    window.focus();
                    window.print();
                };
            <\/script>
        </body>
        </html>
    `);
            doc.close();

            // cleanup iframe later
            setTimeout(() => $('#print-iframe').remove(), 1000);
        }
        // ✅ Receipt Print button
        $(document).on('click', '#btn-print-receipt', function () {
            printReceiptSamePage();
        });
        function toggleChequeAccountSection() {
            const method = $('#pay-method').val();
            const ctype  = $('#paymentModal').find('select[name="cheque_type"]').val();

            // only for cheque method
            if (method !== 'Cheque') return;

            // Crossed -> need bank accounts
            if (String(ctype).toLowerCase() === 'crossed') {
                $('#bank-fields').show();
                initCompanyBankSelect2();
                loadCashAndBankAccounts(); // loads accounts into #company-bank-select
                $('#bank-load-hint').text('Select the account to deposit this crossed cheque.');
            } else {
                // Bearer -> no bank needed (cash-like)
                $('#bank-fields').hide();
                destroyCompanyBankSelect2();
                $('#company-bank-select').val('').trigger('change');
                $('#bank-load-hint').text('');
            }
        }

    </script>
@endsection
