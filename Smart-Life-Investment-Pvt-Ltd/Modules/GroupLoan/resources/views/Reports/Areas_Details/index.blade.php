@extends('layouts.master')
@section('title')
    Areas Details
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="search_branch_id">Branch</label>
                                <select name="branch_id" id="search_branch_id" class="form-control js-select2">
                                    <option value="">Choose Branch</option>
                                     <option value="all">All</option>
                                    @foreach ($branchs as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="search_center_id">Center</label>
                                <select name="search_center_id" id="search_center_id" class="form-control js-select2">
                                    <option value="">Choose Center</option>
                                     <option value="all">All</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="facility_code_search">Facility Code</label>
                                <input type="text" class="form-control" id="facility_code_search" name="facility_code"
                                    placeholder="Facility Code">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="nic_code_search">Customer NIC</label>
                                <input type="text" class="form-control" id="nic_code_search" name="nic"
                                    placeholder="Customer NIC">
                            </div>
                        </div>
                    </div>
                    <div class="row mt-4">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="search_center_id">FDO</label>
                                <select name="search_center_id" id="search_fdo_id" class="form-control js-select2">
                                    <option value="">Choose Center</option>
                                     <option value="all">All</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="to">Date Range</label>
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr"
                                    data-date-format="Y-m-d" data-range-date="true" readonly="readonly" name="dateTo"
                                    id="to" placeholder="Date Range" required>
                            </div>
                        </div>
                        <div class="col-md-1 mt-4">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-info" id="search">Search
                            </button>
                        </div>
                        {{-- <div class="col-md-1 mt-4">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-soft-dark" id="csv"><i
                                    class="ri-file-download-line"></i> CSV
                            </button>
                        </div> --}}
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
                                    <th scope="col">Customer NIC</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">Granting Date</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Due_date</th>
                                    <th scope="col">Arrears Count</th>
                                    <th scope="col">Maturity Date</th>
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
                                <th colspan="10" style="text-align:right">Total:</th>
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
                    url: "{{ route('group_loan.areas_details') }}",
                    data: function(d) {
                        d.branch_id = $('#search_branch_id').val();
                        d.facility_code = $('#facility_code_search').val();
                        d.nic = $('#nic_code_search').val();
                        d.center = $('#search_center_id').val();
                        d.to = $('#to').val();
                        d.fdo = $('#search_fdo_id').val();
                    }
                },
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'facility_code',
                    name: 'facility_code'
                }, {
                    data: 'customer.code',
                    name: 'customer.code'
                }, {
                    data: 'customer.nic',
                    name: 'customer.nic'
                }, {

                    data: 'customer.name_with_initial',
                    name: 'customer.name_with_initial',
                }, {
                    data: 'grunting_date',
                    name: 'grunting_date',
                }, {
                    data: 'facility_status',
                    name: 'facility_status',
                }, {
                    data: 'due_date',
                    name: 'due_date',
                }, {
                    data: 'arrears_count',
                    name: 'arrears_count',

                }, {
                    data: 'maturity_date',
                    name: 'maturity_date',
                }, {
                    data: 'facility_amount',
                    name: 'facility_amount',
                    render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            return parseFloat(data).toFixed(2);
                        }
                        return data;
                    }
                }, {
                    data: 'current_balance',
                    name: 'current_balance',
                    render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            return parseFloat(data).toFixed(2);
                        }
                        return data;
                    }
                }, {
                    data: 'arrears_amount',
                    name: 'arrears_amount',
                    render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            return parseFloat(data).toFixed(2);
                        }
                        return data;
                    }
                }, {
                    data: 'default_arrears',
                    name: 'default_arrears',
                    render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            return parseFloat(data).toFixed(2);
                        }
                        return data;
                    }
                }, {
                    data: 'grace_period_arrears',
                    name: 'grace_period_arrears',
                    render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            return parseFloat(data).toFixed(2);
                        }
                        return data;
                    }
                }, ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();
                    var totalfacilityAmount = api
                        .column(10, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var currentBalance = api
                        .column(11, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var ArrearsAmount = api
                        .column(12, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var defaultArrears = api
                        .column(13, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var gracePeriodArrears = api
                        .column(14, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);

                    $(api.column(10).footer()).html((totalfacilityAmount).toFixed(2));
                    $(api.column(11).footer()).html(currentBalance.toFixed(2));
                    $(api.column(12).footer()).html(ArrearsAmount.toFixed(2));
                    $(api.column(13).footer()).html(defaultArrears.toFixed(2));
                    $(api.column(14).footer()).html(gracePeriodArrears.toFixed(2));
                }
            });
            $("#search").on("click", function() {
                table.draw();
            });
        });

        $(document).on('change', '#search_branch_id', function() {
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
