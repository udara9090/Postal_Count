<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Monthly Entry Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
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
<button type="button" class="print-button bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 ml-4" onclick="window.print();">
                Print
            </button>  
<br>
    <!-- Main Container -->
    <div class="max-w-5xl mx-auto bg-white rounded-lg shadow-md p-6">
        {{-- <h3 id="date-range-display" class="text-lg font-semibold text-center text-gray-700 mb-4">
            Selected Month Range:
            @if(request('start_month') && request('end_month'))
                {{ \Carbon\Carbon::parse(request('start_month'))->format('Y F') }} 
                to 
                {{ \Carbon\Carbon::parse(request('end_month'))->format('Y F') }}
            @else
                {{ now()->format('Y F') }}
            @endif
        </h3> --}}

        <!-- Detailed Entries Table -->
        <h3 class="text-center text-xl font-bold text-blue-700 mb-4">Detailed Entries</h3>
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm text-center border border-gray-300 rounded-lg overflow-hidden shadow-md">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-600 to-blue-800 text-white uppercase text-xs">
                        <th class="px-4 py-3">Location</th>
                        <th class="px-4 py-3">Month</th>
                        <th class="px-4 py-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($entries as $entry)
                        <tr class="even:bg-gray-100 hover:bg-blue-50 transition">
                            <td class="px-4 py-2">{{ $entry->location->name ?? 'Unknown' }}</td>
                            <td class="px-4 py-2">{{ \Carbon\Carbon::parse($entry->month)->format('Y F') }}</td>
                            <td class="px-4 py-2">
                                <a href="{{ route('po.entry', ['id' => $entry->revenueEntry_id]) }}"
                                   class="inline-block text-blue-600 border border-blue-600 px-3 py-1 rounded hover:bg-blue-600 hover:text-white transition">
                                   View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Optional JS Script -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const startMonthInput = document.getElementById('start_month');
            const endMonthInput = document.getElementById('end_month');
            const monthRangeDisplay = document.getElementById('date-range-display');

            const currentDate = new Date();
            const currentYearMonth = `${currentDate.getFullYear()}-${String(currentDate.getMonth() + 1).padStart(2, '0')}`;

            function disableFutureMonths(selectElement) {
                const options = selectElement?.querySelectorAll('option') || [];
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
                const startMonth = startMonthInput?.value;
                const endMonth = endMonthInput?.value;

                if (startMonth && endMonth) {
                    monthRangeDisplay.innerHTML = `Selected Date Range: 
                        ${new Date(startMonth).toLocaleString('en-US', { month: 'long', year: 'numeric' })} 
                        to 
                        ${new Date(endMonth).toLocaleString('en-US', { month: 'long', year: 'numeric' })}`;
                } else {
                    monthRangeDisplay.innerHTML = `Today's Date: {{ now()->toDateString() }}`;
                }
            }

            startMonthInput?.addEventListener('change', updateDateRange);
            endMonthInput?.addEventListener('change', updateDateRange);

            updateDateRange();
        });
    </script>
</body>
</html>
