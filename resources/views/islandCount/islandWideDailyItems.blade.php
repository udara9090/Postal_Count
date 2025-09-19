<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Island-wide Daily Item Counts</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print, .print\:hidden {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 px-0 py-0">
<nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md no-print">
    <button type="button" onclick="history.back()" class="text-white font-bold hover:underline">← Back</button>
    <form method="POST" action="">
        @csrf
        <button type="submit" class="bg-white text-blue-600 font-semibold px-4 py-1 rounded hover:bg-blue-100 shadow-sm">Logout</button>
    </form>
</nav>
    <h2 class="text-2xl font-bold text-center text-grey-800 mb-6">
        Island-wide Daily Item Counts by DS Office
    </h2>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('islandDailyItems.report') }}" class="no-print bg-white p-6 rounded shadow-md max-w-4xl mx-auto mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
                <label for="ds_office_id" class="block font-semibold mb-1">Select DS Office</label>
                <select name="ds_office_id" id="ds_office_id" required class="w-full border border-gray-300 rounded p-2">
                    <option value="">-- Select DS Office --</option>
                    @foreach($dsOffices as $ds)
                        <option value="{{ $ds->divsuprtnd_id }}" {{ $selectedDsOfficeId == $ds->divsuprtnd_id ? 'selected' : '' }}>
                            {{ $ds->divsuprtnd_name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="start_month" class="block font-semibold mb-1">Start Month</label>
                <select name="start_month" id="start_month" required class="w-full border border-gray-300 rounded p-2">
                    @foreach($months as $month)
                        <option value="{{ $month }}" {{ $startMonth == $month ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::parse($month . '-01')->format('Y-F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="end_month" class="block font-semibold mb-1">End Month</label>
                <select name="end_month" id="end_month" required class="w-full border border-gray-300 rounded p-2">
                    @foreach($months as $month)
                        <option value="{{ $month }}" {{ $endMonth == $month ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::parse($month . '-01')->format('Y-F') }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="flex justify-center gap-4 mt-6">
            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">Filter</button>
            <button type="button" onclick="printReport()" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded">Print</button>
        </div>
    </form>

    @if($selectedDsOfficeId && count($spoItemCounts) > 0)
        <!-- Selected Range Info -->
        <h3 id="date-range-display" class="text-center text-lg font-semibold text-blue-700 mb-4">
            Selected Range:
            {{ \Carbon\Carbon::parse($startMonth . '-01')->format('Y-F') }} to
            {{ \Carbon\Carbon::parse($endMonth . '-01')->format('Y-F') }}
        </h3>

        <!-- Results Table -->
        <!-- Results Table -->
<div class="bg-white p-4 rounded shadow-md max-w-full overflow-auto" style="max-height: 600px;">
    <table class="min-w-full border border-gray-300">
        <thead class="text-sm">
            <tr>
                <th class="px-4 py-2 border bg-blue-700 text-white sticky top-0 left-0 z-30 text-left">
                    Post Office
                </th>
                @foreach($items->where('itemid', '<', 19) as $item)
                    <th class="px-2 py-2 border bg-blue-700 text-white sticky top-0 z-20 text-center" colspan="2">
                        {{ $item->item_name }}
                    </th>
                @endforeach
            </tr>
            <tr>
                <th class="px-4 py-1 border bg-gray-700 text-white sticky top-12 left-0 z-30 text-left"></th>
                @foreach($items->where('itemid', '<', 19) as $item)
                    <th class="px-2 py-1 border bg-gray-700 text-white sticky top-12 z-20">Accepted</th>
                    <th class="px-2 py-1 border bg-gray-700 text-white sticky top-12 z-20">Delivered</th>
                @endforeach
            </tr>
        </thead>

        <tbody>
            @foreach($spoItemCounts as $spoData)
                <tr class="text-sm text-center">
                    <td class="border px-2 py-2 font-semibold text-left bg-white sticky left-0 z-10">
                        {{ $spoData['location'] }}
                    </td>
                    @foreach($items->where('itemid', '<', 19) as $item)
                        <td class="border px-2 py-2">{{ $spoData['accepted'][$item->itemid] ?? 0 }}</td>
                        <td class="border px-2 py-2">{{ $spoData['delivered'][$item->itemid] ?? 0 }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

    @elseif($selectedDsOfficeId)
        <p class="text-center text-red-600 font-semibold mt-6">No data found for the selected DS Office and month range.</p>
    @endif

    <script>
        function printReport() {
            // Update date range before printing (optional dynamic update)
            const startMonth = document.getElementById("start_month").value;
            const endMonth = document.getElementById("end_month").value;

            if (startMonth && endMonth) {
                const formattedStart = new Date(startMonth + '-01').toLocaleDateString('en-US', { year: 'numeric', month: 'long' });
                const formattedEnd = new Date(endMonth + '-01').toLocaleDateString('en-US', { year: 'numeric', month: 'long' });

                document.getElementById("date-range-display").innerText = `Selected Range: ${formattedStart} to ${formattedEnd}`;
            }

            window.print();
        }
    </script>
</body>
</html>
