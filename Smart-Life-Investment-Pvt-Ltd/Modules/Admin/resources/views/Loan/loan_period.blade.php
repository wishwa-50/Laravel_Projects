@extends('layouts.master')
@section('title')
    Periods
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
            Periods
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" id="periodModal" >
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Period</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.loan_period.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Period <span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" id="period" name="period" placeholder="Loan Period">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Type <span class="text-danger">*</span></label>
                                    <select class="form-select js-select2" name="type" id="type">
                                        <option value="">Choose</option>
                                        <option value="daily">Daily</option>
                                        <option value="weekly">Weekly</option>
                                        <option value="monthly">Monthly</option>
                                        <option value="by_weekly">By Weekly</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Visible Product  <span class="text-danger">*</span></label>
                                    <select class="form-control js-select2" name="visible_product[]" id="visible_product" multiple>
                                        @foreach($products as $key=>$product)
                                            <option value="{{$product->id}}">{{$product->main_product}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary  save-button" id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Periods</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-loan-period-create')
                        <div class="hstack gap-2 mb-2 flex-wrap mb-4">
                            <button type="button" class="btn btn-primary add-new" id="addButton">Add New Period
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Period</th>
                            <th scope="col">Name</th>
                            <th scope="col">Visible Products</th>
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
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.loan_period.index')}}",
                columns: [{
                    data: 'id',
                    name: 'id'
                },
                    {
                        data: 'period',
                        name: 'period'
                    },
                    {
                        data: 'type',
                        name: 'type'
                    },
                    {
                        data: 'visible_products',
                        name: 'visible_products'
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

        $(document).ready(function() {
            // Initialize the select2 plugin if needed
            $('.js-select2').select2();

            // Listen for changes to the #type select element
            $('#type').on('change', function() {
                var type = $(this).val();

                if (type === 'daily') {
                    // Disable the option with value "micro"
                    $('#visible_product option').each(function() {
                        if ($(this).text().toLowerCase() === 'micro') {
                            $(this).prop('disabled', true);
                        }
                    });
                } else {
                    // Enable all options if the selected type is not "daily"
                    $('#visible_product option').each(function() {
                        $(this).prop('disabled', false);
                    });
                }

                // Refresh the select2 plugin to reflect changes
                $('#visible_product').trigger('change');
            });
        });


        $(document).on('click', '#addButton', function (e) {
            e.preventDefault();
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('.modal-title').text('Create New Loan Period');
            $('#submitForm').attr('action', "{{route('admin.loan_period.store')}}");
            $('#submitForm input[name="_method"]').remove();
            $('#visible_product').val(null).trigger('change'); // Clear Select2 value
        });

        $(document).on('click', '.btnEdit', function (e) {
            e.preventDefault();
            var id = $(this).data('id');
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('.modal-title').text('Edit Loan Period');
            $('.save-button').addClass('btn-success').text('Update');
            $.ajax({
                url: '/admin/loan/loan_period/' + id + '/edit',
                method: 'get',
                dataType: 'json',
                success: function (res) {
                    $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                    $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                    $('#submitForm').attr('action', '{{ route('admin.loan_period.update', '') }}/' + res.id);

                    $('#period').val(res.period);
                    setTimeout(function (){
                        $('#type').val((res.type.toLowerCase())).trigger('change');
                    },250);
                    $.each(res.visible_products, function (index, value) {
                        $('#visible_product').val(function (index, currentValue) {
                            currentValue = currentValue || [];
                            currentValue.push(value.main_product_id);
                            return currentValue;
                        });
                    });
                    setTimeout(function (){
                        $('#visible_product').trigger('change');
                    },500);
                    $('#periodModal').modal('show');
                },
                error: function (res) {
                    console.log('error');
                    console.log(res);
                }
            });
        });
        $('.js-select2').select2();
    </script>
@endsection
