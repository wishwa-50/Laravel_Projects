@extends('layout.admin')

@section('head')
<link href="/css/pages/customer.css" rel="stylesheet" />
{{-- DataTables CSS --}}
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<link href="https://cdn.datatables.net/responsive/2.4.1/css/responsive.bootstrap5.min.css" rel="stylesheet">
{{-- Leaflet CSS --}}
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
<style>
    .card-modern { border: none !important; border-radius: 15px; box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075); }
    .form-label-modern { font-weight: 600; color: #4b5563; margin-bottom: 0.5rem; }
    .btn-primary-common { background-color: #4f46e5; border-color: #4f46e5; color: white; transition: all 0.3s ease; }
    .btn-primary-common:hover { background-color: #4338ca; transform: translateY(-1px); }
    
    /* DataTable Custom Styles */
    #drafts-table_wrapper .dataTables_paginate .paginate_button.active .page-link { background-color: #4f46e5; border-color: #4f46e5; }
    #drafts-table_wrapper .dataTables_length select { border-radius: 8px; border: 1px solid #e5e7eb; padding: 0.25rem 0.5rem; }
    .dataTables_filter { margin-bottom: 20px; }
    .table thead th { background-color: #f9fafb; color: #374151; font-weight: 600; text-transform: uppercase; font-size: 0.75rem; letter-spacing: 0.025em; border-bottom: 1px solid #e5e7eb; }
    
    .btn-soft-indigo {
        background-color: #eef2ff;
        color: #4f46e5;
        border: 1px solid #e0e7ff;
        transition: all 0.2s;
    }
    .btn-soft-indigo:hover {
        background-color: #4f46e5;
        color: white;
    }

    /* Custom DataTables Responsive Toggle Styling */
    table.dataTable.dtr-inline.collapsed > tbody > tr > td.dtr-control:before,
    table.dataTable.dtr-inline.collapsed > tbody > tr > th.dtr-control:before {
        background-color: #28a745 !important; /* Green color from image */
        border: 2px solid #fff !important;
        box-shadow: 0 0 3px rgba(0,0,0,0.2) !important;
        font-family: 'bootstrap-icons' !important;
        content: "\f4ea" !important; /* bi-plus-circle-fill code */
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        border-radius: 50% !important;
        top: 50% !important;
        transform: translateY(-50%) !important;
        font-size: 14px !important;
        width: 20px !important;
        height: 20px !important;
    }

    table.dataTable.dtr-inline.collapsed > tbody > tr.parent > td.dtr-control:before,
    table.dataTable.dtr-inline.collapsed > tbody > tr.parent > th.dtr-control:before {
        background-color: #dc3545 !important; /* Red for minus */
        content: "\f44a" !important; /* bi-dash-circle-fill code */
    }
</style>
@endsection

@section('content')
<div class="px-3 px-md-4 pb-5 pt-4 mt-1">
    <div class="row align-items-center mb-4 mt-2">
        <div class="col-sm-6">
            <h4 class="mb-0 fw-bold text-dark">Supplier Management</h4>
            <p class="text-muted small mb-0">Quickly create and manage suppliers.</p>
        </div>
    </div>

    <div class="row g-4">
        <!-- Draft List Table -->
        <div class="col-12">
            <div class="card card-modern shadow-sm border-0">
                <div class="card-body p-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <div class="text-uppercase fw-bold text-secondary" style="font-size: 0.85rem;">
                            <i class="bi bi-table me-2"></i> Existing Suppliers
                        </div>
                        <button type="button" class="btn btn-primary-common fw-bold shadow-sm px-3 py-2 rounded-3"
                                data-bs-toggle="modal" data-bs-target="#createSupplierModal">
                            <i class="bi bi-person-plus-fill me-2"></i> Create Supplier
                        </button>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover table-modern-premium align-middle w-100" id="drafts-table">
                            <thead class="bg-light">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>NIC / Contact</th>
                                    <th>Coordinates</th>
                                    <th>Address</th>
                                    <th>Contact No</th>
                                    <th>Occupation</th>
                                    <th>Income</th>
                                    <th>Name in Cheque</th>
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

<!-- Create Supplier Modal -->
<div class="modal fade" id="createSupplierModal" tabindex="-1" aria-labelledby="createSupplierModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom px-4">
                <h5 class="modal-title fw-bold" id="createSupplierModalLabel">
                    <i class="bi bi-person-plus-fill text-primary me-2"></i> Create New Supplier
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="draft-form" action="{{ route('suppliers.store') }}" method="POST">
                    @csrf
                    <div id="method-field"></div>
                    <input type="hidden" id="draft_id" name="draft_id">
                    <div class="mb-3">
                        <label for="name" class="form-label-modern">Full Name <span class="text-danger">*</span></label>
                        <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" placeholder="Enter Full Name" value="{{ old('name') }}">
                        @error('name')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="nic" class="form-label-modern">NIC Number</label>
                            <input type="text" id="nic" name="nic" class="form-control @error('nic') is-invalid @enderror" placeholder="Enter NIC (Optional)" value="{{ old('nic') }}">
                            @error('nic')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="contact_no" class="form-label-modern">Contact Number</label>
                            <input type="text" id="contact_no" name="contact_no" class="form-control @error('contact_no') is-invalid @enderror" placeholder="Enter Contact No" value="{{ old('contact_no') }}">
                            @error('contact_no')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="occupation" class="form-label-modern">Occupation</label>
                            <input type="text" id="occupation" name="occupation" class="form-control @error('occupation') is-invalid @enderror" placeholder="Enter Occupation" value="{{ old('occupation') }}">
                            @error('occupation')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="income" class="form-label-modern">Income</label>
                            <input type="text" id="income" name="income" class="form-control @error('income') is-invalid @enderror" placeholder="Enter Income" value="{{ old('income') }}">
                            @error('income')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="name_in_cheque" class="form-label-modern">Name in Cheque</label>
                            <input type="text" id="name_in_cheque" name="name_in_cheque" class="form-control @error('name_in_cheque') is-invalid @enderror" placeholder="Enter Name in Cheque" value="{{ old('name_in_cheque') }}">
                            @error('name_in_cheque')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="longitude" class="form-label-modern">Longitude</label>
                            <input type="number" step="any" id="longitude" name="longitude" class="form-control @error('longitude') is-invalid @enderror" placeholder="Longitude" value="{{ old('longitude') }}">
                            @error('longitude')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                        <div class="col-md-6">
                            <label for="latitude" class="form-label-modern">Latitude</label>
                            <input type="number" step="any" id="latitude" name="latitude" class="form-control @error('latitude') is-invalid @enderror" placeholder="Latitude" value="{{ old('latitude') }}">
                            @error('latitude')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="mb-3 d-flex justify-content-end">
                        <button type="button" class="btn btn-sm btn-soft-indigo fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#mapModal">
                            <i class="bi bi-geo-alt-fill me-1"></i> Get Location From Map
                        </button>
                    </div>
                    <div class="mb-4">
                        <label for="address" class="form-label-modern">Address</label>
                        <textarea id="address" name="address" class="form-control @error('address') is-invalid @enderror" rows="3" placeholder="Enter Temporary Address">{{ old('address') }}</textarea>
                        @error('address')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="d-flex flex-column flex-sm-row gap-2">
                        <button type="submit" id="submit-btn" class="btn btn-primary-common w-100 fw-bold py-2 rounded-3">
                            <i class="bi bi-save me-2"></i> Save Draft
                        </button>
                        <button type="button" id="reset-btn" class="btn btn-light w-100 fw-bold py-2 rounded-3 shadow-sm border" style="display: none;" onclick="window.resetDraftForm()">
                            <i class="bi bi-x-lg me-2"></i> Cancel
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Map Modal -->
<div class="modal fade" id="mapModal" tabindex="-1" aria-labelledby="mapModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom px-4">
                <h5 class="modal-title fw-bold" id="mapModalLabel"><i class="bi bi-geo-alt-fill text-primary me-2"></i> Select Location</h5>
                <button type="button" class="btn btn-sm btn-outline-primary ms-3 shadow-sm rounded-pill px-3 d-flex align-items-center" id="getCurrentLocationBtn">
                    <i class="bi bi-cursor-fill me-1"></i> My Location
                </button>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 position-relative">
                <div id="locationPickerMap" style="height: 400px; width: 100%; border-bottom-left-radius: 0; border-bottom-right-radius: 0;"></div>
                <div class="position-absolute bottom-0 start-0 w-100 p-2 bg-white bg-opacity-75" style="z-index: 1000;">
                    <p class="mb-0 text-center small fw-bold text-dark" id="selectedCoordinatesText">Click on the map to place a pin</p>
                </div>
            </div>
            <div class="modal-footer bg-light px-4 border-top">
                <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-outline-danger shadow-sm ms-auto" id="clearLocationBtn">Clear Pins</button>
                <button type="button" class="btn btn-primary px-4 shadow-sm" id="confirmLocationBtn">Confirm Location</button>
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
{{-- Leaflet JS --}}
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

<script>
$(document).ready(function() {
    const draftsTable = $('#drafts-table').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('suppliers.index') }}",
        columns: [
            {data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false},
            {data: 'name', name: 'name', className: 'fw-bold text-dark'},
            {data: 'nic', name: 'nic', searchable: true},
            {data: 'coordinates', name: 'coordinates', orderable: false, searchable: false},
            {data: 'address', name: 'address'},
            {data: 'contact_no', name: 'contact_no', searchable: true},
            {data: 'occupation', name: 'occupation', searchable: true},
            {data: 'income', name: 'income', searchable: true},
            {data: 'name_in_cheque', name: 'name_in_cheque', searchable: true},
            {data: 'created_at', name: 'created_at', render: function(data) {
                return moment(data).format('YYYY-MM-DD HH:mm');
            }},
            {data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center'}
        ],
        language: {
            searchPlaceholder: "Search NIC or Name...",
            search: "",
            lengthMenu: "_MENU_ entries"
        },
        pageLength: 10,
        order: [[5, 'desc']],
        responsive: true
    });

    // Style the search input
    $('.dataTables_filter input').addClass('form-control form-control-sm border-0 bg-light rounded-pill px-3 py-2 ms-0');

    // ── AJAX form submission for Create / Edit Supplier modal ──────────────────
    let supplierEditId = null; // null = create mode, number = edit mode

    $(document).on('submit', '#draft-form', function(e) {
        e.preventDefault();

        const $form    = $(this);
        const $btn     = $form.find('#submit-btn');
        const origText = $btn.html();

        // Clear previous inline errors
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.ajax-error').remove();

        // Show loading state
        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Saving...');

        // Build data — inject _method=PUT for updates
        let formData = $form.serialize();
        if (supplierEditId) {
            formData += '&_method=PUT';
        }

        let ajaxUrl = supplierEditId
            ? '/suppliers/' + supplierEditId
            : $form.attr('action');

        $.ajax({
            url: ajaxUrl,
            method: 'POST',
            data: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' },
            success: function(response) {
                // Close modal & reset form
                $('#createSupplierModal').modal('hide');
                $form[0].reset();
                supplierEditId = null;

                // Reload DataTable
                draftsTable.ajax.reload(null, false);

                // Show success toast
                if (window.Swal) {
                    Swal.fire({ icon: 'success', title: 'Saved!', text: response.message, timer: 2000, showConfirmButton: false });
                } else {
                    alert(response.message);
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
                    } else {
                        alert('Something went wrong. Please try again.');
                    }
                }
            },
            complete: function() {
                $btn.prop('disabled', false).html(origText);
            }
        });
    });

    // Clear form errors & mode when modal is closed
    $('#createSupplierModal').on('hidden.bs.modal', function() {
        const $form = $('#draft-form');
        $form.find('.is-invalid').removeClass('is-invalid');
        $form.find('.ajax-error').remove();
        $form[0].reset();
        supplierEditId = null;

        // Reset modal title and button back to create mode
        $('#createSupplierModalLabel').html('<i class="bi bi-person-plus-fill text-primary me-2"></i> Create New Supplier');
        $('#submit-btn').html('<i class="bi bi-save me-2"></i> Save Draft');
    });

    // ── Edit supplier: populate modal fields and switch to edit mode ────────
    window.editSupplier = function(row) {
        supplierEditId = row.id;

        // Switch modal title & button label
        $('#createSupplierModalLabel').html('<i class="bi bi-pencil-fill text-warning me-2"></i> Edit Supplier');
        $('#submit-btn').html('<i class="bi bi-save me-2"></i> Update Supplier');

        // Populate all fields
        $('#name').val(row.name || '');
        $('#nic').val(row.nic || '');
        $('#contact_no').val(row.contact_no || '');
        $('#occupation').val(row.occupation || '');
        $('#income').val(row.income || '');
        $('#name_in_cheque').val(row.name_in_cheque || '');
        $('#longitude').val(row.longitude || '');
        $('#latitude').val(row.latitude || '');
        $('#address').val(row.address || '');

        // Open the modal
        $('#createSupplierModal').modal('show');
    };

    // ── Delete supplier with confirmation ───────────────────────────────────
    window.deleteSupplier = function(id) {
        const doDelete = function() {
            $.ajax({
                url: '/suppliers/' + id,
                method: 'POST',
                data: { _token: $('meta[name="csrf-token"]').attr('content'), _method: 'DELETE' },
                headers: { 'X-Requested-With': 'XMLHttpRequest' },
                success: function(response) {
                    draftsTable.ajax.reload(null, false);
                    if (window.Swal) {
                        Swal.fire({ icon: 'success', title: 'Deleted!', text: response.message, timer: 2000, showConfirmButton: false });
                    }
                },
                error: function() {
                    if (window.Swal) {
                        Swal.fire({ icon: 'error', title: 'Error', text: 'Could not delete the supplier.' });
                    }
                }
            });
        };

        if (window.Swal) {
            Swal.fire({
                icon: 'warning',
                title: 'Delete Supplier?',
                text: 'This action cannot be undone.',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                confirmButtonText: 'Yes, delete it!'
            }).then(function(result) {
                if (result.isConfirmed) doDelete();
            });
        } else {
            if (confirm('Delete this supplier?')) doDelete();
        }
    };

    // Make sure map doesn't get messed up if modal loads too fast
    let map = null;
    let currentMarker = null;
    let tempLat = null;
    let tempLng = null;

    $('#mapModal').on('shown.bs.modal', function () {
        // Default to Sri Lanka if no inputs
        let startLat = $('#latitude').val() ? parseFloat($('#latitude').val()) : 7.8731;
        let startLng = $('#longitude').val() ? parseFloat($('#longitude').val()) : 80.7718;

        if (!map) {
            map = L.map('locationPickerMap').setView([startLat, startLng], $('#latitude').val() ? 15 : 7);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(map);

            if ($('#latitude').val() && $('#longitude').val()) {
                currentMarker = L.marker([startLat, startLng]).addTo(map);
                tempLat = startLat;
                tempLng = startLng;
                $('#selectedCoordinatesText').html(`Selected: <b>${tempLat.toFixed(8)}, ${tempLng.toFixed(8)}</b>`);
            }

            map.on('click', function(e) {
                tempLat = e.latlng.lat;
                tempLng = e.latlng.lng;
                
                if (currentMarker) {
                    currentMarker.setLatLng(e.latlng);
                } else {
                    currentMarker = L.marker(e.latlng).addTo(map);
                }
                
                $('#selectedCoordinatesText').html(`Selected: <b class="text-primary">${tempLat.toFixed(8)}, ${tempLng.toFixed(8)}</b>`);
            });
        } else {
            // Invalidate size to prevent map from becoming gray when loaded inside modal
            map.invalidateSize();
            
            if ($('#latitude').val() && $('#longitude').val()) {
                map.setView([startLat, startLng], 15);
                if (currentMarker) {
                    currentMarker.setLatLng([startLat, startLng]);
                } else {
                    currentMarker = L.marker([startLat, startLng]).addTo(map);
                }
                tempLat = startLat;
                tempLng = startLng;
                $('#selectedCoordinatesText').html(`Selected: <b>${tempLat.toFixed(8)}, ${tempLng.toFixed(8)}</b>`);
            }
        }
    });

    $('#confirmLocationBtn').on('click', function() {
        if (tempLat !== null && tempLng !== null) {
            $('#latitude').val(tempLat.toFixed(8));
            $('#longitude').val(tempLng.toFixed(8));
            $('#mapModal').modal('hide');
        } else {
            // Fallback user alert using SweetAlert if possible
            if(window.Swal) {
                Swal.fire({ icon: 'warning', title: 'No Location Selected', text: 'Please click on the map to drop a pin first.'});
            } else {
                alert('Please select a location on the map first.');
            }
        }
    });

    $('#clearLocationBtn').on('click', function() {
        if (currentMarker) {
            map.removeLayer(currentMarker);
            currentMarker = null;
        }
        tempLat = null;
        tempLng = null;
        $('#selectedCoordinatesText').html('Click on the map to place a pin');
    });

    // Get Current Location Logic
    $('#getCurrentLocationBtn').on('click', function() {
        const btn = $(this);
        const originalContent = btn.html();
        
        if (!navigator.geolocation) {
            if(window.Swal) {
                Swal.fire({ icon: 'error', title: 'Not Supported', text: 'Geolocation is not supported by your browser.'});
            } else {
                alert('Geolocation is not supported by your browser');
            }
            return;
        }

        btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Locating...');

        navigator.geolocation.getCurrentPosition(
            function(position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                
                tempLat = lat;
                tempLng = lng;
                
                if (map) {
                    map.setView([lat, lng], 18);
                    
                    if (currentMarker) {
                        currentMarker.setLatLng([lat, lng]);
                    } else {
                        currentMarker = L.marker([lat, lng]).addTo(map);
                    }
                    
                    $('#selectedCoordinatesText').html(`Selected: <b class="text-primary">${tempLat.toFixed(8)}, ${tempLng.toFixed(8)}</b>`);
                }
                
                btn.prop('disabled', false).html(originalContent);
            },
            function(error) {
                console.error('Geolocation error:', error);
                let msg = 'Unable to retrieve your location.';
                if (error.code === 1) { // PERMISSION_DENIED
                    msg = 'Location permission denied. Please enable location access in your browser settings.';
                }
                
                if(window.Swal) {
                    Swal.fire({ icon: 'error', title: 'Location Error', text: msg});
                } else {
                    alert(msg);
                }
                btn.prop('disabled', false).html(originalContent);
            },
            {
                enableHighAccuracy: true,
                timeout: 10000,
                maximumAge: 0
            }
        );
    });
});
</script>
@endsection
