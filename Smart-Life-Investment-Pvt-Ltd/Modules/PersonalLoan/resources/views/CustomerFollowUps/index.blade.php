@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    Customer Follow-up
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Customer Follow-up
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Customer Follow-up </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('group_loan.customer_follow_ups.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Loan Code :</label>
                                    <input type="text" class="form-control" name="loan_code" id="loan_code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Name :</label>
                                    <input type="text" class="form-control" name="name" id="name"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Loan Amount :</label>
                                    <input type="text" class="form-control" name="loan_amount" id="loan_amount"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Period :</label>
                                    <input type="number" class="form-control" name="loan_period" id="loan_period"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Installment :</label>
                                    <input type="text" class="form-control" name="installment" id="installment"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Areas Amount :</label>
                                    <input type="text" class="form-control" name="arrears_amount" id="arrears_amount"
                                           readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Reminder Date :</label>
                                    <input type="text" class="form-control" data-provider="flatpickr"
                                           data-date-format="d M, Y" name="reminder_date" id="reminder_date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Comment</label>
                                    <textarea type="text" class="form-control" name="comment" id="comment"
                                              cols="10" rows="5"></textarea>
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
                    <h4 class="card-title mb-0 flex-grow-1">Customer Follow-up</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{--                    @can('create-role')--}}
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Customer Follow-up
                        </button>
                    </div>
                    {{--                    @endcan--}}
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Loan Code</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Loan Amount</th>
                            <th scope="col">Period</th>
                            <th scope="col">Installment</th>
                            <th scope="col">Areas Amount</th>
                            <th scope="col">Reminder Date</th>
                            <th scope="col">Comment</th>
                            {{--                            <th scope="col">Action</th>--}}
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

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
            <script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.3/flatpickr.js"></script>

            <script type="text/javascript">
                $(function () {
                    var table = $('.data-table').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: "{{ route('group_loan.customer_follow_ups.index') }}",
                        columns: [{
                            data: 'id',
                            name: 'id'
                        },
                            {
                                data: 'facility.facility_code',
                                name: 'facility_code'
                            },
                            {
                                data: 'facility.customer.name_with_initials',
                                name: 'name'
                            },
                            {
                                data: 'facility.facility_amount',
                                name: 'loan_amount'
                            },
                            {
                                data: 'facility.period',
                                name: 'loan_period'
                            },
                            {
                                data: 'facility.installment',
                                name: 'installment'
                            },
                            {
                                data: 'facility.arrears_amount',
                                name: 'arrears_amount'
                            },
                            {
                                data: 'reminder_date',
                                name: 'reminder_date'
                            },
                            {
                                data: 'comment',
                                name: 'comment'
                            },
                            // {
                            //     data: 'action',
                            //     name: 'action'
                            // },
                        ],

                    });
                });

                $('#loan_code').blur(function (e) {
                    var code = $(this).val();
                    console.log(code);
                    $.ajax({
                        url: '/group_loan/customer_follow_ups/getFacilityDetailsByLoanCode/' + code,
                        method: 'get',
                        dataType: 'json',
                        success: function (res) {
                            $('#name').val(res.facility_details.customer.name_with_initials);
                            $('#loan_amount').val(res.facility_details.facility_amount);
                            $('#loan_period').val(res.facility_details.period);
                            $('#installment').val(res.facility_details.installment);
                            $('#arrears_amount').val(res.facility_details.arrears_amount);
                        },
                        error: function (res) {
                            console.log('error');
                            console.log(res);
                        }
                    });
                });
            </script>
@endsection
