@extends('public.layouts.header_black_white_fixed')
@section('title', isset($product) ? ($product->name ?? 'Solitaire') : 'Solitaire')

@section('content')
@php
    $uaeSolitaire = app()->getLocale() === 'ar';
    $uaeMarket = \App\Models\Products::currentMarket() === 'uae';
    $hideSolitairePrice = true;
    $hj = function (string $key) use ($uaeSolitaire) {
        return $uaeSolitaire ? trans('site.'.$key, [], 'ar') : __('site.'.$key);
    };
    $hjNum = function ($number) use ($uaeSolitaire) {
        $text = (string) $number;
        if (!$uaeSolitaire) {
            return $text;
        }

        return strtr($text, ['0' => '٠', '1' => '١', '2' => '٢', '3' => '٣', '4' => '٤', '5' => '٥', '6' => '٦', '7' => '٧', '8' => '٨', '9' => '٩', '.' => '٫']);
    };

    if (!isset($shapeChoices) || !is_array($shapeChoices)) {
        $currentShape = strtolower((string) ($product->shape ?? 'oval'));
        $shapeOptions = ['oval' => 'Oval', 'round' => 'Round', 'princess' => 'Princess'];
        $shapeChoices = [];

        foreach ($shapeOptions as $shapeValue => $shapeLabel) {
            $shapeChoices[] = [
                'value' => $shapeValue,
                'label' => $shapeLabel,
                'active' => $currentShape === $shapeValue,
                'url' => $currentShape === $shapeValue ? url()->current() : null,
            ];
        }
    }
@endphp
<link rel="stylesheet" href="{{ asset('assets/f_assets/css/details.css') }}?v={{ filemtime(public_path('assets/f_assets/css/details.css')) }}">
<script src="{{ asset('assets/f_assets/js/filter.js') }}?v={{ filemtime(public_path('assets/f_assets/js/filter.js')) }}" defer></script>
<section class="hj-product-detail-page" dir="ltr">
<style>
.hj-product-detail-page[dir="ltr"],
.hj-details-lower-container[dir="ltr"],
.hj-review-section[dir="ltr"] { direction: ltr; text-align: start; }
.hj-product-detail-page[dir="ltr"] .hj-breadcrumb,
.hj-product-detail-page[dir="ltr"] .hj-breadcrumb a,
.hj-product-detail-page[dir="ltr"] .hj-breadcrumb span {
    direction: ltr;
    unicode-bidi: isolate;
}
a.hj-cart-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    text-decoration: none;
    text-align: center;
    box-sizing: border-box;
}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const viewers = document.querySelectorAll('.hj-360-viewer');

    viewers.forEach(function (viewer) {
        const img = viewer.querySelector('.hj-360-image');

        let currentFrame = 1;
        let isDragging = false;
        let isLoaded = false;
        let frameCount = 0;
        let folder = '';
        let extension = 'jpg';
        let frameInterval = 1000 / 12;
        let loadToken = 0;

        let lastX = 0;
        let dragAccumulator = 0;

        let autoDirection = 1;
        let lastAutoTime = performance.now();
        let rafId = null;

        /*
            Drag setting:
            Bigger = slower / smoother drag
            Smaller = faster drag
        */
        const pixelsPerFrame = 22;

        function getFramePath(frameNumber) {
            const padded = String(frameNumber).padStart(3, '0');
            return `${folder}frame_${padded}.${extension}`;
        }

        function normalizeFrame(frame) {
            if (frame > frameCount) return 1;
            if (frame < 1) return frameCount;
            return frame;
        }

        function setFrame(frameNumber) {
            if (!frameCount || !folder) return;

            currentFrame = normalizeFrame(frameNumber);
            img.src = getFramePath(currentFrame);
        }

        function nextFrame() {
            setFrame(currentFrame + 1);
        }

        function prevFrame() {
            setFrame(currentFrame - 1);
        }

        function preloadFrames(callback) {
            let loaded = 0;
            const token = ++loadToken;

            for (let i = 1; i <= frameCount; i++) {
                const preloadImg = new Image();

                preloadImg.onload = function () {
                    if (token !== loadToken) return;

                    loaded++;

                    if (loaded === frameCount) {
                        isLoaded = true;
                        viewer.classList.add('loaded');

                        if (callback) callback();
                    }
                };

                preloadImg.onerror = function () {
                    if (token !== loadToken) return;

                    console.warn('Missing or broken 360 frame:', preloadImg.src);

                    loaded++;

                    if (loaded === frameCount) {
                        isLoaded = true;
                        viewer.classList.add('loaded');

                        if (callback) callback();
                    }
                };

                preloadImg.src = getFramePath(i);
            }
        }

        function autoLoop(now) {
            if (!frameCount || !folder) {
                rafId = requestAnimationFrame(autoLoop);
                return;
            }

            if (!isLoaded) {
                rafId = requestAnimationFrame(autoLoop);
                return;
            }

            if (!isDragging) {
                const elapsed = now - lastAutoTime;

                if (elapsed >= frameInterval) {
                    /*
                        If browser was slow, do not jump many frames.
                        Move only one frame for luxury smooth feel.
                    */
                    if (autoDirection === 1) {
                        nextFrame();
                    } else {
                        prevFrame();
                    }

                    lastAutoTime = now;
                }
            } else {
                lastAutoTime = now;
            }

            rafId = requestAnimationFrame(autoLoop);
        }

        function startAuto() {
            if (!rafId) {
                lastAutoTime = performance.now();
                rafId = requestAnimationFrame(autoLoop);
            }
        }

        function loadFrames(config) {
            frameCount = parseInt(config.frame_count || config.frameCount || 0, 10);
            folder = config.folder_url || config.folder || '';
            extension = config.extension || 'jpg';
            frameInterval = 1000 / parseFloat(config.source_fps || config.sourceFps || 12);
            currentFrame = 1;
            isLoaded = false;

            if (!folder || !frameCount) {
                viewer.style.display = 'none';
                img.removeAttribute('src');
                loadToken++;
                return;
            }

            viewer.style.display = '';
            viewer.classList.remove('loaded');
            setFrame(1);
            preloadFrames(function () {
                setFrame(1);
            });
            startAuto();
        }

        loadFrames({
            folder: viewer.dataset.folder,
            frame_count: viewer.dataset.frameCount,
            extension: viewer.dataset.extension,
            source_fps: viewer.dataset.sourceFps
        });

        window.hjUpdate360Viewer = function (frames) {
            if (!frames) {
                loadFrames({});
                return;
            }

            const baseUrl = @json(url('/'));
            const folderUrl = frames.folder_url || (frames.folder ? baseUrl.replace(/\/$/, '') + '/' + String(frames.folder).replace(/^\/+/, '') + '/' : '');

            loadFrames({
                folder: folderUrl,
                frame_count: frames.frame_count,
                extension: frames.extension,
                source_fps: frames.source_fps
            });
        };

        viewer.addEventListener('pointerdown', function (e) {
            isDragging = true;
            lastX = e.clientX;
            dragAccumulator = 0;

            viewer.classList.add('dragging');

            if (viewer.setPointerCapture) {
                viewer.setPointerCapture(e.pointerId);
            }

            e.preventDefault();
        });

        viewer.addEventListener('pointermove', function (e) {
            if (!isDragging || !isLoaded) return;

            const diff = e.clientX - lastX;
            lastX = e.clientX;

            dragAccumulator += diff;

            while (Math.abs(dragAccumulator) >= pixelsPerFrame) {
                if (dragAccumulator > 0) {
                    /*
                        Drag right
                    */
                    prevFrame();
                    autoDirection = -1;
                    dragAccumulator -= pixelsPerFrame;
                } else {
                    /*
                        Drag left
                    */
                    nextFrame();
                    autoDirection = 1;
                    dragAccumulator += pixelsPerFrame;
                }
            }

            e.preventDefault();
        });

        function stopDrag(e) {
            if (!isDragging) return;

            isDragging = false;
            dragAccumulator = 0;
            lastAutoTime = performance.now();

            viewer.classList.remove('dragging');

            if (e && viewer.hasPointerCapture && viewer.hasPointerCapture(e.pointerId)) {
                viewer.releasePointerCapture(e.pointerId);
            }
        }

        viewer.addEventListener('pointerup', stopDrag);
        viewer.addEventListener('pointercancel', stopDrag);
        viewer.addEventListener('pointerleave', stopDrag);

        img.addEventListener('dragstart', function (e) {
            e.preventDefault();
        });
    });
});
</script>
<div class="hj-product-container">

     {{-- LEFT IMAGE GALLERY --}}
     <div class="hj-gallery-slider-wrap" id="hjGallerySliderWrap" data-mobile-view="gallery">
@php
    $metals = collect($product->metals ?? [])->values();
    $carats = collect($product->diamond_carats ?? [])->values();
    $variants = collect($product->variants ?? [])->values();
    $metalImages = collect($product->metal_images ?? [])->values();
    $galleryImages = collect($product->gallery_images ?? [])->values();

    $activeVariants = $variants->filter(function ($variant) {
        return !isset($variant['status'])
            || $variant['status'] === true
            || $variant['status'] === 1
            || $variant['status'] === '1';
    })->values();

    $firstMetal = $metals->first();
    $firstCarat = $carats->first();

    $selectedMetalCode = request('metal')
        ?: ($product->default_metal_code ?: data_get($firstMetal, 'code', ''));

    $selectedCarat = request('carat')
        ?: ($product->default_diamond_carat ?: data_get($firstCarat, 'value', ''));

    $selectedMetal = $metals->firstWhere('code', $selectedMetalCode) ?: $firstMetal;

    if ($selectedMetal) {
        $selectedMetalCode = $selectedMetal['code'] ?? '';
    }

    $selectedCaratIndex = $carats->search(function ($carat) use ($selectedCarat) {
        return number_format((float)($carat['value'] ?? 0), 2, '.', '') === number_format((float)$selectedCarat, 2, '.', '');
    });

    if ($selectedCaratIndex === false) {
        $selectedCaratIndex = 0;
        $selectedCarat = data_get($firstCarat, 'value', '');
    }

    $selectedVariant = $activeVariants->first(function ($variant) use ($selectedMetalCode, $selectedCarat) {
        return ($variant['metal_code'] ?? '') === $selectedMetalCode
            && number_format((float)($variant['diamond_carat'] ?? 0), 2, '.', '') === number_format((float)$selectedCarat, 2, '.', '');
    });

    $displayName = $product->displayName();
    $displayTag = $product->displayTag();
    $displayShape = $product->displayShape();
    $currency = $product->displayCurrency();
    $metals = $metals->map(fn ($metal) => $product->presentMetal($metal))->values();
    $activeVariants = $activeVariants->map(fn ($variant) => $product->presentVariant($variant))->values();
    if (is_array($selectedMetal)) {
        $selectedMetal = $product->presentMetal($selectedMetal);
    }
    if (is_array($selectedVariant)) {
        $selectedVariant = $product->presentVariant($selectedVariant);
    }

    $certificateForCarat = function ($carat) use ($hj): array {
        $value = number_format((float) $carat, 2, '.', '');
        $logos = [
            ['src' => asset('assets/f_assets/image/solitaire_logo/logo_IGI.webp'), 'alt' => 'IGI'],
            ['src' => asset('assets/f_assets/image/solitaire_logo/hrd_logo.png'), 'alt' => 'HRD'],
            ['src' => asset('assets/f_assets/image/solitaire_logo/gia-logo.svg'), 'alt' => 'GIA'],
        ];

        if (in_array($value, ['0.50', '0.70', '0.90', '1.00'], true)) {
            return [
                'name' => $hj('sd_cert_all'),
                'logos' => $logos,
            ];
        }

        return [
            'name' => $hj('sd_cert_all'),
            'logos' => [],
        ];
    };

    $selectedCertificate = $certificateForCarat($selectedCarat);

    /*
        Image condition:
        1. Selected metal images show first.
        2. If selected metal has no images, gallery images show.
        3. If gallery images are also empty, show no image message.
    */
    $selectedMetalImageGroup = $metalImages->firstWhere('metal_code', $selectedMetalCode);
    $detailImages = collect(data_get($selectedMetalImageGroup, 'images', []))
        ->sortBy(function ($image, $index) {
            return $image['sort_order'] ?? ($index + 1);
        })
        ->values();
    $selectedFrames = data_get($selectedMetalImageGroup, 'frames', []);
    $hasSelectedFrames = !empty(data_get($selectedFrames, 'frame_count'));

    if ($detailImages->isEmpty() && $galleryImages->isNotEmpty()) {
        $detailImages = $galleryImages
            ->sortBy(function ($image, $index) {
                return $image['sort_order'] ?? ($index + 1);
            })
            ->values();
    }

    $formatMoney = function ($value) use ($currency) {
        if ($value === null || $value === '') {
            return '';
        }

        return $currency . ' ' . number_format((float)$value, 0);
    };

    /*
        Important:
        This is a closure variable, so use:
        $hjMetalClass($metal)
        Not:
        hjMetalClass($metal)
    */
    $detailData = [
        'name' => $displayName,
        'currency' => $currency,
        'metals' => $metals->toArray(),
        'carats' => $carats->toArray(),
        'variants' => $activeVariants->toArray(),
        'metal_images' => $metalImages->toArray(),
        'gallery_images' => $galleryImages->toArray(),
        'selected_metal_code' => $selectedMetalCode,
        'selected_carat_index' => (int) $selectedCaratIndex,
    ];

