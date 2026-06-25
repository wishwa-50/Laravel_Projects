@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.glactivitylist')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.glactivitylist')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row" data-bs-focus="false">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.glactivitylist')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="filterForm">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Main category</label>
                                    <select name="main_category_id" id="main_category_id" class="form-control js-select2">
                                        <option value="">ALL Main Categories</option>
                                        @foreach ($main_categories as $key => $main_category)
                                            <option value="{{ $main_category->id }}">{{ $main_category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Sub category</label>
                                    <select name="sub_category_id" id="sub_category_id" class="form-control js-select2">
                                        <option value="">ALL Sub Categories</option>
                                        @foreach ($sub_categories as $key => $sub_category)
                                            <option value="{{ $sub_category->id }}">{{ $sub_category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">category</label>
                                    <select name="category_id" id="category_id" class="form-control js-select2">
                                        <option value="">ALL Categories</option>
                                        @foreach ($categories as $key => $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">GL Account</label>
                                    <select name="gl_id" id="gl_id" class="form-control js-select2">
                                        <option value="">ALL GL Accounts</option>
                                        @foreach ($gls as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Branch</label>
                                    <select name="branch" id="branch" class="form-control js-select2">
                                        <option value="">ALL Branches</option>
                                        @foreach ($branches as $key => $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">From date</label>
                                    <input type="text" class="form-control flatpickr-input joiningDate"
                                        data-provider="flatpickr" data-alt-input="true" name="date_from"
                                        id="date_from" placeholder="Date From">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <label for="-name">To Date</label>
                                <div class="form-group">
                                    <input type="text" class="form-control flatpickr-input joiningDate"
                                        data-provider="flatpickr" data-alt-input="true" name="date_to"
                                        id="date_to" placeholder="Date To">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Ref No</label>
                                    <input type="text" class="form-control" name="ref_no"
                                        id="ref_no" placeholder="Ref No">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Description</label>
                                    <input type="text" class="form-control" name="description"
                                        id="description" placeholder="Description">
                                </div>
                            </div>
                            <div class="col-md-2 align-self-end">
                                <div class="form-group">
                                    <button type="button" class="btn btn-primary" id="search">Search</button>
                                    <div class="spinner-border text-primary" role="status" style="display: none"></div>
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
                                        <th scope="col">Category</th>
                                        <th scope="col">GL Account</th>
                                        <th scope="col">Transaction Type</th>
                                        <th scope="col">Transaction Date</th>
                                        <th scope="col">Transaction Category</th>
                                        <th scope="col">Description</th>
                                        <th scope="col">Amount</th>
                                        <th scope="col">Ref no</th>
                                        <th scope="col">Branch</th>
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
                                "{{ route('finance.report_gl_activity_list.exportCsvAll') }}?" +
                                formFilters;
                        }
                    }
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('finance.report_gl_activity_list.index') }}",
                    data: function(d) {
                        d.main_category_id = $('#main_category_id').val();
                        d.sub_category_id = $('#sub_category_id').val();
                        d.category_id = $('#category_id').val();
                        d.gl_id = $('#gl_id').val();
                        d.branch_id = $('#branch').val();
                        d.date_from = $('#date_from').val();
                        d.date_to = $('#date_to').val();
                        d.ref_no = $('#ref_no').val();
                        d.description = $('#description').val();
                    }
                },
                error: function(xhr, textStatus, errorThrown) {
                    $('.spinner-border').hide();
                    $('#search').show();
                    console.log(xhr.responseText);
                },
                drawCallback: function() {
                    $('.spinner-border').hide();
                    $('#search').show();
                },
                columns: [{
                        data: 'main_category',
                        name: 'main_category',
                    },
                    {
                        data: 'sub_category',
                        name: 'sub_category',
                    },
                    {
                        data: 'category',
                        name: 'category',
                    },
                    {
                        data: 'gl_account',
                        name: 'gl_account'
                    },
                    {
                        data: 'transaction_type',
                        name: 'transaction_type'
                    },
                    {
                        data: 'transaction_date',
                        name: 'transaction_date'
                    },
                    {
                        data: 'transaction_category',
                        name: 'transaction_category'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'transaction_amount',
                        name: 'transaction_amount'
                    },
                    {
                        data: 'reference_no',
                        name: 'reference_no'
                    },
                    {
                        data: 'branch',
                        name: 'branch'
                    },
                ],

            });
            $("#search").on("click", function() {
                $('.spinner-border').show();
                $('#search').hide();
                table.draw();
            });
        });

        $('#main_category_id').change(function(e) {
            e.preventDefault();
            var main_category_id = $('#main_category_id').val();
            $.ajax({
                type: 'POST',
                url: "{{ route('finance.get_sub_category') }}",
                data: {
                    main_category_id: main_category_id,
                },
                success: function(response) {
                    var sub_category = $('#sub_category_id');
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

        $('#sub_category_id').change(function(e) {
            e.preventDefault();
            var sub_category_id = $('#sub_category_id').val();
            $.ajax({
                type: 'POST',
                url: "{{ route('finance.get_category') }}",
                data: {
                    sub_category_id: sub_category_id,
                },
                success: function(response) {
                    var category = $('#category_id');
                    category.empty();
                    category.append('<option value="">Select category</option>');
                    $.each(response, function(index, option) {
                        category.append('<option value="' + option.id + '">' +
                            option.name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        });

        $('#category_id').change(function(e) {
            e.preventDefault();
            var category_id = $('#category_id').val();
            $.ajax({
                type: 'POST',
                url: "{{ route('finance.chart_of_account.get_gl_accounts') }}",
                data: {
                    category_id: category_id,
                },
                success: function(response) {
                    var gl = $('#gl_id');
                    gl.empty();
                    gl.append('<option value="">Select GL Account</option>');
                    $.each(response, function(index, option) {
                        gl.append('<option value="' + option.id + '">' +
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
