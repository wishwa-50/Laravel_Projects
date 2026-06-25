@extends('layout.admin')

@section('head')
    <!-- Select2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

    <link href="/css/pages/customer.css" rel="stylesheet" />
    <link href="/css/pages/field-structure.css" rel="stylesheet" />
    <style>
        #customer-form {
            margin-top: -100px;
            margin-right: 30px !important;
            margin-left: 30px !important;
        }

        #section-occupation {
            margin-right: 35px !important;
            margin-left: 35px !important;
        }

        #section-documents {
            margin-right: 35px !important;
            margin-left: 35px !important;
        }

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

        /* Exact Match Styling */
        body {
            background-color: #f7f9fc !important;
        }

        .form-label-modern {
            text-transform: uppercase;
            font-size: 0.65rem;
            font-weight: 700;
            color: #6b7280;
            letter-spacing: 0.5px;
            margin-bottom: 0.3rem;
        }

        .form-control,
        .form-select {
            border: 1px solid #e5e7eb;
            border-radius: 0.375rem;
            padding: 0.5rem 0.75rem;
            font-size: 0.85rem;
            color: #374151;
            background-color: #ffffff;
            box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 0.15rem rgba(99, 102, 241, 0.25);
        }

        .card-modern {
            background: #ffffff;
            border-radius: 0.75rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.03);
            border: 1px solid #f3f4f6 !important;
        }

        .section-header {
            font-size: 0.85rem;
            letter-spacing: 0.5px;
        }

        .section-header i {
            color: #6366f1;
            font-size: 1.1rem;
        }
    </style>

    <!-- Select2 JavaScript -->
    @vite(['resources/js/app.js'])
    <!-- Image Compression Library -->
    <script type="text/javascript"
        src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.1/dist/browser-image-compression.js"></script>

    <!-- FFmpeg WASM for Video Compression -->
    <script src="https://cdn.jsdelivr.net/npm/@ffmpeg/ffmpeg@0.12.10/dist/umd/ffmpeg.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@ffmpeg/util@0.12.1/dist/umd/index.js"></script>

    <!-- Leaflet CSS & JS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css"
        integrity="sha512-Zcn6bjR/8RZbLEpLIeOwNtzREBAJnUKESxces60Mpoj+2okopSAcSUIUOseddDm0cxnGQzxIR7vJgsLZbdLE3w=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"
        integrity="sha512-BwHfrr4c9kmRkLw6iXFdzcdWV/PGkVgiIyIWLLlTSXzWQzxuSg4DiQUCpauz/EWjgk5TYQqX/kvn9pG1NpYfqg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Geoapify Geocoder Autocomplete -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@geoapify/geocoder-autocomplete@^1/styles/minimal.css">
    <script src="https://cdn.jsdelivr.net/npm/@geoapify/geocoder-autocomplete@^1/dist/index.min.js"></script>
@endsection

