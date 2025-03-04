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
use App\Models\Items;
use App\Models\DPMG;
use App\Models\MonthlyDelivered;
use App\Models\MonthlyAccepted;
use App\Models\Ds;

class ReportController extends Controller
{


public function subPOReport(Request $request)
{
    // Hardcoded location_id (subPO ID) for now
    $subPOId = 1;
    $subPOName = "Adippala"; 
    //$location_id=1;
    $today=date("Y-m-d");
    //dd($today);
    $reportDate=DailySchedule::where('Date','<=',$today)->orderby('Date','Desc')->first();
    

    // Get date range from request (default to current month if not provided)
    $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
    $endDate = $request->input('end_date', now()->toDateString());

    // Fetch all data entries related to the subPO within the date range
    $entries = EntrySummary::where('location_id', $subPOId)
    ->where('status', '!=', 'Deleted')
    ->whereBetween('created_at', [
        \Carbon\Carbon::parse($startDate)->startOfDay(), // Sets time to 00:00:00
        \Carbon\Carbon::parse($endDate)->endOfDay()     // Sets time to 23:59:59
    ])
    ->get();

        //dd($entries);

    return view('subpo_report', compact('entries', 'startDate', 'endDate','reportDate','subPOName'));
}

public function showEntryDetails($id)
{
    $location_id=3;
    $data_entry_location_id=3;

    // Load the main summary record
    $entry = EntrySummary::findOrFail($id);

    // Load the related daily schedule record. Assumes EntrySummary has 'daily_Date_id' pointing to DailySchedule
    $schedule = DailySchedule::find($entry->daily_Date_id);

    // Load related details (daily accepted, delivered, monthly accepted, delivered)
    $Items= Items::get();
    $dailyAccepted = DailyAccepted::with('items')->where('data_Entry_id', $id)->get();
    //dd($dailyAccepted);
    $dailyDelivered = DailyDelivered::with('items')->where('data_Entry_id', $id)->get();
    //$dailyDelivered = DB::table('daily_delivered_details')->where('data_Entry_id', $id)->get();
    $monthlyAccepted = DB::table('monthly_accepted_details')->where('data_Entry_id', $id)->get();
    $monthlyDelivered = DB::table('monthly_delivered_details')->where('data_Entry_id', $id)->get();

    // Fetch the item id from daily_accepted_details or daily_delivered_details if available
    $item = null;
    $itemId = null;
    $itemName = 'Item not found';
    $location_name="Chilaw";
    $dpmg_id=1;
    $dpmg_name=DPMG::where('dpmg_id',$dpmg_id)->pluck('dpmg_name')->first();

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
        'monthlyAccepted', 'monthlyDelivered', 'itemName', 'itemId', 'item','Items','location_name','dpmg_name',
        'data_entry_location_id',
    ));
}


public function coReport(Request $request)
{
    $today = date("Y-m-d");
    $dataEntryLocationId = 3; // Hardcoded for now
    $dataEntryLocationName = "Chilaw";

    // Define SPO locations
    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];

    // Get the latest report date from DailySchedule
    $reportDate = DailySchedule::where('Date', '<=', $today)
        ->orderBy('Date', 'Desc')
        ->first();

    // Get date range from request (default: current month)
    $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
    $endDate = $request->input('end_date', now()->toDateString());

    // Fetch entries where data_entry_location_id = 1, status is NOT 'cancelled', and within the date range
    $entries = EntrySummary::where('data_entry_location_id',$dataEntryLocationId)
        ->where('status', '!=', 'Deleted')
        ->whereBetween('created_at', [\Carbon\Carbon::parse($startDate)->startOfDay(),
        \Carbon\Carbon::parse($endDate)->endOfDay()])
        ->get();

    // Extract unique location_ids linked to these entries
    $relatedLocations = $entries->pluck('location_id')->unique();

    // Get count of entries for each location_id
    $locationCounts = EntrySummary::where('data_entry_location_id', $dataEntryLocationId)
        ->where('status', '!=', 'Deleted')
        ->whereBetween('created_at', 
        [
        \Carbon\Carbon::parse($startDate)->startOfDay(),
        \Carbon\Carbon::parse($endDate)->endOfDay()])
        ->selectRaw('location_id, COUNT(*) as total')
        ->groupBy('location_id')
        ->pluck('total', 'location_id'); // Returns an associative array [location_id => total]

        //dd($locationCounts);
    // Ensure all SPO locations are included, even if they have zero entries
    $finalCounts = [];
    foreach ($spo as $location) {
        $finalCounts[$location['id']] = $locationCounts[$location['id']] ?? 0;
    }

    return view('coReport', [
        'entries' => $entries,
        'startDate' => $startDate,
        'endDate' => $endDate,
        'reportDate' => $reportDate,
        'relatedLocations' => $relatedLocations,
        'locationCounts' => $finalCounts, // Use finalCounts to ensure all locations are included
        'spo' => $spo,
        'dataEntryLocationName' => $dataEntryLocationName,

        //dd($finalCounts)
    ]);
}

