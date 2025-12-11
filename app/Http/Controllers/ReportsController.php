<?php

namespace App\Http\Controllers;

use App\Models\Official;
use App\Models\CurrentSK;
use App\Models\RunningOfficial;
use App\Models\RunningSK;
use Illuminate\Http\Request;

class ReportsController extends Controller
{
    public function index()
    {
        // Fetch all former officials from different categories
        $formerOfficials = Official::where('position', 'like', 'Former%')->get();
        $formerCurrentSKs = CurrentSK::where('position', 'like', 'Former%')->get();
        $formerRunningOfficials = RunningOfficial::where('position', 'like', 'Former%')->get();
        $formerRunningSKs = RunningSK::where('position', 'like', 'Former%')->get();

        return view('admin.reports.index', compact('formerOfficials', 'formerCurrentSKs', 'formerRunningOfficials', 'formerRunningSKs'));
    }
}
