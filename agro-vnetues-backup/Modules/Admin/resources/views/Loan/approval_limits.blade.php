@extends('layouts.master')
@section('title')
    Approval Limitations
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Admin
        @endslot
        @slot('li_2')
            Loan
        @endslot
        @slot('title')
            Approval Limitations
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel"  data-bs-backdrop="static" id="periodModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Approval Limit</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.loan_approval_limit.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Role <span class="text-danger">*</span> :</label>
                                    <select class="form-control js-select2" id="role_id" name="role_id">
                                        <option value="">Choose</option>
                                        @foreach($roles as  $role)
                                            <option value="{{$role->id}}">{{$role->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Approve Limit <span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="approve_limit" name="approve_limit" placeholder="Approve Limit">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary  save-button" id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Approval Limitations</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-loan-approval_limitation-create')
                    <div class="hstack gap-2 mb-2 flex-wrap mb-4">
                        <button type="button" class="btn btn-primary add-new" id="addButton">Add New Approval Limit
                        </button>
                    </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Role</th>
                            <th scope="col">Approve Limit</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Updated At</th>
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
                ajax: "{{ route('admin.loan_approval_limit.index')}}",
                columns: [{
                    data: 'id',
                    name: 'id'
                },
                    {
                        data: 'role.name',
                        name: 'role.name',
                        render: function (data, type, row) {
                            // Capitalize and remove underscores from the name
                            return data.split('_').map(word => word.charAt(0).toUpperCase() + word.slice(1)).join(' ');
                        }
                    },
                    {   data: 'approve_limit',
                        name: 'approve_limit',
                        // "render": function(data) {return number_format(data);}
                    },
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

        $(document).ready(function() {
            // Initialize the select2 plugin if needed
            $('.js-select2').select2();

            // Listen for changes to the #type select element
            $('#type').on('change', function() {
                var type = $(this).val();

                if (type === 'daily') {
                    // Disable the option with value "micro"
                    $('#visible_product option').each(function() {
                        if ($(this).text().toLowerCase() === 'micro') {
                            $(this).prop('disabled', true);
                        }
                    });
                } else {
                    // Enable all options if the selected type is not "daily"
                    $('#visible_product option').each(function() {
                        $(this).prop('disabled', false);
                    });
                }

                // Refresh the select2 plugin to reflect changes
                $('#visible_product').trigger('change');
            });
        });


        $(document).on('click', '#addButton', function (e) {
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('.modal-title').text('Create New Loan Approval Limit');
            $('#submitForm').attr('action', "{{route('admin.loan_approval_limit.store')}}");
            $('#submitForm input[name="_method"]').remove();
            $('#visible_product').val(null).trigger('change'); // Clear Select2 value
        });

        $(document).on('click', '.btnEdit', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('.modal-title').text('Edit Loan Approval Limit');
            $('.save-button').addClass('btn-success').text('Update');
            $.ajax({
                url: '/admin/loan/loan_approval_limit/' + id + '/edit',
                method: 'get',
                dataType: 'json',
                success: function (res) {
                    $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                    $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                    $('#submitForm').attr('action', '{{ route('admin.loan_approval_limit.update', '') }}/' + res.id);

                    $('#role_id').val(res.role_id).trigger('change');
                    $('#approve_limit').val(res.approve_limit);
                    $('#periodModal').modal('show');
                },
                error: function (res) {
                    console.log('error');
                    console.log(res);
                }
            });
        });
    </script>
@endsection
