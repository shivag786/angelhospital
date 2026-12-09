@extends('admin.layout')
@section('title', $speciality->exists ? 'Edit Speciality' : 'Add Speciality')

@section('content')
<form method="POST" action="{{ $speciality->exists ? route('admin.specialities.update', $speciality) : route('admin.specialities.store') }}">
    @csrf @if($speciality->exists) @method('PUT') @endif
    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card-c p-4">
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Name *</label><input name="name" value="{{ old('name', $speciality->name) }}" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Name in Hindi</label><input name="name_hi" value="{{ old('name_hi', $speciality->name_hi) }}" class="form-control hi"></div>
                    <div class="col-12"><label class="form-label">Short description * <small class="text-muted-c fw-normal">(cards, max 300 characters)</small></label>
                        <textarea name="short_description" rows="2" maxlength="300" class="form-control" required>{{ old('short_description', $speciality->short_description) }}</textarea></div>
                    <div class="col-12"><label class="form-label">Full description *</label>
                        <textarea name="description" rows="6" class="form-control" required>{{ old('description', $speciality->description) }}</textarea></div>
                    <div class="col-md-6"><label class="form-label">Treatments & procedures <small class="text-muted-c fw-normal">(one per line)</small></label>
                        <textarea name="treatments" rows="8" class="form-control">{{ old('treatments', implode("\n", $speciality->treatments ?? [])) }}</textarea></div>
                    <div class="col-md-6"><label class="form-label">Symptoms to watch for <small class="text-muted-c fw-normal">(one per line)</small></label>
                        <textarea name="symptoms" rows="8" class="form-control">{{ old('symptoms', implode("\n", $speciality->symptoms ?? [])) }}</textarea></div>
                </div>
            </div>
        </div>
        <div class="col-xl-4">
            <div class="card-c p-4">
                <div class="form-check form-switch mb-3">
                    <input class="form-check-input" type="checkbox" name="is_active" value="1" id="act" @checked(old('is_active', $speciality->is_active))>
                    <label class="form-check-label fw-semibold" for="act">Show on website</label>
                </div>
                <label class="form-label">Icon * <small class="text-muted-c fw-normal">(Font Awesome, e.g. fa-lungs)</small></label>
                <div class="input-group mb-3"><span class="input-group-text"><i class="fa-solid {{ $speciality->icon }}"></i></span><input name="icon" value="{{ old('icon', $speciality->icon) }}" class="form-control" required></div>
                <label class="form-label">Display order *</label>
                <input type="number" name="sort_order" value="{{ old('sort_order', $speciality->sort_order) }}" min="0" class="form-control mb-3" required>
                <label class="form-label">URL slug</label>
                <input name="slug" value="{{ old('slug', $speciality->slug) }}" class="form-control mb-4" placeholder="auto from name">
                <button class="btn btn-primary-c w-100 py-2"><i class="fa-solid fa-floppy-disk me-1"></i> Save</button>
            </div>
        </div>
    </div>
</form>
@endsection
