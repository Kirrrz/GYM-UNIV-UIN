<?php

namespace App\Http\Controllers;

use App\Models\GymVisit;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GymVisitController extends Controller
{
    public function index(): View
    {
        return view('visits.index', [
            'activeVisits' => GymVisit::with('member')->active()->latest('checked_in_at')->get(),
            'history' => GymVisit::with('member')->whereNotNull('checked_out_at')->latest('checked_out_at')->paginate(8),
            'activeMembers' => Member::where('is_active', true)->orderBy('name')->get(['id', 'name', 'nim', 'member_code']),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'member_id' => 'nullable|exists:members,id',
            'visitor_name' => 'required_without:member_id|nullable|string|max:150',
            'nim' => 'nullable|string|max:30',
            'notes' => 'nullable|string|max:150',
        ]);

        if (! empty($data['member_id'])) {
            $member = Member::findOrFail($data['member_id']);
            if (! $member->is_active) {
                return back()->withErrors(['member_id' => 'Membership member ini belum aktif.']);
            }
            $data['visitor_name'] = $member->name;
            $data['nim'] = $member->nim;
        } elseif (! empty($data['nim'])) {
            $matched = Member::where('nim', $data['nim'])->first();
            if ($matched) {
                $data['member_id'] = $matched->id;
            }
        }

        $data['checked_in_at'] = now();
        GymVisit::create($data);

        return back()->withSuccess('Check-in pengunjung berhasil ditambahkan.');
    }

    public function checkout(GymVisit $visit): RedirectResponse
    {
        $visit->update(['checked_out_at' => now()]);

        return back()->withSuccess('Pengunjung berhasil check-out.');
    }

    public function destroy(GymVisit $visit): RedirectResponse
    {
        $visit->delete();

        return back()->withSuccess('Data kunjungan berhasil dihapus.');
    }
}
