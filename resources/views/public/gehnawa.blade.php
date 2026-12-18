@extends('public.layouts.header_new')
{{-- Perf flag only — does not change layout --}}
@section('cwv_lite', '1')
@section('title', 'Gehnawa')

@php
    $isMobileUi = \App\Support\SiteDevice::isMobile();
    // Hero is the first paint / LCP; campaign images hydrate on scroll
    $mobileHeroStill = 'assets/f_assets/image/Gehwana/gehnawa-mobile.jpg';
    $desktopHeroPoster = 'assets/f_assets/image/Gehwana/gehnawa-lcp-desktop.jpg';
    $campaignSlides = [
        [
            'desktop' => 'assets/f_assets/image/Gehwana/desktop2.avif',
            'mobile' => 'assets/f_assets/image/Gehwana/gehnawa-lcp-mobile.jpg',
            'show_copy' => true,
        ],
        ['desktop' => 'assets/f_assets/image/Gehwana/desktop3.avif', 'mobile' => 'assets/f_assets/image/Gehwana/mob3.avif', 'show_copy' => false],
        ['desktop' => 'assets/f_assets/image/Gehwana/desktop4.avif', 'mobile' => 'assets/f_assets/image/Gehwana/mob4.avif', 'show_copy' => false],
    ];

    $gehnawaCopy = __('site.gehnawa_copy');
    $appointmentUrl = $appointmentWhatsappUrl;
    $publicAsset = function (string $path): string {
        $encoded = implode('/', array_map('rawurlencode', explode('/', str_replace('\\', '/', $path))));

        return asset($encoded);
    };
    $desktopVideo = $publicAsset('assets/f_assets/image/homepage video/desktop ayeza.webm');
    $desktopPoster = asset($desktopHeroPoster);
    $mobileVideo = asset('assets/f_assets/image/homepage video/mobile ayeza.mp4');
    $mobilePoster = asset($mobileHeroStill);
    $heroPreload = $isMobileUi ? $mobilePoster : $desktopPoster;
    $lookGroups = [
        ['id' => 'gehnawaCarousel-1', 'directory' => 'Look 1', 'files' => ['Gehwana 1.avif', 'Gehwana 2.avif', 'Gehwana 3.avif', 'Gehwana 4.avif'], 'alt' => 'Gehnawa look 1'],
        ['id' => 'gehnawaCarousel-2', 'directory' => 'Look 2', 'files' => ['Gehnawa-Look-2-1.avif', 'Gehnawa-Look-2-2.avif', 'Gehnawa-Look-2-3.avif', 'Gehnawa-Look-2-4.avif'], 'alt' => 'Gehnawa look 2'],
        ['id' => 'gehnawaCarousel-3', 'directory' => 'Look 3', 'files' => ['Gehwana 1.avif', 'Gehwana 2.avif', 'Gehwana 3.avif', 'Gehwana 4.avif'], 'alt' => 'Gehnawa look 3'],
        ['id' => 'gehnawaCarousel-4', 'directory' => 'Look 4', 'files' => ['Gehwana 1.avif', 'Gehwana 2.avif', 'Gehwana 3.avif', 'Gehwana 4.avif'], 'alt' => 'Gehnawa look 4'],
        ['id' => 'gehnawaCarousel-5', 'directory' => 'Look 5', 'files' => ['1.avif', '2.avif', '3.avif', '4.avif'], 'alt' => 'Gehnawa look 5'],
        ['id' => 'gehnawaCarousel-6', 'directory' => 'Look 6', 'files' => ['Gehwana 1.avif', 'Gehwana 2.avif', 'Gehwana 3.avif', 'Gehwana 4.avif'], 'alt' => 'Gehnawa look 6'],
    ];

    foreach ($lookGroups as &$group) {
        $group['images'] = [];
        foreach ($group['files'] as $imageIndex => $fileName) {
            $group['images'][] = [
                'src' => asset('assets/f_assets/image/Gehwana/' . $group['directory'] . '/' . $fileName),
                'alt' => $group['alt'] . ' image ' . ($imageIndex + 1),
                'width' => 1080,
                'height' => 1080,
            ];
        }
    }
    unset($group);
@endphp

@push('priority')
<link rel="preload" as="image" href="{{ $heroPreload }}" fetchpriority="high">
@endpush

