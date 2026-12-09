@extends('admin.layout')
@section('title', 'Health Articles')

@section('content')
<div class="card-c p-4">
    <div class="d-flex flex-wrap gap-2 justify-content-between mb-4">
        <form class="d-flex gap-2" method="GET"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search title"><button class="btn btn-light px-3"><i class="fa-solid fa-magnifying-glass"></i></button></form>
        <a href="{{ route('admin.articles.create') }}" class="btn btn-primary-c py-2"><i class="fa-solid fa-plus me-1"></i> New Article</a>
    </div>
    <div class="table-responsive">
        <table class="table">
            <thead><tr><th>Article</th><th>Category</th><th>Published</th><th>Views</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse($articles as $a)
                <tr>
                    <td>
                        <div class="d-flex gap-3 align-items-center">
                            <span class="rounded-3 d-grid text-white flex-shrink-0 cat-{{ \Illuminate\Support\Str::slug($a->category) }}" style="width:42px;height:42px;place-items:center"><i class="fa-solid {{ $a->icon }}"></i></span>
                            <div><strong>{{ $a->title }}</strong><br><small class="text-muted-c">{{ $a->speciality?->name ?? 'General' }} &middot; {{ $a->readTime() }} min read</small></div>
                        </div>
                    </td>
                    <td><span class="badge-cat">{{ $a->category }}</span></td>
                    <td class="small">{{ $a->published_at?->format('d M Y') ?? '-' }}</td>
                    <td class="small"><i class="fa-regular fa-eye me-1 text-muted-c"></i>{{ $a->views }}</td>
                    <td><span class="badge rounded-pill text-bg-{{ $a->is_published ? 'success' : 'secondary' }}">{{ $a->is_published ? 'Published' : 'Draft' }}</span></td>
                    <td class="text-end text-nowrap">
                        @if($a->is_published)<a href="{{ route('blog.show', $a) }}" target="_blank" class="btn btn-sm btn-light rounded-pill px-3" title="View"><i class="fa-solid fa-arrow-up-right-from-square"></i></a>@endif
                        <a href="{{ route('admin.articles.edit', $a) }}" class="btn btn-sm btn-light rounded-pill px-3"><i class="fa-solid fa-pen-to-square"></i></a>
                        <form action="{{ route('admin.articles.destroy', $a) }}" method="POST" class="d-inline" onsubmit="return confirm('Delete this article?')">@csrf @method('DELETE')
                            <button class="btn btn-sm btn-light text-danger rounded-pill px-3"><i class="fa-solid fa-trash"></i></button></form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted-c py-5">No articles yet.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $articles->links() }}
</div>
@endsection
