<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>DS Office Report</title>
    <style>
        /* General Page Styling */
body {
    font-family: 'Poppins', sans-serif;
    margin: 20px;
    background-color: #f4f7fc;
    color: #333;
}

.container {
    max-width: 900px;
    margin: auto;
    background: #ffffff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
}

/* Heading Styles */
h2 {
    text-align: center;
    color: #555;
    font-size: 24px;
    margin-bottom: 20px;
    font-weight: 600;
}

h3 {
    text-align: center;
    font-size: 18px;
    color: #555;
    margin-top: 10px;
    
}

/* Form Styling */
form {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    margin-bottom: 20px;
    padding: 15px;
    background: #e9f2ff;
    border-radius: 6px;
}

label {
    font-weight: bold;
    color: #444;
    flex: 1;
    min-width: 120px;
}

select {
    flex: 2;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 4px;
    background-color: #fff;
    font-size: 14px;
    cursor: pointer;
}

select:focus {
    border-color: #007bff;
    outline: none;
}



/* Table Styling */
table {
    width: 100%;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

th, td {
    padding: 12px;
    text-align: center;
    border-bottom: 1px solid #ddd;
}

th {
    background: linear-gradient(135deg, #007bff, #0056b3);
    color: #fff;
    font-weight: bold;
    text-transform: uppercase;
}

tbody tr:nth-child(even) {
    background-color: #f9fbff;
}

tbody tr:hover {
    background: #e2f0ff;
    transition: background 0.3s ease-in-out;
}

/* Table Link Button */
td a {
    text-decoration: none;
    color: #007bff;
    font-weight: bold;
    padding: 6px 10px;
    border: 1px solid #007bff;
    border-radius: 4px;
    transition: background 0.3s ease-in-out, color 0.3s;
}

td a:hover {
    background: #007bff;
    color: white;
}

/* No Records Message */
p {
    text-align: center;
    color: #888;
    font-size: 16px;
    margin-top: 10px;
}

/* Responsive Design */
@media screen and (max-width: 768px) {
    .container {
        padding: 15px;
    }

    form {
        flex-direction: column;
        align-items: flex-start;
    }

    label {
        min-width: auto;
    }

    table {
        font-size: 14px;
    }

    th, td {
        padding: 10px;
    }

    select {
        width: 100%;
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
        {{-- <h2>Revenue Details Of {{ $locationName }} DS Office</h2> --}}

        {{-- <form method="GET" action="{{ route('dsOffice.entries') }}">
            @csrf
            <label for="start_month">Start Month:</label>
            <select id="start_month" name="start_month" required>
                <option value="">-- Select Start Month --</option>
                @foreach($months as $month)
                    <option value="{{ date('Y-m-01', strtotime($month->month_name)) }}" 
                        {{ request('start_month') == date('Y-m-01', strtotime($month->month_name)) ? 'selected' : '' }}>
                        {{ date('Y F', strtotime($month->month_name)) }}
                    </option>
                @endforeach
            </select>

            <label for="end_month">End Month:</label>
            <select id="end_month" name="end_month" required>
                <option value="">-- Select End Month --</option>
                @foreach($months as $month)
                    <option value="{{ date('Y-m-t', strtotime($month->month_name)) }}" 
                        {{ request('end_month') == date('Y-m-t', strtotime($month->month_name)) ? 'selected' : '' }}>
                        {{ date('Y F', strtotime($month->month_name)) }}
                    </option>
                @endforeach
            </select>

            <button type="submit">Search</button>
        </form> --}}

        <!-- Display selected date range -->
        <h2 id="date-range-display">
            Selected Month Range: 
            @if(request('start_month') && request('end_month'))
                {{ \Carbon\Carbon::parse(request('start_month'))->format('Y F') }} 
                to 
                {{ \Carbon\Carbon::parse(request('end_month'))->format('Y F') }}
            @else
                {{ now()->format('Y F') }}
            @endif
        </h2>

        
            {{-- <h3>Entries Count per Location</h3>
            <table border="1">
                <tr>
                    <th>Location</th>
                    <th>Entry Count</th>
                    <th>Action</th>
                </tr>
                @foreach($entryCounts as $location_id => $count)
                    <tr>
                        <td>{{ $entries->where('location_Id', $location_id)->first()->location->name ?? 'Unknown' }}</td>
                        <td>{{ $count->entry_count }}</td>
                        <td>
                            <a href="{{ route('divDetailed.entry', ['id' => $location_id, 'start_month' => request('start_month'), 'end_month' => request('end_month')]) }}">
                                View
                            </a>
                        </td>
                    </tr>
                @endforeach
            </table> --}}

            <h3>Detailed Entries</h3>
            <table border="1">
                <tr>
                    <th>Location</th>
                    <th>Month</th>
                    <th>Action</th>
                </tr>
                @foreach($entries as $entry)
                    <tr>
                        <td>{{ $entry->location->name ?? 'Unknown' }}</td>
                        <td>{{ \Carbon\Carbon::parse($entry->month)->format('Y F') }}</td>
                        <td><a href="{{ route('po.entry', ['id' => $entry->revenueEntry_id]) }}">View</a></td>
                    </tr>
                @endforeach
            </table>
       
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startMonthInput = document.getElementById('start_month');
            const endMonthInput = document.getElementById('end_month');
            const monthRangeDisplay = document.getElementById('date-range-display');

            // Disable future months
            const currentDate = new Date();
            const currentYearMonth = `${currentDate.getFullYear()}-${String(currentDate.getMonth() + 1).padStart(2, '0')}`; // Format YYYY-MM

            const disableFutureMonths = (selectElement) => {
                const options = selectElement.querySelectorAll('option');
                options.forEach(option => {
                    const optionValue = option.value.slice(0, 7); // Extract YYYY-MM from YYYY-MM-DD
                    if (optionValue > currentYearMonth) {
                        option.disabled = true;
                    }
                });
            };

            disableFutureMonths(startMonthInput);
            disableFutureMonths(endMonthInput);

            // Function to update the date range display
            function updateDateRange() {
                const startMonth = startMonthInput.value;
                const endMonth = endMonthInput.value;

                if (startMonth && endMonth) {
                    monthRangeDisplay.innerHTML = `Selected Date Range: ${startMonth} to ${endMonth}`;
                } else {
                    monthRangeDisplay.innerHTML = `Today's Date: {{ now()->toDateString() }}`;
                }
            }

            // Event listeners to update the date range display as the user selects dates
            startMonthInput.addEventListener('input', updateDateRange);
            endMonthInput.addEventListener('input', updateDateRange);

            // Initial update in case there are already selected dates on page load
            updateDateRange();
        });
    </script>
</body>
</html>
