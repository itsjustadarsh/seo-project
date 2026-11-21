/**
 * SoleQuest — live shoe filters (client-side, data-attribute driven)
 * Every card carries its specs as data-* attributes; filters, sorting and
 * counts are computed instantly in the browser and mirrored to the URL.
 */
(function () {
    'use strict';

    var root = document.getElementById('shop');
    if (!root) return;
    var grid = document.getElementById('shoe-grid');
    var cards = Array.prototype.slice.call(grid.querySelectorAll('.shoe-card'));
    var panel = document.getElementById('filters');
    var countEl = document.getElementById('results-count');
    var activeEl = document.getElementById('active-filters');
    var emptyEl = document.getElementById('shop-empty');
    var sortEl = document.getElementById('f-sort');
    var qEl = document.getElementById('f-q');
    var ranges = Array.prototype.slice.call(panel.querySelectorAll('input[type="range"]'));
    var chipGroups = Array.prototype.slice.call(panel.querySelectorAll('[data-filter-group]'));
    var locked = (root.getAttribute('data-locked') || '').split(':'); // e.g. "activity:gym"

    var labels = {
        cushion: { '1': 'Minimal', '2': 'Light', '3': 'Moderate', '4': 'High', '5': 'Maximum' }
    };

    var data = cards.map(function (c, i) {
        var d = c.dataset;
        return {
            el: c, idx: i,
            title: (d.title || '').toLowerCase(),
            brand: d.brand || '',
            activities: (d.activities || '').split(' ').filter(Boolean),
            price: +d.price || 0, weight: +d.weight || 0, drop: +d.drop || 0, stack: +d.stack || 0,
            rating: +d.rating || 0, value: +d.value || 0, cushion: d.cushion || '', support: (d.support || '').toLowerCase(),
            type: d.type || '', date: +d.date || 0
        };
    });

    function getState() {
        var s = { chips: {}, ranges: {}, q: qEl ? qEl.value.trim().toLowerCase() : '', sort: sortEl ? sortEl.value : 'rating' };
        chipGroups.forEach(function (g) {
            var key = g.getAttribute('data-filter-group');
            s.chips[key] = Array.prototype.slice.call(g.querySelectorAll('.chip[aria-pressed="true"]')).map(function (c) { return c.getAttribute('data-value'); });
        });
        ranges.forEach(function (r) {
            s.ranges[r.name] = { v: +r.value, max: +r.max, min: +r.min };
        });
        return s;
    }

    function matches(item, s, skipKey) {
        if (s.q && item.title.indexOf(s.q) === -1) return false;
        for (var key in s.chips) {
            if (key === skipKey) continue;
            var vals = s.chips[key];
            if (!vals.length) continue;
            if (key === 'activity' && !vals.some(function (v) { return item.activities.indexOf(v) !== -1; })) return false;
            if (key === 'brand' && vals.indexOf(item.brand) === -1) return false;
            if (key === 'cushion' && vals.indexOf(item.cushion) === -1) return false;
            if (key === 'support' && vals.indexOf(item.support) === -1) return false;
            if (key === 'type' && vals.indexOf(item.type) === -1) return false;
        }
        for (var rk in s.ranges) {
            var r = s.ranges[rk];
            if (r.v >= r.max) continue; // untouched = no limit
            if (item[rk] && item[rk] > r.v) return false;
        }
        return true;
    }

    var sorters = {
        rating: function (a, b) { return b.rating - a.rating; },
        value: function (a, b) { return b.value - a.value; },
        'price-low': function (a, b) { return a.price - b.price; },
        'price-high': function (a, b) { return b.price - a.price; },
        lightest: function (a, b) { return a.weight - b.weight; },
        cushion: function (a, b) { return b.stack - a.stack; },
        newest: function (a, b) { return b.date - a.date; },
        title: function (a, b) { return a.title < b.title ? -1 : 1; }
    };

    function fmtRange(r) {
        var unit = r.getAttribute('data-unit') || '';
        var pre = r.getAttribute('data-prefix') || '';
        var out = r.parentElement.querySelector('output');
        var any = +r.value >= +r.max;
        if (out) out.textContent = any ? 'Any' : (pre + Number(r.value).toLocaleString('en-IN') + unit);
        var pct = ((r.value - r.min) / (r.max - r.min)) * 100;
        r.style.setProperty('--fill', pct + '%');
    }

    function apply(push) {
        var s = getState();
        var shown = data.filter(function (it) { return matches(it, s); });
        var order = shown.slice().sort(sorters[s.sort] || sorters.rating);

        // Re-order DOM with a FLIP animation
        var first = new Map();
        order.forEach(function (it) { if (!it.el.classList.contains('is-hidden')) first.set(it.el, it.el.getBoundingClientRect()); });
        data.forEach(function (it) { it.el.classList.add('is-hidden'); });
        order.forEach(function (it) { it.el.classList.remove('is-hidden'); grid.appendChild(it.el); });
        if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches && order.length < 60) {
            order.forEach(function (it) {
                var f = first.get(it.el);
                var l = it.el.getBoundingClientRect();
                if (f) {
                    var dx = f.left - l.left, dy = f.top - l.top;
                    if (dx || dy) it.el.animate([{ transform: 'translate(' + dx + 'px,' + dy + 'px)' }, { transform: 'none' }], { duration: 450, easing: 'cubic-bezier(.16,1,.3,1)' });
                } else {
                    it.el.animate([{ opacity: 0, transform: 'scale(.96)' }, { opacity: 1, transform: 'none' }], { duration: 350, easing: 'ease-out' });
                }
            });
        }

        if (countEl) countEl.textContent = order.length;
        if (emptyEl) emptyEl.hidden = order.length > 0;

        // Facet counts: how many would match if this chip were (also) selected
        chipGroups.forEach(function (g) {
            var key = g.getAttribute('data-filter-group');
            Array.prototype.forEach.call(g.querySelectorAll('.chip'), function (chip) {
                var v = chip.getAttribute('data-value');
                var n = data.filter(function (it) {
                    if (!matches(it, s, key)) return false;
                    if (key === 'activity') return it.activities.indexOf(v) !== -1;
                    if (key === 'brand') return it.brand === v;
                    if (key === 'cushion') return it.cushion === v;
                    if (key === 'support') return it.support === v;
                    if (key === 'type') return it.type === v;
                    return true;
                }).length;
                var c = chip.querySelector('.chip__count');
                if (c) c.textContent = n;
                chip.style.opacity = (n === 0 && chip.getAttribute('aria-pressed') !== 'true') ? '.4' : '';
            });
        });

        ranges.forEach(fmtRange);
        renderActive(s);
        if (push) syncUrl(s);
    }

    function renderActive(s) {
        if (!activeEl) return;
        activeEl.innerHTML = '';
        var add = function (label, fn) {
            var b = document.createElement('button');
            b.type = 'button';
            b.innerHTML = label + ' <span aria-hidden="true">×</span>';
            b.setAttribute('aria-label', 'Remove filter ' + label);
            b.addEventListener('click', function () { fn(); apply(true); });
            activeEl.appendChild(b);
        };
        chipGroups.forEach(function (g) {
            Array.prototype.forEach.call(g.querySelectorAll('.chip[aria-pressed="true"]'), function (chip) {
                if (chip.hasAttribute('data-locked')) return;
                add(chip.getAttribute('data-label'), function () { chip.setAttribute('aria-pressed', 'false'); });
            });
        });
        ranges.forEach(function (r) {
            if (+r.value < +r.max) add(r.getAttribute('data-label') + ' ≤ ' + (r.getAttribute('data-prefix') || '') + Number(r.value).toLocaleString('en-IN') + (r.getAttribute('data-unit') || ''), function () { r.value = r.max; });
        });
        if (s.q) add('“' + s.q + '”', function () { qEl.value = ''; });
    }

    function syncUrl(s) {
        var p = new URLSearchParams();
        for (var k in s.chips) {
            var vals = s.chips[k].filter(function (v) { return !(locked[0] === k && locked[1] === v); });
            if (vals.length) p.set(k, vals.join(','));
        }
        ranges.forEach(function (r) { if (+r.value < +r.max) p.set(r.name, r.value); });
        if (s.q) p.set('q', s.q);
        if (s.sort && s.sort !== 'rating') p.set('sort', s.sort);
        var qs = p.toString();
        history.replaceState(null, '', location.pathname + (qs ? '?' + qs : ''));
    }

    function readUrl() {
        var p = new URLSearchParams(location.search);
        chipGroups.forEach(function (g) {
            var key = g.getAttribute('data-filter-group');
            var vals = (p.get(key) || '').split(',').filter(Boolean);
            Array.prototype.forEach.call(g.querySelectorAll('.chip'), function (chip) {
                var v = chip.getAttribute('data-value');
                var isLocked = locked[0] === key && locked[1] === v;
                if (isLocked) chip.setAttribute('data-locked', '');
                chip.setAttribute('aria-pressed', String(isLocked || vals.indexOf(v) !== -1));
            });
        });
        ranges.forEach(function (r) { if (p.get(r.name)) r.value = p.get(r.name); });
        if (qEl && p.get('q')) qEl.value = p.get('q');
        if (sortEl && p.get('sort')) sortEl.value = p.get('sort');
    }

    // Events
    panel.addEventListener('click', function (e) {
        var chip = e.target.closest('.chip');
        if (!chip || !panel.contains(chip)) return;
        if (chip.hasAttribute('data-locked')) return;
        chip.setAttribute('aria-pressed', String(chip.getAttribute('aria-pressed') !== 'true'));
        apply(true);
    });
    ranges.forEach(function (r) {
        r.addEventListener('input', function () { fmtRange(r); });
        r.addEventListener('change', function () { apply(true); });
    });
    var qTimer;
    if (qEl) qEl.addEventListener('input', function () { clearTimeout(qTimer); qTimer = setTimeout(function () { apply(true); }, 160); });
    if (sortEl) sortEl.addEventListener('change', function () { apply(true); });
    var reset = document.getElementById('filters-reset');
    if (reset) reset.addEventListener('click', function () {
        chipGroups.forEach(function (g) { Array.prototype.forEach.call(g.querySelectorAll('.chip:not([data-locked])'), function (c) { c.setAttribute('aria-pressed', 'false'); }); });
        ranges.forEach(function (r) { r.value = r.max; });
        if (qEl) qEl.value = '';
        apply(true);
    });
    Array.prototype.forEach.call(document.querySelectorAll('[data-filters-toggle]'), function (btn) {
        btn.addEventListener('click', function () {
            var open = !panel.classList.contains('is-open');
            panel.classList.toggle('is-open', open);
            document.body.classList.toggle('nav-open', open);
        });
    });

    readUrl();
    apply(false);
})();
