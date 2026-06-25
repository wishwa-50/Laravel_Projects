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
    Loan Transfers
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Loan Transfers
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Loan Transfers</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{--                    @can('create-role')--}}
                    <div class="row  mb-5">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Branch :</label>
                                <select name="branch" id="branch" class="form-control">
                                    <option value=""> Choose</option>
                                    @foreach($branchs as $key=>$branch)
                                        <option value="{{$branch->id}}">{{$branch->name}} - {{$branch->code}} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Loan Code :</label>
                                <input type="text" class="form-control" name="loan_code" id="loan_code">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="hstack gap-2 mb-2 flex-wrap">
                                <button type="button" class="btn btn-primary search" data-bs-toggle="modal"
                                        data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo"> Search
                                </button>
                            </div>
                        </div>
                    </div>
                    {{--                    @endcan--}}
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">customer code</th>
                            <th style="text-transform: capitalize">loan code</th>
                            <th style="text-transform: capitalize">name</th>
                            <th style="text-transform: capitalize">contact no.</th>
                            <th style="text-transform: capitalize">loan amount</th>
                            <th style="text-transform: capitalize">interest amount</th>
                            <th style="text-transform: capitalize">interest rate</th>
                            <th style="text-transform: capitalize">Installment</th>
                            <th style="text-transform: capitalize">action</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                </div>
            </div>
            <div class="card">
                <div class="card-headder">
                    <h4></h4>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Loan Amount :</label>
                                <input type="text" class="form-control" name="route_name" id="route_name" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Type :</label>
                                <select name="" id="" class="form-select">
                                    <option value=""> Choose </option>
                                    <option value="cash"> Cash </option>
                                    <option value="cheque"> Cheque </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="hstack gap-2 mb-2 flex-wrap">
                                <button type="button" class="btn btn-primary search" data-bs-toggle="modal"
                                        data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo"> Submit
                                </button>
                            </div>
                        </div>
                    </div>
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
              var table = $('.data-table').DataTable({dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
            processing: true
            , serverSide: true
                ajax: "{{ route('business_loan.pdc_security.index') }}",
                columns: [{
                    data: 'id',
                    name: 'id'
                },
                    {
                        data: 'loan_code',
                        name: 'loan_code'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'loan_amount',
                        name: 'loan_amount'
                    },
                    {
                        data: 'current_due_date',
                        name: 'current_due_date'
                    },
                    {
                        data: 'next_due_date',
                        name: 'next_due_date'
                    },
                    {
                        data: 'reason',
                        name: 'reason'
                    },
                    {
                        data: 'reason',
                        name: 'reason'
                    },
                    {
                        data: 'reason',
                        name: 'reason'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],

            });
        });

        $('#type').change(function (e) {
            e.preventDefault();
            if ($(this).val() == 'cheque')
                $('.is_cheque').show(1000);
            else $('.is_cheque').hide(1000);
        });
    </script>
@endsection
