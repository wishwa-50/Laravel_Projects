@extends('layout.admin')

@section('head')
<!-- CSS Dependencies -->
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">

<style>
    :root {
        --primary-blue: #0d6efd;
        --secondary-blue: #0dcaf0;
        --kpi-orange: #f39c12;
        --kpi-red: #e74c3c;
        --kpi-green: #2ecc71;
        --text-dark: #2c3e50;
        --text-muted: #7f8c8d;
        --bg-light: #f4f7f6;
        --card-shadow: 0 4px 6px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.1);
    }

    body {
        font-family: 'Inter', sans-serif;
        background-color: var(--bg-light);
        color: var(--text-dark);
    }

    .dashboard-container {
        padding: 20px;
    }

    .report-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .report-title {
        font-family: 'Poppins', sans-serif;
        font-weight: 700;
        font-size: 1.5rem;
        margin: 0;
        text-transform: uppercase;
        letter-spacing: 1px;
    }

    .report-title span {
        color: var(--kpi-red);
    }

    /* Filter Controls */
    .filter-card {
        background: white;
        border-radius: 8px;
        padding: 10px 15px;
        box-shadow: var(--card-shadow);
        display: flex;
        gap: 15px;
        align-items: center;
    }

    .filter-group {
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .filter-group label {
        font-size: 0.85rem;
        font-weight: 500;
        margin: 0;
        color: var(--text-muted);
    }

    .filter-group select,
    .filter-group input {
        border: 1px solid #dee2e6;
        border-radius: 5px;
        padding: 5px 10px;
        font-size: 0.85rem;
    }

    .btn-refresh {
        background-color: var(--kpi-green);
        color: white;
        border: none;
        padding: 6px 15px;
        border-radius: 5px;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* KPI Cards */
    .kpi-row {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 15px;
        margin-bottom: 20px;
    }

    .kpi-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        box-shadow: var(--card-shadow);
        border-bottom: 4px solid transparent;
        position: relative;
    }

    .kpi-card.glp {
        border-color: var(--primary-blue);
    }

    .kpi-card.par30 {
        border-color: var(--kpi-orange);
    }

    .kpi-card.par90 {
        border-color: var(--kpi-red);
    }

    .kpi-card.arrears {
        border-color: var(--kpi-orange);
    }

    .kpi-card.collection {
        border-color: var(--secondary-blue);
    }

    .kpi-label {
        font-size: 0.75rem;
        font-weight: 700;
        color: var(--primary-blue);
        text-transform: uppercase;
        margin-bottom: 10px;
        display: block;
    }

    .kpi-value-container {
        display: flex;
        align-items: baseline;
        gap: 5px;
    }

    .kpi-currency {
        font-size: 1.1rem;
        font-weight: 600;
        color: var(--text-dark);
    }

    .kpi-value {
        font-size: 1.6rem;
        font-weight: 700;
        color: var(--text-dark);
    }

    .kpi-unit {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-dark);
    }

    .kpi-trend {
        font-size: 0.75rem;
        font-weight: 600;
        margin-top: 5px;
    }

    .kpi-trend.up {
        color: var(--kpi-green);
    }

    .kpi-trend.down {
        color: var(--kpi-red);
    }

    .par-value {
        font-size: 2rem;
        font-weight: 800;
        color: var(--kpi-red);
        display: block;
        margin: 5px 0;
    }

    .par-subtext {
        font-size: 0.9rem;
        font-weight: 600;
        color: var(--text-dark);
    }

    .kpi-icon-float {
        position: absolute;
        top: 15px;
        right: 15px;
        font-size: 1.5rem;
        opacity: 0.8;
    }

    .warning-icon {
        color: #f39c12;
    }

    .critical-icon {
        color: #e74c3c;
    }

    /* Chart Section */
    .chart-row {
        display: grid;
        grid-template-columns: 400px 1fr 1fr;
        gap: 15px;
        margin-bottom: 20px;
    }

    .chart-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        box-shadow: var(--card-shadow);
        height: 400px;
    }

    .chart-header {
        display: flex;
        justify-content: center;
        align-items: center;
        margin-bottom: 15px;
        border-bottom: 1px solid #eee;
        padding-bottom: 10px;
    }

    .chart-title {
        font-size: 0.9rem;
        font-weight: 700;
        color: #333;
    }

    /* Breakdown Row */
    .breakdown-row {
        display: grid;
        grid-template-columns: 1fr 1fr 400px;
        gap: 15px;
        margin-bottom: 20px;
    }

    .table-card {
        background: white;
        border-radius: 12px;
        padding: 15px;
        box-shadow: var(--card-shadow);
    }

    .custom-table {
        width: 100%;
        font-size: 0.85rem;
    }

    .custom-table th {
        background-color: #fff8eb;
        color: #e67e22;
        font-weight: 700;
        padding: 8px;
        border-bottom: 2px solid #fee;
    }

    .custom-table td {
        padding: 10px 8px;
        border-bottom: 1px solid #f9f9f9;
        font-weight: 500;
    }

    .progress-bar-mini {
        width: 40px;
        height: 12px;
        background: #eee;
        display: inline-block;
        margin-left: 5px;
        vertical-align: middle;
        position: relative;
    }

    .progress-fill-mini {
        height: 100%;
        background: var(--kpi-red);
    }

    /* Bottom Row KPIs */
    .bottom-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 15px;
    }

    .bottom-kpi {
        background: white;
        border-radius: 12px;
        padding: 10px 15px;
        box-shadow: var(--card-shadow);
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .bottom-kpi-icon {
        width: 45px;
        height: 45px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .icon-npl {
        background: #fee;
        color: #e74c3c;
    }

    .icon-woff {
        background: #fff8e1;
        color: #ffab00;
    }

    .icon-active {
        background: #e3f2fd;
        color: #1976d2;
    }

    .icon-borrowers {
        background: #e8f5e9;
        color: #388e3c;
    }

    .bottom-kpi-info h6 {
        margin: 0;
        font-size: 0.8rem;
        color: var(--text-muted);
        font-weight: 600;
    }

    .bottom-kpi-info p {
        margin: 0;
        font-size: 1.2rem;
        font-weight: 700;
    }

    .gauge-container {
        position: relative;
        height: 180px;
        display: flex;
        justify-content: center;
    }

    .gauge-info {
        position: absolute;
        bottom: 20px;
        text-align: center;
    }
</style>
@endsection

@section('content')

<div class="dashboard-container">

    <!-- Header -->
    <div class="report-header">
        <h1 class="report-title">Loan Portfolio Overview <span>(Executive Risk Snapshot)</span></h1>

        <form action="{{ route('portfolio_performance.index') }}" method="GET" class="filter-card">
            <div class="filter-group">
                <label>Branch:</label>
                <select name="branch_id">
                    <option value="">All Branches</option>
                    @foreach($branches as $branch)
                    <option value="{{ $branch->id }}" {{ $branchId == $branch->id ? 'selected' : '' }}>{{ $branch->branch_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>Product:</label>
                <select name="product_id">
                    <option value="">All Products</option>
                    @foreach($products as $product)
                    <option value="{{ $product->id }}" {{ $productId == $product->id ? 'selected' : '' }}>{{ $product->product_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="filter-group">
                <label>As At Date:</label>
                <input type="date" name="as_at_date" value="{{ $asAtDate }}">
            </div>
            <button type="submit" class="btn-refresh">
                <i class="ri-refresh-line"></i> Refresh
            </button>
        </form>
    </div>

    <!-- KPI Row -->
    <div class="kpi-row">
        <!-- GLP -->
        <div class="kpi-card glp">
            <span class="kpi-label">Gross Loan Portfolio (GLP)</span>
            <div class="d-flex align-items-center gap-2">
                <i class="ri-stack-line text-primary" style="font-size: 1.5rem;"></i>
                <div class="kpi-value-container">
                    <span class="kpi-currency">Rs.</span>
                    <span class="kpi-value">{{ number_format($glp / 1000000, 1) }}</span>
                    <span class="kpi-unit">M</span>
                </div>
            </div>
            <div class="kpi-trend up">
                <i class="ri-arrow-right-up-line"></i> +8.5% <span class="text-muted">vs Last Month</span>
            </div>
        </div>

        <!-- PAR 30 -->
        <div class="kpi-card par30">
            <span class="kpi-label" style="color: var(--kpi-orange);">PAR 30 %</span>
            <span class="par-value" style="color: var(--kpi-orange);">{{ number_format($par30Percentage, 2) }}%</span>
            <span class="par-subtext">Rs. {{ number_format($par30Amount / 1000000, 1) }} M</span>
            <i class="ri-alert-line kpi-icon-float warning-icon"></i>
        </div>

        <!-- PAR 90 -->
        <div class="kpi-card par90">
            <span class="kpi-label" style="color: var(--kpi-red);">PAR 90 %</span>
            <span class="par-value" style="color: var(--kpi-red);">{{ number_format($par90Percentage, 2) }}%</span>
            <span class="par-subtext">Rs. {{ number_format($par90Amount / 1000000, 1) }} M</span>
            <i class="ri-alarm-warning-line kpi-icon-float critical-icon"></i>
        </div>

        <!-- Arrears -->
        <div class="kpi-card arrears">
            <span class="kpi-label" style="color: var(--kpi-orange);">Arrears Amount</span>
            <div class="kpi-value-container">
                <span class="kpi-currency">Rs.</span>
                <span class="kpi-value">{{ number_format($arrearsAmount / 1000000, 1) }}</span>
                <span class="kpi-unit">M</span>
            </div>
            <p class="text-muted small mt-2 fw-bold">Overdue > 1 Day</p>
            <i class="ri-hand-coin-line kpi-icon-float" style="color: #6a1b9a;"></i>
        </div>

        <!-- Collection Rate -->
        <div class="kpi-card collection">
            <span class="kpi-label" style="color: var(--primary-blue);">Collection Rate (MTD)</span>
            <div class="d-flex align-items-center justify-content-between">
                <span class="kpi-value" style="color: #0d47a1;">{{ number_format($collectionRate, 1) }}%</span>
                <div style="width: 50px; height: 50px;">
                    <i class="ri-pie-chart-line" style="font-size: 2.5rem; color: var(--secondary-blue);"></i>
                </div>
            </div>
            <div class="kpi-trend up" style="color: var(--kpi-green);">
                <i class="ri-arrow-right-up-line"></i> Target: 95%
            </div>
        </div>
    </div>

    <!-- Chart Row -->
    <div class="chart-row">
        <!-- Aging Distribution -->
        <div class="chart-card">
            <div class="chart-header">
                <h6 class="chart-title">PAR Aging Distribution</h6>
            </div>
            <div id="parAgingChart"></div>
        </div>

        <!-- Portfolio Trend -->
        <div class="chart-card">
            <div class="chart-header">
                <h6 class="chart-title">Portfolio Trend (Last 12 Months)</h6>
            </div>
            <div id="portfolioTrendChart"></div>
        </div>

        <!-- Arrears Trend -->
        <div class="chart-card">
            <div class="chart-header">
                <h6 class="chart-title">Arrears Trend (Last 12 Months)</h6>
            </div>
            <div id="arrearsTrendChart"></div>
        </div>
    </div>

    <!-- Breakdown Row -->
    <div class="breakdown-row">
        <!-- Top 20 Centers -->
        <div class="table-card">
            <div class="chart-header">
                <h6 class="chart-title" style="color: #e67e22;">Top 20 Centers by <span style="color: var(--kpi-red);">PAR30 Amount</span></h6>
            </div>
            <table class="custom-table">
                <thead>
                    <tr>
                        <th width="10%">Rank</th>
                        <th>Center</th>
                        <th class="text-end">PAR30 (Rs.M)</th>
                        <th class="text-end">% of GLP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($centerStatsFormatted as $index => $stat)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $stat['center_name'] }}</td>
                        <td class="text-end text-danger fw-bold">{{ number_format($stat['par30'] / 1000000, 1) }}</td>
                        <td class="text-end">
                            <span class="text-danger fw-bold">{{ number_format($stat['perc'], 1) }}%</span>
                            <div class="progress-bar-mini">
                                <div class="progress-fill-mini" style="width: {{ $stat['perc'] }}%"></div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @if($centerStatsFormatted->isEmpty())
                    <tr>
                        <td colspan="4" class="text-center text-muted">No data available</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Top 20 Products -->
        <div class="table-card">
            <div class="chart-header">
                <h6 class="chart-title" style="color: #2c3e50;">Top 20 Products by <span style="color: var(--kpi-red);">PAR30 %</span></h6>
            </div>
            <table class="custom-table">
                <thead>
                    <tr>
                        <th width="10%">Rank</th>
                        <th>Product</th>
                        <th class="text-end">GLP (Rs.M)</th>
                        <th class="text-end">PAR30 %</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($productFinal as $index => $stat)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $stat['product_name'] }}</td>
                        <td class="text-end fw-bold">{{ number_format($stat['glp'] / 1000000, 1) }}</td>
                        <td class="text-end">
                            <span class="text-danger fw-bold">{{ number_format($stat['par30_perc'], 1) }}%</span>
                            <div class="progress-bar-mini">
                                <div class="progress-fill-mini" style="width: {{ $stat['par30_perc'] }}%; background: #f39c12;"></div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @if($productFinal->isEmpty())
                    <tr>
                        <td colspan="4" class="text-center text-muted">No data available</td>
                    </tr>
                    @endif
                </tbody>
            </table>
        </div>

        <!-- Collection Performance -->
        <div class="table-card">
            <div class="chart-header">
                <h6 class="chart-title">Collection Performance (MTD)</h6>
            </div>

            <div class="gauge-container">
                <div id="collectionGaugeMain"></div>
                <div class="gauge-info">
                    <p class="text-muted small fw-bold mb-0">Achieved</p>
                    <h2 class="fw-bold mb-0" style="color: var(--kpi-green);">{{ number_format($collectionRate, 1) }}%</h2>
                    <div style="color: var(--kpi-green); font-size: 1.5rem;"><i class="ri-arrow-right-up-line"></i></div>
                </div>
            </div>

            <div class="row text-center mt-3">
                <div class="col-4">
                    <p class="text-muted small fw-bold mb-0">Expected</p>
                    <h6 class="fw-bold">Rs. {{ number_format($mtdExpected / 1000000, 1) }} M</h6>
                </div>
                <div class="col-4">
                    <p class="text-muted small fw-bold mb-0" style="color: var(--kpi-green);">Collected</p>
                    <h6 class="fw-bold" style="color: var(--kpi-green);">Rs. {{ number_format($mtdCollected / 1000000, 1) }} M</h6>
                </div>
                <div class="col-4">
                    <p class="text-muted small fw-bold mb-0" style="color: var(--kpi-red);">Shortfall</p>
                    <h6 class="fw-bold" style="color: var(--kpi-red);">Rs. {{ number_format(max(0, ($mtdExpected - $mtdCollected)) / 1000000, 1) }} M</h6>
                </div>
            </div>

            <hr>
            <p class="text-center small fw-bold text-muted mb-2">Monthly Collection (Last 6 Months)</p>
            <div id="monthlyCollectionBar" style="height: 100px;"></div>
        </div>
    </div>

    <!-- Bottom Secondary KPIs -->
    <div class="bottom-row">
        <div class="bottom-kpi">
            <div class="bottom-kpi-icon icon-npl"><i class="ri-error-warning-line"></i></div>
            <div class="bottom-kpi-info">
                <h6>NPL Ratio</h6>
                <p>1.85% <span class="small text-danger" style="font-size: 0.8rem;">Rs. 4.5 M</span></p>
            </div>
        </div>
        <div class="bottom-kpi">
            <div class="bottom-kpi-icon icon-woff"><i class="ri-refund-2-line"></i></div>
            <div class="bottom-kpi-info">
                <h6>Write-Off (YTD)</h6>
                <p>Rs. 2.3 M</p>
            </div>
        </div>
        <div class="bottom-kpi">
            <div class="bottom-kpi-icon icon-active"><i class="ri-focus-2-line"></i></div>
            <div class="bottom-kpi-info">
                <h6>Active Loans</h6>
                <p>{{ number_format($activeLoansCount) }}</p>
            </div>
        </div>
        <div class="bottom-kpi">
            <div class="bottom-kpi-icon icon-borrowers"><i class="ri-group-line"></i></div>
            <div class="bottom-kpi-info">
                <h6>Active Borrowers</h6>
                <p>{{ number_format($activeBorrowersCount) }}</p>
            </div>
        </div>
    </div>

</div>

@endsection

@section('script')
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        // 1. PAR Aging Distribution Chart
        const agingBuckets = @json($agingBuckets);
        const agingLabels = Object.keys(agingBuckets);
        const agingData = Object.values(agingBuckets).map(b => b.amount);
        const totalGlp = @json($glp);

        new ApexCharts(document.querySelector("#parAgingChart"), {
            series: agingData,
            chart: {
                type: 'donut',
                height: 320
            },
            labels: agingLabels,
            colors: ['#2ecc71', '#f1c40f', '#e67e22', '#e74c3c', '#c0392b'],
            plotOptions: {
                pie: {
                    donut: {
                        size: '70%',
                        labels: {
                            show: true,
                            name: {
                                show: true,
                                fontSize: '14px',
                                fontWeight: 600,
                                color: '#666',
                                offsetBy: -10
                            },
                            value: {
                                show: true,
                                fontSize: '18px',
                                fontWeight: 800,
                                color: '#333',
                                offsetBy: 10,
                                formatter: function(val) {
                                    return 'Rs. ' + (val / 1000000).toFixed(1) + 'M';
                                }
                            },
                            total: {
                                show: true,
                                label: 'Total Portfolio',
                                color: '#777',
                                formatter: function(w) {
                                    return 'Rs. ' + (totalGlp / 1000000).toFixed(1) + 'M';
                                }
                            }
                        }
                    }
                }
            },
            legend: {
                position: 'bottom',
                horizontalAlign: 'center',
                fontSize: '11px'
            },
            dataLabels: {
                enabled: false
            }
        }).render();

        // 2. Portfolio Trend Chart
        const trendData = @json($trendData);

        new ApexCharts(document.querySelector("#portfolioTrendChart"), {
            series: [{
                    name: 'GLP (Rs. Million)',
                    type: 'column',
                    data: trendData.glp
                },
                {
                    name: 'Growth %',
                    type: 'line',
                    data: trendData.growth
                }
            ],
            chart: {
                height: 320,
                type: 'line',
                toolbar: {
                    show: false
                }
            },
            colors: ['#3b82f6', '#10b981'],
            stroke: {
                width: [0, 3],
                curve: 'smooth'
            },
            plotOptions: {
                bar: {
                    columnWidth: '50%',
                    borderRadius: 4
                }
            },
            xaxis: {
                categories: trendData.labels
            },
            yaxis: [{
                    title: {
                        text: 'Rs. (M)'
                    }
                },
                {
                    opposite: true,
                    title: {
                        text: 'Growth %'
                    },
                    labels: {
                        formatter: (val) => val + '%'
                    }
                }
            ],
            legend: {
                position: 'top'
            }
        }).render();

        // 3. Arrears Trend Chart
        new ApexCharts(document.querySelector("#arrearsTrendChart"), {
            series: [{
                    name: 'PAR30',
                    data: trendData.par30
                },
                {
                    name: 'PAR90',
                    data: trendData.par90
                }
            ],
            chart: {
                type: 'bar',
                height: 320,
                stacked: true,
                toolbar: {
                    show: false
                }
            },
            colors: ['#f39c12', '#e74c3c'],
            plotOptions: {
                bar: {
                    columnWidth: '40%',
                    borderRadius: 4
                }
            },
            xaxis: {
                categories: trendData.labels
            },
            yaxis: {
                title: {
                    text: 'Rs. (M)'
                }
            },
            legend: {
                position: 'top'
            }
        }).render();

        // 4. Collection Gauge
        new ApexCharts(document.querySelector("#collectionGaugeMain"), {
            series: [@json($collectionRate)],
            chart: {
                type: 'radialBar',
                height: 250,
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
                        margin: 5
                    },
                    dataLabels: {
                        name: {
                            show: false
                        },
                        value: {
                            show: false
                        }
                    }
                }
            },
            fill: {
                type: 'gradient',
                gradient: {
                    shade: 'dark',
                    type: 'horizontal',
                    gradientToColors: ['#2ecc71'],
                    stops: [0, 100]
                }
            },
            colors: ['#f1c40f'],
            labels: ['Achieved'],
        }).render();

        // 5. Monthly Collection Bar (Mini)
        new ApexCharts(document.querySelector("#monthlyCollectionBar"), {
            series: [{
                data: [39, 39, 39, 41, 37, 43]
            }],
            chart: {
                type: 'bar',
                height: 80,
                sparkline: {
                    enabled: true
                }
            },
            colors: ['#3b82f6'],
            plotOptions: {
                bar: {
                    columnWidth: '60%',
                    borderRadius: 2
                }
            },
            tooltip: {
                enabled: false
            }
        }).render();

    });
</script>
@endsection