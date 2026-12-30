@php($h = config('hospital'))
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Best Cancer Hospital in Gwalior') | {{ $h['short_name'] }}</title>
    <meta name="description" content="@yield('meta_description', 'Angel Multispeciality & Cancer Hospital, Gwalior: ICU, emergency, trauma & burn unit, modular operation theatre and comprehensive surgical cancer care under one roof.')">
    <meta name="theme-color" content="#0040a0">
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><rect x='4' y='4' width='92' height='92' rx='26' fill='%230040a0'/><path d='M42 22h16v20h20v16H58v20H42V58H22V42h20z' fill='%23e00070'/></svg>">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Noto+Sans+Devanagari:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}?v=15" rel="stylesheet">
    @stack('styles')
</head>
<body>

{{-- Top bar --}}
<div class="topbar d-none d-lg-block">
    <div class="container d-flex justify-content-between align-items-center">
        <div>
            <i class="fa-solid fa-location-dot me-1"></i> Central Jail Road, Lashkar, Gwalior
            <span class="sep">|</span>
            <i class="fa-regular fa-clock me-1"></i> Mon - Sat: 10:00 AM - 07:00 PM
        </div>
        <div class="d-flex align-items-center">
            @foreach($h['phones'] as $p)
                <a href="tel:+91{{ $p }}" class="me-3"><i class="fa-solid fa-phone me-1"></i> +91 {{ $p }}</a>
            @endforeach
            <span class="emergency">24x7 Emergency Support</span>
        </div>
    </div>
</div>

{{-- Navbar: floating pill --}}
<div class="nav-wrap">
    <div class="container">
        <nav class="navbar navbar-expand-lg main-nav">
            <a class="navbar-brand brand me-0" href="{{ route('home') }}">@include('partials.logo')</a>
            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#nav" aria-label="Toggle navigation">
                <i class="fa-solid fa-bars-staggered fs-4 text-primary-c"></i>
            </button>
            <div class="collapse navbar-collapse" id="nav">
                <ul class="navbar-nav mx-auto gap-1">
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a></li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('about', 'about-hospital') ? 'active' : '' }}" href="{{ route('about-hospital') }}" data-bs-toggle="dropdown">About Us</a>
                        <ul class="dropdown-menu dropdown-simple">
                            <li><a class="dropdown-item" href="{{ route('about-hospital') }}"><i class="fa-solid fa-hospital"></i> About the Hospital</a></li>
                            <li><a class="dropdown-item" href="{{ route('about-hospital') }}#infrastructure"><i class="fa-solid fa-bed-pulse"></i> Hospital Infrastructure</a></li>
                            <li><a class="dropdown-item" href="{{ route('about-hospital') }}#achievements"><i class="fa-solid fa-trophy"></i> Our Achievements</a></li>
                            <li><a class="dropdown-item" href="{{ route('about-hospital') }}#patient-care"><i class="fa-solid fa-hand-holding-medical"></i> Patient Care &amp; Rehabilitation</a></li>
                            <li><a class="dropdown-item" href="{{ route('about') }}"><i class="fa-solid fa-user-doctor"></i> About Doctor</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('speciality*') ? 'active' : '' }}" href="{{ route('specialities') }}" data-bs-toggle="dropdown">Cancer Care</a>
                        <ul class="dropdown-menu">
                            @foreach($navSpecialities as $s)
                                <li><a class="dropdown-item" href="{{ route('speciality', $s) }}"><i class="fa-solid {{ $s->icon }}"></i> {{ $s->name }}</a></li>
                            @endforeach
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item fw-semibold" href="{{ route('specialities') }}"><i class="fa-solid fa-grip"></i> View all specialities</a></li>
                            <li><a class="dropdown-item fw-semibold" href="{{ route('about-hospital') }}#surgical-specialities"><i class="fa-solid fa-kit-medical"></i> Surgical Specialities</a></li>
                        </ul>
                    </li>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle {{ request()->routeIs('blog*', 'patient-guide', 'testimonials') ? 'active' : '' }}" href="#" data-bs-toggle="dropdown">For Patients</a>
                        <ul class="dropdown-menu dropdown-simple">
                            <li><a class="dropdown-item" href="{{ route('patient-guide') }}"><i class="fa-solid fa-book-medical"></i> Patient &amp; Family Guide</a></li>
                            <li><a class="dropdown-item" href="{{ route('blog') }}"><i class="fa-solid fa-newspaper"></i> Health Blog</a></li>
                            <li><a class="dropdown-item" href="{{ route('testimonials') }}"><i class="fa-solid fa-comments"></i> Patient Stories</a></li>
                            <li><a class="dropdown-item" href="{{ route('appointment') }}"><i class="fa-regular fa-calendar-check"></i> Book Appointment</a></li>
                        </ul>
                    </li>
                    <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Contact</a></li>
                </ul>
                <a href="tel:+91{{ $h['phones'][0] }}" class="nav-call"><i class="fa-solid fa-phone-volume"></i><span>Call us<strong>{{ $h['phones'][0] }}</strong></span></a>
                <a href="{{ route('appointment') }}" class="btn btn-accent">Book Visit</a>
            </div>
        </nav>
    </div>
</div>

<main>
    @yield('content')
</main>

{{-- Pre-footer CTA --}}
@unless(request()->routeIs('appointment'))
<section class="pre-footer">
    <div class="container">
        <div class="box" data-aos="zoom-in">
            <div class="row align-items-center g-4 position-relative">
                <div class="col-lg-7">
                    <h2 class="mb-2">Your fight is <em>our fight.</em></h2>
                    <p class="mb-0">Talk to {{ $h['doctor']['name'] }} today. Early action makes all the difference.</p>
                </div>
                <div class="col-lg-5 d-flex flex-wrap gap-3 justify-content-lg-end justify-content-center">
                    <a href="{{ route('appointment') }}" class="btn btn-accent btn-lg">Book Appointment <span class="btn-arrow"><i class="fa-solid fa-arrow-right"></i></span></a>
                    <a href="tel:+91{{ $h['phones'][0] }}" class="btn btn-glass btn-lg"><i class="fa-solid fa-phone me-2"></i>{{ $h['phones'][0] }}</a>
                </div>
            </div>
        </div>
    </div>
