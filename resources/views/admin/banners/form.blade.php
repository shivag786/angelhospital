@extends('admin.layout')
@section('title', $banner->exists ? 'Edit Banner' : 'New Banner')

@section('content')
<form method="POST" enctype="multipart/form-data" action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}">
    @csrf @if($banner->exists) @method('PUT') @endif
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card-c p-4">
                <label class="form-label" for="image">Banner image {{ $banner->exists ? '' : '*' }}</label>
                <img id="preview" src="{{ $banner->exists ? $banner->imageUrl() : '' }}" alt="" class="w-100 rounded-4 mb-3 {{ $banner->exists ? '' : 'd-none' }}" style="max-height:320px;object-fit:contain;background:var(--bg-soft)">
                <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp" class="form-control mb-1" @required(! $banner->exists)>
                <small class="text-muted-c d-block mb-3">Wide photo recommended, about 1920 x 820 px. JPG, PNG or WebP, up to 5 MB.{{ $banner->exists ? ' Leave empty to keep the current image.' : '' }}</small>

                <label class="form-label" for="title">Heading</label>
                <input name="title" id="title" value="{{ old('title', $banner->title) }}" maxlength="120" class="form-control form-control-lg mb-1">
                <small class="text-muted-c d-block mb-3">Leave the heading and label empty if the image already contains its own text.</small>

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="badge_text">Label text</label>
                        <input name="badge_text" id="badge_text" value="{{ old('badge_text', $banner->badge_text) }}" maxlength="80" class="form-control" placeholder="Gwalior is">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="badge_highlight">Label text in bold</label>
                        <input name="badge_highlight" id="badge_highlight" value="{{ old('badge_highlight', $banner->badge_highlight) }}" maxlength="40" class="form-control" placeholder="OPEN NOW.">
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card-c p-4">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="active" @checked($errors->any() ? old('is_active') : $banner->is_active)>
                    <label class="form-check-label fw-semibold" for="active">Show on homepage</label>
                </div>
                <label class="form-label" for="sort_order">Order *</label>
                <input type="number" min="0" max="9999" name="sort_order" id="sort_order" value="{{ old('sort_order', $banner->sort_order) }}" class="form-control mb-3" required>
                <label class="form-label" for="image_position">Keep visible when cropped</label>
                <select name="image_position" id="image_position" class="form-select mb-3">
                    @foreach(\App\Models\Banner::IMAGE_POSITIONS as $position)<option value="{{ $position }}" @selected(old('image_position', $banner->image_position) === $position)>{{ ucfirst($position) }} of image</option>@endforeach
                </select>
                <label class="form-label" for="link_url">Link when clicked</label>
                <input name="link_url" id="link_url" value="{{ old('link_url', $banner->link_url) }}" maxlength="255" class="form-control mb-1" placeholder="/book-appointment">
                <small class="text-muted-c d-block mb-3">Optional.</small>
                <button class="btn btn-primary-c w-100 py-2"><i class="fa-solid fa-floppy-disk me-1"></i> Save Banner</button>
            </div>
        </div>
    </div>
</form>
<script>
    document.getElementById('image').addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const preview = document.getElementById('preview');
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('d-none');
    });
</script>
@endsection
