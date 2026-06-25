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
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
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
                                    <input type="text" class="form-control" name="loan_code" id="loan_code" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC No. :</label>
                                    <input type="text" class="form-control" name="loan_code" id="loan_code" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Loan Amount :</label>
                                    <input type="text" class="form-control" name="loan_code" id="loan_code" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Charges Type :</label>
                                    <select name="payment_type" id="payment_type" class="form-control">
                                        <option value=""> Choose</option>
                                        @foreach($charges as $charge)
                                            <option value="{{$charge->id}}"> {{$charge->loan_charge}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Balance Amount :</label>
                                    <input type="text" class="form-control" name="loan_code" id="loan_code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Payment Amount :</label>
                                    <input type="text" class="form-control" name="loan_code" id="loan_code">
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
                        <div class="row is_cheque" style="display: none">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Cheque No. :</label>
                                    <input type="text" class="form-control" name="loan_code" id="loan_code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Cheque Date :</label>
                                    <input type="text" class="form-control" name="loan_code" id="loan_code">
                                </div>
                            </div>
                        </div>
                        <div class="row is_transfer" style="display: none">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Reference. :</label>
                                    <input type="text" class="form-control" name="loan_code" id="loan_code">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Remark :</label>
                                    <textarea name="" id="" cols="30" rows="10" class="form-control"></textarea>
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
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Payment cancel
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
        $('#payment_type').change(function (e) {
            if ($(this).val() === 'cheque') {
                $('.is_cheque').show('slow');
                $('.is_transfer').hide('slow');
            } else if ($(this).val() === 'transfer') {
                $('.is_cheque').hide('slow');
                $('.is_transfer').show('slow');
            } else {
                $('.is_cheque').hide('slow');
                $('.is_transfer').hide('slow');
            }
        });

        $(function () {
              var table = $('.data-table').DataTable({dom: '<"top"lBf>rt<"bottom"ip><"clear">',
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
    </script>
@endsection
