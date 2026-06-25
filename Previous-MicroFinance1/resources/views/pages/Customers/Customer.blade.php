@extends('layout.admin')

@section('head')
<!-- Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

<link href="/css/pages/customer.css" rel="stylesheet" />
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
        margin-left: -1.5rem;
        /* Counteract container-fluid padding if needed, assuming Standard Admin Panel layout */
        margin-right: -1.5rem;
        padding-left: 1.5rem;
        padding-right: 1.5rem;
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
<div class="container-fluid pb-5">
    <!-- Page Header -->
    <div class="row align-items-center mb-4" id="page-header">
        <div class="col-md-6">
            <h4 class="mb-1 fw-bold text-dark">Customer Details</h4>
            <p class="text-muted mb-0 small">Manage customer information and verified documents</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <button type="submit" form="customer-form" class="btn btn-primary-common px-5 rounded-pill shadow-sm fw-bold">
                <i class="bi bi-check-lg me-2"></i> Submit Customer
            </button>
        </div>
    </div>


    <form id="customer-form" method="POST" action="{{ isset($customer) ? route('customers.update', $customer->id) : route('customers.store') }}" enctype="multipart/form-data">
        @csrf
        @if(isset($customer))
        @method('PUT')
        <input type="hidden" id="customer_id" value="{{ $customer->id }}">
        @endif
        <div class="row">
            <!-- Sticky Sidebar Navigation -->
            <div class="col-lg-3 ">
                <nav class="sticky-sidebar">
                    <!-- Profile Image Widget -->
                    <div class="profile-widget-container text-center mb-4">
                        <div class="position-relative ">
                            <div class="profile-avatar-wrapper shadow-lg" onclick="openImageSelectionModal()">
                                <img id="profile-preview" src="https://ui-avatars.com/api/?name=Customer&background=EBF4FF&color=7F9CF5&size=150" alt="Profile" class="img-fluid rounded-circle">
                                <div class="profile-avatar-overlay">
                                    <i class="bi bi-camera-fill fs-3 text-white"></i>
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-primary rounded-circle position-absolute bottom-0 end-0 shadow-sm edit-profile-btn" onclick="openImageSelectionModal()">
                                <i class="bi bi-pencil-fill small"></i>
                            </button>
                        </div>
                        <div class="mt-2">
                            <h6 class="fw-bold text-dark mb-0">Customer Photo</h6>
                            <small class="text-muted" style="font-size: 0.8rem;">Click to upload</small>
                        </div>

                        <!-- Hidden Inputs -->
                        <input type="file" id="hidden_file_upload" accept="image/*" class="d-none" name="customer_photo" onchange="previewProfileImage(this)">
                        <input type="file" id="hidden_camera_upload" accept="image/*" capture="environment" class="d-none" name="customer_photo" onchange="previewProfileImage(this)">
                    </div>

                    <div class="nav flex-column nav-pills nav-pills-custom" id="v-pills-tab" role="tablist" aria-orientation="vertical">
                        <a class="nav-link active" href="#section-basic">
                            <i class="bi bi-person-lines-fill"></i> Basic Details
                        </a>
                        <a class="nav-link" href="#section-address">
                            <i class="bi bi-geo-alt-fill"></i> Address & Location
                        </a>
                        <a class="nav-link" href="#section-occupation">
                            <i class="bi bi-briefcase-fill"></i> Occupation
                        </a>
                        <a class="nav-link" href="#section-documents">
                            <i class="bi bi-file-earmark-text-fill"></i> Documents
                        </a>
                        <a class="nav-link" href="#section-bank">
                            <i class="bi bi-bank2"></i> Bank Details
                        </a>
                    </div>

                    <!-- Progress Widget -->
                    <div class="card border-0 shadow-sm mt-4 rounded-4" style="background: linear-gradient(145deg, #ffffff, #f5f7fa);">
                        <div class="card-body p-4 text-center">
                            <h6 class="text-uppercase text-muted small fw-bold mb-3">Completion</h6>
                            <div class="position-relative d-inline-block">
                                <svg class="progress-ring" width="80" height="80">
                                    <circle class="progress-ring__circle-bg" stroke="#e2e8f0" stroke-width="6" fill="transparent" r="34" cx="40" cy="40" />
                                    <circle class="progress-ring__circle" stroke="url(#gradient)" stroke-width="6" fill="transparent" r="34" cx="40" cy="40" />
                                    <defs>
                                        <linearGradient id="gradient" x1="0%" y1="0%" x2="100%" y2="100%">
                                            <stop offset="0%" stop-color="#667eea" />
                                            <stop offset="100%" stop-color="#764ba2" />
                                        </linearGradient>
                                    </defs>
                                </svg>
                                <span class="position-absolute top-50 start-50 translate-middle fw-bold text-dark" id="completion-percentage">0%</span>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>

            <!-- Main Content Form Area -->
            <div class="col-lg-9">
                {{-- ===================== SECTION 1: BASIC CUSTOMER DETAILS ===================== --}}
                <div class="card card-modern" id="section-basic">
                    <div class="card-body p-4">
                        <div class="section-header d-flex justify-content-between align-items-center">
                            <div><i class="bi bi-person-lines-fill"></i> Basic Customer Details</div>
                            <small class="text-muted fw-normal" style="font-size: 0.85rem;"><span class="text-danger">*</span> Required Fields</small>
                        </div>

                        <div class="row g-4">
                            <div class="col-md-4">
                                <label for="customer_code" class="form-label">
                                    Customer Number <span class="required-asterisk">*</span>
                                </label>
                                <!-- Logic moved to JS -->
                                <div id="customer_code_container">
                                    <input type="text" id="customer_code" name="customer_code" class="form-control" placeholder="Loading..." readonly>
                                    <div class="invalid-feedback"></div>
                                    <label id="formatted_num_use" hidden></label>
                                    <label id="formatted_num" style="color: red; display: none;"></label>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <label for="route" class="form-label">Route <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="route" name="route_id">
                                    <option value="" selected disabled>Select Route</option>
                                    @if(isset($routes) && count($routes) > 0)
                                    @foreach($routes as $route)
                                    <option value="{{ $route->id_route }}">{{ $route->route_name }} - {{ $route->root_code }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="title" name="title">
                                    <option value="" selected disabled>Select Title</option>
                                    <option>Mr</option>
                                    <option>Ms.</option>
                                    <option>Mrs</option>
                                    <option>Dr</option>
                                    <option>Rev</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="full_name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                <input type="text" id="full_name" name="full_name" class="form-control" placeholder="Full Name">
                            </div>

                            <div class="col-md-4">
                                <label for="name_with_initials" class="form-label">Name with Initials <span class="text-danger">*</span></label>
                                <input type="text" id="name_with_initials" name="name_with_initials" class="form-control" placeholder="Name with Initials">
                            </div>

                            <div class="col-md-4">
                                <label for="first_name" class="form-label">First Name <span class="text-danger">*</span></label>
                                <input type="text" id="first_name" name="first_name" class="form-control" placeholder="First Name">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="last_name" class="form-label">Last Name <span class="text-danger">*</span></label>
                                <input type="text" id="last_name" name="last_name" class="form-control" placeholder="Last Name">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="new_nic" class="form-label">NIC <span class="required-asterisk">*</span></label>
                                <input type="text" id="new_nic" name="new_nic" class="form-control" oninput="validateNIC(this)" maxlength="12" placeholder="NIC Number">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="dob" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                                <input type="text" id="dob" name="dob" class="form-control flatpickr-input" placeholder="YYYY-MM-DD">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="gender" class="form-label">Gender <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="gender" name="gender">
                                    <option value="">Select Gender</option>
                                    <option value="-">-</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="civil_status" class="form-label">Civil Status <span class="text-danger">*</span></label>
                                <select class="form-select select2" id="civil_status" name="civil_status">
                                    <option value="" selected disabled>Select Civil Status</option>
                                    <option>Married</option>
                                    <option>Single</option>
                                    <option>Seperated</option>
                                </select>
                            </div>

                            <div class="col-md-4">
                                <label for="contact_no_01" class="form-label">Contact No 01 <span class="text-danger">*</span></label>
                                <input type="tel" id="contact_no_01" name="contact_no_01" class="form-control" oninput="validateMobileNumber(this)" maxlength="10" placeholder="07XXXXXXXX">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="contact_no_02" class="form-label">Contact No 02</label>
                                <input type="tel" id="contact_no_02" name="contact_no_02" class="form-control" oninput="validateMobileNumber(this)" maxlength="10" placeholder="07XXXXXXXX">
                            </div>

                            <div class="col-md-4">
                                <label for="lan_number" class="form-label">Lan Number</label>
                                <input type="tel" id="lan_number" name="lan_number" class="form-control" onkeypress="validateContactNumber(event)" placeholder="0XXXXXXXXX">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-4">
                                <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                                <input type="email" id="email" name="email" class="form-control" placeholder="example@email.com">
                            </div>

                            <div class="col-md-4" hidden>
                                <label for="business_registration" class="form-label">Business Registration Number</label>
                                <input type="tel" id="business_registration" name="business_registration" class="form-control">
                            </div>

                            <!-- <div class="col-md-4">
                            <label for="cus_phto" class="form-label">Customer Photo</label>
                            <div class="d-flex flex-column flex-sm-row gap-1">
                                <input type="file" id="customer_photo" name="customer_photo" class="form-control" accept="image/*" capture="environment">
                                <button type="button" onclick="openGlobalCamera('#customer_photo')" class="btn btn-outline-secondary mt-1 mt-sm-0">
                                    <i class="bi bi-camera"></i>
                                </button>
                            </div>
                        </div> -->
                        </div>
                    </div>
                </div>

                {{-- ===================== SECTION 2: ADDRESS & LOCATION ===================== --}}
                <div class="card card-modern" id="section-address">
                    <div class="card-body p-4">
                        <div class="section-header">
                            <i class="bi bi-geo-alt-fill"></i> Address & Location
                        </div>

                        <div class="row g-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <label class="form-label mb-0">Permanent Address <span class="text-danger">*</span></label>
                                    <div class="form-check form-switch">
                                        <input class="form-check-input" type="checkbox" id="same_as_permanent">
                                        <label class="form-check-label" for="same_as_permanent">Same as Postal Address</label>
                                    </div>
                                </div>
                                <div class="row g-2">
                                    <div class="col-md-4"><input type="text" id="per_address_line_1" name="per_address_line_1" class="form-control" placeholder="Address line 1"></div>
                                    <div class="col-md-4"><input type="text" id="per_address_line_2" name="per_address_line_2" class="form-control" placeholder="Address line 2"></div>
                                    <div class="col-md-4"><input type="text" id="per_address_line_3" name="per_address_line_3" class="form-control" placeholder="Address line 3"></div>
                                </div>
                            </div>

                            <div class="col-12">
                                <label class="form-label">Postal Address</label>
                                <div class="row g-2">
                                    <div class="col-md-4"><input type="text" id="postal_address_line_1" name="postal_address_line_1" class="form-control" placeholder="Address line 1"></div>
                                    <div class="col-md-4"><input type="text" id="postal_address_line_2" name="postal_address_line_2" class="form-control" placeholder="Address line 2"></div>
                                    <div class="col-md-4"><input type="text" id="postal_address_line_3" name="postal_address_line_3" class="form-control" placeholder="Address line 3"></div>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="postal_province" class="form-label">Postal Province</label>
                                <select id="postal_province" name="postal_province" class="form-select">
                                    <option value="">Select Province</option>
                                    @if(isset($provinces) && count($provinces) > 0)
                                    @foreach($provinces as $p)
                                    <option value="{{ $p['id'] }}">{{ $p['name_en'] }}</option>
                                    @endforeach
                                    @endif
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="postal_city" class="form-label">City <span class="text-danger">*</span></label>
                                <select id="postal_city" name="postal_city" class="form-select">
                                    <option value="">Select City / Town</option>
                                </select>
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-12">
                                <label for="note" class="form-label">Note</label>
                                <textarea class="form-control" placeholder="Enter any additional notes" id="note" name="note" style="min-height: 100px;"></textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- ===================== SECTION 3: OCCUPATION DETAILS ===================== --}}
                <div class="card card-modern" id="section-occupation">
                    <div class="card-body p-4">
                        <div class="section-header">
                            <i class="bi bi-briefcase-fill"></i> Occupation Details
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="type" class="form-label">Type</label>
                                <select id="type" name="type" class="form-select select2">
                                    <option value="Job" selected>Job</option>
                                    <option value="Own Business">Own Business</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="designation" class="form-label">Designation</label>
                                <input type="text" id="designation" name="designation" class="form-control" placeholder="Designation">
                                <div class="invalid-feedback"></div>
                            </div>

                            <!-- Business Only Fields -->
                            <div class="col-12 business-only" style="display: none;">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label for="br_no" class="form-label">BR No <span class="text-danger">*</span></label>
                                        <input type="text" id="br_no" name="br_no" class="form-control" placeholder="BR No">
                                    </div>

                                    <div class="col-12">
                                        <label for="business_address_01" class="form-label">Business Address</label>
                                        <div class="row g-2">
                                            <div class="col-md-4"><input type="text" id="business_address_01" name="business_address_01" class="form-control" placeholder="Address line 1"></div>
                                            <div class="col-md-4"><input type="text" id="business_address_02" name="business_address_02" class="form-control" placeholder="Address line 2"></div>
                                            <div class="col-md-4"><input type="text" id="business_address_03" name="business_address_03" class="form-control" placeholder="Address line 3"></div>
                                        </div>
                                    </div>

                                    @if(($jobSettings['enable_br_copy'] ?? false))
                                    <div class="col-md-6">
                                        <label for="br_copy_path" class="form-label">BR Copy</label>
                                        <input type="file" id="br_copy_path" name="br_copy_path" class="form-control">
                                    </div>
                                    @endif
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="occupation_contact_no_01" class="form-label">Contact No</label>
                                <input type="tel" id="occupation_contact_no_01" name="occupation_contact_no_01" class="form-control" oninput="validateMobileNumber(this)" maxlength="10" placeholder="0XXXXXXXXX">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="occupation_email" class="form-label">Email</label>
                                <input type="email" id="occupation_email" name="occupation_email" class="form-control" placeholder="Email">
                            </div>

                            <!-- End Business Only Fields -->

                            <div class="col-md-6">
                                <label for="monthly_salary_income" class="form-label">Monthly Salary/Income</label>
                                <input type="number" step="0.01" id="monthly_salary_income" name="monthly_salary_income" class="form-control" placeholder="0.00" min="0">
                                <div class="invalid-feedback"></div>
                            </div>

                            <div class="col-md-6">
                                <label for="from_date" class="form-label">From Date</label>
                                <input type="text" id="from_date" name="from_date" class="form-control flatpickr-input" placeholder="YYYY-MM-DD">
                            </div>

                            <div class="col-md-6">
                                <label for="to_date" class="form-label">To Date</label>
                                <input type="text" id="to_date" name="to_date" class="form-control flatpickr-input" placeholder="YYYY-MM-DD">
                            </div>


                            <div class="col-md-6">
                                <label for="occupation_longitude" class="form-label">Longitude</label>
                                <input type="text" id="occupation_longitude" name="occupation_longitude" class="form-control" placeholder="Longitude">
                            </div>
                            <!-- <div class="col-md-6">
                            <label for="occupation_latitude" class="form-label">Latitude</label>
                            <div class="input-group">
                                <input type="text" id="occupation_latitude" name="occupation_latitude" class="form-control" placeholder="Latitude">
                                <button type="button" class="btn btn-outline-danger" onclick="getlocation_occu();">Get Location</button>
                            </div>
                        </div> -->
                        </div>
                    </div>
                </div>

                {{-- ===================== SECTION 4: REQUIRED DOCUMENTS ===================== --}}
                <div class="card card-modern" id="section-documents">
                    <div class="card-body p-4">
                        <div class="section-header">
                            <i class="bi bi-file-earmark-text-fill"></i> Required Documents
                        </div>

                        <div class="row g-3 align-items-end">
                            <div class="col-md-6">
                                <label for="document_type_select" class="form-label">Select Document Type</label>
                                <select class="form-select" id="document_type_select">
                                    <option value="" selected disabled>Select Document</option>
                                    @if(isset($documentTypes) && is_array($documentTypes))
                                    @foreach($documentTypes as $type)
                                    @php
                                    $value = is_array($type) ? ($type['description'] ?? json_encode($type)) : $type;
                                    @endphp
                                    <option value="{{ $value }}">{{ $value }}</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-6" id="document_upload_container" style="display: none;">
                                <label class="form-label" id="upload_label">Upload Document</label>
                                <div class="d-flex align-items-center gap-2">
                                    <input type="file" id="dynamic_doc_file" class="form-control" accept="image/*,application/pdf">
                                    <button type="button" class="btn btn-outline-secondary" onclick="triggerDynamicCamera()">
                                        <i class="bi bi-camera"></i>
                                    </button>
                                    <button type="button" class="btn btn-primary-common text-white" onclick="addDocumentToList()">
                                        <i class="bi bi-plus-lg"></i> Add
                                    </button>
                                </div>
                                <!-- Preview Container -->
                                <div class="mt-2" id="preview_container" style="display: none;">
                                    <img id="dynamic_doc_preview" src="" alt="Preview" class="img-thumbnail" style="max-height: 150px;">
                                </div>
                                <input type="file" id="hidden_dynamic_camera" class="d-none" accept="image/*" capture="environment" onchange="handleDynamicCamera(this)">
                            </div>
                        </div>

                        <div class="table-responsive mt-3">
                            <table class="table table-modern align-middle" id="documenttable">
                                <thead>
                                    <tr>
                                        <th>Description</th>
                                        <th>File</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Dynamic -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                {{-- ===================== SECTION 5: BANK DETAILS ===================== --}}
                <div class="card card-modern" id="section-bank">
                    <div class="card-body p-4">
                        <div class="section-header">
                            <i class="bi bi-bank2"></i> Bank Details
                        </div>

                        <div class="row g-4">
                            <div class="col-md-6">
                                <label for="bank_name" class="form-label">Bank Name <span class="text-danger">*</span></label>
                                <select id="bank_name" class="form-select select2">
                                    <option value="">Select Bank</option>
                                    @if(isset($banks) && count($banks) > 0)
                                    @foreach($banks as $b)
                                    <option value="{{ $b['code'] }}">{{ $b['name'] }} ({{ $b['code'] }})</option>
                                    @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="account_name" class="form-label">Account Name</label>
                                <input type="text" id="account_name" class="form-control" placeholder="Account Name">
                            </div>
                            <div class="col-md-6">
                                <label for="account_number" class="form-label">Account Number</label>
                                <input type="number" id="account_number" class="form-control" placeholder="Account Number">
                            </div>
                            <div class="col-md-6">
                                <label for="branch" class="form-label">Branch code</label>
                                <select id="branch" class="form-select select2">
                                    <option value="">Select Branch</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="bank_code" class="form-label">Bank code</label>
                                <input type="text" id="bank_code" class="form-control" placeholder="Bank Code">
                            </div>
                            <div class="col-md-6 text-end">
                                <button type="button" class="btn btn-primary-common mt-md-4" id="addBankBtn">Add Bank Account</button>
                            </div>
                        </div>

                        <div class="table-responsive mt-3">
                            <table class="table table-modern align-middle" id="bank_table">
                                <thead>
                                    <tr>
                                        <th>Bank Name</th>
                                        <th>Account Name</th>
                                        <th>Account Number</th>
                                        <th>Branch code</th>
                                        <th>Bank code</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <!-- Dynamic -->
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                {{-- ===================== SAVE BUTTON ===================== --}}

                <!-- Second Submit Button -->
                <div class="d-flex justify-content-end mt-4 mb-5">
                    <button type="button" class="btn btn-primary-common btn-lg px-5 shadow rounded-pill" onclick="validateSubmitCustomer(event)">
                        <i class="bi bi-save me-2"></i> Save Details
                    </button>
                </div>

            </div> <!-- end col-lg-9 -->

        </div> <!-- end row -->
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
                    <button type="button" class="list-group-item list-group-item-action p-3 d-flex align-items-center gap-3" onclick="triggerFileUpload()">
                        <div class="icon-box bg-blue-light text-primary rounded-circle p-2">
                            <i class="bi bi-image fs-5"></i>
                        </div>
                        <div class="text-start">
                            <div class="fw-semibold text-dark">Upload Image</div>
                            <small class="text-muted" style="font-size: 0.75rem;">From gallery</small>
                        </div>
                    </button>
                    <button type="button" class="list-group-item list-group-item-action p-3 d-flex align-items-center gap-3" onclick="triggerCameraUpload()">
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
                    <button type="button" class="btn btn-light w-100 text-muted btn-sm fw-bold" data-bs-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="progress-container" style="display:none;">
    <div class="progress">
        <div id="progress-bar"
            class="progress-bar progress-bar-striped progress-bar-animated"
            role="progressbar"
            style="width: 0%;"
            aria-valuenow="0"
            aria-valuemin="0"
            aria-valuemax="100">
            0%
        </div>
    </div>
