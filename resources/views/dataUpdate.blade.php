<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>තැපැල් සංඛ්‍යාලේඛන - Entry Details</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 20px;
        }
        h2 {
            text-align: center;
            margin-top: 20px;
            font-size: 24px;
            color: #4a4a4a;
        }
        table {
            width: 70%;
            border-collapse: collapse;
            margin: 30px auto;
            font-size: 16px;
            text-align: left;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            background-color: #ffffff;
        }
        th, td {
            padding: 12px 15px;
            border-bottom: 1px solid #ddd;
        }
        th {
            background: linear-gradient(to right, #4e73df, #224abe);
            color: #ffffff;
            font-weight: bold;
            text-align: center;
        }
        tr:nth-child(even) {
            background-color: #f9f9f9;
        }
        tr:hover {
            background-color: #e8f0fe;
        }
        input[type="number"] {
            padding: 10px;
            font-size: 16px;
            border-radius: 5px;
            border: 1px solid #ccc;
            background-color: #ffffff;
            width: 100%;
            transition: border-color 0.3s, box-shadow 0.3s;
        }
        input[type="number"]:focus {
            border-color: #007bff;
            box-shadow: 0 0 8px rgba(0, 123, 255, 0.25);
        }
        input[readonly] {
            background-color: #e9ecef;
            border: none;
            font-size: 16px;
        }
        .month {
            text-align: center;
            font-size: 18px;
            margin-top: 10px;
        }
        .back-button {
            display: block;
            width: 100px;
            margin: 20px auto;
            padding: 10px;
            background-color: #6a85b6;
            color: #fff;
            text-align: center;
            text-decoration: none;
            border-radius: 5px;
        }

        .month {
            display: flex;
            justify-content: center;
            align-items: center;
            background: #f8f9fc; /* Light background */
            padding: 12px 20px;
            border-radius: 8px;
            font-size: 18px;
            font-weight: bold;
            color: #333;
            width: fit-content;
            margin: 20px auto;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }

        .custom-btn-group {
            display: flex;
            gap: 10px;
            justify-content: flex-start;
        }

        .custom-btn {
            padding: 10px 20px;
            font-size: 14px;
            border-radius: 5px;
        }

        .custom-btn-update {
            background-color: #007bff;
            color: white;
        }

        .custom-btn-update:hover {
            background-color: #0056b3;
        }

        .custom-btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .custom-btn-delete:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <h2>තැපැල් සංඛ්‍යාලේඛන - Entry Details</h2>

    <form action="{{ route('entry.update', ['data_Entry_id' => $entry->data_Entry_id]) }}" method="POST">
        @csrf

        <!-- Displaying summary info at the top -->
        <table>
            <tr>
                <th>පාලන කාර්යාලය:</th>
                <td>{{ $location_name }}</td>
            </tr>
            <tr>
                <th>ප්‍රා.තැ.අ කොට්ටාසය:</th>
                <td>{{ $dpmg->dpmg_name }}</td>
            </tr>
            <tr>
                <th>දිනය:</th>
                <td>{{ $schedule ? $schedule->Date : 'N/A' }}</td>
            </tr>
        </table>

        <!-- Detailed data entry form -->
        <h2>එක්දින සංඛ්‍යා ලේඛන</h2>
        @foreach($Items as $item)
            @if($item->itemid > 12) @continue @endif

            @if($item->itemid == 1)
                <table>
                    <thead>
                        <tr>
                            <th></th>
                            <th>තැපැල් කල</th>
                            <th>භාරදුන්</th>
                        </tr>
                    </thead>
            @endif

            @if($item->itemid == 7)
                <table>
                    <thead>
                        <tr>
                            <th></th>
                            <th>මුහුදු තැපෑල</th>
                            <th>ගුවන් තැපැල</th>
                            <th>මුහුදු තැපෑල</th>
                            <th>ගුවන් තැපැල</th>
                        </tr>
                    </thead>
            @endif

            @if($item->itemid == 19)
                <table>
                    <thead>
                        <tr>
                            <th></th>
                            <th>තැපැල් කල</th>
                            <th>භාරදුන්</th>
                        </tr>
                    </thead>
            @endif

            <tr>
                <td>{{ $item->item_name }}<br></td>

                <td>
                    @php
                        $quantity = 0;
                        foreach($dailyAccepted as $accepted) {
                            if($item->itemid == $accepted->item_id) {
                                $quantity = $accepted->quantity;
                                break;
                            }
                        }
                    @endphp
                    <input type="number" name="{{ $item->itemid }}A" value="{{ $quantity }}">
                </td>

                @if($item->itemid >= 7 && $item->itemid <= 12)
                    <td>
                        @php
                            $quantity = 0;
                            foreach($dailyDelivered as $delivered) {
                                if($item->itemid + 6 == $delivered->item_id) {
                                    $quantity = $delivered->quantity;
                                    break;
                                }
                            }
                        @endphp
                        <input type="number" name="{{ $item->itemid + 6 }}D" value="{{ $quantity }}">
                    </td>
                @endif

                <td>
                    @php
                        $quantity = 0;
                        foreach($dailyDelivered as $delivered) {
                            if($item->itemid == $delivered->item_id) {
                                $quantity = $delivered->quantity;
                                break;
                            }
                        }
                    @endphp
                    <input type="number" name="{{ $item->itemid }}D" value="{{ $quantity }}">
                </td>

                @if($item->itemid >= 7 && $item->itemid <= 12)
                    <td>
                        @php
                            $quantity = 0;
                            foreach($dailyAccepted as $accepted) {
                                if($item->itemid + 6 == $accepted->item_id) {
                                    $quantity = $accepted->quantity;
                                    break;
                                }
                            }
                        @endphp
                        <input type="number" name="{{ $item->itemid + 6 }}A" value="{{ $quantity }}">
                    </td>
                @endif
            </tr>
        @endforeach
        </tbody>
        </table>

        <div class="month">
            <p>මාසය: {{ $schedule ? \Carbon\Carbon::parse($schedule->Month)->format('Y-m') : 'N/A' }}</p>
        </div>

        <h2>මාසික සංඛ්‍යා ලේඛන</h2>
        <table>
            <thead>
                <tr>
                    <th>භාණ්ඩය</th>
                    <th>තැපැල් කල</th>
                    <th>භාරදුන්</th>
                </tr>
            </thead>
            <tbody>
                @foreach($Items as $item)
                    @if($item->itemid < 19) @continue @endif
                    <tr>
                        <td>{{ $item->item_name }}<br></td>

                        <td>
                            @php
                                $quantity = 0;
                                foreach($monthlyAccepted as $maccepted) {
                                    if($item->itemid == $maccepted->item_id) {
                                        $quantity = $maccepted->quantity;
                                        break;
                                    }
                                }
                            @endphp
                            <input type="number" name="{{ $item->itemid }}A" value="{{ $quantity }}">
                        </td>

                        <td>
                            @php
                                $quantity = 0;
                                foreach($monthlyDelivered as $mdelivered) {
                                    if($item->itemid == $mdelivered->item_id) {
                                        $quantity = $mdelivered->quantity;
                                        break;
                                    }
                                }
                            @endphp
                            <input type="number" name="{{ $item->itemid }}D" value="{{ $quantity }}">
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <div style="text-align: center; margin-top: 20px;">
            <button type="submit" class="custom-btn custom-btn-update">
                <i class="bi bi-pencil"></i> Update
            </button>
        </div>
    </form>
</body>
</html>
