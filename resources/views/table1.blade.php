<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>තැපැල් සංඛ්‍යාලේඛන</title>
    
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 0;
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

        td:first-child {
            font-weight: bold;
            color: #4a4a4a;
        }

        select, input[type="date"], input[type="number"], input[type="text"] {
            width: 90%;
            padding: 8px;
            border: 1px solid #ced4da;
            border-radius: 5px;
            background-color: #f8f9fa;
            color: #495057;
            font-size: 14px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        select:hover, input[type="date"]:hover, input[type="number"]:hover, input[type="text"]:hover {
            border-color: #6c757d;
            background-color: #ffffff;
        }

        select:focus, input[type="date"]:focus, input[type="number"]:focus, input[type="text"]:focus {
            border-color: #495057;
            box-shadow: 0 0 5px rgba(73, 80, 87, 0.5);
            outline: none;
        }
        

        input[type="number"]:valid {
            background-color: #e8f5e9;
        }

         button {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 18px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 14px;
            cursor: pointer;
            margin-left: 10px ;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        button:hover { background-color: #0056b3; transform: scale(1.02); }
        button:active { background-color: #004080; transform: scale(0.98); }

        .month{
            text-align: center;
        }
        .userDetails {
    display: flex; /* Arrange items in a row */
    flex-wrap: wrap; /* Wrap to next line if needed */
    gap: 20px; /* Add spacing between items */
    padding: 10px; /* Add padding around the container */
    border: 1px solid #ccc; /* Add a subtle border */
    border-radius: 8px; /* Rounded corners */
    background-color: #f9f9f9; /* Light background color */
    font-family: Arial, sans-serif; /* Clean font */
        }

.userDetails p {
    margin: 0; /* Remove default margin */
    padding: 0; /* Remove default padding */
    font-size: 16px; /* Set font size */
    color: #333; /* Dark gray text color */
}

.userDetails .latestDate,
.userDetails .location,
.userDetails .controllOffice {
    flex: 1; /* Ensure items grow evenly */
    min-width: 150px; /* Minimum width for responsive design */
    
    
}
.userDetails .controllOffice{
    margin-left: -10%;
}
.userDetails .location{
    margin-left: 5%;
}

.userDetails strong {
    color: #007bff; /* Highlighted color for labels */
    font-weight: bold; /* Ensure bold text */
}
.form-control {
    width: 60%;
    height: 40px;
}
.navbar {
        background-color: #2563eb; /* Tailwind's bg-blue-600 */
        color: white;
        padding: 0.5rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1); /* Tailwind's shadow-md */
    }

    .back-button {
        background: none;
        border: none;
        color: white;
        font-size: 1rem;
        cursor: pointer;
    }

    .logout-button {
        background-color: white;
        color: #2563eb; /* Tailwind's text-blue-600 */
        font-weight: 600;
        padding: 0.25rem 1rem;
        border: none;
        border-radius: 0.375rem; /* Tailwind's rounded */
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05); /* Tailwind's shadow-sm */
        cursor: pointer;
        transition: background-color 0.2s ease;
    }

    .logout-button:hover {
        background-color: #e0f2fe; /* Tailwind's hover:bg-blue-100 */
    }
 
    </style>
</head>
<body>
 <nav class="navbar">
    <!-- Back Button -->
    <button type="button" class="back-button" onclick="history.back()">
        ← Back
    </button>

    <!-- Logout Button -->
    <form method="POST" action="">
        @csrf
        <button type="submit" class="logout-button">
            Logout
        </button>
    </form>
</nav>   

    <h2>Postal Statistics System</h2>

    
        <!-- Display the latest date -->
    @if($latestDate)
    <form action="{{ url('/store-postal-data') }}" method="POST">
        @csrf
        

<div id="yourDivId">
<table class="table table-bordered">
    
    <tr>
        <td style="background: linear-gradient(to right, #4e73df, #224abe); color: white;">Divisional Superintendent Division:</th>
        <td>{{ $ds_name }}</td>
    </tr>
    <tr>
        <td style="background: linear-gradient(to right, #4e73df, #224abe); color: white;">Controlling Office:</th>
        <td>{{ $control_office_name }}</td>
    </tr>
    <tr>
        <td style="background: linear-gradient(to right, #4e73df, #224abe); color: white;">Office Name:</th>
        <td>
    <select name="location_id" id="location" class="form-control">

        @foreach($locationsArray as $location)
            @php
                $hasData = DB::table('data_entry_summary')->where('location_id', $location['location_id'])->exists();
            @endphp
            <option value="{{ $location['location_id'] }}"
                @if($location['location_id'] == $location_id) selected @endif>
                {{ $hasData ? '✅ ' : '' }}{{ $location['name'] }}
            </option>
        @endforeach
    </select>
</td>

    </tr>
</table>
</div>

<p class="month"><strong>Date:</strong> {{ $reportDate->Date }}</p>


    
     {{-- <select name="location_id" id="location" class="form-control">
        <option value="">-- Select Location --</option>
        @foreach($spo as $location)
            <option value="{{ $location->location_id }}">{{ $location->location_name }}</option>
        @endforeach
    </select>  --}} 
    
    @else
    <p>No date records found.</p>
    @endif
       
        <!-- Second Table -->
        
        <h2>Local Postal Items</h2>
        
        <div id="yourDivId"> 
            <table>
                <thead>
                    <tr>
                        <th></th>
                        <th>Posted</th>
                        <th>Delivered</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Normal Letters</td>
                        <td>
                            <input type="number" name="1A" value="{{ old('1A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 1)->value('quantity') : '') }}" />
                        </td>
                        <td>
                            <input type="number" name="1D" value="{{ old('1D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 1)->value('quantity') : '') }}" />
                        </td>
                    </tr>
                    <tr>
                        <td>Postcards</td>
                        <td>
                            <input type="number" name="2A" value="{{ old('2A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 2)->value('quantity') : '') }}" />
                        </td>
                        <td>
                            <input type="number" name="2D" value="{{ old('2D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 2)->value('quantity') : '') }}" />
                        </td>
                    </tr>
                    <tr>
                        <td>Printed Matter</td>
                        <td>
                            <input type="number" name="3A" value="{{ old('3A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 3)->value('quantity') : '') }}" />
                        </td>
                        <td>
                            <input type="number" name="3D" value="{{ old('2D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 3)->value('quantity') : '') }}" />
                        </td>
                    </tr>
                    <tr>
                        <td>Papers</td>
                        <td>
                            <input type="number" name="4A" value="{{ old('4A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 4)->value('quantity') : '') }}" />
                        </td>
                        <td>
                            <input type="number" name="4D" value="{{ old('4D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 4)->value('quantity') : '') }}" />
                        </td>
                    </tr>
                    <tr>
                        <td>Ad mail</td>
                        <td>
                            <input type="number" name="5A" value="{{ old('5A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 5)->value('quantity') : '') }}" />
                        </td>
                        <td>
                            <input type="number" name="5D" value="{{ old('5D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 5)->value('quantity') : '') }}" />
                        </td>
                    </tr>
                    <tr>
                        <td>Letters For Blind</td>
                        <td>
                            <input type="number" name="6A" value="{{ old('6A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 6)->value('quantity') : '') }}" />
                        </td>
                        <td>
                            <input type="number" name="6D" value="{{ old('6D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 6)->value('quantity') : '') }}" />
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
            
              
        
        
        <!-- Third Table -->
        
        <h2>Foreign Posted Items</h2>
        
        <div id="yourDivId">
        <table>
    <thead>
        <tr>
            <th></th>
            <th style="height: 20px" colspan="2">Posted</th>
            <th style="height: 20px" colspan="2">Delivered</th>
        </tr>
        <tr>
            <th></th>
            <th>Air Mail</th>
            <th>Sea Mail</th>
            <th>Air Mail</th>
            <th>Sea Mail</th>
        </tr>
    </thead>
    <tbody>
        <!-- Ro            <th>Sea Mail</th>
w for ගුවන්හසුන්පත් -->
        <tr>
            <td>Aerograms</td>
            <td><input type="number" name="7A" value="{{ old('7A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 7)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="13A" value="{{ old('13A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 13)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="7D" value="{{ old('7D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 7)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="13D" value="{{ old('13D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 13)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for සාමාන්‍ය ලිපි -->
        <tr>
            <td>Normal Letters</td>
            <td><input type="number" name="8A" value="{{ old('8A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 8)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="14A" value="{{ old('14A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 14)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="8D" value="{{ old('8D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 8)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="14D" value="{{ old('14D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 14)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for තැපැල්පත් -->
        <tr>
            <td>PostCards</td>
            <td><input type="number" name="9A" value="{{ old('9A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 9)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="15A" value="{{ old('15A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 15)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="9D" value="{{ old('9D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 9)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="15D" value="{{ old('15D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 15)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for මුද්‍රිත ද්‍රව්‍ය -->
        <tr>
            <td>Printered Matter</td>
            <td><input type="number" name="10A" value="{{ old('10A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 10)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="16A" value="{{ old('16A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 16)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="10D" value="{{ old('10D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 10)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="16D" value="{{ old('16D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 16)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for කුඩා පැකට්ටු -->
        <tr>
            <td>Small Packets</td>
            <td><input type="number" name="11A" value="{{ old('11A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 11)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="17A" value="{{ old('17A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 17)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="11D" value="{{ old('11D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 11)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="17D" value="{{ old('17D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 17)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for U Packets -->
        <tr>
            <td>U Packets</td>
            <td><input type="number" name="12A" value="{{ old('12A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 12)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="18A" value="{{ old('18A', $existingDraft ? DB::table('daily_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 18)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="12D" value="{{ old('12D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 12)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="18D" value="{{ old('18D', $existingDraft ? DB::table('daily_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 18)->value('quantity') : '') }}" /></td>
        </tr>
    </tbody>
</table>

        <h2>Monthly Statistics</h2>

        <p class="month"><strong>Month:</strong>{{ \Carbon\Carbon::parse($month)->format('Y-m') }}
</p>


        <div id="yourDivId">   
<table  >
    <thead>
        <tr>
            <th></th>
            <th>Posted</th>
            <th>Delivered</th>
        </tr>
    </thead>
    <tbody>
        <!-- Row for ලියාපදිංචි ලිපි -->
        <tr>
            <td>Registered Letters</td>
            <td><input type="number" name="19A" value="{{ old('19A', $existingDraft ? DB::table('monthly_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 19)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="19D" value="{{ old('19D', $existingDraft ? DB::table('monthly_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 19)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for රක්ෂණ ලිපි -->
        <tr>
            <td>Insured Letters</td>
            <td><input type="number" name="20A" value="{{ old('20A', $existingDraft ? DB::table('monthly_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 20)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="20D" value="{{ old('20D', $existingDraft ? DB::table('monthly_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 20)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for සාමාන්‍ය පාර්සල් -->
        <tr>
            <td>Normal Parcels</td>
            <td><input type="number" name="21A" value="{{ old('21A', $existingDraft ? DB::table('monthly_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 21)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="21D" value="{{ old('21D', $existingDraft ? DB::table('monthly_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 21)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for ව.ගෙ.හා -->
        <tr>
            <td>VPP</td>
            <td><input type="number" name="22A" value="{{ old('22A', $existingDraft ? DB::table('monthly_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 22)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="22D" value="{{ old('22D', $existingDraft ? DB::table('monthly_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 22)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for COD -->
        <tr>
            <td>COD</td>
            <td><input type="number" name="23A" value="{{ old('23A', $existingDraft ? DB::table('monthly_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 23)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="23D" value="{{ old('23D', $existingDraft ? DB::table('monthly_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 23)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for විදේශ -->
        <tr>
            <td>Foreign Parels</td>
            <td><input type="number" name="24A" value="{{ old('24A', $existingDraft ? DB::table('monthly_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 24)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="24D" value="{{ old('24D', $existingDraft ? DB::table('monthly_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 24)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for SL POST COURIER -->
        <tr>
            <td>SL POST COURIER</td>
            <td><input type="number" name="25A" value="{{ old('25A', $existingDraft ? DB::table('monthly_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 25)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="25D" value="{{ old('25D', $existingDraft ? DB::table('monthly_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 25)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for E.M.S -->
        <tr>
            <td>E.M.S</td>
            <td><input type="number" name="26A" value="{{ old('26A', $existingDraft ? DB::table('monthly_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 26)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="26D" value="{{ old('26D', $existingDraft ? DB::table('monthly_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 26)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for CD Packets -->
        <tr>
            <td>CD Packets</td>
            <td><input type="number" name="27A" value="{{ old('27A', $existingDraft ? DB::table('monthly_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 27)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="27D" value="{{ old('27D', $existingDraft ? DB::table('monthly_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 27)->value('quantity') : '') }}" /></td>
        </tr>
        <!-- Row for කුඩ/පැස මගින් භාණ්ඩ ප්‍රවාහනය -->
        <tr>
            <td>Postal Bags</td>
            <td><input type="number" name="28A" value="{{ old('28A', $existingDraft ? DB::table('monthly_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 28)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="28D" value="{{ old('28D', $existingDraft ? DB::table('monthly_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 28)->value('quantity') : '') }}" /></td>
        </tr>
    </tbody>
</table>
        </div>

        <h2>Other Services</h2>

<div id="yourDivId">
<table  class="hidden">
    <thead>
        <tr>
            <th></th>
            <th>Posted</th>
            <th>Delivered</th>
        </tr>
    </thead>
    <tbody>
        <tr>
            <td>TeleMail</td>
            <td><input type="number" name="29A" value="{{ old('29A', $existingDraft ? DB::table('monthly_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 29)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="29D" value="{{ old('29D', $existingDraft ? DB::table('monthly_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 29)->value('quantity') : '') }}" /></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="number" name="30A" value="{{ old('30A', $existingDraft ? DB::table('monthly_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 30)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="30D" value="{{ old('30D', $existingDraft ? DB::table('monthly_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 30)->value('quantity') : '') }}" /></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="number" name="31A" value="{{ old('31A', $existingDraft ? DB::table('monthly_accepted_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 31)->value('quantity') : '') }}" /></td>
            <td><input type="number" name="31D" value="{{ old('31D', $existingDraft ? DB::table('monthly_delivered_details')->where('data_Entry_id', $existingDraft->data_Entry_id)->where('item_id', 31)->value('quantity') : '') }}" /></td>
        </tr>
    </tbody>
</table>
</div>

<script>
    // Get all input fields
    const inputs = document.querySelectorAll('input[type="number"]');

    inputs.forEach((input, index) => {
        input.addEventListener('keydown', function (event) {
            if (event.key === 'Enter') {
                event.preventDefault(); // Prevent form submission or default action
                const nextInput = inputs[index + 1];
                if (nextInput) {
                    nextInput.focus();
                } else {
                    // If it's the last input, optionally do something
                    alert('All fields completed!');
                }
            }
        });
    });

</script>

@if(session('success'))
    <script>
        window.onload = function() {
            alert("{{ session('success') }}");
        };
    </script>
@endif


<input type="hidden" name="user_id" value="{{ $user_id }}" />
<input type="hidden" name="reportDateId" value="{{ $reportDateId }}" />
{{-- <input type="hidden" name="location_id" value="{{ $location_id }}" /> --}}
<input type="hidden" name="data_entry_location_id" value="{{ $data_entry_location_id }}" />
<input type="hidden" name="ds_id" value="{{ $ds_id }}" />
<input type="hidden" name="dpmg_id" value="{{ $dpmg_id }}" />
<input type="hidden" name="data_entry_location_name" value="{{ $data_entry_location_name }}" />





<button type="submit" name="action" value="submit">Submit</button>
<button type="submit" name="action" value="draft">Save as Draft</button>
<br>
<br>

</form>

        
</body>
</html>
