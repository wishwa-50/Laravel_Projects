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
    Payment
    @endslot
    @slot('title')
    Payment Cancel
    @endslot
    @endcomponent
    <div class="modal fade" data-bs-backdrop="static" id="loanApproveModal" tabindex="-1" aria-labelledby="loanApproveModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="loanApproveModalLabel">Payment Cancel</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitForm" method="POST" action="">
                    @csrf
                    <input type="hidden" name="id" id="payment_id">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Reason:</label>
                                <textarea class="form-control" id="reason" name="reason"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" onclick="submitForm()">Save</button>
            </div>
        </div>
    </div>
  </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Payment Cancel</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <input type="text" class="form-control" id="loan_code" name="loan_code"
                                       placeholder="Loan Code" value="">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <input type="text" class="form-control" id="receipt_no" name="receipt_no"
                                       placeholder="Receipt No" value="">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="button" onclick="searchReport();" class="btn btn-info" id="new_loan">Search
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table" id='table_data'>
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Receipt No</th>
                            <th scope="col">Loan Code</th>
                            <th scope="col">Customer Code</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Type</th>
                            <th scope="col">Date Time</th>
                            <th scope="col">Capital</th>
                            <th scope="col">Interest</th>
                            <th scope="col">OD</th>
                            <th scope="col">Total</th>
                            <th scope="col">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                            <tbody><tr><td>9</td><td>L/PW/UH/000004</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>Payment</td><td>2024-01-28T09:11:13.000000Z</td><td align="right">0.00</td><td>316.67</td><td>0</td><td>316.67</td><td><button data-bs-toggle="modal" data-bs-target="#loanApproveModal" class="btn btn-danger btn-sm btn-cancel" data-id="9">Cancel</button></td></tr></tbody>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
    <!--end row-->
@endsection
@section('script')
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
        function searchReport() {
            $("#table_data tbody").empty();
            const url = '/payments/list';
            const table = "#table_data";
            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                data: {
                    code: $('#loan_code').val(),
                    receipt_no:$('#receipt_no').val()
                },
                success: function (data) {
                    const resultRows = buildResultRows(data);
                    $(table + " tbody").empty().append(resultRows);
                },
                error: function (xhr, status, error) {
                    showErrorModal(JSON.parse(xhr.responseText).message);
                }
            });

        }
        function buildResultRows(data) {
            let resulttag = "";

            $.each(data.data, function (key, receiptDetails) {
                var trans_type = "";
                if (receiptDetails.transaction_type == "PP") {
                    trans_type = "Part Payment";
                } else if (receiptDetails.transaction_type == "MI") {
                    trans_type = "Payment";
                }
                resulttag += "<tr>";
                resulttag += "<td>" + receiptDetails.receipt_no + "</td>";
                resulttag += "<td>" + receiptDetails.loan.code + "</td>";
                resulttag += "<td>" + receiptDetails.loan.customer.code + "</td>";
                resulttag += "<td>" + receiptDetails.loan.customer.name_with_initial + "</td>";
                resulttag += "<td>" + trans_type + "</td>";
                resulttag += "<td>" + receiptDetails.created_at + "</td>";
                resulttag += "<td align='right'>" + parseFloat(receiptDetails.capital_amount).toFixed(2) + "</td>";
                resulttag += "<td>" + receiptDetails.interest_amount + "</td>";
                resulttag += "<td>" + receiptDetails.od_amount + "</td>";
                resulttag += "<td>" + receiptDetails.transaction_amount + "</td>";
                resulttag += "<td>";
                resulttag += "<button data-bs-toggle='modal' data-bs-target='#loanApproveModal' class='btn btn-danger btn-sm btn-cancel' data-id='" + receiptDetails.id + "'>Cancel</button>";
                resulttag += "</td>";

                resulttag += "</tr>";
            });
            return resulttag;
        }

        $(document).on('click', '.btn-cancel', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            $('#payment_id').val(id);
        });
    </script>
@endsection
