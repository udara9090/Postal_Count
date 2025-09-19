<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Sub Post Office Daily Summary Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            form, .report-button, nav {
                display: none !important;
            }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

    <!-- Navbar -->
    <nav class="bg-blue-600 text-white px-6 py-3 flex items-center justify-between shadow-md no-print">
        <button type="button" class="back-button" onclick="history.back()">
     ← Back
    </button>
        <form method="POST" action="">
            @csrf
            <button type="submit" class="bg-white text-blue-600 font-semibold px-4 py-1 rounded hover:bg-blue-100 shadow-sm">
                Logout
            </button>
        </form>
    </nav>

    <!-- Main Content -->
    <div class="max-w-4xl mx-auto p-6 bg-white mt-6 rounded shadow">
        <h2 class="text-xl font-bold text-center mb-6">{{ $locationName }} Sub Post Office Monthly Summary Report</h2>

        <form action="{{ route('subpo.summarymonthlyqty',['id' => $locationId]) }}" method="GET" class="flex flex-wrap gap-4 justify-center items-center mb-6">
            <input type="hidden" name="location_id" value="{{ $locationId }}">

            <div>
                <label for="start_month" class="block text-sm font-semibold text-gray-700">From:</label>
                <select name="start_month" id="start_month" required class="border border-gray-300 rounded px-3 py-2">
                    @foreach($months as $month)
                        <option value="{{ $month }}" {{ request('start_month') == $month ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="end_month" class="block text-sm font-semibold text-gray-700">To:</label>
                <select name="end_month" id="end_month" required class="border border-gray-300 rounded px-3 py-2">
                    @foreach($months as $month)
                        <option value="{{ $month }}" {{ request('end_month') == $month ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 report-button mt-4">
                Filter
            </button>
            <button type="button" onclick="printReport()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 report-button mt-4">
                Print
            </button>
        </form>

        <h3 id="date-range-display" class="text-blue-700 bg-blue-100 text-center font-semibold py-2 rounded mb-6">
            Selected Month Range: {{ \Carbon\Carbon::parse($startDate)->format('Y-F') }} to {{ \Carbon\Carbon::parse($endDate)->format('Y-F') }}
        </h3>

        <table class="w-full border border-gray-300 text-center shadow-sm rounded overflow-hidden">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="py-3 px-4 border">Post Office</th>
                    <th class="py-3 px-4 border">Total Entries</th>
                </tr>
            </thead>
            <tbody>
                <tr class="bg-white">
                    <td class="py-3 px-4 border">{{ $locationName }}</td>
                    <td class="py-3 px-4 border">{{ $entryCount }}</td>
                </tr>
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
