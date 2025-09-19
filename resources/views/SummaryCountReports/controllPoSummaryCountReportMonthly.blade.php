<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post Office Item Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 p-0">
<nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md no-print">
    <!-- Back Button -->
    <button type="button" onclick="history.back()" class="text-white font-bold hover:underline">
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
    <h1 class="text-2xl font-bold mb-6 text-center">{{ $locationName }} Post Office Item Report </h1>

    <form method="GET" action="{{ route('controllPoSummaryReportMonthly',['id'=>$locationId]) }}" class="bg-white p-6 rounded-lg shadow-md mb-8 no-print">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label class="block font-medium mb-1">Post Office:</label>
                <select name="post_office_id" required class="w-full border border-gray-300 rounded p-2">
                    <option value="">-- Select --</option>
                    @foreach($postOffices as $office)
                        <option value="{{ $office->location_id }}" {{ request('post_office_id') == $office->location_id ? 'selected' : '' }}>
                            {{ $office->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium mb-1">From Month:</label>
                <select name="start_month" required class="w-full border border-gray-300 rounded p-2">
                    @foreach($months as $month)
                        @php
                            $formattedMonth = \Carbon\Carbon::parse($month)->format('Y-m');
                        @endphp
                        <option value="{{ $formattedMonth }}" {{ request('start_month') == $formattedMonth ? 'selected' : '' }}>
                            {{ $formattedMonth }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block font-medium mb-1">To Month:</label>
                <select name="end_month" required class="w-full border border-gray-300 rounded p-2">
                    @foreach($months as $month)
                        @php
                            $formattedMonth = \Carbon\Carbon::parse($month)->format('Y-m');
                        @endphp
                        <option value="{{ $formattedMonth }}" {{ request('end_month') == $formattedMonth ? 'selected' : '' }}>
                            {{ $formattedMonth }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="mt-4">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Filter</button>
            <button type="button" onclick="window.print()" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                Print
            </button>
        </div>
    </form>

    @php
    use Carbon\Carbon;

    $formattedStart = Carbon::parse($startMonth)->format('Y M');
    $formattedEnd = Carbon::parse($endMonth)->format('Y M');
@endphp

@if(request()->filled('start_month') && request()->filled('end_month'))
    <div class="text-blue-700 bg-blue-100 text-center font-semibold py-2 rounded mb-6">
        Selected Month Range <strong>{{ $formattedStart }}</strong> to <strong>{{ $formattedEnd }}</strong>
    </div>
@endif


    @if(request()->has('post_office_id'))
        <div class="space-y-10">
            <!-- Daily Postal Items -->
            {{-- <div>
                <h2 class="text-xl font-semibold mb-4">Daily Postal Items</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 rounded shadow-sm">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="p-3 text-left border">Item</th>
                                <th class="p-3 text-right border">Posted (Daily)</th>
                                <th class="p-3 text-right border">Delivered (Daily)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $items = [
                                    1 => 'Normal Letters',
                                    2 => 'Postcards',
                                    3 => 'Printed Matter',
                                    4 => 'Papers',
                                    5 => 'Ad Mail',
                                    6 => 'Letters For Blind',
                                ];
                            @endphp
                            @foreach($items as $id => $name)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3 border">{{ $name }}</td>
                                    <td class="p-3 border text-right">
                                        <input type="number" class="w-full bg-gray-100 rounded p-1 text-right" value="{{ $dailyAcceptedMap[$id] ?? 0 }}" readonly>
                                    </td>
                                    <td class="p-3 border text-right">
                                        <input type="number" class="w-full bg-gray-100 rounded p-1 text-right" value="{{ $dailyDeliveredMap[$id] ?? 0 }}" readonly>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Foreign Posted Items -->
            <div>
                <h2 class="text-xl font-semibold mb-4">Foreign Posted Items</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 rounded shadow-sm">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="p-3 border">Item</th>
                                <th class="p-3 text-right border">Air Mail (Posted)</th>
                                <th class="p-3 text-right border">Sea Mail (Posted)</th>
                                <th class="p-3 text-right border">Air Mail (Delivered)</th>
                                <th class="p-3 text-right border">Sea Mail (Delivered)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $foreignItems = [
                                    [7, 13, 'Aerograms'],
                                    [8, 14, 'Normal Letters'],
                                    [9, 15, 'PostCards'],
                                    [10, 16, 'Printed Matter'],
                                    [11, 17, 'Small Packets'],
                                    [12, 18, 'U Packets'],
                                ];
                            @endphp
                            @foreach($foreignItems as [$airId, $seaId, $name])
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3 border">{{ $name }}</td>
                                    <td class="p-3 border text-right">
                                        <input type="number" class="w-full bg-gray-100 rounded p-1 text-right" value="{{ $dailyAcceptedMap[$airId] ?? 0 }}" readonly>
                                    </td>
                                    <td class="p-3 border text-right">
                                        <input type="number" class="w-full bg-gray-100 rounded p-1 text-right" value="{{ $dailyAcceptedMap[$seaId] ?? 0 }}" readonly>
                                    </td>
                                    <td class="p-3 border text-right">
                                        <input type="number" class="w-full bg-gray-100 rounded p-1 text-right" value="{{ $dailyDeliveredMap[$airId] ?? 0 }}" readonly>
                                    </td>
                                    <td class="p-3 border text-right">
                                        <input type="number" class="w-full bg-gray-100 rounded p-1 text-right" value="{{ $dailyDeliveredMap[$seaId] ?? 0 }}" readonly>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div> --}}

            <!-- Monthly Postal Statistics -->
            <div>
                <h2 class="text-xl font-semibold mb-4 text-center">Monthly Postal Statistics</h2>
                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white border border-gray-300 rounded shadow-sm">
                        <thead class="bg-gray-200">
                            <tr>
                                <th class="p-3 border">Item</th>
                                <th class="p-3 text-right border">Posted (Monthly)</th>
                                <th class="p-3 text-right border">Delivered (Monthly)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $monthlyItems = [
                                    19 => 'Registered Letters',
                                    20 => 'Insured Letters',
                                    21 => 'Normal Parcels',
                                    22 => 'VPP',
                                    23 => 'COD',
                                    24 => 'Foreign Parcels',
                                    25 => 'SL POST COURIER',
                                    26 => 'E.M.S',
                                    27 => 'CD Packets',
                                    28 => 'Postal Bags',
                                    29 => 'Telemail',
                                ];
                            @endphp
                            @foreach($monthlyItems as $id => $name)
                                <tr class="hover:bg-gray-50">
                                    <td class="p-3 border">{{ $name }}</td>
                                    <td class="p-3 border text-right">
                                        <input type="number" class="w-full bg-gray-100 rounded p-1 text-right" value="{{ $monthlyAcceptedMap[$id] ?? 0 }}" readonly>
                                    </td>
                                    <td class="p-3 border text-right">
                                        <input type="number" class="w-full bg-gray-100 rounded p-1 text-right" value="{{ $monthlyDeliveredMap[$id] ?? 0 }}" readonly>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

</body>
</html>
