<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGymStoryRequest;
use App\Http\Requests\UpdateGymStoryRequest;
use App\Models\GymStory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GymStoryController extends Controller
{
    public function index(): View
    {
        return view('gym-stories.index', [
            'stories' => GymStory::latest()->paginate(8),
        ]);
    }

    public function create(): View
    {
        return view('gym-stories.create');
    }

    public function store(StoreGymStoryRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');

        GymStory::create($data);

        return redirect()->route('gym-stories.index')->withSuccess('Gym Story berhasil ditambahkan.');
    }

    public function show(GymStory $gym_story): View
    {
        return view('gym-stories.show', ['story' => $gym_story]);
    }

    public function edit(GymStory $gym_story): View
    {
        return view('gym-stories.edit', ['story' => $gym_story]);
    }

    public function update(UpdateGymStoryRequest $request, GymStory $gym_story): RedirectResponse
    {
        $data = $request->validated();
        $data['is_published'] = $request->boolean('is_published');
        $gym_story->update($data);

        return redirect()->route('gym-stories.index')->withSuccess('Gym Story berhasil diperbarui.');
    }

    public function destroy(GymStory $gym_story): RedirectResponse
    {
        $gym_story->delete();

        return redirect()->route('gym-stories.index')->withSuccess('Gym Story berhasil dihapus.');
    }
}
