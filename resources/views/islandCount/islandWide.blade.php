<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Island-Wide Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-center font-sans">
<nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md no-print">
    <button type="button" onclick="history.back()" class="text-white font-bold hover:underline">← Back</button>
    <form method="POST" action="">
        @csrf
        <button type="submit" class="bg-white text-blue-600 font-semibold px-4 py-1 rounded hover:bg-blue-100 shadow-sm">Logout</button>
    </form>
</nav>
    <!-- Header -->
    <h2 class="text-2xl font-bold text-gray-800 mt-6">Island-Wide Entry Summary</h2>

    <!-- Date Filter Form -->
    <!-- Date Filter Form -->
<form method="GET" action="{{ route('islandWideReport') }}" class="bg-white p-6 rounded-lg shadow-md w-full max-w-4xl mx-auto mt-6 mb-4">
    <div class="flex flex-col md:flex-row md:items-end justify-center gap-4">
        <div>
            <label for="start_month" class="block text-sm font-medium text-gray-700 mb-1">From:</label>
            <select name="start_month" id="start_month" required class="border border-gray-300 rounded px-3 py-2 w-40">
                @foreach($months as $month)
                    <option value="{{ $month }}" {{ request('start_month') == $month ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div>
            <label for="end_month" class="block text-sm font-medium text-gray-700 mb-1">To:</label>
            <select name="end_month" id="end_month" required class="border border-gray-300 rounded px-3 py-2 w-40">
                @foreach($months as $month)
                    <option value="{{ $month }}" {{ request('end_month') == $month ? 'selected' : '' }}>
                        {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-2 mt-2 md:mt-0">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded shadow hover:bg-blue-700 transition transform hover:scale-105 text-sm font-semibold">
                Filter
            </button>
            <button type="button" onclick="printReport()" class="bg-green-600 text-white px-4 py-2 rounded shadow hover:bg-green-700 transition transform hover:scale-105 text-sm font-semibold">
                Print
            </button>
        </div>
    </div>
</form>


    <!-- Printable Area -->
    <div id="printableArea" class="px-4">
        @if(request('start_month') && request('end_month'))
            <h3 class="text-blue-700 bg-blue-100 font-semibold py-3 rounded-md w-full max-w-4xl mx-auto mb-4">
                Selected Date Range: {{ \Carbon\Carbon::parse(request('start_month'))->format('Y-F') }} to {{ \Carbon\Carbon::parse(request('end_month'))->format('Y-F') }}
            </h3>
        @endif

        <!-- Report Table -->
        <div class="overflow-x-auto">
            <table class="w-11/12 max-w-5xl mx-auto border-collapse shadow-md bg-white rounded-lg">
                <thead>
                    <tr class="bg-blue-600 text-white text-center">
                        <th class="px-6 py-3">DS Office</th>
                        <th class="px-6 py-3">Total Entries</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($entryCounts as $entry)
                        <tr class="text-gray-800 text-center hover:bg-gray-100">
                            <td class="px-6 py-3 border-b">{{ $entry['divsuprtnd_name'] }}</td>
                            <td class="px-6 py-3 border-b">{{ $entry['total_entries'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <!-- Print Script -->
    <script>
        function printReport() {
            window.print();
        }
    </script>

    <!-- Print-Only Styles -->
    <style>
        @media print {
            body * {
                visibility: hidden;
            }
            #printableArea, #printableArea * {
                visibility: visible;
            }
            #printableArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                text-align: center;
            }
        }
    </style>
</body>
</html>
