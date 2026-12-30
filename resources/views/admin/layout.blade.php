<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('title', 'Dashboard') | Angel Hospital Admin</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@600;700;800&family=DM+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}?v=14" rel="stylesheet">
    <style>
        body { background: #f0f7fa; font-size: 14.5px; padding-bottom: 0; }
        .sidebar { width: 250px; position: fixed; top: 0; bottom: 0; left: 0; overflow-y: auto; background: var(--primary-dark); color: #bccfe6; padding: 24px 16px; z-index: 1040; transition: .3s; }
        .sidebar .brand-text strong { color: #fff; }
        .sidebar .nav-link { color: #bccfe6; border-radius: 12px; padding: 11px 14px; margin-bottom: 4px; display: flex; align-items: center; gap: 12px; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { background: rgba(255,255,255,.12); color: #fff; }
        .sidebar .nav-link .badge { margin-left: auto; }
        .content { margin-left: 250px; padding: 28px; min-height: 100vh; }
        .admin-top { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .card-c { background: #fff; border-radius: 18px; box-shadow: var(--shadow-sm); border: 0; }
        .kpi { padding: 22px; display: flex; gap: 16px; align-items: center; }
        .kpi .ic { width: 54px; height: 54px; border-radius: 14px; display: grid; place-items: center; color: #fff; font-size: 1.3rem; }
        .kpi h3 { margin: 0; font-size: 1.7rem; }
        .kpi p { margin: 0; color: var(--muted); font-size: .85rem; }
        .table > :not(caption) > * > * { padding: .85rem .9rem; vertical-align: middle; }
        .table thead th { font-size: .78rem; text-transform: uppercase; letter-spacing: .5px; color: var(--muted); background: var(--bg-soft); border: 0; }
        .bar-chart { display: flex; align-items: flex-end; gap: 12px; height: 170px; }
        .bar-chart .bar { flex: 1; text-align: center; font-size: .75rem; color: var(--muted); display: flex; flex-direction: column; justify-content: flex-end; height: 100%; }
        .bar-chart .bar span { display: block; background: var(--grad); border-radius: 8px 8px 0 0; min-height: 4px; margin-bottom: 6px; }
        .bar-chart .bar b { color: var(--ink); }
        @media (max-width: 991.98px) { .sidebar { transform: translateX(-100%); } .sidebar.open { transform: none; } .content { margin-left: 0; padding: 18px; } }
    </style>
</head>
<body>
@php($pendingCount = \App\Models\Appointment::where('status', 'pending')->count())
@php($unread = \App\Models\ContactMessage::where('is_read', false)->count())
@php($reviewCount = \App\Models\Testimonial::where('is_approved', false)->count())
<aside class="sidebar" id="sidebar">
    <a href="{{ route('admin.dashboard') }}" class="brand mb-4 px-2">@include('partials.logo')</a>
    <nav class="nav flex-column mt-4">
        <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge-high"></i> Dashboard</a>
        <a class="nav-link {{ request()->routeIs('admin.appointments.*') ? 'active' : '' }}" href="{{ route('admin.appointments.index') }}"><i class="fa-regular fa-calendar-check"></i> Appointments @if($pendingCount)<span class="badge bg-danger rounded-pill">{{ $pendingCount }}</span>@endif</a>
        <a class="nav-link {{ request()->routeIs('admin.messages.*') ? 'active' : '' }}" href="{{ route('admin.messages.index') }}"><i class="fa-regular fa-envelope"></i> Messages @if($unread)<span class="badge bg-danger rounded-pill">{{ $unread }}</span>@endif</a>
        <a class="nav-link {{ request()->routeIs('admin.testimonials.*') ? 'active' : '' }}" href="{{ route('admin.testimonials.index') }}"><i class="fa-regular fa-star"></i> Testimonials @if($reviewCount)<span class="badge bg-warning text-dark rounded-pill">{{ $reviewCount }}</span>@endif</a>
        <small class="text-uppercase px-3 mt-3 mb-1 opacity-50" style="font-size:.7rem;letter-spacing:.1em">Website Content</small>
        <a class="nav-link {{ request()->routeIs('admin.banners.*') ? 'active' : '' }}" href="{{ route('admin.banners.index') }}"><i class="fa-regular fa-images"></i> Homepage Banners</a>
        <a class="nav-link {{ request()->routeIs('admin.articles.*') ? 'active' : '' }}" href="{{ route('admin.articles.index') }}"><i class="fa-regular fa-newspaper"></i> Health Articles</a>
        <a class="nav-link {{ request()->routeIs('admin.specialities.*') ? 'active' : '' }}" href="{{ route('admin.specialities.index') }}"><i class="fa-solid fa-ribbon"></i> Specialities</a>
        <a class="nav-link {{ request()->routeIs('admin.faqs.*') ? 'active' : '' }}" href="{{ route('admin.faqs.index') }}"><i class="fa-regular fa-circle-question"></i> FAQs</a>
        <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}"><i class="fa-solid fa-sliders"></i> Site Settings</a>
        <hr class="border-light opacity-25">
        <a class="nav-link" href="{{ route('home') }}" target="_blank"><i class="fa-solid fa-globe"></i> View Website</a>
        <form action="{{ route('admin.logout') }}" method="POST">@csrf
            <button class="nav-link border-0 bg-transparent w-100"><i class="fa-solid fa-right-from-bracket"></i> Logout</button>
        </form>
    </nav>
</aside>

<div class="content">
    <div class="admin-top">
        <div class="d-flex align-items-center gap-3">
            <button class="btn btn-light d-lg-none" onclick="document.getElementById('sidebar').classList.toggle('open')"><i class="fa-solid fa-bars"></i></button>
            <div><h4 class="mb-0">@yield('title', 'Dashboard')</h4><small class="text-muted-c">{{ now()->format('l, d M Y') }}</small></div>
        </div>
        <div class="d-flex align-items-center gap-2">
            <span class="avatar rounded-circle d-grid text-white fw-bold" style="width:40px;height:40px;place-items:center;background:var(--grad)">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
            <span class="d-none d-md-inline fw-semibold">{{ auth()->user()->name }}</span>
        </div>
    </div>
    @if(session('success'))<div class="alert alert-success rounded-4 border-0"><i class="fa-solid fa-circle-check me-2"></i>{{ session('success') }}</div>@endif
    @if($errors->any())<div class="alert alert-danger rounded-4 border-0">{{ $errors->first() }}</div>@endif
    @yield('content')
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
