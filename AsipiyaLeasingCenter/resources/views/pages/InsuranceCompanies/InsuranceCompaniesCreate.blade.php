@extends('layout.admin')

@section('head')
<link href="/css/pages/customer.css" rel="stylesheet" />
{{-- DataTables CSS --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
<style>
    .card-modern { border: none !important; border-radius: 15px; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
    .form-label-modern { font-weight: 600; color: #4b5563; margin-bottom: 0.5rem; }
    .btn-primary-common { background-color: #4f46e5; border-color: #4f46e5; color: white; transition: all 0.3s ease; }
    .btn-primary-common:hover { background-color: #4338ca; transform: translateY(-1px); }
    
    #companies-table_wrapper .dataTables_paginate .paginate_button.active .page-link { background-color: #4f46e5; border-color: #4f46e5; }
    .table thead th { background-color: #f9fafb; color: #374151; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.025em; border-bottom: 1px solid #e5e7eb; }
</style>
@endsection

@section('content')
<div class="px-3 px-md-4 pb-5 pt-4 mt-1">
    <div class="row align-items-center mb-4 mt-2">
        <div class="col-sm-6">
            <h4 class="mb-0 fw-bold text-dark">Insurance Companies</h4>
            <p class="text-muted small mb-0">Manage insurance and lease company records.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card card-modern shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="text-uppercase fw-bold text-secondary" style="font-size: 0.85rem;">
                            <i class="bi bi-table me-2"></i> Insurance Companies
                        </div>
                        <button type="button" class="btn btn-primary-common fw-bold shadow-sm px-3 py-2 rounded-3"
                                data-bs-toggle="modal" data-bs-target="#companyModal">
                            <i class="bi bi-plus-circle-fill me-2"></i> Add Insurance Company
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-modern-premium align-middle w-100" id="companies-table">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Company Code</th>
                                    <th>Company Name</th>
                                    <th>Contact Person</th>
                                    <th>Contact Info</th>
                                    <th>Status</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Insurance Company Modal -->
<div class="modal fade" id="companyModal" tabindex="-1" aria-labelledby="companyModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom px-4">
                <h5 class="modal-title fw-bold" id="companyModalLabel">
                    <i class="bi bi-building text-primary me-2"></i> Add New Company
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="company-form" action="{{ route('for-insurance-lease-companies.store') }}" method="POST">
                    @csrf
                    <div id="method-field"></div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="company_code" class="form-label-modern">Company Code</label>
                            <input type="text" id="company_code" name="company_code" class="form-control" placeholder="Code">
                        </div>
                        <div class="col-md-8">
                            <label for="company_name" class="form-label-modern">Company Name <span class="text-danger">*</span></label>
                            <input type="text" id="company_name" name="company_name" class="form-control" placeholder="Enter Company Name" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="head_office_address" class="form-label-modern">Head Office Address</label>
                        <textarea id="head_office_address" name="head_office_address" class="form-control" rows="2" placeholder="Full Address"></textarea>
                    </div>

                    <hr class="my-4 text-muted">
                    <h6 class="fw-bold mb-3">Primary Contact</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="contact_person" class="form-label-modern">Contact Person</label>
                            <input type="text" id="contact_person" name="contact_person" class="form-control" placeholder="Name">
                        </div>
                        <div class="col-md-4">
                            <label for="contact_mobile" class="form-label-modern">Contact Mobile</label>
                            <input type="text" id="contact_mobile" name="contact_mobile" class="form-control" placeholder="Mobile">
                        </div>
                        <div class="col-md-4">
                            <label for="contact_email" class="form-label-modern">Contact Email</label>
                            <input type="email" id="contact_email" name="contact_email" class="form-control" placeholder="Email">
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 mt-4">Secondary Contact</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="contact_person2" class="form-label-modern">Contact Person 2</label>
                            <input type="text" id="contact_person2" name="contact_person2" class="form-control" placeholder="Name (Opt)">
                        </div>
                        <div class="col-md-4">
                            <label for="contact_person2_mobile" class="form-label-modern">Contact 2 Mobile</label>
                            <input type="text" id="contact_person2_mobile" name="contact_person2_mobile" class="form-control" placeholder="Mobile (Opt)">
                        </div>
                        <div class="col-md-4">
                            <label for="contact_person2_email" class="form-label-modern">Contact 2 Email</label>
                            <input type="email" id="contact_person2_email" name="contact_person2_email" class="form-control" placeholder="Email (Opt)">
                        </div>
                    </div>

                    <hr class="my-4 text-muted">
                    <h6 class="fw-bold mb-3">Financial Details</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-3">
                            <label for="commision_rate" class="form-label-modern">Commision Rate (%)</label>
                            <input type="number" step="0.01" id="commision_rate" name="commision_rate" class="form-control" placeholder="Rate">
                        </div>
                        <div class="col-md-3">
                            <label for="bank_name" class="form-label-modern">Bank Name</label>
                            <input type="text" id="bank_name" name="bank_name" class="form-control" placeholder="Bank">
                        </div>
                        <div class="col-md-3">
                            <label for="bank_account_name" class="form-label-modern">Account Name</label>
                            <input type="text" id="bank_account_name" name="bank_account_name" class="form-control" placeholder="Acc Name">
                        </div>
                        <div class="col-md-3">
                            <label for="bank_account_no" class="form-label-modern">Account No</label>
                            <input type="text" id="bank_account_no" name="bank_account_no" class="form-control" placeholder="Acc No">
                        </div>
                    </div>

                    <div class="mb-4 mt-3 d-flex justify-content-start">
                        <div class="form-check form-switch ps-5">
                            <input class="form-check-input fs-5" type="checkbox" id="status" name="status" value="1" checked>
                            <label class="form-check-label fw-bold text-dark pt-1 ms-2" for="status">Company is Active</label>
                        </div>
                    </div>

                    <div class="d-flex flex-row gap-2 mt-4">
                        <button type="submit" id="submit-btn" class="btn btn-primary-common w-100 fw-bold py-2 rounded-3">
                            <i class="bi bi-save me-2"></i> Save Company
                        </button>
                        <button type="button" class="btn btn-light w-100 fw-bold py-2 rounded-3 shadow-sm border" data-bs-dismiss="modal">
                            <i class="bi bi-x-lg me-2"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.datatables.net/responsive/2.4.1/js/responsive.bootstrap5.min.js"></script>

<script>
$(document).ready(function() {
    const companiesTable = $('#companies-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('for-insurance-lease-companies.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'company_code', name: 'company_code'},
            {data: 'company_name', name: 'company_name', className: 'fw-bold text-dark'},
            {data: 'contact_person', name: 'contact_person'},
            {data: 'contact_info', name: 'contact_info'},
            {data: 'status', name: 'status', className: 'text-center'},
            {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center'}
        ],
        language: {
            searchPlaceholder: "Search...",
            search: ""
        },
        pageLength: 10,
        responsive: true
    });

    $('.dataTables_filter input').addClass('form-control form-control-sm border-0 bg-light rounded-pill px-3 py-2 ms-0');

    let editId = null;

    $(document).on('submit', '#company-form', function(e) {
        e.preventDefault();

        const $form = $(this);
        const $btn = $form.find('#submit-btn');
        const origText = $btn.html();

        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.ajax-error').remove();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');

        let formData = $form.serialize();
        if (editId) {
            formData += '&_method=PUT';
        }

        let ajaxUrl = editId
            ? '/for-insurance-lease-companies/' + editId
            : $form.attr('action');

        $.ajax({
            url: ajaxUrl,
            method: 'POST',
            data: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(response) {
                $('#companyModal').modal('hide');
                $form[0].reset();
                editId = null;

                if (window.Swal) {
                    Swal.fire({ 
                        icon: 'success', 
                        title: 'Success', 
                        text: response.message, 
                        timer: 1500, 
                        showConfirmButton: false 
                    }).then(function() {
                        window.location.reload();
                    });
                } else {
                    alert(response.message);
                    window.location.reload();
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    const errors = xhr.responseJSON.errors;
                    $.each(errors, function(field, messages) {
                        const $input = $form.find('[name="' + field + '"]');
                        $input.addClass('is-invalid');
                        $input.after('<div class="invalid-feedback ajax-error d-block">' + messages[0] + '</div>');
                    });
                } else {
                    if (window.Swal) {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong.' });
                    } else {
                        alert('Something went wrong.');
                    }
                }
            },
            complete: function() {
                $btn.prop('disabled', false).html(origText);
            }
        });
    });

    $('#companyModal').on('hidden.bs.modal', function() {
        const $form = $('#company-form');
        $form[0].reset();
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.ajax-error').remove();
        editId = null;
        $('#companyModalLabel').html('<i class="bi bi-building text-primary me-2"></i> Add New Company');
        $('#submit-btn').html('<i class="bi bi-save me-2"></i> Save Company');
    });

    window.editInsuranceCompany = function(row) {
        editId = row.id;
        $('#companyModalLabel').html('<i class="bi bi-pencil-fill text-warning me-2"></i> Edit Company');
        $('#submit-btn').html('<i class="bi bi-save me-1"></i> Update Company');

        $('#company_code').val(row.company_code);
        $('#company_name').val(row.company_name);
        $('#head_office_address').val(row.head_office_address);
        $('#contact_person').val(row.contact_person);
        $('#contact_mobile').val(row.contact_mobile);
        $('#contact_email').val(row.contact_email);
        $('#contact_person2').val(row.contact_person2);
        $('#contact_person2_mobile').val(row.contact_person2_mobile);
        $('#contact_person2_email').val(row.contact_person2_email);
        $('#commision_rate').val(row.commision_rate);
        $('#bank_name').val(row.bank_name);
        $('#bank_account_name').val(row.bank_account_name);
        $('#bank_account_no').val(row.bank_account_no);
        
        $('#status').prop('checked', !!row.status);

        $('#companyModal').modal('show');
    };

    window.deleteInsuranceCompany = function(id) {
        if (window.Swal) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This record will be deleted!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    performDelete(id);
                }
            });
        } else {
            if (confirm('Are you sure you want to delete this record?')) {
                performDelete(id);
            }
        }
    };

    function performDelete(id) {
        $.ajax({
            url: '/for-insurance-lease-companies/' + id,
            method: 'POST',
            data: { _token: '{{ csrf_token() }}', _method: 'DELETE' },
            success: function(response) {
                if (window.Swal) {
                    Swal.fire({ 
                        icon: 'success', 
                        title: 'Deleted!', 
                        text: response.message, 
                        timer: 1500, 
                        showConfirmButton: false 
                    }).then(function() {
                        window.location.reload();
                    });
                } else {
                    alert(response.message);
                    window.location.reload();
                }
            }
        });
    }
});
</script>
@endsection
