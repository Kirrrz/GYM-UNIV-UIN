<?php

namespace App\Http\Controllers;

use App\Models\GymStory;
use App\Models\GymVisit;
use App\Models\LostFoundReport;
use App\Models\Member;
use Illuminate\View\View;

class LandingController extends Controller
{
    public function __invoke(): View
    {
        return view('welcome', [
            'currentGymCount' => GymVisit::active()->count(),
            'memberCount' => Member::where('is_active', true)->count(),
            'stories' => GymStory::where('is_published', true)->latest()->take(3)->get(),
            'latestReports' => LostFoundReport::latest()->take(4)->get(),
        ]);
    }
}
