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
    <a href="dpmgDashboard" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">
        📮 Daily And Monthly
    </a>
</li>
<li>
    <a href="/dpmg/dashboard" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">
        🕹️ Monthly Revenue
    </a>
</li>
{{-- <li>
    <a href="dsdashboard" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">
        🏢 DS Office
    </a>
</li>
<li>
    <a href="dpmgDashboard" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">
        🏛️ DPMG Office
    </a>
</li>
<li>
    <a href="islandWideDashboard" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">
        🌍 Island Reports
    </a>
</li> --}}
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto">
        <h1 class="text-3xl font-bold text-blue-800 mb-6 text-center">Welcome to {{$dpmg_name}}</h1>

        <!-- Example content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <a href="{{ route('dpmg.Dailyreport',['id'=>$dpmg_id,'userPrevilege'=>$userPrevilege]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Daily Entries Report</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>

            <a href="{{ route('dpmg.DailySummaryreport',['id'=>$dpmg_id]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Daily Entry Count Report</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>
            <a href="{{ route('dpmgPoSummaryReport',['id'=>$dpmg_id]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Daily Item Quantity Report</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>

        </div>
        <br>
        <br>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="{{ route('dpmg.Monthlyreport',['id'=>$dpmg_id]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Monthly Entries Report</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>
            <a href="{{ route('dpmg.MonthlyreportSummary',['id'=>$dpmg_id]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Monthly Entry Count Report</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>
            <a href="{{ route('dpmgPoSummaryMonthlyReport',['id'=>$dpmg_id]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Monthly Item Quantity Report</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>
        </div>
    </main>
</div>

</body>
</html>
