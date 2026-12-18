<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'ar' ? 'ar-AE' : 'en' }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

@php
    $cwvLite = View::hasSection('cwv_lite');
    $thirdPartyDelayMs = $cwvLite ? 6500 : 1800;
    $isMobileUi = \App\Support\SiteDevice::isMobile();
    $isDesktopUi = ! $isMobileUi;
@endphp

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- LCP preload MUST be first resource hint (before CSS/fonts) --}}
    @stack('priority')
    <link rel="canonical" href="{{ request()->url() }}">
    <title>@yield('title', 'Hanif Jewellers® OFFICIAL WEBSITE - Heritage Par Excellence Since 1978')@hasSection('title') | Hanif Jewellers® OFFICIAL WEBSITE - Heritage Par Excellence Since 1978 @endif</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('assets/f_assets/image/favicon_hanif_32x32.jpg') }}" type="image/x-icon">
    @include('public.partials.locale-assets')
    @if($cwvLite)
    {{-- Defer site CSS so hero LCP wins the network; noscript keeps layout --}}
    <link rel="stylesheet" href="{{ asset('assets/f_assets/css/style.css') }}" media="print" onload="this.media='all'">
    <noscript><link rel="stylesheet" href="{{ asset('assets/f_assets/css/style.css') }}"></noscript>
    @else
    <link rel="stylesheet" href="{{ asset('assets/f_assets/css/style.css') }}">
    @endif
    @unless($cwvLite)
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@14..32,400;500&family=Cinzel+Decorative:wght@400;700&family=Cormorant+Garamond:wght@400;500;600&family=Montserrat:wght@400;500;600&display=swap" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer"
        media="print" onload="this.media='all'">
    <noscript>
        <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@14..32,400;500&family=Cinzel+Decorative:wght@400;700&family=Cormorant+Garamond:wght@400;500;600&family=Montserrat:wght@400;500;600&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
            integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
            crossorigin="anonymous" referrerpolicy="no-referrer">
    </noscript>
    @else
    {{-- cwv_lite: fonts/FA after first paint so they do not fight hero LCP --}}
    <script>
    (function () {
      var done = false;
      function loadLateCss() {
        if (done) return;
        done = true;
        [
          'https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@14..32,400;500&family=Cinzel+Decorative:wght@400;700&family=Cormorant+Garamond:wght@400;500;600&family=Montserrat:wght@400;500;600&display=swap',
          'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css'
        ].forEach(function (href) {
          var l = document.createElement('link');
          l.rel = 'stylesheet';
          l.href = href;
          if (href.indexOf('cdnjs') !== -1) {
            l.integrity = 'sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg==';
            l.crossOrigin = 'anonymous';
            l.referrerPolicy = 'no-referrer';
          }
          document.head.appendChild(l);
        });
      }
      ['pointerdown', 'touchstart', 'keydown', 'scroll'].forEach(function (ev) {
        window.addEventListener(ev, loadLateCss, { once: true, passive: true });
      });
      window.addEventListener('load', function () {
        setTimeout(loadLateCss, 1200);
      });
    })();
    </script>
    @endunless
    @stack('head')
    <style>
:root{
  --bg:transparent;
  --text:#ffffff;
  --border:#e5e5e5;

  /* Controls how “close” icons/left links feel to HANIF */
  --shellMax: 1320px;   /* 1200 / 1280 / 1320 / 1360 */
  --shellPad: 24px;     /* 18–32 */
}

