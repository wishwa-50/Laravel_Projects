@extends('layouts.master')
@section('title')
    @lang('translation.basic-elements')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Loan
        @endslot
        @slot('title')
        View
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
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">View Loan</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="submitForm2" method="POST" action="{{ route('temp_loan_request.store') }}">
                        @csrf
                    <fieldset>
                        <div class="row mb-4 ">
                            <div class="form-group col-md-2">
                                <label for="name" class=" col-form-label text-md-end text-start">Loan Code
                                </label>
                                <input type="text" class="form-control col-md-4" id="customer_code" value="{{ $data->code }}" name="customer_code" />
                            </div>
                            <div class="form-group col-md-2">
                                <label for="name" class=" col-form-label text-md-end text-start" >Customer Code
                                </label>
                                <input type="text" class="form-control col-md-4" id="nic" name="nic" value="{{ $data->customer->code }}" />
                            </div>
                            <div class="form-group col-md-2">
                                <label for="name" class=" col-form-label text-md-end text-start" >NIC
                                </label>
                                <input type="text" class="form-control col-md-4" id="nic" name="nic" value="{{ $data->customer->nic }}" />
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Customer Name
                                </label>
                                <input type="text" class="form-control col-md-4" id="customer_name" value="{{ $data->customer->name }}" name="customer_name"
                                     />
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Product
                                </label>
                                <input type="text" class="form-control col-md-4"  value="{{ $data->product->name }}" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Interest Rate
                                </label>
                                <input type="text" class="form-control col-md-4" id="interest" name="interest"
                                value="{{ $data->interest_amount }}" />
                            </div>
                        </div>
                        <div class="row mb-4">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Period
                                </label>
                                <input type="text" class="form-control col-md-4" id="period" name="period"
                                value="{{ $data->product->period->month }}" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Type
                                </label>
                                <input type="text" class="form-control col-md-4" id="period" name="period"
                                value="{{ $data->type->name }}"
                                />

                            </div>
                        </div>
                    </fieldset>
                </div>

                <table class="table table-striped table-bordered data-table">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Category</th>
                            <th scope="col">Sub Category</th>
                            <th scope="col">Gross Weight</th>
                            <th scope="col">Net Weight</th>
                            <th scope="col">Actual CT</th>
                            <th scope="col">Densimeter CT</th>
                            <th scope="col">Conditions</th>
                            <th scope="col">Remark</th>
                            <th scope="col">Max Loan Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data->articles as $item)
                            <tr>
                                <td>{{ $item->id }}</td>
                                <td>{{ $item->category->name }}</td>
                                <td>{{ $item->sub_category->name }}</td>
                                <td>{{ $item->gross_Weight }}</td>
                                <td>{{ $item->net_Weight }}</td>
                                <td>{{ $item->actual_ct->code }}</td>
                                <td>{{ $item->densimeter_ct->code }}</td>
                                <td>
                                    @foreach ($item->conditions as $condition)
                                    {{ $condition->condition_names->name }} <br>
                                    @endforeach
                                </td>
                                <td>{{ $item->remark }}</td>
                                <td style='text-align: right;'>{{ number_format((float)$item->max_value, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <td colspan='8'></td>
                            <th>Total Max Amount</th>
                            <th style='text-align: right;'>{{ number_format((float)$data->max_loan_amount, 2)}}</th>
                        </tr>
                        <tr>
                            <td colspan='8'></td>
                            <th>Total Loan Amount</th>
                            <th style='text-align: right;'>{{ number_format((float)$data->loan_amount, 2)}}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>
    </div>
    <!--end row-->
@endsection
@section('script')
    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
@endsection
