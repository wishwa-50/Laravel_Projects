@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }

    .form-check-left {
        position: relative;
        bottom: 23px;
        left: 150px;
    }

    .search {
        position: relative;
        top: 38px !important;
    }

</style>
{{-- yajra dataTables --}}
@section('title')
Promissory Note
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Micro Loan
@endslot
@slot('title')
Promissory Note
@endslot
@endcomponent
<!-- Varying modal content -->
<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Promissory Note Print</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <form id="submitForm" method="POST">
                    @csrf
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Branch :</label>
                                <select name="branch" id="branch" class="form-control js-select2" data-live-search="true">
                                    <option value=""> Choose</option>
                                    <option value="all" selected> All</option>
                                    @foreach ($branches as $key => $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}
                                        - {{ $branch->code }} </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Facility Code :</label>
                                <input type="text" class="form-control" name="facility_code" id="faclity_code" placeholder="Faclity Code">
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">NIC:</label>
                                <input type="text" class="form-control" name="nic" id="nic" placeholder="NIC">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="hstack gap-2 mb-2 flex-wrap">
                                <button type="button" class="btn btn-primary search"  id="search">
                                    Search
                                </button>
                                <div class="spinner-border text-primary" role="status" style="display: none"></div>
                            </div>
                        </div>
                    </div>
                </form>
                {{-- @endcan --}}
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th style="text-transform: capitalize">#</th>
                            <th style="text-transform: capitalize">customer code</th>
                            <th style="text-transform: capitalize">NIC</th>
                            <th style="text-transform: capitalize">Facility code</th>
                            <th style="text-transform: capitalize">name</th>
                            <th style="text-transform: capitalize">contact no.</th>
                            <th style="text-transform: capitalize">Facility amount</th>
                            <th style="text-transform: capitalize">Periods</th>
                            <th style="text-transform: capitalize">Promissory Note Status</th>
                            <th style="text-transform: capitalize">Issued Date</th>
                            <th style="text-transform: capitalize">action</th>
                        </tr>
                    </thead>
                    <tbody>
                    </tbody>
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
            autoWidth: false
            , dom: '<"top"lBf>rt<"bottom"ip><"clear">'
            , buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
            , processing: true
            , serverSide: true
            , ajax: {
                url: ""
                , data: function(d) {
                    d.facility_code = $('#facility_code').val();
                    d.branch_id = $('#branch').val();
                    d.nic = $('#nic').val();
                }
            }
            , drawCallback: function() {
                    // Hide spinner and show search button after successful response
                    $('.spinner-border').hide();
                    $('#search').show();
                }

            , columns: [{
                    data: 'id'
                    , name: 'id'
                }
                , {
                    data: 'customer.code'
                    , name: 'customer.code'
                }
                , {
                    data: 'customer.nic'
                    , name: 'customer.nic'
                }
                , {
                    data: 'facility_code'
                    , name: 'facility_code'
                , }
                , {
                    data: 'customer.name_with_initial'
                    , name: 'customer.name_with_initial'
                }
                , {
                    data: 'customer.mobile_no'
                    , name: 'customer.mobile_no'
                }
                , {
                    data: 'facility_amount'
                    , name: 'facility_amount'
                    , render: function(data, type, row) {
                        return parseFloat(data).toLocaleString('en-US', {
                            minimumFractionDigits: 2
                            , maximumFractionDigits: 2
                        });
                    }
                }
                , {
                    data: 'period'
                    , name: 'period'
                }, {
                    data: 'promissory_note'
                    , name: 'promissory_note'
                     , defaultContent: 'Pending'
                , }, {
                    data: 'promissory_note_print'
                    , name: 'promissory_note_print'
                    , width: '100px'
                    , defaultContent: '-'
                }, {
                    data: 'action'
                    , name: 'action'
                    , orderable: false
                    , searchable: false
                    , width: '100px'
                }
            , ]
        , });
        $("#search").on("click", function() {
              $('.spinner-border').show();
                $('#search').hide();
            table.draw();
        });
    });

    $('#type').change(function(e) {
        e.preventDefault();
        if ($(this).val() == 'cheque')
            $('.is_cheque').show(1000);
        else $('.is_cheque').hide(1000);
    });


    $(document).on('click', '#btnPrint', function() {
        let id = $(this).data('id');

        Swal.fire({
            title: 'Please select a language'
            , text: 'Choose Sinhala or Tamil for the agreement.'
            , icon: 'question'
            , showCancelButton: true
            , confirmButtonText: 'Print'
        , }).then((result) => {
            if (result.isConfirmed) {
                // If Sinhala is selected
                var newWindow = window.open('', '_blank');
                newWindow.location.href = '/group_loan/promissory_note/sinhala/' + id;
                location.reload();
            }
        });
    });

</script>
@endsection
