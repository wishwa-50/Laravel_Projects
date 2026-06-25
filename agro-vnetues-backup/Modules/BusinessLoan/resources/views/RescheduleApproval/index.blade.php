@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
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
    Loan Reschedule Approval
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Business Loan
        @endslot
         @slot('li_2')
            Approval
        @endslot
        @slot('title')
            Loan Reschedule Approval
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Loan Reschedule Approval</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{--                    @can('create-role') --}}
                    {{-- <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Branch :</label>
                                <select name="branch" id="branch" class="form-control">
                                    <option value=""> Choose</option>
                                    @foreach ($branchs as $key => $branch)
                                        <option value="{{$branch->id}}">{{$branch->name}} - {{$branch->code}} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">CRO :</label>
                                <select name="branch" id="branch" class="form-control">
                                    <option value=""> Choose</option>
                                    @foreach ($cros as $key => $cro)
                                        <option value="{{$cro->id}}">{{$cro->cro}} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Branch :</label>
                                <select name="branch" id="branch" class="form-control">
                                    <option value=""> Choose</option>
                                    @foreach ($routes as $key => $route)
                                        <option value="{{$route->id}}">{{$route->route_name}} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="hstack gap-2 mb-2 flex-wrap">
                                <button type="button" class="btn btn-primary search" data-bs-toggle="modal"
                                        data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo"> Search
                                </button>
                            </div>
                        </div>
                    </div> --}}
                    {{--                    @endcan --}}
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Facility Code</th>
                                <th scope="col">Customer NIC</th>
                                <th scope="col">Customer Name</th>
                                <th scope="col">Facility Amount</th>
                                <th scope="col">Granting Rate</th>
                                <th scope="col">Interest Rate</th>
                                <th scope="col">Interest Amount</th>
                                <th scope="col">Period</th>
                                <th scope="col">Due Count</th>
                                <th scope="col">Total Areas Amount</th>
                                <th scope="col">Balance Amount</th>
                                <th scope="col">Future Capital</th>
                                <th scope="col">Future Interest</th>
                                <th scope="col">Re-schedule Period</th>
                                <th scope="col">Re-schedule Rate</th>
                                <th scope="col">Re-schedule Loan Amount</th>
                                <th scope="col">Re-schedule Installment</th>
                                <th scope="col">Comment</th>
                                <th scope="col">Status</th>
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
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'id'
                    },
                    {
                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    },
                    {
                        data: 'customer.nic',
                        name: 'customer.nic'
                    },
                    {
                        data: 'customer.full_name',
                        name: 'customer.full_name'
                    },
                    {
                        data: 'facility.facility_amount',
                        name: 'facility.facility_amount',
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        data: 'facility.grunting_date',
                        name: 'facility.grunting_date'
                    },
                    {
                        data: 'facility.interest_rate',
                        name: 'facility.interest_rate',
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        data: 'facility.interest_balance',
                        name: 'facility.interest_balance',
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        data: 'facility.period',
                        name: 'facility.period'
                    },
                    {
                        data: 'facility.due_installment_count',
                        name: 'facility.due_installment_count'
                    },
                    {
                        data: 'facility.arrears_amount',
                        name: 'facility.arrears_amount',
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        data: 'facility.current_balance',
                        name: 'facility.current_balance',
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        data: 'future_capital',
                        name: 'future_capital',
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        data: 'future_interest',
                        name: 'future_interest',
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        data: 'loan_period.period',
                        name: 'loan_period.period'
                    },
                    {
                        data: 're_schedule_rate',
                        name: 're_schedule_rate',
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        data: 'schedule_facility_amount',
                        name: 'schedule_facility_amount',
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        data: 'schedule_facility_installment',
                        name: 'schedule_facility_installment',
                        render: function(data, type, row) {
                            return formatNumber(data);
                        }
                    },
                    {
                        data: 'request_remark',
                        name: 'request_remark'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    }
                ]
            })
        });

        // Function to format numbers with commas
        function formatNumber(value) {
            if (value === null || value === undefined) return '';
            return Number(value).toFixed(2).replace(/\B(?=(\d{3})+(?!\d))/g, ',');
        }


        $('#type').change(function(e) {
            e.preventDefault();
            if ($(this).val() == 'cheque')
                $('.is_cheque').show(1000);
            else $('.is_cheque').hide(1000);
        });

        $(document).on('click', '.btn-approve', function() {
            var id = $(this).data('data');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, approve it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{route('business_loan.bl_reschedule_approved')}}",
                        type: 'POST',
                        data: {
                            id: id,
                            _token: '{{ csrf_token() }}',
                        },
                        success: function(response) {
                            Swal.fire(
                                'Approved!',
                                'The request has been approved.',
                                'success'
                            )
                            table.ajax.reload();
                        },
                        error: function(xhr, status) {
                            console.error('Error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred: ' + xhr.status
                            });
                        }
                    });
                }
                location.reload();
            });
        })

         $(document).on('click', '.btn-reject', function() {
            var id = $(this).data('data');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to revert this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes,reject it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{ route('business_loan.bl_reschedule_reject') }}",
                        type: 'POST',
                        data: {
                            id: id,
                            _token: '{{ csrf_token() }}',
                        },
                        success: function(response) {
                            Swal.fire(
                                'Rejected!',
                                'The request has been Rejected.',
                                'success'
                            )
                            table.ajax.reload();
                        },
                        error: function(xhr, status) {
                            console.error('Error:', error);
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'An error occurred: ' + xhr.status
                            });
                        }
                    });
                }
                location.reload();
            });
        })
    </script>
@endsection
