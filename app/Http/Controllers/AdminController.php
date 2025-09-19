<?php

namespace App\Http\Controllers;
use App\Models\ExpenseItems;
use App\Models\Regacts;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    //
    public function create()
{
    // Get all expense items (IDs 1 to 87 or whatever you want)
    $expenseItems = ExpenseItems::select('expenseItem_id', 'item_Name', 'object_code', 'sub_object_code')->get();

    // 🔹 Fetch all Reg Offices
    $regOffices = Regacts::all(['id', 'name']);

    $currentYear = now()->year; 
    // Get existing budget allocation data from the database
    $allocations = DB::table('budget_allocations')->get();

    // Prepare arrays for quick lookup in the blade view
    $budgetData = $allocations->pluck('budget', 'expenseItem_id')->toArray();
    $fr66Data = $allocations->pluck('fr66', 'expenseItem_id')->toArray();
    $additionalData = $allocations->pluck('additional_allocation', 'expenseItem_id')->toArray();
    $totalData = $allocations->pluck('total_allocation', 'expenseItem_id')->toArray();

    return view('budgetAllocation', compact(
        'expenseItems',
        'budgetData',
        'fr66Data',
        'additionalData',
        'totalData',
        'currentYear',
        'regOffices' 
    ));
}



public function storeBudget(Request $request)
{
    // Basic validation (you can expand this as needed)
    $request->validate([
        'regact_id' => 'required|exists:regacts,id',
        'budget' => 'required|array',
    ]);

    foreach ($request->budget as $id => $budgetValue) {
        $existingRecord = DB::table('budget_allocations')
            ->where('expenseItem_id', $id)
            ->where('regact_id', $request->regact_id) // Ensure uniqueness per regact + item
            ->first();

        $budget = $budgetValue ?? 0;
        $fr66 = $request->fr66[$id] ?? 0;
        $additional = $request->additional[$id] ?? 0;
        $year = $request->year[$id] ?? now()->year;

        $data = [
            'regact_id' => $request->regact_id,
            'budget' => $budget,
            'fr66' => $fr66,
            'additional_allocation' => $additional,
            'total_allocation' => $budget + $fr66 + $additional,
            'year' => $year,
            'updated_at' => now(),
        ];

        if ($existingRecord) {
            // Update the record if it exists
            DB::table('budget_allocations')
                ->where('expenseItem_id', $id)
                ->where('regact_id', $request->regact_id)
                ->update($data);
        } else {
            // Insert new record
            $data['expenseItem_id'] = $id;
            $data['created_at'] = now();
            DB::table('budget_allocations')->insert($data);
        }
    }

    return redirect()->back()->with('success', 'Budget allocations saved/updated successfully.');
}


// public function editBudget()
// {
//     // Load all expense items
//     $expenseItems = ExpenseItems::select('expenseItem_id', 'item_Name', 'object_code', 'sub_object_code')->get();

//     // Fetch current allocations
//     $budgetData = DB::table('budget_allocations')
//         ->pluck('budget', 'expenseItem_id')
//         ->toArray();

//     $fr66Data = DB::table('budget_allocations')
//         ->pluck('fr66', 'expenseItem_id')
//         ->toArray();

//     $additionalData = DB::table('budget_allocations')
//         ->pluck('additional_allocation', 'expenseItem_id')
//         ->toArray();

//     $totalData = DB::table('budget_allocations')
//         ->pluck('total_allocation', 'expenseItem_id')
//         ->toArray();

//     return view('budgetAllocation', compact('expenseItems', 'budgetData', 'fr66Data', 'additionalData', 'totalData'));
// }

// public function updateBudget(Request $request)
// {
//     foreach ($request->budget as $id => $budget) {
//         // Check if record exists
//         $exists = DB::table('budget_allocations')->where('expenseItem_id', $id)->exists();

//         if ($exists) {
//             DB::table('budget_allocations')
//                 ->where('expenseItem_id', $id)
//                 ->update([
//                     'budget' => $budget ?? 0,
//                     'fr66' => $request->fr66[$id] ?? 0,
//                     'additional_allocation' => $request->additional[$id] ?? 0,
//                     'total_allocation' => $request->total[$id] ?? (
//                         ($budget ?? 0) + ($request->fr66[$id] ?? 0) + ($request->additional[$id] ?? 0)
//                     ),
//                     'updated_at' => now(),
//                 ]);
//         }
//  }

//     return redirect()->back()->with('success', 'Budget allocations updated successfully.');



}




