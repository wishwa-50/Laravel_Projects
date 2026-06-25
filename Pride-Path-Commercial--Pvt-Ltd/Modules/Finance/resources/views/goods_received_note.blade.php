@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.goodsreceivednote')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.goodsreceivednote')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xxl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Goods Received Note</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.goods_received_note.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">GRN No <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="grn_no" name="grn_no"
                                        value="{{ $grn_no }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">GRN Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control flatpickr-input" data-provider="flatpickr"
                                        data-alt-input="false" name="grn_date" id="grn_date" placeholder="GRN Date">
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
                                    <label for="-name" class="col-form-label">Supplier GL Account <span
                                            class="text-danger">*</span></label>
                                    <input type="hidden" class="form-control" id="gl_id" name="gl_id">
                                    <input type="text" class="form-control" id="gl_name" name="gl_name" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Purchase Order <span
                                            class="text-danger">*</span></label>
                                    <select name="po_id" id="po_id" class="form-control js-select2">
                                        
                                    </select>
                                    <input type="text" class="form-control" id="po_id_input" name="" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bill No <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="bill_no" name="bill_no">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Tax Rate <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="tax_rate" name="tax_rate" readonly>
                                </div>
                            </div>
                            <div class="col-md-8">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Description <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="reference" name="reference">
                                </div>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" value="1" id="is_partial_grn"
                                        name="is_partial_grn">
                                    <label class="form-check-label" for="is_partial_grn">
                                        is Partial GRN
                                    </label>
                                </div>
                            </div>
                        </div>
                        <hr />
                        <div class="po-selected-div">
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="type" class="col-form-label">Item <span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">Amount <span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">Req. Qty <span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">Receive Qty <span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>
                                {{-- <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">Discount </label>
                                        <input type="text" class="form-control" id="discount_0" name="discount[]">
                                    </div>
                                </div> --}}

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">Gross Amount <span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">ORA</label>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">URA</label>
                                    </div>
                                </div>
                                <div class="col-md-1 plus-btn-div my-2">

                                </div>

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
                                        <input type="text" class="form-control" id="amount_0" name="amount[]">
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="request_qty_0"
                                            name="request_qty[]" readonly>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="qty_0" name="qty[]">
                                        <input type="hidden" id="balance_qty_0" name="balance_qty[]">
                                    </div>
                                </div>
                                {{-- <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">Discount </label>
                                        <input type="text" class="form-control" id="discount_0" name="discount[]">
                                    </div>
                                </div> --}}

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="text" class="form-control text-right" id="gross_amount_0"
                                            name="gross_amount[]" readonly>
                                        <input type="hidden" class="form-control" id="tax_amount_0"
                                            name="tax_amount[]">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <input class="form-check-input" type="checkbox" id="ora_0" name="ora[]">
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <input class="form-check-input" type="checkbox" id="ula_0" name="ula[]">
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
                        <div class="row form-row2 mb-3 po-selected-div">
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
                                        <span class="input-group-text" id="shipping_cost_span">Shipping Cost <span
                                                class="text-danger">*</span></span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Shipping Cost"
                                        aria-describedby="shipping_cost_span" name="shipping_cost" id="shipping_cost"
                                        value="0" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="sub_total_span">Sub Total</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Sub Total"
                                        aria-describedby="sub_total_span" name="sub_total" id="sub_total" readonly>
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
                        <div class="row">
                            <div class="col-md-4 mb-2 form-group tax">
                                <label for="tax_gl_id" class="form-label">Tax GL Account<span class="text-danger">
                                        *</span></label>
                                <select name="tax_gl_id" id="tax_gl_id" class="form-control js-select2">
                                    <option value="">Choose</option>
                                    @foreach ($taxGls as $key => $gl)
                                        <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-4 mb-2 form-group shipping_cost">
                                <label for="shipping_gl_id" class="form-label">Shipping Cost GL Account<span
                                        class="text-danger">
                                        *</span></label>
                                <select name="shipping_gl_id" id="shipping_gl_id" class="form-control js-select2">
                                    <option value="">Choose</option>
                                    @foreach ($shippingCostGls as $key => $gl)
                                        <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
                        </div>
                    </form>
                    <div>
                        <ul>
                            <li>ORA - over received allowed</li>
                            <li>URA - under received allowed</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.goodsreceivednote')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-goods_received_note-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Goods Received Note
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Branch</th>
                                <th scope="col">Supplier</th>
                                <th scope="col">GL Account</th>
                                <th scope="col">Bill No</th>
                                <th scope="col">Reference</th>
                                <th scope="col">Total Qty</th>
                                <th scope="col">Gross Amount </th>
                                <th scope="col">Paid Status </th>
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

            flatpickr("#grn_date", {
                altInput: false,
                altFormat: "F j, Y",
                dateFormat: "Y-m-d",
                defaultDate: "{{ date('Y-m-d') }}",
                maxDate: "today",
            });
            $('.po-selected-div').hide();
            checkBox();
            $(document).on('change', '[id^=ora_], [id^=ula_]', checkBox);

            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.goods_received_note.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'branch',
                        name: 'branch'
                    },
                    {
                        data: 'supplier',
                        name: 'supplier'
                    },
                    {
                        data: 'gl_account',
                        name: 'gl_account'
                    },
                    {
                        data: 'bill_no',
                        name: 'bill_no'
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
                        data: 'paid_status',
                        name: 'paid_status'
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
            $('#submitForm').attr('action', '{{ route('finance.goods_received_note.store') }}');
            $('.plus-btn-div').show();
            $('#po_id_input').hide();
            $('#rows-container .form-row').hide();
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('.plus-btn-div').hide();

                $('#grn_no').val(data.grn_no);
                flatpickr("#grn_date", {
                    altInput: false,
                    altFormat: "F j, Y",
                    dateFormat: "Y-m-d",
                    defaultDate: data.grn_date,
                    maxDate: "today",
                });
                $('#supplier_id').val(data.supplier_id).trigger('change');
                $('#gl_id').val(data.gl_id).trigger('change');
                $('#po_id').parent().find('.select2-container').hide();
                $('#po_id').hide();
                $('#po_id_input').val(data.po.po_no).show();
                $('#bill_no').val(data.bill_no);
                $('#tax_rate').val(data.tax_rate);
                $('#reference').val(data.reference);
                $('#total_cost').val(data.total_cost);
                $('#shipping_cost').val(data.shipping_cost);
                $('#sub_total').val(parseFloat(data.total_cost) + parseFloat(data.shipping_cost));
                $('#tax').val(data.tax);
                $('#total_amount').val(data.total_amount);
                $('#tax_gl_id').val(data.tax_gl_id).select2();
                $('#shipping_gl_id').val(data.shipping_gl_id).select2();

                $('#rows-container .form-row').not(':first').remove();

                if (data.goods_received_note_details.length > 0) {
                    $('#item_0').val(data.goods_received_note_details[0].item_id);
                    $('#amount_0').val(data.goods_received_note_details[0].item.cost_amount);
                    $('#request_qty_0').val(data.goods_received_note_details[0].request_qty);
                    $('#qty_0').val(data.goods_received_note_details[0].qty);
                    $('#discount_0').val(data.goods_received_note_details[0].discount);
                    $('#gross_amount_0').val(data.goods_received_note_details[0].amount);
                    if (data.goods_received_note_details[0].ora){
                        $('#ora_0').val(data.goods_received_note_details[0].ora);
                        $('#ora_0').prop('checked', true);
                    }
                    if (data.goods_received_note_details[0].ula){
                        $('#ula_0').val(data.goods_received_note_details[0].ula);
                        $('#ula_0').prop('checked', true);
                    }
                }

                $.each(data.goods_received_note_details, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#item_' + index).val(entry.item_id);
                        $('#amount_' + index).val(entry.item.cost_amount);
                        $('#request_qty_' + index).val(entry.request_qty);
                        $('#qty_' + index).val(entry.qty);
                        $('#discount_' + index).val(entry.discount);
                        $('#gross_amount_' + index).val(entry.amount);
                        if (entry.ora){
                            $('#ora_' + index).val(entry.ora);
                            $('#ora_' + index).prop('checked', true);
                        }
                        if (entry.ula){
                            $('#ula_' + index).val(entry.ula);
                            $('#ula_' + index).prop('checked', true);
                        }
                    }
                });
                $('#rows-container .form-row').show();
                $('.po-selected-div').show();
                $('[id^="amount_"]').trigger('change');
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
                $('#submitForm').attr('action', '{{ route('finance.goods_received_note.update', '') }}/' + data
                .id);

                $('#grn_no').val(data.grn_no);
                flatpickr("#grn_date", {
                    altInput: false,
                    altFormat: "F j, Y",
                    dateFormat: "Y-m-d",
                    defaultDate: data.grn_date,
                    maxDate: "today",
                });
                $('#supplier_id').val(data.supplier_id).trigger('change');
                $('#gl_id').val(data.gl_id).trigger('change');
                $('#po_id').parent().find('.select2-container').hide();
                $('#po_id').hide();
                $('#po_id_input').val(data.po.po_no).show();
                $('#bill_no').val(data.bill_no);
                $('#tax_rate').val(data.tax_rate);
                $('#reference').val(data.reference);
                $('#total_cost').val(data.total_cost);
                $('#shipping_cost').val(data.shipping_cost);
                $('#sub_total').val(parseFloat(data.total_cost) + parseFloat(data.shipping_cost));
                $('#tax').val(data.tax);
                $('#total_amount').val(data.total_amount);
                $('#tax_gl_id').val(data.tax_gl_id).select2();
                $('#shipping_gl_id').val(data.shipping_gl_id).select2();

                $('#rows-container .form-row').not(':first').remove();

                if (data.goods_received_note_details.length > 0) {
                    $('#item_0').val(data.goods_received_note_details[0].item_id);
                    $('#amount_0').val(data.goods_received_note_details[0].item.cost_amount);
                    $('#request_qty_0').val(data.goods_received_note_details[0].request_qty);
                    $('#qty_0').val(data.goods_received_note_details[0].qty);
                    $('#discount_0').val(data.goods_received_note_details[0].discount);
                    $('#gross_amount_0').val(data.goods_received_note_details[0].amount);
                    if (data.goods_received_note_details[0].ora){
                        $('#ora_0').val(data.goods_received_note_details[0].ora);
                        $('#ora_0').prop('checked', true);
                    }
                    if (data.goods_received_note_details[0].ula){
                        $('#ula_0').val(data.goods_received_note_details[0].ula);
                        $('#ula_0').prop('checked', true);
                    }
                }

                $.each(data.goods_received_note_details, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#item_' + index).val(entry.item_id);
                        $('#amount_' + index).val(entry.item.cost_amount);
                        $('#request_qty_' + index).val(entry.request_qty);
                        $('#qty_' + index).val(entry.qty);
                        $('#discount_' + index).val(entry.discount);
                        $('#gross_amount_' + index).val(entry.amount);
                        if (entry.ora){
                            $('#ora_' + index).val(entry.ora);
                            $('#ora_' + index).prop('checked', true);
                        }
                        if (entry.ula){
                            $('#ula_' + index).val(entry.ula);
                            $('#ula_' + index).prop('checked', true);
                        }
                    }
                });

                $('#rows-container .form-row').find('.js-select2').select2();
                $('#rows-container .form-row').show();
                $('.po-selected-div').show();
                $('[id^="amount_"]').trigger('change');
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                    $('#discount_0').prop('disabled', false);

                    $.each(data.goods_received_note_details, function(index) {
                        $('#discount_' + index).prop('disabled', false);
                    });
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/goods_received_note/approve', id, 'approval');
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/goods_received_note/reject', id);
        });

        $(document).ready(function() {
            function calculateGrossAmount() {
                var index = $(this).attr('id').split('_')[1];

                var amount = parseFloat($('#amount_' + index).val()) || 0;
                var qty = parseFloat($('#qty_' + index).val()) || 0;
                var request_qty = parseFloat($('#request_qty_' + index).val()) || 0;
                var discount = parseFloat($('#discount_' + index).val()) || 0;
                var ora = $('#ora_' + index).val() || 0;
                var ula = $('#ula_' + index).val() || 0;

                var balance_qty = request_qty - qty;
                $('#balance_qty_' + index).val(balance_qty);

                if (ora != 1) {
                    if (balance_qty < 0) {
                        qty = request_qty;
                        $('#qty_' + index).val(request_qty);
                    }
                }
                if (ula != 1) {
                    if (balance_qty > 0) {
                        qty = request_qty;
                        $('#qty_' + index).val(request_qty);
                    }
                }

                var grossAmount = (amount * qty) - discount;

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

                console.log('totalGrossAmount', totalGrossAmount);


                $('#total_cost').val(totalGrossAmount.toFixed(2));
                var shipping_cost = $('#shipping_cost').val() || 0;

                var subTotal = totalGrossAmount + parseFloat(shipping_cost);
                $('#sub_total').val(subTotal.toFixed(2));
                $('#tax').val(totalTaxAmount.toFixed(2));
                var grandTotalAmount = subTotal + totalTaxAmount;
                $('#total_amount').val(grandTotalAmount.toFixed(2));

                if (totalTaxAmount > 0) {
                    $('.tax').show();
                } else {
                    $('.tax').hide();
                }

                if (shipping_cost > 0) {
                    $('.shipping_cost').show();
                } else {
                    $('.shipping_cost').hide();
                }

            }

            $(document).on('change', '[id^="amount_"], [id^="qty_"], [id^="discount_"]', calculateGrossAmount);
            $(document).on('change', '[id^="item_"]', setProductAmount);
            $(document).on('change', '[id="tax_rate"]', calculateGrossAmount);
            $(document).on('change', '[id="shipping_cost"]', calculateTotalGrossAmount);

            $('#supplier_id').change(function(e) {
                e.preventDefault();
                var id = $(this).val();

                $.ajax({
                    url: '/finance/supplier/getGls/' + id,
                    method: 'get',
                    dataType: 'json',
                    success: function(result) {
                        console.log(result);
                        $('#gl_id').val(result.id);
                        $('#gl_name').val(result.name);

                        getPoNumbers(id);
                    },
                    error: function(result) {
                        console.log('error', result);
                    }
                });
            });

            function getPoNumbers(id) {
                $.ajax({
                    url: '/finance/purchase_order/getPos/' + id,
                    method: 'GET',
                    dataType: 'json',
                    success: function(result) {
                        console.log(result);
                        $('#po_id').empty();
                        $('#po_id').append($("<option />").val("").text("@lang('translation.choose')"));
                        $.each(result, function(key, val) {
                            $('#po_id').append($("<option />").val(val.id).text(val.po_no));
                        });
                    },
                    error: function(result) {
                        console.log('error', result);
                    }
                });
            }

            $('#po_id').change(function(e) {
                e.preventDefault();
                var id = $(this).val();

                $.ajax({
                    url: '/finance/purchase_order/getPoItems/' + id,
                    method: 'GET',
                    dataType: 'json',
                    success: function(data) {

                        $('#tax_rate').val(data.tax_rate);
                        $('#shipping_cost').val(data.shipping_cost_blns);

                        $('#rows-container .form-row').not(':first').remove();

                        if (data.purchase_order_detail.length > 0) {
                            $('#item_0').val(data.purchase_order_detail[0].item_id).trigger('change');
                            $('#amount_0').val(data.purchase_order_detail[0].unit_price);
                            $('#request_qty_0').val(data.purchase_order_detail[0].grn_blns);
                            // $('#qty_0').val(data.purchase_order_detail[0].qty);
                            calculateGrossAmount.call($('#amount_0'));
                        }


                        $.each(data.purchase_order_detail, function(index, entry) {
                            if (index > 0) {
                                cloneARow(index);
                                $('#item_' + index).val(entry.item_id).trigger('change');
                                $('#amount_' + index).val(entry.unit_price);
                                $('#request_qty_' + index).val(entry.qty);
                                // $('#qty_' + index).val(entry.qty);
                                calculateGrossAmount.call($('#amount_' + index));
                            }
                        });

                        $('#rows-container .form-row').show();
                        $('.po-selected-div').show();

                    },
                    error: function(result) {
                        console.log('error', result);
                    }
                });
            });
        });

        function checkBox() {
            $('[id^="ora_"], [id^="ula_"]').each(function() {
                let rowIndex = $(this).attr('id').split('_')[1];
                let oraCheckbox = $('#ora_' + rowIndex);
                let ulaCheckbox = $('#ula_' + rowIndex);

                if (oraCheckbox.is(':checked')) {
                    ulaCheckbox.prop('checked', false).val(0);
                    oraCheckbox.val(1);
                } else {
                    oraCheckbox.val(0);
                }

                if (ulaCheckbox.is(':checked')) {
                    oraCheckbox.prop('checked', false).val(0);
                    ulaCheckbox.val(1);
                } else {
                    ulaCheckbox.val(0);
                }
            });
            $('[id^="amount_"]').trigger('change');
        }
    </script>
@endsection
