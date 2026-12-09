@extends('layouts.app')
@php($h = config('hospital'))
@section('title', 'About ' . $h['doctor']['name'] . ', Onco Surgeon in Gwalior')

@section('content')
@include('partials.page-header', ['title' => $h['doctor']['name'], 'eyebrow' => 'Surgical Oncologist · ' . $h['doctor']['experience_years'] . '+ Years', 'crumb' => 'About Doctor'])

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4" data-aos="fade-right">
                <div class="side-card text-center">
                    <div class="about-img mb-4 mx-auto" style="max-width:300px">@include('partials.doctor-photo')</div>
                    <h4 class="mb-1">{{ $h['doctor']['name'] }}</h4>
                    <p class="hi text-muted-c mb-1">{{ $h['doctor']['name_hi'] }}</p>
                    <p class="small fw-semibold text-primary-c">{{ $h['doctor']['degrees'] }}</p>
                    <hr>
                    <div class="text-start small">
                        <p class="mb-2"><i class="fa-solid fa-stethoscope text-accent me-2"></i>{{ $h['doctor']['title'] }}</p>
                        <p class="mb-2"><i class="fa-solid fa-briefcase text-accent me-2"></i>{{ $h['doctor']['experience_years'] }}+ years of experience</p>
                        <p class="mb-2"><i class="fa-solid fa-id-card text-accent me-2"></i>Reg. No. {{ $h['doctor']['reg_no'] }}</p>
                        <p class="mb-0"><i class="fa-solid fa-language text-accent me-2"></i>Hindi, English</p>
                    </div>
                    <a href="{{ route('appointment') }}" class="btn btn-accent w-100 mt-4"><i class="fa-regular fa-calendar-check me-2"></i>Book Appointment</a>
                    <a href="tel:+91{{ $h['phones'][0] }}" class="btn btn-outline-c w-100 mt-2"><i class="fa-solid fa-phone me-2"></i>+91 {{ $h['phones'][0] }}</a>
                </div>
            </div>
            <div class="col-lg-8">
                <div data-aos="fade-up">
                    <span class="eyebrow"><i class="fa-solid fa-user-doctor"></i> Profile</span>
                    <h2 class="section-title">A surgeon dedicated to <span>beating cancer</span></h2>
                    <p class="text-muted-c">Dr. Vinod Kumar Mudgal is a surgical oncologist (onco surgeon) in Gwalior with over {{ $h['doctor']['experience_years'] }} years of experience in treating cancers of the head and neck, breast, gastrointestinal tract, liver and pancreas, lungs and chest, kidney and bladder, female reproductive organs, and bone and soft tissue.</p>
                    <p class="text-muted-c">After his MBBS from G.R. Medical College, Gwalior and MS in General Surgery from S.S. Medical College, Rewa, he earned his super-speciality MCh in Surgical Oncology from the prestigious <strong>Cancer Institute (WIA), Adyar, Chennai</strong>, one of Asia's oldest cancer centres, and trained at <strong>Tata Memorial Hospital, Mumbai</strong>.</p>
                    <p class="text-muted-c">He has worked as a consultant at Regency Hospital, Kanpur, as a professor at the Cancer Hospital, Gwalior, and as a senior consultant at Apollo Hospital, Gwalior. Today he leads <strong>{{ $h['name'] }}</strong>, bringing advanced, evidence-based cancer care to patients across the Gwalior-Chambal region.</p>
                </div>

                <h4 class="mt-5 mb-4" data-aos="fade-up"><i class="fa-solid fa-briefcase text-accent me-2"></i>Work Experience</h4>
                <div class="timeline">
                    @foreach($work as $e)
                        <div class="tl-item {{ $e->is_current ? 'current' : '' }}" data-aos="fade-up">
                            <span class="period">{{ $e->period }}</span>
                            <h6>{{ $e->title }}</h6>
                            <div class="inst">{{ $e->institution }}{{ $e->location ? ', ' . $e->location : '' }}</div>
                            @if($e->description)<p>{{ $e->description }}</p>@endif
                        </div>
                    @endforeach
                </div>

                <div class="row g-4 mt-2">
                    <div class="col-md-6" data-aos="fade-up">
                        <h4 class="mb-4"><i class="fa-solid fa-graduation-cap text-accent me-2"></i>Education</h4>
                        <div class="timeline">
                            @foreach($education as $e)
                                <div class="tl-item">
                                    <span class="period">{{ $e->period }}</span>
                                    <h6>{{ $e->title }}</h6>
                                    <div class="inst">{{ $e->institution }}{{ $e->location ? ', ' . $e->location : '' }}</div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                        <h4 class="mb-4"><i class="fa-solid fa-certificate text-accent me-2"></i>Training &amp; Memberships</h4>
                        <div class="timeline">
                            @foreach($training as $e)
                                <div class="tl-item">
                                    <span class="period">{{ $e->period }}</span>
                                    <h6>{{ $e->title }}</h6>
                                    <div class="inst">{{ $e->institution }}{{ $e->location ? ', ' . $e->location : '' }}</div>
                                </div>
                            @endforeach
                            <div class="tl-item"><span class="period">Member</span><h6>Association of Surgeons of India</h6></div>
                            <div class="tl-item"><span class="period">Member</span><h6>Association of Surgical Oncology, India</h6></div>
                        </div>
                    </div>
                </div>

                <h4 class="mt-4 mb-4" data-aos="fade-up"><i class="fa-solid fa-hand-holding-medical text-accent me-2"></i>Areas of Expertise</h4>
                <div class="treat-grid" data-aos="fade-up">
                    @foreach($specialities as $s)
                        <a href="{{ route('speciality', $s) }}" class="treat text-reset"><i class="fa-solid {{ $s->icon }}"></i>{{ $s->name }}</a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
