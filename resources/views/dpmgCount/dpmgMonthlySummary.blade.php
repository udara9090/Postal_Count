<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DPMG Daily Summary</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 p-0">
<nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md print:hidden">
    <button type="button" onclick="history.back()" class="text-white font-bold hover:underline">← Back</button>
    <form method="POST" action="">
        @csrf
        <button type="submit" class="bg-white text-blue-600 font-semibold px-4 py-1 rounded hover:bg-blue-100 shadow-sm">Logout</button>
    </form>
</nav>

<h2 class="text-2xl font-bold text-center mb-6">{{ $dpmg_name }} DPMG Monthly Summary</h2>

<!-- Filter Form -->
<form action="{{ route('dpmg.MonthlyreportSummary', ['id' => $dpmgID]) }}" method="GET"
      class="print:hidden grid grid-cols-1 md:grid-cols-3 gap-4 bg-white p-6 rounded-lg shadow-md max-w-6xl mx-auto mb-6">

    <!-- Month Range -->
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

    <!-- DS Office Dropdown -->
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

    <!-- Control Office Dropdown -->
    <div>
        <label for="control_office" class="block text-sm font-medium text-gray-700 mb-1">Control Office:</label>
        <select name="control_office" id="control_office" class="w-full border border-gray-300 rounded px-3 py-2">
            <option value="">-- Select --</option>
        </select>
    </div>

    <!-- Sub Post Office Dropdown -->
    <div>
        <label for="spo_office" class="block text-sm font-medium text-gray-700 mb-1">Sub Post Office:</label>
        <select name="spo_office" id="spo_office" class="w-full border border-gray-300 rounded px-3 py-2">
            <option value="">-- Select --</option>
        </select>
    </div>

    <!-- Buttons -->
    <div class="flex gap-2 items-end">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Filter</button>
        <button type="button" onclick="window.print()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Print</button>
    </div>
</form>


@if(request('start_month') && request('end_month'))
    <h3 id="date-range-display" class="text-center text-lg font-semibold text-blue-600 mb-6">
        Selected Date Range: {{ \Carbon\Carbon::parse(request('start_month'))->format('Y-F') }} to {{ \Carbon\Carbon::parse(request('end_month'))->format('Y-F') }}
    </h3>
@endif

<!-- Summary Table -->
<!-- Summary Table -->
@if(!empty($spo))
<div class="overflow-x-auto max-w-6xl mx-auto mb-10">
    <table class="min-w-full bg-white border border-gray-300 rounded shadow-sm">
        <thead class="bg-blue-600 text-white">
            <tr>
                
                <th class="p-3 border">Location Name</th>
                <th class="p-3 border">Total Entries</th>
            </tr>
        </thead>
        <tbody>
            @foreach($spo as $location)
                <tr class="hover:bg-gray-50">
                    
                    <td class="p-3 border">{{ $location->name }}</td>
                    <td class="p-3 border text-center">{{ $locationCounts[$location->location_id] ?? 0 }}</td>

                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@else
    <p class="text-center text-red-600 font-semibold mt-6">No data found for selected criteria.</p>
@endif


<!-- JS for Dependent Dropdowns -->
<script>
    document.getElementById('ds_office').addEventListener('change', function () {
        const dsId = this.value;
        const controlDropdown = document.getElementById('control_office');
        const spoDropdown = document.getElementById('spo_office');

        controlDropdown.innerHTML = '<option value="">Loading...</option>';
        spoDropdown.innerHTML = '<option value="">-- Select --</option>';

        if (dsId) {
            fetch(`/get-control-offices/${dsId}`)
                .then(res => res.json())
                .then(data => {
                    controlDropdown.innerHTML = '<option value="">-- Select --</option>';
                    data.forEach(office => {
                        const option = document.createElement('option');
                        option.value = office.location_id;
                        option.text = office.name;
                        controlDropdown.add(option);
                    });
                });
        }
    });

    document.getElementById('control_office').addEventListener('change', function () {
        const controlId = this.value;
        const spoDropdown = document.getElementById('spo_office');

        spoDropdown.innerHTML = '<option value="">Loading...</option>';

        if (controlId) {
            fetch(`/get-spo/${controlId}`)
                .then(res => res.json())
                .then(data => {
                    spoDropdown.innerHTML = '<option value="">-- Select --</option>';
                    data.forEach(spo => {
                        const option = document.createElement('option');
                        option.value = spo.location_id;
                        option.text = spo.name;
                        spoDropdown.add(option);
                    });
                });
        }
    });
</script>
</body>
</html>
