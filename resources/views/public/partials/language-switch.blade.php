@php
    $currentLocale = app()->getLocale();
    $currentMarket = session('market', $currentLocale === 'ar' ? 'uae' : 'pk');
    $isPk = $currentLocale === 'en' && $currentMarket !== 'uae';
    $isUaeEn = $currentLocale === 'en' && $currentMarket === 'uae';
    $isAr = $currentLocale === 'ar';
    $uaeFlag = asset('assets/media/flags/united-arab-emirates.svg');
    $pkFlag = asset('assets/media/flags/pakistan.svg');
@endphp
<div class="hj-region" data-hj-region>
    <button
        type="button"
        class="hj-region__trigger"
        aria-expanded="false"
        aria-haspopup="true"
        aria-label="{{ $isAr ? 'الدولة واللغة' : 'Country / Language' }}"
    >
        <svg class="hj-region__globe" viewBox="0 0 24 24" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="9"/>
            <path d="M3 12h18"/>
            <path d="M12 3a14 14 0 0 1 0 18"/>
            <path d="M12 3a14 14 0 0 0 0 18"/>
        </svg>
        <svg class="hj-region__chevron" viewBox="0 0 12 8" aria-hidden="true" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round">
            <path d="M1.5 1.5 6 6l4.5-4.5"/>
        </svg>
    </button>

    <div class="hj-region__menu" role="menu" hidden>
        <form action="{{ route('locale.set') }}" method="POST" class="hj-region__form">
            @csrf
            @if($isPk)
                {{-- Pakistan homepage: switch to UAE English or Arabic --}}
                <button type="submit" name="choice" value="uae" class="hj-region__option" role="menuitem" lang="en" title="UAE · English">
                    <img src="{{ $uaeFlag }}" alt="" width="22" height="16" decoding="async">
                    <span>UAE · English</span>
                </button>
                <button type="submit" name="choice" value="ar" class="hj-region__option" role="menuitem" lang="ar" title="UAE · العربية">
                    <img src="{{ $uaeFlag }}" alt="" width="22" height="16" decoding="async">
                    <span>UAE · عربي</span>
                </button>
            @elseif($isUaeEn)
                {{-- Dubai English: switch to Arabic or Pakistan --}}
                <button type="submit" name="choice" value="ar" class="hj-region__option" role="menuitem" lang="ar" title="UAE · العربية">
                    <img src="{{ $uaeFlag }}" alt="" width="22" height="16" decoding="async">
                    <span>UAE · عربي</span>
                </button>
                <button type="submit" name="choice" value="pk" class="hj-region__option" role="menuitem" lang="en" title="Pakistan · English">
                    <img src="{{ $pkFlag }}" alt="" width="22" height="16" decoding="async">
                    <span>Pakistan</span>
                </button>
            @else
                {{-- Dubai Arabic: switch to UAE English or Pakistan --}}
                <button type="submit" name="choice" value="uae" class="hj-region__option" role="menuitem" lang="en" title="UAE · English">
                    <img src="{{ $uaeFlag }}" alt="" width="22" height="16" decoding="async">
                    <span>UAE · English</span>
                </button>
                <button type="submit" name="choice" value="pk" class="hj-region__option" role="menuitem" lang="en" title="Pakistan · English">
                    <img src="{{ $pkFlag }}" alt="" width="22" height="16" decoding="async">
                    <span>Pakistan</span>
                </button>
            @endif
        </form>
    </div>
</div>

@once('hj-region-switch-script')
<script>
(function () {
    function closeAll(except) {
        document.querySelectorAll('[data-hj-region].is-open').forEach(function (el) {
            if (except && el === except) return;
            el.classList.remove('is-open');
            var btn = el.querySelector('.hj-region__trigger');
            var menu = el.querySelector('.hj-region__menu');
            if (btn) btn.setAttribute('aria-expanded', 'false');
            if (menu) menu.hidden = true;
        });
    }

    document.addEventListener('click', function (e) {
        var trigger = e.target.closest('.hj-region__trigger');
        if (trigger) {
            e.preventDefault();
            e.stopPropagation();
            var root = trigger.closest('[data-hj-region]');
            if (!root) return;
            var willOpen = !root.classList.contains('is-open');
            closeAll();
            if (willOpen) {
                root.classList.add('is-open');
                trigger.setAttribute('aria-expanded', 'true');
                var menu = root.querySelector('.hj-region__menu');
                if (menu) menu.hidden = false;
            }
            return;
        }

        if (!e.target.closest('[data-hj-region]')) {
            closeAll();
        }
    });

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') closeAll();
    });
})();
</script>
@endonce
