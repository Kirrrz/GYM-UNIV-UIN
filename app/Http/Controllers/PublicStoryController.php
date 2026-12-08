<?php

namespace App\Http\Controllers;

use App\Models\GymStory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class PublicStoryController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'student_name' => 'required|string|max:150',
            'nim' => 'nullable|string|max:30',
            'title' => 'required|string|max:150',
            'quote' => 'required|string|max:1000',
            'youtube_url' => 'nullable|url|max:255',
        ]);

        $data['is_published'] = false;
        GymStory::create($data);

        return redirect('/#story')->withSuccess('Kisahmu berhasil dikirim dan menunggu review admin untuk dipublikasikan.');
    }
}
