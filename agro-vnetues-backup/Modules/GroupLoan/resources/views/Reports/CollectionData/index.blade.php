@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }

</style>
{{-- yajra dataTables --}}
@section('title')
Collection Details
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Micro Loan
@endslot
@slot('li_2')
Reports
@endslot
@slot('title')
Collection Details
@endslot
@endcomponent

<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Collection Details</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="search_branch_id">Branch</label>
                            <select name="branch_id" id="search_branch_id" class="form-control js-select2">
                                <option value="">Choose Branch</option>
                                <option value="all">All</option>
                                @foreach ($branchs as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="search_center_id">Center</label>
                            <select name="search_center_id" id="search_center_id" class="form-control js-select2">
                                <option value="">Choose Center</option>
                                <option value="all">All</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="facility_code_search">Facility Code</label>
                            <input type="text" class="form-control" id="facility_code_search" name="facility_code" placeholder="Facility Code">
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="nic_code_search">Customer NIC</label>
                            <input type="text" class="form-control" id="nic_code_search" name="nic" placeholder="Customer NIC">
                        </div>
                    </div>
                </div>
                <div class="row mt-4">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="search_center_id">FDO</label>
                            <select name="search_center_id" id="search_fdo_id" class="form-control js-select2">
                                <option value="">Choose Center</option>
                                <option value="all">All</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="search_center_id">Status</label>
                            <select name="search_status" id="search_status" class="form-control js-select2">
                                <option value="">Choose Status</option>
                                <option value="all">All</option>
                                <option value="approved">Approved</option>
                                <option value="pending">Pending</option>
                                <option value="pending_rejection">Pending Rejection</option>
                                <option value="rejected">Rejected</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="to">Date Range</label>
                            <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" data-range-date="true" readonly="readonly" name="dateTo" id="to" placeholder="Date Range" required>
                        </div>
                    </div>
                    <div class="col-md-1 mt-4">
                        <label>&nbsp;</label>
                        <button type="button" class="btn btn-info" id="search">Search
                        </button>
                    </div>
                </div>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col" style="text-transform: capitalize">Branch</th>
                            <th scope="col" style="text-transform: capitalize">Facility Code</th>
                            <th scope="col" style="text-transform: capitalize">customer code</th>
                            <th scope="col" style="text-transform: capitalize">NIC</th>
                            <th scope="col" style="text-transform: capitalize">Center Name</th>
                            <th scope="col" style="text-transform: capitalize">Product Name</th>
                            <th scope="col" style="text-transform: capitalize">FDO</th>
                            <th scope="col" style="text-transform: capitalize">Status</th>
                            <th scope="col" style="text-transform: capitalize">Amount</th>
                            <th scope="col" style="text-transform: capitalize">Remarks</th>
                            <th scope="col" style="text-transform: capitalize">Reject Request</th>
                            <th scope="col" style="text-transform: capitalize">Reject Request Reason</th>
                            <th scope="col" style="text-transform: capitalize">Reject Request Date</th>
                            <th scope="col" style="text-transform: capitalize">Reject Approved</th>
                            <th scope="col" style="text-transform: capitalize">Reject Approved Reason</th>
                            <th scope="col" style="text-transform: capitalize">Reject Date</th>
                        </tr>
                    </thead>
                </table>
            </div>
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
            , autoWidth: false
            , ajax: {
                url: "{{route('group_loan.collection_details_report')}}"
                , data: function(d) {
                    d.branch_id = $('#search_branch_id').val();
                    d.facility_code = $('#facility_code_search').val();
                    d.nic = $('#nic_code_search').val();
                    d.center = $('#search_center_id').val();
                    d.to = $('#to').val();
                    d.fdo = $('#search_fdo_id').val();
                    d.status = $('#search_status').val();
                }
            }
            , columns: [{
                    data: 'id'
                    , name: 'id'
                }
                , {
                    data: 'facility.customer.branch.name'
                    , name: 'facility.customer.branch.name'
                }
                , {
                    data: 'facility.facility_code'
                    , name: 'facility.facility_code'
                , }
                , {
                    data: 'facility.customer.code'
                    , name: 'facility.customer.code'
                }
                , {
                    data: 'facility.customer.nic'
                    , name: 'facility.customer.nic'
                }
                , {
                    data: 'facility.customer.name_with_initial'
                    , name: 'facility.customer.name_with_initial'
                }
                , {
                    data: 'facility.products.product_name'
                    , name: 'facility.products.product_name'
                }
                , {
                    data: 'user.name'
                    , name: 'user.name'
                }
                , {
                    data: 'status'
                    , name: 'status'
                }
                , {
                    data: 'amount'
                    , name: 'amount'
                }
                , {
                    data: 'remarks'
                    , name: 'remarks'
                }, {
                    data: 'reject_request.name'
                    , name: 'reject_request.name'
                }
                , {
                    data: 'reject_request_reason'
                    , name: 'reject_request_reason'
                }
                , {
                    data: 'request_date'
                    , name: 'request_date'
                }
                , {
                    data: 'request_approved_user.name'
                    , name: 'request_approved_user.name'
                }
                , {
                    data: 'request_approved_comment'
                    , name: 'request_approved_comment'
                }
                , {
                    data: 'approved_date'
                    , name: 'approved_date'
                },


            ]
        , });
        $("#search").on("click", function() {
            table.draw();
        });
    });

    $(document).on('change', '#search_branch_id', function() {
        let branch_id = $(this).val();
        getFdos(branch_id);
        $.ajax({
            type: 'GET'
            , url: '/group_loan/get_branch_wise_centers/' + branch_id
            , data: {
                branch_id: branch_id
            }
            , dataType: 'json'
            , success: function(response) {
                var centers = $('#search_center_id');
                centers.empty();
                centers.append('<option value="all">All</option>');
                $.each(response.centers, function(index, option) {
                    centers.append('<option value="' + option.id + '">' + option
                        .center_name + '</option>');
                });
            }
            , error: function(xhr, status, error) {
                $('#facility_code').val(' ');
                console.error(error); // Example: log the error
            }
        });
    });

    function getFdos(id) {
        $.ajax({
            type: 'GET'
            , url: '/group_loan/get_branch_wise_fdos/' + id
            , data: {
                branch_id: id
            }
            , dataType: 'json'
            , success: function(response) {
                var fdo = $('#search_fdo_id');
                fdo.empty();

                if (response !== null) {
                    fdo.append('<option value="all">All</option>');
                }
                $.each(response, function(index, option) {
                    fdo.append('<option value="' + option.id + '">' + option
                        .name + ' -  [' + option.user_details.nic + ']' + '</option>');
                });
            }
            , error: function(xhr, status, error) {
                $('#facility_code').val(' ');
                console.error(error); // Example: log the error
            }
        });
    }

</script>
@endsection
