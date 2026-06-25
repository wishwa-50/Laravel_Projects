@extends('layouts.master')
<style>
    .form-check-left {
        position: relative;
        bottom: 23px;
        left: 150px;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Vehicle Valuation Companies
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
            Valuation Companies
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Vehicle Valuation Company</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.vehicle_valuation_companies.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="br_no" class="col-form-label">BR No. <span class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" id="br_no" name="br_no" maxlength="12">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="company_name" class="col-form-label">Company Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="company_name" name="company_name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="contact_person" class="col-form-label">Contact Person <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="contact_person" name="contact_person">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mobile_no" class="col-form-label">Mobile No. <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="mobile_no" name="mobile_no"
                                        maxlength="15">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="landline_no" class="col-form-label">Land Line No. <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="landline_no" name="landline_no"
                                        maxlength="15">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address" class="col-form-label">Address <span class="text-danger">*</span>
                                        :</label>
                                    <textarea name="address" class="form-control" id="address" cols="30" rows="10"></textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="remark" class="col-form-label">Remarks <span class="text-danger">*</span>
                                        :</label>
                                    <textarea name="remark" class="form-control" id="remark" cols="30" rows="10" maxlength="500"></textarea>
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
                    <h4 class="card-title mb-0 flex-grow-1">Valuation Companies</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-leasing-vehicle_valuation_company-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add New Vehicle Valuation
                                Company
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Company Name</th>
                                <th scope="col">Business Registration No.</th>
                                <th scope="col">Contact Person</th>
                                <th scope="col">Address</th>
                                <th scope="col">Mobile No</th>
                                <th scope="col">Landline No</th>
                                <th scope="col">Remark</th>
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
                ajax: "{{ route('admin.vehicle_valuation_companies.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'br_no',
                        name: 'br_no'
                    },
                    {
                        data: 'company_name',
                        name: 'company_name'
                    },
                    {
                        data: 'contact_person',
                        name: 'contact_person'
                    },
                    {
                        data: 'address',
                        name: 'address'
                    },
                    {
                        data: 'mobile_no',
                        name: 'mobile_no'
                    },
                    {
                        data: 'landline_no',
                        name: 'landline_no'
                    },
                    {
                        data: 'remark',
                        name: 'remark'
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
            $('#modalTitle').text('Create Vehicle Valuation Companies');
        });
        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                $('#modalTitle').text('View Vehicle Valuation Companies');
                $('.modal-footer').hide();
                $('#br_no').val(data.br_no);
                $('#company_name').val(data.company_name);
                $('#contact_person').val(data.contact_person);
                $('#mobile_no').val(data.mobile_no);
                $('#landline_no').val(data.landline_no);
                $('#address').val(data.address);
                $('#remark').val(data.remark);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-edit', function() {
            try {
                $('.modal-footer').show();
                var data = $(this).data('data');
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#modalTitle').text('Update Vehicle Valuation Companies');
                $('.save-button').text('Update').addClass('btn btn-success');
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('admin.vehicle_valuation_companies.update', '') }}/' +
                    data.id);
                $('#br_no').val(data.br_no);
                $('#company_name').val(data.company_name);
                $('#contact_person').val(data.contact_person);
                $('#mobile_no').val(data.mobile_no);
                $('#landline_no').val(data.landline_no);
                $('#address').val(data.address);
                $('#remark').val(data.remark);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
    </script>
@endsection
