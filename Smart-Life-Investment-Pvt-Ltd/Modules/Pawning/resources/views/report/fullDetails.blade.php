@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
@lang('translation.pawning')
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Reports
@endslot
@slot('title')
Full Details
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
<div class="modal fade" data-bs-backdrop="static" id="loanContentModal" tabindex="-1" aria-labelledby="loanContentModalLabel" aria-hidden="true">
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
                                <div class="form-group col-md-4">
                                    <label for="name" class=" col-form-label text-md-end text-start">Loan Code
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="loan_code" name="loan_code" />
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="name" class=" col-form-label text-md-end text-start">Customer Code
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="customer_code" name="customer_code" />
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="name" class=" col-form-label text-md-end text-start">NIC
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="nic" name="nic" />
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Customer Name
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="customer_name" name="customer_name" />
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Customer Contact No
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="contact_number" name="contact_number" />
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Product
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="product_id" name="product_id" />
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Interest Rate
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="interest" name="interest" />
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
                                    <input type="text" class="form-control col-md-4" id="type_id" name="type_id" />

                                </div>
                            </div>
                        </fieldset>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Articles Details</h4>
                </div><!-- end card header -->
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
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Payments Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <table class="table table-striped table-bordered " id="loan_payment_data">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Receipt No</th>
                                <th scope="col">Type</th>
                                <th scope="col">Date Time</th>
                                <th scope="col">Capital</th>
                                <th scope="col">Interest</th>
                                <th scope="col">OD</th>
                                <th scope="col">Early Settlement Fee</th>
                                <th scope="col">Total</th>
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
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Loans</h4>
            </div><!-- end card header -->
            <div class="card-body">
                {{-- @can('create-loan')
                <a href="{{ route('loans.create') }}" class="btn btn-success btn-sm my-2"><i class="bi bi-plus-circle"></i> Add New Loan</a>
                @endcan --}}
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="cus_nic" name="nic" placeholder="Customer NIC">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="cus_loan_code" name="loan_code" placeholder="Loan Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="cus_code" name="customer_code" placeholder="Customer Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly" name="dateFrom" id="from" placeholder="Date From" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly" name="dateTo" id="to" placeholder="Date To" required>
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
                                <th scope="col">Customer Code</th>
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
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
{{-- yajra dataTables --}}
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script type="text/javascript">
    $(document).ready(function() {
           var table = $('.data-table').DataTable({dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
            processing: true
            , serverSide: true
            , ajax: {
                url: "{{ route('pawning.reports.fulldetails') }}"
                , data: function(d) {
                    // Include custom filters in the AJAX request
                    d.nic = $('#cus_nic').val();
                    d.loan_code = $('#cus_loan_code').val();
                    d.customer_code = $('#cus_code').val();
                    d.from = $('#from').val();
                    d.to = $('#to').val();
                }
            }
            , columns: [{
                    data: 'id'
                    , name: 'id'
                }, {
                    data: 'code'
                    , name: 'code'
                }
                , {
                    data: 'customer_code'
                    , name: 'customer_code'
                },

                {
                    data: 'name_with_initial'
                    , name: 'name_with_initial'
                }, {
                    data: 'nic'
                    , name: 'nic'
                }, {
                    data: 'product_name'
                    , name: 'product_name'
                }, {
                    data: 'max_loan_amount'
                    , name: 'max_loan_amount'
                }, {
                    data: 'loan_amount'
                    , name: 'loan_amount'
                }, {
                    data: 'interest_amount'
                    , name: 'interest_amount'
                }, {
                    data: 'created_date'
                    , name: 'created_date'
                }, {
                    data: 'loan_status'
                    , name: 'loan_status'
                }
                , {
                    data: 'is_approved'
                    , name: 'is_approved'
                }
                , {
                    data: 'is_cash_issue'
                    , name: 'is_cash_issue'
                }, {
                    data: 'action'
                    , name: 'action'
                    , orderable: false
                    , searchable: false
                }
            , ]
        , });

        $("#search").on("click", function() {
            table.draw(); // Trigger DataTables redraw to apply the custom filters
        });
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
        let table5 = "#loan_payment_data";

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

        const resultRows4 = buildResultRows4(data, get_loan_amount);
        $(table4 + " tbody").empty().append(resultRows4);

        const resultRows5 = buildResultRows5(data.code);
        $(table5 + " tbody").empty().append(resultRows5);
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
                minimumFractionDigits: 2
                , maximumFractionDigits: 2
            }) + "</th>";
            resulttag += "</tr>";
        });

        resulttag += "<tr>";
        resulttag += "<th colspan='8'></th>";
        resulttag += "<th>Total Max Amount</th>";
        resulttag += "<th style='text-align: right;'>" + max_loan_amount.toLocaleString('en-US', {
            minimumFractionDigits: 2
            , maximumFractionDigits: 2
        }) + "</th>";
        resulttag += "</tr>";

        resulttag += "<tr>";
        resulttag += "<th colspan='8'></th>";
        resulttag += "<th>Total Loan Amount</th>";
        resulttag += "<th style='text-align: right;'>" + loan_amount.toLocaleString('en-US', {
            minimumFractionDigits: 2
            , maximumFractionDigits: 2
        }) + "</th>";
        resulttag += "</tr>";

        return resulttag;
    }

    function buildResultRows2(data) {

        let resulttag = "";
        let loan_amount = data.loan_amount;
        if (data.product.charge_status == 0) {
            $.each(data.product.charges, function(key, dataItem) {
                resulttag += "<tr>";
                resulttag += "<td>" + dataItem.charge.loan_charge + "</td>";
                resulttag += "<td>" + dataItem.amount + "</td>";
                resulttag += "</tr>";
            });
            return resulttag;
        } else if (data.product.charge_status == 1) {
            $.each(data.product.charges, function(key, dataItem) {
                resulttag += "<tr>";
                resulttag += "<td>" + dataItem.charge.loan_charge + "</td>";
                resulttag += "<td>" + dataItem.amount * loan_amount / 100 + "</td>";
                resulttag += "</tr>";
            });
            return resulttag;
        }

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

    function buildResultRows4(data, get_loan_amount) {
        let resulttag = "";
        $.each(data.product.early_settlements, function(key, dataItem) {
            if (get_loan_amount >= dataItem.lower_range && get_loan_amount <= dataItem.upper_range) {
                resulttag += "<tr>";
                resulttag += "<td>" + dataItem.lower_range + "</td>";
                resulttag += "<td>" + dataItem.upper_range + "</td>";
                resulttag += "<td>" + dataItem.early_settlement_fee + "</td>";
                resulttag += "</tr>";
            }

        });
        return resulttag;
    }

    function buildResultRows5(data) {
        $("#loan_payment_data tbody").empty();
        const url = '/reports/search_receipt_details';
        const table = "#loan_payment_data";
        $.ajax({
            url: url
            , method: 'GET'
            , dataType: 'json'
            , data: {
                loan_code: data
            , }
            , success: function(data) {
                const resultRows = buildResultRowsPayments(data);
                $(table + " tbody").empty().append(resultRows);
            }
            , error: function(xhr, status, error) {
                showErrorModal(JSON.parse(xhr.responseText).message);
            }
        });
    }

    function buildResultRowsPayments(data) {
        let resulttag = "";
        var totalCapital = 0;
        var totalInterest = 0;
        var totalOD = 0;
        var early_settlement_fee = 0;
        $.each(data.receiptDetails, function(key, receiptDetails) {
            totalCapital += receiptDetails.capital_amount;
            totalInterest += receiptDetails.interest_amount;
            totalOD += receiptDetails.od_amount;
            early_settlement_fee += receiptDetails.early_settlement_fee;
            var trans_type = "";
            if (receiptDetails.transaction_type == "PP") {
                trans_type = "Part Payment";
            } else if (receiptDetails.transaction_type == "MI") {
                trans_type = "Payment";
            }
            resulttag += "<tr>";
            resulttag += "<td>" + receiptDetails.id + "</td>";
            resulttag += "<td>" + trans_type + "</td>";
            resulttag += "<td>" + receiptDetails.created_date + "</td>";
            resulttag += "<td align='right'>" + parseFloat(receiptDetails.capital_amount).toFixed(2) + "</td>";
            resulttag += "<td align='right'>" + parseFloat(receiptDetails.interest_amount).toFixed(2) + "</td>";
            resulttag += "<td align='right'>" + parseFloat(receiptDetails.od_amount).toFixed(2) + "</td>";
            resulttag += "<td align='right'>" + parseFloat(receiptDetails.early_settlement_fee).toFixed(2) + "</td>";
            resulttag += "<td align='right'>" + parseFloat(receiptDetails.transaction_amount).toFixed(2) + "</td>";
            resulttag += "</tr>";
        });
        resulttag += "<tr>";
        resulttag += "<td colspan='3' align='right'><b>Total</b></td>";
        resulttag += "<td align='right'><b>" + parseFloat(totalCapital).toFixed(2) + "</b></td>";
        resulttag += "<td align='right'><b>" + parseFloat(totalInterest).toFixed(2) + "</b></td>";
        resulttag += "<td align='right'><b>" + parseFloat(totalOD).toFixed(2) + "</b></td>";
        resulttag += "<td align='right'><b>" + parseFloat(early_settlement_fee).toFixed(2) + "</b></td>";
        resulttag += "<td align='right'><b>" + parseFloat(totalCapital + totalInterest + totalOD).toFixed(2) + "</b></td>";
        resulttag += "</tr>";
        return resulttag;
    }

</script>
@endsection
