@extends('layout.admin')

@section('head')
<link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
<style>
    /* Modern Switch */
    .form-switch .form-check-input {
        width: 2.2em;
        height: 1.1em;
        cursor: pointer;
    }

    .form-switch .form-check-input:checked {
        background-color: #764ba2;
        border-color: #764ba2;
    }
</style>
@endsection

@section('content')
<div class="container-fluid mt-5 pt-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h4 class="mb-1 fw-bold text-dark">Product List</h4>
            <p class="text-muted mb-0 small">Manage your microfinance products</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="{{ route('product.create') }}" class="btn btn-primary-common px-5 rounded-pill shadow-sm fw-bold">
                <i class="bi bi-plus-lg me-2"></i> Create Product
            </a>
        </div>
    </div>

    <!-- <div class="card "> -->
    <div class="card-body p-4">
        <table id="product-table" class="table table-hover table-modern align-middle w-100 table-borderless text-nowrap">
            <thead class="bg-light text-muted">
                <tr class="text-uppercase small fw-bold">
                    <th>No</th>
                    <th>Product Name</th>
                    <th>Code</th>
                    <th>Interest Method</th>
                    <th>Period Type</th>
                    <th>Sub Products</th>
                    <th>Charges</th>
                    <th class="text-center">Status</th>
                    <th class="text-end">Actions</th>
                </tr>
            </thead>
            <tbody></tbody>
        </table>
    </div>
    <!-- </div> -->
</div>