{{-- Hero before header DOM so LCP is discoverable immediately --}}
@section('lcp_hero')
<style>
.gehnawa-full-bleed{width:100%;max-width:100%;margin:0;padding:0;overflow:hidden}
.gehnawa-banner,.gehnawa-mobile-banner{margin:0;padding:0;background:#000}
.gehnawa-banner{position:relative;aspect-ratio:16/9;contain:layout paint}
.gehnawa-banner video{display:block;width:100%;height:100%;object-fit:cover;background:#000}
.gehnawa-mobile-banner{position:relative;aspect-ratio:2/3;contain:layout paint}
.gehnawa-mobile-still{display:block;width:100%;height:100%;aspect-ratio:2/3;object-fit:cover}
.gehnawa-mobile-banner video{position:absolute;inset:0;width:100%;height:100%;object-fit:cover;background:transparent}
</style>
@if($isMobileUi)
<section class="gehnawa-full-bleed gehnawa-mobile-banner" data-header-hero aria-label="Gehnawa mobile banner">
    <img class="gehnawa-mobile-still" src="{{ $mobilePoster }}" alt="Gehnawa" width="720" height="1080" fetchpriority="high" loading="eager" decoding="async">
    <video class="gehnawa-hero-video" loop muted playsinline webkit-playsinline preload="none" width="720" height="1080" data-src="{{ $mobileVideo }}"></video>
</section>
@else
<section class="gehnawa-full-bleed gehnawa-banner" data-header-hero aria-label="Gehnawa desktop banner">
    <video class="gehnawa-hero-video" loop muted playsinline webkit-playsinline preload="none" width="1920" height="1080" poster="{{ $desktopPoster }}" data-src="{{ $desktopVideo }}"></video>
</section>
@endif
<script>
(function () {
    var started = false;
    function startVideo(video) {
        if (!video || video.dataset.ready === '1') return;
        video.dataset.ready = '1';
        video.muted = true;
        video.defaultMuted = true;
        video.playsInline = true;
        video.setAttribute('playsinline', '');
        video.setAttribute('webkit-playsinline', '');
        if (!video.getAttribute('src') && video.dataset.src) video.src = video.dataset.src;
        var play = function () {
            var attempt = video.play();
            if (attempt && typeof attempt.catch === 'function') attempt.catch(function () {});
        };
        video.addEventListener('error', function () { video.style.visibility = 'hidden'; }, { once: true });
        video.addEventListener('canplay', play, { once: true });
        play();
    }
    function boot() {
        if (started) return;
        started = true;
        startVideo(document.querySelector('.gehnawa-hero-video'));
    }
    ['pointerdown', 'touchstart', 'keydown', 'scroll'].forEach(function (ev) {
        window.addEventListener(ev, boot, { once: true, passive: true });
    });
})();
</script>
@endsection

@section('content')
<style>
.gehnawa-page{overflow-x:clip}
.gehnawa-campaign{background:#d9af78}
.gehnawa-campaign__slide{position:relative}
.gehnawa-campaign__image{display:block;width:100%;height:auto;aspect-ratio:1900/1069;object-fit:cover;background:#d9af78}
.gehnawa-campaign__image[data-src]{content-visibility:auto}
@media(max-width:991.98px){
    .gehnawa-campaign__image{aspect-ratio:1080/1920}
}
.gehnawa-campaign__panel{position:absolute;left:clamp(20px,3.65vw,70px);bottom:clamp(20px,4.7vw,90px);z-index:2;display:flex;flex-direction:column;align-items:flex-start;width:clamp(340px,42vw,680px);max-width:calc(100% - 40px);box-sizing:border-box;padding:0;background:transparent;color:#fff;font-family:'Poppins',sans-serif;text-align:left;text-shadow:0 1px 8px rgba(0,0,0,.35)}
.gehnawa-campaign__title{margin:0;color:inherit;font-family:'Poppins',sans-serif;font-size:clamp(16px,1.35vw,22px);font-weight:500;letter-spacing:.04em;line-height:1.35}
.gehnawa-campaign__copy{width:100%;max-width:40em;margin:10px 0 18px;color:inherit;font-family:'Poppins',sans-serif;font-size:clamp(12px,.78vw,14px);font-weight:400;letter-spacing:.02em;line-height:1.7}
.gehnawa-campaign__button{display:inline-block;padding:clamp(10px,.72vw,13px) clamp(16px,1.4vw,26px);background:#fff;color:#111;font-family:'Poppins',sans-serif;font-size:clamp(10px,.58vw,11px);letter-spacing:.16em;line-height:1.4;text-decoration:none;text-shadow:none;text-transform:uppercase}
.gehnawa-campaign__button:hover,.gehnawa-campaign__button:focus{background:#e7e7e7;color:#111}
.gehnawa-campaign__mobile-panel{display:flex;flex-direction:column;align-items:center;justify-content:center;width:100%;box-sizing:border-box;padding:32px 24px 36px;background:#fff;color:#111;font-family:'Poppins',sans-serif;text-align:center}
.gehnawa-campaign__mobile-panel .gehnawa-campaign__title{width:100%;font-size:18px;letter-spacing:.04em;text-align:center}
.gehnawa-campaign__mobile-panel .gehnawa-campaign__copy{max-width:34em;margin:12px auto 20px;font-size:13px;text-align:center}
.gehnawa-campaign__mobile-panel .gehnawa-campaign__button{background:#111;color:#fff}
.gehnawa-campaign__mobile-panel .gehnawa-campaign__button:hover,.gehnawa-campaign__mobile-panel .gehnawa-campaign__button:focus{background:#2b2b2b;color:#fff}
.luxury-header:not(.hero-passed) .header-static-tools .hj-lang-switch,
.luxury-header:not(.hero-passed) .header-static-tools .hj-lang-switch button,
.luxury-header:not(.hero-passed) .hj-gold-menu__btn{color:#fff !important}
.luxury-header.hero-passed .header-static-tools .hj-lang-switch,
.luxury-header.hero-passed .header-static-tools .hj-lang-switch button,
.luxury-header.hero-passed .hj-gold-menu__btn{color:#111 !important}
.gehnawa-looks{position:relative;background:#fff;overflow:hidden;padding-top:36px;min-height:280px}
.gehnawa-looks__slider{position:relative;width:100%;max-width:none;margin:0;padding:0;overflow:hidden!important;touch-action:pan-y}
.gehnawa-looks__slider .swiper-slide{height:auto;min-width:0}
.gehnawa-looks__box{height:100%}
.gehnawa-looks__box .carousel,.gehnawa-looks__box .carousel-inner,.gehnawa-looks__box .carousel-item{height:100%}
.gehnawa-looks__box .carousel-item img{display:block;width:100%;height:auto;aspect-ratio:1/1;object-fit:cover;background:#f3f3f3}
.gehnawa-looks__box .carousel-item img[data-src]{min-height:1px}
.gehnawa-looks__box .carousel-control-prev-icon,
.gehnawa-looks__box .carousel-control-next-icon{filter:invert(1) brightness(200%) drop-shadow(0 0 2px rgba(0,0,0,.6));width:1.5rem;height:1.5rem;background-size:60% 60%;background-position:center}
.gehnawa-looks__box .carousel-control-prev,
.gehnawa-looks__box .carousel-control-next{opacity:1;display:block;z-index:30;pointer-events:auto}
.gehnawa-looks__box .carousel-indicators{display:none}
.gehnawa-looks__slider > .swiper-pagination{display:none}
.gehnawa-looks__slider .swiper-button-next,
.gehnawa-looks__slider .swiper-button-prev{width:44px;height:44px;background:#fff;border-radius:50%;box-shadow:0 6px 18px rgba(0,0,0,.12);top:50%;transform:translateY(-50%);z-index:5}
.gehnawa-looks__slider .swiper-button-next::after,
.gehnawa-looks__slider .swiper-button-prev::after{font-size:16px;font-weight:700;color:#000}
.gehnawa-looks__slider .swiper-button-prev{left:10px}
.gehnawa-looks__slider .swiper-button-next{right:10px}
.gehnawa-looks__slider .swiper-button-next:hover,
.gehnawa-looks__slider .swiper-button-prev:hover{background:#f8f8f8}
.gehnawa-ending-appointment{display:flex;align-items:center;justify-content:center;padding:48px 20px;background:#fff}
.gehnawa-deferred[data-pending="1"]{content-visibility:auto;contain-intrinsic-size:800px}
@media(max-width:575px){
    .gehnawa-looks__slider{padding:0 0 28px}
    .gehnawa-looks__slider .swiper-button-next,
    .gehnawa-looks__slider .swiper-button-prev{display:none}
    .gehnawa-looks__slider > .swiper-pagination{display:flex;align-items:center;justify-content:center;gap:7px;bottom:10px}
    .gehnawa-looks__slider > .swiper-pagination .swiper-pagination-bullet{width:6px;height:6px;margin:0!important;background:#9a9a9a;opacity:.5}
    .gehnawa-looks__slider > .swiper-pagination .swiper-pagination-bullet-active{width:24px;border-radius:999px;background:#111;opacity:1}
}
</style>

<div class="gehnawa-page">
{{-- Campaign + looks: reserved space, images hydrate on scroll --}}
<section class="gehnawa-full-bleed gehnawa-campaign gehnawa-deferred" data-hj-lazy-section data-pending="1" aria-label="Gehnawa campaign">
    @foreach($campaignSlides as $index => $slide)
        @php
            $campaignSrc = asset($isMobileUi ? $slide['mobile'] : $slide['desktop']);
            $campaignW = $isMobileUi ? 1080 : 1900;
            $campaignH = $isMobileUi ? 1920 : 1069;
        @endphp
        <div class="gehnawa-campaign__slide">
            <img
                class="gehnawa-campaign__image"
                src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
                data-src="{{ $campaignSrc }}"
                alt="Gehnawa campaign image {{ $index + 1 }}"
                width="{{ $campaignW }}"
                height="{{ $campaignH }}"
                loading="lazy"
                decoding="async"
                fetchpriority="low"
            >

            @if($slide['show_copy'])
                @if($isMobileUi)
                <div class="gehnawa-campaign__mobile-panel">
                    <h2 class="gehnawa-campaign__title">{{ __('site.gehnawa_title') }}</h2>
                    <p class="gehnawa-campaign__copy">{!! nl2br(e($gehnawaCopy)) !!}</p>
                    <a class="gehnawa-campaign__button" href="{{ $appointmentUrl }}" target="_blank" rel="noopener noreferrer">{{ __('site.book_appointment') }}</a>
                </div>
                @else
                <div class="gehnawa-campaign__panel">
                    <h2 class="gehnawa-campaign__title">{{ __('site.gehnawa_title') }}</h2>
                    <p class="gehnawa-campaign__copy">{!! nl2br(e($gehnawaCopy)) !!}</p>
                    <a class="gehnawa-campaign__button" href="{{ $appointmentUrl }}" target="_blank" rel="noopener noreferrer">{{ __('site.book_appointment') }}</a>
                </div>
                @endif
            @endif
        </div>
    @endforeach
</section>

<section class="gehnawa-looks gehnawa-deferred" data-hj-lazy-section data-pending="1" aria-label="Gehnawa looks">
    <div id="gehnawaLookGroups" class="swiper gehnawa-looks__slider" aria-label="Gehnawa collection looks">
        <div class="swiper-wrapper">
            @foreach($lookGroups as $group)
                <div class="swiper-slide">
                    <div class="gehnawa-looks__box">
                        <div id="{{ $group['id'] }}" class="carousel slide" data-bs-ride="false" style="max-width:100%">
                            <div class="carousel-inner">
                                @foreach($group['images'] as $idx => $img)
                                    <div class="carousel-item {{ $idx === 0 ? 'active' : '' }}">
                                        <img
                                            src="data:image/gif;base64,R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAAALAAAAAABAAEAAAIBRAA7"
                                            data-src="{{ $img['src'] }}"
                                            class="d-block w-100 img-fluid"
                                            alt="{{ $img['alt'] }}"
                                            width="{{ $img['width'] }}"
                                            height="{{ $img['height'] }}"
                                            loading="lazy"
                                            decoding="async"
                                            style="cursor:pointer"
                                            onclick="openImageModal('{{ $group['id'] }}', {{ $idx }})"
                                        >
                                    </div>
                                @endforeach
                            </div>
                            @if(count($group['images']) > 1)
                                <button class="carousel-control-prev" type="button" data-bs-target="#{{ $group['id'] }}" data-bs-slide="prev">
                                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">{{ __('site.previous') }}</span>
                                </button>
                                <button class="carousel-control-next" type="button" data-bs-target="#{{ $group['id'] }}" data-bs-slide="next">
                                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                    <span class="visually-hidden">{{ __('site.next') }}</span>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="swiper-button-prev"></div>
        <div class="swiper-button-next"></div>
        <div class="swiper-pagination"></div>
    </div>
</section>

<section class="gehnawa-ending-appointment" aria-label="{{ __('site.book_appointment') }}">
    <x-book-appointment />
</section>
</div>

@include('public.partials.image-gallery-modal')

<script>
(function () {
    function hydrateImages(root) {
        if (!root) return;
        root.querySelectorAll('img[data-src]').forEach(function (img) {
            var url = img.getAttribute('data-src');
            if (!url) return;
            img.setAttribute('src', url);
            img.removeAttribute('data-src');
        });
        root.removeAttribute('data-pending');
    }

    function whenNear(el, fn, margin) {
        if (!el) return;
        if (!('IntersectionObserver' in window)) {
            fn();
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            for (var i = 0; i < entries.length; i++) {
                if (entries[i].isIntersecting) {
                    io.disconnect();
                    fn();
                    break;
                }
            }
        }, { rootMargin: margin || '180px 0px', threshold: 0.01 });
        io.observe(el);
    }

    document.querySelectorAll('[data-hj-lazy-section]').forEach(function (section) {
        whenNear(section, function () { hydrateImages(section); }, '220px 0px');
    });

    var looksElement = document.getElementById('gehnawaLookGroups');
    if (!looksElement) return;

    var started = false;
    var SWIPER_CSS = 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css';
    var SWIPER_JS = 'https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js';

    function loadCss(href) {
        if (document.querySelector('link[data-hj-swiper]')) return;
        var l = document.createElement('link');
        l.rel = 'stylesheet';
        l.href = href;
        l.setAttribute('data-hj-swiper', '1');
        document.head.appendChild(l);
    }

    function loadScript(src) {
        return new Promise(function (resolve, reject) {
            if (typeof Swiper !== 'undefined') { resolve(); return; }
            var existing = document.querySelector('script[data-hj-swiper]');
            if (existing) {
                existing.addEventListener('load', function () { resolve(); });
                existing.addEventListener('error', reject);
                return;
            }
            var s = document.createElement('script');
            s.src = src;
            s.async = true;
            s.setAttribute('data-hj-swiper', '1');
            s.onload = function () { resolve(); };
            s.onerror = reject;
            document.head.appendChild(s);
        });
    }

    function wireLiteCarousels() {
        document.querySelectorAll('[id^="gehnawaCarousel-"]').forEach(function (carousel) {
            if (carousel.dataset.lite === '1') return;
            carousel.dataset.lite = '1';
            var items = carousel.querySelectorAll('.carousel-item');
            if (items.length <= 1) return;
            var index = 0;
            items.forEach(function (item, i) {
                if (item.classList.contains('active')) index = i;
            });
            function show(next) {
                index = (next + items.length) % items.length;
                items.forEach(function (item, i) {
                    item.classList.toggle('active', i === index);
                });
            }
            var prev = carousel.querySelector('.carousel-control-prev');
            var next = carousel.querySelector('.carousel-control-next');
            if (prev) prev.addEventListener('click', function (e) {
                e.preventDefault();
                show(index - 1);
            });
            if (next) next.addEventListener('click', function (e) {
                e.preventDefault();
                show(index + 1);
            });
        });
    }

    function mountSwiper() {
        if (typeof Swiper === 'undefined') return;
        new Swiper(looksElement, {
            loop: false,
            rewind: true,
            speed: 500,
            grabCursor: true,
            watchOverflow: true,
            observer: false,
            observeParents: false,
            updateOnWindowResize: true,
            autoplay: {
                delay: 4000,
                disableOnInteraction: false,
                pauseOnMouseEnter: true,
            },
            breakpoints: {
                0: { slidesPerView: 1, spaceBetween: 8, slidesPerGroup: 1 },
                576: { slidesPerView: 2, spaceBetween: 10, slidesPerGroup: 1 },
                768: { slidesPerView: 3, spaceBetween: 12, slidesPerGroup: 1 },
                1200: { slidesPerView: 4, spaceBetween: 12, slidesPerGroup: 1 },
            },
            navigation: {
                nextEl: looksElement.querySelector('.swiper-button-next'),
                prevEl: looksElement.querySelector('.swiper-button-prev'),
            },
            pagination: {
                el: looksElement.querySelector('.swiper-pagination'),
                clickable: true,
            },
        });
    }

    function initLooks() {
        if (started) return;
        started = true;
        hydrateImages(looksElement.closest('[data-hj-lazy-section]') || looksElement);
        wireLiteCarousels();
        loadCss(SWIPER_CSS);
        loadScript(SWIPER_JS).then(function () {
            if ('requestIdleCallback' in window) requestIdleCallback(mountSwiper, { timeout: 400 });
            else setTimeout(mountSwiper, 0);
        }).catch(function () {});
    }

    whenNear(looksElement, initLooks, '160px 0px');

    var originalOpen = window.openImageModal;
    if (typeof originalOpen === 'function') {
        window.openImageModal = function () {
            var args = arguments;
            var run = function () { originalOpen.apply(window, args); };
            if (window.bootstrap) run();
            else if (typeof window.__hjLoadBootstrap === 'function') window.__hjLoadBootstrap(run);
            else run();
        };
    }
})();
</script>
@endsection
