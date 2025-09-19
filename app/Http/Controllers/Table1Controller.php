<?php

namespace App\Http\Controllers;

use App\Models\PostOffice;
use App\Models\Items;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\DailySchedule;
use App\Models\EntrySummary;
use App\Models\DailyAccepted;
use App\Models\DailyDelivered;
use App\Models\Divsuprtnds;
use App\Models\DPMG;
use App\Models\Ds;
use App\Models\Locations;
use PhpParser\Node\Expr\AssignOp\Div;
use Carbon\Carbon;

class Table1Controller extends Controller
{
    
    public function index(Request $request,$id)
    {
        

        //dd($id);
       $scheduleRecord = DailySchedule::orderBy('Date', 'desc')->first();
        $schedule_id = $scheduleRecord ? $scheduleRecord->daily_schedule_id : null;
        $locationsArray = [];
        //$month = $scheduleRecord ? $scheduleRecord->Month : null;

        if (!$schedule_id) {
            $errorMessage = "No schedule found in the Daily_Schedule table.";
            session()->flash('error', $errorMessage);
            //return redirect()->back(); // Stop further processing
        }
        $currentMonth = Carbon::now()->month; // e.g., 7
        $currentYear = Carbon::now()->year;   // e.g., 2025

        // // Get all schedule records where the 'Month' column falls in the current month
        $reportDateId = DailySchedule::whereMonth('Date', $currentMonth)
                            ->whereYear('Date', $currentYear)
                            ->pluck('daily_schedule_id');
                            
        $existingDraft = EntrySummary::where('location_id', $id)
        ->where('daily_Date_id', $reportDateId)
        ->where('status', 'Pending')
        ->first();
        //dd($reportDateId);
            // Check if locationsArray has more than one location
    
       $user_id=1;
       $user_name="Admin";
        $selectedLocationId = $request->input('location_id', $id);
        //dd($selectedLocationId);
       $location_id = $selectedLocationId;
       $data_entry_location_id = $location_id; // Assuming data entry location is the same as the selected location

    $location_name = Locations::where('location_id', $location_id)->value('name');
    $data_entry_location_name = Locations::where('location_id', $data_entry_location_id)->value('name');
       // Get location details
    $location = Locations::where('location_id', $location_id)->first();
        // dd($location);
    // Check if this location has a control post office
if ($location && $location->control_postoffice_id) {
    // Fetch the related control office
    $controlOffice = Locations::where('location_id', $location->control_postoffice_id)->first();
    
} else {
    // This location might be a control office itself
    $controlOffice = $location;
}
// dd($controlOffice);
    $control_office_name = $controlOffice ? $controlOffice->name : 'N/A';

    // Fetch divsup_id related to location_id
    $ds_id = Locations::where('location_id', $location_id)->value('divsup_id');
    
    $ds_name=Divsuprtnds::where('divsuprtnd_id', $ds_id)->value('divsuprtnd_name');

    $dpmg_id = Divsuprtnds::where('divsuprtnd_id', $ds_id)->value('dpmg_id');

    // dd($ds_name);

    if ($ds_id) {
        $dsLocationName = Divsuprtnds::where('divsuprtnd_id', $ds_id)->value('divsuprtnd_name');
    } else {
        $dsLocationName = null;
    }

    // Build locations array
    
    if ($location["class" == "Sub"]) {
        $locationsArray[] = [
            "name" => $location->name,
            "location_id" => $location->location_id
        ];
    } else {
        $locationsArray[] = [
            "name" => $location->name,
            "location_id" => $location->location_id
        ];

        $otherLocations = Locations::where('control_postoffice_id', $location->location_id)
            ->get(['location_id', 'name'])
            ->toArray();

        $locationsArray = array_merge($locationsArray, $otherLocations);

        // dd($locationsArray);
    }
    if (count($locationsArray) === 1) {
        // ✅ Check if record exists for this location and daily schedule
        $alreadyCompleted = EntrySummary::where('location_id', $id)
            ->where('daily_Date_id', $reportDateId)
            ->where('status', 'Completed')
            ->exists();

        if ($alreadyCompleted) {
            return redirect()->route('subPodashboard')->with('already_submitted', true);
        }
    }
        
       $latestDate = DailySchedule::orderBy('Date', 'desc')->first();
    $today=date("Y-m-d");
    //dd($today);
    
    $reportDateId = DailySchedule::whereMonth('Date', $currentMonth)
    ->whereYear('Date', $currentYear)
    ->orderBy('Date', 'desc')
    ->value('daily_schedule_id'); // ✅ this returns int or null
    // dd($reportDateId);
    $reportDate = DailySchedule::where('daily_schedule_id', $reportDateId)->first();
    $month=DailySchedule::where('daily_schedule_id', $reportDateId)->value('Month');
    
    //dd($summaryData);
    //dd($reportDate['Date']);
    // Pass both data and the latest date to the view

    
    
       
    return view('table1', compact(
    'existingDraft', // new
    'latestDate','user_id','user_name','location_name',
    'control_office_name','ds_name','month','location_id',
    'reportDateId','locationsArray','data_entry_location_id',
    'data_entry_location_name','dpmg_id','ds_id','reportDate'
));

    
    
}
    
