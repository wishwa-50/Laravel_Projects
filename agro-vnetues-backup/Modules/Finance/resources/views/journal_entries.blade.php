@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.journalentries')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.journalentries')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Journal Entries</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.journal_entries.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Reference No</label>
                                    <input type="text" value="{{ 'JET-' . str_pad($ref_no, 5, '0', STR_PAD_LEFT) }}"
                                        id="ref_no" class="form-control" readonly>
                                    <input type="hidden" name="ref_no" value="{{ $ref_no }}">
                                </div>
                            </div>
                            <div class="col-md-2">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Date</label>
                                    <input type="text" class="form-control flatpickr-input" data-provider="flatpickr"
                                        data-alt-input="true" name="date" id="date" placeholder="Date">
                                </div>
                            </div>
                            <div class="col-md-7">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Description<span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="description" name="description">
                                </div>
                            </div>
                        </div>
                        <div id="header-row">
                            <div class="row header-row mb-3">
                                @if (Auth::user()->hasRole('super_admin'))
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="-name" class="col-form-label">Branch <span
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
                                        <label for="-name" class="col-form-label">GL Account <span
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
                                        <label for="-name" class="col-form-label">Debit Amount <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="debit_amount_0"
                                            name="debit_amount[]">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="-name" class="col-form-label">Credit Amount <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="credit_amount_0"
                                            name="credit_amount[]">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="-name" class="col-form-label">Remarks</label>
                                        <input type="text" class="form-control" id="remarks_0" name="remarks[]">
                                    </div>
                                </div>

                            </div>
                        </div>
                        <hr>
                        <div id="rows-container">
                            <div class="row form-row mb-3">
                                @if (Auth::user()->hasRole('super_admin'))
                                    <div class="col-md-2">
                                        <div class="form-group">
                                            <label for="-name" class="col-form-label">Branch <span
                                                    class="text-danger">*</span></label>
                                            <select name="branch_id[]" id="branch_id_1" class="form-control">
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
                                        <label for="-name" class="col-form-label">GL Account <span
                                                class="text-danger">*</span></label>
                                        <select name="gl_id[]" id="gl_id_1" class="form-control">
                                            <option value="">Choose</option>
                                            @foreach ($gls as $key => $gl)
                                                <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="-name" class="col-form-label">Debit Amount <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="debit_amount_1"
                                            name="debit_amount[]">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label for="-name" class="col-form-label">Credit Amount <span
                                                class="text-danger">*</span></label>
                                        <input type="text" class="form-control" id="credit_amount_1"
                                            name="credit_amount[]">
                                    </div>
                                </div>

                                <div class="col-md-3">
                                    <div class="form-group">
                                        <label for="-name" class="col-form-label">Remarks</label>
                                        <input type="text" class="form-control" id="remarks_1" name="remarks[]">
                                    </div>
                                </div>
                                <div class="col-md-1 plus-btn-div my-2">
                                    <div class="form-group">
                                        <label for="" class="col-form-label"> </label>
                                        <button type="button" class="btn btn-success btn-sm add-row-new">+</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.journalentries')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-journal_entries-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Journal Entries
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Reference No</th>
                                <th scope="col">Description</th>
                                <th scope="col">Total Amount</th>
                                <th scope="col">Created By</th>
                                <th scope="col">Created Date</th>
                                <th scope="col">Approved/Reject By</th>
                                <th scope="col">Approved/Reject At</th>
                                <th scope="col">Comments</th>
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
            flatpickr("#date", {
                altInput: true,
                maxDate: "today",
            });

            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.journal_entries.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'ref_no',
                        name: 'ref_no'
                    },
                    {
                        data: 'description',
                        name: 'description'
                    },
                    {
                        data: 'total_amount',
                        name: 'total_amount'
                    },
                    {
                        data: 'created_by',
                        name: 'created_by'
                    },
                    {
                        data: 'created_date',
                        name: 'created_date'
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
                        data: 'reason',
                        name: 'reason'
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
            $('#submitForm').attr('action', '{{ route('finance.journal_entries.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('.plus-btn-div').hide();
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', true);
                });
                var datePart = data.created_date.split(' ')[0]
                console.log(datePart);
                var refNo = 'JET-' + ('00000' + data.ref_no).slice(-5);
                $('#ref_no').val(refNo);
                var flatpickrInstance = flatpickr("#date", {
                    dateFormat: "Y-m-d",
                    altInput: true,
                    altFormat: "F j, Y",
                });
                flatpickrInstance.setDate(datePart)
                $('#description').val(data.description);
                // Generate rows for the number of entries
                var entryCount = data.journal_entry_detail.length;
                cloneRowNew(entryCount);

                $.each(data.journal_entry_detail, function(index, entry) {
                    $('#branch_id_' + index).val(entry.branch_id).trigger('change');
                    $('#gl_id_' + index).val(entry.gl_id).trigger('change');
                    $('#credit_amount_' + index).val(entry.credit_amount);
                    $('#debit_amount_' + index).val(entry.debit_amount);
                    $('#remarks_' + index).val(entry.remarks);
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
        $(document).on('click', '.btn-edit', function() {
            try {
                $('.modal-footer').show();
                $('.plus-btn-div').show();
                var data = $(this).data('data');
                // Set the method to 'PUT' and include the method override input
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('finance.journal_entries.update', '') }}/' + data.id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                var datePart = data.created_date.split(' ')[0]
                console.log(datePart);
                var refNo = 'JET-' + ('00000' + data.ref_no).slice(-5);
                $('#ref_no').val(refNo);
                var flatpickrInstance = flatpickr("#date", {
                    dateFormat: "Y-m-d",
                    altInput: true,
                    altFormat: "F j, Y",
                    maxDate: 'today',
                });
                flatpickrInstance.setDate(datePart)
                $('#description').val(data.description);
                // Generate rows for the number of entries
                var entryCount = data.journal_entry_detail.length;
                cloneRowNew(entryCount);

                $.each(data.journal_entry_detail, function(index, entry) {
                    $('#branch_id_' + index).val(entry.branch_id).trigger('change');
                    $('#gl_id_' + index).val(entry.gl_id).trigger('change');
                    $('#credit_amount_' + index).val(entry.credit_amount);
                    $('#debit_amount_' + index).val(entry.debit_amount);
                    $('#remarks_' + index).val(entry.remarks);
                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
    </script>
@endsection