*{ box-sizing:border-box; }
body{ margin:0; font-family:'OptimaNovaLTPro, sans-serif'; background:#fff; }

/* Fixed Header (no layout vibration) */
.luxury-header{
  position: fixed;        /* ✅ changed from sticky */
  top: 0;
  left: 0;
  right: 0;
  z-index: 9999;
  background: transparent !important;
  /* no will-change:transform — it traps position:fixed mega menus */
}

/* Spacer keeps page from jumping */
.header-spacer{
  display: none !important;
  height: 0 !important;
  background: transparent !important;
}

/* Cartier-like centered “shell” so left/logo/right stay together */
.luxury-shell{
  max-width: var(--shellMax);
  margin: 0 auto;
  padding: 0 var(--shellPad);
  background: transparent !important;
  position: relative;
}

/* One-row header (left | centered logo | right) */
.header-row{
  display: grid;
  grid-template-columns: 1fr auto 1fr;
  align-items: center;
  padding: 18px 0;
  column-gap: 24px;
  background: transparent !important;
}

/* LEFT */
.header-left{
  justify-self: start;
  display: flex;
  align-items: center;
  gap: 22px;
  white-space: nowrap;
  flex-wrap: nowrap;
  font-size: 11px;
  letter-spacing: 1.6px;
  text-transform: uppercase;
  color: var(--text);
}
.header-left a{
  text-decoration: none;
  color: var(--text);
  opacity: .85;
}

/* CENTER LOGO (image) */
.header-logo{
  justify-self: center;
  display: inline-flex;
  align-items: center;
  text-decoration: none;
  line-height: 1;
}
.header-logo-img{
  display:block;
  height: 40px;   /* adjust 44–60 */
  width: auto;
  object-fit: contain;
}

/* RIGHT ICONS */
.header-right{
  justify-self: end;
  display: flex;
  align-items: center;
  gap: 18px;
  white-space: nowrap;
  flex-wrap: nowrap;
}
.header-right a{
  color: var(--text);
  font-size: 16px;
  line-height: 1;
  text-decoration: none;
  opacity: .85;
  display: inline-flex;
  align-items: center;
}

/* NAV (below header row) */
.main-nav{
  display: flex;
  justify-content: center;
  align-items: center;
  gap: 30px;
  padding: 14px 170px 18px 190px;
  background: transparent !important;

  font-size: 12px;
  letter-spacing: 1.5px;
  text-transform: uppercase;
  white-space: nowrap;
  overflow-x: auto;
  scrollbar-width: none;
}
.main-nav::-webkit-scrollbar{ display:none; }
/* Top-level nav only — do NOT style mega-menu links (white-on-white bug) */
.main-nav > a,
.main-nav > .dropdown > .dropdown-toggle{
  text-decoration: none;
  color: var(--text);
  opacity: .9;
  flex: 0 0 auto;
}
.header-static-tools{
  position: absolute;
  right: var(--shellPad);
  top: 50%;
  transform: translateY(-50%);
  display: inline-flex;
  align-items: center;
  gap: 14px;
  z-index: 10020;
}
.nav-divider{
  width: 1px;
  height: 14px;
  background: #ffffff;
  opacity: .9;
  margin: 0 6px;
  flex: 0 0 auto;
}

/* Responsive on ALL desktop sizes */
@media (max-width: 1400px){
  :root{ --shellPad: 20px; }
  .header-row{ column-gap: 18px; }
  .header-left{ gap: 18px; }
}
@media (max-width: 1200px){
  :root{ --shellPad: 18px; --shellMax: 1200px; }
  .header-left{ font-size: 10.5px; gap: 14px; }
  .header-right{ gap: 14px; }
  .header-static-tools{ gap: 10px; }
  .main-nav{ padding-left: 170px; padding-right: 145px; }
}

/* ✅ No hover / no transparency effects on DESKTOP */
@media (min-width: 992px){

  /* Stay transparent unless Jewellery mega is open OR past the hero banner */
  .luxury-header:not(.hero-passed):not(.hj-mega-open):not(:has(.hj-mega:hover)):not(:has(.hj-mega.show)),
  .luxury-header:not(.hero-passed):not(.hj-mega-open):not(:has(.hj-mega:hover)):not(:has(.hj-mega.show)):hover{
    background-color:transparent !important;
  }

  /* Keep top-level header links transparent without forcing dropdown internals */
  .luxury-header .header-left > a,
  .luxury-header .header-right > a,
  .luxury-header .main-nav > a,
  .luxury-header .main-nav > .dropdown > .dropdown-toggle,
  .luxury-header .header-static-tools > a,
  .luxury-header .header-static-tools > .dropdown > a,
  .luxury-header .header-static-tools > .dropdown > a *{
    background-color: transparent !important;
  }

  .luxury-header .header-left > a,
  .luxury-header .header-left > a:hover,
  .luxury-header .header-left > a:focus,
  .luxury-header .header-left > a:active,
  .luxury-header .header-left > a:visited,
  .luxury-header .header-right > a,
  .luxury-header .header-right > a:hover,
  .luxury-header .header-right > a:focus,
  .luxury-header .header-right > a:active,
  .luxury-header .header-right > a:visited,
  .luxury-header .main-nav > a,
  .luxury-header .main-nav > a:hover,
  .luxury-header .main-nav > a:focus,
  .luxury-header .main-nav > a:active,
  .luxury-header .main-nav > a:visited,
  .luxury-header .main-nav > .dropdown > .dropdown-toggle,
  .luxury-header .main-nav > .dropdown > .dropdown-toggle:hover,
  .luxury-header .main-nav > .dropdown > .dropdown-toggle:focus,
  .luxury-header .main-nav > .dropdown > .dropdown-toggle:active,
  .luxury-header .main-nav > .dropdown > .dropdown-toggle:visited,
  .luxury-header .header-static-tools > a,
  .luxury-header .header-static-tools > a:hover,
  .luxury-header .header-static-tools > a:focus,
  .luxury-header .header-static-tools > a:active,
  .luxury-header .header-static-tools > a:visited,
  .luxury-header .header-static-tools #cartHeader a,
  .luxury-header .header-static-tools #cartHeader a:hover,
  .luxury-header .header-static-tools #cartHeader a:focus,
  .luxury-header .header-static-tools #cartHeader a:active,
  .luxury-header .header-static-tools #cartHeader a:visited,
  .luxury-header .header-static-tools > .dropdown > a,
  .luxury-header .header-static-tools > .dropdown > a:hover,
  .luxury-header .header-static-tools > .dropdown > a:focus,
  .luxury-header .header-static-tools > .dropdown > a:active,
  .luxury-header .header-static-tools > .dropdown > a:visited,
  .luxury-header .header-static-tools .hj-region,
  .luxury-header .header-static-tools .hj-region__trigger,
  .luxury-header .hj-gold-menu__btn{
    color:#ffffff !important;
    opacity:1 !important;
    text-decoration:none !important;
    outline:none !important;
    box-shadow:none !important;
  }

  .luxury-header .header-left > a i,
  .luxury-header .header-right > a i,
  .luxury-header .main-nav > a i,
  .luxury-header .main-nav > .dropdown > .dropdown-toggle i,
  .luxury-header .header-static-tools > a i,
  .luxury-header .header-static-tools > .dropdown > a i,
  .luxury-header .header-left > a:hover i,
  .luxury-header .header-right > a:hover i,
  .luxury-header .main-nav > a:hover i,
  .luxury-header .main-nav > .dropdown > .dropdown-toggle:hover i,
  .luxury-header .header-static-tools > a:hover i,
  .luxury-header .header-static-tools #cartHeader a i,
  .luxury-header .header-static-tools #cartHeader a:hover i,
  .luxury-header .header-static-tools #cartHeader a:focus i,
  .luxury-header .header-static-tools > .dropdown > a:hover i,
  .luxury-header .header-left > a:focus i,
  .luxury-header .header-right > a:focus i,
  .luxury-header .main-nav > a:focus i,
  .luxury-header .main-nav > .dropdown > .dropdown-toggle:focus i,
  .luxury-header .header-static-tools > a:focus i,
  .luxury-header .header-static-tools > .dropdown > a:focus i{
    color:#ffffff !important;
    opacity:1 !important;
  }

  .luxury-header .nav-link:hover,
  .luxury-header .nav-link:focus,
  .luxury-header .dropdown-toggle:hover,
  .luxury-header .dropdown-toggle:focus{
    background-color:transparent !important;
  }

  .luxury-header a{
    -webkit-tap-highlight-color: transparent;
  }

  .luxury-header .header-static-tools .dropdown-menu .dropdown-item{
    color:#000 !important;
  }
  .luxury-header .header-static-tools .dropdown-menu .dropdown-item:hover,
  .luxury-header .header-static-tools .dropdown-menu .dropdown-item:focus,
  .luxury-header .header-static-tools .dropdown-menu .dropdown-item:active{
    color:#000 !important;
    background-color:#f7f7f7 !important;
  }
}

/* Prevent badge clipping */
.luxury-header,
.luxury-shell,
.header-row,
.header-right{
  overflow: visible !important;
}
.top-header,
.main-nav{
  transition: 
    padding 0.35s cubic-bezier(.4,0,.2,1),
    max-height 0.35s cubic-bezier(.4,0,.2,1),
    opacity 0.25s ease,
    letter-spacing 0.3s ease;
  will-change: padding, max-height;
}

.top-header{
  max-height: 120px;
  overflow: hidden;
}
.luxury-header.scrolled .top-header{
  max-height: 0 !important;
  padding: 0 !important;
  opacity: 0;
}

/* ✅ ON SCROLL: NAVBAR HEIGHT INCREASE (more premium) */
.luxury-header.scrolled .main-nav{
  padding: 20px 0 22px !important;   /* ✅ increased height */
  gap: 30px !important;              /* keep luxury spacing */
  font-size: 12px !important;        /* keep same size */
  letter-spacing: 1.5px !important;  /* keep same */
}

/* Optional: shadow only */
/* .luxury-header.scrolled{
  box-shadow: 0 4px 14px rgba(0,0,0,0.06);
} */
/* ==============================
   FIX: MODAL ABOVE FIXED HEADER
================================= */
#navSearchModal{
  z-index: 20000 !important;
}
.modal-backdrop{
  z-index: 19990 !important;
}

/* Make sure search icon stays clickable */
#navSearchTrigger{
  position: relative;
  z-index: 10001;
  pointer-events: auto;
}
/* Smooth transition */
.luxury-header,
.header-logo,
.scroll-logo {
  transition: all 0.35s ease;
}

/* Base state */
.scroll-logo {
  position: absolute;
  left: 24px;
  top: 50%;
  opacity: 0;
  visibility: hidden;
  transform: translateY(-50%);
  z-index: 10020;
  
  /* FAST hide */
  transition: opacity 0.05s ease, 
              visibility 0.05s ease,
              transform 0.05s ease;
}

