@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
@lang('translation.basic-elements')
@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Credit Debit Note
@endslot
@slot('title')
Credit Debit Note

@endslot
@endcomponent
<style>
    fieldset {
        border: 3px solid #ccc;
        margin: 10px 0;
        padding: 15px;
        border-radius: 5px;
    }
</style>
<div class="row">
     <!-- Varying modal content -->
     <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
         <div class="modal-dialog modal-lg">
             <div class="modal-content">
                 <div class="modal-header">
                     <h5 class="modal-title" id="varyingcontentModalLabel">Add Credit/Debit Note</h5>
                     <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                 </div>
                 <div class="modal-body">
                     <form id="submitForm" method="POST" action="">
                         @csrf
                         <div class="row">
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="message-text" class="col-form-label">Facility Code <span class="text-danger">*</span> :</label>
                                     <input type="text" class="form-control" name="facility_code" id="facility_code">
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="message-text" class="col-form-label">NIC <span class="text-danger">*</span>
                                         :</label>
                                     <input type="text" class="form-control" name="nic" id="nic" readonly>
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="message-text" class="col-form-label">Customer Name <span class="text-danger">*</span> :</label>
                                     <input type="text" class="form-control" name="name" id="name" readonly>
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="message-text" class="col-form-label">Facility Amount <span class="text-danger">*</span> :</label>
                                     <input type="text" class="form-control" name="facility_amount" id="facility_amount" readonly>
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="message-text" class="col-form-label">Facility Status <span class="text-danger">*</span> :</label>
                                     <input type="text" class="form-control" name="facility_status" id="facility_status" readonly>
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="message-text" class="col-form-label">Type<span class="text-danger">*</span> :</label>
                                     <select name="transaction_category" id="transaction_category" class="form-control">
                                         <option value="">Choose Type</option>
                                         <option value="credit_note">Credit Note</option>
                                         <option value="debit_note">Debit Note</option>
                                     </select>

                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="message-text" class="col-form-label"> Amount <span class="text-danger">*</span> :</label>
                                     <input type="text" class="form-control" name="amount" id="amount">
                                 </div>
                             </div>
                             <div class="col-md-6">
                                 <div class="form-group">
                                     <label for="message-text" class="col-form-label">Remark <span class="text-danger">*</span> :</label>
                                     <textarea type="text" class="form-control" name="remark" id="remark" cols="10" rows="5"></textarea>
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
             <div class="card">
                 <div class="card-header align-items-center d-flex">
                     <h4 class="card-title mb-0 flex-grow-1">Credit/Debit Note</h4>
                 </div><!-- end card header -->
                 <div class="card-body">
                     {{-- @can('cashier-micro_loan-credit_debit_note-create') --}}
                     <div class="hstack gap-2 mb-2 flex-wrap m-2">
                         <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Credit/Debit Note
                         </button>
                     </div>
                     {{-- @endcan --}}
                     <div class="row">
                         <div class="col-md-2">
                             <div class="form-group">
                                 <select name="branch_id" id="branch_id" class="form-control js-select2" data-live-search="true">
                                     <option value="">Choose Branch</option>
                                     {{-- @foreach ($branchs as $item)
                                     <option value="{{ $item->id }}">{{ $item->name }}</option>
                                     @endforeach --}}
                                 </select>
                             </div>
                         </div>
                         <div class="col-md-2">
                             <div class="form-group">
                                 <input type="text" class="form-control" id="facility_code" name="facility_code" placeholder="Facility Code">
                             </div>
                         </div>
                         <div class="col-md-2">
                             <div class="form-group">
                                 <input type="text" class="form-control" id="customer_code" name="customer_code" placeholder="Customer Code">
                             </div>
                         </div>
                         <div class="col-md-2">
                             <div class="form-group">
                                 <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly" name="dateFrom" id="from" placeholder="Date From" required>
                             </div>
                         </div>
                         <div class="col-md-2">
                             <div class="form-group">
                                 <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr" data-date-format="Y-m-d" readonly="readonly" name="dateTo" id="to" placeholder="Date To" required>
                             </div>
                         </div>
                         <div class="col-md-2">
                             <button type="button" class="btn btn-info" id="search">Search
                             </button>
                         </div>
                     </div>
                 </div>
                 <div class="card table-responsive">
                     <div class="card-body">
                         <table class="table table-striped table-bordered data-table">
                             <thead class="table-light">
                                 <tr>
                                     <th scope="col">#</th>
                                     <th scope="col">Receipt No</th>
                                     <th scope="col">Date Time</th>
                                     <th scope="col">Facility Code</th>
                                     <th scope="col">Transaction Category</th>
                                     <th scope="col">Payment Type</th>
                                     <th scope="col">Status</th>
                                     <th scope="col">Debit</th>
                                     <th scope="col">Credit</th>
                                 </tr>
                             </thead>
                             <tbody>
                             </tbody>
                             <tfoot>
                                 <th colspan="7" style="text-align:right">Total:</th>
                                 <th></th>
                                 <th></th>
                             </tfoot>
                         </table>
                     </div>
                 </div>
             </div>
         </div>
     </div>
</div>
     <!--end row-->
@endsection
@section('script')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.5.1.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.0/jquery.validate.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.11.4/js/dataTables.bootstrap5.min.js"></script>
{{-- yajra dataTables --}}
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script type="text/javascript">
    $(function() {
              var table = $('.data-table').DataTable({dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
            processing: true
            , serverSide: true
                ajax: {
                    url: "{{ route('pawning.reports.ticketCancellation') }}",
                    data: function (d) {
                        // Include custom filters in the AJAX request
                        d.nic = $('#cus_nic').val();
                        d.loan_code = $('#cus_loan_code').val();
                        d.customer_code = $('#cus_code').val();
                        d.from = $('#from').val();
                        d.to = $('#to').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'code',
                        name: 'code'
                    },
                    {
                        data: 'date',
                        name: 'date'
                    },
                    {
                        data: 'cus_code',
                        name: 'cus_code'
                    },
                    {
                        data: 'name_with_initial',
                        name: 'name_with_initial'
                    },
                    {
                        data: 'nic',
                        name: 'nic'
                    },
                    {
                        data: 'address',
                        name: 'address'
                    },
                    {
                        data: 'loan_amount',
                        name: 'loan_amount'
                    },
                    {
                        data: 'cancel_reason',
                        name: 'cancel_reason'
                    },
                    {
                        data: 'cancel_request_user_name',
                        name: 'cancel_request_user_name'
                    },
                    {
                        data: 'canceled_user_name',
                        name: 'canceled_user_name'
                    },
                    {
                        data: 'loan_status',
                        name: 'loan_status'
                    },
                ],

            });
            $("#search").on("click", function() {
                table.draw(); // Trigger DataTables redraw to apply the custom filters
            });
        });
</script>
@endsection
