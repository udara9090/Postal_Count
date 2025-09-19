<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EntrySummary;
use Illuminate\Support\Facades\Auth;
use App\Models\DailySchedule;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Response;
use Barryvdh\DomPDF\Facade\PDF;
use App\Models\DailyAccepted;
use App\Models\DailyDelivered;
use App\Models\Divsuprtnds;
use App\Models\Items;
use App\Models\DPMG;
use App\Models\MonthlyDelivered;
use App\Models\MonthlyAccepted;
use App\Models\Ds;
use App\Models\Locations;
use Dotenv\Parser\Entry;

class ReportController extends Controller
{
    public function subPoDashboard()
    {
        $subPoId= 3462; // Example Sub PO ID, replace with actual logic to get logged-in user's Sub PO ID
        $subPoName = Locations::where('location_id', $subPoId)->value('name');
        $userPrevilege = 'subpo';
        return view('spoCount/subPoDashboard', compact('subPoName','subPoId', 'userPrevilege'));
    }

    public function controlPoDashboard()
    {
        $controlPoId= 540; // Example Sub PO ID, replace with actual logic to get logged-in user's Sub PO ID
        $controlPoName = Locations::where('location_id', $controlPoId)->value('name');
        $userPrevilege = 'controll';
        return view('coCount/controlOfficeDashboard', compact('controlPoName','controlPoId', 'userPrevilege'));
    }

public function dsDashboard()
    {
        $dsId = 19; // Example DS ID, replace with actual logic to get logged-in user's DS ID
        $userPrevilege = 'ds'; // Example privilege, replace with actual auth logic
        $dsname = Divsuprtnds::where('divsuprtnd_id', $dsId)->value('divsuprtnd_name');
        return view('dsCount/dsDashboard', compact('dsname','dsId','userPrevilege'));
    }

    public function dpmgDashboard()
    {
        $dpmg_id = 2; // Example DPMG ID, replace with actual logic to get logged-in user's DPMG ID
        $dpmg_name = DPMG::where('dpmg_id', $dpmg_id)->value('dpmg_name');
        $userPrevilege = 'dpmg'; // Example privilege, replace with actual auth logic
        return view('dpmgCount/dpmgDashboard', compact('dpmg_name', 'dpmg_id', 'userPrevilege'));
    }

