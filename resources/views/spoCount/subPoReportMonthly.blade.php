<!DOCTYPE html>
<html>
<head>
    <title>SubPO Data Entry Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">
<nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md no-print">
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
    <div class="container mx-auto px-4 py-8">
        <h2 class="text-2xl font-bold text-center text-black-700 mb-6">
            {{ $subPOName }} SubPO Details Report
        </h2>

        <!-- Filter + Print Controls -->
        <form action="{{ route('subpo.monthly',['id' => $locationId,'userPrevilege' => $userPrevilege]) }}" method="GET" class="bg-white p-6 rounded shadow-md mb-8 max-w-4xl mx-auto no-print">
            <div class="md:flex md:space-x-6">
                <div class="mb-4 md:mb-0 md:flex-1">
                    <label class="block mb-1 font-medium text-gray-700">From Month:</label>
                    <select name="start_month" required class="w-full p-2 border border-gray-300 rounded">
                        @foreach($months as $month)
                            @php $formattedMonth = \Carbon\Carbon::parse($month)->format('Y-m'); @endphp
                            <option value="{{ $formattedMonth }}" {{ request('start_month') == $formattedMonth ? 'selected' : '' }}>
                                {{ $formattedMonth }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4 md:mb-0 md:flex-1">
                    <label class="block mb-1 font-medium text-gray-700">To Month:</label>
                    <select name="end_month" required class="w-full p-2 border border-gray-300 rounded">
                        @foreach($months as $month)
                            @php $formattedMonth = \Carbon\Carbon::parse($month)->format('Y-m'); @endphp
                            <option value="{{ $formattedMonth }}" {{ request('end_month') == $formattedMonth ? 'selected' : '' }}>
                                {{ $formattedMonth }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Buttons -->
                <div class="flex items-end space-x-4 mt-4 md:mt-0">
                    <input type="submit" value="Filter" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    <button type="button" onclick="window.print()" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                        Print
                    </button>
                </div>
            </div>
        </form>

        <!-- Date Range Display -->
<h3 id="date-range-display" class="text-blue-700 bg-blue-100 text-center font-semibold py-2 rounded mb-6">
            Selected Month Range: {{ \Carbon\Carbon::parse($startMonth)->format('Y-F') }} to {{ \Carbon\Carbon::parse($endMonth)->format('Y-F') }}
        </h3>
        <!-- Report Table -->
        @if(isset($entries) && $entries->count() > 0)
        <div class="overflow-x-auto max-w-4xl mx-auto">
            <table class="min-w-full bg-white border border-gray-200 shadow-md rounded-lg">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-4 py-2 border">Created Date</th>
                        <th class="px-4 py-2 border">Data Collection Date</th>
                        <th class="px-4 py-2 border no-print">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entries as $entry)
                    <tr class="text-center border-b hover:bg-gray-50">
                        <td class="px-4 py-2 border">{{ $entry->created_at->format('Y-m-d') }}</td>
                        <td class="px-4 py-2 border">{{ $reportDate->Date }}</td>
                        <td class="px-4 py-2 border no-print">
                            <a href="{{ route('entry.details', $entry->data_Entry_id.'?userPrevilege='.$userPrevilege) }}" class="text-blue-600 hover:underline">View</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
            <p class="text-center text-red-600 font-medium mt-6">No data found for the selected date range.</p>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const startMonth = document.querySelector('[name="start_month"]');
            const endMonth = document.querySelector('[name="end_month"]');
            const dateRangeDisplay = document.getElementById('date-range-display');

            function updateDateRange() {
                const startDate = startMonth.value;
                const endDate = endMonth.value;

                if (startDate && endDate) {
                    dateRangeDisplay.innerHTML = `Selected Month Range: <strong>${startDate}</strong> to <strong>${endDate}</strong>`;
                } else {
                    const today = new Date().toISOString().split('T')[0];
                    dateRangeDisplay.innerHTML = `Today's Date: <strong>${today}</strong>`;
                }
            }

            updateDateRange();
            startMonth.addEventListener('change', updateDateRange);
            endMonth.addEventListener('change', updateDateRange);
        });
    </script>

</body>
</html>
