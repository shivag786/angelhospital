{{-- Shows public/images/doctor.jpg when present, otherwise a neutral illustration. --}}
@php($photo = config('hospital.doctor.photo'))
@if(file_exists(public_path($photo)))
    <img src="{{ asset($photo) }}" alt="{{ config('hospital.doctor.name') }}" loading="lazy">
@else
    <div class="doctor-placeholder">
        <svg viewBox="0 0 200 240" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="{{ config('hospital.doctor.name') }}">
            <defs>
                <linearGradient id="coat" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#ffffff"/><stop offset="1" stop-color="#dcefef"/></linearGradient>
                <linearGradient id="skin" x1="0" y1="0" x2="0" y2="1"><stop offset="0" stop-color="#d9a27c"/><stop offset="1" stop-color="#c58c66"/></linearGradient>
            </defs>
            <path d="M20 240c0-52 30-82 80-82s80 30 80 82z" fill="url(#coat)"/>
            <path d="M84 158l16 40 16-40z" fill="#0b5d6b"/>
            <path d="M100 198l-6 42h12z" fill="#e63950"/>
            <path d="M62 170c-2 26 4 50 14 70M138 170c2 26-4 50-14 70" stroke="#c9e2e3" stroke-width="3" fill="none"/>
            <path d="M70 176c0 22 6 30 14 34a10 10 0 1 0 6-4" stroke="#2c3e44" stroke-width="3" fill="none" stroke-linecap="round"/>
            <rect x="86" y="128" width="28" height="34" rx="10" fill="url(#skin)"/>
            <ellipse cx="100" cy="96" rx="38" ry="44" fill="url(#skin)"/>
            <path d="M62 92c-2-34 18-52 40-52s42 16 38 52c-4-16-12-26-20-28-14 8-38 8-58 28z" fill="#2b2b2b"/>
            <rect x="74" y="94" width="22" height="14" rx="5" fill="none" stroke="#2c3e44" stroke-width="2.5"/>
            <rect x="104" y="94" width="22" height="14" rx="5" fill="none" stroke="#2c3e44" stroke-width="2.5"/>
            <path d="M96 100h8" stroke="#2c3e44" stroke-width="2.5"/>
            <path d="M88 122c8 6 16 6 24 0" stroke="#7a4a33" stroke-width="2.5" fill="none" stroke-linecap="round"/>
            <circle cx="150" cy="200" r="11" fill="#e63950"/><path d="M146 200h8M150 196v8" stroke="#fff" stroke-width="2.5"/>
        </svg>
    </div>
@endif
