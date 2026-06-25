@extends('layouts.master')
@section('title')
    Due Report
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
            Due Report
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1"> Due Report</h4>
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
                        <div class="col-md-1">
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
                         {{-- <div class="row"> --}}
                            <div class="col-md-1 mt-4">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-info" id="search">Search
                                </button>
                            </div>
                            <div class="col-md-1 mt-4">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-soft-dark" id="csv"><i
                                        class="ri-file-download-line"></i> CSV
                                </button>
                            </div>
                        {{-- </div> --}}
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
                                    <th scope="col">Disbursement Date</th>
                                    <th scope="col">Due Date</th>
                                    <th scope="col">FDO</th>
                                    <th scope="col">Compulsory Savings</th>
                                    <th scope="col">Interest Income Due</th>
                                    <th scope="col">Capital Due</th>
                                    <th scope="col">Total Due </th>
                                    <th scope="col">Facility Status </th>
                                </tr>
                            </thead>
                            <tfoot>
                                <th colspan="11" style="text-align:right">Total: </th>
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
                lengthMenu: [10, 25, 50, 100, 200, 600, 2000],
                pageLength: 25,
                autoWidth: false,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('group_loan.due_report') }}",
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
                        data: 'facility.customer.last_family_detail_micro.center.center_name',
                        name: 'facility.customer.last_family_detail_micro.center.center_name'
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
                        data: 'facility.grunting_date',
                        name: 'facility.grunting_date',
                        width: '10%',
                    }, {
                        data: 'date',
                        name: 'date',
                        width: '10%',

                    },
                    {
                        data: 'fdo',
                        name: 'fdo',
                        width: '10%',
                    },
                    {
                        data: 'compulsory',
                        name: 'compulsory',
                        render: $.fn.dataTable.render.number(',', '.', 2),
                        defaultContent: '-'
                    },
                    {
                        data: 'interest',
                        name: 'interest',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'capital',
                        name: 'capital',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: null,
                        name: 'credit',
                        render: function(data, type, row) {
                            var interest = parseFloat(row.interest) || 0;
                            var capital = parseFloat(row.capital) || 0;
                            var credit = interest + capital;
                            return $.fn.dataTable.render.number(',', '.', 2).display(credit);
                        }
                    },
                    {
                        data: 'facility.facility_status',
                        name: 'facility.facility_status',
                        render: function(data, type, row) {
                            return data == "activated" ?
                                '<span class="badge bg-success" style="font-size: 0.9rem;">' +
                                data +
                                '</span>' :
                                '<span class="badge bg-soft-info text-dark" style=" text-transform: capitalize; font-size: 0.9rem;">' +
                                data + '</span>';
                        }
                    }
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

                    var savings = sumColumn(11);
                    var interest = sumColumn(12);
                    var capital = sumColumn(13);
                    var totalInstallment = interest + capital;

                    $(api.column(11).footer()).html(savings.toFixed(2));
                    $(api.column(12).footer()).html(interest.toFixed(2));
                    $(api.column(13).footer()).html(capital.toFixed(2));
                    $(api.column(14).footer()).html(totalInstallment.toFixed(2));
                }

            });
            $("#search").on("click", function() {
                table.draw();
            });
        });


        $(document).on('click', '#csv', function() {
            const branchId = $('#branch_id').val();
            const facilityCode = $('#facility_code').val();
            const nicCode = $('#nic_customer').val();
            const dateFrom = $('#from').val();
            const dateTo = $('#to').val();
            const fdo = $('#search_fdo_id').val();
            const center = $('#search_center_id').val();
            $.ajax({
                url: '/group_loan/due_report-export-csv',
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