    public function islandWideDashboard()
    {
        $islandWideName = 'Island Wide Dashboard'; // Placeholder for actual logic
        return view('islandCount/islandWideDashboard', compact('islandWideName'));
    }


public function subPOReport(Request $request, $id, $userPrevilege)
{
    $subPOId = $id;
    $userPrevilege = $userPrevilege; // Get user privilege from the route parameter
    // dd($subPOId);

    // Get Sub PO Name
    $subPOName = Locations::where('location_id', $subPOId)->value('name');

    // Latest available date
    $today = now()->toDateString();
    $reportDate = DailySchedule::where('Date', '<=', $today)->orderBy('Date', 'desc')->first();

    // Fetch months for dropdowns
    $months = DailySchedule::distinct()
        ->orderBy('Date')
        ->pluck('Date')
        ->map(fn($month) => \Carbon\Carbon::parse($month)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
        ->values();

    // Get selected or default months
    $startMonth = $request->start_month ?? now()->format('Y-m');
    $endMonth = $request->end_month ?? now()->format('Y-m');

    // Get date range
    $startDate = \Carbon\Carbon::parse($startMonth . '-01')->startOfDay();
    $endDate = \Carbon\Carbon::parse($endMonth . '-01')->endOfMonth()->endOfDay();

    // ✅ Get daily schedule IDs within the selected month range
    $dailyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
        ->pluck('daily_schedule_id');

        //dd($dailyDateIds);

    // ✅ Now fetch EntrySummary data using daily_Date_id instead of created_at
    $entries = EntrySummary::where('location_id', $subPOId)
        ->where('status', '!=', 'Deleted')
        ->whereIn('daily_Date_id', $dailyDateIds)
        ->get();

    return view('spoCount/subpo_report', compact(
        'entries',
        'startMonth',
        'endMonth',
        'startDate',
        'endDate',
        'reportDate',
        'subPOName',
        'months',
        'subPOId',
        'userPrevilege'
    ));
}

public function subpoReportSummary(Request $request, $id)
{
    $today = now()->toDateString();

    // ✅ Get logged-in SubPO location_id (you can adjust this logic)
    $locationId = $id; // or use: auth()->user()->location_id

    // ✅ Get SPO name for display
    $locationName = Locations::where('location_id', $locationId)->value('name');

    // ✅ Get all distinct months from DailySchedule (Y-m format)
    $months = DailySchedule::select('Date')
        ->distinct()
        ->orderBy('Date', 'asc')
        ->pluck('Date')
        ->map(fn($date) => \Carbon\Carbon::parse($date)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
        ->values();

    // ✅ Parse selected or default months
    $startMonth = Carbon::parse(
    $request->input('start_month', $months->first() ?? now()->format('Y-m'))
);
$endMonth = Carbon::parse(
    $request->input('end_month', now()->format('Y-m'))
);


    // ✅ Convert to full date range
    $startDate = $startMonth->startOfMonth();
    $endDate = $endMonth->endOfMonth();

    // ✅ Fetch DailySchedule IDs in date range
    $dailyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
        ->pluck('daily_schedule_id');

    // ✅ Fetch entry counts for this SubPO
    $entryCount = EntrySummary::where('location_id', $locationId)
        ->where('status', '!=', 'Deleted')
        ->whereIn('daily_Date_id', $dailyDateIds)
        ->count();
        // dd($entryCount);

    return view('spoCount/subpoReportsSummary', [
        'startDate' => $startMonth->format('Y-m'),
        'endDate' => $endMonth->format('Y-m'),
        'entryCount' => $entryCount,
        'locationName' => $locationName,
        'months' => $months,
        'locationId' => $locationId
    ]);
}

public function subpoMonthlyReportSummary(Request $request,$id)
{
    $today = now()->toDateString();

    // ✅ Get logged-in SubPO location_id (adjust if needed)
    $locationId = $id; // or use: auth()->user()->location_id

    // ✅ Get SubPO name
    $locationName = Locations::where('location_id', $locationId)->value('name');

    // ✅ Get all distinct months from MonthlySchedule (Y-m format)
    $months = DailySchedule::select('Date')
        ->distinct()
        ->orderBy('Date', 'asc')
        ->pluck('Date')
        ->map(fn($date) => \Carbon\Carbon::parse($date)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
        ->values();

    // ✅ Parse selected or default months
    $startMonth = Carbon::parse($request->input('start_month', now()->format('Y-m')));
    $endMonth = Carbon::parse($request->input('end_month', now()->format('Y-m')));

    // ✅ Convert to full month range
    $startDate = $startMonth->startOfMonth();
    $endDate = $endMonth->endOfMonth();

    // ✅ Get MonthlySchedule IDs in the range
    $monthlyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id + 1; // Decrease each ID by 1
            });

    // ✅ Count entries for SubPO in the selected monthly range
    $entryCount = EntrySummary::where('location_id', $locationId)
        ->where('status', '!=', 'Deleted')
        ->whereIn('daily_Date_id', $monthlyDateIds)
        ->count();

    return view('spoCount/subpoReportsMonthlySummary', [
        'startDate' => $startMonth->format('Y-m'),
        'endDate' => $endMonth->format('Y-m'),
        'entryCount' => $entryCount,
        'locationName' => $locationName,
        'months' => $months,
        'locationId' => $locationId
    ]);
}


public function subPOReportMonthly(Request $request,$id,$userPrevilege)
{
    $locationId = $id;
    $userPrevilege = $userPrevilege;

    // Get Sub PO Name
    $subPOName = Locations::where('location_id', $locationId)->value('name');

    // Latest available date
    $today = now()->toDateString();
    $reportDate = DailySchedule::where('Date', '<=', $today)->orderBy('Date', 'desc')->first();

    // Fetch months for dropdowns
    $months = DailySchedule::distinct()
        ->orderBy('date', 'asc')
        ->pluck('date')
        ->map(fn($month) => \Carbon\Carbon::parse($month)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
        ->values();

    // Get selected or default months
    $startMonth = $request->start_month ?? now()->format('Y-m');
    $endMonth = $request->end_month ?? now()->format('Y-m');

    // Get date range
    $startMonth = \Carbon\Carbon::parse($startMonth . '-01')->startOfDay();
    $endMonth = \Carbon\Carbon::parse($endMonth . '-01')->endOfMonth()->endOfDay();
    // dd($startMonth, $endMonth);

    // ✅ Get daily schedule IDs within the selected month range
    $dailyDateIds = DailySchedule::whereBetween('Date', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id + 1; // Decrease each ID by 1
            });
        //dd($dailyDateIds);

    // ✅ Now fetch EntrySummary data using daily_Date_id instead of created_at
    $entries = EntrySummary::where('location_id', $locationId)
        ->where('status', '!=', 'Deleted')
        ->whereIn('daily_Date_id', $dailyDateIds)
        ->get();

    return view('spoCount/subPoReportMonthly', compact(
        'entries',
        'startMonth',
        'endMonth',
        'reportDate',
        'subPOName',
        'months',
        'locationId',
        'userPrevilege'
    ));
}
public function showEntryDetails($id)
{
    $location_id=EntrySummary::where('data_Entry_id', $id)->value('location_id');
    $dsId=EntrySummary::where('data_Entry_id', $id)->value('divsuprtnd_id');
    $dsname = Divsuprtnds::where('divsuprtnd_id', $dsId)->value('divsuprtnd_name');
    $userPrevilege = request('userPrevilege'); // retrieve the query param
// dd($location_id);
    // dd($dpmg_ID);

    
    
    $data_entry_location_id=EntrySummary::where('data_Entry_id', $id)->value('data_entry_location_id');

    // Load the main summary record
    $entry = EntrySummary::findOrFail($id);

    // Load the related daily schedule record. Assumes EntrySummary has 'daily_Date_id' pointing to DailySchedule
    $schedule = DailySchedule::find($entry->daily_Date_id);

    // Load related details (daily accepted, delivered, monthly accepted, delivered)
    $Items= Items::get();
    $dailyAccepted = DailyAccepted::with('items')->where('data_Entry_id', $id)->get();

    // dd($dailyAccepted);
    $dailyDelivered = DailyDelivered::with('items')->where('data_Entry_id', $id)->get();
    //$dailyDelivered = DB::table('daily_delivered_details')->where('data_Entry_id', $id)->get();
    $monthlyAccepted = DB::table('monthly_accepted_details')->where('data_Entry_id', $id)->get();
    $monthlyDelivered = DB::table('monthly_delivered_details')->where('data_Entry_id', $id)->get();

    // Fetch the item id from daily_accepted_details or daily_delivered_details if available
    $item = null;
    $itemId = null;
    $itemName = 'Item not found';
    $location_name= Locations::where('location_id', $location_id)->pluck('name')->first();
    // dd($location_name);
    

    // Check daily accepted details for itemid
    if ($dailyAccepted->isNotEmpty()) {
        $itemId = $dailyAccepted->first()->item_id;
    }
    // If not found, check daily delivered details
    elseif ($dailyDelivered->isNotEmpty()) {
        $itemId = $dailyDelivered->first()->item_id;
    }

    // If itemId is found, fetch the item details
    if ($itemId) {
        $item = DB::table('items')->where('itemid', $itemId)->first();
        if ($item) {
            $itemName = $item->item_name;
            //dd($itemName);
        }
    }

    return view('entry_details', compact(
        'entry', 'schedule', 'dailyAccepted', 'dailyDelivered','location_id', 
        'monthlyAccepted', 'monthlyDelivered', 'itemName', 'itemId', 'item','Items','location_name','dsname',
        'data_entry_location_id', 'userPrevilege'
    ));
}


public function coReport(Request $request,$id,$userPrevilege)
{
    // ✅ Replace this with the actual logged-in Control PO's ID (e.g., from auth)
    $controlPoId = $id;
    $userPrevilege = $userPrevilege;

    // ✅ Get sub post office location IDs under this control PO
    $subPoIds = Locations::where('control_postoffice_id', $controlPoId)->pluck('location_id');

    // ✅ Control PO Name (optional for display)
    $controlPoName = Locations::where('location_id', $controlPoId)->value('name');
    $today = now()->toDateString();
    $reportDate = DailySchedule::where('Date', '<=', $today)->orderBy('Date', 'desc')->first();

    // ✅ All available months from DailySchedule table
    $months = DailySchedule::distinct()
        ->orderBy('Date', 'asc')
        ->pluck('Date')
        ->map(fn($month) => \Carbon\Carbon::parse($month)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
        ->values();

    // ✅ Get selected or default months
    $startMonth = $request->start_month ?? now()->format('Y-m');
    $endMonth = $request->end_month ?? now()->format('Y-m');

    // ✅ Convert to full date range
    $startDate = \Carbon\Carbon::parse($startMonth . '-01')->startOfDay();
    $endDate = \Carbon\Carbon::parse($endMonth . '-01')->endOfMonth()->endOfDay();

    // ✅ Get daily schedule IDs in the date range
    $dailyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
        ->pluck('daily_schedule_id');

    // ✅ Get entries where location_id is under this control PO & within the date range
    $entries = EntrySummary::whereIn('location_id', $subPoIds)
        ->where('status', '!=', 'Deleted')
        ->whereIn('daily_Date_id', $dailyDateIds)
        ->get();

    return view('coCount/coReport', compact(
        'entries',
        'startMonth',
        'endMonth',
        'startDate',
        'endDate',
        'months',
        'controlPoName',
        'controlPoId',
        'reportDate',
        'userPrevilege'
    ));
}

public function coReportMonthly(Request $request,$id,$userPrevilege)
{
    // ✅ Replace this with the actual logged-in Control PO's ID (e.g., from auth)
    $locationId = $id;
    $userPrevilege = $userPrevilege;
    // dd($locationId);

    // ✅ Get sub post office location IDs under this control PO
    $subPoIds = Locations::where('control_postoffice_id', $locationId)->pluck('location_id');

    // ✅ Control PO Name (optional for display)
    $controlPoName = Locations::where('location_id', $locationId)->value('name');
    $today = now()->toDateString();
    $reportDate = DailySchedule::where('Date', '<=', $today)->orderBy('Date', 'desc')->first();

    // ✅ All available months from DailySchedule table
    $months = DailySchedule::distinct()
        ->orderBy('Date')
        ->pluck('Date')
        ->map(fn($month) => \Carbon\Carbon::parse($month)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
        ->values();

    // ✅ Get selected or default months
    $startMonth = $request->start_month ?? now()->format('Y-m');
    $endMonth = $request->end_month ?? now()->format('Y-m');

    // ✅ Convert to full date range
    $startDate = \Carbon\Carbon::parse($startMonth . '-01')->startOfDay();
    $endDate = \Carbon\Carbon::parse($endMonth . '-01')->endOfMonth()->endOfDay();
    // dd($startDate, $endDate);
    // ✅ Get daily schedule IDs in the date range
    $dailyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id + 1; // Decrease each ID by 1
            });
            // dd($dailyDateIds);

    // ✅ Get entries where location_id is under this control PO & within the date range
    $entries = EntrySummary::whereIn('location_id', $subPoIds)
        ->where('status', '!=', 'Deleted')
        ->whereIn('daily_Date_id', $dailyDateIds)
        ->get();

    return view('coCount/coReportMonthly', compact(
        'entries',
        'startMonth',
        'endMonth',
        'startDate',
        'endDate',
        'months',
        'controlPoName',
        'locationId',
        'reportDate',
        'userPrevilege'
    ));
}


public function cosummary(Request $request,$id)
{
    // 🔐 Control PO ID (replace with auth user location if needed)
    $controlPoId = $id;

    // 🔽 Sub Post Offices under this Control PO
    $spoList = Locations::where('control_postoffice_id', $controlPoId)
        ->select('location_id as id', 'name')
        ->get();

    // 📌 Control PO name for display
    $dataEntryLocationName = Locations::where('location_id', $controlPoId)->value('name');

    // 📅 Available months for dropdowns
    $months = DailySchedule::distinct()
        ->orderBy('Date')
        ->pluck('Date')
        ->map(fn($date) => \Carbon\Carbon::parse($date)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
        ->values();

    // 📅 Get selected or default months
    $startMonth = $request->start_month ?? now()->format('Y-m');
    $endMonth = $request->end_month ?? now()->format('Y-m');

    // ✅ Convert month values to full date range
    $startDate = \Carbon\Carbon::parse($startMonth . '-01')->startOfDay();
    $endDate = \Carbon\Carbon::parse($endMonth . '-01')->endOfMonth()->endOfDay();
    //dd($startDate, $endDate);

    $dailyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
        ->pluck('daily_schedule_id');

    $locationCounts = EntrySummary::whereIn('location_id', $spoList->pluck('id')) // 🔁 Fix here
    ->where('status', '!=', 'Deleted')
    ->whereIn('daily_Date_id', $dailyDateIds)
    ->selectRaw('location_id, COUNT(*) as total')
    ->groupBy('location_id')
    ->pluck('total', 'location_id'); // Returns [location_id => total]

    //dd($locationCounts);
    // 💡 Ensure all SPOs are present, even if 0
    $finalCounts = [];
    foreach ($spoList as $location) {
        $finalCounts[$location->id] = $locationCounts[$location->id] ?? 0;
    }

    return view('coCount/cosummary', compact(
        'spoList',
        'finalCounts',
        'dataEntryLocationName',
        'months',
        'startMonth',
        'endMonth',
        'controlPoId'
    ));
}

public function cosummaryMonthly(Request $request,$id)
{
    // 🔐 Control PO ID (replace with auth user location if needed)
    $locationId = $id;

    // 🔽 Sub Post Offices under this Control PO
    $spoList = Locations::where('control_postoffice_id', $locationId)
        ->select('location_id as id', 'name')
        ->get();

    // 📌 Control PO name for display
    $dataEntryLocationName = Locations::where('location_id', $locationId)->value('name');

    // 📅 Available months for dropdowns
    $months = DailySchedule::distinct()
        ->orderBy('Date')
        ->pluck('Date')
        ->map(fn($date) => \Carbon\Carbon::parse($date)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
        ->values();

    // 📅 Get selected or default months
    $startMonth = $request->start_month ?? now()->format('Y-m');
    $endMonth = $request->end_month ?? now()->format('Y-m');

    // ✅ Convert month values to full date range
    $startDate = \Carbon\Carbon::parse($startMonth . '-01')->startOfDay();
    $endDate = \Carbon\Carbon::parse($endMonth . '-01')->endOfMonth()->endOfDay();
    //dd($startDate, $endDate);

    $dailyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id + 1; // Decrease each ID by 1
            });

    $locationCounts = EntrySummary::whereIn('location_id', $spoList->pluck('id')) // 🔁 Fix here
    ->where('status', '!=', 'Deleted')
    ->whereIn('daily_Date_id', $dailyDateIds)
    ->selectRaw('location_id, COUNT(*) as total')
    ->groupBy('location_id')
    ->pluck('total', 'location_id'); // Returns [location_id => total]

    //dd($locationCounts);
    // 💡 Ensure all SPOs are present, even if 0
    $finalCounts = [];
    foreach ($spoList as $location) {
        $finalCounts[$location->id] = $locationCounts[$location->id] ?? 0;
    }

    return view('coCount/cosummaryMonthly', compact(
        'spoList',
        'finalCounts',
        'dataEntryLocationName',
        'months',
        'startMonth',
        'endMonth',
        'locationId'

    ));
}

public function dsReport(Request $request,$id,$previlege)
{
    $today = now()->toDateString();
    $dsID = $id; // ✅ Hardcoded for now — replace with Auth::user()->id if needed
    $dsOfficeName = Divsuprtnds::where('divsuprtnd_id', $dsID)->value('divsuprtnd_name');
    $userPrevilege = $previlege; // ✅ Hardcoded for now — replace with Auth::user()->previlege if needed

    $controlOffices = Locations::where('divsup_id', $dsID)
    ->whereNull('control_postoffice_id') // Control offices usually have no parent
    ->get(['location_id', 'name']);


    // ✅ Get SPO list under this DS
    $spo = Locations::where('divsup_id', $dsID)->get(['location_id', 'name', 'control_postoffice_id', 'class']);
    $spoMap = $spo->pluck('name', 'location_id')->toArray();

    // ✅ All available months (from daily schedule)
    $months = DailySchedule::select('Date')
        ->distinct()
        ->orderBy('Date', 'asc')
        ->pluck('Date')
        ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())); // ✅ Exclude future months

