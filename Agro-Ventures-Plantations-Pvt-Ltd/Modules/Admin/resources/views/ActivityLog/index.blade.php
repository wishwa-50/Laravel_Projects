@extends('layouts.master')
@section('title')
Activity Log
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Admin
@endslot
@slot('title')
Activity Log
@endslot
@endcomponent
<!-- Modal -->
<div class="modal fade" id="userDataModal" tabindex="-1" aria-labelledby="userDataModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="card">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="userDataModalLabel">Activity Log</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <fieldset>
                        <legend>Old Data</legend>
                        <pre id="oldData"></pre>
                    </fieldset>
                    <fieldset>
                        <legend>New Data</legend>
                        <pre id="newData"></pre>
                    </fieldset>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-md-12 col-sm-12 col-xs-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Activity Log</h4>

            </div><!-- end card header -->
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="event">Event</label>
                                <select name="event" id="event" class="form-control js-select2">
                                    <option value="">Event</option>
                                    <option value="all">All</option>
                                    <option value="created">Created</option>
                                    <option value="updated">Updated</option>
                                    <option value="deleted">Deleted</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="event">Data Action</label>
                                <select name="data_action" id="data_action" class="form-control js-select2">
                                    <option value="current_month">Current Month</option>
                                    <option value="ald_data">Old Data</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <label for="to">Date Range</label>
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" data-range-date="true" readonly="readonly" name="dateTo" id="dateTo" placeholder="Date Range" required>
                            </div>
                        </div>
                        <div class="col-md-1 mt-4 mb-3">
                            <label>&nbsp;</label>
                            <button type="button" class="btn btn-info" id="search">Search
                            </button>
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-body">
                <table class="display table table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Record ID</th>
                            <th>Model</th>
                            <th>Event</th>
                            <th>User</th>
                            <th>Date Time</th>
                            <th>Action</th>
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
    $(function() {
        var table = $('.data-table').DataTable({
            dom: '<"top"lBf>rt<"bottom"ip><"clear">'
            , buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
            , processing: true
            , serverSide: true
            , autoWidth: false
            , ajax: {
                url: ""
                , data: function(d) {
                    d.event = $('#event').val();
                    d.data_action = $('#data_action').val();
                    d.date = $('#dateTo').val();
                }
            }
            , drawCallback: function() {
                $('.spinner-border').hide();
                $('#search').show();
            }
            , columns: [{
                    data: 'id'
                    , name: 'id'
                }
                , {
                    data: 'model_id'
                    , name: 'model_id'
                }
                , {
                    data: 'model_type'
                    , name: 'model_type'
                }
                , {
                    data: 'action'
                    , name: 'action'
                }
                , {
                    data: 'user'
                    , name: 'user'
                }
                , {
                    data: 'updated_at'
                    , name: 'updated_at'
                }
                , {
                    data: 'data'
                    , name: 'data'
                    , orderable: false
                    , searchable: false
                },
                // {data: 'action', name: 'action', orderable: false, searchable: false},
            ],

        });
        $("#search").on("click", function() {
            $('.spinner-border').show();
            $('#search').hide();
            table.draw();
        });
    });
    $(document).ready(function() {

        // Handle Show button click
        $(document).on('click', '.show-user', function() {
            let oldData = $(this).data('old');
            let newData = $(this).data('new');

            $('#oldData').text(JSON.stringify(oldData, null, 4));
            $('#newData').text(JSON.stringify(newData, null, 4));

            $('#userDataModal').modal('show');
        });
    });

</script>
@endsection
