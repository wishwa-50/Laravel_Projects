@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
    Loan Active
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Loan Active
        @endslot
    @endcomponent

    <div class="modal fade  createModel" data-bs-backdrop="static" id="cashModel" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Cash Or Transfer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('business_loan.single_facility_active.store') }}">
                        @csrf
                        <input type="hidden" name="facility_id" class="facility_id">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Type <span
                                            class="text-danger"> *</span>:</label>
                                    <select name="payment_type" id="type" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        <option value="cash">Cash</option>
                                        <option value="banked">Banked</option>
                                        <option value="fund_transfer">Fund Transfer</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12 is_cash_selected" style="display: none">
                                <input type="hidden" name="auth_branch_id" id="auth_branch_id" value="{{ Auth::user()->branch_id }}">
                            <div class="col-md-12 form-group mt-2">
                                <label for="inputState" class="form-label">Cashier<span class="text-danger"> *</span></label>
                                <select class="form-control js-select2" name="cashier_id" id="cashier_id">
                                </select>
                            </div>
                            <div class="col-md-12 form-group mt-2">
                                <label for="inputState" class="form-label">User<span class="text-danger"> *</span></label>
                                <select class="form-control js-select2" name="user_id" id="user_id">
                                </select>
                            </div>

                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label"> Cash in Hand : <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="cash_in_hand" name="cash_in_hand" placeholder="cash_in_hand" readonly>
                                </div>
                            </div>
                            </div>
                            <div class="col-md-12 is_cheque" style="display: none">
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label for="message-text" class="col-form-label">Bank <span
                                                    class="text-danger"> *</span> :</label>
                                            <select name="bank_id" id="bankId" class="form-control js-select2 bank">
                                                <option value=""> Choose</option>
                                                @foreach($banks as $key=>$bank)
                                                    <option value="{{$bank->id}}">{{$bank->bank_name}} </option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-12 mb-2 flex-wrap mb-3 mt-2 form-group">
                                            <label>Bank Account No <span class="text-danger">*</span></label>
                                            <select class="form-control js-select2" data-live-search="true" name="detail_id"
                                                    id="bank_detail_id">
                                                <option value="">choose</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-12 mt-2">
                                <div class="form-group">
                                    <label for="comment" class="form-label">Reference <span class="text-danger">*</span></label>
                                    <textarea class="form-control" id="reference" name="reference"
                                              placeholder="Enter Reference"></textarea>
                                </div>
                            </div><!--end col-->
                        </div>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="submitFormBtn">Activate</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" data-bs-backdrop="static" id="viewFacility" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h3 class="modal-title text-center text-capitalize" id="varyingcontentModalLabel">Customer Full Details
                    </h3>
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
                                                    aria-selected="true">Customer Details
                                                </button>
                                            </li>
                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="steparrow-family-info-tab"
                                                    data-bs-toggle="pill" data-bs-target="#steparrow-family-info"
                                                    type="button" role="tab" aria-controls="steparrow-family-info"
                                                    aria-selected="false">Family Details
                                                </button>

                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="steparrow-credit-info-tab"
                                                    data-bs-toggle="pill" data-bs-target="#steparrow-credit-info"
                                                    type="button" role="tab" aria-controls="steparrow-credit-info"
                                                    aria-selected="false">Credit Evaluation
                                                </button>
                                            </li>

                                            <li class="nav-item" role="presentation">
                                                <button class="nav-link" id="steparrow-facility-info-tab"
                                                    data-bs-toggle="pill" data-bs-target="#steparrow-facility-info"
                                                    type="button" role="tab" aria-controls="steparrow-facility-info"
                                                    aria-selected="false">Facility Details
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
                                                            <label for="message-text" class="col-form-label">Customer Code
                                                                <span class="req_star">*</span> :</label>
                                                            <input type="text" class="form-control customer_code"
                                                                name="customer_code" id="customer_code" disabled>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="message-text" class="col-form-label">Facility Code
                                                                <span class="req_star">*</span> :</label>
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
                                                            class="col-form-label text-md-end">Provinces <span
                                                                class="text-danger">*</span></label>
                                                        <input class="form-control" id="province_id" name="province_id">
                                                    </div>
                                                    <div class="form-group mb-3 col-md-6">
                                                        <label for="district_id"
                                                            class="col-form-label text-md-end">District <span
                                                                class="text-danger">*</span></label>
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
                                                            of Birth</label>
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
                                                            class="col-form-label text-md-end">Nationality <span
                                                                class="text-danger">*</span></label>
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
                                                            class="col-form-label text-md-end">Marital Status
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
                                                            class="col-form-label text-md-end">Joining Date <span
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
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Customer <span
                                                            class="text-danger"> *</span></label>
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
                                                        class=" col-form-label text-md-end text-start">Spouse/Other name
                                                        <span class="text-danger"> *</span></label>
                                                    <input type="text" class="form-control col-md-4" id="spouce_name"
                                                        name="spouce_name" placeholder="Spouse Name" />
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Relationship <span
                                                            class="text-danger"> *</span></label>
                                                    <input class="form-control" id="relationship_id"
                                                        name="relationship_id">
                                                </div>

                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Date of Birth <span
                                                            class="text-danger"> *</span></label>
                                                    <input class="form-control dob" id="fdob" name="dob"
                                                        placeholder="Date Of Birth" />
                                                </div>

                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">No of Family
                                                        Members <span class="text-danger"> *</span></label>
                                                    <input type="number" class="form-control col-md-4"
                                                        id="no_of_family_members" name="no_of_family_members"
                                                        placeholder="No Of Family Members" />
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">No of Dependents
                                                        <span class="text-danger"> *</span></label>
                                                    <input type="number" class="form-control col-md-4"
                                                        id="no_of_dependents" name="no_of_dependents"
                                                        placeholder="No Of Dependents" />
                                                </div>
                                                <div class="form-group col-md-6">
                                                    <label for="name"
                                                        class=" col-form-label text-md-end text-start">Mobile No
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
                                                        class=" col-form-label text-md-end text-start">Spouse/Other Income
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
                                                                class="col-form-label">Business Place Name:</label>
                                                            <input type="text" class="form-control"
                                                                name="business_place_name" id="business_place_name">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="business_contact_no"
                                                                class="col-form-label">Business Contact No:</label>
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
                                                                class="col-form-label">Nature of Business:</label>
                                                            <input class="form-control" id="business_category_id"
                                                                name="business_category_id">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <div class="form-group">
                                                            <label for="duration_of_business"
                                                                class="col-form-label">Duration of Business <span
                                                                    class="text-danger">*</span>:</label>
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
                                                                    class="col-form-label">Total Other Income <span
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
                                                                            class="col-form-label">Credit Limit:</label>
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
                                                    <legend class="h5 text-center text-center">Existing Loan Information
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
                                                                            class="col-form-label">Loan Amount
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
                                                                class="col-form-label">Total Monthly Expenses
                                                                <span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="total_monthly_expenses" id="total_monthly_expenses">
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="row">
                                                    <div class="col-md-6 col-12 mb-4">
                                                        <div class="form-group">
                                                            <label for="net_cash_in_hand" class="col-form-label">Net Cash
                                                                in Hand <span class="text-danger">*</span>:</label>
                                                            <input type="text" class="form-control"
                                                                name="net_cash_in_hand" id="net_cash_in_hand">
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="steparrow-facility-info" role="tabpanel"
                                            aria-labelledby="steparrow-facility-info-tab">
                                            <div class="row m-1 mt-4">
                                                <h4 class="text-bold text-capitalize mt-3 text-center">Facility Details
                                                </h4>
                                                <hr class="mt-2 mb-2">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Customer Code
                                                            <span class="req_star">*</span> :</label>
                                                        <input type="text" class="form-control customer_code"
                                                            name="customer_code" id="customer_code" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Facility Code
                                                            <span class="req_star">*</span> :</label>
                                                        <input type="text" class="form-control facilityCode"
                                                            name="facility_code" id="facilityCode" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Inspection Date
                                                            <span class="req_star">*</span>
                                                            :</label>
                                                        <input type="text" class="form-control"
                                                            data-provider="flatpickr " data-date-format="Y-m-d"
                                                            name="inspection_date" id="inspection_date" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Product <span
                                                                class="req_star">*</span>
                                                            :</label>
                                                        <input type="text" name="product_id" id="product_id"
                                                            class="form-control" data-live-search="true" disabled>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Period <span
                                                                class="req_star">*</span>
                                                            :</label>
                                                        <input type="text" name="period" id="product_period"
                                                            class="form-control custom-select" data-live-search="true"
                                                            disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Repayment Type
                                                            <span class="req_star">*</span> :</label>
                                                        <input type="text" class="form-control" name="repayment_type"
                                                            id="repayment_type" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Facility Amount
                                                            <span class="req_star">*</span>
                                                            :</label>
                                                        <input type="number" class="form-control" name="facility_amount"
                                                            id="facility_amount" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Interest Rate (%)
                                                            <span class="req_star">*</span> :</label>
                                                        <input type="text" class="form-control" name="interest_rate"
                                                            id="interest_rate" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Total Interest
                                                            Amount <span class="req_star">*</span> :</label>
                                                        <input type="text" class="form-control"
                                                            name="total_interest_amount " id="total_interest_amount"
                                                            disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">No of Installment
                                                            <span class="req_star">*</span> :</label>
                                                        <input type="number" class="form-control" name="no_installment"
                                                            id="no_of_installment" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Installment
                                                            Amount <span class="req_star">*</span> :</label>
                                                        <input type="number" class="form-control" name="installment"
                                                            id="installment_value" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Agreed Amount
                                                            <span class="req_star">*</span> :</label>
                                                        <input type="number" class="form-control" name=""
                                                            id="agreed_amount" disabled>
                                                    </div>
                                                </div>
                                                <hr class="mt-2 mb-2">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Bank Name</label>
                                                        <input type="text" name="bank_id" id="bank_id"
                                                            class="form-control" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Branch Name <span
                                                                class="req_star">*</span> :</label>
                                                        <input type="text" name="branch_id" id="facility_branch_id"
                                                            class="form-control" disabled>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <div class="form-group">
                                                        <label for="message-text" class="col-form-label">Account Number
                                                            <span class="req_star">*</span> :</label>
                                                        <input type="text" class="form-control" name="bank_account_no"
                                                            id="bank_account_no" disabled>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="tab-pane fade" id="pills-experience" role="tabpanel">
                                            <div class="row m-1 mt-4 mb-4">
                                                <h4 class="text-bold text-capitalize mt-3 text-center">Gurantor Details
                                                </h4>
                                                <hr class="mt-2 mb-2">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Gurantor 1<span
                                                            class="req_star">*</span> :</label>
                                                    <input type="text" class="form-control" id="gurantor_1" disabled>
                                                </div>
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Gurantor 2<span
                                                            class="req_star">*</span> :</label>
                                                    <input type="text" class="form-control" id="gurantor_2" disabled>
                                                </div>
                                                <div class="form-group mb-3">
                                                    <label for="message-text" class="col-form-label">Gurantor 3<span
                                                            class="req_star">*</span> :</label>
                                                    <input type="text" class="form-control" id="gurantor_3" disabled>
                                                </div>
                                                <div class="form-group gurantor4 mb-3" style="display: none">
                                                    <label for="message-text" class="col-form-label">Gurantor 4<span
                                                            class="req_star">*</span> :</label>
                                                    <input type="text" class="form-control" id="gurantor_4" disabled>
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

    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Loan Active</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-4 mb-2 flex-wrap mb-3">
                            <label>Badge No <span class="text-danger">*</span></label>
                            <select class="form-control select2" data-live-search="true" name="badge_id" id="badge_id">
                                <option value="">choose</option>
                                @foreach ($badge_nos as $key => $badge_no)
                                    <option value="{{ $badge_no }}">{{ $badge_no }}</option>
                                @endforeach
                            </select>
                        </div>
                        {{-- <div class="col-2 mt-4" style="margin-top: 28px !important;">
                            <button class="btn btn-primary" id="activeLoan">Active</button>
                        </div> --}}
                    </div>
                    <table class="table table-striped table-bordered data-table mt-5">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" style="width: 10px;">
                                    <div class="form-check">
                                        <input class="form-check-input fs-15" type="checkbox" id="checkAll"
                                            value="option">
                                    </div>
                                </th>
                                <th style="text-transform: capitalize">ID</th>
                                <th style="text-transform: capitalize">customer code</th>
                                <th style="text-transform: capitalize">Facility code</th>
                                <th style="text-transform: capitalize">name</th>
                                <th style="text-transform: capitalize">contact no.</th>
                                <th style="text-transform: capitalize">Fac amount</th>
                                <th style="text-transform: capitalize">interest amount</th>
                                <th style="text-transform: capitalize">interest rate</th>
                                <th style="text-transform: capitalize">Installment</th>
                                <th style="text-transform: capitalize">Due Date</th>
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
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('business_loan.business_loan_view_loan_active') }}",
                    data: function(d) {
                        // Include custom filters in the AJAX request
                        d.badge_no = $('#badge_id').val();
                    }
                },
                columns: [{
                        data: 'check_box',
                        name: 'check_box'
                    },
                    {
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'facility.customer.code',
                        name: 'facility.customer.code'
                    },
                    {
                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    },
                    {
                        data: 'facility.customer.name_with_initial',
                        name: 'facility.customer.name_with_initial'
                    },
                    {
                        data: 'facility.customer.mobile_no',
                        name: 'facility.customer.mobile_no'
                    },
                    {
                        data: 'facility.facility_amount',
                        name: 'facility.facility_amount'
                    },
                    {
                        data: 'facility.interest_balance',
                        name: 'facility.interest_balance'
                    },
                    {
                        data: 'facility.interest_rate',
                        name: 'facility.interest_rate'
                    },
                    {
                        data: 'facility.installment',
                        name: 'facility.installment'
                    },
                    {
                        data: 'due_date',
                        name: 'due_date'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        width: '150px'
                    },
                ],
            });

            $("#badge_id").on("change", function() {
                console.log('ok', $('#badge_id').val())
                table.draw(); // Trigger DataTables redraw to apply the custom filters
            });
        });

        function chooseType(type) {
            switch (type) {
                case 'banked': {
                    $('.is_cash_selected').hide(1000);
                    $('.is_cheque').show(1000);
                    $('.book_date').hide(1000);
                    $('#book_date').val('');
                    break;
                }
                case 'fund_transfer': {
                    $('.is_cash_selected').hide(1000);
                    $('.is_cheque').show(1000);
                    $('.book_date').show(1000);
                    $('#bankId').val('').trigger('change');
                    $('#bank_detail_id').val('').trigger('change');
                    break;
                }
                case 'cash': {
                    $('.is_cash_selected').show(1000);
                    $('.is_cheque').hide(1000);
                    $('.book_date').hide(1000);
                    $('#bankId').val('').trigger('change');
                    $('#bank_detail_id').val('').trigger('change');
                    break;
                }
            }
        }

        $('#type').change(function(e) {
            e.preventDefault();
            chooseType($(this).val());
        });

        $(document).on('click', '#btnApprove', function() {
            var id = $(this).data('id');
            $('#facility_id').val(id);
            $('#approveModel').modal("show");
        });

        $(document).on('click', '#btnView', function() {
            var id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: "/business_loan/bl_facility_details/" + id + '/edit',
                processData: false,
                contentType: false,
                success: function(data) {
                    $('#viewFacility').on('shown.bs.modal', function() {
                        $(this).find('input, select, textarea, button.save-button').prop(
                            'disabled', true);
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
                    $('#facility_branch_id').val(data.facility_details?.bank_details?.branch
                        ?.bank_branch_name ?? '');
                    $('#bank_account_no').val(data.facility_details?.bank_details?.bank_account_no ??
                        '');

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
                    $('#gurantor_1').val((data.guarantors[0].full_name ?? '') + " -  " + (data
                        .guarantors[0].nic ?? ''));
                    $('#gurantor_2').val((data.guarantors[1].full_name ?? '') + " -  " + (data
                        .guarantors[1].nic ?? ''));
                    $('#gurantor_3').val((data.guarantors[2].full_name ?? '') + " -  " + (data
                        .guarantors[2].nic ?? ''));

                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#viewFacility').modal('show');
        });

        $('#checkAll').on('click', function() {
            if ($(this).prop('checked'))
                $('.checkAll').prop('checked', true);
            else
                $('.checkAll').prop('checked', false);
        });

        $(document).ready(function() {
            var selectedValues = [];

            function updateSelectedValues() {
                selectedValues = []; // Reset selectedValues array
                $('.checkAll:checked').each(function() {
                    selectedValues.push($(this).val());
                });
            }

            $('#checkAll').on('click', function() {
                $('.checkAll').prop('checked', $(this).prop('checked'));
                updateSelectedValues();
            });

            $(document).on('click', '.checkAll', function() {
                updateSelectedValues();
            });

            $('#activeLoan').on('click', function() {
                console.log(selectedValues)
                $.ajax({
                    url: "{{ route('business_loan.business_loan_loan_active') }}",
                    type: "POST",
                    data: {
                        selectedValues: selectedValues,
                        bank_id: $('#bankId').val(),
                        detail_id: $('#bank_detail_id').val(),
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon>' +
                                '<div class="mt-4 pt-2 fs-15">' +
                                '<h4>Well done !</h4>' +
                                '<p class="text-muted mx-4 mb-0">' + response.message +
                                '</p>' +
                                '</div>' + '</div>',
                            showCancelButton: true,
                            showConfirmButton: false,
                            cancelButtonClass: 'btn btn-primary w-xs mb-1',
                            cancelButtonText: 'OK',
                            buttonsStyling: false,
                            showCloseButton: true
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr, status, error) {
                        if (xhr.status === 422) {
                            // Handle validation errors
                            var errors = xhr.responseJSON.errors;
                            if (errors) {
                                $.each(errors, function(key, value) {
                                    // For non-array fields
                                    var inputField = $('[name="' + key + '"]');
                                    inputField.addClass('is-invalid');
                                    inputField.closest('.form-group').append(
                                        '<div class="invalid-feedback">' + value[
                                            0] + '</div>'
                                    );
                                });
                            }
                        } else if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON
                                .message; // Assuming the server sends an error message in the response
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                                    '<h4>' +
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
                    },
                });
            });
        });

        $(document).ready(function() {
            $(document).on('click', '#btnCash', function() {
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('.facility_id').val($(this).data('id'));
                $('#cashModel').modal('show');
            });
            var selectedValues = [];

            function updateSelectedValues() {
                selectedValues = []; // Reset selectedValues array
                $('.checkAll:checked').each(function() {
                    selectedValues.push($(this).val());
                });
            }

            $('#checkAll').on('click', function() {
                $('.checkAll').prop('checked', $(this).prop('checked'));
                updateSelectedValues();
            });

            $(document).on('click', '.checkAll', function() {
                var allCheckboxes = $('.checkAll');
                var allChecked = allCheckboxes.length === allCheckboxes.filter(':checked').length;

                if (allChecked) {
                    $('#checkAll').prop('checked', true);
                } else {
                    $('#checkAll').prop('checked', false);
                }
                updateSelectedValues();
            });

            $('.activeLoan').on('click', function() {
                console.log(selectedValues)
                $.ajax({
                    url: "{{ route('business_loan.business_loan_loan_active') }}",
                    type: "POST",
                    data: {
                        selectedValues: selectedValues,
                        bank_id: $('#bankId').val(),
                        detail_id: $('#bank_detail_id').val(),
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(response) {
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon>' +
                                '<div class="mt-4 pt-2 fs-15">' +
                                '<h4>Well done !</h4>' +
                                '<p class="text-muted mx-4 mb-0">' + response.message +
                                '</p>' +
                                '</div>' + '</div>',
                            showCancelButton: true,
                            showConfirmButton: false,
                            cancelButtonClass: 'btn btn-primary w-xs mb-1',
                            cancelButtonText: 'OK',
                            buttonsStyling: false,
                            showCloseButton: true
                        }).then(() => {
                            location.reload();
                        });
                    },
                    error: function(xhr, status, error) {
                        if (xhr.status === 422) {
                            // Handle validation errors
                            var errors = xhr.responseJSON.errors;
                            if (errors) {
                                $.each(errors, function(key, value) {
                                    if (key === 'visible_product') {
                                        $.each(value, function(index, errorMessage) {
                                            var inputField = $(
                                                '[name="visible_product[]"]:eq(' +
                                                index + ')');
                                            inputField.addClass('is-invalid');
                                            inputField.closest('.form-group')
                                                .append(
                                                    '<div class="invalid-feedback">' +
                                                    errorMessage + '</div>'
                                                );
                                        });
                                    } else {
                                        // For non-array fields
                                        var inputField = $('[name="' + key + '"]');
                                        inputField.addClass('is-invalid');
                                        inputField.closest('.form-group').append(
                                            '<div class="invalid-feedback">' +
                                            value[0] + '</div>'
                                        );
                                    }
                                });
                            }
                        } else if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON
                                .message; // Assuming the server sends an error message in the response
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                                    '<h4>' +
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
                    },
                });
            });

            $('#bankId').on('change', function(e) {
                var id = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: "{{ route('group_loan.bank_account') }}",
                    data: {
                        'id': id
                    },
                    success: function(data) {
                        var select = $('#bank_detail_id');
                        select.empty();
                        select.append('<option value="">Choose</option>');
                        $.each(data, function(index, option) {
                            select.append('<option value="' + option.id + '">' + option
                                .account_no +
                                ' - ' + option?.bank_branch?.bank_branch_name ??
                                "" +
                                '</option>');
                        });
                        select.selectpicker('refresh');
                    },
                    error: function(xhr, status, error) {
                        console.log(xhr, status, error);
                    }
                });
            });

        });

        $(document).ready(function() {
            // Initialize the select2 plugin if needed
            $('.js-select2').select2();
            let id = $("#auth_branch_id").val();
            $('#cashier_id').empty();
            $('#user_id').empty();
            $.ajax({
                url: '/admin/common/cashier/getCashierByBranch/' + id
                , method: 'get'
                , dataType: 'json'
                , success: function(result) {
                    $("#cashier_id ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result.cashiers, function(key, val) {
                        $("#cashier_id").append($("<option />").val(val.id).text(val.name + ' (' + val.code + ')'));
                    });
                }
                , error: function(result) {
                    console.log('error', result);
                }
            });
        });

        $(document).on('change', '#cashier_id', function(e) {
        let id = $(this).val();
         $('#user_id').empty();
        $.ajax({
            url: '/admin/common/cashier/getCashierActiveUsers/' + id
            , method: 'get'
            , dataType: 'json'
            , success: function(result) {
                console.log(result.users);
                $("#user_id ").append($("<option />").text("@lang('translation.choose')"));
                $.each(result.users, function(key, val) {
                    $("#user_id").append($("<option />").val(val.user.id).text(val.user.name ));
                });
            }
            , error: function(result) {
                let message =result.responseJSON.message;
                Swal.fire({
                    html: '<div class="mt-3">' +
                        '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px"></lord-icon>' +
                        '<div class="mt-4 pt-2 fs-15">' +
                        '<p class="text-muted mx-4 mb-0">' + message + '</p>' +
                        '</div>' + '</div>'
                    , showCancelButton: true
                    , showConfirmButton: false
                    , cancelButtonClass: 'btn btn-primary w-xs mb-1'
                    , cancelButtonText: 'Dismiss'
                    , buttonsStyling: false
                    , showCloseButton: true
                }).then(() => {

                });
            }
        });

    });

    $("#user_id").on("change", function() {
            let data = 'get_cash_in_hand'
            const today = new Date().toISOString().split('T')[0];
            $.ajax({
                url: '/admin/get_all_collection_data'
                , method: 'get'
                , data: {
                    cash_in_hand: data
                    , date: today
                    , user_id: $(this).val()
                , }
                , dataType: 'json'
                , success: function(res) {
                    $('#cash_in_hand').val(res);
                }
                , error: function(res) {
                    console.log('error');
                    console.log(res);
                }
            });

        });
    </script>
@endsection
