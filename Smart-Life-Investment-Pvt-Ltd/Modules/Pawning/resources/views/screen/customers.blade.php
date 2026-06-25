@extends('layouts.master')
{{-- yajra dataTables --}}
<link href="https://cdn.datatables.net/1.11.4/css/dataTables.bootstrap5.min.css" rel="stylesheet">
{{-- yajra dataTables --}}
@section('title')
    @lang('translation.basic-elements')
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Customer
        @endslot
        @slot('title')
            Customers
        @endslot
    @endcomponent
     <!-- Varying modal content -->
     <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1" aria-labelledby="varyingcontentModalLabel"
     aria-hidden="true">
     <div class="modal-dialog modal-xl">
         <div class="modal-content">
             <div class="modal-header">
                 <h5 class="modal-title" id="varyingcontentModalLabel">Edit Customer</h5>
                 <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
             </div>
             <div class="modal-body">
                <form id="submitForm" method="POST">
                    @csrf
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="name" class=" col-form-label text-md-end text-start">Customer
                            Code</label>
                        <input type="text" class="form-control col-md-4" readonly id="code" name="code"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="name" class=" col-form-label text-md-end text-start">NIC
                        </label>
                        <input type="text" class="form-control col-md-4" id="nic" name="nic" maxlength="12"/>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="name" class=" col-form-label text-md-end text-start">Customer
                            Branch</label>
                        <select class="form-control" id="branch_id" name="branch_id">
                            <option value="">--Select One--</option>
                            {{-- @foreach ($branch as $item)
                                <option value="{{ $item->id }}">{{ $item->code }} {{ $item->name }}</option>
                            @endforeach --}}
                        </select>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="name" class=" col-form-label text-md-end text-start">Title
                        </label>
                        <select class="form-control" id="title" name="title">
                            <option value="">--Select One--</option>
                            <Option value="Mr">Mr</Option>
                            <option value="Mrs">Mrs</option>
                            <option value="Miss">Miss</option>
                            <option value="Ms">Ms</option>
                            <option value="Sir">Sir</option>
                            <option value="Dr">Dr</option>
                        </select>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="name" class=" col-form-label text-md-end text-start">First Name
                        </label>
                        <input type="text" class="form-control col-md-4" id="name" name="name" />
                    </div>
                    <div class="form-group col-md-6">
                        <label for="name" class=" col-form-label text-md-end text-start">Last Name
                        </label>
                        <input type="text" class="form-control col-md-4" id="last_name"
                               name="last_name"/>
                    </div>
                </div>
                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="name" class=" col-form-label text-md-end text-start"> Telephone 01
                        </label>
                        <input type="text" class="form-control col-md-4" id="contact_no_one"
                               name="contact_no_one"/>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="name" class=" col-form-label text-md-end text-start">Telephone 02
                        </label>
                        <input type="text" class="form-control col-md-4" id="contact_no_two"
                               name="contact_no_two" />
                    </div>
                </div>

                <div class="row">
                    <div class="form-group col-md-6">
                        <label for="name" class=" col-form-label text-md-end text-start"> Address 01
                        </label>
                        <input type="text" class="form-control col-md-4" id="address_one" name="address_one" />
                    </div>
                    <div class="form-group col-md-6">
                        <label for="name" class=" col-form-label text-md-end text-start">Address 02
                        </label>
                        <input type="text" class="form-control col-md-4" id="address_two"
                               name="address_two" />
                    </div>
                </div>
                <div class="row">
                    <div class="form-group ">
                        <label for="name" class=" col-form-label text-md-end text-start"> Remarks
                        </label>
                        <input type="text" class="form-control col-md-10" id="remarks" name="remarks" />
                    </div>
                </div>
             </div>

             <div class="modal-footer">
                 <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                 <button type="button" class="btn btn-primary" onclick="submitForm()">Save</button>
             </div>
            </form>
         </div>
     </div>
 </div>
 <!--end row-->

    <div class="modal fade" data-bs-backdrop="static" id="loanApproveRejectModal" tabindex="-1" aria-labelledby="loanApproveRejectLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-md">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="loanApproveRejectLabel">Customer Blacklist</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="submitFormReject" method="POST" action="">
                    @csrf
                    <input type="hidden" name="customer_id" id="customer_id">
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
                <button type="button" class="btn btn-primary" onclick="submitFormReject()">Save</button>
            </div>
        </div>
    </div>