@endphp

<script type="application/json" id="hjDetailProductData">
    @json($detailData)
</script>


{{-- PRODUCT DETAIL GALLERY --}}
<div class="hj-product-gallery" id="hjProductGallery">
    <div class="hj-gallery-item hj-360-gallery-item" id="hj360GalleryItem" style="{{ $hasSelectedFrames ? '' : 'display:none;' }}">
        <div class="hj-360-viewer"
             id="hj360Viewer"
             style="{{ $hasSelectedFrames ? '' : 'display:none;' }}"
             data-folder="{{ !empty($selectedFrames['folder']) ? asset($selectedFrames['folder']) . '/' : '' }}"
             data-frame-count="{{ $selectedFrames['frame_count'] ?? 0 }}"
             data-extension="{{ $selectedFrames['extension'] ?? 'jpg' }}"
             data-source-fps="{{ $selectedFrames['source_fps'] ?? 12 }}">

            <img
                src="{{ !empty($selectedFrames['first_frame']) ? asset($selectedFrames['first_frame']) : '' }}"
                alt="360 Product View"
                class="hj-360-image"
                draggable="false"
            >

            <div class="hj-360-hint">
                <svg viewBox="0 0 40 32" aria-hidden="true">
                    <path d="M12.8 10.5c2-2.2 5.3-3.6 9-3.6 6.5 0 11.8 3.5 11.8 7.8s-5.3 7.8-11.8 7.8c-5.9 0-10.8-2.9-11.6-6.7" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round"/>
                    <path d="m8.5 11.4 4.8-1.6-.8 5" fill="none" stroke="currentColor" stroke-width="1.3" stroke-linecap="round" stroke-linejoin="round"/>
                    <ellipse cx="20" cy="16" rx="5.6" ry="3.2" fill="none" stroke="currentColor" stroke-width="1.1"/>
                    <path d="M19.5 6.2c.2-2 1.7-3.5 3.6-3.5 2 0 3.7 1.7 3.7 3.7" fill="none" stroke="currentColor" stroke-width="1.1" stroke-linecap="round"/>
                </svg>
                <span>{{ $hj('sd_drag') }}</span>
            </div>
        </div>
    </div>

    @foreach($detailImages as $index => $image)
        <div class="hj-gallery-item hj-product-image-item">
            @if($index === 0)
                <span class="hj-badge">{{ $hj('sd_ready') }}</span>
            @endif

            <img 
                src="{{ asset($image['image_path']) }}" 
                alt="{{ $image['alt_text'] ?? $product->name }}"
            >
        </div>
    @endforeach

    @if($detailImages->isEmpty())
        <div class="hj-gallery-no-image">
            No images available for this metal.
        </div>
    @endif

</div>
    {{-- MOBILE SLIDER CONTROLS --}}
    <button type="button" class="hj-gallery-arrow" aria-label="Next image" id="hjGalleryNext">
    <img src="{{ asset('assets/f_assets/image/reviews/Vector.svg') }}" alt="Next" class="hj-gallery-arrow-img hj-arrow-right">
</button>
    <!-- <button type="button" class="hj-gallery-arrow" id="hjGalleryNext">›</button> -->

    <div class="hj-mobile-gallery-bottom">
        <div class="hj-gallery-tabs">
            <button
                type="button"
                class="hj-mobile-media-tab {{ $hasSelectedFrames ? 'active' : '' }}"
                id="hjMobileSpinTab"
                data-mobile-view="spin"
                aria-label="Spin"
                {{ $hasSelectedFrames ? '' : 'hidden' }}
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <path d="M7.5 7.8c1.1-1 2.7-1.6 4.5-1.6 3.7 0 6.7 2.2 6.7 4.9S15.7 16 12 16c-3.3 0-6.1-1.8-6.6-4.1" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"/>
                    <path d="M5.1 8.4 7.7 7l-.3 3" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="12" cy="11.1" r="2.1" fill="none" stroke="currentColor" stroke-width="1.5"/>
                </svg>
            </button>

            <button
                type="button"
                class="hj-mobile-media-tab {{ $hasSelectedFrames ? '' : 'active' }}"
                id="hjMobileGalleryTab"
                data-mobile-view="gallery"
                aria-label="Gallery"
            >
                <svg viewBox="0 0 24 24" aria-hidden="true">
                    <rect x="4" y="5" width="16" height="14" rx="2" fill="none" stroke="currentColor" stroke-width="1.7"/>
                    <path d="m7 16 3.5-4 2.5 2.8 1.8-2.1L18 16" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    <circle cx="15.8" cy="9" r="1.2" fill="currentColor"/>
                </svg>
            </button>
        </div>

        <div class="hj-gallery-dots" id="hjGalleryDots"></div>
    </div>

</div>

      <aside class="hj-product-info">

    <div class="hj-product-top">

    <div class="hj-breadcrumb">
        <a href="{{ url('/') }}">{{ $hj('sd_home') }}</a>
        <span>/</span>
        <a href="{{ route('collections.solitaire_new') }}">{{ $hj('sd_rings') }}</a>
        <span>/</span>
        <span id="selectedMetalTitle">{{ $hj('sd_ring_title') }} - {{ $selectedMetal['name'] ?? '' }}</span>
    </div>

    <h1>{{ $displayName }}</h1>

    <p class="hj-sku">
        <span>SKU: {{ $product->sku ?? 'N/A' }}</span>
        <span class="hj-sku-sep" aria-hidden="true">|</span>
        <span>{{ ($uaeSolitaire && $displayTag === 'Lab Created') ? $hj('sd_lab') : $displayTag }}</span>
        <span class="hj-sku-sep" aria-hidden="true">|</span>
        <span class="js-certificate-summary">{{ $hj('sd_certificate_included') }}</span>
    </p>

</div>
 {{-- OPTION CARD --}}
<div class="hj-option-card">

@php
    $getMetalColorClass = function ($metal) {
        $metalCode = strtolower($metal['code'] ?? '');
        $metalName = strtolower($metal['name'] ?? '');
        $metalTone = strtolower($metal['tone'] ?? '');

        $value = $metalCode . ' ' . $metalName . ' ' . $metalTone;

        if (str_contains($value, 'rose')) {
            return 'rose';
        }

        if (str_contains($value, 'yellow')) {
            return 'yellow';
        }

        if (str_contains($value, 'white')) {
            return 'white';
        }

        return 'white';
    };
@endphp

{{-- METAL --}}
<div class="hj-row hj-metal-row">
    <span class="hj-label">{{ $hj('sd_metal') }}</span>

    <div class="hj-metal-track-wrap">
        <div class="hj-metal-options" id="metalOptionsTrack">
            @foreach($metals as $metal)
                @php
                    $metalCode = $metal['code'] ?? '';
                    $metalColorClass = $getMetalColorClass($metal);
                @endphp

                <button 
                    type="button"
                    class="metal-chip {{ $metalColorClass }} {{ $metalCode === $selectedMetalCode ? 'active' : '' }}"
                    data-metal-code="{{ $metalCode }}"
                    aria-label="{{ $metal['name'] ?? $metal['short_label'] ?? 'Metal option' }}"
                    aria-pressed="{{ $metalCode === $selectedMetalCode ? 'true' : 'false' }}"
                >
                    {{ $metal['short_label'] ?? $metal['purity'] ?? '14K' }}
                </button>
            @endforeach
        </div>
    </div>

    <div class="hj-metal-btn-wrap">
        <span class="hj-value-badge" id="selectedMetalBtn" aria-live="polite">
            {{ $uaeSolitaire ? ($selectedMetal['name'] ?? '') : strtoupper($selectedMetal['name'] ?? 'SELECT METAL') }}
        </span>
    </div>
