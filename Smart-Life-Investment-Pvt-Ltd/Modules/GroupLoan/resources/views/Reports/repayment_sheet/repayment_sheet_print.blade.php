<!DOCTYPE html>
<html>

<head>
    <style>
        body {
            font-family: sans-serif;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            /* table-layout: fixed; */
        }

        th, td {
            border: 1px solid #000 !important;
            padding: 8px;
            font-size: 12px;
            word-break: break-word;
        }

        th {
            background-color: #f2f2f2;
        }

        @media print {
            @page {
                size: A3 landscape;
                margin: 20mm;
            }

            body {
                zoom: 75%;
            }

            .no-print {
                display: none;
            }

            tr {
                page-break-inside: avoid;
            }
        }

        .footer-row td {
            text-align: right;
            border: 1px solid #000;
            padding: 6px;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="card table-responsive">
        <div class="card-body">
            <table >

                <thead class="table-light">
                    <tr>
                        <th rowspan="2" style="width: 60px;">Center</th>
                        <th rowspan="2" style="width: 60px;">Facility Code</th>
                        <th rowspan="2" style="width: 60px;">Customer Code</th>
                        <th rowspan="2" style="width: 80px;">Name with Intiails</th>
                        <th rowspan="2" style="width: 60px;">Facility Amount</th>
                        <th rowspan="2" style="width: 60px;">Outstanding</th>
                        <th rowspan="2" style="width: 60px;">Arrears Amount</th>
                        <th rowspan="2" style="width: 60px;">Due Installment</th>
                        <th rowspan="2" style="width: 60px;">Customer Contact No</th>
                        <th rowspan="2" style="width: 60px;">Guardian Contact No</th>
                        <th rowspan="2" style="width: 60px;">New Loan Amount</th>
                        {{-- <th rowspan="2">Guardian Contact No</th> --}}

                        @for ($i = 1; $i <= 4; $i++)
                            <th colspan="2" style="text-align: left;">
                                Date
                            </th>
                        @endfor
                    </tr>
                    <tr>

                        {{-- Dynamic paid columns --}}
                        @for ($i = 1; $i <= 4; $i++)
                            <th>Paid Amount</th>
                            <th>Correct</th>
                        @endfor
                    </tr>
                </thead>

                <tbody>
                    @foreach ($data->chunk(16) as $chunk)
                        @foreach ($chunk as $item)
                            <tr>
                                <td style="text-align: center;">{{ $item['center_name'] ?? '-' }}</td>
                                <td>{{ $item['facility_code'] }}</td>
                                <td>{{ $item['customer_code'] }}</td>
                                <td>
                                {{ $item['customer_name_with_intials'] === '-'
                                    ? $item['customer_name']
                                    : $item['customer_name_with_intials'] }}
                                </td>
                                <td>{{ number_format($item['facility_amount'], 2) }}</td>
                                <td>{{ number_format($item['outstanding'], 2) }}</td>
                                <td>{{ number_format($item['arrears_amount'], 2) }}</td>
                                <td>{{ number_format($item['installment'], 2) }}</td>
                                <td>{{ $item['customer_contact'] }}</td>
                                <td>{{ $item['guardian_contact'] }}</td>
                                <td></td>


                                {{-- <td style="width: 50px;">{{ $item['center'] ?? '-' }}</td>
                                <td style="text-align: center;">{{ $item['group_no'] ?? '-' }}</td> --}}

                                {{-- <td>{{ $item['customer_contact'] }}</td>
                                <td>{{ $item['guardian_contact'] }}</td> --}}

                                {{-- Dynamic Paid Amount + Correct --}}
                                @for ($i = 1; $i <= 4; $i++)
                                    <td></td>
                                    <td></td>
                                @endfor
                            </tr>
                        @endforeach

                        {{-- Footer Section per Chunk --}}
                        <tr class="footer-row">
                            <td colspan="11" style="border: none;"><strong> Total Collection Amount</strong></td>
                            @for ($i = 1; $i <= 4; $i++)
                                <td></td>
                                <td></td>
                            @endfor
                        </tr>
                        <tr class="footer-row">
                            <td colspan="11" style="border: none;"><strong> Total Due Amount</strong></td>
                            @for ($i = 1; $i <= 4; $i++)
                                <td></td>
                                <td></td>
                            @endfor
                        </tr>
                        <tr class="footer-row">
                            <td colspan="11" style="border: none;"><strong>Under Paid Amount</strong></td>
                            @for ($i = 1; $i <= 4; $i++)
                                <td></td>
                                <td></td>
                            @endfor
                        </tr>
                        <tr class="footer-row">
                            <td colspan="11" style="border: none;"><strong>Number of not Paid</strong></td>
                            @for ($i = 1; $i <= 4; $i++)
                                <td></td>
                                <td></td>
                            @endfor
                        </tr>
                         <tr class="footer-row">
                            <td colspan="11" style="border: none;"><strong>Not Paid Amount</strong></td>
                            @for ($i = 1; $i <= 4; $i++)
                                <td></td>
                                <td></td>
                            @endfor
                        </tr>
                         <tr class="footer-row">
                            <td colspan="11" style="border: none;"><strong>Number of Settlement</strong></td>
                            @for ($i = 1; $i <= 4; $i++)
                                <td></td>
                                <td></td>
                            @endfor
                        </tr>
                        <tr class="footer-row">
                            <td colspan="11" style="border: none;"><strong>Settlement Amount</strong></td>
                            @for ($i = 1; $i <= 4; $i++)
                                <td></td>
                                <td></td>
                            @endfor
                        </tr>
                        <tr class="footer-row">
                            <td colspan="11" style="border: none;"><strong>Center Manager Signature</strong></td>
                            @for ($i = 1; $i <= 4; $i++)
                                <td></td>
                                <td></td>
                            @endfor
                        </tr>
                        <tr class="footer-row" >
                            <td colspan="11" style="border: none;"><strong>Cashier/Accountant Signature</strong></td>
                            @for ($i = 1; $i <= 4; $i++)
                                <td></td>
                                <td></td>
                            @endfor
                        </tr>
                        <tr class="footer-row" style="page-break-after: always;">
                            <td colspan="11" style="border: none;"><strong>Branch Manager Signature</strong></td>
                            @for ($i = 1; $i <= 4; $i++)
                                <td></td>
                                <td></td>
                            @endfor
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>

</html>
