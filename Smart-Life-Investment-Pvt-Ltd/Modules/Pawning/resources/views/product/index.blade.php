@extends('layouts.master')
@section('title')
    Product Master
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Admin
        @endslot
        @slot('li_2')
            Pawning
        @endslot
        @slot('title')
            Product Master
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Early Settlement Fees</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <table class="table table-striped table-bordered " id="settlement_fees">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Lower Range</th>
                                <th scope="col">Upper Range</th>
                                <th scope="col">Fee</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    <hr>
                    <div class="modal-header">
                        <h5 class="modal-title" id="varyingcontentModalLabel">Product Rates</h5>
                    </div>
                    <table class="table table-striped table-bordered mt-4" id="Product_rates">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Days From</th>
                                <th scope="col">Days To</th>
                                <th scope="col">Rate</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    <hr>
                    <div class="modal-header">
                        <h5 class="modal-title" id="varyingcontentModalLabel">Product Charges</h5>
                    </div>
                    <table class="table table-striped table-bordered mt-4" id="Product_charge">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Charge</th>
                                <th scope="col">Amount</th>
                            </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Product Master</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-pawning-product_master-create')
                    <a href="{{ route('pawning.pawning_product.create') }}" class="btn btn-primary my-2"><i
                            class="bi bi-plus-circle"></i> Add New Product</a>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Period</th>
                                <th scope="col">Advance</th>
                                <th scope="col">Interest</th>
                                <th scope="col">Days From</th>
                                <th scope="col">Days To</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>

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
                processing: true,
                serverSide: true,
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                ajax: "{{ route('pawning.pawning_product.index') }}",
                columns: [{
                    data: 'id',
                    name: 'id'
                }, {
                    data: 'name',
                    name: 'name'
                }, {
                    data: 'period',
                    name: 'period'
                }, {
                    data: 'advance_amount',
                    name: 'interest_rate'
                }, {
                    data: 'interest_rate',
                    name: 'interest_rate'
                }, {
                    data: 'days_from',
                    name: 'days_from'
                }, {
                    data: 'days_to',
                    name: 'days_to'
                }, {
                    data: 'action',
                    name: 'action'
                }, ],

            });

            $(document).on('click', '.btn-show', function() {
                try {
                    var id = $(this).data('data');
                    var table = "#settlement_fees";
                    var table2 = "#Product_rates";
                    var table3 = "#Product_charge";
                    const url = '/pawning/get_product_data/' + id;
                    $.ajax({
                        url: url,
                        method: 'GET',
                        dataType: 'json',
                        success: function(data) {
                            const resultRows = buildResultRows(data.product);
                            $(table + " tbody").empty().append(resultRows);

                            const resultRows2 = buildResultRows2(data.product);
                            $(table2 + " tbody").empty().append(resultRows2);

                            const resultRows3 = buildResultRows3(data.product);
                            $(table3 + " tbody").empty().append(resultRows3);
                        },
                        error: function(xhr, status, error) {
                            showErrorModal(JSON.parse(xhr.responseText).message);
                        }
                    });

                } catch (error) {
                    console.error('Error parsing JSON:', error);
                }
            });

            function buildResultRows(data) {
                let resulttag = "";
                $.each(data.early_settlements, function(key, dataItem) {
                    resulttag += "<tr>";
                    resulttag += "<td>" + ++key + "</td>";
                    resulttag += "<td>" + dataItem.lower_range + "</td>";
                    resulttag += "<td>" + dataItem.upper_range + "</td>";
                    resulttag += "<td>" + dataItem.early_settlement_fee + "</td>";
                    resulttag += "</tr>";
                });
                return resulttag;
            }

            function buildResultRows2(data) {
                let resulttag = "";
                $.each(data.rates, function(key, dataItem) {
                    resulttag += "<tr>";
                    resulttag += "<td>" + ++key + "</td>";
                    resulttag += "<td>" + dataItem.days_from + "</td>";
                    resulttag += "<td>" + dataItem.days_to + "</td>";
                    resulttag += "<td>" + dataItem.rate + "</td>";
                    resulttag += "</tr>";
                });
                return resulttag;
            }

            function buildResultRows3(data) {
                let resulttag = "";

                if (data.charge_status == 0) {
                    $.each(data.charges, function(key, dataItem) {
                        resulttag += "<tr>";
                        resulttag += "<td>" + ++key + "</td>";
                        resulttag += "<td>" + dataItem.charge.loan_charge + "</td>";
                        resulttag += "<td>" + dataItem.amount + "</td>";
                        resulttag += "</tr>";
                    });
                } else if (data.charge_status == 1) {
                    $.each(data.charges, function(key, dataItem) {
                        resulttag += "<tr>";
                        resulttag += "<td>" + ++key + "</td>";
                        resulttag += "<td>" + dataItem.charge.loan_charge + '( %)' + "</td>";
                        resulttag += "<td>" + dataItem.amount + "</td>";
                        resulttag += "</tr>";
                    });
                }
                return resulttag;
            }
        });
    </script>
@endsection