public function cosummary(Request $request)
{
    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];
    $dataEntryLocationId = 3;
    $dataEntryLocationName = "Chilaw";

        // Get date range from request (default: current month)
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->toDateString());

    $locationCounts = EntrySummary::where('data_entry_location_id', $dataEntryLocationId)
        ->where('status', '!=', 'Deleted')
        ->whereBetween('created_at', 
        [
        \Carbon\Carbon::parse($startDate)->startOfDay(),
        \Carbon\Carbon::parse($endDate)->endOfDay()])
        ->selectRaw('location_id, COUNT(*) as total')
        ->groupBy('location_id')
        ->pluck('total', 'location_id'); // Returns an associative array [location_id => total]

        //dd($locationCounts);
    // Ensure all SPO locations are included, even if they have zero entries
    $finalCounts = [];
    foreach ($spo as $location) {
        $finalCounts[$location['id']] = $locationCounts[$location['id']] ?? 0;
    }

    return view('cosummary', compact('spo', 'locationCounts','dataEntryLocationName'));
}

public function dsReport(Request $request)
{
    $today = date("Y-m-d");  // Current date
    $dsID = 5; // Hardcoded for now 
    $dsOfficeName = "Chilaw"; // Hardcoded for now   

    // Define SPO locations
    $spo = [
        ['id' => 1, 'name' => "Adippala","control_post_office_id"=>3,'class'=>"spo"],
        ['id' => 2, 'name' => "Wilpotha","control_post_office_id"=>3,'class'=>"spo"],
        ['id' => 3, 'name' => "Chilaw","control_post_office_id"=>null,'class'=>"class1"],
        ['id' => 4, 'name' => "Pankudawa","control_post_office_id"=>null,'class'=>"class2"],
        ['id' => 5, 'name' => "Pankudawa spo","control_post_office_id"=>4,'class'=>"spo"],
    ];

    // Convert SPO array into an associative array [id => name]
    $spoMap = collect($spo)->pluck('name', 'id')->toArray();

    // Get all distinct months from the daily_schedule table in descending order (format: Year-Month)
    $months = DailySchedule::select('Month')
        ->distinct()
        ->orderBy('Month', 'desc')
        ->pluck('Month');

    $currentMonth = Carbon::now();
    // Get the latest report date from DailySchedule
    $reportDate = DailySchedule::where('Date', '<=', $today)
        ->orderBy('Date', 'Desc')
        ->first();
    
    // Set default start and end months as the current month
    $startMonth = Carbon::parse($request->input('start_month', $currentMonth->format('Y-m')));
    $endMonth = Carbon::parse($request->input('end_month', $currentMonth->format('Y-m')));
    
    // Set first and last date of selected months
    $startDate = $startMonth->startOfMonth()->format('Y-m-1');
    $endDate = $endMonth->endOfMonth()->format('Y-m-t');

    //dd($startDate,$endDate);
    
    // Fetch daily_schedule_id's within the given date range
    $dailyDateIds = DailySchedule::whereBetween('date', [$startDate, $endDate])
        ->pluck('daily_schedule_id');
        //dd($dailyDateIds);

    // Initialize result arrays
    $results = [];
    $locationCounts = [];

    // Initialize all SPO locations with zero count
    foreach ($spo as $location) {
        $locationCounts[$location['id']] = 0;
    }

    if ($dailyDateIds->isNotEmpty()) {
        // Fetch all matching entries where divsuprtnd_id (dsID) = 5
        $entries = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->where('divsuprtnd_id', $dsID)
            ->get();

            //dd($entries);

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

            //dd($results);

            // Increment the location count
            $locationCounts[$entry->location_id]++;
        }
    }
    return view('dsReports', compact('months','spo','reportDate','entries', 'results', 'startMonth', 'endMonth', 'locationCounts', 'spoMap', 'dsOfficeName'));
}

