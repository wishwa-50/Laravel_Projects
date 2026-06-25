@extends('layouts.master')
@section('title')
PAR
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Micro Loan
@endslot
@slot('li_2')
Reports
@endslot
@slot('title')
PAR report
@endslot
@endcomponent
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1"> PAR Report</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="branch_id" class="text-capitalize font-weight-bold">Branch</label>
                            <select name="branch_id" id="branch_id" class="form-control js-select2">
                                <option value="">Choose Branch</option>
                              <option value="all">All</option>
                                @foreach ($branchs as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="search_center_id">Center</label>
                            <select name="search_center_id" id="search_center_id" class="form-control js-select2">
                                <option value="">Choose Center</option>
                              <option value="all">All</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="search_fdo_id" class="text-capitalize font-weight-bold">FDO</label>
                            <select name="search_fdo_id" id="search_fdo_id" class="form-control js-select2">
                                <option value="">Choose FDO</option>
                              <option value="all">All</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="facility_code" class="text-capitalize font-weight-bold">Facility Code</label>
                            <input type="text" class="form-control" id="facility_code" name="facility_code" placeholder="Facility Code">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="nic_customer" class="text-capitalize font-weight-bold">NIC</label>
                            <input type="text" class="form-control" id="nic_customer" name="nic" placeholder="Customer NIC">
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="form-group">
                            <label for="dateTo" class="text-capitalize font-weight-bold">Date</label>
                            <input type="date" type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly" name="date" id="date" required placeholder="Date">

                        </div>
                    </div>
                    <div class="col-md-2 mt-3">
                        <div class="form-group">
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
                            <button type="button" class="btn btn-info" id="search">Search</button>
                            <button type="button" class="btn btn-success" id="export">Export</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card table-responsive">
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table" id="par_report">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Facility Code</th>
                                <th>Branch</th>
                                <th>Center</th>
                                <th>FDO</th>
                                <th>NIC</th>
                                <th>Initial Name</th>
                                <th>Facility Amount</th>
                                <th>NDIA</th>
                                <th>PAR Amount</th>
                                <th>1-30 Days</th>
                                <th>31-60 Days</th>
                                <th>61-90 Days</th>
                                <th>91-120 Days</th>
                                <th>121-150 Days</th>
                                <th>151-180 Days</th>
                                <th>181-365 Days</th>
                                <th>365+ Days</th>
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
<!--end row-->
@endsection
@section('script')
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script>
    $(document).ready(function() {
        var tbody = $('#par_report tbody');
        // Check if there are any rows in the tbody
        if (tbody.children().length === 0) {
            // If no rows exist, append a "Records not found" row
            var colCount = $('#par_report thead th').length;
            tbody.append('<tr> <td colspan = "' + colCount + '"class = "text-center" > Records not found </td> </tr>');
        }
    });
    $(document).on('click', '#search', function() {
        $('#search').hide();
        $('.spinner-border').show();
        let branch_id = $('#branch_id').val();
        let facility_code = $('#facility_code').val();
        let fdo_id = $('#search_fdo_id').val();
        let nic = $('#nic_customer').val();
        let date = $('#date').val();
        let center_id = $('#search_center_id').val();
        $.ajax({
            type: 'GET'
            , url: '/group_loan/reports/group_loan_par_genarate/'
            , data: {
                branch_id: branch_id
                , facility_code: facility_code
                , fdo_id: fdo_id
                , nic: nic
                , date: date
                , center_id: center_id
            , }
            , dataType: 'json'
            , success: function(response) {
                var table = "#par_report";
                const resultRows = buildResultRows(response.data);
                $(table + " tbody").empty().append(resultRows);
                $('.spinner-border').hide();
                $('#search').show();
            }
            , error: function(xhr, status, error) {
                console.log(error);
            }
        });


    });

    function buildResultRows(data) {
        let resulttag = "";

        $.each(data, function(key, dataItem) {
            resulttag += "<tr>";
            resulttag += "<td>" + ++key + "</td>";
            resulttag += "<td>" + dataItem.facility_code + "</td>";
            resulttag += "<td>" + dataItem.branch + "</td>";
            resulttag += "<td>" + dataItem.center + "</td>";
            resulttag += "<td>" + dataItem.fdo + "</td>";
            resulttag += "<td>" + dataItem.cus_nic + "</td>";
            resulttag += "<td>" + dataItem.initial_name + "</td>";
            resulttag += "<td>" + dataItem.facility_amount + "</td>";
            resulttag += "<td>" + dataItem.NDIA + "</td>";
            resulttag += "<td>" + dataItem.par_amount + "</td>";
            resulttag += "<td>" + dataItem.par_1 + "</td>";
            resulttag += "<td>" + dataItem.par_30.toLocaleString() + "</td>";
            resulttag += "<td>" + dataItem.par_60.toLocaleString() + "</td>";
            resulttag += "<td>" + dataItem.par_90.toLocaleString() + "</td>";
            resulttag += "<td>" + dataItem.par_120.toLocaleString() + "</td>";
            resulttag += "<td>" + dataItem.par_150.toLocaleString() + "</td>";
            resulttag += "<td>" + dataItem.par_180.toLocaleString() + "</td>";
            resulttag += "<td>" + dataItem.par_365.toLocaleString() + "</td>";
            resulttag += "</tr>";
        });
        return resulttag;
    }
    $(document).on('change', '#branch_id', function() {
        let branch_id = $(this).val();
        getFdos(branch_id);
        $.ajax({
            type: 'GET'
            , url: '/group_loan/get_branch_wise_centers/' + branch_id
            , data: {
                branch_id: branch_id
            }
            , dataType: 'json'
            , success: function(response) {
                var centers = $('#search_center_id');
                centers.empty();
                // if (response.user == true) {
                    centers.append('<option value="all">All</option>');
                // }
                $.each(response.centers, function(index, option) {
                    centers.append('<option value="' + option.id + '">' + option
                        .center_name + '</option>');
                });
            }
            , error: function(xhr, status, error) {
                $('#facility_code').val(' ');
                console.error(error); // Example: log the error
            }
        });
    });

    function getFdos(id) {
        $.ajax({
            type: 'GET'
            , url: '/group_loan/get_branch_wise_fdos/' + id
            , data: {
                branch_id: id
            }
            , dataType: 'json'
            , success: function(response) {
                var fdo = $('#search_fdo_id');
                fdo.empty();

                if (response !== null) {
                    fdo.append('<option value="all">All</option>');
                }
                $.each(response, function(index, option) {
                    fdo.append('<option value="' + option.id + '">' + option
                        .name + ' - [' + option.user_details.nic + ']' + '</option>');
                });
            }
            , error: function(xhr, status, error) {
                $('#facility_code').val(' ');
                console.error(error); // Example: log the error
            }
        });
    }


    $(document).on('click', '#export', function() {
        $('#export').hide();
        $('.spinner-border').show();
        let branch_id = $('#branch_id').val();
        let facility_code = $('#facility_code').val();
        let fdo_id = $('#search_fdo_id').val();
        let nic = $('#nic_customer').val();
        let date = $('#date').val();
        let center_id = $('#search_center_id').val();

        let form = $('<form>', {
            'action': '/group_loan/reports/group_loan_par_export',
            'method': 'GET'
            });
        form.append($('<input>', {'name': 'branch_id', 'value': branch_id, 'type': 'hidden'}));
        form.append($('<input>', {'name': 'facility_code', 'value': facility_code, 'type': 'hidden'}));
        form.append($('<input>', {'name': 'fdo_id', 'value': fdo_id, 'type': 'hidden'}));
        form.append($('<input>', {'name': 'nic', 'value': nic, 'type': 'hidden'}));
        form.append($('<input>', {'name': 'date', 'value': date, 'type': 'hidden'}));
        form.append($('<input>', {'name': 'center_id', 'value': center_id, 'type': 'hidden'}));
        // Append the form to the body and submit it
        $('body').append(form);
        form.submit();

        // Hide spinner after form submission
        $('.spinner-border').hide();
        $('#export').show();

        // Remove the form after submission to clean up the DOM
        form.remove();
    });
</script>
@endsection
