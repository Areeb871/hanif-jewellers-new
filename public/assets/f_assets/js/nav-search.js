(function () {
  'use strict';

  var VERSION = 'v6';
  var DEBUG = false;

  var SYNONYMS = {
    earings: 'earring',
    earing: 'earring',
    earringes: 'earring',
    erings: 'earring',
    rings: 'ring',
    ringe: 'ring',
    rin: 'ring',
    diamnd: 'diamond',
    diamon: 'diamond',
    diamont: 'diamond',
    braclets: 'bracelet',
    braclet: 'bracelet',
    pendnat: 'pendant',
    necklce: 'necklace',
    radoo: 'rado',
    frank: 'franck'
  };

  var TYPE_TOKENS = {
    ring: 'ring',
    earring: 'earring',
    necklace: 'necklace',
    pendant: 'necklace',
    bracelet: 'bracelet',
    bangle: 'bracelet',
    chain: 'chain',
    watch: 'watch'
  };

  var METAL_TOKENS = {
    diamond: 'diamond',
    gold: 'gold',
    platinum: 'platinum',
    silver: 'silver'
  };

  function log() {
    if (!DEBUG) return;
    var args = Array.prototype.slice.call(arguments);
    args.unshift('[Hanif search]');
    console.log.apply(console, args);
  }

  function tokenize(value) {
    return String(value || '').toLowerCase().match(/[a-z0-9]+/g) || [];
  }

  function stem(token) {
    token = String(token || '').toLowerCase();
    if (SYNONYMS[token]) return SYNONYMS[token];
    if (token === 'earrings' || token === 'earring') return 'earring';
    if (token === 'rings' || token === 'ring') return 'ring';
    if (token === 'watches' || token === 'watch') return 'watch';
    if (token === 'diamonds') return 'diamond';
    if (token.length > 3 && token.endsWith('ses')) return token.slice(0, -2);
    if (token.length > 3 && token.endsWith('s') && !token.endsWith('ss')) {
      return token.slice(0, -1);
    }
    return token;
  }

  function normalizeQueryTokens(query) {
    return tokenize(query).map(stem).filter(Boolean);
  }

  function normalizeLabel(label) {
    return String(label || '').toLowerCase();
  }

  function labelWithoutEarrings(label) {
    return normalizeLabel(label).replace(/earrings?/g, ' ');
  }

  function labelHasEarring(label) {
    return /\bearrings?\b/.test(normalizeLabel(label));
  }

  function labelHasRing(label) {
    return /\brings?\b/.test(labelWithoutEarrings(label));
  }

  function detectJewelryType(label, fallback) {
    if (fallback && fallback !== 'other') return fallback;
    var text = normalizeLabel(label);
    if (/\bearrings?\b/.test(text)) return 'earring';
    if (/\brings?\b/.test(labelWithoutEarrings(text))) return 'ring';
    if (/\b(necklace|pendant)s?\b/.test(text)) return 'necklace';
    if (/\b(bracelet|bangle)s?\b/.test(text)) return 'bracelet';
    if (/\bchains?\b/.test(text)) return 'chain';
    if (/\bwatch(es)?\b/.test(text)) return 'watch';
    return 'other';
  }

  function levenshtein(a, b) {
    a = String(a || '');
    b = String(b || '');
    if (a === b) return 0;
    if (!a.length) return b.length;
    if (!b.length) return a.length;
    var row = [];
    var i, j, prev, tmp;
    for (j = 0; j <= b.length; j++) row[j] = j;
    for (i = 1; i <= a.length; i++) {
      prev = i;
      for (j = 1; j <= b.length; j++) {
        tmp = row[j - 1];
        row[j - 1] = prev;
        prev = a.charAt(i - 1) === b.charAt(j - 1)
          ? tmp
          : Math.min(tmp, prev, row[j]) + 1;
      }
      row[b.length] = prev;
    }
    return prev;
  }

  function fuzzyEquals(a, b) {
    a = stem(a);
    b = stem(b);
    if (!a || !b) return false;
    if (a === b) return true;
    // Prefix matching for predictive search: "rin" -> "ring"
    if (a.length >= 2 && b.indexOf(a) === 0) return true;
    if (b.length >= 2 && a.indexOf(b) === 0) return true;
    var maxDist = (a.length <= 4 || b.length <= 4) ? 1 : 2;
    if (Math.abs(a.length - b.length) > maxDist) return false;
    return levenshtein(a, b) <= maxDist;
  }

  function fieldContainsToken(field, token) {
    var text = normalizeLabel(field);
    if (!text) return false;
    if (token === 'ring') return labelHasRing(text);
    if (token === 'earring') return labelHasEarring(text);
    var tokens = tokenize(text).map(stem);
    for (var i = 0; i < tokens.length; i++) {
      if (fuzzyEquals(token, tokens[i])) return true;
    }
    var compact = text.replace(/[^a-z0-9]/g, '');
    var t = String(token).replace(/[^a-z0-9]/g, '');
    return !!(t && t.length >= 3 && compact.indexOf(t) === 0);
  }

  function itemHasToken(item, token) {
    if (fieldContainsToken(item.sku, token)) return true;
    if (fieldContainsToken(item.label, token)) return true;
    if (fieldContainsToken(item.brand, token)) return true;
    if (fieldContainsToken(item.collection, token)) return true;
    if (fieldContainsToken(item.category, token)) return true;
    if (fieldContainsToken(item.slug, token)) return true;

    var metals = item.metals || [];
    for (var i = 0; i < metals.length; i++) {
      var metal = String(metals[i]).toLowerCase();
      if (fuzzyEquals(token, metal) || fuzzyEquals(token, metal.replace(/-/g, ''))) return true;
    }
    return false;
  }

  function intentFromQuery(queryTokens) {
    var intent = { jewelryType: null, metals: [] };
    queryTokens.forEach(function (token) {
      if (TYPE_TOKENS[token]) intent.jewelryType = TYPE_TOKENS[token];
      if (METAL_TOKENS[token] && intent.metals.indexOf(token) === -1) {
        intent.metals.push(token);
      }
    });
    if (queryTokens.indexOf('rose') !== -1 && queryTokens.indexOf('gold') !== -1) {
      intent.metals = ['rose-gold', 'gold'];
    }
    if (queryTokens.indexOf('white') !== -1 && queryTokens.indexOf('gold') !== -1) {
      intent.metals = ['white-gold', 'gold'];
    }
    if (queryTokens.indexOf('yellow') !== -1 && queryTokens.indexOf('gold') !== -1) {
      intent.metals = ['yellow-gold', 'gold'];
    }
    return intent;
  }

  function itemMatches(item, query) {
    var queryTokens = normalizeQueryTokens(query);
    if (!queryTokens.length) return false;

    var label = String(item.label || '');
    var jewelryType = detectJewelryType(label, item.jewelryType);
    var intent = intentFromQuery(queryTokens);

    var qCompact = String(query).toLowerCase().replace(/[^a-z0-9]/g, '');
    var skuCompact = String(item.sku || '').toLowerCase().replace(/[^a-z0-9]/g, '');
    if (skuCompact && qCompact && (skuCompact === qCompact || (qCompact.length >= 3 && skuCompact.indexOf(qCompact) === 0))) {
      return true;
    }

    // Rings / earrings exclusivity for products
    if (item.type === 'product') {
      if (intent.jewelryType === 'ring' && jewelryType !== 'ring') return false;
      if (intent.jewelryType === 'earring' && jewelryType !== 'earring') return false;
      if (intent.jewelryType && ['necklace', 'bracelet', 'chain', 'watch'].indexOf(intent.jewelryType) !== -1) {
        if (jewelryType !== intent.jewelryType) return false;
      }
    }

    // Intent metals: "diamond ring" must be diamond
    if (intent.metals.length && item.type === 'product') {
      var itemMetals = (item.metals || []).map(function (m) { return String(m).toLowerCase(); });
      var labelLower = normalizeLabel(label);
      var okMetal = intent.metals.some(function (metal) {
        if (itemMetals.indexOf(metal) !== -1) return true;
        if (itemMetals.indexOf(metal.replace(/-/g, '')) !== -1) return true;
        return labelLower.indexOf(metal.replace(/-/g, ' ')) !== -1 || labelLower.indexOf(metal) !== -1;
      });
      if (!okMetal) return false;
    }

    return queryTokens.every(function (token) {
      if (item.type === 'product' && TYPE_TOKENS[token]) return true;
      if (item.type === 'product' && intent.metals.length && METAL_TOKENS[token]) return true;
      if (item.type === 'product' && (token === 'rose' || token === 'white' || token === 'yellow') && intent.metals.length) {
        return true;
      }
      return itemHasToken(item, token);
    });
  }

  function scoreItem(item, query) {
    var queryTokens = normalizeQueryTokens(query);
    var label = normalizeLabel(item.label);
    var sku = normalizeLabel(item.sku);
    var brand = normalizeLabel(item.brand || item.collection);
    var q = normalizeLabel(query);
    var qCompact = q.replace(/[^a-z0-9]/g, '');
    var score = 0;

    if (item.type === 'collection') score += 800;

    if (sku && (sku === q || sku.replace(/[^a-z0-9]/g, '') === qCompact)) score += 5000;
    else if (sku && qCompact && qCompact.length >= 3 && sku.replace(/[^a-z0-9]/g, '').indexOf(qCompact) === 0) score += 3000;

    if (label === q) score += 2000;
    if (q && label.indexOf(q) === 0) score += 1200;
    if (brand && (brand === q || brand.indexOf(q) === 0)) score += 1500;
    if (q && normalizeLabel(item.category).indexOf(q) === 0) score += 900;

    queryTokens.forEach(function (token) {
      if (fieldContainsToken(item.sku, token)) score += 400;
      if (fieldContainsToken(item.label, token)) score += 200;
      if (fieldContainsToken(item.brand, token) || fieldContainsToken(item.collection, token)) score += 300;
      if (fieldContainsToken(item.category, token)) score += 150;
      if (token.length <= 3) {
        tokenize(item.label + ' ' + item.brand + ' ' + item.sku).map(stem).forEach(function (t) {
          if (t.indexOf(token) === 0) score += 60;
        });
      }
    });

    return score;
  }

  function sortMatches(items, query) {
    return items.slice().sort(function (a, b) {
      var diff = scoreItem(b, query) - scoreItem(a, query);
      if (diff !== 0) return diff;
      if (a.type !== b.type) return a.type === 'collection' ? -1 : 1;
      return (b.id || 0) - (a.id || 0);
    });
  }

  function dedupeMatches(items) {
    var seen = {};
    return items.filter(function (item) {
      var key = String(item.url || item.slug || item.label || '').toLowerCase();
      if (!key || seen[key]) return false;
      seen[key] = true;
      return true;
    });
  }

  function search(data, query) {
    var matches = dedupeMatches(sortMatches(
      (data || []).filter(function (item) { return itemMatches(item, query); }),
      query
    ));
    return {
      all: matches,
      collections: matches.filter(function (i) { return i.type === 'collection'; }),
      products: matches.filter(function (i) { return i.type !== 'collection'; })
    };
  }

  function explainMatch(item, query) {
    return {
      label: item.label,
      jewelryType: detectJewelryType(item.label || '', item.jewelryType),
      sku: item.sku,
      brand: item.brand,
      matched: itemMatches(item, query),
      score: scoreItem(item, query),
      tokens: normalizeQueryTokens(query)
    };
  }

  function hjSearchTest(query, data) {
    query = String(query || 'gold rings');
    data = Array.isArray(data) ? data : (window.__HJ_SEARCH_DATA || []);
    var result = search(data, query);
    log('version', VERSION, 'query', query, 'tokens', normalizeQueryTokens(query));
    log('total', result.all.length, 'collections', result.collections.length, 'products', result.products.length);
    log('first', result.all.slice(0, 10).map(function (i) {
      return i.label + ' [' + detectJewelryType(i.label || '', i.jewelryType) + '/' + i.type + ']';
    }));
    return result;
  }

  var root = typeof window !== 'undefined' ? window : globalThis;
  root.HjNavSearch = {
    version: VERSION,
    itemMatches: itemMatches,
    sortMatches: sortMatches,
    dedupeMatches: dedupeMatches,
    search: search,
    tokenize: tokenize,
    stem: stem,
    normalizeQueryTokens: normalizeQueryTokens,
    detectJewelryType: detectJewelryType,
    explainMatch: explainMatch,
    hjSearchTest: hjSearchTest,
    scoreItem: scoreItem,
    log: log
  };
  root.hjSearchTest = hjSearchTest;
})();
