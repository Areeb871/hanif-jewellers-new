@extends('public.layouts.header_new')
@section('title', 'Gehnawa')

@section('content')
@php
    $campaignSlides = [
        ['desktop' => 'assets/f_assets/image/Gehwana/desktop2.jpg', 'mobile' => 'assets/f_assets/image/Gehwana/mob2.jpg', 'show_copy' => true],
        ['desktop' => 'assets/f_assets/image/Gehwana/desktop3.jpg', 'mobile' => 'assets/f_assets/image/Gehwana/mob3.jpg', 'show_copy' => false],
        ['desktop' => 'assets/f_assets/image/Gehwana/desktop4.jpg', 'mobile' => 'assets/f_assets/image/Gehwana/mob4.jpg', 'show_copy' => false],
    ];

    $gehnawaCopy = __('site.gehnawa_copy');
    $appointmentUrl = $appointmentWhatsappUrl;

    $lookGroups = [
        ['id' => 'gehnawaCarousel-1', 'directory' => 'Look 1', 'files' => ['Gehwana 1.jpg', 'Gehwana 2.jpg', 'Gehwana 3.jpg', 'Gehwana 4.jpg'], 'alt' => 'Gehnawa look 1'],
        ['id' => 'gehnawaCarousel-2', 'directory' => 'Look 2', 'files' => ['Gehnawa-Look-2-1.png', 'Gehnawa-Look-2-2.png', 'Gehnawa-Look-2-3.png', 'Gehnawa-Look-2-4.png'], 'alt' => 'Gehnawa look 2'],
        ['id' => 'gehnawaCarousel-3', 'directory' => 'Look 3', 'files' => ['Gehwana 1.jpg', 'Gehwana 2.jpg', 'Gehwana 3.jpg', 'Gehwana 4.jpg'], 'alt' => 'Gehnawa look 3'],
        ['id' => 'gehnawaCarousel-4', 'directory' => 'Look 4', 'files' => ['Gehwana 1.jpg', 'Gehwana 2.jpg', 'Gehwana 3.jpg', 'Gehwana 4.jpg'], 'alt' => 'Gehnawa look 4'],
        ['id' => 'gehnawaCarousel-5', 'directory' => 'Look 5', 'files' => ['1.jpg', '2.jpg', '3.jpg', '4.jpg'], 'alt' => 'Gehnawa look 5'],
        ['id' => 'gehnawaCarousel-6', 'directory' => 'Look 6', 'files' => ['Gehwana 1.jpg', 'Gehwana 2.jpg', 'Gehwana 3.jpg', 'Gehwana 4.jpg'], 'alt' => 'Gehnawa look 6'],
    ];

    foreach ($lookGroups as &$group) {
        $group['images'] = [];
        foreach ($group['files'] as $imageIndex => $fileName) {
            $group['images'][] = [
                'src' => asset('assets/f_assets/image/Gehwana/' . $group['directory'] . '/' . $fileName),
                'alt' => $group['alt'] . ' image ' . ($imageIndex + 1),
            ];
        }
    }
    unset($group);

@endphp

