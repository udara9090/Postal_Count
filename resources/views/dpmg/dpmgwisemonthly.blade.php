<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .print-hidden {
                display: none !important;
            }

            body {
                background: white;
            }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 min-h-screen font-sans">

    <div class="max-w-7xl mx-auto px-4 py-8">
        <h2 class="text-2xl font-bold text-center mb-6">Itemwise Revenue Report for Post Offices</h2>

        <form method="GET" action="{{ route('dpmgDswiseMonthly.Report') }}" class="bg-white p-6 rounded shadow-md mb-8 max-w-2xl mx-auto print-hidden">
            @csrf

            <div class="mb-4">
                <label for="selected_ds_office" class="block text-sm font-medium mb-2">Select DS Office:</label>
                <select name="selected_ds_office" id="selected_ds_office" class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring focus:border-blue-400" required>
                    <option value="">-- Select DS Office --</option>
                    @foreach($dsOffices as $ds)
                        <option value="{{ $ds->divsuprtnd_id }}"
                            {{ request('selected_ds_office') == $ds->divsuprtnd_id ? 'selected' : '' }}>
                            {{ $ds->divsuprtnd_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-4">
                <label for="selected_month" class="block text-sm font-medium mb-2">Select Month:</label>
                <select id="selected_month" name="selected_month" class="w-full px-4 py-2 border border-gray-300 rounded focus:outline-none focus:ring focus:border-blue-400" required>
                    <option value="">-- Select Month --</option>
                    @foreach($months as $month)
                        @if(date('Y-m', strtotime($month->month_name)) <= now()->format('Y-m'))
                            <option value="{{ date('Y-m-01', strtotime($month->month_name)) }}"
                                {{ request('selected_month') == date('Y-m-01', strtotime($month->month_name)) ? 'selected' : '' }}>
                                {{ date('F Y', strtotime($month->month_name)) }}
                            </option>
                        @endif
                    @endforeach
                </select>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700 font-semibold transition duration-200 mb-3">
                Generate Report
            </button>

            <button type="button" onclick="window.print()" class="w-full bg-green-600 text-white py-2 rounded hover:bg-green-700 font-semibold transition duration-200">
                Print Report
            </button>
        </form>

        @if(collect($entrySummary)->isNotEmpty())
        <div class="bg-white p-4 shadow rounded-lg overflow-x-auto">
            <table class="w-full border text-sm text-center table-auto">
                <thead>
                    <tr class="bg-gray-200 font-semibold">
                        <th class="p-2 border">Sub Post Office</th>
                        @foreach($revenueItems as $item)
                            <th class="p-2 border" colspan="2">{{ $item->item_Name }}</th>
                        @endforeach
                    </tr>
                    <tr class="bg-blue-50 font-bold">
                        <th class="p-2 border">Total</th>
                        @foreach($revenueItems as $item)
                            @php
                                $totalItem = $overallSummary->firstWhere('rItem_id', $item->rItem_id);
                            @endphp
                            <td class="p-2 border">{{ number_format($totalItem->total_bill_value ?? 0, 2) }}</td>
                            <td class="p-2 border">{{ number_format($totalItem->total_revenue ?? 0, 2) }}</td>
                        @endforeach
                    </tr>
                    <tr class="bg-gray-100 text-xs">
                        <th class="p-2 border"></th>
                        @foreach($revenueItems as $item)
                            <th class="p-2 border">Bill Value</th>
                            <th class="p-2 border">Revenue</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($entrySummary as $controlOfficeName => $subPostOffices)
                        <tr class="bg-yellow-100 font-semibold">
                            <td colspan="{{ 1 + ($revenueItems->count() * 2) }}" class="text-left p-2 border">
                                {{ $controlOfficeName }}
                            </td>
                        </tr>

                        @foreach($subPostOffices as $sub)
                            <tr @if(Str::contains($sub['location_name'], '(Control Office)')) class="bg-blue-50 font-semibold" @endif>
                                <td class="p-2 border">{{ $sub['location_name'] }}</td>
                                @foreach($revenueItems as $item)
                                    @php
                                        $itemEntry = $sub['entries']->firstWhere('rItem_id', $item->rItem_id);
                                    @endphp
                                    <td class="p-2 border">{{ number_format($itemEntry->total_bill_value ?? 0, 2) }}</td>
                                    <td class="p-2 border">{{ number_format($itemEntry->total_revenue ?? 0, 2) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <p class="text-center text-gray-600 mt-6">No data available for the selected month and DS office.</p>
        @endif
    </div>

</body>
</html>
