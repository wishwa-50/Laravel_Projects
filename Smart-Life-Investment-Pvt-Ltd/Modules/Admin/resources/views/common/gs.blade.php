@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    Grama Niladhari Division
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
           GND
        @endslot
    @endcomponent
    <div class="modal fade  createModel"  id="cityModel" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modelTitle">Create New GSD</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{route('admin.common.gs.store')}}">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="province">@lang('translation.province') <span
                                    class="text-danger">*</span></label>
                            <select class="form-select js-select2" id="province" name="province_id">
                                <option value="">Choose</option>
                                @foreach($provinces as $province)
                                    <option value="{{$province->id}}"  @if(!auth()->user()->hasRole('super_admin')) selected readonly @endif>{{ $province->province }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="district">@lang('translation.district') <span
                                    class="text-danger">*</span></label>
                            <select class="form-select js-select2" id="district" name="district_id">
                                <option value="">Choose</option>
                                @foreach($districts as $district)
                                    <option value="{{$district->id}}"  @if(!auth()->user()->hasRole('super_admin')) selected readonly @endif>{{ $district->district_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="district">DSD<span
                                    class="text-danger">*</span></label>
                            <select class="form-select js-select2" id="city" name="city_id">
                                <option value="">Choose</option>
                                @foreach($cities as $city)
                                    <option value="{{$city->id}}"  @if(!auth()->user()->hasRole('super_admin')) selected readonly @endif>{{ $city->city_name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="city_name">GND Name
                                <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control"
                                   name="gnd_name" id="gnd_name"
                                   placeholder="GND Name">
                        </div>
                        <div class="form-group mb-3">
                            <label for="city_code">GND Code
                                <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control "
                                   name="gnd_code" id="gnd_code"
                                   placeholder="GND Code">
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
                    <h4 class="card-title mb-0 flex-grow-1">Grama Niladhari Division</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-common-gnd-create')
                    <div class="hstack gap-2 mb-4 flex-wrap">
                        <button type="button" class="btn btn-primary add-new" id="addButton">Add New GND
                        </button>
                    </div>
                    @endcan
                    <div class="table-responsive">
                        <table id="buttons-datatables" class="display table table-bordered data-table">
                            <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>@lang('translation.province')</th>
                                <th>@lang('translation.district')</th>
                                <th>DSD Name</th>
                                <th>GND Name</th>
                                <th>GND Code</th>
                                <th>Created At</th>
                                <th>Update At</th>
                                <th>@lang('translation.action')</th>
                            </tr>
                            </thead>
                            <tbody></tbody>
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
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.common.gs.index')}}",
                columns: [
                    {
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
                        data: 'dsd.city_name',
                        name: 'dsd.city_name'
                    },
                    {
                        data: 'gnd_name',
                        name: 'gnd_name'
                    },
                    {
                        data: 'gnd_code',
                        name: 'gnd_code'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at',
                        render: function(data) {return date_format(data);}
                    },
                    {
                        data: 'updated_at',
                        name: 'updated_at',
                        render: function(data) {return date_format(data);}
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
        $('#province').change(function (e) {
            e.preventDefault();
            var id = $(this).val();
            $('.js-select2').select2();
            $.ajax({
                url: '/admin/common/districts/getDistrictsByProvince/' + id,
                method: 'get',
                dataType: 'json',
                success: function (result) {
                    $('#district').empty();
                    $("#district ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result, function (key, val) {
                        $("#district").append($("<option />").val(val.id).text(val.district_name));
                    });
                },
                error: function (result) {
                    console.log('error', result);
                }
            });
        });

        $(document).on('click', '#addButton', function (e) {
            $('#submitForm')[0].reset();
            $('.modal-title').text('Create New GND');
        });

        $('#district').change(function (e) {
            e.preventDefault();
            var id = $(this).val();

            $.ajax({
                url: '/admin/common/cities/getCitiesByDistrict/' + id,
                method: 'get',
                dataType: 'json',
                success: function (result) {
                    console.log(result);
                    $('#city').empty();
                    $("#city ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result, function (key, val) {
                        $("#city").append($("<option />").val(val.id).text(val.city_name));
                    });
                    $('#city').trigger('change');
                },
                error: function (result) {
                    console.log('error', result);
                }
            });
        });

        $(document).on('change', '#province', function (e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                url: '/admin/common/villages/getVillagesByCities/' + id,
                method: 'get',
                dataType: 'json',
                success: function (result) {
                    $('#district').empty();
                    $("#district ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result, function (key, val) {
                        $("#district").append($("<option />").val(val.id).text(val.district_name));
                    });
                },
                error: function (result) {
                    console.log('error', result);
                }
            });
        });
        $(document).on('click', '.btnEdit', function (e) {
            e.preventDefault();
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#modelTitle').text('Edit GND')
            $('#saveBtn').addClass('btn-success');
            $('#saveBtn').text('Update');
            try {
                var data = $(this).data('data');
                console.log(data.city_id);
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('admin.common.gs.update', '') }}/' + data.id);

                setTimeout(function (){
                    $('#province').val(data.province_id).trigger('change');
                },500);
                setTimeout(function (){
                    $('#district').val(data.district_id).trigger('change');
                },1000);
                setTimeout(function (){
                    $('#city').val(data.city_id).trigger('change');
                },1500);
                $('#gnd_name').val(data.gnd_name);
                $('#gnd_code').val(data.gnd_code);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
            $('#cityModel').modal('show');
            $('.modal-footer').show();
        });

    </script>
@endsection
