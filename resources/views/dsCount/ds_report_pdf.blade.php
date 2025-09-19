<!DOCTYPE html>
<html>
<head>
    <title>DS Report PDF</title>
    <style>
        body { font-family: Arial, sans-serif; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid black; padding: 10px; text-align: center; }
        th { background: #007bff; color: white; }
        h2 { text-align: center; }
    </style>
</head>
<body>

    <h2>DS Office Daily Report</h2>
    <p><strong>Report Date:</strong> {{ \Carbon\Carbon::parse($startDate)->format('Y-m-d') }} to {{ \Carbon\Carbon::parse($endDate)->format('Y-m-d') }}</p>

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
                <?php
                $key = array_search($entry->location_id, array_column($spo, 'id'));        
                $spoName = ($key !== false) ? $spo[$key]['name'] : 'Not Found';
                ?>
                <td>{{ $entry->location_id }}</td>
                <td>{{ $spoName }}</td>
                <td>{{ $entry->created_at->format('Y-m-d') }}</td>
                <td>{{ $reportDate->Date }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

</body>
</html>
