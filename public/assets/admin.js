/* ==========================================================================
   HandiBloom — Atelier Console interactions
   Vanilla JS + jQuery. Charts are hand-rendered SVG.
   ========================================================================== */
(function () {
  'use strict';

  var SVGNS = 'http://www.w3.org/2000/svg';
  var reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- tiny helpers ---------- */
  function svgEl(tag, attrs) {
    var e = document.createElementNS(SVGNS, tag);
    if (attrs) { Object.keys(attrs).forEach(function (k) { e.setAttribute(k, attrs[k]); }); }
    return e;
  }

  function smoothPath(pts) {
    if (!pts.length) return '';
    if (pts.length < 3) {
      return pts.reduce(function (d, p, i) { return d + (i ? ' L ' + p.x + ' ' + p.y : 'M ' + p.x + ' ' + p.y); }, '');
    }
    var d = 'M ' + pts[0].x + ' ' + pts[0].y;
    for (var i = 0; i < pts.length - 1; i++) {
      var p0 = pts[i - 1] || pts[i];
      var p1 = pts[i];
      var p2 = pts[i + 1];
      var p3 = pts[i + 2] || p2;
      var c1x = p1.x + (p2.x - p0.x) / 6;
      var c1y = p1.y + (p2.y - p0.y) / 6;
      var c2x = p2.x - (p3.x - p1.x) / 6;
      var c2y = p2.y - (p3.y - p1.y) / 6;
      d += ' C ' + c1x + ' ' + c1y + ', ' + c2x + ' ' + c2y + ', ' + p2.x + ' ' + p2.y;
    }
    return d;
  }

  function formatINR(n) {
    return Math.round(n).toLocaleString('en-IN');
  }

  /* ---------- data ----------
     Real figures come from the server in window.__CHART__ / __DONUT__ / __SPARK__.
     The literals below are only a fallback for the static demo shell. */
  var SERVER_CHART = window.__CHART__ || null;
  var SERVER_DONUT = window.__DONUT__ || null;
  var SERVER_SPARK = window.__SPARK__ || null;

  var CHART = SERVER_CHART || {
    '7D': {
      labels: ['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'],
      rev: [18, 24, 20, 32, 28, 42, 52],
      ord: [12, 17, 14, 22, 20, 29, 35]
    },
    '30D': {
      labels: ['Jan 1', 'Jan 4', 'Jan 8', 'Jan 11', 'Jan 15', 'Jan 18', 'Jan 22', 'Jan 25', 'Jan 29', 'Feb 1'],
      rev: [22, 30, 26, 38, 34, 46, 41, 55, 50, 62],
      ord: [14, 19, 16, 25, 22, 31, 28, 37, 34, 42]
    },
    '90D': {
      labels: ['Month 1', 'Month 2', 'Month 3', 'Month 4', 'Month 5', 'Month 6', 'Month 7', 'Month 8', 'Month 9'],
      rev: [12, 18, 16, 26, 24, 34, 40, 48, 58],
      ord: [9, 13, 12, 18, 17, 24, 28, 33, 40]
    }
  };

  var DONUT = SERVER_DONUT && SERVER_DONUT.length ? SERVER_DONUT : [
    { label: 'Jewelry', pct: 38, amt: '৳3.19L', color: '#C4705B' },
    { label: 'Home Décor', pct: 27, amt: '৳2.27L', color: '#7E9583' },
    { label: 'Candles', pct: 21, amt: '৳1.76L', color: '#E4BD72' },
    { label: 'Accessories', pct: 14, amt: '৳1.18L', color: '#CB9182' }
  ];

  var chartState = { pts: [], W: 680, H: 250 };

  /* ---------- main chart ---------- */
  function renderChart(period) {
    var D = CHART[period];
    var svg = document.getElementById('chartSvg');
    if (!svg) return;
    svg.innerHTML = '';

    var W = 680, H = 250, padT = 18, padB = 16, padX = 12;
    var n = D.rev.length;

    var defs = svgEl('defs');
    var lg = svgEl('linearGradient', { id: 'revGrad', x1: '0', y1: '0', x2: '1', y2: '0' });
    lg.appendChild(svgEl('stop', { offset: '0', 'stop-color': '#CB9182' }));
    lg.appendChild(svgEl('stop', { offset: '1', 'stop-color': '#B9653F' }));
    defs.appendChild(lg);
    var ag = svgEl('linearGradient', { id: 'areaGrad', x1: '0', y1: '0', x2: '0', y2: '1' });
    ag.appendChild(svgEl('stop', { offset: '0', 'stop-color': 'rgba(196,112,91,0.28)' }));
    ag.appendChild(svgEl('stop', { offset: '1', 'stop-color': 'rgba(196,112,91,0)' }));
    defs.appendChild(ag);
    svg.appendChild(defs);

    for (var g = 0; g <= 4; g++) {
      var gy = padT + g * (H - padT - padB) / 4;
      svg.appendChild(svgEl('line', { x1: padX, y1: gy, x2: W - padX, y2: gy, class: 'grid-lines' }));
    }

    var maxRev = Math.max.apply(null, D.rev) * 1.18;
    var maxOrd = Math.max.apply(null, D.ord) * 1.35;
    var xFor = function (i) { return padX + (W - 2 * padX) * i / (n - 1); };
    var yRev = function (v) { return H - padB - (v / maxRev) * (H - padT - padB); };
    var yOrd = function (v) { return H - padB - (v / maxOrd) * (H - padT - padB); };

    var pts = D.rev.map(function (v, i) { return { x: xFor(i), y: yRev(v) }; });
    var opts = D.ord.map(function (v, i) { return { x: xFor(i), y: yOrd(v) }; });
    var line = smoothPath(pts);

    var area = svgEl('path', { d: line + ' L ' + pts[n - 1].x + ' ' + (H - padB) + ' L ' + pts[0].x + ' ' + (H - padB) + ' Z', class: 'area-rev' });
    area.style.opacity = reduceMotion ? 0.9 : 0;
    area.style.transition = 'opacity .9s ease .15s';
    svg.appendChild(area);

    var ordPath = svgEl('path', { d: smoothPath(opts), class: 'line-ord' });
    ordPath.style.opacity = reduceMotion ? 1 : 0;
    ordPath.style.transition = 'opacity .8s ease .35s';
    svg.appendChild(ordPath);

    var revPath = svgEl('path', { d: line, class: 'line-rev' });
    svg.appendChild(revPath);

    pts.forEach(function (p) {
      var c = svgEl('circle', { cx: p.x, cy: p.y, r: 3.4, class: 'dot-rev' });
      c.style.opacity = reduceMotion ? 1 : 0;
      c.style.transition = 'opacity .4s ease .8s';
      svg.appendChild(c);
    });

    function settle() {
      area.style.opacity = 0.9;
      ordPath.style.opacity = 1;
      revPath.style.strokeDashoffset = 0;
      svg.querySelectorAll('.dot-rev').forEach(function (d) { d.style.opacity = 1; });
    }

    if (!reduceMotion) {
      var len = revPath.getTotalLength();
      revPath.style.strokeDasharray = len;
      revPath.style.strokeDashoffset = len;
      revPath.style.transition = 'stroke-dashoffset 1.15s cubic-bezier(.22,1,.36,1)';
      requestAnimationFrame(function () { revPath.style.strokeDashoffset = 0; });
      setTimeout(settle, 120);
      setTimeout(settle, 1600);
    } else {
      settle();
    }

    chartState = { pts: pts, W: W, H: H, period: period };

    // x labels
    var xWrap = document.getElementById('chartX');
    if (xWrap) {
      xWrap.innerHTML = D.labels.map(function (l) { return '<span>' + l + '</span>'; }).join('');
    }
  }

  /* ---------- tooltip ---------- */
  function initTooltip() {
    var wrap = document.getElementById('mainChart');
    var tip = document.getElementById('chartTip');
    if (!wrap || !tip) return;

    wrap.addEventListener('mousemove', function (e) {
      var rect = wrap.getBoundingClientRect();
      var ratio = (e.clientX - rect.left) / rect.width;
      ratio = Math.max(0, Math.min(1, ratio));
      var D = CHART[chartState.period];
      var i = Math.round(ratio * (D.rev.length - 1));
      var p = chartState.pts[i];
      if (!p) return;

      var left = (p.x / chartState.W) * rect.width;
      var top = (p.y / chartState.H) * rect.height;
      tip.style.left = left + 'px';
      tip.style.top = top + 'px';
      tip.innerHTML = '<b>' + D.labels[i] + '</b><br><span class="t-rev">Revenue ৳' +
        formatINR(D.rev[i]) + '</span><br><span class="t-ord">' + D.ord[i] + ' orders</span>';
      tip.classList.add('show');
    });

    wrap.addEventListener('mouseleave', function () { tip.classList.remove('show'); });
  }

  /* ---------- hero sparkline ---------- */
  function renderHeroSpark(valuesOverride) {
    var host = document.getElementById('heroSpark');
    if (!host) return;
    host.innerHTML = '';
    var src = valuesOverride || SERVER_SPARK;
    var values = (src && src.length) ? src.slice() : [8, 12, 10, 16, 14, 20, 18, 26, 24, 31, 28, 40];
    if (values.length < 2) values = [0, 0];
    var W = 320, H = 84, pad = 8;
    var svg = svgEl('svg', { viewBox: '0 0 ' + W + ' ' + H, preserveAspectRatio: 'none' });

    var defs = svgEl('defs');
    var ag = svgEl('linearGradient', { id: 'heroGrad', x1: '0', y1: '0', x2: '0', y2: '1' });
    ag.appendChild(svgEl('stop', { offset: '0', 'stop-color': 'rgba(255,255,255,0.45)' }));
    ag.appendChild(svgEl('stop', { offset: '1', 'stop-color': 'rgba(255,255,255,0)' }));
    defs.appendChild(ag);
    svg.appendChild(defs);

    var max = Math.max.apply(null, values) || 1;
    var n = values.length;
    var pts = values.map(function (v, i) {
      return { x: (W - 2 * pad) * i / (n - 1) + pad, y: H - pad - (v / max) * (H - 2 * pad) };
    });
    var line = smoothPath(pts);
    var area = svgEl('path', { d: line + ' L ' + pts[n - 1].x + ' ' + H + ' L ' + pts[0].x + ' ' + H + ' Z', fill: 'url(#heroGrad)' });
    svg.appendChild(area);
    var path = svgEl('path', { d: line, fill: 'none', stroke: 'rgba(255,255,255,0.92)', 'stroke-width': 2.2, 'stroke-linecap': 'round' });
    svg.appendChild(path);

    var last = pts[n - 1];
    svg.appendChild(svgEl('circle', { cx: last.x, cy: last.y, r: 3.6, fill: '#FFF8F1', stroke: '#ffffff', 'stroke-width': 2.5 }));

    host.appendChild(svg);

    if (!reduceMotion) {
      var len = path.getTotalLength();
      path.style.strokeDasharray = len;
      path.style.strokeDashoffset = len;
      path.style.transition = 'stroke-dashoffset 1.4s cubic-bezier(.22,1,.36,1) .2s';
      requestAnimationFrame(function () { path.style.strokeDashoffset = 0; });
      setTimeout(function () { path.style.strokeDashoffset = 0; }, 1500);
    }
  }

  /* ---------- donut ---------- */
  function renderDonut(list) {
    var svg = document.getElementById('donutSvg');
    var legend = document.getElementById('donutLegend');
    if (!svg) return;
    svg.innerHTML = '';
    var data = (list && list.length) ? list : DONUT;
    var r = 74, cx = 95, cy = 95, C = 2 * Math.PI * r;
    var acc = 0;

    data.forEach(function (seg, idx) {
      var frac = seg.pct / 100;
      var len = Math.max(0, frac * C - 7);
      var circle = svgEl('circle', {
        cx: cx, cy: cy, r: r, class: 'donut-seg',
        stroke: seg.color,
        'stroke-dasharray': (reduceMotion ? len : 0) + ' ' + C,
        'stroke-dashoffset': -acc * C
      });
      var title = svgEl('title');
      title.textContent = seg.label + ' — ' + seg.pct + '%';
      circle.appendChild(title);
      svg.appendChild(circle);

      if (!reduceMotion) {
        (function (c, target, delay) {
          c.style.transition = 'stroke-dasharray .9s cubic-bezier(.22,1,.36,1) ' + delay + 'ms';
          requestAnimationFrame(function () {
            requestAnimationFrame(function () { c.setAttribute('stroke-dasharray', target + ' ' + C); });
          });
          setTimeout(function () { c.setAttribute('stroke-dasharray', target + ' ' + C); }, delay + 1000);
        })(circle, len, idx * 90);
      }
      acc += frac;
    });

    if (legend) {
      legend.innerHTML = data.map(function (s) {
        return '<div class="donut-row"><i style="background:' + s.color + '"></i>' +
          '<span class="name">' + s.label + '</span>' +
          '<span class="pct">' + s.pct + '%</span>' +
          '<span class="amt">' + s.amt + '</span></div>';
      }).join('');
    }
  }

  /* ---------- count up ---------- */
  function countUp(el) {
    var target = parseFloat(el.getAttribute('data-count'));
    var dec = parseInt(el.getAttribute('data-decimals') || '0', 10);
    if (isNaN(target)) return;
    if (reduceMotion) { el.textContent = dec ? target.toFixed(dec) : formatINR(target); return; }

    var done = false;
    function finish() {
      if (done) return;
      done = true;
      el.textContent = dec ? target.toFixed(dec) : formatINR(target);
    }

    var start = null, dur = 1400;
    function step(ts) {
      if (done) return;
      if (!start) start = ts;
      var p = Math.min((ts - start) / dur, 1);
      var eased = 1 - Math.pow(1 - p, 3);
      var val = target * eased;
      el.textContent = dec ? val.toFixed(dec) : formatINR(val);
      if (p < 1) requestAnimationFrame(step);
      else finish();
    }
    requestAnimationFrame(step);
    // guarantee the final value even if rAF is throttled (background/headless)
    setTimeout(finish, dur + 200);
  }

  /* ---------- toast ---------- */
  var toastTimer;
  window.hbToast = function (msg) {
    var t = document.getElementById('toast');
    var tx = document.getElementById('toastText');
    if (!t || !tx) return;
    tx.textContent = msg;
    t.classList.add('show');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(function () { t.classList.remove('show'); }, 2600);
  };

  /* ---------- command palette ---------- */
  var COMMANDS = [
    { s: 'Navigate', t: 'Dashboard overview', k: 'G D' },
    { s: 'Navigate', t: 'Orders', k: 'G O' },
    { s: 'Navigate', t: 'Products', k: 'G P' },
    { s: 'Navigate', t: 'Customers', k: 'G C' },
    { s: 'Navigate', t: 'Collections', k: '' },
    { s: 'Navigate', t: 'Makers & studio', k: '' },
    { s: 'Navigate', t: 'Analytics', k: '' },
    { s: 'Actions', t: 'Create new product', k: 'N P' },
    { s: 'Actions', t: 'Export this week’s report', k: '' },
    { s: 'Actions', t: 'Add a maker to the atelier', k: '' }
  ];

  function initPalette() {
    var palette = document.getElementById('palette');
    var input = document.getElementById('paletteInput');
    var list = document.getElementById('paletteList');
    if (!palette || !input || !list) return;
    var sel = 0;

    function paint(q) {
      q = (q || '').toLowerCase();
      var filtered = COMMANDS.filter(function (c) { return c.t.toLowerCase().indexOf(q) !== -1; });
      if (!filtered.length) {
        list.innerHTML = '<div class="palette-empty">No results for “' + q + '”</div>';
        return;
      }
      sel = Math.min(sel, filtered.length - 1);
      var out = '', last = '';
      filtered.forEach(function (c, i) {
        if (c.s !== last) { out += '<div class="pl-group">' + c.s + '</div>'; last = c.s; }
        out += '<div class="pl-item' + (i === sel ? ' sel' : '') + '" data-i="' + i + '">' +
          '<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>' +
          '<span>' + c.t + '</span>' + (c.k ? '<span class="pl-k">' + c.k + '</span>' : '') + '</div>';
      });
      list.innerHTML = out;
      list.querySelectorAll('.pl-item').forEach(function (it) {
        it.addEventListener('click', function () { choose(filtered[parseInt(it.getAttribute('data-i'), 10)]); });
      });
    }

    function choose(cmd) {
      if (!cmd) return;
      close();
      window.hbToast(cmd.t + ' — coming right up');
    }

    function open() { palette.classList.add('open'); input.value = ''; sel = 0; paint(''); setTimeout(function () { input.focus(); }, 60); }
    function close() { palette.classList.remove('open'); }

    document.getElementById('paletteOpen').addEventListener('click', open);
    var sideSearch = document.getElementById('sideSearch');
    if (sideSearch) sideSearch.addEventListener('focus', function (e) { e.target.blur(); open(); });

    input.addEventListener('input', function () { sel = 0; paint(input.value); });
    input.addEventListener('keydown', function (e) {
      var items = list.querySelectorAll('.pl-item');
      if (e.key === 'Escape') { close(); }
      else if (e.key === 'ArrowDown') { e.preventDefault(); sel = Math.min(sel + 1, items.length - 1); paint(input.value); }
      else if (e.key === 'ArrowUp') { e.preventDefault(); sel = Math.max(sel - 1, 0); paint(input.value); }
      else if (e.key === 'Enter') {
        var q = input.value.toLowerCase();
        var filtered = COMMANDS.filter(function (c) { return c.t.toLowerCase().indexOf(q) !== -1; });
        choose(filtered[sel]);
      }
    });

    palette.addEventListener('click', function (e) { if (e.target === palette) close(); });

    document.addEventListener('keydown', function (e) {
      if ((e.metaKey || e.ctrlKey) && e.key.toLowerCase() === 'k') { e.preventDefault(); open(); }
      else if (e.key === 'Escape' && palette.classList.contains('open')) close();
    });
  }

  /* ---------- init ---------- */
  /* ---------- notifications ---------- */
  var NOTIF_ICONS = {
    order: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 8v8a2 2 0 0 1-1 1.7l-7 4a2 2 0 0 1-2 0l-7-4A2 2 0 0 1 3 16V8a2 2 0 0 1 1-1.7l7-4a2 2 0 0 1 2 0l7 4A2 2 0 0 1 21 8Z"/><path d="m3.3 7 8.7 5 8.7-5M12 22V12"/></svg>',
    contact: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2.5"/><path d="m3.5 7 8.5 6 8.5-6"/></svg>',
    customer: '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/></svg>'
  };

  function initNotifications() {
    var root = document.getElementById('notif');
    var bell = document.getElementById('bellBtn');
    var panel = document.getElementById('notifPanel');
    var badge = document.getElementById('notifBadge');
    var chip = document.getElementById('notifUnreadChip');
    var list = document.getElementById('notifList');
    var markAll = document.getElementById('notifMarkAll');
    var filters = document.getElementById('notifFilters');
    if (!root || !bell || !panel || !list) return;

    var csrfMeta = document.querySelector('meta[name="csrf-token"]');
    var CSRF = csrfMeta ? csrfMeta.content : '';
    var urlIndex = root.getAttribute('data-url') || '/admin/notifications';
    var urlMarkAll = root.getAttribute('data-url-readall') || '/admin/notifications/read-all';
    var filter = 'all';
    var signature = '';

    function esc(s) { return $('<div>').text(s == null ? '' : s).html(); }

    function setCount(n, bump) {
      root.setAttribute('data-unread', String(n));
      root.classList.toggle('has-unread', n > 0);
      if (badge) {
        badge.textContent = n > 99 ? '99+' : String(n);
        badge.hidden = n === 0;
        if (bump && n > 0) {
          badge.classList.remove('is-bumping');
          void badge.offsetWidth;
          badge.classList.add('is-bumping');
        }
      }
      if (chip) {
        chip.textContent = n + ' new';
        chip.hidden = n === 0;
      }
      if (markAll) markAll.disabled = n === 0;
    }

    function ring() {
      if (reduceMotion) return;
      root.classList.remove('is-ringing');
      void root.offsetWidth;
      root.classList.add('is-ringing');
      setTimeout(function () { root.classList.remove('is-ringing'); }, 1200);
    }

    function applyFilter() {
      list.querySelectorAll('.notif-item').forEach(function (el) {
        var hide = filter !== 'all' && el.getAttribute('data-type') !== filter;
        el.classList.toggle('is-hidden', hide);
      });
    }

    function emptyHtml() {
      return '<div class="notif-empty">'
        + '<span class="notif-empty-ico" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.7 21a2 2 0 0 1-3.4 0"/></svg></span>'
        + '<p class="notif-empty-title">All quiet</p>'
        + '<p class="notif-empty-note">Orders, messages and new customers will appear here.</p>'
        + '</div>';
    }

    function render(items) {
      if (!items || !items.length) { list.innerHTML = emptyHtml(); return; }
      list.innerHTML = items.map(function (n) {
        return '<a class="notif-item ' + (n.unread ? 'is-unread' : '') + '" href="' + esc(n.url) + '" data-type="' + esc(n.type) + '" data-id="' + n.id + '">'
          + '<span class="notif-ico t-' + esc(n.type) + '" aria-hidden="true">' + (NOTIF_ICONS[n.type] || '') + '</span>'
          + '<span class="notif-main">'
          + '<span class="notif-title">' + esc(n.title) + '</span>'
          + (n.body ? '<span class="notif-body">' + esc(n.body) + '</span>' : '')
          + '<span class="notif-meta"><time>' + esc(n.time) + '</time>' + (n.unread ? '<span class="notif-dot"></span>' : '') + '</span>'
          + '</span>'
          + '<svg class="notif-go" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m9 6 6 6-6 6"/></svg>'
          + '</a>';
      }).join('');
      applyFilter();
    }

    function fetchLatest() {
      return $.getJSON(urlIndex).done(function (res) {
        var prev = parseInt(root.getAttribute('data-unread') || '0', 10);
        var next = Number(res.unread || 0);
        setCount(next, next > prev);
        if (next > prev) ring();
        var sig = next + ':' + (res.items || []).map(function (n) { return n.id + (n.unread ? 'u' : ''); }).join(',');
        if (sig !== signature) {
          signature = sig;
          render(res.items || []);
        }
      });
    }

    function open() {
      root.classList.add('is-open');
      panel.setAttribute('aria-hidden', 'false');
      bell.setAttribute('aria-expanded', 'true');
      fetchLatest();
    }
    function close() {
      root.classList.remove('is-open');
      panel.setAttribute('aria-hidden', 'true');
      bell.setAttribute('aria-expanded', 'false');
    }

    bell.addEventListener('click', function (e) {
      e.stopPropagation();
      root.classList.contains('is-open') ? close() : open();
    });

    panel.addEventListener('click', function (e) { e.stopPropagation(); });

    document.addEventListener('click', function () {
      if (root.classList.contains('is-open')) close();
    });
    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape' && root.classList.contains('is-open')) close();
    });

    if (filters) {
      filters.addEventListener('click', function (e) {
        var btn = e.target.closest('.notif-filter');
        if (!btn) return;
        filter = btn.getAttribute('data-filter');
        filters.querySelectorAll('.notif-filter').forEach(function (b) {
          var on = b === btn;
          b.classList.toggle('is-active', on);
          b.setAttribute('aria-selected', on ? 'true' : 'false');
        });
        applyFilter();
      });
    }

    if (markAll) {
      markAll.addEventListener('click', function () {
        markAll.disabled = true;
        $.ajax({ url: urlMarkAll, type: 'POST', headers: { 'X-CSRF-TOKEN': CSRF, 'Accept': 'application/json' } })
          .done(function (res) {
            setCount(0, false);
            list.querySelectorAll('.notif-item').forEach(function (el) { el.classList.remove('is-unread'); });
            list.querySelectorAll('.notif-dot').forEach(function (d) { d.remove(); });
            window.hbToast(res.message || 'All caught up.');
            fetchLatest();
          })
          .fail(function () { window.hbToast('Could not mark notifications as read.'); markAll.disabled = false; });
      });
    }

    setCount(parseInt(root.getAttribute('data-unread') || '0', 10), false);
    setInterval(fetchLatest, 45000);
  }

  /* ---------- overview range switcher ----------
     The server owns every figure: switching range asks /admin/overview/data
     for the whole period-scoped payload and swaps it in place. */
  function applyOverview(payload) {
    if (payload.charts) {
      Object.keys(payload.charts).forEach(function (k) { CHART[k] = payload.charts[k]; });
    }

    var s = payload.stats || {};
    var range = payload.range || {};

    function paintStat(key, value) {
      document.querySelectorAll('[data-stat="' + key + '"]').forEach(function (el) {
        var prev = parseFloat(el.getAttribute('data-count'));
        el.setAttribute('data-count', value);
        // only animate a genuine change; a re-render of the same number just settles it
        if (isNaN(prev) || Math.round(prev) !== Math.round(value)) {
          countUp(el);
        } else {
          el.textContent = formatINR(value);
        }
      });
    }

    paintStat('orders', s.orders || 0);
    paintStat('customers', s.customers || 0);
    paintStat('aov', s.aov || 0);
    paintStat('pieces', s.pieces || 0);

    var revenue = document.getElementById('kpiRevenue');
    if (revenue) {
      var prev = parseFloat(revenue.getAttribute('data-count'));
      revenue.setAttribute('data-count', s.revenue || 0);
      if (isNaN(prev) || prev !== s.revenue) { countUp(revenue); } else { revenue.textContent = formatINR(s.revenue || 0); }
    }

    var label = document.getElementById('kpiRevenueLabel');
    if (label) label.textContent = 'Total revenue · ' + (range.label || '');

    var compare = document.getElementById('kpiRevenueCompare');
    if (compare) {
      compare.textContent = 'vs previous ' + (range.label || '') + ' ·';
      compare.hidden = !(payload.deltas && payload.deltas.revenue);
    }

    var inline = document.getElementById('kpiOrdersInline');
    if (inline) {
      var n = s.orders || 0;
      inline.textContent = formatINR(n) + (n === 1 ? ' order placed' : ' orders placed');
    }

    var aovMini = document.getElementById('kpiAov');
    if (aovMini) aovMini.textContent = '৳' + formatINR(s.aov || 0);

    var repeat = document.getElementById('kpiRepeat');
    if (repeat) repeat.textContent = s.repeat || 0;

    var ordersLabel = document.querySelector('[data-stat-label="orders"]');
    if (ordersLabel) ordersLabel.textContent = 'Orders ' + (range.short || '');

    document.querySelectorAll('[data-range-word]').forEach(function (el) {
      el.textContent = range.label || '';
    });

    // deltas are pre-rendered server-side so the arrow markup only lives in Blade
    if (payload.deltas) {
      Object.keys(payload.deltas).forEach(function (key) {
        document.querySelectorAll('[data-delta-slot="' + key + '"]').forEach(function (el) {
          el.innerHTML = payload.deltas[key] || '';
        });
      });
    }

    if (payload.donut) {
      var region = document.getElementById('donutRegion');
      if (region) {
        region.innerHTML = payload.donut;
        // the partial ships an empty svg, so paint it from the fresh figures
        renderDonut(payload.donutState || []);
      }
    }

    if (payload.top) {
      var topRegion = document.getElementById('topRegion');
      if (topRegion) topRegion.innerHTML = payload.top;
    }

    renderChart(payload.period || '7D');
    renderHeroSpark(payload.spark || []);
  }

  function initRangeSwitch() {
    var seg = document.getElementById('periodSeg');
    if (!seg) return;

    var url = window.__OVERVIEW_URL__;
    var busy = false;

    seg.addEventListener('click', function (e) {
      var btn = e.target.closest('button[data-period]');
      if (!btn || busy) return;
      var period = btn.getAttribute('data-period');
      if (btn.classList.contains('is-active')) return;

      seg.querySelectorAll('button').forEach(function (b) {
        b.classList.remove('is-active');
        b.setAttribute('aria-selected', 'false');
      });
      btn.classList.add('is-active');
      btn.setAttribute('aria-selected', 'true');

      // the chart can move immediately; the rest follows when the server answers
      if (CHART[period]) renderChart(period);

      if (!url) return;

      busy = true;
      seg.classList.add('is-busy');

      $.getJSON(url + '?period=' + encodeURIComponent(period))
        .done(function (payload) {
          applyOverview(payload);
          var next = window.location.pathname + '?period=' + encodeURIComponent(period);
          history.replaceState({}, '', next);
        })
        .fail(function () {
          window.hbToast('Could not load that range. Try again.');
          seg.querySelectorAll('button').forEach(function (b) {
            var on = b.getAttribute('data-period') === (window.__PERIOD__ || '7D');
            b.classList.toggle('is-active', on);
            b.setAttribute('aria-selected', on ? 'true' : 'false');
          });
          if (CHART[window.__PERIOD__]) renderChart(window.__PERIOD__);
        })
        .always(function () {
          busy = false;
          seg.classList.remove('is-busy');
        });
    });
  }

  document.addEventListener('DOMContentLoaded', function () {
    // reveal + stagger
    var reveals = document.querySelectorAll('[data-reveal]');
    reveals.forEach(function (el, i) {
      el.style.animationDelay = ((i % 5) * 70) + 'ms';
    });
    if ('IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        entries.forEach(function (en) {
          if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); }
        });
      }, { threshold: 0.12 });
      reveals.forEach(function (el) { io.observe(el); });
    } else {
      reveals.forEach(function (el) { el.classList.add('in'); });
    }
    // safety: ensure content is visible even if the observer never fires
    setTimeout(function () { reveals.forEach(function (el) { el.classList.add('in'); }); }, 1100);

    renderChart(window.__PERIOD__ || '7D');
    renderHeroSpark();
    renderDonut();
    initRangeSwitch();
    initTooltip();
    initPalette();
    initNotifications();

    setTimeout(function () {
      document.querySelectorAll('[data-count]').forEach(countUp);
    }, 250);

    // sidebar collapse
    var collapseBtn = document.getElementById('collapseBtn');
    if (collapseBtn) collapseBtn.addEventListener('click', function () {
      document.body.classList.toggle('is-collapsed');
    });

    // collapsible settings group
    var settingsToggle = document.getElementById('settingsToggle');
    if (settingsToggle) settingsToggle.addEventListener('click', function () {
      var group = settingsToggle.closest('.nav-group--collapsible');
      var collapsed = group.getAttribute('data-collapsed') !== 'true';
      group.setAttribute('data-collapsed', collapsed ? 'true' : 'false');
      settingsToggle.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
    });

    // collapsed-rail tooltip (avoids clipping inside the sidebar)
    var railTip = document.createElement('div');
    railTip.className = 'rail-tip';
    document.body.appendChild(railTip);
    document.querySelectorAll('.nav-item').forEach(function (item) {
      item.addEventListener('mouseenter', function () {
        if (!document.body.classList.contains('is-collapsed')) return;
        var r = item.getBoundingClientRect();
        railTip.textContent = item.getAttribute('data-tip') || '';
        railTip.style.left = (r.right + 12) + 'px';
        railTip.style.top = (r.top + r.height / 2) + 'px';
        railTip.classList.add('show');
      });
      item.addEventListener('mouseleave', function () { railTip.classList.remove('show'); });
    });

    // mobile nav
    var menuBtn = document.getElementById('menuBtn');
    var overlay = document.getElementById('overlay');
    if (menuBtn) menuBtn.addEventListener('click', function () {
      document.body.classList.remove('is-collapsed');
      document.body.classList.add('nav-open');
    });
    if (overlay) overlay.addEventListener('click', function () { document.body.classList.remove('nav-open'); });

    // keep layout sane when crossing the drawer breakpoint
    window.addEventListener('resize', function () {
      if (window.innerWidth <= 900) {
        document.body.classList.remove('is-collapsed');
        document.body.classList.remove('nav-open');
        railTip.classList.remove('show');
      }
    });

    // nav active + toast (placeholder links only; real routes navigate)
    document.querySelectorAll('.nav-item').forEach(function (item) {
      item.addEventListener('click', function (e) {
        if (item.hasAttribute('data-link')) {
          document.body.classList.remove('nav-open');
          return;
        }
        e.preventDefault();
        document.querySelectorAll('.nav-item').forEach(function (n) { n.classList.remove('is-active'); });
        item.classList.add('is-active');
        document.body.classList.remove('nav-open');
        var label = item.querySelector('.nav-label');
        if (label) window.hbToast('Opening ' + label.textContent);
      });
    });

    // topbar actions
    var addBtn = document.getElementById('addBtn');
    if (addBtn) addBtn.addEventListener('click', function () { window.hbToast('New product composer opened'); });
    document.querySelectorAll('.row-act').forEach(function (b) {
      b.addEventListener('click', function () {
        var id = b.closest('tr').querySelector('.oid');
        window.hbToast('Opening order ' + (id ? id.textContent : ''));
      });
    });
  });
})();
