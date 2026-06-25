@extends('layouts.master')
{{-- yajra dataTables--}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables--}}
@section('title')
    @lang('translation.basic-elements')
@endsection
@section('content')
    @component('components.breadcrumb')
    @slot('li_1')
    Print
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
                        <thead class="table-light">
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
                            <tr class="odd"><td class="sorting_1">12</td><td>L/PW/UH/000012</td><td>C/PW/UH/000001</td><td>Vipula</td><td>200000.00</td><td><a href="/print/create/12" target="_blank"> <button class="btn btn-success btn-sm">Reprint</button></a></td></tr>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
    <!--end row-->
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


    </script>
@endsection

