@extends('layouts.master')
@section('title')
    Installment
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
            Recover Breakup
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1"> Recover Breakup</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="branch_id" class="text-capitalize font-weight-bold">Branch</label>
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
                                <label for="search_center_id">Center</label>
                                <select name="search_center_id" id="search_center_id" class="form-control js-select2">
                                    <option value="">Choose Center</option>
                                     <option value="all">All</option>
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
                                    <option value="">Choose FDO</option>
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
                        <div class="col-md-1">
                            <div class="form-group">
                                <label for="dateTo" class="text-capitalize font-weight-bold">Date Range</label>
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr"
                                    data-date-format="Y-m-d" data-range-date="true" readonly="readonly" name="dateTo"
                                    id="to" placeholder="Date Range" required>
                            </div>
                        </div>
                        <div class="col-md-1 mt-4">
                            <button type="button" class="btn btn-info" id="search">Search</button>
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
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Customer Code</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">NIC</th>
                                    <th scope="col">Facility Code</th>
                                    <th scope="col">Receipt Date & Time</th>
                                    <th scope="col">Receipt No</th>
                                    <th scope="col">Compulsory Savings</th>
                                    <th scope="col">Default Amount</th>
                                    <th scope="col">Interest Income Recovery</th>
                                    <th scope="col">Capital Recovery</th>
                                    <th scope="col">Total Installment Recovery</th>
                                    <th scope="col">Total Receipt Value</th>
                                </tr>
                            </thead>
                            <tfoot>
                                <th colspan="10" style="text-align:right">Total: </th>
                                <th></th>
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
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('group_loan.recovery_breakup_report') }}",
                    data: function(d) {
                        d.branch_id = $('#branch_id').val();
                        d.facility_code = $('#facility_code').val();
                        d.nic = $('#nic_customer').val();
                        d.from = $('#from').val();
                        d.to = $('#to').val();
                        d.fdo = $('#search_fdo_id').val();
                        d.center = $('#search_center_id').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'facility.customer.branch.name',
                        name: 'facility.customer.branch.name'
                    },
                    {
                        data: 'facility.customer.family_details[0].center.center_name',
                        name: 'facility.customer.family_details.center.center_name'
                    },
                    {
                        data: 'facility.products.product_name',
                        name: 'facility.products.product_name',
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
                        data: 'facility.facility_code',
                        name: 'facility.facility_code',
                    },
                    {
                        data: 'date',
                        name: 'date',
                        width: '50%',
                    },
                    {
                        data: 'receipt_no',
                        name: 'receipt_no',
                    },
                    {
                        data: 'compulsory_saving',
                        name: 'compulsory_saving',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'default_amount',
                        name: 'default_amount',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'interest',
                        name: 'interest',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    }, {
                        data: 'capital',
                        name: 'capital',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    }, {
                        data: null,
                        name: 'credit',
                        render: function(data, type, row) {
                            var interest = parseFloat(row.interest) || 0;
                            var capital = parseFloat(row.capital) || 0;
                            var credit = interest + capital;
                            return $.fn.dataTable.render.number(',', '.', 2).display(credit);
                        }
                    }, {
                        data: 'credit',
                        name: 'credit',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    var sumColumn = function(columnIndex) {
                        return api.column(columnIndex, {
                            page: 'current'
                        }).data().reduce(function(acc, val) {
                            return acc + parseFloat(val) || 0;
                        }, 0);
                    };

                    var savings = sumColumn(10);
                    var defaultAmount = sumColumn(11);
                    var interest = sumColumn(12);
                    var capital = sumColumn(13);
                    var totalInstallment = interest + capital;
                    var totalReceipt = sumColumn(15);

                    $(api.column(10).footer()).html(savings.toFixed(2));
                    $(api.column(11).footer()).html(defaultAmount.toFixed(2));
                    $(api.column(12).footer()).html(interest.toFixed(2));
                    $(api.column(13).footer()).html(capital.toFixed(2));
                    $(api.column(14).footer()).html(totalInstallment.toFixed(2));
                    $(api.column(15).footer()).html(totalReceipt.toFixed(2));
                }

            });
            $("#search").on("click", function() {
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
    </script>
@endsection
