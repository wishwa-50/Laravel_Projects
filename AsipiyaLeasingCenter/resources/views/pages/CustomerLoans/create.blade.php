@extends('layout.admin')

@section('head')
<!-- Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<!-- Reuse Customer CSS for consistent styling -->
<link href="/css/pages/customer.css" rel="stylesheet" />
<link href="/css/pages/customer-loan-create.css" rel="stylesheet" />
@vite(['resources/css/flatpickr-modern.css'])

<style>
    /* ===== OVERRIDE GLOBAL THEME PRIMARY (#4489e4) WITH BRAND BLUE (#144bb8) ===== */
    :root {
        --tz-primary: #144bb8 !important;
        --tz-link-color: #144bb8 !important;
    }

    html {
        scroll-behavior: auto !important;
    }

    /* Section highlight style */
    .section-card-active {
        border-color: #144bb8 !important;
        box-shadow: 0 0 0 3px rgba(20, 75, 184, 0.1) !important;
    }

    /* Force all primary-class elements to brand blue */
    .text-primary {
        color: #144bb8 !important;
    }

    .bg-primary {
        background-color: #144bb8 !important;
    }

    .bg-primary.bg-opacity-10 {
        background-color: rgba(20, 75, 184, 0.1) !important;
    }

    .border-primary {
        border-color: #144bb8 !important;
    }

    .btn-primary {
        background-color: #144bb8 !important;
        border-color: #144bb8 !important;
        color: #fff !important;
    }

    .btn-primary:hover {
        background-color: #0f3991 !important;
        border-color: #0f3991 !important;
    }

    .btn-outline-primary {
        color: #144bb8 !important;
        border-color: #144bb8 !important;
    }

    .btn-outline-primary:hover {
        background-color: #144bb8 !important;
        color: #fff !important;
    }

    .progress-bar.bg-primary {
        background-color: #144bb8 !important;
    }

    /* ===== HORIZONTAL STEPS ===== */
    .sidebar-step-item {
        transition: all 0.25s ease;
        border-radius: 50px;

    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: normal !important;
        padding-left: 0.75rem;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: calc(2.6rem + 2px) !important;
        right: 0.5rem;
    }

    /* ===== FORM POLISH ===== */
    .form-select-lg {
        font-size: 0.9rem;
        padding: 0.5rem 0.75rem;
    }

    /* ===== CARDS ===== */
    .card.rounded-4 {
        border-radius: 1rem !important;
    }

    /* ===== DOCUMENTS SECTION SCROLLABLE ===== */
    .doc-content-scroll {
        max-height: 400px;
        overflow-y: auto;
        overflow-x: hidden;
        padding-right: 5px;
    }

    .doc-content-scroll::-webkit-scrollbar {
        width: 6px;
    }

    .doc-content-scroll::-webkit-scrollbar-track {
        background: #f1f1f1;
        border-radius: 10px;
    }

    .doc-content-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e0;
        border-radius: 10px;
    }

    .doc-content-scroll::-webkit-scrollbar-thumb:hover {
        background: #a0aec0;
    }

    .doc-empty-state {
        border: 2px dashed #e2e8f0;
        background: #f8fafc;
        border-radius: 1.5rem;
        padding: 3rem 1.5rem;
        text-align: center;
        transition: all 0.3s ease;
    }

    .preview-box {
        border: 2px dashed #e2e8f0;
        background: #fff;
        border-radius: 1rem;
        padding: 2rem;
        min-height: 300px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        text-align: center;
    }

    .card.shadow-sm {
        /* box-shadow: 0 1px 4px rgba(0, 0, 0, 0.06) !important; */
        /* border: 1px solid rgb(125 157 173 / 60%) !important; */
    }

    .eligibility-strip {
        width: 100%;
        padding: 10px;
        border-radius: 12px;
        background: #ecfdf5;
        color: #047857;
        font-weight: 600;
        border: 1px solid #a7f3d0;
    }
</style>
@endsection

