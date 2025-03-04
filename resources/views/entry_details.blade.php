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
    width: 100px;
    margin-right: 10px;
    padding: 10px;
    background-color: #04832f;
    color: #fff;
    text-align: center;
    text-decoration: none;
    border-radius: 10px;
    margin-top: 5px;
    margin-left: auto;
    margin-bottom: 50px;
    font-weight: bold;
    transition: background-color 0.3s ease, transform 0.2s ease;
}

/* Hover effect */
.back-button:hover {
    background-color: #036b26; /* Darker green */
    transform: scale(1.05); /* Slightly enlarge the button */
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2); /* Add shadow */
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
    background-color: #0a2038;
    color: white;
    text-decoration: none;
    margin-bottom: 60px;
    
}

.custom-btn-update:hover {
    background-color: #0056b3;
}

.custom-btn-delete {
    background-color: #d4071c;
    color: white;
   
    text-decoration: none;
}

.custom-btn-delete:hover {
    background-color: #c82333;
}

    </style>
</head>
<body>
    <h2>තැපැල් සංඛ්‍යාලේඛන - Entry Details</h2>
    
    <!-- You can display summary info at the top -->
    <table>
        <tr>
            <th>පාලන කාර්යාලය:</th>
            <td>{{ $location_name}}</td>
        </tr>
        <tr>
            <th>ප්‍රා.තැ.අ කොට්ටාසය:</th>
            <td>{{ $dpmg_name  }}</td>
        </tr>
        <tr>
            <th>දිනය:</th>
            <td>{{ $schedule ? $schedule->Date : 'N/A' }}</td>
        </tr>
    </table>

    <!-- The rest of your detailed data entry form -->
    <!-- For demonstration, here’s a simplified version of your tables -->
    <h2>එක්දින සංඛ්‍යා ලේඛන</h2>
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
            @if($item->itemid <= 18) <!-- Add condition to check if item_id is less than or equal to 18 -->
                <tr>
                    <td>
                        {{ $item->item_name }}<br>
                    </td>

                    <td>
                        @foreach($dailyAccepted as $accepted)
                            @if($item->itemid == $accepted->item_id)
                                {{$accepted->quantity}}
                            @endif
                        @endforeach
                    </td>

                    <td>
                        @foreach($dailyDelivered as $delivered)
                            @if($item->itemid == $delivered->item_id)
                                {{$delivered->quantity}}
                            @endif
                        @endforeach
                    </td>
                </tr>
            @endif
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
                @if($item->itemid > 18) <!-- Add condition to show only items with item_id greater than 18 -->
                    <tr>
                        <td>
                            {{ $item->item_name }}<br>
                        </td>
    
                        <td>
                            @foreach($monthlyAccepted as $maccepted)
                                @if($item->itemid == $maccepted->item_id)
                                    {{$maccepted->quantity}}
                                @endif
                            @endforeach
                        </td>
    
                        <td>
                            @foreach($monthlyDelivered as $mdelivered)
                                @if($item->itemid == $mdelivered->item_id)
                                    {{$mdelivered->quantity}}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
    
    
    <!-- You can add additional tables for dailyDelivered, monthlyAccepted, monthlyDelivered similarly -->
    
   
    @if ($location_id == $entry->data_entry_location_id)
    <div class="custom-btn-group">
        <!-- Update Button -->
        <a href="{{ route('entry.edit', $entry->data_Entry_id) }}" class="custom-btn custom-btn-update">
            <i class="bi bi-pencil"></i> Update
        </a>
        
        <!-- Delete Button (with confirmation) -->
        <form action="{{ route('entry.delete', $entry->data_Entry_id) }}" method="POST" style="display:inline;">
            @csrf
            @method('POST')
            <button type="submit" class="custom-btn custom-btn-delete" onclick="return confirm('Are you sure?')">
                <i class="bi bi-trash"></i> Delete
            </button>
        </form>
        <a href="{{ url()->previous() }}" class="back-button">Back</a>
    </div>
@endif


@if(session('success'))
    <script type="text/javascript">
        alert("{{ session('success') }}");
    </script>
@endif

@if(session('error'))
    <script type="text/javascript">
        alert("{{ session('error') }}");
    </script>
@endif


</body>
</html>
