<div class="customer-view-container bg-white rounded-4 overflow-hidden">
    <!-- Header Section -->
    <div class="text-center pt-5 pb-4 px-4 bg-white">
        <div class="position-relative d-inline-block mb-3">
            @php
            $avatarParams = "name=" . urlencode($customer->full_name ?? 'User') . "&background=EBF4FF&color=7F9CF5&size=128";
            $profileImage = $customer->customer_photo ? asset('storage/' . $customer->customer_photo) : 'https://ui-avatars.com/api/?' . $avatarParams;
            @endphp

            <div class="p-1 rounded-circle border border-2 border-primary-light position-relative">
                <img src="{{ $profileImage }}"
                    alt="Profile"
                    class="rounded-circle shadow-sm"
                    style="width: 110px; height: 110px; object-fit: cover;">

                <span class="position-absolute bottom-0 end-0 p-2 bg-{{ $customer->deleted_at ? 'danger' : 'success' }} border border-2 border-white rounded-circle"
                    data-bs-toggle="tooltip" title="Status: {{ $customer->deleted_at ? 'Inactive' : 'Active' }}">
                    <span class="visually-hidden">Status</span>
                </span>
            </div>
        </div>

        <h4 class="fw-bold text-dark mb-1">{{ $customer->full_name }}</h4>
        <div class="d-flex justify-content-center align-items-center gap-2 text-muted mb-4">
            <span class="badge bg-white text-dark border border-light shadow-sm px-3 py-2 rounded-pill fw-normal">
                Code: <strong>{{ $customer->customer_code }}</strong>
            </span>
            <small class="text-muted">•</small>
            <span class="text-secondary">{{ $customer->route->route_name ?? 'No Route' }}</span>
        </div>

        <div class="d-flex justify-content-center gap-3">
            <a href="tel:{{ $customer->contact_no }}" class="btn btn-outline-primary rounded-pill px-4 py-2 fw-medium transition-hover">
                <i class="bi bi-telephone mb-1 d-inline-block"></i> Call
            </a>
            <a href="mailto:{{ $customer->email }}" class="btn btn-outline-dark rounded-pill px-4 py-2 fw-medium transition-hover">
                <i class="bi bi-envelope mb-1 d-inline-block"></i> Email
            </a>
            <a href="{{ route('customers.edit', $customer->id) }}" class="btn btn-primary-common rounded-pill px-4 py-2 fw-medium shadow-sm transition-hover">
                <i class="bi bi-pencil-square mb-1 d-inline-block"></i> Edit
            </a>
        </div>
    </div>

    <hr class="border-light m-0 opacity-50">

    <!-- Details Section -->
    <div class="p-4 px-md-5 py-5">

        <!-- General Info -->
        <h6 class="text-uppercase text-muted text-xs fw-bold mb-4 tracking-wide text-center">General Info</h6>
        <div class="row g-4 mb-5 text-center">
            <div class="col-6 col-md-3">
                <small class="text-muted d-block mb-1">NIC Number</small>
                <div class="fw-bold text-dark fs-6">{{ $customer->new_nic ?? $customer->old_nic ?? '-' }}</div>
            </div>
            <div class="col-6 col-md-3">
                <small class="text-muted d-block mb-1">Date of Birth</small>
                <div class="fw-bold text-dark fs-6">{{ $customer->dob ?? '-' }}</div>
            </div>
            <div class="col-6 col-md-3">
                <small class="text-muted d-block mb-1">Gender</small>
                <div class="fw-bold text-dark fs-6">{{ $customer->gender ?? '-' }}</div>
            </div>
            <div class="col-6 col-md-3">
                <small class="text-muted d-block mb-1">Civil Status</small>
                <div class="fw-bold text-dark fs-6">{{ $customer->civil_status ?? '-' }}</div>
            </div>
        </div>

        <hr class="border-light my-4 opacity-50 w-75 mx-auto">

        <!-- Contact & Location -->
        <h6 class="text-uppercase text-muted text-xs fw-bold mb-4 tracking-wide text-center">Contact & Location</h6>
        <div class="row g-4 mb-5 text-center">
            <div class="col-12">
                <small class="text-muted d-block mb-1">Permanent Address</small>
                <div class="fw-medium text-dark">
                    {{ implode(', ', array_filter([$customer->per_address_line_1, $customer->per_address_line_2, $customer->per_address_line_3])) ?: '-' }}
                </div>
            </div>
            <div class="col-12">
                <small class="text-muted d-block mb-1">City / Province</small>
                <div class="fw-medium text-dark">
                    {{ $customer->postal_city ?? '-' }}{{ $customer->postal_province ? ', ' . $customer->postal_province : '' }}
                </div>
            </div>
        </div>

        <!-- Occupation -->
        @if($customer->type || $customer->designation)
        <hr class="border-light my-4 opacity-50 w-75 mx-auto">

        <h6 class="text-uppercase text-muted text-xs fw-bold mb-4 tracking-wide text-center">Occupation</h6>
        <div class="row g-4 mb-4 text-center">
            <div class="col-6">
                <small class="text-muted d-block mb-1">Type</small>
                <div class="fw-bold text-dark">{{ $customer->type ?? '-' }}</div>
            </div>
            <div class="col-6">
                <small class="text-muted d-block mb-1">Designation</small>
                <div class="fw-bold text-dark">{{ $customer->designation ?? '-' }}</div>
            </div>
            <div class="col-12 mt-3">
                <small class="text-muted d-block mb-1">Monthly Income</small>
                <div class="fw-bold text-success fs-5">{{ isset($customer->monthly_salary_income) ? number_format((float)$customer->monthly_salary_income, 2) : '-' }}</div>
            </div>
        </div>
        @endif

        <!-- Metadata Footer -->
        <div class="mt-5 pt-3 border-top border-light">
            <div class="row text-center text-muted small gy-2">
                <div class="col-md-4">
                    Created By: <span class="fw-medium text-dark">{{ $customer->creator->name ?? 'System' }}</span>
                </div>
                <div class="col-md-4">
                    Created: <span class="fw-medium text-dark">{{ $customer->created_at->format('Y-m-d') }}</span>
                </div>
                <div class="col-md-4">
                    Updated: <span class="fw-medium text-dark">{{ $customer->updated_at->format('Y-m-d') }}</span>
                </div>
            </div>
        </div>

    </div>
</div>

<style>
    .text-xs {
        font-size: 0.75rem;
    }

    .tracking-wide {
        letter-spacing: 0.05em;
    }

    .border-primary-light {
        border-color: rgba(63, 128, 234, 0.2) !important;
    }

    .transition-hover {
        transition: transform 0.2s, box-shadow 0.2s;
    }

    .transition-hover:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.08) !important;
    }

    .bg-white {
        background-color: #ffffff !important;
    }
</style>