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
<div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg">
        <div class="p-6 text-center border-b border-gray-200">
            <h2 class="text-2xl font-bold text-blue-600">Postal Statistics System</h2>
        </div>
        <nav class="mt-6">
            <ul class="space-y-2">
                <li>
    <a href="controlPoDashboard" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">
        📮 Daily And Monthly 
    </a>
</li>
<li>
    <a href="/controlPo/dashboard" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">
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
        <h1 class="text-3xl font-bold text-blue-800 mb-6 text-center">Welcome to {{$controlPoName}} Control Office</h1>

        <a href="{{ route('table1.index',['id' => $controlPoId,]) }}" class="block w-64 transform transition duration-300 hover:scale-105 ml-auto mr-auto ">
        <div class="bg-gradient-to-r from-blue-600 to-blue-400 text-white p-6 rounded-lg shadow-md hover:from-blue-700 hover:to-blue-500 transition duration-300">
        <h2 class="text-lg font-semibold text-white-800">Add Details</h2>
        <p class="text-gray-white mt-2">Add your</p>
        </div>
        </a>
        <br>
        <br>
        <!-- Example content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <a href="{{ route('co.report',['id'=>$controlPoId,'userPrevilege'=>$userPrevilege]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Daily Entries Report</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>

            <a href="{{ route('cosummary.page',['id'=>$controlPoId]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Daily Entry Count Report</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>
            <a href="{{ route('controllPoSummaryReport',['id'=>$controlPoId]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Daily Item Quantity Report</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>

        </div>
        <br>
      
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="{{ route('co.reportMonthly',['id'=>$controlPoId,'userPrevilege'=>$userPrevilege]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Monthly Entries Report</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>
            <a href="{{ route('cosummary.monthly',['id'=>$controlPoId]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Monthly Entry Count Report</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>
            <a href="{{ route('controllPoSummaryReportMonthly',['id'=>$controlPoId]) }}" class="block transform transition duration-300 hover:scale-105">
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
