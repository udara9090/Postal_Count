<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revenue Summary</title>
    <script src="https://cdn.tailwindcss.com">
    <style>
        @media print {
            button:not(.print-button), form, label, select {
                display: none !important;
            }

            td.action, th:nth-child(4) {
                display: none !important;
            }

            .print-button {
                display: block !important;   
            }
        }
    </style>
    </script>
</head>
<body class="bg-gray-100 font-sans">
    <nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md">
    <!-- Back Button -->
    <button type="button" class="back-button" onclick="history.back()">
     ← Back
    </button>

    <!-- Logout Button -->
    <form method="POST" action="">
        @csrf
        <button type="submit" class="bg-white text-blue-600 font-semibold px-4 py-1 rounded hover:bg-blue-100 shadow-sm">
            Logout
        </button>
    </form>
</nav>
     <!-- Summary Heading -->
        
        
    <div class="max-w-6xl mx-auto py-10 px-4">
         <h2 class="text-3xl font-bold text-center text-gray-800 mb-6">{{ $locationName }} Revenue Summary</h2>
        
        <!-- Filter Form -->
        <form method="GET" action="{{ route('subpoSummary.entries',['id' => $subPo_id]) }}" class="bg-white p-6 rounded-2xl shadow-lg mb-10">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 items-end">
                <!-- Start Month -->
                <div>
                    <label for="start_month" class="block text-sm font-semibold text-gray-600 mb-1">Start Month</label>
                    <select name="start_month" id="start_month" class="w-full border-gray-300 rounded-lg p-2 shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        @foreach ($months as $month)
                            <option value="{{ $month->month_name }}" {{ request('start_month') == $month->month_name ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::parse($month->month_name)->format('Y F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- End Month -->
                <div>
                    <label for="end_month" class="block text-sm font-semibold text-gray-600 mb-1">End Month</label>
                    <select name="end_month" id="end_month" class="w-full border-gray-300 rounded-lg p-2 shadow-sm focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        @foreach ($months as $month)
                            <option value="{{ $month->month_name }}" {{ request('end_month') == $month->month_name ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::parse($month->month_name)->format('Y F') }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Filter Button -->
                <div>
                    <button type="submit" class="submit bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-800">
                        Filter
                    </button>
                    <button type="button" onclick="window.print();" class="print-button bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Print</button>
                </div>
            </div>
        </form>

       

        <!-- Revenue Table -->
        @if($entries && count($entries))
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white rounded-2xl shadow-lg overflow-hidden">
                    <thead class="bg-blue-100 text-gray-700 text-sm font-semibold">
                        <tr>
                            <th class="px-6 py-3 text-left">Item Name</th>
                            <th class="px-6 py-3 text-left">Total Quantity</th>
                            <th class="px-6 py-3 text-left">Total Value (Rs)</th>
                            <th class="px-6 py-3 text-left">Total Revenue (Rs)</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm text-gray-700 divide-y divide-gray-200">
                        @foreach($entries as $entry)
                            <tr class="hover:bg-gray-50 transition duration-150">
                                <td class="px-6 py-4">{{ $entry->revenueItem->item_Name ?? 'Unknown' }}</td>
                                <td class="px-6 py-4">{{ $entry->total_qty }}</td>
                                <td class="px-6 py-4">{{ number_format($entry->total_value, 2) }}</td>
                                <td class="px-6 py-4 text-green-700 font-semibold">{{ number_format($entry->total_revenue, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-gray-500 mt-6 text-lg">No data available for the selected range.</p>
        @endif
    </div>

</body>
</html>
