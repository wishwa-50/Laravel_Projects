@extends('layout.admin')



@section('head')

<!-- Reuse Customer CSS for consistent styling -->

<link href="/css/pages/customer.css" rel="stylesheet" />

<link href="/css/pages/customer-loan-create.css" rel="stylesheet" />

<link href="/css/pages/field-structure.css" rel="stylesheet" />

@endsection



<style>
    .active-section-border {

        border: 2px solid var(--primary-color, #0d6efd) !important;

        box-shadow: 0 0 15px rgba(13, 110, 253, 0.15);

        transition: all 0.3s ease-in-out;

        position: relative;

    }



    .active-section-border::before {

        content: '';

        position: absolute;

        left: 0;

        top: 0;

        bottom: 0;

        width: 4px;

        background-color: var(--primary-color, #0d6efd);

        border-top-left-radius: inherit;

        border-bottom-left-radius: inherit;

    }



    .modern-stepper .stepper-item.active {

        border: 2px solid var(--primary-color, #0d6efd);

        box-shadow: 0 0 10px rgba(13, 110, 253, 0.1);

        border-radius: 12px;

        /* Match existing radius if any, assuming standard rounded corners */

    }



    /* Stronger, higher-specificity selector and !important overrides

    to ensure the border/rounded styling is applied above theme rules. */

    .card.card-modern.main-section-wrapper {

        border: 2px solid var(--primary-color, #0d6efd) !important;

        border-radius: 12px !important;

        /* rounded corners for sections */

        padding: 0.35rem !important;

        /* small outer padding so border is visible */

        background: transparent !important;

        /* keep inner card background distinct */

        box-shadow: 0 10px 30px rgba(13, 110, 253, 0.06) !important;

        margin-bottom: 1rem !important;

    }



    /* Ensure the inner card keeps matching rounded corners and white background */

    .card.card-modern.main-section-wrapper>.card.card-modern {

        border-radius: 10px !important;

        background: var(--card-bg, #ffffff) !important;

    }
</style>



@section('content')

<div id="sticky-flow-header" class="container-fluid mb-4 pb-2 sticky-flow-header mt-2">

    <div class="d-flex justify-content-between align-items-center mb-3 mt-3">

        <div>

            <h2 class="fw-bold text-dark mb-1" id="main-setup-title">Field Structure Setup</h2>

            <!-- <div class="breadcrumb-summary" id="setup-breadcrumb"><span class="active">Choose {{ $routeLabel }}</span>&rarr;

        <span>Center</span>&rarr;

        <span>Group</span>&rarr;



        <span>Member</span>

      </div> -->

        </div>

        <div class="header-actions-group glass-panel d-flex gap-3 align-items-end py-2 px-3">

            {{-- Dropdowns for fast navigation --}}

            <div class="dropdown-filter-item">

                <label class="form-label small fw-bold text-muted mb-1 d-block"><i class="bi bi-signpost-2 me-1"></i>{{ $routeLabel }}</label>

                <select class="form-select select2" id="select-route" data-placeholder="Select {{ $routeLabel }}">

                    <option value=""></option>

                    @foreach($routes as $route)

                    <option value="{{ $route->id }}">{{ $route->route_name }}</option>

                    @endforeach

                </select>

            </div>

            <div class="dropdown-filter-item">

                <label class="form-label small fw-bold text-muted mb-1 d-block"><i class="bi bi-shop me-1"></i>Center</label>

                <select class="form-select select2" id="select-center" data-placeholder="Select Center">

                    <option value=""></option>

                </select>

            </div>

            <div class="dropdown-filter-item">

                <label class="form-label small fw-bold text-muted mb-1 d-block"><i class="bi bi-people me-1"></i>Group</label>

                <select class="form-select select2" id="select-group" data-placeholder="Select Group">

                    <option value=""></option>

                </select>

            </div>

            <div class="dropdown-filter-item">

                <label class="form-label small fw-bold text-muted mb-1 d-block"><i class="bi bi-person me-1"></i>Member</label>

                <select class="form-select select2" id="select-member" data-placeholder="Select Member">

                    <option value=""></option>

                </select>

            </div>



            <div class="d-flex gap-2 pb-1">

                <button class="btn btn-secondary hover-scale px-3" id="btn-view-logs" title="View Activity Logs" style="height: 38px;"><i class="bi bi-clock-history"></i></button>

            </div>

        </div>

    </div>

    {{-- 🟢 MODERN HORIZONTAL STEPPER --}}

    <div class="modern-stepper px-2 shadow-sm">

        <div class="stepper-item active" id="step-route-item" onclick="showSection('route')">

            <div class="stepper-icon"><i class="bi bi-signpost-2"></i></div>

            <div class="stepper-content"><span class="stepper-label">{{ $routeLabel }}</span><span class="stepper-subtext" id="stepper-route-val">Select {{ $routeLabel }}</span></div>

        </div>

        <div class="stepper-item pending" id="step-center-item" onclick="showSection('center')">

            <div class="stepper-icon"><i class="bi bi-shop"></i></div>

            <div class="stepper-content"><span class="stepper-label">Center</span><span class="stepper-subtext" id="stepper-center-val">Select Center</span></div>

        </div>

        <div class="stepper-item pending" id="step-group-item" onclick="showSection('group')">

            <div class="stepper-icon"><i class="bi bi-people"></i></div>

            <div class="stepper-content"><span class="stepper-label">Group</span><span class="stepper-subtext" id="stepper-group-val">Select Center first</span></div>

        </div>

        <div class="stepper-item pending" id="step-member-item" onclick="showSection('member')">

            <div class="stepper-icon"><i class="bi bi-person"></i></div>

            <div class="stepper-content"><span class="stepper-label">Member</span><span class="stepper-subtext" id="stepper-member-val">Select Group first</span></div>

        </div>

    </div>

</div>

<div class="container-fluid">

    <div id="route-section-container">

        <div class="card card-modern main-section-wrapper">

            <div class="card-body p-4">

                <div class="row g-4">

                    <!-- Left Column: Unified Field Structure Card -->

                    <div class="col-lg-5">

                        <div class="card card-modern h-100" id="step-route-card">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center mb-4">

                                    <div>

                                        <h4 class="fw-bold text-dark mb-1">{{ $routeLabel }} Information & Officers</h4>

                                    </div>

                                    <button class="btn btn-sm btn-edit-success" id="edit-route-btn"><i class="bi bi-pencil me-1"></i> Edit</button>

                                </div>



                                <div class="info-card-grid-custom mb-4">

                                    <!-- {{ $routeLabel }} Name -->

                                    <div class="info-card mb-3">

                                        <div class="info-icon-box icon-box-teal">

                                            <i class="bi bi-geo-alt"></i>

                                        </div>

                                        <div class="info-card-content">

                                            <div class="info-label">{{ $routeLabel }} Name</div>

                                            <div class="info-value text-break" id="route-name-val">-</div>

                                        </div>

                                    </div>



                                    <!-- {{ $routeLabel }} Code & Type in row -->

                                    <div class="row g-3 mb-3">

                                        <div class="col-6">

                                            <div class="info-card h-80 p-3">

                                                <div class="info-icon-box icon-box-blue" style="width: 40px; height: 40px; font-size: 1.1rem;">

                                                    <i class="bi bi-qr-code"></i>

                                                </div>

                                                <div class="info-card-content">

                                                    <div class="info-label" style="font-size: 0.6rem;">Code</div>

                                                    <div class="info-value" id="route-code-val" style="font-size: 0.9rem;">-</div>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-6">

                                            <div class="info-card h-80 p-3">

                                                <div class="info-icon-box icon-box-green" style="width: 40px; height: 40px; font-size: 1.1rem;">

                                                    <i class="bi bi-collection"></i>

                                                </div>

                                                <div class="info-card-content">

                                                    <div class="info-label" style="font-size: 0.6rem;">Collection</div>

                                                    <div class="info-value text-capitalize" id="route-collection-type-val" style="font-size: 0.9rem;">-</div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>



                                    <!-- Day & Created At -->

                                    <div class="row g-3">

                                        <div class="col-6">

                                            <div class="info-card h-80 p-3">

                                                <div class="info-icon-box icon-box-purple" style="width: 40px; height: 40px; font-size: 1.1rem;">

                                                    <i class="bi bi-calendar-event"></i>

                                                </div>

                                                <div class="info-card-content">

                                                    <div class="info-label" style="font-size: 0.6rem;">Day</div>

                                                    <div class="info-value text-capitalize" id="route-collection-day-val" style="font-size: 0.9rem;">-</div>

                                                </div>

                                            </div>

                                        </div>

                                        <div class="col-6">

                                            <div class="info-card h-80 p-3">

                                                <div class="info-icon-box icon-box-gray" style="width: 40px; height: 40px; font-size: 1.1rem;">

                                                    <i class="bi bi-calendar-plus"></i>

                                                </div>

                                                <div class="info-card-content">

                                                    <div class="info-label" style="font-size: 0.6rem;">Created</div>

                                                    <div class="info-value" id="route-created-at-val" style="font-size: 0.9rem;">-</div>

                                                </div>

                                            </div>

                                        </div>

                                    </div>

                                </div>



                                <!-- Credit Officers Section inside the same card -->

                                <div class="pt-4 border-top">

                                    <h6 class="fw-bold text-dark mb-1">Credit Officers</h6>

                                    <p class="text-muted small mb-3">Assigned to this {{ $routeLabel }}</p>



                                    <div class="d-flex gap-2 mb-4">

                                        <div class="flex-grow-1" style="min-width: 0;">

                                            <select id="officer-dropdown" class="form-select select2"

                                                data-placeholder="Select Officer">

                                                <option value=""></option>

                                            </select>

                                        </div>

                                        <button class="btn btn-edit-success btn-sm rounded-3" id="add-officer-btn">Add</button>

                                    </div>



                                    <div id="route-officers-list">

                                        <div class="text-center py-3 text-muted border rounded-3 bg-light bg-opacity-50">

                                            <span class="small">No officers assigned</span>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- Right Column: {{ \Illuminate\Support\Str::plural($routeLabel) }} DataTable -->

                    <div class="col-lg-7">

                        <div class="card card-modern h-100">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center mb-4">

                                    <div>

                                        <h4 class="fw-bold text-dark mb-1">{{ \Illuminate\Support\Str::plural($routeLabel) }} Management</h4>

                                        <p class="text-muted small mb-0">Browse and select {{ \Illuminate\Support\Str::plural($routeLabel) }}</p>

                                    </div>

                                    <button class="btn btn-primary-common hover-scale px-3" id="header-add-btn" data-bs-toggle="modal" data-bs-target="#addRouteModal" title="Add New {{ $routeLabel }}" style="height: 38px;"><i class="bi bi-plus-lg me-1"></i> Add {{ $routeLabel }}</button>

                                </div>



                                <div class="table-responsive">

                                    <table class="table table-modern align-middle w-100 mb-0" id="routes-table">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>{{ $routeLabel }} Name</th>

                                                <th>Collection Type</th>

                                                <th class="text-end">Actions</th>

                                            </tr>

                                        </thead>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- 🟢 WRAPPED CENTERS SECTION --}}



    <div id="center-section-container" style="display: none;">

        <div class="card card-modern main-section-wrapper">

            <div class="card-body p-4">

                <div class="row g-4">

                    <!-- Left Column: Unified Field Structure Card -->

                    <div class="col-lg-5">

                        <div class="card card-modern h-100" id="step-center-card">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center mb-4">

                                    <div>

                                        <h4 class="fw-bold text-dark mb-1">Center Information & Officers</h4>

                                    </div>

                                    <div class="d-flex gap-2">

                                        <button class="btn btn-sm btn-edit-success" id="edit-center-details-btn-main" data-bs-toggle="modal" data-bs-target="#addCenterModal"><i class="bi bi-pencil me-1"></i> Edit</button>

                                    </div>

                                </div>



                                <div class="info-card-grid-custom" id="step-center-details-grid">

                                    {{-- Center Name --}}

                                    <div class="info-card">

                                        <div class="d-flex align-items-center">

                                            <div class="info-icon-box icon-box-green me-3">

                                                <i class="bi bi-building"></i>

                                            </div>

                                            <div>

                                                <div class="info-label">Center Name</div>

                                                <div class="info-value fs-6 fw-bold" id="center-name-val">-</div>

                                            </div>

                                        </div>

                                    </div>



                                    {{-- Center Code/Contact --}}

                                    <div class="row g-3">

                                        <div class="col-6">

                                            <div class="info-card h-80">

                                                <div class="info-label">{{ $routeLabel }} Code</div>

                                                <div class="info-value fw-bold" id="center-code-val">-</div>

                                            </div>

                                        </div>

                                        <div class="col-6">

                                            <div class="info-card h-80">

                                                <div class="info-label">Contact</div>

                                                <div class="info-value fw-bold" id="center-contact-val">-</div>

                                            </div>

                                        </div>

                                    </div>



                                    {{-- Center Address --}}

                                    <div class="info-card">

                                        <div class="info-label">Center Address</div>

                                        <div class="info-value fw-bold" id="center-address-val">-</div>

                                    </div>

                                </div>



                                <!-- Field Officer Section inside same card -->

                                <div class="mt-4 pt-4 border-top">

                                    <div class="d-flex justify-content-between align-items-center mb-3">

                                        <h6 class="fw-bold text-dark mb-0">Field Officer In-Charge</h6>

                                        <button class="btn btn-sm btn-outline-primary rounded-pill px-3" id="change-center-officer-btn">Change</button>

                                    </div>

                                    <div class="bg-light p-3 rounded-4 d-flex align-items-center">

                                        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center text-success fw-bold shadow-sm me-3" style="width: 48px; height: 48px; font-size: 1.2rem;">

                                            <span id="center-in-charge-initials">FO</span>

                                        </div>

                                        <div>

                                            <div class="fw-bold text-dark" id="center-in-charge-val">-</div>

                                            <div class="text-muted small">Field Officer</div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- Right Column: Centers Management Table -->

                    <div class="col-lg-7">

                        <div class="card card-modern h-100">

                            <div class="card-body p-4">

                                <div class="section-header d-flex justify-content-between align-items-center mb-4">

                                    <div class="d-flex align-items-center"><i class="bi bi-building me-3 section-icon"></i>

                                        <div class="title-text">

                                            <div class="fw-bold fs-5 text-uppercase ls-1">Centers Management</div>

                                            <div class="text-muted small">Manage centers for the selected route</div>

                                        </div>

                                    </div>

                                    <button class="btn btn-primary-common" id="add-center-btn"><i class="bi bi-plus-sm me-1"></i> Add Center</button>

                                </div>

                                <div class="table-responsive">

                                    <table class="table table-modern align-middle w-100 mb-0" id="centers-table">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>Name</th>

                                                <th>Code</th>

                                                <th>Groups</th>

                                                <th>Members</th>

                                                <th class="text-end">Actions</th>

                                            </tr>

                                        </thead>

                                        <tbody id="centers-table-body">

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

    {{-- End Center Details --}}



    {{-- 🟢 WRAPPED GROUPS SECTION --}}



    <div id="group-section-container" style="display: none;">

        <div class="card card-modern main-section-wrapper">

            <div class="card-body p-4">

                <div class="row g-4">

                    <!-- Left Column: Group Details & Statistics -->

                    <div class="col-lg-5">

                        <!-- Group Details Card -->

                        <div class="card card-modern h-100" id="step-group-card">

                            <div class="card-body p-4">

                                <div class="d-flex justify-content-between align-items-center mb-4">

                                    <div>

                                        <h4 class="fw-bold text-dark mb-1">Group Information & Overview</h4>

                                    </div>

                                    <div class="d-flex gap-2">

                                        <button class="btn btn-sm btn-edit-success" id="edit-group-details-btn-main" data-bs-toggle="modal" data-bs-target="#addGroupModal"><i class="bi bi-pencil me-1"></i> Edit</button>

                                    </div>

                                </div>



                                <div class="info-card-grid-custom" id="step-group-details-grid">

                                    {{-- Group Code --}}

                                    <div class="info-card">

                                        <div class="d-flex align-items-center">

                                            <div class="info-icon-box icon-box-blue me-3">

                                                <i class="bi bi-people-fill"></i>

                                            </div>

                                            <div>

                                                <div class="info-label">Group Code</div>

                                                <div class="info-value fs-6 fw-bold" id="group-code-val">-</div>

                                            </div>

                                        </div>

                                    </div>



                                    {{-- Leader/Contact --}}

                                    <div class="row g-3">

                                        <div class="col-6">

                                            <div class="info-card h-80">

                                                <div class="info-label">Leader</div>

                                                <div class="info-value fw-bold" id="group-leader-val">-</div>

                                            </div>

                                        </div>

                                        <div class="col-6">

                                            <div class="info-card h-80">

                                                <div class="info-label">Contact</div>

                                                <div class="info-value fw-bold" id="group-contact-val">-</div>

                                            </div>

                                        </div>

                                    </div>



                                    {{-- Members/Status --}}

                                    <div class="row g-3">

                                        <div class="col-6">

                                            <div class="info-card h-80">

                                                <div class="info-label">Members</div>

                                                <div class="info-value fw-bold" id="group-members-count-val">-</div>

                                            </div>

                                        </div>

                                        <div class="col-6">

                                            <div class="info-card h-80">

                                                <div class="info-label">Status</div>

                                                <div class="info-value fw-bold text-success">Active</div>

                                            </div>

                                        </div>

                                    </div>

                                </div>



                                {{-- Financial Health Overview --}}

                                <div class="mt-4 pt-4 border-top">

                                    <h6 class="fw-bold text-dark mb-3">Financial Overview</h6>

                                    <div class="row g-3">

                                        <div class="col-6">

                                            <div class="p-3 bg-light rounded-3">

                                                <div class="text-muted small fw-bold mb-1">Return Health</div>

                                                <div class="h5 fw-bold text-success mb-0" id="group-efficiency-val">-%</div>

                                            </div>

                                        </div>

                                        <div class="col-6">

                                            <div class="p-3 bg-light rounded-3">

                                                <div class="text-muted small fw-bold mb-1">Active Loans</div>

                                                <div class="h5 fw-bold text-dark mb-0" id="group-active-loans-val">-</div>

                                            </div>

                                        </div>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>



                    <!-- Right Column: Groups Management Table -->

                    <div class="col-lg-7">

                        <div class="card card-modern h-100">

                            <div class="card-body p-4">

                                <div class="section-header d-flex justify-content-between align-items-center mb-4">

                                    <div class="d-flex align-items-center"><i class="bi bi-people-fill me-3 section-icon"></i>

                                        <div class="title-text">

                                            <div class="fw-bold fs-5 text-uppercase ls-1">Groups Management</div>

                                            <div class="text-muted small">Manage groups for the selected center</div>

                                        </div>

                                    </div>

                                    <button class="btn btn-primary-common hover-scale" id="add-group-btn-main" data-bs-toggle="modal" data-bs-target="#addGroupModal"><i class="bi bi-plus-lg me-1"></i> Add Group</button>

                                </div>

                                <div class="table-responsive">

                                    <table class="table table-modern align-middle w-100 mb-0" id="groups-table">

                                        <thead>

                                            <tr>

                                                <th>#</th>

                                                <th>Group Code</th>

                                                <th>Leader</th>

                                                <th>Members</th>

                                                <th class="text-end">Actions</th>

                                            </tr>

                                        </thead>

                                        <tbody id="groups-table-body">

                                        </tbody>

                                    </table>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



<div id="member-section-container" style="display: none;">

    <div class="card card-modern main-section-wrapper">

        <div class="card-body p-4">

            <div class="row g-4">

                <!-- Left Column: Unified Field Structure Card -->

                <div class="col-lg-5">

                    <div class="card card-modern h-100" id="step-member-card">

                        <div class="card-body p-4">

                            <div class="d-flex justify-content-between align-items-center mb-4">

                                <div>

                                    <h4 class="fw-bold text-dark mb-1">Member Personal Information</h4>

                                </div>

                                <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill small fw-bold" id="member-status-val">Active</span>

                            </div>



                            <div class="info-card-grid-custom" id="step-member-details-grid">

                                {{-- Full Name --}}

                                <div class="info-card">

                                    <div class="d-flex align-items-center">

                                        <div class="info-icon-box icon-box-blue me-3">

                                            <i class="bi bi-person"></i>

                                        </div>

                                        <div>

                                            <div class="info-label">Full Name</div>

                                            <div class="info-value fs-6 fw-bold" id="member-name-val">-</div>

                                        </div>

                                    </div>

                                </div>



                                {{-- Member Code/NIC --}}

                                <div class="row g-3">

                                    <div class="col-6">

                                        <div class="info-card h-80">

                                            <div class="info-label">Member Code</div>

                                            <div class="info-value fw-bold" id="member-code-val">-</div>

                                        </div>

                                    </div>

                                    <div class="col-6">

                                        <div class="info-card h-80">

                                            <div class="info-label">NIC</div>

                                            <div class="info-value fw-bold" id="member-nic-val">-</div>

                                        </div>

                                    </div>

                                </div>



                                {{-- Contact --}}

                                <div class="info-card">

                                    <div class="info-label">Contact</div>

                                    <div class="info-value fw-bold" id="member-contact-val">-</div>

                                </div>



                                {{-- Address --}}

                                <div class="info-card">

                                    <div class="info-label">Address</div>

                                    <div class="info-value text-wrap small" id="member-address-val">-</div>

                                </div>

                            </div>



                            <!-- Member Actions -->

                            <div class="mt-4 pt-4 border-top">

                                <h6 class="fw-bold text-dark mb-3">Quick Actions</h6>

                                <div class="row g-2">

                                    <div class="col-6">

                                        <!-- <button class="btn btn-outline-primary w-100 py-2 rounded-3 small d-flex align-items-center justify-content-center" id="edit-member-btn">

                      <i class="bi bi-pencil me-2"></i> Edit

                    </button> -->

                                    </div>

                                    <div class="col-6">

                                        <a href="#" class="btn btn-outline-info w-100 py-2 rounded-3 small d-flex align-items-center justify-content-center" id="kyc-member-btn">

                                            <i class="bi bi-person-badge me-2"></i> KYC

                                        </a>

                                    </div>

                                </div>

                            </div>

                        </div>

                    </div>

                </div>



                <!-- Right Column: Members Management Table -->

                <div class="col-lg-7">

                    <div class="card card-modern h-100">

                        <div class="card-body p-4">

                            <div class="section-header d-flex justify-content-between align-items-center mb-4">

                                <div class="d-flex align-items-center"><i class="bi bi-person-badge-fill me-3 section-icon"></i>

                                    <div class="title-text">

                                        <div class="fw-bold fs-5 text-uppercase ls-1">Members Management</div>

                                        <div class="text-muted small">Manage members for the selected group</div>

                                    </div>

                                </div>

                                <button class="btn btn-primary-common hover-scale" id="add-member-btn"><i class="bi bi-plus-lg me-1"></i> Add Member</button>

                            </div>

                            <div class="table-responsive">

                                <table class="table table-modern align-middle w-100 mb-0" id="members-table">

                                    <thead>

                                        <tr>

                                            <th>#</th>

                                            <th>Name</th>

                                            <th>NIC</th>

                                            <th>Loan</th>

                                            <th>Outstanding</th>

                                            <th class="text-end">Actions</th>

                                        </tr>

                                    </thead>

                                    <tbody id="members-table-body">

                                    </tbody>

                                </table>

                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>



<!-- Add Route Modal -->

<div class="modal fade" id="addRouteModal" tabindex="-1" aria-labelledby="addRouteModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header bg-white">

                <div>

                    <h4 class="modal-title fw-bold text-dark mb-1" id="addRouteModalLabel">Add New {{ $routeLabel }}</h4>

                    <p class="text-muted small mb-0">Create a new route for field operations</p>

                </div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

            </div>

            <div class="modal-body">

                <form action="{{ route('route.store') }}" method="POST" id="addRouteForm" class="js-confirm-submit"

                    data-confirm-title="Save Route?"

                    data-confirm-text="Are you sure you want to add this route?"

                    data-confirm-icon="question"



                    novalidate>@csrf <div class="card border border-0 bg-white p-4">

                        <h6 class="text-uppercase text-muted fw-bold mb-4 small border-bottom pb-2">{{ $routeLabel }} Information</h6>

                        <div class="row g-3">

                            {{-- Hidden Fields for Update --}}



                            <input type="hidden" name="id" id="modal-route-id"><input type="hidden" name="_method" id="modal-method" value="POST">

                            <div class="col-md-6"><label class="form-label fw-bold small text-muted">{{ $routeLabel }} Name <span class="text-danger">*</span></label><input type="text" name="route_name" id="modal-route-name" class="form-control form-control-lg bg-white shadow-sm" placeholder="e.g. Colombo Central" required></div>

                            <div class="col-md-6"><label class="form-label fw-bold small text-muted">{{ $routeLabel }} Code <span class="text-danger">*</span></label><input type="text" name="root_code" id="modal-route-code" class="form-control form-control-lg bg-white shadow-sm" placeholder="e.g. RT-001" required></div>

                            <!-- <div class="col-md-6"><label class="form-label fw-bold small">In-Charge Officer <span class="text-danger"></span></label>

                <select name="officers[]" id="modal-officer-dropdown" class="form-select select2" multiple="multiple" required data-placeholder="Select Officers">

                  <option value="" disabled>Select Officer</option>

                </select>

              </div> -->

                            <div class="col-md-6"><label class="form-label fw-bold small text-muted">Collection Type <span class="text-danger">*</span></label>

                                <select name="collection_type" id="modal-collection-type" class="form-select form-select-lg bg-white shadow-sm select2" required data-placeholder="Select Collection Type">

                                    <option value="">Select Collection Type</option>

                                    <option value="customizable">Customizable</option>

                                    <option value="fixed">Fixed</option>

                                </select>

                            </div>

                            <div class="col-md-6" id="modal-collection-date-container"><label class="form-label fw-bold small text-muted">Collection Date <span class="text-danger">*</span></label>

                                <select name="collection_date" id="modal-collection-date" class="form-select form-select-lg bg-white shadow-sm select2" data-placeholder="Select Collection Day">

                                    <option value="monday">Monday</option>

                                    <option value="tuesday">Tuesday</option>

                                    <option value="wednesday">Wednesday</option>

                                    <option value="thursday">Thursday</option>

                                    <option value="friday">Friday</option>

                                    <option value="saturday">Saturday</option>

                                    <option value="sunday">Sunday</option>

                                    <option value="first_week_monday">First Week Monday</option>

                                    <option value="first_week_tuesday">First Week Tuesday</option>

                                    <option value="first_week_wendsday">First Week Wednesday</option>

                                    <option value="first_week_thursday">First Week Thursday</option>

                                    <option value="first_week_friday">First Week Friday</option>

                                    <option value="first_week_saturday">First Week Saturday</option>

                                    <option value="first_week_sunday">First Week Sunday</option>

                                    <option value="second_week_monday">Second Week Monday</option>

                                    <option value="second_week_tuesday">Second Week Tuesday</option>

                                    <option value="second_week_wendsday">Second Week Wednesday</option>

                                    <option value="second_week_thursday">Second Week Thursday</option>

                                    <option value="second_week_friday">Second Week Friday</option>

                                    <option value="second_week_saturday">Second Week Saturday</option>

                                    <option value="second_week_sunday">Second Week Sunday</option>

                                    <option value="third_week_monday">Third Week Monday</option>

                                    <option value="third_week_tuesday">Third Week Tuesday</option>

                                    <option value="third_week_wendsday">Third Week Wednesday</option>

                                    <option value="third_week_thursday">Third Week Thursday</option>

                                    <option value="third_week_friday">Third Week Friday</option>

                                    <option value="third_week_saturday">Third Week Saturday</option>

                                    <option value="third_week_sunday">Third Week Sunday</option>

                                    <option value="fourth_week_monday">Fourth Week Monday</option>

                                    <option value="fourth_week_tuesday">Fourth Week Tuesday</option>

                                    <option value="fourth_week_wendsday">Fourth Week Wednesday</option>

                                    <option value="fourth_week_thursday">Fourth Week Thursday</option>

                                    <option value="fourth_week_friday">Fourth Week Friday</option>

                                    <option value="fourth_week_saturday">Fourth Week Saturday</option>

                                    <option value="fourth_week_sunday">Fourth Week Sunday</option>

                                </select>

                            </div>

                        </div>

                    </div>

                    <div class="d-flex justify-content-end mt-4"><button type="button" class="btn btn-light rounded-pill px-4 border me-2" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary-common rounded-pill px-5 fw-bold shadow-sm" id="modal-submit-btn"><i class="bi bi-check-lg me-2"></i>Save {{ $routeLabel }} </button></div>

                </form>

            </div>

        </div>

    </div>

</div>



<div class="modal fade" id="addCenterModal" tabindex="-1" aria-labelledby="addCenterModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="modal-header border-bottom-0 bg-white pb-3 pt-4 px-4">

                <div>

                    <h4 class="modal-title fw-bold text-dark mb-1" id="addCenterModalLabel">Add New Center</h4>

                    <p class="text-muted small mb-0">Enter the details for the center below</p>

                </div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

            </div>

            <div class="modal-body p-4">

                <form action="#" method="POST" id="addCenterForm" novalidate data-confirm-title="Save Center?" data-confirm-text="Are you sure you want to save this center?" data-confirm-icon="question">@csrf <div class="card border bg-white p-4 rounded-4 mb-4">

                        <h6 class="text-uppercase text-emerald fw-bold mb-4 small border-bottom border-emerald border-opacity-25 pb-2" style="color: var(--center-primary);">Center Information</h6>

                        <div class="row g-3"><input type="hidden" name="center_id" id="modal-center-id"><input type="hidden" name="route_id" id="modal-center-route-id"><input type="hidden" name="_method" id="modal-center-method" value="POST">

                            <div class="col-md-6"><label class="form-label fw-bold small text-muted">Center Name <span class="text-danger">*</span></label><input type="text" name="center_name" id="modal-center-name" class="form-control form-control-lg bg-white shadow-sm" placeholder="e.g. Center A" required></div>

                            <div class="col-md-6"><label class="form-label fw-bold small text-muted">Center Code <span class="text-danger">*</span></label><input type="text" name="center_code" id="modal-center-code" class="form-control form-control-lg bg-white shadow-sm" placeholder="e.g. C-001" required></div>

                            <div class="col-md-6"><label class="form-label fw-bold small text-muted">Contact No <span class="text-danger">*</span></label><input type="text" name="contact_no" id="modal-center-contact-no" class="form-control form-control-lg bg-white shadow-sm" placeholder="e.g. 0771234567" required></div>

                            <div class="col-md-6"><label class="form-label fw-bold small text-muted">Address</label><input type="text" name="address" id="modal-center-address" class="form-control form-control-lg bg-white shadow-sm" placeholder="e.g. 123 Main St"></div>

                            <div class="col-md-12"><label class="form-label fw-bold small text-muted">Center In-Charge (Customer) <span class="text-danger"></span></label>

                                <select name="center_in_charge_customer_id" id="modal-center-incharge" class="form-select select2 shadow-sm"

                                    data-ajax-url="{{ route('customers.search') }}"

                                    data-route-id-selector="#select-route"

                                    data-placeholder="Search by Name, NIC, or Code">

                                    <option value=""></option>

                                </select>

                            </div>

                            <div class="col-md-6 d-flex align-items-end"><button type="button" class="btn btn-outline-emerald w-100 py-2 fw-bold" id="btn-get-location" style="border-radius: 10px; border-color: var(--center-primary); color: var(--center-primary);"><i class="bi bi-geo-alt me-1"></i>Get Location from Map </button></div>

                            <div class="col-md-6"><label class="form-label fw-bold small text-muted">Latitude</label><input type="text" name="latitude" id="modal-center-latitude" class="form-control form-control-lg bg-white shadow-sm" placeholder="Selected Latitude" readonly></div>

                            <div class="col-md-6"><label class="form-label fw-bold small text-muted">Longitude</label><input type="text" name="longitude" id="modal-center-longitude" class="form-control form-control-lg bg-white shadow-sm" placeholder="Selected Longitude" readonly></div>

                        </div>

                    </div>

                    <div class="d-flex justify-content-end mt-4"><button type="button" class="btn btn-light rounded-pill px-4 border me-2" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn rounded-pill px-5 fw-bold shadow-sm text-white" id="modal-center-submit-btn" style="background: var(--center-primary);"><i class="bi bi-check-lg me-2"></i>Save Center </button></div>

                </form>

            </div>

        </div>

    </div>

</div>

<!-- Add Group Modal -->

<div class="modal fade" id="addGroupModal" tabindex="-1" aria-labelledby="addGroupModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">

            <div class="modal-header border-bottom-0 bg-white pb-3 pt-4 px-4">

                <div>

                    <h4 class="modal-title fw-bold text-dark mb-1" id="addGroupModalLabel">Add New Group</h4>

                    <p class="text-muted small mb-0">Manage customer groups for the center</p>

                </div><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

            </div>

            <div class="modal-body p-4">

                <form action="" method="POST" id="addGroupForm" novalidate data-confirm-title="Save Group?" data-confirm-text="Are you sure you want to save this group?" data-confirm-icon="question">@csrf <input type="hidden" name="group_id" id="modal-group-id"><input type="hidden" name="center_id" id="modal-group-center-id"><input type="hidden" name="_method" id="modal-group-method" value="POST">

                    <div class="card border bg-white p-4 rounded-4 mb-4">

                        <h6 class="text-uppercase fw-bold mb-4 small border-bottom border-violet border-opacity-25 pb-2 text-muted" style="color: var(--group-primary);">Group Information</h6>

                        <div class="row g-3">

                            <div class="col-md-6">

                                <label for="modal-group-number" class="form-label fw-bold small text-muted">Group Code <span class="text-danger">*</span></label>

                                <input type="text" class="form-control form-control-lg bg-white shadow-sm" id="modal-group-number" name="group_code" placeholder="E.g. G-001" required>

                                <div class="invalid-feedback"></div>

                            </div>

                            <div class="col-md-6">

                                <label for="modal-group-contact" class="form-label fw-bold small text-muted">Contact No <span class="text-danger">*</span></label>

                                <input type="text" class="form-control form-control-lg bg-white shadow-sm" id="modal-group-contact" name="contact_no" placeholder="E.g. 071xxxxxxx" required>

                                <div class="invalid-feedback"></div>

                            </div>

                            <div class="col-md-6">

                                <label for="modal-group-leader" class="form-label fw-bold small text-muted">Leader Name <span class="text-danger">*</span></label>

                                <select class="form-select select2 shadow-sm" id="modal-group-leader" name="leader_id" required

                                    data-ajax-url="{{ route('customers.search') }}"

                                    data-route-id-selector="#select-route"

                                    data-placeholder="Search by Name, NIC, or Code">

                                    <option value=""></option>

                                </select>

                                <div class="invalid-feedback"></div>

                            </div>

                        </div>

                    </div>

                    <div class="d-flex justify-content-end mt-4"><button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn rounded-pill px-5 fw-bold shadow-sm ms-2 text-white" id="modal-group-submit-btn" style="background: var(--group-primary);"><i class="bi bi-check-lg me-2"></i>Save Group </button></div>

                </form>

            </div>

        </div>

    </div>

</div>



@include('pages.FieldStructure.modals.add_member_modal')





<div class="modal fade" id="mapModal" tabindex="-1" aria-hidden="true" style="z-index: 1060;">

    <div class="modal-dialog modal-lg modal-dialog-centered">

        <div class="modal-content rounded-4 border-0 shadow-lg bg-white">

            <div class="modal-header border-bottom">

                <h5 class="modal-title fw-bold">Select Location</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

            </div>

            <div class="modal-body p-0">

                <div id="map-container" style="height: 400px; width: 100%;"></div>

            </div>

            <div class="modal-footer bg-white border-top"><button type="button" class="btn btn-primary-common rounded-pill px-4" id="btn-confirm-location">Confirm Location</button></div>

        </div>

    </div>

</div>



<!-- Change Center Officer Modal -->

<div class="modal fade" id="changeCenterOfficerModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg rounded-4 bg-white">

            <div class="modal-header border-bottom">

                <h5 class="modal-title fw-bold">Change Center Officer</h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

            </div>

            <form id="changeCenterOfficerForm">

                @csrf

                <div class="modal-body p-4">

                    <input type="hidden" id="change-officer-center-id" name="center_id">

                    <div class="mb-3">

                        <label class="form-label fw-bold text-muted">New Field Officer</label>

                        <select name="officer_id" id="center-officer-dropdown" class="form-select select2" required

                            data-placeholder="Select New Officer"

                            data-exclude-ids="">

                            <option value=""></option>

                        </select>

                        <div class="form-text mt-2 text-muted">Select the officer you want to put in charge of this center.</div>

                    </div>

                </div>

                <div class="modal-footer bg-white border-top rounded-bottom-4">

                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>

                    <button type="submit" class="btn btn-primary rounded-pill px-4" id="save-center-officer-btn">

                        <i class="bi bi-person-check me-2"></i> Update Officer

                    </button>

                </div>

            </form>

        </div>

    </div>

</div>



<!-- Activity Logs Modal -->

<div class="modal fade" id="activityLogsModal" tabindex="-1" aria-hidden="true">

    <div class="modal-dialog modal-xl modal-dialog-centered">

        <div class="modal-content border-0 shadow-lg rounded-4 bg-white overflow-hidden">

            <div class="modal-header border-bottom-0 pb-0">

                <h5 class="modal-title fw-bold text-primary"><i class="bi bi-clock-history me-2"></i>Activity Logs</h5>

                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>

            </div>

            <div class="modal-body p-4">

                <div class="table-responsive">

                    <table class="table table-hover align-middle w-100" id="activity-logs-table">

                        <thead class="bg-white">

                            <tr>

                                <th>Date</th>

                                <th>User</th>

                                <th>Action</th>

                                <th>Entity</th>

                                <th>Name</th>

                                <th>Details</th>

                            </tr>

                        </thead>

                        <tbody></tbody>

                    </table>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection





@section('script') <!-- Google Maps Script -->

<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap&v=weekly&loading=async" async defer></script>

<script>
    let map, marker;



    // Default to Colombo/Sri Lanka center if no previous location

    let defaultLocation = {

        lat: 7.8731,

        lng: 80.7718

    }



    function initMap() {

        // Map is initialized on modal show to handle resizing correctly

    }



    $(document).ready(function() {

        $('#btn-get-location').on('click', function() {

            $('#mapModal').modal('show');

        });



        $('#mapModal').on('shown.bs.modal', function() {



            // If map not initialized or needs resize

            if (!map) {

                map = new google.maps.Map(document.getElementById("map-container"), {

                    zoom: 8,

                    center: defaultLocation,

                });



                // Add click listener

                map.addListener("click", function(mapsMouseEvent) {

                    placeMarker(mapsMouseEvent.latLng);

                });

            }



            // PRIORITIZE DEVICE LOCATION

            // The user wants "Current Location" to always mean the computer/device location when opening the map.

            console.log('navigator location ', navigator.geolocation);



            if (navigator.geolocation) {

                console.log('Requesting geolocation...');



                navigator.geolocation.getCurrentPosition((position) => {

                        console.log('Geolocation Success:', position);



                        // SUCCESS: Device location found

                        const pos = {

                            lat: position.coords.latitude,

                            lng: position.coords.longitude,

                        }



                        ;

                        console.log('Setting map center to:', pos);

                        map.setCenter(pos);

                        map.setZoom(15);

                        placeMarker(pos);

                    }



                    ,

                    (error) => {

                        console.error('Geolocation Error:', error.code, error.message);



                        // ERROR/DENIED: Fallback to Saved Input Values

                        // error.code: 1=PERMISSION_DENIED, 2=POSITION_UNAVAILABLE, 3=TIMEOUT

                        if (error.code === 1) {

                            alert("Location access denied. Please enable location services for this site.");

                        }



                        useSavedLocationOrDefault();

                    }



                    , {

                        enableHighAccuracy: true,

                        timeout: 10000,

                        maximumAge: 0

                    });

            } else {

                console.error('Geolocation not supported by this browser.');

                // FALLBACK: Geolocation not supported

                useSavedLocationOrDefault();

            }



            function useSavedLocationOrDefault() {

                const currentLat = parseFloat($('#modal-center-latitude').val());

                const currentLng = parseFloat($('#modal-center-longitude').val());



                if (!isNaN(currentLat) && !isNaN(currentLng)) {

                    const pos = {

                        lat: currentLat,

                        lng: currentLng

                    }



                    ;

                    placeMarker(pos);

                    map.setCenter(pos);

                    map.setZoom(15);

                } else {

                    // Just default map view (Colombo)

                    map.setCenter(defaultLocation);

                    map.setZoom(8);

                }

            }

        });



        function placeMarker(latLng) {



            // Ensure latLng is a Google Maps LatLng object if it's a plain object

            if (!(latLng instanceof google.maps.LatLng)) {

                latLng = new google.maps.LatLng(latLng.lat, latLng.lng);

            }



            if (marker) {

                marker.setPosition(latLng);

            } else {

                marker = new google.maps.Marker({

                    position: latLng,

                    map: map,

                    draggable: true // Allow user to drag the marker

                });



                // Add drag end listener to update position logic if needed

                marker.addListener('dragend', function(event) {

                    // console.log('Marker dragged to:', event.latLng.lat(), event.latLng.lng());

                });

            }



            map.setCenter(latLng);

        }



        $('#btn-confirm-location').on('click', function() {

            if (marker) {

                const pos = marker.getPosition();

                $('#modal-center-latitude').val(pos.lat().toFixed(6));

                $('#modal-center-longitude').val(pos.lng().toFixed(6));

                $('#mapModal').modal('hide');

            } else {

                Swal.fire('Warning', 'Please click on the map to select a location.', 'warning');

            }

        });

    });
</script>

<script src="{{ asset('assets/vendor/apexcharts/apexcharts.min.js') }}"></script>

{{-- common.js is already handled via Vite in admin.blade.php --}}



<script>
    // --- 🟢 SHARED HELPERS: Workflow Step Control ---

    function enableStep(cardId) {

        $(cardId).removeClass('nav-card-disabled');

    }



    function disableStep(cardId) {

        $(cardId).addClass('nav-card-disabled').removeClass('active-step');

        $(cardId + ' select').val('').trigger('change');

    }



    $(document).ready(function() {
        // 🟢 Stickiness Listener
        $(window).on('scroll', function() {
            if ($(window).scrollTop() > 10) {
                $('#sticky-flow-header').addClass('is-sticky');
            } else {
                $('#sticky-flow-header').removeClass('is-sticky');
            }
        });



        // Activity Log Modal Logic

        let logsTable;

        $('#btn-view-logs').on('click', function() {

            var logsModal = new bootstrap.Modal(document.getElementById('activityLogsModal'));

            logsModal.show();



            if (!logsTable) {

                logsTable = $('#activity-logs-table').DataTable({

                    processing: true,

                    serverSide: true,

                    ajax: "{{ route('field-structure.logs') }}",

                    columns: [{

                            data: 'created_at',

                            name: 'created_at'

                        },

                        {

                            data: 'user_name',

                            name: 'user_name'

                        },

                        {

                            data: 'action',

                            name: 'action'

                        },

                        {

                            data: 'entity_type',

                            name: 'entity_type'

                        },

                        {

                            data: 'entity_name',

                            name: 'entity_name'

                        },

                        {

                            data: 'details',

                            name: 'details',

                            orderable: false,

                            searchable: false,

                            render: function(data, type, row) {

                                if (!data) return '-';

                                return '<button class="btn btn-sm btn-outline-primary js-show-log-details" type="button"><i class="bi bi-eye me-1"></i> View</button>';

                            }

                        }

                    ],

                    order: [

                        [0, 'desc']

                    ],

                    pageLength: 10,

                    responsive: true,

                    language: {

                        searchPlaceholder: "Search logs..."

                    }

                });



                // Event Listener for View Details

                $('#activity-logs-table tbody').on('click', '.js-show-log-details', function() {

                    const tr = $(this).closest('tr');

                    const row = logsTable.row(tr);

                    const data = row.data();



                    Swal.fire({

                        title: 'Activity Details',

                        html: `<div class="text-start p-3 bg-light border rounded lh-lg" style="font-size: 0.95rem;">${data.details}</div>`,

                        width: '600px',

                        confirmButtonText: 'Close',

                        confirmButtonColor: '#6c757d'

                    });

                });

            } else {

                logsTable.ajax.reload();

            }

        });





        // Initialize Common AJAX Form Submission

        // params: selector, successCallback, errorCallback

        window.handleAjaxFormSubmission('#addRouteForm', function(response) {

            // Success Callback



            if (response.id) {



                // Store in Session for Auto-Select

                const sessionData = {

                    type: 'route',

                    route_id: response.id

                }



                ;

                sessionStorage.setItem('fs_auto_select', JSON.stringify(sessionData));

                window.location.reload();

            } else {

                setTimeout(() => location.reload(), 1000);

            }

        });



        let currentRouteCenters = [];

        let currentRouteDetails = null;

        let currentSelectedCenterId = null;

        const userBranchId = "{{ session('branch_id') }}";



        // --- 🟢 Yajra DataTable Instances ---

        let centersDataTable = null;

        let groupsDataTable = null;

        let membersDataTable = null;

        let routesDataTable = null;



        function initDataTables() {



            // 0. Routes Table

            routesDataTable = $('#routes-table').DataTable({

                processing: true,

                serverSide: true,

                ajax: {

                    url: "{{ route('field-structure.routes-data') }}"

                },

                columns: [{

                        data: 'DT_RowIndex',

                        name: 'DT_RowIndex',

                        orderable: false,

                        searchable: false

                    },

                    {

                        data: 'route_name',

                        name: 'route_name'

                    },

                    {

                        data: 'collection_type',

                        name: 'collection_type'

                    },

                    {

                        data: 'action',

                        name: 'action',

                        orderable: false,

                        searchable: false,

                        className: 'text-end'

                    }

                ],

                pageLength: 10,

                dom: '<"d-flex justify-content-between align-items-center mb-3"<"d-flex"l><"d-flex"f>>rt<"d-flex justify-content-between align-items-center mt-3"ip>',

                language: {

                    search: "",

                    searchPlaceholder: "Search {{ \Illuminate\Support\Str::plural($routeLabel) }}..."

                }

            });



            // 1. Centers Table

            centersDataTable = $('#centers-table').DataTable({

                processing: true,

                serverSide: true,

                ajax: {



                    url: "{{ route('field-structure.centers-data') }}",

                    data: function(d) {

                        d.route_id = $('#select-route').val();

                    }

                },

                columns: [{

                        data: 'DT_RowIndex',

                        name: 'DT_RowIndex',

                        orderable: false,

                        searchable: false

                    },

                    {

                        data: 'center_name',

                        name: 'center_name'

                    },

                    {

                        data: 'center_code',

                        name: 'center_code'

                    },

                    {

                        data: 'groups_count',

                        name: 'groups_count',

                        orderable: false,

                        searchable: false

                    },

                    {

                        data: 'members_count',

                        name: 'members_count',

                        orderable: false,

                        searchable: false

                    },

                    {

                        data: 'action',

                        name: 'action',

                        orderable: false,

                        searchable: false,

                        className: 'text-end'

                    }



                ],

                pageLength: 10,

                dom: '<"d-flex justify-content-between align-items-center mb-3"<"d-flex"l><"d-flex"f>>rt<"d-flex justify-content-between align-items-center mt-3"ip>',

                language: {

                    search: "",

                    searchPlaceholder: "Search Centers..."

                }

            });



            // 2. Groups Table

            groupsDataTable = $('#groups-table').DataTable({



                processing: true,

                serverSide: true,

                ajax: {

                    url: "{{ route('field-structure.groups-data') }}",

                    data: function(d) {

                        d.center_id = $('#select-center').val();

                    }

                },

                columns: [{

                        data: 'DT_RowIndex',

                        name: 'DT_RowIndex',

                        orderable: false,

                        searchable: false

                    },

                    {

                        data: 'group_code',

                        name: 'group_code'

                    },

                    {

                        data: 'leader_id',

                        name: 'leader_id'

                    },

                    {

                        data: 'members',

                        name: 'members',

                        orderable: false,

                        searchable: false

                    },

                    {

                        data: 'action',

                        name: 'action',

                        orderable: false,

                        searchable: false,

                        className: 'text-end'

                    }



                ],

                pageLength: 10,

                dom: '<"d-flex justify-content-between align-items-center mb-3"<"d-flex"l><"d-flex"f>>rt<"d-flex justify-content-between align-items-center mt-3"ip>',

                language: {

                    search: "",

                    searchPlaceholder: "Search Groups..."

                }

            });



            // 3. Members Table

            membersDataTable = $('#members-table').DataTable({



                processing: true,

                serverSide: true,

                ajax: {

                    url: "{{ route('field-structure.members-data') }}",

                    data: function(d) {

                        d.group_id = $('#select-group').val();

                    }

                },

                columns: [{

                        data: 'DT_RowIndex',

                        name: 'DT_RowIndex',

                        orderable: false,

                        searchable: false

                    },

                    {

                        data: 'full_name',

                        name: 'full_name'

                    },

                    {

                        data: 'new_nic',

                        name: 'new_nic'

                    },

                    {

                        data: 'loan_amount',

                        name: 'loan_amount'

                    },

                    {

                        data: 'outstanding',

                        name: 'outstanding'

                    },

                    {

                        data: 'action',

                        name: 'action',

                        orderable: false,

                        searchable: false,

                        className: 'text-end'

                    }



                ],

                pageLength: 10,

                dom: '<"d-flex justify-content-between align-items-center mb-3"<"d-flex"l><"d-flex"f>>rt<"d-flex justify-content-between align-items-center mt-3"ip>',

                language: {

                    search: "",

                    searchPlaceholder: "Search Members..."

                }

            });

        }



        initDataTables();



        // --- 🟢 RESTORED: Auto-Selection State Helper ---

        window.isRestoring = false;



        function saveAutoSelectionState(type, data) {

            if (window.isRestoring) return;



            const state = {

                type: type,

                ...data

            }



            ;

            sessionStorage.setItem('fs_auto_select', JSON.stringify(state));

            console.log("Auto-Saved Selection State:", state);

        }





        // --- 🟢 MODERN STEPPER & SECTION NAVIGATION ---

        window.showSection = function(type) {

            console.log('Switching to section:', type);



            // 🟢 MODIFIED: Removed auto-scrolling and hide() to keep all-in-one screen experience

            $(`#${type}-section-container`).fadeIn(400);



            // Update Stepper UI

            $('.stepper-item').removeClass('active completed').addClass('pending');



            const steps = ['route', 'center', 'group', 'member'];

            const currentIndex = steps.indexOf(type);



            steps.forEach((step, index) => {

                const item = $(`#step-${step}-item`);



                if (index < currentIndex) {

                    item.removeClass('pending active').addClass('completed');

                } else if (index === currentIndex) {

                    item.removeClass('pending completed').addClass('active');

                }

            });



            // Update Breadcrumb

            $('#setup-breadcrumb span').removeClass('active');

            $(`#setup-breadcrumb span:nth-child(${currentIndex * 2 + 1})`).addClass('active');

        };



        // --- 🟢 SHARED COLLAPSE TOGGLE LOGIC ---

        function setupCollapseToggle(btnId, collapseId) {

            $(btnId).on('click', function() {

                const collapseElement = $(collapseId);

                const button = $(this);



                // Toggle the collapse

                collapseElement.collapse('toggle');



                // Toggle state for icon rotation

                button.toggleClass('collapsed');



                // Update ARIA

                const isExpanded = button.attr('aria-expanded') === 'true';

                button.attr('aria-expanded', !isExpanded);

            });



            // Ensure icon state matches collapse state on events (in case triggered elsewhere)

            $(collapseId).on('show.bs.collapse', function() {

                $(btnId).removeClass('collapsed').attr('aria-expanded', 'true');

            });



            $(collapseId).on('hide.bs.collapse', function() {

                $(btnId).addClass('collapsed').attr('aria-expanded', 'false');

            });

        }



        // Initialize Toggles

        setupCollapseToggle('#routeDetailsToggleBtn', '#routeDetailsCollapse');

        setupCollapseToggle('#centerTableCollapseBtn', '#centerTableCollapse');

        setupCollapseToggle('#groupTableCollapseBtn', '#groupTableCollapse');

        setupCollapseToggle('#memberTableCollapseBtn', '#memberTableCollapse');



        // 🟢 ROW CLIK SELECTION FOR TABLES



        // Routes Table Selection

        $('#routes-table tbody').on('click', 'tr', function() {

            const data = routesDataTable.row(this).data();

            if (data) {

                $('#routes-table tbody tr').removeClass('table-active');

                $(this).addClass('table-active');

                $('#select-route').val(data.id).trigger('change');

            }

        });



        // Centers Table Selection

        $('#centers-table tbody').on('click', 'tr', function() {

            const data = centersDataTable.row(this).data();

            if (data) {

                $('#centers-table tbody tr').removeClass('table-active');

                $(this).addClass('table-active');

                $('#select-center').val(data.id).trigger('change');

            }

        });



        // Groups Table Selection

        $('#groups-table tbody').on('click', 'tr', function() {

            const data = groupsDataTable.row(this).data();

            if (data) {

                $('#groups-table tbody tr').removeClass('table-active');

                $(this).addClass('table-active');

                $('#select-group').val(data.id).trigger('change');

            }

        });



        // Members Table Selection

        $('#members-table tbody').on('click', 'tr', function() {

            const data = membersDataTable.row(this).data();

            if (data) {

                $('#members-table tbody tr').removeClass('table-active');

                $(this).addClass('table-active');

                $('#select-member').val(data.id).trigger('change');

            }

        });



        // 🟢 MODIFIED: Removed redundant showSection and Scroll Spy logic as per user request





        // 1. Initial State: Check if Route is loaded

        const currentRouteText = $('#breadcrumb-route-name').text().trim();



        if (currentRouteText && currentRouteText !== 'Select Route') {

            setTimeout(() => {

                    $('#step-center-card').removeClass('nav-card-disabled');

                }



                , 300);

        }



        $('#select-center').on('change', function() {

            const centerId = $(this).val();

            currentSelectedCenterId = centerId; // Update global state



            // Auto-Save State

            if (centerId) {

                saveAutoSelectionState('center', {

                    route_id: $('#select-route').val(),

                    center_id: centerId

                });



                // Reload Groups Table

                groupsDataTable.ajax.reload();



                // 🟢 CASCADING VISIBILITY: Show Groups table when Center is selected

                showSection('group');

            }



            if (centerId) {

                enableStep('#step-group-card');



                // 🟢 UPDATE CENTER DETAILS UI

                const center = currentRouteCenters.find(c => c.id == centerId);



                if (center) {

                    $('#center-name-val').text(center.center_name || '-');

                    $('#center-status-val').text(center.status || 'Active');

                    $('#center-code-val').text(center.center_code || '-');

                    $('#center-contact-val').text(center.contact_no || '-');



                    // 🟢 Populate Center Officers List

                    const centerOfficersList = $('#center-officers-list');

                    centerOfficersList.empty();



                    // center.officer should now be available from the backend appends

                    let cOfficers = [];

                    let assignedCenterOfficerIds = [];



                    if (center.officer) {

                        // Similar logic to route, check if array or object

                        if (Array.isArray(center.officer)) {

                            cOfficers = center.officer;

                        } else if (center.officer.user && Array.isArray(center.officer.user)) {

                            cOfficers = center.officer.user;

                        } else {

                            cOfficers = [center.officer];

                        }

                    }



                    if (cOfficers.length > 0) {

                        cOfficers.forEach(u => {

                            const uId = u.id || u.idUser || u.id_user || center.id_officer;

                            if (uId) assignedCenterOfficerIds.push(uId);



                            const uName = u.full_name || u.name || u.first_name + ' ' + (u.last_name || '') || 'Unknown';



                            const officerHtml = `

                <div class="officer-list-card d-flex align-items-center justify-content-between p-2 mb-2 border rounded bg-white">

                  <div class="d-flex align-items-center">

                    <div class="officer-avatar me-3">${uName.charAt(0)}</div>

                    <div class="officer-info">

                      <div class="name fw-bold small">${uName}</div>

                      <div class="phone small text-muted">${u.Contact_no || u.contact_no || 'No Contact'}</div>

                    </div>

                  </div>

                  <button class="btn btn-sm btn-light text-danger border-0 rounded-circle shadow-sm" title="Remove" style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">

                    <i class="bi bi-trash"></i>

                  </button>

                </div>`;

                            centerOfficersList.append(officerHtml);

                        });

                    } else {

                        centerOfficersList.html('<span class="text-muted small">No officers assigned to this center</span>');

                    }



                    // Backend sends typo 'adress' sometimes, check both

                    $('#center-address-val').text(center.adress || center.address || '-');



                    const officerName = (center.customer && center.customer.first_name) ? center.customer.first_name + ' ' + (center.customer.last_name || '') : (center.Center_incharge || '-');

                    $('#center-in-charge-val').text(officerName);



                    // Update Center Initials

                    if (officerName && officerName !== '-') {

                        $('#center-in-charge-initials').text(officerName.substring(0, 2).toUpperCase());

                    } else {

                        $('#center-in-charge-initials').text('FO');

                    }



                    // 🟢 Set Exclude IDs for the Center Officer Dropdown (modal)

                    $('#center-officer-dropdown').attr('data-exclude-ids', assignedCenterOfficerIds.join(','));



                    const createdAt = center.created_at ? new Date(center.created_at).toLocaleDateString('en-GB', {

                        day: '2-digit',

                        month: 'long',

                        year: 'numeric'

                    }) : '-';

                    $('#center-created-at-val').text(createdAt);



                    const updatedAt = center.updated_at ? new Date(center.updated_at).toLocaleDateString('en-GB', {

                        day: '2-digit',

                        month: 'long',

                        year: 'numeric'

                    }) : '-';

                    $('#center-updated-at-val').text(updatedAt);



                    // Load Groups for this Center

                    // Reload Groups Table

                    groupsDataTable.ajax.reload();

                }



                // 🟢 CASCADING VISIBILITY & STEPPER

                $('#stepper-center-val').text(center.center_code || 'Center Selected');

                $('#step-center-details').fadeIn();

                showSection('center');



                // 🟢 LOAD GROUPS FOR DROPDOWN

                $('#select-group').empty().append('<option value=""></option>');

                $('#select-member').empty().append('<option value=""></option>');



                $.ajax({

                    url: `/load_group/${centerId}`,

                    method: 'GET',

                    success: function(response) {

                        if (response.item && response.item.length > 0) {

                            currentCenterGroups = response.item;

                            response.item.forEach(g => {

                                $('#select-group').append(new Option(g.group_code, g.id));

                            });

                        }

                    }

                });



            } else {

                disableStep('#step-group-card');

                disableStep('#step-member-card');

                $('#group-section-container').hide();

                $('#member-section-container').hide();

            }

        });



        // 3. Group Selection Change

        $('#select-group').on('change', function() {

            const groupId = $(this).val();



            // Auto-Save State

            if (groupId) {

                saveAutoSelectionState('group', {

                    route_id: $('#select-route').val(),

                    center_id: $('#select-center').val(),

                    group_id: groupId

                });



                // Reload Members Table

                membersDataTable.ajax.reload();

            }



            if (groupId) {

                // Populate Group Details Card

                const group = currentCenterGroups.find(g => g.id == groupId);



                if (group) {

                    $('#group-name-val').text(group.group_code || '-');

                    $('#group-code-val').text(group.group_code || '-');

                    $('#group-contact-val').text(group.contact_no || '-');

                    $('#group-leader-val').text(group.leader_id || '-');



                    const createdAt = group.created_at ? new Date(group.created_at).toLocaleDateString('en-GB', {

                        day: '2-digit',

                        month: 'long',

                        year: 'numeric'

                    }) : '-';

                    $('#group-created-at-val').text(createdAt);



                    const updatedAt = group.updated_at ? new Date(group.updated_at).toLocaleDateString('en-GB', {

                        day: '2-digit',

                        month: 'long',

                        year: 'numeric'

                    }) : '-';

                    $('#group-updated-at-val').text(updatedAt);

                    $('#group-members-count-val').text(group.members_count || group.members || 0);

                }



                enableStep('#step-member-card');



                // Reload Members Table

                membersDataTable.ajax.reload();

                // 🟢 CASCADING VISIBILITY & STEPPER

                $('#stepper-group-val').text(group.group_code || 'Group Selected');

                $('#step-group-details').fadeIn();

                showSection('group');



                // 🟢 LOAD MEMBERS FOR DROPDOWN

                $('#select-member').empty().append('<option value=""></option>');



                $.ajax({

                    url: `/load_group_members/${groupId}`,

                    method: 'GET',

                    success: function(response) {

                        if (response.item && response.item.length > 0) {

                            currentGroupMembers = response.item;

                            response.item.forEach(m => {

                                const mName = m.full_name || (m.first_name + ' ' + m.last_name);

                                $('#select-member').append(new Option(mName, m.id));

                            });

                        }

                    }

                });



            } else {

                disableStep('#step-member-card');

                $('#member-section-container').hide();

            }

        });



        // 4. Member Selection Change (Top Bar)

        $('#select-member').on('change', function() {

            const memberId = $(this).val();



            // Auto-Save State

            if (memberId) {

                saveAutoSelectionState('member', {

                    route_id: $('#select-route').val(),

                    center_id: $('#select-center').val(),

                    group_id: $('#select-group').val(),

                    member_id: memberId

                });

            }



            if (!memberId) {

                $('#step-member-details').hide();

                return;

            }



            const member = currentGroupMembers.find(m => m.id == memberId);



            if (member) {

                // Populate Member Details

                const fullName = member.fullname || (member.first_name + ' ' + (member.last_name || ''));

                $('#member-name-val').text(fullName);

                $('#member-code-val').text(member.customer_code || '-');

                $('#member-nic-val').text(member.new_nic || member.nic_number || '-');

                $('#member-contact-val').text(member.contact_no || member.mobile || '-');



                // Construct Address

                let address = [member.per_address_line_1, member.per_address_line_2, member.per_address_line_3, member.postal_city, member.postal_province].filter(Boolean).join(', ');

                $('#member-address-val').text(address || '-');

                $('#member-status-val').text(member.status || 'Active');



                const createdAt = member.created_at ? new Date(member.created_at).toLocaleDateString('en-GB', {

                    day: '2-digit',

                    month: 'long',

                    year: 'numeric'

                }) : '-';

                $('#member-created-at-val').text(createdAt);



                const updatedAt = member.updated_at ? new Date(member.updated_at).toLocaleDateString('en-GB', {

                    day: '2-digit',

                    month: 'long',

                    year: 'numeric'

                }) : '-';

                $('#member-updated-at-val').text(updatedAt);



                // Set Action Buttons

                $('#edit-member-btn').attr('href', `/customers/${member.id}/edit`);

                $('#kyc-member-btn').attr('onclick', `window.openKycPage(${member.id})`).attr('href', 'javascript:void(0)');



                // 🟢 CASCADING VISIBILITY & STEPPER

                $('#stepper-member-val').text(member.customer_code || 'Member Selected');

                showSection('member');

                $('#step-member-details').fadeIn();

            }

        });



        // --- END FLOW ANIMATION LOGIC ---



        // 🟢 Route Selection from Table

        $(document).on('click', '.js-select-route', function() {

            const routeId = $(this).data('id');

            const routeName = $(this).closest('tr').find('td:nth-child(2)').text();



            // Sync Top Dropdown

            $('#select-route').val(routeId).trigger('change');



            // Highlight selected row

            $('#routes-table tbody tr').removeClass('table-active');

            $(this).closest('tr').addClass('table-active');



            // Scroll to details (optional, since it's side-by-side)

            // showSection('route');

        });



        // 🟢 Route Edit from Table

        $(document).on('click', '.js-edit-route', function() {

            const routeId = $(this).data('id');



            // First select it so the details are loaded (or we can just trigger edit directly)

            // Selecting it is better for consistency

            $('#select-route').val(routeId).trigger('change');



            // Then trigger edit

            setTimeout(() => {

                $('#edit-route-btn').trigger('click');

            }, 100);

        });





        // 1. Top Chevron Dropdown Change

        $('#select-route').on('change', function() {

            const routeId = $(this).val();

            const routeName = $(this).find('option:selected').text();



            if (routeId) {

                saveAutoSelectionState('route', {

                    route_id: routeId

                });

            }



            loadRouteDetails(routeId, routeName);

        });



        // 2. Body Dropdown Change (Syncs with Top Nav)

        $('#select-route-body').on('change', function() {

            const routeId = $(this).val();

            const currentRouteId = $('#select-route').val();



            // Avoid infinite loop by checking value (Normalize null/undefined to empty string)

            if ((currentRouteId || '') != (routeId || '')) {

                $('#select-route').val(routeId).trigger('change');

            }

        });



        // Shared Logic Function

        function loadRouteDetails(routeId, routeName, preservedCenterId) {

            // Sync Body Dropdown if needed (Normalize null/undefined to empty string)

            const bodyVal = $('#select-route-body').val();



            if ((bodyVal || '') != (routeId || '')) {

                $('#select-route-body').val(routeId).trigger('change');

            }



            // Reset downstream flow

            disableStep('#step-group-card');

            disableStep('#step-member-card');

            $('#step-member-details').hide(); // Hide member details

            $('#select-center').val('');

            currentSelectedCenterId = null; // Reset selection state

            enableStep('#step-center-card');



            // 🟢 Reload Centers DataTable

            centersDataTable.ajax.reload();



            // 🟢 CASCADING VISIBILITY: Show Centers table when Route is selected

            showSection('center');





            // Fetch Route Details via AJAX

            return $.ajax({

                url: `/field-structure/route-details/${routeId}`,

                method: 'GET',

                success: function(response) {

                        if (response.success) {

                            const route = response.route;

                            currentRouteDetails = route;

                            // Update Details

                            $('#route-name-val').text(route.route_name);

                            $('#route-code-val').text(route.root_code);

                            $('#route-collection-type-val').text(route.collection_type);

                            $('#route-collection-day-val').text(route.collection_date);



                            // Update Stepper Subtext

                            $('#stepper-route-val').text(route.root_code);

                            $('#stepper-center-val').text('Select Center');

                            $('#stepper-group-val').text('Select Center first');

                            $('#stepper-member-val').text('Select Group first');



                            const createdAt = route.created_at ? new Date(route.created_at).toLocaleDateString('en-GB', {

                                day: '2-digit',

                                month: 'long',

                                year: 'numeric'

                            }) : '-';



                            const updatedAt = route.updated_at ? new Date(route.updated_at).toLocaleDateString('en-GB', {

                                day: '2-digit',

                                month: 'long',

                                year: 'numeric'

                            }) : '-';



                            $('#route-created-at-val').text(createdAt);

                            $('#route-updated-at-val').text(updatedAt);



                            // Store officer ID for Edit Modal - Deprecated or use first officer if needed

                            // $('#edit-route-btn').data('officer-id', route.id_officer); 

                            // If we need to pre-fill, we'd take the first from officers list, but the modal logic needs update if it supports multiple.

                            // For now we disable this pre-fill to prevent error.



                            const officersList = $('#route-officers-list');

                            officersList.empty();



                            let officers = [];

                            let assignedOfficerIds = [];



                            if (route.officers && Array.isArray(route.officers)) {

                                officers = route.officers;

                            } else if (route.officer) {

                                // Fallback for backward compatibility or direct object

                                officers.push(route.officer);

                            }



                            if (officers && officers.length > 0) {

                                officers.forEach(obj => {

                                    // The API returns { user: [ { ...details... } ], id: ... }

                                    // Or sometimes directly the user object if flattened (fallback)

                                    let u = obj;



                                    if (obj.user && Array.isArray(obj.user) && obj.user.length > 0) {

                                        u = obj.user[0];

                                    }



                                    // ID might be on the wrapper 'obj' (injected in backend) or on 'u'

                                    const officerId = obj.id || u.id || obj.idUser || u.idUser || obj.officer_id;

                                    if (officerId) assignedOfficerIds.push(officerId);



                                    const fullName = obj.officer_name || u.full_name || u.name || 'Unknown';

                                    const contact = u.Contact_no || u.contact_no || '';



                                    const officerHtml = `

                  <div class="officer-list-card d-flex align-items-center justify-content-between p-2 mb-2 border rounded bg-white">

                    <div class="d-flex align-items-center">

                      <div class="officer-avatar me-3">${fullName.charAt(0)}</div>

                      <div class="officer-info">

                        <div class="name fw-bold small">${fullName}</div>

                        <div class="phone small text-muted">${contact || 'No Contact'}</div>

                      </div>

                    </div>

                    <button class="btn btn-sm btn-light text-danger border-0 rounded-circle shadow-sm js-remove-route-officer"

                      data-route-id="${route.id}"

                      data-officer-id="${officerId}"

                      title="Remove"

                      style="width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;">

                      <i class="bi bi-trash"></i>

                    </button>

                  </div>`;

                                    officersList.append(officerHtml);

                                });

                            } else {

                                officersList.append('<span class="text-muted small">No officers assigned</span>');

                            }



                            // Store officer IDs on Edit button for modal population

                            const officerIds = officers.map(o => o.id || (o.user && o.user[0] ? o.user[0].id : null)).filter(Boolean);

                            $('#edit-route-btn').data('officer-ids', officerIds);



                            // --- Populate Centers Table & Top Bar Dropdown ---

                            // DO NOT CLEAR TABLE BODY - Let Yajra DataTables handle it

                            // const centersTableBody = $('#centers-table-body');

                            // centersTableBody.empty();



                            // Clear Dropdown

                            $('#select-center').empty().append('<option value=""></option>');

                            $('#select-group').empty().append('<option value=""></option>');

                            $('#select-member').empty().append('<option value=""></option>');



                            if (route.centers && route.centers.length > 0) {

                                currentRouteCenters = route.centers; // Store for selection



                                route.centers.forEach(center => {

                                    // Match JSON keys

                                    const realCenterId = center.id;

                                    const centerName = center.center_name || '-';



                                    // Populate Top Bar Dropdown

                                    $('#select-center').append(new Option(centerName, realCenterId));

                                });



                                // Preserve Center Selection if requested

                                if (typeof preservedCenterId !== 'undefined' && preservedCenterId) {



                                    // Check if the center still exists in the new list

                                    if ($('#select-center option[value="' + preservedCenterId + '"]').length > 0) {

                                        $('#select-center').val(preservedCenterId).trigger('change');

                                    }

                                }

                            }

                        }

                    }



                    ,

                error: function(err) {

                    console.error('Error fetching route details:', err);

                }

            });

        }



        function loadGroups(centerId, selectedGroupId = null) {

            return new Promise((resolve, reject) => {

                if (!centerId) {

                    resolve();

                    return;

                }



                // Ensure dropdown is set (might trigger change -> reload table)

                if ($('#select-center').val() != centerId) {

                    $('#select-center').val(centerId).trigger('change');

                } else {

                    // Force reload if value didn't change but we need to reload

                    groupsDataTable.ajax.reload();

                }



                // Wait for table to draw

                groupsDataTable.one('draw', function() {

                    if (selectedGroupId) {

                        const btn = $(`.js-select-group[data-id="${selectedGroupId}"]`);

                        if (btn.length) {

                            btn.trigger('click');

                        }

                    }

                    resolve();

                });

            });

        }



        function loadMembers(groupId, selectedMemberId = null) {

            return new Promise((resolve, reject) => {

                if (!groupId) {

                    resolve();

                    return;

                }



                if ($('#select-group').val() != groupId) {

                    $('#select-group').val(groupId).trigger('change');

                } else {

                    membersDataTable.ajax.reload();

                }



                membersDataTable.one('draw', function() {

                    if (selectedMemberId) {

                        const btn = $(`.js-select-member[data-id="${selectedMemberId}"]`);

                        if (btn.length) {

                            btn.trigger('click');

                        }

                    }

                    resolve();

                });

            });

        }



        // Add Center Button Click

        $('#add-center-btn').on('click', function() {

            // Check if route selected

            const routeId = $('#select-route').val();



            if (!routeId) {

                Swal.fire('Warning', 'Please select a route first.', 'warning');

                return;

            }



            // Reset Form

            $('#addCenterForm')[0].reset();

            $('#modal-center-route-id').val(routeId);



            // Clear Select2

            $('#modal-center-incharge').empty();



            $('#addCenterModalLabel').text('Add New Center');

            $('#modal-center-submit-btn').html('<i class="bi bi-check-lg me-2"></i> Save Center');



            // Vanilla Bootstrap 5 Modal

            const modalEl = document.getElementById('addCenterModal');

            let modal = bootstrap.Modal.getInstance(modalEl);



            if (!modal) {

                modal = new bootstrap.Modal(modalEl);

            }



            modal.show();



            // Init Select2

        });



        // Initialize Select2 when modal is shown

        $('#addCenterModal').on('shown.bs.modal', function() {

            // Handled by global initGlobalSelect2 in scripts.blade.php

        });





        // Add Officer Button Click

        $('#add-officer-btn').on('click', function(e) {

            e.preventDefault();



            const routeId = $('#select-route').val();

            const officerId = $('#officer-dropdown').val();



            if (!routeId) {

                Swal.fire('Warning', 'Please select a route first.', 'warning');

                return;

            }



            if (!officerId) {

                Swal.fire('Warning', 'Please select an officer first.', 'warning');

                return;

            }



            window.showConfirmDialog({



                title: "Assign Officer?",

                text: "Are you sure you want to assign this officer to the route?",

                icon: "question",

                confirmButtonText: "Yes, Assign",

                onConfirm: function() {

                    // Show loading state

                    const btn = $('#add-officer-btn');

                    const originalHtml = btn.html();

                    btn.html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Adding...').prop('disabled', true);



                    $.ajax({

                        url: "{{ route('field-structure.update-officer') }}", // Use route helper



                        method: 'POST',

                        data: {

                            route_id: routeId,

                            officer_id: officerId

                        }



                        ,

                        success: function(response) {

                                if (response.success) {

                                    Swal.fire({

                                        toast: true,

                                        position: 'bottom-end',

                                        icon: 'success',

                                        title: response.message,

                                        showConfirmButton: false,

                                        timer: 3000

                                    });

                                    // Refresh Data

                                    const routeName = $('#select-route option:selected').text();

                                    loadRouteDetails(routeId, routeName);

                                    //Clear dropdown

                                    $('#officer-dropdown').val('').trigger('change');

                                }

                            }



                            ,

                        error: function(xhr) {

                                let msg = 'Failed to assign officer.';



                                if (xhr.responseJSON && xhr.responseJSON.message) {

                                    msg = xhr.responseJSON.message;

                                }



                                Swal.fire('Error', msg, 'error');

                            }



                            ,

                        complete: function() {

                            btn.html(originalHtml).prop('disabled', false);

                        }

                    });

                }

            });

        });



        // Remove Route Officer Click

        $(document).on('click', '.js-remove-route-officer', function(e) {

            e.preventDefault();

            const routeId = $(this).data('route-id');

            const officerId = $(this).data('officer-id');



            window.showConfirmDialog({



                title: "Remove Officer?",

                text: "Are you sure you want to remove this officer from the route?",

                icon: "question",

                confirmButtonText: "Yes, Remove",

                confirmButtonColor: "#d33",

                onConfirm: function() {

                    $.ajax({



                        url: "{{ route('field-structure.remove-officer') }}",

                        method: 'POST',

                        data: {

                            route_id: routeId,

                            officer_id: officerId

                        }



                        ,

                        success: function(response) {

                                if (response.success) {

                                    Swal.fire({

                                        toast: true,

                                        position: 'bottom-end',

                                        icon: 'success',

                                        title: response.message,

                                        showConfirmButton: false,

                                        timer: 3000

                                    });

                                    // Refresh Data

                                    const routeName = $('#select-route option:selected').text();

                                    loadRouteDetails(routeId, routeName);

                                }

                            }



                            ,

                        error: function(xhr) {

                            let msg = 'Failed to remove officer.';



                            if (xhr.responseJSON && xhr.responseJSON.message) {

                                msg = xhr.responseJSON.message;

                            }



                            Swal.fire('Error', msg, 'error');

                        }

                    });

                }

            });

        });



        // Change Center Officer Button Click

        $('#change-center-officer-btn').on('click', function() {

            const centerId = $('#select-center').val();

            if (!centerId) {

                Swal.fire('Warning', 'Please select a center first.', 'warning');

                return;

            }



            $('#change-officer-center-id').val(centerId);

            $('#center-officer-dropdown').val(null).trigger('change');



            $('#changeCenterOfficerModal').modal('show');

        });



        // Handle Change Center Officer Form Submission

        $('#changeCenterOfficerForm').on('submit', function(e) {

            e.preventDefault();



            const formData = $(this).serialize();

            const btn = $('#save-center-officer-btn');

            const originalHtml = btn.html();



            btn.html('<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Updating...').prop('disabled', true);



            $.ajax({

                url: "{{ route('field-structure.update-center-officer') }}",

                method: 'POST',

                data: formData,

                success: function(response) {

                    if (response.success) {

                        $('#changeCenterOfficerModal').modal('hide');

                        Swal.fire({

                            toast: true,

                            position: 'bottom-end',

                            icon: 'success',

                            title: response.message,

                            showConfirmButton: false,

                            timer: 3000

                        });



                        // Refresh data

                        const routeId = $('#select-route').val();

                        const routeName = $('#select-route option:selected').text();

                        loadRouteDetails(routeId, routeName, $('#change-officer-center-id').val());

                    }

                },

                error: function(xhr) {

                    let msg = 'Failed to update center officer.';

                    if (xhr.responseJSON && xhr.responseJSON.message) {

                        msg = xhr.responseJSON.message;

                    }

                    Swal.fire('Error', msg, 'error');

                },

                complete: function() {

                    btn.html(originalHtml).prop('disabled', false);

                }

            });

        });



        $(document).on('click', '.js-select-center', function() {

            const centerId = $(this).data('id');

            const routeId = $('#select-route').val();



            saveAutoSelectionState('center', {

                route_id: routeId,

                center_id: centerId

            });



            // Simply trigger the top dropdown change, which handles everything now

            $('#select-center').val(centerId).trigger('change');



            // Scroll to details

            $('html, body').animate({

                    scrollTop: $("#center-section-container").offset().top - 100

                }



                , 500);

        });



        // -----------------------------------------

        // GROUP Logic

        // -----------------------------------------

        var currentCenterGroups = [];



        function resetGroupDetails() {

            $('#group-name-val').text('-');

            $('#group-code-val').text('-');

            $('#group-contact-val').text('-');

            $('#group-leader-val').text('-');

            $('#group-created-at-val').text('-');

            $('#group-updated-at-val').text('-');

            $('#group-members-count-val').text('-');

        }



        $(document).on('click', '.js-select-group', function() {

            const groupId = $(this).data('id');

            const routeId = $('#select-route').val();

            const centerId = $('#select-center').val();



            saveAutoSelectionState('group', {

                route_id: routeId,

                center_id: centerId,

                group_id: groupId

            });



            // Update Top Chevron for Group

            $('#select-group').val(groupId).trigger('change');

            enableStep('#step-member-card');



            // 🟢 CASCADING VISIBILITY

            $('#member-section-container').fadeIn();

        });



        // 🟢 Member Selection Click

        var currentGroupMembers = []; // Store members to access details later



        $(document).on('click', '.js-select-member', function() {

            const memberId = $(this).data('id');

            const routeId = $('#select-route').val();

            const centerId = $('#select-center').val();

            const groupId = $('#select-group').val();



            saveAutoSelectionState('member', {

                route_id: routeId,

                center_id: centerId,

                group_id: groupId,

                member_id: memberId

            });



            // Update Top Bar and trigger change to load details

            $('#select-member').val(memberId).trigger('change');



            // Scroll to details

            $('html, body').animate({

                    scrollTop: $("#step-member-details").offset().top - 100

                }



                , 500);

        });







        // Reset Modal on Close

        $('#addGroupModal').on('hidden.bs.modal', function() {

            $('#addGroupForm')[0].reset();

            $('#modal-group-id').val('');

            $('#addGroupForm').attr('action', "{{ route('customergroup.store') }}");

            $('#addGroupModalLabel').text('Add New Group');

        });



        // -----------------------------------------

        // MEMBER Logic

        // -----------------------------------------

        var currentGroupMembers = []; // Store members to access details later



        // DELETE Member Logic

        $(document).on('click', '.js-delete-member', function() {

            const memberId = $(this).data('id');

            const groupId = $('#select-group').val();



            if (!groupId) return;



            Swal.fire({

                title: 'Are you sure?',

                text: "Do you want to remove this member from the group?",

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#d33',

                cancelButtonColor: '#3085d6',

                confirmButtonText: 'Yes, remove it!'



            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({



                        url: "{{ route('group.remove-member') }}",

                        type: 'POST',

                        data: {

                            _token: "{{ csrf_token() }}",

                            group_id: groupId,

                            customer_id: memberId

                        }



                        ,

                        success: function(response) {

                                Swal.fire('Deleted!', response.message || 'Member removed.', 'success');

                                loadMembers(groupId); // Refresh list

                            }



                            ,

                        error: function(err) {

                            Swal.fire('Error', err.responseJSON?.message || 'Failed to remove member.', 'error');

                        }

                    });

                }

            });

        });

        // Trigger initial route load manually if needed, or rely on existing state

        // $('#select-route').trigger('change');



        // Sticky Glass Header Effect

        const header = document.querySelector('.sticky-flow-header');



        if (header) {

            window.addEventListener('scroll', function() {

                if (window.scrollY > 10) {

                    header.classList.add('glass-active');

                } else {

                    header.classList.remove('glass-active');

                }

            });

        }





        // Trigger first route selection on page load

        // $('.route-select-item').first().trigger('click');

        $.ajaxSetup({

            headers: {

                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')

            }

        });





        // -----------------------------------------

        // MEMBER MODAL LOGIC

        // -----------------------------------------



        // Open Add Modal

        $('#add-member-btn').on('click', function() {

            // Check if group selected

            const groupId = $('#select-group').val();



            if (!groupId) {

                Swal.fire('Warning', 'Please select a group first.', 'warning');

                return;

            }



            // Reset Form

            $('#addMemberForm')[0].reset();

            $('#modal-member-group-id').val(groupId);



            // Clear Select2

            $('#modal-member-search').empty();



            $('#addMemberModalLabel').text('Add Existing Member');

            $('#modal-member-submit-btn').html('<i class="bi bi-check-lg me-2"></i> Assign Member');



            // jQuery Bootstrap Modal

            $('#addMemberModal').modal('show');



            // Init Select2 inside Modal handled by global initGlobalSelect2 in scripts.blade.php

        });





        // Edit Member

        $(document).on('click', '.js-edit-member', function() {

            const memberId = $(this).data('id');



            // Fetch details

            $.ajax({

                url: "{{ route('customers.form-data') }}",

                data: {

                    id: memberId

                },

                success: function(res) {

                    const cust = res.customer;



                    if (cust) {

                        $('#modal-member-id').val(cust.id);

                        $('#modal-member-code').val(cust.customer_code);

                        $('#modal-member-title').val(cust.title).trigger('change'); // If select2

                        $('#modal-member-fname').val(cust.first_name);

                        $('#modal-member-lname').val(cust.last_name);

                        $('#modal-member-initials').val(cust.name_with_initials);

                        $('#modal-member-fullname').val(cust.full_name);

                        $('#modal-member-nic').val(cust.new_nic);

                        $('#modal-member-dob').val(cust.dob);

                        $('#modal-member-gender').val(cust.gender);

                        $('#modal-member-civil').val(cust.civil_status);

                        $('#modal-member-contact').val(cust.contact_no);

                        $('#modal-member-email').val(cust.email);

                        $('#modal-member-addr1').val(cust.per_address_line_1);

                        $('#modal-member-addr2').val(cust.per_address_line_2);

                        $('#modal-member-addr3').val(cust.per_address_line_3);

                        $('#modal-member-city').val(cust.postal_city);

                        $('#modal-member-province').val(cust.postal_province);



                        $('#modal-member-group-id').val($('#select-group').val());

                        $('#modal-member-route-id').val(cust.route_id);

                        $('#modal-member-method').val('PUT');

                        $('#addMemberModalLabel').text('Edit Member');

                        // Vanilla Bootstrap 5 Modal

                        // jQuery Bootstrap Modal

                        $('#addMemberModal').modal('show');

                    }

                }

            });

        });



        // Submit Assign Form

        $('#addMemberForm').on('submit', function(e) {

            e.preventDefault();

            const form = $(this);

            const url = "{{ route('customers.assign-to-group') }}";



            const btn = $('#modal-member-submit-btn');

            const originalText = btn.html();



            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Assigning...');



            $.ajax({



                url: url,

                method: 'POST',

                data: form.serialize(),

                success: function(res) {

                        // Vanilla Bootstrap 5 Modal Hide

                        // jQuery Bootstrap Modal Hide

                        $('#addMemberModal').modal('hide');

                        Swal.fire('Success', res.message, 'success');



                        // Capture Assigned Member ID from the Select2 Input

                        const assignedMemberId = $('#modal-member-search').val();

                        loadMembers($('#select-group').val(), assignedMemberId);

                    }



                    ,

                error: function(xhr) {

                        let msg = 'Failed to assign.';



                        if (xhr.responseJSON && xhr.responseJSON.message) {

                            msg = xhr.responseJSON.message;

                        }



                        Swal.fire('Error', msg, 'error');

                    }



                    ,

                complete: function() {

                    btn.prop('disabled', false).html(originalText);

                }

            });

        });



        // -----------------------------------------

        // DELETE HANDLERS

        // -----------------------------------------



        // Delete Center

        $(document).on('click', '.js-delete-center, #delete-center-details-btn', function() {

            let id = $(this).data('id');



            // If clicked from Details Button, get ID from currently selected center (dropdown)

            if (!id && this.id === 'delete-center-details-btn') {

                id = $('#select-center').val();

            }



            if (!id) {

                Swal.fire('Error', 'No center selected', 'error');

                return;

            }



            Swal.fire({

                title: 'Are you sure?',

                text: "You won't be able to revert this!",

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#d33',

                cancelButtonColor: '#3085d6',

                confirmButtonText: 'Yes, delete it!'



            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({



                        url: '/center/delete/' + id,

                        type: 'GET',

                        success: function(response) {

                                if (response.id == '0' || (response.message && response.message.includes('Cannot delete'))) {

                                    // Handle specific backend error checks (e.g. child records)

                                    Swal.fire('Cannot Delete', response.message, 'error');

                                } else {

                                    Swal.fire('Deleted!', response.message || 'Center has been deleted.', 'success');

                                    // Refresh functionality: Reload Route details

                                    const currentRouteId = $('#select-route').val();



                                    if (currentRouteId) {

                                        // Triggering change reloads the route details including the centers table

                                        $('#select-route').trigger('change');

                                        // Also hide/reset center details view if needed

                                        // Assuming there's a reset function or just hiding logic? 

                                        // For now, reload route is sufficient to refresh list. 

                                        // Ideally we should reset the "Center Details" card processing too.

                                        $('#center-name-val').text('-');

                                        // Resetting select-center might not happen automatically on route change depending on logic, 

                                        // but usually route change clears children.

                                    }

                                }

                            }



                            ,

                        error: function(err) {

                            Swal.fire('Error!', 'Failed to delete center.', 'error');

                        }

                    });

                }

            });

        });



        // Delete Route

        $(document).on('click', '#delete-route-details-btn', function() {

            const id = $('#select-route').val();



            if (!id) {

                Swal.fire('Error', 'No route selected', 'error');

                return;

            }



            Swal.fire({

                title: 'Are you sure?',

                text: "You won't be able to revert this!",

                icon: 'warning',

                showCancelButton: true,

                confirmButtonColor: '#d33',

                cancelButtonColor: '#3085d6',

                confirmButtonText: 'Yes, delete it!'



            }).then((result) => {

                if (result.isConfirmed) {

                    $.ajax({



                        url: '/route/delete/' + id,

                        type: 'GET',

                        success: function(response) {

                                if (response.success === false) {

                                    // Check consistent response format

                                    Swal.fire('Error', response.message, 'error');

                                } else {

                                    Swal.fire('Deleted!', response.message || 'Route has been deleted.', 'success').then(() => {

                                        location.reload(); // Simplest way to refresh the entire route list structure

                                    });

                                }

                            }



                            ,

                        error: function(xhr) {

                            Swal.fire('Error!', 'Failed to delete route.', 'error');

                        }

                    });

                }

            });

        });





        // Initialize Group Health Chart

        var options = {



            series: [85],

            chart: {



                height: 120,

                type: 'radialBar',

                sparkline: {

                    enabled: true

                }

            }



            ,

            plotOptions: {

                radialBar: {

                    hollow: {

                        margin: 0,

                        size: '60%',

                    }



                    ,

                    track: {

                        background: "#e7e7e7",

                        strokeWidth: '100%',

                        margin: 5, // margin is in pixels

                    }



                    ,

                    dataLabels: {

                        show: false

                    }

                }

            },

            colors: ['#20E647'],

            fill: {



                type: 'gradient',

                gradient: {

                    shade: 'dark',

                    type: 'horizontal',

                    shadeIntensity: 0.5,

                    gradientToColors: ['#87D4F9'],

                    inverseColors: true,

                    opacityFrom: 1,

                    opacityTo: 1,

                    stops: [0, 100]

                }

            },

            stroke: {

                lineCap: 'round'

            },

            labels: ['Percent'],

        };



        // chart.render();



        // Fetch Center Credit Officers

        function fetchCenterCreditOfficers(branchId) {

            if (!branchId) return;



            $.ajax({

                url: `/field-structure/get-officers/${branchId}`,

                method: 'GET',

                success: function(response) {

                        const selectors = ['#officer-dropdown', '#modal-officer-dropdown', '#center-officer-dropdown'];



                        selectors.forEach(selector => {

                            const dropdown = $(selector);

                            // Avoid re-populating if not needed or handle gracefully

                            // Ideally, preserve the placeholder

                            const defaultOption = dropdown.find('option:first').clone();

                            dropdown.empty().append(defaultOption);



                            if (response.creditOfficers && response.creditOfficers.length > 0) {

                                response.creditOfficers.forEach(officer => {

                                    const id = officer.idUser;

                                    const name = officer.full_name || 'Unknown Officer';

                                    const newOption = new Option(name, id, false, false);

                                    dropdown.append(newOption);

                                });

                                // Refresh Select2

                                dropdown.trigger('change.select2');

                            }

                        });

                    }



                    ,

                error: function(err) {

                    console.error('Failed to fetch credit officers:', err);

                }

            });

        }



        // Initial Fetch

        fetchCenterCreditOfficers(userBranchId);



        // -----------------------------------------

        // Add Route Modal Logic

        // -----------------------------------------



        // Reset form on show

        var isEditMode = false; // Flag to track mode



        // Fix Select2 width/visibility issues inside modals

        $('#addRouteModal').on('shown.bs.modal', function() {

            // Handled by global initGlobalSelect2 in scripts.blade.php

        });



        // Handle Add New Route Click

        $('[data-bs-target="#addRouteModal"]').click(function() {

            isEditMode = false;

            setupModalForCreate();

        });



        // Handle Edit Route Click

        $('#edit-route-btn').click(function(e) {

            e.preventDefault();

            // Check if route is selected

            var routeId = $('#select-route').val();



            if (!routeId) {

                Swal.fire('Warning', 'Please select a route to edit.', 'warning');

                return;

            }



            isEditMode = true;

            setupModalForEdit(routeId);

        });



        function setupModalForCreate() {

            $('#addRouteModalLabel').text('Add New Route');

            $('#modal-submit-btn').html('<i class="bi bi-check-lg me-2"></i> Save Route');

            $('#addRouteForm').attr('action', "{{ route('route.store') }}");

            $('#modal-route-id').val('');

            $('#modal-method').val('POST'); // Standard POST



            // Reset fields

            $('#addRouteForm')[0].reset();

            $('#modal-collection-type').val('customizable').trigger('change');

            $('#modal-officer-dropdown').val([]).trigger('change.select2');



            // Enable validation for route_name/code (handled by browser 'required' usually)

            // Or custom name attr changes if needed (RouteController uses 'route_name'/'root_code')

            // EDIT: Update expects 'route' and 'route_code'. Store expects 'route_name' and 'root_code'.

            // We need to change input names dynamically!

            // Input name adjustments logic removed as we now use standard names







            $('#addRouteModal').modal('show');



            // Initialize Select2 with dropdownParent to avoid z-index issues

        }



        function setupModalForEdit(routeId) {

            $('#addRouteModalLabel').text('Edit Route');

            $('#modal-submit-btn').html('<i class="bi bi-check-lg me-2"></i> Update Route');

            $('#addRouteForm').attr('action', "{{ route('route.update') }}");

            $('#modal-route-id').val(routeId);

            // Method spoofing not strictly needed if route definition is POST, but good practice if needed? 

            // Route is POST /route/update, so standard POST is fine.

            $('#modal-method').val('POST');



            // Input name adjustments for Update Controller

            // Input name adjustments logic removed as we now use standard names









            // Pre-fill Data

            // We can get data from the DOM elements populated by getRouteDetails

            var currentName = $('#route-name-val').text().trim();

            var currentCode = $('#route-code-val').text().trim();

            var currentOfficerName = $('#route-officer-val').text().trim();

            var currentCollectionDate = $('#route-collection-date-val').text().trim();



            $('#modal-route-name').val(currentName);

            $('#modal-route-code').val(currentCode);



            // Use global object to get raw value from response

            let cType = 'customizable';

            if (typeof currentRouteDetails !== 'undefined' && currentRouteDetails && currentRouteDetails.collection_type) {

                cType = currentRouteDetails.collection_type.toLowerCase();

            } else {

                // Fallback to DOM

                cType = $('#route-collection-type-val').text().trim().toLowerCase();

            }



            // Check content

            if (cType.includes('fix')) {

                $('#modal-collection-type').val('fixed').trigger('change');

            } else {

                $('#modal-collection-type').val('customizable').trigger('change');

            }

            $('#modal-collection-date').val(currentCollectionDate);



            // Store officer ID for Edit Modal - retrieved from the button data attribute

            var officerIds = $('#edit-route-btn').data('officer-ids');



            if (officerIds && Array.isArray(officerIds)) {

                $('#modal-officer-dropdown').val(officerIds).trigger('change.select2');

            } else if (officerIds) {

                // Fallback for single value

                $('#modal-officer-dropdown').val([officerIds]).trigger('change.select2');

            } else {

                $('#modal-officer-dropdown').val([]).trigger('change.select2');

            }



            $('#addRouteModal').modal('show');



            // Initialize Select2 with dropdownParent to avoid z-index issues

        }



        // -----------------------------------------

        // CENTER Logic

        // -----------------------------------------



        // 1. Add Center Click

        $('#add-center-btn').click(function() {

            var routeId = $('#select-route').val();



            if (!routeId) {

                Swal.fire('Warning', 'Please select a route first.', 'warning');

                return;

            }



            setupModalForCreateCenter(routeId);

        });



        // 2. Edit Center Click (Delegated)

        $(document).on('click', '.js-edit-center', function(e) {

            e.stopPropagation(); // Prevent row click trigger

            var centerId = $(this).data('id');

            var tr = $(this).closest('tr');

            var center = centersDataTable.row(tr).data();



            if (!center) {

                // Fallback to searching in global array

                center = currentRouteCenters.find(c => c.id == centerId);

            }



            if (center) {

                setupModalForEditCenter(center);

            } else {

                Swal.fire('Error', 'Center details not found.', 'error');

            }

        });



        function setupModalForCreateCenter(routeId) {

            $('#addCenterModalLabel').text('Add New Center');

            $('#modal-center-submit-btn').html('<i class="bi bi-check-lg me-2"></i> Save Center');

            $('#addCenterForm').attr('action', "{{ route('center.store') }}"); // Assuming route name



            $('#modal-center-id').val('');

            $('#modal-center-route-id').val(routeId);

            $('#modal-center-method').val('POST');



            // Reset fields

            $('#addCenterForm')[0].reset();

            $('#modal-center-incharge').val('').trigger('change.select2');



            $('#addCenterModal').modal('show');

        }



        function setupModalForEditCenter(center) {

            $('#addCenterModalLabel').text('Edit Center');

            $('#modal-center-submit-btn').html('<i class="bi bi-check-lg me-2"></i> Update Center');

            $('#addCenterForm').attr('action', "{{ route('center.update') }}"); // Assuming route name



            $('#modal-center-id').val(center.id);

            $('#modal-center-route-id').val(center.route_id);

            $('#modal-center-method').val('POST');



            // Populate fields

            $('#modal-center-name').val(center.center_name);

            $('#modal-center-code').val(center.center_code);

            $('#modal-center-contact-no').val(center.contact_no);

            $('#modal-center-address').val(center.adress || center.address || ''); // Handle typo

            $('#modal-center-location').val(center.Location || '');

            $('#modal-center-latitude').val(center.latitude || '');

            $('#modal-center-longitude').val(center.longitude || '');

            // Init Select2

            initCenterInChargeSelect2();



            $('#modal-center-incharge').empty(); // Clear previous options



            if (center.customer && center.center_in_charge_customer_id) {

                const cName = center.customer.first_name + ' ' + (center.customer.last_name || '');

                const newOption = new Option(cName, center.center_in_charge_customer_id, true, true);

                $('#modal-center-incharge').append(newOption).trigger('change');

            } else {

                $('#modal-center-incharge').val('').trigger('change.select2');

            }



            $('#addCenterModal').modal('show');

        }



        // Trigger Edit Modal from Center Details Card

        $('#edit-center-details-btn, #edit-center-details-btn-main').on('click', function() {

            if (currentSelectedCenterId && typeof currentRouteCenters !== 'undefined') {

                const center = currentRouteCenters.find(c => c.id == currentSelectedCenterId);



                if (center) {

                    setupModalForEditCenter(center);

                }

            } else {

                Swal.fire('Warning', 'Please select a center first.', 'warning');

            }

        });



        // Initialize Common AJAX Form Submission

        window.handleAjaxFormSubmission('#addCenterForm', function(response) {

            $('#addCenterModal').modal('hide');

            const selectedCenterId = $('#select-center').val();

            const currentRouteId = $('#select-route').val();

            const currentRouteName = $('#select-route option:selected').text();



            let targetCenterId = selectedCenterId;

            if (response.id && $('#modal-center-id').val() == '') {

                targetCenterId = response.id;

            }



            if (currentRouteId) {

                loadRouteDetails(currentRouteId, currentRouteName, targetCenterId);

            } else {

                $('#select-route').trigger('change');

            }

        }, function(xhr) {

            console.error('Center form submission failed', xhr);

        });





        // Toggle Collection Date based on Type

        $('#modal-collection-type').change(function() {

            if ($(this).val() === 'fixed') {

                $('#modal-collection-date-container').slideDown();

                $('select[name="collection_date"]').prop('required', true);

            } else {

                $('#modal-collection-date-container').slideUp();

                $('#modal-collection-date').val(''); // Clear value so it doesn't submit a hidden default

                $('select[name="collection_date"]').prop('required', false);

            }

        });





        // -----------------------------------------

        // GROUP MODAL Logic

        // -----------------------------------------



        // Add Group Click

        $('#add-group-btn, #add-group-btn-main').click(function() {

            var centerId = $('#select-center').val();



            if (!centerId) {

                Swal.fire('Warning', 'Please select a center first.', 'warning');

                return;

            }



            setupModalForCreateGroup(centerId);

        });



        // Edit Group Click

        $(document).on('click', '.js-edit-group', function(e) {

            e.stopPropagation();

            const groupId = $(this).data('id');

            const tr = $(this).closest('tr');

            let group = groupsDataTable.row(tr).data();



            if (!group) {

                group = currentCenterGroups.find(g => (g.idCustomer_Group || g.id) == groupId);

            }



            if (group) {

                setupModalForEditGroup(group);

            } else {

                Swal.fire('Error', 'Group details not found.', 'error');

            }

        });



        // Edit Group Details Button Click

        $('#edit-group-details-btn').click(function() {

            var groupId = $('#select-group').val();



            if (!groupId) {

                Swal.fire('Warning', 'Please select a group first.', 'warning');

                return;

            }



            // Find group in currentCenterGroups (Handle different ID mapping if needed)

            var group = currentCenterGroups.find(g => (g.idCustomer_Group || g.id) == groupId);



            if (group) {

                setupModalForEditGroup(group);

            } else {

                Swal.fire('Error', 'Group details not found in memory.', 'error');

            }

        });



        function setupModalForCreateGroup(centerId) {

            $('#addGroupModalLabel').text('Add New Group');

            $('#modal-group-submit-btn').html('<i class="bi bi-check-lg me-2"></i> Save Group');

            $('#addGroupForm').attr('action', "{{ route('customergroup.store') }}");



            $('#modal-group-id').val('');

            $('#modal-group-center-id').val(centerId);

            $('#modal-group-method').val('POST');



            // Reset fields

            $('#addGroupForm')[0].reset();

            $('#modal-group-leader').empty().append('<option value=""></option>').val('').trigger('change.select2');



            $('#addGroupModal').modal('show');

        }





        function setupModalForEditGroup(group) {

            $('#addGroupModalLabel').text('Edit Group');

            $('#modal-group-submit-btn').html('<i class="bi bi-check-lg me-2"></i> Update Group');

            $('#addGroupForm').attr('action', "{{ route('group.update') }}");



            $('#modal-group-id').val(group.id);

            $('#modal-group-center-id').val(group.center_id);

            $('#modal-group-method').val('POST');





            $('#modal-group-number').val(group.group_code);

            $('#modal-group-contact').val(group.contact_no);

            $('#modal-group-leader').val(group.leader_id).trigger('change.select2');



            $('#addGroupModal').modal('show');

        }



        // Handle Group Form Submission

        window.handleAjaxFormSubmission('#addGroupForm', function(response) {

            // Success Callback

            $('#addGroupModal').modal('hide');



            const routeId = $('#select-route').val();

            const centerId = $('#modal-group-center-id').val();

            const newGroupId = response.id || $('#modal-group-id').val();



            // Save state to sessionStorage before reloading so the tree re-expands

            if (routeId && centerId) {

                sessionStorage.setItem('fs_auto_select', JSON.stringify({

                    route_id: routeId,

                    center_id: centerId,

                    group_id: newGroupId,

                    type: 'group'

                }));

            }



            // Reload page to reflect group changes

            setTimeout(() => {

                window.location.reload();

            }, 1000);

        });



        // --- 🟢 AUTO-SELECT ROUTE ON LOAD ---

        // Moved to bottom to ensure listeners are ready

        // --- 🟢 RESTORE STATE FROM SESSION ---

        const autoSelectState = sessionStorage.getItem('fs_auto_select');



        if (autoSelectState) {

            try {

                const state = JSON.parse(autoSelectState);

                console.log("Restoring Auto-Select State:", state);



                window.isRestoring = true; // Block auto-save during restore



                // Do NOT clear session immediately, so it persists if user reloads again

                // sessionStorage.removeItem('fs_auto_select'); 



                if (state.route_id) {

                    $('#select-route').val(state.route_id).trigger('change');



                    loadRouteDetails(state.route_id, '', state.center_id).then(() => {

                        if (state.type === 'center') {

                            window.isRestoring = false;

                            return;

                        }



                        if (state.center_id && (state.type === 'group' || state.type === 'member')) {

                            loadGroups(state.center_id, state.group_id).then(() => {

                                if (state.type === 'group') {

                                    window.isRestoring = false;

                                    return;

                                }



                                if (state.group_id && state.type === 'member') {

                                    loadMembers(state.group_id, state.member_id).finally(() => {

                                        window.isRestoring = false;

                                    });

                                } else {

                                    window.isRestoring = false;

                                }

                            });

                        } else {

                            window.isRestoring = false;

                        }

                    });

                } else {

                    window.isRestoring = false;

                }



            } catch (e) {

                console.error("Error restoring auto-select state", e);

                window.isRestoring = false;

            }

        } else {

            // Fallback to URL param if no session state

            const urlParams = new URLSearchParams(window.location.search);

            const selectedRouteId = urlParams.get('selected_route');



            if (selectedRouteId) {

                $('#select-route').val(selectedRouteId).trigger('change');



                if ($('#select-route-body').length) {

                    $('#select-route-body').val(selectedRouteId).trigger('change');

                }



                const newUrl = new URL(window.location.href);

                newUrl.searchParams.delete('selected_route');

                window.history.replaceState({}, document.title, newUrl.toString());

            }

        }

    });
</script>

@endsection