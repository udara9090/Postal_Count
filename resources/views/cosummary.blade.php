<!DOCTYPE html>
<html>
<head>
    <title>CO Summary Report</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        table { width: 90%; margin: 20px auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #4e73df; color: #fff; }
        
        /* Navigation menu */
        .menu {
            background: #4e73df;
            padding: 10px 0;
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
    </style>
</head>
<body>

    <div class="menu">
        <a href="{{ route('co.report') }}">Home</a>
        <a href="{{ route('cosummary.page') }}">Summary Report</a>
    </div>

    <h2 style="text-align: center;">{{$dataEntryLocationName}} Total Summary Report</h2>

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
