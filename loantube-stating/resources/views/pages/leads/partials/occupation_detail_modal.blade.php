<!-- Occupation Detail Modal -->
<div class="modal fade" id="occupationDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content shadow-lg border-0 rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="occupationDetailTitle">Occupation Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body pt-3">
                <div class="d-flex align-items-center mb-4 p-3 bg-light rounded-3 border border-light-subtle">
                    <div class="me-3 bg-white p-2 rounded-circle shadow-sm">
                        <i class="bi bi-briefcase text-primary fs-3"></i>
                    </div>
                    <div>
                        <h6 class="mb-0 fw-bold text-dark" id="det-type">N/A</h6>
                        <small class="text-muted" id="det-designation">N/A</small>
                    </div>
                    <div class="ms-auto text-end">
                        <div class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3"
                            id="det-income">LKR 0.00</div>
                    </div>
                </div>

                <div class="row g-3">
                    <div class="col-6">
                        <label class="form-label-modern-v2 mb-1">BR Number</label>
                        <div class="fw-semibold text-dark small" id="det-br-no">-</div>
                    </div>
                    <div class="col-6">
                        <label class="form-label-modern-v2 mb-1">Contact No</label>
                        <div class="fw-semibold text-dark small" id="det-contact-no">-</div>
                    </div>
                    <div class="col-12 border-top pt-2">
                        <label class="form-label-modern-v2 mb-1">Business Address</label>
                        <div class="fw-semibold text-dark small" id="det-address">-</div>
                    </div>
                    <div class="col-6 border-top pt-2">
                        <label class="form-label-modern-v2 mb-1">Started Year</label>
                        <div class="fw-semibold text-dark small" id="det-started-year">-</div>
                    </div>
                    <div class="col-6 border-top pt-2">
                        <label class="form-label-modern-v2 mb-1">Bank Account</label>
                        <div class="fw-semibold text-dark small" id="det-bank-account">-</div>
                    </div>
                    <div class="col-12 border-top pt-2">
                        <label class="form-label-modern-v2 mb-1">Duration</label>
                        <div class="d-flex align-items-center gap-2">
                            <span class="badge bg-light text-muted border py-1 px-2" id="det-from">-</span>
                            <i class="bi bi-arrow-right opacity-50"></i>
                            <span class="badge bg-light text-muted border py-1 px-2" id="det-to">-</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>