<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Island-Wide Report</title>
    <style>
        /* General Styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            text-align: center;
        }

        h3 {
            color: #333;
        }

        /* Form Styling */
        form {
            background: #fff;
            padding: 15px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
            display: inline-block;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            margin-right: 5px;
        }

        input[type="date"] {
            padding: 8px;
            margin: 0 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            display: inline-block;
            background: #007bff;
            color: #fff;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            cursor: pointer;
            transition: background 0.3s ease, transform 0.2s ease;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
            font-weight: bold;
            font-size: 13px;
        }

        button:hover {
            background: #0056b3;
            transform: scale(1.05);
        }

        /* Table Styling */
        table {
            width: 80%;
            margin: 20px auto;
            border-collapse: collapse;
            background: #fff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        th {
            background: #007bff;
            color: #fff;
            text-align: center;
        }

        tr:hover {
            background: #f1f1f1;
        }

        /* Responsive Design */
        @media (max-width: 600px) {
            table {
                width: 100%;
            }

            form {
                display: flex;
                flex-direction: column;
                align-items: center;
            }

            input[type="date"] {
                margin-bottom: 10px;
            }
        }

        /* Navigation Menu */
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

        /* Report & Print Buttons */
        .report-btn {
            display: inline-block;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            padding: 10px 16px;
            font-size: 13px;
            font-weight: bold;
            border-radius: 5px;
            transition: background 0.3s ease, transform 0.2s ease;
            box-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
            
        }

        .report-btn:hover {
            background-color: #218838;
            transform: scale(1.05);
        }

        /* Print Styling */
        @media print {
            body * {
                visibility: hidden;
            }
            #printableArea, #printableArea * {
                visibility: visible;
            }
            #printableArea {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                text-align: center;
            }
            
        }

        #date-range-display {
            color: #007bff;
        }
        h2{
            text-align: center;
           
        }
    </style>
</head>
<body>
    <!-- Navigation Menu -->
    <div class="menu">
        <a href="{{ route('islandWideReport') }}">Home</a>
        <a href="{{ route('islandDailyItems.report') }}">Daily Report</a>
        <a href="{{ route('islandMonthlyItems.report') }}">Monthly Report</a>
    </div>

    <h2>Island-Wide Entry Summary</h2>

    <!-- Date Filter Form -->
    <form method="GET" action="{{ route('islandWideReport') }}">
        <label>Start Date:</label>
        <input type="date" name="start_date" value="{{ $startDate }}">
        
        <label>End Date:</label>
        <input type="date" name="end_date" value="{{ $endDate }}">

        <button type="submit">Filter</button>
        {{-- <a href="{{ route('islandWideReport.pdf', ['start_date' => $startDate, 'end_date' => $endDate]) }}" class="report-btn">
            Reports
        </a> --}}
        <button type="button" class="report-btn" onclick="printReport()">Print</button>
    </form>

    <!-- Printable Area -->
    <div id="printableArea">
        <h3>Island-Wide Entry Summary</h3>
        <!-- Display selected date range -->
        <h3 id="date-range-display">
            Selected Date Range: 
            @if(request('start_date') && request('end_date'))
                {{ \Carbon\Carbon::parse(request('start_date'))->format('Y-F-d') }} 
                to 
                {{ \Carbon\Carbon::parse(request('end_date'))->format('Y-F-d') }}
            @endif
        </h3>

        <!-- Report Table -->
        <table>
            <thead>
                <tr>
                    <th>DS Office</th>
                    <th>Total Entries</th>
                </tr>
            </thead>
            <tbody>
                @foreach($entryCounts as $entry)
                    <tr>
                        <td>{{ $entry['divsuprtnd_name'] }}</td>
                        <td>{{ $entry['total_entries'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Print Script -->
    <script>
        function printReport() {
            window.print();
        }
    </script>

</body>
</html>
