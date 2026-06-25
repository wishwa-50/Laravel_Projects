@extends('layouts.master')
@section('title')
    Charges Types
@endsection
@section('css')
    <link href="{{ URL::asset('build/libs/aos/aos.css') }}" rel="stylesheet">
@endsection
@section('content')

    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.admin')
        @endslot
        @slot('li_2')
            Loan
        @endslot
        @slot('title')
            Charges Types
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel"  data-bs-backdrop="static" id="loanChargeModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Charge</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.loan_charges_types.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Charge<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="loan_charge" name="loan_charge" placeholder="Charge Type">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Visible Product<span class="text-danger">*</span></label>
                                    <select class="form-select js-select2" name="visible_product[]" id="visible_product" multiple>
                                        @foreach($products as $key=>$product)
                                            <option value="{{$product->id}}">{{$product->main_product}}</option>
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
                    <h4 class="card-title mb-0 flex-grow-1">Charges Types</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-loan-charges_types-create')
                        <div class="hstack gap-2 mb-2 flex-wrap mb-4">
                            <button type="button" class="btn btn-primary add-new" id="addButton">Add New Charge
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Name</th>
                            <th scope="col">Products</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Updated At</th>
                            <th scope="col" style="width: 250px;">Action</th>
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
    {{--            <script src="https://code.jquery.com/jquery-3.6.0.min.js"--}}
    {{--                    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>--}}
    <script src="{{ URL::asset('build/libs/aos/aos.js') }}"></script>
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/pages/animation-aos.init.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>

    <script>
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.loan_charges_types.index')}}",
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'loan_charge', name: 'loan_charge'},
                    {data: 'visible_products', name: 'visible_products'},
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
        $(document).on('click', '#addButton', function (e) {
            $('#submitForm')[0].reset();
            $('.modal-title').text('Create New Loan Charge');
            $('#submitForm').attr('action', "{{route('admin.loan_charges_types.store')}}");
            $('#submitForm input[name="_method"]').remove();
            $('#visible_product').val(null).trigger('change'); // Clear Select2 value
        });

        $(document).on('click', '.btn-edit', function (e) {
            e.preventDefault();
            var id = $(this).data('id')
            $.ajax({
                url: '/admin/loan/loan_charges_types/' + id + '/edit',
                method: 'get',
                dataType: 'json',
                success: function (res) {
                    $('#submitForm').attr('method', 'POST');
                    if (!$('#submitForm input[name="_method"]').length) {
                        $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                    }
                    $('#submitForm').attr('action', '{{ route('admin.loan_charges_types.update', '') }}/' + res.id);
                    $('#loan_charge').val(res.loan_charge);

                    var productValues = res.product.map(function(item) {
                        return item.main_product_id;
                    });

                    $('#visible_product').val(productValues).trigger('change');
                },
                error: function (res) {
                    console.log('error');
                    console.log(res);
                }
            });
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#modelTitle').text('Edit Loan Charge');
            $('.save-button').addClass('btn-success').text('Update');
            $('#loanChargeModal').modal('show');
        });
    </script>
@endsection
