@extends('layouts.master')
@section('title')
    @lang('translation.basic-elements')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Product
        @endslot
        @slot('title')
            Edit Product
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

        .text-danger-a {
            color: red;
        }
    </style>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Edit Product</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="submitForm" method="POST"
                          action="{{ route('business_loan.bl_products.update', ['bl_product' => $product->id]) }}">
                        @csrf
                        @method('put')
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="name" class=" col-form-label text-md-end text-start">Product
                                    Name <span class="text-danger-a">*</span></label>
                                <input type="text" class="form-control col-md-4" id="name" name="product_name"
                                       value="{{ $product->product_name }}" disabled/>
                            </div>
                        </div>
                        <fieldset>
                            <legend><h6>Facility Ranges</h6></legend>
                            <div id="row-container_period" class="mt-3 mb-1">
                                @foreach ($product->periods as $period)
                                    <div class="row">
                                        <div class="form-group col-md-3">
                                            <label for="name" class=" col-form-label text-md-end text-start">Period
                                            </label>
                                            <select class="form-control" id="period_id" name="period_id[]">
                                                <option value="">--Select One--</option>
                                                @foreach ($periods as $item)
                                                    <option value="{{ $item->id }}"
                                                            @if ($period->period_id==$item->id) selected @endif> {{ $item->period }}
                                                        - {{ $item->type }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label for="name" class="col-form-label text-md-end text-start">Lower
                                                Range</label>
                                            <input type="text" class="form-control col-md-4" id="lower_range"
                                                   name="lower_range[]" value="{{ $period->lower_range}}"/>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label for="name" class="col-form-label text-md-end text-start">Upper
                                                Range</label>
                                            <input type="text" class="form-control col-md-4" id="upper_range"
                                                   name="upper_range[]" value="{{ $period->upper_range}}"/>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label for="name" class="col-form-label text-md-end text-start">Interest
                                                Rate</label>
                                            <input type="text" class="form-control col-md-4" id="interest_rate"
                                                   name="interest_rate[]" value="{{ $period->interest_rate}}"/>
                                        </div>
                                        <div class="form-group col-md-2">
                                            <label for="name" class="col-form-label text-md-end text-start">OD
                                                Rate</label>
                                            <input type="text" class="form-control col-md-4" id="over_due_rate"
                                                   name="over_due_rate[]" value="{{ $period->od_rate}}"/>
                                        </div>
                                        <div class="form-group col-md-1 text-right">
                                            <br>
                                            <button type="button" class="add-row-period btn btn-success mt-3 btn-sm"
                                                    title="Add new item"><i class="ri-add-fill"></i></button>
                                            <button type="button" class="remove-row-period btn btn-danger mt-3 btn-sm"
                                                    title="Remove item" disabled><i class="ri-subtract-line"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend><h6>Charges</h6></legend>

                            <div id="row-container-charges" class="mt-3 mb-1">
                                @foreach ($product->charges as $charge)
                                    <div class="row">
                                        <div class="form-group col-md-4">
                                            <label for="name" class="col-form-label text-md-end text-start">Charges
                                                Type</label>
                                            <select class="form-control" id="charjes_id" name="charjes_id[]">
                                                <option value="">--Select One--</option>
                                                @foreach ($charges as $item)
                                                    <option value="{{ $item->id }}"
                                                            @if ($charge->charge_id==$item->id) selected @endif> {{ $item->loan_charge }}
                                                    </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="form-group col-md-4">
                                            <label for="name" class="col-form-label text-md-end text-start"
                                                   id="charges_id">Value</label>
                                            <input type="text" class="form-control col-md-4" id="value"
                                                   name="value[]" value="{{$charge->value}}"/>
                                        </div>
                                        <div class="form-group col-md-1 mt-5 " id="is_rate_check">
                                            <label for="name" class="col-form-label text-md-end text-start">Is
                                                Rate</label>
                                            <input class="" type="checkbox" name="value_type[]" value="rate"
                                                   @if ($charge->value_type=="rate") checked @endif>
                                        </div>
                                        <div class="form-group col-md-2 mt-5" id="">
                                            <label for="name" class="col-form-label text-md-end text-start">Is
                                                Amount</label>
                                            <input class="form-check-input" type="checkbox" name="value_type[]"
                                                   value="amount" @if ($charge->value_type=="amount") checked
                                                   @endif id="flexRadioDefault2">
                                        </div>
                                        <div class="form-group col-md-1 text-right">
                                            <br>
                                            <button type="button" class="add-row-charges btn btn-success mt-3 btn-sm"
                                                    title="Add new item"><i class="ri-add-fill"></i></button>
                                            <button type="button" class="remove-row-charges btn btn-danger mt-3 btn-sm"
                                                    title="Remove item" disabled><i class="ri-subtract-line"></i>
                                            </button>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend><h6>Compulsory Savings</h6></legend>
                            <div class="mt-3 mb-1">
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label for="name" class="col-form-label text-md-end text-start">Amount</label>
                                        <input type="text" class="form-control col-md-4" id="saving_amount"
                                               name="saving_amount" value="{{ $product->savings[0]->amount }}"/>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <br/>
                        <div class="row">
                            <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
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
        $(document).ready(function () {
            var $container_period = $('#row-container_period');
            $(".add-row-period").click(function () {
                var $newRow = $('.row:first-child', $container_period).clone(true);

                // Clear values in cloned fields
                $newRow.find('input[type="text"]').val('');
                // Append the cloned row
                $container_period.append($newRow);
                // Enable remove button if there is more than one row
                $(".remove-row-period").prop('disabled', false);


            });

            $container_period.on('click', '.remove-row-period', function () {
                var $rows = $('.row', $container_period);
                if ($rows.length > 1) {
                    $(this).closest('.row').remove();
                    // Disable remove button if there is only one row
                    $(".remove-row-period").prop('disabled', $rows.length <= 2);
                }
            });

            // ***************************************
            var $early_settlement = $('#row-container-early_settlement');
            $(".add-row-settlement").click(function () {
                var $newRow = $('.row:first-child', $early_settlement).clone(true);
                // Clear values in cloned fields
                $newRow.find('input[type="text"]').val('');

                // Append the cloned row
                $early_settlement.append($newRow);

                // Enable remove button if there is more than one row
                $(".remove-row-settlement").prop('disabled', false);
            });

            $early_settlement.on('click', '.remove-row-settlement', function () {
                var $rows = $('.row', $early_settlement);
                if ($rows.length > 1) {
                    $(this).closest('.row').remove();
                    // Disable remove button if there is only one row
                    $(".remove-row-settlement").prop('disabled', $rows.length <= 2);
                }
            });
            // ***************************************
            var $early_charges = $('#row-container-charges');
            $(".add-row-charges").click(function () {
                var $newRow = $('.row:first-child', $early_charges).clone(true);
                // Clear values in cloned fields
                $newRow.find('input[type="text"]').val('');

                // Append the cloned row
                $early_charges.append($newRow);

                // Enable remove button if there is more than one row
                $(".remove-row-charges").prop('disabled', false);
            });

            $early_charges.on('click', '.remove-row-charges', function () {
                var $rows = $('.row', $early_charges);
                if ($rows.length > 1) {
                    $(this).closest('.row').remove();
                    // Disable remove button if there is only one row
                    $(".remove-row-charges").prop('disabled', $rows.length <= 2);
                }
            });
        });


    </script>
@endsection
