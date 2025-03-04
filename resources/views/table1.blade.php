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
            display: block;
            margin: 20px auto;
            padding: 10px 20px;
            background-color: #6a85b6;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        button:hover {
            background-color: #577aac;
        }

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
 
    </style>
</head>
<body>
    <h2>Postal Statistics</h2>

    
        <!-- Display the latest date -->
    @if($latestDate)
    <form action="{{ url('/store-postal-data') }}" method="POST">
        @csrf
<div id="yourDivId">
<table class="table table-bordered">
    
    <tr>
        <td style="background: linear-gradient(to right, #4e73df, #224abe); color: white;">Office Name:</th>
        <td>{{ $location_name }}</td>
    </tr>
    <tr>
        <td style="background: linear-gradient(to right, #4e73df, #224abe); color: white;">Controlling Office:</th>
        <td>{{ $dpmg_name }}</td>
    </tr>
    <tr>
        <td style="background: linear-gradient(to right, #4e73df, #224abe); color: white;">Divisional Superintendent Division:</th>
        <td>
            <select name="location_id" id="location" class="form-control">
                <!-- Default selection: User's control office -->
                
                   
                
                <!-- List all available locations (SPOs) under the control office -->
                @foreach($spo as $location)
                @if($location['id']==$data_entry_location_id)
                <option value="{{$location['id']}}" selected>
                    @if(DB::table('data_entry_summary')->where('location_id', $location['id'])->exists())
                    ✅
               @endif
               {{ $location['name'] }}
                </option>
                 @else
                <option value="{{ $location['id'] }}" 
                    @if($location['id'] == $data_entry_location_id) selected @endif>
 
                        @if(DB::table('data_entry_summary')->where('location_id', $location['id'])->exists())
                            ✅
                       @endif
                       {{ $location['name'] }}
                </option>
                @endif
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
                            <input type="number" name="1A" value="{{ old('column2.0') }}" />
                        </td>
                        <td>
                            <input type="number" name="1D" value="{{ old('column3.0') }}" />
                        </td>
                    </tr>
                    <tr>
                        <td>Postcards</td>
                        <td>
                            <input type="number" name="2A" value="{{ old('column2.1') }}" />
                        </td>
                        <td>
                            <input type="number" name="2D" value="{{ old('column3.1') }}" />
                        </td>
                    </tr>
                    <tr>
                        <td>Printed Matter</td>
                        <td>
                            <input type="number" name="3A" value="{{ old('column2.2') }}" />
                        </td>
                        <td>
                            <input type="number" name="3D" value="{{ old('column3.2') }}" />
                        </td>
                    </tr>
                    <tr>
                        <td>Papers</td>
                        <td>
                            <input type="number" name="4A" value="{{ old('column2.3') }}" />
                        </td>
                        <td>
                            <input type="number" name="4D" value="{{ old('column3.3') }}" />
                        </td>
                    </tr>
                    <tr>
                        <td>Ad mail</td>
                        <td>
                            <input type="number" name="5A" value="{{ old('column2.4') }}" />
                        </td>
                        <td>
                            <input type="number" name="5D" value="{{ old('column3.4') }}" />
                        </td>
                    </tr>
                    <tr>
                        <td>Letters For Blind</td>
                        <td>
                            <input type="number" name="6A" value="{{ old('column2.5') }}" />
                        </td>
                        <td>
                            <input type="number" name="6D" value="{{ old('column3.5') }}" />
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
            <th>Sea Mail</th>
            <th>Air Mail</th>
            <th>Sea Mail</th>
            <th>Air Mail</th>
        </tr>
    </thead>
    <tbody>
        <!-- Row for ගුවන්හසුන්පත් -->
        <tr>
            <td>Aerograms</td>
            <td><input type="number" name="7A" value="{{ old('additional.0.part2') }}" /></td>
            <td><input type="number" name="13A" value="{{ old('additional.0.part3') }}" /></td>
            <td><input type="number" name="7D" value="{{ old('additional.0.part4') }}" /></td>
            <td><input type="number" name="13D" value="{{ old('additional.0.part5') }}" /></td>
        </tr>
        <!-- Row for සාමාන්‍ය ලිපි -->
        <tr>
            <td>Normal Letters</td>
            <td><input type="number" name="8A" value="{{ old('additional.1.part2') }}" /></td>
            <td><input type="number" name="14A" value="{{ old('additional.1.part3') }}" /></td>
            <td><input type="number" name="8D" value="{{ old('additional.1.part4') }}" /></td>
            <td><input type="number" name="14D" value="{{ old('additional.1.part5') }}" /></td>
        </tr>
        <!-- Row for තැපැල්පත් -->
        <tr>
            <td>PostCards</td>
            <td><input type="number" name="9A" value="{{ old('additional.2.part2') }}" /></td>
            <td><input type="number" name="15A" value="{{ old('additional.2.part3') }}" /></td>
            <td><input type="number" name="9D" value="{{ old('additional.2.part4') }}" /></td>
            <td><input type="number" name="15D" value="{{ old('additional.2.part5') }}" /></td>
        </tr>
        <!-- Row for මුද්‍රිත ද්‍රව්‍ය -->
        <tr>
            <td>Printered Matter</td>
            <td><input type="number" name="10A" value="{{ old('additional.3.part2') }}" /></td>
            <td><input type="number" name="16A" value="{{ old('additional.3.part3') }}" /></td>
            <td><input type="number" name="10D" value="{{ old('additional.3.part4') }}" /></td>
            <td><input type="number" name="16D" value="{{ old('additional.3.part5') }}" /></td>
        </tr>
        <!-- Row for කුඩා පැකට්ටු -->
        <tr>
            <td>Small Packets</td>
            <td><input type="number" name="11A" value="{{ old('additional.4.part2') }}" /></td>
            <td><input type="number" name="17A" value="{{ old('additional.4.part3') }}" /></td>
            <td><input type="number" name="11D" value="{{ old('additional.4.part4') }}" /></td>
            <td><input type="number" name="17D" value="{{ old('additional.4.part5') }}" /></td>
        </tr>
        <!-- Row for U Packets -->
        <tr>
            <td>U Packets</td>
            <td><input type="number" name="12A" value="{{ old('additional.5.part2') }}" /></td>
            <td><input type="number" name="18A" value="{{ old('additional.5.part3') }}" /></td>
            <td><input type="number" name="12D" value="{{ old('additional.5.part4') }}" /></td>
            <td><input type="number" name="18D" value="{{ old('additional.5.part5') }}" /></td>
        </tr>
    </tbody>
