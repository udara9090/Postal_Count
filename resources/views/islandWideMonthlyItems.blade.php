<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Island-wide Monthly Item Counts</title>
    <style>
        /* General Styling */
        body {
            font-family: Arial, sans-serif;
            margin: 0px;
            padding: 0px;
            background-color: #f4f4f4;
        }

        h3 {
            text-align: center;
            color: #007bff;
        }

        /* Form Styling */
        form {
            display: flex;
            gap: 16px;
            justify-content: center;
            margin-bottom: 20px;
        }
        input[type="date"] {
          width: 100%;
          padding: 10px;
          border: 1px solid #ccc;
          border-radius: 4px;
          box-sizing: border-box;
          font-size: 14px;
      }


        label {
            font-weight: bold;
        }

        select {
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        button {
            padding: 8px 16px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            background-color: #0056b3;
        }

        /* Table Styling */
        .table-responsive {
            overflow-x: auto;
            margin-top: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            padding: 10px;
            text-align: center;
            border: 1px solid #ddd;
        }

        th {
            background-color: #007bff;
            color: rgb(255, 255, 255);
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        /* Responsive Styling */
        @media (max-width: 768px) {
            form {
                flex-direction: column;
                align-items: center;
            }
        }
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
        @media print {
        .menu, form, .report-button,.filter-button,.action {
              display: none;
          }
        }
        h2{
            text-align: center;
           
        }

    </style>
</head>
<body>
    <div class="menu">
        <a href="{{ route('islandWideReport') }}">Home</a>
        <a href="{{ route('islandDailyItems.report') }}">Daily Report</a>
        <a href="{{ route('islandMonthlyItems.report') }}">Monthly Report</a>
    </div>

    <h2>Island-wide Monthly Item Counts</h2>

    <!-- Date Range Filter Form -->
    <form method="GET" action="{{ route('islandMonthlyItems.report') }}">
        @csrf
        <label for="start_month">Start Month:</label>
        <select name="start_month" id="start_month" required>
            @foreach($months as $month)
                @php
                    $currentMonth = \Carbon\Carbon::now()->format('Y-m');
                    $previousMonth = \Carbon\Carbon::now()->subMonth()->format('Y-m'); // Get previous month
                    $optionMonth = \Carbon\Carbon::parse($month)->format('Y-m');
                @endphp
                <option value="{{ $month }}" 
                    {{ (request('start_month') == $month || (!request('start_month') && $optionMonth == $previousMonth)) ? 'selected' : '' }} 
                    {{ $optionMonth > $currentMonth ? 'disabled' : '' }}>
                    {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                </option>
            @endforeach
            </select>

            <label for="end_month">End Month:</label>
            <select name="end_month" id="end_month" required>
                @foreach($months as $month)
                    @php
                        $optionMonth = \Carbon\Carbon::parse($month)->format('Y-m');
                    @endphp
                    <option value="{{ $month }}" 
                        {{ (request('end_month') == $month || (!request('end_month') && $optionMonth == $previousMonth)) ? 'selected' : '' }} 
                        {{ $optionMonth > $currentMonth ? 'disabled' : '' }}>
                        {{ \Carbon\Carbon::parse($month)->format('Y-F') }}
                    </option>
                @endforeach
            </select>

        <button type="submit">Filter</button>
        <button onclick="printReport()" class="report-button" style="background-color: #28a745;" >Print</button>

    </form>

     <!-- Display selected date range -->
     <h3 id="date-range-display">Selected Date Range: 
        @if(request('start_month') && request('end_month'))
            {{ \Carbon\Carbon::parse(request('start_month'))->format('Y-F') }} 
            to 
            {{ \Carbon\Carbon::parse(request('end_month'))->format('Y-F') }}
        @endif
    </h3>


    <!-- Results Table -->
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th rowspan="2">SPO Location</th>
                    @foreach($items->where('itemid', '>', 18) as $item) {{-- Filter items with itemid > 18 --}}
                        <th colspan="2">{{ $item->item_name }}</th>
                    @endforeach
                </tr>
                <tr>
                    @foreach($items->where('itemid', '>', 18) as $item)
                        <th>Accepted</th>
                        <th>Delivered</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($spoItemCounts as $spoId => $spoData)
                    <tr>
                        <td><strong>{{ $spoData['location'] }}</strong></td>
                        @foreach($items->where('itemid', '>', 18) as $item) {{-- Filter items with itemid > 18 --}}
                            <td>{{ $spoData['accepted'][$item->itemid] ?? 0 }}</td>
                            <td>{{ $spoData['delivered'][$item->itemid] ?? 0 }}</td>
                        @endforeach
                    </tr>
                @endforeach
            </tbody>
            
        </table>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const startMonthSelect = document.getElementById("start_month");
            const endMonthSelect = document.getElementById("end_month");
            const dateRangeDisplay = document.getElementById("date-range-display");
    
            function updateDateRange() {
                const startMonth = startMonthSelect.value;
                const endMonth = endMonthSelect.value;
    
                if (startMonth && endMonth) {
                    const startMonthText = startMonthSelect.options[startMonthSelect.selectedIndex].text;
                    const endMonthText = endMonthSelect.options[endMonthSelect.selectedIndex].text;
                    dateRangeDisplay.innerHTML = `Selected Date Range: ${startMonthText} to ${endMonthText}`;
                }
            }
    
            // Listen for changes in dropdowns
            startMonthSelect.addEventListener("change", updateDateRange);
            endMonthSelect.addEventListener("change", updateDateRange);
        });
    </script>
    <script>
        function printReport() {
            // Update the date display dynamically before printing
            const startMonth = document.getElementById("start_month").value;
            const endMonth = document.getElementById("end_month").value;
    
            if (startMonth && endMonth) {
                const formattedStartMonth = new Date(startMonth).toLocaleDateString("en-US", { year: "numeric", month: "long", day: "numeric" });
                const formattedEndMonth = new Date(endMonth).toLocaleDateString("en-US", { year: "numeric", month: "long", day: "numeric" });
    
                document.getElementById("date-range-display").innerText = `Selected Date Range: ${formattedStartMonth} to ${formattedEndMonth}`;
            }
    
            window.print();
        }
    </script>
    
</body>
</html>
