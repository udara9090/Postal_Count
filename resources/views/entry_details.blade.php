<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>තැපැල් සංඛ්‍යාලේඛන - Entry Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background-color: white; }
        }
    </style>
</head>
<body class="bg-gray-100 text-gray-800 p-0">
    <nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md no-print">
    <!-- Back Button -->
    <button type="button" class="back-button" onclick="history.back()">
     ← Back
    </button>

    <!-- Logout Button -->
    <form method="POST" action="">
        @csrf
        <button type="submit" class="bg-white text-blue-600 font-semibold px-4 py-1 rounded hover:bg-blue-100 shadow-sm">
            Logout
        </button>
    </form>
</nav>

    <h2 class="text-2xl font-bold text-center text-gray-700 my-4"> Postal Items Entry Details</h2>

    <!-- Summary Table -->
    <table class="w-3/4 mx-auto bg-white shadow-md rounded-lg overflow-hidden mb-6 text-left no-print">
        <tbody>
            <tr class="border-b">
                <th class="bg-blue-600 text-white px-4 py-3 w-1/3 text-center">Sub PO:</th>
                <td class="px-4 py-3">{{ $location_name }}</td>
            </tr>
            <tr class="border-b">
                <th class="bg-blue-600 text-white px-4 py-3 text-center">DS Office:</th>
                <td class="px-4 py-3">{{ $dsname }}</td>
            </tr>
            <tr>
                <th class="bg-blue-600 text-white px-4 py-3 text-center">Date:</th>
                <td class="px-4 py-3">{{ $schedule ? $schedule->Date : 'N/A' }}</td>
            </tr>
        </tbody>
    </table>

    <!-- Daily Summary -->
    <h2 class="text-xl font-semibold text-center text-gray-700 my-6">Local Postal Items</h2>
    <table class="w-3/4 mx-auto bg-white shadow rounded-lg overflow-hidden mb-8">
        <thead>
            <tr class="bg-blue-700 text-white text-center">
                <th class="py-2 px-4">Item</th>
                <th class="py-2 px-4">Postered</th>
                <th class="py-2 px-4">Delivered</th>
            </tr>
        </thead>
        <tbody>
            @php
    $dailyCount = 0;
@endphp

@foreach($Items as $item)
    @if($item->itemid <= 18)
        @php $dailyCount++; @endphp

        @if($dailyCount == 1)
            <tr>
                <td colspan="3" class="py-2 px-4 font-bold bg-gray-100 text-left">Local</td>
            </tr>
        @elseif($dailyCount == 7)
            <tr>
                <td colspan="3" class="py-2 px-4 font-bold bg-gray-100 text-left">Foreign</td>
            </tr>
        @endif

        <tr class="text-center border-b">
            <td class="py-2 px-4">{{ $item->item_name }}</td>
            <td class="py-2 px-4">
                @foreach($dailyAccepted as $accepted)
                    @if($item->itemid == $accepted->item_id)
                        {{ $accepted->quantity }}
                    @endif
                @endforeach
            </td>
            <td class="py-2 px-4">
                @foreach($dailyDelivered as $delivered)
                    @if($item->itemid == $delivered->item_id)
                        {{ $delivered->quantity }}
                    @endif
                @endforeach
            </td>
        </tr>
    @endif
@endforeach

        </tbody>
    </table>

    <!-- Month Display -->
    <div class="text-center bg-gray-200 p-3 rounded-lg w-fit mx-auto mb-6 text-lg font-semibold">
        Month: {{ $schedule ? \Carbon\Carbon::parse($schedule->Month)->format('Y-m') : 'N/A' }}
    </div>

    <!-- Monthly Summary -->
    <h2 class="text-xl font-semibold text-center text-gray-700 my-6">Monthly Statistics</h2>
    <table class="w-3/4 mx-auto bg-white shadow rounded-lg overflow-hidden mb-12">
        <thead>
            <tr class="bg-blue-700 text-white text-center">
                <th class="py-2 px-4">Item</th>
                <th class="py-2 px-4">Postered</th>
                <th class="py-2 px-4">Delivered</th>
            </tr>
        </thead>
        <tbody>
            @foreach($Items as $item)
                @if($item->itemid > 18)
                    <tr class="text-center border-b">
                        <td class="py-2 px-4">{{ $item->item_name }}</td>
                        <td class="py-2 px-4">
                            @foreach($monthlyAccepted as $maccepted)
                                @if($item->itemid == $maccepted->item_id)
                                    {{ $maccepted->quantity }}
                                @endif
                            @endforeach
                        </td>
                        <td class="py-2 px-4">
                            @foreach($monthlyDelivered as $mdelivered)
                                @if($item->itemid == $mdelivered->item_id)
                                    {{ $mdelivered->quantity }}
                                @endif
                            @endforeach
                        </td>
                    </tr>
                @endif
            @endforeach
        </tbody>
    </table>
   
    <!-- Action Buttons -->
    @if (in_array($userPrevilege, ['subpo', 'controll']))

        <div class="flex justify-center gap-4 mb-8">
            <!-- Update Button -->
            <a href="{{ route('entry.edit', $entry->data_Entry_id) }}" 
               class="bg-blue-900 hover:bg-blue-700 text-white px-4 py-2 rounded shadow">
                Update
            </a>

            <!-- Delete Button -->
            <form action="{{ route('entry.delete', $entry->data_Entry_id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                @csrf
                @method('POST')
                <button type="submit" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded shadow">
                    Delete
                </button>
            </form>
             <button onclick="window.print()" class="ml-2 bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded">
                Print
            </button>

            

            
        </div>
    @endif

    <!-- Alerts -->
    @if(session('success'))
        <script>alert("{{ session('success') }}");</script>
    @endif

    @if(session('error'))
        <script>alert("{{ session('error') }}");</script>
    @endif

</body>
</html>
