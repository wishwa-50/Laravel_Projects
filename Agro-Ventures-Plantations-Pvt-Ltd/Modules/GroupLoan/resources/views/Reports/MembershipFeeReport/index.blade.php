@extends('layouts.master')
<style>
    .btn-add {
        position: relative;
        bottom: 6px;
    }
</style>
{{-- yajra dataTables --}}
@section('title')
   Membership Fee
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Micro Loan
        @endslot
        @slot('li_2')
            Reports
        @endslot
        @slot('title')
            Membership Fee
        @endslot
    @endcomponent
    <!--end row-->
    <div class="modal fade  createModel" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
        aria-labelledby="varyingcontentModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="addCenterTitle">Membership Fee</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form id="submitForm" method="POST" action="">
                        @csrf
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Customer <span
                                        class="text-danger"> *</span></label>
                                <input type="text" id="customer_id" class="form-control">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouse/NIC<span
                                        class="text-danger"> *</span></label>
                                <input type="text" class="form-control col-md-4" id="spouce_nic" name="spouce_nic"
                                    placeholder="Spouse NIC" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouse/Other name
                                    <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control col-md-4" id="spouce_name" name="spouce_name"
                                    placeholder="Spouse Name" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Relationship <span
                                        class="text-danger"> *</span></label>
                                <input type="text" id="relationship_id" class="form-control">
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Date of Birth <span
                                        class="text-danger"> *</span></label>
                                <input class="form-control flatpickr-input dob" data-provider="flatpickr"
                                    data-alt-input="true" id="dob" name="dob" placeholder="Date Of Birth" />
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">No of Family
                                    Members <span class="text-danger"> *</span></label>
                                <input type="number" class="form-control col-md-4" id="no_of_family_members"
                                    name="no_of_family_members" placeholder="No Of Family Members" />
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">No of Dependents
                                    <span class="text-danger"> *</span></label>
                                <input type="number" class="form-control col-md-4" id="no_of_dependents"
                                    name="no_of_dependents" placeholder="No Of Dependents" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Mobile No
                                    <span class="text-danger"> *</span></label>
                                <input type="text" class="form-control col-md-4" id="mobile_no" name="mobile_no" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Education
                                    <span class="text-danger"> *</span></label>
                                <input type="text" id="education" class="form-control">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Occupation
                                    <span class="text-danger"> *</span></label>
                                <input type="text" id="occupation" class="form-control">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouse/Other Income
                                </label>
                                <input type="text" class="form-control col-md-4" id="other_income"
                                    name="other_income" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Moveable Property
                                </label>
                                <input type="text" class="form-control col-md-4" id="moveable_property"
                                    name="moveable_property" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Immovable Property
                                </label>
                                <input type="text" class="form-control col-md-4" id="immovable_property"
                                    name="immovable_property" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Saving</label>
                                <input type="number" class="form-control col-md-4" id="saving" name="saving" />
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1"> Customer Family Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <select name="branch_id" id="search_branch_id" class="form-control js-select2">
                                    <option value="">Choose Branch</option>
                                     <option value="all">All</option>
                                    @foreach ($branchs as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="text" class="form-control" id="nic_code_search" name="nic"
                                    placeholder="Customer NIC">
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <select name="search_center_id" id="search_center_id" class="form-control js-select2">
                                    <option value="">Choose Center</option>
                                     <option value="all">All</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="form-group">
                                <input type="date" class="form-control flatpickr-input active"
                                    data-provider="flatpickr" data-date-format="Y-m-d" data-range-date="true"
                                    readonly="readonly" name="dateTo" id="to" placeholder="Date Range" required>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="button" class="btn btn-info" id="search">Search
                            </button>
                        </div>
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Branch</th>
                                <th scope="col">Code</th>
                                <th scope="col">Name With Initials</th>
                                <th scope="col">NIC</th>
                                <th scope="col">Mobile No</th>
                                <th scope="col">Joining Fee</th>
                                <th scope="col">Joining Date</th>
                                <th scope="col">Status</th>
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
                processing: true,
                serverSide: true,
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                ajax: {
                    url: "{{ route('group_loan.get_membership_fee_report') }}",
                    data: function(d) {
                        d.branch_id = $('#search_branch_id').val();
                        d.facility_code = $('#facility_code_search').val();
                        d.nic = $('#nic_code_search').val();
                        d.center = $('#search_center_id').val();
                        d.to = $('#to').val();
                    }
                },
                columns: [{
                        data: 'id',
                        name: 'id'
                    }, {
                        data: 'branch',
                        name: 'branch'
                    }, {
                        data: 'code',
                        name: 'code'
                    }, {
                        data: 'name_with_initial',
                        name: 'name_with_initial'
                    }, {
                        data: 'nic',
                        name: 'nic'
                    }, {
                        data: 'mobile_no',
                        name: 'mobile_no'
                    }, {
                        data: 'joining_fee',
                        name: 'joining_fee'
                    }, {
                        data: 'joining_date',
                        name: 'joining_date'
                    },
                    {
                        data: 'status',
                        name: 'status'
                    }
                ],
            });
            $("#search").on("click", function() {
                table.draw();
            });
        });

        $(document).on('click', '.btn-show', function() {
            try {
                $('#varyingcontentModal').on('shown.bs.modal', function() {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                });
                var data = $(this).data('data');

                $('#customer_id').val(data.customer.full_name);
                $('#spouce_nic').val(data.customer.family_details[0].spouce_nic);
                $('#spouce_name').val(data.customer.family_details[0].spouce_name);
                $('#relationship_id').val(data.customer.family_details[0].relationship.relationship).trigger(
                    'change');
                var datePicker = flatpickr('#dob');
                datePicker.setDate(data.customer.family_details[0].dob);
                $('#no_of_family_members').val(data.customer.family_details[0].no_of_family_members);
                $('#no_of_dependents').val(data.customer.family_details[0].no_of_dependents);
                $('#mobile_no').val(data.customer.family_details[0].mobile_no);
                $('#education').val(data.customer.family_details[0].education).trigger('change');
                $('#occupation').val(data.customer.family_details[0].occupation.occupation).trigger('change');
                $('#other_income').val(data.customer.family_details[0].other_income);
                $('#moveable_property').val(data.customer.family_details[0].moveable_property);
                $('#immovable_property').val(data.customer.family_details[0].immovable_property);
                $('#saving').val(data.customer.family_details[0].saving);
                $('#varyingcontentModal').modal('show');
            } catch (error) {
                console.error('Error parsing JSON:', error);
            }
        });

        $(document).on('change', '#search_branch_id', function() {
            let branch_id = $(this).val();
            $.ajax({
                type: 'GET',
                url: '/group_loan/get_branch_wise_centers/' + branch_id,
                data: {
                    branch_id: branch_id
                },
                dataType: 'json',
                success: function(response) {
                    var centers = $('#search_center_id');
                    centers.empty();
                   centers.append('<option value="all">All</option>');
                    $.each(response.centers, function(index, option) {
                        centers.append('<option value="' + option.id + '">' + option
                            .center_name + '</option>');
                    });
                },
                error: function(xhr, status, error) {
                    $('#facility_code').val(' ');
                    console.error(error); // Example: log the error
                }
            });
        });
    </script>
@endsection