/* When scrolled (slow smooth show) */
.luxury-header.scrolled .scroll-logo {
  opacity: 1;
  visibility: visible;
  transform: translateY(-50%);

  /* SLOW show */
  transition: opacity 0.35s ease, 
              transform 0.35s ease;
}

/* Hide Center Logo when Scrolled — display:none avoids broken-img ghost icons */
.luxury-header.scrolled .header-logo {
  display: none !important;
}

/* Optional shrink header */
.luxury-header.scrolled {
  padding: 8px 0;
}
/* Optional nav spacing */
.luxury-header.scrolled .main-nav {
  margin-top: 0;
}

.luxury-header.hero-passed{
  background: #ffffff !important;
  background-color: #ffffff !important;
  background-image: none !important;
  opacity: 1 !important;
  backdrop-filter: none !important;
  -webkit-backdrop-filter: none !important;
  box-shadow: 0 1px 0 rgba(0,0,0,0.06);
}

/* Full-width pure white bar after scrolling past the main banner */
.luxury-header.hero-passed::before{
  content: "";
  position: absolute;
  top: 0;
  left: 50%;
  transform: translateX(-50%);
  width: 100vw;
  height: 100%;
  background: #ffffff !important;
  z-index: 0;
  pointer-events: none;
}
.luxury-header.hero-passed > *{
  position: relative;
  z-index: 1;
}

.luxury-header.hero-passed .header-logo-img,
.luxury-header.hero-passed .scroll-logo img{
  filter: brightness(0) saturate(100%);
}

.luxury-header.hero-passed .nav-divider{
  background: #000000 !important;
}

@media (min-width: 992px){
  .luxury-header.hero-passed,
  .luxury-header.hero-passed:hover{
    background: #ffffff !important;
    background-color:#ffffff !important;
  }
  .luxury-header.hero-passed .luxury-shell,
  .luxury-header.hero-passed .header-row,
  .luxury-header.hero-passed .top-header,
  .luxury-header.hero-passed .main-nav{
    background: transparent !important;
  }

  .luxury-header.hero-passed .header-left > a,
  .luxury-header.hero-passed .header-left > a:hover,
  .luxury-header.hero-passed .header-left > a:focus,
  .luxury-header.hero-passed .header-left > a:active,
  .luxury-header.hero-passed .header-left > a:visited,
  .luxury-header.hero-passed .header-right > a,
  .luxury-header.hero-passed .header-right > a:hover,
  .luxury-header.hero-passed .header-right > a:focus,
  .luxury-header.hero-passed .header-right > a:active,
  .luxury-header.hero-passed .header-right > a:visited,
  .luxury-header.hero-passed .main-nav > a,
  .luxury-header.hero-passed .main-nav > a:hover,
  .luxury-header.hero-passed .main-nav > a:focus,
  .luxury-header.hero-passed .main-nav > a:active,
  .luxury-header.hero-passed .main-nav > a:visited,
  .luxury-header.hero-passed .main-nav > .dropdown > .dropdown-toggle,
  .luxury-header.hero-passed .main-nav > .dropdown > .dropdown-toggle:hover,
  .luxury-header.hero-passed .main-nav > .dropdown > .dropdown-toggle:focus,
  .luxury-header.hero-passed .main-nav > .dropdown > .dropdown-toggle:active,
  .luxury-header.hero-passed .main-nav > .dropdown > .dropdown-toggle:visited,
  .luxury-header.hero-passed .header-static-tools > a,
  .luxury-header.hero-passed .header-static-tools > a:hover,
  .luxury-header.hero-passed .header-static-tools > a:focus,
  .luxury-header.hero-passed .header-static-tools > a:active,
  .luxury-header.hero-passed .header-static-tools > a:visited,
  .luxury-header.hero-passed .header-static-tools #cartHeader a,
  .luxury-header.hero-passed .header-static-tools #cartHeader a:hover,
  .luxury-header.hero-passed .header-static-tools #cartHeader a:focus,
  .luxury-header.hero-passed .header-static-tools #cartHeader a:active,
  .luxury-header.hero-passed .header-static-tools #cartHeader a:visited,
  .luxury-header.hero-passed .header-static-tools > .dropdown > a,
  .luxury-header.hero-passed .header-static-tools > .dropdown > a:hover,
  .luxury-header.hero-passed .header-static-tools > .dropdown > a:focus,
  .luxury-header.hero-passed .header-static-tools > .dropdown > a:active,
  .luxury-header.hero-passed .header-static-tools > .dropdown > a:visited,
  .luxury-header.hero-passed .header-static-tools .hj-region,
  .luxury-header.hero-passed .header-static-tools .hj-region__trigger,
  .luxury-header.hero-passed .hj-gold-menu__btn{
    color:#000000 !important;
  }

  .luxury-header.hero-passed .header-left > a i,
  .luxury-header.hero-passed .header-right > a i,
  .luxury-header.hero-passed .main-nav > a i,
  .luxury-header.hero-passed .main-nav > .dropdown > .dropdown-toggle i,
  .luxury-header.hero-passed .header-static-tools > a i,
  .luxury-header.hero-passed .header-static-tools > .dropdown > a i,
  .luxury-header.hero-passed .header-static-tools #cartHeader a i{
    color:#000000 !important;
  }
}
/* =========================
   FIX NAV OVERFLOW (IMPORTANT)
   dropdown was getting clipped
========================= */
@media (min-width: 992px){
  .main-nav{
    overflow: visible !important;
  }

  header .hj-mega .dropdown-menu.mega-menu,
  body > .dropdown-menu.mega-menu.hj-jewellery-mega-panel{
    position: fixed !important;
    top: var(--megaTop, 72px) !important;
    left: 0 !important;
    right: 0 !important;
    bottom: auto !important;
    width: 100vw !important;
    max-width: 100vw !important;
    margin: 0 !important;
    margin-top: 0 !important;
    padding: 0 !important;
    transform: none !important;
    translate: none !important;
    inset: var(--megaTop, 72px) 0 auto 0 !important;
    z-index: 10050 !important;
    border: 0 !important;
    border-top: 0 !important;
    border-radius: 0 !important;
    background: #ffffff !important;
    background-color: #ffffff !important;
    background-image: none !important;
    opacity: 1 !important;
    box-shadow: none !important;
    overflow: visible !important;
    pointer-events: auto !important;
  }
  /* Invisible bridge so cursor can move from JEWELLERY into the panel without closing */
  header .hj-mega .dropdown-menu.mega-menu::before,
  body > .dropdown-menu.mega-menu.hj-jewellery-mega-panel::before{
    content: "";
    position: absolute;
    left: 0;
    right: 0;
    top: -28px;
    height: 28px;
    background: transparent;
  }
  .main-nav .hj-mega{
    position: relative;
  }
  .main-nav .hj-mega::after{
    content: "";
    position: absolute;
    left: -12px;
    right: -12px;
    top: 100%;
    height: 28px;
    background: transparent;
  }
}

/* Never open the jewellery mega upward */
.dropdown-menu.mega-menu.hj-jewellery-mega-panel.show,
body > .dropdown-menu.mega-menu.hj-jewellery-mega-panel.show{
  top: var(--megaTop, var(--hj-index-h, 72px)) !important;
  bottom: auto !important;
  transform: none !important;
  translate: none !important;
}

