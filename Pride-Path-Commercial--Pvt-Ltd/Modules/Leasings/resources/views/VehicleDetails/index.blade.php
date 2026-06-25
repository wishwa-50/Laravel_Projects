@extends('layouts.master')
@section('title')
    Vehicle Detail
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Vehicle Detail
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="vehicleDetailModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel"
         aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="vehicleDetailTitle">Create Vehicle Detail</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="{{ route('leasing.leasing_vehicle_details.store') }}"
                          enctype="multipart/form-data">
                        @csrf
                        <fieldset>
                            <legend class="text-center">Vehicle Details</legend>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Customer Code <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="customer_code" id="customer_code"
                                               placeholder="Customer Code ">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Facility Code <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="facility_code" id="facility_code"
                                               placeholder="Facility Code" readonly>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Type <span
                                                class="text-danger">*</span>:</label>
                                        <select name="type_id" id="type_id" class="form-control js-select2">
                                            <option value=""> Search Or Choose</option>
                                            @foreach($types??[] as $type)
                                                <option value="{{$type->id}}">{{$type->vehicle_type??'-'}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Make <span
                                                class="text-danger">*</span>:</label>
                                        <select name="make_id" id="make_id" class="form-control js-select2">
                                            <option value=""> Search Or Choose</option>
                                            @foreach($makes??[] as $make)
                                                <option value="{{$make->id}}">{{$make->vehicle_make??'-'}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Model <span
                                                class="text-danger">*</span>:</label>
                                        <select name="model_id" id="model_id" class="form-control js-select2">
                                            <option value=""> Search Or Choose</option>
                                            @foreach($models??[] as $model)
                                                <option value="{{$model->id}}">{{$model->vehicle_model??'-'}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Vehicle Status <span
                                                class="text-danger">*</span>:</label>
                                        <select name="vehicle_status" id="vehicle_status"
                                                class="form-control js-select2">
                                            <option value=""> Search Or Choose</option>
                                            <option value="registered" class="text-capitalize">registered</option>
                                            <option value="brand new" class="text-capitalize">brand new</option>
                                            <option value="re-condition" class="text-capitalize">re-condition</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Engine CC <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="engine_cc" id="engine_cc"
                                               placeholder="Engine CC">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Chassis No. <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="chassis_no" id="chassis_no"
                                               placeholder="Chassis No.">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Manufacturing Year <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text"
                                               class="form-control flatpickr-input"
                                               data-provider="flatpickr" name="manufacturing_year" id="manufacturing_year"
                                               placeholder="Manufacturing Year"  data-date-format="Y">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Color <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="color" id="color"
                                               placeholder="Color">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Usage <span
                                                class="text-danger">*</span>:</label>
                                        <select name="usage" id="usage" class="form-control js-select2">
                                            <option value=""> Search Or Choose</option>
                                            <option value="personal" class="text-capitalize">personal</option>
                                            <option value="hiring" class="text-capitalize">hiring</option>
                                            <option value="passenger" class="text-capitalize">passenger</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Country Of Origin <span
                                                class="text-danger">*</span>:</label>
                                        <select name="country_of_origin" id="country_of_origin"
                                                class="form-control js-select2">
                                            <option value=""> Search Or Choose</option>
                                            <option value="japan" class="text-capitalize">japan</option>
                                            <option value="china" class="text-capitalize">china</option>
                                            <option value="europe" class="text-capitalize">europe</option>
                                            <option value="india" class="text-capitalize">india</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Type Of Body <span
                                                class="text-danger">*</span>:</label>
                                        <select name="body_type" id="body_type" class="form-control js-select2">
                                            <option value=""> Search Or Choose</option>
                                            <option selected="selected" value="Open">Open</option>
                                            <option value="Closed">Closed</option>
                                            <option value="Sedan">Sedan</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Equipment <span
                                                class="text-danger">*</span>:</label>
                                        <select name="equipment" id="equipment" class="form-control js-select2">
                                            <option value=""> Search Or Choose</option>
                                            <option value="tool_kit"> Tool kit</option>
                                            <option value="tool_kit_and_spare_wheel"> Tool Kit & Spare Wheel</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Registered Year <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="registered_year"
                                               id="registered_year" placeholder="Registered Year">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Registered No. <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="registered_no" id="registered_no"
                                               placeholder="Registered No.">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Valuation Company <span
                                                class="text-danger">*</span>:</label>
                                        <select name="valuation_company_id" id="valuation_company_id"
                                                class="form-control js-select2">
                                            <option value=""> Search Or Choose</option>
                                            @foreach($valuators??[] as $valuer)
                                                <option value="{{$valuer->id}}">{{$valuer->company_name??'-'}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend class="text-center">Insurance Details</legend>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Insurance Company <span
                                                class="text-danger">*</span>:</label>
                                        <select name="insurance_company_id" id="insurance_company_id"
                                                class="form-control js-select2">
                                            <option value=""> Choose</option>
                                            @foreach($insurances??[] as $key=>$insurance)
                                                <option
                                                    value="{{$insurance->id}}">{{$insurance->company_name??'-'}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Insurance Amount <span
                                                class="text-danger">*</span>:</label>
                                        <input type="number" class="form-control" name="insurance_amount"
                                               id="insurance_amount" placeholder="Insurance Amount">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Insurance Premium <span
                                                class="text-danger">*</span>:</label>
                                        <input type="number" class="form-control" name="insurance_premium"
                                               id="insurance_premium" placeholder="Insurance Premium ">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Starting Date <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" data-provider="flatpickr"
                                               data-date-format="Y-m-d" name="starting_date" id="starting_date"
                                               placeholder="Starting Date">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Expiry Date <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" data-provider="flatpickr"
                                               data-date-format="Y-m-d" name="expiry_date" id="expiry_date"
                                               placeholder="Expiry Date">
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset>
                            <legend class="text-center">Supplier Details</legend>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Supplier <span
                                                class="text-danger">*</span>:</label>
                                        <select name="supplier_id" id="supplier_id" class="form-control js-select2">
                                            <option value=""> Choose Or Search</option>
                                            @foreach($suppliers as $key=>$supplier)
                                                <option value="{{$supplier->id}}">{{$supplier->name??'-'}} </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Supplier RNO <span
                                                class="text-danger">*</span>:</label>
                                        <input type="text" class="form-control" name="supplier_rno" id="supplier_rno"
                                               placeholder="Supplier RNO"
                                               readonly>
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset id="vehicle_document_view_holder">
                            <legend class="text-center" id="vehicle_document_view_holder_title">Vehicle Documents
                            </legend>
                            <hr>
                            <div class="row text-center">
                                <div class="col-md-3">
                                    <div class="image-zoom-container">
                                        <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                             id="photo_view_1">
                                    </div>
                                    <p class="mt-1">Front Side</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="image-zoom-container">
                                        <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                             id="photo_view_2">
                                    </div>
                                    <p class="mt-1">Back Side</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="image-zoom-container">
                                        <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                             id="photo_view_3">
                                    </div>
                                    <p class="mt-1">Left Side</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="image-zoom-container">
                                        <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                             id="photo_view_4">
                                    </div>
                                    <p class="mt-1">Right Side</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="image-zoom-container">
                                        <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                             id="photo_view_5">
                                    </div>
                                    <p class="mt-1">Upper</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="image-zoom-container">
                                        <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                             id="photo_view_6">
                                    </div>
                                    <p class="mt-1">Inside</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="image-zoom-container">
                                        <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                             id="photo_view_9">
                                    </div>
                                    <p class="mt-1">Chassis No</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="image-zoom-container">
                                        <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                             id="photo_view_10">
                                    </div>
                                    <p class="mt-1">Meter Reading</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="image-zoom-container">
                                        <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                             id="photo_view_7">
                                    </div>
                                    <p class="mt-1">Valuation Report</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="image-zoom-container">
                                        <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                             id="photo_view_8">
                                    </div>
                                    <p class="mt-1">CR Copy</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="image-zoom-container">
                                        <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                             id="photo_view_11">
                                    </div>
                                    <p class="mt-1">Deletion Copy</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="image-zoom-container">
                                        <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                             id="photo_view_12">
                                    </div>
                                    <p class="mt-1">Revenue License</p>
                                </div>
                                <div class="col-md-3">
                                    <div class="image-zoom-container">
                                        <img src="" alt="Image" class="avatar-lg rounded-circle enlarge-on-hover"
                                             id="photo_view_13">
                                    </div>
                                    <p class="mt-1">Supplier Invoice</p>
                                </div>
                            </div>
                        </fieldset>
                        <fieldset id="vehicle_document_upload_holder">
                            <legend class="text-center" id="vehicle_document_upload_holder_title">Vehicle Documents
                            </legend>
                            <hr>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Front Side Photo<span
                                                class="text-danger">*</span>:</label>
                                        <input type="file" class="form-control" name="photo1" id="photo1"
                                               accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Back Side Photo<span
                                                class="text-danger">*</span>:</label>
                                        <input type="file" class="form-control" name="photo2" id="photo2"
                                               accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Left Side Photo<span
                                                class="text-danger">*</span>:</label>
                                        <input type="file" class="form-control" name="photo3" id="photo3"
                                               accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Right Side Photo<span
                                                class="text-danger">*</span>:</label>
                                        <input type="file" class="form-control" name="photo4" id="photo4"
                                               accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Upper Photo<span
                                                class="text-danger">*</span>:</label>
                                        <input type="file" class="form-control" name="photo5" id="photo5"
                                               accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Inside Photo<span
                                                class="text-danger">*</span>:</label>
                                        <input type="file" class="form-control" name="photo6" id="photo6"
                                               accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Chassis No :</label>
                                        <input type="file" class="form-control" name="photo9" id="photo9"
                                               accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Meter Reading :</label>
                                        <input type="file" class="form-control" name="photo10" id="photo10"
                                               accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Valuation Report <span
                                                class="text-danger">*</span>:</label>
                                        <input type="file" class="form-control" name="valuation_report"
                                               id="valuation_report" accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">CR Copy :</label>
                                        <input type="file" class="form-control" name="cr_copy" id="cr_copy"
                                               accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Deletion Copy :</label>
                                        <input type="file" class="form-control" name="deletion_copy" id="deletion_copy"
                                               accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Revenue License :</label>
                                        <input type="file" class="form-control" name="revenue_license" id="revenue_license"
                                               accept="image/*">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label for="message-text" class="col-form-label">Supplier Invoice :</label>
                                        <input type="file" class="form-control" name="supp_inv" id="supp_inv"
                                               accept="image/*">
                                    </div>
                                </div>
                            </div>
                        </fieldset>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" id="submitFormBtn" class="btn btn-primary save-button">Save</button>
                            <div class="spinner-border text-primary" role="status" style="display: none"></div>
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
                    <h4 class="card-title mb-0 flex-grow-1" id="">Vehicle Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('leasing-application-vehicle_details-create')
                        <div class="hstack gap-2 mb-2 flex-wrap">
                            <button type="button" class="btn btn-primary btn-add add-new">Add Vehicle Details
                            </button>
                        </div>
                    @endcan
                    <div class="table_responsive mt-5">
                        <table class="table table-striped table-bordered data-table">
                            <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col" style="text-transform: capitalize">customer name</th>
                                <th scope="col" style="text-transform: capitalize">customer code</th>
                                <th scope="col" style="text-transform: capitalize">facility code</th>
                                <th scope="col" style="text-transform: capitalize">Vehicle status</th>
                                <th scope="col" style="text-transform: capitalize">engine CC</th>
                                <th scope="col" style="text-transform: capitalize">chassis no</th>
                                <th scope="col" style="text-transform: capitalize">manufacturing year</th>
                                <th scope="col" style="text-transform: capitalize">color</th>
                                <th scope="col" style="text-transform: capitalize">usage</th>
                                <th scope="col" style="text-transform: capitalize">origin</th>
                                <th scope="col" style="text-transform: capitalize">body type</th>
                                <th scope="col" style="text-transform: capitalize">equipment</th>
                                <th scope="col" style="text-transform: capitalize">registered year</th>
                                <th scope="col" style="text-transform: capitalize">registered no</th>
                                <th scope="col" style="text-transform: capitalize">valuation company</th>
                                <th scope="col" style="text-transform: capitalize">insurance company</th>
                                <th scope="col" style="text-transform: capitalize">insurance amount</th>
                                <th scope="col" style="text-transform: capitalize">insurance premium</th>
                                <th scope="col" style="text-transform: capitalize">starting date</th>
                                <th scope="col" style="text-transform: capitalize">expiry date</th>
                                <th scope="col" style="text-transform: capitalize">supplier</th>
                                <th scope="col" style="text-transform: capitalize">supplier rno</th>
                                <th scope="col">Action</th>
                            </tr>
                            </thead>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@section('script')

    <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
    <script src="{{ URL::asset('build/js/app.js') }}"></script>
    <script type="text/javascript">
        $(document).ready(function () {
            flatpickr("#manufacturing_year", {
                dateFormat: "Y", // Show only year// Optionally set maximum year as today
            });

            const urlParams = new URLSearchParams(window.location.search);
            if (urlParams.has('customer_code')) {
                const customerCode = urlParams.get('customer_code');
                $('.add-new').click();
                $('#customer_code').val(customerCode).trigger('change');
                urlParams.delete('customer_code');
                const newUrl = `${window.location.pathname}?${urlParams.toString()}`;
                history.replaceState(null, '', newUrl);
            }
        });

        $(function () {
            var table = $('.data-table').DataTable({
                processing: true,
                serverSide: true,
                ajax: "",
                columns: [
                    {
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'customer.name_with_initial',
                        name: 'customer.name_with_initial'
                    }, {
                        data: 'customer.code',
                        name: 'customer.code'
                    }, {
                        data: 'facility.facility_code',
                        name: 'facility.facility_code'
                    }, {
                        data: 'vehicle_status',
                        name: 'vehicle_status'
                    }, {
                        data: 'engine_cc',
                        name: 'engine_cc'
                    }, {
                        data: 'chassis_no',
                        name: 'chassis_no'
                    }, {
                        data: 'manufacturing_year',
                        name: 'manufacturing_year'
                    }, {
                        data: 'color',
                        name: 'color'
                    }, {
                        data: 'usage',
                        name: 'usage'
                    }, {
                        data: 'country_of_origin',
                        name: 'country_of_origin'
                    }, {
                        data: 'body_type',
                        name: 'body_type'
                    }, {
                        data: 'equipment',
                        name: 'equipment'
                    }, {
                        data: 'registered_year',
                        name: 'registered_year'
                    }, {
                        data: 'registered_no',
                        name: 'registered_no'
                    }, {
                        data: 'valuation_company.company_name',
                        name: 'valuation_company.company_name'
                    }, {
                        data: 'insurance_company.company_name',
                        name: 'insurance_company.company_name'
                    }, {
                        data: 'insurance_amount',
                        name: 'insurance_amount'
                    }, {
                        data: 'insurance_premium',
                        name: 'insurance_premium'
                    }, {
                        data: 'starting_date',
                        name: 'starting_date'
                    }, {
                        data: 'expiry_date',
                        name: 'expiry_date'
                    }, {
                        data: 'supplier.name',
                        name: 'supplier.name'
                    }, {
                        data: 'supplier.registration_no',
                        name: 'supplier.registration_no'
                    }, {
                        data: 'action',
                        name: 'action'
                    },
                ],

            });
        });

        $(document).on('change', '#customer_code', function () {
            try {
                var code = $(this).val();
                $.ajax({
                    type: 'GET',
                    url: '{{route('leasing.get_customer_detail_for_facility')}}',
                    data: {
                        code: code
                    },
                    dataType: 'json',
                    success: function (response) {
                        $('#facility_code').val(' ');
                        $('#facility_code').val(response.code);
                        var select = $('#product_id');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response.data, function (index, option) {
                            select.append('<option value="' + option.id + '">' +
                                option.product_name + '</option>');
                        });

                    },
                    error: function (xhr, status, error) {
                        $('#facility_code').val(' ');
                        console.error('AJAX Error:', error);
                        if (xhr.status === 422) {
                            var errorMessage = xhr.responseJSON
                                .message; // Assuming the server sends an error message in the response
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                    errorMessage + ' !</h4>' + '</div>' + '</div>',
                                showCancelButton: true,
                                showConfirmButton: false,
                                cancelButtonClass: 'btn btn-primary',
                                cancelButtonText: 'Dismiss',
                                buttonsStyling: false,
                                showCloseButton: true
                            }).then(() => {
                                $('#customer_code').val(' ');
                            });
                        }
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });

        $(document).on('click', '.btn-show', function () {
            try {
                $('#vehicleDetailModal').on('shown.bs.modal', function () {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#vehicleDetailTitle').text('Show Vehicle Details');
                $('#vehicleDetailModal').modal('show');
                var data = $(this).data('data');
                $('.modal-footer').hide();
                $('#vehicle_document_upload_holder').hide();
                $('#vehicle_document_view_holder_title').text('Vehicle Documents');
                $('#vehicle_document_view_holder').show();
                const baseUrl = '{{ asset('') }}';
                $('#photo_view_1').attr('src', baseUrl + 'storage/' + (data.photo1 ?? ''));
                $('#photo_view_2').attr('src', baseUrl + 'storage/' + (data.photo2 ?? ''));
                $('#photo_view_3').attr('src', baseUrl + 'storage/' + (data.photo3 ?? ''));
                $('#photo_view_4').attr('src', baseUrl + 'storage/' + (data.photo4 ?? ''));
                $('#photo_view_5').attr('src', baseUrl + 'storage/' + (data.photo5 ?? ''));
                $('#photo_view_6').attr('src', baseUrl + 'storage/' + (data.photo6 ?? ''));
                $('#photo_view_7').attr('src', baseUrl + 'storage/' + (data.valuation_report ?? ''));
                $('#photo_view_8').attr('src', baseUrl + 'storage/' + (data.cr_copy ?? ''));
                $('#photo_view_9').attr('src', baseUrl + 'storage/' + (data.photo9 ?? ''));
                $('#photo_view_10').attr('src', baseUrl + 'storage/' + (data.photo10 ?? ''));
                $('#photo_view_11').attr('src', baseUrl + 'storage/' + (data.deletion_copy ?? ''));
                $('#photo_view_12').attr('src', baseUrl + 'storage/' + (data.revenue_license ?? ''));
                $('#photo_view_13').attr('src', baseUrl + 'storage/' + (data.supp_inv ?? ''));
                $('#facility_code').val(data.facility.facility_code);
                $('#customer_code').val(data.customer.code);
                $('#type_id').val(data.type_id).trigger('change');
                $('#vehicle_status').val(data.vehicle_status).trigger('change');
                $('#engine_cc').val(data.engine_cc);
                $('#chassis_no').val(data.chassis_no);
                //$('#make_id').val(data.make_id).trigger('change');
                $('#country_of_origin').val(data.country_of_origin).trigger('change');
                $('#manufacturing_year').val(data.manufacturing_year);
                $('#color').val(data.color);
                $('#usage').val(data.usage).trigger('change');
                $('#origin').val(data.origin).trigger('change');
                $('#body_type').val(data.body_type).trigger('change');
                $('#equipment').val(data.equipment).trigger('change');
                $('#registered_year').val(data.registered_year);
                $('#registered_no').val(data.registered_no);
                $('#valuation_company_id').val(data.valuation_company_id).trigger('change');
                $('#insurance_company_id').val(data.insurance_company_id).trigger('change');
                $('#insurance_amount').val(data.insurance_amount);
                $('#insurance_premium').val(data.insurance_premium);
                $('#starting_date').val(data.starting_date);
                $('#expiry_date').val(data.expiry_date);
                $('#supplier_id').val(data.supplier_id).trigger('change');
                $('#supplier_rno').val(data.supplier.registration_no);
                //$('#model_id').val(data.model_id).trigger('change');
                setTimeout(function () {
                    $('#make_id').val(data.make_id).trigger('change');
                }, 1000);
                setTimeout(function () {
                    $('#model_id').val(data.model_id).trigger('change');
                }, 1500);
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        //edit
        $(document).on('click', '.btn-edit', function () {
            try {
                $('#vehicleDetailModal').on('shown.bs.modal', function () {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#vehicleDetailTitle').text('Update Vehicle Details');
                $('#vehicle_document_view_holder_title').text('Already Vehicle Documents');
                $('#vehicle_document_upload_holder_title').text('Change Vehicle Documents');
                $('#vehicle_document_upload_holder').show();
                $('#vehicle_document_view_holder').show();
                var data = $(this).data('data');
                $('#submitForm').attr('action', '{{ route('leasing.leasing_vehicle_details.update', '') }}/' + data.id);
                $('#submitForm').append('@method("put")');
                $('#vehicleDetailModal').modal('show');
                const baseUrl = '{{ asset('') }}';
                $('#photo_view_1').attr('src', baseUrl + 'storage/' + (data.photo1 ?? ''));
                $('#photo_view_2').attr('src', baseUrl + 'storage/' + (data.photo2 ?? ''));
                $('#photo_view_3').attr('src', baseUrl + 'storage/' + (data.photo3 ?? ''));
                $('#photo_view_4').attr('src', baseUrl + 'storage/' + (data.photo4 ?? ''));
                $('#photo_view_5').attr('src', baseUrl + 'storage/' + (data.photo5 ?? ''));
                $('#photo_view_6').attr('src', baseUrl + 'storage/' + (data.photo6 ?? ''));
                $('#photo_view_7').attr('src', baseUrl + 'storage/' + (data.valuation_report ?? ''));
                $('#photo_view_8').attr('src', baseUrl + 'storage/' + (data.cr_copy ?? ''));
                $('#photo_view_9').attr('src', baseUrl + 'storage/' + (data.photo9 ?? ''));
                $('#photo_view_10').attr('src', baseUrl + 'storage/' + (data.photo10 ?? ''));
                $('#photo_view_11').attr('src', baseUrl + 'storage/' + (data.deletion_copy ?? ''));
                $('#photo_view_12').attr('src', baseUrl + 'storage/' + (data.revenue_license ?? ''));
                $('#photo_view_13').attr('src', baseUrl + 'storage/' +  (data.supp_inv ?? ''));
                $('.save-button').addClass('btn-success').text('Update');
                $('.modal-footer').show();
                $('#facility_code').val(data.facility.facility_code).prop('readonly', true);
                $('#customer_code').val(data.customer.code).prop('readonly', true);
                $('#type_id').val(data.type_id).trigger('change');
                $('#vehicle_status').val(data.vehicle_status).trigger('change');
                $('#engine_cc').val(data.engine_cc);
                $('#chassis_no').val(data.chassis_no);
                //$('#model_id').val(data.model_id).trigger('change');
                //$('#make_id').val(data.make_id).trigger('change');
                $('#country_of_origin').val(data.country_of_origin).trigger('change');
                $('#manufacturing_year').val(data.manufacturing_year);
                $('#color').val(data.color);
                $('#usage').val(data.usage).trigger('change');
                $('#origin').val(data.origin).trigger('change');
                $('#body_type').val(data.body_type).trigger('change');
                $('#equipment').val(data.equipment).trigger('change');
                $('#registered_year').val(data.registered_year);
                $('#registered_no').val(data.registered_no);
                $('#valuation_company_id').val(data.valuation_company_id).trigger('change');
                $('#insurance_company_id').val(data.insurance_company_id).trigger('change');
                $('#insurance_amount').val(data.insurance_amount);
                $('#insurance_premium').val(data.insurance_premium);
                $('#starting_date').val(data.starting_date);
                $('#expiry_date').val(data.expiry_date);
                $('#supplier_id').val(data.supplier_id).trigger('change');
                $('#supplier_rno').val(data.supplier.registration_no);
                //$('#model_id').val(data.model_id).trigger('change');
                setTimeout(function () {
                    $('#vehicle_status').val(data.vehicle_status).trigger('change');
                }, 1000);
                setTimeout(function () {
                    $('#make_id').val(data.make_id).trigger('change');
                }, 1000);
                setTimeout(function () {
                    $('#model_id').val(data.model_id).trigger('change');
                }, 1500);

            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('change', '#make_id', function () {

            try {
                var id = $('#make_id').val();
                $.ajax({
                    url: '/leasing/vehicle_detail_get_models',
                    type: 'GET',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function (data) {
                        var select = $('#model_id');
                        select.empty();
                        select.append('<option value="">Select Or Search</option>');
                        $.each(data.data, function (index, option) {
                            select.append('<option value="' + option.id + '">' + option.vehicle_model + '</option>');
                        });
                        select.trigger('change'); // Trigger change to update Select2
                    },
                    error: function (xhr, status, error) {
                        console.error('Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error processing province change:', error);
            }
        });

        $(document).on('change', '#type_id', function () {

            try {
                var id = $('#type_id').val();
                $.ajax({
                    url: '/leasing/vehicle_detail_get_makes',
                    type: 'GET',
                    data: {
                        id: id
                    },
                    dataType: 'json',
                    success: function (data) {
                        var select = $('#make_id');
                        select.empty();
                        select.append('<option value="">Select Or Search</option>');
                        $.each(data.data, function (index, option) {
                            select.append('<option value="' + option.id + '">' + option.vehicle_make + '</option>');
                        });
                        select.trigger('change'); // Trigger change to update Select2
                    },
                    error: function (xhr, status, error) {
                        console.error('Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error processing province change:', error);
            }
        });

        $(document).on('click', '.btn-add', function () {
            try {
                $('#vehicleDetailModal').on('shown.bs.modal', function () {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('#submitForm')[0].reset();
                $('#submitForm').find('.is-invalid').removeClass('is-invalid');
                $('#submitForm').find('.invalid-feedback').remove();
                $('#vehicleDetailTitle').text('Create Vehicle Details');
                $('#vehicle_document_upload_holder_title').text('Vehicle Documents');
                $('#vehicle_document_upload_holder').show();
                $('#vehicle_document_view_holder').hide();
                var data = $(this).data('data');
                {{--$('#submitForm').attr('action', '{{ route('leasing.leasing_vehicle_details.create') }}');--}}
                {{--$('#submitForm').append('@method("POST")');--}}
                $('#vehicleDetailModal').modal('show');
            } catch (error) {
                console.error('Error processing province change:', error);
            }
        });

        document.addEventListener("DOMContentLoaded", function () {
            // Preload images to ensure they are fully loaded
            var images = document.querySelectorAll('.image-zoom');
            images.forEach(function (image) {
                var src = image.getAttribute('src');
                var img = new Image();
                img.src = src;
            });
        });

        $(document).on('change', '#supplier_id', function (e) {
            e.preventDefault();
            try {
                var id = $('#supplier_id').val()??0;
                if (id != 0) {
                    $.ajax({
                        type: 'GET',
                        url: '/leasing/supplier_detail_get_rno',
                        data: {
                            id: id
                        },
                        dataType: 'json',
                        success: function (response) {
                            $('#supplier_rno').val('');
                            $('#supplier_rno').val(response.rno);
                        },
                        error: function (xhr, status, error) {
                            if (xhr.status === 500) {
                                var errorMessage = xhr.responseJSON
                                    .message; // Assuming the server sends an error message in the response
                                Swal.fire({
                                    html: '<div class="mt-3">' +
                                        '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                        'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                        '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' + '<h4>' +
                                        errorMessage + ' !</h4>' + '</div>' + '</div>',
                                    showCancelButton: true,
                                    showConfirmButton: false,
                                    cancelButtonClass: 'btn btn-primary',
                                    cancelButtonText: 'Dismiss',
                                    buttonsStyling: false,
                                    showCloseButton: true
                                }).then(() => {
                                    // location.reload();
                                });
                            }
                        }
                    });
                }
            } catch (error) {
                console.error('Error:', error);
            }
        });
    </script>
@endsection
