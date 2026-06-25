@extends('layouts.master')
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
            Micro Loan
        @endslot
        @slot('li_2')
            Application
        @endslot
        @slot('title')
            Group Mapping
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modelTitle">Group Mapping</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('group_loan.group_mapping.store') }}">
                        @csrf
                        <input type="hidden" name="center_id" id="centerId">
                        <input type="hidden" name="customer_id" id="customerId">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="facility_code" id="facility_code"
                                        placeholder="Facility Code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Code :<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="cusCode" placeholder="Customer Code"
                                        readonly>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC/ Passport No./ Driving License
                                        No. :<span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="nic" placeholder="NIC" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Name :<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="cusName" placeholder="Customer Name"
                                        readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Center Name :<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="centerName" placeholder="Center Name"
                                        readonly>
                                </div>
                            </div>
                        </div>
                        <hr class="mt-4">
                        <div class="col-md-6 mb-3">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Team ID :<span
                                        class="text-danger">*</span></label>
                                <input type="text" class="form-control" name="group_code" id="group_code"
                                    placeholder="Group Id" readonly>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Guarantor 1 :<span
                                            class="text-danger">*</span></label>
                                    <select name="guarantor[]" id="guarantor_1" class="form-control js-select2"
                                        data-live-search="true">
                                        <option value=""> Choose</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Guarantor 2 :<span
                                            class="text-danger">*</span></label>
                                    <select name="guarantor[]" id="guarantor_2" class="form-control js-select2"
                                        data-live-search="true">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row" id="guarantor-section">
                            <!-- Guarantor 3 section -->
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Guarantor 3 :</label>
                                    <select name="guarantor[]" id="guarantor_3" class="form-control js-select2"
                                        data-live-search="true">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Guarantor 4 :</label>
                                    <select name="guarantor[]" id="guarantor_4" class="form-control js-select2"
                                        data-live-search="true">
                                        <option value=""> Choose</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <hr class="mt-2">
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Group Mapping</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="hstack gap-2 mb-2 m-2flex-wrap">
                        @can('micro_loan-application-group_mapping-create')
                            <button type="button" class="btn btn-primary add-new" id="addNew"> New Group Mappings
                            </button>
                        @endcan
                        @can('micro_loan-application-group_mapping-update')
                            <button type="button" class="btn btn-success " id="editGroupMapping">Edit Group Mappings
                            </button>
                        @endcan
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select name="branch_id" id="branch_id" class="form-control js-select2">
                                        <option value="">Choose Branch</option>
                                        <option value="all">All</option>
                                        @foreach ($branches as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            {{--                                            @if (!auth()->user()->hasRole('super_admin')) selected @endif --}}
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <select name="center_id" id="center_id" class="form-control js-select2">
                                        <option value="">Choose Center</option>
                                        <option value="all">All</option>
                                        @foreach ($centers as $item)
                                            <option value="{{ $item->id }}">
                                                {{ $item->center_code }}-{{ $item->center_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="search_facility_code" name=""
                                        placeholder="Facility Code">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <input type="text" class="form-control" id="search_customer_code"
                                        name="customer_code" placeholder="Customer Code">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <button type="button" class="btn btn-info" id="search">Search
                                </button>
                            </div>
                        </div>
                    </div>
                    {{-- @can('create-role') --}}
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col" style="text-transform: capitalize">Group code</th>
                                <th scope="col" style="text-transform: capitalize">customer code</th>
                                <th scope="col" style="text-transform: capitalize">Facility code</th>
                                <th scope="col" style="text-transform: capitalize">Center</th>
                                <th scope="col" style="text-transform: capitalize">Customer Name</th>
                                <th scope="col" style="text-transform: capitalize">First Guarantor Name</th>
                                <th scope="col" style="text-transform: capitalize">Second Guarantor Name</th>
                                <th scope="col" style="text-transform: capitalize">Third Guarantor Name</th>
                                <th scope="col" style="text-transform: capitalize">Fourth Guarantor Name</th>
                                <th scope="col" style="text-transform: capitalize">Edit Guarantor</th>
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
        $(document).ready(function() {
            $('#center_id').select2({
                width: '100%',
                placeholder: "Choose Center",
                allowClear: true
            });
            $('#branch_id').select2({
                width: '100%',
                placeholder: "Choose Branch",
                allowClear: true
            });
        });

        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                autoWidth: false,
                ajax: {
                    url: "{{ route('group_loan.group_mapping.index') }}",
                    data: function(d) {
                        d.branch_id = $('#branch_id').val();
                        d.center_id = $('#center_id').val();
                        d.facility_code = $('#search_facility_code').val();
                        d.customer_code = $('#search_customer_code').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'group.group_code',
                        name: 'group.group_code'
                    },
                    {
                        data: 'customer.code',
                        name: 'customer.code'
                    },
                    {
                        data: 'facility_code',
                        name: 'facility_code'
                    },
                    {
                        data: 'group.center.center_name',
                        name: 'group.center.center_name',
                        width: '100Px'
                    },
                    {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial',
                        width: '150px'
                    },
                    {
                        data: 'guarantor1.name_with_initial',
                        name: 'guarantor1.name_with_initial',
                        defaultContent: '-'
                    },
                    {
                        data: 'guarantor2.name_with_initial',
                        name: 'guarantor2.name_with_initial',
                        defaultContent: '-'
                    },
                    {
                        data: 'guarantor3.name_with_initial',
                        name: 'guarantor3.name_with_initial',
                        defaultContent: '-'
                    },
                    {
                        data: 'guarantor4.name_with_initial',
                        name: 'guarantor4.name_with_initial',
                        defaultContent: '-'
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],
            });

            $("#search").on("click", function() {
                table.draw();
            });
        });

        // Event listener for facility code input field
        $(document).on('change', '#facility_code', function(e) {
            e.preventDefault();
            var facilityCode = $(this).val();
            var url = '{{ route('group_loan.get_customer') }}';
            $('#submitForm').attr('action', '{{ route('group_loan.group_mapping.store') }}');
            if (facilityCode !== null)
                fetchCustomerDetails(url, facilityCode);
        });

        // Event listener for edit facility code input field
        $(document).on('blur', '#edit_facility_code', function(e) {
            e.preventDefault();
            var facilityCode = $(this).val();
            var url = '{{ route('group_loan.edit_mapping') }}';
            $('#submitForm').attr('action', '{{ route('group_loan.group_mapping.update_mapping', '') }}');
            if (facilityCode !== null)
                fetchCustomerDetails(url, facilityCode, 'edit');
        });

        // Edit Group Mapping button click
        $('#editGroupMapping').on('click', function(e) {
            e.preventDefault();
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#modelTitle').text('Edit Group Mapping');
            $('.save-button').text('Update').addClass('btn-success');
            $('#facility_code').attr('id', 'edit_facility_code');
            $('#submitForm').append('@method('post')');
            $('#varyingcontentModal').modal('show');
        });

        // Add new button click
        $('.add-new').on('click', function(e) {
            e.preventDefault();
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#modelTitle').text('Add New Group Mapping');
            $('.save-button').text('add').removeClass('btn-success');
            $('#edit_facility_code').attr('id', 'facility_code');
            $('#submitForm').append('@method('post')');
            $('#varyingcontentModal').modal('show');
        });

        // Main function to fetch customer details
        function fetchCustomerDetails(url, facilityCode, type = null) {
            $.ajax({
                url: url,
                method: 'get',
                data: {
                    code: facilityCode,
                    type: type
                },
                dataType: 'json',
                success: function(result) {
                    if (result.current) {
                        // Populate basic fields
                        $('#facility_code').val(facilityCode);
                        $('#edit_facility_code').val(facilityCode);
                        $('#centerId').val(result.current.group.center_id);
                        $('#customerId').val(result.current.customer_id);
                        $('#cusCode').val(result.current.customer.code);
                        $('#nic').val(result.current.customer.nic);
                        $('#cusName').val(result.current.customer.name_with_initial);
                        $('#centerName').val(result.current.group.center.center_name + '-' + result.current
                            .group.center.center_code);
                        $('#group_code').val(result.current.group.group_code);

                        // Populate Guarantor 1
                        var select1 = $('#guarantor_1');
                        select1.empty();
                        select1.append('<option value="">--Select One--</option>');
                        $.each(result.gurantor, function(index, option) {
                            select1.append('<option value="' + option.id + '" ' + (result.current
                                    .gurantor1 == option.id ? 'selected' : '') + '>' + option
                                .name_with_initial + '</option>');
                        });

                        // Store the selected guarantor values for cascading
                        var selectedGuarantor1 = result.current.gurantor1;
                        var selectedGuarantor2 = result.current.gurantor2;
                        var selectedGuarantor3 = result.current.gurantor3;
                        var selectedGuarantor4 = result.current.gurantor4;

                        // Load cascading guarantors if first guarantor is selected
                        if (selectedGuarantor1) {
                            loadGuarantor2(selectedGuarantor1, selectedGuarantor2, selectedGuarantor3,
                                selectedGuarantor4);
                        }

                        $('#submitForm').attr('action', '{{ route('group_loan.group_mapping.update', '') }}/' +
                            result.current.id);
                        $('#submitForm').append('@method('put')');
                    } else {
                        // Handle new record case
                        $('#edit_facility_code').val(facilityCode).trigger('change');
                        $('#centerId').val(result.data.center.id);
                        $('#customerId').val(result.data.customer.id);
                        $('#cusCode').val(result.data.customer.code);
                        $('#nic').val(result.data.customer.nic);
                        $('#cusName').val(result.data.customer.name_with_initial);
                        $('#centerName').val(result.data.center.center_name + '-' + result.data.center
                            .center_code);
                        $('#group_code').val(result.data.teamId);

                        var select = $('#guarantor_1');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(result.data.guarantors, function(index, option) {
                            select.append('<option value="' + option.id + '" ' + (result.data
                                    .gurantor1 == option.id ? 'selected' : '') + '>' + option
                                .name_with_initial + ' - ' + option.nic + '</option>');
                        });

                        if (url == '{{ route('group_loan.edit_mapping') }}') {
                            $('#guarantor_1').trigger('change');
                        }
                    }
                },
                error: function(xhr, status, error) {
                    if (xhr.status === 422) {
                        var errorMessage = xhr.responseJSON.message;
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                '</lord-icon>' +
                                '<div class="mt-4 pt-2 fs-15">' +
                                '<h4>' + errorMessage + ' !</h4>' +
                                '</div>' +
                                '</div>',
                            showCancelButton: true,
                            showConfirmButton: false,
                            cancelButtonClass: 'btn btn-primary',
                            cancelButtonText: 'Dismiss',
                            buttonsStyling: false,
                            showCloseButton: true
                        }).then(() => {
                            $('#facility_code').val('');
                        });
                    }
                }
            });
        }

        // Helper function to load guarantor 2 and cascade to others
        function loadGuarantor2(guarantor1, selectedGuarantor2, selectedGuarantor3, selectedGuarantor4) {
            var cusId = $('#customerId').val();

            $.ajax({
                url: '{{ route('group_loan.get_guarantors_2') }}',
                method: 'get',
                data: {
                    cusId: cusId,
                    guarantor1: guarantor1,
                    type: 'edit'
                },
                dataType: 'json',
                success: function(result) {
                    var select2 = $('#guarantor_2');
                    select2.empty();
                    select2.append('<option value="">--Select One--</option>');
                    $.each(result.guarantors, function(index, option) {
                        select2.append('<option value="' + option.id + '" ' + (selectedGuarantor2 ==
                                option.id ? 'selected' : '') + '>' + option.name_with_initial +
                            ' - ' + option.nic + '</option>');
                    });

                    // Load Guarantor 3 if Guarantor 2 is selected
                    if (selectedGuarantor2) {
                        loadGuarantor3(guarantor1, selectedGuarantor2, selectedGuarantor3, selectedGuarantor4);
                    }
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        }

        // Helper function to load guarantor 3 and cascade to guarantor 4
        function loadGuarantor3(guarantor1, guarantor2, selectedGuarantor3, selectedGuarantor4) {
            var cusId = $('#customerId').val();

            $.ajax({
                url: '{{ route('group_loan.get_guarantors_3') }}',
                method: 'get',
                data: {
                    cusId: cusId,
                    guarantor1: guarantor1,
                    guarantor2: guarantor2,
                    type: 'edit'
                },
                dataType: 'json',
                success: function(result) {
                    var select3 = $('#guarantor_3');
                    select3.empty();
                    select3.append('<option value="">--Select One--</option>');
                    $.each(result.guarantors, function(index, option) {
                        select3.append('<option value="' + option.id + '" ' + (selectedGuarantor3 ==
                                option.id ? 'selected' : '') + '>' + option.name_with_initial +
                            ' - ' + option.nic + '</option>');
                    });

                    // Load Guarantor 4 if Guarantor 3 is selected
                    if (selectedGuarantor3) {
                        loadGuarantor4(guarantor1, guarantor2, selectedGuarantor3, selectedGuarantor4);
                    }
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        }

        // Helper function to load guarantor 4
        function loadGuarantor4(guarantor1, guarantor2, guarantor3, selectedGuarantor4) {
            var cusId = $('#customerId').val();

            $.ajax({
                url: '{{ route('group_loan.get_guarantors_4') }}',
                method: 'get',
                data: {
                    cusId: cusId,
                    guarantor1: guarantor1,
                    guarantor2: guarantor2,
                    guarantor3: guarantor3,
                    type: 'edit'
                },
                dataType: 'json',
                success: function(result) {
                    var select4 = $('#guarantor_4');
                    select4.empty();
                    select4.append('<option value="">--Select One--</option>');
                    $.each(result.guarantors, function(index, option) {
                        select4.append('<option value="' + option.id + '" ' + (selectedGuarantor4 ==
                                option.id ? 'selected' : '') + '>' + option.name_with_initial +
                            ' - ' + option.nic + '</option>');
                    });
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        }

        // Function to determine form type (create or edit)
        function getFormType() {
            var action = $('#submitForm').attr('action');
            if (action && (action.includes('update_mapping') || action.includes('group_mapping/') && action.match(
                    /\/\d+$/))) {
                return 'edit';
            } else {
                return 'create';
            }
        }

        // Guarantor 1 change event
        $('#guarantor_1').on('change', function() {
            $cusId = $('#customerId').val();
            $guarantor1 = $(this).val();
            var type = getFormType();

            $.ajax({
                url: '{{ route('group_loan.get_guarantors_2') }}',
                method: 'get',
                data: {
                    cusId: $cusId,
                    guarantor1: $guarantor1,
                    type: type
                },
                dataType: 'json',
                success: function(result) {
                    var select = $('#guarantor_2');
                    select.empty();
                    select.append('<option value="">--Select One--</option>');
                    $.each(result.guarantors, function(index, option) {
                        select.append('<option value="' + option.id + '" ' + (result
                                .guarantor2 == option.id ? 'selected' : '') + '>' + option
                            .name_with_initial + ' - ' + option.nic + '</option>');
                    });
                    select.trigger('change');
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });

        // Guarantor 2 change event
        $('#guarantor_2').on('change', function() {
            var cusId = $('#customerId').val();
            var guarantor1 = $('#guarantor_1').val();
            var guarantor2 = $(this).val();
            var type = getFormType();

            $.ajax({
                url: '{{ route('group_loan.get_guarantors_3') }}',
                method: 'get',
                data: {
                    cusId: cusId,
                    guarantor2: guarantor2,
                    guarantor1: guarantor1,
                    type: type
                },
                dataType: 'json',
                success: function(result) {
                    var select = $('#guarantor_3');
                    select.empty();
                    select.append('<option value="">--Select One--</option>');
                    $.each(result.guarantors, function(index, option) {
                        select.append('<option value="' + option.id + '" ' + (result
                                .guarantor3 == option.id ? 'selected' : '') + '>' + option
                            .name_with_initial + ' - ' + option.nic + '</option>');
                    });
                    select.trigger('change');
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });

        // Guarantor 3 change event
        $('#guarantor_3').on('change', function() {
            var cusId = $('#customerId').val();
            var guarantor1 = $('#guarantor_1').val();
            var guarantor2 = $('#guarantor_2').val();
            var guarantor3 = $(this).val();
            var type = getFormType();

            $.ajax({
                url: '{{ route('group_loan.get_guarantors_4') }}',
                method: 'get',
                data: {
                    cusId: cusId,
                    guarantor2: guarantor2,
                    guarantor1: guarantor1,
                    guarantor3: guarantor3,
                    type: type
                },
                dataType: 'json',
                success: function(result) {
                    var select = $('#guarantor_4');
                    select.empty();
                    select.append('<option value="">--Select One--</option>');
                    $.each(result.guarantors, function(index, option) {
                        select.append('<option value="' + option.id + '" ' + (result
                                .guarantor4 == option.id ? 'selected' : '') + '>' + option
                            .name_with_initial + ' - ' + option.nic + '</option>');
                    });
                    select.trigger('change');
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });

        // Handle URL parameters on page load
        document.addEventListener("DOMContentLoaded", function() {
            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('facility_code')) {
                const facilityCode = urlParams.get('facility_code');
                $('.add-new').click();
                $('#facility_code').val(facilityCode).trigger('change');
                urlParams.delete('facility_code');
                const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
                window.history.replaceState(null, '', newUrl);
            }
        });

        // Edit Guarantor button click event
        $(document).on('click', '#btnEditGuarantor', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            var facilityCode = $(this).data('facility_code');

            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#modelTitle').text('Edit Group Guarantor');
            $('.save-button').text('Update').addClass('btn-success');
            $('#submitForm').attr('action', '{{ route('group_loan.group_mapping.update', '') }}/' + id);
            $('#submitForm').append('@method('put')');
            $('#facility_code').attr('id', 'edit_facility_code');

            var url = '{{ route('group_loan.edit_mapping') }}';
            fetchCustomerDetails(url, facilityCode, 'edit');

            $('#edit_facility_code').val(facilityCode).trigger('change');
            $('#varyingcontentModal').modal('show');
        });
    </script>
@endsection
