@extends('layouts.master')
@section('title')
    @lang('translation.pawning')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Product
        @endslot
        @slot('title')
            Create Product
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
                    <h4 class="card-title mb-0 flex-grow-1">Create Product</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="submitForm" method="POST" action="{{ route('pawning.pawning_product.store') }}">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="name" class=" col-form-label text-md-end text-start">Product Name</label>
                                     <input type="text" class="form-control col-md-4" id="name1" name="name" />
                            </div>
                        </div>
                        <fieldset>
                         <legend><h6>Priods</h6></legend>
                        <div id="row-container_period" class="mt-3 mb-1">
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label for="name" class=" col-form-label text-md-end text-start">Period
                                    </label>
                                    <select class="form-control" id="period_id" name="period_id[]">
                                        <option value="">--Select One--</option>
                                        @foreach ($period as $item)
                                            <option value="{{ $item->id }}"> {{ $item->period }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name" class="col-form-label text-md-end text-start">Advance Amount
                                        (22kt)</label>
                                    <input type="text" class="form-control col-md-4" id="advance_amount" name="advance_amount[]" />
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name" class="col-form-label text-md-end text-start">Interest
                                        Rate</label>
                                    <input type="text" class="form-control col-md-4" id="interest_rate" name="interest_rate[]" />
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name" class="col-form-label text-md-end text-start">OD Rate</label>
                                    <input type="text" class="form-control col-md-4" id="over_due_rate" name="over_due_rate[]" />
                                </div>
                                <div class="form-group col-md-1 text-right">
                                    <br>
                                    <button type="button" class="add-row-period btn btn-success mt-3 btn-sm"
                                        title="Add new item"><i class="ri-add-fill"></i></button>
                                    <button type="button" class="remove-row-period btn btn-danger mt-3 btn-sm"
                                        title="Remove item" disabled><i class="ri-subtract-line"></i></button>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend><h6>Early Settlement Fee</h6></legend>
                        <div id="row-container-early_settlement" class="mb-1">
                            <div class="row mb-2">
                                <div class="form-group col-md-3">
                                    <label for="name" class="col-form-label text-md-end text-start">Lower Range</label>
                                    <input type="text" class="form-control col-md-4" id="lower_range" name="lower_range[]" />
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name" class="col-form-label text-md-end text-start">Upper Range</label>
                                    <input type="text" class="form-control col-md-4" id="upper_range" name="upper_range[]" />
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name" class="col-form-label text-md-end text-start">Early Settlement
                                        Fee</label>
                                    <input type="text" class="form-control col-md-4" id="early_settlement_fee" name="early_settlement_fee[]" />
                                </div>
                                <div class="form-group col-md-1 text-right">
                                    <br>
                                    <button type="button" class="add-row-settlement btn btn-success mt-3 btn-sm"
                                        title="Add new item"><i class="ri-add-fill"></i></button>
                                    <button type="button" class="remove-row-settlement btn btn-danger mt-3 btn-sm"
                                        title="Remove item" disabled><i class="ri-subtract-line"></i></button>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend><h6>Charges</h6></legend>
                        <div class="row row mb-2">
                            <div class="form-group col-md-1" id="is_rate_check">
                                <label for="name" class="col-form-label text-md-end text-start" >Is Rate</label>
                                <input type="checkbox" class="" id="is_rate" name="is_rate" value="1"  />
                            </div>
                            <div class="form-group col-md-2" id="">
                                <label for="name" class="col-form-label text-md-end text-start">Is Cahrges</label>
                                <input type="checkbox" class="" id="is_charge" name="is_charge" value="1" checked />
                            </div>
                        </div>
                        <div id="row-container-charges" class="mt-3 mb-1" >
                            <div class="row">
                                <div class="form-group col-md-5">
                                    <label for="name" class="col-form-label text-md-end text-start">Charges
                                        Type</label>
                                    <select class="form-control" id="charjes_id" name="charjes_id[]">
                                        <option value="">--Select One--</option>
                                        @foreach ($charges as $item)
                                            <option value="{{ $item->id }}"> {{ $item->loan_charge }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-4">
                                    <label for="name" class="col-form-label text-md-end text-start" id="charges_id">Amount</label>
                                    <input type="text" class="form-control col-md-4" id="amount"
                                        name="amount[]" />
                                </div>
                                <div class="form-group col-md-1 text-right">
                                    <br>
                                    <button type="button" class="add-row-charges btn btn-success mt-3 btn-sm"
                                        title="Add new item"><i class="ri-add-fill"></i></button>
                                    <button type="button" class="remove-row-charges btn btn-danger mt-3 btn-sm"
                                        title="Remove item" disabled><i class="ri-subtract-line"></i></button>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                    <fieldset>
                        <legend><h6>Rates</h6></legend>
                        <div class="mt-3 mb-1">
                            <div class="row">
                                <div class="form-group col-md-3">
                                    <label for="name" class="col-form-label text-md-end text-start">Days From</label>
                                    <input type="text" class="form-control col-md-4" id="daysFrom"
                                        name="daysFrom[]" value="0" />
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name" class="col-form-label text-md-end text-start">Days To</label>
                                    <input type="text" class="form-control col-md-4" id="daysTo"
                                        name="daysTo[]" />
                                </div>
                                <div class="form-group col-md-2">
                                    <label for="name" class="col-form-label text-md-end text-start">Rate</label>
                                    <input type="text" class="form-control col-md-4" id="rate" name="rate[]" />
                                </div>
                                <div class="form-group col-md-1" id="is_bulk_check">
                                    <label for="name" class="col-form-label text-md-end text-start mt-5">Is
                                        Bulk</label>
                                    <input type="checkbox" class="" id="is_bulk" name="is_bulk" checked disabled />
                                </div>
                                <div class="form-group col-md-2" id="">
                                    <label for="name" class="col-form-label text-md-end text-start mt-5">Is
                                        Calculate</label>
                                    <input type="checkbox" class="" id="is_calculate" name="is_calculate" checked disabled/>
                                </div>
                            </div>
                        </div>
                    </fieldset>
                        <br />
                        <div class="row">
                            <button type="button" id="submitFormBtn" class="btn btn-primary" >Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script>
        $(document).ready(function() {
            var $container_period = $('#row-container_period');
            $(".add-row-period").click(function() {
                var $newRow = $('.row:first-child', $container_period).clone(true);

                // Clear values in cloned fields
                $newRow.find('input[type="text"]').val('');
                // Append the cloned row
                $container_period.append($newRow);
                // Enable remove button if there is more than one row
                $(".remove-row-period").prop('disabled', false);


            });

            $container_period.on('click', '.remove-row-period', function() {
                var $rows = $('.row', $container_period);
                if ($rows.length > 1) {
                    $(this).closest('.row').remove();
                    // Disable remove button if there is only one row
                    $(".remove-row-period").prop('disabled', $rows.length <= 2);
                }
            });

            // ***************************************
            var $early_settlement = $('#row-container-early_settlement');
            $(".add-row-settlement").click(function() {
                var $newRow = $('.row:first-child', $early_settlement).clone(true);
                // Clear values in cloned fields
                $newRow.find('input[type="text"]').val('');

                // Append the cloned row
                $early_settlement.append($newRow);

                // Enable remove button if there is more than one row
                $(".remove-row-settlement").prop('disabled', false);
            });

            $early_settlement.on('click', '.remove-row-settlement', function() {
                var $rows = $('.row', $early_settlement);
                if ($rows.length > 1) {
                    $(this).closest('.row').remove();
                    // Disable remove button if there is only one row
                    $(".remove-row-settlement").prop('disabled', $rows.length <= 2);
                }
            });
            // ***************************************
            var $early_charges = $('#row-container-charges');
            $(".add-row-charges").click(function() {
                var $newRow = $('.row:first-child', $early_charges).clone(true);
                // Clear values in cloned fields
                $newRow.find('input[type="text"]').val('');

                // Append the cloned row
                $early_charges.append($newRow);

                // Enable remove button if there is more than one row
                $(".remove-row-charges").prop('disabled', false);
            });

            $early_charges.on('click', '.remove-row-charges', function() {
                var $rows = $('.row', $early_charges);
                if ($rows.length > 1) {
                    $(this).closest('.row').remove();
                    // Disable remove button if there is only one row
                    $(".remove-row-charges").prop('disabled', $rows.length <= 2);
                }
            });
        });
        $(document).ready(function() {
            $("#is_rate").click(function() {
                if ($(this).is(":checked")) {
                    $("#is_charge").prop("checked", false);
                    $('#charges_id').text('Percentage');
                }
            });
        });
        $(document).ready(function() {
            $("#is_charge").click(function() {
                if ($(this).is(":checked")) {
                    $("#is_rate").prop("checked", false);
                    $('#charges_id').text('Amount');
                }
            });
        });

    </script>
@endsection
