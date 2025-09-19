<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revenue Entry Details</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 font-[Poppins] p-0">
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
    @php
        $month = (new DateTime($entry->month))->format('Y F');
    @endphp
<br>
    <h2 class="text-center text-grey-600 text-2xl font-bold mb-6">Revenue Details for: {{ $location }} in {{ $month }}</h2>

    <form action="{{ route('revenue.update', $entry->revenueEntry_id) }}" method="POST">
        @csrf
        <div class="overflow-x-auto">
            <table class="w-full text-center bg-white rounded-lg shadow-md">
                <thead>
                    <tr class="bg-gradient-to-r from-blue-600 to-blue-800 text-white uppercase text-sm">
                        <th class="p-3">Service</th>
                        <th class="p-3">No. Of Items</th>
                        <th class="p-3">Value (Rs. Cents)</th>
                        <th class="p-3">Income %</th>
                        <th class="p-3">Fixed Amount (Rs.)</th>
                        <th class="p-3">Total Income (Rs. Cents)</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($services as $service)
                        <tr class="even:bg-blue-50 hover:bg-blue-100 transition">
                            <td class="p-3">{{ $service->item_Name }}</td>
                            <td class="p-3">
                                <input type="number" name="qty[{{ $service->rItem_id }}]" value="{{ $service->Qty }}"
                                       class="w-24 border border-gray-300 rounded px-2 py-1 text-center quantity"
                                       data-index="{{ $service->rItem_id }}" min="0">
                            </td>
                            <td class="p-3">
                                <input type="number" step="0.01" name="value[{{ $service->rItem_id }}]" value="{{ $service->Bill_Value }}"
                                       class="w-24 border border-gray-300 rounded px-2 py-1 text-center value"
                                       data-index="{{ $service->rItem_id }}">
                            </td>
                            <td class="p-3">{{ $service->percentage }}%</td>
                            <td class="p-3">Rs. {{ number_format($service->fixAmount, 2) }}</td>
                            <td class="p-3 font-semibold text-green-600 income" id="income-{{ $service->rItem_id }}">
                                {{ number_format((($service->Bill_Value * $service->percentage )/ 100) + ($service->Qty * $service->fixAmount), 2) }}
                            </td>
                        </tr>
                    @endforeach
                    <tr class="bg-green-100 font-bold">
                        <td colspan="5" class="p-3 text-right">Total Revenue</td>
                        <td class="p-3 text-green-700" id="total-revenue">0.00</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-semibold px-6 py-2 rounded-full shadow-md transition">
                Update
            </button>
        </div>
    </form>

    <form action="{{ route('revenue.delete', $entry->revenueEntry_id) }}" method="POST" class="mt-4">
        @csrf
        @method('DELETE')
        <button type="submit" class="bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-2 rounded-full shadow-md transition">
            Delete
        </button>
    </form>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            const quantityInputs = document.querySelectorAll(".quantity");
            const valueInputs = document.querySelectorAll(".value");
            const percentages = @json($services->pluck('percentage', 'rItem_id'));
            const fixAmounts = @json($services->pluck('fixAmount', 'rItem_id'));

            function calculateIncome(index) {
                const quantity = parseFloat(document.querySelector(`.quantity[data-index='${index}']`).value) || 0;
                const value = parseFloat(document.querySelector(`.value[data-index='${index}']`).value) || 0;
                const percentage = parseFloat(percentages[index]) || 0;
                const fixedAmount = parseFloat(fixAmounts[index]) || 0;
                const income = ((value * percentage) / 100) + (quantity * fixedAmount);
                document.getElementById(`income-${index}`).textContent = income.toFixed(2);
                updateTotalRevenue();
            }

            function updateTotalRevenue() {
                let total = 0;
                document.querySelectorAll(".income").forEach(cell => {
                    let cleaned = cell.textContent.replace(/,/g, '');
                    total += parseFloat(cleaned) || 0;
                });
                document.getElementById("total-revenue").textContent = total.toFixed(2);
            }

            quantityInputs.forEach(input => {
                input.addEventListener("input", function () {
                    calculateIncome(this.dataset.index);
                });
            });

            valueInputs.forEach(input => {
                input.addEventListener("input", function () {
                    calculateIncome(this.dataset.index);
                });
            });

            updateTotalRevenue();
        });
    </script>
</body>
</html>
