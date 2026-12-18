{{--
  Shared navbar search — predictive, typo-tolerant, intent-based.
--}}
@php
    $navSearchMode = $navSearchMode ?? 'inline';
@endphp
<style>
.nav-search-view-all{
    display:block;
    width:100%;
    margin:18px 0 4px;
    padding:12px 16px;
    border:1px solid #111;
    background:#fff;
    color:#111;
    font-size:12px;
    font-weight:600;
    letter-spacing:.12em;
    text-transform:uppercase;
    cursor:pointer;
}
.nav-search-view-all:hover{ background:#111; color:#fff; }
.nav-search-card img{
    width:100%;
    aspect-ratio:1 / 1;
    object-fit:contain !important;
    object-position:center;
    background:#fff;
    padding:8px;
    box-sizing:border-box;
}
.nav-search-group-title{
    grid-column:1 / -1;
    margin:8px 0 4px;
    font-size:12px;
    font-weight:700;
    letter-spacing:.12em;
    text-transform:uppercase;
    color:#666;
}
</style>
@php $cwvLite = !empty($cwvLite); @endphp
@if($cwvLite)
<script>
(function () {
  var SRC = @json(asset('assets/f_assets/js/nav-search.js') . '?v=6');
  var booted = false;
  window.__hjBootNavSearch = function (cb) {
    if (window.HjNavSearch) { if (cb) cb(); return; }
    if (booted) { if (cb) document.addEventListener('hj:navsearch', cb, { once: true }); return; }
    booted = true;
    var s = document.createElement('script');
    s.src = SRC;
    s.async = true;
    s.onload = function () {
      document.dispatchEvent(new Event('hj:navsearch'));
      if (cb) cb();
    };
    document.head.appendChild(s);
  };
})();
</script>
@else
<script src="{{ asset('assets/f_assets/js/nav-search.js') }}?v=6" defer></script>
@endif
<script>
(function () {
function bootNavSearch() {
  const INITIAL_LIMIT = 10;
  const DEBOUNCE_MS = 250;
  const searchModalEl = document.getElementById('navSearchModal');
  const searchInput = document.getElementById('navSearchInput');
  const searchResults = document.getElementById('navSearchResults');
  const searchForm = document.getElementById('navSearchForm');
  const searchEmpty = document.getElementById('navSearchEmpty');
  const searchCount = document.getElementById('navSearchCount');
  const msgs = {
    start: @json(__('site.search_start')),
    none: @json(__('site.no_results')),
  };
  const analyticsUrl = @json(route('api.search-analytics'));
  const eng = window.HjNavSearch;
  if (!eng) {
    console.error('[Hanif search] nav-search.js failed to load');
    return;
  }

  @if($navSearchMode === 'api')
  let searchData = null;
  let searchLoading = null;
  const searchUrl = @json(route('api.search-items'));
  const ensureSearchData = () => {
    if (searchData) return Promise.resolve(searchData);
    if (searchLoading) return searchLoading;
    searchLoading = fetch(searchUrl + (searchUrl.indexOf('?') >= 0 ? '&' : '?') + 'v=6', { credentials: 'same-origin' })
      .then(r => r.json())
      .then(data => {
        searchData = Array.isArray(data) ? data : [];
        window.__HJ_SEARCH_DATA = searchData;
        return searchData;
      })
      .catch(() => {
        searchData = [];
        window.__HJ_SEARCH_DATA = searchData;
        return searchData;
      })
      .finally(() => { searchLoading = null; });
    return searchLoading;
  };
  @else
  let searchData = @json($searchItems ?? []);
  window.__HJ_SEARCH_DATA = searchData;
  const ensureSearchData = () => Promise.resolve(searchData);
  @endif

  let debounceTimer = null;
  let lastTrackedQuery = '';
  let currentMatches = [];

  const trackSearch = (payload) => {
    try {
      const token = document.querySelector('meta[name="csrf-token"]')?.content || '';
      const form = new FormData();
      Object.keys(payload).forEach((key) => {
        const value = payload[key];
        if (value === undefined || value === null) return;
        form.append(key, typeof value === 'boolean' ? (value ? '1' : '0') : String(value));
      });
      if (token) form.append('_token', token);

      if (navigator.sendBeacon) {
        navigator.sendBeacon(analyticsUrl, form);
        return;
      }
      fetch(analyticsUrl, {
        method: 'POST',
        headers: token ? { 'X-CSRF-TOKEN': token } : {},
        credentials: 'same-origin',
        body: form,
        keepalive: true,
      }).catch(() => {});
    } catch (e) {}
  };

  const appendCard = (item) => {
    const card = document.createElement('a');
    card.className = 'nav-search-card';
    card.href = item.url;
    card.addEventListener('click', () => {
      trackSearch({
        query: (searchInput?.value || '').trim(),
        results_count: currentMatches.length,
        had_results: currentMatches.length > 0,
        converted: true,
        clicked_url: item.url,
        source: 'nav',
      });
    });

    const img = document.createElement('img');
    img.src = item.image || '';
    img.alt = item.label || 'Product';
    img.loading = 'lazy';
    img.decoding = 'async';

    const title = document.createElement('div');
    title.className = 'title';
    title.textContent = item.label || '';

    card.appendChild(img);
    card.appendChild(title);

    const subtitle = document.createElement('div');
    subtitle.className = 'subtitle';
    if (item.type === 'collection') {
      subtitle.textContent = 'Collection';
    } else if (item.brand || item.collection) {
      subtitle.textContent = item.brand || item.collection;
    } else if (item.sku) {
      subtitle.textContent = item.sku;
    }
    if (subtitle.textContent) card.appendChild(subtitle);

    searchResults.appendChild(card);
  };

  const appendGroupTitle = (text) => {
    const el = document.createElement('div');
    el.className = 'nav-search-group-title';
    el.textContent = text;
    searchResults.appendChild(el);
  };

  const removeViewAll = () => {
    document.getElementById('navSearchViewAll')?.remove();
  };

  const renderResults = (term = '') => {
    const normalized = term.trim().toLowerCase();
    searchResults.innerHTML = '';
    searchEmpty.textContent = '';
    if (searchCount) searchCount.textContent = '';
    removeViewAll();
    currentMatches = [];

    if (!searchData) {
      searchEmpty.textContent = msgs.start;
      return;
    }
    if (!normalized) {
      searchEmpty.textContent = msgs.start;
      return;
    }

    const result = eng.search(searchData, normalized);
    const matches = result.all || [];
    currentMatches = matches;

    if (!matches.length) {
      searchEmpty.textContent = msgs.none;
      if (normalized !== lastTrackedQuery) {
        lastTrackedQuery = normalized;
        trackSearch({
          query: normalized,
          results_count: 0,
          had_results: false,
          converted: false,
          source: 'nav',
        });
      }
      return;
    }

    if (searchCount) searchCount.textContent = `Results (${matches.length})`;

    const collections = result.collections || [];
    const products = result.products || [];
    let shown = 0;

    if (collections.length) {
      appendGroupTitle('Collections');
      collections.slice(0, Math.min(4, INITIAL_LIMIT)).forEach((item) => {
        appendCard(item);
        shown += 1;
      });
    }

    const productBudget = Math.max(0, INITIAL_LIMIT - shown);
    if (products.length && productBudget > 0) {
      appendGroupTitle('Products');
      products.slice(0, productBudget).forEach(appendCard);
      shown += Math.min(products.length, productBudget);
    }

    if (matches.length > INITIAL_LIMIT) {
      const remaining = matches.length - INITIAL_LIMIT;
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.id = 'navSearchViewAll';
      btn.className = 'nav-search-view-all';
      btn.textContent = `View All (${remaining} more)`;
      btn.addEventListener('click', () => {
        const already = new Set(
          [...searchResults.querySelectorAll('.nav-search-card')].map((a) => a.getAttribute('href'))
        );
        matches.forEach((item) => {
          if (!already.has(item.url)) appendCard(item);
        });
        removeViewAll();
      });
      searchResults.parentNode?.insertBefore(btn, searchEmpty);
    }

    if (normalized !== lastTrackedQuery) {
      lastTrackedQuery = normalized;
      trackSearch({
        query: normalized,
        results_count: matches.length,
        had_results: true,
        converted: false,
        source: 'nav',
      });
    }
  };

  const scheduleRender = (value) => {
    clearTimeout(debounceTimer);
    debounceTimer = setTimeout(() => {
      ensureSearchData().then(() => renderResults(value));
    }, DEBOUNCE_MS);
  };

  if (searchInput) {
    searchInput.addEventListener('input', (e) => scheduleRender(e.target.value));
  }

  if (searchForm) {
    searchForm.addEventListener('submit', (e) => {
      e.preventDefault();
      clearTimeout(debounceTimer);
      const term = (searchInput.value || '').trim().toLowerCase();
      if (!term) return;
      ensureSearchData().then((data) => {
        const match = eng.search(data, term).all[0];
        if (match) {
          trackSearch({
            query: term,
            results_count: eng.search(data, term).all.length,
            had_results: true,
            converted: true,
            clicked_url: match.url,
            source: 'nav-submit',
          });
          window.location.href = match.url;
        } else {
          renderResults(term);
        }
      });
    });
  }

  if (searchModalEl) {
    searchModalEl.addEventListener('show.bs.modal', () => {
      document.body.classList.add('nav-search-modal-open');
    });
    searchModalEl.addEventListener('shown.bs.modal', () => {
      @if($navSearchMode === 'api')
      ensureSearchData();
      @endif
      if (!searchInput) return;
      searchInput.value = '';
      renderResults('');
      searchInput.focus();
    });
    searchModalEl.addEventListener('hidden.bs.modal', () => {
      document.body.classList.remove('nav-search-modal-open');
      clearTimeout(debounceTimer);
    });
  }
}

@if($cwvLite)
  function armNavSearch() {
    if (typeof window.__hjBootNavSearch === 'function') {
      window.__hjBootNavSearch(bootNavSearch);
    } else {
      bootNavSearch();
    }
  }
  ['pointerdown', 'touchstart', 'keydown'].forEach(function (ev) {
    window.addEventListener(ev, armNavSearch, { once: true, passive: true });
  });
  window.addEventListener('load', function () {
    setTimeout(armNavSearch, 5500);
  });
@else
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', bootNavSearch, { once: true });
  } else {
    bootNavSearch();
  }
@endif
})();
</script>
