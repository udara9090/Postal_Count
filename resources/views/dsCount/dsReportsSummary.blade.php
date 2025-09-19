<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DS Post Office Summary Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <h2 class="text-2xl font-bold text-center mt-6 text-gray-800">
        {{ $dsOfficeName }} - DS Office Daily Summary Report
    </h2>

    <form action="{{ route('dssummary.page', ['id' => $dsID]) }}" method="GET"
          class="bg-white shadow-md rounded-md px-6 py-4 mt-6 mx-auto w-11/12 md:w-4/5 lg:w-2/3 flex flex-wrap justify-center items-center gap-4 print:hidden">
        
        <label for="start_month" class="text-gray-700 font-semibold">From:</label>
        <select name="start_month" id="start_month" required
                class="border border-gray-300 rounded-md px-3 py-2 text-gray-800">
            @foreach($months as $month)
                <option value="{{ $month }}" {{ request('start_month') == $month ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                </option>
            @endforeach
        </select>

        <label for="end_month" class="text-gray-700 font-semibold">To:</label>
        <select name="end_month" id="end_month" required
                class="border border-gray-300 rounded-md px-3 py-2 text-gray-800">
            @foreach($months as $month)
                <option value="{{ $month }}" {{ request('end_month') == $month ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                </option>
            @endforeach
        </select>

        <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded-md">
            Filter
        </button>

        <button type="button" onclick="printReport()"
                class="bg-green-600 hover:bg-green-700 text-white font-semibold px-4 py-2 rounded-md">
            Print
        </button>
    </form>

    @if(request()->filled('start_month') && request()->filled('end_month'))
        <div class="bg-blue-100 text-blue-800 text-center font-semibold py-3 rounded-md w-11/12 md:w-4/5 lg:w-2/3 mx-auto mt-4">
            Selected Month Range:
            <strong>{{ \Carbon\Carbon::parse($startDate)->format('Y M') }}</strong>
            to
            <strong>{{ \Carbon\Carbon::parse($endDate)->format('Y M') }}</strong>
        </div>
    @endif

    <div class="overflow-x-auto mt-8 w-11/12 md:w-4/5 lg:w-2/3 mx-auto">
        <table class="min-w-full bg-white border border-gray-300 rounded-md shadow">
            <thead>
                <tr class="bg-blue-600 text-white">
                    <th class="py-3 px-4 border-b border-gray-300">Post Office</th>
                    <th class="py-3 px-4 border-b border-gray-300">Total Entries</th>
                </tr>
            </thead>
            <tbody>
                @forelse($locationCounts as $locationId => $count)
                    <tr class="text-center text-gray-700 hover:bg-gray-100">
                        <td class="py-2 px-4 border-b border-gray-200">{{ $spoMap[$locationId] ?? 'Unknown PO' }}</td>
                        <td class="py-2 px-4 border-b border-gray-200">{{ $count }}</td>
                    </tr>
                @empty
                    <tr class="text-center text-gray-500">
                        <td colspan="2" class="py-3">No data available for the selected range.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <script>
        function printReport() {
            window.print();
        }
    </script>

</body>
</html>
