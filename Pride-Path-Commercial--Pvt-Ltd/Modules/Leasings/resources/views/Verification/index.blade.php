@extends('layouts.master')
@section('title')
    Verification Approval
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Verification Approval
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="viewFacility" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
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
                                                    data-bs-toggle="pill" data-bs-target="#customer-info" type="button"
                                                    role="tab" aria-controls="customer-info"
                                                    aria-selected="true">Customer
                                                    Details
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="steparrow-family-info-tab"
                                                    data-bs-toggle="pill" data-bs-target="#steparrow-family-info"
                                                    type="button" role="tab" aria-controls="steparrow-family-info"
                                                    aria-selected="false">
                                                    Family Details
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="steparrow-credit-info-tab"
                                                    data-bs-toggle="pill" data-bs-target="#steparrow-credit-info"
                                                    type="button" role="tab" aria-controls="steparrow-credit-info"
                                                    aria-selected="false">
                                                    Credit Evaluation
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="steparrow-vehicle-info-tab"
                                                    data-bs-toggle="pill" data-bs-target="#steparrow-vehicle-info"
                                                    type="button" role="tab" aria-controls="steparrow-vehicle-info"
                                                    aria-selected="false">
                                                    Vehicle Details
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="steparrow-introducer-info-tab"
                                                    data-bs-toggle="pill" data-bs-target="#steparrow-introducer-info"
                                                    type="button" role="tab" aria-controls="steparrow-introducer-info"
                                                    aria-selected="false">
                                                    Introducer
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="steparrow-facility-info-tab"
                                                    data-bs-toggle="pill" data-bs-target="#steparrow-facility-info"
                                                    type="button" role="tab" aria-controls="steparrow-facility-info"
                                                    aria-selected="false">
                                                    Facility Details
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="steparrow-pdc-info-tab" data-bs-toggle="pill"
                                                    data-bs-target="#steparrow-pdc-info" type="button" role="tab"
                                                    aria-controls="steparrow-pdc-info" aria-selected="false">PDC
                                                    Security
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
                                                                Code <span class="req_star">*</span> :</label>
                                                            <input type="text" class="form-control customer_code"
                                                                name="customer_code" id="customer_code" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="message-text" class="col-form-label">Facility
                                                                Code <span class="req_star">*</span> :</label>
                                                            <input type="text" class="form-control facilityCode"
                                                                name="facility_code" id="facilityCode" disabled>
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
                                                            <span class="text-danger">*</span></label>
                                                        <input class="form-control" id="branch_id" name="branch_id">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="province_id"
                                                            class="col-form-label text-md-end">Provinces
                                                            <span class="text-danger">*</span></label>
                                                        <input class="form-control" id="province_id" name="province_id">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="district_id"
                                                            class="col-form-label text-md-end">District
                                                            <span class="text-danger">*</span></label>
                                                        <input class="form-control" id="district_id" name="district_id">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="city_id" class="col-form-label text-md-end">City
                                                            <span class="text-danger">*</span></label>
                                                        <input class="form-control" id="city_id" name="city_id">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="postal_code" class="col-form-label text-md-end">Postal
                                                            Code</label>
                                                        <input type="text" class="form-control" id="postal_code"
                                                            name="postal_code" placeholder="Postal Code" />
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="g_s_division_name"
                                                            class="col-form-label text-md-end">G/S Division
                                                            Name</label>
                                                        <input type="text" class="form-control" id="g_s_division_name"
                                                            name="g_s_division_name" placeholder="Grama Seva Division" />
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="nic" class="col-form-label text-md-end">NIC <span
                                                                class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="nic"
                                                            name="nic" placeholder="NIC" />
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="title" class="col-form-label text-md-end">Title
                                                            <span class="text-danger">*</span></label>
                                                        <input class="form-control" id="title" name="title">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="full_name" class="col-form-label text-md-end">Full
                                                            Name <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="full_name"
                                                            name="full_name" />
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="name_with_initial"
                                                            class="col-form-label text-md-end">Name With
                                                            Initial
                                                            <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" readonly
                                                            id="name_with_initial" name="name_with_initial" />
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="gender" class="col-form-label text-md-end">Gender
                                                            <span class="text-danger">*</span></label>
                                                        <input class="form-control" id="gender" name="gender">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="dob" class="col-form-label text-md-end dob">Date
                                                            of
                                                            Birth</label>
                                                        <input type="text" class="form-control" name="dob"
                                                            id="dob">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="religion" class="col-form-label text-md-end">Religion
                                                            <span class="text-danger">*</span></label>
                                                        <input class="form-control" id="religion" name="religion">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="nationality"
                                                            class="col-form-label text-md-end">Nationality
                                                            <span class="text-danger">*</span></label>
                                                        <input class="form-control" id="nationality" name="nationality">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="permanent_address"
                                                            class="col-form-label text-md-end">Permanent
                                                            Address
                                                            <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="permanent_address"
                                                            name="permanent_address" />
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="residential"
                                                            class="col-form-label text-md-end">Residential
                                                            Address</label>
                                                        <input type="text" class="form-control" id="residential"
                                                            name="residential" />
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="marital_status"
                                                            class="col-form-label text-md-end">Marital
                                                            Status
                                                            <span class="text-danger">*</span></label>
                                                        <input class="form-control" id="marital_status"
                                                            name="marital_status">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="mobile_no" class="col-form-label text-md-end">Mobile
                                                            No <span class="text-danger">*</span></label>
                                                        <input type="text" class="form-control" id="mobile_no"
                                                            name="mobile_no" />
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="land_line" class="col-form-label text-md-end">Land
                                                            Line No</label>
                                                        <input type="text" class="form-control" id="land_line"
                                                            name="land_line" />
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="joining_date"
                                                            class="col-form-label text-md-end">Joining
                                                            Date <span class="text-danger">*</span></label>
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
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Customer
                                                        <span class="text-danger"> *</span></label>
                                                    <input class="form-control" id="customer_id" name="customer_id">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Spouse/NIC<span
                                                            class="text-danger"> *</span></label>
                                                    <input type="text" class="form-control col-md-4" id="spouce_nic"
                                                        name="spouce_nic" placeholder="Spouse NIC" />
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Spouse/Other
                                                        name
                                                        <span class="text-danger"> *</span></label>
                                                    <input type="text" class="form-control col-md-4" id="spouce_name"
                                                        name="spouce_name" placeholder="Spouse Name" />
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Relationship
                                                        <span class="text-danger"> *</span></label>
                                                    <input class="form-control" id="relationship_id"
                                                        name="relationship_id">
                                                </div>

                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Date
                                                        of Birth <span class="text-danger"> *</span></label>
                                                    <input class="form-control dob" id="fdob" name="dob"
                                                        placeholder="Date Of Birth" />
                                                </div>

                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">No
                                                        of Family
                                                        Members <span class="text-danger"> *</span></label>
                                                    <input type="number" class="form-control col-md-4"
                                                        id="no_of_family_members" name="no_of_family_members"
                                                        placeholder="No Of Family Members" />
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">No
                                                        of Dependents
                                                        <span class="text-danger"> *</span></label>
                                                    <input type="number" class="form-control col-md-4"
                                                        id="no_of_dependents" name="no_of_dependents"
                                                        placeholder="No Of Dependents" />
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Mobile
                                                        No
                                                        <span class="text-danger"> *</span></label>
                                                    <input type="text" class="form-control col-md-4" id="fmobile_no"
                                                        name="mobile_no" />
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Education
                                                        <span class="text-danger"> *</span></label>
                                                    <input class="form-control" id="education" name="education">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Occupation
                                                        <span class="text-danger"> *</span></label>
                                                    <input class="form-control" id="occupation" name="occupation">
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Spouse/Other
                                                        Income
                                                    </label>
                                                    <input type="text" class="form-control col-md-4" id="other_income"
                                                        name="other_income" />
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">
                                                        Moveable Property
                                                    </label>
                                                    <input type="text" class="form-control col-md-4"
                                                        id="moveable_property" name="moveable_property" />
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name" class=" col-form-label text-md-end text-start">
                                                        Immovable Property
                                                    </label>
                                                    <input type="text" class="form-control col-md-4"
                                                        id="immovable_property" name="immovable_property" />
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Saving</label>
                                                    <input type="number" class="form-control col-md-4" id="saving"
                                                        name="saving" />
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
                                                            <label for="business_place_name"
                                                                class="col-form-label">Business
                                                                Place Name:</label>
                                                            <input type="text" class="form-control"
                                                                name="business_place_name" id="business_place_name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="business_contact_no"
                                                                class="col-form-label">Business
                                                                Contact No:</label>
                                                            <input type="text" class="form-control"
                                                                name="business_contact_no" id="business_contact_no">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="business_address" class="col-form-label">Business
                                                                Address:</label>
                                                            <input type="text" class="form-control"
                                                                name="business_address" id="business_address">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="business_category_id"
                                                                class="col-form-label">Nature
                                                                of Business:</label>
                                                            <input class="form-control" id="business_category_id"
                                                                name="business_category_id">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="duration_of_business"
                                                                class="col-form-label">Duration
                                                                of Business <span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="duration_of_business" id="duration_of_business">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="profit_of_business" class="col-form-label">Profit
                                                                From Business <span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="profit_of_business" id="profit_of_business">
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
                                                                <label for="other_income_total"
                                                                    class="col-form-label">Total
                                                                    Other Income <span
                                                                        class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="other_income_total" id="other_income_total"
                                                                    value="0" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-12">
                                                        <div class="form-group">
                                                            <label for="total_income" class="col-form-label"><strong>Total
                                                                    Income <span
                                                                        class="text-danger">*</span>:</strong></label>
                                                            <input type="text" class="form-control"
                                                                name="total_income" id="total_income" value="0"
                                                                readonly>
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
                                                                Expenses <span class="text-danger">*</span>:</label>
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
                                                                name="total_credit_card" id="total_credit_card"
                                                                value="0" readonly>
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
                                                                        <label for="company"
                                                                            class="col-form-label">Company:</label>
                                                                        <input type="text" class="form-control company"
                                                                            name="company[]">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4 col-12">
                                                                    <div class="form-group">
                                                                        <label for="loan_amount"
                                                                            class="col-form-label">Loan
                                                                            Amount
                                                                            (LKR):</label>
                                                                        <input type="text"
                                                                            class="form-control loan_amount"
                                                                            name="loan_amount[]">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-4 col-12">
                                                                    <div class="form-group">
                                                                        <label for="installment"
                                                                            class="col-form-label">Installment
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
                                                                Existing Loan <span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="total_existing_loan" id="total_existing_loan"
                                                                value="0" readonly>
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
                                                                    Expenses <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="total_expenses" id="total_expenses"
                                                                    value="0">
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
                                                                name="total_monthly_income" id="total_monthly_income">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 col-12">
                                                        <div class="form-group">
                                                            <label for="total_monthly_expenses"
                                                                class="col-form-label">Total
                                                                Monthly Expenses
                                                                <span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="total_monthly_expenses" id="total_monthly_expenses">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 col-12 mb-4">
                                                        <div class="form-group">
                                                            <label for="net_cash_in_hand" class="col-form-label">Net
                                                                Cash in Hand <span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="net_cash_in_hand" id="net_cash_in_hand">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="steparrow-vehicle-info" role="tabpanel"
                                            aria-labelledby="steparrow-vehicle-info-tab">
                                            <div class="row mt-4 m-1">
                                                <h4 class="text-bold text-capitalize mt-3 text-center mb-2">Vehicle
                                                    Details</h4>
                                                <hr class="mt-2 mb-2">
                                                <fieldset>
                                                    <legend class="text-center">Vehicle Details</legend>
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Customer
                                                                    Code <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control customer_code"
                                                                    name="customer_code" id="customer_code"
                                                                    placeholder="Customer Code ">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Facility
                                                                    Code <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="facility_code" id="facility_code"
                                                                    placeholder="Facility Code" readonly>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Type
                                                                    <span class="text-danger">*</span>:</label>
                                                                <input name="type_id" id="type_id"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Make
                                                                    <span class="text-danger">*</span>:</label>
                                                                <input name="make_id" id="make_id"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Model
                                                                    <span class="text-danger">*</span>:</label>
                                                                <input name="model_id" id="model_id"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Vehicle
                                                                    Status <span class="text-danger">*</span>:</label>
                                                                <select name="vehicle_status" id="vehicle_status"
                                                                    class="form-control js-select2">
                                                                    <option value=""> Search Or Choose</option>
                                                                    <option value="registered" class="text-capitalize">
                                                                        registered
                                                                    </option>
                                                                    <option value="brand new" class="text-capitalize">
                                                                        brand new
                                                                    </option>
                                                                    <option value="re-condition" class="text-capitalize">
                                                                        re-condition
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Engine
                                                                    CC <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="engine_cc" id="engine_cc"
                                                                    placeholder="Engine CC">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Chassis
                                                                    No. <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="chassis_no" id="chassis_no"
                                                                    placeholder="Chassis No.">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text"
                                                                    class="col-form-label">Manufacturing
                                                                    Year <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="manufacturing_year" id="manufacturing_year"
                                                                    placeholder="Manufacturing Year">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Color
                                                                    <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control" name="color"
                                                                    id="color" placeholder="Color">
                                                            </div>
                                                        </div>

                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Usage
                                                                    <span class="text-danger">*</span>:</label>
                                                                <select name="usage" id="usage"
                                                                    class="form-control js-select2">
                                                                    <option value=""> Search Or Choose</option>
                                                                    <option value="personal" class="text-capitalize">
                                                                        personal
                                                                    </option>
                                                                    <option value="hiring" class="text-capitalize">
                                                                        hiring
                                                                    </option>
                                                                    <option value="passenger" class="text-capitalize">
                                                                        passenger
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Country
                                                                    Of Origin <span class="text-danger">*</span>:</label>
                                                                <select name="country_of_origin" id="country_of_origin"
                                                                    class="form-control js-select2">
                                                                    <option value=""> Search Or Choose</option>
                                                                    <option value="japan" class="text-capitalize">
                                                                        japan
                                                                    </option>
                                                                    <option value="china" class="text-capitalize">
                                                                        china
                                                                    </option>
                                                                    <option value="europe" class="text-capitalize">
                                                                        europe
                                                                    </option>
                                                                    <option value="india" class="text-capitalize">
                                                                        india
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Type Of
                                                                    Body <span class="text-danger">*</span>:</label>
                                                                <select name="body_type" id="body_type"
                                                                    class="form-control js-select2">
                                                                    <option value="Open"> Open</option>
                                                                    <option value="Closed"> Closed</option>
                                                                    <option value="Sedan">Sedan</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Equipment
                                                                    <span class="text-danger">*</span>:</label>
                                                                <select name="equipment" id="equipment"
                                                                    class="form-control js-select2">
                                                                    <option value=""> Search Or Choose</option>
                                                                    <option value="tool_kit"> Tool kit</option>
                                                                    <option value="tool_kit_and_spare_wheel"> Tool Kit &
                                                                        Spare Wheel
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text"
                                                                    class="col-form-label">Registered
                                                                    Year <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="registered_year" id="registered_year"
                                                                    placeholder="Registered Year">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text"
                                                                    class="col-form-label">Registered
                                                                    No. <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="registered_no" id="registered_no"
                                                                    placeholder="Registered No.">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Valuation
                                                                    Company <span class="text-danger">*</span>:</label>
                                                                <input name="valuation_company_id"
                                                                    id="valuation_company_id" class="form-control ">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                                <fieldset>
                                                    <legend class="text-center">Insurance Details</legend>
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Insurance
                                                                    Company <span class="text-danger">*</span>:</label>
                                                                <input name="insurance_company_id"
                                                                    id="insurance_company_id" class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Insurance
                                                                    Amount <span class="text-danger">*</span>:</label>
                                                                <input type="number" class="form-control"
                                                                    name="insurance_amount" id="insurance_amount"
                                                                    placeholder="Insurance Amount">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Insurance
                                                                    Premium <span class="text-danger">*</span>:</label>
                                                                <input type="number" class="form-control"
                                                                    name="insurance_premium" id="insurance_premium"
                                                                    placeholder="Insurance Premium ">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Starting
                                                                    Date <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    data-provider="flatpickr" data-date-format="Y-m-d"
                                                                    name="starting_date" id="starting_date"
                                                                    placeholder="Starting Date">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Expiry
                                                                    Date <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    data-provider="flatpickr" data-date-format="Y-m-d"
                                                                    name="expiry_date" id="expiry_date"
                                                                    placeholder="Expiry Date">
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                                <fieldset>
                                                    <legend class="text-center">Supplier Details</legend>
                                                    <hr>
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Supplier
                                                                    <span class="text-danger">*</span>:</label>
                                                                <input name="supplier_id" id="supplier_id"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Supplier
                                                                    RNO <span class="text-danger">*</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    name="supplier_rno" id="supplier_rno"
                                                                    placeholder="Supplier RNO" readonly>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                                <fieldset id="vehicle_document_view_holder">
                                                    <legend class="text-center" id="vehicle_document_view_holder_title">
                                                        Vehicle Documents
                                                    </legend>
                                                    <hr>
                                                    <div class="row text-center">
                                                        <div class="col-md-3">
                                                            <div class="image-zoom-container">
                                                                <img src="" alt="Image"
                                                                    class="avatar-lg rounded-circle enlarge-on-hover"
                                                                    id="photo_view_1">
                                                            </div>
                                                            <p class="mt-1">Front Side</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="image-zoom-container">
                                                                <img src="" alt="Image"
                                                                    class="avatar-lg rounded-circle enlarge-on-hover"
                                                                    id="photo_view_2">
                                                            </div>
                                                            <p class="mt-1">Back Side</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="image-zoom-container">
                                                                <img src="" alt="Image"
                                                                    class="avatar-lg rounded-circle enlarge-on-hover"
                                                                    id="photo_view_3">
                                                            </div>
                                                            <p class="mt-1">Left Side</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="image-zoom-container">
                                                                <img src="" alt="Image"
                                                                    class="avatar-lg rounded-circle enlarge-on-hover"
                                                                    id="photo_view_4">
                                                            </div>
                                                            <p class="mt-1">Right Side</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="image-zoom-container">
                                                                <img src="" alt="Image"
                                                                    class="avatar-lg rounded-circle enlarge-on-hover"
                                                                    id="photo_view_5">
                                                            </div>
                                                            <p class="mt-1">Upper</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="image-zoom-container">
                                                                <img src="" alt="Image"
                                                                    class="avatar-lg rounded-circle enlarge-on-hover"
                                                                    id="photo_view_6">
                                                            </div>
                                                            <p class="mt-1">Inside</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="image-zoom-container">
                                                                <img src="" alt="Image"
                                                                    class="avatar-lg rounded-circle enlarge-on-hover"
                                                                    id="photo_view_7">
                                                            </div>
                                                            <p class="mt-1">Valuation Report</p>
                                                        </div>
                                                        <div class="col-md-3">
                                                            <div class="image-zoom-container">
                                                                <img src="" alt="Image"
                                                                    class="avatar-lg rounded-circle enlarge-on-hover"
                                                                    id="photo_view_8">
                                                            </div>
                                                            <p class="mt-1">CR Copy</p>
                                                        </div>
                                                    </div>
                                                </fieldset>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="steparrow-introducer-info" role="tabpanel"
                                            aria-labelledby="steparrow-introducer-info-tab">
                                            <h4 class="text-bold text-capitalize mt-3 text-center mb-2">Introducer</h4>
                                            <hr class="mt-2 mb-2">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="customer_code" class="col-form-label">Customer Code
                                                            <span class="text-danger">*</span>:</label>
                                                        <input type="text" class="form-control customer_code"
                                                            name="customer_code" id="customer_code"
                                                            placeholder="Customer Code">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="facility_code" class="col-form-label">Facility Code
                                                            <span class="text-danger">*</span>:</label>
                                                        <input type="text" class="form-control facilityCode"
                                                            name="facility_code" id="facility_code"
                                                            placeholder="Facility Code" readonly>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="nic" class="col-form-label">National ID No
                                                            (NIC)
                                                            <span class="text-danger">*</span>:</label>
                                                        <input type="text" class="form-control nic" name="nic"
                                                            id="introducer_nic" placeholder="NIC">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="title_id" class="col-form-label">Title:</label>
                                                        <input name="title_id" id="title_id" class="form-control">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="name" class="col-form-label">Introducer
                                                            Name<span class="text-danger">*</span>:</label>
                                                        <input type="text" class="form-control" name="introducer_name"
                                                            id="introducer_name" placeholder="Introducer Name">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="dob" class="col-form-label">Date of Birth (DOB)
                                                            <span class="text-danger">*</span>:</label>
                                                        <input type="text" class="form-control" name="dob"
                                                            id="introducerDob" placeholder="Date Of Birth">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="address" class="col-form-label">Address <span
                                                                class="text-danger">*</span>:</label>
                                                        <input type="text" class="form-control" name="address"
                                                            id="address" placeholder="Address">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="mobile_phone" class="col-form-label">Mobile No <span
                                                                class="text-danger">*</span>:</label>
                                                        <input type="text" class="form-control" name="mobile_phone"
                                                            id="mobile_phone" placeholder="Mobile No">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="land_phone" class="col-form-label">LandLine
                                                            No:</label>
                                                        <input type="text" class="form-control" name="land_phone"
                                                            id="land_phone" placeholder="Lan No">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="remark" class="col-form-label">Remark:</label>
                                                        <input type="text" class="form-control" name="remark"
                                                            id="remark" placeholder="Remark">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="steparrow-pdc-info" role="tabpanel"
                                            aria-labelledby="steparrow-pdc-info-tab">
                                            <h4 class="text-bold text-capitalize mt-3 text-center mb-2">PDC
                                                Security</h4>
                                            <hr class="mt-2 mb-2">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Facility Code
                                                            <span class="text-danger"> *</span> :</label>
                                                        <input type="text" class="form-control facilityCode"
                                                            name="loan_code" id="loan_code"
                                                            placeholder="Facility Code">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Customer Name
                                                            :</label>
                                                        <input type="text" class="form-control customer_code"
                                                            name="name" id="name" readonly
                                                            placeholder="Customer Name">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Type <span
                                                                class="text-danger"> *</span>:</label>
                                                        <select name="type" id="type"
                                                            class="form-control js-select2">
                                                            <option value=""> Choose</option>
                                                            <option value="cheque">Cheque</option>
                                                            <option value="cr_book">CR Book</option>
                                                            <option value="deed">Deed</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-md-12 is_cheque" style="display: none">
                                                    <div class="row">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Cheque
                                                                    No. <span class="text-danger"> *</span>:</label>
                                                                <input type="number" class="form-control"
                                                                    name="cheque_no" id="cheque_no"
                                                                    placeholder="Cheque No">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Bank
                                                                    <span class="text-danger"> *</span> :</label>
                                                                <input name="bank_id" id="bank"
                                                                    class="form-control  bank">
                                                            </div>
                                                        </div>
                                                        <hr class="mt-2">
                                                        <div class="col-md-12">
                                                            <div class="form-group mt-3">
                                                                <label class="form-check-label mb-2"
                                                                    for="cheque_status">Cheque
                                                                    Status</label>
                                                                <div
                                                                    class="form-check form-switch form-check-right d-flex align-items-center">
                                                                    <label class="form-check-label" for="cheque_status"
                                                                        style="margin-right: 20px!important; ">Blank</label>
                                                                    <input class="form-check-input" type="checkbox"
                                                                        role="switch" id="cheque_status"
                                                                        name="cheque_status" value="blank">
                                                                    <label class="form-check-label" for="cheque_status"
                                                                        style="margin-left: 50px!important;">Dated</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                        <hr class="mt-2">
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text" class="col-form-label">Cheque
                                                                    Date <span class="text-danger"> *</span>:</label>
                                                                <input type="text" class="form-control"
                                                                    data-provider="flatpickr" data-date-format="Y-m-d"
                                                                    name="cheque_date" id="cheque_date"
                                                                    placeholder="Cheque Date">
                                                            </div>
                                                        </div>
                                                        <div class="col-md-6">
                                                            <div class="form-group">
                                                                <label for="message-text"
                                                                    class="col-form-label">Ownership
                                                                    <span class="text-danger"> *</span> :</label>
                                                                <select name="ownership" id="ownership"
                                                                    class="form-control js-select2">
                                                                    <option value=""> Choose</option>
                                                                    <option value="own"
                                                                        style="text-transform: capitalize">own
                                                                    </option>
                                                                    <option value="guarantor"
                                                                        style="text-transform: capitalize">guarantor
                                                                    </option>
                                                                    <option value="third-party"
                                                                        style="text-transform: capitalize">
                                                                        third-party
                                                                    </option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <div class="col-md-6 book_date" style="display: none">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Book Date <span
                                                            class="text-danger"> *</span> :</label>
                                                    <input type="text" class="form-control"
                                                        data-provider="flatpickr" data-date-format="Y-m-d"
                                                        name="book_date" id="book_date" placeholder="Book Date">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Reference
                                                        Details<span class="text-danger"> *</span> :</label>
                                                    <textarea name="reference_details" id="reference_details" cols="30" class="form-control" rows="10"></textarea>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="steparrow-facility-info" role="tabpanel"
                                            aria-labelledby="steparrow-facility-info-tab">
                                            <div class="row m-1 mt-4">
                                                <h4 class="text-bold text-capitalize mt-3 text-center">Facility
                                                    Details</h4>
                                                <hr class="mt-2 mb-2">
                                                <div class="row m-2">
                                                    <fieldset>
                                                        <div class="row">
                                                            <div class="col-md-6 mt-1">
                                                                <div class="form-group">
                                                                    <label for="message-text"
                                                                        class="col-form-label">Customer
                                                                        Code <span class="text-danger">*</span>:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="customer_code" id="view_customer_code">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 mt-1">
                                                                <div class="form-group">
                                                                    <label for="message-text"
                                                                        class="col-form-label">Facility
                                                                        Code <span class="text-danger">*</span>:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="facility_code" id="view_facility_code"
                                                                        readonly>
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 mt-1">
                                                                <div class="form-group">
                                                                    <label for="message-text"
                                                                        class="col-form-label">Marketing Officer
                                                                        <span class="text-danger">*</span>:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="fdo" id="view_fdo">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 mt-1">
                                                                <div class="form-group">
                                                                    <label for="message-text"
                                                                        class="col-form-label">Inspection
                                                                        Date <span class="text-danger">*</span>:</label>
                                                                    <input type="text" class="form-control"
                                                                        data-provider="flatpickr"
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
                                                                    <label for="message-text"
                                                                        class="col-form-label">Market
                                                                        Value <span class="text-danger">*</span>:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="market_value" id="view_market_value">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 mt-1">
                                                                <div class="form-group">
                                                                    <label for="message-text"
                                                                        class="col-form-label">Vehicle
                                                                        Value <span class="text-danger">*</span>:</label>
                                                                    <input type="text" class="form-control"
                                                                        name="vehicle_value" id="view_vehicle_value">
                                                                </div>
                                                            </div>
                                                            <div class="row">
                                                                <div class="col-md-6 mt-1">
                                                                    <div class="form-group">
                                                                        <label for="message-text"
                                                                            class="col-form-label">Product <span
                                                                                class="text-danger">*</span>
                                                                            :</label>
                                                                        <input name="product_id" id="view_product_id"
                                                                            class="form-control">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 mt-1">
                                                                    <div class="form-group">
                                                                        <label for="message-text"
                                                                            class="col-form-label">Period <span
                                                                                class="text-danger">*</span>:</label>
                                                                        <input name="period_id" id="view_period_id"
                                                                            class="form-control ">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 mt-1">
                                                                    <div class="form-group">
                                                                        <label for="message-text"
                                                                            class="col-form-label">Repayment Type
                                                                            :</label>
                                                                        <input type="text" class="form-control"
                                                                            name="repayment_type"
                                                                            id="view_repayment_type" readonly>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 mt-1">
                                                                    <div class="form-group">
                                                                        <label for="message-text"
                                                                            class="col-form-label">Facility Amount
                                                                            <span class="text-danger">*</span> :</label>
                                                                        <input type="number" class="form-control"
                                                                            name="facility_amount"
                                                                            id="view_facility_amount">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 mt-1">
                                                                    <div class="form-group">
                                                                        <label for="message-text"
                                                                            class="col-form-label">Interest Rate (%)
                                                                            <span class="text-danger">*</span> :</label>
                                                                        <input type="text" class="form-control"
                                                                            name="interest_rate" id="view_interest_rate"
                                                                            readonly>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 mt-1">
                                                                    <div class="form-group">
                                                                        <label for="message-text"
                                                                            class="col-form-label">No Of
                                                                            Installment:</label>
                                                                        <input type="text" class="form-control"
                                                                            name="no_of_installment"
                                                                            id="view_no_of_installment" readonly>
                                                                    </div>
                                                                </div>
                                                                <hr class="mt-4 mb-2">

                                                                <div class="row">
                                                                    <div class="col-md-10 mt-1">
                                                                        <div class="row">
                                                                            <div class="col-4">
                                                                                <div class="form-group">
                                                                                    <label for=""
                                                                                        class="col-form-label">Insurance
                                                                                        Premium<span
                                                                                            class="text-danger">*</span>:</label>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        name="insurance_premium"
                                                                                        id="view_insurance_premium"
                                                                                        placeholder="Insurance Premium">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="form-group">
                                                                                    <label for=""
                                                                                        class="col-form-label">Cash In
                                                                                        Hand
                                                                                        Insurance Premium
                                                                                        <span
                                                                                            class="text-danger">*</span>:</label>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        name="cash_in_hand_insurance_premium"
                                                                                        id="cash_in_hand_insurance_premium"
                                                                                        placeholder="Cash In Hand Insurance Premium">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="form-group"> Capitalize
                                                                                    Insurance Premium
                                                                                    <label for=""
                                                                                        class="col-form-label">
                                                                                        <span
                                                                                            class="text-danger">*</span>:</label>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        name="capitalized_insurance_premium"
                                                                                        id="capitalized_insurance_premium"
                                                                                        placeholder="Capitalize Insurance Premium"
                                                                                        readonly>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2 mt-5">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input"
                                                                                type="checkbox"
                                                                                id="view_insurance_premium_capitalize"
                                                                                name="insurance_premium_capitalize"
                                                                                value="0">
                                                                            <label class="form-check-label"
                                                                                for="insurance_premium_capitalize">Is
                                                                                Capitalize</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-10 mt-1">
                                                                        <div class="row">
                                                                            <div class="col-4">
                                                                                <div class="form-group">
                                                                                    <label for="rmv_charges"
                                                                                        class="col-form-label">RMV
                                                                                        Charges<span
                                                                                            class="text-danger">*</span>:</label>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        name="rmv_charges"
                                                                                        id="view_rmv_charges"
                                                                                        placeholder="RMV Charges">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="form-group">
                                                                                    <label for="rmv_charges"
                                                                                        class="col-form-label">Cash In
                                                                                        Hand
                                                                                        RMV
                                                                                        Charges<span
                                                                                            class="text-danger">*</span>:</label>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        name="cash_in_hand_rmv_charges"
                                                                                        id="cash_in_hand_rmv_charges"
                                                                                        placeholder="Cash In Hand RMV Charges">
                                                                                </div>
                                                                            </div>
                                                                            <div class="col-4">
                                                                                <div class="form-group">
                                                                                    <label for="rmv_charges"
                                                                                        class="col-form-label">Capitalized
                                                                                        RMV
                                                                                        Charges<span
                                                                                            class="text-danger">*</span>:</label>
                                                                                    <input type="text"
                                                                                        class="form-control"
                                                                                        name="capitalized_rmv_charge"
                                                                                        id="capitalized_rmv_charge"
                                                                                        placeholder="Capitalized RMV Charges"
                                                                                        readonly>
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2 mt-5">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input"
                                                                                type="checkbox"
                                                                                id="rmv_charges_capitalize"
                                                                                name="rmv_charges_capitalize"
                                                                                value="0">
                                                                            <label class="form-check-label"
                                                                                for="rmv_charges_capitalize">Is
                                                                                Capitalize</label>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-4 mt-1">
                                                                        <div class="form-group">
                                                                            <label for="" class="col-form-label">Introducer Commission
                                                                                Rate<span class="text-danger">*</span>:</label>
                                                                            <input type="text" class="form-control" name="commission_rate"
                                                                                id="view_commission_rate"
                                                                                placeholder="Introducer Commission Rate" value='2'>
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-6 mt-1">
                                                                        <div class="form-group">
                                                                            <label for=""
                                                                                class="col-form-label">Introducer
                                                                                Commission
                                                                                Amount<span
                                                                                    class="text-danger">*</span>:</label>
                                                                            <input type="text" class="form-control"
                                                                                name="introducer_commission_amount"
                                                                                id="view_introducer_commission_amount"
                                                                                placeholder="Introducer Commission Amount">
                                                                        </div>
                                                                    </div>
                                                                    <div class="col-md-2 mt-5">
                                                                        <div class="form-check">
                                                                            <input class="form-check-input"
                                                                                type="checkbox"
                                                                                id="commission_amount_capitalize"
                                                                                name="commission_amount_capitalize"
                                                                                value="0">
                                                                            <label class="form-check-label"
                                                                                for="commission_amount_capitalize">Is
                                                                                Capitalize</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="row"
                                                                    style="display: flex; justify-content: flex-end">
                                                                    <div class="col-md-4 mt-1">
                                                                        <div class="form-group">
                                                                            <label for="capitalize_facility_amount"
                                                                                class="col-form-label">Final
                                                                                Facility Amount</label>
                                                                            <input type="text"
                                                                                class="form-control text-secondary"
                                                                                value="0"
                                                                                name="final_facility_amount"
                                                                                id="view_final_facility_amount" readonly>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <hr class="mt-4 mb-2">
                                                                <div class="col-md-6">
                                                                    <div class="form-group">
                                                                        <label for="message-text"
                                                                            class="col-form-label">Total Interest
                                                                            Amount
                                                                            <span class="text-danger">*</span> :</label>
                                                                        <input type="text" class="form-control"
                                                                            name="total_interest_amount"
                                                                            id="view_total_interest_amount" readonly>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 mt-1">
                                                                    <div class="form-group">
                                                                        <label for="message-text"
                                                                            class="col-form-label">Installment <span
                                                                                class="text-danger">*</span>:</label>
                                                                        <input type="text" class="form-control"
                                                                            name="" id="view_installment_value">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-6 mt-1">
                                                                    <div class="form-group">
                                                                        <label for="message-text"
                                                                            class="col-form-label">Agreed
                                                                            Amount</label>
                                                                        <input type="text" class="form-control"
                                                                            name="" id="view_agreed_amount">
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3">
                                                                    <div class="form-group mt-3">
                                                                        <label class="form-check-label"
                                                                            for="stamp_duty_applicable">Stamp
                                                                            Duty:</label>
                                                                        <div
                                                                            class="form-check form-switch d-flex justify-content-between align-items-right mt-2">
                                                                            <label class="form-check-label"
                                                                                for="stamp_duty_applicable">Not</label>
                                                                            <input class="form-check-input"
                                                                                type="checkbox" role="switch"
                                                                                id="view_stamp_duty_applicable"
                                                                                name="stamp_duty_applicable"
                                                                                value="non-applicable">
                                                                            <label class="form-check-label"
                                                                                for="stamp_duty_applicable">Applicable</label>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                                <div class="col-md-3"></div>
                                                                <div class="col-md-6 mt-1" style="display: none"
                                                                    id="view_stamp_duty_div">
                                                                    <div class="form-group">
                                                                        <label for="message-text"
                                                                            class="col-form-label">Stamp Duty <span
                                                                                class="text-danger">*</span>:</label>
                                                                        <input type="text" class="form-control"
                                                                            name="stamp_duty" id="view_stamp_duty">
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
                                                                    <label for="message-text"
                                                                        class="col-form-label">Bank
                                                                        Name <span class="text-danger">*</span> :</label>
                                                                    <input name="bank_id" id="view_bank_id"
                                                                        class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 mt-1">
                                                                <div class="form-group">
                                                                    <label for="message-text"
                                                                        class="col-form-label">Branch
                                                                        Name <span class="text-danger">*</span>
                                                                        :</label>
                                                                    <input name="branch_id" id="view_branch_id"
                                                                        class="form-control">
                                                                </div>
                                                            </div>
                                                            <div class="col-md-6 mt-1">
                                                                <div class="form-group">
                                                                    <label for="message-text"
                                                                        class="col-form-label">Account
                                                                        Number <span class="text-danger">*</span>
                                                                        :</label>
                                                                    <input type="text" class="form-control"
                                                                        name="bank_account_no"
                                                                        id="view_bank_account_no">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </fieldset>
                                                    <input type="hidden" name="od_rate" id="od_rate">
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
                    <form method="POST" id="submitFormApproved"
                        action="{{ route('leasing.leasing_verifications') }}">
                        @csrf
                        <input type="hidden" name="facility_id" id="facility_id">
                        <div class="row g-3">
                            <div class="col-xxl-12">
                                <div class="form-group">
                                    <label for="comment" class="form-label">Comment</label>
                                    <textarea class="form-control" id="comment" name="comment" placeholder="Enter Comment"></textarea>
                                </div>
                            </div><!--end col-->
                            <div class="col-lg-12">
                                <div class="hstack gap-2 justify-content-end">
                                    <button type="button" class="btn btn-light"
                                        data-bs-dismiss="modal">Close</button>
                                    <button type="button" id="submitFormBtnApproved"
                                        class="btn btn-success">Approve</button>
                                </div>
                            </div><!--end col-->
                        </div><!--end row-->
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" data-bs-backdrop="static" id="editFacility" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Edit Facility Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST"
                        action="{{ route('leasing.leasing_facility_details.store') }}">
                        @csrf
                        <div class="row m-2">
                            <fieldset>
                                <div class="row">
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="customer_code" class="col-form-label">Customer Code <span
                                                    class="text-danger">*</span>:</label>
                                            <input type="text" class="form-control" name="customer_code"
                                                id="edit_customer_code">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="facility_code" class="col-form-label">Facility Code <span
                                                    class="text-danger">*</span>:</label>
                                            <input type="text" class="form-control" name="facility_code"
                                                id="edit_facility_code" readonly>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="loan_officer" class="col-form-label">FDO <span
                                                    class="text-danger">*</span>:</label>
                                            <select name="loan_officer_id" id="edit_loan_officer"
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
                                                data-date-format="Y-m-d" name="inspection_date"
                                                id="edit_inspection_date">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="down_payment" class="col-form-label">No. of Down Payments
                                                <span class="text-danger">*</span>:</label>
                                            <select name="down_payment" id="edit_down_payment"
                                                class="form-control js-select2">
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
                                                id="edit_market_value">
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="vehicle_value" class="col-form-label">Vehicle Value <span
                                                    class="text-danger">*</span>:</label>
                                            <input type="text" class="form-control" name="vehicle_value"
                                                id="edit_vehicle_value">
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Product <span
                                                        class="text-danger">*</span>
                                                    :</label>
                                                <select name="product_id" id="edit_product_id"
                                                    class="form-control js-select2" data-live-search="true">
                                                    <option value=""> Choose</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Period <span
                                                        class="text-danger">*</span>:</label>
                                                <select name="period_id" id="edit_period_id"
                                                    class="form-control js-select2">
                                                    <option value=""> Choose</option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="repayment_type" class="col-form-label">Repayment Type
                                                    :</label>
                                                <input type="text" class="form-control" name="repayment_type"
                                                    id="edit_repayment_type" readonly>
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="facility_amount" class="col-form-label">Facility Amount
                                                    <span class="text-danger">*</span> :</label>
                                                <input type="number" class="form-control" name="facility_amount"
                                                    id="edit_facility_amount">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="interest_rate" class="col-form-label">Interest Rate (%)
                                                    <span class="text-danger">*</span> :</label>
                                                <input type="text" class="form-control" name="interest_rate"
                                                    id="edit_interest_rate">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="no_of_installment" class="col-form-label">No Of
                                                    Installment:</label>
                                                <input type="text" class="form-control" name="no_of_installment"
                                                    id="edit_no_of_installment" readonly>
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
                                                                name="insurance_premium" id="edit_insurance_premium"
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
                                                                id="edit_cash_in_hand_insurance_premium"
                                                                placeholder="Cash In Hand Insurance Premium">
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-group"> Capitalize Insurance Premium
                                                            <label for="" class="col-form-label">
                                                                <span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="capitalized_insurance_premium"
                                                                id="edit_capitalized_insurance_premium"
                                                                placeholder="Capitalize Insurance Premium" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2 mt-5">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="edit_insurance_premium_capitalize"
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
                                                                name="rmv_charges" id="edit_rmv_charges"
                                                                placeholder="RMV Charges">
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <label for="rmv_charges" class="col-form-label">Cash In Hand
                                                                RMV
                                                                Charges<span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="cash_in_hand_rmv_charges"
                                                                id="edit_cash_in_hand_rmv_charges"
                                                                placeholder="Cash In Hand RMV Charges">
                                                        </div>
                                                    </div>
                                                    <div class="col-4">
                                                        <div class="form-group">
                                                            <label for="rmv_charges" class="col-form-label">Capitalized
                                                                RMV
                                                                Charges<span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="capitalized_rmv_charge"
                                                                id="edit_capitalized_rmv_charge"
                                                                placeholder="Capitalized RMV Charges" readonly>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-2 mt-5">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="edit_rmv_charges_capitalize" name="rmv_charges_capitalize"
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
                                                        id="edit_commission_rate"
                                                        placeholder="Introducer Commission Rate" value='2'>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1">
                                                <div class="form-group">
                                                    <label for="" class="col-form-label">Introducer Commission
                                                        Amount<span class="text-danger">*</span>:</label>
                                                    <input type="text" class="form-control"
                                                        name="introducer_commission_amount"
                                                        id="edit_introducer_commission_amount"
                                                        placeholder="Introducer Commission Amount">
                                                </div>
                                            </div>
                                            <div class="col-md-2 mt-5">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox"
                                                        id="edit_commission_amount_capitalize"
                                                        name="commission_amount_capitalize" value="0">
                                                    <label class="form-check-label"
                                                        for="commission_amount_capitalize">Is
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
                                                        id="edit_final_facility_amount" readonly>
                                                </div>
                                            </div>
                                        </div>
                                        <hr class="mt-4 mb-2">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="total_interest_amount" class="col-form-label">Total Interest
                                                    Amount
                                                    <span class="text-danger">*</span> :</label>
                                                <input type="text" class="form-control"
                                                    name="total_interest_amount" id="edit_total_interest_amount"
                                                    readonly placeholder="Total Interest Amount">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="installment_value" class="col-form-label">Installment <span
                                                        class="text-danger">*</span>:</label>
                                                <input type="text" class="form-control" name=""
                                                    id="edit_installment_value" placeholder="Installment">
                                            </div>
                                        </div>
                                        <div class="col-md-6 mt-1">
                                            <div class="form-group">
                                                <label for="agreed_amount" class="col-form-label">Agreed Amount</label>
                                                <input type="text" class="form-control" name=""
                                                    id="edit_agreed_amount" placeholder="Agreed Amount<">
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
                                                        id="edit_stamp_duty_applicable" name="stamp_duty_applicable"
                                                        value="non-applicable">
                                                    <label class="form-check-label"
                                                        for="stamp_duty_applicable">Applicable</label>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-md-3"></div>
                                        <div class="col-md-6 mt-1" style="display: none" id="edit_stamp_duty_div">
                                            <div class="form-group">
                                                <label for="message-text" class="col-form-label">Stamp Duty <span
                                                        class="text-danger">*</span>:</label>
                                                <input type="text" class="form-control" name="stamp_duty"
                                                    id="edit_stamp_duty">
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
                                            <select name="bank_id" id="edit_bank_id" class="form-control js-select2">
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
                                            <select name="branch_id" id="edit_branch_id"
                                                class="form-control js-select2">
                                                <option value="">Choose</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mt-1">
                                        <div class="form-group">
                                            <label for="bank_account_no" class="col-form-label">Account Number <span
                                                    class="text-danger">*</span> :</label>
                                            <input type="text" class="form-control" name="bank_account_no"
                                                id="edit_bank_account_no" placeholder="Account Number">
                                        </div>
                                    </div>
                                </div>
                            </fieldset>
                            <input type="hidden" name="od_rate" id="edit_od_rate">
                            <input type="hidden" class='edit_product_id'>
                            <input type="hidden" class='edit_product_period'>
                        </div>
                        <div class="modal-footer mt-2">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-success" id="submitFormBtn">Update</button>
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
                        </div>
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
                                <th style="text-transform: capitalize">Final Fac amount</th>
                                <th style="text-transform: capitalize">Fac amount</th>
                                <th style="text-transform: capitalize">interest amount</th>
                                <th style="text-transform: capitalize">interest rate</th>
                                <th style="text-transform: capitalize">Installment</th>
                                {{--                            <th style="text-transform: capitalize">Approve Date</th> --}}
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
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function() {
            $.ajax({
                url: '{{ route('leasing.loan_officers') }}',
                type: 'GET',
                dataType: 'json',
                success: function(data) {
                    $.each(data, function(key, fdo) {
                        $("#edit_loan_officer").append($("<option />")
                            .val(fdo.id)
                            .text(fdo.name + "-" + fdo.user_details.nic));
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        });

        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('leasing.leasing_approvals.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'customer.code',
                        name: 'customer.code'
                    },
                    {
                        data: 'facility_code',
                        name: 'facility_code'
                    },
                    {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial'
                    },
                    {
                        data: 'customer.mobile_no',
                        name: 'customer.mobile_no'
                    },
                    {
                        data: 'final_facility_amount',
                        name: 'final_facility_amount',
                        "render": function(data) {
                            return number_format(data);
                        }
                    },
                    {
                        data: 'facility_amount',
                        name: 'facility_amount',
                        "render": function(data) {
                            return number_format(data);
                        }
                    },
                    {
                        data: 'interest_balance',
                        name: 'interest_balance',
                        "render": function(data) {
                            return number_format(data);
                        }
                    },
                    {
                        data: 'interest_rate',
                        name: 'interest_rate'
                    },
                    {
                        data: 'installment',
                        name: 'installment',
                        "render": function(data) {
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

        $('#type').change(function(e) {
            e.preventDefault();
            if ($(this).val() == 'cheque')
                $('.is_cheque').show(1000);
            else $('.is_cheque').hide(1000);
        });

        function chooseType(type) {
            switch (type) {
                case 'cheque': {
                    $('.is_cheque').show(1000);
                    $('.book_date').hide(1000);
                    $('#book_date').val('');
                    break;
                }
                case 'cr_book': {
                    $('.is_cheque').hide(1000);
                    $('.book_date').show(1000);
                    $('#bank').val('');
                    $('#cheque_no').val('');
                    $('#cheque_date').val('');
                    $('#ownership').val('');
                    break;
                }
                case 'deed': {
                    $('.is_cheque').hide(1000);
                    $('.book_date').hide(1000);
                    $('#bank').val('');
                    $('#cheque_no').val('');
                    $('#cheque_date').val('');
                    $('#ownership').val('');
                    $('#book_date').val('');
                    break;
                }
            }
        }

        $(document).on('click', '#btnView', function() {
            var id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: "/leasing/facility-details/" + id + '/edit',
                processData: false,
                contentType: false,
                success: function(data) {
                    // console.log("anja anja",data);

                    var activeFdoNames = $.map(data.facility_details?.fdo || [], function(fdo) {
                        // console.log(fdo.fdo_status); // Ensure this logs the status for each fdo
                        if (fdo.fdo_status == "active") {
                            return fdo.fdo.name;
                        }
                    });
                    $('#viewFacility').on('shown.bs.modal', function() {
                        $(this).find('input, select, textarea, button.save-button').prop(
                            'disabled', true);
                    });
                    //Customer Details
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

                    $('.customer_code').val(data.facility_details?.customer?.code ?? '');
                    $('.facilityCode').val(data.facility_details?.facility_code ?? '');
                    //Facility Details
                    $('#view_customer_code').val(data.facility_details?.customer?.code ?? '');
                    $('#view_fdo').val(activeFdoNames);
                    $('#view_facility_code').val(data.facility_details?.facility_code ?? '');
                    $('#view_market_value').val(parseFloat(data.facility_details?.market_value).toFixed(
                        2) ?? '');
                    $('#view_vehicle_value').val(parseFloat(data.facility_details?.vehicle_value)
                        .toFixed(2) ?? '');
                    $('#view_inspection_date').val(data.facility_details?.inspection_date ?? '');
                    $('#view_down_payment').val(data.facility_details?.down_payment ?? '').trigger(
                        'change');
                    $('#view_product_id').val(data.facility_details?.products?.product_name ?? '');
                    $('#view_period_id').val(data.facility_details?.period ?? '');
                    $('#view_repayment_type').val(data.facility_details?.repayment_type ?? '');
                    $('#view_facility_amount').val(parseFloat(data.facility_details?.facility_amount)
                        .toFixed(2) ?? '');
                    $('#view_interest_rate').val(data.facility_details?.interest_rate ?? '');
                    $('#view_total_interest_amount').val(parseFloat(data.facility_details
                        ?.interest_balance).toFixed(2) ?? '');
                    $('#view_no_of_installment').val(data.facility_details?.no_of_installment ?? '');
                    $('#view_installment_value').val(parseFloat(data.facility_details?.installment)
                        .toFixed(2) ?? '');
                    $('#view_agreed_amount').val(parseFloat(data.facility_details?.agreed_amount)
                        .toFixed(2) ?? '');
                    $('#view_insurance_premium').val(parseFloat(data.facility_details
                        ?.insurance_premium).toFixed(2) ?? '');
                    $('#view_rmv_charges').val(isNaN(parseFloat(data.facility_details.rmv_charges)) ?
                        '0.00' : parseFloat(data.facility_details.rmv_charges).toFixed(2));
                    $('#view_introducer_commission_amount').val(parseFloat(data.facility_details
                        ?.introducer_commission_amount).toFixed(2) ?? 0.00);
                    $('#view_final_facility_amount').val(parseFloat(data.facility_details
                        ?.final_facility_amount).toFixed(2) ?? '');
                    $('#view_down_payment').val(parseFloat(data.facility_details?.agreed_amount)
                        .toFixed(2) ?? '');
                    $('#view_bank_id').val(data.facility_details?.bank_details?.bank?.bank_name ?? '');
                    $('#view_branch_id').val(data.facility_details?.bank_details?.branch
                        ?.bank_branch_name ?? '');
                    $('#view_bank_account_no').val(data.facility_details?.bank_details
                        ?.bank_account_no ??
                        '');
                    if (data.facility_details.stamp_duty_applicable === 'applicable') {
                        $('#view_stamp_duty_div').show(1000);
                        $('#view_stamp_duty_applicable').prop('checked', true);
                    } else {
                        $('#view_stamp_duty_div').hide();
                        $('#view_stamp_duty').val(data.facility_details?.stamp_duty ?? '');
                    }
                    if (data.facility_details.commission_amount_capitalize === 1)
                        $('#commission_amount_capitalize').prop('checked', true);
                    if (data.facility_details.rmv_charges_capitalize === 1)
                        $('#rmv_charges_capitalize').prop('checked', true);
                    if (data.facility_details.insurance_premium_capitalize === 1)
                        $('#view_insurance_premium_capitalize').prop('checked', true);
                    $('#cash_in_hand_insurance_premium').val(parseFloat(data.facility_details
                        ?.cash_in_hand_insurance_premium ?? 0).toFixed(2));
                    $('#capitalized_insurance_premium').val(parseFloat(data.facility_details
                        ?.capitalized_insurance_premium ?? 0).toFixed(2));
                    $('#cash_in_hand_rmv_charges').val(parseFloat(data.facility_details
                        ?.cash_in_hand_rmv_charges ?? 0).toFixed(2));
                    $('#capitalized_rmv_charge').val(parseFloat(data.facility_details
                        ?.capitalized_rmv_charge ?? 0).toFixed(2));
                    $('#view_commission_rate').val(data.facility_details?.commission_rate ?? '');

                    //Family Details
                    $('#customer_id').val(data.family_details?.customer?.full_name ?? '');
                    $('#spouce_nic').val(data.family_details?.spouse_nic ?? '');
                    $('#spouce_name').val(data.family_details?.spouse_name ?? '');
                    $('#relationship_id').val(data.family_details?.relationship?.relationship ?? '');
                    $('#fdob').val(data.family_details?.dob ?? '');
                    $('#no_of_family_members').val(data.family_details?.no_of_family_members ?? '');
                    $('#no_of_dependents').val(data.family_details?.no_of_dependents ?? '');
                    $('#fmobile_no').val(data.family_details?.mobile_no ?? '');
                    $('#education').val(data.family_details?.education?.education ?? '');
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
                    $('#total_monthly_expenses').val(data.credit_evaluation?.total_monthly_expenses ??
                        '');
                    $('#net_cash_in_hand').val(data.credit_evaluation?.net_cash_in_hand ?? '');
                    $('#total_existing_loan').val(data.credit_evaluation?.total_existing_loan ?? '');
                    $('.other_income_description').val(data.credit_evaluation?.other_incomes[0]
                        ?.description ?? '');
                    $('.other_income_amount').val(data.credit_evaluation?.other_incomes[0]?.amount ??
                        '');
                    data.credit_evaluation.other_incomes.slice(1).forEach(function(income) {
                        var newItem = $('.item:first').clone();
                        newItem.find('.other_income_description').val(income?.description ??
                            '');
                        newItem.find('.other_income_amount').val(income?.amount ?? '');
                        $('#item-container').append(newItem);
                    });
                    $('.bank_name').val(data.credit_evaluation?.credit_cards[0]?.bank_name ?? '');
                    $('.credit_limit').val(data.credit_evaluation?.credit_cards[0]?.credit_limit ?? '');
                    $('.monthly_comitment').val(data.credit_evaluation?.credit_cards[0]
                        ?.monthly_comitment ?? '');
                    data.credit_evaluation.credit_cards.slice(1).forEach(function(credit_cards) {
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
                    data.credit_evaluation.loan_details.slice(1).forEach(function(existing_loans) {
                        var newItem = $('.loan-item').clone();
                        newItem.find('.company').val(existing_loans.company);
                        newItem.find('.loan_amount').val(existing_loans?.amount ?? '');
                        newItem.find('.installment').val(existing_loans?.installment ?? '');
                        $('#existing_loan_Information').append(newItem);
                    });
                    $('.other_ex_reason').val(data.credit_evaluation?.other_expenses[0]?.description ??
                        '');
                    $('.other_ex_amount').val(data.credit_evaluation?.other_expenses[0]?.expenses ??
                        '');
                    data.credit_evaluation.other_expenses.slice(1).forEach(function(other_expenses) {
                        var newItem = $('.expense-item').clone();
                        newItem.find('.other_ex_reason').val(other_expenses?.description ?? '');
                        newItem.find('.other_ex_amount').val(other_expenses?.expenses ?? '');
                        $('#other_expenses').append(newItem);
                    });

                    //Guarantors
                    $('#gurantor_1').val((data.guarantors[0]?.full_name ?? '') + " -  " + (data
                        .guarantors[0].nic ?? ''));
                    $('#gurantor_2').val((data.guarantors[1]?.full_name ?? '') + " -  " + (data
                        .guarantors[1].nic ?? ''));
                    $('#gurantor_3').val((data.guarantors[2]?.full_name ?? '') + " -  " + (data
                        .guarantors[2]?.nic ?? ''));
                    if (data.guarantors[3] !== null) {
                        $('.gurantor4').show(200);
                        $('#gurantor_4').val((data.guarantors[3]?.full_name ?? '') + " -  " + (data
                            .guarantors[3]?.nic ?? ''));
                    }

                    //Vehicle Details
                    const baseUrl = '{{ asset('') }}';
                    $('#photo_view_1').attr('src', baseUrl + 'storage/' + (data.vehicle_details
                        ?.photo1 ?? ''));
                    $('#photo_view_2').attr('src', baseUrl + 'storage/' + (data.vehicle_details
                        ?.photo2 ?? ''));
                    $('#photo_view_3').attr('src', baseUrl + 'storage/' + (data.vehicle_details
                        ?.photo3 ?? ''));
                    $('#photo_view_4').attr('src', baseUrl + 'storage/' + (data.vehicle_details
                        ?.photo4 ?? ''));
                    $('#photo_view_5').attr('src', baseUrl + 'storage/' + (data.vehicle_details
                        ?.photo5 ?? ''));
                    $('#photo_view_6').attr('src', baseUrl + 'storage/' + (data.vehicle_details
                        ?.photo6 ?? ''));
                    $('#photo_view_7').attr('src', baseUrl + 'storage/' + (data.vehicle_details
                        ?.valuation_report ?? ''));
                    $('#photo_view_8').attr('src', baseUrl + 'storage/' + (data.vehicle_details
                        ?.cr_copy ?? ''));
                    $('#customer_code').val(data.facility_details?.customer?.code ?? '');
                    $('#facility_code').val(data.facility_details?.facility_code ?? '');
                    $('#vehicle_status').val(data.vehicle_details?.vehicle_status ?? '').trigger(
                        'change');
                    $('#engine_cc').val(data.vehicle_details?.engine_cc ?? '');
                    $('#chassis_no').val(data.vehicle_details?.chassis_no ?? '');
                    $('#model_id').val(data.vehicle_details?.vehicle_model.vehicle_model ?? '');
                    $('#make_id').val(data.vehicle_details?.vehicle_make.vehicle_make ?? '');
                    $('#type_id').val(data.vehicle_details?.vehicle_type.vehicle_type ?? '');
                    $('#country_of_origin').val(data.vehicle_details?.country_of_origin ?? '').trigger(
                        'change');
                    $('#manufacturing_year').val(data.vehicle_details?.manufacturing_year ?? '');
                    $('#color').val(data.vehicle_details?.color ?? '');
                    $('#usage').val(data.vehicle_details?.usage ?? '').trigger('change');
                    $('#origin').val(data.vehicle_details?.origin ?? '').trigger('change');
                    $('#body_type').val(data.vehicle_details?.body_type ?? '').trigger('change');
                    $('#equipment').val(data.vehicle_details?.equipment ?? '').trigger('change');
                    $('#registered_year').val(data.vehicle_details?.registered_year ?? '');
                    $('#registered_no').val(data.vehicle_details?.registered_no ?? '');
                    $('#valuation_company_id').val(data.vehicle_details?.valuation_company
                        ?.company_name ?? '');
                    $('#insurance_company_id').val(data.vehicle_details?.insurance_company
                        ?.company_name ?? '');
                    $('#insurance_amount').val(data.vehicle_details?.insurance_amount ?? '');
                    $('#insurance_premium').val(data.vehicle_details?.insurance_premium ?? '');
                    $('#starting_date').val(data.vehicle_details?.starting_date ?? '');
                    $('#expiry_date').val(data.vehicle_details?.expiry_date ?? '');
                    $('#supplier_id').val(data.vehicle_details?.supplier.name ?? '');
                    $('#supplier_rno').val(data.vehicle_details?.supplier.registration_no ?? '');

                    //Introducer
                    $('#introducer_nic').val(data.introducer?.nic ?? '');
                    $('#introducerDob').val(data.introducer?.dob ?? '');
                    $('#introducer_name').val(data.introducer?.name ?? '');
                    $('#address').val(data.introducer?.address ?? '');
                    $('#mobile_phone').val(data.introducer?.mobile_phone ?? '');
                    $('#land_phone').val(data.introducer?.land_phone ?? '');
                    $('#remark').val(data.introducer?.remark ?? '');
                    $('#title_id').val(data.introducer?.title?.title ?? '').trigger('change');

                    //PDC Security
                    chooseType(data.pdc_security?.type);
                    if (data.pdc_security?.cheque_status == "dated") {
                        $('#cheque_status').prop('checked', true);
                    }
                    $('#type').val(data.pdc_security?.type ?? '').trigger('change');
                    $('#cheque_date').val(data.pdc_security?.cheque_date ?? '');
                    $('#ownership').val(data.pdc_security?.ownership ?? '').trigger('change');
                    $('#book_date').val(data.pdc_security?.book_date ?? '');
                    $('#reference_details').val(data.pdc_security?.reference_details ?? '');
                    $('#loan_code').val(data.facility_details?.facility_code ?? '').trigger('change');
                    $('#name').val(data.pdc_security?.customer?.name_with_initial ?? '');
                    $('#cheque_no').val(data.pdc_security?.cheque_no ?? '');
                    $('.bank').val(data.pdc_security?.bank?.bank_name ?? '');
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#viewFacility').modal('show');
        });

        $(document).on('click', '#btnApprove', function() {
            var id = $(this).data('id');
            $('#facility_id').val(id);
            $('#approveModel').modal("show");
        });

        $(document).on('click', '#btnEdit', function() {
            var id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: "/leasing/facility-details/" + id + '/edit',
                processData: false,
                contentType: false,
                success: function(data) {
                    // console.log("anja - ",data.facility_details.period_id);
                    console.log("anja - ",data);
                    var activeFdoNames = $.map(data.facility_details?.fdo || [], function(fdo) {
                        if (fdo.fdo_status == "active") {
                            return fdo.fdo.id;
                        }
                    });

                    $('.edit_product_id').val(data.facility_details?.product_id ?? '');
                    $('.edit_product_period').val(data.facility_details?.period_id ?? '').trigger('change');
                    $('#submitForm').attr('action',
                        "{{ route('leasing.leasing_facility_details.update', '') }}/" + id);
                    $('#submitForm').append('<input type="hidden" name="_method" value="put">');

                    $('#edit_customer_code').val(data.facility_details?.customer?.code ?? '').trigger(
                        'change');
                    $('#edit_facility_code').val(data.facility_details?.facility_code ?? '');
                    $('#edit_loan_officer').val(activeFdoNames[0]).trigger('change');
                    $('#edit_facility_code').val(data.facility_details?.facility_code ?? '');
                    $('#edit_market_value').val(parseFloat(data.facility_details?.market_value).toFixed(
                        2) ?? '');
                    $('#edit_vehicle_value').val(parseFloat(data.facility_details?.vehicle_value)
                        .toFixed(2) ?? '');
                    $('#edit_inspection_date').val(data.facility_details?.inspection_date ?? '');
                    $('#edit_repayment_type').val(data.facility_details?.repayment_type ?? '');
                    $('#edit_facility_amount').val(parseFloat(data.facility_details?.facility_amount)
                        .toFixed(2) ?? '');
                    $('#edit_interest_rate').val(data.facility_details?.interest_rate ?? '');
                    $('#edit_total_interest_amount').val(parseFloat(data.facility_details
                        ?.interest_balance).toFixed(2) ?? '');
                    $('#edit_no_of_installment').val(data.facility_details?.no_of_installment ?? '');
                    $('#edit_installment_value').val(parseFloat(data.facility_details?.installment)
                        .toFixed(2) ?? '');
                    $('#edit_agreed_amount').val(parseFloat(data.facility_details?.agreed_amount)
                        .toFixed(2) ?? '');
                    $('#edit_insurance_premium').val(parseFloat(data.facility_details
                        ?.insurance_premium).toFixed(2) ?? '');
                    $('#edit_rmv_charges').val(isNaN(parseFloat(data.facility_details.rmv_charges)) ?
                        '0.00' : parseFloat(data.facility_details.rmv_charges).toFixed(2));
                    $('#edit_introducer_commission_amount').val(parseFloat(data.facility_details
                        ?.introducer_commission_amount).toFixed(2) ?? 0.00);
                    $('#edit_final_facility_amount').val(parseFloat(data.facility_details
                        ?.final_facility_amount).toFixed(2) ?? '');
                    $('#edit_bank_id').val(data.facility_details?.bank_details?.bank_id ?? '')
                        .trigger('change');
                    setTimeout(function() {
                        $('#edit_branch_id').val(data.facility_details?.bank_details
                            ?.branch_id ?? '').trigger('change');
                        $('#edit_bank_account_no').val(data.facility_details?.bank_details
                            ?.bank_account_no ?? '');
                        $('#edit_facility_amount').val(data.facility_details?.facility_amount ??
                            '').trigger('change');
                        if (data.facility_details.stamp_duty_applicable === 'applicable') {
                            $('#edit_stamp_duty_div').show(1000);
                            $('#edit_stamp_duty_applicable').prop('checked', true).trigger(
                                'change');
                        } else {
                            $('#edit_stamp_duty_div').hide();
                            $('#edit_stamp_duty').val(data.facility_details?.stamp_duty ?? '')
                                .trigger('change');
                        }
                        $('#edit_cash_in_hand_insurance_premium').val(parseFloat(data
                            .facility_details
                            ?.cash_in_hand_insurance_premium ?? 0).toFixed(2)).trigger(
                            'change');
                        $('#edit_capitalized_insurance_premium').val(parseFloat(data
                            .facility_details
                            ?.capitalized_insurance_premium ?? 0).toFixed(2)).trigger(
                            'change');
                        $('#edit_cash_in_hand_rmv_charges').val(parseFloat(data.facility_details
                            ?.cash_in_hand_rmv_charges ?? 0).toFixed(2)).trigger('change');
                        $('#edit_capitalized_rmv_charge').val(parseFloat(data.facility_details
                            ?.capitalized_rmv_charge ?? 0).toFixed(2)).trigger('change');
                    }, 1500);
                    setTimeout(function() {
                        if (data.facility_details.commission_amount_capitalize === 1)
                            $('#edit_commission_amount_capitalize').prop('checked', true)
                            .trigger('change');
                        if (data.facility_details.rmv_charges_capitalize === 1)
                            $('#edit_rmv_charges_capitalize').prop('checked', true).trigger(
                                'change');
                        if (data.facility_details.insurance_premium_capitalize === 1)
                            $('#edit_insurance_premium_capitalize').prop('checked', true)
                            .trigger('change');
                        $('#edit_down_payment').val(data.facility_details?.down_payment ?? '')
                            .trigger('change');
                    }, 2000);
                    console.log(data.facility_details?.commission_rate);

                    $('#edit_commission_rate').val(data.facility_details?.commission_rate ?? '');
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#editFacility').modal('show');
        });

        //Get Products And Facility After Change Customer Code
        $(document).on('change', '#edit_customer_code', function() {
            try {
                var code = $(this).val();
                form_reset();
                var editProductId = $('.edit_product_id').val();
                $.ajax({
                    type: 'GET',
                    url: '{{ route('leasing.get_customer_detail_for_facility') }}',
                    data: {
                        code: code,
                        edit: null
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#edit_facility_code').val(' ');
                        $('#edit_facility_code').val(response.code);
                        $('#edit_insurance_premium').val(parseFloat(response.insurancePremium).toFixed(
                            2));
                        $('#edit_capitalized_insurance_premium').val(parseFloat(response
                                .insurancePremium)
                            .toFixed(2));
                        var select = $('#edit_product_id');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response.data, function(index, option) {
                            select.append('<option value="' + option.id + '">' +
                                option.product_name + '</option>');
                        });
                        $('#edit_product_id').val(editProductId).trigger('change');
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
        $(document).on('change', '#edit_product_id', function() {
            try {
                var id = $(this).val();
                var editPeriod = $('.edit_product_period').val();
                $.ajax({
                    type: 'GET',
                    url: '{{ route('leasing.loan_periods') }}',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        // $('#edit_total_interest_amount').val(' ');
                        // $('#edit_no_of_installment').val(' ');
                        // $('#edit_installment_value').val(' ');
                        // $('#edit_interest_rate').val(' ');
                        // $('#edit_repayment_type').val(' ');
                        // $('#edit_od_rate').val(' ');
                        var select = $('#edit_period_id');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response.data, function(index, option) {
                            select.append('<option value="' + option.period_data.id + '">' +
                                option.period_data.period + '-' + option.period_data.type +
                                '</option>');
                        });
                        select.val(editPeriod).trigger('change');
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
        $(document).on('change', '#edit_period_id', function() {
            try {
                var id = $(this).val();
                var product_id = $('#edit_product_id').val();
                var product_id = $('#edit_product_id').val();
                // $('#edit_total_interest_amount').val(' ');
                // $('#edit_no_of_installment').val(' ');
                // $('#edit_installment_value').val(' ');
                // $('#edit_interest_rate').val(' ');
                // $('#edit_repayment_type').val(' ');
                // $('#edit_od_rate').val(' ');
                $.ajax({
                    type: 'GET',
                    url: '{{ route('leasing.get_product_periods_rate') }}',
                    data: {
                        id: id,
                        product_id: product_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#edit_interest_rate').val(response.data.interest_rate);
                        $('#edit_od_rate').val(response.data.od_rate);
                        $('#edit_no_of_installment').val(response.data.period_data.period);
                        $('#edit_repayment_type').val(response.data.period_data.type);
                    },
                    error: function(xhr, status, error) {
                        // $('#edit_no_of_installment').val(' ');
                        // $('#edit_installment_value').val(' ');
                        // $('#edit_interest_rate').val(' ');
                        // $('#edit_repayment_type').val(' ');
                        // $('#edit_od_rate').val(' ');
                        console.error('AJAX Error:', error);
                    }
                });
                getInstallment();
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        // Start Increase Facility Amount If Capitalized

        $('#edit_insurance_premium_capitalize').change(function() {
            var facility = (parseFloat($('#edit_final_facility_amount').val()) === 0) ? parseFloat($(
                    '#edit_facility_amount')
                .val()) : parseFloat($('#edit_final_facility_amount').val());
            if ($(this).is(':checked')) {
                $('#edit_insurance_premium_capitalize').val(1);
                var newFacility = facility + (parseFloat($('#edit_capitalized_insurance_premium').val()) || 0);
                $('#edit_final_facility_amount').val(parseFloat(newFacility).toFixed(2));
                getInstallment();
            } else {
                $('#edit_insurance_premium_capitalize').val(0);
                var newFacility = parseFloat($('#edit_final_facility_amount').val()) - (parseFloat($(
                    '#edit_capitalized_insurance_premium').val()) || 0);
                $('#edit_final_facility_amount').val(parseFloat(newFacility).toFixed(2));
                getInstallment();
            }
        });

        $('#edit_rmv_charges_capitalize').change(function() {
            var facility = (parseFloat($('#edit_final_facility_amount').val()) === 0) ? parseFloat($(
                    '#edit_facility_amount')
                .val()) : parseFloat($('#edit_final_facility_amount').val());
            if ($(this).is(':checked')) {
                $('#edit_rmv_charges_capitalize').val(1);

                var newFacility = facility + (parseFloat($('#edit_capitalized_rmv_charge').val()) || 0);
                $('#edit_final_facility_amount').val(parseFloat(newFacility).toFixed(2));
                getInstallment();
            } else {
                $('#edit_rmv_charges_capitalize').val(0);
                var newFacility = parseFloat($('#edit_final_facility_amount').val()) - (parseFloat($(
                        '#edit_capitalized_rmv_charge')
                    .val()) || 0);
                $('#edit_final_facility_amount').val(parseFloat(newFacility).toFixed(2));
                getInstallment();
            }
        });

        $('#edit_cash_in_hand_rmv_charges').on('change', function() {
            $('#edit_rmv_charges_capitalize').prop('checked', false);

            var charge = parseFloat($('#edit_rmv_charges').val());
            var cash = parseFloat($(this).val() || 0);

            if (cash > charge) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Input',
                    text: 'Entered value cannot be greater than the charge.',
                });
                $(this).val('');
                $('#edit_capitalized_rmv_charge').val(charge);
                return;
            }
            var capitalized_rmv_charge = (charge - cash);
            $('#edit_capitalized_rmv_charge').val(parseFloat(capitalized_rmv_charge).toFixed(2));
            updateFinalFacilityAmount();
        });

        $('#edit_commission_amount_capitalize').change(function() {
            var facility = (parseFloat($('#edit_final_facility_amount').val()) === 0) ? parseFloat($(
                    '#edit_facility_amount')
                .val()) : parseFloat($('#edit_final_facility_amount').val());
            if ($(this).is(':checked')) {
                $('#edit_commission_amount_capitalize').val(1);
                $('#edit_final_facility_amount').val(parseFloat(facility + parseFloat($(
                        '#edit_introducer_commission_amount')
                    .val() ?? 0)).toFixed(2) ?? 0);
                getInstallment();
            } else {
                $('#edit_commission_amount_capitalize').val(0);
                $('#edit_final_facility_amount').val(parseFloat(parseFloat($('#edit_final_facility_amount').val()) -
                    parseFloat($('#edit_introducer_commission_amount').val() ?? 0)).toFixed(2) ?? 0);
                getInstallment();
            }
        });

        $('#edit_rmv_charges').on('input', function() {
            var charge = $(this).val();
            $('#edit_capitalized_rmv_charge').val(parseFloat(charge).toFixed(2));
        });

        $('#edit_cash_in_hand_insurance_premium').on('change', function() {
            $('#edit_insurance_premium_capitalize').prop('checked', false);
            var charge = parseFloat($('#edit_insurance_premium').val());
            var cash = parseFloat($(this).val() || 0);

            if (cash > charge) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Invalid Input',
                    text: 'Entered value cannot be greater than the charge.',
                });
                $(this).val('');
                $('#edit_capitalized_insurance_premium').val(charge);
                return;
            }
            var capitalized_insurance_premium = (charge - cash);
            $('#edit_capitalized_insurance_premium').val(parseFloat(capitalized_insurance_premium).toFixed(2));
            updateFinalFacilityAmount();
        });

        function updateFinalFacilityAmount() {
            $('#edit_final_facility_amount').val(0.00);

            var finalAmount = 0;
            var facility = (parseFloat($('#edit_final_facility_amount').val()) === 0) ? parseFloat($(
                    '#edit_facility_amount')
                .val()) : parseFloat($('#edit_final_facility_amount').val());

            if ($('#edit_rmv_charges_capitalize').is(':checked')) {
                var capitalizedRmv = parseFloat($('#edit_capitalized_rmv_charge').val() || 0);
                finalAmount += capitalizedRmv;
            }

            if ($('#edit_insurance_premium_capitalize').is(':checked')) {
                var capitalizedInsurance = parseFloat($('#edit_capitalized_insurance_premium').val() || 0);
                finalAmount += capitalizedInsurance;
            }

            if ($('#edit_commission_amount_capitalize').is(':checked')) {
                var commissionAmount = parseFloat($('#edit_introducer_commission_amount').val() || 0);
                finalAmount += commissionAmount;
            }

            var finalFacilityAmount = parseFloat(facility) + parseFloat(finalAmount);

            $('#edit_final_facility_amount').val(parseFloat(finalFacilityAmount).toFixed(2));
        }


        $(document).on('change', '#edit_facility_amount', function(e) {
            e.preventDefault();
            var facilityAmount = $(this).val();
            $('#edit_insurance_premium_capitalize').prop('checked', false);
            $('#edit_rmv_charges_capitalize').prop('checked', false);
            $('#edit_commission_amount_capitalize').prop('checked', false);
            $('#edit_final_facility_amount').val(parseFloat(facilityAmount).toFixed(2));
            commissionAmount();
            getInstallment();
        });

        $(document).on('change', '#edit_commission_rate', function(e) {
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
                updateFinalFacilityAmount();
                commissionAmount();
                return;
            }

            $('#edit_commission_amount_capitalize').prop('checked', false);
            commissionAmount();
            updateFinalFacilityAmount();
        });

        //End Increase Facility Amount If Capitalized
        function commissionAmount() {
            var commission_rate = parseFloat($('#edit_commission_rate').val()) ?? 2;
            var facilityAmount = parseFloat($('#edit_facility_amount').val()) ?? 0;
            var commission_amount_capitalize = (facilityAmount * commission_rate) / 100;
            $('#edit_introducer_commission_amount').val(parseFloat(commission_amount_capitalize));
        }

        function getInstallment() {
            try {
                var capitalizedFacilityAmount = (parseFloat($('#edit_final_facility_amount').val()) === 0) ? parseFloat($(
                    '#edit_facility_amount').val()) : parseFloat($('#edit_final_facility_amount').val());

                var product_period = $('#edit_period_id').val();
                var down_payment = $('#edit_down_payment').val();
                var interest_rate = $('#edit_interest_rate').val();

                console.log(interest_rate);
                $('#edit_installment_value').val(' ');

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
                            $('#edit_installment_value').val(response.installment.installment_value.toFixed(2));
                            $('#edit_total_interest_amount').val(response.installment.total_interest_amount
                                .toFixed(
                                    2));
                            $('#edit_agreed_amount').val(response.installment.total_value.toFixed(2));
                        },
                        error: function(xhr, status, error) {
                            $('#edit_installment_value').val(' ');
                            console.error('AJAX Error:', error);
                        }
                    });
                }
            } catch (error) {
                console.error('Error:', error);
            }
        }

        $(document).on('change', '#edit_down_payment', function(e) {
            e.preventDefault();
            try {
                var down_payment = $(this).val();
                var facility_amount = $('#edit_facility_amount').val() ?? 0;
                var product_period = $('#edit_period_id').val();
                var interest_rate = $('#edit_interest_rate').val() ?? 0;
                console.log(interest_rate);
                $('#edit_installment_value').val(' ');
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
                        $('#edit_installment_value').val(response.installment.installment_value.toFixed(
                            2));
                        $('#edit_total_interest_amount').val(response.installment.total_interest_amount
                            .toFixed(2));
                        $('#edit_agreed_amount').val(response.installment.total_value.toFixed(2));
                    },
                    error: function(xhr, status, error) {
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

        $('#edit_stamp_duty_applicable').change(function(e) {
            e.preventDefault();
            if ($(this).is(':checked')) {
                $('#edit_stamp_duty_div').show(1000);
                $(this).val('applicable')
            } else {
                $('#edit_stamp_duty_div').hide();
                $(this).val('non-applicable')
            }
        });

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

        $(document).on('click', '#btnApprove', function() {
            var id = $(this).data('id');
            $('#facility_id').val(id);
            $('#exampleModalgridLabel').text('Approve Verification');
            $('#approveModel #submitFormApproved').attr('action', "{{ route('leasing.leasing_verifications') }}");
            $('#submitFormBtnApproved').text('Approve').removeClass('btn-danger');
            $('#approveModel').modal("show");
        });

        $(document).on('click', '#btnReject', function() {
            var id = $(this).data('id');
            $('#facility_id').val(id);
            $('#exampleModalgridLabel').text('Reject Verification');
            $('#approveModel #submitFormApproved').attr('action', "{{ route('leasing.reject_verifications') }}");
            $('#submitFormBtnApproved').text('Reject').addClass('btn-danger');
            $('#approveModel').modal("show");
        });
    </script>
@endsection
