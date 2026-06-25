@extends('layout.admin')

@section('head')
<!-- DataTables & Plugins -->
<link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">

<!-- Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />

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
    <div class="modal-dialog modal-fullscreen modal-dialog-scrollable modal-modern">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 bg-white pb-3 pt-4 px-4">
                <div class="w-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div class="d-flex align-items-center gap-3">
                            <div class="icon-shape icon-lg bg-primary-subtle text-primary rounded-4 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                <i class="ri-file-list-3-line fs-3"></i>
                            </div>
                            <div>
                                <h4 class="modal-title fw-bold text-dark mb-1" id="detailsModalLabel">Approval Details</h4>
                                <p class="text-muted small mb-0">Review the details of this request</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
            </div>

            <div class="modal-body p-0 bg-light-subtle">
                <div class="p-4">
                    <!-- Basic Info Card -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4">
                        <div class="card-body p-4">
                            <h6 class="text-uppercase text-muted fw-bold mb-4 small border-bottom pb-2">Request Information</h6>
                            <div class="row g-4">
                                <div class="col-12 col-sm-6">
                                    <label class="small text-muted fw-semibold d-block mb-1">Approval Type</label>
                                    <span id="modal-approval-name" class="text-dark fw-bold fs-5">-</span>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="small text-muted fw-semibold d-block mb-1">Status</label>
                                    <span id="modal-status">-</span>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="small text-muted fw-semibold d-block mb-1">Date Created</label>
                                    <span id="modal-date" class="text-dark fw-medium">-</span>
                                </div>
                                <div class="col-12 col-sm-6">
                                    <label class="small text-muted fw-semibold d-block mb-1">Branch</label>
                                    <span id="modal-branch" class="text-dark fw-medium">-</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- JSON Data / Specific Details Card -->
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-body p-4">
                            <div class="d-flex align-items-center mb-3">
                                <div class="icon-shape bg-info-subtle text-info rounded-circle me-2 p-2"><i class="ri-code-s-slash-line"></i></div>
                                <h6 class="fw-bold text-dark mb-0">Request Data</h6>
                            </div>
                            <!-- Removed max-height constraint for full detail view -->
                            <div class="bg-light p-3 rounded-3 border">
                                <div id="detailsContent" class="small"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-white pt-3 pb-4 px-4 mb-4">
                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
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
                        <div class="icon-shape icon-lg bg-light text-primary rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 56px; height: 56px;">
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
                        <textarea class="form-control bg-light border-0 rounded-3 p-3" id="comment" name="comment" rows="4" placeholder="Enter your comment here..."></textarea>
                    </div>

                    <div class="modal-footer border-0 bg-white pt-2 pb-0 px-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" id="actionSubmitBtn" class="btn btn-primary rounded-pill px-4">Submit</button>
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

