@extends('layouts.app')
@php($h = config('hospital'))
@section('title', $speciality->name . ' Treatment in Gwalior')
@section('meta_description', $speciality->short_description)

@section('content')
<section class="page-header">
    <div class="container position-relative" style="z-index:1">
        <div class="d-flex align-items-center gap-4 flex-wrap">
            <div class="detail-hero-ic"><i class="fa-solid {{ $speciality->icon }}"></i></div>
            <div>
                <span class="hi" style="color:#a9e5dd">{{ $speciality->name_hi }}</span>
                <h1 class="mb-2">{{ $speciality->name }}</h1>
                <nav aria-label="breadcrumb"><ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('specialities') }}">Specialities</a></li>
                    <li class="breadcrumb-item active">{{ $speciality->name }}</li>
                </ol></nav>
            </div>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <div data-aos="fade-up">
                    <span class="eyebrow"><i class="fa-solid fa-circle-info"></i> Overview</span>
                    <h2 class="section-title">{{ $speciality->short_description }}</h2>
                    <p class="text-muted-c fs-6">{{ $speciality->description }}</p>
                </div>

                @if($speciality->treatments)
                    <h4 class="mt-5 mb-4" data-aos="fade-up"><i class="fa-solid fa-kit-medical text-accent me-2"></i>Treatments &amp; Procedures</h4>
                    <div class="treat-grid" data-aos="fade-up">
                        @foreach($speciality->treatments as $t)
                            <div class="treat"><i class="fa-solid fa-circle-check"></i>{{ $t }}</div>
                        @endforeach
                    </div>
                @endif

                @if($speciality->symptoms)
                    <h4 class="mt-5 mb-4" data-aos="fade-up"><i class="fa-solid fa-triangle-exclamation text-accent me-2"></i>Symptoms to Watch For</h4>
                    <div data-aos="fade-up">
                        @foreach($speciality->symptoms as $s)
                            <span class="symptom"><i class="fa-solid fa-circle-exclamation"></i>{{ $s }}</span>
                        @endforeach
                    </div>
                    <p class="small text-muted-c mt-2">Having these symptoms does not necessarily mean cancer, but they should be checked by a specialist promptly.</p>
                @endif

                <h4 class="mt-5 mb-4" data-aos="fade-up"><i class="fa-solid fa-route text-accent me-2"></i>Your Treatment Journey</h4>
                <div class="row g-3" data-aos="fade-up">
                    @foreach([['fa-comments', 'Consultation', 'Detailed history, examination and review of reports.'], ['fa-vial-circle-check', 'Diagnosis', 'Biopsy, imaging and staging to know the exact extent.'], ['fa-clipboard-list', 'Treatment Plan', 'A personalised plan explained clearly to the family.'], ['fa-heart-circle-check', 'Treatment & Follow-up', 'Surgery or therapy with regular follow-up care.']] as [$ic, $t, $d])
                        <div class="col-md-6 col-xl-3">
                            <div class="quick-card text-center p-4">
                                <div class="ic mx-auto"><i class="fa-solid {{ $ic }}"></i></div>
                                <h6>{{ $loop->iteration }}. {{ $t }}</h6>
                                <p class="mb-0 small">{{ $d }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="col-lg-4">
                <div class="side-card mb-4" data-aos="fade-left">
                    <h5 class="mb-1">Consult for {{ $speciality->name }}</h5>
                    <p class="small text-muted-c">With {{ $h['doctor']['name'] }}</p>
                    @include('partials.appointment-form', ['compact' => true, 'selected' => $speciality->id])
                </div>
            </div>
        </div>
    </div>
</section>

@if($articles->isNotEmpty())
<section class="section-sm">
    <div class="container">
        <h4 class="mb-4">Read more about {{ $speciality->name }}</h4>
        <div class="row g-4">
            @foreach($articles as $a)<div class="col-lg-4 col-md-6" data-aos="fade-up">@include('partials.article-card')</div>@endforeach
        </div>
    </div>
</section>
@endif

<section class="section-sm bg-soft">
    <div class="container">
        <h4 class="mb-4">Other Specialities</h4>
        <div class="row g-4">
            @foreach($others as $s)
                <div class="col-lg-4 col-md-6" data-aos="fade-up">
                    <a href="{{ route('speciality', $s) }}" class="spec-card">
                        <div class="ic"><i class="fa-solid {{ $s->icon }}"></i></div>
                        <h5>{{ $s->name }}</h5>
                        <p class="mb-0">{{ $s->short_description }}</p>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
