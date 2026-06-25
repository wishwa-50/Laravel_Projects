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
            Forms
        @endslot
        @slot('title')
            Add Routes
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Add Routes</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('business_loan.routes.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Branch :</label>
                                    <select name="branch" id="branch" class="form-control">
                                        <option value=""> Choose </option>
                                        @foreach($branchs as $key=>$branch)
                                            <option value="{{$branch->id}}">{{$branch->name}} - {{$branch->code}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">City From :</label>
                                    <select name="city_from" id="city_from" class="form-control">
                                        <option value=""> Choose </option>
                                        @foreach($cities as $key=>$city)
                                            <option value="{{$city->id}}">{{$city->name}} - {{$city->code}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">City to :</label>
                                    <select name="city_to" id="city_to" class="form-control">
                                        <option value=""> Choose </option>
                                        @foreach($cities as $key=>$city)
                                            <option value="{{$city->id}}">{{$city->name}} - {{$city->code}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">CRO :</label>
                                    <select name="cro" id="cro" class="form-control">
                                        <option value=""> Choose </option>
                                        @foreach($cros as $key=>$cro)
                                            <option value="{{$cro->id}}">{{$cro->cro}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Route Name :</label>
                                    <input type="text" class="form-control" name="route_name" id="route_name">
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
                    <h4 class="card-title mb-0 flex-grow-1">Routes</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{--                    @can('create-role')--}}
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Route
                        </button>
                    </div>
                    {{--                    @endcan--}}
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light" >
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Route Name</th>
                            <th scope="col">Branch</th>
                            <th scope="col">City From</th>
                            <th scope="col">City to</th>
                            <th scope="col">CRO</th>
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
            <script type="text/javascript">
                $(function () {
                    var table = $('.data-table').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: "{{ route('business_loan.routes.index') }}",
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
                                data: 'action',
                                name: 'action'
                            },
                        ],

                    });
                });
            </script>
@endsection
