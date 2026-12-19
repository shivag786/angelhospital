@extends('layouts.app')
@php($h = config('hospital'))
@section('title', 'Best Cancer Hospital & Onco Surgeon in Gwalior')

@section('content')

{{-- ================= HERO ================= --}}
<section class="hero">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="hero-chip"><b>New</b> Advanced cancer surgery now in Gwalior</div>
                <h1>Advanced cancer care, <em class="scribble">closer to home<svg viewBox="0 0 300 18" preserveAspectRatio="none"><path d="M3 13 C 80 3, 160 3, 297 10" stroke="#ff6b5e" stroke-width="5" fill="none" stroke-linecap="round"/></svg></em>.</h1>
                <p class="hi-name hi mb-2">{{ $h['name_hi'] }}</p>
                <p class="lead">
                    Expert surgery and complete treatment for <strong class="text-primary-c" data-typewriter='["head & neck cancer","breast cancer","stomach & GI cancer","gynaecological cancer","lung & chest cancer"]'>head &amp; neck cancer</strong>,
                    led by {{ $h['doctor']['name'] }}, MCh Surgical Oncology (Cancer Institute WIA, Adyar).
                </p>
                <div class="d-flex flex-wrap gap-3 justify-content-center justify-content-lg-start">
                    <a href="{{ route('appointment') }}" class="btn btn-primary-c btn-lg">Book Appointment <span class="btn-arrow"><i class="fa-solid fa-arrow-right"></i></span></a>
                    <a href="https://wa.me/{{ $h['whatsapp'] }}?text={{ urlencode('I would like a second opinion on my reports.') }}" target="_blank" rel="noopener" class="btn btn-outline-c btn-lg"><i class="fa-brands fa-whatsapp me-2 text-success"></i>Get Second Opinion</a>
                </div>
                <div class="trust-row">
                    <div><strong data-count="{{ $h['doctor']['experience_years'] }}" data-suffix="+">{{ $h['doctor']['experience_years'] }}+</strong><span>Years experience</span></div>
                    <div><strong data-count="{{ $specialities->count() }}">{{ $specialities->count() }}</strong><span>Cancer specialities</span></div>
                    <div><strong>MCh</strong><span>Surgical oncology</span></div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left" data-aos-delay="150">
                <div class="hero-visual">
                    <div class="hero-blob"></div>
                    <div class="doctor-frame">@include('partials.doctor-photo')</div>
                    <div class="spin-badge">
                        <svg viewBox="0 0 100 100"><defs><path id="circ" d="M50,50 m-38,0 a38,38 0 1,1 76,0 a38,38 0 1,1 -76,0"/></defs>
                            <text><textPath href="#circ" textLength="232" lengthAdjust="spacing">MCh Surgical Oncology &#8226; Gwalior &#8226;</textPath></text></svg>
                        <i class="fa-solid fa-ribbon"></i>
                    </div>
                    <div class="float-card c2">
                        <span class="ic" style="background:var(--secondary)"><i class="fa-solid fa-shield-heart"></i></span>
                        <div><strong>All Stages</strong>Treated here</div>
                    </div>
                    <div class="name-card">
                        <span class="ic"><i class="fa-solid fa-user-doctor"></i></span>
                        <div><strong>{{ $h['doctor']['name'] }}</strong><span>Onco Surgeon &middot; {{ $h['doctor']['experience_years'] }}+ yrs</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= MARQUEE ================= --}}
<div class="marquee-wrap">
<div class="marquee" aria-label="Specialities">
    <div class="marquee-track">
        @foreach([1, 2] as $_)
            @foreach($specialities as $s)
                <a href="{{ route('speciality', $s) }}" @if($_ === 2) aria-hidden="true" tabindex="-1" @endif>{{ $s->name }}</a>
            @endforeach
        @endforeach
    </div>
</div>
</div>

