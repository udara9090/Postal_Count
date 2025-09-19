<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>DPMG Daily Summary Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 20px;
        }
        h2, h3 {
            text-align: center;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        th, td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        th {
            background-color: #4e73df;
        }
    </style>
</head>
<body>
    <h2>DPMG Daily Summary Report</h2>
    <h3>Date Range: {{ $startDate }} to {{ $endDate }}</h3>
    
    <h3>Location Summary</h3>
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
</body>
</html>