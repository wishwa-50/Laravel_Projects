@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Facility Guarantor Details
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
            Facility Guarantor Details
        @endslot
    @endcomponent
    <!--end row-->
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Guarantor Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form>
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_code" id="facility_code"
                                        placeholder="Facility Code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" readonly name="customer_code"
                                        id="customer_code" placeholder="Customer Code">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="branch_id" class="col-form-label">Branch <span class="text-danger">*</span>
                                        :</label>
                                    <select name="branch_id" id="branch_id" class="form-control js-select2">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="branch_id" class="col-form-label">Guarantor <span
                                            class="text-danger">*</span> :</label>
                                    <select name="guarantor" id="guarantor" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="guarantor_1">Guarantor 1</option>
                                        <option value="guarantor_2"> Guarantor 2</option>
                                        <option value="guarantor_3">Guarantor 3</option>
                                        <option value="guarantor_4">Guarantor 4</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC. <span class="text-danger">*</span>
                                        :</label>
                                    <input type="text" class="form-control" name="nic" id="nic"
                                        placeholder="NIC">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Title <span
                                            class="text-danger">*</span> :</label>
                                    <select name="title_id" id="title_id" class="form-control js-select2">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Full Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="full_name" id="full_name"
                                        placeholder="Full Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Name With Initials <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="name_with_initial"
                                        id="name_with_initial" placeholder="Name With Initials " readonly>
                                </div>
                            </div>
                            <div class="form-group  col-md-6">
                                <label for="marital_status" class="col-form-label text-md-end">Marital Status <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="marital_status" name="marital_status">
                                    <option value="">--Select One--</option>
                                    <option value="single">Single</option>
                                    <option value="married">Married</option>
                                    <option value="unmarried">Unmarried</option>
                                    <option value="widowed">Widowed</option>
                                    <option value="divorced">Divorced</option>
                                    <option value="separated">Separated</option>
                                </select>
                            </div>
                            <div class="form-group mb-3 col-md-6">
                                <label for="gender" class="col-form-label text-md-end">Gender <span
                                        class="text-danger">*</span></label>
                                <select class="form-control js-select2" id="gender" name="gender">
                                    <option value="">--Select One--</option>
                                    <option value="male">Male</option>
                                    <option value="female">Female</option>
                                    <option value="other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Relationship <span
                                            class="text-danger">*</span> :</label>
                                    <select name="relationship_id" id="relationship_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Date of Birth <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" data-provider="flatpickr"
                                        data-date-format="Y-m-d" name="dob" id="dob"
                                        placeholder="Date of Birth" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Mobile No. <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="mobile_no" id="mobile_no"
                                        placeholder="Mobile No">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Landline No. :</label>
                                    <input type="text" class="form-control" name="landline_no" id="landline_no"
                                        placeholder="Landline No">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Province <span
                                            class="text-danger">*</span> :</label>
                                    <select name="province_id" id="province_id" class="form-control js-select2">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">District <span
                                            class="text-danger">*</span> :</label>
                                    <select name="district_id" id="district_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">DSD<span
                                            class="text-danger">*</span> :</label>
                                    <select name="city_id" id="city_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Occupations <span
                                            class="text-danger">*</span> :</label>
                                    <select name="occupation_id" id="occupation_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Permanent Address <span
                                            class="text-danger">*</span> :</label>
                                    <textarea name="permanent_address" id="permanent_address" rows="5" class="form-control"
                                        placeholder="Permanent Address">
                                    </textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Additional Address :</label>
                                    <textarea name="additional_address" id="additional_address" rows="5" class="form-control"
                                        placeholder="Additional Address">
                                    </textarea>
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Office/ Business Name :</label>
                                    <input type="text" class="form-control" name="office_business_name"
                                        id="office_business_name" placeholder="Office/ Business Name ">
                                </div>
                            </div>


                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Office Contact No. :</label>
                                    <input type="text" class="form-control" name="office_contact_no"
                                        id="office_contact_no" placeholder="Office Contact No">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Office/ Business Address :</label>
                                    <textarea name="office_business_address" id="office_business_address" class="form-control"
                                        placeholder="Office/ Business Address">
                                    </textarea>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Basic Income :</label>
                                    <input type="text" class="form-control" name="basic_income" id="basic_income"
                                        placeholder="Basic Income">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Other Income :</label>
                                    <input type="text" class="form-control" name="other_income" id="other_income"
                                        placeholder="Other Income">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Expenses :</label>
                                    <input type="text" class="form-control" name="expenses" id="expenses"
                                        placeholder="Expenses">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Net Income :</label>
                                    <input type="text" class="form-control" name="net_income" id="net_income"
                                        placeholder="Net Income">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1"> Facility Guarantor Details</h4>
                    <button class="btn btn-success btnFilter"><i class="ri ri-filter-line"></i></button>
                </div><!-- end card header -->
                <div class="div" id="filters" style="display: ">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="search_branch_id">Branch</label>
                                    <select name="branch_id" id="search_branch_id" class="form-control js-select2">
                                        <option value="">Choose Branch</option>
                                        <option value="all">All</option>
                                        @foreach ($branchs as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="search_center_id">Center</label>
                                    <select name="search_center_id" id="search_center_id"
                                        class="form-control js-select2">
                                        <option value="">Choose Center</option>
                                        <option value="all">All</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="facility_code_search">Facility Code</label>
                                    <input type="text" class="form-control" id="facility_code_search"
                                        name="facility_code" placeholder="Facility Code">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="nic_code_search">Customer NIC</label>
                                    <input type="text" class="form-control" id="nic_code_search" name="nic"
                                        placeholder="Customer NIC">
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="to">Date Range</label>
                                    <input type="date" class="form-control flatpickr-input active"
                                        data-provider="flatpickr" data-date-format="Y-m-d" data-range-date="true"
                                        readonly="readonly" name="dateTo" id="to" placeholder="Date Range"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-1 mt-4">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-info" id="search">Search
                                </button>
                            </div>
                            <div class="col-md-1 mt-4">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-soft-dark" id="csv"><i
                                        class="ri-file-download-line"></i> CSV
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col" style="text-transform: capitalize">Branch</th>
                                    <th scope="col" style="text-transform: capitalize">Facility Code</th>
                                    <th scope="col" style="text-transform: capitalize">Customer Code</th>
                                    <th scope="col" style="text-transform: capitalize">Center</th>
                                    <th>Customer NIC</th>
                                    <th scope="col" style="text-transform: capitalize">Customer Name</th>
                                    <th scope="col" style="text-transform: capitalize">First Gurantor NIC</th>
                                    <th scope="col" style="text-transform: capitalize">First Gurantor Name</th>
                                    <th scope="col" style="text-transform: capitalize">Second Gurantor NIC</th>
                                    <th scope="col" style="text-transform: capitalize">Second Gurantor Name</th>
                                    <th scope="col" style="text-transform: capitalize">Third Gurantor NIC</th>
                                    <th scope="col" style="text-transform: capitalize">Third Gurantor Name</th>
                                    <th scope="col" style="text-transform: capitalize">Fourth Gurantor NIC</th>
                                    <th scope="col" style="text-transform: capitalize">Fourth Gurantor Name</th>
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
        $(document).ready(function() {
            $.ajax({
                url: '',
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    var branch_id = $('#branch_id');
                    branch_id.empty();
                    branch_id.append(
                        '<option value="">--select One--</option>');
                    $.each(data.branches, function(index, option) {
                        branch_id.append('<option value="' + option.id + '">' + option.name +
                            '</option>');
                    });
                    var relationship_id = $('#relationship_id');
                    relationship_id.empty();
                    relationship_id.append(
                        '<option value="">--select One--</option>');
                    $.each(data.relationships, function(index, option) {
                        relationship_id.append('<option value="' + option.id + '">' + option
                            .relationship + '</option>');
                    });
                    var occupation_id = $('#occupation_id');
                    occupation_id.empty();
                    occupation_id.append('<option value="">--select One--</option>');
                    $.each(data.occupations, function(index, option) {
                        occupation_id.append('<option value="' + option.id + '">' + option
                            .occupation + '</option>');
                    });

                    var titles = $('#title_id');
                    titles.empty();
                    titles.append(
                        '<option value="">--select One--</option>');
                    $.each(data.titles, function(index, option) {
                        titles.append('<option value="' + option.id + '">' + option.title +
                            '</option>');
                    });

                    var provinces = $('#province_id');
                    provinces.empty();
                    provinces.append(
                        '<option value="">--select One--</option>');
                    $.each(data.provinces, function(index, option) {
                        provinces.append('<option value="' + option.id + '">' + option
                            .province + '</option>');
                    });

                    var districts = $('#district_id');
                    districts.empty();
                    districts.append(
                        '<option value="">--select One--</option>');
                    $.each(data.districts, function(index, option) {
                        districts.append('<option value="' + option.id + '">' + option
                            .district_name + '</option>');
                    });

                    var cities = $('#city_id');
                    cities.empty();
                    cities.append(
                        '<option value="">--select One--</option>');
                    $.each(data.cities, function(index, option) {
                        cities.append('<option value="' + option.id + '">' + option.city_name +
                            '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        });
        $(function() {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                ajax: {
                    url: "{{ route('group_loan.guarantor_details_report') }}",
                    data: function(d) {
                        d.branch_id = $('#search_branch_id').val();
                        d.facility_code = $('#facility_code_search').val();
                        d.nic = $('#nic_code_search').val();
                        d.to = $('#to').val();
                        d.center = $('#search_center_id').val();
                    }
                },
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'id'
                    },{
                        data: 'customer.branch.name',
                        name: 'customer.branch.name'
                    },
                    {
                        data: 'facility_code',
                        name: 'facility_code'
                    },
                    {
                        data: 'customer.code',
                        name: 'customer.code'
                    },
                    {
                        data: 'customer.last_family_detail_micro.center.center_name',
                        name: 'customer.last_family_detail_micro.center.center_name'
                    },
                    {
                        data: 'customer.nic',
                        name: 'customer.nic'
                    },

                    {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial'
                    },
                    {
                        data: 'guarantor1.nic',
                        name: 'guarantor1.nic'
                    },
                    {
                        data: 'guarantor1.name_with_initial',
                        name: 'guarantor1.name_with_initial'
                    },
                    {
                        data: 'guarantor2.nic',
                        name: 'guarantor2.nic'
                    },
                    {
                        data: 'guarantor2.name_with_initial',
                        name: 'guarantor2.name_with_initial'
                    },
                    {
                        data: 'guarantor3.nic',
                        name: 'guarantor3.nic',
                        defaultContent: '-'
                    },
                    {
                        data: 'guarantor3.name_with_initial',
                        name: 'guarantor3.name_with_initial',
                        defaultContent: '-'
                    },
                    {
                        data: 'guarantor4.nic',
                        name: 'guarantor4.nic',
                        defaultContent: '-'
                    },
                    {
                        data: 'guarantor4.name_with_initial',
                        name: 'guarantor4.name_with_initial',
                        defaultContent: '-'
                    },
                ],
            });
            $("#search").on("click", function() {
                table.draw();
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                $('.modal-footer').hide();
                $('#submitForm')[0].reset();
                $('#modalTitle').text('View Guarantor Detail');
                var id = $(this).data('data');
                $.ajax({
                    type: 'GET',
                    url: '/leasing/guarantor-details/' + id,
                    dataType: 'json',
                    success: function(response) {
                        $('#facility_code').val(response.data.facility_code);
                        $('#customer_code').val(response.data.customer_code);
                        $('#branch_id').val(response.data.branch_id).trigger('change');
                        $('#guarantor').val(response.data.guarantor).trigger('change');
                        $('#nic').val(response.data.nic);
                        $('#title_id').val(response.data.title_id).trigger('change');
                        $('#full_name').val(response.data.full_name);
                        $('#name_with_initial').val(response.data.name_with_initial);
                        $('#marital_status').val(response.data.marital_status).trigger('change');
                        $('#gender').val(response.data.gender).trigger('change');
                        $('#relationship_id').val(response.data.relationship_id).trigger('change');
                        $('#dob').val(response.data.dob);
                        $('#mobile_no').val(response.data.mobile_no);
                        $('#landline_no').val(response.data.landline_no);
                        $('#province_id').val(response.data.province_id).trigger('change');
                        setTimeout(function() {
                            $('#district_id').val(response.data.district_id).trigger('change');
                        }, 800);
                        setTimeout(function() {
                            $('#city_id').val(response.data.city_id).trigger('change');
                        }, 1700);
                        $('#occupation_id').val(response.data.occupation_id).trigger('change');
                        $('#permanent_address').val(response.data.permanent_address);
                        $('#additional_address').val(response.data.additional_address);
                        $('#office_business_name').val(response.data.office_business_name);
                        $('#office_contact_no').val(response.data.office_contact_no);
                        $('#office_business_address').val(response.data.office_business_address);
                        $('#basic_income').val(response.data.basic_income);
                        $('#other_income').val(response.data.other_income);
                        $('#expenses').val(response.data.expenses);
                        $('#net_income').val(response.data.net_income);
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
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

        $('.btnFilter').click(function() {
            $('#filters').toggle(500);
        });

        $(document).on('click', '#csv', function() {
            // alert('Please select');
            const branchId = $('#search_branch_id').val();
            const facilityCode = $('#facility_code_search').val();
            const nicCode = $('#nic_code_search').val();
            const dateFrom = $('#from').val();
            const dateTo = $('#to').val();
            const center = $('#search_center_id').val();
            $.ajax({
                url: '/group_loan/mapping-export-csv',
                type: 'POST',
                data: {
                    branch_id: branchId,
                    facility_code: facilityCode,
                    nic: nicCode,
                    dateFrom: dateFrom,
                    dateTo: dateTo,
                    center: center,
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
