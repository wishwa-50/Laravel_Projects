@extends('layouts.master')
@section('title')
Compulsory Saving Interest

@endsection
@section('content')
@component('components.breadcrumb')
@slot('li_1')
Admin
@endslot
@slot('li_2')
Loan
@endslot
@slot('title')
Compulsory Saving Interest
@endslot
@endcomponent
<!-- Varying modal content -->
<div class="modal fade  createModel" data-bs-backdrop="static" id="periodModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalTitle">Create New Interest Rate</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitForm" method="POST" action="{{ route('admin.compulsory_interest.store') }}">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="-name" class="col-form-label">Rate <span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" id="rate" name="rate" placeholder="Rate">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="-name" class="col-form-label"> Main Product<span class="text-danger">*</span></label>
                                <select class="form-control js-select2" name="main_product_id" id="main_product_id">
                                    <option value=""></option>
                                    @foreach($products as $key=>$product)
                                    <option value="{{$product->id}}">{{$product->main_product}}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Start Date <span class="text-danger">*</span> :</label>
                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="Y-m-d" name="start_date" id="start_date" placeholder="Select Date">
                            </div>
                        </div>

                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">End Date <span class="text-danger"></span> :</label>
                                <input type="text" class="form-control" data-provider="flatpickr" data-date-format="Y-m-d" name="end_date" id="end_date" placeholder="Select Date">
                            </div>
                        </div>

                    </div>
                    <div class="modal-footer mt-4">
                        <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                        <button type="button" class="btn btn-primary  save-button" id="submitFormBtn">Save</button>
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
                <h4 class="card-title mb-0 flex-grow-1">Compulsory Saving Interest</h4>
            </div><!-- end card header -->
            <div class="card-body">
                @can('admin-loan-period-create')
                <div class="hstack gap-2 mb-2 flex-wrap mb-4">
                    <button type="button" class="btn btn-primary add-new" id="addButton">Add New Rate
                    </button>
                </div>
                @endcan
                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Rate (%)</th>
                            <th scope="col">Main Product</th>
                            <th scope="col">Start Date</th>
                            <th scope="col">End Date</th>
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
    $(function() {
        var table = $('.data-table').DataTable({
            dom: '<"top"lBf>rt<"bottom"ip><"clear">'
            , buttons: [
                'copy', 'csv', 'excel', 'pdf', 'print'
            ]
            , processing: true
            , serverSide: true
            , ajax: "{{ route('admin.compulsory_interest.index')}}"
            , columns: [{
                    data: 'id'
                    , name: 'id'
                }
                , {
                    data: 'rate'
                    , name: 'rate'
                }
                , {
                    data: 'product.main_product'
                    , name: 'product.main_product'
                }
                , {
                    data: 'start_date'
                    , name: 'start_date'
                }
                , {
                    data: 'end_date'
                    , name: 'end_date'
                }
                , {
                    data: 'action'
                    , name: 'action'
                    , orderable: false
                    , searchable: false
                }
            , ],

        });
    });


    $(document).on('click', '.btnEdit', function(e) {
        e.preventDefault();
        var id = $(this).data('data');
        $('#submitForm')[0].reset();
        $('#submitForm').find('.is-invalid').removeClass('is-invalid');
        $('#submitForm').find('.invalid-feedback').remove();
        $('.modal-title').text('Compulsory Saving Interest');
        $('.save-button').addClass('btn-success').text('Update');
        $.ajax({
            url: '/admin/compulsory_interest/' + id + '/edit'
            , method: 'get'
            , dataType: 'json'
            , success: function(res) {
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#submitForm').attr('action', '{{ route('admin.compulsory_interest.update','') }}/' + res.id);
                $('#rate').val(res.rate);
                $('#start_date').val(res.start_date);
                $('#end_date').val(res.end_date);
                $('#main_product_id').val(res.main_product_id).trigger('change');
                $('#periodModal').modal('show');
            }
            , error: function(res) {
                console.log('error');
                console.log(res);
            }
        });
    });


    $(document).on('click', '.btnView', function(e) {
        e.preventDefault();
        var id = $(this).data('data');
        $('#submitForm')[0].reset();
        $('#submitForm').find('.is-invalid').removeClass('is-invalid');
        $('#submitForm').find('.invalid-feedback').remove();
        $('.modal-title').text('Compulsory Saving Interest View');
        $('.save-button').addClass('btn-success').text('Update');
        $.ajax({
            url: '/admin/compulsory_interest/' + id + '/edit'
            , method: 'get'
            , dataType: 'json'
            , success: function(res) {
                $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                $('#rate').val(res.rate);
                $('#start_date').val(res.start_date);
                $('#end_date').val(res.end_date);
                $('#main_product_id').val(res.main_product_id).trigger('change');
                $('#periodModal').modal('show');
            }
            , error: function(res) {
                console.log('error');
                console.log(res);
            }
        });
    });

</script>
@endsection
