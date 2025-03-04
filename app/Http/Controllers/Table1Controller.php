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
use App\Models\DPMG;
use App\Models\Ds;
use App\Models\Locations;

class Table1Controller extends Controller
{
    

    public function index()
    {
        // $user_id=1;
        // $user_name="Admin";
        // $location_id=1;
        // $location_name="Chilaw";
        // $data_entry_location_id=1;
        // $dpmg_id=1;
        // $ds_id=1;
        // $spo=['Adippala','Wilpotha','Chilaw '];
        // $spoJson=json_encode($spo);
       // dd($spoJson);

       $scheduleRecord = DailySchedule::orderBy('Date', 'desc')->first();
        $schedule_id = $scheduleRecord ? $scheduleRecord->daily_schedule_id : null;
        $month = $scheduleRecord ? $scheduleRecord->Month : null;
        
        if (!$schedule_id) {
            $errorMessage = "No schedule found in the Daily_Schedule table.";
            session()->flash('error', $errorMessage);
            //return redirect()->back(); // Stop further processing
        }

       $user_id=1;
       $user_name="Admin";
       $location_id=1;
       //$controlOfficeId=2;
       $location_name="Chilaw";
       $data_entry_location_id=3;
       $dpmg_id=2;
       $ds_id=5;

       $spo[0]['name']="Adippala";
       $spo[1]['name']="Wilpotha";
       $spo[2]['name']="Chilaw";

       $spo[0]['id']=1;
       $spo[1]['id']=2;
       $spo[2]['id']=3;
       
       $data_entry_location_name="Chilaw";
       $dpmg_name=DPMG::where('dpmg_id',$dpmg_id)->pluck('dpmg_name')->first();
       $ds_name=Ds::where('divsuprtnd_id',$ds_id)->pluck('divsuprtnd_name')->first();
        //dd($dpmg_name);


        
       $latestDate = DailySchedule::orderBy('Date', 'desc')->first();

    $today=date("Y-m-d");
    //dd($today);
    $reportDate=DailySchedule::where('Date','<=',$today)->orderby('Date','Desc')->first();
    $reportDateId = $reportDate ? $reportDate->daily_schedule_id : null;
    //dd($reportDateId);

    $summaryData=EntrySummary::where('daily_Date_id',$reportDateId)->get();
    //dd($summaryData);
    //dd($reportDate['Date']);
    // Pass both data and the latest date to the view

    
    $user_privilage='SUBPO';
    if($user_privilage=='SUBPO')
    {
       
    return view('table1', compact( 'latestDate','user_id','user_name','location_name',
    'data_entry_location_id','dpmg_id','ds_id','spo','reportDate','data_entry_location_name',
    'ds_name','dpmg_name','month','location_id','reportDateId'));
    } 
    elseif($user_privilage=='CO')
    {
        return view('coReport', compact( 'latestDate','user_id','user_name','location_name',
        'data_entry_location_id','dpmg_id','ds_id','spo','reportDate','data_entry_location_name',
        'schedule_id','ds_name','dpmg_name','month','location_id','reportDateId'));
    }
    elseif($user_privilage=='DS')
    {
        return view('dsReport', compact( 'latestDate','user_id','user_name','location_name',
        'data_entry_location_id','dpmg_id','ds_id','spo','reportDate','data_entry_location_name',
        'schedule_id','ds_name','dpmg_name','month','location_id','reportDateId','summaryData'));

    }
    elseif($user_privilage=='DPMG')
    {
        return view('dpmgDailyReport', compact( 'latestDate','user_id','user_name','location_name',
        'data_entry_location_id','dpmg_id','ds_id','spo','reportDate','data_entry_location_name',
        'schedule_id','ds_name','dpmg_name','month','location_id','reportDateId'));
    }
    elseif($user_privilage=='ADMIN')
    {
        return view('islandWide', compact( 'latestDate','user_id','user_name','location_name',
        'data_entry_location_id','dpmg_id','ds_id','spo','reportDate','data_entry_location_name',
        'schedule_id','ds_name','dpmg_name','month','location_id','reportDateId'));
    }
    else
    {
        return view('dateEnter', compact( 'latestDate','user_id','user_name','location_name',
        'data_entry_location_id','dpmg_id','ds_id','spo','reportDate','data_entry_location_name',
        'schedule_id','ds_name','dpmg_name','month','location_id','reportDateId'));
    }
    
}
    
