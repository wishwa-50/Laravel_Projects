@extends('layout.admin')

@section('head')
<!-- Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<link href="/css/pages/customer.css" rel="stylesheet" />
<link href="/css/pages/field-structure.css" rel="stylesheet" />
<style>
    /* Select2 Invalid State Support */
    .form-select.is-invalid+.select2 .select2-selection {
        border-color: #dc3545;
        padding-right: 2.25rem;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5zM6 8.2a.3.3 0 000 .6.3.3 0 000-.6z'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    .form-select.is-invalid+.select2 .select2-selection:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
    }

    /* Highlight Active Section */
    .active-section {
        /* box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.25) !important; */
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
        margin-top: 0 !important;
        padding-top: 1rem;
        padding-bottom: 1rem;
        margin-left: -1.5rem;
        margin-right: -1.5rem;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
    }

    html,
    body {
        scroll-behavior: auto !important;
    }
</style>

<style>
    /* Progress Ring CSS */
    .progress-ring__circle {
        transition: stroke-dashoffset 0.35s;
        transform: rotate(-90deg);
        transform-origin: 50% 50%;
    }

    /* Sticky Sidebar & Header Fixes */
    .sticky-top-header {
        position: fixed;
        top: 0;
        left: 0;
        right: 0;
        width: 100%;
        z-index: 1020;
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        transition: all 0.3s ease;
        margin-top: 0 !important;
    }

    @media (min-width: 992px) {
        .sticky-sidebar {
            position: sticky;
            top: 120px;
            /* Offset to clear the fixed header */
            z-index: 2;
            max-height: calc(100vh - 120px);
            overflow-y: auto;
        }
    }

    /* Hide scrollbar for sidebar */
    .sticky-sidebar::-webkit-scrollbar {
        display: none;
    }

    .sticky-sidebar {
        -ms-overflow-style: none;
        /* IE and Edge */
        scrollbar-width: none;
        /* Firefox */
    }
</style>

<!-- Select2 JavaScript -->
@vite(['resources/js/app.js'])
@endsection

