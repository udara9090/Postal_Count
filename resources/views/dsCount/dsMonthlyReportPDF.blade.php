<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DS Monthly Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }

        h2 {
            text-align: center;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table, th, td {
            border: 1px solid black;
        }

        th, td {
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #007bff;
            color: white;
        }

        .summary {
            margin-top: 20px;
        }

        .summary-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        .summary-table th, .summary-table td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }

        .summary-table th {
            background-color: #28a745;
            color: white;
        }
    </style>
</head>
<body>

    <h2>DS Monthly Report</h2>
    <p><strong>Report Period:</strong> {{ \Carbon\Carbon::parse($startMonth)->format('Y-F') }} to {{ \Carbon\Carbon::parse($endMonth)->format('Y-F') }}</p>

    @foreach($results as $dailyDateId => $entries)
        <table>
            <thead>
                <tr>
                    <th>Entry ID</th>
                    <th>Location</th>
                    <th>Created Date</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($entries as $entry)
                    <tr>
                        <td>{{ $entry['data_Entry_id'] }}</td>
                        <td>{{ $entry['location_name'] }}</td>
                        <td>{{ \Carbon\Carbon::parse($entry['created_at'])->format('Y-m-d') }}</td>
                        <td>{{ $entry['status'] }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endforeach

</body>
</html>
