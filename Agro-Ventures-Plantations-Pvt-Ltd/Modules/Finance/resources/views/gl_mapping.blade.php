@extends('layouts.master')
@section('title')
    @lang('translation.glmappings')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('li_2')
            Finance
        @endslot
        @slot('title')
            @lang('translation.glmappings')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="glMappingsModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New GL Mapping</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.finance_gl_mapping.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Module <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="module" name="module"
                                        placeholder="Module" readonly>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Type <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="type" name="type"
                                        placeholder="Type" readonly>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Main Categories <span
                                        class="text-danger">*</span> :</label>
                                    <select class="form-control js-select2" name="main_category_ids[]" id="main_category_ids" multiple>
                                        @foreach($glMainCategories as $category)
                                        <option value="{{$category->id}}">{{$category->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Sub Categories <span
                                        class="text-danger">*</span> :</label>
                                    <select class="form-control js-select2" name="sub_category_ids[]" id="sub_category_ids" multiple>
                                        @foreach($glSubCategories as $category)
                                        <option value="{{$category->id}}">{{$category->name}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Categories <span
                                        class="text-danger">*</span> :</label>
                                    <select class="form-control js-select2" name="category_ids[]" id="category_ids" multiple>
                                        @foreach($glCategories as $category)
                                        <option value="{{$category->id}}">{{$category->name}}</option>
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
                    <h4 class="card-title mb-0 flex-grow-1">GL Mapping</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{-- @can('finance-finance-gl_mapping-create')
                        <div class="hstack gap-2 mb-4 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" id="addButton">Add New GL Mapping </button>
                        </div>
                    @endcan --}}
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Module</th>
                                <th scope="col">Type</th>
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
                    ajax: "{{ route('finance.finance_gl_mapping.index') }}",
                    columns: [{
                            data: 'id',
                            name: 'id'
                        },
                        {
                            data: 'module',
                            name: 'module'
                        },
                        {
                            data: 'type',
                            name: 'type'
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
                $('#modalTitle').text('Create New GL Mapping');
                $('#glMappingsModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
            });

            $(document).on('click', '.btn-show', function() {
                try {
                    var data = $(this).data('data');
                    $('#modalTitle').text('Show GL Mapping');
                    $('.modal-footer').hide();
                    $('#module').val(data.module);
                    $('#type').val(data.type);
                    $('#main_category_ids').val(data.main_category_ids).select2();
                    $('#sub_category_ids').val(data.sub_category_ids).select2();
                    $('#category_ids').val(data.category_ids).select2();
                    $('#glMappingsModal').modal('show');
                    $('#glMappingsModal').on('shown.bs.modal', function() {
                        $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                    });
                } catch (error) {
                    console.error('Error parsing JSON:', error);
                }
            });
            $(document).on('click', '.btn-edit', function() {
                try {
                    $('#modalTitle').text('Edit GL Mapping');
                    $('#submitForm')[0].reset();
                    $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                    $('#submitForm').find('.invalid-feedback').remove();
                    $('.save-button').addClass('btn-success').text('Update');
                    $('.modal-footer').show();
                    var data = $(this).data('data');
                    // Set the method to 'PUT' and include the method override input
                    $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                    $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                    $('#submitForm').attr('action', '{{ route('finance.finance_gl_mapping.update', '') }}/' + data.id);
                    $('#module').val(data.module);
                    $('#type').val(data.type);
                    $('#main_category_ids').val(data.main_category_ids).select2();
                    $('#sub_category_ids').val(data.sub_category_ids).select2();
                    $('#category_ids').val(data.category_ids).select2();
                    $('#glMappingsModal').modal('show');
                    $('#glMappingsModal').on('shown.bs.modal', function() {
                        $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                    });
                } catch (error) {
                    console.error('Error parsing JSON:', error);
                }
            });

            $(document).on('change', '#main_category_ids', function() {
                var selectedMainCategory = $(this).val();
                var subCategorySelect = $('#sub_category_ids');
                var categorySelect = $('#category_ids');
                subCategorySelect.empty();
                categorySelect.empty();
                if (selectedMainCategory) {
                    $.ajax({
                        url: "{{ route('finance.finance_gl_mapping.get_sub_categories') }}",
                        type: 'GET',
                        data: {
                            main_category_ids: selectedMainCategory
                        },
                        success: function(response) {
                            $.each(response.data, function(key, value) {
                                subCategorySelect.append('<option value=' + value.id + '>' + value.name +
                                    '</option>');
                            });
                            subCategorySelect.select2();
                        }
                    });
                }
            });

            $(document).on('change', '#sub_category_ids', function() {
                var selectedSubCategory = $(this).val();
                var categorySelect = $('#category_ids');
                categorySelect.empty();
                if (selectedSubCategory) {
                    $.ajax({
                        url: "{{ route('finance.finance_gl_mapping.get_categories') }}",
                        type: 'GET',
                        data: {
                            sub_category_ids: selectedSubCategory
                        },
                        success: function(response) {
                            $.each(response.data, function(key, value) {
                                categorySelect.append('<option value=' + value.id + '>' + value.name +
                                    '</option>');
                            });
                            categorySelect.select2();
                        }
                    });
                }
            });
        </script>
    @endsection
