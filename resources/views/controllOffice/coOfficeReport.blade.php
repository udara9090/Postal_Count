<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Revenue Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            button:not(.print-button), form, label, select {
                display: none !important;
            }

            .print-button {
                display: block !important;
            }

            th:nth-child(3), td.action {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 p-0">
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
<br>
    <div class="max-w-6xl mx-auto bg-white rounded-lg shadow-lg p-6">
        <h2 class="text-2xl font-bold text-center text-grey-600 mb-4">
            Revenue Details Of {{ $locationName }} Controll Post Office
        </h2>

        <form method="GET" action="{{ route('coOffice.entries',['id'=>$coOffice_id]) }}" class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6 items-end">
            <div>
                <label for="start_month" class="block font-semibold text-gray-700 mb-1">Start Month</label>
                <select id="start_month" name="start_month" required class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="">-- Select Start Month --</option>
                    @foreach($months as $month)
                        <option value="{{ date('Y-m-01', strtotime($month->month_name)) }}" 
                            {{ request('start_month') == date('Y-m-01', strtotime($month->month_name)) ? 'selected' : '' }}>
                            {{ date('Y F', strtotime($month->month_name)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="end_month" class="block font-semibold text-gray-700 mb-1">End Month</label>
                <select id="end_month" name="end_month" required class="w-full border border-gray-300 rounded px-3 py-2">
                    <option value="">-- Select End Month --</option>
                    @foreach($months as $month)
                        <option value="{{ date('Y-m-t', strtotime($month->month_name)) }}" 
                            {{ request('end_month') == date('Y-m-t', strtotime($month->month_name)) ? 'selected' : '' }}>
                            {{ date('Y F', strtotime($month->month_name)) }}
                        </option>
                    @endforeach
                </select>
            </div>

     
                <button type="submit" class="submit bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-800">
                    Filter
                </button>
         
            <button type="button" class="print-button bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700" onclick="window.print();">
                Print
            </button>
        </form>

        <!-- Selected Date Range -->
        <h3 id="date-range-display" class="text-lg text-center text-gray-600 font-semibold mb-4">
    @if(request('start_month') && request('end_month'))
        Selected Month Range: {{ \Carbon\Carbon::parse(request('start_month'))->format('Y-F') }} 
        to 
        {{ \Carbon\Carbon::parse(request('end_month'))->format('Y-F') }}
    @else
        Selected Month Range: {{ \Carbon\Carbon::create(null, 1)->format('Y-F') }} to {{ \Carbon\Carbon::create(null, 1)->format('Y-F') }}
    @endif
</h3>

        @if(isset($entryCounts) && count($entryCounts) > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden text-center text-sm">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-600 to-blue-800 text-white uppercase text-xs">
                        <th class="px-4 py-3">Location</th>
                        <th class="px-4 py-3">Entry Count</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($entryCounts as $location_id => $count)
                        <tr class="even:bg-gray-50 hover:bg-blue-50 transition">
                            <td class="px-4 py-2">
                                {{ $entries->where('location_Id', $location_id)->first()->location->name ?? 'Unknown' }}
                            </td>
                            <td class="px-4 py-2">{{ $count->entry_count }}</td>
                            <td class="px-4 py-2 action">
                                <a href="{{ route('poRecord.entry', ['id' => $location_id, 'start_month' => request('start_month'), 'end_month' => request('end_month')]) }}"
                                   class="text-blue-600 border border-blue-600 px-3 py-1 rounded hover:bg-blue-600 hover:text-white transition">
                                    View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <p class="text-center text-gray-500 mt-6">No records found for the selected month range.</p>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const startMonthInput = document.getElementById('start_month');
            const endMonthInput = document.getElementById('end_month');
            const monthRangeDisplay = document.getElementById('date-range-display');
    
            const currentDate = new Date();
            const currentYearMonth = `${currentDate.getFullYear()}-${String(currentDate.getMonth() + 1).padStart(2, '0')}`;
    
            function disableFutureMonths(selectElement) {
                const options = selectElement.querySelectorAll('option');
                options.forEach(option => {
                    if (option.value) {
                        const optionYearMonth = option.value.substring(0, 7);
                        if (optionYearMonth > currentYearMonth) {
                            option.style.display = "none";
                        }
                    }
                });
            }
    
            disableFutureMonths(startMonthInput);
            disableFutureMonths(endMonthInput);
    
            function updateDateRange() {
    const startMonth = startMonthInput.value;
    const endMonth = endMonthInput.value;

    if (startMonth && endMonth) {
        const start = new Date(startMonth);
        const end = new Date(endMonth);
        const options = { year: 'numeric', month: 'long' };

        monthRangeDisplay.innerHTML = `Selected Month Range: ${start.toLocaleDateString('en-US', options)} to ${end.toLocaleDateString('en-US', options)}`;
    } else {
        // Match the Blade default: January to January
        const defaultMonth = new Date(new Date().getFullYear(), 0); // January of current year
        const formatted = defaultMonth.toLocaleDateString('en-US', { year: 'numeric', month: 'long' });

        monthRangeDisplay.innerHTML = `Selected Month Range: ${formatted} to ${formatted}`;
    }
}
    
            startMonthInput.addEventListener('change', updateDateRange);
            endMonthInput.addEventListener('change', updateDateRange);
    
            updateDateRange();
        });
    </script>
</body>
</html>
