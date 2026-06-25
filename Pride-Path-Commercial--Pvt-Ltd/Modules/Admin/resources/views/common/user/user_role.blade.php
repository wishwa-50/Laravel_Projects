@extends('layouts.master')
@section('title')
    User Roles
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
            User Roles
        @endslot
    @endcomponent
    <div class="modal fade" data-bs-backdrop="static" id="addRoles" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-fullscreen ">
            <div class="modal-content ">
                <div class="modal-header  m-5">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create New User Role</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body  m-5">
                    <form id="submitForm" method="POST" action="{{route('admin.common.user_roles.store')}}">
                        @csrf
                        <input type="hidden" name="_method" id="form_method" value="POST">
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group input-group mb-3">
                                    <label for="province" class="input-group-text">user role<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control @error('user_role') is-invalid @enderror"
                                           name="user_role" value="{{ old('user_role') }}" id="user_role"
                                           placeholder="Enter User Role Name">
                                    @error('user_role')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- uuuuuuuuuuuuuuuuuuuuu --}}
                        <div class="row">
                            @foreach($permissions as $main=>$permission)
                              <div class="col-6">
                                  <div class="card ribbon-box border shadow-none mb-4 mt-5">
                                    <div class="card-body text-muted">
                                        <a href="#index_{{$main}}" data-bs-toggle="collapse" aria-expanded="false"
                                           role="button"
                                           class="ribbon ribbon-shape ribbon-primary text-capitalize left"><span>{{str_replace('_',' ',$main)}}</span></a>
                                        <div id="index_{{$main}}"
                                             class="ribbon-content mt-5 text-muted collapse menu-dropdown">
                                            @foreach($permission as $key=>$permit)
                                               <div class="col-10">
                                                 <div class="card ribbon-box border shadow-none mb-4 parent">
                                                    <div class="card-body">
                                                        <a href="#parent_{{$key}}" data-bs-toggle="collapse"
                                                           aria-expanded="false"
                                                           role="button"
                                                           class="ribbon ribbon-success ribbon-shape accordion-collapse collapse text-capitalize">{{str_replace('_',' ',$key)}}</a>
                                                        <h5 class="fs-14 text-end text-capitalize">
                                                            <input
                                                                class="parent-checkbox"
                                                                type="checkbox"
                                                                name="parent[]"> check all in {{str_replace('_',' ',$key)}} section
                                                        </h5>
                                                        <div id="parent_{{$key}}"
                                                             class="ribbon-content text-muted mt-4 collapse menu-dropdown">
                                                            <div class="row accordion-body">
                                                                @foreach($permit as $index=>$parent)
                                                                    <div
                                                                        class="col-xxl-10 col-xl-10 col-lg-10 text-capitalize mb-3 mt-2">
                                                                        <div
                                                                            class="card ribbon-box border shadow-none mb-lg-0 text-capitalize">
                                                                            <div class="card-body">
                                                                                <div
                                                                                    class="ribbon ribbon-info round-shape">{{str_replace('_',' ',$index)}}</div>
                                                                                <div
                                                                                    class="ribbon-content mt-4 text-muted child">
                                                                                    @foreach($parent as $i=>$val)
                                                                                        <div>
                                                                                            <input
                                                                                                class="child-checkbox"
                                                                                                type="checkbox"
                                                                                                name="permissions[]"
                                                                                                id="permission_{{$val['id']}}"
                                                                                                value="{{$val['id']}}"> {{str_replace('_',' ',$val['name'])}}
                                                                                        </div>
                                                                                    @endforeach
                                                                                </div>
                                                                            </div>
                                                                        </div>
                                                                    </div>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                               </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                              </div>
                            @endforeach
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="btnSave">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">User Roles</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-common-user_roles-create')
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#addRoles" data-bs-whatever="@mdo">Add New User Role
                        </button>
                    </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th class="text-capitalize">#</th>
                            <th class="text-capitalize">user role</th>
                            <th class="text-capitalize">Created At</th>
                            <th class="text-capitalize">Updated At</th>
                            <th class="text-capitalize">@lang('translation.action')</th>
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
                ajax: "{{ route('admin.common.user_roles.index')}}",
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'name', name: 'name',
                        render: function (data, type, row) {
                            // Capitalize and remove underscores from the name
                            return data.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
                        }},
                    {data: 'created_at', name: 'created_at',render: function(data) {return date_format(data);}},
                    {data: 'updated_at', name: 'updated_at',render: function(data) {return date_format(data);}},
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
    {{-- <script>
        $(document).ready(function () {
            // Event delegation to handle dynamically added checkboxes
            $(document).on('change', '.parent-checkbox', function () {
                // Find all child checkboxes within the same parent
                var $childrenCheckboxes = $(this).closest('.parent').find('.child-checkbox');

                // Set child checkboxes state based on parent checkbox state
                $childrenCheckboxes.prop('checked', this.checked);
            });

            // Event delegation for child checkboxes (optional)
            $(document).on('change', '.child-checkbox', function () {
                // Check if all child checkboxes are checked, then check parent checkbox
                var $parentCheckbox = $(this).closest('.parent').find('.parent-checkbox');
                var $childCheckboxes = $(this).closest('.parent').find('.child-checkbox');

                // Update parent checkbox state based on child checkboxes state
                $parentCheckbox.prop('checked', $childCheckboxes.length === $childCheckboxes.filter(':checked').length);
            });
        });

        $(document).on('click', '.btnEdit', function (e) {
            e.preventDefault();
            try {
                var data = $(this).data('data');

                $('#submitForm').attr('action', '{{ route('admin.common.user_roles.update', '') }}/' + data.id);
                $('#submitForm').append('@method("put")');
                $('#addRoles').modal('show');
                $('.modal-title').text('Update User Role');
                $('#user_role').val(data.name);
                $('.menu-dropdown').addClass('show')
                $('#btnSave').show().removeClass('btn-primary').addClass('btn-success').text('Update');
                $.each(data.permissions, function (k, v) {
                    console.log('->', v);
                    $('#permission_' + v.id).prop('checked', true);
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
            $('.modal-footer').show();
        });
    </script> --}}
    <script>
$(document).ready(function() {

    // Parent ↔ child checkbox syncing
    $(document).on('change', '.parent-checkbox', function() {
        $(this).closest('.parent').find('.child-checkbox').prop('checked', this.checked);
    });

    $(document).on('change', '.child-checkbox', function() {
        var $parent = $(this).closest('.parent').find('.parent-checkbox');
        var $children = $(this).closest('.parent').find('.child-checkbox');
        $parent.prop('checked', $children.length === $children.filter(':checked').length);
    });

    // ------------------------------
    // Add New User Role
    // ------------------------------
    $(document).on('click', '[data-bs-target="#addRoles"]', function() {
        $('#submitForm').attr('action', '{{ route('admin.common.user_roles.store') }}');
        $('#form_method').val('POST'); // reset to POST
        $('#user_role').val('');
        $('.child-checkbox, .parent-checkbox').prop('checked', false);
        $('.modal-title').text('Create New User Role');
        $('#btnSave').removeClass('btn-success').addClass('btn-primary').text('Save');
    });

    // ------------------------------
    // Edit User Role
    // ------------------------------
    $(document).on('click', '.btnEdit', function(e) {
        e.preventDefault();
        try {
            var data = $(this).data('data');

            // Switch form action & method to PUT
            $('#submitForm').attr('action', '{{ route('admin.common.user_roles.update', '') }}/' + data.id);
            $('#form_method').val('PUT');

            // Open modal
            $('#addRoles').modal('show');
            $('.modal-title').text('Update User Role');

            // Fill form
            $('#user_role').val(data.name);
            $('.child-checkbox, .parent-checkbox').prop('checked', false);
            $('.menu-dropdown').addClass('show');

            // Set button
            $('#btnSave').show().removeClass('btn-primary').addClass('btn-success').text('Update');

            // Check permissions
            $.each(data.permissions, function(k, v) {
                $('#permission_' + v.id).prop('checked', true).trigger('change');
                console.log('->', v);
            });

        } catch (error) {
            console.error('Error parsing JSON:', error);
        }
        $('.modal-footer').show();
    });

});
</script>

@endsection
