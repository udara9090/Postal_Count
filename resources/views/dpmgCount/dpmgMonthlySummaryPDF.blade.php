<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPMG Monthly Summary Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }
        h3 {
            text-align: center;
            margin-top: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        table, th, td {
            border: 1px solid black;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        .summary {
            font-size: 14px;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <h3>DPMG Monthly Summary Report</h3>
    <p class="summary">Selected Date Range: 
        {{ \Carbon\Carbon::parse($startMonth)->format('Y-F') }} 
        to 
        {{ \Carbon\Carbon::parse($endMonth)->format('Y-F') }}
    </p>

    <h3>Location Summary</h3>
    <table>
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
    <table>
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
    </table>
</body>
</html>