<script>
    $(document).ready(function() {
        // Initialize Modal
        var actionModal = new bootstrap.Modal(document.getElementById('actionModal'));

        var table = $('#approvals-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('customer-loans.pending') }}",
                data: function(d) {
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

        $('#approval-filter').change(function() {
            table.draw();
        });

        // Expose functions to global scope for onclick handlers
        window.approveRequest = function(id) {
            $('#approvalId').val(id);
            $('#responseType').val('approved');
            $('#actionModalTitle').text('Approve Request');
            $('#actionSubmitBtn').removeClass('btn-danger').addClass('btn-success').text('Approve Now');
            actionModal.show();
        };

        window.rejectRequest = function(id) {
            $('#approvalId').val(id);
            $('#responseType').val('rejected');
            $('#actionModalTitle').text('Reject Request');
            $('#actionSubmitBtn').removeClass('btn-success').addClass('btn-danger').text('Reject Now');
            actionModal.show();
        };

        window.viewDetails = function(id) {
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
                success: function(response) {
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
                error: function(xhr) {
                    console.error('Error fetching details:', xhr);
                    alert('Failed to load details. Please try again.');
                }
            });
        };

        // Initialize Common Action Handler
        if (typeof window.handleAjaxFormSubmission === 'function') {
            window.handleAjaxFormSubmission('#approvalActionForm',
                function(response) {
                    actionModal.hide();
                    $('#approvals-table').DataTable().ajax.reload();
                },
                function(xhr) {
                    actionModal.hide();
                }
            );
        }
    });

    function populateModal(response) {
        // Handle if response is the raw request object or the full response wrapper
        // The controller returns: { success: true, approvalRequest: {...}, data: {...}, generated_schedule: [...], ... }
        // or just the object if something else called it.
        // Let's assume 'response' is the FULL JSON response from show().

        let data = response.approvalRequest || response;
        // If 'approvalRequest' exists, use it for metadata. If not, maybe response IS the object (legacy)

        console.log(data);
        $('#modal-approval-name').text(data.approvalName || response.approvalName || 'N/A');

        let statusColor = 'bg-secondary';
        let rawStatus = data.status || response.status || 'Unknown';
        let statusText = rawStatus;

        // Handle variations (0 usually means pending in some contexts, or 'Pending' string)
        if (rawStatus === 0 || rawStatus === '0' || rawStatus === 'Pending') {
            statusText = 'Pending Approval';
            statusColor = 'bg-warning';
        } else if (rawStatus === 'Approved' || rawStatus === 'passed') {
            statusText = 'Approved';
            statusColor = 'bg-success';
        } else if (rawStatus === 'Rejected' || rawStatus === 'failed') {
            statusText = 'Rejected';
            statusColor = 'bg-danger';
        }

        $('#modal-status').html(`<span class="badge ${statusColor}">${statusText}</span>`);
        $('#modal-date').text(data.dateTime ? new Date(data.dateTime).toLocaleString() : (response.dateTime ? new Date(response.dateTime).toLocaleString() : 'N/A'));
        $('#modal-branch').text(data.branch_name || data.branchName || response.branch_name || 'N/A');

        // The 'data' field inside the approval request contains the JSON payload
        let content = data.data || response.data;

        // ... (Parsing logic same as before) ...
        if (typeof content === 'string') {
            try {
                content = content.trim();
                // Basic HTML entity decoding if double encoded
                if (content.includes('&quot;') || content.includes('&#')) {
                    var txt = document.createElement("textarea");
                    txt.innerHTML = content;
                    content = txt.value;
                }
                content = JSON.parse(content);
                // Handle double encoded JSON
                if (typeof content === 'string') {
                    try {
                        content = JSON.parse(content);
                    } catch (e2) {}
                }
            } catch (e) {
                console.warn('Could not parse content data JSON:', e);
            }
        }

        let html = '';
        if ((data.approvalName === 'Loan Approval' || response.approvalName === 'Loan Approval') || (content && content.loan_no)) {
            // Use custom template for Loan Approval
            // PASS FULL RESPONSE to get generated_schedule
            html = renderLoanApprovalTemplate(content, response);
        } else {
            // Generic fallback
            html = renderGenericTemplate(content);
        }

        $('#detailsContent').html(html);

        // Update Action Modal Inputs
        $('#approvalId').val(data.idapproval_request || data.id || response.idapproval_request);
    }
    /**
     * Render Custom Loan Approval Template based on Screenshot
     */
    function renderLoanApprovalTemplate(data, response) {
        if (!data) return '<div class="text-muted">No data available</div>';

        // Helper safely get value
        const getVal = (key, defaultVal = '-') => {
            return (data[key] !== undefined && data[key] !== null && data[key] !== '') ? data[key] : defaultVal;
        };

        const formatMoney = (amount) => {
            return new Intl.NumberFormat('en-US', {
                style: 'currency',
                currency: 'LKR',
                minimumFractionDigits: 2
            }).format(amount || 0);
        };

        // --- Schedule Generation Logic (Using Backend Data) ---
        let scheduleRows = '';
        let schedule = response.generated_schedule || []; // Use backend schedule

        // Fallback or explicit check if empty
        if (schedule.length > 0) {
            let totalCapital = 0,
                totalInterest = 0,
                totalSaving = 0,
                totalCharges = 0,
                totalDue = 0;

            schedule.forEach(row => {
                scheduleRows += `
                    <tr>
                        <td>${row.no}</td>
                        <td>${row.due_date}</td>
                        <td>${row.collection_date}</td>
                        <td class="text-end">${formatMoney(row.capital)}</td>
                        <td class="text-end">${formatMoney(row.interest)}</td>
                        <td class="text-end">${formatMoney(row.saving)}</td>
                        <td class="text-end">${formatMoney(row.charges)}</td>
                        <td class="text-end fw-bold">${formatMoney(row.total_due)}</td>
                    </tr>
                `;
                if (row.no !== '-') {
                    totalCapital += parseFloat(row.capital);
                    totalInterest += parseFloat(row.interest);
                    totalSaving += parseFloat(row.saving);
                    totalCharges += parseFloat(row.charges);
                    totalDue += parseFloat(row.total_due);
                }
            });

            // Footer Row
            scheduleRows += `
                <tr class="fw-bold bg-light">
                    <td colspan="3" class="text-end">Total</td>
                    <td class="text-end">${formatMoney(totalCapital)}</td>
                    <td class="text-end">${formatMoney(totalInterest)}</td>
                    <td class="text-end">${formatMoney(totalSaving)}</td>
                    <td class="text-end">${formatMoney(totalCharges)}</td>
                    <td class="text-end">${formatMoney(totalDue)}</td>
                </tr>
            `;

        } else {
            scheduleRows = '<tr><td colspan="8" class="text-center text-muted">Schedule not available</td></tr>';
        }

        // --- 1. Loan Summary Card ---
        // Using a modern card design with a subtle border and shadow
        let summaryHtml = `
        <div class="card border-0 shadow-sm rounded-4 mb-4">
            <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <div>
                    <h6 class="mb-0 fw-bold text-uppercase text-secondary small ls-wider">Loan Summary</h6>
                    <small class="text-muted">Overview of financial status</small>
                </div>
                <div class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                    <i class="ri-money-dollar-circle-line me-1"></i> ${formatMoney(data.loan_amount)}
                </div>
            </div>
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-modern mb-0 text-center small align-middle">
                        <thead class="bg-light text-secondary text-uppercase fw-bold">
                            <tr>
                                <th class="py-3">Loan Stock</th>
                                <th class="py-3">Loan Portfolio</th>
                                <th class="py-3">Paid Loan Amount</th>
                                <th class="py-3">Paid Saving Amount</th>
                                <th class="py-3">Total Paid Amount</th>
                                <th class="py-3">Total Paid Penalty</th>
                                <th class="py-3">Total Penalty Balance</th>
                                <th class="py-3">Savings Balance</th>
                                <th class="py-3">Capital Balance</th>
                                <th class="py-3">Interest Balance</th>
                                <th class="py-3">Extra Charge Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="fw-bold py-3">${formatMoney(data.loan_amount)}</td> 
                                <td class="fw-bold py-3">${formatMoney(data.total_loan_amount)}</td>
                                <td class="fw-bold text-success py-3">${formatMoney(data.total_paid_amount)}</td>
                                <td class="fw-bold text-success py-3">${formatMoney(data.paid_saving_amount || 0)}</td>
                                <td class="fw-bold text-success py-3">${formatMoney(data.total_paid_amount)}</td>
                                <td class="fw-bold text-success py-3">${formatMoney(data.total_paid_penalty || 0)}</td>
                                <td class="fw-bold text-danger py-3">${formatMoney(data.panalty_balance)}</td>
                                <td class="fw-bold py-3">${formatMoney(data.collectable_savings_balance)}</td>
                                <td class="fw-bold py-3">${formatMoney(data.capital_balance)}</td>
                                <td class="fw-bold py-3">${formatMoney(data.interest_balance)}</td>
                                <td class="fw-bold py-3">${formatMoney(data.other_charges_balance)}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                
                <!-- Action Buttons Row -->
                <div class="mt-4 d-flex gap-2 justify-content-end">
                     <button class="btn btn-sm btn-outline-secondary rounded-pill px-3"><i class="ri-file-download-line me-1"></i> Download PDF</button>
                     <button class="btn btn-sm btn-outline-danger rounded-pill px-3"><i class="ri-history-line me-1"></i> Loan Log</button>
                     <button class="btn btn-sm btn-outline-warning rounded-pill px-3"><i class="ri-chat-1-line me-1"></i> Comments</button>
                     <button class="btn btn-sm btn-outline-dark rounded-pill px-3" onclick="window.openKycPage('${data.customer_id}')"><i class="ri-shield-user-line me-1"></i> KYC</button>
                </div>
            </div>
        </div>
        `;

        // --- 2. Details Section (Loan & Customer Side-by-Side) ---
        const cust = data.customer_details || {};

        console.log(data);
        console.log(cust);

        // Helper for detail rows
        const detailRow = (label, value, extraClass = '') => `
            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom border-light">
                <span class="text-secondary small">${label}</span>
                <span class="fw-bold text-dark small text-end ${extraClass}">${value}</span>
            </div>
        `;

        summaryHtml += `
        <div class="row g-4 mb-4">
            <!-- Loan Details -->
            <div class="col-lg-6">
                <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h6 class="mb-0 fw-bold text-uppercase text-secondary small ls-wider">Loan Details</h6>
                    </div>
                    <div class="card-body p-4">
                        ${detailRow('Loan Number', getVal('loan_no_resolved') !== '-' ? getVal('loan_no_resolved') : getVal('loan_no'))}
                        ${detailRow('Loan Type', (getVal('loan_type') || 'Individual').charAt(0).toUpperCase() + (getVal('loan_type') || 'Individual').slice(1), 'text-primary')}
                        ${detailRow('Product Name', `${getVal('product_name')} (${getVal('product_code')})`)}
                        ${getVal('product_item_name') !== '-' ? detailRow('Product Item', getVal('product_item_name')) : ''}
                        ${detailRow('Created Date & Time', getVal('created_date_time') !== '-' ? new Date(getVal('created_date_time')).toLocaleString() : '-')}
                        ${detailRow('Disbursement Date', getVal('disbursement_date_estimated'))}
                        ${detailRow('First Collection Date', getVal('first_collection_date'))}
                        ${detailRow('Collection Day', getVal('collection_day'))}
                        ${detailRow('Amount', formatMoney(getVal('loan_amount')))}
                        ${detailRow('Interest Rate', `${getVal('interest_rate')}% (${ (getVal('interest_method') || '').replace(/_/g, ' ').replace(/\b\w/g, c => c.toUpperCase()) })`)}
                        ${detailRow('Penalty Rate', `${getVal('panelty_rate')}%`)}
                        ${detailRow('Installment Count', getVal('collection_duration'))}
                        ${detailRow('Interest Amount', formatMoney(getVal('interest_amount')))}
                        ${detailRow('Total Other Loan Charges', `${formatMoney(getVal('other_charges_total'))} <i class="ri-search-line ms-1 text-muted" style="cursor:help" title="View Breakdown"></i>`, 'text-success')}
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-2">
                             <span class="text-secondary small fw-bold">Total Loan Amount</span>
                             <span class="fw-bold text-primary fs-6">${formatMoney(getVal('total_loan_amount'))}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Customer Details -->
            <div class="col-lg-6">
                 <div class="card h-100 border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h6 class="mb-0 fw-bold text-uppercase text-secondary small ls-wider">Customer Details</h6>
                    </div>
                    <div class="card-body p-4">
                        ${detailRow('Customer No', cust.customer_no || '-')}
                        ${detailRow('Name', cust.name || '-')}
                        ${detailRow('Email', cust.email || '-')}
                        ${detailRow('Contact Number', cust.contact_number || '-')}
                        ${detailRow('NIC', cust.nic || '-')}
                        ${detailRow('Address', cust.address || '-')}
                        ${detailRow('City', cust.city || '-')}
                        <!-- Placeholder for map or status -->
                        <div class="mt-3 p-3 bg-light rounded-3 text-center">
                            <small class="text-muted d-block mb-1">Customer Status</small>
                            <span class="badge bg-success-subtle text-success rounded-pill px-3">Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        `;


        // --- 3. Installment Schedule ---
        // Use scheduleRows generated at the top of the function
        if (!scheduleRows) {
            scheduleRows = '<tr><td colspan="8" class="text-muted py-5 text-center">Schedule details not available.</td></tr>';
        }

        summaryHtml += `
        <div class="card border-0 shadow-sm rounded-4 mb-4">
             <div class="card-header bg-white border-bottom py-3 px-4 d-flex justify-content-between align-items-center">
                <span class="small text-uppercase fw-bold text-secondary ls-wider">Installment Schedule <span class="badge bg-light text-dark border ms-2 rounded-pill">${schedule.length} Inst</span></span>
                <span class="small text-muted fst-italic">Generated Preview</span>
            </div>
            <div class="card-body p-0">
                 <div class="table-responsive" style="max-height: 400px;">
                    <table class="table table-striped table-hover table-modern mb-0 text-center small align-middle">
                        <thead class="bg-light sticky-top" style="z-index: 5;">
                            <tr>
                                <th class="py-3">#</th>
                                <th class="py-3">Due Date</th>
                                <th class="py-3">Collection Date</th>
                                <th class="py-3 text-muted">Capital</th>
                                <th class="py-3 text-muted">Interest</th>
                                <th class="py-3 text-success">Saving</th>
                                <th class="py-3 text-secondary">Charges</th>
                                <th class="py-3 fw-bold">Total Due</th>
                            </tr>
                        </thead>
                         <tbody>
                            ${scheduleRows}
                         </tbody>
                    </table>
                 </div>
            </div>
        </div>
        `;


        // --- 4. Customer Summary ---
        // ... (rest same, skipping update here as strictly editing block)
        return summaryHtml + renderCustomerSummaryAndGuarantors(data, getVal, formatMoney, response);
    }

    // Helper to separate bottom part for cleaner code
    function renderCustomerSummaryAndGuarantors(data, getVal, formatMoney, response) {

        // Helper for simple rows in this context
        const infoRow = (label, value) => `
            <div class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom border-light">
                <span class="text-secondary small">${label}</span>
                <span class="fw-bold text-dark small text-end">${value}</span>
            </div>
        `;

        let html = `
        <div class="row g-4 mb-4">
            <div class="col-12">
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-header bg-white border-bottom py-3 px-4">
                        <h6 class="mb-0 fw-bold text-uppercase text-secondary small ls-wider">Location & Group Details</h6>
                    </div>
                    <div class="card-body p-4">
                        <div class="row g-4">
                            <div class="col-md-6 border-end">
                                ${infoRow('Route', getVal('route_name') !== '-' ? getVal('route_name') : getVal('route_id'))}
                                ${infoRow('Center', getVal('center_name') !== '-' ? getVal('center_name') : getVal('center_id'))}
                                ${infoRow('Group', getVal('group_name') !== '-' ? getVal('group_name') : getVal('groups_id'))}
                            </div>
                            <div class="col-md-6 d-flex align-items-center justify-content-center">
                                <div class="p-4 bg-light rounded-4 text-center w-100 h-100 d-flex flex-column justify-content-center">
                                    <i class="ri-team-line fs-1 text-primary opacity-25 mb-2"></i>
                                    <span class="text-muted small">Associated Group & Center Information</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>`;

        // Guarantors & Documents (Updated to loop dynamically through enriched array)
        if (data.guarantor_details && Array.isArray(data.guarantor_details) && data.guarantor_details.length > 0) {
            html += `
            <div class="row g-4 mb-4">
                <div class="col-12">
                    <div class="card border-0 shadow-sm rounded-4">
                        <div class="card-header bg-white border-bottom py-3 px-4">
                            <h6 class="mb-0 fw-bold text-uppercase text-secondary small ls-wider">Guarantor Details</h6>
                        </div>
                        <div class="card-body p-0">
                            <div class="row g-0">
                                ${data.guarantor_details.map((g, idx) => `
                                    <div class="col-md-6 ${idx % 2 === 0 && data.guarantor_details.length > 1 ? 'border-end' : ''} p-4">
                                        <div class="badge bg-${idx % 2 === 0 ? 'primary' : 'info'}-subtle text-${idx % 2 === 0 ? 'primary' : 'info'} mb-3 rounded-pill px-3">Guarantor ${idx + 1}</div>
                                        <table class="table table-sm table-borderless small mb-0 w-100">
                                            <tbody>
                                                <tr><td class="text-muted">Name</td><td class="fw-bold text-end">${g.name || '-'}</td></tr>
                                                <tr><td class="text-muted">NIC</td><td class="fw-bold text-end">${g.nic || '-'}</td></tr>
                                                <tr><td class="text-muted">Contact</td><td class="fw-bold text-end">${g.contact_number || '-'}</td></tr>
                                                <tr><td class="text-muted">Address</td><td class="fw-bold text-end">${g.address || '-'}</td></tr>
                                            </tbody>
                                        </table>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>
                </div>
            </div>`;
        }

        const gDocs = data.guarantor_documents || {};

        html += `
         <div class="card border-0 shadow-sm rounded-4 mb-4">
             <div class="card-header bg-dark text-white py-3 px-4">
                  <h6 class="mb-0 fw-bold text-uppercase small ls-wider">Guarantor Documents</h6>
             </div>
             <div class="card-body p-0">
                  <table class="table table-bordered table-striped table-modern text-center small mb-0 align-middle">
                      <thead class="bg-light text-secondary text-uppercase fw-bold"><tr><th class="py-3">Document Name</th><th class="py-3">Action</th><th class="py-3">Preview</th></tr></thead>
                      <tbody>
                           ${ Object.keys(gDocs).length > 0 ? 
                              Object.keys(gDocs).filter(k => !k.startsWith('base64_')).map(k => `
                                  <tr>
                                      <td class="fw-bold text-dark py-3">${k.replace(/_/g, ' ')}</td>
                                      <td>
                                          <a href="${gDocs[k]}" target="_blank" class="btn btn-sm btn-outline-primary rounded-pill px-3 py-1">
                                              <i class="ri-download-line me-1"></i> View
                                          </a>
                                      </td>
                                      <td>
                                          ${ gDocs[k].match(/\.(jpeg|jpg|png|gif)$/i) ? 
                                              `<img src="${gDocs[k]}" class="img-thumbnail rounded-3" style="height:40px;">` : 
                                              '<span class="text-muted" style="font-size:0.75rem">No Preview</span>' 
                                          }
                                      </td>
                                  </tr>
                              `).join('')
                              : '<tr><td colspan="3" class="text-muted py-5">No documents uploaded.</td></tr>'
                           }
                      </tbody>
                  </table>
             </div>
         </div>
         `;

        return html;
    }



    function renderGuarantorRows(data, index) {

        // Mapping generic logic since input names vary
        // If data.guarantor_details is object with keys like {name: '...', nic: '...'}
        // Or array [0] => {name, ...}
        let g = {};
        if (data.guarantor_details && Array.isArray(data.guarantor_details)) {
            g = data.guarantor_details[index] || {};
        } else if (data.guarantor_details && typeof data.guarantor_details === 'object') {
            // Maybe single object?
            if (index === 0) g = data.guarantor_details;
        }

        // Also check flattened keys if direct form submission
        // But let's rely on g
        if (Object.keys(g).length === 0 && index === 0 && data.guarantor_id) {
            // Maybe existing customer guarantor?
            return `<tr><td class="text-muted">Customer ID</td><td class="fw-bold text-end">${data.guarantor_id}</td></tr>
                     <tr><td colspan="2" class="text-muted text-center fst-italic">Existing Customer Guarantor</td></tr>`;
        }

        return `
            <tr><td class="text-muted">Name</td><td class="fw-bold text-end">${g.name || '-'}</td></tr>
            <tr><td class="text-muted">NIC</td><td class="fw-bold text-end">${g.nic || '-'}</td></tr>
            <tr><td class="text-muted">Contact</td><td class="fw-bold text-end">${g.contact_number || '-'}</td></tr>
            <tr><td class="text-muted">Address</td><td class="fw-bold text-end">${g.address || '-'}</td></tr>
        `;
    }

    function renderDataToHtml(data) {
        if (!data || typeof data !== 'object') {
            return '<div class="text-muted">No details available.</div>';
        }

        let html = '<div class="row g-3">';
        const formatKey = (key) => {
            return key.replace(/_/g, ' ').replace(/([A-Z])/g, ' $1').replace(/^\w/, c => c.toUpperCase());
        };

        let scalars = {};
        let arrays = {};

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