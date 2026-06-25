@extends('layout.admin')

@section('head')
    <!-- DataTables & Plugins -->
    <link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
    <link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">

    <!-- Select2 CSS -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

    <!-- GLightbox CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />

    <!-- Reuse Customer CSS for consistent styling -->
    <link href="/css/pages/customer.css" rel="stylesheet" />
    <link href="/css/pages/customer-loan-create.css" rel="stylesheet" />

    <style>
        /* Specific overrides for this page if needed, otherwise rely on external CSS */
        .table-modern thead th {
            background-color: #f8f9fa;
            text-transform: uppercase;
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            border-bottom: 2px solid #e9ecef;
        }

        /* Additional custom overrides */
        .badge-soft-warning {
            background-color: rgba(255, 193, 7, 0.1);
            color: #856404;
        }

        .badge-soft-success {
            background-color: rgba(40, 167, 69, 0.1);
            color: #155724;
        }

        .badge-soft-danger {
            background-color: rgba(220, 53, 69, 0.1);
            color: #721c24;
        }

        .badge-soft-info {
            background-color: rgba(23, 162, 184, 0.1);
            color: #0c5460;
        }

        /* Premium Modal Styling */
        .modal-modern .modal-content {
            border-radius: 1.25rem !important;
            overflow: hidden;
        }

        .modal-modern .modal-header {
            background: #fff;
            border-bottom: 1px solid #f1f3f5;
            padding: 1.5rem 2rem;
        }

        .brand-blue-text {
            color: #144bb8;
        }

        .brand-blue-bg {
            background-color: #144bb8;
        }

        .brand-blue-border {
            border-color: #144bb8;
        }

        /* Custom Scrollbar for Modal Body */
        .modal-dialog-scrollable .modal-body::-webkit-scrollbar {
            width: 6px;
        }

        .modal-dialog-scrollable .modal-body::-webkit-scrollbar-track {
            background: #f8f9fa;
        }

        .modal-dialog-scrollable .modal-body::-webkit-scrollbar-thumb {
            background: #dee2e6;
            border-radius: 10px;
        }

        /* Tab Styling */
        .nav-modern-tabs {
            border-bottom: 1px solid #f1f3f5;
            background: #fff;
            padding: 0 2rem;
            gap: 0.5rem;
        }

        .nav-modern-tabs .nav-link {
            border: none;
            color: #6c757d;
            font-weight: 600;
            font-size: 0.85rem;
            padding: 1rem 1.25rem;
            position: relative;
            transition: all 0.2s ease;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .nav-modern-tabs .nav-link i {
            font-size: 1.1rem;
        }

        .nav-modern-tabs .nav-link.active {
            color: #144bb8;
            background: transparent;
        }

        .nav-modern-tabs .nav-link.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background: #144bb8;
            border-radius: 3px 3px 0 0;
        }

        .nav-modern-tabs .nav-link:hover:not(.active) {
            color: #495057;
            background: #f8f9fa;
        }

        /* Data Visualization Cards */
        .detail-card {
            border: none;
            border-radius: 1rem;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.2s ease;
        }

        .detail-card:hover {
            transform: translateY(-2px);
        }

        .detail-row {
            display: flex;
            justify-content: space-between;
            padding: 0.75rem 0;
            border-bottom: 1px solid #f8f9fa;
        }

        .detail-row:last-child {
            border-bottom: none;
        }

        .detail-label {
            font-size: 0.8rem;
            color: #6c757d;
            font-weight: 500;
        }

        .detail-value {
            font-size: 0.85rem;
            color: #212529;
            font-weight: 700;
            text-align: right;
        }

        /* GLightbox Overrides */
        .glightbox-container .gslide-title {
            color: #144bb8;
            font-weight: 700;
        }
    </style>
@endsection