<style>
.gehnawa-full-bleed{width:100vw;margin-left:calc(50% - 50vw);margin-right:calc(50% - 50vw);overflow:hidden}
.gehnawa-banner,.gehnawa-mobile-banner{margin:0;padding:0;background:#000}
.gehnawa-banner video,.gehnawa-mobile-banner video{display:block;width:100%;height:auto;object-fit:contain}
.gehnawa-campaign{background:#d9af78}
.gehnawa-campaign__slide{position:relative}
.gehnawa-campaign__image{display:block;width:100%;height:auto}
.gehnawa-campaign__panel{position:absolute;left:clamp(20px,3.65vw,70px);bottom:clamp(20px,4.7vw,90px);z-index:2;display:flex;flex-direction:column;align-items:flex-start;width:clamp(340px,34vw,560px);max-width:calc(100% - 40px);box-sizing:border-box;padding:0;background:transparent;color:#fff;font-family:'Poppins',sans-serif;text-align:left;text-shadow:0 1px 8px rgba(0,0,0,.35)}
.gehnawa-campaign__title{margin:0;color:inherit;font-family:'Poppins',sans-serif;font-size:clamp(20px,1.6vw,26px);font-weight:500;letter-spacing:.18em;line-height:1.2}
.gehnawa-campaign__copy{width:100%;max-width:40em;margin:10px 0 18px;color:inherit;font-family:'Poppins',sans-serif;font-size:clamp(12px,.78vw,14px);font-weight:400;letter-spacing:.02em;line-height:1.7}
.gehnawa-campaign__button{display:inline-block;padding:clamp(10px,.72vw,13px) clamp(16px,1.4vw,26px);background:#fff;color:#111;font-family:'Poppins',sans-serif;font-size:clamp(10px,.58vw,11px);letter-spacing:.16em;line-height:1.4;text-decoration:none;text-shadow:none;text-transform:uppercase}
.gehnawa-campaign__button:hover,.gehnawa-campaign__button:focus{background:#e7e7e7;color:#111}
.gehnawa-campaign__mobile-panel{display:flex;flex-direction:column;align-items:center;justify-content:center;width:100%;box-sizing:border-box;padding:32px 24px 36px;background:#fff;color:#111;font-family:'Poppins',sans-serif;text-align:center}
.gehnawa-campaign__mobile-panel .gehnawa-campaign__title{width:100%;font-size:22px;text-align:center}
.gehnawa-campaign__mobile-panel .gehnawa-campaign__copy{max-width:34em;margin:12px auto 20px;font-size:13px;text-align:center}
.gehnawa-campaign__mobile-panel .gehnawa-campaign__button{background:#111;color:#fff}
.gehnawa-campaign__mobile-panel .gehnawa-campaign__button:hover,.gehnawa-campaign__mobile-panel .gehnawa-campaign__button:focus{background:#2b2b2b;color:#fff}
.gehnawa-looks{position:relative;background:#fff;overflow:hidden;padding-top:36px}
.gehnawa-looks__slider{position:relative;width:100%;max-width:none;margin:0;padding:0;overflow:hidden!important;touch-action:pan-y}
.gehnawa-looks__slider .swiper-slide{height:auto;min-width:0}
.gehnawa-looks__box{height:100%}
.gehnawa-looks__box .carousel,.gehnawa-looks__box .carousel-inner,.gehnawa-looks__box .carousel-item{height:100%}
.gehnawa-looks__box .carousel-item img{display:block;width:100%;height:auto;aspect-ratio:1/1;object-fit:cover}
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
@media(max-width:575px){
    .gehnawa-looks__slider{padding:0 0 28px}
    .gehnawa-looks__slider .swiper-button-next,
    .gehnawa-looks__slider .swiper-button-prev{display:none}
    .gehnawa-looks__slider > .swiper-pagination{display:flex;align-items:center;justify-content:center;gap:7px;bottom:10px}
    .gehnawa-looks__slider > .swiper-pagination .swiper-pagination-bullet{width:6px;height:6px;margin:0!important;background:#9a9a9a;opacity:.5}
    .gehnawa-looks__slider > .swiper-pagination .swiper-pagination-bullet-active{width:24px;border-radius:999px;background:#111;opacity:1}
}
</style>

{{-- The main desktop hero is one looping video, not a slider. --}}
<section class="gehnawa-full-bleed gehnawa-banner d-none d-md-block" aria-label="Gehnawa desktop banner">
    <video autoplay loop muted playsinline preload="metadata">
        <source src="{{ asset('assets/f_assets/image/homepage video/desktop ayeza.mp4') }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>
</section>

<section class="gehnawa-full-bleed gehnawa-mobile-banner d-md-none" aria-label="Gehnawa mobile banner">
    <video autoplay loop muted playsinline preload="metadata">
        <source src="{{ asset('assets/f_assets/image/homepage video/mobile ayeza.mp4') }}" type="video/mp4">
        Your browser does not support the video tag.
    </video>
</section>

{{-- Separate full-width campaign sections in desktop2, desktop3 order. --}}
<section class="gehnawa-full-bleed gehnawa-campaign" aria-label="Gehnawa campaign">
    @foreach($campaignSlides as $index => $slide)
        <div class="gehnawa-campaign__slide">
            <picture>
                <source media="(max-width: 991.98px)" srcset="{{ asset($slide['mobile']) }}">
                <img class="gehnawa-campaign__image" src="{{ asset($slide['desktop']) }}" alt="Gehnawa campaign image {{ $index + 1 }}" loading="{{ $index === 0 ? 'eager' : 'lazy' }}" decoding="async">
            </picture>

            @if($slide['show_copy'])
                <div class="gehnawa-campaign__panel d-none d-lg-flex">
                    <h2 class="gehnawa-campaign__title">{{ __('site.col_gehnawa') }}</h2>
                    <p class="gehnawa-campaign__copy">{{ $gehnawaCopy }}</p>
                    <a class="gehnawa-campaign__button" href="{{ $appointmentUrl }}" target="_blank" rel="noopener noreferrer">{{ __('site.book_appointment') }}</a>
                </div>

                <div class="gehnawa-campaign__mobile-panel d-lg-none">
                    <h2 class="gehnawa-campaign__title">{{ __('site.col_gehnawa') }}</h2>
                    <p class="gehnawa-campaign__copy">{{ $gehnawaCopy }}</p>
                    <a class="gehnawa-campaign__button" href="{{ $appointmentUrl }}" target="_blank" rel="noopener noreferrer">{{ __('site.book_appointment') }}</a>
                </div>
            @endif
        </div>
    @endforeach
</section>

{{-- All six looks, in the same row layout as the Nagar slider, advancing on its own. --}}
<section class="gehnawa-looks">
        <div id="gehnawaLookGroups" class="swiper gehnawa-looks__slider" aria-label="Gehnawa collection looks">
            <div class="swiper-wrapper">
                @foreach($lookGroups as $group)
                    <div class="swiper-slide">
                        <div class="gehnawa-looks__box">
                            @include('public.partials.carousel', [
                                'id' => $group['id'],
                                'images' => $group['images'],
                            ])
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

@include('public.partials.image-gallery-modal')

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('[id^="gehnawaCarousel-"]').forEach(function (carouselElement) {
        bootstrap.Carousel.getOrCreateInstance(carouselElement, {
            interval: false,
            wrap: true,
            touch: false,
        });
    });

    const looksElement = document.getElementById('gehnawaLookGroups');
    if (looksElement && typeof Swiper !== 'undefined') {
        new Swiper(looksElement, {
            loop: false,
            rewind: true,
            speed: 700,
            grabCursor: true,
            watchOverflow: true,
            observer: true,
            observeParents: true,
            autoplay: {
                delay: 3000,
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
});
</script>
@endsection
