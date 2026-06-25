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
Pawning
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
<div class="modal fade" data-bs-backdrop="static" id="remarkModel" tabindex="-1" aria-labelledby="remarkModel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header align-items-center d-flex">
                        <h4 class="card-title mb-0 flex-grow-1">Follow up</h4>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div><!-- end card header -->
                    <div class="card-body">
                        <form id="submitForm" method="POST" action="">
                            @csrf
                            <input type="hidden" name="loan_id" id="loan_id">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Comment:</label>
                                        <textarea class="form-control" id="comment" name="comment"></textarea>
                                    </div>
                                </div>
                            </div>
                            <div>
                                <div class="modal-footer m-2">
                                    <button type="button" class="btn btn-primary" onclick="submitForm()">Save</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <table class="table table-striped table-bordered " id="follow_ups">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Loan Code</th>
                                <th scope="col">Follow Up Date</th>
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
                                <th scope="col">Total Amount</th>
                                <th scope="col">Gross Weight</th>
                                <th scope="col">Net Weight</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr class="odd"><td class="sorting_1">14</td><td>L/PW/UH/000014</td><td>2024-02-01 15:51:38</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>922554203V</td><td>10, Dham Mawatha Ampara</td><td>0719365049</td><td>1</td><td>0</td><td><span class="badge bg-primary">Active</span></td><td>200000</td><td>0.00</td><td>633.33</td><td>0.00</td><td>199,350.01</td><td>16</td><td>16</td><td> <button data-bs-toggle="modal" data-bs-target="#remarkModel" class="btn btn-info btn-sm btn-show" data-data="14">Follow up</button></td></tr>
                        </tbody>
                        <tfoot></tfoot>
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

    $(document).on('click', '.btn-show', function() {
        var data = $(this).data('data');
        let loan_id = data;
        $('#loan_id').val(data);
        searchData(loan_id);
    });

    function searchData(loan_id){
        $("#follow_ups tbody").empty();
            const url = '/reports/search_follow_up_details';
            const table = "#follow_ups";
            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                data: {
                    loan_id: loan_id,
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

        $.each(data.data, function(key, dataItem) {
            resulttag += "<tr>";
            resulttag += "<td>" + ++key + "</td>";
            resulttag += "<td>" + dataItem.loan.code + "</td>";
            resulttag += "<td>" + dataItem.date + "</td>";
            resulttag += "<td>" + dataItem.remark + "</td>";
            resulttag += "<td>" + dataItem.user.name + "</td>";
            resulttag += "</tr>";
        });
        return resulttag;
    }
</script>
@endsection
