<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Revenue Entry</title>
    <style>
        body {
    font-family: Arial, sans-serif;
    background-color: #f8f9fa;
    margin: 0; /* <-- Remove default browser margin */
}
        table { width: 100%; border-collapse: collapse; background-color: #fff; box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1); }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background-color: #007bff; color: white; font-weight: bold; }
        thead tr:first-child th { background-color: #0056b3; }
        tbody tr:nth-child(even) { background-color: #f2f2f2; }
        tbody tr:hover { background-color: #e9ecef; transition: 0.3s; }
        input, select { width: 100%; padding: 5px; border: 1px solid #ddd; text-align: center; }
        .income { font-weight: bold; text-align: right; }
        .yourDivId { width: 60%; margin-left: 25%; }
        select {
            background-color: #f8f9fa;
            color: #333;
            border: 1px solid #007bff;
            border-radius: 5px;
            padding: 8px;
            font-size: 14px;
            appearance: none;
            background-image: url("data:image/svg+xml;utf8,<svg fill='black' height='16' viewBox='0 0 24 24' width='16' xmlns='http://www.w3.org/2000/svg'><path d='M7 10l5 5 5-5z'/></svg>");
            background-repeat: no-repeat;
            background-position: right 10px center;
            background-size: 16px 16px;
        }
        select:focus {
            outline: none;
            box-shadow: 0 0 0 2px rgba(0, 123, 255, 0.3);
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
            transition: background-color 0.3s ease, transform 0.2s ease;
        }
        button:hover { background-color: #0056b3; transform: scale(1.02); }
        button:active { background-color: #004080; transform: scale(0.98); }
        h1 { text-align: center; }
        .navbar {
    background-color: #2563eb;
    color: white;
    padding: 0.5rem 1rem;
    display: flex;
    align-items: center;
    justify-content: space-between;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    margin: 0; /* <-- Ensure navbar has no margin */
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
    <h1>Monthly Counter Statistics & Revenue Data Form</h1>

    <form action="{{ route('revenue.store') }}" method="POST">
        @csrf
        <input type="hidden" name="user_id" value="{{ $user_id }}">
        <input type="hidden" name="location_id" value="{{ $location_id }}">

        <div class="yourDivId">
            <table>
                <tr><td>DS Division Name:</td><td>{{ $dsLocationName->divsuprtnd_name }}</td></tr>
                <tr>
                    <td>Office Name:</td>
                    <td>
                        <select name="location_id">
                            @foreach($locationsArray as $location)
                                <option value="{{ $location['location_id'] }}" @if($location['location_id'] == $location_id) selected @endif>{{ $location['name'] }}</option>
                            @endforeach
                        </select>
                    </td>
                </tr>
                <tr>
                    <td>Select Month:</td>
                    <td>
                        <select name="month">
                            <option value="{{ now()->format('Y-m-25') }}">{{ now()->format('Y-F') }}</option>
                            <option value="{{ now()->subMonth()->format('Y-m-25') }}">{{ now()->subMonth()->format('Y-F') }}</option>
                        </select>
                    </td>
                </tr>
                <tr><td>Postal Code:</td><td>{{ $postal_code->postal_code }}</td></tr>
            </table>
        </div>

        <br><br>
        <table>
            <thead>
                <tr>
                    <th>Item No</th>
                    <th>Service</th>
                    <th>No. Of Items</th>
                    <th>Value</th>
                    <th>Income Rate</th>
                    <th>Income</th>
                </tr>
            </thead>
            <tbody>
                @php
    $existingDetails = collect($existingDetails);
@endphp

                @foreach($defaultServices as $service)
                    @php
                        $existing = $existingDetails->firstWhere('rItem_id', $service['rItem_id']);
                    @endphp
                    <tr>
                        <td>{{ $service['itemNo'] }}</td>
                        <td>{{ $service['name'] }}</td>
                        <td>
                            <input type="number" class="quantity" data-index="{{ $service['rItem_id'] }}"
                                   name="qty{{ $service['rItem_id'] }}" min="0"
                                   value="{{ $existing ? $existing->Qty : '' }}"
                                   placeholder="{{ $service['name'] }}">
                        </td>
                        <td>
                            <input type="number" step="0.01" class="value" data-index="{{ $service['rItem_id'] }}"
                                   name="value{{ $service['rItem_id'] }}" min="0"
                                   value="{{ $existing ? $existing->Bill_Value : '' }}"
                                   placeholder="{{ $service['name'] }}">
                        </td>
                        <td>
                            <input type="hidden" name="services[{{ $service['rItem_id'] }}][percentage]" value="{{ $service['percentage'] }}">
                            <input type="hidden" name="services[{{ $service['rItem_id'] }}][fixedAmount]" value="{{ $service['fixAmount'] }}">
                            @php
                                $percent = $service['percentage'];
                                $fixed = $service['fixAmount'];
                                $showParts = [];
                                if ($percent > 0) $showParts[] = "{$percent}%";
                                if ($fixed > 0) $showParts[] = "Rs. " . number_format($fixed, 2);
                            @endphp
                            {{ implode(' / ', $showParts) }}
                        </td>
                        <td class="income" id="income-{{ $service['rItem_id'] }}">
    {{ $existing ? number_format($existing->Income, 2) : '0.00' }}
</td>

                    </tr>
                @endforeach
            </tbody>
            <tbody id="optional-services-body"></tbody>
            <tfoot>
                <tr>
                    <td colspan="5" style="text-align: right;"><button type="button" id="add-service-row">➕ Add Optional Service</button> Total Revenue:</td>
                    <td id="total-revenue">0.00</td>
                </tr>
            </tfoot>
        </table>

        <br>
        <button type="submit" name="action" value="submit">Submit</button>
        <button type="submit" name="action" value="draft">Save as Draft</button>

        <br><br>
        <p>I certify that the statistical data provided above is accurate.</p>
        <p>Signature: ___________________________</p>
        <p>Name: ___________________________</p>
        <p>Designation: ___________________________</p>
        <p>Official Seal: ___________________________</p>
    </form>

    <script>
        let rowCount = 0;
        const optionalServices = @json($optionalServices);

        function calculateIncome(index, isOptional = false) {
            let qtyInput, valInput, percent = 0, fixed = 0, income = 0;

            if (isOptional) {
                qtyInput = document.querySelector(`input.optional-qty[data-index='${index}']`);
                valInput = document.querySelector(`input.optional-bill[data-index='${index}']`);
                const select = document.querySelector(`select.optional-service-select[data-index='${index}']`);

                const qty = parseFloat(qtyInput?.value) || 0;
                const val = parseFloat(valInput?.value) || 0;

                if (select && select.selectedOptions[0]) {
                    const selected = select.selectedOptions[0];
                    percent = parseFloat(selected.dataset.percentage) || 0;
                    fixed = parseFloat(selected.dataset.fixedamount) || 0;
                }

                income = ((val * percent) / 100) + (qty * fixed);
                const incomeEl = document.getElementById(`income-extra-${index}`);
                if (incomeEl) incomeEl.textContent = income.toFixed(2);
            } else {
                qtyInput = document.querySelector(`input.quantity[data-index='${index}']`);
                valInput = document.querySelector(`input.value[data-index='${index}']`);

                const qty = parseFloat(qtyInput?.value) || 0;
                const val = parseFloat(valInput?.value) || 0;

                percent = parseFloat(document.querySelector(`input[name='services[${index}][percentage]']`)?.value) || 0;
                fixed = parseFloat(document.querySelector(`input[name='services[${index}][fixedAmount]']`)?.value) || 0;

                income = ((val * percent) / 100) + (qty * fixed);
                const incomeEl = document.getElementById(`income-${index}`);
                if (incomeEl) incomeEl.textContent = income.toFixed(2);
            }

            updateTotalRevenue();
        }

        function updateTotalRevenue() {
            let total = 0;
            document.querySelectorAll('.income').forEach(el => {
                total += parseFloat(el.textContent) || 0;
            });
            document.getElementById('total-revenue').textContent = total.toFixed(2);
        }

        document.querySelectorAll('.quantity, .value').forEach(input => {
            input.addEventListener('input', e => {
                const index = e.target.dataset.index;
                calculateIncome(index, false);
            });
        });

        document.getElementById('add-service-row').addEventListener('click', function () {
            const tbody = document.getElementById('optional-services-body');
            const currentIndex = `opt-${rowCount++}`;
            const row = document.createElement('tr');

            let options = '<option value="">Select</option>';
            optionalServices.forEach(service => {
                options += `<option value="${service.rItem_id}" data-percentage="${service.percentage}" data-fixedamount="${service.fixAmount}">${service.item_Name}</option>`;
            });

            row.innerHTML = `
                <td></td>
                <td>
                    <select class="optional-service-select" name="services[${currentIndex}][rItem_id]" data-index="${currentIndex}">
                        ${options}
                    </select>
                </td>
                <td><input type="number" name="services[${currentIndex}][Qty]" class="optional-qty" data-index="${currentIndex}" min="0" placeholder="Qty"></td>
                <td><input type="number" name="services[${currentIndex}][Bill_Value]" class="optional-bill" data-index="${currentIndex}" step="0.01" placeholder="Value"></td>
                <td id="extra_income_details_${currentIndex}">--</td>
                <td class="income" id="income-extra-${currentIndex}">0.00</td>
            `;

            tbody.appendChild(row);

            row.querySelector(`.optional-service-select`).addEventListener('change', e => {
                const index = e.target.dataset.index;
                const selected = e.target.selectedOptions[0];

                const displayText = [
                    selected.dataset.percentage > 0 ? `${selected.dataset.percentage}%` : '',
                    selected.dataset.fixedamount > 0 ? `Rs. ${parseFloat(selected.dataset.fixedamount).toFixed(2)}` : ''
                ].filter(Boolean).join(' / ');

                document.getElementById(`extra_income_details_${index}`).textContent = displayText || '--';
                calculateIncome(index, true);
            });

            row.querySelector(`.optional-qty`).addEventListener('input', e => {
                calculateIncome(e.target.dataset.index, true);
            });

            row.querySelector(`.optional-bill`).addEventListener('input', e => {
                calculateIncome(e.target.dataset.index, true);
            });
        });

       
    function calculateIncomeForRow(rItemId) {
        const quantity = parseFloat(document.querySelector(`.quantity[data-index="${rItemId}"]`)?.value) || 0;
        const value = parseFloat(document.querySelector(`.value[data-index="${rItemId}"]`)?.value) || 0;

        const percentage = parseFloat(document.querySelector(`input[name="services[${rItemId}][percentage]"]`)?.value) || 0;
        const fixedAmount = parseFloat(document.querySelector(`input[name="services[${rItemId}][fixedAmount]"]`)?.value) || 0;

        // Calculate income
        const income = ((percentage / 100) * value) + (quantity * fixedAmount);

        // Update the income cell
        const incomeCell = document.getElementById(`income-${rItemId}`);
        if (incomeCell) {
            incomeCell.textContent = income.toFixed(2);
        }
    }

    function calculateAllIncomes() {
        document.querySelectorAll('.quantity').forEach(input => {
            const rItemId = input.dataset.index;
            calculateIncomeForRow(rItemId);
        });
    }

    // Recalculate on page load
    window.addEventListener('DOMContentLoaded', calculateAllIncomes);

    // Recalculate on input change
    document.querySelectorAll('.quantity, .value').forEach(input => {
        input.addEventListener('input', (e) => {
            const rItemId = e.target.dataset.index;
            calculateIncomeForRow(rItemId);
        });
    });


    </script>
</body>
</html>
