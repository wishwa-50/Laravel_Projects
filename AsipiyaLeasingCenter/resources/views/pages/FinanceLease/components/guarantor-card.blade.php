<div class="card border-0 shadow-premium rounded-4 overflow-hidden mb-4">
    <input type="hidden" name="guarantor_{{ $id }}_index" value="{{ $id }}">
    <div class="card-body p-4">
        <!-- Card Header -->
        <div class="d-flex align-items-center justify-content-between mb-4 pb-3 border-bottom border-light">
            <div class="d-flex align-items-center">
                <div class="rounded-3 bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                    <i class="bi bi-person-video2 text-primary fs-5"></i>
                </div>
                <div>
                    <h6 class="mb-0 fw-bold text-dark">Guarantor {{ $id }} Details</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">Verification and identity summary</small>
                </div>
            </div>
            @if($required ?? false)
                <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-3 py-2 fw-bold" style="font-size: 0.7rem;">Required</span>
            @endif
        </div>

        <!-- Form Fields -->
        <div class="row g-4 mb-5">
            <div class="col-md-6">
                <label class="form-label text-dark fw-bold small text-uppercase mb-2" style="letter-spacing: 0.5px;">Guarantor Type <span class="text-danger">*</span></label>
                <select class="form-select select2" name="guarantors[{{ $id }}][type]" data-placeholder="Select Type">
                    <option value="separate" selected>Separate</option>
                    <option value="combined">Combined</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label text-dark fw-bold small text-uppercase mb-2" style="letter-spacing: 0.5px;">Select Guarantor <span class="text-danger">*</span></label>
                <select class="form-select select2" name="guarantors[{{ $id }}][customer_id]" data-placeholder="Select Guarantor">
                    <option value="">Select Guarantor</option>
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

        <!-- Guarantor Overview Card -->
        <div class="card border border-light rounded-4 bg-light bg-opacity-25 shadow-sm p-4">
            <h6 class="fw-bold text-dark mb-4" style="font-size: 0.9rem;">Guarantor {{ $id }} Details</h6>
            
            <div class="row g-0">
                <!-- Left Section: Avatar & Action -->
                <div class="col-md-5 pe-md-4 border-end border-light d-flex flex-column align-items-center justify-content-center py-2">
                    <div class="badge badge-eligible rounded-pill px-3 py-2 mb-4">
                        <i class="bi bi-check-circle-fill me-1"></i> Eligible for Loan
                    </div>

                    <div id="guarantor_{{ $id }}_photo_container" class="rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center mb-3" style="width: 110px; height: 110px; border: 4px solid #fff;">
                        <img id="guarantor_{{ $id }}_photo_img" src="" class="rounded-circle d-none" style="width: 100%; height: 100%; object-fit: cover;">
                        <i id="guarantor_{{ $id }}_photo_icon" class="bi bi-person text-secondary opacity-25" style="font-size: 3.5rem;"></i>
                    </div>

                    <div class="text-center mb-4">
                        <h6 id="guarantor_{{ $id }}_name_title" class="fw-bold text-dark mb-1">No Profile Selected</h6>
                        <p class="text-muted text-uppercase fw-bold m-0" style="font-size: 0.65rem; letter-spacing: 1px;">Awaiting Selection</p>
                    </div>

                    <button type="button" class="btn btn-outline-primary rounded-pill px-4 fw-bold" id="guarantor_{{ $id }}_btn_view_kyc" style="font-size: 0.8rem; border-width: 2px;">
                        View KYC Profile
                    </button>
                </div>

                <!-- Right Section: Details Grid -->
                <div class="col-md-7 ps-md-4 py-2">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                            <span class="info-label"><i class="bi bi-person me-2"></i> Full Name</span>
                            <span id="guarantor_{{ $id }}_name" class="info-value text-muted">-</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                            <span class="info-label"><i class="bi bi-credit-card-2-front me-2"></i> NIC / National ID</span>
                            <span id="guarantor_{{ $id }}_nic" class="info-value text-muted">-</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                            <span class="info-label"><i class="bi bi-telephone me-2"></i> Contact</span>
                            <span id="guarantor_{{ $id }}_contact" class="info-value text-muted">-</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                            <span class="info-label"><i class="bi bi-geo-alt me-2"></i> Address</span>
                            <span id="guarantor_{{ $id }}_address" class="info-value text-muted">-</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                            <span class="info-label"><i class="bi bi-briefcase me-2"></i> Ongoing Loans</span>
                            <span id="guarantor_{{ $id }}_loans" class="info-value text-dark">0</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-1">
                            <span class="info-label"><i class="bi bi-wallet2 me-2"></i> Total Savings</span>
                            <span id="guarantor_{{ $id }}_savings" class="info-value text-primary fs-6">0.00</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
