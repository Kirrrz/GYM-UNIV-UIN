@extends('layouts.app')

@section('title', 'Detail Gym Story')

@section('content')
<h3 class="page-title">{{ $story->title }}</h3>
<div class="card">
    <div class="card-header d-flex justify-content-between">
        {{ $story->student_name }} - {{ $story->nim }}
        <a href="{{ route('gym-stories.index') }}" class="btn btn-outline-secondary btn-sm">Kembali</a>
    </div>
    <div class="card-body">
        <blockquote class="blockquote">"{{ $story->quote }}"</blockquote>
        @if($story->youtube_url)
            <a href="{{ $story->youtube_url }}" target="_blank" class="btn btn-danger"><i class="bi bi-youtube"></i> Buka Video</a>
        @endif
    </div>
</div>
@endsection
