@extends('layouts.master')
@section('title')
    District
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
            District
        @endslot
    @endcomponent
    <div class="modal fade  createModel"  id="districtModel" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true" data-bs-backdrop="static" >
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modelTitle">Create New District</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{route('admin.common.district.store')}}">
                        @csrf
                        <div class="from-group mb-3">
                            <div class="form-group">
                                <label for="province" class="col-form-label">Province:
                                    <span
                                        class="text-danger">*</span></label>
                                <select name="province_id" id="province" class="js-select2">
                                    <option value="">Choose</option>
                                    @foreach($provinces as $province)
                                        <option value="{{$province->id}}">{{ $province->province }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="form-group mb-3">
                            <label for="district">@lang('translation.district') <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control"
                                   name="district_name" id="district"
                                   placeholder="@lang('translation.enter_district')">
                        </div>
                        <div class="form-group mb-3">
                            <label for="district">@lang('translation.district_code')
                                <span
                                    class="text-danger">*</span></label>
                            <input type="text" class="form-control"
                                   name="district_code" id="district_code"
                                   placeholder="@lang('translation.enter_district_code')">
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
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">@lang('translation.district')</h5>
                </div>
                <div class="card-body">
                    @can('admin-common-district-create')
                    <div class="hstack gap-2 mb-4 flex-wrap">
                        <button type="button" class="btn btn-primary add-new" id="addButton">Add New District
                        </button>
                    </div>
                    @endcan

                    <table id="buttons-datatables" class="display table table-bordered data-table" style="width:100%">
                        <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>@lang('translation.province')</th>
                            <th>@lang('translation.district')</th>
                            <th>@lang('translation.district_code')</th>
                            <th>Created At</th>
                            <th>Updated At</th>
{{--                            <th>@lang('translation.action')</th>--}}
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>
        {{--        @endcan--}}
    </div>
@endsection
@section('script')

    <script src="{{ URL::asset('build/js/pages/select2.init.js') }}"></script>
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
                ajax: "{{ route('admin.common.district.index')}}",
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'province.province', name: 'province.province'},
                    {data: 'district_name', name: 'district_name'},
                    {data: 'district_code', name: 'district_code'},
                    {data: 'created_at', name: 'created_at',render: function(data) {return date_format(data);}},
                    {data: 'updated_at', name: 'updated_at',render: function(data) {return date_format(data);}},
                    // {
                    //     data: 'action',
                    //     name: 'action',
                    //     orderable: false,
                    //     searchable: false
                    // },
                ],

            });
        });

        $(document).on('click', '#addButton', function (e) {
            $('#submitForm')[0].reset();
            $('.modal-title').text('Create New District');
        });

        $(document).on('click', '.btnEdit', function (e) {
            e.preventDefault();
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#modelTitle').text('Edit District')
            $('#saveBtn').addClass('btn-success');
            $('#saveBtn').text('Update');
            try {
                var data = $(this).data('data');
                console.log(data.province_id);
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('admin.common.district.update', '') }}/' + data.id);
                $('#province').val(data.province_id).trigger('change');
                $('#district').val(data.district_name);
                $('#district_code').val(data.district_code);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }

            $('#districtModel').modal('show')
            $('.modal-footer').show();
        });
    </script>
@endsection
