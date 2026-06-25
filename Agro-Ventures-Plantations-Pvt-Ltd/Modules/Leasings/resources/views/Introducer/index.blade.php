@extends('layouts.master')
@section('title')
    Introducer Detail
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Introducer Detail
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="introducerDetailModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="introducerDetailTitle">Create Introducer Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('leasing.leasing_introducer_details.store') }}"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="customer_code" class="col-form-label">Customer Code <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="customer_code" id="customer_code"
                                           placeholder="Customer Code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="facility_code" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="facility_code" id="facility_code"
                                           placeholder="Facility Code" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nic" class="col-form-label">National ID No (NIC) <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="nic" id="nic" placeholder="NIC">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="title_id" class="col-form-label">Title:</label>
                                    <select name="title_id" id="title_id" class="form-control js-select2">
                                        <option value="">Choose Or Search</option>
                                        @foreach($titles??[] as $title)
                                            <option value="{{$title->id}}">{{$title->title??'-'}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class="col-form-label">Introducer Name<span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="name" id="name"
                                           placeholder="Introducer Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="dob" class="col-form-label">Date of Birth (DOB) <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" data-provider="flatpickr"
                                           data-date-format="Y-m-d" name="dob" id="dob" placeholder="Date Of Birth">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="address" class="col-form-label">Address :</label>
                                    <input type="text" class="form-control" name="address" id="address"
                                           placeholder="Address">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="mobile_phone" class="col-form-label">Mobile No :</label>
                                    <input type="text" class="form-control" name="mobile_phone" id="mobile_phone"
                                           placeholder="Mobile No">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="land_phone" class="col-form-label">LandLine No:</label>
                                    <input type="text" class="form-control" name="land_phone" id="land_phone"
                                           placeholder="Lan No">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="remark" class="col-form-label">Remark:</label>
                                    <input type="text" class="form-control" name="remark" id="remark"
                                           placeholder="Remark">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-1">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" id="submitFormBtn" class="btn btn-primary save-button">Add</button>
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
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
                    <h4 class="card-title mb-0 flex-grow-1" id="">Introducer Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('leasing-application-introducer_details-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary btn-add add-new">Add Introducer Details
                            </button>
                        </div>
                    @endcan
                    <div class="table_responsive mt-5">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col" style="text-transform: capitalize">Customer Name</th>
                                <th scope="col" style="text-transform: capitalize">Customer Code</th>
                                <th scope="col" style="text-transform: capitalize">facility code</th>
                                <th scope="col" style="text-transform: capitalize">name</th>
                                <th scope="col" style="text-transform: capitalize">Nation ID No (NIC)</th>
                                <th scope="col" style="text-transform: capitalize">date of birth (DOB)</th>
                                <th scope="col" style="text-transform: capitalize">address</th>
                                <th scope="col" style="text-transform: capitalize">Mobile No</th>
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
    <script type="text/javascript">
        $(document).ready(function () {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('customer_code')) {
                const customerCode = urlParams.get('customer_code');
                $('.add-new').click();
                $('#customer_code').val(customerCode).trigger('change');
                urlParams.delete('customer_code');
                const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
                history.replaceState(null, '', newUrl);
            }
        });
        $(function () {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "",
                columns: [
                    {
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial'
                    },{
                        data: 'customer.code',
                        name: 'customer.code'
                    }, {
                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    }, {
                        data: 'name',
                        name: 'name'
                    }, {
                        data: 'nic',
                        name: 'nic',
                    }, {
                        data: 'dob',
                        name: 'dob'
                    }, {
                        data: 'address',
                        name: 'address'
                    }, {
                        data: 'mobile_phone',
                        name: 'mobile_phone'
                    }, {
                        data: 'action',
                        name: 'action'
                    },
                ],

            });
        });

        $(document).on('click', '.btn-show', function () {
            try {
                $('#introducerDetailModal').on('shown.bs.modal', function () {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#introducerDetailTitle').text('Show Introducer Details');
                $('#introducerDetailModal').modal('show');
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('#customer_code').val(data.customer.code);
                $('#facility_code').val(data.facility.facility_code);
                $('#nic').val(data.nic);
                $('#dob').val(data.dob);
                $('#name').val(data.name);
                $('#address').val(data.address);
                $('#mobile_phone').val(data.mobile_phone);
                $('#land_phone').val(data.land_phone);
                $('#remark').val(data.remark);
                $('#title_id').val(data.title_id).trigger('change');
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        //edit
        $(document).on('click', '.btn-edit', function () {
            try {
                $('#introducerDetailModal').on('shown.bs.modal', function () {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#introducerDetailTitle').text('Update Introducer Details');
                var data = $(this).data('data');
                $('#submitForm').attr('action', '{{ route('leasing.leasing_introducer_details.update', '') }}/' + data.id);
                $('#submitForm').append('@method("put")');
                $('#introducerDetailModal').modal('show');
                $('.save-button').addClass('btn-success').text('Update');
                $('.modal-footer').show();
                $('#customer_code').val(data.customer.code);
                $('#facility_code').val(data.facility.facility_code);
                $('#nic').val(data.nic);
                $('#dob').val(data.dob);
                $('#name').val(data.name);
                $('#address').val(data.address);
                $('#mobile_phone').val(data.mobile_phone);
                $('#land_phone').val(data.land_phone);
                $('#remark').val(data.remark);
                $('#title_id').val(data.title_id).trigger('change');
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });


        $(document).on('click', '.btn-add', function () {
            try {
                $('#introducerDetailModal').on('shown.bs.modal', function () {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#introducerDetailTitle').text('Create Introducer Details');
                $('.modal-footer').show();
                $('.save-button').removeClass('btn-success').text('Add');
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').find('input[name="_method"]').remove();
                $('#submitForm').attr('action', '{{ route('leasing.leasing_introducer_details.store') }}');
                $('#introducerDetailModal').modal('show');
            } catch (error) {
                console.error('Error processing province change:', error);
            }
        });
        $(document).on('change', '#customer_code', function () {

            try {
                var code = $('#customer_code').val();
                $.ajax({
                    type: 'GET',
                    url: '/leasing/introducer_get_facility_code',
                    data: {
                        code: code
                    },
                    dataType: 'json',
                    success: function (response) {
                        $('#facility_code').val('');
                        $('#facility_code').val(response.code);
                    },
                    error: function (xhr, status, error) {
                        if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON
                                .message; // Assuming the server sends an error message in the response
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                    errorMessage + ' !</h4>' + '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                location.reload();
                            });
                        }
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });
        $(document).on('blur', '#nic', function () {
            var nic = $(this).val();
            $.ajax({
                url: '{{route('customer.get_dob')}}',
                type: 'POST',
                data: {
                    nic: nic,
                    _token: '{{ csrf_token() }}',
                },
                dataType: 'json',
                success: function (data) {
                    $('#dob').val(data.data);
                },
                error: function (xhr, status, error) {
                    if (xhr.status === 500) {
                        var errorMessage = xhr.responseJSON.message;
                        console.log(errorMessage);// Assuming the server sends an error message in the response
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                errorMessage + ' !</h4>' + '</div>' + '</div>',
                            showCancelButton: true,
                            showConfirmButton: false,
                            cancelButtonClass: 'btn btn-primary',
                            cancelButtonText: 'Dismiss',
                            buttonsStyling: false,
                            showCloseButton: true
                        }).then(() => {
                            $('#nic').val('');
                        });
                    }
                }
            });
        });
    </script>
@endsection
