@extends('layout.admin')

@section('head')
<link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.1.3/css/bootstrap.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css">
<meta name="session-branch" content="{{ (int)session('branch_id') }}">

<link rel="stylesheet" href="{{ asset('css/global-modern.css') }}">
<style>
    .nav-pills .nav-link { color: var(--asipiya-slate-600); border-radius: 8px; transition: all 0.2s ease; border: 1px solid transparent; }
    .nav-pills .nav-link:hover { background-color: var(--asipiya-slate-100); color: var(--asipiya-primary); }
    .nav-pills .nav-link.active { background-color: var(--asipiya-primary) !important; color: #ffffff !important; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.2); }
    .nav-pills .nav-link i { width: 24px; }
    .card-modern .section-header i { background: var(--asipiya-primary-soft); color: var(--asipiya-primary); padding: 10px; border-radius: 8px; }
    .custom-checkbox-modern .form-check-input { width: 1.25em; height: 1.25em; border: 2px solid var(--asipiya-slate-300); border-radius: 4px; transition: all 0.2s ease-in-out; }
    .custom-checkbox-modern .form-check-input:checked { background-color: var(--asipiya-primary); border-color: var(--asipiya-primary); }
    .form-switch .form-check-input { width: 2.5em !important; height: 1.25em !important; border-radius: 2em !important; }
    .grid-document-list { background: #fdfdfd; border-radius: 12px; padding: 5px; }
    .btn-asipiya-primary { background-color: var(--asipiya-primary) !important; color: #fff !important; font-weight: 600; border-radius: 8px; }
    .day-selector-btn { padding: 8px 12px; font-size: 0.9rem; border: none !important; background: transparent !important; color: var(--asipiya-slate-400) !important; font-weight: 600; cursor: pointer; }
    .day-selector-btn.btn-asipiya-primary { color: var(--asipiya-primary) !important; background: transparent !important; font-weight: 800 !important; position: relative; }
    .day-selector-btn.btn-asipiya-primary::after { content: ''; position: absolute; bottom: 5px; left: 25%; width: 50%; height: 2px; background: var(--asipiya-primary); }
</style>
@endsection

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-3">
            <div class="card-modern p-4">
                <div class="mb-4">
                    <h4 class="fw-bold mb-1">Admin Settings</h4>
                    <span class="text-uppercase text-muted small fw-bold">Configuration Panel</span>
                </div>
                <hr class="my-4 opacity-50">
                <div class="nav flex-column nav-pills" id="settingsTabs" role="tablist">
                    <button class="nav-link active mb-2 p-3 text-start" id="tab-general" data-bs-toggle="tab" data-bs-target="#pane-general" type="button" role="tab">
                        <i class="fa-solid fa-grid-2 me-3 fs-5"></i><span class="fw-bold">GENERAL</span>
                    </button>
                    <button class="nav-link mb-2 p-3 text-start" id="tab-loan-restrict" data-bs-toggle="tab" data-bs-target="#pane-restrictions" type="button" role="tab">
                        <i class="fa-solid fa-shield-halved me-3 fs-5"></i><span class="fw-bold">RESTRICTIONS</span>
                    </button>
                    <button class="nav-link mb-2 p-3 text-start" id="tab-numbers" data-bs-toggle="tab" data-bs-target="#pane-numbers" type="button" role="tab">
                        <i class="fa-solid fa-hashtag me-3 fs-5"></i><span class="fw-bold">NUMBER TEMPLATES</span>
                    </button>
                </div>
            </div>
        </div>

        <div class="col-lg-9">
            <div class="tab-content" id="settingsTabsContent">
                <div class="tab-pane fade show active" id="pane-general" role="tabpanel">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="card-modern p-4 h-100 shadow-sm border">
                                <h5 class="mb-3 border-bottom pb-2">Customer Document Types</h5>
                                <div class="p-3 bg-light rounded-3 mb-3">
                                    <div class="row g-2 align-items-end">
                                        <div class="col">
                                            <input type="text" id="new_document_type" class="form-control form-control-sm" placeholder="e.g. Utility Bill">
                                        </div>
                                        <div class="col-auto">
                                            <div class="form-check form-switch small mb-2">
                                                <input class="form-check-input" type="checkbox" id="doc_is_required">
                                                <label class="form-check-label" for="doc_is_required">Req</label>
                                            </div>
                                        </div>
                                        <div class="col-auto">
                                            <button class="btn btn-asipiya-primary btn-sm" onclick="addDocumentType('cus_doc')">ADD</button>
                                        </div>
                                    </div>
                                </div>
                                <div id="document_types_list" class="grid-document-list" style="max-height: 250px; overflow-y: auto;"></div>
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="card-modern p-4 h-100 shadow-sm border">
                                <h5 class="mb-3 border-bottom pb-2">ALLOWED COLLECTION DAYS</h5>
                                <div class="form-check custom-checkbox-modern mb-3">
                                    <input class="form-check-input" type="checkbox" id="select_all_days">
                                    <label class="form-check-label fw-bold" for="select_all_days">Select All</label>
                                </div>
                                <div class="day-buttons-container d-flex flex-wrap gap-2">
                                    @foreach(['Mon' => 1, 'Tue' => 2, 'Wed' => 3, 'Thu' => 4, 'Fri' => 5, 'Sat' => 6, 'Sun' => 0] as $day => $val)
                                    <button type="button" class="btn day-selector-btn" data-day="{{$val}}">{{$day}}</button>
                                    @endforeach
                                </div>
                                <div class="mt-3">
                                    <span class="small fw-semibold"><span id="num_days">0</span> day(s) active.</span>
                                </div>
                            </div>
                        </div>

                        <div class="col-12">
                            <button class="btn btn-asipiya-primary w-100 py-3" onclick="saveGeneralSettings()">UPDATE ALL GENERAL SETTINGS</button>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade" id="pane-restrictions" role="tabpanel">
                    <div class="card-modern p-4">
                        <h5>Loan Restrictions</h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="small fw-bold">Daily Loans Max Days</label>
                                <input type="number" id="first_installment_daily" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-bold">Weekly Loans Max Days</label>
                                <input type="number" id="first_installment_weekly" class="form-control">
                            </div>
                            <div class="col-md-4">
                                <label class="small fw-bold">Monthly Loans Max Days</label>
                                <input type="number" id="first_installment_monthly" class="form-control">
                            </div>
                        </div>
                        <button class="btn btn-asipiya-primary mt-3" onclick="updateLoanRestrictionsClick(event)">Save Restrictions</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // --- Document Types Logic ---
    function loadDocumentTypesList(documentTypes, category) {
        const containerId = (category === 'loan_doc') ? '#loan_document_types_list' : '#document_types_list';
        const container = $(containerId);
        container.empty();

        if (!documentTypes || documentTypes.length === 0) {
            container.html('<p class="text-muted small ps-3">No types added yet.</p>');
            return;
        }

        let tableHtml = '<table class="table table-sm table-hover align-middle mb-0"><tbody>';
        documentTypes.forEach((item, index) => {
            const status = item.is_required ? '<span class="text-danger small fw-bold">Required</span>' : '<span class="text-muted small">Optional</span>';
            tableHtml += `
                <tr class="document-item" data-name="${item.name}" data-required="${item.is_required}">
                    <td class="ps-3 py-2 small">${item.name}</td>
                    <td class="text-center">${status}</td>
                    <td class="text-end pe-3">
                        <button class="btn btn-link text-danger p-0" onclick="removeDocumentType(${index}, '${category}')"><i class="fa-solid fa-trash-can"></i></button>
                    </td>
                </tr>`;
        });
        tableHtml += '</tbody></table>';
        container.html(tableHtml);
    }

    function addDocumentType(category) {
        const inputId = (category === 'loan_doc') ? '#new_loan_document_type' : '#new_document_type';
        const checkId = (category === 'loan_doc') ? '#loan_doc_is_required' : '#doc_is_required';
        const name = $(inputId).val().trim();
        const isRequired = $(checkId).is(':checked');

        if (!name) return Swal.fire("Warning", "Enter a name", "warning");

        const currentTypes = getCurrentDetailedDocumentTypes(category);
        currentTypes.push({ name: name, is_required: isRequired });
        
        loadDocumentTypesList(currentTypes, category);
        $(inputId).val('');
        $(checkId).prop('checked', false);
    }

    function getCurrentDetailedDocumentTypes(category) {
        const types = [];
        const containerId = (category === 'loan_doc') ? '#loan_document_types_list' : '#document_types_list';
        $(containerId).find('tr.document-item').each(function() {
            types.push({
                name: $(this).data('name'),
                is_required: Boolean($(this).data('required'))
            });
        });
        return types;
    }

    function removeDocumentType(index, category) {
        const currentTypes = getCurrentDetailedDocumentTypes(category);
        currentTypes.splice(index, 1);
        loadDocumentTypesList(currentTypes, category);
    }

    // --- Settings & Batch Save ---
    function saveGeneralSettings() {
        const collectionDays = $('.day-selector-btn.btn-asipiya-primary').map(function() { return $(this).data('day'); }).get();
        const colTxnModes = $('.collector-txn-mode:checked').map(function() { return $(this).val(); }).get();
        
        const settings = {
            collection_days: collectionDays,
            collector_account_transaction_mods: colTxnModes,
            document_types: getCurrentDetailedDocumentTypes('cus_doc')
        };

        Swal.fire({
            title: "Update all general settings?",
            icon: "question",
            showCancelButton: true,
            confirmButtonText: "Yes, Update All",
        }).then((result) => {
            if (!result.isConfirmed) return;
            $.ajax({
                type: "POST",
                url: "/settings/upsert-batch",
                headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
                data: { settings: settings },
                success: () => Swal.fire("Success", "Settings updated!", "success"),
                error: (xhr) => Swal.fire("Error", xhr.responseJSON?.message || "Failed to update", "error")
            });
        });
    }

    function updateLoanRestrictionsClick(e) {
        e.preventDefault();
        const data = {
            document_upload_restriction: $('#document_upload_restriction').val(),
            first_installment_daily: $('#first_installment_daily').val(),
            first_installment_weekly: $('#first_installment_weekly').val(),
            first_installment_monthly: $('#first_installment_monthly').val()
        };

        $.ajax({
            type: "POST",
            url: "/settings/upsert-batch",
            headers: { "X-CSRF-TOKEN": $('meta[name="csrf-token"]').attr("content") },
            data: { settings: data },
            success: () => Swal.fire("Success", "Restrictions saved!", "success")
        });
    }

    function load_settings() {
        $.ajax({
            type: "GET",
            url: "/settings/all",
            success: function(data) {
                const items = data.items || {};
                if (items.document_types) loadDocumentTypesList(JSON.parse(items.document_types), 'cus_doc');
                if (items.collection_days) {
                    const days = JSON.parse(items.collection_days);
                    $('.day-selector-btn').removeClass('btn-asipiya-primary');
                    days.forEach(d => $(`.day-selector-btn[data-day="${d}"]`).addClass('btn-asipiya-primary'));
                    $('#num_days').text(days.length);
                }
            }
        });
    }

    $(document).ready(function() {
        load_settings();

        $('.day-selector-btn').on('click', function() {
            $(this).toggleClass('btn-asipiya-primary');
            $('#num_days').text($('.day-selector-btn.btn-asipiya-primary').length);
        });

        $('#select_all_days').on('change', function() {
            if ($(this).is(':checked')) $('.day-selector-btn').addClass('btn-asipiya-primary');
            else $('.day-selector-btn').removeClass('btn-asipiya-primary');
            $('#num_days').text($('.day-selector-btn.btn-asipiya-primary').length);
        });
    });
</script>
@endsection