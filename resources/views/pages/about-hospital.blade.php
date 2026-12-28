@extends('layouts.app')
@php($h = config('hospital'))
@section('title', 'About Us, Multispeciality & Cancer Hospital in Gwalior')
@section('meta_description', $h['name'] . ', Gwalior: ICU, emergency, trauma & burn unit, modular operation theatre and comprehensive surgical cancer care under one roof.')

@section('content')
@include('partials.page-header', ['title' => 'About ' . $h['short_name'], 'eyebrow' => $h['tagline'], 'crumb' => 'About Us'])

{{-- ================= ABOUT ================= --}}
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="hospital-photo">
                    <img src="{{ asset($h['building_photo']) }}" alt="{{ $h['name'] }}, Gwalior" loading="lazy">
                    <div class="est-badge"><i class="fa-regular fa-calendar"></i><div><span>Established</span><strong>{{ $h['established'] }}</strong></div></div>
                </div>
            </div>
            <div class="col-lg-7 ps-lg-5" data-aos="fade-left">
                <span class="eyebrow">About us</span>
                <h2 class="section-title">Comprehensive healthcare, <span>under one roof</span></h2>
                <p class="hi text-muted-c small mb-3">{{ $h['name_hi'] }}</p>
                @foreach($h['about'] as $para)
                    <p class="text-muted-c">{{ $para }}</p>
                @endforeach
                <div class="row g-3 mt-2">
                    <div class="col-md-6">
                        <div class="mv-card"><div class="ic"><i class="fa-solid fa-bullseye"></i></div><h6>Our Mission</h6><p>{{ $h['mission'] }}</p></div>
                    </div>
                    <div class="col-md-6">
                        <div class="mv-card"><div class="ic"><i class="fa-solid fa-eye"></i></div><h6>Our Vision</h6><p>{{ $h['vision'] }}</p></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= DOCTOR ================= --}}
<section class="section pt-0" id="our-doctor">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4" data-aos="fade-right">
                <div class="side-card text-center">
                    <div class="about-img mb-4 mx-auto" style="max-width:300px">@include('partials.doctor-photo')</div>
                    <h4 class="mb-1">{{ $h['doctor']['name'] }}</h4>
                    <p class="hi text-muted-c mb-1">{{ $h['doctor']['name_hi'] }}</p>
                    <p class="small fw-semibold text-primary-c">{{ $h['doctor']['degrees'] }}</p>
                    <p class="small mb-0"><i class="fa-solid fa-briefcase text-accent me-2"></i>{{ $h['doctor']['experience_years'] }}+ years of experience</p>
                    <a href="{{ route('about') }}" class="btn btn-outline-c w-100 mt-4">View full profile</a>
                    <a href="{{ route('appointment') }}" class="btn btn-accent w-100 mt-2"><i class="fa-regular fa-calendar-check me-2"></i>Book Appointment</a>
                </div>
            </div>
            <div class="col-lg-8" data-aos="fade-up">
                <span class="eyebrow">Our doctor</span>
                <h2 class="section-title">Meet <span>{{ $h['doctor']['name'] }}</span></h2>
                <p class="text-muted-c">{{ $h['doctor']['title'] }} with a special interest in {{ Str::lower(collect($h['doctor']['interests'])->join(', ', ' and ')) }}.</p>

                <div class="row g-4 mt-1">
                    <div class="col-md-6">
                        <h5 class="mb-3"><i class="fa-solid fa-graduation-cap text-accent me-2"></i>Education</h5>
                        <div class="timeline">
                            @foreach($h['doctor']['education'] as $e)
                                <div class="tl-item"><span class="period">{{ $e['year'] }}</span><h6>{{ $e['title'] }}</h6><div class="inst">{{ $e['institution'] }}</div></div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-6">
                        <h5 class="mb-3"><i class="fa-solid fa-hospital text-accent me-2"></i>Training &amp; Experience</h5>
                        <ul class="check-list small">
                            @foreach($h['doctor']['training'] as $item)<li>{{ $item }}</li>@endforeach
                        </ul>
                        <h5 class="mt-4 mb-3"><i class="fa-solid fa-certificate text-accent me-2"></i>Memberships &amp; Publication</h5>
                        <ul class="check-list small">
                            @foreach($h['doctor']['memberships'] as $item)<li>Member, {{ $item }}</li>@endforeach
                            <li>{{ $h['doctor']['publication'] }}</li>
                        </ul>
                    </div>
                </div>

                <h5 class="mt-4 mb-3"><i class="fa-solid fa-hand-holding-medical text-accent me-2"></i>Treatments &amp; Expertise</h5>
                <div class="row g-3">
                    @foreach($h['doctor']['expertise'] as $x)
                        <div class="col-md-6"><div class="why-item h-100"><div class="ic"><i class="fa-solid {{ $x['icon'] }}"></i></div><div><h6 class="mb-1">{{ $x['title'] }}</h6><p class="small text-muted-c mb-0">{{ $x['text'] }}</p></div></div></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= INFRASTRUCTURE ================= --}}