</div>


    {{-- CARAT --}}
    <div class="hj-row hj-carat-row">
        <span class="hj-label">
            {{ $hj('sd_total_carat') }}
            <small id="caratPriceDiff" @if($hideSolitairePrice) hidden @endif></small>
        </span>

        <div class="hj-middle hj-slider-box">
            <div class="hj-slider-text">
                <span>{{ $hjNum(data_get($carats->first(), 'label', '0.25')) }} {{ $hj('sd_carat_word') }}</span>
                <span>{{ $hjNum(data_get($carats->last(), 'label', '1.00')) }} {{ $hj('sd_carat_word') }}</span>
            </div>

            <input
                class="hj-range hj-carat-range"
                id="caratRange"
                type="range"
                min="0"
                max="{{ max($carats->count() - 1, 0) }}"
                step="1"
                value="{{ $selectedCaratIndex }}"
                aria-label="Total carat weight"
                aria-valuemin="0"
                aria-valuemax="{{ max($carats->count() - 1, 0) }}"
                aria-valuenow="{{ $selectedCaratIndex }}"
            >
        </div>

        <div class="hj-carat-btn-wrap">
            <span class="hj-value-badge" id="caratBtn" aria-live="polite">
                {{ $hjNum(data_get($carats[$selectedCaratIndex] ?? [], 'label', $selectedCarat)) }} {{ $hj('sd_carat_word') }}
            </span>
        </div>
    </div>

    @php
        $colorChoices = collect($product->diamondColorOptions())->map(function ($color) use ($uaeSolitaire) {
            return [
                'code' => $color['code'],
                'title' => ($uaeSolitaire && filled($color['title_ar'] ?? null)) ? $color['title_ar'] : ($color['title'] ?? ''),
                'note' => ($uaeSolitaire && filled($color['note_ar'] ?? null)) ? $color['note_ar'] : ($color['note'] ?? ''),
            ];
        })->values();
        $clarityChoices = collect($product->diamondClarityOptions())->map(function ($clarity) use ($uaeSolitaire) {
            return [
                'code' => $clarity['code'],
                'note' => ($uaeSolitaire && filled($clarity['note_ar'] ?? null)) ? $clarity['note_ar'] : ($clarity['note'] ?? ''),
            ];
        })->values();
        $selectedColor = $colorChoices->first();
        $selectedClarity = $clarityChoices->first();
    @endphp

    @if($colorChoices->isNotEmpty())
    <div class="hj-row hj-metal-row hj-grade-row">
        <span class="hj-label">{{ $hj('sd_color') }}</span>
        <div class="hj-metal-track-wrap">
            <div class="hj-grade-options" id="colorOptions">
                @foreach($colorChoices as $choice)
                    <button
                        type="button"
                        class="hj-grade-choice {{ $loop->first ? 'active' : '' }}"
                        data-color-code="{{ $choice['code'] }}"
                        data-color-title="{{ $choice['title'] }}"
                        data-color-note="{{ $choice['note'] }}"
                        aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                    >{{ $choice['code'] }}</button>
                @endforeach
            </div>
        </div>
        <div class="hj-metal-btn-wrap">
            <span class="hj-value-badge" id="selectedColorBadge">{{ $selectedColor['code'] }}</span>
        </div>
    </div>
    @endif

    @if($clarityChoices->isNotEmpty())
    <div class="hj-row hj-metal-row hj-grade-row">
        <span class="hj-label">{{ $hj('sd_clarity') }}</span>
        <div class="hj-metal-track-wrap">
            <div class="hj-grade-options" id="clarityOptions">
                @foreach($clarityChoices as $choice)
                    <button
                        type="button"
                        class="hj-grade-choice {{ $loop->first ? 'active' : '' }}"
                        data-clarity-code="{{ $choice['code'] }}"
                        data-clarity-note="{{ $choice['note'] }}"
                        aria-pressed="{{ $loop->first ? 'true' : 'false' }}"
                    >{{ $choice['code'] }}</button>
                @endforeach
            </div>
        </div>
        <div class="hj-metal-btn-wrap">
            <span class="hj-value-badge" id="selectedClarityBadge">{{ $selectedClarity['code'] }}</span>
        </div>
    </div>
    @endif

    {{-- SHAPE --}}
    <div class="hj-row hj-metal-row hj-shape-row">
        <span class="hj-label">{{ $hj('sd_shape') }}</span>

        <div class="hj-metal-track-wrap">
            <div class="hj-shape-options">
                @foreach($shapeChoices as $choice)
                    @php
                        $shapeLabel = $hj('shape_'.$choice['value']);
                        if ($shapeLabel === 'site.shape_'.$choice['value'] || $shapeLabel === 'shape_'.$choice['value']) {
                            $shapeLabel = $choice['label'];
                        }
                    @endphp
                    @if($choice['url'])
                        <a
                            href="{{ $choice['url'] }}"
                            class="hj-shape-choice {{ $choice['active'] ? 'active' : '' }}"
                            aria-current="{{ $choice['active'] ? 'page' : 'false' }}"
                        >
                            <img src="{{ asset('assets/f_assets/image/solitaire/'.$choice['value'].'.png') }}" alt="{{ $shapeLabel }}">
                            <span>{{ $shapeLabel }}</span>
                        </a>
                    @else
                        <span class="hj-shape-choice is-disabled">
                            <img src="{{ asset('assets/f_assets/image/solitaire/'.$choice['value'].'.png') }}" alt="{{ $shapeLabel }}">
                            <span>{{ $shapeLabel }}</span>
                        </span>
                    @endif
                @endforeach
            </div>
        </div>

        <div class="hj-metal-btn-wrap">
            <span class="hj-value-badge">
                {{ $hj('shape_'.($product->shape ?: 'oval')) }}
            </span>
        </div>
    </div>


  {{-- RING SIZE --}}
<div class="hj-ring-size-box" id="hjRingSizeBox">

    <div class="hj-ring-size-head">
        <button
            type="button"
            class="hj-ring-size-toggle"
            id="hjRingSizeToggle"
            aria-expanded="false"
            aria-haspopup="listbox"
            aria-controls="hjRingSizeDropdown"
        >
            <span id="hjRingSizeSelected" class="hj-ring-size-placeholder">{{ $hj('select_asian_ring_size') }}</span>
            <span class="hj-ring-size-arrow" aria-hidden="true">
    <svg width="18" height="18" viewBox="0 0 20 20" fill="currentColor">
        <path 
            fill-rule="evenodd" 
            d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.08 1.04l-4.25 4.25a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" 
            clip-rule="evenodd">
        </path>
    </svg>
</span>
        </button>

        <a
            class="hj-ring-size-help"
            href="{{ asset('assets/f_assets/pdf/ring-size-guide.pdf') }}"
            target="_blank"
            rel="noopener"
            aria-label="Open ring size chart"
        >
            {{ $hj('sd_need_help') }}
        </a>
    </div>

    <p class="hj-ring-size-error" id="hjRingSizeError" role="alert" hidden>{{ $hj('sd_select_size') }}</p>

    <div class="hj-ring-size-dropdown" id="hjRingSizeDropdown" role="listbox" aria-label="Ring sizes">
        @for($size = 4; $size <= 27; $size++)
            <button 
                type="button" 
                class="hj-ring-size-option"
                data-size="{{ $size }}"
                role="option"
                aria-selected="false"
            >
                {{ $hjNum($size) }}
            </button>
        @endfor
    </div>

    <input type="hidden" name="ring_size" id="hjRingSizeInput" value="">

</div>

</div>


{{-- ADD TO CART / PRICE ROW --}}
<form id="hjAddToCartForm">
    @csrf

    <input type="hidden" name="cart_type" value="solitaire">
    <input type="hidden" name="product_id" value="{{ $product->id }}">
    <input type="hidden" name="quantity" value="1">

    <input type="hidden" name="metal_code" id="cartMetalInput" value="{{ $selectedMetalCode ?? '' }}">
    <input type="hidden" name="diamond_carat" id="cartCaratInput" value="{{ $selectedCarat ?? '' }}">
    <input type="hidden" name="diamond_color" id="cartColorInput" value="{{ data_get($selectedColor, 'code', '') }}">
    <input type="hidden" name="diamond_clarity" id="cartClarityInput" value="{{ data_get($selectedClarity, 'code', '') }}">
    <input type="hidden" name="solitaire_shape" value="{{ $product->shape ?: 'oval' }}">
    <input type="hidden" name="solitaire_ring_size" id="cartRingSizeInput" value="">
    <input type="hidden" name="inscription_text" id="cartInscriptionInput" value="">
    <input type="hidden" name="selected_image" id="cartSelectedImageInput" value="">


    @php
        $expertOnly = $hideSolitairePrice || ($uaeMarket && (float) ($selectedVariant['price'] ?? 0) <= 0);
    @endphp
    <div class="hj-price-row">
        <div class="hj-price-left" id="hjPriceBlock" @if($expertOnly) hidden @endif>
            <del id="detailOldPrice">
                {{ $selectedVariant && !empty($selectedVariant['old_price']) ? $formatMoney($selectedVariant['old_price']) : '' }}
            </del>

            <strong id="detailNewPrice">
                {{ $selectedVariant && !empty($selectedVariant['price']) ? $formatMoney($selectedVariant['price']) : $hj('sd_unavailable') }}
            </strong>

            <span id="detailSavingText">
                {{ $selectedVariant && !empty($selectedVariant['discount_percent']) ? $hj('sd_you_save') . ' ' . $selectedVariant['discount_percent'] . ' %' : '' }}
            </span>
        </div>

        <a
            id="hjTalkExpertBtn"
            class="hj-cart-btn"
            href="{{ $appointmentWhatsappUrl }}"
            target="_blank"
            rel="noopener"
            @unless($expertOnly) hidden @endunless
        >{{ $hj('sd_talk_expert') }}</a>

        <button type="submit" class="hj-cart-btn" id="hjCartSubmitBtn" @if($expertOnly) hidden @endif>
            {{ $hj('sd_buy_now') }}
        </button>
    </div>
</form>

<button type="button" class="hj-engraving" id="hjOpenInscription">
    <b>+</b>
    <span id="hjInscriptionBtnText">{{ $hj('sd_add_inscription') }}</span>
</button>

<input type="hidden" name="inscription_text" id="hjInscriptionHidden" value="">

<div class="hj-inscription-overlay" id="hjInscriptionOverlay"></div>

<div class="hj-inscription-modal" id="hjInscriptionModal">
    <div class="hj-inscription-box">

        <button type="button" class="hj-inscription-close" id="hjCloseInscription">
            ×
        </button>

        <h3>{{ $hj('sd_add_inscription') }}</h3>

        <p>{{ $hj('sd_inscription_help') }}</p>

        <img
            class="hj-inscription-image"
            src="{{ asset('assets/f_assets/image/solitaire/Engraving image.jpg') }}"
            alt="Ring engraving preview"
        >

        <div class="hj-inscription-input-wrap">
            <input 
                type="text" 
                id="hjInscriptionInput" 
                maxlength="15" 
                placeholder="{{ $hj('sd_enter_text') }}"
                autocomplete="off"
            >

            <span id="hjInscriptionCount">0/15</span>
        </div>

        <small class="hj-inscription-note">
            {{ $hj('sd_max_chars') }}
        </small>

        <div class="hj-inscription-actions">
            <button type="button" class="hj-inscription-cancel" id="hjCancelInscription">
                {{ $hj('sd_cancel') }}
            </button>

            <button type="button" class="hj-inscription-save" id="hjSaveInscription">
                {{ $hj('sd_save') }}
            </button>
        </div>

    </div>
</div>

