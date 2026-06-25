@extends('layouts.master')
@section('title')
    Branch
@endsection
@section('css')
    <link href="{{ URL::asset('build/libs/aos/aos.css') }}" rel="stylesheet">
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.admin')
        @endslot
        @slot('li_2')
            Common
        @endslot
        @slot('title')
            Branches
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="branchModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create New Branch</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="submitForm" method="POST" action="{{ route('admin.branches.store') }}">
                    <div class="modal-body">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">@lang('translation.province') <span
                                            class="text-danger">*</span></label>
                                    <select name="province_id" id="province_id" class="js-select2">
                                        <option value="">@lang('translation.choose')</option>
                                        @foreach ($provinces as $province)
                                            <option value="{{ $province->id }}">{{ $province->province }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">@lang('translation.district') <span
                                            class="text-danger">*</span></label>
                                    <select name="district_id" id="district_id" class="js-select2">
                                        <option value="">@lang('translation.choose')</option>
                                        @foreach ($districts as $district)
                                            <option value="{{ $district->id }}">{{ $district->district_name }}
                                                - {{ $district->district_code }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">DSD <span
                                            class="text-danger">*</span></label>
                                    <select name="city_id" id="city_id" class="js-select2">
                                        <option value="">@lang('translation.choose')</option>
                                        @foreach ($cities as $city)
                                            <option value="{{ $city->id }}">{{ $city->city_name }}
                                                - {{ $city->city_code }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Address: <span
                                            class="text-danger">*</span></label>
                                    <textarea class="form-control" id="address" name="address" placeholder="Address"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Branch Code: <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="code" name="code"
                                        placeholder="Branch Code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Branch Number: <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="branch_number" name="branch_number"
                                        placeholder="Branch Number" type="number">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name"
                                        placeholder="Branch Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Contact No: <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="contact_no" name="contact_no"
                                        placeholder="Contact No">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Branch Manager:</label>
                                    <select class="form-control js-select2" id="branch_manager_id" name="branch_manager_id">
                                        <option value="">--select--</option>
                                        @foreach ($branchManagers as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Latitude:</label>
                                    <input type="text" class="form-control" id="latitude" name="latitude"
                                        placeholder="Latitude">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Longitude:</label>
                                    <input type="text" class="form-control" id="longitude" name="longitude"
                                        placeholder="Longitude">
                                </div>
                            </div>
                            
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Petty Cash Account: </label>
                                    <select class="form-control" id="petty_cash_account" name="petty_cash_account">
                                        <option value="">--select--</option>
                                        @foreach ($gls as $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
                    </div>
                </form>

            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Branches</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @if (auth()->user()->hasRole('super_admin') || auth()->user()->hasRole('admin'))
                        @can('admin-common-branch-create')
                            <div class="hstack gap-2 mb-2 flex-wrap mb-4">
                                <button type="button" class="btn btn-primary add-new" id="addButton">Add New Branch
                                </button>
                            </div>
                        @endcan
                    @endif
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Province</th>
                                <th scope="col">District</th>
                                <th scope="col">DSD</th>
                                <th scope="col">Branch Number</th>
                                <th scope="col">Branch Name</th>
                                <th scope="col">Branch Code</th>
                                
                                <th scope="col">Manager</th>
                                <th scope="col">Contact No</th>
                                <th scope="col">Branch Address</th>
                                <th scope="col">Latitude</th>
                                <th scope="col">Longitude</th>
                                <th scope="col" style="width: 250px;">Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/aos/aos.js') }}"></script>
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/animation-aos.init.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script>
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.branches.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'province.province',
                        name: 'province.province'
                    },
                    {
                        data: 'district.district_name',
                        name: 'district.district_name'
                    },
                    {
                        data: 'city.city_name',
                        name: 'city.city_name'
                    },
                    {
                        data: 'branch_number',
                        name: 'Branch Number'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'code',
                        name: 'code'
                    },
                    
                    {
                        data: 'manager.name',
                        name: 'manager.name',
                        defaultContent: '-'
                    },
                    {
                        data: 'contact_no',
                        name: 'contact_no'
                    },
                    {
                        data: 'address',
                        name: 'address'
                    },
                    {
                        data: 'latitude',
                        name: 'latitude',
                        defaultContent: '-'
                    },
                    {
                        data: 'longitude',
                        name: 'longitude',
                        defaultContent: '-'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],

            });
        });

        $('#district_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();

            $.ajax({
                url: '/admin/common/cities/getCitiesByDistrict/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#city_id').empty();
                    $("#city_id ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result, function(key, val) {
                        $("#city_id").append($("<option />").val(val.id).text(val.city_name));
                    });
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });

        $('#province_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                url: '/admin/common/districts/getDistrictsByProvince/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#district_id').empty();
                    $("#district_id ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result, function(key, val) {
                        $("#district_id").append($("<option />").val(val.id).text(val
                            .district_name));
                    });
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });

        $(document).on('click', '.btnEdit', function(e) {
            e.preventDefault();
            var id = $(this).data('id');

            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#modelTitle').text('Edit Branch');
            $('#saveBtn').addClass('btn-success').text('Update');
            $('#submitForm').attr('action', "{{ route('admin.branches.update', '') }}/" + id);
            $('#submitForm').append('<input type="hidden" name="_method" value="put">');

            $.ajax({
                url: '/admin/common/branches/' + id + '/edit',
                method: 'get',
                dataType: 'json',
                success: function(res) {
                    setTimeout(function() {
                        $('#province_id').val(res.province_id).trigger('change');
                    }, 250);
                    $('#code').val(res.code);
                    $('#name').val(res.name);
                    $('#contact_no').val(res.contact_no);
                    setTimeout(function() {
                        $('#branch_manager_id').val(res.branch_manager_id).trigger('change');
                    }, 500);
                    $('#latitude').val(res.latitude);
                    $('#longitude').val(res.longitude);
                    $('#address').val(res.address);
                    setTimeout(function() {
                        $('#district_id').val(res.district_id).trigger('change');
                    }, 750);
                    setTimeout(function() {
                        $('#city_id').val(res.city_id).trigger('change');
                    }, 1000);
                },
                error: function(res) {
                    console.log(res);
                }
            });
            $('#branchModal').modal('show');
        });
    </script>
@endsection
