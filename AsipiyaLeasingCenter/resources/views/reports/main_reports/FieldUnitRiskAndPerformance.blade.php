@extends('layout.admin')

@section('head')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<style>
    :root {
        --bg-color: #f0f4f9;
        --card-bg: #ffffff;
        --text-main: #2d3e50;
        --text-muted: #64748b;
        --primary-blue: #3b82f6;
        --accent-purple: #8b5cf6;
        --accent-orange: #f97316;
        --accent-green: #10b981;
        --accent-red: #ef4444;
        --border-radius: 16px;
        --shadow: 0 4px 20px rgba(0, 0, 0, 0.05);
    }

    body {
        background-color: var(--bg-color) !important;
        font-family: 'Inter', sans-serif !important;
        color: var(--text-main);
    }

    .placeholder-text {
        color: var(--text-muted);
        max-width: auto;
        margin: 0 auto;
    }

    /* Dashboard UI Specifics */
    .loan-dashboard {
        background: #f8faff;
        border-radius: 20px;
        padding: 24px;
        box-shadow: inset 0 0 40px rgba(0, 0, 0, 0.02);
    }

    .dashboard-inner-title {
        text-align: center;
        font-family: 'Poppins', sans-serif;
        color: #1e293b;
        font-weight: 700;
        font-size: 1.5rem;
        margin-bottom: 25px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        padding-bottom: 10px;
    }

    .widget-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .dashboard-card {
        background: white;
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.03);
        border: 1px solid rgba(0, 0, 0, 0.02);
    }

    .card-label {
        font-weight: 700;
        font-size: 1.1rem;
        color: #334155;
        margin-bottom: 15px;
    }

    /* Product Grid */
    .product-grid {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-top: 15px;
    }

    .product-block {
        text-align: center;
    }

    .product-value {
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-weight: 700;
        font-size: 1.2rem;
        border-radius: 4px;
        margin-bottom: 8px;
    }

    .product-name {
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        line-height: 1.2;
    }

    .bg-p-gold {
        background: linear-gradient(135deg, #4285f4, #2b6cb0);
    }

    .bg-p-business {
        background: linear-gradient(135deg, #10b981, #059669);
    }

    .bg-p-personal {
        background: linear-gradient(135deg, #22c55e, #16a34a);
    }

    .bg-p-agri {
        background: linear-gradient(135deg, #a3e635, #65a30d);
    }

    /* Performance Metrics */
    .metric-row {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .metric-main-val {
        font-size: 2.2rem;
        font-weight: 800;
        color: #1e293b;
    }

    .chart-container {
        height: 150px;
        width: 100%;
    }

    .chart-container-large {
        height: 250px;
        width: 100%;
    }

    /* Dashboard Footer */
    .dashboard-footer {
        margin-top: 20px;
        background: #f1f5f9;
        border-radius: 12px;
        padding: 12px 20px;
        display: flex;
        align-items: center;
        gap: 20px;
    }

    .footer-total-label {
        font-weight: 700;
        color: #475569;
        font-size: 1.1rem;
    }

    .footer-val {
        font-weight: 700;
        color: #1e293b;
        font-size: 1.1rem;
        padding-left: 15px;
        border-left: 1.5px solid #cbd5e1;
    }

    .footer-tag {
        background: #e2e8f0;
        padding: 2px 8px;
        border-radius: 6px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
    }

    .footer-dot-nav {
        margin-left: auto;
        display: flex;
        gap: 6px;
    }

    .dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #cbd5e1;
    }

    .dot.active {
        background: #94a3b8;
    }

    .dashboard-container {
        padding: 20px;
        max-width: 100%;
        overflow-x: hidden;
        /* Prevent horizontal scroll during animations */
    }

    /* Header Styles */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
        padding-top: 10px;
    }

    .dashboard-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1.75rem;
        color: #1e293b;
        text-transform: uppercase;
        letter-spacing: 1px;
        position: relative;
    }

    .dashboard-title::after {
        content: '';
        position: absolute;
        bottom: -8px;
        left: 0;
        width: 60px;
        height: 4px;
        background: var(--primary-blue);
        border-radius: 2px;
    }

    /* Filter Bar */
    .filter-bar {
        background: white;
        padding: 8px 15px;
        border-radius: 12px;
        box-shadow: var(--shadow);
        display: flex;
        gap: 12px;
        align-items: center;
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-label {
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--text-muted);
        margin-bottom: 0;
    }

    .filter-control {
        border: 1px solid #e2e8f0;
        border-radius: 8px;
        padding: 4px 10px;
        font-size: 0.8rem;
        color: var(--text-main);
        outline: none;
        background-color: #f8fafc;
    }

    .btn-refresh {
        background-color: var(--accent-green);
        color: white;
        border: none;
        width: 32px;
        height: 32px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        transition: all 0.2s;
    }

    .btn-refresh:hover {
        background-color: #059669;
        transform: rotate(90deg);
    }

    /* Tab Navigation */
    .tab-nav {
        display: flex;
        gap: 10px;
        margin-bottom: 25px;
        border-bottom: 1px solid #e2e8f0;
        padding-bottom: 10px;
    }

    .tab-btn {
        padding: 10px 20px;
        border: none;
        background: transparent;
        font-weight: 700;
        font-size: 0.9rem;
        color: var(--text-muted);
        cursor: pointer;
        position: relative;
        transition: all 0.3s ease;
        border-radius: 8px;
    }

    .tab-btn:hover {
        background: rgba(59, 130, 246, 0.05);
        color: var(--primary-blue);
    }

    .tab-btn.active {
        color: var(--primary-blue);
        background: rgba(59, 130, 246, 0.1);
    }

    .tab-btn.active::after {
        content: '';
        position: absolute;
        bottom: -11px;
        left: 0;
        width: 100%;
        height: 3px;
        background: var(--primary-blue);
        border-radius: 2px;
    }

    /* Tab Content Viewport */
    .tab-viewport {
        position: relative;
        width: 100%;
        min-height: 500px;
        overflow: hidden;
    }

    .tab-content-wrapper {
        display: flex;
        width: 400%;
        /* Number of tabs * 100% */
        transition: transform 0.5s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .tab-pane {
        width: calc(100% / 4);
        padding: 10px;
        opacity: 0;
        transition: opacity 0.4s ease;
        visibility: hidden;
    }

    .tab-pane.active {
        opacity: 1;
        visibility: visible;
    }

    /* Risk Scorecard Specific Styles */
    .risk-summary-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 20px;
        margin-bottom: 25px;
    }

    .risk-metric-card {
        background: white;
        border-radius: 12px;
        padding: 0;
        box-shadow: var(--shadow);
        overflow: hidden;
        border: 1px solid #eef2f6;
    }

    .risk-metric-header {
        padding: 10px 15px;
        display: flex;
        align-items: center;
        gap: 10px;
        border-bottom: 1px solid #f1f5f9;
        font-weight: 700;
        font-size: 0.95rem;
    }

    .risk-metric-body {
        padding: 20px 15px;
        text-align: center;
    }

    .risk-metric-value {
        font-size: 1.8rem;
        font-weight: 800;
        color: #1e293b;
        font-family: 'Poppins', sans-serif;
    }

    .risk-metric-footer {
        padding: 8px;
        text-align: center;
        border-top: 1px solid #f1f5f9;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--primary-blue);
        cursor: pointer;
    }

    /* Themes */
    .risk-blue .risk-metric-header {
        color: #312e81;
    }

    .risk-blue .risk-metric-header i {
        color: #4361ee;
        background: #eef2ff;
        padding: 5px;
        border-radius: 6px;
    }

    .risk-green .risk-metric-header {
        color: #064e3b;
    }

    .risk-green .risk-metric-header i {
        color: #059669;
        background: #ecfdf5;
        padding: 5px;
        border-radius: 6px;
    }

    .risk-orange .risk-metric-header {
        color: #7c2d12;
    }

    .risk-orange .risk-metric-header i {
        color: #d97706;
        background: #fff7ed;
        padding: 5px;
        border-radius: 6px;
    }

    /* Performance Table Card */
    .performance-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        box-shadow: var(--shadow);
        border: 1px solid #eef2f6;
    }

    .performance-card-header {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 20px;
        position: relative;
    }

    .performance-card-title {
        font-size: 1.25rem;
        font-weight: 700;
        color: #1e293b;
    }

    .performance-dots {
        position: absolute;
        right: 0;
        display: flex;
        gap: 5px;
    }

    .p-dot {
        width: 6px;
        height: 6px;
        border-radius: 50%;
        background: #e2e8f0;
    }

    .p-dot.active {
        background: #94a3b8;
    }

    /* Table Styles */
    .risk-table-container {
        overflow-x: auto;
        border-radius: 12px;
        border: 1px solid #eef2f6;
    }

    .risk-table {
        width: 100%;
        border-collapse: collapse;
        font-size: 0.9rem;
    }

    .risk-table th {
        background: #f8fafc;
        padding: 15px;
        text-align: left;
        font-weight: 700;
        color: #64748b;
        border-bottom: 2px solid #edeff2;
    }

    .risk-table td {
        padding: 15px;
        font-weight: 600;
        color: #334155;
        border-bottom: 1px solid #f1f5f9;
        vertical-align: middle;
    }

    /* Row Highlights */
    .row-success {
        background-color: #f0fdf4 !important;
    }

    .row-warning {
        background-color: #fffbeb !important;
    }

    .row-info {
        background-color: #f0f9ff !important;
    }

    .row-total {
        background-color: #eff6ff !important;
        border-top: 2px solid #3b82f6 !important;
    }

    /* Cell conditional highlights */
    .val-success {
        background: #22c55e !important;
        color: white !important;
    }

    .val-warning {
        background: #fbbf24 !important;
        color: #78350f !important;
    }

    .val-danger {
        background: #fca5a5 !important;
        color: #7f1d1d !important;
    }

    .val-muted {
        background: #f1f5f9;
        color: #64748b;
        padding: 2px 8px;
        border-radius: 12px;
        font-size: 0.75rem;
    }

    /* Table Specific formatting to match image */
    .risk-table tr td:first-child {
        width: 20%;
    }

    .risk-table th,
    .risk-table td {
        text-align: center;
    }

    .risk-table th:first-child,
    .risk-table td:first-child {
        text-align: left;
    }

    /* Payment Dashboard Specific Styles */
    .payment-dashboard {
        background: #fdfdff;
        border-radius: 20px;
        padding: 24px;
        box-shadow: inset 0 0 40px rgba(0, 0, 0, 0.01);
    }

    .payment-inner-title {
        text-align: center;
        font-family: 'Poppins', sans-serif;
        color: #1e293b;
        font-weight: 700;
        font-size: 1.5rem;
        margin-bottom: 25px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        border-bottom: 3px solid #eef2f6;
        padding-bottom: 12px;
        max-width: 600px;
        margin-left: auto;
        margin-right: auto;
    }

    .payment-stat-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        margin-bottom: 25px;
    }

    .payment-card {
        background: white;
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(100, 116, 139, 0.05);
        border: 1px solid #f1f5f9;
        position: relative;
    }

    .payment-card-header {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 15px;
    }

    .payment-card-title {
        display: flex;
        align-items: center;
        gap: 10px;
        font-weight: 700;
        font-size: 1.1rem;
        color: #3b82f6;
    }

    .payment-card-title i {
        background: rgba(59, 130, 246, 0.1);
        padding: 6px;
        border-radius: 8px;
    }

    .payment-main-val {
        font-size: 2.2rem;
        font-weight: 800;
        color: #1e293b;
        margin-top: 5px;
    }

    .payment-secondary-val {
        font-size: 1.4rem;
        font-weight: 700;
        color: #475569;
    }

    .payment-percentage {
        color: #10b981;
        font-weight: 700;
        font-size: 1.1rem;
        display: flex;
        align-items: center;
        gap: 4px;
    }

    .payment-badge {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 20px;
        padding: 2px 10px;
        font-size: 0.75rem;
        font-weight: 600;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        gap: 5px;
    }

    /* Table Customizations for Payment */
    .payment-table th {
        background-color: #f8fafc;
        color: #475569;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
    }

    .payment-table td {
        border-right: 1px solid #f1f5f9;
        padding: 12px 15px;
    }

    .payment-table td:last-child {
        border-right: none;
    }

    .val-collection-rate {
        font-weight: 800;
        font-size: 1rem;
    }

    .indicator-pill {
        display: flex;
        align-items: center;
        gap: 8px;
        justify-content: flex-end;
    }

    .indicator-icon {
        width: 32px;
        height: 24px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.2rem;
    }

    .bg-indic-red {
        background: #ef4444;
    }

    .bg-indic-orange {
        background: #f59e0b;
    }

    .bg-indic-green {
        background: #10b981;
    }

    .bg-indic-blue {
        background: #3b82f6;
    }

    .chart-box {
        height: 180px;
        width: 100%;
        margin-top: 10px;
    }

    /* Arrears Dashboard Specific Styles */
    .arrears-dashboard {
        background: #fdfdff;
        border-radius: 20px;
        padding: 24px;
        box-shadow: inset 0 0 40px rgba(0, 0, 0, 0.01);
    }

    .arrears-inner-title {
        text-align: center;
        font-family: 'Poppins', sans-serif;
        color: #1e293b;
        font-weight: 700;
        font-size: 1.5rem;
        margin-bottom: 25px;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        border-bottom: 2px solid #e2e8f0;
        padding-bottom: 12px;
        max-width: 500px;
        margin-left: auto;
        margin-right: auto;
    }

    .arrears-grid {
        display: grid;
        grid-template-columns: 1fr 1.2fr;
        gap: 20px;
        margin-bottom: 25px;
    }

    .arrears-card {
        background: white;
        border-radius: 18px;
        padding: 20px;
        box-shadow: 0 10px 30px rgba(100, 116, 139, 0.05);
        border: 1px solid #f1f5f9;
        height: 100%;
    }

    .arrears-card-header {
        margin-bottom: 20px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 10px;
    }

    .arrears-card-title {
        font-weight: 700;
        font-size: 1.2rem;
        color: #1e293b;
        font-family: 'Poppins', sans-serif;
    }

    .arrears-table {
        width: 100%;
        border-collapse: collapse;
    }

    .arrears-table th {
        text-align: left;
        padding: 10px;
        font-size: 0.85rem;
        color: #64748b;
        font-weight: 600;
        border-bottom: 1px solid #f1f5f9;
    }

    .arrears-table td {
        padding: 12px 10px;
        font-size: 0.9rem;
        font-weight: 500;
        color: #334155;
        border-bottom: 1px solid #f8fafc;
    }

    .val-highlight-orange {
        color: #f59e0b;
        font-weight: 700;
    }

    .val-highlight-red {
        color: #ef4444;
        font-weight: 700;
    }

    .custom-legend {
        display: grid;
        grid-template-columns: 1fr;
        gap: 8px;
        margin-top: 15px;
    }

    .legend-item {
        display: flex;
        align-items: center;
        gap: 10px;
        font-size: 0.85rem;
        font-weight: 600;
        color: #475569;
    }

    .legend-color {
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }

    .center-colombo {
        background: #3b82f6;
    }

    .center-kandy {
        background: #2dd4bf;
    }

    .center-galle {
        background: #22c55e;
    }

    .center-kurunegala {
        background: #84cc16;
    }

    .center-negombo {
        background: #eab308;
    }

    .center-matara {
        background: #ef4444;
    }

    .arrears-sub-grid {
        display: grid;
        grid-template-rows: auto auto;
        gap: 20px;
    }
