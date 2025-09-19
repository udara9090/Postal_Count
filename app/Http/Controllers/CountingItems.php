<?php

namespace App\Http\Controllers;

use App\Models\Divsuprtnds;
use App\Models\Locations;
use Illuminate\Http\Request;
use App\Models\RevenueItems;
use Illuminate\Support\Facades\DB;
use App\Models\RevenueDataEntered;
use App\Models\RevenueDetails;
use Carbon\Carbon;
use App\Models\Months;

class CountingItems extends Controller
{
    public function showServices($id)
{
    $user_id = 1;
    $user_name = "Admin";
    $location_id = $id;

    //Get item No
    $allItemNos = RevenueItems::pluck('itemNo');
    $currentYear = Carbon::now()->year;   // e.g., 2025
    $currentMonth = Carbon::now()->month; // e.g., 7
    $locationsArray = [];
    
    // Check if a record exists for this location where the month (as date) matches current month & year

    $draft = RevenueDataEntered::where('location_id', $location_id)
    ->whereYear('month', $currentYear)
    ->whereMonth('month', $currentMonth)
    ->where('status', 'Pending')
    ->first();

$existingDetails = [];
if ($draft) {
    $existingDetails = RevenueDetails::where('revenueEntry_id', $draft->revenueEntry_id)->get();
}


        


    // Get location details
    $location = Locations::where('location_id', $location_id)->first();
    $postal_code = Locations::where('location_id', $location_id)->first(['postal_code']);

    // Fetch divsup_id related to location_id
    $dsLocation = Locations::where('location_id', $location_id)->first(['divsup_id']);

    if ($dsLocation) {
        $dsLocationName = Divsuprtnds::where('divsuprtnd_id', $dsLocation->divsup_id)->first();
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
    }

    // ✅ Only check if already submitted when there's a single location
    if (count($locationsArray) === 1) {
        $alreadyExists = RevenueDataEntered::where('location_Id', $id)
            ->whereYear('month', $currentYear)
            ->whereMonth('month', $currentMonth)
            ->where('status', 'Completed')
            ->exists();

        if ($alreadyExists) {
            return redirect()->route('subPo.dashboard')->with('already_submitted', true);
        }
    }

    // Get default services (itemNo 1–87)
    $defaultServices = RevenueItems::where('itemNo', '<=', 87)->get()->map(function ($item) {
        return $this->formatRevenueItem($item);
        //dd($defaultServices);
    });
    

    // Get optional items (itemNo 88–119)
    $optionalServices = RevenueItems::where('itemNo', '>=', 88)
        ->where('optional', true)
        ->get();
    //dd($optionalServices);
    // Pass everything to the view
    return view('countingTable', compact(
        'defaultServices', 'optionalServices', 'user_id', 'user_name', 'location_id',
        'locationsArray', 'location', 'dsLocationName', 'postal_code','allItemNos','existingDetails'
    ));
}

// Helper method to format revenue item
private function formatRevenueItem($item)
{
    $qtyNeededClass = $item->qty_needed == 0 ? 'bg-warning' : '';
    $valueNeededClass = $item->value_needed == 0 ? 'bg-warning' : '';

    return [
        'rItem_id' => $item->rItem_id,
        'itemNo' => $item->itemNo, // ✅ Add this line
        'name' => $item->item_Name,
        'column2' => 'N/A',
        'column3' => 'N/A',
        'percentage' => $item->percentage_needed ? $item->percentage : 0,
        'fixAmount' => $item->fixAmount_needed ? $item->fixAmount : 0,
        'sub_column1' => $item->percentage_needed && $item->fixAmount_needed
            ? intval($item->percentage) . '% / Rs. ' . number_format($item->fixAmount, 2)
            : ($item->percentage_needed
                ? intval($item->percentage) . '%'
                : ($item->fixAmount_needed ? 'Rs. ' . number_format($item->fixAmount, 2) : 'N/A')
            ),
        'sub_column2' => 'N/A',
        'qtyNeededClass' => $qtyNeededClass,
        'valueNeededClass' => $valueNeededClass,
    ];
}




public function store(Request $request)
{
    // $user_id = $request->user_id;
    // $location_id = $request->location_id;

    // Validate form data
    $request->validate([
        'user_id' => 'required|integer',
        'location_id' => 'required|integer',
        'month' => 'required|date_format:Y-m',
        'services' => 'required|array',
    ]);


    // Insert record into revenue_data_entered table
    $dataEntry = DB::table('revenue_data_entered')->insert([
        'userId' => $request->user_id,
        'location_id' => $request->location_id,
        'month' => $request->month,
        'status' => 'pending',
        'created_at' => now(),
        
    ]);

    if ($dataEntry) {
        return redirect()->back()->with('success', 'Data submitted successfully.');
    } else {
        return redirect()->back()->with('error', 'Failed to submit data.');
    }
}



public function storeDetails(Request $request)
{
    $status = $request->input('action') === 'submit' ? 'Completed' : 'Pending';

    // Check if draft already exists
    $existingEntry = RevenueDataEntered::where('location_id', $request->location_id)
        ->whereYear('month', Carbon::parse($request->month)->year)
        ->whereMonth('month', Carbon::parse($request->month)->month)
        ->where('status', 'Pending')
        ->first();

    if ($existingEntry) {
        // Delete existing details to replace them
        RevenueDetails::where('revenueEntry_id', $existingEntry->revenueEntry_id)->delete();
        $revenueEntry = $existingEntry;
        $revenueEntry->update([
            'userId' => $request->user_id,
            'month' => $request->month,
            'status' => $status,
        ]);
    } else {
        // Create new entry
        $revenueEntry = RevenueDataEntered::create([
            'location_Id' => $request->location_id,
            'month' => $request->month,
            'userId' => $request->user_id,
            'status' => $status,
        ]);
    }

    $revenueEntryId = $revenueEntry->revenueEntry_id;

    // Handle default items
    $data = [];
    foreach ($request->all() as $key => $value) {
        if (preg_match('/^(qty|value)(\d+)$/', $key, $matches)) {
            $type = $matches[1];
            $rItemId = $matches[2];

            if (!isset($data[$rItemId])) {
                $data[$rItemId] = [
                    'rItem_id' => $rItemId,
                    'Qty' => 0,
                    'Bill_Value' => 0.00,
                    'Revenue' => 0.00,
                ];
            }

            if ($type === 'qty') {
                $data[$rItemId]['Qty'] = (int)$value;
            } elseif ($type === 'value') {
                $data[$rItemId]['Bill_Value'] = (float)$value;
            }
        }
    }

    foreach ($data as $rItemId => $row) {
        $item = RevenueItems::find($rItemId);
        if (!$item) continue;

        $percentage = $item->percentage ?? 0;
        $fixedAmount = $item->fixAmount ?? 0;
        $row['Revenue'] = (($row['Bill_Value'] * $percentage) / 100) + ($row['Qty'] * $fixedAmount);

        RevenueDetails::create([
            'revenueEntry_id' => $revenueEntryId,
            'rItem_id' => $row['rItem_id'],
            'Qty' => $row['Qty'],
            'Bill_Value' => $row['Bill_Value'],
            'Revenue' => $row['Revenue'],
        ]);
    }

    // Handle optional services
    if ($request->has('services')) {
        foreach ($request->input('services') as $service) {
            if (!empty($service['rItem_id']) && ((int)$service['Qty'] > 0 || (float)$service['Bill_Value'] > 0)) {
                $item = RevenueItems::find($service['rItem_id']);
                if (!$item) continue;

                $qty = (int)$service['Qty'];
                $billValue = (float)$service['Bill_Value'];
                $revenue = (($billValue * ($item->percentage ?? 0)) / 100) + ($qty * ($item->fixAmount ?? 0));

                RevenueDetails::create([
                    'revenueEntry_id' => $revenueEntryId,
                    'rItem_id' => $service['rItem_id'],
                    'Qty' => $qty,
                    'Bill_Value' => $billValue,
                    'Revenue' => $revenue,
                ]);
            }
        }
    }

    $msg = $status === 'Pending' ? 'Draft saved successfully.' : 'Submitted successfully.';
    return redirect()->back()->with('success', $msg);
}


}


