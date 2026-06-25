@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.products')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.products')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Product</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.finance_products.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Product Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="product_name" name="product_name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Product Code <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="product_code" name="product_code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Product Type <span
                                            class="text-danger">*</span></label>
                                    <select name="product_type" id="product_type" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="1">Raw Materials</option>
                                        <option value="2">Finish Goods</option>
                                        <option value="3">Consumables</option>
                                        <option value="4">Fixed Asset</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Cost Amount <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="cost_amount" name="cost_amount">
                                </div>
                            </div>
                            <div class="col-md-6 notAFixedAsset">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Sales Amount <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="sales_amount" name="sales_amount">
                                </div>
                            </div>
                            <div class="col-md-6 notAFixedAsset">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Minimum Qty <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="minimum_qty" name="minimum_qty">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Unit Type <span
                                            class="text-danger">*</span></label>
                                    <select name="unit_type" id="unit_type" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="g">g</option>
                                        <option value="Kg">Kg</option>
                                        <option value="l">l</option>
                                        <option value="ml">ml</option>
                                        <option value="Pcs">Pcs</option>
                                        <option value="Other">Other</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Inventory GL Account <span
                                            class="text-danger">*</span></label>
                                    <select name="inventory_gl_id" id="inventory_gl_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($inventoryGls as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 notAFixedAsset">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">COGS GL Account <span
                                            class="text-danger">*</span></label>
                                    <select name="cogs_gl_id" id="cogs_gl_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($cogsGls as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6 notAFixedAsset">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Sales Revenue GL Account <span
                                            class="text-danger">*</span></label>
                                    <select name="sales_gl_id" id="sales_gl_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($salesGls as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="tax_applicable"
                                        name="tax_applicable">
                                    <label class="form-check-label" for="tax_applicable">
                                        Tax Applicable
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="modal-footer">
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.products')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-finance_products-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Product
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Product Name</th>
                                <th scope="col">Product Code</th>
                                <th scope="col">Product Type</th>
                                <th scope="col">Cost Amount</th>
                                <th scope="col"> Sales Amount</th>
                                <th scope="col">Minimum Qty </th>
                                <th scope="col">Unit Type</th>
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
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.finance_products.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'product_name',
                        name: 'product_name'
                    },
                    {
                        data: 'product_code',
                        name: 'product_code'
                    },
                    {
                        data: 'product_type',
                        name: 'product_type'
                    },
                    {
                        data: 'cost_amount',
                        name: 'cost_amount'
                    },
                    {
                        data: 'sales_amount',
                        name: 'sales_amount'
                    },
                    {
                        data: 'minimum_qty',
                        name: 'minimum_qty'
                    },
                    {
                        data: 'unit_type',
                        name: 'unit_type'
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
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.finance_products.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', true);
                });
                $('#product_name').val(data.product_name);
                $('#product_code').val(data.product_code);
                $('#product_type').val(data.product_type).trigger('change');
                $('#cost_amount').val(data.cost_amount);
                $('#sales_amount').val(data.sales_amount);
                $('#minimum_qty').val(data.minimum_qty);
                $('#unit_type').val(data.unit_type).select2();
                $('#inventory_gl_id').val(data.inventory_gl_id).select2();
                $('#cogs_gl_id').val(data.cogs_gl_id).select2();
                $('#sales_gl_id').val(data.sales_gl_id).select2();
                $('#tax_applicable').prop('checked', data.tax_applicable);
                inventoryGl(data.product_type, data.inventory_gl_id);

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        $(document).on('click', '.btn-edit', function() {
            try {
                $('.modal-footer').show();
                var data = $(this).data('data');
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.finance_products.update', '') }}/' + data.id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                $('#product_name').val(data.product_name);
                $('#product_code').val(data.product_code);
                $('#product_type').val(data.product_type).trigger('change');
                $('#cost_amount').val(data.cost_amount);
                $('#sales_amount').val(data.sales_amount);
                $('#minimum_qty').val(data.minimum_qty);
                $('#unit_type').val(data.unit_type).select2();
                $('#inventory_gl_id').val(data.inventory_gl_id).select2();
                $('#cogs_gl_id').val(data.cogs_gl_id).select2();
                $('#sales_gl_id').val(data.sales_gl_id).select2();
                $('#tax_applicable').prop('checked', data.tax_applicable);
                inventoryGl(data.product_type, data.inventory_gl_id);

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('change', '#product_type', function() {
            var selectedValue = $(this).val();
            if (selectedValue === '4') {
                $('.notAFixedAsset').hide();
            } else {
                $('.notAFixedAsset').show();
            }
            inventoryGl(selectedValue);
        });

        function inventoryGl(selectedValue, value) {
            $.ajax({
                url: '{{ route('finance.finance_products.get_products_gl_accounts') }}',
                type: 'GET',
                data: {
                    'product_type': selectedValue
                },
                success: function(result) {
                    $('#inventory_gl_id').empty();
                    $('#inventory_gl_id').append($("<option />").val("").text("@lang('translation.choose')"));
                    $.each(result.data, function(key, val) {
                        if (val.id == value) {
                            $('#inventory_gl_id').append($("<option selected />").val(val.id).text(val
                                .name));
                        } else {
                            $('#inventory_gl_id').append($("<option />").val(val.id).text(val
                                .name));
                        }
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error:', error);
                }
            });
        }
    </script>
@endsection
