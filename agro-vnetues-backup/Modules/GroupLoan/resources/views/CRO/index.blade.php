@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    Add/Change CRO
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Micro Loan
        @endslot
        @slot('li_2')
            Operation
        @endslot
        @slot('title')
            Add/Change FDO
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Add / Change FDO</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('group_loan.add_change_cro.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Branch <span class="text-danger"> *</span>:</label>
                                    <select name="branch" id="branch" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        @foreach($branchs as $key=>$branch)
                                            <option value="{{$branch->id}}">{{$branch->name}}
                                                - {{$branch->code}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Center <span class="text-danger"> *</span>:</label>
                                    <select name="center_id" id="center" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        @foreach($centers as $key=>$center)
                                            <option value="{{$center->id}}">
                                                {{$center->center_name}} - {{$center->center_code}} </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">FDO <span class="text-danger"> *</span>:</label>
                                    <select name="fdo_id" id="fdo_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        @foreach($users as $key=>$user)
                                            <option value="{{$user->id}}">{{$user->name}} </option>
                                        @endforeach
                                    </select>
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
                    <h4 class="card-title mb-0 flex-grow-1">Add/Change FDO</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('micro_loan-operation-add_change_fdo-add_change')
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add / Change FDO
                        </button>
                    </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Branch</th>
                            <th scope="col">Center</th>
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
                processing: true,
                serverSide: true,
                ajax: "{{ route('group_loan.add_change_cro.index') }}",
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'center.branch.name',
                    name: 'center.branch.name'
                }, {
                    data: 'center.center_name',
                    name: 'center.center_name'
                }, {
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
                }
                ],

            });
        });

        $('#branch').on('change', function () {
            var id = $(this).val();
             getFdos(id);
            $.ajax({
                url: '{{route('group_loan.get_center','')}}/' + id,
                method: 'get',
                dataType: 'json',
                success: function (result) {
                    $('#center').empty();
                    $('#center').append($("<option />").text("@lang('translation.choose')"));
                    $.each(result, function (key, centers) {
                        $("#center").append($("<option />")
                            .val(centers.id)
                            .text(centers.center_code + " - " +  centers.center_name ));
                    });
                },
                error: function (result) {
                    console.log('error', result);
                }
            });
        });
         function getFdos(id){
             $.ajax({
                type: 'GET',
                url: '/group_loan/get_branch_wise_fdos/' + id,
                data: {
                    branch_id: id
                },
                dataType: 'json',
                success: function(response) {
                    var fdo = $('#fdo_id');
                    fdo.empty();

                    if (response !== null) {
                        fdo.append('<option value="">Choose</option>');
                    }
                    $.each(response, function(index, option) {
                        fdo.append('<option value="' + option.id + '">' + option
                            .name +' - '+option.user_details.nic+ '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    $('#facility_code').val(' ');
                    console.error(error); // Example: log the error
                }
            });
        }
    </script>
@endsection
