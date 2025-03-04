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


class GenerateReports extends Controller
{ 
    

public function generateDsDailyPDF(Request $request)
{
    $today = date("Y-m-d");  
    $dsID = 5;

    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Pankudawa"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];

    $reportDate = DailySchedule::where('Date', '<=', $today)
        ->orderBy('Date', 'Desc')
        ->first();

    $startDate = $request->input('start_date', now()->toDateString());  
    $endDate = $request->input('end_date', now()->toDateString());      

    $entries = EntrySummary::where('divsuprtnd_id', $dsID)
        ->where('status', '!=', 'Deleted')
        ->whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])
        ->get();

    $relatedLocations = $entries->pluck('location_id')->unique();

    $locationCounts = EntrySummary::where('divsuprtnd_id', $dsID)
        ->where('status', '!=', 'Deleted')
        ->whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])
        ->selectRaw('location_id, COUNT(*) as total')
        ->groupBy('location_id')
        ->pluck('total', 'location_id'); 

    $finalCounts = [];
    foreach ($spo as $location) {
        $finalCounts[$location['id']] = $locationCounts[$location['id']] ?? 0;
    }

    $pdf = PDF::loadView('ds_report_pdf', [
        'entries' => $entries,
        'startDate' => $startDate,
        'endDate' => $endDate,
        'reportDate' => $reportDate,
        'relatedLocations' => $relatedLocations,
        'locationCounts' => $finalCounts,
        'spo' => $spo,
    ]);

    return $pdf->download('DS_Report_' . $startDate . '_to_' . $endDate . '.pdf');
}

    
    public function generateDSMonthlyPDF(Request $request)
    {
        $dsID = 5; // Hardcoded for now
    
        // Hardcoded SPO locations
        $spo = [
            ['id' => 1, 'name' => "Adippala"],
            ['id' => 2, 'name' => "Wilpotha"],
            ['id' => 3, 'name' => "Chilaw"],
            ['id' => 4, 'name' => "Galle"],
            ['id' => 5, 'name' => "Pankudawa"],
        ];
    
        $spoMap = collect($spo)->pluck('name', 'id')->toArray();
    
        $startMonth = $request->input('start_month');
        $endMonth = $request->input('end_month');
    
        $results = [];
        $locationCounts = array_fill_keys(array_column($spo, 'id'), 0);
    
        if ($startMonth && $endMonth) {
            $dailyDateIds = DailySchedule::whereBetween('Month', [$startMonth, $endMonth])
                ->pluck('daily_schedule_id')
                ->map(function ($id) {
                    return $id - 1; // Decrease each ID by 1
                });
    
            $entries = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
                ->where('divsuprtnd_id', $dsID)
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
    
                $locationCounts[$entry->location_id]++;
            }
        }
    
        // Generate PDF
        $pdf = PDF::loadView('dsMonthlyReportPDF', compact('results', 'startMonth', 'endMonth', 'spoMap', 'locationCounts'))
                  ->setPaper('a4', 'portrait');
    
        return $pdf->stream('DS_Monthly_Report.pdf'); // View in browser
        // return $pdf->download('DS_Monthly_Report.pdf'); // Uncomment for download
    }

    

public function generateDSMonthlySummaryPDF(Request $request)
{
    $dsID = 5; // Hardcoded for now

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

    // Get selected months from request
    $startMonth = $request->input('start_month');
    $endMonth = $request->input('end_month');

    $results = [];
    $locationCounts = [];

    foreach ($spo as $location) {
        $locationCounts[$location['id']] = 0;
    }

    if ($startMonth && $endMonth) {
        $dailyDateIds = DailySchedule::whereBetween('Month', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id - 1; // Decrease each ID by 1
            });

        $entries = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->where('divsuprtnd_id', $dsID)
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

            $locationCounts[$entry->location_id]++;
        }
    }

    // Load data into the PDF view
    $pdf = PDF::loadView('dsMonthlySummaryPDF', compact('spo', 'startMonth', 'endMonth', 'results', 'locationCounts', 'spoMap'));

    return $pdf->download('ds_monthly_summary.pdf');
}

