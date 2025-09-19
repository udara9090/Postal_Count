<?php

namespace App\Http\Controllers;

use App\Models\Divsuprtnds;
use App\Models\DPMG;
use App\Models\Locations;
use Illuminate\Http\Request;
use App\Models\RevenueDataEntered;
use App\Models\Months;
use Carbon\Carbon;
use App\Models\RevenueDetails;
use App\Models\RevenueItems;
use Illuminate\Support\Facades\DB;
use App\Models\AnnualTarget;

class ReportsGenerate extends Controller
{
    public function RevenueSubPodashboard()
    {
        $subPoId=3462;
        // Fetch the sub post office name
        $subPoName = Locations::where('location_id', $subPoId)->value('name');

        $year = Carbon::now()->year;
    $startOfYear = Carbon::now()->startOfYear()->toDateString();
    $today = Carbon::now()->endOfMonth()->toDateString();

        // dd($startOfYear, $today);
    // ✅ 1. Fetch the annual target value for this PO
    $target = AnnualTarget::where('post_office_id', $subPoId)
        ->where('year', $year)
        ->value('target_value');

    // ✅ 2. Fetch all RevenueDataEntered entries in the date range
    $entryIds = RevenueDataEntered::where('location_id', $subPoId)
        ->whereBetween('month', [$startOfYear, $today])
        ->pluck('revenueEntry_id');
    // dd($entryIds);
    // ✅ 3. Sum total revenue
    $totalRevenue = RevenueDetails::whereIn('revenueEntry_id', $entryIds)
        ->sum('Revenue');
    // dd($totalRevenue);
    // ✅ 4. Calculate remaining target (if target exists)
    $remaining = $target !== null ? max($target - $totalRevenue, 0) : null;

        return view('subPo/subPoDashboard', compact('subPoName','subPoId', 'target', 'totalRevenue', 'remaining'));
    }

    public function controlPodashboard()
    {
        $controlPoId=540;
        // Fetch the sub post office name
        $controlPoName = Locations::where('location_id', $controlPoId)->value('name');
        
        $year = Carbon::now()->year;
    $startOfYear = Carbon::now()->startOfYear()->toDateString();
    $today = Carbon::now()->endOfMonth()->toDateString();


    // ✅ 1. Fetch the annual target value for this PO
    $target = AnnualTarget::where('post_office_id', $controlPoId)
        ->where('year', $year)
        ->value('target_value');

    // ✅ 2. Fetch all RevenueDataEntered entries in the date range
    $entryIds = RevenueDataEntered::where('location_id', $controlPoId)
        ->whereBetween('month', [$startOfYear, $today])
        ->pluck('revenueEntry_id');
        // dd($entryIds);
    // ✅ 3. Sum total revenue
    $totalRevenue = RevenueDetails::whereIn('revenueEntry_id', $entryIds)
        ->sum('Revenue');
        // dd($totalRevenue);
    // ✅ 4. Calculate remaining target (if target exists)
    $remaining = $target !== null ? max($target - $totalRevenue, 0) : null;

        return view('controllOffice/controlPodashboard', compact('controlPoName', 'target', 'totalRevenue', 'remaining','controlPoId'));
    }

    public function dsPodashboard()
{
    $dsOfficeId = 19; // Replace with Auth or session-based logic if needed
    $userPrevilege = 'ds'; // Example privilege, replace with actual auth logic

    // ✅ 1. Get DS Office Name
    $dsOfficeName = Divsuprtnds::where('divsuprtnd_id', $dsOfficeId)->value('divsuprtnd_name');

    // ✅ 2. Get current year and date range
    $year = Carbon::now()->year;
    $startOfYear = Carbon::now()->startOfYear()->toDateString();
    $today = Carbon::now()->endOfMonth()->toDateString();


    // ✅ 3. Get all post offices under this DS office
    $postOfficeIds = Locations::where('divsup_id', $dsOfficeId)->pluck('location_id');

    // ✅ 4. Fetch total annual target for all post offices under DS
    $target = AnnualTarget::whereIn('post_office_id', $postOfficeIds)
        ->where('year', $year)
        ->sum('target_value');

    // ✅ 5. Fetch all RevenueDataEntered entries for those post offices
    $entryIds = RevenueDataEntered::whereIn('location_Id', $postOfficeIds)
        ->whereBetween('month', [$startOfYear, $today])
        ->pluck('revenueEntry_id');

    // ✅ 6. Calculate total revenue
    $totalRevenue = RevenueDetails::whereIn('revenueEntry_id', $entryIds)
        ->sum('Revenue');

    // ✅ 7. Calculate remaining
    $remaining = $target !== null ? max($target - $totalRevenue, 0) : null;

    return view('dsOffice/dsPoDashboard', compact('dsOfficeName', 'target', 'totalRevenue', 'remaining'));
}

public function dpmgPodashboard()
{
    // ✅ 1. Get DPMG ID of logged-in user
    $dpmgId = 2; // Use actual auth structure

    // ✅ 2. Get current year and date range
    $year = Carbon::now()->year;
    $startOfYear = Carbon::now()->startOfYear()->toDateString();
    $today = Carbon::now()->endOfMonth()->toDateString();


    // ✅ 3. Get all DS offices under this DPMG
    $dsOfficeIds = Divsuprtnds::where('dpmg_id', $dpmgId)->pluck('divsuprtnd_id');

    // ✅ 4. Get all post office IDs under those DS offices
    $postOfficeIds = Locations::whereIn('divsup_id', $dsOfficeIds)->pluck('location_id');

    // ✅ 5. Fetch total annual target for all post offices under DPMG
    $target = AnnualTarget::whereIn('post_office_id', $postOfficeIds)
        ->where('year', $year)
        ->sum('target_value');

    // ✅ 6. Fetch all RevenueDataEntered entries for those post offices
    $entryIds = RevenueDataEntered::whereIn('location_Id', $postOfficeIds)
        ->whereBetween('month', [$startOfYear, $today])
        ->pluck('revenueEntry_id');

    // ✅ 7. Calculate total revenue
    $totalRevenue = RevenueDetails::whereIn('revenueEntry_id', $entryIds)
        ->sum('Revenue');

    // ✅ 8. Calculate remaining target
    $remaining = $target !== null ? max($target - $totalRevenue, 0) : null;

    // ✅ 9. Optionally get DPMG name
    $dpmgOfficeName = DPMG::where('dpmg_id', $dpmgId)->value('dpmg_name');

    return view('dpmg/dpmgPoDashboard', compact(
        'dpmgOfficeName', 'target', 'totalRevenue', 'remaining'
    ));
}

public function islanddashboard()
{

    return view('/island/islandDashboard');
}