</div>

@endsection

@section('script')

{{-- <script src="assets/js/pages/dashboard.js"></script> --}}
<script src="/JS/validate.js"></script>
<script src="/JS/group.js"></script>
{{-- <script src="/JS/customer.js"></script> --}}
{{-- <input type="hidden" id="customer_id"> --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>


<script>
    $(document).ready(function() {
        // Initialize Searchable Selects for all inputs with .select2 class
        // Exclude specific ajax-loaded ones to avoid double-init        // Initialize Searchable Selects for all inputs with .select2 class
        $('.select2').not('#postal_province, #postal_city, #root').select2({
            width: '100%'
        });

        // --- ScrollSpy Logic ---
        const sections = ['section-basic', 'section-address', 'section-occupation', 'section-documents', 'section-bank'];
        const navLinks = document.querySelectorAll('.nav-pills-custom .nav-link');

        window.addEventListener('scroll', () => {
            let current = '';
            sections.forEach(section => {
                const sectionEl = document.getElementById(section);
                if (sectionEl) { // Check if element exists
                    const sectionTop = sectionEl.offsetTop;
                    const sectionHeight = sectionEl.clientHeight;
                    // Offset for sticky header
                    if (scrollY >= (sectionTop - 150)) {
                        current = '#' + section;
                    }
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === current) {
                    link.classList.add('active');
                }
            });
            // Default to first if at top
            if (scrollY < 200 && navLinks.length > 0) {
                navLinks[0].classList.add('active');
            }
        });

        // --- Simple Completion Progress (Visual Only for now) ---
        // This calculates based on filled inputs in the form
        function updateProgress() {
            const inputs = document.querySelectorAll('.form-control, .form-select');
            let total = 0;
            let filled = 0;

            // Filter only visible inputs
            inputs.forEach(input => {
                if (input.offsetParent !== null && input.type !== 'hidden') {
                    total++;
                    if (input.value.trim() !== '') {
                        filled++;
                    }
                }
            });

            const percent = total === 0 ? 0 : Math.round((filled / total) * 100);

            // Update Ring
            const circle = document.querySelector('.progress-ring__circle');
            if (circle) {
                const radius = circle.r.baseVal.value;
                const circumference = radius * 2 * Math.PI;
                circle.style.strokeDasharray = `${circumference} ${circumference}`;
                const offset = circumference - (percent / 100) * circumference;
                circle.style.strokeDashoffset = offset;
            }

            const text = document.getElementById('completion-percentage');
            if (text) text.innerText = percent + '%';
        }

        // Run on load and input change
        updateProgress();
        $('input, select, textarea').on('change input', updateProgress);
    });
</script>


<script>
    window.openImageSelectionModal = function() {
        $('#imageSelectionModal').modal('show');
    };

    window.triggerFileUpload = function() {
        // Hide modal
        $('#imageSelectionModal').modal('hide');
        // Trigger file input
        $('#hidden_file_upload').click();
    };

    window.triggerCameraUpload = function() {
        // Hide modal
        $('#imageSelectionModal').modal('hide');

        // Try global camera first if available, else fallback to standard capture input
        if (typeof window.openGlobalCamera === 'function') {
            window.openGlobalCamera('#hidden_camera_upload');
        } else {
            $('#hidden_camera_upload').click();
        }
    };

    window.previewProfileImage = function(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profile-preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);

            // Also update the original form input if it exists
            const mainInput = document.getElementById('customer_photo');
            if (mainInput) {
                const dataTransfer = new DataTransfer();
                dataTransfer.items.add(input.files[0]);
                mainInput.files = dataTransfer.files;
            }
        }
    };
