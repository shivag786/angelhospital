@extends('admin.layout')
@section('title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    @foreach([
        ['Total Appointments', $stats['total'], 'fa-calendar-days', 'var(--grad)', route('admin.appointments.index')],
        ['Pending Requests', $stats['pending'], 'fa-hourglass-half', 'linear-gradient(135deg,#f7b500,#f59e0b)', route('admin.appointments.index', ['status' => 'pending'])],
        ["Today's Appointments", $stats['today'], 'fa-calendar-day', 'var(--grad-accent)', route('admin.appointments.index', ['date' => today()->toDateString()])],
        ['Unread Messages', $stats['messages'], 'fa-envelope', 'linear-gradient(135deg,#6366f1,#8b5cf6)', route('admin.messages.index')],
    ] as [$label, $value, $icon, $bg, $link])
        <div class="col-xl-3 col-sm-6">
            <a href="{{ $link }}" class="card-c kpi text-reset">
                <div class="ic" style="background:{{ $bg }}"><i class="fa-solid {{ $icon }}"></i></div>
                <div><h3>{{ $value }}</h3><p>{{ $label }}</p></div>
            </a>
        </div>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-xl-8">
        <div class="card-c p-4 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Upcoming Appointments</h6>
                <a href="{{ route('admin.appointments.index') }}" class="small">View all</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Patient</th><th>Department</th><th>Date &amp; Time</th><th>Status</th></tr></thead>
                    <tbody>
                    @forelse($upcoming as $a)
                        <tr>
                            <td><strong>{{ $a->name }}</strong><br><a href="tel:{{ $a->phone }}" class="small">{{ $a->phone }}</a></td>
                            <td class="small">{{ $a->speciality?->name ?? 'General' }}</td>
                            <td class="small">{{ $a->preferred_date->format('d M Y') }}<br><span class="text-muted-c">{{ $a->preferred_time }}</span></td>
                            <td><span class="badge rounded-pill text-bg-{{ $a->statusColor() }}">{{ ucfirst($a->status) }}</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted-c py-5"><i class="fa-regular fa-calendar fs-2 d-block mb-2"></i>No upcoming appointments</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card-c p-4 mb-4">
            <h6 class="mb-4">Requests received, last 7 days</h6>
            @php($max = max(1, $week->max('total')))
            <div class="bar-chart">
                @foreach($week as $d)
                    <div class="bar"><b>{{ $d['total'] }}</b><span style="height:{{ max(3, $d['total'] / $max * 120) }}px"></span>{{ $d['label'] }}</div>
                @endforeach
            </div>
        </div>
        <div class="card-c p-4">
            <h6 class="mb-3">By Status</h6>
            @foreach(\App\Models\Appointment::STATUSES as $s)
                @php($n = $statusCounts[$s] ?? 0)
                <div class="d-flex justify-content-between small mb-1"><span>{{ ucfirst($s) }}</span><strong>{{ $n }}</strong></div>
                <div class="progress mb-3" style="height:8px"><div class="progress-bar bg-{{ (new \App\Models\Appointment(['status' => $s]))->statusColor() }}" style="width:{{ $stats['total'] ? $n / $stats['total'] * 100 : 0 }}%"></div></div>
            @endforeach
            @if($stats['reviews'])
                <a href="{{ route('admin.testimonials.index') }}" class="alert alert-warning d-block small mb-0 mt-2 rounded-3"><i class="fa-regular fa-star me-1"></i>{{ $stats['reviews'] }} testimonial(s) awaiting review</a>
            @endif
        </div>
    </div>
</div>

<div class="row g-4 mt-1">
    <div class="col-xl-4 col-md-6">
        <div class="card-c p-4 h-100">
            <h6 class="mb-3">Most requested departments</h6>
            @php($topMax = max(1, $topSpecialities->max('appointments_count') ?? 1))
            @forelse($topSpecialities as $s)
                <div class="d-flex justify-content-between small mb-1"><span><i class="fa-solid {{ $s->icon }} me-2" style="color:var(--secondary)"></i>{{ $s->name }}</span><strong>{{ $s->appointments_count }}</strong></div>
                <div class="progress mb-3" style="height:7px"><div class="progress-bar" style="width:{{ $s->appointments_count / $topMax * 100 }}%;background:var(--secondary)"></div></div>
            @empty
                <p class="small text-muted-c mb-0">No department-specific bookings yet.</p>
            @endforelse
            <div class="small text-muted-c mt-2 pt-2 border-top">This month: <strong class="text-dark">{{ $stats['month'] }}</strong> appointment request(s)</div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6">
        <div class="card-c p-4 h-100">
            <div class="d-flex justify-content-between mb-3"><h6 class="mb-0">Latest messages</h6><a href="{{ route('admin.messages.index') }}" class="small">View all</a></div>
            @forelse($latestMessages as $m)
                <div class="d-flex gap-3 mb-3">
                    <span class="rounded-3 d-grid text-white fw-bold flex-shrink-0" style="width:38px;height:38px;place-items:center;background:var(--grad)">{{ strtoupper(substr($m->name, 0, 1)) }}</span>
                    <div class="small"><strong>{{ $m->name }}</strong> @unless($m->is_read)<span class="badge bg-danger">New</span>@endunless
                        <div class="text-muted-c">{{ \Illuminate\Support\Str::limit($m->message, 60) }}</div>
                        <small class="text-muted-c">{{ $m->created_at->diffForHumans() }}</small></div>
                </div>
            @empty
                <p class="small text-muted-c mb-0">No messages yet.</p>
            @endforelse
        </div>
    </div>
    <div class="col-xl-4">
        <div class="card-c p-4 h-100">
            <div class="d-flex justify-content-between mb-3"><h6 class="mb-0">Health blog</h6><a href="{{ route('admin.articles.create') }}" class="small">+ New article</a></div>
            <div class="d-flex gap-3 mb-3">
                <div class="flex-fill p-3 rounded-4" style="background:var(--secondary-soft)"><h4 class="mb-0">{{ $stats['articles'] }}</h4><small class="text-muted-c">Published</small></div>
                <div class="flex-fill p-3 rounded-4" style="background:var(--accent-soft)"><h4 class="mb-0">{{ $stats['article_views'] }}</h4><small class="text-muted-c">Total reads</small></div>
            </div>
            <small class="text-muted-c fw-bold d-block mb-2">MOST READ</small>
            @foreach($popularArticles as $a)
                <a href="{{ route('blog.show', $a) }}" target="_blank" class="d-flex justify-content-between small py-2 border-bottom text-reset"><span class="text-truncate me-2">{{ $a->title }}</span><span class="text-muted-c text-nowrap"><i class="fa-regular fa-eye me-1"></i>{{ $a->views }}</span></a>
            @endforeach
        </div>
    </div>
</div>
@endsection
