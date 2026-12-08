<?php

namespace App\Http\Controllers;

use App\Models\GymStory;
use App\Models\LostFoundReport;
use App\Models\Member;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $members = Member::all();

        // Pendapatan berdasarkan 4 bulan terakhir (atau 4 minggu terakhir) dari database
        $revenueLabels = [];
        $revenueData = [];
        for ($i = 3; $i >= 0; $i--) {
            $month = now()->subMonths($i);
            $revenueLabels[] = $month->translatedFormat('M Y');
            $revenueData[] = (int) $members
                ->filter(fn (Member $m) => $m->payment_status === 'Lunas' && ($m->paid_at ?? $m->joined_at)?->format('Y-m') === $month->format('Y-m'))
                ->sum('price');
        }

        $packageChart = [
            'Harian' => $members->where('package', 'harian')->count(),
            'Bulanan (1 bln)' => $members->where('package', 'bulanan')->where('duration', '!=', '3 bulan')->where('duration', '!=', '6 bulan')->count(),
            'Paket 3-6 Bulan' => $members->whereIn('duration', ['3 bulan', '6 bulan'])->count(),
        ];

        $statusChart = [
            'Lunas' => $members->where('payment_status', 'Lunas')->count(),
            'Menunggu' => $members->where('payment_status', 'Menunggu Verifikasi')->count(),
            'Belum Bayar' => $members->where('payment_status', 'Belum Bayar')->count(),
            'Ditolak' => $members->where('payment_status', 'Ditolak')->count(),
        ];

        return view('dashboard', [
            'totalMembers' => $members->count(),
            'activeMembers' => $members->where('is_active', true)->count(),
            'monthlyMembers' => $members->where('package', 'bulanan')->count(),
            'lostReports' => LostFoundReport::where('status', 'terbuka')->count(),
            'pendingVerifications' => $members->where('payment_status', 'Menunggu Verifikasi')->count(),
            'latestMembers' => Member::latest()->take(5)->get(),
            'latestStories' => GymStory::latest()->take(3)->get(),
            'latestReports' => LostFoundReport::latest()->take(5)->get(),
            'revenueLabels' => $revenueLabels,
            'revenueData' => $revenueData,
            'packageChart' => $packageChart,
            'statusChart' => $statusChart,
        ]);
    }
}