</style>
@endsection

@section('content')
<div class="dashboard-container">
    <!-- Header -->
    <div class="dashboard-header">
        <h1 class="dashboard-title">Field Unit Risk and Performance</h1>

        <div class="filter-bar">
            <div class="filter-group">
                <label class="filter-label">Branch:</label>
                <select class="filter-control">
                    <option>All Branches</option>
                </select>
            </div>
            <div class="filter-group">
                <label class="filter-label">Date Range:</label>
                <input type="date" class="filter-control" value="2026-04-01">
                <span class="text-muted small">-</span>
                <input type="date" class="filter-control" value="2026-04-24">
            </div>
            <button class="btn-refresh"><i class="ri-refresh-line"></i></button>
        </div>
    </div>

    <!-- Tab Navigation -->
    <div class="tab-nav">
        <button class="tab-btn active" onclick="switchTab(0)">Risk Scorecard</button>
        <button class="tab-btn" onclick="switchTab(1)">Loan Book Structure</button>
        <button class="tab-btn" onclick="switchTab(2)">Payment Effectiveness</button>
        <button class="tab-btn" onclick="switchTab(3)">Arrears War Room</button>
    </div>

    <!-- Tab Content Viewport -->
    <div class="tab-viewport">
        <div class="tab-content-wrapper" id="tabWrapper">
            <!-- Tab 1: Risk Scorecard -->
            <div class="tab-pane active" id="pane-0">
                <!-- Summary Grid -->
                <div class="risk-summary-grid">
                    <div class="risk-metric-card risk-blue">
                        <div class="risk-metric-header">
                            <i class="ri-article-line"></i> Total Portfolio
                        </div>
                        <div class="risk-metric-body">
                            <div class="risk-metric-value">Rs. 42.5 M</div>
                        </div>
                        <div class="risk-metric-footer">+ View Details <i class="ri-arrow-right-s-line"></i></div>
                    </div>

                    <div class="risk-metric-card risk-green">
                        <div class="risk-metric-header">
                            <i class="ri-checkbox-circle-line"></i> Actual Collection
                        </div>
                        <div class="risk-metric-body">
                            <div class="risk-metric-value">Rs. 40.0 M</div>
                            <div class="mt-2 flex align-items-center justify-content-center gap-2">
                                <span class="text-success fw-bold"><i class="ri-arrow-right-up-line"></i> 94.2%</span>
                                <span class="val-muted">Collection Ratio</span>
                            </div>
                        </div>
                    </div>

                    <div class="risk-metric-card risk-orange">
                        <div class="risk-metric-header">
                            <i class="ri-money-dollar-circle-line"></i> Interest Collected
                        </div>
                        <div class="risk-metric-body">
                            <div class="risk-metric-value">Rs. 7.8 M</div>
                        </div>
                        <div class="risk-metric-footer">+ View Details <i class="ri-arrow-right-s-line"></i></div>
                    </div>
                </div>

                <!-- Performance Table Section -->
                <div class="performance-card">
                    <div class="performance-card-header">
                        <h2 class="performance-card-title">Field Unit Performance</h2>
                        <div class="performance-dots">
                            <span class="p-dot"></span><span class="p-dot"></span><span class="p-dot active"></span><span class="p-dot"></span><span class="p-dot"></span>
                        </div>
                    </div>

                    <div class="risk-table-container">
                        <table class="risk-table">
                            <thead>
                                <tr>
                                    <th>Center</th>
                                    <th>Loans</th>
                                    <th>Portfolio</th>
                                    <th>Collection Rate</th>
                                    <th>Arrears</th>
                                    <th>PAR%</th>
                                    <th>OFFICER</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr class="row-success">
                                    <td>Colombo 01</td>
                                    <td class="val-success">1,380</td>
                                    <td class="val-success">48.6M</td>
                                    <td class="val-success">94.2%</td>
                                    <td class="val-success">94.2%</td>
                                    <td class="val-success">4.7%</td>
                                    <td class="val-success">Kasun</td>
                                </tr>
                                <tr class="row-warning">
                                    <td>Kandy</td>
                                    <td>1,330</td>
                                    <td>48.6M</td>
                                    <td>90.2%</td>
                                    <td>8.2%</td>
                                    <td>2.3%</td>
                                    <td>Rohan</td>
                                </tr>
                                <tr class="row-success">
                                    <td>Galle</td>
                                    <td>1,230</td>
                                    <td>95.5M</td>
                                    <td>96.2%</td>
                                    <td>5.7%</td>
                                    <td>3.9%</td>
                                    <td>Sunil</td>
                                </tr>
                                <tr>
                                    <td>Kurunegala</td>
                                    <td>1,080</td>
                                    <td>33.8M</td>
                                    <td>92.2%</td>
                                    <td>7.2%</td>
                                    <td>5.0%</td>
                                    <td>Kamal</td>
                                </tr>
                                <tr>
                                    <td>Negombo</td>
                                    <td>990</td>
                                    <td>27.5M</td>
                                    <td>97.3%</td>
                                    <td>6.0%</td>
                                    <td class="val-warning">9.5%</td>
                                    <td>Asela</td>
                                </tr>
                                <tr>
                                    <td>Matara</td>
                                    <td>1,280</td>
                                    <td>23.5M</td>
                                    <td>91.5%</td>
                                    <td>16.0%</td>
                                    <td class="val-danger">9.7%</td>
                                    <td>Ajith</td>
                                </tr>
                                <tr class="row-total">
                                    <td>Total</td>
                                    <td>12,540</td>
                                    <td>245.8M</td>
                                    <td>94.2%</td>
                                    <td>4.2%</td>
                                    <td>4.2%</td>
                                    <td>Total</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Tab 2: Loan Book Structure -->
            <div class="tab-pane" id="pane-1">
                <div class="loan-dashboard">
                    <h2 class="dashboard-inner-title">Field Unit Loan Dashboard</h2>

                    <div class="widget-grid">
                        <!-- Loan Count by Product -->
                        <div class="dashboard-card">
                            <div class="card-label">Loan Count by Product</div>
                            <div class="product-grid">
                                <div class="product-block">
                                    <div class="product-value bg-p-gold">590</div>
                                    <div class="product-name">Gold<br>Loan</div>
                                </div>
                                <div class="product-block">
                                    <div class="product-value bg-p-business">1450</div>
                                    <div class="product-name">Business<br>Loan</div>
                                </div>
                                <div class="product-block">
                                    <div class="product-value bg-p-personal">1100</div>
                                    <div class="product-name">Personal<br>Loan</div>
                                </div>
                                <div class="product-block">
                                    <div class="product-value bg-p-agri">920</div>
                                    <div class="product-name">Agri<br>Loan</div>
                                </div>
                            </div>
                        </div>

                        <!-- Avg Loan Amount & Renewal Ratio Small -->
                        <div class="dashboard-card">
                            <div class="metric-row">
                                <div style="flex: 1;">
                                    <div class="card-label">Avg Loan Amount</div>
                                    <div class="card-label" style="margin-top: 15px;">Renewal Ratio</div>
                                </div>
                                <div style="text-align: right;">
                                    <div class="metric-main-val">94.2%</div>
                                </div>
                            </div>
                            <div class="chart-container" id="renewalSmallChart"></div>
                        </div>

                        <!-- Renewal Ratio Mixed Chart -->
                        <div class="dashboard-card">
                            <div class="card-label" style="text-align: center;">Renewal Ratio</div>
                            <div class="chart-container-large" id="renewalRatioChart"></div>
                        </div>

                        <!-- Loan Growth Trend -->
                        <div class="dashboard-card">
                            <div class="card-label">Loan Growth Trend</div>
                            <div class="chart-container-large" id="loanGrowthChart"></div>
                        </div>
                    </div>

                    <div class="dashboard-footer">
                        <div class="footer-total-label">Total:</div>
                        <div class="footer-val">Rs. 32.5 M</div>
                        <div class="footer-val">
                            <span class="footer-tag">6</span> 420M
                        </div>
                        <div class="footer-val" style="background: #d1fae5; padding: 2px 8px; border-radius: 4px; border: 1px solid #10b981; font-size: 0.9rem;">
                            37,157,854
                        </div>
                        <div class="footer-dot-nav">
                            <div class="dot"></div>
                            <div class="dot"></div>
                            <div class="dot"></div>
                            <div class="dot active"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 3: Payment Effectiveness -->
            <div class="tab-pane" id="pane-2">
                <div class="payment-dashboard">
                    <h2 class="payment-inner-title">Field Unit Payment Dashboard</h2>

                    <!-- Summary Stats Card Row -->
                    <div class="payment-stat-grid">
                        <!-- Total Payment Card -->
                        <div class="payment-card">
                            <div class="payment-card-header">
                                <div class="payment-card-title">
                                    <i class="ri-refund-2-line"></i> Total Payment
                                </div>
                                <div class="payment-percentage">
                                    <i class="ri-arrow-up-line"></i> 94.2%
                                    <span class="payment-badge">Collection 56,415</span>
                                </div>
                            </div>
                            <div class="d-flex align-items-baseline gap-3">
                                <div class="payment-main-val">93.1M</div>
                                <div class="payment-secondary-val">Rs. 40.0M</div>
                            </div>
                            <div class="chart-box" id="paymentCenterChart"></div>
                        </div>

                        <!-- Effectiveness Rate Card -->
                        <div class="payment-card">
                            <div class="payment-card-header">
                                <div class="payment-card-title">
                                    <i class="ri-pulse-line"></i> Execution Rate
                                </div>
                                <div class="d-flex align-items-center gap-2">
                                    <div class="payment-badge" style="color: #3b82f6; border-color: #3b82f6;">
                                        <i class="ri-arrow-up-down-line"></i> 2028 (132.25%)
                                    </div>
                                </div>
                            </div>
                            <div class="chart-box" id="executionRateChart"></div>
                        </div>
                    </div>

                    <!-- Performance Table -->
                    <div class="performance-card">
                        <div class="risk-table-container">
                            <table class="risk-table payment-table">
                                <thead>
                                    <tr>
                                        <th>Center</th>
                                        <th>Payments</th>
                                        <th>Expected</th>
                                        <th>Collection Rate</th>
                                        <th>Officer</th>
                                        <th>Collected (Rs)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>Colombo 01</td>
                                        <td>9.6M</td>
                                        <td>8.9M</td>
                                        <td class="val-collection-rate" style="color: #10b981;">95.2%</td>
                                        <td>Rohan</td>
                                        <td>
                                            <div class="indicator-pill">
                                                <div class="indicator-icon bg-indic-red"><i class="ri-menu-2-line"></i></div>
                                                <span class="fw-bold text-danger">10.5M</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Kandy</td>
                                        <td>8.1M</td>
                                        <td>6.9M</td>
                                        <td class="val-collection-rate" style="color: #10b981;">95.2%</td>
                                        <td>Kamal</td>
                                        <td>
                                            <div class="indicator-pill">
                                                <div class="indicator-icon bg-indic-orange"><i class="ri-menu-2-line"></i></div>
                                                <span class="fw-bold" style="color: #f59e0b;">10.8M</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Galle</td>
                                        <td>7.9M</td>
                                        <td>7.9M</td>
                                        <td class="val-collection-rate" style="color: #10b981;">90.2%</td>
                                        <td>Kasun</td>
                                        <td>
                                            <div class="indicator-pill">
                                                <div class="indicator-icon bg-indic-blue"><i class="ri-menu-2-line"></i></div>
                                                <span class="fw-bold text-primary">8.0M</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Kurunegala</td>
                                        <td>6.8M</td>
                                        <td>4.7M</td>
                                        <td class="val-collection-rate" style="color: #f59e0b;">95.7%</td>
                                        <td>Sunil</td>
                                        <td>
                                            <div class="indicator-pill">
                                                <div class="indicator-icon bg-indic-green"><i class="ri-menu-2-line"></i></div>
                                                <span class="fw-bold text-success">4.5M</span>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>Matara</td>
                                        <td>4.5M</td>
                                        <td>4.7M</td>
                                        <td class="val-collection-rate" style="color: #f59e0b;">95.7%</td>
                                        <td>Rohan</td>
                                        <td>
                                            <div class="indicator-pill">
                                                <div class="indicator-icon bg-indic-green"><i class="ri-menu-2-line"></i></div>
                                                <span class="fw-bold text-success">2.5M</span>
                                            </div>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="d-flex justify-content-center mt-3">
                            <div class="performance-dots">
                                <span class="p-dot active"></span><span class="p-dot"></span><span class="p-dot"></span><span class="p-dot"></span><span class="p-dot"></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tab 4: Arrears War Room -->
            <div class="tab-pane" id="pane-3">
                <div class="arrears-dashboard">
                    <h2 class="arrears-inner-title">Field Unit Arrears Dashboard</h2>

                    <div class="arrears-grid">
                        <!-- Left Column: Charts -->
                        <div class="arrears-sub-grid">
                            <!-- Aging Distribution -->
                            <div class="arrears-card">
                                <div class="arrears-card-header">
                                    <div class="arrears-card-title">PAR: Aging Distribution</div>
                                </div>
                                <div id="agingBarChart" style="height: 350px;"></div>
                            </div>

                            <!-- Center Distribution Donut -->
                            <div class="arrears-card">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div id="centerDonutChart" style="width: 50%;"></div>
                                    <div class="custom-legend" style="width: 45%;">
                                        <div class="arrears-card-title mb-3">Center</div>
                                        <div class="legend-item"><span class="legend-color center-colombo"></span> Colombo 01: 41%</div>
                                        <div class="legend-item"><span class="legend-color center-kandy"></span> Kandy: 26.3%</div>
                                        <div class="legend-item"><span class="legend-color center-galle"></span> Galle: 54.8%</div>
                                        <div class="legend-item"><span class="legend-color center-kurunegala"></span> Kurunegala: 31.3%</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column: Tables -->
                        <div class="arrears-sub-grid">
                            <!-- Field Center Distribution Table -->
                            <div class="arrears-card">
                                <div class="arrears-card-header">
                                    <div class="arrears-card-title">Field Center Distribution</div>
                                </div>
                                <table class="arrears-table">
                                    <thead>
                                        <tr>
                                            <th>Center</th>
                                            <th>Rs. 3.6M</th>
                                            <th>PAR30%</th>
                                            <th>PAR90%</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Colombo 01</td>
                                            <td>3.6M</td>
                                            <td class="val-highlight-orange">8.5%</td>
                                            <td class="val-highlight-orange">2.0%</td>
                                        </tr>
                                        <tr>
                                            <td>Kandy</td>
                                            <td>4.2M</td>
                                            <td class="val-highlight-orange">8.0%</td>
                                            <td class="val-highlight-orange">3.2%</td>
                                        </tr>
                                        <tr>
                                            <td>Galle</td>
                                            <td>7.6M</td>
                                            <td class="val-highlight-orange">8.2%</td>
                                            <td class="val-highlight-red">5.8%</td>
                                        </tr>
                                        <tr>
                                            <td>Kurunegala</td>
                                            <td>3.1M</td>
                                            <td class="val-highlight-orange">7.2%</td>
                                            <td class="val-highlight-red">5.8%</td>
                                        </tr>
                                        <tr>
                                            <td>Negombo</td>
                                            <td>1.8M</td>
                                            <td class="val-highlight-orange">12.9%</td>
                                            <td class="val-highlight-red">2.0%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Portfolio Distribution Table -->
                            <div class="arrears-card">
                                <table class="arrears-table">
                                    <thead>
                                        <tr>
                                            <th>Center</th>
                                            <th>Portfolio</th>
                                            <th>Portfolio %</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>Colombo 01</td>
                                            <td>48.6M</td>
                                            <td>20.9%</td>
                                        </tr>
                                        <tr>
                                            <td>Kandy</td>
                                            <td>42.5M</td>
                                            <td>15.9%</td>
                                        </tr>
                                        <tr>
                                            <td>Galle</td>
                                            <td>35.5M</td>
                                            <td>5.9%</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script>
    function switchTab(index) {
        const wrapper = document.getElementById('tabWrapper');
        const buttons = document.querySelectorAll('.tab-btn');
        const panes = document.querySelectorAll('.tab-pane');

        // Update Transform (Slide)
        wrapper.style.transform = `translateX(-${index * (100 / 4)}%)`;

        // Update Button States
        buttons.forEach((btn, idx) => {
            if (idx === index) {
                btn.classList.add('active');
            } else {
                btn.classList.remove('active');
            }
        });

        // Update Pane Opacity (Fade)
        panes.forEach((pane, idx) => {
            if (idx === index) {
                pane.classList.add('active');
            } else {
                pane.classList.remove('active');
            }
        });

        // Initialize charts based on tab index
        if (index === 1) {
            initLoanDashboardCharts();
        } else if (index === 2) {
            initPaymentDashboardCharts();
        } else if (index === 3) {
            initArrearsDashboardCharts();
        }
    }

    function initLoanDashboardCharts() {
        // Renewal Small Chart (Area Chart)
        const renewalSmallOptions = {
            series: [{
                name: 'Performance 1',
                data: [45, 52, 48, 70, 65, 75, 90]
            }, {
                name: 'Performance 2',
                data: [35, 41, 40, 55, 50, 60, 70]
            }],
            chart: {
                type: 'line',
                height: 120,
                sparkline: {
                    enabled: true
                },
                animations: {
                    enabled: true
                }
            },
            colors: ['#10b981', '#f59e0b'],
            stroke: {
                curve: 'smooth',
                width: 2
            },
            markers: {
                size: 4
            },
            tooltip: {
                fixed: {
                    enabled: false
                },
                x: {
                    show: false
                },
                y: {
                    title: {
                        formatter: (s) => s
                    }
                },
                marker: {
                    show: false
                }
            }
        };

        // Renewal Ratio Chart (Mixed Bar + Line)
        const renewalRatioOptions = {
            series: [{
                name: 'Ratio',
                type: 'column',
                data: [35, 38, 42, 45, 40, 38, 45]
            }, {
                name: 'Trend',
                type: 'line',
                data: [42, 45, 48, 52, 55, 50, 59]
            }],
            chart: {
                height: 220,
                type: 'line',
                toolbar: {
                    show: false
                }
            },
            stroke: {
                width: [0, 3],
                curve: 'smooth'
            },
            colors: ['#3b82f6', '#10b981'],
            dataLabels: {
                enabled: true,
                enabledOnSeries: [1]
            },
            labels: ['Colombo', '01', 'Kandy', 'Galle', 'Kurunegala', 'Anuradhapura', 'Badulla'],
            xaxis: {
                type: 'category'
            },
            yaxis: {
                show: false
            },
            legend: {
                show: false
            },
            grid: {
                borderColor: '#f1f5f9'
            }
        };

        // Loan Growth Chart (Bar Chart)
        const loanGrowthOptions = {
            series: [{
                name: 'Growth',
                data: [25, 32, 45, 35, 60, 48, 52]
            }],
            chart: {
                type: 'bar',
                height: 220,
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    columnWidth: '60%',
                    distributed: true
                }
            },
            dataLabels: {
                enabled: false
            },
            colors: ['#6366f1', '#10b981', '#3b82f6', '#f59e0b', '#10b981', '#f59e0b', '#ef4444'],
            xaxis: {
                categories: ['Colombo', '01', 'Kandy', 'Galle', 'Kurunegala', 'Anuradhapura', 'Badulla'],
                labels: {
                    style: {
                        fontSize: '10px'
                    }
                }
            },
            yaxis: {
                show: false
            },
            legend: {
                show: false
            },
            grid: {
                borderColor: '#f1f5f9'
            }
        };

        // Render Charts
        document.getElementById('renewalSmallChart').innerHTML = '';
        document.getElementById('renewalRatioChart').innerHTML = '';
        document.getElementById('loanGrowthChart').innerHTML = '';

        new ApexCharts(document.querySelector("#renewalSmallChart"), renewalSmallOptions).render();
        new ApexCharts(document.querySelector("#renewalRatioChart"), renewalRatioOptions).render();
        new ApexCharts(document.querySelector("#loanGrowthChart"), loanGrowthOptions).render();
    }

    function initArrearsDashboardCharts() {
        // Aging Bar Chart (Horizontal)
        const agingOptions = {
            series: [{
                data: [96.6, 81.1, 70.9, 68.5, 45.5, 21.5]
            }],
            chart: {
                type: 'bar',
                height: 350,
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: true,
                    distributed: true,
                    barHeight: '60%',
                }
            },
            colors: ['#3b82f6', '#2dd4bf', '#22c55e', '#a3e635', '#eab308', '#ef4444'],
            dataLabels: {
                enabled: true,
                formatter: function(val) {
                    return val + "M";
                },
                style: {
                    fontSize: '14px',
                    fontWeight: 800,
                    colors: ['#1e293b']
                },
                offsetX: 40
            },
            xaxis: {
                categories: ['Colombo 01', 'Kandy', 'Galle', 'Kurunegala', 'Negombo', 'Matara'],
                labels: {
                    show: false
                },
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                }
            },
            grid: {
                show: false
            },
            legend: {
                show: false
            }
        };

        // Center Distribution Donut Chart
        const centerDonutOptions = {
            series: [41, 33, 7, 3, 4],
            chart: {
                type: 'donut',
                height: 250,
            },
            labels: ['Colombo 01', 'Kandy', 'Galle', 'Kurunegala', 'Negombo'],
            colors: ['#3b82f6', '#22c55e', '#84cc16', '#eab308', '#ef4444'],
            dataLabels: {
                enabled: true,
                formatter: function(val) {
                    return Math.round(val) + "%";
                }
            },
            legend: {
                show: false
            },
            stroke: {
                width: 2,
                colors: ['#fff']
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '65%',
                        labels: {
                            show: false
                        }
                    }
                }
            }
        };

        // Render Arrears Charts
        document.getElementById('agingBarChart').innerHTML = '';
        document.getElementById('centerDonutChart').innerHTML = '';

        new ApexCharts(document.querySelector("#agingBarChart"), agingOptions).render();
        new ApexCharts(document.querySelector("#centerDonutChart"), centerDonutOptions).render();
    }

    function initPaymentDashboardCharts() {
        // Collection by Center (Bar Chart)
        const paymentCenterOptions = {
            series: [{
                name: 'Collection',
                data: [44, 55, 41, 67, 22]
            }],
            chart: {
                type: 'bar',
                height: 180,
                toolbar: {
                    show: false
                },
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    columnWidth: '50%',
                    distributed: true
                }
            },
            colors: ['#3b82f6', '#10b981', '#f59e0b', '#ef4444', '#6366f1'],
            tooltip: {
                enabled: true
            }
        };

        // Execution Rate (Line Chart)
        const executionRateOptions = {
            series: [{
                name: 'Expected',
                data: [31, 40, 28, 51, 42, 109, 100]
            }, {
                name: 'Actual',
                data: [11, 32, 45, 32, 34, 52, 41]
            }],
            chart: {
                height: 180,
                type: 'line',
                toolbar: {
                    show: false
                },
                sparkline: {
                    enabled: true
                }
            },
            stroke: {
                width: [2, 2],
                curve: 'smooth'
            },
            colors: ['#3b82f6', '#10b981'],
            markers: {
                size: 4
            }
        };

        // Render Charts
        document.getElementById('paymentCenterChart').innerHTML = '';
        document.getElementById('executionRateChart').innerHTML = '';

        new ApexCharts(document.querySelector("#paymentCenterChart"), paymentCenterOptions).render();
        new ApexCharts(document.querySelector("#executionRateChart"), executionRateOptions).render();
    }

    // Initialize charts on load if the current tab is Loan Book Structure or Payment Effectiveness
    document.addEventListener('DOMContentLoaded', function() {
        const activeTabText = document.querySelector('.tab-btn.active').innerText;
        if (activeTabText.includes('Loan Book Structure')) {
            initLoanDashboardCharts();
        } else if (activeTabText.includes('Payment Effectiveness')) {
            initPaymentDashboardCharts();
        } else if (activeTabText.includes('Arrears War Room')) {
            initArrearsDashboardCharts();
        }
    });
</script>
@endsection