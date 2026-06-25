@extends('layouts.master')
@section('title')
    Add Cheque Define
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Add Cheque Define
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Add Cheque Define</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('leasing.leasing_cheque_define.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Code
                                        <span class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="customer_code" id="customer_code"
                                           placeholder="Customer Code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="facility_code" id="facility_code"
                                           placeholder="Facility Code" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="nic" id="nic" placeholder="NIC"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Title <span
                                            class="text-danger">*</span>:</label>
                                    <input name="title" id="title" class="form-control" placeholder="Title" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Name <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="name" id="name"
                                           placeholder="Customer Name" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Amount <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" name="facility_amount" id="facility_amount"
                                           placeholder="Facility Amount" readonly>
                                </div>
                            </div>
                        </div>
                        <fieldset class="mt-3">
                            <div class="row mt-4">
                                <div class="col-md-11" id="payee">
                                    <div class="payee_block">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Payee Name
                                                        <span class="text-danger">*</span>:</label>
                                                    <input id="payee_name_0" type="text" class="form-control"
                                                           name="payee_name[]" placeholder="Payee Name">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">NIC/ BR.
                                                        No.<span class="text-danger">*</span>:</label>
                                                    <input id="nic_br_no_0" type="text" class="form-control"
                                                           name="nic_br_no[]" placeholder="NIC/ BR. No.">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Instructions
                                                        <span class="text-danger">*</span>:</label>
                                                    <select name="instruction[]" class="form-control js-select2"
                                                            id="instruction">
                                                        <option value="">Choose</option>
                                                        <option value="A/C Payee Only">A/C Payee Only</option>
                                                        <option value="A/C Payee Crossing Cancelled Only">A/C Payee
                                                            Crossing Cancelled Only
                                                        </option>
                                                        <option value="Cash Cheque">Cash Cheque</option>
                                                        <option value="Not Negotiable">Not Negotiable</option>
                                                        <option value="Out Dated Cheques">Out Dated Cheques</option>
                                                        <option value="Open Cheque">Open Cheque</option>
                                                        <option value="Post Dated Cheques">Post Dated Cheques
                                                        </option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Payment
                                                        Amount<span class="text-danger">*</span>:</label>
                                                    <input id="payment_amount_0" type="text" class="form-control"
                                                           name="payment_amount[]" placeholder="Payment Amount">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6 mt-1">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Bank Name <span
                                                            class="text-danger">*</span> :</label>
                                                    <select name="bank_id[]" id="bank_id_0"
                                                            class="form-control js-select2 bank">
                                                        <option value=""> Choose</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Branch Name <span
                                                            class="text-danger">*</span> :</label>
                                                    <select name="branch_id[]" id="branch_id_0"
                                                            class="form-control js-select2 branch ">
                                                        <option value=""> Choose</option>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-6 mt-1">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Account Number
                                                        <span
                                                            class="text-danger">*</span> :</label>
                                                    <input type="text" class="form-control" name="bank_account_no[]"
                                                           id="account_no_0" placeholder="Account Number">
                                                </div>
                                            </div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6"></div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Total
                                                        Amount<span class="text-danger">*</span>:</label>
                                                    <input id="total_amount_0" type="text"
                                                           class="form-control totalAmount" name="total_amount[]"
                                                           placeholder="Total Amount" readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-1"></div>
                                        </div>
                                        <div class="row">
                                            <div class="col-md-6"></div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label for="message-text" class="col-form-label">Balance
                                                        Amount<span class="text-danger">*</span>:</label>
                                                    <input id="balance_amount_0" type="text" class="form-control"
                                                           name="balance_amount[]" placeholder="Balance Amount"
                                                           readonly>
                                                </div>
                                            </div>
                                            <div class="col-md-1"></div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-1">
                                    <div class="form-group">
                                        <button class="btn btn-primary" id="addPayee"><i class="bx bx-plus"></i>
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div id="payee_container">
                            </div>
                        </fieldset>
                        <div class="modal-footer mt-3">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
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
                    <h4 class="card-title mb-0 flex-grow-1">Cheque Defines</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('leasing-application-cheque_define-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                    data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Cheque Defines
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col" style="text-transform: capitalize">customer code</th>
                            <th scope="col" style="text-transform: capitalize">Facility code</th>
                            <th scope="col" style="text-transform: capitalize">Cheque Payees</th>
                            <th scope="col">Action</th>
                        </tr>
                        </thead>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('leasing.leasing_cheque_define.index') }}",
                    data: function (d) {
                        // Add additional parameters here if needed
                        d.another_table_param = 'value'; // Example of adding a parameter
                    }
                },
                columns: [
                    {
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'customer.code',
                        name: 'customer.code'
                    },
                    {
                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    },
                    {
                        data: null,
                        name: 'details_control',
                        orderable: false,
                        searchable: false,
                        render: function (data, type, full, meta) {
                            return '<button class="btn btn-sm btn-info details-control" data-id="' + data.id + '">Details</button>';
                        }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
            });

            $('.data-table tbody').on('click', 'button.details-control', function () {
                var tr = $(this).closest('tr');
                var row = table.row(tr);

                if (row.child.isShown()) {
                    // This row is already open - close it
                    row.child.hide();
                    tr.removeClass('shown');
                } else {
                    // Open this row
                    row.child(formatChildRow(row.data())).show();
                    tr.addClass('shown');
                }
            });

            // Function to format child row details
            function formatChildRow(data) {
                var html = '<table class="table table-striped table-bordered">';
                html += '<thead>';
                html += '<tr>';
                html += '<th>Payee Name</th>';
                html += '<th>NIC/BR No</th>';
                html += '<th>Bank Name</th>';
                html += '<th>Account Number</th>';
                html += '<th>Instruction</th>';
                html += '<th>Payment Amount</th>';
                html += '<th>Total Amount</th>';
                html += '</tr>';
                html += '</thead>';
                html += '<tbody>';

                $.each(data.has_payees, function (index, payee) {
                    html += '<tr>';
                    html += '<td>' + payee.payee_name + '</td>';
                    html += '<td>' + payee.nic_br_no + '</td>';
                    html += '<td>' + payee.bank.bank_name + '</td>';
                    html += '<td>' + payee.account_number + '</td>';
                    html += '<td>' + payee.instruction + '</td>';
                    html += '<td>' + payee.payment_amount + '</td>';
                    html += '<td>' + payee.total_amount + '</td>';
                    html += '</tr>';
                });

                html += '</tbody>';
                html += '</table>';

                return html;
            }
        });

        $(document).on('change','#customer_code',function (e) {
            e.preventDefault();
            var code = $(this).val();
            $.ajax({
                url: '{{route('leasing.getCustomer')}}',
                type: 'get',
                data: {
                    code: code
                },
                dataType: 'json',
                success: function (response) {
                    $('.totalAmount').val(parseFloat(response.facility.final_facility_amount).toFixed(2));
                    $('#facility_amount').val(parseFloat(response.facility.final_facility_amount).toFixed(2));
                    $('#facility_code').val(response.facility.facility_code);
                    $('#customer_id').val(response.customer.id);
                    $('#nic').val(response.customer.nic);
                    $('#title').val(response.customer.title.title);
                    $('#name').val(response.customer.name_with_initial);

                    getBank('#bank_id_0');
                },
                error: function (xhr, status, error) {
                    console.log(error);
                }
            });
        });
        function getBank(target) {
            $.ajax({
                url: '{{route('leasing.getBank')}}',
                type: 'get',
                dataType: 'json',
                success: function (response) {
                    console.log(response);

                    var select = $(target);
                    select.empty();
                    select.append($("<option />").text("@lang('translation.choose')"));
                    $.each(response, function (key, bank) {
                        console.log(bank);

                        select.append($("<option />")
                            .val(bank.id)
                            .text(bank.bank_code + " - " + bank.bank_name));
                    });
                    select.trigger('change');
                },
                error: function (xhr, status, error) {
                    console.log(error);
                }
            });
        }

        $(document).ready(function () {
            var payeeCount = 0;

            $('#addPayee').on('click', function (e) {
                e.preventDefault();
                payeeCount++;

                var newPayeeHtml = dynamicTable(payeeCount);
                $('#payee_container').append(newPayeeHtml);

                var newBankSelector = '#bank_id_' + payeeCount;
                getBank(newBankSelector);

                $('.js-select2').select2();
                calculateBalanceAmount(payeeCount);
            });

            function dynamicTable(payeeCount) {
                var html = '';
                html += '<div class="payee_block mt-3">';

                // Payee Name and NIC/BR No.
                html += '<div class="row">';
                html += '<div class="col-md-6">';
                html += '<div class="form-group">';
                html += '<label for="payee_name_' + payeeCount + '" class="col-form-label">Payee Name <span class="text-danger">*</span>:</label>';
                html += '<input type="text" class="form-control" id="payee_name_' + payeeCount + '" name="payee_name[]" placeholder="Payee Name">';
                html += '</div>';
                html += '</div>';
                html += '<div class="col-md-5">';
                html += '<div class="form-group">';
                html += '<label for="nic_br_no_' + payeeCount + '" class="col-form-label">NIC/ BR. No.<span class="text-danger">*</span>:</label>';
                html += '<input type="text" class="form-control" id="nic_br_no_' + payeeCount + '" name="nic_br_no[]" placeholder="NIC/ BR. No.">';
                html += '</div>';
                html += '</div>';
                html += '<div class="col-md-1">';
                html += '<div class="form-group">';
                html += '<button class="btn btn-danger removePayee"><i class="bx bx-minus"></i></button>';
                html += '</div>';
                html += '</div>';
                html += '</div>'; // End row

                // Instructions and Payment Amount
                html += '<div class="row">';
                html += '<div class="col-md-6">';
                html += '<div class="form-group">';
                html += '<label for="instruction_' + payeeCount + '" class="col-form-label">Instructions <span class="text-danger">*</span>:</label>';
                html += '<select name="instruction[]" id="instruction_' + payeeCount + '" class="form-control js-select2">';
                html += '<option value="">Choose</option>';
                html += '<option value="A/C Payee Only">A/C Payee Only</option>';
                html += '<option value="A/C Payee Crossing Cancelled Only">A/C Payee Crossing Cancelled Only</option>';
                html += '<option value="Cash Cheque">Cash Cheque</option>';
                html += '<option value="Not Negotiable">Not Negotiable</option>';
                html += '<option value="Out Dated Cheques">Out Dated Cheques</option>';
                html += '<option value="Open Cheque">Open Cheque</option>';
                html += '<option value="Post Dated Cheques">Post Dated Cheques</option>';
                html += '</select>';
                html += '</div>';
                html += '</div>';
                html += '<div class="col-md-5">';
                html += '<div class="form-group">';
                html += '<label for="payment_amount_' + payeeCount + '" class="col-form-label">Payment Amount<span class="text-danger">*</span>:</label>';
                html += '<input type="text" class="form-control payment_amount" id="payment_amount_' + payeeCount + '" name="payment_amount[]" placeholder="Payment Amount">';
                html += '</div>';
                html += '</div>';
                html += '<div class="col-md-1"></div>';
                html += '</div>'; // End row

                // Bank Name and Account Number
                html += '<div class="row">';
                html += '<div class="col-md-6">';
                html += '<div class="form-group">';
                html += '<label for="bank_id_' + payeeCount + '" class="col-form-label">Bank Name <span class="text-danger">*</span> :</label>';
                html += '<select name="bank_id[]" id="bank_id_' + payeeCount + '" class="form-control js-select2 bank">';
                html += '<option value=""> Choose</option>';
                html += '</select>';
                html += '</div>';
                html += '</div>';
                html += '<div class="col-md-5">';
                html += '<div class="form-group">';
                html += '<label for="branch_id_' + payeeCount + '" class="col-form-label">Branch Name <span class="text-danger">*</span> :</label>';
                html += '<select name="branch_id[]" id="branch_id_' + payeeCount + '" class="form-control js-select2 branch">';
                html += '<option value=""> Choose</option>';
                html += '</select>';
                html += '</div>';
                html += '</div>';
                html += '</div>';
                html += '<div class="col-md-6">';
                html += '<div class="form-group">';
                html += '<label for="bank_account_no_' + payeeCount + '" class="col-form-label">Account Number <span class="text-danger">*</span> :</label>';
                html += '<input type="text" class="form-control" id="account_no_' + payeeCount + '" name="bank_account_no[]" placeholder="Account Number">';
                html += '</div>';
                html += '</div>';
                html += '</div>'; // End row

                // Total Amount
                html += '<div class="row">';
                html += '<div class="col-md-6"></div>';
                html += '<div class="col-md-5">';
                html += '<div class="form-group">';
                html += '<label for="total_amount_' + payeeCount + '" class="col-form-label">Total Amount<span class="text-danger">*</span>:</label>';
                html += '<input type="text" class="form-control total_amount" id="total_amount_' + payeeCount + '" name="total_amount[]" placeholder="Total Amount" readonly>';
                html += '</div>';
                html += '</div>';
                html += '<div class="col-md-1"></div>';
                html += '</div>'; // End row

                // Balance Amount
                html += '<div class="row">';
                html += '<div class="col-md-6"></div>';
                html += '<div class="col-md-5">';
                html += '<div class="form-group">';
                html += '<label for="balance_amount_' + payeeCount + '" class="col-form-label">Balance Amount<span class="text-danger">*</span>:</label>';
                html += '<input type="text" class="form-control balance_amount" id="balance_amount_' + payeeCount + '" name="balance_amount[]" placeholder="Balance Amount" readonly>';
                html += '</div>';
                html += '</div>';
                html += '<div class="col-md-1"></div>';
                html += '</div>'; // End row

                html += '</div>'; // End payee_block

                return html;
            }

            $(document).on('click', '.removePayee', function (e) {
                e.preventDefault();
                $(this).closest('.payee_block').remove();
                updateTotalAndBalance();
            });

            function updateTotalAndBalance() {
                var totalAmount = 0;
                var paymentAmount = 0;

                $('.total_amount').each(function () {
                    totalAmount += parseFloat($(this).val()) || 0;
                });

                $('.payment_amount').each(function () {
                    paymentAmount += parseFloat($(this).val()) || 0;
                });

                var balanceAmount = totalAmount - paymentAmount;
                balanceAmount = isNaN(balanceAmount) ? 0 : balanceAmount.toFixed(2);
                $('#balance_amount_' + payeeCount).val(parseFloat(balanceAmount).toFixed(2) || 0);
            }

            function calculateBalanceAmount(payeeCount) {
                var count = payeeCount - 1;
                var initialTotalAmount = parseFloat($('#balance_amount_' + count).val()) || 0;
                initialTotalAmount = isNaN(initialTotalAmount) ? 0 : initialTotalAmount.toFixed(2);
                $('#total_amount_' + payeeCount).val(initialTotalAmount);
                $('#payee_container').on('input', '#payment_amount_' + payeeCount + ', #total_amount_' + count, function () {
                    var paymentAmount = parseFloat($('#payment_amount_' + payeeCount).val()) || 0;
                    var totalAmount = parseFloat($('#total_amount_' + payeeCount).val()) || 0;
                    var balanceAmount = totalAmount - paymentAmount;
                    $('#balance_amount_' + payeeCount).val(parseFloat(balanceAmount).toFixed(2) || 0);
                });
            }

            $(document).on('input', '.payment_amount, .total_amount', function () {
                updateTotalAndBalance();
            });

            $('#payment_amount_0').on('input', function () {
                payeeCount = 0;
                var paymentAmount = parseFloat($('#payment_amount_' + payeeCount).val()) || 0;
                var totalAmount = parseFloat($('#total_amount_' + payeeCount).val()) || 0;
                var balanceAmount = totalAmount - paymentAmount;
                $('#balance_amount_' + payeeCount).val(parseFloat(balanceAmount).toFixed(2) || 0);
            });

            $('.add-new').on('click', function () {
                $('#modalTitle').text('Add Cheque Define');
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('.save-button').removeClass('btn-success').text('Add');
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').find('input[name="_method"]').remove();
                $('#submitForm').attr('action', '{{ route('leasing.leasing_cheque_define.store') }}');
                $('#payee_container').empty();
            });

            $(document).on('click', '.btnEdit', function () {
                var id = $(this).data('id');
                $('#modalTitle').text('Edit Cheque Define');
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('.save-button').addClass('btn-success').text('Update');
                $.ajax({
                    url: '/leasing/leasing-cheque-define/' + id + '/edit',
                    type: 'get',
                    dataType: 'json',
                    success: function (response) {
                        getBank(bank_id_0);
                        $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                        $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                        $('#submitForm').attr('action', '{{ route('leasing.leasing_cheque_define.update', '') }}/' + id);
                        $('#customer_code').val(response.customer.code).trigger('change');
                        $('#facility_code').val(response.facility.facility_code);
                        $('#nic').val(response.customer.nic);
                        $('#title').val(response.customer.title.title);
                        $('#name').val(response.customer.name_with_initial);
                        $('#facility_amount').val(response.facility.final_facility_amount);

                        $('#payee_container').empty();

                        if (response.has_payees && response.has_payees.length > 0) {
                            for (let i = 0; i < response.has_payees.length; i++) {
                                let payeeCount = i;
                                if ((payeeCount == 0)) {
                                    console.log(response.has_payees[i].bank_id);
                                    $('#payee_name_' + payeeCount).val(response.has_payees[i].payee_name);
                                    $('#nic_br_no_' + payeeCount).val(response.has_payees[i].nic_br_no);
                                    $('#instruction').val(response.has_payees[i].instruction).trigger('change');

                                    setTimeout(function() {
                                        $('#bank_id_0').val(response.has_payees[i].bank_id).trigger('change');
                                    }, 500);

                                    $('#payment_amount_' + payeeCount).val(parseFloat(response.has_payees[i].payment_amount).toFixed(2));
                                    $('#account_no_' + payeeCount).val(response.has_payees[i].account_number);
                                    $('#total_amount_' + payeeCount).val(parseFloat(response.has_payees[i].total_amount).toFixed(2));
                                    $('#balance_amount_' + payeeCount).val(parseFloat(response.has_payees[i].balance_amount).toFixed(2));
                                } else {
                                    getBank('#bank_id_' + payeeCount);
                                    var payeeHtml = dynamicTable(payeeCount);
                                    // Append the generated HTML to the payee_container
                                    $('#payee_container').append(payeeHtml);

                                    // Populate fields for each payee
                                    $('#payee_name_' + payeeCount).val(response.has_payees[i].payee_name);
                                    $('#nic_br_no_' + payeeCount).val(response.has_payees[i].nic_br_no);
                                    $('#instruction_' + payeeCount).val(response.has_payees[i].instruction).trigger('change');

                                    setTimeout(function(payeeCount, payee) {
                                        return function() {
                                            $('#bank_id_' + payeeCount).val(payee.bank_id).trigger('change');
                                            $('#branch_id_' + payeeCount).val(payee.branch_id).trigger('change');
                                        };
                                    }(payeeCount, response.has_payees[i]), 1000);

                                    $('#payment_amount_' + payeeCount).val(parseFloat(response.has_payees[i].payment_amount).toFixed(2));
                                    $('#account_no_' + payeeCount).val(response.has_payees[i].account_number);
                                    $('#total_amount_' + payeeCount).val(parseFloat(response.has_payees[i].total_amount).toFixed(2));
                                    $('#balance_amount_' + payeeCount).val(parseFloat(response.has_payees[i].balance_amount).toFixed(2));
                                }
                            }
                        }
                    },
                    error: function (xhr, status, error) {
                        console.log(error);
                    }
                });

                $('#varyingcontentModal').modal('show');
            });
        });

        $(document).on('change', '.bank', function() {
            try {
                var id = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: '/group_loan/facility_details/get_bank_branches/' + id,
                    dataType: 'json',
                    success: function(response) {
                        var select = $('.branch');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response, function(index, option) {
                            select.append('<option value="' + option.id + '">' + option
                                .bank_branch_code + " - " + option.bank_branch_name +
                                '</option>');
                        });
                        select.trigger('change');
                    },
                    error: function(xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

    </script>
@endsection
