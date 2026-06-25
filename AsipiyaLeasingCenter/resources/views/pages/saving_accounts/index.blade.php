@extends('layout.admin')

@section('head')
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
    <style>
        .select2-container--open { z-index: 999999 !important; }
        .select2-container { width: 100% !important; }

        .tx-box { background:#f8fafc; border:1px solid rgba(0,0,0,.06); border-radius:14px; }
        .hint { font-size: 12px; color:#6c757d; }
        .bank-row { display:none; }

        /* tighter modal header line */
        .modal-header .small { line-height: 1.2; }



        :root{
            --card-radius: 18px;
            --soft-border: rgba(15,23,42,.08);
            --soft-shadow: 0 12px 35px rgba(2,6,23,.08);
            --muted: #64748b;
            --bg-soft: #f8fafc;
            --text: #0f172a;
        }

        /* Modal container */
        #logsModal .modal-content{
            border: 0;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: var(--soft-shadow);
        }

        /* Header */
        .pro-modal-header{
            background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
            border-bottom: 1px solid var(--soft-border);
            padding: 18px 22px;
        }
        .pro-modal-body{
            background:#fff;
            padding: 18px;
        }

        /* Account pills */
        .acc-meta{
            display:flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 6px;
        }
        .acc-pill{
            display:inline-flex;
            align-items:center;
            gap: 8px;
            padding: 6px 10px;
            border-radius: 999px;
            background: var(--bg-soft);
            border: 1px solid var(--soft-border);
            font-size: 12px;
            color: var(--text);
        }
        .acc-pill .label{ color: var(--muted); }
        .money{ font-variant-numeric: tabular-nums; }

        /* Left column sticky */
        .pro-left{
            position: relative;
        }
        @media (min-width: 992px){
            .pro-left{
                top: 10px;
                position: sticky;
            }
        }

        /* Pro card */
        .pro-card{
            border: 1px solid var(--soft-border);
            border-radius: var(--card-radius);
            background:#fff;
            box-shadow: 0 10px 22px rgba(2,6,23,.06);
            overflow:hidden;
        }
        .pro-card-head{
            padding: 14px 16px;
            border-bottom: 1px solid var(--soft-border);
            background: linear-gradient(180deg, #ffffff 0%, #f9fbff 100%);
        }
        .pro-card-head-row{
            display:flex;
            align-items:flex-end;
            justify-content: space-between;
            gap: 10px;
        }
        .pro-card-body{
            padding: 14px 16px;
        }

        /* Labels and inputs */
        .pro-label{
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: var(--muted);
            margin-bottom: 6px;
        }
        .pro-input{
            border-radius: 14px !important;
            border: 1px solid rgba(15,23,42,.10) !important;
            padding: 10px 12px !important;
            box-shadow: none !important;
        }
        .pro-input:focus{
            border-color: rgba(59,130,246,.35) !important;
            box-shadow: 0 0 0 4px rgba(59,130,246,.12) !important;
        }

        .bank-row{ display:none; } /* your logic toggles show/hide */

        #bank-load-hint{
            font-size: 12px;
            color: var(--muted);
        }

        /* Save btn */
        .pro-save{
            border-radius: 14px;
            padding: 11px 14px;
            font-weight: 800;
            box-shadow: 0 12px 22px rgba(2,6,23,.10);
        }

        /* Help */
        .pro-help{
            border: 1px dashed rgba(15,23,42,.14);
            background: #fbfdff;
            border-radius: 14px;
            padding: 12px 14px;
        }

        /* Table wrap */
        .logs-wrap{
            border-top: 0;
            border-radius: 0 0 var(--card-radius) var(--card-radius);
            overflow: hidden;
        }

        /* Table header sticky */
        #logsTable thead th{
            position: sticky;
            top: 0;
            z-index: 1;
            background: #f8fafc;
            border-bottom: 1px solid var(--soft-border);
            font-size: 11px;
            font-weight: 900;
            letter-spacing: .08em;
            text-transform: uppercase;
            color: #334155;
            padding: 14px 14px;
        }

        /* Table body */
        #logsTable tbody tr{
            border-bottom: 1px solid rgba(15,23,42,.06);
        }
        #logsTable tbody td{
            padding: 14px 14px;
            vertical-align: middle;
            color: #0f172a;
        }
        #logsTable tbody tr:hover{
            background: #fafcff;
        }

        /* Footer pager */
        .logs-footer{
            background: #ffffff;
            border-top: 1px solid var(--soft-border);
            padding: 12px 14px;
        }
        #logsPerPage{
            border-radius: 12px;
            border: 1px solid rgba(15,23,42,.10);
            padding: 6px 10px;
        }

        /* Right card spacing */
        .pro-table-card .pro-card-head{
            border-bottom: 1px solid var(--soft-border);
        }

        /* Mobile */
        @media (max-width: 768px){
            .pro-modal-header{ padding: 14px 14px; }
            .pro-modal-body{ padding: 14px; }
        }
        /* =========================
   FORCE MODAL HEADER VISIBLE
========================= */
        #logsModal .modal-header{
            display:flex !important;
            align-items:flex-start !important;
            justify-content:space-between !important;
            gap: 12px !important;
            min-height: 64px !important;
            padding: 18px 22px !important;
            background: #fff !important;
            border-bottom: 1px solid rgba(15,23,42,.08) !important;
        }

        #logsModal .modal-title{
            display:block !important;
            visibility: visible !important;
            opacity: 1 !important;
            color: #0f172a !important;
            font-size: 1.05rem !important;
            font-weight: 800 !important;
            margin: 0 !important;
            line-height: 1.2 !important;
        }

        #logsModal .btn-close{
            display:block !important;
            visibility: visible !important;
            opacity: .9 !important;
            margin: 0 !important;
        }

        /* If any global CSS is hiding headers */
        #logsModal .modal-header *{
            visibility: visible !important;
        }

        /* keep pills aligned nicely under title */
        #logsModal .acc-meta{
            margin-top: 8px !important;
        }
    </style>

