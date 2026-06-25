@extends('layouts.master')
@section('title') @lang('translation.animation') @endsection
@section('css')
    <link href="{{ URL::asset('build/libs/aos/aos.css') }}" rel="stylesheet">
@endsection
@section('content')

    @component('components.breadcrumb')
        @slot('li_1') @lang('translation.admin') @endslot
        @slot('title') @lang('translation.routes') @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create New Route</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form id="submitForm" method="POST" action="{{ route('admin.routes.store') }}">
                    <div class="modal-body">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text"
                                           class="col-form-label">@lang('translation.starting_city') <span
                                            class="text-danger">*</span></label>
                                    <select name="starting_city" id="starting_city" class="form-control">
                                        <option value="">@lang('translation.choose')</option>
                                        @foreach($cities as $city)
                                            <option value="{{$city->id}}">{{$city->city_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text"
                                           class="col-form-label">@lang('translation.ending_city') <span
                                            class="text-danger">*</span></label>
                                    <select name="ending_city" id="ending_city" class="form-control">
                                        <option value="">@lang('translation.choose')</option>
                                        @foreach($cities as $city)
                                            <option value="{{$city->id}}">{{$city->city_name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Routes</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{--                    @can('create-role')--}}
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add New Route
                        </button>
                    </div>
                    {{--                    @endcan--}}
                    <table id="dataTable" class="table table-striped table-bordered data-table">
                        <thead class="table-light" >
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Starting City</th>
                            <th scope="col">Ending City</th>
                            <th scope="col" style="width: 250px;">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($routes as $key=>$route)
                            <tr>
                                <th scope="col">{{$key+1}}</th>
                                <th scope="col">{{$route->start_city->city_name}}</th>
                                <th scope="col">{{$route->end_city->city_name}}</th>
                                <th scope="col" style="width: 250px;">
                                    <button class="btn btn-warning btnEdit" id="btnEdit"
                                            data-id="{{ $route->id }}">
                                        <i class="bx bx-edit-alt"></i></button>
                                </th>
                            </tr>
                        @endforeach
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
    <script>
        $('#city_id').change(function (e) {
            e.preventDefault();
            var id = $(this).val();

            $.ajax({
                url: '/admin/villages/getVillagesByCities/' + id,
                method: 'get',
                dataType: 'json',
                success: function (result) {
                    console.log(result);
                    $('#village_id').empty();
                    $("#village_id ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result, function (key, val) {
                        $("#village_id").append($("<option />").val(val.id).text(val.village_name));
                    });
                },
                error: function (result) {
                    console.log('error', result);
                }
            });
        });

        $('#district_id').change(function (e) {
            e.preventDefault();
            var id = $(this).val();

            $.ajax({
                url: '/admin/cities/getCitiesByDistrict/' + id,
                method: 'get',
                dataType: 'json',
                success: function (result) {
                    console.log(result);
                    $('#city_id').empty();
                    $("#city_id ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result, function (key, val) {
                        $("#city_id").append($("<option />").val(val.id).text(val.city_name));
                    });
                },
                error: function (result) {
                    console.log('error', result);
                }
            });
        });

        $('#province_id').change(function (e) {
            e.preventDefault();
            var id = $(this).val();

            $.ajax({
                url: '/admin/districts/getDistrictsByProvince/' + id,
                method: 'get',
                dataType: 'json',
                success: function (result) {
                    console.log(result);
                    $('#district_id').empty();
                    $("#district_id ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result, function (key, val) {
                        $("#district_id").append($("<option />").val(val.id).text(val.district_name));
                    });
                },
                error: function (result) {
                    console.log('error', result);
                }
            });
        });
    </script>
@endsection