public function dsReportSummary(Request $request)
{  
    $today = date("Y-m-d");  // Current date 
    $dsID = 5;
    $dsOfficeName = "Chilaw";
    $spo = [
        ['id' => 1, 'name' => "Adippala","control_post_office_id"=>3,'class'=>"spo"],
        ['id' => 2, 'name' => "Wilpotha","control_post_office_id"=>3,'class'=>"spo"],
        ['id' => 3, 'name' => "Chilaw","control_post_office_id"=>null,'class'=>"class1"],
        ['id' => 4, 'name' => "Pankudawa","control_post_office_id"=>null,'class'=>"class2"],
        ['id' => 5, 'name' => "Pankudawa spo","control_post_office_id"=>4,'class'=>"spo"],
    ];


    // Get all distinct months from the daily_schedule table in descending order (format: Year-Month)
    $months = DailySchedule::select('Month')
        ->distinct()
        ->orderBy('Month', 'desc')
        ->pluck('Month');

    $currentMonth = Carbon::now();

    // Set default start and end months as the current month
    $startMonth = Carbon::parse($request->input('start_month', $currentMonth->format('Y-m')));
    $endMonth = Carbon::parse($request->input('end_month', $currentMonth->format('Y-m')));

    // Set first and last date of selected months
    $startMonth = $startMonth->startOfMonth()->format('Y-m-1');
    $endMonth = $endMonth->endOfMonth()->format('Y-m-t');

    // Get IDs of SPOs related to dsID
    $relatedSPOs = collect($spo)
        ->where('class', 'spo')
        ->pluck('id')
        ->toArray();

    // Fetch counts for each SPO location related to dsID
    $locationCounts = EntrySummary::where('divsuprtnd_id', $dsID)
        ->whereIn('location_id', $relatedSPOs)
        ->where('status', '!=', 'Deleted')
        ->whereBetween('created_at', [
            Carbon::parse($startMonth)->startOfDay(),
            Carbon::parse($endMonth)->endOfDay()
        ])
        ->selectRaw('location_id, COUNT(*) as total')
        ->groupBy('location_id')
        ->pluck('total', 'location_id');

    // Ensure all SPO locations are included
    $finalCounts = [];
    foreach ($relatedSPOs as $locationId) {
        $finalCounts[$locationId] = $locationCounts[$locationId] ?? 0;
    }

    // Return summary view
    return view('dsReportsSummary', [
        'startDate' => $startMonth,
        'endDate' => $endMonth,
        'locationCounts' => $finalCounts,
        'spo' => $spo,
        'dsOfficeName' => $dsOfficeName,
        'months' => $months,
    ]);
}



public function dsMonthlyReport(Request $request)
{
    $dsID = 5; // Hardcoded for now
    $dsOfficeName = "Chilaw"; // Hardcoded for now

    // Hardcoded locations
    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];

    // Convert SPO array into an associative array [id => name]
    $spoMap = collect($spo)->pluck('name', 'id')->toArray();

    // Get all distinct months from the daily_schedule table in descending order
    $months = DailySchedule::select('Month')
        ->distinct()
        ->orderBy('Month', 'desc')
        ->pluck('Month');

    // Set the default month to the previous month (relative to the current month)
    $currentMonth = Carbon::now();
    $previousMonth = $currentMonth->subMonth()->format('Y-m');

    // Get selected start and end months from the request, or default to previous month
    $startMonth = $request->input('start_month', $previousMonth);
    $endMonth = $request->input('end_month', $previousMonth);

    // Initialize result arrays
    $results = [];
    $locationCounts = [];

    // Initialize all SPO locations with zero count
    foreach ($spo as $location) {
        $locationCounts[$location['id']] = 0;
    }

    if ($startMonth && $endMonth) {
        // Fetch daily_schedule_id's that match the selected months
        $dailyDateIds = DailySchedule::whereBetween('Month', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id - 1; // Decrease each ID by 1
            });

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

            // Increment the location count
            $locationCounts[$entry->location_id]++;
        }
    }

    return view('dsMonthlyReport', compact('months', 'results', 'startMonth', 'endMonth', 'locationCounts', 'spoMap', 'dsOfficeName'));
}