<div class="hj-spec-card">

    <div class="hj-tabs">
        <button type="button" class="hj-tab-btn active" data-tab="main-stone">{{ $hj('sd_main_stone') }}</button>
        <button type="button" class="hj-tab-btn" data-tab="settings">{{ $hj('sd_settings') }}</button>
    </div>

    <!-- MAIN STONE TAB -->
    <div class="hj-tab-panel active" id="main-stone">

        <div class="hj-spec-grid">

            <div class="hj-spec-item">
                <div class="hj-spec-head">
                    <small>{{ $hj('sd_carat_word') }}</small>
                    <button class="hj-help-btn" type="button">?</button>
                    <div class="hj-help-dropdown">{{ $hj('sd_help_carat') }}</div>
                </div>
   <strong id="selectedCaratSpec">
        {{ $hjNum(data_get($carats[$selectedCaratIndex] ?? [], 'label', $selectedCarat)) }} {{ $hj('sd_carat_word') }}
    </strong>
            </div>

            <div class="hj-spec-item">
                <div class="hj-spec-head">
                    <small>{{ $hj('sd_color') }}</small>
                    <button class="hj-help-btn" type="button">?</button>
                    <div class="hj-help-dropdown">{{ $hj('sd_help_color') }}</div>
                </div>
                <strong id="specColorCode">{{ $selectedColor['code'] ?? '' }}</strong>
                <span class="hj-spec-lines">
                    <span id="specColorTitle">{{ $selectedColor['title'] ?? '' }}</span>
                    <span id="specColorNote">{{ $selectedColor['note'] ?? '' }}</span>
                </span>
            </div>

            <div class="hj-spec-item">
                <div class="hj-spec-head">
                    <small>{{ $hj('sd_clarity') }}</small>
                    <button class="hj-help-btn" type="button">?</button>
                    <div class="hj-help-dropdown">{{ $hj('sd_help_clarity') }}</div>
                </div>
                <strong id="specClarityCode">{{ $selectedClarity['code'] ?? '' }}</strong>
                <span id="specClarityNote">{{ $selectedClarity['note'] ?? '' }}</span>
            </div>
            <script>
                (function () {
                    function selectGrade(buttons, button, activeClass) {
                        buttons.forEach(function (item) {
                            item.classList.remove(activeClass);
                            item.setAttribute('aria-pressed', 'false');
                        });
                        button.classList.add(activeClass);
                        button.setAttribute('aria-pressed', 'true');
                    }

                    var colorButtons = Array.prototype.slice.call(document.querySelectorAll('[data-color-code]'));
                    colorButtons.forEach(function (button) {
                        button.addEventListener('click', function () {
                            selectGrade(colorButtons, button, 'active');
                            var badge = document.getElementById('selectedColorBadge');
                            if (badge) badge.textContent = button.dataset.colorCode;
                            var cartColor = document.getElementById('cartColorInput');
                            if (cartColor) cartColor.value = button.dataset.colorCode || '';
                            var code = document.getElementById('specColorCode');
                            var title = document.getElementById('specColorTitle');
                            var note = document.getElementById('specColorNote');
                            if (code) code.textContent = button.dataset.colorCode;
                            if (title) title.textContent = button.dataset.colorTitle;
                            if (note) note.textContent = button.dataset.colorNote;
                        });
                    });

                    var clarityButtons = Array.prototype.slice.call(document.querySelectorAll('[data-clarity-code]'));
                    clarityButtons.forEach(function (button) {
                        button.addEventListener('click', function () {
                            selectGrade(clarityButtons, button, 'active');
                            var badge = document.getElementById('selectedClarityBadge');
                            if (badge) badge.textContent = button.dataset.clarityCode;
                            var cartClarity = document.getElementById('cartClarityInput');
                            if (cartClarity) cartClarity.value = button.dataset.clarityCode || '';
                            var code = document.getElementById('specClarityCode');
                            var note = document.getElementById('specClarityNote');
                            if (code) code.textContent = button.dataset.clarityCode;
                            if (note) note.textContent = button.dataset.clarityNote;
                        });
                    });
                })();
            </script>

            <div class="hj-spec-item">
                <div class="hj-spec-head">
                    <small>{{ $hj('sd_shape') }}</small>
                    <button class="hj-help-btn" type="button">?</button>
                    <div class="hj-help-dropdown">{{ $hj('sd_help_shape') }}</div>
                </div>
                <strong>{{ $uaeSolitaire ? trans('site.shape_'.strtolower((string) ($product->shape ?: 'oval')), [], 'ar') : strtoupper($product->shape ?: 'N/A') }}</strong>
                @if(strtolower((string) ($product->shape ?: '')) === 'round')
                    <span>{{ $hj('sd_shape_note') }}</span>
                @endif
            </div>

            <div class="hj-spec-item">
                <div class="hj-spec-head">
                    <small>{{ $hj('sd_cut_grades') }}</small>
                    <button class="hj-help-btn" type="button">?</button>
                    <div class="hj-help-dropdown">{{ $hj('sd_help_cut') }}</div>
                </div>
                <div class="hj-cut-grades">
                    <p><span>{{ $hj('sd_cut_proportion') }}</span> {{ $hj('sd_cut_excellent') }}</p>
                    <p><span>{{ $hj('sd_cut_polish') }}</span> {{ $hj('sd_cut_excellent') }}</p>
                    <p><span>{{ $hj('sd_cut_symmetry') }}</span> {{ $hj('sd_cut_excellent') }}</p>
                </div>
            </div>

            <div class="hj-spec-item">
                <div class="hj-spec-head">
                    <small>{{ $hj('sd_fluorescence') }}</small>
                    <button class="hj-help-btn" type="button">?</button>
                    <div class="hj-help-dropdown">{{ $hj('sd_help_fluorescence') }}</div>
                </div>
                <strong>{{ $hj('sd_fluorescence_value') }}</strong>
            </div>

            <div class="hj-spec-item">
                <div class="hj-spec-head">
                    <small>{{ $hj('sd_origin') }}</small>
                    <button class="hj-help-btn" type="button">?</button>
                    <div class="hj-help-dropdown">{{ $hj('sd_natural_diamond') }}</div>
                </div>
                <strong>{{ $hj('sd_origin_note') }}</strong>
                <span>{{ $hj('sd_natural_diamond') }}</span>
            </div>

        </div>

        <div class="hj-certificate">
            <div class="hj-certificate-logos js-certificate-logos">
                @foreach($selectedCertificate['logos'] as $certificateLogo)
                    @if(($certificateLogo['alt'] ?? '') === 'HRD')
                        <span class="hj-certificate-mark">
                            <img class="hj-certificate-logo"
                                 src="{{ $certificateLogo['src'] }}"
                                 alt="{{ $certificateLogo['alt'] }}">
                            <span class="hj-certificate-word">HRD</span>
                        </span>
                    @else
                        <img class="hj-certificate-logo"
                             src="{{ $certificateLogo['src'] }}"
                             alt="{{ $certificateLogo['alt'] }}">
                    @endif
                @endforeach
            </div>
            <div>
                <small>{{ $hj('sd_certification') }}</small>
                <strong class="js-certificate-name">{{ $selectedCertificate['name'] }}</strong>
                <p>{{ $hj('sd_guaranteed') }}</p>
            </div>
        </div>

    </div>

    <!-- SETTINGS TAB -->
    <div class="hj-tab-panel" id="settings">

        <div class="hj-spec-grid">

         @php
    $initialMetalName = data_get($selectedMetal, 'name', '18K GOLD');

    $initialMetalColor = data_get($selectedMetal, 'tone');

    if (!$initialMetalColor) {
        $metalNameForColor = strtolower($initialMetalName);

        if (str_contains($metalNameForColor, 'rose') || str_contains($metalNameForColor, 'pink')) {
            $initialMetalColor = 'Rose';
        } elseif (str_contains($metalNameForColor, 'yellow') || str_contains($metalNameForColor, 'gold')) {
            $initialMetalColor = 'Yellow';
        } elseif (str_contains($metalNameForColor, 'white') || str_contains($metalNameForColor, 'silver')) {
            $initialMetalColor = 'White';
        } elseif (str_contains($metalNameForColor, 'platinum')) {
            $initialMetalColor = 'Platinum';
        } else {
            $initialMetalColor = 'White';
        }
    }
@endphp

<div class="hj-spec-item">
    <div class="hj-spec-head">
        <small>{{ $hj('sd_metal') }}</small>
        <button class="hj-help-btn" type="button">?</button>
        <div class="hj-help-dropdown">{{ $hj('sd_help_metal') }}</div>
    </div>

    <strong id="selectedMetalSpec">
        {{ $uaeSolitaire ? $initialMetalName : strtoupper($initialMetalName) }}
    </strong>

    <span>{{ $hj('sd_premium') }}</span>
</div>

<div class="hj-spec-item">
    <div class="hj-spec-head">
        <small>{{ $hj('sd_metal_color') }}</small>
        <button class="hj-help-btn" type="button">?</button>
        <div class="hj-help-dropdown">{{ $hj('sd_help_metal_color') }}</div>
    </div>

    <strong id="selectedMetalColorSpec">
        {{ $uaeSolitaire ? $hj('sd_'.strtolower($initialMetalColor)) : strtoupper($initialMetalColor) }}
    </strong>

    <span>{{ $hj('sd_elegant') }}</span>
</div>

            <div class="hj-spec-item">
                <div class="hj-spec-head">
                    <small>{{ $hj('sd_setting_type') }}</small>
                    <button class="hj-help-btn" type="button">?</button>
                    <div class="hj-help-dropdown">{{ $hj('sd_help_setting') }}</div>
                </div>
                <strong>{{ $hj('sd_solitaire') }}</strong>
                <span>{{ $hj('sd_classic') }}</span>
            </div>

            <div class="hj-spec-item">
                <div class="hj-spec-head">
                    <small>{{ $hj('sd_prong') }}</small>
                    <button class="hj-help-btn" type="button">?</button>
                    <div class="hj-help-dropdown">{{ $hj('sd_help_prong') }}</div>
                </div>
                <strong>{{ $hj('sd_prong_val') }}</strong>
                <span>{{ $hj('sd_secure') }}</span>
            </div>

            <div class="hj-spec-item">
                <div class="hj-spec-head">
                    <small>{{ $hj('sd_band') }}</small>
                    <button class="hj-help-btn" type="button">?</button>
                    <div class="hj-help-dropdown">{{ $hj('sd_help_band') }}</div>
                </div>
                <strong>{{ $hj('sd_plain') }}</strong>
                <span>{{ $hj('sd_minimal') }}</span>
            </div>

            <div class="hj-spec-item">
                <div class="hj-spec-head">
                    <small>{{ $hj('sd_ring_size') }}</small>
                    <button class="hj-help-btn" type="button">?</button>
                    <div class="hj-help-dropdown">{{ $hj('sd_help_size') }}</div>
                </div>
                <strong id="selectedRingSizeSpec">{{ $hj('sd_please_select') }}</strong>
                <span>{{ $hj('sd_made_fit') }}</span>
            </div>

        </div>

</div>

</div>
<div class="hj-appointment-card">

    <div class="hj-avatars">
        <img src="{{ asset('assets/f_assets/image/avators_new.png') }}" alt="Expert">
    </div>

    <div class="hj-appointment-top">
        <h4>{{ $hj('sd_appointment') }}</h4>
        <small>{{ $hj('sd_free') }}</small>
    </div>

    <div class="hj-appointment-bottom">
        <p>
            {{ $hj('sd_appointment_copy') }}
        </p>

        <a
            href="{{ $appointmentWhatsappUrl }}"
            target="_blank"
            rel="noopener"
            aria-label="Book appointment on WhatsApp"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true">
                <rect x="4" y="5" width="16" height="15" rx="2"></rect>
                <path d="M8 3v4M16 3v4M4 10h16"></path>
            </svg>
            {{ $hj('sd_book') }}
        </a>
    </div>