{{-- ================= INFO BAR ================= --}}
<section class="pt-5 mt-4">
    <div class="container">
        <div class="info-bar" data-aos="fade-up">
            <div class="row g-0">
                <div class="col-lg-4">
                    <div class="col-item featured">
                        <div class="ic"><i class="fa-solid fa-truck-medical"></i></div>
                        <div><h6>Emergency &amp; Helpline</h6><p>Round-the-clock support for our patients.</p>
                            <a href="tel:+91{{ $h['phones'][1] }}">+91 {{ $h['phones'][1] }} &rarr;</a></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="col-item">
                        <div class="ic"><i class="fa-regular fa-clock"></i></div>
                        <div><h6>OPD Timings</h6><p>Mon - Sat: 10:00 AM - 07:00 PM<br>Sunday: by appointment</p></div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="col-item">
                        <div class="ic"><i class="fa-solid fa-location-dot"></i></div>
                        <div><h6>Visit Us</h6><p>Central Jail Road, Lashkar, Gwalior</p>
                            <a href="{{ route('contact') }}">Get directions &rarr;</a></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= OUR HOSPITAL ================= --}}
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-6" data-aos="fade-right">
                <div class="hospital-photo">
                    <img src="{{ asset($h['building_photo']) }}" alt="{{ $h['name'] }}, Central Jail Road, Gwalior" loading="lazy">
                    <div class="est-badge"><i class="fa-regular fa-calendar"></i><div><span>Established</span><strong>{{ $h['established'] }}</strong></div></div>
                </div>
            </div>
            <div class="col-lg-6" data-aos="fade-left">
                <span class="eyebrow">Our hospital</span>
                <h2 class="section-title">Our journey <span>begins</span></h2>
                <p class="text-muted-c">
                    {{ $h['name'] }}, Gwalior, opened its doors on <strong class="text-primary-c">{{ $h['established'] }}</strong>,
                    established with a vision to provide quality multispeciality healthcare, advanced surgical facilities
                    and comprehensive cancer care with compassion and dedication.
                </p>
                <p class="text-muted-c">{{ $h['about'][0] }}</p>
                <div class="row g-3 mt-2">
                    @foreach($h['achievements'] as $a)
                        <div class="col-6">
                            <div class="achieve-card {{ $loop->even ? 'alt' : '' }}">
                                <strong data-count="{{ $a['count'] }}" data-suffix="{{ $a['suffix'] }}">{{ number_format($a['count']) }}{{ $a['suffix'] }}</strong>
                                <span>{{ $a['label'] }}</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <a href="{{ route('about-hospital') }}" class="btn btn-primary-c mt-4">About Our Hospital <span class="btn-arrow"><i class="fa-solid fa-arrow-right"></i></span></a>
            </div>
        </div>

        <div class="mt-5 pt-4">@include('partials.hospital-videos')</div>
    </div>
</section>

{{-- ================= FACILITIES ================= --}}
<section class="section bg-soft">
    <div class="container">
        <div class="row align-items-end mb-5 g-4">
            <div class="col-lg-7" data-aos="fade-up">
                <span class="eyebrow">Hospital infrastructure</span>
                <h2 class="section-title mb-0">Our hospital <span>facilities</span></h2>
            </div>
            <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <p class="text-muted-c mb-3">Modern medical infrastructure, specialised surgical facilities and compassionate patient care under one roof.</p>
                <a href="{{ route('about-hospital') }}#infrastructure" class="fw-bold">Explore our infrastructure &rarr;</a>
            </div>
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

{{-- ================= ABOUT DOCTOR ================= --}}
<section class="section">
    <div class="container">
        <div class="row align-items-center g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <div class="about-img-wrap">
                    <div class="about-img">@include('partials.doctor-photo')</div>
                    <div class="exp-badge"><strong data-count="{{ $h['doctor']['experience_years'] }}" data-suffix="+">0</strong><span>Years of<br>surgical excellence</span></div>
                </div>
            </div>
            <div class="col-lg-7 ps-lg-5" data-aos="fade-left">
                <span class="eyebrow">Meet your surgeon</span>
                <h2 class="section-title">{{ $h['doctor']['name'] }}, trained at India's <span>finest</span> cancer centres</h2>
                <p class="fw-semibold text-primary-c mb-1">{{ $h['doctor']['degrees'] }}</p>
                <p class="hi text-muted-c small mb-3">{{ $h['doctor']['name_hi'] }}, कैंसर विशेषज्ञ</p>
                <p class="text-muted-c">
                    A surgical oncologist with more than {{ $h['doctor']['experience_years'] }} years of experience, Dr. Mudgal brings
                    big-city cancer expertise to the Gwalior-Chambal region, with personal attention for every patient from the first visit to follow-up.
                </p>
                <div class="inst-cards">
                    <div class="inst-card"><i class="fa-solid fa-graduation-cap"></i><strong>Cancer Institute (WIA)</strong><span>MCh, Adyar, Chennai</span></div>
                    <div class="inst-card"><i class="fa-solid fa-hospital"></i><strong>Tata Memorial Hospital</strong><span>Training, Mumbai</span></div>
                    <div class="inst-card"><i class="fa-solid fa-building-columns"></i><strong>Apollo Hospital</strong><span>Sr. Consultant, Gwalior</span></div>
                </div>
                <div class="d-flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="btn btn-primary-c">Full Profile <span class="btn-arrow"><i class="fa-solid fa-arrow-right"></i></span></a>
                    <a href="{{ route('appointment') }}" class="btn btn-outline-c">Consult Now</a>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= SPECIALITIES (BENTO) ================= --}}