public function dsMonthlySummaryReport(Request $request)
{
    $dsID = 5; // Hardcoded for now
    $dsOfficeName = "Chilaw"; // Hardcoded for now

    // Hardcoded locations
    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];

    // Convert SPO array into an associative array [id => name]
    $spoMap = collect($spo)->pluck('name', 'id')->toArray();

    // Get all distinct months from the daily_schedule table in descending order
    $months = DailySchedule::select('Month')
        ->distinct()
        ->orderBy('Month', 'desc')
        ->pluck('Month');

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
        $dailyDateIds = DailySchedule::whereBetween('Month', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id - 1; // Decrease each ID by 1
            });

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

            // Increment the location count
            $locationCounts[$entry->location_id]++;
        }
    }

    return view('dsMonthlySummary', compact('spo', 'months', 'results', 'startMonth', 'endMonth', 'locationCounts', 'spoMap','dsOfficeName'));
}


public function dpmgDailyReport(Request $request)
{
    $dpmgID = 2; // Hardcoded for now
    $dpmg_name = "Colombo";

    // Define SPO locations
    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];

    // Get available months from DailySchedule
    $months = DailySchedule::select('Month')
        ->distinct()
        ->orderBy('Month', 'desc')
        ->pluck('Month');

    // Get selected month from the request, default to previous month
    $selectedMonth = $request->input('month', now()->subMonth()->format('Y-m'));

    $today = date("Y-m-d");

    // Get the latest report date from DailySchedule
    $reportDate = DailySchedule::where('Date', '<=', $today)
        ->orderBy('Date', 'Desc')
        ->first();

    // Find the daily_schedule_id for the selected month
    $dailyScheduleIDs = DailySchedule::where('Month', $selectedMonth)
        ->pluck('daily_schedule_id');

    // Find the daily_date_id from EntrySummary related to the found daily_schedule_ids
    $dailyDateIDs = EntrySummary::where('dpmg_id', $dpmgID)
        ->whereIn('daily_Date_id', $dailyScheduleIDs)
        ->pluck('daily_Date_id')
        ->unique();

    // Fetch entries related to the found daily_date_ids
    $entries = EntrySummary::where('dpmg_id', $dpmgID)
        ->whereIn('daily_Date_id', $dailyDateIDs)
        ->where('status', '!=', 'Cancelled')
        ->get();

    // Extract unique location_ids linked to these entries
    $relatedLocations = $entries->pluck('location_id')->unique();

    // Get count of entries for each location_id
    $locationCounts = EntrySummary::where('dpmg_id', $dpmgID)
        ->whereIn('daily_Date_id', $dailyDateIDs)
        ->where('status', '!=', 'Deleted')
        ->selectRaw('location_id, COUNT(*) as total')
        ->groupBy('location_id')
        ->pluck('total', 'location_id');

    // Ensure all SPO locations are included, even if they have zero entries
    $finalCounts = [];
    foreach ($spo as $location) {
        $finalCounts[$location['id']] = $locationCounts[$location['id']] ?? 0;
    }

    // Retrieve all items
    $items = Items::all();

    // Initialize an array to store accepted and delivered counts for each item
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

    return view('dpmgDailyReport', [
        'entries' => $entries,
        'selectedMonth' => $selectedMonth,
        'relatedLocations' => $relatedLocations,
        'locationCounts' => $finalCounts,
        'spo' => $spo,
        'items' => $itemCounts,
        'dpmg_name' => $dpmg_name,
        'months' => $months,
        'reportDate' => $reportDate,
    ]);
}

