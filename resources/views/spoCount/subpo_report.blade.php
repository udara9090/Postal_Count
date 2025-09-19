<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SubPO Data Entry Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background-color: white; }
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
        <h2 class="text-3xl font-bold text-center text-black-700 mb-6">
            {{ $subPOName }} SubPO Details Report
        </h2>

        

        <!-- Filter Form -->
        <form action="{{ route('subpo.report',['id' => $subPOId,'userPrevilege' => $userPrevilege]) }}" method="GET" class="bg-white p-6 rounded shadow-md mb-8 max-w-4xl mx-auto no-print">
            <div class="md:flex md:space-x-6">
                <div class="mb-4 md:mb-0 md:flex-1">
                    <label for="start_month" class="block mb-1 font-medium text-gray-700">From Month:</label>
                    <select name="start_month" id="start_month" required class="w-full p-2 border border-gray-300 rounded">
                        @foreach($months as $month)
                            @php $formattedMonth = \Carbon\Carbon::parse($month)->format('Y-m'); @endphp
                            <option value="{{ $formattedMonth }}" {{ request('start_month') == $formattedMonth ? 'selected' : '' }}>
                                {{ $formattedMonth }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4 md:mb-0 md:flex-1">
                    <label for="end_month" class="block mb-1 font-medium text-gray-700">To Month:</label>
                    <select name="end_month" id="end_month" required class="w-full p-2 border border-gray-300 rounded">
                        @foreach($months as $month)
                            @php $formattedMonth = \Carbon\Carbon::parse($month)->format('Y-m'); @endphp
                            <option value="{{ $formattedMonth }}" {{ request('end_month') == $formattedMonth ? 'selected' : '' }}>
                                {{ $formattedMonth }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-end justify-center md:justify-end">
                    <input type="submit" value="Filter" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-2 rounded">
                    <!-- Print Button -->
        
            <button onclick="window.print()" class="ml-2 bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded">
    Print
</button>

        
                </div>
            </div>
        </form>

        <!-- Date Range -->
        <h3 id="date-range-display" class="text-center text-lg font-semibold text-gray-700 mb-6">
            <!-- Filled by JS -->
        </h3>

        <!-- Table -->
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
            const startMonth = document.getElementById('start_month');
            const endMonth = document.getElementById('end_month');
            const dateRangeDisplay = document.getElementById('date-range-display');

            function updateDateRange() {
                const start = startMonth.value;
                const end = endMonth.value;

                if (start && end) {
                    dateRangeDisplay.innerHTML = `Selected Month Range: <strong>${start}</strong> to <strong>${end}</strong>`;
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
