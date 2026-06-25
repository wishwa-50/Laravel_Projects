@extends('layout.admin')

@section('head')
<link href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<link href="https://cdn.datatables.net/buttons/2.3.6/css/buttons.bootstrap5.min.css" rel="stylesheet">
<!-- Select2 CSS -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
<link href="/css/pages/customer.css" rel="stylesheet" />
<link href="/css/pages/field-structure.css" rel="stylesheet" />
<style>
    .select2-container--open {
        z-index: 9999999 !important;
    }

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

    /* Select2 Invalid State Support */
    .form-select.is-invalid+.select2 .select2-selection {
        border-color: #dc3545;
        padding-right: 2.25rem;
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5zM6 8.2a.3.3 0 000 .6.3.3 0 000-.6z'/%3e%3c/svg%3e");
        background-repeat: no-repeat;
        background-position: right calc(0.375em + 0.1875rem) center;
        background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
    }

    .form-select.is-invalid+.select2 .select2-selection:focus {
        border-color: #dc3545;
        box-shadow: 0 0 0 0.25rem rgba(220, 53, 69, 0.25);
    }

    .form-label-modern {
        text-transform: uppercase;
        font-size: 0.65rem;
        font-weight: 700;
        color: #6b7280;
        letter-spacing: 0.5px;
        margin-bottom: 0.3rem;
    }

    .form-control,
    .form-select {
        border: 1px solid #e5e7eb;
        border-radius: 0.375rem;
        padding: 0.5rem 0.75rem;
        font-size: 0.85rem;
        color: #374151;
        background-color: #ffffff;
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: #6366f1;
        box-shadow: 0 0 0 0.15rem rgba(99, 102, 241, 0.25);
    }

    .card-modern {
        background: #ffffff;
        border-radius: 0.75rem;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.03);
        border: 1px solid #f3f4f6 !important;
    }

    .section-header {
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    .section-header i {
        color: #6366f1;
        font-size: 1.1rem;
    }
</style>
<!-- Image Compression Library -->
<script type="text/javascript"
    src="https://cdn.jsdelivr.net/npm/browser-image-compression@2.0.1/dist/browser-image-compression.js"></script>

<!-- FFmpeg WASM for Video Compression -->
<script src="https://cdn.jsdelivr.net/npm/@ffmpeg/ffmpeg@0.12.10/dist/umd/ffmpeg.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@ffmpeg/util@0.12.1/dist/umd/index.js"></script>

<!-- Leaflet CSS & JS -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.css"
    integrity="sha512-Zcn6bjR/8RZbLEpLIeOwNtzREBAJnUKESxces60Mpoj+2okopSAcSUIUOseddDm0cxnGQzxIR7vJgsLZbdLE3w=="
    crossorigin="anonymous" referrerpolicy="no-referrer" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet/1.9.4/leaflet.js"
    integrity="sha512-BwHfrr4c9kmRkLw6iXFdzcdWV/PGkVgiIyIWLLlTSXzWQzxuSg4DiQUCpauz/EWjgk5TYQqX/kvn9pG1NpYfqg=="
    crossorigin="anonymous" referrerpolicy="no-referrer"></script>
@endsection

@section('content')
<div class="container-fluid mt-5 pt-4">
    <div class="row align-items-center mb-4">
        <div class="col-md-6">
            <h4 class="mb-1 fw-bold text-dark">Product List</h4>
            <p class="text-muted mb-0 small">Manage your microfinance products</p>
        </div>
        <div class="col-md-6 text-md-end mt-3 mt-md-0">
            <a href="{{ route('leads.create') }}" class="btn btn-primary-common px-5 rounded-pill shadow-sm fw-bold">
                <i class="bi bi-plus-lg me-2"></i> Create Product
            </a>
        </div>
    </div>

    <div class="card border-0 shadow-sm rounded-4 mb-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table id="product-table" data-table-type="approvals"
                    class="table table-hover table-modern align-middle w-100 text-nowrap"
                    style="--bs-table-border-color: #f1f5f9;">
                    <thead class="bg-light text-muted" style="border-bottom: 1px solid #e2e8f0;">
                        <tr class="text-uppercase small fw-bold">
                            <th class="py-3">ID</th>
                            <th class="py-3">Name with initials</th>
                            <th class="py-3">Contact No 1</th>
                            <th>Created At</th>
                        
                            <th class="py-3">Route</th>
                            <th class="py-3">Lead Officer</th>
                            <th class="py-3 text-center">Status</th>
                            <th class="text-end py-3">ACTIONS</th>
                        </tr>
                    </thead>
                    <tbody></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@include('pages.leads.view_lead_modal')


<!-- Fullscreen Media Modal -->
<div class="modal fade" id="fullscreenMediaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen modal-dialog-centered">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-header border-0 position-absolute w-100 z-3" style="top:0; p-0; right:0; padding: 1.5rem; pointer-events: none;">
                <button type="button" class="btn-close btn-close-white ms-auto shadow-sm"
                    style="opacity: 0.8; font-size: 1.25rem; pointer-events: auto;"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex justify-content-center align-items-center p-0" id="fullscreen-media-container"
                style="background: rgba(0,0,0,0.95);">
                <!-- Media will be injected here -->
            </div>
        </div>
    </div>
</div>

<!-- Assign Route/Collector Modal -->
<div class="modal fade" id="assignRouteModal" tabindex="-1" aria-labelledby="assignRouteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-sm rounded-4">
            <div class="modal-header border-bottom px-4 py-3 bg-light rounded-top-4">
                <h5 class="modal-title fw-bold text-dark" id="assignRouteModalLabel">
                    <i class="bi bi-person-lines-fill text-success me-2"></i>Assign Route & Collector
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form id="assignRouteForm">
                    <input type="hidden" id="assign_lead_id" name="lead_id">

                    <div class="mb-3">
                        <label class="form-label form-label-modern">Lead Information</label>
                        <input type="text" class="form-control" id="assign_lead_info" disabled readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label form-label-modern">Assign Route <span class="text-danger">*</span></label>
                        <select class="form-select" id="assign_route_id" name="route_id" required>
                            <option value="">Select Route</option>
                        </select>
                    </div>

                    <div class="mb-4">
                        <label class="form-label form-label-modern">Assign Collector <span class="text-danger">*</span></label>
                        <select class="form-select" id="assign_collector_id" name="collector_id" required>
                            <option value="">Select Collector</option>
                        </select>
                    </div>
                </form>
            </div>
            <div class="modal-footer bg-light px-4 py-3 rounded-bottom-4 border-top">
                <button type="button" class="btn btn-light border px-4 rounded-pill fw-bold" data-bs-dismiss="modal">Cancel</button>
                <button type="button" class="btn btn-success px-4 rounded-pill fw-bold" id="btnSaveAssignRoute">
                    <i class="bi bi-save me-1"></i> Save Assignment
                </button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('script')
<script>
    window.routes = {
        customerFormData: "{{ route('leads.form-data') }}",
        getDocumentTypes: "{{ route('leads.get-document-types') }}",
        getLeadData: "{{ route('leads.data', ':id') }}",
        updateLeadStatus: "{{ route('leads.updateStatus') }}"
    };
    // --- Fix Select2 in Edit Modal ---
    function initEditModalSelect2() {
        // Postal Address
        $('#postal_province').select2({
            placeholder: "Select Province",
            allowClear: true,
            dropdownParent: $('#editLeadModal'),
            width: '100%'
        });
        $('#postal_city').select2({
            placeholder: "Select City / Town",
            allowClear: true,
            dropdownParent: $('#editLeadModal'),
            width: '100%',
            ajax: {
                url: "/sl-locations/cities",
                dataType: "json",
                delay: 200,
                data: function(params) {
                    return {
                        province_id: $("#postal_province").val(),
                        q: params.term || "",
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.cities || [],
                    };
                },
            },
        });
        $('#postal_province').off('change.editModal').on('change.editModal', function() {
            $('#postal_city').val(null).trigger("change");
        });

        // Business Address (Lead Level)
        $('#bus_province').select2({
            placeholder: "Select Province",
            allowClear: true,
            dropdownParent: $('#editLeadModal'),
            width: '100%'
        });
        $('#bus_city').select2({
            placeholder: "Select City / Town",
            allowClear: true,
            dropdownParent: $('#editLeadModal'),
            width: '100%',
            ajax: {
                url: "/sl-locations/cities",
                dataType: "json",
                delay: 200,
                data: function(params) {
                    return {
                        province_id: $("#bus_province").val(),
                        q: params.term || "",
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.cities || [],
                    };
                },
            },
        });
        $('#bus_province').off('change.editModal').on('change.editModal', function() {
            $('#bus_city').val(null).trigger("change");
        });

        // Occupation Edit Modal Address (Individual Engagement)
        $('#edit_bus_province').select2({
            placeholder: "Select Province",
            allowClear: true,
            dropdownParent: $('#occupationEditModal'),
            width: '100%'
        });
        $('#edit_bus_city').select2({
            placeholder: "Select City / Town",
            allowClear: true,
            dropdownParent: $('#occupationEditModal'),
            width: '100%',
            ajax: {
                url: "/sl-locations/cities",
                dataType: "json",
                delay: 200,
                data: function(params) {
                    return {
                        province_id: $("#edit_bus_province").val(),
                        q: params.term || "",
                    };
                },
                processResults: function(data) {
                    return {
                        results: data.cities || [],
                    };
                },
            },
        });
        $('#edit_bus_province').off('change.editModal').on('change.editModal', function() {
            $('#edit_bus_city').val(null).trigger("change");
        });

        // Bank selection with AJAX
        $('#edit_modal_bank_name').select2({
            placeholder: 'Select Bank',
            allowClear: true,
            dropdownParent: $('#editLeadModal'),
            width: '100%',
            ajax: {
                url: '/lk-live/banks',
                dataType: 'json',
                delay: 250,
                data: (params) => ({
                    q: params.term || ""
                }),
                processResults: (data) => ({
                    results: (data.results || []).map((item) => ({
                        id: item.id,
                        text: item.text
                    })),
                }),
                cache: true
            }
        }).off('select2:select').on('select2:select', function(e) {
            const code = e.params.data.id || '';
            $('#edit_modal_branch').prop('disabled', false).val(null).trigger('change').select2({
                dropdownParent: $('#editLeadModal'),
                placeholder: 'Select Branch',
                allowClear: true,
                width: '100%',
                ajax: {
                    url: `/lk-live/banks/${code}/branches`,
                    dataType: 'json',
                    delay: 250,
                    data: (params) => ({
                        q: params.term || ""
                    }),
                    processResults: (data) => ({
                        results: (data.results || []).map((item) => ({
                            id: item.branch_code,
                            text: `${item.branch_name} (${item.branch_code})`,
                            branch_name: item.branch_name,
                            branch_code: item.branch_code
                        })),
                    }),
                    cache: true
                }
            }).off('select2:select').on('select2:select', function(ev) {
                const item = ev.params.data;
                $('#edit_modal_branch_name').val(item.branch_name);
            });
        }).off('select2:clear').on('select2:clear', function() {
            $('#edit_modal_branch').val(null).trigger("change").prop("disabled", true).empty();
            $('#edit_modal_branch_name').val("");
        });
    }

    // Listener for Add Occupation Button in Edit Modal
    $(document).on('click', '#addOccupationBtnEditModal', function(e) {
        e.preventDefault();
        e.stopImmediatePropagation(); // Stop customer.js

        const type = $("#occu_type").val();
        const designation = $("#occu_designation").val() || "";
        const br_no = $("#occu_br_no").val() || "";
        const income = $("#occu_income").val() || "0.00";
        const from = $("#occu_from").val() || "";
        const to = $("#occu_to").val() || "Present";
        const categoryId = $("#business_category_id").val() || "";
        // const categoryText = $("#business_category_id option:selected").text().replace("Select Category", "").trim();
        const provinceId = $("#bus_province").val() || "";
        const cityId = $("#bus_city").val() || "";
        const address = $("#bus_address_line_1").val() || "";
        const contact = $("#occu_contact_no").val() || "";
        const email = $("#occu_email").val() || "";
        const lat = $("#bus_latitude").val() || "";
        const lng = $("#bus_longitude").val() || "";
        const startedYear = $("#occu_business_started_year").val() || "";
        const ownsBank = $("#occu_owns_bank_account").is(":checked") ? 1 : 0;

        if (type === "Job" && designation === "") {
            Swal.fire("Warning", "Designation is required for Jobs.", "warning");
            return;
        }
        if (from === "") {
            Swal.fire("Warning", "Start Date is required.", "warning");
            return;
        }

        const index = new Date().getTime();
        const incomeStr = parseFloat(income || 0).toLocaleString('en-US', {
            minimumFractionDigits: 2
        });
        const brText = br_no ? `<small class="text-muted d-block">BR: ${br_no}</small>` : '';
        const ownsBankChecked = ownsBank == 1 ? 'checked' : '';
        const ownsBankCheckbox = `
                                                                                                                                                                                                                                <div class="form-check mt-2">
                                                                                                                                                                                                                                    <input class="form-check-input owns-bank-checkbox" type="checkbox" name="occupations[${index}][owns_bank_account]" value="1" ${ownsBankChecked} id="bank_chk_${index}">
                                                                                                                                                                                                                                    <label class="form-check-label small text-muted" for="bank_chk_${index}">Owns Bank A/C</label>
                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                            `;

        const hiddenFields = `
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][type]" value="${type}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][br_no]" value="${br_no}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][business_address_01]" value="${address}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][city]" value="${cityId}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][province]" value="${provinceId}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][business_category_id]" value="${categoryId}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][latitude]" value="${lat}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][longitude]" value="${lng}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][contact_no]" value="${contact}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][email]" value="${email}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][business_started_year]" value="${startedYear}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][designation]" value="${designation}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][monthly_salary_income]" value="${income}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][from_date]" value="${from}">
                                                                                                                                                                                                                                <input type="hidden" name="occupations[${index}][to_date]" value="${to}">
                                                                                                                                                                                                                            `;

        const tr = `
                                                                                                                                                                                                                                <tr data-index="${index}">
                                                                                                                                                                                                                                    <td class="ps-3">
                                                                                                                                                                                                                                        <span class="badge bg-white shadow-sm text-primary border px-3 py-2 rounded-pill">${type}</span>
                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                        <div class="fw-bold text-dark">${designation}</div>
                                                                                                                                                                                                                                        ${brText}
                                                                                                                                                                                                                                        ${ownsBankCheckbox}
                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                    <td class="text-end fw-bold text-primary">
                                                                                                                                                                                                                                        Rs. ${incomeStr}
                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                        <span class="text-muted small">${from}</span> <i class="bi bi-arrow-right mx-1 small opacity-50"></i> <span class="text-muted small">${to}</span>
                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                    <td class="text-center pe-3">
                                                                                                                                                                                                                                        ${hiddenFields}
                                                                                                                                                                                                                                        <button type="button" class="btn btn-icon btn-sm btn-light-warning js-edit-occupation rounded-circle me-1" data-index="${index}"><i class="bi bi-pencil-square"></i></button>
                                                                                                                                                                                                                                        <button type="button" class="btn btn-icon btn-light-danger remove-occu-btn rounded-circle"><i class="bi bi-trash"></i></button>
                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                </tr>
                                                                                                                                                                                                                            `;

        $('#occupation_table tbody').append(tr);

        // Clear inputs
        $("#occu_designation, #occu_br_no, #bus_address_line_1, #bus_latitude, #bus_longitude, #occu_income, #occu_contact_no, #occu_email, #occu_business_started_year").val("");
        $("#bus_province, #bus_city").val("").trigger('change');
        $("#occu_owns_bank_account").prop("checked", false);
    });

    $(document).on('click', '#occupation_table .remove-occu-btn', function() {
        $(this).closest('tr').remove();
    });

    // Initialize Select2 when Lead Edit Modal is shown
    $(document).on('shown.bs.modal', '#editLeadModal', function() {
        initEditModalSelect2();
    });
</script>
@vite(['resources/js/common.js', 'resources/js/customer.js'])
<script>
    $(document).ready(function() {
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content'),
                'Accept': 'application/json'
            }
        });

        // Lead Status Update
        $(document).on('click', '.js-update-lead-status', function() {
            let btn = $(this);
            let id = btn.data('id');
            let status = btn.data('status');
            let btnText = btn.find('.btn-text').text().trim();
            let currentStatus = btn.data('current-status') || 'Unknown';
            // console.log('session data', @json(session()->all()));
            let fullName = "{{ session('Full_Name') ?? 'Admin' }}";
            let designation = "{{ session('designation') ?? '' }}";
            let branchName = "{{ session('branch_name') ?? '' }}";
            let userDetails = fullName;
            if (designation || branchName) {
                userDetails += ` (${designation}${designation && branchName ? ' - ' : ''}${branchName})`;
            }
            let statusChangeComment = `Status changed from ${currentStatus} to ${btnText} by ${userDetails}`;

            // Map UI status to API expected format if needed
            let apiStatus = status;

            Swal.fire({
                title: 'Are you sure?',
                text: `You are about to set status to "${btnText}"`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, proceed!',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return $.ajax({
                        url: window.routes.updateLeadStatus,
                        type: 'POST',
                        contentType: 'application/json',
                        data: JSON.stringify({
                            lead_id: id,
                            status: apiStatus,
                            user_id: "{{ session('userid') ?? 1 }}",
                            visited_date: new Date().toISOString().split('T')[0],
                            location: {
                                latitude: 0,
                                longitude: 0
                            },
                            // locations_mismtachs: 'none',
                            // Add extra fields for statuses that require them
                            ...((apiStatus === 'approved-for-first-visit' ||
                                apiStatus === 'approved-for-second-visit' ||
                                apiStatus === 'document-siginig-complete') && {
                                // first_visit_address: '',
                                comments: [statusChangeComment],
                                // location_images: ['dummyimage.png']
                            })
                        })
                    }).catch(error => {
                        let msg = 'Failed to update status';
                        if (error.responseJSON && error.responseJSON.message) {
                            msg = error.responseJSON.message;
                        } else if (error.responseJSON && error.responseJSON.errors) {
                            msg = Object.values(error.responseJSON.errors).flat().join('<br>');
                        }
                        Swal.showValidationMessage(msg);
                    });
                },
                allowOutsideClick: () => !Swal.isLoading()
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: 'Lead status updated successfully.',
                        timer: 2000,
                        showConfirmButton: false
                    });

                    // Close Modal
                    bootstrap.Modal.getInstance(document.getElementById('viewLeadModal')).hide();

                    // Reload Table
                    if (window.table) {
                        window.table.ajax.reload();
                    } else if ($('#product-table').DataTable()) {
                        $('#product-table').DataTable().ajax.reload();
                    }
                }
            });
        });

        var table = $('#product-table').DataTable({
            processing: true,
            serverSide: true,
            scrollX: false,
            ajax: {
                url: "{{ route('leads.initialApprovalList') }}",
                type: 'POST', // Use POST to avoid URL length limits
                data: function(d) {
                    let status = '';
                    let isVisited = '';


                    const path = window.location.pathname;

                    if (path.includes('approvals2')) {
                        status = ['pending', 'approve-for-first-visit-in-progress'];
                        isVisited = false;
                        console.log('status value inapprovals balde php', status);
                    } else if (path.includes('first-visit')) {
                        status = ['approved-for-first-visit', 'approve-for-second-visit-in-progress'];
                        console.log('status value inapprovals balde php', status);

                    } else if (path.includes('second-visit')) {
                        status = ['approved-for-second-visit', 'document-sigining-in-progress'];
                        console.log('status value inapprovals balde php', status);

                    } else if (path.includes('agreement-siging')) {
                        status = ['agreement-sigining-in-progress', 'document-sigining-complete', 'mapped-to-customer'];
                        console.log('status value inapprovals balde php', status);

                    } else {
                        const urlParams = new URLSearchParams(window.location.search);
                        if (urlParams.has('status')) {
                            status = urlParams.get('status');
                        }
                    }

                    if (status) {
                        d.status = Array.isArray(status) ? status.join(',') : status;
                    }

                    if (isVisited !== '') {
                        d.is_visited = isVisited === false ? 0 : (isVisited === true ? 1 : isVisited);
                    }

                }
            },
            columns: [{
                    data: 'id',
                    name: 'id',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'full_name',
                    name: 'full_name'
                },
                {
                    data: 'contact_no_01',
                    name: 'contact_no_01'
                },
                {
                    data: 'route_for_lead_operation',
                    name: 'route_for_lead_operation'
                },
                {
                    data: 'lead_officer_for_lead_operation',
                    name: 'lead_officer_for_lead_operation'
                },

                {
                    data: 'created_at',
                    name: 'created_at',
                    render: function(data, type, row) {
                        if (!data) return '-';
                        let d = new Date(data);
                        return d.toLocaleString('en-US', {
                            month: 'short',
                            day: 'numeric',
                            year: 'numeric',
                            hour: 'numeric',
                            minute: '2-digit',
                            hour12: true
                        });
                    }
                },
                {
                    data: 'status',
                    name: 'status',
                    searchable: false,
                    orderable: false,
                    className: 'text-center',
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-end'
                },
                {
                    data: 'id',
                    name: 'id',
                    visible: false
                },
                {
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    visible: false
                },
                {
                    data: 'customer_code',
                    name: 'customer_code',
                    visible: false
                },
                {
                    data: 'first_name',
                    name: 'first_name',
                    visible: false
                },
                {
                    data: 'last_name',
                    name: 'last_name',
                    visible: false
                },
                {
                    data: 'full_name',
                    name: 'full_name',
                    visible: false
                },
                {
                    data: 'name_with_initials',
                    name: 'name_with_initials',
                    visible: false
                },
                {
                    data: 'contact_no_01',
                    name: 'contact_no_01',
                    visible: false
                },
                {
                    data: 'contact_no_02',
                    name: 'contact_no_02',
                    visible: false
                },
                {
                    data: 'phone_number',
                    name: 'phone_number',
                    visible: false
                },
                {
                    data: 'email',
                    name: 'email',
                    visible: false
                },
                {
                    data: 'new_nic',
                    name: 'new_nic',
                    visible: false
                },
                {
                    data: 'dob',
                    name: 'dob',
                    visible: false
                },
                {
                    data: 'gender',
                    name: 'gender',
                    visible: false
                },
                {
                    data: 'civil_status',
                    name: 'civil_status',
                    visible: false
                },
                {
                    data: 'type',
                    name: 'type',
                    visible: false
                },
                {
                    data: 'source',
                    name: 'source',
                    visible: false
                },
                {
                    data: 'status_raw',
                    name: 'status_raw',
                    visible: false
                },
                {
                    data: 'loan_amount',
                    name: 'loan_amount',
                    visible: false
                },
                {
                    data: 'loan_period',
                    name: 'loan_period',
                    visible: false
                },
                {
                    data: 'periods',
                    name: 'periods',
                    visible: false
                },
                {
                    data: 'business_category_id',
                    name: 'business_category_id',
                    visible: false
                },
                {
                    data: 'business_category',
                    name: 'business_category',
                    visible: false
                },
                {
                    data: 'occupations',
                    name: 'occupations',
                    visible: false
                },
                {
                    data: 'bank_accounts',
                    name: 'bank_accounts',
                    visible: false
                },
                {
                    data: 'per_address_line_1',
                    name: 'per_address_line_1',
                    visible: false
                },
                {
                    data: 'per_address_line_2',
                    name: 'per_address_line_2',
                    visible: false
                },
                {
                    data: 'per_address_line_3',
                    name: 'per_address_line_3',
                    visible: false
                },
                {
                    data: 'postal_address_line_1',
                    name: 'postal_address_line_1',
                    visible: false
                },
                {
                    data: 'postal_address_line_2',
                    name: 'postal_address_line_2',
                    visible: false
                },
                {
                    data: 'postal_address_line_3',
                    name: 'postal_address_line_3',
                    visible: false
                },
                {
                    data: 'postal_city',
                    name: 'postal_city',
                    visible: false
                },
                {
                    data: 'postal_province',
                    name: 'postal_province',
                    visible: false
                },
                {
                    data: 'bus_address_line_1',
                    name: 'bus_address_line_1',
                    visible: false
                },
                {
                    data: 'bus_address_line_2',
                    name: 'bus_address_line_2',
                    visible: false
                },
                {
                    data: 'bus_address_line_3',
                    name: 'bus_address_line_3',
                    visible: false
                },
                {
                    data: 'bus_city',
                    name: 'bus_city',
                    visible: false
                },
                {
                    data: 'bus_province',
                    name: 'bus_province',
                    visible: false
                },
                {
                    data: 'latitude',
                    name: 'latitude',
                    visible: false
                },
                {
                    data: 'longitude',
                    name: 'longitude',
                    visible: false
                },
                {
                    data: 'bus_latitude',
                    name: 'bus_latitude',
                    visible: false
                },
                {
                    data: 'bus_longitude',
                    name: 'bus_longitude',
                    visible: false
                },
                {
                    data: 'is_visited',
                    name: 'is_visited',
                    visible: false
                },
                {
                    data: 'visit_notes',
                    name: 'visit_notes',
                    visible: false
                },
                {
                    data: 'visited_latitude',
                    name: 'visited_latitude',
                    visible: false
                },
                {
                    data: 'visited_longitude',
                    name: 'visited_longitude',
                    visible: false
                },
                {
                    data: 'notes',
                    name: 'notes',
                    visible: false
                },
                {
                    data: 'district',
                    name: 'district',
                    visible: false
                },
                {
                    data: 'route_id',
                    name: 'route_id',
                    visible: false
                },
                {
                    data: 'collection_type',
                    name: 'collection_type',
                    visible: false
                },
                {
                    data: 'group_id',
                    name: 'group_id',
                    visible: false
                },
                {
                    data: 'recovery_officer_id',
                    name: 'recovery_officer_id',
                    visible: false
                },
                {
                    data: 'customer_photo',
                    name: 'customer_photo',
                    visible: false
                },
                {
                    data: 'verification_image',
                    name: 'verification_image',
                    visible: false
                },
                {
                    data: 'images',
                    name: 'images',
                    visible: false
                },
                {
                    data: 'comments',
                    name: 'comments',
                    visible: false
                },
                {
                    data: 'first_visit',
                    name: 'first_visit',
                    visible: false
                },
                {
                    data: 'second_visit',
                    name: 'second_visit',
                    visible: false
                },
                {
                    data: 'agreement_signing',
                    name: 'agreement_signing',
                    visible: false
                },
                {
                    data: 'created_at_lead',
                    name: 'created_at_lead',
                    visible: false
                },
                {
                    data: 'created_by',
                    name: 'created_by',
                    visible: false
                },
                {
                    data: 'updated_by',
                    name: 'updated_by',
                    visible: false
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    visible: false
                },
                {
                    data: 'updated_at',
                    name: 'updated_at',
                    visible: false
                },
                {
                    data: 'deleted_at',
                    name: 'deleted_at',
                    visible: false
                },
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search products..."
            },
            lengthMenu: [
                [10, 25, 50, 100, 500, -1],
                [10, 25, 50, 100, 500, "All"]
            ],
            dom: "<'row mb-3'<'col-sm-12 col-md-4'l><'col-sm-12 col-md-4 d-flex justify-content-center'B><'col-sm-12 col-md-4'f>>" +
                "<'row'<'col-sm-12'tr>>" +
                "<'row mt-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
            buttons: [{
                    extend: 'copy',
                    className: 'btn btn-light btn-sm border'
                },
                {
                    extend: 'csv',
                    className: 'btn btn-light btn-sm border',
                    exportOptions: {
                        columns: function(idx, data, node) {
                            // Include all columns except the 'Action' column (usually the last one or named 'action')
                            // We can use the column name or index
                            let columnObject = table.column(idx);
                            return columnObject.dataSrc() !== 'action';
                        },
                        format: {
                            body: function(data, row, column, node) {
                                if (typeof data === 'object' && data !== null) {
                                    return JSON.stringify(data);
                                }
                                return data;
                            }
                        }
                    }
                },
                {
                    extend: 'excel',
                    className: 'btn btn-light btn-sm border',
                    exportOptions: {
                        columns: function(idx, data, node) {
                            return table.column(idx).dataSrc() !== 'action';
                        },
                        format: {
                            body: function(data, row, column, node) {
                                if (typeof data === 'object' && data !== null) {
                                    return JSON.stringify(data);
                                }
                                return data;
                            }
                        }
                    }
                },
                {
                    extend: 'pdf',
                    className: 'btn btn-light btn-sm border'
                },
                {
                    extend: 'print',
                    className: 'btn btn-light btn-sm border'
                }
            ],
            initComplete: function() {
                $('.dataTables_filter input').addClass('form-control form-control-sm').css('margin-left', '10px');
                $('.dt-buttons').addClass('d-flex gap-1');
            }
        });

        // Status Toggle
        $(document).on('change', '.status-toggle', function() {
            var status = $(this).prop('checked') ? 'active' : 'inactive';
            var id = $(this).data('id');

            $.ajax({
                type: "POST",
                dataType: "json",
                url: "{{ route('leads.index') }}",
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


        // View Lead
        $(document).on('click', '.js-view-product', function() {
            let tr = $(this).closest('tr');

            // Dynamic Approval Buttons
            let btn1 = $('#btn-status-action-1');
            let btn2 = $('#btn-status-action-2');
            let btnReject = $('#btn-status-reject');

            // Hide and Reset
            btn1.addClass('d-none').data('status', '').data('id', '');
            btn2.addClass('d-none').data('status', '').data('id', '');
            btnReject.addClass('d-none').data('id', '');

            let rowData = table.row(tr).data() || table.row(tr.prev('.parent')).data();

            if (rowData) {
                let rawStatus = rowData.status_raw || 'pending';


                if (rawStatus === 'pending' || rawStatus === 'approve-for-first-visit-in-progress') {
                    btn1.removeClass('d-none').find('.btn-text').text('Approval for first visit in progress');
                    btn1.data('status', 'approve-for-first-visit-in-progress').data('id', rowData.id).data('current-status', rawStatus);

                    btn2.removeClass('d-none').find('.btn-text').text('Approve for First Visit');
                    btn2.data('status', 'approved-for-first-visit').data('id', rowData.id).data('current-status', rawStatus);
                } else if (rawStatus === 'approved-for-first-visit' || rawStatus === 'approve-for-second-visit-in-progress') {
                    btn1.removeClass('d-none').find('.btn-text').text('Approval for second visit in progress');
                    btn1.data('status', 'approve-for-second-visit-in-progress').data('id', rowData.id).data('current-status', rawStatus);

                    btn2.removeClass('d-none').find('.btn-text').text('Approve for Second Visit');
                    btn2.data('status', 'approved-for-second-visit').data('id', rowData.id).data('current-status', rawStatus);
                } else if (rawStatus === 'approved-for-second-visit' || rawStatus === 'document-sigining-in-progress') {
                    btn1.removeClass('d-none').find('.btn-text').text('Agreement signing in progress');
                    btn1.data('status', 'document-sigining-in-progress').data('id', rowData.id).data('current-status', rawStatus);

                    btn2.removeClass('d-none').find('.btn-text').text('Agreement signing complete');
                    btn2.data('status', 'document-siginig-complete').data('id', rowData.id).data('current-status', rawStatus);
                }

                // Always show reject button for any active lead being viewed
                btnReject.removeClass('d-none').data('id', rowData.id).data('current-status', rawStatus);
            }
            if (tr.hasClass('child')) {
                tr = tr.prev('.parent');
            }

            let p = table.row(tr).data();

            if (!p) {
                Swal.fire('Error', 'Failed to read lead details.', 'error');
                return;
            }

            let modalElement = document.getElementById('viewLeadModal');
            let modalInstance = bootstrap.Modal.getInstance(modalElement);
            if (!modalInstance) {
                modalInstance = new bootstrap.Modal(modalElement);
            }
            modalInstance.show();


            // Set Data attribute for edit button
            $('.js-edit-lead-btn').data('id', p.id).on('click', function() {

                // Pre-populate General Memo in edit modal from view modal data
                $('#note').val(p.notes || '');
                modalInstance.hide();
                setTimeout(() => {
                    $(`.js-edit-lead[data-id="${p.id}"]`).trigger('click');
                }, 400);
            });

            // Profile Header
            $('#view-lead-name').text(p.full_name || p.name_with_initials || 'N/A');

            let statusBadge = '';
            if (p.status === 'pending') statusBadge = '<span class="badge bg-warning bg-opacity-10 text-warning border border-warning-subtle rounded-pill px-3 py-1 text-uppercase" style="font-size: 0.7rem;">PENDING REVIEW</span>';
            else if (p.status === 'pending-approved') statusBadge = '<span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-1 text-uppercase" style="font-size: 0.7rem;">PENDING APPROVED</span>';
            else statusBadge = `<span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle rounded-pill px-3 py-1 text-uppercase" style="font-size: 0.7rem;">${p.status ? p.status.toUpperCase() : 'UNKNOWN'}</span>`;
            $('#view-status').html(statusBadge);

            $('#view-lead-type').text(p.type ? p.type.toUpperCase() : 'No Type');
            $('#view-lead-source').text(p.source ? p.source.toUpperCase() : 'No Source');

            let cDate = p.created_at_lead || p.created_at;
            if (cDate) {
                let d = new Date(cDate);
                $('#view-created-at').text(d.toLocaleString('en-US', {
                    month: 'short',
                    day: 'numeric',
                    year: 'numeric',
                    hour: 'numeric',
                    minute: 'numeric',
                    hour12: true
                }));
            } else {
                $('#view-created-at').text('N/A');
            }

            $('#view-lead-id').text('' + (p.id || 'N/A'));

            if (p.customer_photo) {
                $('#view-customer-photo').attr('src', '/storage/' + p.customer_photo);
            } else {
                $('#view-customer-photo').attr('src', 'storage/images/placeholder.png');
            }

            // 4 Stats Cards
            let loanAmount = parseFloat(p.loan_amount || 0).toLocaleString('en-US', {
                minimumFractionDigits: 2
            });
            $('#view-loan-amount').text('LKR ' + loanAmount);
            console.log('periods', p);
            $('#view-periods').text(p.periods ? p.periods + ' Months' : '-');
            $('#view-business-category').text(p.business_category ? p.business_category.name : '-');
            $('#view-city').text(p.postal_city || p.city || '-');

            // Personal & Contact Intelligence
            $('#view-full-name').text(p.full_name || '-');
            $('#view-name-initials').text(p.name_with_initials || '-');

            let titleStr = p.title ? p.title + ' ' : '';
            // Since Title and Postfix in the design expects Ms. Quinn Lloyd or similar:
            $('#view-title-postfix').text(titleStr + (p.full_name || p.first_name + ' ' + p.last_name || ''));

            $('#view-gender').text(p.gender || '-');

            let ageText = '';
            if (p.dob) {
                let dob = new Date(p.dob);
                let ageDifMs = Date.now() - dob.getTime();
                let ageDate = new Date(ageDifMs);
                let age = Math.abs(ageDate.getUTCFullYear() - 1970);
                ageText = `${p.dob} (${age} Yrs)`;
            } else {
                ageText = '-';
            }
            $('#view-dob').text(ageText || '-');

            $('#view-civil-status').text(p.civil_status || '-');
            $('#view-email').text(p.email || 'None Provided');
            $('#view-phone-main').text(p.phone_number || p.contact_no_01 || '-');
            $('#view-contact-1').text(p.contact_no_02 || '-');

            let otherContacts = [p.contact_no].filter(Boolean).join(', ');
            $('#view-other-contact').text(otherContacts || 'None Provided');

            let nic = p.new_nic || p.old_nic || '-';
            $('#view-nic').text(nic);

            // Routing & Strategic Assignments
            console.log('p details', p.recovery_officer);
            $('#view-route-id').text(p.route_name ? '' + p.route_name.toString().padStart(3, '0') : '-');

            let officerText = '-';
            if (typeof p.recovery_officer === 'string' && p.recovery_officer.trim() !== '') {
                officerText = p.recovery_officer;
            } else if (p.recovery_officer && p.recovery_officer.name) {
                officerText = p.recovery_officer_id ? 'OFF-' + p.recovery_officer_id + ' (' + p.recovery_officer.name + ')' : p.recovery_officer.name;
            } else if (p.recovery_officer_id) {
                officerText = 'OFF-' + p.recovery_officer_id;
            } else if (p.recovery_officer) {
                officerText = p.recovery_officer.toString();
            }

            $('#view-recovery-officer').text(officerText);

            $('#view-district').text(p.district || '-');
            $('#view-customer-code').text(p.customer_code || '-');
            $('#view-collection-type').text(p.collection_type || '-');
            $('#view-group-id').text(p.group_id || 'None');

            // Occupations
            let occBody = $('#view-occupations-body');
            occBody.empty();
            if (p.occupations && p.occupations.length > 0) {
                $('#view-occupations-container').removeClass('d-none');
                $('#view-occupations-empty').addClass('d-none');
                p.occupations.forEach(occ => {
                    let addr = [occ.business_address_01, occ.business_address_02, occ.business_address_03].filter(Boolean).join(', ');
                    let income = parseFloat(occ.monthly_salary_income || 0);
                    let bankText = occ.owns_bank_account == 1 ? `<small class="text-primary d-block mt-1"><i class="bi bi-bank me-1"></i> Owns Bank A/C</small>` : '';
                    let tr = `
                                                                                                                                                                                                                                                                                                                                                                                                                        <tr>
                                                                                                                                                                                                                                                                                                                                                                                                                            <td>${occ.type || '-'}</td>
                                                                                                                                                                                                                                                                                                                                                                                                                            <td>${occ.designation || '-'}${bankText}</td>
                                                                                                                                                                                                                                                                                                                                                                                                                            <td>LKR ${income.toLocaleString('en-US', { minimumFractionDigits: 2 })}</td>
                                                                                                                                                                                                                                                                                                                                                                                                                            <td class="text-truncate" style="max-width: 200px;" title="${addr || '-'}">${addr || '-'}</td>
                                                                                                                                                                                                                                                                                                                                                                                                                            <td class="text-end pe-4">
                                                                                                                                                                                                                                                                                                                                                                                                                                <button type="button" class="btn btn-icon btn-sm btn-light-primary js-view-occupation rounded-circle" data-occ='${JSON.stringify(occ)}'><i class="bi bi-eye"></i></button>
                                                                                                                                                                                                                                                                                                                                                                                                                            </td>
                                                                                                                                                                                                                                                                                                                                                                                                                        </tr>
                                                                                                                                                                                                                                                                                                                                                                                                                `;
                    occBody.append(tr);
                });
            } else {
                $('#view-occupations-container').addClass('d-none');
                $('#view-occupations-empty').removeClass('d-none');
            }

            // Bank Accounts
            let bankBody = $('#view-bank-accounts-body');
            bankBody.empty();
            if (p.bank_accounts && p.bank_accounts.length > 0) {
                $('#view-bank-accounts-container').removeClass('d-none');
                $('#view-bank-accounts-empty').addClass('d-none');
                p.bank_accounts.forEach(bank => {
                    let tr = `
                                                                                                                                                                                                                                                                                                                                                                                                                        <tr>
                                                                                                                                                                                                                                                                                                                                                                                                                            <td>${bank.bank_name || '-'}</td>
                                                                                                                                                                                                                                                                                                                                                                                                                            <td>${bank.account_name || '-'}</td>
                                                                                                                                                                                                                                                                                                                                                                                                                            <td>${bank.account_number || '-'}</td>
                                                                                                                                                                                                                                                                                                                                                                                                                            <td>${bank.branch || '-'}</td>
                                                                                                                                                                                                                                                                                                                                                                                                                        </tr>
                                                                                                                                                                                                                                                                                                                                                                                                                    `;
                    bankBody.append(tr);
                });
            } else {
                $('#view-bank-accounts-container').addClass('d-none');
                $('#view-bank-accounts-empty').removeClass('d-none');
            }

            // Addresses
            let perLines = [p.per_address_line_1, p.per_address_line_2, p.per_address_line_3].filter(Boolean).join(', ');
            if (!perLines) perLines = '-';
            $('#view-per-address').text(perLines);

            let postalLines = [p.postal_address_line_1, p.postal_address_line_2, p.postal_address_line_3, p.postal_city, p.postal_province].filter(Boolean).join(', ');
            if (!postalLines) postalLines = '-';
            console.log('p', p);
            $('#view-postal-address').text(postalLines);

            let busLines = [p.bus_address_line_1, p.bus_address_line_2, p.bus_address_line_3].filter(Boolean).join(', ');
            if (!busLines) busLines = '-';
            $('#view-bus-address').text(busLines);

            let busLocation = (p.bus_city || p.bus_province) ? [p.bus_city, p.bus_province].filter(Boolean).join(', ') : '';
            let busLatLng = (p.bus_latitude && p.bus_longitude) ? `(${parseFloat(p.bus_latitude).toFixed(5)}, ${parseFloat(p.bus_longitude).toFixed(5)})` : '';
            let fullBusLocation = [busLocation, busLatLng].filter(Boolean).join(' ');
            $('#view-bus-location').text(fullBusLocation || '-');

            // Field Verification & General
            $('#view-visit-notes').text(p.visit_notes || 'No investigator notes available.');

            let vlatlng = (p.visited_latitude && p.visited_longitude) ? parseFloat(p.visited_latitude).toFixed(5) + ' / ' + parseFloat(p.visited_longitude).toFixed(5) : '-';
            $('#view-visited-lat-lng').text(vlatlng);

            if (!p.visited_latitude && !p.visited_longitude) {
                $('#view-coordinates-container').hide();
            } else {
                $('#view-coordinates-container').show();
            }

            $('#view-notes').text(p.notes || 'No general observations recorded.');

            let latlng = (p.latitude && p.longitude) ? parseFloat(p.latitude).toFixed(5) + ' / ' + parseFloat(p.longitude).toFixed(5) : '-';
            $('#view-lat-lng').text(latlng);

            if (p.is_visited) {
                $('#view-is-visited').html('<span class="text-success fw-medium"><i class="bi bi-check-circle-fill"></i> Visited</span>');
            } else {
                $('#view-is-visited').html('<span class="text-secondary fw-medium"><i class="bi bi-x-circle-fill"></i> Not Visited</span>');
            }

            // Images / Gallery
            let imagesContainer = $('#view-images-grid');
            imagesContainer.empty();
            let hasImages = false;

            const isVideoFile = (path) => {
                if (!path) return false;
                return /\.(mp4|webm|ogg|mov)$/i.test(path);
            };

            const getMediaHtml = (path, title) => {
                if (!path) return '';
                let fullPath = `/storage/${path}`;
                let isVid = isVideoFile(path);

                if (isVid) {
                    return `
                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="col-md-3 col-6">
                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="card border border-light shadow-sm rounded-3 overflow-hidden h-100 media-thumbnail" data-src="${fullPath}" data-is-video="true" style="cursor: pointer;">
                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="position-relative" style="height: 100px; background-color: #000;">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <video src="${fullPath}#t=0.5" class="w-100 h-100" style="object-fit:cover; pointer-events: none;" preload="metadata"></video>
                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class="position-absolute top-50 start-50 translate-middle text-white shadow-sm" style="background: rgba(0,0,0,0.6); border-radius: 50%; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; pointer-events: none;">
                                                                                                                                                                                                                                                                                                                                                                                                                                        <i class="bi bi-play-fill fs-5" style="margin-left: 2px;"></i>
                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="card-footer bg-white border-0 py-2 text-center border-top">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <small class="text-dark fw-semibold" style="font-size: 0.65rem;">${title}</small>
                                                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                                    `;
                } else {
                    return `
                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="col-md-3 col-6">
                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="card border border-light shadow-sm rounded-3 overflow-hidden h-100 media-thumbnail" data-src="${fullPath}" data-is-video="false" style="cursor: pointer;">
                                                                                                                                                                                                                                                                                                                                                                                                                                <div style="height: 100px; background-color: #f8f9fa;">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <img src="${fullPath}" class="w-100 h-100" style="object-fit:cover;" alt="${title}" onerror="this.src='/storage/images/placeholder.png';">
                                                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="card-footer bg-white border-0 py-2 text-center border-top">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <small class="text-dark fw-semibold" style="font-size: 0.65rem;">${title}</small>
                                                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                                    `;
                }
            };

            if (p.verification_image) {
                hasImages = true;
                imagesContainer.append(getMediaHtml(p.verification_image, "Verification Image"));
            }

            if (p.images && p.images.length > 0) {
                hasImages = true;
                p.images.forEach(img => {
                    imagesContainer.append(getMediaHtml(img.image_path, img.image_type || 'Evidence'));
                });
            }

            if (!hasImages) {
                imagesContainer.append('<div class="col-12"><div class="text-muted small p-4 bg-light rounded-4 text-center border border-dashed"><i class="bi bi-images fs-3 d-block mb-2 text-secondary"></i>No evidence documented for this lead.</div></div>');
            }

            // Populate New Sections (First Visit, Second Visit, Agreement, Comments)

            // First Visit
            if (p.first_visit) {
                $('#view-first-visit-id').text(p.first_visit.id || '-');
                $('#view-first-visit-scheduled-date').text(p.first_visit.first_visit_sheduled_date || '-');
                $('#view-first-visit-visited-date').text(p.first_visit.first_visit_visited_date || '-');
                $('#view-first-visit-latitude').text(p.first_visit.first_visit_latitude || '-');
                $('#view-first-visit-longitude').text(p.first_visit.first_visit_longitude || '-');
                $('#view-first-visit-location-mismatch').text(p.first_visit.location_mismatch_status || '-');
                $('#view-first-visit-visited-status').text(p.first_visit.first_visit_visited == 1 ? 'Visited' : 'Pending');
            } else {
                $('#view-first-visit-id, #view-first-visit-scheduled-date, #view-first-visit-visited-date, #view-first-visit-latitude, #view-first-visit-longitude, #view-first-visit-location-mismatch, #view-first-visit-visited-status').text('-');
            }

            // Second Visit
            if (p.second_visit) {
                $('#view-second-visit-id').text(p.second_visit.id || '-');
                $('#view-second-visit-location').text(p.second_visit.second_visit_location || '-');
                $('#view-second-visit-visited-date').text(p.second_visit.second_visit_visited_date || '-');
                $('#view-second-visit-approval-status').text(p.second_visit.second_visit_aprroval_status || '-');
                $('#view-second-visit-approve-amount').text(p.second_visit.approve_amount ? 'LKR ' + parseFloat(p.second_visit.approve_amount).toLocaleString() : '-');
                $('#view-second-visit-stock-value').text(p.second_visit.customer_stock_value ? 'LKR ' + parseFloat(p.second_visit.customer_stock_value).toLocaleString() : '-');
            } else {
                $('#view-second-visit-id, #view-second-visit-location, #view-second-visit-visited-date, #view-second-visit-approval-status, #view-second-visit-approve-amount, #view-second-visit-stock-value').text('-');
            }

            // Agreement Signing
            if (p.agreement_signing) {
                $('#view-agreement-id').text(p.agreement_signing.id || '-');
                $('#view-agreement-signing-date').text(p.agreement_signing.agreement_signing_date || '-');
                $('#view-agreement-location').text(p.agreement_signing.location || '-');
                $('#view-agreement-comment').text(p.agreement_signing.comment || '-');
            } else {
                $('#view-agreement-id, #view-agreement-signing-date, #view-agreement-location, #view-agreement-comment').text('-');
            }

            // Render Comments
            let viewCommentsContainer = $('#view-comments-container');
            viewCommentsContainer.empty();
            if (p.comments && p.comments.length > 0) {
                $('#view-comments-empty').hide();
                viewCommentsContainer.removeClass('d-none').show();
                p.comments.forEach(comment => {
                    let uploader = comment.uploader ? comment.uploader.Full_Name : 'System';
                    let date = new Date(comment.created_at).toLocaleString();
                    viewCommentsContainer.append(`
                                                                                                                                                                                                                                                                                                                                                                                                                        <div class="mb-3 pb-3 border-bottom">
                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="d-flex justify-content-between align-items-center mb-1">
                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="fw-bold small text-dark">${uploader}</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                <span class="text-muted" style="font-size: 0.7rem;">${date}</span>
                                                                                                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="text-dark small">${comment.text}</div>
                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="text-muted mt-1" style="font-size: 0.65rem;">Stage: <span class="text-uppercase">${comment.stage}</span></div>
                                                                                                                                                                                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                                                                                                                                                                                    `);
                });
            } else {
                viewCommentsContainer.hide();
                $('#view-comments-empty').show();
            }

            // Map Initialization
            let mapContainer = $('#view_location_map_container');
            let lat = parseFloat(p.latitude);
            let lng = parseFloat(p.longitude);

            if (!isNaN(lat) && !isNaN(lng)) {
                mapContainer.show();
                setTimeout(() => {
                    if (!window.viewLeadMap) {
                        window.viewLeadMap = L.map('view_location_map').setView([lat, lng], 15);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap contributors'
                        }).addTo(window.viewLeadMap);

                        let fsControl = L.control({
                            position: 'topleft'
                        });
                        fsControl.onAdd = function(map) {
                            let div = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
                            div.innerHTML = '<a href="#" title="Toggle Fullscreen" role="button" aria-label="Toggle Fullscreen" style="display: flex; align-items: center; justify-content: center; text-decoration: none; color: black;"><i class="bi bi-arrows-fullscreen"></i></a>';
                            div.onclick = function(e) {
                                e.preventDefault();
                                e.stopPropagation();
                                let container = document.getElementById('view_location_map');
                                if (!document.fullscreenElement) {
                                    if (container.requestFullscreen) container.requestFullscreen();
                                } else {
                                    if (document.exitFullscreen) document.exitFullscreen();
                                }
                            }
                            return div;
                        };
                        fsControl.addTo(window.viewLeadMap);

                        window.viewLeadMarker = L.marker([lat, lng]).addTo(window.viewLeadMap);
                    } else {
                        window.viewLeadMap.setView([lat, lng], 15);
                        if (window.viewLeadMarker) window.viewLeadMarker.setLatLng([lat, lng]);
                        else window.viewLeadMarker = L.marker([lat, lng]).addTo(window.viewLeadMap);
                        window.viewLeadMap.invalidateSize();
                    }
                }, 400);
            } else {
                mapContainer.hide();
            }

            // Business Map Initialization
            let busMapContainer = $('#view_bus_location_map_container');
            let firstBusOcc = (p.occupations || []).find(occ => occ.type === 'Own Business' && occ.latitude && occ.longitude);
            let busLat = firstBusOcc ? parseFloat(firstBusOcc.latitude) : NaN;
            let busLng = firstBusOcc ? parseFloat(firstBusOcc.longitude) : NaN;

            if (!isNaN(busLat) && !isNaN(busLng)) {
                $('#view-bus-lat-lng').text(busLat.toFixed(5) + ' / ' + busLng.toFixed(5));
                busMapContainer.show();
                setTimeout(() => {
                    if (!window.viewBusLeadMap) {
                        window.viewBusLeadMap = L.map('view_bus_location_map').setView([busLat, busLng], 15);
                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            attribution: '&copy; OpenStreetMap contributors'
                        }).addTo(window.viewBusLeadMap);

                        let fsControl = L.control({
                            position: 'topleft'
                        });
                        fsControl.onAdd = function(map) {
                            let div = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
                            div.innerHTML = '<a href="#" title="Toggle Fullscreen" role="button" aria-label="Toggle Fullscreen" style="display: flex; align-items: center; justify-content: center; text-decoration: none; color: black;"><i class="bi bi-arrows-fullscreen"></i></a>';
                            div.onclick = function(e) {
                                e.preventDefault();
                                e.stopPropagation();
                                let container = document.getElementById('view_bus_location_map');
                                if (!document.fullscreenElement) {
                                    if (container.requestFullscreen) container.requestFullscreen();
                                } else {
                                    if (document.exitFullscreen) document.exitFullscreen();
                                }
                            }
                            return div;
                        };
                        fsControl.addTo(window.viewBusLeadMap);

                        window.viewBusLeadMarker = L.marker([busLat, busLng]).addTo(window.viewBusLeadMap);
                    } else {
                        window.viewBusLeadMap.setView([busLat, busLng], 15);
                        if (window.viewBusLeadMarker) window.viewBusLeadMarker.setLatLng([busLat, busLng]);
                        else window.viewBusLeadMarker = L.marker([busLat, busLng]).addTo(window.viewBusLeadMap);
                        window.viewBusLeadMap.invalidateSize();
                    }
                }, 400);
            } else {
                $('#view-bus-lat-lng').text('-');
                busMapContainer.hide();
            }

        });

        // Ensure map resizes correctly if modal is fully shown
        document.getElementById('viewLeadModal').addEventListener('shown.bs.modal', function() {
            if (window.viewLeadMap) {
                setTimeout(() => {
                    window.viewLeadMap.invalidateSize();
                }, 100);
            }
            if (window.viewBusLeadMap) {
                setTimeout(() => {
                    window.viewBusLeadMap.invalidateSize();
                }, 100);
            }
        });

        // Fullscreen Media click handle
        $(document).on('click', '.media-thumbnail', function() {
            let src = $(this).data('src');
            let isVideo = $(this).data('is-video');
            let container = $('#fullscreen-media-container');
            container.empty();

            if (isVideo) {
                container.append(`<video src="${src}" class="img-fluid shadow-lg rounded" controls autoplay style="max-height: 90vh; max-width: 90vw;"></video>`);
            } else {
                container.append(`<img src="${src}" class="img-fluid shadow-lg rounded" style="max-height: 90vh; max-width: 90vw; object-fit: contain;">`);
            }

            let modal = new bootstrap.Modal(document.getElementById('fullscreenMediaModal'));
            modal.show();
        });

        // Ensure video stops playing when modal closes
        $('#fullscreenMediaModal').on('hidden.bs.modal', function() {
            $('#fullscreen-media-container').empty();
        });

        // Occupation Detail View
        $(document).on('click', '.js-view-occupation', function() {
            const occ = $(this).data('occ');
            if (!occ) return;

            $('#det-type').text(occ.type || 'N/A');
            $('#det-designation').text(occ.designation || 'N/A');
            const income = parseFloat(occ.monthly_salary_income || 0);
            $('#det-income').text('LKR ' + income.toLocaleString('en-US', {
                minimumFractionDigits: 2
            }));
            $('#det-br-no').text(occ.br_no || '-');
            $('#det-contact-no').text(occ.contact_no_1 || '-');

            // Enhanced address display
            let addrParts = [occ.business_address_01, occ.business_address_02, occ.business_address_03, occ.city, occ.province].filter(Boolean);
            const addr = addrParts.join(', ');
            $('#det-address').text(addr || '-');

            // Lat/Lng display
            if (occ.latitude || occ.longitude) {
                $('#det-address').append(`<br><small class="text-muted">GPS: ${occ.latitude || '?'}, ${occ.longitude || '?'}</small>`);
            }

            // $('#det-email').text(occ.email || '-');
            $('#det-started-year').text(occ.from_date || '-');
            $('#det-bank-account').text(occ.owns_bank_account == 1 ? 'Yes' : 'No');
            $('#det-from').text(occ.from_date || '-');
            $('#det-to').text(occ.to_date || 'Present');

            const modal = new bootstrap.Modal(document.getElementById('occupationDetailModal'));
            modal.show();
        });

        function formatText(text) {
            if (!text) return '';
            return text.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
        }

        // Edit Lead Modal Logic
        $(document).on('click', '.js-edit-lead', function() {
            let id = $(this).data('id');
            let getUrl = window.routes.getLeadData.replace(':id', id);

            $.ajax({
                url: getUrl,
                type: 'GET',
                success: function(res) {
                    if (res.success) {
                        let lead = res.lead;

                        // 1. Reset Form
                        $('#customer-form')[0].reset();
                        $('#customer-form .form-control').removeClass('is-invalid');
                        $('#occupation_table tbody').empty();
                        $('#bank_table tbody').empty();
                        $('#documenttable tbody').empty();

                        // 2. Adjust Form Action
                        $('#customer-form').attr('action', `/leads/${lead.id}`);
                        if (!$('input[name="_method"]').length) {
                            $('#customer-form').append('<input type="hidden" name="_method" value="PUT">');
                        }
                        if (!$('#customer_id').length) {
                            $('#customer-form').append(`<input type="hidden" id="customer_id" value="${lead.id}">`);
                        } else {
                            $('#customer_id').val(lead.id);
                        }

                        // 3. Populate Primary Info
                        $('#title').val(lead.title).trigger('change');
                        $('#full_name').val(lead.full_name);
                        $('#first_name').val(lead.first_name);
                        $('#last_name').val(lead.last_name);
                        $('#name_with_initials').val(lead.name_with_initials);
                        $('#new_nic').val(lead.new_nic);
                        $('#old_nic').val(lead.old_nic);
                        $('#dob').val(lead.dob);
                        $('#gender').val(lead.gender).trigger('change');
                        $('#civil_status').val(lead.civil_status).trigger('change');

                        // 4. Populate Contacts
                        $('#contact_no_01').val(lead.contact_no_01);
                        $('#contact_no_02').val(lead.contact_no_02);
                        $('#lan_number').val(lead.lan_number);

                        // 5. Populate Locations
                        $('#per_address_line_1').val(lead.per_address_line_1);
                        $('#per_address_line_2').val(lead.per_address_line_2);
                        $('#per_address_line_3').val(lead.per_address_line_3);

                        let same_as = lead.same_as_permanent == 1;
                        $('#same_as_permanent').prop('checked', same_as);
                        if (same_as) {
                            $('#postal_address_line_1').val(lead.per_address_line_1).prop('readonly', true);
                            $('#postal_address_line_2').val(lead.per_address_line_2).prop('readonly', true);
                            $('#postal_address_line_3').val(lead.per_address_line_3).prop('readonly', true);
                        } else {
                            $('#postal_address_line_1').val(lead.postal_address_line_1).prop('readonly', false);
                            $('#postal_address_line_2').val(lead.postal_address_line_2).prop('readonly', false);
                            $('#postal_address_line_3').val(lead.postal_address_line_3).prop('readonly', false);
                        }

                        $('#postal_province').val(lead.postal_province).trigger('change');
                        if (lead.postal_city) {
                            var newOption = new Option(lead.postal_city, lead.postal_city, true, true);
                            $('#postal_city').append(newOption).trigger('change');
                        }

                        $('#latitude').val(lead.latitude);
                        $('#longitude').val(lead.longitude);
                        if (window.updateMapFromInputs) {
                            window.updateMapFromInputs();
                        }

                        // 5.1 Business Address & Location
                        $('#business_category_id').val(lead.business_category_id).trigger('change');
                        $('#bus_address_line_1').val(lead.bus_address_line_1);
                        $('#bus_province').val(lead.bus_province).trigger('change');
                        if (lead.bus_city) {
                            var newOption = new Option(lead.bus_city, lead.bus_city, true, true);
                            $('#bus_city').append(newOption).trigger('change');
                        }
                        $('#bus_latitude').val(lead.bus_latitude);
                        $('#bus_longitude').val(lead.bus_longitude);
                        if (window.updateBusMapFromInputs) {
                            window.updateBusMapFromInputs();
                        }

                        // 6. System Info & Notes
                        $('#customer_code').val(lead.customer_code);
                        $('#route').val(lead.route_id).trigger('change');
                        $('#note').val(lead.notes);

                        // 7. Requested Loan Data
                        $('#loan_amount').val(lead.loan_amount);
                        $('#collection_type').val(lead.collection_type).trigger('change');
                        $('#type').val(lead.type).trigger('change');
                        $('#group_id').val(lead.group_id);

                        // 7. Render dynamic tables (occupations, bank accounts, documents)

                        // Populate Occupations
                        if (lead.occupations && lead.occupations.length > 0) {
                            lead.occupations.forEach((occu, index) => {
                                let typeClass = (occu.is_external || false) ? 'table-info-subtle' : '';
                                let incomeStr = parseFloat(occu.monthly_salary_income || 0).toLocaleString('en-US', {
                                    minimumFractionDigits: 2
                                });
                                let brText = occu.br_no ? `<small class=\"text-muted d-block\">BR: ${occu.br_no}</small>` : '';
                                let ownsBankChecked = occu.owns_bank_account == 1 ? 'checked' : '';
                                let ownsBankCheckbox = (occu.is_external || false) ? `<small class=\"text-primary d-block mt-1\"><i class=\"bi bi-bank me-1\"></i> Owns Bank A/C: ${occu.owns_bank_account == 1 ? 'Yes' : 'No'}</small>` : `
                                                                                                                                                                                                                                                                                                                                                                                                                                    <div class=\"form-check mt-2\">
                                                                                                                                                                                                                                                                                                                                                                                                                                        <input class=\"form-check-input owns-bank-checkbox\" type=\"checkbox\" name=\"occupations[${index}][owns_bank_account]\" value=\"1\" ${ownsBankChecked} id=\"bank_chk_${index}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                        <label class=\"form-check-label small text-muted\" for=\"bank_chk_${index}\">Owns Bank A/C</label>
                                                                                                                                                                                                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                `;

                                let fromDate = occu.from_date || '';
                                let toDate = occu.to_date || 'Present';

                                let hiddenFields = (occu.is_external || false) ? '' : `
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][type]\" value=\"${occu.type || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][br_no]\" value=\"${occu.br_no || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][business_address_01]\" value=\"${occu.business_address_01 || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][business_address_02]\" value=\"${occu.business_address_02 || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][business_address_03]\" value=\"${occu.business_address_03 || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][city]\" value=\"${occu.city || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][province]\" value=\"${occu.province || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][contact_no]\" value=\"${occu.contact_no || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][email]\" value=\"${occu.email || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][latitude]\" value=\"${occu.latitude || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][longitude]\" value=\"${occu.longitude || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][business_started_year]\" value=\"${occu.business_started_year || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][designation]\" value=\"${occu.designation || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][monthly_salary_income]\" value=\"${occu.monthly_salary_income || 0}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][from_date]\" value=\"${occu.from_date || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <input type=\"hidden\" name=\"occupations[${index}][to_date]\" value=\"${occu.to_date || ''}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                `;

                                let tr = `
                                                                                                                                                                                                                                                                                                                                                                                                                                    <tr data-index=\"${index}\" class=\"${typeClass}\">
                                                                                                                                                                                                                                                                                                                                                                                                                                        <td class=\"ps-3\">
                                                                                                                                                                                                                                                                                                                                                                                                                                            <span class=\"badge bg-white shadow-sm text-primary border px-3 py-2 rounded-pill\">${occu.type || ''}</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                        </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                        <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                            <div class=\"fw-bold text-dark\">${occu.designation || ''}</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                            ${brText}
                                                                                                                                                                                                                                                                                                                                                                                                                                            ${ownsBankCheckbox}
                                                                                                                                                                                                                                                                                                                                                                                                                                        </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                        <td class=\"text-end fw-bold text-primary\">
                                                                                                                                                                                                                                                                                                                                                                                                                                            Rs. ${incomeStr}
                                                                                                                                                                                                                                                                                                                                                                                                                                        </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                        <td>
                                                                                                                                                                                                                                                                                                                                                                                                                                            <span class=\"text-muted small\">${fromDate}</span> <i class=\"bi bi-arrow-right mx-1 small opacity-50\"></i> <span class=\"text-muted small\">${toDate}</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                        </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                        <td class=\"text-center pe-3\">
                                                                                                                                                                                                                                                                                                                                                                                                                                            ${hiddenFields}
                                                                                                                                                                                                                                                                                                                                                                                                                                             <button type=\"button\" class=\"btn btn-icon btn-sm btn-light-primary js-view-occupation rounded-circle me-1\" data-occ='${JSON.stringify(occu)}'><i class=\"bi bi-eye\"></i></button>
                                                                                                                                                                                                                                                                                                                                                                                                                                             <button type=\"button\" class=\"btn btn-icon btn-sm btn-light-warning js-edit-occupation rounded-circle me-1\" data-index=\"${index}\"><i class=\"bi bi-pencil-square\"></i></button>
                                                                                                                                                                                                                                                                                                                                                                                                                                             <button type=\"button\" class=\"btn btn-icon btn-light-danger remove-occu-btn rounded-circle\"><i class=\"bi bi-trash\"></i></button>
                                                                                                                                                                                                                                                                                                                                                                                                                                        </td>
                                                                                                                                                                                                                                                                                                                                                                                                                                    </tr>
                                                                                                                                                                                                                                                                                                                                                                                                                                `;
                                $('#occupation_table tbody').append(tr);
                            });
                        }

                        // Populate Bank Accounts
                        if (lead.bank_accounts && lead.bank_accounts.length > 0) {
                            $.ajax({
                                url: '/lk-live/banks',
                                type: 'GET',
                                success: function(bankRes) {
                                    let apiBanks = bankRes.results || [];
                                    lead.bank_accounts.forEach((bank, index) => {
                                        let isExternal = bank.is_external || false;
                                        let tr = '';
                                        if (isExternal) {
                                            tr = `
                                                                                                                                                                                                                                                <tr>
                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                        <div class="fw-bold small text-dark">${bank.bank_name || ''}</div>
                                                                                                                                                                                                                                                        <div class="text-muted" style="font-size: 0.7rem;">${bank.account_number || ''}</div>
                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                    <td class="text-end pe-0 align-middle">
                                                                                                                                                                                                                                                        <button type="button" class="btn btn-icon btn-sm btn-light-danger rounded-circle" onclick="$(this).closest('tr').remove()"><i class="bi bi-trash"></i></button>
                                                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                                                </tr>
                                                                                                                                                                                                                                            `;
                                        } else {
                                            let bankOptions = '<option value="">Choose Institution...</option>';
                                            apiBanks.forEach(function(apiBank) {
                                                let isSelected = false;
                                                if (bank.bank_name && (apiBank.text.trim().toLowerCase() === bank.bank_name.trim().toLowerCase() || apiBank.name.trim().toLowerCase() === bank.bank_name.trim().toLowerCase())) {
                                                    isSelected = true;
                                                }

                                                let selectedText = isSelected ? 'selected' : '';
                                                bankOptions += '<option value="' + apiBank.id + '" ' + selectedText + '>' + apiBank.text + '</option>';
                                            });

                                            tr = `
                                                                                                                                                                                                                                                <tr>
                                                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                                                        <div class="mb-2">
                                                                                                                                                                                                                                                            <select name="bank_accounts[${index}][bank_code]" class="form-select-modern form-select-sm bg-white bank-code-select" onchange="$(this).closest('td').find('.bank-name-input').val($(this).find('option:selected').text())">
                                                                                                                                                                                                                                                                ${bankOptions}
                                                                                                                                                                                                                                                            </select>
                                                                                                                                                                                                                                                            <input type="hidden" class="bank-name-input" name="bank_accounts[${index}][bank_name]" value="${bank.bank_name || ''}">
                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                        <div class="row g-2 mb-2">
                                                                                                                                                                                                                                                            <div class="col-6">
                                                                                                                                                                                                                                                                <input type="number" name="bank_accounts[${index}][account_no]" class="form-control-modern form-control-sm" placeholder="Account Number" value="${bank.account_number || ''}">
                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                            <div class="col-6">
                                                                                                                                                                                                                                                                <select class="form-select-modern form-select-sm bg-white branch-code-select">
                                                                                                                                                                                                                                                                    ${bank.branch ? `<option value="${bank.branch}" selected>${bank.branch}</option>` : '<option value="">Select Branch</option>'}
                                                                                                                                                                                                                                                            </select>
                                                                                                                                                                                                                                                            <input type="hidden" class="branch-name-input" name="bank_accounts[${index}][branch]" value="${bank.branch || ''}">
                                                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                    <div>
                                                                                                                                                                                                                                                        <input type="text" name="bank_accounts[${index}][account_name]" class="form-control-modern form-control-sm" placeholder="Beneficiary Account Name" value="${bank.account_name || ''}">
                                                                                                                                                                                                                                                    </div>
                                                                                                                                                                                                                                                </td>
                                                                                                                                                                                                                                                <td class="text-end pe-0 align-middle">
                                                                                                                                                                                                                                                    <button type="button" class="btn btn-icon btn-sm btn-light-danger rounded-circle" onclick="$(this).closest('tr').remove()"><i class="bi bi-trash"></i></button>
                                                                                                                                                                                                                                                </td>
                                                                                                                                                                                                                                            </tr>
                                                                                                                                                                                                                                        `;
                                        }
                                        $('#bank_table tbody').append(tr);
                                    });

                                    // Initialize select2 for all populated bank selects
                                    $('#bank_table .bank-code-select').each(function() {
                                        $(this).select2({
                                            dropdownParent: $('#editLeadModal'),
                                            width: '100%'
                                        }).on('select2:select', function(e) {
                                            const code = e.params.data.id || '';
                                            const $row = $(this).closest('tr');
                                            const $branchSelect = $row.find('.branch-code-select');

                                            $branchSelect.prop('disabled', false).val(null).trigger('change').select2({
                                                dropdownParent: $('#editLeadModal'),
                                                placeholder: 'Select Branch',
                                                width: '100%',
                                                ajax: {
                                                    url: `/lk-live/banks/${code}/branches`,
                                                    dataType: 'json',
                                                    delay: 200,
                                                    data: (params) => ({
                                                        q: params.term || ""
                                                    }),
                                                    processResults: (data) => ({
                                                        results: (data.results || []).map((item) => ({
                                                            id: item.branch_name,
                                                            text: `${item.branch_name} (${item.branch_code})`,
                                                            branch_name: item.branch_name,
                                                        })),
                                                    })
                                                }
                                            }).on('select2:select', function(ev) {
                                                $row.find('.branch-name-input').val(ev.params.data.branch_name);
                                            });
                                        });
                                    });

                                    // Initialize existing branch selects
                                    $('#bank_table .branch-code-select').select2({
                                        dropdownParent: $('#editLeadModal'),
                                        width: '100%'
                                    }).on('select2:select', function(ev) {
                                        $(this).closest('tr').find('.branch-name-input').val(ev.params.data.branch_name || ev.params.data.id);
                                    });
                                }
                            });
                        }

                        // Populate Documents
                        let validDocTypes = [];
                        $('#document_type_select option').each(function() {
                            if ($(this).val()) {
                                validDocTypes.push($(this).val());
                            }
                        });

                        $('#documenttable tbody').empty();

                        if (lead.images && lead.images.length > 0) {
                            lead.images.forEach((img, index) => {
                                let displayType = img.image_type || 'Document';

                                if (img.image_path) {
                                    let fullPath = `/storage/${img.image_path}`;
                                    let isVideo = /\\.(mp4|webm|ogg|mov)$/i.test(img.image_path);
                                    let thumbHtml = isVideo ? '<br><span class="badge bg-secondary mt-1">Video</span>' : `<br> <img src="${fullPath}" class="img-thumbnail mt-1" style="height: 50px;" onerror="this.src='/storage/images/placeholder.png';">`;

                                    // Use customerDocuments as expected by store/update (and as added by customer.js)
                                    let tr = `
                                                                                                                                                                                            <tr>
                                                                                                                                                                                                <td class="ps-3 py-3">
                                                                                                                                                                                                    <div class="d-flex align-items-center">
                                                                                                                                                                                                        <i class="bi bi-file-earmark-text text-primary me-3 fs-4"></i>
                                                                                                                                                                                                        <span class="fw-semibold text-dark">${displayType}</span>
                                                                                                                                                                                                    </div>
                                                                                                                                                                                                    <input type="hidden" name="customerDocuments[${index}][name]" value="${displayType}">
                                                                                                                                                                                                        ${thumbHtml}
                                                                                                                                                                                                </td>
                                                                                                                                                                                                <td class="text-end pe-3 py-3">
                                                                                                                                                                                                    <div class="d-flex gap-2 justify-content-end">
                                                                                                                                                                                                        <a href="${fullPath}" target="_blank" class="btn btn-sm btn-modern-light rounded-circle px-2 py-1"><i class="bi bi-eye text-primary"></i></a>
                                                                                                                                                                                                        <button type="button" class="btn btn-sm btn-modern-light rounded-circle px-2 py-1" onclick="markImageForDeletion(this, ${img.id})"><i class="bi bi-trash text-danger"></i></button>
                                                                                                                                                                                                    </div>
                                                                                                                                                                                                </td>
                                                                                                                                                                                            </tr>
                                                                                                                                                                                        `;
                                    $('#documenttable tbody').append(tr);
                                }
                            });
                        }

                        // 8. Populate Visit & Agreement Data
                        if (lead.first_visit) {
                            $('#edit-first-visit-id').val(lead.first_visit.id);
                            $('#edit-first-visit-scheduled-date').val(lead.first_visit.first_visit_sheduled_date);
                            $('#edit-first-visit-visited-date').val(lead.first_visit.first_visit_visited_date);
                            $('#edit-first-visit-latitude').val(lead.first_visit.first_visit_latitude);
                            $('#edit-first-visit-longitude').val(lead.first_visit.first_visit_longitude);
                            $('#edit-first-visit-location-mismatch').val(lead.first_visit.location_mismatch_status);
                            $('#edit-first-visit-visited-status').val(lead.first_visit.first_visit_visited || 0);
                        }

                        if (lead.second_visit) {
                            $('#edit-second-visit-id').val(lead.second_visit.id);
                            $('#edit-second-visit-location').val(lead.second_visit.second_visit_location);
                            $('#edit-second-visit-visited-date').val(lead.second_visit.second_visit_visited_date);
                            $('#edit-second-visit-approval-status').val(lead.second_visit.second_visit_aprroval_status);
                            $('#edit-second-visit-approve-amount').val(lead.second_visit.approve_amount);
                            $('#edit-second-visit-stock-value').val(lead.second_visit.customer_stock_value);
                        }

                        if (lead.agreement_signing) {
                            $('#edit-agreement-id').val(lead.agreement_signing.id);
                            $('#edit-agreement-signing-date').val(lead.agreement_signing.agreement_signing_date);
                            $('#edit-agreement-location').val(lead.agreement_signing.location);
                            $('#edit-agreement-comment').val(lead.agreement_signing.comment);
                        }

                        // Render Comments in Edit Modal
                        let editCommentsContainer = $('#edit-comments-container');
                        editCommentsContainer.empty();
                        if (lead.comments && lead.comments.length > 0) {
                            $('#edit-comments-empty').hide();
                            editCommentsContainer.removeClass('d-none').show();
                            lead.comments.forEach(comment => {
                                let uploader = comment.uploader ? comment.uploader.Full_Name : 'System';
                                let date = new Date(comment.created_at).toLocaleString();
                                editCommentsContainer.append(`
                                                                                                                                                                                            <div class="mb-3 pb-3 border-bottom">
                                                                                                                                                                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                                                                                                                                                                    <span class="fw-bold small">${uploader}</span>
                                                                                                                                                                                                    <span class="text-muted" style="font-size: 0.7rem;">${date}</span>
                                                                                                                                                                                                </div>
                                                                                                                                                                                                <div class="text-dark small">${comment.text}</div>
                                                                                                                                                                                                <div class="text-muted mt-1" style="font-size: 0.65rem;">Stage: <span class="text-uppercase">${comment.stage}</span></div>
                                                                                                                                                                                            </div>
                                                                                                                                                                                            `);
                            });
                        } else {
                            editCommentsContainer.hide();
                            $('#edit-comments-empty').show();
                        }


                        let modal = new bootstrap.Modal(document.getElementById('editLeadModal'));
                        modal.show();


                        // Trigger map idle fix when shown
                        $('#editLeadModal').off('shown.bs.modal').on('shown.bs.modal', function() {
                            initLeafletMap();
                            initBusMap();
                            if (editMap) {
                                editMap.invalidateSize();
                                if (lead.latitude && lead.longitude) {
                                    let pos = [parseFloat(lead.latitude), parseFloat(lead.longitude)];
                                    editMap.setView(pos, 15);
                                    if (editMarker) editMarker.setLatLng(pos);
                                }
                            }
                        });


                    }
                }
            });
        });

        // Add Bank Row in Edit Modal
        $('#addBankBtnEditModal').off('click').on('click', function() {
            var bankCode = $('#edit_modal_bank_name').val();
            var bankName = $('#edit_modal_bank_name option:selected').text();
            if (!bankCode) bankName = '';
            var accountName = $('#edit_modal_account_name').val();
            var accountNumber = $('#edit_modal_account_number').val();
            var branchCode = $('#edit_modal_branch_name').val() || $('#edit_modal_branch option:selected').text();

            if (!bankCode || !accountName || !accountNumber) {
                Swal.fire("Error", "Please fill all bank details", "error");
                return;
            }

            var index = new Date().getTime();

            $.ajax({
                url: '/lk-live/banks',
                type: 'GET',
                success: function(bankRes) {
                    let apiBanks = bankRes.results || [];
                    let bankOptions = '<option value="">Choose Institution...</option>';
                    apiBanks.forEach(function(apiBank) {
                        let isSelected = false;
                        if (bankName && (apiBank.text.trim().toLowerCase() === bankName.trim().toLowerCase() || apiBank.name.trim().toLowerCase() === bankName.trim().toLowerCase())) {
                            isSelected = true;
                        }
                        let selectedText = isSelected ? 'selected' : '';
                        bankOptions += '<option value="' + apiBank.id + '" ' + selectedText + '>' + apiBank.text + '</option>';
                    });

                    var tr = `
                                                                                                                                                                                                                <tr>
                                                                                                                                                                                                                    <td>
                                                                                                                                                                                                                        <div class="mb-2">
                                                                                                                                                                                                                            <select name="bank_accounts[${index}][bank_code]" class="form-select-modern form-select-sm bg-white bank-code-select" onchange="$(this).closest('td').find('.bank-name-input').val($(this).find('option:selected').text())">
                                                                                                                                                                                                                                ${bankOptions}
                                                                                                                                                                                                                            </select>
                                                                                                                                                                                                                            <input type="hidden" class="bank-name-input" name="bank_accounts[${index}][bank_name]" value="${bankName}">
                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                        <div class="row g-2 mb-2">
                                                                                                                                                                                                                            <div class="col-6">
                                                                                                                                                                                                                                <input type="number" name="bank_accounts[${index}][account_no]" class="form-control-modern form-control-sm" placeholder="Account Number" value="${accountNumber}">
                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                            <div class="col-6">
                                                                                                                                                                                                                                <select class="form-select-modern form-select-sm bg-white branch-code-select">
                                                                                                                                                                                                                                    <option value="${branchCode}" selected>${branchCode}</option>
                                                                                                                                                                                                                                </select>
                                                                                                                                                                                                                                <input type="hidden" class="branch-name-input" name="bank_accounts[${index}][branch]" value="${branchCode}">
                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                        <div>
                                                                                                                                                                                                                            <input type="text" name="bank_accounts[${index}][account_name]" class="form-control-modern form-control-sm" placeholder="Beneficiary Account Name" value="${accountName}">
                                                                                                                                                                                                                        </div>
                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                    <td class="text-end pe-0 align-middle">
                                                                                                                                                                                                                        <button type="button" class="btn btn-icon btn-sm btn-light-danger rounded-circle" onclick="$(this).closest('tr').remove()"><i class="bi bi-trash"></i></button>
                                                                                                                                                                                                                    </td>
                                                                                                                                                                                                                </tr>
                                                                                                                                                                                                            `;

                    $('#bank_table tbody').append(tr);

                    // Initialize select2 on the newly added row
                    var $newRow = $('#bank_table tbody tr:last-child');
                    $newRow.find('.bank-code-select').select2({
                        dropdownParent: $('#editLeadModal'),
                        width: '100%'
                    }).on('select2:select', function(e) {
                        const code = e.params.data.id || '';
                        const $branchSelect = $newRow.find('.branch-code-select');

                        $branchSelect.prop('disabled', false).val(null).trigger('change').select2({
                            dropdownParent: $('#editLeadModal'),
                            placeholder: 'Select Branch',
                            width: '100%',
                            ajax: {
                                url: `/lk-live/banks/${code}/branches`,
                                dataType: 'json',
                                delay: 200,
                                data: (params) => ({
                                    q: params.term || ""
                                }),
                                processResults: (data) => ({
                                    results: (data.results || []).map((item) => ({
                                        id: item.branch_name,
                                        text: `${item.branch_name} (${item.branch_code})`,
                                        branch_name: item.branch_name,
                                    })),
                                })
                            }
                        }).on('select2:select', function(ev) {
                            $newRow.find('.branch-name-input').val(ev.params.data.branch_name);
                        });
                    });

                    $newRow.find('.branch-code-select').select2({
                        dropdownParent: $('#editLeadModal'),
                        width: '100%'
                    });

                    // Clear inputs
                    $("#edit_modal_bank_name").val(null).trigger("change");
                    $("#edit_modal_account_name").val("");
                    $("#edit_modal_account_number").val("");
                    $("#edit_modal_branch").val(null).trigger("change").prop("disabled", true).empty();
                    $("#edit_modal_branch_name").val("");
                }
            });

            Toast.fire({
                icon: "success",
                title: "Bank Account added to list",
            });
        });

        window.addEditComment = function() {
            let leadId = $('#customer_id').val();
            let text = $('#edit-new-comment-text').val().trim();
            if (!text) {
                Swal.fire('Error', 'Please enter a comment', 'error');
                return;
            }

            $.ajax({
                url: `/leads/${leadId}/add-comment`,
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    text: text,
                    stage: 'edit_stage'
                },
                success: function(res) {
                    if (res.success) {
                        $('#edit-new-comment-text').val('');
                        Toast.fire({
                            icon: 'success',
                            title: 'Comment added'
                        });

                        // Append new comment to list
                        let comment = res.comment;
                        let uploader = comment.uploader ? comment.uploader.Full_Name : 'System';
                        let date = new Date(comment.created_at).toLocaleString();
                        $('#edit-comments-empty').hide();
                        $('#edit-comments-container').removeClass('d-none').show().prepend(`
                                                                                                                                                                                                                                                                                                                                                                                                                            <div class="mb-3 pb-3 border-bottom">
                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="d-flex justify-content-between align-items-center mb-1">
                                                                                                                                                                                                                                                                                                                                                                                                                                    <span class="fw-bold small">${uploader}</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                    <span class="text-muted" style="font-size: 0.7rem;">${date}</span>
                                                                                                                                                                                                                                                                                                                                                                                                                                </div>
                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="text-dark small">${comment.text}</div>
                                                                                                                                                                                                                                                                                                                                                                                                                                <div class="text-muted mt-1" style="font-size: 0.65rem;">Stage: <span class="text-uppercase">${comment.stage}</span></div>
                                                                                                                                                                                                                                                                                                                                                                                                                            </div>
                                                                                                                                                                                                                                                                                                                                                                                                                        `);
                    } else {
                        Swal.fire('Error', res.message || 'Failed to add comment', 'error');
                    }
                },
                error: function(xhr) {
                    Swal.fire('Error', 'An error occurred while adding the comment', 'error');
                }
            });
        };
    });

    // Leaflet and Geoapify Integration
    let editMap, editMarker, autocompleteInput;

    function initLeafletMap() {
        if (editMap) return;

        let defaultLatNum = parseFloat($('#latitude').val()) || 6.9271;
        let defaultLngNum = parseFloat($('#longitude').val()) || 79.8612;
        const defaultLocation = [defaultLatNum, defaultLngNum];

        let mapEl = document.getElementById("location_map");
        if (!mapEl) return;

        editMap = L.map('location_map').setView(defaultLocation, $('#latitude').val() ? 15 : 8);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(editMap);

        // Add Custom Fullscreen Control
        let fsControl = L.control({
            position: 'topleft'
        });
        fsControl.onAdd = function(map) {
            let div = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
            div.innerHTML = '<a href="#" title="Toggle Fullscreen" role="button" aria-label="Toggle Fullscreen" style="display: flex; align-items: center; justify-content: center; text-decoration: none; color: black;"><i class="bi bi-arrows-fullscreen"></i></a>';
            div.onclick = function(e) {
                e.preventDefault();
                e.stopPropagation();
                let container = document.getElementById('location_map');
                if (!document.fullscreenElement) {
                    if (container.requestFullscreen) {
                        container.requestFullscreen();
                    } else if (container.webkitRequestFullscreen) {
                        container.webkitRequestFullscreen();
                    } else if (container.msRequestFullscreen) {
                        container.msRequestFullscreen();
                    }
                } else {
                    if (document.exitFullscreen) {
                        document.exitFullscreen();
                    } else if (document.webkitExitFullscreen) {
                        document.webkitExitFullscreen();
                    } else if (document.msExitFullscreen) {
                        document.msExitFullscreen();
                    }
                }
            }
            return div;
        };
        fsControl.addTo(editMap);

        document.addEventListener("fullscreenchange", function() {
            setTimeout(function() {
                editMap.invalidateSize();
            }, 200);
        });

        editMarker = L.marker(defaultLocation, {
            draggable: true
        }).addTo(editMap);

        editMarker.on('dragend', function(e) {
            const pos = editMarker.getLatLng();
            updateCoordinates(pos.lat, pos.lng);
            geocodePosition(pos.lat, pos.lng);
        });

        editMap.on('click', function(e) {
            editMarker.setLatLng(e.latlng);
            updateCoordinates(e.latlng.lat, e.latlng.lng);
            geocodePosition(e.latlng.lat, e.latlng.lng);
        });

        // Geoapify Autocomplete
        if (typeof autocomplete !== 'undefined' && autocomplete.GeocoderAutocomplete) {
            let autocompleteContainer = document.getElementById("autocomplete");
            if (autocompleteContainer) {
                autocompleteContainer.innerHTML = '';
                autocompleteInput = new autocomplete.GeocoderAutocomplete(
                    autocompleteContainer,
                    "{{ config('services.geoapify.api_key') }}", {
                        placeholder: "Search address...",
                        type: "amenity",
                        limit: 5,
                        lang: "en",
                        format: "json"
                    }
                );

                autocompleteInput.on('select', (location) => {
                    if (location) {
                        const lat = location.properties.lat;
                        const lng = location.properties.lon;
                        document.getElementById('latitude').value = lat;
                        document.getElementById('longitude').value = lng;

                        if (editMap && editMarker) {
                            editMap.setView([lat, lng], 15);
                            editMarker.setLatLng([lat, lng]);
                        }
                        if (typeof geocodePosition === 'function') {
                            geocodePosition(lat, lng);
                        }
                    }
                });
            }
        }
    }

    function updateCoordinates(lat, lng) {
        document.getElementById('latitude').value = lat;
        document.getElementById('longitude').value = lng;
    }

    function updateMapFromInputs() {
        const latVal = parseFloat(document.getElementById('latitude').value);
        const lngVal = parseFloat(document.getElementById('longitude').value);

        if (!isNaN(latVal) && !isNaN(lngVal) && latVal >= -90 && latVal <= 90 && lngVal >= -180 && lngVal <= 180) {
            if (editMap && editMarker) {
                editMap.setView([latVal, lngVal], 15);
                editMarker.setLatLng([latVal, lngVal]);
            }
            if (autocompleteInput) {
                autocompleteInput.setValue('');
            }
        }
    }
    window.updateMapFromInputs = updateMapFromInputs;

    function geocodePosition(lat, lng) {
        const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`;
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data && data.display_name) {
                    if (autocompleteInput) {
                        autocompleteInput.setValue(data.display_name);
                    }
                    extractProvinceFromNominatim(data.address);
                }
            })
            .catch(err => console.error("Geocoding error:", err));
    }

    function extractProvinceFromNominatim(address) {
        if (!address) return;
        const provinceName = address.state || address.region || address.province || "";
        if (provinceName) {
            const provinceSelect = document.getElementById('postal_province');
            if (provinceSelect) {
                for (let i = 0; i < provinceSelect.options.length; i++) {
                    const optionText = provinceSelect.options[i].text.trim().toLowerCase();
                    const cleanProvName = provinceName.replace('Province', '').trim().toLowerCase();
                    if (optionText.includes(cleanProvName) || cleanProvName.includes(optionText) || optionText === provinceName.toLowerCase()) {
                        if ($(provinceSelect).val() != provinceSelect.options[i].value) {
                            $(provinceSelect).val(provinceSelect.options[i].value).trigger('change');
                        }
                        break;
                    }
                }
            }
        }
    }

    // Current location button for edit modal
    document.getElementById('btn_get_current_loc')?.addEventListener('click', () => {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    if (editMap && editMarker) {
                        editMap.setView([lat, lng], 15);
                        editMarker.setLatLng([lat, lng]);
                        updateCoordinates(lat, lng);
                        geocodePosition(lat, lng);
                    }
                },
                (error) => {
                    alert("Geolocation error: " + error.message);
                }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    });

    document.getElementById('latitude')?.addEventListener('input', updateMapFromInputs);
    document.getElementById('longitude')?.addEventListener('input', updateMapFromInputs);

    // Business Map and Geoapify Integration
    let busMap, busMarker, busAutocompleteInput;

    function initBusMap() {
        if (busMap) return;

        let defaultLatNum = parseFloat($('#bus_latitude').val()) || 6.9271;
        let defaultLngNum = parseFloat($('#bus_longitude').val()) || 79.8612;
        const defaultLocation = [defaultLatNum, defaultLngNum];

        let mapEl = document.getElementById("location_map_bus");
        if (!mapEl) return;

        busMap = L.map('location_map_bus').setView(defaultLocation, $('#bus_latitude').val() ? 15 : 8);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a>'
        }).addTo(busMap);

        // Add Custom Fullscreen Control
        let fsControl = L.control({
            position: 'topleft'
        });
        fsControl.onAdd = function(map) {
            let div = L.DomUtil.create('div', 'leaflet-bar leaflet-control');
            div.innerHTML = '<a href="#" title="Toggle Fullscreen" role="button" aria-label="Toggle Fullscreen" style="display: flex; align-items: center; justify-content: center; text-decoration: none; color: black;"><i class="bi bi-arrows-fullscreen"></i></a>';
            div.onclick = function(e) {
                e.preventDefault();
                e.stopPropagation();
                let container = document.getElementById('location_map_bus');
                if (!document.fullscreenElement) {
                    if (container.requestFullscreen) {
                        container.requestFullscreen();
                    } else if (container.webkitRequestFullscreen) {
                        container.webkitRequestFullscreen();
                    } else if (container.msRequestFullscreen) {
                        container.msRequestFullscreen();
                    }
                } else {
                    if (document.exitFullscreen) {
                        document.exitFullscreen();
                    } else if (document.webkitExitFullscreen) {
                        document.webkitExitFullscreen();
                    } else if (document.msExitFullscreen) {
                        document.msExitFullscreen();
                    }
                }
            }
            return div;
        };
        fsControl.addTo(busMap);

        document.addEventListener("fullscreenchange", function() {
            setTimeout(function() {
                if (busMap) busMap.invalidateSize();
            }, 200);
        });

        busMarker = L.marker(defaultLocation, {
            draggable: true
        }).addTo(busMap);

        busMarker.on('dragend', function(e) {
            const pos = busMarker.getLatLng();
            updateBusCoordinates(pos.lat, pos.lng);
            geocodeBusPosition(pos.lat, pos.lng);
        });

        busMap.on('click', function(e) {
            busMarker.setLatLng(e.latlng);
            updateBusCoordinates(e.latlng.lat, e.latlng.lng);
            geocodeBusPosition(e.latlng.lat, e.latlng.lng);
        });

        // Geoapify Autocomplete for Business
        if (typeof autocomplete !== 'undefined' && autocomplete.GeocoderAutocomplete) {
            let autocompleteContainer = document.getElementById("autocomplete_bus");
            if (autocompleteContainer) {
                autocompleteContainer.innerHTML = '';
                busAutocompleteInput = new autocomplete.GeocoderAutocomplete(
                    autocompleteContainer,
                    "{{ config('services.geoapify.api_key') }}", {
                        placeholder: "Search business address...",
                        type: "amenity",
                        limit: 5,
                        lang: "en",
                        format: "json"
                    }
                );

                busAutocompleteInput.on('select', (location) => {
                    if (location) {
                        const lat = location.properties.lat;
                        const lng = location.properties.lon;
                        document.getElementById('bus_latitude').value = lat;
                        document.getElementById('bus_longitude').value = lng;

                        if (busMap && busMarker) {
                            busMap.setView([lat, lng], 15);
                            busMarker.setLatLng([lat, lng]);
                        }
                        if (typeof geocodeBusPosition === 'function') {
                            geocodeBusPosition(lat, lng);
                        }
                    }
                });
            }
        }
    }

    function updateBusCoordinates(lat, lng) {
        document.getElementById('bus_latitude').value = lat;
        document.getElementById('bus_longitude').value = lng;
    }

    function updateBusMapFromInputs() {
        const latVal = parseFloat(document.getElementById('bus_latitude').value);
        const lngVal = parseFloat(document.getElementById('bus_longitude').value);

        if (!isNaN(latVal) && !isNaN(lngVal) && latVal >= -90 && latVal <= 90 && lngVal >= -180 && lngVal <= 180) {
            if (busMap && busMarker) {
                busMap.setView([latVal, lngVal], 15);
                busMarker.setLatLng([latVal, lngVal]);
            }
            if (busAutocompleteInput) {
                busAutocompleteInput.setValue('');
            }
        }
    }
    window.updateBusMapFromInputs = updateBusMapFromInputs;

    function geocodeBusPosition(lat, lng) {
        const url = `https://nominatim.openstreetmap.org/reverse?format=json&lat=${lat}&lon=${lng}&zoom=18&addressdetails=1`;
        fetch(url)
            .then(response => response.json())
            .then(data => {
                if (data && data.display_name) {
                    if (busAutocompleteInput) {
                        busAutocompleteInput.setValue(data.display_name);
                    }
                    extractBusProvinceFromNominatim(data.address);
                }
            })
            .catch(err => console.error("Geocoding error:", err));
    }

    function extractBusProvinceFromNominatim(address) {
        if (!address) return;
        const provinceName = address.state || address.region || address.province || "";
        if (provinceName) {
            const provinceSelect = document.getElementById('bus_province');
            if (provinceSelect) {
                for (let i = 0; i < provinceSelect.options.length; i++) {
                    const optionText = provinceSelect.options[i].text.trim().toLowerCase();
                    const cleanProvName = provinceName.replace('Province', '').trim().toLowerCase();
                    if (optionText.includes(cleanProvName) || cleanProvName.includes(optionText) || optionText === provinceName.toLowerCase()) {
                        if ($(provinceSelect).val() != provinceSelect.options[i].value) {
                            $(provinceSelect).val(provinceSelect.options[i].value).trigger('change');
                        }
                        break;
                    }
                }
            }
        }
    }

    // Current location button for business map
    document.getElementById('btn_get_current_loc_bus')?.addEventListener('click', () => {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    if (busMap && busMarker) {
                        busMap.setView([lat, lng], 15);
                        busMarker.setLatLng([lat, lng]);
                        updateBusCoordinates(lat, lng);
                        geocodeBusPosition(lat, lng);
                    }
                },
                (error) => {
                    alert("Geolocation error: " + error.message);
                }, {
                    enableHighAccuracy: true,
                    timeout: 10000,
                    maximumAge: 0
                }
            );
        } else {
            alert("Geolocation is not supported by this browser.");
        }
    });

    document.getElementById('bus_latitude')?.addEventListener('input', updateBusMapFromInputs);
    document.getElementById('bus_longitude')?.addEventListener('input', updateBusMapFromInputs);
    let editBusMap, editBusMarker;

    function initEditBusMap(lat, lng) {
        if (editBusMap) {
            editBusMap.remove();
        }

        editBusMap = L.map('location_map_edit_bus').setView([lat, lng], 15);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; OpenStreetMap contributors'
        }).addTo(editBusMap);

        editBusMarker = L.marker([lat, lng], {
            draggable: true
        }).addTo(editBusMap);

        editBusMarker.on('dragend', function(event) {
            const marker = event.target;
            const position = marker.getLatLng();
            $('#edit_bus_latitude').val(position.lat);
            $('#edit_bus_longitude').val(position.lng);
        });

        editBusMap.on('click', function(e) {
            const lat = e.latlng.lat;
            const lng = e.latlng.lng;
            editBusMarker.setLatLng([lat, lng]);
            $('#edit_bus_latitude').val(lat);
            $('#edit_bus_longitude').val(lng);
        });

        setTimeout(() => {
            editBusMap.invalidateSize();
        }, 200);
    }

    $(document).on('click', '.js-edit-occupation', function() {
        const index = $(this).data('index');
        const row = $(this).closest('tr');
        $('#edit_occu_index').val(index);

        // Fetch data from hidden inputs
        const type = row.find(`input[name="occupations[${index}][type]"]`).val();
        const designation = row.find(`input[name="occupations[${index}][designation]"]`).val();
        const income = row.find(`input[name="occupations[${index}][monthly_salary_income]"]`).val();
        const from = row.find(`input[name="occupations[${index}][from_date]"]`).val();
        const to = row.find(`input[name="occupations[${index}][to_date]"]`).val();
        const br_no = row.find(`input[name="occupations[${index}][br_no]"]`).val();
        const cat_id = row.find(`input[name="occupations[${index}][business_category_id]"]`).val();
        const owns_bank = row.find(`input[name="occupations[${index}][owns_bank_account]"]`).val();
        const address = row.find(`input[name="occupations[${index}][business_address_01]"]`).val();
        const province = row.find(`input[name="occupations[${index}][province]"]`).val();
        const city = row.find(`input[name="occupations[${index}][city]"]`).val();
        const contact = row.find(`input[name="occupations[${index}][contact_no]"]`).val();
        const email = row.find(`input[name="occupations[${index}][email]"]`).val();
        const lat = row.find(`input[name="occupations[${index}][latitude]"]`).val() || 6.9271;
        const lng = row.find(`input[name="occupations[${index}][longitude]"]`).val() || 79.8612;
        const started_year = row.find(`input[name="occupations[${index}][business_started_year]"]`).val();

        // Populate Modal
        $('#edit_occu_type').val(type);
        $('#edit_occu_designation').val(designation);
        $('#edit_occu_income').val(income);
        $('#edit_occu_from').val(from);
        $('#edit_occu_to').val(to);

        if (type === 'Own Business') {
            $('.edit-business-only').show();
            $('#edit_occu_br_no').val(br_no);
            $('#edit_business_category_id').val(cat_id);
            $('#edit_occu_owns_bank_account').prop('checked', owns_bank == 1);
            $('#edit_bus_address_line_1').val(address);
            $('#edit_bus_province').val(province).trigger('change');
            if (city) {
                var newOption = new Option(city, city, true, true);
                $('#edit_bus_city').append(newOption).trigger('change');
            }
            $('#edit_occu_contact_no').val(contact);
            $('#edit_occu_email').val(email);
            $('#edit_occu_business_started_year').val(started_year);
            $('#edit_bus_latitude').val(lat);
            $('#edit_bus_longitude').val(lng);

            $('#occupationEditModal').modal('show');
            setTimeout(() => {
                initEditBusMap(parseFloat(lat), parseFloat(lng));
            }, 300);
        } else {
            $('.edit-business-only').hide();
            $('#occupationEditModal').modal('show');
        }
    });

    $('#edit_occu_type').on('change', function() {
        if ($(this).val() === 'Own Business') {
            $('.edit-business-only').show();
            if (editBusMap) {
                setTimeout(() => editBusMap.invalidateSize(), 200);
            } else {
                const lat = $('#edit_bus_latitude').val() || 6.9271;
                const lng = $('#edit_bus_longitude').val() || 79.8612;
                initEditBusMap(parseFloat(lat), parseFloat(lng));
            }
        } else {
            $('.edit-business-only').hide();
        }
    });

    $('#saveEditOccupationBtn').on('click', function() {
        const index = $('#edit_occu_index').val();
        const row = $(`#occupation_table tr[data-index="${index}"]`);

        const type = $('#edit_occu_type').val();
        const designation = $('#edit_occu_designation').val();
        const income = $('#edit_occu_income').val();
        const from = $('#edit_occu_from').val();
        const to = $('#edit_occu_to').val();

        // Update visible row content
        const incomeStr = parseFloat(income || 0).toLocaleString('en-US', {
            minimumFractionDigits: 2
        });
        row.find('td:nth-child(1) span').text(type);
        row.find('td:nth-child(2) .fw-bold').text(designation);
        row.find('td:nth-child(2) .text-muted').remove(); // Clear old BR if type changed

        if (type === 'Own Business') {
            const br_no = $('#edit_occu_br_no').val();
            if (br_no) {
                row.find('td:nth-child(2)').append(`<small class="text-muted d-block">BR: ${br_no}</small>`);
            }
            const ownsBank = $('#edit_occu_owns_bank_account').is(':checked') ? 'Yes' : 'No';
            row.find('td:nth-child(2) .text-primary').html(`<i class="bi bi-bank me-1"></i> Owns Bank A/C: ${ownsBank}`);
        }

        row.find('td:nth-child(3)').text(`Rs. ${incomeStr}`);
        row.find('td:nth-child(4)').html(`<span class="text-muted small">${from}</span> <i class="bi bi-arrow-right mx-1 small opacity-50"></i> <span class="text-muted small">${to || 'Present'}</span>`);

        // Update hidden fields
        row.find(`input[name="occupations[index][type]"]`).val(type); // Note: Fix index in final implementation if needed
        // Actually, the hidden fields in the row have literal names like occupations[0][type]
        // We need to update them properly.

        row.find(`input[name^="occupations[${index}][type]"]`).val(type);
        row.find(`input[name^="occupations[${index}][designation]"]`).val(designation);
        row.find(`input[name^="occupations[${index}][monthly_salary_income]"]`).val(income);
        row.find(`input[name^="occupations[${index}][from_date]"]`).val(from);
        row.find(`input[name^="occupations[${index}][to_date]"]`).val(to);

        if (type === 'Own Business') {
            row.find(`input[name^="occupations[${index}][br_no]"]`).val($('#edit_occu_br_no').val());
            row.find(`input[name^="occupations[${index}][business_category_id]"]`).val($('#edit_business_category_id').val());
            row.find(`input[name^="occupations[${index}][owns_bank_account]"]`).val($('#edit_occu_owns_bank_account').is(':checked') ? '1' : '0');
            row.find(`input[name^="occupations[${index}][business_address_01]"]`).val($('#edit_bus_address_line_1').val());
            row.find(`input[name^="occupations[${index}][province]"]`).val($('#edit_bus_province').val());
            row.find(`input[name^="occupations[${index}][city]"]`).val($('#edit_bus_city').val());
            row.find(`input[name^="occupations[${index}][contact_no]"]`).val($('#edit_occu_contact_no').val());
            row.find(`input[name^="occupations[${index}][email]"]`).val($('#edit_occu_email').val());
            row.find(`input[name^="occupations[${index}][latitude]"]`).val($('#edit_bus_latitude').val());
            row.find(`input[name^="occupations[${index}][longitude]"]`).val($('#edit_bus_longitude').val());
            row.find(`input[name^="occupations[${index}][business_started_year]"]`).val($('#edit_occu_business_started_year').val());
        }

        $('#occupationEditModal').modal('hide');
    });

    // Current location for edit map
    $('#btn_get_current_loc_edit_bus').on('click', function() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition((position) => {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;
                if (editBusMap && editBusMarker) {
                    editBusMap.setView([lat, lng], 15);
                    editBusMarker.setLatLng([lat, lng]);
                    $('#edit_bus_latitude').val(lat);
                    $('#edit_bus_longitude').val(lng);
                }
            });
        }
    });

    // --- Assign Route & Collector Logic ---

    // 1. Open Modal & Populate Data
    $(document).on('click', '.js-assign-route', function() {
        const btn = $(this);
        const leadId = btn.data('id');
        const leadInfo = btn.data('lead-info');
        const currentRouteId = btn.data('route-id');

        // Reset form
        $('#assignRouteForm')[0].reset();
        $('#assign_lead_id').val(leadId);
        $('#assign_lead_info').val(leadInfo);

        // Clear options
        $('#assign_route_id').empty().append('<option value="">Loading routes...</option>');
        $('#assign_collector_id').empty().append('<option value="">Loading collectors...</option>');

        // Show modal immediately
        const modal = new bootstrap.Modal(document.getElementById('assignRouteModal'));
        modal.show();

        // Fetch Routes via POST
        $.ajax({
            url: "{{ route('leads.assign.routes') }}",
            type: 'POST',
            data: {
                _token: "{{ csrf_token() }}",
                id: leadId
            },
            success: function(response) { // 📦 'response' now contains our two keys
                let routeSelect = $('#assign_route_id');
                routeSelect.empty().append('<option value="">Select Route</option>');

                // ✅ Loop through the routes array inside the response
                response.routes.forEach(function(route) {
                    // ✅ Compare against the current_route_id sent from the server
                    let selected = (response.current_route_id == route.id_route) ? 'selected' : '';
                    routeSelect.append(`<option value="${route.id_route}" ${selected}>${route.name}</option>`);
                });

                routeSelect.select2({
                    dropdownParent: $('#assignRouteModal .modal-content'),
                    width: '100%',
                    placeholder: 'Select Route'
                });
            },
            error: function() {
                Swal.fire('Error', 'Failed to load routes', 'error');
            }
        });

        // Fetch Collectors via POST
        $.ajax({
            url: "{{ route('leads.assign.collectors') }}", // Using your existing route name
            type: 'POST', // 🔄 Changed from GET to POST
            data: {
                _token: "{{ csrf_token() }}", // 🛡️ Required for POST
                id: leadId // 🆔 Sending lead ID to get the current assignment
            },
            success: function(response) {
                let collectorSelect = $('#assign_collector_id');
                collectorSelect.empty().append('<option value="">Select Collector</option>');

                // ✅ Accessing the collectors array from the new response object
                response.collectors.forEach(function(collector) {
                    // ✅ Compare with the current_collector_id sent from the server
                    let selected = (response.current_collector_id == collector.id) ? 'selected' : '';
                    collectorSelect.append(`<option value="${collector.id}" ${selected}>${collector.Full_Name}</option>`);
                });

                collectorSelect.select2({
                    dropdownParent: $('#assignRouteModal .modal-content'),
                    width: '100%',
                    placeholder: 'Select Collector'
                });
            },
            error: function() {
                Swal.fire('Error', 'Failed to load collectors', 'error');
            }
        });
    });

    // 2. Save Assignment
    $('#btnSaveAssignRoute').on('click', function() {
        const leadId = $('#assign_lead_id').val();
        const routeId = $('#assign_route_id').val();
        const collectorId = $('#assign_collector_id').val();

        if (!routeId || !collectorId) {
            Swal.fire('Warning', 'Please select both Route and Collector.', 'warning');
            return;
        }

        $(this).prop('disabled', true).html('<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Saving...');

        $.ajax({
            url: "{{ route('leads.assignCollector') }}",
            type: 'POST',
            data: {
                lead_id: leadId,
                route_id: routeId,
                collector_id: collectorId
            },
            success: function(response) {
                if (response.success) {
                    bootstrap.Modal.getInstance(document.getElementById('assignRouteModal')).hide();
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: response.message,
                        showConfirmButton: false,
                        timer: 3000
                    });
                    // Reload DataTables
                    if (window.table) {
                        window.table.ajax.reload(null, false);
                    } else if ($('#product-table').DataTable()) {
                        $('#product-table').DataTable().ajax.reload(null, false);
                    }
                } else {
                    Swal.fire('Error', 'Failed to assign collector', 'error');
                }
            },
            error: function(xhr) {
                let errorMsg = 'An error occurred';
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errorMsg = xhr.responseJSON.message;
                }
                Swal.fire('Error', errorMsg, 'error');
            },
            complete: function() {
                $('#btnSaveAssignRoute').prop('disabled', false).html('<i class="bi bi-save me-1"></i> Save Assignment');
            }
        });
    });
</script>

<link rel="stylesheet" type="text/css"
    href="https://cdn.jsdelivr.net/npm/@geoapify/geocoder-autocomplete@^1/styles/minimal.css">
<script src="https://cdn.jsdelivr.net/npm/@geoapify/geocoder-autocomplete@^1/dist/index.min.js"></script>

<style>
    .autocomplete-container {
        position: relative;
        width: 100%;
    }

    .geoapify-autocomplete-input {
        width: 100%;
        padding: 10px;
        border: 1px solid #ccc;
        border-radius: 4px;
    }

    /* Ensure Leaflet controls are above content */
    .leaflet-control-container .leaflet-top,
    .leaflet-control-container .leaflet-bottom {
        z-index: 1000;
    }
</style>
@endsection