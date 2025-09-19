<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DS Daily Data Entry Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 p-0">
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
    <h2 class="text-2xl font-bold text-center mb-6">{{ $dsOfficeName }} DS Office Daily Report</h2>
    <div class="print:hidden">
    <form action="{{ route('ds.report',['id'=>$dsID,'previlege'=>$userPrevilege]) }}" method="GET" class="bg-white p-6 rounded-lg shadow-md max-w-4xl mx-auto mb-8">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4 items-center">
            <div>
                <label for="start_month" class="block text-sm font-medium text-gray-700 mb-1">From:</label>
                <select name="start_month" id="start_month" required class="w-full border border-gray-300 rounded p-2">
                    @foreach($months as $month)
                        <option value="{{ $month }}" {{ request('start_month') == $month ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="end_month" class="block text-sm font-medium text-gray-700 mb-1">To:</label>
                <select name="end_month" id="end_month" required class="w-full border border-gray-300 rounded p-2">
                    @foreach($months as $month)
                        <option value="{{ $month }}" {{ request('end_month') == $month ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                        </option>
                    @endforeach
                </select>
            </div>
<br>
            <label for="control_office" class="block text-sm font-medium text-gray-700 mb-1">Select Control Office:</label>
            <select id="control_office" name="control_office">
                <option value="">-- Select --</option>
                @foreach ($controlOffices as $office)
                    <option value="{{ $office->location_id }}">{{ $office->name }}</option>
                @endforeach
            </select>
            <br>
            <label for="spo_office" class="block text-sm font-medium text-gray-700 mb-1">Select Sub Post Office:</label>
            <select id="spo_office" name="spo_office">
                <option value="">-- Select --</option>
            </select>

            <div class="flex space-x-2 pt-6 md:pt-0 mt-5">
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700 w-full">Filter</button>
                <button type="button" onclick="printReport()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700 w-full">Print</button>
            </div>
        </div>
    </form>
    </div>
    @if(request('start_month') && request('end_month'))
        <h3 id="date-range-display" class="bg-blue-100 text-blue-700 font-semibold text-center py-3 rounded max-w-4xl mx-auto mb-6">
            Selected Date Range: {{ \Carbon\Carbon::parse(request('start_month'))->format('Y-F') }} to {{ \Carbon\Carbon::parse(request('end_month'))->format('Y-F') }}
        </h3>
    @endif

    @if(isset($entries) && $entries->count() > 0)
        <div class="overflow-x-auto max-w-6xl mx-auto">
            <table class="min-w-full bg-white border border-gray-300 rounded shadow-sm">
                <thead class="bg-blue-600 text-white">
                    <tr>
                        <th class="p-3 text-center border">Location Name</th>
                        <th class="p-3 text-center border">Created Date</th>
                        <th class="p-3 text-center border">Data Collection Date</th>
                        <th class="p-3 text-center border print:hidden">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($entries as $entry)
                        <tr class="hover:bg-gray-50 text-center">
                            <td class="p-3 border">{{ $spoMap[$entry->location_id] ?? 'Unknown' }}</td>
                            <td class="p-3 border">{{ $entry->created_at->format('Y-m-d') }}</td>
                            <td class="p-3 border">{{ $reportDate->Date ?? '-' }}</td>
                            <td class="p-3 border">
                                <a href="{{ route('entry.details', ['id' => $entry->data_Entry_id]) }}?userPrevilege={{ $userPrevilege }}" class="text-blue-600 hover:underline">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p class="text-center text-red-600 font-semibold mt-6">No data found for the selected date range.</p>
    @endif

    <script>
        function printReport() {
            window.print();
        }

        document.getElementById('control_office').addEventListener('change', function () {
        const controlOfficeId = this.value;
        const spoDropdown = document.getElementById('spo_office');
        spoDropdown.innerHTML = '<option value="">Loading...</option>';

        if (controlOfficeId) {
            fetch(`/get-spo/${controlOfficeId}`)
                .then(response => response.json())
                .then(data => {
                    spoDropdown.innerHTML = '<option value="">-- Select --</option>';
                    data.forEach(spo => {
                        const option = document.createElement('option');
                        option.value = spo.location_id;
                        option.text = spo.name;
                        spoDropdown.add(option);
                    });
                });
        } else {
            spoDropdown.innerHTML = '<option value="">-- Select --</option>';
        }
    });
    </script>

</body>
</html>
