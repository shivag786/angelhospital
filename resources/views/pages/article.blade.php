@extends('layouts.app')
@php($h = config('hospital'))
@section('title', $article->title)
@section('meta_description', $article->excerpt)

@section('content')
<section class="page-header">
    <div class="container position-relative" style="z-index:1;max-width:900px">
        <span class="eyebrow light">{{ $article->category }}</span>
        <h1 class="mb-3">{{ $article->title }}</h1>
        <div class="d-flex flex-wrap gap-4 small" style="color:#b8bddb">
            <span><i class="fa-solid fa-hospital me-1"></i>{{ $h['short_name'] }} Health Desk</span>
            <span><i class="fa-regular fa-calendar me-1"></i>{{ $article->published_at->format('d M Y') }}</span>
            <span><i class="fa-regular fa-clock me-1"></i>{{ $article->readTime() }} min read</span>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8">
                <p class="lead fw-medium text-primary-c">{{ $article->excerpt }}</p>
                <article class="prose">{!! $article->bodyHtml() !!}</article>

                <div class="share-row">
                    <span class="fw-bold">Share this article:</span>
                    <a href="https://wa.me/?text={{ urlencode($article->title . ' ' . route('blog.show', $article)) }}" target="_blank" rel="noopener" class="wa"><i class="fa-brands fa-whatsapp"></i></a>
                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(route('blog.show', $article)) }}" target="_blank" rel="noopener" class="fb"><i class="fa-brands fa-facebook-f"></i></a>
                </div>

                <div class="author-box">
                    <div class="about-img" style="width:90px;aspect-ratio:1;border-width:3px;flex-shrink:0">@include('partials.doctor-photo')</div>
                    <div>
                        <small class="text-muted-c">Have questions about this topic? Consult</small>
                        <h5 class="mb-1">{{ $h['doctor']['name'] }}</h5>
                        <p class="small text-muted-c mb-2">{{ $h['doctor']['degrees'] }} &middot; {{ $h['doctor']['experience_years'] }}+ years in surgical oncology</p>
                        <a href="{{ route('about') }}" class="small fw-bold">View profile &rarr;</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="side-card mb-4">
                    <h5 class="mb-2">Have a concern?</h5>
                    <p class="small text-muted-c">Early consultation makes all the difference. Book a visit with {{ $h['doctor']['name'] }}.</p>
                    <a href="{{ route('appointment', $article->speciality_id ? ['speciality' => $article->speciality_id] : []) }}" class="btn btn-accent w-100 mb-2">Book Appointment</a>
                    <a href="tel:+91{{ $h['phones'][0] }}" class="btn btn-outline-c w-100"><i class="fa-solid fa-phone me-2"></i>{{ $h['phones'][0] }}</a>
                    @if($article->speciality)
                        <hr>
                        <small class="text-muted-c d-block mb-2">Related treatment</small>
                        <a href="{{ route('speciality', $article->speciality) }}" class="treat"><i class="fa-solid {{ $article->speciality->icon }}"></i>{{ $article->speciality->name }}</a>
                    @endif
                </div>
            </div>
        </div>
    </div>
</section>

@if($related->isNotEmpty())
<section class="section bg-soft">
    <div class="container">
        <h3 class="mb-4">Keep reading</h3>
        <div class="row g-4">
            @foreach($related as $a)
                <div class="col-lg-4 col-md-6" data-aos="fade-up">@include('partials.article-card')</div>
            @endforeach
        </div>
    </div>
</section>
@endif
@endsection