@endsection

@section('content')
    <div class="container-fluid mt-5 pt-4">

        <div class="row align-items-center mb-4">
            <div class="col-md-6">
                <h4 class="mb-1 fw-bold text-dark">Customer Saving Accounts</h4>
                <p class="text-muted mb-0 small">Search accounts and view account logs</p>
            </div>
        </div>

        {{-- Filters --}}
        <div class="card card-modern mb-3">
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-5">
                        <label class="form-label">Customer</label>
                        <select class="form-select" id="filter_customer" style="width:100%">
                            <option value="">Select</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}">
                                    ({{ $c->customer_code }}) {{ $c->first_name }} {{ $c->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Account Status</label>
                        <select class="form-select" id="filter_status" style="width:100%">
                            <option value="">All</option>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label">Account No</label>
                        <input type="text" class="form-control" id="filter_account_no" placeholder="Search account no...">
                    </div>

                    <div class="col-12 text-end">
                        <button class="btn btn-primary-common rounded-pill px-4" id="btnSearch">
                            <i class="bi bi-search me-2"></i> Search
                        </button>
                        <button class="btn btn-light rounded-pill px-4" id="btnReset">Reset</button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Table --}}
        <div class="card card-modern">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0" id="accountsTable">
                        <thead>
                        <tr>
                            <th>ACCOUNT NO</th>
                            <th>CUSTOMER</th>
                            <th>CONTACT</th>
                            <th>OPEN DATE</th>
                            <th class="text-end">BALANCE</th>
                            <th>STATUS</th>
                            <th class="text-end"></th>
                        </tr>
                        </thead>
                        <tbody></tbody>
                    </table>
                    <div class="text-center py-4 text-muted small" id="emptyState" style="display:none;">
                        No accounts found.
                    </div>
                </div>
            </div>
            <div class="d-flex justify-content-between align-items-center px-3 py-3 border-top">
                <div class="small text-muted" id="pageInfo">-</div>

                <div class="d-flex gap-2 align-items-center">
                    <select class="form-select form-select-sm" id="perPage" style="width:110px">
                        <option value="10" selected>10 / page</option>
                        <option value="25">25 / page</option>
                        <option value="50">50 / page</option>
                    </select>

                    <button class="btn btn-sm btn-light" id="btnPrev">Prev</button>
                    <button class="btn btn-sm btn-light" id="btnNext">Next</button>
                </div>
            </div>
        </div>

    </div>


    {{-- Logs Modal (PRO - Left form / Right table) --}}
    <div class="modal fade" id="logsModal" tabindex="-1">
        <div class="modal-dialog modal-xl modal-dialog-scrollable">
            <div class="modal-content pro-modal-content">

                {{-- ✅ FLOATING CLOSE (always visible) --}}
                <button type="button" class="pro-modal-x" data-bs-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">×</span>
                </button>

                {{-- ✅ STICKY HEADER (safe) --}}
                <div class="pro-topbar">
                    <div class="pro-topbar-title">
                        <div class="fw-bold">Saving Account Logs</div>
                        <div class="small text-muted">Manage transactions & view history</div>
                    </div>

                    <div class="acc-meta">
                        <div class="acc-pill">
                            <span class="label">Account</span>
                            <span id="m_account_no" class="fw-bold">-</span>
                        </div>

                        <div class="acc-pill">
                            <span class="label">Balance</span>
                            <span id="m_balance" class="fw-bold money">0.00</span>
                        </div>
                    </div>
                </div>

                <div class="modal-body pro-modal-body">
                    <input type="hidden" id="m_account_id">

                    <div class="row g-3">

                        {{-- LEFT: TRANSACTION --}}
                        <div class="col-12 col-lg-4">
                            <div class="pro-left">

                                <div class="pro-card">
                                    <div class="pro-card-head">
                                        <div class="fw-bold">Transaction</div>
                                        <div class="small text-muted">Add deposit / withdraw</div>
                                    </div>

                                    <div class="pro-card-body">

                                        <div class="row g-3">
                                            <div class="col-12">
                                                <label class="form-label small pro-label">Action</label>
                                                <select class="form-select pro-input" id="tx_action">
                                                    <option value="deposit">Deposit</option>
                                                    <option value="withdraw">Withdraw</option>
                                                </select>
                                            </div>

                                            <div class="col-12">
                                                <label class="form-label small pro-label">Amount</label>
                                                <input type="number" step="0.01" min="0"
                                                       class="form-control pro-input"
                                                       id="tx_amount" placeholder="0.00">
                                            </div>

                                            <div class="col-12">
                                                <label class="form-label small pro-label">Description</label>
                                                <input type="text" class="form-control pro-input"
                                                       id="tx_desc" placeholder="Optional note...">
                                            </div>

                                            <div class="col-12">
                                                <label class="form-label small pro-label">Pay Via</label>
                                                <select class="form-select pro-input" id="tx_cash_or_bank">
                                                    <option value="cash">Cash</option>
                                                    <option value="bank">Bank</option>
                                                </select>
                                                <div class="hint mt-2" id="bank-load-hint"></div>
                                            </div>

                                            <div class="col-12 bank-row" id="bankRow">
                                                <label class="form-label small pro-label">Bank Account</label>
                                                <select class="form-select pro-input"
                                                        id="company-bank-select" style="width:100%">
                                                    <option value="">Select bank account</option>
                                                </select>
                                            </div>

                                            <div class="col-12">
                                                <button class="btn btn-primary-common w-100 pro-save" id="btnSaveTx">
                                                    <i class="bi bi-save me-1"></i> Save Transaction
                                                </button>
                                            </div>
                                        </div>

                                    </div>
                                </div>

                                <div class="pro-help mt-3">
                                    <div class="small text-muted">
                                        Tip: Use <b>Bank</b> to select a company bank account.
                                    </div>
                                </div>

                            </div>
                        </div>

                        {{-- RIGHT: TABLE --}}
                        <div class="col-12 col-lg-8">
                            <div class="pro-card pro-table-card">

                                <div class="pro-card-head pro-card-head-row">
                                    <div>
                                        <div class="fw-bold">Transactions</div>
                                        <div class="small text-muted">History for this account</div>
                                    </div>
                                    <div class="small text-muted" id="logsPageInfo">-</div>
                                </div>

                                <div class="logs-wrap">
                                    <div class="table-responsive">
                                        <table class="table table-modern align-middle mb-0" id="logsTable">
                                            <thead>
                                            <tr>
                                                <th style="width:180px">DATE</th>
                                                <th style="width:130px">TYPE</th>
                                                <th>DESCRIPTION</th>
                                                <th class="text-end" style="width:120px">CREDIT</th>
                                                <th class="text-end" style="width:120px">DEBIT</th>
                                                <th class="text-end" style="width:140px">BALANCE</th>
                                            </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>

                                    <div class="d-flex justify-content-between align-items-center logs-footer">
                                        <div class="text-muted small" id="logsPageInfoBottom">-</div>

                                        <div class="d-flex gap-2 align-items-center">
                                            <select class="form-select form-select-sm" id="logsPerPage" style="width:110px">
                                                <option value="10" selected>10 / page</option>
                                                <option value="25">25 / page</option>
                                                <option value="50">50 / page</option>
                                            </select>

                                            <button class="btn btn-sm btn-light" id="logsPrev">Prev</button>
                                            <button class="btn btn-sm btn-light" id="logsNext">Next</button>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center py-3 text-muted small" id="logsEmpty" style="display:none;">
                                    No logs found.
                                </div>

                            </div>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
