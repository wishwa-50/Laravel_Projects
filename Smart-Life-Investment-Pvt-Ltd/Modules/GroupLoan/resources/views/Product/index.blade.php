@extends('layouts.master')
@section('title')
    Products
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Micro Loan
        @endslot
        @slot('li_2')
            Products
        @endslot
        @slot('title')
            Products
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
                    <form id="submitForm" method="POST" action="{{ route('group_loan.products.store') }}">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-8">
                                <label for="name" class=" col-form-label text-md-end text-start">Product
                                    Name<span class="text-danger-a">*</span></label>
                                <input type="text" class="form-control col-md-4 product_name" id="product_name"
                                    name="product_name" placeholder="Product Name" />
                            </div>
                            <div class="form-group col-md-4">
                                <label for="cycle_no" class=" col-form-label text-md-end text-start"> Cycle No <span
                                        class="text-danger-a">*</span></label>
                                <input type="text" class="form-control col-md-4 product_name" id="cycle_no"
                                    name="cycle_no" />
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
                                    <div class="form-group col-md-2">
                                        <label for="lower_range" class="col-form-label text-md-end text-start">Lower
                                            Range</label>
                                        <input type="text" class="form-control col-md-4 lower_range" id="lower_range"
                                            name="lower_range[]" value="0" />
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="upper_range" class="col-form-label text-md-end text-start">Upper
                                            Range</label>
                                        <input type="text" class="form-control col-md-4 upper_range" id="upper_range"
                                            name="upper_range[]" value="0" />
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="interest_rate" class="col-form-label text-md-end text-start">Interest
                                            Rate(%)</label>
                                        <input type="text" class="form-control col-md-4 interest_rate" id="interest_rate"
                                            name="interest_rate[]" value="0" />
                                    </div>
                                    <div class="form-group col-md-2">
                                        <label for="over_due_rate" class="col-form-label text-md-end text-start">OD
                                            Rate(%)</label>
                                        <input type="text" class="form-control col-md-4 over_due_rate" id="over_due_rate"
                                            name="over_due_rate[]" value="0" />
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
                                        <label for="charges_value"
                                            class="col-form-label text-md-end text-start">Value</label>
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
                            <legend>
                                <h6>Compulsory Savings</h6>
                            </legend>
                            <div class="mt-3 mb-1">
                                <div class="row">
                                    <div class="form-group col-md-3">
                                        <label for="saving_amount"
                                            class="col-form-label text-md-end text-start">Amount</label>
                                        <input type="number" class="form-control col-md-4" id="saving_amount"
                                            name="saving_amount" value="0" />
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
                                                        $category->sub_category->main_category_id ==
                                                            $item->main_category_id) &&
                                                        (!$item->sub_category_id ||
                                                            $category->sub_category_id == $item->sub_category_id) &&
                                                        (!$item->category_id ||
                                                            $category->id == $item->category_id);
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
                    <h4 class="card-title mb-0 flex-grow-1">Products</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('micro_loan-product-product-create')
                        <button type="button" class="btn btn-primary add-new mb-4">Create New Product
                        </button>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Name</th>
                                <th scope="col">Cycle No</th>
                                <th scope="col">Period</th>
                                <th scope="col">Facility Range</th>
                                <th scope="col">Interest Rate</th>
                                <th scope="col">Charges</th>
                                <th scope="col">Charges Type</th>
                                <th scope="col">Compulsory Saving</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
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
                ajax: "{{ route('group_loan.products.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'product_name',
                        name: 'product_name'
                    },
                    {
                        data: 'cycle_no',
                        name: 'cycle_no'
                    }, {
                        data: 'period',
                        name: 'period',
                        defaultContent: 'N/A'
                    }, {
                        data: 'product_range',
                        name: 'product_range',

                    }, {
                        data: 'interest_rate',
                        name: 'interest_rate'
                    }, {
                        data: 'product_charges',
                        name: 'product_charges'
                    }, {
                        data: 'product_charges_type',
                        name: 'product_charges_type'
                    }, {
                        data: 'savings',
                        name: 'savings'
                    }, {
                        data: 'status',
                        name: 'status',
                        render: function(data, type, row) {
                            return data == "active" ?
                                `<span class="badge bg-success" style="font-size: 0.9rem;">${data}</span>` :
                                `<span class="badge bg-warning " style="font-size: 0.9rem; text-transform: capitalize;">${data}</span>`;
                        }

                    }, {
                        data: 'action',
                        name: 'action'
                    },
                    // {data: 'action', name: 'action', orderable: false, searchable: false},
                ],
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


        });

        $(document).on('click', '.add-new', function(e) {
            $('#modalTitle').text('Create New Product');
            $('#row-container_period:first .row-container_period:not(:first)').remove();
            $('#row-container-charges .row-container-charges:not(:first)').remove();
            $('#value_type_rate_0').prop('checked', true);
        });
        $(document).on('click', '.btn-edit', function() {
            try {
                $('#row-container_period:first .row-container_period:not(:first)').remove();
                $('#row-container-charges .row-container-charges:not(:first)').remove();
                var data = $(this).data('data');
                console.log(data);
                $('#modalTitle').text('Update New Product');
                $('.save-button').text('Update').addClass('btn btn-success');
                $('.modal-footer').show();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('group_loan.products.update', '') }}/' + data.id);
                $('#product_name').val(data.product_name);
                $('#cycle_no').val(data.cycle_no);
                $('#saving_amount').val(data.savings[0]?.amount ?? 0);
                $('#period_id').val(data.periods[0].period_data.id);
                $('#lower_range').val(data.periods[0].lower_range);
                $('#upper_range').val(data.periods[0].upper_range);
                $('#interest_rate').val(data.periods[0].interest_rate);
                $('#over_due_rate').val(data.periods[0].od_rate);
                data.periods.slice(1).forEach(function(period) {
                    var newItem = $('.row-container_period:first').clone();
                    newItem.find('.period_id').val(period.period_data.id);
                    newItem.find('.lower_range').val(period.lower_range);
                    newItem.find('.upper_range').val(period.upper_range);
                    newItem.find('.interest_rate').val(period.interest_rate);
                    newItem.find('.over_due_rate').val(period.od_rate);
                    newItem.find('.remove-row-period').removeClass('d-none');
                    newItem.find('.add-row-period').addClass('d-none');
                    $('#row-container_period').append(newItem);
                });
                $('#charjes_id').val();
                $('#charges_value').val();
                $('#value_type_rate').val();
                $('#value_type_amount').val();
                $('#charjes_id').val(data.charges[0].charge_id);
                $('#charges_value').val(data.charges[0].value);
                if (data.charges[0].value_type === 'rate') {
                    $('#value_type_rate_0').prop('checked', true);
                } else if (data.charges[0].value_type === 'amount') {
                    $('#value_type_amount_0').prop('checked', true);
                }

                data.charges.slice(1).forEach(function(charge, index) {
                    var newRow = $('.row-container-charges:first').clone().removeClass(
                        'row-container-charges:first');
                    newRow.find('.charjes_id').val(charge.charge_id);
                    newRow.find('.charges_value').val(charge.value);
                    var radioGroupName = 'value_type_' + (index + 1);
                    newRow.find('.value_type_rate')
                        .prop('checked', charge.value_type === 'rate')
                        .attr('name', radioGroupName)
                        .attr('id', 'value_type_rate_' + (index + 1));
                    newRow.find('.value_type_amount')
                        .prop('checked', charge.value_type === 'amount')
                        .attr('name', radioGroupName)
                        .attr('id', 'value_type_amount_' + (index + 1));
                    // newRow.find('.remove-row-charges').prop('disabled', (index + 1) ===
                    // 0); // Disable remove button for first row
                    newRow.find('.remove-row-charges').removeClass('d-none');
                    newRow.find('.add-row-charges').addClass('d-none');
                    $('#row-container-charges').append(newRow);
                });
                data.gl_accounts.forEach(function(glaccount, index) {
                    $('#gl_category_' + index).val(glaccount.gl_category_id);
                    $('#gl_account_' + index).val(glaccount.gl_id);
                });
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
