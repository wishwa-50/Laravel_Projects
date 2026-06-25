<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Passbook</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style type="text/tailwindcss">
        @layer components {
            .passbook-shadow {
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
            }

            .watermark {
                position: absolute;
                opacity: 0.05;
                font-size: 60px;
                transform: rotate(-30deg);
                z-index: 0;
                pointer-events: none;
            }
        }

        @page {
            size: A4;
            margin: 0;
        }

        @media print {

            body,
            html {
                margin: 0;
                padding: 0;
                height: 100%;
            }

            #statement {
                width: 210mm;
                min-height: 297mm;
                padding: 20mm;
                /* Optional: Padding inside the page */
                box-sizing: border-box;
                page-break-after: always;
            }
        }
    </style>
</head>

<body class="bg-gray-100" style="width: 210mm; height: 148mm;">

    <!-- check wheather passbook cover want to print -->
    @if ($passbook_cover ?? false)
        <div class="watermark text-gray-300 font-bold text-center w-full h-full">
            <span>PASSBOOK</span>
        </div>
        <div class="max-w-2xl mx-auto my-2 bg-white rounded-lg passbook-shadow overflow-hidden"
            style="width: 200mm; height: 140mm;">
            <!-- Passbook Header -->
            <div class="bg-white text-black py-2 px-4 text-center">
                <img src="https://via.placeholder.com/100x40?text=BANK+LOGO" alt="Bank Logo" class="h-10 mx-auto mb-1">
                <h1 class="text-lg font-bold">BANK PASSBOOK</h1>
            </div>

            <!-- Passbook Body -->
            <div class="p-4 relative">

                <!-- Account Holder Section -->
                <div class="mb-4">
                    <h2 class="text-md font-semibold border-b border-gray-300 pb-1 mb-2">Account Holder Details</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2 text-xs">
                        <div>
                            <p class="font-medium">Account Holder Name:</p>
                            <p class="text-gray-700 pl-2">{{ $customer_full_name }}</p>
                        </div>
                        <div>
                            <p class="font-medium">Account Number:</p>
                            <p class="text-gray-700 pl-2">{{ $account_number }}</p>
                        </div>
                        <div>
                            <p class="font-medium">Account Type:</p>
                            <p class="text-gray-700 pl-2">{{ $account_type }}</p>
                        </div>
                        <div>
                            <p class="font-medium">Name With Initials:</p>
                            <p class="text-gray-700 pl-2">{{ $customer_name_with_initial }}</p>
                        </div>
                        <div>
                            <p class="font-medium">Customer NIC:</p>
                            <p class="text-gray-700 pl-2">{{ $customer_nic }}</p>
                        </div>
                        <div>
                            <p class="font-medium">Mobile:</p>
                            <p class="text-gray-700 pl-2">{{ $customer_mobile_no }}</p>
                        </div>
                        <div>
                            <p class="font-medium">Address:</p>
                            <p class="text-gray-700 pl-2">{{ $customer_address }}</p>
                        </div>
                    </div>
                </div>

                <!-- Passbook Details Section -->
                <div class="mb-4 bg-blue-50 p-3 rounded text-xs">
                    <h2 class="text-md font-semibold border-b border-blue-200 pb-1 mb-2">Passbook Information</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-2">
                        <div>
                            <p class="font-medium">Product:</p>
                            <p class="text-gray-700 pl-2">{{ $account_product }}</p>
                        </div>
                        <div>
                            <p class="font-medium">Issued Date:</p>
                            <p class="text-gray-700 pl-2">{{ $account_opening_date }}</p>
                        </div>
                        <div>
                            <p class="font-medium">Last Updated:</p>
                            <p class="text-gray-700 pl-2">??need passbook table??</p>
                        </div>
                        <div>
                            <p class="font-medium">Status:</p>
                            <p class="text-green-600 font-medium pl-2">??Active??</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif

    {{-- update passbook transactions --}}
    @if ($passbook_update ?? false)
        <!-- Transactions Table -->
        <div class="max-w-4xl mx-auto border border-gray-300 p-6 shadow-md bg-white">
            <table class="w-full table-auto border border-collapse border-gray-300">
                <thead>
                    <tr class="bg-gray-100">
                        <th class="border border-gray-300 px-2 py-1 text-left">Date</th>
                        <th class="border border-gray-300 px-2 py-1 text-left">Description</th>
                        <th class="border border-gray-300 px-2 py-1 text-right">Deposit</th>
                        <th class="border border-gray-300 px-2 py-1 text-right">Withdrawal</th>
                        <th class="border border-gray-300 px-2 py-1 text-right">Balance</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($data as $transaction)
                        <tr>
                            <td class="border border-gray-300 px-2 py-1 text-left">
                                {{ \Carbon\Carbon::parse($transaction->date)->format('Y-m-d') }}
                            </td>
                            <td class="border border-gray-300 px-2 py-1 text-left">
                                {{ $transaction->description }}
                            </td>
                            <td class="border border-gray-300 px-2 py-1 text-right">
                                {{ number_format($transaction->credit, 2) }}
                            </td>
                            <td class="border border-gray-300 px-2 py-1 text-right">
                                {{ number_format($transaction->debit, 2) }}
                            </td>
                            <td class="border border-gray-300 px-2 py-1 text-right">
                                {{ number_format($transaction->balance, 2) }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <!-- Footer -->
            <div class="text-xs mt-6 text-gray-500 text-center">
                Printed on: {{ date('Y-m-d H:i:s') }}
            </div>
        </div>
    @endif



    {{-- statement --}}
    @if ($statement ?? false)
        <div class="max-w-4xl mx-auto p-6 bg-white shadow-lg rounded-lg my-8" id="statement">
            <!-- Bank Header -->
            <header class="border-b-2 border-gray-200 pb-4 mb-6">
                <div class="flex justify-between items-center">
                    <div>
                        <h1 class="text-2xl font-bold text-blue-800">ABC BANK</h1>
                        <p class="text-gray-600">123 Financial District, City, Country</p>0
                    </div>
                    <div class="text-right">
                        <p class="text-gray-600">Customer Service: +1 (123) 456-7890</p>
                        <p class="text-gray-600">www.abcbank.com</p>
                    </div>
                </div>
            </header>

            <!-- Account Holder Info -->
            <div class="mb-8">
                <h2 class="text-xl font-semibold text-blue-700 mb-2">Account Statement</h2>
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <p><span class="font-semibold">Account Holder : </span>{{$account_data->customer->full_name}}</p>
                        <p><span class="font-semibold">Account Number : </span>{{$account_data->account_number}}</p>
                        <p><span class="font-semibold">Statement Period:</span> {{$date_range}}</p>
                    </div>
                </div>
            </div>

            <!-- Summary Section -->
            <div class="bg-blue-50 p-4 rounded-lg mb-6">
                <h3 class="text-lg font-semibold text-blue-800 mb-3">Account Summary</h3>
                <div class="grid grid-cols-3 gap-4">
                    <div>
                        <p class="font-semibold">Opening Balance</p>
                        <p class="text-green-600">Rs.{{$account_data->initial_deposit_amount}}</p>
                    </div>
                    {{-- <div>
                        <p class="font-semibold">Closing Balance</p>
                        <p class="text-green-600">$7,250.50</p>
                    </div> --}}
                    <div>
                        <p class="font-semibold">Total Transactions</p>
                        <p>{{$transaction_count}}</p>
                    </div>
                </div>
            </div>

            <!-- Transactions Table -->
            <div class="mb-8">
                <h3 class="text-lg font-semibold text-blue-800 mb-3">Transaction History</h3>
                <div class="overflow-x-auto">
                   <table class="min-w-full border-collapse text-sm">
    <thead>
        <tr class="bg-blue-50 text-gray-700">
            <th class="p-2 text-left border-b border-gray-200 font-medium">Date</th>
            <th class="p-2 text-left border-b border-gray-200 font-medium">Description</th>
            <th class="p-2 text-right border-b border-gray-200 font-medium">Deposit</th>
            <th class="p-2 text-right border-b border-gray-200 font-medium">Withdrawal</th>
            <th class="p-2 text-right border-b border-gray-200 font-medium">Balance</th>
        </tr>
    </thead>
    <tbody class="divide-y divide-gray-200">
        @foreach ($data as $transaction)
        <tr class="hover:bg-gray-50">
            <td class="p-2 whitespace-nowrap text-gray-600">
                {{ \Carbon\Carbon::parse($transaction->date)->format('d M Y') }}
            </td>
            <td class="p-2 max-w-[180px] truncate text-gray-700">
                {{ $transaction->description }}
            </td>
            <td class="p-2 text-right whitespace-nowrap {{ $transaction->credit > 0 ? 'text-green-600 font-medium' : 'text-gray-400' }}">
                {{ $transaction->credit > 0 ? number_format($transaction->credit, 2) : '-' }}
            </td>
            <td class="p-2 text-right whitespace-nowrap {{ $transaction->debit > 0 ? 'text-red-600 font-medium' : 'text-gray-400' }}">
                {{ $transaction->debit > 0 ? number_format($transaction->debit, 2) : '-' }}
            </td>
            <td class="p-2 text-right whitespace-nowrap font-medium text-gray-800">
                {{ number_format($transaction->balance, 2) }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
                </div>
            </div>

            <!-- Footer & Bank Stamp -->
            <footer class="border-t-2 border-gray-200 pt-4">
                <div class="flex justify-between items-center">
                    <div>
                        <p class="text-gray-600">Generated on: 01 Jan 2024</p>
                    </div>
                    <div class="text-center">
                        <div class="border-2 border-gray-300 p-2 inline-block">
                            <p class="text-gray-600 font-semibold">For Bank Use Only</p>
                            <p class="text-xs text-gray-500">Authorized Signature</p>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    @endif
    {{-- end statement --}}


    <script>
        window.onload = function() {
            window.print();
        };

        window.onafterprint = function() {
            window.close();
        };
    </script>

</body>

</html>
