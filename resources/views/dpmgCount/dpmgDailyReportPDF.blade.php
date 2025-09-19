<!DOCTYPE html>
<html>
<head>
    <title>DPMG Daily Data Entry Report</title>
    <style>
        table { width: 90%; margin: 20px auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #4e73df; color: #fff; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>DPMG Office Daily Entry Report</h2>
    <p>Report Date: {{ $reportDate->Date ?? 'N/A' }}</p>
    <p>Date Range: {{ $startDate }} to {{ $endDate }}</p>
    
    <table>
        <thead>
            <tr>
                <th>Location ID</th>
                <th>Location Name</th>
                <th>Created Date</th>
                <th>Deadline</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($entries as $entry)
            <tr>
                <td>{{ $entry->location_id }}</td>
                <td>{{ $spo[array_search($entry->location_id, array_column($spo, 'id'))]['name'] ?? 'Not Found' }}</td>
                <td>{{ $entry->created_at->format('Y-m-d') }}</td>
                <td>{{ $reportDate->Date ?? 'N/A' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>