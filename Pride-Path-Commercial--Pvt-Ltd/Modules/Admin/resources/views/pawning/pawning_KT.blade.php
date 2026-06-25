@extends('layouts.master')
@section('title')
    Pawning KTs
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Admin
        @endslot
        @slot('li_2')
            Pawning
        @endslot
        @slot('title')
            Pawning KTs
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New KT</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.pawning_kts.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Pawning Type <span
                                            class="text-danger">*</span> :</label>
                                    <select class="form-control js-select2" id="pawning_type_id" name="pawning_type_id">
                                        <option value="">Chose</option>
                                        @foreach ($types as $item)
                                            <option value="{{ $item->id }}">{{ $item->pawning_type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="code" class="col-form-label">Code <span class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" id="code" name="code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="col-form-label">Name <span class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" id="name" name="name">
                                </div>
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
                    <h4 class="card-title mb-0 flex-grow-1">Pawing KTs</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-pawning-pawning_kts-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add New KT</button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Type</th>
                                <th scope="col">Code</th>
                                <th scope="col">Name</th>
                                <th scope="col" style="width: 250px;">Action</th>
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
                ajax: "{{ route('admin.pawning_kts.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'pawning_type.pawning_type',
                        name: 'pawning_type.pawning_type'
                    },

                    {
                        data: 'code',
                        name: 'code'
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

            });
        });
        $(document).on('click', '.add-new', function(e) {
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
            });
            $('#modalTitle').text('Create Pawing KTs');
        });
        $(document).on('click', '.btn-show', function() {
            try {
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                $('.modal-footer').hide();
                var data = $(this).data('data');

                $('#modalTitle').text('View Pawing KTs');
                $('#pawning_type_id').val(data.pawning_type_id).trigger('change');
                $('#code').val(data.code);
                $('#name').val(data.name);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        $(document).on('click', '.btn-edit', function() {
            try {
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('.modal-footer').show();
                var data = $(this).data('data');
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#modalTitle').text('Update Pawing KTs');
                $('.save-button').text('Update').addClass('btn btn-success');
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('admin.pawning_kts.update', '') }}/' + data.id);
                $('#pawning_type_id').val(data.pawning_type_id).trigger('change');
                $('#code').val(data.code);
                $('#name').val(data.name);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
    </script>
@endsection