</div>
    
<div class="hj-accordion">

    <div class="hj-acc-item">
    <button type="button" class="hj-acc-btn">
{{ $hj('sd_size_fit') }}
    <span class="hj-acc-arrow">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor">
            <path 
                fill-rule="evenodd" 
                d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.08 1.04l-4.25 4.25a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" 
                clip-rule="evenodd">
            </path>
        </svg>
    </span>
</button>

        <div class="hj-acc-content">
            <p>
               {{ $hj('sd_size_copy') }}
               <a
                    class="hj-acc-guide-link"
                    href="https://www.hanifjewellers.com/assets/f_assets/pdf/ring-size-guide.pdf"
                    target="_blank"
                    rel="noopener noreferrer"
                >{{ $hj('sd_view_guide') }}</a>
            </p>
        </div>
    </div>

    <div class="hj-acc-item">
        <button type="button" class="hj-acc-btn">
    {{ $hj('sd_details_care') }}
    <span class="hj-acc-arrow">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor">
            <path 
                fill-rule="evenodd" 
                d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.08 1.04l-4.25 4.25a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" 
                clip-rule="evenodd">
            </path>
        </svg>
    </span>
</button>

        <div class="hj-acc-content">
            <p>
                {{ $hj('sd_care_copy') }}
            </p>
        </div>
    </div>

    <div class="hj-acc-item">
        <button type="button" class="hj-acc-btn">
   {{ $hj('sd_secure_title') }}
    <span class="hj-acc-arrow">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor">
            <path 
                fill-rule="evenodd" 
                d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.08 1.04l-4.25 4.25a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" 
                clip-rule="evenodd">
            </path>
        </svg>
    </span>
</button>

        <div class="hj-acc-content">
            <p>
                {{ $hj('sd_secure_copy') }}
            </p>
        </div>
    </div>

    <div class="hj-acc-item">
       <button type="button" class="hj-acc-btn">
{{ $hj('sd_shipping') }}
    <span class="hj-acc-arrow">
        <svg width="16" height="16" viewBox="0 0 20 20" fill="currentColor">
            <path 
                fill-rule="evenodd" 
                d="M5.23 7.21a.75.75 0 011.06.02L10 10.94l3.71-3.71a.75.75 0 111.08 1.04l-4.25 4.25a.75.75 0 01-1.06 0L5.21 8.27a.75.75 0 01.02-1.06z" 
                clip-rule="evenodd">
            </path>
        </svg>
    </span>
</button>

        <div class="hj-acc-content">
            <p>
                {{ $hj('sd_shipping_copy') }}
            </p>
        </div>
    </div>

</div>

            

        </aside>

    </div>


    

</section>
<div class="hj-details-lower-container" dir="ltr">
<section class="hj-handcrafted-banner">
    <div class="hj-handcrafted-container">
        <div class="hj-handcrafted-hero">
            <picture>
                <source
                    media="(max-width: 768px)"
                    srcset="{{ asset('assets/f_assets/image/solitaire/mobile.png') }}">
                <img src="{{ asset('assets/f_assets/image/solitaire/desktop.png') }}"
                    alt="Timeless solitaire rings">
            </picture>

            <div class="hj-handcrafted-hero-content">
                <img class="hj-handcrafted-logo"
                    src="{{ asset('assets/f_assets/image/solitaire/emb1.png') }}"
                    alt="Hanif Jewellers">
                <h2>{{ $hj('sd_timeless') }}</h2>
                <p>{{ $hj('sd_timeless_copy') }}</p>
            </div>
        </div>

        <div class="hj-handcrafted-experience">
            <div class="hj-handcrafted-image">
                <picture>
                    <source
                        media="(max-width: 768px)"
                        srcset="{{ asset('assets/f_assets/image/solitaire/mobile_latest_banner.png') }}">
                    <img src="{{ asset('assets/f_assets/image/solitaire/latest_banner.png') }}"
                        alt="Hanif Jewellers ring packaging">
                </picture>
            </div>

            <div class="hj-handcrafted-copy">
                <div>
                    <h3>{{ $hj('sd_experience') }}</h3>
                    <p>{{ $hj('sd_packaging') }}</p>
                </div>

                <a href="{{ route('collections.solitaire_new') }}">{{ $hj('sd_shop_now') }}</a>
            </div>
        </div>
    </div>
</section>
<section class="hj-lab-products-section">

    <div class="hj-lab-products-grid">

        @forelse($relatedProducts as $relatedProduct)

            @php
                $relatedMetals = collect($relatedProduct->metals ?? []);
                $relatedCarats = collect($relatedProduct->diamond_carats ?? []);
                $relatedVariants = collect($relatedProduct->variants ?? []);
                $relatedMetalImages = collect($relatedProduct->metal_images ?? []);
                $relatedGalleryImages = collect($relatedProduct->gallery_images ?? []);

                $defaultVariant = $relatedVariants->firstWhere('is_default', true) 
                    ?? $relatedVariants->first();

                $defaultMetalCode = $relatedProduct->default_metal_code
                    ?: ($defaultVariant['metal_code'] ?? ($relatedMetals->first()['code'] ?? ''));

                $defaultCarat = $relatedProduct->default_diamond_carat
                    ?: ($defaultVariant['diamond_carat'] ?? ($relatedCarats->first()['value'] ?? ''));

                $defaultMetal = $relatedMetals->firstWhere('code', $defaultMetalCode);

                $defaultMetalImageGroup = $relatedMetalImages->firstWhere('metal_code', $defaultMetalCode);

                // Only first image from metal_images
                $mainImage = data_get($defaultMetalImageGroup, 'images.0.image_path')
                    ?: data_get($relatedGalleryImages->toArray(), '0.image_path')
                    ?: null;

                $currency = $relatedProduct->displayCurrency();
                $relatedPresented = is_array($defaultVariant) ? $relatedProduct->presentVariant($defaultVariant) : [];
                $oldPrice = $relatedPresented['old_price'] ?? null;
                $price = $relatedPresented['price'] ?? null;
                $discount = $defaultVariant['discount_percent'] ?? null;

                $formatMoney = function ($value) use ($currency) {
                    if ($value === null || $value === '') {
                        return '';
                    }

                    return $currency . ' ' . number_format((float) $value, 0);
                };

                $detailUrl = route('solitaire.details', $relatedProduct->slug);

                if ($defaultMetalCode) {
                    $detailUrl .= '?metal=' . urlencode($defaultMetalCode);

                    if ($defaultCarat) {
                        $detailUrl .= '&carat=' . urlencode($defaultCarat);
                    }
                }
            @endphp

            <a href="{{ $detailUrl }}" class="hj-lab-product-card">
                <div class="hj-lab-img-box">
                    <span class="hj-lab-tag">
                        {{ $relatedProduct->displayTag() }}
                    </span>

                    @if($mainImage)
                        <img 
                            src="{{ asset($mainImage) }}" 
                            alt="{{ $relatedProduct->displayName() }}"
                        >
                    @else
                        <div class="hj-no-image">
                            No Image Available
                        </div>
                    @endif
                </div>

                <div class="hj-lab-product-info">
                    <h3>
                        {{ $relatedProduct->displayName() }}
                    </h3>

                    <p>
                        {{ $defaultCarat ?: '0.25' }} {{ __('site.solitaire_total_carat') }} · {{ $relatedProduct->displayShape() }} · {{ __('site.solitaire_word') }} · {{ $relatedProduct->displayMetalName(is_array($defaultMetal) ? $defaultMetal : []) }}
                    </p>

                    @unless($hideSolitairePrice)
                    <div class="hj-lab-price-row">
                        @if($oldPrice)
                            <span class="hj-old-price">
                                {{ $formatMoney($oldPrice) }}
                            </span>
                        @endif

                        <span class="hj-new-price">
                            {{ $price ? $formatMoney($price) : __('site.unavailable') }}
                        </span>

                        @if($discount)
                            <span class="hj-discount">
                                {{ $discount }}{{ $hj('percent_off') }}
                            </span>
                        @endif
                    </div>
                    @endunless
                </div>
            </a>

        @empty

            <div class="alert alert-warning">
                {{ $hj('sd_no_products') }}
            </div>

        @endforelse

    </div>

</section>
@php
    $reviewCount = isset($reviews) ? $reviews->count() : 0;

    $reviewGalleryImages = collect();

    if(isset($reviews)) {
        foreach ($reviews as $review) {
            if (!empty($review->images)) {
                foreach ($review->images as $image) {
                    if (!empty($image['image_path'])) {
                        $reviewGalleryImages->push([
                            'image_path' => $image['image_path'],
                            'alt_text' => $image['alt_text'] ?? $review->title ?? 'Review Image',
                        ]);
                    }
                }
            }
        }
    }
@endphp

@php
    $reviewCount = isset($reviews) ? $reviews->count() : 0;

    $reviewGalleryImages = collect();

    if (isset($reviews)) {
        foreach ($reviews as $review) {
            if (!empty($review->images)) {
                foreach ($review->images as $image) {
                    if (!empty($image['image_path'])) {
                        $reviewGalleryImages->push([
                            'image_path' => $image['image_path'],
                            'alt_text' => $image['alt_text'] ?? $review->title ?? 'Review Image',
                        ]);
                    }
                }
            }
        }
    }
@endphp

