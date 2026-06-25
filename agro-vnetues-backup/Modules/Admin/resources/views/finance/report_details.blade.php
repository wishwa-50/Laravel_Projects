@extends('layouts.master')
@section('title')
    @lang('translation.reportdetails')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.admin')
        @endslot
        @slot('li_2')
            Finance
        @endslot
        @slot('title')
            @lang('translation.reportdetails')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="reportDetailsModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Report Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.report_details.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Report Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="report_name" name="report_name"
                                        placeholder="Report Name">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Report Category <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="report_category" name="report_category"
                                        placeholder="Report Category">
                                </div>
                            </div>
                            <div class="col-md-6" id="category_div">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Categories <span
                                        class="text-danger">*</span> :</label>
                                    <select class="form-control js-select2" name="category_id[]" id="category_id" multiple>
                                        @foreach($glCategories as $category)
                                        <option value="{{$category->id}}">{{$category->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6" id="gl_div">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">GL Accounts <span
                                        class="text-danger">*</span> :</label>
                                    <select class="form-control js-select2" name="gl_id[]" id="gl_id" multiple>
                                        @foreach($glAccounts as $account)
                                        <option value="{{$account->id}}">{{$account->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="Button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Report Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{-- @can('admin-finance-report_details-create')
                        <div class="hstack gap-2 mb-4 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" id="addButton">Add New Report Details </button>
                        </div>
                    @endcan --}}
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Finance Report Name</th>
                                <th scope="col">Function Name</th>
                                <th scope="col">Created At</th>
                                <th scope="col">Updated At</th>
                                <th scope="col" style="width: 250px;">Action</th>
                            </tr>
                        </thead>
                    </table>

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
                    dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ],
                    processing: true,
                    serverSide: true,
                    ajax: "{{ route('admin.report_details.index') }}",
                    columns: [{
                            data: 'id',
                            name: 'id'
                        },
                        {
                            data: 'report_name',
                            name: 'report_name'
                        },
                        {
                            data: 'report_category',
                            name: 'report_category'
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

            $(document).on('click', '#addButton', function() {
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#modalTitle').text('Create New Report Details');
                $('#reportDetailsModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
            });

            $(document).on('click', '.btn-show', function() {
                try {
                    var data = $(this).data('data');
                    $('#modalTitle').text('Show Report Details');
                    $('.modal-footer').hide();
                    if (data.report_type == 'CashFlow') {
                        $('#category_div').hide();
                        $('#gl_div').show();
                    } else {
                        $('#category_div').show();
                        $('#gl_div').hide();
                    }
                    $('#report_name').val(data.report_name);
                    $('#report_category').val(data.report_category);
                    let categoryIds = data.details.map(item => item.category_id);
                    $('#category_id').val(categoryIds).select2();
                    let glIds = data.details.map(item => item.gl_id);
                    $('#gl_id').val(glIds).select2();
                    $('#reportDetailsModal').modal('show');
                    $('#reportDetailsModal').on('shown.bs.modal', function() {
                        $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                    });
                } catch (error) {
                    console.error('Error parsing JSON:', error);
                }
            });
            $(document).on('click', '.btn-edit', function() {
                try {
                    $('#modalTitle').text('Edit Report Details');
                    $('#submitForm')[0].reset();
                    $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                    $('#submitForm').find('.invalid-feedback').remove();
                    $('.save-button').addClass('btn-success').text('Update');
                    $('.modal-footer').show();
                    var data = $(this).data('data');
                    // Set the method to 'PUT' and include the method override input
                    $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                    $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                    $('#submitForm').attr('action', '{{ route('admin.report_details.update', '') }}/' + data.id);
                    if (data.report_type == 'CashFlow') {
                        $('#category_div').hide();
                        $('#gl_div').show();
                    } else {
                        $('#category_div').show();
                        $('#gl_div').hide();
                    }
                    $('#report_name').val(data.report_name);
                    $('#report_category').val(data.report_category);
                    let categoryIds = data.details.map(item => item.category_id);
                    $('#category_id').val(categoryIds).select2();
                    let glIds = data.details.map(item => item.gl_id);
                    $('#gl_id').val(glIds).select2();
                    $('#reportDetailsModal').modal('show');
                    $('#reportDetailsModal').on('shown.bs.modal', function() {
                        $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                    });
                } catch (error) {
                    console.error('Error parsing JSON:', error);
                }
            });
        </script>
    @endsection