    // ✅ Get start/end month from request or default to current month
    $startMonth = \Carbon\Carbon::parse($request->input('start_month', now()->format('Y-m')));
    $endMonth = \Carbon\Carbon::parse($request->input('end_month', now()->format('Y-m')));
    $startDate = $startMonth->startOfMonth()->format('Y-m-d');
    $endDate = $endMonth->endOfMonth()->format('Y-m-d');

    // ✅ Get daily schedule IDs within selected date range
    $dailyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
        ->pluck('daily_schedule_id');

    $results = [];
    $locationCounts = [];

    // ✅ Initialize all SPOs with 0 count
    foreach ($spo as $location) {
        $locationCounts[$location->location_id] = 0;
    }

    $entries = collect(); // Default empty

    if ($dailyDateIds->isNotEmpty()) {
        $entries = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->whereIn('location_id', $spo->pluck('location_id'))
            ->where('status', '!=', 'Deleted')
            ->get();

        foreach ($entries as $entry) {
            $locationName = $spoMap[$entry->location_id] ?? 'Unknown';

            $results[$entry->daily_Date_id][] = [
                'data_Entry_id' => $entry->data_Entry_id,
                'location_id' => $entry->location_id,
                'location_name' => $locationName,
                'status' => $entry->status,
                'created_at' => $entry->created_at,
            ];

            // ✅ Count per location
            $locationCounts[$entry->location_id] = ($locationCounts[$entry->location_id] ?? 0) + 1;
        }
    }

