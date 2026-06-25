@extends('layouts.master')
@section('title')
    Add / Change FDO
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Add / Change FDO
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
                    <form id="submitForm" method="POST" action="{{ route('leasing.leasing_change_fdo.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span> :</label>
                                    <input type="text" class="form-control" name="facility_code" id="facility_code"
                                           placeholder="Facility Code">
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Current FDO</label>
                                    <input type="text" class="form-control" id="current_fdo" placeholder="Current FDO"
                                           disabled>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">FDO :</label>
                                    <select name="fdo_id" id="fdo_id" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-2">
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
                    <h4 class="card-title mb-0 flex-grow-1">Add / Change FDO</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{--                    @can('create-role')--}}
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add / Change FDO
                        </button>
                    </div>
                    {{--                    @endcan--}}
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Facility</th>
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
                ajax: "{{ route('leasing.leasing_change_fdo.index') }}",
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'facility.facility_code',
                    name: 'facility.facility_code'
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

        $(document).on('change', '#facility_code', function () {
            var facilityCode = $('#facility_code').val();
            $.ajax({
                url: '{{ route('leasing.get_facility_fdo') }}',
                method: 'GET',
                data: {
                    facility_code: facilityCode
                },
                success: function (response) {
                    console.log(response)
                    $('#current_fdo').val(response.currentFdo.fdo.name+' - ' +response.currentFdo.fdo.user_details.nic);
                    var select = $('#fdo_id');
                    select.empty();
                    select.append(
                        '<option value="">--select One--</option>');
                    $.each(response.fdo, function (index, option) {
                        select.append('<option value="' + option.id + '">' + option.name + ' - ' + option.user_details.nic +
                            '</option>');
                    });
                    select.trigger('change');
                },
                error: function (xhr, status, error) {
                    console.error('Error:', error);
                    $('#facility_code').val("");
                }
            });
        });

    </script>
@endsection
