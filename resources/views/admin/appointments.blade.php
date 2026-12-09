@extends('admin.layout')
@section('title', 'Appointments')

@section('content')
<div class="card-c p-4">
    <form class="row g-2 mb-4" method="GET">
        <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search name, phone or reference"></div>
        <div class="col-md-3"><select name="status" class="form-select"><option value="">All statuses</option>
            @foreach($statuses as $s)<option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>@endforeach</select></div>
        <div class="col-md-3"><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
        <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary-c flex-fill py-2"><i class="fa-solid fa-filter"></i></button><a href="{{ route('admin.appointments.index') }}" class="btn btn-light py-2">Reset</a></div>
    </form>
    <div class="d-flex justify-content-between align-items-center mb-3">
        <small class="text-muted-c">{{ $appointments->total() }} appointment(s)</small>
        <a href="{{ route('admin.appointments.export', request()->query()) }}" class="btn btn-sm btn-outline-c py-2 px-3"><i class="fa-solid fa-file-csv me-1"></i> Export to Excel (CSV)</a>
    </div>

    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Ref / Received</th><th>Patient</th><th>Department</th><th>Preferred</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($appointments as $a)
                <tr>
                    <td><code>{{ $a->reference }}</code><br><small class="text-muted-c">{{ $a->created_at->diffForHumans() }}</small></td>
                    <td>
                        <strong>{{ $a->name }}</strong>
                        @if($a->age || $a->gender)<small class="text-muted-c">({{ collect([$a->age ? $a->age . 'y' : null, $a->gender ? ucfirst($a->gender[0]) : null])->filter()->join('/') }})</small>@endif
                        <br><a href="tel:{{ $a->phone }}" class="small"><i class="fa-solid fa-phone me-1"></i>{{ $a->phone }}</a>
                        <a href="https://wa.me/91{{ substr(preg_replace('/\D/', '', $a->phone), -10) }}" target="_blank" class="small text-success ms-2"><i class="fa-brands fa-whatsapp"></i></a>
                        @if($a->message)<div class="small text-muted-c mt-1" style="max-width:260px">{{ \Illuminate\Support\Str::limit($a->message, 90) }}</div>@endif
                    </td>
                    <td class="small">{{ $a->speciality?->name ?? 'General' }}</td>
                    <td class="small">{{ $a->preferred_date->format('d M Y') }}<br><span class="text-muted-c">{{ $a->preferred_time }}</span></td>
                    <td><span class="badge rounded-pill text-bg-{{ $a->statusColor() }}">{{ ucfirst($a->status) }}</span></td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-sm btn-light rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#m{{ $a->id }}"><i class="fa-solid fa-pen-to-square"></i></button>
                        <form action="{{ route('admin.appointments.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this appointment?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger rounded-pill px-3"><i class="fa-solid fa-trash"></i></button></form>

                        <div class="modal fade text-start" id="m{{ $a->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered"><div class="modal-content rounded-4 border-0">
                                <form action="{{ route('admin.appointments.update', $a) }}" method="POST">@csrf @method('PATCH')
                                    <div class="modal-header border-0"><h5 class="modal-title">{{ $a->name }} &middot; <code>{{ $a->reference }}</code></h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                    <div class="modal-body">
                                        @if($a->email)<p class="small mb-2"><i class="fa-regular fa-envelope me-1"></i>{{ $a->email }}</p>@endif
                                        @if($a->message)<p class="small bg-light p-3 rounded-3 text-wrap">{{ $a->message }}</p>@endif
                                        <label class="form-label">Status</label>
                                        <select name="status" class="form-select mb-3">@foreach($statuses as $s)<option value="{{ $s }}" @selected($a->status === $s)>{{ ucfirst($s) }}</option>@endforeach</select>
                                        <label class="form-label">Internal note</label>
                                        <textarea name="admin_note" rows="3" class="form-control">{{ $a->admin_note }}</textarea>
                                    </div>
                                    <div class="modal-footer border-0"><button class="btn btn-primary-c py-2">Save</button></div>
                                </form>
                            </div></div>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted-c py-5">No appointments found.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $appointments->links() }}
</div>
@endsection
