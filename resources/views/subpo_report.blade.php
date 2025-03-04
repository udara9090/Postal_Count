<!DOCTYPE html>
<html>
<head>
    <title>SubPO Data Entry Report</title>
    <style>
        table { width: 90%; margin: 20px auto; border-collapse: collapse; }
        th, td { padding: 10px; border: 1px solid #ccc; text-align: center; }
        th { background: #4e73df; color: #fff; }
        form { text-align: center; margin-top: 20px; }
        button, input[type="submit"] { padding: 8px 16px; }

        form {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            box-shadow: 0px 4px 8px rgba(0, 0, 0, 0.1);
            width: fit-content;
            margin: 20px auto;
        }

        label {
            font-size: 16px;
            font-weight: bold;
            color: #333;
        }

        input[type="date"] {
            padding: 8px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            font-size: 14px;
            cursor: pointer;
            background-color: #ffffff;
            transition: border-color 0.3s ease, background-color 0.3s ease;
        }

        input[type="date"]:hover,
        input[type="date"]:focus {
            border-color: #4e73df;
            background-color: #eef3ff;
            outline: none;
        }

        input[type="submit"] {
            padding: 8px 16px;
            background-color: #4e73df;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #224abe;
        }

        a {
            display: inline-block;
            padding: 6px 12px;
            background-color: #4e73df;
            color: white;
            text-decoration: none;
            font-size: 14px;
            font-weight: bold;
            border-radius: 5px;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        a:hover {
            background-color: #224abe;
            transform: scale(1.05);
        }

        a:active {
            background-color: #1a3c9c;
            transform: scale(0.98);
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
            text-align: center;
        }

        h3 {
            color: #333;
            text-align: center;
            margin-top: 20px;
        }
    </style>
</head>
<body>

    <h2 style="text-align: center;">{{$subPOName}} SubPO Details Report</h2>

    <form action="{{ route('subpo.report') }}" method="GET">
        <label for="start_date">Start Date:</label>
        <input type="date" id="start_date" name="start_date" required 
            value="{{ request('start_date', now()->toDateString()) }}">
        &nbsp;&nbsp;
        <label for="end_date">End Date:</label>
        <input type="date" id="end_date" name="end_date" required 
            value="{{ request('end_date', now()->toDateString()) }}">
        &nbsp;&nbsp;
        <input type="submit" value="Filter">
    </form>
    

    <!-- Display selected date range -->
    <h3 id="date-range-display"></h3>

    @if(isset($entries) && $entries->count() > 0)
    <table>
        <thead>
            <tr>
                <th>Entry ID</th>
                <th>Created Date</th>
                <th>DeadLine</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($entries as $entry)
            <tr>
                <td>{{ $entry->data_Entry_id }}</td>
                <td>{{ $entry->created_at->format('Y-m-d') }}</td>
                <td>{{ $reportDate->Date }}</td>
                <td>
                    <!-- The View button links to the details page for this entry -->
                    <a href="{{ route('entrysubpo.details', $entry->data_Entry_id) }}">View</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <p style="text-align: center;">No data found for the selected date range.</p>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const startDateInput = document.getElementById('start_date');
            const endDateInput = document.getElementById('end_date');
            const dateRangeDisplay = document.getElementById('date-range-display');

            // Function to update the date range display
            function updateDateRange() {
                const startDate = startDateInput.value;
                const endDate = endDateInput.value;

                if (startDate && endDate) {
                    dateRangeDisplay.innerHTML = `Selected Date Range: <strong>${startDate}</strong> to <strong>${endDate}</strong>`;
                } else {
                    dateRangeDisplay.innerHTML = `Today's Date: <strong>${new Date().toISOString().split('T')[0]}</strong>`;
                }
            }

            // Set default date range on page load
            updateDateRange();

            // Event listeners to update the date range display dynamically
            startDateInput.addEventListener('input', updateDateRange);
            endDateInput.addEventListener('input', updateDateRange);
        });
    </script>

</body>
</html>