@endsection

@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="{{ asset('JS/common.js') }}"></script>

    <script>
        function destroyPaginationSelect2(){
            try {
                ['#perPage', '#logsPerPage'].forEach(function(sel){
                    const $el = $(sel);
                    if ($el.length && $el.hasClass('select2-hidden-accessible')) {
                        $el.select2('destroy');
                    }
                    // remove leftover select2 UI
                    $el.parent().find('span.select2').remove();
                });
            } catch(e){}
        }

        $(function(){
            // after page load
            destroyPaginationSelect2();

            // when modal opens (some scripts reapply select2)
            $('#logsModal').on('shown.bs.modal', function(){
                destroyPaginationSelect2();
            });
        });
    </script>

    <script>
        $(function () {

            // -----------------------------
            // URLs
            // -----------------------------
            const LIST_URL               = "{{ route('saving_accounts.ajax.list') }}";
            const TX_URL                 = "{{ route('saving_accounts.transact') }}";
            const CASH_BANK_ACCOUNTS_URL = "{{ route('customer-payments.cash-bank-accounts') }}";

            // -----------------------------
            // Helpers
            // -----------------------------
            function csrf() {
                return { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') };
            }

            function escapeHtml(str){
                return String(str ?? '')
                    .replaceAll('&', '&amp;')
                    .replaceAll('<', '&lt;')
                    .replaceAll('>', '&gt;')
                    .replaceAll('"', '&quot;')
                    .replaceAll("'", '&#039;');
            }

            // -----------------------------
            // HARD REMOVE SELECT2 (if common.js applies globally)
            // -----------------------------
            function forceNormalDropdowns(){
                ['#tx_action','#tx_cash_or_bank','#company-bank-select','#filter_customer'].forEach(function(sel){
                    const $el = $(sel);
                    try {
                        if ($el.hasClass('select2-hidden-accessible')) $el.select2('destroy');
                        $el.next('.select2').remove();
                    } catch(e) {}
                });
            }

            // =====================================================
            // MAIN TABLE (ACCOUNTS) PAGINATION - KEEP AS YOU HAVE
            // =====================================================
            let CURRENT_PAGE = 1;

            function loadAccounts(page = 1) {
                CURRENT_PAGE = page;

                $('#emptyState').hide();
                $('#accountsTable tbody').html(`
                    <tr><td colspan="7" class="text-center text-muted small py-4">Loading...</td></tr>
                `);

                $.ajax({
                    url: LIST_URL,
                    type: "GET",
                    data: {
                        customer_id: $('#filter_customer').val(),
                        status: $('#filter_status').val(),
                        account_no: $('#filter_account_no').val(),
                        page: CURRENT_PAGE,
                        per_page: $('#perPage').val() || 10
                    },
                    success: function (res) {
                        let list = res.data || [];

                        if (list.length === 0) {
                            $('#accountsTable tbody').empty();
                            $('#emptyState').show();
                            $('#pageInfo').text('No results');
                            $('#btnPrev').prop('disabled', true);
                            $('#btnNext').prop('disabled', true);
                            return;
                        }

                        let rows = '';
                        list.forEach(function (a) {
                            const badge = (a.status === 'active')
                                ? `<span class="badge bg-success">ACTIVE</span>`
                                : `<span class="badge bg-secondary">INACTIVE</span>`;

                            rows += `
                                <tr>
                                    <td class="fw-bold">${escapeHtml(a.account_no || '-')}</td>
                                    <td>
                                        <div class="fw-bold">${escapeHtml((a.customer && a.customer.name) ? a.customer.name : '-')}</div>
                                        <div class="small text-muted">
                                            (${escapeHtml((a.customer && a.customer.cus_number) ? a.customer.cus_number : '-')})
                                        </div>
                                    </td>
                                    <td>${escapeHtml((a.customer && a.customer.contact) ? a.customer.contact : '-')}</td>
                                    <td>${escapeHtml(a.open_date || '-')}</td>
                                    <td class="text-end fw-bold">${escapeHtml(a.balance || '0.00')}</td>
                                    <td>${badge}</td>
                                    <td class="text-end">
                                        <button class="btn btn-sm btn-primary-common btnViewLogs" data-id="${a.id}">
                                            <i class="bi bi-journal-text me-1"></i> Logs & Payments
                                        </button>
                                    </td>
                                </tr>
                            `;
                        });

                        $('#accountsTable tbody').html(rows);

                        const m = res.meta || {};
                        const from = m.from ?? 0;
                        const to   = m.to ?? 0;
                        const total = m.total ?? 0;
                        const cp = m.current_page ?? 1;
                        const lp = m.last_page ?? 1;

                        $('#pageInfo').text(`Showing ${from}-${to} of ${total} (Page ${cp}/${lp})`);
                        $('#btnPrev').prop('disabled', cp <= 1);
                        $('#btnNext').prop('disabled', cp >= lp);
                    },
                    error: function(){
                        $('#accountsTable tbody').html(`
                            <tr><td colspan="7" class="text-center text-danger small py-4">Failed to load accounts</td></tr>
                        `);
                    }
                });
            }

            // initial
            loadAccounts(1);

            // search/reset
            $('#btnSearch').on('click', function(){ loadAccounts(1); });

            $('#btnReset').on('click', function(){
                $('#filter_customer').val('');
                $('#filter_status').val('');
                $('#filter_account_no').val('');
                loadAccounts(1);
            });

            // =====================================================
// LOG TABLE PAGINATION (MODAL) ✅
// =====================================================
            let LOG_PAGE = 1;
            let LOG_LAST = 1;

            function renderLogsPager(meta){
                const m = meta || {};
                const from  = m.from ?? 0;
                const to    = m.to ?? 0;
                const total = m.total ?? 0;
                const cp    = m.current_page ?? 1;
                const lp    = m.last_page ?? 1;

                LOG_PAGE = cp;
                LOG_LAST = lp;

                $('#logsPageInfo').text(`Showing ${from}-${to} of ${total} (Page ${cp}/${lp})`);
                $('#logsPrev').prop('disabled', cp <= 1);
                $('#logsNext').prop('disabled', cp >= lp);
            }

            function loadLogs(accountId, page = 1){
                LOG_PAGE = page;

                $('#logsEmpty').hide();
                $('#logsTable tbody').html(`
        <tr><td colspan="6" class="text-center text-muted small py-4">Loading...</td></tr>
    `);

                $.ajax({
                    url: `/saving-accounts/ajax/logs/${accountId}`,
                    type:'GET',
                    data: {
                        page: LOG_PAGE,
                        per_page: $('#logsPerPage').val() || 10
                    },
                    success:function(res){

                        if(!res || !res.account){
                            $('#logsTable tbody').empty();
                            $('#logsEmpty').show();
                            renderLogsPager({current_page:1,last_page:1,from:0,to:0,total:0});
                            return;
                        }

                        // header
                        $('#m_account_id').val(res.account.id);
                        $('#m_account_no').text(res.account.account_no || '-');
                        $('#m_balance').text(res.account.balance || '0.00');

                        const logs = res.logs || [];
                        if(!Array.isArray(logs) || logs.length === 0){
                            $('#logsTable tbody').empty();
                            $('#logsEmpty').show();
                            renderLogsPager(res.meta || {current_page:1,last_page:1,from:0,to:0,total:0});
                            return;
                        }

                        let rows = '';
                        logs.forEach(function(l){
                            rows += `
                    <tr>
                        <td>${escapeHtml(l.date_time || '-')}</td>
                        <td class="text-uppercase fw-bold">${escapeHtml(l.type || '-')}</td>
                        <td>${escapeHtml(l.description || '-')}</td>
                        <td class="text-end">${escapeHtml(l.credit || '0.00')}</td>
                        <td class="text-end">${escapeHtml(l.debit || '0.00')}</td>
                        <td class="text-end fw-bold">${escapeHtml(l.balance || '0.00')}</td>
                    </tr>
                `;
                        });

                        $('#logsTable tbody').html(rows);

                        // ✅ pager
                        renderLogsPager(res.meta || {});
                    },
                    error:function(){
                        $('#logsTable tbody').html(`
                <tr><td colspan="6" class="text-center text-danger small py-4">Failed to load logs</td></tr>
            `);
                    }
                });
            }

// =====================================================
// LOG PAGER EVENTS (inside modal) ✅
// =====================================================
            $('#logsPrev').off('click').on('click', function(){
                const accountId = $('#m_account_id').val();
                if(!accountId || LOG_PAGE <= 1) return;
                loadLogs(accountId, LOG_PAGE - 1);
            });

            $('#logsNext').off('click').on('click', function(){
                const accountId = $('#m_account_id').val();
                if(!accountId || LOG_PAGE >= LOG_LAST) return;
                loadLogs(accountId, LOG_PAGE + 1);
            });

            $('#logsPerPage').off('change').on('change', function(){
                const accountId = $('#m_account_id').val();
                if(!accountId) return;
                loadLogs(accountId, 1);
            });

            // =====================================================
            // Bank Accounts Loader
            // =====================================================
            function loadCashAndBankAccounts(){
                const $sel = $('#company-bank-select');
                $sel.html('<option value="">Loading...</option>');

                $.ajax({
                    url: CASH_BANK_ACCOUNTS_URL,
                    type:'GET',
                    success:function(res){
                        const list = res?.data?.accounts || [];

                        if(!Array.isArray(list) || list.length === 0){
                            $sel.html('<option value="">No accounts found</option>');
                            $('#bank-load-hint').text('No accounts found');
                            return;
                        }

                        const bankOnly = list.filter(a => String(a?.Account_Type || '').toLowerCase() === 'bank account');
                        const finalList = bankOnly.length ? bankOnly : list;

                        let html = `<option value="">Select bank account</option>`;
                        finalList.forEach(function(acc){
                            const id   = acc.idAccounting_Accounts;
                            const name = acc.Account_Name || 'Account';
                            const code = acc.Account_Code || '';
                            html += `<option value="${id}">${escapeHtml(name)}${code ? ' - ' + escapeHtml(code) : ''}</option>`;
                        });

                        $sel.html(html);
                    },
                    error:function(xhr){
                        $('#bank-load-hint').text('Error loading accounts');
                        $sel.html('<option value="">Failed to load</option>');
                    }
                });
            }

            // Toggle bank row
            function toggleBankRow(){
                const via = $('#tx_cash_or_bank').val();

                if(via === 'bank'){
                    $('#bankRow').show();
                    loadCashAndBankAccounts();
                }else{
                    $('#bankRow').hide();
                    $('#bank-load-hint').text('');
                    $('#company-bank-select').html('<option value="">Select bank account</option>');
                }
            }

            $('#tx_cash_or_bank').on('change', toggleBankRow);

            // =====================================================
            // OPEN LOGS MODAL
            // =====================================================
            $(document).on('click','.btnViewLogs',function(){
                const id = $(this).data('id');

                $('#tx_amount').val('');
                $('#tx_desc').val('');
                $('#tx_action').val('deposit');
                $('#tx_cash_or_bank').val('cash');

                $('#bankRow').hide();
                $('#bank-load-hint').text('');
                $('#company-bank-select').html('<option value="">Select bank account</option>');

                LOG_PAGE = 1;
                $('#logsPerPage').val('10'); // optional (remove if you want keep user choice)

                loadLogs(id, 1);
                $('#logsModal').modal('show');
            });

            $('#logsModal').on('shown.bs.modal', function(){
                forceNormalDropdowns();
                toggleBankRow();
            });

            // =====================================================
            // PAGINATION BUTTONS - behave as LOG pager when modal open
            // otherwise behave as main table pager
            // =====================================================
            function isLogsModalOpen(){
                return $('#logsModal').hasClass('show');
            }

            $('#btnPrev').off('click').on('click', function(){
                if (isLogsModalOpen()) {
                    const accountId = $('#m_account_id').val();
                    if(!accountId) return;
                    if(LOG_PAGE <= 1) return;
                    loadLogs(accountId, LOG_PAGE - 1);
                } else {
                    loadAccounts(CURRENT_PAGE - 1);
                }
            });

            $('#btnNext').off('click').on('click', function(){
                if (isLogsModalOpen()) {
                    const accountId = $('#m_account_id').val();
                    if(!accountId) return;
                    if(LOG_PAGE >= LOG_LAST) return;
                    loadLogs(accountId, LOG_PAGE + 1);
                } else {
                    loadAccounts(CURRENT_PAGE + 1);
                }
            });

            // per page change - apply to logs if modal open, else accounts
            $('#perPage').off('change').on('change', function(){
                if (isLogsModalOpen()) {
                    const accountId = $('#m_account_id').val();
                    if(!accountId) return;
                    loadLogs(accountId, 1);
                } else {
                    loadAccounts(1);
                }
            });

            // =====================================================
            // SAVE TRANSACTION
            // =====================================================
            $('#btnSaveTx').off('click').on('click', function(){

                const accountId = $('#m_account_id').val();
                const action    = $('#tx_action').val();
                const amount    = $('#tx_amount').val();
                const via       = $('#tx_cash_or_bank').val();
                const bankId    = $('#company-bank-select').val();

                if(!amount || parseFloat(amount) <= 0){
                    Swal.fire({ icon:'warning', title:'Validation Error', text:'Please enter amount' });
                    return;
                }

                if(via === 'bank' && (!bankId || parseInt(bankId) <= 0)){
                    Swal.fire({ icon:'warning', title:'Validation Error', text:'Please select bank account' });
                    return;
                }

                const sendBankId = (via === 'cash') ? 0 : parseInt(bankId);

                Swal.fire({
                    icon: 'question',
                    title: 'Confirm Transaction?',
                    text: `Do you want to ${action} ${parseFloat(amount).toFixed(2)} via ${via.toUpperCase()} ?`,
                    showCancelButton: true,
                    confirmButtonText: 'Yes, Save'
                }).then((r)=>{
                    if(!r.isConfirmed) return;

                    $.ajax({
                        url: TX_URL,
                        type: "POST",
                        headers: csrf(),
                        data: {
                            account_id: accountId,
                            action: action,
                            amount: amount,
                            description: $('#tx_desc').val(),
                            cash_or_bank: via,
                            bank_account_id: sendBankId
                        },
                        success: function(res){
                            Swal.fire({ icon:'success', title:'Success', text: res.message || 'Transaction saved.' });
                            $('#tx_amount').val('');
                            $('#tx_desc').val('');

                            // reload logs keeping current page (or go page 1 - your choice)
                            loadLogs(accountId, 1);

                            // reload account list (keep page)
                            loadAccounts(CURRENT_PAGE);
                        },
                        error: function(xhr){
                            const msg = xhr?.responseJSON?.message || 'Something went wrong';
                            Swal.fire({ icon:'error', title:'Error', text: msg });
                        }
                    });
                });
            });

        });
    </script>

    {{-- FINAL GUARANTEE: undo select2 for tx_action + tx_cash_or_bank if common.js applies it --}}
    <script>
        $(function(){
            try {
                if ($('#tx_action').hasClass('select2-hidden-accessible')) $('#tx_action').select2('destroy');
                if ($('#tx_cash_or_bank').hasClass('select2-hidden-accessible')) $('#tx_cash_or_bank').select2('destroy');
                $('#tx_action').next('.select2').remove();
                $('#tx_cash_or_bank').next('.select2').remove();
            } catch(e) {}
        });
    </script>
@endsection