</section>
@endunless

{{-- Footer --}}
<footer class="footer" @if(request()->routeIs('appointment')) style="padding-top:80px" @endif>
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-4 col-md-6">
                <a href="{{ route('home') }}" class="brand mb-3">@include('partials.logo')</a>
                <p class="mt-3">{{ $h['name'] }}, Gwalior: multispeciality healthcare, advanced surgical treatment and comprehensive cancer care under one roof.</p>
                <p class="fw-semibold mb-2">{{ $h['tagline'] }}</p>
                <p class="hi small mb-3">{{ $h['name_hi'] }}</p>
                <div class="social">
                    <a href="{{ $h['social']['facebook'] }}" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="{{ $h['social']['instagram'] }}" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="{{ $h['social']['youtube'] }}" aria-label="YouTube"><i class="fa-brands fa-youtube"></i></a>
                    <a href="https://wa.me/{{ $h['whatsapp'] }}" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6">
                <h5>Quick Links</h5>
                <ul>
                    <li><a href="{{ route('home') }}"><i class="fa-solid fa-chevron-right"></i>Home</a></li>
                    <li><a href="{{ route('about-hospital') }}"><i class="fa-solid fa-chevron-right"></i>About Us</a></li>
                    <li><a href="{{ route('about') }}"><i class="fa-solid fa-chevron-right"></i>About Doctor</a></li>
                    <li><a href="{{ route('specialities') }}"><i class="fa-solid fa-chevron-right"></i>Specialities</a></li>
                    <li><a href="{{ route('appointment') }}"><i class="fa-solid fa-chevron-right"></i>Appointment</a></li>
                    <li><a href="{{ route('testimonials') }}"><i class="fa-solid fa-chevron-right"></i>Patient Stories</a></li>
                    <li><a href="{{ route('blog') }}"><i class="fa-solid fa-chevron-right"></i>Health Blog</a></li>
                    <li><a href="{{ route('patient-guide') }}"><i class="fa-solid fa-chevron-right"></i>Patient Guide</a></li>
                    <li><a href="{{ route('contact') }}"><i class="fa-solid fa-chevron-right"></i>Contact Us</a></li>
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Our Specialities</h5>
                <ul>
                    @foreach($navSpecialities->take(7) as $s)
                        <li><a href="{{ route('speciality', $s) }}"><i class="fa-solid fa-chevron-right"></i>{{ $s->name }}</a></li>
                    @endforeach
                </ul>
            </div>
            <div class="col-lg-3 col-md-6">
                <h5>Get In Touch</h5>
                <ul>
                    <li class="d-flex"><i class="fa-solid fa-location-dot mt-2"></i><span>{{ $h['address'] }}</span></li>
                    @foreach($h['phones'] as $p)
                        <li><a href="tel:+91{{ $p }}"><i class="fa-solid fa-phone"></i>+91 {{ $p }}</a></li>
                    @endforeach
                    <li><a href="mailto:{{ $h['email'] }}"><i class="fa-solid fa-envelope"></i>{{ $h['email'] }}</a></li>
                </ul>
                <ul class="hours mt-3">
                    @foreach($h['timings'] as $t)
                        <li><span>{{ $t['days'] }}</span><span>{{ $t['hours'] }}</span></li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
    <div class="container"><div class="footer-giant">Angel Hospital</div></div>
    <div class="footer-bottom">
        <div class="container d-flex flex-column flex-md-row justify-content-between gap-2">
            <span>&copy; {{ date('Y') }} {{ $h['name'] }}. All rights reserved.</span>
            <span>Reg. No. {{ $h['doctor']['reg_no'] }} &middot; Not for medico-legal purpose</span>
        </div>
    </div>
</footer>

{{-- Floating buttons --}}
<div class="float-actions">
    <a href="#" class="back-top" aria-label="Back to top" onclick="window.scrollTo({top:0});return false;"><i class="fa-solid fa-arrow-up"></i></a>
    <a href="tel:+91{{ $h['phones'][0] }}" class="fa-call" aria-label="Call"><i class="fa-solid fa-phone-volume"></i></a>
    <a href="https://wa.me/{{ $h['whatsapp'] }}?text={{ urlencode('Hello, I would like to book an appointment with Dr. Vinod Mudgal.') }}" target="_blank" rel="noopener" class="fa-wa" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
</div>

{{-- Mobile quick actions (2 x 2) --}}
<nav class="mobile-bar" aria-label="Quick actions">
    <a href="tel:+91{{ $h['phones'][1] ?? $h['phones'][0] }}" class="emergency"><i class="fa-solid fa-truck-medical"></i><span>Emergency &amp; Helpline</span></a>
    <a href="{{ route('appointment') }}"><i class="fa-regular fa-calendar-check"></i><span>Book an Appointment</span></a>
    <a href="{{ route('about') }}"><i class="fa-solid fa-user-doctor"></i><span>Meet the Doctor</span></a>
    <a href="https://wa.me/{{ $h['whatsapp'] }}?text={{ urlencode('Hello, I would like to share my medical reports for an opinion.') }}" target="_blank" rel="noopener"><i class="fa-regular fa-file-lines"></i><span>Share Your Reports</span></a>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="{{ asset('js/main.js') }}?v=7"></script>
@stack('scripts')
</body>
</html>
