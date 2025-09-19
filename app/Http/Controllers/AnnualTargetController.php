<?php

namespace App\Http\Controllers;
use App\Models\AnnualTarget;
use App\Models\Divsuprtnds;
use App\Models\Locations;
use Carbon\Carbon;

use Illuminate\Http\Request;

class AnnualTargetController extends Controller
{
     public function index()
{
    $dsId = 19;
    $year = Carbon::now()->year;

    $dsOfficeName = Divsuprtnds::where('divsuprtnd_id', $dsId)->value('divsuprtnd_name');

    // Get all post offices under this DS, with their control office relationship
    $postOffices = Locations::where('divsup_id', $dsId)
        ->with('controlOffice') // custom relationship
        ->get()
        ->groupBy('control_postoffice_id'); // Group by control office ID

    // Get all location IDs (flattened)
    $allPostOfficeIds = $postOffices->flatten()->pluck('location_id');

    $targets = AnnualTarget::whereIn('post_office_id', $allPostOfficeIds)
        ->where('year', $year)
        ->get()
        ->keyBy('post_office_id');

    return view('dsOffice.annualTargets', compact('postOffices', 'targets', 'year', 'dsOfficeName'));
}

    public function store(Request $request)
    {
        $year = Carbon::now()->year;

        foreach ($request->targets as $postOfficeId => $value) {

// dd([
//         'post_office_id' => $postOfficeId,
//         'year' => $year,
//         'target_value' => $value
//     ]);


            AnnualTarget::updateOrCreate(
                ['post_office_id' => $postOfficeId, 'year' => $year],
                ['target_value' => $value]   
            );
           
        }

        return redirect()->back()->with('success', 'Targets updated successfully.');
    }
}
