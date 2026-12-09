@extends('layouts.app')
@php($h = config('hospital'))
@section('title', 'Book an Appointment with ' . $h['doctor']['name'])

@section('content')
@include('partials.page-header', ['title' => 'Book an Appointment', 'eyebrow' => 'Consult ' . $h['doctor']['name']])

<section class="section bg-soft">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-8" data-aos="fade-up">
                <div class="form-card">
                    <h3 class="mb-1">Appointment Request</h3>
                    <p class="text-muted-c mb-4">Fill in the details below. Our team will call you to confirm the appointment.</p>
                    @include('partials.alerts')
                    @include('partials.appointment-form', ['selected' => request('speciality')])
                </div>
            </div>
            <div class="col-lg-4" data-aos="fade-left">
                <div class="side-card" style="background:linear-gradient(135deg,#052f37,#0b5d6b)">
                    <h5 class="text-white mb-4">Need help booking?</h5>
                    @foreach($h['phones'] as $p)
                        <div class="info-tile"><div class="ic"><i class="fa-solid fa-phone"></i></div>
                            <div><h6>Call</h6><a href="tel:+91{{ $p }}">+91 {{ $p }}</a></div></div>
                    @endforeach
                    <div class="info-tile"><div class="ic"><i class="fa-brands fa-whatsapp"></i></div>
                        <div><h6>WhatsApp</h6><a href="https://wa.me/{{ $h['whatsapp'] }}" target="_blank" rel="noopener">Chat with us</a></div></div>
                    <div class="info-tile mb-0"><div class="ic"><i class="fa-solid fa-location-dot"></i></div>
                        <div><h6>Visit</h6><p>{{ $h['address'] }}</p></div></div>
                </div>
                <div class="side-card mt-4">
                    <h6 class="mb-3"><i class="fa-solid fa-folder-open text-accent me-2"></i>Please bring</h6>
                    <ul class="check-list small mb-0">
                        <li>Biopsy / histopathology reports</li>
                        <li>CT, MRI, PET-CT scans (films &amp; CD)</li>
                        <li>Recent blood test reports</li>
                        <li>Previous prescriptions &amp; discharge summaries</li>
                        <li>ID proof &amp; any insurance documents</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