<section class="section bg-soft">
    <div class="container">
        <div class="row align-items-end mb-5 g-4">
            <div class="col-lg-7" data-aos="fade-up">
                <span class="eyebrow">What we treat</span>
                <h2 class="section-title mb-0">Every type of cancer, <span>one trusted</span> team</h2>
            </div>
            <div class="col-lg-5" data-aos="fade-up" data-aos-delay="100">
                <p class="text-muted-c mb-3">From early detection to advanced surgery and chemotherapy, all under one roof, at every stage.</p>
                <a href="{{ route('specialities') }}" class="fw-bold">View all specialities &rarr;</a>
            </div>
        </div>
        <div class="bento">
            @foreach($specialities->take(9) as $s)
                <a href="{{ route('speciality', $s) }}" class="spec-card {{ $loop->first ? 'big' : '' }}" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 70 }}">
                    <span class="go"><i class="fa-solid fa-arrow-right"></i></span>
                    <div class="ic"><i class="fa-solid {{ $s->icon }}"></i></div>
                    <h5>{{ $s->name }}</h5>
                    <span class="hi">{{ $s->name_hi }}</span>
                    <p>{{ $loop->first ? $s->description : $s->short_description }}</p>
                    @if($loop->first)<span class="more">Explore treatments &rarr;</span>@endif
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= STATS ================= --}}
<section class="section-sm">
    <div class="container">
        <div class="stats-band" data-aos="fade-up">
            <div class="row g-4">
                @foreach($h['achievements'] as $a)
                    <div class="col-6 col-md-3"><div class="stat"><div class="ic"><i class="fa-solid {{ $a['icon'] }}"></i></div><div class="count" data-count="{{ $a['count'] }}" data-suffix="{{ $a['suffix'] }}">{{ number_format($a['count']) }}{{ $a['suffix'] }}</div><p>{{ $a['label'] }}</p></div></div>
                @endforeach
                <div class="col-6 col-md-3"><div class="stat"><div class="ic"><i class="fa-solid fa-calendar-days"></i></div><div class="count" data-count="{{ $h['doctor']['experience_years'] }}" data-suffix="+">0</div><p>Years of experience</p></div></div>
                <div class="col-6 col-md-3"><div class="stat"><div class="ic"><i class="fa-solid fa-clock"></i></div><div class="count" data-count="24" data-suffix="x7">0</div><p>Patient support</p></div></div>
            </div>
        </div>
    </div>
</section>

{{-- ================= PROCESS ================= --}}
<section class="section">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="eyebrow">How it works</span>
            <h2 class="section-title">Your path to <span>recovery</span></h2>
            <p class="section-lead">A clear, step-by-step plan, so you and your family always know what comes next.</p>
        </div>
        <div class="row g-4">
            @foreach([
                ['fa-comments', 'Consultation', 'A detailed discussion, examination and review of all your existing reports.'],
                ['fa-microscope', 'Accurate Diagnosis', 'Biopsy, imaging and staging to understand exactly what we are treating.'],
                ['fa-clipboard-list', 'Personal Plan', 'A treatment plan explained clearly to you and your family, with costs.'],
                ['fa-heart-circle-check', 'Treatment & Follow-up', 'Surgery or therapy, followed by regular check-ups and support.'],
            ] as [$ic, $t, $d])
                <div class="col-lg-3 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 90 }}">
                    <div class="step-card">
                        <span class="n">0{{ $loop->iteration }}</span>
                        <div class="ic"><i class="fa-solid {{ $ic }}"></i></div>
                        <h5>{{ $t }}</h5>
                        <p>{{ $d }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= JOURNEY ================= --}}
