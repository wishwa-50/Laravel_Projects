@extends('layouts.master')
@section('title')
    Installment
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Leasing
        @endslot
        @slot('li_2')
            Reports
        @endslot
        @slot('title')
            Installment Reports
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1"> Installment Reports</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <select name="branch_id" id="branch_id" class="form-control js-select2">
                                    <option value="">Choose Branch</option>
                                     <option value="all">All</option>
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
                        </div>
                    </div>
                </div>
                <div class="card table-responsive">
                    <div class="card-body">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Receipt No</th>
                                    <th scope="col">Date Time</th>
                                    <th scope="col">Facility Code</th>
                                    <th scope="col">Customer Code</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">NIC</th>
                                    <th scope="col">Transaction Category</th>
                                    <th scope="col">Payment Type</th>
                                    <th scope="col">Created By</th>
                                    <th scope="col">Paid Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                                <th colspan="10" style="text-align:right">Total: </th>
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
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('leasing.leasing_installment_report') }}",
                    data: function(d) {
                        d.branch_id = $('#branch_id').val();
                        d.facility_code = $('#facility_code').val();
                        d.customer_code = $('#customer_code').val();
                        d.from = $('#from').val();
                        d.to = $('#to').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'receipt_no',
                        name: 'receipt_no'
                    },
                    {
                        data: 'date_time',
                        name: 'date_time'
                    }, {
                        data: 'facility.facility_code',
                        name: 'facility.facility_code',
                    },
                    {
                        data: 'facility.customer.code',
                        name: 'facility.customer.code',
                    },
                    {
                        data: 'facility.customer.name_with_initial',
                        name: 'facility.customer.name_with_initial',
                    },
                    {
                        data: 'facility.customer.nic',
                        name: 'facility.customer.nic',
                    },
                    {
                        data: 'transaction_category',
                        name: 'transaction_category',
                    },
                    {
                        data: 'payment_type',
                        name: 'payment_type',
                    },
                    {
                        data: 'created_by.name',
                        name: 'created_by.name',

                    },
                    {
                        data: 'paid_amount',
                        name: 'paid_amount',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();
                    var totalLoanAmount = api
                        .column(10, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    $(api.column(10).footer()).html(totalLoanAmount.toFixed(2));
                }
            });
            $("#search").on("click", function() {
                table.draw();
            });
        });
    </script>
@endsection