</table>

        <h2>Monthly Statistics</h2>

        <p class="month"><strong>Month:</strong> {{ $month }}</p>

        <h2>Postal Items To Keep Records</h2>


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
            <td><input type="number" name="19A" value="{{ old('additional.0.part2') }}" /></td>
            <td><input type="number" name="19D" value="{{ old('additional.0.part3') }}" /></td>
        </tr>
        <!-- Row for රක්ෂණ ලිපි -->
        <tr>
            <td>Insured Letters</td>
            <td><input type="number" name="20A" value="{{ old('additional.1.part2') }}" /></td>
            <td><input type="number" name="20D" value="{{ old('additional.1.part3') }}" /></td>
        </tr>
        <!-- Row for සාමාන්‍ය පාර්සල් -->
        <tr>
            <td>Normal Parcels</td>
            <td><input type="number" name="21A" value="{{ old('additional.2.part2') }}" /></td>
            <td><input type="number" name="21D" value="{{ old('additional.2.part3') }}" /></td>
        </tr>
        <!-- Row for ව.ගෙ.හා -->
        <tr>
            <td>VPP</td>
            <td><input type="number" name="22A" value="{{ old('additional.3.part2') }}" /></td>
            <td><input type="number" name="22D" value="{{ old('additional.3.part3') }}" /></td>
        </tr>
        <!-- Row for COD -->
        <tr>
            <td>COD</td>
            <td><input type="number" name="23A" value="{{ old('additional.4.part2') }}" /></td>
            <td><input type="number" name="23D" value="{{ old('additional.4.part3') }}" /></td>
        </tr>
        <!-- Row for විදේශ -->
        <tr>
            <td>Foreign Parels</td>
            <td><input type="number" name="24A" value="{{ old('additional.5.part2') }}" /></td>
            <td><input type="number" name="24D" value="{{ old('additional.5.part3') }}" /></td>
        </tr>
        <!-- Row for SL POST COURIER -->
        <tr>
            <td>SL POST COURIER</td>
            <td><input type="number" name="25A" value="{{ old('additional.6.part2') }}" /></td>
            <td><input type="number" name="25D" value="{{ old('additional.6.part3') }}" /></td>
        </tr>
        <!-- Row for E.M.S -->
        <tr>
            <td>E.M.S</td>
            <td><input type="number" name="26A" value="{{ old('additional.7.part2') }}" /></td>
            <td><input type="number" name="26D" value="{{ old('additional.7.part3') }}" /></td>
        </tr>
        <!-- Row for CD Packets -->
        <tr>
            <td>CD Packets</td>
            <td><input type="number" name="27A" value="{{ old('additional.8.part2') }}" /></td>
            <td><input type="number" name="27D" value="{{ old('additional.8.part3') }}" /></td>
        </tr>
        <!-- Row for කුඩ/පැස මගින් භාණ්ඩ ප්‍රවාහනය -->
        <tr>
            <td>Postal Bags</td>
            <td><input type="number" name="28A" value="{{ old('additional.9.part2') }}" /></td>
            <td><input type="number" name="28D" value="{{ old('additional.9.part3') }}" /></td>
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
            <td><input type="number" name="29A" value="{{ old('additional.0.part2') }}" /></td>
            <td><input type="number" name="29D" value="{{ old('additional.0.part3') }}" /></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="number" name="30A" value="{{ old('additional.1.part2') }}" /></td>
            <td><input type="number" name="30D" value="{{ old('additional.1.part3') }}" /></td>
        </tr>
        <tr>
            <td></td>
            <td><input type="number" name="31A" value="{{ old('additional.2.part2') }}" /></td>
            <td><input type="number" name="31D" value="{{ old('additional.2.part3') }}" /></td>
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
<input type="hidden" name="location_id" value="{{ $location_id }}" />
<input type="hidden" name="data_entry_location_id" value="{{ $data_entry_location_id }}" />
<input type="hidden" name="ds_id" value="{{ $ds_id }}" />
<input type="hidden" name="dpmg_id" value="{{ $dpmg_id }}" />
<input type="hidden" name="data_entry_location_name" value="{{ $data_entry_location_name }}" />





<button type="submit">Submit</button> 


</form>

        
</body>
</html>
