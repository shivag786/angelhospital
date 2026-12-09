<section class="page-header">
    <div class="container position-relative" style="z-index:1">
        <span class="eyebrow light">{{ $eyebrow ?? 'Angel Hospital' }}</span>
        <h1 class="mb-3">{{ $title }}</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a></li>
                @isset($parent)<li class="breadcrumb-item"><a href="{{ $parent[1] }}">{{ $parent[0] }}</a></li>@endisset
                <li class="breadcrumb-item active">{{ $crumb ?? $title }}</li>
            </ol>
        </nav>
    </div>
</section>
