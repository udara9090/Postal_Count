<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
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
<div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg">
        <div class="p-6 text-center border-b border-gray-200">
            <h2 class="text-2xl font-bold text-blue-600">Postal Statistics System</h2>
        </div>
        <nav class="mt-6">
            <ul class="space-y-2">
                <li>
    <a href="subPodashboard" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">
        📮 Daily And Monthly 
    </a>
</li>
<li>
    <a href="/subPo/dashboard" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">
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
       <h1 class="text-3xl font-bold text-blue-800 mb-6 text-center">Welcome to {{$subPoName}}</h1>
        
       <a href="{{ route('table1.index', ['id' => $subPoId]) }}" 
   class="block w-64 transform transition duration-300 hover:scale-105 ml-auto mr-auto ">
   @if(session('already_submitted'))
    <div class="max-w-xl mx-auto bg-red-100 text-red-800 border border-red-300 rounded p-4 mb-6 text-center">
        ⚠️ You have already submitted data for this month.
    </div>
@endif

    <div class="bg-gradient-to-r from-blue-600 to-blue-400 text-white p-6 rounded-lg shadow-md hover:from-blue-700 hover:to-blue-500 transition duration-300">
        <h2 class="text-lg font-semibold text-white-800">Add Details</h2>
        <p class="text-white-600 mt-2">Add your Record</p>
    </div>
</a>

        <br>
        <br>
        


        <!-- Example content -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        <a href="{{ route('subpo.report',['id' => $subPoId,'userPrevilege' => $userPrevilege]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Daily Entries</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>

            <a href="{{ route('subpo.summary',['id' => $subPoId]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Daily Entry Count</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>
            <a href="{{ route('subPoSummaryReport',['id' => $subPoId]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Daily Item Quantity</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>

        </div>
        <br>
       
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="{{ route('subpo.monthly',['id' => $subPoId,'userPrevilege' => $userPrevilege]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Monthly Entries</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>
            <a href="{{ route('subpo.summarymonthlyqty',['id' => $subPoId]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Monthly Entry Count</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>
            <a href="{{ route('subPoSummaryReportMonthly',['id' => $subPoId]) }}" class="block transform transition duration-300 hover:scale-105">
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50">
        <h2 class="text-lg font-semibold text-gray-800">Monthly Item Quantity</h2>
        <p class="text-gray-600 mt-2">Details of Daily Records</p>
        </div>
        </a>

        
        </div>
    </main>
</div>

</body>
</html>
