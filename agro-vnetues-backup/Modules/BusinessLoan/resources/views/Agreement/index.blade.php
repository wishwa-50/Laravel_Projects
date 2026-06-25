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
    Agreement
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Business Loan
        @endslot
        @slot('title')
            Agreement
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Agreement Print</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="submitForm" method="POST">
                        @csrf
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Branch :</label>
                                    <select name="branch" id="branch" class="form-control js-select2"
                                        data-live-search="true">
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
                                    <input type="text" class="form-control" name="facility_code" id="faclity_code"
                                        placeholder="Faclity Code">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">NIC:</label>
                                    <input type="text" class="form-control" name="nic" id="nic"
                                        placeholder="NIC">
                                </div>
                            </div>
                            <div class="col-md-3">
                                <div class="hstack gap-2 mb-2 flex-wrap">
                                    <button type="button" class="btn btn-primary search" data-bs-toggle="modal"
                                        data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo" id="search">
                                        Search
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                    {{--                    @endcan --}}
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
                                <th style="text-transform: capitalize">Agreement Status</th>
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
                autoWidth: false,
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "",
                    data: function(d) {
                        d.facility_code = $('#facility_code').val();
                        d.branch_id = $('#branch').val();
                        d.nic = $('#nic').val();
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
                        data: 'customer.nic',
                        name: 'customer.nic'
                    },
                    {
                        data: 'facility_code',
                        name: 'facility_code',
                    },
                    {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial'
                    },
                    {
                        data: 'customer.mobile_no',
                        name: 'customer.mobile_no'
                    },
                    {
                        data: 'facility_amount',
                        name: 'facility_amount',
                        render: function(data, type, row) {
                            return parseFloat(data).toLocaleString('en-US', {
                                minimumFractionDigits: 2,
                                maximumFractionDigits: 2
                            });
                        }
                    },
                    {
                        data: 'period',
                        name: 'period'
                    }, {
                        data: 'agreement_status',
                        name: 'agreement_status',
                    }, {
                        data: 'issue_date',
                        name: 'issue_date',
                        width: '100px',
                        defaultContent: '-'
                    }, {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false,
                        width: '100px'
                    },
                ],
            });
            $("#search").on("click", function() {
                table.draw();
            });
        });

        $('#type').change(function(e) {
            e.preventDefault();
            if ($(this).val() == 'cheque')
                $('.is_cheque').show(1000);
            else $('.is_cheque').hide(1000);
        });
        $(document).on('click', '#btnView', function() {
            var id = $(this).data('id');
            $.ajax({
                type: 'GET',
                url: "/group_loan/facility_details/" + id + '/edit',
                processData: false,
                contentType: false,
                success: function(data) {
                    $('#customer_code').val(data.facility_details.customer.code);
                    $('#facilityCode').val(data.facility_details.facility_code);
                    $('#inspection_date').val(data.facility_details.inspection_date);
                    $('#default_arrears').val((data.facility_details.default_arrears).toFixed(2));
                    $('#product_id').val(data.facility_details.products.product_name);
                    $('#product_period').val(data.facility_details.period);
                    $('#repayment_type').val(data.facility_details.repayment_type);
                    $('#facility_amount').val(data.facility_details.facility_amount);
                    $('#interest_rate').val(data.facility_details.interest_rate);
                    $('#total_interest_amount').val(data.facility_details.interest_balance);
                    $('#no_of_installment').val(data.facility_details.no_installment);
                    $('#installment_value').val(data.facility_details.installment);
                    $('#arrears_amount').val((data.facility_details.arrears_amount).toFixed(2));
                    $('#bank_id').val(data.facility_details.bank_details.bank.bank_name);
                    $('#branch_id').val(data.facility_details.bank_details.branch.bank_branch_name);
                    $('#bank_account_no').val(data.facility_details.bank_details.bank_account_no);
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
            $('#viewFacility').modal('show');
        });

        $(document).on('click', '#btnPrint', function() {
            let id = $(this).data('id');

            Swal.fire({
                title: 'Please select a language',
                text: 'Choose Sinhala or Tamil for the agreement.',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Sinhala',
                // cancelButtonText: 'Tamil',
            }).then((result) => {
                if (result.isConfirmed) {
                    // If Sinhala is selected
                    var newWindow = window.open('', '_blank');
                    newWindow.location.href = '/business_loan/agreement/sinhala/' + id;
                    location.reload();
                } 
                // else if (result.dismiss === Swal.DismissReason.cancel) {
                //     // If Tamil is selected
                //     var newWindow = window.open('', '_blank');
                //     newWindow.location.href = '/group_loan/agreement/tamil/' + id;
                //     location.reload();
                // }
            });
        });
    </script>
@endsection
