@extends('layout.admin')

@section('head')
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<link href="/css/pages/customer.css" rel="stylesheet" />
<link href="/css/pages/customer-loan-create.css" rel="stylesheet" />
<style>
    /* Highlight Active Section */
    .active-section.card-modern,
    .active-section .card-modern {
        /* box-shadow: 0 0 0 4px rgba(13, 110, 253, 0.25) !important; */
    }

    /* Remove Card Borders */
    .card,
    .card-modern {
        border: none !important;
    }

    /* Fixed Modern Header */
    #page-header {
        position: sticky;
        top: 0;
        z-index: 1020;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        margin-top: 0 !important;
        padding-top: 1rem;
        padding-bottom: 1rem;
        margin-left: -1rem;
        margin-right: -1rem;
        padding-left: 1rem;
        padding-right: 1rem;
    }

    @media (min-width: 768px) {
        #page-header {
            margin-left: -1.5rem;
            margin-right: -1.5rem;
            padding-left: 1.5rem;
            padding-right: 1.5rem;
        }
    }

    /* Sticky Sidebar & Header Fixes */
    .sticky-top-wrapper {
        position: sticky;
        top: 0;
        z-index: 1020;
        background: #fff;
        margin-left: -1rem;
        margin-right: -1rem;
        padding: 0.5rem 1rem;
        border-bottom: 1px solid #eee;
    }

    @media (min-width: 768px) {
        .sticky-top-wrapper {
            margin-left: -1.5rem;
            margin-right: -1.5rem;
            padding: 1rem 1.5rem;
        }
    }

    /* Sticky Bottom for Mobile Reachability */
    @media (max-width: 767.98px) {
        .sticky-top-wrapper.stuck-bottom {
            position: fixed;
            top: auto;
            bottom: 0;
            left: 0;
            right: 0;
            margin-left: 0;
            margin-right: 0;
            border-top: 1px solid rgba(0, 0, 0, 0.05);
            border-bottom: none;
            box-shadow: 0 -5px 20px rgba(0, 0, 0, 0.1);
            z-index: 1100;
            padding: 0.75rem 1rem;
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            animation: slideInUp 0.3s ease-out;
        }

        @keyframes slideInUp {
            from {
                transform: translateY(100%);
            }

            to {
                transform: translateY(0);
            }
        }

        .sticky-top-wrapper.stuck-bottom .sticky-action {
            margin-bottom: 0 !important;
        }

        .sticky-top-wrapper.stuck-bottom .card {
            box-shadow: none !important;
            background: transparent !important;
        }

        .sticky-top-wrapper.stuck-bottom .card-body {
            padding: 0 !important;
        }
    }

    /* Modern Stepper Responsiveness */
    .modern-stepper {
        overflow-x: auto;
        white-space: nowrap;
        -webkit-overflow-scrolling: touch;
        padding-bottom: 5px;
    }

    .modern-stepper::-webkit-scrollbar {
        height: 3px;
    }

    .modern-stepper::-webkit-scrollbar-thumb {
        background: rgba(0, 0, 0, 0.1);
        border-radius: 3px;
    }

    .stepper-item {
        flex: 0 0 auto;
        min-width: 120px;
    }

    @media (max-width: 575.98px) {
        .stepper-item {
            min-width: 100px;
            padding: 0.5rem !important;
        }

        .stepper-label {
            font-size: 0.75rem;
        }

        .stepper-subtext {
            font-size: 0.6rem;
        }

        .stepper-icon {
            width: 30px !important;
            height: 30px !important;
            font-size: 0.9rem !important;
        }
    }

    /* Fixed Input-Group with Select2 */
    .input-group>.select2-container {
        flex: 1 1 auto;
        width: 1% !important;
    }

    .input-group>.select2-container .select2-selection--single {
        height: 100% !important;
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
        display: flex !important;
        align-items: center !important;
        border-left: 0 !important;
    }

    /* Custom Input Group Styling */
    .custom-input-group .select2-container--default .select2-selection--single {
        height: 48px !important;
        border: 1px solid #dee2e6 !important;
        border-radius: 8px 0 0 8px !important;
        padding: 0 12px !important;
        display: flex !important;
        align-items: center !important;
    }

    .custom-input-group .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 46px !important;
    }

    /* Document Row Styling */
    .doc-row {
        border: 1px solid #ebedf2;
        border-radius: 8px;
        padding: 12px 16px;
        margin-bottom: 8px;
        transition: all 0.2s ease;
        background: #fff;
    }

    .doc-row:hover {
        border-color: #0d6efd33;
        background: #f8faff;
    }

    .status-required {
        color: #ef4444;
        font-weight: 500;
        font-size: 0.85rem;
    }

    .status-optional {
        color: #6b7280;
        font-weight: 500;
        font-size: 0.85rem;
    }

    .remove-doc-btn {
        color: #ef4444;
        opacity: 0.6;
        transition: all 0.2s ease;
        background: none;
        border: none;
        padding: 0;
    }

    .remove-doc-btn:hover {
        opacity: 1;
        transform: scale(1.1);
    }

    .icon-box-modern {
        width: 38px;
        height: 38px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
    }

    .bg-soft-primary {
        background-color: rgba(13, 110, 253, 0.1);
    }

    /* Custom Validation Styling */
    .invalid-feedback {
        font-size: 0.75rem;
        margin-top: 4px;
        font-weight: 500;
    }

    .is-invalid~.invalid-feedback {
        display: block !important;
    }

    .input-group.is-invalid {
        border: 1px solid #dc3545;
        border-radius: 8px;
    }
</style>
@endsection

