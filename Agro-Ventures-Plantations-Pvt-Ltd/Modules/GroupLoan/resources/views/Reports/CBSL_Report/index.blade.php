@extends('layouts.master')
@section('title')
    CBSL Report
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Micro Loan
        @endslot
        @slot('li_2')
            Reports
        @endslot
        @slot('title')
            CBSL Report
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">CBSL Report</h4>
                    <button class="btn btn-success btnFilter"><i class="ri ri-filter-line"></i></button>
                </div><!-- end card header -->
                <div class="m-3" id="filters" style="display: none">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="branch_id" class="text-capitalize font-weight-bold">Branch</label>
                                <select name="branch_id" id="branch_id" class="form-control js-select2">
                                    <option value="all">All</option>
                                    @foreach ($branchs as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="search_center_id">Center</label>
                                <select name="search_center_id" id="search_center_id" class="form-control js-select2">
                                    <option value="all" >All</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="facility_code" class="text-capitalize font-weight-bold">Facility Code</label>
                                <input type="text" class="form-control" id="facility_code" name="facility_code"
                                    placeholder="Facility Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="search_fdo_id" class="text-capitalize font-weight-bold">FDO</label>
                                <select name="search_fdo_id" id="search_fdo_id" class="form-control js-select2">
                                    <option value="all">All</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="nic_customer" class="text-capitalize font-weight-bold">NIC</label>
                                <input type="text" class="form-control" id="nic_customer" name="nic"
                                    placeholder="Customer NIC">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="dateTo" class="text-capitalize font-weight-bold">Date Range</label>
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr"
                                    data-date-format="Y-m-d" data-range-date="true" readonly="readonly" name="dateTo"
                                    id="to" placeholder="Date Range" required>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-1 mt-2">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-info" id="search">Search
                                </button>
                            </div>
                            <div class="col-md-1 mt-2">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-soft-dark" id="csv"><i
                                        class="ri-file-download-line"></i> CSV
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card table-responsive">
                    <div class="card-body">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Branch Name</th>
                                    <th scope="col">Center</th>
                                    <th scope="col">FDO</th>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Facility No</th>
                                    <th scope="col">Cycle</th>
                                    <th scope="col">Customer Code</th>
                                    <th scope="col">Facility Amount</th>
                                    <th scope="col">Facility Amount With Interest</th>
                                    <th scope="col">Facility Peroid</th>
                                    <th scope="col">Rate</th>
                                    <th scope="col">IRR Rate</th>
                                    <th scope="col">Facility Date</th>
                                    <th scope="col">Maturity Date</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">Customer Address</th>
                                    <th scope="col">Contact No</th>
                                    <th scope="col">NIC</th>
                                    <th scope="col">District</th>
                                    <th scope="col">DSD</th>
                                    <th scope="col">GSD</th>
                                    <th scope="col">Future Interest as schedule</th>
                                    <th scope="col">Future Capital as schedule</th>
                                    <th scope="col">Capital Arrears</th>
                                    <th scope="col">Interest Arrears</th>
                                    <th scope="col">Total Arrears</th>
                                    <th scope="col">Actual Capital Balance</th>
                                    <th scope="col">Actual Interest Balance</th>
                                    <th scope="col">OD Balance</th>
                                    <th scope="col">Advance Amount</th>
                                    <th scope="col">Capital Paid</th>
                                    <th scope="col">Interest Paid</th>
                                    <th scope="col">OD Paid</th>
                                    <th scope="col">Gross OutStanding</th>
                                    <th scope="col">NDIA</th>
                                    <th scope="col">Installment</th>
                                    <th scope="col">Total Paid Amount</th>
                                    <th scope="col">Last Paid Amount</th>
                                    <th scope="col">Last Paid Date</th>
                                    <th scope="col">Portfolio Capital</th>
                                    <th scope="col">Portfolio With Arrears Interest</th>
                                    <th scope="col">Main Sector</th>
                                    <th scope="col">Sub Sector</th>
                                    <th scope="col">Sector</th>
                                    <th scope="col">Facility Status</th>
                                </tr>
                            </thead>
                            {{-- <tfoot>
                                <th colspan="12" style="text-align:right">Total: </th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tfoot> --}}
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: {
                    url: "{{ route('group_loan.cbsl_report') }}",
                    type: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: function(d) {
                        d.branch_id = $('#branch_id').val();
                        d.facility_code = $('#facility_code').val();
                        d.nic = $('#nic_customer').val();
                        d.from = $('#from').val();
                        d.to = $('#to').val();
                        d.fdo = $('#search_fdo_id').val();
                        d.center = $('#search_center_id').val();
                    },
                    error: function(xhr, error, thrown) {
                        console.error(xhr.responseText);
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'customer.branch.name',
                        name: 'customer.branch.name'
                    },
                    {
                        data: 'center',
                        name: 'customer.family_details.center.center_name',
                        defaultContent: "-" // Handle undefined values
                    },
                    {
                        data: 'fdo',
                        name: 'fdo'
                    },
                    {
                        data: 'products.product_name',
                        name: 'products.product_name'
                    },
                    {
                        data: 'facility_code',
                        name: 'facility_code'
                    },
                    {
                        data: 'products.cycle_no',
                        name: 'products.cycle_no'
                    },
                    {
                        data: 'customer.code',
                        name: 'customer.code'
                    },
                    {
                        data: 'facility_amount',
                        name: 'facility_amount',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'agreed_amount',
                        name: 'agreed_amount',
                        render: $.fn.dataTable.render.number(',', '.', 2),
                        width: '80%'
                    },
                    {
                        data: 'period',
                        name: 'period'
                    },
                    {
                        data: 'interest_rate',
                        name: 'interest_rate'
                    },
                    {
                        data: 'irr',
                        name: 'irr',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'grunting_date',
                        name: 'grunting_date'
                    },
                    {
                        data: 'maturity_date',
                        name: 'maturity_date',
                        width: '80%'
                    },
                    {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial'
                    },
                    {
                        data: 'customer.permanent_address',
                        name: 'customer.permanent_address'
                    },
                    {
                        data: 'customer.mobile_no',
                        name: 'customer.mobile_no'
                    },
                    {
                        data: 'customer.nic',
                        name: 'customer.nic'
                    },
                    {
                        data: 'customer.district.district_name',
                        name: 'customer.district.district_name'
                    },
                    {
                        data: 'customer.city.city_name',
                        name: 'customer.city.city_name'
                    },
                    {
                        data: 'customer.gsd.gnd_name',
                        name: 'customer.gsd.gnd_name'
                    },
                    {
                        data: 'future_interest',
                        name: 'future_interest',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'future_capital',
                        name: 'future_capital',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'capital_arrears',
                        name: 'capital_arrears',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'interest_arrears',
                        name: 'interest_arrears',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: null,
                        name: '',
                        render: function(data, type, row) {
                            var total = parseFloat(row.capital_arrears || 0) + parseFloat(row
                                .interest_arrears || 0);
                            return $.fn.dataTable.render.number(',', '.', 2).display(total);
                        }
                    },
                    {
                        data: 'actual_capital',
                        name: 'actual_capital',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'actual_interest',
                        name: 'actual_interest',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'default_arrears',
                        name: 'default_arrears',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'over_payment',
                        name: 'over_payment',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'paid_capital',
                        name: 'paid_capital',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'paid_interest',
                        name: 'paid_interest',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'paid_od',
                        name: 'paid_od',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'outstanding',
                        name: 'outstanding',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'ndia',
                        name: 'arrears_count',
                    },
                    {
                        data: 'installment',
                        name: 'installment',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'total_paid_amount',
                        name: 'total_paid_amount',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'last_paid.amount',
                        name: 'last_paid',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'last_paid.date',
                        name: 'last_paid',
                        width: '50px',
                    },
                    {
                        data: 'portfolio_capital',
                        name: 'portfolio_capital',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'portfolio_interest',
                        name: 'portfolio_interest',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'customer.group_loan_credit_evaluation.sector.category.category',
                        name: 'customer.group_loan_credit_evaluation.sector.category.category',
                        defaultContent: '-'
                    },
                    {
                        data: 'customer.group_loan_credit_evaluation.sector.sub_sector.sub_category',
                        name: 'customer.group_loan_credit_evaluation.sector.sub_sector.sub_category',
                        defaultContent: '-'
                    },
                    {
                        data: 'customer.group_loan_credit_evaluation.sector.sector',
                        name: 'customer.group_loan_credit_evaluation.sector.sector',
                        defaultContent: '-'
                    },
                    {
                        data: 'facility_status',
                        name: 'facility_status',
                        defaultContent: '-'
                    },
                ],
                // Optional: If you need scroll functionality
                // scrollX: true,
            });

            // Trigger the search and refresh the DataTables
            $("#search").on("click", function(e) {
                e.preventDefault();
                table.draw();
            });
        });



        $(document).on('change', '#branch_id', function() {
            let branch_id = $(this).val();
            getFdos(branch_id);
            $.ajax({
                type: 'GET',
                url: '/group_loan/get_branch_wise_centers/' + branch_id,
                data: {
                    branch_id: branch_id
                },
                dataType: 'json',
                success: function(response) {
                    var centers = $('#search_center_id');
                    centers.empty();
                   centers.append('<option value="all">All</option>');
                    $.each(response.centers, function(index, option) {
                        centers.append('<option value="' + option.id + '">' + option
                            .center_name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    $('#facility_code').val(' ');
                    console.error(error); // Example: log the error
                }
            });
        });

        function getFdos(id) {
            $.ajax({
                type: 'GET',
                url: '/group_loan/get_branch_wise_fdos/' + id,
                data: {
                    branch_id: id
                },
                dataType: 'json',
                success: function(response) {
                    var fdo = $('#search_fdo_id');
                    fdo.empty();

                    if (response !== null) {
                        fdo.append('<option value="all">All</option>');
                    }
                    $.each(response, function(index, option) {
                        fdo.append('<option value="' + option.id + '">' + option
                            .name + ' -  [' + option.user_details.nic + ']' + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    $('#facility_code').val(' ');
                    console.error(error); // Example: log the error
                }
            });
        }

        $('.btnFilter').click(function() {
            $('#filters').toggle(500);
        });

        $(document).on('click', '#csv', function() {
            // alert('Please select');
            const branchId = $('#branch_id').val();
            const facilityCode = $('#facility_code').val();
            const nicCode = $('#nic_customer').val();
            const dateFrom = $('#from').val();
            const dateTo = $('#to').val();
            const center = $('#search_center_id').val();
            const fdo = $('#search_fdo_id').val();
            $.ajax({
                url: '/group_loan/cbsl-export-csv',
                type: 'POST',
                data: {
                    branch_id: branchId,
                    facility_code: facilityCode,
                    nic: nicCode,
                    dateFrom: dateFrom,
                    dateTo: dateTo,
                    center: center,
                    fdo: fdo,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    window.location.href = response.url;
                },
                error: function(xhr, status, error) {
                    console.error('An error occurred while exporting the CSV:', error);
                }
            });
        });
    </script>
@endsection
