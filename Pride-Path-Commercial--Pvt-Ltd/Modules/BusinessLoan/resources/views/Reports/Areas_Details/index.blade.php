@extends('layouts.master')
@section('title')
    @lang('translation.basic-elements')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Business Loan
        @endslot
        @slot('li_2')
            Reports
        @endslot
        @slot('title')
            Areas Details
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Areas Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <select name="branch_id" id="branch_id" class="form-control js-select2"
                                        data-live-search="true">
                                    <option value="">Choose Branch</option>
                                    @foreach ($branchs as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="facility_code" name="facility_code"
                                       placeholder="Facility Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="customer_code" name="customer_code"
                                       placeholder="Customer Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr"
                                       data-date-format="Y-m-d" readonly="readonly" name="dateFrom" id="from"
                                       placeholder="Date From" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr"
                                       data-date-format="Y-m-d" readonly="readonly" name="dateTo" id="to"
                                       placeholder="Date To" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-info" id="search">Search
                            </button>
                            <div class="spinner-border spinner-border-2 text-primary" role="status" style="display: none"></div>
                        </div>
                    </div>
                </div>
                <div class="card table-responsive">
                    <div class="card-body">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Facility Code</th>
                                <th scope="col">Customer Code</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">Granting Date</th>
                                <th scope="col">Status</th>
                                <th scope="col">Due_date</th>
                                <th scope="col">Arrears_count</th>
                                <th scope="col">Maturity_date</th>
                                <th scope="col">Facility Amount</th>
                                <th scope="col">Current Balance</th>
                                <th scope="col">Arrears Amount</th>
                                <th scope="col">Default Arrears</th>
                                <th scope="col">Grace Period Arrears</th>

                            </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                            <th colspan="9" style="text-align:right">Total:</th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            </tfoot>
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
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true
                , serverSide: true,
                ajax: {
                    url: "{{ route('business_loan.bl_areas_details') }}",
                    data: function (d) {
                        d.branch_id = $('#branch_id').val();
                        d.facility_code = $('#facility_code').val();
                        d.customer_code = $('#customer_code').val();
                        d.from = $('#from').val();
                        d.to = $('#to').val();
                    }
                }
                , drawCallback: function() {
                    // Hide spinner and show search button after successful response
                    $('.spinner-border-2').hide();
                    $('#search').show();
                },
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'facility_code',
                    name: 'facility_code'
                },
                    {
                        data: 'customer.code',
                        name: 'customer.code'
                    }, {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial',
                    },
                    {
                        data: 'grunting_date',
                        name: 'grunting_date',
                    },
                    {
                        data: 'facility_status',
                        name: 'facility_status',
                    },
                    {
                        data: 'due_date',
                        name: 'due_date',
                    },
                    {
                        data: 'arrears_count',
                        name: 'arrears_count',

                    }, {
                        data: 'maturity_date',
                        name: 'maturity_date',
                    },
                    {
                        data: 'facility_amount',
                        name: 'facility_amount',
                        render: function (data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'current_balance',
                        name: 'current_balance',
                        render: function (data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'arrears_amount',
                        name: 'arrears_amount',
                        render: function (data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'default_arrears',
                        name: 'default_arrears',
                        render: function (data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'grace_period_arrears',
                        name: 'grace_period_arrears',
                        render: function (data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                ],
                footerCallback: function (row, data, start, end, display) {
                    var api = this.api();
                    var totalfacilityAmount = api
                        .column(9, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function (acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var currentBalance = api
                        .column(10, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function (acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var ArrearsAmount = api
                        .column(11, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function (acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var defaultArrears = api
                        .column(12, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function (acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var gracePeriodArrears = api
                        .column(13, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function (acc, val) {
                            return acc + parseFloat(val);
                        }, 0);

                    $(api.column(9).footer()).html((totalfacilityAmount).toFixed(2));
                    $(api.column(10).footer()).html(currentBalance.toFixed(2));
                    $(api.column(11).footer()).html(ArrearsAmount.toFixed(2));
                    $(api.column(12).footer()).html(defaultArrears.toFixed(2));
                    $(api.column(13).footer()).html(gracePeriodArrears.toFixed(2));
                }
            });
            $("#search").on("click", function () {
                $('.spinner-border-2').show();
                $('#search').hide();
                table.draw();
            });
        });
    </script>
@endsection
