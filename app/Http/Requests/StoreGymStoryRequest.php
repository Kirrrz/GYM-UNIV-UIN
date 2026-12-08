<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreGymStoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'student_name' => 'required|string|max:150',
            'nim' => 'required|string|max:30',
            'title' => 'required|string|max:150',
            'quote' => 'required|string|max:500',
            'youtube_url' => 'nullable|url|max:255',
            'is_published' => 'nullable|boolean',
        ];
    }
}
