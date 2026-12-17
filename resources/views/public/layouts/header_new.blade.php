<!DOCTYPE html>
<html lang="{{ app()->getLocale() === 'ar' ? 'ar-AE' : 'en' }}" dir="{{ app()->getLocale() === 'ar' ? 'rtl' : 'ltr' }}">

<head>
<link rel="canonical" href="{{ request()->url() }}">

{{-- Google Ads tag deferred until after first paint --}}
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
    }, 1800);
  });
</script>



{{-- Third-party pixels deferred until after first paint (helps FCP/LCP/TBT) --}}
<script>
window.addEventListener('load', function () {
  setTimeout(function () {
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
  }, 1800);
});
</script>
<noscript>
  <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=782153561546821&ev=PageView&noscript=1" alt="">
  <img height="1" width="1" style="display:none" src="https://www.facebook.com/tr?id=2755203871495186&ev=PageView&noscript=1" alt="">
</noscript>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Hanif Jewellers® OFFICIAL WEBSITE - Heritage Par Excellence Since 1978')@hasSection('title') | Hanif Jewellers® OFFICIAL WEBSITE - Heritage Par Excellence Since 1978 @endif</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" href="{{ asset('assets/f_assets/image/favicon_hanif_32x32.jpg') }}" type="image/x-icon">
    @include('public.partials.locale-assets')
    <link rel="stylesheet" href="{{ asset('assets/f_assets/css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    {{-- Low-priority CSS: media=print avoids fighting the mobile LCP image --}}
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
.main-nav a{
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

  .luxury-header,
  .luxury-header:hover{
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
  .luxury-header .header-static-tools > .dropdown > a:visited{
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

/* Hide Center Logo when Scrolled */
.luxury-header.scrolled .header-logo {
  opacity: 0;
  visibility: hidden;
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
    background-color:#ffffff !important;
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
  .luxury-header.hero-passed .header-static-tools > .dropdown > a:visited{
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
    border-top: 1px solid rgba(0, 0, 0, 0.08) !important;
    border-radius: 0 !important;
    background: #fff !important;
    box-shadow: 0 18px 40px rgba(0, 0, 0, 0.12);
    overflow: visible !important;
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

/* ===============================
   JEWELLERY MEGA — HIGH JEWELLERY
   Left text nav + 3 image gallery
================================= */
.hj-jewellery-mega{
  display: flex;
  align-items: flex-start;
  justify-content: flex-start;
  gap: clamp(48px, 5vw, 72px);
  width: 100%;
  max-width: 1200px;
  margin: 0;
  padding: 32px clamp(28px, 4vw, 56px) 40px;
  box-sizing: border-box;
}

.hj-jewellery-mega__nav{
  flex: 0 0 auto;
  min-width: 170px;
  padding-top: 2px;
}

.hj-jewellery-mega__title{
  font-family: "Bricolage Grotesque", "Helvetica Neue", Arial, sans-serif;
  font-size: 15px;
  font-weight: 500;
  letter-spacing: 0.16em;
  text-transform: uppercase;
  color: #111;
  margin: 0 0 20px;
}

.hj-jewellery-mega__links{
  display: flex;
  flex-direction: column;
  gap: 12px;
}

.hj-jewellery-mega__link{
  font-family: "Bricolage Grotesque", "Helvetica Neue", Arial, sans-serif;
  font-size: 14px;
  font-weight: 400;
  letter-spacing: 0.04em;
  text-transform: uppercase;
  color: #222;
  text-decoration: none;
  line-height: 1.35;
}

.hj-jewellery-mega__link:hover{
  opacity: 0.65;
}

.hj-jewellery-mega__gallery{
  flex: 0 0 auto;
  display: flex;
  flex-wrap: nowrap;
  gap: 22px;
  width: auto;
  max-width: none;
}

.hj-jewellery-mega__card{
  display: block;
  flex: 0 0 auto;
  width: 210px;
  text-decoration: none;
  color: #111;
}

.hj-jewellery-mega__img-wrap{
  display: block;
  width: 210px;
  height: 280px;
  aspect-ratio: 3 / 4;
  overflow: hidden;
  background: #f3f1ed;
}

.hj-jewellery-mega__img,
.dropdown-menu.mega-menu .hj-jewellery-mega__img.hanif-mega-card-img{
  display: block !important;
  width: 100% !important;
  height: 100% !important;
  object-fit: cover !important;
  object-position: center 18% !important;
  visibility: visible !important;
  opacity: 1 !important;
  transition: transform 0.45s ease;
}

.hj-jewellery-mega__card:hover .hj-jewellery-mega__img{
  transform: scale(1.03);
}

.hj-jewellery-mega__caption{
  display: block;
  margin-top: 14px;
  font-family: "Chiffon Trial", Georgia, "Times New Roman", serif;
  font-size: 15px;
  font-weight: 400;
  font-synthesis: none;
  letter-spacing: 0.12em;
  text-transform: uppercase;
  color: #111;
  text-align: center;
}

@media (max-width: 1199.98px){
  .hj-jewellery-mega__card{
    width: 180px;
  }
  .hj-jewellery-mega__img-wrap{
    width: 180px;
    height: 240px;
  }
}

@media (max-width: 991.98px){
  .hj-jewellery-mega{
    flex-direction: column;
    width: 100%;
    max-width: none;
    padding: 24px 20px 28px;
    gap: 28px;
  }

  .hj-jewellery-mega__gallery{
    flex-wrap: wrap;
  }

  .hj-jewellery-mega__card{
    width: 150px;
  }
  .hj-jewellery-mega__img-wrap{
    width: 150px;
    height: 200px;
  }
}
 

  </style>
</head>

<body data-currency="pkr">
    <script src="https://cdn.jsdelivr.net/npm/swiper@10/swiper-bundle.min.js" defer></script>

    <!-- Google Tag Manager (noscript) -->
<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=GTM-KSC9KD3H"
height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<!-- End Google Tag Manager (noscript) -->
    @include('public.partials.page-loader')
    
    <!-- Include Mobile Header -->
    @include('public.partials.mobile-header')
    <style>
      @media (max-width: 991.98px) {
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
        header.mobile-header-main .mobile-nav-icons .hj-region__trigger {
          color: #ffffff !important;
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
      }
    </style>
<header class="luxury-header scrolled d-none d-lg-block">
  <div class="luxury-shell">

  <a href="/" class="scroll-logo" aria-label="Hanif Jewellers Home">
  <img
    src="{{ asset('assets/f_assets/image/logo.png') }}"
    alt="Hanif Jewellers"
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
                            <img src="{{ asset('assets/f_assets/image/HanifLogoBlack.png') }}" alt="Hanif Jewellers">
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" defer></script>
@include('public.partials.nav-search-script', ['navSearchMode' => 'api'])
<script>
document.addEventListener("DOMContentLoaded", function () {
  const header = document.querySelector(".luxury-header");
  const spacer = document.querySelector(".header-spacer");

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

  // First load
  document.addEventListener("DOMContentLoaded", function () {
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
</body>

</html>
