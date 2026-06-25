@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.finance') | @lang('translation.fixedasset')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            @lang('translation.finance')
        @endslot
        @slot('title')
            @lang('translation.fixedasset')
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel" aria-hidden="true"
        data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Create Fixed Asset</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('finance.fixed_asset.store') }}">
                        @csrf
                        <div class="row">
                            @if (auth()->user()->hasRole('super_admin'))
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="-name" class="col-form-label">Branch <span
                                                class="text-danger">*</span></label>
                                        <select name="branch_id" id="branch_id" class="form-control js-select2">
                                            <option value="">Choose</option>
                                            @foreach ($branches as $key => $branch)
                                                <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            @endif
                            <div class="col-md-6 item">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Item <span
                                            class="text-danger">*</span></label>
                                    <select name="item_id" id="item_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($items as $key => $item)
                                            <option value="{{ $item->id }}" data-cost-amount="{{ $item->cost_amount }}">
                                                {{ $item->product_name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Name <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="name" name="name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Sub Category <span
                                            class="text-danger">*</span></label>
                                    <select name="sub_category_id" id="sub_category_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($fa_sub_categories as $key => $fa_sub_category)
                                            <option value="{{ $fa_sub_category->id }}">{{ $fa_sub_category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Qty <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="qty" name="qty">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Cost Amount <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="cost_amount" name="cost_amount">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Purchase Date <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control flatpickr-input joiningDate"
                                        data-provider="flatpickr" data-alt-input="true" name="purchase_date"
                                        id="purchase_date" placeholder="To Date">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Depreciation Method <span
                                            class="text-danger">*</span></label>
                                    <select name="depreciation_method" id="depreciation_method"
                                        class="form-control js-select2">
                                        <option value="">Choose</option>
                                        <option value="1">Fare Value</option>
                                        <option value="2">Straight Line</option>

                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Life Time(Months) <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="life_time" name="life_time">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Depreciation Amount <span
                                            class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="depreciation_amount"
                                        name="depreciation_amount">
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">GL - Cost <span
                                            class="text-danger">*</span></label>
                                    <select name="gl_cost_id" id="gl_cost_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($costGls as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Depreciation <span
                                            class="text-danger">*</span></label>
                                    <select name="depreciation_id" id="depreciation_id" class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($depreciationsGls as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Accumulated Depreciation <span
                                            class="text-danger">*</span></label>
                                    <select name="accumilated_depreciation_id" id="accumilated_depreciation_id"
                                        class="form-control js-select2">
                                        <option value="">Choose</option>
                                        @foreach ($accumilatedDepreciationsGl as $key => $gl)
                                            <option value="{{ $gl->id }}">{{ $gl->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>


                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-button" id="submitFormBtn"
                                id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">@lang('translation.fixedasset')</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('finance-finance-fixed_asset-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary add-new" data-bs-toggle="modal"
                                data-bs-target="#varyingcontentModal" data-bs-whatever="@mdo">Add Fixed Asset
                            </button>
                        </div>
                    @endcan
                    <table class="table table-striped table-bordered data-table w-100">
                        <thead>
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Branch</th>
                                <th scope="col">Name</th>
                                <th scope="col">Sub Category</th>
                                <th scope="col">Qty </th>
                                <th scope="col">Cost Amount</th>
                                <th scope="col">Purchase Date</th>
                                <th scope="col">GL - Cost</th>
                                <th scope="col">Depreciation</th>
                                <th scope="col">Acc. Depreciation</th>
                                <th scope="col">Acc. Depreciate Amount</th>
                                <th scope="col">Last Depreciate Date</th>
                                {{-- <th scope="col" style="width: 75px;">Approved/Reject By</th>
                                <th scope="col" style="width: 75px;">Approved/Reject At</th> --}}
                                <th scope="col">Status</th>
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
        $(function() {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "{{ route('finance.fixed_asset.index') }}",
                columns: [{
                        data: 'DT_RowIndex',
                        name: 'DT_RowIndex',
                        orderable: false,
                        searchable: false
                    },
                    {
                        data: 'branch',
                        name: 'branch'
                    },
                    {
                        data: 'name',
                        name: 'name'
                    },
                    {
                        data: 'fa_sub_category',
                        name: 'fa_sub_category'
                    },
                    {
                        data: 'qty',
                        name: 'qty'
                    },
                    {
                        data: 'cost_amount',
                        name: 'cost_amount'
                    },
                    {
                        data: 'purchase_date',
                        name: 'purchase_date'
                    },
                    {
                        data: 'gl_cost',
                        name: 'gl_cost'
                    },
                    {
                        data: 'depreciation',
                        name: 'depreciation'
                    },
                    {
                        data: 'accumilated_depreciation',
                        name: 'accumilated_depreciation'
                    },
                    {
                        data: 'accumilated_depreciation_amount',
                        name: 'accumilated_depreciation_amount'
                    },
                    {
                        data: 'last_depreciation_date',
                        name: 'last_depreciation_date'
                    },
                    // {
                    //     data: 'approved_by',
                    //     name: 'approved_by'
                    // },
                    // {
                    //     data: 'approved_date',
                    //     name: 'approved_date'
                    // },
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
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('finance.fixed_asset.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function() {
                $(this).find('input, select, textarea').prop('disabled', false);
            });
            $('.item').show();
        });

        $(document).on('click', '.btn-show', function() {
            try {
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', true);
                });
                $('#branch_id').val(data.branch_id).select2();
                $('.item').hide();
                $('#name').val(data.name);
                $('#sub_category_id').val(data.sub_category_id).select2();
                $('#qty').val(data.qty);
                $('#cost_amount').val(data.cost_amount);
                flatpickr("#purchase_date", {
                    altInput: false,
                    altFormat: "F j, Y",
                    dateFormat: "Y-m-d",
                    defaultDate: data.purchase_date,
                    maxDate: "today",
                });
                $('#depreciation_method').val(data.depreciation_method).select2();
                $('#life_time').val(data.life_time);
                $('#depreciation_amount').val(data.depreciation_amount);
                $('#gl_cost_id').val(data.gl_cost_id).select2();
                $('#depreciation_id').val(data.depreciation_id).select2();
                $('#accumilated_depreciation_id').val(data.accumilated_depreciation_id).select2();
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
                $('#submitForm').attr('action', '{{ route('finance.fixed_asset.update', '') }}/' + data.id);
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea').prop('disabled', false);
                });
                $('.item').show();
                $('#branch_id').val(data.branch_id).select2();
                $('#item_id').val(data.item_id).select2();
                $('#name').val(data.name);
                $('#sub_category_id').val(data.sub_category_id).select2();
                $('#qty').val(data.qty);
                $('#cost_amount').val(data.cost_amount);
                flatpickr("#purchase_date", {
                    altInput: false,
                    altFormat: "F j, Y",
                    dateFormat: "Y-m-d",
                    defaultDate: data.purchase_date,
                    maxDate: "today",
                });
                $('#depreciation_method').val(data.depreciation_method).select2();
                $('#life_time').val(data.life_time);
                $('#depreciation_amount').val(data.depreciation_amount);
                $('#gl_cost_id').val(data.gl_cost_id).select2();
                $('#depreciation_id').val(data.depreciation_id).select2();
                $('#accumilated_depreciation_id').val(data.accumilated_depreciation_id).select2();
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('click', '.btn-approve', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/fixed_asset/approve', id);
        });


        $(document).on('click', '.btn-reject', function(e) {
            e.preventDefault();
            var id = $(this).data('id');
            handleApproval('/finance/fixed_asset/reject', id);
        });

        $(document).on('change', '#item_id', function() {
            var itemName = $('#item_id option:selected').text();
            var itemCostAmount = $('#item_id option:selected').data('cost-amount');
            $('#name').val(itemName);
            $('#cost_amount').val(itemCostAmount);
        });
    </script>
@endsection
