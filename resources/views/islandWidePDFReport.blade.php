<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Island-Wide Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
        }
        h3 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
    </style>
</head>
<body>
    <h3>Island-Wide Entry Summary</h3>
    <p>Date Range: {{ \Carbon\Carbon::parse($startDate)->format('Y-m-d') }} to {{ \Carbon\Carbon::parse($endDate)->format('Y-m-d') }}</p>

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
</body>
</html>