    // ✅ Latest report date
    $reportDate = DailySchedule::where('Date', '<=', $today)->orderBy('Date', 'desc')->first();

    return view('dsCount/dsReports', compact(
        'months',
        'spo',
        'reportDate',
        'entries',
        'results',
        'startMonth',
        'endMonth',
        'locationCounts',
        'spoMap',
        'dsOfficeName',
        'controlOffices',
        'dsID',
        'userPrevilege'
    ));
}

public function getSPOsByControlOffice($controlOfficeId)
{
    $subPostOffices = Locations::where('control_postoffice_id', $controlOfficeId)
        ->get(['location_id', 'name']);

    return response()->json($subPostOffices);
}



public function dsReportSummary(Request $request,$id)
{
    $today = now()->toDateString();

    // ✅ Simulate logged-in DS ID (replace with auth logic later)
    $dsID = $id;
    $dsOfficeName = Divsuprtnds:: where('divsuprtnd_id', $dsID)->value('divsuprtnd_name');

    // ✅ Fetch post offices under this DS ID from `locations` table
    $spoList = Locations::where('divsup_id', $dsID)->get();

    // ✅ Mapping for location name display
    $spoMap = $spoList->pluck('name', 'location_id')->toArray();

    // ✅ Get all distinct months from DailySchedule (Y-m format)
    $months = DailySchedule::select('Date')
        ->distinct()
        ->orderBy('Date', 'asc')
        ->pluck('Date')
        ->map(fn($date) => \Carbon\Carbon::parse($date)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now())) // ✅ Exclude future months
        ->values();

    // ✅ Parse selected or default months
    $startMonth = Carbon::parse($request->input('start_month', now()->format('Y-m')));
    $endMonth = Carbon::parse($request->input('end_month', now()->format('Y-m')));

    // ✅ Convert to full date range
    $startDate = $startMonth->startOfMonth();
    $endDate = $endMonth->endOfMonth();

    $dailyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
        ->pluck('daily_schedule_id');
    // dd($dailyDateIds);
    // ✅ Get counts per location under this DS ID
    $locationCounts = EntrySummary::where('divsuprtnd_id', $dsID)
        ->whereIn('location_id', $spoList->pluck('location_id'))
        ->where('status', '!=', 'Deleted')
        ->whereIn('daily_Date_id', $dailyDateIds)
        ->selectRaw('location_id, COUNT(*) as total')
        ->groupBy('location_id')
        ->pluck('total', 'location_id');
    // dd($locationCounts);
    // ✅ Ensure all post offices are shown (even with 0)
    $finalCounts = [];
    foreach ($spoList as $po) {
        $finalCounts[$po->location_id] = $locationCounts[$po->location_id] ?? 0;
    }

    return view('dsCount/dsReportsSummary', [
        'startDate' => $startMonth->format('Y-m'),
        'endDate' => $endMonth->format('Y-m'),
        'locationCounts' => $finalCounts,
        'spoMap' => $spoMap,
        'months' => $months,
        'dsOfficeName' => $dsOfficeName,
        'dsID' => $dsID,
    ]);
}



public function dsMonthlyReport(Request $request,$id)
{
    $today = now()->toDateString();
    $dsID = $id; // ✅ Hardcoded for now — replace with Auth::user()->id if needed
    $dsOfficeName = Divsuprtnds::where('divsuprtnd_id', $dsID)->value('divsuprtnd_name');

    $controlOffices = Locations::where('divsup_id', $dsID)
    ->whereNull('control_postoffice_id') // Control offices usually have no parent
    ->get(['location_id', 'name']);


    // ✅ Get SPO list under this DS
    $spo = Locations::where('divsup_id', $dsID)->get(['location_id', 'name', 'control_postoffice_id', 'class']);
    $spoMap = $spo->pluck('name', 'location_id')->toArray();

    // ✅ All available months (from daily schedule)
    $months = DailySchedule::select('Date')
        ->distinct()
        ->orderBy('Date', 'asc')
        ->pluck('Date')
        ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now()));

    // ✅ Get start/end month from request or default to current month
    $startMonth = \Carbon\Carbon::parse($request->input('start_month', now()->format('Y-m')));
    $endMonth = \Carbon\Carbon::parse($request->input('end_month', now()->format('Y-m')));
    $startDate = $startMonth->startOfMonth()->format('Y-m-d');
    $endDate = $endMonth->endOfMonth()->format('Y-m-d');

    // ✅ Get daily schedule IDs within selected date range
    $dailyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id + 1; // Decrease each ID by 1
            });

    $results = [];
    $locationCounts = [];

    // ✅ Initialize all SPOs with 0 count
    foreach ($spo as $location) {
        $locationCounts[$location->location_id] = 0;
    }

    $entries = collect(); // Default empty

    if ($dailyDateIds->isNotEmpty()) {
        $entries = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->whereIn('location_id', $spo->pluck('location_id'))
            ->where('status', '!=', 'Deleted')
            ->get();

        foreach ($entries as $entry) {
            $locationName = $spoMap[$entry->location_id] ?? 'Unknown';

            $results[$entry->daily_Date_id][] = [
                'data_Entry_id' => $entry->data_Entry_id,
                'location_id' => $entry->location_id,
                'location_name' => $locationName,
                'status' => $entry->status,
                'created_at' => $entry->created_at,
            ];

            // ✅ Count per location
            $locationCounts[$entry->location_id] = ($locationCounts[$entry->location_id] ?? 0) + 1;
        }
    }

    // ✅ Latest report date
    $reportDate = DailySchedule::where('Date', '<=', $today)->orderBy('Date', 'desc')->first();

    return view('dsCount/dsMonthlyReport', compact(
        'months',
        'spo',
        'reportDate',
        'entries',
        'results',
        'startMonth',
        'endMonth',
        'locationCounts',
        'spoMap',
        'dsOfficeName',
        'controlOffices',
        'dsID'
    ));
}



