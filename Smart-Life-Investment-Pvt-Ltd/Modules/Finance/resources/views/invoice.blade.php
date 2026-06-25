@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.invoices')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.invoices')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xxl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Invoice</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.invoice.store') }}">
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
                                    <label for="-name" class="col-form-label">Invoice No. <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="invoice_no" name="invoice_no"
                                        value="{{ $invoice_no }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Invoice Date. <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control flatpickr-input" data-provider="flatpickr"
                                        data-alt-input="false" name="invoice_date" id="invoice_date"
                                        placeholder="Invoice Date">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Customer <span
                                            class="text-danger">*</span></label>
                                    <select name="customer_id" id="customer_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($customers as $key => $customer)
                                            <option value="{{ $customer->id }}" data-contact="{{ $customer->contact_no }}"
                                                data-address="{{ $customer->address }}">{{ $customer->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Customer Contact <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="customer_contact"
                                        name="customer_contact">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Customer Address <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="customer_address"
                                        name="customer_address">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Customer GL Account <span
                                            class="text-danger">*</span></label>
                                    <input type="hidden" class="form-control" id="gl_id" name="gl_id">
                                    <input type="text" class="form-control" id="gl_name" name="gl_name" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Invoiced By <span
                                            class="text-danger">*</span></label>
                                    <input type="hidden" name="created_by" id="created_by"
                                        value="{{ auth()->user()->id }}">
                                    <input type="text" class="form-control"
                                        value="{{ auth()->user()->name }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Due Date</label>
                                    <input type="text" class="form-control flatpickr-input" data-provider="flatpickr"
                                        data-alt-input="true" name="due_date" id="due_date" placeholder="Due Date">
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
                                                    data-amount="{{ $item->sales_amount }}"
                                                    data-unit_type="{{ $item->unit_type }}"
                                                    data-tax_applicable="{{ $item->tax_applicable }}"
                                                    data-remaining_qty="{{ $item->remaining_qty }}">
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
                                        <input type="text" class="form-control text-center" aria-label="Shipping Fee"
                                            aria-describedby="shipping_fee" id="qty_0" name="qty[]">
                                        <div class="input-group-append">
                                            <span class="input-group-text" id="unit_type_0">&nbsp;</span>
                                        </div>
                                        <input type="hidden" id="remaining_qty_0" name="remaining_qty[]">
                                    </div>
                                </div>

                                <div class="col-md-1">
                                    <div class="form-group">
                                        <input type="text" class="form-control text-center" id="amount_0"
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
                                        <button type="button" class="btn btn-danger btn-sm remove-row">-</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <hr>
                        <div class="row form-row mb-3">
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="total_fee_span">Total Items Fee</span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Total Items Fee"
                                        aria-describedby="total_fee_span" name="total_fee" id="total_fee" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group mb-3">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="shipping_fee_span">Shipping Fee <span
                                                class="text-danger">*</span></span>
                                    </div>
                                    <input type="text" class="form-control" aria-label="Shipping Fee"
                                        aria-describedby="shipping_fee_span" name="shipping_fee" id="shipping_fee"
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.invoices')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-invoice-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Invoice
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Invoice Number</th>
                                {{-- <th scope="col">Branch</th> --}}
                                <th scope="col">Customer</th>
                                <th scope="col">GL Account</th>
                                <th scope="col">Total Qty</th>
                                <th scope="col">Total Amount </th>
                                <th scope="col">Paid Amount</th>
                                <th scope="col">Approved/Reject By</th>
                                <th scope="col">Approved/Reject At</th>
                                <th scope="col">Paid</th>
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

            flatpickr("#invoice_date", {
                altInput: false,
                altFormat: "F j, Y",
                dateFormat: "Y-m-d",
                defaultDate: "{{ date('Y-m-d') }}",
                minDate: "today",
                maxDate: "today",
            });

            flatpickr("#due_date", {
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
                ajax: "{{ route('finance.invoice.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'invoice_no',
                        name: 'invoice_no'
                    },
                    // {
                    //     data: 'branch',
                    //     name: 'branch'
                    // },
                    {
                        data: 'customer',
                        name: 'customer'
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
                        data: 'paid_amount',
                        name: 'paid_amount'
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
                        data: 'paid_status',
                        name: 'paid_status'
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
            $('#submitForm').attr('action', '{{ route('finance.invoice.store') }}');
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
                $('#invoice_no').val(data.invoice_no);
                flatpickr("#invoice_date", {
                    altInput: false,
                    altFormat: "F j, Y",
                    dateFormat: "Y-m-d",
                    defaultDate: data.invoice_date,
                });
                $('#customer_id').val(data.customer_id).trigger('change');
                $('#due_date').val(data.due_date);
                $('#tax_rate').val(data.tax_rate);
                $('#total_fee').val(data.total_fee);
                $('#shipping_fee').val(data.shipping_fee);
                $('#sub_total').val(parseFloat(data.total_fee) + parseFloat(data.shipping_fee));
                $('#tax').val(data.tax);
                $('#total_amount').val(data.total_amount);

                $('#rows-container .form-row').not(':first').remove();

                if (data.details.length > 0) {
                    $('#item_0').val(data.details[0].item_id);
                    $('#description_0').val(data.details[0].description);
                    $('#qty_0').val(data.details[0].quantity);
                    $('#amount_0').val(data.details[0].item.cost_amount);
                    $('#unit_type_0').empty().text(data.details[0].item.unit_type);
                    $('#gross_amount_0').val(data.details[0].amount);
                    $('#tax_amount_0').val(data.details[0].tax_amount);
                }

                $.each(data.details, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#item_' + index).val(entry.item_id);
                        $('#description_' + index).val(entry.description);
                        $('#qty_' + index).val(entry.quantity);
                        $('#amount_' + index).val(entry.item.cost_amount);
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
                $('#submitForm').attr('action', '{{ route('finance.invoice.update', '') }}/' + data.id);

                $('#branch_id').val(data.branch_id).select2();
                $('#invoice_no').val(data.invoice_no);
                flatpickr("#invoice_date", {
                    altInput: false,
                    altFormat: "F j, Y",
                    dateFormat: "Y-m-d",
                    defaultDate: data.invoice_date,
                    minDate: "today",
                });
                $('#customer_id').val(data.customer_id).trigger('change');
                $('#gl_id').val(data.gl_id).trigger('change');
                $('#due_date').val(data.due_date);
                $('#tax_rate').val(data.tax_rate);
                $('#total_fee').val(data.total_fee);
                $('#shipping_fee').val(data.shipping_fee);
                $('#sub_total').val(parseFloat(data.total_fee) + parseFloat(data.shipping_fee));
                $('#tax').val(data.tax);
                $('#total_amount').val(data.total_amount);

                $('#rows-container .form-row').not(':first').remove();

                if (data.details.length > 0) {
                    $('#item_0').val(data.details[0].item_id);
                    $('#description_0').val(data.details[0].description);
                    $('#qty_0').val(data.details[0].quantity);
                    $('#amount_0').val(data.details[0].item.cost_amount);
                    $('#unit_type_0').empty().text(data.details[0].item.unit_type);
                    $('#gross_amount_0').val(data.details[0].amount);
                    $('#tax_amount_0').val(data.details[0].tax_amount);

                    var remaining_qty = $('#item_0 option:selected').data('remaining_qty');
                    $('#remaining_qty_0').val(remaining_qty);
                }

                $.each(data.details, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#item_' + index).val(entry.item_id);
                        $('#description_' + index).val(entry.description);
                        $('#qty_' + index).val(entry.quantity);
                        $('#amount_' + index).val(entry.item.cost_amount);
                        $('#unit_type_' + index).empty().text(entry.item.unit_type);
                        $('#gross_amount_' + index).val(entry.amount);
                        $('#tax_amount_' + index).val(entry.tax_amount);

                        var remaining_qty = $('#item_' + index + ' option:selected').data('remaining_qty');
                        $('#remaining_qty_' + index).val(remaining_qty);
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
            handleApprovalNew('/finance/invoice/approve', id, 'approval');
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/invoice/reject', id, 'reject');
        });

        $(document).ready(function() {
            $(document).on('input', '[id^="amount_"], [id^="qty_"]', calculateGrossAmount);
            $(document).on('change', '[id^="item_"]', setProductAmount);
            $(document).on('change', '[id="tax_rate"]', calculateGrossAmount);
            $(document).on('change', '[id="shipping_fee"]', calculateTotalGrossAmount);
        });

        function calculateGrossAmount() {
            var index = $(this).attr('id').split('_')[1];

            var amount = parseFloat($('#amount_' + index).val()) || 0;
            var qty = parseFloat($('#qty_' + index).val()) || 0;
            var remainingQty = parseFloat($('#remaining_qty_' + index).val()) || 0

            if (qty > remainingQty) {
                $('#qty_' + index).val('');
                qty = 0;
                $('#qty_' + index).attr('placeholder', 'Remaining Qty: ' + remainingQty);
            }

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
            var remaining_qty = $('#item_' + index + ' option:selected').data('remaining_qty');

            $('#amount_' + index).val(amount);
            $('#unit_type_' + index).text(unit_type);
            $('#remaining_qty_' + index).val(remaining_qty);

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

            $('#total_fee').val(totalGrossAmount.toFixed(2));
            var shipping_fee = $('#shipping_fee').val() || 0;

            var subTotal = totalGrossAmount + parseFloat(shipping_fee);
            $('#sub_total').val(subTotal.toFixed(2));
            $('#tax').val(totalTaxAmount.toFixed(2));
            var grandTotalAmount = subTotal + totalTaxAmount;
            $('#total_amount').val(grandTotalAmount.toFixed(2));
        }

        $('#customer_id').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            var contact = $(this).find(':selected').data('contact');
            var address = $(this).find(':selected').data('address');

            $.ajax({
                url: '/finance/customer/getGlAccount/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#gl_id').val(result.id);
                    $('#gl_name').val(result.name);
                    $('#customer_contact').val(contact);
                    $('#customer_address').val(address);

                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });
    </script>
@endsection
