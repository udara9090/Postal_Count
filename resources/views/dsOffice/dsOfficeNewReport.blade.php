<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monthly Report</title>
    <style>
        /* [Your existing styles unchanged — keep all your original CSS here] */
         body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f6f9;
            margin: 0;
            padding: 0;
            color: #333;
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
            font-size: 16px;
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

        .rbtn-submit {
            display: block;
            width: 100%;
            padding: 14px;
            background-color: #09ad24;
            border: none;
            color: white;
            font-size: 16px;
            font-weight: 600;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .rbtn-submit:hover {
            background-color: #00b351;
        }

        .container {
            margin-top: 50px;
        }

        h1 {
            font-size: 26px;
            font-weight: bold;
            text-align: center;
            color: #333;
        }
        h2 {
            font-size: 22px;
            font-weight: bold;
            text-align: center;
            color: #555;
            margin-bottom: 20px;
        }

        .table {
            margin-top: 30px;
            border: 1px solid #ddd;
            width: 100%;
            border-collapse: collapse;
        }

        .table th,
        .table td {
            padding: 16px;
            text-align: center;
        }

        .table th {
            background-color: #f1f1f1;
            color: #333;
            font-weight: bold;
        }

        .thead-dark th {
            background-color: #343a40;
            color: white;
        }

        .table td {
            background-color: #ffffff;
        }

        .table-bordered td, .table-bordered th {
            border: 1px solid #ddd;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #f9f9f9;
        }

        .text-center {
            text-align: center;
        }

        .font-weight-bold {
            font-weight: bold;
        }

        .table th, .table td {
            font-size: 14px;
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

        .table-container {
            margin-top: 20px;
            padding: 20px;
            background-color: #fff;
            border-radius: 10px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .table-responsive {
            overflow-x: auto;
        }

        @media print {
    .month-selection-form,
    #printButton {
        display: none !important;
    }

    body {
        margin: 0;
        padding: 0;
        background: white;
    }

    .table-container {
        box-shadow: none;
        border: none;
        padding: 0;
    }

    h2 {
        margin-top: 0;
    }
}
    </style>
</head>
<body>
    <h2>Itemwise Revenue Report for Post Offices</h2>

    <form method="GET" action="{{ route('islandReportDswiseMonthly.Report') }}" class="month-selection-form">
        @csrf
        <div class="form-group">
            <label for="selected_ds_office" class="form-label">Select DS Office:</label>
            <select name="selected_ds_office" id="selected_ds_office" class="form-select" required>
    <option value="">-- Select DS Office --</option>
    @foreach($dsOffices as $ds)
        <option value="{{ $ds->divsuprtnd_id }}" 
            {{ request('selected_ds_office') == $ds->divsuprtnd_id ? 'selected' : '' }}>
            {{ $ds->divsuprtnd_name }}
        </option>
    @endforeach
</select>
        </div>

        <div class="form-group">
            <label for="selected_month" class="form-label">Select Month:</label>
            <select id="selected_month" name="selected_month" class="form-select" required>
                <option value="">-- Select Month --</option>
                @foreach($months as $month)
                    @if(date('Y-m', strtotime($month->month_name)) <= now()->format('Y-m'))
                        <option value="{{ date('Y-m-01', strtotime($month->month_name)) }}"
                            {{ request('selected_month') == date('Y-m-01', strtotime($month->month_name)) ? 'selected' : '' }}>
                            {{ date('F Y', strtotime($month->month_name)) }}
                        </option>
                    @endif
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn-submit">Generate Report</button>

        <div style="text-align: center; margin-top: 20px;">
            <button onclick="window.print()" class="rbtn-submit" id="printButton">Print Report</button>
        </div>
    </form>

    @if(collect($entrySummary)->isNotEmpty())
    <div class="table-container">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead>
                    <tr>
                        <th>Sub Post Office</th>
                        @foreach($revenueItems as $item)
                            <th colspan="2">{{ $item->item_Name }}</th>
                        @endforeach
                    </tr>
                    <tr class="font-weight-bold" style="background-color: #e9f0f7;">
                        <th>Total</th>
                        @foreach($revenueItems as $item)
                            @php
                                $totalItem = $overallSummary->firstWhere('rItem_id', $item->rItem_id);
                            @endphp
                            <td>{{ number_format($totalItem->total_bill_value ?? 0, 2) }}</td>
                            <td>{{ number_format($totalItem->total_revenue ?? 0, 2) }}</td>
                        @endforeach
                    </tr>
                    <tr>
                        <th></th>
                        @foreach($revenueItems as $item)
                            <th>Bill Value</th>
                            <th>Revenue</th>
                        @endforeach
                    </tr>
                </thead>
                <tbody>
                    @foreach($entrySummary as $controlOfficeName => $subPostOffices)
                        <tr class="table-primary font-weight-bold">
                            <td style="text-align: left" colspan="{{ 1 + ($revenueItems->count() * 2) }}">
                                {{ $controlOfficeName }}
                            </td>
                        </tr>

                        @foreach($subPostOffices as $sub)
                            <tr @if(Str::contains($sub['location_name'], '(Control Office)')) style="font-weight: bold; background-color: #f0f9ff;" @endif>
                                <td>{{ $sub['location_name'] }}</td>
                                @foreach($revenueItems as $item)
                                    @php
                                        $itemEntry = $sub['entries']->firstWhere('rItem_id', $item->rItem_id);
                                    @endphp
                                    <td>{{ number_format($itemEntry->total_bill_value ?? 0, 2) }}</td>
                                    <td>{{ number_format($itemEntry->total_revenue ?? 0, 2) }}</td>
                                @endforeach
                            </tr>
                        @endforeach
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @else
        <p class="text-center">No data available for the selected month and DS office.</p>
    @endif
</body>
</html>
