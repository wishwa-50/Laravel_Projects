<!-- View Lead Modal -->
<div class="modal fade modal-modern" id="viewLeadModal" tabindex="-1" aria-labelledby="viewLeadModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <!-- Modal Header -->
            <div class="modal-header d-flex justify-content-between align-items-center">
                <div class="d-flex align-items-center gap-3">
                    <div class="position-relative">
                        <img src="" id="view-customer-photo" class="rounded-circle border"
                            style="width: 48px; height: 48px; object-fit: cover;" alt="Avatar"
                            onerror="this.src='/storage/images/placeholder.png';">
                        <span class="position-absolute bottom-0 end-0 bg-success border border-white rounded-circle"
                            style="width: 12px; height: 12px;"></span>
                    </div>
                    <div>
                        <div class="d-flex flex-column gap-1 mb-1">
                            <div class="d-flex align-items-left gap-2">
                                <h5 id="view-lead-name" class="modal-title fw-bold m-0" style="font-size: 1.125rem;">
                                    Loading...</h5>
                                <div id="view-status"></div>
                            </div>
                            <div class="d-flex align-items-left gap-2">
                                <span id="view-lead-type" class="badge rounded-pill"
                                    style="font-size: 0.65rem; background-color: #fef9c3; color: #a16207; border: 1px solid #fde047;"></span>
                                <span id="view-lead-source"
                                    class="badge rounded-pill bg-light text-secondary border"></span>
                            </div>
                            <div class="text-muted d-flex align-items-center gap-1" style="font-size: 0.75rem;">
                                <i class="bi bi-clock-history"></i> Created: <span id="view-created-at"></span> • ID:
                                <span id="view-lead-id"></span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <!-- Dynamic Approval Buttons -->
                    <button type="button"
                        class="btn d-none btn-modern-outline d-flex align-items-center gap-2 py-1 px-3 js-update-lead-status ml-2"
                        id="btn-status-action-1" data-status="">
                        <i class="bi bi-hourglass-split"></i> <span class="btn-text"></span>
                    </button>
                    <button type="button"
                        class="btn d-none btn-modern-outline d-flex align-items-center gap-2 py-1 px-3 js-update-lead-status"
                        id="btn-status-action-2" data-status="">
                        <i class="bi bi-check-circle"></i> <span class="btn-text"></span>
                    </button>
                    <button type="button"
                        class="btn d-none btn-outline-danger d-flex align-items-center gap-2 py-1 px-3 js-update-lead-status"
                        id="btn-status-reject" data-status="rejected">
                        <i class="bi bi-x-circle"></i> <span class="btn-text">Reject Lead</span>
                    </button>
                    <button type="button"
                        class="btn btn-modern-outline d-flex align-items-center gap-2 py-1 px-3 js-edit-lead-btn"
                        id="btn-edit-lead">
                        <i class="bi bi-pencil"></i> Edit Details
                    </button>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>

            <!-- Modal Content Body -->
            <div class="modal-body position-relative">

                <div class="d-flex justify-content-end gap-3 text-muted mb-4">
                    <a href="#" class="text-decoration-none text-muted small d-flex align-items-center gap-1"><i
                            class="bi bi-share"></i> Share</a>
                    <a href="#" class="text-decoration-none text-muted small d-flex align-items-center gap-1"><i
                            class="bi bi-download"></i> Export PDF</a>
                    <a href="#" class="text-decoration-none text-muted small"><i class="bi bi-three-dots"></i></a>
                </div>

                <!-- 4 Stats Cards -->
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <div class="card-modern-v2 mb-0 h-100">
                            <div class="card-modern-v2-body p-3 d-flex align-items-center gap-3">
                                <div class="section-icon-box"
                                    style="background-color: #e0f2fe; color: #0284c7; width: 44px; height: 44px; margin-right: 0;">
                                    <i class="bi bi-currency-dollar fs-5"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="form-label-modern-v2 mb-1">REQUESTED AMOUNT</div>
                                    <div class="fw-bolder text-dark mb-0 fs-6 text-truncate" id="view-loan-amount">-
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card-modern-v2 mb-0 h-100">
                            <div class="card-modern-v2-body p-3 d-flex align-items-center gap-3">
                                <div class="section-icon-box"
                                    style="background-color: #ffe4e6; color: #e11d48; width: 44px; height: 44px; margin-right: 0;">
                                    <i class="bi bi-calendar-range fs-5"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="form-label-modern-v2 mb-1">REPAYMENT PERIOD</div>
                                    <div class="fw-bolder text-dark mb-0 fs-6 text-truncate" id="view-periods">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card-modern-v2 mb-0 h-100">
                            <div class="card-modern-v2-body p-3 d-flex align-items-center gap-3">
                                <div class="section-icon-box"
                                    style="background-color: #dcfce7; color: #16a34a; width: 44px; height: 44px; margin-right: 0;">
                                    <i class="bi bi-briefcase fs-5"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="form-label-modern-v2 mb-1">BUSINESS CATEGORY</div>
                                    <div class="fw-bolder text-dark mb-0 fs-6 text-truncate"
                                        id="view-business-category">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card-modern-v2 mb-0 h-100">
                            <div class="card-modern-v2-body p-3 d-flex align-items-center gap-3">
                                <div class="section-icon-box"
                                    style="background-color: #f3e8ff; color: #9333ea; width: 44px; height: 44px; margin-right: 0;">
                                    <i class="bi bi-geo-alt fs-5"></i>
                                </div>
                                <div class="overflow-hidden">
                                    <div class="form-label-modern-v2 mb-1">TARGET CITY</div>
                                    <div class="fw-bolder text-dark mb-0 fs-6 text-truncate" id="view-city">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row g-4">
                    <!-- Left Column -->
                    <div class="col-lg-8">

                        <!-- Personal & Contact Intelligence -->
                        <div class="card-modern-v2 mb-4">
                            <div class="card-modern-v2-header">
                                <div class="section-icon-box" style="background-color: #ffe4e6; color: #e11d48;">
                                    <i class="bi bi-person-badge-fill"></i>
                                </div>
                                <h6 class="section-title-modern">Personal & Contact Intelligence</h6>
                            </div>
                            <div class="card-modern-v2-body">
                                <div class="row g-4">
                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2">LEGAL FULL NAME</div>
                                        <div class="fw-medium fs-6 text-dark text-truncate" id="view-full-name">-</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2">NAME WITH INITIALS</div>
                                        <div class="fw-medium fs-6 text-dark text-truncate" id="view-name-initials">-
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2">TITLE & POSTFIX</div>
                                        <div class="fw-medium fs-6 text-dark text-truncate" id="view-title-postfix">-
                                        </div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2">GENDER</div>
                                        <div class="fw-medium fs-6 text-dark" id="view-gender">-</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2">DATE OF BIRTH</div>
                                        <div class="fw-medium fs-6 text-dark" id="view-dob">-</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2">CIVIL STATUS</div>
                                        <div class="fw-medium fs-6 text-dark" id="view-civil-status">-</div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2"><i class="bi bi-envelope me-1"></i> PRIMARY
                                            EMAIL</div>
                                        <div class="fw-medium fs-6 text-dark text-truncate" id="view-email">-</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2"><i class="bi bi-phone me-1"></i> MOBILE NUMBER
                                        </div>
                                        <div class="fw-medium fs-6 text-dark" id="view-phone-main">-</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2"><i class="bi bi-telephone me-1"></i> SECONDARY
                                            CONTACT</div>
                                        <div class="fw-medium fs-6 text-dark" id="view-contact-1">-</div>
                                    </div>

                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2">OTHER CONTACTS</div>
                                        <div class="fw-medium fs-6 text-dark" id="view-other-contact">-</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2">NIC NUMBER</div>
                                        <div class="fw-medium fs-6 text-dark" id="view-nic">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Routing & Strategic Assignments -->
                        <div class="card-modern-v2 mb-4">
                            <div class="card-modern-v2-header">
                                <div class="section-icon-box" style="background-color: #e0f2fe; color: #0284c7;">
                                    <i class="bi bi-diagram-3-fill"></i>
                                </div>
                                <h6 class="section-title-modern">Routing & Strategic Assignments</h6>
                            </div>
                            <div class="card-modern-v2-body">
                                <div class="row g-4">
                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2">ASSIGNED ROUTE ID</div>
                                        <div class="fw-medium fs-6 text-dark" id="view-route-id">-</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2">RECOVERY OFFICER</div>
                                        <div class="fw-medium fs-6 text-dark" id="view-recovery-officer">-</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2">ADMINISTRATIVE DISTRICT</div>
                                        <div class="fw-medium fs-6 text-dark" id="view-district">-</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2">CUSTOMER LEAD CODE</div>
                                        <div class="fw-medium fs-6 text-dark" id="view-customer-code">-</div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-label-modern-v2">COLLECTION TYPE</div>
                                        <div class="fw-medium fs-6 text-dark text-capitalize" id="view-collection-type">
                                            -</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Geographic Intelligence -->
                        <div class="card-modern-v2 mb-4">
                            <div class="card-modern-v2-header">
                                <div class="section-icon-box" style="background-color: #dcfce7; color: #16a34a;">
                                    <i class="bi bi-geo-alt-fill"></i>
                                </div>
                                <h6 class="section-title-modern">Geographic Intelligence</h6>
                            </div>
                            <div class="card-modern-v2-body">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <div class="form-label-modern-v2"><i class="bi bi-house-door me-1"></i>
                                            PERMANENT RESIDENCE</div>
                                        <p class="text-dark fs-6 mb-0" id="view-per-address" style="line-height: 1.6;">-
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-label-modern-v2"><i class="bi bi-envelope me-1"></i> POSTAL /
                                            SHIPPING ADDRESS</div>
                                        <p class="text-dark fs-6 mb-0" id="view-postal-address"
                                            style="line-height: 1.6;">-</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Professional Profile -->
                        <div class="card-modern-v2 mb-4">
                            <div class="card-modern-v2-header">
                                <div class="section-icon-box" style="background-color: #fef3c7; color: #d97706;">
                                    <i class="bi bi-briefcase-fill"></i>
                                </div>
                                <h6 class="section-title-modern">Employment & Occupations</h6>
                            </div>
                            <div class="card-modern-v2-body p-0">
                                <div id="view-occupations-container" class="table-responsive d-none">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light"
                                            style="font-size: 0.75rem; text-transform: uppercase; color: #6b7280; letter-spacing: 0.5px;">
                                            <tr>
                                                <th class="ps-4 py-3 border-0">TYPE</th>
                                                <th class="py-3 border-0">DESIGNATION</th>
                                                <th class="py-3 border-0">MONTHLY INCOME</th>
                                                <th class="pe-4 py-3 border-0">BUSINESS/WORK ADDRESS</th>
                                                <th class="pe-4 py-3 border-0 text-end">ACTIONS</th>
                                            </tr>
                                        </thead>
                                        <tbody id="view-occupations-body" style="font-size: 0.875rem;">
                                            <!-- injected via js -->
                                        </tbody>
                                    </table>
                                </div>
                                <div id="view-occupations-empty" class="text-muted small text-center p-4">No occupations
                                    recorded.</div>
                            </div>
                        </div>

                        <!-- Banking Accounts -->
                        <div class="card-modern-v2 mb-4">
                            <div class="card-modern-v2-header">
                                <div class="section-icon-box" style="background-color: #ffedd5; color: #ea580c;">
                                    <i class="bi bi-bank2"></i>
                                </div>
                                <h6 class="section-title-modern">Bank Accounts</h6>
                            </div>
                            <div class="card-modern-v2-body p-0">
                                <div id="view-bank-accounts-container" class="table-responsive d-none">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="bg-light"
                                            style="font-size: 0.75rem; text-transform: uppercase; color: #6b7280; letter-spacing: 0.5px;">
                                            <tr>
                                                <th class="ps-4 py-3 border-0">BANK NAME</th>
                                                <th class="py-3 border-0">ACCOUNT NAME</th>
                                                <th class="py-3 border-0">ACCOUNT NUMBER</th>
                                                <th class="pe-4 py-3 border-0">BRANCH</th>
                                            </tr>
                                        </thead>
                                        <tbody id="view-bank-accounts-body" style="font-size: 0.875rem;">
                                            <!-- injected via js -->
                                        </tbody>
                                    </table>
                                </div>
                                <div id="view-bank-accounts-empty" class="text-muted small text-center p-4">No bank
                                    accounts recorded.</div>
                            </div>
                        </div>

                        <!-- Evidence & Documentation -->
                        <div class="card-modern-v2 mb-4">
                            <div class="card-modern-v2-header d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="section-icon-box" style="background-color: #f3e8ff; color: #9333ea;">
                                        <i class="bi bi-files"></i>
                                    </div>
                                    <h6 class="section-title-modern">Evidence & Documentation</h6>
                                </div>
                                <a href="#" class="btn btn-modern-light py-1 px-3" style="font-size: 0.75rem;">Manage
                                    Gallery</a>
                            </div>
                            <div class="card-modern-v2-body">
                                <div class="row g-3" id="view-images-grid">
                                    <!-- Images will be injected here -->
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Right Column -->
                    <div class="col-lg-4">

                        <!-- Field Verification -->
                        <div class="card-modern-v2 mb-4">
                            <div class="card-modern-v2-header d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <div class="section-icon-box" style="background-color: #fee2e2; color: #ef4444;">
                                        <i class="bi bi-shield-check"></i>
                                    </div>
                                    <h6 class="section-title-modern">Field Verification</h6>
                                </div>
                                <span class="badge bg-dark rounded-pill fw-normal" style="font-size: 0.65rem;">ACTIVE
                                    SCAN</span>
                            </div>
                            <div class="card-modern-v2-body">
                                <div class="mb-4">
                                    <div class="form-label-modern-v2 mb-2"><i class="bi bi-file-earmark-text me-1"></i>
                                        FIELD INVESTIGATOR NOTES</div>
                                    <div class="bg-light p-3 rounded text-muted fst-italic small" id="view-visit-notes"
                                        style="line-height: 1.6;">
                                        -
                                    </div>
                                </div>
                                <div class="mb-4" id="view-coordinates-container">
                                    <div class="form-label-modern-v2"><i class="bi bi-geo-alt me-1"></i> REPORTED
                                        COORDINATES</div>
                                    <div class="fw-bolder fs-6 text-dark mt-1" id="view-visited-lat-lng">-</div>
                                </div>
                                <div class="mb-4">
                                    <div class="form-label-modern-v2">VERIFICATION ACCURACY</div>
                                    <div class="fw-bolder fs-6 text-dark mt-1 d-flex align-items-center gap-2">
                                        <span id="view-accuracy">98.4%</span> <span class="text-muted fw-normal"
                                            style="font-size: 0.75rem;">(GPS Lock)</span>
                                    </div>
                                </div>
                                <a href="#"
                                    class="btn btn-modern-light w-100 py-2 mt-2 d-flex align-items-center justify-content-center gap-2 text-primary"
                                    style="font-size: 0.875rem;">
                                    <i class="bi bi-box-arrow-up-right"></i> View on High-Res Map
                                </a>
                            </div>
                        </div>

                        <!-- General Observations -->
                        <div class="card-modern-v2 mb-4">
                            <div class="card-modern-v2-header d-flex justify-content-between align-items-center cursor-pointer"
                                data-bs-toggle="collapse" href="#collapseObservations" role="button"
                                aria-expanded="true" aria-controls="collapseObservations">
                                <div class="d-flex align-items-center">
                                    <div class="section-icon-box" style="background-color: #f1f5f9; color: #64748b;">
                                        <i class="bi bi-journal-text"></i>
                                    </div>
                                    <h6 class="section-title-modern">General Observations</h6>
                                </div>
                                <i class="bi bi-chevron-down text-muted"></i>
                            </div>
                            <div class="collapse show" id="collapseObservations">
                                <div class="card-modern-v2-body border-top border-gray-100">
                                    <p class="text-dark fs-6 mb-0" id="view-notes" style="line-height: 1.6;">-</p>
                                </div>
                            </div>
                        </div>

                        <!-- Visit Intelligence -->
                        <div class="card-modern-v2 mb-4">
                            <div class="card-modern-v2-header d-flex justify-content-between align-items-center cursor-pointer"
                                data-bs-toggle="collapse" href="#collapseVisitIntel" role="button" aria-expanded="false"
                                aria-controls="collapseVisitIntel">
                                <div class="d-flex align-items-center">
                                    <div class="section-icon-box" style="background-color: #fff7ed; color: #f97316;">
                                        <i class="bi bi-pin-map-fill"></i>
                                    </div>
                                    <h6 class="section-title-modern">Visit Intelligence</h6>
                                </div>
                                <i class="bi bi-chevron-down text-muted"></i>
                            </div>
                            <div class="collapse" id="collapseVisitIntel">
                                <div class="card-modern-v2-body border-top border-gray-100">
                                    <div class="mb-3">
                                        <div class="form-label-modern-v2">LEAD HOME COORDINATES</div>
                                        <div class="fw-bolder fs-6 text-dark mt-1" id="view-lat-lng">-</div>
                                    </div>
                                    <div id="view_location_map_container" class="mb-3" style="display: none;">
                                        <div id="view_location_map"
                                            style="height: 200px; width: 100%; border-radius: 8px; border: 1px solid #e5e7eb;">
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-label-modern-v2">LEAD BUSINESS COORDINATES</div>
                                        <div class="fw-bolder fs-6 text-dark mt-1" id="view-bus-lat-lng">-</div>
                                    </div>
                                    <div id="view_bus_location_map_container" class="mb-3" style="display: none;">
                                        <div id="view_bus_location_map"
                                            style="height: 200px; width: 100%; border-radius: 8px; border: 1px solid #e5e7eb;">
                                        </div>
                                    </div>
                                    <div class="mb-0">
                                        <div class="form-label-modern-v2">VISIT STATUS</div>
                                        <div class="fw-bolder fs-6 text-dark mt-1" id="view-is-visited">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- First Visits -->
                        <div class="card-modern-v2 mb-4">
                            <div class="card-modern-v2-header d-flex justify-content-between align-items-center cursor-pointer collapsed"
                                data-bs-toggle="collapse" href="#collapseFirstVisits" role="button"
                                aria-expanded="false" aria-controls="collapseFirstVisits">
                                <div class="d-flex align-items-center">
                                    <div class="section-icon-box" style="background-color: #e0e7ff; color: #4f46e5;">
                                        <i class="bi bi-person-check-fill"></i>
                                    </div>
                                    <h6 class="section-title-modern">First Visits</h6>
                                </div>
                                <i class="bi bi-chevron-down text-muted"></i>
                            </div>
                            <div class="collapse" id="collapseFirstVisits">
                                <div class="card-modern-v2-body border-top border-gray-100">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="form-label-modern-v2 mb-0">ID</div>
                                        <div class="fw-medium text-dark fs-6 text-end" id="view-first-visit-id">-</div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="form-label-modern-v2 mb-0">SCHEDULED DATE</div>
                                        <div class="fw-medium text-dark fs-6 text-end"
                                            id="view-first-visit-scheduled-date">-</div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="form-label-modern-v2 mb-0">VISITED DATE</div>
                                        <div class="fw-medium text-dark fs-6 text-end"
                                            id="view-first-visit-visited-date">-</div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="form-label-modern-v2 mb-0">LATITUDE</div>
                                        <div class="fw-medium text-dark fs-6 text-end" id="view-first-visit-latitude">-
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="form-label-modern-v2 mb-0">LONGITUDE</div>
                                        <div class="fw-medium text-dark fs-6 text-end" id="view-first-visit-longitude">-
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="form-label-modern-v2 mb-0">LOCATION MISMATCH</div>
                                        <div class="fw-medium text-dark fs-6 text-end"
                                            id="view-first-visit-location-mismatch">-</div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-0">
                                        <div class="form-label-modern-v2 mb-0">VISITED STATUS</div>
                                        <div class="fw-medium text-dark fs-6 text-end"
                                            id="view-first-visit-visited-status">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Second Visits -->
                        <div class="card-modern-v2 mb-4">
                            <div class="card-modern-v2-header d-flex justify-content-between align-items-center cursor-pointer collapsed"
                                data-bs-toggle="collapse" href="#collapseSecondVisits" role="button"
                                aria-expanded="false" aria-controls="collapseSecondVisits">
                                <div class="d-flex align-items-center">
                                    <div class="section-icon-box" style="background-color: #f3e8ff; color: #9333ea;">
                                        <i class="bi bi-people-fill"></i>
                                    </div>
                                    <h6 class="section-title-modern">Second Visits</h6>
                                </div>
                                <i class="bi bi-chevron-down text-muted"></i>
                            </div>
                            <div class="collapse" id="collapseSecondVisits">
                                <div class="card-modern-v2-body border-top border-gray-100">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="form-label-modern-v2 mb-0">ID</div>
                                        <div class="fw-medium text-dark fs-6 text-end" id="view-second-visit-id">-</div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="form-label-modern-v2 mb-0">LOCATION</div>
                                        <div class="fw-medium text-dark fs-6 text-end" id="view-second-visit-location">-
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="form-label-modern-v2 mb-0">VISITED DATE</div>
                                        <div class="fw-medium text-dark fs-6 text-end"
                                            id="view-second-visit-visited-date">-</div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="form-label-modern-v2 mb-0">APPROVAL STATUS</div>
                                        <div class="fw-medium text-dark fs-6 text-end"
                                            id="view-second-visit-approval-status">-</div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <div class="form-label-modern-v2 mb-0">APPROVE AMOUNT</div>
                                        <div class="fw-medium text-dark fs-6 text-end"
                                            id="view-second-visit-approve-amount">-</div>
                                    </div>
                                    <div class="d-flex justify-content-between align-items-center mb-0">
                                        <div class="form-label-modern-v2 mb-0">STOCK VALUE</div>
                                        <div class="fw-medium text-dark fs-6 text-end"
                                            id="view-second-visit-stock-value">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Agreement Signings -->
                        <div class="card-modern-v2 mb-4">
                            <div class="card-modern-v2-header d-flex justify-content-between align-items-center cursor-pointer collapsed"
                                data-bs-toggle="collapse" href="#collapseAgreementSignings" role="button"
                                aria-expanded="false" aria-controls="collapseAgreementSignings">
                                <div class="d-flex align-items-center">
                                    <div class="section-icon-box" style="background-color: #dbeafe; color: #2563eb;">
                                        <i class="bi bi-pen-fill"></i>
                                    </div>
                                    <h6 class="section-title-modern">Agreement Signings</h6>
                                </div>
                                <i class="bi bi-chevron-down text-muted"></i>
                            </div>
                            <div class="collapse" id="collapseAgreementSignings">
                                <div class="card-modern-v2-body border-top border-gray-100">
                                    <div class="mb-3">
                                        <div class="form-label-modern-v2 mb-1">ID</div>
                                        <div class="fw-medium text-dark fs-6" id="view-agreement-id">-</div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-label-modern-v2 mb-1">SIGNING DATE</div>
                                        <div class="fw-medium text-dark fs-6" id="view-agreement-signing-date">-</div>
                                    </div>
                                    <div class="mb-3">
                                        <div class="form-label-modern-v2 mb-1">LOCATION</div>
                                        <div class="fw-medium text-dark fs-6" id="view-agreement-location">-</div>
                                    </div>
                                    <div class="mb-0">
                                        <div class="form-label-modern-v2 mb-1">COMMENT</div>
                                        <div class="fw-medium text-dark fs-6" id="view-agreement-comment">-</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Comments -->
                        <div class="card-modern-v2 mb-4">
                            <div class="card-modern-v2-header d-flex justify-content-between align-items-center cursor-pointer"
                                data-bs-toggle="collapse" href="#collapseComments" role="button" aria-expanded="true"
                                aria-controls="collapseComments">
                                <div class="d-flex align-items-center">
                                    <div class="section-icon-box" style="background-color: #f1f5f9; color: #475569;">
                                        <i class="bi bi-chat-left-text-fill"></i>
                                    </div>
                                    <h6 class="section-title-modern">Comments</h6>
                                </div>
                                <i class="bi bi-chevron-down text-muted"></i>
                            </div>
                            <div class="collapse show" id="collapseComments">
                                <div class="card-modern-v2-body border-top border-gray-100 p-0">
                                    <div id="view-comments-container" class="p-3 d-none">
                                        <!-- Injected via js -->
                                    </div>
                                    <div id="view-comments-empty" class="text-muted small text-center p-4">No comments
                                        recorded.</div>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="modal-footer">
                <div class="d-flex w-100 justify-content-between align-items-center">
                    <div class="d-flex align-items-center gap-2 opacity-50">
                        <i class="bi bi-lightning-charge-fill text-primary"></i>
                        <span class="fw-bolder fs-6 text-primary" style="font-size: 0.75rem;">2026 © Asipiya Soft
                            Solutions</span>
                    </div>
                    <div class="d-flex gap-3 align-items-center">
                        <button type="button" class="btn btn-modern-light fw-medium"
                            data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>


@include('pages.leads.edit_lead_modal')
@include('pages.leads.partials.occupation_detail_modal')