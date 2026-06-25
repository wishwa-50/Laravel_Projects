@extends('layout.admin')


@section('head')
<style>
    /* 
    ==========================================================================
    Modern Loan View UI V2 - Premium Aesthetic
    ==========================================================================
    */
    :root {
        --asipiya-bg: #f5f7fb;
        --asipiya-primary: #1e40af;
        --asipiya-secondary: #6366f1;
        --asipiya-text-dark: #1e293b;
        --asipiya-text-muted: #64748b;
        --card-border: #e2e8f0;
        --card-radius: 16px;
        --card-shadow: 0 4px 6px -1px rgb(0 0 0 / 0.05), 0 2px 4px -2px rgb(0 0 0 / 0.05);
    }

    body {
        font-family: 'Inter', system-ui, -apple-system, sans-serif !important;
        background-color: var(--asipiya-bg) !important;
        color: var(--asipiya-text-dark);
    }

    .container-modern {
        border-top: 5px solid #a855f7;
        /* Purple accent at top */
        background: #fff;
        min-height: 100vh;
    }

    /* Header Styling */
    .loan-header-title {
        font-size: 1.6rem;
        font-weight: 800;
        color: #111827;
        letter-spacing: -0.02em;
    }

    .loan-status-pill {
        font-size: 0.65rem;
        background: #f1f5f9;
        color: #475569;
        padding: 0.35rem 0.85rem;
        border-radius: 100px;
        text-transform: uppercase;
        font-weight: 700;
        letter-spacing: 0.05em;
    }

    .btn-action-outline {
        border: 1px solid #e2e8f0;
        background: #fff;
        color: #334155;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.5rem 1rem;
        border-radius: 8px;
        display: flex;
        align-items: center;
        gap: 0.5rem;
        transition: all 0.2s;
    }

    .btn-action-outline:hover {
        background: #f8fafc;
        border-color: #cbd5e1;
    }

    /* Metric Cards V2 */
    .stats-card {
        background: #fff;
        border: 1px solid var(--card-border);
        border-radius: 14px;
        padding: 1.5rem;
        height: 100%;
        position: relative;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .stats-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 15px -3px rgb(0 0 0 / 0.05);
    }

    .stats-card::before {
        content: '';
        position: absolute;
        left: 0;
        top: 20%;
        bottom: 20%;
        width: 4px;
        border-radius: 0 4px 4px 0;
    }

    .card-principal::before {
        background: #3b82f6;
    }

    .card-paid::before {
        background: #10b981;
    }

    .card-receivable::before {
        background: #6366f1;
    }

    .card-arrears::before {
        background: #ef4444;
    }

    .stats-label {
        font-size: 0.65rem;
        font-weight: 800;
        text-transform: uppercase;
        color: var(--asipiya-text-muted);
        letter-spacing: 0.075em;
        margin-bottom: 0.75rem;
    }

    .stats-value {
        font-size: 1.6rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 0.25rem;
    }

    .stats-trend {
        font-size: 0.7rem;
        font-weight: 500;
    }

    .stats-icon-wrapper {
        position: absolute;
        top: 1.5rem;
        right: 1.5rem;
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    .bg-blue-soft {
        background: #eff6ff;
        color: #3b82f6;
    }

    .bg-green-soft {
        background: #ecfdf5;
        color: #10b981;
    }

    .bg-indigo-soft {
        background: #eef2ff;
        color: #6366f1;
    }

    .bg-red-soft {
        background: #fef2f2;
        color: #ef4444;
    }

    /* Financial Summary Bar */
    .fin-summary-bar {
        background: #fcfcfd;
        border: 1px solid #f1f5f9;
        border-radius: 12px;
        padding: 0.75rem 1.5rem;
        display: flex;
        flex-wrap: wrap;
        gap: 2rem;
        margin-bottom: 2rem;
    }

    .fin-item {
        display: flex;
        flex-direction: column;
    }

    .fin-label {
        font-size: 0.6rem;
        font-weight: 700;
        text-transform: uppercase;
        color: #94a3b8;
        margin-bottom: 0.15rem;
    }

    .fin-value {
        font-size: 0.8rem;
        font-weight: 700;
        color: #334155;
    }

    /* Tabs Styling V2 */
    .nav-modern-tabs {
        border-bottom: 1px solid #f1f5f9;
        gap: 2rem;
    }

    .nav-modern-tabs .nav-link {
        border: none;
        background: none;
        padding: 1rem 0;
        color: #94a3b8;
        font-size: 0.8rem;
        font-weight: 600;
        position: relative;
        transition: all 0.2s;
    }

    .nav-modern-tabs .nav-link:hover {
        color: #64748b;
    }

    .nav-modern-tabs .nav-link.active {
        color: #2563eb;
    }

    .nav-modern-tabs .nav-link.active::after {
        content: '';
        position: absolute;
        bottom: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: #2563eb;
        border-radius: 10px 10px 0 0;
    }

    .nav-actions {
        display: flex;
        align-items: center;
        gap: 1.25rem;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .nav-actions a {
        text-decoration: none;
        color: #2563eb;
        transition: opacity 0.2s;
    }

    .nav-actions a:hover {
        opacity: 0.8;
    }

    .text-danger-link {
        color: #ef4444 !important;
    }

    /* Profile Cards (3 column layout) */
    .profile-card {
        background: #fff;
        border: 1px solid #f1f5f9;
        border-radius: 16px;
        padding: 1.5rem;
        height: 100%;
    }

    .profile-card-title {
        font-size: 0.75rem;
        font-weight: 800;
        color: #334155;
        margin-bottom: 1.5rem;
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    .profile-card-title i {
        color: #6366f1;
    }

    .borrower-avatar-wrapper {
        text-align: center;
        margin-bottom: 1.25rem;
    }

    .borrower-avatar {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid #fff;
        box-shadow: 0 4px 10px rgba(0, 0, 0, 0.08);
    }

    .borrower-name {
        font-size: 1.1rem;
        font-weight: 800;
        color: #0f172a;
        margin-bottom: 0.25rem;
    }

    .borrower-id {
        font-size: 0.65rem;
        font-weight: 600;
        color: #94a3b8;
        display: block;
        margin-bottom: 1rem;
    }

    .btn-verify {
        background: #eff6ff;
        color: #2563eb;
        font-size: 0.65rem;
        font-weight: 700;
        border: 1px solid #dbeafe;
        padding: 0.25rem 1rem;
        border-radius: 100px;
        text-transform: uppercase;
        letter-spacing: 0.05em;
    }

    .data-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 0.85rem;
    }

    .data-item {
        display: flex;
        justify-content: space-between;
        align-items: flex-start;
    }

    .data-label {
        font-size: 0.7rem;
        font-weight: 500;
        color: #64748b;
    }

    .data-value {
        font-size: 0.7rem;
        font-weight: 700;
        color: #1e293b;
        text-align: right;
    }

    .portfolio-status-box {
        background: #eff6ff;
        border-radius: 10px;
        padding: 1rem;
        margin-bottom: 1.5rem;
    }

    .portfolio-status-title {
        font-size: 0.6rem;
        font-weight: 800;
        text-transform: uppercase;
        color: #2563eb;
        margin-bottom: 0.5rem;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .progress-minimal {
        height: 6px;
        background: #dbeafe;
        border-radius: 100px;
        overflow: hidden;
        margin-bottom: 0.5rem;
    }

    .progress-minimal-bar {
        height: 100%;
        background: #2563eb;
        border-radius: 100px;
    }

    /* Modern Table Style V3 */
    .table-luxury thead th {
        background: none !important;
        border-bottom: 1px solid #f1f5f9 !important;
        font-weight: 800 !important;
        color: #94a3b8 !important;
        font-size: 0.65rem !important;
        letter-spacing: 0.05em !important;
        text-transform: uppercase !important;
        padding: 1rem !important;
    }

    .table-luxury tbody td {
        padding: 1rem !important;
        font-size: 0.75rem !important;
        font-weight: 500 !important;
        color: #334155;
        vertical-align: middle;
        border-bottom: 1px solid #f8fafc !important;
    }

    .table-luxury tbody tr:hover {
        background-color: #fcfdfe;
    }

    .lux-badge {
        font-size: 0.6rem;
        font-weight: 800;
        padding: 0.35rem 0.75rem;
        border-radius: 100px;
        text-transform: uppercase;
    }

    .bg-paid-lux {
        background: #dcfce7;
        color: #166534;
    }

    .bg-overdue-lux {
        background: #fee2e2;
        color: #991b1b;
    }

    .bg-pending-lux {
        background: #eff6ff;
        color: #2563eb;
    }

    .bg-upcoming-lux {
        background: #f8fafc;
        color: #64748b;
    }

    .section-header-modern {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1.25rem;
    }

    .section-title-modern {
        font-size: 1rem;
        font-weight: 800;
        color: #0f172a;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .section-title-modern i {
        font-size: 1.25rem;
        color: #4f46e5;
    }

    /* Custom Scrollbar */
    .custom-scroll::-webkit-scrollbar {
        width: 6px;
        height: 6px;
    }

    .custom-scroll::-webkit-scrollbar-track {
        background: #f1f5f9;
    }

    .custom-scroll::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 10px;
    }

    .custom-scroll::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    /* Floating Action Button */
    .floating-action-btn {
        position: fixed;
        bottom: 2rem;
        right: 2rem;
        width: 60px;
        height: 60px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6366f1 0%, #8b5cf6 100%);
        border: none;
        box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        z-index: 1000;
        transition: all 0.3s ease;
        cursor: pointer;
    }

    .floating-action-btn:hover {
        transform: translateY(-5px) scale(1.05);
        box-shadow: 0 15px 30px rgba(99, 102, 241, 0.6);
    }

    /* Mobile Responsive */
    @media (max-width: 768px) {
        .container-modern {
            padding: 1rem !important;
            margin: 0.5rem !important;
        }

        .loan-header-title {
            font-size: 1.25rem;
        }

        .stats-card {
            padding: 1rem;
        }

        .stats-value {
            font-size: 1.25rem;
        }

        .floating-action-btn {
            width: 50px;
            height: 50px;
            font-size: 1.25rem;
            bottom: 1.5rem;
            right: 1.5rem;
        }
    }
</style>
@endsection

@section('content')
<div class="container-modern p-4 shadow-sm mx-3 my-3 rounded-4">
    <!-- Header Section -->
    <div class="d-flex align-items-center justify-content-between mb-2">

        <div class="d-flex align-items-start gap-3">

            <!-- Back Button -->
            <a href="{{ url()->previous() }}" class="btn btn-light rounded-circle shadow-sm d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                <i class="bi bi-arrow-left"></i>
            </a>

            <div>
                <h1 class="loan-header-title mb-2">
                    Loan Full Details
                    <span class="loan-status-pill bg-primary ms-3 mb-2 text-white">
                        {{ $loan->loan_status }} Portfolio
                    </span>
                </h1>

                <div class="small fw-medium bg-danger bg-opacity-10 text-black px-3 py-1 rounded-pill">
                    Comprehensive view of Loan #{{ $loan->loan_no }} |
                    Created on {{ \Carbon\Carbon::parse($loan->created_date_time)->format('M d, Y') }}
                </div>
            </div>

        </div>

        <div class="d-flex gap-2">
            <button class="btn-action-outline">
                <i class="bi bi-printer"></i> Print
            </button>
            <button class="btn-action-outline">
                <i class="bi bi-file-earmark-pdf"></i> Export PDF
            </button>
        </div>

    </div>

    <!-- Metric Stats Grid -->
    <div class="row g-4 mt-3 mb-4">
        <div class="col-md-3">
            <div class="stats-card card-principal">
                <div class="stats-label">Principal Balance</div>
                <div class="stats-value">LKR {{ number_format($loan->capital_balance, 2) }}</div>
                <div class="stats-trend text-primary">+2.5% from last month</div>
                <div class="stats-icon-wrapper bg-blue-soft"><i class="bi bi-wallet2"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card card-paid">
                <div class="stats-label">Total Paid</div>
                <div class="stats-value">LKR {{ number_format($loan->total_paid_amount, 2) }}</div>
                <div class="stats-trend text-success"><i class="bi bi-check-circle-fill"></i> Fully Reconciled</div>
                <div class="stats-icon-wrapper bg-green-soft"><i class="bi bi-cash-stack"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card card-receivable">
                <div class="stats-label">Total Receivable</div>
                <div class="stats-value">LKR {{ number_format($loan->total_loan_balance, 2) }}</div>
                <div class="stats-trend text-indigo">Next due in 4 days</div>
                <div class="stats-icon-wrapper bg-indigo-soft"><i class="bi bi-clock"></i></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stats-card card-arrears">
                <div class="stats-label">Arrears Amount</div>
                <div class="stats-value text-danger">LKR {{ number_format($loan->arrears_amount, 2) }}</div>
                <div class="stats-trend text-danger">Requires Attention</div>
                <div class="stats-icon-wrapper bg-red-soft"><i class="bi bi-exclamation-octagon"></i></div>
            </div>
        </div>
    </div>

    <!-- Financial Summary Bar -->
    <div class="section-title-modern mb-2 small fw-bold text-uppercase text-muted" style="font-size: 0.65rem; letter-spacing: 0.05em;">
        <i class="bi bi-shield-lock" style="font-size: 0.8rem;"></i> Loan Financial Summary
    </div>

    <div class="fin-summary-bar">
        <div class="fin-item">
            <span class="fin-label">Loan Stock</span>
            <span class="fin-value">LKR {{ $loanSummary['loan_stock'] ?? '0.00' }}</span>
        </div>
        <div class="fin-item">
            <span class="fin-label">Interest Amount</span>
            <span class="fin-value text-primary">{{ $loanSummary['interest_amount'] ?? '0.00' }}</span>
        </div>
        <div class="fin-item">
            <span class="fin-label">Full Amount</span>
            <span class="fin-value">{{ number_format($loan->total_loan_amount, 2) }}</span>
        </div>
        <div class="fin-item">
            <span class="fin-label">Total Penalties</span>
            <span class="fin-value text-danger">{{ $loanSummary['total_panalty_amount'] ?? '0.00' }}</span>
        </div>
        <div class="fin-item">
            <span class="fin-label">Paid Penalties</span>
            <span class="fin-value text-danger">{{ $loanSummary['paid_panalty_amount'] ?? '0.00' }}</span>
        </div>
        <div class="fin-item">
            <span class="fin-label">Penalty Bal.</span>
            <span class="fin-value text-danger">{{ $loanSummary['panalty_balance'] ?? '0.00' }}</span>
        </div>
        <div class="fin-item">
            <span class="fin-label">Interest Bal.</span>
            <span class="fin-value text-primary">{{ $loanSummary['interest_balance'] ?? '0.00' }}</span>
        </div>
        <div class="fin-item">
            <span class="fin-label">Total Outstanding</span>
            <span class="fin-value text-danger">LKR {{ $loanSummary['total_outstanding'] ?? '0.00' }}</span>
        </div>
        <div class="fin-item">
            <span class="fin-label">Maturity Date</span>
            <span class="fin-value"> {{ \Carbon\Carbon::parse($loan->maturity_date)->format('M d, Y') }}</span>
        </div>
    </div>


    <!-- Modern Tabs with Actions -->
    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
        <nav class="nav nav-modern-tabs">
            <a class="nav-link active" data-bs-toggle="tab" href="#profile_tab">Profile & Team</a>
            <a class="nav-link" data-bs-toggle="tab" href="#policy_tab">Policy Details</a>
            <a class="nav-link" data-bs-toggle="tab" href="#documents_tab">Documents</a>
            <a class="nav-link" data-bs-toggle="tab" href="#guarantors_tab">Guarantors</a>
            <a class="nav-link" data-bs-toggle="tab" href="#charges_tab">Other Charges</a>
        </nav>
        <div class="nav-actions">
            <a href="#" data-bs-toggle="modal" data-bs-target="#loanApprovalModal">Approval Process</a>
            <span class="text-muted opacity-25">|</span>
            <a href="#" class="btn-kyc" data-acc-id="{{ $customerData['acc_center_cus_id'] }}">KYC Check</a>
            <span class="text-muted opacity-25">|</span>
            <a href="#" class="text-danger-link btn-charge" data-id="{{ $id }}" data-loan-no="{{ $loan->loan_no }}">+ Add Charge</a>
        </div>
    </div>

    <!-- Tab Content Container -->
    <div class="tab-content" id="loanModernTabsContent">
        <!-- Tab 1: Profile & Team -->
        <div class="tab-pane fade show active" id="profile_tab" role="tabpanel">
            <div class="row g-4 mb-5">
                <!-- Col 1: Borrower Profile -->
                <div class="col-lg-4">
                    <div class="profile-card">
                        <div class="profile-card-title"><i class="bi bi-person-badge"></i> Borrower Profile</div>
                        <div class="borrower-avatar-wrapper">
                            <img src="{{ $customerData['image'] }}" class="borrower-avatar" alt="User">
                            <h5 class="borrower-name mt-2">{{ $customerData['name'] }}</h5>
                            <span class="borrower-id">ID: #{{ $customerData['id'] }} | NIC: {{ $customerData['nic'] }}</span>
                            <button class="btn-verify btn-kyc" data-acc-id="{{ $customerData['acc_center_cus_id'] }}">View Full KYC</button>
                        </div>
                        <div class="data-grid mt-4">
                            <div class="data-item">
                                <span class="data-label">Date of Birth</span>
                                <span class="data-value">{{ $customerData['dob'] ?? '1991-06-12' }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Gender</span>
                                <span class="data-value">{{ $customerData['gender'] ?? 'Male' }}</span>
                            </div>
                            <div class="data-item border-top pt-2">
                                <span class="data-label">Contact No</span>
                                <span class="data-value text-primary fw-bold">{{ $customerData['contact'] }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Email</span>
                                <span class="data-value">{{ $customerData['email'] ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Col 2: Management Team -->
                <div class="col-lg-4">
                    <div class="profile-card">
                        <div class="profile-card-title"><i class="bi bi-diagram-3"></i> Management Team</div>
                        <div class="data-grid">
                            <div class="data-item">
                                <span class="data-label">Lending Officer</span>
                                <span class="data-value">{{ $loan->lending_officer_name }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Recovery Officer</span>
                                <span class="data-value">{{ $loan->recovery_officer_name }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Loan Created By</span>
                                <span class="data-value">{{ $loan->created_by_name ?? 'Unknown' }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Disbursed By</span>
                                <span class="data-value">{{ $loan->disbursed_by_name ?? 'Unknown' }}</span>
                            </div>
                            <div class="data-item mb-3">
                                <span class="data-label">System Created At</span>
                                <span class="data-value">{{ $loan->created_date_time }}</span>
                            </div>

                            <div class="mt-auto border-top pt-3">
                                <span class="fin-label d-block mb-1">Internal Notes</span>
                                <p class="small text-muted italic" style="font-size: 0.65rem; line-height: 1.4;">
                                    "Borrower has strong credit history in rural sector. Approved under standard business development policy B-22."
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Col 3: Loan Quick Facts -->
                <div class="col-lg-4">
                    <div class="profile-card">
                        <div class="profile-card-title"><i class="bi bi-lightning-charge"></i> Loan Quick Facts</div>

                        <div class="portfolio-status-box">
                            <div class="portfolio-status-title">
                                <span>Repayment Status</span>
                                @php
                                $rate = (float)($loan->repayment_rate ?? 0);
                                $statusLabel = 'CRITICAL';
                                $statusClass = 'bg-danger';

                                if ($rate >= 90) {
                                $statusLabel = 'HEALTHY';
                                $statusClass = 'bg-success';
                                } elseif ($rate >= 75) {
                                $statusLabel = 'GOOD';
                                $statusClass = 'bg-primary';
                                } elseif ($rate >= 50) {
                                $statusLabel = 'WARNING';
                                $statusClass = 'bg-warning text-dark';
                                }
                                @endphp
                                <span class="badge {{ $statusClass }} text-white p-1" style="font-size: 0.5rem;">{{ $statusLabel }}</span>
                            </div>
                            <div class="progress-minimal">
                                <div class="progress-minimal-bar {{ $statusClass }}" style="width: {{ $rate }}%;"></div>
                            </div>
                            <div class="text-muted" style="font-size: 0.5rem; font-weight: 600;">
                                {{ number_format($rate, 2) }}% On-time performance
                            </div>
                        </div>

                        <div class="data-grid">
                            <div class="data-item">
                                <span class="data-label">Total Installments Count</span>
                                <span class="data-value fw-bold text-primary">{{ $loan->installment_count }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Paid Installments</span>
                                <span class="data-value">{{ $loan->paid_installments }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Arrears Installments Count</span>
                                <span class="data-value">{{ $loan->unpaid_installments }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Future Installments Count</span>
                                <span class="data-value">{{ $loan->future_installments }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 2: Policy Details -->
        <div class="tab-pane fade" id="policy_tab" role="tabpanel">
            <div class="row g-4 mb-5">
                <div class="col-md-4">
                    <div class="profile-card">
                        <div class="profile-card-title"><i class="bi bi-shield-check"></i> Product Parameters</div>
                        <div class="data-grid">
                            <div class="data-item">
                                <span class="data-label">Loan Type</span>
                                <span class="data-value text-primary text-uppercase">{{ $loan->loan_type }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Product</span>
                                <span class="data-value text-primary text-uppercase">{{ $loan->product_name }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Product Type</span>
                                <span class="data-value text-primary text-uppercase">{{ $loan->product_item_name }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Interest Method</span>
                                <span class="data-value text-capitalize">{{ str_replace('_', ' ', $loan->interest_method) }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Duration</span>
                                <span class="data-value">{{ $productData['loan_period'] }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Interest Rate</span>
                                <span class="data-value text-danger">{{ $productData['interest_rate'] }}</span>
                            </div>
                            
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="profile-card">
                        <div class="profile-card-title"><i class="bi bi-truck"></i> Recovery & Collection</div>
                        <div class="data-grid">
                            <div class="data-item">
                                <span class="data-label">Route / Center</span>
                                <span class="data-value">{{ $customerData['route'] }} / {{ $customerData['center'] }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Collection Type</span>
                                <span class="data-value text-uppercase">{{ $loan->collection_period_type }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Frequency / Day</span>
                                <span class="data-value">{{ $loan->collection_duration }} Day(s) / {{ $loan->collection_day ?: 'N/A' }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">First Collection</span>
                                <span class="data-value text-info">{{ $loan->first_collection_date }}</span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="profile-card">
                        <div class="profile-card-title"><i class="bi bi-piggy-bank"></i> Penalty & Savings</div>
                        <div class="data-grid">
                            <div class="data-item">
                                <span class="data-label">Penalty Rate</span>
                                <span class="data-value">{{ $loan->panelty_rate }}% ({{ $loan->panelty_method }})</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Grace Period</span>
                                <span class="data-value">{{ $loan->panelty_start_after_days }} Days Grace</span>
                            </div>
                            <div class="data-item border-top pt-2">
                                <span class="data-label">Savings Status</span>
                                <span class="data-value text-capitalize {{ $loan->saving_acount_status == 'active' ? 'text-success' : 'text-danger' }}">{{ $loan->saving_acount_status }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Saved Balance</span>
                                <span class="data-value text-success font-bold">LKR {{ $customerData['total_savings'] }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Tab 3: Documents -->
        <div class="tab-pane fade" id="documents_tab" role="tabpanel">
            <div class="profile-card mb-5">
                <div class="profile-card-title"><i class="bi bi-file-earmark-check"></i> Supporting Documents</div>
                <div class="data-grid">
                    @forelse($loan->documents as $doc)
                    <div class="data-item py-2 border-bottom">
                        <span class="data-label text-truncate" style="max-width: 300px;">{{ $doc->document_name ?? 'Loan Attachment' }}</span>
                        <a href="{{ asset('storage/' . $doc->document_path) }}" target="_blank" class="text-primary fw-bold" style="font-size: 0.7rem;">View Document</a>
                    </div>
                    @empty
                    <div class="text-center py-5 opacity-50">
                        <i class="bi bi-file-earmark-x fs-1 d-block mb-2"></i>
                        <span class="small">No documents uploaded</span>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Tab 4: Guarantors -->
        <div class="tab-pane fade" id="guarantors_tab" role="tabpanel">
            <div class="row g-4 mb-5">
                @forelse($guarantors as $guarantor)
                <div class="col-md-4">
                    <div class="profile-card h-100">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <img src="{{ $guarantor['image'] }}" class="rounded shadow-sm" style="width: 50px; height: 50px; object-fit: cover;" alt="G">
                            <div>
                                <h6 class="mb-0 fw-bold">{{ $guarantor['name'] }}</h6>
                                <span class="badge bg-light text-dark border" style="font-size: 0.55rem;">{{ $guarantor['type'] }}</span>
                            </div>
                        </div>
                        <div class="data-grid">
                            <div class="data-item">
                                <span class="data-label">NIC No</span>
                                <span class="data-value">{{ $guarantor['nic'] }}</span>
                            </div>
                            <div class="data-item">
                                <span class="data-label">Contact</span>
                                <span class="data-value text-primary fw-bold">{{ $guarantor['contact'] }}</span>
                            </div>
                            <div class="mt-2">
                                <button class="btn btn-sm btn-outline-primary w-100 py-1 btn-kyc" style="font-size: 0.65rem;" data-acc-id="{{ $guarantor['acc_center_cus_id'] }}">View KYC</button>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12 text-center py-5 opacity-50">
                    <i class="bi bi-people fs-1 d-block mb-2"></i>
                    <span class="small">No guarantors assigned</span>
                </div>
                @endforelse
            </div>
        </div>

        <!-- Tab 5: Other Charges -->
        <div class="tab-pane fade" id="charges_tab" role="tabpanel">
            <div class="profile-card mb-5">
                <div class="profile-card-title"><i class="bi bi-calculator"></i> Other Charges Schedule</div>
                <div class="table-responsive">
                    <table class="table table-luxury modern-table mb-0">
                        <thead>
                            <tr>
                                <th>Description</th>
                                <th>Deduction Type</th>
                                <th class="text-end">Amount</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($otherChargesList as $oc)
                            <tr>
                                <td>{{ $oc['description'] }}</td>
                                <td><span class="badge bg-light text-dark">{{ $oc['deduction_type'] }}</span></td>
                                <td class="text-end fw-bold">LKR {{ $oc['amount'] }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted small">No other charges found</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>


    <!-- Full Width: Installment Schedule -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="section-header-modern">
                <div class="section-title-modern">
                    <i class="bi bi-calendar3"></i> Installment Payment Schedule
                </div>
            </div>
            <div class="card-modern shadow-sm border-0 overflow-hidden">
                <div class="table-responsive custom-scroll" style="max-height: 550px;">
                    <table class="table table-luxury modern-table mb-0" id="installment_schedule_table" style="white-space: nowrap;">
                        <thead class="sticky-top bg-white z-1">
                            <tr>
                                <th>Ins. No</th>
                                <th>Due Date</th>
                                <th>Coll. Date</th>
                                <th>Penalty Date</th>
                                <th>Ins. Amount</th>
                                <th>Capital</th>
                                <th>Interest</th>
                                <th>Penalty</th>
                                <th>Total Amount</th>
                                <th>Paid</th>
                                <th>Penalty Bal.</th>
                                <th>Interest Bal.</th>
                                <th>Capital Bal.</th>
                                <th>Savings Bal.</th>
                                <th>Total Balance</th>
                                <th>Repayment Rate</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($scheduleRows as $row)
                            <tr>
                                <td class="fw-bold">#{{ $row['no'] }}</td>
                                <td>{{ $row['due_date'] }}</td>
                                <td>{{ $row['collection_date'] }}</td>
                                <td class="text-muted small">{{ $row['penalty_date'] }}</td>
                                <td class="fw-semibold">{{ $row['installment_amount'] }}</td>
                                <td>{{ $row['capital'] }}</td>
                                <td>{{ $row['interest'] }}</td>
                                <td class="text-danger">{{ $row['penalty'] }}</td>
                                <td class="fw-bold text-primary">{{ $row['total_amount'] }}</td>
                                <td class="text-success">{{ $row['paid'] }}</td>
                                <td class="text-danger">{{ $row['penalty_balance'] }}</td>
                                <td>{{ $row['interest_balance'] }}</td>
                                <td>{{ $row['capital_balance'] }}</td>
                                <td>{{ $row['saving_balance'] }}</td>
                                <td class="fw-bold">{{ $row['total_balance'] }}</td>
                                <td class="{{ (float)str_replace(',', '', $row['repayment_status']) > 0 ? 'text-danger' : 'text-success' }}">
                                    {{ $row['repayment_status'] }}
                                </td>
                                <td>
                                    <span class="badge-modern {{ $row['status'] == 'PAID' ? 'badge-paid' : ($row['status'] == 'OVERDUE' ? 'badge-overdue' : 'badge-upcoming') }}">
                                        {{ $row['status'] }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Full Width Section: Payment History -->
    <div class="row mt-4 mb-5">
        <div class="col-12">
            <div class="section-header-modern">
                <div class="section-title-modern">
                    <i class="bi bi-clock-history"></i> Payment History (All Transactions)
                </div>
                <button class="btn-action-outline ms-auto">
                    <i class="bi bi-printer me-1"></i> Print History
                </button>
            </div>
            <div class="card-modern shadow-sm border-0">
                <div class="table-responsive">
                    <table class="table table-luxury modern-table" id="payment_history_table" style="white-space: nowrap;">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Option</th>
                                <th>Collected Acct</th>
                                <th>Collected By</th>
                                <th class="text-end">Capital</th>
                                <th class="text-end">Interest</th>
                                <th class="text-end">Penalty</th>
                                <th class="text-end">Saving</th>
                                <th class="text-end">Others</th>
                                <th class="text-end">Total Paid</th>
                                <th class="text-end">Balance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($paymentHistory as $payment)
                            <tr>
                                <td>{{ $payment['date'] }}</td>
                                <td>{{ $payment['option'] }}</td>
                                <td>{{ $payment['collected_account'] }}</td>
                                <td class="fw-bold">{{ $payment['user_name'] }}</td>
                                <td class="text-end">{{ $payment['paid_capital'] }}</td>
                                <td class="text-end">{{ $payment['paid_interest'] }}</td>
                                <td class="text-end text-danger">{{ $payment['paid_penalty'] }}</td>
                                <td class="text-end text-success">{{ $payment['paid_saving'] }}</td>
                                <td class="text-end">{{ $payment['paid_other'] }}</td>
                                <td class="text-end fw-bold text-primary">LKR {{ $payment['total_paid'] }}</td>
                                <td class="text-end fw-bold">{{ $payment['balance_after'] }}</td>
                             
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <!-- Full Width Section: Loan Audit Logs -->
        <div class="row mt-4 mb-5">
            <div class="col-12">
                <div class="section-header-modern">
                    <div class="section-title-modern">
                        <i class="bi bi-journal-text"></i> Loan Audit Logs (Full Activity Trail)
                    </div>
                </div>
                <div class="card-modern shadow-sm border-0">
                    <div class="table-responsive">
                        <table class="table table-luxury modern-table" id="loan_logs_table" style="white-space: nowrap;">
                            <thead>
                                <tr>
                                    <th>Date & Time</th>
                                    <th>Type</th>
                                    <th>Description</th>
                                    <th class="text-end">Amount</th>
                                    <th class="text-end">Capital</th>
                                    <th class="text-end">Interest</th>
                                    <th class="text-end">Penalty</th>
                                    <th class="text-end">Saving</th>
                                    <th class="text-end">Cap. Balance</th>
                                    <th class="text-end">Total Balance</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($loanLogs as $log)
                                <tr>
                                    <td>{{ $log['date_time'] }}</td>
                                    <td><span class="badge bg-light text-dark border">{{ $log['type'] }}</span></td>
                                    <td class="small">{{ $log['description'] }}</td>
                                    <td class="text-end fw-bold">{{ $log['amount'] }}</td>
                                    <td class="text-end">{{ $log['paid_capital'] }}</td>
                                    <td class="text-end">{{ $log['paid_interest'] }}</td>
                                    <td class="text-end text-danger">{{ $log['paid_penalty'] }}</td>
                                    <td class="text-end text-success">{{ $log['paid_saving'] }}</td>
                                    <td class="text-end">{{ $log['capital_balance'] }}</td>
                                    <td class="text-end fw-bold text-primary">{{ $log['total_balance'] }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- End container-fluid -->

    @include('pages.Loans.LoanModals')
</div>
@endsection

@section('script')
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap5.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        // Initialize Select2 for modals
        $('.select2-modal').select2({
            dropdownParent: $('.modal'),
            width: '100%',
        });

        // Initialize Tables
        const cleanConfig = {
            processing: true,
            searching: false,
            paging: false,
            info: false,
            ordering: false,
            language: {
                emptyTable: "No records found"
            }
        };

        $('#modal_approval_table').DataTable(cleanConfig);
        $('#installment_schedule_table').DataTable({
            ...cleanConfig,
            paging: true,
            pageLength: 20
        });
        $('#payment_history_table').DataTable(cleanConfig);
        $('#loan_logs_table').DataTable({
            ...cleanConfig,
            paging: true,
            pageLength: 20
        });

        // --- Comment Logic ---
        $(document).on('click', '.btn-comment', function() {
            const id = $(this).data('id');
            const loanNo = $(this).data('loan-no');
            $('#comment_loan_id').val(id);
            $('#comment_loan_no_display').text(loanNo);
            $('#commentDescription').val('');
            $('#loanCommentModal').modal('show');
            fetchComments(id);
        });

        $('#loanCommentForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#btnAddComment');
            const originalHtml = btn.html();
            btn.prop('disabled', true).html('<i class="ri-loader-4-line ri-spin me-1"></i> Saving...');

            $.ajax({
                url: "{{ route('loan-comments.store') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message,
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000
                        });
                        $('#commentDescription').val('');
                        fetchComments($('#comment_loan_id').val());
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                complete: function() {
                    btn.prop('disabled', false).html(originalHtml);
                }
            });
        });

        function fetchComments(loanId) {
            const list = $('#commentsList');
            $.ajax({
                url: `/loan-comments/${loanId}`,
                method: "GET",
                success: function(response) {
                    if (response.success) {
                        list.empty();
                        if (response.data.length === 0) {
                            list.append('<div class="text-center py-5 text-muted opacity-50"><p>No comments recorded yet.</p></div>');
                        } else {
                            response.data.forEach(comment => {
                                const date = new Date(comment.created_at).toLocaleString();
                                list.append(`
                                    <div class="card mb-3 border-0 bg-light rounded-4 shadow-sm">
                                        <div class="card-body p-3">
                                            <p class="mb-2 text-dark" style="line-height: 1.5;">${comment.description}</p>
                                            <div class="d-flex justify-content-between align-items-center mt-2 pt-2 border-top border-secondary-subtle">
                                                <span class="text-muted small fw-medium"><i class="ri-user-line me-1"></i> ${comment.user_name}</span>
                                                <span class="text-muted small fw-medium"><i class="ri-time-line me-1"></i> ${date}</span>
                                            </div>
                                        </div>
                                    </div>
                                `);
                            });
                        }
                    }
                }
            });
        }

        // --- Charge Logic ---
        $(document).on('click', '.btn-charge', function() {
            const id = $(this).data('id');
            const loanNo = $(this).data('loan-no');
            $('#charge_loan_id').val(id);
            $('#charge_loan_no_display').text(loanNo);
            $('#loanChargeForm')[0].reset();
            $('#chargeDesc').val('').trigger('change');
            $('#loanChargeModal').modal('show');
        });

        $('#chargeType').on('change', function() {
            const label = $(this).val() === 'percentage' ? 'Rate (%)' : 'Amount (LKR)';
            $('#chargeValLabel').text(label);
        });

        $('#loanChargeForm').on('submit', function(e) {
            e.preventDefault();
            const btn = $('#btnSubmitCharge');
            const originalHtml = btn.html();
            btn.prop('disabled', true).html('<i class="ri-loader-4-line ri-spin me-1"></i> Adding...');

            $.ajax({
                url: "{{ route('loan-charges.store') }}",
                method: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    if (response.success) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Success',
                            text: response.message
                        });
                        $('#loanChargeModal').modal('hide');
                        setTimeout(() => location.reload(), 1500);
                    } else {
                        Swal.fire('Error', response.message, 'error');
                    }
                },
                complete: function() {
                    btn.prop('disabled', false).html(originalHtml);
                }
            });
        });


        // --- KYC Logic ---
        $(document).on('click', '.btn-kyc', function(e) {
            e.preventDefault();
            const accId = $(this).data('acc-id');
            if (typeof window.openKycPage === 'function') {
                window.openKycPage(accId);
            } else {
                console.error("openKycPage function is not defined");
            }
        });

        console.log("Modern Loan View V2 Initialized");
    });
</script>
@endsection