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
    
    #yards-table_wrapper .dataTables_paginate .paginate_button.active .page-link { background-color: #4f46e5; border-color: #4f46e5; }
    .table thead th { background-color: #f9fafb; color: #374151; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.025em; border-bottom: 1px solid #e5e7eb; }
</style>
@endsection

@section('content')
<div class="px-3 px-md-4 pb-5 pt-4 mt-1">
    <div class="row align-items-center mb-4 mt-2">
        <div class="col-sm-6">
            <h4 class="mb-0 fw-bold text-dark">Vehicle Yards Management</h4>
            <p class="text-muted small mb-0">Quickly create and manage Vehicle Yards.</p>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-12">
            <div class="card card-modern shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="text-uppercase fw-bold text-secondary" style="font-size: 0.85rem;">
                            <i class="bi bi-table me-2"></i> Existing Vehicle Yards
                        </div>
                        <button type="button" class="btn btn-primary-common fw-bold shadow-sm px-3 py-2 rounded-3"
                                data-bs-toggle="modal" data-bs-target="#yardModal">
                            <i class="bi bi-plus-circle-fill me-2"></i> Create Vehicle Yard
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-modern-premium align-middle w-100" id="yards-table">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Yard Name</th>
                                    <th>Contact Person</th>
                                    <th>Contact Info</th>
                                    <th>Location (District/DSD)</th>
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

<!-- Vehicle Yard Modal -->
<div class="modal fade" id="yardModal" tabindex="-1" aria-labelledby="yardModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom px-4">
                <h5 class="modal-title fw-bold" id="yardModalLabel">
                    <i class="bi bi-truck-flatbed text-primary me-2"></i> Add New Vehicle Yard
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="yard-form" action="{{ route('vehicle-yards.store') }}" method="POST">
                    @csrf
                    <div id="method-field"></div>
                    
                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label for="yard_name" class="form-label-modern">Yard Name <span class="text-danger">*</span></label>
                            <input type="text" id="yard_name" name="yard_name" class="form-control" placeholder="Enter Yard Name" required>
                        </div>
                    </div>

                    <h6 class="fw-bold mb-3 mt-4">Contact Information</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="contact_person" class="form-label-modern">Contact Person</label>
                            <input type="text" id="contact_person" name="contact_person" class="form-control" placeholder="Manager Name">
                        </div>
                        <div class="col-md-4">
                            <label for="yard_contact_no" class="form-label-modern">Yard Contact Number</label>
                            <input type="text" id="yard_contact_no" name="yard_contact_no" class="form-control" placeholder="Yard Phone">
                        </div>
                        <div class="col-md-4">
                            <label for="mobile_no" class="form-label-modern">Mobile Number</label>
                            <input type="text" id="mobile_no" name="mobile_no" class="form-control" placeholder="Mobile Phone">
                        </div>
                    </div>

                    <hr class="my-4 text-muted">
                    <h6 class="fw-bold mb-3">Location Details</h6>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="province" class="form-label-modern">Province</label>
                            <input type="text" id="province" name="province" class="form-control" placeholder="Province">
                        </div>
                        <div class="col-md-4">
                            <label for="district" class="form-label-modern">District</label>
                            <input type="text" id="district" name="district" class="form-control" placeholder="District">
                        </div>
                        <div class="col-md-4">
                            <label for="dsd" class="form-label-modern">DSD</label>
                            <input type="text" id="dsd" name="dsd" class="form-control" placeholder="Divisional Secretariat">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label-modern">Full Address</label>
                        <textarea id="address" name="address" class="form-control" rows="2" placeholder="Enter Full Address"></textarea>
                    </div>

                    <div class="mb-4 mt-3 d-flex justify-content-start">
                        <div class="form-check form-switch ps-5">
                            <input class="form-check-input fs-5" type="checkbox" id="status" name="status" value="1" checked>
                            <label class="form-check-label fw-bold text-dark pt-1 ms-2" for="status">Yard is Active</label>
                        </div>
                    </div>

                    <div class="d-flex flex-row gap-2 mt-4">
                        <button type="submit" id="submit-btn" class="btn btn-primary-common w-100 fw-bold py-2 rounded-3">
                            <i class="bi bi-save me-2"></i> Save Yard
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
    const yardsTable = $('#yards-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('vehicle-yards.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'yard_name', name: 'yard_name', className: 'fw-bold text-dark'},
            {data: 'contact_person', name: 'contact_person', render: function(data) {
                return data || 'N/A';
            }},
            {data: 'contact_info', name: 'contact_info'},
            {data: 'district', name: 'district', render: function(data, type, row) {
                return `<div>${data || 'N/A'}</div><small class="text-muted">${row.dsd || ''}</small>`;
            }},
            {data: 'status', name: 'status', className: 'text-center'},
            {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center'}
        ],
        language: {
            searchPlaceholder: "Search Yard Name...",
            search: ""
        },
        pageLength: 10,
        responsive: true
    });

    $('.dataTables_filter input').addClass('form-control form-control-sm border-0 bg-light rounded-pill px-3 py-2 ms-0');

    let editId = null;

    $(document).on('submit', '#yard-form', function(e) {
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
            ? '/vehicle-yards/' + editId
            : $form.attr('action');

        $.ajax({
            url: ajaxUrl,
            method: 'POST',
            data: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(response) {
                $('#yardModal').modal('hide');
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

    $('#yardModal').on('hidden.bs.modal', function() {
        const $form = $('#yard-form');
        $form[0].reset();
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.ajax-error').remove();
        editId = null;
        $('#yardModalLabel').html('<i class="bi bi-truck-flatbed text-primary me-2"></i> Add New Vehicle Yard');
        $('#submit-btn').html('<i class="bi bi-save me-2"></i> Save Yard');
    });

    window.editVehicleYard = function(row) {
        editId = row.id;
        $('#yardModalLabel').html('<i class="bi bi-pencil-fill text-warning me-2"></i> Edit Vehicle Yard');
        $('#submit-btn').html('<i class="bi bi-save me-1"></i> Update Yard');

        $('#yard_name').val(row.yard_name);
        $('#contact_person').val(row.contact_person);
        $('#yard_contact_no').val(row.yard_contact_no);
        $('#mobile_no').val(row.mobile_no);
        $('#province').val(row.province);
        $('#district').val(row.district);
        $('#dsd').val(row.dsd);
        $('#address').val(row.address);
        
        $('#status').prop('checked', !!row.status);

        $('#yardModal').modal('show');
    };

    window.deleteVehicleYard = function(id) {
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
            url: '/vehicle-yards/' + id,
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
