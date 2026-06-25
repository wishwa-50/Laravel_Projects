@extends('layouts.master')
@section('title')
    Future Report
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
            Future Report
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Future Report</h4>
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
                                <label for="to">Select Date To Generate Report</label>
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr"
                                    data-date-format="Y-m-d" readonly="readonly" name="dateTo" id="to"
                                    placeholder="Date Range" required
                                    data-min-date="{{ \Carbon\Carbon::today()->toDateString() }}">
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
                                    <th scope="col">Total Previous Due </th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            <tfoot>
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

        $(document).ready(function() {
            $("#search").on("click", function() {
                let tableSelector = '.data-table';

                if ($.fn.DataTable.isDataTable(tableSelector)) {
                    $(tableSelector).DataTable().clear().destroy();
                    $(tableSelector + " thead, " + tableSelector + " tbody, " + tableSelector + " tfoot")
                        .empty();
                }

                // Show loader
                $(".data-table tbody").html(`
                    <tr>
                        <td colspan="100%" style="text-align: center; padding: 20px;">
                            <div class="spinner-border text-primary" role="status"></div>
                        </td>
                    </tr>
                `);

                $.ajax({
                    url: "{{ route('group_loan.future_due_report') }}",
                    type: "GET",
                    data: {
                        branch_id: $('#search_branch_id').val(),
                        facility_code: $('#facility_code_search').val(),
                        nic: $('#nic_code_search').val(),
                        center: $('#search_center_id').val(),
                        to: $('#to').val(),
                        fdo: $('#search_fdo_id').val(),
                    },
                    success: function(response) {
                        let columns = [{
                                data: 'id',
                                name: 'id',
                                title: 'ID'
                            },
                            {
                                data: 'facility_code',
                                name: 'facility_code',
                                title: 'Facility Code'
                            },
                            {
                                data: 'customer.code',
                                name: 'customer.code',
                                title: 'Customer Code'
                            },
                            {
                                data: 'customer.nic',
                                name: 'customer.nic',
                                title: 'NIC'
                            },
                            {
                                data: 'customer.name_with_initial',
                                name: 'customer.name_with_initial',
                                title: 'Customer Name'
                            },
                            {
                                data: 'facility_amount',
                                name: 'facility_amount',
                                title: 'Facility Amount',
                                render: data => parseFloat(data || 0).toFixed(2)
                            },
                            {
                                data: 'outstanding',
                                name: 'outstanding',
                                title: 'Outstanding',
                                render: data => parseFloat(data || 0).toFixed(2)
                            },
                            {
                                data: 'installment',
                                name: 'installment',
                                title: 'Installment',
                                render: data => parseFloat(data || 0).toFixed(2)
                            },
                            {
                                data: 'total_due_amount',
                                name: 'total_due_amount',
                                title: 'Total Due Amount',
                                render: data => parseFloat(data || 0).toFixed(2)
                            }
                        ];

                        let capitalDueColumns = response.months.map(month => ({
                            data: row => formatNumber(row.dues?.capital_due ||
                                "0.00"),
                            title: `${month} Capital Due`,
                            searchable: false 
                        }));

                        let interestDueColumns = response.months.map(month => ({
                            data: row => formatNumber(row.dues?.interest_due ||
                                "0.00"),
                            title: `${month} Interest Due`,
                            searchable: false 
                        }));

                        let allColumns = columns.concat(capitalDueColumns).concat(
                            interestDueColumns);

                        // Update table headers
                        let theadHTML = "<tr>" + allColumns.map(col => `<th>${col.title}</th>`)
                            .join('') + "</tr>";
                        $(".data-table thead").html(theadHTML);

                        // Initialize DataTable
                        let table = $(tableSelector).DataTable({
                            dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                            buttons: ['copy', 'csv', 'excel', 'pdf', 'print'],
                            processing: true,
                            serverSide: true,
                            ajax: {
                                url: "{{ route('group_loan.future_due_report') }}",
                                type: "GET",
                                data: function(d) {
                                    d.branch_id = $('#search_branch_id').val();
                                    d.facility_code = $('#facility_code_search')
                                        .val();
                                    d.nic = $('#nic_code_search').val();
                                    d.center = $('#search_center_id').val();
                                    d.to = $('#to').val();
                                    d.fdo = $('#search_fdo_id').val();
                                }
                            },
                            columns: allColumns,
                            footerCallback: function(row, data, start, end, display) {
                                let api = this.api();
                                let footerHTML = "<tr>";

                                allColumns.forEach(col => {
                                    if (col.title.includes("Capital Due")) {
                                        let totalCap = data.reduce((sum,
                                                rowData) => sum +
                                            parseFloat(rowData.dues
                                                ?.capital_due || 0), 0);
                                        footerHTML +=
                                            `<th>${totalCap.toFixed(2)}</th>`;
                                    } else if (col.title.includes(
                                            "Interest Due")) {
                                        let totalInt = data.reduce((sum,
                                                rowData) => sum +
                                            parseFloat(rowData.dues
                                                ?.interest_due || 0), 0);
                                        footerHTML +=
                                            `<th>${totalInt.toFixed(2)}</th>`;
                                    } else {
                                        footerHTML += "<th></th>";
                                    }
                                });

                                footerHTML += "</tr>";
                                $(".data-table tfoot").html(footerHTML);
                            }
                        });
                    }
                });
            });
        });

        // Function to format numbers
        function formatNumber(num) {
            return parseFloat(num || 0).toFixed(2);
        }
    </script>
@endsection
