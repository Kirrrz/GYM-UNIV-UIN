<?php

namespace App\Http\Controllers;

use App\Models\BmiRecord;
use App\Models\GymStory;
use App\Models\GymVisit;
use App\Models\LostFoundReport;
use App\Models\Member;
use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function __invoke(): View
    {
        $user = auth()->user();

        $member = Member::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->latest()
            ->first();

        $bmiRecords = BmiRecord::where('user_id', $user->id)
            ->latest()
            ->take(6)
            ->get()
            ->reverse()
            ->values();

        return view('user.dashboard', [
            'currentGymCount' => GymVisit::active()->count(),
            'stories' => GymStory::where('is_published', true)->latest()->take(3)->get(),
            'reports' => LostFoundReport::latest()->take(5)->get(),
            'member' => $member,
            'bmiLabels' => $bmiRecords->map(fn (BmiRecord $r) => $r->created_at->format('d M'))->all(),
            'bmiValues' => $bmiRecords->pluck('bmi')->all(),
        ]);
    }
}
