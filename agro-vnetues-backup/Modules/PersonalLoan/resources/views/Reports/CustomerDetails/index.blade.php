@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
<style>
    .enlarge-on-hover {
        transition: transform 0.3s ease-in-out; /* Add a smooth transition effect */
    }

    .enlarge-on-hover:hover {
        transform: scale(5); /* Enlarge the image on hover */
    }

</style>
@section('title')
    Customers Report
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Customers
        @endslot
        @slot('title')
            Customers Report
        @endslot
    @endcomponent
    <!-- Varying modal content -->

    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCenterTitle">Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('customer.customers.store') }}"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">
                                    Branch</label>
                                <select class="form-control" id="branch_id" name="branch_id" disabled>
                                    <option value="">--Select One--</option>
                                    @foreach ($branch as $item)
                                        <option value="{{ $item->id }}">{{ $item->code }} {{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">
                                    Provinces</label>
                                <select class="form-control" id="province_id" name="province_id" disabled>
                                    <option value="">--Select One--</option>
                                    @foreach ($provinces as $item)
                                        <option value="{{ $item->id }}"> {{ $item->province }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">
                                    District</label>
                                <select class="form-control" id="district_id" name="district_id" disabled>
                                    <option value="">--Select One--</option>
                                    @foreach ($districts as $item)
                                        <option value="{{ $item->id }}"> {{ $item->district_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">
                                    City</label>
                                <select class="form-control" id="city_id" name="city_id" disabled>
                                    <option value="">--Select One--</option>
                                    @foreach ($cities as $item)
                                        <option value="{{ $item->id }}">{{ $item->city_name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Postal Code
                                </label>
                                <input type="text" class="form-control col-md-4" id="postal_code" name="postal_code"
                                       disabled/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">G/S Division Name
                                </label>
                                <input type="text" class="form-control col-md-4" id="g_s_division_name"
                                       name="g_s_division_name" disabled/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">NIC
                                </label>
                                <input type="text" class="form-control col-md-4" id="nic" name="nic" disabled/>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Title
                                </label>
                                <select class="form-control" id="title" name="title" disabled>
                                    <option value="">--Select One--</option>
                                    <Option value="Mr">Mr</Option>
                                    <option value="Mrs">Mrs</option>
                                    <option value="Miss">Miss</option>
                                    <option value="Ms">Ms</option>
                                    <option value="Sir">Sir</option>
                                    <option value="Dr">Dr</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Full Name
                                </label>
                                <input type="text" class="form-control col-md-4" id="full_name" name="full_name"
                                       disabled/>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Name With Initial
                                </label>
                                <input type="text" class="form-control col-md-4" readonly id="name_with_initial"
                                       name="name_with_initial" disabled/>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Gender
                                </label>
                                <select class="form-control" id="gender" name="gender" disabled>
                                    <option value="">--Select One--</option>
                                    <Option value="male">Male</Option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="name" class=" col-form-label text-md-end text-start">Date of
                                        Birth</label>
                                    <input type="text" class="form-control" data-provider="flatpickr"
                                           data-date-format="Y-m-d" name="dob" id="dob" disabled>
                                </div>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Religion
                                </label>
                                <select class="form-control" id="religion" name="religion" disabled>
                                    <option value="">--Select One--</option>
                                    <Option value="Buddhism">Buddhism</Option>
                                    <option value="Islam">Islam</option>
                                    <option value="Hinduism">Hinduism</option>
                                    <option value="Christianity">Christianity</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Nationality
                                </label>
                                <select class="form-control" id="nationality" name="nationality" disabled>
                                    <Option value="Sri Lankan">Sri Lankan</Option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Prmanent Address
                                </label>
                                <input type="text" class="form-control col-md-4" id="permanent_address"
                                       name="permanent_address" disabled/>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Residential Address
                                </label>
                                <input type="text" class="form-control col-md-4" id="residential" name="residential"
                                       disabled/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Marital Status
                                </label>
                                <select class="form-control" id="marital_status" name="marital_status" disabled>
                                    <option value="">--Select One--</option>
                                    <Option value="single">Single</Option>
                                    <option value="married">Married</option>
                                    <option value="unmarried">Unmarried</option>
                                    <option value="widowed">Widowed</option>
                                    <option value="divorced">Divorced</option>
                                    <option value="separated">Separated</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Mobile No
                                </label>
                                <input type="text" class="form-control col-md-4" id="mobile_no" name="mobile_no"
                                       disabled/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Land Line No
                                </label>
                                <input type="text" class="form-control col-md-4" id="land_line" name="land_line"
                                       disabled/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Photo
                                </label>
                                <input type="file" class="form-control col-md-4" id="image" name="image" disabled/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Joining Dete
                                </label>
                                <input type="text" class="form-control" data-provider="flatpickr"
                                       data-date-format="Y-m-d" name="joining_date" id="joining_date" disabled>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Customers List</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Code</th>
                            <th scope="col">Branch</th>
                            <th scope="col">Image</th>
                            <th scope="col">NIC</th>
                            <th scope="col">Name With Initials</th>
                            <th scope="col">Mobile No</th>
                            <th scope="col">Permanent Address</th>
                            <th scope="col">Marital Status</th>
                            <th scope="col">Status</th>
                            <th scope="col">Member Fee Status</th>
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
    <!--end row-->
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true
                , serverSide: true
                ajax: "{{ route('customer.customers.index') }}",
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'code',
                    name: 'code'
                }, {
                    data: 'branch',
                    name: 'branch'
                },
                    {
                        data: 'image',
                        name: 'image'
                    },
                    {
                        data: 'nic',
                        name: 'nic'
                    }, {
                        data: 'name_with_initial',
                        name: 'name_with_initial'
                    }, {
                        data: 'mobile_no',
                        name: 'mobile_no'
                    }, {
                        data: 'permanent_address',
                        name: 'permanent_address'
                    }, {
                        data: 'marital',
                        name: 'marital'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'joining_fee',
                        name: 'joining_fee'
                    }, {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],

            });
        });

        $(document).ready(function () {
            let debounceTimer;
            document.getElementById('full_name').addEventListener('keyup', function (event) {
                var full_name = $('#full_name').val();
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function () {
                    $.ajax({
                        url: '/customer/get_name_withi_initial',
                        type: 'get',
                        data: {
                            full_name: full_name
                        },
                        dataType: 'json',
                        success: function (response) {
                            console.log(response);
                            $('#name_with_initial').val(response.data);
                        },
                        error: function (xhr, status, error) {
                            console.log(error);
                        }

                    });
                }, 400);
            });
        });


        $(document).on('click', '.btn-show', function () {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('#branch_id').val(data.branch_id);
                $('#code').val(data.code);
                $('#nic').val(data.nic);
                $('#passport_no').val(data.passport_no);
                $('#driving_license_no').val(data.driving_license_no);
                $('#title').val(data.title);
                $('#full_name').val(data.full_name);
                $('#name_with_initial').val(data.name_with_initial);
                $('#mobile_no').val(data.mobile_no);
                $('#land_line').val(data.land_line);
                $('#permanent_address').val(data.permanent_address);
                $('#residential').val(data.residential);
                $('#dob').val(data.dob);
                $('#marital_status').val(data.marital_status);
                $('#postal_code').val(data.postal_code);
                $('#g_s_division_name').val(data.g_s_division_name);
                $('#gender').val(data.gender);
                $('#religion').val(data.religion);
                $('#nationality').val(data.nationality);
                $('#joining_date').val(data.joining_date);
                $('#province_id').val(data.province_id);
                $('#district_id').val(data.district_id);
                $('#city_id').val(data.city_id);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-edit', function () {
            try {
                $('#submitForm')[0].reset();
                $('.modal-footer').show();
                var data = $(this).data('data');
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('customer.customers.update', '') }}/' + data.id);
                var data = $(this).data('data');
                $('#branch_id').val(data.branch_id);
                $('#code').val(data.code);
                $('#nic').val(data.nic);
                $('#passport_no').val(data.passport_no);
                $('#driving_license_no').val(data.driving_license_no);
                $('#title').val(data.title);
                $('#full_name').val(data.full_name);
                $('#name_with_initial').val(data.name_with_initial);
                $('#mobile_no').val(data.mobile_no);
                $('#land_line').val(data.land_line);
                $('#permanent_address').val(data.permanent_address);
                $('#residential').val(data.residential);
                $('#dob').val(data.dob);
                $('#marital_status').val(data.marital_status);
                $('#postal_code').val(data.postal_code);
                $('#g_s_division_name').val(data.g_s_division_name);
                $('#gender').val(data.gender);
                $('#religion').val(data.religion);
                $('#nationality').val(data.nationality);
                $('#joining_date').val(data.joining_date);
                $('#province_id').val(data.province_id);
                $('#district_id').val(data.district_id);
                $('#city_id').val(data.city_id);

                $('#code').prop('disabled', true);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        document.addEventListener("DOMContentLoaded", function () {
            // Preload images to ensure they are fully loaded
            var images = document.querySelectorAll('.image-zoom');
            images.forEach(function (image) {
                var src = image.getAttribute('src');
                var img = new Image();
                img.src = src;
            });
        });
        $(document).on('change', '#province_id', function () {
            try {
                var province_id = $('#province_id').val();
                $('#district_id').val(' ');
                $('#city_id').val(' ');
                $.ajax({
                    url: '/customer/get_districts',
                    type: 'get',
                    data: {
                        province_id: province_id
                    },
                    dataType: 'json',
                    success: function (data) {
                        var select = $('#district_id');
                        select.empty();
                        select.append(
                            '<option value="">--Select One--</option>');
                        $.each(data.data, function (index, option) {
                            select.append('<option value="' + option.id + '">' + option.district_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.log(error);
                    }

                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        $(document).on('change', '#district_id', function () {
            try {
                var district_id = $('#district_id').val();
                $('#city_id').val(' ');
                $.ajax({
                    url: '/customer/get_cities',
                    type: 'get',
                    data: {
                        district_id: district_id
                    },
                    dataType: 'json',
                    success: function (data) {
                        var select = $('#city_id');
                        select.empty();
                        select.append(
                            '<option value="">--Select One--</option>');
                        $.each(data.data, function (index, option) {
                            select.append('<option value="' + option.id + '">' + option.city_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.log(error);
                    }

                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
    </script>
@endsection
