@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    Group Mapping
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Group Mapping Report
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Group Mapping</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="center_id" id="centerId">
                    <input type="hidden" name="customer_id" id="customerId">
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Facility Code <span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="facility_code" id="facility_code">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Customer Code :</label>
                                <input type="text" class="form-control" id="cusCode" readonly>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">NIC/ Passport No./ Driving License
                                    No. :</label>
                                <input type="text" class="form-control" id="nic" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Name :</label>
                                <input type="text" class="form-control" id="cusName" readonly>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Center Name :</label>
                                <input type="text" class="form-control" id="centerName" readonly>
                            </div>
                        </div>
                    </div>
                    <hr class="mt-4">
                    <div class="col-md-6 mb-3">
                        <div class="form-group">
                            <label for="message-text" class="col-form-label">Team ID :</label>
                            <input type="text" class="form-control" name="group_code" id="group_code" readonly>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Guarantor 1 :</label>
                                <select name="guarantor[]" id="guarantor_1" class="form-control select2"
                                        data-live-search="true">
                                    <option value=""> Choose</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Guarantor 2 :</label>
                                <select name="guarantor[]" id="guarantor_2" class="form-control select2"
                                        data-live-search="true">
                                    <option value=""> Choose</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="row" id="guarantor-section">
                        <!-- Guarantor 3 section -->
                        <div class="col-md-5">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Guarantor 3 :</label>
                                <select name="guarantor[]" id="guarantor_3" class="form-control select2"
                                        data-live-search="true">
                                    <option value=""> Choose</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-1 mt-4" style="margin-top: 39px !important;">
                            <button class="btn btn-success" id="btn-add"><i class="ri ri-add-fill"></i></button>
                        </div>
                    </div>
                    <hr class="mt-2">
                    <div class="modal-footer">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Group Mappings</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col" style="text-transform: capitalize">Center</th>
                            <th scope="col" style="text-transform: capitalize">Group code</th>
                            <th scope="col" style="text-transform: capitalize">customer code</th>
                            <th scope="col" style="text-transform: capitalize">Facility code</th>
                            <th scope="col" style="text-transform: capitalize">Customer Name</th>
                            <th scope="col" style="text-transform: capitalize">First Gurantor Name</th>
                            <th scope="col" style="text-transform: capitalize">Second Gurantor Name</th>
                            <th scope="col" style="text-transform: capitalize">Third Gurantor Name</th>
                            <th scope="col" style="text-transform: capitalize">Fourth Gurantor Name</th>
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
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true
                , serverSide: true
                ajax: "{{ route('group_loan.group_mapping.index') }}",
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'group.center.center_name', name: 'id'},
                    {data: 'group.group_code', name: 'group.group_code'},
                    {data: 'customer.code', name: 'customer.code'},
                    {data: 'facility_code', name: 'facility_code'},
                    {data: 'customer.name_with_initial', name: 'customer.name_with_initial', width: '150px'},
                    {data: 'guarantor1.name_with_initial', name: 'gurantor1.name_with_initial'},
                    {data: 'guarantor2.name_with_initial', name: 'gurantor2.name_with_initial'},
                    {data: 'guarantor3.name_with_initial', name: 'gurantor3.name_with_initial'},
                    {data: 'gurantor4.name_with_initial', name: 'gurantor4.name_with_initial', defaultContent: '-'},
                ],

            });
        });

        $('#facility_code').on('blur', function () {
            var code = $(this).val();
            // alert(code);
            $.ajax({
                url: '{{route('group_loan.get_customer')}}',
                method: 'get',
                data: {code: code},
                dataType: 'json',
                success: function (result) {
                    console.log(result);
                    $('#centerId').val(result.data.center.id);
                    $('#customerId').val(result.data.customer.id);
                    $('#cusCode').val(result.data.customer.code);
                    $('#nic').val(result.data.customer.nic);
                    $('#cusName').val(result.data.customer.name_with_initial);
                    $('#centerName').val((result.data.center.center_name) + '-' + (result.data.center.center_code));
                    $('#group_code').val(result.data.teamId);
                    var select = $('#guarantor_1');
                    select.empty();
                    select.append('<option value="">--Select One--</option>');
                    $.each(result.data.guarantors, function (index, option) {
                        console.log(option);
                        select.append('<option value="' + option.id + '">' + option.name_with_initial + '</option>');
                    });
                    select.select2('refresh');
                }, error: function (xhr, status, error) {
                    if (xhr.status === 422) {
                        var errorMessage = xhr.responseJSON
                            .message; // Assuming the server sends an error message in the response
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                errorMessage + ' !</h4>' + '</div>' + '</div>'
                            , showCancelButton: true
                            , showConfirmButton: false
                            , cancelButtonClass: 'btn btn-primary'
                            , cancelButtonText: 'Dismiss'
                            , buttonsStyling: false
                            , showCloseButton: true
                        }).then(() => {
                            location.reload();
                        });
                    }
                }
            });
        });

        $('#guarantor_1').on('change', function () {
            $cusId = $('#customerId').val();
            $guarantor1 = $(this).val();
            $.ajax({
                url: '{{route('group_loan.get_guarantors_2')}}',
                method: 'get',
                data: {cusId: $cusId, guarantor1: $guarantor1},
                dataType: 'json',
                success: function (result) {
                    console.log(result);
                    var select = $('#guarantor_2');
                    select.empty();
                    select.append('<option value="">--Select One--</option>');
                    $.each(result, function (index, option) {
                        console.log(option);
                        select.append('<option value="' + option.id + '">' + option.name_with_initial + '</option>');
                    });
                    select.select2('refresh');
                },
                error: function (result) {
                    console.log('error', result);
                }
            });
        });

        $('#guarantor_2').on('change', function () {
            var cusId = $('#customerId').val();
            var guarantor1 = $('#guarantor_1').val();
            var guarantor2 = $(this).val();
            $.ajax({
                url: '{{route('group_loan.get_guarantors_3')}}',
                method: 'get',
                data: {cusId: cusId, guarantor2: guarantor2, guarantor1: guarantor1},
                dataType: 'json',
                success: function (result) {
                    console.log(result);
                    var select = $('#guarantor_3');
                    select.empty();
                    select.append('<option value="">--Select One--</option>');
                    $.each(result, function (index, option) {
                        console.log(option);
                        select.append('<option value="' + option.id + '">' + option.name_with_initial + '</option>');
                    });
                    select.select2('refresh');
                },
                error: function (result) {
                    console.log('error', result);
                }
            });
        });

        $('#guarantor_3').on('change', function () {
            var cusId = $('#customerId').val();
            var guarantor1 = $('#guarantor_1').val();
            var guarantor2 = $('#guarantor_2').val();
            var guarantor3 = $(this).val();
            $.ajax({
                url: '{{route('group_loan.get_guarantors_4')}}',
                method: 'get',
                data: {cusId: cusId, guarantor2: guarantor2, guarantor1: guarantor1, guarantor3: guarantor3},
                dataType: 'json',
                success: function (result) {
                    console.log(result);
                    var select = $('#guarantor_4');
                    select.empty();
                    select.append('<option value="">--Select One--</option>');
                    $.each(result, function (index, option) {
                        console.log(option);
                        select.append('<option value="' + option.id + '">' + option.name_with_initial + '</option>');
                    });
                    select.select2('refresh');
                },
                error: function (result) {
                    console.log('error', result);
                }
            });
        });

        $(document).ready(function () {
            $('#btn-add').click(function (e) {
                e.preventDefault();
                var html = '';
                html += '<div class="col-md-5 mb-5 gurantor4">';
                html += '<div class="form-group">';
                html += '<label for="message-text" class="col-form-label">Guarantor 4 :</label>';
                html += '<select name="guarantor[]" id="guarantor_4" class="form-control" data-live-search="true">';
                html += '<option value=""> Choose</option>';
                html += '</select> </div></div>';
                html += '<div class="col-1 mt-4" style="margin-top: 39px !important;">';
                html += '<button type="button" class="btn btn-danger btn-remove"><i class="ri ri-subtract-fill"></i></button>';
                html += '</div>';
                $('#guarantor-section').append(html);
            });

            $(document).on('click', '.btn-remove', function (e) {
                $(this).closest('.gurantor4').remove();
            });
        });

    </script>
@endsection
