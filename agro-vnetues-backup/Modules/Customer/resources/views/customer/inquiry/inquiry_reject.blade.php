@extends('layouts.master')
@section('title')
Inquiries Reject
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Admin
@endslot
@slot('li_2')
Common
@endslot
@slot('title')
Inquiries Reject
@endslot
@endcomponent
<!-- Varying modal content -->
<div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add New inquiry</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                {{-- <form id="submitForm" method="POST" action="{{ route('customer.inquiries.store') }}"> --}}
                    @csrf
                    <div class="row">
                        <div class="form-group mb-3 col-md-6">
                            <label for="inquiry_type" class="col-form-label text-md-end">Inquiry Type <span class="text-danger">*</span></label>
                            <select class="form-control js-select2" id="inquiry_type" name="inquiry_type">
                                <option value="">--Select One--</option>
                                <option value="business">Business</option>
                                <option value="micro">Micro</option>
                            </select>
                        </div>
                        <div class="form-group mb-3 col-md-6">
                            <label for="branch_id" class="col-form-label text-md-end">Branch <span class="text-danger">*</span></label>
                            <select class="form-control js-select2" id="branch_id" name="branch_id">
                                <option value="">--Select One--</option>
                            </select>
                        </div>
                        <div class="form-group mb-3 col-md-6">
                            <label for="center_id" class="col-form-label text-md-end">Center </label>
                            <select class="form-control js-select2" id="center_id" name="center_id">
                                <option value="">--Select One--</option>
                            </select>
                        </div>
                        <div class="form-group mb-3 col-md-6">
                            <label for="nic" class="col-form-label text-md-end"> NIC <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="nic" name="nic" placeholder="NIC" />
                        </div>
                        {{-- <div class="form-group mb-3 col-md-4">
                            <label for="title_id" class="col-form-label text-md-end">Title <span class="text-danger">*</span></label>
                            <select class="form-control js-select2" id="title_id" name="titles_id">
                                <option value="">--Select One--</option>
                            </select>
                        </div> --}}
                        <div class="form-group mb-3 col-md-8">
                            <label for="full_name" class="col-form-label text-md-end">Full Name <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="full_name" name="full_name" placeholder="Full Name" />
                        </div>
                        {{-- <div class="form-group mb-3 col-md-4">
                            <label for="gender" class="col-form-label text-md-end">Gender <span class="text-danger">*</span></label>
                            <select class="form-control js-select2" id="gender" name="gender">
                                <option value="">--Select One--</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div> --}}
                        {{-- <div class="form-group mb-3 col-md-4">
                            <label for="marital_status" class="col-form-label text-md-end">Marital Status <span class="text-danger">*</span></label>
                            <select class="form-control js-select2" id="marital_status" name="marital_status">
                                <option value="">--Select One--</option>
                                <option value="single">Single</option>
                                <option value="married">Married</option>
                                <option value="unmarried">Unmarried</option>
                                <option value="widowed">Widowed</option>
                                <option value="divorced">Divorced</option>
                                <option value="separated">Separated</option>
                            </select>
                        </div> --}}

                        {{-- <div class="form-group mb-3 col-md-4">
                            <label for="mobile_no" class="col-form-label text-md-end">Mobile No <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="mobile_no" name="mobile_no" />
                        </div> --}}


                        {{-- <div class="col-md-6 form-group mb-3">
                            <label for="pdf_file" class="col-form-label">Attachment (PDF):</label>
                            <input type="file" class="form-control" name="pdf_file" id="pdf_file" accept=".pdf">
                        </div>

                        <div class="col-md-6 form-group mb-3">
                            <label for="image" class="col-form-label">Attachment (IMAGE):</label>
                            <input type="file" class="form-control" name="image" id="image" accept="image/png, image/gif, image/jpeg" />
                        </div> --}}

                        <div class="form-group mb-3 col-md-4">
                            <label for="facility_amount" class="col-form-label text-md-end">Facility Amount <span class="text-danger">*</span></label>
                            <input type="number" class="form-control" id="facility_amount" name="request_facility_amount" />
                        </div>
                        <div class="form-group mb-3 col-md-6">
                            <label for="inquiry_date" class="col-form-label text-md-end">Date <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control" data-provider="flatpickr"
                                data-date-format="Y-m-d" name="inquiry_date" id="inquiry_date">
                        </div>
                        {{-- <div class="form-group  col-md-6">
                            <label for="residential" class="col-form-label text-md-end">Residential Address <span class="text-danger">*</span></label>
                            <textarea class="form-control" id="residential_address" name="residential_address" rows="3"></textarea>
                        </div> --}}
                    </div>

            </div>
            {{-- <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                @can('customer-inquiry-inquiry-create')
                <button type="button" id="submitFormBtn" class="btn btn-primary save-button">Save</button>
                @endcan
            </div>
            </form> --}}
        </div>
    </div>
