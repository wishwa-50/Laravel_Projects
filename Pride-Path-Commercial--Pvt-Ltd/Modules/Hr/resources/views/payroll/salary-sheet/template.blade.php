<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 10px;
            line-height: 1.6;
        }
        .header {
            width: 100%;
            margin-bottom: 20px;
        }
        .header th {
            text-align: left;
            font-size: 10px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        .table, .table th, .table td {
            border: 1px solid #000;
        }
        .table th, .table td {
            padding: 5px;
        }
        .total-row {
            font-weight: bold;
            text-align: right;
        }
        .footer {
            margin-top: 30px;
            text-align: left;
        }
        .footer-signatures {
            margin-top: 50px;
            width: 100%;
            display: flex;
            justify-content: space-between;
        }
        .footer-signatures div {
            width: 45%;
            border-top: 1px solid #000;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="header">
        <h2>Payslip for the period of {{ $month }}</h2>
    </div>
    <div class="header">
        <table width="100%">
            <tr>
                <th>Employee PIN</th><td>:{{ $employee_details['emp_no'] }}</td>
                <th>Employee Name</th><td>:{{ $employee_details['name'] }}</td>
            </tr>
            <tr>
                <th>Department</th><td>:{{ $employee_details['department'] }}</td>
                <th>Designation</th><td>:{{ $employee_details['designation'] }}</td>
            </tr>
            <tr>
                <th>Pay Date</th><td>:{{ $employee_details['pay_date'] }}</td>
                <th>Date of Joining</th><td>:{{ $employee_details['joining_date'] }}</td>
            </tr>
            <tr>
                <th>Days Worked</th><td>:{{ $employee_details['days_worked'] }}</td>
                <th>Bank Name</th><td>:{{ $employee_details['bank'] }}</td>
            </tr>
            <tr>
                <th>Account Name</th><td>:{{ $employee_details['account_name'] }}</td>
                <th>Account Number</th><td>:{{ $employee_details['account_number'] }}</td>
            </tr>
        </table>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th width="50%">Description</th>
                <th width="25%">Earnings</th>
                <th width="25%">Deductions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($items as $item)
            <tr>
                <td>{{ $item['description'] }}</td>
                <td style="text-align: right;">{{ $item['earnings'] ? $item['earnings'].' LKR' : '' }}</td>
                <td style="text-align: right;">{{ $item['deductions'] ? $item['deductions'].' LKR' : '' }}</td>
            </tr>
            @endforeach
            <tr class="total-row">
                <td style="text-align: left;">Gross</td>
                <td>{{ number_format($gross_earnings,2) }} LKR</td>
                <td>{{ number_format($total_deductions,2) }} LKR</td>
            </tr>
            <tr class="total-row">
                <td style="text-align: left;">Home Taken Salary</td>
                <td colspan="2" style="text-align: right;">{{ number_format($home_taken_salary,2) }} LKR</td>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <p>EPF 12% Employer Contribution: {{ $epf_employer }} LKR</p>
        <p>ETF 3% Employer Contribution: {{ $etf_employer }} LKR</p>
        <p>Total Pay (EPF/ETF Applied): {{ $total_pay }} LKR</p>
        <div class="footer-signatures">
            <table width="100%">
                <tr>
                    <td width="30%" style="text-align: center;">_____________________</td>
                    <td width="40%"></td>
                    <td width="30%" style="text-align: center;">_____________________</td>
                </tr>
                <tr>
                    <td width="30%" style="text-align: center;">Employer's Signature:</td>
                    <td width="40%"></td>
                    <td width="30%" style="text-align: center;">Employee's Signature:</td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
