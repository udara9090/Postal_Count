<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revenue Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
</head>
<body class="bg-gray-100 text-gray-800">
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
    <div class="max-w-4xl mx-auto mt-10 bg-white p-6 rounded-lg shadow-lg">
        <h2 class="text-2xl text-center font-semibold text-grey-600 mb-4">Revenue Details Of {{ $locationName }} Sub Post Office</h2>

        <form method="GET" action="{{ route('subpo.entries', ['id' => $subPo_id]) }}" class="flex flex-col md:flex-row flex-wrap gap-4 items-center mb-6">
            <div class="flex flex-col w-full md:w-1/3">
                <label for="start_month" class="font-medium mb-1">Start Month:</label>
                <select id="start_month" name="start_month" required class="p-2 border border-gray-300 rounded">
                    <option value="">-- Select Start Month --</option>
                    @foreach($months as $month)
                        <option value="{{ date('Y-m-01', strtotime($month->month_name)) }}"
                            {{ request('start_month') == date('Y-m-01', strtotime($month->month_name)) ? 'selected' : '' }}>
                            {{ date('Y F', strtotime($month->month_name)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex flex-col w-full md:w-1/3">
                <label for="end_month" class="font-medium mb-1">End Month:</label>
                <select id="end_month" name="end_month" required class="p-2 border border-gray-300 rounded">
                    <option value="">-- Select End Month --</option>
                    @foreach($months as $month)
                        <option value="{{ date('Y-m-t 15:00', strtotime($month->month_name)) }}"
                            {{ request('end_month') == date('Y-m-t 15:00', strtotime($month->month_name)) ? 'selected' : '' }}>
                            {{ date('Y F', strtotime($month->month_name)) }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2 mt-4 md:mt-8">
                <button type="submit" class="submit bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-800">Submit</button>
                <button type="button" onclick="window.print();" class="print-button bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Print</button>
                
            </div>
        </form>

       <h3 id="date-range-display" class="text-lg text-center text-gray-600 font-semibold mb-4">
    @if(request('start_month') && request('end_month'))
        Selected Month Range: {{ \Carbon\Carbon::parse(request('start_month'))->format('Y-F') }} 
        to 
        {{ \Carbon\Carbon::parse(request('end_month'))->format('Y-F') }}
    @else
        Selected Month Range: {{ \Carbon\Carbon::create(null, 1)->format('Y-F') }} to {{ \Carbon\Carbon::create(null, 1)->format('Y-F') }}
    @endif
</h3>



        @if(isset($entries) && count($entries) > 0)
            <div class="overflow-x-auto">
                <table class="w-full border-collapse bg-white shadow-md rounded-lg overflow-hidden">
                    <thead>
                        <tr class="bg-gradient-to-r from-blue-600 to-blue-800 text-white uppercase text-sm">
                            <th class="py-3 px-4">Month</th>
                            <th class="py-3 px-4">Status</th>
                            <th class="py-3 px-4">Created At</th>
                            <th class="py-3 px-4">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($entries as $entry)
                            <tr class="odd:bg-white even:bg-gray-100 hover:bg-blue-50">
                                <td class="py-2 px-4">{{ date('Y F', strtotime($entry->month)) }}</td>
                                <td class="py-2 px-4">{{ $entry->status }}</td>
                                <td class="py-2 px-4">{{ \Carbon\Carbon::parse($entry->created_at)->format('Y-m-d') }}</td>
                                <td class="py-2 px-4 action">
                                    <a href="{{ route('po.entry', ['id' => $entry->revenueEntry_id]) }}" class="text-blue-600 border border-blue-600 px-3 py-1 rounded hover:bg-blue-600 hover:text-white transition ">View</a>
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
        document.addEventListener('DOMContentLoaded', function() {
            const startMonthInput = document.getElementById('start_month');
            const endMonthInput = document.getElementById('end_month');
            const monthRangeDisplay = document.getElementById('date-range-display');

            const currentDate = new Date();
            const currentYearMonth = `${currentDate.getFullYear()}-${String(currentDate.getMonth() + 1).padStart(2, '0')}`;

            const disableFutureMonths = (selectElement) => {
                const options = selectElement.querySelectorAll('option');
                options.forEach(option => {
                    const optionValue = option.value.slice(0, 7);
                    if (optionValue > currentYearMonth) {
                        option.disabled = true;
                    }
                });
            };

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


            startMonthInput.addEventListener('input', updateDateRange);
            endMonthInput.addEventListener('input', updateDateRange);
            updateDateRange();
        });
    </script>
</body>
</html>