</div>
</div>

<div class="modal fade" data-bs-backdrop="static" id="inquiryCancelModal" tabindex="-1" aria-labelledby="inquiryCancelModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="inquiryCancelModalLabel">Inquiry Reject</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitFormReject" method="POST" action="{{ route('inquiry.reject') }}">
                    @csrf
                    <input type="hidden" name="inquiry_id" id="reject_inquiry_id">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Comment <span class="text-danger">*</span> :</label>
                                <textarea class="form-control" id="rejected_reason" name="rejected_reason"></textarea>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submitFormBtnReject">Save</button>
                <div class="spinner-border text-primary spinner-border-3" role="status" style="display: none"></div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Inquiries Reject</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="row mb-3">
                    <div class="form-group mb-3 col-md-3">
                        <label for="inquiry_type" class="col-form-label text-md-end">Branch</label>
                        <select class="form-control js-select2" id="search_branch_id" name="branch_id">
                            <option value="">--Select One--</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <label for="inquiry_type" class="col-form-label text-md-end">Inquiry Type</label>
                        <div class="form-group">
                            <select name="inquiry_type" id="search_inquiry_type" class="form-control js-select2">
                                <option value="">--Select One--</option>
                                <option value="business">Business</option>
                                <option value="micro">Micro</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label for="user" class="col-form-label text-md-end">User</label>
                        <div class="form-group">
                            <select name="user" id="search_user" class="form-control js-select2">
                                <option value="">--Select One--</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <label for="inquiry_type" class="col-form-label text-md-end">NIC</label>
                        <div class="form-group">
                            <input type="text" class="form-control" id="search_nic" name="nic" placeholder="NIC">
                        </div>
                    </div>

                    <div class="col-md-2 mt-5">
                        <label for=""></label>
                        <button type="button" class="btn btn-info" id="search">Search
                        </button>
                        <div class="spinner-border text-primary" role="status" style="display: none"></div>
                    </div>
                </div>
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">#</th>
                            <th style="text-transform: capitalize">Branch</th>
                            <th style="text-transform: capitalize">Inquiry type</th>
                            <th style="text-transform: capitalize">Full Name</th>
                            <th style="text-transform: capitalize">NIC</th>
                            <th style="text-transform: capitalize">Contact No</th>
                            <th style="text-transform: capitalize">Request Facility Amount</th>
                            <th style="text-transform: capitalize">Approved Facility Amount</th>
                            <th style="text-transform: capitalize">Status</th>
                            <th style="text-transform: capitalize">Image</th>
                            <th style="text-transform: capitalize">PDF</th>
                            <th style="text-transform: capitalize">Inquiry Date</th>
                            <th style="text-transform: capitalize">Created By</th>
                            <th style="text-transform: capitalize">Approved By</th>
                            <th style="text-transform: capitalize">Action</th>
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
            processing: true
            , serverSide: true
            , dom: '<"top"lBf>rt<"bottom"ip><"clear">'
            , buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
            , ajax: {
                url: "{{ route('inquiry.inquiry_reject') }}"
                , data: function(d) {
                    d.branch_id = $('#search_branch_id').val();
                    d.inquiry_type = $('#search_inquiry_type').val();
                    d.nic = $('#search_nic').val();
                    d.user_id = $('#search_user').val();
                }
            }
            , drawCallback: function() {
                // Hide spinner and show search button after successful response
                $('.spinner-border').hide();
                $('#search').show();
            }
            , columns: [{
                    data: 'id'
                    , name: 'id'
                }
                , {
                    data: 'branch.name'
                    , name: 'branch.name'
                }
                , {
                    data: 'inquiry_type'
                    , name: 'inquiry_type'
                }
                , {
                    data: 'full_name'
                    , name: 'full_name'
                }
                , {
                    data: 'nic'
                    , name: 'nic'
                }
                , {
                    data: 'mobile_no'
                    , name: 'mobile_no'
                }
                , {
                    data: 'request_facility_amount'
                    , name: 'request_facility_amount'
                },
                {
                    data: 'approved_facility_amount'
                    , name: 'approved_facility_amount'
                }
                , {
                    data: 'status'
                    , name: 'status'
                }
                , {
                    data: 'image'
                    , name: 'image'
                }
                , {
                    data: 'pdf'
                    , name: 'pdf'
                }
                , {
                    data: 'inquiry_date'
                    , name: 'inquiry_date'
                }
                , {
                    data: 'created_by.name'
                    , name: 'created_by.name'
                }
                , {
                    data: 'approved_by.name'
                    , name: 'approved_by.name'
                }
                , {
                    data: 'action'
                    , name: 'action'
                }
            , ]
        , });
        $("#search").on("click", function() {
            $('.spinner-border').show();
            $('#search').hide();
            table.draw();
        });
    });

    $(document).ready(function() {
        $.ajax({
            url: '/customer/get_inquiry_master_data'
            , type: 'get'
            , dataType: 'json'
            , success: function(data) {

                var branch = $('#branch_id');
                branch.empty();
                branch.append('<option value="">--Select One--</option>');

                $.each(data.branches, function(index, item) {
                    branch.append('<option value="' + item.id + '">' + item.code + ' - ' +
                        item.name + '</option>');
                });

                var users = $('#search_user');
                users.empty();
                users.append('<option value="">--Select One--</option>');
                $.each(data.users, function(index, item) {
                    users.append('<option value="' + item.id + '">' + item.name +
                        '</option>');
                });

                var search_branch_id = $('#search_branch_id');
                search_branch_id.empty();
                search_branch_id.append('<option value="">--Select One--</option>');

                $.each(data.branches, function(index, item) {
                    search_branch_id.append('<option value="' + item.id + '">' + item.code + ' - ' +
                        item.name + '</option>');
                });
            }
            , error: function(xhr, status, error) {
                console.error('Error:', error);
            }
        });
    });
    $("#branch_id").change(function() {
        $.ajax({
            url: '/customer/get_center_by_branch/' + $(this).val()
            , type: 'get'
            , dataType: 'json'
            , success: function(response) {
                var centers = $('#center_id');
                centers.empty();
                centers.append('<option value="">--Select One--</option>');

                $.each(response.centers, function(index, item) {
                    centers.append('<option value="' + item.id + '">' + item.center_name + '</option>');
                });
            }
            , error: function(xhr, status, error) {
                toastr.error('An error occurred while processing your request.');
            }
        });
    });


    $(document).on('click', '.btnView', function() {
        $('#varyingcontentModal').modal('show');
        $('.modal-footer').hide();
        $('#modalTitle').text('Inquiries Details');
        // Get the data from the button
        var data = $(this).data('data');
        // Set the action URL for update
        // Fill the form fields with data
        $('#inquiry_type').val(data.inquiry_type).trigger('change');
        $('#branch_id').val(data.branch_id).trigger('change'); // Ensure select2 updates correctly

        setTimeout(function() {
            $('#center_id').val(data.center_id).trigger('change');
        }, 1000);

        $('#nic').val(data.nic);
        // $('#title_id').val(data.titles_id).trigger('change');
        $('#full_name').val(data.full_name);
        // $('#gender').val(data.gender).trigger('change');
        // $('#marital_status').val(data.marital_status).trigger('change');
        // $('#mobile_no').val(data.mobile_no);
        $('#facility_amount').val(data.request_facility_amount);
        // $('#residential_address').val(data.residential_address);
        $('#inquiry_date').val(data.inquiry_date);
    });

    $(document).on('click', '.btn-reject', function() {
        var id = $(this).data('id');
        $('#reject_inquiry_id').val(id);
    });
</script>

@endsection
