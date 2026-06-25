@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
    PO Print
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Leasing
        @endslot
        @slot('li_2')
            Reports
        @endslot
        @slot('title')
            PO Print
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">PO Print</h4>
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
                                <label for="facility_code" class="text-capitalize font-weight-bold">Facility Code</label>
                                <input type="text" class="form-control" id="facility_code" name="facility_code"
                                    placeholder="Facility Code">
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
                                <label for="nic_customer" class="text-capitalize font-weight-bold">NIC</label>
                                <input type="text" class="form-control" id="nic_customer" name="nic"
                                    placeholder="Customer NIC">
                            </div>
                        </div>
                        <div class="col-md-1">
                            <div class="form-group">
                                <label for="dateTo" class="text-capitalize font-weight-bold">Date Range</label>
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr"
                                    data-date-format="Y-m-d" data-range-date="true" readonly="readonly" name="dateTo"
                                    id="to" placeholder="Date Range" required>
                            </div>
                        </div>
                        <div class="col-md-1 mt-4">
                            <button type="button" class="btn btn-info" id="search">Search</button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">#</th>
                                    <th scope="col" style="text-transform: capitalize">customer code</th>
                                    <th scope="col" style="text-transform: capitalize">loan code</th>
                                    <th scope="col" style="text-transform: capitalize">Marketing Officer</th>
                                    <th scope="col" style="text-transform: capitalize">Grunting date</th>
                                    <th scope="col" style="text-transform: capitalize">down payment</th>
                                    <th scope="col" style="text-transform: capitalize">vehicle value</th>
                                    <th scope="col" style="text-transform: capitalize">facility amount</th>
                                    <th scope="col" style="text-transform: capitalize">interest rate</th>
                                    <th scope="col" style="text-transform: capitalize">repayment type</th>
                                    <th scope="col" style="text-transform: capitalize">period</th>
                                    <th scope="col" style="text-transform: capitalize">installment</th>
                                    <th scope="col" style="text-transform: capitalize">stamp duty applicable</th>
                                    <th scope="col" style="text-transform: capitalize">stamp duty</th>
                                    <th scope="col" style="text-transform: capitalize">facility status</th>
                                    <th scope="col" style="text-transform: capitalize">approved status</th>
                                    <th scope="col" style="text-transform: capitalize">action</th>
                                </tr>
                            </thead>
                        </table>
                    </div>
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
                processing: true,
                serverSide: true,
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                ajax: {
                    url: "{{ route('leasing.leasing_po_print.index') }}",
                    data: function(d) {
                        d.branch_id = $('#branch_id').val();
                        d.facility_code = $('#facility_code').val();
                        d.nic = $('#nic_customer').val();
                        d.from = $('#from').val();
                        d.to = $('#to').val();
                        d.fdo = $('#search_fdo_id').val();
                        d.center = $('#search_center_id').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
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
                        data: 'fdo',
                        name: 'fdo.name'
                    }, {
                        data: 'grunting_date',
                        name: 'grunting_date'
                    },
                    {
                        data: 'down_payment',
                        name: 'down_payment',
                        render: function(data, type, row) {
                            return data.replace('_', ' ').replace(/\b\w/g, function(char) {
                                return char.toUpperCase();
                            });
                        }
                    },
                    {
                        data: 'vehicle_value',
                        name: 'vehicle_value',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'facility_amount',
                        name: 'facility_amount',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'interest_rate',
                        name: 'interest_rate',
                    },
                    {
                        data: 'repayment_type',
                        name: 'repayment_type',
                    },
                    {
                        data: 'period',
                        name: 'period',
                    },
                    {
                        data: 'installment',
                        name: 'installment',
                        render: function(data, type, row) {
                            if (type === 'display' || type === 'filter') {
                                return parseFloat(data).toFixed(2);
                            }
                            return data;
                        }
                    },
                    {
                        data: 'stamp_duty_applicable',
                        name: 'stamp_duty_applicable',
                    },
                    {
                        data: 'stamp_duty',
                        name: 'stamp_duty',
                    },
                    {
                        data: 'facility_status',
                        name: 'facility_status'
                    },
                    {
                        data: 'approved_status',
                        name: 'approved_status'
                    },
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],
            });
            $("#search").on("click", function() {
                table.draw();
            });
        });

        $(document).on('change', '#branch_id', function() {
            let branch_id = $(this).val();
            $.ajax({
                type: 'GET',
                url: '/group_loan/get_branch_wise_fdos/' + branch_id,
                dataType: 'json',
                success: function(response) {
                    var fdo = $('#search_fdo_id');
                    fdo.empty();

                    if (response !== null) {
                        fdo.append('<option value="all">All</option>');
                    }
                    $.each(response, function(index, option) {
                        fdo.append('<option value="' + option.id + '">' + option
                            .name + ' -  [' + option.user_details.nic + ']' + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    $('#facility_code').val(' ');
                    console.error(error); // Example: log the error
                }
            });
        });

        $(document).on('click', '#printPO', function() {
            let id = $(this).data('id');
            var newWindow = window.open('', '_blank');
            newWindow.location.href = '/leasing/print-PO/' + id;
        });
    </script>
@endsection
