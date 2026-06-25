@extends('layout.admin')

@section('head')
<style>
    /* Tab Styling */
    .asipiya-tabs .nav-link {
        color: var(--asipiya-slate-600);
        background: transparent;
        transition: all 0.2s ease;
        border: 1px solid transparent;
    }

    .asipiya-tabs .nav-link.active {
        background: var(--asipiya-primary) !important;
        color: white !important;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .asipiya-tabs .nav-link:hover:not(.active) {
        background: var(--asipiya-slate-100);
    }

    /* Day Picker Styles */
    .day-picker {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .day-checkbox {
        display: none;
    }

    .day-label {
        width: 50px;
        height: 50px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        border-radius: 14px;
        border: 2px solid var(--asipiya-slate-200);
        cursor: pointer;
        font-weight: 600;
        transition: all 0.2s ease;
        user-select: none;
        background: white;
    }

    .day-label .day-sub {
        font-size: 0.65rem;
        text-transform: uppercase;
        opacity: 0.7;
    }

    .day-checkbox:checked+.day-label {
        background: var(--asipiya-primary);
        color: white;
        border-color: var(--asipiya-primary);
        box-shadow: 0 8px 16px rgba(79, 70, 229, 0.3);
        transform: translateY(-2px);
    }

    .day-checkbox:checked+.day-label .day-sub {
        opacity: 1;
    }

    /* Transaction Mode Cards - Vertical List Style */
    .mode-list-container {
        display: flex;
        flex-direction: column;
        gap: 16px;
    }

    .mode-card {
        border-radius: 12px;
        transition: all 0.2s ease;
        cursor: pointer;
        border: 1px solid var(--asipiya-slate-200);
        background: white;
        padding: 16px;
        display: flex;
        align-items: center;
        gap: 16px;
        position: relative;
        text-decoration: none;
        color: inherit;
    }

    .mode-card:hover {
        border-color: var(--asipiya-primary);
        background: var(--asipiya-slate-50);
    }

    .mode-card.selected {
        border-color: var(--asipiya-primary);
        background: var(--asipiya-primary-soft);
    }

    .mode-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        background: var(--asipiya-slate-100);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
        color: var(--asipiya-slate-600);
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .mode-card.selected .mode-icon-box {
        background: var(--asipiya-primary);
        color: white;
    }

    .mode-content {
        flex-grow: 1;
    }

    .mode-title {
        font-weight: 700;
        font-size: 0.95rem;
        margin-bottom: 2px;
        color: var(--asipiya-slate-800);
    }

    .mode-desc {
        font-size: 0.8rem;
        color: var(--asipiya-slate-500);
        line-height: 1.4;
    }

    .mode-check-box {
        width: 22px;
        height: 22px;
        border: 2px solid var(--asipiya-slate-300);
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        transition: all 0.2s ease;
        flex-shrink: 0;
    }

    .mode-card.selected .mode-check-box {
        background: var(--asipiya-primary);
        border-color: var(--asipiya-primary);
        color: white;
    }

    .mode-check-box i {
        font-size: 0.85rem;
        display: none;
    }

    .mode-card.selected .mode-check-box i {
        display: block;
    }

    /* Enable All Section */
    .enable-all-card {
        background: white;
        border: 1px solid var(--asipiya-slate-200);
        border-radius: 12px;
        padding: 16px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 24px;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .enable-all-card:hover {
        background: var(--asipiya-slate-50);
    }

    .enable-all-card.selected {
        border-color: var(--asipiya-primary);
        background: var(--asipiya-primary-soft);
    }

    .enable-all-card.selected .mode-icon-box {
        background: var(--asipiya-primary);
        /* color: white; */
    }

    .mode-checkbox {
        display: none;
    }

    /* Operational Configuration Table */
    .op-table th {
        background: var(--asipiya-slate-50);
        font-weight: 600;
        color: var(--asipiya-slate-600);
        font-size: 0.8rem;
        text-transform: uppercase;
        padding: 12px;
    }

    .op-table td {
        padding: 12px;
        vertical-align: middle;
    }

    .btn-add-row {
        color: var(--asipiya-primary);
        font-weight: 600;
        font-size: 0.85rem;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    /* Restrictions Form */
    .restriction-group {
        background: white;
        border-radius: 16px;
        padding: 24px;
        border: 1px solid var(--asipiya-slate-200);
        height: 100%;
    }

    .sticky-top-wrapper {
        position: fixed;
        top: 0;
        z-index: 1020;
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(12px);
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        margin-left: -1.5rem;
        margin-right: -1.5rem;
        padding: 1rem 1.5rem;
        margin-bottom: 2rem;
    }

    /* Floating Save Button */
    .save-bar {
        position: fixed;
        bottom: 105px;
        left: 50%;
        transform: translateX(-50%);
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(12px);
        padding: 12px 24px;
        border-radius: 100px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        border: 1px solid rgba(255, 255, 255, 0.5);
        display: flex;
        align-items: center;
        gap: 20px;
        width: auto;
        min-width: 400px;
        justify-content: space-between;
    }

    .sticky-header-container.scrolled {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
    }

    .btn-primary-common {
        background: var(--asipiya-primary);
        color: white;
        border: none;
        transition: all 0.2s ease;
    }

    .btn-primary-common:hover {
        background: var(--asipiya-primary-dark);
        color: white;
        transform: translateY(-1px);
    }

    /* Tab active indicator refinement */
    .asipiya-tabs .nav-link.active {
        background: var(--asipiya-primary-soft) !important;
        color: var(--asipiya-primary) !important;
    }

    .asipiya-tabs .nav-link {
        color: var(--asipiya-slate-600);
    }

    /* Restriction Tab Redesign */
    .restriction-card {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 24px;
        /* height: 100%; */
        transition: all 0.3s ease;
    }

    .policy-option-card {
        cursor: pointer;
        display: block;
        padding: 12px;
        margin-bottom: 8px;
        border-radius: 12px;
        transition: background 0.2s;
    }

    .policy-option-card:hover {
        background: #f8fafc;
    }

    .policy-option-card input[type="radio"] {
        width: 18px;
        height: 18px;
        margin-right: 12px;
        cursor: pointer;
    }

    .policy-note {
        background: #f8faff;
        border-radius: 8px;
        padding: 12px 16px;
        font-size: 0.875rem;
        color: #475569;
        display: flex;
        align-items: flex-start;
        gap: 12px;
    }

    .policy-note i {
        color: var(--asipiya-primary);
        font-size: 1.1rem;
        margin-top: 1px;
    }

    /* Counter Input */
    .counter-input-group {
        display: flex;
        align-items: center;
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
        height: 50px;
    }

    .counter-btn {
        width: 50px;
        height: 50px;
        border: none;
        background: transparent;
        color: #64748b;
        font-size: 1.25rem;
        transition: background 0.2s;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .counter-btn:hover {
        background: #f1f5f9;
        color: var(--asipiya-primary);
    }

    .counter-input {
        flex: 1;
        text-align: center;
        border: none;
        font-weight: 600;
        font-size: 1.2rem;
        color: #1e293b;
    }

    .counter-input:focus {
        outline: none;
    }

    /* Range Slider */
    .custom-range {
        -webkit-appearance: none;
        width: 100%;
        height: 6px;
        background: #cbd5e1;
        border-radius: 5px;
        outline: none;
        margin: 20px 0;
    }

    .custom-range::-webkit-slider-thumb {
        -webkit-appearance: none;
        appearance: none;
        width: 24px;
        height: 24px;
        background: #fff;
        border: 2px solid var(--asipiya-primary);
        border-radius: 50%;
        cursor: pointer;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    /* Form Fields Grid */
    .settings-field-row {
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 16px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .settings-field-row:last-child {
        border-bottom: none;
    }

    .settings-field-label {
        font-weight: 600;
        color: #334155;
    }

    .settings-field-desc {
        font-size: 0.8rem;
        color: #64748b;
    }

    /* Token Builder Styling */
    .token-container {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 16px;
        background: #f8fafc;
        border: 2px dashed #e2e8f0;
        border-radius: 12px;
        min-height: 100px;
        align-items: center;
        transition: all 0.2s ease;
    }

    .token-container:hover {
        border-color: var(--asipiya-primary-soft);
        background: #f1f5f9;
    }

    .token-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        padding: 6px 12px;
        background: white;
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
        cursor: pointer;
        transition: all 0.2s ease;
        user-select: none;
    }

    .token-pill:hover {
        border-color: var(--asipiya-primary);
        color: var(--asipiya-primary);
        transform: translateY(-1px);
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
    }

    .token-pill.active-token {
        background: var(--asipiya-primary-soft);
        border-color: var(--asipiya-primary);
        color: var(--asipiya-primary);
    }

    .token-pill i {
        font-size: 0.9rem;
        opacity: 0.7;
    }

    .builder-area {
        background: #fff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 20px;
        margin-top: 16px;
    }

    .format-preview-box {
        background: #1e293b;
        color: #f8fafc;
        padding: 12px 20px;
        border-radius: 10px;
        font-family: 'Monaco', 'Consolas', monospace;
        font-size: 1.1rem;
        letter-spacing: 1px;
        display: inline-block;
        min-width: 200px;
        box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.2);
    }

    .token-label-sm {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #94a3b8;
        letter-spacing: 0.5px;
        margin-bottom: 8px;
        display: block;
    }

    /* History Table Styles */
    /* Ultra-Compact History Styles */
    #historyDataTable tbody td {
        padding: 4px 0 !important;
    }

    .history-card-wrapper {
        position: relative;
        padding-left: 15px;
        margin-bottom: 0 !important;
    }

    .h-card {
        background: #ffffff !important;
        border: 1px solid #edf2f7 !important;
        margin-bottom: 0 !important;
    }

    .h-card .card-body {
        padding: 0.75rem 1rem !important;
    }

    .time-badge {
        background: #e0f2fe;
        color: #0369a1;
        font-size: 0.65rem;
        font-weight: 800;
        padding: 4px 10px;
        border-radius: 4px;
        display: inline-flex;
        align-items: center;
        gap: 4px;
    }

    .change-card {
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        border-radius: 6px;
        padding: 6px 12px;
        height: 100%;
    }

    .history-label {
        color: #64748b;
        font-size: 0.6rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        margin-bottom: 2px;
    }

    .history-value-old,
    .history-value-new {
        font-size: 0.7rem;
    }

    .history-arrow {
        font-size: 9px;
    }

    .ref-tag {
        font-size: 0.6rem;
        color: #94a3b8;
    }

    .history-title {
        font-size: 0.8rem;
        color: #334155;
    }

    .date-divider {
        margin: 1.5rem 0 1rem !important;
    }

    .history-card-wrapper::before {
        left: 0;
        width: 1px;
        background: #f1f5f9;
        top: 10px;
        bottom: 10px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid py-4 pt-2">
    <!-- Header -->
    <div class="row mb-5 align-items-end">
        <div class="col">
            <h2 id="page-title" class="fw-bold text-slate-900 mb-1">General Settings</h2>
            <p id="page-description" class="text-slate-500 mb-0">Configure basic application behavior and operational parameters.</p>
        </div>
        <div class="col-sm-6 text-sm-end">
            <div class="d-flex justify-content-end align-items-center gap-3">
                <div class="asipiya-tabs">
                    <ul class="nav nav-pills gap-1" id="settingsTabs" role="tablist">
                        <li class="nav-item">
                            <button class="nav-link active px-3 py-1 fw-semibold small" id="general-tab" data-bs-toggle="tab" data-bs-target="#general" type="button" role="tab">General</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link px-3 py-1 fw-semibold small" id="restrictions-tab" data-bs-toggle="tab" data-bs-target="#restrictions" type="button" role="tab">Restrictions</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link px-3 py-1 fw-semibold small" id="number-formats-tab" data-bs-toggle="tab" data-bs-target="#number-formats" type="button" role="tab">Number Formats</button>
                        </li>
                        <li class="nav-item">
                            <button class="nav-link px-3 py-1 fw-semibold small" id="history-tab" data-bs-toggle="tab" data-bs-target="#history" type="button" role="tab">Settings History</button>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Sticky Header -->
<div id="sticky-header-container" class="sticky-top-wrapper" style="display: none; transition: all 0.3s ease; opacity: 0; transform: translateY(-10px);">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h4 id="sticky-page-title" class="fw-bold mb-0">General Settings</h4>
            <p id="sticky-page-description" class="text-muted small mb-0">Configure basic application behavior and operational parameters.</p>
        </div>
        <div class="d-flex gap-2">
            <button type="button" onclick="$('#mainSubmitBtn').click()" class="btn btn-primary-common rounded-pill px-4 fw-bold shadow-sm">
                <i class="bi bi-check-lg me-1"></i> Save Changes
            </button>
        </div>
    </div>
</div>

<!-- Tab Content -->
<div class="tab-content border-0" id="settingsTabsContent">

    <!-- ==========================================
             GENERAL TAB
             ========================================== -->
    <div class="tab-pane fade show active" id="general" role="tabpanel">
        <form id="generalSettingsForm" method="POST" action="{{ route('app-settings.general') }}" data-ajax="true" data-no-reset="true" data-confirm-title="Update General Settings?" data-confirm-text="Are you sure you want to proceed?">
            @csrf
            <div class="row g-4">
                <!-- Operational Configuration -->
                <div class="col-12">
                    <div class="card-modern p-4">
                        <h5 class="fw-bold mb-4">Operational Configuration</h5>
                        <div class="row g-4">
                            <!-- Route Label -->
                            <div class="col-md-12">
                                <h6 class="fw-bold text-slate-700 mb-3 text-start">Field Structure Labels</h6>
                                <div class="card-modern border shadow-sm rounded-3 p-3">
                                    <div class="row align-items-center">
                                        <div class="col-md-6 text-start">
                                            <label class="form-label fw-bold mb-1">Route / Day Terminology</label>
                                            <p class="text-muted small mb-0">Select the terminology to use across the application.</p>
                                        </div>
                                        <div class="col-md-6">
                                            <select class="form-select border-slate-300 rounded-3 shadow-none focus-ring" name="route_label">
                                                <option value="route" {{ ($settings->route_label ?? 'Route') == 'Route' ? 'selected' : '' }}>Route</option>
                                                <option value="collection_day" {{ ($settings->route_label ?? 'Route') == 'Day' ? 'selected' : '' }}>Collection Day</option>
                                            </select>
                                        </div>
                                    </div>
                                    <hr class="my-3">
                                    <div class="row align-items-center">
                                        <div class="col-md-6 text-start">
                                            <label class="form-label fw-bold mb-1">Collection Type</label>
                                            <p class="text-muted small mb-0">Select the default collection type for routes.</p>
                                        </div>
                                        <div class="col-md-6">
                                            <select class="form-select border-slate-300 rounded-3 shadow-none focus-ring collection-type-sync" name="collection_type" onchange="syncCollectionType(this.value)">
                                                <option value="fixed" {{ ($settings->collection_type ?? 'fixed') == 'fixed' ? 'selected' : '' }}>Fixed</option>
                                                <option value="customizable" {{ ($settings->collection_type ?? 'fixed') == 'customizable' ? 'selected' : '' }}>Customizable</option>
                                            </select>
                                        </div>
                                    </div>

                                    <!-- Customizable Collection Days -->
                                    <div class="col-6 mt-4 {{ ($settings->collection_type ?? 'fixed') == 'customizable' ? '' : 'd-none' }}" id="container-customizable-days">
                                        <div class="card-modern p-4">
                                            <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                                                <div>
                                                    <h5 class="fw-bold mb-0">Customizable Collection Days</h5>
                                                </div>
                                            </div>

                                            <div class="mb-3">
                                                <p class="text-muted small mb-0">Select which days should be available for "Customizable" routes.</p>
                                            </div>

                                            @php
                                            $cycle_groups = [
                                            'Weekly (Every Week)' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'],
                                            'First Week' => ['first_week_monday', 'first_week_tuesday', 'first_week_wednesday', 'first_week_thursday', 'first_week_friday', 'first_week_saturday', 'first_week_sunday'],
                                            'Second Week' => ['second_week_monday', 'second_week_tuesday', 'second_week_wednesday', 'second_week_thursday', 'second_week_friday', 'second_week_saturday', 'second_week_sunday'],
                                            'Third Week' => ['third_week_monday', 'third_week_tuesday', 'third_week_wednesday', 'third_week_thursday', 'third_week_friday', 'third_week_saturday', 'third_week_sunday'],
                                            'Fourth Week' => ['fourth_week_monday', 'fourth_week_tuesday', 'fourth_week_wednesday', 'fourth_week_thursday', 'fourth_week_friday', 'fourth_week_saturday', 'fourth_week_sunday'],
                                            ];
                                            $active_cycle_days = $settings->allowed_cycle_days ?? [];
                                            @endphp

                                            <select class="form-select" name="allowed_cycle_days[]" multiple="multiple" id="allowed_cycle_days_select" style="width: 100%;" data-placeholder="Select allowed days">
                                                @foreach($cycle_groups as $group_name => $opts)
                                                <optgroup label="{{ $group_name }}">
                                                    @foreach($opts as $opt)
                                                    <option value="{{ $opt }}" {{ in_array($opt, $active_cycle_days) ? 'selected' : '' }}>
                                                        @php
                                                        $lbl = str_replace(['first_week_', 'second_week_', 'third_week_', 'fourth_week_'], '', $opt);
                                                        if (str_contains($opt, 'week')) {
                                                        $prefix = '';
                                                        if (str_contains($opt, 'first')) $prefix = 'First Week ';
                                                        elseif (str_contains($opt, 'second')) $prefix = 'Second Week ';
                                                        elseif (str_contains($opt, 'third')) $prefix = 'Third Week ';
                                                        elseif (str_contains($opt, 'fourth')) $prefix = 'Fourth Week ';
                                                        $lbl = $prefix . ucfirst($lbl);
                                                        } else {
                                                        $lbl = ucfirst($opt);
                                                        }
                                                        @endphp
                                                        {{ $lbl }}
                                                    </option>
                                                    @endforeach
                                                </optgroup>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Customer Documents -->
                            <div class="col-md-6 text-center">
                                <h6 class="fw-bold text-slate-700 mb-3 text-start">Customer Documents</h6>
                                <div class="table-responsive rounded-3 border">
                                    <table class="table modern-table op-table mb-0" id="customerDocTable">
                                        <thead>
                                            <tr>
                                                <th class="text-start">Document Name</th>
                                                <th style="width: 100px;">Required</th>
                                                <th style="width: 50px;"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(isset($documentTypes['cus_doc']))
                                            @foreach($documentTypes['cus_doc'] as $idx => $doc)
                                            <tr>
                                                <td><input type="text" class="form-control form-control-sm border-0 bg-transparent" name="cus_doc_name[{{ $idx }}]" value="{{ $doc->category }}" placeholder="Enter document name"></td>
                                                <td>
                                                    <div class="form-check form-switch d-flex justify-content-center">
                                                        <input type="hidden" name="cus_doc_required[{{ $idx }}]" value="0">
                                                        <input class="form-check-input" type="checkbox" name="cus_doc_required[{{ $idx }}]" value="1" {{ $doc->required_status ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td><button type="button" class="btn btn-link link-danger p-0" onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>
                                            </tr>
                                            @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                    <div class="p-3 text-start">
                                        <a href="javascript:void(0)" class="btn-add-row" onclick="addRow('customerDocTable', 'cus_doc')">
                                            <i class="bi bi-plus-circle-fill"></i> Add New Document
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <!-- Loan Documents -->
                            <div class="col-md-6">
                                <h6 class="fw-bold text-slate-700 mb-3">Loan Documents</h6>
                                <div class="table-responsive rounded-3 border">
                                    <table class="table modern-table op-table mb-0" id="loanDocTable">
                                        <thead>
                                            <tr>
                                                <th class="text-start">Document Name</th>
                                                <th style="width: 100px;">Required</th>
                                                <th style="width: 50px;"></th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @if(isset($documentTypes['loan_doc']))
                                            @foreach($documentTypes['loan_doc'] as $idx => $doc)
                                            <tr>
                                                <td><input type="text" class="form-control form-control-sm border-0 bg-transparent" name="loan_doc_name[{{ $idx }}]" value="{{ $doc->category }}" placeholder="Enter document name"></td>
                                                <td>
                                                    <div class="form-check form-switch d-flex justify-content-center">
                                                        <input type="hidden" name="loan_doc_required[{{ $idx }}]" value="0">
                                                        <input class="form-check-input" type="checkbox" name="loan_doc_required[{{ $idx }}]" value="1" {{ $doc->required_status ? 'checked' : '' }}>
                                                    </div>
                                                </td>
                                                <td><button type="button" class="btn btn-link link-danger p-0" onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>
                                            </tr>
                                            @endforeach
                                            @endif
                                        </tbody>
                                    </table>
                                    <div class="p-3">
                                        <a href="javascript:void(0)" class="btn-add-row" onclick="addRow('loanDocTable', 'loan_doc')">
                                            <i class="bi bi-plus-circle-fill"></i> Add New Document
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Collector Transaction Modes -->
                <div class="col-md-6">
                    <div class="card-modern p-4 h-100">
                        <h5 class="fw-bold mb-1">Credit Officer Transaction Modes</h5>
                        <p class="text-muted small mb-4">Define allowed payment methods for mobile collection</p>

                        <!-- Enable All -->
                        <label class="enable-all-card" for="enable_all_collector">
                            <div class="d-flex align-items-center gap-3">
                                <div class="mode-icon-box bg-white border">
                                    <i class="bi bi-check2-circle"></i>
                                </div>
                                <div class="fw-bold">Enable All Transaction Modes</div>
                            </div>
                            <input type="checkbox" id="enable_all_collector" class="form-check-input" onchange="toggleAllModes('collector', this)">
                        </label>

                        <div class="mode-list-container">
                            @php
                            $col_modes = $settings->collector_account_transaction_mods ?? [];
                            if(is_string($col_modes)) $col_modes = json_decode($col_modes, true) ?: [];

                            $collector_modes = [
                            ['id' => 'cash', 'label' => 'Cash', 'icon' => 'bi-cash-stack', 'desc' => 'Physical currency payments handled in person.'],
                            ['id' => 'bank_deposit', 'label' => 'Bank Deposit', 'icon' => 'bi-bank', 'desc' => 'Direct deposits made into the institution bank account.'],
                            ['id' => 'cheques', 'label' => 'Cheques', 'icon' => 'bi-file-earmark-text', 'desc' => 'Physical or digital cheque payments for clearance.'],
                            ['id' => 'collector_account', 'label' => 'Collector Account', 'icon' => 'bi-person-badge', 'desc' => 'Direct transfers from a registered collector wallet.'],
                            ];
                            @endphp
                            @foreach($collector_modes as $m)
                            <label class="mode-card {{ in_array($m['id'], $col_modes) ? 'selected' : '' }}" for="col_mode_{{ $m['id'] }}">
                                <input type="checkbox" name="collector_modes[]" value="{{ $m['id'] }}" id="col_mode_{{ $m['id'] }}" class="mode-checkbox collector-mode-input" {{ in_array($m['id'], $col_modes) ? 'checked' : '' }} onchange="toggleModeCard(this)">
                                <div class="mode-icon-box">
                                    <i class="bi {{ $m['icon'] }}"></i>
                                </div>
                                <div class="mode-content">
                                    <div class="mode-title">{{ $m['label'] }}</div>
                                    <div class="mode-desc">{{ $m['desc'] }}</div>
                                </div>
                                <div class="mode-check-box">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Cashier Transaction Modes -->
                <div class="col-md-6">
                    <div class="card-modern p-4 h-100">
                        <h5 class="fw-bold mb-1">Cashier Transaction Modes</h5>
                        <p class="text-muted small mb-4">Define allowed payment methods for cashier workstations</p>

                        <!-- Enable All -->
                        <label class="enable-all-card" for="enable_all_cashier">
                            <div class="d-flex align-items-center gap-3">
                                <div class="mode-icon-box bg-white border">
                                    <i class="bi bi-check2-circle"></i>
                                </div>
                                <div class="fw-bold">Enable All Transaction Modes</div>
                            </div>
                            <input type="checkbox" id="enable_all_cashier" class="form-check-input" onchange="toggleAllModes('cashier', this)">
                        </label>

                        <div class="mode-list-container">
                            @php
                            $cas_modes = $settings->cashier_account_transaction_mods ?? [];
                            if(is_string($cas_modes)) $cas_modes = json_decode($cas_modes, true) ?: [];

                            $cashier_modes = [
                            ['id' => 'cash', 'label' => 'Cash', 'icon' => 'bi-cash-stack', 'desc' => 'Physical currency payments handled in person.'],
                            ['id' => 'bank_deposit', 'label' => 'Bank Deposit', 'icon' => 'bi-bank', 'desc' => 'Direct deposits made into the institution bank account.'],
                            ['id' => 'cheques', 'label' => 'Cheques', 'icon' => 'bi-file-earmark-text', 'desc' => 'Physical or digital cheque payments for clearance.'],
                            ['id' => 'cashier_account', 'label' => 'Cashier Account', 'icon' => 'bi-person-workspace', 'desc' => 'Direct transfers from a registered cashier counter.'],
                            ];
                            @endphp
                            @foreach($cashier_modes as $m)
                            <label class="mode-card {{ in_array($m['id'], $cas_modes) ? 'selected' : '' }}" for="cas_mode_{{ $m['id'] }}">
                                <input type="checkbox" name="cashier_modes[]" value="{{ $m['id'] }}" id="cas_mode_{{ $m['id'] }}" class="mode-checkbox cashier-mode-input" {{ in_array($m['id'], $cas_modes) ? 'checked' : '' }} onchange="toggleModeCard(this)">
                                <div class="mode-icon-box">
                                    <i class="bi {{ $m['icon'] }}"></i>
                                </div>
                                <div class="mode-content">
                                    <div class="mode-title">{{ $m['label'] }}</div>
                                    <div class="mode-desc">{{ $m['desc'] }}</div>
                                </div>
                                <div class="mode-check-box">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Collection Days -->
                <div class="col-6" id="container-fixed-days">
                    <div class="card-modern p-4 h-100">
                        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-3">
                            <h5 class="fw-bold mb-0">Allowed Collection Days</h5>
                        </div>

                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="small text-muted">Select active days for fixed routes</span>
                            <button type="button" class="btn btn-sm btn-link p-0 text-decoration-none fw-bold" onclick="selectAllDays()">Select All</button>
                        </div>
                        <div class="day-picker">
                            @php
                            $days = [
                            ['id' => 1, 'label' => 'M', 'name' => 'Monday'],
                            ['id' => 2, 'label' => 'T', 'name' => 'Tuesday'],
                            ['id' => 3, 'label' => 'W', 'name' => 'Wednesday'],
                            ['id' => 4, 'label' => 'T', 'name' => 'Thursday'],
                            ['id' => 5, 'label' => 'F', 'name' => 'Friday'],
                            ['id' => 6, 'label' => 'S', 'name' => 'Saturday'],
                            ['id' => 0, 'label' => 'S', 'name' => 'Sunday'],
                            ];

                            function isDayActive($id, $settings) {
                            $map = [
                            1 => 'collection_status_monday',
                            2 => 'collection_status_tuesday',
                            3 => 'collection_status_wednesday',
                            4 => 'collection_status_thursday',
                            5 => 'collection_status_friday',
                            6 => 'collection_status_saturday',
                            0 => 'collection_status_sunday'
                            ];
                            $attr = $map[$id];
                            return $settings->$attr;
                            }
                            @endphp
                            @foreach($days as $day)
                            <input type="checkbox" name="collection_days[]" value="{{ $day['id'] }}" id="day_{{ $day['id'] }}" class="day-checkbox day-input" {{ isDayActive($day['id'], $settings) ? 'checked' : '' }}>
                            <label for="day_{{ $day['id'] }}" class="day-label">
                                <span>{{ $day['label'] }}</span>
                                <span class="day-sub">{{ substr($day['name'], 0, 3) }}</span>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>



                <!-- Disbursement  Transfer Settings -->
                <div class="col-6">
                    <div class="card-modern p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Disbursement Transfer Settings</h5>
                            <button type="button" class="btn btn-link link-danger p-0" onclick="removeRow(this)"><i class="bi bi-trash"></i></button>
                        </div>
                        <div class="mode-list-container">
                            @php
                            $disb_modes = $settings->disbursement_transfer_mods ?? [];
                            if(is_string($disb_modes)) $disb_modes = json_decode($disb_modes, true) ?: [];

                            $disbursement_options = [
                            ['id' => 'cash', 'label' => 'Cash', 'icon' => 'bi-cash-stack', 'desc' => 'Physical currency disbursements.'],
                            ['id' => 'bank_deposit', 'label' => 'Bank Transfer', 'icon' => 'bi-bank', 'desc' => 'Direct deposit to a customer account.'],
                            ];
                            @endphp
                            @foreach($disbursement_options as $m)
                            <label class="mode-card {{ in_array($m['id'], $disb_modes) ? 'selected' : '' }}" for="disb_mode_{{ $m['id'] }}">
                                <input type="checkbox" name="disbursement_transfer_modes[]" value="{{ $m['id'] }}" id="disb_mode_{{ $m['id'] }}" class="mode-checkbox" {{ in_array($m['id'], $disb_modes) ? 'checked' : '' }} onchange="toggleModeCard(this)">
                                <div class="mode-icon-box">
                                    <i class="bi {{ $m['icon'] }}"></i>
                                </div>
                                <div class="mode-content">
                                    <div class="mode-title">{{ $m['label'] }}</div>
                                    <div class="mode-desc">{{ $m['desc'] }}</div>
                                </div>
                                <div class="mode-check-box">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                            </label>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- ==========================================
             RESTRICTIONS TAB
             ========================================== -->
    <div class="tab-pane fade" id="restrictions" role="tabpanel">
        <form id="restrictionsSettingsForm" method="POST" action="{{ route('app-settings.restrictions') }}" data-ajax="true" data-no-reset="true" data-confirm-title="Update Restrictions?" data-confirm-text="Are you sure you want to proceed?">
            @csrf
            <div class="row g-4">
                <!-- Column 1: Policies -->
                <div class="col-lg-6">
                    <!-- Loan Disbursement Policy -->
                    <div class="restriction-card mb-4">
                        <h6 class="fw-bold text-slate-900 mb-4">Loan Disbursement Policy</h6>

                        <label class="policy-option-card">
                            <div class="d-flex align-items-start">
                                <input type="radio" name="loan_disbursement_policy" value="strict" {{ $settings->loan_disbursement_policy == 'strict' ? 'checked' : '' }}>
                                <div>
                                    <div class="fw-bold text-slate-800">Strict mode <span class="text-muted fw-normal">→ Don't allow disbursement if balance is insufficient.</span></div>
                                </div>
                            </div>
                        </label>

                        <label class="policy-option-card mb-4">
                            <div class="d-flex align-items-start">
                                <input type="radio" name="loan_disbursement_policy" value="flexible" {{ $settings->loan_disbursement_policy == 'flexible' ? 'checked' : '' }}>
                                <div>
                                    <div class="fw-bold text-slate-800">Flexible mode <span class="text-muted fw-normal">→ Allow disbursement and show the account in minus (overdraft-like).</span></div>
                                </div>
                            </div>
                        </label>

                        <div class="small text-muted italic">
                            * This policy determines how the system handles transactions when available funds are lower than the loan amount.
                        </div>
                    </div>

                    <!-- Payment Backdate -->
                    <div class="restriction-card mb-4">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <h6 class="fw-bold text-slate-900 mb-0">Payment Backdate</h6>
                            <div class="form-check form-switch form-switch-lg p-0 m-0" style="min-height: auto;">
                                <input type="hidden" name="payment_backdate_status" value="0">
                                <input class="form-check-input ms-0" type="checkbox" name="payment_backdate_status" value="1" {{ $settings->payment_backdate_status ? 'checked' : '' }} onchange="toggleBackdate(this)">
                            </div>
                        </div>
                        <p class="text-muted small mb-4">Allow entering payments with a back-dated date.</p>

                        <div id="backdate_container_wrapper" class="{{ $settings->payment_backdate_status ? '' : 'd-none' }}">
                            <div class="policy-note">
                                <i class="bi bi-calendar-check-fill"></i>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-2">
                                        <span class="text-primary fw-bold">Maximum Days</span>
                                        <div class="input-group input-group-sm" style="width: 120px;">
                                            <input type="number" class="form-control fw-bold text-center" name="payment_backdate_max_days" value="{{ $settings->payment_backdate_max_days }}">
                                            <span class="input-group-text bg-white border-start-0 text-muted">days</span>
                                        </div>
                                    </div>
                                    <div class="small text-muted">Maximum number of days allowed for backdated payments. Admin overrides may still be required for longer periods.</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Maximum Allowed Loans -->
                    <div class="restriction-card ">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h6 class="fw-bold text-slate-900 mb-0">Maximum Allowed Loans <i class="bi bi-info-circle text-muted ms-1 small"></i></h6>
                        </div>

                        <div class="counter-input-group mb-3">
                            <button type="button" class="counter-btn" onclick="updateCounter('max_loans', -1)"><i class="bi bi-dash"></i></button>
                            <input type="number" id="max_loans_input" name="maximum_loans_for_customer" class="counter-input" value="{{ $settings->maximum_loans_for_customer }}" min="1" max="20" onchange="syncSliderWithInput(this, 'max_loans_slider')">
                            <button type="button" class="counter-btn" onclick="updateCounter('max_loans', 1)"><i class="bi bi-plus"></i></button>
                        </div>

                        <input type="range" id="max_loans_slider" class="custom-range" min="1" max="20" value="{{ $settings->maximum_loans_for_customer }}" oninput="syncInputWithSlider(this, 'max_loans_input')">

                        <div class="d-flex justify-content-between small fw-bold text-slate-500 mb-4 px-1 text-uppercase">
                            <span>1 Loan</span>
                            <span>20 Loans</span>
                        </div>

                        <p class="text-muted small mb-0">
                            Maximum number of loans a customer can have at once (pending + current).
                        </p>
                    </div>

                    <div class="restriction-card row mt-4 ">
                        <div class="pt-3 border-top">
                            <h5 class="fw-bold text-dark mb-1">Loan Creation Restriction for Show Fields</h5>
                            <p class="text-muted small mb-0">Configure the visibility of fields and summary items during the loan creation process.</p>
                        </div>


                        <div class="col-6">
                            <!-- Granular Inputs -->
                            <div class="mt-1 pt-3">
                                <h6 class="text-primary fw-bold mb-3 small text-uppercase">Input Fields Visibility</h6>
                                <div class="row g-3">
                                    @php
                                    $inputSettings = [
                                    'lc_show_product' => 'Product Selection',
                                    'lc_show_product_item' => 'Product Item Selection',
                                    'lc_show_loan_amount' => 'Loan Amount Input',
                                    'lc_show_loan_period' => 'Loan Period Input',
                                    'lc_show_interest_rate' => 'Interest Rate Input',
                                    'lc_show_collection_period' => 'Collection Period Input',
                                    'lc_show_config_grid' => 'Configuration Grid',
                                    'lc_show_item_info' => 'Selected Item Info'
                                    ];
                                    @endphp
                                    @foreach($inputSettings as $key => $label)
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-between align-items-center p-2 rounded-2 bg-light border shadow-sm">
                                            <span class="small fw-semibold">{{ $label }}</span>
                                            <div class="form-check form-switch p-0 m-0">
                                                <input type="hidden" name="{{ $key }}" value="0">
                                                <input class="form-check-input ms-0" type="checkbox" name="{{ $key }}" value="1" {{ ($settings->$key ?? true) ? 'checked' : '' }}>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="col-6">
                            <!-- Granular Summary -->
                            <div class="mt-1 pt-3">
                                <h6 class="text-primary fw-bold mb-3 small text-uppercase">Loan Summary Items Visibility</h6>
                                <div class="row g-3">
                                    @php
                                    $summarySettings = [
                                    'lc_show_summary_capital' => 'Loan Capital',
                                    'lc_show_summary_interest' => 'Loan Interest',
                                    'lc_show_summary_sub_total' => 'Sub Total',
                                    'lc_show_summary_installment_charges' => 'Installment Charges',
                                    'lc_show_summary_saving' => 'Saving Amount',
                                    'lc_show_summary_net_total' => 'Net Total',
                                    'lc_show_summary_installment_amount' => 'Installment Amount',
                                    'lc_show_summary_disbursement_charges' => 'Disbursement Charges',
                                    'lc_show_summary_disbursement_net' => 'Disbursement Net'
                                    ];
                                    @endphp
                                    @foreach($summarySettings as $key => $label)
                                    <div class="col-md-6">
                                        <div class="d-flex justify-content-between align-items-center p-2 rounded-2 bg-light border shadow-sm">
                                            <span class="small fw-semibold">{{ $label }}</span>
                                            <div class="form-check form-switch p-0 m-0">
                                                <input type="hidden" name="{{ $key }}" value="0">
                                                <input class="form-check-input ms-0" type="checkbox" name="{{ $key }}" value="1" {{ ($settings->$key ?? true) ? 'checked' : '' }}>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Column 2: Limits & Dates -->
                <div class="col-lg-6">

                    <!-- 1st Installment Limits -->
                    <div class="restriction-card">
                        <h6 class="fw-bold text-slate-900 mb-2">First Installment Date - Maximum Days After Issue Date</h6>
                        <p class="text-muted small mb-4">Set how many days after the Issue Date the first installment date can be set for each loan type.</p>

                        <div class="settings-field-row">
                            <div>
                                <div class="settings-field-label">Daily Loans (max days)</div>
                                <div class="settings-field-desc">Minimum 0, Maximum 365</div>
                            </div>
                            <div style="width: 140px;">
                                <div class="input-group input-group-sm">
                                    <input type="number" class="form-control text-center fw-bold" name="first_installment_max_daily" value="{{ $settings->first_installment_max_daily }}" min="0">
                                    <span class="input-group-text bg-white border-start-0 text-muted">days</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-muted smallest text-end mb-3" style="font-size: 0.75rem;">Recommended for short-term daily collections.</div>

                        <div class="settings-field-row">
                            <div>
                                <div class="settings-field-label">Weekly Loans (max days)</div>
                                <div class="settings-field-desc">Minimum 0, Maximum 365</div>
                            </div>
                            <div style="width: 140px;">
                                <div class="input-group input-group-sm">
                                    <input type="number" class="form-control text-center fw-bold" name="first_installment_max_weekly" value="{{ $settings->first_installment_max_weekly }}" min="0">
                                    <span class="input-group-text bg-white border-start-0 text-muted">days</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-muted smallest text-end mb-3" style="font-size: 0.75rem;">Standard setup for weekly repayment cycles.</div>

                        <div class="settings-field-row">
                            <div>
                                <div class="settings-field-label">Monthly Loans (max days)</div>
                                <div class="settings-field-desc">Minimum 0, Maximum 365</div>
                            </div>
                            <div style="width: 140px;">
                                <div class="input-group input-group-sm">
                                    <input type="number" class="form-control text-center fw-bold" name="first_installment_max_monthly" value="{{ $settings->first_installment_max_monthly }}" min="0">
                                    <span class="input-group-text bg-white border-start-0 text-muted">days</span>
                                </div>
                            </div>
                        </div>
                        <div class="text-muted smallest text-end" style="font-size: 0.75rem;">Buffer period for monthly billing cycles.</div>
                    </div>

                    <!-- UI Restrictions -->
                    <div class="restriction-card mt-4">
                        <h6 class="fw-bold text-slate-900 mb-2">Interface Restrictions</h6>
                        <p class="text-muted small mb-4">Control the visibility of specific sections in forms.</p>

                        <div class="settings-field-row">
                            <div>
                                <div class="settings-field-label">Show Officer Details</div>
                                <div class="settings-field-desc">Toggle visibility of Lending/Credit Officer selection during loan creation.</div>
                            </div>
                            <div class="form-check form-switch form-switch-lg p-0 m-0" style="min-height: auto;">
                                <input type="hidden" name="loan_creation_show_officer_details" value="0">
                                <input class="form-check-input ms-0" type="checkbox" name="loan_creation_show_officer_details" value="1" {{ ($settings->loan_creation_show_officer_details ?? true) ? 'checked' : '' }}>
                            </div>
                        </div>

                        <div class="settings-field-row mt-1">
                            <div>
                                <div class="settings-field-label">Show Product & Loan Details</div>
                                <div class="settings-field-desc">Global toggle for the entire Product and Loan information section.</div>
                            </div>
                            <div class="form-check form-switch form-switch-lg p-0 m-0" style="min-height: auto;">
                                <input type="hidden" name="loan_creation_show_product_details" value="0">
                                <input class="form-check-input ms-0" type="checkbox" name="loan_creation_show_product_details" value="1" {{ ($settings->loan_creation_show_product_details ?? true) ? 'checked' : '' }}>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- ==========================================
             NUMBER FORMATS TAB
             ========================================== -->
    <div class="tab-pane fade" id="number-formats" role="tabpanel">
        <form id="numberFormatsSettingsForm" method="POST" action="{{ route('app-settings.number-formats') }}" data-ajax="true" data-no-reset="true" data-confirm-title="Update Number Formats?" data-confirm-text="Are you sure you want to proceed?">
            @csrf
            <div class="row g-4">
                <!-- Customer Number Format Card -->
                <div class="col-12">
                    <div class="card-modern p-4">
                        <div class="d-flex justify-content-between align-items-center mb-4">
                            <h5 class="fw-bold mb-0">Customer Number Format</h5>
                            @if($hasCustomers)
                            <span class="badge bg-warning-soft text-warning px-3 py-2 rounded-pill"><i class="bi bi-lock-fill me-1"></i>Locked — Customers exist</span>
                            @else
                            <span class="badge bg-primary-soft text-primary px-3 py-2 rounded-pill">Automatic ID Generation</span>
                            @endif
                        </div>

                        <input type="hidden" name="customer_no_type" value="auto">

                        <div class="builder-container-area" @if($hasCustomers) style="opacity: 0.5; pointer-events: none;" @endif>
                            <div class="row g-4">
                                <div class="col-lg-7">
                                    <!-- Format String Input (Hidden or Readonly) -->
                                    <div class="mb-4">
                                        <label class="token-label-sm">Current Format Pattern</label>
                                        <input type="text" id="customer_format_input" name="customer_no_format" class="form-control fw-bold" value="{{ $settings->customer_no_format }}" data-lengths="{{ json_encode($settings->customer_token_lengths ?? []) }}" readonly title="This field is auto-generated by the builder below">
                                    </div>

                                    <!-- Selectable Tokens -->
                                    <div class="mb-4">
                                        <label class="token-label-sm">Selectable Tokens (Click to add)</label>
                                        <div class="d-flex flex-wrap gap-2 mb-3">
                                            <div class="token-pill" onclick="addToken('customer', 'Branch_No')"><i class="bi bi-diagram-2"></i> Branch Number</div>
                                            <div class="token-pill" onclick="addToken('customer', 'Root_No')"><i class="bi bi-diagram-3"></i> Root Number</div>
                                            <div class="token-pill" onclick="addToken('customer', 'Center_No')"><i class="bi bi-geo"></i> Center Number</div>
                                            <div class="token-pill" onclick="addToken('customer', 'Group_No')"><i class="bi bi-people"></i> Group Number</div>
                                            <div class="token-pill" onclick="addToken('customer', 'Auto_Id')"><i class="bi bi-hash"></i> Auto Create Number</div>
                                            <div class="token-pill" onclick="addToken('customer', 'Day')"><i class="bi bi-calendar-event"></i> Day</div>
                                            <div class="token-pill" onclick="addToken('customer', 'Month')"><i class="bi bi-calendar-month"></i> Month</div>
                                            <div class="token-pill" onclick="addToken('customer', 'Year')"><i class="bi bi-calendar-date"></i> Year</div>
                                            <div class="token-pill" onclick="addToken('customer', 'Monthly_Count')"><i class="bi bi-list-ol"></i> Monthly Count</div>
                                            <div class="token-pill" onclick="addToken('customer', 'RootWise_Count')"><i class="bi bi-list-check"></i> Root Wise Count</div>
                                            <div class="token-pill" onclick="addToken('customer', 'Center_Customer_Count')"><i class="bi bi-person-lines-fill"></i> Center's Customer Count</div>
                                            <div class="token-pill" onclick="addToken('customer', 'Customer_NIC')"><i class="bi bi-card-text"></i> Customer NIC</div>
                                        </div>
                                    </div>

                                    <!-- Builder Visualizer -->
                                    <div class="token-container mb-4" id="customer_builder_container">
                                        <!-- Tokens will be injected here via JS -->
                                    </div>
                                </div>

                                <div class="col-lg-5">
                                    <div class="builder-area h-100 mt-0">
                                        <div class="mb-4">
                                            <label class="token-label-sm">Separator Character</label>
                                            <select class="form-select border-2" name="customer_no_separator" id="customer_separator" onchange="updatePreview('customer')">
                                                <option value="">Choose</option>
                                                <option value="none" {{ $settings->customer_no_format_separator == 'none' ? 'selected' : '' }}>None</option>
                                                <option value="/" {{ $settings->customer_no_format_separator == '/' ? 'selected' : '' }}>/ (Slash)</option>
                                                <option value="-" {{ $settings->customer_no_format_separator == '-' ? 'selected' : '' }}>- (Dash)</option>
                                                <option value="_" {{ $settings->customer_no_format_separator == '_' ? 'selected' : '' }}>_ (Underscore)</option>
                                                <option value="." {{ $settings->customer_no_format_separator == '.' ? 'selected' : '' }}>. (Dot)</option>
                                            </select>
                                        </div>

                                        <div class="mb-4">
                                            <label class="token-label-sm">Format Preview</label>
                                            <div class="format-preview-box w-100 text-center" id="customer_preview">
                                                -
                                            </div>
                                        </div>

                                        <div class="mb-4" id="customer_auto_start_container" style="display: none;">
                                            <label class="token-label-sm">Auto Generate Number Start From</label>
                                            <input type="number" id="customer_no_auto_start" class="form-control border-2 fw-bold" name="customer_no_auto_start" value="{{ $settings->customer_no_format_auto_no ?? 1 }}" min="1" oninput="updatePreview('customer')">
                                        </div>

                                        <button type="button" class="btn btn-outline-primary w-100 rounded-pill fw-bold" onclick="clearFormat('customer')">
                                            <i class="bi bi-eraser-fill me-1"></i> Clear Format
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Loan Number Format Card -->
                    <div class="col-12">
                        <div class="card-modern p-4">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h5 class="fw-bold text-slate-900 mb-0">Loan Number Format</h5>
                                @if($hasLoans)
                                <span class="badge bg-warning-soft text-warning px-3 py-2 rounded-pill"><i class="bi bi-lock-fill me-1"></i>Locked — Loans exist</span>
                                @endif
                            </div>

                            <input type="hidden" name="loan_no_type" value="auto">

                            <div class="builder-container-area" @if($hasLoans) style="opacity: 0.5; pointer-events: none;" @endif>
                                <div class="row g-4">
                                    <div class="col-lg-7">
                                        <div class="mb-4">
                                            <label class="token-label-sm">Current Format Pattern</label>
                                            <input type="text" id="loan_format_input" name="loan_no_format" class="form-control fw-bold" value="{{ $settings->loan_no_format }}" data-lengths="{{ json_encode($settings->loan_token_lengths ?? []) }}" readonly title="This field is auto-generated by the builder below">
                                        </div>

                                        <div class="mb-4">
                                            <label class="token-label-sm">Selectable Tokens (Click to add)</label>
                                            <div class="d-flex flex-wrap gap-2 mb-3">
                                                <div class="token-pill" onclick="addToken('loan', 'Branch_No')"><i class="bi bi-diagram-2"></i> Branch Number</div>
                                                <div class="token-pill" onclick="addToken('loan', 'Root_Name')"><i class="bi bi-diagram-3"></i> Root Name</div>
                                                <div class="token-pill" onclick="addToken('loan', 'Center_No')"><i class="bi bi-geo"></i> Center Number</div>
                                                <div class="token-pill" onclick="addToken('loan', 'Center_Customer_Count')"><i class="bi bi-person-lines-fill"></i> Center's Customer Count</div>
                                                <div class="token-pill" onclick="addToken('loan', 'Group_No')"><i class="bi bi-people"></i> Group Number</div>
                                                <div class="token-pill" onclick="addToken('loan', 'Product_Code')"><i class="bi bi-box-seam"></i> Product Code</div>
                                                <div class="token-pill" onclick="addToken('loan', 'Customer_No')"><i class="bi bi-person-badge"></i> Customer Number</div>
                                                <div class="token-pill" onclick="addToken('loan', 'Customer_Loan_Count')"><i class="bi bi-layers"></i> Customer Loan Count</div>
                                                <div class="token-pill" onclick="addToken('loan', 'Auto_Id')"><i class="bi bi-hash"></i> Auto Create Number</div>
                                                <div class="token-pill" onclick="addToken('loan', 'RootWise_Count')"><i class="bi bi-list-check"></i> Root Wise Count</div>
                                                <div class="token-pill" onclick="addToken('loan', 'Customer_NIC')"><i class="bi bi-card-text"></i> Customer NIC</div>
                                                <div class="token-pill" onclick="addToken('loan', 'Loan_Pref')"><i class="bi bi-tag"></i> Loan Prefix</div>
                                                <div class="token-pill" onclick="addToken('loan', 'Year')"><i class="bi bi-calendar-date"></i> Year</div>
                                                <div class="token-pill" onclick="addToken('loan', 'Monthly_Count')"><i class="bi bi-list-ol"></i> Monthly Count</div>
                                            </div>
                                        </div>

                                        <div class="token-container mb-4" id="loan_builder_container">
                                        </div>
                                    </div>

                                    <div class="col-lg-5">
                                        <div class="builder-area h-100 mt-0">
                                            <div class="mb-4">
                                                <label class="token-label-sm">Separator Character</label>
                                                <select class="form-select border-2" name="loan_no_separator" id="loan_separator" onchange="updatePreview('loan')">
                                                    <option value="none" {{ $settings->loan_no_format_separator == 'none' ? 'selected' : '' }}>None</option>
                                                    <option value="/" {{ $settings->loan_no_format_separator == '/' ? 'selected' : '' }}>/ (Slash)</option>
                                                    <option value="-" {{ $settings->loan_no_format_separator == '-' ? 'selected' : '' }}>- (Dash)</option>
                                                    <option value="_" {{ $settings->loan_no_format_separator == '_' ? 'selected' : '' }}>_ (Underscore)</option>
                                                    <option value="." {{ $settings->loan_no_format_separator == '.' ? 'selected' : '' }}>. (Dot)</option>
                                                </select>
                                            </div>

                                            <div class="mb-4">
                                                <label class="token-label-sm">Format Preview</label>
                                                <div class="format-preview-box w-100 text-center" id="loan_preview">
                                                    -
                                                </div>
                                            </div>
                                            <div class="mb-4" id="loan_auto_start_container" style="display: none;">
                                                <label class="token-label-sm">Auto Generate Number Start From</label>
                                                <input type="number" id="loan_no_auto_start" class="form-control border-2 fw-bold" name="loan_no_auto_start" value="{{ $settings->loan_no_format_auto_no ?? 1 }}" min="1" oninput="updatePreview('loan')">
                                            </div>

                                            <button type="button" class="btn btn-outline-primary w-100 rounded-pill fw-bold" onclick="clearFormat('loan')">
                                                <i class="bi bi-eraser-fill me-1"></i> Clear Format
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div> <!-- End loan_auto_builder_area -->
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <!-- ==========================================
             HISTORY TAB
             ========================================== -->
    <div class="tab-pane fade" id="history" role="tabpanel">
        <div class="card-modern p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h5 class="fw-bold mb-1">Configuration History</h5>
                    <p class="text-muted small mb-0">Track all changes made to application settings over time.</p>
                </div>
            </div>

            <div class="px-0">
                <table class="table w-100" id="historyDataTable">
                    <thead class="d-none">
                        <tr>
                            <th>Content</th>
                        </tr>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Persistent Save Action Bar -->
<div class="save-bar">
    <div class="d-flex align-items-center">
        <div class="status-indicator me-3 d-flex align-items-center">
            <div class="spinner-border spinner-border-sm text-primary d-none me-2" id="saveSpinner"></div>
            <span class="small fw-semibold text-slate-500" id="saveStatus">All changes synced.</span>
        </div>
    </div>
    <button type="submit" id="mainSubmitBtn" class="btn btn-primary rounded-pill px-5 fw-bold">
        <i class="bi bi-cloud-arrow-up-fill me-2"></i> Save Changes
    </button>
</div>

@endsection

@section('script')
<script>
    const customerTokens = {
        'Branch_No': 'BN-001',
        'Root_No': 'RN-01',
        'Center_No': 'CN-05',
        'Group_No': 'GN-02',
        'Auto_Id': '0001',
        'Day': '18',
        'Month': '02',
        'Year': '2026',
        'Monthly_Count': '045',
        'RootWise_Count': '012',
        'Center_Customer_Count': '088',
        'Customer_NIC': '200112341234'
    };

    const loanTokens = {
        'Loan_Pref': 'LN',
        'Branch_No': 'BN-001',
        'Root_Name': 'Maharagama',
        'Center_No': 'CN-05',
        'Center_Customer_Count': '088',
        'Group_No': 'GN-02',
        'Product_Code': 'PL-01',
        'Customer_No': 'C-1001',
        'Customer_Loan_Count': '02',
        'Auto_Id': '0001',
        'RootWise_Count': '012',
        'Year': '2026',
        'Monthly_Count': '045',
        'Customer_NIC': '200112341234'
    };

    /**
     * Collection Type Synchronization Logic
     */
    function syncCollectionType(value) {
        $('.collection-type-sync').val(value);
        toggleCollectionSettings(value);
    }

    function toggleCollectionSettings(type) {
        if (type === 'customizable') {
            // $('#container-fixed-days').hide();
            $('#container-customizable-days').removeClass('d-none').show();

            // Initialize/Re-initialize Select2 for customizable days
            // Force Re-initialize Select2 for customizable days
            const $select = $('#allowed_cycle_days_select');
            if ($select.hasClass('select2-hidden-accessible')) {
                $select.select2('destroy');
            }
            $select.select2({
                placeholder: 'Select allowed days',
                allowClear: true,
                closeOnSelect: false,
                width: '100%'
            });
        } else {
            $('#container-fixed-days').show();
            $('#container-customizable-days').hide();
        }
    }

    /**
     * Common function to sync the visual state of a card/element based on its input
     */
    function syncInputUI(input) {
        const $input = $(input);
        const isChecked = $input.prop('checked');

        // Handle Mode Cards
        const modeCard = $input.closest('.mode-card');
        if (modeCard.length) {
            isChecked ? modeCard.addClass('selected') : modeCard.removeClass('selected');
        }

        // Handle Day Labels
        const dayLabel = $input.closest('.day-label');
        if (dayLabel.length) {
            /* Any specific day label styling if needed - currently handled by CSS :checked */
        }

        // Handle Enable All Cards
        const enableAllCard = $input.closest('.enable-all-card');
        if (enableAllCard.length) {
            isChecked ? enableAllCard.addClass('selected') : enableAllCard.removeClass('selected');
        }
    }

    /**
     * Toggles a mode card and updates the group state
     */
    function toggleModeCard(checkbox) {
        syncInputUI(checkbox);

        // Update "Enable All" state based on type
        if (checkbox.classList.contains('collector-mode-input')) {
            updateEnableAllState('collector');
        } else if (checkbox.classList.contains('cashier-mode-input')) {
            updateEnableAllState('cashier');
        }
    }

    /**
     * Toggles all mode checkboxes for a section
     */
    function toggleAllModes(type, checkbox) {
        const checkboxes = document.querySelectorAll(`.${type}-mode-input`);
        checkboxes.forEach(cb => {
            cb.checked = checkbox.checked;
            syncInputUI(cb);
        });
        syncInputUI(checkbox); // Sync the "Enable All" card itself
    }

    /**
     * Updates the "Enable All" toggle based on individual status
     */
    function updateEnableAllState(type) {
        const checkboxes = $(`.${type}-mode-input`);
        const allChecked = checkboxes.length > 0 && checkboxes.toArray().every(cb => cb.checked);
        const enableAll = $(`#enable_all_${type}`);

        if (enableAll.length) {
            enableAll.prop('checked', allChecked);
            syncInputUI(enableAll);
        }
    }

    /**
     * selectAllDays - Toggles all days checkboxes
     */
    function selectAllDays() {
        const checkboxes = $('.day-input');
        const allChecked = checkboxes.toArray().every(cb => cb.checked);
        checkboxes.each(function() {
            $(this).prop('checked', !allChecked);
            syncInputUI(this);
        });
    }

    /**
     * Initialize UI states on load
     */
    $(document).ready(function() {
        // Sync all manual checkboxes and radios
        $('input[type="checkbox"], input[type="radio"]').each(function() {
            syncInputUI(this);
        });

        // Specific sync for grouped toggles
        updateEnableAllState('collector');
        updateEnableAllState('cashier');


        // Main Submit Button dynamic targeting
        $('#mainSubmitBtn').click(function(e) {
            const activeTab = $('.nav-link.active').attr('data-bs-target');
            const activeForm = $(activeTab).find('form');
            activeForm.submit();
        });

        // Initial Collection Type state
        const initialType = $('select[name="collection_type"]').val();
        toggleCollectionSettings(initialType);

        // Handle AJAX submissions for all tab forms
        window.handleAjaxFormSubmission('#generalSettingsForm');
        window.handleAjaxFormSubmission('#restrictionsSettingsForm');
        window.handleAjaxFormSubmission('#numberFormatsSettingsForm');
    });

    /**
     * Handles adding new rows to the operational document tables
     */
    function addRow(tableId, prefix) {
        const tbody = document.querySelector(`#${tableId} tbody`);
        const index = tbody.children.length + 1000;
        const row = document.createElement('tr');
        row.innerHTML = `
            <td><input type="text" class="form-control form-control-sm border-0 bg-transparent" name="${prefix}_name[${index}]" value="" placeholder="Enter document name"></td>
            <td>
                <div class="form-check form-switch d-flex justify-content-center">
                    <input type="hidden" name="${prefix}_required[${index}]" value="0">
                    <input class="form-check-input" type="checkbox" name="${prefix}_required[${index}]" value="1" onchange="syncInputUI(this)">
                </div>
            </td>
            <td><button type="button" class="btn btn-link link-danger p-0" onclick="removeRow(this)"><i class="bi bi-trash"></i></button></td>
        `;
        tbody.appendChild(row);
    }

    function removeRow(btn) {
        btn.closest('tr').remove();
    }

    function toggleBackdate(checkbox) {
        const containerWrapper = document.getElementById('backdate_container_wrapper');
        if (checkbox.checked) {
            containerWrapper.classList.remove('d-none');
        } else {
            containerWrapper.classList.add('d-none');
        }
        syncInputUI(checkbox);
    }

    /**
     * Updates the custom counter input
     */
    function updateCounter(id, delta) {
        const input = document.getElementById(`${id}_input`);
        const slider = document.getElementById(`${id}_slider`);
        let val = parseInt(input.value) + delta;

        const min = parseInt(input.min) || 1;
        const max = parseInt(input.max) || 20;

        if (val >= min && val <= max) {
            input.value = val;
            if (slider) slider.value = val;
        }
    }

    function syncSliderWithInput(input, sliderId) {
        const slider = document.getElementById(sliderId);
        if (slider) slider.value = input.value;
    }

    function syncInputWithSlider(slider, inputId) {
        const input = document.getElementById(inputId);
        if (input) input.value = slider.value;
    }

    /**
     * Dynamic Title and Description logic
     */
    const tabMeta = {
        'general': {
            title: 'General Settings',
            description: 'Configure basic application behavior and operational parameters.'
        },
        'restrictions': {
            title: 'Policy & Restrictions',
            description: 'Define system boundaries, loan policies, and repayment constraints.'
        },
        'number-formats': {
            title: 'Number Formats Settings',
            description: 'Customize identification patterns and sequence formats for customers and loans.'
        },
        'history': {
            title: 'Settings History',
            description: 'Audit log of all changes made to application configurations.'
        }
    };

    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
        const targetId = $(e.target).attr('data-bs-target').replace('#', '');
        const meta = tabMeta[targetId];
        if (meta) {
            $('#page-title, #sticky-page-title').text(meta.title);
            $('#page-description, #sticky-page-description').text(meta.description);
        }
        // Hide sticky header and save bar on History tab (no save action needed)
        if (targetId === 'history') {
            $('#sticky-header-container').hide();
            $('.save-bar').hide();
            initializeHistoryTable();
        } else {
            $('.save-bar').show();
        }
    });

    let historyTable = null;

    function initializeHistoryTable() {
        if ($.fn.DataTable.isDataTable('#historyDataTable')) {
            historyTable.ajax.reload();
            return;
        }

        historyTable = $('#historyDataTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: "{{ route('app-settings.history-data') }}",
            columns: [{
                data: 'card_content',
                name: 'date_time',
                orderable: true
            }],
            order: [
                [0, 'desc']
            ],
            language: {
                processing: '<div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div>',
                emptyTable: '<div class="text-center py-5 text-muted"><i class="bi bi-clock-history fs-1 d-block mb-3 opacity-25"></i>No settings history found yet.</div>'
            },
            drawCallback: function(settings) {
                // Add Date Dividers
                let lastDate = null;
                $('#historyDataTable tbody tr').each(function() {
                    const row = $(this);
                    const wrapper = row.find('.history-card-wrapper');
                    if (wrapper.length) {
                        const rawDate = wrapper.data('date');
                        if (rawDate !== lastDate) {
                            let displayDate = rawDate;

                            // Humanize date if possible
                            try {
                                const dateObj = new Date(rawDate);
                                const today = new Date();
                                const yesterday = new Date();
                                yesterday.setDate(yesterday.getDate() - 1);

                                if (dateObj.toDateString() === today.toDateString()) {
                                    displayDate = 'Today';
                                } else if (dateObj.toDateString() === yesterday.toDateString()) {
                                    displayDate = 'Yesterday';
                                } else {
                                    displayDate = dateObj.toLocaleDateString(undefined, {
                                        year: 'numeric',
                                        month: 'short',
                                        day: 'numeric'
                                    });
                                }
                            } catch (e) {}

                            row.before(`<tr class="date-divider-row"><td colspan="1"><div class="date-divider text-center mb-4"><span class="date-label px-3 py-1">${displayDate}</span></div></td></tr>`);
                            lastDate = rawDate;
                        }
                    }
                });
            }
        });
    }

    // Initial Trigger
    $(document).ready(function() {
        const activeTarget = $('.nav-link.active').attr('data-bs-target').replace('#', '');
        const meta = tabMeta[activeTarget];
        if (meta) {
            $('#page-title, #sticky-page-title').text(meta.title);
            $('#page-description, #sticky-page-description').text(meta.description);
        }
    });

    // Updated scroll listener for smoother display
    window.addEventListener('scroll', () => {
        const header = document.getElementById('sticky-header-container');
        const isHistoryTab = document.querySelector('#history-tab.active');

        // 1. Immediate Exit: If on History tab, force hide and stop execution
        if (isHistoryTab) {
            header.style.display = 'none';
            header.style.opacity = '0'; // Reset opacity so it doesn't "pop" in later
            return;
        }

        // 2. Logic for other tabs
        if (window.scrollY > 150) {
            header.style.display = 'block';
            // Small delay to allow 'display: block' to register before animating opacity
            requestAnimationFrame(() => {
                header.style.opacity = '1';
                header.style.transform = 'translateY(0)';
            });
        } else {
            header.style.opacity = '0';
            header.style.transform = 'translateY(-10px)';

            // Wait for the transition (300ms) before setting display to none
            setTimeout(() => {
                // Re-check scroll position to prevent flickering if user scrolls back up fast
                if (window.scrollY <= 150) {
                    header.style.display = 'none';
                }
            }, 300);
        }
    });

    /**
     * Token Builder Logic (Robust version with token-list tracking)
     */

    // Helper to get tokens array from input's data attribute
    function getTokens(type) {
        const input = document.getElementById(`${type}_format_input`);
        const tokenString = input.getAttribute('data-tokens') || "";
        return tokenString ? tokenString.split(',') : [];
    }

    // Helper to save tokens array and update the pattern input
    function saveTokens(type, tokens) {
        const input = document.getElementById(`${type}_format_input`);
        let separator = document.getElementById(`${type}_separator`).value;
        if (separator === 'none') separator = '';

        input.setAttribute('data-tokens', tokens.join(','));
        
        // Pattern value for backend storage will now include lengths if set: e.g. "Auto_Id:4"
        input.value = tokens.join(separator);

        renderTokens(type);
    }

    function addToken(type, token) {
        const tokensWithLength = ['Monthly_Count', 'RootWise_Count', 'Center_Customer_Count', 'Auto_Id'];
        if (tokensWithLength.includes(token)) {
            Swal.fire({
                title: 'Enter Padding Length',
                text: 'How many digits should this number be padded to? (e.g., 4 makes it 0001)',
                input: 'number',
                inputValue: 4,
                showCancelButton: true,
                confirmButtonText: 'Add',
                inputValidator: (value) => {
                    if (!value || parseInt(value) <= 0) {
                        return 'Please enter a valid length greater than 0';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    let tokens = getTokens(type);
                    tokens.push(`${token}:${result.value}`);
                    saveTokens(type, tokens);
                    updatePreview(type);
                }
            });
        } else {
            let tokens = getTokens(type);
            tokens.push(token);
            saveTokens(type, tokens);
            updatePreview(type);
        }
    }

    function removeToken(type, index) {
        let tokens = getTokens(type);
        tokens.splice(index, 1);
        saveTokens(type, tokens);
        updatePreview(type);
    }

    function renderTokens(type) {
        const container = document.getElementById(`${type}_builder_container`);
        const tokens = getTokens(type);

        container.innerHTML = '';
        if (tokens.length === 0) return;

        tokens.forEach((token, index) => {
            const parts = token.split(':');
            const tokenName = parts[0];
            const tokenLen = parts[1] || "";

            const tokensWithLength = ['Monthly_Count', 'RootWise_Count', 'Center_Customer_Count', 'Auto_Id'];
            const hasLength = tokensWithLength.includes(tokenName);

            let lengthHtml = '';
            if (hasLength) {
                const lenVal = tokenLen || 4;
                lengthHtml = `
                    <span class="badge bg-white text-primary rounded-pill ms-2" 
                          style="cursor: pointer; font-size: 0.70rem; border: 1px solid #cce5ff;" 
                          title="Click to edit length" 
                          onclick="event.stopPropagation(); editTokenLength('${type}', ${index}, '${tokenName}', '${lenVal}')">
                        Len: ${lenVal} <i class="bi bi-pencil-square ms-1"></i>
                    </span>
                `;
            }

            const pill = document.createElement('div');
            pill.className = 'token-pill active-token animate__animated animate__fadeIn d-flex align-items-center gap-2';
            pill.innerHTML = `
                <span>${tokenName.replace(/_/g, ' ')}</span>
                ${lengthHtml}
                <i class="bi bi-x-circle-fill ms-1 text-danger cursor-pointer" onclick="removeToken('${type}', ${index})"></i>
            `;
            container.appendChild(pill);
        });
    }

    function editTokenLength(type, index, tokenName, currentLen) {
        Swal.fire({
            title: 'Edit Padding Length',
            text: `Length for ${tokenName.replace(/_/g, ' ')}`,
            input: 'number',
            inputValue: currentLen,
            showCancelButton: true,
            confirmButtonText: 'Save',
            inputValidator: (value) => {
                if (!value || parseInt(value) <= 0) {
                    return 'Please enter a valid length greater than 0';
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                let tokens = getTokens(type);
                tokens[index] = `${tokenName}:${result.value}`;
                saveTokens(type, tokens);
                updatePreview(type);
            }
        });
    }

    function updatePreview(type) {
        const input = document.getElementById(`${type}_format_input`);
        const preview = document.getElementById(`${type}_preview`);
        let separator = document.getElementById(`${type}_separator`).value;
        if (separator === 'none') separator = '';

        const startFromInput = document.getElementById(`${type}_no_auto_start`);
        const startFrom = startFromInput ? startFromInput.value : '1';
        const tokens = getTokens(type);
        const tokenMap = type === 'customer' ? customerTokens : loanTokens;

        // Check if Auto_Id is in tokens, toggle visibility of the startFrom input container
        const hasAutoId = tokens.some(t => t.split(':')[0] === 'Auto_Id');
        const autoStartContainer = document.getElementById(`${type}_auto_start_container`);
        if (autoStartContainer) {
            autoStartContainer.style.display = hasAutoId ? 'block' : 'none';
        }

        // Sync the pattern input with current separator
        input.value = tokens.join(separator);

        if (tokens.length === 0) {
            preview.innerText = '-';
            return;
        }

        const previewParts = tokens.map(t => {
            const parts = t.split(':');
            const tokenName = parts[0];
            const length = parseInt(parts[1]) || 0;
            
            let val = tokenMap[tokenName] || tokenName;
            
            // Override the Auto_Id mock value with the actual startFrom value for preview
            if (tokenName === 'Auto_Id') {
                val = startFrom;
            }
            
            // If length is specified, pad the value (if it's numeric-ish)
            if (length > 0) {
                // Remove non-numeric chars for padding preview if it looks like a number
                let numericVal = val.replace(/\D/g, '');
                if (numericVal) {
                    val = numericVal.padStart(length, '0');
                } else {
                    val = val.padStart(length, '0');
                }
            }
            return val;
        });

        preview.innerText = previewParts.join(separator);

        renderTokens(type);
    }


    function clearFormat(type) {
        const input = document.getElementById(`${type}_format_input`);
        input.value = '';
        input.setAttribute('data-tokens', '');
        renderTokens(type);
        updatePreview(type);
    }

    // Initialize builders and Select2 on load
    $(document).ready(function() {
        // Initialize Select2 for separators
        $('#customer_separator, #loan_separator').each(function() {
            const $this = $(this);
            $this.select2({
                minimumResultsForSearch: Infinity,
                width: '100%',
                placeholder: 'Select Separator'
            }).on('change', function() {
                updatePreview(this.id.split('_')[0]);
            });
        });

        // Initial setup for existing values if any
        ['customer', 'loan'].forEach(type => {
            const input = document.getElementById(`${type}_format_input`);
            let separator = document.getElementById(`${type}_separator`).value;
            if (separator === 'none') separator = '';

            if (input.value && separator && separator !== 'none') {
                // If we have an existing pattern and separator, try to populate tokens
                const existingTokens = input.value.split(separator);
                
                // Reconstruct lengths from DB json if available
                let lengthsMap = {};
                try {
                    lengthsMap = JSON.parse(input.getAttribute('data-lengths') || '{}');
                } catch(e) {}
                
                const tokensWithLengths = existingTokens.map(t => {
                    return lengthsMap[t] ? `${t}:${lengthsMap[t]}` : t;
                });
                
                input.setAttribute('data-tokens', tokensWithLengths.join(','));
                input.value = tokensWithLengths.join(separator); // sync ui format required for saving
            } else if (input.value) {
                // If separator is None/Empty but there's a value, and data-tokens is empty
                if (!input.getAttribute('data-tokens')) {
                    // Reconstruct length for single token
                    let token = input.value;
                    let lengthsMap = {};
                    try {
                        lengthsMap = JSON.parse(input.getAttribute('data-lengths') || '{}');
                    } catch(e) {}
                    
                    if (lengthsMap[token]) {
                        token = `${token}:${lengthsMap[token]}`;
                    }
                    
                    input.setAttribute('data-tokens', token);
                    input.value = token;
                }
            }
            renderTokens(type);
            updatePreview(type);
        });
    });

    // Auto-save on input change (Debounced) - Optional feature
    /*
    let timeout = null;
    $('input, select').on('change keyup', function() {
        clearTimeout(timeout);
        timeout = setTimeout(saveActiveTabSettings, 2000);
    });
    */
</script>
@endsection