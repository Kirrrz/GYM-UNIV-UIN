<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLostFoundReportRequest;
use App\Http\Requests\UpdateLostFoundReportRequest;
use App\Models\LostFoundReport;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LostFoundReportController extends Controller
{
    public function index(): View
    {
        return view('lost-found.index', [
            'reports' => LostFoundReport::latest()->paginate(8),
        ]);
    }

    public function create(): View
    {
        return view('lost-found.create');
    }

    public function store(StoreLostFoundReportRequest $request): RedirectResponse
    {
        LostFoundReport::create($request->validated());

        return redirect()->route('lost-found.index')->withSuccess('Laporan barang berhasil ditambahkan.');
    }

    public function show(LostFoundReport $lost_found_report): View
    {
        return view('lost-found.show', ['report' => $lost_found_report]);
    }

    public function edit(LostFoundReport $lost_found_report): View
    {
        return view('lost-found.edit', ['report' => $lost_found_report]);
    }

    public function update(UpdateLostFoundReportRequest $request, LostFoundReport $lost_found_report): RedirectResponse
    {
        $lost_found_report->update($request->validated());

        return redirect()->route('lost-found.index')->withSuccess('Laporan barang berhasil diperbarui.');
    }

    public function destroy(LostFoundReport $lost_found_report): RedirectResponse
    {
        $lost_found_report->delete();

        return redirect()->route('lost-found.index')->withSuccess('Laporan barang berhasil dihapus.');
    }
}
