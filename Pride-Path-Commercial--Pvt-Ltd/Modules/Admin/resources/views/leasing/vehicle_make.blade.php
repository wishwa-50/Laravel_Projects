@extends('layouts.master')
@section('title')
    Vehicle Make
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Admin
        @endslot
        @slot('li_2')
            Leasing
        @endslot
        @slot('title')
            Vehicle Make
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Vehicle Make</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.vehicle_make.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="vehicle_type" class="col-form-label">Vehicle Type <span
                                            class="text-danger">*</span> :</label>
                                    <select class="js-select2" id="vehicle_type" name="vehicle_type_id">
                                        <option value="">@lang('translation.choose')</option>
                                        @foreach ($types as $type)
                                            <option value="{{ $type->id }}">{{ $type->vehicle_type }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="vehicle_make" class="col-form-label">Vehicle Make <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="vehicle_make" name="vehicle_make">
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
                    <h4 class="card-title mb-0 flex-grow-1">Vehicle Make</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-leasing-vehicle_make-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add New Vehicle Make
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Vehical Type</th>
                                <th scope="col">Vehicle Make</th>
                                <th scope="col">Date</th>
                                <th scope="col">Action</th>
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
                ajax: "{{ route('admin.vehicle_make.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'vehicle_type.vehicle_type',
                        name: 'vehicle_type.vehicle_type'
                    },
                    {
                        data: 'vehicle_make',
                        name: 'vehicle_make'
                    },
                    {
                        data: 'created_at',
                        name: 'created_at'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    }
                ],

            });
        });
        $(document).on('click', '.add-new', function(e) {
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
            });
            $('#modalTitle').text('Create Vehicle Make');
        });
        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                $('#modalTitle').text('View Vehicle Make');
                $('.modal-footer').hide();
                $("#vehicle_make").val(data.vehicle_make);
                $("#vehicle_type").val(data.vehicle_type_id).trigger('change');
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-edit', function() {
            try {
                var data = $(this).data('data');
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('.modal-footer').show();
                $('#modalTitle').text('Update Vehicle Make');
                $('.save-button').text('Update').addClass('btn btn-success');
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('admin.vehicle_make.update', '') }}/' + data.id);
                $("#vehicle_make").val(data.vehicle_make);
                $("#vehicle_type").val(data.vehicle_type_id).trigger('change');
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
    </script>
@endsection
