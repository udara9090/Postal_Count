<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Island Wide Report</title>
    <style>
        /* General Styles */
        body {
    font-family: 'Poppins', sans-serif;
    margin: 20px;
    background-color: #f4f7fc;
    color: #333;
}

.container {
    max-width: 900px;
    margin: auto;
    background: #fff;
    padding: 20px;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

        h3 {
            text-align: center;
            color: #333;
            font-size: 1.5rem;
            margin-bottom: 20px;
        }
        h2 {
    text-align: center;
    color: #007bff;
    font-size: 24px;
    margin-bottom: 20px;
}

        form {
    display: flex;
    flex-wrap: wrap;
    justify-content: space-between;
    align-items: center;
    gap: 10px;
    margin-bottom: 20px;
}

        label {
    font-weight: bold;
    color: #444;
}

        select {
            flex: 1;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 4px;
    background-color: #fff;
    font-size: 14px;
    cursor: pointer;
        }

        button {
    background: #007bff;
    color: white;
    padding: 10px 15px;
    border: none;
    border-radius: 4px;
    font-size: 16px;
    cursor: pointer;
    transition: background 0.3s ease-in-out;
}

button:hover {
    background: #0056b3;
}

        /* Table Styles */
        table {
            width: 100%;
            border-collapse: collapse;
            background-color: #fff;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }

        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: center;
        }

        th {
            background-color: #007bff;
            color: white;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Message Styles */
        .text-center {
            text-align: center;
            font-size: 1rem;
            color: #888;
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


        /* Responsive Design */
        @media screen and (max-width: 768px) {
            form {
                flex-direction: column;
            }

            select {
                width: 100%;
                margin-bottom: 10px;
            }

            button {
                width: 100%;
                margin-top: 10px;
            }

            
        }

    </style>
</head>
<body>
    <h2>Island Wide Report</h2>
    <div class="container">
        <!-- Form to select start and end month -->
        <form method="GET" action="{{ route('island.report') }}">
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
        </form>

        <!-- Display selected date range -->
        <h3 id="date-range-display">
            Selected Date Range: 
            @if(request('start_month') && request('end_month'))
                {{ \Carbon\Carbon::parse(request('start_month'))->format('Y F') }} 
                to 
                {{ \Carbon\Carbon::parse(request('end_month'))->format('Y F') }}
            @else
                {{ now()->format('Y F') }}
            @endif
        </h3>

        <!-- Report Table -->
        <table class="table table-bordered">
            <thead class="thead-dark">
                <tr>
                    
                    <th>DS Office Name</th>
                    <th>Revenue Entry Count</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @if(count($report) > 0)
                    @foreach ($report as $item)
                        <tr>
                            
                            <td>{{ $item['ds_name'] }}</td>
                            <td>{{ $item['entry_count'] }}</td>
                            <td>
                                <a href="{{ route('divpo.entry', ['id' =>$item, 'start_month' => request('start_month'), 'end_month' => request('end_month')]) }}">
                                View
                            </a>
                            </td>
                        </tr>
                    @endforeach
                @else
                    <tr>
                        <td colspan="3" class="text-center">No report data available.</td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startMonthInput = document.getElementById('start_month');
            const endMonthInput = document.getElementById('end_month');
            const monthRangeDisplay = document.getElementById('date-range-display');
    
            // Get current date in YYYY-MM format
            const currentDate = new Date();
            const currentYearMonth = `${currentDate.getFullYear()}-${String(currentDate.getMonth() + 1).padStart(2, '0')}`;
    
            // Function to disable future months
            function disableFutureMonths(selectElement) {
                const options = selectElement.querySelectorAll('option');
                options.forEach(option => {
                    if (option.value) {
                        const optionYearMonth = option.value.substring(0, 7); // Extract YYYY-MM
                        if (optionYearMonth > currentYearMonth) {
                            option.style.display = "none"; // Hide the option instead of disabling it
                        }
                    }
                });
            }
    
            // Disable future months in both dropdowns
            disableFutureMonths(startMonthInput);
            disableFutureMonths(endMonthInput);
    
            // Function to update the date range display
            function updateDateRange() {
                const startMonth = startMonthInput.value;
                const endMonth = endMonthInput.value;
    
                if (startMonth && endMonth) {
                    monthRangeDisplay.innerHTML = `Selected Date Range: 
                        ${new Date(startMonth).toLocaleString('en-US', { month: 'long', year: 'numeric' })} 
                        to 
                        ${new Date(endMonth).toLocaleString('en-US', { month: 'long', year: 'numeric' })}`;
                } else {
                    monthRangeDisplay.innerHTML = `Today's Date: {{ now()->toDateString() }}`;
                }
            }
    
            // Event listeners to update the date range
            startMonthInput.addEventListener('change', updateDateRange);
            endMonthInput.addEventListener('change', updateDateRange);
    
            // Initial update
            updateDateRange();
        });
    </script>
</body>
</html>