/* =========================
   JEWELLERY MEGA MENU
========================= */
@font-face {
  font-family: "Chiffon Trial";
  src: url("{{ asset('assets/f_assets/css/fonts/chiffon-trial-regular.ttf') }}") format("truetype");
  font-weight: 400;
  font-style: normal;
  font-display: swap;
}

/* ✅ IMPORTANT: dropdown should not clip gallery images */
.dropdown-menu.mega-menu{
  overflow: visible !important;
  background: #fff !important;
}

/* Isolate mega-menu from .main-nav white-space / color / flex inheritance */
.dropdown-menu.mega-menu.hj-jewellery-mega-panel,
.dropdown-menu.mega-menu.hj-jewellery-mega-panel *{
  white-space: normal;
}
.dropdown-menu.mega-menu.hj-jewellery-mega-panel a{
  color: #222 !important;
  opacity: 1 !important;
  flex: initial !important;
  text-decoration: none;
}
.dropdown-menu.mega-menu.hj-jewellery-mega-panel .hanif-mega-card-btn{
  color: #8b6f3a !important;
}

/* Desktop hover: open Jewellery mega without click */
@media (hover: hover) and (min-width: 992px){
  .main-nav .hj-mega:hover > .dropdown-menu.mega-menu,
  .main-nav .hj-mega:focus-within > .dropdown-menu.mega-menu,
  .main-nav .hj-mega.show > .dropdown-menu.mega-menu,
  body > .dropdown-menu.mega-menu.hj-jewellery-mega-panel.show{
    display: block !important;
  }
}

/* When jewellery mega is open: FULL-WIDTH pure white header (edge to edge) */
@media (min-width: 992px){
  .luxury-header:has(.hj-mega:hover),
  .luxury-header:has(.hj-mega:focus-within),
  .luxury-header:has(.hj-mega .dropdown-menu.show),
  .luxury-header:has(.hj-mega.show),
  .luxury-header.hj-mega-open,
  .luxury-header.hj-mega-open:hover{
    background: #ffffff !important;
    background-color: #ffffff !important;
    background-image: none !important;
    opacity: 1 !important;
    backdrop-filter: none !important;
    -webkit-backdrop-filter: none !important;
    box-shadow: none !important;
  }
  /* Full-bleed pure white bar behind header content (100vw) */
  .luxury-header:has(.hj-mega:hover)::before,
  .luxury-header:has(.hj-mega:focus-within)::before,
  .luxury-header:has(.hj-mega .dropdown-menu.show)::before,
  .luxury-header:has(.hj-mega.show)::before,
  .luxury-header.hj-mega-open::before{
    content: "";
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 100vw;
    height: 100%;
    background: #ffffff !important;
    background-color: #ffffff !important;
    z-index: 0;
    pointer-events: none;
  }
  .luxury-header:has(.hj-mega:hover) > *,
  .luxury-header:has(.hj-mega:focus-within) > *,
  .luxury-header:has(.hj-mega .dropdown-menu.show) > *,
  .luxury-header:has(.hj-mega.show) > *,
  .luxury-header.hj-mega-open > *{
    position: relative;
    z-index: 1;
  }
  .luxury-header:has(.hj-mega:hover) .luxury-shell,
  .luxury-header:has(.hj-mega:hover) .header-row,
  .luxury-header:has(.hj-mega:hover) .top-header,
  .luxury-header:has(.hj-mega:hover) .main-nav,
  .luxury-header:has(.hj-mega:focus-within) .luxury-shell,
  .luxury-header:has(.hj-mega:focus-within) .header-row,
  .luxury-header:has(.hj-mega:focus-within) .top-header,
  .luxury-header:has(.hj-mega:focus-within) .main-nav,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .luxury-shell,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .header-row,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .top-header,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .main-nav,
  .luxury-header:has(.hj-mega.show) .luxury-shell,
  .luxury-header:has(.hj-mega.show) .header-row,
  .luxury-header:has(.hj-mega.show) .top-header,
  .luxury-header:has(.hj-mega.show) .main-nav,
  .luxury-header.hj-mega-open .luxury-shell,
  .luxury-header.hj-mega-open .header-row,
  .luxury-header.hj-mega-open .top-header,
  .luxury-header.hj-mega-open .main-nav,
  .luxury-header.hj-mega-open:hover .luxury-shell,
  .luxury-header.hj-mega-open:hover .header-row,
  .luxury-header.hj-mega-open:hover .top-header,
  .luxury-header.hj-mega-open:hover .main-nav{
    background: transparent !important;
    background-color: transparent !important;
  }
  .luxury-header:has(.hj-mega:hover) .header-logo-img,
  .luxury-header:has(.hj-mega:focus-within) .header-logo-img,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .header-logo-img,
  .luxury-header:has(.hj-mega.show) .header-logo-img,
  .luxury-header.hj-mega-open .header-logo-img,
  .luxury-header:has(.hj-mega:hover) .scroll-logo img,
  .luxury-header:has(.hj-mega:focus-within) .scroll-logo img,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .scroll-logo img,
  .luxury-header:has(.hj-mega.show) .scroll-logo img,
  .luxury-header.hj-mega-open .scroll-logo img{
    filter: brightness(0) saturate(100%);
  }
  .luxury-header:has(.hj-mega:hover) .main-nav > a,
  .luxury-header:has(.hj-mega:hover) .main-nav > .dropdown > .dropdown-toggle,
  .luxury-header:has(.hj-mega:focus-within) .main-nav > a,
  .luxury-header:has(.hj-mega:focus-within) .main-nav > .dropdown > .dropdown-toggle,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .main-nav > a,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .main-nav > .dropdown > .dropdown-toggle,
  .luxury-header:has(.hj-mega.show) .main-nav > a,
  .luxury-header:has(.hj-mega.show) .main-nav > .dropdown > .dropdown-toggle,
  .luxury-header.hj-mega-open .main-nav > a,
  .luxury-header.hj-mega-open .main-nav > .dropdown > .dropdown-toggle,
  .luxury-header:has(.hj-mega:hover) .header-left > a,
  .luxury-header:has(.hj-mega:focus-within) .header-left > a,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .header-left > a,
  .luxury-header:has(.hj-mega.show) .header-left > a,
  .luxury-header.hj-mega-open .header-left > a,
  .luxury-header:has(.hj-mega:hover) .header-static-tools .hj-region,
  .luxury-header:has(.hj-mega:hover) .header-static-tools .hj-region__trigger,
  .luxury-header:has(.hj-mega:focus-within) .header-static-tools .hj-region,
  .luxury-header:has(.hj-mega:focus-within) .header-static-tools .hj-region__trigger,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .header-static-tools .hj-region,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .header-static-tools .hj-region__trigger,
  .luxury-header:has(.hj-mega.show) .header-static-tools .hj-region,
  .luxury-header:has(.hj-mega.show) .header-static-tools .hj-region__trigger,
  .luxury-header.hj-mega-open .header-static-tools .hj-region,
  .luxury-header.hj-mega-open .header-static-tools .hj-region__trigger,
  .luxury-header:has(.hj-mega:hover) .hj-gold-menu__btn,
  .luxury-header:has(.hj-mega:focus-within) .hj-gold-menu__btn,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .hj-gold-menu__btn,
  .luxury-header:has(.hj-mega.show) .hj-gold-menu__btn,
  .luxury-header.hj-mega-open .hj-gold-menu__btn,
  .luxury-header:has(.hj-mega:hover) .header-static-tools > a,
  .luxury-header:has(.hj-mega:focus-within) .header-static-tools > a,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .header-static-tools > a,
  .luxury-header:has(.hj-mega.show) .header-static-tools > a,
  .luxury-header.hj-mega-open .header-static-tools > a,
  .luxury-header:has(.hj-mega:hover) .header-static-tools > a i,
  .luxury-header:has(.hj-mega:focus-within) .header-static-tools > a i,
  .luxury-header.hj-mega-open .header-static-tools > a i,
  .luxury-header:has(.hj-mega:hover) #navSearchTrigger,
  .luxury-header:has(.hj-mega:hover) #navSearchTrigger i,
  .luxury-header.hj-mega-open #navSearchTrigger,
  .luxury-header.hj-mega-open #navSearchTrigger i{
    color: #111 !important;
  }
  .luxury-header:has(.hj-mega:hover) .nav-divider,
  .luxury-header:has(.hj-mega:focus-within) .nav-divider,
  .luxury-header:has(.hj-mega .dropdown-menu.show) .nav-divider,
  .luxury-header:has(.hj-mega.show) .nav-divider,
  .luxury-header.hj-mega-open .nav-divider{
    background: #111 !important;
  }
}