public function dsMonthlySummaryReport(Request $request,$id)
{
    $dsID = $id;
    $dsOfficeName = Divsuprtnds:: where('divsuprtnd_id', $dsID)->value('divsuprtnd_name');

    // ✅ Fetch post offices under this DS ID from `locations` table
    $spo = Locations::where('divsup_id', $dsID)->get();

    // Convert SPO array into an associative array [id => name]
    $spoMap = collect($spo)->pluck('name', 'id')->toArray();

    // Get all distinct months from the daily_schedule table in descending order
    $months = DailySchedule::select('Date')
        ->distinct()
        ->orderBy('Date', 'asc')
        ->pluck('Date')
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now()));

    // Set the default month to the previous month (relative to the current month)
    $currentMonth = Carbon::now();
    $previousMonth = $currentMonth->subMonth()->format('Y-m');


    // Get selected start and end months from the request
    $startMonth = $request->input('start_month');
    $endMonth = $request->input('end_month');

    if($startMonth==null || $endMonth==null){
        $startMonth = date('Y-m');
        $endMonth = date('Y-m');
    }

    // Initialize result arrays
    $results = [];
    $locationCounts = [];

    // **Initialize all SPO locations with zero count**
    foreach ($spo as $location) {
        $locationCounts[$location['id']] = 0;
    }

    if ($startMonth && $endMonth) {
        // Fetch daily_schedule_id's that match the selected months
        $dailyDateIds = DailySchedule::whereBetween('Date', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id + 1; // Decrease each ID by 1
            });
            // dd($dailyDateIds);
         // 📊 Initialize all post office counts to zero
    $locationCounts = [];
    foreach ($spo as $location) {
        $locationCounts[$location->location_id] = 0;
    }

    // 🧮 Fetch counts grouped by location
    $counts = EntrySummary::where('divsuprtnd_id', $dsID)
        ->whereIn('daily_Date_id', $dailyDateIds)
        ->where('status', '!=', 'Deleted')
        ->groupBy('location_id')
        ->selectRaw('location_id, COUNT(*) as total')
        ->pluck('total', 'location_id');
    // dd($counts);
    // 🔁 Merge counts into final array
    foreach ($counts as $locId => $total) {
        $locationCounts[$locId] = $total;
    }
    //                      dd($locationCounts);

        // Fetch all matching entries where divsuprtnd_id (dsID) = 5
        $entries = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->where('divsuprtnd_id', $dsID)
            ->get();

        // Group entries by daily_date_id and map location names
        foreach ($entries as $entry) {
            $locationName = $spoMap[$entry->location_id] ?? 'Unknown';

            $results[$entry->daily_Date_id][] = [
                'data_Entry_id' => $entry->data_Entry_id,
                'location_id' => $entry->location_id,
                'location_name' => $locationName,
                'status' => $entry->status,
                'created_at' => $entry->created_at,
            ];
        }
    }

    return view('dsCount/dsMonthlySummary', compact('spo', 'months', 'results', 'startMonth', 'endMonth', 'locationCounts', 'spoMap','dsOfficeName','dsID'));
}


public function dpmgDailyReport(Request $request, $id,$userPrevilege)
{
    $dpmgID = $id;
    $dpmg_name = DPMG::where('dpmg_id', $dpmgID)->value('dpmg_name');
    $userPrevilege = $userPrevilege; // Retrieve user privilege from the request or session

    // All DS offices under this DPMG
    $dsOffices = Divsuprtnds::where('dpmg_id', $dpmgID)->get(['divsuprtnd_id', 'divsuprtnd_name']);

    $controlOffices = collect();
    $spoList = collect();

    if ($request->has('ds_office')) {
        $controlOffices = Locations::where('divsup_id', $request->ds_office)
            ->whereNull('control_postoffice_id') // Control offices have no parent
            ->get(['location_id', 'name']);
    }

    if ($request->has('control_office')) {
        $spoList = Locations::where('control_postoffice_id', $request->control_office)
            ->get(['location_id', 'name']);
    }

    $months = DailySchedule::select('Date')
        ->distinct()
        ->orderBy('Date', 'asc')
        ->pluck('Date')
        ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now()));

    $startMonth = \Carbon\Carbon::parse($request->input('start_month', now()->format('Y-m')));
    $endMonth = \Carbon\Carbon::parse($request->input('end_month', now()->format('Y-m')));
    $startDate = $startMonth->startOfMonth()->format('Y-m-d');
    $endDate = $endMonth->endOfMonth()->format('Y-m-d');

    $dailyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
        ->pluck('daily_schedule_id');

    $entries = collect();
    $finalCounts = [];
    $itemCounts = [];

    if ($request->filled('spo_office')) {
        $entries = EntrySummary::where('dpmg_id', $dpmgID)
            ->whereIn('daily_Date_id', $dailyDateIds)
            ->where('location_id', $request->spo_office)
            ->where('status', '!=', 'Cancelled')
            ->get();

        $locationCountsRaw = EntrySummary::where('dpmg_id', $dpmgID)
            ->whereIn('daily_Date_id', $dailyDateIds)
            ->where('location_id', $request->spo_office)
            ->where('status', '!=', 'Deleted')
            ->selectRaw('location_id, COUNT(*) as total')
            ->groupBy('location_id')
            ->pluck('total', 'location_id');

        $finalCounts[$request->spo_office] = $locationCountsRaw[$request->spo_office] ?? 0;

        $items = Items::all();
        foreach ($items as $item) {
            $acceptedCount = DailyAccepted::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
                ->sum('quantity');

            $deliveredCount = DailyDelivered::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
                ->sum('quantity');

            $itemCounts[$item->itemid] = [
                'item_name' => $item->item_name,
                'accepted' => $acceptedCount ?: 0,
                'delivered' => $deliveredCount ?: 0,
            ];
        }
    }

    $reportDate = DailySchedule::where('Date', '<=', now()->format('Y-m-d'))
        ->orderBy('Date', 'desc')
        ->first();

    return view('dpmgCount.dpmgDailyReport', compact(
        'entries',
        'startDate',
        'endDate',
        'finalCounts',
        'itemCounts',
        'dpmg_name',
        'months',
        'reportDate',
        'dpmgID',
        'dsOffices',
        'controlOffices',
        'spoList',
        'userPrevilege'
    ));
}



