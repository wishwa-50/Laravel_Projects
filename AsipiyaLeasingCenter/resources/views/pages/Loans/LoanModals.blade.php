<!-- Loan Comment Modal -->
<div class="modal fade" id="loanCommentModal" tabindex="-1" aria-labelledby="loanCommentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-warning text-dark border-0 py-3">
                <h5 class="modal-title fw-bold" id="loanCommentModalLabel">
                    <i class="ri-chat-3-line me-2"></i> Loan Comments - <span id="comment_loan_no_display" class="text-dark"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <!-- Comment Form -->
                <form id="loanCommentForm" class="mb-4" action="{{ route('loan-comments.store') }}" method="POST" data-no-confirm="true">
                    @csrf
                    <input type="hidden" name="loan_id" id="comment_loan_id">
                    <div class="mb-3">
                        <label for="commentDescription" class="form-label fw-bold small text-muted text-uppercase">Add New Comment</label>
                        <textarea class="form-control rounded-3" name="description" id="commentDescription" rows="3" placeholder="Enter your comment here..." required></textarea>
                    </div>
                    <div class="text-end">
                        <button type="submit" class="btn btn-warning fw-bold px-4 rounded-pill shadow-sm" id="btnAddComment">
                            <i class="ri-add-line me-1"></i> Add Comment
                        </button>
                    </div>
                </form>

                <hr class="my-4 opacity-50">

                <!-- Comments List -->
                <div class="comments-list-container">
                    <h6 class="fw-bold mb-3 text-secondary uppercase ls-wider" style="font-size: 0.75rem;">Recent Comments History</h6>
                    <div id="commentsList" class="custom-scrollbar pr-2" style="max-height: 350px; overflow-y: auto;">
                        <div class="text-center py-5 text-muted">
                            <i class="ri-loader-4-line ri-spin fs-1 mb-2"></i>
                            <p class="mb-0">Loading comments...</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light py-3">
                <button type="button" class="btn btn-light border rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Close Panel</button>
            </div>
        </div>
    </div>
</div>

<!-- Loan Charge Modal -->
<div class="modal fade" id="loanChargeModal" tabindex="-1" aria-labelledby="loanChargeModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-danger text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="loanChargeModalLabel">
                    <i class="ri-money-dollar-circle-line me-2"></i> Add Additional Charge - <span id="charge_loan_no_display" class="text-white"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="loanChargeForm" action="{{ route('loan-charges.store') }}" method="POST">
                @csrf
                <input type="hidden" name="customer_loan_id" id="charge_loan_id">
                <div class="modal-body p-4 bg-white">
                    <div class="alert alert-info border-0 rounded-4 p-3 mb-4">
                        <div class="d-flex align-items-center">
                            <i class="ri-information-line fs-3 me-3"></i>
                            <div class="small">Configure additional charges that will be applied to this loan according to the selected deduction method.</div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-caps">Charge Description</label>
                        <select class="form-select select2-modal" name="description" required id="chargeDesc">
                            <option value="">Select Category...</option>
                            @if(isset($disbursementCharges))
                            @foreach($disbursementCharges as $charge)
                            <option value="{{ $charge->account_name }}">{{ $charge->account_name }} ({{ $charge->code }})</option>
                            @endforeach
                            @endif
                        </select>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-6">
                            <label class="form-label-caps" id="chargeValLabel">Amount (LKR)</label>
                            <input type="number" step="0.01" class="form-control rounded-3" name="amount" placeholder="0.00" required id="chargeVal">
                        </div>
                        <div class="col-6">
                            <label class="form-label-caps">Value Type</label>
                            <select class="form-select rounded-3" name="value_type" id="chargeType">
                                <option value="fixed" selected>Fixed</option>
                                <option value="percentage">Percentage (%)</option>
                            </select>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label-caps">Deduction Method</label>
                        <select class="form-select rounded-3" name="deducton_type" required>
                            <option value="on_loan_disbursement" selected>Deduct from Disbursement</option>
                            <option value="as_first_installment">As 1st Installment</option>
                            <option value="on_every_installment">On Every Installment</option>
                            <option value="on_every_day">On Every Day</option>
                            <option value="additionaly_added">Additionally Added (Increase Balance)</option>
                        </select>
                        <small class="text-muted mt-1 d-block" style="font-size: 0.7rem;">Choose how this charge affects the loan schedule.</small>
                    </div>

                    <div class="mb-0">
                        <label class="form-label-caps">Charge Date</label>
                        <input type="datetime-local" class="form-control rounded-3" name="date_time" value="{{ date('Y-m-d\TH:i') }}" required>
                    </div>
                </div>
                <div class="modal-footer border-top-0 bg-light py-3">
                    <button type="button" class="btn btn-light border rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger fw-bold px-4 rounded-pill shadow-sm" id="btnSubmitCharge">
                        <i class="ri-check-line me-1"></i> Add Charge
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Loan Approval Progress Modal -->
<div class="modal fade" id="loanApprovalModal" tabindex="-1" aria-labelledby="loanApprovalModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header bg-primary text-white border-0 py-3">
                <h5 class="modal-title fw-bold" id="loanApprovalModalLabel">
                    <i class="bi bi-check2-all me-2"></i> Loan Approval Process - <span id="approval_loan_no_display" class="text-white"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div class="table-responsive">
                    <table class="table modern-table" id="modal_approval_table">
                        <thead>
                            <tr>
                                <th>Level</th>
                                <th>Designation</th>
                                <th>Process</th>
                                <th>Comment</th>
                                <th>Status/Action</th>
                                <th>Verified By</th>
                                <th>Checklist</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold">Level 1</td>
                                <td>Operations Manager</td>
                                <td>Initial Credit Review</td>
                                <td>
                                    <div class="d-flex align-items-center gap-2 bg-light p-2 rounded" style="font-size: 0.75rem;">
                                        <i class="bi bi-clock-history text-warning"></i>
                                        <span class="fw-semibold">Pending Final Approval</span>
                                    </div>
                                </td>
                                <td>
                                    <button class="btn btn-primary btn-sm px-3 rounded-2 fw-bold" style="font-size: 0.7rem;">Approve Level 1</button>
                                </td>
                                <td class="text-muted">-</td>
                                <td>
                                    <button class="btn btn-outline-primary btn-sm rounded-2 fw-bold" style="font-size: 0.65rem;">
                                        Checklist (0/3) <i class="bi bi-box-arrow-up-right ms-1"></i>
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer border-top-0 bg-light py-3">
                <button type="button" class="btn btn-light border rounded-pill px-4 fw-medium" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>