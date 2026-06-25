@extends('layouts.master')
<style>
    .d-flex>.btn {
        margin-right: 5px;
        /* Adjust spacing between buttons */
    }
</style>
@section('title')
    Facility Detail
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Leasing
        @endslot
        @slot('li_2')
            Aplication
        @endslot
        @slot('title')
            Add Facility Detail
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Add Facility Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('leasing.leasing_facility_details.store') }}">
                        @csrf
                        <div class="row m-2">
                            <fieldset>
                                <div class="row">
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="customer_code" class="col-form-label">Customer Code <span
                                                    class="text-danger">*</span>:</label>
                                            <input type="text" class="form-control" name="customer_code"
                                                id="customer_code">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="facility_code" class="col-form-label">Facility Code <span
                                                    class="text-danger">*</span>:</label>
                                            <input type="text" class="form-control" name="facility_code"
                                                id="facility_code" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="loan_officer" class="col-form-label">Marketing Officer<span
                                                    class="text-danger">*</span>:</label>
                                            <select name="loan_officer_id" id="loan_officer"
                                                class="form-control js-select2">
                                                <option value=""> Choose</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="inspection_date" class="col-form-label">Inspection Date <span
                                                    class="text-danger">*</span>:</label>
                                            <input type="text" class="form-control" data-provider="flatpickr"
                                                data-date-format="Y-m-d" name="inspection_date" id="inspection_date">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="down_payment" class="col-form-label">No. of Down Payments
                                                <span class="text-danger">*</span>:</label>
                                            <select name="down_payment" id="down_payment" class="form-control js-select2">
                                                <option value=""> Choose</option>
                                                <option value="present_calculation"> Present Calculation</option>
                                                <option value="1_down"> 1 Down Payment</option>
                                                <option value="2_down"> 2 Down Payment</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="market_value" class="col-form-label">Market Value <span
                                                    class="text-danger">*</span>:</label>
                                            <input type="text" class="form-control" name="market_value"
                                                id="market_value">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="vehicle_value" class="col-form-label">Vehicle Value <span
                                                    class="text-danger">*</span>:</label>
                                            <input type="text" class="form-control" name="vehicle_value"
                                                id="vehicle_value">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Product <span
                                                        class="text-danger">*</span>
                                                    :</label>
                                                <select name="product_id" id="product_id" class="form-control js-select2"
                                                    data-live-search="true">
                                                    <option value=""> Choose</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Period <span
                                                        class="text-danger">*</span>:</label>
                                                <select name="period_id" id="period_id" class="form-control js-select2">
                                                    <option value=""> Choose</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="repayment_type" class="col-form-label">Repayment Type
                                                    :</label>
                                                <input type="text" class="form-control" name="repayment_type"
                                                    id="repayment_type" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="facility_amount" class="col-form-label">Facility Amount <span
                                                        class="text-danger">*</span> :</label>
                                                <input type="number" class="form-control" name="facility_amount"
                                                    id="facility_amount">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="interest_rate" class="col-form-label">Interest Rate (%) <span
                                                        class="text-danger">*</span> :</label>
                                                <input type="text" class="form-control" name="interest_rate"
                                                    id="interest_rate">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="no_of_installment" class="col-form-label">No Of
                                                    Installment:</label>
                                                <input type="text" class="form-control" name="no_of_installment"
                                                    id="no_of_installment" readonly>
                                            </div>
                                        </div>
                                        <hr class="mt-4 mb-2">
                                        <div class="row">
                                            <div class="col-md-10 mt-1">
                                                <div class="row">
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <label for="" class="col-form-label">Insurance
                                                                Premium<span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="insurance_premium" id="insurance_premium"
                                                                placeholder="Insurance Premium">
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <label for="" class="col-form-label">Cash In Hand
                                                                Insurance Premium
                                                                <span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="cash_in_hand_insurance_premium"
                                                                id="cash_in_hand_insurance_premium"
                                                                placeholder="Cash In Hand Insurance Premium"
                                                                value="0">
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-group"> Capitalize Insurance Premium
                                                            <label for="" class="col-form-label">
                                                                <span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="capitalized_insurance_premium"
                                                                id="capitalized_insurance_premium"
                                                                placeholder="Capitalize Insurance Premium" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2 mt-5">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="insurance_premium_capitalize"
                                                        name="insurance_premium_capitalize" value="0">
                                                    <label class="form-check-label" for="insurance_premium_capitalize">Is
                                                        Capitalize</label>
                                                </div>
                                            </div>
                                            <div class="col-md-10 mt-1">
                                                <div class="row">
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <label for="rmv_charges" class="col-form-label">RMV
                                                                Charges<span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control" name="rmv_charges"
                                                                id="rmv_charges" placeholder="RMV Charges">
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <label for="rmv_charges" class="col-form-label">Cash In Hand
                                                                RMV
                                                                Charges<span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="cash_in_hand_rmv_charges"
                                                                id="cash_in_hand_rmv_charges"
                                                                placeholder="Cash In Hand RMV Charges" value="0">
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <label for="rmv_charges" class="col-form-label">Capitalized
                                                                RMV
                                                                Charges<span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="capitalized_rmv_charge" id="capitalized_rmv_charge"
                                                                placeholder="Capitalized RMV Charges" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2 mt-5">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="rmv_charges_capitalize" name="rmv_charges_capitalize"
                                                        value="0">
                                                    <label class="form-check-label" for="rmv_charges_capitalize">Is
                                                        Capitalize</label>
                                                </div>
                                            </div>
                                            <div class="col-md-4 mt-1">
                                                <div class="form-group">
                                                    <label for="" class="col-form-label">Introducer Commission
                                                        Rate<span class="text-danger">*</span>:</label>
                                                    <input type="text" class="form-control" name="commission_rate"
                                                        id="commission_rate" placeholder="Introducer Commission Rate"
                                                        value='2'>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1">
                                                <div class="form-group">
                                                    <label for="" class="col-form-label">Introducer Commission
                                                        Amount<span class="text-danger">*</span>:</label>
                                                    <input type="text" class="form-control"
                                                        name="introducer_commission_amount"
                                                        id="introducer_commission_amount"
                                                        placeholder="Introducer Commission Amount">
                                                </div>
                                            </div>
                                            <div class="col-md-2 mt-5">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="commission_amount_capitalize"
                                                        name="commission_amount_capitalize" value="0">
                                                    <label class="form-check-label" for="commission_amount_capitalize">Is
                                                        Capitalize</label>
                                                </div>
                                            </div>
                                            <div class="col-md-10 mt-1">
                                                <div class="form-group">
                                                    <label for="" class="col-form-label">Valuation Charges<span class="text-danger">*</span>:</label>
                                                    <input type="text" class="form-control" name="valuation_charges"
                                                        id="valuation_charges" placeholder="Valuation Charges">
                                                </div>
                                            </div>
                                            <div class="col-md-2 mt-5">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="valuation_charges_capitalize"
                                                        name="valuation_charges_capitalize" value="0">
                                                    <label class="form-check-label" for="valuation_charges_capitalize">Is
                                                        Capitalize</label>
                                                </div>
                                            </div>
                                            <div class="col-md-10 mt-1">
                                                <div class="form-group">
                                                    <label for="" class="col-form-label">Documentation Charges<span class="text-danger">*</span>:</label>
                                                    <input type="text" class="form-control" name="doc_charges"
                                                        id="doc_charges" placeholder="Documentation Charges">
                                                </div>
                                            </div>
                                            <div class="col-md-2 mt-5">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="doc_charges_capitalize"
                                                        name="doc_charges_capitalize" value="0">
                                                    <label class="form-check-label" for="doc_charges_capitalize">Is
                                                        Capitalize</label>
                                                </div>
                                            </div>
                                            <div class="col-md-10 mt-1">
                                                <div class="form-group">
                                                    <label for="" class="col-form-label">Staff Commission<span class="text-danger">*</span>:</label>
                                                    <input type="text" class="form-control" name="staff_commission"
                                                        id="staff_commission" placeholder="Staff Commission">
                                                </div>
                                            </div>
                                            <div class="col-md-2 mt-5">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="staff_commission_capitalize"
                                                        name="staff_commission_capitalize" value="0">
                                                    <label class="form-check-label" for="staff_commission_capitalize">Is
                                                        Capitalize</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row" style="display: flex; justify-content: flex-end">
                                            <div class="col-md-4 mt-1">
                                                <div class="form-group">
                                                    <label for="final_facility_amount" class="col-form-label">Final
                                                        Facility Amount</label>
                                                    <input type="text" class="form-control text-secondary"
                                                        value="0" name="final_facility_amount"
                                                        id="final_facility_amount" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="mt-4 mb-2">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="total_interest_amount" class="col-form-label">Total Interest
                                                    Amount
                                                    <span class="text-danger">*</span> :</label>
                                                <input type="text" class="form-control" name="total_interest_amount"
                                                    id="total_interest_amount" readonly
                                                    placeholder="Total Interest Amount">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="installment_value" class="col-form-label">Installment <span
                                                        class="text-danger">*</span>:</label>
                                                <input type="text" class="form-control" name=""
                                                    id="installment_value" placeholder="Installment">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="agreed_amount" class="col-form-label">Agreed Amount</label>
                                                <input type="text" class="form-control" name=""
                                                    id="agreed_amount" placeholder="Agreed Amount">
                                            </div>
                                        </div>
                                        <div class="col-md-3">
                                            <div class="form-group mt-3">
                                                <label class="form-check-label" for="stamp_duty_applicable">Stamp
                                                    Duty:</label>
                                                <div
                                                    class="form-check form-switch d-flex justify-content-between align-items-right mt-2">
                                                    <label class="form-check-label"
                                                        for="stamp_duty_applicable">Not</label>
                                                    <input class="form-check-input" type="checkbox" role="switch"
                                                        id="stamp_duty_applicable" name="stamp_duty_applicable"
                                                        value="non-applicable">
                                                    <label class="form-check-label"
                                                        for="stamp_duty_applicable">Applicable</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3"></div>
                                        <div class="col-md-6 mt-1" style="display: none" id="stamp_duty_div">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Stamp Duty <span
                                                        class="text-danger">*</span>:</label>
                                                <input type="text" class="form-control" name="stamp_duty"
                                                    id="stamp_duty">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <hr class="mb-2">
                            <fieldset class="mt-2">
                                <legend>Bank Details</legend>
                                <div class="row">
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Bank Name <span
                                                    class="text-danger">*</span> :</label>
                                            <select name="bank_id" id="bank_id" class="form-control js-select2">
                                                <option value=""> Choose</option>
                                                @foreach ($banks as $key => $bank)
                                                    <option value="{{ $bank->id }}">{{ $bank->bank_name }} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Branch Name <span
                                                    class="text-danger">*</span>
                                                :</label>
                                            <select name="branch_id" id="branch_id" class="form-control js-select2">
                                                <option value="">Choose</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="bank_account_no" class="col-form-label">Account Number <span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="bank_account_no"
                                                id="bank_account_no" placeholder="Account Number">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <input type="hidden" name="od_rate" id="od_rate">
                        </div>
                        <div class="modal-footer mt-2">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" data-bs-backdrop="static" id="view-schedule" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel-schedule" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title text-center text-capitalize" id="varyingcontentModalLabel-schedule">Loan
                        Schedule</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-lg-12">
                            <table class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>Period</th>
                                        <th>Due Date</th>
                                        <th>Interest Due Amount</th>
                                        <th>Capital Due Amount</th>
                                        <th>Installment Amount</th>
                                    </tr>
                                </thead>
                                <tbody id="loan-schedule-body">

                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Facility Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('leasing-application-facility_details-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Facility Details
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col" style="text-transform: capitalize">customer code</th>
                                <th scope="col" style="text-transform: capitalize">customer NIC</th>
                                <th scope="col" style="text-transform: capitalize">Facility code</th>
                                <th scope="col" style="text-transform: capitalize">Marketing Officer</th>
                                <th scope="col" style="text-transform: capitalize">inspection date</th>
                                <th scope="col" style="text-transform: capitalize">Grunting date</th>
                                <th scope="col" style="text-transform: capitalize">down payment</th>
                                <th scope="col" style="text-transform: capitalize">market value</th>
                                <th scope="col" style="text-transform: capitalize">vehicle value</th>
                                <th scope="col" style="text-transform: capitalize">facility amount</th>
                                <th scope="col" style="text-transform: capitalize">interest rate</th>
                                <th scope="col" style="text-transform: capitalize">repayment type</th>
                                <th scope="col" style="text-transform: capitalize">period</th>
                                <th scope="col" style="text-transform: capitalize">installment</th>
                                <th scope="col" style="text-transform: capitalize">current Balance</th>
                                <th scope="col" style="text-transform: capitalize">stamp duty applicable</th>
                                <th scope="col" style="text-transform: capitalize">stamp duty</th>
                                <th scope="col" style="text-transform: capitalize">charges status</th>
                                <th scope="col" style="text-transform: capitalize">facility status</th>
                                <th scope="col" style="text-transform: capitalize">approved status</th>
                                <th scope="col" style="text-transform: capitalize">action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" data-bs-backdrop="static" id="viewFacility" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Show Facility Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('leasing.leasing_facility_details.store') }}">
                        @csrf
                        <div class="row m-1 mt-4">
                            <h4 class="text-bold text-capitalize mt-3 text-center">Facility
                                Details</h4>
                            <hr class="mt-2 mb-2">
                            <div class="row m-2">
                                <fieldset>
                                    <div class="row">
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Customer
                                                    Code <span class="text-danger">*</span>:</label>
                                                <input type="text" class="form-control" name="customer_code"
                                                    id="view_customer_code">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Facility
                                                    Code <span class="text-danger">*</span>:</label>
                                                <input type="text" class="form-control" name="facility_code"
                                                    id="view_facility_code" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Marketing Officer
                                                    <span class="text-danger">*</span>:</label>
                                                <input type="text" class="form-control" name="fdo"
                                                    id="view_fdo">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Inspection
                                                    Date <span class="text-danger">*</span>:</label>
                                                <input type="text" class="form-control" data-provider="flatpickr"
                                                    data-date-format="Y-m-d" name="inspection_date"
                                                    id="view_inspection_date">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">No.
                                                    of Down Payments
                                                    <span class="text-danger">*</span>:</label>
                                                <select name="down_payment" id="view_down_payment"
                                                    class="form-control js-select2">
                                                    <option value=""> Choose</option>
                                                    <option value="present_calculation"> Present
                                                        Calculation
                                                    </option>
                                                    <option value="1_down"> 1 Down Payment</option>
                                                    <option value="2_down"> 2 Down Payment</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Market
                                                    Value <span class="text-danger">*</span>:</label>
                                                <input type="text" class="form-control" name="market_value"
                                                    id="view_market_value">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Vehicle
                                                    Value <span class="text-danger">*</span>:</label>
                                                <input type="text" class="form-control" name="vehicle_value"
                                                    id="view_vehicle_value">
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mt-1">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Product <span
                                                            class="text-danger">*</span>
                                                        :</label>
                                                    <input name="product_id" id="view_product_id" class="form-control">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Period <span
                                                            class="text-danger">*</span>:</label>
                                                    <input name="period_id" id="view_period_id" class="form-control ">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Repayment Type
                                                        :</label>
                                                    <input type="text" class="form-control" name="repayment_type"
                                                        id="view_repayment_type" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Facility Amount
                                                        <span class="text-danger">*</span> :</label>
                                                    <input type="number" class="form-control" name="facility_amount"
                                                        id="view_facility_amount">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Interest Rate (%)
                                                        <span class="text-danger">*</span> :</label>
                                                    <input type="text" class="form-control" name="interest_rate"
                                                        id="view_interest_rate" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">No Of
                                                        Installment:</label>
                                                    <input type="text" class="form-control" name="no_of_installment"
                                                        id="view_no_of_installment" readonly>
                                                </div>
                                            </div>
                                            <hr class="mt-4 mb-2">

                                            <div class="row">
                                                <div class="col-md-10 mt-1">
                                                    <div class="row">
                                                        <div class="col-4">
                                                            <div class="form-group">
                                                                <label for="" class="col-form-label">Insurance
                                                                Premium<span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="insurance_premium" id="view_insurance_premium"
                                                                    placeholder="Insurance Premium">
                                                            </div>
                                                        </div>
                                                        <div class="col-4">
                                                            <div class="form-group">
                                                                <label for="" class="col-form-label">Cash In
                                                                    Hand
                                                                    Insurance Premium
                                                                    <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="cash_in_hand_insurance_premium"
                                                                    id="view_cash_in_hand_insurance_premium"
                                                                    placeholder="Cash In Hand Insurance Premium">
                                                            </div>
                                                        </div>
                                                        <div class="col-4">
                                                            <div class="form-group"> Capitalize
                                                                Insurance Premium
                                                                <label for="" class="col-form-label">
                                                                    <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="capitalized_insurance_premium"
                                                                    id="view_capitalized_insurance_premium"
                                                                    placeholder="Capitalize Insurance Premium" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 mt-5">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="view_insurance_premium_capitalize"
                                                            name="insurance_premium_capitalize" value="0">
                                                        <label class="form-check-label"
                                                            for="insurance_premium_capitalize">Is
                                                            Capitalize</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-10 mt-1">
                                                    <div class="row">
                                                        <div class="col-4">
                                                            <div class="form-group">
                                                                <label for="rmv_charges" class="col-form-label">RMV
                                                                    Charges<span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="rmv_charges" id="view_rmv_charges"
                                                                    placeholder="RMV Charges">
                                                            </div>
                                                        </div>
                                                        <div class="col-4">
                                                            <div class="form-group">
                                                                <label for="rmv_charges" class="col-form-label">Cash In
                                                                    Hand
                                                                    RMV
                                                                    Charges<span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="cash_in_hand_rmv_charges"
                                                                    id="view_cash_in_hand_rmv_charges"
                                                                    placeholder="Cash In Hand RMV Charges">
                                                            </div>
                                                        </div>
                                                        <div class="col-4">
                                                            <div class="form-group">
                                                                <label for="rmv_charges"
                                                                    class="col-form-label">Capitalized
                                                                    RMV
                                                                    Charges<span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="capitalized_rmv_charge"
                                                                    id="view_capitalized_rmv_charge"
                                                                    placeholder="Capitalized RMV Charges" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-2 mt-5">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="view_rmv_charges_capitalize" name="rmv_charges_capitalize"
                                                            value="0">
                                                        <label class="form-check-label" for="rmv_charges_capitalize">Is
                                                            Capitalize</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 mt-1">
                                                    <div class="form-group">
                                                        <label for="" class="col-form-label">Commission Rate<span
                                                                class="text-danger">*</span>:</label>
                                                        <input type="text" class="form-control" name="commission_rate"
                                                            id="view_commission_rate"
                                                            placeholder="Introducer Commission Amount">
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mt-1">
                                                    <div class="form-group">
                                                        <label for="" class="col-form-label">Introducer
                                                            Commission
                                                            Amount<span class="text-danger">*</span>:</label>
                                                        <input type="text" class="form-control"
                                                            name="introducer_commission_amount"
                                                            id="view_introducer_commission_amount"
                                                            placeholder="Introducer Commission Amount">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 mt-5">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="view_commission_amount_capitalize"
                                                            name="view_commission_amount_capitalize" value="0">
                                                        <label class="form-check-label"
                                                            for="commission_amount_capitalize">Is
                                                            Capitalize</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-10 mt-1">
                                                    <div class="form-group">
                                                        <label for="" class="col-form-label">Valuation Charges<span class="text-danger">*</span>:</label>
                                                        <input type="text" class="form-control"
                                                            name="valuation_charges"
                                                            id="view_valuation_charges"
                                                            placeholder="Valuation Charges">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 mt-5">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="view_valuation_charges_capitalize"
                                                            name="view_valuation_charges_capitalize" value="0">
                                                        <label class="form-check-label"
                                                            for="valuation_charges_capitalize">Is
                                                            Capitalize</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-10 mt-1">
                                                    <div class="form-group">
                                                        <label for="" class="col-form-label">Documentation Charges<span class="text-danger">*</span>:</label>
                                                        <input type="text" class="form-control"
                                                            name="doc_charges"
                                                            id="view_doc_charges"
                                                            placeholder="Documentation Charges">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 mt-5">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="view_doc_charges_capitalize"
                                                            name="view_doc_charges_capitalize" value="0">
                                                        <label class="form-check-label"
                                                            for="doc_charges_capitalize">Is
                                                            Capitalize</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-10 mt-1">
                                                    <div class="form-group">
                                                        <label for="" class="col-form-label">Staff Commission<span class="text-danger">*</span>:</label>
                                                        <input type="text" class="form-control"
                                                            name="staff_commission"
                                                            id="view_staff_commission"
                                                            placeholder="Staff Commission">
                                                    </div>
                                                </div>
                                                <div class="col-md-2 mt-5">
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox"
                                                            id="view_staff_commission_capitalize"
                                                            name="view_staff_commission_capitalize" value="0">
                                                        <label class="form-check-label"
                                                            for="staff_commission_capitalize">Is
                                                            Capitalize</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row" style="display: flex; justify-content: flex-end">
                                                <div class="col-md-4 mt-1">
                                                    <div class="form-group">
                                                        <label for="capitalize_facility_amount"
                                                            class="col-form-label">Final
                                                            Facility Amount</label>
                                                        <input type="text" class="form-control text-secondary"
                                                            value="0" name="final_facility_amount"
                                                            id="view_final_facility_amount" readonly>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr class="mt-4 mb-2">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Total Interest
                                                        Amount
                                                        <span class="text-danger">*</span> :</label>
                                                    <input type="text" class="form-control"
                                                        name="total_interest_amount" id="view_total_interest_amount"
                                                        readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Installment <span
                                                            class="text-danger">*</span>:</label>
                                                    <input type="text" class="form-control" name=""
                                                        id="view_installment_value">
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Agreed
                                                        Amount</label>
                                                    <input type="text" class="form-control" name=""
                                                        id="view_agreed_amount">
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group mt-3">
                                                    <label class="form-check-label" for="stamp_duty_applicable">Stamp
                                                        Duty:</label>
                                                    <div
                                                        class="form-check form-switch d-flex justify-content-between align-items-right mt-2">
                                                        <label class="form-check-label"
                                                            for="stamp_duty_applicable">Not</label>
                                                        <input class="form-check-input" type="checkbox" role="switch"
                                                            id="view_stamp_duty_applicable" name="stamp_duty_applicable"
                                                            value="non-applicable">
                                                        <label class="form-check-label"
                                                            for="stamp_duty_applicable">Applicable</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3"></div>
                                            <div class="col-md-6 mt-1" style="display: none" id="view_stamp_duty_div">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Stamp Duty <span
                                                            class="text-danger">*</span>:</label>
                                                    <input type="text" class="form-control" name="stamp_duty"
                                                        id="view_stamp_duty">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                                <hr class="mb-2">
                                <fieldset class="mt-2">
                                    <legend>Bank Details</legend>
                                    <div class="row">
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Bank
                                                    Name <span class="text-danger">*</span> :</label>
                                                <input name="bank_id" id="view_bank_id" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Branch
                                                    Name <span class="text-danger">*</span>
                                                    :</label>
                                                <input name="branch_id" id="view_branch_id" class="form-control">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Account
                                                    Number <span class="text-danger">*</span>
                                                    :</label>
                                                <input type="text" class="form-control" name="bank_account_no"
                                                    id="view_bank_account_no">
                                            </div>
                                        </div>
                                    </div>
                                </fieldset>
                                <input type="hidden" name="od_rate" id="od_rate">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" data-bs-backdrop="static" id="facilityCancel" tabindex="-1"
        aria-labelledby="exampleModalgridLabel" aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalgridLabel">Facility Cancel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="submitFormReject"
                        action="{{ route('leasing.leasing_facility_cancel.store') }}">
                        @csrf
                        <input type="hidden" name="facility_id" id="cancel_facility_id">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div class="form-group">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control" id="request_user_remark" name="request_user_remark" placeholder="Enter Comment"></textarea>
                                </div>
                            </div><!--end col-->
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="button" class="btn btn-primary" id="submitFormBtnReject">Save</button>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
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
        $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('customer_code')) {
                const customerCode = urlParams.get('customer_code');
                $('.add-new').click();
                $('#customer_code').val(customerCode).trigger('change');
                urlParams.delete('customer_code');
                const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
                history.replaceState(null, '', newUrl);
            }
        });
        $(function() {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('leasing.leasing_facility_details.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'customer.code',
                        name: 'customer.code',
                        searchable: false,
                    },
                    {
                    data: 'customer.nic',
                    name: 'customer.nic'
                    },
                    {
                        data: 'facility_code',
                        name: 'facility_code'
                    },
                    {
                        data: 'fdo',
                        name: 'fdo.name',
                        searchable: false,
                    },
                    {
                        data: 'inspection_date',
                        name: 'inspection_date'
                    },
                    {
                        data: 'grunting_date',
                        name: 'grunting_date'
                    },
                    {
                        data: 'down_payment',
                        name: 'down_payment',
                        render: function(data, type, row) {
                            return data.replace('_', ' ').replace(/\b\w/g, function(char) {
                                return char.toUpperCase();
                            });
                        }
                    },
                    {
                        data: 'market_value',
                        name: 'market_value',
                        searchable: false,
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }

                    },
                    {
                        data: 'vehicle_value',
                        name: 'vehicle_value',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'final_facility_amount',
                        name: 'final_facility_amount',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'interest_rate',
                        name: 'interest_rate',
                    },
                    {
                        data: 'repayment_type',
                        name: 'repayment_type',
                    },
                    {
                        data: 'period',
                        name: 'period',
                    },
                    {
                        data: 'installment',
                        name: 'installment',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'current_balance',
                        name: 'current_balance',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'stamp_duty_applicable',
                        name: 'stamp_duty_applicable',
                    },
                    {
                        data: 'stamp_duty',
                        name: 'stamp_duty',
                    },
                    {
                        data: 'facility_charges_status',
                        name: 'facility_charges_status'
                    },
                    {
                        data: 'facility_status',
                        name: 'facility_status'
                    },
                    {
                        data: 'approved_status',
                        name: 'approved_status'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],
            });
        });

        $(document).ready(function() {
            $.ajax({
                url: '{{ route('leasing.loan_officers') }}',
                type: 'GET',
                dataType: 'json',
                success: function(data) {

                    $.each(data, function(key, fdo) {
                        $("#loan_officer").append($("<option />")
                            .val(fdo.id)
                            .text(fdo.name + "-" + fdo.user_details.nic));
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        });

        //Get Products And Facility After Change Customer Code
        $(document).on('change', '#customer_code', function() {
            try {
                var code = $(this).val();
                form_reset();
                $.ajax({
                    type: 'GET',
                    url: '{{ route('leasing.get_customer_detail_for_facility') }}',
                    data: {
                        code: code
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#facility_code').val(' ');
                        $('#facility_code').val(response.code);
                        $('#insurance_premium').val(parseFloat(response.insurancePremium).toFixed(2));
                        $('#capitalized_insurance_premium').val(parseFloat(response.insurancePremium)
                            .toFixed(2));
                        var select = $('#product_id');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response.data, function(index, option) {
                            select.append('<option value="' + option.id + '">' +
                                option.product_name + '</option>');
                        });

                    },
                    error: function(xhr, status, error) {
                        $('#facility_code').val(' ');
                        console.error('AJAX Error:', error);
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
                                location.reload();
                            });
                        }
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        //Get Periods After Change Product
        $(document).on('change', '#product_id', function() {
            try {
                var id = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: '{{ route('leasing.loan_periods') }}',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#total_interest_amount').val(' ');
                        $('#no_of_installment').val(' ');
                        $('#installment_value').val(' ');
                        $('#interest_rate').val(' ');
                        $('#repayment_type').val(' ');
                        $('#od_rate').val(' ');
                        var select = $('#period_id');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response.data, function(index, option) {
                            select.append('<option value="' + option.period_data.id + '">' +
                                option.period_data.period + '-' + option.period_data.type +
                                '</option>');
                        });
                        select.trigger('change');
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        //Get Interest Rate,No OF Installment,Repayment Type After Change Period
        $(document).on('change', '#period_id', function() {
            try {
                var id = $(this).val();
                var product_id = $('#product_id').val();
                $('#total_interest_amount').val(' ');
                $('#no_of_installment').val(' ');
                $('#installment_value').val(' ');
                $('#interest_rate').val(' ');
                $('#repayment_type').val(' ');
                $('#od_rate').val(' ');
                $.ajax({
                    type: 'GET',
                    url: '{{ route('leasing.get_product_periods_rate') }}',
                    data: {
                        id: id,
                        product_id: product_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#interest_rate').val(response.data.interest_rate);
                        $('#od_rate').val(response.data.od_rate);
                        $('#no_of_installment').val(response.data.period_data.period);
                        $('#repayment_type').val(response.data.period_data.type);
                    },
                    error: function(xhr, status, error) {
                        $('#no_of_installment').val(' ');
                        $('#installment_value').val(' ');
                        $('#interest_rate').val(' ');
                        $('#repayment_type').val(' ');
                        $('#od_rate').val(' ');
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        // Start Increase Facility Amount If Capitalized

        $('#insurance_premium_capitalize').change(function() {
            var facility = (parseFloat($('#final_facility_amount').val()) === 0) ? parseFloat($('#facility_amount')
                .val()) : parseFloat($('#final_facility_amount').val());
            if ($(this).is(':checked')) {
                $('#insurance_premium_capitalize').val(1);
                var newFacility = facility + (parseFloat($('#capitalized_insurance_premium').val()) || 0);
                $('#final_facility_amount').val(parseFloat(newFacility).toFixed(2));
                getInstallment();
            } else {
                $('#insurance_premium_capitalize').val(0);
                var newFacility = parseFloat($('#final_facility_amount').val()) - (parseFloat($(
                    '#capitalized_insurance_premium').val()) || 0);
                $('#final_facility_amount').val(parseFloat(newFacility).toFixed(2));
                getInstallment();
            }
        });

        $('#rmv_charges_capitalize').change(function() {
            var facility = (parseFloat($('#final_facility_amount').val()) === 0) ? parseFloat($('#facility_amount')
                .val()) : parseFloat($('#final_facility_amount').val());
            if ($(this).is(':checked')) {
                $('#rmv_charges_capitalize').val(1);

                var newFacility = facility + (parseFloat($('#capitalized_rmv_charge').val()) || 0);
                $('#final_facility_amount').val(parseFloat(newFacility).toFixed(2));
                getInstallment();
            } else {
                $('#rmv_charges_capitalize').val(0);
                var newFacility = parseFloat($('#final_facility_amount').val()) - (parseFloat($(
                        '#capitalized_rmv_charge')
                    .val()) || 0);
                $('#final_facility_amount').val(parseFloat(newFacility).toFixed(2));
                getInstallment();
            }
        });

        $('#cash_in_hand_rmv_charges').on('change', function() {
            $('#rmv_charges_capitalize').prop('checked', false);

            var charge = parseFloat($('#rmv_charges').val());
            var cash = parseFloat($(this).val() || 0);

            if (cash > charge) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Input',
                    text: 'Entered value cannot be greater than the charge.',
                });
                $(this).val('');
                $('#capitalized_rmv_charge').val(charge);
                return;
            }
            var capitalized_rmv_charge = (charge - cash);
            $('#capitalized_rmv_charge').val(parseFloat(capitalized_rmv_charge).toFixed(2));
            updateFinalFacilityAmount();
        });

        $('#commission_amount_capitalize').change(function() {
            var facility = (parseFloat($('#final_facility_amount').val()) === 0) ? parseFloat($('#facility_amount')
                .val()) : parseFloat($('#final_facility_amount').val());
            if ($(this).is(':checked')) {
                $('#commission_amount_capitalize').val(1);
                $('#final_facility_amount').val(parseFloat(facility + parseFloat($('#introducer_commission_amount')
                    .val() ?? 0)).toFixed(2) ?? 0);
                getInstallment();
            } else {
                $('#commission_amount_capitalize').val(0);
                $('#final_facility_amount').val(parseFloat(parseFloat($('#final_facility_amount').val()) -
                    parseFloat($('#introducer_commission_amount').val() ?? 0)).toFixed(2) ?? 0);
                getInstallment();
            }
        });

        $('#valuation_charges_capitalize').change(function() {
            var facility = (parseFloat($('#final_facility_amount').val()) === 0) ? parseFloat($('#facility_amount')
                .val()) : parseFloat($('#final_facility_amount').val());
            if ($(this).is(':checked')) {
                $('#valuation_charges_capitalize').val(1);
                $('#final_facility_amount').val(parseFloat(facility + parseFloat($('#valuation_charges')
                    .val() ?? 0)).toFixed(2) ?? 0);
                getInstallment();
            } else {
                $('#valuation_charges_capitalize').val(0);
                $('#final_facility_amount').val(parseFloat(parseFloat($('#final_facility_amount').val()) -
                    parseFloat($('#valuation_charges').val() ?? 0)).toFixed(2) ?? 0);
                getInstallment();
            }
        });

        $('#doc_charges_capitalize').change(function() {
            var facility = (parseFloat($('#final_facility_amount').val()) === 0) ? parseFloat($('#facility_amount')
                .val()) : parseFloat($('#final_facility_amount').val());
            if ($(this).is(':checked')) {
                $('#doc_charges_capitalize').val(1);
                $('#final_facility_amount').val(parseFloat(facility + parseFloat($('#doc_charges')
                    .val() ?? 0)).toFixed(2) ?? 0);
                getInstallment();
            } else {
                $('#doc_charges_capitalize').val(0);
                $('#final_facility_amount').val(parseFloat(parseFloat($('#final_facility_amount').val()) -
                    parseFloat($('#doc_charges').val() ?? 0)).toFixed(2) ?? 0);
                getInstallment();
            }
        });

        $('#staff_commission_capitalize').change(function() {
            var facility = (parseFloat($('#final_facility_amount').val()) === 0) ? parseFloat($('#facility_amount')
                .val()) : parseFloat($('#final_facility_amount').val());
            if ($(this).is(':checked')) {
                $('#staff_commission_capitalize').val(1);
                $('#final_facility_amount').val(parseFloat(facility + parseFloat($('#staff_commission')
                    .val() ?? 0)).toFixed(2) ?? 0);
                getInstallment();
            } else {
                $('#staff_commission_capitalize').val(0);
                $('#final_facility_amount').val(parseFloat(parseFloat($('#final_facility_amount').val()) -
                    parseFloat($('#staff_commission').val() ?? 0)).toFixed(2) ?? 0);
                getInstallment();
            }
        });

        $('#rmv_charges').on('input', function() {
            var charge = $(this).val();
            $('#capitalized_rmv_charge').val(parseFloat(charge).toFixed(2));
        });

        $('#cash_in_hand_insurance_premium').on('change', function() {
            $('#insurance_premium_capitalize').prop('checked', false);
            var charge = parseFloat($('#insurance_premium').val());
            var cash = parseFloat($(this).val() || 0);

            if (cash > charge) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Input',
                    text: 'Entered value cannot be greater than the charge.',
                });
                $(this).val('');
                $('#capitalized_insurance_premium').val(charge);
                return;
            }
            var capitalized_insurance_premium = (charge - cash);
            $('#capitalized_insurance_premium').val(parseFloat(capitalized_insurance_premium).toFixed(2));
            updateFinalFacilityAmount();
        });

        function updateFinalFacilityAmount() {
            $('#final_facility_amount').val(0.00);

            var finalAmount = 0;
            var facility = (parseFloat($('#final_facility_amount').val()) === 0) ? parseFloat($('#facility_amount')
                .val()) : parseFloat($('#final_facility_amount').val());

            if ($('#rmv_charges_capitalize').is(':checked')) {
                var capitalizedRmv = parseFloat($('#capitalized_rmv_charge').val() || 0);
                finalAmount += capitalizedRmv;
            }

            if ($('#insurance_premium_capitalize').is(':checked')) {
                var capitalizedInsurance = parseFloat($('#capitalized_insurance_premium').val() || 0);
                finalAmount += capitalizedInsurance;
            }

            if ($('#commission_amount_capitalize').is(':checked')) {
                var commissionAmount = parseFloat($('#introducer_commission_amount').val() || 0);
                finalAmount += commissionAmount;
            }

            if ($('#valuation_charges_capitalize').is(':checked')) {
                var valuationCharges = parseFloat($('#valuation_charges').val() || 0);
                finalAmount += valuationCharges;
            }

            if ($('#doc_charges_capitalize').is(':checked')) {
                var docCharges = parseFloat($('#doc_charges').val() || 0);
                finalAmount += docCharges;
            }

            if ($('#staff_commission_capitalize').is(':checked')) {
                var staffCommission = parseFloat($('#staff_commission').val() || 0);
                finalAmount += staffCommission;
            }


            var finalFacilityAmount = parseFloat(facility) + parseFloat(finalAmount);

            $('#final_facility_amount').val(parseFloat(finalFacilityAmount).toFixed(2));
        }


        $(document).on('change', '#facility_amount', function(e) {
            e.preventDefault();
            var facilityAmount = $(this).val();
            $('#insurance_premium_capitalize').prop('checked', false);
            $('#rmv_charges_capitalize').prop('checked', false);
            $('#commission_amount_capitalize').prop('checked', false);
            $('#valuation_charges_capitalize').prop('checked', false);
            $('#doc_charges_capitalize').prop('checked', false);
            $('#staff_commission_capitalize').prop('checked', false);
            $('#final_facility_amount').val(parseFloat(facilityAmount).toFixed(2));
            commissionAmount();
            getInstallment();
        });

        $(document).on('change', '#commission_rate', function(e) {
            e.preventDefault();
            let commissionRate = parseFloat($(this).val());

            if (commissionRate > 2) {
                Swal.fire({
                    icon: 'error',
                    title: 'Invalid Commission Rate',
                    text: 'Commission rate cannot be greater than 2',
                    confirmButtonText: 'OK'
                });

                $(this).val(2);
                $('#commission_amount_capitalize').prop('checked', false);

                commissionAmount();
                updateFinalFacilityAmount();
                return;
            }
            $('#commission_amount_capitalize').prop('checked', false);

            commissionAmount();
            updateFinalFacilityAmount();
        });


        //End Increase Facility Amount If Capitalized
        function commissionAmount() {
            var commission_rate = parseFloat($('#commission_rate').val()) ?? 2;
            var facilityAmount = parseFloat($('#facility_amount').val()) ?? 0;
            var commission_amount_capitalize = (facilityAmount * commission_rate) / 100;
            $('#introducer_commission_amount').val(parseFloat(commission_amount_capitalize));
        }

        function getInstallment() {
            try {
                var capitalizedFacilityAmount = (parseFloat($('#final_facility_amount').val()) === 0) ? parseFloat($(
                    '#facility_amount').val()) : parseFloat($('#final_facility_amount').val());

                var product_period = $('#period_id').val();
                var down_payment = $('#down_payment').val();
                var interest_rate = $('#interest_rate').val();

                console.log(interest_rate);
                $('#installment_value').val(' ');

                if (interest_rate !== null) {
                    $.ajax({
                        type: 'GET',
                        url: '{{ route('leasing.loan_installment') }}',
                        data: {
                            product_period: product_period,
                            facility_amount: capitalizedFacilityAmount,
                            interest_rate: interest_rate,
                            down_payment: down_payment,
                        },
                        dataType: 'json',
                        success: function(response) {
                            // console.log(response);
                            $('#installment_value').val(response.installment.installment_value.toFixed(2));
                            $('#total_interest_amount').val(response.installment.total_interest_amount.toFixed(
                                2));
                            $('#agreed_amount').val(response.installment.total_value.toFixed(2));
                        },
                        error: function(xhr, status, error) {
                            $('#installment_value').val(' ');
                            console.error('AJAX Error:', error);
                        }
                    });
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        $(document).on('change', '#down_payment', function(e) {
            e.preventDefault();
            try {
                var down_payment = $(this).val();
                var facility_amount = $('#facility_amount').val() ?? 0;
                var product_period = $('#period_id').val();
                var interest_rate = $('#interest_rate').val() ?? 0;
                $('#installment_value').val(' ');
                $.ajax({
                    type: 'GET',
                    url: '{{ route('leasing.loan_installment') }}',
                    data: {
                        product_period: product_period,
                        facility_amount: facility_amount,
                        interest_rate: interest_rate,
                        down_payment: down_payment,
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#installment_value').val(response.installment.installment_value.toFixed(2));
                        $('#total_interest_amount').val(response.installment.total_interest_amount
                            .toFixed(2));
                        $('#agreed_amount').val(response.installment.total_value.toFixed(2));
                    },
                    error: function(xhr, status, error) {
                        $('#installment_value').val(' ');
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        function form_reset() {
            $('#facility_code').val(' ');
            $('#inspection_date').val(' ');
            $('#product_id').val(' ');
            $('#repayment_type').val(' ');
            $('#facility_amount').val(' ');
            $('#interest_rate').val(' ');
            $('#total_interest_amount').val(' ');
            $('#no_of_installment').val(' ');
            $('#installment_value').val(' ');
            $('#od_rate').val(' ');
            $('#product_period').val(' ');
        }

        $('#stamp_duty_applicable').change(function(e) {
            e.preventDefault();
            if ($(this).is(':checked')) {
                $('#stamp_duty_div').show(1000);
                $(this).val('applicable')
            } else {
                $('#stamp_duty_div').hide();
                $(this).val('non-applicable')
            }
        });

        $(document).on('change', '#bank_id', function() {
            try {
                var id = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: '/group_loan/facility_details/get_bank_branches/' + id,
                    dataType: 'json',
                    success: function(response) {
                        var select = $('#branch_id');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response, function(index, option) {
                            select.append('<option value="' + option.id + '">' + option
                                .bank_branch_code + " - " + option.bank_branch_name +
                                '</option>');
                        });
                        select.trigger('change');
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        $(document).on('click', '#btnView', function() {
            try {
                $('#viewFacility').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                var id = $(this).data('id');
                $.ajax({
                    type: 'GET',
                    url: "/leasing/facility-details/" + id + '/edit',
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        var activeFdoNames = $.map(data.facility_details?.fdo || [], function(fdo) {
                            // console.log(fdo.fdo_status); // Ensure this logs the status for each fdo
                            if (fdo.fdo_status == "active") {
                                return fdo.fdo.name;
                            }
                        });
                        // Facility Details
                        $('#view_customer_code').val(data.facility_details?.customer?.code ?? '');
                        $('#view_fdo').val(activeFdoNames);
                        $('#view_facility_code').val(data.facility_details?.facility_code ?? '');
                        $('#view_market_value').val(parseFloat(data.facility_details?.market_value)
                            .toFixed(2) ?? '');
                        $('#view_vehicle_value').val(parseFloat(data.facility_details?.vehicle_value)
                            .toFixed(2) ?? '');
                        $('#view_inspection_date').val(data.facility_details?.inspection_date ?? '');
                        $('#view_down_payment').val(data.facility_details?.down_payment ?? '').trigger(
                            'change');
                        $('#view_product_id').val(data.facility_details?.products?.product_name ?? '');
                        $('#view_period_id').val(data.facility_details?.period ?? '');
                        $('#view_repayment_type').val(data.facility_details?.repayment_type ?? '');
                        $('#view_facility_amount').val(parseFloat(data.facility_details
                            ?.facility_amount).toFixed(2) ?? '');
                        $('#view_interest_rate').val(data.facility_details?.interest_rate ?? '');
                        $('#view_total_interest_amount').val(parseFloat(data.facility_details
                            ?.interest_balance).toFixed(2) ?? '');
                        $('#view_no_of_installment').val(data.facility_details?.no_of_installment ??
                            '');
                        $('#view_installment_value').val(parseFloat(data.facility_details?.installment)
                            .toFixed(2) ?? '');
                        $('#view_agreed_amount').val(parseFloat(data.facility_details?.agreed_amount)
                            .toFixed(2) ?? '');
                        $('#view_insurance_premium').val(parseFloat(data.facility_details
                            ?.insurance_premium).toFixed(2) ?? '');
                        $('#view_rmv_charges').val(isNaN(parseFloat(data.facility_details
                                .rmv_charges)) ? '0.00' : parseFloat(data.facility_details
                                .rmv_charges)
                            .toFixed(2));
                        $('#view_introducer_commission_amount').val(parseFloat(data.facility_details
                            ?.introducer_commission_amount).toFixed(2) ?? 0.00);
                        $('#view_valuation_charges').val(parseFloat(data.facility_details
                            ?.valuation_charges).toFixed(2) ?? 0.00);
                        $('#view_doc_charges').val(parseFloat(data.facility_details
                            ?.doc_charges).toFixed(2) ?? 0.00);
                        $('#view_staff_commission').val(parseFloat(data.facility_details
                            ?.staff_commission).toFixed(2) ?? 0.00);
                        $('#view_final_facility_amount').val(parseFloat(data.facility_details
                            ?.final_facility_amount).toFixed(2) ?? '');
                        $('#view_down_payment').val(parseFloat(data.facility_details?.agreed_amount)
                            .toFixed(2) ?? '');
                        $('#view_bank_id').val(data.facility_details?.bank_details?.bank?.bank_name ??
                            '');
                        $('#view_branch_id').val(data.facility_details?.bank_details?.branch
                            ?.bank_branch_name ?? '');
                        $('#view_bank_account_no').val(data.facility_details?.bank_details
                            ?.bank_account_no ?? '');
                        if (data.facility_details.stamp_duty_applicable === 'applicable') {
                            $('#view_stamp_duty_div').show(1000);
                            $('#view_stamp_duty_applicable').prop('checked', true);
                        } else {
                            $('#view_stamp_duty_div').hide();
                            $('#view_stamp_duty').val(data.facility_details?.stamp_duty ?? '');
                        }
                        if (data.facility_details.commission_amount_capitalize === 1)
                            $('#view_commission_amount_capitalize').prop('checked', true);
                        if (data.facility_details.rmv_charges_capitalize === 1)
                            $('#view_rmv_charges_capitalize').prop('checked', true);
                        if (data.facility_details.insurance_premium_capitalize === 1)
                            $('#view_insurance_premium_capitalize').prop('checked', true);
                        if (data.facility_details.valuation_charges_capitalize === 1)
                            $('#view_valuation_charges_capitalize').prop('checked', true);
                        if (data.facility_details.doc_charges_capitalize === 1)
                            $('#view_doc_charges_capitalize').prop('checked', true);
                        if (data.facility_details.staff_commission_capitalize === 1)
                            $('#view_staff_commission_capitalize').prop('checked', true);
                        $('#view_cash_in_hand_insurance_premium').val(parseFloat(data.facility_details
                            ?.cash_in_hand_insurance_premium ?? 0).toFixed(2));
                        $('#view_capitalized_insurance_premium').val(parseFloat(data.facility_details
                            ?.capitalized_insurance_premium ?? 0).toFixed(2));
                        $('#view_cash_in_hand_rmv_charges').val(parseFloat(data.facility_details
                            ?.cash_in_hand_rmv_charges ?? 0).toFixed(2));
                        $('#view_capitalized_rmv_charge').val(parseFloat(data.facility_details
                            ?.capitalized_rmv_charge ?? 0).toFixed(2));
                        $('#viewFacility').modal('show');
                    },
                    error: function(xhr, status, error) {
                        console.log(xhr, status, error);
                    }
                });

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '#btnCancel', function() {
            try {
                var id = $(this).data('id');
                $('#cancel_facility_id').val(id);
                $('#facilityCancel').modal('show');
            } catch (error) {
                console.error('Error:', error);
            }
        });

        $(document).on('click', '.btn-schedule', function() {
            const id = $(this).data('data');
            $.ajax({
                type: 'GET',
                url: "/leasing/reports/installment_schedule/" + id,
                processData: false,
                contentType: false,
                success: function(data) {
                    function populateLoanSchedule(data) {
                        const tableBody = document.getElementById('loan-schedule-body');
                        tableBody.innerHTML = ''; // Clear existing rows

                        data.forEach(item => {
                            const row = document.createElement('tr');
                            row.innerHTML = `
                            <td>${item.period}</td>
                            <td>${item.due_date}</td>
                            <td>${item.interest_due_amount.toFixed(2)}</td>
                            <td>${item.capital_due_amount.toFixed(2)}</td>
                            <td>${item.installment_amount.toFixed(2)}</td>`;
                            tableBody.appendChild(row);
                        });
                    }

                    // Populate the table with the data received from AJAX response
                    populateLoanSchedule(data);
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#view-schedule').modal('show');
        });

        $(document).on('change', '#bank_account_no', function() {
            try {
                var accNo = $(this).val();
                var cusCode = $('#customer_code').val();

                $.ajax({
                    type: 'GET',
                    url: '/leasing/find-exist-bank_acc',
                    data: {
                        bank_account_no: accNo,
                        customer_code: cusCode,
                    },
                    dataType: 'json',
                    success: function(response) {},
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                        if (xhr.status === 422) {
                            var errorMessage = xhr.responseJSON
                                .message;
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
                                $('#bank_account_no').val(' ');
                            });
                        }
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });
    </script>
@endsection
