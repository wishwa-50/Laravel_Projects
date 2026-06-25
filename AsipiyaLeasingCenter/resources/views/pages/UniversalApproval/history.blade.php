@extends('layout.admin')

@section('head')
<!-- DataTables & Plugins -->
<link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
<style>
    .table-modern thead th {
        background-color: #f8f9fa;
        text-transform: uppercase;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.05em;
        border-bottom: 2px solid #e9ecef;
    }

    /* Modal Styles */
    .modal-modern .modal-content {
        border: none;
        overflow: hidden;
    }

    .icon-shape {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        text-align: center;
        vertical-align: middle;
    }

    .ls-wider {
        letter-spacing: 0.05em;
    }
</style>
@endsection

@section('content')
<div class="px-2 px-md-4 pb-5 pt-1 mt-0">
    <div class="row g-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 mb-4">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col-sm-6">
                            <h4 class="mb-0 fw-bold">Approval History</h4>
                            <small class="text-muted">Review fully processed approval requests</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-4">
                    <!-- Filters -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-3">
                            <label class="form-label small text-muted fw-bold text-uppercase">Status</label>
                            <select id="status-filter" class="form-select border-0 bg-light rounded-pill">
                                <option value="all">All</option>
                                <option value="approved">Approved</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table id="history-table" class="table table-hover table-modern align-middle w-100">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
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

<!-- Details Modal (Same as Pending for consistency) -->
<div class="modal fade" id="detailsModal" tabindex="-1" aria-labelledby="detailsModalLabel" aria-hidden="true">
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
                                <p class="text-muted small mb-0">Review the finalized details of this request</p>
                            </div>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
            </div>

            <div class="modal-body p-4 bg-light-subtle">
                <!-- Integrated Detail View -->
                <div class="card border-0 shadow-sm rounded-4">
                    <div class="card-body p-4">
                        <div class="row g-4 mb-4 pb-4 border-bottom">
                            <div class="col-12 col-sm-3">
                                <label class="small text-muted fw-bold text-uppercase d-block mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Approval Type</label>
                                <span id="modal-approval-name" class="text-dark fw-bold">-</span>
                            </div>
                            <div class="col-12 col-sm-3">
                                <label class="small text-muted fw-bold text-uppercase d-block mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Status</label>
                                <span id="modal-status">-</span>
                            </div>
                            <div class="col-12 col-sm-3">
                                <label class="small text-muted fw-bold text-uppercase d-block mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Date Created</label>
                                <span id="modal-date" class="text-dark fw-medium">-</span>
                            </div>
                            <div class="col-12 col-sm-3">
                                <label class="small text-muted fw-bold text-uppercase d-block mb-1" style="font-size: 0.65rem; letter-spacing: 0.05em;">Branch</label>
                                <span id="modal-branch" class="text-dark fw-medium">-</span>
                            </div>
                        </div>

                        <div id="detailsContent"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-white pt-3 pb-4 px-4">
                <button type="button" class="btn btn-primary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        var table = $('#history-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('universal-approval.history') }}",
                data: function(d) {
                    d.status = $('#status-filter').val();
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
                    data: 'status',
                    name: 'status',
                    className: 'text-center'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-end'
                }
            ],
            order: [
                [1, 'desc']
            ],
            language: {
                searchPlaceholder: "Search history..."
            }
        });

        $('#status-filter').change(function() {
            table.draw();
        });

        window.viewDetails = function(id) {
            if (!id) return;
            $.ajax({
                url: '/universal-approvals/show/' + id,
                type: 'GET',
                dataType: 'json',
                success: function(response) {
                    populateModal(response);
                    var modal = new bootstrap.Modal(document.getElementById('detailsModal'));
                    modal.show();
                }
            });
        };
    });

    function populateModal(response) {
        let data = response.approvalRequest || response;
        $('#modal-approval-name').text(data.approvalName || response.approvalName || 'N/A');
        let statusText = data.status || response.status || 'Unknown';
        let statusColor = statusText === 'Approved' ? 'bg-success' : (statusText === 'Rejected' ? 'bg-danger' : 'bg-warning');
        $('#modal-status').html(`<span class="badge ${statusColor}">${statusText}</span>`);
        $('#modal-date').text(data.dateTime ? new Date(data.dateTime).toLocaleString() : 'N/A');
        $('#modal-branch').text(data.branch_name || data.branchName || 'N/A');

        let content = data.data || response.data;
        if (typeof content === 'string') {
            try {
                content = JSON.parse(content);
            } catch (e) {}
        }

        let html = '';
        if ((data.approvalName === 'Loan Approval' || response.approvalName === 'Loan Approval') || (content && content.loan_no)) {
            html = renderLoanApprovalTemplate(content, response);
        } else {
            html = renderGenericTemplate(content);
        }
        $('#detailsContent').html(html);
    }

    function renderLoanApprovalTemplate(data, response) {
        const getVal = (key, defaultVal = '-') => (data[key] !== undefined && data[key] !== null && data[key] !== '') ? data[key] : defaultVal;
        const formatMoney = (amount) => new Intl.NumberFormat('en-US', {
            style: 'currency',
            currency: 'LKR'
        }).format(amount || 0);

        let scheduleRows = '';
        let schedule = response.generated_schedule || [];
        if (schedule.length > 0) {
            schedule.forEach(row => {
                scheduleRows += `<tr><td>${row.no}</td><td>${row.due_date}</td><td>${row.collection_date}</td><td class="text-end">${formatMoney(row.capital)}</td><td class="text-end">${formatMoney(row.interest)}</td><td class="text-end">${formatMoney(row.saving)}</td><td class="text-end">${formatMoney(row.charges)}</td><td class="text-end fw-bold">${formatMoney(row.total_due)}</td></tr>`;
            });
        }

        // Simplified rendering for brevity while maintaining essential fields
        let html = `<div class="card border-0 shadow-sm rounded-4 mb-4"><div class="card-header bg-white border-bottom py-3 px-4"><h6>Loan Details</h6></div><div class="card-body p-4 row g-3">`;
        html += `<div class="col-md-6"><b>Loan No:</b> ${getVal('loan_no')}</div>`;
        html += `<div class="col-md-6"><b>Product:</b> ${getVal('product_name')}</div>`;
        html += `<div class="col-md-6"><b>First Collection Date:</b> ${getVal('first_collection_date')}</div>`;
        html += `<div class="col-md-6"><b>Collection Day:</b> ${getVal('collection_day')}</div>`;
        html += `<div class="col-md-6"><b>Amount:</b> ${formatMoney(getVal('loan_amount'))}</div>`;
        html += `<div class="col-md-6"><b>Total Payable:</b> ${formatMoney(getVal('total_loan_amount'))}</div>`;
        html += `</div></div>`;

        html += `<div class="card border-0 shadow-sm rounded-4"><div class="card-header bg-white border-bottom py-3 px-4"><h6>Schedule</h6></div><div class="card-body p-0"><div class="table-responsive"><table class="table mb-0 small"><thead><tr><th>#</th><th>Date</th><th>Coll.</th><th>Cap.</th><th>Int.</th><th>Sav.</th><th>Chg.</th><th>Total</th></tr></thead><tbody>${scheduleRows}</tbody></table></div></div></div>`;

        return html;
    }

    function renderGenericTemplate(data) {
        if (!data) return 'No data';
        let html = '<ul class="list-group">';
        for (let k in data) {
            html += `<li class="list-group-item d-flex justify-content-between"><span>${k}</span><b>${data[k]}</b></li>`;
        }
        html += '</ul>';
        return html;
    }
</script>
@endsection