<script src="https://code.jquery.com/jquery-3.6.0.min.js"
    integrity="sha256-/xUj+3OJU5yExlq6GSYGSHk7tPXikynS7ogEvDej/m4=" crossorigin="anonymous"></script>
<script src="{{ URL::asset('build/js/app.js') }}"></script>
<script src="{{ URL::asset('build/libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/simplebar/simplebar.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/node-waves/waves.min.js') }}"></script>
<script src="{{ URL::asset('build/libs/feather-icons/feather.min.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/plugins/lord-icon-2.1.0.js') }}"></script>
<script src="{{ URL::asset('build/js/plugins.js') }}"></script>
<script src="{{ URL::asset('build/js/pages/form-wizard.init.js') }}"></script>
<script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<!-- Include SweetAlert from CDN -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.16.6/dist/sweetalert2.all.min.js" aria-hidden="true"></script>

<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.5/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.5/js/dataTables.bootstrap5.min.js"></script>

<!-- DataTables Buttons -->
<script src="https://cdn.datatables.net/buttons/2.4.1/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.bootstrap5.min.js"></script>

<!-- Dependencies for Export Buttons -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.html5.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.4.1/js/buttons.print.min.js"></script>

{{-- SEARCHABLE DROPDOWN CDN --}}
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.12.9/umd/popper.min.js"
    integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous">
</script>
<script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.0.0/js/bootstrap.min.js"
    integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous">
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-select/1.13.3/js/bootstrap-select.js"></script>
{{-- END OF  SEARCHABLE DROPDOWN CDN --}}
<script>
    $(document).ready(function() {
        $('label').each(function() {
            var label = $(this);
            var inputId = label.attr('for');
            var placeholderText = label.contents().filter(function() {
                return this.nodeType === 3; // Only get the text node
            }).text().trim().replace(/\s*:\s*$/, ''); // Remove colon and trailing whitespace

            $('#' + inputId).attr('placeholder', placeholderText.trim());
        });
    });

    document.addEventListener("DOMContentLoaded", function() {
        // Select all elements with data-bs-backdrop="static"
        var elements = document.querySelectorAll('[data-bs-backdrop="static"]');

        // Iterate through the selected elements and add the data-bs-focus="false" attribute
        elements.forEach(function(element) {
            element.setAttribute('data-bs-focus', 'false');
        });
    });

    function resetFormAndErrors(modalId, saveBtnId) {
        $('#submitForm')[0].reset();
        $('#submitForm').find('.is-invalid').removeClass('is-invalid');
        $('#submitForm').find('.invalid-feedback').remove();
        $(saveBtnId).removeClass('btn-success').text('Add');
        $(modalId).modal('hide');
        $(modalId).modal('show');
        $('.modal-title').removeClass('modelTitle');
    }

    $(document).on('click', '#addButton', function(e) {
        resetFormAndErrors('.createModel', '#saveBtn');
    });
