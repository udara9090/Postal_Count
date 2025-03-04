<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>DPMG Monthly Report</title>
    
    <style>
        /* General styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        h3 {
            color: #007bff;
            text-align: center;
            margin-top: 20px;   
            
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

        form button:hover {
            background-color: #0056b3;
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
        }

        /* Table styles */
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        table th, table td {
            padding: 10px;
            text-align: left;
            border: 1px solid #ddd;
        }

        table th {
            background-color: #007bff;
            color: white;
        }

        table td {
            background-color: #f9f9f9;
        }

        table tr:nth-child(even) td {
            background-color: #f1f1f1;
        }

        table a {
            color: #007bff;
            text-decoration: none;
        }

        table a:hover {
            text-decoration: underline;
        }

        /* No data message */
        .no-data {
            color: #f44336;
            font-size: 1.2rem;
            margin: 20px;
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
        font-size: 16px;
        font-weight: bold;
        margin: 0 10px;
        display: inline-block;
        transition: background 0.3s, color 0.3s;
        border-radius: 5px;
    }

    .menu a:hover {
        background: #375ac3;
    }

    label[for="start_month"] {
            margin-left: 320px;
        }

        @media print {
        .menu, form, .report-button,.filter-button,.action {
              display: none;
          }
        }
        h2{
            text-align: center;
            margin-top: 20px;
            color: #050505;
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

    <h2 >{{$dpmg_name}} DPMG Monthly Report</h2>
    <form method="GET" action="{{ route('dpmg.Monthlyreportdetails') }}">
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
        {{-- <a href="{{ route('dpmg.monthlyReportPDF', ['start_month' => request('start_month'), 'end_month' => request('end_month')]) }}" 
            target="_blank" 
            style="background-color: #28a745; color: white; padding: 5px; width:5%; text-align:center; border: none; border-radius: 5px; cursor: pointer; text-decoration: none; display: inline-block;">
             Reports
         </a> --}}
         <button onclick="printReport()" class="report-button" style="background-color: #28a745;" >Print</button>

         

    </form>
    {{-- <form method="GET" action="{{ route('dpmg.monthlyReportPDF') }}" target="_blank">
        <input type="hidden" name="start_month" value="{{ request('start_month') }}">
        <input type="hidden" name="end_month" value="{{ request('end_month') }}">
        <button type="submit" name="generate_pdf" value="1" style="background-color: #28a745; color: white; padding: 10px; border: none; border-radius: 5px; cursor: pointer;">
            Generate PDF
        </button>
    </form> --}}
    
    <!-- Display selected date range -->
    <h3 id="date-range-display">Selected Date Range: 
        @if(request('start_month') && request('end_month'))
            {{ \Carbon\Carbon::parse(request('start_month'))->format('Y-F') }} 
            to 
            {{ \Carbon\Carbon::parse(request('end_month'))->format('Y-F') }}
        @endif
    </h3>
    @foreach($results as $dailyDateId => $entries)
    <table>
        <thead>
            <tr>
                <th>Entry ID</th>
                <th>Location Name</th>
                <th>Status</th>
                <th>Created Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach($entries as $entry)
                <tr>
                    <td>{{ $entry['data_Entry_id'] }}</td>
                    <td>{{ $entry['location_name'] }}</td>
                    <td>{{ $entry['status'] }}</td>
                    <td>{{ \Carbon\Carbon::parse($entry['created_at'])->format('Y-m-d') }}</td>
                    <td>
                        <a href="{{ route('entry.details', $entry['data_Entry_id']) }}">View</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endforeach
@if (count($results) == 0)
    <p class="no-data">No data available for the selected date range.</p>
@endif

   

    {{-- <h3>Location Entry Counts</h3>
<table border="1">
    <thead>
        <tr>
            <th>Location Name</th>
            <th>Entry Count</th>
        </tr>
    </thead>
    <tbody>
        @foreach($locationCounts as $locationId => $count)
            <tr>
                <td>{{ $spoMap[$locationId] ?? 'Unknown' }}</td>
                <td>{{ $count }}</td>
            </tr>
        @endforeach
    </tbody>
</table>

<h3>Monthly Item Summary</h3>
<table border="1">
    <thead>
        <tr>
            <th>Item Name</th>
            <th>Accepted Count</th>
            <th>Delivered Count</th>
        </tr>
    </thead>
    <tbody>
        @foreach($itemCounts as $item)
            <tr>
                <td>{{ $item['item_name'] }}</td>
                <td>{{ $item['accepted'] }}</td>
                <td>{{ $item['delivered'] }}</td>
            </tr>
        @endforeach
    </tbody>
</table> --}}


    <script>
        $(document).ready(function() {
            // Update the date range display when the start month or end month is changed
            $('#start_month, #end_month').on('change', function() {
                var startMonth = $('#start_month').val();
                var endMonth = $('#end_month').val();

                // Format the date range text
                var formattedStartMonth = new Date(startMonth).toLocaleString('en-us', { year: 'numeric', month: 'long' });
                var formattedEndMonth = new Date(endMonth).toLocaleString('en-us', { year: 'numeric', month: 'long' });

                // Update the date range display
                if (startMonth && endMonth) {
                    $('#date-range-display').html('Selected Date Range: ' + formattedStartMonth + ' to ' + formattedEndMonth);
                }
            });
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
