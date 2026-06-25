@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
<style>
    .enlarge-on-hover {
        transition: transform 0.3s ease-in-out;
        /* Add a smooth transition effect */
    }

    .enlarge-on-hover:hover {
        transform: scale(5);
        /* Enlarge the image on hover */
    }

</style>
@section('title')
    Group Loan
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Group Loan
        @endslot
        @slot('title')
            Customer Family Details Report
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCenterTitle">Family Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST"
                          action="{{ route('group_loan.customer_family_details.store') }}">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Customer</label>
                                <select class="form-control" id="customer_id" name="customer_id" data-live-search="true"
                                        disabled>
                                    <option value="">--Select One--</option>
                                    @foreach ($customer as $item)
                                        <option value="{{ $item->id }}">{{ $item->full_name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouce/nic</label>
                                <input type="text" class="form-control col-md-4" id="spouce_nic" name="spouce_nic"
                                       disabled/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouce/Other name
                                </label>
                                <input type="text" class="form-control col-md-4" id="spouce_name" name="spouce_name"
                                       disabled/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Relationship</label>
                                <select class="form-control" id="relationship_id" name="relationship_id" disabled>
                                    <option value="">--Select One--</option>
                                    @foreach ($relationships as $item)
                                        <option value="{{ $item->id }}">{{ $item->relationship }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Date of Birth</label>
                                </label>
                                <input type="date" class="form-control col-md-4" id="dob" name="dob" disabled/>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">No of Family
                                    Members</label>
                                <input type="number" class="form-control col-md-4" id="no_of_family_members"
                                       name="no_of_family_members" disabled/>
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">No of Dependents
                                </label>
                                <input type="number" class="form-control col-md-4" id="no_of_dependents"
                                       name="no_of_dependents" disabled/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Mobile No
                                </label>
                                <input type="text" class="form-control col-md-4" id="mobile_no" name="mobile_no"
                                       disabled/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Education
                                </label>
                                <select class="form-control" id="education" name="education" disabled>
                                    <option value="">--Select One--</option>
                                    <option value="O/L">O/L</option>
                                    <option value="A/L">A/L</option>
                                    <option value="Undergraduate">Undergraduate</option>
                                    <option value="Graduate">Graduate</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Occupation
                                </label>
                                <select class="form-control " id="occupation" name="occupation" data-live-search="true"
                                        disabled>
                                    <option value="">--Select One--</option>
                                    <option value="engineer">Engineer</option>
                                    <option value="doctor">Doctor</option>
                                    <option value="teacher">Teacher</option>
                                    <option value="artist">Artist</option>
                                    <option value="writer">Writer</option>
                                    <option value="Chef">Chef</option>
                                    <option value="Lawyer">Lawyer</option>
                                    <option value="Scientist">Scientist</option>
                                    <option value="Nurse">Nurse</option>
                                    <option value="Entrepreneur">Entrepreneur</option>
                                    <option value="Musician">Musician</option>
                                    <option value="Pilot">Pilot</option>
                                    <option value="Architect">Architect</option>
                                    <option value="Police Officer">Police Officer</option>
                                    <option value="Firefighter">Firefighter</option>
                                    <option value="Accountant">Accountant</option>
                                    <option value="Salesperson">Salesperson</option>
                                    <option value="Electrician">Electrician</option>
                                    <option value="Plumber">Plumber</option>
                                    <option value="Famer">Famer</option>
                                    <option value="Businessman">Businessman</option>
                                </select>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouse/Other Income
                                </label>
                                <input type="text" class="form-control col-md-4" id="other_income" name="other_income"
                                       disabled/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Moveable Property
                                </label>
                                <input type="text" class="form-control col-md-4" id="moveable_property"
                                       name="moveable_property" disabled/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Immovable Property
                                </label>
                                <input type="text" class="form-control col-md-4" id="immovable_property"
                                       name="immovable_property" disabled/>
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Saving</label>
                                <input type="number" class="form-control col-md-4" id="saving" name="saving" disabled/>
                            </div>
                            <hr class="mt-2 mb-2">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Center</label>
                                <select class="form-control" id="centerId" name="center_id" data-live-search="true"
                                        disabled>
                                    <option value="">--Select One--</option>
                                    @foreach ($centers as $item)
                                        <option value="{{ $item->id }}">{{$item->center_name}}</option>
                                    @endforeach
                                </select>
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
                    <h4 class="card-title mb-0 flex-grow-1">Family Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Id</th>
                            <th scope="col">Customer</th>
                            <th scope="col">Facility Code</th>
                            <th scope="col">Spouce/Other name</th>
                            <th scope="col">Relationship</th>
                            <th scope="col">Mobile No</th>
                            <th scope="col">Center</th>
                            <th scope="col">Status</th>
                            <th scope="col">Action</th>
                        </tr>
                        </thead>
                        <tbody>

                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
    <!--end row-->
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
        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true
                , serverSide: true
                , ajax: "{{ route('group_loan.customer_family_details.index') }}"
                , columns: [{
                    data: 'id'
                    , name: 'id'
                }, {
                    data: 'customer.full_name'
                    , name: 'customer.full_name'
                }, {
                    data: 'facility.facility_code'
                    , name: 'facility.facility_code'
                }
                    , {
                        data: 'spouce_name'
                        , name: 'spouce_name'
                    }
                    , {
                        data: 'relationship.relationship'
                        , name: 'relationship.relationship'
                    }, {
                        data: 'mobile_no'
                        , name: 'mobile_no'
                    }, {
                        data: 'center.center_name'
                        , name: 'center.center_name'
                    }
                    , {
                        data: 'status'
                        , name: 'status'
                    }, {
                        data: 'action'
                        , name: 'action'
                        , orderable: false
                        , searchable: false
                    }
                    ,],

            });
        });

        $(document).on('click', '.btn-show', function () {
            try {
                var id = $(this).data('data');
                $('.modal-footer').hide();
                $.ajax({
                    url: '/group_loan/customer_family_details/' + id
                    , type: 'get'
                    , data: {
                        id: id
                    }
                    , dataType: 'json'
                    , success: function (data) {
                        $('#customer_id').val(data.customer_id);
                        $('#spouce_nic').val(data.spouce_nic);
                        $('#spouce_name').val(data.spouce_name);
                        $('#relationship_id').val(data.relationship_id);
                        $('#dob').val(data.dob);
                        $('#no_of_family_members').val(data.no_of_family_members);
                        $('#no_of_dependents').val(data.no_of_dependents);
                        $('#mobile_no').val(data.mobile_no);
                        $('#education').val(data.education);
                        $('#occupation').val(data.occupation);
                        $('#other_income').val(data.other_income);
                        $('#moveable_property').val(data.moveable_property);
                        $('#immovable_property').val(data.immovable_property);
                        $('#saving').val(data.saving);
                        $('#centerId').val(data.center_id);
                    }
                    , error: function (xhr, status, error) {
                        console.log(error);
                    }

                });
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });
    </script>
@endsection