public function dpmgDailySummaryReport(Request $request)
{
    $today = date("Y-m-d");
    $dpmgID = 2; // Hardcoded for now
    $dpmg_name="colombo";

    // Define SPO locations
    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];

    // Get the latest report date from DailySchedule
    $reportDate = DailySchedule::where('Date', '<=', $today)
        ->orderBy('Date', 'Desc')
        ->first();

    // Get date range from request (default: current month)
    $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
    $endDate = $request->input('end_date', now()->toDateString());



    // Fetch entries related to the given dpmg_id and within the date range
    $entries = EntrySummary::where('dpmg_id', $dpmgID)
        ->where('status', '!=', 'Cancelled')
        ->whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])
        ->get();

    // Extract unique location_ids linked to these entries
    $relatedLocations = $entries->pluck('location_id')->unique();

    // Get count of entries for each location_id
    $locationCounts = EntrySummary::where('dpmg_id', $dpmgID)
        ->where('status', '!=', 'Deleted')
        ->whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])
        ->selectRaw('location_id, COUNT(*) as total')
        ->groupBy('location_id')
        ->pluck('total', 'location_id');

    // Ensure all SPO locations are included, even if they have zero entries
    $finalCounts = [];
    foreach ($spo as $location) {
        $finalCounts[$location['id']] = $locationCounts[$location['id']] ?? 0;
    }

    // Retrieve all items
    $items = Items::all();

    // Initialize an array to store accepted and delivered counts for each item
    $itemCounts = [];

    foreach ($items as $item) {
        $acceptedCount = DailyAccepted::where('item_id', $item->itemid)
            ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
            ->sum('quantity');

        $deliveredCount = DailyDelivered::where('item_id', $item->itemid)
            ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
            ->sum('quantity');

        // Store in the associative array
        $itemCounts[$item->itemid] = [
            'item_name' => $item->item_name,
            'accepted' => $acceptedCount ?: 0, // If null, default to 0
            'delivered' => $deliveredCount ?: 0,
        ];
    }

    return view('dpmgDailySummary', [
        'entries' => $entries,
        'startDate' => $startDate,
        'endDate' => $endDate,
        'reportDate' => $reportDate,
        'relatedLocations' => $relatedLocations,
        'locationCounts' => $finalCounts,
        'spo' => $spo,
        'items' => $itemCounts, // Pass item count details to the view
        'dpmg_name'=>$dpmg_name,
    ]);
}

public function dpmgMonthlyReport(Request $request)
{
    $dpmgID = 2; // Hardcoded for now
    $dpmg_name = "colombo";

    // Hardcoded SPO locations
    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];

    // Convert SPO array into an associative array [id => name]
    $spoMap = collect($spo)->pluck('name', 'id')->toArray();

    // Get all distinct months from the daily_schedule table in descending order
    $months = DailySchedule::select('Month')
        ->distinct()
        ->orderBy('Month', 'desc')
        ->pluck('Month');

    // Get the current month in `Y-m` format (e.g., 2025-02)
    $currentMonth = now()->format('Y-m');

    // Get selected start and end months from the request or default to the previous month
    if ($request->has('start_month') && $request->has('end_month')) {
        $startMonth = Carbon::parse($request->input('start_month'))->format('Y-m-01');
        $endMonth = Carbon::parse($request->input('end_month'))->format('Y-m-t');
    } else {
        $startMonth = Carbon::now()->subMonth()->format('Y-m-01');
        $endMonth = Carbon::now()->subMonth()->format('Y-m-t');
    }

    // if($startMonth==null || $endMonth==null){
    //     $startMonth = date('Y-m');
    //     $endMonth = date('Y-m');
    // }
    //dd($startMonth,$endMonth);

    // Initialize result arrays
    $results = [];
    $locationCounts = [];

    // Initialize all SPO locations with zero count
    foreach ($spo as $location) {
        $locationCounts[$location['id']] = 0;
    }

    // Retrieve all items
    $items = Items::all();

    // Initialize an array to store accepted and delivered counts for each item
    $itemCounts = [];

    // Set default counts for each item
    foreach ($items as $item) {
        $itemCounts[$item->itemid] = [
            'item_name' => $item->item_name,
            'accepted' => 0,
            'delivered' => 0,
        ];
    }

    if ($startMonth && $endMonth) {
        // Fetch daily_schedule_id's that match the selected months
        $dailyDateIds = DailySchedule::whereBetween('Month', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id - 1; // Decrease each ID by 1
            });
//dd($dailyDateIds);
        // Fetch all matching entries where dpmg_id = 2
        $entries = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->where('dpmg_id', $dpmgID)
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
        
            // Increment the location count
            $locationCounts[$entry->location_id]++;
        }

        // Calculate item accepted and delivered counts
        foreach ($items as $item) {
            $acceptedCount = MonthlyAccepted::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
                ->sum('quantity');

            $deliveredCount = MonthlyDelivered::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
                ->sum('quantity');

            // Store in the associative array
            $itemCounts[$item->itemid] = [
                'item_name' => $item->item_name,
                'accepted' => $acceptedCount ?: 0, // If null, default to 0
                'delivered' => $deliveredCount ?: 0,
            ];
        }
    }

    return view('dpmgMonthlyReport', compact('months', 'results', 'startMonth', 'endMonth', 'locationCounts', 'spoMap', 'items', 'itemCounts', 'dpmg_name', 'entries'));
}