<section class="section dark-section">
    <div class="container position-relative">
        <div class="row align-items-end mb-5 g-4">
            <div class="col-lg-7" data-aos="fade-up">
                <span class="eyebrow light">Professional journey</span>
                <h2 class="section-title text-white mb-0">Experience built at <span>leading</span> hospitals</h2>
            </div>
            <div class="col-lg-5" data-aos="fade-up">
                <p class="text-soft mb-0">Trained at the Cancer Institute (WIA), Adyar and Tata Memorial Hospital, Mumbai, two of India's most respected cancer centres.</p>
            </div>
        </div>
        <div class="journey">
            @foreach($timeline as $t)
                <div class="journey-step {{ $t->is_current ? 'current' : '' }}" data-aos="fade-up" data-aos-delay="{{ $loop->index * 100 }}">
                    <div class="dot"><i class="fa-solid {{ $t->is_current ? 'fa-star' : 'fa-hospital' }}"></i></div>
                    <div class="yr">{{ $t->period }}</div>
                    <h6>{{ $t->institution }}</h6>
                    <p>{{ $t->title }}, {{ $t->location }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= WHY + WARNING SIGNS ================= --}}
<section class="section">
    <div class="container">
        <div class="row g-5 align-items-center mb-5 pb-4">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="eyebrow">Why choose us</span>
                <h2 class="section-title">Why choose <span>Angel Hospital?</span></h2>
                <p class="text-muted-c">{{ $h['mission'] }}</p>
                <p class="text-muted-c">Patients from Gwalior, Morena, Bhind, Datia, Shivpuri and beyond no longer need to travel to metro cities for advanced surgical and cancer care.</p>
                <a href="{{ route('about-hospital') }}#patient-care" class="fw-bold">Our approach to patient care &rarr;</a>
            </div>
            <div class="col-lg-7">
                <div class="row g-3">
                    @foreach($h['why_choose'] as $w)
                        <div class="col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 4) * 70 }}">
                            <div class="why-item"><div class="ic"><i class="fa-solid {{ $w['icon'] }}"></i></div><div><h6 class="mb-0">{{ $w['text'] }}</h6></div></div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="text-center mb-4" data-aos="fade-up">
            <span class="eyebrow">Cancer awareness</span>
            <h3 class="h2">Warning signs you should not ignore</h3>
            <p class="section-lead">If you notice any of these for more than two weeks, consult a specialist. Early detection saves lives.</p>
        </div>
        <div class="warning-signs">
            @foreach([
                ['fa-face-frown-open', 'Non-healing mouth ulcer'], ['fa-circle-dot', 'New lump or swelling'],
                ['fa-weight-scale', 'Unexplained weight loss'], ['fa-head-side-cough', 'Persistent cough or hoarseness'],
                ['fa-droplet', 'Unusual bleeding'], ['fa-utensils', 'Difficulty swallowing'],
            ] as [$icon, $label])
                <div class="sign" data-aos="fade-up" data-aos-delay="{{ $loop->index * 60 }}"><i class="fa-solid {{ $icon }}"></i><h6>{{ $label }}</h6></div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= MYTHS VS FACTS ================= --}}
<section class="section bg-soft">
    <div class="container">
        <div class="text-center mb-5" data-aos="fade-up">
            <span class="eyebrow">Myths vs facts</span>
            <h2 class="section-title">Don't let myths <span>delay treatment</span></h2>
            <p class="section-lead">Fear and misinformation stop many patients from seeking timely care. Here are the facts.</p>
        </div>
        <div class="row g-4">
            @foreach([
                ['Cancer is always a death sentence.', 'Many cancers are curable, especially when detected early. Even advanced cancers can often be controlled for years.'],
                ['A biopsy or surgery makes cancer spread.', 'A properly performed biopsy does not spread cancer. It is the only way to confirm the diagnosis and plan the right treatment.'],
                ['Cancer is contagious.', 'Cancer cannot spread from person to person through touch, food or living together. Caring for a loved one is completely safe.'],
                ['Only smokers get oral cancer.', 'Chewing tobacco, gutkha, khaini, paan with tobacco, areca nut and alcohol are major causes of mouth cancer in India.'],
                ['No one in my family had cancer, so I am safe.', 'Most cancers are not inherited. Lifestyle, age and other factors play a bigger role, so stay alert to warning signs.'],
                ['Chemotherapy side effects are unbearable.', 'Modern supportive medicines prevent or control most side effects. Many patients continue daily activities during treatment.'],
            ] as [$myth, $fact])
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">
                    <div class="myth-card">
                        <div class="myth"><span>Myth</span>{{ $myth }}</div>
                        <div class="fact"><span><i class="fa-solid fa-check"></i> Fact</span>{{ $fact }}</div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ================= APPOINTMENT ================= --}}
