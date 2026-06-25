@extends('layouts.master')
@section('title')
Bulk Payment
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Cashier
@endslot
@slot('li_2')
Micro Loan
@endslot
@slot('title')
Bulk Payment
@endslot
@endcomponent
<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Bulk Payment</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">Branch <span class="text-danger">*</span> :</label>
                            <select name="branch_id" id="branch_id" class="form-control js-select2" data-live-search="true">
                                <option value="">Choose Branch</option>
                                <option value="all">All</option>
                                @foreach ($branchs as $item)
                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="form-group">
                            <label for="">Center</label>
                            <select name="center_id" id="center_id" class="form-control js-select2" data-live-search="true">
                                <option value="">Choose Center</option>
                            </select>
                        </div>
                    </div>
                    {{-- <div class="col-md-3">
                        <div class="form-group">
                            <label for="">Due Date</label>
                            <input class="form-control flatpickr-input dob" data-provider="flatpickr"
                                    data-alt-input="true" id="due_date" name="due_date" placeholder="Due Date" />
                        </div>
                    </div> --}}
                    <div class="col-md-2 mt-4">
                        <button type="button" class="btn btn-info" id="search">Search
                        </button>
                        <div class="spinner-border  spinner-border2 text-primary" role="status" style="display: none"></div>
                    </div>
                </div>
            </div>
            <div class="card table-responsive">
                <div class="card-body">
                    <form id="submitForm" method="POST" action="{{ route('group_loan.bulk_payment_store') }}">
                        @csrf
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                                <tr>
                                    <th scope="col" style="width: 10px;">
                                        <div class="form-check">
                                            <input class="form-check-input fs-15" type="checkbox" id="checkAll" value="option">
                                        </div>
                                    </th>
                                    <th scope="col">#</th>
                                    <th scope="col">Facility Code</th>
                                    <th scope="col">Center</th>
                                    <th scope="col">Customer Code</th>
                                    <th scope="col">Customer Name</th>
                                    <th scope="col">Due_date</th>
                                    <th scope="col">Current Balance</th>
                                    <th scope="col">Arrears Amount</th>
                                    <th scope="col">Default Arrears</th>
                                    <th scope="col">Payment Type</th>
                                    <th scope="col">Bank Account</th>
                                    <th scope="col">Cheque No</th>
                                    <th scope="col">Cashier Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                            </tbody>
                            {{-- <tfoot>
                                <th colspan="11" style="text-align:right">Total:</th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                                <th></th>
                            </tfoot> --}}
                        </table>

                        <div>
                            <div class="row">
                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Confirm Cashier Amount<span class="text-danger">*</span> :</label>
                                        <input type="text" class="form-control" name="confirm_cashier_total_amount" id="confirm_cashier_total_amount" readonly>
                                    </div>
                                </div>
                                <!-- Add a textbox to display the total -->
                                @can('cashier-micro_loan-collection_data-create')

                                <div class="col-md-3">
                                    <div class="form-group" style="margin-top:40px;">
                                        <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
                                        <div class="spinner-border text-primary" role="status" style="display: none"></div>
                                    </div>
                                </div>
                                @endcan
                            </div>
                        </div>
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
<script type="text/javascript">
    $(function() {
        var table = $('.data-table').DataTable({
            dom: '<"top"lBf>rt<"bottom"ip><"clear">'
            , buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
            , processing: true
            , serverSide: true
            , ajax: {
                url: "{{ route('group_loan.bulk_index') }}"
                , data: function(d) {
                    d.branch_id = $('#branch_id').val();
                    d.center_id = $('#center_id').val();
                    // d.due_date = $('#due_date').val();
                }
            }
            , pageLength: 100
            , drawCallback: function() {
                // Hide spinner and show search button after successful response
                $('.spinner-border2').hide();
                $('#search').show();
            }
            , columns: [{
                    data: 'check_box'
                    , name: ''
                    , orderable: false
                    , searchable: false
                }
                , {
                    data: 'id'
                    , name: 'id'
                }, {
                    data: 'facility_code'
                    , name: 'facility_code'
                }
                , {
                    data: 'center.center_name'
                    , name: 'customer.family_details.center.center_name'
                }
                , {
                    data: 'customer.code'
                    , name: 'customer.code'
                }, {
                    data: 'customer.name_with_initial'
                    , name: 'customer.name_with_initial'
                , }
                , {
                    data: 'due_date'
                    , name: 'due_date'
                , }
                , {
                    data: 'current_balance'
                    , name: 'current_balance'
                    , render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            return parseFloat(data).toFixed(2);
                        }
                        return data;
                    }
                }
                , {
                    data: 'arrears_amount'
                    , name: 'arrears_amount'
                    , render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            return parseFloat(data).toFixed(2);
                        }
                        return data;
                    }
                }
                , {
                    data: 'default_arrears'
                    , name: 'default_arrears'
                    , render: function(data, type, row) {
                        if (type === 'display' || type === 'filter') {
                            return parseFloat(data).toFixed(2);
                        }
                        return data;
                    }
                }
                , {
                    data: 'payment_type'
                    , name: 'payment_type'
                }
                , {
                    data: 'accounts'
                    , name: 'accounts'
                }
                , {
                    data: 'cheque_no'
                    , name: 'cheque_no'
                }
                , {
                    data: 'confirm_cashier_amount'
                    , name: 'confirm_cashier_amount'
                }
            , ]
            , footerCallback: function(row, data, start, end, display) {
            }
        });
        $("#search").on("click", function() {
            $('.spinner-border2').show();
            $('#search').hide();
            table.draw();
        });
    });

    $(document).on('change', '#branch_id', function() {
        try {
            var branch_id = $(this).val();
            $.ajax({
                type: 'GET'
                , url: '{{route('group_loan.getBranchWiseCenter','')}}/' + branch_id
                , type: 'get'
                , dataType: 'json'
                , success: function(response) {
                    var select = $('#center_id');
                    select.empty();
                    select.append('<option value="">--Select One--</option>');
                    $.each(response, function(index, option) {
                        select.append('<option value="' + option.id + '">' +
                            option.center_name + '</option>');
                    });
                }
                , error: function(xhr, status, error) {
                    console.error('AJAX Error:', error);
                }
            });
        } catch (error) {
            console.error('Error:', error);
        }
    });


    $(document).ready(function() {
        function calculateCashierTotal() {
            let total = 0;
            let selectedData = [];
            $('.row-check:checked').each(function() {
                let id = $(this).val();
                let amount = parseFloat($('#confirm_cashier_amount_' + id).val()) || 0;
                total += amount;
                $('#payment_amount_' + id).val($('#select_payment_amount_' + id).val());

                // Collect data for selected rows
                let rowData = {
                    id: id
                    , payment_type: $('#payment_type_' + id).val()
                    , account: $('#account_' + id).val()
                    , cheque_no: $('#cheque_no_' + id).val()
                    , confirm_cashier_amount: $('#confirm_cashier_amount_' + id).val()
                };
                selectedData.push(rowData);
            });

            // Store selected data as a JSON string
            $('#selectedData').val(JSON.stringify(selectedData));

            $('#confirm_cashier_total_amount').val(total.toFixed(2));
            $('.checkAll:not(:checked)').each(function() {
                let id = $(this).val();
                $('#payment_amount_' + id).val('');
            });
        }

        $(document).on('change', '#checkAll', function () {
            $('.row-check').prop('checked', this.checked).trigger('change');
        });

        $(document).on('change', '.row-check', function () {
            let allChecked = $('.row-check').length === $('.row-check:checked').length;
            $('#checkAll').prop('checked', allChecked);
        });

        $(document).on('change', '.checkAll', function() {
            calculateCashierTotal();
        });

        $(document).on('input', '.confirm_cashier_amount', function() {
            if ($(this).closest('tr').find('.checkAll').is(':checked')) {
                calculateCashierTotal();
            }
        });

        $(document).on('change', '.payment_type', function() {
            calculateCashierTotal();
        });
        $(document).on('change', '.account_id', function() {
            calculateCashierTotal();
        });
        $(document).on('change', '.cheque_no', function() {
            calculateCashierTotal();
        });
    });

</script>
@endsection