    public function subPoReport(Request $request, $id)
{
    // Hardcoded subPo_id (Replace with session if needed)
    $subPo_id = $id; // Example ID
    
    // Get the location name for display
    $locationName = Locations::where('location_id', $subPo_id)->value('name');

    // Get the current year
   

    // Fetch months of the current year for dropdowns
   $currentYear = Carbon::now()->year;
$currentMonth = Carbon::now()->month;

// Fetch only months in the current year and up to the current month
$months = Months::whereYear('month_name', $currentYear)
    ->whereMonth('month_name', '<=', $currentMonth)
    ->orderBy('month_name', 'asc')
    ->get();
    
    // Initialize entries array
    $entries = [];

    // If the user submits start and end months
    if ($request->has(['start_month', 'end_month'])) {
        // Validate the input
        $request->validate([
            'start_month' => 'required|date|before_or_equal:end_month',
            'end_month' => 'required|date|after_or_equal:start_month',
        ]);
        //dd("ghhh");

        $startMonth = $request->start_month;  // e.g., 2025-01-01
        $endMonth = $request->end_month;      // e.g., 2025-01-31 15:00

        // Fetch entries between the given month range and location
        $entries = RevenueDataEntered::where('location_id', $subPo_id)
            ->whereBetween('month', [$startMonth, $endMonth])  // Assuming "month" is a DATE field
            ->get();
        //dd($entries);

    }

    // Return to the view with data
    return view('subPo/subPoReport', compact('entries', 'months', 'locationName','subPo_id'));
}

 

public function subPoReportSummary(Request $request, $id)
{
    $subPo_id = $id; // Example Sub Post Office ID (can replace with Auth if needed)
    $locationName = Locations::where('location_id', $subPo_id)->value('name');
    $currentYear = Carbon::now()->year;
    $currentMonth = Carbon::now()->month;

    // Get all months of the current year
    $months = Months::whereYear('month_name', $currentYear)
        ->whereMonth('month_name', '<=', $currentMonth)
        ->orderBy('month_name', 'asc')
        ->get();

    $entries = [];

    if ($request->has(['start_month', 'end_month'])) {
        $request->validate([
            'start_month' => 'required|date|before_or_equal:end_month',
            'end_month' => 'required|date|after_or_equal:start_month',
        ]);

        $startMonth = $request->start_month;
        $endMonth = $request->end_month;

        // Step 1: Get revenue entry IDs for this post office and date range
        $revenueEntryIds = RevenueDataEntered::where('location_id', $subPo_id)
            ->whereBetween('month', [$startMonth, $endMonth])
            ->pluck('revenueEntry_id');

        // Step 2: Sum revenue grouped by item
        $entries = RevenueDetails::select(
                'rItem_id',
                DB::raw('SUM(Revenue) as total_revenue'),
                DB::raw('SUM(Qty) as total_qty'),
                DB::raw('SUM(Bill_Value) as total_value')
            )
            ->whereIn('revenueEntry_id', $revenueEntryIds)
            ->groupBy('rItem_id')
            ->with('revenueItem') // to get item name
            ->get();
    }

    return view('subPo/subPoReportSummary', compact('entries', 'months', 'locationName', 'subPo_id'));
}
  

public function viewEntry($id)
{
    // Fetch revenue entry
    $entry = RevenueDataEntered::findOrFail($id);
    //dd($entry);

    $location=Locations::where('location_id',$entry->location_Id)->value('name');
    //dd($location);

    // Fetch detailed revenue data for that entry
    $services = RevenueDetails::where('revenueEntry_id', $id)
        ->join('revenue_items', 'revenue_details.rItem_id', '=', 'revenue_items.rItem_id')
        ->select('revenue_items.item_Name', 'revenue_details.*', 'revenue_items.percentage', 'revenue_items.fixAmount')
        ->get();

    //dd($services);

    return view('subPo/subpo_entry_details', compact('entry', 'services','location'));
}

public function coOfficeReport(Request $request, $id)
{
    // Hardcoded dsOffice_id (Replace with session if needed)
    $coOffice_id = $id; // Example ID
    
    // Get the location name for display
    $locationName = Locations::where('location_id', $coOffice_id)->value('name');
    //dd($locationName);

    // Get the current year
    $currentYear = Carbon::now()->year;

    // Fetch months of the current year for dropdowns
    $months = Months::whereYear('month_name', $currentYear)
                    ->orderBy('month_name', 'asc')
                    ->get();
    
    // Initialize variables
    $entries = [];
    $entryCounts = [];

    // If the user submits start and end months
    if ($request->has(['start_month', 'end_month'])) {
        // Validate the input
        $request->validate([
            'start_month' => 'required|date|before_or_equal:end_month',
            'end_month' => 'required|date|after_or_equal:start_month',
        ]);

        $startMonth = $request->start_month;  // e.g., 2025-01-01
        $endMonth = $request->end_month;      // e.g., 2025-01-31

        // Fetch all location IDs where divsup_Id matches given dsOffice_id
        $relatedLocations = Locations::where('control_postoffice_id', $coOffice_id)->pluck('location_id');
        //dd($relatedLocations);

        // Fetch entries grouped by location and count each location's entries
        $entryCounts = RevenueDataEntered::whereIn('location_Id', $relatedLocations)
            ->whereBetween('month', [$startMonth, $endMonth])
            ->selectRaw('location_Id, COUNT(*) as entry_count')
            ->groupBy('location_Id')
            ->get()
            ->keyBy('location_Id');

        // Fetch detailed entries for each location
        $entries = RevenueDataEntered::whereIn('location_Id', $relatedLocations)
            ->whereBetween('month', [$startMonth, $endMonth])
            ->with('location') // Assuming a relationship exists to get location details
            ->get();
    }

    // Return to the view with data
    return view('controlloffice/coOfficeReport', compact('entries', 'months', 'entryCounts','locationName', 'coOffice_id'));
}

public function controlPoReportSummary(Request $request,$id)
{
    $controlPoId = $id; // Replace with Auth or session value if needed
    $controlPoName = Locations::where('location_id', $controlPoId)->value('name');
    $currentYear = Carbon::now()->year;

    // Get months for dropdowns
    $months = Months::whereYear('month_name', $currentYear)
        ->orderBy('month_name', 'asc')
        ->get();

    $entries = [];

    if ($request->has(['start_month', 'end_month'])) {
        $request->validate([
            'start_month' => 'required|date|before_or_equal:end_month',
            'end_month' => 'required|date|after_or_equal:start_month',
        ]);

        $startMonth = $request->start_month;
        $endMonth = $request->end_month;

        // ✅ Step 1: Get location_ids under this control PO
        $locationIds = Locations::where('control_postoffice_id', $controlPoId)->pluck('location_id');
        // dd($locationIds);

        // ✅ Step 2: Get revenueEntry_ids in date range for those locations
        $revenueEntryIds = RevenueDataEntered::whereIn('location_id', $locationIds)
            ->whereBetween('month', [$startMonth, $endMonth])
            ->pluck('revenueEntry_id');
        // dd($revenueEntryIds);
        // ✅ Step 3: Get revenue summary grouped by item
        $entries = RevenueDetails::select(
                'rItem_id',
                DB::raw('SUM(Revenue) as total_revenue'),
                DB::raw('SUM(Qty) as total_qty'),
                DB::raw('SUM(Bill_Value) as total_value')
            )
            ->whereIn('revenueEntry_id', $revenueEntryIds)
            ->groupBy('rItem_id')
            ->with('revenueItem') // get item name
            ->get();
    }

    return view('controllOffice/controlPoReportSummary', compact('entries', 'months', 'controlPoName', 'controlPoId'));
}

public function coOfficeRecordReport(Request $request)
{
    $id=$request->id;
    //dd($id);
    $startMonth = $request->start_month;
    //dd($startMonth);
    $endMonth = $request->end_month;
    
    // Get the location name for display
    //$locationName = Locations::where('location_id', $id)->value('name');
    //dd($locationName);

    
    
    // // Initialize variables
    // $entries = [];
    // $entryCounts = [];

    // Fetch all location IDs where divsup_Id matches given dsOffice_id
        $relatedLocations = Locations::where('location_id', $id)->pluck('location_id');
        //dd($relatedLocations);

        // // Fetch entries grouped by location and count each location's entries
        // $entryCounts = RevenueDataEntered::whereIn('location_Id', $relatedLocations)
        //     ->whereBetween('month', [$startMonth, $endMonth])
        //     ->selectRaw('location_Id, COUNT(*) as entry_count')
        //     ->groupBy('location_Id')
        //     ->get()
        //     ->keyBy('location_Id');

        // Fetch detailed entries for each location
        $entries = RevenueDataEntered::whereIn('location_Id', $relatedLocations)
            ->whereBetween('month', [$startMonth, $endMonth])
            ->with('location') // Assuming a relationship exists to get location details
            ->get();

            //dd($entries);
    

    // Return to the view with data
    return view('controllOffice/coOfficeRecordReport', compact('entries', 'startMonth', 'endMonth'));
}

public function dsOfficeReport(Request $request)
{
    // Hardcoded dsOffice_id (Replace with session if needed)
    $dsOffice_id = 22; // Example ID
    
    // Get the location name for display
    $locationName = Divsuprtnds::where('divsuprtnd_id', $dsOffice_id)->value('divsuprtnd_name');
    //dd($locationName);

    // Get the current year
    $currentYear = Carbon::now()->year;

    // Fetch months of the current year for dropdowns
    $months = Months::whereYear('month_name', $currentYear)
                    ->orderBy('month_name', 'asc')
                    ->get();
    
    // Initialize variables
    $entries = [];
    $entryCounts = [];

    // If the user submits start and end months
    if ($request->has(['start_month', 'end_month'])) {
        // Validate the input
        $request->validate([
            'start_month' => 'required|date|before_or_equal:end_month',
            'end_month' => 'required|date|after_or_equal:start_month',
        ]);

        $startMonth = $request->start_month;  // e.g., 2025-01-01
        $endMonth = $request->end_month;      // e.g., 2025-01-31

        // Fetch all location IDs where divsup_Id matches given dsOffice_id
        $relatedLocations = Locations::where('divsup_Id', $dsOffice_id)->pluck('location_id');
        //dd($relatedLocations);

        // Fetch entries grouped by location and count each location's entries
        $entryCounts = RevenueDataEntered::whereIn('location_Id', $relatedLocations)
            ->whereBetween('month', [$startMonth, $endMonth])
            ->selectRaw('location_Id, COUNT(*) as entry_count')
            ->groupBy('location_Id')
            ->get()
            ->keyBy('location_Id');

        // Fetch detailed entries for each location
        $entries = RevenueDataEntered::whereIn('location_Id', $relatedLocations)
            ->whereBetween('month', [$startMonth, $endMonth])
            ->with('location') // Assuming a relationship exists to get location details
            ->get();
    }

    // Return to the view with data
    return view('dsOffice/dsOfficeReport', compact('entries', 'months', 'entryCounts','locationName'));
}


public function dsOfficeReportMonthly(Request $request)
{
    $dsOffice_id = 19; // Example DS Office ID (can be from Auth if needed)
    
    // Get DS office name
    $locationName = Divsuprtnds::where('divsuprtnd_id', $dsOffice_id)->value('divsuprtnd_name');

    $currentYear = Carbon::now()->year;

    // Fetch months for filter dropdown
    $months = Months::whereYear('month_name', $currentYear)
        ->orderBy('month_name', 'asc')
        ->get();

    $itemSummaries = [];

    if ($request->has(['start_month', 'end_month'])) {
        $request->validate([
            'start_month' => 'required|date|before_or_equal:end_month',
            'end_month' => 'required|date|after_or_equal:start_month',
        ]);

        $startMonth = $request->start_month;
        $endMonth = $request->end_month;

        // Step 1: Get all post offices under this DS
        $locationIds = Locations::where('divsup_Id', $dsOffice_id)->pluck('location_id');

        // Step 2: Get all revenueEntry_ids for those post offices in the given date range
        $entryIds = RevenueDataEntered::whereIn('location_Id', $locationIds)
            ->whereBetween('month', [$startMonth, $endMonth])
            ->pluck('revenueEntry_id');

        // Step 3: Group by item and sum quantities, values, and revenues
        $itemSummaries = RevenueDetails::select(
                'rItem_id',
                DB::raw('SUM(Qty) as total_qty'),
                DB::raw('SUM(Bill_Value) as total_value'),
                DB::raw('SUM(Revenue) as total_revenue')
            )
            ->whereIn('revenueEntry_id', $entryIds)
            ->groupBy('rItem_id')
            ->with('revenueItem') // eager load item name
            ->get();
    }

    return view('dsOffice/dsOfficeMonthlyReport', compact('months', 'locationName', 'itemSummaries'));
}



public function ReportDswiseMonthly(Request $request)
{
    set_time_limit(600);
    $currentYear = Carbon::now()->year;

    $months = Months::whereYear('month_name', $currentYear)
        ->orderBy('month_name', 'asc')
        ->get();

    // 🟢 Get DS ID from logged-in user
    $selectedDS = 19;
    $Dsname= Divsuprtnds::where('divsuprtnd_id', $selectedDS)->value('divsuprtnd_name');

    $entrySummary = [];
    $overallSummary = [];
    $revenueItems = RevenueItems::all();

    // 🟢 Only proceed if month is selected
    if ($request->has('selected_month')) {
        $request->validate([
            'selected_month' => 'required|date',
        ]);

        $selectedMonth = Carbon::parse($request->selected_month);
        $startDate = $selectedMonth->copy()->startOfMonth();
        $endDate = $selectedMonth->copy()->endOfMonth();

        // 🔍 Get locations under this DS officer
        $locations = Locations::where('divsup_id', $selectedDS)
            ->orderBy('name')
            ->get();

        // Separate control offices
        $controlOffices = $locations->whereNull('control_postoffice_id')->keyBy('location_id');
        $groupedLocations = [];

        foreach ($controlOffices as $controlId => $controlOffice) {
            $subOffices = $locations->where('control_postoffice_id', $controlId);
            $groupedLocations[$controlId] = [
                'control_name' => $controlOffice->name,
                'sub_offices' => $subOffices
            ];
        }

        // Include standalone post offices
        $standaloneOffices = $locations->whereNotNull('control_postoffice_id')
            ->filter(fn($loc) => !$controlOffices->has($loc->control_postoffice_id));

        if ($standaloneOffices->isNotEmpty()) {
            $groupedLocations['standalone'] = [
                'control_name' => 'Standalone Offices',
                'sub_offices' => $standaloneOffices
            ];
        }

        $locationIds = $locations->pluck('location_id');

        $revenueEntryIds = RevenueDataEntered::whereIn('location_Id', $locationIds)
            ->whereBetween('month', [$startDate, $endDate])
            ->pluck('revenueEntry_id');

        $entrySummaryRaw = RevenueDetails::whereIn('revenue_details.revenueEntry_id', $revenueEntryIds)
            ->join('revenue_data_entered', 'revenue_details.revenueEntry_id', '=', 'revenue_data_entered.revenueEntry_id')
            ->join('locations', 'revenue_data_entered.location_Id', '=', 'locations.location_id')
            ->join('revenue_items', 'revenue_details.rItem_id', '=', 'revenue_items.rItem_id')
            ->select(
                'revenue_data_entered.location_Id',
                'locations.name',
                'revenue_details.rItem_id',
                'revenue_items.item_Name',
                DB::raw('SUM(revenue_details.Bill_Value) as total_bill_value'),
                DB::raw('SUM(revenue_details.Revenue) as total_revenue')
            )
            ->groupBy(
                'revenue_data_entered.location_Id',
                'locations.name',
                'revenue_details.rItem_id',
                'revenue_items.item_Name'
            )
            ->orderBy('locations.name')
            ->orderBy('revenue_details.rItem_id')
            ->get()
            ->mapToGroups(fn($item) => [$item->location_Id => $item]);

        foreach ($groupedLocations as $group) {
            $controlName = $group['control_name'];
            $entrySummary[$controlName] = [];

            $controlId = array_search($controlName, $controlOffices->pluck('name', 'location_id')->toArray());
            $entrySummary[$controlName][] = [
                'location_id' => $controlId,
                'location_name' => $controlName . ' (Control Office)',
                'entries' => $entrySummaryRaw->get($controlId) ?? collect()
            ];

            foreach ($group['sub_offices'] as $subOffice) {
                $entrySummary[$controlName][] = [
                    'location_id' => $subOffice->location_id,
                    'location_name' => $subOffice->name,
                    'entries' => $entrySummaryRaw->get($subOffice->location_id) ?? collect()
                ];
            }
        }

        $overallSummary = RevenueDetails::whereIn('revenue_details.revenueEntry_id', $revenueEntryIds)
            ->join('revenue_items', 'revenue_details.rItem_id', '=', 'revenue_items.rItem_id')
            ->select(
                'revenue_details.rItem_id',
                'revenue_items.item_Name',
                DB::raw('SUM(revenue_details.Bill_Value) as total_bill_value'),
                DB::raw('SUM(revenue_details.Revenue) as total_revenue')
            )
            ->groupBy('revenue_details.rItem_id', 'revenue_items.item_Name')
            ->orderBy('revenue_items.item_Name')
            ->get();
    }

    return view('dsOffice/dsWiseMonthly', compact(
        'entrySummary',
        'months',
        'overallSummary',
        'revenueItems',
        'Dsname'
    ));
}

public function ReportDswiseAnnually(Request $request)
{
    set_time_limit(600);

    // 🟢 Static DS ID (Replace with Auth if needed)
    $selectedDS = 19;
    $Dsname= Divsuprtnds::where('divsuprtnd_id', $selectedDS)->value('divsuprtnd_name');


    // 🗓️ Available years from revenue data
    $years = RevenueDataEntered::selectRaw('YEAR(month) as year')
        ->distinct()
        ->orderByDesc('year')
        ->pluck('year');

    $entrySummary = [];
    $overallSummary = [];
    $revenueItems = RevenueItems::all();

    // 🔍 Proceed only if year is selected
    if ($request->has('selected_year')) {
        $request->validate([
            'selected_year' => 'required|integer',
        ]);

        $selectedYear = $request->selected_year;

        $startDate = Carbon::create($selectedYear)->startOfYear();
        $endDate = Carbon::create($selectedYear)->endOfYear();

        // 🔎 Get locations under DS officer
        $locations = Locations::where('divsup_id', $selectedDS)
            ->orderBy('name')
            ->get();

        // Grouping logic
        $controlOffices = $locations->whereNull('control_postoffice_id')->keyBy('location_id');
        $groupedLocations = [];

        foreach ($controlOffices as $controlId => $controlOffice) {
            $subOffices = $locations->where('control_postoffice_id', $controlId);
            $groupedLocations[$controlId] = [
                'control_name' => $controlOffice->name,
                'sub_offices' => $subOffices
            ];
        }

        // Standalone
        $standaloneOffices = $locations->whereNotNull('control_postoffice_id')
            ->filter(fn($loc) => !$controlOffices->has($loc->control_postoffice_id));

        if ($standaloneOffices->isNotEmpty()) {
            $groupedLocations['standalone'] = [
                'control_name' => 'Standalone Offices',
                'sub_offices' => $standaloneOffices
            ];
        }

        $locationIds = $locations->pluck('location_id');

        $revenueEntryIds = RevenueDataEntered::whereIn('location_Id', $locationIds)
            ->whereBetween('month', [$startDate, $endDate])
            ->pluck('revenueEntry_id');

        $entrySummaryRaw = RevenueDetails::whereIn('revenue_details.revenueEntry_id', $revenueEntryIds)
            ->join('revenue_data_entered', 'revenue_details.revenueEntry_id', '=', 'revenue_data_entered.revenueEntry_id')
            ->join('locations', 'revenue_data_entered.location_Id', '=', 'locations.location_id')
            ->join('revenue_items', 'revenue_details.rItem_id', '=', 'revenue_items.rItem_id')
            ->select(
                'revenue_data_entered.location_Id',
                'locations.name',
                'revenue_details.rItem_id',
                'revenue_items.item_Name',
                DB::raw('SUM(revenue_details.Bill_Value) as total_bill_value'),
                DB::raw('SUM(revenue_details.Revenue) as total_revenue')
            )
            ->groupBy(
                'revenue_data_entered.location_Id',
                'locations.name',
                'revenue_details.rItem_id',
                'revenue_items.item_Name'
            )
            ->orderBy('locations.name')
            ->orderBy('revenue_details.rItem_id')
            ->get()
            ->mapToGroups(fn($item) => [$item->location_Id => $item]);

        // 📦 Build summary grouped by control office
        foreach ($groupedLocations as $group) {
            $controlName = $group['control_name'];
            $entrySummary[$controlName] = [];

            $controlId = array_search($controlName, $controlOffices->pluck('name', 'location_id')->toArray());
            $entrySummary[$controlName][] = [
                'location_id' => $controlId,
                'location_name' => $controlName . ' (Control Office)',
                'entries' => $entrySummaryRaw->get($controlId) ?? collect()
            ];

            foreach ($group['sub_offices'] as $subOffice) {
                $entrySummary[$controlName][] = [
                    'location_id' => $subOffice->location_id,
                    'location_name' => $subOffice->name,
                    'entries' => $entrySummaryRaw->get($subOffice->location_id) ?? collect()
                ];
            }
        }

        // 📊 Overall totals for each item
        $overallSummary = RevenueDetails::whereIn('revenue_details.revenueEntry_id', $revenueEntryIds)
            ->join('revenue_items', 'revenue_details.rItem_id', '=', 'revenue_items.rItem_id')
            ->select(
                'revenue_details.rItem_id',
                'revenue_items.item_Name',
                DB::raw('SUM(revenue_details.Bill_Value) as total_bill_value'),
                DB::raw('SUM(revenue_details.Revenue) as total_revenue')
            )
            ->groupBy('revenue_details.rItem_id', 'revenue_items.item_Name')
            ->orderBy('revenue_items.item_Name')
            ->get();
    }

    return view('dsOffice/dsWiseAnnualy', compact(
        'entrySummary',
        'years',
        'overallSummary',
        'revenueItems',
        'Dsname'
    ));
}


//Island Report
public function islandReportDswiseMonthly(Request $request)
{
    set_time_limit(600);
    $currentYear = Carbon::now()->year;

    $months = Months::whereYear('month_name', $currentYear)
        ->orderBy('month_name', 'asc')
        ->get();

    // 🟡 Fetch all DS offices (location_type = 'DS')
$dsOffices = DB::table('divsuprtnds')
    ->select('divsuprtnd_id', 'divsuprtnd_name')
    ->orderBy('divsuprtnd_name')
    ->get();

    $entrySummary = [];
    $overallSummary = [];
    $revenueItems = RevenueItems::all();

    // 🟢 If both DS office and month selected
    if ($request->has(['selected_month', 'selected_ds_office'])) {
        $request->validate([
            'selected_month' => 'required|date',
            'selected_ds_office' => 'required|integer',
        ]);

        $selectedMonth = Carbon::parse($request->selected_month);
        $startDate = $selectedMonth->copy()->startOfMonth();
        $endDate = $selectedMonth->copy()->endOfMonth();
        $selectedDS = $request->selected_ds_office;

        // 🔍 Get only locations under selected DS office
        $locations = Locations::where('divsup_id', $selectedDS)
            ->orderBy('name')
            ->get();
        //dd($locations->toArray());
        // Include control offices and their sub-offices under that DS
        $controlOffices = $locations->whereNull('control_postoffice_id')->keyBy('location_id');
        $groupedLocations = [];

        foreach ($controlOffices as $controlId => $controlOffice) {
            $subOffices = $locations->where('control_postoffice_id', $controlId);
            $groupedLocations[$controlId] = [
                'control_name' => $controlOffice->name,
                'sub_offices' => $subOffices
            ];
        }

        $standaloneOffices = $locations->whereNotNull('control_postoffice_id')
            ->filter(fn($loc) => !$controlOffices->has($loc->control_postoffice_id));

        if ($standaloneOffices->isNotEmpty()) {
            $groupedLocations['standalone'] = [
                'control_name' => 'Standalone Offices',
                'sub_offices' => $standaloneOffices
            ];
        }

        $locationIds = $locations->pluck('location_id');
        //dd($locationIds);

        $revenueEntryIds = RevenueDataEntered::whereIn('location_Id', $locationIds)
            ->whereBetween('month', [$startDate, $endDate])
            ->pluck('revenueEntry_id');
            //dd($revenueEntryIds);

        $entrySummaryRaw = RevenueDetails::whereIn('revenue_details.revenueEntry_id', $revenueEntryIds)
            ->join('revenue_data_entered', 'revenue_details.revenueEntry_id', '=', 'revenue_data_entered.revenueEntry_id')
            ->join('locations', 'revenue_data_entered.location_Id', '=', 'locations.location_id')
            ->join('revenue_items', 'revenue_details.rItem_id', '=', 'revenue_items.rItem_id')
            ->select(
                'revenue_data_entered.location_Id',
                'locations.name',
                'revenue_details.rItem_id',
                'revenue_items.item_Name',
                DB::raw('SUM(revenue_details.Bill_Value) as total_bill_value'),
                DB::raw('SUM(revenue_details.Revenue) as total_revenue')
            )
            ->groupBy(
                'revenue_data_entered.location_Id',
                'locations.name',
                'revenue_details.rItem_id',
                'revenue_items.item_Name'
            )
            ->orderBy('locations.name')
            ->orderBy('revenue_details.rItem_id')
            ->get()
            ->mapToGroups(function ($item) {
                return [$item->location_Id => $item];
            });
            //dd($entrySummaryRaw);

        // ✅ Build entry summary grouped
        foreach ($groupedLocations as $group) {
            $controlName = $group['control_name'];
            $entrySummary[$controlName] = [];

            $controlId = array_search($controlName, $controlOffices->pluck('name', 'location_id')->toArray());
            $entrySummary[$controlName][] = [
                'location_id' => $controlId,
                'location_name' => $controlName . ' (Control Office)',
                'entries' => $entrySummaryRaw->get($controlId) ?? collect()
            ];

            foreach ($group['sub_offices'] as $subOffice) {
                $entrySummary[$controlName][] = [
                    'location_id' => $subOffice->location_id,
                    'location_name' => $subOffice->name,
                    'entries' => $entrySummaryRaw->get($subOffice->location_id) ?? collect()
                ];
            }
        }

        $overallSummary = RevenueDetails::whereIn('revenue_details.revenueEntry_id', $revenueEntryIds)
            ->join('revenue_items', 'revenue_details.rItem_id', '=', 'revenue_items.rItem_id')
            ->select(
                'revenue_details.rItem_id',
                'revenue_items.item_Name',
                DB::raw('SUM(revenue_details.Bill_Value) as total_bill_value'),
                DB::raw('SUM(revenue_details.Revenue) as total_revenue')
            )
            ->groupBy('revenue_details.rItem_id', 'revenue_items.item_Name')
            ->orderBy('revenue_items.item_Name')
            ->get();
            //dd($overallSummary);
    }

    return view('dsOffice/dsOfficeNewReport', compact(
        'dsOffices',
        'entrySummary',
        'months',
        'overallSummary',
        'revenueItems'
    ));
}



public function islandReportDswiseAnnual(Request $request) {
    set_time_limit(600);
    $currentYear = Carbon::now()->year;

    // 📅 List of years for dropdown
    $years = range($currentYear, $currentYear - 10);

    // 🏢 Get all DS Offices
    $dsOffices = DB::table('divsuprtnds')
        ->select('divsuprtnd_id', 'divsuprtnd_name')
        ->orderBy('divsuprtnd_name')
        ->get();

    $entrySummary = [];
    $overallSummary = [];
    $revenueItems = RevenueItems::all();

    // 🟢 If DS office and year are selected
    if ($request->has(['selected_year', 'selected_ds_office'])) {
        $request->validate([
            'selected_year' => 'required|integer',
            'selected_ds_office' => 'required|integer',
        ]);

        $selectedYear = $request->selected_year;
        $selectedDS = $request->selected_ds_office;

        // 📍 All locations under the DS Office
        $locations = Locations::where('divsup_id', $selectedDS)
            ->orderBy('name')
            ->get();

        // 🔗 Group by control office
        $controlOffices = $locations->whereNull('control_postoffice_id')->keyBy('location_id');
        $groupedLocations = [];

        foreach ($controlOffices as $controlId => $controlOffice) {
            $subOffices = $locations->where('control_postoffice_id', $controlId);
            $groupedLocations[$controlId] = [
                'control_name' => $controlOffice->name,
                'sub_offices' => $subOffices
            ];
        }

        $standaloneOffices = $locations->whereNotNull('control_postoffice_id')
            ->filter(fn($loc) => !$controlOffices->has($loc->control_postoffice_id));

        if ($standaloneOffices->isNotEmpty()) {
            $groupedLocations['standalone'] = [
                'control_name' => 'Standalone Offices',
                'sub_offices' => $standaloneOffices
            ];
        }

        $locationIds = $locations->pluck('location_id');

        // 📥 Revenue entry IDs for the whole year
        $revenueEntryIds = RevenueDataEntered::whereIn('location_Id', $locationIds)
            ->whereYear('month', $selectedYear)
            ->pluck('revenueEntry_id');

        // 📊 Revenue data grouped by post office and item
        $entrySummaryRaw = RevenueDetails::whereIn('revenue_details.revenueEntry_id', $revenueEntryIds)
            ->join('revenue_data_entered', 'revenue_details.revenueEntry_id', '=', 'revenue_data_entered.revenueEntry_id')
            ->join('locations', 'revenue_data_entered.location_Id', '=', 'locations.location_id')
            ->join('revenue_items', 'revenue_details.rItem_id', '=', 'revenue_items.rItem_id')
            ->select(
                'revenue_data_entered.location_Id',
                'locations.name',
                'revenue_details.rItem_id',
                'revenue_items.item_Name',
                DB::raw('SUM(revenue_details.Bill_Value) as total_bill_value'),
                DB::raw('SUM(revenue_details.Revenue) as total_revenue')
            )
            ->groupBy(
                'revenue_data_entered.location_Id',
                'locations.name',
                'revenue_details.rItem_id',
                'revenue_items.item_Name'
            )
            ->orderBy('locations.name')
            ->orderBy('revenue_details.rItem_id')
            ->get()
            ->mapToGroups(function ($item) {
                return [$item->location_Id => $item];
            });

        // 📋 Format grouped data
        foreach ($groupedLocations as $group) {
            $controlName = $group['control_name'];
            $entrySummary[$controlName] = [];

            $controlId = array_search($controlName, $controlOffices->pluck('name', 'location_id')->toArray());
            $entrySummary[$controlName][] = [
                'location_id' => $controlId,
                'location_name' => $controlName . ' (Control Office)',
                'entries' => $entrySummaryRaw->get($controlId) ?? collect()
            ];

            foreach ($group['sub_offices'] as $subOffice) {
                $entrySummary[$controlName][] = [
                    'location_id' => $subOffice->location_id,
                    'location_name' => $subOffice->name,
                    'entries' => $entrySummaryRaw->get($subOffice->location_id) ?? collect()
                ];
            }
        }

        // 📈 Overall summary for the year
        $overallSummary = RevenueDetails::whereIn('revenue_details.revenueEntry_id', $revenueEntryIds)
            ->join('revenue_items', 'revenue_details.rItem_id', '=', 'revenue_items.rItem_id')
            ->select(
                'revenue_details.rItem_id',
                'revenue_items.item_Name',
                DB::raw('SUM(revenue_details.Bill_Value) as total_bill_value'),
                DB::raw('SUM(revenue_details.Revenue) as total_revenue')
            )
            ->groupBy('revenue_details.rItem_id', 'revenue_items.item_Name')
            ->orderBy('revenue_items.item_Name')
            ->get();
    }

    // 🖼️ Return view
    return view('dsOffice/dsOfficeNewReportAnnual', compact(
        'dsOffices',
        'entrySummary',
        'years',
        'overallSummary',
        'revenueItems'
    ));
}




public function dsOfficeRecordReport(Request $request)
{
    $id=$request->id;
    //dd($id);
    $startMonth = $request->start_month;
    $endMonth = $request->end_month;
    
    // Get the location name for display
    // $locationName = Locations::where('location_id', $id)->value('name');
    // dd($locationName);

     // Initialize variables
    // $entries = [];
    // $entryCounts = [];
    

        // Fetch all location IDs where divsup_Id matches given dsOffice_id
        $relatedLocations = Locations::where('location_id', $id)->pluck('location_id');
        //dd($relatedLocations);

        // Fetch detailed entries for each location
        $entries = RevenueDataEntered::whereIn('location_Id', $relatedLocations)
            ->whereBetween('month', [$startMonth, $endMonth])
            ->with('location') // Assuming a relationship exists to get location details
            ->get();
    

    // Return to the view with data
    return view('dsOfficeRecordReport', compact('entries','startMonth','endMonth'));
}



public function dsOfficeAnnualReport(Request $request)
{
    // Hardcoded dsOffice_id (Replace with session or auth if needed)
    $dsOffice_id =19;

    // Get DS Office name
    $locationName = Divsuprtnds::where('divsuprtnd_id', $dsOffice_id)->value('divsuprtnd_name');

    // Get current year and last 4 years
    $currentYear = now()->year;
    $years = collect(range($currentYear, $currentYear - 4))->sortDesc()->values();

    // Get all post office locations under this DS office
    $relatedLocations = Locations::where('divsup_Id', $dsOffice_id)->get();

    // Prepare month labels
    $months = [
        1 => 'January', 2 => 'February', 3 => 'March', 4 => 'April',
        5 => 'May', 6 => 'June', 7 => 'July', 8 => 'August',
        9 => 'September', 10 => 'October', 11 => 'November', 12 => 'December'
    ];

    // Initialize entryCounts with 0 for all locations and months
    $entryCounts = [];
    foreach ($relatedLocations as $location) {
        foreach ($months as $monthNumber => $monthName) {
            $entryCounts[$location->location_id][$monthNumber] = 0;
        }
    }

    $selectedYear = null;

    if ($request->has('year')) {
        // Validate the input year
        $request->validate([
            'year' => 'required|integer|min:2000|max:' . ($currentYear + 1),
        ]);

        $selectedYear = $request->year;

        // Fetch entry counts grouped by location and month
        $rawCounts = RevenueDataEntered::whereIn('location_Id', $relatedLocations->pluck('location_id'))
            ->whereYear('month', $selectedYear)
            ->selectRaw('location_Id, MONTH(month) as month, COUNT(*) as entry_count')
            ->groupBy('location_Id', 'month')
            ->get();

        // Fill actual counts
        foreach ($rawCounts as $count) {
            $entryCounts[$count->location_Id][$count->month] = $count->entry_count;
        }
    }

    $entries = $relatedLocations;

    return view('dsOffice/dsOfficeAnnualReport', compact(
        'locationName',
        'years',
        'selectedYear',
        'entries',
        'entryCounts'
    ));
}


public function dpmgOfficeReport(Request $request)
{
    // Hardcoded dsOffice_id (Replace with session if needed)
    $dpmgOffice_id = 3; // Example ID
    
    // Get the location name for display
    $locationName = DPMG::where('dpmg_id', $dpmgOffice_id)->value('dpmg_name');
    //dd($locationName);

    // Get the current year
    $currentYear = Carbon::now()->year;

    // Fetch months of the current year for dropdowns
    $months = Months::whereYear('month_name', $currentYear)
                    ->orderBy('month_name', 'asc')
                    ->get();
    
    // Initialize variables
    $entries = [];
    $entryCounts = [];

    // If the user submits start and end months
    if ($request->has(['start_month', 'end_month'])) {
        // Validate the input
        $request->validate([
            'start_month' => 'required|date|before_or_equal:end_month',
            'end_month' => 'required|date|after_or_equal:start_month',
        ]);

        $startMonth = $request->start_month;  // e.g., 2025-01-01
        $endMonth = $request->end_month;      // e.g., 2025-01-31

        

        // Fetch all location IDs where divsup_Id matches given dsOffice_id
        $relatedLocations = Divsuprtnds::where('dpmg_id', $dpmgOffice_id)
        ->select('divsuprtnd_id', 'divsuprtnd_name') // Fetch both ID and name
        ->get();
            //dd($relatedLocations);

        
        $relatedLocationIds = $relatedLocations->pluck('divsuprtnd_id')->toArray(); // Convert to array
        $relatedLocationsNew = Locations::whereIn('divsup_id', $relatedLocationIds)->pluck('location_id');
        //dd($relatedLocationsNew);

        // Fetch entries grouped by location and count each location's entries
        $entryCounts = RevenueDataEntered::whereIn('location_Id', $relatedLocationsNew)
            ->whereBetween('month', [$startMonth, $endMonth])
            ->selectRaw('location_Id, COUNT(*) as entry_count')
            ->groupBy('location_Id')
            ->get()
            ->keyBy('location_Id');
            //dd($entryCounts);

        // // Fetch detailed entries for each location
        $entries = RevenueDataEntered::whereIn('location_Id', $relatedLocationsNew)
            ->whereBetween('month', [$startMonth, $endMonth])
            ->with('location') // Assuming a relationship exists to get location details
            ->get();

        //dd($entries);
    }
    else{
        $entries=[];
        $entryCounts=[];
        $relatedLocationsNew = [];
        $relatedLocations = []; 
    }
    
    // Return to the view with data
    return view('dpmg/dpmgOfficeReport', compact('entries', 'months', 'entryCounts','locationName' ,'relatedLocations'));
}
public function divPoReport(Request $request)
{
    $id = $request->id;
    $startMonth = $request->start_month;
    $endMonth = $request->end_month;
    // Fetch revenue entry
    $relatedLocationsNew = Locations::where('divsup_id', $id)->pluck('location_id');
    //dd($entry);

    // Fetch entries grouped by location and count each location's entries
    $entryCounts = RevenueDataEntered::whereIn('location_Id', $relatedLocationsNew)
    ->whereBetween('month', [$startMonth, $endMonth])
    ->selectRaw('location_Id, COUNT(*) as entry_count')
    ->groupBy('location_Id')
    ->get()
    ->keyBy('location_Id');
    //dd($entryCounts);

    // Fetch detailed entries for each location
    $entries = RevenueDataEntered::whereIn('location_Id', $relatedLocationsNew)
        ->whereBetween('month', [$startMonth, $endMonth])
        ->with('location') // Assuming a relationship exists to get location details
        ->get();

    //dd($entries);

    // Return to the view with data
    return view('dpmg/dpmgOfficeLocationsReport', compact('entries', 'entryCounts', 'relatedLocationsNew', 'id', 'startMonth', 'endMonth'));
}

public function dpmgRecordReport(Request $request)
{
    $id = $request->id;
    //dd($id);
    $startMonth = $request->start_month;
    $endMonth = $request->end_month;
    // Fetch revenue entry
    $relatedLocationsNew = Locations::where('location_id', $id)->pluck('location_id');
    //dd($entry);

    // // Fetch entries grouped by location and count each location's entries
    // $entryCounts = RevenueDataEntered::whereIn('location_Id', $relatedLocationsNew)
    // ->whereBetween('month', [$startMonth, $endMonth])
    // ->selectRaw('location_Id, COUNT(*) as entry_count')
    // ->groupBy('location_Id')
    // ->get()
    // ->keyBy('location_Id');
    //dd($entryCounts);

    // Fetch detailed entries for each location
    $entries = RevenueDataEntered::whereIn('location_Id', $relatedLocationsNew)
        ->whereBetween('month', [$startMonth, $endMonth])
        ->with('location') // Assuming a relationship exists to get location details
        ->get();

    //dd($entries);

    // Return to the view with data
    return view('dpmg/dpmgRecordReport', compact('entries', 'relatedLocationsNew', 'id', 'startMonth', 'endMonth'));
}

public function dpmgReportDswiseMonthly(Request $request)
{
    set_time_limit(600);
    $currentYear = Carbon::now()->year;

    // ✅ Get logged-in DPMG ID
    $dpmgId = 2;

    // ✅ Only fetch DS offices under this DPMG
    $dsOffices = DB::table('divsuprtnds')
        ->select('divsuprtnd_id', 'divsuprtnd_name')
        ->where('dpmg_id', $dpmgId)
        ->orderBy('divsuprtnd_name')
        ->get();

    $months = Months::whereYear('month_name', $currentYear)
        ->orderBy('month_name', 'asc')
        ->get();

    $entrySummary = [];
    $overallSummary = [];
    $revenueItems = RevenueItems::all();

    // 🟢 Proceed only if DS office and month selected
    if ($request->has(['selected_month', 'selected_ds_office'])) {
        $request->validate([
            'selected_month' => 'required|date',
            'selected_ds_office' => 'required|integer',
        ]);

        $selectedMonth = Carbon::parse($request->selected_month);
        $startDate = $selectedMonth->copy()->startOfMonth();
        $endDate = $selectedMonth->copy()->endOfMonth();
        $selectedDS = $request->selected_ds_office;

        // ✅ Get all locations under the selected DS office
        $locations = Locations::where('divsup_id', $selectedDS)
            ->orderBy('name')
            ->get();

        // ✅ Group control and sub post offices
        $controlOffices = $locations->whereNull('control_postoffice_id')->keyBy('location_id');
        $groupedLocations = [];

        foreach ($controlOffices as $controlId => $controlOffice) {
            $subOffices = $locations->where('control_postoffice_id', $controlId);
            $groupedLocations[$controlId] = [
                'control_name' => $controlOffice->name,
                'sub_offices' => $subOffices
            ];
        }

        // ✅ Standalone post offices
        $standaloneOffices = $locations->whereNotNull('control_postoffice_id')
            ->filter(fn($loc) => !$controlOffices->has($loc->control_postoffice_id));

        if ($standaloneOffices->isNotEmpty()) {
            $groupedLocations['standalone'] = [
                'control_name' => 'Standalone Offices',
                'sub_offices' => $standaloneOffices
            ];
        }

        $locationIds = $locations->pluck('location_id');

        // ✅ Get revenue entry IDs
        $revenueEntryIds = RevenueDataEntered::whereIn('location_Id', $locationIds)
            ->whereBetween('month', [$startDate, $endDate])
            ->pluck('revenueEntry_id');

        // ✅ Raw entry summary
        $entrySummaryRaw = RevenueDetails::whereIn('revenue_details.revenueEntry_id', $revenueEntryIds)
            ->join('revenue_data_entered', 'revenue_details.revenueEntry_id', '=', 'revenue_data_entered.revenueEntry_id')
            ->join('locations', 'revenue_data_entered.location_Id', '=', 'locations.location_id')
            ->join('revenue_items', 'revenue_details.rItem_id', '=', 'revenue_items.rItem_id')
            ->select(
                'revenue_data_entered.location_Id',
                'locations.name',
                'revenue_details.rItem_id',
                'revenue_items.item_Name',
                DB::raw('SUM(revenue_details.Bill_Value) as total_bill_value'),
                DB::raw('SUM(revenue_details.Revenue) as total_revenue')
            )
            ->groupBy(
                'revenue_data_entered.location_Id',
                'locations.name',
                'revenue_details.rItem_id',
                'revenue_items.item_Name'
            )
            ->orderBy('locations.name')
            ->orderBy('revenue_details.rItem_id')
            ->get()
            ->mapToGroups(fn($item) => [$item->location_Id => $item]);

        // ✅ Final entry summary
        foreach ($groupedLocations as $group) {
            $controlName = $group['control_name'];
            $entrySummary[$controlName] = [];

            $controlId = array_search($controlName, $controlOffices->pluck('name', 'location_id')->toArray());
            $entrySummary[$controlName][] = [
                'location_id' => $controlId,
                'location_name' => $controlName . ' (Control Office)',
                'entries' => $entrySummaryRaw->get($controlId) ?? collect()
            ];

            foreach ($group['sub_offices'] as $subOffice) {
                $entrySummary[$controlName][] = [
                    'location_id' => $subOffice->location_id,
                    'location_name' => $subOffice->name,
                    'entries' => $entrySummaryRaw->get($subOffice->location_id) ?? collect()
                ];
            }
        }

        // ✅ Overall summary
        $overallSummary = RevenueDetails::whereIn('revenue_details.revenueEntry_id', $revenueEntryIds)
            ->join('revenue_items', 'revenue_details.rItem_id', '=', 'revenue_items.rItem_id')
            ->select(
                'revenue_details.rItem_id',
                'revenue_items.item_Name',
                DB::raw('SUM(revenue_details.Bill_Value) as total_bill_value'),
                DB::raw('SUM(revenue_details.Revenue) as total_revenue')
            )
            ->groupBy('revenue_details.rItem_id', 'revenue_items.item_Name')
            ->orderBy('revenue_items.item_Name')
            ->get();
    }

    return view('dpmg/dpmgwisemonthly', compact(
        'dsOffices',
        'entrySummary',
        'months',
        'overallSummary',
        'revenueItems'
    ));
}

public function dpmgReportDswiseAnnually(Request $request)
{
    set_time_limit(600);

    // ✅ Get logged-in DPMG ID (hardcoded for now)
    $dpmgId = 2;

    // ✅ Get DS offices under DPMG
    $dsOffices = DB::table('divsuprtnds')
        ->select('divsuprtnd_id', 'divsuprtnd_name')
        ->where('dpmg_id', $dpmgId)
        ->orderBy('divsuprtnd_name')
        ->get();

    // ✅ Available years (you can also generate this dynamically)
    $years = RevenueDataEntered::selectRaw('YEAR(month) as year')
        ->distinct()
        ->orderBy('year', 'desc')
        ->pluck('year');

    $entrySummary = [];
    $overallSummary = [];
    $revenueItems = RevenueItems::all();

    // ✅ Only if year and DS office are selected
    if ($request->has(['selected_year', 'selected_ds_office'])) {
        $request->validate([
            'selected_year' => 'required|integer|min:2000',
            'selected_ds_office' => 'required|integer',
        ]);

        $year = $request->selected_year;
        $selectedDS = $request->selected_ds_office;

        $startDate = Carbon::create($year)->startOfYear();
        $endDate = Carbon::create($year)->endOfYear();

        // ✅ Get locations under DS office
        $locations = Locations::where('divsup_id', $selectedDS)
            ->orderBy('name')
            ->get();

        // ✅ Group control and sub post offices
        $controlOffices = $locations->whereNull('control_postoffice_id')->keyBy('location_id');
        $groupedLocations = [];

        foreach ($controlOffices as $controlId => $controlOffice) {
            $subOffices = $locations->where('control_postoffice_id', $controlId);
            $groupedLocations[$controlId] = [
                'control_name' => $controlOffice->name,
                'sub_offices' => $subOffices
            ];
        }

        $standaloneOffices = $locations->whereNotNull('control_postoffice_id')
            ->filter(fn($loc) => !$controlOffices->has($loc->control_postoffice_id));

        if ($standaloneOffices->isNotEmpty()) {
            $groupedLocations['standalone'] = [
                'control_name' => 'Standalone Offices',
                'sub_offices' => $standaloneOffices
            ];
        }

        $locationIds = $locations->pluck('location_id');

        // ✅ Revenue Entry IDs for selected year
        $revenueEntryIds = RevenueDataEntered::whereIn('location_Id', $locationIds)
            ->whereBetween('month', [$startDate, $endDate])
            ->pluck('revenueEntry_id');

        // ✅ Raw entries grouped by location
        $entrySummaryRaw = RevenueDetails::whereIn('revenue_details.revenueEntry_id', $revenueEntryIds)
            ->join('revenue_data_entered', 'revenue_details.revenueEntry_id', '=', 'revenue_data_entered.revenueEntry_id')
            ->join('locations', 'revenue_data_entered.location_Id', '=', 'locations.location_id')
            ->join('revenue_items', 'revenue_details.rItem_id', '=', 'revenue_items.rItem_id')
            ->select(
                'revenue_data_entered.location_Id',
                'locations.name',
                'revenue_details.rItem_id',
                'revenue_items.item_Name',
                DB::raw('SUM(revenue_details.Bill_Value) as total_bill_value'),
                DB::raw('SUM(revenue_details.Revenue) as total_revenue')
            )
            ->groupBy(
                'revenue_data_entered.location_Id',
                'locations.name',
                'revenue_details.rItem_id',
                'revenue_items.item_Name'
            )
            ->orderBy('locations.name')
            ->orderBy('revenue_details.rItem_id')
            ->get()
            ->mapToGroups(fn($item) => [$item->location_Id => $item]);

        // ✅ Build final entry summary
        foreach ($groupedLocations as $group) {
            $controlName = $group['control_name'];
            $entrySummary[$controlName] = [];

            $controlId = array_search($controlName, $controlOffices->pluck('name', 'location_id')->toArray());
            $entrySummary[$controlName][] = [
                'location_id' => $controlId,
                'location_name' => $controlName . ' (Control Office)',
                'entries' => $entrySummaryRaw->get($controlId) ?? collect()
            ];

            foreach ($group['sub_offices'] as $subOffice) {
                $entrySummary[$controlName][] = [
                    'location_id' => $subOffice->location_id,
                    'location_name' => $subOffice->name,
                    'entries' => $entrySummaryRaw->get($subOffice->location_id) ?? collect()
                ];
            }
        }

        // ✅ Overall summary
        $overallSummary = RevenueDetails::whereIn('revenue_details.revenueEntry_id', $revenueEntryIds)
            ->join('revenue_items', 'revenue_details.rItem_id', '=', 'revenue_items.rItem_id')
            ->select(
                'revenue_details.rItem_id',
                'revenue_items.item_Name',
                DB::raw('SUM(revenue_details.Bill_Value) as total_bill_value'),
                DB::raw('SUM(revenue_details.Revenue) as total_revenue')
            )
            ->groupBy('revenue_details.rItem_id', 'revenue_items.item_Name')
            ->orderBy('revenue_items.item_Name')
            ->get();
    }

    return view('dpmg/dpmgwiseannual', compact(
        'dsOffices',
        'entrySummary',
        'years',
        'overallSummary',
        'revenueItems'
    ));
}


public function islandWideReport(Request $request)
{
    // Get the current year
    $currentYear = Carbon::now()->year;

    // Fetch months of the current year for dropdowns
    $months = Months::whereYear('month_name', $currentYear)
                    ->orderBy('month_name', 'asc')
                    ->get();
    
    // If the user submits start and end months
    if ($request->has(['start_month', 'end_month'])) {
        // Validate the input
        $request->validate([
            'start_month' => 'required|date|before_or_equal:end_month',
            'end_month' => 'required|date|after_or_equal:start_month',
        ]);

        $startMonth = $request->start_month;  // e.g., 2025-01-01
        $endMonth = $request->end_month;      // e.g., 2025-01-31

        $report = [];
        $divsuprtnds = Divsuprtnds::with('locations')->get();

        foreach ($divsuprtnds as $ds) {
            $locationIds = $ds->locations->pluck('location_id');

            $entryCount = RevenueDataEntered::whereIn('location_Id', $locationIds)
                ->whereBetween('month', [$startMonth, $endMonth])
                ->count();

            
            $report[] = [
                'ds_id' => $ds->divsuprtnd_id,
                'ds_name' => $ds->divsuprtnd_name,
                'entry_count' => $entryCount
            ];
        }

        // Return the view with the report and other data
        return view('islandReport', compact('report', 'months', 'divsuprtnds'));
    }
    else {
        // When the form is not submitted, provide empty report data
        $report = [];
        $divsuprtnds = Divsuprtnds::with('locations')->get();

        // Return the view with empty report
        return view('islandReport', compact('report', 'months', 'divsuprtnds'));
    }
}


