@extends('layouts.app')
@section('title', 'Patient Testimonials')

@section('content')
@include('partials.page-header', ['title' => 'Patient Stories', 'eyebrow' => 'Testimonials', 'crumb' => 'Testimonials'])

<section class="section bg-soft">
    <div class="container">
        <div class="row g-4">
            @forelse($testimonials as $t)
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">@include('partials.testimonial-card')</div>
            @empty
                <p class="text-center text-muted-c">Be the first to share your experience.</p>
            @endforelse
        </div>
        <div class="mt-4 d-flex justify-content-center">{{ $testimonials->links() }}</div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="form-card">
                    <div class="text-center mb-4">
                        <span class="eyebrow"><i class="fa-solid fa-pen"></i> Share Your Story</span>
                        <h3>Your experience can give someone hope</h3>
                    </div>
                    @include('partials.alerts')
                    <form action="{{ route('testimonials.store') }}" method="POST" data-once>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Your Name *</label><input name="name" class="form-control" value="{{ old('name') }}" required></div>
                            <div class="col-md-6"><label class="form-label">City</label><input name="city" class="form-control" value="{{ old('city') }}"></div>
                            <div class="col-md-8"><label class="form-label">Treatment received</label><input name="treatment" class="form-control" value="{{ old('treatment') }}" placeholder="e.g. Breast cancer surgery"></div>
                            <div class="col-md-4"><label class="form-label">Rating *</label>
                                <select name="rating" class="form-select">@for($i = 5; $i >= 1; $i--)<option value="{{ $i }}" @selected(old('rating', 5) == $i)>{{ str_repeat('★', $i) }}</option>@endfor</select></div>
                            <div class="col-12"><label class="form-label">Your Experience *</label><textarea name="message" rows="4" class="form-control" required minlength="20">{{ old('message') }}</textarea></div>
                            <div class="col-12"><button class="btn btn-primary-c w-100 py-3" type="submit"><i class="fa-solid fa-paper-plane me-2"></i>Submit for Review</button></div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
