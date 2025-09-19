<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>තැපැල් සංඛ්‍යාලේඛන - Entry Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 p-0">

<nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md">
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

    <h2 class="text-2xl font-bold text-center my-6 text-grey-800">Postal Items Entry Details</h2>

    <form action="{{ route('entry.update', ['data_Entry_id' => $entry->data_Entry_id]) }}" method="POST" class="max-w-4xl mx-auto space-y-8">
        @csrf

        <!-- Summary Info Table -->
        <table class="w-full bg-white shadow-md rounded-lg overflow-hidden">
            <tbody>
                <tr class="border-b">
                    <th class="bg-blue-600 text-white p-3 text-center w-1/3">Sub PO:</th>
                    <td class="p-3">{{ $location_name }}</td>
                </tr>
                <tr class="border-b">
                    <th class="bg-blue-600 text-white p-3 text-center">DS Office:</th>
                    <td class="p-3">{{ $dsname }}</td>
                </tr>
                <tr>
                    <th class="bg-blue-600 text-white p-3 text-center">Date:</th>
                    <td class="p-3">{{ $schedule ? $schedule->Date : 'N/A' }}</td>
                </tr>
            </tbody>
        </table>

        <!-- Local Items Table -->
        <div>
            <h2 class="text-xl font-semibold text-center text-gray-700 my-4">Local Postal Items</h2>
            <div class="overflow-x-auto">
                <table class="w-full bg-white rounded-lg shadow overflow-hidden">
                    <thead class="bg-blue-700 text-white text-center">
                        <tr>
                            <th class="p-3">Item</th>
                            <th class="p-3">Postered</th>
                            <th class="p-3">Delivered</th>
                            <th class="p-3">Delivered (Intl)</th>
                            <th class="p-3">Postered (Intl)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($Items as $item)
                            @if($item->itemid > 12) @continue @endif
                            <tr class="border-b text-center">
                                <td class="p-2">{{ $item->item_name }}</td>

                                <!-- Posted -->
                                <td class="p-2">
                                    @php
                                        $quantity = 0;
                                        foreach($dailyAccepted as $accepted) {
                                            if($item->itemid == $accepted->item_id) {
                                                $quantity = $accepted->quantity;
                                                break;
                                            }
                                        }
                                    @endphp
                                    <input type="number" name="{{ $item->itemid }}A" value="{{ $quantity }}" class="w-full border border-gray-300 rounded p-2">
                                </td>

                                <!-- Delivered -->
                                <td class="p-2">
                                    @php
                                        $quantity = 0;
                                        foreach($dailyDelivered as $delivered) {
                                            if($item->itemid == $delivered->item_id) {
                                                $quantity = $delivered->quantity;
                                                break;
                                            }
                                        }
                                    @endphp
                                    <input type="number" name="{{ $item->itemid }}D" value="{{ $quantity }}" class="w-full border border-gray-300 rounded p-2">
                                </td>

                                <!-- Delivered (Intl) -->
                                @if($item->itemid >= 7 && $item->itemid <= 12)
                                    <td class="p-2">
                                        @php
                                            $quantity = 0;
                                            foreach($dailyDelivered as $delivered) {
                                                if($item->itemid + 6 == $delivered->item_id) {
                                                    $quantity = $delivered->quantity;
                                                    break;
                                                }
                                            }
                                        @endphp
                                        <input type="number" name="{{ $item->itemid + 6 }}D" value="{{ $quantity }}" class="w-full border border-gray-300 rounded p-2">
                                    </td>
                                    <td class="p-2">
                                        @php
                                            $quantity = 0;
                                            foreach($dailyAccepted as $accepted) {
                                                if($item->itemid + 6 == $accepted->item_id) {
                                                    $quantity = $accepted->quantity;
                                                    break;
                                                }
                                            }
                                        @endphp
                                        <input type="number" name="{{ $item->itemid + 6 }}A" value="{{ $quantity }}" class="w-full border border-gray-300 rounded p-2">
                                    </td>
                                @else
                                    <td class="p-2 text-gray-400">-</td>
                                    <td class="p-2 text-gray-400">-</td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Month Display -->
        <div class="text-center bg-gray-200 p-3 rounded-lg w-fit mx-auto text-lg font-semibold">
            Month: {{ $schedule ? \Carbon\Carbon::parse($schedule->Month)->format('Y-m') : 'N/A' }}
        </div>

        <!-- Monthly Summary -->
        <div>
            <h2 class="text-xl font-semibold text-center text-gray-700 my-4">Monthly Statistics</h2>
            <div class="overflow-x-auto">
                <table class="w-full bg-white rounded-lg shadow overflow-hidden">
                    <thead class="bg-blue-700 text-white text-center">
                        <tr>
                            <th class="p-3">Item</th>
                            <th class="p-3">Postered</th>
                            <th class="p-3">Delivered</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($Items as $item)
                            @if($item->itemid < 19) @continue @endif
                            <tr class="border-b text-center">
                                <td class="p-2">{{ $item->item_name }}</td>

                                <!-- Postered -->
                                <td class="p-2">
                                    @php
                                        $quantity = 0;
                                        foreach($monthlyAccepted as $maccepted) {
                                            if($item->itemid == $maccepted->item_id) {
                                                $quantity = $maccepted->quantity;
                                                break;
                                            }
                                        }
                                    @endphp
                                    <input type="number" name="{{ $item->itemid }}A" value="{{ $quantity }}" class="w-full border border-gray-300 rounded p-2">
                                </td>

                                <!-- Delivered -->
                                <td class="p-2">
                                    @php
                                        $quantity = 0;
                                        foreach($monthlyDelivered as $mdelivered) {
                                            if($item->itemid == $mdelivered->item_id) {
                                                $quantity = $mdelivered->quantity;
                                                break;
                                            }
                                        }
                                    @endphp
                                    <input type="number" name="{{ $item->itemid }}D" value="{{ $quantity }}" class="w-full border border-gray-300 rounded p-2">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Submit Button -->
        <div class="text-center mt-8">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
                Update
            </button>
        </div>
    </form>
    @if(session('success'))
    <div id="successAlert" class="fixed top-5 right-5 bg-green-600 text-white px-6 py-3 rounded shadow-lg z-50">
        {{ session('success') }}
    </div>

    <script>
        setTimeout(() => {
            const alert = document.getElementById('successAlert');
            if (alert) {
                alert.remove();
            }
        }, 3000); // 3 seconds
    </script>
@endif

</body>
</html>
