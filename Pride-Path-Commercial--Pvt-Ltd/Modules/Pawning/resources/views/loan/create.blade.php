@extends('layouts.master')
@section('title')
    Pawning - Create Loan
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Loan
        @endslot
        @slot('title')
            Create Loan
        @endslot
    @endcomponent
    <style>
        fieldset {
            border: 3px solid #ccc;
            margin: 10px 0;
            padding: 15px;
            border-radius: 5px;
        }

        .disabled-div {
            pointer-events: none;
        }
    </style>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Create Loan</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="submitForm3" method="POST" action="{{ route('pawning.temp_loan_request.store') }}">
                        @csrf
                        <input type="hidden" id="id">
                        <input type="hidden" name="customer_id" id="customer_id"
                            @if ($customer) value="{{ $customer->id }}" @endif>
                        <input type="hidden" name="product_advance_amount" id="product_advance_amount">

                        <fieldset>
                            <div class="row mb-4 " id="disabled-div">
                                <div class="form-group col-md-3">
                                    <label for="name" class=" col-form-label text-md-end text-start">NIC <span
                                            class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="nic" name="nic"
                                        @if ($customer) value="{{ $customer->nic }}" @endif />
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name" class=" col-form-label text-md-end text-start">Customer Code
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="customer_code"
                                        name="customer_code"
                                        @if ($customer) value="{{ $customer->code }}" @endif />
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Customer Name
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="customer_name"
                                        name="customer_name" readonly
                                        @if ($customer) value="{{ $customer->name }}" @endif />
                                </div>
                            </div>
                        </fieldset>
                        <fieldset class="mt-3 mb-3">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Product <span
                                            class="text-danger">*</span>
                                    </label>

                                    <select class="form-control" id="product_id" name="product_id">
                                        <option value="">--Select One--</option>
                                        @foreach ($product as $item)
                                            <option value="{{ $item->id }}"> {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start"> Period <span
                                            class="text-danger">*</span>
                                    </label>
                                    <select class="form-control" id="period" name="period">
                                        <option value="">--Select One--</option>
                                    </select>
                                </div>

                            </div>
                            <div class="row mb-4">
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Interest Rate <span
                                            class="text-danger">*</span>
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="interest" name="interest"
                                        readonly />
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Type <span
                                            class="text-danger">*</span>
                                    </label>
                                    <select class="form-control " id="type_id" name="type_id">
                                        <option value="">--Select One--</option>
                                        @foreach ($types as $item)
                                            <option value="{{ $item->id }}"> {{ $item->pawning_type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Category <span
                                            class="text-danger">*</span>
                                    </label>
                                    <select class="form-control" id="category_id" name="category_id">
                                        <option value="">--Select One--</option>
                                    </select>

                                </div>
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Sub Category <span
                                            class="text-danger">*</span>
                                    </label>
                                    <select class="form-control" id="sub_category_id" name="sub_category_id">
                                        <option value="">--Select One--</option>
                                    </select>
                                </div>
                            </div>

                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Condition <span
                                            class="text-danger">*</span>
                                    </label>
                                    <select class="form-control" id="condition_id" name="condition_id[]" multiple>
                                        @foreach ($conditions as $item)
                                            <option value="{{ $item->id }}"> {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Gross Weight
                                        <span class="text-danger">*</span>
                                    </label>

                                    <input type="number" class="form-control col-md-4" step="any" id="gross_Weight"
                                        name="gross_Weight" />

                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Net Weight <span
                                            class="text-danger">*</span>
                                    </label>

                                    <input type="number" class="form-control col-md-4" step="any" id="net_Weight"
                                        name="net_Weight" />

                                </div>
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Qty <span
                                            class="text-danger">*</span>
                                    </label>
                                    <input type="number" class="form-control col-md-4" id="qty" name="qty" min="0" step="1"/>
                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Actual CT of Gold
                                        <span class="text-danger">*</span>
                                    </label>

                                    <select class="form-control" id="actual_ct_of_gold" name="actual_ct_of_gold">
                                        <option value="">--Select One--</option>
                                        @foreach ($actual_cts as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Densimeter CT of
                                        Gold <span class="text-danger">*</span>
                                    </label>

                                    <select class="form-control" id="densimeter_ct_of_gold" name="densimeter_ct_of_gold">
                                        <option value="">--Select One--</option>
                                        @foreach ($densimeter as $item)
                                            <option value="{{ $item->id }}"> {{ $item->name }}</option>
                                        @endforeach
                                    </select>

                                </div>
                            </div>
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Max Value <span
                                            class="text-danger">*</span>
                                    </label>

                                    <input type="text" class="form-control col-md-4" id="max_value" name="max_value"
                                        readonly />

                                </div>
                                <div class="form-group col-md-6">
                                    <div class="form-group ">
                                        <label for="name" class=" col-form-label text-md-end text-start"> Remarks
                                            <span class="text-danger">*</span>
                                        </label>

                                        <input type="text" class="form-control col-md-10" id="remarks"
                                            name="remarks" />

                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <br />
                        <div class="row">
                            <button type="button" class="btn btn-success add_button" onclick="TempsubmitForm3()">Add
                            </button>
                            <button type="button" class="btn btn-success update_button" style="display: none">Update
                            </button>
                        </div>
                    </form>
                    <div class="card-body">
                        <form id="submitForm" method="POST" action="{{ route('pawning.pawninig_loans.store') }}">
                            @csrf
                            <input type="hidden" id="loan_customer_id" name="customer_id"
                                @if ($customer) value="{{ $customer->id }}" @endif>
                            <input type="hidden" id="max_loan_amount" name="max_loan_amount">
                            <input type="hidden" id="total_max_amount">
                            <table class="table table-striped table-bordered data-table" id='temp_loan_data'>
                                <thead>
                                    <tr>
                                        <th scope="col">#</th>
                                        <th scope="col">Category</th>
                                        <th scope="col">Type</th>
                                        <th scope="col">Condition</th>
                                        <th scope="col">Gross Weight</th>
                                        <th scope="col">Net Weight</th>
                                        <th scope="col">Actual CT (KT)</th>
                                        <th scope="col">Densimeter CT (KT)</th>
                                        <th scope="col">Max Value</th>
                                        <th scope="col" style="width: 100px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                                <tfoot>
                                    <tr>
                                        <td colspan='7'></td>
                                        <th>Total Loan Amount <span class="text-danger">*</span></th>
                                        <th style='text-align: right;'><input type="text" style="text-align: right;"
                                                class="form-control" name="loan_amount" id="loan_amount"></th>
                                    </tr>
                                    <tr>
                                        <td colspan='7'></td>
                                        <th>Select Period <span class="text-danger">*</span></th>
                                        <th>
                                            <select class="form-control" id="change_period" name="change_period">
                                                <option value="">--Select One--</option>
                                            </select>
                                        </th>
                                    </tr>
                                </tfoot>
                            </table>
                        </form>
                    </div>

                    <br />
                    <div class="row">
                        <button type="button" class="btn btn-primary" onclick="submitForm()">Save</button>

                    </div>

                </div>
            </div>
        </div>
    </div>
    <!--end row-->
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script>
        let total_max_amount = 0;

        function TempsubmitForm3() {
            // Disable the save button to prevent multiple submissions
            $('#saveButton').prop('disabled', true);
            // Clear previous error messages and styling
            $('.text-danger').remove();
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();
            enableTextBox();
            var formData = $('#submitForm3').serialize(); // Serialize form data
            $.ajax({
                type: 'POST',
                url: $('#submitForm3').attr('action'),
                data: formData,
                dataType: 'json', // Specify the expected data type
                success: function(response) {
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                            'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                            '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>Well done !</h4>' +
                            '<p class="text-muted mx-4 mb-0">' + response.message + '!</p>' + '</div>' +
                            '</div>',
                        showCancelButton: true,
                        showConfirmButton: false,
                        cancelButtonClass: 'btn btn-primary w-xs mb-1',
                        cancelButtonText: 'OK',
                        buttonsStyling: false,
                        showCloseButton: true
                    }).then(() => {
                        searchData();
                        disableTextBox();
                        clearSearch();
                    });
                },

                error: function(xhr, status, error) {
                    // Handle error response
                    console.error(error);

                    // Display validation messages
                    if (xhr.status === 422) {
                        // Handle validation errors
                        var errors = xhr.responseJSON.errors;
                        if (errors) {
                            $.each(errors, function(key, value) {
                                // If the error is related to condition_id array
                                if (key === 'condition_id') {
                                    // Iterate through each element of the condition_id array
                                    $.each(value, function(index, errorMessage) {
                                        var inputField = $('[name="condition_id[]"]:eq(' +
                                            index + ')');
                                        inputField.addClass('is-invalid');
                                        inputField.closest('.form-group').append(
                                            '<div class="invalid-feedback">' +
                                            errorMessage + '</div>'
                                        );
                                    });
                                } else {
                                    // For non-array fields
                                    var inputField = $('[name="' + key + '"]');
                                    inputField.addClass('is-invalid');
                                    inputField.closest('.form-group').append(
                                        '<div class="invalid-feedback">' + value[0] + '</div>'
                                    );
                                }
                            });
                        }
                    } else if (xhr.status === 500) {
                        var errorMessage = xhr.responseJSON
                            .message; // Assuming the server sends an error message in the response
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                errorMessage + ' !</h4>' + '</div>' + '</div>',
                            showCancelButton: true,
                            showConfirmButton: false,
                            cancelButtonClass: 'btn btn-primary',
                            cancelButtonText: 'Dismiss',
                            buttonsStyling: false,
                            showCloseButton: true
                        }).then(() => {
                            // location.reload();
                        });
                    }
                },
                complete: function() {
                    // Enable the save button after the request is complete
                    $('#saveButton').prop('disabled', false);
                }
            });
        }

        $(document).ready(function() {
            var debounceTimer;
            $("#nic").change(function() {
                var nic = $(this).val();
                $('#customer_name').val('');
                $('#customer_id').val('');
                $('#loan_customer_id').val('');
                $('#customer_code').val('');
                // Clear the previous timeout if exists
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    $.ajax({
                        url: '/pawning/customers/get_customer',
                        type: 'get',
                        data: {
                            nic: nic
                        },
                        dataType: 'json',
                        success: function(response) {
                            let interest = response.interest_amount ?? 0;
                            $('#customer_name').val('');
                            $('#customer_id').val('');
                            $('#customer_name').val(response.customer
                            .name_with_initial);
                            $('#customer_id').val(response.customer.id);
                            $('#loan_customer_id').val(response.customer.id);
                            $('#customer_code').val(response.customer.code);
                            $('#interest').val(parseFloat(interest).toFixed(2) ?? "");

                            searchData();
                        },
                        error: function(xhr, status, error) {
                            $('#submitForm3')[0].reset();
                            if (xhr.status === 422) {
                                var errorMessage = xhr.responseJSON
                                    .message; // Assuming the server sends an error message in the response
                                Swal.fire({
                                    html: '<div class="mt-3">' +
                                        '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                        'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                        '</lord-icon>' +
                                        '<div class="mt-4 pt-2 fs-15">' +
                                        '<h4>' +
                                        errorMessage + ' !</h4>' + '</div>' +
                                        '</div>',
                                    showCancelButton: true,
                                    showConfirmButton: false,
                                    cancelButtonClass: 'btn btn-primary',
                                    cancelButtonText: 'Dismiss',
                                    buttonsStyling: false,
                                    showCloseButton: true
                                }).then(() => {
                                    // location.reload();
                                });
                            }
                        }
                    });
                }, 700);
            });
            $("#product_id").change(function() {
                var id = $(this).val();
                $('#period').val('');
                $('#interest').val('');
                $('#type_id').val('');
                $.ajax({
                    url: '/pawning/products/get_period/' + id,
                    type: 'get',
                    dataType: 'json',
                    success: function(response) {
        
                        var select = $('#period');
                        select.empty();
                        select.append(
                            '<option value="">--Select One--</option>');
                        $.each(response.periods_dtl, function(index, option) {
                            select.append('<option value="' + option.period_id +
                                '">' + option.period_name.period +'-'+option.period_name.type+'</option>');
                        });

                        var select_period = $('#change_period');
                        select_period.empty();
                        select_period.append(
                            '<option value="">--Select One--</option>');
                        $.each(response.periods_dtl, function(index, option) {
                            select_period.append('<option value="' + option.period_id+ '">' + option.period_name.period +'-'+option.period_name.type+'</option>');
                        });

                    },
                    error: function(error) {
                        $('#period').val('');
                        $('#interest').val('');
                        $('#type_id').val('');
                    }
                });
            });

            $("#period").change(function() {
                var id = $(this).val();
                $('#interest').val('');
                $('#type_id').val('');
                let product_id = $('#product_id').val();
                $.ajax({
                    url: '/pawning/products/get_interest_rates',
                    type: 'get',
                    data: {
                        product_id: product_id,
                        period_id: id,
                    },
                    dataType: 'json',
                    success: function(response) {
                        $('#interest').val(parseFloat(response.periods_dtl.interest_rate).toFixed(2));
                        $('#product_advance_amount').val(response.periods_dtl.advance_amount);

                    },
                    error: function(error) {
                        $('#interest').val('');
                        $('#type_id').val('');
                    }
                });
            });

            $("#type_id").change(function() {
                var id = $(this).val();
                $('#category_id').val('');
                $.ajax({
                    url: '/pawning/products/get_categories/'+id,
                    type: 'get',
                    dataType: 'json',
                    success: function(data) {
                        // Populate the dropdown with options
                        var select = $('#category_id');
                        select.empty();
                        select.append(
                            '<option value="">--Select One--</option>'); // Add "Select" option
                        $.each(data.data, function(index, option) {
                            select.append('<option value="' + option.id + '">' + option.name + '</option>');
                        });
                    },
                    error: function(error) {
                        $('#category_id').val('');
                    }
                });
            });
            $("#net_Weight").keyup(function() {
                var net_val = $(this).val();
                var gross_val = $('#gross_Weight').val();
                $("#actual_ct_of_gold").val("");
                $("#densimeter_ct_of_gold").val("");
                $("#max_value").val("");
                $("#remarks").val("");
                $("#qty").val("");
                if (parseFloat(net_val) > parseFloat(gross_val)) {
                    $(this).val('');
                }
            });
            $("#gross_Weight").keyup(function() {
                var net_val = $(this).val();
                var gross_val = $('#gross_Weight').val();
                $("#actual_ct_of_gold").val("");
                $("#densimeter_ct_of_gold").val("");
                $("#max_value").val("");
                $("#remarks").val("");
                $("#qty").val("");

            });

            $("#category_id").change(function() {
                var id = $(this).val();
                $('#sub_category_id').val('');
                getSubCategoriesByCategoryId(id);
                $.ajax({
                    url: '/pawning/products/get_sub_categories/'+id,
                    type: 'get',
                    dataType: 'json',
                    success: function(data) {
                        // Populate the dropdown with options
                        var select = $('#sub_category_id');
                        select.empty();
                        select.append(
                        '<option value="">--Select One--</option>'); // Add "Select" option
                        $.each(data.data, function(index, option) {
                            select.append('<option value="' + option.id + '">' + option
                                .name + '</option>');
                        });
                    },
                    error: function(error) {
                        $('#sub_category_id').val('');
                    }
                });
            });

            // loan max val calculation
            $("#densimeter_ct_of_gold").change(function() {
                $('#max_value').val('');
                let pawnig_type_id = $('#actual_ct_of_gold').val();
                let actual_ct_of_gold_val = 0;
                let densimeter_ct_gold = $('#densimeter_ct_of_gold').val() ?? 22;
                let densimeter = $(this).val();
                let product_advance_amount = $('#product_advance_amount').val();

                let net_weight = $('#net_Weight').val();
                let gross_weight = $('#gross_Weight').val();
                let max_loan_value = 0;
                $.ajax({
                    url: '/pawning/products/get_actual_ct_of_gold/'+pawnig_type_id,
                    type: 'get',
                    dataType: 'json',
                    success: function(data) {
                        actual_ct_of_gold_val = data.data.name ?? 0;
                        max_loan_value = (product_advance_amount / 22) * actual_ct_of_gold_val /8 * net_weight;
                        $('#max_value').val(parseFloat(max_loan_value).toFixed(2));
                    },
                    error: function(error) {
                        actual_ct_of_gold_val = 0;
                    }
                });

            });

            //clear max loan vaue
            $("#actual_ct_of_gold").change(function() {
                $('#max_value').val('');
                $('#densimeter_ct_of_gold').val('');

            });

        });

        // $(document).ready(function () {
        function getSubCategoriesByCategoryId(id, sub_category = null) {
            $.ajax({
                url: '/pawning/products/get_sub_categories/'+id,
                type: 'get',
                dataType: 'json',
                success: function(data) {
                    // Populate the dropdown with options
                    var select = $('#sub_category_id');
                    select.empty();
                    select.append(
                        '<option value="">--Select One--</option>'); // Add "Select" option
                    $.each(data.data, function(index, option) {
                        select.append('<option value="' + option.id + '">' + option
                            .name + '</option>');
                    });

                    if (sub_category)
                        select.val(sub_category);
                },
                error: function(error) {
                    $('#sub_category_id').val('');
                }
            });
        }
        // });

        function searchData() {
            $("#temp_loan_data tbody").empty();
            let customer_id = $("#customer_id").val();
            const url = '/pawning/temp_loan_request/load/' + customer_id;
            const table = "#temp_loan_data";
            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                success: function(data) {
                    console.log(data.temp_loan[0]);
                    
                    let product_period_id = data.temp_loan[0].period;
                    let advanced_amount = 0;
                    $.each(data.temp_loan[0].products.periods, function(key, periods) {
                        if (periods.period_id == product_period_id) {
                            advanced_amount = periods.advance_amount;
                        }
                    });
                    $('#product_id').val(data.temp_loan[0].product_id);
                    $('#period').val(data.temp_loan[0].period);
                    $('#interest').val(parseFloat(data.temp_loan[0].interest).toFixed(2));
                    $('#product_advance_amount').val(advanced_amount);
                    const resultRows = buildResultRows2(data);
                    $(table + " tbody").empty().append(resultRows);
                },
                error: function(xhr, status, error) {
                    showErrorModal(JSON.parse(xhr.responseText).message);
                }
            });
        }

        function buildResultRows2(data) {
            $("#max_loan_amount").val('');
            let resulttag = "";
            let total_max_val = 0;
            $.each(data.temp_loan, function(key, temp_loan) {
                total_max_val += parseFloat(temp_loan.max_value, 2);
                resulttag += "<tr>";
                resulttag += "<td>" + ++key + "</td>";
                resulttag += "<td>" + temp_loan.categoryies.name + "</td>";
                resulttag += "<td>" + temp_loan.types.pawning_type + "</td>";
                resulttag += "<td>";
                $.each(temp_loan.conditions, function(index, condition) {
                    resulttag += condition.condition.name + "<br>";
                });
                resulttag += "</td>";
                resulttag += "<td>" + temp_loan.gross_Weight.toFixed(2) + "</td>";
                resulttag += "<td>" + temp_loan.net_Weight.toFixed(2) + "</td>";
                resulttag += "<td>" + temp_loan.actual_ct.name + "</td>";
                resulttag += "<td>" + temp_loan.densimeter_ct.name + "</td>";
                resulttag += "<th style='text-align: right;'>" + temp_loan.max_value.toFixed(2) + "</th>";
                resulttag += "<td>";
                resulttag += "<button class='btn btn-sm btn-warning btnEdit' data-data='" + JSON.stringify(
                    temp_loan) + "'>";
                resulttag += "<i class='ri-pencil-line'></i></button>  ";
                resulttag += "<button class='btn btn-sm btn-danger btnDelete' data-id='" + temp_loan.id + "'>";
                resulttag += "<i class='ri-delete-bin-line'></i></button>";
                resulttag += "</td>";
                resulttag += "</tr>";
            });

            resulttag += "<tr>";
            resulttag += "<th colspan='7'></th>";
            resulttag += "<th>Total Max Amount</th>";
            resulttag += "<th style='text-align: right;'>" + total_max_val.toLocaleString('en-US', {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            }) + "</th>";
            resulttag += "</tr>";
            $("#total_max_amount").val(total_max_val);
            return resulttag;
        }

        $(document).on('click', '.btnEdit', function(e) {
            e.preventDefault();
            $(".update_button").show();
            $(".add_button").hide();
            var data = $(this).data('data');
            console.log(data);
            $("#id").val(data.id);
            $("#category_id").val(data.category_id);

            getSubCategoriesByCategoryId(data.category_id, data.sub_category_id);

            // $("#sub_category_id").val(data.sub_category_id);
            $("#gross_Weight").val(data.gross_Weight);
            $("#net_Weight").val(data.net_Weight);
            $("#actual_ct_of_gold").val(data.actual_ct_of_gold);
            $("#densimeter_ct_of_gold").val(data.densimeter_ct_of_gold);
            $("#max_value").val(data.max_value);
            $("#remarks").val(data.remarks);
            $("#qty").val(data.qty);

            var conditions = new Array();
            $.each(data.conditions, function(key, condition) {
                conditions[key] = condition.condition_id;
            });
            $("#condition_id").val(conditions);

        });
        $(document).on('click', '.update_button', function(e) {
            let id = $("#id").val();
            let csrfToken = $('meta[name="csrf-token"]').attr('content'); // Get the CSRF token from the meta tag
            $.ajax({
                url: '/pawning/temp_loan_request/'+ id,
                method: 'PUT',
                dataType: 'json',
                headers: {
                    'X-CSRF-TOKEN': csrfToken // Include the CSRF token in the headers
                },
                data: {
                    category_id: $("#category_id").val(),
                    sub_category_id: $("#sub_category_id").val(),
                    gross_Weight: $("#gross_Weight").val(),
                    net_Weight: $("#net_Weight").val(),
                    actual_ct_of_gold: $("#actual_ct_of_gold").val(),
                    densimeter_ct_of_gold: $("#densimeter_ct_of_gold").val(),
                    max_value: $("#max_value").val(),
                    remarks: $("#remarks").val(),
                    qty: $("#qty").val(),
                    condition_id: $("#condition_id").val(),
                },
                success: function(data) {
                    searchData();
                    $(".update_button").hide();
                    $(".add_button").show();
                    clearSearch();
                },
                error: function(xhr, status, error) {
                    showErrorModal(JSON.parse(xhr.responseText).message);
                }
            });
        });
        $(document).on('click', '.btnDelete', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            Swal.fire({
                html: '<div class="mt-3">' +
                    '<lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>' +
                    '<div class="mt-4 pt-2 fs-15 mx-5">' +
                    '<h4>Are you Sure ?</h4>' +
                    '<p class="text-muted mx-4 mb-0">Are you Sure You want to Delete this Record ?</p>' +
                    '</div>' +
                    '</div>',
                showCancelButton: true,
                confirmButtonClass: 'btn btn-primary w-xs me-2 mb-1',
                confirmButtonText: 'Yes, Delete It!',
                cancelButtonClass: 'btn btn-danger w-xs mb-1',
                buttonsStyling: false,
                showCloseButton: true
            }).then(function(confirm) {
                if (confirm.isConfirmed) {
                    $.ajax({
                        url: '/pawning/temp_loan_request/' + id,
                        type: 'DELETE',
                        dataArray: 'json',
                        data: {
                            id: id,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function(result) {
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon>' +
                                    '<div class="mt-4 pt-2 fs-15">' +
                                    '<h4>Successfully Deleted !</h4>' +
                                    '<p class="text-muted mx-4 mb-0"></p>' + '</div>' +
                                    '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary w-xs mb-1',
                                cancelButtonText: 'OK',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                searchData();
                                $('#loan_amount').val('');
                            });
                        },
                        error: function(result) {
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px"></lord-icon>' +
                                    '<div class="mt-4 pt-2 fs-15">' +
                                    '<h4>Oops...! Something went Wrong !</h4>' +
                                    '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary w-xs mb-1',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                searchData();
                            });
                        }
                    });
                }
            });
        });

        $(document).on('change', '#period', function(e) {

            let id = $("#period").val();
            $('#change_period').val(id);
        });
        $(document).on('change', '#change_period', function(e) {
            let change_period = $('#change_period').val();
            let customer_id = $("#customer_id").val();
            let change_period_id = $("#change_period").val();
            let product_id = $("#product_id").val();
            const url = '/pawning/temp_loan_request/change_period';
            const table = "#temp_loan_data";
            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                data: {
                    customer_id: customer_id,
                    change_period_id: change_period_id,
                    product_id: product_id
                },
                success: function(data) {
                    searchData();
                },
                error: function(xhr, status, error) {
                    showErrorModal(JSON.parse(xhr.responseText).message);
                }
            });
        });

        function clearSearch() {
            $('#category_id').val('');
            $('#sub_category_id').val('');
            $('#condition_id').val('');
            $('#gross_Weight').val('');
            $('#net_Weight').val('');
            $('#qty').val('');
            $('#actual_ct_of_gold').val('');
            $('#densimeter_ct_of_gold').val('');
            $('#max_value').val('');
            $('#remarks').val('');
        }

        function disableTextBox() {
            $('#nic').prop('disabled', true);
            $('#customer_code').prop('disabled', true)
            $('#customer_name').prop('disabled', true)
            $('#product_id').prop('disabled', true)
            $('#interest').prop('disabled', true)
            $('#period').prop('disabled', true)
            $('#type_id').prop('disabled', true)

        }

        function enableTextBox() {
            $('#nic').prop('disabled', false);
            $('#customer_code').prop('disabled', false)
            $('#customer_name').prop('disabled', false)
            $('#product_id').prop('disabled', false)
            $('#interest').prop('disabled', false)
            $('#period').prop('disabled', false)
            $('#type_id').prop('disabled', false)
        }

        $("#loan_amount").keyup(function() {
            var total_amount = $(this).val();
            var max_amount = $('#total_max_amount').val();
            if (parseFloat(total_amount) > parseFloat(max_amount)) {
                $(this).val('');
            }
        });

        $(document).ready(function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('nic')) {
                const nic = urlParams.get('nic');
                $('#nic').val(nic).trigger('change');
                urlParams.delete('nic');
                const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
                history.replaceState(null, '', newUrl);
            }
        });
        function submitForm() {
        // Disable the save button to prevent multiple submissions
        $('#saveButton').prop('disabled', true);
        // Clear previous error messages and styling
        $('.text-danger').remove();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        var formData = $('#submitForm').serialize(); // Serialize form data
        $.ajax({
            type: 'POST'
            , url: $('#submitForm').attr('action')
            , data: formData
            , dataType: 'json', // Specify the expected data type
            success: function(response) {
                // if (response.redirect!="") {
                //     window.location.href = response.redirect;
                // }
                Swal.fire({
                    html: '<div class="mt-3">' +
                        '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                        'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                        '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>Well done !</h4>' +
                        '<p class="text-muted mx-4 mb-0">' + response.message + '!</p>' + '</div>' +
                        '</div>'
                    , showCancelButton: true
                    , showConfirmButton: false
                    , cancelButtonClass: 'btn btn-primary w-xs mb-1'
                    , cancelButtonText: 'OK'
                    , buttonsStyling: false
                    , showCloseButton: true
                }).then(() => {
                    location.reload();
                });
            },

            error: function(xhr, status, error) {
                // Handle error response
                console.error(error);
                // Display validation messages
                if (xhr.status === 422) {
                    // Handle validation errors
                    var errors = xhr.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            // If the error is related to condition_id array
                            if (key === 'condition_id') {
                                // Iterate through each element of the condition_id array
                                $.each(value, function(index, errorMessage) {
                                    var inputField = $('[name="condition_id[]"]:eq(' + index + ')');
                                    inputField.addClass('is-invalid');
                                    inputField.closest('.form-group').append(
                                        '<div class="invalid-feedback">' + errorMessage + '</div>'
                                    );
                                });
                            } else {
                                // For non-array fields
                                var inputField = $('[name="' + key + '"]');
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] + '</div>'
                                );
                            }
                        });
                    }
                } else if (xhr.status === 500) {
                    var errorMessage = xhr.responseJSON
                        .message; // Assuming the server sends an error message in the response
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                            'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                            '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                            errorMessage + ' !</h4>' + '</div>' + '</div>'
                        , showCancelButton: true
                        , showConfirmButton: false
                        , cancelButtonClass: 'btn btn-primary'
                        , cancelButtonText: 'Dismiss'
                        , buttonsStyling: false
                        , showCloseButton: true
                    }).then(() => {
                        // location.reload();
                    });
                }
            }
            , complete: function() {
                // Enable the save button after the request is complete
                $('#saveButton').prop('disabled', false);
            }
        });
    }
    </script>
@endsection
