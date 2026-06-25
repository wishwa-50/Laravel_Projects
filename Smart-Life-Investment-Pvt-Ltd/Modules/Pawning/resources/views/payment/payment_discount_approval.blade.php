@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.pawning')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Payments
        @endslot
        @slot('title')
        Payments Discount Approvel
        @endslot
    @endcomponent
   <!-- Varying modal content -->
   <div class="modal fade" data-bs-backdrop="static" id="loanApproveModal" tabindex="-1" aria-labelledby="loanApproveModalLabel"
   aria-hidden="true">
   <div class="modal-dialog modal-md">
       <div class="modal-content">
           <div class="modal-header">
               <h5 class="modal-title" id="loanApproveModalLabel">Payments Discount Approvel</h5>
               <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
           </div>
           <div class="modal-body">
               <form id="submitForm" method="POST" action="">
                   @csrf
                   <input type="hidden" name="id" id="transaction_id">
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
               <button type="button" class="btn btn-primary" onclick="submitForm()">Save</button>
           </div>
       </div>
   </div>
 </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Payments</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <th scope="col">Receipt No</th>
                            <th scope="col">Loan Code</th>
                            <th scope="col">Customer Code</th>
                            <th scope="col">Customer Name</th>
                            <th scope="col">Type</th>
                            <th scope="col">Date Time</th>
                            <th scope="col">Cancel Reason</th>
                            <th scope="col">Capital</th>
                            <th scope="col">Interest</th>
                            <th scope="col">OD</th>
                            <th scope="col">Total</th>
                            <th scope="col">Action</th>
                        </thead>
                        <tbody>
                            <tbody>
                                <tr class="odd"><td class="sorting_1">9</td><td>L/PW/UH/000004</td><td>C/PW/UH/000001</td><td>V Wickramasinghe</td><td>MI</td><td>2024-01-28T09:11:13.000000Z</td><td>Discount</td><td>0</td><td>316.67</td><td>0</td><td>316.67</td><td> <button data-bs-toggle="modal" data-bs-target="#loanApproveModal" class="btn btn-success btn-sm btn-approve my-1" data-id="9">Approve</button> </td></tr></tbody>
                        </tbody>
                    </table>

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
        <script src="{{ URL::asset('build/js/app.js') }}"></script>
        <script type="text/javascript">
            $(function() {

            });
            $(document).on('click', '.btn-approve', function() {
                try {
                    var data = $(this).data('id');
                    $('#transaction_id').val(data);
                } catch (error) {
                    console.error('Error parsing JSON:', error);
                }
            });
        </script>
    @endsection
