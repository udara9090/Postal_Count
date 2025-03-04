<!DOCTYPE html>
<html>
<head>
    <title>CO Data Entry Report</title>
    <style>
        table { width: 90%; margin: 20px auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #4e73df; color: #fff; }
        form { text-align: center; margin-top: 20px; }
        button, input[type="submit"] { padding: 8px 16px; }

        form {
    display: flex;
    justify-content: center;
    align-items: center;
    gap: 15px;
    background: #f8f9fc;
    padding: 15px;
    border-radius: 8px;
    width: fit-content;
    margin: 20px auto;
    box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
}

form label {
    font-size: 16px;
    font-weight: bold;
    color: #333;
}

form input[type="date"] {
    padding: 8px;
    border: 1px solid #ccc;
    border-radius: 4px;
    font-size: 14px;
}

form input[type="submit"] {
    background: #4e73df;
    color: white;
    border: none;
    padding: 8px 16px;
    border-radius: 4px;
    font-size: 14px;
    cursor: pointer;
    transition: background 0.3s ease;
}

form input[type="submit"]:hover {
    background: #375ac3;
}

table a {
    display: inline-block;
    background: #28a745; /* Green color */
    color: white;
    text-decoration: none;
    padding: 6px 14px;
    border-radius: 5px;
    font-size: 14px;
    font-weight: bold;
    transition: background 0.3s ease, transform 0.2s;
}

table a:hover {
    background: #218838; /* Darker green on hover */
    transform: scale(1.05);
}

table a:active {
    transform: scale(0.95);
}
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

        /* Date range display */
        #date-range-display {
            background-color: #e9ecef;
            padding: 10px;
            border-radius: 4px;
            margin: 20px;
            font-size: 1.2rem;
            font-weight: bold;
            color: #007bff;
        }
        h3 {
            color: #333;
            text-align: center;
            margin-top: 20px;
        }


    </style>
</head>
<body>
    <div class="menu">
        <a href="{{ route('co.report') }}">Home</a>
        <a href="{{ route('cosummary.page') }}">Summary Report</a>
    </div>

    <h2 style="text-align: center;">{{$dataEntryLocationName}} Control Office Details Report</h2>

    <form action="{{ route('co.report') }}" method="GET">
    <label for="start_date">Start Date:</label>
    <input type="date" name="start_date" required 
        value="{{ request('start_date', now()->toDateString()) }}">
    &nbsp;&nbsp;
    <label for="end_date">End Date:</label>
    <input type="date" name="end_date" required 
        value="{{ request('end_date', now()->toDateString()) }}">
    &nbsp;&nbsp;
    <input type="submit" value="Filter">
</form>


 <!-- Display selected date range -->
 <h3 id="date-range-display">gfhf</h3>



    @if(isset($entries) && $entries->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Location ID</th>
                <th>Location Name</th>
                <th>Created Date</th>
                <th>DeadLine</th>
                <th>Action</th>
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
                <td>
                    <!-- The View button links to the details page for this entry -->
                    <a href="{{ route('entry.details', $entry->data_Entry_id) }}">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- <h2 style="text-align: center;">Total Summary</h2>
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
    </table> --}}
    
    @else
        <p style="text-align: center;">No data found for the selected date range.</p>
    @endif


    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.querySelector('input[name="start_date"]');
            const endDateInput = document.querySelector('input[name="end_date"]');
            const dateRangeDisplay = document.getElementById('date-range-display');
    
            function updateDateRange() {
                const startDate = startDateInput.value;
                const endDate = endDateInput.value;
    
                if (startDate && endDate) {
                    dateRangeDisplay.innerHTML = `Selected Date Range: <strong>${startDate}</strong> to <strong>${endDate}</strong>`;
                } else {
                    dateRangeDisplay.innerHTML = `Please select a date range`;
                }
            }
    
            // Update when user changes the date
            startDateInput.addEventListener('change', updateDateRange);
            endDateInput.addEventListener('change', updateDateRange);
    
            // Set initial display
            updateDateRange();
        });
    </script>
    
</body>
</html>
