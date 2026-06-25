@extends('layouts.master')
<style>
    .image-zoom-container {
        position: relative;
        width: auto; /* Set the default width */
        height: 100px; /* Set the default height */
        overflow: hidden;
    }

    .image-zoom {
        width: 300%; /* Ensure the image takes the full width of its container */
        height: auto; /* Maintain aspect ratio */
        transition: transform 0.4s ease;
    }

    .image-zoom-container:hover .image-zoom {
        transform: scale(1.2); /* Adjust the scale factor as needed for the zoom effect */
    }
</style>
@section('title')
    Membership Fee
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Cashier
        @endslot
        @slot('li_2')
            Micro Loan
        @endslot
        @slot('title')
            Membership Fee
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel"  data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Pay Customer Membership</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('customer.membership.store') }}"
                          enctype="multipart/form-data">
                        @csrf
                        <div class="form-group mb-3">
                            <label for="name" class=" col-form-label text-md-end text-start">Customer</label>
                            <select class="form-control js-select2" id="customer_id" name="customer_id">
                                <option value="">--Select One--</option>
                                @foreach ($customers as $customer)
                                    <option value="{{ $customer->id }}"> {{ $customer->name_with_initial }} - {{ $customer->nic }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="form-group mb-3">
                            <label for="name" class=" col-form-label text-md-end text-start">Joining Fee
                            </label>
                            <input type="number" class="form-control col-md-4" id="joining_fees" name="joining_fee" value="1000" readonly/>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary " id="submitFormBtn">Pay Membership Fee</button>
{{--                            save-button--}}
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" data-bs-backdrop="static" id="customerDetails" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCenterTitle">Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('customer.customers.store') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"></label>
                                <img src="" id="image" alt="image" width="125" style="border-radius:100px">
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">
                                    Branch</label>
                                <input type="text" class="form-control col-md-4" id="branch" name="branch" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">City</label>
                                <input type="text" class="form-control col-md-4" id="city" name="city" />

                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Postal Code
                                </label>
                                <input type="text" class="form-control col-md-4" id="postal_code" name="postal_code"/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">G/S Division Name
                                </label>
                                <input type="text" class="form-control col-md-4" id="g_s_division_name" name="g_s_division_name" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">NIC
                                </label>
                                <input type="text" class="form-control col-md-4" id="nic" name="nic"/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Full Name
                                </label>
                                <input type="text" class="form-control col-md-4" id="full_name" name="full_name" />
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Name With Initial
                                </label>
                                <input type="text" class="form-control col-md-4" readonly id="name_with_initial" name="name_with_initial" />
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Gender
                                </label>
                                <input type="text" class="form-control col-md-4" id="gender" name="gender" />
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Date of Birth</label>
                                <input type="date" class="form-control col-md-4" id="dob" name="dob" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Religion
                                </label>
                                <input type="text" class="form-control col-md-4" id="religion" name="religion" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Nationality
                                </label>
                                <input type="text" class="form-control col-md-4" id="nationality" name="nationality" />
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Marital Status
                                </label>
                                <input type="text" class="form-control col-md-4" id="marital_status" name="marital_status" />
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Permanent Address
                                </label>
                                <textarea class="form-control col-md-4" name="permanent_address" id="permanent_address" cols="30" rows="5"></textarea>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Residential Address
                                </label>
                                <textarea class="form-control col-md-4" name="residential" id="residential" cols="30" rows="5"></textarea>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Mobile No
                                </label>
                                <input type="text" class="form-control col-md-4" id="mobile_no" name="mobile_no" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Land Line No
                                </label>
                                <input type="text" class="form-control col-md-4" id="land_line" name="land_line" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Joining Dete
                                </label>
                                <input type="text" class="form-control col-md-4" id="joining_date" name="joining_date" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Joining Fee
                                </label>
                                <input type="text" class="form-control col-md-4" id="joining_fee" name="joining_fee" />
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Membership Fee</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('cashier-micro_loan-membership_fee-create')
                    <button type="button" class="btn btn-primary add-new mb-2" data-bs-toggle="modal"
                            data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Customer Membership
                    </button>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Branch</th>
                            <th scope="col">Code</th>
                            <th scope="col">Name With Initials</th>
                            <th scope="col">NIC</th>
                            <th scope="col">Mobile No</th>
                            <th scope="col">Joining Fee</th>
                            <th scope="col">Joining Date</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                        </thead>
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
    <script>
        $(document).ready(function() {
            $('#customerDetails').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
            });

            $('#customerDetails').on('hidden.bs.modal', function() {
                $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
            });
        });
    </script>
    <script type="text/javascript">
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('customer.membership.index') }}",
                columns: [
                    {
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'branch',
                        name: 'branch'
                    }, {
                        data: 'code',
                        name: 'code'
                    }, {
                        data: 'name_with_initial',
                        name: 'name_with_initial'
                    }, {
                        data: 'nic',
                        name: 'nic'
                    }, {
                        data: 'mobile_no',
                        name: 'mobile_no'
                    }, {
                        data: 'joining_fee',
                        name: 'joining_fee'
                    }, {
                        data: 'joining_date',
                        name: 'joining_date'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    }, {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],

            });
        });

        $(document).on('click', '.btnView', function () {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();

                $('#image').prop('src','/storage/'+data.image);
                $('#branch').val(data.branch.name);
                $('#city').val(data.branch.city.city_name);
                $('#g_s_division_name').val(data.gsd.gnd_name);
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
                $('#gender').val(data.gender);
                $('#religion').val(data.religion);
                $('#nationality').val(data.nationality);
                $('#joining_date').val(data.joining_date);
                $('#joining_fee').val(data.joining_fee);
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

        $(document).on('change', '#joining_fees', function(e) {

            var item = $(this);
            if(item.val() == ''){
                item.val(0);
            }
        });
        $(document).on('click', '#joining_fees', function(e) {

            var item = $(this);
            if(item.val() == 0){
                item.val('');
            }
        });
    </script>
@endsection
