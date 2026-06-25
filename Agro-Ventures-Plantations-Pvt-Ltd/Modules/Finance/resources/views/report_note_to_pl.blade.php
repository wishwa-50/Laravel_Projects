@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.nottopandl')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.nottopandl')
        @endslot
    @endcomponent
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.nottopandl')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="filterForm">
                        <div class="row">
                            {{-- <div class="col-md-2 mt-3">
                                <div class="form-group">
                                    <select name="branch" id="branch" class="form-control js-select2">
                                        <option value="">ALL Branch</option>
                                        @foreach ($branches as $key => $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}
                            {{-- <div class="col-md-2 mt-3">
                                <div class="form-group">
                                    <select name="main_category" id="main_category" class="form-control js-select2">
                                        <option value="">ALL Main Category</option>
                                        @foreach ($main_categories as $key => $main_category)
                                            <option value="{{ $main_category->id }}">{{ $main_category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}
                            {{-- <div class="col-md-2 mt-3">
                                <div class="form-group">
                                    <select name="sub_category" id="sub_category" class="form-control js-select2">
                                        <option value="">ALL Sub Category</option>
                                        @foreach ($sub_categories as $key => $sub_category)
                                            <option value="{{ $sub_category->id }}">{{ $sub_category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}
                            {{-- <div class="col-md-2 mt-3">
                                <div class="form-group">
                                    <select name="category" id="category" class="form-control js-select2">
                                        <option value="">ALL Category</option>
                                        @foreach ($categories as $key => $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}
                            {{-- <div class="col-md-2 mt-3">
                                <div class="form-group">
                                    <select name="gl_id" id="gl_id" class="form-control js-select2">
                                        <option value="">ALL GL Account</option>
                                        @foreach ($gls as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div> --}}
                            <div class="col-md-2 mt-3">
                                <div class="form-group">

                                    <input type="text" class="form-control flatpickr-input joiningDate"
                                        data-provider="flatpickr" data-alt-input="true" name="date_from" id="date_from"
                                        placeholder="Date From">
                                </div>
                            </div>
                            <div class="col-md-2 mt-3">
                                <div class="form-group">

                                    <input type="text" class="form-control flatpickr-input joiningDate"
                                        data-provider="flatpickr" data-alt-input="true" name="date_to" id="date_to"
                                        placeholder="Date To">
                                </div>
                            </div>
                            <div class="col-md-2 mt-3">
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
                                        {{-- <th class="text-center" scope="col" rowspan="2">Main category</th> --}}
                                        {{-- <th class="text-center" scope="col" rowspan="2">Sub Category</th> --}}
                                        {{-- <th class="text-center" scope="col" rowspan="2">Category</th> --}}
                                        <th class="text-center" scope="col" rowspan="2">GL Code</th>
                                        <th class="text-center" scope="col" rowspan="2">GL Account</th>
                                        <th class="text-center" scope="col" rowspan="2">Note</th>
                                        <th class="text-center" scope="col" colspan="2">Cumulative From Date</th>
                                        <th class="text-center" scope="col" colspan="2">Cumulative To Date</th>
                                    </tr>
                                    <tr>
                                        <th class="text-center" scope="col">Debit</th>
                                        <th class="text-center" scope="col">Credit</th>
                                        <th class="text-center" scope="col">Debit</th>
                                        <th class="text-center" scope="col">Credit</th>
                                    </tr>
                                </thead>
                                <tbody>
                                </tbody>
                                <tfoot>
                                    <tr>
                                        <th colspan="3" style="text-align:right">Page Total:</th>
                                        <th id="page_from_debit_total"></th>
                                        <th id="page_from_credit_total"></th>
                                        <th id="page_to_debit_total"></th>
                                        <th id="page_to_credit_total"></th>
                                    </tr>
                                    <tr>
                                        <th colspan="3" style="text-align:right">Grand Total:</th>
                                        <th id="grand_from_debit_total"></th>
                                        <th id="grand_from_credit_total"></th>
                                        <th id="grand_to_debit_total"></th>
                                        <th id="grand_to_credit_total"></th>
                                    </tr>
                                </tfoot>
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
            $('#main_category').on("change", function() {
                var id = $(this).val();

                $.ajax({
                    url: '/finance/sub_category/getSubCategoryByMainCategory/' + id,
                    method: 'get',
                    dataType: 'json',
                    success: function(result) {
                        console.log(result);
                        $('#sub_category').empty();
                        $("#sub_category ").append($("<option />").val("").text(
                            "@lang('translation.choose')"));
                        $.each(result, function(key, val) {
                            $("#sub_category").append($("<option />").val(val.id).text(
                                val.name));
                        });
                        getGlAccountsfoMainCategory(id);
                    },
                    error: function(result) {
                        console.log('error', result);
                    }
                });
            });

            $('#sub_category').on("change", function(e) {
                e.preventDefault();
                var id = $(this).val();
                $.ajax({
                    url: '/finance/category/getCategoryBySubCategory/' + id,
                    method: 'GET',
                    dataType: 'json',
                    success: function(result) {
                        console.log(result);
                        $('#category').empty();
                        $("#category ").append($("<option />").val("").text(
                            "@lang('translation.choose')"));
                        $.each(result, function(key, val) {
                            $("#category").append($("<option />").val(val.id).text(val.name));
                        });
                        getGlAccountsfoSubCategory(id);
                    },
                    error: function(result) {
                        console.log('error', result);
                    }
                });
            });

            $('#category').on("change", function(e) {
                e.preventDefault();
                var id = $(this).val();
                $.ajax({
                    type: 'POST',
                    url: "{{ route('finance.chart_of_account.get_gl_accounts') }}",
                    data: {
                        category_id: id,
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

            function getGlAccountsfoMainCategory(id) {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('finance.chart_of_account.get_gl_accounts_by_main_category') }}",
                    data: {
                        main_category_id: id,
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
            }

            function getGlAccountsfoSubCategory(id) {
                $.ajax({
                    type: 'POST',
                    url: "{{ route('finance.chart_of_account.get_gl_accounts_by_sub_category') }}",
                    data: {
                        sub_category_id: id,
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
            }

            $("#search").on("click", function() {
                var date_from = $('#date_from').val();
                var date_to = $('#date_to').val();
                if (!date_from || !date_to) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Date',
                        text: "Please select date.",
                    });
                } else if (date_from && !date_to) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Missing Date',
                        text: "Please select date to.",
                    });
                } else if (date_from && date_to && date_from > date_to) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid Date Range',
                        text: "Please select a valid date range.",
                    });
                } else {
                    drawTable();
                }
            });
        });

        function drawTable() {
            $.fn.dataTable.ext.order['sum'] = function(settings, data, dataIndex) {
                var api = this.api();
                return api
                    .column(dataIndex, {
                        page: 'current'
                    })
                    .data()
                    .reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
            };

            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print',
                    {
                        text: 'All CSV',
                        action: function(e, dt, node, config) {
                            var formFilters = $('#filterForm').serialize();

                            window.location = "{{ route('finance.report_note_to_pl.exportCsvAll') }}?" +
                                formFilters;
                        }
                    }
                ],
                destroy: true,
                processing: true,
                serverSide: true,
                ajax: {
                    url: "{{ route('finance.report_note_to_pl.index') }}",
                    data: function(d) {
                        d.date_from = $('#date_from').val();
                        d.date_to = $('#date_to').val();
                    }
                },
                columns: [
                    // {
                    //     data: 'main_category',
                    //     name: 'main_category'
                    // },
                    // {
                    //     data: 'sub_category',
                    //     name: 'sub_category'
                    // },
                    // {
                    //     data: 'category',
                    //     name: 'category'
                    // },
                    {
                        data: 'gl_code',
                        name: 'gl_code'
                    },
                    {
                        data: 'gl_name',
                        name: 'gl_name'
                    },
                    {
                        data: 'note',
                        name: 'note'
                    },
                    {
                        data: 'from_debit',
                        name: 'from_debit'
                    },
                    {
                        data: 'from_credit',
                        name: 'from_credit'
                    },
                    {
                        data: 'to_debit',
                        name: 'to_debit'
                    },
                    {
                        data: 'to_credit',
                        name: 'to_credit'
                    }
                ],
                footerCallback: function(row, data, start, end, display) {
                    var api = this.api();

                    var fromDebitPageTotal = api.column(5).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
                    var fromCreditPageTotal = api.column(6).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
                    var toDebitPageTotal = api.column(7).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
                    var toCreditPageTotal = api.column(8).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);

                    $('#page_from_debit_total').html(fromDebitPageTotal.toFixed(2));
                    $('#page_from_credit_total').html(fromCreditPageTotal.toFixed(2));
                    $('#page_to_debit_total').html(toDebitPageTotal.toFixed(2));
                    $('#page_to_credit_total').html(toCreditPageTotal.toFixed(2));

                    var fromDebitGrandTotal = api.column(5, {
                        page: 'all'
                    }).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
                    var fromCreditGrandTotal = api.column(6, {
                        page: 'all'
                    }).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
                    var toDebitGrandTotal = api.column(7, {
                        page: 'all'
                    }).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);
                    var toCreditGrandTotal = api.column(8, {
                        page: 'all'
                    }).data().reduce(function(a, b) {
                        return a + parseFloat(b) || 0;
                    }, 0);

                    $('#grand_from_debit_total').html(fromDebitGrandTotal.toFixed(2));
                    $('#grand_from_credit_total').html(fromCreditGrandTotal.toFixed(2));
                    $('#grand_to_debit_total').html(toDebitGrandTotal.toFixed(2));
                    $('#grand_to_credit_total').html(toCreditGrandTotal.toFixed(2));
                }
            });
        }
    </script>
@endsection
