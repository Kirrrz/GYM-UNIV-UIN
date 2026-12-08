@csrf

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Mahasiswa</label>
        <input type="text" name="student_name" class="form-control" value="{{ old('student_name', $story->student_name ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">NIM</label>
        <input type="text" name="nim" class="form-control" value="{{ old('nim', $story->nim ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">Judul Cerita</label>
        <input type="text" name="title" class="form-control" value="{{ old('title', $story->title ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label">URL YouTube</label>
        <input type="url" name="youtube_url" class="form-control" value="{{ old('youtube_url', $story->youtube_url ?? '') }}">
    </div>
    <div class="col-md-12">
        <label class="form-label">Kutipan Motivasi</label>
        <textarea name="quote" class="form-control" rows="4" required>{{ old('quote', $story->quote ?? '') }}</textarea>
    </div>
    <div class="col-md-12">
        <input type="hidden" name="is_published" value="0">
        <div class="form-check form-switch">
            <input class="form-check-input" type="checkbox" name="is_published" value="1" id="is_published" @checked(old('is_published', $story->is_published ?? true))>
            <label class="form-check-label" for="is_published">Publikasikan cerita</label>
        </div>
    </div>
</div>