<section class="section bg-soft" id="infrastructure">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="eyebrow">Hospital infrastructure</span>
            <h2 class="section-title">Our hospital <span>facilities</span></h2>
        </div>
        <div class="row g-4 justify-content-center">
            @foreach($h['facilities'] as $f)
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                    <div class="quick-card"><div class="ic"><i class="fa-solid {{ $f['icon'] }}"></i></div><h5>{{ $f['title'] }}</h5><p class="mb-0">{{ $f['text'] }}</p></div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= SURGICAL SPECIALITIES ================= --}}
<section class="section" id="surgical-specialities">
    <div class="container">
        <div class="row align-items-end mb-5 g-4">
            <div class="col-lg-7" data-aos="fade-up">
                <span class="eyebrow">Cancer care &amp; surgical specialities</span>
                <h2 class="section-title mb-0">Surgical care for cancer and <span>non-cancer</span> conditions</h2>
            </div>
            <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <p class="text-muted-c mb-0">Our hospital provides surgical management for a wide range of cancer-related and non-cancer-related conditions.</p>
            </div>
        </div>
        <div class="row g-4">
            @foreach($h['surgical_specialities'] as $s)
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                    <div class="surg-card">
                        <div class="head"><span class="ic"><i class="fa-solid {{ $s['icon'] }}"></i></span><h5>{{ $s['title'] }}</h5></div>
                        <ul class="check-list small">
                            @foreach($s['items'] as $item)<li>{{ $item }}</li>@endforeach
                        </ul>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= ACHIEVEMENTS ================= --}}
<section class="section-sm" id="achievements">
    <div class="container">
        <div class="stats-band" data-aos="fade-up">
            <div class="row g-4 justify-content-center">
                <div class="col-12 col-md-3"><div class="stat"><div class="ic"><i class="fa-regular fa-calendar"></i></div><div class="count" style="font-size:clamp(1.6rem,2.6vw,2.2rem)">{{ $h['established'] }}</div><p>Hospital established</p></div></div>
                @foreach($h['achievements'] as $a)
                    <div class="col-6 col-md-3"><div class="stat"><div class="ic"><i class="fa-solid {{ $a['icon'] }}"></i></div><div class="count" data-count="{{ $a['count'] }}" data-suffix="{{ $a['suffix'] }}">{{ number_format($a['count']) }}{{ $a['suffix'] }}</div><p>{{ $a['label'] }}</p></div></div>
                @endforeach
                <div class="col-6 col-md-3"><div class="stat"><div class="ic"><i class="fa-solid fa-clock"></i></div><div class="count" data-count="24" data-suffix="x7">24x7</div><p>Emergency care</p></div></div>
            </div>
        </div>
    </div>
</section>

{{-- ================= PATIENT CARE ================= --}}
<section class="section" id="patient-care">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <span class="eyebrow">Patient care &amp; rehabilitation</span>
                <h2 class="section-title">Our approach to <span>patient care</span></h2>
                <div class="approach-list">
                    @foreach($h['approach'] as $a)
                        <div class="approach-item"><span class="n">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><i class="fa-solid {{ $a['icon'] }}"></i><span>{{ $a['text'] }}</span></div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="eyebrow">Why choose us</span>
                <h2 class="section-title">Why choose <span>Angel Hospital?</span></h2>
                <div class="row g-3">
                    @foreach($h['why_choose'] as $w)
                        <div class="col-sm-6"><div class="why-item"><div class="ic"><i class="fa-solid {{ $w['icon'] }}"></i></div><div><h6 class="mb-0">{{ $w['text'] }}</h6></div></div></div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= TOUR ================= --}}
<section class="section bg-soft">
    <div class="container">
        @include('partials.hospital-videos')
    </div>
</section>
@endsection
