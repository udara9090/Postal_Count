<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use App\Models\DailySchedule;



class IslandReports extends Controller
{
    public function generateAnnualOnedayReport(Request $request)
{
    $currentYear = now()->year;
    $selectedYear = $request->input('year', $currentYear); // ✅ selected year
    $availableYears = range($currentYear, $currentYear - 4); // ✅ dropdown years

    $locationId = $request->input('location_id');
    $startMonth = $request->input('from_month', 1);
    $endMonth = $request->input('to_month', 12);

    $items = DB::table('items')
    ->where('itemid', '<', 19)
    ->get();


    $totalOffices = DB::table('locations')
        ->when($locationId, fn($q) => $q->where('location_id', $locationId))
        ->count();

    $report = [];

    for ($monthNumber = $startMonth; $monthNumber <= $endMonth; $monthNumber++) {
        $monthName = Carbon::create()->month($monthNumber)->format('F');

        $scheduleIds = DB::table('daily_schedule')
            ->whereYear('Date', $selectedYear) // ✅ use selected year
            ->whereMonth('Date', $monthNumber)
            ->pluck('daily_schedule_id');

        $entrySummaries = DB::table('data_entry_summary')
            ->whereIn('daily_Date_id', $scheduleIds)
            ->where('status', 'Completed')
            ->when($locationId, fn($q) => $q->where('location_id', $locationId))
            ->get();

        $entryIds = $entrySummaries->pluck('data_Entry_id');

        $received = $entrySummaries->pluck('location_id')->unique()->count();
        $percentage = $totalOffices > 0 ? round(($received / $totalOffices) * 100, 2) : 0;

        $monthData = [
            'month' => $monthName,
            'received' => $received,
            'percentage' => $percentage,
        ];

        foreach ($items as $item) {
            $postedQty = DB::table('daily_accepted_details')
                ->whereIn('data_Entry_id', $entryIds)
                ->where('item_id', $item->itemid)
                ->sum('quantity');

            $deliveredQty = DB::table('daily_delivered_details')
                ->whereIn('data_Entry_id', $entryIds)
                ->where('item_id', $item->itemid)
                ->sum('quantity');

            $monthData["posted_{$item->itemid}"] = $postedQty;
            $monthData["delivered_{$item->itemid}"] = $deliveredQty;
        }

        $report[] = $monthData;
    }

    return view('islandCount/islandAnnualOnedayCount', [
        'report' => $report,
        'items' => $items,
        'year' => $selectedYear, // ✅ pass selected year
        'availableYears' => $availableYears,
        'startMonth' => $startMonth,
        'endMonth' => $endMonth,
        'totalOffices' => $totalOffices,
    ]);
}

// //->map(function ($id) {
//         return $id + 1;



public function generateAnnualMonthlyReport(Request $request)
{
    $currentYear = now()->year;
    $selectedYear = $request->input('year', $currentYear); // ✅ selected year
    $availableYears = range($currentYear, $currentYear - 4); // ✅ dropdown years

    $locationId = $request->input('location_id');
    $startMonth = $request->input('from_month', 1);
    $endMonth = $request->input('to_month', 12);

    $items = DB::table('items')
    ->where('itemid', '>', 18)
    ->get();


    $totalOffices = DB::table('locations')
        ->when($locationId, fn($q) => $q->where('location_id', $locationId))
        ->count();

    $report = [];

    for ($monthNumber = $startMonth; $monthNumber <= $endMonth; $monthNumber++) {
        $monthName = Carbon::create()->month($monthNumber)->format('F');

        $scheduleIds = DB::table('daily_schedule')
            ->whereYear('Date', $selectedYear) // ✅ use selected year
            ->whereMonth('Date', $monthNumber)
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id + 1;
            });

        $entrySummaries = DB::table('data_entry_summary')
            ->whereIn('daily_Date_id', $scheduleIds)
            ->where('status', 'Completed')
            ->when($locationId, fn($q) => $q->where('location_id', $locationId))
            ->get();

        $entryIds = $entrySummaries->pluck('data_Entry_id');

        $received = $entrySummaries->pluck('location_id')->unique()->count();
        $percentage = $totalOffices > 0 ? round(($received / $totalOffices) * 100, 2) : 0;

        $monthData = [
            'month' => $monthName,
            'received' => $received,
            'percentage' => $percentage,
        ];

        foreach ($items as $item) {
            $postedQty = DB::table('monthly_accepted_details')
                ->whereIn('data_Entry_id', $entryIds)
                ->where('item_id', $item->itemid)
                ->sum('quantity');

            $deliveredQty = DB::table('monthly_delivered_details')
                ->whereIn('data_Entry_id', $entryIds)
                ->where('item_id', $item->itemid)
                ->sum('quantity');

            $monthData["posted_{$item->itemid}"] = $postedQty;
            $monthData["delivered_{$item->itemid}"] = $deliveredQty;
        }

        $report[] = $monthData;
    }

    return view('islandCount/islandAnnualMonthlyCount', [
        'report' => $report,
        'items' => $items,
        'year' => $selectedYear, // ✅ pass selected year
        'availableYears' => $availableYears,
        'startMonth' => $startMonth,
        'endMonth' => $endMonth,
        'totalOffices' => $totalOffices,
    ]);
}

public function generateAnnualOnedayDswiseReport(Request $request)
{
    $currentYear = now()->year;
    $selectedYear = $request->input('year', $currentYear); // ✅ selected year
    $availableYears = range($currentYear, $currentYear - 4); // ✅ dropdown years

    $locationId = $request->input('location_id');

    $items = DB::table('items')
        ->where('itemid', '<', 19)
        ->get();

    // ✅ Fetch all DS Offices
    $dsOffices = DB::table('divsuprtnds')->get();
    $totalOffices = $dsOffices->count();

    $report = [];

    foreach ($dsOffices as $ds) {
        // ✅ Get all entry summaries for this DS in selected year
        $entrySummaries = DB::table('data_entry_summary')
            ->where('divsuprtnd_id', $ds->divsuprtnd_id)
            ->where('status', 'Completed')
            ->whereYear('created_at', $selectedYear)
            ->when($locationId, fn($q) => $q->where('location_id', $locationId))
            ->get();

        $entryIds = $entrySummaries->pluck('data_Entry_id');

        $received = $entrySummaries->pluck('location_id')->unique()->count();
        $percentage = $totalOffices > 0 ? round(($received / $totalOffices) * 100, 2) : 0;

        $dsData = [
            'ds_name' => $ds->divsuprtnd_name,
            'received' => $received,
            'percentage' => $percentage,
        ];

        foreach ($items as $item) {
            $postedQty = DB::table('daily_accepted_details')
                ->whereIn('data_Entry_id', $entryIds)
                ->where('item_id', $item->itemid)
                ->sum('quantity');

            $deliveredQty = DB::table('daily_delivered_details')
                ->whereIn('data_Entry_id', $entryIds)
                ->where('item_id', $item->itemid)
                ->sum('quantity');

            $dsData["posted_{$item->itemid}"] = $postedQty;
            $dsData["delivered_{$item->itemid}"] = $deliveredQty;
        }

        $report[] = $dsData;
    }

    return view('islandCount/islandAnnualOnedayDswise', [
        'report' => $report,
        'items' => $items,
        'year' => $selectedYear,
        'availableYears' => $availableYears,
        'totalOffices' => $totalOffices,
    ]);
}

}
