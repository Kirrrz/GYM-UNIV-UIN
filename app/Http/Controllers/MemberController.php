<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMemberRequest;
use App\Http\Requests\UpdateMemberRequest;
use App\Models\Member;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(): View
    {
        return view('members.index', [
            'members' => Member::latest()->paginate(8),
        ]);
    }

    public function create(): View
    {
        return view('members.create', [
            'memberCode' => 'GYM-' . now()->format('YmdHis'),
        ]);
    }

    public function store(StoreMemberRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['price'] = Member::priceFor($data['package'], $data['registration_type'], $data['duration']);
        $data['expires_at'] = Member::expiresAtFrom($data['joined_at'], $data['duration'])->toDateString();
        $data['is_active'] = $request->boolean('is_active');

        Member::create($data);

        return redirect()->route('members.index')->withSuccess('Data member berhasil ditambahkan.');
    }

    public function show(Member $member): View
    {
        return view('members.show', compact('member'));
    }

    public function payment(Member $member): View
    {
        $this->authorizeMemberAccess($member);

        return view('members.payment', [
            'member' => $member,
            'transactions' => $this->transactions($member),
        ]);
    }

    public function receipt(Member $member): View
    {
        $this->authorizeMemberAccess($member);

        return view('members.receipt', compact('member'));
    }

    public function uploadProof(Request $request, Member $member): RedirectResponse
    {
        $this->authorizeMemberAccess($member);

        $request->validate([
            'proof_file' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'proof_file.required' => 'Pilih file gambar bukti pembayaran terlebih dahulu.',
            'proof_file.image' => 'Bukti pembayaran harus berupa file gambar.',
            'proof_file.max' => 'Ukuran file maksimal 2 MB.',
        ]);

        if ($member->payment_proof && str_starts_with($member->payment_proof, 'payment-proofs/')) {
            Storage::disk('public')->delete($member->payment_proof);
        }

        $path = $request->file('proof_file')->store('payment-proofs', 'public');

        $member->update([
            'payment_proof' => $path,
            'payment_status' => 'Menunggu Verifikasi',
            'paid_at' => now()->toDateString(),
            'admin_note' => 'Bukti pembayaran telah diunggah dan sedang menunggu verifikasi admin.',
        ]);

        return back()->withSuccess('Bukti pembayaran berhasil diunggah. Menunggu verifikasi admin.');
    }

    public function verifyPayment(Request $request, Member $member): RedirectResponse
    {
        $data = $request->validate([
            'decision' => 'required|in:approve,reject',
            'admin_note' => 'nullable|string|max:500',
        ]);

        if ($data['decision'] === 'approve') {
            $member->update([
                'payment_status' => 'Lunas',
                'is_active' => true,
                'paid_at' => $member->paid_at ?? now()->toDateString(),
                'admin_note' => $data['admin_note'] ?: 'Pembayaran terverifikasi oleh admin.',
            ]);

            return back()->withSuccess('Pembayaran disetujui dan membership diaktifkan.');
        }

        $member->update([
            'payment_status' => 'Ditolak',
            'is_active' => false,
            'admin_note' => $data['admin_note'] ?: 'Bukti pembayaran ditolak. Silakan unggah ulang bukti yang valid.',
        ]);

        return back()->withWarning('Pembayaran ditolak. Member diminta mengunggah ulang bukti.');
    }

    private function authorizeMemberAccess(Member $member): void
    {
        $user = auth()->user();

        if ($user && ($user->isAdmin() || $member->user_id === $user->id || ($member->email && $member->email === $user->email))) {
            return;
        }

        if (request()->hasValidSignature()) {
            return;
        }

        $accessible = session('accessible_member_ids', []);
        if (in_array($member->id, $accessible, true)) {
            return;
        }

        abort(403, 'Anda tidak memiliki akses ke data pembayaran member ini.');
    }

    private function transactions(Member $member): array
    {
        return [
            ['date' => $member->joined_at?->format('d M Y') ?? now()->format('d M Y'), 'activity' => 'Pendaftaran membership', 'status' => 'Selesai', 'amount' => $member->price],
            ['date' => $member->paid_at?->format('d M Y') ?? now()->format('d M Y'), 'activity' => 'Pembayaran ' . ucfirst($member->payment_method ?? 'QRIS'), 'status' => $member->payment_status ?? 'Menunggu Verifikasi', 'amount' => $member->price],
            ['date' => $member->expires_at?->format('d M Y') ?? now()->addMonth()->format('d M Y'), 'activity' => 'Masa berlaku hingga', 'status' => $member->is_active ? 'Aktif' : 'Menunggu Validasi', 'amount' => 0],
        ];
    }

    public function edit(Member $member): View
    {
        return view('members.edit', compact('member'));
    }

    public function update(UpdateMemberRequest $request, Member $member): RedirectResponse
    {
        $data = $request->validated();
        $data['price'] = Member::priceFor($data['package'], $data['registration_type'], $data['duration']);
        $data['expires_at'] = Member::expiresAtFrom($data['joined_at'], $data['duration'])->toDateString();
        $data['is_active'] = $request->boolean('is_active');

        $member->update($data);

        return redirect()->route('members.index')->withSuccess('Data member berhasil diperbarui.');
    }

    public function destroy(Member $member): RedirectResponse
    {
        if ($member->payment_proof && str_starts_with($member->payment_proof, 'payment-proofs/')) {
            Storage::disk('public')->delete($member->payment_proof);
        }

        $member->delete();

        return redirect()->route('members.index')->withSuccess('Data member berhasil dihapus.');
    }
}
