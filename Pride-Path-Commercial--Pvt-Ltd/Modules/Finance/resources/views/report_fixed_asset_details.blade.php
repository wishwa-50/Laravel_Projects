@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.fixedassetdetails')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.fixedassetdetails')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.fixedassetdetails')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="filterForm">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Branch</label>
                                    <select name="branch" id="branch" class="form-control js-select2">
                                        <option value="">ALL Branch</option>
                                        @foreach ($branches as $key => $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Main Category</label>
                                    <select name="main_category" id="main_category" class="form-control js-select2">
                                        <option value="">ALL Main Category</option>
                                        @foreach ($main_categories as $key => $main_category)
                                            <option value="{{ $main_category->id }}">{{ $main_category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Sub Category</label>
                                    <select name="sub_category" id="sub_category" class="form-control js-select2">
                                        <option value="">ALL Sub Category</option>
                                        @foreach ($sub_categories as $key => $sub_category)
                                            <option value="{{ $sub_category->id }}">{{ $sub_category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Status</label>
                                    <select name="status" id="status" class="form-control js-select2">
                                        <option value="">ALL Status</option>
                                        <option value="1">Active</option>
                                        <option value="0">Disposed</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 align-self-end">
                                <div class="form-group">
                                    <button type="button" class="btn btn-primary" id="search">Search
                                    </button>
                                </div>
                            </div>

                        </div>
                    </form>
                    <br>
                    <div class="row">
                        <div class="col-md-12">
                            <table class="table table-striped table-bordered data-table">
                                <thead>
                                    <tr>
                                        <th scope="col">Main Category</th>
                                        <th scope="col">Sub Category</th>
                                        <th scope="col">Name</th>
                                        <th scope="col">Quantity</th>
                                        <th scope="col">Cost Amount</th>
                                        <th scope="col">Purchase Date</th>
                                        <th scope="col">Depriciation Method</th>
                                        <th scope="col">Life Time</th>
                                        <th scope="col">Salvage Amount</th>
                                        <th scope="col">GL Cost</th>
                                        <th scope="col">Depriciation</th>
                                        <th scope="col">Accumilated Depriciation</th>
                                        <th scope="col">Accumilated Depriciation Amount</th>
                                        <th scope="col">Status</th>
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
    </div>
@endsection
@section('script')
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print',
                    {
                        text: 'All CSV',
                        action: function(e, dt, node, config) {
                            var formFilters = $('#filterForm').serialize();

                            window.location =
                                "{{ route('finance.report_fixed_asset_details.exportCsvAll') }}?" +
                                formFilters;
                        }
                    }
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('finance.report_fixed_asset_details.index') }}",
                    data: function(d) {
                        d.branch = $('#branch').val();
                        d.main_category = $('#main_category').val();
                        d.sub_category = $('#sub_category').val();
                        d.status = $('#status').val();
                    }
                },
                columns: [{
                        data: 'main_category',
                        name: 'main_category',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'fa_sub_category',
                        name: 'fa_sub_category'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'qty',
                        name: 'qty'
                    },
                    {
                        data: 'cost_amount',
                        name: 'cost_amount'
                    },
                    {
                        data: 'purchase_date',
                        name: 'purchase_date'
                    },
                    {
                        data: 'depreciation_method',
                        name: 'depreciation_method'
                    },
                    {
                        data: 'life_time',
                        name: 'life_time'
                    },
                    {
                        data: 'depreciation_amount',
                        name: 'depreciation_amount'
                    },
                    {
                        data: 'gl_cost',
                        name: 'gl_cost'
                    },
                    {
                        data: 'depreciation',
                        name: 'depreciation'
                    },
                    {
                        data: 'accumilated_depreciation',
                        name: 'accumilated_depreciation'
                    },
                    {
                        data: 'accumilated_depreciation_amount',
                        name: 'accumilated_depreciation_amount'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    },
                ],

            });

            $("#search").on("click", function() {
                table.draw();
            });
        });

        $('#main_category').change(function(e) {
            e.preventDefault();
            var main_category_id = $('#main_category').val();
            $.ajax({
                type: 'POST',
                url: "{{ route('finance.fixed_asset.get_sub_category') }}",
                data: {
                    main_category_id: main_category_id,
                },
                success: function(response) {
                    var sub_category = $('#sub_category');
                    sub_category.empty();
                    sub_category.append('<option value="">Select Sub Category</option>');
                    $.each(response, function(index, option) {
                        sub_category.append('<option value="' + option.id + '">' +
                            option.name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        });
    </script>
@endsection
