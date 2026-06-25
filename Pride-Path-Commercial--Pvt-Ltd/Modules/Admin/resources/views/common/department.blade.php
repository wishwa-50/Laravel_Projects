@extends('layouts.master')
@section('title')
    Department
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
            Department
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel"  data-bs-backdrop="static" id="departmentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.departments.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Code <span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="code" name="code" placeholder="Code">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Department <span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="name" name="name" placeholder="Department">
                                    <input type="hidden" class="form-control" id="company_id" name="company_id" value="2">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary" id="saveBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Department</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-common-department-create')
                    <div class="hstack gap-2 mb-2 flex-wrap mb-4">
                        <button type="button" class="btn btn-primary add-new" id="addButton">Add New Department
                        </button>
                    </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Code</th>
                            <th scope="col">Name</th>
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
                ajax: "{{ route('admin.departments.index')}}",
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'code', name: 'code'},
                    {data: 'name', name: 'name'},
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

        $(document).on('click', '#addButton', function (e) {
            $('#submitForm')[0].reset();
            $('#code').prop('disabled', false);
            $('.modal-title').text('Create New Department');
        });

        $(document).on('click', '.btnEdit', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('.modal-title').addClass('modelTitle');
            $('.modelTitle').text('Edit  Department');
            $('#saveBtn').addClass('btn-success').text('Update');
            $('#submitForm').attr('action', "{{route('admin.departments.update', '')}}/" + id);
            $('#submitForm').append('<input type="hidden" name="_method" value="put">');

            $.ajax({
                url: '/admin/common/departments/' + id + '/edit',
                method: 'get',
                dataType: 'json',
                success: function (res) {
                    $('#name').val(res.name);
                    // $('#code').prop('disabled', true);
                    $('#code').val(res.code);
                },
                error: function (res) {
                    console.log(res);
                }
            });

            $('#departmentModal').modal('show');
        });
    </script>
@endsection
