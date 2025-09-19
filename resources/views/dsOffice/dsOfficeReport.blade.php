<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DS Office Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 font-sans">

    <div class="max-w-7xl mx-auto bg-white shadow-md rounded-lg p-6">
        <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">
            Revenue Details of {{ $locationName }} DS Office
        </h2>

        <!-- Form with Tailwind and print hidden -->
        <form method="GET" action="{{ route('dsOffice.entries') }}" class="print:hidden mb-6 grid grid-cols-1 md:grid-cols-3 gap-4 items-end">
            @csrf

            <div>
                <label for="start_month" class="block text-sm font-medium text-gray-700">Start Month:</label>
                <select id="start_month" name="start_month" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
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
                <label for="end_month" class="block text-sm font-medium text-gray-700">End Month:</label>
                <select id="end_month" name="end_month" required
                        class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">-- Select End Month --</option>
                    @foreach($months as $month)
                        <option value="{{ date('Y-m-t', strtotime($month->month_name)) }}" 
                            {{ request('end_month') == date('Y-m-t', strtotime($month->month_name)) ? 'selected' : '' }}>
                            {{ date('Y F', strtotime($month->month_name)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-3 mt-1">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded">
                    Search
                </button>
                <button type="button" onclick="window.print();" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded">
                    Print
                </button>
            </div>
        </form>

        <!-- Date range display -->
        <h3 id="date-range-display" class="text-lg font-semibold text-gray-700 mb-4 text-center">
            Selected Month Range: 
            @if(request('start_month') && request('end_month'))
                {{ \Carbon\Carbon::parse(request('start_month'))->format('Y F') }} 
                to 
                {{ \Carbon\Carbon::parse(request('end_month'))->format('Y F') }}
            @else
                {{ now()->format('Y F') }}
            @endif
        </h3>

        @if(isset($entryCounts) && count($entryCounts) > 0)
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-300 text-sm text-center">
                    <thead class="bg-gray-200">
                        <tr>
                            <th class="px-4 py-2 border text-gray-700">Location</th>
                            <th class="px-4 py-2 border text-gray-700">Entry Count</th>
                            <th class="px-4 py-2 border text-gray-700 print:hidden">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($entryCounts as $location_id => $count)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-2 border">
                                    {{ $entries->where('location_Id', $location_id)->first()->location->name ?? 'Unknown' }}
                                </td>
                                <td class="px-4 py-2 border">{{ $count->entry_count }}</td>
                                <td class="px-4 py-2 border print:hidden">
                                    <a href="{{ route('divDetailed.entry', ['id' => $location_id, 'start_month' => request('start_month'), 'end_month' => request('end_month')]) }}"
                                       class="text-blue-600 hover:underline">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-gray-500 mt-4">No records found for the selected month range.</p>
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
                    monthRangeDisplay.innerHTML = `Selected Date Range: 
                        ${new Date(startMonth).toLocaleString('en-US', { month: 'long', year: 'numeric' })} 
                        to 
                        ${new Date(endMonth).toLocaleString('en-US', { month: 'long', year: 'numeric' })}`;
                } else {
                    monthRangeDisplay.innerHTML = `Today's Date: {{ now()->toDateString() }}`;
                }
            }

            startMonthInput.addEventListener('change', updateDateRange);
            endMonthInput.addEventListener('change', updateDateRange);

            updateDateRange();
        });
    </script>
</body>
</html>
