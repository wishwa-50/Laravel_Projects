@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    Add Routes
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Business Loan
        @endslot @slot('li_2')
            Operation
        @endslot
        @slot('title')
            Add Routes
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="routeModel" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="routeModelTitle">Add Routes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST"
                          action="{{ route('business_loan.business_loan_routes.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Branch <span
                                            class="text-danger">*</span> :</label>
                                    <select name="branch" id="branch" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        @foreach ($branches as $key => $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}
                                                - {{ $branch->code }} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="village_from" class="col-form-label">Village From<span
                                            class="text-danger">*</span> :</label>
                                    <select name="village_from" id="village_from" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Village to <span
                                            class="text-danger">*</span> :</label>
                                    <select name="village_to" id="village_to" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">FDO <span
                                            class="text-danger">*</span>
                                        :</label>
                                    <select name="fdo_id" id="fdo_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="route_name" class="col-form-label">Route Name <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="route_name" id="route_name">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-3">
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
                    <h4 class="card-title mb-0 flex-grow-1">Routes</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('business_loan-operation-routes-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-whatever="@mdo">Add Route
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Route Name</th>
                            <th scope="col">Branch</th>
                            <th scope="col">Village From</th>
                            <th scope="col">Village to</th>
                            <th scope="col">FDO</th>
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
        $(function () {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "{{ route('business_loan.business_loan_routes.index') }}",
                columns: [{
                    data: 'id',
                    name: 'id'
                },
                    {
                        data: 'route_name',
                         name: 'route_name',
                        visible: true,
                        searchable: true
                    },
                    {
                        data: 'branch_name',
                        name: 'branch_name',
                    },
                    {
                        data: 'village',
                        name: 'village',
                        searchable: false,
                    },
                    {
                        data: 'village_name_to',
                        name: 'village_name_to',
                    },
                    {
                        data: 'fdo_name',
                        name: 'fdo_name'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],
            });
        });

        $(document).on('click', '.add-new', function () {
            $('#submitFormBtn').removeClass('btn-success');
            $('#submitFormBtn').text('Add');
            $('#routeModelTitle').text('Add Route')
            $('#routeModel').modal('show');
            $('#routeModel').on('shown.bs.modal', function () {
                $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
            });
            @auth
            @if(auth()->user()->hasRole('super admin'))
            $('#branch').val('').trigger('change');
            @else
            $('#branch').val('{{ auth()->user()->branch_id}}').trigger('change');
            @endif
            @endauth
            $('#village_from').val('').trigger('change');
            $('#village_to').val('').trigger('change');
            $('#fdo_id').val('').trigger('change');
            $('#route_name').val('').trigger('change');
        });

        $(document).on('click', '#btnShow', function () {
            try {
                $('#routeModel').on('shown.bs.modal', function () {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                $('#submitForm')[0].reset();
                $('#routeModelTitle').text('Show Route')
                $('.modal-footer').hide();
                var id = $(this).data('id');
                $.ajax({
                    type: 'GET',
                    url: '/business_loan/business_loan_routes/' + id,
                    dataType: 'json',
                    success: function (response) {
                        $('#branch').val(response.branch).trigger('change');
                        setTimeout(function () {
                            $('#village_from').val(response.village_from).trigger('change');
                        }, 500);
                        setTimeout(function () {
                            $('#village_to').val(response.village_to).trigger('change');
                        }, 800);
                        setTimeout(function () {
                            $('#fdo_id').val(response.fdo_id).trigger('change');
                        }, 1200);

                        $('#route_name').val(response.route_name);
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
                $('#routeModel').modal('show');
            } catch (error) {
                console.error('Error:', error);
            }
        });
        $(document).on('click', '#btnEdit', function () {
            try {
                $('#routeModel').on('shown.bs.modal', function () {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('#submitForm')[0].reset();
                $('#submitFormBtn').addClass('btn-success');
                $('#submitFormBtn').text('Update');
                $('#routeModelTitle').text('Update Route')
                $('.modal-footer').show();
                var id = $(this).data('id');
                console.log(id);
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                // Set the form action dynamically
                $('#submitForm').attr('action', '{{ route('business_loan.business_loan_routes.index', '') }}/' +
                    id);
                $.ajax({
                    type: 'GET',
                    url: '/business_loan/business_loan_routes/' + id + '/edit',
                    dataType: 'json',
                    success: function (response) {
                        $('#branch').val(response.branch).trigger('change');
                        setTimeout(function () {
                            $('#village_from').val(response.village_from).trigger('change');
                        }, 500);
                        setTimeout(function () {
                            $('#village_to').val(response.village_to).trigger('change');
                        }, 800);
                        setTimeout(function () {
                            $('#fdo_id').val(response.fdo_id).trigger('change');
                        }, 1200);

                        $('#route_name').val(response.route_name);
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
                $('#routeModel').modal('show');
            } catch (error) {
                console.error('Error:', error);
            }
        });
        $(document).on('change', '#branch', function () {
            try {
                var id = $('#branch').val();
                $.ajax({
                    type: 'GET',
                    url: '/business_loan/get_cities/' + id,
                    dataType: 'json',
                    success: function (response) {
                        function populateCitySelect(selectElement, data) {
                            selectElement.empty();
                            selectElement.append('<option value="">--select One--</option>');
                            $.each(data, function (index, option) {
                                selectElement.append('<option value="' + option.id + '">' + option.village_name + '</option>');
                            });
                        }

                        populateCitySelect($('#village_from'), response.data);
                        populateCitySelect($('#village_to'), response.data);
                        var fdo_id = $('#fdo_id');
                        fdo_id.empty();
                        fdo_id.append('<option value="">--select One--</option>');
                        $.each(response.fdos, function (index, option) {
                            fdo_id.append('<option value="' + option.id + '">' + option
                                .user_details.full_name + '</option>');
                        });
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
                $('#routeModel').modal('show');
            } catch (error) {
                console.error('Error:', error);
            }
        });
    </script>
@endsection
