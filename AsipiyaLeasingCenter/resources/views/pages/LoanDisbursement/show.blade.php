@extends('layout.admin')

@section('head')
<style>
    :root {
        --asipiya-primary: #4f46e5;
        --asipiya-primary-soft: rgba(79, 70, 229, 0.08);
        --asipiya-success: #10b981;
        --asipiya-warning: #f59e0b;
        --asipiya-danger: #ef4444;
        --asipiya-slate-50: #f8fafc;
        --asipiya-slate-100: #f1f5f9;
        --asipiya-slate-200: #e2e8f0;
        --asipiya-slate-400: #94a3b8;
        --asipiya-slate-600: #475569;
        --asipiya-slate-800: #1e293b;
    }

    .detail-container {
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
        color: var(--asipiya-slate-800);
    }

    .premium-card {
        background: #fff;
        border: 1px solid var(--asipiya-slate-200);
        border-radius: 1.25rem;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }

    .premium-card:hover {
        box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.08);
    }

    .stat-widget {
        padding: 1.5rem;
        border-radius: 1rem;
        background: #fff;
        border: 1px solid var(--asipiya-slate-100);
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
        height: 100%;
    }

    /* Typography & Labels */
    .text-label-caps {
        font-size: 0.65rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.075em;
        color: var(--asipiya-slate-400);
        margin-bottom: 0.5rem;
        display: block;
    }

    .text-value-bold {
        font-weight: 700;
        font-size: 1.15rem;
        color: var(--asipiya-slate-800);
    }

    .text-value-medium {
        font-weight: 600;
        font-size: 0.95rem;
    }

    /* Section Headers */
    .section-title {
        font-size: 0.85rem;
        font-weight: 800;
        text-transform: uppercase;
        letter-spacing: 0.1em;
        color: var(--asipiya-slate-600);
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }

    .section-title i {
        font-size: 1.1rem;
        color: var(--asipiya-primary);
    }

    /* Table Adjustments */
    .modern-table {
        margin-bottom: 0;
    }

    .modern-table thead th {
        background-color: var(--asipiya-slate-50);
        padding: 1rem;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        border: none;
        color: var(--asipiya-slate-600);
    }

    .modern-table tbody td {
        padding: 1rem;
        border-bottom: 1px solid var(--asipiya-slate-100);
        vertical-align: middle;
        font-size: 0.85rem;
    }

    .schedule-scroll {
        max-height: 480px;
        overflow-y: auto;
    }

    /* Info Strip */
    .info-strip-item {
        padding: 0.75rem 1rem;
        border-radius: 0.75rem;
        background: var(--asipiya-slate-50);
        margin-bottom: 0.5rem;
    }

    /* Buttons */
    .btn-action {
        border-radius: 0.75rem !important;
        font-weight: 600;
        font-size: 0.85rem;
        padding: 0.6rem 1.25rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .sticky-header {
        position: sticky;
        top: 70px;
        z-index: 100;
        background: rgba(255, 255, 255, 0.9);
        backdrop-filter: blur(8px);
        margin-top: -1.5rem;
        padding: 0.75rem 0;
    }

    .badge-modern {
        font-size: 0.7rem;
        font-weight: 700;
        padding: 0.35rem 0.85rem;
        border-radius: 100px;
    }
</style>
@endsection

@section('content')
@php
$cExtData = $loan->customer->external_data ?? [];
$cPhoto = $cExtData['customer'][0]['Customer_Photo'] ?? null;

// Address formatting
$addressParts = [];
if (isset($cExtData['customer'][0])) {
$cData = $cExtData['customer'][0];
if (!empty($cData['Per_Address_Line_1'])) $addressParts[] = $cData['Per_Address_Line_1'];
if (!empty($cData['Per_Address_Line_2'])) $addressParts[] = $cData['Per_Address_Line_2'];
if (!empty($cData['Per_Address_Line_3'])) $addressParts[] = $cData['Per_Address_Line_3'];
if (!empty($cData['Postal_City'])) $addressParts[] = $cData['Postal_City'];
if (!empty($cData['Postal_Province'])) $addressParts[] = $cData['Postal_Province'];
}

$cAddress = !empty($addressParts) ? implode(', ', $addressParts) : $loan->customer->address;
@endphp
<div class="px-2 px-md-4 detail-container pb-5">
    <!-- Header Section -->
    <div class="sticky-header mb-4">
        <div class="premium-card p-3">
            <div class="row align-items-center">
                <div class="col-sm-6">
                    <div class="d-flex align-items-center gap-3">
                        <a href="{{ route('loan-disbursement.index') }}" class="btn btn-light rounded-circle p-0 d-flex align-items-center justify-content-center" style="width: 42px; height: 42px; background: #fff; border: 1px solid var(--asipiya-slate-200);">
                            <i class="ri-arrow-left-line fs-5"></i>
                        </a>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-0">
                                <h4 class="mb-0 fw-bold">{{ $loan->loan_no ?? $leasing->customer_leasing_loan_no }}</h4>
                                <span class="badge bg-warning-subtle text-warning badge-modern border border-warning">Pending Issue</span>
                            </div>
                            <small class="text-muted fw-medium ls-wider text-uppercase" style="font-size: 0.65rem;">Disbursement Pipeline</small>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6 text-sm-end">
                    <button type="button" class="btn btn-primary btn-action disburse-btn shadow-sm ripple" data-id="{{ $loan->id }}">
                        <i class="ri-hand-coin-line fs-5"></i> Execute Disbursement
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Widgets Strip -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="premium-card stat-widget">
                <span class="text-label-caps">Principal Amount</span>
                <span class="text-value-bold text-primary">LKR {{ number_format($loan->loan_amount, 2) }}</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="premium-card stat-widget">
                <span class="text-label-caps">Repayment Total</span>
                <h4 class="text-value-bold mb-0">LKR {{ number_format($loan->total_loan_amount, 2) }}</h4>
            </div>
        </div>
        <div class="col-md-3">
            <div class="premium-card stat-widget">
                <span class="text-label-caps">Interest Yield</span>
                <span class="text-value-bold text-success">LKR {{ number_format($loan->interest_amount, 2) }}</span>
            </div>
        </div>
        <div class="col-md-3">
            <div class="premium-card stat-widget">
                <span class="text-label-caps">Installments</span>
                <span class="text-value-bold">{{ $loan->collection_duration }} Periods</span>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Info Columns -->
        <div class="col-lg-7">
            <!-- Loan Configuration Detail -->
            <div class="premium-card mb-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h6 class="section-title mb-0"><i class="ri-equalizer-line"></i> Technical Parameters</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-6">
                            <div class="info-strip-item">
                                <span class="text-label-caps mb-1">Assigned Product</span>
                                <span class="text-value-medium">{{ $loan->product->product_name ?? 'N/A' }}</span>
                            </div>
                            <div class="info-strip-item">
                                <span class="text-label-caps mb-1">Interest Method</span>
                                <span class="text-value-medium">{{ str_replace('_', ' ', ucwords($loan->interest_method ?? '', '_')) }}</span>
                            </div>
                            <div class="info-strip-item">
                                <span class="text-label-caps mb-1">Interest Rate</span>
                                <span class="text-value-medium">{{ $loan->interest_rate ?? 0 }}% (Annual)</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-strip-item">
                                <span class="text-label-caps mb-1">Lease Application No</span>
                                <span class="text-value-medium text-primary">{{ $leasing->customer_leasing_loan_no ?? '-' }}</span>
                            </div>
                            <div class="info-strip-item">
                                <span class="text-label-caps mb-1">Registration Date</span>
                                <span class="text-value-medium">{{ $leasing->created_at ? $leasing->created_at->format('Y-m-d') : '-' }}</span>
                            </div>
                            <div class="info-strip-item">
                                <span class="text-label-caps mb-1">First Collection</span>
                                <span class="text-value-medium">{{ $loan->first_collection_date ?: 'Immediate' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Vehicle Assets Detail -->
            @if($leasing->vehicle)
            <div class="premium-card mb-4 overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h6 class="section-title mb-0"><i class="ri-car-fill"></i> Leased Asset Details</h6>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="info-strip-item">
                                <span class="text-label-caps mb-1">Registration No</span>
                                <span class="text-value-bold text-dark">{{ $leasing->vehicle->registered_no ?? 'Unregistered' }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-strip-item">
                                <span class="text-label-caps mb-1">Make / Brand</span>
                                <span class="text-value-medium">{{ $leasing->vehicle->vehicleMake->vehicle_make_name ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="info-strip-item">
                                <span class="text-label-caps mb-1">Model</span>
                                <span class="text-value-medium">{{ $leasing->vehicle->vehicleModel->vehicle_model_name ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-strip-item">
                                <span class="text-label-caps mb-1">YOM</span>
                                <span class="text-value-medium">{{ $leasing->vehicle->manufacturing_year ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="info-strip-item">
                                <span class="text-label-caps mb-1">Engine CC</span>
                                <span class="text-value-medium">{{ $leasing->vehicle->engine_cc ?? '-' }}</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="info-strip-item">
                                <span class="text-label-caps mb-1">Chasis No</span>
                                <span class="text-value-medium small">{{ $leasing->vehicle->chasis_no ?? '-' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <!-- Modernized Installment Schedule -->
            <div class="premium-card overflow-hidden">
                <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="section-title mb-0"><i class="ri-calendar-event-line"></i> Repayment Projection</h6>
                    <span class="badge bg-light text-dark badge-modern border">{{ count($schedule) }} Active Rows</span>
                </div>
                <div class="card-body p-0">
                    <div class="schedule-scroll">
                        <table class="table modern-table table-hover">
                            <thead class="sticky-top">
                                <tr>
                                    <th class="text-center">#</th>
                                    <th>Due Date</th>
                                    <th class="text-end">Principal</th>
                                    <th class="text-end">Interest</th>
                                    <th class="text-end text-primary">Saving</th>
                                    <th class="text-end text-warning">Charges</th>
                                    <th class="text-end text-success">Total Due</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($schedule as $row)
                                <tr>
                                    <td class="text-center fw-bold text-muted">{{ $row['no'] }}</td>
                                    <td>{{ $row['due_date'] }}</td>
                                    <td class="text-end">LKR {{ number_format($row['capital'], 2) }}</td>
                                    <td class="text-end">LKR {{ number_format($row['interest'], 2) }}</td>
                                    <td class="text-end">LKR {{ number_format($row['saving'] ?? 0, 2) }}</td>
                                    <td class="text-end">LKR {{ number_format($row['charges'] ?? 0, 2) }}</td>
                                    <td class="text-end fw-bold text-dark">LKR {{ number_format($row['total_due'], 2) }}</td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Columns -->
        <div class="col-lg-5">
            <!-- Customer Identity Card -->
            <div class="premium-card mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h6 class="section-title mb-0"><i class="ri-user-follow-line"></i> Customer Assignment</h6>
                </div>
                <div class="card-body p-4">
                    <div class="d-flex align-items-center mb-4">
                        <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-3 overflow-hidden" style="width: 56px; height: 56px; font-size: 1.5rem; font-weight: 800;">
                            @if(!empty($cPhoto))
                            <img src="{{ $cPhoto }}" alt="Customer" style="width: 100%; height: 100%; object-fit: cover;">
                            @else
                            {{ substr($loan->customer->first_name, 0, 1) }}
                            @endif
                        </div>
                        <div>
                            <h5 class="fw-bold mb-0 text-dark">{{ $loan->customer->full_name }}</h5>
                            <span class="badge bg-light text-muted border px-2 py-1 mt-1">{{ $loan->customer->customer_code }}</span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-6">
                            <span class="text-label-caps">Identification</span>
                            <span class="text-value-medium">{{ $loan->customer->new_nic }}</span>
                        </div>
                        <div class="col-6">
                            <span class="text-label-caps">Primary Phone</span>
                            <span class="text-value-medium">{{ $loan->customer->contact_no }}</span>
                        </div>
                        <div class="col-12">
                            <span class="text-label-caps">Residential Address</span>
                            <span class="text-value-medium small">{{ $cAddress }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Logistics and Organizational Hierarchy -->
            <div class="premium-card mb-4">
                <div class="card-header bg-white py-2 px-4 border-bottom">
                    <h6 class="section-title mb-0" style="font-size: 0.75rem;"><i class="ri-map-pin-2-line"></i> Location Matrix</h6>
                </div>
                <div class="card-body p-3">
                    <div class="row g-0 text-center">
                        <div class="col-4 border-end">
                            <span class="text-label-caps mb-1">Route</span>
                            <span class="text-value-medium small d-block">{{ $loan->route ? $loan->route->route_name : 'No Route' }}</span>
                        </div>
                        <div class="col-4 border-end">
                            <span class="text-label-caps mb-1">Center</span>
                            <span class="text-value-medium small d-block">{{ $loan->center ? $loan->center->center_name : 'No Center' }}</span>
                        </div>
                        <div class="col-4">
                            <span class="text-label-caps mb-1">Group</span>
                            <span class="text-value-medium small d-block">{{ $loan->group ? $loan->group->name : '-' }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Guarantor Oversight -->
            @if($loan->guarantors->count() > 0)
            <div class="premium-card mb-4">
                <div class="card-header bg-white py-3 px-4 border-bottom">
                    <h6 class="section-title mb-0"><i class="ri-shield-user-line"></i> Financial Guarantors</h6>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @foreach($loan->guarantors as $index => $guarantor)
                        @php
                        $gPhoto = null;
                        // Check family in main customer's external data
                        if (!empty($cExtData['family'])) {
                        foreach($cExtData['family'] as $fam) {
                        if(isset($fam['relativeCustomer']['idCompany_Customer']) && $fam['relativeCustomer']['idCompany_Customer'] == $guarantor->customer->acc_center_cus_id) {
                        $gPhoto = $fam['relativeCustomer']['Customer_Photo'] ?? null;
                        break;
                        }
                        }
                        }
                        // Fallback to fetch guarantor's own external data
                        if (empty($gPhoto)) {
                        $gExtData = $guarantor->customer->external_data ?? [];
                        $gPhoto = $gExtData['customer'][0]['Customer_Photo'] ?? null;
                        }
                        @endphp
                        <div class="list-group-item p-3 border-0 border-bottom">
                            <div class="d-flex align-items-center mb-1">
                                <div class="bg-primary-soft text-primary rounded-circle d-flex align-items-center justify-content-center me-3 overflow-hidden border border-primary-subtle" style="width: 42px; height: 42px; font-size: 1.2rem; font-weight: 600; flex-shrink: 0;">
                                    @if(!empty($gPhoto))
                                    <img src="{{ $gPhoto }}" alt="{{ $guarantor->customer->first_name }}" style="width: 100%; height: 100%; object-fit: cover;">
                                    @else
                                    {{ substr($guarantor->customer->first_name, 0, 1) }}
                                    @endif
                                </div>
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <span class="fw-bold text-dark" style="font-size: 0.9rem;">{{ $guarantor->customer->full_name }}</span>
                                        <span class="badge bg-primary-soft text-primary rounded-pill">G{{ $index + 1 }}</span>
                                    </div>
                                    <div class="d-flex gap-3 text-muted" style="font-size: 0.75rem;">
                                        <span><i class="ri-id-card-line me-1"></i> {{ $guarantor->customer->new_nic }}</span>
                                        <span><i class="ri-phone-line me-1"></i> {{ $guarantor->customer->contact_no }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Auxiliary Actions -->
            <div class="premium-card p-4">
                <h6 class="text-label-caps mb-3">Management Operations</h6>
                <div class="d-flex flex-wrap gap-2">
                    <button class="btn btn-light border btn-action flex-fill"><i class="ri-file-pdf-line text-danger"></i> PDF</button>
                    <button class="btn btn-light border btn-action flex-fill"><i class="ri-history-line text-warning"></i> Audit Logs</button>
                    <button class="btn btn-light border btn-action flex-fill"><i class="ri-message-3-line text-primary"></i> Chat</button>
                    <button class="btn btn-dark btn-action flex-fill"><i class="ri-fingerprint-line"></i> KYC Portal</button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(document).ready(function() {
        $('.disburse-btn').on('click', function() {
            const loanId = $(this).data('id');
            const loanNo = '{{ $loan->loan_no }}';

            Swal.fire({
                title: 'Authorize Disbursement',
                text: "Initiating final issuance for Loan " + loanNo + ". Are you sure?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#4f46e5',
                cancelButtonColor: '#94a3b8',
                confirmButtonText: 'Confirm Issuance',
                cancelButtonText: 'Review Later',
                padding: '2.5rem',
                customClass: {
                    container: 'modern-swal-container',
                    popup: 'modern-swal-popup',
                    confirmButton: 'btn btn-primary btn-action px-5 shadow-sm',
                    cancelButton: 'btn btn-light btn-action px-4 ms-2'
                },
                buttonsStyling: false
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Processing...',
                        text: 'Finalizing disbursement logic.',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    $.ajax({
                        url: '/loan-disbursement/disburse/' + loanId,
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire({
                                    title: 'Disbursed!',
                                    text: response.message,
                                    icon: 'success',
                                    confirmButtonColor: '#4f46e5',
                                    customClass: {
                                        confirmButton: 'btn btn-primary btn-action px-5'
                                    }
                                }).then(() => {
                                    window.location.href = '{{ route("loan-disbursement.index") }}';
                                });
                            } else {
                                Swal.fire('Error!', response.message, 'error');
                            }
                        },
                        error: function(xhr) {
                            Swal.fire('Failed!', 'Network or server error occurred.', 'error');
                        }
                    });
                }
            });
        });
    });
</script>
@endpush