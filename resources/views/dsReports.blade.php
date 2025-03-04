<!DOCTYPE html>
<html>
<head>
    <title>DS Daily Data Entry Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 0;
        }
        table { width: 90%; margin: 20px auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #007bff; color: #fff; }
        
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
        
       /* Form container */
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
        label[for="start_month"] {
            margin-left: 330px;
        }

        form button:hover {
            background-color: #0056b3;
        }

        table a {
            display: inline-block;
            background: #28a745;
            color: white;
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            transition: background 0.3s ease, transform 0.2s;
        }

        table a:hover {
            background: #218838;
            transform: scale(1.05);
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
        h3 {
            color: #333;
            text-align: center;
            margin-top: 20px;
        }
        .pdf-button-container {
    display: flex;
    justify-content: center;
    margin-top: 1px;
    }

.pdf-button {
    display: inline-block;
    background-color: #28a745;
    color: white;
    text-decoration: none;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: bold;
    transition: background 0.3s ease, transform 0.2s;
    box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
    text-align: center;
}

.pdf-button:hover {
    background-color: #218838;
    transform: scale(1.05);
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
    .menu, form, .print-button,.pdf-button,.filter-button,.action {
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

    <h2 style="text-align: center;">{{$dsOfficeName}} DS Office Daily Report</h2>

    <form action="{{ route('ds.report') }}" method="GET">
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
        <button onclick="printReport()" class="report-button" style="background-color: #28a745;" >Print</button>
    </form>
    

    
    <!-- Display selected date range -->
    <h3 id="date-range-display">Selected Date Range: 
        @if(request('start_month') && request('end_month'))
            {{ \Carbon\Carbon::parse(request('start_month'))->format('Y-F') }} 
            to 
            {{ \Carbon\Carbon::parse(request('end_month'))->format('Y-F') }}
        @endif
    </h3>
    </h3>

    @if(isset($entries) && $entries->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Location ID</th>
                <th>Location Name</th>
                <th>Created Date</th>
                <th>Deadline</th>
                @if (!isset($generate_report))
                    <th class="action">Action</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @foreach ($entries as $entry)
            <tr>
                <?php
                $key = array_search($entry->location_id, array_column($spo, 'id'));        
                $spoName = ($key !== false) ? $spo[$key]['name'] : 'Not Found';
                ?>
                <td>{{ $entry->location_id }}</td>
                <td>{{ $spoName }}</td>
                <td>{{ $entry->created_at->format('Y-m-d') }}</td>
                <td>{{ $reportDate->Date }}</td>
                @if (!isset($generate_report))
                <td class="action">
                    <a  href="{{ route('entry.details', $entry->data_Entry_id) }}">View</a>
                </td>
                @endif
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p style="text-align: center;color:rgb(236, 29, 29);font-weight:bold">No data found for the selected date range.</p>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const dateRangeDisplay = document.getElementById('date-range-display');

            // Function to update the date range display
            function updateDateRange() {
                const startDate = startDateInput.value;
                const endDate = endDateInput.value;

                if (startDate && endDate) {
                    dateRangeDisplay.innerHTML = `Selected Date Range: ${startDate} to ${endDate}`;
                } else {
                    dateRangeDisplay.innerHTML = `Today's Date: {{ now()->toDateString() }}`;
                }
            }

            // Event listeners to update the date range display as the user selects dates
            startDateInput.addEventListener('input', updateDateRange);
            endDateInput.addEventListener('input', updateDateRange);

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
