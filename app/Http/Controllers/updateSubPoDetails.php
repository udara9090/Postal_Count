<?php

namespace App\Http\Controllers;
use App\Models\RevenueDataEntered;
use App\Models\RevenueDetails;
use App\Models\RevenueItems;
use Illuminate\Http\Request;

class UpdateDetails extends Controller
{
    public function updateSubPoDetails(Request $request, $entryId)
{
    
    // Loop through request data and update revenue details
    foreach ($request->qty as $rItemId => $qty) {
        $billValue = $request->value[$rItemId] ?? 0;

        // Fetch percentage from revenue_items table
        $percentageData = RevenueItems::where('rItem_id', $rItemId)->first();
        if (!$percentageData) {
            continue; // Skip if no percentage data found
        }
        $percentage = $percentageData->percentage;

        // Get service details from revenue_details
        $service = RevenueDetails::where('revenueEntry_id', $entryId)
            ->where('rItem_id', $rItemId)
            ->first();

        if ($service) {
            // Calculate revenue using percentage from RevenueItems
            $revenue = round((($billValue * $percentage) / 100) + ($service->Qty * $service->fixAmount), 2);

            // Update the record
            $service->update([
                'Qty' => $qty,
                'Bill_Value' => $billValue,
                'Revenue' => $revenue,
                'percentage' => $percentage,
            ]);
        } else {
            // Get the fixed amount for the new record
            $serviceDetails = RevenueDetails::where('rItem_id', $rItemId)->first();
            if (!$serviceDetails) {
                continue; // Skip this iteration if service details are missing
            }

            // Calculate revenue for the new record
            $revenue = round((($billValue * $percentage) / 100) + ($service->Qty * $service->fixAmount), 2);

            // Create a new record
            RevenueDetails::create([
                'revenueEntry_id' => $entryId,
                'rItem_id' => $rItemId,
                'Qty' => $qty,
                'Bill_Value' => $billValue,
                'Revenue' => $revenue,
                'percentage' => $percentage, // Use percentage from RevenueItems
                'fixAmount' => $serviceDetails->fixAmount,
            ]);
        }
    }

    return redirect()->back()->with('success', 'Revenue details updated successfully.');
}



}