    public function saveDetails(Request $request)
    {
        
            $user_id = $request->user_id;
            $location_id = $request->location_id;
            $data_entry_location_id = $request->data_entry_location_id;
            $dpmg_id = $request->dpmg_id;
            $ds_id = $request->ds_id;
            $spo = $request->spo;
            $reportDateId = $request->reportDateId;
            //dd($reportDateId);
            
            //$spoJson=json_encode($spo);
           //dd($location_id);
    try {
        // Get the latest schedule_id from Daily_Schedule
        //dd($scheduleId);
        // Extract session data
        // $userId = session('user_id');
        // $userName = session('user_name');
        // $locationId = session('location_id');
        // $locationName = session('location_name');
        // $dataEntryLocationId = session('data_entry_location_id');
        // $dpmgId = session('dpmg_id');
        // $dsId = session('ds_id');
        // $spo = session('spo');

        //dd($data_entry_location_id);

         if (!$user_id || !$location_id || !$data_entry_location_id) {
            throw new \Exception("Required session data is missing.");
             //dd($location_id);
         } 
        
         else{
        //dd('here');

        // Save data to Data_Entry_Summary table
        $dataEntryId = DB::table('data_entry_summary')->insertGetId([
            'daily_Date_id' => $reportDateId,
            'location_id' => $location_id,
            'user_id' => $user_id,
            'data_entry_location_id' => $data_entry_location_id,
            'status' => "Pending", // Set a default status
            'divsuprtnd_id'=>$ds_id,
            'dpmg_id'=>$dpmg_id,
        ]);
        //dd($user_id);
    }
        
    //dd($dataEntryId);

        // Iterate over the request to insert into Daily_Accepted or Daily_Delivered
        foreach ($request->all() as $name => $quantity) {
            // Skip irrelevant fields like CSRF token
            if (!is_numeric($quantity) || !preg_match('/^\d+[A-Za-z]$/', $name)) {
                continue;
            }
            //dd($quantity);

            // Separate number and string parts from name
            preg_match('/(\d+)([A-Za-z])/', $name, $matches);
            $numberPart = (int)$matches[1];
            $itemId = $numberPart;
            $stringPart = $matches[2];


            //dd($numberPart);

            // Save to the respective table based on the string part
            if ($stringPart === "A" && $itemId <= 18) {
                DB::table('daily_accepted_details')->insert([
                    'data_Entry_id' => $dataEntryId,
                    'item_id' => $itemId,
                    'quantity' => $quantity,
                ]);
                //dd($quantity);
            } 
            elseif ($stringPart === "D" && $itemId < 18) {
                DB::table('daily_delivered_details')->insert([
                    //'daily_delivered_id' => uniqid(),
                    'data_Entry_id' => $dataEntryId,
                    'item_id' => $itemId,
                    'quantity' => $quantity,
                ]);
                //dd($quantity);
            }

            elseif ($stringPart === "A" && $itemId > 18) {
                DB::table('monthly_accepted_details')->insert([
                    //'daily_delivered_id' => uniqid(),
                    'data_Entry_id' => $dataEntryId,
                    'item_id' => $itemId,
                    'quantity' => $quantity,
                ]);
                //dd($quantity);
            }

            elseif ($stringPart === "D" && $itemId > 18) {
                DB::table('monthly_delivered_details')->insert([
                    //'daily_delivered_id' => uniqid(),
                    'data_Entry_id' => $dataEntryId,
                    'item_id' => $itemId,
                    'quantity' => $quantity,
                ]);
                //dd($quantity);
            }

            else {
                throw new \Exception("Invalid item ID: $itemId");
            }
        
        }

        // Flash success message to session
        session()->flash('success', 'Data saved successfully!');
    } catch (\Exception $e) {
        // Flash error message to session
        session()->flash('error', 'Failed to save data! Error: ' . $e->getMessage());
    }

    // Redirect back to the previous page
    return redirect()->back()->with('success', 'Item Count Addeed successfully!');
}

    

}