@section('content')
<div class="px-2 px-md-4 pb-5 pt-4 mt-1">
    <!-- Unified Sticky Header & Stepper -->
    <div id="sticky-header-container" class="sticky-top-wrapper">
        <!-- Sticky Action Bar -->
        <div id="sticky-action" class="sticky-action mb-2">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <h4 class="mb-0 fw-bold">Customer Registration
                                <span id="header_customer_code"
                                    class="badge bg-light text-primary border border-primary-subtle ms-2 fw-semibold"
                                    style="font-size: 0.75rem; vertical-align: middle; display: none;"></span>
                            </h4>
                            <small class="text-muted">
                                <span class="text-danger">*</span> Required fields. Missing information may delay
                                registration.
                            </small>
                        </div>
                        <div class="col-sm-6 text-sm-end d-flex align-items-center justify-content-sm-end gap-3">
                            <div class="form-check form-switch mb-0">
                                <input class="form-check-input" type="checkbox" id="toggleRequiredOnly">
                                <label class="form-check-label fw-bold text-secondary small" for="toggleRequiredOnly">Required Fields Only</label>
                            </div>

                            @if (isset($customer) && $customer->id)
                            <button type="button" class="btn btn-outline-primary rounded-pill px-4 fw-bold"
                                onclick="window.openKycPage({{ $customer->acc_center_cus_id }})">
                                <i class="bi bi-shield-check me-1"></i> KYC
                            </button>
                            @endif
                            <button type="submit" form="customer-form"
                                class="btn btn-primary-common rounded-pill px-4 fw-bold">
                                <i class="bi bi-check-lg me-1"></i> {{ isset($customer) ? 'Update' : 'Register' }}
                                Customer
                            </button>
                            <button type="reset" class="btn btn-light-secondary rounded-pill px-4 fw-bold btnClose"
                                onclick="resetForm()">
                                <i class="bi bi-x-lg me-1"></i> Clear
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- TOP HORIZONTAL STEPPER -->
        <!-- <div class="sticky-stepper-container">
                <div class="modern-stepper px-2 shadow-sm d-flex justify-content-between align-items-center gap-2 p-3 bg-white">
                    <div class="stepper-item active" id="step-basic" onclick="scrollToSection('section-basic')">
                        <div class="stepper-icon"><i class="bi bi-person-badge"></i></div>
                        <div class="stepper-content">
                            <span class="stepper-label text-nowrap">Basic Info</span>
                            <span class="stepper-subtext">Step 1</span>
                        </div>
                    </div>

                    <div class="stepper-item pending" id="step-address" onclick="scrollToSection('section-address')">
                        <div class="stepper-icon"><i class="bi bi-geo-alt"></i></div>
                        <div class="stepper-content">
                            <span class="stepper-label text-nowrap">Address</span>
                            <span class="stepper-subtext">Step 2</span>
                        </div>
                    </div>

                    <div class="stepper-item pending" id="step-documents" onclick="scrollToSection('section-documents')">
                        <div class="stepper-icon"><i class="bi bi-file-earmark-text"></i></div>
                        <div class="stepper-content">
                            <span class="stepper-label text-nowrap">Documents</span>
                            <span class="stepper-subtext">Step 3</span>
                        </div>
                    </div>

                    <div class="stepper-item pending" id="step-bank" onclick="scrollToSection('section-bank')">
                        <div class="stepper-icon"><i class="bi bi-bank"></i></div>
                        <div class="stepper-content">
                            <span class="stepper-label text-nowrap">Bank Details</span>
                            <span class="stepper-subtext">Step 4</span>
                        </div>
                    </div>

                    <div class="stepper-item pending" id="step-occupation" onclick="scrollToSection('section-occupation')">
                        <div class="stepper-icon"><i class="bi bi-briefcase"></i></div>
                        <div class="stepper-content">
                            <span class="stepper-label text-nowrap">Occupation</span>
                            <span class="stepper-subtext">Step 5</span>
                        </div>
                    </div>
                </div>
            </div> -->
    </div>

    <!-- Main Grid for Form Content -->
    <form id="customer-form" method="POST"
        action="{{ isset($customer) ? route('customers.update', $customer->id) : route('customers.store') }}"
        enctype="multipart/form-data" class="js-confirm-submit" data-ajax="true" data-title="Submit Registration?"
        data-text="Are you sure you want to register this customer?" data-icon="warning"
        data-confirm-btn-text="Yes, Save Details" data-confirm-icon="question">
        @csrf
        @if (isset($customer))
        @method('PUT')
        <input type="hidden" id="customer_id" value="{{ $customer->id }}">
        @endif

        <div class="row g-4">
            <!-- Left Column: Primary Identity & Location -->
            <div class="col-lg-8">
                {{-- IDENTITY & PROFILE --}}
                <div class="card-modern mb-4" id="section-basic">
                    <div class="card-body p-4">
                        <div class="section-header d-flex justify-content-between align-items-center mb-4">
                            <div class="text-uppercase fw-bold text-secondary"><i
                                    class="bi bi-person-lines-fill me-2"></i> Profile & Identity</div>
                            <small class="text-muted fw-normal bg-light px-3 py-1 rounded-pill"><span
                                    class="text-danger">*</span> Required</small>
                        </div>

                        <div class="row align-items-center mb-5">
                            <div class="col-md-3 text-center">
                                <div class="profile-hero-container position-relative d-inline-block p-1 rounded-circle mb-3"
                                    style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <div class="profile-avatar-wrapper shadow position-relative rounded-circle overflow-hidden bg-white d-flex align-items-center justify-content-center mx-auto"
                                        style="width: 120px; height: 120px; border: 3px solid #fff; cursor: pointer;"
                                        onclick="openImageSelectionModal()">
                                        <img id="profile-preview"
                                            src="https://ui-avatars.com/api/?name=New+Customer&background=f1f5f9&color=64748b&size=120&font-size=0.35&bold=true"
                                            alt="Profile" class="img-fluid w-100 h-100" style="object-fit: cover;">
                                        <div
                                            class="profile-overlay position-absolute top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center bg-dark bg-opacity-50 opacity-0 hover-opacity-100 transition-all">
                                            <i class="bi bi-camera-fill text-white fs-4"></i>
                                        </div>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-sm btn-outline-primary rounded-pill px-3 mt-1"
                                    onclick="openImageSelectionModal()">
                                    <i class="bi bi-camera me-1"></i> Upload Photo
                                </button>
                                <input type="file" id="customer_photo" name="customer_photo" class="d-none">
                                <input type="file" id="hidden_file_upload" accept="image/*" class="d-none"
                                    onchange="previewProfileImage(this)">
                                <input type="file" id="hidden_camera_upload" accept="image/*"
                                    capture="environment" class="d-none" onchange="previewProfileImage(this)">
                            </div>
                            <div class="col-md-9">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label for="title" class="form-label-modern">Title <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select select2" id="title" name="title" required>
                                            <option value="" selected disabled>Select</option>
                                            <option
                                                {{ isset($customer) && $customer->title == 'Mr' ? 'selected' : '' }}>Mr
                                            </option>
                                            <option
                                                {{ isset($customer) && $customer->title == 'Ms.' ? 'selected' : '' }}>
                                                Ms.</option>
                                            <option
                                                {{ isset($customer) && $customer->title == 'Mrs' ? 'selected' : '' }}>
                                                Mrs</option>
                                            <option
                                                {{ isset($customer) && $customer->title == 'Dr' ? 'selected' : '' }}>Dr
                                            </option>
                                            <option
                                                {{ isset($customer) && $customer->title == 'Rev' ? 'selected' : '' }}>
                                                Rev</option>
                                        </select>
                                    </div>
                                    <div class="col-md-9">
                                        <label for="full_name" class="form-label-modern">Full Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="full_name" name="full_name" class="form-control"
                                            placeholder="Full Name" value="{{ $customer->full_name ?? '' }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="first_name" class="form-label-modern">First Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="first_name" name="first_name" class="form-control"
                                            placeholder="First Name" value="{{ $customer->first_name ?? '' }}" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="last_name" class="form-label-modern">Last Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="last_name" name="last_name" class="form-control"
                                            placeholder="Last Name" value="{{ $customer->last_name ?? '' }}" required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="name_with_initials" class="form-label-modern">Name with Initials <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="name_with_initials" name="name_with_initials"
                                    class="form-control" placeholder="Name with Initials"
                                    value="{{ $customer->name_with_initials ?? '' }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="new_nic" class="form-label-modern">NIC Number <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="new_nic" name="new_nic" class="form-control"
                                    oninput="validateNIC(this)" maxlength="12" placeholder="NIC Number"
                                    value="{{ $customer->new_nic ?? '' }}" required>
                            </div>
                            <div class="col-md-4">
                                <label for="dob" class="form-label-modern">Date of Birth <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="dob" name="dob"
                                    class="form-control flatpickr-input" placeholder="YYYY-MM-DD"
                                    value="{{ $customer->dob ?? '' }}" required>
                            </div>
                            <div class="col-md-2">
                                <label for="gender" class="form-label-modern">Gender <span
                                        class="text-danger">*</span></label>
                                <select class="form-select select2" id="gender" name="gender" required>
                                    <option value="">Select</option>
                                    <option value="Male"
                                        {{ isset($customer) && $customer->gender == 'Male' ? 'selected' : '' }}>Male
                                    </option>
                                    <option value="Female"
                                        {{ isset($customer) && $customer->gender == 'Female' ? 'selected' : '' }}>
                                        Female</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="civil_status" class="form-label-modern">Status <span
                                        class="text-danger">*</span></label>
                                <select class="form-select select2" id="civil_status" name="civil_status" required>
                                    <option value="" selected disabled>Select</option>
                                    <option
                                        {{ isset($customer) && $customer->civil_status == 'Married' ? 'selected' : '' }}>
                                        Married</option>
                                    <option
                                        {{ isset($customer) && $customer->civil_status == 'Single' ? 'selected' : '' }}>
                                        Single</option>
                                    <option
                                        {{ isset($customer) && $customer->civil_status == 'Seperated' ? 'selected' : '' }}>
                                        Seperated</option>
                                    <option
                                        {{ isset($customer) && $customer->civil_status == 'Divorced' ? 'selected' : '' }}>
                                        Divorced</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ADDRESS & LOCATION --}}
                <div class="card-modern mb-4" id="section-address">
                    <div class="card-body p-4">
                        <div class="section-header text-uppercase fw-bold text-secondary mb-4">
                            <i class="bi bi-geo-alt-fill me-2"></i> Address & Location
                        </div>

                        <div class="row g-4">
                            <div class="col-12">
                                <label class="form-label-modern">Permanent Address <span
                                        class="text-danger">*</span></label>
                                <div class="row g-2">
                                    <div class="col-md-4"><input type="text" id="per_address_line_1"
                                            name="per_address_line_1" class="form-control" placeholder="Line 1"
                                            value="{{ $customer->per_address_line_1 ?? '' }}" required></div>
                                    <div class="col-md-4"><input type="text" id="per_address_line_2"
                                            name="per_address_line_2" class="form-control" placeholder="Line 2"
                                            value="{{ $customer->per_address_line_2 ?? '' }}" required></div>
                                    <div class="col-md-4"><input type="text" id="per_address_line_3"
                                            name="per_address_line_3" class="form-control" placeholder="Line 3"
                                            value="{{ $customer->per_address_line_3 ?? '' }}" required></div>
                                </div>
                            </div>

                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label-modern">Postal Address</label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="same_as_permanent">
                                        <label class="form-check-label small" for="same_as_permanent">Same as
                                            Permanent</label>
                                    </div>
                                </div>
                                <div class="row g-2 mb-3">
                                    <div class="col-md-4"><input type="text" id="postal_address_line_1"
                                            name="postal_address_line_1" class="form-control" placeholder="Line 1"
                                            value="{{ $customer->postal_address_line_1 ?? '' }}"></div>
                                    <div class="col-md-4"><input type="text" id="postal_address_line_2"
                                            name="postal_address_line_2" class="form-control" placeholder="Line 2"
                                            value="{{ $customer->postal_address_line_2 ?? '' }}"></div>
                                    <div class="col-md-4"><input type="text" id="postal_address_line_3"
                                            name="postal_address_line_3" class="form-control" placeholder="Line 3"
                                            value="{{ $customer->postal_address_line_3 ?? '' }}"></div>
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label for="postal_province" class="form-label-modern">Province <span class="text-danger">*</span></label>
                                        <select id="postal_province" name="postal_province" class="form-select" required>
                                            <option value="">Select Province</option>
                                            @if (isset($provinces) && count($provinces) > 0)
                                            @foreach ($provinces as $p)
                                            <option value="{{ $p['id'] }}"
                                                {{ isset($customer) && $customer->postal_province == $p['id'] ? 'selected' : '' }}>
                                                {{ $p['name_en'] }}
                                            </option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label for="postal_city" class="form-label-modern">City <span
                                                class="text-danger">*</span></label>
                                        <select id="postal_city" name="postal_city" class="form-select" required>
                                            <option value="">Select City / Town</option>
                                            @if (isset($cities) && count($cities) > 0)
                                            @foreach ($cities as $city)
                                            <option value="{{ $city['id'] }}"
                                                {{ isset($customer) && $customer->postal_city == $city['id'] ? 'selected' : '' }}>
                                                {{ $city['name_en'] }}
                                            </option>
                                            @endforeach
                                            @endif
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Column: System & Supplemental Info -->
            <div class="col-lg-4">
                {{-- SYSTEM INFORMATION --}}
                <div class="card-modern shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="text-uppercase fw-bold text-secondary mb-3" style="font-size: 0.85rem;"><i
                                class="bi bi-cpu-fill me-2"></i> System Context</div>
                        <div class="mb-4 p-3 bg-light rounded-3">
                            <label for="customer_code" class="form-label-modern text-primary small">Customer
                                ID</label>
                            <input type="text" id="customer_code" name="customer_code"
                                class="form-control border-0 bg-transparent fw-bold fs-5 p-0"
                                placeholder="Generating..." readonly value="{{ $customer->customer_code ?? '' }}">
                            <div id="customer_code_container">
                                <label id="formatted_num_use" hidden></label>
                                <label id="formatted_num" style="color: red; display: none;"></label>
                            </div>
                        </div>
                        <!-- <div class="mb-4">
                            <label for="route" class="form-label-modern">{{ $routeLabel }} <span class="text-danger">*</span></label>
                            <select class="form-select select2" id="route" name="route_id" data-placeholder="Select {{ $routeLabel }}" required>
                                <option value="" selected disabled>Select {{ $routeLabel }}</option>
                                @if (isset($routes) && count($routes) > 0)
                                @foreach ($routes as $route)
                                <option value="{{ $route->id }}"
                                    {{ isset($customer) && $customer->route_id == $route->id ? 'selected' : '' }}>
                                    {{ $route->route_name }} ({{ $route->root_code }})
                                </option>
                                @endforeach
                                @endif
                            </select>
                        </div>

                        <div id="center-wrapper" style="display: none;">
                            <div class="mb-4">
                                <label for="center_id" class="form-label-modern">Center<span
                                        class="text-danger">*</span></label>
                                <select class="form-select select2" id="center_id" name="center_id" data-placeholder="Select Center" required>
                                    <option value="" selected disabled>Select Center</option>
                                </select>
                            </div>
                        </div>

                        <div id="group-wrapper" style="display: none;">
                            <div class="mb-0">
                                <label for="group_id" class="form-label-modern">Group<span
                                        class="text-danger">*</span></label>
                                <select class="form-select select2" id="group_id" name="group_id" data-placeholder="Select Group" required>
                                    <option value="" selected disabled>Select Group</option>
                                </select>
                            </div>
                        </div> -->
                    </div>
                </div>

                {{-- CONTACT DETAILS --}}
                <div class="card-modern shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="text-uppercase fw-bold text-secondary mb-3" style="font-size: 0.85rem;"><i
                                class="bi bi-telephone-fill me-2"></i> Contact Info</div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="contact_no_01" class="form-label-modern">Mobile Primary <span
                                        class="text-danger">*</span></label>
                                <input type="tel" id="contact_no_01" name="contact_no_01" class="form-control"
                                    oninput="validateMobileNumber(this)" maxlength="10" placeholder="07XXXXXXXX"
                                    value="{{ $customer->contact_no_01 ?? '' }}" required>
                            </div>
                            <div class="col-12">
                                <label for="contact_no_02" class="form-label-modern">Mobile Secondary</label>
                                <input type="tel" id="contact_no_02" name="contact_no_02" class="form-control"
                                    oninput="validateMobileNumber(this)" maxlength="10" placeholder="07XXXXXXXX"
                                    value="{{ $customer->contact_no_02 ?? '' }}">
                            </div>
                            <div class="col-12">
                                <label for="lan_number" class="form-label-modern">Landline</label>
                                <input type="tel" id="lan_number" name="lan_number" class="form-control"
                                    onkeypress="validateContactNumber(event)" placeholder="0XXXXXXXXX"
                                    value="{{ $customer->lan_number ?? '' }}">
                            </div>
                            <div class="col-12">
                                <label for="email" class="form-label-modern">Email Address</label>
                                <input type="email" id="email" name="email" class="form-control"
                                    placeholder="example@email.com" value="{{ $customer->email ?? '' }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- NOTES --}}
                <div class="card-modern shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="text-uppercase fw-bold text-secondary mb-3" style="font-size: 0.85rem;"><i
                                class="bi bi-chat-left-text-fill me-2"></i> Remarks</div>
                        <textarea class="form-control" placeholder="Enter any specific notes about this customer..." id="note"
                            name="note" style="min-height: 100px;">{{ $customer->note ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Top Row (Identity & System) -->

        {{-- PROFESSION & INCOME --}}
        <div class="card-modern mb-4" id="section-occupation">
            <div class="card-body p-4">
                <div class="section-header text-uppercase fw-bold text-secondary mb-4">
                    <i class="bi bi-briefcase-fill me-2"></i> Professional Profile
                </div>

                <div class="bg-light p-4 rounded-4 mb-4 border border-light shadow-sm">
                    <h6 class="fw-bold mb-3 text-dark small text-uppercase opacity-75">Add New Engagement</h6>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="occu_type" class="form-label-modern">Engagement Type</label>
                            <select id="occu_type" class="form-select border-0 shadow-sm">
                                <option value="Job" selected>Job / Employment</option>
                                <option value="Own Business">Business Ownership</option>
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label for="occu_designation" class="form-label-modern">Position / Designation</label>
                            <input type="text" id="occu_designation" class="form-control border-0 shadow-sm"
                                placeholder="e.g. Senior Project Manager">
                        </div>
                        <div class="col-md-4">
                            <label for="occu_income" class="form-label-modern">Net Monthly Income</label>
                            <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                <span class="input-group-text border-0 bg-white">Rs.</span>
                                <input type="number" step="0.01" id="occu_income" class="form-control border-0"
                                    placeholder="0.00">
                            </div>
                        </div>

                        <div class="col-12 business-only" style="display: none;">
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label-modern">Business Registration</label>
                                    <input type="text" id="occu_br_no" class="form-control border-0 shadow-sm"
                                        placeholder="BR Number">
                                </div>
                                <div class="col-md-8">
                                    <label class="form-label-modern">Business Premises Address</label>
                                    <div class="d-flex gap-2">
                                        <input type="text" id="occu_address_01" class="form-control border-0 shadow-sm"
                                            placeholder="Ste/Building">
                                        <input type="text" id="occu_address_02" class="form-control border-0 shadow-sm"
                                            placeholder="Street Name">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label-modern">Start Date</label>
                            <input type="text" id="occu_from" class="form-control border-0 shadow-sm flatpickr-input"
                                placeholder="Commencement">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label-modern">End Date (If Applicable)</label>
                            <input type="text" id="occu_to" class="form-control border-0 shadow-sm flatpickr-input"
                                placeholder="Present">
                        </div>
                        <div class="col-md-6 d-flex align-items-end">
                            <button type="button" class="btn btn-primary-common w-100 fw-bold py-2 rounded-3 shadow-sm"
                                id="addOccupationBtn">
                                <i class="bi bi-plus-lg me-2"></i> Add Professional Context
                            </button>
                        </div>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="occupation_table">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-3">Type</th>
                                <th>Designation</th>
                                <th class="text-end">Income</th>
                                <th>Period</th>
                                <th class="text-center pe-3">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="border-top-0">
                            @foreach ($customer->merged_occupations ?? [] as $index => $occu)
                            <tr data-index="{{ $index }}"
                                class="{{ isset($occu->is_external) && $occu->is_external ? 'table-info-subtle' : '' }}">
                                <td class="ps-3">
                                    <span
                                        class="badge bg-white shadow-sm text-primary border px-3 py-2 rounded-pill">{{ $occu->type }}</span>
                                    @if (!(isset($occu->is_external) && $occu->is_external))
                                    <input type="hidden" name="occupations[{{ $index }}][type]"
                                        value="{{ $occu->type }}">
                                    <input type="hidden" name="occupations[{{ $index }}][br_no]"
                                        value="{{ $occu?->br_no }}">
                                    <input type="hidden"
                                        name="occupations[{{ $index }}][business_address_01]"
                                        value="{{ $occu->business_address_01 }}">
                                    <input type="hidden"
                                        name="occupations[{{ $index }}][business_address_02]"
                                        value="{{ $occu->business_address_02 }}">
                                    <input type="hidden"
                                        name="occupations[{{ $index }}][business_address_03]"
                                        value="{{ $occu->business_address_03 }}">
                                    <input type="hidden" name="occupations[{{ $index }}][contact_no]"
                                        value="{{ $occu->contact_no }}">
                                    <input type="hidden" name="occupations[{{ $index }}][email]"
                                        value="{{ $occu->email }}">
                                    <input type="hidden" name="occupations[{{ $index }}][longitude]"
                                        value="{{ $occu->longitude }}">
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $occu->designation }}</div>
                                    @if (isset($occu->br_no) && $occu->br_no)
                                    <small class="text-muted d-block">BR: {{ $occu->br_no }}</small>
                                    @endif
                                    @if (!(isset($occu->is_external) && $occu->is_external))
                                    <input type="hidden" name="occupations[{{ $index }}][designation]"
                                        value="{{ $occu->designation }}">
                                    @endif
                                </td>
                                <td class="text-end fw-bold text-primary">
                                    Rs. {{ number_format($occu->monthly_salary_income, 2) }}
                                    @if (!(isset($occu->is_external) && $occu->is_external))
                                    <input type="hidden"
                                        name="occupations[{{ $index }}][monthly_salary_income]"
                                        value="{{ $occu->monthly_salary_income }}">
                                    @endif
                                </td>
                                <td>
                                    <span class="text-muted small">{{ $occu->from_date }}</span> <i
                                        class="bi bi-arrow-right mx-1 small opacity-50"></i> <span
                                        class="text-muted small">{{ $occu->to_date ?: 'Present' }}</span>
                                    @if (!(isset($occu->is_external) && $occu->is_external))
                                    <input type="hidden" name="occupations[{{ $index }}][from_date]"
                                        value="{{ $occu->from_date }}">
                                    <input type="hidden" name="occupations[{{ $index }}][to_date]"
                                        value="{{ $occu->to_date }}">
                                    @endif
                                </td>
                                <td class="text-center pe-3">
                                    <button type="button"
                                        class="btn btn-icon btn-light-danger remove-occu-btn rounded-circle"><i
                                            class="bi bi-trash"></i></button>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row g-4 mb-5">
            {{-- VERIFICATION DOCUMENTS --}}
            <div class="col-md-6">
                <div class="card-modern shadow-sm border-0 rounded-4 h-100" id="section-documents">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="text-uppercase fw-bold text-secondary mb-4 d-flex align-items-center"
                            style="font-size: 0.85rem;">
                            <div class="bg-primary-subtle p-2 rounded-circle me-3">
                                <i class="bi bi-file-earmark-check-fill text-primary"></i>
                            </div>
                            Verification Documents
                        </div>

                        <div class="bg-light p-3 rounded-4 mb-4 border border-light">
                            <label class="form-label-modern small mb-2 opacity-75">Select Document Category</label>
                            <select class="form-select mb-3 border-0 shadow-sm" id="document_type_select">
                                <option value="" selected disabled>Choose Document...</option>
                                @foreach ($documentTypes ?? [] as $type)
                                @php
                                $val = is_object($type)
                                ? $type->category ?? ''
                                : (is_array($type)
                                ? $type['description'] ?? ''
                                : $type);
                                $isRequired =
                                is_object($type) &&
                                isset($type->required_status) &&
                                $type->required_status == 1;
                                @endphp
                                <option value="{{ $val }}" data-required="{{ $isRequired ? '1' : '0' }}">
                                    {{ $val }}{{ $isRequired ? ' *' : '' }}
                                </option>
                                @endforeach
                            </select>

                            <div id="document_upload_container" class="mt-2" style="display: none;">
                                <div class="d-flex align-items-center gap-2">
                                    <div class="flex-grow-1 position-relative">
                                        <input type="file" id="dynamic_doc_file" class="form-control border-0 shadow-sm"
                                            accept="image/*,application/pdf">
                                    </div>
                                    <button type="button" class="btn btn-outline-secondary border-0 bg-white shadow-sm p-2"
                                        onclick="triggerDynamicCamera()"><i class="bi bi-camera fs-5"></i></button>
                                    <button type="button" class="btn btn-primary-common shadow-sm p-2 px-3"
                                        onclick="addDocumentToList()"><i class="bi bi-plus-lg"></i></button>
                                </div>
                            </div>
                        </div>

                        <div class="flex-grow-1 overflow-auto" style="max-height: 250px;">
                            <table class="table table-sm align-middle mb-0" id="documenttable">
                                <tbody class="border-top-0">
                                    @foreach ($customer->merged_documents ?? [] as $index => $doc)
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <i class="bi bi-file-earmark-pdf text-danger me-2 fs-5"></i>
                                                <span class="small fw-semibold">{{ $doc->name }}</span>
                                            </div>
                                            @if (!(isset($doc->is_external) && $doc->is_external))
                                            <input type="hidden" name="customerDocuments[{{ $index }}][name]"
                                                value="{{ $doc->name }}">
                                            @endif
                                        </td>
                                        <td class="text-end pe-0">
                                            <div class="d-flex gap-1 justify-content-end">
                                                <a href="{{ $doc->url }}" target="_blank"
                                                    class="btn btn-icon btn-sm btn-light-primary rounded-circle"><i
                                                        class="bi bi-eye"></i></a>
                                                <button type="button"
                                                    class="btn btn-icon btn-sm btn-light-danger rounded-circle"
                                                    onclick="$(this).closest('tr').remove()"><i
                                                        class="bi bi-trash"></i></button>
                                            </div>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- BANKING & FINANCE --}}
            <div class="col-md-6">
                <div class="card-modern shadow-sm border-0 rounded-4 h-100" id="section-bank">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="text-uppercase fw-bold text-secondary mb-4 d-flex align-items-center"
                            style="font-size: 0.85rem;">
                            <div class="bg-indigo-subtle p-2 rounded-circle me-3">
                                <i class="bi bi-bank2 text-indigo"></i>
                            </div>
                            Banking Accounts
                        </div>

                        <div class="bg-light p-3 rounded-4 mb-4 border border-light">
                            <div class="row g-2">
                                <div class="col-12">
                                    <select id="bank_name" class="form-select select2 border-0 shadow-sm">
                                        <option value="">Choose Institution...</option>
                                        @foreach ($banks ?? [] as $b)
                                        <option value="{{ $b['code'] }}">{{ $b['name'] }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-7"><input type="number" id="account_number"
                                        class="form-control border-0 shadow-sm" placeholder="Account Number"></div>
                                <div class="col-md-5">
                                    <select id="branch" class="form-select border-0 shadow-sm" disabled>
                                        <option value="">Select Branch</option>
                                    </select>
                                </div>
                                <div class="col-12">
                                    <div class="d-flex gap-2">
                                        <input type="hidden" id="bank_code">
                                        <input type="text" id="account_name" class="form-control border-0 shadow-sm"
                                            placeholder="Beneficiary Account Name">
                                        <button type="button" class="btn btn-primary-common shadow-sm px-3"
                                            id="addBankBtn"><i class="bi bi-plus-lg"></i></button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="flex-grow-1 overflow-auto" style="max-height: 250px;">
                            <table class="table table-sm align-middle mb-0" id="bank_table">
                                <thead class="bg-light sticky-top">
                                    <tr class="text-uppercase small fw-bold text-secondary">
                                        <th class="ps-3 border-0" style="font-size: 0.7rem;">Institution</th>
                                        <th class="border-0" style="font-size: 0.7rem;">Beneficiary</th>
                                        <th class="border-0" style="font-size: 0.7rem;">Account No</th>
                                        <th class="border-0" style="font-size: 0.7rem;">Code</th>
                                        <th class="border-0" style="font-size: 0.7rem;">Branch</th>
                                        <th class="text-end pe-3 border-0" style="font-size: 0.7rem;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="border-top-0">
                                    @foreach ($customer->merged_bank_accounts ?? [] as $index => $bank)
                                    <tr>
                                        <td class="ps-3 fw-bold small text-dark">{{ $bank->bank_name }}</td>
                                        <td class="small">{{ $bank->account_name }}</td>
                                        <td class="small text-muted">{{ $bank->account_no }}</td>
                                        <td class="small">{{ $bank->bank_code }}</td>
                                        <td class="small">{{ $bank->branch_name }}</td>
                                        <td class="text-end pe-0">
                                            @if (!(isset($bank->is_external) && $bank->is_external))
                                            <input type="hidden"
                                                name="customerBankAccounts[{{ $index }}][bank_name]"
                                                value="{{ $bank->bank_name }}">
                                            <input type="hidden"
                                                name="customerBankAccounts[{{ $index }}][bank_code]"
                                                value="{{ $bank->bank_code }}">
                                            <input type="hidden"
                                                name="customerBankAccounts[{{ $index }}][account_name]"
                                                value="{{ $bank->account_name }}">
                                            <input type="hidden"
                                                name="customerBankAccounts[{{ $index }}][account_no]"
                                                value="{{ $bank->account_no }}">
                                            <input type="hidden"
                                                name="customerBankAccounts[{{ $index }}][branch]"
                                                value="{{ $bank->branch_name }}">
                                            <input type="hidden"
                                                name="customerBankAccounts[{{ $index }}][branch_code]"
                                                value="{{ $bank->branch_code }}">
                                            @endif
                                            <button type="button"
                                                class="btn btn-icon btn-sm btn-light-danger rounded-circle"
                                                onclick="$(this).closest('tr').remove()"><i
                                                    class="bi bi-trash"></i></button>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- FORM SUBMISSION FOOTER --}}
        <div class="registration-footer-polished mt-5 mb-5">
            <div class="card border-0 shadow-soft rounded-pill overflow-hidden">
                <div class="card-body p-2 px-4 d-flex justify-content-between align-items-center">
                    <div class="d-none d-md-flex align-items-center">
                        <div class="bg-success-subtle p-2 rounded-circle me-3">
                            <i class="bi bi-shield-lock-fill text-success"></i>
                        </div>
                        <div>
                            <div class="fw-bold small text-dark">Data Security Ensured</div>
                            <div class="text-muted smaller">All records are encrypted and stored following industry standards.
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <button type="reset" class="btn btn-link text-muted fw-bold text-decoration-none px-4"
                            onclick="resetForm()">Discard Changes</button>
                        <button type="submit" class="btn btn-primary-common rounded-pill px-5 fw-bold shadow-lg py-2">
                            <i class="bi bi-check-circle-fill me-2"></i>
                            {{ isset($customer) ? 'Update Record' : 'Confirm Registration' }}
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

