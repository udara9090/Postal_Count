<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OneDay Monthly Postal Item Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 p-0">
<nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md no-print">
    <button type="button" onclick="history.back()" class="text-white font-bold hover:underline">← Back</button>
    <form method="POST" action="">
        @csrf
        <button type="submit" class="bg-white text-blue-600 font-semibold px-4 py-1 rounded hover:bg-blue-100 shadow-sm">Logout</button>
    </form>
</nav> 
<br>   
        <h1 class="text-2xl font-bold mb-4 text-center">Annual Oneday Postal Item DS Wise Report</h1>

        <form method="GET" action="{{ route('report.island.annual') }}" class="bg-white p-6 rounded shadow-md max-w-3xl mx-auto mb-6 no-print">
        <div class="mb-4 ml-0 mr-0 ">
            <label for="year" class="block mb-1 ml-32 font-medium text-gray-700">Select Year:</label>
            <select name="year" id="year" class="w-60 p-2 ml-32 border border-gray-300 rounded" onchange="this.form.submit()">
                @foreach ($availableYears as $y)
                    <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                @endforeach
            </select>
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700 ml-8">
                Filter
            </button>
            <button type="button" onclick="window.print()" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                Print
            </button>
        
        </div>

        
            
</form>



        <table class="w-full text-sm text-center border border-gray-300">
            <thead class="bg-gray-200">
                <tr>
                    <th rowspan="2" class="border border-gray-300 p-2">DS Office</th>
                    <th rowspan="2" class="border border-gray-300 p-2">Received</th>
                    <th rowspan="2" class="border border-gray-300 p-2">Percentage</th>
                    <th colspan="{{ count($items) }}" class="border border-gray-300 p-2 text-blue-700">Posted</th>
                    <th colspan="{{ count($items) }}" class="border border-gray-300 p-2 text-red-700">Delivered</th>
                </tr>
                <tr>
                    @foreach ($items as $item)
                        <th class="border border-gray-300 p-1 whitespace-nowrap text-blue-700">{{ $item->item_name }}</th>
                    @endforeach

                    @foreach ($items as $item)
                        <th class="border border-gray-300 p-1 whitespace-nowrap text-red-700">{{ $item->item_name }}</th>
                    @endforeach

                </tr>
            </thead>
            <tbody>
                @php
                    $totals = [
                        'received' => 0,
                        'posted' => [],
                        'delivered' => [],
                    ];
                    foreach ($items as $item) {
                        $totals['posted'][$item->itemid] = 0;
                        $totals['delivered'][$item->itemid] = 0;
                    }
                @endphp

                @foreach ($report as $row)
                    @php
                        $totals['received'] += $row['received'];
                        foreach ($items as $item) {
                            $totals['posted'][$item->itemid] += $row["posted_{$item->itemid}"];
                            $totals['delivered'][$item->itemid] += $row["delivered_{$item->itemid}"];
                        }
                    @endphp

                    <tr>
                        <td class="border border-gray-300 p-2">{{ $row['ds_name'] }}</td>
                        <td class="border border-gray-300 p-2">{{ $row['received'] }}</td>
                        <td class="border border-gray-300 p-2">{{ $row['percentage'] }}%</td>
                        @foreach ($items as $item)
                            <td class="border border-gray-300 p-2">{{ $row["posted_{$item->itemid}"] ?? 0 }}</td>
                        @endforeach
                        @foreach ($items as $item)
                            <td class="border border-gray-300 p-2">{{ $row["delivered_{$item->itemid}"] ?? 0 }}</td>
                        @endforeach
                    </tr>
                @endforeach

                {{-- Totals Row --}}
                <tr class="font-semibold bg-yellow-100">
                    <td class="border border-gray-300 p-2">Total</td>
                    <td class="border border-gray-300 p-2">{{ $totals['received'] }}</td>
                    <td class="border border-gray-300 p-2">-</td>
                    @foreach ($items as $item)
                        <td class="border border-gray-300 p-2">{{ $totals['posted'][$item->itemid] }}</td>
                    @endforeach
                    @foreach ($items as $item)
                        <td class="border border-gray-300 p-2">{{ $totals['delivered'][$item->itemid] }}</td>
                    @endforeach
                </tr>
            </tbody>
        </table>

        <div class="mt-4 flex justify-between items-center">
            <p class="text-sm text-gray-600">Total Offices: {{ $totalOffices }}</p>
            {{-- <button onclick="window.print()" class="no-print bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
                Print Report
            </button> --}}
        </div>
    
</body>
</html>
