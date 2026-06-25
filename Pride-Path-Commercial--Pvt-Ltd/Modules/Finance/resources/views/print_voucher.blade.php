<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Voucher</title>
    <style>

        @page {
            size: A5 landscape;
            margin: 10mm; /* Adjust as needed */
        }
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        .container {
            position: relative;
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            border: 1px solid #000;
            padding-left: 20px;
            padding-right: 20px;
            padding-top: 20px;
            padding-bottom: 15px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 5px;
        }

        .header .title {
            background-color: #709eff;
            color: #fff;
            padding: 10px;
            font-size: 20px;
        }

        .logo {
            position: absolute;
            top: 20px;
            right: 10px;
        }

        .company-info {
            width: 40%;
            text-align: left;
            font-size: 14px;
            color: #495057;
            align-content: end;
        }

        .company-name {
            text-align: right;
            font-size: 8px;
        }

        .form-section {
            margin-bottom: 10px;
        }

        .form-section table {
            width: 100%;
        }

        .form-section td {
            padding: 0;
            vertical-align: top;
        }

        .table-section {
            margin-top: 10px;
        }

        .table-section table {
            width: 100%;
            border-collapse: collapse;
        }

        .table-section th,
        .table-section td {
            border: 1px solid #000;
            text-align: left;
            padding: 5px;
        }

        .table-section th {
            background-color: #709eff;
            color: #fff;
            text-align: center;
            font-size: 12px;
        }

        .footer {
            margin-top: 0px;
        }

        .footer table {
            width: 100%;
            margin-top: 1px;
        }

        .footer table td {
            text-align: center;
            padding: 0;
        }

        .signature-section {
            margin-top: 20px;
        }

        .signature-section td {
            text-align: center;
        }

        /* Input group container */
        .input-group {
            display: flex;
            flex-wrap: nowrap;
            align-items: stretch;
            width: 100%;
        }

        /* Prepend text or element */
        .input-group-prepend {
            display: flex;
            margin-right: -1px;
        }

        /* Text in the prepend */
        .input-group-text {
            display: flex;
            align-items: center;
            padding: 5px;
            font-size: 10px;
            font-weight: 400;
            /* line-height: 1.5; */
            color: #709eff;
            text-align: center;
            white-space: nowrap;
            /* background-color: #e9ecef; */
            border: 1px solid #000;
            border-right: none;
            /* border-radius: 0.25rem; */
        }

        /* Form control (input field) */
        .form-control {
            display: block;
            width: 100%;
            height: 15px;
            padding: 0.375rem 0.75rem;
            font-size: 12px;
            font-weight: 400;
            /* line-height: 1.5; */
            color: #495057;
            background-color: #fff;
            background-clip: padding-box;
            border: 1px solid #000;
            border-left: none;
            /* border-radius: 0.25rem; */
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
        }

        .form-control:focus {
            color: #495057;
            background-color: #fff;
            border-color: #80bdff;
            outline: 0;
            box-shadow: 0 0 0 0.2rem rgba(0, 123, 255, 0.25);
        }

        /* Margin bottom utility */
        .mb-3 {
            margin-bottom: 1rem !important;
        }

        .second-row {
            display: flex;
            justify-content: space-between;
        }

        /* Row container */
        .row {
            display: flex;
            flex-wrap: wrap;
            margin-bottom: 0px;
        }

        /* Column styling */
        .col {
            flex: 1;
            padding: 1px 10px;
            box-sizing: border-box;
            justify-content: center;
            align-items: center
        }

        hr {
            margin-bottom: 0;
        }

        p {
            font-size: 12px;
            color: #709eff
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="title">PAYMENT VOUCHER</div>
        </div>
        <div class="logo">
            <img src="{{ asset('build/images/Logo/logo.png') }}" alt="company logo" style="width: 100px; height: 100px;">
        </div>

        <div class="form-section second-row">
            <table style="width: 50%;">
                <tr>
                    <td>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="basic-addon3">Voucher No</span>
                            </div>
                            <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3"
                                value="{{ $data['voucher_no'] }}">
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="basic-addon3">Date</span>
                            </div>
                            <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3"
                                value="{{ $data['date'] }}">
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="basic-addon3">Cheque No / Bank Details</span>
                            </div>
                            <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3"
                                value="{{ $data['cheque_no'] }} {{ $data['bank_account_no'] }}">
                        </div>
                    </td>
                </tr>
            </table>
            <div class="company-info">
                <div class="row">
                    <table style="width: 100%;">
                        <tr>
                            <td>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text" id="basic-addon3">Pay To</span>
                                    </div>
                                    <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3"
                                        value="{{ $data['payee'] }}">
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="table-section">
            <table>
                <thead>
                    <tr>
                        <th width="35%">PARTICULARS</th>
                        <th width="15">Branch</th>
                        <th width="30%">ACCOUNT CODE & NAME</th>
                        <th colspan="2" width="20%">AMOUNT</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $count = 10;
                        $rows = count($data['details']);
                        $count -= $rows;
                    @endphp
                    @foreach ($data['details'] as $item)
                        @if (is_array($item))
                            <tr>
                                <td style="height: 12px; font-size: 10px;" width="35%">{{ $item['reference'] }}</td>
                                <td style="height: 12px; font-size: 10px;" width="15%">{{ $item['branch'] }}</td>
                                <td style="height: 12px; font-size: 10px;" width="30%">{{ $item['ac_code'].' - '.$item['ac_name'] }}</td>
                                <td style="height: 12px; font-size: 10px; text-align: right;" width="16%">
                                    {{ number_format($item['amount']) }}</td>
                                <td style="height: 12px; font-size: 10px;" width="4%">{{ $item['decimals'] }}</td>
                            </tr>
                        @else
                            <tr>
                                <td style="height: 12px; font-size: 10px;" width="35%">
                                    {{ $data['details']['reference'] }}</td>
                                <td style="height: 12px; font-size: 10px;" width="15%">
                                    {{ $data['details']['branch'] }}</td>
                                <td style="height: 12px; font-size: 10px;" width="30%">
                                    {{ $data['details']['ac_code'].' - '.$data['details']['ac_name'] }}</td>
                                <td style="height: 12px; font-size: 10px; text-align: right;" width="16%">
                                    {{ number_format($data['details']['amount']) }}</td>
                                <td style="height: 12px; font-size: 10px;" width="4%">
                                    {{ $data['details']['decimals'] }}</td>
                            </tr>
                        @endif
                    @endforeach
                    @for ($i = 0; $i <= $count; $i++)
                        <tr>
                            <td style="height: 12px; font-size: 10px;" width="35%"></td>
                            <td style="height: 12px; font-size: 10px;" width="15%"></td>
                            <td style="height: 12px; font-size: 10px;" width="30%"></td>
                            <td style="height: 12px; font-size: 10px; text-align: right;" width="16%"></td>
                            <td style="height: 12px; font-size: 10px;" width="4%"></td>
                        </tr>
                    @endfor
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="3" style="text-align: right; color: #709eff"><strong>Total</strong></td>
                        <td style="height: 12px; font-size: 10px; text-align: right;" width="16%">
                            {{ number_format($data['total']) }}</td>
                        <td style="height: 12px; font-size: 10px;" width="4%">{{ $data['total_decimal'] }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="footer">
            <div class="row" style="height: 50px;">
                <div class="col"></div>
            </div>
            <div class="row">
                <div class="col">
                    <hr>
                    <p style="text-align: center; margin-top: 1px;">Prepared by</p>
                </div>
                <div class="col">
                    <hr>
                    <p style="text-align: center; margin-top: 1px;">Checked by</p>
                </div>
                <div class="col">
                    <hr>
                    <p style="text-align: center; margin-top: 1px;">Approved by</p>
                </div>
                <div class="col"></div>
                <div class="col"></div>
            </div>
            <table>
            </table>
        </div>
    </div>
</body>

</html>
