<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLostFoundReportRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'reporter_name' => 'required|string|max:150',
            'nim' => 'nullable|string|max:30',
            'report_type' => 'required|in:barang_hilang,maintenance_alat',
            'item_name' => 'required|string|max:150',
            'last_location' => 'required|string|max:150',
            'description' => 'required|string|max:1000',
            'status' => 'required|in:terbuka,diproses,selesai',
            'priority' => 'required|in:rendah,normal,tinggi,darurat',
            'reported_at' => 'required|date',
        ];
    }
}