/* ===============================
   JEWELLERY MEGA — Solitaire layout
   HOUSE COLLECTIONS | BRIDAL | LIFESTYLE | promo
================================= */
.mega-menu .mega-heading{
  font-family: WilliamsCaslonText, "Times New Roman", Times, serif;
  letter-spacing: .14em;
  text-transform: uppercase;
  font-size: 12px;
  color: #222;
  display: inline-block;
  position: relative;
  padding-bottom: 12px;
  margin-bottom: 16px;
}
.mega-menu .mega-heading::after{
  content:"";
  position:absolute;
  left:0;
  bottom:0;
  width: 110px;
  height: 1px;
  background: #c7a76a;
  opacity: .9;
}
.mega-menu .mega-links{
  margin-top: 0 !important;
  display:flex;
  flex-direction:column;
  gap: 14px;
  padding: 0 !important;
  min-height: auto !important;
  margin-bottom: 0 !important;
  border: 0 !important;
}
.mega-menu .mega-link{
  font-family: WilliamsCaslonText, "Times New Roman", Times, serif;
  letter-spacing: .06em;
  text-transform: uppercase;
  font-size: 14px;
  color: #222 !important;
  text-decoration: none;
  display:block;
  padding: 6px 0;
  opacity: 1 !important;
  flex: initial !important;
  white-space: normal;
}
.mega-menu .mega-link:hover{
  opacity: .75 !important;
}
.mega-inner-wrap{
  padding-right: 10px;
}
.hj-mega-house{
  font-family: WilliamsCaslonText, "Times New Roman", Times, serif;
  letter-spacing: .10em;
  font-size: 12px;
  text-transform: uppercase;
  text-align: center;
  color: #111 !important;
}
.hanif-mega-card{
  text-align: center;
  width: 100%;
}
.hanif-mega-card-img-wrap{
  display: block;
  width: 100%;
  max-width: 420px;
  margin: 0 auto;
  padding: 10px;
  border: 1px solid #e6e1d8;
  background: #ffffff;
}
.hanif-mega-card-img{
  display: block !important;
  width: 100% !important;
  height: 260px !important;
  object-fit: cover !important;
  visibility: visible !important;
  opacity: 1 !important;
}
.hanif-mega-card-btn{
  display: inline-block;
  margin-top: 18px;
  padding: 14px 28px;
  border: 1px solid #b79b62;
  color: #8b6f3a !important;
  font-size: 12px;
  letter-spacing: 1px;
  text-transform: uppercase;
  text-decoration: none;
  min-width: 280px;
  transition: all 0.3s ease;
}
.hanif-mega-card-btn:hover{
  background: #b79b62;
  color: #ffffff !important;
}
.break-line{
  display: inline;
}
@media (min-width: 992px) and (max-width: 1500px){
  .break-line{
    display: block;
  }
}
 

  </style>
</head>

<body data-currency="pkr"@if($cwvLite) data-cwv-lite="1"@endif>
    {{-- LCP hero before header HTML so the image is discovered early --}}
    @yield('lcp_hero')

    @unless($cwvLite)
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js" defer></script>
    @endunless

    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KSC9KD3H"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
    @unless($cwvLite)
    @include('public.partials.page-loader')
    @endunless
    
@if($isMobileUi)
    {{-- Mobile only: do not ship desktop header DOM/images --}}
    @include('public.partials.mobile-header')
    <style>
      header.mobile-header-main,
      header.mobile-header-main:hover {
        position: fixed !important;
        top: 0;
        left: 0;
        right: 0;
        z-index: 10050;
        background: transparent !important;
        box-shadow: none !important;
      }

      header.mobile-header-main > .mobile-header-main,
      header.mobile-header-main:hover > .mobile-header-main {
        background: transparent !important;
      }

      header.mobile-header-main .mobile-logo {
        filter: brightness(0) invert(1);
      }

      header.mobile-header-main .mobile-nav-icon {
        color: #ffffff !important;
        background: transparent !important;
      }

      header.mobile-header-main .mobile-nav-icons .hj-region,
      header.mobile-header-main .mobile-nav-icons .hj-region__trigger,
      header.mobile-header-main .mobile-nav-icons .hj-region__globe,
      header.mobile-header-main .mobile-nav-icons .hj-region__chevron {
        color: #ffffff !important;
        stroke: #ffffff;
      }

      header.mobile-header-main .hj-gold-menu__btn {
        color: #ffffff !important;
      }

      header.mobile-header-main .mobile-menu-toggle:hover,
      header.mobile-header-main .mobile-nav-icon:hover {
        background: transparent !important;
      }

      header.mobile-header-main .mobile-menu-toggle .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%28255, 255, 255, 0.95%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
      }

      header.mobile-header-main.hero-passed,
      header.mobile-header-main.hero-passed:hover {
        background: #ffffff !important;
      }

      header.mobile-header-main.hero-passed .mobile-logo {
        filter: brightness(0) saturate(100%);
      }

      header.mobile-header-main.hero-passed .mobile-nav-icon {
        color: #000000 !important;
      }

      header.mobile-header-main.hero-passed .mobile-nav-icons .hj-region,
      header.mobile-header-main.hero-passed .mobile-nav-icons .hj-region__trigger {
        color: #000000 !important;
      }

      header.mobile-header-main.hero-passed .hj-gold-menu__btn {
        color: #000000 !important;
      }

      header.mobile-header-main.hero-passed .mobile-menu-toggle .navbar-toggler-icon {
        background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 30 30'%3e%3cpath stroke='rgba%280, 0, 0, 0.95%29' stroke-linecap='round' stroke-miterlimit='10' stroke-width='2' d='M4 7h22M4 15h22M4 23h22'/%3e%3c/svg%3e") !important;
      }
    </style>
@else
    {{-- Desktop only: do not ship mobile header / offcanvas DOM --}}
