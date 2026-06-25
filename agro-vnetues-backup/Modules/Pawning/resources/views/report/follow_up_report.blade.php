@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
@lang('translation.basic-elements')
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Reports
@endslot
@slot('title')
Follow up list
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
<div class="modal fade" id="remarkModel" tabindex="-1" aria-labelledby="remarkModel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Follow up</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div><!-- end card header -->
                    <div class="card-body">
                        <form id="submitForm" method="POST" action="{{ route('pawning.reports.follow_up_save') }}">
                            @csrf
                            <input type="hidden" name="loan_id" id="loan_id">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Comment:</label>
                                        <textarea class="form-control" id="comment" name="comment"></textarea>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Next Follow Date:</label>
                                        <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly" name="next_follow_up_date" id="next_follow_up_date" placeholder="Date " required>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <br>
                                <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-striped table-bordered " id="follow_ups">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Loan Code</th>
                                <th scope="col">Follow Up Date</th>
                                <th scope="col">Next Follow Up Date</th>
                                <th scope="col">Remark</th>
                                <th scope="col">User</th>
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
                <h4 class="card-title mb-0 flex-grow-1">Follow up list</h4>
            </div><!-- end card header -->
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
            <div class="card table-responsive">
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Ticket Number</th>
                                <th scope="col">Granting Date</th>
                                <th scope="col">Customer Code</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">NIC</th>
                                <th scope="col">Address</th>
                                <th scope="col">Contact Number</th>
                                <th scope="col">Period (M)</th>
                                <th scope="col">Days</th>
                                <th scope="col">Status</th>
                                <th scope="col">Advance Amount</th>
                                <th scope="col">Interest</th>
                                <th scope="col">Interest Paid</th>
                                <th scope="col">OD</th>
                                <th scope="col">OD Paid</th>
                                <th scope="col">Other Charge</th>
                                <th scope="col">Other Charge Paid</th>
                                <th scope="col">Latter Charge</th>
                                <th scope="col">Latter Charge Paid</th>
                                <th scope="col">Total Amount</th>
                                <th scope="col">Gross Weight</th>
                                <th scope="col">Net Weight</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot></tfoot>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