<section class="section dark-section" id="book">
    <div class="container position-relative">
        <div class="row g-5 align-items-center">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="eyebrow light">Appointment</span>
                <h2 class="section-title text-white">Take the first step <span>today</span></h2>
                <p class="text-soft mb-4">Fill in the form and our team will call you to confirm a convenient time. For urgent help, call us directly.</p>
                @foreach($h['phones'] as $p)
                    <div class="info-tile"><div class="ic"><i class="fa-solid fa-phone"></i></div>
                        <div><h6>{{ $loop->first ? 'Appointments' : 'Helpline' }}</h6><a href="tel:+91{{ $p }}">+91 {{ $p }}</a></div></div>
                @endforeach
                <div class="info-tile"><div class="ic"><i class="fa-brands fa-whatsapp"></i></div>
                    <div><h6>WhatsApp</h6><a href="https://wa.me/{{ $h['whatsapp'] }}" target="_blank" rel="noopener">Send your reports</a></div></div>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="form-card">
                    <h4 class="mb-1">Book a Consultation</h4>
                    <p class="text-muted-c small mb-4">With {{ $h['doctor']['name'] }}</p>
                    @include('partials.alerts')
                    @include('partials.appointment-form', ['compact' => true])
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ================= TESTIMONIALS ================= --}}
@if($testimonials->isNotEmpty())
<section class="section bg-soft">
    <div class="container">
        <div class="row align-items-end mb-5 g-4">
            <div class="col-lg-7" data-aos="fade-up">
                <span class="eyebrow">Patient stories</span>
                <h2 class="section-title mb-0">Words of <span>hope</span> from our patients</h2>
            </div>
            <div class="col-lg-5 text-lg-end" data-aos="fade-up">
                <a href="{{ route('testimonials') }}" class="btn btn-outline-c">Read all &amp; share yours</a>
            </div>
        </div>
        <div class="swiper testi-swiper" data-aos="fade-up">
            <div class="swiper-wrapper">
                @foreach($testimonials as $t)
                    <div class="swiper-slide">@include('partials.testimonial-card')</div>
                @endforeach
            </div>
            <div class="swiper-pagination"></div>
        </div>
    </div>
</section>
@endif

{{-- ================= LATEST ARTICLES ================= --}}
@if($articles->isNotEmpty())
<section class="section">
    <div class="container">
        <div class="row align-items-end mb-5 g-4">
            <div class="col-lg-7" data-aos="fade-up">
                <span class="eyebrow">Health blog</span>
                <h2 class="section-title mb-0">Learn, stay aware, <span>stay ahead</span></h2>
            </div>
            <div class="col-lg-5 text-lg-end" data-aos="fade-up">
                <a href="{{ route('blog') }}" class="btn btn-outline-c">All articles</a>
                <a href="{{ route('patient-guide') }}" class="btn btn-primary-c ms-2">Patient Guide</a>
            </div>
        </div>
        <div class="row g-4">
            @foreach($articles as $a)
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ $loop->index * 80 }}">@include('partials.article-card')</div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ================= FAQ ================= --}}
<section class="section bg-soft">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-5" data-aos="fade-right">
                <span class="eyebrow">FAQs</span>
                <h2 class="section-title">Questions, <span>answered</span></h2>
                <p class="text-muted-c">Can't find what you are looking for? Our care team is happy to help.</p>
                <a href="{{ route('contact') }}" class="btn btn-primary-c mt-2">Contact Us <span class="btn-arrow"><i class="fa-solid fa-arrow-right"></i></span></a>
            </div>
            <div class="col-lg-7" data-aos="fade-left">
                <div class="accordion faq" id="faqHome">
                    @foreach($faqs as $f)
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button class="accordion-button {{ $loop->first ? '' : 'collapsed' }}" type="button" data-bs-toggle="collapse" data-bs-target="#fq{{ $f->id }}">{{ $f->question }}</button>
                            </h2>
                            <div id="fq{{ $f->id }}" class="accordion-collapse collapse {{ $loop->first ? 'show' : '' }}" data-bs-parent="#faqHome">
                                <div class="accordion-body">{{ $f->answer }}</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
