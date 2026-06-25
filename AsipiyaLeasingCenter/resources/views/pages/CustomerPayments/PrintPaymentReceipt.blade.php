<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Receipt</title>
    <style>
        @page { size: 88mm auto; margin: 0; }
        html, body { width:88mm; margin:0; padding:0; }
        body { font-family: Arial, sans-serif; font-size:12px; color:#111; }

        .paper { width:80mm; margin:0 auto; padding:6mm 4mm; }
        .center { text-align:center; }

        /* ✅ Header */
        .logo-wrap { margin-bottom: 4px; }
        .logo-img {
            max-width: 60mm;
            max-height: 18mm;
            object-fit: contain;
            display:inline-block;
        }

        .title { font-weight:800; font-size:16px; line-height:1.2; }
        .sub { font-size:11px; margin-top:2px; }

        .hr { border-top:1px dashed #000; margin:8px 0; }
        .row { display:flex; justify-content:space-between; gap:8px; }
        .lbl { font-weight:700; }
        .muted { color:#333; font-size:10px; }

        table { width:100%; border-collapse:collapse; }
        td { padding:3px 0; vertical-align:top; }
        td.right { text-align:right; }
        .sec { font-weight:800; margin-top:6px; }
        .total { font-weight:900; font-size:14px; }
    </style>
</head>
<body onload="window.print()">

@php
    // ✅ your values (unchanged)
    $company = user_data('company') ?? null;
    $logo    = $company['Logo'] ?? null;

    $loan = $payment->customerLoan;
    $cus  = $loan?->customer;
    $cusName = $cus?->name_with_initials ?? $cus?->full_name ?? trim(($cus?->first_name ?? '').' '.($cus?->last_name ?? ''));
@endphp

<div class="paper">
    <div class="center">

        {{-- ✅ Logo --}}
        @if(!empty($logo))
            <div class="logo-wrap">
                <img class="logo-img" src="{{ $logo }}" alt="Logo">
            </div>
        @else
            <div class="logo-wrap">
                <img class="logo-img" src="https://accountcenter.asipiya.com/asipiya.svg" alt="Logo">
            </div>
        @endif

        {{-- ✅ Company Name (your value) --}}
        <div class="title">{{ user_data()['company']['Company_Name'] ?? 'Asipiya' }}</div>

        <div class="sub">Payment Receipt</div>
    </div>

    <div class="hr"></div>

    <table>
        <tr><td class="lbl">Receipt #</td><td class="right">{{ $payment->id }}</td></tr>
        <tr><td class="lbl">Date</td><td class="right">{{ \Carbon\Carbon::parse($payment->date_time)->format('Y-m-d H:i') }}</td></tr>
    </table>

    <div class="hr"></div>

    <div class="sec">CUSTOMER</div>
    <table>
        <tr><td>Customer No</td><td class="right">{{ $cus->customer_code ?? '-' }}</td></tr>
        <tr><td>Name</td><td class="right">{{ $cusName ?: '-' }}</td></tr>
    </table>

    <div class="hr"></div>

    <div class="sec">LOAN</div>
    <table>
        <tr><td>Loan No</td><td class="right">{{ $loan->loan_no ?? '-' }}</td></tr>
    </table>

    <div class="hr"></div>

    <div class="sec">PAYMENT</div>
    <table>
        <tr><td>Method</td><td class="right">{{ $payment->payment_type }}</td></tr>
        <tr><td>Collected</td><td class="right">{{ $payment->collected_account }}</td></tr>
        <tr><td>Paid Amount</td><td class="right"><b>{{ number_format((float)$payment->total_paid_amount,2) }}</b></td></tr>
    </table>

    <div class="hr"></div>

    <div class="sec">ALLOCATION</div>
    <table>
        <tr><td>Penalty</td><td class="right">{{ number_format((float)$payment->paid_panalty,2) }}</td></tr>
        <tr><td>Other</td><td class="right">{{ number_format((float)$payment->paid_other_charges,2) }}</td></tr>
        <tr><td>Interest</td><td class="right">{{ number_format((float)$payment->paid_interest,2) }}</td></tr>
        <tr><td>Capital</td><td class="right">{{ number_format((float)$payment->paid_capital,2) }}</td></tr>
        <tr><td>Saving</td><td class="right">{{ number_format((float)$payment->paid_for_saving,2) }}</td></tr>
    </table>

    <div class="hr"></div>

    <table>
        <tr>
            <td class="total">Total</td>
            <td class="right total">{{ number_format((float)$payment->total_paid_amount,2) }}</td>
        </tr>
    </table>

    <div class="hr"></div>

    <div class="center">Thank you!</div>
    <div class="center muted">Printed: {{ now()->format('d/m/Y, H:i:s') }}</div>
</div>

</body>
</html>