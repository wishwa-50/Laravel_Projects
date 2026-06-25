@extends('layout.admin')

@section('head')
<!-- DataTables -->
<link href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<!-- Flatpickr -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<!-- Filter Styling -->
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.fullscreen/2.4.0/Control.FullScreen.min.css" />
<style>
    #locationMap {
        height: 400px;
        width: 100%;
        margin-bottom: 20px;
        border-radius: 8px;
        border: 1px solid #dee2e6;
        position: relative;
    }

    /* Fix for Leaflet fullscreen button in Bootstrap Modal */
    .leaflet-control-fullscreen {
        z-index: 1000 !important;
    }

    .leaflet-container {
        z-index: 1 !important;
    }

    .leaflet-top,
    .leaflet-bottom {
        z-index: 1000 !important;
    }

    #locationHistoryContent {
        max-height: 400px;
        overflow-y: auto;
        padding-right: 5px;
    }

    /* Custom scrollbar for better look */
    #locationHistoryContent::-webkit-scrollbar {
        width: 6px;
    }

    #locationHistoryContent::-webkit-scrollbar-track {
        background: #f1f1f1;
    }

    #locationHistoryContent::-webkit-scrollbar-thumb {
        background: #ccc;
        border-radius: 3px;
    }

    #locationHistoryContent::-webkit-scrollbar-thumb:hover {
        background: #bbb;
    }

    .select2-container .select2-selection--single {
        height: 38px !important;
        border: 1px solid #ced4da !important;
        border-radius: 0.375rem !important;
        display: flex;
        align-items: center;
    }

    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 36px !important;
    }

    .select2-container--default .select2-selection--single .select2-selection__rendered {
        line-height: 38px !important;
        padding-left: 12px !important;
        color: #495057;
    }
</style>
@endsection

@section('content')
<div class="container-fluid pb-5">
    <!-- Page Header -->
    <div class="row align-items-center mb-4 mt-3">
        <div class="col-12">
            <div class="page-title-box d-flex align-items-center justify-content-between">
                <div>
                    <h4 class="page-title mb-1 fw-bold fs-3 text-dark">Lead Activity Logs</h4>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb m-0 small text-muted">
                            <li class="breadcrumb-item"><a href="/" class="text-decoration-none text-muted">Dashboard</a></li>
                            <li class="breadcrumb-item"><a href="{{ route('leads.verifiedList') }}" class="text-decoration-none text-muted">Leads</a></li>
                            <li class="breadcrumb-item active text-primary" aria-current="page">Activity Logs</li>
                        </ol>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Modern Styles -->
    <style>
        .card-modern {
            border: none;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.05);
            background: #fff;
            overflow: hidden;
            transition: all 0.2s;
        }

        /* Table Styling */
        .table-modern thead th {
            background-color: #f8f9fa;
            color: #6c757d;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            border-bottom: 2px solid #edf2f9;
            padding: 1rem 0.75rem;
        }

        .table-modern tbody td {
            padding: 1rem 0.75rem;
            vertical-align: middle;
            border-bottom: 1px solid #edf2f9;
            color: #495057;
            font-size: 0.9rem;
        }

        .table-modern tbody tr:last-child td {
            border-bottom: none;
        }

        div.dataTables_wrapper div.dataTables_filter input {
            margin-left: 0.5em;
            display: inline-block;
            width: auto;
            min-height: calc(1.5em + .5rem + 2px);
            padding: .25rem .5rem;
            font-size: .875rem;
            border-radius: .2rem;
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #ced4da;
        }
    </style>

    <!-- Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card card-modern">
                <div class="card-body">
                    <form id="filter-form" class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label for="start_date" class="form-label text-muted small fw-bold text-uppercase">Start Date</label>
                            <input type="text" class="form-control bg-light border-0 flatpickr-input" id="start_date" name="start_date" placeholder="Select Date">
                        </div>
                        <div class="col-md-3">
                            <label for="end_date" class="form-label text-muted small fw-bold text-uppercase">End Date</label>
                            <input type="text" class="form-control bg-light border-0 flatpickr-input" id="end_date" name="end_date" placeholder="Select Date">
                        </div>
                        {{--<div class="col-md-2">
                            <label for="action_filter" class="form-label text-muted small fw-bold text-uppercase">Action</label>
                            <select class="form-select bg-light border-0 select2-filter" id="action_filter" name="action">
                                <option value="all">All Actions</option>
                                @foreach($actions as $action)
                                <option value="{{ $action }}">{{ ucfirst(str_replace('_', ' ', $action)) }}</option>
                        @endforeach
                        </select>
                </div>--}}
                <div class="col-md-2">
                    <label for="user_filter" class="form-label text-muted small fw-bold text-uppercase">User</label>
                    <select class="form-select bg-light border-0 select2-filter" id="user_filter" name="user_id">
                        <option value="all">All Users</option>
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->Full_Name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="button" class="btn btn-primary w-100" id="btn-filter"><i class="bi bi-funnel-fill me-1"></i> Filter</button>
                    <button type="button" class="btn btn-light w-100 border" id="btn-reset"><i class="bi bi-arrow-counterclockwise me-1"></i> Reset</button>
                </div>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-12">
        <div class="card card-modern">
            <div class="card-body p-0">
                <div class="table-responsive p-3">
                    <table id="activity-logs-table" class="table table-modern table-borderless dt-responsive nowrap w-100">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Collector Name</th>
                                <th>Date</th>
                                <th>Start Reading Value</th>
                                <th>Start Photo</th>
                                <th>Start Upload Time</th>
                                <th>End Reading Value</th>
                                <th>End Photo</th>
                                <th>End Upload Time</th>
                                <th>Verified Status</th>
                                <th>Verified User</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>Action</th>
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