    public function saveDetails(Request $request)
{
    $action = $request->input('action'); // 'submit' or 'draft'
    $status = $action === 'submit' ? 'Completed' : 'Pending';

    // dd($action);    
    $user_id = $request->user_id;
    $location_id = $request->location_id;
    $data_entry_location_id = $request->data_entry_location_id;
    $dpmg_id = $request->dpmg_id;
    $ds_id = $request->ds_id;
    $reportDateId = $request->reportDateId;
    dd($reportDateId);

// dd($status);
    try {
        $existing = DB::table('data_entry_summary')
            ->where('location_id', $location_id)
            ->where('daily_Date_id', $reportDateId)
            ->first();
        // dd($existing);
        if ($existing) {
            $dataEntryId = $existing->data_Entry_id;
            // dd($dataEntryId);
            if ($action === 'submit') {
                // ✅ If draft exists, and we're submitting, change status to Completed
                if ($existing->status === 'Pending') {
                    DB::table('data_entry_summary')
                        ->where('data_Entry_id', $dataEntryId)
                        ->update(['status' => 'Completed']);

                    session()->flash('success', 'Draft submitted successfully!');
                } elseif ($existing->status === 'Completed') {
                    session()->flash('info', 'This data is already submitted and locked.');
                }
            } elseif ($action === 'draft') {
                // 🧹 Clear previous values if saving draft again
                DB::table('daily_accepted_details')->where('data_Entry_id', $dataEntryId)->delete();
                DB::table('daily_delivered_details')->where('data_Entry_id', $dataEntryId)->delete();
                DB::table('monthly_accepted_details')->where('data_Entry_id', $dataEntryId)->delete();
                DB::table('monthly_delivered_details')->where('data_Entry_id', $dataEntryId)->delete();

                DB::table('data_entry_summary')
                    ->where('data_Entry_id', $dataEntryId)
                    ->update(['status' => 'Pending']);

                // 📝 Re-insert items
                foreach ($request->all() as $name => $quantity) {
                    if (!is_numeric($quantity) || !preg_match('/^\d+[A-Za-z]$/', $name)) continue;

                    preg_match('/(\d+)([A-Za-z])/', $name, $matches);
                    $itemId = (int)$matches[1];
                    $type = $matches[2];

                    $table = null;
                    if ($type === 'A' && $itemId <= 18) $table = 'daily_accepted_details';
                    elseif ($type === 'D' && $itemId <= 18) $table = 'daily_delivered_details';
                    elseif ($type === 'A' && $itemId > 18) $table = 'monthly_accepted_details';
                    elseif ($type === 'D' && $itemId > 18) $table = 'monthly_delivered_details';

                    if ($table) {
                        DB::table($table)->insert([
                            'data_Entry_id' => $dataEntryId,
                            'item_id' => $itemId,
                            'quantity' => $quantity,
                        ]);
                    }
                }

                session()->flash('success', 'Draft saved successfully!');
            }
        } else {
            // 🆕 No existing entry - create new one
            $dataEntryId = DB::table('data_entry_summary')->insertGetId([
                'daily_Date_id' => $reportDateId,
                'location_id' => $location_id,
                'user_id' => $user_id,
                'data_entry_location_id' => $data_entry_location_id,
                'status' => $status,
                'divsuprtnd_id' => $ds_id,
                'dpmg_id' => $dpmg_id,
            ]);

            // ⬇ Insert item details
            foreach ($request->all() as $name => $quantity) {
                if (!is_numeric($quantity) || !preg_match('/^\d+[A-Za-z]$/', $name)) continue;

                preg_match('/(\d+)([A-Za-z])/', $name, $matches);
                $itemId = (int)$matches[1];
                $type = $matches[2];

                $table = null;
                if ($type === 'A' && $itemId <= 18) $table = 'daily_accepted_details';
                elseif ($type === 'D' && $itemId <= 18) $table = 'daily_delivered_details';
                elseif ($type === 'A' && $itemId > 18) $table = 'monthly_accepted_details';
                elseif ($type === 'D' && $itemId > 18) $table = 'monthly_delivered_details';

                if ($table) {
                    DB::table($table)->insert([
                        'data_Entry_id' => $dataEntryId,
                        'item_id' => $itemId,
                        'quantity' => $quantity,
                    ]);
                }
            }

            session()->flash('success', $status === 'Completed' ? 'Submitted successfully!' : 'Draft saved!');
        }
    } catch (\Exception $e) {
        session()->flash('error', 'Failed to save. Error: ' . $e->getMessage());
    }

    return redirect()->back();
}

    

}
