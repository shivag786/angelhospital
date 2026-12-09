@extends('admin.layout')
@section('title', 'Contact Messages')

@section('content')
<div class="card-c p-4">
    @forelse($messages as $m)
        <div class="d-flex gap-3 p-3 rounded-4 mb-3 {{ $m->is_read ? 'bg-light' : '' }}" style="{{ $m->is_read ? '' : 'border-left:4px solid var(--accent);background:var(--accent-soft)' }}">
            <span class="rounded-circle d-grid text-white fw-bold flex-shrink-0" style="width:44px;height:44px;place-items:center;background:var(--grad)">{{ strtoupper(substr($m->name, 0, 1)) }}</span>
            <div class="flex-grow-1">
                <div class="d-flex justify-content-between flex-wrap gap-2">
                    <div><strong>{{ $m->name }}</strong> @unless($m->is_read)<span class="badge bg-danger ms-1">New</span>@endunless
                        <div class="small text-muted-c"><a href="tel:{{ $m->phone }}">{{ $m->phone }}</a>@if($m->email) &middot; <a href="mailto:{{ $m->email }}">{{ $m->email }}</a>@endif &middot; {{ $m->created_at->format('d M Y, h:i A') }}</div></div>
                    <div class="d-flex gap-1">
                        <form action="{{ route('admin.messages.toggle', $m) }}" method="POST">@csrf @method('PATCH')<button class="btn btn-sm btn-light rounded-pill px-3" title="Toggle read"><i class="fa-regular {{ $m->is_read ? 'fa-envelope' : 'fa-envelope-open' }}"></i></button></form>
                        <form action="{{ route('admin.messages.destroy', $m) }}" method="POST" onsubmit="return confirm('Delete message?')">@csrf @method('DELETE')<button class="btn btn-sm btn-light text-danger rounded-pill px-3"><i class="fa-solid fa-trash"></i></button></form>
                    </div>
                </div>
                @if($m->subject)<div class="fw-semibold mt-2">{{ $m->subject }}</div>@endif
                <p class="mb-0 mt-1 small">{{ $m->message }}</p>
            </div>
        </div>
    @empty
        <p class="text-center text-muted-c py-5 mb-0"><i class="fa-regular fa-envelope fs-2 d-block mb-2"></i>No messages yet.</p>
    @endforelse
    {{ $messages->links() }}
</div>
@endsection
