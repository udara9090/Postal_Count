<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DailySchedule;
use Illuminate\Support\Facades\DB;
use App\Models\EntrySummary;
use App\Models\DailyAccepted;
use App\Models\DailyDelivered;
use App\Models\MonthlyAccepted;
use App\Models\MonthlyDelivered;


class DateEnterController extends Controller
{
    public function index()
    {
        $schedules = DailySchedule::orderBy('daily_schedule_id', 'asc')->get();
        return view('dateEnter', compact('schedules'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'Date' => 'required|date',
            'Month' => 'required|date',
        ]);

        DB::table('daily_schedule')->insert([
            'Date' => $request->Date,
            'Month' => $request->Month,
        ]);

        return redirect()->back();
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'Date' => 'required|date',
            'Month' => 'required|date',
        ]);

        $schedule = DailySchedule::findOrFail($id);
        $schedule->update([
            'Date' => $request->Date,
            'Month' => $request->Month,
        ]);

        return redirect()->back()->with('success', 'Entry updated successfully!');
    }

    // public function destroy($id)
    // {
    //     DailySchedule::destroy($id);
    //     return redirect()->back()->with('success', 'Entry deleted successfully!');
    // }

    public function edit($id)
    {
        // Fetch data entry summary record
        $dataEntry = EntrySummary::findOrFail($id);

        // Fetch related data from other tables
        $dailyAccepted = DailyAccepted::where('data_Entry_id', $id)->get();
        $dailyDelivered = DailyDelivered::where('data_Entry_id', $id)->get();
        $monthlyAccepted = MonthlyAccepted::where('data_Entry_id', $id)->get();
        $monthlyDelivered = MonthlyDelivered::where('data_Entry_id', $id)->get();

        // Fetch location and control office details
        $location = EntrySummary::where('data_Entry_id', $dataEntry->location_id)->first();
       
        return view('update_entry', compact(
            'dataEntry',
            'dailyAccepted',
            'dailyDelivered',
            'monthlyAccepted',
            'monthlyDelivered',
            'location',
            
        ));
    }

    public function updatedata(Request $request, $id)
{
    $dataEntry = EntrySummary::findOrFail($id);
    $dataEntry->location_id = $request->location_id;
    $dataEntry->save();

    // Update daily accepted details
    foreach ($request->daily_accepted as $item_id => $quantity) {
        DailyAccepted::where('data_Entry_id', $id)->where('item_id', $item_id)
            ->update(['quantity' => $quantity]);
    }

    // Update daily delivered details
    foreach ($request->daily_delivered as $item_id => $quantity) {
        DailyDelivered::where('data_Entry_id', $id)->where('item_id', $item_id)
            ->update(['quantity' => $quantity]);
    }

    // Update monthly accepted details
    foreach ($request->daily_delivered as $item_id => $quantity) {
        MonthlyAccepted::where('data_Entry_id', $id)->where('item_id', $item_id)
            ->update(['quantity' => $quantity]);
    }

    // Update monthly delivered details
    foreach ($request->daily_delivered as $item_id => $quantity) {
        MonthlyDelivered::where('data_Entry_id', $id)->where('item_id', $item_id)
            ->update(['quantity' => $quantity]);
    }

    return redirect()->back()->with('success', 'Data updated successfully!');
}

}
