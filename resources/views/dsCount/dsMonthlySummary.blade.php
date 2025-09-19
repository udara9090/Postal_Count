<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DS Monthly Summary</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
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
    <h2 class="text-2xl font-bold text-center text-gray-800 my-6">
        {{ $dsOfficeName }} DS Office Monthly Summary Report
    </h2>

    <form method="GET" action="{{ route('ds.Monthlysummarypage',['id'=>$dsID]) }}"
        class="bg-white shadow-md rounded-lg px-6 py-4 w-11/12 md:w-4/5 lg:w-2/3 mx-auto flex flex-wrap justify-center gap-4 items-center print:hidden">

        <div class="flex flex-col items-start">
            <label for="start_month" class="text-gray-700 font-semibold">Start Month:</label>
            <select name="start_month" id="start_month" required
                class="mt-1 px-4 py-2 border border-gray-300 rounded-md text-gray-700">
                @foreach($months as $month)
                    @php
                        $currentMonth = \Carbon\Carbon::now()->format('Y-m');
                        $previousMonth = \Carbon\Carbon::now()->subMonth()->format('Y-m');
                        $optionMonth = \Carbon\Carbon::parse($month)->format('Y-m');
                    @endphp
                    <option value="{{ $month }}"
                        {{ (request('start_month') == $month || (!request('start_month') && $optionMonth == $previousMonth)) ? 'selected' : '' }}
                        {{ $optionMonth > $currentMonth ? 'disabled' : '' }}>
                        {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex flex-col items-start">
            <label for="end_month" class="text-gray-700 font-semibold">End Month:</label>
            <select name="end_month" id="end_month" required
                class="mt-1 px-4 py-2 border border-gray-300 rounded-md text-gray-700">
                @foreach($months as $month)
                    @php $optionMonth = \Carbon\Carbon::parse($month)->format('Y-m'); @endphp
                    <option value="{{ $month }}"
                        {{ (request('end_month') == $month || (!request('end_month') && $optionMonth == $previousMonth)) ? 'selected' : '' }}
                        {{ $optionMonth > $currentMonth ? 'disabled' : '' }}>
                        {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="flex gap-3 mt-6">
            <button type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-md font-semibold">
                Filter
            </button>
            <button type="button" onclick="printReport()"
                class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md font-semibold report-button">
                Print
            </button>
        </div>
    </form>

    <div id="date-range-display"
        class="bg-blue-100 text-blue-800 font-semibold py-3 text-center rounded-md w-11/12 md:w-4/5 lg:w-2/3 mx-auto mt-6 text-lg">
        Selected Date Range:
        @if(request('start_month') && request('end_month'))
            {{ \Carbon\Carbon::parse(request('start_month'))->format('F Y') }}
            to
            {{ \Carbon\Carbon::parse(request('end_month'))->format('F Y') }}
        @endif
    </div>

    <div class="overflow-x-auto w-11/12 md:w-4/5 lg:w-2/3 mx-auto mt-8">
        <table class="min-w-full bg-white border border-gray-300 rounded-md shadow">
            <thead>
                <tr class="bg-blue-600 text-white uppercase text-sm">
                    <th class="py-3 px-4 border-b">Location Name</th>
                    <th class="py-3 px-4 border-b">Total Entries</th>
                </tr>
            </thead>
            <tbody>
                @foreach($spo as $location)
                    <tr class="text-center text-gray-800 hover:bg-gray-100">
                        <td class="py-3 px-4 border-b">{{ $location->name }}</td>
                        <td class="py-3 px-4 border-b">{{ $locationCounts[$location->location_id] ?? 0 }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const startMonthInput = document.getElementById('start_month');
            const endMonthInput = document.getElementById('end_month');
            const monthRangeDisplay = document.getElementById('date-range-display');

            const currentMonth = new Date();

            const disableFutureMonths = (selectElement) => {
                const options = selectElement.querySelectorAll('option');
                options.forEach(option => {
                    const optionDate = new Date(option.value);
                    if (optionDate > currentMonth) {
                        option.disabled = true;
                    }
                });
            };

            disableFutureMonths(startMonthInput);
            disableFutureMonths(endMonthInput);

            function updateDateRange() {
                const startMonth = startMonthInput.value;
                const endMonth = endMonthInput.value;

                if (startMonth && endMonth) {
                    monthRangeDisplay.innerHTML = `Selected Date Range: ${startMonth} to ${endMonth}`;
                }
            }

            startMonthInput.addEventListener('input', updateDateRange);
            endMonthInput.addEventListener('input', updateDateRange);

            updateDateRange();
        });

        function printReport() {
            const startMonth = document.getElementById("start_month").value;
            const endMonth = document.getElementById("end_month").value;

            if (startMonth && endMonth) {
                const formattedStart = new Date(startMonth).toLocaleDateString("en-US", {
                    year: "numeric", month: "long"
                });
                const formattedEnd = new Date(endMonth).toLocaleDateString("en-US", {
                    year: "numeric", month: "long"
                });

                document.getElementById("date-range-display").innerText =
                    `Selected Date Range: ${formattedStart} to ${formattedEnd}`;
            }

            window.print();
        }
    </script>

    <style>
        @media print {
            .report-button,
            form {
                display: none;
            }
        }
    </style>

</body>
</html>
