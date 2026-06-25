@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }

    .form-check-left {
        position: relative;
        bottom: 23px;
        left: 150px;
    }

    .search {
        position: relative;
        top: 38px !important;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Verification Approval
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Personal Loan
        @endslot
        @slot('li_2')
            Approvals
        @endslot
        @slot('title')
            Verification Approval
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="viewFacility" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title text-center text-capitalize" id="varyingcontentModalLabel">Customer Full
                        Details</h3>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="row">
                        <div class="col-xl-12">
                            <div class="card">
                                <div class="card-body">
                                    <div class="step-arrow-nav mb-4">
                                        <ul class="nav nav-pills custom-nav nav-justified" role="tablist">
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link active" id="steparrow-customer-info-tab"
                                                        data-bs-toggle="pill"
                                                        data-bs-target="#customer-info" type="button" role="tab"
                                                        aria-controls="customer-info" aria-selected="true">Customer
                                                    Details
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="steparrow-family-info-tab"
                                                        data-bs-toggle="pill"
                                                        data-bs-target="#steparrow-family-info" type="button" role="tab"
                                                        aria-controls="steparrow-family-info" aria-selected="false">
                                                    Family Details
                                                </button>

                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="steparrow-credit-info-tab"
                                                        data-bs-toggle="pill"
                                                        data-bs-target="#steparrow-credit-info" type="button" role="tab"
                                                        aria-controls="steparrow-credit-info" aria-selected="false">
                                                    Credit Evaluation
                                                </button>
                                            </li>

                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="steparrow-facility-info-tab"
                                                        data-bs-toggle="pill"
                                                        data-bs-target="#steparrow-facility-info" type="button"
                                                        role="tab"
                                                        aria-controls="steparrow-facility-info" aria-selected="false">
                                                    Facility Details
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="pills-experience-tab" data-bs-toggle="pill"
                                                        data-bs-target="#pills-experience" type="button" role="tab"
                                                        aria-controls="pills-experience" aria-selected="false">Gurantor
                                                    Details
                                                </button>
                                            </li>
                                        </ul>
                                    </div>

                                    <div class="tab-content">
                                        <div class="tab-pane fade show active" id="customer-info" role="tabpanel"
                                             aria-labelledby="steparrow-customer-info-tab">
                                            <div class="row m-2">
                                                <div class="row border-5">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="message-text" class="col-form-label">Customer
                                                                Code <span
                                                                    class="req_star">*</span> :</label>
                                                            <input type="text" class="form-control customer_code"
                                                                   name="customer_code"
                                                                   id="customer_code"
                                                                   disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="message-text" class="col-form-label">Facility
                                                                Code <span
                                                                    class="req_star">*</span> :</label>
                                                            <input type="text" class="form-control facilityCode"
                                                                   name="facility_code"
                                                                   id="facilityCode" disabled>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row m-1 mt-4">
                                                    <h4 class="text-bold text-capitalize mt-3 text-center mb-2 text-dark">
                                                        Customer Details</h4>
                                                    <hr class="mt-2 mb-2">
                                                    <div class="image-zoom-container mb-5 text-center mt-3">
                                                        <img src="" alt="Image"
                                                             class="avatar-lg rounded-circle enlarge-on-hover"
                                                             id="avatar">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="branch_id" class="col-form-label text-md-end">Branch
                                                            <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="branch_id" name="branch_id">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="province_id" class="col-form-label text-md-end">Provinces
                                                            <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="province_id" name="province_id">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="district_id" class="col-form-label text-md-end">District
                                                            <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="district_id" name="district_id">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="city_id" class="col-form-label text-md-end">City
                                                            <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="city_id" name="city_id">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="postal_code" class="col-form-label text-md-end">Postal
                                                            Code</label>
                                                        <input type="text" class="form-control" id="postal_code"
                                                               name="postal_code"
                                                               placeholder="Postal Code"/>
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="g_s_division_name"
                                                               class="col-form-label text-md-end">G/S Division
                                                            Name</label>
                                                        <input type="text" class="form-control" id="g_s_division_name"
                                                               name="g_s_division_name"
                                                               placeholder="Grama Seva Division"/>
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="nic" class="col-form-label text-md-end">NIC <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="nic" name="nic"
                                                               placeholder="NIC"/>
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="title" class="col-form-label text-md-end">Title
                                                            <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="title" name="title">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="full_name" class="col-form-label text-md-end">Full
                                                            Name <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="full_name"
                                                               name="full_name"/>
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="name_with_initial"
                                                               class="col-form-label text-md-end">Name With
                                                            Initial
                                                            <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" readonly
                                                               id="name_with_initial"
                                                               name="name_with_initial"/>
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="gender" class="col-form-label text-md-end">Gender
                                                            <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="gender" name="gender">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="dob" class="col-form-label text-md-end dob">Date of
                                                            Birth</label>
                                                        <input type="text" class="form-control" name="dob" id="dob">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="religion" class="col-form-label text-md-end">Religion
                                                            <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="religion" name="religion">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="nationality" class="col-form-label text-md-end">Nationality
                                                            <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="nationality" name="nationality">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="permanent_address"
                                                               class="col-form-label text-md-end">Permanent
                                                            Address
                                                            <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="permanent_address"
                                                               name="permanent_address"/>
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="residential" class="col-form-label text-md-end">Residential
                                                            Address</label>
                                                        <input type="text" class="form-control" id="residential"
                                                               name="residential"/>
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="marital_status" class="col-form-label text-md-end">Marital
                                                            Status
                                                            <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="marital_status"
                                                               name="marital_status">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="mobile_no" class="col-form-label text-md-end">Mobile
                                                            No <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="mobile_no"
                                                               name="mobile_no"/>
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="land_line" class="col-form-label text-md-end">Land
                                                            Line No</label>
                                                        <input type="text" class="form-control" id="land_line"
                                                               name="land_line"/>
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="joining_date" class="col-form-label text-md-end">Joining
                                                            Date <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" name="joining_date"
                                                               id="joining_date">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end tab pane -->

                                        <div class="tab-pane fade" id="steparrow-family-info" role="tabpanel"
                                             aria-labelledby="steparrow-family-info-tab">
                                            <div class="row m-1 mt-4">
                                                <h4 class="text-bold text-capitalize mt-3 text-center mb-2 text-dark">
                                                    Family Details</h4>
                                                <hr class="mt-2 mb-2">
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">Customer
                                                        <span
                                                            class="text-danger"> *</span></label>
                                                    <input class="form-control" id="customer_id" name="customer_id">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">Spouse/NIC<span
                                                            class="text-danger"> *</span></label>
                                                    <input type="text" class="form-control col-md-4" id="spouce_nic"
                                                           name="spouce_nic"
                                                           placeholder="Spouse NIC"/>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">Spouse/Other
                                                        name
                                                        <span class="text-danger"> *</span></label>
                                                    <input type="text" class="form-control col-md-4" id="spouce_name"
                                                           name="spouce_name"
                                                           placeholder="Spouse Name"/>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">Relationship
                                                        <span
                                                            class="text-danger"> *</span></label>
                                                    <input class="form-control" id="relationship_id"
                                                           name="relationship_id">
                                                </div>

                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">Date
                                                        of Birth <span
                                                            class="text-danger"> *</span></label>
                                                    <input class="form-control dob" id="fdob" name="dob"
                                                           placeholder="Date Of Birth"/>
                                                </div>

                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">No
                                                        of Family
                                                        Members <span class="text-danger"> *</span></label>
                                                    <input type="number" class="form-control col-md-4"
                                                           id="no_of_family_members"
                                                           name="no_of_family_members"
                                                           placeholder="No Of Family Members"/>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">No
                                                        of Dependents
                                                        <span class="text-danger"> *</span></label>
                                                    <input type="number" class="form-control col-md-4"
                                                           id="no_of_dependents"
                                                           name="no_of_dependents" placeholder="No Of Dependents"/>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">Mobile
                                                        No
                                                        <span class="text-danger"> *</span></label>
                                                    <input type="text" class="form-control col-md-4" id="fmobile_no"
                                                           name="mobile_no"/>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">Education
                                                        <span class="text-danger"> *</span></label>
                                                    <input class="form-control" id="education" name="education">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">Occupation
                                                        <span class="text-danger"> *</span></label>
                                                    <input class="form-control" id="occupation" name="occupation">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">Spouse/Other
                                                        Income
                                                    </label>
                                                    <input type="text" class="form-control col-md-4" id="other_income"
                                                           name="other_income"/>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">
                                                        Moveable Property
                                                    </label>
                                                    <input type="text" class="form-control col-md-4"
                                                           id="moveable_property"
                                                           name="moveable_property"/>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">
                                                        Immovable Property
                                                    </label>
                                                    <input type="text" class="form-control col-md-4"
                                                           id="immovable_property"
                                                           name="immovable_property"/>
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">Saving</label>
                                                    <input type="number" class="form-control col-md-4" id="saving"
                                                           name="saving"/>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end tab pane -->
                                        <div class="tab-pane fade" id="steparrow-credit-info" role="tabpanel"
                                             aria-labelledby="steparrow-credit-info-tab">
                                            <div class="row mt-4 m-1">
                                                <h4 class="text-bold text-capitalize mt-3 text-center mb-2">Credit
                                                    Evaluation</h4>
                                                <hr class="mt-2 mb-2">
                                                <div class="row">
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="business_place_name" class="col-form-label">Business
                                                                Place Name:</label>
                                                            <input type="text" class="form-control"
                                                                   name="business_place_name"
                                                                   id="business_place_name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="business_contact_no" class="col-form-label">Business
                                                                Contact No:</label>
                                                            <input type="text" class="form-control"
                                                                   name="business_contact_no"
                                                                   id="business_contact_no">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="business_address" class="col-form-label">Business
                                                                Address:</label>
                                                            <input type="text" class="form-control"
                                                                   name="business_address"
                                                                   id="business_address">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="business_category_id" class="col-form-label">Nature
                                                                of Business:</label>
                                                            <input class="form-control" id="business_category_id"
                                                                   name="business_category_id">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="duration_of_business" class="col-form-label">Duration
                                                                of Business <span
                                                                    class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                   name="duration_of_business"
                                                                   id="duration_of_business">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="profit_of_business" class="col-form-label">Profit
                                                                From Business <span
                                                                    class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                   name="profit_of_business"
                                                                   id="profit_of_business">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="net_salary" class="col-form-label">Net Salary
                                                                <span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control" name="net_salary"
                                                                   id="net_salary">
                                                        </div>
                                                    </div>
                                                </div>

                                                <!-- Other Income Section -->
                                                <fieldset class="mt-4 p-3">
                                                    <legend class="h5 text-center">Other Income</legend>
                                                    <hr class="mt-2 mb-2">
                                                    <div id="item-container">
                                                        <!-- Initial item -->
                                                        <div class="item">
                                                            <div class="row">
                                                                <div class="col-md-6 col-12">
                                                                    <div class="form-group">
                                                                        <label for="other_income_description"
                                                                               class="col-form-label">Description:</label>
                                                                        <input type="text"
                                                                               class="form-control other_income_description"
                                                                               name="other_income_description[]">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 col-12">
                                                                    <div class="form-group">
                                                                        <label for="other_income_amount"
                                                                               class="col-form-label">Amount:</label>
                                                                        <input type="text"
                                                                               class="form-control other_income_amount"
                                                                               name="other_income_amount[]">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6 col-12">
                                                            <div class="form-group">
                                                                <label for="other_income_total" class="col-form-label">Total
                                                                    Other Income <span
                                                                        class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                       name="other_income_total"
                                                                       id="other_income_total" value="0" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-12">
                                                        <div class="form-group">
                                                            <label for="total_income" class="col-form-label"><strong>Total
                                                                    Income <span
                                                                        class="text-danger">*</span>:</strong></label>
                                                            <input type="text" class="form-control" name="total_income"
                                                                   id="total_income"
                                                                   value="0" readonly>
                                                        </div>
                                                    </div>
                                                </fieldset>

                                                <!-- Deduction Section -->
                                                <fieldset class="mt-4 p-3">
                                                    <legend class="h5 text-center">Deduction</legend>
                                                    <hr class="mt-2 mb-2">
                                                    <div class="col-md-6 col-12">
                                                        <div class="form-group">
                                                            <label for="family_expenses" class="col-form-label">Family
                                                                Expenses <span
                                                                    class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                   name="family_expenses" id="family_expenses">
                                                        </div>
                                                    </div>
                                                </fieldset>

                                                <!-- Credit Card Information Section -->
                                                <fieldset class="mt-4 p-3">
                                                    <legend class="h5 text-center">Credit Card Information</legend>
                                                    <hr class="mt-2 mb-2">
                                                    <div id="credit_card_information">
                                                        <!-- Initial item -->
                                                        <div class="credit-card-item">
                                                            <div class="row">
                                                                <div class="col-md-4 col-12">
                                                                    <div class="form-group">
                                                                        <label for="bank_name" class="col-form-label">Bank
                                                                            Name:</label>
                                                                        <input type="text"
                                                                               class="form-control bank_name"
                                                                               name="bank_name[]">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4 col-12">
                                                                    <div class="form-group">
                                                                        <label for="credit_limit"
                                                                               class="col-form-label">Credit
                                                                            Limit:</label>
                                                                        <input type="text"
                                                                               class="form-control credit_limit"
                                                                               name="credit_limit[]">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4 col-12">
                                                                    <div class="form-group">
                                                                        <label for="monthly_comitment"
                                                                               class="col-form-label">Monthly
                                                                            Commitment:</label>
                                                                        <input type="text"
                                                                               class="form-control monthly_comitment"
                                                                               name="monthly_comitment[]">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 col-12">
                                                        <div class="form-group">
                                                            <label for="total_credit_card" class="col-form-label">Total
                                                                Credit Card Commitment
                                                                <span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                   name="total_credit_card"
                                                                   id="total_credit_card" value="0" readonly>
                                                        </div>
                                                    </div>
                                                </fieldset>

                                                <!-- Existing Loan Information Section -->
                                                <fieldset class="mt-4 p-3">
                                                    <legend class="h5 text-center text-center">Existing Loan
                                                        Information
                                                    </legend>
                                                    <hr class="mt-2 mb-2">
                                                    <div id="existing_loan_Information">
                                                        <!-- Initial item -->
                                                        <div class="loan-item">
                                                            <div class="row">
                                                                <div class="col-md-4 col-12">
                                                                    <div class="form-group">
                                                                        <label for="company" class="col-form-label">Company:</label>
                                                                        <input type="text" class="form-control company"
                                                                               name="company[]">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4 col-12">
                                                                    <div class="form-group">
                                                                        <label for="loan_amount" class="col-form-label">Loan
                                                                            Amount
                                                                            (LKR):</label>
                                                                        <input type="text"
                                                                               class="form-control loan_amount"
                                                                               name="loan_amount[]">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4 col-12">
                                                                    <div class="form-group">
                                                                        <label for="installment" class="col-form-label">Installment
                                                                            (LKR):</label>
                                                                        <input type="text"
                                                                               class="form-control installment"
                                                                               name="installment[]">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-12">
                                                        <div class="form-group">
                                                            <label for="total_existing_loan" class="col-form-label">Total
                                                                Existing Loan <span
                                                                    class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                   name="total_existing_loan"
                                                                   id="total_existing_loan" value="0" readonly>
                                                        </div>
                                                    </div>
                                                </fieldset>

                                                <!-- Other Expenses Section -->
                                                <fieldset class="mt-4 p-3">
                                                    <legend class="h5 text-center">Other Expenses</legend>
                                                    <hr class="mt-2 mb-2">
                                                    <div id="other_expenses">
                                                        <!-- Initial item -->
                                                        <div class="expense-item">
                                                            <div class="row">
                                                                <div class="col-md-6 col-12">
                                                                    <div class="form-group">
                                                                        <label for="other_ex_reason"
                                                                               class="col-form-label">Description:</label>
                                                                        <input type="text"
                                                                               class="form-control other_ex_reason"
                                                                               name="other_ex_reason[]">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 col-12">
                                                                    <div class="form-group">
                                                                        <label for="other_ex_amount"
                                                                               class="col-form-label">Amount:</label>
                                                                        <input type="text"
                                                                               class="form-control other_ex_amount"
                                                                               name="other_ex_amount[]">
                                                                    </div>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="row">
                                                        <div class="col-md-6 col-12">
                                                            <div class="form-group">
                                                                <label for="total_expenses" class="col-form-label">Total
                                                                    Expenses <span
                                                                        class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                       name="total_expenses"
                                                                       id="total_expenses" value="0">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>

                                                <hr>
                                                <div class="row">
                                                    <div class="col-md-6 col-12">
                                                        <div class="form-group">
                                                            <label for="total_monthly_income" class="col-form-label">Total
                                                                Monthly
                                                                Income:</label>
                                                            <input type="text" class="form-control"
                                                                   name="total_monthly_income"
                                                                   id="total_monthly_income">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-12">
                                                        <div class="form-group">
                                                            <label for="total_monthly_expenses" class="col-form-label">Total
                                                                Monthly Expenses
                                                                <span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                   name="total_monthly_expenses"
                                                                   id="total_monthly_expenses">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 col-12 mb-4">
                                                        <div class="form-group">
                                                            <label for="net_cash_in_hand" class="col-form-label">Net
                                                                Cash in Hand <span
                                                                    class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                   name="net_cash_in_hand"
                                                                   id="net_cash_in_hand">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="steparrow-facility-info" role="tabpanel"
                                             aria-labelledby="steparrow-facility-info-tab">
                                            <div class="row m-1 mt-4">
                                                <h4 class="text-bold text-capitalize mt-3 text-center">Facility
                                                    Details</h4>
                                                <hr class="mt-2 mb-2">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Customer Code
                                                            <span
                                                                class="req_star">*</span> :</label>
                                                        <input type="text" class="form-control customer_code"
                                                               name="customer_code"
                                                               id="customer_code"
                                                               disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Facility Code
                                                            <span
                                                                class="req_star">*</span> :</label>
                                                        <input type="text" class="form-control facilityCode"
                                                               name="facility_code"
                                                               id="facilityCode" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Inspection Date
                                                            <span class="req_star">*</span>
                                                            :</label>
                                                        <input type="text" class="form-control"
                                                               data-provider="flatpickr "
                                                               data-date-format="Y-m-d" name="inspection_date"
                                                               id="inspection_date" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Product <span
                                                                class="req_star">*</span>
                                                            :</label>
                                                        <input type="text" name="product_id" id="product_id"
                                                               class="form-control"
                                                               data-live-search="true" disabled>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Period <span
                                                                class="req_star">*</span>
                                                            :</label>
                                                        <input type="text" name="period" id="product_period"
                                                               class="form-control custom-select"
                                                               data-live-search="true" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Repayment Type
                                                            <span
                                                                class="req_star">*</span> :</label>
                                                        <input type="text" class="form-control" name="repayment_type"
                                                               id="repayment_type"
                                                               disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Facility Amount
                                                            <span class="req_star">*</span>
                                                            :</label>
                                                        <input type="number" class="form-control" name="facility_amount"
                                                               id="facility_amount"
                                                               disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Interest Rate
                                                            (%) <span
                                                                class="req_star">*</span> :</label>
                                                        <input type="text" class="form-control" name="interest_rate"
                                                               id="interest_rate"
                                                               disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Total Interest
                                                            Amount <span
                                                                class="req_star">*</span> :</label>
                                                        <input type="text" class="form-control"
                                                               name="total_interest_amount "
                                                               id="total_interest_amount" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">No of
                                                            Installment <span
                                                                class="req_star">*</span> :</label>
                                                        <input type="number" class="form-control" name="no_installment"
                                                               id="no_of_installment"
                                                               disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Installment
                                                            Amount <span
                                                                class="req_star">*</span> :</label>
                                                        <input type="number" class="form-control" name="installment"
                                                               id="installment_value"
                                                               disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Agreed Amount
                                                            <span
                                                                class="req_star">*</span> :</label>
                                                        <input type="number" class="form-control" name=""
                                                               id="agreed_amount"
                                                               disabled>
                                                    </div>
                                                </div>
                                                <hr class="mt-2 mb-2">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Bank
                                                            Name</label>
                                                        <input type="text" name="bank_id" id="bank_id"
                                                               class="form-control" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Branch Name
                                                            <span
                                                                class="req_star">*</span> :</label>
                                                        <input type="text" name="branch_id" id="facility_branch_id"
                                                               class="form-control"
                                                               disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Account Number
                                                            <span
                                                                class="req_star">*</span> :</label>
                                                        <input type="text" class="form-control" name="bank_account_no"
                                                               id="bank_account_no"
                                                               disabled>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="pills-experience" role="tabpanel">
                                            <div class="row m-1 mt-4 mb-4">
                                                <h4 class="text-bold text-capitalize mt-3 text-center">Gurantor
                                                    Details</h4>
                                                <hr class="mt-2 mb-2">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Gurantor 1<span
                                                            class="req_star">*</span> :</label>
                                                    <input type="text" class="form-control" id="gurantor_1"
                                                           disabled>
                                                </div>
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Gurantor 2<span
                                                            class="req_star">*</span> :</label>
                                                    <input type="text" class="form-control" id="gurantor_2"
                                                           disabled>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="message-text" class="col-form-label">Gurantor 3<span
                                                            class="req_star">*</span> :</label>
                                                    <input type="text" class="form-control" id="gurantor_3"
                                                           disabled>
                                                </div>
                                                <div class="form-group gurantor4 mb-3" style="display: none">
                                                    <label for="message-text" class="col-form-label">Gurantor 4<span
                                                            class="req_star">*</span> :</label>
                                                    <input type="text" class="form-control" id="gurantor_4"
                                                           disabled>
                                                </div>
                                            </div>
                                        </div>
                                        <!-- end tab pane -->
                                    </div>
                                </div>
                                <!-- end card body -->
                            </div>
                            <!-- end card -->
                        </div>
                        <!-- end col -->
                    </div><!-- end row -->
                    <div class="modal-footer mt-2">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->

    <div class="modal fade" data-bs-backdrop="static" id="approveModel" tabindex="-1"
         aria-labelledby="exampleModalgridLabel" aria-modal="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalgridLabel">Verification Approve</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="POST" id="submitFormApproved" action="{{route('personal_loan.personal_loan_verifications')}}">
                        @csrf
                        <input type="hidden" name="facility_id" id="facility_id">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div class="form-group">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control" id="comment" name="comment"
                                              placeholder="Enter Comment"></textarea>
                                </div>
                            </div><!--end col-->
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                    <button type="button" id="submitFormBtnApproved" class="btn btn-success">Approve</button>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Verification Approval</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">#</th>
                            <th style="text-transform: capitalize">customer code</th>
                            <th style="text-transform: capitalize">Facility code</th>
                            <th style="text-transform: capitalize">name</th>
                            <th style="text-transform: capitalize">contact no.</th>
                            <th style="text-transform: capitalize">Fac amount</th>
                            <th style="text-transform: capitalize">interest amount</th>
                            <th style="text-transform: capitalize">interest rate</th>
                            <th style="text-transform: capitalize">Installment</th>
                            {{--                            <th style="text-transform: capitalize">Approve Date</th>--}}
                            <th style="text-transform: capitalize">action</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>


    <div class="modal fade" data-bs-backdrop="static" id="editFacility" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Edit Facility Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('personal_loan.pl_facility.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_customer_code" class="col-form-label">Customer Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="customer_code"
                                        id="edit_customer_code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_facility_code" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_code"
                                        id="edit_facility_code" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_inspection_date" class="col-form-label">Inspection Date <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" data-provider="flatpickr"
                                        data-date-format="Y-m-d" name="inspection_date" id="edit_inspection_date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="hidden" class='edit_product_id'>
                                    <label for="edit_product_id" class="col-form-label">Product <span
                                            class="text-danger">*</span>
                                        :</label>
                                    <select name="product_id" id="edit_product_id" class="form-control js-select2"
                                        data-live-search="true">
                                        <option value=""> Choose</option>
                                        {{-- @foreach ($products as $key => $product)
                                            <option value="{{ $product->id }}">{{ $product->product_name }} ( Cycle No - {{ $product->cycle_no}} ) </option>
                                        @endforeach --}}
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="hidden" class='edit_product_period'>
                                    <label for="edit_product_period" class="col-form-label">Period <span
                                            class="text-danger">*</span>
                                        :</label>
                                    <select name="period" id="edit_product_period"
                                        class="form-control is-invalid js-select2" data-live-search="true">
                                        <option value="">Choose</option>
                                        <!-- Add your options here -->
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_repayment_type" class="col-form-label">Repayment Type <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="repayment_type"
                                        id="edit_repayment_type" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_facility_amount" class="col-form-label">Facility Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="number" class="form-control" name="facility_amount"
                                        id="edit_facility_amount">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_interest_rate" class="col-form-label">Interest Rate (%) <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="interest_rate"
                                        id="edit_interest_rate" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_total_interest_amount" class="col-form-label">Total Interest Amount
                                        <span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_interest_amount"
                                        id="edit_total_interest_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_no_of_installment" class="col-form-label">No of Installment <span
                                            class="text-danger">*</span> :</label>
                                    <input type="number" class="form-control" name="no_installment"
                                        id="edit_no_of_installment" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_installment_value" class="col-form-label">Installment Amount <span
                                            class="text-danger">*</span> :</label>
                                    <input type="number" class="form-control" name="installment"
                                        id="edit_installment_value" readonly>
                                </div>
                                <input type="hidden" name="od_rate" id="edit_od_rate">
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <input type="hidden" class='edit_route_id'>
                                    <label for="edit_route_id" class="col-form-label">Route <span
                                            class="text-danger">*</span>
                                        :</label>
                                    <select name="route_id" id="edit_route_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                    </select>
                                </div>
                            </div>
                            <hr class="mt-2 mb-2">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_bank_id" class="col-form-label">Bank Name <span
                                            class="text-danger">*</span> :</label>
                                    <select name="bank_id" id="edit_bank_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        @foreach ($banks as $key => $bank)
                                            <option value="{{ $bank->id }}">{{ $bank->bank_name }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_branch_id" class="col-form-label">Branch Name <span
                                            class="text-danger">*</span>
                                        :</label>
                                    <select name="branch_id" id="edit_branch_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="edit_bank_account_no" class="col-form-label">Account Number <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="bank_account_no"
                                        id="edit_bank_account_no">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" id="submitFormBtn">Update</button>
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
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
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true
                , serverSide: true,
                ajax: "{{ route('personal_loan.personal_loan_approvals.index') }}",
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'customer.code', name: 'customer.code'},
                    {data: 'facility_code', name: 'facility_code'},
                    {data: 'customer.name_with_initial', name: 'customer.name_with_initial'},
                    {data: 'customer.mobile_no', name: 'customer.mobile_no'},
                    {
                        data: 'facility_amount', name: 'facility_amount'
                        , "render": function (data) {
                            return number_format(data);
                        }
                    },
                    {
                        data: 'interest_balance', name: 'interest_balance', "render": function (data) {
                            return number_format(data);
                        }
                    },
                    {data: 'interest_rate', name: 'interest_rate'},
                    {
                        data: 'installment', name: 'installment', "render": function (data) {
                            return number_format(data);
                        }
                    },
                    // {data: 'approvals.date_time', name: 'approvals.date_time'},
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        width: '150px'
                    },

                ],
            });
        });

        $('#type').change(function (e) {
            e.preventDefault();
            if ($(this).val() == 'cheque')
                $('.is_cheque').show(1000);
            else $('.is_cheque').hide(1000);
        });

        $(document).on('click', '#btnView', function () {
            var id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: "/personal_loan/pl_facility_details/" + id + '/edit',
                processData: false,
                contentType: false,
                success: function (data) {
                    $('#viewFacility').on('shown.bs.modal', function () {
                        $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                    });
                    console.log(data.customer);
                    var assetBaseUrl = "{{ asset('storage/') }}";
                    $('#avatar').attr('src', assetBaseUrl + '/' + data.customer.image);
                    $('#branch_id').val(data.customer?.branch?.name ?? '');
                    $('#code').val(data.customer?.code ?? '');
                    $('#nic').val(data.customer?.nic ?? '');
                    $('#passport_no').val(data.customer?.passport_no ?? '');
                    $('#driving_license_no').val(data.customer?.driving_license_no ?? '');
                    $('#title').val(data.customer?.title?.title ?? '');
                    $('#full_name').val(data.customer?.full_name ?? '');
                    $('#name_with_initial').val(data.customer?.name_with_initial ?? '');
                    $('#mobile_no').val(data.customer?.mobile_no ?? '');
                    $('#land_line').val(data.customer?.land_line ?? '');
                    $('#permanent_address').val(data.customer?.permanent_address ?? '');
                    $('#residential').val(data.customer?.residential ?? '');
                    $('#dob').val(data.customer?.dob ?? '');
                    $('#marital_status').val(data.customer?.marital_status ?? '');
                    $('#postal_code').val(data.customer?.postal_code ?? '');
                    $('#g_s_division_name').val(data.customer?.gsd?.gnd_name ?? '');
                    $('#gender').val(data.customer?.gender ?? '');
                    $('#religion').val(data.customer?.religion ?? '');
                    $('#nationality').val(data.customer?.nationality ?? '');
                    $('#joining_date').val(data.customer?.joining_date ?? '');
                    $('#province_id').val(data.customer?.branch?.province?.province ?? '');
                    $('#district_id').val(data.customer?.branch?.district?.district_name ?? '');
                    $('#city_id').val(data.customer?.branch?.city?.city_name ?? '');

                    //Facility Details
                    $('.customer_code').val(data.facility_details?.customer?.code ?? '');
                    $('.facilityCode').val(data.facility_details?.facility_code ?? '');
                    $('#inspection_date').val(data.facility_details?.inspection_date ?? '');
                    $('#product_id').val(data.facility_details?.products?.product_name ?? '');
                    $('#product_period').val(data.facility_details?.period ?? '');
                    $('#repayment_type').val(data.facility_details?.repayment_type ?? '');
                    $('#facility_amount').val(data.facility_details?.facility_amount ?? '');
                    $('#interest_rate').val(data.facility_details?.interest_rate ?? '');
                    $('#total_interest_amount').val(data.facility_details?.interest_balance ?? '');
                    $('#no_of_installment').val(data.facility_details?.no_installment ?? '');
                    $('#installment_value').val(data.facility_details?.installment ?? '');
                    $('#agreed_amount').val(data.facility_details?.agreed_amount ?? '');
                    $('#bank_id').val(data.facility_details?.bank_details?.bank?.bank_name ?? '');
                    $('#facility_branch_id').val(data.facility_details?.bank_details?.branch?.bank_branch_name ?? '');
                    $('#bank_account_no').val(data.facility_details?.bank_details?.bank_account_no ?? '');

                    //Family Details
                    $('#customer_id').val(data.family_details?.customer?.full_name ?? '');
                    $('#spouce_nic').val(data.family_details?.spouse_nic ?? '');
                    $('#spouce_name').val(data.family_details?.spouse_name ?? '');
                    $('#relationship_id').val(data.family_details?.relationship?.relationship ?? '');
                    $('#fdob').val(data.family_details?.dob ?? '');
                    $('#no_of_family_members').val(data.family_details?.no_of_family_members ?? '');
                    $('#no_of_dependents').val(data.family_details?.no_of_dependents ?? '');
                    $('#fmobile_no').val(data.family_details?.mobile_no ?? '');
                    $('#education').val(data.family_details?.education.education ?? '');
                    $('#occupation').val(data.family_details?.occupation?.occupation ?? '');
                    $('#other_income').val(data.family_details?.other_income ?? '');
                    $('#moveable_property').val(data.family_details?.moveable_property ?? '');
                    $('#immovable_property').val(data.family_details?.immovable_property ?? '');
                    $('#saving').val(data.family_details?.saving ?? '');


                    //Credit Evaluation
                    $('#business_place_name').val(data.credit_evaluation?.business_place_name ?? '');
                    $('#business_contact_no').val(data.credit_evaluation?.business_contact_no ?? '');
                    $('#business_address').val(data.credit_evaluation?.business_address ?? '');
                    $('#business_category_id').val(data.credit_evaluation?.sector?.sector ?? '')
                    $('#duration_of_business').val(data.credit_evaluation?.duration_of_business ?? '');
                    $('#profit_of_business').val(data.credit_evaluation?.profit_of_business ?? '');
                    $('#net_salary').val(data.credit_evaluation?.net_salary ?? '');
                    $('#other_income_total').val(data.credit_evaluation?.other_income_total ?? '');
                    $('#total_income').val(data.credit_evaluation?.total_income ?? '');
                    $('#family_expenses').val(data.credit_evaluation?.family_expenses ?? '');
                    $('#total_credit_card').val(data.credit_evaluation?.total_credit_card ?? '');
                    $('#total_expenses').val(data.credit_evaluation?.total_expenses ?? '');
                    $('#total_monthly_income').val(data.credit_evaluation?.total_monthly_income ?? '');
                    $('#total_monthly_expenses').val(data.credit_evaluation?.total_monthly_expenses ?? '');
                    $('#net_cash_in_hand').val(data.credit_evaluation?.net_cash_in_hand ?? '');
                    $('#total_existing_loan').val(data.credit_evaluation?.total_existing_loan ?? '');
                    $('.other_income_description').val(data.credit_evaluation?.other_incomes[0]?.description ?? '');
                    $('.other_income_amount').val(data.credit_evaluation?.other_incomes[0]?.amount ?? '');
                    data.credit_evaluation.other_incomes.slice(1).forEach(function (income) {
                        var newItem = $('.item:first').clone();
                        newItem.find('.other_income_description').val(income?.description ?? '');
                        newItem.find('.other_income_amount').val(income?.amount ?? '');
                        $('#item-container').append(newItem);
                    });
                    $('.bank_name').val(data.credit_evaluation?.credit_cards[0]?.bank_name ?? '');
                    $('.credit_limit').val(data.credit_evaluation?.credit_cards[0]?.credit_limit ?? '');
                    $('.monthly_comitment').val(data.credit_evaluation?.credit_cards[0]?.monthly_comitment ?? '');
                    data.credit_evaluation.credit_cards.slice(1).forEach(function (credit_cards) {
                        var newItem = $('.credit-card-item:first').clone();
                        newItem.find('.card-bank_name').val(credit_cards?.bank_name ?? '');
                        newItem.find('.credit_limit').val(credit_cards?.credit_limit ?? '');
                        newItem.find('.monthly_comitment').val(credit_cards
                            ?.monthly_comitment ?? '');
                        $('#credit_card_information').append(newItem);
                    });
                    $('.company').val(data.credit_evaluation?.loan_details[0]?.company ?? '')
                    $('.loan_amount').val(data.credit_evaluation?.loan_details[0]?.amount ?? '')
                    $('.installment').val(data.credit_evaluation?.loan_details[0]?.installment ?? '')
                    data.credit_evaluation.loan_details.slice(1).forEach(function (existing_loans) {
                        var newItem = $('.loan-item').clone();
                        newItem.find('.company').val(existing_loans.company);
                        newItem.find('.loan_amount').val(existing_loans?.amount ?? '');
                        newItem.find('.installment').val(existing_loans?.installment ?? '');
                        $('#existing_loan_Information').append(newItem);
                    });
                    $('.other_ex_reason').val(data.credit_evaluation?.other_expenses[0]?.description ?? '');
                    $('.other_ex_amount').val(data.credit_evaluation?.other_expenses[0]?.expenses ?? '');
                    data.credit_evaluation.other_expenses.slice(1).forEach(function (other_expenses) {
                        var newItem = $('.expense-item').clone();
                        newItem.find('.other_ex_reason').val(other_expenses?.description ?? '');
                        newItem.find('.other_ex_amount').val(other_expenses?.expenses ?? '');
                        $('#other_expenses').append(newItem);
                    });

                    //Guarantors
                    $('#gurantor_1').val((data.guarantors[0].full_name ?? '') + " -  " + (data.guarantors[0].nic ?? ''));
                    $('#gurantor_2').val((data.guarantors[1].full_name ?? '') + " -  " + (data.guarantors[1].nic ?? ''));
                    $('#gurantor_3').val((data.guarantors[2].full_name ?? '') + " -  " + (data.guarantors[2].nic ?? ''));

                },
                error: function (xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#viewFacility').modal('show');
        });

        $(document).on('click', '#btnApprove', function() {
            var id = $(this).data('id');
            $('#facility_id').val(id);
            $('#exampleModalgridLabel').text('Approve Verification');
            $('#approveModel #submitFormApproved').attr('action', "{{ route('personal_loan.personal_loan_verifications') }}");
            $('#submitFormBtnApproved').text('Approve').removeClass('btn-danger');
            $('#approveModel').modal("show");
        });

        $(document).on('click', '#btnReject', function() {
            var id = $(this).data('id');
            $('#facility_id').val(id);
            $('#exampleModalgridLabel').text('Reject Verification');
            $('#approveModel #submitFormApproved').attr('action', "{{ route('personal_loan.reject_verifications') }}");
            $('#submitFormBtnApproved').text('Reject').addClass('btn-danger');
            $('#approveModel').modal("show");
        });

        $(document).on('click', '#btnEdit', function() {
            var id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: "/personal_loan/pl_facility_details/" + id + '/edit',
                processData: false,
                contentType: false,
                success: function(data) {
                    //Facility Details
                    $('.edit_route_id').val(data.facility_details?.route_id ?? '');
                    $('.edit_product_id').val(data.facility_details?.product_id ?? '');
                    $('.edit_product_period').val(data.facility_details?.period_id ?? '');
                    $('#edit_customer_code').val(data.facility_details?.customer?.code ?? '').trigger(
                        'change');
                    $('#edit_facility_code').val(data.facility_details?.facility_code ?? '');
                    $('#edit_inspection_date').val(data.facility_details?.inspection_date ?? '');
                    $('#edit_repayment_type').val(data.facility_details?.repayment_type ?? '');
                    $('#edit_facility_amount').val(data.facility_details?.facility_amount ?? '');
                    $('#edit_interest_rate').val(data.facility_details?.interest_rate ?? '');
                    $('#edit_total_interest_amount').val(data.facility_details?.interest_balance ?? '');
                    $('#edit_no_of_installment').val(data.facility_details?.no_installment ?? '');
                    $('#edit_installment_value').val(data.facility_details?.installment ?? '');
                    $('#edit_agreed_amount').val(data.facility_details?.agreed_amount ?? '');
                    $('#edit_bank_id').val(data.facility_details?.bank_details?.bank_id ?? '')
                        .trigger('change');
                    setTimeout(function() {
                        $('#edit_branch_id').val(data.facility_details?.bank_details
                            ?.branch_id ?? '').trigger('change');
                        $('#edit_bank_account_no').val(data.facility_details?.bank_details
                            ?.bank_account_no ?? '');
                        $('#edit_facility_amount').val(data.facility_details?.facility_amount ??
                            '').trigger('change');
                    }, 1500);
                    $('#submitForm').attr('action',
                        "{{ route('personal_loan.pl_facility.update', '') }}/" + id);
                    $('#submitForm').append('<input type="hidden" name="_method" value="put">');
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#editFacility').modal('show');
        });

        $(document).on('change', '#edit_customer_code', function() {
            try {
                var code = $(this).val();
                var editProductId = $('.edit_product_id').val();
                var editRouteId = $('.edit_route_id').val();
                form_reset();
                $.ajax({
                    type: 'GET',
                    url: '/personal_loan/get_customer_detail_for_facility',
                    data: {
                        code: code,
                        edit: null
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#edit_facility_code').val(' ');
                        $('#edit_facility_code').val(response.code);
                        var select = $('#edit_product_id');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response.data, function(index, option) {
                            select.append('<option value="' + option.id + '">' +
                                option.product_name + '</option>');
                        });

                        $('#edit_product_id').val(editProductId).trigger('change');

                        var routes = $('#edit_route_id');
                        routes.empty();
                        routes.append('<option value="">--Select One--</option>');
                        $.each(response.routes, function(index, option) {
                            routes.append('<option value="' + option.id + '">' + option
                                .route_name + '</option>');
                        });
                        setTimeout(function() {
                            routes.val(editRouteId).trigger('change');
                            routes.selectpicker('refresh');
                        }, 1500);
                    },
                    error: function(xhr, status, error) {
                        $('#edit_facility_code').val(' ');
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
                                $('#edit_facility_code').val(' ');
                                $('#edit_customer_code').val(' ');
                                // location.reload();
                            });
                        }
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        $(document).on('change', '#edit_product_id', function() {
            try {
                var id = $(this).val();
                var editPeriod = $('.edit_product_period').val();
                $.ajax({
                    type: 'GET',
                    url: '/personal_loan/pl_facility_details/get_product_periods',
                    type: 'get',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#edit_product_period').val(' ');
                        $('#edit_repayment_type').val(' ');
                        $('interest_rate').val(' ');
                        $('#edit_total_interest_amount').val(' ');
                        $('#edit_no_of_installment').val(' ');
                        $('#edit_installment_value').val(' ');
                        $('#edit_od_rate').val(' ');
                        var select = $('#edit_product_period');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response.data, function(index, option) {
                            select.append('<option value="' + option.period_data.id + '">' +
                                option.period_data.period + '-' + option.period_data.type +
                                '</option>');
                        });
                        select.val(editPeriod).trigger('change');
                        select.selectpicker('refresh');
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        $(document).on('change', '#edit_product_period', function() {
            try {
                var id = $(this).val();
                var product_id = $('#edit_product_id').val();
                $('#edit_total_interest_amount').val(' ');
                $('#edit_no_of_installment').val(' ');
                $('#edit_installment_value').val(' ');
                $('#edit_interest_rate').val(' ');
                $('#edit_repayment_type').val(' ');
                $('#edit_od_rate').val(' ');
                $.ajax({
                    type: 'GET',
                    url: '/personal_loan/pl_facility_details/get_product_periods_rate',
                    type: 'get',
                    data: {
                        id: id,
                        product_id: product_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log(response);
                        $('#edit_interest_rate').val(response.data.interest_rate);
                        $('#edit_od_rate').val(response.data.od_rate);
                        $('#edit_repayment_type').val(response.data.period_data.type);
                        $('#edit_facility_amount').trigger('change');
                    },
                    error: function(xhr, status, error) {
                        $('#edit_interest_rate').val(' ');
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('change', '#edit_facility_amount', function() {
            try {
                var facility_amount = $(this).val();
                var product_period = $('#edit_product_period').val();
                var interest_rate = $('#edit_interest_rate').val();
                $('#edit_total_interest_amount').val(' ');
                $('#edit_no_of_installment').val(' ');
                $('#edit_installment_value').val(' ');
                $.ajax({
                    type: 'GET',
                    url: '/group_loan/facility_details/loan_installment_schedule',
                    data: {
                        product_period: product_period,
                        facility_amount: facility_amount,
                        interest_rate: interest_rate,
                    },
                    dataType: 'json',
                    success: function(response) {
                    console.log('778',response);

                        $('#edit_total_interest_amount').val(response.data.total_interest_amount
                            .toFixed(2));
                        $('#edit_no_of_installment').val(response.data.no_of_installment);
                        $('#edit_installment_value').val(response.data.installment_value.toFixed(2));
                    },
                    error: function(xhr, status, error) {
                        $('#edit_total_interest_amount').val(' ');
                        $('#edit_no_of_installment').val(' ');
                        $('#edit_installment_value').val(' ');
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        function form_reset() {
            $('#edit_facility_code').val(' ');
            $('#edit_inspection_date').val(' ');
            $('#edit_product_id').val(' ');
            $('#edit_repayment_type').val(' ');
            $('#edit_facility_amount').val(' ');
            $('#edit_interest_rate').val(' ');
            $('#edit_total_interest_amount').val(' ');
            $('#edit_no_of_installment').val(' ');
            $('#edit_installment_value').val(' ');
            $('#edit_od_rate').val(' ');
            $('#edit_product_period').val(' ');

        }

        $(document).on('change', '#edit_bank_id', function() {
            try {
                var id = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: '/group_loan/facility_details/get_bank_branches/' + id,
                    dataType: 'json',
                    success: function(response) {
                        var select = $('#edit_branch_id');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response, function(index, option) {
                            select.append('<option value="' + option.id + '">' + option
                                .bank_branch_code + " - " + option.bank_branch_name +
                                '</option>');
                        });
                        select.trigger('choice');
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });
    </script>
@endsection
