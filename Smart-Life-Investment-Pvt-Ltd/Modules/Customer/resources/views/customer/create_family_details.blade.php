@extends('layouts.master')
@section('title')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Customers
        @endslot
        @slot('title')
            Create
        @endslot
    @endcomponent
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Create Customer Family Details</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    <form id="submitForm" method="POST" action="{{ route('customer.customers.store') }}"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" class="form-control col-md-4" id="customer_id" name="customer_id" />
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Customer Code
                                </label>
                                <input type="text" class="form-control col-md-4"
                                    maxlength="12" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouse / Other NIC
                                </label>
                                <input type="text" class="form-control col-md-4" id="nic" name="nic"
                                    maxlength="12" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouse / Other
                                    Name</label>
                                <input type="text" class="form-control col-md-4" id="passport_no" name="passport_no" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Relationship</label>
                                <select class="form-control" id="relationship" name="relationship">
                                    <option value="">--Select One--</option>
                                    <option value="Father">Father</option>
                                    <option value="Mother">Mother</option>
                                    <option value="Son">Son</option>
                                    <option value="Daughter">Daughter</option>
                                    <option value="Husband">Husband</option>
                                    <option value="Wife">Wife</option>
                                    <option value="Brother">Brother</option>
                                    <option value="Sister">Sister</option>

                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Date of Birth
                                </label>
                                <input type="date" class="form-control col-md-10" id="dob" name="dob" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">No of Family Members
                                </label>
                                <input type="text" class="form-control col-md-4" id="full_name" name="full_name" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">No of Dependers
                                </label>
                                <input type="text" class="form-control col-md-4" readonly id="name_with_initial"
                                    name="name_with_initial" />
                            </div>

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Mobile No
                                </label>
                                <input type="text" class="form-control col-md-4" id="mobile_no" name="mobile_no" />
                            </div>
                        </div>

                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Education
                                </label>
                                <select class="form-control" id="education" name="education">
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
                                <select class="form-control" id="marital_status" name="marital_status">
                                    <option value="">--Select One--</option>
                                    <option value="engineer">Engineer</option>
                                    <option value="doctor">Doctor</option>
                                    <option value="teacher">Teacher</option>
                                    <option value="artist">Artist</option>
                                    <option value="writer">Writer</option>
                                    <option value="chef">Chef</option>
                                    <option value="lawyer">Lawyer</option>
                                    <option value="scientist">Scientist</option>
                                    <option value="nurse">Nurse</option>
                                    <option value="entrepreneur">Entrepreneur</option>
                                    <option value="musician">Musician</option>
                                    <option value="pilot">Pilot</option>
                                    <option value="architect">Architect</option>
                                    <option value="police_officer">Police Officer</option>
                                    <option value="firefighter">Firefighter</option>
                                    <option value="accountant">Accountant</option>
                                    <option value="salesperson">Salesperson</option>
                                    <option value="electrician">Electrician</option>
                                    <option value="plumber">Plumber</option>
                                </select>
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Spouse/Other Income
                                </label>
                                <input type="text" class="form-control col-md-4" id="residential"
                                    name="residential" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Other F. Member
                                    Income

                                </label>
                                <input type="text" class="form-control col-md-4" id="residential"
                                    name="residential" />
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Moveable Property
                                </label>
                                <input type="text" class="form-control col-md-4" id="residential"
                                    name="residential" />
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"> Immovable Property

                                </label>
                                <input type="text" class="form-control col-md-4" id="residential"
                                    name="residential" />
                            </div>
                        </div>
                        <div class="row">

                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Saving
                                </label>
                                <input type="text" class="form-control col-md-4" id="residential"
                                    name="residential" />
                            </div>
                        </div>
                        <br />
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start"><u>Customer Banking
                                        Details</u></label>
                            </div>
                        </div>
                        <br />
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Account Name
                                    :</label>
                                <input type="text" class="form-control col-md-4" id="residential"
                                    name="residential" />
                            </div>
                            <div class="form-group col-md-6">
                            </div>
                            <div class="form-group col-md-6">
                                <label for="name" class=" col-form-label text-md-end text-start">Bank :</label>
                                <select name="bank" id="bank" class="form-control">
                                    <option value="">Choose</option>
                                    @foreach ($banks as $key => $bank)
                                        <option value="{{ $key + 1 }}">{{ $bank->bank_name }} - {{ $bank->bank_code }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="-name" class="col-form-label">Bank Branch :</label>
                                    <select name="bank_branch" id="bank_branch" class="form-control">
                                        <option value="">Choose</option>
                                    </select>
                                </div>
                            </div>
                        </div>
                        <br />
                        <div class="row">
                            <div class="form-group col-md-4">
                                <button type="button" class="btn btn-success" id="">Submit</button>
                            </div>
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
    <script type="text/javascript">
        $(document).ready(function() {
            let debounceTimer;
            document.getElementById('full_name').addEventListener('keyup', function(event) {
                var full_name = $('#full_name').val();
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(function() {
                    $.ajax({
                        url: '/customer/get_name_withi_initial',
                        type: 'get',
                        data: {
                            full_name: full_name
                        },
                        dataType: 'json',
                        success: function(response) {
                            console.log(response);
                            $('#name_with_initial').val(response.data);
                        },
                        error: function(xhr, status, error) {
                            console.log(error);
                        }

                    });
                }, 400);
            });
        });

        $('#bank').change(function(e) {
            e.preventDefault();
            var id = $(this).val();
            $.ajax({
                url: '/admin/bank_accounts/getBankBranchesByBank/' + id,
                method: 'get',
                dataType: 'json',
                success: function(result) {
                    $('#bank_code').val(result.bank_code).prop('readonly', true);
                    $('#bank_branch').empty();
                    $("#bank_branch ").append($("<option />").text("@lang('translation.choose')"));
                    $.each(result.bank_branches, function(key, bank_branch) {
                        $("#bank_branch").append($("<option />").val(bank_branch.id).text(
                            bank_branch.bank_branch_name));
                    });
                },
                error: function(result) {
                    console.log('error', result);
                }
            });
        });
    </script>
@endsection
