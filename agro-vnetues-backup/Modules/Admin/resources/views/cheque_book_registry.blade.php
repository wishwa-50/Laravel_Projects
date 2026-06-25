@extends('layouts.master')
@section('title')
    Cheque Book Registry
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Admin
        @endslot
        @slot('li_2')
            Finance
        @endslot
        @slot('title')
            Cheque Book Registry
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade  createModel"  data-bs-backdrop="static" id="checkBookModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modalTitle">Create New Cheque Book Registry</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.cheque_book_register.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bank <span class="text-danger">*</span> :</label>
                                    <select class="form-select js-select2" id="bank_id" name="bank_id">
                                        <option value="">Choose</option>
                                        @foreach($banks as $bank)
                                            <option value="{{$bank->id}}">{{ $bank->bank_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bank Branch <span
                                            class="text-danger">*</span> :</label>
                                    <select class="form-select js-select2" id="bank_branch_id" name="bank_branch_id">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Account No. <span
                                            class="text-danger">*</span> :</label>
                                    <select class="form-select js-select2" id="account_id" name="account_id">
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Start Cheque No.<span class="text-danger">*</span>
                                        :</label>
                                    <input type="number" class="form-control" id="start_cheque_no"
                                           name="start_cheque_no" placeholder="Starting Check No">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">No. of Cheques<span
                                            class="text-danger">*</span> :</label>
                                    <select class="form-select js-select2" id="no_of_cheques" name="no_of_cheques">
                                        <option value="">Choose</option>
                                        <option value="10">10</option>
                                        <option value="25">25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer mt-4">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" data-bs-backdrop="static" id="ChequeCancelModal" tabindex="-1"
         aria-labelledby="ChequeCancelModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="ChequeCancelModalLabel">Cheque Cancel</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitFormReject" method="POST"
                          action="{{ route('admin.cheque_book_register.cheque_cancel') }}">
                        @csrf
                        <input type="hidden" name="id" id="cheque_id">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Comment:</label>
                                    <textarea class="form-control" id="comment" name="comment"></textarea>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="modal-footer mt-4">
                    <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                    <button type="button" class="btn btn-primary" id="submitFormBtnReject">Cheque Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <!--end row-->
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Cheque Book Registry</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('admin-finance-cheque_book_register-create')
                    <div class="hstack gap-2 mb-4 flex-wrap">
                        <button type="button" class="btn btn-primary add-new" id="addButton">Add New Cheque Book Registry</button>
                    </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Bank</th>
                            <th scope="col">Bank Branch</th>
                            <th scope="col">Account No.</th>
                            <th scope="col">Cheque No.</th>
                            <th scope="col">Created At</th>
                            <th scope="col">Updated At</th>
                            <th scope="col" style="width: 250px;">Action</th>
                        </tr>
                        </thead>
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
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('admin.cheque_book_register.index')}}",
                columns: [{
                    data: 'id',
                    name: 'id'
                },
                    {
                        data: 'bank.bank_name',
                        name: 'bank.bank_name'
                    },
                    {
                        data: 'bank_branch.bank_branch_name',
                        name: 'bank_branch.bank_branch_name'
                    },
                    {
                        data: 'account.account_no',
                        name: 'account.account_no'
                    },
                    {
                        data: 'cheque_no',
                        name: 'cheque_no'
                    },
                    {data: 'created_at', name: 'created_at',render: function(data) {return date_format(data);}},
                    {data: 'updated_at', name: 'updated_at',render: function(data) {return date_format(data);}},
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false,
                        searchable: false
                    },
                ],

            });
        });

        $('#bank_id').change(function (e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                url: '/admin/bank_accounts/getBankBranchesByBank/' + id,
                method: 'get',
                dataType: 'json',
                success: function (result) {
                    $('#bank_branch_id').empty();
                    $('#account_id').empty();
                    $("#bank_branch_id ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result.bank_branches, function (key, bank_branch) {
                        $("#bank_branch_id").append($("<option />").val(bank_branch.id).text(bank_branch.bank_branch_name));
                    });
                },
                error: function (result) {
                    console.log('error', result);
                }
            });
        });

        $('#bank_branch_id').change(function (e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                url: '/admin/bank_accounts/getBankBranchCodeByBankBranch/' + id,
                method: 'get',
                dataType: 'json',
                success: function (result) {
                    $('#account_id').empty();
                    $("#account_id ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result.accounts, function (key, acc) {
                        $("#account_id").append($("<option />").val(acc.id).text(acc.account_no));
                    });
                },
                error: function (result) {
                    console.log('error', result);
                }
            });
        });

        $('#account_id').change(function (e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                url: '{{ route('admin.get_start_cheque_no') }}',
                method: 'get',
                dataType: 'json',
                data: { accNo: id },
                success: function (result) {
                    $('#start_cheque_no').val(++result);
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.log('AJAX error: ' + textStatus + ' : ' + errorThrown);
                }
            });
        });

        $(document).on('click', '#addButton', function () {
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('#modalTitle').text('Create New Cheque Book Registry');
            $('#checkBookModal').modal('show');
        });

        $(document).on('click', '.btn-show', function () {
            try {
                var data = $(this).data('data');
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#modalTitle').text('Show Cheque Book Registry');
                $('.modal-footer').hide();
                $('#bank_id').val(data.bank.id).trigger('change');
                setTimeout(function () {
                    $('#bank_branch_id').val(data.bank_branch.id).trigger('change');
                }, 500)
                setTimeout(function () {
                    $('#account_id').val(data.account_id).trigger('change');
                }, 1000)
                $('#no_of_cheques').val(data.no_of_cheques).trigger('change');
                $('#start_cheque_no').val(data.cheque_no);
                $('#checkBookModal').modal('show');
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-cancel', function () {
            $('#ChequeCancelModal').modal('show');
            try {
                var data = $(this).data('id');
                $('#cheque_id').val(data);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
    </script>
@endsection
