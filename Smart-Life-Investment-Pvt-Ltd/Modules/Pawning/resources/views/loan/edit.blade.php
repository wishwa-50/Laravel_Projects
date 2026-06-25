@extends('layouts.master')
@section('title')
    @lang('translation.basic-elements')
@endsection
@section('content')
    @component('components.breadcrumb')
    @slot('li_1')
    Customer
    @endslot
    @slot('title')
    Edit Customer
    @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Edit Customer</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form action="{{ route('customers.update', $customer->id) }}" method="post">
                        @csrf
                        @method("PUT")
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Customer
                                    Code</label>

                                <input type="text" class="form-control col-md-4" readonly id="code" name="code" value="{{ $customer->code }}"/>

                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">NIC
                                </label>

                                <input type="text" class="form-control col-md-4" id="nic" name="nic" maxlength="12" value="{{ $customer->nic }}"/>

                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Customer
                                    Branch</label>

                                <select class="form-control" id="branch_id" name="branch_id">
                                    <option value="">--Select One--</option>
                                    @foreach ($branch as $item)
                                        <option value="{{ $item->id }}">{{ $item->code }} {{ $item->name }}</option>

                                    @endforeach
                                </select>

                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Title
                                </label>

                                <input type="text" class="form-control col-md-4" id="title" name="title" value="{{ $customer->title }}"/>

                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Full Name
                                </label>

                                <input type="text" class="form-control col-md-4" id="name" name="name" value="{{ $customer->name }}"/>

                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Name with
                                    Initials
                                </label>

                                <input type="text" class="form-control col-md-4" id="name_with_initial"
                                       name="name_with_initial" value="{{ $customer->name_with_initial }}"/>

                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Telephone 01
                                </label>

                                <input type="text" class="form-control col-md-4" id="contact_no_one"
                                       name="contact_no_one" value="{{ $customer->contact_no_one }}"/>

                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Telephone 02
                                </label>

                                <input type="text" class="form-control col-md-4" id="contact_no_two"
                                       name="contact_no_two" value="{{ $customer->contact_no_two }}"/>

                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Address 01
                                </label>

                                <input type="text" class="form-control col-md-4" id="address_one" name="address_one" value="{{ $customer->address_one }}"/>

                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Address 02
                                </label>

                                <input type="text" class="form-control col-md-4" id="address_two"
                                       name="address_two" value="{{ $customer->address_two }}"/>

                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group ">
                                <label for="name" class=" col-form-label text-md-end text-start"> Remarks
                                </label>

                                <input type="text" class="form-control col-md-10" id="remarks" name="remarks" value="{{ $customer->remarks }}"/>

                            </div>
                        </div>
                        <br/>
                        <div class="mb-3 row">
                            <input type="submit" class="col-md-3 offset-md-5 btn btn-primary" value="Update Customer">
                        </div>
                    </form>
                </div>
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
