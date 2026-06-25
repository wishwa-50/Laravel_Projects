@extends('layouts.master')
@section('title')
    Centers
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Micro Loan
        @endslot
        @slot('li_2')
            Operation
        @endslot
        @slot('title')
            Centers
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade " data-bs-backdrop="static" id="addCenterModel" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCenterTitle">Add Center</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('group_loan.centers.store') }}">
                        @csrf
                        <div class="row">
                            <input type="hidden" name="" id="changedForm" value="add">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Branch : <span
                                            class="text-danger">*</span></label>
                                    <select name="branch_id" id="branchId" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        @foreach ($branches as $key => $branch)
                                            <option value="{{ $branch->id }}"
                                                @if (!auth()->user()->hasRole('super_admin') && auth()->user()->branch_id == $branch->id) selected @endif>{{ $branch->name }}
                                                - {{ $branch->code }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Village : <span
                                            class="text-danger">*</span></label>
                                    <select name="village_id" id="villageId" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        {{-- @foreach ($villages as $key => $village)
                                            <option value="{{ $village->id }}">{{ $village->village_name }}
                                    - {{ $village->village_code }} </option>
                                    @endforeach --}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="center_code" class="col-form-label">Center Code : <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="center_code" id="center_code" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="center_name" class="col-form-label">Center Name : <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="center_name" id="center_name">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Leader Name : <span
                                            class="text-danger">*</span></label>
                                    <select name="leader_id" id="leaderId" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        {{-- @foreach ($customers as $key => $customer)
                                            <option value="{{ $customer->id }}">{{ $customer->name_with_initial }} </option>
                                    @endforeach --}}
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="contact_no" class="col-form-label">Leader Contact No :
                                        <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="contact_no" id="contact_no">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">FDO : <span
                                            class="text-danger">*</span></label>
                                    <select name="fdo_id" id="fdo" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        {{-- @foreach ($cros as $key => $cro)
                                            <option value="{{ $cro->id }}">{{ $cro->name }} </option>
                                    @endforeach --}}
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Center Day : <span
                                            class="text-danger">*</span></label>
                                    <select name="center_day" id="centerDay" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        <option value="monday" class="text-capitalize"> Monday</option>
                                        <option value="tuesday" class="text-capitalize"> Tuesday</option>
                                        <option value="wednesday" class="text-capitalize"> Wednesday</option>
                                        <option value="thursday" class="text-capitalize"> Thursday</option>
                                        <option value="friday" class="text-capitalize"> Friday</option>
                                        <option value="saturday" class="text-capitalize"> Saturday</option>
                                        <option value="sunday" class="text-capitalize"> Sunday</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Center Time : <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" data-provider="timepickr"
                                        data-time-inline="Your Default Time" name="center_time" id="center_time">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="lan" class="col-form-label">Latitude : <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="lan" id="lan">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="long" class="col-form-label">Longitude : <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="long" id="long">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Centers</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('micro_loan-operation-centers-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" id="addCenter">Add Centers
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col" style="text-transform: capitalize">Branch</th>
                                <th scope="col" style="text-transform: capitalize">Center ID</th>
                                <th scope="col" style="text-transform: capitalize">Village</th>
                                <th scope="col" style="text-transform: capitalize">FDO</th>
                                <th scope="col" style="text-transform: capitalize">Center Name</th>
                                <th scope="col" style="text-transform: capitalize">Leader Name</th>
                                <th scope="col" style="text-transform: capitalize">Leader Contact No.</th>
                                <th scope="col" style="text-transform: capitalize">Center Day</th>
                                <th scope="col" style="text-transform: capitalize">Center Time</th>
                                <th scope="col" style="text-transform: capitalize">Center Created Date</th>
                                <th scope="col" style="text-transform: capitalize">Latitude</th>
                                <th scope="col" style="text-transform: capitalize">Longitude</th>
                                <th scope="col" style="text-transform: capitalize">Created At</th>
                                <th scope="col" style="text-transform: capitalize">Updated At</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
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
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('group_loan.centers.index') }}",
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'branch',
                    name: 'branch'
                }, {
                    data: 'center_code',
                    name: 'center_code'
                }, {
                    data: 'village',
                    name: 'village'
                }, {
                    data: 'fdo',
                    name: 'fdo'
                }, {
                    data: 'center_name',
                    name: 'center_name'
                }, {
                    data: 'leader',
                    name: 'leader'
                }, {
                    data: 'contact_no',
                    name: 'contact_no'
                }, {
                    data: 'center_day',
                    name: 'center_day'
                }, {
                    data: 'center_time',
                    name: 'center_time'
                }, {
                    data: 'created_date',
                    name: 'created_date'
                }, {
                    data: 'lan',
                    name: 'lan'
                }, {
                    data: 'long',
                    name: 'long'
                }, {
                    data: 'created_at',
                    name: 'created_at',
                    render: function(data) {
                        return date_format(data);
                    }
                }, {
                    data: 'updated_at',
                    name: 'updated_at',
                    render: function(data) {
                        return date_format(data);
                    }
                }, {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }, ],
            });

            var leaderMobileNumbers = {};

            $('#branchId').change(function(e) {
                e.preventDefault();
                var id = $(this).val();
                var changeForm = $('#changedForm').val()

                leaderMobileNumbers = {};
                $('#contact_no').val('');

                getBranchWiseCenterCode(id);
                $.ajax({
                    url: "{{ route('group_loan.get_village', '') }}/" + id,
                    method: 'get',
                    dataType: 'json',
                    data: {
                        'changeForm': changeForm
                    },
                    success: function(result) {
                        console.log(result.leaders);

                        $('#villageId').empty();
                        $("#villageId ").append($("<option />").text("@lang('translation.choose')"));
                        $.each(result.villages, function(key, village) {
                            $("#villageId").append($("<option />")
                                .val(village.id)
                                .text(village.village_code + " - " + village
                                    .village_name));
                        });
                        $('#fdo').empty();
                        $("#fdo ").append($("<option />").text("@lang('translation.choose')"));
                        $.each(result.fdos, function(key, fdo) {
                            $("#fdo").append($("<option />")
                                .val(fdo.id)
                                .text(fdo.user_details.nic + " - " + fdo.name));
                        });
                        $('#leaderId').empty();
                        $("#leaderId ").append($("<option />").text("@lang('translation.choose')"));
                        $.each(result.leaders, function(key, leader) {
                            $("#leaderId").append($("<option />")
                                .val(leader.id)
                                .text(leader.nic + " - " + leader.name_with_initial)
                            );
                            leaderMobileNumbers[leader.id] = leader.mobile_no;
                        });
                    },
                    error: function(result) {
                        console.log('error', result);
                    }
                });
            });

            $('#leaderId').change(function() {
                var selectedLeaderId = $(this).val();

                // Check if a leader is selected and a mobile number exists for them
                if (selectedLeaderId && leaderMobileNumbers[selectedLeaderId]) {
                    // Set the contact_no input field value from the global object
                    $('#contact_no').val(leaderMobileNumbers[selectedLeaderId]);
                } else {
                    // Clear the contact_no field if no leader is selected or number is not available
                    $('#contact_no').val('');
                }
            });

            $(document).on('click', '.btnEdit', function() {

                $('#changedForm').val('edit');
                $('#addCenterModel').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled',
                        false);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();

                try {
                    var data = $(this).data('data');
                    $('#submitForm').attr('action', '{{ route('group_loan.centers.update','') }}/' + data.id);
                    $('#submitForm').append('@method('put')');
                    $('#branchId').val(data.branch_id).trigger('change');

                    $('#center_name').val(data.center_name);
                    $('#contact_no').val(data.contact_no);
                    setTimeout(function() {
                        $('#fdo').val(data.fdo_id).trigger('change');
                        $('#villageId').val(data.village_id).trigger('change');
                        $('#centerDay').val(data.center_day).trigger('change');
                        $('#center_time').val(data.center_time).trigger('change');
                        $('#leaderId').val(data.leader_id).trigger('change');
                    }, 400);
                    var time = data.center_time.split(':')
                    $('.flatpickr-hour').val(time[0]);
                    $('.flatpickr-minute').val(time[1]);
                    $('#lan').val(data.lan);
                    $('#long').val(data.long);
                    setTimeout(function() {
                        $('#center_code').val('');
                        $('#center_code').val(data.center_code);
                    }, 1000);

                } catch (error) {
                    console.error('Error parsing JSON:', error);
                }
                $('#addCenterModel').modal('show');
                $('#addCenterTitle').text('Update Center');
                $('.save-button').addClass('btn-success').text('Update');
                $('.modal-footer').show();
            });

            $(document).on('click', '.btnView', function() {
                $('#changedForm').val('view');
                $('#addCenterModel').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled',
                        true);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#addCenterModel').modal('show');
                $('#addCenterTitle').text('Show Center');
                $('.modal-footer').hide();
                try {
                    var data = $(this).data('data');
                    $('#branchId').val(data.branch.id).trigger('change');
                    $('#villageId').val(data.village.id).trigger('change');
                    $('#center_name').val(data.center_name);
                    $('#contact_no').val(data.contact_no);
                    setTimeout(function() {
                        $('#fdo').val(data.fdo_id).trigger('change');
                        $('#villageId').val(data.village.id).trigger('change');
                        $('#leaderId').val(data.leader_id).trigger('change');
                        $('#centerDay').val(data.center_day).trigger('change');
                        $('#center_time').val(data.center_time).trigger('change');
                    }, 500);
                    var time = data.center_time.split(':')
                    $('.flatpickr-hour').val(time[0]);
                    $('.flatpickr-minute').val(time[1]);
                    $('#lan').val(data.lan);
                    $('#long').val(data.long);
                    setTimeout(function() {
                        $('#center_code').val('');
                        $('#center_code').val(data.center_code);
                    }, 1000);
                } catch (error) {
                    console.error('Error parsing JSON:', error);
                }
            });

            $(document).on('click', '.add-new', function() {
                $('#branchId').trigger('change');

                $('#changedForm').val('add');
                $('#addCenterModel').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled',
                        false);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#submitForm').attr('action', '{{ route('group_loan.centers.store') }}');
                $('#submitForm').append('@method('post')');
                $('.modal-footer').show();
                $('#addCenterTitle').text('Add New Center');
                $('.save-button').removeClass('btn-success');
                $('#addCenterModel').modal('show');
            });
        });

        function getBranchWiseCenterCode(id, val) {
            $('#center_code').val('');
            $.ajax({
                url: "{{ route('group_loan.center_code') }}",
                method: 'GET',
                dataType: 'json',
                data: {
                    branch_id: id
                },
                success: function(data) {
                    $('#center_code').val(data.code);
                },
                error: function(res) {
                    $('#center_code').val('');
                }
            });
        }
    </script>
@endsection
