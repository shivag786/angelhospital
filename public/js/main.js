document.addEventListener('DOMContentLoaded', () => {
    // Preloader
    const pre = document.getElementById('preloader');
    window.addEventListener('load', () => pre && pre.classList.add('hide'));
    setTimeout(() => pre && pre.classList.add('hide'), 2500);

    // Sticky navbar + back-to-top
    const nav = document.querySelector('.nav-wrap');
    const backTop = document.querySelector('.back-top');
    const onScroll = () => {
        const y = window.scrollY;
        nav && nav.classList.toggle('scrolled', y > 60);
        backTop && backTop.classList.toggle('show', y > 500);
    };
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();

    // Scroll animations
    // On phones, sideways slide-ins push content off-screen before they animate; use fade-up instead.
    if (window.innerWidth < 992) {
        document.querySelectorAll('[data-aos^="fade-left"], [data-aos^="fade-right"], [data-aos^="zoom"], [data-aos^="flip"]')
            .forEach((el) => el.setAttribute('data-aos', 'fade-up'));
    }
    if (window.AOS) AOS.init({ duration: 800, once: true, offset: 60, easing: 'ease-out-cubic' });

    // Animated counters
    const counters = document.querySelectorAll('[data-count]');
    const io = new IntersectionObserver((entries) => {
        entries.forEach((entry) => {
            if (!entry.isIntersecting) return;
            const el = entry.target;
            const target = parseInt(el.dataset.count, 10);
            const suffix = el.dataset.suffix || '';
            const start = performance.now();
            const dur = 1800;
            const tick = (now) => {
                const p = Math.min((now - start) / dur, 1);
                el.textContent = Math.floor(target * (1 - Math.pow(1 - p, 3))).toLocaleString('en-IN') + suffix;
                if (p < 1) requestAnimationFrame(tick);
            };
            requestAnimationFrame(tick);
            io.unobserve(el);
        });
    }, { threshold: .5 });
    counters.forEach((c) => io.observe(c));

    // Testimonial slider
    if (window.Swiper && document.querySelector('.testi-swiper')) {
        new Swiper('.testi-swiper', {
            loop: document.querySelectorAll('.testi-swiper .swiper-slide').length > 3,
            spaceBetween: 24,
            autoplay: { delay: 5000, disableOnInteraction: false },
            pagination: { el: '.swiper-pagination', clickable: true },
            breakpoints: { 0: { slidesPerView: 1 }, 768: { slidesPerView: 2 }, 1200: { slidesPerView: 3 } },
        });
    }

    // Typewriter in hero
    const tw = document.querySelector('[data-typewriter]');
    if (tw) {
        const words = JSON.parse(tw.dataset.typewriter);
        let w = 0, i = 0, del = false;
        const loop = () => {
            const word = words[w];
            tw.textContent = word.substring(0, i);
            if (!del && i++ === word.length) { del = true; return setTimeout(loop, 1600); }
            if (del && i-- === 0) { del = false; w = (w + 1) % words.length; }
            setTimeout(loop, del ? 45 : 90);
        };
        loop();
    }

    // Prevent double form submissions
    document.querySelectorAll('form[data-once]').forEach((f) => {
        f.addEventListener('submit', () => {
            const b = f.querySelector('[type=submit]');
            if (b) { b.disabled = true; b.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span>Please wait...'; }
        });
    });
});
