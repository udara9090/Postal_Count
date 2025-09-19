<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>DPMG Office Report</title>

    <style>
        /* General container styling */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f7fb;
            margin: 0;
            padding: 0;
        }

        .container {
            width: 80%;
            margin: 20px auto;
            padding: 20px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        h2 {
            font-size: 26px;
            margin-bottom: 20px;
            color: #007bff;
            text-align: center;
        }

        h3 {
            font-size: 1.5rem;
            color: #333;
            margin-top: 20px;
            margin-bottom: 15px;
            text-align: center;
        }

        /* Styling for the date range */
        #date-range-display {
            font-size: 1.2rem;
            color: #555;
            margin-bottom: 20px;
        }

        /* Styling for tables */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        table th, table td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }

        table th {
            background-color: #3498db;
            color: white;
        }

        table td a {
            color: #3498db;
            text-decoration: none;
            font-weight: bold;
        }

        table td a:hover {
            text-decoration: underline;
        }

        

        /* Form styling */
        select {
            padding: 8px;
            margin-right: 10px;
            font-size: 1rem;
            border-radius: 5px;
            border: 1px solid #ddd;
            width: 200px;
        }

        label {
            font-size: 1rem;
            margin-right: 10px;
        }

        /* Styling for responsiveness */
        @media (max-width: 768px) {
            .container {
                width: 90%;
                padding: 10px;
            }

            table th, table td {
                padding: 10px;
            }

            select, button {
                width: 100%;
                margin-bottom: 10px;
            }
        }
        .back-button {
  
  padding: 12px 25px;
  border: none;
  font-size: 16px;
  font-weight: 600;
  cursor: pointer;
  transition: all 0.3s ease;
}

.back-button:hover {
  
  transform: translateY(-2px);
  
}

    </style>
</head>
<body>
    <button type="button" class="back-button" onclick="history.back()">
    <img src="{{ asset('images/previous.png') }}" alt="My Photo" width="40">
    </button>
    <div class="container">
        <h2>Entries Count per Locations</h2>

        <!-- Display the selected start and end months -->
        <h3>Selected Month Range: 
            {{ \Carbon\Carbon::parse($startMonth)->format('F Y') }} to {{ \Carbon\Carbon::parse($endMonth)->format('F Y') }}
        </h3>

        <!-- Display entry counts per location -->
        
        <table border="1">
            <tr>
                <th>Location Name</th>
                <th>Entry Count</th>
                <th>Action</th>
            </tr>
            @foreach($entryCounts as $locationId => $count)
                <tr>
                    <td>{{ $entries->where('location_Id', $locationId)->first()->location->name ?? 'Unknown Location' }}</td>
                    <td>{{ $count->entry_count }}</td>
                    <td>
                        <a href="{{ route('dpmgLocation.entries', ['id' => $locationId, 'start_month' => request('start_month'), 'end_month' => request('end_month')]) }}">
                            View
                        </a>                   
                     </td>
                </tr>
            @endforeach
        </table>

        {{-- <h3>Detailed Entries</h3>
        <table border="1">
            <tr>
                <th>Location Name</th>
                <th>Month</th>
                <th>Entry Details</th>
            </tr>
            @foreach($entries as $entry)
                <tr>
                    <td>{{ $entry->location->name ?? 'Unknown Location' }}</td>
                    <td>{{ \Carbon\Carbon::parse($entry->month)->format('F Y') }}</td>
                    <td><a href="{{ route('po.entry', ['id' => $entry->revenueEntry_id]) }}">View</a></td>
                </tr>
            @endforeach
        </table> --}}
    </div>
</body>
</html>
