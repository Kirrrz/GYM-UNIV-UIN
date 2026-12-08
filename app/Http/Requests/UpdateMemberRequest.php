<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMemberRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'member_code' => 'required|string|max:50|unique:members,member_code,' . $this->member->id,
            'name' => 'required|string|max:150',
            'nim' => 'required|string|max:30|unique:members,nim,' . $this->member->id,
            'status' => 'required|in:mahasiswa,dosen,tendik,umum',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150',
            'gender' => 'nullable|in:Laki-laki,Perempuan',
            'birth_date' => 'nullable|date',
            'address' => 'nullable|string',
            'package' => 'required|in:harian,bulanan',
            'registration_type' => 'required|in:baru,renewal',
            'duration' => 'required|string|max:50',
            'payment_method' => 'required|string|max:50',
            'payment_status' => 'nullable|string|max:50',
            'paid_at' => 'nullable|date',
            'payment_proof' => 'nullable|string|max:255',
            'admin_note' => 'nullable|string',
            'joined_at' => 'required|date',
            'is_active' => 'nullable|boolean',
            'notes' => 'nullable|string',
        ];
    }
}
