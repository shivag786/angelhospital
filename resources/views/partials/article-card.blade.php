<a href="{{ route('blog.show', $a) }}" class="article-card">
    <div class="cover cat-{{ \Illuminate\Support\Str::slug($a->category) }}">
        <i class="fa-solid {{ $a->icon }}"></i>
        <span class="cat">{{ $a->category }}</span>
    </div>
    <div class="body">
        <div class="meta"><span><i class="fa-regular fa-calendar"></i>{{ $a->published_at->format('d M Y') }}</span><span><i class="fa-regular fa-clock"></i>{{ $a->readTime() }} min read</span></div>
        <h5>{{ $a->title }}</h5>
        <p>{{ \Illuminate\Support\Str::limit($a->excerpt, 120) }}</p>
        <span class="read">Read article <i class="fa-solid fa-arrow-right"></i></span>
    </div>
</a>
