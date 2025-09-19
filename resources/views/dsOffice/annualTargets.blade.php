<!DOCTYPE html>
<html>
<head>
    <title>Annual Targets</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">
    <h2 class="text-2xl font-bold mb-6 text-center">
        {{ $dsOfficeName }} Annual Target for {{ $year }}
    </h2>

    @if(session('success'))
        <div class="mb-4 text-green-600 font-semibold text-center">
            {{ session('success') }}
        </div>
    @endif

    <form action="{{ route('annual-targets.store') }}" method="POST">
        @csrf

        @foreach($postOffices as $controlOfficeId => $group)
            <div class="mb-8">
                <h3 class="text-xl font-semibold mb-3 text-blue-800">
                    Control Office: {{ $group->first()->controlOffice->name ?? 'Unknown' }}
                </h3>

                <div class="overflow-x-auto">
                    <table class="min-w-full bg-white shadow-md rounded mb-4">
                        <thead>
                            <tr class="bg-gray-200 text-gray-700">
                                <th class="py-2 px-4 text-left">Post Office</th>
                                <th class="py-2 px-4 text-left">Target Value (Rs.)</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($group as $office)
                                <tr class="border-b hover:bg-gray-50">
                                    <td class="py-2 px-4">{{ $office->name }}</td>
                                    <td class="py-2 px-4">
                                        <input type="number"
                                               step="0.01"
                                               name="targets[{{ $office->location_id }}]"
                                               value="{{ $targets[$office->location_id]->target_value ?? '' }}"
                                               class="border rounded p-2 w-full">
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endforeach

        <div class="mt-8 text-center">
            <button type="submit" class="bg-blue-600 text-white px-8 py-3 rounded hover:bg-blue-700">
                Save All Targets
            </button>
        </div>
    </form>
</body>
</html>
