@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    Add / Change CRO
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Business Loan
        @endslot @slot('li_2')
            Operation
        @endslot
        @slot('title')
            Add / Change FDO
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Add / Change FDO</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('business_loan.bl_add_change_fdo.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Branch <span
                                                class="text-danger">*</span> :</label>
                                    <select name="branch" id="branch" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        @foreach ($branches as $key => $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}- {{ $branch->code }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Route <span
                                                class="text-danger">*</span> :</label>
                                    <select name="route_id" id="route_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">FDO <span
                                                class="text-danger">*</span> :</label>
                                    <select name="fdo_id" id="fdo_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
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
                    <h4 class="card-title mb-0 flex-grow-1">Add / Change FDO</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('business_loan-operation-add_change_fdo-add_change')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                    data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add / Change FDO
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Branch</th>
                            <th scope="col">Route</th>
                            <th scope="col">FDO</th>
                            <th scope="col">Status</th>
                            <th scope="col">Active Date</th>
                            <th scope="col">Inactive Date</th>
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
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('business_loan.bl_add_change_fdo.index') }}",
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'route.branch.name',
                    name: 'route.branch.name'
                },
                    {
                        data: 'route.route_name',
                        name: 'route.route_name'
                    },
                    {
                        data: 'fdo.name',
                        name: 'fdo.name'
                    }, {
                        data: 'fdo_status',
                        name: 'fdo_status'
                    }, {
                        data: 'active_date',
                        name: 'active_date'
                    }, {
                        data: 'inactive_date' ?? '-',
                        name: 'inactive_date'
                    }],

            });
        });

        $(document).on('click', '.add-new', function () {
            $('#submitFormBtn').removeClass('btn-success');
            $('#submitFormBtn').text('Add');
            @auth
            @if(auth()->user()->hasRole('super admin'))
            $('#branch').val('').trigger('change');
            @else
            $('#branch').val('{{ auth()->user()->branch_id}}').trigger('change');
            @endif
            @endauth
        });

        $(document).on('change', '#branch', function () {
            try {
                var id = $('#branch').val();
                $.ajax({
                    type: 'GET',
                    url: '/business_loan/get_route_by_fdos/' + id,
                    dataType: 'json',
                    success: function (response) {
                        var route_id = $('#route_id');
                        route_id.empty();
                        route_id.append('<option value="">--select One--</option>');
                        $.each(response.routes, function (index, option) {
                            route_id.append('<option value="' + option.id + '">' +
                                option.route_name + '</option>');
                        });
                        var fdo_id = $('#fdo_id');
                        fdo_id.empty();
                        fdo_id.append('<option value="">--select One--</option>');
                        $.each(response.fdos, function (index, option) {
                            fdo_id.append('<option value="' + option.id + '">' +
                                option.name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        $(document).on('change', '#route_id', function () {
            try {
                var id = $('#route_id').val();
                $.ajax({
                    type: 'GET',
                    url: '/business_loan/get_route_by_fdo/' + id,
                    dataType: 'json',
                    success: function (response) {
                        setTimeout(function () {
                            $('#fdo_id').val(response.fdo_id).trigger('change');
                        }, 500);
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });
    </script>
@endsection
