@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    Pawning
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Pawning
        @endslot
        @slot('title')
           Cancel Loan
        @endslot
    @endcomponent
    <style>
        fieldset {
            border: 3px solid #ccc;
            margin: 10px 0;
            padding: 15px;
            border-radius: 5px;
        }
    </style>
    <div class="modal fade" data-bs-backdrop="static" id="loanContentModal" tabindex="-1"
        aria-labelledby="loanContentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="col-lg-12">
                    <div class="card">
                        <div class="card-header align-items-center d-flex">
                            <h4 class="card-title mb-0 flex-grow-1">View Loan</h4>
                            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div><!-- end card header -->
                        <div class="card-body">
                            <fieldset>
                                <div class="row mb-4 ">
                                    <div class="form-group col-md-2">
                                        <label for="name" class=" col-form-label text-md-end text-start">Loan Code
                                        </label>
                                        <input type="text" class="form-control col-md-4" id="loan_code"
                                            name="loan_code" />
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="name" class=" col-form-label text-md-end text-start">Customer Code
                                        </label>
                                        <input type="text" class="form-control col-md-4" id="customer_code"
                                            name="customer_code" />
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="name" class=" col-form-label text-md-end text-start">NIC
                                        </label>
                                        <input type="text" class="form-control col-md-4" id="nic" name="nic" />
                                    </div>

                                    <div class="form-group col-md-6">
                                        <label for="name" class=" col-form-label text-md-end text-start">Customer Name
                                        </label>
                                        <input type="text" class="form-control col-md-4" id="customer_name"
                                            name="customer_name" />
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="form-group col-md-6">
                                        <label for="name" class=" col-form-label text-md-end text-start">Product
                                        </label>
                                        <input type="text" class="form-control col-md-4" id="product_id"
                                            name="product_id" />
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="name" class=" col-form-label text-md-end text-start">Interest Rate
                                        </label>
                                        <input type="text" class="form-control col-md-4" id="interest"
                                            name="interest" />
                                    </div>
                                </div>
                                <div class="row mb-3">
                                    <div class="form-group col-md-6 mt-2">
                                        <table class="table table-striped table-bordered " id="loan_carge_data">
                                            <thead class="table-light">
                                                <tr>
                                                    <th scope="col">Charge</th>
                                                    <th scope="col">Amount</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="form-group col-md-6 mt-2">
                                        <table class="table table-striped table-bordered " id="loan_rate_data">
                                            <thead class="table-light">
                                                <tr>
                                                    <th scope="col">Days From</th>
                                                    <th scope="col">Days To</th>
                                                    <th scope="col">Rate (%)</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                                <div class="row mb-2">
                                    <div class="form-group col-md-12">
                                        <div class="card">
                                            <div class="card-header">
                                                <h6>Early Settlement Fees</h6>
                                            </div>
                                            <div class="card-body">
                                                <table class="table table-striped table-bordered " id="early_settlements">
                                                    <thead class="table-light">
                                                        <tr>
                                                            <th scope="col">Lower Range</th>
                                                            <th scope="col">Upper Range</th>
                                                            <th scope="col">Fee</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                    </tbody>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="form-group col-md-6">
                                        <label for="name" class=" col-form-label text-md-end text-start"> Period
                                        </label>
                                        <input type="text" class="form-control col-md-4" id="period" name="period" />
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="name" class=" col-form-label text-md-end text-start">Type
                                        </label>
                                        <input type="text" class="form-control col-md-4" id="type_id"
                                            name="type_id" />

                                    </div>
                                </div>
                            </fieldset>
                        </div>
                    </div>
                </div>
                <div class="card">
                    <div class="card-body">
                        <table class="table table-striped table-bordered " id="loan_data">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Category</th>
                                    <th scope="col">Sub Category</th>
                                    <th scope="col">Gross Weight</th>
                                    <th scope="col">Net Weight</th>
                                    <th scope="col">Actual CT</th>
                                    <th scope="col">Densimeter CT</th>
                                    <th scope="col">Conditions</th>
                                    <th scope="col">Remark</th>
                                    <th scope="col">Max Loan Amount</th>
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
    <div class="modal fade" data-bs-backdrop="static" id="loanApproveRejectModal" tabindex="-1"
        aria-labelledby="loanApproveRejectLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="loanApproveRejectLabel">Loan Cancel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitFormReject" method="POST" action="{{ route('pawning.pawning_loan_cancel.store') }}">
                        @csrf
                        <input type="hidden" name="loan_id" id="loan_reject_id">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Comment:</label>
                                    <textarea class="form-control" id="comment" name="comment"></textarea>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="submitFormBtnReject">Save</button>
                </div>
            </div>
        </div>
    </div>
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="LoanCashOutModel" tabindex="-1"
        aria-labelledby="LoanCashOutModelLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="LoanCashOutModelLabel">Loan Cancellation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('pawning.pawning_loan_cash_out.store') }}">
                        @csrf
                        <input type="hidden" name="loan_id" id="loan_id">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Comment:</label>
                                    <textarea class="form-control" id="comment" name="comment"></textarea>
                                </div>
                            </div>

                            <div class="form-group col-md-12 mt-2">
                                <table class="table table-striped table-bordered " id="loan_cash_out">
                                    <thead class="table-light">
                                        <tr>
                                            <th scope="col">Charge</th>
                                            <th scope="col">Amount</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="text-right">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Loan Cancellation</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="cus_nic" name="nic"
                                        placeholder="Customer NIC">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="cus_loan_code" name="loan_code"
                                        placeholder="Loan Code">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="cus_code" name="customer_code"
                                        placeholder="Customer Code">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="date" class="form-control flatpickr-input active"
                                        data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly"
                                        name="dateFrom" id="from" placeholder="Date From" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="date" class="form-control flatpickr-input active"
                                        data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly"
                                        name="dateTo" id="to" placeholder="Date To" required>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-info" id="search">Search
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col">Code</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">NIC</th>
                                    <th scope="col">Product Name</th>
                                    <th scope="col">Max Loan Amount</th>
                                    <th scope="col">Loan Amount</th>
                                    <th scope="col">Interest Rate (%)</th>
                                    <th scope="col">Created Date</th>
                                    <th scope="col">Status</th>
                                    <th scope="col">Approved</th>
                                    <th scope="col">Is Cash Issued</th>

                                    <th scope="col" style="width:10%;">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
