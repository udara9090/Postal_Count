<!DOCTYPE html>
<html>
<head>
    <title>DS Daily Summary Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
            margin: 20px;
        }
        .report-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        .date-range {
            text-align: center;
            font-size: 14px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            padding: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        th {
            background: #4e73df;
            color: #fff;
        }
    </style>
</head>
<body>

    <div class="report-title">DS Daily Summary Report</div>
    <div class="date-range">
        <strong>Date Range:</strong> {{ \Carbon\Carbon::parse($startDate)->format('Y-m-d') }} to {{ \Carbon\Carbon::parse($endDate)->format('Y-m-d') }}
    </div>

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

</body>
</html>
