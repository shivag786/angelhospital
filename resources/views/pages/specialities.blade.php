@extends('layouts.app')
@section('title', 'Cancer Treatments & Specialities in Gwalior')

@section('content')
@include('partials.page-header', ['title' => 'Our Specialities', 'eyebrow' => 'All Type of Cancer Treatment'])

<section class="section bg-soft">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <h2 class="section-title">Expert care for <span>every type of cancer</span></h2>
            <p class="section-lead">Select a speciality to learn about the conditions we treat, the procedures we offer and the symptoms to watch for.</p>
        </div>
        <div class="row g-4">
            @foreach($specialities as $s)
                <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                    <a href="{{ route('speciality', $s) }}" class="spec-card">
                        <span class="go"><i class="fa-solid fa-arrow-right"></i></span>
                        <div class="ic"><i class="fa-solid {{ $s->icon }}"></i></div>
                        <h5 class="mb-1">{{ $s->name }}</h5>
                        <span class="hi">{{ $s->name_hi }}</span>
                        <p>{{ $s->short_description }}</p>
                        <span class="more">View treatments <i class="fa-solid fa-arrow-right-long ms-1"></i></span>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<section class="section-sm">
    <div class="container">
        <div class="cta-banner d-md-flex align-items-center justify-content-between" data-aos="zoom-in">
            <div>
                <h3 class="mb-1">Not sure which department you need?</h3>
                <p class="mb-md-0 opacity-75">Book a general consultation and Dr. Mudgal will guide you.</p>
            </div>
            <a href="{{ route('appointment') }}" class="btn btn-white btn-lg">Book Consultation</a>
        </div>
    </div>
</section>
@endsection