<section class="hj-review-section" dir="ltr">

    <div class="hj-review-container">

        {{-- TOP AREA --}}
        <div class="hj-review-top">

            {{-- SUMMARY --}}
            <div class="hj-review-summary">
                <h2>{{ $hj('sd_reviews') }}</h2>

                <div class="hj-rating-number">5.0</div>
                <div class="hj-rating-stars">★★★★★</div>

                <div class="hj-rating-count">
                    {{ $reviewCount }} {{ $hj('sd_reviews') }}
                </div>
            </div>

            {{-- GALLERY AREA --}}
            <div class="hj-review-gallery-area">

                <div class="hj-review-arrows">
                    <button type="button" class="hj-gallery-prev" aria-label="Previous image">
                        <img 
                            src="{{ asset('assets/f_assets/image/reviews/Icon.svg') }}" 
                            alt="Previous" 
                            class="hj-gallery-arrow-img hj-arrow-left"
                        >
                    </button>

                    <button type="button" class="hj-gallery-next" aria-label="Next image">
                        <img 
                            src="{{ asset('assets/f_assets/image/reviews/Vector.svg') }}" 
                            alt="Next" 
                            class="hj-gallery-arrow-img hj-arrow-right"
                        >
                    </button>
                </div>

                <div class="hj-review-gallery-viewport">
                    <div class="hj-review-gallery-track">

                        @forelse($reviewGalleryImages as $image)
                            <img 
                                src="{{ asset($image['image_path']) }}" 
                                alt="{{ $image['alt_text'] }}"
                            >
                        @empty
                            <p class="text-muted">{{ $hj('sd_no_review_images') }}</p>
                        @endforelse

                    </div>
                </div>

            </div>

        </div>


        {{-- SORT --}}
        <div class="hj-review-sort">
            <button type="button">
                {{ $hj('sd_sort') }} <span>⌄</span>
            </button>
        </div>


        {{-- REVIEW ITEMS --}}
        <div class="hj-review-list" id="hjReviewList">

            @forelse($reviews as $index => $review)

                <div 
                    class="hj-review-item hj-review-load-item"
                    style="{{ $index >= 3 ? 'display:none;' : '' }}"
                >

                    <div class="hj-review-text">
                        <h4>{{ $review->main_title ?? 'Customer' }}</h4>

                        <div class="hj-review-stars-small">★★★★★</div>

                        <!--<h5>{{ $review->title ?? 'Review Title' }}</h5>-->

                        <p>
                            {{ $review->description ?? '' }}
                        </p>
                    </div>

                    <div class="hj-review-media">
                        <span>
                            {{ $review->created_at ? $review->created_at->format('F d, Y') : '' }}
                        </span>

                        <!--<div class="hj-single-review-img">-->
                        <!--    @if(!empty($review->image))-->
                        <!--        <img -->
                        <!--            src="{{ asset($review->image) }}" -->
                        <!--            alt="{{ $review->title ?? 'Review Image' }}"-->
                        <!--        >-->
                        <!--    @elseif(!empty($review->images[0]['image_path']))-->
                        <!--        <img -->
                        <!--            src="{{ asset($review->images[0]['image_path']) }}" -->
                        <!--            alt="{{ $review->title ?? 'Review Image' }}"-->
                        <!--        >-->
                        <!--    @else-->
                        <!--        <div class="hj-no-image">-->
                        <!--            No Image-->
                        <!--        </div>-->
                        <!--    @endif-->
                        <!--</div>-->
                    </div>

                </div>

            @empty

                <div class="alert alert-warning">
                    {{ $hj('sd_no_reviews') }}
                </div>

            @endforelse

        </div>


        {{-- LOAD MORE --}}
        @if($reviews->count() > 3)
            <div class="hj-load-more" id="hjLoadMoreWrap">
                <button type="button" id="hjLoadMoreReviews">
                    {{ $hj('sd_load_more') }}
                </button>
            </div>
        @endif

    </div>

</section>
<!-- <section class="hj-other-questions">
    <div class="hj-other-questions-inner">

        <h2>Other Questions?</h2>

        <p>We are here 24/7 to answer question you may have.</p>

        <div class="hj-question-actions">
 <a 
    href="https://wa.me/{{ $appointmentWhatsappPhone }}" 
    class="hj-question-btn" 
    target="_blank"
>
    LIVE CHAT
</a>
        </div>

    </div>
</section> -->

</div>
<section class="hj-footer-brand-strip" aria-label="Hanif Jewellers">
    <img
        src="{{ asset('assets/f_assets/image/solitaire/emb1.png') }}"
        alt="Hanif Jewellers"
    >
</section>
@php
    $hjCopy = [
        'carat' => $hj('sd_carat_word'),
        'unavailable' => $hj('sd_unavailable'),
        'youSave' => $hj('sd_you_save'),
        'ready' => $hj('sd_ready'),
        'ringTitle' => $hj('sd_ring_title'),
        'inscription' => $hj('sd_inscription_prefix'),
        'addInscription' => $hj('sd_add_inscription'),
        'keepCase' => $uaeSolitaire,
        'arabicDigits' => $uaeSolitaire,
        'expertOnZero' => $uaeMarket,
        'hidePrices' => $hideSolitairePrice,
        'selectMetal' => $hj('sd_select_metal'),
        'selectCarat' => $hj('sd_select_carat'),
        'selectSize' => $hj('sd_select_size'),
        'certIgi' => $hj('sd_cert_igi'),
        'certHrd' => $hj('sd_cert_hrd'),
        'certGia' => $hj('sd_cert_gia'),
        'certBoth' => $hj('sd_cert_hrd_gia'),
        'certAll' => $hj('sd_cert_all'),
        'colors' => [
            'WHITE' => $uaeSolitaire ? $hj('sd_white') : 'WHITE',
            'YELLOW' => $uaeSolitaire ? $hj('sd_yellow') : 'YELLOW',
            'ROSE' => $uaeSolitaire ? $hj('sd_rose') : 'ROSE',
            'PLATINUM' => $uaeSolitaire ? $hj('sd_platinum') : 'PLATINUM',
        ],
    ];
@endphp
<script>
    const hjCopy = @json($hjCopy);
    function hjDigits(value) {
        const text = String(value ?? '');
        if (!hjCopy.arabicDigits) {
            return text;
        }
        const map = { '0': '٠', '1': '١', '2': '٢', '3': '٣', '4': '٤', '5': '٥', '6': '٦', '7': '٧', '8': '٨', '9': '٩', '.': '٫' };
        return text.replace(/[0-9.]/g, function (ch) { return map[ch] || ch; });
    }

    /** Inscription Modal Script */
