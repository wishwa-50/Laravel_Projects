@extends('layouts.master')
@section('title')
    Province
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
            Province
        @endslot
    @endcomponent
    <div class="modal fade  createModel"  id="provinceModel" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true" data-bs-backdrop="static">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create New Province</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{route('admin.common.province.store')}}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="province">@lang('translation.province') <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control"
                                           name="province" id="province"
                                           placeholder="@lang('translation.enter_province')">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-2">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal" aria-label="Close">
                                Close
                            </button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Province</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        @can('admin-common-province-create')
                        <button type="button" class="btn btn-primary add-new" id="addButton">Add New Province
                        </button>
                        @endcan
                    </div>
                    <table class="display table table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>@lang('translation.province')</th>
                            <th>Created At</th>
                            <th>Updated At</th>
{{--                            <th>@lang('translation.action')</th>--}}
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
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.common.province.index')}}",
                columns: [
                    {data: 'id', name: 'id'},
                    {
                        data: 'province', name: 'province',
                        render: function (data, type, row) {
                            // Convert each word to title case and remove underscores from the name
                            return data.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1).toLowerCase()).join(' ');
                        }
                    },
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
    </script>
    <script>
        $(document).on('click', '#addButton', function (e) {
            $('#submitForm')[0].reset();
            $('.modal-title').text('Create New Province');
        });

        $(document).on('click', '.btnEdit', function (e) {
            e.preventDefault();
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#saveBtn').addClass('btn-success');
            $('#saveBtn').text('Update');
            try {
                var data = $(this).data('data');
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('admin.common.province.update', '') }}/' + data.id);
                $('#province').val(data.province);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
            $('#provinceModel').modal('show');
            $('.modal-footer').show();
        });
    </script>
@endsection