<header class="luxury-header scrolled">
  <div class="luxury-shell">

  <a href="/" class="scroll-logo" aria-label="Hanif Jewellers Home">
  <img
    src="{{ asset('assets/f_assets/image/logo.png') }}"
    alt="Hanif Jewellers"
    width="120"
    height="40"
    decoding="async"
    onerror="this.remove()"
   style="width:auto; height:40px; object-fit:contain;"
  >
</a>
    <!-- ✅ ROW 1: top line -->
<div class="header-row top-header">
      <div class="header-left">
        <!-- <a href="#">United States</a> -->
        <a href="{{ url('/pages/contact-us')}}">{{ __('site.contact_us') }}</a>
        <!-- <a href="#">Services</a> -->
      </div>

      <a href="/" class="header-logo" aria-label="Hanif Jewellers Home">
        <img
          src="{{ asset('assets/f_assets/image/logo.png') }}"
          alt="Hanif Jewellers"
          class="header-logo-img"
          width="200"
          height="60"
          loading="eager"
          onerror="this.remove()"
        >
      </a>

    </div><!-- ✅ CLOSE header-row -->

    <!-- ✅ ROW 2: nav -->
    <nav class="main-nav" aria-label="Main navigation">
                            <a href="{{ url('/highend-jewellery') }}">{{ __('site.high_end') }}</a>

    <div class="dropdown hj-mega position-static">
  <a class="dropdown-toggle" href="#" id="JEWELLERYDropdown"
     role="button" data-bs-toggle="dropdown" aria-expanded="false">
    {{ __('site.jewellery') }}
  </a>

  <div class="dropdown-menu mega-menu hj-jewellery-mega-panel p-0 border-0 rounded-0"
       data-bs-popper="static"
       aria-labelledby="JEWELLERYDropdown">
    @include('public.partials.jewellery-mega-menu')
  </div>
</div>
{{-- Desktop: hover opens Jewellery mega (script below). Mobile keeps click. --}}
      <a href="{{ url('solitaire') }}">{{ __('site.solitaire') }}</a>
      <a href="{{ url('/collections/online-shopping-store') }}">{{ __('site.online_store') }}</a>
      @if(($siteMarket ?? \App\Models\Products::currentMarket()) !== 'uae')
      <a href="{{ url('watches') }}">Watches</a>
      @endif
      <span class="nav-divider" aria-hidden="true"></span>
<a href="#"
   id="navSearchTrigger"
   aria-label="{{ __('site.search') }}"
   class="d-inline-flex align-items-center">
   <i class="fa-solid fa-magnifying-glass"></i>
</a>
 </nav>

  <div class="header-static-tools">
    @include('public.partials.gold-prices-menu')
    @include('public.partials.language-switch')
    {{-- CART SECTION --}}
    <!-- <span id="cartHeader" class="d-inline-flex align-items-center">
      @include('public.partials.cart-header')
    </span> -->

  </div>

  </div>
</header>
<div class="header-spacer"></div>
@endif

    <style>
        .nav-search-wrapper {
            max-width: 1200px;
            margin: 0 auto;
        }
        #navSearchModal .modal-content {
            background: #fff !important;
            color: #111;
            opacity: 1 !important;
            border-radius: 6px;
            box-shadow: 0 18px 60px rgba(0,0,0,0.24) !important;
        }
        #navSearchModal .modal-body {
            background: #fff;
            padding: 22px 18px 24px;
        }
        #navSearchModal .btn-close {
            opacity: 1;
        }
        .nav-search-brand {
            display: flex;
            justify-content: center;
            align-items: center;
            margin-bottom: 18px;
        }
        .nav-search-brand img {
            max-height: 44px;
            width: auto;
        }
        .nav-search-form {
            display: flex;
            gap: 12px;
            align-items: center;
            margin-bottom: 14px;
        }
        .nav-search-input {
            flex: 1;
            border: none;
            border-bottom: 1px solid #cfcfcf;
            border-radius: 0;
            box-shadow: none;
            padding: 10px 0;
            font-size: 15px;
        }
        .nav-search-input:focus {
            outline: none;
            box-shadow: none;
            border-bottom-color: #000;
        }
        .nav-search-btn {
            background: #111;
            color: #fff;
            border: none;
            padding: 12px 18px;
            font-weight: 700;
            letter-spacing: 0.5px;
        }
        .nav-search-btn:focus {
            outline: none;
            box-shadow: none;
        }
        .nav-search-results {
            background: #fff;
            border: 1px solid #eee;
            border-radius: 6px;
            padding: 16px;
            max-height: 520px;
            overflow-y: auto;
            max-width: 1080px;
            margin: 0 auto;
        }
        .nav-search-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 12px;
            font-weight: 800;
            font-size: 16px;
            letter-spacing: 0.5px;
            text-transform: uppercase;
        }
        .nav-search-count {
            color: #000;
            font-weight: 700;
            font-size: 14px;
            letter-spacing: 0.3px;
        }
        .nav-search-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(160px, 1fr));
            gap: 14px;
        }
        .nav-search-card {
            background: #fff;
            border: 1px solid #f2f2f2;
            border-radius: 6px;
            padding: 10px;
            text-decoration: none;
            color: #111;
            transition: transform 0.15s ease, box-shadow 0.15s ease;
        }
        .nav-search-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 16px rgba(0,0,0,0.08);
        }
        .nav-search-card img {
            width: 100%;
            aspect-ratio: 1 / 1;
            object-fit: contain;
            object-position: center;
            border-radius: 4px;
            margin-bottom: 8px;
            background: #fff;
        }
        .nav-search-card .title {
            font-size: 14px;
            font-weight: 700;
            line-height: 1.3;
            margin-bottom: 4px;
            text-transform: uppercase;
        }
        .nav-search-card .subtitle {
            font-size: 12px;
            color: #555;
            line-height: 1.4;
        }
        .nav-search-empty {
            color: #888;
            font-size: 14px;
            text-align: center;
        }
        
    </style>

    <!-- Navbar Search Modal -->
    <div class="modal fade" id="navSearchModal" tabindex="-1" aria-labelledby="navSearchLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-sm">
                <div class="modal-header border-0 pb-0">
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="nav-search-wrapper">
                        <div class="nav-search-brand">
                            <img src="{{ asset('assets/f_assets/image/HanifLogoBlack.png') }}" alt="Hanif Jewellers" width="160" height="44" decoding="async" onerror="this.remove()">
                        </div>
                        <form id="navSearchForm" class="nav-search-form">
                            <input type="text" class="form-control nav-search-input" id="navSearchInput" placeholder="{{ __('site.search_placeholder') }}" autocomplete="off">
                            <button type="submit" class="nav-search-btn">SEARCH</button>
                        </form>
                        <div class="nav-search-results">
                            <div class="nav-search-header">
                                <span id="navSearchCount" class="nav-search-count"></span>
                            </div>
                            <div id="navSearchResults" class="nav-search-grid"></div>
                            <div id="navSearchEmpty" class="nav-search-empty"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @yield('content')

