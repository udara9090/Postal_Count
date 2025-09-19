<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\RevenueDataEntered;
use App\Models\RevenueDetails;

class DeleteDetails extends Controller
{

public function delete($id)
{
    try {
        // Find and delete the record by ID
        $record = RevenueDataEntered::findOrFail($id);
        $record->delete();

        // Redirect to subPoReport with success message
        return redirect()->route('subpo.entries')->with('success', 'Record deleted successfully.');
    } catch (\Exception $e) {
        // Redirect back with error message
        return redirect()->back()->with('error', 'Failed to delete the record. ' . $e->getMessage());
    }
}

}