public function generateDpmgDailyReport(Request $request)
{
    $today = date("Y-m-d");
    $dpmgID = 2;

    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];

    $reportDate = DailySchedule::where('Date', '<=', $today)->orderBy('Date', 'Desc')->first();
    
    $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
    $endDate = $request->input('end_date', now()->toDateString());

    $entries = EntrySummary::where('dpmg_id', $dpmgID)
        ->where('status', '!=', 'Cancelled')
        ->whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])->get();

    $relatedLocations = $entries->pluck('location_id')->unique();

    $locationCounts = EntrySummary::where('dpmg_id', $dpmgID)
        ->where('status', '!=', 'Deleted')
        ->whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])
        ->selectRaw('location_id, COUNT(*) as total')
        ->groupBy('location_id')
        ->pluck('total', 'location_id');

    $finalCounts = [];
    foreach ($spo as $location) {
        $finalCounts[$location['id']] = $locationCounts[$location['id']] ?? 0;
    }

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

    $pdf = PDF::loadView('dpmgDailyReportPDF', [
        'entries' => $entries,
        'startDate' => $startDate,
        'endDate' => $endDate,
        'reportDate' => $reportDate,
        'relatedLocations' => $relatedLocations,
        'locationCounts' => $finalCounts,
        'spo' => $spo,
        'items' => $itemCounts,
    ]);

    return $pdf->download('DPMG_Daily_Report.pdf');
}

public function generateDpmgDailySummaryReport(Request $request)
{
    $today = date("Y-m-d");
    $dpmgID = 2;

    // Define SPO locations
    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];

    $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
    $endDate = $request->input('end_date', now()->toDateString());

    $entries = EntrySummary::where('dpmg_id', $dpmgID)
        ->where('status', '!=', 'Cancelled')
        ->whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])->get();

    $locationCounts = EntrySummary::where('dpmg_id', $dpmgID)
        ->where('status', '!=', 'Deleted')
        ->whereBetween('created_at', [
            Carbon::parse($startDate)->startOfDay(),
            Carbon::parse($endDate)->endOfDay()
        ])
        ->selectRaw('location_id, COUNT(*) as total')
        ->groupBy('location_id')
        ->pluck('total', 'location_id');

    $finalCounts = [];
    foreach ($spo as $location) {
        $finalCounts[$location['id']] = $locationCounts[$location['id']] ?? 0;
    }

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

    $pdf = PDF::loadView('dpmgDailySummaryPdf', [
        'entries' => $entries,
        'startDate' => $startDate,
        'endDate' => $endDate,
        'locationCounts' => $finalCounts,
        'spo' => $spo,
        'items' => $itemCounts,
    ]);

    return $pdf->download('DPMG_Daily_Summary_Report.pdf');
}

public function generateDpmgMonthlyReportPDF(Request $request)
{
    $dpmgID = 2; // Hardcoded for now

    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];

    $spoMap = collect($spo)->pluck('name', 'id')->toArray();
    $months = DailySchedule::select('Month')->distinct()->orderBy('Month', 'desc')->pluck('Month');

    $startMonth = $request->input('start_month');
    $endMonth = $request->input('end_month');

    $results = [];
    $locationCounts = [];
    foreach ($spo as $location) {
        $locationCounts[$location['id']] = 0;
    }

    $items = Items::all();
    $itemCounts = [];
    foreach ($items as $item) {
        $itemCounts[$item->itemid] = [
            'item_name' => $item->item_name,
            'accepted' => 0,
            'delivered' => 0,
        ];
    }

    if ($startMonth && $endMonth) {
        $dailyDateIds = DailySchedule::whereBetween('Month', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id - 1; // Decrease each ID by 1
            });

        $entries = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->where('dpmg_id', $dpmgID)
            ->get();

           // dd($entries);

        foreach ($entries as $entry) {
            $locationCounts[$entry->location_id]++;
        }

        foreach ($items as $item) {
            $acceptedCount = MonthlyAccepted::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
                ->sum('quantity');

            $deliveredCount = MonthlyDelivered::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
                ->sum('quantity');

            $itemCounts[$item->itemid] = [
                'item_name' => $item->item_name,
                'accepted' => $acceptedCount ?: 0,
                'delivered' => $deliveredCount ?: 0,
            ];
        }
    }

    // Generate PDF
    $pdf = PDF::loadView('dpmgMonthlyPDF', compact(
        'months', 'startMonth', 'endMonth', 'locationCounts', 'spoMap', 'items', 'itemCounts','results','spo','spoMap'
        ,'entries'
    ));
    //dd($pdf);

    return $pdf->download('DPMG_Monthly_Report.pdf');
}



