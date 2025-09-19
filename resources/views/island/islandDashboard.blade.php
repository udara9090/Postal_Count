<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
<nav class="bg-blue-600 text-white px-4 py-2 flex items-center justify-between shadow-md no-print">
    <button type="button" onclick="history.back()" class="text-white font-bold hover:underline">← Back</button>
    <form method="POST" action="">
        @csrf
        <button type="submit" class="bg-white text-blue-600 font-semibold px-4 py-1 rounded hover:bg-blue-100 shadow-sm">Logout</button>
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
                    <a href="{{ route('islandWideDashboard') }}" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">📮 Daily And Monthly</a>
                </li>
                <li>
                    <a href="/island/dashboard" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">🕹️ Monthly Revenue</a>
                </li>
                {{-- <li>
                    <a href="{{ route('dsPo.dashboard') }}" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">DS Office</a>
                </li>
                <li>
                    <a href="{{ route('dpmgPo.dashboard') }}" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">DPMG Office</a>
                </li>
                <li>
                    <a href="{{ route('island.dashboard') }}" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">Island</a>
                </li> --}}
                
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto">
        <h1 class="text-3xl font-bold text-blue-800 mb-6 text-center">
    Welcome to Planning section
</h1>

    
        <!-- Example content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <a href="{{ route('islandReportDswiseMonthly.Report') }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50 hover:bg-[#1C2A4C] transition duration-300">
        <h2 class="text-lg font-semibold text-gray-800 group-hover:text-white">Island Monthly </h2>
        <p class="text-gray-600 mt-2 group-hover:text-white">DS Office wise</p>
        </div>
        </a>

            <a href="{{ route('islandReportDswiseAnnual.Report') }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50 hover:bg-[#1C2A4C] transition duration-300">
        <h2 class="text-lg font-semibold text-gray-800 group-hover:text-white">Island Annualy</h2>
        <p class="text-gray-600 mt-2 group-hover:text-white">DS Office wise</p>
        </div>
        </a>

        <a href="{{ route('postoffice.data.report') }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50 hover:bg-[#1C2A4C] transition duration-300">
        <h2 class="text-lg font-semibold text-gray-800 group-hover:text-white">DS Data Entry</h2>
        <p class="text-gray-600 mt-2 group-hover:text-white">DS offices</p>
        </div>
        </a>

        <a href="{{ route('revenue.report') }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50 hover:bg-[#1C2A4C] transition duration-300">
        <h2 class="text-lg font-semibold text-gray-800 group-hover:text-white">Annual Report (Quarter)</h2>
        <p class="text-gray-600 mt-2 group-hover:text-white">Islandwide offices</p>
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
    </main>
</div>

</body>
</html>
