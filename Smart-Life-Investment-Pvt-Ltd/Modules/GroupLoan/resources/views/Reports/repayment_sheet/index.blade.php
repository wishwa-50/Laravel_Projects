@extends('layouts.master')
@section('title')
    Repayment Sheet Report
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
            Repayment Sheet Report
        @endslot
        <style>
            table.dataTable {
                table-layout: fixed;
                /* Prevents automatic column resizing */
                width: 100% !important;
            }
        </style>
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Repayment Sheet Report</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="search_branch_id">Branch</label>
                                <select name="branch_id" id="search_branch_id" class="form-control js-select2">
                                    <option value="all" selected>All</option>
                                    @foreach ($branchs as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="to">Due Date</label>
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr"
                                    data-date-format="Y-m-d" readonly="readonly" name="dateTo" id="to"
                                    placeholder="Date Range" required
                                    data-min-date="{{ \Carbon\Carbon::today()->toDateString() }}"
                                    >
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="search_center_id">Center</label>
                                <select name="search_center_id" id="search_center_id" class="form-control js-select2">
                                    <option value="all">All</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="search_center_id">FDO</label>
                                <select name="search_center_id" id="search_fdo_id" class="form-control js-select2">
                                    <option value="all">All</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3 mt-4">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-info" id="search">Search
                            </button>
                        {{-- </div>
                        <div class="col-md-1 mt-4"> --}}
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-soft-dark" id="print_sheet"><i
                                    class="ri-file-download-line"></i> Print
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
                                    <th scope="col">Group No</th>
                                    <th scope="col">Facility Code</th>
                                    <th scope="col">Customer Code</th>
                                    <th scope="col">Customer NIC</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">Facility Amount</th>
                                    <th scope="col">Outstanding</th>
                                    <th scope="col">Installment</th>
                                    <th scope="col">Customer Contact No</th>
                                    <th scope="col">Guardian Contact No</th>
                                    <th scope="col"></th>
                                    <th scope="col"></th>
                                    <th scope="col"></th>
                                    <th scope="col"></th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                                <tr>
                                    <th colspan="10"></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                    <th></th>
                                </tr>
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
                autoWidth: false,
                ajax: {
                    url: "{{ route('group_loan.repayment_sheet_report') }}",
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
        data: 'mapping.group.group_code',
        name: 'mapping.group.group_code',
        defaultContent: '-',
        width: '10%'
    }, {
        data: 'facility_code',
        name: 'facility_code',
        defaultContent: '-',
        width: '10%'
    }, {
        data: 'customer.code',
        name: 'customer.code',
        defaultContent: '-',
        width: '10%'
    }, {
        data: 'customer.nic',
        name: 'customer.nic',
        defaultContent: '-',
        width: '10%'
    }, {
        data: 'customer.name_with_initial',
        name: 'customer.name_with_initial',
        defaultContent: '-',
        width: '15%'
    }, {
        data: 'facility_amount',
        name: 'facility_amount',
        width: '10%',
        render: function(data, type, row) {
            if (type === 'display' || type === 'filter') {
                return parseFloat(data).toFixed(2);
            }
            return data;
        }
    }, {
        data: 'outstanding',
        name: 'outstanding',
        width: '10%',
        render: function(data, type, row) {
            if (type === 'display' || type === 'filter') {
                return parseFloat(data).toFixed(2);
            }
            return data;
        }
    }, {
        data: 'installment',
        name: 'installment',
        width: '10%',
        render: function(data, type, row) {
            if (type === 'display' || type === 'filter') {
                return parseFloat(data).toFixed(2);
            }
            return data;
        }
    }, {
        data: 'customer.mobile_no',
        name: 'customer.mobile_no',
        defaultContent: '-',
        width: '10%'
    }, {
        data: 'customer.last_family_detail_micro.mobile_no',
        name: 'customer.last_family_detail_micro.mobile_no',
        defaultContent: '-',
        width: '5%'
    }, {
        data: null,
        name: null,
        defaultContent: '',
        width: '25%'
    }, {
        data: null,
        name: null,
        defaultContent: '',
        width: '25%'
    }, {
        data: null,
        name: null,
        defaultContent: '',
        width: '25%'
    }, {
        data: null,
        name: null,
        defaultContent: '',
        width: '25%'
    }
]

            });
            $("#search").on("click", function() {
                table.draw();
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
                        if (response.user == true) {
                            centers.append('<option value="all">All</option>');
                        }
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
                                .name + ' -  [' + option.user_details.nic + ']' +
                                '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        $('#facility_code').val(' ');
                        console.error(error); // Example: log the error
                    }
                });
            }

            $(document).on('click', '#print_sheet', function() {
                var branch_id = $('#search_branch_id').val() ?? '';
                var facility_code = $('#facility_code_search').val() ?? '';
                var nic = $('#nic_code_search').val() ?? '';
                var center = $('#search_center_id').val() ?? '';
                var to = $('#to').val() ?? '';
                var fdo = $('#search_fdo_id').val() ?? '';

                var url = "{{ route('repayment_sheet_report.print') }}" +
                    "?branch_id=" + encodeURIComponent(branch_id) +
                    "&facility_code=" + encodeURIComponent(facility_code) +
                    "&nic=" + encodeURIComponent(nic) +
                    "&center=" + encodeURIComponent(center) +
                    "&to=" + to +
                    "&fdo=" + encodeURIComponent(fdo);

                window.open(url, '_blank');
            });

        });
    </script>
@endsection
