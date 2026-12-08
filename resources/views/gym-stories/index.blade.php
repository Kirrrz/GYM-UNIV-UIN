@extends('layouts.app')

@section('title', 'Gym Story')

@section('content')
<div class="d-flex justify-content-between align-items-center">
    <h3 class="page-title">UIN Gym Story</h3>
    <a href="{{ route('gym-stories.create') }}" class="btn btn-success"><i class="bi bi-plus-circle"></i> Tambah Cerita</a>
</div>

<div class="row g-3">
    @forelse($stories as $story)
        <div class="col-md-6 col-xl-4">
            <div class="card h-100">
                <div class="card-body">
                    <span class="badge bg-{{ $story->is_published ? 'success' : 'secondary' }} mb-2">{{ $story->is_published ? 'Published' : 'Draft' }}</span>
                    <h5 class="fw-bold">{{ $story->title }}</h5>
                    <p class="text-muted">"{{ $story->quote }}"</p>
                    <div class="small mb-3">{{ $story->student_name }} - {{ $story->nim }}</div>
                    <form action="{{ route('gym-stories.destroy', $story) }}" method="post" class="d-flex gap-1">
                        @csrf
                        @method('DELETE')
                        <a href="{{ route('gym-stories.show', $story) }}" class="btn btn-warning btn-sm">Detail</a>
                        <a href="{{ route('gym-stories.edit', $story) }}" class="btn btn-primary btn-sm">Edit</a>
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus cerita ini?')">Hapus</button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-info">Belum ada Gym Story.</div></div>
    @endforelse
</div>
<div class="mt-3">{{ $stories->links() }}</div>
@endsection