public function dpmgDailySummaryReport(Request $request, $id)
{
    $today = date("Y-m-d");
    $dpmgID = $id;
    $dpmg_name = DPMG::where('dpmg_id', $dpmgID)->value('dpmg_name');

    // Fetch DS offices under DPMG
    $dsOffices = Divsuprtnds::where('dpmg_id', $dpmgID)->get();

    // Fetch Control offices (initially empty, will be filtered via JS)
    $controlOffices = collect();
    $subPostOffices = collect();

    $selectedDS = $request->input('ds_office');
    $selectedControlOffice = $request->input('control_office');
    $selectedSPO = $request->input('spo_office');

    if ($selectedDS) {
        $controlOffices = Locations::where('divsup_id', $selectedDS)
            ->whereNull('control_postoffice_id')
            ->get();
    }

    if ($selectedControlOffice) {
        $subPostOffices = Locations::where('control_postoffice_id', $selectedControlOffice)->get();
    }

    $months = DailySchedule::select('Date')
        ->distinct()
        ->orderBy('Date', 'asc')
        ->pluck('Date')
        ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now()));

    $reportDate = DailySchedule::where('Date', '<=', $today)
        ->orderBy('Date', 'Desc')
        ->first();

    $startMonth = \Carbon\Carbon::parse($request->input('start_month', now()->format('Y-m')));
    $endMonth = \Carbon\Carbon::parse($request->input('end_month', now()->format('Y-m')));
    $startDate = $startMonth->startOfMonth()->format('Y-m-d');
    $endDate = $endMonth->endOfMonth()->format('Y-m-d');

    $dailyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
        ->pluck('daily_schedule_id');
        // dd($dailyDateIds);

    $entriesQuery = EntrySummary::where('dpmg_id', $dpmgID)
        ->where('status', '!=', 'Cancelled')
        ->whereIn('daily_Date_id', $dailyDateIds);
        

    if ($selectedSPO) {
        $entriesQuery->where('location_id', $selectedSPO);
    }

    $entries = $entriesQuery->get();
    $relatedLocations = $entries->pluck('location_id')->unique();

    $locationCountsRaw = EntrySummary::where('dpmg_id', $dpmgID)
        ->where('status', '!=', 'Deleted')
        ->whereIn('daily_Date_id', $dailyDateIds)
        ->selectRaw('location_id, COUNT(*) as total')
        ->groupBy('location_id')
        ->pluck('total', 'location_id');

    $spo = Locations::whereIn('location_id', $relatedLocations)->get();
    $finalCounts = [];
    foreach ($spo as $location) {
        $finalCounts[$location->location_id] = $locationCountsRaw[$location->location_id] ?? 0;
    }
    // dd($finalCounts);

    $items = Items::all();
    $itemCounts = [];
    foreach ($items as $item) {
        $acceptedCount = DailyAccepted::where('item_id', $item->itemid)
            ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
            ->sum('quantity');

        $deliveredCount = DailyDelivered::where('item_id', $item->itemid)
            ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
            ->sum('quantity');

        $itemCounts[$item->itemid] = [
            'item_name' => $item->item_name,
            'accepted' => $acceptedCount ?: 0,
            'delivered' => $deliveredCount ?: 0,
        ];

    }

    return view('dpmgCount/dpmgDailySummary', [
        'entries' => $entries,
        'startDate' => $startDate,
        'endDate' => $endDate,
        'reportDate' => $reportDate,
        'relatedLocations' => $relatedLocations,
        'locationCounts' => $finalCounts,
        'spo' => $spo,
        'items' => $itemCounts,
        'dpmg_name' => $dpmg_name,
        'months' => $months,
        'dpmgID' => $dpmgID,
        'dsOffices' => $dsOffices,
        'controlOffices' => $controlOffices,
        'subPostOffices' => $subPostOffices,
        'selectedDS' => $selectedDS,
        'selectedControlOffice' => $selectedControlOffice,
        'selectedSPO' => $selectedSPO,
    ]);
}


public function dpmgMonthlyReport(Request $request, $id)
{
    $dpmgID = $id;
    $dpmg_name = DPMG::where('dpmg_id', $dpmgID)->value('dpmg_name');

    // All DS offices under this DPMG
    $dsOffices = Divsuprtnds::where('dpmg_id', $dpmgID)->get(['divsuprtnd_id', 'divsuprtnd_name']);

    $controlOffices = collect();
    $spoList = collect();

    if ($request->has('ds_office')) {
        $controlOffices = Locations::where('divsup_id', $request->ds_office)
            ->whereNull('control_postoffice_id') // Control offices have no parent
            ->get(['location_id', 'name']);
    }

    if ($request->has('control_office')) {
        $spoList = Locations::where('control_postoffice_id', $request->control_office)
            ->get(['location_id', 'name']);
    }

    $months = DailySchedule::select('Date')
        ->distinct()
        ->orderBy('Date', 'asc')
        ->pluck('Date')
        ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now()));

    $startMonth = \Carbon\Carbon::parse($request->input('start_month', now()->format('Y-m')));
    $endMonth = \Carbon\Carbon::parse($request->input('end_month', now()->format('Y-m')));
    $startMonth = $startMonth->startOfMonth()->format('Y-m-d');
    $endMonth = $endMonth->endOfMonth()->format('Y-m-d');

    $dailyDateIds = DailySchedule::whereBetween('Date', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id + 1; // Decrease each ID by 1
            });

    $entries = collect();
    $finalCounts = [];
    $itemCounts = [];

    if ($request->filled('spo_office')) {
        $entries = EntrySummary::where('dpmg_id', $dpmgID)
            ->whereIn('daily_Date_id', $dailyDateIds)
            ->where('location_id', $request->spo_office)
            ->where('status', '!=', 'Cancelled')
            ->get();

        $locationCountsRaw = EntrySummary::where('dpmg_id', $dpmgID)
            ->whereIn('daily_Date_id', $dailyDateIds)
            ->where('location_id', $request->spo_office)
            ->where('status', '!=', 'Deleted')
            ->selectRaw('location_id, COUNT(*) as total')
            ->groupBy('location_id')
            ->pluck('total', 'location_id');

        $finalCounts[$request->spo_office] = $locationCountsRaw[$request->spo_office] ?? 0;

        $items = Items::all();
        foreach ($items as $item) {
            $acceptedCount = DailyAccepted::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
                ->sum('quantity');

            $deliveredCount = DailyDelivered::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
                ->sum('quantity');

            $itemCounts[$item->itemid] = [
                'item_name' => $item->item_name,
                'accepted' => $acceptedCount ?: 0,
                'delivered' => $deliveredCount ?: 0,
            ];
        }
    }

    $reportDate = DailySchedule::where('Date', '<=', now()->format('Y-m-d'))
        ->orderBy('Date', 'desc')
        ->first();

    return view('dpmgCount.dpmgMonthlyReport', compact(
        'entries',
        'startMonth',
        'endMonth',
        'finalCounts',
        'itemCounts',
        'dpmg_name',
        'months',
        'reportDate',
        'dpmgID',
        'dsOffices',
        'controlOffices',
        'spoList'
    ));
}

