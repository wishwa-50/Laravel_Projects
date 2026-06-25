@extends('layouts.master')
@section('css')
    {{-- yajra dataTables --}}
    <link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
    {{-- yajra dataTables --}}
@endsection
@section('title')
    Allocate Amounts For Charges Type
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Allocate Amounts For Charges Type
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-md">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Add New Amount</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('admin.allocate_amount_for_charges.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Product</label>
                                    <select class="form-control" name="product" id="product">
                                        <option value="">Choose</option>
                                        @foreach($products as $key=>$product)
                                            <option value="{{$product->id}}">{{$product->main_product}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Charges Type</label>
                                    <select class="form-control" name="charges_type" id="charges_type">
                                        <option value="">Choose</option>
                                        @foreach($chargeTypes as $key=>$type)
                                            <option value="{{$type->id}}">{{$type->loan_charge}}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Method</label>
                                    <select class="form-control" name="pay_method" id="pay_method">
                                        <option value="">Choose</option>
                                        <option value="percentage">Percentage</option>
                                        <option value="fixed">Fixed</option>
                                        <option value="slab">Slab</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-12">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Amount</label>
                                    <input type="text" class="form-control" id="amount" name="amount">
                                </div>
                            </div>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">Amounts for Charges</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{--                    @can('create-role')--}}
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add New Amount for Charges
                            Type
                        </button>
                    </div>
                    {{--                    @endcan--}}
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light" >
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Product</th>
                            <th scope="col">Charges Type</th>
                            <th scope="col">Method</th>
                            <th scope="col">Amount</th>
                            <th scope="col" style="width: 250px;">Action</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        @endsection
        @section('script')
            {{--            <script src="https://code.jquery.com/jquery-3.6.0.min.js"--}}
            {{--                    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>--}}
            <script src="{{ URL::asset('build/libs/aos/aos.js') }}"></script>
            <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
            <script src="{{ URL::asset('build/js/pages/animation-aos.init.js') }}"></script>
            <script src="{{ URL::asset('build/js/app.js') }}"></script>

            <script>
                $(function () {
                    var table = $('.data-table').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: "{{ route('admin.allocate_amount_for_charges.index')}}",
                        columns: [
                            {
                                data: 'id',
                                name: 'id'
                            },
                            {
                                data: 'product.main_product',
                                name: 'product.main_product'
                            },
                            {
                                data: 'charges_type.loan_charge',
                                name: 'charges_type.loan_charge'
                            },
                            {
                                data: 'pay_method',
                                name: 'pay_method'
                            },
                            {
                                data: 'amount',
                                name: 'amount'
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

                $(document).on('click','.btnEdit', function (e) {
                    e.preventDefault();
                    var id = $(this).data('id')
                    $.ajax({
                        url: '/admin/allocate_amount_for_charges/' + id + '/edit',
                        method: 'get',
                        dataType: 'json',
                        success: function (res) {
                            console.log(res);
                            $('#submitForm').attr('method', 'POST'); // Set it to POST initially
                            $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                            $('#submitForm').attr('action', '{{ route('admin.allocate_amount_for_charges.update', '') }}/' + res.id);
                            $('#product').val(res.product.id);
                            $('#charges_type').val(res.charges_type.id);
                            $('#pay_method').val(res.pay_method);
                            $('#amount').val(res.amount);
                            $('#varyingcontentModal').modal('show');
                        },
                        error: function (res) {
                            console.log('error');
                            console.log(res);
                        }
                    });
                });

                $(document).on('click','.btnDelete', function (e) {
                    e.preventDefault();
                    var id = $(this).data('id');
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/gsqxdxog.json" trigger="loop" colors="primary:#f7b84b,secondary:#f06548" style="width:100px;height:100px"></lord-icon>' +
                            '<div class="mt-4 pt-2 fs-15 mx-5">' +
                            '<h4>Are you Sure ?</h4>' +
                            '<p class="text-muted mx-4 mb-0">Are you Sure You want to Delete this Record ?</p>' +
                            '</div>' +
                            '</div>',
                        showCancelButton: true,
                        confirmButtonClass: 'btn btn-primary w-xs me-2 mb-1',
                        confirmButtonText: 'Yes, Delete It!',
                        cancelButtonClass: 'btn btn-danger w-xs mb-1',
                        buttonsStyling: false,
                        showCloseButton: true
                    }).then(function (confirm) {
                        if (confirm.isConfirmed) {
                            $.ajax({
                                url: '/admin/allocate_amount_for_charges/' + id,
                                type: 'DELETE',
                                dataArray: 'json',
                                data: {id: id, _token: "{{ csrf_token() }}"},
                                success: function (result) {
                                    Swal.fire({
                                        html: '<div class="mt-3">' + '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>Successfully Deleted !</h4>' + '<p class="text-muted mx-4 mb-0"></p>' + '</div>' + '</div>',
                                        showCancelButton: true,
                                        showConfirmButton: false,
                                        cancelButtonClass: 'btn btn-primary w-xs mb-1',
                                        cancelButtonText: 'OK',
                                        buttonsStyling: false,
                                        showCloseButton: true
                                    }).then(() => {
                                        location.reload();
                                    });
                                },
                                error: function (result) {
                                    Swal.fire({
                                        html: '<div class="mt-3">' + '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px"></lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>Oops...! Something went Wrong !</h4>' + '</div>' + '</div>',
                                        showCancelButton: true,
                                        showConfirmButton: false,
                                        cancelButtonClass: 'btn btn-primary w-xs mb-1',
                                        cancelButtonText: 'Dismiss',
                                        buttonsStyling: false,
                                        showCloseButton: true
                                    }).then(() => {
                                        location.reload();
                                    });
                                }
                            });
                        }
                    });
                });

                $('#frmEditProvince').submit(function (e) {
                    e.preventDefault();
                    var id = $('#editId').val();
                    var province = $('#editPprovince').val();
                    $.ajax({
                        url: '/admin/loan_charges_types/' + id,
                        method: 'POST',
                        dataType: 'json',
                        data: $(this).serialize(),
                        success: function (response) {
                            Swal.fire({
                                html: '<div class="mt-3">' + '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>Well done !</h4>' + '<p class="text-muted mx-4 mb-0">Successfully Updated !</p>' + '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary w-xs mb-1',
                                cancelButtonText: 'OK',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function (response) {
                            console.log('error', response);
                            Swal.fire({
                                html: '<div class="mt-3">' + '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px"></lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>Oops...! Something went Wrong !</h4>' + '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary w-xs mb-1',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                // location.reload();
                            });
                        }
                    });
                })

                $('#frmProvince').submit(function (e) {
                    e.preventDefault();
                    console.log('hi');
                    $.ajax({
                        url: '/admin/loan_charges_types',
                        method: 'POST',
                        dataType: 'json',
                        data: $(this).serialize(),
                        success: function (response) {
                            Swal.fire({
                                html: '<div class="mt-3">' + '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>Well done !</h4>' + '<p class="text-muted mx-4 mb-0">Successfully Created !</p>' + '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary w-xs mb-1',
                                cancelButtonText: 'OK',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                location.reload();
                            });
                        },
                        error: function (xhr, status, error) {
                            Swal.fire({
                                html: '<div class="mt-3">' + '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px"></lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' + JSON.parse(xhr.responseText).message + ' !</h4>' + '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary w-xs mb-1',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                // location.reload();
                            });
                        }
                    })
                });
            </script>
@endsection
