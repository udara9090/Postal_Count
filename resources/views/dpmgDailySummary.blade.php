<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>DPMG Daily Summary</title>
    <style>
            body {
        font-family: Arial, sans-serif;
        background-color: #f8f9fa;
        margin: 0;
        
    }

    h2{
        text-align: center;
        color: #333;
        margin-top: 20px;
    }
    h3{
        text-align: center;
        color: #007bff;
        margin-top: 20px; 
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
            padding: 10px;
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
    font-size: 15px;
    cursor: pointer;
    transition: background 0.3s ease;
    font-weight: bold;
}

form input[type="submit"]:hover {
    background: #375ac3;
    transform: scale(1.05);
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

@media print {
    .menu, form, .report-btn,.filter-button,.action {
              display: none;
          }
        }

        </style>
</head>
<body>
    <div class="menu">
        <a href="{{ route('dpmg.Dailyreport') }}"> Daily Report</a>
        <a href="{{ route('dpmg.DailySummaryreport') }}"> Daily Summary Report</a>
        <a href="{{ route('dpmg.Monthlyreport') }}">Monthly Report </a>
        <a href="{{ route('dpmg.MonthlyreportSummary') }}">Monthly Summary Report</a>
    </div>
    <h2 style="text-align: center;">{{$dpmg_name}} DPMG Daily Summary</h2>

    <form action="{{ route('dpmg.DailySummaryreport') }}" method="GET">
        <label for="start_date">Start Date:</label>
        <input type="date" id="start_date" name="start_date" required value="{{ request('start_date', now()->toDateString()) }}">
        &nbsp;&nbsp;
        <label for="end_date">End Date:</label>
        <input type="date" id="end_date" name="end_date" required value="{{ request('end_date', now()->toDateString()) }}">
        &nbsp;&nbsp;
        <input type="submit" value="Filter">

        {{-- <div class="pdf-button-container">
            <a href="{{ route('dpmg.dailysummarypdf', ['start_date' => request('start_date', now()->toDateString()), 'end_date' => request('end_date', now()->toDateString())]) }}" 
               class="pdf-button">Report</a>
        </div> --}}
        <div class="pdf-button-container">
            <button onclick="printReport()" class="pdf-button">Print</button>
        </div>
    
    </form>
    
    <!-- Display selected date range -->
    <h3 id="date-range-display">Selected Date Range: 
        @if(request('start_date') && request('end_date'))
            {{ \Carbon\Carbon::parse(request('start_date'))->format('Y-F') }} 
            to 
            {{ \Carbon\Carbon::parse(request('end_date'))->format('Y-F') }}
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
    
    

    <h3 >Item Summary</h3>

   

<table border="1">
    <thead>
        <tr>
            <th>Item Name</th>
            <th>Accepted Count</th>
            <th>Delivered Count</th>
        </tr>
    </thead>
    <tbody>
        @foreach($items as $item)
            <tr>
                <td>{{ $item['item_name'] }}</td>
                <td>{{ $item['accepted'] }}</td>
                <td>{{ $item['delivered'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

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
        const startDate = document.getElementById("start_date").value;
        const endDate = document.getElementById("end_date").value;

        if (startDate && endDate) {
            const formattedStartDate = new Date(startDate).toLocaleDateString("en-US", { year: "numeric", month: "long", day: "numeric" });
            const formattedEndDate = new Date(endDate).toLocaleDateString("en-US", { year: "numeric", month: "long", day: "numeric" });

            document.getElementById("date-range-display").innerText = `Selected Date Range: ${formattedStartDate} to ${formattedEndDate}`;
        }

        window.print();
    }
</script>

</body>
</html>