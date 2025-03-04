<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>DS Monthly Report</title>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* General styles */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
        }

        h2 {
            color: #333;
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
        label[for="start_month"] {
            margin-left: 330px;
        }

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
        h3{
            text-align: center;
        }
        @media print {
        .menu, form, .report-button,.filter-button,.action {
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

    <h2>{{$dsOfficeName}} DS Office Monthly Report</h2>
    <form method="GET" action="{{ route('ds.Monthlyreportdetails') }}">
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

    @if(!empty($results))
        @foreach($results as $dailyDateId => $entries)
            <table>
                <thead>
                    <tr>
                        <th>Entry ID</th>
                        <th>Location Name</th>
                        <th>Created Date</th>
                        <th>Status</th>
                        <th class="action">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($entries as $entry)
                        <tr>
                            <td>{{ $entry['data_Entry_id'] }}</td>
                            <td>{{ $entry['location_name'] }}</td>
                            <td>{{ \Carbon\Carbon::parse($entry['created_at'])->format('Y-m-d') }}</td>
                            <td>{{ $entry['status'] }}</td>
                            <td class="action">
                                <a href="{{ route('entry.details', $entry['data_Entry_id']) }}">View</a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endforeach
    @else
    <p style="text-align: center;color:rgb(236, 29, 29);font-weight:bold">No data found for the selected date range.</p>
    @endif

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
