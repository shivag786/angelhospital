@extends('admin.layout')
@section('title', 'Specialities')

@section('content')
<div class="card-c p-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <small class="text-muted-c">Shown in the menu, home page and booking form, in this order.</small>
        <a href="{{ route('admin.specialities.create') }}" class="btn btn-primary-c py-2"><i class="fa-solid fa-plus me-1"></i> Add Speciality</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>#</th><th>Speciality</th><th>Treatments</th><th>Appointments</th><th>Articles</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @foreach($specialities as $s)
                <tr>
                    <td class="text-muted-c">{{ $s->sort_order }}</td>
                    <td><div class="d-flex gap-3 align-items-center">
                        <span class="rounded-3 d-grid flex-shrink-0" style="width:40px;height:40px;place-items:center;background:var(--secondary-soft);color:var(--secondary)"><i class="fa-solid {{ $s->icon }}"></i></span>
                        <div><strong>{{ $s->name }}</strong><br><small class="hi text-muted-c">{{ $s->name_hi }}</small></div></div></td>
                    <td class="small">{{ count($s->treatments ?? []) }}</td>
                    <td class="small">{{ $s->appointments_count }}</td>
                    <td class="small">{{ $s->articles_count }}</td>
                    <td><span class="badge rounded-pill text-bg-{{ $s->is_active ? 'success' : 'secondary' }}">{{ $s->is_active ? 'Active' : 'Hidden' }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('speciality', $s) }}" target="_blank" class="btn btn-sm btn-light rounded-pill px-3"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>
                        <a href="{{ route('admin.specialities.edit', $s) }}" class="btn btn-sm btn-light rounded-pill px-3"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="{{ route('admin.specialities.destroy', $s) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete {{ $s->name }}? Linked appointments will become General.')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger rounded-pill px-3"><i class="fa-solid fa-trash"></i></button></form>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
