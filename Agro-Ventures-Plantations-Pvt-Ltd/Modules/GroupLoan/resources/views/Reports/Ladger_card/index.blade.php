@extends('layouts.master')
@section('title')
    Ladger Card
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
            Ladger Card
        @endslot
        <style>
            .text-align-right {
                text-align: right;
            }
        </style>
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Ladger Card</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="customer_code" name="customer_code"
                                    placeholder="Customer Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="nic" name="nic" placeholder="NIC">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <select name="facility_code" id="facility_code" class="form-control js-select2">
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-info" id="search">Search
                            </button>
                             <div class="spinner-border text-primary" role="status" style="display: none"></div>
                        </div>
                    </div>
                </div>
                <div class="card table-responsive" id="lager_card_table" style="display: none">
                    <div class="card-body">
                        <table class="table table-striped table-bordered" id="facility_data">
                            <tbody>
                                <tr>
                                    <th>Facility Code</th>
                                    <td id="facility_code_td"></td>
                                    <th>Customer Name</th>
                                    <td id="customer_name_th"></td>
                                    <th>Customer Code</th>
                                    <td id="customer_code_th"></td>
                                </tr>
                                <tr>
                                    <th>Granting Date</th>
                                    <td id="granting_date_th"></td>
                                    <th>Periods</th>
                                    <td id="periods_th"></td>
                                    <th>Facility Amount</th>
                                    <td id="facility_amount_th"></td>

                                </tr>
                                <tr>
                                    <th>Agreed Amount</th>
                                    <td id="agreed_amount_th"></td>
                                    <th>Installment Amount</th>
                                    <td id="installment_amount_th"></td>
                                    <th>Interest Amount</th>
                                    <td id="interest_amount_th"></td>
                                </tr>
                                <tr>
                                    <th>Current Balance</th>
                                    <td id="current_balance_th"></td>
                                    <th>Interest Balance Amount</th>
                                    <td id="interest_balance_amount_th"></td>
                                    <th>Capital Balance Amount</th>
                                    <td id="capital_balance_th"></td>
                                </tr>
                                <tr>
                                    <th>Arrears Amount</th>
                                    <td id="arrears_amount_th"></td>
                                    <th>Due Installment Count</th>
                                    <td id="due_installment_count_th"></td>
                                    <th>Facility Status</th>
                                    <td id="facility_status_th"></td>
                                </tr>
                                <tr>
                                    <th>Over Payment Amount</th>
                                    <td id="overpayment_amount_th"></td>
                                    <th>Default Arrears Amount</th>
                                    <td id="default_arrears_amount_th"></td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card ">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered data-table ">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Receipt No</th>
                                        <th scope="col">Date Time</th>
                                        <th scope="col">Facility Code</th>
                                        <th scope="col">Transaction Category</th>
                                        <th scope="col">Payment Type</th>
                                        <th scope="col">Status</th>
                                        <th scope="col">Compulsory Saving</th>
                                        <th scope="col">Default Amount</th>
                                        <th scope="col">Interest Amount</th>
                                        <th scope="col">Capital Amount</th>
                                        <th scope="col">Debit</th>
                                        <th scope="col">Credit</th>
                                        <th scope="col">Balance</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <th colspan="7" style="text-align:right">Total: </th>
                                    <th></th>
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
    </div>
    <!--end row-->
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            // Function to fetch and populate the facility details
            function fetchAndPopulateDetails() {
                $.ajax({
                    url: "{{ route('group_loan.ladger_card') }}",
                    method: 'GET',
                    data: {
                        facility_code: $('#facility_code').val(),
                        customer_code: $('#customer_code').val(),
                        nic: $('#nic').val(),
                    },
                    success: function(response) {
                        console.log(response.data);
                        if (response.data && response.data.length > 0) {
                            function capitalizeFirstLetter(string) {
                                if (!string) return string;
                                return string.charAt(0).toUpperCase() + string.slice(1);
                            }
                            $('#facility_code_td').text(response.data[0].facility_code);
                            $('#customer_name_th').text(response.data[0].facility.customer
                                .name_with_initial);
                            $('#customer_code_th').text(response.data[0].facility.customer.code);
                            $('#facility_amount_th').text((response.data[0].facility.facility_amount)
                                .toFixed(2));
                            $('#granting_date_th').text(response.data[0].facility.grunting_date);
                            $('#periods_th').text(response.data[0].facility.period);
                            $('#installment_amount_th').text((response.data[0].facility.installment)
                                .toFixed(2));
                            $('#interest_balance_amount_th').text((response.data[0].facility
                                .interest_balance
                                .toFixed(2)));
                            $('#capital_balance_th').text((response.data[0].facility.capital_balance)
                                .toFixed(2));
                            $('#arrears_amount_th').text((response.data[0].facility.arrears_amount
                                .toFixed(
                                    2)));
                            $('#due_installment_count_th').text(response.data[0].facility
                                .due_installment_count);
                            $('#facility_status_th').text(capitalizeFirstLetter(response.data[0]
                                .facility
                                .facility_status));
                            $('#agreed_amount_th').text((response.data[0].facility.agreed_amount
                                .toFixed(
                                    2)));
                            $('#current_balance_th').text(response.data[0].facility.current_balance
                                .toFixed(
                                    2));
                            $('#interest_amount_th').text((response.data[0].facility.agreed_amount -
                                response.data[0].facility.facility_amount).toFixed(2));
                            $('#overpayment_amount_th').text((response.data[0].facility.over_payment)
                                .toFixed(2));
                            $('#default_arrears_amount_th').text((response.data[0].facility.default_arrears)
                                .toFixed(2));
                            $('#lager_card_table').show();
                        } else {
                            $('#lager_card_table').hide();
                        }
                    },
                    error: function(xhr) {
                        console.error("Failed to fetch facility details:", xhr);
                    }
                });
            }

            // Initialize DataTable
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                 pageLength: -1, // Set to show all records
                 lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                ajax: {
                    url: "{{ route('group_loan.ladger_card') }}",
                    data: function(d) {
                        d.facility_code = $('#facility_code').val();
                        d.customer_code = $('#customer_code').val();
                        d.nic = $('#nic').val();
                    }
                }
                 , drawCallback: function() {
                 // Hide spinner and show search button after successful response
                 $('.spinner-border').hide();
                 $('#search').show();
                 },
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'receipt_no',
                        name: 'receipt_no'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    }, {
                        data: 'facility_code',
                        name: 'facility_code',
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
                        data: 'status',
                        name: 'status',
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
                    },
                    {
                        data: 'capital',
                        name: 'capital',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },

                    {
                        data: 'debit',
                        name: 'debit',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'credit',
                        name: 'credit',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    },
                    {
                        data: 'balance',
                        name: 'balance',
                        render: $.fn.dataTable.render.number(',', '.', 2)
                    }
                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();
                    var compulsory_saving = api
                        .column(7, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var default_amount = api
                        .column(8, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var interest = api
                        .column(9, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var capital = api
                        .column(10, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var totalDebitAmount = api
                        .column(11, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var totalCreditAmount = api
                        .column(12, {
                            page: 'current'
                        })
                        .data()
                        .reduce(function(acc, val) {
                            return acc + parseFloat(val);
                        }, 0);
                    var totalBalance = totalDebitAmount - totalCreditAmount;

                    $(api.column(7).footer()).html(compulsory_saving.toFixed(2));
                    $(api.column(8).footer()).html(default_amount.toFixed(2));
                    $(api.column(9).footer()).html(interest.toFixed(2));
                    $(api.column(10).footer()).html(capital.toFixed(2));
                    $(api.column(11).footer()).html(totalDebitAmount.toFixed(2));
                    $(api.column(12).footer()).html(totalCreditAmount.toFixed(2));
                    $(api.column(13).footer()).html((totalDebitAmount - totalCreditAmount).toFixed(2));
                }
            });

            // Fetch and populate details on page load
            fetchAndPopulateDetails();

            // Fetch and populate details and redraw table on search button click
            $("#search").on("click", function() {
                 $('.spinner-border').show();
                 $('#search').hide();
                fetchAndPopulateDetails();
                table.draw();
            });
        });

        $('#customer_code').change(function(e) {
            let cus_code = $(this).val();
            $('#facility_code').val();
            $.ajax({
                url: '/group_loan/reports/get_facility_codes',
                type: 'get',
                data: {
                    customer_code: cus_code
                },
                dataType: 'json',
                success: function(response) {
                    var facility_codes = $('#facility_code');
                    facility_codes.empty();
                    facility_codes.append(
                        '<option value="">--Select One--</option>');
                    $.each(response, function(index, option) {
                        facility_codes.append('<option value="' + option + '">' + option +
                            '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.log(error);
                }

            });
        });

        $('#nic').change(function(e) {
            let nic = $(this).val();
            $('#facility_code').val();
            $.ajax({
                url: '/group_loan/reports/get_facility_codes',
                type: 'get',
                data: {
                    nic: nic
                },
                dataType: 'json',
                success: function(response) {
                    var facility_codes = $('#facility_code');
                    facility_codes.empty();
                    facility_codes.append(
                        '<option value="">--Select One--</option>');
                    $.each(response, function(index, option) {
                        facility_codes.append('<option value="' + option + '">' + option +
                            '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.log(error);
                }

            });
        });
    </script>
@endsection