@endsection
@section('script')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: ""

                    ,
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'code',
                    name: 'code'
                }, {
                    data: 'name_with_initial',
                    name: 'name_with_initial'
                }, {
                    data: 'nic',
                    name: 'nic'
                }, {
                    data: 'product_name',
                    name: 'product_name'
                }, {
                    data: 'max_loan_amount',
                    name: 'max_loan_amount'
                }, {
                    data: 'loan_amount',
                    name: 'loan_amount'
                }, {
                    data: 'interest_amount',
                    name: 'interest_amount'
                }, {
                    data: 'created_date',
                    name: 'created_date'
                }, {
                    data: 'loan_status',
                    name: 'loan_status'
                }, {
                    data: 'is_approved',
                    name: 'is_approved'
                }, {
                    data: 'is_cash_issue',
                    name: 'is_cash_issue'
                }, {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }, ],

            });
        });

        $(document).on('click', '.btn-cash_out', function() {
            try {
                var data = $(this).data('id');
                $('#loan_id').val(data.id);

                let table = "#loan_cash_out"
                const resultRows2 = buildResultRows4(data);
                $(table + " tbody").empty().append(resultRows2);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-reject', function() {
            try {
                var data = $(this).data('id');
                $('#loan_reject_id').val(data);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        $(document).on('click', '.btn-show', function() {
            var data = $(this).data('data');
            let get_loan_amount = (data.loan_amount);
            $('#loan_code').val(data.code);
            $('#customer_code').val(data.customer.code);
            $('#nic').val(data.customer.nic);
            $('#customer_name').val(data.customer.name_with_initial);
            $('#product_id').val(data.product.name);
            $('#interest').val(data.interest_amount);
            $('#period').val(data.period.period);
            $('#type_id').val(data.type.pawning_type);

            var table = "#loan_data";
            var table2 = "#loan_carge_data";
            let table3 = "#loan_rate_data";
            let table4 = "#early_settlements";
            const resultRows = buildResultRows(data);
            $(table + " tbody").empty().append(resultRows);

            const resultRows2 = buildResultRows2(data);
            $(table2 + " tbody").empty().append(resultRows2);

            const resultRows3 = buildResultRows3(data);
            $(table3 + " tbody").empty().append(resultRows3);

            const resultRows4 = buildResultRows5(data, get_loan_amount);
            $(table4 + " tbody").empty().append(resultRows4);

        });

        function buildResultRows(data) {
            let max_loan_amount = data.max_loan_amount;
            let loan_amount = data.loan_amount;
            let resulttag = "";

            $.each(data.articles, function(key, dataItem) {
                resulttag += "<tr>";
                resulttag += "<td>" + ++key + "</td>";
                resulttag += "<td>" + dataItem.category.name + "</td>";
                resulttag += "<td>" + dataItem.sub_category.name + "</td>";
                resulttag += "<td>" + dataItem.gross_Weight + "</td>";
                resulttag += "<td>" + dataItem.net_Weight + "</td>";
                resulttag += "<td>" + dataItem.actual_ct.code + "</td>";
                resulttag += "<td>" + dataItem.densimeter_ct.code + "</td>";
                resulttag += "<td>";

                $.each(dataItem.conditions, function(index, condition) {
                    resulttag += condition.condition_names.name + "," + "<br>";
                });

                resulttag += "</td>";
                resulttag += "<td>" + dataItem.remark + "</td>";
                resulttag += "<th style='text-align: right;'>" + dataItem.max_value.toLocaleString('en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }) + "</th>";
                resulttag += "</tr>";
            });

            resulttag += "<tr>";
            resulttag += "<th colspan='8'></th>";
            resulttag += "<th>Total Max Amount</th>";
            resulttag += "<th style='text-align: right;'>" + max_loan_amount.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + "</th>";
            resulttag += "</tr>";

            resulttag += "<tr>";
            resulttag += "<th colspan='8'></th>";
            resulttag += "<th>Total Loan Amount</th>";
            resulttag += "<th style='text-align: right;'>" + loan_amount.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + "</th>";
            resulttag += "</tr>";

            return resulttag;
        }

        function buildResultRows2(data) {
            let resulttag = "";
            let loan_amount = data.loan_amount;

            $.each(data.product.charges, function(key, dataItem) {
                resulttag += "<tr>";
                resulttag += "<td>" + dataItem.charge.loan_charge + "</td>";

                if (dataItem.value_type === 'rate') {
                    resulttag += "<td>" + (dataItem.amount * loan_amount / 100) + "</td>";
                } else {
                    resulttag += "<td>" + dataItem.amount + "</td>";
                }

                resulttag += "</tr>";
            });

            return resulttag;
        }


        function buildResultRows3(data) {
            let resulttag = "";
            $.each(data.product.rates, function(key, dataItem) {
                resulttag += "<tr>";
                resulttag += "<td>" + dataItem.days_from + "</td>";
                resulttag += "<td>" + dataItem.days_to + "</td>";
                resulttag += "<td>" + dataItem.rate + "</td>";
                resulttag += "</tr>";
            });
            return resulttag;
        }

        function buildResultRows4(data) {
            let resulttag = "";
            let total = 0;
            let loan_amount = data.loan_amount;

            $.each(data.product.charges, function(key, dataItem) {
                let amount = dataItem.amount;

                if (dataItem.value_type === 'rate') {
                    amount = (amount * loan_amount / 100);
                }

                total += amount;

                resulttag += "<tr>";
                resulttag += "<td>" + dataItem.charge.loan_charge + "</td>";
                resulttag += "<td style='text-align: right;'>" +
                    amount.toLocaleString('en-US', {
                        minimumFractionDigits: 2,
                        maximumFractionDigits: 2
                    }) +
                    "</td>";
                resulttag += "</tr>";
            });

            resulttag += "<tr>";
            resulttag += "<th></th>";
            resulttag += "<th></th>";
            resulttag += "</tr>";
            resulttag += "<tr>";
            resulttag += "<th>Loan Amount</th>";
            resulttag += "<th style='text-align: right;'>" + loan_amount.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + "</th>";
            resulttag += "</tr>";
            resulttag += "<tr>";
            resulttag += "<th>Total Charges</th>";
            resulttag += "<th style='text-align: right;'>" + total.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + "</th>";
            resulttag += "</tr>";

            resulttag += "<tr>";
            resulttag += "<th>Cash Out Amount</th>";
            resulttag += "<th style='text-align: right;'>" + (parseFloat(loan_amount) - parseFloat(total)).toLocaleString(
                'en-US', {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2
                }) + "</th>";
            resulttag += "</tr>";
            return resulttag;
        }

        function buildResultRows5(data, get_loan_amount) {
            let resulttag = "";
            $.each(data.product.early_settlements, function(key, dataItem) {
                if (get_loan_amount >= dataItem.lower_range && get_loan_amount <= dataItem.upper_range) {
                    resulttag += "<tr>";
                    resulttag += "<td>" + dataItem.lower_range + "</td>";
                    resulttag += "<td>" + dataItem.upper_range + "</td>";
                    resulttag += "<td>" + dataItem.early_settlement_fee + "</td>";
                    resulttag += "</tr>";
                } else if (key === data.product.early_settlements.length - 1) {
                    // Execute this block only for the last element
                    resulttag += "<tr>";
                    resulttag += "<td>" + dataItem.lower_range + "</td>";
                    resulttag += "<td>" + dataItem.upper_range + "</td>";
                    resulttag += "<td>" + dataItem.early_settlement_fee + "</td>";
                    resulttag += "</tr>";
                }

            });
            return resulttag;
        }
    </script>
@endsection
