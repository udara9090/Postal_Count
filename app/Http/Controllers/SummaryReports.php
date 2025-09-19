<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\DailySchedule;
use App\Models\Divsuprtnds;
use App\Models\Item;
use App\Models\EntrySummary;
use App\Models\Locations;
use App\Models\DPMG;

class SummaryReports extends Controller
{

public function subPoSummaryReport(Request $request,$id)
{

    // Get the logged-in user's location_id (assumed to be sub post office)
    $locationId = $id; // ✅ replace with actual field if different

    $postOfficeName = Locations::where('location_id', $locationId)->value('name');

    // Get all available months
    $months = DailySchedule::distinct()
        ->orderBy('Date')
        ->pluck('Date')
        ->map(function ($month) {
            return \Carbon\Carbon::parse($month)->format('Y-m');
        })
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
        ->values();

    // These will be empty by default
    $dailyAcceptedMap = $monthlyAcceptedMap = $dailyDeliveredMap = $monthlyDeliveredMap = [];

    if ($request->filled(['start_month', 'end_month'])) {
        $startMonth = $request->start_month . '-01';
        $endMonth = \Carbon\Carbon::parse($request->end_month . '-01')->endOfMonth()->format('Y-m-d');

        // Get daily schedule IDs within range
        $dailyDateIds = DailySchedule::whereBetween('Date', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id');

            // dd($dailyDateIds);

        // Get related entry summary IDs
        $dataEntryIds = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->where('location_id', $locationId)
            ->pluck('data_Entry_id');
            //dd($dataEntryIds);

        // Daily Accepted
        $dailyAcceptedMap = DB::table('daily_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

            // dd($dailyAcceptedMap);

        // Monthly Accepted
        $monthlyAcceptedMap = DB::table('monthly_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        // Daily Delivered
        $dailyDeliveredMap = DB::table('daily_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        // Monthly Delivered
        $monthlyDeliveredMap = DB::table('monthly_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();
    }

    // Get post office name for display
    $postOffice = Locations::find($locationId);
    $locationName = $postOffice ? $postOffice->name : 'Unknown';

    return view('SummaryCountReports/subPoSummaryCountReport', compact(
        'months',
        'dailyAcceptedMap',
        'monthlyAcceptedMap',
        'dailyDeliveredMap',
        'monthlyDeliveredMap',
        'locationName',
        'postOfficeName',
        'locationId',
        ))->with([
    'start_month' => $request->start_month,
    'end_month' => $request->end_month,
    ]);
}

public function subPoSummaryReportMonthly(Request $request,$id)
{

    // Get the logged-in user's location_id (assumed to be sub post office)
    $locationId = $id; // ✅ replace with actual field if different

    $postOfficeName = Locations::where('location_id', $locationId)->value('name');

    // Get all available months
    $months = DailySchedule::distinct()
        ->orderBy('Date')
        ->pluck('Date')
        ->map(function ($month) {
            return \Carbon\Carbon::parse($month)->format('Y-m');
        })
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
        ->values();

    // These will be empty by default
    $dailyAcceptedMap = $monthlyAcceptedMap = $dailyDeliveredMap = $monthlyDeliveredMap = [];

    if ($request->filled(['start_month', 'end_month'])) {
        $startMonth = $request->start_month . '-01';
        $endMonth = \Carbon\Carbon::parse($request->end_month . '-01')->endOfMonth()->format('Y-m-d');

        // Get daily schedule IDs within range
        $dailyDateIds = DailySchedule::whereBetween('Date', [$startMonth, $endMonth])
        ->pluck('daily_schedule_id')
        ->map(function ($id) {
            return $id + 1;
        });

            // dd($dailyDateIds);

        // Get related entry summary IDs
        $dataEntryIds = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->where('location_id', $locationId)
            ->pluck('data_Entry_id');
            //dd($dataEntryIds);

        // Daily Accepted
        $dailyAcceptedMap = DB::table('daily_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

            // dd($dailyAcceptedMap);

        // Monthly Accepted
        $monthlyAcceptedMap = DB::table('monthly_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        // Daily Delivered
        $dailyDeliveredMap = DB::table('daily_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        // Monthly Delivered
        $monthlyDeliveredMap = DB::table('monthly_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();
    }

    // Get post office name for display
    $postOffice = Locations::find($locationId);
    $locationName = $postOffice ? $postOffice->name : 'Unknown';

    return view('SummaryCountReports/subPoSummaryCountReportMonthly', compact(
        'months',
        'dailyAcceptedMap',
        'monthlyAcceptedMap',
        'dailyDeliveredMap',
        'monthlyDeliveredMap',
        'locationName',
        'postOfficeName',
        'locationId'
        ))->with([
    'start_month' => $request->start_month,
    'end_month' => $request->end_month,
    ]);
}


public function controllPoSummaryReport(Request $request,$id)
{
    $months = DailySchedule::distinct()
    ->orderBy('Date')
    ->pluck('Date')
    ->map(function ($month) {
        return \Carbon\Carbon::parse($month)->format('Y-m');
    })
    ->unique()
    ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
    ->values();

    // ✅ Replace hardcoded ID with logged-in user's control_office_id
    $locationId = $id; // Adjust this as needed
    // dd($locationId);

    $locationName = Locations::where('location_id', $locationId)->value('name');

    $postOffices = Locations::select('location_id', 'name')
        ->where('control_postoffice_id', $locationId)
        ->orderBy('name', 'asc')
        ->get();

    // Same as before...
    $dailyAcceptedMap = $monthlyAcceptedMap = $dailyDeliveredMap = $monthlyDeliveredMap = [];
    $startMonth = null;
    $endMonth = null;


    if ($request->filled(['start_month', 'end_month', 'post_office_id'])) {
        $startMonth = $request->start_month . '-01';
        $endMonth = \Carbon\Carbon::parse($request->end_month . '-01')->endOfMonth()->format('Y-m-d');
        $postOfficeId = $request->post_office_id;

        $dailyDateIds = DailySchedule::whereBetween('Date', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id');

        $dataEntryIds = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->where('location_id', $postOfficeId)
            ->pluck('data_Entry_id');

        $dailyAcceptedMap = DB::table('daily_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $monthlyAcceptedMap = DB::table('monthly_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $dailyDeliveredMap = DB::table('daily_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $monthlyDeliveredMap = DB::table('monthly_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();
    }

    return view('SummaryCountReports/controllPoSummaryCountReport', compact(
        'months',
        'postOffices',
        'dailyAcceptedMap',
        'monthlyAcceptedMap',
        'dailyDeliveredMap',
        'monthlyDeliveredMap',
        'locationName',
        'locationId',
        'startMonth',
        'endMonth'
         // Pass the control
    ));
}

public function controllPoSummaryReportMonthly(Request $request,$id)
{
    $months = DailySchedule::distinct()
    ->orderBy('Date')
    ->pluck('Date')
    ->map(function ($month) {
        return \Carbon\Carbon::parse($month)->format('Y-m');
    })
    ->unique()
    ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
    ->values();

    // ✅ Replace hardcoded ID with logged-in user's control_office_id
    $locationId = $id; // Adjust this as needed

    $locationName = Locations::where('location_id', $locationId)->value('name');

    $postOffices = Locations::select('location_id', 'name')
        ->where('control_postoffice_id', $locationId)
        ->orderBy('name', 'asc')
        ->get();

    // Same as before...
    $dailyAcceptedMap = $monthlyAcceptedMap = $dailyDeliveredMap = $monthlyDeliveredMap = [];
    $startMonth = null;
    $endMonth = null;

    if ($request->filled(['start_month', 'end_month', 'post_office_id'])) {
        $startMonth = $request->start_month . '-01';
        $endMonth = \Carbon\Carbon::parse($request->end_month . '-01')->endOfMonth()->format('Y-m-d');
        $postOfficeId = $request->post_office_id;

        $dailyDateIds = DailySchedule::whereBetween('Date', [$startMonth, $endMonth])
        ->pluck('daily_schedule_id')
        ->map(function ($id) {
            return $id + 1;
        });

        $dataEntryIds = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->where('location_id', $postOfficeId)
            ->pluck('data_Entry_id');

        $dailyAcceptedMap = DB::table('daily_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $monthlyAcceptedMap = DB::table('monthly_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $dailyDeliveredMap = DB::table('daily_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $monthlyDeliveredMap = DB::table('monthly_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();
    }

    return view('SummaryCountReports/controllPoSummaryCountReportMonthly', compact(
        'months',
        'postOffices',
        'dailyAcceptedMap',
        'monthlyAcceptedMap',
        'dailyDeliveredMap',
        'monthlyDeliveredMap',
        'locationName',
        'locationId',
        'startMonth',
        'endMonth'
         // Pass the control
    ));
}

public function dsPoSummaryReport(Request $request,$id)
{
    $months = DailySchedule::distinct()
    ->orderBy('Date')
    ->pluck('Date')
    ->map(function ($month) {
        return \Carbon\Carbon::parse($month)->format('Y-m');
    })
    ->unique()
    ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
    ->values();

    // ✅ Get the logged-in user's DS Office ID
    $dsId = $id;

    // ✅ Get DS Office name
    $locationName = Divsuprtnds::where('divsuprtnd_id', $dsId)->value('divsuprtnd_name');

    // ✅ Get all post offices under the DS Office (by matching divsup_id)
    $postOffices = Locations::select('location_id', 'name')
        ->where('divsup_id', $dsId)
        ->orderBy('name', 'asc')
        ->get();

    // Same logic as before
    $dailyAcceptedMap = $monthlyAcceptedMap = $dailyDeliveredMap = $monthlyDeliveredMap = [];

    if ($request->filled(['start_month', 'end_month', 'post_office_id'])) {
        $startMonth = $request->start_month . '-01';
        $endMonth = \Carbon\Carbon::parse($request->end_month . '-01')->endOfMonth()->format('Y-m-d');
        $postOfficeId = $request->post_office_id;

        $dailyDateIds = DailySchedule::whereBetween('Date', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id');

        $dataEntryIds = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->where('location_id', $postOfficeId)
            ->pluck('data_Entry_id');

        $dailyAcceptedMap = DB::table('daily_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $monthlyAcceptedMap = DB::table('monthly_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $dailyDeliveredMap = DB::table('daily_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $monthlyDeliveredMap = DB::table('monthly_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();
    }

    return view('SummaryCountReports/dsPoSummaryCountReport', compact(
        'months',
        'postOffices',
        'dailyAcceptedMap',
        'monthlyAcceptedMap',
        'dailyDeliveredMap',
        'monthlyDeliveredMap',
        'locationName',
        'dsId',
    ));
}

public function dsPoSummaryReportMonthly(Request $request,$id)
{
    $months = DailySchedule::distinct()
    ->orderBy('Date')
    ->pluck('Date')
    ->map(function ($month) {
        return \Carbon\Carbon::parse($month)->format('Y-m');
    })
    ->unique()
    ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
    ->values();

    // ✅ Get the logged-in user's DS Office ID
    $dsId = $id;

    // ✅ Get DS Office name
    $locationName = Divsuprtnds::where('divsuprtnd_id', $dsId)->value('divsuprtnd_name');

    // ✅ Get all post offices under the DS Office (by matching divsup_id)
    $postOffices = Locations::select('location_id', 'name')
        ->where('divsup_id', $dsId)
        ->orderBy('name', 'asc')
        ->get();

    // Same logic as before
    $dailyAcceptedMap = $monthlyAcceptedMap = $dailyDeliveredMap = $monthlyDeliveredMap = [];

    if ($request->filled(['start_month', 'end_month', 'post_office_id'])) {
        $startMonth = $request->start_month . '-01';
        $endMonth = \Carbon\Carbon::parse($request->end_month . '-01')->endOfMonth()->format('Y-m-d');
        $postOfficeId = $request->post_office_id;

        // dd($startMonth, $endMonth);
        $dailyDateIds = DailySchedule::whereBetween('Date', [$startMonth, $endMonth])
        ->pluck('daily_schedule_id')
        ->map(function ($id) {
            return $id + 1;
        });


        $dataEntryIds = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->where('location_id', $postOfficeId)
            ->pluck('data_Entry_id');

        $dailyAcceptedMap = DB::table('daily_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $monthlyAcceptedMap = DB::table('monthly_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $dailyDeliveredMap = DB::table('daily_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $monthlyDeliveredMap = DB::table('monthly_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();
    }

    return view('SummaryCountReports/dsPoSummaryCountReportMonthly', compact(
        'months',
        'postOffices',
        'dailyAcceptedMap',
        'monthlyAcceptedMap',
        'dailyDeliveredMap',
        'monthlyDeliveredMap',
        'locationName',
        'dsId',
    ));
}
public function dpmgPoSummaryReport(Request $request,$id)
{
    $months = DailySchedule::distinct()
    ->orderBy('Date')
    ->pluck('Date')
    ->map(function ($month) {
        return \Carbon\Carbon::parse($month)->format('Y-m');
    })
    ->unique()
    ->values();


    // ✅ Simulate the logged-in DPMG ID
    $dpmgId = $id; // Replace with Auth::user()->dpmg_id if available

    // ✅ Get DPMG office name
    $dpmgOfficeName = DPMG::where('dpmg_id', $dpmgId)->value('dpmg_name');

    // ✅ Get all DS offices under this DPMG
    $dsOffices = Divsuprtnds::select('divsuprtnd_id', 'divsuprtnd_name')
        ->where('dpmg_id', $dpmgId)
        ->orderBy('divsuprtnd_name', 'asc')
        ->get();

    // Initialize maps
    $dailyAcceptedMap = $monthlyAcceptedMap = $dailyDeliveredMap = $monthlyDeliveredMap = [];
   

    if ($request->filled(['start_month', 'end_month', 'ds_office_id'])) {
        $startMonth = $request->start_month . '-01';
        $endMonth = \Carbon\Carbon::parse($request->end_month . '-01')->endOfMonth()->format('Y-m-d');

        $selectedDSId = $request->ds_office_id;

        // ✅ Get all post offices under selected DS office
        $postOfficeIds = Locations::where('divsup_id', $selectedDSId)->pluck('location_id');
        //dd($postOfficeIds);
        // ✅ Get all daily date IDs within range
        $dailyDateIds = DailySchedule::whereBetween('Date', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id');
        //dd($dailyDateIds);
        // ✅ Get data entry IDs for all post offices under the selected DS
        $dataEntryIds = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->whereIn('location_id', $postOfficeIds)
            ->pluck('data_Entry_id');

        // ✅ Calculate quantities for all item types
        $dailyAcceptedMap = DB::table('daily_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $monthlyAcceptedMap = DB::table('monthly_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $dailyDeliveredMap = DB::table('daily_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $monthlyDeliveredMap = DB::table('monthly_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();
    }

    return view('SummaryCountReports/dpmgPoSummaryCountReport', compact(
        'months',
        'dsOffices',
        'dailyAcceptedMap',
        'monthlyAcceptedMap',
        'dailyDeliveredMap',
        'monthlyDeliveredMap',
        'dpmgOfficeName',
        'dpmgId',
        
    ));
}


public function dpmgPoSummaryReportMonthly(Request $request,$id)
{
    $months = DailySchedule::distinct()
    ->orderBy('Date')
    ->pluck('Date')
    ->map(function ($month) {
        return \Carbon\Carbon::parse($month)->format('Y-m');
    })
    ->unique()
    ->values();


    // ✅ Simulate the logged-in DPMG ID
    $dpmgId = $id; // Replace with Auth::user()->dpmg_id if available

    // ✅ Get DPMG office name
    $dpmgOfficeName = DPMG::where('dpmg_id', $dpmgId)->value('dpmg_name');

    // ✅ Get all DS offices under this DPMG
    $dsOffices = Divsuprtnds::select('divsuprtnd_id', 'divsuprtnd_name')
        ->where('dpmg_id', $dpmgId)
        ->orderBy('divsuprtnd_name', 'asc')
        ->get();

    // Initialize maps
    $dailyAcceptedMap = $monthlyAcceptedMap = $dailyDeliveredMap = $monthlyDeliveredMap = [];
   

    if ($request->filled(['start_month', 'end_month', 'ds_office_id'])) {
        $startMonth = $request->start_month . '-01';
        $endMonth = \Carbon\Carbon::parse($request->end_month . '-01')->endOfMonth()->format('Y-m-d');

        $selectedDSId = $request->ds_office_id;

        // ✅ Get all post offices under selected DS office
        $postOfficeIds = Locations::where('divsup_id', $selectedDSId)->pluck('location_id');
        //dd($postOfficeIds);
        // ✅ Get all daily date IDs within range
        $dailyDateIds = DailySchedule::whereBetween('Date', [$startMonth, $endMonth])
        ->pluck('daily_schedule_id')
        ->map(function ($id) {
            return $id + 1;
        });

        //dd($dailyDateIds);
        // ✅ Get data entry IDs for all post offices under the selected DS
        $dataEntryIds = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->whereIn('location_id', $postOfficeIds)
            ->pluck('data_Entry_id');

        // ✅ Calculate quantities for all item types
        $dailyAcceptedMap = DB::table('daily_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $monthlyAcceptedMap = DB::table('monthly_accepted_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $dailyDeliveredMap = DB::table('daily_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();

        $monthlyDeliveredMap = DB::table('monthly_delivered_details')
            ->whereIn('data_Entry_id', $dataEntryIds)
            ->select('item_id', DB::raw('SUM(quantity) as total_quantity'))
            ->groupBy('item_id')
            ->pluck('total_quantity', 'item_id')
            ->toArray();
    }

    return view('SummaryCountReports/dpmgPoSummaryCountMonthlyReport', compact(
        'months',
        'dsOffices',
        'dailyAcceptedMap',
        'monthlyAcceptedMap',
        'dailyDeliveredMap',
        'monthlyDeliveredMap',
        'dpmgOfficeName',
        'dpmgId',
        
    ));
}

}
