@extends('layouts.app')
@php($h = config('hospital'))
@section('title', 'Patient Guide: What to Expect During Cancer Treatment')

@section('content')
@include('partials.page-header', ['title' => 'Patient & Family Guide', 'eyebrow' => 'Know what to expect', 'crumb' => 'Patient Guide'])

@php($guide = [
    ['first-visit', 'fa-door-open', 'Your First Visit', 'Come prepared so that the first consultation gives you clear answers.', [
        'Bring <strong>all reports</strong>: biopsy / histopathology, scans (CT, MRI, PET-CT with CDs), blood tests and previous prescriptions.',
        'Write down your symptoms, since when, and any medicines you take (including blood thinners, diabetes or BP medicines).',
        'Bring a family member: two people remember more than one.',
        'Note your questions in advance. No question is too small.',
        'Expect a detailed examination; further tests or a biopsy may be advised to confirm the diagnosis and stage.',
    ]],
    ['before-surgery', 'fa-user-nurse', 'Before Surgery', 'Good preparation leads to safer surgery and faster recovery.', [
        '<strong>Stop tobacco and alcohol</strong> completely, as early as possible. It reduces complications and helps healing.',
        'Complete the pre-operative tests and fitness check-ups (heart, lungs, anaesthesia) as advised.',
        'Tell us about all medicines, especially blood thinners. Some may need to be stopped days before surgery.',
        'Stay active: walking and breathing exercises before surgery improve recovery.',
        'Follow fasting instructions exactly on the day before surgery.',
    ]],
    ['chemotherapy', 'fa-syringe', 'During Chemotherapy', 'Most side effects today can be prevented or controlled well.', [
        'Take anti-nausea medicines exactly as prescribed, even if you feel fine.',
        '<strong>Fever of 100.4°F (38°C) or more is an emergency</strong> during chemotherapy. Call us immediately.',
        'Wash hands often, avoid crowded places and people with infections.',
        'Get blood tests done on time before each cycle.',
        'Report mouth sores, diarrhoea, breathlessness or unusual bleeding without delay.',
    ]],
    ['nutrition', 'fa-bowl-food', 'Nutrition', 'Eating well keeps you strong enough to complete treatment.', [
        'Include protein in every meal: dal, paneer, curd, eggs, milk, soya.',
        'Eat 5-6 small meals a day if appetite is low.',
        'Drink plenty of clean fluids: water, buttermilk, coconut water, soups.',
        'Eat freshly cooked, hot food during chemotherapy; avoid street food.',
        'Avoid unproven "cancer cure" diets and supplements, and always check with your doctor first.',
    ]],
    ['follow-up', 'fa-calendar-check', 'After Treatment & Follow-up', 'Regular follow-up is a vital part of cancer care.', [
        'Keep every follow-up appointment, even when you feel completely well.',
        'Follow-up visits are usually frequent in the first 2 years and spaced out later.',
        'Report any new lump, pain, weight loss or persistent symptom early.',
        'Return to normal activities gradually; light exercise like walking helps recovery.',
        'Stay tobacco-free for life to reduce the risk of a new cancer.',
    ]],
    ['caregivers', 'fa-hands-holding-child', 'For Caregivers', 'Families are the backbone of every cancer journey.', [
        'Keep a single file with all reports, prescriptions and discharge summaries in date order.',
        'Maintain a medicine chart and note side effects to share at each visit.',
        'Encourage, but do not force, food. Small frequent meals work best.',
        'Take care of your own rest and health too; share responsibilities in the family.',
        'Call us whenever in doubt. It is always better to ask.',
    ]],
])

<section class="section">
    <div class="container">
        <div class="row g-5">
            <div class="col-lg-3 d-none d-lg-block">
                <nav class="side-card guide-nav">
                    <small class="text-muted-c fw-bold text-uppercase d-block mb-2">On this page</small>
                    @foreach($guide as [$id, $icon, $title])
                        <a href="#{{ $id }}"><i class="fa-solid {{ $icon }}"></i>{{ $title }}</a>
                    @endforeach
                </nav>
            </div>
            <div class="col-lg-9">
                <div class="mb-5" data-aos="fade-up">
                    <span class="eyebrow">A guide for patients & families</span>
                    <h2 class="section-title">A cancer diagnosis feels overwhelming. <span>You are not alone.</span></h2>
                    <p class="text-muted-c">This guide answers practical questions about every stage of treatment at {{ $h['short_name'] }}. It is general advice; your own care plan may differ, so always follow your doctor's specific instructions.</p>
                </div>

                @foreach($guide as [$id, $icon, $title, $intro, $points])
                    <div class="guide-block" id="{{ $id }}" data-aos="fade-up">
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span class="guide-ic"><i class="fa-solid {{ $icon }}"></i></span>
                            <div><small class="text-muted-c fw-bold">STEP {{ $loop->iteration }}</small><h3 class="h4 mb-0">{{ $title }}</h3></div>
                        </div>
                        <p class="text-muted-c">{{ $intro }}</p>
                        <ul class="check-list">
                            @foreach($points as $p)<li>{!! $p !!}</li>@endforeach
                        </ul>
                    </div>
                @endforeach

                <div class="emergency-box" data-aos="fade-up">
                    <div class="d-flex gap-3 align-items-start">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <div>
                            <h5>Call us immediately if you have:</h5>
                            <p class="mb-2">High fever, uncontrolled bleeding, severe pain, breathlessness, persistent vomiting, or a wound that becomes red, swollen or discharges pus after surgery.</p>
                            <a href="tel:+91{{ $h['phones'][count($h['phones']) - 1] }}" class="btn btn-accent btn-sm"><i class="fa-solid fa-phone me-2"></i>+91 {{ $h['phones'][count($h['phones']) - 1] }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@if($articles->isNotEmpty())
<section class="section bg-soft">
    <div class="container">
        <h3 class="mb-4">Helpful reading</h3>
        <div class="row g-4">
            @foreach($articles as $a)<div class="col-lg-4 col-md-6">@include('partials.article-card')</div>@endforeach
        </div>
    </div>
</section>
@endif
@endsection
