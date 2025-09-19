<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>CO Summary Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

    <!-- Navigation -->
    <nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md no-print">
        <button type="button" onclick="history.back()" class="text-white font-bold hover:underline">
        ← Back
    </button>
        <form method="POST" action="">
            @csrf
            <button type="submit" class="bg-white text-blue-600 font-semibold px-4 py-1 rounded hover:bg-blue-100 shadow-sm">
                Logout
            </button>
        </form>
    </nav>

    <div class="container mx-auto px-4 py-8">
        <!-- Heading -->
        <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
            {{ $dataEntryLocationName }} Control office Daily Entry Report
        </h2>

        <!-- Filter Form -->
        <form method="GET" action="{{ route('cosummary.page',['id'=>$controlPoId]) }}" class="bg-white p-6 rounded shadow-md max-w-3xl mx-auto mb-6 flex flex-col md:flex-row gap-4 items-end no-print">
            <div class="flex-1">
                <label for="start_month" class="block mb-1 font-medium text-gray-700">From:</label>
                <select name="start_month" id="start_month" required class="w-full p-2 border border-gray-300 rounded">
                    @foreach ($months as $month)
                        <option value="{{ $month }}" {{ $startMonth == $month ? 'selected' : '' }}>
                            {{ $month }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex-1">
                <label for="end_month" class="block mb-1 font-medium text-gray-700">To:</label>
                <select name="end_month" id="end_month" required class="w-full p-2 border border-gray-300 rounded">
                    @foreach ($months as $month)
                        <option value="{{ $month }}" {{ $endMonth == $month ? 'selected' : '' }}>
                            {{ $month }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="flex gap-2">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                    Filter
                </button>
                <button type="button" onclick="window.print()" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700">
                    Print
                </button>
            </div>
        </form>

        @if(request()->filled('start_month') && request()->filled('end_month'))
            <div class="text-blue-700 bg-blue-100 text-center font-semibold py-2 rounded mb-6">
                Selected Month Range <strong>{{ $startMonth }}</strong> to <strong>{{ $endMonth }}</strong>
            </div>
        @endif
        <!-- Summary Table -->
        <div class="overflow-x-auto max-w-5xl mx-auto">
            <table class="min-w-full bg-white border border-gray-300 shadow-md rounded-lg">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-4 py-2 border">Location Name</th>
                        <th class="px-4 py-2 border">Total Entries<br><small>({{ $startMonth }} to {{ $endMonth }})</small></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($spoList as $location)
                        <tr class="text-center border-b hover:bg-gray-50">
                            <td class="px-4 py-2 border">{{ $location->name }}</td>
                            <td class="px-4 py-2 border">{{ $finalCounts[$location->id] ?? 0 }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
