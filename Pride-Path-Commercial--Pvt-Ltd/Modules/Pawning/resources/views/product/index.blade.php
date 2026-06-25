@extends('layouts.master')
@section('title')
    Product Master
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Admin
        @endslot
        @slot('li_2')
            Pawning
        @endslot
        @slot('title')
            Product Master
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="card-title mb-0 flex-grow-1" id="modalTitle">Create New Product</h4>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('pawning.pawning_product.store') }}">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-12">
                                <label for="name" class=" col-form-label text-md-end text-start">Product
                                    Name<span class="text-danger-a">*</span></label>
                                <input type="text" class="form-control col-md-4 product_name" id="product_name"
                                    name="name" placeholder="Product Name" />
                            </div>
                        </div>
                        <fieldset>
                            <legend>
                                <h6>Facility Ranges</h6>
                            </legend>
                            <div id="row-container_period" class="mt-3 mb-1">
                                <div class="row row-container_period">

                                    <div class="form-group col-md-3">
                                        <label for="period_id" class=" col-form-label text-md-end text-start">Period
                                        </label>
                                        <select class="form-control period_id" id="period_id" name="period_id[]">
                                            <option value="">--Select One--</option>
                                            @foreach ($periods as $item)
                                                <option value="{{ $item->id }}"> {{ $item->period }}
                                                    - {{ $item->type }} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="name" class="col-form-label text-md-end text-start">Advance Amount
                                            (22kt)</label>
                                        <input type="text" class="form-control col-md-4 advance_amount" id="advance_amount"
                                            name="advance_amount[]" />
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="name" class="col-form-label text-md-end text-start">Interest
                                            Rate</label>
                                        <input type="text" class="form-control col-md-4 interest_rate" id="interest_rate"
                                            name="interest_rate[]" />
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="name" class="col-form-label text-md-end text-start">OD Rate</label>
                                        <input type="text" class="form-control col-md-4 over_due_rate"  id="over_due_rate"
                                            name="over_due_rate[]" />
                                    </div>

                                    <div class="form-group col-md-1 text-right">
                                        <br>
                                        <button type="button" class="add-row-period btn btn-success mt-3 btn-sm"
                                            title="Add new item"><i class="ri-add-fill"></i></button>
                                        <button type="button" class="remove-row-period btn btn-danger mt-3 btn-sm d-none"
                                            title="Remove item"><i class="ri-subtract-line"></i></button>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend>Early Settlement Fee</legend>
                            <div id="row-container-early_settlement" class="mt-3 mb-1">
                                <div class="row row-container-early_settlement">

                                    <div class="form-group col-md-4">
                                        <label for="lower_range" class="col-form-label text-md-end text-start">Lower
                                            Range</label>
                                        <input type="text" class="form-control lower_range" id="lower_range"
                                            name="lower_range[]" value="0" />
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="upper_range" class="col-form-label text-md-end text-start">Upper
                                            Range</label>
                                        <input type="text" class="form-control upper_range" id="upper_range"
                                            name="upper_range[]" value="0" />
                                    </div>
                                    <div class="form-group col-md-3">
                                        <label for="early_settlement_fee"
                                            class="col-form-label text-md-end text-start">Early Settlement Fee</label>
                                        <input type="text" class="form-control early_settlement_fee"
                                            id="early_settlement_fee" name="early_settlement_fee[]" value="0" />
                                    </div>
                                    <div class="form-group col-md-1 text-right">
                                        <br>
                                        <button type="button" class="add-row-early_settlement btn btn-success mt-3 btn-sm"
                                            title="Add new item"><i class="ri-add-fill"></i></button>
                                        <button type="button"
                                            class="remove-row-early_settlement btn btn-danger mt-3 btn-sm d-none"
                                            title="Remove item"><i class="ri-subtract-line"></i></button>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend>Charges</legend>
                            <div id="row-container-charges" class="mt-3 mb-1">
                                <div class="row row-container-charges">
                                    <div class="form-group col-md-4">
                                        <label for="charjes_id" class="col-form-label text-md-end text-start">Charges
                                            Type</label>
                                        <select class="form-control charjes_id" id="charjes_id" name="charjes_id[]">
                                            <option value="">--Select One--</option>
                                            @foreach ($charges as $item)
                                                <option value="{{ $item->id }}"> {{ $item->loan_charge }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="form-group col-md-4">
                                        <label for="" class="col-form-label text-md-end text-start">Value</label>
                                        <input type="text" class="form-control charges_value" id="charges_value"
                                            name="value[]" value="0" />
                                    </div>
                                    <div class="form-group col-md-1 mt-5">
                                        <label for="value_type_rate_0" class="col-form-label text-md-end text-start">Is
                                            Rate</label>
                                        <input class="form-check-input value_type_rate" type="radio"
                                            name="value_type_0" value="rate" id="value_type_rate_0">
                                    </div>
                                    <div class="form-group col-md-2 mt-5">
                                        <label for="value_type_amount_0" class="col-form-label text-md-end text-start">Is
                                            Amount</label>
                                        <input class="form-check-input value_type_amount" type="radio"
                                            name="value_type_0" value="amount" id="value_type_amount_0">
                                    </div>
                                    <div class="form-group col-md-1 text-right">
                                        <br>
                                        <button type="button" class="add-row-charges btn btn-success mt-3 btn-sm"
                                            title="Add new item"><i class="ri-add-fill"></i></button>
                                        <button type="button"
                                            class="remove-row-charges btn btn-danger mt-3 btn-sm d-none"
                                            title="Remove item"><i class="ri-subtract-line"></i></button>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend>Rates</legend>
                            <div id="row-container-rates" class="mt-2">
                                <div class="row row-container-rates">
                                    <div class="form-group col-md-4">
                                        <label for="charges_value" class="col-form-label text-md-end text-start">Days
                                            From</label>
                                        <input type="text" class="form-control col-md-4" id="daysFrom"
                                            name="daysFrom[]" value="0" />
                                    </div>
                                    <div class="form-group col-md-4 ">
                                        <label for="value_type_rate" class="col-form-label text-md-end text-start">Days
                                            To</label>
                                        <input type="text" class="form-control col-md-4" id="daysTo"
                                            name="daysTo[]" value="0" />
                                    </div>
                                    <div class="form-group col-md-3 ">
                                        <label for="value_type_amount_0"
                                            class="col-form-label text-md-end text-start">Rate</label>
                                        <input type="text" class="form-control col-md-4" id="rate"
                                            name="rate[]" value="0" />
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <br />
                        <div class="card">
                            <div class="card-body">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">Entry Posting Category</th>
                                            <th scope="col">GL Category</th>
                                            <th scope="col">GL Account</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @php
                                            use Modules\Finance\app\Models\FinanceCategory;
                                            $glCategories = FinanceCategory::with('sub_category')->get();
                                        @endphp
                                        @foreach ($items as $index => $item)
                                            @php
                                                $gglCategories = $glCategories->filter(function ($category) use (
                                                    $item,
                                                ) {
                                                    return (!$item->main_category_id ||
                                                        $category->sub_category?->main_category_id ==
                                                            $item->main_category_id) &&
                                                        (!$item->sub_category_id ||
                                                            $category->sub_category_id == $item->sub_category_id) &&
                                                        (!$item->category_id || $category->id == $item->category_id);
                                                });
                                            @endphp
                                            <tr data-index="{{ $index }}">
                                                <td>
                                                    {{ $item->name }}
                                                    <input type="hidden" class="form-control col-md-4"
                                                        id="entry_posting_id" name="entry_posting_id[]"
                                                        value="{{ $item->id }}" />
                                                </td>
                                                <td>
                                                    <select class="form-control gl_category"
                                                        id="gl_category_{{ $index }}" name="gl_category[]">
                                                        <option value="">--Select One--</option>
                                                        @foreach ($gglCategories as $item)
                                                            <option value="{{ $item->id }}"> {{ $item->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control gl_account"
                                                        id="gl_account_{{ $index }}" name="gl_account[]">
                                                        <option value="">--Select One--</option>
                                                        @foreach ($glAccounts as $item)
                                                            <option value="{{ $item->id }}"> {{ $item->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="card" style="display: none">
                            <div class="card-body">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th scope="col">Entry Posting Category</th>
                                            <th scope="col">GL Category</th>
                                            <th scope="col">GL Account</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($npl_items as $item)
                                            <tr>
                                                <td>
                                                    {{ $item->name }}
                                                    <input type="hidden" class="form-control col-md-4"
                                                        id="npl_entry_posting_id" name="npl_entry_posting_id[]"
                                                        value="{{ $item->id }}" />
                                                </td>
                                                <td>
                                                    <select class="form-control npl_gl_category" id="npl_gl_category"
                                                        name="npl_gl_category[]">
                                                        <option value="">--Select One--</option>
                                                        @foreach ($glCategories as $item)
                                                            <option value="{{ $item->id }}"> {{ $item->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                                <td>
                                                    <select class="form-control npl_gl_account" id="npl_gl_account"
                                                        name="npl_gl_account[]">
                                                        <option value="">--Select One--</option>
                                                        @foreach ($glAccounts as $item)
                                                            <option value="{{ $item->id }}"> {{ $item->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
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
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Product Master</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('pawning-product-product_master-create')
                        <button type="button" class="btn btn-primary add-new mb-2" data-bs-toggle="modal"
                            data-bs-target="#createModal" data-bs-whatever="@mdo">Add New Product</button>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Period</th>
                                <th scope="col">Advance</th>
                                <th scope="col">Interest</th>
                                <th scope="col">Days From</th>
                                <th scope="col">Days To</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
    <!--end row-->
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                ajax: "{{ route('pawning.pawning_product.index') }}",
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'name',
                    name: 'name'
                }, {
                    data: 'period',
                    name: 'period'
                }, {
                    data: 'advance_amount',
                    name: 'interest_rate'
                }, {
                    data: 'interest_rate',
                    name: 'interest_rate'
                }, {
                    data: 'days_from',
                    name: 'days_from'
                }, {
                    data: 'days_to',
                    name: 'days_to'
                }, {
                    data: 'action',
                    name: 'action'
                }, ],

            });
        });
    </script>

    <script>
        $(document).ready(function() {
            var $container_period = $('#row-container_period');

            function updatePeriodOptions() {
                var selectedPeriods = [];
                $container_period.find('.period_id').each(function() {
                    var value = $(this).val();
                    if (value) {
                        selectedPeriods.push(value);
                    }
                });

                $container_period.find('.period_id').each(function() {
                    var $this = $(this);
                    var currentValue = $this.val();
                    $this.find('option').each(function() {
                        if ($(this).val() && selectedPeriods.includes($(this).val()) &&
                            $(this)
                            .val() !== currentValue) {
                            $(this).hide();
                        } else {
                            $(this).show();
                        }
                    });
                });
            }

            $(".add-row-period").click(function() {
                var $newRow = $('.row:first-child', $container_period).clone(true);
                $newRow.find('input[type="text"]').val('');
                $newRow.find('.period_id').val('');
                $newRow.find('.remove-row-period').removeClass('d-none');
                $newRow.find('.add-row-period').addClass('d-none');
                $container_period.append($newRow);

                updatePeriodOptions();
            });

            $container_period.on('click', '.remove-row-period', function() {
                var $rows = $('.row', $container_period);
                if ($rows.length > 1) {
                    $(this).closest('.row').remove();
                    updatePeriodOptions();
                }
            });

            $container_period.on('change', '.period_id', function() {
                updatePeriodOptions();
            });

            $(document).ready(function() {
                updatePeriodOptions();
            });


            // ***************************************
            $(document).ready(function() {
                var $early_charges = $('#row-container-charges');
                var rowCount = $early_charges.children('.row').length;

                function updateChargeOptions() {
                    var selectedCharges = [];
                    $early_charges.find('.charjes_id').each(function() {
                        var value = $(this).val();
                        if (value) {
                            selectedCharges.push(value);
                        }
                    });

                    $early_charges.find('.charjes_id').each(function() {
                        var $this = $(this);
                        var currentValue = $this.val();
                        $this.find('option').each(function() {
                            if ($(this).val() && selectedCharges.includes($(
                                    this).val()) &&
                                $(this).val() !== currentValue) {
                                $(this).hide();
                            } else {
                                $(this).show();
                            }
                        });
                    });
                }

                $(".add-row-charges").click(function() {
                    var $newRow = $('.row:first-child', $early_charges).clone(true);
                    $newRow.find('input[type="text"]').val('');
                    $newRow.find('input[type="radio"]').each(function() {
                        var nameAttr = $(this).attr('name').replace(/\d+$/,
                            rowCount);
                        $(this).attr('name', nameAttr);
                    });
                    $newRow.find('.charjes_id').val('');
                    $newRow.find('.remove-row-charges').removeClass('d-none');
                    $newRow.find('.add-row-charges').addClass('d-none');
                    $early_charges.append($newRow);
                    rowCount = $early_charges.children('.row').length;
                    updateChargeOptions();
                });

                $early_charges.on('click', '.remove-row-charges', function() {
                    var $rows = $('.row', $early_charges);
                    if ($rows.length > 1) {
                        $(this).closest('.row').remove();
                        rowCount = $early_charges.children('.row').length;
                        updateChargeOptions();
                    }
                });

                $early_charges.on('change', '.charjes_id', function() {
                    updateChargeOptions();
                });

                $(document).ready(function() {
                    updateChargeOptions();
                });
            });

            $(document).ready(function() {
                var $early_settlement = $('#row-container-early_settlement');

                // Add row
                $(document).on('click', '.add-row-early_settlement', function() {
                    var $newRow = $('.row-container-early_settlement:first', $early_settlement)
                        .clone(true);

                    // Reset values
                    $newRow.find('input[type="text"]').val('0');

                    // Show remove button, hide add button
                    $newRow.find('.remove-row-early_settlement').removeClass('d-none');
                    $newRow.find('.add-row-early_settlement').addClass('d-none');

                    // Append row
                    $early_settlement.append($newRow);
                });

                // Remove row
                $(document).on('click', '.remove-row-early_settlement', function() {
                    var $rows = $('.row-container-early_settlement', $early_settlement);
                    if ($rows.length > 1) {
                        $(this).closest('.row-container-early_settlement').remove();
                    }
                });
            });
        });

        $(document).on('click', '.add-new', function(e) {
            $('#submitForm')[0].reset();
            $('#modalTitle').text('Create New Product');
            $('#row-container_period:first .row-container_period:not(:first)').remove();
            $('#row-container-charges .row-container-charges:not(:first)').remove();
            $('#value_type_rate_0').prop('checked', true);
            $('#submitForm').attr('method', 'PUT');
            $('#submitForm').append('<input type="hidden" name="_method" value="POST">');
            $('#submitForm').attr('action', '{{ route('pawning.pawning_product.store') }}');
        });
        $(document).on('click', '.btn-edit', function() {
            try {
                // Reset and clean up the form
                $('#submitForm')[0].reset();
                $('#row-container_period .row-container_period:not(:first)').remove();
                $('#row-container-charges .row-container-charges:not(:first)').remove();
                $('#row-container-early_settlement .row-container-early_settlement:not(:first)').remove();

                const data = $(this).data('data');

                // Setup modal
                $('#modalTitle').text('Update New Product');
                $('.save-button').text('Update').addClass('btn btn-success');
                $('.modal-footer').show();

                // Clear validation states
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();

                // Prepare form method/action
                $('#submitForm').attr('method', 'POST')
                    .append('<input type="hidden" name="_method" value="PUT">')
                    .attr('action', '{{ route('pawning.pawning_product.update', '') }}/' + data.id);
                $('#product_name').val(data.name);
                // ---------------- Periods ----------------
                if (data.periods && data.periods.length > 0) {
                    $('#period_id').val(data.periods[0].period_id);
                    $('#advance_amount').val(data.periods[0].advance_amount);
                    $('#interest_rate').val(data.periods[0].interest_rate);
                    $('#over_due_rate').val(data.periods[0].over_due_rate);

                    data.periods.slice(1).forEach(function(period) {
                        var newItem = $('.row-container_period:first').clone(true, true);

                        newItem.find('.period_id').val(period.period_id);
                        newItem.find('.advance_amount').val(period.period_id);
                        newItem.find('.interest_rate').val(period.period_id);
                        newItem.find('.over_due_rate').val(period.period_id);

                        newItem.find('.remove-row-period').removeClass('d-none');
                        newItem.find('.add-row-period').addClass('d-none');

                        newItem.find('[id]').removeAttr('id'); // remove duplicate IDs
                        $('#row-container_period').append(newItem);
                    });
                }

                // ---------------- Early Settlements ----------------
                if (data.early_settlements && data.early_settlements.length > 0) {
                    $('#lower_range').val(data.early_settlements[0].lower_range);
                    $('#upper_range').val(data.early_settlements[0].upper_range);
                    $('#early_settlement_fee').val(data.early_settlements[0].early_settlement_fee);

                    data.early_settlements.slice(1).forEach(function(settlement) {
                        var newRow = $('.row-container-early_settlement:first').clone(true, true);

                        newRow.find('.lower_range').val(settlement.lower_range);
                        newRow.find('.upper_range').val(settlement.upper_range);
                        newRow.find('.early_settlement_fee').val(settlement.early_settlement_fee);

                        newRow.find('.remove-row-early_settlement').removeClass('d-none');
                        newRow.find('.add-row-early_settlement').addClass('d-none');

                        newRow.find('[id]').removeAttr('id');
                        $('#row-container-early_settlement').append(newRow);
                    });
                }

                // ---------------- Charges ----------------
                if (data.charges && data.charges.length > 0) {
                    $('#charjes_id').val(data.charges[0].charge_id);
                    $('#charges_value').val(data.charges[0].amount);

                    if (data.charges[0].value_type === 'rate') {
                        $('#value_type_rate_0').prop('checked', true);
                    } else if (data.charges[0].value_type === 'amount') {
                        $('#value_type_amount_0').prop('checked', true);
                    }

                    data.charges.slice(1).forEach(function(charge, index) {
                        var newRow = $('.row-container-charges:first').clone(true, true);

                        newRow.find('.charjes_id').val(charge.charge_id);
                        newRow.find('.charges_value').val(charge.amount);

                        const radioGroupName = 'value_type_' + (index + 1);
                        newRow.find('.value_type_rate')
                            .prop('checked', charge.value_type === 'rate')
                            .attr('name', radioGroupName)
                            .attr('id', 'value_type_rate_' + (index + 1));

                        newRow.find('.value_type_amount')
                            .prop('checked', charge.value_type === 'amount')
                            .attr('name', radioGroupName)
                            .attr('id', 'value_type_amount_' + (index + 1));

                        newRow.find('.remove-row-charges').removeClass('d-none');
                        newRow.find('.add-row-charges').addClass('d-none');

                        newRow.find('[id]').removeAttr('id');
                        $('#row-container-charges').append(newRow);
                    });
                }

                // ---------------- Rates ----------------
                if (data.rates && data.rates.length > 0) {
                    $('#daysFrom').val(data.rates[0].days_from);
                    $('#daysTo').val(data.rates[0].days_to);
                    $('#rate').val(data.rates[0].rate);
                }

                // ---------------- GL Accounts ----------------
                if (data.gl_accounts) {
                    data.gl_accounts.forEach(function(glaccount, index) {
                        $('#gl_category_' + index).val(glaccount.gl_category_id);
                        $('#gl_account_' + index).val(glaccount.gl_id);
                    });
                }

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });


        $('.gl_category').on('change', function(e) {
            e.preventDefault();
            var id = $(this).val();

            var glAccountDropdown = $(this).closest('tr').find('.gl_account');

            $.ajax({
                type: 'POST',
                url: "{{ route('finance.chart_of_account.get_gl_accounts') }}",
                data: {
                    category_id: id,
                },
                success: function(response) {
                    glAccountDropdown.empty();
                    glAccountDropdown.append('<option value="">Select GL Account</option>');
                    $.each(response, function(index, option) {
                        glAccountDropdown.append('<option value="' + option.id + '">' +
                            option.name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        });

        $('.npl_gl_category').on('change', function(e) {
            e.preventDefault();
            var id = $(this).val();

            var glAccountDropdown = $(this).closest('tr').find('.npl_gl_account');

            $.ajax({
                type: 'POST',
                url: "{{ route('finance.chart_of_account.get_gl_accounts') }}",
                data: {
                    category_id: id,
                },
                success: function(response) {
                    glAccountDropdown.empty();
                    glAccountDropdown.append('<option value="">Select GL Account</option>');
                    $.each(response, function(index, option) {
                        glAccountDropdown.append('<option value="' + option.id + '">' +
                            option.name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        });
    </script>
@endsection
