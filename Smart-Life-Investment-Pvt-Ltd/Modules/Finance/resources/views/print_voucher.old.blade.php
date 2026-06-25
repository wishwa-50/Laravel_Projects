<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Voucher</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 0.5rem;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: none;
        }

        th,
        td {
            padding: 5px;
            text-align: left;
        }

        .header,
        .footer {
            width: 100%;
        }

        /* .header1 {
            width: 66%;
        }
        .header2 {
            width: 34%;
        } */
        .header td {
            border: none;
        }

        .border-table {
            border: 1px solid black;
        }

        .border-table td {
            border: 1px solid black;
        }

        .voucher-table {
            border: 1px solid black;
        }

        .voucher-table th {
            border: 1px solid black;
        }

        .voucher-table td {
            height: 10px;
            border: 1px solid black;
        }

        .bold {
            font-weight: bold;
        }

        .no-border-y td {
            border-top: none;
            border-bottom: none;
        }

        .no-border-top td {
            border-top: none;
        }

        .top-border-only td {
            border-bottom: none;
            border-right: none;
            border-left: none;
        }

        .no-border td {
            border: none;
        }

        .cheque-table {
            border: 1px solid black;
        }

        .cheque-table tr {
            border: none;
        }

        .text-right {
            text-align: right;
        }
    </style>
</head>

<body>

    <table class="header">
        <tr>
            <td style="width: 60%">
                <table>
                    <tr>
                        <td>
                            <h3>{{ $data['company_name'] }}</h3>
                            <p>{{ $data['company_address'] }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td>
                            @if ($data['if_copy'])
                                <h3 style="text-align: right;">COPY OF PAYMENT VOUCHER</h3>
                            @else
                                <h3 style="text-align: right;">PAYMENT VOUCHER</h3>
                            @endif
                        </td>
                    </tr>
                </table>
            </td>
            <td style="width: 40%">
                <table class="border-table">
                    <tr>
                        <td style="width: 38%">Date:</td>
                        <td style="width: 62%">{{ $data['date'] }}</td>
                    </tr>
                    <tr>
                        <td>Voucher No:</td>
                        <td>{{ $data['voucher_no'] }}</td>
                    </tr>
                    <tr>
                        <td>Payment Method:</td>
                        <td>{{ $data['payment_method'] }}</td>
                    </tr>
                    <tr>
                        <td>Branch:</td>
                        <td>{{ $data['branch'] }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table>
        <tr>
            <td>
                <table>
                    <tr>
                        <td style="width: 60px">Payee Name:</td>
                        <td colspan="4">{{ $data['payee'] }}</td>
                    </tr>
                    <tr>
                        <td style="width: 60px">Address:</td>
                        <td colspan="4">{{ $data['address'] }}</td>
                    </tr>
                </table>
            </td>
            <td>
                <table>
                    <tr>
                        <td>&nbsp;</td>
                        <td colspan="4"></td>
                    </tr>
                    <tr>
                        <td style="width: 60px">Contact Details:</td>
                        <td colspan="4">{{ $data['contact'] }}</td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>

    <table class="voucher-table">
        <tr>
            <th style="width: 55%;" colspan="4">Description</th>
            <th style="width: 15%;">Amount (Rs)</th>
        </tr>
        @foreach ($data['details'] as $item)
            @if (is_array($item))
                <tr class="no-border-y">
                    <td colspan="4">{{ $item['reference'] }}</td>
                    <td class="text-right">{{ number_format($item['amount'], 2) }}</td>
                </tr>
            @else
                <tr class="no-border-y">
                    <td colspan="4">{{ $data['details']['reference'] }}</td>
                    <td class="text-right">{{ number_format($data['details']['amount'], 2) }}</td>
                </tr>
            @endif
        @endforeach
        <tr class="no-border-y">
            <td colspan="3" style="border-right: none;"><strong>Narration :</strong> {{ $data['description'] }}</td>
            <td class="bold text-right" style="border-left: none;">Total</td>
            <td style="border-top: 1px solid black;" class="text-right">{{ number_format($data['total'], 2) }}</td>
        </tr>
        <tr>
            <td class="bold" colspan="5">Amount in Words: {{ $data['amountInWords'] }}</td>
        </tr>
        <tr>
            <td colspan="3">GL Account</td>
            <td>DR</td>
            <td>CR</td>
        </tr>
        @foreach ($data['debitarray'] as $item)
            <tr class="no-border-y">
                <td colspan="3">{{ $item['account'] }}</td>
                <td>{{ $item['amount'] }}</td>
                <td></td>
            </tr>
        @endforeach
        @foreach ($data['creditarray'] as $item)
            <tr class="no-border-y">
                <td colspan="3">{{ $item['account'] }}</td>
                <td></td>
                <td>{{ $item['amount'] }}</td>
            </tr>
        @endforeach
        <tr class="top-border-only">
            <td>Signature & Date:</td>
            <td style="text-align: center">........................................</td>
            <td style="text-align: center">........................................</td>
            <td style="text-align: center">........................................</td>
            <td style="text-align: center">........................................</td>
        </tr>
        <tr class="no-border">
            <td>Name :</td>
            <td style="text-align: center">Prepared By :</td>
            <td style="text-align: center">Checked By :</td>
            <td style="text-align: center">1st Approved By :</td>
            <td style="text-align: center">2nd Approved By :</td>
        </tr>
    </table>

    <br>

    <table class="cheque-table">
        <tr>
            <td class="bold" colspan="2" width="50%">Cheque / Cash Handover Details:</td>
            <td class="bold" colspan="3" width="50%">Bank Transfer Details:</td>
        </tr>
        <tr>
            <td>Signature & Date:</td>
            <td>..................................................................................................................
            </td>
            <td>Account No:</td>
            <td colspan="2">{{ $data['bank_account_no'] }}</td>
        </tr>
        <tr>
            <td>Name:</td>
            <td>..................................................................................................................
            </td>
            <td>Bank / Branch:</td>
            <td colspan="2">{{ $data['bank_name'] }}</td>
        </tr>
        <tr>
            <td>NIC No:</td>
            <td>..................................................................................................................
            </td>
            <td>Account Name:</td>
            <td colspan="2">{{ $data['bank_account_name'] }}</td>
        </tr>
    </table>
    <script>
        window.onload = function() {
            window.print();
            window.onafterprint = window.close;
        };
    </script>
</body>

</html>
