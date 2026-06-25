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
    
    #seizers-table_wrapper .dataTables_paginate .paginate_button.active .page-link { background-color: #4f46e5; border-color: #4f46e5; }
    .table thead th { background-color: #f9fafb; color: #374151; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.025em; border-bottom: 1px solid #e5e7eb; }
    
    .btn-soft-indigo { background-color: #eef2ff; color: #4f46e5; border: 1px solid #e0e7ff; transition: all 0.2s; }
    .btn-soft-indigo:hover { background-color: #4f46e5; color: white; }
</style>
@endsection

@section('content')
<div class="px-3 px-md-4 pb-5 pt-4 mt-1">
    <div class="row align-items-center mb-4 mt-2">
        <div class="col-sm-6">
            <h4 class="mb-0 fw-bold text-dark">Seizers Management</h4>
            <p class="text-muted small mb-0">Quickly create and manage Seizers.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card card-modern shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="text-uppercase fw-bold text-secondary" style="font-size: 0.85rem;">
                            <i class="bi bi-person-badge me-2"></i> Existing Seizers
                        </div>
                        <button type="button" class="btn btn-primary-common fw-bold shadow-sm px-3 py-2 rounded-3"
                                data-bs-toggle="modal" data-bs-target="#seizerModal">
                            <i class="bi bi-plus-circle-fill me-2"></i> Create Seizer
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-modern-premium align-middle w-100" id="seizers-table">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Type & Info</th>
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

<!-- Seizer Modal -->
<div class="modal fade" id="seizerModal" tabindex="-1" aria-labelledby="seizerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom px-4">
                <h5 class="modal-title fw-bold" id="seizerModalLabel">
                    <i class="bi bi-person-plus text-primary me-2"></i> Add New Seizer
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="seizer-form" action="{{ route('seizers.store') }}" method="POST">
                    @csrf
                    <div id="method-field"></div>
                    
                    <div class="col-md-12">
                        <label for="title" class="form-label-modern">Title <span
                                class="text-danger">*</span></label>
                        <select class="form-select select2" id="seizer_type" name="seizer_type" required>
                            <option value="" selected disabled>Select</option>
                            <option
                                {{ isset($customer) && $customer->title == 'Personal' ? 'selected' : '' }}>Personal
                            </option>
                            <option
                                {{ isset($customer) && $customer->title == 'Company' ? 'selected' : '' }}>
                                Company</option>
                        </select>
                    </div> 

                    <!-- <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label for="seizer_type" class="form-label-modern">Seizer Type <span class="text-danger">*</span></label>
                            <select id="seizer_type" name="seizer_type" class="form-control select2-basic" required>
                                <option value="" disabled selected>Select Seizer Type</option>
                                <option value="Personal">Personal</option>
                                <option value="Company">Company</option>
                            </select>
                        </div>
                    </div>   -->

                    <h6 class="fw-bold mb-3 mt-4">Company Details</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="company_name" class="form-label-modern">Company Name</label>
                            <input type="text" id="company_name" name="company_name" class="form-control" placeholder="Company Name">
                        </div>
                        <div class="col-md-4">
                            <label for="company_registration" class="form-label-modern">Company Registration</label>
                            <input type="text" id="company_registration" name="company_registration" class="form-control" placeholder="Reg. No">
                        </div>
                        <div class="col-md-4">
                            <label for="company_contact_no" class="form-label-modern">Company Contact No</label>
                            <input type="text" id="company_contact_no" name="company_contact_no" class="form-control" placeholder="Comp. Contact">
                        </div>
                    </div>

                    <hr class="my-4 text-muted">
                    <h6 class="fw-bold mb-3">Personal Details</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="NIC" class="form-label-modern">NIC Number</label>
                            <input type="text" id="NIC" name="NIC" class="form-control" placeholder="NIC">
                        </div>
                        <div class="col-md-4">
                            <label for="seizer_contact_no" class="form-label-modern">Seizer Contact No</label>
                            <input type="text" id="seizer_contact_no" name="seizer_contact_no" class="form-control" placeholder="Seizer Contact">
                        </div>
                        <div class="col-md-4">
                            <label for="mobile_no" class="form-label-modern">Mobile Number</label>
                            <input type="text" id="mobile_no" name="mobile_no" class="form-control" placeholder="Mobile No">
                        </div>
                    </div>

                    <hr class="my-4 text-muted">
                    <div class="mb-3">
                        <label for="address" class="form-label-modern">Address</label>
                        <textarea id="address" name="address" class="form-control" rows="2" placeholder="Enter Full Address"></textarea>
                    </div>

                    <div class="mb-3">
                        <label for="remarks" class="form-label-modern">Remarks</label>
                        <textarea id="remarks" name="remarks" class="form-control" rows="2" placeholder="Any additional information..."></textarea>
                    </div>

                    <div class="mb-4 mt-3 d-flex justify-content-start">
                        <div class="form-check form-switch ps-5">
                            <input class="form-check-input fs-5" type="checkbox" id="status" name="status" value="1" checked>
                            <label class="form-check-label fw-bold text-dark pt-1 ms-2" for="status">Seizer is Active</label>
                        </div>
                    </div>

                    <div class="d-flex flex-row gap-2 mt-4">
                        <button type="submit" id="submit-btn" class="btn btn-primary-common w-100 fw-bold py-2 rounded-3">
                            <i class="bi bi-save me-2"></i> Save Seizer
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


    const seizersTable = $('#seizers-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('seizers.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'type_info', name: 'type_info'},
            {data: 'contact_info', name: 'contact_info'},
            {data: 'status', name: 'status', className: 'text-center'},
            {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center'}
        ],
        language: {
            searchPlaceholder: "Search Seizer...",
            search: ""
        },
        pageLength: 10,
        responsive: true
    });

    $('.dataTables_filter input').addClass('form-control form-control-sm border-0 bg-light rounded-pill px-3 py-2 ms-0');

    let editId = null;

    $(document).on('submit', '#seizer-form', function(e) {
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
            ? '/seizers/' + editId
            : $form.attr('action');

        $.ajax({
            url: ajaxUrl,
            method: 'POST',
            data: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(response) {
                $('#seizerModal').modal('hide');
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

    $('#seizerModal').on('hidden.bs.modal', function() {
        const $form = $('#seizer-form');
        $form[0].reset();
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.ajax-error').remove();
        
        $('#seizer_type').val('');
        
        editId = null;
        $('#seizerModalLabel').html('<i class="bi bi-person-plus text-primary me-2"></i> Add New Seizer');
        $('#submit-btn').html('<i class="bi bi-save me-2"></i> Save Seizer');
    });

    window.editSeizer = function(row) {
        editId = row.id;
        $('#seizerModalLabel').html('<i class="bi bi-pencil-fill text-warning me-2"></i> Edit Seizer');
        $('#submit-btn').html('<i class="bi bi-save me-1"></i> Update Seizer');

        if (row.seizer_type) {
            $('#seizer_type').val(row.seizer_type);
        }
        
        $('#company_name').val(row.company_name);
        $('#company_registration').val(row.company_registration);
        $('#company_contact_no').val(row.company_contact_no);
        
        $('#NIC').val(row.NIC);
        $('#seizer_contact_no').val(row.seizer_contact_no);
        $('#mobile_no').val(row.mobile_no);
        
        $('#address').val(row.address);
        $('#remarks').val(row.remarks);
        
        $('#status').prop('checked', !!row.status);

        $('#seizerModal').modal('show');
    };

    window.deleteSeizer = function(id) {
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
            url: '/seizers/' + id,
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