</script>



{{-- ===================== PROVINCE & CITY (SL LOCATIONS) ===================== --}}
<script>
    $(document).ready(function() {
        // Province / State - initialized with server-side data
        $('#postal_province').select2({
            placeholder: "Select Province",
            allowClear: true,
            width: '100%'
        });

        // City / Town - depends on selected province
        $('#postal_city').select2({
            placeholder: "Select City / Town",
            allowClear: true,
            ajax: {
                url: '/sl-locations/cities',
                dataType: 'json',
                delay: 200,
                data: function(params) {
                    return {
                        province_id: $('#postal_province').val(),
                        q: params.term || ''
                    };
                },
                processResults: function(data) {
                    // Expecting: { cities: [ {id,text}, ... ] }
                    return {
                        results: data.cities || []
                    };
                }
            },
            width: '100%'
        });

        // When province changes, clear city selection
        $('#postal_province').on('change', function() {
            $('#postal_city').val(null).trigger('change');
        });
    });
</script>


<script>
    // Global variables for settings
    let appSettings = {};
    let nextCustomerId = '';

    $(document).ready(function() {
        // 1. Determine if Edit Mode
        const pathSegments = window.location.pathname.split('/');
        // Assuming URL is /customers/{id}/edit or /customers/create
        // or /customers/{id}
        let customerId = null;
        if (pathSegments.includes('edit')) {
            customerId = pathSegments[pathSegments.indexOf('edit') - 1]; // get ID before 'edit'
        } else if (pathSegments.length > 2 && !isNaN(pathSegments[pathSegments.length - 1])) {
            // Maybe /customers/{id}?
            customerId = pathSegments[pathSegments.length - 1];
        }

        // 2. Fetch Form Data
        $.ajax({
            url: "{{ route('customers.form-data') }}",
            type: "GET",
            data: customerId ? {
                id: customerId
            } : {},
            success: function(response) {
                appSettings = response.settings;
                nextCustomerId = response.next_customer_id;

                // Populate Routes
                // const rootSelect = $('#route');
                // if (response.routes && response.routes.length > 0) {
                //     response.routes.forEach(route => {
                //         rootSelect.append(new Option(`${route.name}-${route.root_code}`, route.id_route));
                //     });
                // }

                // Handle Customer Number Logic
                handleCustomerNumber(response);

                // If Edit Mode, Populate Fields
                if (response.customer) {
                    populateCustomerData(response.customer);
                }
            },
            error: function(err) {
                console.error("Error loading form data", err);
                alert("Failed to load form data. Please refresh.");
            }
        });
    });

    function handleCustomerNumber(data) {
        const cusType = data.settings['customer_num_type'];
        const cusFmt = data.settings['customer_format'];
        const input = $('#customer_code');
        const hiddenLabel = $('#formatted_num_use');
        const displayLabel = $('#formatted_num');

        if (data.customer) {
            // Edit mode: just show the code
            input.val(data.customer.customer_code).prop('readonly', true);
            hiddenLabel.text(data.customer.customer_code);
            return;
        }

        if (cusType === "Customize") {
            input.prop('readonly', false).attr('placeholder', 'Enter Number');
            input.on('keyup', function() {
                create_id_2(this.value);
            });
        } else if (cusType === "Format") {
            // Logic to format number
            // str_replace equivalent
            // ['@Center_No@', '@Group_No@','@Customize_No@','@Auto_ID@','@Branch_No@','@Root@','@Center_Cus_Count@'],
            // ['C000', 'G000','Customize No',$formatted_customer_id,'@Branch_No@','@Root@','CenterCustomerCount'],

            let newNum = cusFmt
                .replace('@Center_No@', 'C000')
                .replace('@Group_No@', 'G000')
                .replace('@Auto_ID@', data.next_customer_id)
                .replace('@Branch_No@', '@Branch_No@') // Placeholder?
                .replace('@Root@', '@Root@') // Placeholder?
                .replace('@Center_Cus_Count@', 'CenterCustomerCount'); // Placeholder?

            if (cusFmt.includes('@Customize_No@')) {
                newNum = newNum.replace('@Customize_No@', 'Customize No');
                input.prop('readonly', false).attr('type', 'number');
                input.on('keyup', function() {
                    create_id(this.value);
                });
                displayLabel.text(newNum).show();
                hiddenLabel.text(newNum);
            } else {
                newNum = newNum.replace('@Customize_No@', 'Customize No'); // Just in case
                input.val(newNum).prop('readonly', true);
                hiddenLabel.text(newNum);
            }
        }
    }

    function populateCustomerData(customer) {
        // Update Page Title
        $('.page-title').text('Edit Customer Details');
        $('.breadcrumb-item.active').text('Edit Customer');

        // Set Customer ID
        $('#customer_id').val(customer.id);

        // Basic Details
        $('#root').val(customer.route_id).trigger('change');
        $('#title').val(customer.title);
        $('#civil_status').val(customer.civil_status);
        $('#f_name').val(customer.first_name);
        $('#last_name').val(customer.last_name);
        $('#email').val(customer.email);
        $('#contact_number').val(customer.contact_no);
        $('#contact_number_2').val(customer.contact_no_2 || '');
        // $('#business_registration').val(customer.business_reg_no); // if exists
        $('#nic').val(customer.new_nic || customer.nic);
        $('#gender').val(customer.gender);
        $('#dob').val(customer.dob);
        $('#landline').val(customer.landline || '');

        // Address
        $('#curr_address_01').val(customer.address_1);
        $('#curr_address_02').val(customer.address_2);
        $('#curr_address_03').val(customer.address_3);

        $('#per_address_01').val(customer.permanent_address_1);
        $('#per_address_02').val(customer.permanent_address_2);
        $('#per_address_03').val(customer.permanent_address_3);

        // Province/City (Best effort - ideally needs pre-fetching option)
        if (customer.province_id) {
            // Create option if using AJAX and valid
            if ($('#state').find("option[value='" + customer.province_id + "']").length) {
                $('#state').val(customer.province_id).trigger('change');
            } else {
                // Create a temporary option
                // Note: We need the name, which we might not have.
                // Assuming standard usage or that it's just value setting.
                // $('#state').append(new Option("Selected Province ("+customer.province_id+")", customer.province_id, true, true)).trigger('change');
            }
        }

        $('#note').val(customer.description || customer.note || '');
        $('#longitude').val(customer.longitude);
        $('#latitude').val(customer.latitude);

        // Occupation
        $('#occu_job_position').val(customer.job_position);
        $('#occu_monthly_salary').val(customer.monthly_salary);
        $('#occu_address_01').val(customer.work_address_1);
        $('#occu_address_02').val(customer.work_address_2);
        $('#occu_address_03').val(customer.work_address_3);
        $('#occu_contact_no').val(customer.work_contact_no);
        $('#occu_longitude').val(customer.work_longitude);
        $('#occu_latitude').val(customer.work_latitude);

        // Guardian (if flat structure)
        $('#gua_title').val(customer.guarantor_title || '');
        $('#gua_name').val(customer.guarantor_name);
        $('#gua_nic').val(customer.guarantor_nic);
        $('#guardian_gender').val(customer.guarantor_gender);
        $('#gua_relation').val(customer.guarantor_relation);
        $('#gua_occu').val(customer.guarantor_occupation);
        $('#gua_contact').val(customer.guarantor_contact_no);
        $('#gua_address_01').val(customer.guarantor_address_1);
        $('#gua_address_02').val(customer.guarantor_address_2);
        $('#gua_address_03').val(customer.guarantor_address_3);

        // Banks - This requires a separate fetch or including it in the getFormData
        // We will leave the existing AJAX logic for bank to handle it (load_bank route) or add it here if needed.
        // There is existing code: function load_bank(id) ...
        // We should trigger that if it exists.
        if (typeof load_bank === 'function') {
            load_bank(customer.id);
        }
    }
