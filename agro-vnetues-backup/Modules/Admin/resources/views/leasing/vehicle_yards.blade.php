@extends('layouts.master')
<style>
    .form-check-left {
        position: relative;
        bottom: 23px;
        left: 150px;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Yards
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Admin
        @endslot
        @slot('li_2')
            Leasing
        @endslot
        @slot('title')
            Yards
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Yard</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.vehicle_yards.store') }}">
                        @csrf
                        <div class="row">

                            <div class="form-group col-md-6">
                                <label for="province">@lang('translation.province') <span class="text-danger">*</span></label>
                                <select class="form-select js-select2" id="province" name="province_id">
                                    <option value="">Choose</option>
                                    @foreach ($provinces as $province)
                                        <option value="{{ $province->id }}"
                                            @if (!auth()->user()->hasRole('super_admin')) selected readonly @endif>
                                            {{ $province->province }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="district">@lang('translation.district') <span class="text-danger">*</span></label>
                                <select class="form-select js-select2" id="district" name="district_id">
                                    <option value="">Choose</option>
                                    {{--                                    @foreach ($districts as $district) --}}
                                    {{--                                        <option value="{{$district->id}}"  @if (!auth()->user()->hasRole('super_admin')) selected readonly @endif>{{ $district->district_name }}</option> --}}
                                    {{--                                    @endforeach --}}
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="district">DSD<span class="text-danger">*</span></label>
                                <select class="form-select js-select2" id="city" name="city_id">
                                    <option value="">Choose</option>
                                    {{--                                    @foreach ($cities as $city) --}}
                                    {{--                                        <option value="{{$city->id}}"  @if (!auth()->user()->hasRole('super_admin')) selected readonly @endif>{{ $city->city_name }}</option> --}}
                                    {{--                                    @endforeach --}}
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="province">Officer:<span class="text-danger">*</span></label>
                                <select class="form-select js-select2" id="user" name="user_id">
                                    <option value="">Choose</option>
                                    @foreach ($users as $user)
                                        <option value="{{ $user->id }}">{{ $user->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="message-text" class="col-form-label">Yard Name <span
                                        class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" id="name" name="name"
                                    placeholder="Yard Name">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="message-text" class="col-form-label">Mobile No. <span
                                        class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" id="mobile_no" name="mobile_no" maxlength="15"
                                    placeholder="Mobile Number">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="message-text" class="col-form-label">Address <span class="text-danger">*</span>
                                    :</label>
                                <textarea name="address" class="form-control" id="address" placeholder="Address"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" id="submitFormBtn" class="btn btn-primary save-button">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Yards</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{--                    @can('admin-leasing-vehicle_valuation_company-create') --}}
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                            data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add New Yard
                        </button>
                    </div>
                    {{--                    @endcan --}}
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Yard Name</th>
                                <th scope="col">Officer</th>
                                <th scope="col">Province</th>
                                <th scope="col">District</th>
                                <th scope="col">City</th>
                                <th scope="col">Address</th>
                                <th scope="col">Mobile No</th>
                                <th scope="col">Action</th>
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
                processing: true,
                serverSide: true,
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                ajax: "{{ route('admin.vehicle_yards.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'officer.name',
                        name: 'officer.name'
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
                        data: 'address',
                        name: 'address'
                    },
                    {
                        data: 'mobile_no',
                        name: 'mobile_no'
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
        $(document).on('click', '.add-new', function(e) {
            $('#modalTitle').text('Create New Vehicle Yard');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
            });
        });
        $(document).on('click', '.btn-show', function() {
            try {
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                var data = $(this).data('data');
                $('#modalTitle').text('View Vehicle Yard');
                $('.modal-footer').hide();
                setTimeout(function() {
                    $('#province').val(data.province_id).trigger('change');
                }, 250);
                setTimeout(function() {
                    $('#district').val(data.district_id).trigger('change');
                }, 500);
                setTimeout(function() {
                    $('#city').val(data.city_id).trigger('change');
                    $('#user').val(data.user_id).trigger('change');

                }, 750);
                $('#name').val(data.name);
                $('#mobile_no').val(data.mobile_no);
                $('#address').val(data.address);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-edit', function() {
            try {
                $('.modal-footer').show();
                var data = $(this).data('data');
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#modalTitle').text('Update Vehicle Yard');
                $('.save-button').text('Update').addClass('btn btn-success');
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('admin.vehicle_yards.update', '') }}/' + data.id);
                setTimeout(function() {
                    $('#province').val(data.province_id).trigger('change');
                }, 250);
                setTimeout(function() {
                    $('#district').val(data.district_id).trigger('change');
                }, 500);
                setTimeout(function() {
                    $('#city').val(data.city_id).trigger('change');
                    $('#user').val(data.user_id).trigger('change');

                }, 750);
                $('#name').val(data.name);
                $('#mobile_no').val(data.mobile_no);
                $('#address').val(data.address);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });


        $('#province').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            $('.js-select2').select2();
            $.ajax({
                url: '/admin/common/districts/getDistrictsByProvince/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    $('#district').empty();
                    $("#district ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result, function(key, val) {
                        $("#district").append($("<option />").val(val.id).text(val
                            .district_name));
                    });
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });
        $('#district').change(function(e) {
            e.preventDefault();
            var id = $(this).val();

            $.ajax({
                url: '/admin/common/cities/getCitiesByDistrict/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#city').empty();
                    $("#city ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result, function(key, val) {
                        $("#city").append($("<option />").val(val.id).text(val.city_name));
                    });
                    $('#city').trigger('change');
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });
    </script>
@endsection
