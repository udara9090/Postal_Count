<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>DS Monthly Summary</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #4e73df;
            color: white;
            text-transform: uppercase;
        }

        tr:nth-child(even) {
            background: #f2f2f2;
        }

        tr:hover {
            background: #d6e0f5;
            transition: 0.3s;
        }

        .menu {
            background: #4e73df;
            padding: 10px 0;
            text-align: center;
        }

        .menu a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            font-size: 16px;
            font-weight: bold;
            transition: background 0.3s, color 0.3s;
            border-radius: 5px;
            display: inline-block;
        }

        .menu a:hover {
            background: #375ac3;
        }

        form {
            background-color: #ffffff;
            padding: 20px;
            margin: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        form label {
            font-size: 1rem;
            margin-right: 10px;
            color: #555;
        }

        form select {
            padding: 8px;
            font-size: 1rem;
            margin-right: 20px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        form button {
            padding: 8px 20px;
            font-size: 1rem;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
        }

        form button:hover {
            background-color: #0056b3;
        }

        label[for="start_month"] {
            margin-left: 330px;
        }

        #date-range-display {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 4px;
            margin: 20px;
            font-size: 1.2rem;
            font-weight: bold;
            color: #007bff;
            text-align: center;
        }

        /* Additional CSS for disabled months */
        option:disabled {
            background-color: #f2f2f2;
            color: #b0b0b0;
            pointer-events: none;
        }

        @media print {
            .menu, form, .report-button, .filter-button, .action {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="menu">
        <a href="{{ route('ds.report') }}">DS Daily</a>
        <a href="{{ route('dssummary.page') }}">DS Daily Summary</a>
        <a href="{{ route('ds.Monthlyreport') }}">DS Monthly</a>
        <a href="{{ route('ds.Monthlysummarypage') }}">DS Monthly Summary</a>
    </div>

    <h2 style="text-align: center;">{{$dsOfficeName}} DS Office Monthly Summary Report</h2>

    <form method="GET" action="{{ route('ds.Monthlysummarypage') }}">
        <label for="start_month">Start Month:</label>
    <select name="start_month" id="start_month" required>
    @foreach($months as $month)
        @php
            $currentMonth = \Carbon\Carbon::now()->format('Y-m');
            $previousMonth = \Carbon\Carbon::now()->subMonth()->format('Y-m'); // Get previous month
            $optionMonth = \Carbon\Carbon::parse($month)->format('Y-m');
        @endphp
        <option value="{{ $month }}" 
            {{ (request('start_month') == $month || (!request('start_month') && $optionMonth == $previousMonth)) ? 'selected' : '' }} 
            {{ $optionMonth > $currentMonth ? 'disabled' : '' }}>
            {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
        </option>
    @endforeach
    </select>

<label for="end_month">End Month:</label>
<select name="end_month" id="end_month" required>
    @foreach($months as $month)
        @php
            $optionMonth = \Carbon\Carbon::parse($month)->format('Y-m');
        @endphp
        <option value="{{ $month }}" 
            {{ (request('end_month') == $month || (!request('end_month') && $optionMonth == $previousMonth)) ? 'selected' : '' }} 
            {{ $optionMonth > $currentMonth ? 'disabled' : '' }}>
            {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
        </option>
    @endforeach
</select>

        <button type="submit">Filter</button>
        <button onclick="printReport()" class="report-button" style="background-color: #28a745;">Print</button>
    </form>

    <!-- Display selected date range -->
    <h3 id="date-range-display">Selected Date Range: 
        @if(request('start_month') && request('end_month'))
            {{ \Carbon\Carbon::parse(request('start_month'))->format('Y-F') }} 
            to 
            {{ \Carbon\Carbon::parse(request('end_month'))->format('Y-F') }}
        @endif
    </h3>
    
    <table>
        <thead>
            <tr>
                <th>Location ID</th>
                <th>Location Name</th>
                <th>Total Entries</th>
            </tr>
        </thead>
        <tbody>
            @foreach($spo as $location)
                <tr>
                    <td>{{ $location['id'] }}</td>
                    <td>{{ $location['name'] }}</td>
                    <td>{{ $locationCounts[$location['id']] ?? 0 }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startMonthInput = document.getElementById('start_month');
            const endMonthInput = document.getElementById('end_month');
            const monthRangeDisplay = document.getElementById('date-range-display');

            // Disable future months
            const currentMonth = new Date();
            const currentYear = currentMonth.getFullYear();
            const currentMonthIndex = currentMonth.getMonth(); // 0 = January, 1 = February, ...

            const disableFutureMonths = (selectElement) => {
                const options = selectElement.querySelectorAll('option');
                options.forEach(option => {
                    const optionDate = new Date(option.value); // Assuming month is in format 'YYYY-MM'
                    if (optionDate > currentMonth) {
                        option.disabled = true;
                    }
                });
            };

            disableFutureMonths(startMonthInput);
            disableFutureMonths(endMonthInput);

            // Function to update the date range display
            function updateDateRange() {
                const startMonth = startMonthInput.value;
                const endMonth = endMonthInput.value;

                if (startMonth && endMonth) {
                    monthRangeDisplay.innerHTML = `Selected Date Range: ${startMonth} to ${endMonth}`;
                } else {
                    monthRangeDisplay.innerHTML = `Today's Date: {{ now()->toDateString() }}`;
                }
            }

            // Event listeners to update the date range display as the user selects dates
            startMonthInput.addEventListener('input', updateDateRange);
            endMonthInput.addEventListener('input', updateDateRange);

            // Initial update in case there are already selected dates on page load
            updateDateRange();
        });
    </script>

    <script>
        function printReport() {
            // Update the date display dynamically before printing
            const startMonth = document.getElementById("start_month").value;
            const endMonth = document.getElementById("end_month").value;

            if (startMonth && endMonth) {
                const formattedStartMonth = new Date(startMonth).toLocaleDateString("en-US", { year: "numeric", month: "long", day: "numeric" });
                const formattedEndMonth = new Date(endMonth).toLocaleDateString("en-US", { year: "numeric", month: "long", day: "numeric" });

                document.getElementById("date-range-display").innerText = `Selected Date Range: ${formattedStartMonth} to ${formattedEndMonth}`;
            }

            window.print();
        }
    </script>
</body>
</html>
