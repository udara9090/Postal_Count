<!DOCTYPE html>
<html>
<head>
    <title>DPMG Daily Data Entry Report</title>
    <style>
        table { width: 90%; margin: 20px auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #4e73df; color: #fff; }
        form { text-align: center; margin-top: 20px; }
        button, input[type="submit"] { padding: 8px 16px; }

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

        form select {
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

        table a {
            display: inline-block;
            background: #28a745; /* Green color */
            color: white;
            text-decoration: none;
            padding: 6px 14px;
            border-radius: 5px;
            font-size: 14px;
            font-weight: bold;
            transition: background 0.3s ease, transform 0.2s;
        }

        table a:hover {
            background: #218838; /* Darker green on hover */
            transform: scale(1.05);
        }

        table a:active {
            transform: scale(0.95);
        }

        h3{
            text-align: center;
            margin-top: 20px;
            color: #007bff;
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
            .menu, form, .report-btn, .filter-button, .action {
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

    <h2 style="text-align: center;">{{$dpmg_name}} DPMG Office Daily Report</h2>

    <form action="{{ route('dpmg.Dailyreport') }}" method="GET">
        <label for="start_month">Start Month:</label>
        <select name="month" id="start_month" required>
            @foreach($months as $month)
                @php
                    $currentMonth = \Carbon\Carbon::now()->format('Y-m');
                    $previousMonth = \Carbon\Carbon::now()->subMonth()->format('Y-m');
                    $optionMonth = \Carbon\Carbon::parse($month)->format('Y-m');
                @endphp
                <option value="{{ $month }}" 
                    {{ (request('month') == $month || (!request('month') && $optionMonth == $previousMonth)) ? 'selected' : '' }} 
                    {{ $optionMonth > $currentMonth ? 'disabled' : '' }}>
                    {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                </option>
            @endforeach
        </select>
        <input type="submit" value="Filter">

        <div class="pdf-button-container">
            <button onclick="printReport()" class="pdf-button">Print</button>
        </div>
    </form>

    <!-- Display selected month -->
    <h3 id="date-range-display">Selected Month: 
        {{ \Carbon\Carbon::parse($selectedMonth)->format('Y-F') }}
    </h3>

    @if(isset($entries) && $entries->count() > 0)
        <table>
            <thead>
                <tr>
                    <th>Location ID</th>
                    <th>Location Name</th>
                    <th>Created Date</th>
                    <th>Deadline</th>
                    <th class="action">Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($entries as $entry)
                    <tr>
                        @php
                            $key = array_search($entry->location_id, array_column($spo, 'id'));        
                            $spoName = ($key !== false) ? $spo[$key]['name'] : 'Not Found';
                        @endphp
                        <td>{{ $entry->location_id }}</td>
                        <td>{{ $spoName }}</td>
                        <td>{{ $entry->created_at->format('Y-m-d') }}</td>
                        <td>{{ $reportDate->Date }}</td>
                        <td class="action">
                            <a href="{{ route('entry.details', $entry->data_Entry_id) }}">View</a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h3>Location Summary</h3>
        <table>
            <thead>
                <tr>
                    <th>Location Name</th>
                    <th>Total Entries</th>
                </tr>
            </thead>
            <tbody>
                @foreach($spo as $location)
                    <tr>
                        <td>{{ $location['name'] }}</td>
                        <td>{{ $locationCounts[$location['id']] ?? 0 }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h3>Item Summary</h3>
        <table>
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
    @else
        <p style="text-align: center;">No data found for the selected date range.</p>
    @endif

    <script>
        function printReport() {
            window.print();
        }
    </script>
</body>
</html>
