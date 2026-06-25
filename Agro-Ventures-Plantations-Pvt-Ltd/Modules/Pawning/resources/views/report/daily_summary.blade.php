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
Daily Summary
@endslot
@endcomponent
<style>
    fieldset {
        border: 3px solid #ccc;
        margin: 10px 0;
        padding: 15px;
        border-radius: 5px;
    }

    .disabled-div {
        pointer-events: none;
    }
</style>
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Daily Summary</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3 ">
                        <div class="form-group">
                            <input type="text" class="form-control flatpickr-input active" data-provider="flatpickr"
                                data-date-format="Y-m-d" readonly="readonly" name="date" id="date" placeholder="Date"
                                required>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                        <button type="button" onclick="searchReport();" class="btn btn-info" id="new_loan">Search
                        </button>
                        </div>
                    </div>
                </div>
            </div>
            <hr>
            <div class="card-body">
                <fieldset>
                    <div class="row " id="disabled-div">
                        <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">Branch</label>
                            <input type="text" readonly class="form-control col-md-4" id="branch_id" name="" />
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">No of Tickets</label>
                            <input type="text" readonly class="form-control col-md-4" id="no_of_tickets" name="" />
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">Granting loan amount
                            </label>
                            <input type="text" readonly class="form-control col-md-4" id="granting_amount" name="" />
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">No of Receipt
                            </label>
                            <input type="text" readonly class="form-control col-md-4" id="no_of_receipt" name="" />
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">Total Receipt Amount
                            </label>
                            <input type="text" readonly class="form-control col-md-4" id="total_receipt_amount" name="" />
                        </div>
                    </div>
                </fieldset>
                <fieldset>
                    <legend>
                        <h5>Redemption</h6>
                    </legend>
                    <div class="row " id="disabled-div">
                        <div class="form-group col-md-6">
                            <label for="name" class=" col-form-label text-md-end text-start">Settlement Amount</label>
                            <input type="text" readonly class="form-control col-md-4" id="settlement_amount" name="" />
                        </div>
                        <div class="form-group col-md-6">
                            <label for="name" class=" col-form-label text-md-end text-start">No of Tickets</label>
                            <input type="text" readonly class="form-control col-md-4" id="settlement_no_tickets" name="" />
                        </div>
                    </div>
                </fieldset>
                <fieldset>
                    <div class="row " id="disabled-div">
                        <div class="form-group col-md-3">
                            <label for="name" class=" col-form-label text-md-end text-start">Renew</label>
                            <input type="text" readonly class="form-control col-md-4" id="renew_loan" name="" />
                        </div>
                        <div class="form-group col-md-3">
                            <label for="name" class=" col-form-label text-md-end text-start">Enhance</label>
                            <input type="text" readonly class="form-control col-md-4" id="enhance_loan" name="" />
                        </div>
                        <div class="form-group col-md-2">
                            <label for="name" class=" col-form-label text-md-end text-start">OD</label>
                            <input type="text" readonly class="form-control col-md-4" id="over_due" name="" />
                        </div>
                        <div class="form-group col-md-2">
                            <label for="name" class=" col-form-label text-md-end text-start">Other Charge</label>
                            <input type="text" readonly class="form-control col-md-4" id="total_other_charge" name="" />
                        </div>
                        <div class="form-group col-md-2">
                            <label for="name" class=" col-form-label text-md-end text-start">Latter Charge</label>
                            <input type="text" readonly class="form-control col-md-4" id="total_latter_charge" name="" />
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>
                        <h5>Balance</h6>
                    </legend>
                    <div class="row " id="disabled-div">
                        <div class="form-group col-md-6">
                            <label for="name" class=" col-form-label text-md-end text-start">Capital</label>
                            <input type="text" readonly class="form-control col-md-4" id="capital_blance" name="" />
                        </div>
                        {{-- <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">No of Tickets</label>
                            <input type="text" readonly class="form-control col-md-4" id="no_of_tickets_capital" name="" />
                        </div> --}}
                        <div class="form-group col-md-6">
                            <label for="name" class=" col-form-label text-md-end text-start">Weight</label>
                            <input type="text" readonly class="form-control col-md-4" id="balance_weight" name="" />
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <div class="row " id="disabled-div">
                        <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">Portfolio</label>
                            <input type="text" readonly class="form-control col-md-4" id="portfolio" name="" />
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">Wave off Interest</label>
                            <input type="text" readonly class="form-control col-md-4" id="wave_off_interet" name="" />
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">Loan Charges</label>
                            <input type="text" readonly class="form-control col-md-4" id="serviceCharges" name="" />
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">Interest</label>
                            <input type="text" readonly class="form-control col-md-4" id="interest" name="" />
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">Early Settlement Fee</label>
                            <input type="text" readonly class="form-control col-md-4" id="other_charges" name="" />
                        </div>
                    </div>
                </fieldset>

                <fieldset>
                    <legend>
                        <h5>Outstanding</h6>
                    </legend>
                    <div class="row " id="disabled-div">
                        <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">Capital Outstanding</label>
                            <input type="text" readonly class="form-control col-md-4" id="capitalOutstanding" name="" />
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">No of Tickets</label>
                            <input type="text" readonly class="form-control col-md-4" id="outstanding_tickets" name="" />
                        </div>
                        <div class="form-group col-md-4">
                            <label for="name" class=" col-form-label text-md-end text-start">Weight</label>
                            <input type="text" readonly class="form-control col-md-4" id="outstanding_Weight" name="" />
                        </div>
                    </div>
                </fieldset>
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
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script type="text/javascript">
    function searchReport() {
            $("#table_data tbody").empty();
            const url = '/reports/pawning_daily_summary';
            const table = "#table_data";
            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                data: {
                    date: $('#date').val(),
                    branch: $('#search_branch').val(),
                },
                success: function (data) {

                    $('#no_of_tickets').val(data.no_of_tickets);
                    $('#granting_amount').val(parseFloat(data.granting_amount).toFixed(2));
                    $('#settlement_amount').val(data.settlement_amount);
                    $('#settlement_no_tickets').val(data.settlement_no_tickets);
                    $('#branch_id').val(data.branch_name);
                    $('#renew_loan').val(data.renew_loan);
                    $('#enhance_loan').val(data.enhance_loan);
                    $('#over_due').val(data.over_due);
                    $('#capital_blance').val(data.capital_blance);
                    $('#no_of_tickets_capital').val(data.no_of_tickets_capital);
                    $('#balance_weight').val(data.balance_weight);
                    $('#no_of_receipt').val(data.no_of_receipt);
                    $('#total_receipt_amount').val(data.total_receipt_amount);
                    $('#wave_off_interet').val(data.wave_off_interet);
                    $('#serviceCharges').val(data.serviceCharges);
                    $('#interest').val(data.interest);
                    $('#other_charges').val(data.other_charges);
                    $('#capitalOutstanding').val(data.capitalOutstanding);
                    $('#outstanding_tickets').val(data.outstanding_tickets);
                    $('#outstanding_Weight').val(data.outstanding_Weight);
                    $('#portfolio').val(data.portfolio);
                    $('#total_other_charge').val(data.total_other_charge);
                    $('#total_latter_charge').val(data.total_latter_charge);

                },
                error: function (xhr, status, error) {
                    if (xhr.status === 422) {
                        var errorMessage = xhr.responseJSON
                        .message; // Assuming the server sends an error message in the response
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                            'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                            '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                            errorMessage + ' !</h4>' + '</div>' + '</div>',
                        showCancelButton: true,
                        showConfirmButton: false,
                        cancelButtonClass: 'btn btn-primary',
                        cancelButtonText: 'Dismiss',
                        buttonsStyling: false,
                        showCloseButton: true
                    }).then(() => {
                        // location.reload();
                    });
                }
             }
            });

        }
</script>
@endsection
