<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Purchase Order</title>
    <style> 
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
            /* border: 1px solid #000; */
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
            text-align: left;
            font-size: 14px;
            color: #495057;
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

        .table-section table {
            border-collapse: collapse;
            width: 100%;
            border: 1px solid #000;
            margin-top: 10px;
        }

        .table-section th,
        .table-section td {
            border-left: 1px solid black;
            /* Add vertical borders */
            border-right: 1px solid black;
            /* Add vertical borders */
            text-align: left;
            padding: 8px;
        }

        .table-section th:first-child,
        .table-section td:first-child {
            border-left: none;
            /* Remove the left border for the first column */
        }

        .table-section th:last-child,
        .table-section td:last-child {
            border-right: none;
            /* Remove the right border for the last column */
        }

        .table-section th {
            background-color: #709eff;
            color: #fff;
            text-align: center;
            font-size: 12px;
        }

        .table-section thead {
            border-bottom: none;
            /* Remove horizontal border under header */
        }

        .table-section tr {
            border-top: none;
            /* Remove horizontal borders for rows */
            border-bottom: none;
            /* Remove horizontal borders for rows */
        }

        .table-section tr:nth-last-child(-n+3) {
            border-bottom: 1px solid #000;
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

        .supplier {
            margin-bottom: 20px;
            border: 2px solid #000000;
            padding: 10px;
            height: 80px;
        }

        .supplier h5 {
            color: #709eff;
            font-size: 10px;
            margin: 0 0 10px 0;
        }

        .supplier p {
            color: #495057;
            font-size: 12px;
            margin: 0 0 10px 0;
        }

        .terms {
            width: 70%;
            font-size: 16px;
            line-height: 1.5;
            margin-bottom: 50px;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <div class="title">PURCHASE ORDER</div>
            <div class="logo">
                <img src="{{ asset('build/images/Logo/logo.png') }}" alt="company logo" style="width: 100px; height: 100px;">
            </div>
        </div>

        <div class="form-section second-row">
            <table style="width: 50%;">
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
                                <span class="input-group-text" id="basic-addon3">Job No.</span>
                            </div>
                            <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3"
                                value="{{ $data['job_no'] }}">
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="basic-addon3">PO No.</span>
                            </div>
                            <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3"
                                value="{{ $data['po_no'] }}">
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="basic-addon3">Delivery Date</span>
                            </div>
                            <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3"
                                value="{{ $data['delivery_date'] }}">
                        </div>
                    </td>
                </tr>
                <tr>
                    <td>
                        <div class="input-group">
                            <div class="input-group-prepend">
                                <span class="input-group-text" id="basic-addon3">Quatation No.</span>
                            </div>
                            <input type="text" class="form-control" id="basic-url" aria-describedby="basic-addon3"
                                value="{{ $data['quatation_no'] }}">
                        </div>
                    </td>
                </tr>
            </table>
            <div class="company-info">
                <div class="row" style="justify-content: end; margin-top: 20px;">
                    <strong></strong>
                </div>
                <div class="row" style="justify-content: end;">
                    
                </div>
                <div class="row" style="margin-top: 20px; line-height: 1.5;">
                    
                </div>
            </div>
        </div>

        <div class="supplier">
            <h5>Supplier's Name & Address:</h5>
            <p>{{ $data['payee'] }}</p>
            <p>{{ $data['address'] }}</p>
        </div>

        <div class="table-section">
            <table>
                <thead>
                    <tr>
                        <th width="20%">DESCRIPTION</th>
                        <th width="15%">PART NO.</th>
                        <th width="15%">BRAND</th>
                        <th width="15%">QUANTITY</th>
                        <th width="15%">UNIT PRICE</th>
                        <th width="20%">AMOUNT</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $count = 13;
                        $rows = count($data['details']);
                        $count -= $rows;
                    @endphp
                    @foreach ($data['details'] as $item)
                        @if (is_array($item))
                            <tr>
                                <td style="height: 12px; font-size: 12px;">{{ $item['item'] }}</td>
                                <td style="height: 12px; font-size: 12px; text-align: center;">{{ $item['part_no'] }}
                                </td>
                                <td style="height: 12px; font-size: 12px; text-align: center;">{{ $item['brand'] }}
                                </td>
                                <td style="height: 12px; font-size: 12px; text-align: center;">
                                    {{ number_format($item['qty']) }}</td>
                                <td style="height: 12px; font-size: 12px; text-align: right;">
                                    {{ number_format($item['unit_price'], 2) }}</td>
                                <td style="height: 12px; font-size: 12px; text-align: right;">
                                    {{ number_format($item['amount'], 2) }}</td>
                            </tr>
                        @else
                            <tr>
                                <td style="height: 12px; font-size: 12px;">{{ $data['details']['item'] }}</td>
                                <td style="height: 12px; font-size: 12px; text-align: center;">
                                    {{ $data['details']['part_no'] }}</td>
                                <td style="height: 12px; font-size: 12px; text-align: center;">
                                    {{ $data['details']['brand'] }}</td>
                                <td style="height: 12px; font-size: 12px; text-align: center;">
                                    {{ number_format($data['details']['qty']) }}</td>
                                <td style="height: 12px; font-size: 12px; text-align: right;">
                                    {{ number_format($data['details']['unit_price'], 2) }}</td>
                                <td style="height: 12px; font-size: 12px; text-align: right;">
                                    {{ number_format($data['details']['amount'], 2) }}</td>
                            </tr>
                        @endif
                    @endforeach
                    @for ($i = 0; $i <= $count; $i++)
                        <tr>
                            <td style="height: 12px; font-size: 12px;"></td>
                            <td style="height: 12px; font-size: 12px;"></td>
                            <td style="height: 12px; font-size: 12px;"></td>
                            <td style="height: 12px; font-size: 12px; text-align: center;"></td>
                            <td style="height: 12px; font-size: 12px; text-align: right;"></td>
                            <td style="height: 12px; font-size: 12px; text-align: right;"></td>
                        </tr>
                    @endfor
                    <tr>
                        <td colspan="5" style="height: 12px; font-size: 12px; text-align: right; color: #709eff">
                            Shipping amount</td>
                        <td style="height: 12px; font-size: 12px; text-align: right;">
                            {{ number_format($data['shipping_cost'], 2) }}</td>
                    </tr>
                    <tr>
                        <td colspan="5" style="height: 12px; font-size: 12px; text-align: right; color: #709eff">Tax
                            amount</td>
                        <td style="height: 12px; font-size: 12px; text-align: right;">
                            {{ number_format($data['tax'], 2) }}</td>
                    </tr>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" style="text-align: right; color: #709eff"><strong>GRAND TOTAL</strong></td>
                        <td style="height: 12px; font-size: 12px; text-align: right;" width="21%">
                            {{ number_format($data['total'], 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="footer">
            <div class="terms">
                
            </div>
            <div class="row">
                <div class="col">
                    <hr>
                    <p style="text-align: center; margin-top: 1px;">Name</p>
                </div>
                <div class="col">
                    <hr>
                    <p style="text-align: center; margin-top: 1px;">Signature</p>
                </div>
                <div class="col">
                    <hr>
                    <p style="text-align: center; margin-top: 1px;">Delivery Date</p>
                </div>
                <div class="col"></div>
                <div class="col"></div>
                <div class="col">
                    <hr>
                    <p style="text-align: center; margin-top: 1px;">Authurized Signature {{ $data['name'] }}</p>
                </div>
            </div>
            <table>
            </table>
        </div>
    </div>
</body>

</html>
