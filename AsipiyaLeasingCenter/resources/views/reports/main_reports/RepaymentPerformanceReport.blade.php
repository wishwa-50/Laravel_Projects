@extends('layout.admin')

@section('head')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
<style>
    :root {
        --bg-color: #f4f7fe;
        --card-bg: #ffffff;
        --text-main: #2d3e50;
        --text-muted: #64748b;
        --primary-blue: #4361ee;
        --accent-green: #06d6a0;
        --accent-indigo: #3f37c9;
        --accent-orange: #f8961e;
        --accent-red: #ef476f;
        --accent-purple: #7209b7;
        --border-radius: 12px;
        --shadow-sm: 0 2px 10px rgba(0, 0, 0, 0.05);
        --shadow-md: 0 4px 20px rgba(0, 0, 0, 0.08);
    }

    body {
        background-color: var(--bg-color) !important;
        font-family: 'Inter', sans-serif !important;
        color: var(--text-main);
    }

    .dashboard-container {
        padding: 20px;
        max-width: 100%;
    }

    /* Header Styles */
    .dashboard-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 20px;
        background: white;
        padding: 15px 25px;
        border-radius: 15px;
        box-shadow: var(--shadow-sm);
    }

    .dashboard-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1.5rem;
        color: #1e293b;
        letter-spacing: 0.5px;
        margin: 0;
    }

    .filter-section {
        display: flex;
        flex-direction: column;
        gap: 10px;
        align-items: flex-end;
    }

    .filter-row {
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: #475569;
        margin: 0;
    }

    .filter-control {
        border: 1px solid #e2e8f0;
        border-radius: 6px;
        padding: 4px 8px;
        font-size: 0.75rem;
        color: #1e293b;
        background-color: white;
        outline: none;
    }

    .btn-refresh {
        background-color: #10b981;
        color: white;
        border: none;
        width: 28px;
        height: 28px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
    }

    /* Summary Grid */
    .summary-grid {
        display: grid;
        grid-template-columns: repeat(6, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }

    .summary-card {
        background: white;
        padding: 12px 15px;
        border-radius: var(--border-radius);
        box-shadow: var(--shadow-sm);
        border-left: 4px solid var(--primary-blue);
        transition: transform 0.2s;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .summary-card:hover {
        transform: translateY(-3px);
    }

    .card-top {
        display: flex;
        align-items: center;
        gap: 8px;
        margin-bottom: 10px;
    }

    .card-icon {
        width: 30px;
        height: 30px;
        border-radius: 6px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
    }

    .card-title {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--text-muted);
        text-transform: capitalize;
    }

    .card-body {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .card-value {
        font-size: 1.15rem;
        font-weight: 800;
        color: #1e293b;
    }

    .card-footer {
        margin-top: 8px;
        display: flex;
        justify-content: center;
        border-top: 1px solid #f1f5f9;
        padding-top: 5px;
    }

    .card-link {
        font-size: 0.65rem;
        font-weight: 700;
        color: var(--primary-blue);
        text-decoration: none;
        display: flex;
        align-items: center;
        gap: 3px;
    }

    /* Themes */
    .theme-blue {
        border-left-color: var(--primary-blue);
    }

    .theme-blue .card-icon {
        background: #eff6ff;
        color: var(--primary-blue);
    }

    .theme-green {
        border-left-color: var(--accent-green);
    }

    .theme-green .card-icon {
        background: #ecfdf5;
        color: var(--accent-green);
    }

    .theme-indigo {
        border-left-color: var(--accent-indigo);
    }

    .theme-indigo .card-icon {
        background: #eef2ff;
        color: var(--accent-indigo);
    }

    .theme-orange {
        border-left-color: var(--accent-orange);
    }

    .theme-orange .card-icon {
        background: #fff7ed;
        color: var(--accent-orange);
    }

    .theme-red {
        border-left-color: var(--accent-red);
    }

    .theme-red .card-icon {
        background: #fff1f2;
        color: var(--accent-red);
    }

    .theme-purple {
        border-left-color: var(--accent-purple);
    }

    .theme-purple .card-icon {
        background: #f5f3ff;
        color: var(--accent-purple);
    }

    /* Main Content Layout */
    .main-grid {
        display: grid;
        grid-template-columns: 1fr 2fr;
        gap: 20px;
    }

    .left-col {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .right-col {
        display: flex;
        flex-direction: column;
        gap: 20px;
    }

    .panel-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 15px;
        box-shadow: var(--shadow-sm);
    }

    .panel-header {
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 10px;
        margin-bottom: 15px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .panel-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: #334155;
        text-transform: capitalize;
    }

    /* Gauge Specific */
    .gauge-container {
        position: relative;
        height: 200px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }

    .gauge-overlay {
        position: absolute;
        top: 80%;
        left: 50%;
        transform: translate(-50%, -20%);
        text-align: center;
    }

    .gauge-val {
        font-size: 1.5rem;
        font-weight: 800;
    }

    .gauge-label {
        font-size: 0.7rem;
        color: var(--text-muted);
        font-weight: 600;
    }

    /* Breakdown Box */
    .breakdown-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .stat-list {
        display: flex;
        flex-direction: column;
        gap: 12px;
    }

    .stat-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 10px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .stat-item:last-child {
        border-bottom: none;
    }

    .stat-info {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .stat-icon {
        width: 24px;
        height: 24px;
        border-radius: 4px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
    }

    .stat-label {
        font-size: 0.75rem;
        font-weight: 600;
        color: #475569;
    }

    .stat-value {
        font-size: 0.8rem;
        font-weight: 800;
    }

    /* Table Styles */
    .modern-table {
        width: 100%;
        border-collapse: collapse;
    }

    .modern-table th {
        text-align: left;
        padding: 10px;
        font-size: 0.7rem;
        font-weight: 700;
        color: #64748b;
        background: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
    }

    .modern-table td {
        padding: 10px;
        font-size: 0.75rem;
        font-weight: 600;
        border-bottom: 1px solid #f1f5f9;
    }

    .text-success {
        color: #10b981 !important;
    }

    .text-danger {
        color: #ef4444 !important;
    }

    .text-primary {
        color: #3b82f6 !important;
    }

    .pagination {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 5px;
        margin-top: 10px;
    }

    .page-btn {
        padding: 2px 8px;
        border: 1px solid #e2e8f0;
        border-radius: 4px;
        font-size: 0.7rem;
        background: white;
        cursor: pointer;
    }

    .page-btn.active {
        background: var(--primary-blue);
        color: white;
        border-color: var(--primary-blue);
    }

    /* Mini Pie in Breakdown */
    .mini-pie-box {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .payment-type-list {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .payment-type-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding: 8px 12px;
        border-radius: 8px;
        background: #f8fafc;
        border: 1px solid #f1f5f9;
        transition: all 0.2s;
    }

    .payment-type-item:hover {
        background: #f1f5f9;
        transform: translateX(3px);
    }

    .pill {
        display: inline-block;
        padding: 2px 6px;
        border-radius: 4px;
        font-size: 0.6rem;
        font-weight: 700;
        color: white;
    }
</style>
@endsection

@section('content')
<div class="dashboard-container">
    <!-- Header -->
    <div class="dashboard-header">
        <h1 class="dashboard-title">REPAYMENT ANALYSIS</h1>

        <div class="filter-section">
            <div class="filter-row">
                <div class="filter-group">
                    <label class="filter-label">Branch:</label>
                    <select class="filter-control">
                        <option>All Branches</option>
                    </select>
                </div>
                <div class="filter-group">
                    <label class="filter-label">Officer:</label>
                    <select class="filter-control">
                        <option>All Officers</option>
                    </select>
                </div>
            </div>
            <div class="filter-row">
                <div class="filter-group">
                    <label class="filter-label">Date Range:</label>
                    <input type="text" class="filter-control" value="01-Apr-2026" style="width: 100px;">
                    <span class="text-muted small">-</span>
                    <input type="text" class="filter-control" value="24-Apr-2026" style="width: 100px;">
                </div>
                <button class="btn-refresh"><i class="ri-refresh-line"></i></button>
            </div>
        </div>
    </div>

    <!-- Summary Row -->
    <div class="summary-grid">
        <div class="summary-card theme-blue">
            <div class="card-top">
                <div class="card-icon"><i class="ri-file-search-line"></i></div>
                <span class="card-title">Expected Collection</span>
            </div>
            <div class="card-body">
                <div class="card-value">Rs. 42.5 M</div>
            </div>
            <div class="card-footer">
                <a href="#" class="card-link">+ View Details <i class="ri-arrow-right-s-line"></i></a>
            </div>
        </div>

        <div class="summary-card theme-green">
            <div class="card-top">
                <div class="card-icon"><i class="ri-file-list-3-line"></i></div>
                <span class="card-title">Actual Collection</span>
            </div>
            <div class="card-body">
                <div class="card-value">Rs. 40.0 M</div>
                <div class="text-success small fw-bold d-flex align-items-center gap-1">
                    <i class="ri-arrow-right-up-line"></i> 94.2% <span class="bg-light text-dark px-1 rounded-pill" style="font-size: 0.5rem; border: 1px solid #ddd;">Collection Ratio</span>
                </div>
            </div>
            <div class="card-footer">
                <a href="#" class="card-link">+ View Details <i class="ri-arrow-right-s-line"></i></a>
            </div>
        </div>

        <div class="summary-card theme-indigo">
            <div class="card-top">
                <div class="card-icon"><i class="ri-bank-line"></i></div>
                <span class="card-title">Capital Collected</span>
            </div>
            <div class="card-body">
                <div class="card-value">Rs. 30.5 M</div>
            </div>
            <div class="card-footer">
                <a href="#" class="card-link">+ View Details <i class="ri-arrow-right-s-line"></i></a>
            </div>
        </div>

        <div class="summary-card theme-orange">
            <div class="card-top">
                <div class="card-icon"><i class="ri-coins-line"></i></div>
                <span class="card-title">Interest Collected</span>
            </div>
            <div class="card-body">
                <div class="card-value">Rs. 7.8 M</div>
            </div>
            <div class="card-footer">
                <a href="#" class="card-link">+ View Details <i class="ri-arrow-right-s-line"></i></a>
            </div>
        </div>

        <div class="summary-card theme-red">
            <div class="card-top">
                <div class="card-icon"><i class="ri-alarm-warning-line"></i></div>
                <span class="card-title">Penalty Collected</span>
            </div>
            <div class="card-body">
                <div class="card-value">Rs. 1.1 M</div>
            </div>
            <div class="card-footer">
                <a href="#" class="card-link">+ View Details <i class="ri-arrow-right-s-line"></i></a>
            </div>
        </div>

        <div class="summary-card theme-purple">
            <div class="card-top">
                <div class="card-icon"><i class="ri-wallet-3-line"></i></div>
                <span class="card-title">Charges Collected</span>
            </div>
            <div class="card-body">
                <div class="card-value">Rs. 500.1 K</div>
            </div>
            <div class="card-footer">
                <a href="#" class="card-link">+ View Details <i class="ri-arrow-right-s-line"></i></a>
            </div>
        </div>
    </div>

    <!-- Main Grid -->
    <div class="main-grid">
        <!-- Left Column -->
        <div class="left-col">
            <!-- Overall Ratio -->
            <div class="panel-card">
                <div class="panel-header">
                    <h6 class="panel-title">Overall Collection Ratio</h6>
                    <span class="text-success fw-bold" style="font-size: 1.1rem;">94.2%</span>
                </div>
                <div class="gauge-container">
                    <div id="ratioGauge"></div>
                    <div class="gauge-overlay">
                        <div class="gauge-val">Rs. 40.0M</div>
                        <div class="gauge-label">Rs. 40.0M</div>
                    </div>
                </div>
                <div class="text-center mt-2">
                    <span class="text-success fw-bold">+94.2% Collection Ratio</span>
                </div>
            </div>

            <!-- Payment Distribution -->
            <div class="panel-card">
                <div class="panel-header">
                    <h6 class="panel-title">Payment Distribution</h6>
                    <span class="text-muted small">Total Rs. 42.9M</span>
                </div>
                <div id="paymentDonut"></div>
                <div class="mt-3">
                    <div class="d-flex flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-1">
                            <div style="width:10px; height:10px; border-radius:3px; background:#06d6a0;"></div>
                            <span class="small fw-bold">Normal Payments</span>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <div style="width:10px; height:10px; border-radius:3px; background:#f8961e;"></div>
                            <span class="small fw-bold">Under Payments</span>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <div style="width:10px; height:10px; border-radius:3px; background:#4361ee;"></div>
                            <span class="small fw-bold">Over Payments</span>
                        </div>
                        <div class="d-flex align-items-center gap-1">
                            <div style="width:10px; height:10px; border-radius:3px; background:#fb8500;"></div>
                            <span class="small fw-bold">Total $4.2M</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right Column -->
        <div class="right-col">
            <!-- Breakdown -->
            <div class="panel-card">
                <div class="panel-header">
                    <h6 class="panel-title">Repayment Breakdown</h6>
                </div>
                <div class="breakdown-grid">
                    <div class="stat-list">
                        <div class="stat-item">
                            <span class="stat-label">Total: 40.0 M</span>
                            <span class="stat-label text-primary">Expected: 542.5M - 42.5M</span>
                        </div>
                        <div class="stat-item">
                            <div class="stat-info">
                                <i class="ri-checkbox-circle-line text-success"></i>
                                <span class="stat-label">Actual Collected</span>
                            </div>
                            <span class="stat-value">94.2% <span class="text-muted small">94.2%</span></span>
                        </div>
                        <div class="stat-item">
                            <div class="stat-info">
                                <i class="ri-bank-line text-primary"></i>
                                <span class="stat-label">Capital Collected</span>
                            </div>
                            <span class="stat-value">Rs. 30.5 M</span>
                        </div>
                        <div class="stat-item">
                            <div class="stat-info">
                                <i class="ri-copper-coin-line text-orange"></i>
                                <span class="stat-label">Interest Collected</span>
                            </div>
                            <span class="stat-value">Rs. 7.8 M</span>
                        </div>
                        <div class="stat-item">
                            <div class="stat-info">
                                <i class="ri-error-warning-line text-danger"></i>
                                <span class="stat-label">Penalty Collected</span>
                            </div>
                            <span class="stat-value">Rs. 1.1 M</span>
                        </div>
                        <div class="stat-item">
                            <div class="stat-info">
                                <i class="ri-wallet-3-line text-purple"></i>
                                <span class="stat-label">Charges Collected</span>
                            </div>
                            <span class="stat-value">Rs. 500.1 K</span>
                        </div>
                        <div class="stat-item">
                            <div class="stat-info">
                                <i class="ri-safe-2-line text-warning"></i>
                                <span class="stat-label">Savings Amount Collected</span>
                            </div>
                            <span class="stat-value">Rs. 71.2 K</span>
                        </div>
                    </div>

                    <div class="mini-pie-box">
                        <div class="payment-type-list">
                            <div class="payment-type-item">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:20px; height:8px; border-radius:4px; background:#06d6a0;"></div>
                                    <span class="small fw-bold">Normal Payments</span>
                                </div>
                                <span class="small fw-bold">27.4M <span class="text-success">(64%)</span></span>
                            </div>
                            <div class="payment-type-item">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:20px; height:8px; border-radius:4px; background:#f8961e;"></div>
                                    <span class="small fw-bold">Under Payments</span>
                                </div>
                                <span class="small fw-bold">10.7M <span class="text-orange">(25%)</span></span>
                            </div>
                            <div class="payment-type-item">
                                <div class="d-flex align-items-center gap-2">
                                    <div style="width:20px; height:8px; border-radius:4px; background:#4361ee;"></div>
                                    <span class="small fw-bold">Over Payments</span>
                                </div>
                                <span class="small fw-bold">4.7M <span class="text-primary">(11%)</span></span>
                            </div>
                            <div class="payment-type-item" style="background: none;">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="ri-hand-coin-line text-muted"></i>
                                    <span class="small fw-bold">Total Rs.4.2 M</span>
                                </div>
                                <span class="small fw-bold">Rs. 42.9M</span>
                            </div>
                        </div>
                        <div class="d-flex align-items-center gap-3">
                            <div id="miniPie" style="width: 80px; height: 80px;"></div>
                            <div class="small fw-bold text-muted border-start ps-3">
                                <div class="mb-1"><i class="ri-database-2-line text-purple"></i> 3,4,8 <span class="text-purple">260M</span></div>
                                <div class="mb-1"><i class="ri-line-chart-line text-info"></i> R54: <span class="text-info">11.2K (1.3%)</span></div>
                                <div style="font-size: 0.6rem;">27.7/61 &bull; 8 72.9M</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Table -->
            <div class="panel-card">
                <div class="panel-header">
                    <h6 class="panel-title">Recent Repayments</h6>
                </div>
                <div class="table-container">
                    <table class="modern-table">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Loan No.</th>
                                <th>Customer</th>
                                <th>Amount Collected (Rs)</th>
                                <th>Expected Amount (Rs)</th>
                                <th>Mode</th>
                                <th>Officer</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>24-Apr</td>
                                <td>LN-0001738</td>
                                <td>M. Perera</td>
                                <td>Rs. 15,000</td>
                                <td class="text-danger">20,000</td>
                                <td>Cash</td>
                                <td>Kasun</td>
                            </tr>
                            <tr>
                                <td>24-Apr</td>
                                <td>LN-0001737</td>
                                <td>A. Silva</td>
                                <td>Rs. 12,000</td>
                                <td class="text-danger">-3,000</td>
                                <td>Online</td>
                                <td>Sunil</td>
                            </tr>
                            <tr>
                                <td>24-Apr</td>
                                <td>LN-0001736</td>
                                <td>K. Ratnayake</td>
                                <td>Rs. 42,000</td>
                                <td class="text-success">+ 2,000</td>
                                <td>Bank</td>
                                <td>Kamal</td>
                            </tr>
                            <tr>
                                <td>23-Apr</td>
                                <td>LN-0001739</td>
                                <td>G. Pernando</td>
                                <td>Rs. 25,000</td>
                                <td>0.000</td>
                                <td>Cash</td>
                                <td>Kasun</td>
                            </tr>
                            <tr>
                                <td>22-Apr</td>
                                <td>LN-0001734</td>
                                <td>N. Herath</td>
                                <td>Rs. 20,000</td>
                                <td class="text-danger">-2,000</td>
                                <td>Online</td>
                                <td>Sunil</td>
                            </tr>
                            <tr>
                                <td>21-Apr</td>
                                <td>LN-0001733</td>
                                <td>R. Kumara</td>
                                <td>Rs. 72,000</td>
                                <td class="text-success">+ 1,000</td>
                                <td>Cash</td>
                                <td>Kamal</td>
                            </tr>
                            <tr>
                                <td>21-Apr</td>
                                <td>LN-0001732</td>
                                <td>S. Bandara</td>
                                <td>Rs. 11,500</td>
                                <td class="text-danger">-2,000</td>
                                <td>Collection</td>
                                <td>Sunil</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="pagination">
                    <span class="text-muted small">Previous</span>
                    <i class="ri-arrow-left-s-line"></i>
                    <button class="page-btn active">1</button>
                    <i class="ri-arrow-right-s-line"></i>
                    <span class="text-muted small">Next</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const colors = {
            blue: '#4361ee',
            green: '#06d6a0',
            indigo: '#3f37c9',
            orange: '#f8961e',
            red: '#ef476f',
            purple: '#7209b7',
            yellow: '#ffd166'
        };

        // --- 1. Overall Ratio Gauge ---
        var gaugeOptions = {
            series: [94.2],
            chart: {
                type: 'radialBar',
                height: 250,
                offsetY: -20,
                sparkline: {
                    enabled: true
                }
            },
            plotOptions: {
                radialBar: {
                    startAngle: -90,
                    endAngle: 90,
                    track: {
                        background: "#e7e7e7",
                        strokeWidth: '97%',
                        margin: 5,
                    },
                    dataLabels: {
                        name: {
                            show: false
                        },
                        value: {
                            offsetY: -2,
                            fontSize: '22px',
                            fontWeight: '800'
                        }
                    }
                }
            },
            grid: {
                padding: {
                    top: -10
                }
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'light',
                    shadeIntensity: 0.4,
                    inverseColors: false,
                    opacityFrom: 1,
                    opacityTo: 1,
                    stops: [0, 50, 53, 91]
                },
                colors: [colors.green]
            },
            labels: ['Ratio'],
        };
        new ApexCharts(document.querySelector("#ratioGauge"), gaugeOptions).render();

        // --- 2. Payment Distribution Donut ---
        var donutOptions = {
            series: [64, 25, 11],
            chart: {
                type: 'donut',
                height: 200
            },
            labels: ['Normal', 'Under', 'Over'],
            colors: [colors.green, colors.orange, colors.blue],
            dataLabels: {
                enabled: true,
                formatter: function(val) {
                    return val + "%"
                }
            },
            legend: {
                show: false
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '65%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: '64%',
                                fontSize: '18px',
                                fontWeight: 800,
                                formatter: () => 'Rs. 27.4 M'
                            }
                        }
                    }
                }
            }
        };
        new ApexCharts(document.querySelector("#paymentDonut"), donutOptions).render();

        // --- 3. Mini Pie in Breakdown ---
        var miniPieOptions = {
            series: [40, 30, 20, 10],
            chart: {
                type: 'pie',
                width: 80,
                height: 80,
                sparkline: {
                    enabled: true
                }
            },
            colors: [colors.green, colors.orange, colors.blue, colors.indigo],
            stroke: {
                width: 0
            },
            tooltip: {
                enabled: false
            }
        };
        new ApexCharts(document.querySelector("#miniPie"), miniPieOptions).render();
    });
</script>
@endsection