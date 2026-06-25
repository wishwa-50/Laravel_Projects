@extends('layout.admin')
{{-- Groups tab styles included in head section below --}}

@section('head')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.2/main.min.css" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<style>
    /* ============================================
       FieldOps Admin Dashboard – Custom Styles
    ============================================ */
    :root {
        --fo-primary: #2563eb;
        --fo-success: #16a34a;
        --fo-warning: #d97706;
        --fo-danger: #dc2626;
        --fo-muted: #6b7280;
        --fo-border: #e5e7eb;
        --fo-bg: #f8fafc;
        --fo-card-bg: #ffffff;
        --fo-radius: 14px;
        --member-primary: #2563eb; /* Fix for Add Member modal */
    }

    .fo-page-title {
        font-size: 1.55rem;
        font-weight: 700;
        color: #111827;
        letter-spacing: -0.5px;
    }

    .fo-page-sub {
        font-size: 0.82rem;
        color: var(--fo-muted);
    }

    /* ---- Info Cards (Left Column) – Redesigned for Setup Tab ---- */
    .fo-setup-card {
        background: #fff;
        border-radius: 16px;
        border: 1px solid #f1f5f9;
        padding: 1.5rem;
        margin-bottom: 1.5rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.02), 0 2px 4px -2px rgba(0, 0, 0, 0.02);
    }

    .fo-setup-card .card-main-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.25rem;
    }

    .fo-setup-card .lbl-sm {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        color: #94a3b8;
        letter-spacing: 0.05em;
        margin-bottom: 2px;
    }

    .fo-setup-card .val-md {
        font-size: 1rem;
        font-weight: 700;
        color: #1e293b;
    }

    .fo-setup-card .sub-info-item {
        background: #f8fafc;
        border-radius: 12px;
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        height: auto;
    }

    .fo-setup-card .sub-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
    }

    .fo-stat-pill .stat-num {
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--fo-primary);
        line-height: 1;
    }

    .fo-stat-pill .stat-lbl {
        font-size: 0.65rem;
        color: var(--fo-muted);
        text-transform: uppercase;
        letter-spacing: 0.06em;
    }

    .fo-officer-avatar {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        font-weight: 700;
        background: #e0e7ff;
        color: #4338ca;
        flex-shrink: 0;
    }

    .fo-tab-btn i {
        font-size: 1.1rem;
    }

    .fo-tab-btn span {
        font-size: 0.9rem;
        font-weight: 600;
    }

    .fo-tab-btn.active {
        background: #2563eb;
        color: #fff;
        border-color: #2563eb;
    }

    /* Modal Styling */
    .modal-content {
        background-color: #ffffff !important;
        border: none !important;
        border-radius: 1rem !important;
    }

    .modal-header {
        background-color: #ffffff !important;
        border-bottom: 1px solid #f3f4f6 !important;
        padding: 1.5rem !important;
    }

    .modal-body {
        background-color: #ffffff !important;
        padding: 1.5rem !important;
    }

    .modal-footer {
        background-color: #ffffff !important;
        border-top: 1px solid #f3f4f6 !important;
        padding: 1.25rem !important;
    }

    /* DataTables styling refinement */

    .fo-arrow-btn {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        border: 1.5px solid var(--fo-border);
        background: #fff;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--fo-muted);
        cursor: pointer;
        transition: all 0.2s;
    }

    .fo-arrow-btn:hover {
        background: var(--fo-primary);
        color: #fff;
        border-color: var(--fo-primary);
    }

    .fo-link-id {
        color: var(--fo-primary);
        font-weight: 700;
        font-size: 0.87rem;
    }

    /* ---- Management Tables (Right Column) ---- */
    .fo-section-card {
        background: var(--fo-card-bg);
        border: 1px solid var(--fo-border);
        border-radius: var(--fo-radius);
        overflow: hidden;
    }

    .fo-setup-card .card-header {
        padding: 0.1rem 0.4rem;
        border-bottom: 1px solid var(--fo-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 35px;
    }

    .fo-section-header {
        padding: 1.1rem 1.4rem;
        border-bottom: 1px solid var(--fo-border);
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .fo-section-header h6 {
        font-size: 0.95rem;
        font-weight: 700;
        color: #111827;
        margin: 0;
    }

    .fo-section-header p {
        font-size: 0.72rem;
        color: var(--fo-muted);
        margin: 2px 0 0;
    }
    .fo-add-btn {
        background: linear-gradient(135deg, var(--fo-primary), #1d4ed8);
        color: #fff;
        border: none;
        border-radius: 10px;
        padding: 0.5rem 1.1rem;
        font-size: 0.82rem;
        font-weight: 600;
        cursor: pointer;
        transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
        white-space: nowrap;
        box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2), 0 2px 4px -2px rgba(37, 99, 235, 0.1);
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }
 
    .fo-add-btn:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af);
        transform: translateY(-1px);
        box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3), 0 4px 6px -4px rgba(37, 99, 235, 0.1);
    }
 
    .fo-add-btn:active {
        transform: translateY(0);
    }
 
    /* Modern Button Treatments */
    .btn-primary {
        background: linear-gradient(135deg, #2563eb, #1d4ed8) !important;
        border: none !important;
        box-shadow: 0 4px 6px -1px rgba(37, 99, 235, 0.2) !important;
        transition: all 0.2s !important;
    }
 
    .btn-primary:hover {
        background: linear-gradient(135deg, #1d4ed8, #1e40af) !important;
        transform: translateY(-1px);
        box-shadow: 0 8px 12px -3px rgba(37, 99, 235, 0.3) !important;
    }
 
    .btn-success {
        background: linear-gradient(135deg, #16a34a, #15803d) !important;
        border: none !important;
        box-shadow: 0 4px 6px -1px rgba(22, 163, 74, 0.2) !important;
        transition: all 0.2s !important;
    }
 
    .btn-success:hover {
        background: linear-gradient(135deg, #15803d, #166534) !important;
        transform: translateY(-1px);
        box-shadow: 0 8px 12px -3px rgba(22, 163, 74, 0.3) !important;
    }
 
    .btn-light {
        background: #f8fafc !important;
        border: 1px solid #e2e8f0 !important;
        color: #64748b !important;
    }
 
    .hover-scale {
        transition: transform 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }
 
    .hover-scale:hover {
        transform: scale(1.03);
    }
    .fo-search-bar {
        display: flex;
        align-items: center;
        gap: 0.6rem;
        padding: 0.7rem 1.2rem;
        border-bottom: 1px solid var(--fo-border);
        background: #fafafa;
    }

    .fo-search-bar input {
        border: none;
        background: transparent;
        outline: none;
        font-size: 0.82rem;
        color: #374151;
        flex: 1;
    }

    .fo-search-bar input::placeholder {
        color: #9ca3af;
    }

    .fo-filter-icon {
        width: 28px;
        height: 28px;
        border: 1.5px solid var(--fo-border);
        border-radius: 7px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--fo-muted);
        cursor: pointer;
    }

    .fo-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.82rem;
    }

    .fo-table thead th {
        padding: 0.6rem 1.2rem;
        font-size: 0.72rem;
        font-weight: 600;
        color: var(--fo-muted);
        text-transform: uppercase;
        letter-spacing: 0.06em;
        background: #fafafa;
        border-bottom: 1px solid var(--fo-border);
    }

    .fo-table tbody td {
        padding: 0.75rem 1.2rem;
        border-bottom: 1px solid #f3f4f6;
        color: #374151;
    }

    .fo-table tbody tr:last-child td {
        border-bottom: none;
    }

    .fo-table tbody tr:hover td {
        background: #fafbff;
    }

    .fo-status-active {
        color: #15803d;
        font-weight: 600;
    }

    .fo-status-pending {
        color: #b45309;
        font-weight: 600;
    }
    .fo-icon-btn {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        border: 1px solid var(--fo-border);
        background: #ffffff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: var(--fo-muted);
        cursor: pointer;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
    }
 
    .fo-icon-btn:hover {
        border-color: var(--fo-primary);
        color: var(--fo-primary);
        background: #f0f7ff;
        transform: translateY(-1px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }
 
    .fo-icon-btn.del:hover {
        border-color: var(--fo-danger);
        color: var(--fo-danger);
        background: #fff1f2;
    }
    .fo-pagination {
        display: flex;
        align-items: center;
        gap: 0.3rem;
        padding: 0.6rem 1.2rem;
        border-top: 1px solid var(--fo-border);
        font-size: 0.78rem;
        color: var(--fo-muted);
    }

    .fo-page-count {
        margin-right: auto;
    }

    .fo-pg-btn {
        width: 28px;
        height: 28px;
        border-radius: 7px;
        border: 1.5px solid var(--fo-border);
        background: #fff;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        cursor: pointer;
        transition: all 0.15s;
    }

    .fo-pg-btn.active,
    .fo-pg-btn:hover {
        background: var(--fo-primary);
        border-color: var(--fo-primary);
        color: #fff;
    }

    .fo-member-avatar {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        font-weight: 700;
        margin-right: 0.5rem;
        flex-shrink: 0;
    }

    .av-blue {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .av-purple {
        background: #ede9fe;
        color: #7c3aed;
    }

    .av-green {
        background: #dcfce7;
        color: #15803d;
    }

    /* ---- Tab Navigation ---- */
    .fo-tab-nav::-webkit-scrollbar {
        display: none;
    }

    .fo-tab-nav {
        display: flex;
        align-items: center;
        gap: 0.75rem;
        border-bottom: none;
        background: transparent;
        padding: 0 1.5rem;
        overflow-x: auto;
        white-space: nowrap;
        -ms-overflow-style: none;
        /* IE and Edge */
        scrollbar-width: none;
        /* Firefox */
    }

    .fo-tab-btn {
        display: flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.6rem 1.4rem;
        font-size: 0.85rem;
        font-weight: 600;
        color: #64748b;
        background: #f8fafc;
        border: 1px solid transparent;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s;
        white-space: nowrap;
    }

    .fo-tab-btn.active {
        color: #0ea5e9;
        background: #ffffff;
        border: 1px solid #e0f2fe;
        border-bottom: 2px solid #0ea5e9;
        position: relative;
    }
 
    /* Dynamic Active Indicator Dot */
    .fo-tab-btn.active::after {
        content: '';
        position: absolute;
        top: 2px;
        right: 2px;
        width: 8px;
        height: 8px;
        background-color: var(--fo-success);
        border: 2px solid #fff;
        border-radius: 50%;
        box-shadow: 0 0 0 1px rgba(0,0,0,0.05);
    }

    .fo-tab-btn:hover:not(.active) {
        color: #374151;
    }

    .fo-tab-panel {
        display: none;
    }

    .fo-tab-panel.active {
        display: block;
    }

    /* ---- {{ $routeLabel }} Tab ---- */
    .rt-info-card {
        background: #fff;
        border: 1px solid var(--fo-border);
        border-radius: 12px;
        padding: 1.2rem 1.3rem;
    }

    .rt-kv-label {
        font-size: 0.68rem;
        color: var(--fo-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .rt-kv-value {
        font-size: 0.88rem;
        font-weight: 600;
        color: #111827;
    }

    .rt-officer-row {
        display: flex;
        align-items: center;
        gap: 0.7rem;
        padding: 0.6rem 0.8rem;
        border: 1px solid var(--fo-border);
        border-radius: 10px;
        margin-bottom: 0.5rem;
        background: #fafafa;
    }

    .rt-officer-av {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.78rem;
        font-weight: 700;
        flex-shrink: 0;
    }

    .rt-primary-badge {
        background: #dbeafe;
        color: #1d4ed8;
        font-size: 0.65rem;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 20px;
    }

    .rt-badge-active {
        background: #dcfce7;
        color: #15803d;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 2px 9px;
        border-radius: 20px;
    }

    .rt-badge-pending {
        background: #fef3c7;
        color: #b45309;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 2px 9px;
        border-radius: 20px;
    }

    .rt-badge-inactive {
        background: #f3f4f6;
        color: #6b7280;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 2px 9px;
        border-radius: 20px;
    }

    .rt-type-icon {
        color: var(--fo-muted);
        font-size: 0.8rem;
        margin-right: 0.25rem;
    }

    /* ---- Selected Row Highlight ---- */
    #centers-table tr.table-active td {
        background-color: #dbeafe !important;
        border-left-color: #2563eb;
    }
    #centers-table tr.table-active td:first-child {
        border-left: 4px solid #2563eb;
    }
    #centers-table tr.table-active {
        box-shadow: inset 0 0 0 1px rgba(37, 99, 235, 0.15);
    }

    /* ---- Centers Tab ---- */
    .ct-stat-card {
        background: #fff;
        border: 1px solid var(--fo-border);
        border-radius: 12px;
        padding: 1.2rem 1.4rem;
        flex: 1;
    }

    .ct-stat-card .big-num {
        font-size: 2.2rem;
        font-weight: 700;
        line-height: 1;
        color: #111827;
    }

    .ct-stat-card .trend {
        font-size: 0.75rem;
        color: #16a34a;
        font-weight: 600;
    }

    .ct-stat-card .lbl {
        font-size: 0.72rem;
        color: var(--fo-muted);
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.3rem;
    }

    .ct-center-link {
        color: var(--fo-primary);
        font-weight: 600;
        font-size: 0.83rem;
        text-decoration: none;
    }

    .ct-center-link:hover {
        text-decoration: underline;
    }

    .ct-officer-av {
        width: 28px;
        height: 28px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.68rem;
        font-weight: 700;
        flex-shrink: 0;
    }

    .ct-badge-inactive {
        background: #fee2e2;
        color: #dc2626;
        font-size: 0.72rem;
        font-weight: 600;
        padding: 2px 9px;
        border-radius: 20px;
    }

    /* ---- Members Tab ---- */
    .mb-profile-card {
        background: #fff;
        border: 1px solid var(--fo-border);
        border-radius: 14px;
        padding: 1.5rem;
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .mb-profile-av {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: #e0e7ff;
        color: #4338ca;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.6rem;
        font-weight: 700;
        border: 3px solid #fff;
        box-shadow: 0 2px 12px rgba(0, 0, 0, 0.1);
        margin-bottom: 0.75rem;
        position: relative;
    }

    .mb-online-dot {
        width: 14px;
        height: 14px;
        background: #16a34a;
        border-radius: 50%;
        border: 2px solid #fff;
        position: absolute;
        bottom: 2px;
        right: 2px;
    }

    .mb-meta-row {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.8rem;
        color: #374151;
        padding: 0.4rem 0;
        border-bottom: 1px solid #f3f4f6;
    }

    .mb-meta-row:last-child {
        border-bottom: none;
    }

    .mb-meta-row i {
        color: var(--fo-muted);
        width: 16px;
        flex-shrink: 0;
    }

    .mb-delinquent-badge {
        background: #fee2e2;
        color: #dc2626;
        font-size: 0.72rem;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 20px;
    }

    .mb-search-input {
        flex: 1;
        border: 1px solid var(--fo-border);
        border-radius: 8px;
        padding: 0.45rem 0.9rem 0.45rem 2.2rem;
        font-size: 0.83rem;
        outline: none;
        background: #fff url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='14' height='14' viewBox='0 0 24 24' fill='none' stroke='%239ca3af' stroke-width='2'%3E%3Ccircle cx='11' cy='11' r='8'/%3E%3Cline x1='21' y1='21' x2='16.65' y2='16.65'/%3E%3C/svg%3E") no-repeat 0.7rem center;
    }

    .mb-search-input:focus {
        border-color: var(--fo-primary);
    }

    .mb-filter-select {
        border: 1px solid var(--fo-border);
        border-radius: 8px;
        padding: 0.42rem 0.8rem;
        font-size: 0.8rem;
        color: #374151;
        outline: none;
    }

    /* ---- FullCalendar Custom Overrides ---- */
    .fc-theme-standard .fc-scrollgrid { border: 1px solid var(--fo-border); border-radius: 8px; overflow: hidden; }
    .fc-theme-standard td, .fc-theme-standard th { border-color: var(--fo-border); }
    .fc .fc-day-today { background-color: transparent !important; }
    .fc .fc-col-header-cell.fc-day-today { border-top: 3px solid var(--fo-primary) !important; }
    .fc .fc-col-header-cell.fc-day-today .fc-col-header-cell-cushion { color: var(--fo-primary) !important; font-weight: 700; }
    .fc .fc-col-header-cell-cushion { 
        text-transform: uppercase; font-size: 0.75rem; font-weight: 600; color: var(--fo-muted); 
        padding: 12px 0 !important; text-decoration: none !important;
    }
    .fc .fc-timegrid-slot-label-cushion { font-size: 0.7rem; font-weight: 600; color: var(--fo-muted); text-transform: uppercase; }
    .fc .fc-timegrid-axis-cushion::after { content: "\F287"; font-family: "bootstrap-icons"; font-size: 1rem; color: var(--fo-muted); }
    .fc .fc-timegrid-axis-cushion { display: flex; align-items: center; justify-content: center; width: 100%; height: 100%; }
    .fc-v-event {
        background-color: transparent !important; border: none !important; box-shadow: none !important;
    }
    .fc-event-main-custom { font-size: 0.75rem; font-weight: 600; line-height: 1.2; }
    .fc-event-time-custom { font-size: 0.65rem; opacity: 0.8; margin-top: 2px; }
    .fc-event-icon-custom { margin-right: 3px; }

    /* Expand calendar slot height */
    .fc .fc-timegrid-slot { height: 4.5rem !important; }

    /* Tooltip styles */
    .fo-calendar-tooltip {
        position: absolute; z-index: 10001; background: #1f2937; color: white; padding: 8px 12px;
        border-radius: 6px; font-size: 0.75rem; pointer-events: none; shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1);
        min-width: 180px;
    }
    .fo-calendar-tooltip strong { display: block; margin-bottom: 2px; color: #3b82f6; }

    /* Polished Widgets Styles */
    .fo-insight-badge { font-size: 0.7rem; letter-spacing: 0.05em; font-weight: 700; color: #9ca3af; margin-top: 4px; }
    .fo-insight-value { transition: transform 0.2s; }
    .fo-insight-value { transition: transform 0.2s; }
    .fo-insight-value:hover { transform: translateY(-2px); }

    /* Sticky Header & Navigation Styles */
    .fo-sticky-wrap {
        position: sticky;
        top: 80px; /* Offset for fixed navbar */
        z-index: 1020;
        background: #f8fafc; /* Match --asipiya-bg / --fo-bg */
        margin: 0 -1.3rem !important;
        padding: 0 0 0.5rem 1.5rem !important;
        transition: all 0.3s ease;
        border-bottom: 1px solid transparent;
        border-radius: 25px 25px 0 0;
    }

    .fo-sticky-wrap.is-sticky {
        background: rgba(248, 250, 252, 0.9);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05);
        border-bottom-color: #e5e7eb;
        padding-top: 0.75rem !important;
        padding-bottom: 0.75rem !important;
    }

    /* Adjustments for sticky mode */
    .fo-sticky-wrap.is-sticky .bi-geo-alt.fs-3 { font-size: 1.5rem !important; }
    .fo-sticky-wrap.is-sticky .rounded-3.me-3.shadow-sm { width: 40px !important; height: 40px !important; }
    .fo-sticky-wrap.is-sticky h2.fw-bold { font-size: 1.15rem !important; margin-bottom: 0 !important; }
    .fo-sticky-wrap.is-sticky p.fo-page-sub { display: none; }
    .fo-sticky-wrap.is-sticky .mt-4 { margin-top: 0.5rem !important; }
</style>
@endsection

@section('content')
<div class="fo-sticky-wrap">
    <div class="row align-items-center mb-0 g-3">
        <div class="col-xl-4 col-lg-12 py-1 px-4 d-flex align-items-center">
            <div class="d-flex justify-content-center align-items-center rounded-3 me-3 shadow-sm transition-all" style="width: 52px; height: 52px; background-color: #f0f9ff; color: #0ea5e9; border: 1px solid #e0f2fe;">
                <i class="bi bi-geo-alt fs-3 transition-all"></i>
            </div>
            <div>
                <h2 class="fw-bold mb-1 transition-all" style="font-size:1.35rem; color: #0f172a;">
                    Field Structure Setup
                </h2>
                <p class="fo-page-sub mb-0 " style="font-size: 0.85rem;">manage field operations, collection days, centers, and members</p>
            </div>
        </div>
        <div class="col-xl-8 col-lg-12 pe-4">
            <div class="row g-2 align-items-end p-0 m-0">
                {{-- {{ $routeLabel }} --}}
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small fw-semibold  mb-2 d-block" style="font-size: 0.75rem;">
                        <i class="bi bi-calendar3 me-1"></i>{{ $routeLabel }}
                    </label>
                    <select class="form-select select2 w-100" id="fo-select-route" data-placeholder="Select {{ $routeLabel }}">
                        <option value=""></option>
                        @foreach($routes as $route)
                        <option value="{{ $route->id }}">{{ $route->route_name }}</option>
                        @endforeach
                    </select>
                </div>
                {{-- Center --}}
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small fw-semibold  mb-2 d-block" style="font-size: 0.75rem;">
                        <i class="bi bi-building me-1"></i>Center(CSU)
                    </label>
                    <select class="form-select select2 w-100" id="fo-select-center" data-placeholder="Select Center(CSU)" disabled>
                        <option value=""></option>
                    </select>
                </div>
                {{-- Group --}}
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small fw-semibold  mb-2 d-block" style="font-size: 0.75rem;">
                        <i class="bi bi-diagram-3 me-1"></i>Group
                    </label>
                    <select class="form-select select2 w-100" id="fo-select-group" data-placeholder="Select Group" disabled>
                        <option value=""></option>
                    </select>
                </div>
                {{-- Member --}}
                <div class="col-12 col-sm-6 col-md-3">
                    <label class="form-label small fw-semibold  mb-2 d-block" style="font-size: 0.75rem;">
                        <i class="bi bi-person me-1"></i>Member
                    </label>
                    <select class="form-select select2 w-100" id="fo-select-member" data-placeholder="Select Member" disabled>
                        <option value=""></option>
                    </select>
                </div>
            </div>
        </div>
        <div class="container-fluid py-0 px-0 mt-3 transition-all">
            {{-- Tab Navigation --}}
            <div class="fo-tab-nav">
                <button class="fo-tab-btn active" onclick="switchTab('setup', this)">
                    <i class="bi bi-house"></i> Setup
                </button>
                <button class="fo-tab-btn" onclick="switchTab('routes', this)">
                    <i class="bi bi-geo-alt"></i> {{ $routeLabel }}
                </button>
                <button class="fo-tab-btn" onclick="switchTab('centers', this)">
                    <i class="bi bi-building"></i> Centers(CSU)
                </button>
                <button class="fo-tab-btn" onclick="switchTab('groups', this)">
                    <i class="bi bi-people"></i> Groups
                </button>
                <button class="fo-tab-btn" onclick="switchTab('members', this)">
                    <i class="bi bi-person"></i> Members
                </button>
            </div>
        </div>
    </div>
</div>

{{-- ===================== SETUP TAB ===================== --}}
<div class="fo-tab-panel active" id="tab-setup">
    <div class="container-fluid py-1 px-4">

        {{-- Full Page Empty State --}}
        <div id="setup-empty-state-wrap" class="d-flex flex-column align-items-center justify-content-center text-center w-100" style="min-height: 75vh;">
            <img src="{{ asset('assets/images/empty-state-full.png') }}" alt="No Selection" class="img-fluid mb-4" style="max-width: 500px; opacity: 0.95; filter: drop-shadow(0px 10px 15px rgba(0,0,0,0.05)); mix-blend-mode: multiply;">
            <p style="color: #64748b; font-size: 1.05rem; max-width: 500px; line-height: 1.6;">You haven't selected any {{ $routeLabel }} yet.<br>Select a <strong>{{ $routeLabel }}</strong> from the dropdown above to get started and see them visualized here.</p>
        </div>

        {{-- Cards Area (Hidden Initially) --}}
        <div class="row" id="setup-cards-row" style="display: none;">
            <div class="mt-1 col-xl-6 col-md-12" id="setup-route-card-col" style="display: none;">
                {{-- Collection Day Information Card --}}
                <div class="fo-setup-card">
                    <div class="card-header d-flex align-items-center justify-content-between mb-3 border-bottom pb-2">
                        <h5 class="fw-bold mb-0 text-dark">{{ $routeLabel }} Information & Officers</h5>
                        <button class="btn btn-outline-primary btn-sm ms-auto js-assign-officer-btn" data-route-id="">Assign</button>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="card-main-icon" style="background: #e0fcf2; color: #059669;"><i class="bi bi-geo"></i></div>
                        <div>
                            <div class="lbl-sm">{{ $routeLabel }} NAME</div>
                            <div class="val-md kv-cd-name">-</div>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="sub-info-item">
                                <div class="sub-icon" style="background: #e0f2fe; color: #0284c7;"><i class="bi bi-qr-code"></i></div>
                                <div>
                                    <div class="lbl-sm">CODE</div>
                                    <div class="val-md kv-cd-code">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="sub-info-item">
                                <div class="sub-icon" style="background: #f0fdf4; color: #16a34a;"><i class="bi bi-stack"></i></div>
                                <div>
                                    <div class="lbl-sm">COLLECTION</div>
                                    <div class="val-md kv-cd-freq">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="sub-info-item">
                                <div class="sub-icon" style="background: #f5f3ff; color: #7c3aed;"><i class="bi bi-calendar-event"></i></div>
                                <div>
                                    <div class="lbl-sm">DAY</div>
                                    <div class="val-md kv-cd-day">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="sub-info-item">
                                <div class="sub-icon" style="background: #f0f9ff; color: #0369a1;"><i class="bi bi-calendar-check"></i></div>
                                <div>
                                    <div class="lbl-sm">CREATED</div>
                                    <div class="val-md kv-cd-created">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="mt-3 pt-3 border-top">
                        <h6 class="fw-bold text-dark mb-1" style="font-size: 0.85rem;">Credit Officers</h6>
                        <p class=" mb-3" style="font-size: 0.75rem;">Assigned personnel for this Collection Days collection</p>
                        <div class="kv-cd-officers-list d-flex flex-wrap gap-2">
                            <div class=" small fst-italic">Select a {{ strtolower($routeLabel) }} to view officers</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-6 col-md-12 mt-2 mb-3" id="setup-center-card-col" style="display: none;">
                <div class="fo-setup-card h-100 mb-0">
                    <div class="card-header">
                        <h4 class="fw-bold mb-3 mt-4 mt-xl-0">Center(CSU) Information & Officers</h5>
                    </div>
                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <div class="d-flex align-items-center gap-3">
                                <div class="card-main-icon" style="background: #f0fdf4; color: #16a34a;"><i class="bi bi-building"></i></div>
                                <div>
                                    <div class="lbl-sm">CENTER(CSU) NAME</div>
                                    <div class="val-md kv-ci-name">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 border-start ps-4">
                            <div class="d-flex align-items-center gap-3">
                                <div class="card-main-icon" style="background: #fff7ed; color: #f97316;"><i class="bi bi-person-badge"></i></div>
                                <div>
                                    <div class="lbl-sm">LEADER</div>
                                    <div class="val-md kv-ci-leader">-</div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="sub-info-item">
                                <div class="lbl-sm me-auto">COLLECTION DAY CODE</div>
                                <div class="val-md kv-ci-code">-</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="sub-info-item">
                                <div class="lbl-sm me-auto">CONTACT</div>
                                <div class="val-md kv-ci-contact">-</div>
                            </div>
                        </div>
                    </div>
                    <div class="sub-info-item mb-3">
                        <div class="lbl-sm me-auto">CENTER ADDRESS</div>
                        <div class="val-md kv-ci-address">-</div>
                    </div>
                    <div class="mt-3 pt-3 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.85rem;">Field Officer In-Charge</h6>
                            <button class="fo-add-btn js-assign-center-officer-btn" style="font-size:.75rem;padding:.3rem .7rem;"><i class="bi bi-person-plus me-1"></i>Assign</button>
                        </div>
                        <div class="bg-light p-2 rounded-3 d-flex align-items-center">
                            <div class="bg-white rounded-circle d-flex align-items-center justify-content-center text-success fw-bold shadow-sm me-3" style="width: 40px; height: 40px; font-size: 1rem;">
                                <span class="kv-ci-officer-initials">FO</span>
                            </div>
                            <div>
                                <div class="fw-bold text-dark kv-ci-officer-name" style="font-size: 0.9rem;">-</div>
                                <div class="" style="font-size: 0.75rem;">Primary Field Officer</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
        <div class="row">
            <div class="col-xl-6 col-md-12 mt-2 mb-3" id="setup-group-card-col" style="display: none;">
                <div class="fo-setup-card h-100 mb-0">
                    <div class="card-header">
                        <h4 class="fw-bold mb-3 mt-4 mt-xl-0">Group Information & Overview</h5>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="card-main-icon" style="background: #eff6ff; color: #2563eb;"><i class="bi bi-people"></i></div>
                        <div>
                            <div class="lbl-sm">GROUP CODE</div>
                            <div class="val-md kv-gi-code">-</div>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="sub-info-item">
                                <div class="lbl-sm me-auto">LEADER</div>
                                <div class="val-md kv-gi-leader">-</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="sub-info-item">
                                <div class="lbl-sm me-auto">CONTACT</div>
                                <div class="val-md kv-gi-contact">-</div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="sub-info-item">
                                <div class="lbl-sm me-auto">MEMBERS</div>
                                <div class="val-md kv-gi-members">0</div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="sub-info-item">
                                <div class="lbl-sm me-auto">STATUS</div>
                                <div class="val-md kv-gi-status" style="color: #2563eb;">-</div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <div class="col-xl-6 col-md-12 mt-2 mb-3" id="setup-member-card-col" style="display: none;">
                <div class="fo-setup-card h-100 mb-0">
                    <div class="card-header">
                        <h4 class="fw-bold mb-3 mt-4 mt-xl-0">Member Information</h5>
                    </div>
                    <div class="d-flex align-items-center gap-3 mb-4">
                        <div class="card-main-icon" style="background: #fdf2f8; color: #db2777;"><i class="bi bi-person-circle"></i></div>
                        <div>
                            <div class="lbl-sm">MEMBER NAME</div>
                            <div class="val-md kv-mi-name">-</div>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <div class="sub-info-item flex-column align-items-start">
                                <div class="lbl-sm">NIC</div>
                                <div class="val-md kv-mi-nic">-</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="sub-info-item flex-column align-items-start">
                                <div class="lbl-sm">MEMBER ID</div>
                                <div class="val-md kv-mi-id">-</div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="sub-info-item flex-column align-items-start">
                                <div class="lbl-sm">STATUS</div>
                                <div class="val-md kv-mi-status" style="color: #16a34a;">-</div>
                            </div>
                        </div>
                    </div>
                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <div class="sub-info-item flex-column align-items-start">
                                <div class="lbl-sm">GENDER</div>
                                <div class="val-md kv-mi-gender">-</div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="sub-info-item flex-column align-items-start">
                                <div class="lbl-sm">CONTACT</div>
                                <div class="val-md kv-mi-contact">-</div>
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="sub-info-item flex-column align-items-start">
                                <div class="lbl-sm">CREATED</div>
                                <div class="val-md kv-mi-created">-</div>
                            </div>
                        </div>

                    </div>
                    <div class="sub-info-item flex-column align-items-start">
                        <div class="lbl-sm">ADDRESS</div>
                        <div class="val-md kv-mi-address" style="font-size: 0.85rem;">-</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- ===================== ROUTES TAB ===================== --}}
<div class="fo-tab-panel" id="tab-routes">
    <div class="container-fluid py-3 px-4">
        <div class="row g-4">
            {{-- Left: {{ $routeLabel }} Info --}}
            <div class="col-lg-4">
                <div class="rt-info-card mb-3">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <div>
                            <h6 class="fw-bold mb-0" style="font-size:.97rem;">{{ $routeLabel }} Information</h6>
                        </div>
                        <!-- <button class="fo-icon-btn"><i class="bi bi-pencil" style="font-size:.75rem;"></i></button> -->
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <div class="rt-kv-label">{{ $routeLabel }} Name</div>
                            <div class="rt-kv-value kv-ri-name">{{ $routes->first()->route_name ?? '-' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="rt-kv-label">{{ $routeLabel }} Code</div>
                            <div class="rt-kv-value kv-ri-code">{{ $routes->first()->root_code ?? '-' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="rt-kv-label">Collection Type</div>
                            <div class="rt-kv-value kv-ri-type">{{ $routes->first()->collection_type ?? '-' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="rt-kv-label">Frequency</div>
                            <div class="rt-kv-value kv-ri-day">{{ optional($routes->first())->collection_day_full_name ?: '-' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="rt-kv-label">Created On</div>
                            <div class="rt-kv-value kv-ri-created">{{ optional($routes->first())->created_at ? $routes->first()->created_at->format('M d, Y') : '-' }}</div>
                        </div>
                        <div class="col-6">
                            <div class="rt-kv-label">Current Status</div>
                            <span class="rt-badge-active">Active</span>
                        </div>
                    </div>
                </div>
                <div class="rt-info-card">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div>
                            <h6 class="fw-bold mb-0" style="font-size:.9rem;"><i class="bi bi-people me-2 "></i>Assigned Officers</h6>
                            <div id="rt-officers-count" style="font-size:.72rem;color:#9ca3af;">Total {{ $routes->isNotEmpty() ? $routes->first()->officers->count() : 0 }} officers assigned to this operational route.</div>
                        </div>
                        <button class="fo-add-btn js-assign-officer-btn" style="font-size:.75rem;padding:.3rem .7rem;" data-route-id="{{ optional($routes->first())->id }}"><i class="bi bi-person-plus me-1"></i>Assign</button>
                    </div>
                    <div class="rt-officers-container kv-ri-officers">
                        @if($routes->isNotEmpty() && $routes->first()->officers->isNotEmpty())
                        @foreach($routes->first()->officers as $idx => $officer)
                        @php
                        $officerName = $officer->officer_name ?? '-';
                        $initials = strtoupper(substr($officerName, 0, 2));
                        @endphp
                        <div class="rt-officer-row">
                            <div class="rt-officer-av" style="background:#dbeafe;color:#1d4ed8;">{{ $initials }}</div>
                            <div class="flex-grow-1">
                                <div style="font-size:.84rem;font-weight:600;">{{ $officerName }}</div>
                                <div style="font-size:.72rem;color:#6b7280;">Officer</div>
                            </div>
                            <div class="d-flex align-items-center gap-2">
                                @if($idx === 0)
                                <span class="rt-primary-badge">Primary</span>
                                @endif
                                <button class="btn btn-link p-0 text-danger js-remove-route-officer-btn" 
                                    data-route-id="{{ $routes->first()->id }}" 
                                    data-officer-id="{{ $officer->officer_id ?? ($officer->id ?? '') }}" 
                                    data-officer-name="{{ $officerName }}"
                                    title="Remove Officer">
                                    <i class="bi bi-x-circle" style="font-size: 1rem;"></i>
                                </button>
                            </div>
                        </div>
                        @endforeach
                        @else
                        <div class=" small fst-italic py-2 text-center">No officers assigned</div>
                        @endif
                    </div>
                    <div class="text-center mt-3">
                        <a href="#" style="font-size:.8rem;color:#2563eb;font-weight:600;">Manage All Assignments</a>
                    </div>
                </div>
            </div>
            {{-- Right: {{ $routeLabel }} Table --}}
            <div class="col-lg-8">
                <div class="fo-section-card">
                    <div class="fo-section-header">
                        <div>
                            <h6 style="font-size:1.05rem;">{{ $routeLabel }} Management</h6>
                            <p>Configure and manage geographic collection routes.</p>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="fo-icon-btn px-3" style="width:auto;font-size:.8rem;gap:.4rem;"><i class="bi bi-funnel"></i> Filters</button>
                            <button class="fo-add-btn" id="add-route-btn-main"><i class="bi bi-plus me-1"></i>Add New {{ $routeLabel }}</button>
                        </div>
                    </div>
                    <div class="fo-search-bar">
                        <i class="bi bi-search" style="color:#9ca3af;"></i>
                        <input type="text" id="fo-search-routes" placeholder="Search routes by code, name, or day..." style="flex:1;">
                        <select class="mb-filter-select">
                            <option>View: All Types</option>
                            <option>Daily</option>
                            <option>Weekly</option>
                        </select>
                    </div>
                    <div class="table-responsive">
                        <table class="fo-table" id="routes-table" style="min-width: 800px; width: 100%;">
                            <thead>
                                <tr>
                                    <th>Code</th>
                                    <th>{{ $routeLabel }} Name</th>
                                    <th>Type</th>
                                    <th>Collection Day</th>
                                    <th>Members</th>
                                    <th>Status</th>
                                    <th style="text-align:right;">Actions</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>{{-- /tab-routes --}}

{{-- ===================== CENTERS TAB ===================== --}}
<div class="fo-tab-panel" id="tab-centers">
    <div class="container-fluid py-3 px-4">
        {{-- Top Stats Row --}}
        <!-- <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="ct-stat-card h-100">
                    <div class="lbl">Total Active Groups</div>
                    <div class="big-num" id="ct-stats-groups">0</div>
                    <div class="trend"><i class="bi bi-collection"></i> <span>Across centers</span></div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ct-stat-card h-100">
                    <div class="lbl">Total Active Members</div>
                    <div class="big-num" id="ct-stats-members">0</div>
                    <div style="font-size:.75rem;color:#6b7280;">In selected scope</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="ct-stat-card h-100">
                    <div class="lbl">Total Active Centers</div>
                    <div class="big-num" id="ct-stats-centers">0</div>
                    <div style="font-size:.75rem;color:#6b7280;">In selected {{$routeLabel}}</div>
                </div>
            </div>
        </div> -->
        <div class="row g-4">
            {{-- Left: Center Info (commented out) --}}
            <!-- <div class="col-lg-4">
                <div class="rt-info-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="fw-bold text-dark mb-0">Center Information</h6>
                    </div>
                    <div class="info-card-grid-custom">
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <div class="info-card h-100 mb-0">
                                    <div class="d-flex align-items-center">
                                        <div class="info-icon-box icon-box-green me-3"><i class="bi bi-building"></i></div>
                                        <div>
                                            <div class="info-label small">Center Name</div>
                                            <div class="info-value fw-bold kv-ci-name">-</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-card h-100 mb-0">
                                    <div class="d-flex align-items-center">
                                        <div class="info-icon-box me-3" style="background: #fff7ed; color: #f97316; width: 32px; height: 32px; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;"><i class="bi bi-person-badge"></i></div>
                                        <div>
                                            <div class="info-label small">Leader</div>
                                            <div class="info-value fw-bold kv-ci-leader">-</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <div class="info-card h-80">
                                    <div class="info-label small">Code</div>
                                    <div class="info-value fw-bold kv-ci-code">-</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-card h-80">
                                    <div class="info-label small">Contact</div>
                                    <div class="info-value fw-bold kv-ci-contact">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="info-card mb-4">
                            <div class="info-label small">Address</div>
                            <div class="info-value fw-bold kv-ci-address">-</div>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-top">
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <h6 class="fw-bold text-dark mb-0">Field Officer In-Charge</h6>
                            <button class="fo-add-btn js-assign-center-officer-btn" style="font-size:.75rem;padding:.3rem .7rem;"><i class="bi bi-person-plus me-1"></i>Assign</button>
                        </div>
                        <div class="bg-light p-3 rounded-4 d-flex align-items-center">
                            <div class="bg-white rounded-circle d-flex align-items-center justify-content-center text-success fw-bold shadow-sm me-3" style="width: 48px; height: 48px; font-size: 1.2rem;">
                                <span class="kv-ci-officer-initials">FO</span>
                            </div>
                            <div>
                                <div class="fw-bold text-dark kv-ci-officer-name">-</div>
                                <div class="small">Primary Field Officer</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> -->
            {{-- Centers Table (full width) --}}
            <div class="col-lg-12">
                <div class="fo-section-card">
                    <div class="fo-section-header">
                        <div>
                            <h6 style="font-size:1.05rem;">Centers(CSU) Management</h6>
                            <p>Manage centers(CSU) for the selected {{ $routeLabel }}</p>
                        </div>
                        <button class="fo-add-btn" id="add-center-btn"><i class="bi bi-plus me-1"></i>Add Center(CSU)</button>
                    </div>
                    <div class="fo-search-bar px-3 py-2 border-bottom">
                        <i class="bi bi-search" style="color:#9ca3af;"></i>
                        <input type="text" id="fo-search-centers" placeholder="Search centers by name or code..." style="flex:1;">
                    </div>
                    <div class="p-3 table-responsive">
                        <table class="table table-modern align-middle w-100 mb-0" id="centers-table" style="min-width: 600px;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th class="ps-3">Name</th>
                                    <th>Code</th>
                                    <th>Groups</th>
                                    <th>Members</th>
                                    <th>Field Officer</th>
                                    <th>Schedule</th>
                                    <th class="text-end pe-3">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="centers-table-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Master Schedule Section --}}
        <div class="row g-4 mt-2">
            <div class="col-xl-9 col-lg-8">
                <div class="fo-section-card shadow-sm border-0 rounded-4 overflow-hidden h-100">
                    <div class="fo-section-header bg-white p-4 border-bottom d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="fw-bold text-dark mb-1" style="font-size:1.1rem;">Master Operational Schedule</h6>
                            <p class="text-muted small mb-0">Upcoming center visits and assignments across all routes</p>
                        </div>
                        <div class="d-flex gap-2 align-items-center">
                            <div id="calendar-nav-toolbar" class="d-flex gap-2 align-items-center me-3" style="display: none !important;">
                                <div class="btn-group btn-group-sm">
                                    <button class="btn btn-white border px-2 cal-nav-btn" id="cal-prev"><i class="bi bi-chevron-left"></i></button>
                                    <button class="btn btn-white border px-3 cal-nav-btn fw-bold" id="cal-today" style="min-width: 60px;">Today</button>
                                    <button class="btn btn-white border px-2 cal-nav-btn" id="cal-next"><i class="bi bi-chevron-right"></i></button>
                                </div>
                                <div class="btn-group btn-group-sm ms-2">
                                    <button class="btn btn-white border px-3 cal-view-btn active" data-view="timeGridWeek">Week</button>
                                    <button class="btn btn-white border px-3 cal-view-btn" data-view="timeGridDay">Day</button>
                                </div>
                                <h6 class="mb-0 fw-bold text-dark ms-2" id="cal-title" style="font-size: 0.9rem; min-width: 150px;"></h6>
                            </div>
                            <div class="btn-group btn-group-sm p-1 bg-light rounded-pill" role="group">
                                <button type="button" class="btn btn-white rounded-pill px-3 active" id="view-table-btn"><i class="bi bi-table me-1"></i> Table</button>
                                <button type="button" class="btn btn-white rounded-pill px-3" id="view-calendar-btn"><i class="bi bi-calendar3 me-1"></i> Calendar</button>
                            </div>
                            <!-- <a href="#" class="text-primary fw-semibold text-decoration-none ms-2 d-flex align-items-center" style="font-size: 0.85rem;">Active Schedule <i class="bi bi-box-arrow-up-right ms-1"></i></a> -->
                        </div>
                    </div>
                    <div class="p-4" id="calendar-view-container" style="display: none;">
                        <div id="calendar"></div>
                    </div>
                    <div class="p-4 table-responsive" id="table-view-container">
                        <table class="table table-modern align-middle w-100 mb-0" id="schedules-table">
                            <thead>
                                <tr>
                                    <th style="width: 40px;">#</th>
                                    <th> {{ $routeLabel }}</th>
                                    <th>Center(CSU)</th>
                                    <th>Officer</th>
                                    <th>Start Time</th>
                                    <th>End Time</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Right Sidebar --}}
            <div class="col-xl-3 col-lg-4">
                {{-- Today's Insights --}}
                <div class="fo-section-card bg-white shadow-sm border-0 rounded-4 p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="d-flex align-items-center">
                            <i class="bi bi-info-circle text-primary me-2"></i>
                            <h6 class="fw-bold text-dark mb-0" style="font-size: 0.95rem;">Today's Insights</h6>
                        </div>
                        <span class="badge border text-dark bg-white rounded-pill px-2 py-1 kv-insight-date" style="font-size: 0.65rem;">MAR 11</span>
                    </div>

                    <div class="d-flex justify-content-between text-center mb-4 mt-2">
                        <div>
                            <h2 class="fw-bold text-dark mb-0 kv-insight-scheduled" style="font-size: 2rem;">08</h2>
                            <div class="text-muted fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">SCHEDULED</div>
                        </div>
                        <div>
                            <h2 class="fw-bold text-success mb-0 kv-insight-completed" style="font-size: 2rem;">05</h2>
                            <div class="text-muted fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">COMPLETED</div>
                        </div>
                        <div>
                            <h2 class="fw-bold text-danger mb-0 kv-insight-delayed" style="font-size: 2rem;">01</h2>
                            <div class="text-muted fw-bold" style="font-size: 0.65rem; letter-spacing: 0.5px;">DELAYED</div>
                        </div>
                    </div>

                    <!-- <p class="text-muted mb-0" style="font-size: 0.8rem;">
                        Route efficiency is up <span class="text-success fw-bold">12%</span> compared to last week.<br>
                        Focus on <a href="#" class="text-dark fw-bold text-decoration-underline">Garage B</a> maintenance windows.
                    </p> -->
                </div>

                {{-- Weekly Goal --}}
                <div class="fo-section-card bg-white shadow-sm border-0 rounded-4 p-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-dark mb-0" style="font-size: 0.95rem;">Weekly Goal</h6>
                        <span class="fw-bold text-dark kv-goal-percent" style="font-size: 0.9rem;">85%</span>
                    </div>
                    
                    <div class="progress mb-2 rounded-pill shadow-sm" style="height: 6px; background-color: #e5e7eb;">
                        <div class="progress-bar bg-primary rounded-pill kv-goal-bar" role="progressbar" style="width: 85%" aria-valuenow="85" aria-valuemin="0" aria-valuemax="100"></div>
                    </div>
                    
                    <div class="d-flex justify-content-between text-muted mb-4 pb-3 border-bottom" style="font-size: 0.75rem;">
                        <span class="fw-medium">Target: <span class="kv-goal-target">142</span> Visits</span>
                        <span class="fw-medium text-dark">Current: <span class="kv-goal-current">121</span></span>
                    </div>
                    
                    <!-- <button class="btn btn-white border border-2 w-100 fw-bold rounded-3 py-2 d-flex align-items-center justify-content-center" style="font-size: 0.85rem; color: #111827;">
                        <i class="bi bi-sliders me-2"></i> Adjust Capacity
                    </button> -->
                </div>
            </div>
        </div>
    </div>
</div>{{-- /tab-centers --}}

{{-- ===================== GROUPS TAB ===================== --}}
<div class="fo-tab-panel" id="tab-groups">
    <div class="container-fluid py-3 px-4">
        <div class="row g-4">
            {{-- Left: Group Info --}}
            <div class="col-lg-4">
                <div class="rt-info-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h6 class="fw-bold text-dark mb-0">Group Information</h6>
                        <!-- <button class="btn btn-sm btn-edit-success" id="edit-group-details-btn-main" data-bs-toggle="modal" data-bs-target="#addGroupModal"><i class="bi bi-pencil me-1"></i> Edit</button> -->
                    </div>
                    <div class="info-card-grid-custom">
                        <div class="info-card mb-3">
                            <div class="d-flex align-items-center">
                                <div class="info-icon-box icon-box-blue me-3"><i class="bi bi-people-fill"></i></div>
                                <div>
                                    <div class="info-label small ">Group Code</div>
                                    <div class="info-value fw-bold kv-gi-code">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <div class="info-card h-80">
                                    <div class="info-label small ">Leader</div>
                                    <div class="info-value fw-bold kv-gi-leader">-</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-card h-80">
                                    <div class="info-label small ">Contact</div>
                                    <div class="info-value fw-bold kv-gi-contact">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <div class="info-card h-80">
                                    <div class="info-label small ">Members</div>
                                    <div class="info-value fw-bold kv-gi-members">-</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-card h-80">
                                    <div class="info-label small ">Status</div>
                                    <div class="info-value fw-bold text-success kv-gi-status">Active</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Right: Groups Table --}}
            <div class="col-lg-8">
                <div class="fo-section-card">
                    <div class="fo-section-header">
                        <div>
                            <h6 style="font-size:1.05rem;">Groups Management</h6>
                            <p>Manage groups for the selected center</p>
                        </div>
                        <button class="fo-add-btn" id="add-group-btn-main" data-bs-toggle="modal" data-bs-target="#addGroupModal"><i class="bi bi-plus me-1"></i>Add Group</button>
                    </div>
                    <div class="fo-search-bar px-3 py-2 border-bottom">
                        <i class="bi bi-search" style="color:#9ca3af;"></i>
                        <input type="text" id="fo-search-groups" placeholder="Search groups by code or leader..." style="flex:1;">
                    </div>
                    <div class="p-3 table-responsive">
                        <table class="table table-modern align-middle w-100 mb-0" id="groups-table" style="min-width: 600px;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Group Code</th>
                                    <th>Leader</th>
                                    <th>Members</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="groups-table-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>{{-- /tab-groups --}}

{{-- ===================== MEMBERS TAB ===================== --}}
<div class="fo-tab-panel" id="tab-members">
    <div class="container-fluid py-3 px-4">
        <div class="row g-4">
            {{-- Left: Member Profile --}}
            <div class="col-lg-4">
                <div class="rt-info-card">
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <h4 class="fw-bold text-dark mb-0">Member Information</h4>
                        <span class="badge bg-primary-subtle text-primary px-3 py-1 rounded-pill small fw-bold kv-mi-status">Active</span>
                    </div>
                    <div class="info-card-grid-custom">
                        <div class="info-card mb-3">
                            <div class="d-flex align-items-center">
                                <div class="info-icon-box icon-box-blue me-3"><i class="bi bi-person"></i></div>
                                <div>
                                    <div class="info-label small ">Full Name</div>
                                    <div class="info-value fw-bold kv-mi-name">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="row g-3 mb-3">
                            <div class="col-6">
                                <div class="info-card h-80">
                                    <div class="info-label small ">Member Code</div>
                                    <div class="info-value fw-bold kv-mi-id">-</div>
                                </div>
                            </div>
                            <div class="col-6">
                                <div class="info-card h-80">
                                    <div class="info-label small ">NIC</div>
                                    <div class="info-value fw-bold kv-mi-nic">-</div>
                                </div>
                            </div>
                        </div>
                        <div class="info-card mb-3">
                            <div class="info-label small ">Contact</div>
                            <div class="info-value fw-bold kv-mi-contact">-</div>
                        </div>
                        <div class="info-card mb-4">
                            <div class="info-label small ">Address</div>
                            <div class="info-value text-wrap small kv-mi-address">-</div>
                        </div>
                    </div>
                    <div class="mt-4 pt-4 border-top">
                        <h6 class="fw-bold text-dark mb-3">Quick Actions</h6>
                        <div class="row g-2">
                            <div class="col-6"><a href="#" id="mi-edit-btn" class="btn btn-outline-primary w-100 py-2 rounded-3 small d-flex align-items-center justify-content-center"><i class="bi bi-pencil me-2"></i> Edit</a></div>
                            <div class="col-6"><a href="javascript:void(0)" id="mi-kyc-btn" class="btn btn-outline-info w-100 py-2 rounded-3 small d-flex align-items-center justify-content-center"><i class="bi bi-person-badge me-2"></i> KYC</a></div>
                        </div>
                    </div>
                </div>
            </div>
            {{-- Right: Members Table --}}
            <div class="col-lg-8">
                <div class="fo-section-card">
                    <div class="fo-section-header">
                        <div>
                            <h6 style="font-size:1.05rem;">Members Management</h6>
                            <p>Manage members for the selected group</p>
                        </div>
                        <button class="fo-add-btn" id="add-member-btn"><i class="bi bi-plus-lg me-1"></i> Add Member</button>
                    </div>
                    <div class="fo-search-bar px-3 py-2 border-bottom">
                        <i class="bi bi-search" style="color:#9ca3af;"></i>
                        <input type="text" id="fo-search-members" placeholder="Search members by name or NIC..." style="flex:1;">
                    </div>
                    <div class="p-3 table-responsive">
                        <table class="table table-modern align-middle w-100 mb-0" id="members-table" style="min-width: 600px;">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>NIC</th>
                                    <th>Loan</th>
                                    <th>Outstanding</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody id="members-table-body"></tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>{{-- /tab-members --}}

</div>

{{-- Ported Modals from FieldStructure --}}
@include('pages.FieldStructure.modals.add_member_modal')

{{-- Map Modal --}}
<div class="modal fade" id="mapModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 bg-white pb-3 pt-4 px-4">
                <h4 class="modal-title fw-bold text-dark mb-1">Select Center(CSU) Location</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0">
                <div id="map-container" style="height: 600px; width: 100%;"></div>
            </div>
            <div class="modal-footer border-top-0 bg-white p-4">
                <div class="row w-100 g-2 mb-2">
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Latitude</label>
                        <input type="text" id="modal-lat-input" class="form-control form-control-sm rounded-3" placeholder="Latitude">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-bold">Longitude</label>
                        <input type="text" id="modal-lng-input" class="form-control form-control-sm rounded-3" placeholder="Longitude">
                    </div>
                </div>
                <div class="d-flex justify-content-end w-100 gap-2">
                    <button type="button" class="btn btn-light rounded-pill px-4 border" data-bs-dismiss="modal">Cancel</button>
                    <button type="button" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm" id="btn-confirm-location">Confirm Location</button>
                </div>
            </div>
        </div>
    </div>
</div>



{{-- Add/Edit Center Modal --}}
<div class="modal fade" id="addCenterModal" tabindex="-1" aria-labelledby="addCenterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 bg-white pb-3 pt-4 px-4">
                <h4 class="modal-title fw-bold text-dark mb-1" id="addCenterModalLabel">Add New Center(CSU)</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('center.store') }}" method="POST" id="addCenterForm" novalidate data-confirm-title="Save Center(CSU)?" data-confirm-text="Are you sure you want to save this center(CSU)?" data-confirm-icon="question" class="js-confirm-submit">
                    @csrf
                    <div class="row g-3">
                        <input type="hidden" name="center_id" id="modal-center-id">
                        <input type="hidden" name="route_id" id="modal-center-route-id">
                        <input type="hidden" name="_method" id="modal-center-method" value="POST">
                        <div class="col-md-6"><label class="form-label fw-bold small ">Center(CSU) Name <span class="text-danger">*</span></label><input type="text" name="center_name" id="modal-center-name" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label fw-bold small ">Center(CSU) Code <span class="text-danger">*</span></label><input type="text" name="center_code" id="modal-center-code" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label fw-bold small ">Contact No <span class="text-danger">*</span></label><input type="text" name="contact_no" id="modal-center-contact-no" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label fw-bold small ">Address</label><input type="text" name="address" id="modal-center-address" class="form-control"></div>
                        <div class="col-md-6"><label class="form-label fw-bold small ">Center(CSU) In-Charge (Customer)</label>
                            <select name="center_in_charge_customer_id" id="modal-center-incharge" class="form-select select2 shadow-sm" data-ajax-url="{{ route('customers.search') }}" data-route-id-selector="#fo-select-route" data-placeholder="Search by Name, NIC, or Code">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="col-md-6"><label class="form-label fw-bold small ">Field Officer</label>
                            <select name="officer_id" id="modal-center-officer" class="form-select select2 shadow-sm" data-ajax-url="{{ route('field-structure.get-officers', session('branch_id')) }}" data-placeholder="Select Field Officer">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold small">Schedule Visit</label>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="form-label small text-muted mb-1">Date</label>
                                    <select class="form-select select2 js-dropdown-date" data-placeholder="Select Date">
                                        <option value=""></option>
                                        @foreach($allowedDays as $day)
                                            <option value="{{ ucfirst($day) }}">{{ ucfirst($day) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-muted mb-1">Start Time</label>
                                    <select class="form-select select2 js-dropdown-start-time" data-placeholder="Start">
                                        <option value=""></option>
                                        {{-- Populated via JS --}}
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-muted mb-1">End Time</label>
                                    <select class="form-select select2 js-dropdown-end-time" data-placeholder="End">
                                        <option value=""></option>
                                        {{-- Populated via JS --}}
                                    </select>
                                </div>
                            </div>
                            <input type="hidden" name="scheduled_date_time" id="modal-center-scheduled-date-time">
                            <input type="hidden" name="scheduled_end_time" id="modal-center-scheduled-end-time">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 border me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success rounded-pill px-5 fw-bold shadow-sm">Save Center(CSU)</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Schedule Center Modal --}}
<div class="modal fade" id="scheduleCenterModal" tabindex="-1" aria-labelledby="scheduleCenterModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 bg-white pb-3 pt-4 px-4">
                <h4 class="modal-title fw-bold text-dark mb-1" id="scheduleCenterModalLabel">Schedule Center(CSU) Visit</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('field-ops-admin.update-schedule') }}" method="POST" id="scheduleCenterForm" novalidate data-confirm-title="Update Schedule?" data-confirm-text="Save this new schedule for the center?" data-confirm-icon="question" class="js-confirm-submit">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-12" id="modal-schedule-center-select-container">
                            <label class="form-label fw-bold small ">Select Center(CSU)</label>
                            <select name="center_id" id="modal-schedule-center-select" class="form-select select2" data-placeholder="Select Center(CSU)">
                                <option value=""></option>
                                {{-- Populated via JS --}}
                            </select>
                        </div>
                        <div class="col-md-12 d-none" id="modal-schedule-center-static-container">
                            <label class="form-label fw-bold small ">Selected Center(CSU)</label>
                            <div id="modal-schedule-center-display-name" class="form-control form-control-lg bg-light shadow-sm fw-bold"></div>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-bold small">Pick Collection Date & Time</label>
                            <div class="row g-2">
                                <div class="col-md-4">
                                    <label class="form-label small text-muted mb-1">Date</label>
                                    <select class="form-select select2 js-dropdown-date" data-placeholder="Select Date">
                                        <option value=""></option>
                                        @foreach($allowedDays as $day)
                                            <option value="{{ ucfirst($day) }}">{{ ucfirst($day) }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-muted mb-1">Start Time</label>
                                    <select class="form-select select2 js-dropdown-start-time" data-placeholder="Start">
                                        <option value=""></option>
                                        {{-- Populated via JS --}}
                                    </select>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label small text-muted mb-1">End Time</label>
                                    <select class="form-select select2 js-dropdown-end-time" data-placeholder="End">
                                        <option value=""></option>
                                        {{-- Populated via JS --}}
                                    </select>
                                </div>
                            </div>
                            <input type="hidden" name="scheduled_date_time" id="modal-schedule-date-time">
                            <input type="hidden" name="scheduled_end_time" id="modal-schedule-end-time">
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-warning rounded-pill px-5 fw-bold shadow-sm ms-2" style="color:#000;">Update Schedule</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Add/Edit Group Modal --}}
<div class="modal fade" id="addGroupModal" tabindex="-1" aria-labelledby="addGroupModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4">
            <div class="modal-header border-bottom-0 bg-white pb-3 pt-4 px-4">
                <h4 class="modal-title fw-bold text-dark mb-1" id="addGroupModalLabel">Add New Group</h4>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <form action="{{ route('customergroup.store') }}" method="POST" id="addGroupForm" novalidate data-confirm-title="Save Group?" data-confirm-text="Are you sure you want to save this group?" data-confirm-icon="question" class="js-confirm-submit">
                    @csrf
                    <input type="hidden" name="group_id" id="modal-group-id">
                    <input type="hidden" name="center_id" id="modal-group-center-id">
                    <input type="hidden" name="_method" id="modal-group-method" value="POST">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label fw-bold small ">Group Code <span class="text-danger">*</span></label><input type="text" class="form-control" id="modal-group-number" name="group_code" required></div>
                        <div class="col-md-6"><label class="form-label fw-bold small ">Contact No <span class="text-danger">*</span></label><input type="text" class="form-control" id="modal-group-contact" name="contact_no" required></div>
                        <div class="col-md-12"><label class="form-label fw-bold small ">Group Leader (Customer) <span class="text-danger">*</span></label>
                            <select class="form-select select2 shadow-sm" id="modal-group-leader" name="leader_id" required data-ajax-url="{{ route('customers.search') }}" data-route-id-selector="#fo-select-route" data-placeholder="Search by Name, NIC, or Code">
                                <option value=""></option>
                            </select>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary rounded-pill px-5 fw-bold shadow-sm ms-2">Save Group</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Add/Edit {{ $routeLabel }} Modal --}}
<div class="modal fade" id="addRouteModal" tabindex="-1" aria-labelledby="addRouteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-white">
                <div>
                    <h4 class="modal-title fw-bold text-dark mb-1" id="addRouteModalLabel">Add New {{ $routeLabel }}</h4>
                    <p class=" small mb-0">Create a new {{ $routeLabel }} for field operations</p>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form action="{{ route('route.store') }}" method="POST" id="addRouteForm" class="js-confirm-submit" data-confirm-title="Save {{ $routeLabel }}?" data-confirm-text="Are you sure you want to save this {{ $routeLabel }}?" data-confirm-icon="question" novalidate>
                    @csrf
                    <div class="card border border-0 bg-white p-4">
                        <h6 class="text-uppercase  fw-bold mb-4 small border-bottom pb-2">{{ $routeLabel }} Information</h6>
                        <div class="row g-3">
                            <input type="hidden" name="id" id="modal-route-id">
                            <input type="hidden" name="_method" id="modal-route-method" value="POST">
                            <div class="col-md-6"><label class="form-label fw-bold small ">{{ $routeLabel }} Name <span class="text-danger">*</span></label><input type="text" name="route_name" id="modal-route-name" class="form-control form-control-lg bg-white shadow-sm" placeholder="e.g. Colombo Central" required></div>
                            <div class="col-md-6"><label class="form-label fw-bold small ">{{ $routeLabel }} Code <span class="text-danger">*</span></label><input type="text" name="root_code" id="modal-route-code" class="form-control form-control-lg bg-white shadow-sm" placeholder="e.g. RT-001" required></div>
                            <div class="col-md-6 "><label class="form-label fw-bold small ">Collection Type <span class="text-danger">*</span></label>
                                <select name="collection_type" id="modal-route-type" class="form-select form-select-lg bg-white shadow-sm select2 " data-placeholder="Select Collection Type">
                                    <option value="">Select Collection Type</option>
                                    @if($collectionType == 'fixed')
                                    <option value="fixed" selected>Fixed</option>
                                    @endif
                                    @if($collectionType == 'customizable')
                                    <option value="customizable" selected>Customizable</option>
                                    @endif
                                </select>
                            </div>
                            <div class="col-md-6" id="modal-collection-date-container"><label class="form-label fw-bold small ">Collection Day <span class="text-danger">*</span></label>
                                <select name="collection_date" id="modal-route-date" class="form-select form-select-lg bg-white shadow-sm select2" data-placeholder="Select Collection Day">
                                    <option value=""></option>
                                    @foreach($allowedDays as $day)
                                    <option value="{{ $day }}">{{ ucfirst($day) }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                    <div class="d-flex justify-content-end mt-4">
                        <button type="button" class="btn btn-light rounded-pill px-4 border me-2" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary-common rounded-pill px-5 fw-bold shadow-sm" id="modal-submit-btn"><i class="bi bi-check-lg me-2"></i>Save {{ $routeLabel }}</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

{{-- Assign Officer Modal --}}
<div class="modal fade" id="assignOfficerModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 bg-white">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Assign New Officer</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignOfficerForm" method="POST" action="{{ route('field-structure.update-officer') }}" novalidate data-confirm-title="Assign Officer?" data-confirm-text="Are you sure you want to assign this officer to the route?" data-confirm-icon="question" class="js-confirm-submit">
                @csrf
                <div class="modal-body p-4">
                    <input type="hidden" id="assign-route-id" name="route_id">
                    <input type="hidden" id="assign-center-id" name="center_id">
                    <div class="mb-3">
                        <label class="form-label fw-bold ">Select Officer</label>
                        <select name="officer_id" id="route-officer-dropdown" class="form-select select2" required data-placeholder="Select New Officer">
                            <option value=""></option>
                        </select>
                        <div class="form-text mt-2 ">Select the officer you want to assign to this {{ $routeLabel }}.</div>
                    </div>
                </div>
                <div class="modal-footer bg-white border-top rounded-bottom-4">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4" id="save-route-officer-btn"><i class="bi bi-person-check me-2"></i> Assign Officer</button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.2/main.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://maps.googleapis.com/maps/api/js?key={{ env('GOOGLE_MAPS_API_KEY') }}&callback=initMap&v=weekly&loading=async" async defer></script>
<script>
    const allowedFixedDays = @json($allowedDays ?? []);
    const allowedCycleDays = @json($allowedCycleDays ?? []);
    const fixedCollectionDates = @json($fixedCollectionDates ?? []);
    const customCollectionDates = @json($customCollectionDates ?? []);
    const allRoutesData = @json($routes ?? []);
    
    /* ── Tab switching ─────────────────────────────────────────── */
    function switchTab(tabId, btn) {
        document.querySelectorAll('.fo-tab-panel').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.fo-tab-btn').forEach(b => b.classList.remove('active'));
        document.getElementById('tab-' + tabId).classList.add('active');
        btn.classList.add('active');
        
        if (tabId === 'routes' && typeof initRoutesTable === 'function') initRoutesTable();
        if (tabId === 'centers' && typeof initCentersTable === 'function') {
            initCentersTable();
            if (typeof initSchedulesTable === 'function') initSchedulesTable();
            if (window.calendar) setTimeout(() => window.calendar.render(), 100);
        }
        if (tabId === 'groups' && typeof initGroupsTable === 'function') initGroupsTable();
        if (tabId === 'members' && typeof initMembersTable === 'function') initMembersTable();
    }

    /* ── Cascade URLs ──────────────────────────────────────────── */
    const cascadeUrl = "{{ route('field-ops-admin.cascade') }}";
    const cardDataUrl = "{{ route('field-ops-admin.card-data') }}";
    const routesTableUrl = "{{ route('field-ops-admin.routes-table') }}";
    const centersTableUrl = "{{ route('field-ops-admin.centers-table') }}";
    const groupsTableUrl = "{{ route('field-ops-admin.groups-table') }}";
    const membersTableUrl = "{{ route('field-ops-admin.members-table') }}";
    const schedulesTableUrl = "{{ route('field-ops-admin.schedules-table') }}";

    /* Global storage for lookup and DataTables */
    let currentRoutes = [];
    let currentCenters = [];
    let currentGroups = [];
    let routesTable, centersTable, groupsTable, membersTable, schedulesTable;

    /* Helper: populate a select with {id, name} items */
    function fillSelect(sel, items, enableAfter) {
        sel.empty().append('<option value=""></option>');
        items.forEach(i => sel.append(new Option(i.name, i.id)));
        sel.prop('disabled', items.length === 0).trigger('change.select2');
        if (enableAfter) enableAfter.prop('disabled', true).empty().append('<option value=""></option>').trigger('change.select2');
    }

    /* DataTables Initialization */
    function initRoutesTable() {
        if ($.fn.DataTable.isDataTable('#routes-table')) return;
        routesTable = $('#routes-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: routesTableUrl,
                dataSrc: function(json) {
                    currentRoutes = json.data;
                    return json.data;
                }
            },
            columns: [
                { data: 'root_code', name: 'root_code' },
                { data: 'route_name', name: 'route_name' },
                { data: 'collection_type', name: 'collection_type' },
                { data: 'collection_day', name: 'collection_day' },
                { data: 'members', name: 'members_count', searchable: false },
                { data: 'status', name: 'status', orderable: false, searchable: false },
                { data: 'actions', name: 'actions', orderable: false, searchable: false, className: 'text-end' }
            ],
            pageLength: 10,
            lengthChange: false,
            searching: true,
            dom: 'rtip',
            autoWidth: false,
            responsive: true,
            language: {
                search: "",
                searchPlaceholder: "Search routes..."
            }
        });
    }

    function initCentersTable() {
        if ($.fn.DataTable.isDataTable('#centers-table')) return;
        centersTable = $('#centers-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: centersTableUrl,
                data: function(d) {
                    d.route_id = $('#fo-select-route').val();
                },
                dataSrc: function(json) {
                    currentCenters = json.data;
                    return json.data;
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'center_name'
                },
                {
                    data: 'code',
                    name: 'center_code'
                },
                {
                    data: 'groups',
                    name: 'groups_count',
                    searchable: false
                },
                {
                    data: 'members',
                    name: 'members_count',
                    searchable: false
                },
                {
                    data: 'officer_display',
                    name: 'id_officer',
                    searchable: false
                },
                {
                    data: 'schedule',
                    name: 'scheduled_date_time',
                    searchable: false
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false,
                    className: 'text-end'
                }
            ],
            pageLength: 10,
            lengthChange: false,
            searching: true,
            dom: 'rtip',
            autoWidth: false,
            responsive: true,
            language: {
                search: "",
                searchPlaceholder: "Search centers..."
            }
        });
    }

    function initGroupsTable() {
        if ($.fn.DataTable.isDataTable('#groups-table')) return;
        groupsTable = $('#groups-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: groupsTableUrl,
                data: function(d) {
                    d.route_id = $('#fo-select-route').val();
                    d.center_id = $('#fo-select-center').val();
                },
                dataSrc: function(json) {
                    currentGroups = json.data;
                    return json.data;
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'code',
                    name: 'group_code'
                },
                {
                    data: 'leader',
                    name: 'leader.first_name'
                },
                {
                    data: 'members',
                    name: 'members_count',
                    searchable: false
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false,
                    className: 'text-end'
                }
            ],
            pageLength: 10,
            lengthChange: false,
            searching: true,
            dom: 'rtip',
            autoWidth: false,
            responsive: true,
            language: {
                search: "",
                searchPlaceholder: "Search groups..."
            }
        });
    }

    function initMembersTable() {
        if ($.fn.DataTable.isDataTable('#members-table')) return;
        membersTable = $('#members-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: membersTableUrl,
                data: function(d) {
                    d.route_id = $('#fo-select-route').val();
                    d.center_id = $('#fo-select-center').val();
                    d.group_id = $('#fo-select-group').val();
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'name',
                    name: 'customer.first_name'
                },
                {
                    data: 'nic',
                    name: 'customer.nic'
                },
                {
                    data: 'loan',
                    name: 'loan',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'outstanding',
                    name: 'outstanding',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'actions',
                    name: 'actions',
                    orderable: false,
                    searchable: false,
                    className: 'text-end'
                }
            ],
            pageLength: 10,
            lengthChange: false,
            searching: true,
            dom: 'rtip',
            autoWidth: false,
            responsive: true,
            language: {
                search: "",
                searchPlaceholder: "Search members..."
            }
        });
    }

    function initSchedulesTable() {
        if ($.fn.DataTable.isDataTable('#schedules-table')) return;
        schedulesTable = $('#schedules-table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: schedulesTableUrl,
                data: function(d) {
                    d.route_id = $('#fo-select-route').val();
                    d.center_id = $('#fo-select-center').val();
                }
            },
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false
                },
                {
                    data: 'route_name',
                    name: 'route.route_name'
                },
                {
                    data: 'center_name',
                    name: 'center_name'
                },
                {
                    data: 'officer',
                    name: 'id_officer'
                },
                {
                    data: 'scheduled_at',
                    name: 'scheduled_date_time'
                },
                {
                    data: 'scheduled_end_at',
                    name: 'scheduled_end_time'
                },
                {
                    data: 'status',
                    name: 'status',
                    orderable: false,
                    searchable: false
                }
            ],
            pageLength: 5,
            lengthChange: false,
            searching: true,
            dom: 'rtip',
            autoWidth: false,
            responsive: true,
            language: {
                search: "",
                searchPlaceholder: "Search schedules..."
            }
        });
    }

    /* Refresh info cards via AJAX */
    let refreshTimeout;
    let currentRouteCollectionDay = '';

    function restrictDayDropdown($modal, preferredDay = null) {
        const $dateSelect = $modal.find('.js-dropdown-date');
        if (!$dateSelect.length) return;

        if (currentRouteCollectionDay) {
            const normalizedTarget = currentRouteCollectionDay.toLowerCase();
            let matchedValue = null;

            $dateSelect.find('option').each(function() {
                const val = $(this).val();
                if (val) {
                    if (val.toLowerCase() === normalizedTarget) {
                        $(this).prop('disabled', false);
                        matchedValue = val;
                    } else {
                        $(this).prop('disabled', true);
                    }
                }
            });

            if (matchedValue) {
                $dateSelect.val(matchedValue).trigger('change.select2').trigger('change');
            }
        } else {
            $dateSelect.find('option').prop('disabled', false);
            if (preferredDay) {
                $dateSelect.val(preferredDay).trigger('change.select2').trigger('change');
            }
        }
    }

    function refreshCards(params) {
        clearTimeout(refreshTimeout);
        refreshTimeout = setTimeout(() => {
            $.get(cardDataUrl, params, function(data) {
                // {{ $routeLabel }} (Collection Day) card
                if (data.routeCard) {
                    const rc = data.routeCard;
                    currentRouteCollectionDay = rc.collection_day_name || '';
                    $('.kv-cd-name').text(rc.name || '-');
                    $('.kv-cd-code').text(rc.code || '-');
                    $('.kv-cd-freq').text(rc.collection_type || '-');
                    $('.kv-cd-day').text(rc.collection_day_name || '-');
                    $('.kv-cd-created').text(rc.created_at || '-');
                    
                    $('.js-assign-officer-btn').data('route-id', rc.id || $('#fo-select-route').val());
                    let assignedOfficerIds = [];
                    let primaryOfficerName = '';
                    if (rc.officers && rc.officers.length > 0) {
                        assignedOfficerIds = rc.officers.map(o => o.id);
                        primaryOfficerName = rc.officers[0].name;
                    }
                    $('.js-assign-officer-btn').data('assigned-officers', assignedOfficerIds.join(','));
                    $('.js-assign-officer-btn').data('old-officer-name', primaryOfficerName);

                    let officersHtml = '';
                    if (rc.officers && rc.officers.length > 0) {
                        rc.officers.forEach(o => {
                            officersHtml += `
                                <div class="bg-light p-2 rounded-3 d-flex align-items-center" style="border: 1px solid #e5e7eb; min-width: 140px;">
                                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center text-primary fw-bold shadow-sm me-2" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                        ${o.initials}
                                    </div>
                                    <div class="fw-bold text-dark" style="font-size: 0.8rem;">${o.name}</div>
                                </div>
                            `;
                        });
                    } else {
                        officersHtml = '<div class=" small fst-italic">No officers assigned</div>';
                    }
                    $('.kv-cd-officers-list').html(officersHtml);
                    
                    $('.kv-ri-name').text(rc.name || '-');
                    $('.kv-ri-code').text(rc.code || '-');
                    $('.kv-ri-type').text(rc.collection_type || '-');
                    $('.kv-ri-day').text(rc.collection_day_name || '-');
                    $('.kv-ri-created').text(rc.created_at || '-');
                    $('#rt-officers-count').text(`Total ${rc.officers ? rc.officers.length : 0} officers assigned to this operational route.`);

                    $('#ct-stats-groups').text(rc.active_groups_count || '0');
                    $('#ct-stats-members').text(rc.active_members_count || '0');
                    $('#ct-stats-centers').text(rc.active_centers_count || '0');
                    
                    let rtOfficersHtml = '';
                    if (rc.officers && rc.officers.length > 0) {
                        rc.officers.forEach((o, idx) => {
                            rtOfficersHtml += `
                                <div class="rt-officer-row">
                                    <div class="rt-officer-av" style="background:#dbeafe;color:#1d4ed8;">${o.initials}</div>
                                    <div class="flex-grow-1">
                                        <div style="font-size:.84rem;font-weight:600;">${o.name}</div>
                                        <div style="font-size:.72rem;color:#6b7280;">Officer</div>
                                    </div>
                                    <div class="d-flex align-items-center gap-2">
                                        ${idx === 0 ? '<span class="rt-primary-badge">Primary</span>' : ''}
                                        <button class="btn btn-link p-0 text-danger js-remove-route-officer-btn" 
                                            data-route-id="${rc.id}" 
                                            data-officer-id="${o.officer_id || o.id}" 
                                            data-officer-name="${o.name}"
                                            title="Remove Officer">
                                            <i class="bi bi-x-circle" style="font-size: 1rem;"></i>
                                        </button>
                                    </div>
                                </div>
                            `;
                        });
                    } else {
                        rtOfficersHtml = '<div class=" small fst-italic py-2 text-center">No officers assigned</div>';
                    }
                    $('.kv-ri-officers').html(rtOfficersHtml);
                }
                // Center card
                if (data.centerCard) {
                    const cc = data.centerCard;
                    $('.kv-ci-name').text(cc.name || '-');
                    $('.kv-ci-leader').text(cc.in_charge || '-');
                    $('.kv-ci-code').text(cc.code || '-');
                    $('.kv-ci-contact').text(cc.contact || '-');
                    $('.kv-ci-address').text(cc.address || '-');
                    $('.kv-ci-officer-name').text(cc.officer_name || '-');
                    $('.kv-ci-officer-initials').text(cc.officer_initials || 'FO');

                    $('#ct-stats-groups').text(cc.active_groups_count || '0');
                    $('#ct-stats-members').text(cc.active_members_count || '0');

                    $('.js-assign-center-officer-btn').data('center-id', cc.id);
                    $('.js-assign-center-officer-btn').data('assigned-officers', cc.officer_id || '');
                    $('.js-assign-center-officer-btn').data('old-officer-name', cc.officer_name || '');
                }
                // Dashboard Insights
                if (data.dashboardInsights) {
                    const di = data.dashboardInsights;
                    $('.kv-insight-scheduled').text(String(di.scheduled).padStart(2, '0'));
                    $('.kv-insight-completed').text(String(di.completed).padStart(2, '0'));
                    $('.kv-insight-delayed').text(String(di.delayed).padStart(2, '0'));
                    $('.kv-insight-date').text((di.date_str || 'MAR 11').toUpperCase());
                    
                    $('.kv-goal-percent').text(di.goal_progress + '%');
                    $('.kv-goal-bar').css('width', di.goal_progress + '%').attr('aria-valuenow', di.goal_progress);
                    $('.kv-goal-target').text(di.target_visits);
                    $('.kv-goal-current').text(di.current_visits);
                }
                // Group card
                if (data.groupCard) {
                    const gc = data.groupCard;
                    $('.kv-gi-code').text(gc.code || '-');
                    $('.kv-gi-leader').text(gc.leader || '-');
                    $('.kv-gi-contact').text(gc.contact || '-');
                    $('.kv-gi-members').text(gc.members || '0');
                    $('.kv-gi-status').text(gc.status || '-');
                }
                // Member card
                if (data.memberCard) {
                    const mc = data.memberCard;
                    $('.kv-mi-name').text(mc.name || '-');
                    $('.kv-mi-nic').text(mc.nic || '-');
                    $('.kv-mi-id').text(mc.member_id || '-');
                    $('.kv-mi-status').text(mc.status || '-');
                    $('.kv-mi-account').text(mc.account_no || '-');
                    $('.kv-mi-gender').text(mc.gender || '-');
                    $('.kv-mi-contact').text(mc.contact || '-');
                    $('.kv-mi-created').text(mc.created_at || '-');
                    $('.kv-mi-address').text(mc.address || '-');
 
                    if (mc.id) {
                        $('#mi-edit-btn').attr('href', `{{ url('/customers') }}/${mc.id}/edit`).attr('target', '_blank');
                    }
                    if (mc.acc_cus_id) {
                        $('#mi-kyc-btn').unbind('click').click(function() {
                            window.openKycPage(mc.acc_cus_id);
                        });
                    }
                }

                // Reload Tables selectively
                if (routesTable) routesTable.ajax.reload(null, false);
                if (centersTable) centersTable.ajax.reload(null, false);
                if (groupsTable) groupsTable.ajax.reload(null, false);
                if (membersTable) membersTable.ajax.reload(null, false);
                if (schedulesTable) schedulesTable.ajax.reload(null, false);
                
                if (window.calendar) {
                    window.calendar.refetchEvents();
                }
            });
        }, 300); // Debounce by 300ms
    }

    /* ── Init Select2 on filter dropdowns ─────────────────────── */
    $(function() {
        const initS2 = (id, placeholder) => {
            $(id).select2({
                placeholder,
                allowClear: true,
                width: '100%'
            });
        };
        initS2('#fo-select-route', 'Select {{ $routeLabel }}');
        initS2('#fo-select-center', 'Select Center(CSU)');
        initS2('#fo-select-group', 'Select Group');
        initS2('#fo-select-member', 'Select Member');

        /* Custom Search Bindings */
        $('#fo-search-routes').on('keyup', function() {
            if (routesTable) routesTable.search(this.value).draw();
        });
        $('#fo-search-centers').on('keyup', function() {
            if (centersTable) centersTable.search(this.value).draw();
        });
        $('#fo-search-groups').on('keyup', function() {
            if (groupsTable) groupsTable.search(this.value).draw();
        });
        $('#fo-search-schedules').on('keyup', function() {
            if (schedulesTable) schedulesTable.search(this.value).draw();
        });
        
        // Restore initial selection from session
        setTimeout(() => {
            const lastRoute = sessionStorage.getItem('fo_last_route');
            if (lastRoute && $('#fo-select-route option[value="' + lastRoute + '"]').length) {
                $('#fo-select-route').val(lastRoute).trigger('change');
            } else {
                $('#fo-select-route').val(null);
            }
        }, 100);

        /* Init Member Search Select2 in Modal */
        const memberSearch = $('#modal-member-search');
        if (memberSearch.length) {
            memberSearch.select2({
                dropdownParent: $('#addMemberModal'),
                placeholder: memberSearch.data('placeholder'),
                allowClear: true,
                width: '100%',
                ajax: {
                    url: memberSearch.data('ajax-url'),
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term,
                            route_id: $('#fo-select-route').val(),
                            isAddingGroupMember: 1
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: data.items.map(i => ({
                                id: i.id,
                                text: i.name + (i.nic ? ' - ' + i.nic : '') + (i.code ? ' (' + i.code + ')' : '')
                            }))
                        };
                    }
                }
            });
        }

        /* Generic AJAX Select2 (For Center In-Charge & Group Leader) */
        $('.select2[data-ajax-url]').each(function() {
            var $el = $(this);
            var ajaxUrl = $el.data('ajax-url');
            var routeIdSelector = $el.data('route-id-selector');

            $el.select2({
                dropdownParent: $el.closest('.modal'),
                allowClear: true,
                placeholder: $el.data('placeholder'),
                ajax: {
                    url: ajaxUrl,
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        var query = {
                            search: params.term,
                            page: params.page || 1
                        };
                        if (routeIdSelector) {
                            query.route_id = $(routeIdSelector).val();
                        }
                        return query;
                    },
                    processResults: function(data, params) {
                        params.page = params.page || 1;
                        return {
                            results: data.results || data.items.map(i => ({
                                id: i.id,
                                text: i.name + (i.nic ? ' - ' + i.nic : '')
                            })),
                            pagination: {
                                more: data.pagination ? data.pagination.more : false
                            }
                        };
                    },
                    cache: true
                }
            });
        });


        /* {{ $routeLabel }} change → load centers, refresh route card */
        $('#fo-select-route').on('change', function() {
            const routeId = $(this).val();
            sessionStorage.setItem('fo_last_route', routeId || '');
            
            if (routeId) {
                $('#setup-empty-state-wrap').removeClass('d-flex').hide();
                $('#setup-cards-row').fadeIn(300);
            } else {
                $('#setup-empty-state-wrap').addClass('d-flex').fadeIn(300);
                $('#setup-cards-row').hide();
            }
            
            $('#setup-route-card-col').toggle(!!routeId);
            $('#setup-center-card-col, #setup-group-card-col, #setup-member-card-col').hide();
            
            fillSelect($('#fo-select-center'), [], $('#fo-select-group'));
            fillSelect($('#fo-select-group'), [], $('#fo-select-member'));
            if (!routeId) return;
            $.get(cascadeUrl, {
                level: 'center',
                route_id: routeId
            }, function(items) {
                fillSelect($('#fo-select-center'), items, null);
                const lastCenter = sessionStorage.getItem('fo_last_center');
                if (lastCenter && items.some(i => i.id == lastCenter)) {
                    $('#fo-select-center').val(lastCenter).trigger('change');
                } else {
                    $('#fo-select-center').prop('disabled', false).trigger('change.select2');
                }
            });
            refreshCards({
                route_id: routeId
            });
        });

        /* Schedule Center Visit */
        $(document).on('click', '.js-schedule-center', function() {
            const $modal = $('#scheduleCenterModal');
            const id = $(this).data('id');
            const center = currentCenters.find(c => c.id == id);
            if (center) {
                const $centerSelectContainer = $modal.find('#modal-schedule-center-select-container');
                const $centerStaticContainer = $modal.find('#modal-schedule-center-static-container');
                const $centerDisplayName = $modal.find('#modal-schedule-center-display-name');
                const $centerSelect = $modal.find('#modal-schedule-center-select');
                
                // Hide selection, show static name
                $centerSelectContainer.addClass('d-none');
                $centerStaticContainer.removeClass('d-none');
                $centerDisplayName.text(center.center_name);
                
                const routeId = $('#fo-select-route').val();
                
                // Populate center select anyway (for form submission)
                $centerSelect.empty().append('<option value=""></option>');
                $.get(cascadeUrl, { level: 'center', route_id: routeId }, function(items) {
                    items.forEach(item => {
                        $centerSelect.append(new Option(item.name, item.id));
                    });
                    $centerSelect.val(center.id).trigger('change.select2');
                });
                
                const $dateSelect = $modal.find('.js-dropdown-date');
                
                // Populate dropdowns if exists
                if (center.scheduled_date_time && center.scheduled_date_time !== '-') {
                    const dt = center.scheduled_date_time.split(' ');
                    // Since it's now stored as "Monday 06:00", dt[0] is the day name
                    const dayName = dt[0]; 
                    
                    restrictDayDropdown($modal, dayName);
                    
                    if (dt[1]) {
                        $modal.find('.js-dropdown-start-time').val(dt[1].slice(0, 5)).trigger('change.select2');
                    }
                } else {
                    restrictDayDropdown($modal, '');
                    $modal.find('.js-dropdown-start-time').val('').trigger('change.select2');
                }

                if (center.scheduled_end_time && center.scheduled_end_time !== '-') {
                    const et = center.scheduled_end_time.split(' ');
                    // Handle "Monday 14:00" format
                    if (et.length >= 2) {
                        $modal.find('.js-dropdown-end-time').val(et[1].slice(0, 5)).trigger('change.select2');
                    } else if (et[0].includes(':')) {
                        // Fallback for just time
                        $modal.find('.js-dropdown-end-time').val(et[0].slice(0, 5)).trigger('change.select2');
                    }
                } else {
                    $modal.find('.js-dropdown-end-time').val('').trigger('change.select2');
                }

                $modal.modal('show');
            }
        });

        /* Center change → load groups, refresh center card */
        $('#fo-select-center').on('change', function() {
            const centerId = $(this).val();
            sessionStorage.setItem('fo_last_center', centerId || '');
            
            $('#setup-center-card-col').toggle(!!centerId);
            $('#setup-group-card-col, #setup-member-card-col').hide();

            fillSelect($('#fo-select-group'), [], $('#fo-select-member'));
            if (!centerId) return;
            $.get(cascadeUrl, {
                level: 'group',
                center_id: centerId
            }, function(items) {
                fillSelect($('#fo-select-group'), items, null);
                const lastGroup = sessionStorage.getItem('fo_last_group');
                if (lastGroup && items.some(i => i.id == lastGroup)) {
                    $('#fo-select-group').val(lastGroup).trigger('change');
                } else {
                    $('#fo-select-group').prop('disabled', false).trigger('change.select2');
                }
            });
            refreshCards({
                route_id: $('#fo-select-route').val(),
                center_id: centerId
            });
        });

        /* Group change → load members, refresh group card */
        $('#fo-select-group').on('change', function() {
            const groupId = $(this).val();
            sessionStorage.setItem('fo_last_group', groupId || '');
            
            $('#setup-group-card-col').toggle(!!groupId);
            $('#setup-member-card-col').hide();

            fillSelect($('#fo-select-member'), [], null);
            if (!groupId) return;
            $.get(cascadeUrl, {
                level: 'member',
                group_id: groupId
            }, function(items) {
                fillSelect($('#fo-select-member'), items, null);
                const lastMember = sessionStorage.getItem('fo_last_member');
                if (lastMember && items.some(i => i.id == lastMember)) {
                    $('#fo-select-member').val(lastMember).trigger('change');
                } else {
                    $('#fo-select-member').prop('disabled', false).trigger('change.select2');
                }
            });
            refreshCards({
                route_id: $('#fo-select-route').val(),
                center_id: $('#fo-select-center').val(),
                group_id: groupId
            });
        });

        /* Member change → refresh member card */
        $('#fo-select-member').on('change', function() {
            const memberId = $(this).val();
            sessionStorage.setItem('fo_last_member', memberId || '');
            
            $('#setup-member-card-col').toggle(!!memberId);

            if (!memberId) return;
            refreshCards({
                route_id: $('#fo-select-route').val(),
                center_id: $('#fo-select-center').val(),
                group_id: $('#fo-select-group').val(),
                member_id: memberId,
            });
        });

        /* ── Action Handlers ───────────────────────────────────────── */
        $('#add-center-btn').on('click', function() {
            const routeId = $('#fo-select-route').val();
            if (!routeId) {
                alert('Please select a {{ $routeLabel }} first');
                return;
            }
            
            $('#addCenterModalLabel').text('Add New Center(CSU)');
            $('#addCenterForm').attr('action', "{{ route('center.store') }}");
            $('#addCenterForm')[0].reset();
            $('#modal-center-id').val('');
            $('#modal-center-route-id').val(routeId);
            $('#modal-center-incharge').val(null).trigger('change');
            
            $('#addCenterModal').find('.js-dropdown-start-time, .js-dropdown-end-time').val('').trigger('change.select2');
            restrictDayDropdown($('#addCenterModal'), '');
            $('#addCenterModal').modal('show');
        });

        $('#add-group-btn-main').on('click', function() {
            const centerId = $('#fo-select-center').val();
            if (!centerId) {
                alert('Please select a Center first');
                return;
            }
            $('#addGroupModalLabel').text('Add New Group');
            $('#addGroupForm').attr('action', "{{ route('customergroup.store') }}");
            $('#addGroupForm')[0].reset();
            $('#modal-group-id').val('');
            $('#modal-group-center-id').val(centerId);
            $('#modal-group-leader').val(null).trigger('change');
            $('#addGroupModal').modal('show');
        });

        $('#add-member-btn').on('click', function() {
            const groupId = $('#fo-select-group').val();
            if (!groupId) {
                alert('Please select a Group first');
                return;
            }
            $('#modal-member-group-id').val(groupId);
            $('#modal-member-search').val('').trigger('change');
            $('#addMemberModal').modal('show');
        });

        // Toggle add route modal
        $('#add-route-btn-main').on('click', function() {
            $('#addRouteModalLabel').text('Add New {{ $routeLabel }}');
            $('#addRouteForm').attr('action', "{{ route('route.store') }}");
            $('#modal-route-method').val('POST');
            $('#addRouteForm')[0].reset();
            $('#modal-route-id').val('');
            $('#addRouteModal').modal('show');
        });

        // Edit Handlers
        $(document).on('click', '.js-edit-route', function() {
            const route = $(this).data('route');
            if (route) {
                $('#addRouteModalLabel').text('Edit {{ $routeLabel }}');
                $('#addRouteForm').attr('action', "{{ route('route.update') }}");
                $('#modal-route-method').val('POST');
                $('#modal-route-id').val(route.id);
                $('#modal-route-name').val(route.route_name);
                $('#modal-route-code').val(route.root_code);
                $('#modal-route-type').val(route.collection_type).trigger('change');
                setTimeout(() => {
                    $('#modal-route-date').val(route.collection_date).trigger('change');
                }, 50);
                $('#addRouteModal').modal('show');
            }
        });

        // Toggle Collection Date options based on Collection Type
        $('#modal-route-type').on('change', function() {
            const type = $(this).val();
            const $dateSelect = $('#modal-route-date');
            
            // Save current selection to restore if possible
            const currentValue = $dateSelect.val() || $dateSelect.data('initial-val');
            
            $dateSelect.empty().append('<option value=""></option>');
            
            let daysToUse = type === 'customizable' ? allowedCycleDays : allowedFixedDays;
            
            if (daysToUse && daysToUse.length > 0) {
                daysToUse.forEach(day => {
                    let label = day.replace(/_/g, ' ').replace(/\b\w/g, l => l.toUpperCase());
                    $dateSelect.append(new Option(label, day));
                });
            }
            
            // Try to restore previous value
            if (currentValue && $dateSelect.find(`option[value="${currentValue}"]`).length) {
                $dateSelect.val(currentValue);
            }
            
            $dateSelect.trigger('change.select2');
        });
        
        // Trigger initially
        $('#modal-route-type').trigger('change');

        // Select {{ $routeLabel }}
        $(document).on('click', '.js-select-route', function() {
            const id = $(this).data('id');
            $('#fo-select-route').val(id).trigger('change');

            // Highlight the row
            $(this).closest('tbody').find('tr').removeClass('table-active');
            $(this).closest('tr').addClass('table-active');
        });

        // Assign Officer Modal
        $(document).on('click', '.js-assign-officer-btn', function() {
            const btn = $(this);
            const routeId = btn.data('route-id');
            const assignedOfficers = btn.data('assigned-officers') || '';
            const oldOfficerName = btn.data('old-officer-name') || '';
            if (!routeId) {
                Swal.fire('Error', 'Please select a {{ $routeLabel }} first.', 'warning');
                return;
            }
            $('#assign-route-id').val(routeId);
            $('#assign-center-id').val('');
            $('#assignOfficerForm').removeData('old-officer-name').data('old-officer-name', oldOfficerName);
            $('#assignOfficerForm').attr('action', "{{ route('field-structure.update-officer') }}");

            // Fetch Officers
            $.get("{{ route('field-structure.get-officers', ['branchId' => session('branch_id')]) }}?exclude=" + assignedOfficers, function(res) {
                if (res.status) {
                    const sel = $('#route-officer-dropdown');
                    sel.empty().append('<option value=""></option>');
                    res.creditOfficers.forEach(o => sel.append(new Option((o.full_name || ''), o.idUser)));
                }
            });

            $('#assignOfficerModal').modal('show');
        });

        $(document).on('click', '.js-assign-center-officer-btn', function() {
            const centerId = $('#fo-select-center').val();
            const btn = $(this);
            const assignedOfficers = btn.data('assigned-officers') || '';
            const oldOfficerName = btn.data('old-officer-name') || '';
            if (!centerId) {
                Swal.fire('Error', 'Please select a center first.', 'warning');
                return;
            }
            $('#assign-center-id').val(centerId);
            $('#assign-route-id').val('');
            $('#assignOfficerForm').removeData('old-officer-name').data('old-officer-name', oldOfficerName);
            $('#assignOfficerForm').attr('action', "{{ route('field-structure.update-center-officer') }}");

            // Fetch Officers
            $.get("{{ route('field-structure.get-officers', ['branchId' => session('branch_id')]) }}?exclude=" + assignedOfficers, function(res) {
                if (res.status) {
                    const sel = $('#route-officer-dropdown');
                    sel.empty().append('<option value=""></option>');
                    res.creditOfficers.forEach(o => sel.append(new Option((o.full_name || ''), o.idUser)));
                }
            });

            $('#assignOfficerModal').modal('show');
        });

        // Assign Officer from table action button
        $(document).on('click', '.js-assign-center-officer-table-btn', function() {
            const btn = $(this);
            const centerId = btn.data('id');
            const assignedOfficers = btn.data('officer-id') || '';

            if (!centerId) {
                Swal.fire('Error', 'Invalid center.', 'warning');
                return;
            }

            $('#assign-center-id').val(centerId);
            $('#assign-route-id').val('');
            $('#assignOfficerForm').removeData('old-officer-name').data('old-officer-name', '');
            $('#assignOfficerForm').attr('action', "{{ route('field-structure.update-center-officer') }}");

            // Fetch Officers
            $.get("{{ route('field-structure.get-officers', ['branchId' => session('branch_id')]) }}?exclude=" + assignedOfficers, function(res) {
                if (res.status) {
                    const sel = $('#route-officer-dropdown');
                    sel.empty().append('<option value=""></option>');
                    res.creditOfficers.forEach(o => sel.append(new Option((o.full_name || ''), o.idUser)));
                }
            });

            $('#assignOfficerModal').modal('show');
        });

        // Remove Officer from table action button (with confirmation)
        $(document).on('click', '.js-remove-center-officer-btn', function() {
            const centerId = $(this).data('id');
            Swal.fire({
                title: 'Remove Officer?',
                text: 'Are you sure you want to remove the assigned officer from this center?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Remove',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('field-structure.remove-center-officer') }}",
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            center_id: centerId
                        },
                        success: function(res) {
                            if (res.success) {
                                Swal.fire('Removed!', res.message, 'success');
                                if ($.fn.DataTable.isDataTable('#centers-table')) {
                                    $('#centers-table').DataTable().ajax.reload(null, false);
                                }
                            } else {
                                Swal.fire('Error', res.message || 'Failed to remove officer.', 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'An error occurred while removing the officer.', 'error');
                        }
                    });
                }
            });
        });

        // Remove Officer from Route card (with confirmation)
        $(document).on('click', '.js-remove-route-officer-btn', function() {
            const routeId = $(this).data('route-id');
            const officerId = $(this).data('officer-id');
            const officerName = $(this).data('officer-name');

            Swal.fire({
                title: 'Unassign Officer?',
                text: `Are you sure you want to unassign ${officerName} from this operational route?`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc2626',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Yes, Unassign',
                cancelButtonText: 'Cancel'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('field-structure.remove-officer') }}",
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            route_id: routeId,
                            officer_id: officerId
                        },
                        success: function(res) {
                            if (res.success) {
                                Swal.fire('Unassigned!', res.message, 'success');
                                refreshAllViews(); // Function to refresh dashboard data
                            } else {
                                Swal.fire('Error', res.message || 'Failed to unassign officer.', 'error');
                            }
                        },
                        error: function() {
                            Swal.fire('Error', 'An error occurred while unassigning the officer.', 'error');
                        }
                    });
                }
            });
        });
        $(document).on('click', '.edit-center', function() {
            const id = $(this).data('id');
            const center = currentCenters.find(c => c.id == id);
            if (center) {
                $('#addCenterModalLabel').text('Edit Center(CSU)');
                $('#addCenterForm').attr('action', "{{ route('center.update') }}");
                $('#modal-center-id').val(center.id);
                $('#modal-center-route-id').val(center.route_id);
                $('#modal-center-name').val(center.center_name);
                $('#modal-center-code').val(center.center_code);
                $('#modal-center-contact-no').val(center.contact_no);
                $('#modal-center-address').val(center.adress || center.address);
                const $modal = $('#addCenterModal');
                if (center.scheduled_date_time) {
                    const dt = center.scheduled_date_time.split(' ');
                    restrictDayDropdown($modal, dt[0]);
                    if (dt[1]) $modal.find('.js-dropdown-start-time').val(dt[1].slice(0, 5)).trigger('change.select2');
                } else {
                    restrictDayDropdown($modal, '');
                    $modal.find('.js-dropdown-start-time').val('').trigger('change.select2');
                }

                if (center.scheduled_end_time) {
                    const et = center.scheduled_end_time.split(' ');
                    if (et[1]) $modal.find('.js-dropdown-end-time').val(et[1].slice(0, 5)).trigger('change.select2');
                } else {
                    $modal.find('.js-dropdown-end-time').val('').trigger('change.select2');
                }
                if (center.customer && center.customer_id) {
                    const cName = ((center.customer.first_name || '') + ' ' + (center.customer.last_name || '')).trim() || 'Unknown Customer';
                    $('#modal-center-incharge').empty().append(new Option(cName, center.customer_id, true, true)).trigger('change');
                } else {
                    $('#modal-center-incharge').val(null).trigger('change');
                }
                if (center.id_officer) {
                    let oName = 'Officer ID: ' + center.id_officer;
                    if (center.officer) {
                        if (center.officer.officer_name) oName = center.officer.officer_name;
                        else if (center.officer.name) oName = center.officer.name;
                        else if (center.officer.user && center.officer.user.length > 0) oName = center.officer.user[0].full_name || center.officer.user[0].name || oName;
                        else if (center.officer.first_name) oName = center.officer.first_name + ' ' + (center.officer.last_name || '');
                    }
                    $('#modal-center-officer').empty().append(new Option(oName, center.id_officer, true, true)).trigger('change');
                } else {
                    $('#modal-center-officer').val(null).trigger('change');
                }
                $('#addCenterModal').modal('show');
            }
        });

        $(document).on('click', '.edit-group', function() {
            const id = $(this).data('id');
            const group = currentGroups.find(g => g.id == id);
            if (group) {
                $('#addGroupModalLabel').text('Edit Group');
                $('#addGroupForm').attr('action', "{{ route('group.update') }}");
                $('#modal-group-id').val(group.id);
                $('#modal-group-center-id').val(group.center_id);
                $('#modal-group-number').val(group.group_code);
                $('#modal-group-contact').val(group.contact_no);
                if (group.leader && group.leader_id) {
                    const lName = group.leader.name_with_initials || group.leader.full_name || ((group.leader.first_name || '') + ' ' + (group.leader.last_name || '')).trim() || 'Leader';
                    $('#modal-group-leader').empty().append(new Option(lName, group.leader_id, true, true)).trigger('change');
                } else {
                    $('#modal-group-leader').val(null).trigger('change');
                }
                $('#addGroupModal').modal('show');
            }
        });

        // Table row selects
        $(document).on('click', '.js-select-center', function() {
            const id = $(this).data('id');
            $('#fo-select-center').val(id).trigger('change');

            $(this).closest('tbody').find('tr').removeClass('table-active');
            $(this).closest('tr').addClass('table-active');
        });

        $(document).on('click', '.js-select-group', function() {
            const id = $(this).data('id');
            $('#fo-select-group').val(id).trigger('change');

            $(this).closest('tbody').find('tr').removeClass('table-active');
            $(this).closest('tr').addClass('table-active');
        });

        $(document).on('click', '.view-member', function() {
            const id = $(this).data('id');
            $('#fo-select-member').val(id).trigger('change');

            $(this).closest('tbody').find('tr').removeClass('table-active');
            $(this).closest('tr').addClass('table-active');
        });

        /* ── Global Refresh Helper ──────────────────────────────── */
        function refreshAllViews() {
            const routeId = $('#fo-select-route').val();
            const centerId = $('#fo-select-center').val();
            const groupId = $('#fo-select-group').val();
            const memberId = $('#fo-select-member').val();

            refreshCards({
                route_id: routeId,
                center_id: centerId,
                group_id: groupId,
                member_id: memberId
            });

            // Reload Active Calendar
            if (window.calendar) window.calendar.refetchEvents();
            
            // Reload all DataTables if they exist (using null, false to keep pagination)
            if ($.fn.DataTable.isDataTable('#centers-table')) $('#centers-table').DataTable().ajax.reload(null, false);
            if ($.fn.DataTable.isDataTable('#schedules-table')) $('#schedules-table').DataTable().ajax.reload(null, false);
            if ($.fn.DataTable.isDataTable('#groups-table')) $('#groups-table').DataTable().ajax.reload(null, false);
            if ($.fn.DataTable.isDataTable('#members-table')) $('#members-table').DataTable().ajax.reload(null, false);
        }

        // AJAX Form Submission Helper using global script
        window.handleAjaxFormSubmission('#addRouteForm', function() {
            $('#addRouteModal').modal('hide');
            // Route changed/added → full reload of dropdowns might be needed
            $('#fo-select-route').trigger('change');
        });

        window.handleAjaxFormSubmission('#addCenterForm', function() {
            $('#addCenterModal').modal('hide');
            // New center added → refresh the center dropdown list
            const currentRoute = $('#fo-select-route').val();
            if (currentRoute) {
                $('#fo-select-route').trigger('change');
            }
        });

        window.handleAjaxFormSubmission('#addGroupForm', function() {
            $('#addGroupModal').modal('hide');
            refreshAllViews();
            // If it was a new group, we might need to refresh the group dropdown
            const currentCenter = $('#fo-select-center').val();
            if (currentCenter) $('#fo-select-center').trigger('change');
        });

        window.handleAjaxFormSubmission('#assignOfficerForm', function() {
            $('#assignOfficerModal').modal('hide');
            refreshAllViews();
        });

        window.handleAjaxFormSubmission('#addMemberForm', function() {
            $('#addMemberModal').modal('hide');
            refreshAllViews();
            // Refresh member dropdown if needed
            const currentGroup = $('#fo-select-group').val();
            if (currentGroup) $('#fo-select-group').trigger('change');
        });

        /* ── Map Logic ────────────────────────────────────────────── */
        let map, marker;
        const defaultLocation = {
            lat: 7.8731,
            lng: 80.7718
        };
        window.initMap = function() {}; // Callback for API

        // Location button from centers table
        $(document).on('click', '.js-center-location-btn', function() {
            const lat = parseFloat($(this).data('lat'));
            const lng = parseFloat($(this).data('lng'));
            const centerId = $(this).data('id');

            // Store center ID for confirm button
            $('#btn-confirm-location').data('center-id', centerId);
            
            // Populate inputs
            $('#modal-lat-input').val(!isNaN(lat) && lat !== 0 ? lat.toFixed(6) : '');
            $('#modal-lng-input').val(!isNaN(lng) && lng !== 0 ? lng.toFixed(6) : '');

            $('#mapModal').modal('show');

            // After modal is shown, if center has coords, go to those
            $('#mapModal').one('shown.bs.modal', function() {
                if (!isNaN(lat) && !isNaN(lng) && lat !== 0 && lng !== 0) {
                    const pos = { lat: lat, lng: lng };
                    if (map) {
                        map.setCenter(pos);
                        map.setZoom(15);
                        placeMarker(pos);
                    }
                }
            });
        });

        $('#addCenterModal').on('click', '#btn-get-location', function() {
            $('#mapModal').modal('show');
        });

        $('#mapModal').on('shown.bs.modal', function() {
            if (!map) {
                map = new google.maps.Map(document.getElementById("map-container"), {
                    zoom: 8,
                    center: defaultLocation
                });
                map.addListener("click", function(e) {
                    placeMarker(e.latLng);
                });
            }
            if (navigator.geolocation) {
                navigator.geolocation.getCurrentPosition(
                    (pos) => {
                        const p = {
                            lat: pos.coords.latitude,
                            lng: pos.coords.longitude
                        };
                        map.setCenter(p);
                        map.setZoom(15);
                        placeMarker(p);
                    },
                    () => useSavedLocationOrDefault(), {
                        enableHighAccuracy: true,
                        timeout: 5000,
                        maximumAge: 0
                    }
                );
            } else {
                useSavedLocationOrDefault();
            }

            function useSavedLocationOrDefault() {
                const lat = parseFloat($('#modal-center-latitude').val()),
                    lng = parseFloat($('#modal-center-longitude').val());
                if (!isNaN(lat) && !isNaN(lng)) {
                    placeMarker({
                        lat,
                        lng
                    });
                    map.setCenter({
                        lat,
                        lng
                    });
                    map.setZoom(15);
                } else {
                    map.setCenter(defaultLocation);
                    map.setZoom(8);
                }
            }
        });

        function placeMarker(latLng) {
            if (!(latLng instanceof google.maps.LatLng)) latLng = new google.maps.LatLng(latLng.lat, latLng.lng);
            if (marker) {
                marker.setPosition(latLng);
            } else {
                marker = new google.maps.Marker({
                    position: latLng,
                    map: map,
                    draggable: true
                });
                marker.addListener('dragend', function() {
                    const p = marker.getPosition();
                    $('#modal-lat-input').val(p.lat().toFixed(6));
                    $('#modal-lng-input').val(p.lng().toFixed(6));
                });
            }
            $('#modal-lat-input').val(latLng.lat().toFixed(6));
            $('#modal-lng-input').val(latLng.lng().toFixed(6));
            map.setCenter(latLng);
        }

        $('#btn-confirm-location').on('click', function() {
            const centerId = $(this).data('center-id');
            const lat = $('#modal-lat-input').val();
            const lng = $('#modal-lng-input').val();

            if (!lat || !lng) {
                Swal.fire('Error', 'Please select a location on the map or enter coordinates manually.', 'error');
                return;
            }

            if (centerId) {
                // If we have a centerId, save directly to backend
                $.post("{{ route('field-ops-admin.update-coordinates') }}", {
                    center_id: centerId,
                    latitude: lat,
                    longitude: lng,
                    _token: "{{ csrf_token() }}"
                }, function(res) {
                    if (res.success) {
                        $('#mapModal').modal('hide');
                        Swal.fire('Success', res.message, 'success');
                        if ($.fn.DataTable.isDataTable('#centers-table')) {
                            $('#centers-table').DataTable().ajax.reload(null, false);
                        }
                        refreshCards({
                            route_id: $('#fo-select-route').val(),
                            center_id: centerId
                        });
                    } else {
                        Swal.fire('Error', res.message || 'Failed to save coordinates.', 'error');
                    }
                }).fail(function(xhr) {
                    const msg = xhr.responseJSON ? xhr.responseJSON.message : 'An error occurred while saving.';
                    Swal.fire('Error', msg, 'error');
                });
            } else {
                // Fallback for Add Center modal context
                $('#modal-center-latitude').val(lat);
                $('#modal-center-longitude').val(lng);
                $('#mapModal').modal('hide');
            }
        });

        /* ── Dropdown-based Scheduling Logic ────────────────────── */
        function populateTimes($sel, minTime = null) {
            const currentValue = $sel.val();
            $sel.empty().append('<option value=""></option>');
            
            let minH = 6;
            let minM = 0;
            
            if (minTime) {
                const parts = minTime.split(':');
                minH = parseInt(parts[0]);
                minM = parseInt(parts[1]) + 15; // Start showing from next slot
                if (minM >= 60) {
                    minH++;
                    minM = 0;
                }
            }

            for (let h = 6; h < 21; h++) {
                for (let m = 0; m < 60; m += 15) {
                    if (h < minH || (h === minH && m < minM)) continue;
                    
                    let hh = h.toString().padStart(2, '0');
                    let mm = m.toString().padStart(2, '0');
                    let time = `${hh}:${mm}`;
                    $sel.append(new Option(time, time));
                }
            }
            
            if (currentValue && $sel.find(`option[value="${currentValue}"]`).length > 0) {
                $sel.val(currentValue);
            }
            $sel.trigger('change.select2');
        }

        $('.js-dropdown-start-time, .js-dropdown-end-time').each(function() {
            populateTimes($(this));
        });

        function syncScheduleInputs($modal) {
            const date = $modal.find('.js-dropdown-date').val();
            const start = $modal.find('.js-dropdown-start-time').val();
            const end = $modal.find('.js-dropdown-end-time').val();

            if (date && start) {
                $modal.find('input[name="scheduled_date_time"]').val(`${date} ${start}`);
            } else {
                $modal.find('input[name="scheduled_date_time"]').val('');
            }

            if (date && end) {
                $modal.find('input[name="scheduled_end_time"]').val(`${date} ${end}`);
            } else {
                $modal.find('input[name="scheduled_end_time"]').val('');
            }
        }

        $(document).on('change', '.js-dropdown-date, .js-dropdown-start-time, .js-dropdown-end-time', function() {
            const $modal = $(this).closest('.modal');
            
            if ($(this).hasClass('js-dropdown-start-time')) {
                const startTime = $(this).val();
                const $endSelect = $modal.find('.js-dropdown-end-time');
                populateTimes($endSelect, startTime);
            }
            
            syncScheduleInputs($modal);
        });

        // Ensure select2 is initialized for the new dropdowns
        $('.js-dropdown-date, .js-dropdown-start-time, .js-dropdown-end-time').each(function() {
            $(this).select2({
                dropdownParent: $(this).closest('.modal'),
                width: '100%',
                placeholder: $(this).data('placeholder')
            });
        });

        /* ── FullCalendar Initialization ─────────────────────────── */
        const calendarEl = document.getElementById('calendar');
        window.calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridWeek',
            selectable: true,
            headerToolbar: false,
            dayHeaderFormat: { weekday: 'short' },
            slotLabelFormat: { hour: 'numeric', omitZeroMinute: true, meridiem: 'uppercase' },
            slotMinTime: '06:00:00',
            slotMaxTime: '21:00:00',
            allDaySlot: false,
            height: 'auto',
            expandRows: true, // Allow rows to fill height
            nowIndicator: true,
            events: function(info, successCallback, failureCallback) {
                $.ajax({
                    url: schedulesTableUrl,
                    data: {
                        route_id: $('#fo-select-route').val(),
                        // center_id: $('#fo-select-center').val(), // Removed to show all centers for the route
                        start: info.startStr,
                        end: info.endStr,
                        is_calendar: true
                    },
                    success: function(res) {
                        const events = res.data.map((s, index) => {
                            let bgColor = '#eff6ff';
                            let borderCol = '#3b82f6';
                            let txColor = '#1d4ed8';

                            if (index % 2 !== 0) {
                                bgColor = '#f0fdf4';
                                borderCol = '#22c55e';
                                txColor = '#15803d';
                            }
                            
                            return {
                                id: s.id,
                                title: s.center_name + ' (' + s.officer + ')',
                                start: s.scheduled_at,
                                end: s.scheduled_end_at || moment(s.scheduled_at).add(2, 'hours').format('YYYY-MM-DD HH:mm:ss'),
                                extendedProps: { ...s, bgColor, borderCol, txColor },
                                backgroundColor: 'transparent',
                                borderColor: 'transparent'
                            };
                        });
                        successCallback(events);
                    }
                });
            },
            eventContent: function(arg) {
                let timeText = arg.timeText;
                let title = arg.event.title;
                let props = arg.event.extendedProps;
                
                return {
                    html: `
                        <div class="h-100 w-100 rounded-1 fo-event-block text-start" style="border-left: 4px solid ${props.borderCol || '#3b82f6'}; background-color: ${props.bgColor || '#eff6ff'}; color: ${props.txColor || '#1d4ed8'}; padding: 8px 10px; overflow: hidden; list-style: none;" 
                             data-bs-toggle="tooltip" data-bs-html="true" title="<strong>Center:</strong> ${props.center_name}<br><strong>Officer:</strong> ${props.officer}<br><strong>Route:</strong> ${props.route_name}">
                            <div class="fc-event-main-custom text-truncate fw-bold mb-1" style="font-size:0.9rem; line-height: 1.2;">${props.center_name}</div>
                            <div class="text-truncate" style="font-size:0.75rem; opacity: 0.85; font-weight: 500;">${props.officer}</div>
                            <div class="fc-event-time-custom d-flex align-items-center mt-2" style="font-size:0.7rem; font-weight:600;">
                                <i class="bi bi-clock-history me-1"></i>${timeText}
                            </div>
                        </div>
                    `
                };
            },
            eventDidMount: function(info) {
                // Initialize bootstrap tooltip on the element
                const tooltip = new bootstrap.Tooltip(info.el.querySelector('.fo-event-block'), {
                    trigger: 'hover',
                    placement: 'top',
                    container: 'body'
                });
            },
            eventClick: function(info) {
                const centerId = info.event.id;
                if (centerId) {
                    $('#fo-select-center').val(centerId).trigger('change');
                }
                // Also zoom to day view
                window.calendar.changeView('timeGridDay', info.event.start);
            },
            select: function(info) {
                const globalCenterId = $('#fo-select-center').val();
                const routeId = $('#fo-select-route').val();
                
                if (!routeId) {
                    Swal.fire('Note', 'Please select a Route first to schedule a visit.', 'info');
                    window.calendar.unselect();
                    return;
                }

                const $modal = $('#scheduleCenterModal');
                const $centerSelectContainer = $modal.find('#modal-schedule-center-select-container');
                const $centerStaticContainer = $modal.find('#modal-schedule-center-static-container');
                const $centerSelect = $modal.find('#modal-schedule-center-select');
                
                // Show selection, hide static name
                $centerSelectContainer.removeClass('d-none');
                $centerStaticContainer.addClass('d-none');
                
                // Clear and populate center select from route
                $centerSelect.empty().append('<option value=""></option>');
                
                // We use cascadeUrl to get centers for the route
                $.get(cascadeUrl, { level: 'center', route_id: routeId }, function(items) {
                    items.forEach(item => {
                        $centerSelect.append(new Option(item.name, item.id));
                    });
                    
                    if (globalCenterId) {
                        $centerSelect.val(globalCenterId).trigger('change.select2');
                    }
                    $centerSelect.trigger('change.select2');
                });
                
                const startTime = info.startStr.split('T')[1].slice(0, 5);
                const endTime = info.endStr.split('T')[1].slice(0, 5);
                const dVal = new Date(info.startStr);
                const dayNameVal = dVal.toLocaleDateString('en-US', { weekday: 'long' });

                restrictDayDropdown($modal, dayNameVal);

                $modal.find('.js-dropdown-start-time').val(startTime).trigger('change.select2');
                $modal.find('.js-dropdown-end-time').val(endTime).trigger('change.select2');
                
                $modal.modal('show');
                window.calendar.unselect();
            }
        });

        /* View Toggle Logic */
        $('#view-table-btn').click(function() {
            $(this).addClass('active');
            $('#view-calendar-btn').removeClass('active');
            $('#calendar-view-container').hide();
            $('#table-view-container').show();
            $('#calendar-nav-toolbar').attr('style', 'display: none !important;');
        });

        $('#view-calendar-btn').click(function() {
            $(this).addClass('active');
            $('#view-table-btn').removeClass('active');
            $('#table-view-container').hide();
            $('#calendar-view-container').show();
            $('#calendar-nav-toolbar').attr('style', 'display: flex !important;');
            window.calendar.render();
            updateCalendarTitle();
        });

        function updateCalendarTitle() {
            if (window.calendar) {
                $('#cal-title').text(window.calendar.view.title);
            }
        }

        $(document).on('click', '#cal-prev', function() {
            window.calendar.prev();
            updateCalendarTitle();
        });

        $(document).on('click', '#cal-next', function() {
            window.calendar.next();
            updateCalendarTitle();
        });

        $(document).on('click', '#cal-today', function() {
            window.calendar.today();
            updateCalendarTitle();
        });

        $(document).on('click', '.cal-view-btn', function() {
            const view = $(this).data('view');
            window.calendar.changeView(view);
            $('.cal-view-btn').removeClass('active');
            $(this).addClass('active');
            updateCalendarTitle();
        });

        window.handleAjaxFormSubmission('#scheduleCenterForm', function() {
            $('#scheduleCenterModal').modal('hide');
            refreshAllViews();
        }, function(xhr) {
            if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.message) {
                window.showAlert({
                    title: 'Schedule Overlap',
                    text: xhr.responseJSON.message,
                    icon: 'warning'
                });
            }
        });

        /* Sticky Header Toggle Logic */
        $(window).on('scroll', function() {
            const $sticky = $('.fo-sticky-wrap');
            if ($(window).scrollTop() > 10) {
                $sticky.addClass('is-sticky');
            } else {
                $sticky.removeClass('is-sticky');
            }
        });
    });
</script>
@endsection