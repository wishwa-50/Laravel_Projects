@extends('layouts.master')
@section('title')
    Holiday Calendar
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Admin
        @endslot
        @slot('li_2')
            Loan
        @endslot
        @slot('title')
            Holiday Calendar
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel"  data-bs-backdrop="static" id="holidayModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">holidayModal
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Holiday Calendar <span
                            class="text-danger">*</span></h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.holiday_calendar.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Holiday Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="holiday_name" id="holiday_name"
                                           placeholder="Enter Holiday Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Holiday Date <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" data-provider="flatpickr"
                                           data-date-format="Y-m-d" name="holiday_date" id="holiday_date"
                                           placeholder="Select Date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Type <span
                                            class="text-danger">*</span> :</label>
                                    <select class="form-control js-select2" id="type" name="type">
                                        <option value="">Choose Or Search</option>
                                        <option value="all">All</option>
                                        <option value="branch">Branch</option>
                                        <option value="product">Product</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 all_branch_and_product" style="display: none">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">All <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="all_branch_and_product"
                                           id="all_branch_and_product" readonly value="All Branches & Products">
                                </div>
                            </div>
                            <div class="col-md-6 branch" style="display: none">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Branch <span
                                            class="text-danger">*</span> :</label>
                                    <select class="form-control js-select2" id="branch" name="branch_id">
                                        <option value=""> Choose</option>
                                        @foreach ($branches as $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->code }}
                                                - {{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 product" style="display: none">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Product <span
                                            class="text-danger">*</span>:</label>
                                    <select class="form-control js-select2" id="product" name="product">
                                        <option value=""> Choose Or Search</option>
                                        <option value="business_loan"> Business Loan</option>
                                        <option value="personal_loan"> Personal Loan</option>
                                        <option value="group_loan"> Group Loan</option>
                                        <option value="leasing"> Leasing</option>
                                        <option value="mortgage"> Mortgage</option>
                                        <option value="pawning"> Pawning</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Holiday Type <span
                                            class="text-danger">*</span> :</label>
                                    <select class="form-control js-select2" id="holiday_type_id" name="holiday_type_id">
                                        <option value=""> Choose</option>
                                        @foreach ($holiday_types as $holiday_type)
                                            <option value="{{ $holiday_type->id }}">{{ $holiday_type->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Holiday Calendar</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-loan-holiday_calender-create')
                    <div class="hstack gap-2 mb-4 flex-wrap">
                        <button type="button" class="btn btn-primary add-new" id="addButton">Add New Holiday Calendar</button>
                    </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Holiday Date</th>
                            <th scope="col">Type</th>
                            <th scope="col">All Branch & Products</th>
                            <th scope="col">Branch</th>
                            <th scope="col">Product</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Updated At</th>
                            <th scope="col" style="width: 250px;">Action</th>
                        </tr>
                        </thead>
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
        $("#type").change(function (e) {
            if ($(this).val() === 'all') {
                $('.all_branch_and_product').show('slow');
                $('.branch').hide('slow');
                $('#branch').val('').trigger('change');
                $('.product').hide('slow');
                $('#product').val('').trigger('change');
            } else if ($(this).val() === 'branch') {
                $('.all_branch_and_product').hide('slow');
                $('.branch').show('slow');
                $('.product').hide('slow');
                $('#product').val('').trigger('change');
            } else if ($(this).val() === 'product') {
                $('.all_branch_and_product').hide('slow');
                $('.branch').hide('slow');
                $('#branch').val('').trigger('change');
                $('.product').show('slow');
            } else {

                $('.all_branch_and_product').hide('slow');
                $('.branch').hide('slow');
                $('.product').hide('slow');
                $('#branch').val('').trigger('change');
                $('#product').val('').trigger('change');
            }
        })

        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.holiday_calendar.index')}}",
                columns: [{
                    data: 'id',
                    name: 'id'
                },
                    {
                        data: 'holiday_date',
                        name: 'holiday_date'
                    },
                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'all_branch_and_product',
                        name: 'all_branch_and_product'
                    },
                    {
                        data: 'branch',
                        name: 'branch'
                    },
                    {
                        data: 'product',
                        name: 'product'
                    },
                    {data: 'created_at', name: 'created_at',render: function(data) {return date_format(data);}},
                    {data: 'updated_at', name: 'updated_at',render: function(data) {return date_format(data);}},
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],

            });
        });


        $(document).on('click', '.btnEdit', function (e) {
            e.preventDefault();
            var id = $(this).data('id')
            $.ajax({
                url: '/admin/loan/holiday_calendar/' + id + '/edit',
                method: 'get',
                dataType: 'json',
                success: function (res) {
                    $('#submitForm')[0].reset();
                    $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                    $('#submitForm').find('.invalid-feedback').remove();
                    $('.modal-title').addClass('modelTitle');
                    $('.modelTitle').text('Edit Holiday Calender');
                    $('.save-button').addClass('btn-success').text('Update');
                    $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                    $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                    $('#submitForm').attr('action', '{{ route('admin.holiday_calendar.update', '') }}/' + res.id);

                    $('#holiday_date').val(res.holiday_date).prop('readonly', true);
                    $('#holiday_name').val(res.holiday_name);
                    $('#holiday_type_id').val(res.holiday_type_id).trigger('change');
                    setTimeout(function (){
                        $('#type').val(res.type).trigger('change');
                    },250);
                    if (res.type == 'all')
                        $('.all_branch_and_product').show();
                        $('.branch').hide();
                        $('.product').hide();

                    if (res.type == 'branch') {
                        $('.all_branch_and_product').hide();
                        $('.product').hide();
                        $('.branch').show();
                    }

                    if (res.type == 'product') {
                        $('.all_branch_and_product').hide();
                        $('.branch').hide();
                        $('.product').show();
                    }

                    // $('#all_branch_and_product').val(res.all_branch_and_product);
                    setTimeout(function (){
                        $('#branch').val(res.branch_id).trigger('change');
                    },500);
                    setTimeout(function (){
                        $('#product').val(res.product).trigger('change');
                    },750);
                    $('#holidayModal').modal('show');

                },
                error: function (res) {
                    console.log('error');
                    console.log(res);
                }
            });
        });

        $(document).on('click', '#addButton', function (e) {
            $('.all_branch_and_product').hide();
            $('.branch').hide();
            $('.product').hide();
            $('#submitForm')[0].reset();
            $('.modal-title').text('Create Holiday Calender');
        });

    </script>
@endsection
