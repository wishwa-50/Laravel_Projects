@extends('layouts.master')
@section('title')
    Supplier Detail
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Supplier Detail
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="supplierDetailModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="supplierDetailTitle">Create Supplier Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('leasing.leasing_supplier_details.store') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="col-form-label"> Supplier Name <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="name" id="name"
                                        placeholder="Supplier Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="registration_no" class="col-form-label">ID / Registration No: <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="registration_no" id="registration_no"
                                        placeholder="Registration No">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address" class="col-form-label">Address <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="address" id="address"
                                        placeholder="Address">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="occupation_id" class="col-form-label">Occupation:</label>
                                    <select name="occupation_id" id="occupation_id" class="form-control js-select2">
                                        <option value="">Choose Or Search</option>
                                        @foreach ($occupations as $occupation)
                                            <option value="{{ $occupation->id }}">{{ $occupation->occupation ?? '-' }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="income" class="col-form-label">Income :</label>
                                    <input type="number" class="form-control" name="income" id="income"
                                        placeholder="Income" value="0">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="cheque_name" class="col-form-label">Name In Cheque :</label>
                                    <select name="cheque_name" id="cheque_name" class="form-control js-select2">
                                        <option value="">Choose Or Search</option>
                                        <option value="name_only">Name Only</option>
                                        <option value="name_with_id">Name With ID / Registration No</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-1">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" id="submitFormBtn" class="btn btn-primary save-button">Add</button>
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
                    <h4 class="card-title mb-0 flex-grow-1" id="">Supplier Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('leasing-application-supplier_details-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary btn-add">Add Supplier Details
                            </button>
                        </div>
                    @endcan
                    <div class="table_responsive mt-5">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col" style="text-transform: capitalize">name</th>
                                    <th scope="col" style="text-transform: capitalize">registration no</th>
                                    <th scope="col" style="text-transform: capitalize">address</th>
                                    <th scope="col" style="text-transform: capitalize">Occupation</th>
                                    <th scope="col" style="text-transform: capitalize">income</th>
                                    <th scope="col" style="text-transform: capitalize">cheque name</th>
                                    <th scope="col" style="text-transform: capitalize">created by</th>
                                    <th scope="col">Action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script>
        $('.js-select2').select2();
    </script>
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "",
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'name',
                    name: 'name'
                }, {
                    data: 'registration_no',
                    name: 'registration_no'
                }, {
                    data: 'address',
                    name: 'address'
                }, {
                    data: 'occupation.occupation',
                    name: 'occupation.occupation',
                    defaultContent: '-'
                }, {
                    data: 'income',
                    name: 'income',
                    render: function(data, type, row) {
                        return parseFloat(data).toLocaleString('en-US', {
                            minimumFractionDigits: 2,
                            maximumFractionDigits: 2
                        });
                    }
                }, {
                    data: 'cheque_name',
                    name: 'cheque_name'
                }, {
                    data: 'created_by_user.name',
                    name: 'created_by_user.name'
                }, {
                    data: 'action',
                    name: 'action'
                }, ],

            });
        });


        $(document).on('click', '.btn-show', function() {
            try {
                $('#supplierDetailModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#supplierDetailTitle').text('Show Supplier Details');
                $('#supplierDetailModal').modal('show');
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('#name').val(data.name);
                $('#registration_no').val(data.registration_no);
                $('#address').val(data.address);
                $('#occupation_id').val(data.occupation_id).trigger('change');
                $('#income').val(data.income);
                $('#cheque_name').val(data.cheque_name).trigger('change');
                // $('#type_id').val(data.type_id).trigger('change');
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        //edit
        $(document).on('click', '.btn-edit', function() {
            try {
                $('#supplierDetailModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#supplierDetailTitle').text('Update Supplier Details');
                var data = $(this).data('data');
                $('#submitForm').attr('action', '{{ route('leasing.leasing_supplier_details.update', '') }}/' + data
                    .id);
                $('#submitForm').append('@method('put')');
                $('#supplierDetailModal').modal('show');
                $('.save-button').addClass('btn-success').text('Update');
                $('.modal-footer').show();
                $('#name').val(data.name);
                $('#registration_no').val(data.registration_no);
                $('#address').val(data.address);
                $('#occupation_id').val(data.occupation_id).trigger('change');
                $('#income').val(data.income);
                $('#cheque_name').val(data.cheque_name).trigger('change');
                // $('#model_id').val(data.model_id).trigger('change');

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });


        $(document).on('click', '.btn-add', function() {
            try {
                $('#supplierDetailModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#supplierDetailTitle').text('Create Supplier Details');
                $('#vehicle_document_upload_holder').show();
                $('#vehicle_document_view_holder').hide();
                $('.modal-footer').show();
                var data = $(this).data('data');
                {{-- $('#submitForm').attr('action', '{{ route('leasing.leasing_supplier_details.create') }}'); --}}
                {{-- $('#submitForm').append('@method("POST")'); --}}
                $('#supplierDetailModal').modal('show');
            } catch (error) {
                console.error('Error processing province change:', error);
            }
        });
    </script>
@endsection
