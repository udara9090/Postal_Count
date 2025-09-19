<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DPMG Daily Data Entry Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 p-0">
<nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md no-print">
    <button type="button" onclick="history.back()" class="text-white font-bold hover:underline">← Back</button>
    <form method="POST" action="">
        @csrf
        <button type="submit" class="bg-white text-blue-600 font-semibold px-4 py-1 rounded hover:bg-blue-100 shadow-sm">Logout</button>
    </form>
</nav>

<h2 class="text-2xl font-bold text-center mb-6">{{ $dpmg_name }} DPMG Office Daily Report</h2>

<form action="{{ route('dpmg.Dailyreport', ['id' => $dpmgID, 'userPrevilege' => $userPrevilege]) }}" method="GET"
      class="print:hidden grid grid-cols-1 md:grid-cols-3 gap-4 bg-white p-6 rounded-lg shadow-md max-w-6xl mx-auto mb-6">

    <div>
        <label for="start_month" class="block text-sm font-medium text-gray-700 mb-1">From:</label>
        <select name="start_month" id="start_month" required class="w-full border border-gray-300 rounded px-3 py-2">
            @foreach($months as $month)
                <option value="{{ $month }}" {{ request('start_month') == $month ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="end_month" class="block text-sm font-medium text-gray-700 mb-1">To:</label>
        <select name="end_month" id="end_month" required class="w-full border border-gray-300 rounded px-3 py-2">
            @foreach($months as $month)
                <option value="{{ $month }}" {{ request('end_month') == $month ? 'selected' : '' }}>
                    {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="ds_office" class="block text-sm font-medium text-gray-700 mb-1">DS Office:</label>
        <select name="ds_office" id="ds_office" class="w-full border border-gray-300 rounded px-3 py-2">
            <option value="">-- Select --</option>
            @foreach($dsOffices as $ds)
                <option value="{{ $ds->divsuprtnd_id }}" {{ request('ds_office') == $ds->divsuprtnd_id ? 'selected' : '' }}>
                    {{ $ds->divsuprtnd_name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="control_office" class="block text-sm font-medium text-gray-700 mb-1">Control Office:</label>
        <select name="control_office" id="control_office" class="w-full border border-gray-300 rounded px-3 py-2">
            <option value="">-- Select --</option>
            @foreach($controlOffices as $co)
                <option value="{{ $co->location_id }}" {{ request('control_office') == $co->location_id ? 'selected' : '' }}>
                    {{ $co->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label for="spo_office" class="block text-sm font-medium text-gray-700 mb-1">Sub Post Office:</label>
        <select name="spo_office" id="spo_office" class="w-full border border-gray-300 rounded px-3 py-2">
            <option value="">-- Select --</option>
            @foreach($spoList as $spo)
                <option value="{{ $spo->location_id }}" {{ request('spo_office') == $spo->location_id ? 'selected' : '' }}>
                    {{ $spo->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="flex gap-2 items-end">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Filter</button>
        <button type="button" onclick="printReport()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Print</button>
    </div>
</form>

@if(request('start_month') && request('end_month'))
    <h3 class="bg-blue-100 text-blue-700 font-semibold text-center py-3 rounded max-w-6xl mx-auto mb-6">
        Selected Date Range: {{ \Carbon\Carbon::parse(request('start_month'))->format('Y-F') }} to {{ \Carbon\Carbon::parse(request('end_month'))->format('Y-F') }}
    </h3>
@endif

@if(isset($entries) && $entries->count() > 0)
    <div class="overflow-x-auto max-w-6xl mx-auto">
        <table class="min-w-full bg-white border border-gray-300 rounded shadow-sm text-center">
            <thead class="bg-blue-600 text-white">
                <tr>
                    <th class="p-3 border">Location Name</th>
                    <th class="p-3 border">Created Date</th>
                    <th class="p-3 border">Data Collection Date</th>
                    <th class="p-3 border print:hidden">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($entries as $entry)
                    @php
                        $locationName = $spoList->firstWhere('location_id', $entry->location_id)->name ?? 'Not Found';
                    @endphp
                    <tr class="hover:bg-gray-50">
                        <td class="p-3 border">{{ $locationName }}</td>
                        <td class="p-3 border">{{ $entry->created_at->format('Y-m-d') }}</td>
                        <td class="p-3 border">{{ $reportDate->Date ?? '-' }}</td>
                        <td class="p-3 border print:hidden">
                            <a href="{{ route('entry.details', [$entry->data_Entry_id.'?userPrevilege='.$userPrevilege]) }}" class="text-blue-600 hover:underline">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@else
    <p class="text-center text-red-600 font-semibold mt-6">No data found for the selected filters.</p>
@endif

<script>
    function printReport() {
        window.print();
    }

    document.getElementById('ds_office')?.addEventListener('change', function () {
        const dsID = this.value;
        const controlOfficeSelect = document.getElementById('control_office');
        const spoSelect = document.getElementById('spo_office');
        controlOfficeSelect.innerHTML = '<option value="">Loading...</option>';
        spoSelect.innerHTML = '<option value="">-- Select --</option>';

        fetch(`/get-control-offices/${dsID}`)
            .then(res => res.json())
            .then(data => {
                controlOfficeSelect.innerHTML = '<option value="">-- Select --</option>';
                data.forEach(item => {
                    controlOfficeSelect.innerHTML += `<option value="${item.location_id}">${item.name}</option>`;
                });
            });
    });

    document.getElementById('control_office')?.addEventListener('change', function () {
        const controlID = this.value;
        const spoSelect = document.getElementById('spo_office');
        spoSelect.innerHTML = '<option value="">Loading...</option>';

        fetch(`/get-sub-post-offices/${controlID}`)
            .then(res => res.json())
            .then(data => {
                spoSelect.innerHTML = '<option value="">-- Select --</option>';
                data.forEach(item => {
                    spoSelect.innerHTML += `<option value="${item.location_id}">${item.name}</option>`;
                });
            });
    });
</script>
</body>
</html>
