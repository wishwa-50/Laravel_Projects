<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Cheque Print - Sampath Bank</title>
    <style>
        @page {
            size: A4;
            margin: 0;
        }

        html,
        body {
            margin: 0;
            padding: 0;
            height: 297mm;
            width: 210mm;
        }

        .page {
            width: 210mm;
            height: 297mm;
            position: relative;
            overflow: hidden;
        }

        .cheque-wrapper {
            width: 0in;
            height: 0in;
            position: absolute;
            top: 0;
            right: calc(50% - 3.5in / 2);
            transform: rotate(90deg);
            transform-origin: top right;
        }

        .cheque {
            width: 7in;
            height: 3.5in;
            /* border: 1px solid black; */
            background: white;
            font-family: 'Courier New', monospace;
            position: relative;
            box-sizing: border-box;
        }

        .date-boxes {
            position: absolute;
            top: 6mm;
            right: 8mm;
            display: flex;
            gap: 1mm;
        }

        .date-box {
            width: 5.25mm;
            height: 5.25mm;
            text-align: center;
            font-size: 18px;
            line-height: 5.25mm;
            font-weight: bold;
        }

        .payee {
            position: absolute;
            top: 20mm;
            left: 15mm;
            font-size: 16px;
            font-family: 'Arial Narrow', 'Segoe UI', sans-serif;
        }

        .amount-container {
            position: absolute;
            top: 30mm;
            left: 18mm;
            right: 13mm;
            height: calc(1.2em * 3);
            display: flex;
            justify-content: space-between;
            font-family: 'Arial Narrow', 'Segoe UI', sans-serif;
        }

        .amount-words {
            font-size: 14px;
            text-transform: uppercase;
            width: 100mm;
            line-height: 1.8em;
        }

        .amount-space {
            width: 30mm;
            line-height: 1.5em;
        }

        .amount-digits {
            font-size: 18px;
            white-space: nowrap;
            text-align: right;
            display: flex;
            align-items: center; /* Ensure vertical centering */
            height: 100%;
            width: 40mm;
            font-weight: 300;
        }

        .micr {
            position: absolute;
            bottom: 6mm;
            left: 10mm;
            font-size: 13px;
            letter-spacing: 2px;
        }

        .signature {
            position: absolute;
            bottom: 9mm;
            right: 10mm;
            font-size: 14px;
        }
    </style>
</head>

<body>
    <div class="page">
        <div class="cheque-wrapper">
            <div class="cheque">
                <!-- Date Boxes -->
                <div class="date-boxes">
                    <div class="date-box">{{ $data['day1'] }}</div>
                    <div class="date-box">{{ $data['day2'] }}</div>
                    <div class="date-box">{{ $data['month1'] }}</div>
                    <div class="date-box">{{ $data['month2'] }}</div>
                    <div class="date-box" style="color: #fff;">2</div>
                    <div class="date-box" style="color: #fff;">0</div>
                    <div class="date-box">{{ $data['year1'] }}</div>
                    <div class="date-box">{{ $data['year2'] }}</div>
                </div>

                <!-- Payee -->
                <div class="payee">**{{ $data['payee_name'] }}**</div>

                <!-- Amount -->
                <div class="amount-container">
                    <div class="amount-words">**{{ $data['amount_in_words'] }} Only**</div>
                    <div class="amount-space"></div>
                    <div class="amount-digits">**{{ $data['amount'] }}**</div>
                </div>

                <!-- MICR & Signature -->
                <div class="micr"></div>
                <div class="signature">Authorized Signatory</div>
            </div>
        </div>
    </div>

    <script>
        window.print();
    </script>
</body>

</html>
