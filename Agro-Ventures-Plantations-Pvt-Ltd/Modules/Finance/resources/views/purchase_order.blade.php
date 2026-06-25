@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.purchaseorders')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.purchaseorders')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xxl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Purchase Order</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.purchase_order.store') }}">
                        @csrf
                        <div class="row">
                            @if (auth()->user()->hasRole('super_admin'))
                                <div class="col-md-4">
                                    <div class="form-group">
                                        <label for="-name" class="col-form-label">Branch <span
                                                class="text-danger">*</span></label>
                                        <select name="branch_id" id="branch_id" class="form-control js-select2">
                                            <option value="">Choose</option>
                                            @foreach ($branches as $key => $branch)
                                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">PO No. <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="po_no" name="po_no"
                                        value="{{ $po_no }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">PO Date. <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control flatpickr-input" data-provider="flatpickr"
                                        data-alt-input="false" name="po_date" id="po_date" placeholder="PO Date">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Supplier <span
                                            class="text-danger">*</span></label>
                                    <select name="supplier_id" id="supplier_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($suppliers as $key => $supplier)
                                            <option value="{{ $supplier->id }}" data-contact="{{ $supplier->contact_no }}"
                                                data-address="{{ $supplier->address }}">{{ $supplier->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Supplier Contact <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="supplier_contact"
                                        name="supplier_contact">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Supplier Address <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="supplier_address"
                                        name="supplier_address">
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
                                    <label for="-name" class="col-form-label">Delivery Address <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="delivery_address"
                                        name="delivery_address">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Requested By <span
                                            class="text-danger">*</span></label>
                                    <input type="hidden" name="created_by" id="created_by"
                                        value="{{ auth()->user()->id }}">
                                    <input type="text" class="form-control"
                                        value="{{ auth()->user()->name }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Expected Delivery Date</label>
                                    <input type="text" class="form-control flatpickr-input" data-provider="flatpickr"
                                        data-alt-input="true" name="delivery_date" id="delivery_date"
                                        placeholder="Expected Delivery Date">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Terms of Payment <span
                                            class="text-danger">*</span></label>
                                    <select name="terms_of_payment_id" id="terms_of_payment_id"
                                        class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($terms_of_payments as $key => $terms_of_payment)
                                            <option value="{{ $terms_of_payment->id }}">{{ $terms_of_payment->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Currency <span
                                            class="text-danger">*</span></label>
                                    <select name="currency" id="currency" class="form-control js-select2">
                                        <option value="LKR">LKR</option>
                                        <option value="USD">USD</option>
                                        <option value="EUR">EUR</option>
                                        <option value="GBP">GBP</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Shipping Method <span
                                            class="text-danger">*</span></label>
                                    <select name="shipping_method_id" id="shipping_method_id"
                                        class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($shipping_methods as $key => $shipping_method)
                                            <option value="{{ $shipping_method->id }}">{{ $shipping_method->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Tax Rate </label>
                                    <input type="text" class="form-control" id="tax_rate" name="tax_rate">
                                </div>
                            </div>
                        </div>
                        <hr>
                        <div>
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group text-center">
                                        <label for="type" class="col-form-label">Item<span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group text-center">
                                        <label for="type" class="col-form-label">Description<span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group text-center">
                                        <label for="qty" class="col-form-label">Qty <span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group text-center">
                                        <label for="amount" class="col-form-label">Unit Price <span
                                                class="text-danger">*</span></label>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group text-center">
                                        <label for="amount" class="col-form-label">Gross Amount </label>
                                    </div>
                                </div>
                                <div class="col-md-1 plus-btn-div my-2">
                                </div>

                            </div>
                        </div>
                        <div id="rows-container">
                            <div class="row form-row mb-3">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <select name="item[]" id="item_0" class="form-control">
                                            <option value="">Choose</option>
                                            @foreach ($items as $key => $item)
                                                <option value="{{ $item->id }}"
                                                    data-amount="{{ $item->cost_amount }}"
                                                    data-unit_type="{{ $item->unit_type }}"
                                                    data-tax_applicable="{{ $item->tax_applicable }}">
                                                    {{ $item->product_code }} - {{ $item->product_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4">
                                    <div class="form-group">
                                        <input type="text" class="form-control" id="description_0"
                                            name="description[]">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="input-group mb-3">
                                        <input type="text" class="form-control text-center" aria-label="Shipping Cost"
                                            aria-describedby="shipping_cost" id="qty_0" name="qty[]">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="unit_type_0">&nbsp;</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <input type="text" class="form-control text-center amount" id="amount_0"
                                            name="amount[]">
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <input type="text" class="form-control text-right" id="gross_amount_0"
                                            name="gross_amount[]" readonly>
                                        <input type="hidden" class="form-control" id="tax_amount_0"
                                            name="tax_amount[]">
                                    </div>
                                </div>
                                <div class="col-md-1 plus-btn-div my-2">
                                    <div class="form-group">
                                        <button type="button" class="btn btn-success btn-sm add-row">+</button>
                                        <button type="button" class="btn btn-danger btn-sm remove-po-row">-</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <hr>
                        <div class="row form-row2 mb-3">
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_cost_span">Total Items Cost</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Total Items Cost"
                                        aria-describedby="total_cost_span" name="total_cost" id="total_cost" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="shipping_cost_span">Shipping Cost <span
                                                class="text-danger">*</span></span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Shipping Cost"
                                        aria-describedby="shipping_cost_span" name="shipping_cost" id="shipping_cost"
                                        value="0">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="sub_total_span">Sub Total</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Sub Total"
                                        aria-describedby="sub_total_span" name="sub_total" id="sub_total" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="tax_span">Tax</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Tax"
                                        aria-describedby="tax_span" name="tax" id="tax" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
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
                        <hr>
                        <div class="row form-row3 mb-3">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="terms_and_conditions" class="col-form-label">Terms And Conditions</label>
                                    <ol>
                                        <li>Payment Terms: Payment is due 30 days from the invoice date. A late fee of 2%
                                            per month will be charged on overdue invoices.</li>
                                        <li>Delivery: Delivery of goods must be completed by the expected delivery date
                                            unless otherwise agreed upon.</li>
                                        <li>Inspection and Acceptance: Buyer reserves the right to inspect all goods upon
                                            receipt. If goods are damaged or not as ordered, they must be returned within 7
                                            days of receipt.</li>
                                        <li>Warranties: Supplier warrants that the goods provided are of merchantable
                                            quality, free from defects, and conform to the specifications provided.</li>
                                        <li>Shipping Costs: Any additional shipping costs incurred due to special handling
                                            or expedited shipping will be the responsibility of the buyer unless otherwise
                                            agreed.</li>
                                        <li>Force Majeure: Supplier will not be held responsible for delays due to
                                            circumstances beyond their control, including natural disasters, strikes, or
                                            government actions.</li>
                                        <li>Governing Law: This purchase order will be governed by and construed in
                                            accordance with the laws of [State/Country].</li>
                                    </ol>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.purchaseorders')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-purchase_order-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Purchase Order
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">PO Number</th>
                                <th scope="col">Branch</th>
                                <th scope="col">Supplier</th>
                                <th scope="col">GL Account</th>
                                <th scope="col">Total Qty</th>
                                <th scope="col">Gross Amount </th>
                                <th scope="col">Approved/Reject By</th>
                                <th scope="col">Approved/Reject At</th>
                                <th scope="col">Status </th>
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

            flatpickr("#po_date", {
                altInput: false,
                altFormat: "F j, Y",
                dateFormat: "Y-m-d",
                defaultDate: "{{ date('Y-m-d') }}",
                minDate: "today",
                maxDate: "today",
            });

            flatpickr("#delivery_date", {
                altInput: false,
                altFormat: "F j, Y",
                dateFormat: "Y-m-d",
                minDate: "today",
            });


            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.purchase_order.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'po_no',
                        name: 'po_no'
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
            $('#submitForm').attr('action', '{{ route('finance.purchase_order.store') }}');
            $('.plus-btn-div').show();
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
            $('[id^=unit_type_]').html('&nbsp;');
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('.plus-btn-div').hide();

                $('#branch_id').val(data.branch_id).select2();
                $('#po_no').val(data.po_no);
                flatpickr("#po_date", {
                    altInput: false,
                    altFormat: "F j, Y",
                    dateFormat: "Y-m-d",
                    defaultDate: data.po_date,
                });
                $('#supplier_id').val(data.supplier_id).trigger('change');
                $('#gl_id').val(data.gl_id).trigger('change');
                $('#delivery_address').val(data.delivery_address);
                $('#delivery_date').val(data.delivery_date);
                $('#terms_of_payment_id').val(data.terms_of_payment_id).select2();
                $('#currency').val(data.currency).select2();
                $('#shipping_method_id').val(data.shipping_method_id).select2();
                $('#tax_rate').val(data.tax_rate);
                $('#total_cost').val(data.total_cost);
                $('#shipping_cost').val(data.shipping_cost);
                $('#sub_total').val(parseFloat(data.total_cost) + parseFloat(data.shipping_cost));
                $('#tax').val(data.tax);
                $('#total_amount').val(data.total_amount);

                $('#rows-container .form-row').not(':first').remove();

                if (data.purchase_order_detail.length > 0) {
                    $('#item_0').val(data.purchase_order_detail[0].item_id);
                    $('#amount_0').val(data.purchase_order_detail[0].item.cost_amount);
                    $('#description_0').val(data.purchase_order_detail[0].description);
                    $('#qty_0').val(data.purchase_order_detail[0].qty);
                    $('#unit_type_0').empty().text(data.purchase_order_detail[0].item.unit_type);
                    $('#gross_amount_0').val(data.purchase_order_detail[0].amount);
                    $('#tax_amount_0').val(data.purchase_order_detail[0].tax_amount);
                }

                $.each(data.purchase_order_detail, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#item_' + index).val(entry.item_id);
                        $('#amount_' + index).val(entry.item.cost_amount);
                        $('#description_' + index).val(entry.description);
                        $('#qty_' + index).val(entry.qty);
                        $('#unit_type_' + index).empty().text(entry.item.unit_type);
                        $('#gross_amount_' + index).val(entry.amount);
                        $('#tax_amount_' + index).val(entry.tax_amount);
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
                $('#submitForm').attr('action', '{{ route('finance.purchase_order.update', '') }}/' + data.id);

                $('#branch_id').val(data.branch_id).select2();
                $('#po_no').val(data.po_no);
                flatpickr("#po_date", {
                    altInput: false,
                    altFormat: "F j, Y",
                    dateFormat: "Y-m-d",
                    defaultDate: data.po_date,
                    minDate: "today",
                });
                $('#supplier_id').val(data.supplier_id).trigger('change');
                $('#gl_id').val(data.gl_id).trigger('change');
                $('#delivery_address').val(data.delivery_address);
                $('#delivery_date').val(data.delivery_date);
                $('#terms_of_payment_id').val(data.terms_of_payment_id).select2();
                $('#currency').val(data.currency).select2();
                $('#shipping_method_id').val(data.shipping_method_id).select2();
                $('#tax_rate').val(data.tax_rate);
                $('#total_cost').val(data.total_cost);
                $('#shipping_cost').val(data.shipping_cost);
                $('#sub_total').val(parseFloat(data.total_cost) + parseFloat(data.shipping_cost));
                $('#tax').val(data.tax);
                $('#total_amount').val(data.total_amount);

                $('#rows-container .form-row').not(':first').remove();

                if (data.purchase_order_detail.length > 0) {
                    $('#item_0').val(data.purchase_order_detail[0].item_id);
                    $('#amount_0').val(data.purchase_order_detail[0].item.cost_amount);
                    $('#description_0').val(data.purchase_order_detail[0].description);
                    $('#qty_0').val(data.purchase_order_detail[0].qty);
                    $('#unit_type_0').empty().text(data.purchase_order_detail[0].item.unit_type);
                    $('#gross_amount_0').val(data.purchase_order_detail[0].amount);
                    $('#tax_amount_0').val(data.purchase_order_detail[0].tax_amount);
                }

                $.each(data.purchase_order_detail, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#item_' + index).val(entry.item_id);
                        $('#amount_' + index).val(entry.item.cost_amount);
                        $('#description_' + index).val(entry.description);
                        $('#qty_' + index).val(entry.qty);
                        $('#unit_type_' + index).empty().text(entry.item.unit_type);
                        $('#gross_amount_' + index).val(entry.amount);
                        $('#tax_amount_' + index).val(entry.tax_amount);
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
            handleApprovalNew('/finance/purchase_order/approve', id, 'approval');
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/purchase_order/reject', id, 'reject');
        });

        $(document).ready(function() {
            $(document).on('input', '[id^="amount_"], [id^="qty_"]', calculateGrossAmount);
            $(document).on('change', '[id^="item_"]', setProductAmount);
            $(document).on('change', '[id="tax_rate"]', calculateGrossAmount);
            $(document).on('change', '[id="shipping_cost"]', calculateTotalGrossAmount);
            $(document).on('keyup', '.amount', calculateGrossAmount);
        });

        function calculateGrossAmount() {
            var index = $(this).attr('id').split('_')[1];

            var amount = parseFloat($('#amount_' + index).val()) || 0;
            var qty = parseFloat($('#qty_' + index).val()) || 0;

            var grossAmount = amount * qty;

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
            var unit_type = $('#item_' + index + ' option:selected').data('unit_type');

            $('#amount_' + index).val(amount);
            $('#unit_type_' + index).text(unit_type);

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
            var shipping_cost = $('#shipping_cost').val() || 0;

            var subTotal = totalGrossAmount + parseFloat(shipping_cost);
            $('#sub_total').val(subTotal.toFixed(2));
            $('#tax').val(totalTaxAmount.toFixed(2));
            var grandTotalAmount = subTotal + totalTaxAmount;
            $('#total_amount').val(grandTotalAmount.toFixed(2));
        }

        $('#supplier_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            var contact = $(this).find(':selected').data('contact');
            var address = $(this).find(':selected').data('address');

            $.ajax({
                url: '/finance/supplier/getGls/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#gl_id').val(result.id);
                    $('#gl_name').val(result.name);
                    $('#supplier_contact').val(contact);
                    $('#supplier_address').val(address);

                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });

        let fields = ['item', 'description', 'qty', 'unit_type', 'amount', 'gross_amount', 'tax_amount']; // Dynamic field names

        function reindexRows(fields) {
            $('#rows-container .form-row').each(function(index) {
                fields.forEach(field => {
                    updateElementId($(this), field, index);
                });
            });
        }

        function updateElementId(row, baseName, index) {
            let element = row.find(`[name="${baseName}[]"], [id^="${baseName}_"]`);
            if (element.length) {
                element.attr('id', `${baseName}_${index}`);
            }
        }

        $(document).on('click', '.remove-po-row', function() {
            removeRow($(this).closest('.form-row'));
            $('.amount').trigger('keyup');
        });

        function removeRow(row) {
            if ($('.form-row').length > 1) {
                row.remove();
                reindexRows(fields);
            }
        }

    </script>
@endsection