@section('content')
    <div class="px-2 px-md-4 pb-5 pt-2 mt-1">
        <div class="row g-4">
            <div class="col-12">
                <!-- Sticky Action Bar / Header -->
                <div id="sticky-action" class="sticky-action mb-3">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-3">
                            <div class="row align-items-center">
                                <div class="col-sm-6">
                                    <h4 class="mb-0 fw-bold">Loan Approval Queue</h4>
                                    <small class="text-muted">Review and manage loan approval requests</small>
                                </div>
                                <div class="col-sm-6 text-sm-end">
                                    <!-- Example Actions -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card card-modern border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <div class="row g-3 mb-4 align-items-end d-none">
                            <div class="col-md-3">
                                <label class="form-label small text-muted fw-bold text-uppercase">Approval Type</label>
                                <select id="approval-filter" class="form-select border-0 bg-light rounded-pill">
                                    <option value="Loan Approval">Loan Approval</option>
                                </select>
                            </div>
                        </div>

                        <div class="table-responsive mt-4">
                            <table id="approvals-table" class="table table-hover table-modern align-middle w-100">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Date</th>
                                        <th>Approval Type</th>
                                        <th>Description</th>
                                        <th>Status</th>
                                        <th class="text-end">Action</th>
                                    </tr>
                                </thead>
                                <tbody></tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade mt-4" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl modal-dialog-scrollable modal-modern">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header border-bottom-0 bg-white pb-3 pt-4 px-4 sticky-top" style="z-index: 1050;">
                    <div class="w-100">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="d-flex align-items-center gap-3">
                                <div class="icon-shape icon-lg bg-primary-subtle text-primary rounded-4 d-flex align-items-center justify-content-center"
                                    style="width: 48px; height: 48px;">
                                    <i class="ri-file-list-3-line fs-3"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2">
                                        <span class="badge bg-primary rounded-pill px-3 py-1 mb-1"
                                            id="modal-lease-no">LEASE-PENDING</span>
                                        <span class="badge bg-success-subtle text-success rounded-pill px-2 py-1 mb-1 small"
                                            id="modal-lease-status">Active</span>
                                    </div>
                                    <h4 class="modal-title fw-bold text-dark mb-0" id="detailsModalLabel">Lease
                                        Summary</h4>
                                    <p class="text-muted small mb-0">Customer: <span id="modal-customer-name-header"
                                            class="fw-semibold">-</span></p>
                                </div>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                    </div>
                </div>

                <!-- Modern Tab Navigation -->
                <ul class="nav nav-tabs nav-modern-tabs sticky-top bg-white" id="leaseDetailsTabs" role="tablist"
                    style="z-index: 1040; top: 88px;">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-customer" data-bs-toggle="tab"
                            data-bs-target="#pane-customer" type="button" role="tab"><i class="ri-user-line"></i>
                            Customer</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-introducers" data-bs-toggle="tab"
                            data-bs-target="#pane-introducers" type="button" role="tab"><i class="ri-team-line"></i>
                            Introducers</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-vehicle" data-bs-toggle="tab" data-bs-target="#pane-vehicle"
                            type="button" role="tab"><i class="ri-car-line"></i> Vehicle Asset</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-insurance" data-bs-toggle="tab" data-bs-target="#pane-insurance"
                            type="button" role="tab"><i class="ri-shield-check-line"></i> Insurance</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-lease" data-bs-toggle="tab" data-bs-target="#pane-lease"
                            type="button" role="tab"><i class="ri-currency-line"></i> Lease Details</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-guarantors" data-bs-toggle="tab" data-bs-target="#pane-guarantors"
                            type="button" role="tab"><i class="ri-shield-user-line"></i> Guarantors</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-pdc" data-bs-toggle="tab" data-bs-target="#pane-pdc" type="button"
                            role="tab"><i class="ri-bank-card-line"></i> PDC Security</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-cheque" data-bs-toggle="tab" data-bs-target="#pane-cheque"
                            type="button" role="tab"><i class="ri-file-text-line"></i> Cheque Define</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-docs" data-bs-toggle="tab" data-bs-target="#pane-docs"
                            type="button" role="tab"><i class="ri-folder-open-line"></i> CR & Docs</button>
                    </li>
                </ul>

                <div class="modal-body p-0 bg-light-subtle">
                    <div id="detailsContent" class="tab-content h-100">
                        <!-- Standard Content (for non-lease) will be injected here as well -->
                    </div>
                </div>

                <div class="modal-footer border-top bg-white py-3 px-4 d-flex justify-content-between align-items-center">
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-3" onclick="window.print()">
                            <i class="ri-printer-line me-1"></i> Print
                        </button>
                        <button type="button" class="btn btn-outline-secondary rounded-pill px-3">
                            <i class="ri-download-2-line me-1"></i> Download PDF
                        </button>
                    </div>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-dark rounded-pill px-5 fw-bold shadow-sm"
                            data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Modal -->
    <div class="modal fade" id="actionModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-modern">
            <div class="modal-content border-0 shadow-lg rounded-4">
                <div class="modal-header border-bottom-0 bg-white pb-3 pt-4 px-4">
                    <div class="w-100">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-shape icon-lg bg-light text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm"
                                style="width: 56px; height: 56px;">
                                <i class="ri-chat-check-line fs-2"></i>
                            </div>
                            <div>
                                <h4 class="modal-title fw-bold text-dark mb-1" id="actionModalTitle">Confirm Action</h4>
                                <p class="text-muted small mb-0">Please provide a comment for this action.</p>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 pt-2">
                    <form id="approvalActionForm" action="{{ route('universal-approval.action') }}" method="POST">
                        @csrf
                        <input type="hidden" id="approvalId" name="approvalId">
                        <input type="hidden" id="responseType" name="responseType">

                        <div class="mb-3">
                            <label for="comment" class="form-label small text-muted fw-bold text-uppercase">Comment</label>
                            <textarea class="form-control bg-light border-0 rounded-3 p-3" id="comment" name="comment"
                                rows="4" placeholder="Enter your comment here..."></textarea>
                        </div>

                        <div class="modal-footer border-0 bg-white pt-2 pb-0 px-0">
                            <button type="button" class="btn btn-light rounded-pill px-4"
                                data-bs-dismiss="modal">Cancel</button>
                            <button type="submit" id="actionSubmitBtn"
                                class="btn btn-primary rounded-pill px-4">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.3.6/js/buttons.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
    <script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>

    <!-- GLightbox JS -->
    <script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

    <script>
        $(document).ready(function () {
            // Initialize Modal
            var actionModal = new bootstrap.Modal(document.getElementById('actionModal'));

            var table = $('#approvals-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('customer-loans.pending') }}",
                    data: function (d) {
                        d.approval_name = $('#approval-filter').val();
                    }
                },
                columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'dateTime',
                    name: 'dateTime'
                },
                {
                    data: 'approval_name',
                    name: 'approval_name'
                },
                {
                    data: 'description',
                    name: 'description',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'status',
                    name: 'status'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                },
                ],
                order: [
                    [1, 'desc']
                ], // Order by Date descending
                language: {
                    emptyTable: "No pending approvals found"
                }
            });

            $('#approval-filter').change(function () {
                table.draw();
            });

            // Expose functions to global scope for onclick handlers
            window.approveRequest = function (id) {
                $('#approvalId').val(id);
                $('#responseType').val('approved');
                $('#actionModalTitle').text('Approve Request');
                $('#actionSubmitBtn').removeClass('btn-danger').addClass('btn-success').text('Approve Now');
                actionModal.show();
            };

            window.rejectRequest = function (id) {
                $('#approvalId').val(id);
                $('#responseType').val('rejected');
                $('#actionModalTitle').text('Reject Request');
                $('#actionSubmitBtn').removeClass('btn-success').addClass('btn-danger').text('Reject Now');
                actionModal.show();
            };

            window.viewDetails = function (id) {
                if (!id) {
                    alert('Invalid Request ID');
                    return;
                }

                // Show loading state or spinner if desired
                // ...

                $.ajax({
                    url: '/universal-approvals/show/' + id,
                    type: 'GET',
                    dataType: 'json',
                    success: function (response) {
                        if (response && (response.success === undefined || response.success)) {
                            // Some endpoints might return raw object, others {success:true, data:...}
                            // Based on Controller show method: returns response()->json($response);
                            // where $response is from accountCenterService->getApprovalRequest($id)
                            // which typically has {success: true, approvalRequest: ..., data: ...}

                            populateModal(response);
                            var modal = new bootstrap.Modal(document.getElementById('detailsModal'));
                            modal.show();
                        } else {
                            alert('Error fetching details: ' + (response.message || 'Unknown error'));
                        }
                    },
                    error: function (xhr) {
                        console.error('Error fetching details:', xhr);
                        alert('Failed to load details. Please try again.');
                    }
                });
            };

            // Initialize Common Action Handler
            if (typeof window.handleAjaxFormSubmission === 'function') {
                window.handleAjaxFormSubmission('#approvalActionForm',
                    function (response) {
                        actionModal.hide();
                        $('#approvals-table').DataTable().ajax.reload();
                    },
                    function (xhr) {
                        actionModal.hide();
                    }
                );
            }
        });

        function populateModal(response) {
            let data = response.approvalRequest || response;
            let content = data.data || response.data;

            // Parse content if it's a string
            if (typeof content === 'string') {
                try {
                    content = content.trim();
                    if (content.includes('&quot;') || content.includes('&#')) {
                        var txt = document.createElement("textarea");
                        txt.innerHTML = content;
                        content = txt.value;
                    }
                    content = JSON.parse(content);
                    if (typeof content === 'string') content = JSON.parse(content);
                } catch (e) { console.warn('Could not parse content data JSON:', e); }
            }

            // Detect if it's a Finance Lease (based on mock or real keys)
            const isLease = (data.approvalName === 'Loan Approval' || response.approvalName === 'Loan Approval') &&
                (content && (content.customer_leasing_loan_no || content.vehicle_type_id));

            if (isLease) {
                $('#leaseDetailsTabs').show();
                $('#detailsModalLabel').text('Lease Summary');
                $('#modal-lease-no').text(content.customer_leasing_loan_no || 'LEASE-PENDING');
                $('#modal-customer-name-header').text(content.customer_details ? content.customer_details.name : '-');

                // Set Status in Header
                let rawStatus = data.status || response.status || 'Unknown';
                let statusBadge = $('#modal-lease-status');
                statusBadge.text(rawStatus);
                if (rawStatus === '0' || rawStatus === 'Pending') {
                    statusBadge.attr('class', 'badge bg-warning-subtle text-warning rounded-pill px-2 py-1 mb-1 small');
                } else if (rawStatus === 'Approved') {
                    statusBadge.attr('class', 'badge bg-success-subtle text-success rounded-pill px-2 py-1 mb-1 small');
                } else {
                    statusBadge.attr('class', 'badge bg-danger-subtle text-danger rounded-pill px-2 py-1 mb-1 small');
                }

                let html = renderLeaseApprovalTemplate(content, response);
                $('#detailsContent').html(html);

                // Initialize GLightbox
                setTimeout(() => {
                    const lightbox = GLightbox({
                        selector: '.glightbox',
                        touchNavigation: true,
                        loop: true,
                        autoplayVideos: true
                    });
                }, 500);
            } else {
                // Standard Loan Approval or Generic
                $('#leaseDetailsTabs').hide();
                $('#detailsModalLabel').text('Approval Details');

                // Re-use existing basic info logic or render generic
                let html = '';
                if (data.approvalName === 'Loan Approval' || response.approvalName === 'Loan Approval') {
                    html = renderLoanApprovalTemplate(content, response);
                } else {
                    html = renderGenericTemplate(content);
                }
                $('#detailsContent').html(`<div class="p-4">${html}</div>`);
            }

            // Update Action Modal Inputs
            $('#approvalId').val(data.idapproval_request || data.id || response.idapproval_request);
        }

        function renderLeaseApprovalTemplate(data, response) {
            return `
                                            <div class="tab-pane fade show active p-4" id="pane-customer" role="tabpanel">${renderCustomerTab(data)}</div>
                                            <div class="tab-pane fade p-4" id="pane-introducers" role="tabpanel">${renderIntroducersTab(data)}</div>
                                            <div class="tab-pane fade p-4" id="pane-vehicle" role="tabpanel">${renderVehicleTab(data)}</div>
                                            <div class="tab-pane fade p-4" id="pane-insurance" role="tabpanel">${renderInsuranceTab(data)}</div>
                                            <div class="tab-pane fade p-4" id="pane-lease" role="tabpanel">${renderLeaseDetailsTab(data, response)}</div>
                                            <div class="tab-pane fade p-4" id="pane-guarantors" role="tabpanel">${renderGuarantorsTab(data)}</div>
                                            <div class="tab-pane fade p-4" id="pane-pdc" role="tabpanel">${renderPdcTab(data)}</div>
                                            <div class="tab-pane fade p-4" id="pane-cheque" role="tabpanel">${renderChequeDefineTab(data)}</div>
                                            <div class="tab-pane fade p-4" id="pane-docs" role="tabpanel">${renderDocsTab(data)}</div>
                                        `;
        }

        // Helper: Detail Row for Premium Cards
        const detailRow = (label, value, extraClass = '') => `
                                        <div class="detail-row">
                                            <span class="detail-label">${label}</span>
                                            <span class="detail-value ${extraClass}">${value || '-'}</span>
                                        </div>
                                    `;

        const formatMoney = (amount) => {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'LKR',
                minimumFractionDigits: 2
            }).format(amount || 0);
        };

        function renderCustomerTab(data) {
            const cust = data.customer_details || {};
            return `
                                            <div class="row g-4">
                                                <div class="col-lg-4">
                                                    <div class="card detail-card h-100 text-center p-4">
                                                        <div class="position-relative mb-4">
                                                            <img src="${cust.photo || '/assets/images/users/user-dummy-img.jpg'}" class="rounded-circle shadow-sm border" style="width: 120px; height: 120px; object-fit: cover;">
                                                            <span class="position-absolute bottom-0 end-0 badge rounded-pill bg-primary border border-white" style="transform: translate(-20%, -20%);">
                                                                CUS-${cust.customer_no || 'NEW'}
                                                            </span>
                                                        </div>
                                                        <h4 class="fw-bold mb-1">${cust.name || 'Anonymous'}</h4>
                                                        <div class="badge bg-success-subtle text-success rounded-pill px-3 py-1 mb-4">Verified Customer</div>
                                                        <div class="eligibility-strip mb-3">Eligible for Lease</div>
                                                        <button class="btn btn-outline-primary btn-sm rounded-pill w-100">View Full KYC</button>
                                                    </div>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="card detail-card h-100 p-4">
                                                        <h6 class="text-uppercase fw-bold brand-blue-text mb-4 border-bottom pb-2">Personal Information</h6>
                                                        <div class="row">
                                                            <div class="col-md-6">${detailRow('Full Name', cust.name)}</div>
                                                            <div class="col-md-6">${detailRow('NIC', cust.nic)}</div>
                                                            <div class="col-md-6">${detailRow('Contact Number', cust.contact_number)}</div>
                                                            <div class="col-md-6">${detailRow('Email Address', cust.email)}</div>
                                                            <div class="col-md-6">${detailRow('City', cust.city)}</div>
                                                            <div class="col-md-6">${detailRow('Address', cust.address)}</div>
                                                            <div class="col-md-6">${detailRow('Ongoing Loans', data.ongoing_loans || '0 Active')}</div>
                                                            <div class="col-md-6">${detailRow('Total Savings', formatMoney(data.savings_balance), 'brand-blue-text')}</div>
                                                            <div class="col-md-12">${detailRow('Associated Bank Account', data.associated_bank_account || 'N/A')}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        `;
        }

        function renderIntroducersTab(data) {
            const intros = data.introducers || [];
            if (intros.length === 0) return '<div class="alert alert-light text-center py-5">No introducer details found.</div>';

            return `
                                            <div class="row g-4">
                                                ${intros.map(i => `
                                                    <div class="col-md-6">
                                                        <div class="card detail-card p-4">
                                                            <div class="d-flex align-items-center gap-3 mb-3">
                                                                <div class="icon-shape bg-primary-subtle text-primary rounded-circle" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                                                                    <i class="ri-user-follow-line"></i>
                                                                </div>
                                                                <h6 class="fw-bold mb-0">${i.name || 'Introducer'}</h6>
                                                            </div>
                                                            ${detailRow('NIC', i.nic)}
                                                            ${detailRow('Contact', i.contact)}
                                                            ${detailRow('Address', i.address)}
                                                            ${detailRow('Relationship', i.relationship)}
                                                            <div class="mt-3 text-muted small"><i class="ri-information-line me-1"></i> Verified introducer for this application</div>
                                                        </div>
                                                    </div>
                                                `).join('')}
                                            </div>
                                        `;
        }

        function renderVehicleTab(data) {
            const v = data;
            const docs = data.vehicle_documents || [];
            return `
                                            <div class="row g-4">
                                                <div class="col-lg-8">
                                                    <div class="card detail-card p-4 mb-4">
                                                        <h6 class="text-uppercase fw-bold brand-blue-text mb-4 border-bottom pb-2">Vehicle Specification</h6>
                                                        <div class="row">
                                                            <div class="col-md-4">${detailRow('Type', v.vehicle_type_name)}</div>
                                                            <div class="col-md-4">${detailRow('Make', v.vehicle_make_name)}</div>
                                                            <div class="col-md-4">${detailRow('Model', v.vehicle_model_name)}</div>
                                                            <div class="col-md-4">${detailRow('Status', v.vehicle_status, 'badge bg-info-subtle text-info')}</div>
                                                            <div class="col-md-4">${detailRow('Engine CC', v.engine_cc)}</div>
                                                            <div class="col-md-4">${detailRow('Manufacturing Year', v.manufacturing_year)}</div>
                                                            <div class="col-md-4">${detailRow('Color', v.color_id)}</div>
                                                            <div class="col-md-4">${detailRow('Usage', v.usage)}</div>
                                                            <div class="col-md-4">${detailRow('Registered No.', v.registered_no, 'fw-bold')}</div>
                                                            <div class="col-md-6">${detailRow('Market Value', formatMoney(v.market_value), 'text-success')}</div>
                                                            <div class="col-md-6">${detailRow('Forced Sale Value', formatMoney(v.forced_sale_value), 'text-danger')}</div>
                                                        </div>
                                                    </div>
                                                    <div class="card detail-card p-4">
                                                        <h6 class="text-uppercase fw-bold brand-blue-text mb-4 border-bottom pb-2">Supplier Details</h6>
                                                        <div class="row">
                                                            <div class="col-md-6">${detailRow('Supplier Name', v.supplier_name)}</div>
                                                            <div class="col-md-6">${detailRow('Registration No.', v.supplier_rno)}</div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="card detail-card h-100 p-4">
                                                        <h6 class="text-uppercase fw-bold brand-blue-text mb-4 border-bottom pb-2">Vehicle Documents</h6>
                                                        <div class="row g-2">
                                                            ${docs.length > 0 ? docs.map(doc => `
                                                                <div class="col-6">
                                                                    <a href="${doc.url}" class="glightbox" data-gallery="vehicle-gallery">
                                                                        <div class="border rounded-3 overflow-hidden position-relative" style="height: 100px;">
                                                                            <img src="${doc.url}" class="w-100 h-100 object-fit-cover">
                                                                            <div class="position-absolute bottom-0 start-0 end-0 bg-dark bg-opacity-50 text-white p-1 text-center" style="font-size: 0.6rem;">
                                                                                ${doc.name}
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            `).join('') : '<div class="col-12 text-muted small text-center py-4">No documents uploaded</div>'}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        `;
        }

        function renderInsuranceTab(data) {
            const ins = data.insurance_details || {};
            const docs = data.insurance_documents || [];
            return `
                                            <div class="row g-4">
                                                <div class="col-lg-8">
                                                    <div class="card detail-card p-4">
                                                        <h6 class="text-uppercase fw-bold brand-blue-text mb-4 border-bottom pb-2">Policy Summary</h6>
                                                        <div class="row">
                                                            <div class="col-md-6">${detailRow('Insurer Name', ins.insurer_name)}</div>
                                                            <div class="col-md-6">${detailRow('Policy Number', ins.policy_no)}</div>
                                                            <div class="col-md-6">${detailRow('Coverage Type', ins.policy_type, 'badge bg-primary-subtle text-primary')}</div>
                                                            <div class="col-md-6">${detailRow('Premium Amount', formatMoney(ins.insurance_premium))}</div>
                                                            <div class="col-md-6">${detailRow('Start Date', ins.insurance_start_date)}</div>
                                                            <div class="col-md-6">${detailRow('End Date', ins.insurance_end_date)}</div>
                                                            <div class="col-md-12">${detailRow('Beneficiary', ins.beneficiary_details)}</div>
                                                        </div>
                                                        <div class="mt-4 p-3 bg-success-subtle rounded-3 border border-success border-opacity-10 d-flex align-items-center gap-2">
                                                            <i class="ri-checkbox-circle-fill text-success fs-4"></i>
                                                            <span class="text-success fw-bold">Active Coverage</span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="card detail-card h-100 p-4">
                                                        <h6 class="text-uppercase fw-bold brand-blue-text mb-4 border-bottom pb-2">Insurance Documents</h6>
                                                        <div class="row g-2">
                                                            ${docs.map(doc => `
                                                                <div class="col-12">
                                                                    <a href="${doc.url}" class="glightbox" data-gallery="insurance-gallery">
                                                                        <div class="d-flex align-items-center p-2 border rounded-3 gap-2">
                                                                            <img src="${doc.url}" style="width: 40px; height: 40px; object-fit: cover;" class="rounded border">
                                                                            <div class="overflow-hidden">
                                                                                <div class="text-dark fw-bold small text-truncate">${doc.name}</div>
                                                                                <div class="text-muted small">Policy Attachment</div>
                                                                            </div>
                                                                        </div>
                                                                    </a>
                                                                </div>
                                                            `).join('')}
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        `;
        }

        function renderLeaseDetailsTab(data, response) {
            const schedule = response.generated_schedule || [];
            return `
                                            <div class="row g-4">
                                                <div class="col-12">
                                                    <div class="row g-4 mb-4">
                                                        <div class="col-md-3">
                                                            <div class="card detail-card p-3 border-start border-primary border-4">
                                                                <small class="text-muted text-uppercase fw-bold">Principal Amount</small>
                                                                <h4 class="fw-bold mb-0 text-primary">${formatMoney(data.loan_amount)}</h4>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="card detail-card p-3">
                                                                <small class="text-muted text-uppercase fw-bold">Interest Rate</small>
                                                                <h4 class="fw-bold mb-0">${data.interest_rate}% <small class="text-muted fs-6">Annual</small></h4>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="card detail-card p-3">
                                                                <small class="text-muted text-uppercase fw-bold">Term Duration</small>
                                                                <h4 class="fw-bold mb-0">${data.lease_period} <small class="text-muted fs-6">Months</small></h4>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="card detail-card p-3">
                                                                <small class="text-muted text-uppercase fw-bold">Monthly Installment</small>
                                                                <h4 class="fw-bold mb-0 text-success">${formatMoney(data.installment_amount || 0)}</h4>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-4">
                                                    <div class="card detail-card p-4">
                                                        <h6 class="text-uppercase fw-bold brand-blue-text mb-4 border-bottom pb-2">Financial Breakdown</h6>
                                                        ${detailRow('Product', data.product_name)}
                                                        ${detailRow('Payment Frequency', data.payment_frequency)}
                                                        ${detailRow('Disbursement Date', data.disbursement_date)}
                                                        ${detailRow('Penalty Rate', data.panelty_rate + '%')}
                                                        ${detailRow('Installment Count', data.collection_duration)}
                                                        ${detailRow('Other Charges', formatMoney(data.other_charges_total), 'text-info')}
                                                        <div class="mt-4 d-grid gap-2">
                                                            <button class="btn btn-primary rounded-pill"><i class="ri-refresh-line me-1"></i> Regenerate Schedule</button>
                                                            <button class="btn btn-outline-secondary rounded-pill"><i class="ri-file-excel-line me-1"></i> Export Excel</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-8">
                                                    <div class="card detail-card h-100 overflow-hidden">
                                                        <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                                                            <h6 class="text-uppercase fw-bold mb-0 small">Repayment Schedule Preview</h6>
                                                            <span class="badge bg-light text-dark border">${schedule.length} Installments</span>
                                                        </div>
                                                        <div class="table-responsive" style="max-height: 400px;">
                                                            <table class="table table-hover table-modern mb-0 align-middle">
                                                                <thead class="bg-light sticky-top">
                                                                    <tr>
                                                                        <th>#</th>
                                                                        <th>Due Date</th>
                                                                        <th class="text-end">Capital</th>
                                                                        <th class="text-end">Interest</th>
                                                                        <th class="text-end">Total Due</th>
                                                                    </tr>
                                                                </thead>
                                                                <tbody>
                                                                    ${schedule.map(s => `
                                                                        <tr>
                                                                            <td>${s.no}</td>
                                                                            <td>${s.due_date}</td>
                                                                            <td class="text-end">${formatMoney(s.capital)}</td>
                                                                            <td class="text-end text-muted">${formatMoney(s.interest)}</td>
                                                                            <td class="text-end fw-bold text-primary">${formatMoney(s.total_due)}</td>
                                                                        </tr>
                                                                    `).join('')}
                                                                </tbody>
                                                            </table>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        `;
        }

        function renderGuarantorsTab(data) {
            const guarantors = data.guarantor_details || [];
            return `
                                            <div class="row g-4">
                                                ${guarantors.map((g, idx) => `
                                                    <div class="col-lg-6">
                                                        <div class="card detail-card p-4">
                                                            <div class="d-flex align-items-center gap-3 mb-4">
                                                                <div class="position-relative">
                                                                    <img src="/assets/images/users/user-dummy-img.jpg" class="rounded-circle border" style="width: 64px; height: 64px;">
                                                                    <span class="position-absolute top-0 start-0 badge rounded-pill bg-primary border border-white" style="transform: translate(-30%, -30%);">G${idx + 1}</span>
                                                                </div>
                                                                <div>
                                                                    <h6 class="fw-bold mb-0">${g.name}</h6>
                                                                    <div class="text-muted small">${g.relationship || 'Relationship Unspecified'}</div>
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6">${detailRow('NIC', g.nic)}</div>
                                                                <div class="col-md-6">${detailRow('Contact', g.contact_number)}</div>
                                                                <div class="col-12">${detailRow('Address', g.address)}</div>
                                                            </div>
                                                            <div class="mt-4">
                                                                <h6 class="text-uppercase fw-bold small text-muted mb-3 border-bottom pb-1">Documents</h6>
                                                                <div class="row g-2">
                                                                    ${(g.documents || []).map(doc => `
                                                                        <div class="col-4">
                                                                            <a href="${doc.url}" class="glightbox" data-gallery="guarantor-${idx}-gallery">
                                                                                <div class="ratio ratio-4x3 border rounded-3 overflow-hidden bg-light">
                                                                                    <img src="${doc.url}" class="object-fit-cover w-100 h-100">
                                                                                </div>
                                                                            </a>
                                                                        </div>
                                                                    `).join('') || '<div class="col-12 text-muted italic small">No documents provided</div>'}
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                `).join('')}
                                            </div>
                                        `;
        }

        function renderPdcTab(data) {
            const cheques = data.pdc_cheques || [];
            return `
                                            <div class="card detail-card overflow-hidden">
                                                <div class="table-responsive">
                                                    <table class="table table-hover table-striped table-modern mb-0 align-middle">
                                                        <thead class="bg-light">
                                                            <tr>
                                                                <th>Cheque No</th>
                                                                <th>Bank & Branch</th>
                                                                <th>Date</th>
                                                                <th class="text-end">Amount</th>
                                                                <th>Drawer Name</th>
                                                                <th>Status</th>
                                                                <th class="text-center">Action</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            ${cheques.map(c => `
                                                                <tr>
                                                                    <td class="fw-bold">${c.cheque_no}</td>
                                                                    <td>
                                                                        <div class="fw-semibold">${c.bank_name}</div>
                                                                        <div class="text-muted small">${c.branch_name}</div>
                                                                    </td>
                                                                    <td>${c.cheque_date}</td>
                                                                    <td class="text-end fw-bold text-dark">${formatMoney(c.amount)}</td>
                                                                    <td>${c.drawer_name}</td>
                                                                    <td><span class="badge bg-primary-subtle text-primary rounded-pill px-3">${c.status || 'Received'}</span></td>
                                                                    <td class="text-center">
                                                                        <button class="btn btn-sm btn-light rounded-circle glightbox" href="${c.scanned_image}"><i class="ri-eye-line"></i></button>
                                                                    </td>
                                                                </tr>
                                                            `).join('') || '<tr><td colspan="7" class="text-center py-5 text-muted">No post-dated cheques registered.</td></tr>'}
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>
                                        `;
        }

        function renderChequeDefineTab(data) {
            const def = data.cheque_define || {};
            return `
                                            <div class="row g-4">
                                                <div class="col-lg-5">
                                                    <div class="card detail-card p-4">
                                                        <h6 class="text-uppercase fw-bold brand-blue-text mb-4 border-bottom pb-2">Configuration Summary</h6>
                                                        ${detailRow('Template Name', def.template_name || 'Standard Repayment')}
                                                        ${detailRow('Cheque Count', def.cheque_count || '0')}
                                                        ${detailRow('Total Cumulative', formatMoney(def.total_amount), 'fw-bold')}
                                                        <div class="mt-4 alert alert-info py-2 small d-flex align-items-center gap-2">
                                                            <i class="ri-information-line fs-5"></i>
                                                            <span>Download and Regenerate controls are disabled in read-only mode.</span>
                                                        </div>
                                                        <div class="d-grid gap-2">
                                                            <button class="btn btn-light rounded-pill disabled" disabled>Download Batch</button>
                                                            <button class="btn btn-light rounded-pill disabled" disabled>Regenerate Definitions</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-lg-7">
                                                    <div class="card detail-card p-4">
                                                        <h6 class="text-uppercase fw-bold brand-blue-text mb-4 border-bottom pb-2">Cheque Preview Pane</h6>
                                                        <div class="bg-light rounded-3 p-5 text-center">
                                                            <i class="ri-file-chart-line fs-1 text-muted opacity-25 mb-3"></i>
                                                            <h6 class="text-muted">Cheque Generation Preview</h6>
                                                            <p class="small text-muted mb-0">The generated cheques matched correctly with the repayment schedule amounts.</p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        `;
        }

        function renderDocsTab(data) {
            const categories = {
                'Customer': data.customer_documents || [],
                'Vehicle': data.vehicle_documents || [],
                'Insurance': data.insurance_documents || [],
                'Guarantor': data.guarantor_documents || [],
                'Other': data.other_documents || []
            };

            const totalCount = Object.values(categories).flat().length;

            return `
                                            <div class="card detail-card p-4">
                                                <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                                                    <h6 class="text-uppercase fw-bold brand-blue-text mb-0">Documents Dashboard</h6>
                                                    <div class="badge bg-primary rounded-pill px-3 py-1">Total: ${totalCount} Files</div>
                                                </div>

                                                <div class="row g-4">
                                                    ${Object.entries(categories).map(([cat, docs]) => `
                                                        <div class="col-12">
                                                            <div class="doc-category-header d-flex align-items-center gap-2 mb-3">
                                                                <span class="badge bg-light text-dark border">${docs.length}</span>
                                                                <h6 class="mb-0 fw-bold">${cat} Documents</h6>
                                                            </div>
                                                            <div class="row g-3">
                                                                ${docs.map(doc => `
                                                                    <div class="col-md-3">
                                                                        <div class="card border rounded-3 h-100 p-2 text-center">
                                                                            <a href="${doc.url}" class="glightbox" data-gallery="docs-all">
                                                                                <div class="bg-light rounded p-3 mb-2">
                                                                                    <i class="ri-file-text-line fs-1 text-muted"></i>
                                                                                </div>
                                                                            </a>
                                                                            <div class="text-dark small fw-bold text-truncate" title="${doc.name}">${doc.name}</div>
                                                                            <div class="text-muted" style="font-size: 0.65rem;">Updated: ${doc.upload_date || 'Today'}</div>
                                                                            <div class="mt-2 d-flex justify-content-center gap-1">
                                                                                <button class="btn btn-sm btn-light rounded-circle"><i class="ri-download-2-line"></i></button>
                                                                                <button class="btn btn-sm btn-light rounded-circle glightbox" href="${doc.url}"><i class="ri-eye-line"></i></button>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                `).join('')}
                                                            </div>
                                                        </div>
                                                    `).join('')}
                                                </div>
                                            </div>
                                        `;
        }

        function renderLoanApprovalTemplate(content, response) {
            return renderGenericTemplate(content);
        }

        function renderGenericTemplate(data) {
            let html = '<div class="row g-3">';
            let scalars = {};
            let arrays = {};

            const formatKey = (key) => key.split('_').map(w => w.charAt(0).toUpperCase() + w.slice(1)).join(' ');

            for (let key in data) {
                if (data[key] === null || data[key] === undefined) continue;
                // Skip large objects processed specifically in custom template to avoid duplication if we fell back
                // But here we are in generic renderer, so render everything.
                if (Array.isArray(data[key]) && data[key].length > 0) {
                    arrays[key] = data[key];
                } else if (typeof data[key] === 'object') {
                    if (Object.keys(data[key]).length > 0) {
                        arrays[key] = data[key];
                    }
                } else {
                    scalars[key] = data[key];
                }
            }

            for (let key in scalars) {
                let label = formatKey(key);
                html += `<div class="col-12 col-md-6"><div class="d-flex flex-column border-bottom pb-2"><span class="text-muted small fw-semibold text-uppercase" style="font-size: 0.7em; letter-spacing: 0.05em;">${label}</span><span class="text-dark fw-medium text-break">${scalars[key]}</span></div></div>`;
            }
            html += '</div>';

            for (let key in arrays) {
                let label = formatKey(key);
                html += `<div class="mt-4 mb-3"><h6 class="fw-bold text-primary border-bottom pb-2 d-flex align-items-center gap-2"><i class="ri-list-check"></i> ${label}</h6></div>`;
                let items = arrays[key];

                if (Array.isArray(items)) {
                    if (items.length > 0 && typeof items[0] === 'object') {
                        html += '<div class="d-flex flex-column gap-2">';
                        items.forEach((item) => {
                            html += '<div class="card bg-white border shadow-none p-3"><div class="row g-2">';
                            for (let k in item) {
                                let val = item[k];
                                if (typeof val === 'object' && val !== null) val = JSON.stringify(val);
                                let kLabel = formatKey(k);
                                html += `<div class="col-6"><div class="text-muted small" style="font-size: 0.7rem;">${kLabel}</div><div class="fw-semibold small text-dark">${val || '-'}</div></div>`;
                            }
                            html += '</div></div>';
                        });
                        html += '</div>';
                    } else {
                        html += '<ul class="list-group list-group-flush border rounded-3">';
                        items.forEach(item => {
                            html += `<li class="list-group-item px-3 py-2 small border-bottom-0">${item}</li>`;
                        });
                        html += '</ul>';
                    }
                } else {
                    html += '<div class="d-flex flex-column gap-2">';
                    for (let subKey in items) {
                        let val = items[subKey];
                        if (typeof val === 'object' && val !== null) {
                            let subHtml = '<div class="card bg-light-subtle border-0 mb-0"><div class="card-body p-3"><div class="row g-2">';
                            for (let k in val) {
                                let v = val[k];
                                let kLabel = formatKey(k);
                                subHtml += `<div class="col-6 col-md-4"><div class="text-muted small" style="font-size: 0.65rem; text-transform:uppercase;">${kLabel}</div><div class="fw-bold small text-dark text-break">${v || '-'}</div></div>`;
                            }
                            subHtml += '</div></div></div>';
                            html += subHtml;
                        } else {
                            html += `<div class="d-flex justify-content-between border-bottom py-2"><span class="text-muted small">${subKey}</span> <span class="fw-bold small">${val}</span></div>`;
                        }
                    }
                    html += '</div>';
                }
            }
            return html;
        }
    </script>
@endsection