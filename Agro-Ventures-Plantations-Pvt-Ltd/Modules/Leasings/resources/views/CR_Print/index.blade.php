@extends('layouts.master')
@section('title')
    CR Book Print
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Leasing
        @endslot
        @slot('li_2')
            Document
        @endslot
        @slot('title')
            CR Book Print
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">CR Book Print</h4>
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
                        {{-- <div class="col-md-2">
                            <div class="form-group">
                                <label for="search_center_id">Center</label>
                                <select name="search_center_id" id="search_center_id" class="form-control js-select2">
                                    <option value="">Choose Center</option>
                                     <option value="all">All</option>
                                </select>
                            </div>
                        </div> --}}
                        <div class="col-md-2">
                            <div class="form-group">
                                <label for="facility_code" class="text-capitalize font-weight-bold">Facility Code</label>
                                <input type="text" class="form-control" id="facility_code" name="facility_code"
                                    placeholder="Facility Code">
                            </div>
                        </div>
                        {{-- <div class="col-md-2">
                            <div class="form-group">
                                <label for="search_fdo_id" class="text-capitalize font-weight-bold">FDO</label>
                                <select name="search_fdo_id" id="search_fdo_id" class="form-control js-select2">
                                    <option value="">Choose FDO</option>
                                     <option value="all">All</option>
                                </select>
                            </div>
                        </div> --}}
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
                        <table class="table table-striped table-bordered data-table table-responsive">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col">Id</th>
                                    <th scope="col" style="text-transform: capitalize">Customer Code</th>
                                    <th scope="col" style="text-transform: capitalize">Facility Code</th>
                                    <th scope="col" style="text-transform: capitalize">NIC</th>
                                    <th scope="col" style="text-transform: capitalize">Customer Name</th>
                                    <th scope="col" style="text-transform: capitalize">Facility Amount</th>
                                    <th scope="col" style="text-transform: capitalize">Vehicle Make</th>
                                    <th scope="col" style="text-transform: capitalize">Model No.</th>
                                    <th scope="col" style="text-transform: capitalize">Engine CC.</th>
                                    <th scope="col" style="text-transform: capitalize">Chasse No.</th>
                                    <th scope="col" style="text-transform: capitalize">Manufacturing Year</th>
                                    <th scope="col" style="text-transform: capitalize">Colour</th>
                                    <th scope="col" style="text-transform: capitalize">Registered No.</th>
                                    <th scope="col" style="text-transform: capitalize">Registered Year</th>
                                    <th scope="col" style="text-transform: capitalize">Duplicate Key</th>
                                    <th scope="col" style="text-transform: capitalize">Original CR</th>
                                    <th scope="col" style="text-transform: capitalize">Action</th>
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
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('leasing.leasing_cr_book_print') }}",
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
                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    },
                    {
                        data: 'customer.nic',
                        name: 'customer.nic'
                    },
                    {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial'
                    },
                    {
                        data: 'facility.final_facility_amount',
                        name: 'facility.final_facility_amount',
                        render: function(data, type, row) {
                            return new Intl.NumberFormat('en-US').format(data);
                        }

                    },
                    {
                        data: 'customer.vehicle_detail.vehicle_make.vehicle_make',
                        name: 'customer.vehicle_detail.vehicle_make.vehicle_make'
                    },
                    {
                        data: 'customer.vehicle_detail.vehicle_model.vehicle_model',
                        name: 'customer.vehicle_detail.vehicle_model.vehicle_model'
                    },
                    {
                        data: 'customer.vehicle_detail.engine_cc',
                        name: 'customer.vehicle_detail.engine_cc'
                    },
                    {
                        data: 'customer.vehicle_detail.chassis_no',
                        name: 'customer.vehicle_detail.chassis_no'
                    },
                    {
                        data: 'customer.vehicle_detail.manufacturing_year',
                        name: 'customer.vehicle_detail.manufacturing_year'
                    },
                    {
                        data: 'customer.vehicle_detail.color',
                        name: 'customer.vehicle_detail.color'
                    },
                    {
                        data: 'customer.vehicle_detail.registered_no',
                        name: 'customer.vehicle_detail.registered_no'
                    },
                    {

                        data: 'customer.vehicle_detail.registered_year',
                        name: 'customer.vehicle_detail.registered_year'
                    },
                    {
                        data: 'duplicate_key',
                        name: 'duplicate_key'
                    },
                    {
                        data: 'original_cr',
                        name: 'original_cr',
                        render: function(data, type, row) {
                            let fileExtension = data.split('.').pop().toLowerCase();

                            if (fileExtension === 'pdf') {
                                return `<a href="{{ url('storage') }}/${data}" target="_blank"><i class="ri ri-file-pdf-line" style="font-size: 40px; color: red;"></i></a>`;
                            } else {
                                return `<img src="{{ url('storage') }}/${data}" alt="Image" style="width: 50px; height: 50px;" class="image-zoom-container enlarge-on-hover" />`;
                            }
                        }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    }
                ],
            });
            $("#search").on("click", function() {
                table.draw();
            });

            $(document).on("click", '#btnPrint', function() {
                var crBookId = $(this).data('id');

                $.ajax({
                    url: '{{ route('leasing-get-cr-book-print') }}',
                    type: 'GET',
                    data: {
                        id: crBookId
                    },
                    success: function(response) {

                        var printWindow = window.open('', '', 'height=600,width=800');

                        printWindow.document.write('<html><head><title>Print CR Book</title>');
                        printWindow.document.write('</head><body>');
                        printWindow.document.write(response);
                        printWindow.document.write('</body></html>');

                        printWindow.document.close();
                        printWindow.focus();

                        printWindow.print();

                        printWindow.onafterprint = function() {
                            printWindow.close();
                        };
                    },
                    error: function(xhr) {
                        alert("Failed to load print content: " + xhr.responseText);
                    }
                });
            });
        });
    </script>
@endsection