public function dpmgMonthlySummaryReport(Request $request)
{
    $dpmgID = 2; // Hardcoded for now
    $dpmg_name = "Colombo";

    // Hardcoded SPO locations
    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];
    
    // Convert SPO array into an associative array [id => name]
    $spoMap = collect($spo)->pluck('name', 'id')->toArray();

    // Get all distinct months from the daily_schedule table in descending order
    $months = DailySchedule::select('Month')
        ->distinct()
        ->orderBy('Month', 'desc')
        ->pluck('Month');

    // Get selected start and end months from the request or default to the previous month
    if ($request->has('start_month') && $request->has('end_month')) {
        $startMonth = Carbon::parse($request->input('start_month'))->format('Y-m-01');
        $endMonth = Carbon::parse($request->input('end_month'))->format('Y-m-t');
    } else {
        $startMonth = Carbon::now()->subMonth()->format('Y-m-01');
        $endMonth = Carbon::now()->subMonth()->format('Y-m-t');
    }
    //dd($startMonth,$endMonth);

    // Initialize result arrays
    $results = [];
    $locationCounts = [];

    // Initialize all SPO locations with zero count
    foreach ($spo as $location) {
        $locationCounts[$location['id']] = 0;
    }

    // Retrieve all items
    $items = Items::all();

    // Initialize an array to store accepted and delivered counts for each item
    $itemCounts = [];

    // Set default counts for each item
    foreach ($items as $item) {
        $itemCounts[$item->itemid] = [
            'item_name' => $item->item_name,
            'accepted' => 0,
            'delivered' => 0,
        ];
    }

    if ($startMonth && $endMonth) {
        // Fetch daily_schedule_id's that match the selected months
       
        
            $dailyDateIds = DailySchedule::whereBetween('Month', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id - 1; // Decrease each ID by 1
            });
        
       
        
        // Fetch all matching entries where dpmg_id = 2
        $entries = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->where('dpmg_id', $dpmgID)
            ->get();
            //dd($entries);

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

            // Increment the location count
            $locationCounts[$entry->location_id]++;
        }

        // Calculate item accepted and delivered counts
        foreach ($items as $item) {
            $acceptedCount = MonthlyAccepted::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
                ->sum('quantity');

            $deliveredCount = MonthlyDelivered::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
                ->sum('quantity');

            // Store in the associative array
            $itemCounts[$item->itemid] = [
                'item_name' => $item->item_name,
                'accepted' => $acceptedCount ?: 0, // If null, default to 0
                'delivered' => $deliveredCount ?: 0,
            ];
        }
    }

    return view('dpmgMonthlySummary', compact('months', 'results', 'startMonth', 'endMonth', 'locationCounts', 'spoMap', 'items', 'itemCounts', 'dpmg_name'));
}

public function islandWideReport(Request $request)
{
    // Get start and end date from request (default: current month)
    $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
    $endDate = $request->input('end_date', now()->toDateString());

    // Fetch all divsuprtnd records
    $divsuprtnds = Ds::all();

    // Initialize an array to store entry counts
    $entryCounts = [];

    // Iterate through each divsuprtnd and count entries within the date range
    foreach ($divsuprtnds as $divsuprtnd) {
        $entryCounts[$divsuprtnd->divsuprtnd_id] = [
            'divsuprtnd_name' => $divsuprtnd->divsuprtnd_name,
            'total_entries' => EntrySummary::where('divsuprtnd_id', $divsuprtnd->divsuprtnd_id)
                ->whereBetween('created_at', [
                    Carbon::parse($startDate)->startOfDay(), // Sets time to 00:00:00
                    Carbon::parse($endDate)->endOfDay()      // Sets time to 23:59:59
                ])
                ->count(),
        ];
    }

    // Pass data to the view
    return view('islandWide', compact('entryCounts', 'startDate', 'endDate'));
}

