{{-- Homepage banner slider. Expects $banners (active, in order). --}}
@if($banners->isNotEmpty())
<section class="home-banner swiper" aria-label="Hospital highlights">
    <div class="swiper-wrapper">
        @foreach($banners as $b)
            <div class="swiper-slide">
                @if($b->link_url)<a href="{{ $b->link_url }}" class="banner-link">@endif
                <img src="{{ $b->imageUrl() }}" alt="{{ $b->title ?: config('hospital.name') }}" style="object-position:center {{ $b->image_position }}" @if($loop->first) fetchpriority="high" @else loading="lazy" @endif>
                @if($b->title || $b->badge_text || $b->badge_highlight)
                    <div class="banner-caption">
                        @if($b->title)<h2>{{ $b->title }}</h2>@endif
                        @if($b->badge_text || $b->badge_highlight)<span class="banner-badge">{{ $b->badge_text }} @if($b->badge_highlight)<b>{{ $b->badge_highlight }}</b>@endif</span>@endif
                    </div>
                @endif
                @if($b->link_url)</a>@endif
            </div>
        @endforeach
    </div>
    @if($banners->count() > 1)<div class="swiper-pagination"></div>@endif
</section>
@endif
