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
    
    #drafts-table_wrapper .dataTables_paginate .paginate_button.active .page-link { background-color: #4f46e5; border-color: #4f46e5; }
    #drafts-table_wrapper .dataTables_length select { border-radius: 8px; border: 1px solid #e5e7eb; padding: 0.25rem 0.5rem; }
    .dataTables_filter { margin-bottom: 20px; }
    .table thead th { background-color: #f9fafb; color: #374151; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.025em; border-bottom: 1px solid #e5e7eb; }
    
    .btn-soft-indigo { background-color: #eef2ff; color: #4f46e5; border: 1px solid #e0e7ff; transition: all 0.2s; }
    .btn-soft-indigo:hover { background-color: #4f46e5; color: white; }
</style>
@endsection

@section('content')
<div class="px-3 px-md-4 pb-5 pt-4 mt-1">
    <div class="row align-items-center mb-4 mt-2">
        <div class="col-sm-6">
            <h4 class="mb-0 fw-bold text-dark">Introducer Management</h4>
            <p class="text-muted small mb-0">Quickly create and manage introducers.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Draft List Table -->
        <div class="col-12">
            <div class="card card-modern shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="text-uppercase fw-bold text-secondary" style="font-size: 0.85rem;">
                            <i class="bi bi-table me-2"></i> Existing Introducers
                        </div>
                        <button type="button" class="btn btn-primary-common fw-bold shadow-sm px-3 py-2 rounded-3"
                                data-bs-toggle="modal" data-bs-target="#createIntroducerModal">
                            <i class="bi bi-person-plus-fill me-2"></i> Create Introducer
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-modern-premium align-middle w-100" id="drafts-table">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Type</th>
                                    <th>Name</th>
                                    <th>Reg. No</th>
                                    <th>Contact Person</th>
                                    <th>Contact Info</th>
                                    <th>Commission</th>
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

<!-- Create Introducer Modal -->
<div class="modal fade" id="createIntroducerModal" tabindex="-1" aria-labelledby="createIntroducerModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom px-4">
                <h5 class="modal-title fw-bold" id="createIntroducerModalLabel">
                    <i class="bi bi-person-plus-fill text-primary me-2"></i> Create New Introducer
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="draft-form" action="{{ route('introducers.store') }}" method="POST">
                    @csrf
                    <div id="method-field"></div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                                <label for="title" class="form-label-modern">Type <span
                                        class="text-danger">*</span></label>
                                <select class="form-select select2" id="introducer_type" name="introducer_type" required>
                                    <option value="" selected disabled>Select</option>
                                    <option
                                        {{ isset($customer) && $customer->title == 'Individual' ? 'selected' : '' }}>Individual
                                    </option>
                                    <option
                                        {{ isset($customer) && $customer->title == 'Agency' ? 'selected' : '' }}>
                                        Agency</option>
                                </select>
                            @error('introducer_type')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="name" class="form-label-modern">Name <span class="text-danger">*</span></label>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Individual or Agency Name" required>
                            @error('name')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="registration_no" class="form-label-modern">Registration No / NIC</label>
                            <input type="text" id="registration_no" name="registration_no" class="form-control @error('registration_no') is-invalid @enderror" placeholder="NIC or Business Reg">
                            @error('registration_no')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="contact_person" class="form-label-modern">Contact Person</label>
                            <input type="text" id="contact_person" name="contact_person" class="form-control @error('contact_person') is-invalid @enderror" placeholder="If Agency, specify person">
                            @error('contact_person')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="primary_contact" class="form-label-modern">Primary Contact <span class="text-danger">*</span></label>
                            <input type="text" id="primary_contact" name="primary_contact" class="form-control @error('primary_contact') is-invalid @enderror" placeholder="Main Phone Number">
                            @error('primary_contact')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="secondary_contact" class="form-label-modern">Secondary Contact</label>
                            <input type="text" id="secondary_contact" name="secondary_contact" class="form-control @error('secondary_contact') is-invalid @enderror" placeholder="Alt. Phone Number">
                            @error('secondary_contact')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="email" class="form-label-modern">Email</label>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" placeholder="Email Address">
                            @error('email')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="commission_rate" class="form-label-modern">Commission Rate</label>
                            <input type="number" step="0.01" id="commission_rate" name="commission_rate" class="form-control @error('commission_rate') is-invalid @enderror" placeholder="% or Fixed Amount">
                            @error('commission_rate')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label-modern">Address</label>
                        <textarea id="address" name="address" class="form-control @error('address') is-invalid @enderror" rows="2" placeholder="Physical Address"></textarea>
                        @error('address')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="bank_details" class="form-label-modern">Bank Details</label>
                        <textarea id="bank_details" name="bank_details" class="form-control @error('bank_details') is-invalid @enderror" rows="2" placeholder="Bank account info..."></textarea>
                        @error('bank_details')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="remarks" class="form-label-modern">Remarks</label>
                        <textarea id="remarks" name="remarks" class="form-control @error('remarks') is-invalid @enderror" rows="2" placeholder="Internal notes..."></textarea>
                        @error('remarks')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label-modern">Status</label>
                        <div class="form-check form-switch">
                            <input class="form-check-input" type="checkbox" id="status" name="status" value="1" checked>
                            <label class="form-check-label" for="status">Active</label>
                        </div>
                    </div>

                    <div class="d-flex flex-column flex-sm-row gap-2 mt-4">
                        <button type="submit" id="submit-btn" class="btn btn-primary-common w-100 fw-bold py-2 rounded-3">
                            <i class="bi bi-save me-2"></i> Save Introducer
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
    const draftsTable = $('#drafts-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('introducers.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'type_badge', name: 'introducer_type'},
            {data: 'name', name: 'name', className: 'fw-bold text-dark'},
            {data: 'registration_no', name: 'registration_no'},
            {data: 'contact_person', name: 'contact_person'},
            {data: 'contact_info', name: 'contact_info', orderable: false, searchable: false},
            {data: 'commission_rate', name: 'commission_rate'},
            {data: 'status', name: 'status'},
            {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center'}
        ],
        language: {
            searchPlaceholder: "Search NIC or Name...",
            search: "",
            lengthMenu: "_MENU_ entries"
        },
        pageLength: 10,
        order: [[2, 'asc']],
        responsive: true
    });

    $('.dataTables_filter input').addClass('form-control form-control-sm border-0 bg-light rounded-pill px-3 py-2 ms-0');

    let introducerEditId = null;

    $(document).on('submit', '#draft-form', function(e) {
        e.preventDefault();

        const $form    = $(this);
        const $btn     = $form.find('#submit-btn');
        const origText = $btn.html();

        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.ajax-error').remove();

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');

        let formData = $form.serialize();
        if (!$('#status').is(':checked')) {
            formData += '&status=0';
        }
        if (introducerEditId) {
            formData += '&_method=PUT';
        }

        let ajaxUrl = introducerEditId
            ? '/introducers/' + introducerEditId
            : $form.attr('action');

        $.ajax({
            url: ajaxUrl,
            method: 'POST',
            data: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(response) {
                $('#createIntroducerModal').modal('hide');
                $form[0].reset();
                introducerEditId = null;

                if (window.Swal) {
                    Swal.fire({ icon: 'success', title: 'Saved!', text: response.message, timer: 2000, showConfirmButton: false }).then(function() {
                        window.location.reload();
                    });
                } else {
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
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong. Please try again.' });
                    }
                }
            },
            complete: function() {
                $btn.prop('disabled', false).html(origText);
            }
        });
    });

    $('#createIntroducerModal').on('hidden.bs.modal', function() {
        const $form = $('#draft-form');
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.ajax-error').remove();
        $form[0].reset();
        $('#status').prop('checked', true);
        introducerEditId = null;

        $('#createIntroducerModalLabel').html('<i class="bi bi-person-plus-fill text-primary me-2"></i> Create New Introducer');
        $('#submit-btn').html('<i class="bi bi-save me-2"></i> Save Introducer');
    });

    window.editIntroducer = function(row) {
        introducerEditId = row.id;

        $('#createIntroducerModalLabel').html('<i class="bi bi-pencil-fill text-warning me-2"></i> Edit Introducer');
        $('#submit-btn').html('<i class="bi bi-save me-2"></i> Update Introducer');

        $('#introducer_type').val(row.introducer_type || 'Individual');
        $('#name').val(row.name || '');
        $('#registration_no').val(row.registration_no || '');
        $('#contact_person').val(row.contact_person || '');
        $('#primary_contact').val(row.primary_contact || '');
        $('#secondary_contact').val(row.secondary_contact || '');
        $('#email').val(row.email || '');
        $('#commission_rate').val(row.commission_rate || '');
        $('#address').val(row.address || '');
        $('#bank_details').val(row.bank_details || '');
        $('#remarks').val(row.remarks || '');
        $('#status').prop('checked', row.status == 1);

        $('#createIntroducerModal').modal('show');
    };

    window.deleteIntroducer = function(id) {
        const doDelete = function() {
            $.ajax({
                url: '/introducers/' + id,
                method: 'POST',
                data: { _token: $('meta[name="csrf-token"]').attr('content'), _method: 'DELETE' },
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                success: function(response) {
                    if (window.Swal) {
                        Swal.fire({ icon: 'success', title: 'Deleted!', text: response.message, timer: 2000, showConfirmButton: false }).then(function() {
                            window.location.reload();
                        });
                    } else {
                        window.location.reload();
                    }
                },
                error: function() {
                    if (window.Swal) {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Could not delete the introducer.' });
                    }
                }
            });
        };

        if (window.Swal) {
            Swal.fire({
                icon: 'warning',
                title: 'Delete Introducer?',
                text: 'This action cannot be undone.',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Yes, delete it!'
            }).then(function(result) {
                if (result.isConfirmed) doDelete();
            });
        } else {
            if (confirm('Delete this introducer?')) doDelete();
        }
    };
});
</script>
@endsection