</div>
    <div class="row">
        <div class="col-lg-12">
            <div class="card">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Customers</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @can('create-customer')
                        <a href="" class="btn btn-success btn-sm my-2"><i
                                class="bi bi-plus-circle"></i> Add New Customer</a>
                    @endcan
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                            <tr>
                                <th scope="col">Id</th>
                                <th scope="col">Code</th>
                                <th scope="col">Branch</th>
                                <th scope="col">NIC</th>
                                <th scope="col">Name</th>
                                <th scope="col">Telephone 01</th>
                                <th scope="col">Telephone 02</th>
                                <th scope="col">Address 01</th>
                                <th scope="col">Address 02</th>
                                <th scope="col">Remarks</th>
                                <th scope="col">Status</th>
                                <th scope="col">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tbody>

                                <tr class="odd"><td class="sorting_1">1</td><td>C/PW/UH/000001</td><td>Uhana</td><td>922554203V</td><td>V Wickramasinghe</td><td>0719365049</td><td>0704556231</td><td>10, Dham Mawatha</td><td>Ampara</td><td>Test</td><td><span class="badge bg-success">Active</span></td><td> <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data="{&quot;id&quot;:1,&quot;code&quot;:&quot;C\/PW\/UH\/000001&quot;,&quot;nic&quot;:&quot;922554203V&quot;,&quot;branch_id&quot;:1,&quot;title&quot;:&quot;Mrs&quot;,&quot;name&quot;:&quot;Vipula&quot;,&quot;last_name&quot;:&quot;Wickramasinghe&quot;,&quot;name_with_initial&quot;:&quot;V Wickramasinghe&quot;,&quot;contact_no_one&quot;:&quot;0719365049&quot;,&quot;contact_no_two&quot;:&quot;0704556231&quot;,&quot;address_one&quot;:&quot;10, Dham Mawatha&quot;,&quot;address_two&quot;:&quot;Ampara&quot;,&quot;remarks&quot;:&quot;Test&quot;,&quot;black_list_remark&quot;:null,&quot;status&quot;:1,&quot;deleted_at&quot;:null,&quot;created_at&quot;:&quot;2024-01-25T06:02:18.000000Z&quot;,&quot;updated_at&quot;:&quot;2024-01-26T12:50:27.000000Z&quot;,&quot;branch&quot;:{&quot;id&quot;:1,&quot;code&quot;:&quot;UH&quot;,&quot;name&quot;:&quot;Uhana&quot;,&quot;branch_manager_id&quot;:1,&quot;contact_no&quot;:&quot;0777666478&quot;,&quot;latitude&quot;:7.01,&quot;longitude&quot;:7.25,&quot;address&quot;:&quot;Uhana, Ampara&quot;,&quot;deleted_at&quot;:null,&quot;created_at&quot;:&quot;2024-01-25T05:26:55.000000Z&quot;,&quot;updated_at&quot;:&quot;2024-01-25T05:26:55.000000Z&quot;}}">Edit</button>  <button data-bs-toggle="modal" data-bs-target="#loanApproveRejectModal" class="btn btn-danger btn-sm btn-reject my-1" data-id="1">Blacklist</button> </td></tr><tr class="even"><td class="sorting_1">2</td><td>C/PW/UH/000002</td><td>Uhana</td><td>856987412V</td><td>T Fernando</td><td>0717109271</td><td>0717109271</td><td>15, Main Street</td><td>Uhana</td><td>Test</td><td><span class="badge bg-success">Active</span></td><td> <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data="{&quot;id&quot;:2,&quot;code&quot;:&quot;C\/PW\/UH\/000002&quot;,&quot;nic&quot;:&quot;856987412V&quot;,&quot;branch_id&quot;:1,&quot;title&quot;:&quot;Mr&quot;,&quot;name&quot;:&quot;Thushara&quot;,&quot;last_name&quot;:&quot;Fernando&quot;,&quot;name_with_initial&quot;:&quot;T Fernando&quot;,&quot;contact_no_one&quot;:&quot;0717109271&quot;,&quot;contact_no_two&quot;:&quot;0717109271&quot;,&quot;address_one&quot;:&quot;15, Main Street&quot;,&quot;address_two&quot;:&quot;Uhana&quot;,&quot;remarks&quot;:&quot;Test&quot;,&quot;black_list_remark&quot;:null,&quot;status&quot;:1,&quot;deleted_at&quot;:null,&quot;created_at&quot;:&quot;2024-01-25T06:05:46.000000Z&quot;,&quot;updated_at&quot;:&quot;2024-01-25T06:05:46.000000Z&quot;,&quot;branch&quot;:{&quot;id&quot;:1,&quot;code&quot;:&quot;UH&quot;,&quot;name&quot;:&quot;Uhana&quot;,&quot;branch_manager_id&quot;:1,&quot;contact_no&quot;:&quot;0777666478&quot;,&quot;latitude&quot;:7.01,&quot;longitude&quot;:7.25,&quot;address&quot;:&quot;Uhana, Ampara&quot;,&quot;deleted_at&quot;:null,&quot;created_at&quot;:&quot;2024-01-25T05:26:55.000000Z&quot;,&quot;updated_at&quot;:&quot;2024-01-25T05:26:55.000000Z&quot;}}">Edit</button>  <button data-bs-toggle="modal" data-bs-target="#loanApproveRejectModal" class="btn btn-danger btn-sm btn-reject my-1" data-id="2">Blacklist</button> </td></tr><tr class="odd"><td class="sorting_1">3</td><td>C/PW/UH/000003</td><td>Uhana</td><td>199936010566</td><td>RMSNR Rathnayaka</td><td>0717109271</td><td>0717109271</td><td>Maharagama</td><td>Wattegedara</td><td>Testing</td><td><span class="badge bg-success">Active</span></td><td> <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data="{&quot;id&quot;:3,&quot;code&quot;:&quot;C\/PW\/UH\/000003&quot;,&quot;nic&quot;:&quot;199936010566&quot;,&quot;branch_id&quot;:1,&quot;title&quot;:&quot;Mr&quot;,&quot;name&quot;:&quot;Rthnayaka Mudiyanselege Salitha Nuwan Rathnayaka&quot;,&quot;last_name&quot;:&quot;Rathnayaka&quot;,&quot;name_with_initial&quot;:&quot;RMSNR Rathnayaka&quot;,&quot;contact_no_one&quot;:&quot;0717109271&quot;,&quot;contact_no_two&quot;:&quot;0717109271&quot;,&quot;address_one&quot;:&quot;Maharagama&quot;,&quot;address_two&quot;:&quot;Wattegedara&quot;,&quot;remarks&quot;:&quot;Testing&quot;,&quot;black_list_remark&quot;:null,&quot;status&quot;:1,&quot;deleted_at&quot;:null,&quot;created_at&quot;:&quot;2024-01-26T10:53:39.000000Z&quot;,&quot;updated_at&quot;:&quot;2024-01-26T10:53:39.000000Z&quot;,&quot;branch&quot;:{&quot;id&quot;:1,&quot;code&quot;:&quot;UH&quot;,&quot;name&quot;:&quot;Uhana&quot;,&quot;branch_manager_id&quot;:1,&quot;contact_no&quot;:&quot;0777666478&quot;,&quot;latitude&quot;:7.01,&quot;longitude&quot;:7.25,&quot;address&quot;:&quot;Uhana, Ampara&quot;,&quot;deleted_at&quot;:null,&quot;created_at&quot;:&quot;2024-01-25T05:26:55.000000Z&quot;,&quot;updated_at&quot;:&quot;2024-01-25T05:26:55.000000Z&quot;}}">Edit</button>  <button data-bs-toggle="modal" data-bs-target="#loanApproveRejectModal" class="btn btn-danger btn-sm btn-reject my-1" data-id="3">Blacklist</button> </td></tr><tr class="even"><td class="sorting_1">4</td><td>C/PW/UH/000004</td><td>Uhana</td><td>950482514V</td><td>RMSNR Rathnayaka</td><td>0717109271</td><td>0717109271</td><td>Maharagama</td><td>Samadhi Mawatha, Peradeniya</td><td>Testing</td><td><span class="badge bg-success">Active</span></td><td> <button data-bs-toggle="modal" data-bs-target="#varyingcontentModal" class="btn btn-warning btn-sm btn-edit" data-data="{&quot;id&quot;:4,&quot;code&quot;:&quot;C\/PW\/UH\/000004&quot;,&quot;nic&quot;:&quot;950482514V&quot;,&quot;branch_id&quot;:1,&quot;title&quot;:&quot;Mr&quot;,&quot;name&quot;:&quot;Rthnayaka Mudiyanselege Salitha Nuwan Rathnayaka&quot;,&quot;last_name&quot;:&quot;Rathnayaka&quot;,&quot;name_with_initial&quot;:&quot;RMSNR Rathnayaka&quot;,&quot;contact_no_one&quot;:&quot;0717109271&quot;,&quot;contact_no_two&quot;:&quot;0717109271&quot;,&quot;address_one&quot;:&quot;Maharagama&quot;,&quot;address_two&quot;:&quot;Samadhi Mawatha, Peradeniya&quot;,&quot;remarks&quot;:&quot;Testing&quot;,&quot;black_list_remark&quot;:null,&quot;status&quot;:1,&quot;deleted_at&quot;:null,&quot;created_at&quot;:&quot;2024-01-26T11:02:15.000000Z&quot;,&quot;updated_at&quot;:&quot;2024-01-26T11:02:15.000000Z&quot;,&quot;branch&quot;:{&quot;id&quot;:1,&quot;code&quot;:&quot;UH&quot;,&quot;name&quot;:&quot;Uhana&quot;,&quot;branch_manager_id&quot;:1,&quot;contact_no&quot;:&quot;0777666478&quot;,&quot;latitude&quot;:7.01,&quot;longitude&quot;:7.25,&quot;address&quot;:&quot;Uhana, Ampara&quot;,&quot;deleted_at&quot;:null,&quot;created_at&quot;:&quot;2024-01-25T05:26:55.000000Z&quot;,&quot;updated_at&quot;:&quot;2024-01-25T05:26:55.000000Z&quot;}}">Edit</button>  <button data-bs-toggle="modal" data-bs-target="#loanApproveRejectModal" class="btn btn-danger btn-sm btn-reject my-1" data-id="4">Blacklist</button> </td></tr></tbody>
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

        function handleBlacklist(url, data) {
            Swal.fire({
                    html: '<div class="mt-3">' +
                         '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px"></lord-icon>' +
                         '<div class="mt-4 pt-2 fs-15">' + '<h4>Are you Sure You want to Blacklist this Record ?</h4>' + '</div>' + '</div>',
                showCancelButton: true,
                confirmButtonClass: 'btn btn-primary w-xs me-2 mb-1',
                confirmButtonText: 'Yes, Blacklist It!',
                cancelButtonClass: 'btn btn-danger w-xs mb-1',
                buttonsStyling: false,
                showCloseButton: true
            }).then(function (confirm) {
                if (confirm.isConfirmed) {
                    $.ajax({
                        url: url,
                        type: 'POST',
                        dataType: 'json',
                        data: data,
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
        }

        $(document).on('click', '.btn-reject', function() {
                try {
                    var data = $(this).data('id');
                    $('#customer_id').val(data);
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
                    // Set the form action dynamically
                    $('#submitForm');
                    // Populate form fields with data
                    $('#code').val(data.code);
                        $('#nic').val(data.nic)
                        $('#branch_id').val(data.branch_id)
                        $('#title').val(data.title)
                        $('#name').val(data.name)
                        $('#last_name').val(data.last_name)
                        $('#contact_no_one').val(data.contact_no_one)
                        $('#contact_no_two').val(data.contact_no_two)
                        $('#address_one').val(data.address_one)
                        $('#address_two').val(data.address_two)
                        $('#remarks').val(data.remarks)
                } catch (error) {
                    console.error('Error parsing JSON:', error);
                }
            });
    </script>
@endsection