</script>



{{-- ===================== BANK SELECT2 (LIVE BANKS + BRANCHES) ===================== --}}
<script>
    $(function initLiveBankSelectors() {
        // JS replacement removed as HTML now uses <select> tags directly.

        function normalizeBankItem(it) {
            let code = it.code || it.id || '';
            let name = it.name || '';
            if (!name && it.text) {
                const raw = String(it.text).trim();
                const m = raw.match(/\s*\((\d{3,4})\)\s*$/);
                if (m) {
                    if (!code) code = m[1];
                    name = raw.replace(m[0], '').trim();
                } else {
                    name = raw;
                }
            }
            if (!name && code) name = code;
            return {
                id: code,
                code,
                name,
                text: `${name} (${code})`
            };
        }

        function normalizeBranchItem(br) {
            let code = br.branch_code || br.id || '';
            let name = br.branch_name || '';
            if (!name && br.text) {
                const raw = String(br.text).trim();
                const m = raw.match(/\s*\((\d{3,4})\)\s*$/);
                if (m) {
                    if (!code) code = m[1];
                    name = raw.replace(m[0], '').trim();
                } else {
                    name = raw;
                }
            }
            if (!name && code) name = code;
            return {
                id: code,
                branch_code: code,
                branch_name: name,
                text: `${name} (${code})`
            };
        }

        // BANK Select2
        // BANK Select2 - Server-side populated
        $('#bank_name').select2({
                placeholder: 'Select Bank',
                allowClear: true,
                width: '100%'
            })
            .on('select2:select', function(e) {
                const item = normalizeBankItem(e.params.data);
                $('#bank_code').val(item.code);

                // Branch Select2 (depends on selected bank)
                $('#branch').prop('disabled', false).val(null).trigger('change').select2({
                        placeholder: 'Select Branch',
                        allowClear: true,
                        ajax: {
                            url: `/lk-live/banks/${item.code}/branches`,
                            dataType: 'json',
                            delay: 200,
                            data: params => ({
                                q: params.term || ''
                            }),
                            processResults: (data) => ({
                                results: (data.results || []).map(normalizeBranchItem)
                            })
                        },
                        templateResult: br => br.text,
                        templateSelection: br => br.text,
                        minimumInputLength: 0,
                        width: '100%'
                    })
                    .off('select2:select').on('select2:select', function(ev) {
                        const br = normalizeBranchItem(ev.params.data);
                        $('#branch').data('selected-name', br.branch_name);
                        $('#branch').val(br.branch_code);
                        const $opt = $('#branch').find('option:selected');
                        if ($opt.length === 0) {
                            $('#branch').append(new Option(br.text, br.id, true, true)).trigger('change');
                        }
                    });
            })
            .on('select2:clear', function() {
                $('#bank_code').val('');
                $('#branch').val(null).trigger('change').prop('disabled', true).empty();
            });

        // Initially disabled
        $('#branch').prop('disabled', true);
    });


    // Geolocation Scripts
    function getlocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPosition, showError);
        } else {
            Swal.fire("Error", "Geolocation is not supported by this browser.", "error");
        }
    }

    function showPosition(position) {
        document.getElementById("latitude").value = position.coords.latitude;
        document.getElementById("longitude").value = position.coords.longitude;
    }

    function getlocation_occu() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(showPositionOccu, showError);
        } else {
            Swal.fire("Error", "Geolocation is not supported by this browser.", "error");
        }
    }

    function showPositionOccu(position) {
        document.getElementById("occu_latitude").value = position.coords.latitude;
        document.getElementById("occu_longitude").value = position.coords.longitude;
    }

    function showError(error) {
        switch (error.code) {
            case error.PERMISSION_DENIED:
                Swal.fire("Error", "User denied the request for Geolocation.", "error");
                break;
            case error.POSITION_UNAVAILABLE:
                Swal.fire("Error", "Location information is unavailable.", "error");
                break;
            case error.TIMEOUT:
                Swal.fire("Error", "The request to get user location timed out.", "error");
                break;
            case error.UNKNOWN_ERROR:
                Swal.fire("Error", "An unknown error occurred.", "error");
                break;
        }
    }
