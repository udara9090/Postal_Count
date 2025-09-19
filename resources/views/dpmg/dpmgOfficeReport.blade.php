<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPMG Office Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 font-sans">

    <div class="max-w-6xl mx-auto bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
            Revenue Details of {{ $locationName }} DPMG Office
        </h2>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('dpmgOffice.entries') }}" class="grid grid-cols-1 md:grid-cols-3 gap-4 items-end print:hidden mb-6">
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

            <div>
                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded">
                    Search
                </button>
            </div>
        </form>

        <!-- Date Range Display -->
        <h3 id="date-range-display" class="text-lg text-center font-medium text-gray-700 mb-4">
            Selected Month Range: 
            @if(request('start_month') && request('end_month'))
                {{ \Carbon\Carbon::parse(request('start_month'))->format('Y F') }} 
                to 
                {{ \Carbon\Carbon::parse(request('end_month'))->format('Y F') }}
            @else
                {{ now()->format('Y F') }}
            @endif
        </h3>

        <!-- Table Display -->
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300 text-sm text-center">
                <thead class="bg-gray-200">
                    <tr>
                        <th class="border px-4 py-2 text-gray-700">Divsuprtnd Name</th>
                        <th class="border px-4 py-2 text-gray-700 print:hidden">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($relatedLocations as $location)
                        <tr class="hover:bg-gray-50">
                            <td class="border px-4 py-2">{{ $location->divsuprtnd_name }}</td>
                            <td class="border px-4 py-2 print:hidden">
                                <a href="{{ route('divpo.entry', ['id' => $location->divsuprtnd_id, 'start_month' => request('start_month'), 'end_month' => request('end_month')]) }}"
                                   class="text-blue-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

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
