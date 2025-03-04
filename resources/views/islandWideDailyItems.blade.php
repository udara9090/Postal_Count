<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SPO Item Counts</title>

    <style>
      /* General Styling */
      body {
          font-family: Arial, sans-serif;
      }

      h3 {
          text-align: center;
          color: #4a4a4a;
      }

      /* Menu */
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

      /* Form Styling */
      form {
          margin-bottom: 16px;
          font-family: Arial, sans-serif;
      }
      .row {
          display: flex;
          gap: 16px;
      }
      .col-md-4 {
          flex: 1;
      }
      .form-label {
          display: block;
          margin-bottom: 8px;
          font-weight: bold;
          color: #333;
      }
      input[type="date"] {
          width: 100%;
          padding: 10px;
          border: 1px solid #ccc;
          border-radius: 4px;
          box-sizing: border-box;
          font-size: 14px;
      }

      /* Button Styling */
      .btn {
          padding: 10px 20px;
          border: none;
          border-radius: 4px;
          font-size: 14px;
          cursor: pointer;
          transition: background-color 0.3s ease;
          width:20%;
      }
      .btn-primary {
          background-color: #1d5897;
          color: #fff;
          margin-top:35px;
      }
      .btn-primary:hover {
          background-color: #0056b3;
          transform: scale(1.05);
      }
      .report-btn {
          background-color: #28a745;
          color: white;
          text-decoration: none;
          padding: 8px 10px;
          font-size: 13px;
          font-weight: bold;
          border-radius: 5px;
          margin-left: 10px;
          width:20%;
      }
      .report-btn:hover {
          background-color: #218838;
          transform: scale(1.05);
      }
      

      /* Table Styling */
      .table-responsive {
          overflow-x: auto;
          margin-top: 20px;
      }
      table {
          width: 100%;
          border-collapse: collapse;
          font-family: Arial, sans-serif;
          margin-top: 10px;
      }
      thead {
          background-color: #007bff;
          color: #fff;
          width:50px;
          font-size: 13px;
      }
      th, td {
          padding: 10px;
          text-align: center;
          border: 1px solid #ddd;
          
      }
      tr:nth-child(even) {
          background-color: #f9f9f9;
      }

      /* Hide unnecessary elements when printing */
      @media print {
          .menu, form, .report-btn, .print-btn {
              display: none;
          }
      }
      .itemtype{
        background:#606061;
        
      }
      .itemName{
        width:50px;

      }
      h2{
            text-align: center;
           
        }

    </style>
</head>
<body>

    <div class="container">
        <div class="menu">
            <a href="{{ route('islandWideReport') }}">Home</a>
            <a href="{{ route('islandDailyItems.report') }}">Daily Report</a>
            <a href="{{ route('islandMonthlyItems.report') }}">Monthly Report</a>
        </div>

        <h2 class="mb-4">Island-wide Daily Item Counts</h2>

        
        <!-- Date Range Filter Form -->
<form method="GET" action="{{ route('islandDailyItems.report') }}" class="mb-4">
    @php
        $today = now()->format('Y-m-d'); // Get today's date in YYYY-MM-DD format
        $startDate = request('start_date', $today); // Default to today if not set
        $endDate = request('end_date', $today); // Default to today if not set
    @endphp

    <div class="row g-3">
        <div class="col-md-4">
            <label for="start_date" class="form-label">Start Date:</label>
            <input type="date" class="form-control" name="start_date" id="start_date" value="{{ $startDate }}">
        </div>
        <div class="col-md-4">
            <label for="end_date" class="form-label">End Date:</label>
            <input type="date" class="form-control" name="end_date" id="end_date" value="{{ $endDate }}">
        </div>
        <div class="col-md-4 d-flex align-items-end">
            <button type="submit" class="btn btn-primary">Filter</button>
            <button class="report-btn" onclick="printReport()">Print</button>
        </div>
    </div>
</form>

<!-- Display selected date range -->
<h3 id="date-range-display">
    Selected Date Range: 
    {{ \Carbon\Carbon::parse($startDate)->format('Y-F-d') }} 
    to 
    {{ \Carbon\Carbon::parse($endDate)->format('Y-F-d') }}
</h3>


            <!-- Results Table -->
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th rowspan="2">SPO Location</th>
                            @foreach($items->where('itemid', '<', 19) as $item)
                                <th class="itemName" colspan="2">{{ $item->item_name }}</th>
                            @endforeach
                        </tr>
                        <tr>
                            @foreach($items->where('itemid', '<', 19) as $item)
                                <th class="itemtype">Accepted</th>
                                <th class="itemtype">Delivered</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($spoItemCounts as $spoId => $spoData)
                            <tr>
                                <td><strong>{{ $spoData['location'] }}</strong></td>
                                @foreach($items->where('itemid', '<', 19) as $item)
                                    <td>{{ $spoData['accepted'][$item->itemid] ?? 0 }}</td>
                                    <td>{{ $spoData['delivered'][$item->itemid] ?? 0 }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        function printReport() {
            // Update the date display dynamically before printing
            const startDate = document.getElementById("start_date").value;
            const endDate = document.getElementById("end_date").value;

            if (startDate && endDate) {
                const formattedStartDate = new Date(startDate).toLocaleDateString("en-US", { year: "numeric", month: "long", day: "numeric" });
                const formattedEndDate = new Date(endDate).toLocaleDateString("en-US", { year: "numeric", month: "long", day: "numeric" });

                document.getElementById("date-range-display").innerText = `Selected Date Range: ${formattedStartDate} to ${formattedEndDate}`;
            }

            window.print();
        }
    </script>

</body>
</html>
