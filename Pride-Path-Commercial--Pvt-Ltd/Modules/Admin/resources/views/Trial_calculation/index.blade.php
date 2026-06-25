@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }

    .d-flex>.btn {
        margin-right: 5px;
        /* Adjust spacing between buttons */
    }

</style>
{{-- yajra dataTables --}}
@section('title')
Trial Calculation
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Micro Loan
@endslot
@slot('li_2')
Application
@endslot
@slot('title')
Trial Calculation
@endslot
@endcomponent
<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Facility Trial Calculation</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <form id="submitForm" method="POST" action="">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Main Product <span class="text-danger">*</span>:</label>
                                <select name="main_product_id" id="main_product_id" class="form-control js-select2">
                                    <option value=""> Choose</option>
                                    @foreach ($mainProduct as $key =>$product)
                                    <option value="{{ $product->id }}">{{ $product->main_product }} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Product <span class="text-danger">*</span>:</label>
                                <select name="product_id" id="product_id" class="form-control js-select2">
                                    <option value=""> Choose</option>
                                    @foreach ($products as $key =>$product)
                                    <option value="{{ $product->id }}">{{ $product->product_name }} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Period <span class="text-danger">*</span>:</label>
                                <select name="periods" id="periods" class="form-control js-select2">
                                    <option value=""> Choose</option>
                                </select>
                            </div>
                            <input type="hidden" name="" id="product_period">
                        </div>


                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="interest_rate" class="col-form-label">Interest Rate (%) <span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="interest_rate" id="interest_rate">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="repayment_type" class="col-form-label">Repayment Type <span class="text-danger">*</span> :</label>
                                <select name="repayment_type" id="repayment_type" class="form-control js-select2">
                                    <option value=""> Choose</option>
                                    <option value="weekly">Weekly</option>
                                    <option value="monthly">Monthly</option>
                                    <option value="by_weekly">By_weekly</option>
                                    <option value="daily">Daily</option>
                                </select>
                            </div>
                        </div>


                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="no_of_installment" class="col-form-label">No of Installment <span class="text-danger">*</span> :</label>
                                <input type="number" class="form-control" name="no_installment" id="no_of_installment" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="facility_amount" class="col-form-label">Facility Amount <span class="text-danger">*</span> :</label>
                                <input type="number" class="form-control" name="facility_amount" id="facility_amount">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="installment_value" class="col-form-label">Total Amount <span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="total_amount" id="total_amount" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="total_interest_amount" class="col-form-label">Total Interest Amount <span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" name="total_interest_amount" id="total_interest_amount" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="installment_value" class="col-form-label">Installment Amount <span class="text-danger">*</span> :</label>
                                <input type="number" class="form-control" name="installment" id="installment_value" readonly>
                            </div>
                            <input type="hidden" name="od_rate" id="od_rate" value="0">
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
@section('script')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script type="text/javascript">
    $(document).on('change', '#product_id', function() {
        var product_id = $(this).val();
        var url = '/admin/get_product_details';
        $.ajax({
            type: 'GET'
            , url: url
            , data: {
                product_id: product_id
            }
            , success: function(response) {
                var periods = $('#periods');
                periods.empty();
                periods.append(
                    '<option value="">--Select One--</option>');
                $.each(response.periods, function(index, option) {
                    periods.append('<option value="' + option.period_data.id + '">' + option.period_data.period + '-' + option.period_data.type +
                        '</option>');
                });
            }
            , error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
            }
        });
    });
    $(document).on('change', '#periods', function() {
        var period_id = $(this).val();
        var product_id = $('#product_id').val();
        var url = '/admin/get_product_period_details';
        $.ajax({
            type: 'GET'
            , url: url
            , data: {
                product_id: product_id
                , period_id: period_id
            }
            , success: function(response) {
                console.log(response);

                $('#interest_rate').val(response.interest_rate);
                $('#repayment_type').val(response.period_data.type).trigger('change');
                $('#no_of_installment').val(response.period_data.period);
                $('#product_period').val(response.period_data.period);

                calculateTotalAmount();
            }
            , error: function(xhr, status, error) {
                console.error('AJAX Error:', error);
            }
        });

    });
    $(document).on('change', '#facility_amount', function() {
        try {
            calculateTotalAmount();
        } catch (error) {
            console.error('Error:', error);
        }
    });

    function calculateTotalAmount() {
        $('#total_interest_amount').val(' ');
        $('#installment_value').val(' ');
        $('#total_amount').val(' ');
        var facility_amount = $('#facility_amount').val();
        var repayment_type = $('#repayment_type').val();
        var product_period = $('#product_period').val();
        var interest_rate = $('#interest_rate').val();
        var url = '/admin/loan_installment_schedule';
        $.ajax({
            type: 'GET'
            , url: url
            , data: {
                repayment_type: repayment_type
                , product_period: product_period
                , facility_amount: facility_amount
                , interest_rate: interest_rate
            , }
            , dataType: 'json'
            , success: function(response) {
                $('#total_interest_amount').val(response.data.total_interest_amount.toFixed(2));
                $('#installment_value').val(response.data.installment_value.toFixed(2));
                $('#total_amount').val(response.data.total_value.toFixed(2));
            }
            , error: function(xhr, status, error) {
                $('#total_interest_amount').val(' ');

                console.error('AJAX Error:', error);
            }
        });
    }

</script>
@endsection
