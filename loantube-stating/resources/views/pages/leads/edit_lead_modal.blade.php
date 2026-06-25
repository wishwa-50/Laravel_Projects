<style>
    .modal-modern {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    .modal-modern .modal-content {
        border-radius: 16px;
        border: none;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        background-color: #f9fafb;
    }

    .modal-modern .modal-header {
        background-color: #ffffff;
        border-bottom: 1px solid #e5e7eb;
        border-radius: 16px 16px 0 0;
        padding: 1.25rem 1.5rem;
    }

    .modal-modern .modal-body {
        padding: 1.5rem;
        background-color: #f9fafb;
    }

    .modal-modern .modal-footer {
        background-color: #ffffff;
        border-top: 1px solid #e5e7eb;
        border-radius: 0 0 16px 16px;
        padding: 1.25rem 1.5rem;
    }

    .card-modern-v2 {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        margin-bottom: 1.5rem;
        overflow: hidden;
    }

    .card-modern-v2-header {
        display: flex;
        align-items: center;
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #f3f4f6;
    }

    .card-modern-v2-body {
        padding: 1.5rem;
    }

    .section-icon-box {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        margin-right: 12px;
    }

    .section-icon-box i {
        font-size: 16px;
    }

    .section-title-modern {
        font-size: 0.9rem;
        font-weight: 700;
        color: #111827;
        margin: 0;
    }

    .form-label-modern-v2 {
        display: block;
        font-size: 0.65rem;
        font-weight: 700;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.5rem;
        width: 100%;
    }

    .form-control-modern,
    .form-select-modern {
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 0.625rem 0.875rem;
        font-size: 0.875rem;
        color: #111827;
        background-color: #ffffff;
        transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        /* width: 100%; */
    }

    .form-control-modern:focus,
    .form-select-modern:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
        outline: none;
    }

    .form-select-modern {
        appearance: none;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right 0.75rem center;
        background-size: 16px 12px;
        padding-right: 2.5rem;
    }

    .btn-modern-primary {
        background-color: #111827;
        color: white;
        border: none;
        border-radius: 8px;
        padding: 0.625rem 1.25rem;
        font-weight: 600;
        font-size: 0.875rem;
        transition: background-color 0.2s;
    }

    .btn-modern-primary:hover {
        background-color: #1f2937;
        color: white;
    }

    .btn-modern-outline {
        background-color: transparent;
        color: #374151;
        border: 1px solid #d1d5db;
        border-radius: 8px;
        padding: 0.625rem 1.25rem;
        font-weight: 600;
        font-size: 0.875rem;
        transition: all 0.2s;
    }

    .btn-modern-outline:hover {
        background-color: #f9fafb;
        color: #111827;
    }

    .btn-modern-light {
        background-color: #ffffff;
        color: #374151;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        padding: 0.625rem 1rem;
        font-weight: 600;
        font-size: 0.875rem;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        transition: all 0.2s;
    }

    .btn-modern-light:hover {
        background-color: #f9fafb;
    }

    .cursor-pointer {
        cursor: pointer;
    }
</style>

