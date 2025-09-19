<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
<nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md no-print">
    <!-- Back Button -->
    <button type="button" onclick="history.back()" class="text-white font-bold hover:underline">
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
<div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg">
        <div class="p-6 text-center border-b border-gray-200">
            <h2 class="text-2xl font-bold text-blue-600">Postal Statistics System</h2>
        </div>
        <nav class="mt-6">
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('dsdashboard') }}" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700"> 📮 Daily And Monthly</a>
                </li>
                <li>
                    <a href="/dsPo/dashboard" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">🕹️ Monthly Revenue</a>
                </li>
                {{-- <li>
                    <a href="{{ route('dsPo.dashboard') }}" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">🏢 DS Office</a>
                </li>
                <li>
                    <a href="{{ route('dpmgPo.dashboard') }}" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">🏛️ DPMG Office</a>
                </li>
                <li>
                    <a href="{{ route('island.dashboard') }}" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">🌍 Island</a>
                </li> --}}
                
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto">
        <h1 class="text-3xl font-bold text-blue-800 mb-6 text-center">
    Welcome to {{ $dsOfficeName }} DS Post Office
</h1>

    
        <!-- Example content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

           <div class="bg-gradient-to-r from-blue-600 to-blue-400 text-white p-6 rounded-lg shadow-md hover:from-blue-700 hover:to-blue-500 transition duration-300">
    <div class="flex items-center space-x-2">
        <!-- 🎯 Target Icon: Yellow by default, white on hover -->
        {{-- <svg class="w-6 h-6 text-blue-500 group-hover:text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2m-4-14a10 10 0 100 20 10 10 0 000-20z" />
        </svg> --}}
        <h2 class="text-xl font-semibold text-white-800 group-hover:text-white">Annual Target:</h2>
    </div>

<p class="mt-2 text-2xl text-white group-hover:text-white">Rs. {{ number_format($target, 2) }}</p>
</div>



           
        <div class="bg-gradient-to-r from-green-600 to-green-400 text-white p-6 rounded-lg shadow-md hover:from-green-700 hover:to-green-500 transition duration-300">
    <div class="flex items-center space-x-2">
        <!-- ✅ Check Circle Icon: Yellow default, white on hover -->
        {{-- <svg class="w-6 h-6 text-green-500 group-hover:text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2l4 -4m5 2a9 9 0 11-18 0a9 9 0 0118 0z" />
        </svg> --}}
        <h2 class="text-xl font-semibold text-white-800 group-hover:text-white">Completed Target:</h2>
    </div>

<p class="mt-2 text-2xl text-white group-hover:text-white">Rs. {{ number_format($totalRevenue, 2) }}</p>
</div>

        
           
        <div class="bg-gradient-to-r from-red-600 to-red-400 text-white p-6 rounded-lg shadow-md hover:from-red-700 hover:to-red-500 transition duration-300">
    <div class="flex items-center space-x-2">
        <!-- ⏳ Hourglass Icon (Yellow → White on Hover) -->
        {{-- <svg class="w-6 h-6 text-red-500 group-hover:text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M6 2h12M6 22h12M6 2a6 6 0 016 6v1.5M6 22a6 6 0 006-6v-1.5M6 8.5h12M6 15.5h12" />
        </svg> --}}
        <h2 class="text-xl font-semibold text-white-800 group-hover:text-white">Remaining Target:</h2>
    </div>

<p class="mt-2 text-2xl text-white group-hover:text-white">Rs. {{ number_format($remaining, 2) }}</p>
</div>

        
        <a href="{{ route('dsOffice.entries') }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Monthly Entries Report</h2>
        <p class="text-gray-600 mt-2">Details of Monthly Records</p>
        </div>
        </a>

            <a href="{{ route('ReportDswiseMonthly.Report') }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-xl font-semibold text-gray-800 group-hover:text-white">Total Revenue Monthly Report</h2>
        <p class="text-gray-600 mt-2 group-hover:text-white">Total Revenue item wise monthly</p>
        </div>
        </a>

        <a href="{{ route('ReportDswiseAnnualy.Report') }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-xl font-semibold text-gray-800 group-hover:text-white">Total Revenue Annualy Report</h2>
        <p class="text-gray-600 mt-2 group-hover:text-white">Total Revenue Item wise annualy</p>
        </div>
        </a>
            <a href="{{ route('dsOfficeAnnualReport.entry') }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-xl font-semibold text-gray-800 group-hover:text-white">Annual Report</h2>
        <p class="text-gray-600 mt-2 group-hover:text-white">No of entries of office</p>
        </div>
        </a>

        <a href="{{ route('annual-targets.index') }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-xl font-semibold text-gray-800 group-hover:text-white">Target Entering Form</h2>
        <p class="text-gray-600 mt-2 group-hover:text-white">Annual Target Post offices</p>
        </div>
        </a>
        
        </div>
        {{-- <br>
        <br>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="#" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Monthly Entries</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>
            <a href="#" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Monthly Entry Count</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>
            <a href="#" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Monthly Item Quantity</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>
        </div> --}}
        <div class="mt-10 bg-white p-6 rounded-lg shadow-md max-w-md mx-auto">
    <h2 class="text-xl font-semibold text-center text-gray-800 mb-4">Target Overview</h2>
    <canvas id="targetPieChart" class="mx-auto"></canvas>
</div>
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const target = {{ $target }};
    const completed = {{ $totalRevenue }};
    const remaining = {{ $remaining }};

    const ctx = document.getElementById('targetPieChart').getContext('2d');
    new Chart(ctx, {
        type: 'pie',
        data: {
            labels: ['Completed', 'Remaining'],
            datasets: [{
                label: 'Target Breakdown',
                data: [completed, remaining],
                backgroundColor: ['#1C2A4C', '#facc15'], // Blue and Yellow
                borderColor: ['#1C2A4C', '#facc15'],
                borderWidth: 1
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        color: '#1f2937',
                        font: { size: 14 }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            let value = context.parsed;
                            return 'Rs. ' + value.toLocaleString();
                        }
                    }
                }
            }
        }
    });
</script>
</body>
</html>
