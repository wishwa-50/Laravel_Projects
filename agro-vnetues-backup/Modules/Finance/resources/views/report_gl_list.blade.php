@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.gllist')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.gllist')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.gllist')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="filterForm">
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Main Category</label>
                                    <select name="main_category" id="main_category" class="form-control js-select2">
                                        <option value="">ALL Main Categories</option>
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
                                        <option value="">ALL Sub Categories</option>
                                        @foreach ($sub_categories as $key => $sub_category)
                                            <option value="{{ $sub_category->id }}">{{ $sub_category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name">Category</label>
                                    <select name="category" id="category" class="form-control js-select2">
                                        <option value="">ALL Categories</option>
                                        @foreach ($categories as $key => $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-2 align-self-end">
                                <div class="form-group">
                                    <button type="button" class="btn btn-primary search" id="search">Search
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
                                        <th scope="col">Main Category Name</th>
                                        <th scope="col">Sub Category Name</th>
                                        <th scope="col">Category Name</th>
                                        <th scope="col">Account Code</th>
                                        <th scope="col">Account Name</th>
                                        <th scope="col">Cash / Bank</th>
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
                                "{{ route('finance.report_gl_list.exportCsvAll') }}?" + formFilters;
                        }
                    }
                ],
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('finance.report_gl_list.index') }}",
                    data: function(d) {
                        d.main_category_id = $('#main_category').val();
                        d.sub_category_id = $('#sub_category').val();
                        d.category_id = $('#category').val();
                    }
                },
                columns: [{
                        data: 'main_category',
                        name: 'main_category'
                    },
                    {
                        data: 'sub_category',
                        name: 'sub_category'
                    },
                    {
                        data: 'category',
                        name: 'category'
                    },
                    {
                        data: 'gl_code',
                        name: 'gl_code'
                    },
                    {
                        data: 'account_name',
                        name: 'account_name'
                    },
                    {
                        data: 'is_cash_bank',
                        name: 'is_cash_bank',
                        render: function(data, type, row) {
                            return data == 1 ? 'Cash / Bank' : 'N/A';
                        }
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
                url: "{{ route('finance.get_sub_category') }}",
                data: {
                    _token: '{{ csrf_token() }}',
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

        $('#sub_category').change(function(e) {
            e.preventDefault();
            var sub_category_id = $(this).val();
            $.ajax({
                type: 'POST',
                url: "{{ route('finance.get_category') }}",
                data: {
                    _token: '{{ csrf_token() }}',
                    sub_category_id: sub_category_id,
                },
                success: function(response) {
                    var category = $('#category');
                    category.empty();
                    category.append('<option value="">Select Category</option>');
                    $.each(response, function(index, option) {
                        category.append('<option value="' + option.id + '">' +
                            option.name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    console.log(xhr, status, error);
                }
            });
        })
    </script>
@endsection
