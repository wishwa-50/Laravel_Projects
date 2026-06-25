@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Customer Details
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Micro Loan
        @endslot
        @slot('li_2')
            Reports
        @endslot
        @slot('title')
            Customer Details
        @endslot
    @endcomponent
    <!--end row-->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="customerModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">View Customer</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="" enctype="multipart/form-data">
                        @csrf
                        <div class="image-zoom-container mb-5 text-center">
                            <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                id="avatar">
                        </div>
                        <div class="row">
                            <div class="form-group mb-3 col-md-6">
                                <label for="branch_id" class="col-form-label text-md-end">Branch <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="branch_id">
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="province_id" class="col-form-label text-md-end">Provinces <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="province_id">
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="district_id" class="col-form-label text-md-end">District <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="district_id" name="district_id">
                                    <option value="">--Select One--</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="city_id" class="col-form-label text-md-end">DSD <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="city_id">
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="postal_code" class="col-form-label text-md-end">Postal Code</label>
                                <input type="text" class="form-control" id="postal_code" name="postal_code"
                                    placeholder="Postal Code" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="g_s_division_name" class="col-form-label text-md-end">GND(Grama
                                    Niladari)</label>
                                <input type="text" class="form-control" id="g_s_division_name">
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="nic" class="col-form-label text-md-end">NIC <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="nic" name="nic"
                                    placeholder="NIC" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="title" class="col-form-label text-md-end">Title <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="title">
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="full_name" class="col-form-label text-md-end">Full Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="full_name" name="full_name" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="name_with_initial" class="col-form-label text-md-end">Name With Initial
                                    <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" readonly id="name_with_initial"
                                    name="name_with_initial" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="gender" class="col-form-label text-md-end">Gender <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="gender">
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="dob" class="col-form-label text-md-end">Date of Birth</label>
                                <input type="text" class="form-control" data-provider="flatpickr"
                                    data-date-format="Y-m-d" name="dob" id="dob">
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="religion" class="col-form-label text-md-end">Religion <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="religion">
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="nationality" class="col-form-label text-md-end">Nationality <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="nationality" name="nationality">
                                    <option value="Sri Lankan">Sri Lankan</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="permanent_address" class="col-form-label text-md-end">Permanent Address
                                    <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="permanent_address"
                                    name="permanent_address" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="residential" class="col-form-label text-md-end">Residential Address</label>
                                <input type="text" class="form-control" id="residential" name="residential" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <div>
                                    <label for="marital_status" class="col-form-label text-md-end">Marital Status <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="marital_status">
                                </div>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="mobile_no" class="col-form-label text-md-end">Mobile No <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="mobile_no" name="mobile_no" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="land_line" class="col-form-label text-md-end">Land Line No</label>
                                <input type="text" class="form-control" id="land_line" name="land_line" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="image" class="col-form-label text-md-end">Photo</label>
                                <input type="file" class="form-control" id="image" name="image" />
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="joining_date" class="col-form-label text-md-end">Joining Date <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" data-provider="flatpickr"
                                    data-date-format="Y-m-d" name="joining_date" id="joining_date">
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Customer Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <select name="branch_id" id="search_branch_id" class="form-control js-select2">
                                    <option value="">Choose Branch</option>
                                    <option value="all">All</option>
                                    @foreach ($branchs as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <select name="branch_id" id="search_center_id" class="form-control js-select2">
                                    <option value="">Choose Center</option>
                                    <option value="all">All</option>
                                </select>
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="facility_code_search"
                                    name="facility_code" placeholder="Facility Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="nic_code_search" name="nic"
                                    placeholder="Customer NIC">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" class="form-control flatpickr-input active"
                                    data-provider="flatpickr" data-date-format="Y-m-d" data-range-date="true"
                                    readonly="readonly" name="dateTo" id="to" placeholder="Date Range" required>
                            </div>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-info" id="search">Search
                            </button>
                        </div>
                        <div class="col-md-1">
                            <button type="button" class="btn btn-soft-dark" id="csv"><i
                                    class="ri-file-download-line"></i> CSV
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col">Code</th>
                                    <th scope="col">Center</th>
                                    <th scope="col">Branch</th>
                                    <th scope="col">Image</th>
                                    <th scope="col">NIC</th>
                                    <th scope="col">Name With Initials</th>
                                    <th scope="col">Mobile No</th>
                                    <th scope="col">Permanent Address</th>
                                    <th scope="col">Marital Status</th>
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
        $(function() {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                ajax: {
                    url: "{{ route('group_loan.customer_details_report') }}",
                    data: function(d) {
                        d.branch_id = $('#search_branch_id').val();
                        d.facility_code = $('#facility_code_search').val();
                        d.nic = $('#nic_code_search').val();
                        d.center = $('#search_center_id').val();
                        d.to = $('#to').val();
                    }
                },
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'customer.code',
                    name: 'customer.code'
                }, {
                    data: 'center_name',
                    name: 'customer.family_details.center.center_name'
                }, {
                    data: 'customer.branch.name',
                    name: 'customer.branch.name'
                }, {
                    data: 'image',
                    name: 'image'
                }, {
                    data: 'customer.nic',
                    name: 'customer.nic'
                }, {
                    data: 'customer.name_with_initial',
                    name: 'customer.name_with_initial'
                }, {
                    data: 'customer.mobile_no',
                    name: 'customer.mobile_no'
                }, {
                    data: 'customer.permanent_address',
                    name: 'customer.permanent_address'
                }, {
                    data: 'customer.marital_status',
                    name: 'customer.marital_status'
                }, {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }, ],
            });
            $("#search").on("click", function() {
                table.draw();
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                $('#customerModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                $('#avatar').show();
                $('#modalTitle').text('Show Customer');
                $('.modal-footer').hide();
                var data = $(this).data('data');
                var districts = $('#district_id');
                districts.empty();
                districts.append(
                    '<option value="">--select One--</option>');
                $.each(data.customer.province.district, function(index, option) {
                    districts.append('<option value="' + option.id + '">' + option.district_name +
                        '</option>');
                });

                var assetBaseUrl = "{{ asset('storage/') }}";
                $('.modal-footer').hide();
                $('#branch_id').val(data.customer.branch.name);
                $('#avatar').attr('src', assetBaseUrl + '/' + data.customer.image);
                $('#code').val(data.customer.code);
                $('#nic').val(data.customer.nic);
                $('#passport_no').val(data.customer.passport_no);
                $('#driving_license_no').val(data.customer.driving_license_no);
                $('#title').val(data.customer.title.title);
                $('#full_name').val(data.customer.full_name);
                $('#name_with_initial').val(data.customer.name_with_initial);
                $('#mobile_no').val(data.customer.mobile_no);
                $('#land_line').val(data.customer.land_line);
                $('#permanent_address').val(data.customer.permanent_address);
                $('#residential').val(data.customer.residential);
                $('#dob').val(data.customer.dob);
                $('#postal_code').val(data.customer.postal_code);
                setTimeout(function() {
                    $('#g_s_division_name').val(data.customer.gsd.gnd_name).trigger('change');
                }, 1600);
                // setTimeout(function (){
                // },2000);

                $('#joining_date').val(data.customer.joining_date);
                $('#province_id').val(data.customer.province.province).trigger('change');
                $('#religion').val(data.customer.religion).trigger('change');
                $('#nationality').val(data.customer.nationality).trigger('change');
                $('#gender').val(data.customer.gender).trigger('change');
                $('#marital_status').val(data.customer.marital_status).trigger('change');
                setTimeout(function() {
                    $('#district_id').val(data.customer.district_id).trigger('change');
                }, 500);
                $('#city_id').val(data.customer.city.city_name).trigger('change');
                $('#customerModal').modal('show');
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        $(document).on('change', '#search_branch_id', function() {
            let branch_id = $(this).val();
            $.ajax({
                type: 'GET',
                url: '/group_loan/get_branch_wise_centers/' + branch_id,
                data: {
                    branch_id: branch_id
                },
                dataType: 'json',
                success: function(response) {
                    var centers = $('#search_center_id');
                    centers.empty();
                   centers.append('<option value="all">All</option>');
                    $.each(response.centers, function(index, option) {
                        centers.append('<option value="' + option.id + '">' + option
                            .center_name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    $('#facility_code').val(' ');
                    console.error(error); // Example: log the error
                }
            });
        });

        $(document).on('click', '#csv', function() {
            const branchId = $('#search_branch_id').val();
            const facilityCode = $('#facility_code').val();
            const nicCode = $('#nic_code_search').val();
            const dateFrom = $('#from').val();
            const dateTo = $('#to').val();
            const center = $('#search_center_id').val();
            const fdo = $('#search_fdo_id').val();

            $.ajax({
                url: '{{ route('customer.export.csv') }}',
                type: 'POST',
                data: {
                    branch_id: branchId,
                    facility_code: facilityCode,
                    nic: nicCode,
                    dateFrom: dateFrom,
                    dateTo: dateTo,
                    center: center,
                    fdo: fdo,
                    _token: '{{ csrf_token() }}'
                },
                success: function(response) {
                    window.location.href = response.url;
                },
                error: function(xhr, status, error) {
                    console.error('An error occurred while exporting the CSV:', error);
                }
            });
        });
    </script>
@endsection