@include('public.layouts.footer_home_page')
@if($cwvLite)
<script>
(function () {
  var BOOTSTRAP_SRC = 'https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js';
  var loading = false;
  var cbs = [];

  window.__hjLoadBootstrap = function (cb) {
    if (typeof cb === 'function') cbs.push(cb);
    if (window.bootstrap) {
      flush();
      return;
    }
    if (loading) return;
    loading = true;
    var s = document.createElement('script');
    s.src = BOOTSTRAP_SRC;
    s.async = true;
    s.onload = flush;
    s.onerror = flush;
    document.head.appendChild(s);
  };

  function flush() {
    var queue = cbs.splice(0, cbs.length);
    for (var i = 0; i < queue.length; i++) {
      try { queue[i](); } catch (e) {}
    }
    document.dispatchEvent(new Event('hj:bootstrap'));
  }

  function arm() { window.__hjLoadBootstrap(); }

  ['pointerdown', 'touchstart', 'keydown'].forEach(function (ev) {
    window.addEventListener(ev, arm, { once: true, passive: true });
  });
  window.addEventListener('load', function () {
    setTimeout(arm, 5500);
  });

  // Bootstrap data-api is unavailable until the bundle loads — bridge first tap.
  document.addEventListener('click', function (e) {
    if (window.bootstrap) return;
    var t = e.target && e.target.closest ? e.target.closest('[data-bs-toggle]') : null;
    if (!t) return;
    e.preventDefault();
    e.stopPropagation();
    var toggle = t.getAttribute('data-bs-toggle');
    var targetSel = t.getAttribute('data-bs-target') || t.getAttribute('href');
    window.__hjLoadBootstrap(function () {
      if (!window.bootstrap || !targetSel) return;
      var el = document.querySelector(targetSel);
      if (!el) return;
      if (toggle === 'offcanvas') bootstrap.Offcanvas.getOrCreateInstance(el).show();
      else if (toggle === 'modal') bootstrap.Modal.getOrCreateInstance(el).show();
      else if (toggle === 'collapse') bootstrap.Collapse.getOrCreateInstance(el).toggle();
    });
  }, true);
})();
</script>
@else
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
@endif
@include('public.partials.nav-search-script', ['navSearchMode' => 'api', 'cwvLite' => $cwvLite])
<script>
document.addEventListener("DOMContentLoaded", function () {
  function runHeaderUi() {
  const header = document.querySelector(".luxury-header");
  const mobileHeader = document.querySelector("header.mobile-header-main");
  const spacer = document.querySelector(".header-spacer");

  // After the main video/hero banner: solid full-width white header
  (function initHeroPassedHeader() {
    function isVisible(el) {
      if (!el) return false;
      var style = window.getComputedStyle(el);
      if (style.display === "none" || style.visibility === "hidden") return false;
      return el.getClientRects().length > 0;
    }

    function activeHero() {
      var heroes = Array.prototype.slice.call(document.querySelectorAll("[data-header-hero]"));
      if (!heroes.length) {
        heroes = Array.prototype.slice.call(document.querySelectorAll(
          ".gehnawa-banner, .gehnawa-mobile-banner, .home-hero-scroll, .custom-banner, .watches-video-hero, .heroFullWidth, .cleopatra-intro, .hasht-intro"
        ));
      }
      // Prefer the visible hero for current breakpoint
      var visible = heroes.filter(isVisible);
      if (visible.length) return visible[0];

      // Fallback: first visible section that wraps a banner video
      var videos = document.querySelectorAll("section video.fullBannerMedia, section video.heroMedia, section video.cleopatra-intro-media, section video.hasht-intro-media, section > video");
      for (var i = 0; i < videos.length; i++) {
        var wrap = videos[i].closest("section") || videos[i].parentElement;
        if (isVisible(wrap)) return wrap;
      }
      return null;
    }

    function syncHeroPassed() {
      var hero = activeHero();
      var desktop = header;
      var mobile = mobileHeader;
      var active = window.innerWidth < 992 ? mobile : desktop;
      if (!active) return;

      var passed = false;
      if (hero) {
        var headerH = active.offsetHeight || 0;
        passed = hero.getBoundingClientRect().bottom <= headerH + 2;
      } else {
        // No hero marker: keep transparent at top, solid after a short scroll
        passed = window.scrollY > 24;
      }

      if (desktop) desktop.classList.toggle("hero-passed", passed && window.innerWidth >= 992);
      if (mobile) mobile.classList.toggle("hero-passed", passed && window.innerWidth < 992);

      if (desktop && window.innerWidth >= 992) {
        document.documentElement.style.setProperty(
          "--megaTop",
          Math.ceil(desktop.getBoundingClientRect().height) + "px"
        );
      }
    }

    syncHeroPassed();
    window.addEventListener("scroll", syncHeroPassed, { passive: true });
    window.addEventListener("resize", syncHeroPassed);
    window.addEventListener("load", syncHeroPassed);
    document.querySelectorAll("[data-header-hero] video, .gehnawa-banner video, .gehnawa-mobile-banner video").forEach(function (video) {
      video.addEventListener("loadedmetadata", syncHeroPassed);
      video.addEventListener("loadeddata", syncHeroPassed);
    });
  })();

  if (header) {
    // Jewellery mega: open on hover and STAY open so links are clickable
    document.querySelectorAll(".hj-mega").forEach(function (mega) {
      var toggle = mega.querySelector(".dropdown-toggle");
      var menu = mega.querySelector(".dropdown-menu");
      var closeTimer = null;
      var canHover = window.matchMedia("(hover: hover) and (min-width: 992px)").matches;

      function syncMegaTop() {
        var top = Math.ceil(header.getBoundingClientRect().height);
        document.documentElement.style.setProperty("--megaTop", top + "px");
        if (menu) {
          menu.style.setProperty("top", top + "px", "important");
          menu.style.setProperty("inset", top + "px 0 auto 0", "important");
        }
      }

      function isOverMegaUi(target) {
        if (!target || !target.closest) return false;
        return !!(target.closest(".hj-mega") || target.closest(".hj-jewellery-mega-panel"));
      }

      function openMega() {
        clearTimeout(closeTimer);
        syncMegaTop();
        mega.classList.add("show");
        if (menu) {
          // Keep menu under body so it sits above page content and stays hoverable
          if (menu.parentElement !== document.body) {
            document.body.appendChild(menu);
          }
          menu.classList.add("show");
          menu.setAttribute("data-hj-mega-open", "1");
        }
        if (toggle) toggle.setAttribute("aria-expanded", "true");
        header.classList.add("hj-mega-open");
        requestAnimationFrame(syncMegaTop);
      }

      function closeMega() {
        clearTimeout(closeTimer);
        mega.classList.remove("show");
        if (menu) {
          menu.classList.remove("show");
          menu.removeAttribute("data-hj-mega-open");
          // Return menu to mega so markup stays clean
          if (menu.parentElement === document.body) {
            mega.appendChild(menu);
          }
        }
        if (toggle) toggle.setAttribute("aria-expanded", "false");
        header.classList.remove("hj-mega-open");
      }

      function scheduleClose(related) {
        clearTimeout(closeTimer);
        if (isOverMegaUi(related)) return;
        closeTimer = setTimeout(function () {
          // Still hovering toggle or panel? keep open for easy clicks
          if (mega.matches(":hover")) return;
          if (menu && menu.matches(":hover")) return;
          if (menu && menu.querySelector(":hover")) return;
          closeMega();
        }, 380);
      }

      if (canHover) {
        if (toggle) toggle.removeAttribute("data-bs-toggle");

        mega.addEventListener("mouseenter", openMega);
        mega.addEventListener("mouseleave", function (e) {
          scheduleClose(e.relatedTarget);
        });

        if (menu) {
          menu.addEventListener("mouseenter", function () {
            clearTimeout(closeTimer);
            openMega();
          });
          menu.addEventListener("mouseleave", function (e) {
            scheduleClose(e.relatedTarget);
          });
          // Allow normal link clicks to navigate
          menu.addEventListener("click", function (e) {
            var link = e.target && e.target.closest ? e.target.closest("a.mega-link, a.hanif-mega-card-btn, a.hanif-mega-card-img-wrap, a.hj-mega-house") : null;
            if (link && link.getAttribute("href") && link.getAttribute("href") !== "#") {
              // Keep panel open until navigation starts; don't preventDefault
              clearTimeout(closeTimer);
            }
          });
        }

        if (toggle) {
          toggle.addEventListener("click", function (e) {
            e.preventDefault();
            openMega();
          });
        }

        // Close only when pointer leaves both header mega and the panel
        document.addEventListener("mousemove", function (e) {
          if (!menu || !menu.classList.contains("show")) return;
          if (isOverMegaUi(e.target) || header.contains(e.target) && e.target.closest(".hj-mega")) {
            clearTimeout(closeTimer);
          }
        }, { passive: true });
      } else {
        mega.addEventListener("show.bs.dropdown", function () {
          header.classList.add("hj-mega-open");
        });
        mega.addEventListener("hide.bs.dropdown", function () {
          header.classList.remove("hj-mega-open");
        });
      }
    });
  }

  if (!header || !spacer) return;

  function setSpacerHeight() {
    spacer.style.height = header.offsetHeight + "px";
  }

  // initial spacer
  setSpacerHeight();

  // update spacer on resize
  window.addEventListener("resize", () => {
    setSpacerHeight();
  });
  }

  @if($cwvLite)
  if ('requestIdleCallback' in window) {
    requestIdleCallback(runHeaderUi, { timeout: 2500 });
  } else {
    setTimeout(runHeaderUi, 1);
  }
  @else
  runHeaderUi();
  @endif
});
</script>
<script>
(function () {

  function initOneCarousel(carousel) {
    if (!carousel || carousel.dataset.carouselInitialized === "1") return;

    const items = carousel.querySelectorAll(".carousel-item");
    if (!items || items.length <= 1) {
      carousel.dataset.carouselInitialized = "1";
      return;
    }

    // Bootstrap instance
    const instance =
      bootstrap.Carousel.getInstance(carousel) ||
      new bootstrap.Carousel(carousel, {
        interval: false,
        wrap: true,
        touch: true,
        keyboard: false,
        pause: false
      });

    // IMPORTANT: bullets only inside this carousel
    const bullets = carousel.querySelectorAll(".swiper-pagination-bullet");

    function setActive(index) {
      bullets.forEach((b, i) => {
        if (i === index) {
          b.classList.add("swiper-pagination-bullet-active");
          b.setAttribute("aria-current", "true");
        } else {
          b.classList.remove("swiper-pagination-bullet-active");
          b.removeAttribute("aria-current");
        }
      });
    }

    // initial active
    let currentIndex = 0;
    items.forEach((it, i) => { if (it.classList.contains("active")) currentIndex = i; });
    setActive(currentIndex);

    // update on slide
    carousel.addEventListener("slid.bs.carousel", function () {
      items.forEach((it, i) => {
        if (it.classList.contains("active")) currentIndex = i;
      });
      setActive(currentIndex);
    });

    // bullet click
    bullets.forEach((bullet, idx) => {
      bullet.addEventListener("click", function (e) {
        e.preventDefault();
        e.stopPropagation();
        instance.to(idx);
        setActive(idx);
      });
    });

    carousel.dataset.carouselInitialized = "1";
  }

  function initAll(root = document) {
    const carousels = root.querySelectorAll(".addToCartProductDetailsTop .carousel");
    carousels.forEach(initOneCarousel);
  }

  // First load — skip body-wide MutationObserver on CWV-lite pages (major TBT)
  document.addEventListener("DOMContentLoaded", function () {
    @if($cwvLite)
      return;
    @endif
    initAll(document);

    // Auto-init for AJAX appended products (Load More)
    const observer = new MutationObserver(function (mutations) {
      mutations.forEach(m => {
        m.addedNodes.forEach(node => {
          if (node.nodeType !== 1) return;
          initAll(node);
        });
      });
    });

    // Observe body (works for all 18 pages, even if grid class differs)
    observer.observe(document.body, { childList: true, subtree: true });
  });

  // Expose for manual use (optional)
  window.initProductCardCarousels = initAll;

})();
</script>