@section('script')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script type="text/javascript">
    $(function() {
        var table = $('.data-table').DataTable({
            processing: true
            , serverSide: true
            , ajax: {
                url: "{{ route('pawning.reports.follow_ups') }}"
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
                    data: 'date'
                    , name: 'date'
                }
                , {
                    data: 'cus_code'
                    , name: 'cus_code'
                }
                , {
                    data: 'name_with_initial'
                    , name: 'name_with_initial'
                }
                , {
                    data: 'nic'
                    , name: 'nic'
                }
                , {
                    data: 'address'
                    , name: 'address'
                }
                , {
                    data: 'contact'
                    , name: 'contact'
                }
                , {
                    data: 'period'
                    , name: 'period'
                }
                , {
                    data: 'day_count'
                    , name: 'day_count'
                }
                , {
                    data: 'loan_status'
                    , name: 'loan_status'
                }
                , {
                    data: 'loan_amount'
                    , name: 'loan_amount'
                }
                , {
                    data: 'intrest'
                    , name: 'intrest'
                }
                , {
                    data: 'interest_paid'
                    , name: 'interest_paid'
                }
                , {
                    data: 'over_due'
                    , name: 'over_due'
                }
                , {
                    data: 'over_due_paid'
                    , name: 'over_due_paid'
                }
                , {
                    data: 'other_charge'
                    , name: 'other_charge'
                }
                , {
                    data: 'other_charge_paid'
                    , name: 'other_charge_paid'
                }
                , {
                    data: 'latter_charge'
                    , name: 'latter_charge'
                }
                , {
                    data: 'latter_charge_paid'
                    , name: 'latter_charge_paid'
                }
                , {
                    data: 'total_amount'
                    , name: 'total_amount'
                }
                , {
                    data: 'total_gross_weight'
                    , name: 'total_gross_weight'
                }
                , {
                    data: 'total_net_weight'
                    , name: 'total_net_weight'
                }
                , {
                    data: 'action'
                    , name: 'action'
                }
            ]
            // , "initComplete": function(settings, json) {
            //     // Call footerCallback only after DataTable is fully initialized
            //     if (json && json.data) {
            //         updateFooter(json.data);
            //     }
            // }
        });
        $("#search").on("click", function() {
            table.draw(); // Trigger DataTables redraw to apply the custom filters
        });
        // Move footerCallback outside of DataTable initialization
        // function updateFooter(data) {
        //     var totalLoanAmount = data.reduce(function(a, b) {
        //         var numericValue = parseFloat(b.loan_amount) || 0;
        //         return a + numericValue;
        //     }, 0);
        //     var totalIntrestAmount = data.reduce(function(a, b) {
        //         var numericValue = parseFloat(b.intrest) || 0;
        //         return a + numericValue;
        //     }, 0);
        //     var total_gross_weight = data.reduce(function(a, b) {
        //         var numericValue = parseFloat(b.total_gross_weight) || 0;
        //         return a + numericValue;
        //     }, 0);
        //     var total_net_weight = data.reduce(function(a, b) {
        //         var numericValue = parseFloat(b.total_net_weight) || 0;
        //         return a + numericValue;
        //     }, 0);
        //     // Create or select the footer element for the loan_amount column
        //     var footer = $('.data-table tfoot tr');

        //     // Check if the footer element exists
        //     if (footer.length > 0) {
        //         // If the footer row already exists, update the corresponding cell
        //         footer.find('td:eq(5)').html('Total Loan Amount: ' + totalLoanAmount);
        //     } else {
        //         // If the footer row doesn't exist, create a new row and cell
        //         var newFooterRow = $('<tr></tr>').appendTo($('.data-table tfoot'));
        //         $('<th colspan="11" align="right"></th>').html('Total').appendTo(newFooterRow);
        //         $('<th colspan="" align="right"></th>').html(parseFloat(totalLoanAmount).toLocaleString(undefined, {minimumFractionDigits: 2,maximumFractionDigits: 2})).appendTo(newFooterRow);
        //         $('<th colspan="1" align="right"></th>').html(parseFloat(totalIntrestAmount).toLocaleString(undefined, {minimumFractionDigits: 2,maximumFractionDigits: 2})).appendTo(newFooterRow);
        //         $('<th colspan="1" align="right"></th>').html(parseFloat(total_gross_weight).toLocaleString(undefined, {minimumFractionDigits: 2,maximumFractionDigits: 2})).appendTo(newFooterRow);
        //         $('<th colspan="1" align="right"></th>').html(parseFloat(total_net_weight).toLocaleString(undefined, {minimumFractionDigits: 2,maximumFractionDigits: 2})).appendTo(newFooterRow);
        //     }
        // }
    });
    $(document).on('click', '.btn-show', function() {
        var data = $(this).data('data');
        let loan_id = data;
        $('#loan_id').val(data);
        searchData(loan_id);
    });

    function searchData(loan_id) {
        $("#follow_ups tbody").empty();
        const url = '/reports/search_follow_up_details';
        const table = "#follow_ups";
        $.ajax({
            url: url
            , method: 'GET'
            , dataType: 'json'
            , data: {
                loan_id: loan_id
            , }
            , success: function(data) {
                const resultRows = buildResultRows(data);
                $(table + " tbody").empty().append(resultRows);
            }
            , error: function(xhr, status, error) {
                showErrorModal(JSON.parse(xhr.responseText).message);
            }
        });
    }
    function buildResultRows(data) {
        let resulttag = "";
        $.each(data.data, function(key, dataItem) {
        resulttag += "<tr>";
            resulttag += "<td>" + ++key + "</td>";
            resulttag += "<td>" + dataItem.loan.code + "</td>";
            resulttag += "<td>" + dataItem.date + "</td>";
            resulttag += "<td>" + (dataItem.next_follow_up_date ? dataItem.next_follow_up_date : "") + "</td>";
            resulttag += "<td>" + dataItem.remark + "</td>";
            resulttag += "<td>" + dataItem.user.name + "</td>";
            resulttag += "</tr>";
        });
        return resulttag;
    }
</script>
@endsection
