@extends('layouts.master')
@section('title')
    Village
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
            Village
        @endslot
    @endcomponent
    <div class="modal fade  createModel" id="villageModel" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
        aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modelTitle">Create New village</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.common.villages.store') }}">
                        @csrf
                        <div class="mb-3 form-group">
                            <label for="province">@lang('translation.province')</label>
                            <select class="js-select2 province" id="province" name="province_id">
                                <option value="">@lang('translation.choose')</option>
                                @foreach ($provinces as $province)
                                    <option value="{{ $province->id }}">{{ $province->province }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 form-group">
                            <label for="district">@lang('translation.district') <span class="text-danger">*</span></label>
                            <select class="js-select2" id="district" name="district_id">
                                <option value="">@lang('translation.choose')</option>
                                @foreach ($districts as $district)
                                    <option value="{{ $district->id }}">
                                        {{ $district->district_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 form-group">
                            <label for="city_id">DSD<span class="text-danger">*</span></label>
                            <select class="form-select js-select2" id="city_id" name="city_id">
                                <option value="">@lang('translation.choose')</option>
                                @foreach ($cities as $city)
                                    <option value="{{ $city->id }}">{{ $city->city_name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 form-group">
                            <label for="branch_id">@lang('translation.branch')
                                <span class="text-danger">*</span></label>
                            <select class="form-control js-select2" id="branch_id" name="branch_id">
                                <option value="">@lang('translation.choose')</option>
                                @foreach ($branches as $item)
                                    <option value="{{ $item->id }}">{{ $item->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3 form-group">
                            <label for="village_name">@lang('translation.village_name')
                                <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="village_name" id="village_name"
                                placeholder="@lang('translation.enter_village')">
                        </div>
                        <div class="mb-3 form-group ">
                            <label for="village_code">@lang('translation.village_code')
                                <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" name="village_code" id="village_code"
                                placeholder="Village Code">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Village</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-common-village-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" id="addButton">Add New Village
                            </button>
                        </div>
                    @endcan
                    <table class="display table table-bordered data-table" style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>@lang('translation.province')</th>
                                <th>@lang('translation.district')</th>
                                <th scope="col">DSD</th>
                                <th scope="col">Branch</th>
                                <th>@lang('translation.village')</th>
                                <th>@lang('translation.village_code')</th>
                                <th>Created At</th>
                                <th>Updated At</th>
                                <th>@lang('translation.action')</th>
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
    <script src="{{ URL::asset('build/libs/aos/aos.js') }}"></script>
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/animation-aos.init.js') }}"></script>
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
                ajax: "{{ route('admin.common.villages.index') }}",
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
                        data: 'branch.name',
                        name: 'branch.name'
                    },
                    {
                        data: 'village_name',
                        name: 'village_name'
                    },
                    {
                        data: 'village_code',
                        name: 'village_code'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        render: function(data) {
                            return date_format(data);
                        }

                    },
                    {
                        data: 'updated_at',
                        name: 'updated_at',
                        render: function(data) {
                            return date_format(data);
                        }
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
    </script>

    <script>
        $(document).ready(function() {
            // Initialize select2 on the dropdowns
            $('.js-select2').select2();

            function getBranch(districtId) {
                $.ajax({
                    url: "{{ route('admin.common.getBranches', '') }}/" + districtId,
                    method: 'get',
                    dataType: 'json',
                    success: function(result) {
                        console.log(result);
                        $('#branch_id').empty().append($('<option>').text("@lang('translation.choose')"));
                        $.each(result.data, function(key, val) {
                            $('#branch_id').append($('<option>').val(val.id).text(val.name));
                        });
                        $('#branch_id').trigger('change'); // Notify select2 of changes
                    },
                    error: function(result) {
                        console.log('error', result);
                    }
                });
            }


            // Handle district change event
            $('#district').change(function(e) {
                e.preventDefault();
                var id = $(this).val();
                $.ajax({
                    url: '/admin/common/cities/getCitiesByDistrict/' + id,
                    method: 'get',
                    dataType: 'json',
                    success: function(result) {
                        console.log(result);
                        $('#city_id').empty().append($('<option>').text("@lang('translation.choose')"));
                        $.each(result, function(key, val) {
                            $('#city_id').append($('<option>').val(val.id).text(val
                                .city_name));
                        });
                        $('#city_id').trigger('change');
                        getBranch(id);
                    },
                    error: function(result) {
                        console.log('error', result);
                    }
                });
            });

            // Handle province change event
            $('#province').change(function(e) {
                e.preventDefault();
                var id = $(this).val();
                $.ajax({
                    url: '/admin/common/districts/getDistrictsByProvince/' + id,
                    method: 'get',
                    dataType: 'json',
                    success: function(result) {
                        console.log(result);
                        $('#district').empty().append($('<option>').text("@lang('translation.choose')"));
                        $.each(result, function(key, val) {
                            $('#district').append($('<option>').val(val.id).text(val
                                .district_name));
                        });
                        $('#district').trigger('change'); // Notify select2 of changes
                    },
                    error: function(result) {
                        console.log('error', result);
                    }
                });
            });

            // Handle edit button click
            $(document).on('click', '.btnEdit', function(e) {
                e.preventDefault();
                var id = $(this).data('id');

                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#modelTitle').text('Edit Village');
                $('#saveBtn').addClass('btn-success').text('Update');
                $('#submitForm').attr('action', "{{ route('admin.common.villages.update', '') }}/" + id);
                $('#submitForm').append('<input type="hidden" name="_method" value="put">');

                $.ajax({
                    url: '/admin/common/villages/' + id + '/edit',
                    method: 'get',
                    dataType: 'json',
                    success: function(res) {
                        $('#province').val(res.province_id).trigger('change');
                        setTimeout(function() {
                            $('#district').val(res.district_id).trigger('change');
                        }, 500);
                        setTimeout(function() {
                            $('#city_id').val(res.city_id).trigger('change');
                        }, 1000);

                        setTimeout(function() {
                            $('#branch_id').val(res.branch_id).trigger('change');
                        }, 1000);

                        $('#village_name').val(res.village_name);
                        $('#village_code').val(res.village_code);
                    },
                    error: function(res) {
                        console.log(res);
                    }
                });

                $('#villageModel').modal('show');
            });
        });
    </script>
@endsection
