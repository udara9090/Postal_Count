<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daily Schedule</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h2>Daily Schedule</h2>

@if (session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Date</th>
            <th>Month</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($schedules as $schedule)
        <tr>
            <form method="POST" action="{{ url('daily-schedule/update/' . $schedule->daily_schedule_id) }}">
                @csrf
                @method('PUT')  {{-- ✅ Corrected Method --}}
                <td>
                    <input type="date" name="Date" value="{{ $schedule->Date }}" class="form-control" required>
                </td>
                <td>
                    <input type="date" name="Month" value="{{ $schedule->Month }}" class="form-control" required>
                </td>
                <td>
                    <button type="submit" class="btn btn-primary btn-sm">Update</button>
                </td>
            </form>
            {{-- <td>
                <form method="POST" action="{{ url('daily-schedule/delete/' . $schedule->daily_schedule_id) }}">
                    @csrf
                    @method('DELETE') 
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?')">Delete</button>
                </form>
            </td> --}}
            
        </tr>
        @endforeach
    </tbody>
</table>

{{-- <h3>Add New Entry</h3>
<form method="POST" action="{{ url('daily-schedule-store') }}">
    @csrf
    <div class="row">
        <div class="col-md-4">
            <input type="date" name="Date" class="form-control" required>
        </div>
        <div class="col-md-4">
            <input type="date" name="Month" class="form-control" required>
        </div>
        <div class="col-md-4">
            <button type="submit" class="btn btn-success">Add</button>
        </div>
    </div>
</form> --}}

</body>
</html>
