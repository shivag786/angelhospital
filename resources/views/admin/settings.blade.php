@extends('admin.layout')
@section('title', 'Site Settings')

@section('content')
<form method="POST" action="{{ route('admin.settings.update') }}">
    @csrf @method('PUT')
    <div class="row g-4">
        <div class="col-xl-6">
            <div class="card-c p-4 h-100">
                <h6 class="mb-3"><i class="fa-solid fa-phone text-accent me-2"></i>Contact</h6>
                <div class="row g-3">
                    <div class="col-md-6"><label class="form-label">Primary phone *</label><input name="phone1" value="{{ old('phone1', $h['phones'][0] ?? '') }}" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Second phone (helpline)</label><input name="phone2" value="{{ old('phone2', $h['phones'][1] ?? '') }}" class="form-control"></div>
                    <div class="col-md-6"><label class="form-label">WhatsApp * <small class="text-muted-c fw-normal">(91 + number)</small></label><input name="whatsapp" value="{{ old('whatsapp', $h['whatsapp']) }}" class="form-control" required></div>
                    <div class="col-md-6"><label class="form-label">Email *</label><input type="email" name="email" value="{{ old('email', $h['email']) }}" class="form-control" required></div>
                    <div class="col-12"><label class="form-label">Address *</label><textarea name="address" rows="2" class="form-control" required>{{ old('address', $h['address']) }}</textarea></div>
                    <div class="col-12"><label class="form-label">Address (Hindi)</label><textarea name="address_hi" rows="2" class="form-control hi">{{ old('address_hi', $h['address_hi']) }}</textarea></div>
                    <div class="col-md-6"><label class="form-label">Doctor's years of experience *</label><input type="number" name="experience_years" value="{{ old('experience_years', $h['doctor']['experience_years']) }}" class="form-control" required></div>
                </div>
            </div>
        </div>
        <div class="col-xl-6">
            <div class="card-c p-4 mb-4">
                <h6 class="mb-3"><i class="fa-regular fa-clock text-accent me-2"></i>Timings</h6>
                @php($timings = old('timings', $h['timings']))
                @for($i = 0; $i < 4; $i++)
                    <div class="row g-2 mb-2">
                        <div class="col-6"><input name="timings[{{ $i }}][days]" value="{{ $timings[$i]['days'] ?? '' }}" class="form-control" placeholder="e.g. Monday - Saturday"></div>
                        <div class="col-6"><input name="timings[{{ $i }}][hours]" value="{{ $timings[$i]['hours'] ?? '' }}" class="form-control" placeholder="e.g. 10:00 AM - 07:00 PM"></div>
                    </div>
                @endfor
                <small class="text-muted-c">Leave a row empty to remove it.</small>
            </div>
            <div class="card-c p-4">
                <h6 class="mb-3"><i class="fa-solid fa-share-nodes text-accent me-2"></i>Social Media Links</h6>
                @foreach(['facebook' => 'fa-facebook-f', 'instagram' => 'fa-instagram', 'youtube' => 'fa-youtube'] as $net => $icon)
                    @php($val = old("social.$net", $h['social'][$net] ?? ''))
                    <div class="input-group mb-2"><span class="input-group-text"><i class="fa-brands {{ $icon }}"></i></span>
                        <input name="social[{{ $net }}]" value="{{ $val === '#' ? '' : $val }}" class="form-control" placeholder="https://..."></div>
                @endforeach
            </div>
        </div>
        <div class="col-12 text-end"><button class="btn btn-primary-c px-5"><i class="fa-solid fa-floppy-disk me-2"></i>Save Settings</button></div>
    </div>
</form>
@endsection