public function islandWideDailyItems(Request $request)
{
    // Define SPO locations
    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];

    // Get the latest report date from DailySchedule
    $reportDate = DailySchedule::where('Date', '<=', now()->toDateString())
        ->orderBy('Date', 'Desc')
        ->first();

    // Get date range from request (default: current month)
    $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
    $endDate = $request->input('end_date', now()->toDateString());

    // Fetch entries within the given date range
    $entries = EntrySummary::where('status', '!=', 'Cancelled')
        ->whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])
        ->get();

    // Extract unique location_ids from entries
    $relatedLocations = $entries->pluck('location_id')->unique();

    // Initialize an array to store SPO-wise item counts
    $spoItemCounts = [];

    foreach ($spo as $location) {
        $locationId = $location['id'];

        // Get entries for the specific SPO location
        $spoEntries = $entries->where('location_id', $locationId);

        // Initialize accepted and delivered item counts for each location
        $acceptedCounts = [];
        $deliveredCounts = [];

        // Retrieve all items
        $items = Items::all();

        foreach ($items as $item) {
            // Get total accepted quantity per item for the location
            $acceptedCount = DailyAccepted::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $spoEntries->pluck('data_Entry_id'))
                ->sum('quantity');

            // Get total delivered quantity per item for the location
            $deliveredCount = DailyDelivered::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $spoEntries->pluck('data_Entry_id'))
                ->sum('quantity');

            // Store counts in an array
            $acceptedCounts[$item->itemid] = $acceptedCount ?: 0; // Default to 0 if null
            $deliveredCounts[$item->itemid] = $deliveredCount ?: 0;
        }

        // Store data for each location
        $spoItemCounts[$locationId] = [
            'location' => $location['name'],
            'accepted' => $acceptedCounts,
            'delivered' => $deliveredCounts,
        ];
    }

    return view('islandWideDailyItems', [
        'startDate' => $startDate,
        'endDate' => $endDate,
        'reportDate' => $reportDate,
        'spo' => $spo,
        'spoItemCounts' => $spoItemCounts, // Pass data to Blade
        'items' => $items, // Pass all items for table headers
    ]);
}

public function islandWideMonthlyItems(Request $request)
{
    // Define SPO locations
    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];

    // Get the latest report date from DailySchedule
    $months = DailySchedule::select('Month')
        ->distinct()
        ->orderBy('Month', 'desc')
        ->pluck('Month');


    // Check if user provided a date range, otherwise set to the previous month
    if ($request->has('start_month') && $request->has('end_month')) {
        $startMonth = Carbon::parse($request->input('start_month'))->format('Y-m-01');
        $endMonth = Carbon::parse($request->input('end_month'))->format('Y-m-28');
    } else {
        $startMonth = Carbon::now()->subMonth()->format('Y-m-01');
        $endMonth = Carbon::now()->subMonth()->format('Y-m-28');
    }
    //dd($startMonth,$endMonth);

    // Fetch entries within the given date range
    $entries = EntrySummary::where('status', '!=', 'Cancelled')
        ->whereBetween('created_at', [$startMonth, $endMonth])
        ->get();

    // Initialize an array to store SPO-wise item counts
    $spoItemCounts = [];

    foreach ($spo as $location) {
        $locationId = $location['id'];

        // Get entries for the specific SPO location
        $spoEntries = $entries->where('location_id', $locationId);

        // Initialize accepted and delivered item counts for each location
        $acceptedCounts = [];
        $deliveredCounts = [];

        // Retrieve all items
        $items = Items::all();

        foreach ($items as $item) {
            // Get total accepted quantity per item for the location
            $acceptedCount = MonthlyAccepted::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $spoEntries->pluck('data_Entry_id'))
                ->sum('quantity');

            // Get total delivered quantity per item for the location
            $deliveredCount = MonthlyDelivered::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $spoEntries->pluck('data_Entry_id'))
                ->sum('quantity');

            // Store counts in an array
            $acceptedCounts[$item->itemid] = $acceptedCount ?: 0; // Default to 0 if null
            $deliveredCounts[$item->itemid] = $deliveredCount ?: 0;
        }

        // Store data for each location
        $spoItemCounts[$locationId] = [
            'location' => $location['name'],
            'accepted' => $acceptedCounts,
            'delivered' => $deliveredCounts,
        ];
    }

    return view('islandWideMonthlyItems', [
        'startMonth' => $startMonth,
        'endMonth' => $endMonth,
        'months' => $months,
        'spo' => $spo,
        'spoItemCounts' => $spoItemCounts, // Pass data to Blade
        'items' => $items, // Pass all items for table headers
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