public function dpmgMonthlySummaryReport(Request $request, $id)
{
    $today = date("Y-m-d");
    $dpmgID = $id;
    $dpmg_name = DPMG::where('dpmg_id', $dpmgID)->value('dpmg_name');

    // Fetch DS offices under DPMG
    $dsOffices = Divsuprtnds::where('dpmg_id', $dpmgID)->get();

    // Fetch Control offices (initially empty, will be filtered via JS)
    $controlOffices = collect();
    $subPostOffices = collect();

    $selectedDS = $request->input('ds_office');
    $selectedControlOffice = $request->input('control_office');
    $selectedSPO = $request->input('spo_office');

    if ($selectedDS) {
        $controlOffices = Locations::where('divsup_id', $selectedDS)
            ->whereNull('control_postoffice_id')
            ->get();
    }

    if ($selectedControlOffice) {
        $subPostOffices = Locations::where('control_postoffice_id', $selectedControlOffice)->get();
    }

    $months = DailySchedule::select('Date')
        ->distinct()
        ->orderBy('Date', 'asc')
        ->pluck('Date')
        ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now()));

    $reportDate = DailySchedule::where('Date', '<=', $today)
        ->orderBy('Date', 'Desc')
        ->first();

    $startMonth = \Carbon\Carbon::parse($request->input('start_month', now()->format('Y-m')));
    $endMonth = \Carbon\Carbon::parse($request->input('end_month', now()->format('Y-m')));
    $startMonth = $startMonth->startOfMonth()->format('Y-m-d');
    $endMonth = $endMonth->endOfMonth()->format('Y-m-d');

    $dailyDateIds = DailySchedule::whereBetween('Date', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id + 1; // Decrease each ID by 1
            });
        // dd($dailyDateIds);

    $entriesQuery = EntrySummary::where('dpmg_id', $dpmgID)
        ->where('status', '!=', 'Cancelled')
        ->whereIn('daily_Date_id', $dailyDateIds);
        

    if ($selectedSPO) {
        $entriesQuery->where('location_id', $selectedSPO);
    }

    $entries = $entriesQuery->get();
    $relatedLocations = $entries->pluck('location_id')->unique();

    $locationCountsRaw = EntrySummary::where('dpmg_id', $dpmgID)
        ->where('status', '!=', 'Deleted')
        ->whereIn('daily_Date_id', $dailyDateIds)
        ->selectRaw('location_id, COUNT(*) as total')
        ->groupBy('location_id')
        ->pluck('total', 'location_id');

    $spo = Locations::whereIn('location_id', $relatedLocations)->get();
    $finalCounts = [];
    foreach ($spo as $location) {
        $finalCounts[$location->location_id] = $locationCountsRaw[$location->location_id] ?? 0;
    }
    // dd($finalCounts);

    $items = Items::all();
    $itemCounts = [];
    foreach ($items as $item) {
        $acceptedCount = DailyAccepted::where('item_id', $item->itemid)
            ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
            ->sum('quantity');

        $deliveredCount = DailyDelivered::where('item_id', $item->itemid)
            ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
            ->sum('quantity');

        $itemCounts[$item->itemid] = [
            'item_name' => $item->item_name,
            'accepted' => $acceptedCount ?: 0,
            'delivered' => $deliveredCount ?: 0,
        ];

    }

    return view('dpmgCount/dpmgMonthlySummary', [
        'entries' => $entries,
        'startDate' => $startMonth,
        'endDate' => $endMonth,
        'reportDate' => $reportDate,
        'relatedLocations' => $relatedLocations,
        'locationCounts' => $finalCounts,
        'spo' => $spo,
        'items' => $itemCounts,
        'dpmg_name' => $dpmg_name,
        'months' => $months,
        'dpmgID' => $dpmgID,
        'dsOffices' => $dsOffices,
        'controlOffices' => $controlOffices,
        'subPostOffices' => $subPostOffices,
        'selectedDS' => $selectedDS,
        'selectedControlOffice' => $selectedControlOffice,
        'selectedSPO' => $selectedSPO,
    ]);
}

public function islandWideReport(Request $request)
{
    $months = DailySchedule::select('Date')
        ->distinct()
        ->orderBy('Date', 'asc')
        ->pluck('Date')
        ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m'))
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now()));


    $startMonth = \Carbon\Carbon::parse($request->input('start_month', now()->format('Y-m')));
    $endMonth = \Carbon\Carbon::parse($request->input('end_month', now()->format('Y-m')));
    $startMonth = $startMonth->startOfMonth()->format('Y-m-d');
    $endMonth = $endMonth->endOfMonth()->format('Y-m-d');

    // dd($startMonth, $endMonth);

   
    $dailyDateIds = DailySchedule::whereBetween('Date', [$startMonth, $endMonth])
        ->pluck('daily_schedule_id');
    // Fetch all divsuprtnd records
    $divsuprtnds = Ds::all();

    // Initialize an array to store entry counts
    $entryCounts = [];

    // Iterate through each divsuprtnd and count entries within the date range
    foreach ($divsuprtnds as $divsuprtnd) {
        $entryCounts[$divsuprtnd->divsuprtnd_id] = [
            'divsuprtnd_name' => $divsuprtnd->divsuprtnd_name,
            'total_entries' => EntrySummary::where('divsuprtnd_id', $divsuprtnd->divsuprtnd_id)
                ->whereIn('daily_Date_id', $dailyDateIds)
                ->count(),
        ];
    }

    // Pass data to the view
    return view('islandCount/islandWide', compact('entryCounts', 'startMonth', 'endMonth', 'months'));
}



