<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DS Office Annual Report</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans leading-normal tracking-normal p-6">

    <div class="max-w-7xl mx-auto bg-white shadow-lg rounded-lg p-8">
        <h2 class="text-2xl font-bold text-center mb-6">DS Office Annual Report</h2>

        <form method="GET" action="{{ route('dsOfficeAnnualReport.entry') }}" class="print:hidden flex flex-col sm:flex-row justify-center items-center gap-4 mb-6">
    <div>
        <label for="year" class="block text-sm font-medium text-gray-700">Select Year:</label>
        <select name="year" id="year" class="mt-1 block w-40 rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
            @foreach ($years as $year)
                <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>
                    {{ $year }}
                </option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded transition">
        Generate Report
    </button>
    <button type="button" onclick="printReport()" class="bg-green-600 hover:bg-green-700 text-white font-semibold py-2 px-4 rounded transition">
        Print Report
    </button>
</form>


        @if($entries->count())
            <h3 class="text-lg font-semibold text-center mb-4">
                DS Office: {{ $locationName }} {{ $selectedYear ? '— Year: ' . $selectedYear : '' }}
            </h3>

            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border border-gray-300 text-sm text-center">
                    <thead class="bg-gray-200 text-gray-700">
                        <tr>
                            <th class="px-2 py-2 border"></th>
                            <th class="px-2 py-2 border"></th>
                            @foreach (range(1, 12) as $month)
                                <th class="px-2 py-2 border">{{ DateTime::createFromFormat('!m', $month)->format('F') }}</th>
                            @endforeach
                        </tr>
                        <tr class="bg-gray-100">
                            <td class="px-2 py-2 border font-semibold">LIST</td>
                            <td class="px-2 py-2 border font-semibold">Type</td>
                            @foreach (range(1, 12) as $month)
                                <td class="px-2 py-2 border font-semibold">DATA ENTERING</td>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($entries as $entry)
                            <tr class="hover:bg-gray-50">
                                <td class="px-2 py-2 border">{{ $entry->location_name ?? $entry->name }}</td>
                                <td class="px-2 py-2 border">{{ strtolower($entry->class) === 'sub' ? 'SPO' : 'PO' }}</td>
                                @foreach (range(1, 12) as $month)
                                    <td class="px-2 py-2 border">{{ $entryCounts[$entry->location_id][$month] ?? 0 }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-center text-gray-600 mt-4">No post offices found under this DS office.</p>
        @endif
    </div>

    <script>
        function printReport() {
            window.print();
        }
    </script>
    
</body>
</html>