<!-- Image Selection Modal -->
<div class="modal fade" id="imageSelectionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-body p-0">
                <div class="p-3 text-center bg-light border-bottom">
                    <h6 class="fw-bold mb-0">Update Photo</h6>
                </div>
                <div class="list-group list-group-flush">
                    <button type="button"
                        class="list-group-item list-group-item-action p-3 d-flex align-items-center gap-3"
                        onclick="triggerFileUpload()">
                        <div class="icon-box bg-blue-light text-primary rounded-circle p-2">
                            <i class="bi bi-image fs-5"></i>
                        </div>
                        <div class="text-start">
                            <div class="fw-semibold text-dark">Upload Image</div>
                            <small class="text-muted" style="font-size: 0.75rem;">From gallery</small>
                        </div>
                    </button>
                    <button type="button"
                        class="list-group-item list-group-item-action p-3 d-flex align-items-center gap-3"
                        onclick="triggerCameraUpload()">
                        <div class="icon-box bg-purple-light text-purple rounded-circle p-2">
                            <i class="bi bi-camera fs-5"></i>
                        </div>
                        <div class="text-start">
                            <div class="fw-semibold text-dark">Take Photo</div>
                            <small class="text-muted" style="font-size: 0.75rem;">Use camera</small>
                        </div>
                    </button>
                </div>
                <div class="p-2 bg-light">
                    <button type="button" class="btn btn-light w-100 text-muted btn-sm fw-bold"
                        data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <div id="progress-container" style="display:none;">
        <div class="progress">
            <div id="progress-bar" class="progress-bar progress-bar-striped progress-bar-animated" role="progressbar"
                style="width: 0%;" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
                0%
            </div>
        </div>
    </div>

    @endsection

    @section('script')
    <script>
        $(document).ready(function() {
            const $routeSelect = $('#route');
            const $centerSelect = $('#center_id');
            const $groupSelect = $('#group_id');
            const $centerWrapper = $('#center-wrapper');
            const $groupWrapper = $('#group-wrapper');

            // Initialization for Select2 if not already done
            $('.select2').select2({
                theme: 'bootstrap-5',
                width: '100%'
            });

            // 1. Route -> Centers
            $routeSelect.on('change', function(e, isInitial = false) {
                const routeId = $(this).val();

                $centerSelect.empty().append('<option value="" selected disabled>Select Center</option>').trigger('change');
                $groupSelect.empty().append('<option value="" selected disabled>Select Group</option>').trigger('change');
                
                if (!isInitial) {
                    $centerWrapper.hide();
                    $groupWrapper.hide();
                }

                if (!routeId) return;

                $.ajax({
                    url: `/field-structure/route-details/${routeId}`,
                    method: 'GET',
                    success: function(response) {
                        if (response.success && response.route && response.route.centers && response.route.centers.length > 0) {
                            $.each(response.route.centers, function(i, center) {
                                const selected = (isInitial && "{{ $selectedCenterId ?? '' }}" == center.id) ? 'selected' : '';
                                $centerSelect.append(`<option value="${center.id}" ${selected}>${center.center_name}</option>`);
                            });
                            $centerWrapper.show();
                            $centerSelect.trigger('change', isInitial);
                        } else {
                            $centerWrapper.hide();
                        }
                    },
                    error: function() {
                        console.error("Failed to load centers");
                        $centerWrapper.hide();
                    }
                });
            });

            // 2. Center -> Groups
            $centerSelect.on('change', function(e, isInitial = false) {
                const centerId = $(this).val();

                $groupSelect.empty().append('<option value="" selected disabled>Select Group</option>').trigger('change');
                
                if (!isInitial) {
                    $groupWrapper.hide();
                }

                if (!centerId) return;

                $.ajax({
                    url: `/load_group/${centerId}`,
                    method: 'GET',
                    success: function(response) {
                        if (response.item && response.item.length > 0) {
                            $.each(response.item, function(i, group) {
                                const selected = (isInitial && "{{ $selectedGroupId ?? '' }}" == group.id) ? 'selected' : '';
                                $groupSelect.append(`<option value="${group.id}" ${selected}>${group.group_code} - ${group.contact_no || group.name}</option>`);
                            });
                            $groupWrapper.show();
                            $groupSelect.trigger('change', isInitial);
                        } else {
                            $groupWrapper.hide();
                        }
                    },
                    error: function() {
                        console.error("Failed to load groups");
                        $groupWrapper.hide();
                    }
                });
            });

            // Handle Initial Data for Edit
            if ($routeSelect.val()) {
                $routeSelect.trigger('change', true);
            }
        });
    </script>
    {{-- Select2 JS is now loaded globally in scripts.blade.php --}}

    <script>
        window.routes = {
            customerFormData: "{{ route('customers.form-data') }}",
            getDocumentTypes: "{{ route('customers.get-document-types') }}",
            routeLabel: "{{ $routeLabel }}"
        };
        window.requiredDocuments = {!! json_encode($documentTypes->filter(fn($t) => isset($t->required_status) && $t->required_status == 1)->pluck('category')) !!};
    </script>

    {{-- Note: validate.js and group.js might be legacy or missing. If they don't exist, remove them. 
     For now, we leave them but user should verify. 
     common.js is loaded via Vite below. --}}
    {{-- <script src="/JS/validate.js"></script> --}}
    {{-- <script src="/JS/group.js"></script> --}}

    {{-- Load Custom Scripts via Vite --}}
    @vite(['resources/js/common.js', 'resources/js/customer.js'])

    <script>
        // Expose scrollToSection globally
        window.scrollToSection = function(sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                const offset = 280; // Unified Sticky Header & Stepper Offset
                const top = section.getBoundingClientRect().top + window.scrollY - offset;
                window.scrollTo({
                    top: top,
                    behavior: 'auto' // Instant jump
                });
            }
        };

        document.addEventListener('DOMContentLoaded', function() {
            // --- ScrollSpy Logic for Stepper ---
            const sections = document.querySelectorAll('[id^="section-"]');
            const stepItems = document.querySelectorAll('.stepper-item');
            const offset = 300; // Slightly larger for scrollspy trigger window

            // Cache section data
            let sectionData = [];

            function updateSectionData() {
                sectionData = Array.from(sections).map(section => ({
                    id: section.getAttribute('id'),
                    top: section.offsetTop,
                    bottom: section.offsetTop + section.offsetHeight
                }));
            }
            updateSectionData();
            window.addEventListener('resize', updateSectionData);

            let ticking = false;

            function highlightStep() {
                if (!ticking) {
                    window.requestAnimationFrame(() => {
                        const scrollPosition = window.scrollY + offset;

                        let activeId = null;
                        for (const section of sectionData) {
                            if (scrollPosition >= section.top && scrollPosition < section.bottom) {
                                activeId = section.id;
                                break;
                            }
                        }

                        if (activeId) {
                            stepItems.forEach(item => {
                                item.classList.remove('active');
                                const onclickAttr = item.getAttribute('onclick');
                                if (onclickAttr && onclickAttr.includes(`'${activeId}'`)) {
                                    item.classList.add('active');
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
                        ticking = false;
                    });
                    ticking = true;
                }
            }

            window.addEventListener('scroll', highlightStep, {
                passive: true
            });
            highlightStep(); // Initial check

            // --- Scrolled Class Toggle for Sticky Aesthetics ---
            const headerWrapper = document.getElementById('sticky-header-container');

            function updateStickyShadows() {
                if (window.scrollY > 80) {
                    headerWrapper?.classList.add('scrolled');
                } else {
                    headerWrapper?.classList.remove('scrolled');
                }
            }

            window.addEventListener('scroll', updateStickyShadows, {
                passive: true
            });
            
            updateStickyShadows();
        });
    </script>
    @endsection