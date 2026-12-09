<div class="testi-card">
    <i class="fa-solid fa-quote-right quote"></i>
    <div class="stars">
        @for($i = 1; $i <= 5; $i++)<i class="fa-{{ $i <= $t->rating ? 'solid' : 'regular' }} fa-star"></i>@endfor
    </div>
    <p>&ldquo;{{ $t->message }}&rdquo;</p>
    <div class="who">
        <span class="avatar">{{ strtoupper(mb_substr($t->name, 0, 1)) }}</span>
        <div>
            <strong>{{ $t->name }}</strong>
            <small>{{ collect([$t->city, $t->treatment])->filter()->join(' · ') }}</small>
        </div>
    </div>
</div>
