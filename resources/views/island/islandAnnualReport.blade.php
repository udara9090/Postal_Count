<!DOCTYPE html>
<html>
<head>
    <title>Post Office Data Entry Report</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f6f9;
            margin: 20px;
            color: #333;
        }

        h2 {
            text-align: center;
            color: #2c3e50;
        }

        form {
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
            margin-right: 8px;
        }

        select {
            padding: 6px 12px;
            font-size: 16px;
            border-radius: 4px;
            border: 1px solid #ccc;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.05);
        }

        th, td {
            border: 1px solid #dee2e6;
            text-align: center;
            padding: 8px;
        }

        th {
            background-color: #007bff;
            color: #ffffff;
            font-weight: bold;
        }

        tr:nth-child(even) {
            background-color: #f9f9f9;
        }

        tr:hover {
            background-color: #f1f1f1;
        }

        td strong {
            color: #2c3e50;
        }

        .month-selection-form {
            margin: 30px auto;
            padding: 20px;
            max-width: 420px;
            background-color: #ffffff;
            border-radius: 8px;
            box-shadow: 0 6px 10px rgba(0, 0, 0, 0.1);
            border: 1px solid #ddd;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-label {
            font-size: 20px;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
            display: block;
        }

        .form-select {
            width: 100%;
            padding: 14px;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 16px;
            color: #333;
            background-color: #fff;
            transition: all 0.3s ease;
        }

        .form-select:focus {
            border-color: #007bff;
            outline: none;
        }

        .btn-submit {
            display: block;
            width: 100%;
            padding: 14px;
            background-color: #007bff;
            border: none;
            color: white;
            font-size: 16px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .btn-submit:hover {
            background-color: #0056b3;
        }

        .print-btn-submit {
            display: block;
            width: 100%;
            padding: 14px;
            background-color: #0da533;
            border: none;
            color: white;
            font-size: 16px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .print-btn-submit:hover {
            background-color: #098b2a;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 12px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
            margin-top: 5px;
        }

        .form-group input:focus,
        .form-group select:focus {
            border-color: #007bff;
        }

        @media print {
    form,
    button,
    div[style*="text-align: center; margin-bottom: 20px;"] {
        display: none !important;
    }

    body {
        margin: 0;
        background-color: white;
    }

    table {
        page-break-inside: auto;
    }

    tr {
        page-break-inside: avoid;
        page-break-after: auto;
    }
}

    </style>
</head>
<body>

    <h2>Post Office Data Entry Report - {{ $year }}</h2>

    <form method="GET" action="{{ route('postoffice.data.report') }}" class="month-selection-form">
        <div class="form-group">
    <label for="selected_year" class="form-label">Select Year:</label>
    <select id="selected_year" name="selected_year" class="form-select" required>
        <option value="">-- Select Year --</option>
        @foreach($years as $year)
            <option value="{{ $year }}" {{ request('selected_year') == $year ? 'selected' : '' }}>
                {{ $year }}
            </option>
        @endforeach
    </select>
</div>

<button type="submit" class="btn-submit">Generate Report</button>

<div style="text-align: center; margin-top: 20px;">
    <button onclick="window.print()" class="print-btn-submit" id="printButton">Print Report</button>
</div>

        
    </form>

 <table>
        <thead>
            <tr>
                <th>DS DIVISION</th>
                <th>POST OFFICES</th>
                @for ($i = 1; $i <= 12; $i++)
                    <th>{{ DateTime::createFromFormat('!m', $i)->format('M') }}</th>
                @endfor
            </tr>
        </thead>
        <tbody>
            @php
                $grandTotalPO = 0;
                $monthlyTotals = array_fill(1, 12, 0);
            @endphp

            @foreach ($report as $row)
                @php
                    $grandTotalPO += $row['total_post_offices'];
                @endphp
                <tr>
                    <td>{{ $row['division_name'] }}</td>
                    <td>{{ $row['total_post_offices'] }}</td>
                    @for ($i = 1; $i <= 12; $i++)
                        @php
                            $monthlyTotals[$i] += $row['monthly_data'][$i] ?? 0;
                        @endphp
                        <td>{{ $row['monthly_data'][$i] ?? 0 }}</td>
                    @endfor
                </tr>
            @endforeach

            <tr>
                <td><strong>TOTAL</strong></td>
                <td><strong>{{ $grandTotalPO }}</strong></td>
                @for ($i = 1; $i <= 12; $i++)
                    <td><strong>{{ $monthlyTotals[$i] }}</strong></td>
                @endfor
            </tr>

            <tr>
                <td><strong>PERCENT</strong></td>
                <td>100%</td>
                @for ($i = 1; $i <= 12; $i++)
    @php
        $percent = $grandTotalPO > 0 ? ($monthlyTotals[$i] / $grandTotalPO) * 100 : 0;
    @endphp
    <td><strong>{{ number_format($percent, 2) }}%</strong></td> {{-- 2 decimal places --}}
@endfor

            </tr>
        </tbody>
    </table>
<script>
    function printReport() {
        window.print();
    }
</script>

</body>
</html>
