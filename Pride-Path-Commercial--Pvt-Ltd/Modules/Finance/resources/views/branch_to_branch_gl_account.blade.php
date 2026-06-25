@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.branchtobranchglaccount')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.branchtobranchglaccount')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Assign Branch to Branch GL Account</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.branch_to_branch_gl_account.store') }}">
                        @csrf
                        <div class="row mb-3">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">From Branch :</label>
                                    <select name="from_branch_id" id="from_branch_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($branches as $key => $branch)
                                            <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-striped table-bordered w-100" id="branch-table">
                                    <thead>
                                        <tr>
                                            <th scope="col">#</th>
                                            <th scope="col">To Branch</th>
                                            <th scope="col">GL Account</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    </tbody>
                                </table>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.branchtobranchglaccount')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-branch_to_branch_gl_account-create')
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                            data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Assign Branch to Branch GL Account
                        </button>
                    </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">From Branch</th>
                                <th scope="col">To Branch</th>
                                <th scope="col">GL Account</th>
                                <th scope="col">Created By</th>
                                {{-- <th scope="col" style="width: 250px;">Action</th> --}}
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
    <script type="text/javascript">
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.branch_to_branch_gl_account.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'from_branch',
                        name: 'from_branch'
                    },
                    {
                        data: 'to_branch',
                        name: 'to_branch'
                    },
                    {
                        data: 'gl_account',
                        name: 'gl_account'
                    },
                    {
                        data: 'created_by',
                        name: 'created_by'
                    },
                    // {
                    //     data: 'action',
                    //     name: 'action',
                    //     orderable: false,
                    //     searchable: false
                    // },
                ],

            });
        });

        $(document).on('click', '.add-new', function(e) {
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.branch_to_branch_gl_account.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', true);
                });
                $('#name').val(data.name);
                $('#type').val(data.type).trigger('change');
                $('#address').val(data.address);
                $('#gl_id').val(data.gl_id).trigger('change');
                $('#contact_no').val(data.contact_no);
                $('#e_mail').val(data.e_mail);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        $(document).on('click', '.btn-edit', function() {
            try {
                $('.modal-footer').show();
                var data = $(this).data('data');
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.branch_to_branch_gl_account.update', '') }}/' + data.id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                $('#name').val(data.name);
                $('#type').val(data.type).trigger('change');
                $('#address').val(data.address);
                $('#gl_id').val(data.gl_id).trigger('change');
                $('#contact_no').val(data.contact_no);
                $('#e_mail').val(data.e_mail);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        let gls = {!! json_encode($gls) !!};
        
        $('#from_branch_id').on('change', function(e) {
            let rowCounter = 0;
            e.preventDefault();
            let id = $(this).val();
            $.ajax({
                url: '/admin/common/branches/getOtherBranchesNotInBranchWiseGlAccount/' + id,
                method: 'GET',
                dataType: 'json',
                success: function(result) {
                    console.log(result);
                    $('#branch-table tbody').empty();

                    $.each(result, function(key, val) {
                        rowCounter++;

                        let glOptions = '';
                        gls.forEach(function(gl) {
                            glOptions += `<option value="` + gl.id + `">` + gl.name + `</option>`;
                        });

                        let row = `
                            <tr>
                                <td>` + rowCounter + `</td>
                                <td>` + val.name + `
                                    <input type="hidden" class="form-control" id="to_branch_id_` + rowCounter + `" name="to_branch_id[]" value="` + val.id + `">
                                </td>
                                <td>
                                    <select name="gl_id[]" id="gl_id_` + rowCounter + `" class="form-control js-select2">
                                        <option value="">Choose</option>` + glOptions + `
                                    </select>
                                    <span class="text-danger" id="gl_error_` + rowCounter + `"></span>
                                </td>
                            </tr>`;

                        $('#branch-table tbody').append(row);
                    });
                    $('.js-select2').select2();
                },
                error: function(err) {
                    console.log('error', err);
                }
            });
        });

        $(document).ready(function() {
            @foreach ($errors->get('gl_id.*') as $key => $errorMessages)
                var fieldIndex = "{{ $key }}".split('.')[1];
                
                $('#gl_error_' + fieldIndex).text("{{ $errorMessages[0] }}");
            @endforeach
        });
    </script>
@endsection
