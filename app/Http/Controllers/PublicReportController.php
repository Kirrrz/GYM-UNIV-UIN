<?php

namespace App\Http\Controllers;

use App\Models\LostFoundReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublicReportController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'reporter_name' => 'required|string|max:150',
            'nim' => 'nullable|string|max:30',
            'report_type' => 'required|in:barang_hilang,maintenance_alat',
            'item_name' => 'required|string|max:150',
            'last_location' => 'required|string|max:150',
            'description' => 'required|string|max:1000',
            'priority' => 'required|in:rendah,normal,tinggi,darurat',
        ]);

        $data['status'] = 'terbuka';
        $data['reported_at'] = now();
        LostFoundReport::create($data);

        return redirect('/#pengaduan')->withSuccess('Pengaduan berhasil dikirim ke admin gym.');
    }
}
