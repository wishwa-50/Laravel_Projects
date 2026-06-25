@extends('layout.admin')

@section('head')
<!-- CSS Dependencies -->
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
<link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.2.9/css/responsive.dataTables.min.css">

<style>
    /* Glassmorphism / Card Class */
    .glass-panel {
        background: rgba(255, 255, 255, 0.7);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(255, 255, 255, 0.6);
        box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.1);
        border-radius: 16px;
        /* Modern rounded corners */
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .glass-panel:hover {
        transform: translateY(-5px);
        box-shadow: 0 12px 40px 0 rgba(31, 38, 135, 0.12);
    }

    /* Stats Cards */
    .stat-card {
        padding-top: 1.5rem;
        padding-left: 2rem;
        position: relative;
        overflow: hidden;
        height: 120%;
    }

    .small-stat-card {
        padding-top: 1.5rem;
        padding-left: 2rem;
        position: relative;
        overflow: hidden;
        height: 33.3%;
    }

    .stat-icon-bg {
        position: absolute;
        right: -10px;
        bottom: -10px;
        font-size: 5rem;
        opacity: 0.1;
        transform: rotate(-15deg);
    }

    .stat-value {
        font-size: 1.8rem;
        font-weight: 700;
        color: var(--dark-color);
        margin-bottom: 0.2rem;
    }

    .stat-label {
        font-size: 0.9rem;
        color: #64748b;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Minimal Stat Cards - Clean Design */
    .stat-card-minimal {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        transition: all 0.3s ease;
        cursor: pointer;
        border: 1px solid rgba(0, 0, 0, 0.05);
        height: 150px;
    }

    .stat-card-minimal:hover {
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.12);
        transform: translateY(-2px);
    }

    .stat-icon-circle-minimal {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .stat-label-minimal {
        font-size: 0.75rem;
        color: #6b7280;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.5rem;
    }

    .stat-value-minimal {
        font-size: 1.875rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.2;
        margin-bottom: 0.5rem;
    }

    .stat-change-minimal {
        font-size: 0.75rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .stat-change-minimal i {
        font-size: 0.875rem;
    }

    /* Interactive Chart Card */
    .stat-card-chart {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
        margin-bottom: 1rem;
    }

    .chart-title {
        font-size: 0.875rem;
        color: #6b7280;
        font-weight: 500;
        margin: 0;
    }

    .chart-main-value {
        font-size: 2rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.2;
        margin: 0.5rem 0;
    }

    .chart-change {
        font-size: 0.75rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        gap: 0.25rem;
    }

    .chart-date {
        text-align: right;
        font-size: 0.75rem;
    }

    .chart-area {
        flex-grow: 1;
        margin: 1rem 0;
        min-height: 180px;
    }

    .chart-tabs {
        display: flex;
        gap: 0.75rem;
        margin-top: auto;
        padding-top: 1rem;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }

    .chart-tab {
        flex: 1;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding: 0.75rem;
        border-radius: 8px;
        cursor: pointer;
        transition: all 0.2s ease;
        border: 2px solid transparent;
        background: #f9fafb;
    }

    .chart-tab:hover {
        background: #f3f4f6;
    }

    .chart-tab.active {
        background: white;
        border-color: currentColor;
    }

    .chart-tab.active[data-tab="arrears"] {
        border-color: #8b5cf6;
    }

    .chart-tab.active[data-tab="outstanding"] {
        border-color: #22c55e;
    }

    .chart-tab.active[data-tab="due"] {
        border-color: #f97316;
    }

    .tab-icon {
        width: 40px;
        height: 40px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        font-size: 1.25rem;
    }

    .tab-content {
        flex-grow: 1;
    }

    .tab-value {
        font-size: 1.25rem;
        font-weight: 700;
        color: #111827;
        line-height: 1.2;
    }

    .tab-label {
        font-size: 0.75rem;
        color: #6b7280;
        margin-top: 0.25rem;
    }

    /* Collection Progress Card */
    .collection-progress-card {
        background: white;
        border-radius: 12px;
        padding: 1.5rem;
        box-shadow: 0 1px 3px rgba(0, 0, 0, 0.08);
        border: 1px solid rgba(0, 0, 0, 0.05);
        height: 100%;
        display: flex;
        flex-direction: column;
    }

    .collection-card-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
    }

    .collection-card-title {
        font-size: 0.875rem;
        font-weight: 600;
        color: #111827;
        margin: 0;
    }

    .collection-menu-btn {
        background: none;
        border: none;
        font-size: 1.25rem;
        color: #9ca3af;
        cursor: pointer;
        padding: 0;
        line-height: 1;
    }

    .collection-total-label {
        font-size: 0.75rem;
        color: #9ca3af;
        text-align: center;
        margin-bottom: 0.25rem;
    }

    .collection-total-value {
        font-size: 2rem;
        font-weight: 700;
        color: #111827;
        text-align: center;
        margin-bottom: 1.5rem;
    }

    .collection-gauge-container {
        position: relative;
        width: 100%;
        height: 180px;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .collection-gauge-center {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -20%);
        text-align: center;
        z-index: 10;
    }

    .collection-collected-amount {
        font-size: 1.125rem;
        font-weight: 700;
        color: #111827;
        margin-bottom: 0.25rem;
    }

    .collection-collected-label {
        font-size: 0.75rem;
        color: #6b7280;
    }

    /* Collection Officers Section */
    .collection-officers-section {
        margin-top: 1.5rem;
        padding-top: 1rem;
        border-top: 1px solid rgba(0, 0, 0, 0.05);
    }

    .officers-section-title {
        font-size: 0.75rem;
        font-weight: 600;
        color: #6b7280;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        margin-bottom: 0.75rem;
    }

    .officers-list-container {
        max-height: 50px;
        overflow-y: auto;
        padding-right: 0.5rem;
    }

    /* Custom Scrollbar */
    .officers-list-container::-webkit-scrollbar {
        width: 4px;
    }

    .officers-list-container::-webkit-scrollbar-track {
        background: #f3f4f6;
        border-radius: 4px;
    }

    .officers-list-container::-webkit-scrollbar-thumb {
        background: #d1d5db;
        border-radius: 4px;
    }

    .officers-list-container::-webkit-scrollbar-thumb:hover {
        background: #9ca3af;
    }

    .officer-item {
        margin-bottom: 1rem;
    }

    .officer-item:last-child {
        margin-bottom: 0;
    }

    .officer-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 0.5rem;
    }

    .officer-name {
        font-size: 0.875rem;
        font-weight: 500;
        color: #111827;
    }

    .officer-amount {
        font-size: 0.75rem;
        color: #6b7280;
        font-family: monospace;
    }

    .officer-progress-bar {
        width: 100%;
        height: 6px;
        background-color: #e5e7eb;
        border-radius: 3px;
        overflow: hidden;
    }

    .officer-progress-fill {
        height: 100%;
        background-color: #10b981;
        border-radius: 3px;
        transition: width 0.3s ease;
    }

    /* Welcome Banner - Navy Blue */
    .welcome-banner {
        padding: 0rem 0rem;
        padding-bottom: 0.5rem;
        /* background: #1e293b; */
        /* Navy Blue / Slate 800 */
        color: white;
        /* border-radius: 16px; */
        position: relative;
        overflow: hidden;
        border: none;
        /* box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15); */
    }

    /* KPI Cards - Pastel Colors */
    .kpi-card-green {
        background: #c0f65cff;
        /* Pastel Purple */
        background: linear-gradient(135deg, #557e20ff 0%, #54c414ff 100%);
        color: white;
        border-radius: 16px;
        border: none;
        box-shadow: 0 8px 20px rgba(139, 92, 246, 0.2);
    }

    /* KPI Cards - Pastel Colors */
    .kpi-card-blue {
        background: #c0f65cff;
        /* Pastel Purple */
        background: linear-gradient(135deg, #236b68ff 0%, #1d7388ff 100%);
        color: white;
        border-radius: 16px;
        border: none;
        box-shadow: 0 8px 20px rgba(139, 92, 246, 0.2);
    }

    /* KPI Cards - Pastel Colors */
    .kpi-card-purple {
        background: #8b5cf6;
        /* Pastel Purple */
        background: linear-gradient(135deg, #6240caff 0%, #8b5cf6 100%);
        color: white;
        border-radius: 16px;
        border: none;
        box-shadow: 0 8px 20px rgba(139, 92, 246, 0.2);
    }

    .kpi-card-red {
        background: #f43f5e;
        /* Soft Red */
        background: linear-gradient(135deg, #fb7185 0%, #f43f5e 100%);
        color: white;
        border-radius: 16px;
        border: none;
        box-shadow: 0 8px 20px rgba(244, 63, 94, 0.2);
    }

    .kpi-card-orange {
        background: #f97316;
        /* Light Orange */
        background: linear-gradient(135deg, #ff9e37ff 0%, #e29e6dff 100%);
        color: white;
        border-radius: 16px;
        border: none;
        box-shadow: 0 8px 20px rgba(249, 115, 22, 0.2);
    }

    .kpi-metric {
        font-size: 3rem;
        font-weight: 700;
        line-height: 1;
        margin-bottom: 0.5rem;
    }

    .kpi-subtext {
        font-size: 0.9rem;
        opacity: 0.9;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Notification Styled List */
    .notification-item {
        background: #f8fafc;
        /* Subtle Grey */
        border-radius: 8px;
        padding: 1rem;
        display: flex;
        align-items: flex-start;
        border-left: 2px solid transparent;
        /* Default */
        margin-bottom: 0.75rem;
        transition: all 0.2s;
    }

    .notification-item:hover {
        background: #f1f5f9;
    }

    .notification-border-red {
        border-left-color: #ef4444;
    }

    .notification-border-orange {
        border-left-color: #f59e0b;
    }

    .notification-border-blue {
        border-left-color: #3b82f6;
    }

    .welcome-pattern {
        /* ... existing pattern ... */

        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.1'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E");
    }

    /* Charts */
    .chart-container {
        padding: 1.5rem;
        height: 100%;
    }

    .chart-title {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--dark-color);
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Shortcut Grid */
    .shortcut-btn {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        padding: 1.5rem;
        text-align: center;
        height: 100%;
        color: var(--dark-color);
        text-decoration: none;
        border: 1px solid rgba(0, 0, 0, 0.05);
        background: rgba(255, 255, 255, 0.6);
        border-radius: 16px;
        transition: all 0.3s ease;
    }

    .shortcut-btn:hover {
        background: white;
        transform: translateY(-3px);
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.05);
        color: var(--primary-color);
    }

    .shortcut-icon-circle {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        margin-bottom: 0.8rem;
        background: rgba(0, 121, 107, 0.1);
        color: var(--primary-color);
        transition: all 0.3s;
    }

    .shortcut-btn:hover .shortcut-icon-circle {
        background: var(--primary-color);
        color: white;
    }

    /* Utility specific colors */
    .text-teal {
        color: #009688;
    }

    .text-blue {
        color: #2196f3;
    }

    .text-orange {
        color: #ff9800;
    }

    .text-red {
        color: #f44336;
    }

    .text-purple {
        color: #9c27b0;
    }

    .bg-gradient-teal {
        background: linear-gradient(135deg, #48a999 0%, #00796b 100%);
    }

    .bg-gradient-blue {
        background: linear-gradient(135deg, #42a5f5 0%, #1565c0 100%);
    }

    .bg-gradient-orange {
        background: linear-gradient(135deg, #ffcc80 0%, #ef6c00 100%);
    }

    .bg-gradient-purple {
        background: linear-gradient(135deg, #ce93d8 0%, #7b1fa2 100%);
    }

    /* Modal Overrides */
    .modal-content {
        border: none;
        border-radius: 20px;
        box-shadow: 0 25px 50px rgba(0, 0, 0, 0.2);
    }

    .modal-header {
        background: var(--light-bg);
        border-radius: 20px 20px 0 0;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        padding: 1.5rem;
    }

    .table-responsive {
        border-radius: 12px;
        overflow: hidden;
    }

    .table thead th {
        font-size: 0.85rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        background-color: #f8f9fa;
        border-bottom: 2px solid #edf2f7;
        color: #8898aa;
        font-weight: 600;
    }

    /* Timeline Styles */
    .timeline-item {
        position: relative;
        padding-left: 30px;
        border-left: 2px solid #e2e8f0;
        margin-bottom: 25px;
    }

    .timeline-item:last-child {
        margin-bottom: 0;
        border-left-color: transparent;
    }

    .timeline-dot {
        position: absolute;
        left: -6px;
        top: 0;
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--primary-color);
        box-shadow: 0 0 0 4px #fff;
    }

    .timeline-time {
        font-size: 0.75rem;
        color: #94a3b8;
        font-weight: 500;
        margin-bottom: 4px;
    }

    .timeline-content {
        font-size: 0.9rem;
        color: #334155;
    }

    /* Notification Dots */
    .dot {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        display: inline-block;
        margin-right: 8px;
    }

    .dot-warning {
        background-color: #f59e0b;
    }

    .dot-danger {
        background-color: #ef4444;
    }

    .dot-info {
        background-color: #3b82f6;
    }

    .dot-success {
        background-color: #10b981;
    }

    /* Chart Dark Grid Context */
    .chart-dark-wrap {
        background: #0f172a;
        /* Slate 900 */
        border-radius: 16px;
        padding: 20px;
    }
</style>
@endsection

@section('content')

<div class="container-fluid" style="padding: 32px !important;">

    <!-- Welcome Section (Navy Blue Banner) -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="welcome-banner">
                <div class="position-relative z-2">
                    <h2 class="text-dark mb-2" style="font-weight: 700;">Hello, {{ user_data('full_name') }}! 👋</h2>
                    <p class="text-dark mb-0" style="max-width: 600px;">Here's what's happening with your microfinance portfolio today.</p>
                </div>
                <!-- <div class="welcome-pattern"></div> -->
            </div>
        </div>
    </div>

    <!-- Row 1: Clean Minimal KPI Cards -->
    <div class="row g-3 mb-0">
        <!-- Stat 1: Pending Loans -->
        <div class="col-md-2">
            <div class="stat-card-minimal" onclick="showTotalOutstandingModal()" role="button">
                <div class="d-flex align-items-start gap-3">
                    <div class="stat-icon-circle-minimal" style="background-color: rgba(139, 92, 246, 0.1);">
                        <i class="ri-wallet-3-line" style="color: #8b5cf6; font-size: 1.5rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="stat-label-minimal">Pending Loans</div>
                        <div class="stat-value-minimal counter" data-target="{{ $pending_loan_amount ?? 0 }}">{{ number_format($pending_loan_amount ?? 0) }}</div>
                        <div class="stat-change-minimal">
                            <i class="ri-exchange-box-line"></i>
                            <span class="text-muted">{{ $pending_loan_count ?? 0 }} Loans</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stat 2: Current Loans -->
        <div class="col-md-2">
            <div class="stat-card-minimal" onclick="showActiveLoansModal()" role="button">
                <div class="d-flex align-items-start gap-3">
                    <div class="stat-icon-circle-minimal" style="background-color: rgba(139, 92, 246, 0.1);">
                        <i class="ri-calendar-close-line" style="color: #8b5cf6; font-size: 1.5rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="stat-label-minimal">Current Loans</div>
                        <div class="stat-value-minimal counter" data-target="{{ $active_loan_amount ?? 0 }}">{{ number_format($active_loan_amount ?? 0) }}</div>
                        <div class="stat-change-minimal text-warning">
                            <i class="ri-alert-line"></i>
                            <span class="text-muted">{{ $active_loan_count ?? 0 }} Loans</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stat-card-minimal" onclick="showPenaltyBalanceModal()" role="button">
                <div class="d-flex align-items-start gap-3">
                    <div class="stat-icon-circle-minimal" style="background-color: rgba(244, 63, 94, 0.1);">
                        <i class="ri-user-3-line" style="color: #f43f5e; font-size: 1.5rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="stat-label-minimal">Customers</div>
                        <div class="stat-value-minimal counter" data-target="{{ $customers_count ?? 0 }}">{{ number_format($customers_count ?? 0) }}</div>
                        <div class="stat-change-minimal">
                            <i class="ri-group-line"></i>
                            <span class="text-muted">Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stat 3: Settled Loans -->
        <!-- <div class="col-md-2">
            <div class="stat-card-minimal" onclick="showPenaltyBalanceModal()" role="button">
                <div class="d-flex align-items-start gap-3">
                    <div class="stat-icon-circle-minimal" style="background-color: rgba(139, 92, 246, 0.1);">
                        <i class="ri-scales-3-line" style="color: #8b5cf6; font-size: 1.5rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="stat-label-minimal">Settled Loans</div>
                        <div class="stat-value-minimal counter" data-target="{{ $penalty_balance ?? 164332 }}">0</div>
                        <div class="stat-change-minimal">
                            <i class="ri-scales-3-line"></i>
                            <span class="text-muted">12 Loans</span>
                        </div>
                    </div>
                </div>
            </div>
        </div> -->

        <!-- Stat 4: Portfolio -->
        <div class="col-md-2">
            <div class="stat-card-minimal" onclick="showPenaltyBalanceModal()" role="button">
                <div class="d-flex align-items-start gap-3">
                    <div class="stat-icon-circle-minimal" style="background-color: rgba(244, 63, 94, 0.1);">
                        <i class="ri-briefcase-line" style="color: #f43f5e; font-size: 1.5rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="stat-label-minimal">Gross Loan Portfolio (GLP)</div>
                        <div class="stat-value-minimal counter" data-target="{{ $gross_loan_capital ?? 0 }}">{{ number_format($gross_loan_capital ?? 0) }}</div>
                        <!-- <div class="stat-change-minimal">
                            <i class="ri-line-chart-line"></i>
                            <span class="text-muted">Total Value</span>
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-2">
            <div class="stat-card-minimal" onclick="showPenaltyBalanceModal()" role="button">
                <div class="d-flex align-items-start gap-3">
                    <div class="stat-icon-circle-minimal" style="background-color: rgba(249, 115, 22, 0.1);">
                        <i class="ri-funds-line" style="color: #f97316; font-size: 1.5rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="stat-label-minimal">Cheque Payments</div>
                        <div class="stat-value-minimal counter" data-target="{{ $cheque_payments_value ?? 0 }}">{{ number_format($cheque_payments_value ?? 0) }}</div>
                        <div class="stat-change-minimal">
                            <i class="ri-money-dollar-circle-line"></i>
                            <span class="text-muted">This Month</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stat-card-minimal" onclick="showPenaltyBalanceModal()" role="button">
                <div class="d-flex align-items-start gap-3">
                    <div class="stat-icon-circle-minimal" style="background-color: rgba(34, 197, 94, 0.1);">
                        <i class="ri-line-chart-line" style="color: #22c55e; font-size: 1.5rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="stat-label-minimal">Penalty Balance</div>
                        <div class="stat-value-minimal counter" data-target="{{ $total_panalty_balance ?? 0 }}">{{ number_format($total_panalty_balance ?? 0) }}</div>
                        <div class="stat-change-minimal">
                            <i class="ri-arrow-up-line"></i>
                            <span class="text-muted">Trending Up</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Stat 5: Customers -->


    </div>


    <div class="row g-4 mb-4 mt-0 second-row">
        <!-- Large Interactive Chart Card -->
        <div class="col-md-6">
            <div class="stat-card-chart">
                <!-- Chart Header -->
                <div class="chart-header">
                    <div>
                        <h6 class="chart-title mb-1" id="chartTitle">Total Arrears</h6>
                        <div class="chart-main-value" id="chartMainValue">
                            <span class="counter" data-target="{{ $weekly_not_paid ?? 590000 }}">$590,000</span>
                        </div>
                        <div class="chart-change text-success" id="chartChange">
                            <i class="ri-arrow-up-line"></i> +2.67% <span class="text-muted ms-1">vs. last period</span>
                        </div>
                    </div>
                    <div class="chart-date text-muted small" id="chartDate">
                        Jan 18, 2025<br>
                        <span class="fw-bold text-dark" id="chartDateValue">$4,582</span> <span class="text-muted">/ month</span>
                    </div>
                </div>

                <!-- Chart Area -->
                <div class="chart-area">
                    <canvas id="interactiveChart" style="height: 180px;"></canvas>
                </div>

                <!-- Tabs Section -->
                <div class="chart-tabs">
                    <div class="chart-tab active" data-tab="arrears" onclick="switchChartTab('arrears')">
                        <div class="tab-icon" style="background-color: rgba(139, 92, 246, 0.1);">
                            <i class="ri-alert-line" style="color: #8b5cf6;"></i>
                        </div>
                        <div class="tab-content">
                            <div class="tab-value counter" data-target="2884">2,884</div>
                            <div class="tab-label">Total Arrears</div>
                        </div>
                    </div>

                    <div class="chart-tab" data-tab="outstanding" onclick="switchChartTab('outstanding')">
                        <div class="tab-icon" style="background-color: rgba(34, 197, 94, 0.1);">
                            <i class="ri-scales-3-line" style="color: #22c55e;"></i>
                        </div>
                        <div class="tab-content">
                            <div class="tab-value counter" data-target="1432">1,432</div>
                            <div class="tab-label">Total Outstanding</div>
                        </div>
                    </div>

                    <div class="chart-tab" data-tab="due" onclick="switchChartTab('due')">
                        <div class="tab-icon" style="background-color: rgba(249, 115, 22, 0.1);">
                            <i class="ri-wallet-3-line" style="color: #f97316;"></i>
                        </div>
                        <div class="tab-content">
                            <div class="tab-value counter" data-target="562">562</div>
                            <div class="tab-label">Due Outstanding</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Today's Collection Progress Card -->
        <div class="col-md-3">
            <div class="collection-progress-card">
                <div class="collection-card-header">
                    <h6 class="collection-card-title">Today's Collection Progress</h6>
                    <button class="collection-menu-btn">⋯</button>
                </div>

                <div class="collection-total-label">Total Expected</div>
                <div class="collection-total-value">
                    <span class="counter" data-target="{{ $today_due_total ?? 0 }}">{{ number_format($today_due_total ?? 0) }}</span>
                </div>

                <div class="collection-gauge-container">
                    <canvas id="collectionGaugeChart" data-collected="{{ $today_payments_total ?? 0 }}" data-expected="{{ $today_due_total ?? 0 }}"></canvas>
                    <div class="collection-gauge-center">
                        <div class="collection-collected-amount">Rs. <span class="counter" data-target="{{ $today_payments_total ?? 0 }}">{{ number_format($today_payments_total ?? 0) }}</span></div>
                        <div class="collection-collected-label">Collected Today</div>
                    </div>
                </div>

                <!-- Collection Officers List -->
                <div class="collection-officers-section">
                    <h6 class="officers-section-title">Officers Performance</h6>
                    <div class="officers-list-container">
                        @foreach($collectors_progress as $collector)
                        <div class="officer-item">
                            <div class="officer-info">
                                <span class="officer-name">{{ $collector['collector_name'] }}</span>
                                <span class="officer-amount">Rs. {{ number_format($collector['paid_amount']) }} / {{ number_format($collector['expected_amount']) }}</span>
                            </div>
                            <div class="officer-progress-bar">
                                <div class="officer-progress-fill" style="width: {{ $collector['paid_percentage'] }}%"></div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="stat-card-minimal mb-3" onclick="showTotalOutstandingModal()" role="button">
                <div class="d-flex align-items-start gap-3">
                    <div class="stat-icon-circle-minimal" style="background-color: rgba(139, 92, 246, 0.1);">
                        <i class="ri-wallet-3-line" style="color: #8b5cf6; font-size: 1.5rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="stat-label-minimal">Today Due Total</div>
                        <div class="stat-value-minimal counter" data-target="{{ $today_due_total ?? 0 }}">{{ number_format($today_due_total ?? 0) }}</div>
                        <div class="stat-change-minimal">
                            <i class="ri-exchange-box-line"></i>
                            <span class="text-muted">View Details</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="stat-card-minimal mb-3" onclick="showTotalOutstandingModal()" role="button">
                <div class="d-flex align-items-start gap-3">
                    <div class="stat-icon-circle-minimal" style="background-color: rgba(34, 197, 94, 0.1);">
                        <i class="ri-line-chart-line" style="color: #22c55e; font-size: 1.5rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="stat-label-minimal">Today Due Balance</div>
                        <div class="stat-value-minimal counter" data-target="{{ $today_due_balance ?? 0 }}">{{ number_format($today_due_balance ?? 0) }}</div>
                        <div class="stat-change-minimal">
                            <i class="ri-arrow-up-line"></i>
                            <span class="text-muted">Trending Up</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="stat-card-minimal" onclick="showTotalOutstandingModal()" role="button">
                <div class="d-flex align-items-start gap-3">
                    <div class="stat-icon-circle-minimal" style="background-color: rgba(249, 115, 22, 0.1);">
                        <i class="ri-funds-line" style="color: #f97316; font-size: 1.5rem;"></i>
                    </div>
                    <div class="flex-grow-1">
                        <div class="stat-label-minimal">Today Payments Total</div>
                        <div class="stat-value-minimal counter" data-target="{{ $today_payments_total ?? 0 }}">{{ number_format($today_payments_total ?? 0) }}</div>
                        <div class="stat-change-minimal">
                            <i class="ri-money-dollar-circle-line"></i>
                            <span class="text-muted">This Month</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>


    <!-- <div class="row g-4 mb-4 mt-3">
        <div class="col-md-4">
            <div class="stat-card kpi-card-green h-80 ml-4" onclick="showTotalOutstandingModal()" role="button">
                <div class="position-relative z-2">
                    <div class="kpi-subtext mb-2">Current Month Lending</div>
                    <div class="kpi-metric counter" data-target="{{ $total_outstanding ?? 80000 }}">70,000</div>
                    <div class="d-flex align-items-center mt-2">
                        <i class="ri-exchange-box-line me-1"></i>
                        <span class="small opacity-75">View Details</span>
                    </div>
                </div>
                <i class="ri-wallet-3-line stat-icon-bg" style="font-size: 6rem; opacity: 0.1;"></i>
            </div>
        </div>


        <div class="col-md-2">
            <div class="stat-card kpi-card-blue h-80" onclick="showWeeklyNotPaidModal()" role="button">
                <div class="position-relative z-2">
                    <div class="kpi-subtext mb-2">Today Installments</div>
                    <div class="kpi-metric counter" data-target="{{ $weekly_not_paid ?? 590000 }}">0</div>
                    <div class="d-flex align-items-center mt-2">
                        <i class="ri-alert-line me-1"></i>
                        <span class="small opacity-75">Requires Attention</span>
                    </div>
                </div>
                <i class="ri-calendar-close-line stat-icon-bg" style="font-size: 6rem; opacity: 0.1;"></i>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stat-card kpi-card-blue h-80" onclick="showPenaltyBalanceModal()" role="button">
                <div class="position-relative z-2">
                    <div class="kpi-subtext mb-2">Today Colelcted Amount</div>
                    <div class="kpi-metric counter" data-target="{{ $penalty_balance ?? 164332 }}">0</div>
                    <div class="d-flex align-items-center mt-2">
                        <i class="ri-scales-3-line me-1"></i>
                        <span class="small opacity-75">Accumulated</span>
                    </div>
                </div>
                <i class="ri-scales-3-line stat-icon-bg" style="font-size: 6rem; opacity: 0.1;"></i>
            </div>
        </div>

        <div class="col-md-2">
            <div class="stat-card kpi-card-purple h-80" onclick="showPenaltyBalanceModal()" role="button">
                <div class="position-relative z-2">
                    <div class="kpi-subtext mb-2">Penalty Balance</div>
                    <div class="kpi-metric counter" data-target="{{ $penalty_balance ?? 164332 }}">0</div>
                    <div class="d-flex align-items-center mt-2">
                        <i class="ri-scales-3-line me-1"></i>
                        <span class="small opacity-75">Accumulated</span>
                    </div>
                </div>
                <i class="ri-scales-3-line stat-icon-bg" style="font-size: 6rem; opacity: 0.1;"></i>
            </div>
        </div>


        <div class="col-md-2">
            <div class="stat-card kpi-card-purple h-80" onclick="showPenaltyBalanceModal()" role="button">
                <div class="position-relative z-2">
                    <div class="kpi-subtext mb-2">Cheque Payments</div>
                    <div class="kpi-metric counter" data-target="{{ $penalty_balance ?? 164332 }}">0</div>
                    <div class="d-flex align-items-center mt-2">
                        <i class="ri-scales-3-line me-1"></i>
                        <span class="small opacity-75">Accumulated</span>
                    </div>
                </div>
                <i class="ri-scales-3-line stat-icon-bg" style="font-size: 6rem; opacity: 0.1;"></i>
            </div>
        </div>
    </div> -->


    <div class="row g-4 mb-4 mt-3">
        <div class="col-md-6">
            <div class="stat-card-minimal" style="padding: 2rem;">
                <!-- Header -->
                <div class="mb-4 d-flex align-items-center justify-content-between">
                    <h6 class="mb-0" style="font-size: 0.875rem; color: #6b7280; font-weight: 600; text-transform: uppercase; letter-spacing: 0.5px;">Current Week Payments</h6>
                </div>

                <!-- Top Stats Row -->
                <div class="row g-4 mb-4">
                    <!-- Success Rate -->
                    <div class="col-md-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon-circle-minimal" style="background-color: rgba(34, 197, 94, 0.1);">
                                <i class="ri-checkbox-circle-line" style="color: #22c55e; font-size: 1.5rem;"></i>
                            </div>
                            <div>
                                <div style="font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.1rem; font-weight: 500;">Success Rate</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: #111827;">98%</div>
                            </div>
                        </div>
                    </div>

                    <!-- Loans at Risk -->
                    <div class="col-md-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon-circle-minimal" style="background-color: rgba(239, 68, 68, 0.1);">
                                <i class="ri-alert-line" style="color: #ef4444; font-size: 1.5rem;"></i>
                            </div>
                            <div>
                                <div style="font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.1rem; font-weight: 500;">Loans at Risk</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: #111827;">5</div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Value -->
                    <div class="col-md-4">
                        <div class="d-flex align-items-center gap-3">
                            <div class="stat-icon-circle-minimal" style="background-color: rgba(249, 115, 22, 0.1);">
                                <i class="ri-money-dollar-circle-line" style="color: #f97316; font-size: 1.5rem;"></i>
                            </div>
                            <div>
                                <div style="font-size: 0.75rem; color: #9ca3af; margin-bottom: 0.1rem; font-weight: 500;">Total Value</div>
                                <div style="font-size: 1.5rem; font-weight: 700; color: #111827;">$14,746</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Detailed Table -->
                <div class="table-responsive">
                    <table class="table table-borderless align-middle mb-0">
                        <thead>
                            <tr style="border-bottom: 1px solid #f3f4f6;">
                                <th style="font-size: 0.75rem; color: #9ca3af; font-weight: 600; text-transform: uppercase;">Description</th>
                                <th style="font-size: 0.75rem; color: #9ca3af; font-weight: 600; text-transform: uppercase; text-align: right;">Customer Count</th>
                                <th style="font-size: 0.75rem; color: #9ca3af; font-weight: 600; text-transform: uppercase; text-align: right;">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Not Paid -->
                            <tr style="border-bottom: 1px solid #f9fafb;">
                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #ef4444;"></div>
                                        <span style="font-weight: 500; color: #374151;">Not Paid</span>
                                    </div>
                                </td>
                                <td class="py-3" style="text-align: right; font-weight: 600; color: #111827;">14</td>
                                <td class="py-3" style="text-align: right; font-weight: 600; color: #111827;">$2,450.00</td>
                            </tr>
                            <!-- Over Paid -->
                            <tr style="border-bottom: 1px solid #f9fafb;">
                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #22c55e;"></div>
                                        <span style="font-weight: 500; color: #374151;">Over Paid</span>
                                    </div>
                                </td>
                                <td class="py-3" style="text-align: right; font-weight: 600; color: #111827;">8</td>
                                <td class="py-3" style="text-align: right; font-weight: 600; color: #111827;">$680.50</td>
                            </tr>
                            <!-- Under Paid -->
                            <tr style="border-bottom: 1px solid #f9fafb;">
                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #f59e0b;"></div>
                                        <span style="font-weight: 500; color: #374151;">Under Paid</span>
                                    </div>
                                </td>
                                <td class="py-3" style="text-align: right; font-weight: 600; color: #111827;">5</td>
                                <td class="py-3" style="text-align: right; font-weight: 600; color: #111827;">$325.00</td>
                            </tr>
                            <!-- Arrears -->
                            <tr>
                                <td class="py-3">
                                    <div class="d-flex align-items-center gap-2">
                                        <div style="width: 8px; height: 8px; border-radius: 50%; background-color: #6b7280;"></div>
                                        <span style="font-weight: 500; color: #374151;">Arrears</span>
                                    </div>
                                </td>
                                <td class="py-3" style="text-align: right; font-weight: 600; color: #111827;">22</td>
                                <td class="py-3" style="text-align: right; font-weight: 600; color: #111827;">$11,291.15</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Notifications (Right) -->
        <div class="col-lg-6">
            <div class="glass-panel h-100 p-4 bg-white">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="card-title mb-0 text-secondary">Categorized Notifications</h5>
                    <span class="badge bg-soft-info text-info rounded-pill px-3">Live</span>
                </div>

                <div class="d-flex flex-column gap-3">
                    <!-- Notification Item 1 -->
                    <div class="notification-item notification-border-red">
                        <div class="flex-grow-1">
                            <h6 class="m-0 text-dark fw-bold" style="font-size: 0.95rem;">Critical Alert</h6>
                            <p class="m-0 small text-muted mt-1">2 Centers reported collection discrepancies.</p>
                        </div>
                        <small class="text-muted" style="white-space: nowrap;">2m ago</small>
                    </div>

                    <!-- Notification Item 2 -->
                    <div class="notification-item notification-border-orange">
                        <div class="flex-grow-1">
                            <h6 class="m-0 text-dark fw-bold" style="font-size: 0.95rem;">Loan Approval</h6>
                            <p class="m-0 small text-muted mt-1">15 New applications pending verification.</p>
                        </div>
                        <small class="text-muted" style="white-space: nowrap;">1h ago</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- <div class="row mb-4">
        <div class="col-12">
            <div class="glass-panel p-4 bg-white">
                <h5 class="card-title mb-4 text-secondary">Financial Performance</h5>
                <div id="monthly-revenue-chart" class="apex-charts" dir="ltr"></div>
            </div>
        </div>
    </div> -->

    <!-- Row 2: Timeline & Notifications -->
    <div class="row g-4 mb-4 mt-4">
        <!-- Timeline (Left) -->
        <div class="col-lg-12"> <!-- Explicit 6 columns as per user request (2 cols bottom sec?) No, "Two columns; left... right..." usually implies equal or split. Let's do 6/6 for balance or 5/7. User said "Two columns". -->
            <div class="glass-panel h-100 p-4 bg-white">
                <h5 class="card-title mb-4 text-secondary">Today’s Timeline</h5>
                <div class="timeline-box ps-2">
                    <div class="timeline-item">
                        <div class="timeline-dot" style="background: #3b82f6;"></div>
                        <div class="timeline-time">09:00 AM</div>
                        <div class="timeline-content"><strong>Market Open</strong> - Routine check completed.</div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot" style="background: #ef4444;"></div>
                        <div class="timeline-time">10:30 AM</div>
                        <div class="timeline-content"><strong>Payment Alert</strong> - 5 High-value loans overdue.</div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot" style="background: #10b981;"></div>
                        <div class="timeline-time">02:15 PM</div>
                        <div class="timeline-content"><strong>System Sync</strong> - Database backup successful.</div>
                    </div>
                    <div class="timeline-item">
                        <div class="timeline-dot" style="background: #f59e0b;"></div>
                        <div class="timeline-time">04:00 PM</div>
                        <div class="timeline-content"><strong>Meeting</strong> - Branch Manager review.</div>
                    </div>
                </div>
            </div>
        </div>


    </div>

    <!-- Row 3: 3-Series Area Chart (Bottom - Keep existing but ensure light mode container) -->
    <!-- User prompt implied "Bottom Section: Two columns...". 
         Wait, the prompt says "Two columns; left... timeline... right... notifications". It doesn't mention the chart in the bottom section description explicitly in THIS prompt, but previously did.
         However, checking the uploaded image (I cannot see it, but I assume the user wants the chart somewhere or maybe removed?).
         "The bottom half of the screen should be a large, comprehensive Area Chart...". 
         Ah, the previous prompt asked for Chart. This prompt says "Bottom Section: Two columns...".
         Maybe the user wants the chart REMOVED or merged.
         I will keep the chart but maybe it's less prioritized. Or maybe the prompt implies the *View* is Top/Middle/Bottom and that's it.
         I will place the Chart at the very bottom (Row 4) just in case, labeled "Financial Performance".
         Wait, looking at the previous prompt "Bottom half... large Area Chart".
         This prompt "Bottom Section: Two columns...".
         I'll leave the chart at the bottom, it's safer to have more than less.
         
         Update: Ensure Chart Container is NOT dark grid if the whole UI is "Light Mode... airy".
         The prompt says "Aesthetic: Clean, airy...".
         But previous prompt asked for "Dark Grid".
         This prompt does NOT mention Dark Grid.
         I will switch Chart to **Light Mode** to match "Clean, airy".
    -->



    <!-- Modals for Shortcuts/Details (Hidden by default) -->
    @include('layout.partials.dashboard-modals')

</div>

@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/countup.js/2.0.7/countUp.umd.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/vfs_fonts.js"></script>
<script type="text/javascript" charset="utf8" src="https://cdn.datatables.net/responsive/2.2.9/js/dataTables.responsive.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

<script>
    // Theme Colors
    const colors = {
        primary: '#313a46', // Sidebar
        secondary: '#6a5e87', // Purple
        success: '#ea7074', // Salmon
        warning: '#f9a63a', // Orange
        danger: '#f13a3b', // Red
        info: '#ffc184' // Peach
    };

    // Live Clock
    function updateClock() {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        };
        if (document.getElementById('live-datetime-display')) {
            document.getElementById('live-datetime-display').innerText = now.toLocaleDateString('en-US', options);
        }
    }
    setInterval(updateClock, 1000);
    updateClock();

    document.addEventListener("DOMContentLoaded", function() {
        // CountUp Animations
        document.querySelectorAll('.counter').forEach(function(el) {
            const target = parseFloat(el.getAttribute('data-target'));
            if (!isNaN(target)) {
                new countUp.CountUp(el, target, {
                    separator: ',',
                    decimalPlaces: target % 1 !== 0 ? 2 : 0,
                    duration: 2
                }).start();
            }
        });

        // --- APEX CHARTS CONFIG ---

        // 1. Multi-Series Area Chart (High Fidelity)
        const monthlyOptions = {
            chart: {
                type: 'area',
                height: 350,
                toolbar: {
                    show: false
                },
                fontFamily: 'Inter, sans-serif',
                background: 'transparent'
            },
            series: [{
                    name: 'Net Profit',
                    data: [31, 40, 28, 51, 42, 109, 100, 95, 80, 75, 50, 60] // Placeholder or mix with real
                },
                {
                    name: 'Gross Revenue',
                    data: [11, 32, 45, 32, 34, 52, 41, 45, 30, 25, 20, 15] // Placeholder
                },
                {
                    name: 'Projected',
                    data: [45, 50, 55, 60, 65, 70, 75, 80, 85, 90, 95, 100] // Placeholder
                }
            ],
            // Orange, Blue, Teal
            colors: ['#f97316', '#3b82f6', '#14b8a6'],
            fill: {
                type: 'gradient',
                gradient: {
                    shadeIntensity: 1,
                    opacityFrom: 0.6,
                    opacityTo: 0.1,
                    stops: [0, 90, 100]
                }
            },
            dataLabels: {
                enabled: false
            },
            stroke: {
                curve: 'smooth',
                width: 3
            },
            xaxis: {
                categories: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                labels: {
                    style: {
                        colors: '#94a3b8'
                    }
                },
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                }
            },
            yaxis: {
                labels: {
                    style: {
                        colors: '#94a3b8'
                    }
                }
            },
            grid: {
                borderColor: '#e2e8f0', // Light grid
                strokeDashArray: 4,
            },
            theme: {
                mode: 'light' // Light mode
            },
            tooltip: {
                theme: 'light'
            },
            legend: {
                show: false
            } // Custom legend built in HTML
        };

        // Remove old renderer calls if they exist or just overwrite container
        if (document.querySelector("#monthly-revenue-chart")) {
            new ApexCharts(document.querySelector("#monthly-revenue-chart"), monthlyOptions).render();
        }

        // Clean up unused charts code from previous implementation
        // ... (We can leave them or remove)

        // --- INTERACTIVE CHART WITH TABS ---

        // Chart data for different tabs
        const chartData = {
            arrears: {
                title: 'Total Arrears',
                value: '590,000',
                change: '+2.67%',
                changeClass: 'text-success',
                data: [31, 40, 28, 51, 42, 55, 48, 62, 58, 70, 65, 75],
                color: '#8b5cf6'
            },
            outstanding: {
                title: 'Total Outstanding',
                value: '164,332',
                change: '+1.24%',
                changeClass: 'text-success',
                data: [25, 35, 42, 38, 50, 45, 52, 48, 55, 60, 58, 65],
                color: '#22c55e'
            },
            due: {
                title: 'Due Outstanding',
                value: '80,000',
                change: '-0.45%',
                changeClass: 'text-danger',
                data: [45, 38, 50, 42, 48, 55, 50, 58, 52, 60, 55, 62],
                color: '#f97316'
            }
        };

        // Initialize chart
        function initInteractiveChart() {
            const ctx = document.getElementById('interactiveChart');
            if (!ctx) return;

            const initialData = chartData.arrears;

            window.interactiveChart = new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                    datasets: [{
                        label: initialData.title,
                        data: initialData.data,
                        borderColor: initialData.color,
                        backgroundColor: initialData.color + '20',
                        borderWidth: 2,
                        fill: true,
                        tension: 0.4,
                        pointRadius: 0,
                        pointHoverRadius: 6,
                        pointHoverBackgroundColor: initialData.color,
                        pointHoverBorderColor: '#fff',
                        pointHoverBorderWidth: 2
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            mode: 'index',
                            intersect: false,
                            backgroundColor: '#fff',
                            titleColor: '#111827',
                            bodyColor: '#6b7280',
                            borderColor: '#e5e7eb',
                            borderWidth: 1,
                            padding: 12,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return '$' + context.parsed.y.toLocaleString();
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: {
                                display: false
                            },
                            ticks: {
                                color: '#9ca3af',
                                font: {
                                    size: 11
                                }
                            }
                        },
                        y: {
                            grid: {
                                color: '#f3f4f6',
                                drawBorder: false
                            },
                            ticks: {
                                color: '#9ca3af',
                                font: {
                                    size: 11
                                },
                                callback: function(value) {
                                    return '$' + value;
                                }
                            }
                        }
                    },
                    interaction: {
                        mode: 'nearest',
                        axis: 'x',
                        intersect: false
                    }
                }
            });
        }

        // Collection Gauge Chart

        const gaugeCtx = document.getElementById('collectionGaugeChart');
        if (gaugeCtx) {
            const todayCollected = Number(gaugeCtx.dataset.collected || 2731);
            const todayExpected = Number(gaugeCtx.dataset.expected || 10034);

            const remaining = Math.max(todayExpected - todayCollected, 0);

            new Chart(gaugeCtx, {
                type: 'doughnut',
                data: {
                    datasets: [{
                        data: [
                            todayCollected * 0.3,
                            todayCollected * 0.25,
                            todayCollected * 0.2,
                            todayCollected * 0.15,
                            todayCollected * 0.1,
                            remaining
                        ],
                        backgroundColor: ['#8b5cf6', '#c084fc', '#f0abfc', '#fde047', '#bae6fd', '#e5e7eb'],
                        borderWidth: 0,
                        cutout: '75%',
                        circumference: 180,
                        rotation: 270
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            enabled: false
                        }
                    }
                }
            });
        }

        // Initialize chart on page load
        initInteractiveChart();

    });

    // Tab switching function (outside DOMContentLoaded so it's globally accessible)
    function switchChartTab(tab) {
        // Remove active class from all tabs
        document.querySelectorAll('.chart-tab').forEach(t => t.classList.remove('active'));

        // Add active class to clicked tab
        document.querySelector(`.chart-tab[data-tab="${tab}"]`).classList.add('active');

        // Get data for selected tab
        const data = {
            arrears: {
                title: 'Total Arrears',
                value: '$590,000',
                change: '+2.67%',
                changeClass: 'text-success',
                data: [31, 40, 28, 51, 42, 55, 48, 62, 58, 70, 65, 75],
                color: '#8b5cf6'
            },
            outstanding: {
                title: 'Total Outstanding',
                value: '$164,332',
                change: '+1.24%',
                changeClass: 'text-success',
                data: [25, 35, 42, 38, 50, 45, 52, 48, 55, 60, 58, 65],
                color: '#22c55e'
            },
            due: {
                title: 'Due Outstanding',
                value: '$80,000',
                change: '-0.45%',
                changeClass: 'text-danger',
                data: [45, 38, 50, 42, 48, 55, 50, 58, 52, 60, 55, 62],
                color: '#f97316'
            }
        } [tab];

        // Update header
        document.getElementById('chartTitle').textContent = data.title;
        document.getElementById('chartMainValue').innerHTML = `<span>${data.value}</span>`;

        const changeEl = document.getElementById('chartChange');
        changeEl.className = 'chart-change ' + data.changeClass;
        changeEl.innerHTML = `<i class="ri-arrow-${data.changeClass === 'text-success' ? 'up' : 'down'}-line"></i> ${data.change} <span class="text-muted ms-1">vs. last period</span>`;

        // Update chart if it exists
        if (window.interactiveChart) {
            window.interactiveChart.data.datasets[0].data = data.data;
            window.interactiveChart.data.datasets[0].borderColor = data.color;
            window.interactiveChart.data.datasets[0].backgroundColor = data.color + '20';
            window.interactiveChart.data.datasets[0].pointHoverBackgroundColor = data.color;
            window.interactiveChart.update('active');
        }
    }

    // Generic Table Loader
    function loadTableData(modalId, url, tableId, columns) {
        const modal = $(modalId);
        const spinner = modal.find('.spinner-border').parent();
        const content = modal.find('.table-responsive');

        spinner.removeClass('d-none');
        content.addClass('d-none');

        // Destroy existing DT if exists
        if ($.fn.DataTable.isDataTable(tableId)) {
            $(tableId).DataTable().destroy();
        }

        $.get(url, function(response) {
            spinner.addClass('d-none');
            content.removeClass('d-none');

            const data = response.data || [];

            $(tableId).DataTable({
                data: data,
                columns: columns.map(c => ({
                    ...c,
                    className: (c.className || '') + (['capital_amount', 'full_loan_amount', 'total_outstanding', 'this_week_not_paid', 'total_arrears', 'current_week_pending', 'penalty_balance', 'Amount', 'Total_Loan_Amount'].includes(c.data) ? ' text-end' : '')
                })),
                dom: 'Bfrtip',
                buttons: [{
                        extend: 'excel',
                        className: 'btn btn-success btn-sm',
                        text: '<i class="ri-file-excel-2-line"></i> Excel'
                    },
                    {
                        extend: 'pdf',
                        className: 'btn btn-danger btn-sm',
                        text: '<i class="ri-file-pdf-line"></i> PDF'
                    }
                ],
                responsive: true,
                pageLength: 10,
                lengthMenu: [10, 25, 50],
                language: {
                    emptyTable: "No records found"
                }
            });
        }).fail(function() {
            spinner.addClass('d-none');
            content.removeClass('d-none');
            $(tableId).find('tbody').html('<tr><td colspan="' + columns.length + '" class="text-center text-danger">Failed to load data.</td></tr>');
        });
    }

    function showTotalOutstandingModal() {
        $('#totalOutstandingModal').modal('show');
        loadTableData('#totalOutstandingModal', '/total-outstanding-data', '#outstanding_table_modal', [{
                data: 'loan_id',
                title: 'Loan ID'
            },
            {
                data: 'customer_id',
                title: 'Cus ID'
            },
            {
                data: 'customer_name',
                title: 'Name'
            },
            {
                data: 'capital_amount',
                title: 'Capital',
                render: $.fn.dataTable.render.number(',', '.', 2)
            },
            {
                data: 'full_loan_amount',
                title: 'Full Amount',
                render: $.fn.dataTable.render.number(',', '.', 2)
            },
            {
                data: 'total_outstanding',
                title: 'Total Outstanding',
                render: $.fn.dataTable.render.number(',', '.', 2)
            }
        ]);
    }

    function showWeeklyNotPaidModal() {
        $('#weeklyNotPaidModal').modal('show');
        loadTableData('#weeklyNotPaidModal', '/weekly-not-paid-data', '#weekly_not_paid_table_modal', [{
                data: 'loan_id',
                title: 'Loan ID'
            },
            {
                data: 'center_name',
                title: 'Center'
            },
            {
                data: 'customer_id',
                title: 'Cus ID'
            },
            {
                data: 'customer_name',
                title: 'Name'
            },
            {
                data: 'capital_amount',
                title: 'Capital',
                render: $.fn.dataTable.render.number(',', '.', 2)
            },
            {
                data: 'full_loan_amount',
                title: 'Full Amount',
                render: $.fn.dataTable.render.number(',', '.', 2)
            },
            {
                data: 'this_week_not_paid',
                title: 'Unpaid',
                render: $.fn.dataTable.render.number(',', '.', 2),
                className: 'text-danger'
            },
            {
                data: 'total_arrears',
                title: 'Total Arrears',
                render: $.fn.dataTable.render.number(',', '.', 2)
            },
            {
                data: 'not_paid_installment_count',
                title: 'Count',
                className: 'text-center'
            }
        ]);
    }

    function showActiveLoansModal() {
        $('#activeLoansModal').modal('show');
        loadTableData('#activeLoansModal', '/active-loans-data', '#active_loans_table_modal', [{
                data: 'loan_id',
                title: 'Loan ID'
            },
            {
                data: 'customer_id',
                title: 'Cus ID'
            },
            {
                data: 'customer_name',
                title: 'Name'
            },
            {
                data: 'capital_amount',
                title: 'Capital',
                render: $.fn.dataTable.render.number(',', '.', 2)
            },
            {
                data: 'full_loan_amount',
                title: 'Full Amount',
                render: $.fn.dataTable.render.number(',', '.', 2)
            },
            {
                data: 'balance',
                title: 'Balance',
                render: $.fn.dataTable.render.number(',', '.', 2),
                className: 'text-success'
            }
        ]);
    }

    function showCurrentWeekPendingModal() {
        $('#currentWeekPendingModal').modal('show');
        loadTableData('#currentWeekPendingModal', '/current-week-pending-data', '#current_week_pending_table_modal', [{
                data: 'loan_id',
                title: 'Loan ID'
            },
            {
                data: 'center_name',
                title: 'Center'
            },
            {
                data: 'customer_id',
                title: 'Cus ID'
            },
            {
                data: 'customer_name',
                title: 'Name'
            },
            {
                data: 'capital_amount',
                title: 'Capital',
                render: $.fn.dataTable.render.number(',', '.', 2)
            },
            {
                data: 'full_loan_amount',
                title: 'Full Amount',
                render: $.fn.dataTable.render.number(',', '.', 2)
            },
            {
                data: 'current_week_pending',
                title: 'Pending',
                render: $.fn.dataTable.render.number(',', '.', 2),
                className: 'text-primary'
            },
            {
                data: 'total_arrears',
                title: 'Total Arrears',
                render: $.fn.dataTable.render.number(',', '.', 2)
            },
            {
                data: 'not_paid_installment_count',
                title: 'Count',
                className: 'text-center'
            }
        ]);
    }

    function showPenaltyBalanceModal() {
        $('#penaltyBalanceModal').modal('show');
        loadTableData('#penaltyBalanceModal', '/penalty-balance-data', '#penalty_balance_table_modal', [{
                data: 'loan_id',
                title: 'Loan ID'
            },
            {
                data: 'customer_id',
                title: 'Cus ID'
            },
            {
                data: 'customer_name',
                title: 'Name'
            },
            {
                data: 'capital_amount',
                title: 'Capital',
                render: $.fn.dataTable.render.number(',', '.', 2)
            },
            {
                data: 'full_loan_amount',
                title: 'Full Amount',
                render: $.fn.dataTable.render.number(',', '.', 2)
            },
            {
                data: 'total_outstanding',
                title: 'Outstanding',
                render: $.fn.dataTable.render.number(',', '.', 2)
            },
            {
                data: 'penalty_balance',
                title: 'Penalty',
                render: $.fn.dataTable.render.number(',', '.', 2),
                className: 'text-danger'
            }
        ]);
    }

    // Modal Close Fix (Force Close on Click)
    $(document).ready(function() {
        $(document).on('click', '[data-bs-dismiss="modal"]', function() {
            const modal = $(this).closest('.modal');
            modal.modal('hide');
        });
    });

    // Loan Processing Logic (Hidden) - Keeping generic structure
    $('#startLoanProcess').on('click', function() {
        startLoanProcessingRPC();
    });

    function startLoanProcessingRPC() {
        // Replicating original logic
        $.get('/get-loan-ids', function(data) {
            const loanIds = data.loan_ids;
            const total = loanIds.length;
            let index = 0;
            Swal.fire({
                title: 'Processing Loans...',
                html: `<div style="font-size:14px;">Please wait while we process ${total} loans.</div><div style="margin-top:10px;"><span id="swal-count">0/${total}</span></div><div id="swal-progress" style="margin-top:10px; background:#ddd; height:5px; width:100%;"><div id="swal-bar" style="height:5px; width:0%; background:green;"></div></div>`,
                showConfirmButton: false,
                allowOutsideClick: false,
                didOpen: () => {
                    processNextLoan();
                }
            });

            function processNextLoan() {
                if (index >= total) {
                    Swal.fire('Success', 'All loans processed', 'success');
                    return;
                }
                const pct = Math.round((index / total) * 100);
                $('#swal-bar').css('width', pct + '%');
                $.ajax({
                    url: '/loan_log/' + loanIds[index],
                    method: 'GET',
                    success: () => {
                        index++;
                        $('#swal-count').text(`${index}/${total}`);
                        processNextLoan();
                    },
                    error: () => {
                        index++;
                        $('#swal-count').text(`${index}/${total}`);
                        processNextLoan();
                    }
                });
            }
        });
    }
</script>
@endsection