@section('content')
    <div class="px-2 px-md-4 pb-5 pt-4 mt-1" style="position: sticky; top: 2rem; z-index: 1020; pointer-events: none;">
        <!-- Unified Sticky Header & Stepper -->
        <div id="sticky-header-container" class="sticky-top-wrapper" style="pointer-events: auto;">
            <!-- Sticky Action Bar -->
            <div id="sticky-action" class="sticky-action mb-4 mt-2">
                <div class="card card-modern border-0 shadow-sm rounded-4">
                    <div class="card-body px-4 py-3">
                        <div class="row align-items-center">
                            <div class="col-sm-6">
                                <h5 class="mb-1 text-dark fw-bold" style="font-size: 1.15rem;">Lead Registration</h5>
                                <small class="text-secondary" style="font-size: 0.75rem;">
                                    <span class="text-danger fw-bold">*</span> Required information is sufficient for lead
                                    registration.
                                </small>
                            </div>
                            <div class="col-sm-6 text-sm-end">
                                @if(isset($customer) && $customer->id)
                                    <button type="button" class="btn btn-outline-primary rounded-pill px-4 fw-bold me-2"
                                        onclick="window.openKycPage({{ $customer->acc_center_cus_id }})">
                                        <i class="bi bi-shield-check me-1"></i> KYC
                                    </button>
                                @endif
                                <button type="submit" form="customer-form"
                                    class="btn btn-primary-common rounded-pill px-4 fw-bold shadow-sm"
                                    style="font-size: 0.85rem;">
                                    <i class="bi bi-check-lg me-1"></i>
                                    {{ isset($customer) ? 'Update Record' : 'Register Lead' }}
                                </button>
                                <button type="reset"
                                    class="btn btn-link text-dark text-decoration-none px-4 fw-bold btnClose ms-2"
                                    onclick="resetForm('customer-form')" style="font-size: 0.85rem;">
                                    <i class="bi bi-x-lg me-1"></i> Clear
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <!-- Main Grid for Form Content -->
    <form id="customer-form" method="POST"
        action="{{ isset($customer) ? route('leads.update', $customer->id) : route('leads.store') }}"
        enctype="multipart/form-data" class="js-confirm-submit" data-title="Submit Registration?"
        data-text="Are you sure you want to register this customer?" data-icon="warning"
        data-confirm-btn-text="Yes, Save Details" data-confirm-icon="question">
        @csrf
        @if(isset($customer))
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
                            <div class="text-uppercase fw-bold text-secondary d-flex align-items-center">
                                <div class="bg-indigo-subtle p-2 rounded-circle me-3"
                                    style="background-color: #e0e7ff; color: #4f46e5;">
                                    <i class="bi bi-person-vcard-fill text-indigo"></i>
                                </div>
                                <span style="letter-spacing: 0.5px;">PROFILE & IDENTITY</span>
                            </div>
                            <small class="fw-bold"
                                style="background-color: #f1f5f9; padding: 4px 12px; border-radius: 20px; font-size: 0.65rem; color: #64748b; letter-spacing: 0.5px;"><span
                                    class="text-danger me-1">*</span> REQUIRED</small>
                        </div>

                        <div class="row align-items-center mb-5">
                            <div class="col-md-3 text-center">
                                <div class="profile-avatar-wrapper position-relative d-inline-block rounded-circle mb-3"
                                    style="border: 3px solid #6366f1; padding: 4px; border-radius: 50%;">
                                    <div class="rounded-circle overflow-hidden bg-white d-flex align-items-center justify-content-center mx-auto"
                                        style="width: 100px; height: 100px; cursor: pointer;"
                                        onclick="openImageSelectionModal()">
                                        <img id="profile-preview"
                                            src="https://ui-avatars.com/api/?name=New+Customer&background=ffffff&color=6366f1&size=100&font-size=0.4&bold=true"
                                            alt="Profile" class="img-fluid w-100 h-100" style="object-fit: cover;">
                                    </div>
                                </div>
                                <div class="mt-1">
                                    <button type="button" class="btn btn-outline-info rounded-pill px-3 py-1 fw-semibold"
                                        style="font-size: 0.75rem; border-color: #22d3ee; color: #0284c7;"
                                        onclick="openImageSelectionModal()">
                                        <i class="bi bi-upload me-1"></i> Upload Photo
                                    </button>
                                </div>
                                <input type="file" id="customer_photo" name="customer_photo" class="d-none">
                                <input type="file" id="hidden_file_upload" accept="image/*" class="d-none"
                                    onchange="previewProfileImage(this)">
                                <input type="file" id="hidden_camera_upload" accept="image/*" capture="environment"
                                    class="d-none" onchange="previewProfileImage(this)">
                            </div>
                            <div class="col-md-9">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label for="title" class="form-label-modern">Title <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select select2" id="title" name="title">
                                            <option value="" selected disabled>Select</option>
                                            <option {{ isset($customer) && $customer->title == 'Mr' ? 'selected' : '' }}>
                                                Mr</option>
                                            <option {{ isset($customer) && $customer->title == 'Ms.' ? 'selected' : '' }}>
                                                Ms.</option>
                                            <option {{ isset($customer) && $customer->title == 'Mrs' ? 'selected' : '' }}>
                                                Mrs</option>
                                            <option {{ isset($customer) && $customer->title == 'Dr' ? 'selected' : '' }}>
                                                Dr</option>
                                            <option {{ isset($customer) && $customer->title == 'Rev' ? 'selected' : '' }}>
                                                Rev</option>
                                        </select>
                                    </div>
                                    <div class="col-md-9">
                                        <label for="full_name" class="form-label-modern">Full Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="full_name" name="full_name" class="form-control"
                                            placeholder="Full Name" value="{{ $customer->full_name ?? '' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="first_name" class="form-label-modern">First Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="first_name" name="first_name" class="form-control"
                                            placeholder="First Name" value="{{ $customer->first_name ?? '' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label for="last_name" class="form-label-modern">Last Name <span
                                                class="text-danger">*</span></label>
                                        <input type="text" id="last_name" name="last_name" class="form-control"
                                            placeholder="Last Name" value="{{ $customer->last_name ?? '' }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-md-12">
                                <label for="name_with_initials" class="form-label-modern">Name with Initials <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="name_with_initials" name="name_with_initials" class="form-control"
                                    placeholder="Name with Initials" value="{{ $customer->name_with_initials ?? '' }}">
                            </div>
                            <div class="col-md-4">
                                <label for="new_nic" class="form-label-modern">NIC Number <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="new_nic" name="new_nic" class="form-control"
                                    oninput="validateNIC(this)" maxlength="12" placeholder="NIC Number"
                                    value="{{ $customer->new_nic ?? '' }}">
                            </div>
                            <div class="col-md-4">
                                <label for="dob" class="form-label-modern">Date of Birth <span
                                        class="text-danger">*</span></label>
                                <input type="text" id="dob" name="dob" class="form-control flatpickr-input"
                                    placeholder="YYYY-MM-DD" value="{{ $customer->dob ?? '' }}">
                            </div>
                            <div class="col-md-2">
                                <label for="gender" class="form-label-modern">Gender <span
                                        class="text-danger">*</span></label>
                                <select class="form-select select2" id="gender" name="gender">
                                    <option value="">Select</option>
                                    <option value="Male" {{ isset($customer) && $customer->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                    <option value="Female" {{ isset($customer) && $customer->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                </select>
                            </div>
                            <div class="col-md-2">
                                <label for="civil_status" class="form-label-modern">Status <span
                                        class="text-danger">*</span></label>
                                <select class="form-select select2" id="civil_status" name="civil_status">
                                    <option value="" selected disabled>Select</option>
                                    <option {{ isset($customer) && $customer->civil_status == 'Married' ? 'selected' : '' }}>
                                        Married</option>
                                    <option {{ isset($customer) && $customer->civil_status == 'Single' ? 'selected' : '' }}>
                                        Single</option>
                                    <option {{ isset($customer) && $customer->civil_status == 'Seperated' ? 'selected' : '' }}>Seperated</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>


                {{-- PROFESSION & INCOME --}}
                <div class="card-modern mb-4" id="section-occupation">
                    <div class="card-body p-4">
                        <div class="section-header text-uppercase fw-bold text-secondary mb-4 d-flex align-items-center">
                            <div class="bg-indigo-subtle p-2 rounded-circle me-3"
                                style="background-color: #f3e8ff; color: #9333ea;">
                                <i class="bi bi-briefcase-fill text-purple"></i>
                            </div>
                            <span style="letter-spacing: 0.5px;">PROFESSIONAL PROFILE</span>
                        </div>

                        <div class="bg-light p-4 rounded-4 mb-4 border border-light shadow-sm">
                            <h6 class="fw-bold mb-3 text-dark small text-uppercase opacity-75">Add New Engagement</h6>
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label for="occu_type" class="form-label-modern">Engagement Type</label>
                                    <select id="occu_type" class="form-select border-0 shadow-sm">
                                        <option value="Job">Job / Employment</option>
                                        <option value="Own Business" selected>Business Ownership</option>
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

                                <div class="col-md-3">
                                    <label class="form-label-modern">Start Date</label>
                                    <input type="text" id="occu_from"
                                        class="form-control border-0 shadow-sm flatpickr-input" placeholder="Commencement">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label-modern">End Date (If Applicable)</label>
                                    <input type="text" id="occu_to" class="form-control border-0 shadow-sm flatpickr-input"
                                        placeholder="Present">
                                </div>

                                <div class="col-12 business-only">
                                    <div class="row g-3">
                                        <div class="col-md-4">
                                            <label class="form-label-modern">Business Registration</label>
                                            <input type="text" id="occu_br_no" class="form-control border-0 shadow-sm"
                                                placeholder="BR Number">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="business_category_id" class="form-label-modern">Business
                                                Category</label>
                                            <select name="business_category_id" id="business_category_id"
                                                class="form-select border-0 shadow-sm">
                                                <option value="">Select Category</option>
                                                @foreach($businessCategories ?? [] as $category)
                                                    <option value="{{ $category->id }}" {{ (isset($customer->business_category_id) && $customer->business_category_id == $category->id) ? 'selected' : '' }}>
                                                        {{ $category->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4 d-flex align-items-center">
                                            <div class="form-check mb-0">
                                                <input class="form-check-input" type="checkbox" id="occu_owns_bank_account"
                                                    value="1">
                                                <label class="form-check-label form-label-modern"
                                                    for="occu_owns_bank_account" style="margin-left:5px">
                                                    Owns Current Bank Account
                                                </label>
                                            </div>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label-modern">Business Premises Address</label>
                                            <input type="text" id="bus_address_line_1"
                                                class="form-control border-0 shadow-sm" placeholder="Business Address"
                                                value="{{ $customer->bus_address_line_1 ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" id="bus_address_line_2" name="bus_address_line_2"
                                                class="form-control border-0 shadow-sm mt-3" placeholder="Street name"
                                                value="{{ $customer->bus_address_line_2 ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <input type="text" id="bus_address_line_3" name="bus_address_line_3"
                                                class="form-control border-0 shadow-sm mt-3" placeholder="City"
                                                value="{{ $customer->bus_address_line_3 ?? '' }}">
                                        </div>

                                        <div class="col-md-6">
                                            <label for="bus_province" class="form-label-modern">Province</label>
                                            <select id="bus_province" class="form-select border-0 shadow-sm">
                                                <option value="">Select Province</option>
                                                @if(isset($provinces) && count($provinces) > 0)
                                                    @foreach($provinces as $p)
                                                        <option value="{{ $p['id'] }}" {{ isset($customer) && $customer->bus_province == $p['id'] ? 'selected' : '' }}>
                                                            {{ $p['name_en'] }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>
                                        <div class="col-md-6">
                                            <label for="bus_city" class="form-label-modern">City</label>
                                            <select id="bus_city" class="form-select border-0 shadow-sm">
                                                <option value="">Select City / Town</option>
                                                @if(isset($cities) && count($cities) > 0)
                                                    @foreach($cities as $city)
                                                        <option value="{{ $city['id'] }}" {{ isset($customer) && $customer->bus_city == $city['id'] ? 'selected' : '' }}>
                                                            {{ $city['name_en'] }}
                                                        </option>
                                                    @endforeach
                                                @endif
                                            </select>
                                        </div>

                                        <div class="col-md-4">
                                            <label class="form-label-modern">Business Contact No</label>
                                            <input type="text" id="occu_contact_no" class="form-control border-0 shadow-sm"
                                                placeholder="Contact Number">
                                        </div>
                                        <!-- <div class="col-md-4">
                                                                                    <label class="form-label-modern">Business Email</label>
                                                                                    <input type="email" id="occu_email" class="form-control border-0 shadow-sm"
                                                                                        placeholder="Email Address">
                                                                                </div>
                                                                                <div class="col-md-4">
                                                                                    <label class="form-label-modern">Started Year</label>
                                                                                    <input type="number" id="occu_business_started_year"
                                                                                        class="form-control border-0 shadow-sm" placeholder="YYYY">
                                                                                </div> -->

                                        <div class="col-12 mt-3 border-top pt-3">
                                            <label
                                                class="form-label-modern d-flex justify-content-between align-items-center mb-2">
                                                <span>Map Coordinates (Latitude & Longitude)</span>
                                                <div class="d-flex gap-2">
                                                    <button type="button" class="btn btn-sm btn-outline-success py-1"
                                                        id="btn_view_google_map_bus" onclick="openGoogleMapModal('bus')">
                                                        <i class="bi bi-map"></i> View Google Map
                                                    </button>
                                                    <button type="button" class="btn btn-sm btn-outline-primary py-1"
                                                        id="btn_get_current_loc_bus">
                                                        <i class="bi bi-geo-alt"></i> Current Location
                                                    </button>
                                                </div>
                                            </label>

                                            <div class="mb-2" style="position: relative; z-index: 1050;">
                                                <div id="autocomplete_bus" class="autocomplete-container"
                                                    style="width: 100%;">
                                                </div>
                                                <input type="hidden" id="map_search_input_bus" class="form-control">
                                            </div>
                                            <div id="location_map_bus"
                                                style="height: 300px; width: 100%; border-radius: 8px; border: 1px solid #e5e7eb; margin-bottom: 15px;">
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label-modern">Latitude</label>
                                                    <input type="text" id="bus_latitude" class="form-control bg-light"
                                                        placeholder="e.g. 6.9271"
                                                        value="{{ $customer->bus_latitude ?? '' }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-modern">Longitude</label>
                                                    <input type="text" id="bus_longitude" class="form-control bg-light"
                                                        placeholder="e.g. 79.8612"
                                                        value="{{ $customer->bus_longitude ?? '' }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>


                                <div class="col-md-6 d-flex align-items-end">
                                    <button type="button"
                                        class="btn btn-primary-common w-100 fw-bold py-2 rounded-3 shadow-sm"
                                        id="addOccupationBtn">
                                        <i class="bi bi-plus-lg me-2"></i> Add Professional Context
                                    </button>
                                </div>
                            </div>
                        </div>

                        @php
                            $merged_occupations = collect($customer->occupations ?? []);
                            if (isset($customer) && $customer->bus_address_line_1) {
                                $externalBusiness = (object) [
                                    'type' => 'Own Business',
                                    'designation' => 'Principal / Owner',
                                    'br_no' => $customer->br_no ?? '',
                                    'business_address_01' => $customer->bus_address_line_1,
                                    'province' => $customer->bus_province,
                                    'city' => $customer->bus_city,
                                    'latitude' => $customer->bus_latitude,
                                    'longitude' => $customer->bus_longitude,
                                    'monthly_salary_income' => 0,
                                    'from_date' => $customer->created_at_lead ?? 'N/A',
                                    'to_date' => 'Present',
                                    'is_external' => true,
                                    'business_category_id' => $customer->business_category_id,
                                    'owns_bank_account' => 0,
                                    'contact_no' => $customer->contact_no_01 ?? '',
                                    'email' => $customer->email ?? '',
                                    'business_started_year' => $customer->business_started_year ?? ''
                                ];
                                $merged_occupations->prepend($externalBusiness);
                            }
                        @endphp

                        <div id="occupation_cards_container" class="row g-3">
                            @foreach($merged_occupations as $index => $occu)
                                <div class="col-md-6 occupation-card-wrapper" data-index="{{ $index }}">
                                    <div
                                        class="card border-0 shadow-sm rounded-4 h-100 {{ isset($occu->is_external) && $occu->is_external ? 'bg-info-subtle' : 'bg-white' }}">
                                        <div class="card-body p-3">
                                            <div class="d-flex justify-content-between align-items-start mb-3">
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-primary-subtle p-2 rounded-circle me-3 text-primary">
                                                        <i
                                                            class="bi {{ $occu->type == 'Own Business' ? 'bi-building' : 'bi-briefcase' }}"></i>
                                                    </div>
                                                    <div>
                                                        <span
                                                            class="badge bg-white shadow-sm text-primary border px-3 py-1 rounded-pill mb-1">{{ $occu->type }}</span>
                                                        <h6 class="fw-bold mb-0 text-dark">{{ $occu->designation }}</h6>
                                                    </div>
                                                </div>
                                                <button type="button"
                                                    class="btn btn-icon btn-light-danger remove-occu-btn rounded-circle">
                                                    <i class="bi bi-trash"></i>
                                                </button>
                                            </div>

                                            <div class="row g-2 mb-3">
                                                <div class="col-6">
                                                    <small class="text-muted d-block">Monthly Income</small>
                                                    <span class="fw-bold text-primary">Rs.
                                                        {{ number_format($occu->monthly_salary_income, 2) }}</span>
                                                </div>
                                                <div class="col-6">
                                                    <small class="text-muted d-block">Period</small>
                                                    <span class="small">{{ $occu->from_date }} -
                                                        {{ $occu->to_date ?: 'Present' }}</span>
                                                </div>
                                            </div>

                                            @if($occu->type == 'Own Business')
                                                @php
                                                    $categoryName = collect($businessCategories ?? [])->firstWhere('id', $occu->business_category_id)->name ?? 'N/A';
                                                    $provinceName = collect($provinces ?? [])->firstWhere('id', $occu->province)->name_en ?? 'N/A';
                                                    $cityName = collect($cities ?? [])->firstWhere('id', $occu->city)->name_en ?? 'N/A';
                                                @endphp
                                                <div class="bg-light p-2 rounded-3 mb-2">
                                                    <div class="mb-1">
                                                        <small class="text-muted"><i class="bi bi-tag me-1"></i>Category:</small>
                                                        <span class="small fw-semibold">{{ $categoryName }}</span>
                                                    </div>
                                                    <div class="mb-1">
                                                        <small class="text-muted"><i class="bi bi-hash me-1"></i>BR No:</small>
                                                        <span class="small fw-semibold">{{ $occu->br_no }}</span>
                                                    </div>
                                                    @if($occu->business_address_01)
                                                        <div class="mb-1">
                                                            <small class="text-muted"><i class="bi bi-geo-alt me-1"></i>Address:</small>
                                                            <span class="small d-block">{{ $occu->business_address_01 }}</span>
                                                        </div>
                                                    @endif
                                                    <div class="row g-0 mt-1 pb-1 border-top pt-1">
                                                        <div class="col-6">
                                                            <small class="text-muted d-block"
                                                                style="font-size: 0.65rem;">Province</small>
                                                            <span class="small">{{ $provinceName }}</span>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <small class="text-muted d-block"
                                                                style="font-size: 0.65rem;">City</small>
                                                            <span class="small">{{ $cityName }}</span>
                                                        </div>
                                                    </div>

                                                    @if(($occu->contact_no ?? '') || ($occu->email ?? '') || ($occu->business_started_year ?? ''))
                                                        <div class="border-top pt-1 mt-1">
                                                            @if($occu->contact_no ?? '')
                                                                <div class="small text-muted"><i
                                                                        class="bi bi-telephone me-1"></i>{{ $occu->contact_no }}</div>
                                                            @endif
                                                            @if($occu->email ?? '')
                                                                <div class="small text-muted"><i
                                                                        class="bi bi-envelope me-1"></i>{{ $occu->email }}
                                                                </div>
                                                            @endif
                                                            @if($occu->business_started_year ?? '')
                                                                <div class="small text-muted"><i class="bi bi-calendar-check me-1"></i>Est.
                                                                    {{ $occu->business_started_year }}
                                                                </div>
                                                            @endif
                                                        </div>
                                                    @endif

                                                    <div class="row g-0 pt-1">
                                                        <div class="col-6">
                                                            <small class="text-muted d-block"
                                                                style="font-size: 0.65rem;">Latitude</small>
                                                            <span
                                                                class="small text-secondary fw-semibold">{{ $occu->latitude ?: 'N/A' }}</span>
                                                        </div>
                                                        <div class="col-6 text-end">
                                                            <small class="text-muted d-block"
                                                                style="font-size: 0.65rem;">Longitude</small>
                                                            <span
                                                                class="small text-secondary fw-semibold">{{ $occu->longitude ?: 'N/A' }}</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                @if(!(isset($occu->is_external) && $occu->is_external))
                                                    <div class="form-check mt-2">
                                                        <input class="form-check-input owns-bank-checkbox" type="checkbox"
                                                            name="occupations[{{ $index }}][owns_bank_account]" value="1" {{ $occu->owns_bank_account == 1 ? 'checked' : '' }} id="bank_chk_{{ $index }}">
                                                        <label class="form-check-label small text-muted"
                                                            for="bank_chk_{{ $index }}">Owns Bank
                                                            A/C</label>
                                                    </div>
                                                @endif
                                            @endif

                                            @if(!(isset($occu->is_external) && $occu->is_external))
                                                <input type="hidden" name="occupations[{{ $index }}][type]"
                                                    value="{{ $occu->type }}">
                                                <input type="hidden" name="occupations[{{ $index }}][br_no]"
                                                    value="{{ $occu->br_no }}">
                                                <input type="hidden" name="occupations[{{ $index }}][business_address_01]"
                                                    value="{{ $occu->business_address_01 }}">
                                                <input type="hidden" name="occupations[{{ $index }}][business_address_02]"
                                                    value="{{ $occu->business_address_02 }}">
                                                <input type="hidden" name="occupations[{{ $index }}][business_address_03]"
                                                    value="{{ $occu->business_address_03 }}">
                                                <input type="hidden" name="occupations[{{ $index }}][contact_no]"
                                                    value="{{ $occu->contact_no }}">
                                                <input type="hidden" name="occupations[{{ $index }}][email]"
                                                    value="{{ $occu->email }}">
                                                <input type="hidden" name="occupations[{{ $index }}][longitude]"
                                                    value="{{ $occu->longitude }}">
                                                <input type="hidden" name="occupations[{{ $index }}][latitude]"
                                                    value="{{ $occu->latitude }}">
                                                <input type="hidden" name="occupations[{{ $index }}][city]"
                                                    value="{{ $occu->city }}">
                                                <input type="hidden" name="occupations[{{ $index }}][province]"
                                                    value="{{ $occu->province }}">
                                                <input type="hidden" name="occupations[{{ $index }}][business_category_id]"
                                                    value="{{ $occu->business_category_id }}">
                                                <input type="hidden" name="occupations[{{ $index }}][business_started_year]"
                                                    value="{{ $occu->business_started_year ?? '' }}">
                                                {{-- Removed duplicate hidden input for bank account as it's now a checkbox --}}
                                                <input type="hidden" name="occupations[{{ $index }}][designation]"
                                                    value="{{ $occu->designation }}">
                                                <input type="hidden" name="occupations[{{ $index }}][monthly_salary_income]"
                                                    value="{{ $occu->monthly_salary_income }}">
                                                <input type="hidden" name="occupations[{{ $index }}][from_date]"
                                                    value="{{ $occu->from_date }}">
                                                <input type="hidden" name="occupations[{{ $index }}][to_date]"
                                                    value="{{ $occu->to_date }}">
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>


            </div>

            <!-- Right Column: System & Supplemental Info -->
            <div class="col-lg-4">


                {{-- CONTACT DETAILS --}}
                <div class="card-modern shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="text-uppercase fw-bold text-secondary d-flex align-items-center mb-3"
                            style="font-size: 0.85rem; letter-spacing: 0.5px;">
                            <i class="bi bi-telephone me-2" style="color: #6b7280; font-size: 1.1rem;"></i> CONTACT INFO
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="contact_no_01" class="form-label-modern">Mobile Primary <span
                                        class="text-danger">*</span></label>
                                <input type="tel" id="contact_no_01" name="contact_no_01" class="form-control"
                                    oninput="validateMobileNumber(this)" maxlength="10" placeholder="07XXXXXXXX"
                                    value="{{ $customer->contact_no_01 ?? '' }}">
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
                            <!-- <div class="col-12">
                                                                                                                                                                                                                                                                    <label for="email" class="form-label-modern">Email Address</label>
                                                                                                                                                                                                                                                                    <input type="email" id="email" name="email" class="form-control"
                                                                                                                                                                                                                                                                        placeholder="example@email.com" value="{{ $customer->email ?? '' }}">
                                                                                                                                                                                                                                                                </div> -->
                        </div>
                    </div>
                </div>

                {{-- SYSTEM INFORMATION --}}
                <div class="card-modern shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="text-uppercase fw-bold text-secondary d-flex align-items-center mb-3"
                            style="font-size: 0.85rem; letter-spacing: 0.5px;">
                            <i class="bi bi-cpu me-2" style="color: #6b7280; font-size: 1.1rem;"></i> SYSTEM CONTEXT
                        </div>
                        <div class="mb-4 p-3 bg-light rounded-3">
                            <label for="customer_code" class="form-label-modern text-primary small">Lead ID</label>
                            <input type="text" id="customer_code" name="customer_code"
                                class="form-control border-0 bg-transparent fw-bold fs-5 p-0" placeholder="Generating..."
                                readonly value="{{ $customer->customer_code ?? '' }}">
                            <div id="customer_code_container">
                                <label id="formatted_num_use" hidden></label>
                                <label id="formatted_num" style="color: red; display: none;"></label>
                            </div>
                        </div>
                        <div class="mb-0">
                            <label for="route" class="form-label-modern">Route / Region <span
                                    class="text-danger">*</span></label>
                            <select class="form-select" id="route" name="route_id">
                                <option value="" selected disabled>Select Route</option>
                                @if(isset($routes) && count($routes) > 0)
                                    @foreach($routes as $route)
                                        <option value="{{ $route->id_route }}" {{ isset($customer) && $customer->route_id == $route->id_route ? 'selected' : '' }}>{{ $route->name }}
                                            ({{ $route->root_code }})</option>
                                    @endforeach
                                @endif
                            </select>
                        </div>
                    </div>
                </div>


                {{-- REQUESTED LOAN DATA --}}
                <div class="card-modern shadow-sm border-0 rounded-4 mb-4" id="section-loan-data">
                    <div class="card-body p-4">
                        <div class="text-uppercase fw-bold text-secondary d-flex align-items-center mb-3"
                            style="font-size: 0.85rem; letter-spacing: 0.5px;">
                            <i class="bi bi-cash-stack me-2" style="color: #6b7280; font-size: 1.1rem;"></i> REQUESTED LOAN
                            DATA
                        </div>
                        <div class="row g-3">
                            <div class="col-12">
                                <label for="loan_amount" class="form-label-modern">Expected Loan Amount <span
                                        class="text-danger">*</span></label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <span class="input-group-text border-0 bg-white">Rs.</span>
                                    <input type="number" id="loan_amount" name="loan_amount" class="form-control border-0"
                                        placeholder="0.00" value="{{ $customer->loan_amount ?? '' }}">
                                </div>
                            </div>


                            <div class="col-12">
                                <label for="period" class="form-label-modern">Expected Loan Period <span
                                        class="text-danger">*</span></label>
                                <div class="input-group shadow-sm rounded-3 overflow-hidden">
                                    <input type="text" id="period" name="period" class="form-control border-0"
                                        placeholder="3 months" value="{{ $customer->loan_period ?? '' }}">
                                </div>
                            </div>
                            <div class="col-12">
                                <label for="collection_type" class="form-label-modern">Collection Type <span
                                        class="text-danger">*</span></label>
                                <select class="form-select select2" id="collection_type" name="collection_type">
                                    <option value="" selected disabled>Select Type</option>
                                    <option value="daily" {{ isset($customer) && $customer->collection_type == 'daily' ? 'selected' : '' }}>Daily</option>
                                    <option value="weekly" {{ isset($customer) && $customer->collection_type == 'weekly' ? 'selected' : '' }}>Weekly</option>
                                    <option value="bi-weekly" {{ isset($customer) && $customer->collection_type == 'bi-weekly' ? 'selected' : '' }}>Bi-Weekly</option>
                                </select>
                            </div>
                            <div class="col-12">
                                <label for="type" class="form-label-modern">Loan Type <span
                                        class="text-danger">*</span></label>
                                <select class="form-select select2" id="type" name="type">
                                    <option value="" selected disabled>Select Type</option>
                                    <option value="individual" {{ isset($customer) && $customer->type == 'individual' ? 'selected' : '' }}>Individual</option>
                                    <option value="group" {{ isset($customer) && $customer->type == 'group' ? 'selected' : '' }}>
                                        Group</option>
                                    <option value="business" {{ isset($customer) && $customer->type == 'business' ? 'selected' : '' }}>Business</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- NOTES --}}
                <div class="card-modern shadow-sm border-0 rounded-4 mb-4">
                    <div class="card-body p-4">
                        <div class="text-uppercase fw-bold text-secondary d-flex align-items-center mb-3"
                            style="font-size: 0.85rem; letter-spacing: 0.5px;">
                            <i class="bi bi-chat-left-text me-2" style="color: #6b7280; font-size: 1.1rem;"></i> REMARKS
                        </div>
                        <textarea class="form-control" placeholder="Enter any specific notes about this lead..." id="note"
                            name="note" style="min-height: 100px;">{{ $customer->note ?? '' }}</textarea>
                    </div>
                </div>
            </div>
        </div>
        <!-- End of Top Row (Identity & System) -->

        {{-- HOME ADDRESS & LOCATION --}}
        <div class="card-modern mb-4" id="section-address">
            <div class="card-body p-4">
                <div class="section-header text-uppercase fw-bold text-secondary mb-4 d-flex align-items-center">
                    <div class="bg-indigo-subtle p-2 rounded-circle me-3"
                        style="background-color: #f3e8ff; color: #9333ea;">
                        <i class="bi bi-geo-alt-fill text-purple"></i>
                    </div>
                    <span style="letter-spacing: 0.5px;">HOME ADDRESS & LOCATION</span>
                </div>

                <div class="row g-4">
                    <div class="col-12">
                        <label class="form-label-modern">Address <span class="text-danger">*</span></label>
                        <div class="row g-2">
                            <div class="col-md-4"><input type="text" id="per_address_line_1" name="per_address_line_1"
                                    class="form-control" placeholder="House/building number"
                                    value="{{ $customer->per_address_line_1 ?? '' }}"></div>
                            <div class="col-md-4"><input type="text" id="per_address_line_2" name="per_address_line_2"
                                    class="form-control" placeholder="Street name"
                                    value="{{ $customer->per_address_line_2 ?? '' }}"></div>
                            <div class="col-md-4"><input type="text" id="per_address_line_3" name="per_address_line_3"
                                    class="form-control" placeholder="City"
                                    value="{{ $customer->per_address_line_3 ?? '' }}"></div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="postal_province" class="form-label-modern">Province</label>
                                <select id="postal_province" name="postal_province" class="form-select">
                                    <option value="">Select Province</option>
                                    @if(isset($provinces) && count($provinces) > 0)
                                        @foreach($provinces as $p)
                                            <option value="{{ $p['id'] }}" {{ isset($customer) && $customer->postal_province == $p['id'] ? 'selected' : '' }}>
                                                {{ $p['name_en'] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-6">
                                <label for="postal_city" class="form-label-modern">City <span
                                        class="text-danger">*</span></label>
                                <select id="postal_city" name="postal_city" class="form-select">
                                    <option value="">Select City / Town</option>
                                    @if(isset($cities) && count($cities) > 0)
                                        @foreach($cities as $city)
                                            <option value="{{ $city['id'] }}" {{ isset($customer) && $customer->postal_city == $city['id'] ? 'selected' : '' }}>
                                                {{ $city['name_en'] }}
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                        </div>
                        <div class="row g-3 mt-3 border-top pt-3">
                            <div class="col-12">
                                <label class="form-label-modern d-flex justify-content-between align-items-center mb-2">
                                    <span>Map Coordinates (Latitude & Longitude)</span>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-sm btn-outline-success py-1"
                                            id="btn_view_google_map" onclick="openGoogleMapModal()">
                                            <i class="bi bi-map"></i> View Google Map
                                        </button>
                                        <button type="button" class="btn btn-sm btn-outline-primary py-1"
                                            id="btn_get_current_loc">
                                            <i class="bi bi-geo-alt"></i> Current Location
                                        </button>
                                    </div>
                                </label>

                                <div class="mb-2" style="position: relative; z-index: 1050;">
                                    <div id="autocomplete" class="autocomplete-container" style="width: 100%;">
                                    </div>
                                    <input type="hidden" id="map_search_input" class="form-control">
                                </div>
                                <div id="location_map"
                                    style="height: 300px; width: 100%; border-radius: 8px; border: 1px solid #e5e7eb; margin-bottom: 15px;">
                                </div>

                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label-modern">Latitude</label>
                                        <input type="text" id="latitude" name="latitude" class="form-control bg-light"
                                            placeholder="e.g. 6.9271" value="{{ $customer->latitude ?? '' }}">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label-modern">Longitude</label>
                                        <input type="text" id="longitude" name="longitude" class="form-control bg-light"
                                            placeholder="e.g. 79.8612" value="{{ $customer->longitude ?? '' }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>



        <div class="row g-4 mb-5">
            {{-- VERIFICATION DOCUMENTS --}}
            <div class="col-md-6">
                <div class="card-modern shadow-sm border-0 rounded-4 h-100" id="section-documents">
                    <div class="card-body p-4 d-flex flex-column">
                        <div class="text-uppercase fw-bold text-secondary mb-4 d-flex align-items-center"
                            style="font-size: 0.85rem; letter-spacing: 0.5px;">
                            <div class="p-2 rounded-circle me-3" style="background-color: #cffafe; color: #06b6d4;">
                                <i class="bi bi-file-earmark-check-fill text-cyan"></i>
                            </div>
                            VERIFICATION DOCUMENTS / FOOTAGES
                        </div>

                        <div class="bg-light p-3 rounded-4 mb-4 border border-light">
                            <label class="form-label-modern small mb-2 opacity-75">Select Document/Image/Video
                                Category</label>
                            <select class="form-select mb-3 border-0 shadow-sm" id="document_type_select">
                                <option value="" selected disabled>Choose Document...</option>
                                @foreach($documentTypes ?? [] as $type)
                                    @php
                                        $val = is_object($type) ? ($type->category ?? '') : (is_array($type) ? ($type['description'] ?? '') : $type);
                                    @endphp
                                    <option value="{{ $val }}">{{ $val }}</option>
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
                                    @foreach($customer->merged_documents ?? [] as $index => $doc)
                                        <tr>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <i class="bi bi-file-earmark-pdf text-danger me-2 fs-5"></i>
                                                    <span class="small fw-semibold">{{ $doc->name }}</span>
                                                </div>
                                                @if(!(isset($doc->is_external) && $doc->is_external))
                                                    <input type="hidden" name="documents[{{ $index }}][name]"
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
                            style="font-size: 0.85rem; letter-spacing: 0.5px;">
                            <div class="p-2 rounded-circle me-3" style="background-color: #e0e7ff; color: #4f46e5;">
                                <i class="bi bi-bank2 text-indigo"></i>
                            </div>
                            BANKING ACCOUNTS
                        </div>

                        <div class="bg-light p-3 rounded-4 mb-4 border border-light">
                            <div class="row g-2">
                                <div class="col-12">
                                    <select id="bank_name" class="form-select select2 border-0 shadow-sm">
                                        <option value="">Choose Institution...</option>
                                        @foreach($banks ?? [] as $b)
                                            <option value="{{ $b['code'] }}">{{ $b['name'] }}</option>
                                        @endforeach
                                    </select>
                                    <input type="hidden" id="bank_code">
                                </div>
                                <div class="col-md-7"><input type="number" id="account_number"
                                        class="form-control border-0 shadow-sm" placeholder="Account Number"></div>
                                <div class="col-md-5"><input type="text" id="branch" class="form-control border-0 shadow-sm"
                                        placeholder="Branch"></div>
                                <div class="col-12">
                                    <div class="d-flex gap-2">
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
                                <tbody class="border-top-0">
                                    @foreach($customer->merged_bank_accounts ?? [] as $index => $bank)
                                        <tr>
                                            <td>
                                                <div class="fw-bold small text-dark">{{ $bank->bank_name }}</div>
                                                <div class="text-muted" style="font-size: 0.7rem;">{{ $bank->account_no }}</div>
                                                @if(!(isset($bank->is_external) && $bank->is_external))
                                                    <input type="hidden" name="bank_accounts[{{ $index }}][bank_name]"
                                                        value="{{ $bank->bank_name }}">
                                                    <input type="hidden" name="bank_accounts[{{ $index }}][bank_code]"
                                                        value="{{ $bank->bank_code }}">
                                                    <input type="hidden" name="bank_accounts[{{ $index }}][account_name]"
                                                        value="{{ $bank->account_name }}">
                                                    <input type="hidden" name="bank_accounts[{{ $index }}][account_no]"
                                                        value="{{ $bank->account_no }}">
                                                @endif
                                            </td>
                                            <td class="text-end pe-0">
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
                            <div class="text-muted smaller">All records are encrypted and stored following industry
                                standards.
                            </div>
                        </div>
                    </div>
                    <div class="d-flex gap-3">
                        <button type="reset" class="btn btn-link text-muted fw-bold text-decoration-none px-4"
                            onclick="resetForm('customer-form')">Discard Changes</button>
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

        <!-- Video Compression Progress Overlay -->
        <div id="video-compression-overlay"
            style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 9999; flex-direction: column; justify-content: center; align-items: center; color: white;">
            <div class="spinner-border text-primary" role="status" style="width: 4rem; height: 4rem; margin-bottom: 20px;">
                <span class="visually-hidden">Loading...</span>
            </div>
            <h4 class="mb-3">Compressing Video...</h4>
            <div class="progress w-50 mb-2">
                <div id="video-progress-bar" class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                    role="progressbar" style="width: 0%">0%</div>
            </div>
            <small class="text-light" id="video-progress-text">Please keep this tab open and do not refresh.</small>
        </div>

    </div>

@endsection

@section('script')

    {{-- Select2 JS is now loaded globally in scripts.blade.php --}}

    <script>
        window.routes = {
            customerFormData: "{{ route('leads.form-data') }}",
            getDocumentTypes: "{{ route('leads.get-document-types') }}"
        };
    </script>

    {{-- Note: validate.js and group.js might be legacy or missing. If they don't exist, remove them.
    For now, we leave them but user should verify.
    common.js is loaded via Vite below. --}}
    {{--
    <script src="/JS/validate.js"></script> --}}
    {{--
    <script src="/JS/group.js"></script> --}}

    {{-- Load Custom Scripts via Vite --}}
    @vite(['resources/js/common.js', 'resources/js/customer.js'])

    <script>
        // Expose scrollToSection globally
        window.scrollToSection = function (sectionId) {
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

        document.addEventListener('DOMContentLoaded', function () {
            // --- Fetch Route for Selected City (Business) ---
            $('#bus_city').on('change', function () {
                var cityId = $(this).val();
                if (cityId) {
                    $.ajax({
                        url: '{{ route("customerslead.getRouteForCity") }}',
                        type: "GET",
                        data: {
                            city_id: cityId
                        },
                        success: function (data) {
                            if (data.success && data.item && data.item.length > 0) {
                                var routeId = data.item[0].root_id;
                                if (routeId) {
                                    $('#route').val(routeId).trigger('change');
                                }
                            }
                        },
                        error: function (err) {
                            console.error('Error fetching route for city:', err);
                        }
                    });
                }
            });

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

        // Global variables for maps and markers
        let map, marker, mapBus, markerBus;

        function updateMapFromInputs(type = 'home') {
            const prefix = type === 'bus' ? 'bus_' : '';
            const m = type === 'bus' ? mapBus : map;
            const mk = type === 'bus' ? markerBus : marker;
            const latId = prefix + 'latitude';
            const lngId = prefix + 'longitude';
            const searchId = 'map_search_input' + (type === 'bus' ? '_bus' : '');
            const autoInput = type === 'bus' ? autocompleteInputBus : autocompleteInput;

            if (!m || !mk) return;

            const latVal = parseFloat(document.getElementById(latId).value);
            const lngVal = parseFloat(document.getElementById(lngId).value);

            // Validate if they are actual numbers and within valid coordinates range
            if (!isNaN(latVal) && !isNaN(lngVal) && latVal >= -90 && latVal <= 90 && lngVal >= -180 && lngVal <= 180) {
                const pos = [latVal, lngVal];
                m.setView(pos, 15);
                mk.setLatLng(pos);
                geocodePosition(latVal, lngVal, type);

                // Clear address inputs when coordinates are manually entered
                const searchInput = document.getElementById(searchId);
                if (searchInput) {
                    searchInput.value = '';
                }

                // Clear the Geoapify autocomplete input field if it exists
                if (autoInput) {
                    autoInput.setValue('');
                }
            }
        }

        function openGoogleMapModal(type = 'home') {
            const prefix = type === 'bus' ? 'bus_' : '';
            const lat = document.getElementById(prefix + 'latitude')?.value;
            const lng = document.getElementById(prefix + 'longitude')?.value;

            if (lat && lng) {
                // Construct the Google Maps URL
                const mapUrl = `https://www.google.com/maps?q=${lat},${lng}`;
                // Open in a new tab
                window.open(mapUrl, '_blank');
            } else {
                alert('Please provide latitude and longitude coordinates first to view them on the map.');
            }
        }

        // Get Current Location Logic
        function getCurrentLocation(type = 'home') {
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (position) => {
                        const lat = position.coords.latitude;
                        const lng = position.coords.longitude;
                        const m = type === 'bus' ? mapBus : map;
                        const mk = type === 'bus' ? markerBus : marker;

                        if (m && mk) {
                            m.setView([lat, lng], 15);
                            mk.setLatLng([lat, lng]);
                            updateCoordinates(lat, lng, type);
                            geocodePosition(lat, lng, type);
                        }
                    },
                    (error) => {
                        console.error("Geolocation error: ", error);
                        let errorMessage = "The Geolocation service failed.";
                        switch (error.code) {
                            case error.PERMISSION_DENIED:
                                errorMessage = "Location permission denied by user. Please allow location access in your browser settings.";
                                break;
                            case error.POSITION_UNAVAILABLE:
                                errorMessage = "Location information is unavailable. Ensure your device's location services are turned on.";
                                break;
                            case error.TIMEOUT:
                                errorMessage = "The request to get user location timed out.";
                                break;
                        }
                        alert("Error: " + errorMessage);
                    }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
                );
            } else {
                alert("Error: Your browser doesn't support geolocation. Note: Geolocation requires a secure context (HTTPS) or localhost.");
            }
        }

        // Attach listeners for "Get Current Location" buttons
        document.getElementById('btn_get_current_loc')?.addEventListener('click', () => getCurrentLocation('home'));
        document.getElementById('btn_get_current_loc_bus')?.addEventListener('click', () => getCurrentLocation('bus'));

        document.addEventListener('DOMContentLoaded', function () {
            initLeafletMaps();
        });

        function initLeafletMaps() {
            // --- Home Map ---
            let defaultLat = "{{ isset($customer) && isset($customer->latitude) && $customer->latitude ? $customer->latitude : '' }}";
            let defaultLng = "{{ isset($customer) && isset($customer->longitude) && $customer->longitude ? $customer->longitude : '' }}";
            let latNum = parseFloat(defaultLat) || 6.9271;
            let lngNum = parseFloat(defaultLng) || 79.8612;
            const homeLocation = [latNum, lngNum];

            map = L.map('location_map').setView(homeLocation, defaultLat ? 15 : 8);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            marker = L.marker(homeLocation, { draggable: true }).addTo(map);
            marker.on('dragend', function (e) {
                const pos = marker.getLatLng();
                updateCoordinates(pos.lat, pos.lng, 'home');
                geocodePosition(pos.lat, pos.lng, 'home');
            });
            map.on('click', function (e) {
                marker.setLatLng(e.latlng);
                updateCoordinates(e.latlng.lat, e.latlng.lng, 'home');
                geocodePosition(e.latlng.lat, e.latlng.lng, 'home');
            });

            // --- Business Map ---
            let busLat = "{{ isset($customer) && isset($customer->bus_latitude) && $customer->bus_latitude ? $customer->bus_latitude : '' }}";
            let busLng = "{{ isset($customer) && isset($customer->bus_longitude) && $customer->bus_longitude ? $customer->bus_longitude : '' }}";
            let busLatNum = parseFloat(busLat) || 6.9271;
            let busLngNum = parseFloat(busLng) || 79.8612;
            const busLocation = [busLatNum, busLngNum];

            mapBus = L.map('location_map_bus').setView(busLocation, busLat ? 15 : 8);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(mapBus);

            markerBus = L.marker(busLocation, { draggable: true }).addTo(mapBus);
            markerBus.on('dragend', function (e) {
                const pos = markerBus.getLatLng();
                updateCoordinates(pos.lat, pos.lng, 'bus');
                geocodePosition(pos.lat, pos.lng, 'bus');
            });
            mapBus.on('click', function (e) {
                markerBus.setLatLng(e.latlng);
                updateCoordinates(e.latlng.lat, e.latlng.lng, 'bus');
                geocodePosition(e.latlng.lat, e.latlng.lng, 'bus');
            });

            // Add Fullscreen controls for both
            [map, mapBus].forEach((m, idx) => {
                let divId = idx === 0 ? 'location_map' : 'location_map_bus';
                let fsControl = L.control({ position: 'topleft' });
                fsControl.onAdd = function () {
                    let div = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
                    div.innerHTML = '<a href="#" title="Toggle Fullscreen" style="display: flex; align-items: center; justify-content: center; text-decoration: none; color: black;"><i class="bi bi-arrows-fullscreen"></i></a>';
                    div.onclick = function (e) {
                        e.preventDefault();
                        e.stopPropagation();
                        let container = document.getElementById(divId);
                        if (!document.fullscreenElement) {
                            if (container.requestFullscreen) container.requestFullscreen();
                            else if (container.webkitRequestFullscreen) container.webkitRequestFullscreen();
                        } else {
                            if (document.exitFullscreen) document.exitFullscreen();
                        }
                    }
                    return div;
                };
                fsControl.addTo(m);
            });

            // Sync maps size on fullscreen change
            document.addEventListener("fullscreenchange", function () {
                setTimeout(function () {
                    map.invalidateSize();
                    mapBus.invalidateSize();
                }, 200);
            });
        }

        function updateCoordinates(lat, lng, type = 'home') {
            const prefix = type === 'bus' ? 'bus_' : '';
            document.getElementById(prefix + 'latitude').value = lat;
            document.getElementById(prefix + 'longitude').value = lng;
        }

        // Event listeners for coordinate inputs
        ['latitude', 'longitude', 'bus_latitude', 'bus_longitude'].forEach(id => {
            document.getElementById(id)?.addEventListener('input', () => {
                updateMapFromInputs(id.startsWith('bus') ? 'bus' : 'home');
            });
        });

        function geocodePosition(lat, lng, type = 'home') {
            const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`;
            fetch(url)
                .then(response => response.json())
                .then(data => {
                    const searchId = 'map_search_input' + (type === 'bus' ? '_bus' : '');
                    if (data && data.display_name) {
                        document.getElementById(searchId).value = data.display_name;
                        extractProvinceFromNominatim(data.address, type);
                    }
                })
                .catch(err => console.error("Geocoding error:", err));
        }

        function extractProvinceFromNominatim(address, type = 'home') {
            if (!address) return;
            const provinceName = address.state || address.region || address.province || "";
            if (provinceName) {
                const selectId = type === 'bus' ? 'bus_province' : 'postal_province';
                const provinceSelect = document.getElementById(selectId);
                if (provinceSelect) {
                    for (let i = 0; i < provinceSelect.options.length; i++) {
                        const optionText = provinceSelect.options[i].text.trim().toLowerCase();
                        const cleanProvName = provinceName.replace('Province', '').trim().toLowerCase();
                        if (optionText.includes(cleanProvName) || cleanProvName.includes(optionText) || optionText === provinceName.toLowerCase()) {
                            if ($(provinceSelect).val() != provinceSelect.options[i].value) {
                                $(provinceSelect).val(provinceSelect.options[i].value).trigger('change');
                            }
                            break;
                        }
                    }
                }
            }
        }

        // Geoapify Autocompletes
        let autocompleteInput, autocompleteInputBus;
        document.addEventListener('DOMContentLoaded', function () {
            const apiKey = "{{ config('services.geoapify.api_key') }}";

            // Home Autocomplete
            autocompleteInput = new GeocoderAutocomplete(document.getElementById("autocomplete"), apiKey, {
                placeholder: "Search home address...",
                limit: 5,
                lang: "en"
            });
            autocompleteInput.on('select', (location) => {
                if (location) {
                    const lat = location.properties.lat;
                    const lng = location.properties.lon;
                    updateCoordinates(lat, lng, 'home');
                    if (map && marker) {
                        map.setView([lat, lng], 15);
                        marker.setLatLng([lat, lng]);
                        geocodePosition(lat, lng, 'home');
                    }
                }
            });

            // Business Autocomplete
            autocompleteInputBus = new GeocoderAutocomplete(document.getElementById("autocomplete_bus"), apiKey, {
                placeholder: "Search business address...",
                limit: 5,
                lang: "en"
            });
            autocompleteInputBus.on('select', (location) => {
                if (location) {
                    const lat = location.properties.lat;
                    const lng = location.properties.lon;
                    updateCoordinates(lat, lng, 'bus');
                    if (mapBus && markerBus) {
                        mapBus.setView([lat, lng], 15);
                        markerBus.setLatLng([lat, lng]);
                        geocodePosition(lat, lng, 'bus');
                    }
                }
            });
        });
    </script>
    <style>
        .autocomplete-container {
            position: relative;
            width: 100%;
        }

        .geoapify-autocomplete-input {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
    </style>


@endsection