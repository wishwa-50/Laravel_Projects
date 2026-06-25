<!-- Add Member Modal -->
<div class="modal fade" id="addMemberModal" tabindex="-1" aria-labelledby="addMemberModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 bg-white">
            <div class="modal-header border-bottom-0 bg-white pb-3 pt-4 px-4">
                <div class="w-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h4 class="modal-title fw-bold text-dark mb-1" id="addMemberModalLabel">Add Existing Member</h4>
                            <p class="text-muted small mb-0">Search and assign an existing customer to the group</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
            </div>

            <div class="modal-body p-0 bg-white">
                <form action="{{ route('customers.assign-to-group') }}" method="POST" id="addMemberForm">
                    @csrf
                    <input type="hidden" name="group_id" id="modal-member-group-id">

                    <div class="card border shadow-none rounded-4 mb-4 mx-4 mt-4 bg-white">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase fw-bold mb-4 small border-bottom border-amber border-opacity-25 pb-2 text-muted" style="color: var(--member-primary);">Search Customer</h6>
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label fw-bold small text-muted">Search by Name, NIC, or Code <span class="text-danger">*</span></label>
                                    <select class="form-control select2 shadow-sm" name="customer_id" id="modal-member-search" style="width: 100%;" required
                                        data-ajax-url="{{ route('customers.search') }}"
                                        data-route-id-selector="#select-route"
                                        data-ajax-extra-params='{"isAddingGroupMember": 1}'
                                        data-placeholder="Search by Name, NIC (e.g. 199...), or Code (e.g. C-00...)">
                                        <option value="">Type to search...</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer border-0 p-4 bg-white rounded-bottom-4 justify-content-between">
                        <button type="button" class="btn btn-light rounded-pill px-4 fw-bold text-muted" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn rounded-pill px-5 fw-bold shadow-sm text-white" id="modal-member-submit-btn" style="background: var(--member-primary);">
                            <i class="bi bi-check-lg me-2"></i> Assign Member
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>