ck@extends('layouts.master')
@section('title')
    Add PDC Security
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Forms
        @endslot
        @slot('title')
            Add PDC Security
        @endslot
    @endcomponent
    <!-- Varying modal content -->
    <div class="modal fade" data-bs-backdrop="static" id="varyingcontentModal" tabindex="-1"
         aria-labelledby="varyingcontentModalLabel" aria-hidden="true" data-bs-focus="false">
        <div class="modal-dialog modal-xl">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="varyingcontentModalLabel">Add PDC Security</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body m-2">
                    <form id="submitForm" method="POST" action="{{ route('leasing.leasing_pdc_security.store') }}">
                        @csrf
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Facility Code <span
                                            class="text-danger"> *</span> :</label>
                                    <input type="text" class="form-control" name="loan_code" id="loan_code"
                                           placeholder="Facility Code">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Customer Name :</label>
                                    <input type="text" class="form-control" name="name" id="name" readonly
                                           placeholder="Customer Name">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="message-text" class="col-form-label">Type <span
                                            class="text-danger"> *</span>:</label>
                                    <select name="type" id="type" class="form-control js-select2">
                                        <option value=""> Choose</option>
                                        <option value="cheque">Cheque</option>
                                        <option value="cr_book">CR Book</option>
                                        <option value="deed">Deed</option>
                                    </select>
                                </div>
                            </div>

                            <fieldset class="col-md-12 is_cheque" style="display: none">
                                <fieldset class="mt-3">
                                    <div class="row mt-4 text-end">
                                        <div class="col-md-12">
                                            <button type="button" class="btn btn-sm btn-success" id="addFormSet"><i
                                                    class="ri ri-add-fill"></i></button>
                                        </div>
                                    </div>
                                    <div id="formSetsContainer">
                                        <div class="form-set">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="cheque_no" class="col-form-label">Cheque No. <span
                                                                class="text-danger">*</span>:</label>
                                                        <input type="number" class="form-control" name="cheque_no[]"
                                                               id="cheque_no" placeholder="Cheque No">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="bank" class="col-form-label">Bank <span
                                                                class="text-danger">*</span>:</label>
                                                        <select name="bank_id[]" class="form-control js-select2 bank">
                                                            <option value=""> Choose</option>
                                                            {{-- Option values populated dynamically --}}
                                                        </select>
                                                    </div>
                                                </div>
                                                <!-- Add more fields as needed -->
                                                <div class="col-md-12">
                                                    <hr class="mt-2">
                                                    <div class="form-group mt-3">
                                                        <label class="form-check-label mb-2">Cheque Status:</label>
                                                        <div
                                                            class="form-check form-switch form-check-right d-flex align-items-center">
                                                            <label class="form-check-label" style="margin-right: 20px;">Blank</label>
                                                            <input class="form-check-input" type="checkbox"
                                                                   name="cheque_status[]" value="blank">
                                                            <label class="form-check-label" style="margin-left: 50px;">Dated</label>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="cheque_date" class="col-form-label">Cheque Date
                                                            <span class="text-danger">*</span>:</label>
                                                        <input type="text" class="form-control datepicker"
                                                               name="cheque_date[]" placeholder="Cheque Date">
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-group">
                                                        <label for="ownership" class="col-form-label">Ownership <span
                                                                class="text-danger">*</span>:</label>
                                                        <select name="ownership[]" class="form-control js-select2">
                                                            <option value=""> Choose</option>
                                                            <option value="own">Own</option>
                                                            <option value="guarantor">Guarantor</option>
                                                            <option value="third-party">Third Party</option>
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <hr class="border-bottom border-3 border-dark">
                                        </div>
                                    </div>
                                </fieldset>
                            </fieldset>
                        </div>
                        <div class="col-md-6 book_date" style="display: none">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Book Date <span
                                        class="text-danger"> *</span> :</label>
                                <input type="text" class="form-control" data-provider="flatpickr"
                                       data-date-format="Y-m-d" name="book_date" id="book_date"
                                       placeholder="Book Date">
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-group">
                                <label for="message-text" class="col-form-label">Reference Details<span
                                        class="text-danger"> *</span> :</label>
                                <textarea name="reference_details" id="reference_details" cols="30"
                                          class="form-control"
                                          rows="10"></textarea>
                            </div>
                        </div>
                        <div class="modal-footer mt-2">
                            <button type="button" class="btn btn-danger" data-bs-dismiss="modal">Close</button>
                            <button type="button" class="btn btn-primary save-btn" id="submitFormBtn">Save</button>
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
                    <h4 class="card-title mb-0 flex-grow-1">PDC Security</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    {{--                    @can('create-role')--}}
                    <div class="hstack gap-2 mb-2 flex-wrap">
                        <button type="button" class="btn btn-primary add-new">Add PDC Security
                        </button>
                    </div>
                    {{--                    @endcan--}}
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col" rowspan="2">#</th>
                            <th scope="col" style="text-transform: capitalize" rowspan="2">Facility code</th>
                            <th scope="col" style="text-transform: capitalize" rowspan="2">Name</th>
                            <th scope="col" style="text-transform: capitalize" rowspan="2">type</th>
                            <th scope="col" style="text-transform: capitalize; text-align: center" colspan="5">Cheque
                                Details
                            </th>
                            <th scope="col" style="text-transform: capitalize" rowspan="2">Book Date</th>
                            <th scope="col" style="text-transform: capitalize" rowspan="2">Reference Details</th>
                            <th scope="col" rowspan="2">Action</th>
                        </tr>
                        <tr>
                            <th style="text-transform: capitalize">Cheque No.</th>
                            <th style="text-transform: capitalize">Bank</th>
                            <th style="text-transform: capitalize">Cheque Status</th>
                            <th style="text-transform: capitalize">Cheque Date</th>
                            <th style="text-transform: capitalize">Ownership</th>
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
        $(document).ready(function () {
            function initializeSelect2(element) {
                $(element).select2();
            }

            initializeSelect2('.js-select2');

            $('#addFormSet').click(function () {
                var clone = $('.form-set:first').clone();
                clone.find(':input').val('');

                var removeButton = $('<div class="col-md-12 text-end mt-3"><button type="button" class="btn btn-sm btn-danger removeFormSet"><i class="ri ri-subtract-fill"></i></button></div>');
                clone.find('.row').append(removeButton);
                removeButton.show();
                $('#formSetsContainer').append(clone);

                clone.find('.js-select2').each(function () {
                    initializeSelect2(this);
                });

                clone.find('.js-select2').val(null).trigger('change');
            });

            $('#formSetsContainer').on('click', '.removeFormSet', function () {
                $(this).closest('.form-set').remove();
            });
        });


        $(function () {
            var table = $('.data-table').DataTable({
                dom: '<"top"lBf>rt<"bottom"ip><"clear">',
                buttons: [
                    'copy', 'csv', 'excel', 'pdf', 'print'
                ],
                processing: true,
                serverSide: true,
                ajax: "",
                columns: [
                    {data: 'id', name: 'id'},
                    {data: 'facility.facility_code', name: 'facility.facility_code'},
                    {data: 'customer.name_with_initial', name: 'customer.name_with_initial'},
                    {
                        data: 'type', name: 'type',
                        render: function (data) {
                            return data ? data.replace(/_/g, ' ') : '-';
                        }
                    },
                    {
                        data: 'cheque_no', name: 'cheque_no',
                        render: function (data) {
                            return data ? data : '-';
                        }
                    },
                    {
                        data: 'bank.bank_name', name: 'bank.bank_name',
                        render: function (data) {
                            return data ? data : '-';
                        }
                    },
                    {
                        data: 'cheque_status', name: 'cheque_status',
                        render: function (data) {
                            return data ? data : '-';
                        }
                    },
                    {
                        data: 'cheque_date', name: 'cheque_date',
                        render: function (data) {
                            return data ? data : '-';
                        }
                    },
                    {
                        data: 'ownership', name: 'ownership',
                        render: function (data) {
                            return data ? data : '-';
                        }
                    },
                    {
                        data: 'book_date', name: 'book_date',
                        render: function (data) {
                            return data ? data : '-';
                        }
                    },
                    {data: 'reference_details', name: 'reference_details'},
                    {
                        data: 'action',
                        name: 'action'
                    },
                ],
            });
        });

        function chooseType(type) {
            switch (type) {
                case 'cheque': {
                    $('.is_cheque').show(1000);
                    $('.book_date').hide(1000);
                    $('#book_date').val('');
                    break;
                }
                case 'cr_book': {
                    $('.is_cheque').hide(1000);
                    $('.book_date').show(1000);
                    $('#bank').val('');
                    $('#cheque_no').val('');
                    $('#cheque_date').val('');
                    $('#ownership').val('');
                    break;
                }
                case 'deed': {
                    $('.is_cheque').hide(1000);
                    $('.book_date').hide(1000);
                    $('#bank').val('');
                    $('#cheque_no').val('');
                    $('#cheque_date').val('');
                    $('#ownership').val('');
                    $('#book_date').val('');
                    break;
                }
            }
        }

        $('#type').change(function (e) {
            e.preventDefault();
            chooseType($(this).val());
        });

        $('#cheque_status').change(function (e) {
            if ($(this).is(':checked')) {
                $(this).val('dated');
            } else
                $(this).val('blank');
        });

        $(document).on('click', '.add-new', function () {
            $('.book_date').hide(1000);
            $('.is_cheque').hide(1000);
            $('#type').val('').trigger('change');
            $('#bank').val('').trigger('change');
            $('#cheque_no').val('');
            $('#cheque_date').val('');
            $('#ownership').val('').trigger('change');
            $('#book_date').val('');
            $('#submitForm').attr('method', 'POST');
            $('#submitForm').find('input[name="_method"]').remove();
            $('#submitForm').attr('action', '{{ route('leasing.leasing_pdc_security.store') }}');
            $('#varyingcontentModal').on('shown.bs.modal', function () {
                $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
            });
            $('#submitForm')[0].reset();
            $('#submitForm').find('.is-invalid').removeClass('is-invalid');
            $('#submitForm').find('.invalid-feedback').remove();
            $('.modal-title').text('Create New PDC Security');
            $('#varyingcontentModal').modal('show');
            $('.save-btn').removeClass('btn-success').text('Add');
        });

        $(document).ready(function () {
            $('#loan_code').on('change', function (event) {
                var code = $(this).val();
                $('#name').val('');
                $.ajax({
                    type: 'GET',
                    url: '{{route('leasing.get_customer_detail_name')}}',
                    dataType: 'json',
                    data: {
                        code: code,
                    },
                    success: function (response) {
                        $('#name').val(response.data.name_with_initial + ' - ' + response.data.nic);
                        var select = $('.bank');
                        select.empty();
                        select.append('<option value="">--Select One--</option>');
                        $.each(response.bank, function (index, option) {
                            select.append('<option value="' + option.id + '">' + option.bank_code + " - " + option.bank_name + '</option>');
                        });
                        select.trigger('change');
                    }, error: function (xhr, status, error) {
                        $('#name').val('');
                        if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON.message;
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
                                $('#name').val('');
                                $('#loan_code').val('');
                                // location.reload();
                            });
                        }
                    }
                });
            });
        });
        $(document).on('click', '.btn-show', function () {
            try {
                $('#submitForm')[0].reset();
                $('.modal-footer').hide();
                $('.modal-title').text('Show PDC Security');
                $('.save-btn').removeClass('btn-success').text('Add');
                var id = $(this).data('data');
                $.ajax({
                    type: 'GET',
                    url: '{{route('leasing.leasing_pdc_security.show','')}}/' + id,
                    dataType: 'json',
                    success: function (response) {
                        $('#varyingcontentModal').on('shown.bs.modal', function () {
                            $(this).find('input, select, textarea, button.save-button').prop('disabled', true);
                        });
                        chooseType(response.type);
                        if (response.cheque_status == "dated") {
                            $('#cheque_status').prop('checked', true);
                        }
                        $('#loan_code').val(response.facility.facility_code).trigger('change');
                        $('#name').val(response.customer.name_with_initial);
                        $('#cheque_no').val(response.cheque_no);
                        setTimeout(function () {
                            $('#bank').val(response.bank_id).trigger('change');
                        }, 500);
                        $('#type').val(response.type).trigger('change');
                        $('#cheque_date').val(response.cheque_date);
                        $('#ownership').val(response.ownership).trigger('change');
                        $('#book_date').val(response.book_date);
                        $('#reference_details').val(response.reference_details);
                    },
                    error: function (xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });
        $(document).on('click', '.btn-edit', function () {
            try {
                $('#varyingcontentModal').on('shown.bs.modal', function () {
                    $(this).find('input, select, textarea, button.save-button').prop('disabled', false);
                });
                $('.modal-title').text('Edit PDC Security');
                $('#submitForm')[0].reset();
                $('.modal-footer').show();
                $('.save-btn').addClass('btn-success').text('Update');
                var id = $(this).data('data');
                $('#submitForm').attr('method', 'POST');
                $('#submitForm').append('<input type="hidden" name="_method" value="PUT">');
                // Set the form action dynamically
                $('#submitForm').attr('action', '{{ route('leasing.leasing_pdc_security.update','') }}/' + id);
                $.ajax({
                    type: 'GET',
                    url: '/leasing/pdc-security/' + id + '/edit',
                    dataType: 'json',
                    success: function (response) {
                        chooseType(response.type);
                        chooseType(response.type);
                        if (response.cheque_status == "dated") {
                            $('#cheque_status').prop('checked', true);
                            $('#cheque_status').val('dated');
                        }
                        $('#loan_code').val(response.facility.facility_code).trigger('change');
                        $('#name').val(response.customer.name_with_initial);
                        $('#cheque_no').val(response.cheque_no);
                        setTimeout(function () {
                            $('#bank').val(response.bank_id).trigger('change');
                        }, 500);
                        $('#type').val(response.type).trigger('change');
                        $('#cheque_date').val(response.cheque_date);
                        $('#ownership').val(response.ownership).trigger('change');
                        $('#book_date').val(response.book_date);
                        $('#reference_details').val(response.reference_details);
                    }, error: function (xhr, status, error) {
                        console.error('AJAX Error:', error);
                    }
                });
            } catch (error) {
                console.error('Error:', error);
            }
        });
    </script>
@endsection
