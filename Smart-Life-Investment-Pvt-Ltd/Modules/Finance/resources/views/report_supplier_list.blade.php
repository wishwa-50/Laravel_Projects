@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.supplierlist')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.supplierlist')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.supplierlist')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{-- 
                    <form id="filterForm">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">

                                <select name="branch" id="branch" class="form-control">
                                    <option value="">ALL Branch</option>
                                    @foreach ($branches as $key => $branch)
                                        <option value="{{$branch->id}}">{{$branch->name}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">

                                <input type="text"
                                       class="form-control flatpickr-input joiningDate"
                                       data-provider="flatpickr" data-alt-input="true" name="date_from" id="date_from"
                                       placeholder="Date From">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">

                                <input type="text"
                                       class="form-control flatpickr-input joiningDate"
                                       data-provider="flatpickr" data-alt-input="true" name="date_to" id="date_to"
                                       placeholder="Date To">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">

                                <button type="button" class="btn btn-primary add-new">Search
                                </button>
                            </div>
                        </div>

                    </div> 
                    </form>
                    --}}
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered data-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Name</th>
                                        <th scope="col">PV / NIC no</th>
                                        <th scope="col">Address</th>
                                        <th scope="col">GL Account</th>
                                        <th scope="col">Conatct no</th>
                                        <th scope="col">Email</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                            </table>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print',
                    {
                        text: 'All CSV',
                        action: function(e, dt, node, config) {
                            var formFilters = $('#filterForm').serialize();

                            window.location =
                                "{{ route('finance.report_supplier_list.exportCsvAll') }}?" +
                                formFilters;
                        }
                    }
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.report_supplier_list.index') }}",
                columns: [{
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'pv_nic_no',
                        name: 'pv_nic_no'
                    },
                    {
                        data: 'address',
                        name: 'address'
                    },
                    {
                        data: 'gl_account.name',
                        name: 'gl_account.name'
                    },
                    {
                        data: 'contact_no',
                        name: 'contact_no'
                    },
                    {
                        data: 'e_mail',
                        name: 'e_mail'
                    },
                ],

            });
        });
    </script>
@endsection