    public function showReport(Request $request)
    {
        $year = $request->input('year', now()->year);

        $years = range(now()->year, now()->year - 5); // Dropdown shows current year + last 5 years

        $divisions = Divsuprtnds::all();
        $report = [];

        foreach ($divisions as $division) {
            $postOffices = Locations::where('divsup_id', $division->divsuprtnd_id)->pluck('location_id');
            $totalPostOffices = $postOffices->count();
            $monthlyData = [];

            for ($i = 1; $i <= 12; $i++) {
                $monthStart = Carbon::create($year, $i, 1)->startOfMonth();
                $monthEnd = Carbon::create($year, $i, 1)->endOfMonth();

                $enteredPostOfficesCount = RevenueDataEntered::whereBetween('month', [$monthStart, $monthEnd])
                    ->whereIn('location_Id', $postOffices)
                    ->distinct('location_Id')
                    ->count('location_Id');

                $monthlyData[$i] = $enteredPostOfficesCount;
            }

            $report[] = [
                'division_name' => $division->divsuprtnd_name,
                'total_post_offices' => $totalPostOffices,
                'monthly_data' => $monthlyData,
            ];
        }

        return view('island/islandAnnualReport', compact('report', 'year', 'years'));
    }

    public function QuarterRevenueReport(Request $request)
{
    set_time_limit(600);

    $selectedYear = $request->input('year', now()->year);

    // Get all available years
    $years = DB::table('revenue_data_entered')
        ->selectRaw('YEAR(month) as year')
        ->distinct()
        ->orderByDesc('year')
        ->pluck('year');

    $months = range(1, 12);
    $target = 100000;

    // Fetch control offices and sub-offices in one go
    $locations = DB::table('locations')->get();
    $controlOffices = $locations->whereNull('control_postoffice_id')
    ->sortBy('name') // 🔤 Sort by name alphabetically
    ->keyBy('location_id');

    $subOffices = $locations->whereNotNull('control_postoffice_id')->groupBy('control_postoffice_id');

    // Fetch all revenue data for the year in one query
    $revenueData = DB::table('revenue_data_entered as rde')
        ->join('revenue_details as rd', 'rde.revenueEntry_id', '=', 'rd.revenueEntry_id')
        ->whereYear('rde.month', $selectedYear)
        ->select(
            'rde.location_Id',
            DB::raw('MONTH(rde.month) as month'),
            DB::raw('SUM(rd.Revenue) as revenue')
        )
        ->groupBy('rde.location_Id', DB::raw('MONTH(rde.month)'))
        ->get()
        ->groupBy('location_Id');

    $report = [];

    foreach ($controlOffices as $controlOffice) {
        $controlOfficeData = [
            'control_office_name' => $controlOffice->name,
            'sub_post_offices' => [],
        ];

        // Handle control office revenue
        $monthly = [];
        $locationMonthlyData = $revenueData->get($controlOffice->location_id, collect())->keyBy('month');
        foreach ($months as $month) {
            $monthly[$month] = round($locationMonthlyData->get($month)->revenue ?? 0, 2);
        }

        $total = array_sum($monthly);
        $controlOfficeData['sub_post_offices'][] = [
            'location_name' => $controlOffice->name . ' (Control Office)',
            'monthly' => $monthly,
            'quarters' => [
                'Q1' => array_sum(array_slice($monthly, 0, 3)),
                'Q2' => array_sum(array_slice($monthly, 3, 3)),
                'Q3' => array_sum(array_slice($monthly, 6, 3)),
                'Q4' => array_sum(array_slice($monthly, 9, 3)),
            ],
            'total' => $total,
            'target' => $target,
            'achievement' => $total,
            'no_achievement' => $target - $total,
            'percentage' => round($target > 0 ? ($total / $target) * 100 : 0, 2),
        ];

        // Handle sub-post offices under this control
        foreach ($subOffices->get($controlOffice->location_id, collect()) as $subOffice) {
            $monthly = [];
            $subMonthlyData = $revenueData->get($subOffice->location_id, collect())->keyBy('month');

            foreach ($months as $month) {
                $monthly[$month] = round($subMonthlyData->get($month)->revenue ?? 0, 2);
            }

            $total = array_sum($monthly);
            $controlOfficeData['sub_post_offices'][] = [
                'location_name' => $subOffice->name,
                'monthly' => $monthly,
                'quarters' => [
                    'Q1' => array_sum(array_slice($monthly, 0, 3)),
                    'Q2' => array_sum(array_slice($monthly, 3, 3)),
                    'Q3' => array_sum(array_slice($monthly, 6, 3)),
                    'Q4' => array_sum(array_slice($monthly, 9, 3)),
                ],
                'total' => $total,
                'target' => $target,
                'achievement' => $total,
                'no_achievement' => $target - $total,
                'percentage' => round($target > 0 ? ($total / $target) * 100 : 0, 2),
            ];
        }

        $report[] = $controlOfficeData;
    }

    // Overall monthly totals (aggregated)
    $monthlyTotals = array_fill(1, 12, 0.0);
    foreach ($revenueData as $locationData) {
        foreach ($locationData as $row) {
            $monthlyTotals[$row->month] += $row->revenue;
        }
    }

    // Quarterly totals
    $quarterTotals = [
        'Q1' => array_sum(array_slice($monthlyTotals, 0, 3)),
        'Q2' => array_sum(array_slice($monthlyTotals, 3, 3)),
        'Q3' => array_sum(array_slice($monthlyTotals, 6, 3)),
        'Q4' => array_sum(array_slice($monthlyTotals, 9, 3)),
    ];

    return view('island/quarterReport', compact('report', 'monthlyTotals', 'quarterTotals', 'selectedYear', 'years'));
}


}





