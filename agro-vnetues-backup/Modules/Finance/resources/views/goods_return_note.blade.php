@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.goodsreturnnote')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.goodsreturnnote')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Goods Return Note</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.goods_return_note.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Return Note No <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="bill_no" name="bill_no"
                                        value="{{ $returnNoteNo }}">
                                </div>
                            </div>
                            <div class="col-md-4">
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
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">GRN Should Return <span
                                            class="text-danger">*</span></label>
                                    <select name="grn_should_return" id="grn_should_return" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($grns as $key => $grn)
                                            <option value="{{ $grn->id }}">{{ $grn->bill_no }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Tax Rate <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="tax_rate" name="tax_rate">
                                </div>
                            </div>
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Reason <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="reason" name="reason">
                                </div>
                            </div> --}}
                            {{-- <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">GL Account Credit <span
                                            class="text-danger">*</span></label>
                                    <select name="gl_account_credit" id="gl_account_credit" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($gls as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}

                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Description <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="reference" name="reference">
                                </div>
                            </div>

                        </div>
                        <hr />
                        <div class="label-row row mb-0">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="type" class="col-form-label">Item</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="amount" class="col-form-label">Amount</label>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for="qty" class="col-form-label">Receive Qty</label>
                                </div>
                            </div>
                            <div class="col-md-1">
                                <div class="form-group">
                                    <label for="qty" class="col-form-label">Return Qty</label>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="gross_amount" class="col-form-label">Gross Amount</label>
                                </div>
                            </div>
                            {{-- <div class="col-md-2">
                                <div class="form-group">
                                    <label for="serial_no" class="col-form-label">Serial No</label>
                                </div>
                            </div> --}}
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="gross_amount" class="col-form-label">Return Reason</label>
                                </div>
                            </div>
                            <div class="col-md-1 plus-btn-div">
                            </div>
                        </div>
                        <div id="rows-container">
                            <div class="row form-row mb-3">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <select name="item[]" id="item_0" class="form-control">
                                            <option value="">Choose</option>
                                            @foreach ($items as $key => $item)
                                                <option value="{{ $item->id }}" data-amount="{{ $item->cost_amount }}"
                                                    data-unit_type="{{ $item->unit_type }}"
                                                    data-tax_applicable="{{ $item->tax_applicable }}">
                                                    {{ $item->product_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="amount_0" name="amount[]" readonly>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="available_qty_0"
                                            name="available_qty[]" readonly>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="qty_0" name="qty[]">
                                        <input type="hidden" class="form-control" id="old_qty_0" name="old_qty[]">
                                    </div>
                                </div>


                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="gross_amount_0"
                                            name="gross_amount[]" readonly>
                                        <input type="hidden" class="form-control" id="tax_amount_0"
                                            name="tax_amount[]">
                                    </div>
                                </div>
                                {{-- <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="serial_no_0" name="serial_no[]">
                                    </div>
                                </div> --}}
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <select name="reason_id[]" id="reason_id_0" class="form-control">
                                            <option value="">Choose</option>
                                            @foreach ($reasons as $key => $reason)
                                                <option value="{{ $reason->id }}"
                                                    data-amount="{{ $reason->cost_amount }}">
                                                    {{ $reason->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-1 plus-btn-div my-2">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-success btn-sm add-row">+</button>
                                        <button type="button" class="btn btn-danger btn-sm remove-row">-</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div class="row form-row mb-3">
                            <div class="col-md-3">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_cost_span">Total Items Cost</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Total Items Cost"
                                        aria-describedby="total_cost_span" name="total_cost" id="total_cost" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="tax_span">Tax</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Tax"
                                        aria-describedby="tax_span" name="tax" id="tax" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_amount_span">Grand Total</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Grand Total"
                                        aria-describedby="total_amount_span" name="total_amount" id="total_amount"
                                        readonly>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.goodsreturnnote')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-goods_return_note-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Goods Return Note
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Supplier</th>
                                <th scope="col">GL Account</th>
                                <th scope="col">Bill No</th>
                                <th scope="col">GRN Bill No</th>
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
                ajax: "{{ route('finance.goods_return_note.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'supplier.name',
                        name: 'supplier_id'
                    },
                    {
                        data: 'supplier.gl_account.name',
                        name: 'supplier.gl_account.name'
                    },
                    {
                        data: 'bill_no',
                        name: 'bill_no'
                    },
                    {
                        data: 'grn.bill_no',
                        name: 'grn.bill_no'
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
            $('#submitForm').attr('action', '{{ route('finance.goods_return_note.store') }}');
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

                $('#bill_no').val(data.bill_no);
                $('#supplier_id').val(data.supplier_id).select2();
                $('#grn_should_return').val(data.grn_should_return).select2();
                $('#tax_rate').val(data.tax_rate);
                // $('#gl_account_credit').val(data.gl_account_credit).trigger('change');
                $('#reference').val(data.reference);
                $('#total_cost').val(data.total_cost);
                $('#tax').val(data.tax);
                $('#total_amount').val(data.total_amount);

                $('#rows-container .form-row').not(':first').remove();

                if (data.goods_return_note_details.length > 0) {
                    $('#item_0').val(data.goods_return_note_details[0].item_id);
                    $('#amount_0').val(data.goods_return_note_details[0].item.cost_amount);
                    $('#available_qty_0').val(data.goods_return_note_details[0].received_qty);
                    $('#qty_0').val(data.goods_return_note_details[0].qty);
                    $('#gross_amount_0').val(data.goods_return_note_details[0].amount);
                    $('#tax_amount_0').val(data.goods_return_note_details[0].tax_amount);
                    $('#serial_no_0').val(data.goods_return_note_details[0].serial_no);
                    $('#reason_id_0').val(data.goods_return_note_details[0].reason_id);
                }

                $.each(data.goods_return_note_details, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#item_' + index).val(entry.item_id);
                        $('#amount_' + index).val(entry.item.cost_amount);
                        $('#available_qty_' + index).val(entry.item.received_qty);
                        $('#qty_' + index).val(entry.qty);
                        $('#gross_amount_' + index).val(entry.amount);
                        $('#tax_amount_' + index).val(entry.tax_amount);
                        $('#serial_no_' + index).val(entry.serial_no);
                        $('#reason_id_' + index).val(entry.reason_id);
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
                $('#submitForm').attr('action', '{{ route('finance.goods_return_note.update', '') }}/' + data.id);

                $('#bill_no').val(data.bill_no);
                $('#supplier_id').val(data.supplier_id).select2();
                $('#grn_should_return').val(data.grn_should_return).trigger('change');
                $('#tax_rate').val(data.tax_rate);
                // $('#gl_account_credit').val(data.gl_account_credit).trigger('change');
                $('#reference').val(data.reference);
                $('#total_cost').val(data.total_cost);
                $('#tax').val(data.tax);
                $('#total_amount').val(data.total_amount);

                $('#rows-container .form-row').not(':first').remove();

                if (data.goods_return_note_details.length > 0) {
                    $('#item_0').val(data.goods_return_note_details[0].item_id);
                    $('#amount_0').val(data.goods_return_note_details[0].item.cost_amount);
                    $('#available_qty_0').val(data.goods_return_note_details[0].received_qty);
                    $('#qty_0').val(data.goods_return_note_details[0].qty);
                    $('#old_qty_0').val(data.goods_return_note_details[0].qty);
                    $('#gross_amount_0').val(data.goods_return_note_details[0].amount);
                    $('#tax_amount_0').val(data.goods_return_note_details[0].tax_amount);
                    $('#serial_no_0').val(data.goods_return_note_details[0].serial_no);
                    $('#reason_id_0').val(data.goods_return_note_details[0].reason_id);
                }

                $.each(data.goods_return_note_details, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#item_' + index).val(entry.item_id);
                        $('#amount_' + index).val(entry.item.cost_amount);
                        $('#available_qty_' + index).val(entry.item.received_qty);
                        $('#qty_' + index).val(entry.qty);
                        $('#old_qty_' + index).val(entry.qty);
                        $('#gross_amount_' + index).val(entry.amount);
                        $('#tax_amount_' + index).val(entry.tax_amount);
                        $('#serial_no_' + index).val(entry.serial_no);
                        $('#reason_id_' + index).val(entry.reason_id);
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
            handleApprovalNew('/finance/goods_return_note/approve', id, 'approval');
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/goods_return_note/reject', id, 'reject');
        });

        $(document).ready(function() {
            function calculateGrossAmount() {
                var index = $(this).attr('id').split('_')[1];

                var amount = parseFloat($('#amount_' + index).val()) || 0;
                var qty = parseFloat($('#qty_' + index).val()) || 0;
                var available_qty = parseFloat($('#available_qty_' + index).val()) || 0;

                if (qty > available_qty) {

                    $('#qty_' + index).val(available_qty);

                    var grossAmount = amount * available_qty;
                } else {
                    var grossAmount = amount * qty;
                }
                $('#gross_amount_' + index).val(grossAmount.toFixed(2));

                var taxApplicable = $('#item_' + index + ' option:selected').data('tax_applicable');
                var taxRate = $('#tax_rate').val();
                if (taxApplicable == 1) {
                    var taxAmount = (grossAmount * taxRate) / 100;
                    $('#tax_amount_' + index).val(taxAmount.toFixed(2));
                }
                calculateTotalGrossAmount();

            }

            function setProductAmount() {
                var index = $(this).attr('id').split('_')[1];

                var amount = $('#item_' + index + ' option:selected').data('amount');

                $('#amount_' + index).val(amount);

                calculateGrossAmount.call($('#amount_' + index));

            }

            function calculateTotalGrossAmount() {
                var totalGrossAmount = 0;
                var totalTaxAmount = 0;

                $('[id^="gross_amount_"]').each(function() {
                    var grossAmount = parseFloat($(this).val()) || 0;
                    totalGrossAmount += grossAmount;
                });

                $('[id^="tax_amount_"]').each(function() {
                    var taxAmount = parseFloat($(this).val()) || 0;
                    totalTaxAmount += taxAmount;
                });

                $('#total_cost').val(totalGrossAmount.toFixed(2));
                $('#tax').val(totalTaxAmount.toFixed(2));
                var grandTotalAmount = totalGrossAmount + totalTaxAmount;
                $('#total_amount').val(grandTotalAmount.toFixed(2));
            }

            $(document).on('change', '[id^="amount_"], [id^="qty_"]', calculateGrossAmount);
            $(document).on('change', '[id^="item_"]', setProductAmount);
            $(document).on('change', '[id="tax_rate"]', calculateGrossAmount);

            $('#grn_should_return').change(function(e) {
                e.preventDefault();
                var id = $(this).val();
                getGrnProducts(id);
            });

            function getGrnProducts(id) {
                $.ajax({
                    url: '/finance/goods_received_note/getItems/' + id,
                    method: 'GET',
                    dataType: 'json',
                    success: function(data) {
                        let productArray = [];
                        $('#rows-container .form-row').not(':first').remove();
                        $('#tax_rate').val(data[0].tax_rate);
    
                        let $itemDropdown = $('#item_0');
                        $itemDropdown.empty().append('<option value="">Chooose</option>'); // Clear existing options

                        $.each(data, function(index, entry) {
                            let option = `<option value="${entry.id}" 
                                            data-amount="${entry.cost_amount}" 
                                            data-unit_type="${entry.unit_type}" 
                                            data-tax_applicable="${entry.tax_applicable}">
                                            ${entry.name}
                                        </option>`;
                            $itemDropdown.append(option);

                            if (index === 0) {
                                $itemDropdown.val(entry.id).trigger('change');
                                $('#available_qty_0').val(entry.available_qty);
                                calculateGrossAmount.call($('#amount_0'));
                            } else {
                                cloneARow(index);
                                $('#item_' + index).val(entry.id).trigger('change');
                                $('#available_qty_' + index).val(entry.available_qty);
                                calculateGrossAmount.call($('#amount_' + index));
                            }
                        });
    
                        $('#rows-container .form-row').show();
    
                    },
                    error: function(result) {
                        console.log('error', result);
                    }
                });
            }
        });


        $('#supplier_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();

            $.ajax({
                url: '/finance/supplier/getGls/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#gl_account_credit').val(result.id).trigger('change');
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
            grns(id);
        });

        function grns(id) {
            $.ajax({
                url: '/finance/supplier/getGrns/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#grn_should_return').empty();
                    $("#grn_should_return ").append($("<option />").val("").text("@lang('translation.choose')"));
                    $.each(result, function(key, val) {
                        $("#grn_should_return").append($("<option />").val(val.id).text(val.bill_no));
                    });

                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        }

        // $('#grn_should_return').change(function(e) {
        //     e.preventDefault();
        //     var id = $(this).val();

        //     $.ajax({
        //         url: '/finance/goods_received_note/getItems/' + id,
        //         method: 'get',
        //         dataType: 'json',
        //         success: function(result) {
        //             console.log(result);
        //             $('select[name="item[]"]').first().empty();
        //             $('select[name="item[]"]').first().append($("<option />").val("").text("@lang('translation.choose')"));
        //             $.each(result, function(key, val) {
        //                 $('select[name="item[]"]').first().append($("<option />").val(val.id).text(val.name).data('amount', val.amount));
        //             });               },
        //         error: function(result) {
        //             console.log('error', result);
        //         }
        //     });
        // });
    </script>
@endsection