public function dpmgMonthlySummaryReportPDF(Request $request)
{
    $dpmgID = 2; // Hardcoded for now

    $spo = [
        ['id' => 1, 'name' => "Adippala"],
        ['id' => 2, 'name' => "Wilpotha"],
        ['id' => 3, 'name' => "Chilaw"],
        ['id' => 4, 'name' => "Galle"],
        ['id' => 5, 'name' => "Pankudawa"],
    ];
    $spoMap = collect($spo)->pluck('name', 'id')->toArray();

    $months = DailySchedule::select('Month')
        ->distinct()
        ->orderBy('Month', 'desc')
        ->pluck('Month');

    $startMonth = $request->input('start_month');
    $endMonth = $request->input('end_month');

    $results = [];
    $locationCounts = [];
    foreach ($spo as $location) {
        $locationCounts[$location['id']] = 0;
    }

    $items = Items::all();
    $itemCounts = [];

    foreach ($items as $item) {
        $itemCounts[$item->itemid] = [
            'item_name' => $item->item_name,
            'accepted' => 0,
            'delivered' => 0,
        ];
    }

    if ($startMonth && $endMonth) {
        $dailyDateIds = DailySchedule::whereBetween('Month', [$startMonth, $endMonth])
            ->pluck('daily_schedule_id')
            ->map(function ($id) {
                return $id - 1;
            });

        $entries = EntrySummary::whereIn('daily_Date_id', $dailyDateIds)
            ->where('dpmg_id', $dpmgID)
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

            $locationCounts[$entry->location_id]++;
        }

        foreach ($items as $item) {
            $acceptedCount = MonthlyAccepted::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
                ->sum('quantity');

            $deliveredCount = MonthlyDelivered::where('item_id', $item->itemid)
                ->whereIn('data_Entry_id', $entries->pluck('data_Entry_id'))
                ->sum('quantity');

            $itemCounts[$item->itemid] = [
                'item_name' => $item->item_name,
                'accepted' => $acceptedCount ?: 0,
                'delivered' => $deliveredCount ?: 0,
            ];
        }
    }

    // Generate PDF
    $pdf = PDF::loadView('dpmgMonthlySummaryPDF', compact('months', 'results', 'startMonth', 'endMonth', 'locationCounts', 'spoMap', 'items', 'itemCounts'));

    return $pdf->stream('DPMG_Monthly_Summary_Report.pdf'); // Stream in browser
    // return $pdf->download('DPMG_Monthly_Summary_Report.pdf'); // Uncomment to force download
}

public function generateIslandWideReportPDF(Request $request)
{
    $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
    $endDate = $request->input('end_date', now()->toDateString());

    $divsuprtnds = Ds::all();
    $entryCounts = [];

    foreach ($divsuprtnds as $divsuprtnd) {
        $entryCounts[$divsuprtnd->divsuprtnd_id] = [
            'divsuprtnd_name' => $divsuprtnd->divsuprtnd_name,
            'total_entries' => EntrySummary::where('divsuprtnd_id', $divsuprtnd->divsuprtnd_id)
                ->whereBetween('created_at', [
                    Carbon::parse($startDate)->startOfDay(),
                    Carbon::parse($endDate)->endOfDay()
                ])
                ->count(),
        ];
    }

    $pdf = Pdf::loadView('islandWidePDFReport', compact('entryCounts', 'startDate', 'endDate'));

    return $pdf->download('island_wide_report.pdf');
}

public function generateIslandWideDailyItemsPDF(Request $request)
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

    // Load the PDF view with data
    $pdf = Pdf::loadView('islandWideDailyItemsPDF', [
        'startDate' => $startDate,
        'endDate' => $endDate,
        'reportDate' => $reportDate,
        'spo' => $spo,
        'spoItemCounts' => $spoItemCounts,
        'items' => $items,
    ]);

    return $pdf->download('Island_Wide_Daily_Report_' . now()->format('Y-m-d') . '.pdf');
}


      
}
