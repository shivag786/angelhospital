{{-- Reusable appointment form. Needs: $specialities, optional $selected (speciality id), $compact --}}
<form action="{{ route('appointment.store') }}" method="POST" data-once novalidate>
    @csrf
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Patient Name *</label>
            <div class="input-icon"><i class="fa-regular fa-user"></i>
                <input type="text" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Full name" required></div>
        </div>
        <div class="col-md-6">
            <label class="form-label">Mobile Number *</label>
            <div class="input-icon"><i class="fa-solid fa-mobile-screen"></i>
                <input type="tel" name="phone" class="form-control @error('phone') is-invalid @enderror" value="{{ old('phone') }}" placeholder="10-digit mobile" maxlength="14" required></div>
        </div>
        @unless($compact ?? false)
        <div class="col-md-6">
            <label class="form-label">Email</label>
            <div class="input-icon"><i class="fa-regular fa-envelope"></i>
                <input type="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Optional"></div>
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label">Age</label>
            <input type="number" name="age" min="0" max="120" class="form-control @error('age') is-invalid @enderror" value="{{ old('age') }}" placeholder="Age">
        </div>
        <div class="col-md-3 col-6">
            <label class="form-label">Gender</label>
            <select name="gender" class="form-select">
                <option value="">Select</option>
                @foreach(['male' => 'Male', 'female' => 'Female', 'other' => 'Other'] as $k => $v)
                    <option value="{{ $k }}" @selected(old('gender') === $k)>{{ $v }}</option>
                @endforeach
            </select>
        </div>
        @endunless
        <div class="col-md-{{ ($compact ?? false) ? '12' : '12' }}">
            <label class="form-label">Department / Concern</label>
            <div class="input-icon"><i class="fa-solid fa-stethoscope"></i>
                <select name="speciality_id" class="form-select">
                    <option value="">General consultation / Not sure</option>
                    @foreach($specialities as $s)
                        <option value="{{ $s->id }}" @selected(old('speciality_id', $selected ?? null) == $s->id)>{{ $s->name }}</option>
                    @endforeach
                </select></div>
        </div>
        <div class="col-md-6">
            <label class="form-label">Preferred Date *</label>
            <div class="input-icon"><i class="fa-regular fa-calendar"></i>
                <input type="date" name="preferred_date" class="form-control @error('preferred_date') is-invalid @enderror" value="{{ old('preferred_date') }}" min="{{ now()->toDateString() }}" required></div>
        </div>
        <div class="col-md-6">
            <label class="form-label">Preferred Time *</label>
            <div class="input-icon"><i class="fa-regular fa-clock"></i>
                <select name="preferred_time" class="form-select @error('preferred_time') is-invalid @enderror" required>
                    <option value="">Select slot</option>
                    @foreach(\App\Models\Appointment::TIME_SLOTS as $slot)
                        <option @selected(old('preferred_time') === $slot)>{{ $slot }}</option>
                    @endforeach
                </select></div>
        </div>
        @unless($compact ?? false)
        <div class="col-12">
            <label class="form-label">Briefly describe the problem</label>
            <div class="input-icon textarea"><i class="fa-regular fa-comment-dots"></i>
                <textarea name="message" rows="3" class="form-control" placeholder="Symptoms, existing diagnosis, or reports you have (optional)">{{ old('message') }}</textarea></div>
        </div>
        @endunless
        <div class="col-12">
            <button type="submit" class="btn btn-accent w-100 py-3"><i class="fa-regular fa-calendar-check me-2"></i>Request Appointment</button>
            <p class="small text-muted-c text-center mt-2 mb-0"><i class="fa-solid fa-lock me-1"></i>Your details are kept confidential. We will call to confirm.</p>
        </div>
    </div>
</form>
