@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.mainCategory')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.mainCategory')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal custom-modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
        aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Main Category</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.main_category.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Type <span
                                            class="text-danger">*</span></label>
                                    <select name="main_category_type" id="main_category_type"
                                        class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($types as $key => $type)
                                            <option value="{{ $type->id }}">{{ $type->code }}
                                                - {{ $type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Main Category Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="main_category_name"
                                        name="main_category_name" maxlength="150">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.mainCategory')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{-- @can('finance-finance-main_category-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Main Category
                            </button>
                        </div>
                    @endcan --}}
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Type</th>
                                <th scope="col">Main Category Name</th>
                                <th scope="col" style="width: 200px;">Action</th>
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
                ajax: "{{ route('finance.main_category.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'main_category_type.name',
                        name: 'name'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
                drawCallback: function(settings) {
                    var api = this.api();
                    // Check if the DataTable has any rows
                    if (api.rows().count() === 0) {
                        $('.data-table tbody td').empty();

                        // If there are no rows, create and append the no result message
                        var noResultMessage = $(
                            '<div class="py-4 mt-4 text-center" id="noresult"></div>');
                        noResultMessage.append(
                            '<lord-icon src="https://cdn.lordicon.com/msoeawqm.json" trigger="loop" colors="primary:#405189,secondary:#0ab39c" style="width:72px;height:72px"></lord-icon>'
                        );
                        noResultMessage.append('<h5 class="mt-4">Sorry! No Result Found</h5>');
                        $('.data-table tbody td').append(noResultMessage);
                    }
                }

            });
        });

        $(document).on('click', '.add-new', function(e) {
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.main_category.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', true);
                });
                $('#main_category_type').val(data.main_category_type_id).trigger('change');
                $('#main_category_name').val(data.name);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        $(document).on('click', '.btn-edit', function() {

            try {
                $('.modal-footer').show();
                var data = $(this).data('data');
                console.log(data);
                $('#submitForm').attr('action', '{{ route('finance.main_category.update', '') }}/' + data.id);
                $('#submitForm').append('@method('put')');
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                $('#main_category_type').val(data.main_category_type_id).trigger('change');
                $('#main_category_name').val(data.name);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
    </script>
@endsection
