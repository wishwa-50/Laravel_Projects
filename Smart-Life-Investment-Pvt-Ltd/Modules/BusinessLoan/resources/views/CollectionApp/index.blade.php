@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }

</style>
<style>
    .enlarge-on-hover {
        transition: transform 0.3s ease-in-out;
        /* Add a smooth transition effect */
    }

    .enlarge-on-hover:hover {
        transform: scale(3);
        /* Enlarge the image on hover */
    }

</style>
@section('title')
Collection Data
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Business Loan
@endslot
@slot('li_2')
Cashier
@endslot
@slot('title')
Collection Data
@endslot
@endcomponent
<div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="exampleModalgridLabel" aria-modal="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalgridLabel">Collection Data Rejection Request</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitFormApproved" method="POST" action="{{ route('bl.collection_data_rejection_request') }}">
                    @csrf
                    <input type="hidden" name="record_id" id="record_id">
                    <div class="row g-3">
                        <div class="col-xxl-12">
                            <div class="form-group">
                                <label for="reject_reason" class="form-label">Comment</label>
                                <textarea class="form-control" id="reject_reason" name="comment" placeholder="Enter Comment"></textarea>
                            </div>
                        </div>
                        <!--end col-->
                        <div class="col-lg-12">
                            <div class="hstack gap-2 justify-content-end">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary" id="submitFormBtnApproved">Save</button>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                </form>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card ">
            <div class="card-header">
                <h5 class="card-title mb-0">Collection Data</h5>
            </div>
            <div class="card-body table-responsive">
                <form id="submitForm" method="POST" action="{{ route('business_loan.bl_collection_data_sheet.store') }}">
                    @csrf
                    <table id="dataSheet" class="table mt-4 table-bordered  table-striped align-middle data-table" style="width:100%">
                        <thead class="table-light">
                            <tr>
                                <th scope="col" style="width: 10px;">
                                    <div class="form-check">
                                        <input class="form-check-input fs-15" type="checkbox" id="checkAll" value="option">
                                    </div>
                                </th>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Code</th>
                                <th scope="col">NIC</th>
                                <th scope="col">Facility Code</th>
                                <th scope="col">User Name</th>
                                <th scope="col">Date & Time</th>
                                <th scope="col">Status</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Confirm Cashier</th>
                                <th scope="col">Action</th>
                            </tr>

                        </thead>
                        <tbody>
                        </tbody>
                        <tfoot>
                            <th colspan="9" style="text-align:right">Total:</th>
                            <th></th>
                            <th></th>
                        </tfoot>
                    </table>
                    <div>
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Total Collection Amount<span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="total_selected_amount" id="total_selected_amount" readonly>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Confirm Cashier Amount<span class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="confirm_cashier_total_amount" id="confirm_cashier_total_amount" readonly>
                                </div>
                            </div>
                            <!-- Add a textbox to display the total -->
                            @can('business_loan-cashier-collection_data-create')
                            <div class="col-md-3">
                                <div class="form-group" style="margin-top:40px;">
                                <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                                <div class="spinner-border text-primary" role="status" style="display: none"></div>
                            </div>
                            </div>
                            @endcan
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <!--end col-->
</div>
<!--end row-->
@endsection
@section('script')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script type="text/javascript">
    $(function() {
        var table = $('.data-table').DataTable({
            dom: '<"top"lBf>rt<"bottom"ip><"clear">'
            , buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
            , processing: true
            , serverSide: true
            , ajax: "{{ route('business_loan.bl_collection_data_sheet.index') }}"
            , pageLength: 100
            , columns: [{
                    data: 'check_box'
                    , name: 'check_box'
                    , orderable: false
                    , searchable: false
                }
                , {
                    data: 'DT_RowIndex'
                    , name: 'DT_RowIndex'
                }
                , {
                    data: 'facility.customer.name_with_initial'
                    , name: 'facility.customer.name_with_initial'
                }
                , {
                    data: 'facility.customer.code'
                    , name: 'facility.customer.code'
                }
                , {
                    data: 'facility.customer.nic'
                    , name: 'facility.customer.nic'
                }
                , {
                    data: 'facility.facility_code'
                    , name: 'facility.facility_code'
                }
                , {
                    data: 'user.name'
                    , name: 'user.name'
                }
                , {
                    data: 'date_time'
                    , name: 'date_time'
                }
                , {
                    data: 'status'
                    , name: 'status'
                }
                , {
                    data: 'amount'
                    , name: 'amount'
                    , "render": function(data) {
                        return number_format(data);
                    }
                }
                , {
                    data: 'confirm_cashier_amount'
                    , name: 'confirm_cashier_amount'
                }
                , {
                    data: 'action'
                    , name: 'action'
                },

            ]
            , footerCallback: function(row, data, start, end, display) {
                var api = this.api();
                var total_amount = api
                    .column(9, {
                        page: 'current'
                    })
                    .data()
                    .reduce(function(acc, val) {
                        return acc + parseFloat(val);
                    }, 0);
                $(api.column(9).footer()).html(total_amount.toFixed(2));
            }
        });

        table.on('draw', function() {
            $('.js-select2').select2();
            $('input[id="cheque_no"]').on('input', function() {
                this.value = this.value.replace(/[^0-9]/g, ''); // Allow only numbers 1-9
            });
        });
    });
</script>

<script>
    $(document).ready(function() {
        function calculateCashierTotal() {
            let total = 0;
            $('.checkAll:checked').each(function() {
                let id = $(this).val();
                let amount = parseFloat($('#confirm_cashier_amount_' + id).val()) || 0;
                total += amount;
            });
            $('.checkAll:not(:checked)').each(function() {
                let id = $(this).val();
                $('#selected_app_payment_' + id).val('');
            });
            $('#confirm_cashier_total_amount').val(total.toFixed(2));
        }
        $(document).on('change', '.checkAll', function() {
            calculateCashierTotal();
        });
        $(document).on('input', '.confirm_cashier_amount', function() {
            if ($(this).closest('tr').find('.checkAll').is(':checked')) {
                calculateCashierTotal();
            }
        });

        function calculateAppPaymentTotal() {
            let total = 0;
            $('.checkAll:checked').each(function() {
                let id = $(this).val();
                $('#selected_app_payment_' +id).val($('#app_payment_amount_' + id).val());
                let amount = parseFloat($('#app_payment_amount_' + id).val()) || 0;
                total += amount;
            });
            $('#total_selected_amount').val(total.toFixed(2));
        }
        $(document).on('change', '.checkAll', function() {
            calculateAppPaymentTotal();
        });
        $(document).on('input', '.app_payment_amount', function() {
            if ($(this).closest('tr').find('.checkAll').is(':checked')) {
                calculateAppPaymentTotal();
            }
        });
    });
    $(document).on('click', '.btn-reject', function() {
        var data = $(this).data('data');
        $('#record_id').val(data.id);
    });
</script>
@endsection
