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
            Installment
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1"> Installment</h4>
                    <button class="btn btn-success btnFilter"><i class="ri ri-filter-line"></i></button>
                </div><!-- end card header -->
                <div class="m-3" id="filters" style="display: none">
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
                        <div class="col-md-1 mt-4">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-soft-dark" id="csv"><i
                                    class="ri-file-download-line"></i> CSV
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
                                    <th scope="col">Branch</th>
                                    <th scope="col">Center</th>
                                    <th scope="col">FDO</th>
                                    <th scope="col">Receipt No</th>
                                    <th scope="col">Facility Code</th>
                                    <th scope="col">Customer Code</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">NIC</th>
                                    <th scope="col">Transaction Category</th>
                                    <th scope="col">Payment Type</th>
                                    <th scope="col">Created At</th>
                                    <th scope="col">Created By</th>
                                    <th scope="col">Paid Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
                                <th colspan="13" style="text-align:right">Total: </th>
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
                autoWidth:false,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('group_loan.installment_report') }}",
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
                        data: 'facility.customer.branch.name',
                        name: 'facility.customer.branch.name'
                    },{
                        data: 'center',
                        name: 'center'
                    },{
                        data: 'fdo',
                        name: 'fdo'
                    },{
                        data: 'recipt_no',
                        name: 'recipt_no'
                    },
                    {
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
                        render: function(data) {
                            return data.replace(/_/g, ' ')
                                .replace(/'/g, '')
                                .replace(/\b[a-z]/g, char => char.toUpperCase());
                        }
                    },
                    {
                        data: 'payment_type',
                        name: 'payment_type',
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',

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
                        .column(13, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    $(api.column(13).footer()).html(totalLoanAmount.toFixed(2));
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
        $('.btnFilter').click(function() {
            $('#filters').toggle(500);
        });

        $(document).on('click', '#csv', function() {
            // alert('Please select');
            const branchId = $('#search_branch_id').val();
            const facilityCode = $('#facility_code_search').val();
            const nicCode = $('#nic_code_search').val();
            const dateFrom = $('#from').val();
            const dateTo = $('#to').val();
            const center = $('#search_center_id').val();
            const fdo = $('#search_fdo_id').val();
            $.ajax({
                url: '/group_loan/installment-export-csv',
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