</script>

{{-- ===================== MAIN FORM LOGIC (DOC TYPES, NIC, BANK TABLE, ETC.) ===================== --}}
<script>
    $(document).ready(function() {
        // Load document types on page load
        loadDocumentTypes();

        // Root select2 (simple, static)
        $('#root').select2({
            placeholder: "Select Root",
            allowClear: true
        });

        // Initialize Flatpickr
        $(".flatpickr-input").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: true
        });

        // NIC -> DOB+Gender
        $('#nic').on('input', function() {
            let info = getBirthdayFromNIC($(this).val());
            if (info) {
                $('#dob').val(info.dob);
                $('#gender').val(info.gender);
            } else {
                $('#gender').val('-');
                $('#dob').val('Invalid NIC number.');
            }
        });

        // guardian NIC -> guardian gender
        $('#gua_nic').on('input', function() {
            let info = getBirthdayFromNIC($(this).val());
            if (info) {
                $('#guardian_gender').val(info.gender);
            } else {
                $('#guardian_gender').val('-');
            }
        });

        // Add Document row
        $('#addDocBtn').on('click', function() {
            var description = $('#otherDocDescription').val();

            if (!description || description === '') {
                Swal.fire("Error!", "Please select a document type!", "error");
                return;
            }

            var fileInput = $('<input type="file" class="form-control" name="documents[]" accept="application/pdf, image/*">');
            var removeBtn = $('<button type="button" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>');

            removeBtn.on('click', function() {
                $(this).closest('tr').remove();
            });

            var row = $('<tr>');
            row.append($('<td>').text(description));
            row.append($('<td>').append(fileInput));
            row.append($('<td>').append(removeBtn));

            $('#documenttable tbody').append(row);
        });

        function loadDocumentTypes() {
            $.ajax({
                type: "GET",
                url: "/get-document-types", // Adjust route as needed
                success: function(data) {
                    var options = '<option value="">Select Document Type</option>';
                    $.each(data, function(index, value) {
                        options += '<option value="' + value.description + '">' + value.description + '</option>';
                    });
                    $('#otherDocDescription').html(options);
                },
                error: function() {
                    console.log('Error loading document types');
                    // Fallback or static options if endpoint fails or doesn't exist yet
                    var staticOptions = `
                        <option value="">Select Document Type</option>
                        <option value="NIC Copy">NIC Copy</option>
                        <option value="Billing Proof">Billing Proof</option>
                        <option value="Gramasewaka Certificate">Gramasewaka Certificate</option>
                        <option value="Other">Other</option>
                    `;
                    $('#otherDocDescription').html(staticOptions);
                }
            });


            // Add Bank Row
            $('#addBankBtn').on('click', function() {
                var bankName = $('#bank_name option:selected').text();
                if (!bankName) bankName = $('#bank_name').val();

                var accountName = $('#account_name').val();
                var accountNumber = $('#account_number').val();

                var branchCode = $('#branch').val(); // numeric code
                var bankCode = $('#bank_code').val();


                var removeBtn = $('<button type="button" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i></button>');
                removeBtn.on('click', function() {
                    $(this).closest('tr').remove();
                });

                var row = $('<tr>');
                row.append($('<td>').text(bankName));
                row.append($('<td>').text(accountName));
                row.append($('<td>').text(accountNumber));
                row.append($('<td>').text(branchCode));
                row.append($('<td>').text(bankCode));
                row.append($('<td>').append(removeBtn));

                $('#bank_table tbody').append(row);

                // Clear inputs
                $('#bank_name').val(null).trigger('change');
                $('#account_name').val('');
                $('#account_number').val('');
                $('#branch').val(null).trigger('change');
                $('#bank_code').val('');
            });
        };
    });
</script>
@endsection