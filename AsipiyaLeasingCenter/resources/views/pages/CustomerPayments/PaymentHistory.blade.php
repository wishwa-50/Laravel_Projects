@extends('layout.admin')

@section('head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .card-modern{border-radius:16px!important;border:none!important;box-shadow:0 10px 30px rgba(0,0,0,.04)!important;}
        .form-label-modern{font-weight:600;font-size:.8rem;color:#64748b;text-transform:uppercase;letter-spacing:.025em;margin-bottom:.5rem;display:block;}
        .table-modern thead th{background:#f8fafc;color:#475569;font-weight:700;text-transform:uppercase;font-size:.75rem;letter-spacing:.05em;padding:1rem;border-bottom:2px solid #f1f5f9;}
    </style>
@endsection

@section('content')
    <div class="px-2 px-md-4 pb-5 pt-4 mt-1">

        <div class="card card-modern mb-4">
            <div class="card-body p-4">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-0 fw-bold">Payment History</h4>
                        <small class="text-muted">Filter payments and reprint receipts</small>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="card card-modern mb-4">
            <div class="card-body p-4">
                <div class="row g-3">

                    <div class="col-md-2">
                        <label class="form-label-modern">Date From</label>
                        <input type="text" class="form-control flatpickr" id="f-date-from" value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Date To</label>
                        <input type="text" class="form-control flatpickr" id="f-date-to" value="{{ date('Y-m-d') }}">
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Loan No</label>
                        <select class="form-control select2" id="f-loan-no">
                            <option value="">ALL</option>
                            @foreach($active_loans as $l)
                                <option value="{{ $l->loan_no }}">{{ $l->loan_no }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Route</label>
                        <select class="form-control select2" id="f-route">
                            <option value="">ALL</option>
                            @foreach($routes as $r)
                                <option value="{{ $r->id }}">{{ $r->route_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Center</label>
                        <select class="form-control select2" id="f-center">
                            <option value="">ALL</option>
                            @foreach($centers as $c)
                                <option value="{{ $c->id }}">{{ $c->center_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Group</label>
                        <select class="form-control select2" id="f-group">
                            <option value="">ALL</option>
                            @foreach($groups as $g)
                                <option value="{{ $g->id }}">{{ $g->group_code }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Officer</label>
                        <select class="form-control select2" id="f-officer">
                            <option value="">ALL</option>
                            @foreach($officers as $o)
                                <option value="{{ $o['id'] ?? '' }}">{{ $o['name'] ?? ($o['full_name'] ?? 'Officer') }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Customer</label>
                        <select class="form-control select2" id="f-customer">
                            <option value="">ALL</option>
                            @foreach($customers as $cu)
                                <option value="{{ $cu->id }}">
                                    {{ $cu->full_name ?? ($cu->first_name.' '.$cu->last_name) }} - {{ $cu->customer_code }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Method</label>
                        <select class="form-control select2" id="f-method">
                            <option value="">ALL</option>
                            <option value="Cash">Cash</option>
                            <option value="Bank Transfer">Bank Transfer</option>
                            <option value="Bank Deposit">Bank Deposit</option>
                            <option value="Cheque">Cheque</option>
                        </select>
                    </div>

                    <div class="col-md-2 d-flex align-items-end">
                        <button class="btn btn-outline-secondary w-100" id="btn-reset">
                            Reset
                        </button>
                    </div>

                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="card card-modern">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern table-hover align-middle mb-0" id="payment-history-table">
                        <thead>
                        <tr>
                            <th>Date</th>
                            <th>Loan No</th>
                            <th>Customer</th>
                            <th>Customer No</th>
                            <th>Method</th>
                            <th class="text-center">Type</th>
                            <th class="text-end">Paid Amount</th>
                            <th>Breakdown</th>
                            <th class="text-center">Action</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Totals -->
        <div class="card card-modern mt-3">
            <div class="card-body py-3">
                <div class="row g-3 align-items-center">
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted fw-semibold">Total Paid</span>
                            <span class="fw-bold text-primary" id="h-total-paid">0.00</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-between">
                            <span class="text-muted fw-semibold">Records</span>
                            <span class="fw-bold text-dark" id="h-total-count">0</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        $(document).ready(function(){

            $(".flatpickr").flatpickr({ dateFormat:"Y-m-d", allowInput:true });

            const f2 = (v) => (parseFloat(v || 0)).toLocaleString(undefined,{minimumFractionDigits:2, maximumFractionDigits:2});

            window.payHistoryTable = $('#payment-history-table').DataTable({
                processing:true,
                serverSide:true,
                ajax:{
                    url:"{{ route('customer-payments.history.data') }}",
                    data:function(d){
                        d.date_from   = $('#f-date-from').val();
                        d.date_to     = $('#f-date-to').val();
                        d.loan_no     = $('#f-loan-no').val();
                        d.route_id    = $('#f-route').val();
                        d.center_id   = $('#f-center').val();
                        d.group_id    = $('#f-group').val();
                        d.officer_id  = $('#f-officer').val();
                        d.customer_id = $('#f-customer').val();
                        d.pay_method  = $('#f-method').val(); // ✅
                    },
                    dataSrc:function(json){
                        const t = json.totals || {};
                        $('#h-total-paid').text(f2(t.paid_total));
                        $('#h-total-count').text(t.count || 0);
                        return json.data;
                    }
                },
                columns:[
                    {data:'date_time', name:'date_time'},
                    {data:'loan_no', name:'customerLoan.loan_no', orderable:false},
                    {data:'member', name:'customerLoan.customer.full_name', orderable:false, searchable:false},
                    {data:'cus_code', name:'customerLoan.customer.customer_code', orderable:false, searchable:false},
                    {data:'payment_type', name:'payment_type'},
                    {data:'pay_type_badge', name:'pay_type_badge', className:'text-center', orderable:false, searchable:false},
                    {data:'total_paid_amount', name:'total_paid_amount', className:'text-end'},
                    {data:'breakdown', name:'breakdown', orderable:false, searchable:false},
                    {data:'action', name:'action', orderable:false, searchable:false}
                ],
                order:[[0,'desc']]
            });

            // redraw on filter change
            $(document).on('change', '#f-date-from,#f-date-to,.select2', function(){
                window.payHistoryTable.draw();
            });

            $('#btn-reset').on('click', function(){
                $('#f-date-from').val("{{ date('Y-m-d') }}");
                $('#f-date-to').val("{{ date('Y-m-d') }}");

                $('#f-loan-no,#f-route,#f-center,#f-group,#f-officer,#f-customer,#f-method').val('').trigger('change');
                window.payHistoryTable.draw();
            });
            $(document).on('click', '.btn-undo-payment', function () {
                const url = $(this).data('url');

                Swal.fire({
                    icon: 'warning',
                    title: 'Undo this payment?',
                    html: `
            <div class="text-start">
                <div class="mb-2">This will reverse balances and add a Payment Undo log.</div>
                <label class="form-label fw-semibold mb-1">Reason (optional)</label>
                <textarea id="undo-reason" class="form-control" rows="2" placeholder="Type reason..."></textarea>
            </div>
        `,
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Undo',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#ef4444',
                    preConfirm: () => {
                        return { reason: $('#undo-reason').val() };
                    }
                }).then((r) => {
                    if (!r.isConfirmed) return;

                    Swal.fire({
                        title: 'Reversing...',
                        allowOutsideClick: false,
                        didOpen: () => Swal.showLoading()
                    });

                    $.post(url, {
                        _token: "{{ csrf_token() }}",
                        reason: r.value?.reason || ''
                    })
                        .done((res) => {
                            Swal.fire({ icon: 'success', title: 'Done', text: res.message || 'Payment undone' });
                            window.payHistoryTable.draw(false);
                        })
                        .fail((xhr) => {
                            Swal.fire({ icon: 'error', title: 'Error', text: xhr.responseJSON?.message || 'Undo failed' });
                        });
                });
            });


        });
    </script>
@endsection
