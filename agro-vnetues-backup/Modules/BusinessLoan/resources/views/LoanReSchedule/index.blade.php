@extends('layouts.master')
@section('title')
    Facility Re-Schedule
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Facility Re-Schedule
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Facility Re-Schedule </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('business_loan.bl_loan_re_shedule.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facility_code" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_code" id="facility_code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nic" class="col-form-label">NIC <span class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" name="nic" id="nic" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_name" class="col-form-label">Customer Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="customer_name" id="customer_name"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facility_amount" class="col-form-label">Facility Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_amount" id="facility_amount"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="granting_date" class="col-form-label">Granting Date <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="granting_date" id="granting_date"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="interest_rate" class="col-form-label">Interest Rate <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="interest_rate" id="interest_rate"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="interest_amount" class="col-form-label">Interest Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="interest_amount" id="interest_amount"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="period" class="col-form-label">Period <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="period" id="period" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="product" class="col-form-label">Product <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="product" id="product" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="repayment_type" class="col-form-label">Repayment Type <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="repayment_type" id="repayment_type"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="due_count" class="col-form-label">Due Count <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="due_count" id="due_count" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="installment" class="col-form-label">Installment <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="installment" id="installment"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="total_paid" class="col-form-label">Total Paid Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_paid" id="total_paid"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="paid_capital" class="col-form-label">Paid Capital <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="paid_capital" id="paid_capital"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="paid_interest" class="col-form-label">Paid Interest <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="paid_interest" id="paid_interest"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="paid_default" class="col-form-label">Paid Default <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="paid_default" id="paid_default"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="areas_amount" class="col-form-label">Total Areas Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="areas_amount" id="areas_amount"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="balance_amount" class="col-form-label">Facility Balance Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="balance_amount" id="balance_amount"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facility_ststus" class="col-form-label">Facility Status <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_ststus"
                                           id="facility_ststus" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="re_schedule_period_id" class="col-form-label">Re-schedule Period <span
                                            class="text-danger">*</span> :</label>
                                    <select name="re_schedule_period_id" id="re_schedule_period_id"
                                            class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="re_schedule_rate" class="col-form-label">Re-schedule Rate <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="re_schedule_rate"
                                           id="re_schedule_rate" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="future_capital" class="col-form-label">Future Capital <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="future_capital" id="future_capital"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="future_interest" class="col-form-label">Future Interest <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="future_interest"
                                           id="future_interest" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="schedule_facility_amount" class="col-form-label">Re-schedule Facility
                                        Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="schedule_facility_amount"
                                           id="schedule_facility_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="no_of_installments" class="col-form-label">No Of Installment <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="no_of_installments"
                                           id="no_of_installments" readonly>
                                </div>
                                <input type="hidden" name="product_id" id="product_id">
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="schedule_facility_installment" class="col-form-label">Re-Schedule
                                        Installment <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="schedule_facility_installment"
                                           id="schedule_facility_installment" readonly>
                                </div>
                                <input type="hidden" name="product_id" id="product_id">
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="request_remark" class="col-form-label">Comment <span
                                            class="text-danger">*</span> :</label>
                                    <textarea name="request_remark" id="request_remark" class="form-control"></textarea>
                                </div>
                            </div>

                        </div>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Loan Re-Schedule</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('business_loan-operation-reschedule-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary btn-add" data-bs-toggle="modal"
                                    data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">AddFacility
                                Re-Schedule
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Facility Code</th>
                            <th scope="col">Customer NIC</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Facility Amount</th>
                            <th scope="col">Granting Rate</th>
                            <th scope="col">Interest Rate</th>
                            <th scope="col">Interest Amount</th>
                            <th scope="col">Period</th>
                            <th scope="col">Due Count</th>
                            <th scope="col">Total Areas Amount</th>
                            <th scope="col">Balance Amount</th>
                            <th scope="col">Future Capital</th>
                            <th scope="col">Future Interest</th>
                            <th scope="col">Re-schedule Period</th>
                            <th scope="col">Re-schedule Rate</th>
                            <th scope="col">Re-schedule Loan Amount</th>
                            <th scope="col">Re-schedule Installment</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        @endsection
        @section('script')
            <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
            <script src="{{ URL::asset('build/js/app.js') }}"></script>
            <script type="text/javascript">
                $(function () {
                    var table = $('.data-table').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: "{{ route('business_loan.bl_loan_re_shedule.index') }}",
                        columns: [{
                            data: 'id',
                            name: 'id'
                        },
                            {
                                data: 'facility.facility_code',
                                name: 'facility.facility_code'
                            },
                            {
                                data: 'customer.nic',
                                name: 'customer.nic'
                            },
                            {
                                data: 'customer.full_name',
                                name: 'customer.full_name'
                            },
                            {
                                data: 'facility.facility_amount',
                                name: 'facility.facility_amount'
                            },
                            {
                                data: 'facility.grunting_date',
                                name: 'facility.grunting_date'
                            },
                            {
                                data: 'facility.interest_rate',
                                name: 'facility.interest_rate'
                            },
                            {
                                data: 'facility.interest_amount',
                                name: 'facility.interest_amount'
                            },
                            {
                                data: 'facility.period',
                                name: 'facility.period'
                            },
                            {
                                data: 'facility.due_installment_count',
                                name: 'facility.due_installment_count'
                            },
                            {
                                data: 'facility.arrears_amount',
                                name: 'facility.arrears_amount'
                            },
                            {
                                data: 'facility.current_balance',
                                name: 'facility.current_balance'
                            },
                            {
                                data: 'future_capital',
                                name: 'future_capital'
                            },
                            {
                                data: 'future_interest',
                                name: 'future_interest'
                            },
                            {
                                data: 'loan_period.period',
                                name: 'loan_period.period'
                            },
                            {
                                data: 're_schedule_rate',
                                name: 're_schedule_rate'
                            },
                            {
                                data: 'schedule_facility_amount',
                                name: 'schedule_facility_amount'
                            },
                            {
                                data: 'schedule_facility_installment',
                                name: 'schedule_facility_installment'
                            },
                            {
                                data: 'status',
                                name: 'status'
                            },
                            {
                                data: 'action',
                                name: 'action'
                            },
                        ],

                    });
                });

                $(document).on('change', '#facility_code', function () {
                    try {
                        var code = $(this).val();
                        $.ajax({
                            type: 'GET',
                            url: '{{ route('bl_settlement_and_rebate.get_by_facility_code') }}',
                            data: {
                                code: code
                            },
                            dataType: 'json',
                            success: function (response) {
                                $('#nic').val(response.data.customer.nic);
                                $('#customer_name').val(response.data.customer.name_with_initial);
                                $('#facility_amount').val((response.data.facility_amount).toFixed(2));
                                $('#granting_date').val(response.data.grunting_date);
                                $('#interest_rate').val((response.data.interest_rate).toFixed(2));
                                $('#interest_amount').val((response.data.interest_amount).toFixed(2));
                                $('#period').val(response.data.period);
                                $('#due_count').val(response.data.due_installment_count);
                                $('#installment').val(response.data.installment);
                                $('#total_paid').val((response.data.total_paid_amount).toFixed(2));
                                $('#paid_capital').val(response.data.total_paid_capital);
                                $('#paid_interest').val(response.data.total_paid_interest);
                                $('#paid_default').val(response.data.total_paid_default);
                                $('#areas_amount').val((response.data.arrears_amount).toFixed(2));
                                $('#balance_amount').val((response.data.current_balance).toFixed(2));
                                $('#facility_ststus').val(response.data.facility_status);
                                $('#product').val(response.data.products.product_name);
                                $('#repayment_type').val(response.data.repayment_type);
                                $('#product_id').val(response.data.products.id);

                                var schedule_period = $('#re_schedule_period_id');
                                schedule_period.empty();
                                schedule_period.append('<option value="">--select One--</option>');
                                $.each(response.data.products.periods, function (index, option) {
                                    schedule_period.append('<option value="' + option.period_data.id +
                                        '">' + option.period_data.period + '-' + option.period_data
                                            .type + '</option>');
                                });
                            },
                            error: function (xhr, status, error) {
                                console.error('AJAX Error:', error);
                            }
                        });
                    } catch (error) {
                        console.error('Error:', error);
                    }
                });

                $(document).on('change', '#re_schedule_period_id', function () {
                    try {
                        var id = $(this).val();
                        var product_id = $('#product_id').val();
                        var balance_amount = $('#balance_amount').val();
                        $.ajax({
                            type: 'GET',
                            url: '{{ route('business_loan.get_product_periods_rate') }}',
                            data: {
                                id: id,
                                product_id: product_id
                            },
                            dataType: 'json',
                            success: function (response) {
                                if (balance_amount > 0) {
                                    $.ajax({
                                        type: 'GET',
                                        url: '{{ route('business_loan.bl_get_re_shedule_data') }}',
                                        type: 'get',
                                        data: {
                                            product_period_id: id,
                                            facility_amount: balance_amount,
                                            interest_rate: response.data.interest_rate,
                                        },
                                        dataType: 'json',
                                        success: function (response) {
                                            $('#re_schedule_rate').val(parseFloat(response.data
                                                .interest_rate).toFixed(2))
                                            $('#future_interest').val(parseFloat(response.data
                                                .total_interest_amount).toFixed(2));
                                            $('#future_capital').val(parseFloat(balance_amount)
                                                .toFixed(2));
                                            $('#schedule_facility_installment').val(parseFloat(
                                                response.data.installment_value).toFixed(2));
                                            $('#no_of_installments').val(response.data
                                                .no_of_installment);
                                            var schedule_facility_amount = parseFloat(
                                                balance_amount) + parseFloat(response.data
                                                .total_interest_amount);
                                            $('#schedule_facility_amount').val(
                                                schedule_facility_amount.toFixed(2));
                                        },
                                        error: function (xhr, status, error) {
                                            $('#future_interest').val('');
                                            $('#future_capital').val('');
                                            $('#schedule_facility_installment').val('');
                                            $('#no_of_installments').val('');
                                        }
                                    });
                                }
                            },
                            error: function (xhr, status, error) {
                                console.error('AJAX Error:', error);
                            }
                        });
                    } catch (error) {
                        console.error('Error:', error);
                    }
                });
                $(document).on('click', '.btn-add', function () {
                    $('#varyingcontentModal').on('shown.bs.modal', function () {
                        $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                    });
                    $('#modalTitle').text('Create Loan Re-Schedule');
                    $('#submitForm')[0].reset();
                    $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                    $('#submitForm').find('.invalid-feedback').remove();
                    $('.save-button').removeClass('btn-success')
                    $('.save-button').addClass('btn-primary').text('Save');
                    $('.modal-footer').show();
                });
                $(document).on('click', '.btn-show', function () {
                    var id = $(this).data('data');
                    $('.modal-footer').hide();
                    $('#varyingcontentModal').on('shown.bs.modal', function () {
                        $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                    });
                    $.ajax({
                        type: 'GET',
                        url: '{{ route('business_loan.bl_loan_re_shedule.show', '') }}/' + id,
                        dataType: 'json',
                        success: function (response) {

                            var periods = $('#re_schedule_period_id');
                            periods.empty();
                            periods.append('<option value="">--select One--</option>');
                            console.log(response.facility.products.periods);
                            $.each(response.facility.products.periods, function (index, option) {
                                periods.append('<option value="' + option.period_data.id + '">' + option
                                        .period_data.period + '-' + option.period_data.type +
                                    '</option>');
                            });
                            $('#facility_code').val(response.facility.facility_code);
                            $('#nic').val(response.customer.nic);
                            $('#customer_name').val(response.customer.full_name);
                            $('#facility_amount').val(response.facility.facility_amount.toFixed(2));
                            $('#granting_date').val(response.facility.grunting_date);
                            $('#interest_rate').val(response.facility.interest_rate);
                            $('#interest_amount').val(response.facility.interest_amount);
                            $('#period').val(response.facility.period);
                            $('#product').val(response.facility.products.product_name);
                            $('#repayment_type').val(response.facility.repayment_type);
                            $('#due_count').val(response.facility.due_installment_count);
                            $('#installment').val(response.facility.installment);
                            $('#total_paid').val(response.total_paid);
                            $('#paid_capital').val(response.paid_capital);
                            $('#paid_interest').val(response.paid_interest);
                            $('#paid_default').val(response.paid_default);
                            $('#areas_amount').val(response.areas_amount);
                            $('#balance_amount').val(response.balance_amount);
                            $('#facility_ststus').val(response.facility_ststus);
                            $('#re_schedule_period_id').val(response.re_schedule_period_id).trigger('change');
                            $('#re_schedule_rate').val(response.re_schedule_rate);
                            $('#future_capital').val(response.future_capital);
                            $('#future_interest').val(response.future_interest);
                            $('#schedule_facility_amount').val(response.schedule_facility_amount);
                            $('#no_of_installments').val(response.no_of_installments);
                            $('#schedule_facility_installment').val(response.schedule_facility_installment);
                            $('#request_remark').val(response.request_remark);
                        },
                        error: function (xhr, status, error) {
                            console.error('AJAX Error:', error);
                        }
                    });
                });

                $(document).on('click', '.btn-edit', function () {
                    var id = $(this).data('data');
                    $('.modal-footer').show();
                    $('#varyingcontentModal').on('shown.bs.modal', function () {
                        $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                    });
                    $('#modalTitle').text('Edit Loan Re-Schedule');
                    $('#submitForm')[0].reset();
                    $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                    $('#submitForm').find('.invalid-feedback').remove();
                    $('.save-button').addClass('btn-success').text('Update');
                    $('.modal-footer').show();
                    var id = $(this).data('data');
                    $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                    $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                    $('#submitForm').attr('action',
                        '{{ route('business_loan.bl_loan_re_shedule.update', '') }}/' + id);
                    $.ajax({
                        type: 'GET',
                        url: '{{ route('business_loan.bl_loan_re_shedule.show', '') }}/' + id,
                        dataType: 'json',
                        success: function (response) {

                            var periods = $('#re_schedule_period_id');
                            periods.empty();
                            periods.append('<option value="">--select One--</option>');
                            console.log(response.facility.products.periods);
                            $.each(response.facility.products.periods, function (index, option) {
                                periods.append('<option value="' + option.period_data.id + '">' + option
                                        .period_data.period + '-' + option.period_data.type +
                                    '</option>');
                            });
                            $('#facility_code').val(response.facility.facility_code).prop('readonly', true);
                            $('#nic').val(response.customer.nic);
                            $('#customer_name').val(response.customer.full_name);
                            $('#facility_amount').val(response.facility.facility_amount.toFixed(2));
                            $('#granting_date').val(response.facility.grunting_date);
                            $('#interest_rate').val(response.facility.interest_rate);
                            $('#interest_amount').val(response.facility.interest_amount);
                            $('#period').val(response.facility.period);
                            $('#product').val(response.facility.products.product_name);
                            $('#repayment_type').val(response.facility.repayment_type);
                            $('#due_count').val(response.facility.due_installment_count);
                            $('#installment').val(response.facility.installment);
                            $('#total_paid').val(response.total_paid);
                            $('#paid_capital').val(response.paid_capital);
                            $('#paid_interest').val(response.paid_interest);
                            $('#paid_default').val(response.paid_default);
                            $('#areas_amount').val(response.areas_amount);
                            $('#balance_amount').val(response.balance_amount);
                            $('#facility_ststus').val(response.facility_ststus);
                            $('#re_schedule_period_id').val(response.re_schedule_period_id).trigger('change');
                            $('#re_schedule_rate').val(response.re_schedule_rate);
                            $('#future_capital').val(response.future_capital);
                            $('#future_interest').val(response.future_interest);
                            $('#schedule_facility_amount').val(response.schedule_facility_amount);
                            $('#no_of_installments').val(response.no_of_installments);
                            $('#schedule_facility_installment').val(response.schedule_facility_installment);
                            $('#request_remark').val(response.request_remark);
                        },
                        error: function (xhr, status, error) {
                            console.error('AJAX Error:', error);
                        }
                    });
                });
            </script>
@endsection