<!-- View Product Modal -->
<div class="modal fade mt-4" id="viewProductModal" tabindex="-1" aria-labelledby="viewProductModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 bg-white pb-3 pt-4 px-4">
                <div class="w-100">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <h4 class="modal-title fw-bold text-dark mb-1" id="viewProductModalLabel">Product Details</h4>
                            <p class="text-muted small mb-0">Comprehensive overview of the selected product</p>
                        </div>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                </div>
            </div>

            <div class="modal-body p-0 bg-light-subtle">
                <!-- Product Header Info -->
                <div class="bg-white px-4 py-4 border-bottom shadow-sm mb-4">
                    <div class="d-flex align-items-center gap-4">
                        <div class="icon-shape icon-lg bg-primary text-white rounded-circle d-flex align-items-center justify-content-center shadow-sm" style="width: 70px; height: 70px;">
                            <i class="bi bi-box-seam fs-2"></i>
                        </div>
                        <div class="flex-grow-1">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h3 id="view-product-name" class="fw-bold text-dark mb-0">Loading...</h3>
                                <div id="view-status"></div>
                            </div>
                            <div class="d-flex align-items-center gap-3 text-muted">
                                <span class="d-flex align-items-center gap-2 small bg-light px-2 py-1 rounded">
                                    <i class="bi bi-upc-scan text-primary"></i>
                                    <span id="view-product-code" class="fw-bold">-</span>
                                </span>
                                <span class="text-muted small">|</span>
                                <span class="d-flex align-items-center gap-2 small">
                                    <i class="bi bi-calendar-event"></i>
                                    Created: <span id="view-created-at" class="fw-medium">N/A</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="px-4">
                    <!-- Key Metrics Grid -->
                    <div class="row g-3 mb-4">
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                                <div class="card-body p-3 text-center">
                                    <div class="d-inline-flex align-items-center justify-content-center p-3 bg-info text-white rounded-circle mb-3 shadow-sm" style="width: 50px; height: 50px;">
                                        <i class="bi bi-graph-up-arrow fs-5"></i>
                                    </div>
                                    <h6 class="text-muted fw-bold mb-2 small text-uppercase d-block">Interest Method</h6>
                                    <h5 id="view-interest-method" class="text-dark fw-bold mb-0">-</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                                <div class="card-body p-3 text-center">
                                    <div class="d-inline-flex align-items-center justify-content-center p-3 bg-primary text-white rounded-circle mb-3 shadow-sm" style="width: 50px; height: 50px;">
                                        <i class="bi bi-cash-stack fs-5"></i>
                                    </div>
                                    <h6 class="text-muted fw-bold mb-2 small text-uppercase d-block">Loan Limits</h6>
                                    <div class="d-flex align-items-center justify-content-center gap-2">
                                        <span id="view-min-loan" class="text-dark fw-bold h5 mb-0">-</span>
                                        <span class="text-muted mx-1">to</span>
                                        <span id="view-max-loan" class="text-dark fw-bold h5 mb-0">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                                <div class="card-body p-3 text-center">
                                    <div class="d-inline-flex align-items-center justify-content-center p-3 bg-success text-white rounded-circle mb-3 shadow-sm" style="width: 50px; height: 50px;">
                                        <i class="bi bi-clock-history fs-5"></i>
                                    </div>
                                    <h6 class="text-muted fw-bold mb-2 small text-uppercase d-block">Period Type</h6>
                                    <h5 id="view-loan-period-type" class="text-dark fw-bold mb-0">-</h5>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Config / Items Section -->
                    <div class="card border-0 shadow-sm rounded-4 mb-4 overflow-hidden">
                        <div class="card-header bg-white border-0 py-3 px-4 d-flex align-items-center justify-content-between">
                            <div class="d-flex align-items-center gap-3">
                                <div class="icon-circle bg-primary text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 35px; height: 35px; border-radius: 50%;">
                                    <i class="bi bi-layers-fill fs-6"></i>
                                </div>
                                <h6 class="fw-bold text-dark mb-0">Sub Products (Configuration)</h6>
                            </div>
                            <span class="badge bg-primary rounded-pill px-3 shadow-sm" id="view-items-count">0 Items</span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table id="view-items-table" class="table table-hover align-middle mb-0 text-nowrap">
                                    <thead class="bg-light-subtle text-muted small text-uppercase">
                                        <tr>
                                            <th class="ps-4 py-3">Item Name</th>
                                            <th class="py-3">Loan Amount Range</th>
                                            <th class="py-3">Period & Interest</th>
                                            <th class="py-3">Penalty & Guarantees</th>
                                            <th class="py-3 pe-4">Savings Account</th>
                                        </tr>
                                    </thead>
                                    <tbody id="view-items-body" class="small bg-white">
                                        <tr>
                                            <td colspan="5" class="text-center text-muted py-5">
                                                <div class="spinner-border spinner-border-sm text-primary me-2"></div>Loading items...
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <!-- Bottom Grid: Charges & Docs -->
                    <div class="row g-4 mb-4">
                        <!-- Additional Charges -->
                        <div class="col-md-8">
                            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                                <div class="card-header bg-white border-0 py-3 px-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="icon-circle bg-warning text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 35px; height: 35px; border-radius: 50%;">
                                            <i class="bi bi-currency-dollar fs-5"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-0">Additional Charges</h6>
                                    </div>
                                </div>
                                <div class="card-body p-0">
                                    <div class="table-responsive px-2 pb-2">
                                        <table class="table table-sm table-modern-sm align-middle mb-0">
                                            <thead class="bg-light-subtle text-muted small text-uppercase">
                                                <tr>
                                                    <th class="ps-3 py-2">Description</th>
                                                    <th class="py-2">Amount/Rate</th>
                                                    <th class="py-2">Type</th>
                                                    <th class="pe-3 py-2 text-end">Deduction</th>
                                                </tr>
                                            </thead>
                                            <tbody id="view-charges-list" class="small">
                                                <tr>
                                                    <td colspan="4" class="text-center py-4 text-muted">No charges recorded.</td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Documents -->
                        <div class="col-md-4">
                            <div class="card border-0 shadow-sm rounded-4 h-100 bg-white">
                                <div class="card-header bg-white border-0 py-3 px-4">
                                    <div class="d-flex align-items-center gap-3">
                                        <div class="icon-circle bg-success text-white d-flex align-items-center justify-content-center shadow-sm" style="width: 35px; height: 35px; border-radius: 50%;">
                                            <i class="bi bi-file-earmark-text fs-6"></i>
                                        </div>
                                        <h6 class="fw-bold text-dark mb-0">Required Documents</h6>
                                    </div>
                                </div>
                                <div class="card-body p-3">
                                    <ul class="list-group list-group-flush small border-0" id="view-docs-list">
                                        <li class="list-group-item text-muted text-center py-2 border-0">No documents required.</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer border-0 bg-white pt-3 pb-4 px-4">
                <button type="button" class="btn btn-secondary rounded-pill px-5 shadow-sm fw-bold" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
