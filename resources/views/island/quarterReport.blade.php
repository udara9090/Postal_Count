<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quarter Revenue Report</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 98%;
            margin: auto;
            background-color: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        }

        h2 {
            text-align: center;
            margin-bottom: 30px;
            color: #2c3e50;
        }

        form {
            margin-bottom: 20px;
            text-align: right;
        }

        label {
            font-weight: bold;
            margin-right: 8px;
        }

        select {
            padding: 6px 12px;
            border-radius: 4px;
            border: 1px solid #ccc;
            font-size: 14px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
            font-size: 14px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px 6px;
            text-align: right;
        }

        th {
            background-color: #34495e;
            color: white;
        }

        tr:nth-child(even) td {
            background-color: #f9f9f9;
        }

        tr:hover td {
            background-color: #f1f7ff;
        }

        .text-center {
            text-align: center;
        }

        .fw-bold {
            font-weight: bold;
        }

        .table-primary td {
            background-color: #d1ecf1;
            color: #0c5460;
            font-weight: bold;
        }

        .table-secondary td {
            background-color: #e2e3e5;
            font-weight: bold;
        }

        .table-info td {
            background-color: #d1e7dd;
            color: #155724;
            font-weight: bold;
        }
        .QuarterLebels{
            text-align: center;
        }
        .controlofficename {
            text-align: left;
            
        }
        .locationName {
            text-align: left;
        }
        .selectyear {
            
        
            margin-left: 0 px;
        }
        .totalmonthly {
            text-align: left;
        }
        .dateSelector {
            margin-left: 0%;
        }

        @media only screen and (max-width: 768px) {
            table, thead, tbody, th, td, tr {
                font-size: 12px;
            }

            h2 {
                font-size: 20px;
            }

            .container {
                padding: 15px;
            }
        }

        @media print {
    body {
        background-color: white;
        color: black;
        padding: 0;
    }

    form,
    .print-button-container {
        display: none !important;
    }

    .container {
        box-shadow: none;
        padding: 0;
    }

    table {
        page-break-inside: auto;
    }

    tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }

    h2 {
        color: black !important;
        text-align: center;
    }
}

    </style>
</head>
<body>
<div class="container">
    <h2 class="mb-4">Quarter Revenue Report - {{ $selectedYear }}</h2>

    <form class =  "selectyear" method="GET" action="{{ route('revenue.report') }}" class="mb-3">
        <label for="year">Select Year:</label>
        <select name="year" onchange="this.form.submit()">
            @foreach($years as $year)
                <option value="{{ $year }}" {{ $selectedYear == $year ? 'selected' : '' }}>{{ $year }}</option>
            @endforeach
        </select>

        <div class="print-button-container" style="text-align: right; margin-bottom: 15px;">
    <button onclick="printReport()" style="padding: 8px 16px; font-size: 14px; background-color: #28a745; color: #fff; border: none; border-radius: 4px; cursor: pointer;">
        Print Report
    </button>
</div>

    </form>

    <table class="table table-bordered table-striped">
        <thead>
        
        <!-- Totals Row -->
        <tr class="table-info fw-bold">
            <td class="totalmonthly">Total Monthly</td>
            @foreach($monthlyTotals as $total)
                <td>{{ number_format($total, 2) }}</td>
            @endforeach
            <td>{{ number_format($quarterTotals['Q1'], 2) }}</td>
            <td>{{ number_format($quarterTotals['Q2'], 2) }}</td>
            <td>{{ number_format($quarterTotals['Q3'], 2) }}</td>
            <td>{{ number_format($quarterTotals['Q4'], 2) }}</td>
            <td colspan="5"></td>
        </tr>
        <!-- Quarter Labels Row -->
        <tr>
            <th rowspan="3" class=QuarterLebels>Post Office</th>
            <th colspan="3" class="text-center">1st Quarter</th>
            <th colspan="3" class="text-center">2nd Quarter</th>
            <th colspan="3" class="text-center">3rd Quarter</th>
            <th colspan="3" class="text-center">4th Quarter</th>
            <th rowspan="3" class=QuarterLebels>Total</th>
            <th rowspan="3" class=QuarterLebels>Target</th>
            <th rowspan="3" class=QuarterLebels>Achievement</th>
            <th rowspan="3" class=QuarterLebels>No Achievement</th>
            <th rowspan="3" class=QuarterLebels>%</th>
        </tr>

        <!-- Quarter Totals Row -->
        <tr class="table-secondary text-center">
            <td colspan="3">{{ number_format($quarterTotals['Q1'], 2) }}</td>
            <td colspan="3">{{ number_format($quarterTotals['Q2'], 2) }}</td>
            <td colspan="3">{{ number_format($quarterTotals['Q3'], 2) }}</td>
            <td colspan="3">{{ number_format($quarterTotals['Q4'], 2) }}</td>
        </tr>

        <!-- Month Labels Row -->
        <tr>
            @foreach(range(1, 12) as $month)
                <th class=QuarterLebels>{{ DateTime::createFromFormat('!m', $month)->format('M') }}</th>
            @endforeach
        </tr>
        </thead>

        <tbody>
        @foreach($report as $group)
            <!-- Control Office Header Row -->
            <tr class="table-primary fw-bold">
                <td class="controlofficename" colspan="18">{{ $group['control_office_name'] }}</td>
               
            </tr>

            @foreach($group['sub_post_offices'] as $row)
                <tr>
                    <td class="locationName">{{ $row['location_name'] }}</td>
                    @foreach($row['monthly'] as $value)
                        <td>{{ number_format($value, 2) }}</td>
                    @endforeach
                    {{-- <td>{{ number_format($row['quarters']['Q1'], 2) }}</td>
                    <td>{{ number_format($row['quarters']['Q2'], 2) }}</td>
                    <td>{{ number_format($row['quarters']['Q3'], 2) }}</td>
                    <td>{{ number_format($row['quarters']['Q4'], 2) }}</td> --}}
                    <td>{{ number_format($row['total'], 2) }}</td>
                    <td>{{ number_format($row['target'], 2) }}</td>
                    <td>{{ number_format($row['achievement'], 2) }}</td>
                    <td>{{ number_format($row['no_achievement'], 2) }}</td>
                    <td>{{ $row['percentage'] }}%</td>
                </tr>
            @endforeach
        @endforeach

        <!-- Totals Row -->
        <tr class="table-info fw-bold">
            <td>Total Monthly</td>
            @foreach($monthlyTotals as $total)
                <td>{{ number_format($total, 2) }}</td>
            @endforeach
            <td>{{ number_format($quarterTotals['Q1'], 2) }}</td>
            <td>{{ number_format($quarterTotals['Q2'], 2) }}</td>
            <td>{{ number_format($quarterTotals['Q3'], 2) }}</td>
            <td>{{ number_format($quarterTotals['Q4'], 2) }}</td>
            <td colspan="5"></td>
        </tr>
        </tbody>
    </table>
</div>

<script>
    function printReport() {
        window.print();
    }
</script>

</body>
</html>
