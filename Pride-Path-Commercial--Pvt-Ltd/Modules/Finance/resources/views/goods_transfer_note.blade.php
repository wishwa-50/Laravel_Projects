@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.goodstransfernote')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.goodstransfernote')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Goods Transfer Note</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.goods_transfer_note.store') }}">
                        @csrf

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">From Branch <span
                                            class="text-danger">*</span></label>
                                    <select name="from_branch" id="from_branch" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="{{ auth()->user()->branch_id }}" selected>{{ auth()->user()->branch->name }}</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">To Branch <span
                                            class="text-danger">*</span></label>
                                    <select name="to_branch" id="to_branch" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($branches as $key => $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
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
                        </div>
                        <hr />
                        <div id="rows-container">
                            <div class="row form-row mb-3">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="type" class="col-form-label">Item <span
                                                class="text-danger">*</span></label>
                                        <select name="item[]" id="item_0" class="form-control">
                                            <option value="">Choose</option>
                                            @foreach ($items as $key => $item)
                                                <option value="{{ $item->id }}" data-available_qty="{{ $item->remaining_qty }}">
                                                    {{ $item->product_name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">Amount <span
                                                class="text-danger">*</span></label>
                                        <select name="amount[]" id="amount_0" class="form-control">
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="amount" class="col-form-label">Available Qty <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="available_qty_0"
                                            name="available_qty[]" readonly>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.goodstransfernote')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-goods_transfer_note-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Goods Transfer Note
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">From Branch</th>
                                <th scope="col">To Branch</th>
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
                ajax: "{{ route('finance.goods_transfer_note.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'from_branch.name',
                        name: 'from_branch_id'
                    },
                    {
                        data: 'to_branch.name',
                        name: 'to_branch_id'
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
            $('#submitForm').attr('action', '{{ route('finance.goods_transfer_note.store') }}');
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

                $('#from_branch').val(data.from_branch_id).select2();
                getTransferItems(data.from_branch_id, data);
                $('#to_branch').val(data.to_branch_id).select2();
                $('#supplier_id').val(data.supplier_id).select2();

                $('#rows-container .form-row').not(':first').remove();

                if (data.goods_transfer_note_details.length > 0) {
                    $('#item_0').val(data.goods_transfer_note_details[0].item_id);
                    $('#amount_0').val(data.goods_transfer_note_details[0].unit_price);
                    $('#available_qty_0').val(data.goods_transfer_note_details[0].available_qty);
                    $('#qty_0').val(data.goods_transfer_note_details[0].qty);
                    $('#gross_amount_0').val(data.goods_transfer_note_details[0].amount);
                    $('#serial_no_0').val(data.goods_transfer_note_details[0].serial_no);
                }

                $.each(data.goods_transfer_note_details, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#item_' + index).val(entry.item_id);
                        $('#amount_' + index).val(entry.unit_price);
                        $('#available_qty_' + index).val(entry.available_qty);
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
                $('#submitForm').attr('action', '{{ route('finance.goods_transfer_note.update', '') }}/' + data.id);

                $('#from_branch').val(data.from_branch_id).select2();
                getTransferItems(data.from_branch_id, data);
                $('#to_branch').val(data.to_branch_id).select2();
                $('#supplier_id').val(data.supplier_id).select2();

                $('#rows-container .form-row').not(':first').remove();

                if (data.goods_transfer_note_details.length > 0) {
                    $('#item_0').val(data.goods_transfer_note_details[0].item_id);
                    $('#amount_0').val(data.goods_transfer_note_details[0].unit_price);
                    $('#available_qty_0').val(data.goods_transfer_note_details[0].available_qty);
                    $('#qty_0').val(data.goods_transfer_note_details[0].qty);
                    $('#gross_amount_0').val(data.goods_transfer_note_details[0].amount);
                    $('#serial_no_0').val(data.goods_transfer_note_details[0].serial_no);
                }

                $.each(data.goods_transfer_note_details, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#item_' + index).val(entry.item_id);
                        $('#amount_' + index).val(entry.unit_price);
                        $('#available_qty_' + index).val(entry.available_qty);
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
            handleApprovalNew('/finance/goods_transfer_note/approve', id, 'approval');
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApprovalNew('/finance/goods_transfer_note/reject', id, 'reject');
        });

        $(document).ready(function() {
            function calculateGrossAmount() {
                var index = $(this).attr('id').split('_')[1];

                var amount = parseFloat($('#amount_' + index).val()) || 0;
                var qty = parseFloat($('#qty_' + index).val()) || 0;
                var available_qty = parseFloat($('#available_qty_' + index).val()) || 0;
                if (qty > available_qty) {
                    $('#qty_' + index).val(available_qty);
                    qty = available_qty;
                }

                var grossAmount = amount * qty;

                $('#gross_amount_' + index).val(grossAmount.toFixed(2));
            }

            function setProductAmount() {
                var index = $(this).attr('id').split('_')[1];
                var item_id = $('#item_' + index + ' option:selected').val();
                getPrice(index, item_id);
            }

            function setProductAvailableQty() {
                var index = $(this).attr('id').split('_')[1];
                var item_id = $('#item_' + index + ' option:selected').val();
                var amount = $('#amount_' + index + ' option:selected').val();

                $.ajax({
                    url: '{{ route('finance.finance_products.get_available_qty') }}',
                    type: 'GET',
                    data: {
                        item_id: item_id,
                        cost_price: amount
                    },
                    success: function(response) {
                        console.log(response);
                        $('#available_qty_' + index).val(response.available_qty);

                        calculateGrossAmount.call($('#amount_' + index));
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching items:', error);
                    }
                });

            }

            $(document).on('input', '[id^="qty_"]', calculateGrossAmount);
            $(document).on('change', '[id^="item_"]', setProductAmount);
            $(document).on('change', '[id^="amount_"]', setProductAvailableQty);

            $('#from_branch').on('change', function() {
                var selectedBranchId = $(this).val();
                $.ajax({
                    url: '{{ route('finance.goods_transfer_note.get_items') }}',
                    type: 'GET',
                    data: {
                        branch_id: selectedBranchId
                    },
                    success: function(data) {
                        $('#item_0').empty();
                        $('#item_0').append('<option value="">Select Item</option>');
                        $.each(data, function(index, item) {
                            $('#item_0').append('<option value="' + item.id +
                                '" data-amount="' + item.cost_amount +
                                '" data-available_qty="' + item.available_qty +
                                '">' + item.product_name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        console.error('Error fetching items:', error);
                    }
                });
            });
        });

        function getPrice(index, item_id, price = null) {
            $.ajax({
                url: '{{ route('finance.finance_products.get_prices') }}',
                type: 'GET',
                data: {
                    item_id: item_id
                },
                success: function(response) {
                    console.log(response);
                    $('#amount_' + index).empty();
                    $.each(response.data.cost_prices, function(key, value) {
                        if (price == value.cost_price) {
                            $('#amount_' + index).append('<option value="' + value.cost_price + '" selected>' + value.cost_price + '</option>');
                        } else {
                            $('#amount_' + index).append('<option value="' + value.cost_price + '">' + value.cost_price + '</option>');
                        }
                    });
                    $('#amount_' + index).trigger('change');
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching items:', error);
                }
            });
        }

        function getTransferItems(branchId, data) {
            $.ajax({
                url: '{{ route('finance.goods_transfer_note.get_items') }}',
                type: 'GET',
                data: {
                    branch_id: branchId
                },
                success: function(result) {
                    $('#item_0').empty();
                    $('#item_0').append('<option value="">Select Item</option>');
                    $.each(result, function(index, item) {
                        $('#item_0').append('<option value="' + item.id + '">' +
                            item.product_name + '</option>');
                    });

                    $.each(data.goods_transfer_note_details, function(index, entry) {
                        $('#item_' + index).val(entry.item_id);
                        getPrice(index, entry.item_id, entry.unit_price);
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching items:', error);
                }
            });
        }

        $(document).on('change', '#supplier_id', function() {
            var supplierId = $(this).val();
            $.ajax({
                url: '{{ route('finance.goods_transfer_note.get_supplier_items') }}',
                type: 'GET',
                data: {
                    supplier_id: supplierId,
                    branch_id: $('#from_branch').val()
                },
                success: function(data) {
                    console.log(data);
                    $('#item_0').empty();
                    $('#item_0').append('<option value="">Select Item</option>');
                    $.each(data, function(index, item) {
                        $('#item_0').append('<option value="' + item.id + '" data-available_qty="' + item.remaining_qty + '">' + item.product_name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.error('Error fetching items:', error);
                }
            });
        });
    </script>
@endsection
