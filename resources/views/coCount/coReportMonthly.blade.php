<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Control Office Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 font-sans">

<!-- Navbar -->
<nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md no-print">
    <!-- Back Button -->
    <button type="button" onclick="history.back()" class="text-white font-bold hover:underline">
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

    <!-- Title -->
    <h2 class="text-2xl font-bold text-center text-gray-800 mb-6">
        {{ $controlPoName }} Control Office Monthly Entry Report
    </h2>

    <!-- Filter Form -->
    <form method="GET" action="{{ route('co.reportMonthly', ['id' => $locationId, 'userPrevilege' => $userPrevilege]) }}" class="bg-white p-6 rounded shadow-md max-w-3xl mx-auto mb-6 flex flex-col md:flex-row gap-4 items-end no-print">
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

    <!-- Date Range Display -->
    @if(request()->filled('start_month') && request()->filled('end_month'))
        <div class="bg-blue-100 text-blue-700 text-center font-semibold py-2 px-4 rounded mb-6 w-fit mx-auto">
            Showing entries from <strong>{{ $startMonth }}</strong> to <strong>{{ $endMonth }}</strong>
        </div>
    @endif

    <!-- Table -->
    @if($entries->count() > 0)
        <div class="overflow-x-auto max-w-5xl mx-auto">
            <table class="min-w-full bg-white border border-gray-300 shadow-md rounded-lg">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="px-4 py-2 border">Sub Post Office</th>
                        <th class="px-4 py-2 border">Created Date</th>
                        <th class="px-4 py-2 border">Data Collection Date</th>
                        <th class="px-4 py-2 border">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($entries as $entry)
                        @php
                            $locationName = \App\Models\Locations::find($entry->location_id)->name ?? 'Unknown';
                        @endphp
                        <tr class="text-center border-b hover:bg-gray-50">
                            <td class="px-4 py-2 border">{{ $locationName }}</td>
                            <td class="px-4 py-2 border">{{ $entry->created_at->format('Y-m-d') }}</td>
                            <td class="px-4 py-2 border">{{ $reportDate->Date }}</td>
                            <td class="px-4 py-2 border">
                                <a href="{{ route('entry.details', $entry->data_Entry_id.'?userPrevilege='.$userPrevilege) }}"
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
        <p class="text-center text-red-600 font-medium mt-6">
            No data found for the selected month range.
        </p>
    @endif

</div>

</body>
</html>
