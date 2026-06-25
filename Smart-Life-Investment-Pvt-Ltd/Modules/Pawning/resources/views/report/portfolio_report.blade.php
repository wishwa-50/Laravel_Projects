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
Loans
@endslot
@slot('title')
 Portfolio Report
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
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1"> Portfolio Report</h4>
            </div><!-- end card header -->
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
            <div class="card table-responsive">
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Ticket Number</th>
                                <th scope="col">Transaction Date</th>
                                <th scope="col">Customer Code</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">NIC</th>
                                <th scope="col">Address</th>
                                <th scope="col">Contact Number</th>
                                <th scope="col">Period (M)</th>
                                <th scope="col">Scheme</th>
                                <th scope="col">Advance Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <tr>
                                <th colspan="10" style="text-align:right">Total :</th>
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
    $(function() {
           var table = $('.data-table').DataTable({dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
            processing: true
            , serverSide: true,
            ajax: {
            url: "{{ route('pawning.reports.portfolio_report') }}",
                data: function (d) {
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
                    data: 'scheme'
                    , name: 'scheme'
                }
                , {
                    data: 'loan_amount'
                    , name: 'loan_amount'
                }
            ]
            , footerCallback: function(row, data, start, end, display) {
            var api = this.api();
            var totalLoanAmount = api
                .column(10, { page: 'current' })
                .data()
                .reduce(function(acc, val) {
                    return acc + parseFloat(val);
                }, 0);
            $(api.column(10).footer()).html(totalLoanAmount.toFixed(2));
        }
        });
        $("#search").on("click", function() {
            table.draw();
        });
    });

</script>
@endsection
