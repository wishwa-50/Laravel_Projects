@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.chartofaccounts')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.chartofaccounts')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal custom-modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
        aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Chart of Accounts</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.chart_of_account.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Main Category Name <span
                                            class="text-danger">*</span></label>
                                    <select name="main_category" id="main_category" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($main_categorys as $key => $main_category)
                                            <option value="{{ $main_category->id }}">{{ $main_category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Sub Category Name <span
                                            class="text-danger">*</span></label>
                                    <select name="sub_category" id="sub_category" class="form-control js-select2">
                                        <option value="">Choose</option>

                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Category Name <span
                                            class="text-danger">*</span></label>
                                    <select name="category" id="category" class="form-control js-select2">
                                        <option value="">Choose</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Account Code <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="account_code" name="account_code"
                                        maxlength="12" readonly>
                                    <input type="text" class="form-control" id="show_account_code" style="display: none">
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Account Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="account_name" name="account_name"
                                        maxlength="150">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Cash / Bank <span
                                            class="text-danger">*</span></label>

                                    <select name="cash_bank" id="cash_bank" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="1">Cash / Bank</option>
                                        <option value="0">N/A</option>

                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Show to Branch<span
                                            class="text-danger">*</span></label>
                                    <input type="checkbox" id="show_to_branch" name="show_to_branch">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.chartofaccounts')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-chart_of_account-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Chart of Accounts
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Main Category Name</th>
                                <th scope="col">Sub Category Name</th>
                                <th scope="col">Category Name</th>
                                <th scope="col">Account Code</th>
                                <th scope="col">Account Name</th>
                                <th scope="col">Cash / Bank</th>
                                <th scope="col" style="width: 200px;">Action</th>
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
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $('#show_to_branch').change(function(e) {
            if ($(this).is(':checked')) {
                $(this).val(1);
            } else
                $(this).val(0);
        });
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.chart_of_account.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'main_category',
                        name: 'main_category.name',
                        orderable: false
                    },
                    {
                        data: 'sub_category',
                        name: 'sub_category.name',
                        orderable: false
                    },
                    {
                        data: 'category',
                        name: 'category.name',
                        orderable: false
                    },
                    {
                        data: 'gl_code',
                        name: 'gl_code'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    }, {
                        data: 'is_cash_bank',
                        name: 'is_cash_bank',
                        render: function(data, type, row) {
                            return data == 1 ? 'Cash / Bank' : 'N/A';
                        }
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],

            });
        });

        $(document).on('click', '.add-new', function(e) {
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.chart_of_account.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('#main_category').select2('destroy');
                $('#main_category').val(data.main_category.id).select2();
                // $('#main_category').val(data.main_category.id).trigger('change');
                var id = data.main_category.id;

                $.ajax({
                    url: '/finance/sub_category/getSubCategoryByMainCategory/' + id,
                    method: 'get',
                    dataType: 'json',
                    success: function(result) {
                        console.log(result);
                        $('#sub_category').empty();
                        $("#sub_category ").append($("<option />").val("").text("@lang('translation.choose')"));
                        $.each(result, function(key, val) {
                            $("#sub_category").append($("<option />").val(val.id).text(val
                                .name));
                        });
                        $('#sub_category').val(data.sub_category_id).trigger('change');
                        $.ajax({
                            url: '/finance/category/getCategoryBySubCategory/' + data
                                .sub_category_id,
                            method: 'get',
                            dataType: 'json',
                            success: function(result) {
                                console.log(result);
                                $('#category').empty();
                                $("#category ").append($("<option />").val("").text(
                                    "@lang('translation.choose')"));
                                $.each(result, function(key, val) {
                                    $("#category").append($("<option />").val(val
                                        .id).text(val
                                        .name));
                                });
                                $('#category').val(data.category_id).trigger('change');
                            },
                            error: function(result) {
                                console.log('error', result);
                            }
                        });
                    },
                    error: function(result) {
                        console.log('error', result);
                    }
                });

                $('#account_code').hide();
                $('#show_account_code').show();
                $('#show_account_code').val(data.gl_code);
                $('#account_name').val(data.name);
                $('#cash_bank').val(data.is_cash_bank).trigger('change');
                if (data.show_to_branch) {
                    $('#show_to_branch').prop('checked', true);
                }
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        $(document).on('click', '.btn-edit', function() {
            try {
                $('.modal-footer').show();
                var data = $(this).data('data');
                console.log('data', data);
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.chart_of_account.update', '') }}/' + data.id);
                $('#main_category').val(data.main_category.id).select2();
                $.ajax({
                    url: '/finance/sub_category/getSubCategoryByMainCategory/' + data.main_category.id,
                    method: 'get',
                    dataType: 'json',
                    success: function(result) {
                        console.log(result);
                        $('#sub_category').empty();
                        $("#sub_category ").append($("<option />").val("").text("@lang('translation.choose')"));
                        $.each(result, function(key, val) {
                            $("#sub_category").append($("<option />").val(val.id).text(val
                                .name));
                        });
                        $('#sub_category').val(data.sub_category_id).select2();
                        $.ajax({
                            url: '/finance/category/getCategoryBySubCategory/' + data.sub_category_id,
                            method: 'get',
                            dataType: 'json',
                            success: function(result) {
                                console.log(result);
                                $('#category').empty();
                                $("#category ").append($("<option />").val("").text(
                                    "@lang('translation.choose')"));
                                $.each(result, function(key, val) {
                                    $("#category").append($("<option />").val(val
                                        .id).text(val
                                        .name));
                                });
                                $('#category').val(data.category_id).select2();
                            },
                            error: function(result) {
                                console.log('error', result);
                            }
                        });
                    },
                    error: function(result) {
                        console.log('error', result);
                    }
                });
                $('#account_code').val(data.gl_code).prop('readonly', false);
                $('#show_account_code').hide();
                $('#show_account_code').val(data.gl_code).prop('readonly', true);
                $('#account_name').val(data.name);
                $('#cash_bank').val(data.is_cash_bank).select2();
                if (data.show_to_branch) {
                    $('#show_to_branch').prop('checked', true);
                }
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $('#main_category').change(function(e) {
            e.preventDefault();
            var id = $(this).val();

            $.ajax({
                url: '/finance/sub_category/getSubCategoryByMainCategory/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#sub_category').empty();
                    $("#sub_category ").append($("<option />").val("").text("@lang('translation.choose')"));
                    $.each(result, function(key, val) {
                        $("#sub_category").append($("<option />").val(val.id).text(val.name));
                    });
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });

        $('#sub_category').change(function(e) {
            e.preventDefault();
            var id = $(this).val();

            $.ajax({
                url: '/finance/category/getCategoryBySubCategory/' + id,
                method: 'GET',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#category').empty();
                    $("#category ").append($("<option />").val("").text("@lang('translation.choose')"));
                    $.each(result, function(key, val) {
                        $("#category").append($("<option />").val(val.id).text(val.name));
                    });
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });

        $('#category').change(function(e) {
            e.preventDefault();
            var id = $(this).val();

            $.ajax({
                url: '/finance/chart_of_account/getGlCode/' + id,
                method: 'GET',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#account_code').val(result);
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });
    </script>
@endsection
