@if(session('success'))
    <div class="alert-success-c mb-4 d-flex gap-3 align-items-start" data-aos="fade-down">
        <i class="fa-solid fa-circle-check fs-3"></i>
        <div>
            <strong class="d-block">{{ session('success') }}</strong>
            @if(session('appointment_ref'))
                <span class="small">Your booking reference: <span class="ref-code">{{ session('appointment_ref') }}</span></span>
            @endif
        </div>
    </div>
@endif
@if($errors->any())
    <div class="alert alert-danger rounded-4 mb-4">
        <strong><i class="fa-solid fa-triangle-exclamation me-1"></i> Please correct the following:</strong>
        <ul class="mb-0 mt-1 small">
            @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
        </ul>
    </div>
@endif
