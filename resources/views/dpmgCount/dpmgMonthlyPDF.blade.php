<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>DPMG Monthly Report</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 14px; margin: 20px; }
        h2, h3 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin: 20px 0; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #007bff; color: white; }
        .section { margin-top: 30px; }
    </style>
</head>
<body>

    <h2>DPMG Monthly Report</h2>

    <h3>Date Range: 
        {{ \Carbon\Carbon::parse($startMonth)->format('Y-F') }} 
        to 
        {{ \Carbon\Carbon::parse($endMonth)->format('Y-F') }}
    </h3>


    <div class="section">
        <h3>Detailed Entries</h3>
        <table>
            <thead>
                <tr>
                    <th>Entry ID</th>
                    <th>Location Name</th>
                    <th>Status</th>
                    <th>Created Date</th>
                </tr>
            </thead>
            <tbody>
                @foreach($entries as $entry)
                    <tr>
                        <td>{{ $entry->data_Entry_id }}</td>
                        <td>{{ $spoMap[$entry->location_id] ?? 'Unknown' }}</td>
                        <td>{{ $entry->status }}</td>
                        <td>{{ \Carbon\Carbon::parse($entry['created_at'])->format('Y-m-d') }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</body>
</html>