<div class="modal fade modal-modern" id="editLeadModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">


            <!-- Header -->
            <div class="modal-header d-flex justify-content-between align-items-center">
                <!-- Avatar and Titles -->
                <div class="d-flex align-items-center gap-3">
                    <div class="position-relative cursor-pointer" onclick="openImageSelectionModal()">
                        <img id="profile-preview"
                            src="https://ui-avatars.com/api/?name=New+Customer&background=e0e7ff&color=4f46e5"
                            alt="Profile" class="rounded-circle border"
                            style="width: 48px; height: 48px; object-fit: cover;">
                        <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle"
                            style="width: 12px; height: 12px;"></span>
                    </div>
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-1">
                            <h5 class="modal-title fw-bold m-0" style="font-size: 1.125rem;">Editing Lead: <span
                                    id="header_display_name">{{ $customer->full_name ?? 'New' }}</span></h5>
                            <span class="badge rounded-pill"
                                style="font-size: 0.65rem; background-color: #fef9c3; color: #a16207; border: 1px solid #fde047;">ID
                                | {{ $customer->customer_code ?? 'New' }}</span>
                        </div>
                        <div class="text-muted d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                            <i class="bi bi-clock-history"></i> Last edited by Administrator • Just now
                        </div>
                    </div>
                </div>
                <!-- Top right actions -->
                <div class="d-flex align-items-center gap-3">
                    {{-- <button type="button" class="btn btn-modern-outline d-flex align-items-center gap-2 py-1 px-3">
                        <i class="bi bi-eye"></i> Live Preview
                    </button> --}}
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <!-- Body -->
            <div class="modal-body position-relative">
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

                    <!-- Hidden file inputs -->
                    <input type="file" id="customer_photo" name="customer_photo" class="d-none">
                    <input type="file" id="hidden_file_upload" accept="image/*" class="d-none"
                        onchange="previewProfileImage(this)">
                    <input type="file" id="hidden_camera_upload" accept="image/*" capture="environment" class="d-none"
                        onchange="previewProfileImage(this)">

                    <div class="row g-4">
                        <!-- LEFT COLUMN -->
                        <div class="col-lg-8">

                            <!-- Card 1: Personal & Legal Identity -->
                            <div class="card-modern-v2" id="section-basic">
                                <div class="card-modern-v2-header">
                                    <div class="section-icon-box" style="background-color: #ffe4e6; color: #e11d48;">
                                        <i class="bi bi-person-badge-fill"></i>
                                    </div>
                                    <h6 class="section-title-modern">Personal & Legal Identity</h6>
                                </div>
                                <div class="card-modern-v2-body">
                                    <div class="row g-4">
                                        <!-- Row 1: Title, Full Name, Initials -->
                                        <div class="col-md-2">
                                            <label for="title" class="form-label-modern-v2">Title <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select-modern select2" id="title" name="title">
                                                <option value="" selected disabled>Select</option>
                                                <option {{ isset($customer) && $customer->title == 'Mr' ? 'selected' : '' }}>Mr</option>
                                                <option {{ isset($customer) && $customer->title == 'Ms.' ? 'selected' : '' }}>Ms.</option>
                                                <option {{ isset($customer) && $customer->title == 'Mrs' ? 'selected' : '' }}>Mrs</option>
                                                <option {{ isset($customer) && $customer->title == 'Dr' ? 'selected' : '' }}>Dr</option>
                                                <option {{ isset($customer) && $customer->title == 'Rev' ? 'selected' : '' }}>Rev</option>
                                            </select>
                                        </div>
                                        <div class="col-md-5">
                                            <label for="full_name" class="form-label-modern-v2">Legal Full Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" id="full_name" name="full_name"
                                                class="form-control-modern" placeholder="Legal Full Name"
                                                value="{{ $customer->full_name ?? '' }}">
                                        </div>
                                        <div class="col-md-5">
                                            <label for="name_with_initials" class="form-label-modern-v2">Name with
                                                Initials <span class="text-danger">*</span></label>
                                            <input type="text" id="name_with_initials" name="name_with_initials"
                                                class="form-control-modern" placeholder="Name with Initials"
                                                value="{{ $customer->name_with_initials ?? '' }}">
                                        </div>

                                        <!-- Row 2: First Name, Last Name, NIC -->
                                        <div class="col-md-4">
                                            <label for="first_name" class="form-label-modern-v2">First Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" id="first_name" name="first_name"
                                                class="form-control-modern" placeholder="First Name"
                                                value="{{ $customer->first_name ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="last_name" class="form-label-modern-v2">Last Name <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" id="last_name" name="last_name"
                                                class="form-control-modern" placeholder="Last Name"
                                                value="{{ $customer->last_name ?? '' }}">
                                        </div>
                                        <div class="col-md-3">
                                            <label for="new_nic" class="form-label-modern-v2">NIC Number <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" id="new_nic" name="new_nic" class="form-control-modern"
                                                oninput="validateNIC(this)" maxlength="12" placeholder="NIC Number"
                                                value="{{ $customer->new_nic ?? '' }}">
                                        </div>

                                        <!-- Row 3: Gender, DOB, Status -->
                                        <div class="col-md-4">
                                            <label for="gender" class="form-label-modern-v2">Gender <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select-modern select2" id="gender" name="gender">
                                                <option value="">Select</option>
                                                <option value="Male" {{ isset($customer) && $customer->gender == 'Male' ? 'selected' : '' }}>Male</option>
                                                <option value="Female" {{ isset($customer) && $customer->gender == 'Female' ? 'selected' : '' }}>Female</option>
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label for="dob" class="form-label-modern-v2">Date of Birth <span
                                                    class="text-danger">*</span></label>
                                            <input type="text" id="dob" name="dob"
                                                class="form-control-modern flatpickr-input" placeholder="YYYY-MM-DD"
                                                value="{{ $customer->dob ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="civil_status" class="form-label-modern-v2">Status <span
                                                    class="text-danger">*</span></label>
                                            <select class="form-select-modern select2" id="civil_status"
                                                name="civil_status">
                                                <option value="" selected disabled>Select</option>
                                                <option {{ isset($customer) && $customer->civil_status == 'Married' ? 'selected' : '' }}>Married</option>
                                                <option {{ isset($customer) && $customer->civil_status == 'Single' ? 'selected' : '' }}>Single</option>
                                                <option {{ isset($customer) && $customer->civil_status == 'Seperated' ? 'selected' : '' }}>Seperated</option>
                                            </select>
                                        </div>

                                        <!-- Row 4: Contacts -->
                                        <div class="col-md-4">
                                            <label for="contact_no_01" class="form-label-modern-v2">Mobile Primary <span
                                                    class="text-danger">*</span></label>
                                            <input type="tel" id="contact_no_01" name="contact_no_01"
                                                class="form-control-modern" oninput="validateMobileNumber(this)"
                                                maxlength="10" placeholder="07XXXXXXXX"
                                                value="{{ $customer->contact_no_01 ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="contact_no_02" class="form-label-modern-v2">Mobile
                                                Secondary</label>
                                            <input type="tel" id="contact_no_02" name="contact_no_02"
                                                class="form-control-modern" oninput="validateMobileNumber(this)"
                                                maxlength="10" placeholder="07XXXXXXXX"
                                                value="{{ $customer->contact_no_02 ?? '' }}">
                                        </div>
                                        <div class="col-md-4">
                                            <label for="lan_number" class="form-label-modern-v2">Landline /
                                                Other</label>
                                            <input type="tel" id="lan_number" name="lan_number"
                                                class="form-control-modern" onkeypress="validateContactNumber(event)"
                                                placeholder="0XXXXXXXXX" value="{{ $customer->lan_number ?? '' }}">
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 2: Geographic Intelligence -->
                            <div class="card-modern-v2" id="section-address">
                                <div class="card-modern-v2-header">
                                    <div class="section-icon-box" style="background-color: #dcfce7; color: #16a34a;">
                                        <i class="bi bi-geo-alt-fill"></i>
                                    </div>
                                    <h6 class="section-title-modern">Geographic Intelligence</h6>
                                </div>
                                <div class="card-modern-v2-body">
                                    <div class="row g-4">
                                        <!-- Permanent Address -->
                                        <div class="col-12">
                                            <label class="form-label-modern-v2"><i class="bi bi-house-door me-1"></i>
                                                Permanent Residence Address <span class="text-danger">*</span></label>
                                            <div class="row g-2">
                                                <div class="col-md-4"><input type="text" id="per_address_line_1"
                                                        name="per_address_line_1" class="form-control-modern"
                                                        placeholder="Line 1"
                                                        value="{{ $customer->per_address_line_1 ?? '' }}"></div>
                                                <div class="col-md-4"><input type="text" id="per_address_line_2"
                                                        name="per_address_line_2" class="form-control-modern"
                                                        placeholder="Line 2"
                                                        value="{{ $customer->per_address_line_2 ?? '' }}"></div>
                                                <div class="col-md-4"><input type="text" id="per_address_line_3"
                                                        name="per_address_line_3" class="form-control-modern"
                                                        placeholder="Line 3"
                                                        value="{{ $customer->per_address_line_3 ?? '' }}"></div>
                                            </div>
                                        </div>

                                        <!-- Divider / Same as -->
                                        <div class="col-12 text-center position-relative my-2">
                                            <hr class="text-muted opacity-25">
                                            <div class="position-absolute top-50 start-50 translate-middle bg-white px-3 border rounded-pill py-1 d-flex align-items-center gap-2"
                                                style="font-size: 0.75rem;">
                                                <input class="form-check-input m-0 mt-0 gap-2" type="checkbox"
                                                    id="same_as_permanent" style="width: 1rem; height: 1rem;">
                                                <label class="form-check-label fw-bold text-muted cursor-pointer"
                                                    for="same_as_permanent" style="padding-top:2px;">Same as Permanent
                                                    Address</label>
                                            </div>
                                        </div>

                                        <!-- Postal Address -->
                                        <div class="col-12 mt-4">
                                            <label class="form-label-modern-v2"><i class="bi bi-envelope me-1"></i>
                                                Postal / Shipping Address</label>
                                            <div class="row g-2 mb-3">
                                                <div class="col-md-4"><input type="text" id="postal_address_line_1"
                                                        name="postal_address_line_1" class="form-control-modern"
                                                        placeholder="Line 1"
                                                        value="{{ $customer->postal_address_line_1 ?? '' }}"></div>
                                                <div class="col-md-4"><input type="text" id="postal_address_line_2"
                                                        name="postal_address_line_2" class="form-control-modern"
                                                        placeholder="Line 2"
                                                        value="{{ $customer->postal_address_line_2 ?? '' }}"></div>
                                                <div class="col-md-4"><input type="text" id="postal_address_line_3"
                                                        name="postal_address_line_3" class="form-control-modern"
                                                        placeholder="Line 3"
                                                        value="{{ $customer->postal_address_line_3 ?? '' }}"></div>
                                            </div>
                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label for="postal_province"
                                                        class="form-label-modern-v2">Province</label>
                                                    <select id="postal_province" name="postal_province"
                                                        class="form-select-modern">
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
                                                    <label for="postal_city" class="form-label-modern-v2">City <span
                                                            class="text-danger">*</span></label>
                                                    <select id="postal_city" name="postal_city"
                                                        class="form-select-modern">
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
                                        </div>

                                        <!-- Map Coordinates -->
                                        <div class="col-12 mt-4 pt-4 border-top">
                                            <label
                                                class="form-label-modern-v2 d-flex justify-content-between align-items-center mb-2">
                                                <span><i class="bi bi-crosshair me-1"></i> Map Coordinates (Latitude &
                                                    Longitude)</span>
                                                <div class="d-flex gap-2">
                                                    <button type="button"
                                                        class="btn btn-sm btn-modern-light py-1 px-3 d-flex align-items-center gap-2"
                                                        style="font-size: 0.75rem" id="btn_view_google_map"
                                                        onclick="openGoogleMapModal()">
                                                        <i class="bi bi-map text-success"></i> View Google Map
                                                    </button>
                                                    <button type="button"
                                                        class="btn btn-sm btn-modern-light py-1 px-3 d-flex align-items-center gap-2"
                                                        style="font-size: 0.75rem" id="btn_get_current_loc">
                                                        <i class="bi bi-geo-alt text-primary"></i> Current Location
                                                    </button>
                                                </div>
                                            </label>
                                            <div class="mb-2" style="position: relative; z-index: 1050;">
                                                <div id="autocomplete" class="autocomplete-container"
                                                    style="width: 100%;"></div>
                                                <input type="hidden" id="map_search_input" class="form-control-modern">
                                            </div>
                                            <div id="location_map"
                                                style="height: 250px; width: 100%; border-radius: 12px; border: 1px solid #e5e7eb; margin-bottom: 20px; overflow: hidden;">
                                            </div>

                                            <div class="row g-3">
                                                <div class="col-md-6">
                                                    <label class="form-label-modern-v2">Latitude</label>
                                                    <input type="text" id="latitude" name="latitude"
                                                        class="form-control-modern bg-light" placeholder="e.g. 6.9271"
                                                        value="{{ $customer->latitude ?? '' }}">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label-modern-v2">Longitude</label>
                                                    <input type="text" id="longitude" name="longitude"
                                                        class="form-control-modern bg-light" placeholder="e.g. 79.8612"
                                                        value="{{ $customer->longitude ?? '' }}">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <!-- Card 4: Professional Profile -->
                            <div class="card-modern-v2" id="section-occupation">
                                <div class="card-modern-v2-header d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="section-icon-box"
                                            style="background-color: #fef3c7; color: #d97706;">
                                            <i class="bi bi-briefcase-fill"></i>
                                        </div>
                                        <h6 class="section-title-modern">Professional Profile</h6>
                                    </div>
                                </div>
                                <div class="card-modern-v2-body">
                                    <div class="bg-light p-4 rounded-3 mb-4 border border-light shadow-sm">
                                        <h6 class="fw-bold mb-3 text-dark small text-uppercase opacity-75">Add New
                                            Engagement</h6>
                                        <div class="row g-3">
                                            <div class="col-md-3">
                                                <label for="occu_type" class="form-label-modern-v2">Engagement
                                                    Type</label>
                                                <select id="occu_type" class="form-select-modern bg-white w-100">
                                                    <option value="Job" selected>Job / Employment</option>
                                                    <option value="Own Business">Business Ownership</option>
                                                </select>
                                            </div>
                                            <div class="col-md-4">
                                                <label for="occu_designation" class="form-label-modern-v2">Position /
                                                    Designation</label>
                                                <input type="text" id="occu_designation"
                                                    class="form-control-modern w-100"
                                                    placeholder="e.g. Project Manager">
                                            </div>
                                            <div class="col-md-5">
                                                <label for="occu_income" class="form-label-modern-v2">Net Monthly
                                                    Income</label>
                                                <div class="input-group">
                                                    <span class="input-group-text bg-white border-end-0 text-muted"
                                                        style="border-color: #d1d5db; padding: 0.625rem 0.875rem;">Rs.</span>
                                                    <input type="number" step="0.01" id="occu_income"
                                                        class="form-control-modern border-start-0 w-100"
                                                        style="flex: 1; border-top-left-radius: 0; border-bottom-left-radius: 0;"
                                                        placeholder="0.00">
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <label class="form-label-modern-v2">Start Date</label>
                                                <input type="text" id="occu_from"
                                                    class="form-control-modern flatpickr-input w-100"
                                                    placeholder="Commencement">
                                            </div>
                                            <div class="col-md-4">
                                                <label class="form-label-modern-v2">End Date (If Applicable)</label>
                                                <input type="text" id="occu_to"
                                                    class="form-control-modern flatpickr-input w-100"
                                                    placeholder="Present">
                                            </div>

                                            <div class="col-12 business-only" style="display: none;">
                                                <div class="row g-3 border-top pt-3 mt-1">
                                                    <div class="col-md-4">
                                                        <label class="form-label-modern-v2">Business
                                                            Registration</label>
                                                        <input type="text" id="occu_br_no"
                                                            class="form-control-modern w-100" placeholder="BR Number">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label for="business_category_id"
                                                            class="form-label-modern-v2">Business Category</label>
                                                        <select name="business_category_id" id="business_category_id"
                                                            class="form-select-modern w-100">
                                                            <option value="">Select Category</option>
                                                            @foreach($businessCategories ?? [] as $category)
                                                                @if(is_object($category))
                                                                    <option value="{{ $category->id }}" {{ (isset($customer) && is_object($customer) && $customer->business_category_id == $category->id) ? 'selected' : '' }}>
                                                                        {{ $category->name }}
                                                                    </option>
                                                                @endif
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-4 d-flex align-items-center pt-4">
                                                        <div class="form-check d-flex align-items-center gap-2 mb-0">
                                                            <input class="form-check-input mt-0" type="checkbox"
                                                                id="occu_owns_bank_account" value="1"
                                                                style="width: 1.25rem; height: 1.25rem;">
                                                            <label class="form-check-label form-label-modern-v2 m-0"
                                                                for="occu_owns_bank_account">Owns Bank A/C</label>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12">
                                                        <label class="form-label-modern-v2">Business Premises
                                                            Address</label>
                                                        <input type="text" id="bus_address_line_1"
                                                            class="form-control-modern w-100"
                                                            placeholder="Business Address"
                                                            value="{{ $customer->bus_address_line_1 ?? '' }}">
                                                    </div>

                                                    <div class="col-md-6">
                                                        <label for="bus_province"
                                                            class="form-label-modern-v2">Province</label>
                                                        <select id="bus_province" name="bus_province"
                                                            class="form-select-modern">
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
                                                        <label for="bus_city" class="form-label-modern-v2">City</label>
                                                        <select id="bus_city" name="bus_city"
                                                            class="form-select-modern">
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
                                                        <label class="form-label-modern-v2">Business Contact No</label>
                                                        <input type="text" id="occu_contact_no"
                                                            class="form-control-modern w-100"
                                                            placeholder="Contact Number">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label-modern-v2">Business Email</label>
                                                        <input type="email" id="occu_email"
                                                            class="form-control-modern w-100"
                                                            placeholder="Email Address">
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label-modern-v2">Started Year</label>
                                                        <input type="number" id="occu_business_started_year"
                                                            class="form-control-modern w-100" placeholder="YYYY">
                                                    </div>

                                                    <div class="col-12 mt-3 border-top pt-3">
                                                        <label
                                                            class="form-label-modern-v2 d-flex justify-content-between align-items-center mb-2">
                                                            <span>Map Coordinates (Latitude & Longitude)</span>
                                                            <div class="d-flex gap-2">
                                                                <button type="button"
                                                                    class="btn btn-sm btn-modern-light py-1 px-3 d-flex align-items-center gap-2"
                                                                    style="font-size: 0.75rem"
                                                                    id="btn_view_google_map_bus"
                                                                    onclick="openGoogleMapModal('bus')">
                                                                    <i class="bi bi-map text-success"></i> View Google
                                                                    Map
                                                                </button>
                                                                <button type="button"
                                                                    class="btn btn-sm btn-modern-light py-1 px-3 d-flex align-items-center gap-2"
                                                                    style="font-size: 0.75rem"
                                                                    id="btn_get_current_loc_bus">
                                                                    <i class="bi bi-geo-alt text-primary"></i> Current
                                                                    Location
                                                                </button>
                                                            </div>
                                                        </label>
                                                        <div class="mb-2" style="position: relative; z-index: 1050;">
                                                            <div id="autocomplete_bus" class="autocomplete-container"
                                                                style="width: 100%;"></div>
                                                            <input type="hidden" id="map_search_input_bus"
                                                                class="form-control-modern">
                                                        </div>
                                                        <div id="location_map_bus"
                                                            style="height: 250px; width: 100%; border-radius: 12px; border: 1px solid #e5e7eb; margin-bottom: 20px; overflow: hidden;">
                                                        </div>
                                                        <div class="row g-3">
                                                            <div class="col-md-6">
                                                                <label class="form-label-modern-v2">Latitude</label>
                                                                <input type="text" id="bus_latitude" name="bus_latitude"
                                                                    class="form-control-modern bg-light"
                                                                    placeholder="e.g. 6.9271"
                                                                    value="{{ $customer->bus_latitude ?? '' }}">
                                                            </div>
                                                            <div class="col-md-6">
                                                                <label class="form-label-modern-v2">Longitude</label>
                                                                <input type="text" id="bus_longitude"
                                                                    name="bus_longitude"
                                                                    class="form-control-modern bg-light"
                                                                    placeholder="e.g. 79.8612"
                                                                    value="{{ $customer->bus_longitude ?? '' }}">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4 ms-auto d-flex align-items-end mt-2 mt-md-0">
                                                <button type="button" class="btn btn-modern-primary w-100"
                                                    id="addOccupationBtnEditModal">
                                                    <i class="bi bi-plus-lg me-1"></i> Add Professional Context
                                                </button>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-responsive rounded-3 border border-gray-200">
                                        <table class="table table-hover align-middle mb-0" id="occupation_table">
                                            <thead class="bg-light"
                                                style="font-size: 0.75rem; text-transform: uppercase; color: #6b7280; letter-spacing: 0.5px;">
                                                <tr>
                                                    <th class="ps-3 py-3 border-0">Type</th>
                                                    <th class="py-3 border-0">Designation</th>
                                                    <th class="text-end py-3 border-0">Income</th>
                                                    <th class="py-3 border-0">Period</th>
                                                    <th class="text-center pe-3 py-3 border-0">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody class="border-top-0" style="font-size: 0.875rem;">
                                                <!-- injected via js -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 5: Banking Accounts -->
                            <div class="card-modern-v2" id="section-bank">
                                <div class="card-modern-v2-header">
                                    <div class="section-icon-box" style="background-color: #ffedd5; color: #ea580c;">
                                        <i class="bi bi-bank2"></i>
                                    </div>
                                    <h6 class="section-title-modern">Banking Accounts</h6>
                                </div>
                                <div class="card-modern-v2-body">
                                    <div class="bg-light p-4 rounded-3 mb-4 border border-light shadow-sm">
                                        <div class="row g-3">
                                            <div class="col-md-6">
                                                <label class="form-label-modern-v2">Financial Institution</label>
                                                <select id="edit_modal_bank_name"
                                                    class="form-select-modern select2 bg-white">
                                                    <option value="">Choose Institution...</option>
                                                    @foreach($banks ?? [] as $b)
                                                        <option value="{{ $b['code'] }}">{{ $b['name'] }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-md-6">
                                                <label class="form-label-modern-v2">Account Number</label>
                                                <input type="number" id="edit_modal_account_number"
                                                    class="form-control-modern" placeholder="Account Number">
                                            </div>
                                            <div class="col-md-5">
                                                <label class="form-label-modern-v2">Branch Name</label>
                                                <select id="edit_modal_branch"
                                                    class="form-select-modern select2 bg-white" disabled>
                                                    <option value="">Select Branch</option>
                                                </select>
                                                <input type="hidden" id="edit_modal_branch_name">
                                            </div>
                                            <div class="col-md-7">
                                                <label class="form-label-modern-v2">Beneficiary Account Name</label>
                                                <div class="d-flex gap-2">
                                                    <input type="text" id="edit_modal_account_name"
                                                        class="form-control-modern"
                                                        placeholder="Beneficiary Account Name">
                                                    <button type="button"
                                                        class="btn btn-modern-primary d-flex align-items-center"
                                                        id="addBankBtnEditModal">
                                                        <i class="bi bi-plus-lg"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="table-responsive rounded-3 border border-gray-200">
                                        <table class="table table-hover align-middle mb-0" id="bank_table">
                                            <thead class="bg-light"
                                                style="font-size: 0.75rem; text-transform: uppercase; color: #6b7280; letter-spacing: 0.5px;">
                                                <tr>
                                                    <th class="ps-3 py-3 border-0">Bank Details</th>
                                                    <th class="text-end pe-3 py-3 border-0">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody class="border-top-0" style="font-size: 0.875rem;">
                                                <!-- injected via js -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                            <!-- Card 3: Verification Documents -->
                            <div class="card-modern-v2" id="section-documents">
                                <div class="card-modern-v2-header d-flex justify-content-between align-items-center">
                                    <div class="d-flex align-items-center">
                                        <div class="section-icon-box"
                                            style="background-color: #f3e8ff; color: #9333ea;">
                                            <i class="bi bi-files"></i>
                                        </div>
                                        <h6 class="section-title-modern">Verification Documents</h6>
                                    </div>
                                    <button type="button"
                                        class="btn btn-modern-light py-1 px-3 d-flex align-items-center gap-2"
                                        style="font-size: 0.75rem;"
                                        onclick="$('#document_upload_container').slideToggle();">
                                        <i class="bi bi-plus-lg"></i> Add Document
                                    </button>
                                </div>
                                <div class="card-modern-v2-body">
                                    <div id="document_upload_container" style="display: none;"
                                        class="mb-4 bg-light p-4 rounded-3 border border-light shadow-sm">
                                        <label class="form-label-modern-v2 mb-2">Select Document Category <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select-modern mb-3" id="document_type_select">
                                            <option value="" selected disabled>Choose Document...</option>
                                            @foreach($documentTypes ?? [] as $type)
                                                @php
                                                    $val = is_object($type) ? ($type->category ?? '') : (is_array($type) ? ($type['description'] ?? '') : $type);
                                                @endphp
                                                <option value="{{ $val }}">{{ $val }}</option>
                                            @endforeach
                                        </select>

                                        <div class="d-flex align-items-center gap-3">
                                            <div class="flex-grow-1 position-relative">
                                                <input type="file" id="dynamic_doc_file"
                                                    class="form-control-modern bg-white"
                                                    accept="image/*,application/pdf">
                                            </div>
                                            <button type="button"
                                                class="btn btn-modern-light py-2 px-3 text-purple shadow-sm"
                                                style="border-color: #e5e7eb;" onclick="triggerDynamicCamera()"
                                                title="Take Photo">
                                                <i class="bi bi-camera fs-5"></i>
                                            </button>
                                            <button type="button" class="btn btn-modern-primary py-2 px-4 shadow-sm"
                                                onclick="addDocumentToList()">
                                                <i class="bi bi-plus-lg me-1"></i> Add
                                            </button>
                                        </div>
                                    </div>

                                    <div class="table-responsive rounded-3 border border-gray-200">
                                        <table class="table table-hover align-middle mb-0" id="documenttable">
                                            <thead class="bg-light"
                                                style="font-size: 0.75rem; text-transform: uppercase; color: #6b7280; letter-spacing: 0.5px;">
                                                <tr>
                                                    <th class="ps-3 py-3 border-0">Document Name</th>
                                                    <th class="text-end pe-3 py-3 border-0">Actions</th>
                                                </tr>
                                            </thead>
                                            <tbody class="border-top-0" style="font-size: 0.875rem;">
                                                <!-- injected via js -->
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>

                        </div> <!-- End left col -->

                        <!-- RIGHT COLUMN -->
                        <div class="col-lg-4">

                            {{-- REQUESTED LOAN DATA --}}
                            <div class="card-modern-v2 mb-4" id="section-loan-data">
                                <div class="card-modern-v2-header">
                                    <div class="section-icon-box" style="background-color: #f1f5f9; color: #64748b;">
                                        <i class="bi bi-cash-stack"></i>
                                    </div>
                                    <h6 class="section-title-modern">Requested Loan Data</h6>
                                </div>
                                <div class="card-modern-v2-body">
                                    <div class="mb-3">
                                        <label for="loan_amount" class="form-label-modern-v2">Expected Loan Amount <span
                                                class="text-danger">*</span></label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-white border-end-0 text-muted"
                                                style="border-color: #d1d5db; padding: 0.625rem 0.875rem;">Rs.</span>
                                            <input type="number" step="0.01" id="loan_amount" name="loan_amount"
                                                class="form-control-modern border-start-0"
                                                style="border-top-left-radius: 0; border-bottom-left-radius: 0;"
                                                placeholder="0.00" value="{{ $customer->loan_amount ?? '' }}">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label for="collection_type" class="form-label-modern-v2">Collection Type <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select-modern select2" id="collection_type"
                                            name="collection_type">
                                            <option value="" selected disabled>Select Type</option>
                                            <option value="daily" {{ isset($customer) && $customer->collection_type == 'daily' ? 'selected' : '' }}>Daily</option>
                                            <option value="weekly" {{ isset($customer) && $customer->collection_type == 'weekly' ? 'selected' : '' }}>Weekly
                                            </option>
                                            <option value="bi-weekly" {{ isset($customer) && $customer->collection_type == 'bi-weekly' ? 'selected' : '' }}>Bi-Weekly
                                            </option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="type" class="form-label-modern-v2">Loan Type <span
                                                class="text-danger">*</span></label>
                                        <select class="form-select-modern select2" id="type" name="type">
                                            <option value="" selected disabled>Select Type</option>
                                            <option value="individual" {{ isset($customer) && $customer->type == 'individual' ? 'selected' : '' }}>Individual</option>
                                            <option value="group" {{ isset($customer) && $customer->type == 'group' ? 'selected' : '' }}>Group</option>
                                            <option value="business" {{ isset($customer) && $customer->type == 'business' ? 'selected' : '' }}>Business</option>
                                        </select>
                                    </div>

                                </div>
                            </div>

                            <!-- Lead Workflow -->
                            <div class="card-modern-v2" style="position: sticky; top: 1.5rem;">
                                <div class="card-modern-v2-header">
                                    <div class="section-icon-box" style="background-color: #e0f2fe; color: #0284c7;">
                                        <i class="bi bi-diagram-3-fill"></i>
                                    </div>
                                    <h6 class="section-title-modern">Lead Workflow</h6>
                                </div>
                                <div class="card-modern-v2-body">
                                    <div class="mb-4">
                                        <label class="form-label-modern-v2"><i
                                                class="bi bi-circle-fill text-warning me-1"
                                                style="font-size: 0.4rem; vertical-align: middle;"></i> Current
                                            Lifecycle Status</label>
                                        <select
                                            class="form-select-modern text-warning-emphasis bg-warning-subtle fw-semibold border-warning-subtle"
                                            disabled>
                                            <option>Pending Review</option>
                                        </select>
                                    </div>

                                    <div class="mb-4">
                                        <label class="form-label-modern-v2"><i class="bi bi-person-check me-1"></i>
                                            Assigned Recovery Officer</label>
                                        <select class="form-select-modern bg-light text-muted" disabled>
                                            <option>OFF-8821 (System Auto)</option>
                                        </select>
                                    </div>

                                    <div class="mb-4">
                                        <label for="route" class="form-label-modern-v2"><i
                                                class="bi bi-signpost-split me-1"></i>
                                            Internal Routing ID <span class="text-danger">*</span></label>
                                        <select class="form-select-modern border-primary-subtle shadow-sm" id="route"
                                            name="route_id">
                                            <option value="" selected disabled>Select Route</option>
                                            @if(isset($routes) && count($routes) > 0)
                                                @foreach($routes as $route)
                                                    <option value="{{ $route->id_route }}" {{ isset($customer) && $customer->route_id == $route->id_route ? 'selected' : '' }}>
                                                        {{ $route->name }} ({{ $route->root_code }})
                                                    </option>
                                                @endforeach
                                            @endif
                                        </select>
                                    </div>

                                    <div class="mb-0">
                                        <label for="customer_code" class="form-label-modern-v2"><i
                                                class="bi bi-hash me-1"></i>
                                            Customer System ID</label>
                                        <input type="text" id="customer_code" name="customer_code"
                                            class="form-control-modern bg-light text-muted font-monospace fw-bold"
                                            readonly value="{{ $customer->customer_code ?? '' }}">
                                        <div id="customer_code_container">
                                            <label id="formatted_num_use" hidden></label>
                                            <label id="formatted_num" style="color: red; display: none;"></label>
                                        </div>
                                    </div>
                                </div>

                                <hr class="m-0 border-gray-200">

                                <!-- Internal Observations section embedded -->
                                <div class="card-modern-v2-header bg-gray-50">
                                    <h6 class="section-title-modern text-muted"
                                        style="font-size: 0.7rem; letter-spacing: 0.05em; text-transform: uppercase;">
                                        Internal Observations</h6>
                                </div>

                                <!-- Accordion Item 1 -->
                                <div class="border-bottom border-gray-100">
                                    <button
                                        class="w-100 bg-white border-0 text-start py-3 px-4 d-flex justify-content-between align-items-center"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#memoCollapse"
                                        aria-expanded="true">
                                        <span class="fw-bold text-dark" style="font-size: 0.875rem;"><i
                                                class="bi bi-journal-text text-primary me-2"></i> General Memo</span>
                                        <i class="bi bi-chevron-down text-muted small"></i>
                                    </button>
                                    <div class="collapse show px-4 pb-4" id="memoCollapse">
                                        <textarea class="form-control-modern bg-light"
                                            placeholder="Enter any specific observations or notes from field investigations here..."
                                            id="note" name="note"
                                            style="min-height: 120px; font-size: 0.875rem; border-color: #e5e7eb;">{{ old('note', '') }}</textarea>
                                    </div>
                                </div>

                                <!-- Accordion Item 2 -->
                                <div class="border-bottom border-gray-100">
                                    <button
                                        class="w-100 bg-white border-0 text-start py-3 px-4 d-flex justify-content-between align-items-center collapsed"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#auditCollapse"
                                        aria-expanded="false">
                                        <span class="fw-bold text-dark" style="font-size: 0.875rem;"><i
                                                class="bi bi-shield-check text-danger me-2"></i> Audit Trail</span>
                                        <i class="bi bi-chevron-down text-muted small"></i>
                                    </button>
                                    <div class="collapse px-4 pb-4" id="auditCollapse">
                                        <div class="text-muted fst-italic shadow-sm bg-light p-3 rounded-3"
                                            style="font-size: 0.75rem; border: 1px dashed #d1d5db;">No recent audit
                                            modifications tracked for this application record.</div>
                                    </div>
                                </div>

                                <!-- Accordion Item 3: First Visits -->
                                <div class="border-bottom border-gray-100">
                                    <button
                                        class="w-100 bg-white border-0 text-start py-3 px-4 d-flex justify-content-between align-items-center collapsed"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#firstVisitsCollapse"
                                        aria-expanded="false">
                                        <span class="fw-bold text-dark" style="font-size: 0.875rem;"><i
                                                class="bi bi-person-check-fill text-primary me-2"></i> First
                                            Visits</span>
                                        <i class="bi bi-chevron-down text-muted small"></i>
                                    </button>
                                    <div class="collapse px-4 pb-4" id="firstVisitsCollapse">
                                        <input type="hidden" name="first_visit_id" id="edit-first-visit-id" value="">
                                        <div class="mb-3">
                                            <label for="edit-first-visit-scheduled-date"
                                                class="form-label-modern-v2">SCHEDULED
                                                DATE</label>
                                            <input type="date" id="edit-first-visit-scheduled-date"
                                                name="first_visit_sheduled_date" class="form-control-modern w-100">
                                        </div>
                                        <div class="mb-3">
                                            <label for="edit-first-visit-visited-date"
                                                class="form-label-modern-v2">VISITED
                                                DATE</label>
                                            <input type="date" id="edit-first-visit-visited-date"
                                                name="first_visit_visited_date" class="form-control-modern w-100">
                                        </div>
                                        <div class="mb-3">
                                            <label for="edit-first-visit-latitude"
                                                class="form-label-modern-v2">LATITUDE</label>
                                            <input type="text" id="edit-first-visit-latitude"
                                                name="first_visit_latitude" class="form-control-modern w-100">
                                        </div>
                                        <div class="mb-3">
                                            <label for="edit-first-visit-longitude"
                                                class="form-label-modern-v2">LONGITUDE</label>
                                            <input type="text" id="edit-first-visit-longitude"
                                                name="first_visit_longitude" class="form-control-modern w-100">
                                        </div>
                                        <div class="mb-3">
                                            <label for="edit-first-visit-location-mismatch"
                                                class="form-label-modern-v2">LOCATION
                                                MISMATCH</label>
                                            <input type="text" id="edit-first-visit-location-mismatch"
                                                name="first_visit_location_mismatch" class="form-control-modern w-100">
                                        </div>
                                        <div class="mb-0">
                                            <label for="edit-first-visit-visited-status"
                                                class="form-label-modern-v2">VISITED
                                                STATUS</label>
                                            <select id="edit-first-visit-visited-status"
                                                name="first_visit_visited_status" class="form-select-modern w-100">
                                                <option value="0">Not Visited</option>
                                                <option value="1">Visited</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion Item 4: Second Visits -->
                                <div class="border-bottom border-gray-100">
                                    <button
                                        class="w-100 bg-white border-0 text-start py-3 px-4 d-flex justify-content-between align-items-center collapsed"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#secondVisitsCollapse"
                                        aria-expanded="false">
                                        <span class="fw-bold text-dark" style="font-size: 0.875rem;"><i
                                                class="bi bi-people-fill me-2" style="color: #9333ea;"></i> Second
                                            Visits</span>
                                        <i class="bi bi-chevron-down text-muted small"></i>
                                    </button>
                                    <div class="collapse px-4 pb-4" id="secondVisitsCollapse">
                                        <input type="hidden" name="second_visit_id" id="edit-second-visit-id" value="">
                                        <div class="mb-3">
                                            <label for="edit-second-visit-location"
                                                class="form-label-modern-v2">LOCATION</label>
                                            <input type="text" id="edit-second-visit-location"
                                                name="second_visit_location" class="form-control-modern w-100">
                                        </div>
                                        <div class="mb-3">
                                            <label for="edit-second-visit-visited-date"
                                                class="form-label-modern-v2">VISITED
                                                DATE</label>
                                            <input type="date" id="edit-second-visit-visited-date"
                                                name="second_visit_visited_date" class="form-control-modern w-100">
                                        </div>
                                        <div class="mb-3">
                                            <label for="edit-second-visit-approval-status"
                                                class="form-label-modern-v2">APPROVAL
                                                STATUS</label>
                                            <input type="text" id="edit-second-visit-approval-status"
                                                name="second_visit_approval_status" class="form-control-modern w-100">
                                        </div>
                                        <div class="mb-3">
                                            <label for="edit-second-visit-approve-amount"
                                                class="form-label-modern-v2">APPROVE
                                                AMOUNT</label>
                                            <input type="number" step="0.01" id="edit-second-visit-approve-amount"
                                                name="second_visit_approve_amount" class="form-control-modern w-100">
                                        </div>
                                        <div class="mb-0">
                                            <label for="edit-second-visit-stock-value"
                                                class="form-label-modern-v2">STOCK
                                                VALUE</label>
                                            <input type="number" step="0.01" id="edit-second-visit-stock-value"
                                                name="second_visit_stock_value" class="form-control-modern w-100">
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion Item 5: Agreement Signings -->
                                <div class="border-bottom border-gray-100">
                                    <button
                                        class="w-100 bg-white border-0 text-start py-3 px-4 d-flex justify-content-between align-items-center collapsed"
                                        type="button" data-bs-toggle="collapse"
                                        data-bs-target="#agreementSigningsCollapse" aria-expanded="false">
                                        <span class="fw-bold text-dark" style="font-size: 0.875rem;"><i
                                                class="bi bi-pen-fill text-info me-2"></i> Agreement Signings</span>
                                        <i class="bi bi-chevron-down text-muted small"></i>
                                    </button>
                                    <div class="collapse px-4 pb-4" id="agreementSigningsCollapse">
                                        <input type="hidden" name="agreement_id" id="edit-agreement-id" value="">
                                        <div class="mb-3">
                                            <label for="edit-agreement-signing-date"
                                                class="form-label-modern-v2">SIGNING
                                                DATE</label>
                                            <input type="date" id="edit-agreement-signing-date"
                                                name="agreement_signing_date" class="form-control-modern w-100">
                                        </div>
                                        <div class="mb-3">
                                            <label for="edit-agreement-location"
                                                class="form-label-modern-v2">LOCATION</label>
                                            <input type="text" id="edit-agreement-location" name="agreement_location"
                                                class="form-control-modern w-100">
                                        </div>
                                        <div class="mb-0">
                                            <label for="edit-agreement-comment"
                                                class="form-label-modern-v2">COMMENT</label>
                                            <textarea id="edit-agreement-comment" name="agreement_comment"
                                                class="form-control-modern w-100" rows="3"></textarea>
                                        </div>
                                    </div>
                                </div>

                                <!-- Accordion Item 6: Comments -->
                                <div class="border-bottom border-gray-100">
                                    <button
                                        class="w-100 bg-white border-0 text-start py-3 px-4 d-flex justify-content-between align-items-center collapsed"
                                        type="button" data-bs-toggle="collapse" data-bs-target="#commentsCollapse"
                                        aria-expanded="false">
                                        <span class="fw-bold text-dark" style="font-size: 0.875rem;"><i
                                                class="bi bi-chat-left-text-fill text-secondary me-2"></i>
                                            Comments</span>
                                        <i class="bi bi-chevron-down text-muted small"></i>
                                    </button>
                                    <div class="collapse px-4 pb-4" id="commentsCollapse">
                                        <div class="mb-3">
                                            <textarea id="edit-new-comment-text" class="form-control-modern w-100 mb-2"
                                                rows="2" placeholder="Add a new comment..."></textarea>
                                            <div class="d-flex justify-content-end">
                                                <button type="button" class="btn btn-sm btn-modern-primary"
                                                    onclick="addEditComment()">Add Comment</button>
                                            </div>
                                        </div>
                                        <hr class="text-muted opacity-25">
                                        <div id="edit-comments-container" class="d-none">
                                            <!-- Injected via js -->
                                        </div>
                                        <div id="edit-comments-empty" class="text-muted small text-center p-2">No
                                            comments recorded.</div>
                                    </div>
                                </div>

                                <!-- Action Buttons right sidebar -->
                                <div class="p-4 bg-light">
                                    <div class="d-flex flex-column gap-2">
                                        <button type="button"
                                            class="btn btn-modern-light w-100 py-2 text-start d-flex justify-content-center align-items-center bg-white shadow-sm border-0"
                                            style="color: #4b5563;">
                                            <i class="bi bi-archive me-2 opacity-75"></i> Archive Lead Record
                                        </button>
                                        <button type="button"
                                            class="btn btn-modern-light w-100 py-2 text-start d-flex justify-content-center align-items-center bg-white shadow-sm border-0"
                                            style="color: #4b5563;">
                                            <i class="bi bi-arrow-repeat me-2 opacity-75"></i> Request Re-Verification
                                        </button>
                                    </div>
                                </div>

                            </div> <!-- End Sticky Sidebar Card -->

                        </div> <!-- End right col -->
                    </div> <!-- End Row -->
                </form> <!-- End Form -->

                <!-- Modals & Overlays from original -->
                <!-- Image Selection Modal -->
                <div class="modal fade" id="imageSelectionModal" tabindex="-1" aria-hidden="true"
                    style="z-index: 1060;">
                    <div class="modal-dialog modal-dialog-centered modal-sm">
                        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px; overflow: hidden;">
                            <div class="modal-body p-0">
                                <div class="p-3 text-center bg-light border-bottom border-gray-200">
                                    <h6 class="fw-bold mb-0 text-dark">Update Photo</h6>
                                </div>
                                <div class="list-group list-group-flush">
                                    <button type="button"
                                        class="list-group-item list-group-item-action p-3 d-flex align-items-center gap-3 border-0 border-bottom border-gray-100"
                                        onclick="triggerFileUpload()">
                                        <div class="d-flex align-items-center justify-content-center bg-primary-subtle text-primary rounded-circle"
                                            style="width: 40px; height: 40px;">
                                            <i class="bi bi-image fs-5"></i>
                                        </div>
                                        <div class="text-start">
                                            <div class="fw-semibold text-dark" style="font-size: 0.9rem;">Upload Image
                                            </div>
                                            <small class="text-muted" style="font-size: 0.75rem;">Browse gallery
                                                files</small>
                                        </div>
                                    </button>
                                    <button type="button"
                                        class="list-group-item list-group-item-action p-3 d-flex align-items-center gap-3 border-0"
                                        onclick="triggerCameraUpload()">
                                        <div class="d-flex align-items-center justify-content-center rounded-circle"
                                            style="width: 40px; height: 40px; background-color: #f3e8ff; color: #9333ea;">
                                            <i class="bi bi-camera fs-5"></i>
                                        </div>
                                        <div class="text-start">
                                            <div class="fw-semibold text-dark" style="font-size: 0.9rem;">Take Photo
                                            </div>
                                            <small class="text-muted" style="font-size: 0.75rem;">Use system
                                                camera</small>
                                        </div>
                                    </button>
                                </div>
                                <div class="p-3 bg-light border-top border-gray-200">
                                    <button type="button" class="btn btn-modern-light w-100 fw-bold shadow-none"
                                        data-bs-dismiss="modal">Cancel</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="progress-container" style="display:none;" class="mt-3">
                    <div class="progress" style="height: 8px; border-radius: 4px;">
                        <div id="progress-bar"
                            class="progress-bar progress-bar-striped progress-bar-animated bg-primary"
                            role="progressbar" style="width: 0%;" aria-valuenow="0" aria-valuemin="0"
                            aria-valuemax="100"></div>
                    </div>
                </div>

                <!-- Video Compression Progress Overlay -->
                <div id="video-compression-overlay"
                    style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(17,24,39,0.9); z-index: 1070; flex-direction: column; justify-content: center; align-items: center; color: white;">
                    <div class="spinner-border text-primary mb-4" role="status" style="width: 3rem; height: 3rem;">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h5 class="fw-bold mb-3 tracking-wide">Compressing Media...</h5>
                    <div class="progress w-50 mb-3"
                        style="height: 6px; border-radius: 3px; background-color: rgba(255,255,255,0.2);">
                        <div id="video-progress-bar"
                            class="progress-bar progress-bar-striped progress-bar-animated bg-success"
                            role="progressbar" style="width: 0%"></div>
                    </div>
                    <p class="text-light opacity-75 small" id="video-progress-text">Please keep this window active.</p>
                </div>

            </div> <!-- End Modal Body -->

            <!-- Modal Footer -->
            <div class="modal-footer d-flex justify-content-between align-items-center flex-wrap gap-3">
                <div class="text-muted d-flex align-items-center gap-2" style="font-size: 0.75rem;">
                    <i class="bi bi-arrow-clockwise text-primary"></i> <span class="fw-medium">Changes are evaluated
                        instantly.</span>
                </div>

                <div class="text-center flex-grow-1 order-0 order-md-1 mb-2 mb-md-0 d-none d-md-block">
                    <div class="d-inline-flex align-items-center justify-content-center fw-bold"
                        style="font-size: 0.9rem; color: #4f46e5; letter-spacing: -0.5px;">
                        <i class="bi bi-layers-fill me-2 fs-25"></i> 2026 © Asipiya Soft Solutions
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3 order-1 order-md-2 ms-auto">
                    <button type="button"
                        class="btn btn-modern-outline border-0 fw-semibold text-muted shadow-none py-2"
                        data-bs-dismiss="modal">Discard</button>
                    <!-- <button type="button" class="btn btn-modern-outline bg-light py-2" data-bs-dismiss="modal">Save as Draft</button> -->
                    <button type="submit" form="customer-form"
                        class="btn btn-modern-primary d-flex align-items-center gap-2 py-2">
                        <i class="bi bi-hdd-network-fill"></i> Finalize & Commit
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
@include('pages.leads.partials.occupation_edit_modal')

<script>
    // --- Dynamic Document / Image Upload Logic for Edit Modal ---

    window.triggerDynamicCamera = function () {
        const fileInput = document.getElementById("dynamic_doc_file");
        if (fileInput) {
            // Only allow taking photo if type is selected
            var description = $("#document_type_select").val();
            if (!description || description === "") {
                Swal.fire("Error!", "Please select a document category first!", "error");
                return;
            }
            
            if (typeof window.openGlobalCamera === "function") {
               window.openGlobalCamera("#dynamic_doc_file");
            } else {
               fileInput.click();
            }
        }
    };

    window.addDocumentToList = async function () {
        var description = $("#document_type_select").val();
        var fileInput = document.getElementById("dynamic_doc_file");

        if (!description || description === "") {
            Swal.fire("Error!", "Please select a document category!", "error");
            return;
        }

        if (fileInput.files.length === 0) {
            Swal.fire("Error!", "Please select or capture a file!", "error");
            return;
        }

        var file = fileInput.files[0];
        var type = description;
        
        // Compress Image or Video if applicable
        if (file.type.match("image.*") && typeof compressImage === 'function') {
            try {
                file = await compressImage(file);
                console.log("Compressed document image size:", (file.size / 1024).toFixed(2) + " KB");
            } catch (e) {
                console.error("Image Compression failed", e);
            }
        } else if (file.type.match("video.*") && typeof compressVideo === 'function') {
            try {
                file = await compressVideo(file);
                console.log("Compressed document video size:", (file.size / 1024).toFixed(2) + " KB");
            } catch (e) {
                console.error("Video Compression failed", e);
            }
        }

        // Create Thumbnail
        var thumbHtml = "";
        if (file.type.match("image.*")) {
            var objectUrl = URL.createObjectURL(file);
            thumbHtml = `<br><img src="${objectUrl}" class="img-thumbnail mt-1" style="height: 50px;">`;
        }

        var index = new Date().getTime(); // Unique ID for form arrays
        var row = `<tr>
            <td class="ps-3 py-3">
                <div class="d-flex align-items-center">
                    <i class="bi bi-file-earmark-text text-primary me-3 fs-4"></i>
                    <span class="fw-semibold text-dark">${type}</span>
                </div>
                <input type="hidden" name="customerDocuments[${index}][name]" value="${type}">
                ${thumbHtml}
            </td>
            <td class="text-end pe-3 py-3">
                 <div class="d-flex gap-2 justify-content-end">
                    <button type="button" class="btn btn-sm btn-modern-light rounded-circle px-2 py-1" onclick="$(this).closest('tr').remove()"><i class="bi bi-trash text-danger"></i></button>
                 </div>
            </td>
        </tr>`;

        // Create a hidden input containing the actual compressed file
        var newFileInput = $('<input type="file" class="d-none">');
        newFileInput.attr("name", `customerDocuments[${index}][file]`);

        const dataTransfer = new DataTransfer();
        dataTransfer.items.add(file);
        newFileInput[0].files = dataTransfer.files;

        var rowObj = $(row);
        rowObj.find("td:eq(0)").append(newFileInput);
        $("#documenttable tbody").append(rowObj);

        // Reset inputs
        $(fileInput).val("");
        $("#document_type_select").val("").trigger("change");
        $("#document_upload_container").slideUp();
        
        if(typeof Toast !== 'undefined') {
            Toast.fire({
                icon: "success",
                title: "Document added to list",
            });
        }
    };
    
    window.markImageForDeletion = function(btnElement, imageId) {
        // Find or create a hidden input array to store deleted image IDs
        let deletedContainer = $('#deleted_images_container');
        if(deletedContainer.length === 0) {
            $('#customer-form').append('<div id="deleted_images_container"></div>');
            deletedContainer = $('#deleted_images_container');
        }
        
        deletedContainer.append(`<input type="hidden" name="deleted_image_ids[]" value="${imageId}">`);
        
        // Remove the row visually
        $(btnElement).closest('tr').remove();
        
        if(typeof Toast !== 'undefined') {
            Toast.fire({
                icon: "info",
                title: "Image marked for removal",
            });
        }
    }
</script>