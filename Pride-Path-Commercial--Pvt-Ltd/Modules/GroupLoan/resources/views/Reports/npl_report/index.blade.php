@extends('layouts.master')
@section('title')
    NPL Report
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
            NPL Report
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">NPL Report</h4>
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
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="search_center_id">Center</label>
                                <select name="search_center_id" id="search_center_id" class="form-control js-select2">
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
                                    <th scope="col">Facility Amount</th>
                                    <th scope="col">Outstanding</th>
                                    <th scope="col">Installment</th>
                                    <th scope="col">Customer Contact No</th>
                                    <th scope="col">Guardian Contact No</th>
                                    <th scope="col">Total Due Report Generate Period</th>
                                    <th scope="col">Total Payment Report Generate Period</th>
                                    <th scope="col">Total Arrears</th>
                                    <th scope="col">Last Payment Date</th>
                                    <th scope="col">Last Follow Up Comments</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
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
                    url: "{{ route('group_loan.npl_report') }}",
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
                    },
                    {
                        data: 'customer.code',
                        name: 'customer.code'
                    },
                    {
                        data: 'customer.nic',
                        name: 'customer.nic'
                    }, {

                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial',
                    },
                    {
                        data: 'facility_amount',
                        name: 'facility_amount',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'outstanding',
                        name: 'outstanding',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'installment',
                        name: 'installment',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    }, {

                        data: 'customer.mobile_no',
                        name: 'customer.mobile_no',
                    }, {

                        data: 'customer.last_family_detail_micro.mobile_no',
                        name: 'customer.last_family_detail_micro.mobile_no',
                    }, {

                        data: 'total_due_amount',
                        name: 'total_due_amount',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    }, {

                        data: 'total_paid_amount',
                        name: 'total_paid_amount',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {

                        data: 'total_arrears',
                        name: 'total_arrears',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'last_paid.date',
                        name: 'last_paid',
                        width: '50px',
                    },
                    {
                        data: 'latest_facility_followup.comment',
                        name: 'latest_facility_followup.comment',
                        defaultContent: '-'
                    },

                ],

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
        });
    </script>
@endsection