<!-- Activity Details Modal -->
<div class="modal fade" id="activityDetailsModal" tabindex="-1" aria-labelledby="activityDetailsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold" id="activityDetailsModalLabel">Activity Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4" id="activityDetailsModalBody">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer border-top-0 pt-0">
                <button type="button" class="btn btn-secondary rounded-pill px-4" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Flatpickr JS -->
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Leaflet JS -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.fullscreen/2.4.0/Control.FullScreen.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet-polylinedecorator/1.1.0/leaflet.polylineDecorator.min.js" integrity="sha512-2oK40N5b+8g4Fhp1rfdtmNaroXsh7tFN4OY6++9lB/Hb+uLQWmn0SSAXvnQfbn8BP8qtpri2YQLaFGpyzKUHow==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>
<script>
    var map = null;
    var polyline = null;
    var decorator = null;
    var markers = [];
    $(function() {
        // Initialize Flatpickr
        $(".flatpickr-input").flatpickr({
            dateFormat: "Y-m-d",
            allowInput: true
        });

        // Initialize Select2
        $('.select2-filter').select2({
            width: '100%',
            placeholder: "Select an option",
            allowClear: true
        });

        var table = $('#activity-logs-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('collecectorInspect.odometerRecordsData') }}",
                data: function(d) {
                    d.start_date = $('#start_date').val();
                    d.end_date = $('#end_date').val();
                    d.action = $('#action_filter').val();
                    d.user_id = $('#user_filter').val();
                }
            },
            columns: [{
                data: 'id',
                name: 'id'
            }, {
                data: 'collector_name',
                name: 'collector_name',
            }, {
                data: 'date',
                name: 'Date',
                render: function(data, type, row) {
                    if (data) {
                        return data.split('T')[0];
                    }
                    return '-';
                }
            }, {
                data: 'start_reading_value',
                name: 'Start Reading Value',
            }, {
                data: 'start_photo',
                name: 'Start Photo',
                render: function(data, type, row) {
                    if (data) {
                        var url = "https://asipiyamicrofinanceold.local/" + data;
                        return '<a href="javascript:void(0)" onclick="viewImage(\'' + url + '\')"><img src="' + url + '" width="50" height="50" class="img-thumbnail" /></a>';
                    }
                    return '';
                }
            }, {
                data: 'start_upload_time',
                name: 'Start Upload Time',
            }, {
                data: 'end_reading_value',
                name: 'End Reading Value',
            }, {
                data: 'end_photo',
                name: 'End Photo',
                render: function(data, type, row) {
                    if (data) {
                        var url = "https://asipiyamicrofinanceold.local/" + data;
                        return '<a href="javascript:void(0)" onclick="viewImage(\'' + url + '\')"><img src="' + url + '" width="50" height="50" class="img-thumbnail" /></a>';
                    }
                    return '';
                }
            }, {
                data: 'end_upload_time',
                name: 'End Upload Time',
            }, {
                data: 'verified_status',
                name: 'Verified Status',
            }, {
                data: 'verified_user_id',
                name: 'Verified User',
            }, {
                data: 'created_at',
                name: 'Created At',
                render: function(data, type, row) {
                    if (data) {
                        var dt = new Date(data);
                        return dt.getFullYear() + '-' +
                            ('0' + (dt.getMonth() + 1)).slice(-2) + '-' +
                            ('0' + dt.getDate()).slice(-2) + ' ' +
                            ('0' + dt.getHours()).slice(-2) + ':' +
                            ('0' + dt.getMinutes()).slice(-2);
                    }
                    return '-';
                }
            }, {
                data: 'updated_at',
                name: 'Updated At',
                render: function(data, type, row) {
                    if (data) {
                        var dt = new Date(data);
                        return dt.getFullYear() + '-' +
                            ('0' + (dt.getMonth() + 1)).slice(-2) + '-' +
                            ('0' + dt.getDate()).slice(-2) + ' ' +
                            ('0' + dt.getHours()).slice(-2) + ':' +
                            ('0' + dt.getMinutes()).slice(-2);
                    }
                    return '-';
                }
            }, {
                data: 'action',
                name: 'Action',
            }, ],
            order: [
                [1, 'desc'] // Order by Date
            ],
            language: {
                searchPlaceholder: "Search activities...",
                search: "",
                lengthMenu: "Show _MENU_ entries"
            },
            dom: "<'row mb-3'<'col-sm-12 col-md-6 d-flex align-items-center'B><'col-sm-12 col-md-6'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
            initComplete: function() {
                $('.dt-buttons .btn').addClass('btn btn-light btn-sm border');
            },
            drawCallback: function() {
                var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
                var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
                    return new bootstrap.Tooltip(tooltipTriggerEl)
                })
            }
        });

        $('#btn-filter').click(function() {
            table.draw();
        });

        $('#btn-reset').click(function() {
            $('#filter-form')[0].reset();
            table.draw();
        });
    });

    function viewImage(url) {
        Swal.fire({
            imageUrl: url,
            imageAlt: 'Odometer Reading',
            showCloseButton: true,
            showConfirmButton: false,
            width: '700px',
            padding: '1em',
            background: '#fff',
            backdrop: `
                rgba(0,0,0,0.4)
                left top
                no-repeat
            `
        });
    }

    function verifyLeadRecord(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You want to verify this lead record!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#198754',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, verify it!',
            showLoaderOnConfirm: true,
            preConfirm: () => {
                return $.ajax({
                    url: "/collectors/verify-lead/" + id,
                    type: "POST",
                    data: {
                        _token: '{{ csrf_token() }}'
                    }
                }).catch(error => {
                    Swal.showValidationMessage(
                        `Request failed: ${error.responseJSON.message || error.statusText}`
                    )
                });
            },
            allowOutsideClick: () => !Swal.isLoading()
        }).then((result) => {
            if (result.isConfirmed) {
                if (result.value.success) {
                    Swal.fire(
                        'Verified!',
                        result.value.message,
                        'success'
                    );
                    $('#activity-logs-table').DataTable().ajax.reload();
                } else {
                    Swal.fire(
                        'Failed!',
                        result.value.message,
                        'error'
                    );
                }
            }
        });
    }


    // Comments Functionality
    function loadComments(id) {
        const modal = new bootstrap.Modal(document.getElementById('commentsModal'));
        modal.show();

        $('#param_lead_id').val(id);
        fetchComments(id);
    }

    function loadLeadVerification(id) {
        const modal = new bootstrap.Modal(document.getElementById('locationHistoryModal'));
        modal.show();

        const contentDiv = document.getElementById('locationHistoryContent');
        contentDiv.innerHTML = '<div class="text-center py-3"><div class="spinner-border text-primary spinner-border-sm"></div></div>';

        // Reset map container if needed or show loading
        if (map) {
            map.remove();
            map = null;
        }
        document.getElementById('locationMap').innerHTML = '<div class="d-flex justify-content-center align-items-center h-100 bg-light text-muted">Loading Map...</div>';

        // Fix for map resizing when modal opens
        document.getElementById('locationHistoryModal').addEventListener('shown.bs.modal', function() {
            if (map) {
                map.invalidateSize();
            }
        }, {
            once: true
        });

        $.ajax({
            url: "/collectors/odometer-records/" + id + "/locations",
            type: "GET",
            success: function(response) {
                // Render Table
                if (response.success) {
                    let latLngs = [];
                    let html = '<div class="table-responsive"><table class="table table-sm table-striped table-hover"><thead><tr><th>Captured At</th><th>Latitude</th><th>Longitude</th><th>Accuracy</th><th>Speed</th></tr></thead><tbody>';

                    if (response.locations.length > 0) {
                        response.locations.forEach(loc => {
                            // Format date
                            let date = new Date(loc.captured_at);
                            let formattedDate = date.getFullYear() + '-' +
                                ('0' + (date.getMonth() + 1)).slice(-2) + '-' +
                                ('0' + date.getDate()).slice(-2) + ' ' +
                                ('0' + date.getHours()).slice(-2) + ':' +
                                ('0' + date.getMinutes()).slice(-2) + ':' +
                                ('0' + date.getSeconds()).slice(-2);

                            html += `<tr>
                                <td>${formattedDate}</td>
                                <td>${loc.latitude}</td>
                                <td>${loc.longitude}</td>
                                <td>${loc.accuracy || '-'}</td>
                                <td>${loc.speed || '-'}</td>
                            </tr>`;

                            if (loc.latitude && loc.longitude) {
                                latLngs.push({
                                    latLng: [loc.latitude, loc.longitude],
                                    time: loc.captured_at
                                });
                            }
                        });

                        // Initialize Map
                        initializeMap(latLngs);

                    } else {
                        html += '<tr><td colspan="5" class="text-center">No locations found for this date.</td></tr>';
                        document.getElementById('locationMap').innerHTML = '<div class="d-flex justify-content-center align-items-center h-100 bg-light text-muted">No location data available for map.</div>';
                    }
                    html += '</tbody></table></div>';
                    contentDiv.innerHTML = html;
                } else {
                    contentDiv.innerHTML = '<p class="text-danger text-center">' + (response.message || 'Failed to load locations.') + '</p>';
                    document.getElementById('locationMap').innerHTML = '';
                }
            },
            error: function() {
                contentDiv.innerHTML = '<p class="text-danger text-center">Error loading locations.</p>';
                document.getElementById('locationMap').innerHTML = '';
            }
        });
    }

    function initializeMap(latLngs) {
        // Clear previous map instance if exists (though we removed it at start)
        if (map) {
            map.remove();
            map = null;
        }

        if (latLngs.length === 0) return;

        // Create map with fullscreen control and zoom constraints
        map = L.map('locationMap', {
            fullscreenControl: true,
            minZoom: 7,
            maxZoom: 19
        });

        // Set bounds for Sri Lanka to keep it visible
        var sriLankaBounds = [
            [5.9175, 79.6521], // Southwest
            [9.8167, 81.8916] // Northeast
        ];
        map.setMaxBounds(sriLankaBounds);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        // Create polyline
        // Filter out valid points for polyline
        var validLatLngs = latLngs.map(function(item) {
            return item.latLng;
        });

        polyline = L.polyline(validLatLngs, {
            color: 'blue',
            weight: 3
        }).addTo(map);

        // Add markers with tooltips for each point
        latLngs.forEach(function(item, index) {
            // console.log('location point data', item);
            // Add a small circle marker for each point
            var circle = L.circleMarker(item.latLng, {
                radius: 4,
                fillColor: "#fff",
                color: "#3388ff",
                weight: 1,
                opacity: 1,
                fillOpacity: 1
            }).addTo(map);

            // format time for tooltip
            var date = new Date(item.time);
            var timeString = ('0' + date.getHours()).slice(-2) + ':' +
                ('0' + date.getMinutes()).slice(-2) + ':' +
                ('0' + date.getSeconds()).slice(-2);

            circle.bindTooltip("Time: " + timeString, {
                permanent: false,
                direction: 'top'
            });
        });

        // Add arrowheads
        try {
            if (typeof L.polylineDecorator === 'function') {
                // Ensure we are accessing the symbol correctly (some builds use L.Symbol, others L.Symbol.arrowHead)
                var arrow = L.Symbol.arrowHead({
                    pixelSize: 15,
                    pathOptions: {
                        fillOpacity: 1,
                        weight: 0,
                        color: '#3388ff' // ✨ Added a color to ensure it's visible!
                    }
                });

                decorator = L.polylineDecorator(polyline, {
                    patterns: [{
                        offset: 25,
                        repeat: 75,
                        symbol: arrow
                    }]
                }).addTo(map);
            } else {
                console.error("Leaflet Polyline Decorator plugin not detected on the page.");
            }
        } catch (e) {
            console.warn("Arrowheads could not be added:", e);
            // Fallback: Add small circle markers to show points (optional, but requested "sure icon")
            latLngs.forEach(function(item, index) {
                // Skip start and end as they have main markers
                if (index > 0 && index < latLngs.length - 1) {
                    L.circleMarker(item.latLng, {
                        radius: 4,
                        fillColor: "#3388ff",
                        color: "#000",
                        weight: 1,
                        opacity: 1,
                        fillOpacity: 0.8
                    }).addTo(map);
                }
            });
        }

        // Add start and end markers
        // Add start and end markers
        L.marker(latLngs[0].latLng).addTo(map).bindPopup("Start");
        L.marker(latLngs[latLngs.length - 1].latLng).addTo(map).bindPopup("End");

        // Fit bounds with padding and a maximum zoom level for a close look
        map.fitBounds(polyline.getBounds(), {
            padding: [50, 50],
            maxZoom: 16
        });
    }

    function fetchComments(id) {
        const commentList = document.getElementById('commentList');
        commentList.innerHTML = '<div class="text-center py-3"><div class="spinner-border text-primary spinner-border-sm"></div></div>';

        $.ajax({
            url: "/collectors/odometer-records/" + id + "/comments",
            type: "GET",
            success: function(response) {
                if (response.success) {
                    commentList.innerHTML = response.html;
                } else {
                    commentList.innerHTML = '<p class="text-danger text-center">Failed to load comments.</p>';
                }
            },
            error: function() {
                commentList.innerHTML = '<p class="text-danger text-center">Error loading comments.</p>';
            }
        });
    }

    $(function() {
        $('#commentForm').submit(function(e) {
            e.preventDefault();

            const id = $('#param_lead_id').val();
            const comment = $('#newComment').val();
            const btn = $(this).find('button[type="submit"]');

            if (!comment.trim()) return;

            btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm"></span> Sending...');

            $.ajax({
                url: "/collectors/odometer-records/" + id + "/comments",
                type: "POST",
                data: {
                    _token: '{{ csrf_token() }}',
                    comment: comment
                },
                success: function(response) {
                    if (response.success) {
                        $('#newComment').val('');
                        fetchComments(id);
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                error: function() {
                    Swal.fire('Error', 'Failed to add comment', 'error');
                },
                complete: function() {
                    btn.prop('disabled', false).text('Add Comment');
                }
            });
        });
    });
</script>

<!-- Comments Modal -->
<div class="modal fade" id="commentsModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">Odometer Comments</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="commentList" class="mb-4" style="max-height: 300px; overflow-y: auto;">
                    <!-- Comments will load here -->
                </div>

                <form id="commentForm">
                    <input type="hidden" id="param_lead_id">
                    <div class="mb-3">
                        <textarea class="form-control" id="newComment" rows="3" placeholder="Write a comment..." required></textarea>
                    </div>
                    <button type="submit" class="btn btn-primary w-100 rounded-pill">Add Comment</button>
                </form>
            </div>
        </div>
    </div>
</div>

</div>

<!-- Location History Modal -->
<div class="modal fade" id="locationHistoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold">User Location History</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div id="locationMap"></div>
                <div id="locationHistoryContent">
                    <!-- Content will be loaded here -->
                </div>
            </div>
        </div>
    </div>
</div>

@endsection