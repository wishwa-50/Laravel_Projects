@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.stockadjustin')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.stockadjustin')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Stock Adjust In</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.stock_adjust_in.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Type <span
                                            class="text-danger">*</span></label>
                                    <select name="type" id="type" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="1">Increament</option>
                                        <option value="2">Decreament</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Supplier <span
                                            class="text-danger">*</span></label>
                                    <select name="supplier_id" id="supplier_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($suppliers as $key => $supplier)
                                            <option value="{{ $supplier->id }}">{{ $supplier->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">GL Account :<span
                                            class="text-danger">*</span></label>
                                    <select name="gl_id" id="gl_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($gls as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Description <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="reference" name="reference">
                                </div>
                            </div>

                        </div>
                        <hr />
                        <div id="rows-container">
                            <div class="row form-row mb-3">
                                <div class="col-md-5">
                                    <div class="form-group">
                                        <label for="type" class="col-form-label">Item <span
                                                class="text-danger">*</span></label>
                                        <select name="item[]" id="item_0" class="form-control">
                                            <option value="">Choose</option>
                                            @foreach ($items as $key => $item)
                                                <option value="{{ $item->id }}" data-amount="{{ $item->cost_amount }}">
                                                    {{ $item->product_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">Amount <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="amount_0" name="amount[]">
                                    </div>
                                </div>


                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">Qty <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="qty_0" name="qty[]">
                                    </div>
                                </div>


                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">Gross Amount </label>
                                        <input type="text" class="form-control" id="gross_amount_0"
                                            name="gross_amount[]" readonly>
                                    </div>
                                </div>
                                {{-- <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">Serial No</label>
                                        <input type="text" class="form-control" id="serial_no_0" name="serial_no[]">
                                    </div>
                                </div> --}}
                                <div class="col-md-1 plus-btn-div my-2">
                                    <div class="form-group">
                                        <label for="" class="col-form-label"> </label>
                                        <button type="button" class="btn btn-success btn-sm add-row">+</button>
                                        <button type="button" class="btn btn-danger btn-sm remove-row">-</button>
                                    </div>
                                </div>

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
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.stockadjustin')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-stock_adjust_in-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Stock Adjust In
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Reference</th>
                                <th scope="col">Total Qty</th>
                                <th scope="col">Gross Amount </th>
                                <th scope="col">Approved/Reject By</th>
                                <th scope="col">Approved/Reject At</th>
                                <th scope="col">Status</th>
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
                ajax: "{{ route('finance.stock_adjust_in.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'reference',
                        name: 'reference'
                    },
                    {
                        data: 'total_qty',
                        name: 'total_qty'
                    },
                    {
                        data: 'total_amount',
                        name: 'total_amount'
                    },
                    {
                        data: 'approved_by',
                        name: 'approved_by'
                    },
                    {
                        data: 'approved_date',
                        name: 'approved_date'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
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
            $('#submitForm').attr('action', '{{ route('finance.stock_adjust_in.store') }}');
            $('.plus-btn-div').show();
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('.plus-btn-div').hide();

                $('#type').val(data.type).select2();
                $('#gl_id').val(data.gl_id).select2();
                $('#reference').val(data.reference);
                $('#supplier_id').val(data.supplier_id).select2();

                $('#rows-container .form-row').not(':first').remove();

                if (data.stock_adjust_in_detail.length > 0) {
                    $('#item_0').val(data.stock_adjust_in_detail[0].item_id).select2();
                    $('#amount_0').val(data.stock_adjust_in_detail[0].item.cost_amount);
                    $('#qty_0').val(data.stock_adjust_in_detail[0].qty);
                    $('#gross_amount_0').val(data.stock_adjust_in_detail[0].amount);
                    $('#serial_no_0').val(data.stock_adjust_in_detail[0].serial_no);
                }

                $.each(data.stock_adjust_in_detail, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#item_' + index).val(entry.item_id).select2();
                        $('#amount_' + index).val(entry.item.cost_amount);
                        $('#qty_' + index).val(entry.qty);
                        $('#gross_amount_' + index).val(entry.amount);
                        $('#serial_no_' + index).val(entry.serial_no);
                    }
                });

                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', true);
                });

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-edit', function() {
            try {
                $('.modal-footer').show();
                var data = $(this).data('data');
                $('.plus-btn-div').show();
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.stock_adjust_in.update', '') }}/' + data.id);

                $('#type').val(data.type).select2();
                $('#gl_id').val(data.gl_id).select2();
                $('#reference').val(data.reference);
                $('#supplier_id').val(data.supplier_id).select2();

                $('#rows-container .form-row').not(':first').remove();

                if (data.stock_adjust_in_detail.length > 0) {
                    $('#item_0').val(data.stock_adjust_in_detail[0].item_id).select2();
                    $('#amount_0').val(data.stock_adjust_in_detail[0].item.cost_amount);
                    $('#qty_0').val(data.stock_adjust_in_detail[0].qty);
                    $('#gross_amount_0').val(data.stock_adjust_in_detail[0].amount);
                    $('#serial_no_0').val(data.stock_adjust_in_detail[0].serial_no);
                }

                $.each(data.stock_adjust_in_detail, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#item_' + index).val(entry.item_id).select2();
                        $('#amount_' + index).val(entry.item.cost_amount);
                        $('#qty_' + index).val(entry.qty);
                        $('#gross_amount_' + index).val(entry.amount);
                        $('#serial_no_' + index).val(entry.serial_no);
                    }
                });

                $('#rows-container .form-row').find('.js-select2').select2();

                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/stock_adjust_in/approve', id, 'approval');
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/stock_adjust_in/reject', id, 'reject');
        });

        $(document).ready(function() {
            function calculateGrossAmount() {
                var index = $(this).attr('id').split('_')[1];

                var amount = parseFloat($('#amount_' + index).val()) || 0;
                var qty = parseFloat($('#qty_' + index).val()) || 0;

                var grossAmount = amount * qty;

                $('#gross_amount_' + index).val(grossAmount.toFixed(2));
            }

            function setProductAmount() {
                var index = $(this).attr('id').split('_')[1];

                var amount = $('#item_' + index + ' option:selected').data('amount');

                $('#amount_' + index).val(amount);

                calculateGrossAmount.call($('#amount_' + index));

            }

            $(document).on('input', '[id^="amount_"], [id^="qty_"]', calculateGrossAmount);
            $(document).on('change', '[id^="item_"]', setProductAmount);
        });

        $('#supplier_id').on('change', function(e) {
            e.preventDefault();
            var id = $(this).val();

            $.ajax({
                url: '/finance/stock_adjust_in/getSupplierProducts/' + id,
                method: 'GET',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#item_0').empty();
                    $("#item_0 ").append($("<option />").val("").text("@lang('translation.choose')"));
                    $.each(result, function(key, val) {
                        $("#item_0").append($("<option />").val(val.id).attr("data-amount", val
                            .cost_amount).text(val.product_name));
                    });
                },
                error: function(err) {
                    console.log('error', err);
                }
            });
        });

        $('#type').on('change', function(e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                url: '/finance/stock_adjust_in/getGls/' + id,
                method: 'GET',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#gl_id').empty();
                    $("#gl_id").append($("<option />").val("").text("@lang('translation.choose')"));
                    $.each(result, function(key, val) {
                        $("#gl_id").append($("<option />").val(val.id).text(val.name));
                    });
                },
                error: function(err) {
                    console.log('error', err);
                }
            });
        });
    </script>
@endsection
