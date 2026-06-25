@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
Cheque Re-Active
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
Cheque Re-Active
@endslot
@endcomponent
<div class="modal fade" data-bs-backdrop="static" id="ChequeApprovedModal" tabindex="-1" aria-labelledby="ChequeApprovedModalLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="ChequeApprovedModalLabel">Cheque Re-Active</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitFormReject" method="POST"
                    action="{{ route('admin.cheque_reactive.store') }}">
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

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                <button type="button" class="btn btn-primary" id="submitFormBtnReject">Save</button>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-lg-12">
        <div class="card table-responsive">
            <div class="card-header align-items-center d-flex">
                <h4 class="card-title mb-0 flex-grow-1">Cheque Re-Active</h4>
            </div><!-- end card header -->
            <div class="card-body">
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light" >
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Bank</th>
                            <th scope="col">Bank Branch</th>
                            <th scope="col">Account No.</th>
                            <th scope="col">Cheque No.</th>
                            <th scope="col">Status </th>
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
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
{{-- yajra dataTables --}}
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script type="text/javascript">
    $(function () {
                    var table = $('.data-table').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: "{{ route('admin.cheque_reactive.index')}}",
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
                            {
                                data: 'status',
                                name: 'status'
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

                $(document).on('click', '.btn-approved', function() {
                try {
                    var data = $(this).data('id');
                    $('#cheque_id').val(data);
                } catch (error) {
                    console.error('Error parsing JSON:', error);
                }
            });

</script>
@endsection
