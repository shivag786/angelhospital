@extends('admin.layout')
@section('title', 'Homepage Banners')

@section('content')
<div class="card-c p-4">
    <div class="d-flex flex-wrap gap-2 justify-content-between align-items-center mb-4">
        <p class="text-muted-c mb-0">Active banners rotate at the top of the homepage, lowest order first.</p>
        <a href="{{ route('admin.banners.create') }}" class="btn btn-primary-c py-2"><i class="fa-solid fa-plus me-1"></i> New Banner</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Order</th><th>Banner</th><th>Link</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($banners as $b)
                <tr>
                    <td>{{ $b->sort_order }}</td>
                    <td>
                        <div class="d-flex gap-3 align-items-center">
                            <img src="{{ $b->imageUrl() }}" alt="" class="rounded-3 flex-shrink-0" style="width:120px;height:60px;object-fit:cover;object-position:center {{ $b->image_position }}">
                            <div><strong>{{ $b->title ?: 'Image only' }}</strong><br><small class="text-muted-c">{{ $b->badge_text }} <b>{{ $b->badge_highlight }}</b></small></div>
                        </div>
                    </td>
                    <td class="small text-break">{{ $b->link_url ?: '-' }}</td>
                    <td><span class="badge rounded-pill text-bg-{{ $b->is_active ? 'success' : 'secondary' }}">{{ $b->is_active ? 'Active' : 'Hidden' }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('admin.banners.edit', $b) }}" class="btn btn-sm btn-light rounded-pill px-3" title="Edit"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="{{ route('admin.banners.destroy', $b) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this banner?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger rounded-pill px-3" title="Delete"><i class="fa-solid fa-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted-c py-5">No banners yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
