<!DOCTYPE html>
<html>
<head>
    <title>Control Office Report</title>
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
            {{ $controlPoName }} - Control Office Entry Report
        </h2>

        <form method="GET" action="{{ route('co.report',['id'=>$controlPoId,'userPrevilege'=>$userPrevilege]) }}" class="bg-white p-6 rounded shadow-md max-w-3xl mx-auto mb-6 no-print">
            <div class="md:flex md:space-x-6 mb-4">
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

                <div class="flex-1 mt-4 md:mt-0">
                    <label for="end_month" class="block mb-1 font-medium text-gray-700">To:</label>
                    <select name="end_month" id="end_month" required class="w-full p-2 border border-gray-300 rounded">
                        @foreach ($months as $month)
                            <option value="{{ $month }}" {{ $endMonth == $month ? 'selected' : '' }}>
                                {{ $month }}
                            </option>
                        @endforeach
                    </select>
                </div>
                
            </div>
            <div class="text-right">
                <button type="submit" class=" bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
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
                                    <a href="{{ route('entry.details', $entry->data_Entry_id.'?userPrevilege='.$userPrevilege) }}" class="text-blue-600 hover:underline">View</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-red-600 font-medium mt-6">No data found for the selected month range.</p>
        @endif
    </div>

</body>
</html>
