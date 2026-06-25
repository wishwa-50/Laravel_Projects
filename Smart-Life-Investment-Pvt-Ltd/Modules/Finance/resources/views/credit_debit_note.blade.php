@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.creditdebitnote')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.creditdebitnote')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Credit Debit Note</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.credit_debit_note.store') }}">
                        @csrf
                        <div id="rows-container">
                            <div class="row form-row mb-3">
                                @if (Auth::user()->hasRole('super_admin'))
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="branch_id_0" class="col-form-label">Branch <span
                                                    class="text-danger">*</span></label>
                                            <select name="branch_id[]" id="branch_id_0" class="form-control">
                                                <option value="">Choose</option>
                                                @foreach ($branches as $key => $branch)
                                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                @endif
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="type_0" class="col-form-label">Type <span
                                                class="text-danger">*</span></label>
                                        <select name="type[]" id="type_0" class="form-control">
                                            <option value="">Choose</option>
                                            <option value="CR">CR</option>
                                            <option value="DR">DR</option>

                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="gl_id_0" class="col-form-label">GL Account <span
                                                class="text-danger">*</span></label>
                                        <select name="gl_id[]" id="gl_id_0" class="form-control">
                                            <option value="">Choose</option>
                                            @foreach ($gls as $key => $gl)
                                                <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="amount_0" class="col-form-label">Amount <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="amount_0" name="amount[]">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="remarks_0" class="col-form-label">Remarks</label>
                                        <input type="text" class="form-control" id="remarks_0" name="remarks[]">
                                    </div>
                                </div>
                                <div class="col-md-1 plus-btn-div my-2">
                                    <div class="form-group">
                                        <label for="" class="col-form-label"> </label>
                                        <button type="button" class="btn btn-success btn-sm add-row">+</button>
                                        <button type="button" class="btn btn-danger btn-sm remove-row">-</button>
                                    </div>
                                </div>

                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary" id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.creditdebitnote')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-credit_debit_note-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Credit Debit Note
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Reference No</th>
                                <th scope="col">Approved/Reject By</th>
                                <th scope="col">Approved/Reject At</th>
                                <th scope="col">Status</th>
                                <th scope="col" style="width: 250px;">Action</th>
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
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.credit_debit_note.index') }}",
                columns: [{
                        data: 'id',
                        name: 'id'
                    },
                    {
                        data: 'ref_no',
                        name: 'ref_no'
                    },
                    {
                        data: 'approved_by',
                        name: 'approved_by'
                    },
                    {
                        data: 'approved_date',
                        name: 'approved_date'
                    },
                    {
                        data: 'status',
                        name: 'status',
                        orderable: false,
                        searchable: false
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
            $('.plus-btn-div').show();
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.credit_debit_note.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('.plus-btn-div').hide();

                $('#rows-container .form-row').not(':first').remove();

                if (data.credit_debit_note_detail.length > 0) {
                    $('#branch_id_0').val(data.credit_debit_note_detail[0].branch_id).trigger('change');
                    $('#type_0').val(data.credit_debit_note_detail[0].type).trigger('change');
                    $('#gl_id_0').val(data.credit_debit_note_detail[0].gl_id).trigger('change');
                    $('#amount_0').val(data.credit_debit_note_detail[0].amount);
                    $('#remarks_0').val(data.credit_debit_note_detail[0].remarks);
                }

                $.each(data.credit_debit_note_detail, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#branch_id_' + index).val(entry.branch_id).trigger('change');
                        $('#type_' + index).val(entry.type).trigger('change');
                        $('#gl_id_' + index).val(entry.gl_id).trigger('change');
                        $('#amount_' + index).val(entry.amount);
                        $('#remarks_' + index).val(entry.remarks);
                    }
                });

                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', true);
                });

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-edit', function() {
            try {
                $('.modal-footer').show();
                var data = $(this).data('data');
                $('.plus-btn-div').show();
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.credit_debit_note.update', '') }}/' + data.id);

                $('#rows-container .form-row').not(':first').remove();

                if (data.credit_debit_note_detail.length > 0) {
                    $('#branch_id_0').val(data.credit_debit_note_detail[0].branch_id).trigger('change');
                    $('#type_0').val(data.credit_debit_note_detail[0].type).trigger('change');
                    $('#gl_id_0').val(data.credit_debit_note_detail[0].gl_id).trigger('change');
                    $('#amount_0').val(data.credit_debit_note_detail[0].amount);
                    $('#remarks_0').val(data.credit_debit_note_detail[0].remarks);
                }

                $.each(data.credit_debit_note_detail, function(index, entry) {
                    if (index > 0) {
                        cloneARow(index);
                        $('#branch_id_' + index).val(entry.branch_id).trigger('change');
                        $('#type_' + index).val(entry.type).trigger('change');
                        $('#gl_id_' + index).val(entry.gl_id).trigger('change');
                        $('#amount_' + index).val(entry.amount);
                        $('#remarks_' + index).val(entry.remarks);
                    }
                });

                $('#rows-container .form-row').find('.js-select2').select2();

                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/credit_debit_note/approve', id);
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/credit_debit_note/reject', id);
        });
    </script>
@endsection
