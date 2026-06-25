@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Other Charges Payments
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Other Charges Payments
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Other Charges Payments</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('business_loan.routes.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code :</label>
                                    <input type="text" class="form-control" name="loan_code" id="loan_code">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Name :</label>
                                    <input type="text" class="form-control" name="name" id="name" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC No. :</label>
                                    <input type="text" class="form-control" name="nic" id="nic" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Loan Amount :</label>
                                    <input type="text" class="form-control" name="loan_amount" id="loan_amount"
                                           readonly>
                                </div>
                            </div>
                        </div>
                        <div id="chargeType">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Charges Type :</label>
                                        <select name="charges_type" id="charges_type" class="form-control">
                                            <option value=""> Choose</option>
                                            @foreach($charges as $charge)
                                                <option value="{{$charge->id}}"> {{$charge->loan_charge}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Payment Amount :</label>
                                        <input type="text" class="form-control" name="payment_amount"
                                               id="payment_amount">
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Balance Amount :</label>
                                        <input type="text" class="form-control" name="balance_amount"
                                               id="balance_amount">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Payment Type :</label>
                                    <select name="payment_type" id="payment_type" class="form-control">
                                        <option value=""> Choose</option>
                                        <option value="cash"> Cash</option>
                                        <option value="cheque"> Cheque</option>
                                        <option value="transfer"> Fund Transfer</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="is_cheque row" style="display: none">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Cheque No. :</label>
                                    <input type="text" class="form-control" name="cheque_no"
                                           id="cheque_no">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Cheque Date :</label>
                                    <input type="checkbox" class="form-control" name="cheque_date" id="cheque_date"
                                           id="default_including" data-provider="flatpickr"
                                           data-date-format="d M, Y"
                                           data-deafult-date="Your Default Date">
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 is_fund_transfers row" style="display: none">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Reference No. :</label>
                                <input type="text" class="form-control" name="reference_no"
                                       id="reference_no">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Remark :</label>
                                    <textarea name="remark" id="remark" cols="30" rows="10"
                                              class="form-control"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" data-bs-backdrop="static" id="rejectModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Reject Other Charges Payments</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="">

                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code :</label>
                                    <input type="text" class="form-control" name="loan_code" id="loan_code" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Name :</label>
                                    <input type="text" class="form-control" name="name" id="name" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC No. :</label>
                                    <input type="text" class="form-control" name="nic" id="nic" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Loan Amount :</label>
                                    <input type="text" class="form-control" name="loan_amount" id="loan_amount"
                                           readonly>
                                </div>
                            </div>
                        </div>
                        <div id="chargeType">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Charges Type :</label>
                                        <select name="charges_type" id="charges_type" class="form-control">
                                            <option value=""> Choose</option>
                                            @foreach($charges as $charge)
                                                <option value="{{$charge->id}}"> {{$charge->loan_charge}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Payment Amount :</label>
                                        <input type="text" class="form-control" name="payment_amount"
                                               id="payment_amount" readonly>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Balance Amount :</label>
                                        <input type="text" class="form-control" name="balance_amount"
                                               id="balance_amount" readonly>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Payment Type :</label>
                                    <select name="payment_type" id="payment_type" class="form-control">
                                        <option value=""> Choose</option>
                                        <option value="cash"> Cash</option>
                                        <option value="cheque"> Cheque</option>
                                        <option value="transfer"> Fund Transfer</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="is_cheque row" style="display: none">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Cheque No. :</label>
                                    <input type="text" class="form-control" name="cheque_no"
                                           id="cheque_no" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Cheque Date :</label>
                                    <input type="checkbox" class="form-control" name="cheque_date" id="cheque_date"
                                           id="default_including" data-provider="flatpickr"
                                           data-date-format="d M, Y"
                                           data-deafult-date="Your Default Date" readonly>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 is_fund_transfers row" style="display: none">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Reference No. :</label>
                                <input type="text" class="form-control" name="reference_no"
                                       id="reference_no" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Remark :</label>
                                    <textarea name="remark" id="remark" cols="30" rows="10"
                                              class="form-control" readonly></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Reject Remark :</label>
                                    <textarea name="reject_remark" id="reject_remark" cols="30" rows="10"
                                              class="form-control"></textarea>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-warning">Reject</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Other Charges Payments</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{--                    @can('create-role')--}}
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Payment Charges
                        </button>
                    </div>
                    {{--                    @endcan--}}
                    {{--                    <table class="table table-striped table-bordered data-table">--}}
                    {{--                        <thead class="table-light">--}}
                    {{--                        <tr>--}}
                    {{--                            <th scope="col">Id</th>--}}
                    {{--                            <th scope="col" style="text-transform: capitalize">customer code</th>--}}
                    {{--                            <th scope="col" style="text-transform: capitalize">loan code</th>--}}
                    {{--                            <th scope="col" style="text-transform: capitalize">route</th>--}}
                    {{--                            <th scope="col" style="text-transform: capitalize">cro</th>--}}
                    {{--                            <th scope="col" style="text-transform: capitalize">inspection date</th>--}}
                    {{--                            <th scope="col" style="text-transform: capitalize">facility amount</th>--}}
                    {{--                            <th scope="col" style="text-transform: capitalize">interest rate</th>--}}
                    {{--                            <th scope="col" style="text-transform: capitalize">repayment type</th>--}}
                    {{--                            <th scope="col" style="text-transform: capitalize">period</th>--}}
                    {{--                            <th scope="col" style="text-transform: capitalize">installment</th>--}}
                    {{--                            <th scope="col">Action</th>--}}
                    {{--                        </tr>--}}
                    {{--                        </thead>--}}
                    {{--                        <tbody>--}}
                    {{--                        </tbody>--}}
                    {{--                    </table>--}}

                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    {{-- yajra dataTables --}}
    <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
    <script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
    {{-- yajra dataTables --}}
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true
                , serverSide: true
                ajax: "{{ route('business_loan.routes.index') }}",
                columns: [{
                    data: 'id',
                    name: 'id'
                },
                    {
                        data: 'customer_code',
                        name: 'customer_code'
                    },
                    {
                        data: 'loan_code',
                        name: 'loan_code'
                    },
                    {
                        data: 'route',
                        name: 'route'
                    },
                    {
                        data: 'cro',
                        name: 'cro'
                    },
                    {
                        data: 'inspection_date',
                        name: 'inspection_date'
                    },
                    {
                        data: 'facility_amount',
                        name: 'facility_amount'
                    },
                    {
                        data: 'interest_rate',
                        name: 'interest_rate'
                    },
                    {
                        data: 'repayment_type',
                        name: 'repayment_type'
                    },
                    {
                        data: 'period',
                        name: 'period'
                    },
                    {
                        data: 'installment',
                        name: 'installment'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],

            });
        });

        $('#payment_type').change(function (e) {
            e.preventDefault();
            if ($(this).val() == 'cheque') {
                $('.is_cheque').show(1000);
                $('.is_fund_transfers').hide(1000);
            } else if ($(this).val() == 'transfer') {
                $('.is_cheque').hide(1000);
                $('.is_fund_transfers').show(1000);
            } else {
                $('.is_cheque').hide(1000);
                $('.is_fund_transfers').hide(1000);
            }
        });

        $('#loan_code').blur(function (e) {
            var code = $(this).val();
            console.log(code);
            $.ajax({
                url: '/group_loan/group_loan_charges/getChargesByLoanCode/' + code,
                method: 'get',
                dataType: 'json',
                success: function (res) {
                    var html = '';
                    $('#name').val(res.facility_details.customer.name_with_initials);
                    $('#nic').val(res.facility_details.customer.nic);
                    $('#loan_amount').val(res.facility_details.facility_amount);
                    $('#chargeType').empty();
                    $.each(res.facility_details.charges, function (index, value) {
                        html = '<div class="parent">'
                        html += '<div class="col-md-6"><div class="form-group"><label for="message-text" class="col-form-label">Charges Type :</label><select name="charges_type[]" id="charges_type" class="form-control"><option value=""> Choose</option>';
                        $.each(res.charges_types, function (k, v) {
                            if (value.charge_id === v.id)
                                html += '<option value="' + v.id + ' selected> ' + v.loan_charge + '</option>';
                            else
                                html += '<option value="' + v.id + '> ' + v.loan_charge + '</option>';
                        });
                        html += '</select></div></div>';
                        if (value.value_type === 'amount') {
                            html += '<div class="col-md-3"><div class="form-group"><label for="message-text" class="col-form-label">Payment Amount :</label>' +
                                '<input type="hidden" class="hid_payment_amount" name="hid_payment_amount[]" value="' + value.value + '">' +
                                '<input type="text" class="form-control" name="payment_amount[]" id="payment_amount" value="' + value.value + '">' +
                                '</div></div>';
                        } else {
                            var facilityAmount = res.facility_details.facility_amount;
                            var calculatedValue = (facilityAmount * 1.5) / 100;
                            html += '<div class="col-md-3"><div class="form-group"><label for="message-text" class="col-form-label">Payment Amount :</label>' +
                                '<input type="hidden" class="hid_payment_amount" name="hid_payment_amount[]" value="' + value.value + '">' +
                                '<input type="text" class="form-control" name="payment_amount[]" id="payment_amount" value="' + calculatedValue + '"></div></div>';
                        }
                        html += '<div class="col-md-3"><div class="form-group"><label for="message-text" class="col-form-label">Balance Amount :</label><input type="text" class="form-control balance_amount" name="balance_amount[]" id="balance_amount"></div></div>';
                        html += '</div>'
                        $('#chargeType').append(html);
                    });
                },
                error: function (res) {
                    console.log('error');
                    console.log(res);
                }
            });
        });

        $(document).on('blur', '#payment_amount', function (e) {
            e.preventDefault();
            var pay_amount = $(this).val();
            var $parent = $(this).closest('.parent');
            var balance_amount = $parent.find('.balance_amount');
            var hid_payment_amount = $parent.find('.hid_payment_amount').val();
            if (pay_amount < hid_payment_amount) {
                balance_amount.val(hid_payment_amount - pay_amount);
            } else if (pay_amount > hid_payment_amount) {
                Swal.fire({
                    html: '<div class="mt-3">' +
                        '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                        'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                        '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>Payment amount cannot be grater than ' + hid_payment_amount + ' !</h4>' + '</div>' + '</div>',
                    showCancelButton: true,
                    showConfirmButton: false,
                    cancelButtonClass: 'btn btn-primary',
                    cancelButtonText: 'Dismiss',
                    buttonsStyling: false,
                    showCloseButton: true
                })
            }
        });

        $(document).on('click', '.btnReject', function (e) {
            e.preventDefault();
            $('#rejectModal').modal('show');
            try {
                var data = $(this).data('data');

                $('#submitForm').attr('action', '{{ route('group_loan.group_loan_charges.update', '') }}/' + data.id);
                $('#submitForm').append('@method("put")');

                $('#loan_code').val(data.facility_code);
                $('#name').val(data.facility.name_with_initials);
                $('#nic').val(data.facility.nic);
                $('#loan_amount').val(data.loan_amount);
                $('#charges_type').val(data.charges_type);
                $('#payment_amount').val(data.payment_amount);
                $('#balance_amount').val(data.balance_amount);
                $('#payment_type').val(data.payment_type);
                $('#cheque_no').val(data.cheque_no);
                $('#cheque_date').val(data.cheque_date);
                $('#reference_no').val(data.reference_no);
                $('#remark').val(data.remark);

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

    </script>
@endsection
