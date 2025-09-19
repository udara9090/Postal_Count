<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EntrySummary;
use App\Models\DailyAccepted;
use App\Models\DailyDelivered;
use App\Models\MonthlyAccepted;
use App\Models\MonthlyDelivered;
use App\Models\Dpmg;
use App\Models\DailySchedule;
use App\Models\Items;
use App\Models\Locations;
use App\Models\Divsuprtnds;
use Dotenv\Parser\Entry;

class CountUpdate extends Controller
{
    public function edit($data_Entry_id)
    {
        // Fetch data entry summary record
        $location_id=EntrySummary::where('data_Entry_id', $data_Entry_id)->value('location_id');
        // dd($location_id);
        $location_name= Locations::where('location_id', $location_id)->pluck('name')->first();
        // dd($location_name);

        $ds_id=EntrySummary::where('data_Entry_id', $data_Entry_id)->value('divsuprtnd_id');
        $dsname = Divsuprtnds::where('divsuprtnd_id', $ds_id)->value('divsuprtnd_name');


        // $spo[0]['name']="Adippala";
        // $spo[1]['name']="Wilpotha";
        // $spo[2]['name']="Chilaw";

        // $spo[0]['id']=1;
        // $spo[1]['id']=2;
        // $spo[2]['id']=3;

       
       $data_entry_location_id=3;
       $today=date("Y-m-d");
       $latestDate = DailySchedule::orderBy('Date', 'desc')->first();
       $reportDate=DailySchedule::where('Date','<=',$today)->orderby('Date','Desc')->first();
       $reportDateId = $reportDate ? $reportDate->daily_schedule_id : null;
       

       $scheduleRecord = DailySchedule::orderBy('Date', 'desc')->first();
       $schedule_id = $scheduleRecord ? $scheduleRecord->daily_schedule_id : null;
       $month = $scheduleRecord ? $scheduleRecord->Month : null;
       $data_entry_location_name="Chilaw";

       // Load the main summary record
         $entry = EntrySummary::where('data_Entry_id', $data_Entry_id)->first();
         $schedule = DailySchedule::find($entry->daily_Date_id);
         $Items= Items::get();

         if (!$entry) {
            return redirect()->back()->with('error', 'Entry not found!');
        }

        // Fetch related data from other tables
        $dailyAccepted = DailyAccepted::where('data_Entry_id', $data_Entry_id)->get();
        $monthlyAccepted = MonthlyAccepted::where('data_Entry_id', $data_Entry_id)->get();
        $dailyDelivered = DailyDelivered::where('data_Entry_id', $data_Entry_id)->get();
        $monthlyDelivered = MonthlyDelivered::where('data_Entry_id', $data_Entry_id)->get();
        
        

        // Fetch location and control office details
        $location = EntrySummary::where('data_Entry_id', $entry->location_id)->first();
        $dpmg = Dpmg::where('dpmg_id', $entry->dpmg_id)->first();
       
        return view('dataUpdate', compact(
            'entry',
            'dailyAccepted',
            'dailyDelivered',
            'monthlyAccepted',
            'monthlyDelivered',
            'location',
            'location_name',
            'data_entry_location_id',
            'reportDate',
            'entry',
            'latestDate',
            'schedule_id',
            'month',
            
            'reportDateId',
            'location_id',
            'ds_id',
            
            'data_entry_location_name',
            'schedule',
            'Items',
            'dsname'
            
        ));
    }

    

public function update(Request $request, $data_Entry_id)
{
    // Get the authenticated user ID
    $userId =1; 

    // Loop through all form input values
    foreach ($request->all() as $key => $value) {
        if (is_numeric($value) && !empty($value)) {
            // Extract item_id and type (A or D) from input name
            preg_match('/(\d+)([AD])/', $key, $matches);

            if (count($matches) == 3) {
                $item_id = $matches[1];
                $type = $matches[2];

                if ($item_id < 19) { // Daily Tables
                    if ($type == 'A') {
                        DailyAccepted::updateOrInsert(
                            ['data_Entry_id' => $data_Entry_id, 'item_id' => $item_id],
                            ['quantity' => $value]
                        );
                    } elseif ($type == 'D') {
                        DailyDelivered::updateOrInsert(
                            ['data_Entry_id' => $data_Entry_id, 'item_id' => $item_id],
                            ['quantity' => $value]
                        );
                    }
                } else { // Monthly Tables
                    if ($type == 'A') {
                        MonthlyAccepted::updateOrInsert(
                            ['data_Entry_id' => $data_Entry_id, 'item_id' => $item_id],
                            ['quantity' => $value]
                        );
                    } elseif ($type == 'D') {
                        MonthlyDelivered::updateOrInsert(
                            ['data_Entry_id' => $data_Entry_id, 'item_id' => $item_id],
                            ['quantity' => $value]
                        );
                    }
                }
            }
        }
    }

    // Update the updated_by column in data_entry_summary
    EntrySummary::where('data_Entry_id', $data_Entry_id)
        ->update([
            'updated_by' => $userId,
            'status' => 'Updated' // Optionally update status
        ]);

    return redirect()->to(url()->previous())->with('success', 'Entries updated successfully!');
}

public function softDelete($data_Entry_id)
{
    $user_id=1;
    // Find the entry summary record by data_Entry_id from URL
    $dataEntry = EntrySummary::where('data_Entry_id', $data_Entry_id)->first();

    if ($dataEntry) {
        // Soft delete by updating the status to 'Deleted' and setting deleted_by with a hardcoded user ID
        $dataEntry->status = 'Deleted';
        $dataEntry->deleted_by = $user_id; // Hardcoded user ID
        $dataEntry->save();

        return redirect()->back()->with('success', 'Data entry marked as deleted successfully!');
    } else {
        return redirect()->back()->with('error', 'Data entry not found!');
    }
}



}
