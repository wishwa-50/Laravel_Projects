@extends('layouts.master')
@section('title')
Cashier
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
Cashier
@endslot
@endcomponent
<!-- Varying modal content -->
<div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Add Cashier</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitForm" method="POST" action="{{ route('admin.cashier.store') }}">
                    @csrf

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="inputState" class="form-label">Branch<span class="text-danger"> *</span></label>
                            <select class="form-control js-select2" name="branch_id" id="branch_id">
                                <option value="">Select Branch</option>
                                @foreach($branches as $branch)
                                <option value="{{$branch->id}}">{{$branch->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="inputState" class="form-label">Name<span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Name">
                        </div>
                        <div class="col-md-6 form-group mt-2">
                            <label for="inputState" class="form-label">Users<span class="text-danger"> *</span></label>
                            <select class="form-control js-select2" name="user_id[]" id="user_id" multiple>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="inputState" class="col-form-label">Gl Account</label>
                                <select class="form-control js-select2" name="gl_id" id="gl_id">
                                    <option value="">Choose</option>
                                    @foreach($gls as $key=>$gl)
                                        <option value="{{$gl->id}}">{{$gl->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="button" id="submitFormBtn" class="btn btn-primary save-button">Save</button>
                <div class="spinner-border text-primary" role="status" style="display: none"></div>
            </div>
            </form>
        </div>
    </div>
</div>
</div>

<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Cahsier</h4>
            </div><!-- end card header -->
            <div class="card-body">
                @can('admin-common-cashiers-create')
                <div class="hstack gap-2 mb-2 flex-wrap">
                    <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Cashier</button>
                </div>
                @endcan
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">#</th>
                            <th style="text-transform: capitalize">Code</th>
                            <th style="text-transform: capitalize">Name</th>
                            <th style="text-transform: capitalize">Branch Name</th>
                            <th style="text-transform: capitalize">Created By</th>
                            <th style="text-transform: capitalize">Action</th>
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
            processing: true
            , serverSide: true
            , dom: '<"top"lBf>rt<"bottom"ip><"clear">'
            , buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
            , ajax: ""
            , columns: [{
                    data: 'id'
                    , name: 'id'
                }
                , {
                    data: 'code'
                    , name: 'code'
                }
                , {
                    data: 'name'
                    , name: 'name'
                }
                , {
                    data: 'branch.name'
                    , name: 'branch.name'
                }
                , {
                    data: 'user.name'
                    , name: 'user.name'
                }
                , {
                    data: 'action'
                    , name: 'action'
                }
            , ]
        , });
    });

    $(document).on('click', '.btnEdit', function() {
        $('#submitForm')[0].reset();
        $('#submitForm').find('.is-invalid').removeClass('is-invalid');
        $('#submitForm').find('.invalid-feedback').remove();
        $('#modalTitle').text('Update Cashier Details');
        $('.save-button').addClass('btn-success').text('Update');
        $('#varyingcontentModal').modal('show');
        $('.modal-footer').show();
        // Get the data from the button
        var data = $(this).data('data');
        // Set the action URL for update
        $('#submitForm').attr('action', '{{ route('admin.cashier.update','') }}/' + data.id);

        // Ensure _method is added correctly (avoid duplicating)
        if ($('#submitForm input[name="_method"]').length === 0) {
            $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
        }

        // Fill the form fields with data
        $('#name').val(data.name);
        $('#branch_id').val(data.branch_id).trigger('change'); // Ensure select2 updates correctly
        $('#gl_id').val(data.gl_id).select2();

        let userIds = data.users.map(user => user.user_id); // Extract user IDs

        console.log('jfghvg',userIds);

        // Ensure Select2 is properly refreshed
        setTimeout(function() {
            $('#user_id').val(userIds).trigger('change');
        }, 800);
    });
    $(document).on('change', '#branch_id', function() {
        let id = $(this).val();
        $('#user_id').empty();
        $.ajax({
            url: '/admin/common/cashier/getCashierByBranch/' + id
            , method: 'get'
            , dataType: 'json'
            , success: function(result) {
                $("#user_id ").append($("<option />").text("@lang('translation.choose')"));
                $.each(result.users, function(key, val) {
                    $("#user_id").append($("<option />").val(val.id).text(val.name));
                });
            }
            , error: function(result) {
                console.log('error', result);
            }
        });
    });

    $(document).on('click', '.btnView', function() {

        $('#varyingcontentModal').modal('show');
        $('.modal-footer').hide();
        $('#modalTitle').text('Cashier Details');
        // Get the data from the button
        var data = $(this).data('data');
        // Set the action URL for update
        // Fill the form fields with data
        $('#name').val(data.name);
        $('#branch_id').val(data.branch_id).trigger('change'); // Ensure select2 updates correctly
        $('#gl_id').val(data.gl_id).select2();

        let userIds = data.users.map(user => user.user_id); // Extract user IDs

        // Ensure Select2 is properly refreshed
        setTimeout(function() {
            $('#user_id').val(userIds).trigger('change');
        }, 800);
    });
</script>

@endsection
