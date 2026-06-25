@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }

    .form-check-left {
        position: relative;
        bottom: 23px;
        left: 150px;
    }

    .search {
        position: relative;
        top: 38px !important;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Payment Cancel
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Cashier
        @endslot
        @slot('li_2')
            leasing
        @endslot
        @slot('title')
            Payment Cancel
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="paymentCancelModal" tabindex="-1" aria-labelledby="paymentCancelLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="paymentCancelLabel">Payment Cancel Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('leasing.leasing_loan_payment_cancel.store') }}">
                        @csrf
                        <input type="hidden" name="receipt_no_id" id="receipt_no_id">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Comment <span
                                            class="text-danger">*</span> :</label>
                                    <textarea class="form-control" id="request_user_remark" name="request_user_remark"></textarea>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Payment Cancel Request</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th style="text-transform: capitalize">#</th>
                                <th style="text-transform: capitalize">Facility Code</th>
                                <th style="text-transform: capitalize">Customer Code</th>
                                <th style="text-transform: capitalize">Customer Name</th>
                                <th style="text-transform: capitalize">Recipt No</th>
                                <th style="text-transform: capitalize">Status</th>
                                <th style="text-transform: capitalize">Amount</th>
                                <th style="text-transform: capitalize">Action</th>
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
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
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
                ajax: "{{ route('leasing.leasing_loan_payment_cancel.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    }, {
                        data: 'facility.customer.code',
                        name: 'facility.customer.code'
                    }, {
                        data: 'facility.customer.name_with_initial',
                        name: 'facility.customer.name_with_initial'
                    }, {
                        data: 'receipt_no',
                        name: 'receipt_no'
                    }, {
                        data: 'status',
                        name: 'status'
                    }, {
                        data: 'paid_amount',
                        name: 'paid_amount'
                    }

                    , {
                        data: 'action',
                        name: 'reason'
                    }
                ],

            });
        });
        $(document).on('click', '.btn-cancel', function() {
            try {
                var data = $(this).data('id');
                $('#receipt_no_id').val(data);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
    </script>
@endsection
