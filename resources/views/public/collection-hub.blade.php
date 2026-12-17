@extends('public.layouts.header_new')
@section('title', $title ?? 'Collections')

@section('content')
<style>
@font-face {
    font-family: "Chiffon Trial";
    src: url("{{ asset('assets/f_assets/css/fonts/chiffon-trial-regular.ttf') }}") format("truetype");
    font-weight: 400;
    font-style: normal;
    font-display: swap;
}

/* Force solid visible header on hub pages (logo + nav black on white) */
body:has(.hj-hub) .luxury-header,
body:has(.hj-hub) .luxury-header:hover {
    background: #fff !important;
}
body:has(.hj-hub) .luxury-header .header-logo-img,
body:has(.hj-hub) .luxury-header .scroll-logo img {
    filter: brightness(0) saturate(100%) !important;
}
body:has(.hj-hub) .luxury-header .header-left > a,
body:has(.hj-hub) .luxury-header .header-right > a,
body:has(.hj-hub) .luxury-header .main-nav > a,
body:has(.hj-hub) .luxury-header .main-nav > .dropdown > .dropdown-toggle,
body:has(.hj-hub) .luxury-header .header-static-tools > a,
body:has(.hj-hub) .luxury-header .header-static-tools > .dropdown > a,
body:has(.hj-hub) .luxury-header .header-static-tools > .dropdown > a *,
body:has(.hj-hub) .luxury-header .header-static-tools .hj-region,
body:has(.hj-hub) .luxury-header .header-static-tools .hj-region__trigger,
body:has(.hj-hub) .luxury-header .hj-gold-menu__btn {
    color: #111 !important;
}
body:has(.hj-hub) .luxury-header .nav-divider {
    background: #111 !important;
}
body:has(.hj-hub) header.mobile-header-main,
body:has(.hj-hub) header.mobile-header-main:hover {
    background: #fff !important;
}
body:has(.hj-hub) header.mobile-header-main .mobile-logo {
    filter: brightness(0) saturate(100%) !important;
}
body:has(.hj-hub) header.mobile-header-main .mobile-nav-icon,
body:has(.hj-hub) header.mobile-header-main .mobile-nav-icons .hj-region,
body:has(.hj-hub) header.mobile-header-main .mobile-nav-icons .hj-region__trigger,
body:has(.hj-hub) header.mobile-header-main .hj-gold-menu__btn {
    color: #111 !important;
}

.hj-hub {
    background: #fff;
    color: #111;
    padding: 40px 16px 72px;
    padding-top: calc(40px + var(--megaTop, 110px));
}
.hj-hub__inner {
    max-width: 1280px;
    margin: 0 auto;
}
.hj-hub__header {
    text-align: center;
    margin-bottom: 36px;
}
.hj-hub__title {
    margin: 0;
    font-family: "Chiffon Trial", Georgia, "Times New Roman", serif;
    font-size: clamp(34px, 5vw, 48px);
    font-weight: 400;
    font-synthesis: none;
    letter-spacing: 0.08em;
    line-height: 1.1;
    text-transform: uppercase;
}
.hj-hub__grid {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 22px 14px;
}
.hj-hub__card {
    display: flex;
    flex-direction: column;
    align-items: center;
    flex: 0 0 calc((100% - 14px) / 2);
    width: calc((100% - 14px) / 2);
    max-width: calc((100% - 14px) / 2);
    text-align: center;
    text-decoration: none;
    color: inherit;
    min-width: 0;
    box-sizing: border-box;
}
.hj-hub__card:hover,
.hj-hub__card:focus {
    color: inherit;
    text-decoration: none;
}
.hj-hub__media {
    display: block;
    width: 100%;
    aspect-ratio: 1 / 1;
    overflow: hidden;
    background: #efebe4;
}
.hj-hub__media img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: cover;
    object-position: center;
    transition: transform 0.45s ease;
}
.hj-hub__card:hover .hj-hub__media img {
    transform: scale(1.04);
}
.hj-hub__name {
    margin: 12px 0 0;
    font-family: "Bricolage Grotesque", "Helvetica Neue", Arial, sans-serif;
    font-size: 12px;
    font-weight: 500;
    letter-spacing: 0.06em;
    text-transform: uppercase;
    line-height: 1.35;
}
@media (min-width: 768px) {
    .hj-hub {
        padding: 56px 28px 96px;
        padding-top: calc(56px + var(--megaTop, 120px));
    }
    .hj-hub__grid {
        gap: 28px 18px;
    }
    .hj-hub__card {
        flex: 0 0 calc((100% - 54px) / 4);
        width: calc((100% - 54px) / 4);
        max-width: calc((100% - 54px) / 4);
    }
    .hj-hub__header {
        margin-bottom: 48px;
    }
    .hj-hub__name {
        font-size: 13px;
        margin-top: 14px;
    }
}
</style>

{{-- Tiny hero marker so header JS treats the page as past-hero (solid header) --}}
<div data-header-hero style="height:1px;overflow:hidden;pointer-events:none;margin:0;padding:0;border:0" aria-hidden="true"></div>

<script>
(function () {
    function lockSolidHeader() {
        document.querySelectorAll('.luxury-header, header.mobile-header-main').forEach(function (header) {
            header.classList.add('hero-passed');
        });
        var luxury = document.querySelector('.luxury-header');
        if (luxury) {
            document.documentElement.style.setProperty(
                '--megaTop',
                Math.ceil(luxury.getBoundingClientRect().bottom) + 'px'
            );
        }
    }
    lockSolidHeader();
    document.addEventListener('DOMContentLoaded', lockSolidHeader);
    window.addEventListener('load', lockSolidHeader);
    window.addEventListener('resize', lockSolidHeader);
    window.addEventListener('scroll', lockSolidHeader, { passive: true });
})();
</script>

<section class="hj-hub" aria-label="{{ $title }}">
    <div class="hj-hub__inner">
        <header class="hj-hub__header">
            <h1 class="hj-hub__title">{{ $title }}</h1>
        </header>

        <div class="hj-hub__grid">
            @foreach($collections as $item)
                <a class="hj-hub__card" href="{{ $item['url'] }}">
                    <span class="hj-hub__media">
                        <img
                            src="{{ asset($item['img']) }}"
                            alt="{{ $item['label'] }}"
                            width="600"
                            height="600"
                            loading="lazy"
                            decoding="async"
                        >
                    </span>
                    <h2 class="hj-hub__name">{{ $item['label'] }}</h2>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
