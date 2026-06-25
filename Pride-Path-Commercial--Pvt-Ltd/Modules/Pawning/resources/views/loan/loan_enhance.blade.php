@extends('layouts.master')
@section('title')
   Pawning
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Loan
        @endslot
        @slot('title')
            Enhancement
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
                    <h4 class="card-title mb-0 flex-grow-1">Loan Enhancement</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="submitForm2" method="POST" action="">
                        @csrf
                        <input type="hidden" id="id">
                        <input type="hidden" id="loan_id" name="loan_id" value="{{ $loan->id }}">
                        <input type="hidden" name="customer_id" id="customer_id" @if($customer)
                        value="{{  $customer->id }}"
                            @endif >
                        <input type="hidden" name="product_advance_amount" id="product_advance_amount">

                        <fieldset>
                            <div class="row mb-4 " id="disabled-div">
                                <div class="form-group col-md-3">
                                    <label for="name" class=" col-form-label text-md-end text-start">Loan Code
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="loan_code" name="loan_code" @if($loan)
                                    value="{{$loan->code}}"
                                        @endif />
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name" class=" col-form-label text-md-end text-start">NIC
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="nic" name="nic" @if($customer)
                                    value="{{$customer->nic}}"
                                        @endif />
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name" class=" col-form-label text-md-end text-start">Customer Code
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="customer_code"
                                           name="customer_code" @if($customer)
                                           value="{{$customer->code}}"
                                        @endif />
                                </div>
                                <div class="form-group col-md-3">
                                    <label for="name" class=" col-form-label text-md-end text-start">Customer Name
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="customer_name"
                                           name="customer_name"
                                           readonly @if($customer)
                                           value="{{$customer->name_with_initial}}"
                                        @endif />
                                </div>
                            </div>
                        </fieldset>
                        <fieldset class="mt-3 mb-3">
                            <div class="row">
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Product
                                    </label>
                                    <select class="form-control" id="product_id" name="product_id">
                                        <option value="">--Select One--</option>
                                        @foreach ($product as $item)
                                            <option value="{{ $item->id }}" @if ($loan->product_id==$item->id ) selected @endif> {{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start"> Period
                                    </label>
                                    <select class="form-control" id="period" name="period">
                                        {{-- <option value="">--Select One--</option> --}}
                                        @foreach ( $period as $item)
                                            <option value="{{  $item->period_name->id }}" @if ( $item->period_name->id==$loan->period) selected @endif>{{ $item->period_name->period }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>
                            <div class="row mb-4">
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Interest Rate
                                    </label>
                                    <input type="text" class="form-control col-md-4" id="interest" name="interest"
                                           readonly value="{{ $loan->interest_amount }}"/>
                                </div>
                                <div class="form-group col-md-6">
                                    <label for="name" class=" col-form-label text-md-end text-start">Type
                                    </label>
                                    <select class="form-control " id="type_id" name="type_id">
                                        <option value="">--Select One--</option>
                                        @foreach ($types as $item)
                                            <option value="{{ $item->id }}" @if($item->id==$loan->type_id) selected @endif> {{ $item->pawning_type }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </fieldset>
                    </form>
                    <div class="card-body">
                        <form id="submitForm" method="POST" action="{{ route('loans.enhance.store') }}">
                            @csrf
                            <input type="hidden" id="loan_customer_id" name="customer_id" @if($customer)
                            value="{{  $customer->id }}"
                                @endif>
                                <input type="hidden" id="loan_id" name="loan_id" value="{{ $loan->id }}" >
                                <input type="hidden" id="total_loan_max_amount" name="total_loan_max_amount" >
                            <table class="table table-striped table-bordered data-table" id='temp_loan_data'>
                                <thead class="table-light">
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
                                <th>Advance Loan Amount</th>
                                <th style='text-align: right;'><input type="text" style="text-align: right;"
                                                                      class="form-control" name="loan_amount"
                                                                      id="loan_amount"></th>
                                </tr>
                                <td colspan='7'></td>
                                <th>Total Paid Amount</th>
                                <th style='text-align: right;'>
                                    <input type="text" style="text-align: right;" class="form-control" name="total_payments"id="total_payments">
                                </th>
                                </tr>
                                <td colspan='7'></td>
                                <th>Settlement Amount</th>
                                <th style='text-align: right;'><input type="text" style="text-align: right;"
                                                                      class="form-control" name="balance_amount"
                                                                      id="balance_amount"></th>
                                </tr>
                                <tr>
                                <td colspan='7'></td>
                                <th>Payment Amount</th>
                                <th style='text-align: right;'><input type="text" style="text-align: right;"
                                                                      class="form-control" name="enhance_amount"
                                                                      id="enhance_amount"></th>
                                </tr>
                                <tr>
                                    <td colspan='7'></td>
                                    <th>Blance Amount</th>
                                    <th style='text-align: right;'><input type="text" style="text-align: right;"
                                                                          class="form-control" name="loan_balance_amount"
                                                                          id="loan_balance_amount" ></th>
                                </tr>
                                <tr>
                                    <td colspan='7'></td>
                                    <th>Period</th>
                                    <th style='text-align: right;'>
                                        <select class="form-control " id="change_period" name="change_period">
                                            <option value="">--Select One--</option>
                                            @foreach ($period as $item)
                                            <option value="{{  $item->period_name->id }}">{{ $item->period_name->period }}</option>
                                            @endforeach
                                        </select>
                                    </th>
                                </tr>
                                <tr>
                                    <td colspan='7'></td>
                                    <th>remark</th>
                                    <th style='text-align: right;'><input type="text" style="text-align: right;"
                                                                          class="form-control" name="remark"
                                                                          id="remark"></th>
                                </tr>

                                </tfoot>
                            </table>
                        </form>
                    </div>

                    <br/>
                    <div class="row">
                        <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                    </div>
                    <table class="table table-striped table-bordered data-table mt-4" id='enhance_data'>
                        <thead class="table-light">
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
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>

    <script>
        $( document ).ready(function() {
            disableTextBox();
            searchData();
            $('#enhance_amount').on('keyup', function(){
                let val = $(this).val();
                let settlement_amount=$("#balance_amount").val();
                let loan_balance_amount =settlement_amount-val;
                if(loan_balance_amount >=0){
                $("#loan_balance_amount").val(parseFloat(loan_balance_amount).toFixed(2));
                }else{
                    $("#loan_balance_amount").val("");
                    $(this).val("");
                }

            });

        });
        let total_max_amount = 0;

        function TempsubmitForm2() {
            // Disable the save button to prevent multiple submissions
            $('#saveButton').prop('disabled', true);
            // Clear previous error messages and styling
            $('.text-danger').remove();
            $('.is-invalid').removeClass('is-invalid');
            $('.invalid-feedback').remove();
            enableTextBox();
            var formData = $('#submitForm2').serialize(); // Serialize form data
            $.ajax({
                type: 'POST',
                url: $('#submitForm2').attr('action'),
                data: formData,
                dataType: 'json', // Specify the expected data type
                success: function (response) {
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

                error: function (xhr, status, error) {
                    // Handle error response
                    console.error(error);

                    // Display validation messages
                    if (xhr.status === 422) {
                        // Handle validation errors
                        var errors = xhr.responseJSON.errors;
                        if (errors) {
                            $.each(errors, function (key, value) {
                                var inputField = $('[name="' + key + '"]');
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] + '</div>');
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
                complete: function () {
                    // Enable the save button after the request is complete
                    $('#saveButton').prop('disabled', false);
                }
            });
        }


        function getProductPeriod(){
            let loan_id = $("#loan_id").val();
            const url = '/enhance_loan_request/get_change_period_id';
            let product_id=$("#product_id").val();
            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                data: {
                    loan_id: loan_id,
                    product_id: product_id,
                },
                success: function (data) {
                    $('#change_period').val(data.data.period_id)
                },
                error: function (xhr, status, error) {
                    showErrorModal(JSON.parse(xhr.responseText).message);
                }
            });
        }

        function searchData() {
            $("#temp_loan_data tbody").empty();
            let loan_id = $("#loan_id").val();
            const url = '/pawning/enhance_loan_request/load';
            const table = "#temp_loan_data";
            const table3 = "#enhance_data";
            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                data: {
                    loan_id: loan_id,
                },
                success: function (data) {
                    const resultRows = buildResultRows2(data);
                    $(table + " tbody").empty().append(resultRows);
                    const resultRows3 = buildResultRows3(data);
                    $(table3 + " tbody").empty().append(resultRows3);
                },
                error: function (xhr, status, error) {
                    showErrorModal(JSON.parse(xhr.responseText).message);
                }
            });
        }

        function buildResultRows2(data) {
            $("#max_loan_amount").val('');
            $("#loan_amount").val(parseFloat(data.laon.loan_amount).toFixed(2));
            let balance_am=0;
            let total_fees=data.total_fees??0
            if(data.laon.current_loan_amount >0){
                balance_am=data.laon.current_loan_amount;
            }else{
                balance_am=data.laon.loan_amount+total_fees;
            }

            $("#balance_amount").val(parseFloat(balance_am).toFixed(2));
            $("#total_payments").val(parseFloat(data.total_payments).toFixed(2));

            let resulttag = "";
            let total_max_val = 0;
            $.each(data.laon.articles, function (key, article) {
                if(article.article_status==0){
                total_max_val += parseFloat(article.max_value, 2);
                resulttag += "<tr>";
                resulttag += "<td>" + ++key + "</td>";
                resulttag += "<td>" + article.category.name + "</td>";
                resulttag += "<td>" + article.category.pawning_type.pawning_type + "</td>";
                resulttag += "<td>";
                $.each(article.conditions, function (index, condition) {
                    resulttag += condition.condition_names.name + "<br>";
                });
                resulttag += "</td>";
                resulttag += "<td>" + article.gross_Weight + "</td>";
                resulttag += "<td>" + article.net_Weight + "</td>";
                resulttag += "<td>" + article.actual_ct.code+ "</td>";
                resulttag += "<td>" + article.densimeter_ct.code+ "</td>";
                resulttag += "<th style='text-align: right;'>" + article.max_value.toFixed(2) + "</th>";
                resulttag += "<td>";
                resulttag += "<button class='btn btn-sm btn-danger btnDelete' data-id='" + article.id + "'>";
                resulttag += "<i class='ri-delete-bin-line'></i></button>";
                resulttag += "</td>";
                resulttag += "</tr>";
            }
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
            $("#total_loan_max_amount").val(total_max_val);
            return resulttag;
        }

        function buildResultRows3(data) {
            let resulttag = "";
            let total_max_val = 0;
            $.each(data.laon.articles, function (key, article) {
                if(article.article_status==2){
                total_max_val += parseFloat(article.max_value, 2);
                resulttag += "<tr>";
                resulttag += "<td>" + ++key + "</td>";
                resulttag += "<td>" + article.category.name + "</td>";
                resulttag += "<td>" + article.category.pawning_type.pawning_type + "</td>";
                resulttag += "<td>";
                $.each(article.conditions, function (index, condition) {
                    resulttag += condition.condition_names.name + "<br>";
                });
                resulttag += "</td>";
                resulttag += "<td>" + article.gross_Weight + "</td>";
                resulttag += "<td>" + article.net_Weight + "</td>";
                resulttag += "<td>" + article.actual_ct.code+ "</td>";
                resulttag += "<td>" + article.densimeter_ct.code+ "</td>";
                resulttag += "<th style='text-align: right;'>" + article.max_value.toFixed(2) + "</th>";
                resulttag += "<td>";
                resulttag += "<button class='btn btn-sm btn-danger btnDeleteEnhance' data-id='" + article.id + "'>";
                resulttag += "<i class='ri-delete-bin-line'></i></button>";
                resulttag += "</td>";
                resulttag += "</tr>";
            }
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
        $(document).on('click', '.btnDelete', function (e) {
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
            }).then(function (confirm) {
                if (confirm.isConfirmed) {
                    $.ajax({
                        url: '/pawning/loan/enhance_article/' + id,
                        type: 'post',
                        dataArray: 'json',
                        data: {
                            id: id,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function (result) {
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
                        error: function (result) {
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
        $(document).on('click', '.btnDeleteEnhance', function (e) {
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
            }).then(function (confirm) {
                if (confirm.isConfirmed) {
                    $.ajax({
                        url: '/pawning/loan/enhance_article_reverse/' + id,
                        type: 'post',
                        dataArray: 'json',
                        data: {
                            id: id,
                            _token: "{{ csrf_token() }}"
                        },
                        success: function (result) {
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
                        error: function (result) {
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

        $(document).on('change', '#change_period', function (e) {
          let change_period = $('#change_period').val();
            let loan_id = $("#loan_id").val();
            let change_period_id = $("#change_period").val();
            let product_id=$("#product_id").val();
            const url = '/pawning/enhance_loan_request/change_period';
            const table = "#temp_loan_data";
            $.ajax({
                url: url,
                method: 'GET',
                dataType: 'json',
                data: {
                    loan_id: loan_id,
                    change_period_id:change_period_id,
                    product_id:product_id
                },
                success: function (data) {
                     searchData();
                     getProductPeriod();
                },
                error: function (xhr, status, error) {
                    showErrorModal(JSON.parse(xhr.responseText).message);
                }
            });
        });

        function disableTextBox() {
            $('#nic').prop('disabled', true);
            $('#customer_code').prop('disabled', true)
            $('#customer_name').prop('disabled', true)
            $('#product_id').prop('disabled', true)
            $('#interest').prop('disabled', true)
            $('#period').prop('disabled', true)
            $('#type_id').prop('disabled', true)
            $('#loan_code').prop('disabled', true)
        }
    </script>
@endsection