</script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    function resetFormAndErrors(modalId, saveBtnId) {
        $('#submitForm')[0].reset();
        $('#submitForm').find('.is-invalid').removeClass('is-invalid');
        $('#submitForm').find('.invalid-feedback').remove();
        $(saveBtnId).removeClass('btn-success').text('Add');
        $(modalId).modal('hide');
        $(modalId).modal('show');
        $('.modal-title').removeClass('modelTitle');
    }

    $(document).on('click', '.add-new', function(e) {
        $('.js-select2').select2({
            width: '100%', // Ensure the dropdown takes the full width
            placeholder: "Search Or Choose", // Set a placeholder if needed
            allowClear: true // Allow clearing the selection
        });
        let modal = $('#varyingcontentModalLabel');
        let currentText = modal.text();

        if (currentText.includes('Edit')) {
            modal.text(currentText.replace('Edit', 'Create'));
        }
        if (currentText.includes('Show')) {
            modal.text(currentText.replace('Show', 'Create'));
        }
        $('#submitForm')[0].reset();
        $('#submitForm').find('.is-invalid').removeClass('is-invalid');
        $('#submitForm').find('.invalid-feedback').remove();
        $('.modal-footer').show();
        resetFormAndErrors('.createModel', '.save-button');
    });

    $(document).ready(function() {
        // Initialize Select2 on elements with class 'js-select2'
        $('.js-select2').select2({
            width: '100%', // Ensure the dropdown takes the full width
            placeholder: "Search Or Choose", // Set a placeholder if needed
            allowClear: true // Allow clearing the selection
        });
    });

    $('.btn-close').click(function() {
        $('#submitForm')[0].reset();
        $('#submitForm').find('.is-invalid').removeClass('is-invalid');
        $('#submitForm').find('.invalid-feedback').remove();
    });

    document.addEventListener('DOMContentLoaded', function() {
        let table = new DataTable('#dataTable', {
            dom: '<"top"lBf>rt<"bottom"ip><"clear">',
            buttons: [
                'copy', 'csv', 'excel', 'print', 'pdf'
            ],
            "fixedHeader": true,
            "pagingType": "full_numbers",
            // "scrollX": true
        });
    });

    $('.btnEdit').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id')
        $.ajax({
            url: '/admin/branches/' + id + '/edit',
            method: 'get',
            dataType: 'json',
            success: function(res) {
                console.log(res.province);
                $('#frmVillage').hide();
                $('#frmEditVillage').show();
                $('#editProvince').val(res.province_id);
                $('#editDistrict').val(res.district_id);
                $('#editCity_id').val(res.city_id);
                $('#editVillageName').val(res.village_name)
                $('#editVillageCode').val(res.village_code)
                $('#editId').val(res.id);
            },
            error: function(res) {
                console.log('error');
                console.log(res);
            }
        });
    });

    $('.btnDelete').on('click', function(e) {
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
        }).then(function(confirm) {
            if (confirm.isConfirmed) {
                $.ajax({
                    url: '/admin/branches/' + id,
                    type: 'DELETE',
                    dataArray: 'json',
                    data: {
                        id: id,
                        _token: "{{ csrf_token() }}"
                    },
                    success: function(result) {
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon>' +
                                '<div class="mt-4 pt-2 fs-15">' +
                                '<h4>Successfully Deleted !</h4>' +
                                '<p class="text-muted mx-4 mb-0"></p>' + '</div>' +
                                '</div>',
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
                    error: function(result) {
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px"></lord-icon>' +
                                '<div class="mt-4 pt-2 fs-15">' +
                                '<p class="text-muted mx-4 mb-0">' + result
                                .message + '</p>' +
                                '</div>' + '</div>',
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

    $(document).on('click', '.btn-payment', function() {
        $('#remark').val('');
    });

    $('#submitForm').submit(function(e) {
        e.preventDefault();
        // Clear previous error messages and styling
        //  $('.text-danger').remove();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        var formData = new FormData(this);
        var url = $(this).attr('action');
        var id = $('#hidId').val();

        $.ajax({
            url: url,
            method: 'POST',
            dataType: 'json',
            data: formData,
            cache: false,
            contentType: false,
            processData: false,
            success: function(response) {
                Swal.fire({
                    html: '<div class="mt-3">' +
                        '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon>' +
                        '<div class="mt-4 pt-2 fs-15">' + '<h4>Well done !</h4>' +
                        '<p class="text-muted mx-4 mb-0">' + response.message + '</p>' +
                        '</div>' + '</div>',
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
            error: function(xhr, status, error) {
                if (xhr.status === 422) {
                    // Handle validation errors
                    var errors = xhr.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            // Check if the key is an array field
                            if (key.includes('.')) {
                                var parts = key.split('.');
                                var fieldName = parts[0] + '[]';
                                var index = parts[1];
                                var inputField = $('[name="' + fieldName + '"]').eq(index);
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                            } else {
                                // For non-array fields
                                var inputField = $('[name="' + key + '"]');
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                            }
                        });
                    }
                } else if (xhr.status === 500) {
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
            },
        });
    });

    $("#submitFormBtn").click(function() {
        $('.spinner-border').show();
        $('#submitFormBtn').hide();
        // Clear previous error messages and styling
        // $('.text-danger').remove();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        // Get the native DOM element using document.getElementById
        var formData = new FormData(document.getElementById('submitForm'));

        $.ajax({
            type: 'POST',
            url: $('#submitForm').attr('action'),
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.cashier_closed) {
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                            'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                            '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                            '<h4>Well done !</h4>' +
                            '<p class="text-muted mx-4 mb-0">' + response.message +
                            '!</p>' +
                            '</div>' +
                            '</div>',
                        showCancelButton: true,
                        showConfirmButton: false,
                        cancelButtonClass: 'btn btn-primary w-xs mb-1',
                        cancelButtonText: 'OK',
                        buttonsStyling: false,
                        showCloseButton: true
                    }).then(() => {
                        $('.spinner-border').hide();
                        window.location.href = response.next_path;
                    });
                } else if (response.next) {
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                            'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                            '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                            '<h4>Well done !</h4>' +
                            '<p class="text-muted mx-4 mb-0">' + response.message +
                            '!</p>' +
                            '</div>' +
                            '</div>',
                        showCancelButton: true,
                        showConfirmButton: false,
                        cancelButtonClass: 'btn btn-primary w-xs mb-1',
                        cancelButtonText: 'OK',
                        buttonsStyling: false,
                        showCloseButton: true,
                        footer: '<a href="' + response.next_path + '?' + response
                            .next_param_name + '=' + response.next_param_value + '" ' +
                            response.next_attribute + '="' + response.next_value +
                            '">Next Process - ' + response.next_process_name + '</a>'
                    }).then(() => {
                        $('.spinner-border').hide();
                        location.reload();
                    });

                } else {
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                            'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                            '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                            '<h4>Well done !</h4>' +
                            '<p class="text-muted mx-4 mb-0">' + response.message +
                            '!</p>' +
                            '</div>' +
                            '</div>',
                        showCancelButton: true,
                        showConfirmButton: false,
                        cancelButtonClass: 'btn btn-primary w-xs mb-1',
                        cancelButtonText: 'OK',
                        buttonsStyling: false,
                        showCloseButton: true
                    }).then(() => {
                        $('.spinner-border').hide();
                        location.reload();
                    });
                }

            },
            error: function(xhr, status, error) {
                $('.spinner-border').hide();
                $('#submitFormBtn').show();
                if (xhr.status === 422) {
                    // Handle validation errors
                    var errors = xhr.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            // Check if the key is an array field
                            if (key.includes('.')) {
                                var parts = key.split('.');
                                var fieldName = parts[0] + '[]';
                                var index = parts[1];

                                console.log(fieldName);

                                if (fieldName === 'category_id[]') {
                                    var inputField = $('[name="' + fieldName + '"]');
                                    inputField.addClass('is-invalid');
                                    inputField.closest('.form-group').append(
                                        '<div class="invalid-feedback">' + value[0] +
                                        '</div>'
                                    );
                                } else {
                                    var inputField = $('[name="' + fieldName + '"]').eq(
                                        index);
                                    inputField.addClass('is-invalid');
                                    inputField.closest('.form-group').append(
                                        '<div class="invalid-feedback">' + value[0] +
                                        '</div>'
                                    );
                                }
                                // branch to branch gl account assign
                                if (parts[0] === 'to_branch_id') {
                                    let rowNumber = parseInt(parts[1]) + 1;
                                    console.log('rowNumber', rowNumber);
                                    $(`#gl_error_${rowNumber}`).text(value[0]);
                                }
                            } else {
                                // For non-array fields
                                var inputField = $('[name="' + key + '"]');
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                            }
                        });
                    }
                } else if (xhr.status === 500) {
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
            },
            complete: function() {

            }
        });
    });

    $("#cashFormBtn").click(function() {
        $('.spinner-border').show();
        $('#cashFormBtn').hide();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        var formData = new FormData(document.getElementById('submitForm'));

        $.ajax({
            type: 'POST',
            url: $('#submitForm').attr('action'),
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function(response) {
                if (response.next) {
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                            'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                            '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                            '<h4>Well done !</h4>' +
                            '<p class="text-muted mx-4 mb-0">' + response.message +
                            '!</p>' +
                            '</div>' +
                            '</div>',
                        showCancelButton: true,
                        showConfirmButton: false,
                        cancelButtonClass: 'btn btn-primary w-xs mb-1',
                        cancelButtonText: 'OK',
                        buttonsStyling: false,
                        showCloseButton: true,
                        footer: '<a href="' + response.next_path + '?' + response
                            .next_param_name + '=' + response.next_param_value +
                            '">Next Process - ' + response.next_process_name + '</a>'
                    }).then(() => {
                        $('.spinner-border').hide();
                        $('#varyingcontentModal').modal('hide');
                        $('#cashFormBtn').show();
                        $('#remark').val('');
                        $('#payment_type').val('').trigger('change');

                        var table = $('.data-table').DataTable();
                        table.row('#rowId').remove().draw();
                    });

                } else {
                    Swal.fire({
                        html: '<div class="mt-3">' +
                            '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                            'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                            '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                            '<h4>Well done !</h4>' +
                            '<p class="text-muted mx-4 mb-0">' + response.message +
                            '!</p>' +
                            '</div>' +
                            '</div>',
                        showCancelButton: true,
                        showConfirmButton: false,
                        cancelButtonClass: 'btn btn-primary w-xs mb-1',
                        cancelButtonText: 'OK',
                        buttonsStyling: false,
                        showCloseButton: true
                    }).then(() => {
                        $('.spinner-border').hide();
                        $('#varyingcontentModal').modal('hide');
                        $('#cashFormBtn').show();
                        $('#remark').val('');
                        $('#payment_type').val('').trigger('change');

                        var table = $('.data-table').DataTable();
                        table.row('#rowId').remove().draw();
                    });
                }

            },
            error: function(xhr, status, error) {
                $('.spinner-border').hide();
                $('#submitFormBtn').show();
                if (xhr.status === 422) {
                    var errors = xhr.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            if (key.includes('.')) {
                                var parts = key.split('.');
                                var fieldName = parts[0] + '[]';
                                var index = parts[1];
                                var inputField = $('[name="' + fieldName + '"]').eq(index);
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                                $('#cashFormBtn').show();
                            } else {
                                var inputField = $('[name="' + key + '"]');
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                                $('#cashFormBtn').show();
                            }
                        });
                    }
                } else if (xhr.status === 500) {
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
                        $('#cashFormBtn').show();
                    });
                }
            },
            complete: function() {

            }
        });
    });

    $("#submitFormBtn2").click(function() {
        // Clear previous error messages and styling
        // $('.text-danger').remove();
        alert('Please');
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        // Get the native DOM element using document.getElementById
        var formData = new FormData(document.getElementById('submitForm2'));

        $.ajax({
            type: 'POST',
            url: $('#submitForm2').attr('action'),
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function(response) {
                Swal.fire({
                    html: '<div class="mt-3">' +
                        '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                        'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                        '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                        '<h4>Well done !</h4>' +
                        '<p class="text-muted mx-4 mb-0">' + response.message + '!</p>' +
                        '</div>' +
                        '</div>',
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
            error: function(xhr, status, error) {
                if (xhr.status === 422) {
                    // Handle validation errors
                    var errors = xhr.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            // Check if the key is an array field
                            if (key.includes('.')) {
                                var parts = key.split('.');
                                var fieldName = parts[0] + '[]';
                                var index = parts[1];
                                var inputField = $('[name="' + fieldName + '"]').eq(index);
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                            } else {
                                // For non-array fields
                                var inputField = $('[name="' + key + '"]');
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                            }
                        });
                    }
                } else if (xhr.status === 500) {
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
            },
            complete: function() {

            }
        });
    });

    $("#submitFormBtnReject").click(function() {
        // Clear previous error messages and styling
        $('.text-danger').remove();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        // Get the native DOM element using document.getElementById
        var formData = new FormData(document.getElementById('submitFormReject'));

        $.ajax({
            type: 'POST',
            url: $('#submitFormReject').attr('action'),
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function(response) {
                Swal.fire({
                    html: '<div class="mt-3">' +
                        '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                        'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                        '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                        '<h4>Well done !</h4>' +
                        '<p class="text-muted mx-4 mb-0">' + response.message + '!</p>' +
                        '</div>' +
                        '</div>',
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
            error: function(xhr, status, error) {
                if (xhr.status === 422) {
                    // Handle validation errors
                    var errors = xhr.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            // Check if the key is an array field
                            if (key.includes('.')) {
                                var parts = key.split('.');
                                var fieldName = parts[0] + '[]';
                                var index = parts[1];
                                var inputField = $('[name="' + fieldName + '"]').eq(index);
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                            } else {
                                // For non-array fields
                                var inputField = $('[name="' + key + '"]');
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                            }
                        });
                    }
                } else if (xhr.status === 500) {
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
            },
            complete: function() {

            }
        });
    });

    function handleDelete(url, data) {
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
        }).then(function(confirm) {
            if (confirm.isConfirmed) {
                $.ajax({
                    url: url,
                    type: 'DELETE',
                    dataType: 'json',
                    data: data,
                    success: function(result) {
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon>' +
                                '<div class="mt-4 pt-2 fs-15">' +
                                '<h4>Successfully Deleted !</h4>' +
                                '<p class="text-muted mx-4 mb-0"></p>' + '</div>' +
                                '</div>',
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
                    error: function(xhr, status, error) {
                        if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON
                                .message; // Assuming the server sends an error message in the response
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                                    '<h4>' +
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
                    },
                });
            }
        });
    }

    function date_format(data) {

        var date = new Date(data);
        var day = String(date.getDate()).padStart(2, '0');
        var month = String(date.getMonth() + 1).padStart(2, '0');
        var year = date.getFullYear();
        var hours = String(date.getHours()).padStart(2, '0');
        var minutes = String(date.getMinutes()).padStart(2, '0');
        var seconds = String(date.getSeconds()).padStart(2, '0');
        return `${year}-${month}-${day} ${hours}:${minutes}:${seconds}`;
    }

    //data table number values to currency format
    function number_format(value) {
        return parseFloat(value).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2
        });
    }

    $("#submitFormBtnApproved").click(function() {
        // Clear previous error messages and styling
        $('.text-danger').remove();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();
        $('.spinner-border-2').show();
        $('#submitFormBtnApproved').hide();
        // Get the native DOM element using document.getElementById
        var formData = new FormData(document.getElementById('submitFormApproved'));

        $.ajax({
            type: 'POST',
            url: $('#submitFormApproved').attr('action'),
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function(response) {
                // console.log("----------------");
                // console.log(response.data.customer_full_name);
                // console.log("----------------");
                // console.log(response.data.customer_name_with_initial);
                // console.log("----------------");
                // console.log(response.data.customer_nic);
                // console.log("----------------");
                // console.log(response.data.customer_dob);
                // console.log("----------------");
                // console.log(response.data.customer_mobile_no);
                // console.log("----------------");
                // console.log(response.data.customer_address);
                // console.log("----------------");
                // console.log(response.data.account_number);
                // console.log("----------------");
                // console.log(response.data.account_opening_date);
                // console.log("----------------");
                // console.log(response.data.account_type);
                // console.log("----------------");
                // console.log(response.data.product_name);
                // console.log("----------------");
                Swal.fire({
                    html: '<div class="mt-3">' +
                        '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                        'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                        '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                        '<h4>Well done !</h4>' +
                        '<p class="text-muted mx-4 mb-0">' + response.message + '!</p>' +
                        '</div>' +
                        '</div>',
                    showCancelButton: true,
                    showConfirmButton: false,
                    cancelButtonClass: 'btn btn-primary w-xs mb-1',
                    cancelButtonText: 'OK',
                    buttonsStyling: false,
                    showCloseButton: true
                }).then(() => {
                    $('.spinner-border-2').hide();
                    $('#submitFormBtnApproved').show();
                    //location.reload();

                    const params = new URLSearchParams({

                        account_number: response.data.account_number,
                        account_opening_date: response.data.account_opening_date,
                        account_type: response.data.account_type,
                        account_product: response.data.product_name,
                        customer_full_name: response.data.customer_full_name,
                        customer_name_with_initial: response.data.customer_name_with_initial,
                        customer_nic: response.data.customer_nic,
                        customer_dob: response.data.customer_dob,
                        customer_mobile_no: response.data.customer_mobile_no,
                        customer_address: response.data.customer_address
                    });

                    const newWindow = window.open(
                        `savings_pass_book_update?${params.toString()}`, '_blank');


                    const timer = setInterval(() => {
                        if (newWindow.closed) {
                            clearInterval(timer);
                            location.reload();
                        }
                    }, 500);
                });
            },
            error: function(xhr, status, error) {
                $('.spinner-border-2').hide();
                $('#submitFormBtnApproved').show();
                if (xhr.status === 422) {
                    // Handle validation errors
                    var errors = xhr.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            // Check if the key is an array field
                            if (key.includes('.')) {
                                var parts = key.split('.');
                                var fieldName = parts[0] + '[]';
                                var index = parts[1];
                                var inputField = $('[name="' + fieldName + '"]').eq(index);
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                            } else {
                                // For non-array fields
                                var inputField = $('[name="' + key + '"]');
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                            }
                        });
                    }
                } else if (xhr.status === 500) {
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
            },
            complete: function() {

            }
        });
    });
    $("#submitFormBtnReject").click(function() {

        $('.spinner-border-3').show();
        $('#submitFormBtnReject').hide();
        // Clear previous error messages and styling
        $('.text-danger').remove();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        // Get the native DOM element using document.getElementById
        var formData = new FormData(document.getElementById('submitFormReject'));

        $.ajax({
            type: 'POST',
            url: $('#submitFormReject').attr('action'),
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function(response) {
                Swal.fire({
                    html: '<div class="mt-3">' +
                        '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                        'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                        '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                        '<h4>Well done !</h4>' +
                        '<p class="text-muted mx-4 mb-0">' + response.message + '!</p>' +
                        '</div>' +
                        '</div>',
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
            error: function(xhr, status, error) {
                $('.spinner-border-3').hide();
                $('#submitFormBtnReject').show();
                if (xhr.status === 422) {
                    // Handle validation errors
                    var errors = xhr.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            // Check if the key is an array field
                            if (key.includes('.')) {
                                var parts = key.split('.');
                                var fieldName = parts[0] + '[]';
                                var index = parts[1];
                                var inputField = $('[name="' + fieldName + '"]').eq(index);
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                            } else {
                                // For non-array fields
                                var inputField = $('[name="' + key + '"]');
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                            }
                        });
                    }
                } else if (xhr.status === 500) {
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
            },
            complete: function() {

            }
        });
    });
    $("#submitFormBtnClose").click(function() {
        // Clear previous error messages and styling
        $('.text-danger').remove();
        $('.is-invalid').removeClass('is-invalid');
        $('.invalid-feedback').remove();

        // Get the native DOM element using document.getElementById
        var formData = new FormData(document.getElementById('submitFormClose'));

        $.ajax({
            type: 'POST',
            url: $('#submitFormClose').attr('action'),
            data: formData,
            dataType: 'json',
            contentType: false,
            processData: false,
            success: function(response) {
                Swal.fire({
                    html: '<div class="mt-3">' +
                        '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" ' +
                        'trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px">' +
                        '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                        '<h4>Well done !</h4>' +
                        '<p class="text-muted mx-4 mb-0">' + response.message + '!</p>' +
                        '</div>' +
                        '</div>',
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
            error: function(xhr, status, error) {
                if (xhr.status === 422) {
                    // Handle validation errors
                    var errors = xhr.responseJSON.errors;
                    if (errors) {
                        $.each(errors, function(key, value) {
                            // Check if the key is an array field
                            if (key.includes('.')) {
                                var parts = key.split('.');
                                var fieldName = parts[0] + '[]';
                                var index = parts[1];
                                var inputField = $('[name="' + fieldName + '"]').eq(index);
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                            } else {
                                // For non-array fields
                                var inputField = $('[name="' + key + '"]');
                                inputField.addClass('is-invalid');
                                inputField.closest('.form-group').append(
                                    '<div class="invalid-feedback">' + value[0] +
                                    '</div>'
                                );
                            }
                        });
                    }
                } else if (xhr.status === 500) {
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
            },
            complete: function() {

            }
        });
    });
    $(document).on('click', '.btn-show', function() {
        $('.modal-footer').hide();
        let modal = $('#varyingcontentModalLabel');
        let currentText = modal.text();

        if (currentText.includes('Create')) {
            modal.text(currentText.replace('Create', 'Show'));
        }
        if (currentText.includes('Edit')) {
            modal.text(currentText.replace('Edit', 'Show'));
        }
        $('#submitForm').find('.is-invalid').removeClass('is-invalid');
        $('#submitForm').find('.invalid-feedback').remove();
    });
    $(document).on('click', '.btn-edit', function() {
        $('.modal-footer').show();
        let modal = $('#varyingcontentModalLabel');
        let currentText = modal.text();

        if (currentText.includes('Create')) {
            modal.text(currentText.replace('Create', 'Edit'));
        }
        if (currentText.includes('Show')) {
            modal.text(currentText.replace('Show', 'Edit'));
        }
        $('#submitFormBtn').text('Update');
        $('#submitForm').find('.is-invalid').removeClass('is-invalid');
        $('#submitForm').find('.invalid-feedback').remove();
    });

    function handleApproval(url, id) {
        $.ajax({
            url: url + '/' + id,
            method: 'POST',
            dataType: 'json',
            data: {
                id: id,
            },
            success: function(response) {
                console.log(response);
                Swal.fire({
                    html: '<div class="mt-3">' +
                        '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon>' +
                        '<div class="mt-4 pt-2 fs-15">' + '<h4>Well done !</h4>' +
                        '<p class="text-muted mx-4 mb-0">' + response.message + '</p>' +
                        '</div>' + '</div>',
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
            error: function(xhr, status, error) {
                if (xhr.status === 500) {
                    var errorMessage = xhr.responseJSON
                        .message;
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

    function handleApprovalNew(url, id, type = null) {
        type = type ? type : 'approval';
        Swal.fire({
            title: `Enter ${type} reason`,
            input: 'textarea',
            inputPlaceholder: `Type your ${type} reason here...`,
            showCancelButton: true,
            confirmButtonText: 'Submit',
            cancelButtonText: 'Cancel',
            inputValidator: (value) => {
                if (!value) {
                    return 'You need to provide a reason!';
                }
            }
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: url + '/' + id,
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        id: id,
                        reason: result.value
                    },
                    success: function(response) {
                        console.log(response);
                        Swal.fire({
                            html: '<div class="mt-3">' +
                                '<lord-icon src="https://cdn.lordicon.com/lupuorrc.json" trigger="loop" colors="primary:#0ab39c,secondary:#405189" style="width:120px;height:120px"></lord-icon>' +
                                '<div class="mt-4 pt-2 fs-15">' + '<h4>Well done !</h4>' +
                                '<p class="text-muted mx-4 mb-0">' + response.message +
                                '</p>' +
                                '</div>' + '</div>',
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
                    error: function(xhr, status, error) {
                        if (xhr.status === 500) {
                            var errorMessage = xhr.responseJSON
                                .message;
                            Swal.fire({
                                html: '<div class="mt-3">' +
                                    '<lord-icon src="https://cdn.lordicon.com/tdrtiskw.json" ' +
                                    'trigger="loop" colors="primary:#f06548,secondary:#f7b84b" style="width:120px;height:120px">' +
                                    '</lord-icon>' + '<div class="mt-4 pt-2 fs-15">' +
                                    '<h4>' +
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
        });
    }

    $(document).ready(function() {
        let rowCount = 1;

        function addRow() {

            let newRow = $('.form-row:first').clone();
            newRow.find('label').remove();
            newRow.find('select, input, span').each(function() {
                let id = $(this).attr('id');
                let name = $(this).attr('name');

                if (id) {
                    let newId = id.replace('_0', `_${rowCount}`);
                    $(this).attr('id', newId);
                }

                if (name) {
                    $(this).attr('name', name);
                }

                $(this).val('');
                $(this).removeClass('is-invalid');
                $(this).prop('checked', false);
            });

            $('#rows-container').append(newRow);

            newRow.find('.js-select2').select2({
                placeholder: "Choose",
                allowClear: true
            });
            rowCount++;
        }

        function addRowNew() {

            let rowCountNew = 2;

            let newRow = $('.form-row:first').clone();
            newRow.find('label').remove();
            newRow.find('select, input').each(function() {
                let id = $(this).attr('id');
                let name = $(this).attr('name');

                if (id) {
                    let newId = id.replace('_1', `_${rowCountNew}`);
                    $(this).attr('id', newId);
                }

                if (name) {
                    $(this).attr('name', name);
                }

                $(this).val('');
            });

            $('#rows-container').append(newRow);

            newRow.find('.js-select2').select2({
                placeholder: "Choose",
                allowClear: true
            });
            rowCountNew++;
        }

        function removeRow(row) {
            if ($('.form-row').length > 1) {
                row.remove();
            }
        }

        $(document).on('click', '.add-row', function() {
            addRow();
        });

        $(document).on('click', '.add-row-new', function() {
            addRowNew();
        });

        $(document).on('click', '.remove-row', function() {
            removeRow($(this).closest('.form-row'));
            $('.amount').trigger('keyup');
        });


        // Event listener for modal close to reset the form
        $('#varyingcontentModal').on('hidden.bs.modal', function() {
            $('#submitForm')[0].reset();

            $('#rows-container .form-row').not(':first').remove();

            // $('.form-row:first').find('select, input').each(function() {
            //     let id = $(this).attr('id');
            //     if (id) {
            //         let newId = id.replace(/_\d+$/, '_0');
            //         $(this).attr('id', newId);
            //     }
            //     $(this).val('');
            // });

            $('#branch-table tbody').empty();

            rowCount = 1;
        });
    });

    function cloneRow(entryCount) {
        for (let i = 1; i < entryCount; i++) {
            let newRow = $('.form-row:first').clone();
            newRow.find('label').remove();
            newRow.find('select, input').each(function() {
                let id = $(this).attr('id');
                if (id) {
                    let newId = id.replace('_0', `_${i}`);
                    $(this).attr('id', newId);
                }
                $(this).val('');
            });
            $('#rows-container').append(newRow);
        }
    }


    function cloneRowNew(entryCount) {
        console.log('entryCount', entryCount);
        for (let i = 2; i < entryCount; i++) {
            let newRow = $('.form-row:first').clone();
            console.log('newRow', newRow);
            newRow.find('label').remove();
            newRow.find('select, input').each(function() {
                let id = $(this).attr('id');
                if (id) {
                    let newId = id.replace('_1', `_${i}`);
                    $(this).attr('id', newId);
                }
                $(this).val('');
            });
            $('#rows-container').append(newRow);
        }
    }

    function cloneARow(index) {
        let newRow = $('.form-row:first').clone();
        newRow.find('label').remove();
        newRow.find('select, input, span').each(function() {
            let id = $(this).attr('id');
            if (id) {
                let newId = id.replace('_0', `_${index}`);
                $(this).attr('id', newId);
            }
            $(this).val('');
        });
        $('#rows-container').append(newRow);
        newRow.find('.js-select2').select2({
            placeholder: "Choose",
            allowClear: true
        });
    }

    function formatNumber(num) {
        num = parseFloat(num).toFixed(2);
        let [integerPart, decimalPart] = num.split(".");
        integerPart = integerPart.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
        return `${integerPart}.${decimalPart}`;
    }
</script>
@yield('script')
@yield('script-bottom')
