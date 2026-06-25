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
    #vc-table_wrapper .dataTables_paginate .paginate_button.active .page-link { background-color: #4f46e5; border-color: #4f46e5; }
    #vc-table_wrapper .dataTables_length select { border-radius: 8px; border: 1px solid #e5e7eb; padding: 0.25rem 0.5rem; }
    .dataTables_filter { margin-bottom: 20px; }
    .table thead th { background-color: #f9fafb; color: #374151; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.025em; border-bottom: 1px solid #e5e7eb; }
</style>
@endsection

@section('content')
<div class="px-3 px-md-4 pb-5 pt-4 mt-1">
    <div class="row align-items-center mb-4 mt-2">
        <div class="col-sm-6">
            <h4 class="mb-0 fw-bold text-dark">Valuation Company Management</h4>
            <p class="text-muted small mb-0">Create and manage valuation companies.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card card-modern shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="text-uppercase fw-bold text-secondary" style="font-size: 0.85rem;">
                            <i class="bi bi-building me-2"></i> Valuation Companies
                        </div>
                        <button type="button" class="btn btn-primary-common fw-bold shadow-sm px-3 py-2 rounded-3"
                                data-bs-toggle="modal" data-bs-target="#vcModal">
                            <i class="bi bi-building-add me-2"></i> Add Valuation Company
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle w-100" id="vc-table">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Company Name</th>
                                    <th>Primary Contact</th>
                                    <th>Created At</th>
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

<!-- Create / Edit Valuation Company Modal -->
<div class="modal fade" id="vcModal" tabindex="-1" aria-labelledby="vcModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom px-4">
                <h5 class="modal-title fw-bold" id="vcModalLabel">
                    <i class="bi bi-building-add text-primary me-2"></i> Add Valuation Company
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="vc-form" action="{{ route('valuation-companies.store') }}" method="POST">
                    @csrf
                    <div id="method-field"></div>
                    
                    <div class="mb-3">
                        <label for="company_name" class="form-label-modern">Company Name <span class="text-danger">*</span></label>
                        <input type="text" id="company_name" name="company_name" class="form-control" placeholder="Enter Company Name" required>
                    </div>

                    <h6 class="fw-bold mt-4 mb-3">Primary Contact Person</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="contact_person_1_name" class="form-label-modern">Name</label>
                            <input type="text" id="contact_person_1_name" name="contact_person_1_name" class="form-control" placeholder="e.g. John Doe">
                        </div>
                        <div class="col-md-6">
                            <label for="contact_person_1_mobile" class="form-label-modern">Mobile Number</label>
                            <input type="text" id="contact_person_1_mobile" name="contact_person_1_mobile" class="form-control" placeholder="e.g. 0771234567">
                        </div>
                    </div>

                    <h6 class="fw-bold mt-4 mb-3">Secondary Contact Person</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="contact_person_2_name" class="form-label-modern">Name</label>
                            <input type="text" id="contact_person_2_name" name="contact_person_2_name" class="form-control" placeholder="e.g. Jane Doe">
                        </div>
                        <div class="col-md-6">
                            <label for="contact_person_2_mobile" class="form-label-modern">Mobile Number</label>
                            <input type="text" id="contact_person_2_mobile" name="contact_person_2_mobile" class="form-control" placeholder="e.g. 0711234567">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label-modern">Address</label>
                        <textarea id="address" name="address" class="form-control" rows="2" placeholder="Full address"></textarea>
                    </div>

                    <div class="mb-4">
                        <label for="note" class="form-label-modern">Note</label>
                        <textarea id="note" name="note" class="form-control" rows="2" placeholder="Any remarks..."></textarea>
                    </div>

                    <div class="d-flex flex-row gap-2">
                        <button type="submit" id="vc-submit-btn" class="btn btn-primary-common w-100 fw-bold py-2 rounded-3">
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/moment.js/2.29.4/moment.min.js"></script>

<script>
$(document).ready(function() {

    const vcTable = $('#vc-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('valuation-companies.index') }}",
        columns: [
            {data: 'DT_RowIndex',    name: 'DT_RowIndex',    orderable: false, searchable: false},
            {data: 'company_name',   name: 'company_name',   className: 'fw-bold text-dark'},
            {data: 'contact_info',   name: 'contact_info'},
            {data: 'created_at',     name: 'created_at',     render: function(data) {
                return data ? moment(data).format('YYYY-MM-DD HH:mm') : '-';
            }},
            {data: 'action',         name: 'action',         orderable: false, searchable: false, className: 'text-center'}
        ],
        language: {
            searchPlaceholder: "Search companies...",
            search: "",
            lengthMenu: "_MENU_ entries"
        },
        pageLength: 10,
        order: [[3, 'desc']],
        responsive: true
    });

    $('.dataTables_filter input').addClass('form-control form-control-sm border-0 bg-light rounded-pill px-3 py-2 ms-0');

    let vcEditId = null;

    $(document).on('submit', '#vc-form', function(e) {
        e.preventDefault();

        const $form    = $(this);
        const $btn     = $('#vc-submit-btn');
        const origText = $btn.html();

        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.ajax-error').remove();
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');

        let formData = $form.serialize();
        
        if (vcEditId) {
            formData += '&_method=PUT';
        }

        const ajaxUrl = vcEditId
            ? '/valuation-companies/' + vcEditId
            : $form.attr('action');

        $.ajax({
            url: ajaxUrl,
            method: 'POST',
            data: formData,
            headers: {'X-Requested-With': 'XMLHttpRequest'},
            success: function(response) {
                $('#vcModal').modal('hide');
                $form[0].reset();
                vcEditId = null;
                vcTable.ajax.reload(null, false);
                if (window.Swal) {
                    Swal.fire({icon: 'success', title: 'Saved!', text: response.message, timer: 2000, showConfirmButton: false});
                }
            },
            error: function(xhr) {
                if (xhr.status === 422) {
                    $.each(xhr.responseJSON.errors, function(field, messages) {
                        const $input = $form.find('[name="' + field + '"]');
                        $input.addClass('is-invalid');
                        $input.after('<div class="invalid-feedback ajax-error d-block">' + messages[0] + '</div>');
                    });
                } else {
                    if (window.Swal) Swal.fire({icon: 'error', title: 'Error', text: 'Something went wrong.'});
                }
            },
            complete: function() {
                $btn.prop('disabled', false).html(origText);
            }
        });
    });

    $('#vcModal').on('hidden.bs.modal', function() {
        const $form = $('#vc-form');
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.ajax-error').remove();
        $form[0].reset();
        
        vcEditId = null;
        $('#vcModalLabel').html('<i class="bi bi-building-add text-primary me-2"></i> Add Valuation Company');
        $('#vc-submit-btn').html('<i class="bi bi-save me-2"></i> Save Company');
    });

    window.editVC = function(row) {
        vcEditId = row.id;
        $('#vcModalLabel').html('<i class="bi bi-pencil-fill text-warning me-2"></i> Edit Valuation Company');
        $('#vc-submit-btn').html('<i class="bi bi-save me-2"></i> Update Company');

        $('#company_name').val(row.company_name || '');
        $('#contact_person_1_name').val(row.contact_person_1_name || '');
        $('#contact_person_2_name').val(row.contact_person_2_name || '');
        $('#contact_person_1_mobile').val(row.contact_person_1_mobile || '');
        $('#contact_person_2_mobile').val(row.contact_person_2_mobile || '');
        $('#address').val(row.address || '');
        $('#note').val(row.note || '');

        $('#vcModal').modal('show');
    };

    window.deleteVC = function(id) {
        const doDelete = function() {
            $.ajax({
                url: '/valuation-companies/' + id,
                method: 'POST',
                data: {_token: $('meta[name="csrf-token"]').attr('content'), _method: 'DELETE'},
                headers: {'X-Requested-With': 'XMLHttpRequest'},
                success: function(response) {
                    vcTable.ajax.reload(null, false);
                    if (window.Swal) Swal.fire({icon: 'success', title: 'Deleted!', text: response.message, timer: 2000, showConfirmButton: false});
                },
                error: function() {
                    if (window.Swal) Swal.fire({icon: 'error', title: 'Error', text: 'Could not delete.'});
                }
            });
        };

        if (window.Swal) {
            Swal.fire({
                icon: 'warning', title: 'Delete?', text: 'This cannot be undone.',
                showCancelButton: true, confirmButtonColor: '#dc3545', confirmButtonText: 'Yes, delete!'
            }).then(function(r) { if (r.isConfirmed) doDelete(); });
        } else {
            if (confirm('Delete this record?')) doDelete();
        }
    };
});
</script>
@endsection
