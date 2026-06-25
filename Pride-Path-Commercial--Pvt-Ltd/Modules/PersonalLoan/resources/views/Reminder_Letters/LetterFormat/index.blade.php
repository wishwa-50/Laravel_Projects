<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Loan Reminder</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif !important;
            line-height: 1.6;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 100%;
            padding: 20px;
            box-sizing: border-box;
        }

        .header, .footer {
            text-align: center;
            margin-bottom: 20px;
        }

        .header {
            margin-top: 10px !important;
        }

        .content p {
            margin-bottom: 15px;
        }

        .content p span {
            font-weight: bold;
        }

        .signature {
            margin-top: 40px;
            text-align: right;
        }

        .signature p {
            margin: 0;
        }

        .contact-info {
            margin-top: 20px;
            font-style: italic;
        }

        .title {
            margin-top: 20px;
            text-align: center;
            font-weight: bold;
            text-decoration: underline;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h1>Loan Reminder</h1>
    </div>
    <div class="content">
        <p><span>Date:</span> {{ $date }}</p>
        <p><span>Customer's Name:</span> {{ $applicantName }}</p>
        <p><span>Address:</span> {{ $address }}</p>

        <h2 class="title">This is the first reminder.</h2>

        <p><span>Loan Number:</span> {{ $facilityNo }}</p>
        <p><span>Amount of Loan Taken:</span> {{ $amountReceived }}</p>
        <p><span>Date Loan Taken:</span> {{ $dateReceived }}</p>
        <p><span>Outstanding Loan Amount and Interest as of {{ $date }}:</span> {{ $outstandingAmount }}</p>

        <div>
            <p>You have defaulted on the above-mentioned loan amount taken from Smart Life Investments and Credit
                Private Limited. Therefore, you are requested to settle the above loan amount along with the relevant
                interest within 15 days. Failing to do so will result in legal action under the Microfinance Act of the
                Democratic Socialist Republic of Sri Lanka.</p>
        </div>
        <div>
            <p>However, Smart Life Investments and Credit Private Limited, committed to improving your living
                conditions, is still prepared to discuss the outstanding amount and provide relief. Please contact me
                using the phone number below for further discussion.</p>
        </div>
        <div class="signature">
            <p>........................................................</p>
            <p>(Manager, Legal and Collections Department)</p>
        </div>
        <div class="contact-info">
            <p>Inquiries - 0743916457</p>
        </div>
    </div>
    <div class="footer">
        <p>&copy; 2024 Smart Life Investments and Credit Private Limited</p>
    </div>
</div>
</body>
</html>
