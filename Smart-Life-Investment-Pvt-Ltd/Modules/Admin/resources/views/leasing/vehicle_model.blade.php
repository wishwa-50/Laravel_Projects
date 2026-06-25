@extends('layouts.master')
@section('title')
    Vehicle Model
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
            Vehicle Model
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Vehicle Model</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.vehicle_model.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Vehicle Type <span
                                            class="text-danger">*</span>:</label>
                                    <select name="vehicle_type_id" id="vehicle_type_id" class="form-control js-select2">
                                        <option value=""> Search Or Choose</option>
                                        @foreach ($types ?? [] as $type)
                                            <option value="{{ $type->id }}">{{ $type->vehicle_type ?? '-' }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Make <span
                                            class="text-danger">*</span>:</label>
                                    <select name="vehicle_make_id" id="vehicle_make_id" class="form-control js-select2">
                                        <option value=""> Search Or Choose</option>
                                        @foreach ($makes ?? [] as $make)
                                            <option value="{{ $make->id }}">{{ $make->vehicle_make ?? '-' }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="vehicle_model" class="col-form-label">Vehicle Model <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="vehicle_model" name="vehicle_model">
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
                    <h4 class="card-title mb-0 flex-grow-1">Vehicle Model</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-leasing-vehicle_model-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add New Vehicle Model
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Vehicle Type</th>
                                <th scope="col">Vehicle Make</th>
                                <th scope="col">Vehicle Model</th>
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
                ajax: "{{ route('admin.vehicle_model.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'vehicle_type.vehicle_type',
                        name: 'vehicle_type.vehicle_type'
                    }, {
                        data: 'make.vehicle_make',
                        name: 'make.vehicle_make'
                    },
                    {
                        data: 'vehicle_model',
                        name: 'vehicle_model'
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
            $('#modalTitle').text('Create Vehicle Model');
        });
        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                $('#modalTitle').text('View Vehicle Model');
                $("#vehicle_make_id").val(data.vehicle_make_id).trigger('change');
                $("#vehicle_type_id").val(data.vehicle_type_id).trigger('change');
                $('.modal-footer').hide();
                $("#vehicle_model").val(data.vehicle_model);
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
                $("#vehicle_model").val(data.vehicle_model);
                $("#vehicle_type_id").val(data.vehicle_type_id).trigger('change');
                $("#vehicle_make_id").val(data.vehicle_make_id).trigger('change');
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('.modal-footer').show();
                $('#modalTitle').text('Update Vehicle Model');
                $('.save-button').text('Update').addClass('btn btn-success');
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('admin.vehicle_model.update', '') }}/' + data.id);

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('change', '#vehicle_type_id', function() {
            var id = $(this).val();
            $.ajax({
                url: "{{ route('admin.leasing.get_make', '') }}/" + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#vehicle_make_id').empty().append($('<option>').text("@lang('translation.choose')"));
                    $.each(result.data, function(key, val) {
                        $('#vehicle_make_id').append($('<option>').val(val.id).text(val
                            .vehicle_make));
                    });
                    $('#branch_id').trigger('change'); // Notify select2 of changes
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        })
    </script>
@endsection