@vite(['resources/js/common.js', 'resources/js/customer.js'])
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });

        var table = $('#product-table').DataTable({
            processing: true,
            serverSide: true,
            scrollX: false,
            ajax: "{{ route('product.index') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'product_name',
                    name: 'product_name'
                },
                {
                    data: 'product_code',
                    name: 'product_code'
                },
                {
                    data: 'interest_method',
                    name: 'interest_method'
                },
                {
                    data: 'loan_period_type',
                    name: 'loan_period_type'
                },
                {
                    data: 'items_list',
                    name: 'items_list',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'charges_list',
                    name: 'charges_list',
                    searchable: false,
                    orderable: false
                },
                {
                    data: 'status',
                    name: 'status',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-end'
                },
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search products..."
            },
            dom: '<"d-flex justify-content-between align-items-center mb-3"Bf><"table-responsive"t><"d-flex justify-content-between align-items-center mt-3"ip>',
            buttons: []
        });

        // Status Toggle
        $(document).on('change', '.status-toggle', function() {
            var status = $(this).prop('checked') ? 'active' : 'inactive';
            var id = $(this).data('id');

            $.ajax({
                type: "POST",
                dataType: "json",
                url: "{{ route('product.status_update') }}",
                data: {
                    'status': status,
                    'id': id
                },
                success: function(data) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: data.success,
                        showConfirmButton: false,
                        timer: 3000
                    });
                },
                error: function(data) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'Something went wrong!'
                    });
                    $(this).prop('checked', !$(this).prop('checked'));
                }
            });
        });

        // View Product
        $(document).on('click', '.js-view-product', function() {
            let id = $(this).data('id');
            // Use Bootstrap 5 Vanilla JS to avoid jQuery conflict
            let modalElement = document.getElementById('viewProductModal');
            let modalInstance = bootstrap.Modal.getInstance(modalElement);
            if (!modalInstance) {
                modalInstance = new bootstrap.Modal(modalElement);
            }
            modalInstance.show();

            // Reset fields
            $('#view-product-name').text('Loading...');

            $.ajax({
                url: '/product/get-details/' + id,
                type: 'GET',
                success: function(res) {
                    let p = res.product;
                    console.log(p);

                    // General Header
                    $('#view-product-name').text(p.product_name);
                    $('#view-product-code').text(p.product_code);
                    $('#view-created-at').text(p.created_at ? new Date(p.created_at).toLocaleDateString() : 'N/A');
                    $('#view-status').html(p.status === 'active' ?
                        '<span class="badge bg-success rounded-pill px-3 shadow-sm">Active</span>' :
                        '<span class="badge bg-danger rounded-pill px-3 shadow-sm">Inactive</span>');

                    // Key Metrics
                    $('#view-interest-method').text(formatText(p.interest_method));
                    $('#view-loan-period-type').text(formatText(p.loan_period_type));

                    // Aggregate Loan Limits from Items if available
                    let minLoanLimit = Infinity;
                    let maxLoanLimit = -Infinity;

                    if (p.product_has_items && p.product_has_items.length > 0) {
                        p.product_has_items.forEach(item => {
                            let min = parseFloat(item.minimum_loan_amount || 0);
                            let max = parseFloat(item.maximum_loan_amount || 0);
                            if (min < minLoanLimit) minLoanLimit = min;
                            if (max > maxLoanLimit) maxLoanLimit = max;
                        });
                    } else {
                        minLoanLimit = parseFloat(p.minimum_loan_amount || 0);
                        maxLoanLimit = parseFloat(p.maximum_loan_amount || 0);
                    }

                    // Reset to 0 if no items and no product-level limits
                    if (minLoanLimit === Infinity) minLoanLimit = 0;
                    if (maxLoanLimit === -Infinity) maxLoanLimit = 0;

                    $('#view-min-loan').text(minLoanLimit.toLocaleString('en-US', {
                        minimumFractionDigits: 2
                    }));
                    $('#view-max-loan').text(maxLoanLimit.toLocaleString('en-US', {
                        minimumFractionDigits: 2
                    }));

                    // Items Configuration
                    let itemsHtml = '';
                    let itemsCount = p.product_has_items ? p.product_has_items.length : 0;
                    $('#view-items-count').text(itemsCount + (itemsCount === 1 ? ' Item' : ' Items'));

                    if (itemsCount > 0) {
                        p.product_has_items.forEach(item => {
                            let minLoan = parseFloat(item.minimum_loan_amount || 0).toLocaleString('en-US', {
                                minimumFractionDigits: 2
                            });
                            let maxLoan = parseFloat(item.maximum_loan_amount || 0).toLocaleString('en-US', {
                                minimumFractionDigits: 2
                            });
                            let minInt = parseFloat(item.minimum_interest || 0);
                            let maxInt = parseFloat(item.maximum_interest || 0);

                            // Penalty & Guarantees
                            let penaltyTxt = '<span class="text-muted">No penalty</span>';
                            if (item.penalty_percentage && item.penalty_percentage > 0) {
                                let methodLbl = item.penalty_method === 'every_installment' ? 'EVERY INSTALLMENT' : 'AFTER MATURITY';
                                penaltyTxt = `<span class="text-danger fw-bold">${item.penalty_percentage}%</span> <span class="text-muted" style="font-size: 0.7rem;">(${methodLbl}) after ${item.penalty_start_after_days} ${item.penalty_apply_type}</span>`;
                            }

                            // Savings
                            let savingTxt = '<span class="text-muted small">No savings</span>';
                            if (item.saving_amount && parseFloat(item.saving_amount) > 0) {
                                let amt = parseFloat(item.saving_amount).toLocaleString('en-US', {
                                    minimumFractionDigits: 2
                                });
                                let rate = item.saving_interest_rate ? item.saving_interest_rate + '%' : '0%';
                                savingTxt = `
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="text-dark fw-bold">${amt}</div>
                                        <div class="badge bg-success-subtle text-success small" style="font-size: 0.65rem;">${rate} Int.</div>
                                    </div>`;
                            }

                            let loanPeriodUnit = formatText(p.loan_period_type);
                            let collectionInfoHtml = '';
                            if (item.minimum_collection_period || item.maximum_collection_period) {
                                let minColl = item.minimum_collection_period || 0;
                                let maxColl = item.maximum_collection_period || 0;
                                collectionInfoHtml = `<div class="text-info small mt-1" style="font-size: 0.65rem;"><i class="bi bi-calendar-event me-1"></i>Coll: ${minColl} - ${maxColl} ${loanPeriodUnit}</div>`;
                            }

                            itemsHtml += `
                                <tr>
                                    <td class="ps-4 py-3">
                                        <div class="fw-bold text-dark text-uppercase">${item.product_item_name}</div>
                                        <div class="text-muted" style="font-size: 0.7rem;">ID: ${item.idProduct_Items || 'N/A'}</div>
                                    </td>
                                    <td class="py-3">
                                        <div class="text-dark fw-medium">${minLoan} - ${maxLoan}</div>
                                        ${collectionInfoHtml}
                                    </td>
                                    <td class="py-3">
                                        <div class="text-dark fw-medium">${minInt}% - ${maxInt}%</div>
                                        <div class="text-muted small">${item.minimum_loan_period} - ${item.maximum_loan_period} ${loanPeriodUnit}</div>
                                    </td>
                                    <td class="py-3">
                                        <div class="mb-1">${penaltyTxt}</div>
                                        <div class="text-muted" style="font-size: 0.7rem;"><i class="bi bi-people-fill me-1"></i>${item.required_guarantee_count || 0} Guar. Req.</div>
                                    </td>
                                    <td class="pe-4 py-3">
                                        ${savingTxt}
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        itemsHtml = '<tr><td colspan="5" class="text-center text-muted py-5"><i class="bi bi-box-seam display-6 d-block mb-3 opacity-25"></i>No items configured for this product.</td></tr>';
                    }
                    $('#view-items-body').html(itemsHtml);

                    // Additional Charges
                    let chargesHtml = '';
                    if (p.additional_charges && p.additional_charges.length > 0) {
                        p.additional_charges.forEach(op => {
                            let valueDisplay = parseFloat(op.value).toLocaleString('en-US', {
                                minimumFractionDigits: 2
                            });
                            let typeBadge = op.value_type === 'percentage' ?
                                '<span class="badge bg-info-subtle text-info border border-info-subtle">Percentage</span>' :
                                '<span class="badge bg-primary-subtle text-primary border border-primary-subtle">Fixed</span>';

                            let deductionClass = op.deduction_type === 'deduct_from_capital' ? 'text-danger' : 'text-success';
                            let deductionDisplay = formatText(op.deduction_type || '-');

                            if (op.value_type === 'percentage') valueDisplay += '%';

                            chargesHtml += `
                                <tr>
                                    <td class="ps-3 py-3">
                                        <div class="fw-bold text-dark">${op.description}</div>
                                    </td>
                                    <td class="py-3">
                                        <span class="fw-bold text-dark">${valueDisplay}</span>
                                    </td>
                                    <td class="py-3">
                                        ${typeBadge}
                                    </td>
                                    <td class="pe-3 py-3 text-end">
                                        <span class="${deductionClass} small fw-medium">${deductionDisplay}</span>
                                    </td>
                                </tr>
                            `;
                        });
                    } else {
                        chargesHtml = '<tr><td colspan="4" class="text-center py-4 text-muted">No additional charges configured.</td></tr>';
                    }
                    $('#view-charges-list').html(chargesHtml);

                    // Required Documents
                    let docsHtml = '';
                    if (p.required_documents && p.required_documents.length > 0) {
                        p.required_documents.forEach(d => {
                            docsHtml += `
                                <li class="list-group-item px-0 py-2 border-0 d-flex align-items-center gap-2">
                                    <div class="p-1 bg-success-subtle text-success rounded-circle line-height-1">
                                        <i class="bi bi-check2 small"></i>
                                    </div>
                                    <span class="text-dark">${d.name}</span>
                                </li>
                            `;
                        });
                    } else {
                        docsHtml = '<li class="list-group-item text-muted text-center py-4 border-0">No documents required.</li>';
                    }
                    $('#view-docs-list').html(docsHtml);

                },
                error: function() {
                    Swal.fire('Error', 'Failed to fetch product details.', 'error');
                }
            });
        });

        function formatText(text) {
            if (!text) return '';
            return text.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        }
    });
</script>
@endsection