<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Island-Wide Daily Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 14px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .report-details {
            text-align: center;
            margin-bottom: 20px;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
        }
        .table th, .table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: center;
        }
        .table th {
            background-color: #007bff;
            color: white;
        }
        .table tbody tr:nth-child(even) {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>

    <h2>Island-Wide Daily Item Report</h2>
    <p class="report-details">
        Report Date: {{ \Carbon\Carbon::parse($startDate)->format('F d, Y') }} to {{ \Carbon\Carbon::parse($endDate)->format('F d, Y') }}
    </p>

    <table class="table">
        <thead>
            <tr>
                <th rowspan="2">SPO Location</th>
                @foreach($items->where('itemid', '<', 19) as $item)
                    <th colspan="2">{{ $item->item_name }}</th>
                @endforeach
            </tr>
            <tr>
                @foreach($items->where('itemid', '<', 19) as $item)
                    <th>Accepted</th>
                    <th>Delivered</th>
                @endforeach
            </tr>
        </thead>
        <tbody>
            @foreach($spoItemCounts as $spoId => $spoData)
                <tr>
                    <td><strong>{{ $spoData['location'] }}</strong></td>
                    @foreach($items->where('itemid', '<', 19) as $item)
                        <td>{{ $spoData['accepted'][$item->itemid] ?? 0 }}</td>
                        <td>{{ $spoData['delivered'][$item->itemid] ?? 0 }}</td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
