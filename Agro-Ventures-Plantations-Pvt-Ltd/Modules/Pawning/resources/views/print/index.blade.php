@extends('layouts.master')
@section('title')
    Pawning Ticket Reprint
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Documents
        @endslot
        @slot('title')
            Ticket Reprint
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Tickets</h4>
                </div><!-- end card header -->
                <div class="card-body">

                    <table class="table table-striped table-bordered data-table">
                        <thead>
                             <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Loan Code</th>
                            <th scope="col">Customer Code</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Loan Amount</th>
                            <th scope="col">Action</th>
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
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "",
                  columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'code',
                    name: 'code'
                }, {
                    data: 'customer.code',
                    name: 'customer.code'
                }, {
                    data: 'customer.name_with_initial',
                    name: 'customer.name_with_initial'
                }, {
                    data: 'loan_amount',
                    name: 'loan_amount'
                }, {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false
                }
                ]

            });
        });
    </script>
@endsection
