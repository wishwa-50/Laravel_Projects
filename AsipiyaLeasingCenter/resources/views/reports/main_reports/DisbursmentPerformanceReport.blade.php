@extends('layout.admin')

@section('head')
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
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

    .dashboard-container {
        padding: 20px;
        max-width: 100%;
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
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 4px;
        background: linear-gradient(90deg, transparent, var(--primary-blue), transparent);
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

    /* Summary Cards */
    .summary-row {
        display: grid;
        grid-template-columns: repeat(3, 1fr) 2fr;
        gap: 20px;
        margin-bottom: 25px;
    }

    .metric-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 18px;
        box-shadow: var(--shadow);
        display: flex;
        flex-direction: column;
        justify-content: space-between;
        position: relative;
        overflow: hidden;
        border-left: 5px solid transparent;
        transition: transform 0.2s ease;
    }

    .metric-card:hover {
        transform: translateY(-3px);
    }

    .metric-header {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 15px;
    }

    .metric-icon-box {
        width: 42px;
        height: 42px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
    }

    .blue-theme {
        border-left-color: var(--primary-blue);
    }

    .blue-theme .metric-icon-box {
        background: #e0f2fe;
        color: #0369a1;
    }

    .green-theme {
        border-left-color: var(--accent-green);
    }

    .green-theme .metric-icon-box {
        background: #dcfce7;
        color: #15803d;
    }

    .orange-theme {
        border-left-color: var(--accent-orange);
    }

    .orange-theme .metric-icon-box {
        background: #ffedd5;
        color: #c2410c;
    }

    .metric-title {
        font-size: 0.85rem;
        font-weight: 700;
        color: var(--text-muted);
    }

    .metric-value {
        font-size: 1.6rem;
        font-weight: 800;
        margin: 5px 0;
    }

    .metric-action {
        display: flex;
        align-items: center;
        gap: 5px;
        font-size: 0.85rem;
        font-weight: 600;
        color: var(--primary-blue);
        cursor: pointer;
        justify-content: center;
        margin-top: 10px;
    }

    /* Combined KPI Section */
    .combined-kpi-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 18px;
        box-shadow: var(--shadow);
        display: grid;
        grid-template-columns: 1fr 1fr 1fr;
        gap: 15px;
    }

    .kpi-stat-group {
        display: flex;
        flex-direction: column;
        justify-content: center;
        border-right: 1px solid #f1f5f9;
        padding-right: 10px;
    }

    .kpi-stat-group:last-child {
        border-right: none;
        padding-right: 0;
    }

    .kpi-main {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 12px;
    }

    .kpi-main i {
        font-size: 1.8rem;
    }

    .kpi-main-val {
        font-size: 1.3rem;
        font-weight: 800;
    }

    .kpi-main-label {
        font-size: 0.7rem;
        font-weight: 700;
        color: var(--text-muted);
    }

    .kpi-sub {
        display: flex;
        flex-direction: column;
        gap: 2px;
    }

    .kpi-sub-item {
        font-size: 0.8rem;
        font-weight: 800;
    }

    .kpi-sub-label {
        font-size: 0.7rem;
        font-weight: 500;
        color: var(--text-muted);
        margin-left: 5px;
    }

    /* Charts Section */
    .charts-row {
        display: grid;
        grid-template-columns: 1.5fr 1fr 1fr;
        gap: 20px;
        margin-bottom: 25px;
    }

    .panel-card {
        background: white;
        border-radius: var(--border-radius);
        padding: 20px;
        box-shadow: var(--shadow);
    }

    .panel-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 15px;
        border-bottom: 1px solid #f1f5f9;
        padding-bottom: 10px;
    }

    .panel-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #334155;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    /* Bottom Row Section */
    .bottom-row {
        display: grid;
        grid-template-columns: 1fr 1.5fr 1fr;
        gap: 20px;
    }

    /* Table Styles */
    .table-container {
        overflow-x: auto;
    }

    .modern-table {
        width: 100%;
        border-collapse: separate;
        border-spacing: 0 5px;
    }

    .modern-table th {
        background: #f8fafc;
        padding: 10px;
        font-size: 0.7rem;
        font-weight: 800;
        color: #64748b;
        text-transform: uppercase;
        border-bottom: 2px solid #edeff2;
    }

    .modern-table td {
        background: white;
        padding: 12px 10px;
        font-size: 0.8rem;
        font-weight: 600;
        border-bottom: 1px solid #f1f5f9;
    }

    .modern-table tr:hover td {
        background: #fdfdfd;
    }

    .pagination-dots {
        display: flex;
        justify-content: center;
        gap: 5px;
        margin-top: 15px;
    }

    .dot {
        width: 8px;
        height: 8px;
        border-radius: 50%;
        background: #e2e8f0;
        cursor: pointer;
    }

    .dot.active {
        background: var(--primary-blue);
        width: 20px;
        border-radius: 10px;
    }

    /* Analytics Overlays */
    .avg-disb-box {
        text-align: center;
        padding: 10px;
        background: #f8fafc;
        border-radius: 12px;
        margin-top: 10px;
    }

    .avg-val {
        font-size: 1.2rem;
        font-weight: 800;
    }

    .avg-label {
        font-size: 0.7rem;
        color: var(--text-muted);
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="dashboard-container">
    <!-- Header -->
    <div class="dashboard-header">
        <div></div> <!-- Spacer -->
        <h1 class="dashboard-title">Disbursement Analysis</h1>

        <div class="filter-bar">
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
            <div class="filter-group">
                <label class="filter-label">Date Range:</label>
                <input type="date" class="filter-control" value="2026-04-01">
                <span class="text-muted small">-</span>
                <input type="date" class="filter-control" value="2026-04-24">
            </div>
            <button class="btn-refresh"><i class="ri-refresh-line"></i></button>
        </div>
    </div>

    <!-- Summary Row -->
    <div class="summary-row">
        <div class="metric-card blue-theme">
            <div class="metric-header">
                <div class="metric-icon-box"><i class="ri-money-dollar-circle-line"></i></div>
                <span class="metric-title">Total Disbursed Today</span>
            </div>
            <div class="metric-value">Rs. 1.45 M</div>
            <div class="metric-action">+ View Details <i class="ri-arrow-right-s-line"></i></div>
        </div>

        <div class="metric-card green-theme">
            <div class="metric-header">
                <div class="metric-icon-box"><i class="ri-calendar-check-line"></i></div>
                <span class="metric-title">Total Disbursed This Week</span>
            </div>
            <div class="metric-value">Rs. 8.7 M</div>
            <div class="metric-action">+ View Details <i class="ri-arrow-right-s-line"></i></div>
        </div>

        <div class="metric-card orange-theme">
            <div class="metric-header">
                <div class="metric-icon-box"><i class="ri-bank-card-line"></i></div>
                <span class="metric-title">Total Disbursed This Month</span>
            </div>
            <div class="metric-value">Rs. 38.6 M</div>
            <div class="text-success small fw-bold mt-2">
                <i class="ri-arrow-right-up-line"></i> 5.8% <span class="text-muted">vs Last Month</span>
            </div>
        </div>

        <div class="combined-kpi-card">
            <div class="kpi-stat-group">
                <div class="kpi-main">
                    <i class="ri-hand-heart-line text-primary"></i>
                    <div>
                        <div class="kpi-main-val">1,750</div>
                        <div class="kpi-main-label">New Loans</div>
                    </div>
                </div>
                <div class="kpi-sub">
                    <div class="kpi-sub-item text-primary">765 <span class="kpi-sub-label">New Loans</span></div>
                </div>
            </div>
            <div class="kpi-stat-group">
                <div class="kpi-main">
                    <i class="ri-shake-hands-line text-purple"></i>
                    <div>
                        <div class="kpi-main-val">38.6 M</div>
                        <div class="kpi-main-label">New AL Loans</div>
                    </div>
                </div>
                <div class="kpi-sub">
                    <div class="kpi-sub-item text-purple">985 <span class="kpi-sub-label">Renewal Loans</span></div>
                </div>
            </div>
            <div class="kpi-stat-group">
                <div class="kpi-main">
                    <div class="d-flex align-items-center gap-2">
                        <i class="ri-time-line text-warning"></i>
                        <div>
                            <div class="kpi-main-val">2.2 Days</div>
                            <div class="kpi-main-label">Avg Days</div>
                        </div>
                    </div>
                </div>
                <div class="kpi-sub">
                    <div class="kpi-sub-item text-warning">3.9 Days <span class="kpi-sub-label">Disbursement</span></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="charts-row">
        <div class="panel-card">
            <div class="panel-header">
                <h6 class="panel-title">Monthly Disbursement Trend</h6>
                <div class="text-muted small">Rs. (M)</div>
            </div>
            <div id="monthlyTrendChart" style="height: 250px;"></div>
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <h6 class="panel-title">Disbursement by Product</h6>
                <div class="text-muted small">Rs. (M)</div>
            </div>
            <div id="productChart" style="height: 250px;"></div>
        </div>

        <div class="panel-card">
            <div class="panel-header">
                <h6 class="panel-title">Disbursement by Branch/Center</h6>
                <div class="text-muted small">Rs. (M)</div>
            </div>
            <div id="branchScaleChart" style="height: 250px;"></div>
        </div>
    </div>

    <!-- Bottom Row -->
    <div class="bottom-row">
        <!-- New vs Renewal -->
        <div class="panel-card d-flex flex-column">
            <div class="panel-header border-0 pb-0">
                <h6 class="panel-title">New vs Renewal Loans</h6>
            </div>
            <div class="flex-grow-1 p-2">
                <div class="row align-items-center g-0">
                    <div class="col-6 position-relative">
                        <div id="typeDonutChart" style="height: 180px;"></div>
                    </div>
                    <div class="col-6 text-center">
                        <div id="speedRadialChart" style="height: 130px; margin-bottom: -15px;"></div>
                        <div class="avg-label mb-0">Average</div>
                        <div class="h5 mb-0 fw-bold">2.7 Days</div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-2 px-2">
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-purple" style="width:12px; height:12px; border-radius:3px;"></div>
                        <div>
                            <div class="h6 mb-0 fw-bold">765</div>
                            <div class="small text-muted fw-bold">New</div>
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <div class="bg-orange" style="width:12px; height:12px; border-radius:3px;"></div>
                        <div>
                            <div class="h6 mb-0 fw-bold">985</div>
                            <div class="small text-muted fw-bold">Renewal Loans</div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top small fw-bold">
                    <div class="d-flex align-items-center gap-1">
                        <i class="ri-key-line text-warning"></i> Approval <span class="text-muted">Rs. 2</span>
                    </div>
                    <div class="h6 mb-0 fw-bold">2 Days</div>
                    <div class="d-flex align-items-center gap-1">
                        <i class="ri-checkbox-circle-line text-primary"></i> Disbursement
                    </div>
                </div>
            </div>
            <div class="panel-footer d-flex justify-content-end align-items-center gap-2 mt-auto pt-2 border-top">
                <span class="text-muted small">Previous</span>
                <button class="btn btn-sm btn-light border p-0 px-1"><i class="ri-arrow-left-s-line"></i></button>
                <span class="fw-bold small">1</span>
                <button class="btn btn-sm btn-light border p-0 px-1"><i class="ri-arrow-right-s-line"></i></button>
            </div>
        </div>

        <!-- Recent Table -->
        <div class="panel-card d-flex flex-column">
            <div class="panel-header">
                <h6 class="panel-title">Recent Loan Disbursements</h6>
            </div>
            <div class="table-container flex-grow-1">
                <table class="modern-table">
                    <thead>
                        <tr>
                            <th>Date</th>
                            <th>Loan No</th>
                            <th>Product</th>
                            <th>Amount (Rs)</th>
                            <th>Officer</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>24-Apr-2026</td>
                            <td>LN-0001756</td>
                            <td>Business Loan</td>
                            <td>75,000</td>
                            <td>Nimal</td>
                        </tr>
                        <tr>
                            <td>24-Apr-2026</td>
                            <td>LN-0001755</td>
                            <td>Gold Loan</td>
                            <td>23,000</td>
                            <td>Kamal</td>
                        </tr>
                        <tr>
                            <td>23-Apr-2026</td>
                            <td>LN-0001754</td>
                            <td>Personal Loan</td>
                            <td>36,000</td>
                            <td>Sunil</td>
                        </tr>
                        <tr>
                            <td>23-Apr-2026</td>
                            <td>LN-0001753</td>
                            <td>Agri Loan</td>
                            <td>50,000</td>
                            <td>Kasun</td>
                        </tr>
                        <tr>
                            <td>23-Apr-2026</td>
                            <td>LN-0001752</td>
                            <td>Gold Loan</td>
                            <td>38,000</td>
                            <td>Kamal</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="panel-footer d-flex justify-content-end align-items-center gap-2 mt-auto pt-2 border-top">
                <span class="text-muted small">Previous</span>
                <button class="btn btn-sm btn-light border p-0 px-1"><i class="ri-arrow-left-s-line"></i></button>
                <span class="fw-bold small">1</span>
                <button class="btn btn-sm btn-light border p-0 px-1"><i class="ri-arrow-right-s-line"></i></button>
            </div>
        </div>

        <!-- Right Branch Comparison -->
        <div class="panel-card d-flex flex-column">
            <div class="panel-header">
                <h6 class="panel-title">Disbursement by Branch/Center</h6>
                <div class="text-muted small">Rs. (M)</div>
            </div>
            <div class="flex-grow-1">
                <div id="branchRankingChart" style="height: 250px;"></div>
            </div>
            <div class="panel-footer d-flex justify-content-end align-items-center gap-2 mt-auto pt-2 border-top">
                <span class="text-muted small">Previous</span>
                <button class="btn btn-sm btn-light border p-0 px-1"><i class="ri-arrow-left-s-line"></i></button>
                <span class="fw-bold small">1</span>
                <button class="btn btn-sm btn-light border p-0 px-1"><i class="ri-arrow-right-s-line"></i></button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Colors from the design
        const colors = {
            blue: '#3b82f6',
            green: '#10b981',
            orange: '#f97316',
            purple: '#8b5cf6',
            red: '#ef4444',
            yellow: '#eab308',
            gray: '#94a3b8'
        };

        // --- 1. Monthly Trend Chart ---
        var trendOptions = {
            series: [{
                name: 'Disbursement',
                type: 'column',
                data: [3.0, 3.2, 3.1, 3.4, 3.5, 3.6, 3.4, 3.5, 3.8]
            }, {
                name: 'Growth',
                type: 'line',
                data: [2.9, 3.1, 3.0, 3.3, 3.4, 3.5, 3.4, 3.3, 3.7]
            }],
            chart: {
                height: 250,
                type: 'line',
                toolbar: {
                    show: false
                },
                sparkline: {
                    enabled: false
                }
            },
            stroke: {
                width: [0, 3],
                curve: 'smooth'
            },
            colors: [colors.blue, colors.green],
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    columnWidth: '45%'
                }
            },
            labels: ['May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec', 'Jan'],
            legend: {
                show: false
            },
            grid: {
                borderColor: '#f1f5f9',
                strokeDashArray: 4
            },
            xaxis: {
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                }
            }
        };
        new ApexCharts(document.querySelector("#monthlyTrendChart"), trendOptions).render();

        // --- 2. Product Bar Chart ---
        var productOptions = {
            series: [{
                name: 'Amount',
                data: [10.9, 8.6, 7.2, 6.1, 5.8, 5.2]
            }],
            chart: {
                type: 'bar',
                height: 250,
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    distributed: true,
                    borderRadius: 6,
                    columnWidth: '50%'
                }
            },
            colors: [colors.orange, colors.red, colors.purple, colors.blue, colors.green, colors.yellow],
            xaxis: {
                categories: ['BL', 'GL', 'PL', 'AL', 'EL', 'HL'],
                axisBorder: {
                    show: false
                },
                axisTicks: {
                    show: false
                }
            },
            legend: {
                show: false
            },
            grid: {
                borderColor: '#f1f5f9'
            }
        };
        new ApexCharts(document.querySelector("#productChart"), productOptions).render();

        // --- 3. Branch Scale (Bar) ---
        var branchScaleOptions = {
            series: [{
                name: 'Volume',
                data: [3.8, 6.5, 2.3, 3.4, 2.9, 3.5]
            }],
            chart: {
                type: 'bar',
                height: 250,
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    distributed: true,
                    borderRadius: 6,
                    columnWidth: '50%'
                }
            },
            colors: ['#7dd3fc', '#4ade80', '#fbbf24', '#f87171', '#818cf8', '#fb7185'],
            xaxis: {
                categories: ['C01', 'C02', 'C03', 'C04', 'C05', 'C06'],
                axisBorder: {
                    show: false
                }
            },
            legend: {
                show: false
            },
            grid: {
                borderColor: '#f1f5f9'
            }
        };
        new ApexCharts(document.querySelector("#branchScaleChart"), branchScaleOptions).render();

        // --- 4. Donut Chart ---
        var donutOptions = {
            series: [765, 985],
            chart: {
                type: 'donut',
                height: 160
            },
            labels: ['New', 'Renewal'],
            colors: [colors.purple, colors.orange],
            legend: {
                show: false
            },
            dataLabels: {
                enabled: false
            },
            plotOptions: {
                pie: {
                    donut: {
                        size: '75%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'Total',
                                fontSize: '12px',
                                fontWeight: 600,
                                formatter: () => '1750'
                            }
                        }
                    }
                }
            }
        };
        new ApexCharts(document.querySelector("#typeDonutChart"), donutOptions).render();

        // --- 5. Radial Gauge ---
        var radialOptions = {
            series: [72],
            chart: {
                height: 180,
                type: 'radialBar',
                offsetY: -10
            },
            plotOptions: {
                radialBar: {
                    startAngle: -135,
                    endAngle: 135,
                    hollow: {
                        size: '60%'
                    },
                    track: {
                        background: '#e2e8f0',
                        strokeWidth: '97%'
                    },
                    dataLabels: {
                        name: {
                            show: false
                        },
                        value: {
                            offsetY: 5,
                            fontSize: '18px',
                            fontWeight: 800,
                            formatter: () => 'Rs. 22,057'
                        }
                    }
                }
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'dark',
                    type: 'horizontal',
                    shadeIntensity: 0.5,
                    gradientToColors: [colors.blue],
                    inverseColors: true,
                    opacityFrom: 1,
                    opacityTo: 1,
                    stops: [0, 100]
                }
            },
            stroke: {
                lineCap: 'round'
            }
        };
        new ApexCharts(document.querySelector("#speedRadialChart"), radialOptions).render();

        // --- 6. Branch Ranking ---
        var rankingOptions = {
            series: [{
                name: 'Total',
                data: [8.0, 7.4, 6.2, 5.8, 5.3, 4.5]
            }],
            chart: {
                type: 'bar',
                height: 250,
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    columnWidth: '50%',
                    distributed: true
                }
            },
            colors: [colors.orange, colors.green, colors.blue, colors.yellow, colors.purple, colors.red],
            xaxis: {
                categories: ['Colombo', 'Kandy', 'Galle', 'Kurunegala', 'Jaffna', 'Matara'],
                axisBorder: {
                    show: false
                }
            },
            legend: {
                show: false
            },
            grid: {
                borderColor: '#f1f5f9'
            }
        };
        new ApexCharts(document.querySelector("#branchRankingChart"), rankingOptions).render();
    });
</script>
@endsection