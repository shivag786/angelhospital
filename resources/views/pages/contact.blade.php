@extends('layouts.app')
@php($h = config('hospital'))
@section('title', 'Contact Us & Location')

@section('content')
@include('partials.page-header', ['title' => 'Contact Us', 'eyebrow' => "We're here to help"])

<section class="section">
    <div class="container">
        <div class="row g-4 mb-5">
            @foreach([
                ['fa-location-dot', 'Hospital Address', $h['address'], null],
                ['fa-phone-volume', 'Call Us', '+91 ' . implode(' / ', $h['phones']), 'tel:+91' . $h['phones'][0]],
                ['fa-brands fa-whatsapp', 'WhatsApp', 'Chat with our care team', 'https://wa.me/' . $h['whatsapp']],
                ['fa-envelope', 'Email', $h['email'], 'mailto:' . $h['email']],
            ] as [$ic, $t, $v, $link])
                <div class="{{ $loop->first || $loop->last ? 'col-12' : 'col-6' }} col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">
                    <div class="quick-card text-center">
                        <div class="ic mx-auto"><i class="{{ str_starts_with($ic, 'fa-brands') ? $ic : 'fa-solid ' . $ic }}"></i></div>
                        <h5>{{ $t }}</h5>
                        @if($link)<a href="{{ $link }}" class="small" target="{{ str_starts_with($link, 'http') ? '_blank' : '_self' }}">{{ $v }}</a>@else<p class="small mb-0">{{ $v }}</p>@endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="form-card h-100">
                    <span class="eyebrow"><i class="fa-solid fa-envelope-open-text"></i> Send a message</span>
                    <h3 class="mb-4">How can we help you?</h3>
                    @include('partials.alerts')
                    <form action="{{ route('contact.store') }}" method="POST" data-once>
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label">Name *</label><input name="name" class="form-control" value="{{ old('name') }}" required></div>
                            <div class="col-md-6"><label class="form-label">Mobile *</label><input name="phone" type="tel" class="form-control" value="{{ old('phone') }}" required></div>
                            <div class="col-md-6"><label class="form-label">Email</label><input name="email" type="email" class="form-control" value="{{ old('email') }}"></div>
                            <div class="col-md-6"><label class="form-label">Subject</label><input name="subject" class="form-control" value="{{ old('subject') }}"></div>
                            <div class="col-12"><label class="form-label">Message *</label><textarea name="message" rows="5" class="form-control" required>{{ old('message') }}</textarea></div>
                            <div class="col-12"><button class="btn btn-primary-c w-100 py-3" type="submit"><i class="fa-solid fa-paper-plane me-2"></i>Send Message</button></div>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <div class="map-wrap mb-4">
                    <iframe src="https://maps.google.com/maps?q={{ urlencode($h['map_query']) }}&z=15&output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade" title="Hospital location"></iframe>
                </div>
                <div class="info-tile light"><div class="ic"><i class="fa-regular fa-clock"></i></div>
                    <div><h6>Timings</h6>
                        @foreach($h['timings'] as $t)<p>{{ $t['days'] }}: <strong>{{ $t['hours'] }}</strong></p>@endforeach
                    </div>
                </div>
                <div class="info-tile light"><div class="ic"><i class="fa-solid fa-map-signs"></i></div>
                    <div><h6>पता</h6><p class="hi">{{ $h['address_hi'] }}</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="section bg-soft">
    <div class="container" style="max-width:860px">
        <div class="text-center mb-5"><span class="eyebrow"><i class="fa-solid fa-circle-question"></i> FAQs</span><h2 class="section-title">Frequently Asked <span>Questions</span></h2></div>
        <div class="accordion faq" id="faqAll">
            @foreach($faqs as $f)
                <div class="accordion-item" data-aos="fade-up">
                    <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#f{{ $f->id }}">{{ $f->question }}</button></h2>
                    <div id="f{{ $f->id }}" class="accordion-collapse collapse" data-bs-parent="#faqAll"><div class="accordion-body">{{ $f->answer }}</div></div>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endsection