@include('partials.toast')

{{-- Analytics after LCP (was blocking <head>) --}}
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  window.addEventListener('load', function () {
    setTimeout(function () {
      var s = document.createElement('script');
      s.async = true;
      s.src = 'https://www.googletagmanager.com/gtag/js?id=AW-17511895971';
      s.onload = function () { gtag('js', new Date()); gtag('config', 'AW-17511895971'); };
      document.head.appendChild(s);

      /* Meta Pixel */
      !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
      n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
      n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
      t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window, document,'script',
      'https://connect.facebook.net/en_US/fbevents.js');
      fbq('init', '782153561546821');
      fbq('init', '2755203871495186');
      fbq('track', 'PageView');

      /* GTM */
      (function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':
      new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],
      j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src=
      'https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);
      })(window,document,'script','dataLayer','GTM-KSC9KD3H');

      /* TikTok */
      !function (w, d, t) {
        w.TiktokAnalyticsObject=t;var ttq=w[t]=w[t]||[];ttq.methods=["page","track","identify","instances","debug","on","off","once","ready","alias","group","enableCookie","disableCookie","holdConsent","revokeConsent","grantConsent"],ttq.setAndDefer=function(t,e){t[e]=function(){t.push([e].concat(Array.prototype.slice.call(arguments,0)))}};for(var i=0;i<ttq.methods.length;i++)ttq.setAndDefer(ttq,ttq.methods[i]);ttq.instance=function(t){for(var e=ttq._i[t]||[],n=0;n<ttq.methods.length;n++)ttq.setAndDefer(e,ttq.methods[n]);return e},ttq.load=function(e,n){var r="https://analytics.tiktok.com/i18n/pixel/events.js",o=n&&n.partner;ttq._i=ttq._i||{},ttq._i[e]=[],ttq._i[e]._u=r,ttq._t=ttq._t||{},ttq._t[e]=+new Date,ttq._o=ttq._o||{},ttq._o[e]=n||{};n=document.createElement("script");n.type="text/javascript";n.async=!0;n.src=r+"?sdkid="+e+"&lib="+t;e=document.getElementsByTagName("script")[0];e.parentNode.insertBefore(n,e)};
        ttq.load('D54KV3JC77UAQNS9HN4G');
        ttq.page();
      }(window, document, 'ttq');
    }, {{ (int) $thirdPartyDelayMs }});
  });
</script>
<noscript>
  <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=782153561546821&ev=PageView&noscript=1" alt="">
  <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=2755203871495186&ev=PageView&noscript=1" alt="">
</noscript>
</body>

</html>
