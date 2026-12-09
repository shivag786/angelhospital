@extends('admin.layout')
@section('title', $article->exists ? 'Edit Article' : 'New Article')

@section('content')
<form method="POST" action="{{ $article->exists ? route('admin.articles.update', $article) : route('admin.articles.store') }}">
    @csrf @if($article->exists) @method('PUT') @endif
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card-c p-4">
                <label class="form-label">Title *</label>
                <input name="title" value="{{ old('title', $article->title) }}" class="form-control form-control-lg mb-3" required>
                <label class="form-label">Short summary (shown on cards) *</label>
                <textarea name="excerpt" rows="2" maxlength="400" class="form-control mb-3" required>{{ old('excerpt', $article->excerpt) }}</textarea>
                <label class="form-label d-flex justify-content-between">Article body *
                    <small class="text-muted-c fw-normal">Markdown: <code>### Heading</code>, <code>**bold**</code>, <code>- list item</code>, <code>&gt; quote</code></small></label>
                <textarea name="body" rows="22" class="form-control font-monospace" style="font-size:.88rem" required>{{ old('body', $article->body) }}</textarea>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card-c p-4 mb-4">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_published" value="1" id="pub" @checked(old('is_published', $article->is_published))>
                    <label class="form-check-label fw-semibold" for="pub">Published</label>
                </div>
                <label class="form-label">Publish date</label>
                <input type="datetime-local" name="published_at" value="{{ old('published_at', $article->published_at?->format('Y-m-d\TH:i')) }}" class="form-control mb-1">
                <small class="text-muted-c d-block mb-3">Leave empty to publish now. A future date schedules it.</small>
                <button class="btn btn-primary-c w-100 py-2"><i class="fa-solid fa-floppy-disk me-1"></i> Save Article</button>
            </div>
            <div class="card-c p-4">
                <label class="form-label">Category *</label>
                <select name="category" class="form-select mb-3">@foreach($categories as $c)<option @selected(old('category', $article->category) === $c)>{{ $c }}</option>@endforeach</select>
                <label class="form-label">Related speciality</label>
                <select name="speciality_id" class="form-select mb-3"><option value="">None</option>
                    @foreach($specialities as $s)<option value="{{ $s->id }}" @selected(old('speciality_id', $article->speciality_id) == $s->id)>{{ $s->name }}</option>@endforeach</select>
                <label class="form-label">Icon <small class="text-muted-c fw-normal">(Font Awesome name)</small></label>
                <div class="input-group mb-3"><span class="input-group-text"><i class="fa-solid {{ $article->icon }}"></i></span><input name="icon" value="{{ old('icon', $article->icon) }}" class="form-control" placeholder="fa-notes-medical"></div>
                <label class="form-label">URL slug</label>
                <input name="slug" value="{{ old('slug', $article->slug) }}" class="form-control" placeholder="auto from title">
            </div>
        </div>
    </div>
</form>
@endsection