public function islandWideDailyItems(Request $request)
{
    // Get all DS Offices for dropdown
    $dsOffices = Divsuprtnds::all();

    // Get all unique months from DailySchedule table (format: Y-m)
    $months = DailySchedule::orderBy('Date', 'asc')
        ->pluck('Date')
        ->map(function ($date) {
            return Carbon::parse($date)->format('Y-m');
        })
        ->unique()
        ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now()))
        ->values();

    // Handle default filters
    $selectedDsOfficeId = $request->input('ds_office_id');
    $startMonth = $request->input('start_month', Carbon::now()->subMonth()->format('Y-m'));
    $endMonth = $request->input('end_month', Carbon::now()->format('Y-m'));

    // If no DS Office selected yet, just return dropdown
    if (!$selectedDsOfficeId) {
        return view('islandCount/islandWideDailyItems', [
            'dsOffices' => $dsOffices,
            'months' => $months,
            'selectedDsOfficeId' => null,
            'spoItemCounts' => [],
            'items' => [],
            'startMonth' => $startMonth,
            'endMonth' => $endMonth,
        ]);
    }

    // Get post offices under the selected DS office
    $postOffices = Locations::where('divsup_id', $selectedDsOfficeId)->get();

    // Get date range from start and end month
    $startDate = Carbon::parse($startMonth . '-01')->startOfMonth();
    $endDate = Carbon::parse($endMonth . '-01')->endOfMonth();

     $dailyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
        ->pluck('daily_schedule_id');

    // Get all relevant entries
    $entries = EntrySummary::where('status', '!=', 'Cancelled')
        ->whereIn('daily_Date_id', $dailyDateIds)
        ->whereIn('location_id', $postOffices->pluck('location_id'))
        ->get();
        //dd($entries);

    // Get all items
    $items = Items::all();

    // SPO-wise item summary
    $spoItemCounts = [];

    foreach ($postOffices as $postOffice) {
        $locationId = $postOffice->location_id;
        $locationName = $postOffice->name;

        $spoEntries = $entries->where('location_id', $locationId);

        $acceptedCounts = [];
        $deliveredCounts = [];

        foreach ($items as $item) {
            $accepted = DailyAccepted::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $spoEntries->pluck('data_Entry_id'))
                ->sum('quantity');

            $delivered = DailyDelivered::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $spoEntries->pluck('data_Entry_id'))
                ->sum('quantity');

            $acceptedCounts[$item->itemid] = $accepted ?: 0;
            $deliveredCounts[$item->itemid] = $delivered ?: 0;
        }

        $spoItemCounts[$locationId] = [
            'location' => $locationName,
            'accepted' => $acceptedCounts,
            'delivered' => $deliveredCounts,
        ];
    }

    return view('islandCount/islandWideDailyItems', [
        'dsOffices' => $dsOffices,
        'months' => $months,
        'selectedDsOfficeId' => $selectedDsOfficeId,
        'spoItemCounts' => $spoItemCounts,
        'items' => $items,
        'startMonth' => $startMonth,
        'endMonth' => $endMonth,
    ]);
}


public function islandWideMonthlyItems(Request $request)
{
    // Get all DS Offices for dropdown
    $dsOffices = Divsuprtnds::all();

    // Get all unique months from DailySchedule table (format: Y-m)
    $months = DailySchedule::orderBy('Date', 'asc')
        ->pluck('Date')
        ->map(function ($date) {
            return Carbon::parse($date)->format('Y-m');
        })
        ->unique()
       ->filter(fn($month) => \Carbon\Carbon::parse($month)->lessThanOrEqualTo(now()))
        ->values();

    // Handle default filters
    $selectedDsOfficeId = $request->input('ds_office_id');
    $startMonth = $request->input('start_month', Carbon::now()->subMonth()->format('Y-m'));
    $endMonth = $request->input('end_month', Carbon::now()->format('Y-m'));

    // If no DS Office selected yet, just return dropdown
    if (!$selectedDsOfficeId) {
        return view('islandCount/islandWideMonthlyItems', [
            'dsOffices' => $dsOffices,
            'months' => $months,
            'selectedDsOfficeId' => null,
            'spoItemCounts' => [],
            'items' => [],
            'startMonth' => $startMonth,
            'endMonth' => $endMonth,
        ]);
    }

    // Get post offices under the selected DS office
    $postOffices = Locations::where('divsup_id', $selectedDsOfficeId)->get();

    // Get date range from start and end month
    $startDate = Carbon::parse($startMonth . '-01')->startOfMonth();
    $endDate = Carbon::parse($endMonth . '-01')->endOfMonth();

     $dailyDateIds = DailySchedule::whereBetween('Date', [$startDate, $endDate])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id + 1; // Decrease each ID by 1
            });

    // Get all relevant entries
    $entries = EntrySummary::where('status', '!=', 'Cancelled')
        ->whereIn('daily_Date_id', $dailyDateIds)
        ->whereIn('location_id', $postOffices->pluck('location_id'))
        ->get();
        //dd($entries);

    // Get all items
    $items = Items::all();

    // SPO-wise item summary
    $spoItemCounts = [];

    foreach ($postOffices as $postOffice) {
        $locationId = $postOffice->location_id;
        $locationName = $postOffice->name;

        $spoEntries = $entries->where('location_id', $locationId);

        $acceptedCounts = [];
        $deliveredCounts = [];

        foreach ($items as $item) {
            $accepted = MonthlyAccepted::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $spoEntries->pluck('data_Entry_id'))
                ->sum('quantity');
                // dd($accepted);

            $delivered = MonthlyDelivered::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $spoEntries->pluck('data_Entry_id'))
                ->sum('quantity');
                // dd($delivered);

            $acceptedCounts[$item->itemid] = $accepted ?: 0;
            $deliveredCounts[$item->itemid] = $delivered ?: 0;
        }

        $spoItemCounts[$locationId] = [
            'location' => $locationName,
            'accepted' => $acceptedCounts,
            'delivered' => $deliveredCounts,
        ];
    }

    return view('islandCount/islandWideMonthlyItems', [
        'dsOffices' => $dsOffices,
        'months' => $months,
        'selectedDsOfficeId' => $selectedDsOfficeId,
        'spoItemCounts' => $spoItemCounts,
        'items' => $items,
        'startMonth' => $startMonth,
        'endMonth' => $endMonth,
    ]);
}



public function generateDsReport(Request $request)
    {
        $start_date = $request->start_date;
        $end_date = $request->end_date;

        $reportDate = DailySchedule::where('Date', '<=', now()->toDateString())
        ->orderBy('Date', 'Desc')
        ->first();

           // Define SPO locations
           $spo = [
            ['id' => 1, 'name' => "Adippala"],
            ['id' => 2, 'name' => "Wilpotha"],
            ['id' => 3, 'name' => "Chilaw"],
            ['id' => 4, 'name' => "Galle"],
            ['id' => 5, 'name' => "Pankudawa"],
        ];
        
        // Fetch the entries again for the report generation
        $entries = EntrySummary::whereBetween('created_at', [$start_date, $end_date])->get();
        
        // Generate PDF from the Blade view
        $pdf = PDF::loadView('ds_report_pdf', compact('entries', 'start_date', 'end_date','spo','reportDate'));
        
        // Download the PDF
        return $pdf->download('ds_report_' . $start_date . '_to_' . $end_date . '.pdf');
    }

    public function generateDsMonthlyPDFReport(Request $request)
    {
        // Get request parameters
        $startMonth = $request->start_month;
        $endMonth = $request->end_month;

        // Fetch data from the database (modify this as per your model structure)
        $results = [
            // Example data structure, replace with actual DB query
            ['data_Entry_id' => 1, 'location_name' => 'Location A', 'created_at' => '2025-02-01', 'status' => 'Completed'],
            ['data_Entry_id' => 2, 'location_name' => 'Location B', 'created_at' => '2025-02-05', 'status' => 'Pending'],
        ];

        // Format the date range
        $startMonth = Carbon::parse($startMonth)->format('Y-F');
        $endMonth = Carbon::parse($endMonth)->format('Y-F');

        // Load the PDF view with data
        $pdf = PDF::loadView('dsMonthlyReportPDF', compact('results', 'startMonth', 'endMonth'));

        // Download the PDF
        return $pdf->download("DS_Monthly_Report_{$startMonth}_to_{$endMonth}.pdf");
    }




}




