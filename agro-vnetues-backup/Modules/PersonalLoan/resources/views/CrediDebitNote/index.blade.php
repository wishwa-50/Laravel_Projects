@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    Credit/ Debit Note
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Credit/ Debit Note
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Credit/ Debit Note </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('business_loan.credit_debit_note.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Loan Code :</label>
                                    <input type="text" class="form-control" name="route_name" id="route_name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC :</label>
                                    <input type="text" class="form-control" name="route_name" id="route_name" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Name :</label>
                                    <input type="text" class="form-control" name="route_name" id="route_name" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Loan Amount :</label>
                                    <input type="text" class="form-control" name="route_name" id="route_name" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Areas Amount :</label>
                                    <input type="text" class="form-control" name="route_name" id="route_name" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Full Balance :</label>
                                    <input type="text" class="form-control" name="route_name" id="route_name" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Installment :</label>
                                    <input type="text" class="form-control" name="route_name" id="route_name" readonly>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Type :</label>
                                    <select class="form-control" name="" id="">
                                        <option value=""> Choose</option>
                                        <option value="CR"> Credit</option>
                                        <option value="DR"> Debit</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Amount :</label>
                                    <input type="text" class="form-control" name="route_name" id="route_name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Remark</label>
                                    <textarea type="text" class="form-control" name="route_name" id="route_name"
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
                    <h4 class="card-title mb-0 flex-grow-1">Credit/ Debit Note</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{--                    @can('create-role')--}}
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Credit/ Debit Note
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
                            <th scope="col">Areas Amount</th>
                            <th scope="col">Full Balance</th>
                            <th scope="col">Installment</th>
                            <th scope="col">Type</th>
                            <th scope="col">Remark</th>
                            <th scope="col">Action</th>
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
                        ajax: "{{ route('business_loan.credit_debit_note.index') }}",
                        columns: [{
                            data: 'id',
                            name: 'id'
                        },
                            {
                                data: 'route_name',
                                name: 'route_name'
                            },
                            {
                                data: 'branch',
                                name: 'branch'
                            },
                            {
                                data: 'city_from',
                                name: 'city_from'
                            },
                            {
                                data: 'city_to',
                                name: 'city_to'
                            },
                            {
                                data: 'cro',
                                name: 'cro'
                            },
                            {
                                data: 'city_from',
                                name: 'city_from'
                            },
                            {
                                data: 'cro',
                                name: 'cro'
                            },
                            {
                                data: 'city_from',
                                name: 'city_from'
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