document.addEventListener('DOMContentLoaded', function () {
    const openBtn = document.getElementById('hjOpenInscription');
    const closeBtn = document.getElementById('hjCloseInscription');
    const cancelBtn = document.getElementById('hjCancelInscription');
    const saveBtn = document.getElementById('hjSaveInscription');

    const overlay = document.getElementById('hjInscriptionOverlay');
    const modal = document.getElementById('hjInscriptionModal');

    const input = document.getElementById('hjInscriptionInput');
    const count = document.getElementById('hjInscriptionCount');
    const hiddenInput = document.getElementById('hjInscriptionHidden');
    const btnText = document.getElementById('hjInscriptionBtnText');

    const maxLength = 15;

    if (!openBtn || !overlay || !modal || !input || !count || !hiddenInput || !btnText) {
        return;
    }

    function openModal() {
        input.value = hiddenInput.value || '';
        updateCount();

        overlay.classList.add('active');
        modal.classList.add('active');

        setTimeout(function () {
            input.focus();
        }, 100);
    }

    function closeModal() {
        overlay.classList.remove('active');
        modal.classList.remove('active');
    }

    function updateCount() {
        let value = input.value || '';

        if (value.length > maxLength) {
            value = value.substring(0, maxLength);
            input.value = value;
        }

        count.textContent = value.length + '/' + maxLength;
    }

    openBtn.addEventListener('click', openModal);

    if (closeBtn) {
        closeBtn.addEventListener('click', closeModal);
    }

    if (cancelBtn) {
        cancelBtn.addEventListener('click', closeModal);
    }

    overlay.addEventListener('click', closeModal);
    input.addEventListener('input', updateCount);

    saveBtn.addEventListener('click', function () {
        const value = input.value.trim();

        hiddenInput.value = value;

        if (value) {
            btnText.textContent = hjCopy.inscription + ': ' + value;
        } else {
            btnText.textContent = hjCopy.addInscription;
        }

        closeModal();
    });

    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeModal();
        }
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const accordionButtons = document.querySelectorAll('.hj-acc-btn');

    accordionButtons.forEach(function (button) {
        button.addEventListener('click', function () {
            const currentItem = this.closest('.hj-acc-item');

            if (!currentItem) return;

            document.querySelectorAll('.hj-acc-item').forEach(function (item) {
                if (item !== currentItem) {
                    item.classList.remove('active');
                }
            });

            currentItem.classList.toggle('active');
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const dataScript = document.getElementById('hjDetailProductData');
    const gallery = document.getElementById('hjProductGallery');

    if (!dataScript || !gallery) return;

    const data = JSON.parse(dataScript.textContent);
    const galleryWrap = document.getElementById('hjGallerySliderWrap');
    const spinItem = document.getElementById('hj360GalleryItem');
    const mobileSpinTab = document.getElementById('hjMobileSpinTab');
    const mobileGalleryTab = document.getElementById('hjMobileGalleryTab');
    const compactMediaQuery = window.matchMedia('(max-width: 991px)');

    let selectedMetalCode = data.selected_metal_code || '';
    let selectedCaratIndex = Number(data.selected_carat_index || 0);

    const caratRange = document.getElementById('caratRange');
    const caratBtn = document.getElementById('caratBtn');
    function applyCaratRangeBackground(rangeEl, caratCount) {
        if (!rangeEl) {
            return;
        }

        const baseBar = 'linear-gradient(to right, #303030 0%, #303030 100%)';

        if (!caratCount || caratCount <= 1) {
            rangeEl.style.background = baseBar;
            return;
        }

        const tickHalf = 0.35;
        const layers = [];

        for (let i = 1; i < caratCount; i++) {
            const pos = (i / (caratCount - 1)) * 100;
            const start = Math.max(0, pos - tickHalf);
            const end = Math.min(100, pos + tickHalf);

            layers.push(
                'linear-gradient(to right, transparent ' + start + '%, #ffffff ' + start + '%, #ffffff ' + end + '%, transparent ' + end + '%)'
            );
        }

        layers.push(baseBar);
        rangeEl.style.background = layers.join(', ');
    }

    applyCaratRangeBackground(caratRange, (data.carats || []).length);
    const selectedMetalBtn = document.getElementById('selectedMetalBtn');
    const selectedMetalTitle = document.getElementById('selectedMetalTitle');

    const selectedMetalSpec = document.getElementById('selectedMetalSpec');
    const selectedMetalColorSpec = document.getElementById('selectedMetalColorSpec');
    const selectedCaratSpec = document.getElementById('selectedCaratSpec');
    const certificateSummaryEls = document.querySelectorAll('.js-certificate-summary');
    const certificateNameEls = document.querySelectorAll('.js-certificate-name');
    const certificateLogoContainers = document.querySelectorAll('.js-certificate-logos');
    const certificateLogoUrls = {
        igi: @json(asset('assets/f_assets/image/solitaire_logo/logo_IGI.webp')),
        hrd: @json(asset('assets/f_assets/image/solitaire_logo/hrd_logo.png')),
        gia: @json(asset('assets/f_assets/image/solitaire_logo/gia-logo.svg')),
    };

    const oldPriceEl = document.getElementById('detailOldPrice');
    const newPriceEl = document.getElementById('detailNewPrice');
    const savingTextEl = document.getElementById('detailSavingText');
    const caratPriceDiffEl = document.getElementById('caratPriceDiff');

    function normalizeCarat(value) {
        const number = Number(value);
        return isNaN(number) ? String(value) : number.toFixed(2);
    }

    function updateCertificate(carat) {
        const value = Number(carat && carat.value ? carat.value : carat);
        const key = isNaN(value) ? '' : value.toFixed(2);
        const name = hjCopy.certAll;
        const logos = ['0.50', '0.70', '0.90', '1.00'].indexOf(key) === -1 ? [] : [
            { src: certificateLogoUrls.igi, alt: 'IGI' },
            { src: certificateLogoUrls.hrd, alt: 'HRD' },
            { src: certificateLogoUrls.gia, alt: 'GIA' }
        ];

        certificateSummaryEls.forEach(function (element) {
            element.textContent = name;
        });

        certificateNameEls.forEach(function (element) {
            element.textContent = name;
        });

        certificateLogoContainers.forEach(function (container) {
            container.replaceChildren();

            logos.forEach(function (logo) {
                const image = document.createElement('img');
                image.className = 'hj-certificate-logo';
                image.src = logo.src;
                image.alt = logo.alt;

                if (logo.alt === 'HRD') {
                    const mark = document.createElement('span');
                    const word = document.createElement('span');
                    mark.className = 'hj-certificate-mark';
                    word.className = 'hj-certificate-word';
                    word.textContent = 'HRD';
                    mark.appendChild(image);
                    mark.appendChild(word);
                    container.appendChild(mark);
                    return;
                }

                container.appendChild(image);
            });
        });
    }

    function makeAssetUrl(path) {
        if (!path) return '';

        if (path.startsWith('http') || path.startsWith('/')) {
            return path;
        }

        return window.location.origin + '/' + path;
    }

    function formatMoney(value) {
        if (value === null || value === undefined || value === '') {
            return '';
        }

        const number = Number(value);

        if (isNaN(number)) {
            return data.currency + ' ' + value;
        }

        return data.currency + ' ' + number.toLocaleString(undefined, {
            maximumFractionDigits: 0
        });
    }

    function getSelectedCarat() {
        return data.carats[selectedCaratIndex] || data.carats[0] || null;
    }

    function findMetal(metalCode) {
        return (data.metals || []).find(function (metal) {
            return String(metal.code) === String(metalCode);
        });
    }

    function findVariant(metalCode, caratValue) {
        return (data.variants || []).find(function (variant) {
            const status = variant.status === undefined
                || variant.status === true
                || variant.status === 1
                || variant.status === '1';

            return status
                && String(variant.metal_code) === String(metalCode)
                && normalizeCarat(variant.diamond_carat) === normalizeCarat(caratValue);
        });
    }

    function findBaseVariant(metalCode) {
        const firstCarat = data.carats[0];

        if (!firstCarat) return null;

        return findVariant(metalCode, firstCarat.value);
    }

    function getMetalColor(metal) {
        if (!metal) {
            return 'WHITE';
        }

        if (metal.tone) {
            const tone = String(metal.tone).toUpperCase();
            return hjCopy.colors[tone] || tone;
        }

        const metalText = String(metal.name || '').toLowerCase();

        if (metalText.includes('rose') || metalText.includes('pink')) {
            return 'ROSE';
        }

        if (metalText.includes('yellow')) {
            return 'YELLOW';
        }

        if (metalText.includes('white') || metalText.includes('silver')) {
            return 'WHITE';
        }

        if (metalText.includes('platinum')) {
            return 'PLATINUM';
        }

        if (metalText.includes('gold')) {
            return 'GOLD';
        }

        return 'WHITE';
    }

    function getMetalImages(metalCode) {
        const group = (data.metal_images || []).find(function (item) {
            return String(item.metal_code) === String(metalCode);
        });

        if (group && group.images && group.images.length > 0) {
            return group.images.slice().sort(function (a, b) {
                return Number(a.sort_order || 0) - Number(b.sort_order || 0);
            });
        }

        if (data.gallery_images && data.gallery_images.length > 0) {
            return data.gallery_images.slice().sort(function (a, b) {
                return Number(a.sort_order || 0) - Number(b.sort_order || 0);
            });
        }

        return [];
    }

    function getMetalFrames(metalCode) {
        const group = (data.metal_images || []).find(function (item) {
            return String(item.metal_code) === String(metalCode);
        });

        if (group && group.frames && group.frames.frame_count) {
            return group.frames;
        }

        return null;
    }

    function setMobileMediaView(view) {
        const hasSpin = mobileSpinTab && !mobileSpinTab.hidden;
        const nextView = view === 'spin' && hasSpin ? 'spin' : 'gallery';

        if (galleryWrap) {
            galleryWrap.dataset.mobileView = nextView;
        }

        if (mobileSpinTab) {
            mobileSpinTab.classList.toggle('active', nextView === 'spin');
        }

        if (mobileGalleryTab) {
            mobileGalleryTab.classList.toggle('active', nextView === 'gallery');
        }

        gallery.scrollLeft = 0;

        if (typeof window.hjInitGallerySlider === 'function') {
            window.hjInitGallerySlider();
        }
    }

    function syncSpinAvailability(frames) {
        const hasFrames = !!(frames && frames.frame_count);

        if (spinItem) {
            spinItem.style.display = hasFrames ? '' : 'none';
        }

        if (mobileSpinTab) {
            mobileSpinTab.hidden = !hasFrames;
        }

        if (compactMediaQuery.matches) {
            setMobileMediaView(hasFrames ? 'spin' : 'gallery');
        } else if (galleryWrap) {
            galleryWrap.dataset.mobileView = 'gallery';
        }
    }

    function renderGallery(metalCode) {
        const images = getMetalImages(metalCode);

        let html = '';

        if (!images || images.length === 0) {
            html = `
                <div class="hj-gallery-no-image">
                    No images available for this metal.
                </div>
            `;
        } else {
            images.forEach(function (image, index) {
                const imagePath = makeAssetUrl(image.image_path);

                html += `
                    <div class="hj-gallery-item hj-product-image-item">
                        ${index === 0 ? '<span class="hj-badge">' + hjCopy.ready + '</span>' : ''}
                        <img 
                            src="${imagePath}" 
                            alt="${image.alt_text || data.name || 'Product image'}"
                        >
                    </div>
                `;
            });
        }

        gallery.querySelectorAll('.hj-product-image-item, .hj-gallery-no-image').forEach(function (item) {
            item.remove();
        });

        gallery.insertAdjacentHTML('beforeend', html);

        const cartSelectedImageInput = document.getElementById('cartSelectedImageInput');

        if (cartSelectedImageInput && images && images.length > 0 && images[0].image_path) {
            cartSelectedImageInput.value = String(images[0].image_path).replace(/^\/+/, '');
        }
    }

    function updateUrl() {
        const carat = getSelectedCarat();
        const url = new URL(window.location.href);

        if (selectedMetalCode) {
            url.searchParams.set('metal', selectedMetalCode);
        }

        if (carat && carat.value) {
            url.searchParams.set('carat', carat.value);
        }

        window.history.replaceState({}, '', url.toString());
    }

    function updateDetail(options) {
        const settings = Object.assign({
            refreshGallery: true,
            updateUrl: true,
            syncCaratRange: true,
        }, options || {});

        const metal = findMetal(selectedMetalCode);
        const carat = getSelectedCarat();

        if (!carat) return;

        const variant = findVariant(selectedMetalCode, carat.value);
        const baseVariant = findBaseVariant(selectedMetalCode);

        document.querySelectorAll('.metal-chip').forEach(function (btn) {
            const isActive = String(btn.dataset.metalCode) === String(selectedMetalCode);
            btn.classList.toggle('active', isActive);
            btn.setAttribute('aria-pressed', isActive ? 'true' : 'false');
        });

        if (settings.refreshGallery) {
            renderGallery(selectedMetalCode);

            const frames = getMetalFrames(selectedMetalCode);

            if (typeof window.hjUpdate360Viewer === 'function') {
                window.hjUpdate360Viewer(frames);
            }

            syncSpinAvailability(frames);

            if (typeof window.hjInitGallerySlider === 'function') {
                window.hjInitGallerySlider();
            }
        }

        const metalName = metal && metal.name
            ? metal.name
            : selectedMetalCode;

        const metalColor = getMetalColor(metal);

        if (selectedMetalBtn) {
            selectedMetalBtn.textContent = hjCopy.keepCase ? metalName : metalName.toUpperCase();
        }

        if (selectedMetalTitle) {
            selectedMetalTitle.textContent = hjCopy.ringTitle + ' - ' + metalName;
        }

        if (selectedMetalSpec) {
            selectedMetalSpec.textContent = hjCopy.keepCase ? metalName : metalName.toUpperCase();
        }

        if (selectedMetalColorSpec) {
            selectedMetalColorSpec.textContent = metalColor;
        }

        if (settings.syncCaratRange && caratRange) {
            caratRange.value = String(selectedCaratIndex);
        }

        if (caratRange) {
            caratRange.setAttribute('aria-valuenow', String(selectedCaratIndex));
            caratRange.setAttribute(
                'aria-valuetext',
                String((carat.label || carat.value) + ' carat')
            );
        }

        if (caratBtn) {
            caratBtn.textContent = hjDigits(carat.label || carat.value) + ' ' + hjCopy.carat;
        }

        if (selectedCaratSpec) {
            selectedCaratSpec.textContent = hjDigits(carat.label || carat.value) + ' ' + hjCopy.carat;
        }

        updateCertificate(carat);

        function syncExpertOffer(variant) {
            const priceBlock = document.getElementById('hjPriceBlock');
            const buyBtn = document.getElementById('hjCartSubmitBtn');
            const expertBtn = document.getElementById('hjTalkExpertBtn');

            if (hjCopy.hidePrices) {
                if (priceBlock) priceBlock.hidden = true;
                if (buyBtn) buyBtn.hidden = true;
                if (expertBtn) expertBtn.hidden = false;
                if (caratPriceDiffEl) caratPriceDiffEl.textContent = '';
                return;
            }

            if (!hjCopy.expertOnZero) {
                return;
            }

            const priced = !!(variant && Number(variant.price) > 0);

            if (priceBlock) priceBlock.hidden = !priced;
            if (buyBtn) buyBtn.hidden = !priced;
            if (expertBtn) expertBtn.hidden = priced;
        }

        syncExpertOffer(variant);

        if (hjCopy.hidePrices) {
            if (oldPriceEl) oldPriceEl.textContent = '';
            if (newPriceEl) newPriceEl.textContent = '';
            if (savingTextEl) savingTextEl.textContent = '';
            if (caratPriceDiffEl) caratPriceDiffEl.textContent = '';
            return;
        }

        if (variant) {
            if (oldPriceEl) {
                oldPriceEl.textContent = variant.old_price
                    ? formatMoney(variant.old_price)
                    : '';
            }

            if (newPriceEl) {
                newPriceEl.textContent = variant.price
                    ? formatMoney(variant.price)
                    : hjCopy.unavailable;
            }

            if (savingTextEl) {
                savingTextEl.textContent = variant.discount_percent
                    ? hjCopy.youSave + ' ' + variant.discount_percent + ' %'
                    : '';
            }

            if (caratPriceDiffEl) {
                let priceDifferenceText = '';

                if (baseVariant && variant.price && baseVariant.price) {
                    const diff = Number(variant.price) - Number(baseVariant.price);

                    priceDifferenceText = diff === 0
                        ? ''
                        : (diff > 0 ? '+' : '-') + formatMoney(Math.abs(diff));
                }

                caratPriceDiffEl.textContent = priceDifferenceText;
            }
        } else {
            if (oldPriceEl) oldPriceEl.textContent = '';
            if (newPriceEl) newPriceEl.textContent = hjCopy.unavailable;
            if (savingTextEl) savingTextEl.textContent = '';
            if (caratPriceDiffEl) caratPriceDiffEl.textContent = '';
        }

        const cartMetalInput = document.getElementById('cartMetalInput');
        const cartCaratInput = document.getElementById('cartCaratInput');

        if (cartMetalInput) {
            cartMetalInput.value = selectedMetalCode;
        }

        if (cartCaratInput && carat.value) {
            cartCaratInput.value = carat.value;
        }

        if (settings.updateUrl) {
            updateUrl();
        }

    }

    function snapCaratRangeToPointer(rangeEl, clientX) {
        const max = Number(rangeEl.max) || 0;

        if (max <= 0) {
            return;
        }

        const rect = rangeEl.getBoundingClientRect();
        const ratio = Math.min(1, Math.max(0, (clientX - rect.left) / rect.width));
        const index = Math.round(ratio * max);

        if (Number(rangeEl.value) !== index) {
            rangeEl.value = String(index);
            selectedCaratIndex = index;
            updateDetail({
                refreshGallery: false,
                updateUrl: false,
                syncCaratRange: false,
            });
        }
    }

    document.querySelectorAll('.metal-chip').forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            e.preventDefault();

            selectedMetalCode = this.dataset.metalCode;
            updateDetail();
        });
    });

    if (mobileSpinTab) {
        mobileSpinTab.addEventListener('click', function () {
            setMobileMediaView('spin');
        });
    }

    if (mobileGalleryTab) {
        mobileGalleryTab.addEventListener('click', function () {
            setMobileMediaView('gallery');
        });
    }

    compactMediaQuery.addEventListener('change', function () {
        syncSpinAvailability(getMetalFrames(selectedMetalCode));
    });

    if (caratRange) {
        caratRange.addEventListener('input', function () {
            selectedCaratIndex = Number(this.value);
            updateDetail({
                refreshGallery: false,
                updateUrl: false,
                syncCaratRange: false,
            });
        });

        caratRange.addEventListener('change', function () {
            selectedCaratIndex = Number(this.value);
            updateDetail({
                refreshGallery: false,
                updateUrl: true,
                syncCaratRange: false,
            });
        });

        caratRange.addEventListener('pointerdown', function (event) {
            if (event.button !== 0) {
                return;
            }

            snapCaratRangeToPointer(this, event.clientX);
        });
    }

    updateDetail();
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.hj-acc-item button').forEach(function (button) {
        button.addEventListener('click', function () {
            const currentItem = this.closest('.hj-acc-item');

            document.querySelectorAll('.hj-acc-item').forEach(function (item) {
                if (item !== currentItem) {
                    item.classList.remove('active');
                }
            });

            currentItem.classList.toggle('active');
        });
    });
});
</script>
<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | RING SIZE SELECTION
    |--------------------------------------------------------------------------
    */

    const sizeBox = document.getElementById('hjRingSizeBox');
    const sizeToggle = document.getElementById('hjRingSizeToggle');
    const sizeSelected = document.getElementById('hjRingSizeSelected');
    const sizeError = document.getElementById('hjRingSizeError');
    const mainRingSizeInput = document.getElementById('hjRingSizeInput');
    const cartRingSizeInput = document.getElementById('cartRingSizeInput');

    const sizeOptions = document.querySelectorAll('.hj-ring-size-option');

    function setRingSizeOpen(isOpen) {
        if (!sizeBox) return;
        sizeBox.classList.toggle('active', isOpen);
        if (sizeToggle) {
            sizeToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        }
    }

    function clearRingSizeError() {
        if (sizeBox) {
            sizeBox.classList.remove('is-invalid');
        }
        if (sizeError) {
            sizeError.hidden = true;
        }
    }

    function showRingSizeError() {
        if (sizeBox) {
            sizeBox.classList.add('is-invalid');
        }
        if (sizeError) {
            sizeError.hidden = false;
        }
    }

    if (sizeToggle && sizeBox) {
        sizeToggle.addEventListener('click', function (event) {
            event.stopPropagation();
            setRingSizeOpen(!sizeBox.classList.contains('active'));
        });
    }

    sizeOptions.forEach(function (option) {
        option.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();

            const selectedSize = this.getAttribute('data-size');

            if (!selectedSize) return;

            if (sizeSelected) {
                sizeSelected.textContent = this.textContent.trim();
                sizeSelected.classList.remove('hj-ring-size-placeholder');
            }

            if (mainRingSizeInput) {
                mainRingSizeInput.value = selectedSize;
            }

            if (cartRingSizeInput) {
                cartRingSizeInput.value = selectedSize;
            }

            const ringSizeSpec = document.getElementById('selectedRingSizeSpec');
            if (ringSizeSpec) {
                ringSizeSpec.textContent = this.textContent.trim();
            }

            sizeOptions.forEach(function (btn) {
                btn.classList.remove('active');
                btn.setAttribute('aria-selected', 'false');
            });

            this.classList.add('active');
            this.setAttribute('aria-selected', 'true');

            clearRingSizeError();
            setRingSizeOpen(false);
        });
    });

    document.addEventListener('click', function (event) {
        if (sizeBox && !sizeBox.contains(event.target)) {
            setRingSizeOpen(false);
        }
    });


    /*
    |--------------------------------------------------------------------------
    | SELECTED IMAGE HANDLING
    |--------------------------------------------------------------------------
    */

    function cleanImagePath(value) {
        if (!value) return '';

        value = value.replace(window.location.origin + '/', '');
        value = value.replace(/^\/+/, '');

        return value;
    }

    function setSelectedCartImage(imagePath) {
        const cartSelectedImageInput = document.getElementById('cartSelectedImageInput');

        if (!cartSelectedImageInput || !imagePath) return;

        cartSelectedImageInput.value = cleanImagePath(imagePath);
    }

    function syncCurrentMainImage() {
        const mainImage =
            document.querySelector('#hjProductGallery .hj-gallery-item img') ||
            document.getElementById('mainSolitaireImage') ||
            document.getElementById('mainProductImage') ||
            document.getElementById('hjMainSolitaireImage') ||
            document.querySelector('.hj-main-image img') ||
            document.querySelector('.product-main-image img');

        if (mainImage && mainImage.getAttribute('src')) {
            setSelectedCartImage(mainImage.getAttribute('src'));
        }
    }


    /*
    |--------------------------------------------------------------------------
    | GALLERY IMAGE CLICK
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function (event) {
        const imageElement = event.target.closest('[data-image], [data-image-path]');

        if (!imageElement) return;

        const selectedImage =
            imageElement.getAttribute('data-image') ||
            imageElement.getAttribute('data-image-path') ||
            imageElement.getAttribute('src') ||
            '';

        if (selectedImage) {
            setSelectedCartImage(selectedImage);
        }
    });


    /*
    |--------------------------------------------------------------------------
    | METAL SELECTION
    |--------------------------------------------------------------------------
    */

    document.addEventListener('click', function (event) {
        const metalElement = event.target.closest('[data-metal-code], .metal-chip');

        if (!metalElement) return;

        const cartMetalInput = document.getElementById('cartMetalInput');

        const metalCode =
            metalElement.getAttribute('data-metal-code') ||
            metalElement.getAttribute('data-metal') ||
            metalElement.value ||
            '';

        if (cartMetalInput && metalCode) {
            cartMetalInput.value = metalCode;
        }

        const metalImage =
            metalElement.getAttribute('data-first-image') ||
            metalElement.getAttribute('data-image') ||
            metalElement.getAttribute('data-image-path') ||
            '';

        if (metalImage) {
            setSelectedCartImage(metalImage);
        } else {
            setTimeout(syncCurrentMainImage, 200);
        }
    });


    /*
    |--------------------------------------------------------------------------
    | ADD TO CART FORM
    |--------------------------------------------------------------------------
    */

    const form = document.getElementById('hjAddToCartForm');
    const cartSubmitBtn = document.getElementById('hjCartSubmitBtn');

    if (!form) return;

    form.addEventListener('submit', function (event) {
        event.preventDefault();

        if (cartSubmitBtn && cartSubmitBtn.disabled) {
            return;
        }

        const ringSizeMain = document.getElementById('hjRingSizeInput');
        const inscriptionMain = document.getElementById('hjInscriptionHidden');

        const cartMetal = document.getElementById('cartMetalInput');
        const cartCarat = document.getElementById('cartCaratInput');
        const cartRingSize = document.getElementById('cartRingSizeInput');
        const cartInscription = document.getElementById('cartInscriptionInput');
        const cartSelectedImage = document.getElementById('cartSelectedImageInput');

        if (cartRingSize && ringSizeMain) {
            cartRingSize.value = ringSizeMain.value || '';
        }

        if (cartInscription && inscriptionMain) {
            cartInscription.value = inscriptionMain.value || '';
        }

        if (cartSelectedImage && !cartSelectedImage.value) {
            syncCurrentMainImage();
        }

        const activeColor = document.querySelector('[data-color-code].active') || document.querySelector('[data-color-code]');
        const activeClarity = document.querySelector('[data-clarity-code].active') || document.querySelector('[data-clarity-code]');
        const activeMetal = document.querySelector('[data-metal-code].active') || document.querySelector('[data-metal-code]');
        const cartColor = document.getElementById('cartColorInput');
        const cartClarity = document.getElementById('cartClarityInput');

        if (cartColor && !cartColor.value && activeColor) {
            cartColor.value = activeColor.getAttribute('data-color-code') || '';
        }

        if (cartClarity && !cartClarity.value && activeClarity) {
            cartClarity.value = activeClarity.getAttribute('data-clarity-code') || '';
        }

        if (cartMetal && !cartMetal.value && activeMetal) {
            cartMetal.value = activeMetal.getAttribute('data-metal-code') || '';
        }

        if (cartCarat && !cartCarat.value && data.carats && data.carats.length) {
            const caratIndex = Number(data.selected_carat_index || 0);
            const fallbackCarat = data.carats[caratIndex] || data.carats[0];
            cartCarat.value = fallbackCarat && fallbackCarat.value ? fallbackCarat.value : '';
        }

        if (!cartRingSize || !cartRingSize.value) {
            showRingSizeError();
            showToast('error', hjCopy.selectSize);
            if (sizeToggle) {
                sizeToggle.focus();
            }
            return;
        }

        clearRingSizeError();

        const formData = new FormData(form);
        const defaultCartLabel = cartSubmitBtn ? cartSubmitBtn.textContent : 'ADD TO CART';

        if (cartSubmitBtn) {
            cartSubmitBtn.disabled = true;
            cartSubmitBtn.textContent = 'ADDING...';
            cartSubmitBtn.setAttribute('aria-busy', 'true');
        }

        fetch("{{ route('cart.add') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': form.querySelector('input[name="_token"]').value,
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(async response => {
            const data = await response.json();

            if (!response.ok) {
                throw data;
            }

            return data;
        })
        .then(data => {
            showToast('success', data.message || 'Added to cart successfully.');

            if (data.success) {
                setTimeout(() => {
                    window.location.href = "{{ url('/checkout') }}";
                }, 800);
            }
        })
        .catch(function (error) {
            showToast('error', error.message || 'Something went wrong. Please try again.');
        })
        .finally(function () {
            if (cartSubmitBtn) {
                cartSubmitBtn.disabled = false;
                cartSubmitBtn.textContent = defaultCartLabel;
                cartSubmitBtn.removeAttribute('aria-busy');
            }
        });
    });


    /*
    |--------------------------------------------------------------------------
    | DEFAULT IMAGE ON PAGE LOAD
    |--------------------------------------------------------------------------
    */

    setTimeout(syncCurrentMainImage, 500);

});
</script>
@endsection
