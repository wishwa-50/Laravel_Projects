@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    Customer Follow-up
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Customer Follow-up
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="followupModel" tabindex="-1" aria-labelledby="followupModelLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="followupModelLabel">Customer Follow-up </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body m-3">
                    <form id="submitForm" method="POST" action="{{ route('group_loan.customer_follow_ups.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Comment <span
                                            class="text-danger">*</span>:</label>
                                    <textarea type="text" class="form-control" name="comment" id="comment" cols="10" rows="5"></textarea>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Next Follow Up Date <span
                                            class="text-danger">*</span>:</label>
                                    <input type="text" class="form-control" data-provider="flatpickr"
                                        data-date-format="Y-m-d" readonly="readonly" name="next_follw_date"
                                        id="next_follw_date" placeholder="Date" required
                                        data-min-date="{{ $date }}">
                                </div>
                            </div>
                            <input type="hidden" name="facility_id" id="facility_id_follw_up">
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>

                </div>
                <div class="m-4">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered data-table follow-up">

                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col" style="text-transform: capitalize">Facility Code</th>
                                    <th scope="col" style="text-transform: capitalize">Follow Up Date</th>
                                    <th>Next Follow Up Date</th>
                                    <th>User Remark</th>
                                    <th>User</th>
                                </tr>
                            </thead>
                        </table>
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
                    <h4 class="card-title mb-0 flex-grow-1">Customer Follow-up</h4>
                </div>
                <div class="card-body">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="search_branch_id">Branch</label>
                                    <select name="branch_id" id="search_branch_id" class="form-control js-select2">
                                        <option value="">Choose Branch</option>
                                        @if (auth()->user()->hasRole('super_admin'))
                                            <option value="all">All</option>
                                        @endif
                                        @foreach ($branchs as $item)
                                            <option value="{{ $item->id }}">{{ $item->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="search_center_id">Center</label>
                                    <select name="search_center_id" id="search_center_id" class="form-control js-select2">
                                        <option value="">Choose Center</option>
                                        @if (auth()->user()->hasRole('super_admin'))
                                            <option value="all">All</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="facility_code_search">Facility Code</label>
                                    <input type="text" class="form-control" id="facility_code_search"
                                        name="facility_code" placeholder="Facility Code">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="nic_code_search">Customer NIC</label>
                                    <input type="text" class="form-control" id="nic_code_search" name="nic"
                                        placeholder="Customer NIC">
                                </div>
                            </div>
                        </div>
                        <div class="row mt-4">
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="search_center_id">FDO</label>
                                    <select name="search_center_id" id="search_fdo_id" class="form-control js-select2">
                                        <option value="">Choose Center</option>
                                        @if (auth()->user()->hasRole('super_admin'))
                                            <option value="all">All</option>
                                        @endif
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="form-group">
                                    <label for="to">Date Range</label>
                                    <input type="date" class="form-control flatpickr-input active"
                                        data-provider="flatpickr" data-date-format="Y-m-d" data-range-date="true"
                                        readonly="readonly" name="dateTo" id="to" placeholder="Date Range"
                                        required>
                                </div>
                            </div>
                            <div class="col-md-1 mt-4">
                                <label>&nbsp;</label>
                                <button type="button" class="btn btn-info" id="search">Search
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered data-table follow-up-data">

                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col" style="text-transform: capitalize">Facility Code</th>
                                    <th scope="col" style="text-transform: capitalize">customer code</th>
                                    <th>NIC</th>
                                    <th>Center Name</th>
                                    <th>Product Name</th>
                                    <th scope="col" style="text-transform: capitalize">FDO</th>
                                    <th scope="col" style="text-transform: capitalize">inspection date</th>
                                    <th scope="col" style="text-transform: capitalize">Granting date</th>
                                    <th scope="col" style="text-transform: capitalize">facility amount</th>
                                    <th scope="col" style="text-transform: capitalize">Agreed amount</th>
                                    <th scope="col" style="text-transform: capitalize">interest rate (%)</th>
                                    <th scope="col" style="text-transform: capitalize">Interest Amount</th>
                                    <th scope="col" style="text-transform: capitalize">Current Balance</th>
                                    <th scope="col" style="text-transform: capitalize">repayment type</th>
                                    <th scope="col" style="text-transform: capitalize">period</th>
                                    <th scope="col" style="text-transform: capitalize">installment</th>
                                    <th scope="col" style="text-transform: capitalize">charges status</th>
                                    <th scope="col" style="text-transform: capitalize">facility status</th>
                                    <th scope="col" style="text-transform: capitalize">approved status</th>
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
        <script src="https://cdnjs.cloudflare.com/ajax/libs/flatpickr/4.6.3/flatpickr.js"></script>
        <script type="text/javascript">
            $(function() {
                var table = $('.follow-up-data').DataTable({
                    processing: true,
                    serverSide: true,
                    dom: '<"top"lBf>rt<"bottom"ip> <"clear" > ',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ],
                    ajax: {
                        url: "",
                        data: function(d) {
                            d.branch_id = $('#search_branch_id').val();
                            d.facility_code = $('#facility_code_search').val();
                            d.nic = $('#nic_code_search').val();
                            d.center = $('#search_center_id').val();
                            d.to = $('#to').val();
                            d.fdo = $('#search_fdo_id').val();
                        }
                    },
                    columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'facility_code',
                        name: 'facility_code'
                    }, {
                        data: 'customer.code',
                        name: 'customer.code'
                    }, {
                        data: 'customer.nic',
                        name: 'customer.nic'
                    }, {
                        data: 'customer.family_details[0].center.center_name',
                        name: 'customer.family_details.center.center_name'
                    }, {
                        data: 'products.product_name',
                        name: 'products.product_name',
                        width: '200px'
                    }, {
                        data: 'fdo',
                        name: 'fdo',
                        width: '200px'
                    }, {
                        data: 'inspection_date',
                        name: 'inspection_date'
                    }, {
                        data: 'grunting_date',
                        name: 'grunting_date'
                    }, {
                        data: 'facility_amount',
                        name: 'facility_amount',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'agreed_amount',
                        name: 'agreed_amount',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'interest_rate',
                        name: 'interest_rate',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'interest_balance',
                        name: 'interest_balance',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'current_balance',
                        name: 'current_balance',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'repayment_type',
                        name: 'repayment_type'
                    }, {
                        data: 'period',
                        name: 'period'
                    }, {
                        data: 'installment',
                        name: 'installment',
                        "render": function(data) {
                            return number_format(data);
                        }
                    }, {
                        data: 'facility_charges_status',
                        name: 'facility_charges_status'
                    }, {
                        data: 'facility_status',
                        name: 'facility_status'
                    }, {
                        data: 'approved_status',
                        name: 'approved_status'
                    }, {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }, ],
                });
                $("#search").on("click", function() {
                    table.draw();
                });
            });
            $(document).on('change', '#search_branch_id', function() {
                let branch_id = $(this).val();
                getFdos(branch_id);
                $.ajax({
                    type: 'GET',
                    url: '/group_loan/get_branch_wise_centers/' + branch_id,
                    data: {
                        branch_id: branch_id
                    },
                    dataType: 'json',
                    success: function(response) {
                        var centers = $('#search_center_id');
                        centers.empty();
                        centers.append('<option value="all">All</option>');
                        $.each(response.centers, function(index, option) {
                            centers.append('<option value="' + option.id + '">' + option
                                .center_name + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        $('#facility_code').val(' ');
                        console.error(error); // Example: log the error
                    }
                });
            });

            function getFdos(id) {
                $.ajax({
                    type: 'GET',
                    url: '/group_loan/get_branch_wise_fdos/' + id,
                    data: {
                        branch_id: id
                    },
                    dataType: 'json',
                    success: function(response) {
                        var fdo = $('#search_fdo_id');
                        fdo.empty();

                        if (response !== null) {
                            fdo.append('<option value="all">All</option>');
                        }
                        $.each(response, function(index, option) {
                            fdo.append('<option value="' + option.id + '">' + option
                                .name + ' - [' + option.user_details.nic + ']' + '</option>');
                        });
                    },
                    error: function(xhr, status, error) {
                        $('#facility_code').val(' ');
                        console.error(error); // Example: log the error
                    }
                });
            }
            $(document).on('click', '.btn-follow-up', function() {
                var id = $(this).data('data');
                $('#facility_id_follw_up').val(id);
                $('#followupModel').modal('show');
                // Check if the DataTable instance exists, destroy if it does
                if ($.fn.DataTable.isDataTable('.follow-up')) {
                    $('.follow-up').DataTable().destroy();
                }
                // Initialize the DataTable
                $('.follow-up').DataTable({
                    processing: true,
                    serverSide: true,
                    dom: '<"top"lBf>rt<"bottom"ip> <"clear" > ',
                    buttons: [
                        'copy', 'csv', 'excel', 'pdf', 'print'
                    ],
                    ajax: {
                        url: "{{ route('group_loan.customer_follow_up_data') }}",
                        data: function(d) {
                            d.facility_id = id;
                        }
                    },
                    columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    }, {
                        data: 'reminder_date',
                        name: 'reminder_date'
                    }, {
                        data: 'next_follw_date',
                        name: 'next_follw_date'
                    }, {
                        data: 'comment',
                        name: 'comment'
                    }, {
                        data: 'user.name',
                        name: 'user.name'
                    }],
                });
            });
        </script>
    @endsection
