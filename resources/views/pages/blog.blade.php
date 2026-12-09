@extends('layouts.app')
@section('title', 'Health Blog: Cancer Awareness Articles')
@section('meta_description', 'Simple, trustworthy articles on cancer warning signs, prevention, treatment and patient care from Angel Hospital, Gwalior.')

@section('content')
@include('partials.page-header', ['title' => 'Health Blog', 'eyebrow' => 'Cancer awareness & patient education'])

<section class="section bg-soft">
    <div class="container">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-5" data-aos="fade-up">
            <div class="filter-pills">
                <a href="{{ route('blog') }}" class="{{ request('category') ? '' : 'active' }}">All</a>
                @foreach($categories as $c)
                    <a href="{{ route('blog', ['category' => $c]) }}" class="{{ request('category') === $c ? 'active' : '' }}">{{ $c }}</a>
                @endforeach
            </div>
            <form action="{{ route('blog') }}" class="input-icon blog-search">
                <i class="fa-solid fa-magnifying-glass"></i>
                @if(request('category'))<input type="hidden" name="category" value="{{ request('category') }}">@endif
                <input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search articles...">
            </form>
        </div>

        @if($featured)
            <a href="{{ route('blog.show', $featured) }}" class="featured-article mb-5" data-aos="fade-up">
                <div class="row g-0 align-items-stretch">
                    <div class="col-lg-5"><div class="cover cat-{{ \Illuminate\Support\Str::slug($featured->category) }}"><i class="fa-solid {{ $featured->icon }}"></i></div></div>
                    <div class="col-lg-7"><div class="p-4 p-lg-5">
                        <span class="badge-cat">Latest &middot; {{ $featured->category }}</span>
                        <h2 class="mt-3 mb-3">{{ $featured->title }}</h2>
                        <p class="text-muted-c">{{ $featured->excerpt }}</p>
                        <div class="meta mb-4"><span><i class="fa-regular fa-calendar"></i>{{ $featured->published_at->format('d M Y') }}</span><span><i class="fa-regular fa-clock"></i>{{ $featured->readTime() }} min read</span></div>
                        <span class="btn btn-primary-c">Read Article <span class="btn-arrow"><i class="fa-solid fa-arrow-right"></i></span></span>
                    </div></div>
                </div>
            </a>
        @endif

        <div class="row g-4">
            @forelse($articles as $a)
                @continue($featured && $a->is($featured))
                <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="{{ ($loop->index % 3) * 80 }}">@include('partials.article-card')</div>
            @empty
                <div class="col-12 text-center py-5 text-muted-c"><i class="fa-regular fa-folder-open fs-1 d-block mb-3"></i>No articles found.</div>
            @endforelse
        </div>
        <div class="mt-5 d-flex justify-content-center">{{ $articles->links() }}</div>
    </div>
</section>
@endsection
