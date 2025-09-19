<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-cover bg-center font-sans" >

<div class="flex h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white shadow-lg">
        <div class="p-6 text-center border-b border-gray-200">
            <h2 class="text-2xl font-bold text-blue-600">Postal Statistics</h2>
        </div>
        <nav class="mt-6">
            <ul class="space-y-2">
                <li>
                    <a href="{{ route('subPoSummary.dashboard') }}" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">Summary Details</a>
                </li>
                <li>
                    <a href="{{ route('subPo.dashboard') }}" class="block px-6 py-3 text-gray-700 hover:bg-blue-100 hover:text-blue-700">Reports</a>
                </li>
               
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8 overflow-y-auto">
        <h1 class="text-3xl  text-gray-800 mb-6 text-center">
    Welcome to {{ $subPoName }} Sub Post Office
</h1>


        <!-- Example content -->
        <br>
        
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50 ">
        <h2 class="text-xl font-semibold text-gray-800">Annual Target:</h2>
        <p class="text-blue-600 mt-2 text-2xl ">Rs.{{ $target }}</p>

        </div>
           
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50 ">
        <h2 class="text-xl font-semibold text-gray-800">Completed Target:</h2>
        <p class="text-green-600 mt-2 text-2xl ">Rs. {{ $totalRevenue }}</p>


        </div>
        
           
        <div class="bg-white p-6 rounded-lg shadow-md hover:bg-blue-50 ">
        <h2 class="text-xl font-semibold text-gray-800">Remaining Target:</h2>
        <p class="text-red-600 mt-2 text-2xl ">Rs. {{ $remaining }}</p>
        </div>
        

        </div>
        
    </main>
</div>

</body>
</html>
