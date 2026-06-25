@extends('layouts.master')
<style>
    .enlarge-on-hover {
        transition: transform 0.3s ease-in-out;
        /* Add a smooth transition effect */
    }

    .enlarge-on-hover:hover {
        transform: scale(5);
        /* Enlarge the image on hover */
    }

    .btn-light {
        color: #000;
        background-color: #fff;
        border-color: #ccc;
    }

    .btn-light:hover {
        background-color: #e6e6e6;
    }

    .loan-count {
        font-size: 1.25em;
        /* Increase the font size for loan counts */
    }

    .view-details {
        font-size: 1.25em;
        /* Increase the font size for the View More Details link */
        margin-top: 10px;
        /* Add some spacing above the link */
    }

    .view-details:hover {
        background-color: #e6e6e6;
        /* Optional: Change the hover background color */
    }

    .card-body h4 {
        font-size: 1.5em;
        /* Increase the font size for card titles */
    }

</style>
@section('title')
Customers
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Customers
@endslot
@slot('title')
Full Details
@endslot
@endcomponent
<div class="container-fluid">
    <div class="row">
        <div class="card">
            <div class="card-header">
                <h4 class="card-title mb-0 flex-grow-1">Customer Full Details</h4>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="name" class=" col-form-label text-md-end text-start">Customer</label>
                        <select class="form-control js-select2" id="tbl_customer_id" name="customer_id" data-live-search="true">
                            <option value="">--Select One--</option>
                        </select>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="form-group col-md-9">
                            <div class="row">
                                <!-- First Card -->
                                {{-- <div class="col-md-4 mb-3">
                                    <div class="card bg-secondary text-white">
                                        <div class="card-body">
                                            <h4 class="" style="color: #f7f1f1">Micro Loans</h4>
                                            <p class="card-text">Loan Count: <span id="micro-loan-count" class="loan-count">0</span></p>
                                            <a  class="btn btn-light btn-sm view-details-micro" style="display: none" target="_blank">View More Details</a>
                                        </div>
                                    </div>
                                </div> --}}
                                 <!-- Second Card -->
                                <div class="col-md-4 mb-3">
                                    <div class="card bg-secondary text-white">
                                        <div class="card-body">
                                            <h4 class="" style="color: #f7f1f1">Business Loans</h4>
                                            <p class="card-text">Loan Count: <span id="business-loan-count" class="loan-count">0</span></p>
                                            <a class="btn btn-light btn-sm view-details-business" style="display: none" target="_blank">View More Details</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Third Card -->
                              {{--  <div class="col-md-4 mb-3">
                                    <div class="card bg-secondary text-white">
                                        <div class="card-body">
                                            <h4 class="">Personal Loans</h4>
                                            <p class="card-text">Loan Count: <span id="personal-loan-count" class="loan-count">0</span></p>
                                            <a class="btn btn-light btn-sm view-details-personal" style="display: none" target="_blank">View More Details</a>
                                        </div>
                                    </div>
                                </div>--}}
                                <!-- Fourth Card -->
                                <div class="col-md-4 mb-3">
                                    <div class="card bg-secondary text-white">
                                        <div class="card-body">
                                            <h4 class=""  style="color: #f7f1f1">Leasing</h4>
                                            <p class="card-text">Loan Count: <span id="leasing-loan-count" class="loan-count">0</span></p>
                                            <a class="btn btn-light btn-sm view-details-leasing"  style="display: none" target="_blank">View More Details</a>
                                        </div>
                                    </div>
                                </div>
                                <!-- Fifth Card -->
                                {{-- <div class="col-md-4 mb-3">
                                    <div class="card bg-secondary text-white">
                                        <div class="card-body">
                                            <h4 class="">Pawning</h4>
                                            <p class="card-text">Loan Count: <span id="pawning-loan-count" class="loan-count">0</span></p>
                                            <a class="btn btn-light btn-sm view-details-pawning" style="display: none" target="_blank">View More Details</a>
                                        </div>
                                    </div>
                                </div>  --}}
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
@section('script')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script>
    $(document).ready(function() {
        // Handle success response here
        $.ajax({
            url: '/customer/get_customers_all'
            , type: 'get'
            , dataType: 'json'
            , success: function(data) {
                var select = $('#tbl_customer_id');
                select.empty();
                select.append(
                    '<option value="">--Select One--</option>');
                $.each(data, function(index, option) {
                    select.append('<option value="' + option.id + '">' + option.full_name + '-' + option.nic + '</option>');
                });
            }
            , error: function(xhr, status, error) {
                console.log(error);
            }

        });
    });
    $(document).on('change', '#tbl_customer_id', function() {
        emptyView();
        let id = $('#tbl_customer_id').val();
        $.ajax({
            url: '/customer/get_customers_product_counts/' + id
            , type: 'get'
            , dataType: 'json'
            , success: function(data) {
                $('#micro-loan-count').text(data.micro_loans);
                $('#business-loan-count').text(data.business_loans);
                // $('#personal-loan-count').text(data.personal_loans);
                // $('#leasing-loan-count').text(data.leasing);
                // $('#pawning-loan-count').text(0);
                // // Handle success response here
                if (data.micro_loans > 0) {
                    $('.view-details-micro').show();
                    $('.view-details-micro').eq(0).attr('href','/customer/get_group_loans_by_customer/'+ id);
                }
                if (data.business_loans > 0) {
                    $('.view-details-business').show();
                    $('.view-details-business').eq(0).attr('href','/customer/get_busness_loans_by_customer/'+ id);
                }
                // if (data.personal_loans > 0) {
                //     $('.view-details-personal').show();
                //     $('.view-details-personal').eq(0).attr('href','/customer/get_personal_loans_by_customer/'+ id);
                // }
                // if (data.leasing > 0) {
                //     $('.view-details-leasing').show();
                //     $('.view-details-leasing').eq(0).attr('href','/customer/get_lesing_loans_by_customer/'+ id);
                // }
                // if (data.pawning.length > 0) {
                //     $('.view-details-pawning').eq(4).attr('href', '/');
                    // $('.view-details-pawning').show();
                // }
            }
            , error: function(xhr, status, error) {
                console.log(error);
            }
        });
    });

    function emptyView(){
        $('#micro-loan-count').text(0);
        $('#business-loan-count').text(0);
        $('#personal-loan-count').text(0);
        $('#leasing-loan-count').text(0);
        $('#pawning-loan-count').text(0);
        $('.view-details-micro').hide();
        $('.view-details-business').hide();
        $('.view-details-personal').hide();
        $('.view-details-leasing').hide();
        $('.view-details-pawning').hide();
    }
</script>
@endsection
