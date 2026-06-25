@extends('layouts.master')
@section('title')
    @lang('translation.bank')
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
            @lang('translation.bank')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="bankModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Bank</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.bank.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bank Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="bank_code" name="bank_code"
                                        placeholder="Bank Code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bank Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="bank_name" name="bank_name"
                                        placeholder="Bank Name">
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
                    <h4 class="card-title mb-0 flex-grow-1">Bank</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-finance-bank-create')
                        <div class="hstack gap-2 mb-4 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" id="addButton">Add New Bank
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Bank Code</th>
                                <th scope="col">Bank Name</th>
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
                    ajax: "{{ route('admin.bank.index') }}",
                    columns: [{
                            data: 'id',
                            name: 'id'
                        },
                        {
                            data: 'bank_code',
                            name: 'bank_code'
                        },
                        {
                            data: 'bank_name',
                            name: 'bank_name'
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
                $('#modalTitle').text('Create New Bank');
                $('#bankModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
            });

            $(document).on('click', '.btn-show', function() {
                try {
                    var data = $(this).data('data');
                    $('#modalTitle').text('Show Bank');
                    $('.modal-footer').hide();
                    $('#bank_code').val(data.bank_code);
                    $('#bank_name').val(data.bank_name);
                    $('#bankModal').modal('show');
                    $('#bankModal').on('shown.bs.modal', function() {
                        $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                    });
                } catch (error) {
                    console.error('Error parsing JSON:', error);
                }
            });
            $(document).on('click', '.btn-edit', function() {
                try {
                    $('#modalTitle').text('Edit Bank');
                    $('#submitForm')[0].reset();
                    $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                    $('#submitForm').find('.invalid-feedback').remove();
                    $('.save-button').addClass('btn-success').text('Update');
                    $('.modal-footer').show();
                    var data = $(this).data('data');
                    // Set the method to 'PUT' and include the method override input
                    $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                    $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                    $('#submitForm').attr('action', '{{ route('admin.bank.update', '') }}/' + data.id);
                    $('#bank_code').val(data.bank_code);
                    $('#bank_name').val(data.bank_name);
                    $('#bankModal').modal('show');
                    $('#bankModal').on('shown.bs.modal', function() {
                        $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                    });
                } catch (error) {
                    console.error('Error parsing JSON:', error);
                }
            });
        </script>
    @endsection
