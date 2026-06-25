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

        .card {
            border-radius: 0px !important;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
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

        /* CUSTOM GUARANTOR DESIGN STYLING */
        .guarantor-tab-pill {
            background: #f8f9fa;
            color: #6c757d;
            border: 2px solid #e2e8f0 !important;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }

        .guarantor-tab-pill.active {
            background: #fff !important;
            color: #144bb8 !important;
            border-color: #144bb8 !important;
            box-shadow: 0 4px 12px rgba(20, 75, 184, 0.1);
        }

        .required-dot {
            position: absolute;
            top: -4px;
            right: -2px;
            width: 8px;
            height: 8px;
            background-color: #dc3545;
            border: 2px solid #fff;
            border-radius: 50%;
        }

        .badge-eligible {
            background-color: rgba(40, 167, 69, 0.1);
            color: #28a745;
            border: 1px solid #28a745;
            font-weight: 600;
            letter-spacing: 0.5px;
        }

        .info-label {
            color: #6c757d;
            font-weight: 500;
            font-size: 0.85rem;
        }

        .info-value {
            color: #212529;
            font-weight: 700;
            font-size: 0.85rem;
        }

        .shadow-premium {
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05) !important;
        }

        .progress-bar.bg-primary {
            background-color: #144bb8 !important;
        }

        /* ===== HORIZONTAL STEPS ===== */
        /* ===== HORIZONTAL STEPS CSS OVERRIDES ===== */
        #stepper-container {
            display: flex;
            flex-direction: row;

            width: 100%;
        }

        .step-card {
            display: flex;
            flex: 1;
            /* Stretch all cards evenly */
            flex-direction: column;
            align-items: flex-start;
            justify-content: center;
            padding: 10px 14px;
            cursor: pointer;
            transition: all 0.2s ease;
            border-bottom: 5px solid transparent;
            /* Increased thickness */
            border-right: 1px solid #dee2e6;
            margin-bottom: -1px;
            /* Overlap the container's bottom border */
            min-width: 0;
            line-height: 1.3;
        }

        .step-card:last-child {
            border-right: none;
        }

        .step-label {
            font-size: 0.65rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 2px;
            text-align: left;
            width: 100%;
        }

        .step-title {
            font-size: 0.8rem;
            font-weight: 600;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            width: 100%;
        }

        /* Default / Gray State */
        .step-card.step-default {
            color: #8e9aaf;
        }

        .step-card.step-default .step-label {
            color: #adb5bd;
        }

        /* Active / Blue State */
        .step-card.active {
            border-bottom-color: #0d6efd;
            color: #0d6efd;
            background-color: rgba(13, 110, 253, 0.02);
        }

        .step-card.active .step-label {
            color: #0d6efd;
        }

        /* Partial / Orange State */
        .step-card.step-orange {
            border-bottom: 4px solid #fd7e14;
            color: #fd7e14;
        }

        .step-card.step-orange .step-label {
            color: #fd7e14;
            alpha: 0.8;
        }

        /* Complete / Green State */
        .step-card.step-green {
            border-bottom: 4px solid #198754;
            color: #198754;
        }

        .step-card.step-green .step-label {
            color: #198754;
            alpha: 0.8;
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

        /* Sidebar Stepper styles */
        .step-card {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            padding: 1rem 1.2rem;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            margin-bottom: 0.5rem;
            position: relative;
        }

        .step-card:hover {
            background: #f1f3f5;
        }

        .step-card.active {
            background: #ffffff;
            border: 2px solid #144bb8;
            box-shadow: 0 4px 12px rgba(20, 75, 184, 0.1);
        }

        .step-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: #ffffff;
            border: 1px solid #e9ecef;
            color: #adb5bd;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-right: 1.2rem;
            transition: all 0.3s ease;
        }

        .step-card.active .step-icon {
            background: #144bb8;
            color: #ffffff;
            border-color: #144bb8;
        }

        .step-title {
            font-weight: 800;
            color: #6c757d;
            margin-bottom: 0;
            font-size: 1.1rem;
            line-height: 1.2;
        }

        .step-card.active .step-title {
            color: #212529;
        }

        .step-subtitle {
            font-size: 0.65rem;
            font-weight: 800;
            color: #adb5bd;
            letter-spacing: 1px;
            text-transform: uppercase;
            margin-bottom: 0.2rem;
        }

        .step-card.active .step-subtitle {
            color: #144bb8;
        }

        .step-content-section {
            display: none;
            animation: fadeIn 0.4s ease;
        }

        .step-content-section.active {
            display: block;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(10px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Sticky Navigation Footer */
        #sticky-navigation-footer {
            box-shadow: 0 -4px 12px rgba(0, 0, 0, 0.08) !important;
        }
    </style>
@endsection

@section('content')
    <div class="px-2 px-md-4 main-content-wrapper pb-5 pt-1 mt-2">

        <!-- Top Action Bar (Visible initially) -->
        <div id="top-action-bar" class="mb-3">
            <div class="border-0 shadow-sm "
                style="background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%); border-left: 5px solid #144bb8 !important;">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-sm-6 d-flex align-items-center">
                            <h4 class="mb-0 fw-bold me-3 text-dark">Create a Lease</h4>
                            <span class="badge bg-white border border-secondary text-dark py-2 px-3 rounded-pill shadow-sm"
                                style="font-size: 0.85rem;" id="loan_no_badge">Branch_NoProduct_CodeCustomer_NIC</span>
                        </div>
                        <div class="col-sm-6 text-sm-end mt-3 mt-sm-0">
                            <span id="draft-indicator" class="text-success small fw-medium me-3 d-none">
                                <i class="bi bi-cloud-check me-1"></i> Draft saved
                            </span>
                            <button type="reset" class="btn btn-outline-secondary rounded-pill px-4 fw-bold me-2"
                                onclick="window.history.back()">
                                Cancel
                            </button>
                            <button type="button" class="btn btn-secondary rounded-pill px-4 fw-bold text-white me-2"
                                onclick="saveDraft()">
                                <i class="bi bi-save me-1"></i> Save Draft
                            </button>
                            <button type="submit" form="loan-form"
                                class="btn btn-primary rounded-pill px-4 fw-bold shadow-sm">
                                <i class="bi bi-check2-circle me-1"></i> Submit Application
                            </button>
                        </div>
                    </div>
                    <!-- Validation Errors Container (Hidden by default) -->
                    <div id="top-validation-errors" class="alert alert-danger d-none mt-3 mb-0 d-flex align-items-center">
                        <i class="bi bi-exclamation-triangle-fill me-3 fs-4 text-danger"></i>
                        <div>
                            <div class="fw-bold mb-1">Please fix the following validation errors:</div>
                            <ul class="mb-0 ps-3 error-list" style="font-size: 0.9rem;"></ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Layout Grid -->
        <form id="loan-form" action="{{ route('finance-leases.store') }}" method="POST" novalidate>
            @csrf
            <input type="hidden" name="customer_leasing_id" id="customer_leasing_id" value="{{ $leasing->id ?? '' }}">
            <div class="row mt-2">
                <div class="col-12">
                    <!-- Horizontal Stepper -->
                    <div id="stepper-container" class="mb-2">

                        <div class="step-card active step-default" data-target="#content-customer"
                            onclick="openStep('content-customer', this)" id="step-customer">
                            <div class="step-label">Step 1</div>
                            <div class="step-title">About Customer</div>
                        </div>

                        <div class="step-card step-default" data-target="#content-introducers"
                            onclick="openStep('content-introducers', this)" id="step-introducers">
                            <div class="step-label">Step 2</div>
                            <div class="step-title">Introducers</div>
                        </div>

                        <div class="step-card step-default" data-target="#content-vehicle"
                            onclick="openStep('content-vehicle', this)" id="step-vehicle">
                            <div class="step-label">Step 3</div>
                            <div class="step-title">Vehicle Asset</div>
                        </div>

                        <div class="step-card step-default" data-target="#content-insurance"
                            onclick="openStep('content-insurance', this)" id="step-insurance">
                            <div class="step-label">Step 4</div>
                            <div class="step-title">Insurance</div>
                        </div>

                        <div class="step-card step-default" data-target="#content-product"
                            onclick="openStep('content-product', this)" id="step-product">
                            <div class="step-label">Step 5</div>
                            <div class="step-title">Lease Details</div>
                        </div>

                        <div class="step-card step-default" data-target="#content-guarantor"
                            onclick="openStep('content-guarantor', this)" id="step-guarantor">
                            <div class="step-label">Step 6</div>
                            <div class="step-title">Guarantors</div>
                        </div>

                        <div class="step-card step-default" data-target="#content-pdc"
                            onclick="openStep('content-pdc', this)" id="step-pdc">
                            <div class="step-label">Step 7</div>
                            <div class="step-title">PDC Security</div>
                        </div>

                        <div class="step-card step-default" data-target="#content-cheque"
                            onclick="openStep('content-cheque', this)" id="step-cheque">
                            <div class="step-label">Step 8</div>
                            <div class="step-title">Cheque Define</div>
                        </div>

                        <div class="step-card step-default" data-target="#content-docs"
                            onclick="openStep('content-docs', this)" id="step-docs">
                            <div class="step-label">Step 9</div>
                            <div class="step-title">CR & Docs</div>
                        </div>

                    </div>
                </div>

                <!-- MAIN CONTENT -->
                <div class="col-12 mb-4">
                    <div class="card border-0 shadow-sm position-relative"
                        style="min-height: 600px; background-color: #f8f9fa;">

                        <!-- Content Sections -->
                        <div id="content-customer" class="step-content-section active">
                            <!-- Header -->
                            <div class="d-flex align-items-center mb-4 border-bottom pb-3">
                                <i class="bi bi-person-circle text-primary me-2"></i>
                                <h6 class="mb-0 fw-bold text-primary" style="letter-spacing: 0.5px;">CUSTOMER MANAGEMENT
                                    SECTION</h6>
                            </div>

                            <!-- Primary Customer Search (AJAX Select2 - matches field structure modal) -->
                            <div class="card border shadow-none rounded-4 mb-4 mx-4 mt-4 bg-white">
                                <div class="card-body p-4">
                                    <h6 class="text-uppercase fw-bold mb-4 small border-bottom border-amber border-opacity-25 pb-2 text-muted"
                                        style="color: var(--member-primary);">Search Customer</h6>
                                    <div class="row g-3">
                                        <div class="col-md-12">
                                            <label class="form-label fw-bold small text-muted">Search by Name, NIC, or
                                                Code <span class="text-danger">*</span></label>
                                            <select class="form-control select2 shadow-sm" name="customer_id"
                                                id="lease-customer-search" style="width: 100%;" required
                                                data-placeholder="Search by Name, NIC (e.g. 199...), or Code (e.g. C-00...)">
                                                <option value=""></option>
                                                @foreach($customers as $customer)
                                                    <option value="{{ $customer->id }}">
                                                        {{ $customer->full_name ?? ($customer->first_name . ' ' . $customer->last_name) }}
                                                        {{ $customer->new_nic ? ' - ' . $customer->new_nic : '' }}
                                                        {{ $customer->customer_code ? ' (' . $customer->customer_code . ')' : '' }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Associated Bank Account Select -->
                            <div class="mb-4">
                                <label class="form-label fw-bold small text-dark mb-2 mx-4 ">ASSOCIATED BANK ACCOUNT</label>
                                <div class="d-flex gap-2">
                                    <div class="position-relative flex-grow-1">
                                        <select
                                            class="form-select border-0 shadow-sm rounded-3 py-2 px-3 fw-bold text-muted bg-white select2"
                                            id="associated_bank_account" name="associated_bank_account"
                                            data-placeholder="Select Verification Account">
                                            <option value=""></option>
                                            <!-- Options will be populated -->
                                        </select>
                                        <i
                                            class="bi bi-bank position-absolute top-50 end-0 translate-middle-y me-3 text-muted"></i>
                                    </div>
                                    <button type="button"
                                        class="btn btn-primary rounded-3 px-3 fw-bold d-flex align-items-center">
                                        <i class="bi bi-plus-lg me-1"></i> Add Bank
                                    </button>
                                </div>
                            </div>

                            <!-- Customer Card Content -->
                            <div class="card border-0 shadow-sm rounded-4 bg-white p-4">
                                <div class="row align-items-center">
                                    <!-- Left Side: Profile -->
                                    <div class="col-md-5 d-flex flex-column align-items-center border-end pe-4">
                                        <div
                                            class="eligibility-strip text-center mb-4 bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-3 py-2 px-3 w-100 fw-bold">
                                            Eligible for Loan
                                        </div>

                                        <div id="lease-cust-photo-container"
                                            class="rounded-circle bg-light d-flex align-items-center justify-content-center mb-3"
                                            style="width: 120px; height: 120px; border: 4px solid #f8f9fa;">
                                            <img id="lease-cust-photo-img" src="" class="rounded-circle d-none"
                                                style="width: 100%; height: 100%; object-fit: cover;">
                                            <i id="lease-cust-photo-icon" class="bi bi-person text-secondary"
                                                style="font-size: 3rem;"></i>
                                        </div>

                                        <h5 id="lease-cust-name-title" class="fw-bold text-dark mb-1">No Profile
                                            Selected</h5>
                                        <small class="text-muted fw-bold mb-3"
                                            style="font-size: 0.7rem; letter-spacing: 1px;">AWAITING SELECTION</small>

                                        <button type="button" class="btn btn-outline-primary rounded-3 px-4 fw-bold w-100"
                                            id="lease-btn-view-kyc">
                                            View KYC Profile
                                        </button>
                                    </div>

                                    <!-- Right Side: Details -->
                                    <div class="col-md-7 ps-4">
                                        <div class="d-flex flex-column gap-3">
                                            <div
                                                class="d-flex justify-content-between align-items-center border-bottom pb-2">
                                                <div class="d-flex align-items-center text-muted small fw-bold">
                                                    <i class="bi bi-person me-2"></i> Full Name
                                                </div>
                                                <div id="lease-cust-name" class="fw-bold text-dark">-</div>
                                            </div>

                                            <div
                                                class="d-flex justify-content-between align-items-center border-bottom pb-2">
                                                <div class="d-flex align-items-center text-muted small fw-bold">
                                                    <i class="bi bi-card-text me-2"></i> NIC / National ID
                                                </div>
                                                <div id="lease-cust-nic" class="fw-bold text-dark">-</div>
                                            </div>

                                            <div
                                                class="d-flex justify-content-between align-items-center border-bottom pb-2">
                                                <div class="d-flex align-items-center text-muted small fw-bold">
                                                    <i class="bi bi-telephone me-2"></i> Contact
                                                </div>
                                                <div id="lease-cust-contact" class="fw-bold text-dark">-</div>
                                            </div>

                                            <div
                                                class="d-flex justify-content-between align-items-center border-bottom pb-2">
                                                <div class="d-flex align-items-center text-muted small fw-bold">
                                                    <i class="bi bi-geo-alt me-2"></i> Address
                                                </div>
                                                <div id="lease-cust-address" class="fw-bold text-dark">-</div>
                                            </div>

                                            <div
                                                class="d-flex justify-content-between align-items-center border-bottom pb-2">
                                                <div class="d-flex align-items-center text-muted small fw-bold">
                                                    <i class="bi bi-envelope-paper me-2"></i> Ongoing Loans
                                                </div>
                                                <div id="lease-cust-loans" class="fw-bold text-dark fs-6">0</div>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center pt-2">
                                                <div class="d-flex align-items-center text-muted small fw-bold">
                                                    <i class="bi bi-wallet2 me-2"></i> Total Savings
                                                </div>
                                                <div id="lease-cust-savings" class="fw-bold text-primary fs-5">0.00
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div id="content-introducers" class="step-content-section">
                            @include('pages.FinanceLease.components.introducer-card')

                        </div>

                        <div id="content-vehicle" class="step-content-section p-0">
                            <!-- Vehicle Management Header -->
                            <div class="mb-4 d-flex align-items-center">
                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3 shadow-sm"
                                    style="width: 45px; height: 45px;">
                                    <i class="bi bi-car-front text-primary fs-5"></i>
                                </div>
                                <h5 class="mb-0 fw-bold text-primary text-uppercase"
                                    style="letter-spacing: 1px; font-size: 0.95rem;">Vehicle Management Section</h5>
                            </div>

                            <!-- Vehicle Details Card -->
                            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                                <div class="card-body p-4">
                                    <h6 class="text-uppercase fw-bold mb-4 small border-bottom pb-2 text-muted">Vehicle
                                        Details</h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Type <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select select2" name="vehicle_type_id" required
                                                data-placeholder="Search or choose vehicle type">
                                                <option value=""></option>
                                                @foreach($vehicleTypes as $type)
                                                    <option value="{{ $type->id }}">{{ $type->vehicle_type_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Make <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select select2" name="vehicle_make_id" required
                                                data-placeholder="Search or choose make">
                                                <option value=""></option>
                                                @foreach($vehicleMakes as $make)
                                                    <option value="{{ $make->id }}">{{ $make->vehicle_make }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Model <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select select2" name="vehicle_model_id" required
                                                data-placeholder="Search or choose model">
                                                <option value=""></option>
                                                @foreach($vehicleModels as $model)
                                                    <option value="{{ $model->id }}" data-make="{{ $model->vehicle_type_id }}">
                                                        {{ $model->vehicle_model_name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Vehicle Status <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select" name="vehicle_status" required>
                                                <option value="">Select Status</option>
                                                <option value="New">New</option>
                                                <option value="Used">Used</option>
                                                <option value="Reconditioned">Reconditioned</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Engine CC <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="engine_cc"
                                                placeholder="Enter engine CC" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Chassis No. <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="chasis_no"
                                                placeholder="Enter chassis number" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Manufacturing Year <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control year-picker" name="manufacturing_year"
                                                placeholder="YYYY" required pattern="\d{4}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Color <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="color_id"
                                                placeholder="Enter color" required>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Usage <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select" name="usage" required>
                                                <option value="">Select Usage</option>
                                                <option value="Private">Private</option>
                                                <option value="Commercial">Commercial</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Country Of Origin <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select select2" name="country_of_origin" required
                                                data-placeholder="Select country">
                                                <option value=""></option>
                                                <!-- Standard countries -->
                                                <option value="Japan">Japan</option>
                                                <option value="India">India</option>
                                                <option value="China">China</option>
                                                <option value="Sri Lanka">Sri Lanka</option>
                                                <option value="United Kingdom">United Kingdom</option>
                                                <option value="Germany">Germany</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Type Of Body</label>
                                            <input type="text" class="form-control" name="type_of_body"
                                                placeholder="Enter body type (e.g., Sedan, SUV)">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Equipment</label>
                                            <select class="form-select" name="equipment">
                                                <option value="">Select equipment level</option>
                                                <option value="Low">Low</option>
                                                <option value="Medium">Medium</option>
                                                <option value="High">High</option>
                                                <option value="Full Option">Full Option</option>
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Registered Year <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control year-picker" name="registered_year"
                                                placeholder="YYYY" required pattern="\d{4}">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Registered No. <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="registered_no"
                                                placeholder="Enter registration number" required>
                                        </div>
                                        <div class="col-12">
                                            <label class="form-label fw-bold small text-muted">Valuation Company</label>
                                            <select class="form-select select2" name="valutaion_company_id"
                                                data-placeholder="Select valuation firm">
                                                <option value=""></option>
                                                @foreach($valuationCompanies as $vc)
                                                    <option value="{{ $vc->id }}">{{ $vc->company_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold small text-muted">Market Value</label>
                                            <input type="number" step="0.01" class="form-control sync-value-field"
                                                id="vehicle_market_value" name="market_value" placeholder="Market Value"
                                                data-sync-target="product_market_value">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold small text-muted">Forced Sale Value</label>
                                            <input type="number" step="0.01" class="form-control sync-value-field"
                                                id="vehicle_forced_sale_value" name="forced_sale_value"
                                                placeholder="Forced Sale Value"
                                                data-sync-target="product_forced_sale_value">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold small text-muted">Invoice Value</label>
                                            <input type="number" step="0.01" class="form-control sync-value-field"
                                                id="vehicle_invoice_value" name="invoice_value" placeholder="Invoice Value"
                                                data-sync-target="product_invoice_value">
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Supplier Details Card -->
                            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                                <div class="card-body p-4">
                                    <h6 class="text-uppercase fw-bold mb-4 small border-bottom pb-2 text-muted">
                                        <i class="bi bi-shop me-2"></i>Supplier Details
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Supplier <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select select2" name="supplier_id" required
                                                data-placeholder="Choose or search supplier">
                                                <option value=""></option>
                                                @foreach($suppliers as $supplier)
                                                    <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Supplier RNO <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" name="supplier_rno"
                                                placeholder="Enter registration number" required>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Vehicle Documents -->
                            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                                <div class="card-body p-4">
                                    <h6 class="text-uppercase fw-bold mb-4 small border-bottom pb-2 text-muted">
                                        <i class="bi bi-file-earmark-image me-2"></i>Vehicle Documents
                                    </h6>
                                    <div class="row g-4">
                                        @php
                                            $docs = [
                                                ['name' => 'front_side_photo', 'label' => 'Front Side Photo', 'required' => true, 'icon' => 'bi-image'],
                                                ['name' => 'back_side_photo', 'label' => 'Back Side Photo', 'required' => true, 'icon' => 'bi-image'],
                                                ['name' => 'left_side_photo', 'label' => 'Left Side Photo', 'required' => true, 'icon' => 'bi-image'],
                                                ['name' => 'right_side_photo', 'label' => 'Right Side Photo', 'required' => true, 'icon' => 'bi-image'],
                                                ['name' => 'upper_photo', 'label' => 'Upper Photo', 'required' => false, 'icon' => 'bi-image'],
                                                ['name' => 'inside_photo', 'label' => 'Inside Photo', 'required' => false, 'icon' => 'bi-image'],
                                                ['name' => 'chasis_no_file', 'label' => 'Chassis No (File)', 'required' => true, 'icon' => 'bi-file-earmark-text'],
                                                ['name' => 'meter_reading_file', 'label' => 'Meter Reading (File)', 'required' => true, 'icon' => 'bi-file-earmark-text'],
                                                ['name' => 'valuation_report', 'label' => 'Valuation Report', 'required' => true, 'icon' => 'bi-file-earmark-pdf'],
                                                ['name' => 'cr_copy', 'label' => 'CR Copy', 'required' => false, 'icon' => 'bi-file-earmark-text'],
                                                ['name' => 'deletion_copy', 'label' => 'Deletion Copy', 'required' => false, 'icon' => 'bi-file-earmark-text'],
                                                ['name' => 'revenue_license', 'label' => 'Revenue License', 'required' => false, 'icon' => 'bi-file-earmark-text'],
                                                ['name' => 'supplier_invoice', 'label' => 'Supplier Invoice', 'required' => false, 'icon' => 'bi-file-earmark-text'],
                                            ];
                                        @endphp

                                        @foreach($docs as $doc)
                                            <div class="col-md-4">
                                                <div class="p-3 border rounded-3 bg-light bg-opacity-50 text-center">
                                                    <label class="form-label fw-bold small text-muted d-block mb-3 text-start">
                                                        {{ $doc['label'] }} @if($doc['required']) <span
                                                        class="text-danger">*</span> @endif
                                                    </label>
                                                    <div
                                                        class="d-flex flex-column align-items-center gap-3 container-preview-doc">
                                                        <div class="bg-white rounded p-1 border d-flex align-items-center justify-content-center overflow-hidden position-relative"
                                                            style="width: 150px; height: 150px; cursor: pointer;"
                                                            onclick="viewFullscreenImage(this)">
                                                            <i class="bi {{ $doc['icon'] }} text-secondary opacity-50 preview-icon"
                                                                style="font-size: 3rem;"></i>
                                                            <img src=""
                                                                class="img-fluid rounded d-none preview-image w-100 h-100 object-fit-cover position-absolute top-0 start-0">
                                                        </div>
                                                        <div class="w-100 overflow-hidden">
                                                            <input type="file"
                                                                class="form-control form-control-sm doc-file-input"
                                                                name="{{ $doc['name'] }}" @if(str_contains($doc['icon'], 'bi-image')) accept="image/*" onchange="previewDocImage(this)"
                                                                @endif @if($doc['required']) required @endif>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- ============================== -->
                        <!-- INSURANCE STEP CONTENT        -->
                        <!-- ============================== -->
                        <div id="content-insurance" class="step-content-section p-0">
                            <!-- Insurance Management Header -->
                            <div class="mb-4 d-flex align-items-center">
                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3 shadow-sm"
                                    style="width: 45px; height: 45px;">
                                    <i class="bi bi-shield-check text-primary fs-5"></i>
                                </div>
                                <h5 class="mb-0 fw-bold text-primary text-uppercase"
                                    style="letter-spacing: 1px; font-size: 0.95rem;">Insurance Management Section</h5>
                            </div>

                            <!-- Insurance Details Card -->
                            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                                <div class="card-body p-4">
                                    <h6 class="text-uppercase fw-bold mb-4 small border-bottom pb-2 text-muted">
                                        <i class="bi bi-shield-check me-2"></i>Insurance Details
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Insurance Company</label>
                                            <select class="form-select select2" name="insuarancee_company_id"
                                                id="insurance_company_select" data-placeholder="Choose company">
                                                <option value=""></option>
                                                @foreach($insuranceCompanies as $ic)
                                                    <option value="{{ $ic->id }}">{{ $ic->company_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Insurance Amount</label>
                                            <input type="number" step="0.01" class="form-control" name="insurance_amount"
                                                placeholder="0.00">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Insurance Premium</label>
                                            <input type="number" step="0.01" class="form-control" name="insurance_premium"
                                                placeholder="0.00">
                                        </div>
                                        <div class="col-md-6">
                                            <div class="row g-2">
                                                <div class="col-6">
                                                    <label class="form-label fw-bold small text-muted">Starting Date</label>
                                                    <input type="text" id="insuarance_start_date" class="form-control"
                                                        name="insuarance_start_date" placeholder="YYYY-MM-DD">
                                                </div>
                                                <div class="col-6">
                                                    <label class="form-label fw-bold small text-muted">Expiry Date</label>
                                                    <input type="text" id="insuarance_expiry_date" class="form-control"
                                                        name="insuarance_expiry_date" placeholder="YYYY-MM-DD">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div id="content-product" class="step-content-section p-0">
                            <!-- Product Management Header -->
                            <div class="mb-4 d-flex align-items-center">
                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3 shadow-sm"
                                    style="width: 45px; height: 45px;">
                                    <i class="bi bi-box-seam text-primary fs-5"></i>
                                </div>
                                <h5 class="mb-0 fw-bold text-primary text-uppercase"
                                    style="letter-spacing: 1px; font-size: 0.95rem;">Product Management Section</h5>
                            </div>

                            <div class="row g-4">
                                <!-- Left Column: Main Form -->
                                <div class="col-lg-8">
                                    <!-- Product & Loan Details Card -->
                                    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                                        <div class="card-body p-4">
                                            <h6 class="text-uppercase fw-bold mb-4 small border-bottom pb-2 text-muted">
                                                <i class="bi bi-card-list me-2"></i>Product & Loan Details
                                            </h6>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">Marketing Executive
                                                        <span class="text-danger">*</span></label>
                                                    <select class="form-select select2" name="marketing_executive_id"
                                                        required data-placeholder="Choose...">
                                                        <option value=""></option>
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">Inspection Date <span
                                                            class="text-danger">*</span></label>
                                                    <input type="date" class="form-control" name="inspection_date" required>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">Product <span
                                                            class="text-danger">*</span></label>
                                                    <select class="form-select select2" name="product_id" required
                                                        data-placeholder="Choose...">
                                                        <option value=""></option>
                                                        @foreach($products as $product)
                                                            <option value="{{ $product->id }}">{{ $product->product_name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">Product Item</label>
                                                    <select class="form-select select2" name="product_item_id"
                                                        data-placeholder="Choose...">
                                                        <option value=""></option>
                                                    </select>
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold small text-muted">Market Value</label>
                                                    <input type="number" step="0.01" class="form-control sync-value-field"
                                                        id="product_market_value" name="market_value"
                                                        placeholder="Market Value" data-sync-target="vehicle_market_value">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold small text-muted">Forced Sale
                                                        Value</label>
                                                    <input type="number" step="0.01" class="form-control sync-value-field"
                                                        id="product_forced_sale_value" name="forced_sale_value"
                                                        placeholder="Forced Sale Value"
                                                        data-sync-target="vehicle_forced_sale_value">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold small text-muted">Invoice Value</label>
                                                    <input type="number" step="0.01" class="form-control sync-value-field"
                                                        id="product_invoice_value" name="invoice_value"
                                                        placeholder="Invoice Value"
                                                        data-sync-target="vehicle_invoice_value">
                                                </div>

                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold small text-muted">LTV</label>
                                                    <input type="number" step="0.01" class="form-control" name="ltv"
                                                        placeholder="LTV">
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold small text-muted">Interest Rate (%)
                                                        <span class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <input type="number" step="0.01" class="form-control"
                                                            name="interest_rate" placeholder="Rate" required>
                                                        <span class="input-group-text small bg-light"
                                                            id="lbl_interest_rate_unit" style="font-size: 0.75rem;">/
                                                            Month</span>
                                                    </div>
                                                    <small class="fw-medium d-block mt-1 text-primary"
                                                        id="help_interest_rate" style="font-size:0.7rem;">Min: - | Max:
                                                        -</small>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold small text-muted">Period <span
                                                            id="lbl_loan_period_unit" class="fw-normal"></span> <span
                                                            class="text-danger">*</span></label>
                                                    <select class="form-select select2" name="period" required
                                                        data-placeholder="Choose...">
                                                        <option value=""></option>
                                                    </select>
                                                    <small class="fw-medium d-block mt-1 text-primary" id="help_period"
                                                        style="font-size:0.7rem;">Min: - | Max: -</small>
                                                </div>
                                                <!-- <div class="col-md-3">
                                                                                                        <label class="form-label fw-bold small text-muted">No Of Installment</label>
                                                                                                        <input type="number" class="form-control" name="no_of_installment" placeholder="0">
                                                                                                    </div> -->
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">Facility
                                                        Amount</label>
                                                    <input type="number" step="0.01" class="form-control"
                                                        name="facility_amount" placeholder="0.00">
                                                    <small class="fw-medium d-block mt-1 text-primary"
                                                        id="help_facility_amount" style="font-size:0.7rem;">Min: - | Max:
                                                        -</small>
                                                </div>
                                                <div class="col-md-6">
                                                </div>
                                            </div>

                                            <!-- Charges Section — loaded dynamically from selected product -->
                                            <div class="mt-4 border-top pt-4" id="leasing-charges-section">
                                                <div class="d-flex align-items-center fw-bold small text-uppercase mb-3">
                                                    <span
                                                        class="bg-primary bg-opacity-10 text-primary p-2 rounded-1 me-2"><i
                                                            class="bi bi-dash-square fs-5"></i></span> PRODUCT OTHER CHARGES
                                                </div>

                                                <table class="table table-sm table-borderless align-middle mb-4">
                                                    <thead style="border-bottom: 2px solid #f8f9fa;">
                                                        <tr class="small fw-bold text-dark">
                                                            <th class="py-3">DESCRIPTION</th>
                                                            <th class="py-3">DEDUCTION TYPE</th>
                                                            <th class="py-3 text-end">AMOUNT</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="leasing-charges-tbody" class="small">
                                                        <tr id="leasing-charges-empty">
                                                            <td colspan="3" class="text-center text-muted fst-italic py-3">
                                                                <i class="bi bi-info-circle me-1"></i>Select a product &amp;
                                                                item to load charges.
                                                            </td>
                                                        </tr>
                                                    </tbody>
                                                </table>

                                                <div
                                                    class="text-end border-top pt-3 d-flex justify-content-end align-items-center">
                                                    <span class=" small me-3">Estimated Total Surcharges:</span>
                                                    <span class="fw-bold text-primary fs-6"
                                                        id="total_estimated_surcharges">0.00 LKR</span>
                                                </div>

                                                <!-- Hidden totals for JS/calculation -->
                                                <div class="d-none">
                                                    <span id="lc_disbursement_total">0.00</span>
                                                    <span id="lc_first_inst_total">0.00</span>
                                                    <span id="lc_per_inst_total">0.00</span>
                                                </div>
                                            </div>

                                            <div class="row g-3 mt-3 border-top pt-3 bg-light rounded-3 p-2">
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold small text-muted">CUSTOMER AMOUNT <span
                                                            class="text-danger">*</span></label>
                                                    <input type="number" step="0.01" class="form-control bg-white"
                                                        id="calc_final_facility_amount" name="final_facility_amount"
                                                        placeholder="Final Facility Amount" required readonly>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold small text-muted">TOTAL INTEREST AMOUNT
                                                        <span class="text-danger">*</span></label>
                                                    <input type="number" step="0.01" class="form-control bg-white"
                                                        id="calc_total_interest_amount" name="total_interest_amount"
                                                        placeholder="Total Interest Amount" required readonly>
                                                </div>
                                                <div class="col-md-4">
                                                    <label class="form-label fw-bold small text-muted">INSTALLMENT <span
                                                            class="text-danger">*</span></label>
                                                    <input type="number" step="0.01" class="form-control bg-white"
                                                        id="calc_installment" name="installment" placeholder="Installment"
                                                        required readonly>
                                                </div>
                                            </div>

                                            <div class="mt-4 pt-4 border-top">
                                                <h6 class="text-uppercase fw-bold mb-3 small text-primary">BANK DETAILS</h6>
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold small text-muted">BANK NAME <span
                                                                class="text-danger">*</span></label>
                                                        <select class="form-select select2" name="bank_id" required
                                                            data-placeholder="Choose...">
                                                            <option value=""></option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold small text-muted">BRANCH NAME <span
                                                                class="text-danger">*</span></label>
                                                        <select class="form-select select2" name="branch_id" required
                                                            data-placeholder="Choose...">
                                                            <option value=""></option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-bold small text-muted">ACCOUNT NUMBER
                                                            <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="account_number"
                                                            placeholder="Account Number" required>
                                                    </div>
                                                </div>
                                                <div class="row mt-3 small fw-bold text-muted bg-light p-3 rounded-3 mx-0">
                                                    <div class="col-md-6 d-flex flex-column gap-2 mb-2 mb-md-0">
                                                        <div class="d-flex justify-content-between"><span>Penalty
                                                                Method:</span> <span class="text-dark">Every Installment
                                                                exact</span></div>
                                                        <div class="d-flex justify-content-between"><span>Penalty
                                                                Rate:</span> <span class="text-dark">1% per Days after 11
                                                                days</span></div>
                                                    </div>
                                                    <div class="col-md-6 d-flex flex-column gap-2">
                                                        <div class="d-flex justify-content-between"><span>Saving
                                                                Collection:</span> <span class="text-dark">Deduct from
                                                                installment</span></div>
                                                        <div class="d-flex justify-content-between"><span>Saving
                                                                Interest:</span> <span class="text-dark">0%</span></div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- TCC Collection Date -->
                                    <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                                        <div class="card-body p-4">
                                            <div
                                                class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-4">
                                                <h6 class="text-uppercase fw-bold mb-0 small text-muted">
                                                    <i class="bi bi-calendar-check me-2"></i>TCC COLLECTION DATE
                                                </h6>
                                            </div>
                                            <div class="row g-3 align-items-end mb-4">
                                                <div class="col-md-8">
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light border-end-0"><i
                                                                class="bi bi-calendar"></i></span>
                                                        <input type="date" class="form-control border-start-0"
                                                            name="tcc_collection_date">
                                                    </div>
                                                </div>
                                                <div class="col-md-4">
                                                    <button type="button" id="btn-generate-schedule"
                                                        class="btn btn-primary w-100 rounded-3 fw-bold shadow-sm"
                                                        onclick="generateLeasingSchedule()"><i
                                                            class="bi bi-calendar-plus me-1"></i>Generate Schedule</button>
                                                </div>
                                            </div>

                                            <div class="d-flex justify-content-between align-items-center mb-3">
                                                <div class="d-flex align-items-center gap-2">
                                                    <select class="form-select form-select-sm w-auto">
                                                        <option>25</option>
                                                        <option>50</option>
                                                        <option>100</option>
                                                    </select>
                                                    <span class="small text-muted">per page</span>
                                                </div>
                                                <div>
                                                    <div class="input-group input-group-sm">
                                                        <span class="input-group-text bg-white"><i
                                                                class="bi bi-search"></i></span>
                                                        <input type="text" class="form-control"
                                                            placeholder="Search schedule...">
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="table-responsive border rounded-3">
                                                <table class="table table-hover table-borderless mb-0 small">
                                                    <thead class="table-light border-bottom">
                                                        <tr>
                                                            <th class="text-muted fw-bold py-2 ps-3">#</th>
                                                            <th class="text-muted fw-bold py-2">COLLECTION DATE</th>
                                                            <th class="text-end text-muted fw-bold py-2">CAPITAL</th>
                                                            <th class="text-end text-muted fw-bold py-2">INTEREST</th>
                                                            <th class="text-end text-muted fw-bold py-2">CHARGES</th>
                                                            <th class="text-end text-muted fw-bold py-2 pe-3">TOTAL DUE</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody id="schedule-tbody">
                                                        <tr>
                                                            <td colspan="6"
                                                                class="text-center text-muted py-4 fst-italic small"><i
                                                                    class="bi bi-clock-history me-1"></i>Generate schedule
                                                                to view here.</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <!-- Right Column: Summary & Widgets -->
                                <div class="col-lg-4">
                                    <!-- Selected Item Details -->
                                    <div class="card border-0 shadow-sm rounded-4 bg-light mb-4">
                                        <div class="card-body p-4">
                                            <h6 class="text-uppercase fw-bold mb-3 small text-muted">
                                                <i class="bi bi-info-circle me-2"></i>SELECTED ITEM DETAILS
                                            </h6>
                                            <div class="d-flex flex-column gap-2 small fw-bold">
                                                <div class="d-flex justify-content-between border-bottom pb-1">
                                                    <span class="text-muted">Method:</span>
                                                    <span class="text-dark">Flat Rate</span>
                                                </div>
                                                <div class="d-flex justify-content-between border-bottom pb-1">
                                                    <span class="text-muted">Min Amt:</span>
                                                    <span class="text-dark">1</span>
                                                </div>
                                                <div class="d-flex justify-content-between border-bottom pb-1">
                                                    <span class="text-muted">Max Amt:</span>
                                                    <span class="text-dark">12</span>
                                                </div>
                                                <div class="d-flex justify-content-between border-bottom pb-1">
                                                    <span class="text-muted">Int. Rate:</span>
                                                    <span class="text-dark">11%</span>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-muted">Max Term:</span>
                                                    <span class="text-dark">12 Months</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Calculation Assistant -->
                                    <div
                                        class="card border border-primary border-opacity-25 shadow-sm rounded-4 bg-primary bg-opacity-10 mb-4 text-center">
                                        <div class="card-body p-4">
                                            <div class="bg-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3 shadow-sm"
                                                style="width: 50px; height: 50px;">
                                                <i class="bi bi-calculator text-primary fs-4"></i>
                                            </div>
                                            <h6 class="fw-bold mb-2 small text-primary">CALCULATION ASSISTANT</h6>
                                            <p class="small text-muted mb-0 lh-sm">Adjust inputs to see real-time updates in
                                                the summary section.</p>
                                        </div>
                                    </div>

                                    <!-- Loan Summary -->
                                    <div class="card border-0 shadow-sm rounded-4 bg-light mb-4">
                                        <div class="card-body p-4">
                                            <h6 class="text-uppercase fw-bold mb-4 small border-bottom pb-2 text-muted">
                                                <i class="bi bi-receipt me-2"></i>LOAN SUMMARY
                                            </h6>
                                            <div class="d-flex flex-column gap-3 small fw-bold">
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-muted">Loan Capital Amount</span>
                                                    <span class="text-dark" id="summary_capital">-</span>
                                                </div>
                                                <div class="d-flex justify-content-between">
                                                    <span class="text-muted">Loan Interest Amount</span>
                                                    <span class="text-dark" id="summary_interest">-</span>
                                                </div>
                                                <div class="d-flex justify-content-between border-top border-dark pt-2">
                                                    <span class="text-muted">Sub Total</span>
                                                    <span class="text-dark" id="summary_subtotal">-</span>
                                                </div>
                                                <div class="d-flex justify-content-between text-primary fs-6 mt-1 pb-1">
                                                    <span>Installment / Month</span>
                                                    <span id="summary_installment">-</span>
                                                </div>
                                                <div class="d-flex justify-content-between border-top pt-2">
                                                    <span class="text-muted">Disbursement Deductions</span>
                                                    <span class="text-danger" id="summary_disb_charges">0.00 LKR</span>
                                                </div>
                                                <div class="d-flex justify-content-between text-success fs-6 mt-1 pb-1">
                                                    <span>Net Disbursement Amount</span>
                                                    <span id="summary_net_disbursement">-</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <div id="content-guarantor" class="step-content-section p-0">
                            <!-- Guarantor Management Header -->
                            <div class="mb-4 d-flex align-items-center">
                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3 shadow-sm"
                                    style="width: 45px; height: 45px;">
                                    <i class="bi bi-people text-primary fs-5"></i>
                                </div>
                                <h5 class="mb-0 fw-bold text-primary text-uppercase"
                                    style="letter-spacing: 1px; font-size: 0.95rem;">Guarantor Management Section</h5>
                            </div>

                            <!-- Guarantor Placeholder -->
                            <div id="guarantors-placeholder"
                                class="text-center py-5 border rounded-4 bg-light bg-opacity-50 mb-4">
                                <div class="mb-3">
                                    <i class="bi bi-info-circle text-primary fs-1 opacity-50"></i>
                                </div>
                                <h6 class="fw-bold text-dark">Select a Product to Load Guarantors</h6>
                                <p class="text-muted small mb-0">Guarantor requirements are based on the selected product
                                    configuration.</p>
                            </div>

                            <div id="guarantors-content" class="d-none">
                                <!-- Guarantor Tabs -->
                                <ul class="nav nav-pills mb-4 gap-3 align-items-center" id="guarantor-tabs" role="tablist">
                                    <!-- Populated dynamically -->
                                </ul>

                                <!-- Tab Content -->
                                <div class="tab-content border-top pt-4" id="guarantor-tabs-content">
                                    <!-- Populated dynamically -->
                                </div>
                            </div>


                        </div>

                        <div id="content-pdc" class="step-content-section p-0">
                            <!-- Header -->
                            <div class="mb-4 d-flex align-items-center">
                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3 shadow-sm"
                                    style="width: 45px; height: 45px;">
                                    <i class="bi bi-person-badge text-primary fs-5"></i>
                                </div>
                                <h5 class="mb-0 fw-bold text-primary text-uppercase"
                                    style="letter-spacing: 1px; font-size: 0.95rem;">PDC Management Section</h5>
                            </div>

                            <!-- Main Form Card -->
                            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                                <div class="card-body p-4">
                                    <h6 class="text-uppercase fw-bold mb-4 small border-bottom pb-2 text-muted">
                                        <i class="bi bi-credit-card me-2"></i>Create New PDC Security
                                    </h6>
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">CUSTOMER LEASING ID <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="pdc_customer_leasing_loan_no"
                                                placeholder="Auto-populated" readonly style="background-color: #f8f9fa;">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">IDENTIFICATION <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select select2" name="pdc_identification"
                                                id="pdc_identification" onchange="togglePdcFields()">
                                                <option value="Cheque" selected>Cheque</option>
                                                <option value="CR Book">CR Book (Certificate of Registration)</option>
                                                <option value="Deed">Deed (Signed Contract)</option>
                                            </select>
                                        </div>

                                        <!-- Cheque Specific Fields -->
                                        <div class="col-12 pdc-type-section" id="section-pdc-cheque">
                                            <div class="row g-4">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">CHEQUE STATUS</label>
                                                    <div class="d-flex align-items-center gap-4 mt-2">
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="cheque_status" id="cheque_status_blank" value="blank"
                                                                checked onchange="togglePdcDate()">
                                                            <label class="form-check-label small fw-medium text-dark"
                                                                for="cheque_status_blank">Blank</label>
                                                        </div>
                                                        <div class="form-check">
                                                            <input class="form-check-input" type="radio"
                                                                name="cheque_status" id="cheque_status_dated" value="dated"
                                                                onchange="togglePdcDate()">
                                                            <label class="form-check-label small fw-medium text-dark"
                                                                for="cheque_status_dated">Dated</label>
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">BANK <span
                                                            class="text-danger">*</span></label>
                                                    <select class="form-select select2" name="pdc_bank_id"
                                                        data-placeholder="Choose">
                                                        <option value=""></option>
                                                        @if(isset($banks))
                                                            @foreach($banks as $bank)
                                                                <option
                                                                    value="{{ is_array($bank) ? ($bank['code'] ?? '') : ($bank->bank_code ?? $bank->id ?? '') }}">
                                                                    {{ is_array($bank) ? ($bank['name'] ?? '') : ($bank->bank_name ?? $bank->name ?? '') }}
                                                                </option>
                                                            @endforeach
                                                        @endif
                                                    </select>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">CHEQUE DATE <span
                                                            class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <span class="input-group-text bg-light border-end-0 text-muted"><i
                                                                class="bi bi-calendar3"></i></span>
                                                        <input type="text" class="form-control border-start-0"
                                                            name="pdc_cheque_date" id="pdc_cheque_date"
                                                            placeholder="Select Date" style="cursor: pointer;">
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">CHEQUE NO. <span
                                                            class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" name="pdc_cheque_no"
                                                            placeholder="Cheque No">
                                                        <span class="input-group-text bg-light text-muted border-start-0"><i
                                                                class="bi bi-hash"></i></span>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">OWNERSHIP <span
                                                            class="text-danger">*</span></label>
                                                    <select class="form-select select2" name="pdc_ownership"
                                                        data-placeholder="Choose">
                                                        <option value=""></option>
                                                        <option value="Customer">Customer</option>
                                                        <option value="Guarantor 1">Guarantor 1</option>
                                                        <option value="Guarantor 2">Guarantor 2</option>
                                                        <option value="Third Party">Third Party</option>
                                                    </select>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- CR Book Specific Fields -->
                                        <div class="col-12 pdc-type-section d-none" id="section-pdc-cr-book">
                                            <div class="row g-4">
                                                <div class="col-md-6">
                                                    <label class="form-label fw-bold small text-muted">BOOK DATE <span
                                                            class="text-danger">*</span></label>
                                                    <div class="input-group">
                                                        <input type="text" class="form-control bg-white"
                                                            name="pdc_book_date" id="pdc_book_date"
                                                            placeholder="Select Date">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Common Reference Details (Visible for all types) -->
                                        <div class="col-12 mt-4" id="section-pdc-reference">
                                            <label class="form-label fw-bold small text-muted">REFERENCE DETAILS <span
                                                    class="text-danger">*</span></label>
                                            <textarea class="form-control" name="pdc_reference_details" rows="3"
                                                placeholder="Enter any additional reference information or special instructions..."></textarea>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        </div>

                        <script>
                            function togglePdcFields() {
                                const type = document.getElementById('pdc_identification').value;
                                document.querySelectorAll('.pdc-type-section').forEach(s => s.classList.add('d-none'));

                                if (type === 'Cheque') {
                                    document.getElementById('section-pdc-cheque').classList.remove('d-none');
                                } else if (type === 'CR Book') {
                                    document.getElementById('section-pdc-cr-book').classList.remove('d-none');
                                }
                                // Deed only needs reference details, which is always visible
                            }

                            function togglePdcDate() {
                                const isDated = document.getElementById('cheque_status_dated').checked;
                                const dateInput = document.getElementById('pdc_cheque_date');
                                if (isDated) {
                                    dateInput.readOnly = false;
                                    dateInput.classList.remove('text-muted');
                                    dateInput.style.backgroundColor = '#fff';
                                } else {
                                    dateInput.readOnly = true;
                                    dateInput.value = '';
                                    dateInput.classList.add('text-muted');
                                    dateInput.style.backgroundColor = '#f8f9fa';
                                }
                            }
                        </script>

                        <!-- ============================== -->
                        <!-- CHEQUE DEFINE STEP CONTENT   -->
                        <!-- ============================== -->
                        <div id="content-cheque" class="step-content-section p-0">
                            <!-- Header -->
                            <div class="mb-4 d-flex align-items-center">
                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3 shadow-sm"
                                    style="width: 45px; height: 45px;">
                                    <i class="bi bi-receipt text-primary fs-5"></i>
                                </div>
                                <h5 class="mb-0 fw-bold text-primary text-uppercase"
                                    style="letter-spacing: 1px; font-size: 0.95rem;">Cheque Define Section</h5>
                            </div>

                            <!-- Info Row Card (auto-populated from leasing record) -->
                            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                                <div class="card-body p-4">
                                    <h6 class="text-uppercase fw-bold mb-4 small border-bottom pb-2 text-muted">
                                        <i class="bi bi-info-circle me-2"></i>Application Reference
                                    </h6>
                                    <div class="row g-3">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Customer Code</label>
                                            <input type="text" class="form-control bg-light" id="cheque_customer_code"
                                                placeholder="Auto-populated" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Facility Code</label>
                                            <input type="text" class="form-control bg-light" id="cheque_facility_code"
                                                placeholder="Auto-populated" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">NIC</label>
                                            <input type="text" class="form-control bg-light" id="cheque_nic"
                                                placeholder="Auto-populated" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Title <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control" id="cheque_title" name="cheque_title"
                                                placeholder="Enter title">
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Customer Name</label>
                                            <input type="text" class="form-control bg-light" id="cheque_customer_name"
                                                placeholder="Auto-populated" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Facility Amount</label>
                                            <input type="text" class="form-control bg-light" id="cheque_facility_amount"
                                                placeholder="Auto-populated" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Cheque Rows Card -->
                            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                                <div class="card-body p-4">
                                    <div class="d-flex align-items-center justify-content-between border-bottom pb-3 mb-4">
                                        <h6 class="text-uppercase fw-bold mb-0 small text-muted">
                                            <i class="bi bi-list-check me-2"></i>Cheque Entries
                                        </h6>
                                        <button type="button" class="btn btn-primary rounded-3 px-3 fw-bold shadow-sm"
                                            id="btn-add-cheque-row" onclick="addChequeRow()">
                                            <i class="bi bi-plus-lg me-1"></i> Add Row
                                        </button>
                                    </div>

                                    <!-- Cheque Rows Table -->
                                    <div class="table-responsive">
                                        <table class="table table-bordered align-middle" id="cheque-rows-table">
                                            <thead class="table-light">
                                                <tr>
                                                    <th class="small fw-bold text-muted">#</th>
                                                    <th class="small fw-bold text-muted">Payee Name</th>
                                                    <th class="small fw-bold text-muted">NIC / BR No.</th>
                                                    <th class="small fw-bold text-muted">Instructions</th>
                                                    <th class="small fw-bold text-muted">Payment Amount</th>
                                                    <th class="small fw-bold text-muted">Bank Name</th>
                                                    <th class="small fw-bold text-muted">Branch Name</th>
                                                    <th class="small fw-bold text-muted">Account Number</th>
                                                    <th class="small fw-bold text-muted"></th>
                                                </tr>
                                            </thead>
                                            <tbody id="cheque-rows-body">
                                                <!-- rows injected by JS -->
                                            </tbody>
                                        </table>
                                        <div id="cheque-rows-empty" class="text-center py-4 text-muted">
                                            <i class="bi bi-receipt fs-2 opacity-25 d-block mb-2"></i>
                                            <small>No cheque entries yet. Click <strong>Add Row</strong> to begin.</small>
                                        </div>
                                    </div>

                                    <!-- Totals Row -->
                                    <div class="row g-3 justify-content-end mt-2">
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold small text-muted">Total Amount <span
                                                    class="text-danger">*</span></label>
                                            <input type="number" step="0.01" class="form-control bg-light fw-bold"
                                                id="cheque_total_amount" name="cheque_total_amount" placeholder="0.00"
                                                readonly>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label fw-bold small text-muted">Balance Amount <span
                                                    class="text-danger">*</span></label>
                                            <input type="number" step="0.01" class="form-control" id="cheque_balance_amount"
                                                name="cheque_balance_amount" placeholder="0.00">
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- ============================== -->
                        <!-- CR & DOCS CARD (STEP 9)       -->
                        <!-- ============================== -->
                        <div id="content-docs" class="step-content-section p-0">
                            <!-- Header -->
                            <div class="mb-4 d-flex align-items-center">
                                <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3 shadow-sm"
                                    style="width: 45px; height: 45px;">
                                    <i class="bi bi-file-earmark-text text-primary fs-5"></i>
                                </div>
                                <h5 class="mb-0 fw-bold text-primary text-uppercase"
                                    style="letter-spacing: 1px; font-size: 0.95rem;">CR & DOCS Section</h5>
                            </div>

                            <!-- Customer & Facility Details Section -->
                            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                                <div class="card-body p-4">
                                    <h6 class="text-uppercase fw-bold mb-4 small border-bottom pb-2 text-muted">
                                        <i class="bi bi-person-badge me-2 text-primary"></i>Customer & Facility Details
                                    </h6>
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Customer Code <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted"><i
                                                        class="bi bi-hash"></i></span>
                                                <input type="text" class="form-control bg-light border-start-0"
                                                    id="docs_customer_code" placeholder="CUST-00000" readonly>
                                                <span class="input-group-text bg-light border-start-0 text-success"><i
                                                        class="bi bi-check-circle-fill"></i></span>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Facility Code <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted"><i
                                                        class="bi bi-link-45deg"></i></span>
                                                <input type="text" class="form-control bg-light border-start-0"
                                                    id="docs_facility_code" placeholder="FAC-000" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Customer Name <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted"><i
                                                        class="bi bi-person"></i></span>
                                                <input type="text"
                                                    class="form-control bg-light border-start-0 text-dark fw-medium"
                                                    id="docs_customer_name" placeholder="Full legal name" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">NIC / National ID <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted"><i
                                                        class="bi bi-person-vcard"></i></span>
                                                <input type="text" class="form-control border-start-0 border-end-0"
                                                    id="docs_nic" placeholder="00000-0000000-0" readonly
                                                    style="background-color: #f8f9fa;">
                                                <span class="input-group-text bg-light border-start-0 text-muted"><i
                                                        class="bi bi-info-circle"></i></span>
                                            </div>
                                            <div class="mt-1" style="font-size: 0.65rem; color: #dc3545;">
                                                <i class="bi bi-info-circle me-1"></i> ID format must match 13-digit
                                                standard
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Facility Amount <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span
                                                    class="input-group-text bg-light border-end-0 text-muted small fw-bold">LKR</span>
                                                <input type="text" class="form-control bg-light border-start-0"
                                                    id="docs_facility_amount" placeholder="0.00" readonly>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Vehicle Specifications Section -->
                            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                                <div class="card-body p-4">
                                    <h6 class="text-uppercase fw-bold mb-4 small border-bottom pb-2 text-muted">
                                        <i class="bi bi-car-front me-2 text-primary"></i>Vehicle Specifications
                                    </h6>
                                    <div class="row g-4">
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Vehicle Make <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control bg-light" id="docs_vehicle_make"
                                                placeholder="e.g. Toyota, Honda" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Model No. <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control bg-light" id="docs_vehicle_model"
                                                placeholder="e.g. Corolla XLI" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Engine CC. <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control bg-light" id="docs_engine_cc"
                                                placeholder="e.g. 1800" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Chasse No. <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control bg-light" id="docs_chassis_no"
                                                placeholder="Enter 17-digit VIN" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Manufacturing Year <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted"><i
                                                        class="bi bi-calendar3"></i></span>
                                                <input type="text" class="form-control bg-light border-start-0"
                                                    id="docs_manu_year" placeholder="YYYY" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Colour <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted"><i
                                                        class="bi bi-palette"></i></span>
                                                <input type="text" class="form-control bg-light border-start-0"
                                                    id="docs_vehicle_colour" placeholder="Exterior paint name" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Registered No. <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" class="form-control bg-light" id="docs_reg_no"
                                                placeholder="e.g. ABC-1234" readonly>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Registered Year <span
                                                    class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <span class="input-group-text bg-light border-end-0 text-muted"><i
                                                        class="bi bi-calendar-check"></i></span>
                                                <input type="text" class="form-control bg-light border-start-0"
                                                    id="docs_reg_year" placeholder="YYYY" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <label class="form-label fw-bold small text-muted">Duplicate Key <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select border-primary border-opacity-25"
                                                id="docs_duplicate_key" name="cr_docs_duplicate_key"
                                                style="background-color: #f0f4ff;">
                                                <option value="No" selected>No</option>
                                                <option value="Yes">Yes</option>
                                                <option value="Available">Available</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Supporting Documentation Section -->
                            <div class="card border-0 shadow-sm rounded-4 bg-white mb-4">
                                <div class="card-body p-4">
                                    <h6 class="text-uppercase fw-bold mb-4 small border-bottom pb-2 text-muted">
                                        <i class="bi bi-file-earmark-pdf me-2 text-primary"></i>Supporting Documentation
                                    </h6>
                                    <div>
                                        <label class="form-label fw-bold small text-muted">Original CR Document <span
                                                class="text-danger">*</span></label>
                                        <div class="d-flex flex-column gap-3">
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="flex-shrink-0">
                                                    <label for="cr_upload_input"
                                                        class="btn btn-outline-secondary rounded-3 px-3 py-2 fw-bold d-flex align-items-center gap-2">
                                                        <i class="bi bi-file-earmark-arrow-up"></i> Choose File
                                                    </label>
                                                    <input type="file" id="cr_upload_input" name="cr_document_url"
                                                        class="d-none" onchange="handleCrDocUpload(this)">
                                                </div>
                                                <div id="cr_upload_preview_container"
                                                    class="flex-grow-1 border rounded-3 p-2 d-flex align-items-center justify-content-between bg-light bg-opacity-50"
                                                    style="min-height: 45px;">
                                                    <div class="d-flex align-items-center gap-2">
                                                        <i class="bi bi-info-circle text-primary"></i>
                                                        <span class="small text-muted fw-medium" id="cr_filename_display">No
                                                            file selected</span>
                                                    </div>
                                                    <span class="badge bg-secondary rounded-pill opacity-50 d-none"
                                                        id="cr_attached_badge">Attached</span>
                                                </div>
                                            </div>
                                            <!-- Image Preview Area -->
                                            <div id="cr_image_preview_box"
                                                class="d-none border rounded-4 p-3 bg-light text-center position-relative shadow-sm"
                                                style="max-width: 300px;">
                                                <button type="button"
                                                    class="btn btn-sm btn-danger rounded-circle position-absolute top-0 end-0 translate-middle shadow-sm"
                                                    onclick="clearCrDocUpload()" style="z-index: 10;">
                                                    <i class="bi bi-x"></i>
                                                </button>
                                                <img id="cr_image_preview" src="#" alt="CR Document Preview"
                                                    class="img-fluid rounded-3 shadow-sm" style="max-height: 200px;">
                                                <div class="mt-2 small fw-bold text-primary"><i
                                                        class="bi bi-eye me-1"></i>Document Preview</div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>


                    </div>
        </form>

        <!-- Footer -->
        <div class="system-footer border-top">
            <span class="fst-italic opacity-75">* All selections are logged for compliance audits.</span>
            <span class="fw-medium text-dark"><span class="bg-primary rounded-circle d-inline-block me-2"
                    style="width: 8px; height: 8px;"></span>System Online</span>
        </div>
    </div>
    </div>
    </div>
    </div>
    </div> <!-- End Container -->

    <!-- Sentinel: marks where the nav footer should 'land' when scrolled to bottom -->
    <div id="nav-footer-sentinel"></div>

    <!-- Sticky Navigation Footer -->
    <div id="sticky-navigation-footer" class="bg-white border-top py-2 shadow-sm"
        style="position: fixed; bottom: 0; left: 0; right: 0; z-index: 1019;">
        <div class="container-fluid px-4 d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center">
                <div
                    class="rounded-pill bg-primary bg-opacity-10 px-3 py-2 border border-primary border-opacity-25 d-flex align-items-center">
                    <div id="footer-step-dot" class="rounded-circle bg-primary me-2" style="width: 8px; height: 8px;"></div>
                    <span id="footer-step-indicator" class="text-primary fw-bold small text-uppercase"
                        style="letter-spacing: 1px; font-size: 0.75rem;">
                        Step 1 of 9: About Customer
                    </span>
                </div>
            </div>
            <div class="d-flex gap-2">
                <button type="button" id="footer-prev-btn"
                    class="btn btn-light rounded-pill px-4 fw-bold text-secondary shadow-sm border-0 bg-light"
                    onclick="handleFooterPrev()" style="display: none;">
                    <i class="bi bi-arrow-left me-2"></i> Previous
                </button>
                <button type="button" id="footer-next-btn"
                    class="btn rounded-pill px-5 fw-bold text-white shadow-sm border-0" style="background-color: #e28e67;"
                    onclick="handleFooterNext()">
                    Save & Next <i class="bi bi-arrow-right ms-2"></i>
                </button>
            </div>
        </div>
    </div>



    <!-- Fullscreen Image Modal -->
    <div class="modal fade" id="fullscreenImageModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-xl">
            <div class="modal-content bg-transparent border-0">
                <div class="modal-header border-0 pb-0 justify-content-end">
                    <button type="button" class="btn-close btn-close-white fs-4" data-bs-dismiss="modal" aria-label="Close"
                        style="filter: invert(1) grayscale(100%) brightness(200%);"></button>
                </div>
                <div class="modal-body text-center pt-0">
                    <img src="" id="fullscreenImage" class="img-fluid rounded shadow-lg"
                        style="max-height: 85vh; object-fit: contain;">
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        // Inject Product Data
        window.productsData = @json($products);

        // Step Sequence for Footer Navigation
        const stepSequence = [
            'content-customer',
            'content-introducers',
            'content-vehicle',
            'content-insurance',
            'content-product',
            'content-guarantor',
            'content-pdc',
            'content-cheque',
            'content-docs'
        ];

        const stepTitles = [
            'About Customer',
            'Introducers',
            'Vehicle Asset',
            'Insurance',
            'Lease Details',
            'Guarantors',
            'PDC Security',
            'Cheque Define',
            'CR & Docs'
        ];

        // ── Footer Navigation Functions ──────────────────────────────────────────
        window.updateNavigationFooter = function (targetId) {
            const currentIndex = stepSequence.indexOf(targetId);
            const prevBtn = document.getElementById('footer-prev-btn');
            const nextBtn = document.getElementById('footer-next-btn');
            const indicator = document.getElementById('footer-step-indicator');

            if (currentIndex === -1 || !prevBtn || !nextBtn) return;

            // Update step indicator text
            if (indicator) indicator.innerText = `Step ${currentIndex + 1} of ${stepSequence.length}: ${stepTitles[currentIndex]}`;

            // Show/hide Previous button
            prevBtn.style.setProperty('display', currentIndex === 0 ? 'none' : 'block', 'important');

            // Next button: last step becomes Submit
            if (currentIndex === stepSequence.length - 1) {
                nextBtn.innerHTML = 'Submit Application <i class="bi bi-check2-circle ms-2"></i>';
            } else {
                nextBtn.innerHTML = 'Save & Next <i class="bi bi-arrow-right ms-2"></i>';
            }
        };

        window.handleFooterNext = function () {
            const activeSection = document.querySelector('.step-content-section.active');
            if (!activeSection) return;

            const currentIndex = stepSequence.indexOf(activeSection.id);
            if (currentIndex === stepSequence.length - 1) {
                // Last step — submit the form
                const submitBtn = document.querySelector('button[form="loan-form"][type="submit"]');
                if (submitBtn) submitBtn.click();
                else document.getElementById('loan-form').submit();
            } else if (currentIndex >= 0) {
                window.openStep(stepSequence[currentIndex + 1]);
            }
        };

        window.handleFooterPrev = function () {
            const activeSection = document.querySelector('.step-content-section.active');
            if (!activeSection) return;

            const currentIndex = stepSequence.indexOf(activeSection.id);
            if (currentIndex > 0) {
                window.openStep(stepSequence[currentIndex - 1]);
            }
        };
        // ────────────────────────────────────────────────────────────────────────


        window.collectionDays = @json($collectionDays);
        // Inject Max Instalment Days from AppSettings
        window.maxInstalmentDays = @json($maxInstalmentDays);
        // Inject Maximum Loans For Customer from AppSettings
        window.maximumLoansForCustomer = @json($maximumLoansForCustomer);
        // Inject Introducers Data
        window.introducersData = @json($introducers);
        // Inject Banks Data
        window.banksData = @json($banks);

        // Image preview for vehicle documents
        window.previewDocImage = function (input) {
            const container = input.closest('.container-preview-doc');
            const previewImg = container.querySelector('.preview-image');
            const previewIcon = container.querySelector('.preview-icon');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    if (previewImg) {
                        previewImg.src = e.target.result;
                        previewImg.classList.remove('d-none');
                    }
                    if (previewIcon) {
                        previewIcon.classList.add('d-none');
                    }
                }
                reader.readAsDataURL(input.files[0]);
            }
        };

        window.viewFullscreenImage = function (el) {
            const img = el.querySelector('.preview-image');
            if (img && !img.classList.contains('d-none') && img.src) {
                document.getElementById('fullscreenImage').src = img.src;
                var modalEl = document.getElementById('fullscreenImageModal');
                var modal = bootstrap.Modal.getInstance(modalEl);
                if (!modal) {
                    modal = new bootstrap.Modal(modalEl);
                }
                modal.show();
            }
        };
    </script>
    <!-- External JS for logic (Using Vite for correct build/dev loading) -->
    <!-- Select2 already included in admin layout head -->
    <script>
        // Custom logic for the modern UI interactiveness
        document.addEventListener('DOMContentLoaded', function () {



            // --- VALIDATION UI HANDLERS ---
            window.handleValidationErrors = function (xhr, stepId) {
                const stepCard = document.getElementById(stepId);
                const sectionId = stepId ? stepId.replace('step-', 'content-') : null;
                const sectionSelector = sectionId ? `#${sectionId}` : '';

                if (stepCard) {
                    stepCard.classList.remove('step-default', 'step-green');
                    stepCard.classList.add('step-orange');
                }

                // Clear existing validation messages ONLY within this section (or globally if no sectionId)
                if (sectionId) {
                    $(`${sectionSelector} .is-invalid`).removeClass('is-invalid');
                    $(`${sectionSelector} .invalid-feedback`).remove();
                    $(`${sectionSelector} .select2-selection`).removeClass('border-danger');
                } else {
                    $('.is-invalid').removeClass('is-invalid');
                    $('.invalid-feedback').remove();
                    $('.select2-selection').removeClass('border-danger');
                }

                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors || {};

                    Object.keys(errors).forEach(key => {
                        const messages = errors[key];

                        // Convert dot notation (e.g., items.0.name) to bracket notation (e.g., items[0][name])
                        let convertedKey = key;
                        if (key.includes('.')) {
                            const parts = key.split('.');
                            convertedKey = parts[0] + '[' + parts.slice(1).join('][') + ']';
                        }

                        // Try finding by name or ID (scoped to section if possible)
                        let field;
                        if (sectionId) {
                            field = $(`#${sectionId} [name="${convertedKey}"]`);
                            if (field.length === 0) field = $(`#${sectionId} #${convertedKey}`);
                            if (field.length === 0) field = $(`#${sectionId} [name="${key}"]`);
                        } else {
                            field = $(`[name="${convertedKey}"]`);
                            if (field.length === 0) field = $(`#${key}`);
                            if (field.length === 0) field = $(`[name="${key}"]`);
                        }

                        if (field.length > 0) {
                            field.addClass('is-invalid');

                            // Specific Select2 Handling
                            if (field.hasClass('select2-hidden-accessible')) {
                                const s2Container = field.next('.select2-container');
                                s2Container.find('.select2-selection').addClass('border-danger');
                                const errorHtml = `<div class="invalid-feedback d-block mt-1">${messages[0]}</div>`;
                                s2Container.after(errorHtml);
                            } else {
                                const errorHtml = `<div class="invalid-feedback d-block">${messages[0]}</div>`;
                                if (field.closest('.input-group').length > 0) {
                                    field.closest('.input-group').after(errorHtml);
                                } else {
                                    field.after(errorHtml);
                                }
                            }
                        }
                    });
                } else if (xhr.responseJSON && xhr.responseJSON.message) {
                    // Fallback for other errors
                    console.error("Non-422 error:", xhr.responseJSON.message);
                }
            };

            window.handleValidationSuccess = function (response, stepId) {
                const stepCard = document.getElementById(stepId);
                const sectionId = stepId ? stepId.replace('step-', 'content-') : null;
                const sectionSelector = sectionId ? `#${sectionId}` : '';

                if (stepCard) {
                    stepCard.classList.remove('step-default', 'step-orange');
                    stepCard.classList.add('step-green');
                }

                // Clear validation errors ONLY for this section
                if (sectionId) {
                    $(`${sectionSelector} .is-invalid`).removeClass('is-invalid');
                    $(`${sectionSelector} .invalid-feedback`).remove();
                    $(`${sectionSelector} .select2-selection`).removeClass('border-danger');
                } else {
                    $('.is-invalid').removeClass('is-invalid');
                    $('.invalid-feedback').remove();
                    $('.select2-selection').removeClass('border-danger');
                }

                if (typeof showDraftIndicator === 'function') {
                    showDraftIndicator();
                }
            };

            window.openStep = function (targetId, el) {
                // Auto save draft of current section before switching
                window.saveDraft();

                // Find el if not provided (needed for navigation buttons)
                if (!el) {
                    el = document.querySelector(`.step-card[onclick*="'${targetId}'"]`);
                }

                // Remove active class from all stepper cards
                document.querySelectorAll('.step-card').forEach(card => {
                    card.classList.remove('active');
                });

                // Add active class to clicked card
                if (el) {
                    el.classList.add('active');
                }

                // Hide all content sections
                document.querySelectorAll('.step-content-section').forEach(section => {
                    section.classList.remove('active');
                });

                // Show target content section
                const targetSection = document.getElementById(targetId);
                if (targetSection) {
                    targetSection.classList.add('active');

                    // If entering Cheque Define step, populate reference fields from DOM
                    if (targetId === 'content-cheque') {
                        populateChequeApplicationReference();
                    }

                    // If entering CR & Docs step, populate reference fields from DOM
                    if (targetId === 'content-docs') {
                        populateCrDocsAction();
                    }

                    // Update Sticky Navigation Footer
                    if (typeof window.updateNavigationFooter === 'function') {
                        window.updateNavigationFooter(targetId);
                    }

                    // Scroll to top of content
                    window.scrollTo({ top: 0, behavior: 'smooth' });
                }
            };


            function populateChequeApplicationReference() {
                // 1. Customer Name & NIC from Step 1 Profile Card
                const custName = $('#lease-cust-name').text().trim();
                const custNic = $('#lease-cust-nic').text().trim();

                // 2. Customer Code from Selection
                const customerSearch = $('#lease-customer-search option:selected').text();
                let custCode = 'N/A';
                const codeMatch = customerSearch.match(/\((C-[^\)]+)\)/);
                if (codeMatch) custCode = codeMatch[1];

                // 3. Facility Code (Lease No) from PDC step hidden/readonly field
                const facilityCode = $('#pdc_customer_leasing_loan_no').val() || 'N/A';

                // 4. Facility Amount from Net Disbursement Summary in Product Step
                const facilityAmount = $('#summary_net_disbursement').text().replace(/[^0-9\.]/g, '') || '0.00';

                // Populate fields
                $('#cheque_customer_name').val(custName);
                $('#cheque_nic').val(custNic);
                $('#cheque_customer_code').val(custCode);
                $('#cheque_facility_code').val(facilityCode);
                $('#cheque_facility_amount').val(parseFloat(facilityAmount).toLocaleString('en-US', { minimumFractionDigits: 2 }));

                // Recompute initial balance
                recomputeChequeTotal();
            }

            // --- Card-Specific Save Handlers ---
            window.saveCustomerData = function (formData) {
                console.log("Processing Customer Data...", formData);

                // Ensure 'id' is sent if we have a customer_leasing_id
                const leasingId = $('#customer_leasing_id').val();
                if (leasingId && !formData.has('id')) {
                    formData.append('id', leasingId);
                }

                $.ajax({
                    url: "{{ route('finance-lease.save-customer') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (response) {
                        if (response.success) {
                            if (!document.getElementById('customer_leasing_id')) {
                                $('<input>').attr({
                                    type: 'hidden',
                                    id: 'customer_leasing_id',
                                    name: 'customer_leasing_id',
                                    value: response.id
                                }).appendTo('#loan-form');
                            } else {
                                $('#customer_leasing_id').val(response.id);
                            }
                            $('#pdc_customer_leasing_loan_no').val(response.loan_no);
                            console.log("Customer data saved, ID:", response.id);

                            window.handleValidationSuccess(response, 'step-customer');

                            // Update URL with ID to allow refreshing as an edit
                            const newUrl = response.url;
                            if (newUrl && window.location.href !== newUrl) {
                                window.history.pushState({ path: newUrl }, '', newUrl);
                            }
                        }
                    },
                    error: function (xhr) {
                        window.handleValidationErrors(xhr, 'step-customer');
                    }
                });
                return formData;
            };

            window.saveGuarantorData = function (form) {
                const customerLeasingId = $('#customer_leasing_id').val();
                if (!customerLeasingId) return;

                // Determine which guarantor tab is active (G1, G2, G3...)
                const activeTab = document.querySelector('#guarantor-tabs .nav-link.active');
                if (!activeTab) return;

                // Extract index from tab ID (e.g., "g1-tab" -> 1)
                const match = activeTab.id.match(/g(\d+)-tab/);
                if (!match) return;
                const guarantorId = match[1];

                // Extract only this guarantor's data and map to API expected fields
                const gFormData = new FormData();
                gFormData.append('customer_leasing_id', customerLeasingId);
                gFormData.append('guarantor_index', guarantorId);

                // Use the new dynamic naming: guarantors[i][customer_id]
                const customerId = $(`[name="guarantors[${guarantorId}][customer_id]"]`).val();
                const type = $(`[name="guarantors[${guarantorId}][type]"]`).val();

                if (!customerId) return; // Don't save if no customer selected

                gFormData.append('customer_id', customerId);
                gFormData.append('type', type);

                $.ajax({
                    url: "{{ route('finance-lease.save-guarantor') }}",
                    method: "POST",
                    data: gFormData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (response) {
                        if (response.success) {
                            window.handleValidationSuccess(response, 'step-guarantor');
                        }
                    },
                    error: function (xhr) {
                        console.error('Failed to save guarantor data:', xhr.responseText);
                        window.handleValidationErrors(xhr, 'step-guarantor');
                    }
                });
            };


            window.saveIntroducerData = function (formData) {
                const customerLeasingId = $('#customer_leasing_id').val();
                if (customerLeasingId) {
                    if (!formData.has('customer_leasing_id')) formData.append('customer_leasing_id', customerLeasingId);
                    $.ajax({
                        url: "{{ route('finance-lease.save-introducer') }}",
                        method: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        success: function (response) {
                            if (response.success) window.handleValidationSuccess(response, 'step-introducers');
                        },
                        error: function (xhr) {
                            window.handleValidationErrors(xhr, 'step-introducers');
                        }
                    });
                }
                return formData;
            };

            window.saveVehicleData = function (formData) {
                const customerLeasingId = $('#customer_leasing_id').val();
                if (customerLeasingId) {
                    if (!formData.has('customer_leasing_id')) formData.append('customer_leasing_id', customerLeasingId);
                    $.ajax({
                        url: "{{ route('finance-lease.save-vehicle') }}",
                        method: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        success: function (response) {
                            if (response.success) window.handleValidationSuccess(response, 'step-vehicle');
                        },
                        error: function (xhr) {
                            window.handleValidationErrors(xhr, 'step-vehicle');
                        }
                    });
                }
                return formData;
            };

            window.saveInsuranceData = function (formData) {
                const customerLeasingId = $('#customer_leasing_id').val();
                if (customerLeasingId) {
                    if (!formData.has('customer_leasing_id')) formData.append('customer_leasing_id', customerLeasingId);
                    $.ajax({
                        url: "{{ route('finance-lease.save-insurance') }}",
                        method: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        success: function (response) {
                            if (response.success) window.handleValidationSuccess(response, 'step-insurance');
                        },
                        error: function (xhr) {
                            window.handleValidationErrors(xhr, 'step-insurance');
                        }
                    });
                }
                return formData;
            };

            window.saveProductData = function (formData) {
                const customerLeasingId = $('#customer_leasing_id').val();
                if (customerLeasingId) {
                    if (!formData.has('customer_leasing_id')) formData.append('customer_leasing_id', customerLeasingId);
                    $.ajax({
                        url: "{{ route('finance-lease.save-product') }}",
                        method: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        success: function (response) {
                            if (response.success) window.handleValidationSuccess(response, 'step-product');
                        },
                        error: function (xhr) {
                            window.handleValidationErrors(xhr, 'step-product');
                        }
                    });
                }
                return formData;
            };

            window.savePdcSecurityData = function (formData) {
                const customerLeasingId = $('#customer_leasing_id').val();
                if (customerLeasingId) {
                    if (!formData.has('customer_leasing_id')) formData.append('customer_leasing_id', customerLeasingId);
                    $.ajax({
                        url: "{{ route('finance-lease.save-pdc') }}",
                        method: "POST",
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        success: function (response) {
                            if (response.success) window.handleValidationSuccess(response, 'step-pdc');
                        },
                        error: function (xhr) {
                            window.handleValidationErrors(xhr, 'step-pdc');
                        }
                    });
                }
                return formData;
            };

            // --- Cheque Row Helpers ---
            let chequeRowCount = 0;

            window.addChequeRow = function (item = null) {
                chequeRowCount++;
                const tbody = document.getElementById('cheque-rows-body');
                const emptyNote = document.getElementById('cheque-rows-empty');
                if (emptyNote) emptyNote.classList.add('d-none');

                const tr = document.createElement('tr');
                tr.setAttribute('data-cheque-row', chequeRowCount);

                // Generate bank options
                let bankOptions = '<option value="">Select Bank</option>';
                if (window.banksData && Array.isArray(window.banksData)) {
                    window.banksData.forEach(bank => {
                        const code = bank.code;
                        const name = bank.name;
                        const selected = (item && item.bank_name == code) ? 'selected' : '';
                        bankOptions += `<option value="${code}" ${selected}>${name} (${code})</option>`;
                    });
                }

                const instructionOptions = [
                    'A/C Payee only',
                    'A/C payee crossing canceled only',
                    'cash cheque',
                    'not negotiable',
                    'out dated cheques',
                    'open cheque',
                    'post dated cheque'
                ].map(opt => {
                    const selected = (item && item.instructions == opt) ? 'selected' : '';
                    return `<option value="${opt}" ${selected}>${opt}</option>`;
                }).join('');

                tr.innerHTML = `
                    <td class="text-center fw-bold text-muted small">${chequeRowCount}</td>
                    <td><input type="text" class="form-control form-control-sm" placeholder="Payee Name" name="items[${chequeRowCount - 1}][payee_name]" data-field="payee_name" value="${item ? (item.payee_name || '') : ''}"></td>
                    <td><input type="text" class="form-control form-control-sm" placeholder="NIC / BR No." name="items[${chequeRowCount - 1}][nic_br_no]" data-field="nic_br_no" value="${item ? (item.nic_br_no || '') : ''}"></td>
                    <td>
                        <select class="form-select form-select-sm" name="items[${chequeRowCount - 1}][instructions]" data-field="instructions">
                            ${instructionOptions}
                        </select>
                    </td>
                    <td><input type="number" step="0.01" class="form-control form-control-sm cheque-payment-amount" placeholder="0.00" name="items[${chequeRowCount - 1}][payment_amount]" data-field="payment_amount" oninput="recomputeChequeTotal()" value="${item ? (item.payment_amount || '') : ''}"></td>
                    <td>
                        <select class="form-select form-select-sm select2-bank" name="items[${chequeRowCount - 1}][bank_name]" data-field="bank_name" onchange="loadBranches(this)">
                            ${bankOptions}
                        </select>
                    </td>
                    <td>
                        <select class="form-select form-select-sm select2-branch" name="items[${chequeRowCount - 1}][branch_name]" data-field="branch_name">
                            <option value="">Select Branch</option>
                        </select>
                    </td>
                    <td><input type="text" class="form-control form-control-sm" placeholder="Account No." name="items[${chequeRowCount - 1}][account_number]" data-field="account_number" value="${item ? (item.account_number || '') : ''}"></td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger rounded-3" onclick="deleteChequeRow(this)">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                `;
                tbody.appendChild(tr);

                // If loading from draft, trigger branch load
                if (item && item.bank_name) {
                    const bankSelect = tr.querySelector('.select2-bank');
                    const branchSelect = tr.querySelector('.select2-branch');
                    if (bankSelect) {
                        window.loadBranchesForDraft(bankSelect, item.branch_name);
                    }
                }
            };

            // Helper for draft branch loading
            window.loadBranchesForDraft = function (bankSelect, selectedBranchCode) {
                const bankCode = bankSelect.value;
                const branchSelect = $(bankSelect).closest('tr').find('.select2-branch');

                if (!bankCode) return;

                $.ajax({
                    url: `/lk-live/banks/${bankCode}/branches`,
                    method: 'GET',
                    success: function (response) {
                        branchSelect.empty().append('<option value="">Select Branch</option>');
                        if (response.results) {
                            response.results.forEach(branch => {
                                const selected = (branch.id == selectedBranchCode) ? 'selected' : '';
                                branchSelect.append(`<option value="${branch.id}" ${selected}>${branch.text}</option>`);
                            });
                        }
                    }
                });
            };

            window.loadBranches = function (bankSelect) {
                const bankCode = bankSelect.value;
                const branchSelect = $(bankSelect).closest('tr').find('.select2-branch');

                branchSelect.empty().append('<option value="">Loading...</option>');

                if (!bankCode) {
                    branchSelect.empty().append('<option value="">Select Branch</option>');
                    return;
                }

                $.ajax({
                    url: `/lk-live/banks/${bankCode}/branches`,
                    method: 'GET',
                    success: function (response) {
                        branchSelect.empty().append('<option value="">Select Branch</option>');
                        if (response.results) {
                            response.results.forEach(branch => {
                                branchSelect.append(new Option(branch.text, branch.id));
                            });
                        }
                    },
                    error: function () {
                        branchSelect.empty().append('<option value="">Error loading</option>');
                    }
                });
            };

            window.deleteChequeRow = function (btn) {
                const row = btn.closest('tr');
                row.remove();
                recomputeChequeTotal();
                // Re-number remaining rows AND update names
                document.querySelectorAll('#cheque-rows-body tr').forEach((r, i) => {
                    r.querySelector('td:first-child').textContent = i + 1;
                    r.querySelectorAll('[name*="items["]').forEach(inp => {
                        const oldName = inp.getAttribute('name');
                        inp.setAttribute('name', oldName.replace(/items\[\d+\]/, `items[${i}]`));
                    });
                });
                if (document.querySelectorAll('#cheque-rows-body tr').length === 0) {
                    const emptyNote = document.getElementById('cheque-rows-empty');
                    if (emptyNote) emptyNote.classList.remove('d-none');
                }
            };

            window.recomputeChequeTotal = function () {
                let total = 0;
                document.querySelectorAll('.cheque-payment-amount').forEach(inp => {
                    const val = parseFloat(inp.value) || 0;
                    total += val;
                });

                const facilityAmount = parseFloat($('#cheque_facility_amount').val().replace(/,/g, '')) || 0;
                const balance = facilityAmount - total;

                const totalField = document.getElementById('cheque_total_amount');
                if (totalField) totalField.value = total.toFixed(2);

                const balanceField = document.getElementById('cheque_balance_amount');
                if (balanceField) {
                    balanceField.value = balance.toFixed(2);
                    // Style balance based on status
                    if (balance < 0) {
                        balanceField.classList.add('text-danger', 'is-invalid');
                    } else {
                        balanceField.classList.remove('text-danger', 'is-invalid');
                    }
                }
            };

            window.saveChequeData = function (formData) {
                const customerLeasingId = $('#customer_leasing_id').val();
                if (!customerLeasingId) return formData;

                // Collect cheque rows
                const items = [];
                document.querySelectorAll('#cheque-rows-body tr').forEach(row => {
                    const item = {};
                    row.querySelectorAll('[data-field]').forEach(inp => {
                        item[inp.getAttribute('data-field')] = inp.value || null;
                    });
                    items.push(item);
                });

                const payload = {
                    customer_leasing_id: customerLeasingId,
                    title: document.getElementById('cheque_title')?.value || null,
                    total_amount: document.getElementById('cheque_total_amount')?.value || null,
                    balance_amount: document.getElementById('cheque_balance_amount')?.value || null,
                    items: items,
                    _token: $('meta[name="csrf-token"]').attr('content'),
                };

                $.ajax({
                    url: "{{ route('finance-lease.save-cheque') }}",
                    method: "POST",
                    data: JSON.stringify(payload),
                    contentType: "application/json",
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (response) {
                        if (response.success) window.handleValidationSuccess(response, 'step-cheque');
                    },
                    error: function (xhr) {
                        console.error('Cheque save error:', xhr.responseJSON);
                        window.handleValidationErrors(xhr, 'step-cheque');
                    }
                });
                return formData;
            };

            window.saveCrDocsData = function (formData) {
                const customerLeasingId = $('#customer_leasing_id').val();
                if (!customerLeasingId) return formData;

                if (!formData.has('customer_leasing_id')) formData.append('customer_leasing_id', customerLeasingId);

                // Format metadata for Step 9 if not already present
                if (!formData.has('cr_document_metadata')) {
                    const metadata = {
                        duplicate_key: $('#docs_duplicate_key').val()
                    };
                    formData.append('cr_document_metadata', JSON.stringify(metadata));
                }

                // Ensure the file is included if it's there but not in formData (FormData(form) should have it but let's be safe)
                const fileInput = document.getElementById('cr_upload_input');
                if (fileInput && fileInput.files.length > 0 && !formData.has('cr_document_url')) {
                    formData.append('cr_document_url', fileInput.files[0]);
                }

                $.ajax({
                    url: "{{ route('finance-lease.save-crdocs') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (response) {
                        if (response.success) window.handleValidationSuccess(response, 'step-docs');
                    },
                    error: function (xhr) {
                        window.handleValidationErrors(xhr, 'step-docs');
                    }
                });
                return formData;
            };

            window.populateCrDocsAction = function () {
                // 1. Customer Name & NIC from Step 1 Profile Card
                const custName = $('#lease-cust-name').text().trim();
                const custNic = $('#lease-cust-nic').text().trim();

                // 2. Customer Code from Selection
                const customerSearch = $('#lease-customer-search option:selected').text();
                let custCode = 'N/A';
                const codeMatch = customerSearch.match(/\((C-[^\)]+)\)/);
                if (codeMatch) custCode = codeMatch[1];
                else if (customerSearch.includes('(')) {
                    const parts = customerSearch.split('(');
                    custCode = parts[parts.length - 1].replace(')', '').trim();
                }

                // 3. Facility Code (Lease No) from PDC step hidden/readonly field
                const facilityCode = $('#pdc_customer_leasing_loan_no').val() || 'N/A';

                // 4. Facility Amount from Net Disbursement Summary in Product Step
                const facilityAmount = $('#summary_net_disbursement').text().trim() || '0.00 LKR';

                // 5. Vehicle Details from Step 4
                const vMake = $('select[name="vehicle_make_id"] option:selected').text().trim();
                const vModel = $('select[name="vehicle_model_id"] option:selected').text().trim();
                const vEngine = $('input[name="engine_cc"]').val();
                const vChassis = $('input[name="chasis_no"]').val();
                const vYear = $('input[name="manufacturing_year"]').val();
                const vColour = $('input[name="color_id"]').val();
                const vRegNo = $('input[name="registered_no"]').val();
                const vRegYear = $('input[name="registered_year"]').val();

                // Populate fields in Step 9
                $('#docs_customer_code').val(custCode);
                $('#docs_facility_code').val(facilityCode);
                $('#docs_customer_name').val(custName);
                $('#docs_nic').val(custNic);
                $('#docs_facility_amount').val(facilityAmount);

                $('#docs_vehicle_make').val(vMake && vMake !== 'Search or choose make' ? vMake : 'N/A');
                $('#docs_vehicle_model').val(vModel && vModel !== 'Search or choose model' ? vModel : 'N/A');
                $('#docs_engine_cc').val(vEngine || 'N/A');
                $('#docs_chassis_no').val(vChassis || 'N/A');
                $('#docs_manu_year').val(vYear || 'N/A');
                $('#docs_vehicle_colour').val(vColour || 'N/A');
                $('#docs_reg_no').val(vRegNo || 'N/A');
                $('#docs_reg_year').val(vRegYear || 'N/A');
            };

            window.handleCrDocUpload = function (input) {
                const fileNameDisplay = document.getElementById('cr_filename_display');
                const attachedBadge = document.getElementById('cr_attached_badge');
                const previewBox = document.getElementById('cr_image_preview_box');
                const previewImg = document.getElementById('cr_image_preview');
                const previewContainer = document.getElementById('cr_upload_preview_container');

                if (input.files && input.files[0]) {
                    const file = input.files[0];
                    fileNameDisplay.textContent = file.name;
                    attachedBadge.classList.remove('d-none');
                    fileNameDisplay.classList.remove('text-muted');
                    fileNameDisplay.classList.add('text-dark', 'fw-bold');

                    // Visual feedback
                    previewContainer.style.backgroundColor = '#f0f7ff';
                    previewContainer.style.borderColor = '#cfe2ff';

                    // Image Preview
                    if (file.type.startsWith('image/')) {
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            previewImg.src = e.target.result;
                            previewBox.classList.remove('d-none');
                        }
                        reader.readAsDataURL(file);
                    } else {
                        previewBox.classList.add('d-none');
                    }
                } else {
                    clearCrDocUpload();
                }
            };

            window.clearCrDocUpload = function () {
                const input = document.getElementById('cr_upload_input');
                const fileNameDisplay = document.getElementById('cr_filename_display');
                const attachedBadge = document.getElementById('cr_attached_badge');
                const previewBox = document.getElementById('cr_image_preview_box');
                const previewContainer = document.getElementById('cr_upload_preview_container');

                input.value = '';
                fileNameDisplay.textContent = 'No file selected';
                attachedBadge.classList.add('d-none');
                fileNameDisplay.classList.add('text-muted');
                fileNameDisplay.classList.remove('text-dark', 'fw-bold');
                previewContainer.style.backgroundColor = '';
                previewContainer.style.borderColor = '';
                previewBox.classList.add('d-none');
            };

            window.saveCrDocs = function () {
                const customerLeasingId = $('#customer_leasing_id').val();
                if (!customerLeasingId) {
                    alert('Please save customer data first.');
                    return;
                }

                const formData = new FormData();
                formData.append('customer_leasing_id', customerLeasingId);

                // Metadata
                const metadata = {
                    duplicate_key: $('#docs_duplicate_key').val()
                };
                formData.append('cr_document_metadata', JSON.stringify(metadata));

                // File
                const fileInput = document.getElementById('cr_upload_input');
                if (fileInput.files.length > 0) {
                    formData.append('cr_document_url', fileInput.files[0]);
                }

                // Reference Details (optional)
                formData.append('reference_details', 'CR Update through Step 9');

                $.ajax({
                    url: "{{ route('finance-lease.save-crdocs') }}",
                    method: "POST",
                    data: formData,
                    processData: false,
                    contentType: false,
                    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                    success: function (response) {
                        if (response.success) {
                            showDraftIndicator();
                            alert('CR Update saved successfully!');
                        }
                    },
                    error: function (xhr) {
                        console.error('CR save error:', xhr.responseJSON);
                        alert('Error saving CR update.');
                    }
                });
            };

            function showDraftIndicator() {
                const indicators = ['#draft-indicator', '#draft-indicator-bottom'];
                indicators.forEach(id => {
                    const el = document.querySelector(id);
                    if (el) {
                        el.classList.remove('d-none');
                        const now = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                        el.innerHTML = `<i class="bi bi-cloud-check me-1"></i> Draft saved at ${now}`;
                    }
                });

                setTimeout(() => {
                    indicators.forEach(id => {
                        const el = document.querySelector(id);
                        if (el) el.classList.add('d-none');
                    });
                }, 3000);
            }

            // --- Robust Save Draft Function ---
            window.saveDraft = function () {
                const form = document.getElementById('loan-form');
                if (!form) return;

                const activeSection = document.querySelector('.step-content-section.active');
                if (!activeSection) return;

                const activeTabId = activeSection.id;
                let formData = new FormData(form);

                // Dispatch to specific handler based on current tab
                switch (activeTabId) {
                    case 'content-customer': formData = saveCustomerData(formData); break;
                    case 'content-guarantor': saveGuarantorData(form); break;
                    case 'content-introducers': formData = saveIntroducerData(formData); break;
                    case 'content-vehicle': formData = saveVehicleData(formData); break;
                    case 'content-insurance': formData = saveInsuranceData(formData); break;
                    case 'content-product': formData = saveProductData(formData); break;
                    case 'content-pdc': formData = savePdcSecurityData(formData); break;
                    case 'content-cheque': formData = saveChequeData(formData); break;
                    case 'content-docs': formData = saveCrDocsData(formData); break;
                }
                console.log('switch case called');

                // fetch('/customer-drafts', {
                //     method: 'POST',
                //     body: formData,
                //     headers: {
                //         'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                //         'Accept': 'application/json'
                //     }
                // })
                // .then(response => response.json())
                // .then(data => {
                //     console.log('Draft auto-saved for tab:', activeTabId, data);
                //     // Show indicators
                //     const indicators = ['#draft-indicator', '#draft-indicator-bottom'];
                //     indicators.forEach(id => {
                //         const el = document.querySelector(id);
                //         if (el) {
                //             el.classList.remove('d-none');
                //             const now = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
                //             el.innerHTML = `<i class="bi bi-cloud-check me-1"></i> Draft saved at ${now}`;
                //         }
                //     });

                //     setTimeout(() => {
                //         indicators.forEach(id => {
                //             const el = document.querySelector(id);
                //             if (el) el.classList.add('d-none');
                //         });
                //     }, 3000);
                // })
                // .catch(error => {
                //     console.error('Error saving draft:', error);
                // });
            };

            // --- Explicit Initialization ---
            // Force initialize flatpickr on the date field
            if (typeof flatpickr !== "undefined") {
                flatpickr("#first_collection_date", {
                    dateFormat: "Y-m-d",
                    allowInput: true,
                    minDate: "today",
                });

                flatpickr("#insuarance_start_date", {
                    dateFormat: "Y-m-d",
                    allowInput: true,
                });

                flatpickr("#insuarance_expiry_date", {
                    dateFormat: "Y-m-d",
                    allowInput: true,
                });

                // Year picker for manufacturing and registered year
                flatpickr(".year-picker", {
                    dateFormat: "Y",
                    allowInput: true,
                    altInput: true,
                    altFormat: "Y",
                    // Custom plugin-like behavior for year only if needed, 
                    // but standard Y format usually works for year-only inputs.
                });

                // PDC date pickers
                flatpickr("#pdc_cheque_date", {
                    dateFormat: "Y-m-d",
                    allowInput: true,
                    disableMobile: "true"
                });

                flatpickr("#pdc_book_date", {
                    dateFormat: "Y-m-d",
                    allowInput: true,
                });
            }

            // -------------------------------------------------------------------------
            // PRODUCT & PRODUCT ITEM LOGIC
            // -------------------------------------------------------------------------
            const $productIdSelect = $('select[name="product_id"]');
            const $productItemIdSelect = $('select[name="product_item_id"]');

            $productIdSelect.on('change', function () {
                const selectedProductId = $(this).val();

                // Clear product items and dependent fields
                $productItemIdSelect.empty().append('<option value=""></option>');
                resetItemDisplays();

                if (!selectedProductId) {
                    $productItemIdSelect.trigger('change');
                    return;
                }

                // Find selected product from window.productsData
                const product = window.productsData.find(p => p.id == selectedProductId);
                if (product && product.product_has_items) {
                    // Populate product item dropdown
                    product.product_has_items.forEach(item => {
                        $productItemIdSelect.append(new Option(item.product_item_name, item.id, false, false));
                    });
                }

                $productItemIdSelect.trigger('change');
            });

            $productItemIdSelect.on('change', function () {
                const selectedItemId = $(this).val();
                const selectedProductId = $productIdSelect.val();

                if (!selectedItemId || !selectedProductId) {
                    resetItemDisplays();
                    return;
                }

                const product = window.productsData.find(p => p.id == selectedProductId);
                const item = product?.product_has_items?.find(i => i.id == selectedItemId);

                if (item && product) {
                    updateLoanParameterConstraints(item, product);
                    renderLeasingCharges(product);
                } else {
                    resetItemDisplays();
                }
            });

            function resetItemDisplays() {
                const helpIds = [
                    '#help_facility_amount',
                    '#help_interest_rate',
                    '#help_period'
                ];
                helpIds.forEach(id => $(id).text('Min: - | Max: -'));

                // Clear inputs and constraints
                $('input[name="facility_amount"]').val('').removeAttr('min').removeAttr('max').prop('readonly', false).removeClass('bg-light');
                $('input[name="interest_rate"]').val('').removeAttr('min').removeAttr('max').prop('readonly', false).removeClass('bg-light');

                // Clear period dropdown
                $('select[name="period"]').empty().append('<option value=""></option>').trigger('change');
                $('#lbl_loan_period_unit').text('');
                $('#lbl_interest_rate_unit').text('/ Month');
            }

            // Render product charges into the charges table
            function renderLeasingCharges(product) {
                const facilityAmount = parseFloat($('input[name="facility_amount"]').val()) || 0;
                const tbody = document.getElementById('leasing-charges-tbody');
                const charges = product.additional_charges || [];

                if (charges.length === 0) {
                    tbody.innerHTML = '<tr id="leasing-charges-empty"><td colspan="3" class="text-center text-muted fst-italic py-3"><i class="bi bi-info-circle me-1"></i>No additional charges configured.</td></tr>';
                    ['lc_disbursement_total', 'lc_first_inst_total', 'lc_per_inst_total'].forEach(id => document.getElementById(id).textContent = '0.00');
                    ['lc_disbursement_total_display', 'lc_first_inst_total_display', 'lc_per_inst_total_display', 'total_estimated_surcharges'].forEach(id => {
                        const el = document.getElementById(id);
                        if (el) el.textContent = '0.00 LKR';
                    });
                    return;
                }

                tbody.innerHTML = '';
                let disbTotal = 0, firstInstTotal = 0, perInstTotal = 0;
                let totalSurcharges = 0;

                charges.forEach(function (charge) {
                    const isPercent = (charge.value_type || '').toLowerCase() === 'percentage';
                    const baseAmount = isPercent
                        ? facilityAmount * (parseFloat(charge.value) / 100)
                        : parseFloat(charge.value) || 0;
                    const amount = Math.round(baseAmount * 100) / 100;

                    const dtype = (charge.deduction_type || '').toLowerCase();
                    let deductionLabel = '';

                    if (dtype.includes('disbursement')) {
                        disbTotal += amount;
                        deductionLabel = 'Disbursement';
                    } else if (dtype.includes('first') && dtype.includes('installment')) {
                        firstInstTotal += amount;
                        deductionLabel = '1st Installment';
                    } else if (dtype.includes('installment')) {
                        perInstTotal += amount;
                        deductionLabel = 'Each Installment';
                    } else {
                        const rawType = charge.deduction_type || '-';
                        deductionLabel = rawType.replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase());
                    }

                    totalSurcharges += amount;

                    const amtDisplay = isPercent
                        ? amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' LKR (' + parseFloat(charge.value) + '%)'
                        : amount.toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' LKR';

                    tbody.innerHTML += '<tr class="border-bottom">' +
                        '<td class="ps-3 py-2">' + (charge.description || '—') + '</td>' +
                        '<td class="py-2 text-muted">' + deductionLabel + '</td>' +
                        '<td class="text-end pe-3 py-2">' + amtDisplay + '</td>' +
                        '</tr>';
                });

                // Update hidden totals
                document.getElementById('lc_disbursement_total').textContent = disbTotal.toFixed(2);
                document.getElementById('lc_first_inst_total').textContent = firstInstTotal.toFixed(2);
                document.getElementById('lc_per_inst_total').textContent = perInstTotal.toFixed(2);

                // Update visible labels
                document.getElementById('total_estimated_surcharges').textContent = totalSurcharges.toFixed(2) + ' LKR';
                const disbDisplay = document.getElementById('lc_disbursement_total_display');
                if (disbDisplay) disbDisplay.textContent = disbTotal.toFixed(2) + ' LKR';
                const firstDisplay = document.getElementById('lc_first_inst_total_display');
                if (firstDisplay) firstDisplay.textContent = firstInstTotal.toFixed(2) + ' LKR';
                const perDisplay = document.getElementById('lc_per_inst_total_display');
                if (perDisplay) perDisplay.textContent = perInstTotal.toFixed(2) + ' LKR';
            }

            function updateLoanParameterConstraints(item, product) {
                // Helper to set input state
                function setInputState($input, min, max) {
                    $input.val(min).attr('min', min).attr('max', max);
                    if (parseFloat(min) === parseFloat(max)) {
                        $input.prop('readonly', true).addClass('bg-light');
                    } else {
                        $input.prop('readonly', false).removeClass('bg-light');
                    }
                }

                // Facility Amount (Loan Amount)
                $('#help_facility_amount').text(
                    `Min: ${Number(item.minimum_loan_amount).toLocaleString()} | Max: ${Number(item.maximum_loan_amount).toLocaleString()}`
                );
                setInputState(
                    $('input[name="facility_amount"]'),
                    item.minimum_loan_amount,
                    item.maximum_loan_amount
                );

                // Interest Rate
                $('#help_interest_rate').text(
                    `Min: ${item.minimum_interest} | Max: ${item.maximum_interest}`
                );
                setInputState(
                    $('input[name="interest_rate"]'),
                    item.minimum_interest,
                    item.maximum_interest
                );

                const intCalcType = (product.interest_period_type || 'month')
                    .replace(/_/g, ' ')
                    .replace(/\b\w/g, c => c.toUpperCase());
                $('#lbl_interest_rate_unit').text(`/ ${intCalcType}`);

                // Loan Period (Finance Lease uses a select dropdown, so we populate options dynamically)
                $('#help_period').text(
                    `Min: ${item.minimum_loan_period} | Max: ${item.maximum_loan_period}`
                );
                $('#lbl_loan_period_unit').text(`(${product.loan_period_type || 'Months'})`);

                const $periodSelect = $('select[name="period"]');
                $periodSelect.empty().append('<option value=""></option>');

                let minPeriod = parseInt(item.minimum_loan_period) || 1;
                let maxPeriod = parseInt(item.maximum_loan_period) || 1;

                for (let i = minPeriod; i <= maxPeriod; i++) {
                    $periodSelect.append(new Option(i, i, false, false));
                }

                // Initialize selection
                $periodSelect.val(minPeriod).trigger('change');
                // Trigger auto-calculation when product item changes
                triggerLeasingCalculation();

                // ── DYNAMIC GUARANTOR GENERATION ──
                if (typeof generateGuarantorTabs === 'function' && product && item) {
                    generateGuarantorTabs(
                        parseInt(product.guarantee_count) || 0,
                        parseInt(item.required_guarantee_count) || 0
                    );
                }
            }


            // -------------------------------------------------------------------------
            // LEASING AUTO-CALCULATION
            // Watches: market_value, ltv, interest_rate, period
            // -------------------------------------------------------------------------
            let _calcTimer = null;

            function triggerLeasingCalculation() {
                clearTimeout(_calcTimer);
                _calcTimer = setTimeout(runLeasingCalculation, 400);
            }

            // -------------------------------------------------------------------------
            // DYNAMIC GUARANTOR LOGIC
            // -------------------------------------------------------------------------
            function generateGuarantorTabs(totalCount, requiredCount) {
                const $tabs = $("#guarantor-tabs");
                const $content = $("#guarantor-tabs-content");
                const $placeholder = $("#guarantors-placeholder");
                const $wrapper = $("#guarantors-content");

                if ($placeholder.length) $placeholder.addClass("d-none");
                if ($wrapper.length) $wrapper.removeClass("d-none");

                $tabs.empty();
                $content.empty();

                if (totalCount <= 0) {
                    $content.html('<div class="text-center text-muted py-5"><i class="bi bi-check-circle mb-2 fs-3 d-block text-success opacity-50"></i>No guarantors required for this product.</div>');
                    return;
                }

                for (let i = 1; i <= totalCount; i++) {
                    const isRequired = i <= requiredCount;
                    const isActive = i === 1;

                    // Tab Nav
                    $tabs.append(`
                                                                            <li class="nav-item" role="presentation">
                                                                                <button class="nav-link ${isActive ? 'active' : ''} position-relative rounded-3 guarantor-tab-pill fw-bold px-4 py-2"
                                                                                    id="g${i}-tab" data-bs-toggle="pill" data-bs-target="#g${i}-content" type="button"
                                                                                    role="tab" aria-controls="g${i}-content" aria-selected="${isActive}">
                                                                                    G${i}
                                                                                    ${isRequired ? '<span class="required-dot"></span>' : ''}
                                                                                </button>
                                                                            </li>
                                                                        `);

                    // Tab Content
                    $content.append(`
                                                                            <div class="tab-pane fade ${isActive ? 'show active' : ''}" id="g${i}-content" role="tabpanel" aria-labelledby="g${i}-tab">
                                                                                <div class="card border-0 shadow-premium rounded-4 overflow-hidden mb-4">
                                                                                    <input type="hidden" name="guarantors[${i}][index]" value="${i}">
                                                                                    <div class="card-body p-4">
                                                                                        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom border-light">
                                                                                            <div class="d-flex align-items-center">
                                                                                                <div class="rounded-3 bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                                                                    <i class="bi bi-person-video2 text-primary fs-5"></i>
                                                                                                </div>
                                                                                                <div>
                                                                                                    <h6 class="mb-0 fw-bold text-dark">Guarantor ${i} Details</h6>
                                                                                                    <small class="text-muted" style="font-size: 0.75rem;">Verification and identity summary</small>
                                                                                                </div>
                                                                                            </div>
                                                                                            ${isRequired ? '<span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3 py-2 fw-bold" style="font-size: 0.7rem;">Required</span>' : '<span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary px-3 py-2 fw-bold" style="font-size: 0.7rem;">Optional</span>'}
                                                                                        </div>

                                                                                        <div class="row g-4 mb-5">
                                                                                            <div class="col-md-6">
                                                                                                <label class="form-label text-dark fw-bold small text-uppercase mb-2" style="letter-spacing: 0.5px;">Guarantor Type <span class="text-danger">*</span></label>
                                                                                                <select class="form-select select2 guarantor-type-select" name="guarantors[${i}][type]" data-placeholder="Select Type" ${isRequired ? 'required' : ''}>
                                                                                                    <option value="separate" selected>Separate</option>
                                                                                                    <option value="combined">Combined</option>
                                                                                                </select>
                                                                                            </div>
                                                                                            <div class="col-md-6">
                                                                                                <label class="form-label text-dark fw-bold small text-uppercase mb-2" style="letter-spacing: 0.5px;">Select Guarantor <span class="text-danger">*</span></label>
                                                                                                <select class="form-select select2 select2-guarantor" name="guarantors[${i}][customer_id]" data-placeholder="Select Guarantor" data-index="${i}" ${isRequired ? 'required' : ''}>
                                                                                                    <option value="">Select Guarantor</option>
                                                                                                </select>
                                                                                            </div>
                                                                                        </div>

                                                                                        <div class="card border border-light rounded-4 bg-light bg-opacity-25 shadow-sm p-4 guarantor-preview-card d-none" id="guarantor_${i}_preview">
                                                                                            <h6 class="fw-bold text-dark mb-4" style="font-size: 0.9rem;">Guarantor ${i} Overview</h6>
                                                                                            <div class="row g-0">
                                                                                                <div class="col-md-5 pe-md-4 border-end border-light d-flex flex-column align-items-center justify-content-center py-2">
                                                                                                    <div class="badge badge-eligible rounded-pill px-3 py-2 mb-4">
                                                                                                        <i class="bi bi-check-circle-fill me-1"></i> Eligible for Loan
                                                                                                    </div>
                                                                                                    <div class="rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center mb-3" style="width: 110px; height: 110px; border: 4px solid #fff; overflow: hidden;">
                                                                                                        <img class="rounded-circle d-none g-photo-img w-100 h-100 object-fit-cover" src="">
                                                                                                        <i class="bi bi-person text-secondary opacity-25 g-photo-icon" style="font-size: 3.5rem;"></i>
                                                                                                    </div>
                                                                                                    <div class="text-center mb-4">
                                                                                                        <h6 class="fw-bold text-dark mb-1 g-name-title">No Profile Selected</h6>
                                                                                                        <p class="text-muted text-uppercase fw-bold m-0" style="font-size: 0.65rem; letter-spacing: 1px;">Awaiting Selection</p>
                                                                                                    </div>
                                                                                                    <button type="button" class="btn btn-outline-primary rounded-pill px-4 fw-bold btn-view-kyc-dynamic" style="font-size: 0.8rem; border-width: 2px;">
                                                                                                        View KYC Profile
                                                                                                    </button>
                                                                                                </div>
                                                                                                <div class="col-md-7 ps-md-4 py-2">
                                                                                                    <div class="d-flex flex-column gap-3">
                                                                                                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                                                                                                            <span class="info-label"><i class="bi bi-person me-2"></i> Full Name</span>
                                                                                                            <span class="info-value g-full-name">-</span>
                                                                                                        </div>
                                                                                                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                                                                                                            <span class="info-label"><i class="bi bi-credit-card-2-front me-2"></i> NIC / National ID</span>
                                                                                                            <span class="info-value g-nic">-</span>
                                                                                                        </div>
                                                                                                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                                                                                                            <span class="info-label"><i class="bi bi-telephone me-2"></i> Contact</span>
                                                                                                            <span class="info-value g-contact">-</span>
                                                                                                        </div>
                                                                                                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                                                                                                            <span class="info-label"><i class="bi bi-geo-alt me-2"></i> Address</span>
                                                                                                            <span class="info-value g-address">-</span>
                                                                                                        </div>
                                                                                                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                                                                                                            <span class="info-label"><i class="bi bi-briefcase me-2"></i> Ongoing Loans</span>
                                                                                                            <span class="info-value g-loans">0</span>
                                                                                                        </div>
                                                                                                        <div class="d-flex justify-content-between align-items-center pt-1">
                                                                                                            <span class="info-label"><i class="bi bi-wallet2 me-2"></i> Total Savings</span>
                                                                                                            <span class="info-value text-primary g-savings">0.00</span>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </div>
                                                                                            </div>
                                                                                        </div>
                                                                                    </div>
                                                                                </div>
                                                                            </div>
                                                                        `);
                }

                // Add G label hint
                $tabs.append('<li class="nav-item ms-2"><span class="fw-bold text-dark opacity-75" style="font-size: 0.9rem;">G - Guarantor</span></li>');

                // Initialize Select2 on new elements
                setTimeout(() => {
                    $content.find('.select2').select2({
                        placeholder: function () { return $(this).data('placeholder'); },
                        allowClear: true,
                        width: '100%'
                    });
                    updateGuarantorDropdowns();
                }, 100);
            }

            function updateGuarantorDropdowns() {
                const $customerSearch = $('#lease-customer-search');
                const selectedCustomerId = $customerSearch.val();
                const options = $customerSearch.find('option').clone();

                $('.select2-guarantor').each(function () {
                    const $select = $(this);
                    const currentVal = $select.val();

                    $select.empty().append('<option value="">Select Guarantor</option>');

                    options.each(function () {
                        const $opt = $(this);
                        if ($opt.val() && $opt.val() !== selectedCustomerId) {
                            $select.append($opt.clone());
                        }
                    });

                    if (currentVal) {
                        $select.val(currentVal).trigger('change.select2');
                    }
                });

                disableSelectedGuarantors();
            }

            function disableSelectedGuarantors() {
                const selectedIds = [];
                $('.select2-guarantor').each(function () {
                    const val = $(this).val();
                    if (val) selectedIds.push(val);
                });

                $('.select2-guarantor').each(function () {
                    const $select = $(this);
                    const currentVal = $select.val();

                    $select.find('option').each(function () {
                        const optVal = $(this).val();
                        if (optVal) {
                            const shouldDisable = selectedIds.includes(optVal) && optVal !== currentVal;
                            $(this).prop('disabled', shouldDisable);
                        }
                    });

                    // Refresh Select2 to reflect disabled state
                    if ($select.hasClass('select2-hidden-accessible')) {
                        $select.select2({
                            placeholder: $select.data('placeholder'),
                            allowClear: true,
                            width: '100%'
                        });
                    }
                });
            }

            $(document).on('change', '.select2-guarantor', function () {
                const $select = $(this);
                const customerId = $select.val();
                const index = $select.data('index');
                const $preview = $(`#guarantor_${index}_preview`);

                if (!customerId) {
                    $preview.addClass('d-none');
                    disableSelectedGuarantors();
                    return;
                }

                $.ajax({
                    url: "{{ url('/get-customer-data-by-customer-id') }}/" + customerId,
                    method: 'GET',
                    success: function (response) {
                        if (response.success) {
                            const customer = response.customer;
                            const totalSavings = (response.bank_details || []).reduce((acc, curr) => acc + (parseFloat(curr.balance) || 0), 0);

                            let photo = '';
                            let address = '';
                            if (customer) {
                                const ext = customer.external_data || {};
                                const extCust = (ext.customer && ext.customer[0]) || {};
                                photo = customer.photo || extCust.Customer_Photo || ext.Customer_Photo || ext.Photo || '';
                                address = [customer.per_address_line_1, customer.per_address_line_2, customer.per_address_line_3].filter(Boolean).join(', ') ||
                                    [extCust.Per_Address_Line_1, extCust.Per_Address_Line_2, extCust.Per_Address_Line_3].filter(Boolean).join(', ') || '';
                            }

                            // Update Preview
                            $preview.find('.g-name-title').text(customer.full_name || 'N/A');
                            $preview.find('.g-full-name').text(customer.full_name || '-');
                            $preview.find('.g-nic').text(customer.new_nic || customer.old_nic || '-');
                            $preview.find('.g-contact').text(customer.contact_no || '-');
                            $preview.find('.g-address').text(address || '-');
                            $preview.find('.g-loans').text(customer.active_loans_count || '0');
                            $preview.find('.g-savings').text(new Intl.NumberFormat('en-US', { minimumFractionDigits: 2 }).format(totalSavings));

                            const imgEl = $preview.find('.g-photo-img');
                            const iconEl = $preview.find('.g-photo-icon');
                            if (photo) {
                                imgEl.attr('src', photo).removeClass('d-none');
                                iconEl.addClass('d-none');
                            } else {
                                imgEl.addClass('d-none').attr('src', '');
                                iconEl.removeClass('d-none');
                            }

                            if (customer.acc_center_cus_id) {
                                $preview.find('.btn-view-kyc-dynamic').removeClass('disabled').attr('onclick', `window.openKycPage("${customer.acc_center_cus_id}")`);
                            } else {
                                $preview.find('.btn-view-kyc-dynamic').addClass('disabled').removeAttr('onclick');
                            }

                            $preview.removeClass('d-none');
                        }
                    },
                    complete: function () {
                        disableSelectedGuarantors();
                    }
                });
            });


            function runLeasingCalculation() {
                const marketValue = parseFloat($('input[name="market_value"]').val()) || 0;
                const ltv = parseFloat($('input[name="ltv"]').val()) || 0;
                const interestRate = parseFloat($('input[name="interest_rate"]').val()) || 0;
                const period = parseFloat($('select[name="period"]').val()) || 0;
                const productId = $('select[name="product_id"]').val();
                const itemId = $('select[name="product_item_id"]').val();

                if (!marketValue || !ltv || !interestRate || !period) {
                    // Not enough inputs — clear outputs
                    $('#summary_capital, #summary_interest, #summary_subtotal, #summary_installment').text('-');
                    $('#calc_final_facility_amount, #calc_total_interest_amount, #calc_installment').val('');
                    return;
                }

                $.ajax({
                    url: "{{ route('finance-lease.calculate-summary') }}",
                    method: 'GET',
                    data: {
                        market_value: marketValue,
                        ltv: ltv,
                        interest_rate: interestRate,
                        period: period,
                        product_id: productId,
                        product_item_id: itemId,
                        disbursement_charges: parseFloat($('#lc_disbursement_total').text()) || 0,
                        first_inst_charges: parseFloat($('#lc_first_inst_total').text()) || 0,
                        per_inst_charges: parseFloat($('#lc_per_inst_total').text()) || 0,
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
                    success: function (res) {
                        const fmt = v => v + ' LKR';

                        // Update Loan Summary card
                        $('#summary_capital').text(fmt(res.facility_amount));
                        $('#summary_interest').text(fmt(res.interest));
                        $('#summary_subtotal').text(fmt(res.total_payable));
                        $('#summary_installment').text(fmt(res.installment));

                        // Charges & Net Disbursement
                        if (res.disbursement_charges) {
                            $('#summary_disb_charges').text(fmt(res.disbursement_charges));
                            $('#summary_net_disbursement').text(fmt(res.net_disbursement));
                        }

                        // Update Calculation Assistant row
                        $('input[name="facility_amount"]').val(res.facility_amount.replace(/,/g, ''));
                        $('#calc_final_facility_amount').val(res.facility_amount.replace(/,/g, ''));
                        $('#res_disbursement_charges').val(res.disbursement_charges ? res.disbursement_charges.replace(/,/g, '') : '0.00');
                        $('#res_net_disbursement').val(res.net_disbursement ? res.net_disbursement.replace(/,/g, '') : '0.00');
                        $('#calc_total_interest_amount').val(res.interest.replace(/,/g, ''));
                        $('#calc_installment').val(res.installment.replace(/,/g, ''));

                        if (!res.success) {
                            // Partial — reset interest/installment but keep facility amount
                            $('#summary_interest, #summary_subtotal, #summary_installment').text('-');
                            $('#calc_total_interest_amount, #calc_installment, #res_disbursement_charges, #res_net_disbursement').val('');
                        }
                    },
                    error: function () {
                        console.warn('Leasing calculation failed.');
                    }
                });
            }

            // Attach watchers to the 4 trigger fields
            $('input[name="market_value"], input[name="ltv"], input[name="interest_rate"]').on('input change', triggerLeasingCalculation);

            // Re-render charges if facility amount changes (recalculates %-based charges)
            $('input[name="facility_amount"]').on('change', function () {
                const productId = $('select[name="product_id"]').val();
                if (productId) {
                    const product = window.productsData.find(p => p.id == productId);
                    if (product) renderLeasingCharges(product);
                }
            });
            $(document).on('change', 'select[name="period"]', triggerLeasingCalculation);

            // -------------------------------------------------------------------------
            // SCHEDULE GENERATION
            // -------------------------------------------------------------------------
            window.generateLeasingSchedule = function () {
                const facilityAmount = parseFloat($('input[name="facility_amount"]').val()) || 0;
                const interestRate = parseFloat($('input[name="interest_rate"]').val()) || 0;
                const period = parseFloat($('select[name="period"]').val()) || 0;
                const startDate = $('input[name="tcc_collection_date"]').val();
                const productId = $('select[name="product_id"]').val();
                const itemId = $('select[name="product_item_id"]').val();

                if (!facilityAmount || !interestRate || !period) {
                    alert('Please complete the Facility Amount, Interest Rate and Period fields before generating the schedule.');
                    return;
                }

                const btn = document.getElementById('btn-generate-schedule');
                const orig = btn.innerHTML;
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Generating...';

                $.ajax({
                    url: "{{ route('finance-lease.generate-schedule') }}",
                    method: 'GET',
                    data: {
                        facility_amount: facilityAmount,
                        interest_rate: interestRate,
                        period: period,
                        first_collection_date: startDate || null,
                        product_id: productId,
                        product_item_id: itemId,
                        _token: $('meta[name="csrf-token"]').attr('content'),
                    },
                    success: function (res) {
                        btn.disabled = false;
                        btn.innerHTML = orig;

                        const tbody = document.getElementById('schedule-tbody');
                        tbody.innerHTML = '';

                        if (!res.success || !res.schedule || res.schedule.length === 0) {
                            tbody.innerHTML = '<tr><td colspan="5" class="text-center text-muted py-4 fst-italic small"><i class="bi bi-exclamation-circle me-1"></i>' + (res.message || 'No schedule returned.') + '</td></tr>';
                            return;
                        }

                        res.schedule.forEach(function (row) {
                            const tr = document.createElement('tr');
                            tr.innerHTML =
                                '<td class="text-muted ps-3 py-2">' + row.no + '</td>' +
                                '<td class="fw-medium text-dark py-2">' + row.collection_date + '</td>' +
                                '<td class="text-end text-dark py-2">' + row.capital + '</td>' +
                                '<td class="text-end text-dark py-2">' + row.interest + '</td>' +
                                '<td class="text-end text-danger py-2">' + (row.charges || '0.00') + '</td>' +
                                '<td class="text-end fw-bold text-dark py-2 pe-3">' + row.total_due + '</td>';
                            tbody.appendChild(tr);
                        });
                    },
                    error: function (xhr) {
                        btn.disabled = false;
                        btn.innerHTML = orig;
                        const msg = xhr.responseJSON?.message || 'Failed to generate schedule.';
                        alert(msg);
                    }
                });
            };

            /* Vehicle Management Initializations */
            const vehicleMakeSelect = $('select[name="vehicle_make_id"]');
            const vehicleModelSelect = $('select[name="vehicle_model_id"]');
            const vehicleTypeSelect = $('select[name="vehicle_type_id"]');
            const supplierSelect = $('select[name="supplier_id"]');
            const insuranceSelect = $('select[name="insuarancee_company_id"]');
            const valuationSelect = $('select[name="valutaion_company_id"]');

            // Initialize Vehicle Select2s
            $('.select2').each(function () {
                $(this).select2({
                    placeholder: $(this).data('placeholder'),
                    allowClear: true,
                    width: '100%'
                });
            });

            // Vehicle Model Filtering Logic
            vehicleMakeSelect.on('change', function () {
                const selectedMakeId = $(this).val();

                // Clear and disable model select if no make is selected
                if (!selectedMakeId) {
                    vehicleModelSelect.val(null).trigger('change').prop('disabled', true);
                    return;
                }

                vehicleModelSelect.prop('disabled', false);

                // Filter options
                vehicleModelSelect.find('option').each(function () {
                    const option = $(this);
                    const makeId = option.data('make');

                    if (!makeId || makeId == selectedMakeId) {
                        option.show().prop('disabled', false);
                    } else {
                        option.hide().prop('disabled', true);
                    }
                });

                // Reset selection if current selection is hidden
                const selectedOption = vehicleModelSelect.find('option:selected');
                if (selectedOption.length && selectedOption.css('display') === 'none') {
                    vehicleModelSelect.val(null).trigger('change');
                }

                // Refresh Select2 to reflect hidden options
                vehicleModelSelect.select2({
                    placeholder: vehicleModelSelect.data('placeholder'),
                    allowClear: true,
                    width: '100%'
                });
            });

            // Initial state for model select
            if (!vehicleMakeSelect.val()) {
                vehicleModelSelect.prop('disabled', true);
            }

            /* Unified Customer Search Select2 (AJAX) */
            /* Unified Customer Search Select2 (AJAX) */
            const leaseCustomerSearch = $('#lease-customer-search');
            if (leaseCustomerSearch.length) {
                leaseCustomerSearch.select2({
                    placeholder: 'Search by Name, NIC, or Code',
                    allowClear: true,
                    width: '100%'
                });

                leaseCustomerSearch.on('select2:select', function (e) {
                    const customerId = e.params.data.id;
                    if (customerId) {
                        fetchLeaseCustomerDetails(customerId);
                        if (typeof updateGuarantorDropdowns === 'function') {
                            updateGuarantorDropdowns();
                        }
                    }
                });
            }

            /**
             * Fetches full customer details from the server and updates the UI
             */
            window.fetchLeaseCustomerDetails = function (customerId) {
                $.ajax({
                    url: "{{ url('/get-customer-data-by-customer-id') }}/" + customerId,

                    method: 'GET',
                    success: function (response) {
                        if (response.success) {
                            const customer = response.customer;
                            const bankAccounts = response.bank_details.map(b => ({
                                id: b.id,
                                bank_name: b.bank_name || 'N/A',
                                account_no: b.account_no || b.account_number,
                                balance: parseFloat(b.balance || 0)
                            }));

                            const totalSavings = bankAccounts.reduce((acc, curr) => acc + curr.balance, 0);

                            // Extract photo and address (using logic similar to common patterns)
                            let photo = '';
                            let address = '';
                            if (customer) {
                                const ext = customer.external_data || {};
                                const extCust = (ext.customer && ext.customer[0]) || {};
                                photo = customer.photo || extCust.Customer_Photo || ext.Customer_Photo || ext.Photo || ext.photo || '';
                                address = [customer.per_address_line_1, customer.per_address_line_2, customer.per_address_line_3].filter(Boolean).join(', ') ||
                                    [extCust.Per_Address_Line_1, extCust.Per_Address_Line_2, extCust.Per_Address_Line_3].filter(Boolean).join(', ') || '';
                            }

                            updateLeaseCustomerCard(
                                customer,
                                customer.active_loans_count || 0,
                                totalSavings,
                                photo,
                                address
                            );
                            populateLeaseBankAccounts(bankAccounts);

                            // Handle KYC Profile Button
                            const kycBtn = $('#lease-btn-view-kyc');
                            if (customer.acc_center_cus_id) {
                                kycBtn.removeClass('disabled').attr('onclick', `window.openKycPage("${customer.acc_center_cus_id}")`);
                            } else {
                                kycBtn.addClass('disabled').removeAttr('onclick');
                            }
                        }
                    },
                    error: function (xhr) {
                        console.error('Failed to fetch customer details:', xhr);
                        Swal.fire('Error', 'Failed to fetch customer details. Please try again.', 'error');
                    }
                });
            };



            /**
             * Updates the UI elements of the customer profile card
             */
            window.updateLeaseCustomerCard = function (customer, loanCount, savingsTotal, photo, address) {
                $('#lease-cust-name-title').text(customer.full_name || 'No Profile Selected');
                $('.step-card.active .step-title').text('Customer: ' + (customer.full_name || 'Customer')); // Optional: update stepper card title

                $('#lease-cust-name').text(customer.full_name || '-');
                $('#lease-cust-nic').text(customer.new_nic || customer.old_nic || '-');
                $('#lease-cust-contact').text(customer.contact_no || '-');
                $('#lease-cust-address').text(address || '-');
                $('#lease-cust-loans').text(loanCount || '0');
                $('#lease-cust-savings').text(
                    new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(savingsTotal)
                );

                // Update Photo
                const imgEl = $('#lease-cust-photo-img');
                const iconEl = $('#lease-cust-photo-icon');
                if (photo) {
                    imgEl.attr('src', photo).removeClass('d-none');
                    iconEl.addClass('d-none');
                } else {
                    imgEl.addClass('d-none').attr('src', '');
                    iconEl.removeClass('d-none');
                }
            };

            /**
             * Populates the Associated Bank Account dropdown
             */
            window.populateLeaseBankAccounts = function (accounts) {
                const bankSelect = $('#associated_bank_account');
                bankSelect.empty().append('<option value="">Select Verification Account</option>');
                if (accounts && accounts.length > 0) {
                    accounts.forEach(acc => {
                        const label = (acc.bank_name && acc.bank_name !== 'N/A') ? `${acc.bank_name} - ${acc.account_no}` : acc.account_no;
                        bankSelect.append(new Option(label, acc.id, false, false));
                    });
                }
                bankSelect.trigger('change');
            };

            /**
             * Updates the UI elements of a specific guarantor profile card
             */
            window.updateGuarantorCard = function (guarantorIndex, customer, loanCount, savingsTotal, photo, address) {
                $(`#guarantor_${guarantorIndex}_name_title`).text(customer.full_name || 'No Profile Selected');

                $(`#guarantor_${guarantorIndex}_name`).text(customer.full_name || '-');
                $(`#guarantor_${guarantorIndex}_nic`).text(customer.new_nic || customer.old_nic || '-');
                $(`#guarantor_${guarantorIndex}_contact`).text(customer.contact_no || '-');
                $(`#guarantor_${guarantorIndex}_address`).text(address || '-');
                $(`#guarantor_${guarantorIndex}_loans`).text(loanCount || '0');
                $(`#guarantor_${guarantorIndex}_savings`).text(
                    new Intl.NumberFormat('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 }).format(savingsTotal)
                );

                // Update Photo
                const imgEl = $(`#guarantor_${guarantorIndex}_photo_img`);
                const iconEl = $(`#guarantor_${guarantorIndex}_photo_icon`);
                if (photo) {
                    imgEl.attr('src', photo).removeClass('d-none');
                    iconEl.addClass('d-none');
                } else {
                    imgEl.addClass('d-none').attr('src', '');
                    iconEl.removeClass('d-none');
                }

                // Handle KYC Profile Button
                const kycBtn = $(`#guarantor_${guarantorIndex}_btn_view_kyc`);
                if (customer.acc_center_cus_id) {
                    kycBtn.removeClass('disabled').attr('onclick', `window.openKycPage("${customer.acc_center_cus_id}")`);
                } else {
                    kycBtn.addClass('disabled').removeAttr('onclick');
                }
            };

            // --- Obsolete Static Guarantor Selection Listeners Removed ---


            /* Introducer Search Select2 */
            const leaseIntroducerSearch = $('#lease-introducer-search');
            if (leaseIntroducerSearch.length) {
                leaseIntroducerSearch.select2({
                    placeholder: 'Search by Name, NIC, or Reg No',
                    allowClear: true,
                    width: '100%'
                });

                leaseIntroducerSearch.on('select2:select', function (e) {
                    const introducerId = e.params.data.id;
                    if (introducerId) {
                        const introducer = window.introducersData.find(i => i.id == introducerId);
                        if (introducer) {
                            updateLeaseIntroducerCard(introducer);
                        }
                    }
                });

                leaseIntroducerSearch.on('select2:clear', function () {
                    updateLeaseIntroducerCard(null);
                });
            }

            /**
             * Updates the UI elements of the introducer profile card
             */
            window.updateLeaseIntroducerCard = function (introducer) {
                if (!introducer) {
                    $('#introducer_name_title').text('No Introducer Selected');
                    $('#introducer_type_badge').text('Awaiting Selection').addClass('bg-secondary').removeClass('bg-primary bg-info');
                    $('#introducer_name').text('-');
                    $('#introducer_reg_no').text('-');
                    $('#introducer_contact').text('-');
                    $('#introducer_address').text('-');
                    $('#introducer_commission').text('0.00%');
                    $('#introducer_status').text('N/A').removeClass('bg-success bg-danger').addClass('bg-light text-muted');
                    return;
                }

                $('#introducer_name_title').text(introducer.name || 'N/A');

                const typeBadge = $('#introducer_type_badge');
                typeBadge.text(introducer.introducer_type || 'AGENT');
                if (introducer.introducer_type === 'Agency') {
                    typeBadge.removeClass('bg-secondary bg-info').addClass('bg-primary');
                } else {
                    typeBadge.removeClass('bg-secondary bg-primary').addClass('bg-info');
                }

                $('#introducer_name').text(introducer.name || '-');
                $('#introducer_reg_no').text(introducer.registration_no || '-');
                $('#introducer_contact').text(introducer.primary_contact || '-');
                $('#introducer_address').text(introducer.address || '-');
                $('#introducer_commission').text((introducer.commission_rate || '0.00') + '%');

                const statusBadge = $('#introducer_status');
                if (introducer.status == 1) {
                    statusBadge.text('Active').removeClass('bg-light text-muted bg-danger').addClass('bg-success text-white');
                } else {
                    statusBadge.text('Inactive').removeClass('bg-light text-muted bg-success').addClass('bg-danger text-white');
                }
            };


            // --- Sticky Navigation Footer Scroll Logic ---
            (function () {
                const navFooter = document.getElementById('sticky-navigation-footer');
                const sentinel = document.getElementById('nav-footer-sentinel');
                const siteFooter = document.querySelector('footer.footer');

                if (!navFooter) return;

                function onScroll() {
                    // The reference point is the site footer if it exists, otherwise the sentinel.
                    const anchor = siteFooter || sentinel;
                    if (!anchor) return;

                    const anchorTop = anchor.getBoundingClientRect().top;
                    const windowHeight = window.innerHeight;

                    if (anchorTop <= windowHeight) {
                        // Site footer is visible — detach from fixed, sit above it
                        navFooter.style.position = 'static';
                        navFooter.style.bottom = 'auto';
                        navFooter.style.left = 'auto';
                        navFooter.style.right = 'auto';
                        navFooter.style.zIndex = '';
                    } else {
                        // Still scrolling — keep fixed at bottom of viewport
                        navFooter.style.position = 'fixed';
                        navFooter.style.bottom = '0';
                        navFooter.style.left = '0';
                        navFooter.style.right = '0';
                        navFooter.style.zIndex = '1019';
                    }
                }

                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll(); // run once on load
            })();


            // Auto-save draft every 30 seconds
            const draftInterval = setInterval(saveDraft, 30000);

            // Clear interval on form submission
            const loanForm = document.getElementById('loan-form');
            if (loanForm) {
                $(loanForm).on('submit', function (e) {
                    e.preventDefault();
                    clearInterval(draftInterval);

                    const $form = $(this);
                    const submitBtn = $form.find('button[type="submit"]');
                    const originalBtnHtml = submitBtn.html();

                    // Basic feedback
                    submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Submitting...');

                    // Prepare consolidated data
                    // We gather most data from the form, but specifically ensure calculated values are clean
                    const formData = new FormData(this);

                    // If certain fields aren't in formData naturally (e.g. some selects/read-only inputs), we append them
                    if (!formData.has('customer_leasing_id')) {
                        formData.append('customer_leasing_id', $('#customer_leasing_id').val());
                    }

                    // Mapping UI names to Request validation names if they differ
                    if (!formData.has('loan_amount')) {
                        formData.append('loan_amount', $('input[name="facility_amount"]').val() || 0);
                    }
                    if (!formData.has('collection_period')) {
                        formData.append('collection_period', $('select[name="period"]').val() || 0);
                    }
                    if (!formData.has('first_collection_date')) {
                        formData.append('first_collection_date', $('input[name="tcc_collection_date"]').val());
                    }

                    $.ajax({
                        url: $form.attr('action'),
                        method: 'POST',
                        data: formData,
                        processData: false,
                        contentType: false,
                        headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
                        success: function (response) {
                            if (response.success) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Submitted Successfully',
                                    text: response.message || 'Lease application has been submitted.',
                                    confirmButtonText: 'Great!'
                                }).then(() => {
                                    window.location.href = "{{ route('finance-leases.drafts') }}";
                                });
                            } else {
                                Swal.fire('Error', response.message || 'Submission failed.', 'error');
                                submitBtn.prop('disabled', false).html(originalBtnHtml);
                            }
                        },
                        error: function (xhr) {
                            submitBtn.prop('disabled', false).html(originalBtnHtml);
                            if (xhr.status === 422) {
                                window.handleValidationErrors(xhr);
                                Swal.fire('Validation Error', 'Please check the form for errors.', 'warning');
                                // Target the top validation summary
                                $('html, body').animate({ scrollTop: 0 }, 'slow');
                            } else {
                                Swal.fire('Error', 'An unexpected error occurred. Please try again.', 'error');
                            }
                        }
                    });
                });
            }

            // ── Bidirectional sync: Vehicle ↔ Product value fields ──────────────
            (function () {
                let _syncing = false;
                document.querySelectorAll('.sync-value-field').forEach(function (input) {
                    input.addEventListener('input', function () {
                        if (_syncing) return;
                        const targetId = this.dataset.syncTarget;
                        if (!targetId) return;
                        const target = document.getElementById(targetId);
                        if (target) {
                            _syncing = true;
                            target.value = this.value;
                            _syncing = false;
                        }
                    });
                });
            })();

            // Initialize sticky footer state on page load
            (function () {
                const activeSection = document.querySelector('.step-content-section.active');
                if (activeSection && typeof window.updateNavigationFooter === 'function') {
                    window.updateNavigationFooter(activeSection.id);
                }
            })();

            // ── Initialize Edit Mode if leasing data is present ─────────────────
            @if(isset($leasing))
                const leasingData = @json($leasing);
                console.log('Initializing Edit Mode with data:', leasingData);
                
                // We need to wait a small bit for some Select2s and other dynamic elements to be ready
                setTimeout(() => {
                    populateDraftData(leasingData);
                }, 500);
            @endif

            function populateDraftData(data) {
                if (!data) return;

                // 1. Customer Tab
                if (data.customer_id) {
                    $('#lease-customer-search').val(data.customer_id).trigger('change');
                    // Manually fetch details to update the card
                    if (typeof fetchLeaseCustomerDetails === 'function') {
                        fetchLeaseCustomerDetails(data.customer_id);
                    }
                }

                // 2. Introducers Tab
                if (data.introducer_id) {
                    $('select[name="introducer_id"]').val(data.introducer_id).trigger('change');
                }

                // 3. Vehicle Asset Tab
                if (data.vehicle) {
                    const v = data.vehicle;
                    $('select[name="vehicle_type_id"]').val(v.vehicle_type_id).trigger('change');
                    $('select[name="vehicle_make_id"]').val(v.vehicle_make_id).trigger('change');
                    
                    // Model depends on Make, so we might need a small delay or manual trigger
                    setTimeout(() => {
                        $('select[name="vehicle_model_id"]').val(v.vehicle_model_id).trigger('change');
                    }, 300);

                    $('select[name="vehicle_status"]').val(v.vehicle_status);
                    $('input[name="engine_cc"]').val(v.engine_capacity);
                    $('input[name="chasis_no"]').val(v.chasis_no);
                    $('input[name="manufacturing_year"]').val(v.yom); // Migration uses yom
                    $('input[name="color_id"]').val(v.color);
                    $('select[name="usage"]').val(v.usage);
                    $('select[name="country_of_origin"]').val(v.country_of_origin).trigger('change');
                    $('input[name="type_of_body"]').val(v.type_of_body);
                    $('select[name="equipment"]').val(v.equipment);
                    $('input[name="registered_year"]').val(v.registered_year);
                    $('input[name="registered_no"]').val(v.vehicle_no);
                    $('select[name="registration_status"]').val(v.status); // Migration uses status
                    $('input[name="registered_date"]').val(v.registered_date);
                    $('input[name="distance"]').val(v.distance);
                    $('input[name="market_value"]').val(v.market_value);
                    $('input[name="forced_sale_value"]').val(v.forced_sale_value);
                    $('input[name="valuation_date"]').val(v.valuation_date);
                    $('select[name="valutaion_company_id"]').val(v.valutaion_company_id).trigger('change');
                    $('input[name="ltv"]').val(v.ltv);
                    $('select[name="supplier_id"]').val(v.supplier_id).trigger('change');
                    
                    // Sync values between vehicle and product tabs if needed
                    $('#product_market_value').val(v.market_value);
                    $('#product_forced_sale_value').val(v.forced_sale_value);
                }

                // 4. Insurance Tab
                if (data.vehicle) {
                    const v = data.vehicle;
                    $('select[name="insuarancee_company_id"]').val(v.insuarancee_company_id).trigger('change');
                    $('input[name="insurance_amount"]').val(v.insurance_amount);
                    $('input[name="insurance_premium"]').val(v.insurance_premium);
                    $('input[name="insuarance_start_date"]').val(v.insuarance_start_date);
                    $('input[name="insuarance_expiry_date"]').val(v.insuarance_expiry_date);
                }

                // 5. Lease Details Tab
                if (data.loan) {
                    const l = data.loan;
                    $('select[name="product_id"]').val(l.product_id).trigger('change');
                    
                    // Item depends on Product
                    setTimeout(() => {
                        $('select[name="product_item_id"]').val(l.product_item_id).trigger('change');
                        
                        // After item is set, parameters are constrained, then set the actual values
                        setTimeout(() => {
                            $('input[name="interest_rate"]').val(l.interest_rate).trigger('change');
                            $('select[name="period"]').val(l.loan_period).trigger('change');
                            $('input[name="facility_amount"]').val(l.loan_amount).trigger('change');
                            $('input[name="tcc_collection_date"]').val(l.first_collection_date);
                            
                            // Missing Product Details
                            $('select[name="marketing_executive_id"]').val(l.lending_officer_id).trigger('change');
                            $('input[name="inspection_date"]').val(l.inspection_date);
                            
                            // Bank Details
                            $('select[name="bank_id"]').val(l.bank_id).trigger('change');
                            $('select[name="branch_id"]').val(l.branch_id).trigger('change');
                            $('input[name="account_number"]').val(l.account_number);
                        }, 800);
                    }, 500);
                }

                // 6. Guarantors Tab
                if (data.guarantors && data.guarantors.length > 0) {
                    // Guarantor tabs are generated dynamically based on product
                    // We need to wait for them to be generated
                    setTimeout(() => {
                        data.guarantors.forEach((g, idx) => {
                            const gIndex = g.guarantor_index || (idx + 1);
                            const $gSelect = $(`select[name="guarantors[${gIndex}][customer_id]"]`);
                            if ($gSelect.length) {
                                $gSelect.val(g.customer_id).trigger('change');
                                $(`select[name="guarantors[${gIndex}][type]"]`).val(g.type).trigger('change');
                            }
                        });
                    }, 1500); // Wait longer for guarantor tabs to be ready
                }

                // 7. PDC Security Tab
                if (data.pdc_security) {
                    const p = data.pdc_security;
                    $('#pdc_identification').val(p.pdc_security_type).trigger('change');
                    $('textarea[name="pdc_reference_details"]').val(p.referance_details);
                    
                    // If it's a cheque, we might have multiple cheques, but current UI seems to handle one at a time for creation?
                    // Actually, the store method handles a collection? No, SaveLeasePdcRequest seems for one.
                    // But in checkDetails relation we have multiple.
                    // For now, populate the main fields if they exist
                    if (p.cheque_details && p.cheque_details.length > 0) {
                        const c = p.cheque_details[0];
                        $('select[name="pdc_bank_id"]').val(c.bank_id).trigger('change');
                        $('input[name="pdc_cheque_no"]').val(c.cheque_no);
                        $('select[name="pdc_ownership"]').val(c.ownership).trigger('change');
                        
                        if (c.cheque_status === 'dated') {
                            $('#cheque_status_dated').prop('checked', true).trigger('change');
                            $('input[name="pdc_cheque_date"]').val(c.cheque_date);
                        } else {
                            $('#cheque_status_blank').prop('checked', true).trigger('change');
                        }
                    }
                }

                // 8. Cheque Define Tab
                if (data.cheque_define) {
                    const cd = data.cheque_define;
                    $('#cheque_title').val(cd.title);
                    $('#cheque_total_amount').val(cd.total_amount);
                    
                    // Clear existing rows (if any) and add draft rows
                    const $tbody = $('#cheque-rows-body');
                    $tbody.empty();
                    $('#cheque-rows-empty').addClass('d-none');
                    
                    if (cd.items && cd.items.length > 0) {
                        cd.items.forEach((item, idx) => {
                            addChequeRow(item);
                        });
                    }
                }

                // 9. CR & Docs Tab
                if (data.cr_docs) {
                    // Populate metadata or other fields if needed
                }
            }

        });
    </script>
@endsection