@extends('layouts.master')
@section('title')
    Personal Loan | Day End
@endsection
@section('content')
    @component('components.breadcrumb')
        @slot('li_1')
            Admin
        @endslot
        @slot('li_2')
            Day End
        @endslot
        @slot('title')
            Personal Loan | Day End
        @endslot
    @endcomponent

    <div class="row">
        <div class="col-lg-12">
            <div class="card table-responsive">
                <div class="card-header align-items-center d-flex">
                    <h4 class="card-title mb-0 flex-grow-1">Day End</h4>
                </div><!-- end card header -->
                <div class="card-body">
                    @if (session('message'))
                    <div class="alert alert-danger">
                        {{ session('message') }}
                    </div>
                    @endif
                    <div class="row">
                        <div class="col-md-2">
                            <div class="form-group">
                                <input type="date" class="form-control flatpickr-input active" data-provider="flatpickr"
                                       data-date-format="Y-m-d" readonly="readonly" name="date" id="date"
                                       placeholder="Date" required
                                       data-min-date="{{ $date }}"
                                       data-max-date="{{ $date }}">
                            </div>
                        </div>
                        @can('admin-day_end-personal_loan_day_end-process')
                        <div class="col-md-2">
                            <button type="button" class="btn btn-info" id="search">Process
                            </button>
                        </div>
                        @endcan
                    </div>
                </div>
                <div class="card-body">
                    <table class="table table-striped table-bordered data-table">
                        <thead class="table-light">
                        <tr>
                            <th scope="col">No</th>
                            <th scope="col">Process Date</th>
                            <th scope="col">Process Time</th>
                            <th scope="col">Satatus</th>
                            <th scope="col">Is Errors</th>
                        </tr>
                        </thead>
                        <tbody>
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
        @endsection
        @section('script')
            <script src="{{ URL::asset('build/libs/prismjs/prism.js') }}"></script>
            <script src="{{ URL::asset('build/js/app.js') }}"></script>
            <script type="text/javascript">
                $(function () {
                    var table = $('.data-table').DataTable({
                        processing: true,
                        serverSide: true,
                        ajax: {
                            url: "{{ route('personal_loan.pl_day_end.index') }}",
                            data: function (d) {
                                d.date = $('#date').val();
                            },
                            error: function (xhr, textStatus, errorThrown) {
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
                                        location.reload();
                                    });
                                } else {
                                    var inputField = $('[name="' + key + '"]');
                                    inputField.addClass('is-invalid');
                                    inputField.closest('.form-group').append(
                                        '<div class="invalid-feedback">' + value[0] + '</div>'
                                    );
                                }
                            }
                        },
                        columns: [{
                            data: 'id',
                            name: 'id'
                        }, {
                            data: 'date',
                            name: 'date'
                        },
                            {
                                data: 'time',
                                name: 'time'
                            }, {
                                data: 'status',
                                name: 'status'
                            },
                            {
                                data: 'error_message',
                                name: 'error_message'
                            }],

                    });
                    $("#search").on("click", function () {
                        table.draw();
                    });
                });
            </script>
@endsection
