<div class="border-0 mt-0 rounded-4 overflow-hidden mb-4">
    <div class=" p-4">
        <!-- Card Header -->
        <div class="mb-4 d-flex align-items-center">
            <div class="rounded-circle bg-primary bg-opacity-10 d-flex align-items-center justify-content-center me-3 shadow-sm"
                style="width: 45px; height: 45px;">
                <i class="bi bi-people text-primary fs-5"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold text-primary text-uppercase"
                    style="letter-spacing: 1px; font-size: 0.95rem;">Introducer Details</h5>
                <small class="text-muted" style="font-size: 0.75rem;">Lease referral agent / agency profile</small>
            </div>
        </div>


        <!-- Form Fields -->
        <div class="card border shadow-none rounded-4 mb-4 bg-white">
            <div class="card-body p-4">
                <h6
                    class="text-uppercase fw-bold mb-4 small border-bottom border-amber border-opacity-25 pb-2 text-muted">
                    Search Introducer</h6>
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label fw-bold small text-muted">Search by Name, NIC, or Reg No <span
                                class="text-danger">*</span></label>
                        <select class="form-control select2 shadow-sm" name="introducer_id" id="lease-introducer-search"
                            style="width: 100%;"
                            data-placeholder="Search by Name, NIC (e.g. 199...), or Registration No">
                            <option value=""></option>
                            @foreach($introducers as $introducer)
                                <option value="{{ $introducer->id }}">
                                    {{ $introducer->name }}
                                    {{ $introducer->registration_no ? ' - ' . $introducer->registration_no : '' }}
                                    {{ $introducer->introducer_type ? ' (' . $introducer->introducer_type . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>
        </div>

        <!-- Introducer Overview Card -->
        <div class="card border border-light rounded-4 bg-light bg-opacity-25 shadow-sm p-4">
            <h6 class="fw-bold text-dark mb-4" style="font-size: 0.9rem;">Introducer Summary</h6>

            <div class="row g-0">
                <!-- Left Section: Avatar & Action -->
                <div
                    class="col-md-5 pe-md-4 border-end border-light d-flex flex-column align-items-center justify-content-center py-2">
                    <div
                        class="badge rounded-pill px-3 py-2 mb-4 bg-success bg-opacity-10 text-success border border-success border-opacity-25">
                        <i class="bi bi-patch-check-fill me-1"></i> Verified Agent
                    </div>

                    <div id="introducer_photo_container"
                        class="rounded-circle bg-white shadow-sm d-flex align-items-center justify-content-center mb-3"
                        style="width: 110px; height: 110px; border: 4px solid #fff;">
                        <i id="introducer_photo_icon" class="bi bi-person-badge text-secondary opacity-25"
                            style="font-size: 3.5rem;"></i>
                    </div>

                    <div class="text-center mb-4">
                        <h6 id="introducer_name_title" class="fw-bold text-dark mb-1">No Introducer Selected</h6>
                        <p id="introducer_type_badge" class="badge bg-secondary opacity-50 text-uppercase fw-bold m-0"
                            style="font-size: 0.65rem; letter-spacing: 1px;">Awaiting Selection</p>
                    </div>

                    <button type="button" class="btn btn-outline-primary rounded-pill px-4 fw-bold"
                        id="introducer_btn_view_profile" style="font-size: 0.8rem; border-width: 2px;">
                        View Full Profile
                    </button>
                </div>

                <!-- Right Section: Details Grid -->
                <div class="col-md-7 ps-md-4 py-2">
                    <div class="d-flex flex-column gap-3">
                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                            <span class="small fw-bold text-muted"><i class="bi bi-person-lines-fill me-2"></i> Name /
                                Agency</span>
                            <span id="introducer_name" class="fw-bold text-dark small">-</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                            <span class="small fw-bold text-muted"><i class="bi bi-card-text me-2"></i> Registration /
                                NIC</span>
                            <span id="introducer_reg_no" class="fw-bold text-dark small">-</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                            <span class="small fw-bold text-muted"><i class="bi bi-telephone me-2"></i> Primary
                                Contact</span>
                            <span id="introducer_contact" class="fw-bold text-dark small">-</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                            <span class="small fw-bold text-muted"><i class="bi bi-geo-alt me-2"></i> Address</span>
                            <span id="introducer_address" class="fw-bold text-dark small text-end"
                                style="max-width: 200px;">-</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center border-bottom border-light pb-2">
                            <span class="small fw-bold text-muted"><i class="bi bi-percent me-2"></i> Commission
                                Rate</span>
                            <span id="introducer_commission" class="fw-bold text-primary small">0.00%</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center pt-1">
                            <span class="small fw-bold text-muted"><i class="bi bi-info-circle me-2"></i> Status</span>
                            <span id="introducer_status" class="badge bg-light text-muted fw-bold">N/A</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>