@extends('layout.admin')

@section('head')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        .sticky-action-bar{
            position:sticky;top:0;z-index:1020;background:rgba(255,255,255,.9);
            backdrop-filter:blur(10px);border-bottom:1px solid rgba(0,0,0,.05);
            margin-left:-1.5rem;margin-right:-1.5rem;padding:1rem 1.5rem;
        }
        .card-modern{border-radius:16px!important;border:none!important;box-shadow:0 10px 30px rgba(0,0,0,.04)!important;}
        .form-label-modern{font-weight:600;font-size:.8rem;color:#64748b;text-transform:uppercase;letter-spacing:.025em;margin-bottom:.5rem;display:block;}
        .table-modern thead th{
            background:#f8fafc;color:#475569;font-weight:800;text-transform:uppercase;font-size:.75rem;
            letter-spacing:.05em;padding:1rem;border-bottom:2px solid #f1f5f9;
        }
        .bulk-toolbar{
            display:flex;gap:.75rem;align-items:center;justify-content:space-between;flex-wrap:wrap;
        }
        .bulk-toolbar .left{display:flex;gap:.75rem;align-items:center;flex-wrap:wrap;}
    </style>
@endsection

@section('content')
    <div class="px-2 px-md-4 pb-5 pt-4 mt-1">

        <div class="sticky-action-bar mb-4">
            <div class="card border-0 shadow-sm rounded-4">
                <div class="card-body p-3">
                    <div class="bulk-toolbar">
                        <div class="left">
                            <div>
                                <h4 class="mb-0 fw-bold">Bulk Repayment</h4>
                                <small class="text-muted">Enter amounts in table and process payments together</small>
                            </div>

                            <div class="ms-md-4">
                                <label class="form-label-modern mb-1">Payment Date</label>
                                <input type="text" id="bulk-payment-date" class="form-control flatpickr"
                                       value="{{ date('Y-m-d') }}" style="min-width:170px;">
                            </div>

                            <div>
                                <label class="form-label-modern mb-1">Payment Method</label>
                                <select id="bulk-payment-method" class="form-control" style="min-width:190px;">
                                    <option value="Cash" selected>Cash</option>
                                    <option value="Bank Transfer">Bank Transfer</option>
                                    <option value="Bank Deposit">Bank Deposit</option>
                                    <option value="Cheque">Cheque</option>
                                </select>
                            </div>
                        </div>

                        <div class="right d-flex gap-2">
                            <button class="btn btn-outline-secondary" id="btn-clear-amounts">
                                Clear Amounts
                            </button>
                            <button class="btn btn-primary fw-bold" id="btn-process-bulk">
                                Process Bulk Payment
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Filters --}}
        <div class="card card-modern mb-4">
            <div class="card-body p-4">
                <div class="row g-3">

                    <div class="col-md-2">
                        <label class="form-label-modern">Loan No</label>
                        <select class="form-control select2" id="filter-loan-no">
                            <option value="">ALL</option>
                            @foreach($active_loans as $loan)
                                <option value="{{ $loan->loan_no }}">{{ $loan->loan_no }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Route</label>
                        <select class="form-control select2" id="filter-route">
                            <option value="">ALL ROUTES</option>
                            @foreach($routes as $route)
                                <option value="{{ $route->id }}">{{ $route->route_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Center</label>
                        <select class="form-control select2" id="filter-center">
                            <option value="">ALL CENTERS</option>
                            @foreach($centers as $center)
                                <option value="{{ $center->id }}">{{ $center->center_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Group</label>
                        <select class="form-control select2" id="filter-group">
                            <option value="">ALL GROUPS</option>
                            @foreach($groups as $group)
                                <option value="{{ $group->id }}">{{ $group->group_code }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Credit Officer</label>
                        <select class="form-control select2" id="filter-officer">
                            <option value="">ALL OFFICERS</option>
                            @foreach($officers as $o)
                                {{-- if your API returns [{id,name}] adjust here --}}
                                @if(is_array($o) && isset($o['id']))
                                    <option value="{{ $o['id'] }}">{{ $o['name'] ?? ('Officer '.$o['id']) }}</option>
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Customer</label>
                        <select class="form-control select2" id="filter-customer">
                            <option value="">ALL CUSTOMERS</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}">
                                    {{ $customer->full_name ?? ($customer->first_name.' '.$customer->last_name) }} - {{ $customer->new_nic ?? $customer->old_nic }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Status</label>
                        <select class="form-control select2" id="filter-status">
                            <option value="" selected>ALL</option>
                            <option value="today">TODAY DUE ONLY</option>
                        </select>
                    </div>

                    <div class="col-md-2">
                        <label class="form-label-modern">Paid Filter</label>
                        <select class="form-control select2" id="filter-paid">
                            <option value="" selected>ALL</option>
                            <option value="pending">PENDING</option>
                            <option value="paid">PAID</option>
                        </select>
                    </div>

                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="card card-modern">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern table-hover align-middle mb-0" id="bulk-table">
                        <thead>
                        <tr>
                            <th>Member No</th>
                            <th>Member Name</th>
                            <th>Loan Number</th>
                            <th class="text-end">Today Due</th>
                            <th class="text-end">Total Due</th>
                            <th class="text-end">Amount</th>
                            <th class="text-center">Status</th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
@endsection

@section('script')
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script>
        $(document).ready(function(){

            // ==============================
            // Helpers
            // ==============================
            const num = (v) => {
                if (v === null || v === undefined) return 0;
                return parseFloat(String(v).replace(/,/g,'')) || 0;
            };
            const to2 = (v) => (num(v)).toFixed(2);

            function applyDefaultAmounts(){
                $('.bulk-amount').each(function(){
                    const $inp = $(this);

                    // ✅ only skip if loan is CLOSED/SETTLED (not "paid today")
                    if ($inp.data('loan-closed') == 1) {
                        $inp.prop('disabled', true);
                        return;
                    }

                    const totalDue = num($inp.data('total-due'));
                    const instAmt  = num($inp.data('inst-amt'));

                    let val = 0;

                    if (totalDue > 0) {
                        const base = instAmt > 0 ? instAmt : totalDue;
                        val = Math.min(base, totalDue);
                    } else {
                        val = 0;
                    }

                    const current = num($inp.val());
                    if (current <= 0) $inp.val(to2(val));
                });
            }

            // ==============================
            // Flatpickr
            // ==============================
            $(".flatpickr").flatpickr({
                dateFormat:"Y-m-d",
                allowInput:true
            });

            // ==============================
            // DataTable INIT
            // ==============================
            window.bulkTable = $('#bulk-table').DataTable({
                processing:true,
                serverSide:true,
                pageLength:25,
                ajax:{
                    url: "{{ route('customer-bulk-payments.data') }}",
                    data:function(d){
                        d.payment_date  = $('#bulk-payment-date').val();
                        d.route_id      = $('#filter-route').val();
                        d.center_id     = $('#filter-center').val();
                        d.group_id      = $('#filter-group').val();
                        d.officer_id    = $('#filter-officer').val();
                        d.customer_id   = $('#filter-customer').val();
                        d.loan_no       = $('#filter-loan-no').val();
                        d.status_filter = $('#filter-status').val();
                        d.paid_filter   = $('#filter-paid').val();
                    }
                },
                columns:[
                    {data:'member_no', name:'member_no', orderable:false, searchable:false},
                    {data:'member_name', name:'member_name', orderable:false, searchable:false},
                    {data:'loan_no', name:'loan_no'},
                    {data:'today_due', name:'today_due', className:'text-end', orderable:false, searchable:false},
                    {data:'total_due', name:'total_due', className:'text-end', orderable:false, searchable:false},
                    {data:'amount', name:'amount', className:'text-end', orderable:false, searchable:false},
                    {data:'status', name:'status', className:'text-center', orderable:false, searchable:false},
                ],
                drawCallback:function(){
                    // ✅ Apply defaults after every draw (filter/page reload)
                    applyDefaultAmounts();
                }
            });

            // ==============================
            // FILTER CHANGE -> RELOAD TABLE
            // ==============================
            $('.select2, #bulk-payment-date').on('change', function(){
                window.bulkTable.ajax.reload(null,false);
            });

            // ==============================
            // CLEAR AMOUNTS BUTTON
            // ==============================
            $('#btn-clear-amounts').on('click', function(){
                $('.bulk-amount:enabled').val('0.00');
            });

            // ==============================
            // USER TYPED AMOUNT -> format to 2 decimals on blur
            // ==============================
            $(document).on('blur', '.bulk-amount', function(){
                const v = num($(this).val());
                $(this).val(to2(v));
            });

            // ==============================
            // PROCESS BULK PAYMENT
            // ==============================
            $('#btn-process-bulk').on('click', function(){

                const payDate   = $('#bulk-payment-date').val();
                const payMethod = $('#bulk-payment-method').val();

                const items = [];
                $('.bulk-amount').each(function(){
                    const loanId   = parseInt($(this).data('loan-id'));
                    const amt      = num($(this).val());
                    const disabled = $(this).prop('disabled');

                    if(!disabled && loanId > 0 && amt > 0){
                        items.push({ customer_loan_id: loanId, paid_amount: amt });
                    }
                });

                if(!items.length){
                    Swal.fire({icon:'info', title:'No Payments', text:'Enter amounts greater than 0 for pending loans.'});
                    return;
                }

                Swal.fire({
                    icon:'warning',
                    title:'Confirm Bulk Payment?',
                    html:`
                <div class="text-start">
                    <div><b>Payment Date:</b> ${payDate}</div>
                    <div><b>Method:</b> ${payMethod}</div>
                    <div><b>Count:</b> ${items.length}</div>
                </div>
            `,
                    showCancelButton:true,
                    confirmButtonText:'Yes, Process',
                    confirmButtonColor:'#3b82f6',
                    cancelButtonColor:'#64748b',
                    reverseButtons:true
                }).then((r)=>{

                    if(!r.isConfirmed) return;

                    Swal.fire({
                        title:'Processing...',
                        text:'Please wait',
                        allowOutsideClick:false,
                        allowEscapeKey:false,
                        didOpen:()=>Swal.showLoading()
                    });

                    $.ajax({
                        url: "{{ route('customer-bulk-payments.store') }}",
                        type:'POST',
                        data:{
                            payment_date: payDate,
                            payment_method: payMethod,
                            items: items,
                            _token: $('meta[name="csrf-token"]').attr('content')
                        },
                        success:function(res){
                            Swal.close();

                            if(!res || !res.success){
                                Swal.fire({icon:'error', title:'Failed', text: res?.message ?? 'Unknown error'});
                                return;
                            }

                            const result = res.result || {};
                            const failed = result.failed || [];

                            let html = `
                        <div class="text-start">
                            <div class="mb-2">${res.message}</div>
                            <div><b>Success:</b> ${result.success_count || 0}</div>
                            <div><b>Failed:</b> ${result.fail_count || 0}</div>
                        </div>
                    `;

                            if(failed.length){
                                html += `<hr><div class="text-start"><b>Failed Items</b><ul class="mb-0">`;
                                failed.slice(0,10).forEach(x=>{
                                    html += `<li>Loan ID ${x.loan_id}: ${x.message}</li>`;
                                });
                                if(failed.length > 10) html += `<li>...and more</li>`;
                                html += `</ul></div>`;
                            }

                            Swal.fire({
                                icon:'success',
                                title:'Bulk Payment Completed',
                                html:html,
                                confirmButtonColor:'#3b82f6'
                            });

                            window.bulkTable.ajax.reload(null,false);
                        },
                        error:function(xhr){
                            Swal.close();

                            let msg = 'Something went wrong.';
                            if(xhr.responseJSON?.message) msg = xhr.responseJSON.message;
                            if(xhr.responseJSON?.errors) msg = Object.values(xhr.responseJSON.errors)[0][0];

                            Swal.fire({icon:'error', title:'Error', text: msg});
                        }
                    });

                });

            });

        });
    </script>
@endsection