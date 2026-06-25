@extends('layouts.master')
@section('title')
    Dashboard
@endsection
@section('css')
    <!-- jsvectormap css -->
    <link href="{{ URL::asset('build/libs/jsvectormap/css/jsvectormap.min.css') }}" rel="stylesheet" type="text/css" />
     <link rel="stylesheet" href="https://unpkg.com/leaflet@1.7.1/dist/leaflet.css" />

    <!-- gridjs css -->
    <link rel="stylesheet" href="{{ URL::asset('build/libs/gridjs/theme/mermaid.min.css') }}">
    <style>
        body {
            background-color: #F9FAFB !important;
            /* Light Gray */
        }
        #map , #branch-map{
            height: 520px;
            width: 100%;
        }


        /* Lending */
        .bg-lending {
            background-color: #0F766E !important;
            /* Teal-700 */
            color: #ffffff !important;
            border-radius: 0.75rem !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05) !important;
        }

        .bg-lending .card-header {
            font-size: 18px !important;
            background-color: #115E59 !important;
            /* Teal-800 */
            color: #ffffff !important;
        }

        /* Collection */
        .bg-collection {
            background-color: #4F46E5 !important;
            /* Indigo-600 */
            color: #ffffff !important;
            border-radius: 0.75rem !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05) !important;
        }

        .bg-collection .card-header {
            font-size: 18px !important;
            background-color: #4338CA !important;
            /* Indigo-700 */
            color: #ffffff !important;
        }

        /* Balance */
        .bg-balance {
            background-color: #334155 !important;
            /* Slate-700 */
            color: #ffffff !important;
            border-radius: 0.75rem !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05) !important;
        }

        .bg-balance .card-header {
            font-size: 18px !important;
            background-color: #1E293B !important;
            /* Slate-800 */
            color: #ffffff !important;
        }

        /* Customers */
        .bg-customers {
            background-color: #476367 !important;
            /* Emerald-500 */
            color: #ffffff !important;
            border-radius: 0.75rem !important;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05) !important;
        }
        

        .bg-customers .card-header {
            font-size: 18px !important;
            background-color: #476367 !important;
            /* Emerald-600 */
            color: #ffffff !important;
        }

        /* Table Footer */
        table tfoot td {
            font-size: 17px !important;
            font-weight: 600 !important;
            color: #ffffff !important;
        }

        /* Table Hover */
        table tbody tr:hover {
            background-color: rgba(255, 255, 255, 0.05) !important;
        }

        .card {
            margin-bottom: 1rem !important;
        }
    </style>
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Dashboards
        @endslot
        @slot('title')
            Dashboard
        @endslot
    @endcomponent
    @canany(['dashboard-dashboard-dashboard-access'])
        <div class="row">
            <div class="row mb-3 pb-1">
                <div class="col-12">
                    <div class="d-flex align-items-lg-center flex-lg-row flex-column">
                        <div class="flex-grow-1">
                            <h3 id="greeting" class="fs-16 mb-1"></h3>
                            <p class="text-muted mb-0">Here's what's happening with your System today.</p>
                        </div>


                    </div><!-- end card header -->
                </div>
                <!--end col-->
            </div>
        </div>

        <div class="row">
            @can('dashboard-dashboard-dashboard-customers')
                <!-- Customers -->
                <div class="col-12 col-md-5">
                    <div class="card bg-customers text-white">
                        <div class="card-header">No of Customers</div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered text-white customer-table">
                                    <thead>
                                        <tr>
                                            <th>Branch</th>
                                            <th>Total</th>
                                            <th>Active</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan
            {{-- @can('dashboard-dashboard-dashboard-center_map')
                <div class="col-12 col-md-4">
                    <div class="card bg-customers text-white">
                        <div class="card-header">Center Map</div>
                        <div class="card-body">
                            <div class="mb-2" id="map"></div>
                        </div>
                    </div>
                </div>
            @endcan --}}
            
            {{-- @can('dashboard-dashboard-dashboard-lending')
                <!-- Lending -->
                <div class="col-12 col-md-12">
                    <div class="card bg-lending text-white">
                        <div class="card-header">Lending</div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered text-white lending-table">
                                    <thead>
                                        <tr>
                                            <th rowspan="2">Branch</th>
                                            <th colspan="2">Day</th>
                                            <th colspan="2">Week</th>
                                            <th colspan="2">Month</th>
                                            <th colspan="2">Last Month</th>
                                        </tr>
                                        <tr>
                                            <th>No of Loans</th>
                                            <th>Loan Amount</th>
                                            <th>No of Loans</th>
                                            <th>Loan Amount</th>
                                            <th>No of Loans</th>
                                            <th>Loan Amount</th>
                                            <th>No of Loans</th>
                                            <th>Loan Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan

            @can('dashboard-dashboard-dashboard-collection')
                <!-- Collection -->
                <div class="col-12 col-md-6">
                    <div class="card bg-collection text-white">
                        <div class="card-header">Collection</div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered text-white collection-table">
                                    <thead>
                                        <tr>
                                            <th>Branch</th>
                                            <th>Day</th>
                                            <th>Week</th>
                                            <th>Month</th>
                                            <th>Last Month</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                    <tfoot></tfoot>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endcan --}}

            

            @can('dashboard-dashboard-dashboard-cash_bank_balance')
                <!-- Cash & Bank Balance -->
                <div class="col-12 col-md-7">
                    <div class="card bg-balance text-white">
                        <div class="card-header">Cash & Bank Balance</div>
                        <div class="card-body">
                            <table class="table table-bordered text-white cash_bank_balance">
                                <tbody>
                                    <tr>
                                        <th>Cash in Hand</th>
                                        <td><!-- Value here, e.g., Rs. 10,000 --></td>
                                    </tr>
                                    <tr>
                                        <th>Cash in Bank</th>
                                        <td><!-- Value here, e.g., Rs. 50,000 --></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endcan
            @can('dashboard-dashboard-dashboard-branch_map')
                <div class="col-12 col-md-7">
                    <div class="card bg-customers text-white">
                        <div class="card-header">Branch Map</div>
                        <div class="card-body">
                            <div class="mb-2" id="branch-map"></div>
                        </div>
                    </div>
                </div>
            @endcan
        </div>
    @endcanany
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/apexcharts/apexcharts.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/jsvectormap/js/jsvectormap.min.js') }}"></script>
    <script src="{{ URL::asset('build/libs/jsvectormap/maps/world-merc.js') }}"></script>
    <script src="{{ URL::asset('build/libs/swiper/swiper-bundle.min.js') }}"></script>
    <!-- dashboard init -->
    <script src="{{ URL::asset('build/js/pages/dashboard-ecommerce.init.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script src="https://unpkg.com/leaflet@1.7.1/dist/leaflet.js"></script>
    <script>
        $(document).ready(function() {
            const branch_count = document.getElementById('branch_count');
            var locations = [];

            $.ajax({
                url: 'admin/get_centers', // Route URL
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    locations = response;
                    console.log(locations);
                    var map = L.map('map').setView([7.8731, 80.7718],
                        7.5); // Set the initial center and zoom level for Sri Lanka
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                    }).addTo(map);
                    locations.forEach(function(loc) {
                        var markerColor = '#14C9B8';
                        var markerIcon = L.divIcon({
                            className: 'custom-icon',
                            iconSize: [20, 20],
                            iconAnchor: [10, 10],
                            // html: `<div style="background-color: ${markerColor}; color: white; border: 1px solid black; border-radius: 50%; width: 20px; height: 20px; text-align: center; line-height: 20px;">${loc.name}</div>`
                            html: `<div style="background-color: ${markerColor}; color: white; border: 1px solid black; border-radius: 50%; width: 20px; height: 20px; text-align: center; line-height: 20px;"></div>`

                        });

                        var marker = L.marker([loc.lat, loc.lon], {
                            icon: markerIcon
                        }).addTo(map);
                        marker.bindPopup(loc.name + ' | ' + loc.count);
                        // Show location name in a popup on click
                    });
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });

             $.ajax({
                url: 'admin/get_branches', // Route URL
                method: 'GET',
                dataType: 'json',
                success: function(response) {
                    locations = response;
                    console.log(locations);
                    var map = L.map('branch-map').setView([7.8731, 80.7718],
                        7.5); // Set the initial center and zoom level for Sri Lanka
                    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
                    }).addTo(map);
                    locations.forEach(function(loc) {
                        var markerColor = '#D0A701';
                        var markerIcon = L.divIcon({
                            className: 'custom-icon',
                            iconSize: [20, 20],
                            iconAnchor: [10, 10],
                            // html: `<div style="background-color: ${markerColor}; color: white; border: 1px solid black; border-radius: 50%; width: 20px; height: 20px; text-align: center; line-height: 20px;">${loc.name}</div>`
                            html: `<div style="background-color: ${markerColor}; color: white; border: 1px solid black; border-radius: 50%; width: 20px; height: 20px; text-align: center; line-height: 20px;"></div>`

                        });

                        var marker = L.marker([loc.lat, loc.lon], {
                            icon: markerIcon
                        }).addTo(map);
                        marker.bindPopup(loc.name + ' | ' + loc.count);
                        // Show location name in a popup on click
                    });
                },
                error: function(xhr, status, error) {
                    console.error(error);
                }
            });

            $.ajax({
                url: "{{ route('dashboard.get-data-dashboard') }}",
                method: 'POST',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(res) {
                    updateGreeting(res.authUser);
                    let tbody = '';
                    let tfoot = '';
                    let collection_tbody = '';
                    let collection_tfoot = '';
                    let customer_tbody = '';
                    let customer_tfoot = '';

                    // Totals
                    let total = {
                        day: {
                            count: 0,
                            amount: 0
                        },
                        week: {
                            count: 0,
                            amount: 0
                        },
                        month: {
                            count: 0,
                            amount: 0
                        },
                        last_month: {
                            count: 0,
                            amount: 0
                        }
                    };

                    $.each(res.result, function(branch, data) {
                        const getCount = (period) => data[period]?.facility_count ?? 0;
                        const getAmountRaw = (period) => data[period]?.facility_total ?? 0;
                        const getAmount = (period) =>
                            `${getAmountRaw(period).toLocaleString(undefined, { minimumFractionDigits: 2 })}`;

                        // Accumulate totals
                        total.day.count += getCount('day');
                        total.day.amount += getAmountRaw('day');

                        total.week.count += getCount('week');
                        total.week.amount += getAmountRaw('week');

                        total.month.count += getCount('month');
                        total.month.amount += getAmountRaw('month');

                        total.last_month.count += getCount('last_month');
                        total.last_month.amount += getAmountRaw('last_month');

                        tbody += `
                            <tr>
                                <td>${branch}</td>
                                <td>${getCount('day')}</td>
                                <td>${getAmount('day')}</td>
                                <td>${getCount('week')}</td>
                                <td>${getAmount('week')}</td>
                                <td>${getCount('month')}</td>
                                <td>${getAmount('month')}</td>
                                <td>${getCount('last_month')}</td>
                                <td>${getAmount('last_month')}</td>
                            </tr>
                        `;
                    });

                    // Create footer row with totals
                    tfoot += `
                        <tr class="fw-bold text-warning">
                            <td>Total</td>
                            <td>${total.day.count}</td>
                            <td>${total.day.amount.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                            <td>${total.week.count}</td>
                            <td>${total.week.amount.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                            <td>${total.month.count}</td>
                            <td>${total.month.amount.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                            <td>${total.last_month.count}</td>
                            <td>${total.last_month.amount.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                        </tr>
                    `;

                    $('.lending-table tbody').html(tbody);
                    $('.lending-table tfoot').html(tfoot);

                    let collectionTotal = {
                        day: 0,
                        week: 0,
                        month: 0,
                        last_month: 0
                    };



                    // Process collection table data
                    $.each(res.collection, function(branch, data) {
                        // Ensure the values are numbers (if undefined or null, default to 0)
                        let day = parseFloat(data['day']) || 0;
                        let week = parseFloat(data['week']) || 0;
                        let month = parseFloat(data['month']) || 0;
                        let lastMonth = parseFloat(data['last_month']) || 0;

                        // Accumulate totals for collection
                        collectionTotal.day += day;
                        collectionTotal.week += week;
                        collectionTotal.month += month;
                        collectionTotal.last_month += lastMonth;

                        // Add row to collection_tbody
                        collection_tbody += `
                                <tr>
                                    <td>${branch}</td>
                                    <td>${day.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                                    <td>${week.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                                    <td>${month.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                                    <td>${lastMonth.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                                </tr>
                            `;
                    });

                    // Create footer row with totals for collection table
                    collection_tfoot += `
                                <tr class="fw-bold text-warning">
                                    <td>Total</td>
                                    <td>${collectionTotal.day.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                                    <td>${collectionTotal.week.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                                    <td>${collectionTotal.month.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                                    <td>${collectionTotal.last_month.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                                </tr>
                            `;
                    $('.collection-table tbody').html(collection_tbody);
                    $('.collection-table tfoot').html(collection_tfoot);


                    //Process customer table
                    let customer_total = 0;
                    let active_customer_total = 0;

                    $.each(res.customers, function(branch, data) {
                        // Ensure the values are numbers (if undefined or null, default to 0)
                        let total = parseFloat(data['total_customers']) || 0;
                        let active_total = parseFloat(data['active_customers']) || 0;

                        // Accumulate totals for customer
                        customer_total += total;
                        active_customer_total += active_total;

                        // Add row to customer_tbody
                        customer_tbody += `
                                <tr>
                                    <td>${branch}</td>
                                    <td>${total.toLocaleString(undefined, { minimumFractionDigits: 0 })}</td>
                                    <td>${active_total.toLocaleString(undefined, { minimumFractionDigits: 0 })}</td>
                                </tr>
                            `;
                    });

                    // Create footer row with totals for customer table
                    customer_tfoot += `
                                <tr class="fw-bold text-warning">
                                    <td>Total</td>
                                    <td>${customer_total.toLocaleString(undefined, { minimumFractionDigits: 0 })}</td>
                                    <td>${active_customer_total.toLocaleString(undefined, { minimumFractionDigits: 0 })}</td>
                                </tr>
                            `;

                    $('.customer-table tbody').html(customer_tbody);
                    $('.customer-table tfoot').html(customer_tfoot);

                    updateCashInHandAndBank(res);

                },
                error: function(err) {
                    console.error('Error loading dashboard data:', err);
                }
            });

            function updateGreeting(name) {
                const hours = new Date().getHours();
                let greeting = "Good Morning";
                let user_name = name;

                if (hours >= 12 && hours < 17) {
                    greeting = "Good Afternoon";
                } else if (hours >= 17 || hours < 5) {
                    greeting = "Good Evening";
                }

                document.getElementById('greeting').textContent = `${greeting},  ${user_name} !`;
            }

            function updateCashInHandAndBank(res) {
                let cashInHand = res.cash_hand_bank.cash_in_hand ?? 0;
                let bankBalance = res.cash_hand_bank.bank_balance ?? {};
                let current = bankBalance.current ?? {};
                let saving = bankBalance.saving ?? {};

                // Calculate totals
                let currentTotal = Object.values(current).reduce((sum, val) => sum + val, 0);
                let savingTotal = Object.values(saving).reduce((sum, val) => sum + val, 0);
                let totalBankBalance = currentTotal + savingTotal;
                let total = cashInHand + totalBankBalance;

                // Begin tbody
                let cash_bank_balance_tbody = `
                        <tr>
                            <th>Cash in Hand</th>
                            <td>${cashInHand.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                        </tr>
                    `;

                // Loop through current and saving bank accounts
                Object.entries(current).forEach(([bank, amount]) => {
                    cash_bank_balance_tbody += `
                        <tr>
                            <th>Cash in Bank - current - ${bank}</th>
                            <td>${amount.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                        </tr>
                    `;
                });

                Object.entries(saving).forEach(([bank, amount]) => {
                    cash_bank_balance_tbody += `
                        <tr>
                            <th>Cash in Bank - saving - ${bank}</th>
                            <td>${amount.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                        </tr>
                    `;
                });

                // Add total row
                cash_bank_balance_tbody += `
                        <tr class="fw-bold">
                            <th>Total</th>
                            <td>${total.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                        </tr>
                    `;

                // Optional tfoot
                let cash_bank_balance_tfoot = `
                        <tr>
                            <th>Total</th>
                            <td>${total.toLocaleString(undefined, { minimumFractionDigits: 2 })}</td>
                        </tr>
                    `;

                $('.cash_bank_balance tbody').html(cash_bank_balance_tbody);
                $('.cash_bank_balance tfoot').html(cash_bank_balance_tfoot);

            }
        });
    </script>
@endsection
