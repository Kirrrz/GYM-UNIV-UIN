<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublicMemberController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => 'required|string|max:150',
            'nim' => 'required|string|max:30|unique:members,nim',
            'status' => 'required|in:mahasiswa,dosen,tendik,umum',
            'phone' => 'required|string|max:30',
            'email' => 'required|email|max:150',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'birth_date' => 'required|date',
            'address' => 'required|string|max:500',
            'package' => 'required|in:harian,bulanan',
            'registration_type' => 'required|in:baru,renewal',
            'duration' => 'required|in:1 hari,1 bulan,3 bulan,6 bulan',
            'payment_method' => 'required|in:QRIS,Transfer Bank,E-Wallet,Tunai',
            'notes' => 'nullable|string|max:1000',
        ]);

        if ($data['package'] === 'harian') {
            $data['duration'] = '1 hari';
        } elseif ($data['duration'] === '1 hari') {
            $data['duration'] = '1 bulan';
        }

        $joinedAt = now()->toDateString();

        $data['user_id'] = auth()->id();
        $data['member_code'] = 'GYM-' . now()->format('YmdHis');
        $data['price'] = Member::priceFor($data['package'], $data['registration_type'], $data['duration']);
        $data['joined_at'] = $joinedAt;
        $data['expires_at'] = Member::expiresAtFrom($joinedAt, $data['duration'])->toDateString();
        $data['is_active'] = false;
        $data['payment_status'] = 'Menunggu Verifikasi';
        $data['payment_proof'] = null;
        $data['admin_note'] = 'Silakan unggah bukti pembayaran agar admin dapat memverifikasi.';
        $data['notes'] = ($data['notes'] ?? null) ?: 'Pendaftaran dari landing page. Menunggu validasi pembayaran.';

        $member = Member::create($data);

        $accessible = session('accessible_member_ids', []);
        $accessible[] = $member->id;
        session(['accessible_member_ids' => array_values(array_unique($accessible))]);

        return redirect()->route('public.payment', $member)->withSuccess('Pendaftaran berhasil. Silakan unggah bukti pembayaran.');
    }
}