@section('content')
<div class="px-2 px-md-4 pb-5 pt-1 mt-1">

    <!-- Unified Sticky Header & Stepper -->
    <div id="sticky-header-container" class="sticky-top-wrapper">
        <!-- Sticky Action Bar -->
        <div id="sticky-action" class="sticky-action mb-2">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-2 p-md-3">
                    <div class="row align-items-center g-2">
                        <div class="col-sm-6 text-center text-sm-start">
                            <h4 class="mb-0 fw-bold fs-5 fs-md-4">{{ isset($product) ? 'Edit Product' : 'Create Product' }}</h4>
                            <small class="text-muted d-none d-md-block">
                                Define financial rules and collection cycles
                            </small>
                        </div>
                        <div class="col-sm-6 text-center text-sm-end">
                            <div class="d-flex flex-column flex-sm-row gap-2 justify-content-center justify-content-sm-end">
                                <button type="submit" form="submitForm" class="btn btn-primary-common rounded-pill px-4 fw-bold w-100 w-sm-auto">
                                    <i class="bi bi-check-lg me-1"></i> {{ isset($product) ? 'Update' : 'Save' }} Product
                                </button>
                                <button type="reset" class="btn btn-light-secondary rounded-pill px-4 fw-bold btnClose w-100 w-sm-auto" onclick="window.history.back()">
                                    <i class="bi bi-x-lg me-1"></i> Cancel
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOP HORIZONTAL STEPPER -->
        <div class="sticky-stepper-container">
            <div class="modern-stepper px-2 shadow-sm d-flex justify-content-between align-items-center gap-2 p-1 bg-white">
                <div class="stepper-item active" id="step-general" onclick="scrollToSection('section-general')">
                    <div class="stepper-icon"><i class="bi bi-box-seam"></i></div>
                    <div class="stepper-content">
                        <span class="stepper-label text-nowrap">General</span>
                        <span class="stepper-subtext">Step 1</span>
                    </div>
                </div>

                <div class="stepper-item pending" id="step-config" onclick="scrollToSection('section-config')">
                    <div class="stepper-icon"><i class="bi bi-sliders"></i></div>
                    <div class="stepper-content">
                        <span class="stepper-label text-nowrap">Config</span>
                        <span class="stepper-subtext">Step 2</span>
                    </div>
                </div>

                <div class="stepper-item pending" id="step-savings" onclick="scrollToSection('section-savings')">
                    <div class="stepper-icon"><i class="bi bi-piggy-bank"></i></div>
                    <div class="stepper-content">
                        <span class="stepper-label text-nowrap">Savings</span>
                        <span class="stepper-subtext">Step 3</span>
                    </div>
                </div>

                <div class="stepper-item pending" id="step-recovery" onclick="scrollToSection('section-recovery')">
                    <div class="stepper-icon"><i class="bi bi-wallet2"></i></div>
                    <div class="stepper-content">
                        <span class="stepper-label text-nowrap">Recovery</span>
                        <span class="stepper-subtext">Step 4</span>
                    </div>
                </div>

                <div class="stepper-item pending" id="step-charges" onclick="scrollToSection('section-charges')">
                    <div class="stepper-icon"><i class="bi bi-receipt"></i></div>
                    <div class="stepper-content">
                        <span class="stepper-label text-nowrap">Charges</span>
                        <span class="stepper-subtext">Step 5</span>
                    </div>
                </div>

                <div class="stepper-item pending" id="step-documents" onclick="scrollToSection('section-documents')">
                    <div class="stepper-icon"><i class="bi bi-file-earmark-text"></i></div>
                    <div class="stepper-content">
                        <span class="stepper-label text-nowrap">Documents</span>
                        <span class="stepper-subtext">Step 6</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Layout Grid -->
    <div class="row g-4">
        <!-- Main Form Content -->
        <div class="col-lg-12">
            <form action="{{ isset($product) ? route('product.update', $product->id) : route('product.store') }}" method="POST" id="submitForm" class="js-confirm-submit" data-title="{{ isset($product) ? 'Update Product?' : 'Save Product?' }}" data-text="Are you sure you want to proceed?" data-icon="question" data-ajax="true">
                @csrf
                @if(isset($product))
                <input type="hidden" id="product_id" value="{{ $product->id }}">
                @endif
                <!-- General Information -->
                <div class="card card-modern mb-4 scroll-section" id="section-general">
                    <div class="card-body p-4">
                        <div class="section-header"><i class="bi bi-box-seam"></i> General Information</div>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label-modern">Product Name <span class="text-danger">*</span></label>
                                <input type="text" name="product_name" class="form-control" placeholder="e.g. Personal Loan">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label-modern">Product Code <span class="text-danger">*</span></label>
                                <input type="text" name="product_code" class="form-control" placeholder="PL-001">
                            </div>
                            <div class="col-md-4 col-lg-3">
                                <label class="form-label-modern">Interest Method <span class="text-danger">*</span></label>
                                <select name="interest_method" class="form-select select2" id="interest_method">
                                    <option value="flat_rate">Flat Rate</option>
                                    <option value="reducing_balance">Reducing Balance</option>
                                    <option value="draft">Draft</option>
                                </select>
                            </div>
                            <div class="col-md-4 col-lg-3">
                                <label class="form-label-modern">Loan Period Type</label>
                                <select name="loan_period_type" class="form-select select2">
                                    <option value="months">Months</option>
                                    <option value="weeks">Weeks</option>
                                    <option value="days">Days</option>
                                </select>
                            </div>
                            <div class="col-md-4 col-lg-3">
                                <label class="form-label-modern">Interest Period Type</label>
                                <select name="interest_period_type" class="form-select select2">
                                    <option value="per_month">Per Month</option>
                                    <option value="per_week">Per Week</option>
                                    <option value="per_day">Per Day</option>
                                    <option value="per_year">Per Year</option>
                                </select>
                            </div>
                            <div class="col-md-4 col-lg-3">
                                <label class="form-label-modern">Collection Period Type</label>
                                <select name="collection_period_type" class="form-select select2">
                                    <option value="daily">Daily</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="by_weekly">By Weekly</option>
                                    <option value="first_of_month">First of Month</option>
                                    <option value="last_of_month">Last of Month</option>
                                    <option value="on_selected_date">On Selected Date - Monthly</option>
                                </select>
                            </div>
                            <div class="col-md-4 col-lg-3">
                                <label class="form-label-modern">Collection Date Strategy</label>
                                <select name="collection_date_type" class="form-select select2">
                                    <option value="same_as_installment">Same as Installment</option>
                                    <option value="according_to_route">According to Route</option>
                                </select>
                            </div>

                            <div class="col-md-4 col-lg-3">
                                <label class="form-label-modern">Global Guarantors</label>
                                <input type="number" name="guarantee_count" class="form-control" placeholder="0" min="0">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-lg-7">
                        <!-- Product Configuration Items -->
                        <div class="card card-modern mb-4 scroll-section" id="section-config">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div class="section-header border-0 m-0 p-0">
                                        <i class="bi bi-sliders"></i> Configuration Sub Products
                                    </div>
                                    <!-- <button type="button" class="btn btn-primary-common btn-sm rounded-pill px-3" id="addNewItemBtn">
                                        <i class="bi bi-plus-lg me-1"></i> Add to List
                                    </button> -->
                                </div>

                                <div class="config-box mb-4">
                                    <div class="row g-3">
                                        <div class="col-sm-6 col-md-4">
                                            <label class="form-label-modern">Sub Product Label</label>
                                            <input type="text" id="newItemName" class="form-control" placeholder="e.g. Gold Tier">
                                            <div class="invalid-feedback">Label is required</div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <label class="form-label-modern">Loan Amount Range</label>
                                            <div class="input-group" id="group_loan_amount">
                                                <input type="number" id="newItemMinLoan" class="form-control" placeholder="Min" min="0">
                                                <input type="number" id="newItemMaxLoan" class="form-control" placeholder="Max" min="0">
                                            </div>
                                            <div class="invalid-feedback">Both Min and Max amounts are required</div>
                                        </div>
                                        <div class="col-sm-6 col-md-4">
                                            <label class="form-label-modern" id="display_interest_range_label">Interest % Range</label>
                                            <div class="input-group" id="group_interest_range">
                                                <input type="number" step="0.01" id="newItemMinInt" class="form-control" placeholder="Min" min="0">
                                                <input type="number" step="0.01" id="newItemMaxInt" class="form-control" placeholder="Max" min="0">
                                                <span class="input-group-text d-none d-lg-block" id="display_interest_period_type">Per Month</span>
                                            </div>
                                            <div class="invalid-feedback">Both Min and Max interest are required</div>
                                        </div>
                                        <div class="col-sm-12 col-md-6">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <label class="form-label">Loan Period</label>
                                            </div>
                                            <div class="input-group" id="group_loan_period">
                                                <input type="number" id="newItemMinPeriod" class="form-control" placeholder="Min" min="0">
                                                <input type="number" id="newItemMaxPeriod" class="form-control" placeholder="Max" min="0">
                                                <span class="input-group-text" id="display_loan_period_type">Months</span>
                                                <div class="input-group-text ">
                                                    <div class="form-check form-switch mb-0 min-h-0">
                                                        <input class="form-check-input" type="checkbox" id="newItemDiffColl" name="is_different_collection_period" value="0">
                                                        <label class="form-check-label small text-muted text-uppercase fw-bold d-none d-sm-inline-block" for="newItemDiffColl" style="font-size: 0.6rem;">Different Collection</label>
                                                        <label class="form-check-label small text-muted text-uppercase fw-bold d-sm-none" for="newItemDiffColl" style="font-size: 0.6rem;">Diff</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="invalid-feedback">Both Min and Max periods are required</div>
                                        </div>
                                        <div class="col-sm-12 col-md-6" id="newItemCollContainer" style="display: none;">
                                            <label class="form-label">Collection Period</label>
                                            <div class="input-group" id="group_coll_period">
                                                <input type="number" id="newItemMinColl" class="form-control" placeholder="Min" min="0">
                                                <input type="number" id="newItemMaxColl" class="form-control" placeholder="Max" min="0">
                                                <span class="input-group-text" id="display_collection_period_type">Months</span>
                                            </div>
                                            <div class="invalid-feedback">Both Min and Max collection periods are required</div>
                                        </div>

                                    </div>

                                    <div class="mt-3">
                                        <div id="advancedItemFields" class="mt-3 pt-3 border-top">
                                            <small class="text-bold text-uppercase fw-bold mt-2 mb-2 d-block">Guarantor and Penalty Configurations</small>
                                            <div class="row g-3">
                                                <div class="col-sm-6 col-md-3">
                                                    <label class="form-label">Required Guarantors</label>
                                                    <input type="number" id="newItemGuarantors" class="form-control" placeholder="Count" min="0">
                                                    <div class="invalid-feedback">Guarantor count is required</div>
                                                </div>
                                                <div class="col-sm-6 col-md-4">
                                                    <label class="form-label">Penalty Method</label>
                                                    <select id="newItemPenaltyMethod" class="form-select select2">
                                                        <option value="every_installment">Apply Penalty For Every Installment</option>
                                                        <option value="loan_after_maturity">Apply Penalty For Loan After Maturity</option>
                                                    </select>
                                                </div>
                                                <div class="col-sm-6 col-md-2">
                                                    <label class="form-label-modern">Penalty %</label>
                                                    <input type="number" step="0.01" id="newItemPenaltyRate" class="form-control" placeholder="0.00" min="0">
                                                    <div class="invalid-feedback">Penalty rate is required</div>
                                                </div>
                                                <div class="col-sm-6 col-md-3">
                                                    <label class="form-label-modern">Apply After</label>
                                                    <div class="input-group flex-nowrap" id="group_penalty_start">
                                                        <input type="number" id="newItemPenaltyStart" class="form-control" style="width: 40%; border-top-right-radius: 0 !important; border-bottom-right-radius: 0 !important;" placeholder="Count" min="0">
                                                        <select id="newItemPenaltyType" class="form-select" disabled style="width: 60% !important;">
                                                            <option value="Days">Days</option>
                                                            <option value="Weeks">Weeks</option>
                                                            <option value="Months">Months</option>
                                                        </select>
                                                    </div>
                                                    <div class="invalid-feedback">Penalty start count is required</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="border-top mt-3 mb-3" id="subProductSavingConfigs" style="display: none;">
                                            <small class="text-bold text-uppercase fw-bold mt-3 mb-3 d-block">Saving Account Configurations</small>
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label-modern" id="savingAmountLabel">Amount</label>
                                                    <input type="number" step="0.01" name="saving_amount" id="saving_amount" class="form-control" placeholder="0.00" min="0">
                                                    <div class="invalid-feedback">Saving amount is required</div>
                                                </div>

                                                <div class="col-md-6 mb-3">
                                                    <label class="form-label-modern">Interest Rate (%)</label>
                                                    <input type="number" step="0.01" name="saving_interest_rate" id="newItemSavingInterest" class="form-control" placeholder="0.00" min="0">
                                                    <div class="invalid-feedback">Saving interest rate is required</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="d-flex justify-content-end align-items-center mt-4">
                                            <button type="button" class="btn btn-primary-common btn-sm rounded-pill px-3" id="addNewItemBtn">
                                                <i class="bi bi-plus-lg me-1"></i> Add to List
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-modern align-middle" id="itemsTable">
                                        <thead>
                                            <tr>
                                                <th class="small fw-bold text-muted text-uppercase">Label</th>
                                                <th class="small fw-bold text-muted text-uppercase">Loan Amount</th>
                                                <th class="small fw-bold text-muted text-uppercase">Period</th>
                                                <th class="small fw-bold text-muted text-uppercase">Interest</th>
                                                <th class="small fw-bold text-muted text-uppercase">Penalty</th>
                                                <th class="small fw-bold text-muted text-uppercase">Guarantors</th>
                                                <th class="small fw-bold text-muted text-uppercase">Savings</th>
                                                <th class="text-end"></th>
                                            </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                    <div class="text-center py-4 empty-state-table">
                                        <p class="text-muted small">No configurations added yet.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5">
                        <div class="row">

                            <div class="col-lg-12 scroll-section" id="section-savings">
                                <!-- Savings -->
                                <div class="card card-modern mb-4">
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div class="section-header border-0 p-0 m-0"><i class="bi bi-piggy-bank"></i> Savings</div>
                                            <div class="form-check form-switch">
                                                <input type="hidden" name="saving_account_status" value="inactive">
                                                <input class="form-check-input" type="checkbox" id="saving_account_status" name="saving_account_status" value="active">
                                            </div>
                                        </div>

                                        <!-- Savings Info Note -->
                                        <div id="savingsAccountInfo" class="alert alert-light border small text-muted mt-0 mb-3" style="display: none;">
                                            <strong>Note:</strong> Enabling this option activates mandatory savings collection. Detailed process information to be added here.
                                        </div>

                                        <div id="savingFields" style="display:none;">
                                            <div class="mb-3">
                                                <label class="form-label-modern">Amount Type</label>
                                                <select class="form-select select2" name="saving_amount_type" id="saving_account_amount_type">
                                                    <option value="pre_defined">Fixed Amount</option>
                                                    <option value="percentage">Percentage of Loan</option>
                                                </select>
                                            </div>

                                            <div class="mb-3">
                                                <label class="form-label-modern">Payment Type</label>
                                                <select class="form-select select2" id="saving_payment" name="saving_payment_type">
                                                    <option value="deduct_from_installment">Deduct From Installment</option>
                                                    <option value="collect_separately">Collect Separately</option>
                                                    <option value="as_first_installment">As First Installment</option>
                                                </select>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label-modern">Interest Calculation Type</label>
                                                <select class="form-select select2" name="saving_interest_cal_type">
                                                    <option value="flat_daily">Flat Interest - Daily</option>
                                                    <option value="flat_weekly">Flat Interest - Weekly</option>
                                                    <option value="flat_monthly">Flat Interest - Monthly</option>
                                                    <option value="compound_daily">Compound Interest - Daily</option>
                                                    <option value="compound_weekly">Compound Interest - Weekly</option>
                                                    <option value="compound_monthly">Compound Interest - Monthly</option>
                                                </select>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="col-lg-12 scroll-section" id="section-recovery">
                                <!-- Recovery Account -->
                                <div class="card card-modern mb-4">
                                    <div class="card-body p-4">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div class="section-header border-0 p-0 m-0"><i class="bi bi-wallet2"></i> Recovery Account</div>
                                            <div class="form-check form-switch">
                                                <input type="hidden" name="recovery_account_status" value="inactive">
                                                <input class="form-check-input" type="checkbox" id="recovery_account_status" name="recovery_account_status" value="active">
                                            </div>
                                        </div>
                                        <div id="recoveryAccountInfo" class="alert alert-light border small text-muted mt-0 mb-0" style="display: none;">
                                            <strong>Note:</strong> When the Recovery Account option is enabled for a product, the following process will apply: <br><br>
                                            After a loan is created using this product, any installment payments made by the customer will not be directly applied to the loan installments.
                                            Instead, the payment amount will be credited to the customer’s Recovery Account.<br><br>
                                            When the customer’s loan installment becomes due, the system will automatically deduct the due amount from the Recovery Account balance and apply it to the loan.
                                            This ensures that payments are first collected into the Recovery Account and then settled against loan dues on their respective due dates.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- Additional Charges -->
                    <div class="col-lg-6">
                        <div class="card card-modern mb-4 scroll-section" id="section-charges">
                            <div class="card-body p-4">
                                <div class="section-header"><i class="bi bi-receipt"></i> Additional Charges</div>
                                <div class="config-box mb-3 p-3">
                                    <div class="mb-2">
                                        <label class="form-label-modern small">Description</label>
                                        <select id="newChargeDesc" class="form-select select2-no-search form-select-sm">
                                            <option value="">Select Charge</option>
                                            @foreach($disbursementCharges as $charge)
                                            <option value="{{ $charge->account_name }}">{{ $charge->code }} - {{ $charge->account_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="row g-2 mb-2">
                                        <div class="col-sm-6">
                                            <label class="form-label-modern small" id="chargeAmountLabel">Amount</label>
                                            <input type="number" step="0.01" id="newChargeVal" class="form-control form-control-sm" min="0" placeholder="0.00">
                                        </div>
                                        <div class="col-sm-6">
                                            <label class="form-label-modern small">Type</label>
                                            <select id="newChargeType" class="form-select select2 form-select-sm">
                                                <option value="fixed">Fixed</option>
                                                <option value="percentage">%</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="mb-2">
                                        <label class="form-label-modern small">Deduction</label>
                                        <select id="newChargeDeduction" class="form-select select2 form-select-sm">
                                            <option value="on_loan_disbursement">On Loan Disbursement</option>
                                            <option value="as_first_installment">As First Installment</option>
                                            <option value="on_every_installment">On Every Installment</option>
                                        </select>
                                    </div>
                                    <button class="btn btn-primary-common btn-sm w-100" type="button" id="addChargeBtn">Add Charge</button>
                                </div>

                                <ul class="list-group list-group-flush" id="chargesList">
                                    <!-- Charges will append here -->
                                </ul>
                            </div>
                        </div>
                    </div>

                    <!-- Documents -->
                    <div class="col-lg-6">
                        <div class="card card-modern mb-4 scroll-section" id="section-documents">
                            <div class="card-body p-4">
                                <div class="d-flex align-items-center gap-2 mb-3">
                                    <div class="icon-box-modern bg-soft-primary text-primary">
                                        <i class="bi bi-file-earmark-text fs-5"></i>
                                    </div>
                                    <h6 class="text-uppercase fw-bold mb-0 text-dark opacity-75" style="letter-spacing: 0.5px; font-size: 0.85rem;">Required Documents</h6>
                                </div>
                                <hr class="opacity-10 mb-4">

                                <div class="input-group mb-4 custom-input-group flex-nowrap">
                                    <div class="flex-grow-1">
                                        <select id="newDocName" class="form-select select2-no-search">
                                            <option value="">Select</option>
                                            @foreach($documentTypes as $doc)
                                            <option value="{{ $doc->category }}" data-required="{{ $doc->required_status }}">{{ $doc->category }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <button class="btn btn-primary px-3 px-md-4 fw-bold" type="button" id="addDocButton" style="border-radius: 0 8px 8px 0 !important; background: #0d6efd;">Add</button>
                                </div>

                                <div class="doc-list-container">
                                    <div class="doc-header d-flex text-uppercase fw-bold text-muted small px-3 py-2 bg-light rounded-2 mb-2">
                                        <div style="flex: 2;">Document Name</div>
                                        <div style="flex: 1;">Status</div>
                                        <div style="width: 40px;"></div>
                                    </div>

                                    <div id="docsTableContent">
                                        <!-- Document rows will append here -->
                                    </div>

                                    <div class="text-center text-muted py-5 empty-state-docs">
                                        <div class="mb-2"><i class="bi bi-files opacity-25 fs-1"></i></div>
                                        <p class="mb-0 small opacity-50">No documents added yet.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    $(document).on('change', '#interest_method', function() {
        if($(this).val() == 'reducing_balance') {
            $('#display_interest_range_label').text('Effective Rate % Range');
        } else {
            $('#display_interest_range_label').text('Interest Rate % Range');
        }
    });
    // Global variables for scroll tracking
    let isUserScrolling = false;
    let sections, stepperItems;
    const offset = 280; // Offset for Unified Sticky Header (Action Bar + Stepper)

    function updateActiveStates(activeId) {
        if (!stepperItems || !sections) return;

        // Highlight Horizontal Stepper Item
        stepperItems.forEach(item => {
            item.classList.remove('active');
            item.classList.add('pending');
            const onclickAttr = item.getAttribute('onclick');
            if (onclickAttr && onclickAttr.includes(`'${activeId}'`)) {
                item.classList.add('active');
                item.classList.remove('pending');
            }
        });

        // Highlight Active Section Card
        sections.forEach(section => {
            section.classList.remove('active-section');
            if (section.id === activeId) {
                section.classList.add('active-section');
            }
        });
    }

    window.scrollToSection = function(sectionId) {
        const section = document.getElementById(sectionId);
        if (section) {
            isUserScrolling = true;
            const top = section.getBoundingClientRect().top + window.scrollY - offset;
            window.scrollTo({
                top: top,
                behavior: 'auto' // Instant jump
            });

            updateActiveStates(sectionId);

            setTimeout(() => {
                isUserScrolling = false;
            }, 100);
        }
    };

    function updateStickyShadows() {
        const header = document.getElementById('sticky-header-container');
        const scrollThreshold = 100;

        if (window.scrollY > 10) {
            header?.classList.add('scrolled');
        } else {
            header?.classList.remove('scrolled');
        }

        // Mobile Sticky Bottom Logic
        if (window.innerWidth < 768) {
            if (window.scrollY > scrollThreshold) {
                header?.classList.add('stuck-bottom');
            } else {
                header?.classList.remove('stuck-bottom');
            }
        } else {
            header?.classList.remove('stuck-bottom');
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        sections = document.querySelectorAll('.scroll-section[id]');
        stepperItems = document.querySelectorAll('.stepper-item');

        window.addEventListener('scroll', () => {
            updateStickyShadows();
            if (!isUserScrolling) {
                const scrollPosition = window.scrollY + offset + 10;
                let activeId = null;

                for (const section of sections) {
                    const rect = section.getBoundingClientRect();
                    const sectionTop = rect.top + window.scrollY;
                    const sectionBottom = sectionTop + rect.height;

                    if (scrollPosition >= sectionTop && scrollPosition < sectionBottom) {
                        activeId = section.id;
                        break;
                    }
                }

                // if (activeId) updateActiveStates(activeId);
            }
        }, {
            passive: true
        });

        updateStickyShadows();
    });

    $(document).ready(function() {
        // Initialize Select2
        $('.select2').each(function() {
            $(this).select2({
                width: '100%',
                allowClear: true,
                placeholder: $(this).attr('placeholder') || $(this).data('placeholder') || 'Select'
            });
        });

        $('.select2-no-search').each(function() {
            $(this).select2({
                width: '100%',
                allowClear: true,
                placeholder: $(this).attr('placeholder') || $(this).data('placeholder') || 'Select',
                minimumResultsForSearch: Infinity
            });
        });

        // Savings Toggle
        $('#saving_account_status').change(function() {
            var enableSaving = $(this).is(':checked');
            $('#savingFields').toggle(enableSaving);
            $('#savingsAccountInfo').toggle(enableSaving);
            $('#subProductSavingConfigs').toggle(enableSaving);
        });

        // Recovery Account Toggle
        $('#recovery_account_status').change(function() {
            $('#recoveryAccountInfo').toggle($(this).is(':checked'));
        });

        // Collection Period Toggle in Add Item
        $('#newItemDiffColl').change(function() {
            $('#newItemCollContainer').toggle($(this).is(':checked'));
        });

        // Period Type Syncing
        function syncPeriodType(sourceName, targetId) {
            let val = $(`select[name="${sourceName}"] option:selected`).text();
            $(`#${targetId}`).text(val);
        }

        function checkFrequencyMatch() {
            const intPeriod = $('select[name="interest_period_type"]').val();
            const collPeriod = $('select[name="collection_period_type"]').val();

            // Mapping types to base frequencies
            const intFreqMap = {
                'per_month': 'monthly',
                'per_week': 'weekly',
                'per_day': 'daily',
                'per_year': 'yearly'
            };

            const collFreqMap = {
                'daily': 'daily',
                'weekly': 'weekly',
                'by_weekly': 'bi_weekly',
                'first_of_month': 'monthly',
                'last_of_month': 'monthly',
                'on_selected_date': 'monthly'
            };

            const intFreq = intFreqMap[intPeriod];
            const collFreq = collFreqMap[collPeriod];

            // If periods are defined and mismatch, check 'Different Collection'
            if (intFreq && collFreq) {
                if (intFreq !== collFreq) {
                    $('#newItemDiffColl').prop('checked', true).trigger('change');
                } else {
                    $('#newItemDiffColl').prop('checked', false).trigger('change');
                }
            }
        }

        $('select[name="loan_period_type"]').change(() => syncPeriodType('loan_period_type', 'display_loan_period_type'));
        $('select[name="interest_period_type"]').change(() => {
            syncPeriodType('interest_period_type', 'display_interest_period_type');
            checkFrequencyMatch();
        });
        $('select[name="collection_period_type"]').change(() => {
            syncPeriodType('collection_period_type', 'display_collection_period_type');
            checkFrequencyMatch();
        });

        // Percentage Logic
        function handlePercentageLogic(selectId, inputId, labelId, standardLabel) {
            $(selectId).change(function() {
                let isPercentage = $(this).val() === 'percentage';
                $(`#${labelId}`).text(isPercentage ? 'Percentage (%)' : standardLabel);
                if (isPercentage) $(inputId).attr('max', 100);
                else $(inputId).removeAttr('max');
            });
            $(inputId).on('input', function() {
                if ($(selectId).val() === 'percentage' && parseFloat($(this).val()) > 100) $(this).val(100);
            });
        }
        handlePercentageLogic('#saving_account_amount_type', '#saving_amount', 'savingAmountLabel', 'Amount');
        handlePercentageLogic('#newChargeType', '#newChargeVal', 'chargeAmountLabel', 'Amount');

        // Initial Load or AJAX logic remains the same... (simplified for brevity or keep as is if needed)
        // [Existing AJAX logic for product details population would go here if this were a real file edit]
        // But since I'm overwriting the section, I'll keep the essential AJAX for Edit Mode.

        let productId = $('#product_id').val();
        if (productId) {
            $.get(`/product/get-details/${productId}`, function(response) {
                let p = response.product;
                $('input[name="product_name"]').val(p.product_name);
                $('input[name="product_code"]').val(p.product_code);
                $('select[name="interest_method"]').val(p.interest_method).trigger('change');
                $('select[name="loan_period_type"]').val(p.loan_period_type).trigger('change');
                $('select[name="interest_period_type"]').val(p.interest_period_type).trigger('change');
                $('select[name="collection_period_type"]').val(p.collection_period_type).trigger('change');
                $('select[name="collection_date_type"]').val(p.collection_date_type).trigger('change');
                $('input[name="guarantee_count"]').val(p.guarantee_count);

                if (p.recovery_account_status === 'active' || p.recovery_account_status === 'Yes') $('#recovery_account_status').prop('checked', true).trigger('change');
                if (p.saving_account_status === 'active') {
                    $('#saving_account_status').prop('checked', true).trigger('change');
                    $('select[name="saving_amount_type"]').val(p.saving_amount_type).trigger('change');
                    $('input[name="saving_amount"]').val(p.saving_amount);
                    $('select[name="saving_payment_type"]').val(p.saving_collection_type).trigger('change');
                    $('select[name="saving_interest_cal_type"]').val(p.saving_interest_cal_type).trigger('change');
                }

                if (p.product_has_items) p.product_has_items.forEach(item => addItemRow(item));
                if (p.additional_charges) p.additional_charges.forEach(charge => addChargeRow(charge));
                if (p.required_documents) p.required_documents.forEach(doc => addDocRow({
                    name: doc.name,
                    required: doc.required_status == 1
                }));
            });
        }

        window.handleAjaxFormSubmission('#submitForm');
    });

    // Helper functions for dynamic rows
    let itemIndex = 0,
        chargeIndex = 0,
        docIndex = 0;

    window.addItemRow = function(data) {
        $('.empty-state-table').hide();
        let diffCollHtml = data.is_different_collection_period ? `<br><small class="text-primary fw-bold">Coll: ${data.minimum_collection_period} - ${data.maximum_collection_period}</small>` : '';
        let penaltyHtml = data.penalty_method ? `<br><small class="text-danger fw-bold">${(data.penalty_method === 'every_installment' ? 'Per Inst.' : 'Maturity')}</small>` : '';
        let savingsHtml = data.saving_amount > 0 ? `<br><small class="text-success fw-bold">Int: ${data.saving_interest_rate || 0}%</small>` : '';

        let html = `<tr>
            <td>
                <span class="fw-bold text-uppercase">${data.product_item_name || 'Tier ' + (itemIndex+1)}</span>
                <input type="hidden" name="items[${itemIndex}][product_item_name]" value="${data.product_item_name || ''}">
            </td>
            <td>
                ${data.minimum_loan_amount} - ${data.maximum_loan_amount}
                <input type="hidden" name="items[${itemIndex}][minimum_loan_amount]" value="${data.minimum_loan_amount}">
                <input type="hidden" name="items[${itemIndex}][maximum_loan_amount]" value="${data.maximum_loan_amount}">
                <input type="hidden" name="items[${itemIndex}][required_guarantee_count]" value="${data.required_guarantee_count || 0}">
            </td>
            <td>
                ${data.minimum_loan_period} - ${data.maximum_loan_period} ${diffCollHtml}
                <input type="hidden" name="items[${itemIndex}][minimum_loan_period]" value="${data.minimum_loan_period}">
                <input type="hidden" name="items[${itemIndex}][maximum_loan_period]" value="${data.maximum_loan_period}">
                <input type="hidden" name="items[${itemIndex}][is_different_collection_period]" value="${data.is_different_collection_period ? 1 : 0}">
                <input type="hidden" name="items[${itemIndex}][minimum_collection_period]" value="${data.minimum_collection_period || ''}">
                <input type="hidden" name="items[${itemIndex}][maximum_collection_period]" value="${data.maximum_collection_period || ''}">
            </td>
            <td>
                ${data.minimum_interest} - ${data.maximum_interest}%
                <input type="hidden" name="items[${itemIndex}][minimum_interest]" value="${data.minimum_interest}">
                <input type="hidden" name="items[${itemIndex}][maximum_interest]" value="${data.maximum_interest}">
            </td>
            <td>
                ${data.penalty_percentage || 0}% ${penaltyHtml}
                <input type="hidden" name="items[${itemIndex}][penalty_percentage]" value="${data.penalty_percentage || 0}">
                <input type="hidden" name="items[${itemIndex}][penalty_method]" value="${data.penalty_method || ''}">
                <input type="hidden" name="items[${itemIndex}][penalty_apply_type]" value="${data.penalty_apply_type || ''}">
                <input type="hidden" name="items[${itemIndex}][penalty_start_after_days]" value="${data.penalty_start_after_days || ''}">
            </td>
            <td>
                ${data.required_guarantee_count || 0}
                <input type="hidden" name="items[${itemIndex}][required_guarantee_count]" value="${data.required_guarantee_count || 0}">
            </td>
            <td>
                ${data.saving_amount || 0} ${savingsHtml}
                <input type="hidden" name="items[${itemIndex}][saving_amount]" value="${data.saving_amount || 0}">
                <input type="hidden" name="items[${itemIndex}][saving_interest_rate]" value="${data.saving_interest_rate || 0}">
            </td>
            <td class="text-end">
                <button type="button" class="btn btn-sm text-danger remove-row"><i class="bi bi-trash"></i></button>
            </td>
        </tr>`;
        $('#itemsTable tbody').append(html);
        itemIndex++;
    };

    $('#addNewItemBtn').click(function() {
        // Clear previous validation
        $('.config-box .is-invalid').removeClass('is-invalid');

        let isValid = true;

        function validateField(selector, groupSelector = null) {
            let el = $(selector);
            let val = el.val();
            if (!val || val.trim() === '') {
                $(groupSelector || selector).addClass('is-invalid');
                isValid = false;
            }
        }

        function validateGroup(selectors, groupSelector) {
            let groupValid = true;
            selectors.forEach(s => {
                let v = $(s).val();
                if (!v || v.trim() === '') groupValid = false;
            });
            if (!groupValid) {
                $(groupSelector).addClass('is-invalid');
                isValid = false;
            }
        }

        // Validate mandatory fields
        validateField('#newItemName');
        validateGroup(['#newItemMinLoan', '#newItemMaxLoan'], '#group_loan_amount');
        validateGroup(['#newItemMinInt', '#newItemMaxInt'], '#group_interest_range');
        validateGroup(['#newItemMinPeriod', '#newItemMaxPeriod'], '#group_loan_period');

        if ($('#newItemDiffColl').is(':checked')) {
            validateGroup(['#newItemMinColl', '#newItemMaxColl'], '#group_coll_period');
        }

        validateField('#newItemGuarantors');
        validateField('#newItemPenaltyRate');
        validateField('#newItemPenaltyStart', '#group_penalty_start');

        if ($('#subProductSavingConfigs').is(':visible')) {
            validateField('#saving_amount');
            validateField('#newItemSavingInterest');
        }

        if (!isValid) return;

        let globalGuarantors = parseInt($('input[name="guarantee_count"]').val()) || 0;
        let newItemGuarantors = parseInt($('#newItemGuarantors').val()) || 0;

        if (newItemGuarantors > globalGuarantors) {
            Swal.fire({
                icon: 'error',
                title: 'Validation Error',
                text: `Sub Product required guarantors (${newItemGuarantors}) cannot be greater than Global Guarantors (${globalGuarantors}).`,
                confirmButtonColor: '#4f46e5'
            });
            return;
        }

        // Add item row logic
        addItemRow({
            product_item_name: $('#newItemName').val(),
            minimum_loan_amount: $('#newItemMinLoan').val(),
            maximum_loan_amount: $('#newItemMaxLoan').val(),
            minimum_interest: $('#newItemMinInt').val(),
            maximum_interest: $('#newItemMaxInt').val(),
            minimum_loan_period: $('#newItemMinPeriod').val(),
            maximum_loan_period: $('#newItemMaxPeriod').val(),
            is_different_collection_period: $('#newItemDiffColl').is(':checked'),
            minimum_collection_period: $('#newItemMinColl').val(),
            maximum_collection_period: $('#newItemMaxColl').val(),
            required_guarantee_count: newItemGuarantors,
            penalty_method: $('#newItemPenaltyMethod').val(),
            penalty_percentage: $('#newItemPenaltyRate').val(),
            penalty_apply_type: $('#newItemPenaltyType').val(),
            penalty_start_after_days: $('#newItemPenaltyStart').val(),
            saving_amount: $('#saving_amount').val(),
            saving_interest_rate: $('#newItemSavingInterest').val()
        });
        $('.config-box input').val('');
        $('#newItemCollContainer').hide();
        $('#newItemDiffColl').prop('checked', false);
    });

    // Clear validation on input
    $(document).on('input change', '.config-box input, .config-box select', function() {
        $(this).removeClass('is-invalid');
        $(this).closest('.input-group').removeClass('is-invalid');
    });

    // Remove row generic
    $(document).on('click', '.remove-row', function() {
        $(this).closest('tr').remove();
        if ($('#itemsTable tbody tr').length === 0) $('.empty-state-table').show();
    });

    // Similar logic for charges and documents (simplified)
    window.addChargeRow = function(c) {
        let html = `<li class="list-group-item d-flex justify-content-between align-items-center" data-desc="${c.description}">
            <div><div class="fw-bold">${c.description}</div><div class="small text-muted">${c.value}${c.value_type === 'percentage' ? '%' : ''}</div><input type="hidden" name="charges[${chargeIndex}][description]" value="${c.description}"><input type="hidden" name="charges[${chargeIndex}][value]" value="${c.value}"><input type="hidden" name="charges[${chargeIndex}][value_type]" value="${c.value_type}"><input type="hidden" name="charges[${chargeIndex}][deduction_type]" value="${c.deduction_type || 'on_loan_disbursement'}"></div>
            <button type="button" class="btn btn-sm text-danger remove-charge"><i class="bi bi-x-circle"></i></button>
        </li>`;
        $('#chargesList').append(html);
        chargeIndex++;

        // Hide from dropdown
        $(`#newChargeDesc option[value="${c.description}"]`).attr('disabled', 'disabled').hide();
        $('#newChargeDesc').val('').trigger('change');
    };
    $('#addChargeBtn').click(function() {
        let desc = $('#newChargeDesc').val();
        let val = $('#newChargeVal').val();
        let type = $('#newChargeType').val();
        let deduction = $('#newChargeDeduction').val();

        if (!desc || desc === "" || desc === "null") {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Please select a charge description!',
                confirmButtonColor: '#4f46e5'
            });
            return;
        }

        if (!val || val === "" || isNaN(val)) {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Please enter a valid amount!',
                confirmButtonColor: '#4f46e5'
            });
            return;
        }

        addChargeRow({
            description: desc,
            value: val,
            value_type: type,
            deduction_type: deduction
        });
        $('#newChargeVal').val('');
    });
    $(document).on('click', '.remove-charge', function() {
        let li = $(this).closest('li');
        let desc = li.data('desc');

        // Show back in dropdown
        $(`#newChargeDesc option[value="${desc}"]`).removeAttr('disabled').show();
        $('#newChargeDesc').trigger('change');

        li.remove();
    });

    window.addDocRow = function(d) {
        $('.empty-state-docs').hide();
        let statusText = d.required ? 'Required' : 'Optional';
        let statusClass = d.required ? 'status-required' : 'status-optional';

        let html = `
        <div class="doc-row d-flex align-items-center" data-name="${d.name}">
            <div style="flex: 2;">
                <span class="fw-bold text-dark" style="font-size: 0.9rem;">${d.name}</span>
                <input type="hidden" name="documents[${docIndex}][name]" value="${d.name}">
            </div>
            <div style="flex: 1;">
                <span class="${statusClass}">${statusText}</span>
                <input type="hidden" name="documents[${docIndex}][required]" value="${d.required ? 1 : 0}">
            </div>
            <div style="width: 40px;" class="text-end">
                <button type="button" class="remove-doc-btn remove-doc-row-trigger">
                    <i class="bi bi-x-circle fs-5"></i>
                </button>
            </div>
        </div>`;

        $('#docsTableContent').append(html);
        docIndex++;

        // Hide from dropdown
        $(`#newDocName option[value="${d.name}"]`).attr('disabled', 'disabled').hide();
        $('#newDocName').val('').trigger('change');
    };

    $('#addDocButton').off('click').on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();

        let name = $('#newDocName').val();
        let selectedOption = $('#newDocName option:selected');
        let required = selectedOption.data('required');

        if (!name || name === "" || name === "null") {
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: 'Please select a document type!',
                confirmButtonColor: '#4f46e5'
            });
            return;
        }

        addDocRow({
            name: name,
            required: required
        });
    });

    $(document).on('click', '.remove-doc-row-trigger', function() {
        let row = $(this).closest('.doc-row');
        let name = row.data('name');

        // Show back in dropdown
        $(`#newDocName option[value="${name}"]`).removeAttr('disabled').show();
        $('#newDocName').trigger('change');

        row.remove();
        if ($('#docsTableContent .doc-row').length === 0) $('.empty-state-docs').show();
    });
</script>
@vite(['resources/js/common.js'])
@endsection