@section('content')
<div class="px-2 px-md-4 pb-5 pt-1 mt-2">

    <!-- Top Action Bar (Visible initially) -->
    <div id="top-action-bar" class="mb-3">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-3">
                <div class="row align-items-center">
                    <div class="col-sm-6">
                        <h4 class="mb-0 fw-bold">Create Loan <span class="badge bg-light text-dark ms-2 border"
                                id="loan_no_badge" style="font-size: 0.85rem; padding: 5px 10px;">LN-94265-TX</span>
                        </h4>
                        <small class="">
                            Drafting new loan application for processing
                        </small>
                    </div>
                    <div class="col-sm-6 text-sm-end mt-3 mt-sm-0 d-flex align-items-center justify-content-sm-end">
                        <span id="draft-indicator" class="text-success small fw-medium me-3 d-none">
                            <i class="bi bi-cloud-check me-1"></i> Draft saved
                        </span>
                        <button type="reset" class="btn btn-light rounded-pill px-4 fw-bold btnClose me-2"
                            onclick="window.history.back()">
                            <i class="bi bi-x me-1"></i> Cancel
                        </button>
                        <button type="submit" form="loan-form" class="btn btn-primary rounded-pill px-4 fw-bold">
                            <i class="bi bi-check-lg me-1"></i> Create Loan
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Horizontal Sticky Nav -->
    <div id="sticky-top-nav" class="sticky-top z-3 mb-4 d-none d-lg-block" style="top: 50px; transition: all 0.3s ease;">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-body p-1 mt-2">
                <div class="d-flex justify-content-between align-items-center w-100 overflow-auto pb-1 mb-1 mt-1" style="white-space: nowrap;">
                    <!-- Step 1: Customer -->
                    <a href="javascript:void(0)" class="sidebar-step-item d-flex align-items-center text-decoration-none px-2 py-1 active" onclick="scrollToSection('section-customer')">
                        <div class="icon-box rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-3 shadow-sm" style="width: 45px; height: 45px; flex-shrink: 0;">
                            <i class="bi bi-person fs-5"></i>
                        </div>
                        <div class="d-flex flex-column text-start pe-2">
                            <span class="text-primary fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">STEP 1</span>
                            <span class="text-dark fw-bold fs-6" style="line-height:1;">Customer</span>
                        </div>
                    </a>
                    <i class="bi bi-chevron-right  mx-1"></i>

                    <!-- Step 2: Product -->
                    <a href="javascript:void(0)" class="sidebar-step-item d-flex align-items-center text-decoration-none px-2 py-1" onclick="scrollToSection('section-product')">
                        <div class="icon-box rounded-circle bg-light text-dark border d-flex align-items-center justify-content-center mx-2 mx-md-3" style="width: 45px; height: 45px; flex-shrink: 0; background-color: #f8f9fa !important;">
                            <i class="bi bi-box fs-5"></i>
                        </div>
                        <div class="d-flex flex-column text-start pe-2">
                            <span class=" fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">STEP 2</span>
                            <span class="text-dark fw-bold fs-6" style="line-height:1;">Product</span>
                        </div>
                    </a>
                    <i class="bi bi-chevron-right  mx-1"></i>

                    <!-- Step 3: Summary -->
                    <a href="javascript:void(0)" class="sidebar-step-item d-flex align-items-center text-decoration-none px-2 py-1" onclick="scrollToSection('section-summary')">
                        <div class="icon-box rounded-circle bg-light text-dark border d-flex align-items-center justify-content-center mx-2 mx-md-3" style="width: 45px; height: 45px; flex-shrink: 0; background-color: #f8f9fa !important;">
                            <i class="bi bi-file-text fs-5"></i>
                        </div>
                        <div class="d-flex flex-column text-start pe-2">
                            <span class=" fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">STEP 3</span>
                            <span class="text-dark fw-bold fs-6" style="line-height:1;">Summary</span>
                        </div>
                    </a>
                    <i class="bi bi-chevron-right  mx-1"></i>

                    <!-- Step 4: Schedule -->
                    <a href="javascript:void(0)" class="sidebar-step-item d-flex align-items-center text-decoration-none px-2 py-1" onclick="scrollToSection('section-schedule')">
                        <div class="icon-box rounded-circle bg-light text-dark border d-flex align-items-center justify-content-center mx-2 mx-md-3" style="width: 45px; height: 45px; flex-shrink: 0; background-color: #f8f9fa !important;">
                            <i class="bi bi-calendar-event fs-5"></i>
                        </div>
                        <div class="d-flex flex-column text-start pe-2">
                            <span class="fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">STEP 4</span>
                            <span class="text-dark fw-bold fs-6" style="line-height:1;">Schedule</span>
                        </div>
                    </a>
                    <i class="bi bi-chevron-right  mx-1"></i>

                    <!-- Step 5: Documents -->
                    <a href="javascript:void(0)" class="sidebar-step-item d-flex align-items-center text-decoration-none px-2 py-1" onclick="scrollToSection('section-documents')">
                        <div class="icon-box rounded-circle bg-light text-dark border d-flex align-items-center justify-content-center mx-2 mx-md-3" style="width: 45px; height: 45px; flex-shrink: 0; background-color: #f8f9fa !important;">
                            <i class="bi bi-files fs-5"></i>
                        </div>
                        <div class="d-flex flex-column text-start pe-2">
                            <span class=" fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">STEP 5</span>
                            <span class="text-dark fw-bold fs-6" style="line-height:1;">Documents</span>
                        </div>
                    </a>
                    <i class="bi bi-chevron-right  mx-1"></i>

                    <!-- Step 6: Guarantors -->
                    <a href="javascript:void(0)" class="sidebar-step-item d-flex align-items-center text-decoration-none px-2 py-1" onclick="scrollToSection('section-guarantor')">
                        <div class="icon-box rounded-circle bg-light text-dark border d-flex align-items-center justify-content-center mx-2 mx-md-3" style="width: 45px; height: 45px; flex-shrink: 0; background-color: #f8f9fa !important;">
                            <i class="bi bi-shield-check fs-5"></i>
                        </div>
                        <div class="d-flex flex-column text-start pe-2">
                            <span class=" fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">STEP 6</span>
                            <span class="text-dark fw-bold fs-6" style="line-height:1;">Guarantors</span>
                        </div>
                    </a>
                    <i class="bi bi-chevron-right  mx-1"></i>

                    @if($appSettings->loan_creation_show_officer_details ?? true)
                    <!-- Step 7: Officer -->
                    <a href="javascript:void(0)" class="sidebar-step-item d-flex align-items-center text-decoration-none px-2 py-1" onclick="scrollToSection('section-officer')">
                        <div class="icon-box rounded-circle bg-light text-dark border d-flex align-items-center justify-content-center mx-2 mx-md-3" style="width: 45px; height: 45px; flex-shrink: 0; background-color: #f8f9fa !important;">
                            <i class="bi bi-person-badge fs-5"></i>
                        </div>
                        <div class="d-flex flex-column text-start">
                            <span class=" fw-bold text-uppercase" style="font-size: 0.65rem; letter-spacing: 1px;">STEP 7</span>
                            <span class="text-dark fw-bold fs-6" style="line-height:1;">Officer</span>
                        </div>
                    </a>
                    @endif
                </div>

                <!-- Global Progress -->
                <!-- <div class="d-flex flex-column flex-md-row justify-content-between align-items-center pt-3 mt-1 border-top gap-3">
                    <div class="d-flex align-items-center flex-grow-1 w-100 me-md-5">
                        <span class="text-dark fw-bold text-uppercase me-3 flex-shrink-0" style="font-size: 0.75rem; letter-spacing: 1px;">GLOBAL PROGRESS</span>
                        <div class="progress flex-grow-1 rounded-pill me-3" style="height: 6px; background-color: #e8edf7;">
                            <div class="progress-bar rounded-pill bg-primary" role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                        <span class="fw-bold flex-shrink-0" style="font-size: 0.75rem; color: #144bb8 !important;">0% COMPLETE</span>
                    </div>
                    <div class="border rounded-2 px-3 py-2 d-flex align-items-center  flex-shrink-0 bg-white shadow-sm mt-3 mt-md-0" style="min-width: max-content;">
                        <i class="bi bi-info-circle me-2 text-dark"></i>
                        <span class="small fw-medium text-dark">Next Milestone: Product Configuration</span>
                    </div>
                </div> -->
            </div>
        </div>
    </div>

    <!-- Main Layout Grid -->
    <div class="row mt-2">
        <!-- MAIN CONTENT -->
        <div class="col-12">
            <form id="loan-form" action="{{ route('customer-loans.store') }}" method="POST" novalidate
                enctype="multipart/form-data">
                @csrf

                <div>
                    {{-- ===================== SECTION 0: LOAN TYPE SELECTION ===================== --}}
                    <div class="mb-4 d-flex gap-2  fw-bold small align-items-center">
                        <i class="bi bi-info-circle"></i> Step 1: Select Loan Structure
                    </div>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="card-radio-btn h-100 w-100">
                                <input type="radio" name="loan_type" value="group" checked class="d-none"
                                    id="radio-group">
                                <div class="card h-100 mb-0 border shadow-sm rounded-4 cursor-pointer radio-card"
                                    id="card-group">
                                    <div class="card-body p-3 d-flex align-items-center position-relative">
                                        <div class="icon-box rounded-circle p-2 me-3 bg-light text-secondary d-flex align-items-center justify-content-center"
                                            style="width: 48px; height: 48px;">
                                            <i class="bi bi-people fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold fs-6 mb-1 text-dark">Group Loan</h6>
                                            <span class=" small"
                                                style="font-size: 0.8rem; line-height:1.2; display:block;">Collaborative
                                                loan structure involving multiple associated members.</span>
                                        </div>
                                        <div class="position-absolute check-icon d-none"
                                            style="top: 15px; right: 15px;">
                                            <i class="bi bi-check-circle-fill text-dark fs-5"></i>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                        <div class="col-md-6 mb-2 mb-md-0">
                            <label class="card-radio-btn h-100 w-100">
                                <input type="radio" name="loan_type" value="individual" class="d-none"
                                    id="radio-individual">
                                <div class="card h-100 mb-0 border shadow-sm rounded-4 cursor-pointer radio-card"
                                    id="card-individual"
                                    style="border-color:#144bb8 !important; background-color: #f8faff;">
                                    <div class="card-body p-3 d-flex align-items-center position-relative">
                                        <div class="icon-box rounded-circle p-2 me-3 bg-primary text-white d-flex align-items-center justify-content-center shadow-sm"
                                            style="width: 48px; height: 48px;">
                                            <i class="bi bi-person fs-5"></i>
                                        </div>
                                        <div>
                                            <h6 class="fw-bold fs-6 mb-1 text-primary">Individual Loan</h6>
                                            <span class=" small"
                                                style="font-size: 0.8rem; line-height:1.2; display:block;">Standard
                                                loan application for a single primary customer entity.</span>
                                        </div>
                                        <div class="position-absolute check-icon" style="top: 15px; right: 15px;">
                                            <i class="bi bi-check-circle-fill text-dark fs-5"></i>
                                        </div>
                                    </div>
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- ===================== SECTION 1: CUSTOMER DETAILS ===================== --}}
                    <div class="card border border-2 shadow-sm rounded-4 mb-3">
                        <div class="mb-4 d-flex align-items-center text-primary fw-bold text-uppercase border-bottom pb-2 pt-3 px-3"
                            id="section-customer">
                            <i class="bi bi-person-circle me-2 fs-5"></i> Customer Management Section
                        </div>
                        <div class="card-body p-3">
                            <div class="row">
                                <div class="col-md-7 pe-md-4">
                                    <div class="row g-3 mb-4">
                                        <div class="col-md-6" id="row-route">
                                            <label class="form-label text-dark fw-bold small text-uppercase mb-1"><i
                                                    class="bi bi-geo-alt me-1"></i> Assign Route</label>
                                            <select class="form-select form-select-lg select2" name="route_id"
                                                id="route_id" data-placeholder="Select Deployment Route">
                                                <option value="">Select Deployment Route</option>
                                                @foreach ($routes as $route)
                                                <option value="{{ $route->id }}"
                                                    data-collection-type="{{ $route->collection_type }}"
                                                    data-collection-day-name="{{ $route->collection_day_name }}"
                                                    data-collection-day-index="{{ $route->collection_day_index }}"
                                                    data-collection-date-raw="{{ $route->collection_date_raw }}">
                                                    {{ $route->route_name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6" id="row-center" style="display: none;">
                                            <label class="form-label text-dark fw-bold small text-uppercase mb-1"><i
                                                    class="bi bi-pin-map me-1"></i> Center</label>
                                            <select class="form-select form-select-lg select2" name="center_id"
                                                id="center_id" data-placeholder="Select Center">
                                                <option value="">Select Center</option>
                                                @foreach ($centers as $center)
                                                <option value="{{ $center->id }}">{{ $center->center_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6" id="row-group" style="display: none;">
                                            <label class="form-label text-dark fw-bold small text-uppercase mb-1"><i
                                                    class="bi bi-people me-1"></i> Group</label>
                                            <select class="form-select form-select-lg select2" name="group_id"
                                                id="group_id" data-placeholder="Select Group">
                                                <option value="">Select Group</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6" id="row-customer">
                                            <label class="form-label text-dark fw-bold small text-uppercase mb-1"><i
                                                    class="bi bi-person me-1"></i> Primary Customer</label>
                                            <select class="form-select form-select-lg select2" name="customer_id"
                                                id="customer_id" data-placeholder="Identify Registered Customer">
                                                <option value="">Identify Registered Customer</option>
                                                @foreach ($customers as $customer)
                                                @php
                                                $savings = [];
                                                if (!empty($customer->external_data)) {
                                                $extBanks = $customer->external_data['customerBankAccounts'] ?? ($customer->external_data['bankAccounts'] ?? []);
                                                foreach ($extBanks as $eb) {
                                                $savings[] = [
                                                'id' => $eb['idCustomers_Bank_Accounts'] ?? uniqid(),
                                                'bank_name' => $eb['Bank'] ?? 'N/A',
                                                'account_no' => $eb['Account_Number'] ?? 'N/A',
                                                'balance' => $eb['balance'] ?? 0,
                                                ];
                                                }
                                                }
                                                $address = implode(', ', array_filter([
                                                $customer->per_address_line_1,
                                                $customer->per_address_line_2,
                                                $customer->per_address_line_3
                                                ]));
                                                @endphp
                                                <option value="{{ $customer->id }}"
                                                    data-code="{{ $customer->customer_code }}"
                                                    data-nic="{{ $customer->new_nic }}"
                                                    data-contact="{{ $customer->contact_no }}"
                                                    data-name="{{ $customer->full_name }}"
                                                    data-acc-center-id="{{ $customer->acc_center_cus_id }}"
                                                    data-photo="{{ $customer->external_data['customer'][0]['Customer_Photo'] ?? $customer->external_data['Photo'] ?? $customer->external_data['Customer_Photo'] ?? '' }}"
                                                    data-address="{{ $address }}"
                                                    data-loans="{{ $customer->active_loans_count ?? 0 }}"
                                                    data-savings="{{ json_encode($savings) }}">
                                                    {{ $customer->full_name ?? 'N/A' }} - {{ $customer->new_nic ?? 'N/A' }} - {{ $customer->contact_no }} - {{ $customer->customer_code }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label text-dark fw-bold small text-uppercase mb-1"><i
                                                class="bi bi-bank2 me-1"></i> Associated Bank Account</label>
                                        <div class="d-flex gap-2">
                                            <div class="flex-grow-1">
                                                <select class="form-select form-select-lg select2" name="bank_account_id"
                                                    data-placeholder="Select Verification Account">
                                                    <option value="">Select Verification Account</option>
                                                </select>
                                            </div>
                                            <button type="button" class="btn btn-primary px-3 d-flex align-items-center gap-1 fw-bold" id="btn-show-add-bank-loan" style="background-color: #4489e4; border-color: #4489e4; min-width: 120px;">
                                                <i class="bi bi-plus fs-5"></i> Add Bank
                                            </button>
                                        </div>
                                    </div>
                                    <div class="mt-4 pt-4 border-top">
                                        <div class="d-flex justify-content-between "
                                            style="font-size: 0.75rem;">
                                            <span class="fst-italic text-muted">* All selections are logged for compliance
                                                audits.</span>
                                            <span class="fst-italic text-muted"><span class="bg-success rounded-circle d-inline-block me-1" style="width: 8px; height: 8px;"></span> System Online</span>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-5 ps-md-4 mt-4 mt-md-0 d-flex flex-column h-100">
                                    <div class="card border shadow-sm rounded-4 flex-grow-1" style="background-color: #ffffff; border-color: #e2e8f0 !important;">
                                        <div class="card-body p-4 d-flex flex-column">
                                            <div class="row g-0 flex-grow-1">
                                                <!-- Left Section: Profile Overview -->
                                                <div class="col-md-5 d-flex flex-column align-items-center text-center border-end pe-md-4">
                                                    <!-- Bottom Action: Eligibility Status -->
                                                    <div class="eligibility-strip mt-0 mb-2">
                                                        <i class="bi bi-shield-check me-2"></i>
                                                        Eligible for Loan
                                                    </div>
                                                    <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3 overflow-hidden shadow-sm"
                                                        style="width: 140px; height: 140px; border: 4px solid #f8f9fa;">
                                                        <i class="bi bi-person fs-1 text-secondary d-none" id="cust-photo-icon"></i>
                                                        <img src="/assets/images/dummy-customer.png" id="cust-photo-img"
                                                            class="w-100 h-100 object-fit-cover" alt="Customer Photo"
                                                            onerror="this.src='https://ui-avatars.com/api/?name=User&background=f8f9fa&color=a0aec0&size=128'">
                                                    </div>
                                                    <h5 class="fw-bold mb-1 text-dark" id="cust-name-display" style="font-size: 1.1rem;">No Profile Selected</h5>
                                                    <p class="text-muted small fw-bold text-uppercase mb-4"
                                                        style="letter-spacing: 1px; font-size: 0.65rem;">AWAITING SELECTION</p>

                                                    <div class="w-100 mt-auto">
                                                        <button type="button" id="btn-view-kyc"
                                                            class="btn btn-outline-primary rounded-3 w-100 py-2 fw-medium disabled" style="border: 1px solid #4489e4; color: #4489e4; font-size: 0.8rem;">
                                                            <i class="bi bi-box-arrow-up-right me-1"></i> View KYC Profile
                                                        </button>
                                                    </div>
                                                </div>

                                                <!-- Right Section: Detailed Information -->
                                                <div class="col-md-7 ps-md-4 d-flex flex-column justify-content-center">
                                                    <div class="py-1">
                                                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2 align-items-center">
                                                            <span class="text-muted fw-medium d-flex align-items-center small"><i class="bi bi-person me-2 fs-6"></i>Full Name</span>
                                                            <span class="text-dark fw-bold small" id="cust-name">-</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2 align-items-center">
                                                            <span class="text-muted fw-medium d-flex align-items-center small"><i class="bi bi-credit-card-2-front me-2 fs-6"></i>NIC / National ID</span>
                                                            <span class="text-dark fw-bold small" id="cust-nic">-</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2 align-items-center">
                                                            <span class="text-muted fw-medium d-flex align-items-center small"><i class="bi bi-telephone me-2 fs-6"></i>Contact</span>
                                                            <span class="text-dark fw-bold small" id="cust-contact">-</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2 align-items-center">
                                                            <span class="text-muted fw-medium d-flex align-items-center small"><i class="bi bi-geo-alt me-2 fs-6"></i>Address</span>
                                                            <span class="text-dark fw-bold text-end small" id="cust-address">-</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between mb-3 border-bottom pb-2 align-items-center">
                                                            <span class="text-muted fw-medium d-flex align-items-center small"><i class="bi bi-briefcase me-2 fs-6"></i>Ongoing Loans</span>
                                                            <span class="text-dark fw-bold small" id="cust-loans">0</span>
                                                        </div>
                                                        <div class="d-flex justify-content-between align-items-center">
                                                            <span class="text-muted fw-medium d-flex align-items-center small"><i class="bi bi-wallet2 me-2 fs-6"></i>Total Savings</span>
                                                            <span class="text-primary fw-bold" id="cust-savings">0.00</span>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>


                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Step Navigation -->
                            <div class="d-flex justify-content-between mt-4 border-top pt-3">
                                <button type="button" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm text-secondary" onclick="saveDraft(); window.scrollTo({top: 0, behavior: 'smooth'})">
                                    <i class="bi bi-arrow-left me-2"></i> Previous
                                </button>
                                <button type="button" class="btn rounded-pill px-5 fw-bold text-white shadow-sm" style="background-color: #e28e67;" onclick="saveDraft(); scrollToSection('section-product')">
                                    Save & Next <i class="bi bi-arrow-right ms-2"></i>
                                </button>
                            </div>

                        </div>
                    </div>

                    <div class="row">

                        <div class="col-8">
                            {{-- ===================== SECTION 2: PRODUCT & LOAN ===================== --}}

                            @if($appSettings->loan_creation_show_product_details ?? true)
                            <div class="card border-0 shadow-sm rounded-4 mb-3 bg-light p-3">
                                <div class="mb-1 d-flex align-items-center fw-bold text-uppercase border-bottom pb-1"
                                    id="section-product" style="color: #4a5568;">
                                    <span class="bg-primary bg-opacity-10 text-primary p-2 rounded-1 me-2"><i
                                            class="bi bi-box fs-5"></i></span> PRODUCT & LOAN DETAILS
                                </div>

                                <div class="card-body p-1 p-md-1">
                                    <div class="row">
                                        <div class="col-md-8 bg-white p-2 rounded-4 shadow-sm">
                                            <div class="row g-4 mb-1">
                                                @if($appSettings->lc_show_product ?? true)
                                                <div class="col-md-6">
                                                    <label
                                                        class="form-label text-dark fw-bold small text-uppercase mb-1">Product</label>
                                                    <select class="form-select select2" name="product_id" id="product_id"
                                                        data-placeholder="Select Product">
                                                        <option value="">Select Product</option>
                                                        @foreach ($products as $product)
                                                        <option value="{{ $product->id }}">{{ $product->product_name }}
                                                        </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                @endif

                                                @if($appSettings->lc_show_product_item ?? true)
                                                <div class="col-md-6">
                                                    <label
                                                        class="form-label text-dark fw-bold small text-uppercase mb-1">Product
                                                        Item</label>
                                                    <select class="form-select select2" name="product_item_id"
                                                        id="product_item_id" data-placeholder="Select Item">
                                                        <option value="">Select Item</option>
                                                    </select>
                                                </div>
                                                @endif

                                                @if($appSettings->lc_show_loan_amount ?? true)
                                                <div class="col-md-6">
                                                    <label class="form-label text-dark fw-bold small text-uppercase mb-1">Loan
                                                        Amount (LKR)</label>
                                                    <div
                                                        class="input-group input-group-lg shadow-sm border rounded-2 overflow-hidden">
                                                        <input type="number"
                                                            class="form-control border-0 fw-bold bg-white "
                                                            name="loan_amount" value="0.00" id="input_loan_amount">
                                                        <span class="input-group-text bg-white border-0 fw-bold fs-6"
                                                            id="lbl_loan_amount_unit">LKR</span>
                                                    </div>
                                                    <small class=" fw-medium d-block mt-1" id="help_loan_amount"
                                                        style="font-size:0.7rem;">Min: - | Max: -</small>
                                                </div>
                                                @endif

                                                @if($appSettings->lc_show_loan_period ?? true)
                                                <div class="col-md-6">
                                                    <label class="form-label text-dark fw-bold small text-uppercase mb-1">Loan
                                                        Period</label>
                                                    <div
                                                        class="input-group input-group-lg shadow-sm border rounded-2 overflow-hidden">
                                                        <input type="number"
                                                            class="form-control border-0 bg-white "
                                                            name="loan_period" value="" id="input_loan_period">
                                                        <span class="input-group-text bg-white border-0 fw-bold fs-6"
                                                            id="lbl_loan_period_unit">Months</span>
                                                    </div>
                                                    <small class="fw-medium d-block mt-1" id="help_loan_period"
                                                        style="font-size:0.7rem;">Min: - | Max: -</small>
                                                </div>
                                                @endif

                                                @if($appSettings->lc_show_interest_rate ?? true)
                                                <div class="col-md-6">
                                                    <label
                                                        class="form-label text-dark fw-bold small text-uppercase mb-1">Interest
                                                        Rate (%)</label>
                                                    <div
                                                        class="input-group input-group-lg shadow-sm border rounded-2 overflow-hidden">
                                                        <input type="number" step="0.01"
                                                            class="form-control border-0 bg-white "
                                                            name="interest_rate" value="" id="input_interest_rate">
                                                        <span class="input-group-text bg-white border-0 fw-bold fs-6"
                                                            id="lbl_interest_rate_unit">% / month</span>
                                                    </div>
                                                    <small class=" fw-medium d-block mt-1" id="help_interest_rate"
                                                        style="font-size:0.7rem;">Min: - | Max: -</small>
                                                </div>
                                                @endif

                                                @if($appSettings->lc_show_collection_period ?? true)
                                                <div class="col-md-6">
                                                    <label
                                                        class="form-label text-dark fw-bold small text-uppercase mb-1">Collection
                                                        Period</label>
                                                    <div
                                                        class="input-group input-group-lg shadow-sm border rounded-2 overflow-hidden">
                                                        <input type="number"
                                                            class="form-control border-0 bg-white "
                                                            name="collection_period" value=""
                                                            id="input_collection_period">
                                                        <span class="input-group-text bg-white border-0 fw-bold fs-6"
                                                            id="lbl_collection_period_unit">Weeks</span>
                                                    </div>
                                                    <small class="fw-medium d-block mt-1"
                                                        id="help_collection_period" style="font-size:0.7rem;">Min: - | Max:
                                                        -</small>
                                                </div>
                                                @endif
                                            </div>

                                            @if($appSettings->lc_show_config_grid ?? true)
                                            <hr class="opacity-25 my-3">

                                            <!-- Configuration Info Grid -->
                                            <div class="row g-1 small">
                                                <div class="col-md-6">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Penalty Method:</span>
                                                        <span class="fw-bold text-dark" id="conf_penalty_method">—</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Penalty Rate:</span>
                                                        <span class="fw-bold text-dark" id="conf_penalty_rate">—</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Saving Account:</span>
                                                        <span class="fw-bold text-dark" id="conf_saving_status">—</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between">
                                                        <span>Saving Amount:</span>
                                                        <span class="fw-bold text-dark" id="conf_saving_amount">—</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Saving Collection:</span>
                                                        <span class="fw-bold text-dark" id="conf_saving_collection">—</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Saving Interest:</span>
                                                        <span class="fw-bold text-dark" id="conf_saving_interest">—</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between mb-2">
                                                        <span>Saving Interest Calc:</span>
                                                        <span class="fw-bold text-dark" id="conf_saving_int_calc">—</span>
                                                    </div>
                                                    <div class="d-flex justify-content-between">
                                                        <span>Recovery Account:</span>
                                                        <span class="fw-bold text-dark" id="conf_recovery_status">—</span>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                        </div>

                                        <div class="col-md-4 ps-md-4 mt-4 mt-md-0 d-flex flex-column gap-3">
                                            @if($appSettings->lc_show_item_info ?? true)
                                            <div class="p-4 rounded-4" style="background-color: #e2e8f0;">
                                                <h6 class="fw-bold mb-3 d-flex align-items-center text-dark"><i
                                                        class="bi bi-info-circle me-2 text-primary"></i> SELECTED ITEM DETAILS
                                                </h6>
                                                <table class="table table-sm table-borderless mb-0 w-100"
                                                    style="background:transparent;">
                                                    <tbody>
                                                        <tr>
                                                            <td class=" ps-0 pb-2">Code:</td>
                                                            <td class="fw-bold text-end pe-0 pb-2 text-dark" id="prod-code">—
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <td class=" ps-0 pb-2">Method:</td>
                                                            <td class="fw-bold text-end pe-0 pb-2 text-dark" id="prod-method">
                                                                —</td>
                                                        </tr>
                                                        <tr>
                                                            <td class=" ps-0 pb-2">Min Amt:</td>
                                                            <td class="fw-bold text-end pe-0 pb-2 text-dark"
                                                                id="info-min-amt">—</td>
                                                        </tr>
                                                        <tr>
                                                            <td class=" ps-0 pb-2">Max Amt:</td>
                                                            <td class="fw-bold text-end pe-0 pb-2 text-dark"
                                                                id="info-max-amt">—</td>
                                                        </tr>
                                                        @if($appSettings->lc_show_interest_rate ?? true)
                                                        <tr>
                                                            <td class=" ps-0 pb-2">Int. Rate:</td>
                                                            <td class="fw-bold text-end pe-0 pb-2 text-dark"
                                                                id="info-int-rate">—</td>
                                                        </tr>
                                                        @endif
                                                        <tr>
                                                            <td class=" ps-0 pb-0">Max Term:</td>
                                                            <td class="fw-bold text-end pe-0 pb-0 text-dark"
                                                                id="info-max-term">—</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>

                                            <div class="p-4 rounded-4 border border-primary border-opacity-25"
                                                style="background-color: #f0f7ff; border-style: dashed !important;">
                                                <div class="text-center text-primary">
                                                    <i class="bi bi-calculator fs-2 mb-2 d-block opacity-75"></i>
                                                    <h6 class="fw-bold mb-1">Calculation Assistant</h6>
                                                    <span class="small opacity-75 d-block lh-sm"
                                                        style="font-size:0.75rem;">Adjust fields to see real-time updates in
                                                        the summary section.</span>
                                                </div>
                                            </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>

                                <!-- Step Navigation -->
                                <div class="mt-4 border-top pt-3 d-flex justify-content-between text-secondary">
                                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm text-secondary" onclick="saveDraft(); scrollToSection('section-customer')">
                                        <i class="bi bi-arrow-left me-2"></i> Previous
                                    </button>
                                    <button type="button" class="btn rounded-pill px-5 fw-bold text-white shadow-sm" style="background-color: #e28e67;" onclick="saveDraft(); scrollToSection('section-summary')">
                                        Save & Next <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                            @endif
                        </div>

                        <div class="col-4">
                            {{-- ===================== SECTION 3: SUMMARY ===================== --}}
                            <div class="card border-0 shadow-sm rounded-4 mb-3 p-3">
                                <div class="mb-1 d-flex align-items-center fw-bold text-uppercase border-bottom pb-1"
                                    id="section-summary" style="color: #4a5568;">
                                    <span class="bg-primary bg-opacity-10 text-primary p-2 rounded-1 me-2"><i
                                            class="bi bi-calculator fs-5"></i></span> LOAN SUMMARY
                                </div>

                                <div class="card-body p-0" style="padding-bottom: 35px !important;">
                                    <!-- Use list group for cleaner rows -->
                                    <ul class="list-group list-group-flush rounded-4">
                                        @if($appSettings->lc_show_summary_capital ?? true)
                                        <li
                                            class="list-group-item d-flex justify-content-between align-items-center p-2 px-3 border-bottom-0">
                                            <span class=" small fw-bold">Loan Capital Amount</span>
                                            <span class="fw-bold fs-6" id="c_loan_capital">0.00 LKR</span>
                                        </li>
                                        @endif

                                        @if($appSettings->lc_show_summary_interest ?? true)
                                        <li
                                            class="list-group-item d-flex justify-content-between align-items-center p-2 px-3 border-bottom-0">
                                            <span class=" small fw-bold">Loan Interest Amount</span>
                                            <span class="fw-bold fs-6" id="c_loan_interest">0.00 LKR</span>
                                        </li>
                                        @endif

                                        @if($appSettings->lc_show_summary_sub_total ?? true)
                                        <li class="list-group-item d-flex justify-content-between align-items-center p-2 px-3 mb-2"
                                            style="background-color: #f8f9fa;">
                                            <span class="text-dark fw-bold">Sub Total</span>
                                            <span class="fw-bold fs-6 text-dark" id="c_sub_total">0.00 LKR</span>
                                        </li>
                                        @endif

                                        @if($appSettings->lc_show_summary_installment_charges ?? true)
                                        <li
                                            class="list-group-item d-flex justify-content-between align-items-center p-2 px-3 border-bottom-0">
                                            <span class=" small fw-bold">Installment Other Charges</span>
                                            <span class="fw-bold fs-6" id="c_installment_charges">0.00 LKR</span>
                                        </li>
                                        @endif

                                        @if($appSettings->lc_show_summary_saving ?? true)
                                        <li class="list-group-item d-flex justify-content-between align-items-center p-2 px-3 border-bottom-0">
                                            <span class=" small fw-bold">Saving Amount</span>
                                            <span class="fw-bold fs-6" id="c_saving_total">0.00 LKR</span>
                                        </li>
                                        @endif

                                        @if($appSettings->lc_show_summary_net_total ?? true)
                                        <li class="list-group-item d-flex justify-content-between align-items-center p-2 px-3 mb-2"
                                            style="background-color: #f0f7ff;">
                                            <span class="text-primary fw-bold">Net Total</span>
                                            <span class="fw-bold fs-5 text-primary" id="c_net_total">0.00 LKR</span>
                                        </li>
                                        @endif

                                        @if($appSettings->lc_show_summary_installment_amount ?? true)
                                        <li
                                            class="list-group-item d-flex justify-content-between align-items-center p-2 px-3 border-bottom-0">
                                            <span class="small fw-bold">Installment Amount</span>
                                            <span class="fw-bold fs-6 text-dark" id="c_installment_amount">0.00 LKR</span>
                                        </li>
                                        @endif

                                        @if($appSettings->lc_show_summary_disbursement_charges ?? true)
                                        <li class="list-group-item p-3">
                                            <div class="row align-items-center">
                                                <div class="col-md-6 mb-2">
                                                    <span class="small fw-bold d-block">Disbursement Other Charges</span>
                                                    <div style="width: 300px;">
                                                        <select class="form-select select2 border rounded-3 mb-2 mt-2"
                                                            id="c_disbursement_charges_select">
                                                            <option value="deduct_from_disbursement">Deduct from disbursement
                                                            </option>
                                                            <option value="separate">Separate</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 d-flex align-items-center justify-content-md-end gap-3 mt-2">
                                                    <span class="fw-bold text-dark fs-5" id="c_disbursement_charges_val">0.00
                                                        LKR</span>
                                                </div>
                                            </div>
                                        </li>
                                        @endif

                                        @if($appSettings->lc_show_summary_disbursement_net ?? true)
                                        <li class="list-group-item d-flex justify-content-between align-items-center p-2 pt-3"
                                            style="background-color: #f8faff; border-bottom-left-radius: 1rem; border-bottom-right-radius: 1rem;">
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3"
                                                    style="width:40px; height:40px;">
                                                    <i class="bi bi-currency-dollar text-primary fs-5"></i>
                                                </div>
                                                <div>
                                                    <span class="text-dark fw-bold d-block fs-7">Disbursement Amount</span>
                                                    <span class="" style="font-size: 0.5rem;">Amount after all deductions.</span>
                                                </div>
                                            </div>
                                            <span class="fw-bolder fs-4 text-primary" id="c_disbursement_net">0.00 LKR</span>
                                        </li>
                                        @endif
                                    </ul>
                                <!-- Step Navigation -->
                                <div class="mt-4 border-top pt-3 text-end">
                                    <button type="button" class="btn rounded-pill px-5 fw-bold text-white shadow-sm" style="background-color: #e28e67;" onclick="saveDraft(); scrollToSection('section-documents')">
                                        Save & Next <i class="bi bi-arrow-right ms-2"></i>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-5">
                            {{-- ===================== OTHER CARDS ===================== --}}
                            <!-- Other Charges -->
                            <div class="card border border-2 shadow-sm rounded-4 mb-3">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center fw-bold small text-uppercase mb-3">
                                        <span class="bg-primary bg-opacity-10 text-primary p-2 rounded-1 me-2"><i
                                                class="bi bi-dash-square fs-5"></i></span> LOAN OTHER CHARGES
                                    </div>
                                    <!-- Minimal borderless table for charges -->
                                    <table class="table table-sm table-borderless align-middle mb-4">
                                        <thead style="border-bottom: 2px solid #f8f9fa;">
                                            <tr class="small fw-bold text-dark">
                                                <th class="py-3">DESCRIPTION</th>
                                                <th class="py-3">DEDUCTION TYPE</th>
                                                <th class="py-3 text-end">AMOUNT</th>
                                            </tr>
                                        </thead>
                                        <tbody id="other_charges_tbody" class="small ">
                                            <!-- Dynamic Charges -->
                                        </tbody>
                                    </table>

                                    <div class="text-end border-top pt-3 d-flex justify-content-end align-items-center">
                                        <span class=" small me-3">Estimated Total Surcharges:</span>
                                        <span class="fw-bold text-primary fs-6" id="total_estimated_surcharges">0.00
                                            LKR</span>
                                    </div>

                                    <!-- Detailed totals hidden/available to JS if needed, simplifying based on UI -->
                                    <div class="d-none">
                                        <span id="oc_disbursement_total">0.00</span>
                                        <span id="oc_first_inst_total">0.00</span>THIS
                                        <span id="oc_installment_total">0.00</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Documents Section -->
                            <div class="card border shadow-sm rounded-4 mb-1" id="section-documents">
                                <div class="card-body p-3 p-md-4">

                                    <!-- Header -->
                                    <div class="d-flex align-items-start gap-3 mb-3">
                                        <div class="rounded-3 bg-primary bg-opacity-10 d-flex align-items-center justify-content-center flex-shrink-0"
                                            style="width:40px;height:40px;">
                                            <i class="bi bi-file-earmark-text text-primary fs-5"></i>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h5 class="fw-bold mb-1 text-dark">Documents</h5>
                                            <div class="text-muted small">Manage and upload your required documentation</div>
                                        </div>
                                    </div>

                                    <hr class="opacity-25 my-3">

                                    <!-- Content -->
                                    <div class="doc-content-scroll">
                                        <div class="row g-4 align-items-stretch">
                                            <!-- LEFT: Requirements -->
                                            <div class="col-12 col-lg-7">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h6 class="small fw-bold ls-1 text-uppercase mb-0">Requirements</h6>
                                                    <span class="badge bg-light text-dark border fw-medium" style="font-size: 0.7rem;">Step 5.1</span>
                                                </div>

                                                <div id="product-documents-list-placeholder" class="doc-empty-state shadow-sm">
                                                    <div class="rounded-pill bg-white shadow-sm p-3 mb-3 d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                                                        <i class="bi bi-folder2-open fs-2 text-primary opacity-75"></i>
                                                    </div>
                                                    <div class="fw-bold text-dark mb-1">Awaiting Selection</div>
                                                    <p class="small text-muted mb-4 mx-auto" style="max-width: 250px;">
                                                        Requirements will appear once a category is selected.
                                                    </p>
                                                    <button type="button" class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm" onclick="scrollToSection('section-product')">
                                                        <i class="bi bi-list-ul me-2"></i> Select category
                                                    </button>
                                                </div>

                                                <div id="doc-requirements-list" class="d-flex flex-column gap-2">
                                                    <!-- Rendered dynamically by JS -->
                                                </div>
                                            </div>

                                            <!-- RIGHT: Preview -->
                                            <div class="col-12 col-lg-5">
                                                <div class="d-flex justify-content-between align-items-center mb-3">
                                                    <h6 class="small fw-bold ls-1 text-uppercase mb-0">Preview</h6>
                                                    <span class="badge bg-light text-dark border fw-medium" style="font-size: 0.7rem;">Step 5.2</span>
                                                </div>

                                                <div id="doc-preview-container" class="d-flex flex-wrap align-content-start gap-3 p-4 rounded-4" style="border: 2px dashed #e2e8f0; min-height: 250px; background-color: #fcfcfd;">
                                                    <div id="doc-preview-empty" class="text-center w-100 mt-4">
                                                        <div class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3 mx-auto" style="width: 50px; height: 50px; border: 1px solid #e2e8f0;">
                                                            <i class="bi bi-eye text-muted fs-4"></i>
                                                        </div>
                                                        <div class="preview-empty text-muted small fw-medium">Select file to preview</div>
                                                    </div>

                                                    <!-- Content injected by JS -->
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Step Navigation -->
                                    <div class="d-flex justify-content-between mt-4 border-top pt-3">
                                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm text-secondary" onclick="saveDraft(); scrollToSection('section-summary')">
                                            <i class="bi bi-arrow-left me-2"></i> Previous
                                        </button>
                                        <button type="button" class="btn rounded-pill px-5 fw-bold text-white shadow-sm" style="background-color: #e28e67;" onclick="saveDraft(); scrollToSection('section-schedule')">
                                            Save & Next <i class="bi bi-arrow-right ms-2"></i>
                                        </button>
                                    </div>

                                </div>
                            </div>
                        </div>

                        <!-- Add Bank Modal for Loan Creation -->
                        <div class="modal fade" id="addBankModalLoan" aria-labelledby="addBankModalLoanLabel" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content border-0 shadow-lg rounded-4 bg-white" style="overflow: hidden;">
                                    <div class="modal-header bg-white border-bottom-0 pb-0 pt-4 px-4">
                                        <h5 class="modal-title fw-bold text-primary d-flex align-items-center" id="addBankModalLoanLabel">
                                            <i class="ri-add-circle-line text-primary me-2 fs-4"></i>Add New Bank Account
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body bg-white px-4 pt-3 pb-4">
                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label fw-bold small text-uppercase" style="color: #4b5563;font-size: 0.7rem;letter-spacing: 0.5px;">Bank Name</label>
                                                <select id="loan_new_bank_name" class="form-select border-1 shadow-sm">
                                                    <option value="">Search Bank...</option>
                                                    @foreach ($banks ?? [] as $b)
                                                    <option value="{{ $b['code'] }}">{{ $b['name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-bold small text-uppercase" style="color: #4b5563;font-size: 0.7rem;letter-spacing: 0.5px;">Branch</label>
                                                <select id="loan_new_branch" class="form-select border-1 shadow-sm" disabled>
                                                    <option value="">Select Branch</option>
                                                </select>
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-bold small text-uppercase" style="color: #4b5563;font-size: 0.7rem;letter-spacing: 0.5px;">Account Number</label>
                                                <input type="text" id="loan_new_account_number" class="form-control" placeholder="Enter account number" style="border-radius: 8px;">
                                            </div>
                                            <div class="col-12">
                                                <label class="form-label fw-bold small text-uppercase" style="color: #4b5563;font-size: 0.7rem;letter-spacing: 0.5px;">Account Holder Name</label>
                                                <input type="text" id="loan_new_account_name" class="form-control" placeholder="Enter holder name" style="border-radius: 8px;">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-top-0 bg-white px-4 pb-4 pt-0">
                                        <button type="button" class="btn btn-light px-4 rounded-pill border fw-medium" data-bs-dismiss="modal">Cancel</button>
                                        <button type="button" class="btn btn-primary px-4 rounded-pill shadow-sm fw-medium" id="loanSaveNewBankBtn" style="background-color: #4f46e5; border-color: #4f46e5;">Save Account</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Document Preview Modal -->
                        <div class="modal fade" id="documentPreviewModal" aria-hidden="true" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered modal-lg">
                                <div class="modal-content border-0 shadow-lg rounded-4 bg-white" style="overflow: hidden;">
                                    <div class="modal-header bg-white border-bottom-0 pb-0 pt-4 px-4">
                                        <h5 class="modal-title fw-bold text-dark d-flex align-items-center" id="documentPreviewModalTitle">
                                            Document Preview
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <div class="modal-body bg-light px-4 py-4 d-flex justify-content-center align-items-center" style="min-height: 400px; max-height: 70vh; overflow-y: auto;">
                                        <!-- Container dynamically populated by JS with either <img> or <object> -->
                                        <div id="documentPreviewContent" class="w-100 text-center"></div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-7">
                            {{-- ===================== SECTION 4: SCHEDULE ===================== --}}
                            <div class="card border border-2 shadow-sm rounded-4 mb-2 p-2" id="section-schedule">
                                <div class="card-body p-2 p-md-4">
                                    <div class="row align-items-center">
                                        <div class="col-md-7 mb-3 mb-md-0">
                                            <label class="form-label text-dark fw-bold small text-uppercase mb-2">1ST
                                                COLLECTION DATE</label>
                                            <div class="d-flex gap-2">
                                                <!-- Hidden normally, populated by JS if product requires day select -->
                                                <div id="day_select_wrapper"
                                                    style="display: none; flex: 1; max-width: 250px;">
                                                    <select class="form-select select2 border-0 bg-light"
                                                        id="collection_day_select" name="collection_day"
                                                        data-placeholder="Select Day">
                                                        <option value="">Select Day</option>
                                                        @foreach ($collectionDays as $day => $status)
                                                        @if ($status)
                                                        <option value="{{ $day }}">{{ ucfirst($day) }}
                                                        </option>
                                                        @endif
                                                        @endforeach
                                                    </select>
                                                </div>

                                                <div class="input-group border rounded-3 overflow-hidden flex "
                                                    style="max-width: 300px;">
                                                    <span class="input-group-text bg-white border-0 "><i
                                                            class="bi bi-calendar"></i></span>
                                                    <input type="text" class="form-control border-0 bg-white"
                                                        name="first_collection_date" id="first_collection_date"
                                                        placeholder="Select Date">
                                                    <div class="invalid-feedback" id="date-error">
                                                        Please select a 1st Collection Date
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-5 text-md-end">
                                            <button type="button"
                                                class="btn btn-primary rounded-pill px-4 py-2 fw-medium shadow-sm"
                                                id="btn_generate_schedule">
                                                <i class="bi bi-arrow-repeat me-1"></i> Generate Schedule
                                            </button>
                                        </div>
                                    </div>

                                    <div class="table-responsive mt-2" style="display: none;">
                                        <table class="table table-bordered table-striped text-center align-middle small w-100"
                                            id="schedule_table">
                                            <thead class="bg-light ">
                                                <tr>
                                                    <th>No</th>
                                                    <th>Due Date</th>
                                                    <th>Collection Date</th>
                                                    <th>Capital</th>
                                                    <th>Interest</th>
                                                    <th>Saving</th>
                                                    <th>Charges</th>
                                                    <th>Total Due</th>
                                                </tr>
                                            </thead>
                                            <tbody id="schedule_tbody">
                                            </tbody>
                                        </table>
                                    </div>

                                    <!-- Step Navigation -->
                                    <div class="d-flex justify-content-between mt-3 border-top pt-3">
                                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm text-secondary" onclick="saveDraft(); scrollToSection('section-documents')">
                                            <i class="bi bi-arrow-left me-2"></i> Previous
                                        </button>
                                        <button type="button" class="btn rounded-pill px-5 fw-bold text-white shadow-sm" style="background-color: #e28e67;" onclick="saveDraft(); scrollToSection('section-guarantor')">
                                            Save & Next <i class="bi bi-arrow-right ms-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <!-- Guarantor Information -->
                            <div class="card border border-2 shadow-sm rounded-4 mb-1" id="section-guarantor">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center fw-bold small text-uppercase mb-4">
                                        <span class="bg-primary bg-opacity-10 text-primary p-2 rounded-1 me-2"><i
                                                class="bi bi-shield-check fs-5"></i></span> GUARANTOR INFORMATION
                                    </div>

                                    <div class="border border-opacity-50 rounded-4 p-5 text-center position-relative overflow-hidden"
                                        style="background-color: #f8faff; border-color: #cbd5e1 !important;"
                                        id="guarantors-placeholder">
                                        <!-- Decorative circles -->
                                        <div class="position-absolute rounded-circle"
                                            style="width:150px; height:150px; background: rgba(20, 75, 184, 0.03); top:-50px; right:-20px;">
                                        </div>
                                        <div class="position-absolute rounded-circle"
                                            style="width:200px; height:200px; background: rgba(20, 75, 184, 0.03); bottom:-100px; left:-50px;">
                                        </div>

                                        <div class="position-relative z-1">
                                            <div class="mx-auto rounded-circle d-flex align-items-center justify-content-center mb-3"
                                                style="width:40px; height:40px; border: 1px solid #144bb8; color:#144bb8;">
                                                <i class="bi bi-person-plus"></i>
                                            </div>
                                            <h6 class="fw-bold text-dark mb-2">Awaiting Product Selection</h6>
                                            <p class=" small mb-4 mx-auto" style="max-width:350px;">To simplify
                                                guarantor requirements, please complete the initial product selection first.
                                                Once confirmed, this section will automatically populate with the relevant
                                                guarantor input fields based on your loan category.</p>
                                            <button type="button"
                                                class="btn btn-outline-dark btn-sm rounded-pill px-4 fw-medium"
                                                onclick="scrollToSection('section-product')">Review Product Settings</button>
                                        </div>
                                    </div>

                                    <!-- Dynamic Content shown when product selected -->
                                    <div class="d-none" id="guarantors-content">
                                        <!-- Dynamic Guarantor Tabs -->
                                        <ul class="nav nav-pills nav-pills-custom mb-4" id="guarantor-tabs" role="tablist">
                                            <!-- Tabs will be generated by JS -->
                                        </ul>

                                        <!-- Tab Content -->
                                        <div class="tab-content" id="guarantor-tabs-content">
                                            <!-- Content will be generated by JS -->
                                        </div>
                                    </div>

                                    <!-- Step Navigation -->
                                    <div class="d-flex justify-content-between mt-4 border-top pt-3">
                                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm text-secondary" onclick="saveDraft(); scrollToSection('section-schedule')">
                                            <i class="bi bi-arrow-left me-2"></i> Previous
                                        </button>
                                        <button type="button" class="btn rounded-pill px-5 fw-bold text-white shadow-sm" style="background-color: #e28e67;" onclick="saveDraft(); scrollToSection('section-officer')">
                                            Save & Next <i class="bi bi-arrow-right ms-2"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        @if($appSettings->loan_creation_show_officer_details ?? true)
                        <!-- Officer Details -->
                        <div class="card border border-2 shadow-sm rounded-4 mt-3" id="section-officer">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-center fw-bold small text-uppercase mb-4">
                                    <span class="bg-primary bg-opacity-10 text-primary p-2 rounded-1 me-2"><i
                                            class="bi bi-person-badge fs-5"></i></span> OFFICER DETAILS
                                </div>

                                <div class="row pt-2">
                                    <div class="col-md-6 mb-4 mb-md-0">
                                        <label class="form-label small fw-bold text-uppercase text-dark">LENDING
                                            OFFICER</label>
                                        <div class="d-flex align-items-center border rounded-3 overflow-hidden"
                                            style="height: 50px;">
                                            <div class="p-2 bg-light d-flex align-items-center justify-content-center"
                                                style="min-width: 50px;">
                                                <img src="/assets/images/dummy-customer.png" class="rounded-circle"
                                                    width="32" height="32" style="object-fit: cover;">
                                            </div>
                                            <select class="form-select border-0 select2 h-100" name="lending_officer_id">
                                                <option value="">Select Officer</option>
                                                @foreach ($lendingOfficers as $officer)
                                                <option value="{{ $officer->id }}">{{ $officer->Full_Name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label small fw-bold text-uppercase text-dark">CREDIT
                                            OFFICER</label>
                                        <div class="d-flex align-items-center border rounded-3 overflow-hidden"
                                            style="height: 50px;">
                                            <div class="p-2 bg-light d-flex align-items-center justify-content-center"
                                                style="min-width: 50px;">
                                                <img src="/assets/images/dummy-customer.png" class="rounded-circle"
                                                    width="32" height="32" style="object-fit: cover;">
                                            </div>
                                            <select class="form-select border-0 select2 h-100"
                                                name="collecting_officer_id">
                                                <option value="">Select Officer</option>
                                                @foreach ($creditOfficers as $officer)
                                                <option value="{{ $officer->id }}">{{ $officer->Full_Name }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Step Navigation -->
                                <div class="mt-3 border-top pt-3 text-start">
                                    <button type="button" class="btn btn-light rounded-pill px-4 fw-bold shadow-sm text-secondary" onclick="saveDraft(); scrollToSection('section-guarantor')">
                                        <i class="bi bi-arrow-left me-2"></i> Previous
                                    </button>
                                </div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </form>
        </div>
        <!-- Sticky Action Bar (Hidden initially, shown on scroll) -->
        <div id="bottom-sticky-action" class="sticky-action position-sticky bottom-0 z-3 py-3"
            style="background-color: var(--bs-body-bg); opacity: 0; transform: translateY(20px); transition: all 0.3s ease; pointer-events: none;">
            <div class="card border border-2 border-primary border-opacity-25 shadow-lg rounded-4">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-sm-6 d-none d-sm-block">
                            <h5 class="mb-0 fw-bold text-dark">Ready to Complete?</h5>
                            <small class="">
                                Review details before finalizing the loan application.
                            </small>
                        </div>
                        <div class="col-sm-6 text-end d-flex align-items-center justify-content-end">
                            <span id="draft-indicator-bottom" class="text-success small fw-medium me-3 d-none">
                                <i class="bi bi-cloud-check me-1"></i> Draft saved
                            </span>
                            <button type="reset"
                                class="btn btn-light rounded-pill px-4 fw-bold btnClose me-2"
                                onclick="window.history.back()">
                                <i class="bi bi-x me-1"></i> Cancel
                            </button>
                            <button type="submit" form="loan-form"
                                class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm">
                                <i class="bi bi-check-lg me-1"></i> Create Loan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div> <!-- End Col-10 -->
    </div> <!-- End Row -->
</div> <!-- End Container -->
@endsection

@section('script')
<script>
    // Inject Product Data
    window.productsData = @json($products);
    // Inject Collection Day Statuses from AppSettings
    window.collectionDays = @json($collectionDays);
    // Inject Max Instalment Days from AppSettings
    window.maxInstalmentDays = @json($maxInstalmentDays);
    // Inject Maximum Loans For Customer from AppSettings
    window.maximumLoansForCustomer = @json($maximumLoansForCustomer);
</script>
<!-- External JS for logic (Using Vite for correct build/dev loading) -->
@vite(['resources/js/pages/customer-loan-create.js'])
<script>
    // Custom logic for the modern UI interactiveness
    document.addEventListener('DOMContentLoaded', function() {

        // Expose scrollToSection globally
        window.scrollToSection = function(sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                const offset = 150; // Adjust for sticky header
                const top = section.getBoundingClientRect().top + window.scrollY - offset;
                window.scrollTo({
                    top: top,
                    behavior: 'smooth'
                });
            }
        };

        // Radio button styling toggle
        const individualRadio = document.getElementById('radio-individual');
        const groupRadio = document.getElementById('radio-group');
        const cardIndividual = document.getElementById('card-individual');
        const cardGroup = document.getElementById('card-group');

        function updateRadioCards() {
            if (individualRadio.checked) {
                // Style individual card as active
                cardIndividual.style.borderColor = '#144bb8';
                cardIndividual.style.backgroundColor = '#f8faff';
                cardIndividual.querySelector('.icon-box').classList.replace('bg-light', 'bg-primary');
                cardIndividual.querySelector('.icon-box').classList.replace('text-secondary', 'text-white');
                cardIndividual.querySelector('.check-icon').classList.remove('d-none');

                // Reset group card
                cardGroup.style.borderColor = '';
                cardGroup.style.backgroundColor = '';
                cardGroup.querySelector('.icon-box').classList.replace('bg-primary', 'bg-light');
                cardGroup.querySelector('.icon-box').classList.replace('text-white', 'text-secondary');
                cardGroup.querySelector('.check-icon').classList.add('d-none');
            } else if (groupRadio.checked) {
                // Style group card as active
                cardGroup.style.borderColor = '#144bb8';
                cardGroup.style.backgroundColor = '#f8faff';
                cardGroup.querySelector('.icon-box').classList.replace('bg-light', 'bg-primary');
                cardGroup.querySelector('.icon-box').classList.replace('text-secondary', 'text-white');
                cardGroup.querySelector('.check-icon').classList.remove('d-none');

                // Reset individual card
                cardIndividual.style.borderColor = '';
                cardIndividual.style.backgroundColor = '';
                cardIndividual.querySelector('.icon-box').classList.replace('bg-primary', 'bg-light');
                cardIndividual.querySelector('.icon-box').classList.replace('text-white', 'text-secondary');
                cardIndividual.querySelector('.check-icon').classList.add('d-none');
            }
        }

        individualRadio.addEventListener('change', updateRadioCards);
        groupRadio.addEventListener('change', updateRadioCards);
        updateRadioCards(); // Init


        // --- Click-based section navigation (no scroll spy) ---
        const sectionMap = {
            'section-customer': 0,
            'section-product': 1,
            'section-summary': 2,
            'section-schedule': 3,
            'section-documents': 4,
            'section-guarantor': 5,
            'section-officer': 6
        };
        const totalSteps = Object.keys(sectionMap).length;
        const stepPills = document.querySelectorAll('.sidebar-step-item');
        const progressBar = document.querySelector('.progress-bar');
        const progressContainer = document.querySelector('.progress')?.parentElement;

        // scrollToSection with active card border highlight
        window.scrollToSection = function(sectionId) {
            // Remove previous active highlights from all section cards
            document.querySelectorAll('.section-card-active').forEach(el => {
                el.classList.remove('section-card-active');
            });

            const section = document.getElementById(sectionId);
            if (section) {
                const offset = 150;
                const top = section.getBoundingClientRect().top + window.scrollY - offset;
                window.scrollTo({
                    top: top,
                    behavior: 'smooth'
                });

                // Add border highlight to clicked section's card
                const card = section.classList.contains('card') ? section : section.querySelector(
                    '.card') || section.closest('.card') || section.nextElementSibling;
                if (card && card.classList.contains('card')) {
                    card.classList.add('section-card-active');
                }
            }

            // Update sidebar active step
            stepPills.forEach((pill, idx) => {
                const onclick = pill.getAttribute('onclick') || '';
                if (onclick.includes(sectionId)) {
                    pill.classList.add('active');
                    const iconBox = pill.querySelector('.icon-box');
                    if (iconBox) {
                        iconBox.classList.replace('bg-light', 'bg-primary');
                        iconBox.classList.replace('text-dark', 'text-white');
                    }
                    pill.querySelectorAll('.d-flex.flex-column span:first-child').forEach(s => {
                        s.classList.replace('', 'text-primary');
                    });
                    pill.querySelectorAll('.d-flex.flex-column span:last-child').forEach(s => {
                        s.classList.replace('text-dark', 'text-dark'); // Active still uses dark for step name to match image
                    });
                } else {
                    pill.classList.remove('active');
                    const iconBox = pill.querySelector('.icon-box');
                    if (iconBox) {
                        iconBox.classList.replace('bg-primary', 'bg-light');
                        iconBox.classList.replace('text-white', 'text-dark');
                    }
                    pill.querySelectorAll('.d-flex.flex-column span:first-child').forEach(s => {
                        s.classList.replace('text-primary', '');
                    });
                    pill.querySelectorAll('.d-flex.flex-column span:last-child').forEach(s => {
                        s.classList.replace('text-dark', 'text-dark');
                    });
                }
            });
            // Update progress bar
            const stepIndex = sectionMap[sectionId] ?? 0;
            const percentage = Math.round(((stepIndex + 1) / totalSteps) * 100);
            if (progressBar) {
                progressBar.style.width = percentage + '%';
                progressBar.setAttribute('aria-valuenow', percentage);
            }
            const progressTexts = document.querySelectorAll('.fw-bold.text-uppercase.flex-shrink-0');
            if (progressTexts) {
                progressTexts.forEach(el => {
                    if (el.textContent.includes('COMPLETE')) {
                        el.textContent = percentage + '% COMPLETE';
                    }
                });
            }
            const smallProgressText = document.querySelectorAll('.small.fw-bold.text-primary');
            if (smallProgressText) {
                smallProgressText.forEach(el => {
                    if (el.textContent.includes('Complete')) {
                        el.textContent = percentage + '% Complete';
                    }
                });
            }

            // Update Next Milestone Text
            const nextMilestoneEl = document.querySelector('.small.fw-medium.text-dark');
            if (nextMilestoneEl) {
                const sectionsArray = Object.keys(sectionMap);
                let nextSectionName = "All Done!";
                if (stepIndex + 1 < sectionsArray.length) {
                    const nextId = sectionsArray[stepIndex + 1];
                    // Map id to readable name
                    const nameMap = {
                        'section-customer': 'Customer Details',
                        'section-product': 'Product Configuration',
                        'section-summary': 'Loan Summary',
                        'section-schedule': 'Repayment Schedule',
                        'section-documents': 'Required Documents',
                        'section-guarantor': 'Guarantor Details',
                        'section-officer': 'Officer Details'
                    };
                    nextSectionName = nameMap[nextId] || 'Next Step';
                }
                nextMilestoneEl.innerHTML = `Next Milestone: ${nextSectionName}`;
            }
        };

        // Hide/Show Guarantor Placeholder based on product selection
        const productSelect = document.getElementById('product_id');
        const prodItemSelect = document.getElementById('product_item_id');
        const gPlaceholder = document.getElementById('guarantors-placeholder');
        const gContent = document.getElementById('guarantors-content');

        // Note: The original JS handles populating actual guarantor tabs.
        // We just need to hide the placeholder when a product/item is selected that triggers guarantor logic.
        // We'll hook into select2 changes since it's used.
        if (productSelect && $(productSelect).hasClass('select2-hidden-accessible')) {
            $(productSelect).on('change', function() {
                checkGuarantorDisplay();
            });
        }
        if (prodItemSelect && $(prodItemSelect).hasClass('select2-hidden-accessible')) {
            $(prodItemSelect).on('change', function() {
                checkGuarantorDisplay();
            });
        }

        function checkGuarantorDisplay() {
            setTimeout(() => {
                // Check if the script generated guarantor tabs
                const tabs = document.querySelectorAll('#guarantor-tabs li');
                if (tabs.length > 0) {
                    if (gPlaceholder) gPlaceholder.classList.add('d-none');
                    if (gContent) gContent.classList.remove('d-none');
                } else {
                    if (gPlaceholder) gPlaceholder.classList.remove('d-none');
                    if (gContent) gContent.classList.add('d-none');
                }
            }, 300); // Small delay to let main script execute first
        }

        // --- Explicit Initialization ---
        // Force initialize flatpickr on the date field
        if (typeof flatpickr !== "undefined") {
            flatpickr("#first_collection_date", {
                dateFormat: "Y-m-d",
                allowInput: true,
                minDate: "today",
            });
        }

        // Ensure all select2 elements are initialized
        if ($.fn.select2) {
            $('.select2').each(function() {
                $(this).select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: $(this).data('placeholder') || 'Select an option'
                });
            });
        }

        // --- Sticky Bottom Action Bar Scroll Logic ---
        const bottomStickyAction = document.getElementById('bottom-sticky-action');
        if (bottomStickyAction) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 200) {
                    bottomStickyAction.style.opacity = '1';
                    bottomStickyAction.style.transform = 'translateY(0)';
                    bottomStickyAction.style.pointerEvents = 'auto';
                } else {
                    bottomStickyAction.style.opacity = '0';
                    bottomStickyAction.style.transform = 'translateY(20px)';
                    bottomStickyAction.style.pointerEvents = 'none';
                }
            });
        }

        // --- Auto-Save Draft Logic (Every 30 Seconds) ---
        function saveDraft() {
            const form = document.getElementById('loan-form');
            if (!form) return;

            // FormData automatically collects all inputs (selects, inputs, textareas)
            // across all the 7 form cards since they are all enclosed within the <form> tags.
            const formData = new FormData(form);
            formData.append('is_draft', 1); // Helper param for the backend

            // Send draft data to server
            // Ensure you have a route set up in web.php like: Route::post('/customer-loans/draft', [Controller::class, 'draft'])->name('customer-loans.draft')
            fetch('/customer-loans/draft', { 
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('input[name="_token"]').value,
                    'Accept': 'application/json',
                },
                body: formData
            })
            .then(response => {
                if (!response.ok) throw new Error('Network error');
                return response.json();
            })
            .then(data => {
                const timeStr = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                console.log('Draft auto-saved successfully at ' + timeStr);
                
                // Show subtle UI indicators
                const indicatorTop = document.getElementById('draft-indicator');
                const indicatorBottom = document.getElementById('draft-indicator-bottom');
                const indicatorHtml = `<i class="bi bi-cloud-check me-1"></i> Draft saved at ${timeStr}`;
                
                if (indicatorTop) {
                    indicatorTop.innerHTML = indicatorHtml;
                    indicatorTop.classList.remove('d-none');
                }
                if (indicatorBottom) {
                    indicatorBottom.innerHTML = indicatorHtml;
                    indicatorBottom.classList.remove('d-none');
                }
            })
            .catch(error => {
                console.error('Error saving draft:', error);
            });
        }

        // Execute saveDraft every 30,000 milliseconds (30 seconds)
        const autoSaveInterval = setInterval(saveDraft, 30000);

        // Clear the interval when the user intentionally submits the form
        document.getElementById('loan-form').addEventListener('submit', function() {
            clearInterval(autoSaveInterval);
            
            const indicatorTop = document.getElementById('draft-indicator');
            const indicatorBottom = document.getElementById('draft-indicator-bottom');
            if (indicatorTop) indicatorTop.classList.add('d-none');
            if (indicatorBottom) indicatorBottom.classList.add('d-none');
        });

    });
</script>
@endsection