<!DOCTYPE html>
<html>
<head>
    <title>DS Daily Summary Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table { width: 90%; margin: 20px auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #4e73df; color: #fff; }

        /* Navigation menu */
.menu {
            background: #4e73df;
            padding: 10px 0;
            text-align: center;
        }
        .menu a {
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            display: inline-block;
            font-weight: bold;
            transition: background 0.3s;
        }
        .menu a:hover {
            background: #375ac3;
            border-radius: 5px;
        }
        .report-btn {
    display: inline-block;
    background-color: #28a745; /* Green color */
    color: white;
    text-decoration: none;
    padding: 8px 16px;
    font-size: 13px;
    font-weight: bold;
    border-radius: 5px;
    transition: background 0.3s ease, transform 0.2s ease;
    box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
    margin-top:3px;
}

.report-btn:hover {
    background-color: #218838; /* Darker green on hover */
    transform: scale(1.05);
}

form {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    background: #f8f9fc;
    padding: 15px;
    border-radius: 8px;
    width: fit-content;
    margin: 20px auto;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

form label {
    font-size: 16px;
    font-weight: bold;
    color: #333;
}

form input[type="date"] {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
}

form input[type="submit"] {
    background: #4e73df;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.3s ease;
}

form input[type="submit"]:hover {
    background: #375ac3;
}

        /* Date range display */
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

        .filter-button {
    background-color: #007bff;
    color: white;
    padding: 10px 20px;
    font-size: 18px;
    font-weight: bold;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    transition: background 0.3s ease, transform 0.2s;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    height:70%;
}

.filter-button:hover {
    background-color: #0056b3;
    transform: scale(1.05);
}
@media print {
    .menu, form, .report-btn,.filter-button,.action {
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
    

    <h2 style="text-align: center;">{{$dsOfficeName}} DS Office Daily Summary Report</h2>

    <form action="{{ route('dssummary.page') }}" method="GET">
        <label for="start_month">Start Month:</label>
        <select name="start_month" id="start_month" required>
            @foreach($months as $month)
                @php
                    // Format the month in Year-Month format (e.g., 2025-02)
                    $formattedMonth = \Carbon\Carbon::parse($month)->format('Y-F');
                @endphp
                <option value="{{ $formattedMonth }}" {{ request('start_month') == $formattedMonth ? 'selected' : '' }}>{{ $formattedMonth }}</option>
            @endforeach
        </select>
    
        <label for="end_month">End Month:</label>
        <select name="end_month" id="end_month" required>
            @foreach($months as $month)
                @php
                    // Format the month in Year-Month format (e.g., 2025-02)
                    $formattedMonth = \Carbon\Carbon::parse($month)->format('Y-F');
                @endphp
                <option value="{{ $formattedMonth }}" {{ request('end_month') == $formattedMonth ? 'selected' : '' }}>{{ $formattedMonth }}</option>
            @endforeach
        </select>
        
        <button type="submit">Filter</button>

        {{-- <div style="text-align: center;">
            <a href="{{ route('ds.report.summary', ['start_date' => request('start_date', now()->startOfMonth()->toDateString()), 'end_date' => request('end_date', now()->toDateString()), 'generate_pdf' => 1]) }}" 
               class="report-btn">Report</a>
        </div> --}}

        
            <button onclick="printReport()" class="report-btn">Print</button>
        
    </form>

    <!-- Display selected date range -->
    <h3 id="date-range-display">
        @if(request('start_month') && request('end_month'))
            Selected Date Range: 
            {{ \Carbon\Carbon::parse(request('start_month'))->format('Y-F') }} 
            to 
            {{ \Carbon\Carbon::parse(request('end_month'))->format('Y-F') }}
        @else
            Today's Date: {{ now()->toDateString() }}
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
            const dateRangeDisplay = document.getElementById('date-range-display');

            // Function to update the date range display
            function updateDateRange() {
                const startMonth = startMonthInput.value;
                const endMonth = endMonthInput.value;

                if (startMonth && endMonth) {
                    dateRangeDisplay.innerHTML = `Selected Date Range: ${startMonth} to ${endaMonth}`;
                } else {
                    dateRangeDisplay.innerHTML = `Today's Date: {{ now()->toDateString() }}`;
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
