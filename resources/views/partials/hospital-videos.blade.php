{{-- Hospital tour videos from config('hospital.videos'). --}}
@php($videos = config('hospital.videos', []))
@if(! empty($videos))
    <div class="text-center mb-4" data-aos="fade-up">
        <span class="eyebrow">Hospital tour</span>
        <h3 class="h2">A look <span class="text-accent">inside</span> Angel Hospital</h3>
    </div>
    <div class="row g-4 justify-content-center">
        @foreach($videos as $v)
            <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                <div class="video-card">
                    <video controls playsinline preload="metadata" src="{{ asset($v) }}#t=0.5"></video>
                </div>
            </div>
        @endforeach
    </div>
@endif
