/**
 * SoleQuest 2.0 — interactions & motion
 * Header state, mobile nav, scroll reveal, counters, spotlight hover,
 * tabs, reading progress, auto table of contents, compare bar.
 */
(function () {
    'use strict';

    var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var $ = function (s, c) { return (c || document).querySelector(s); };
    var $$ = function (s, c) { return Array.prototype.slice.call((c || document).querySelectorAll(s)); };

    /* ---------- Header: glass on scroll, hide on scroll down ---------- */
    var header = $('#site-header');
    var lastY = window.scrollY;
    var ticking = false;
    function onScroll() {
        var y = window.scrollY;
        if (header) {
            header.classList.toggle('is-scrolled', y > 12);
            var navOpen = document.body.classList.contains('nav-open');
            header.classList.toggle('is-hidden', !navOpen && y > 400 && y > lastY + 4);
            if (y < lastY - 4) header.classList.remove('is-hidden');
        }
        updateProgress();
        lastY = y;
        ticking = false;
    }
    window.addEventListener('scroll', function () {
        if (!ticking) { requestAnimationFrame(onScroll); ticking = true; }
    }, { passive: true });

    /* ---------- Mobile nav ---------- */
    var toggle = $('#menu-toggle');
    var nav = $('#site-nav');
    function setNav(open) {
        if (!toggle || !nav) return;
        toggle.setAttribute('aria-expanded', String(open));
        nav.classList.toggle('site-nav--open', open);
        document.body.classList.toggle('nav-open', open);
    }
    if (toggle && nav) {
        toggle.addEventListener('click', function () { setNav(toggle.getAttribute('aria-expanded') !== 'true'); });
        document.addEventListener('keydown', function (e) { if (e.key === 'Escape') setNav(false); });
        $$('a', nav).forEach(function (a) { a.addEventListener('click', function () { setNav(false); }); });
    }

    /* ---------- Reveal on scroll ---------- */
    // Auto-stagger children of [data-stagger]
    $$('[data-stagger]').forEach(function (group) {
        var step = parseFloat(group.getAttribute('data-stagger')) || 0.06;
        Array.prototype.forEach.call(group.children, function (el, i) {
            if (!el.hasAttribute('data-reveal')) el.setAttribute('data-reveal', '');
            el.style.setProperty('--d', (Math.min(i, 10) * step).toFixed(2) + 's');
        });
    });

    var revealTargets = $$('[data-reveal], .score-ring, .field-compare, .sub-ratings, .board, .shoe-card__score');
    if ('IntersectionObserver' in window && !reduce) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) {
                    en.target.classList.add('is-visible');
                    io.unobserve(en.target);
                }
            });
        }, { rootMargin: '0px 0px -8% 0px', threshold: 0.12 });
        revealTargets.forEach(function (el) { io.observe(el); });
    } else {
        revealTargets.forEach(function (el) { el.classList.add('is-visible'); });
    }

    /* ---------- Count-up numbers ---------- */
    function animateCount(el) {
        var to = parseFloat(el.getAttribute('data-count'));
        if (isNaN(to)) return;
        var dec = parseInt(el.getAttribute('data-decimals') || '0', 10);
        var prefix = el.getAttribute('data-prefix') || '';
        var fmt = function (v) {
            var s = v.toFixed(dec);
            if (el.hasAttribute('data-grouping')) s = Number(s).toLocaleString('en-IN', { minimumFractionDigits: dec, maximumFractionDigits: dec });
            return prefix + s;
        };
        if (reduce) { el.textContent = fmt(to); return; }
        var dur = 1600, start = null;
        function frame(t) {
            if (!start) start = t;
            var p = Math.min(1, (t - start) / dur);
            var eased = 1 - Math.pow(1 - p, 4);
            el.textContent = fmt(to * eased);
            if (p < 1) requestAnimationFrame(frame);
        }
        requestAnimationFrame(frame);
    }
    var counters = $$('[data-count]');
    if ('IntersectionObserver' in window) {
        var cio = new IntersectionObserver(function (entries) {
            entries.forEach(function (en) {
                if (en.isIntersecting) { animateCount(en.target); cio.unobserve(en.target); }
            });
        }, { threshold: 0.4 });
        counters.forEach(function (c) { cio.observe(c); });
    } else {
        counters.forEach(animateCount);
    }

    /* ---------- Spotlight hover ---------- */
    if (!reduce && window.matchMedia('(hover: hover)').matches) {
        document.addEventListener('pointermove', function (e) {
            var card = e.target.closest && e.target.closest('.shoe-card, .activity-card');
            if (!card) return;
            var r = card.getBoundingClientRect();
            card.style.setProperty('--mx', (e.clientX - r.left) + 'px');
            card.style.setProperty('--my', (e.clientY - r.top) + 'px');
        }, { passive: true });

        // Hero stage parallax
        var stage = $('.hero-stage');
        if (stage) {
            var shoe = $('.hero-stage__shoe', stage);
            stage.parentElement.addEventListener('pointermove', function (e) {
                var r = stage.getBoundingClientRect();
                var dx = (e.clientX - (r.left + r.width / 2)) / r.width;
                var dy = (e.clientY - (r.top + r.height / 2)) / r.height;
                stage.style.transform = 'perspective(1000px) rotateY(' + (dx * 8).toFixed(2) + 'deg) rotateX(' + (-dy * 8).toFixed(2) + 'deg)';
                if (shoe) shoe.style.translate = (dx * 18).toFixed(1) + 'px ' + (dy * 12).toFixed(1) + 'px';
            });
            stage.parentElement.addEventListener('pointerleave', function () {
                stage.style.transform = '';
                if (shoe) shoe.style.translate = '';
            });
            stage.style.transition = 'transform .6s cubic-bezier(.16,1,.3,1)';
        }
    }

    /* ---------- Tabs (leaderboard) ---------- */
    $$('[role="tablist"]').forEach(function (list) {
        var tabs = $$('[role="tab"]', list);
        function select(tab) {
            tabs.forEach(function (t) {
                var on = t === tab;
                t.setAttribute('aria-selected', String(on));
                t.tabIndex = on ? 0 : -1;
                var panel = document.getElementById(t.getAttribute('aria-controls'));
                if (panel) {
                    panel.hidden = !on;
                    if (on) {
                        $$('.lb-row__bar i', panel).forEach(function (b) { b.classList.remove('is-in'); void b.offsetWidth; b.classList.add('is-in'); });
                    }
                }
            });
        }
        tabs.forEach(function (t, i) {
            t.addEventListener('click', function () { select(t); });
            t.addEventListener('keydown', function (e) {
                var k = e.key, n = null;
                if (k === 'ArrowDown' || k === 'ArrowRight') n = tabs[(i + 1) % tabs.length];
                if (k === 'ArrowUp' || k === 'ArrowLeft') n = tabs[(i - 1 + tabs.length) % tabs.length];
                if (n) { e.preventDefault(); n.focus(); select(n); }
            });
        });
        var first = tabs.filter(function (t) { return t.getAttribute('aria-selected') === 'true'; })[0] || tabs[0];
        if (first) select(first);
    });

    /* ---------- Reading progress ---------- */
    var progress = $('.read-progress');
    var article = $('[data-progress-target]');
    function updateProgress() {
        if (!progress || !article) return;
        var r = article.getBoundingClientRect();
        var total = r.height - window.innerHeight * 0.6;
        var p = Math.max(0, Math.min(1, -r.top / Math.max(1, total)));
        progress.style.transform = 'scaleX(' + p.toFixed(4) + ')';
    }

    /* ---------- Auto table of contents ---------- */
    var toc = $('[data-toc]');
    if (toc) {
        var heads = $$('.prose h2', document);
        if (heads.length >= 3) {
            var ol = document.createElement('ol');
            heads.forEach(function (h, i) {
                if (!h.id) h.id = 'section-' + (i + 1) + '-' + h.textContent.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '').slice(0, 40);
                var li = document.createElement('li');
                var a = document.createElement('a');
                a.href = '#' + h.id;
                a.textContent = h.textContent;
                li.appendChild(a);
                ol.appendChild(li);
            });
            toc.appendChild(ol);
            toc.hidden = false;
            if ('IntersectionObserver' in window) {
                var links = $$('a', toc);
                var tio = new IntersectionObserver(function (entries) {
                    entries.forEach(function (en) {
                        if (en.isIntersecting) {
                            links.forEach(function (l) { l.classList.toggle('is-active', l.getAttribute('href') === '#' + en.target.id); });
                        }
                    });
                }, { rootMargin: '0px 0px -70% 0px' });
                heads.forEach(function (h) { tio.observe(h); });
            }
        }
    }

    /* ---------- Compare bar ---------- */
    var selected = [];
    var bar = null;
    function updateBar() {
        if (!bar) return;
        $('#compare-count', bar).textContent = selected.length;
        bar.classList.toggle('compare-bar--visible', selected.length > 0);
        var go = $('#compare-go', bar);
        if (go) go.toggleAttribute('disabled', selected.length < 2);
    }
    document.addEventListener('change', function (e) {
        var cb = e.target;
        if (!cb.classList || !cb.classList.contains('compare-checkbox')) return;
        if (!bar) {
            bar = document.createElement('div');
            bar.className = 'compare-bar';
            bar.setAttribute('role', 'region');
            bar.setAttribute('aria-label', 'Compare shoes');
            bar.innerHTML = '<span class="compare-bar__count"><span id="compare-count">0</span> of 3 selected</span>' +
                '<button type="button" class="btn btn--outline btn--sm" id="compare-clear">Clear</button>' +
                '<button type="button" class="btn btn--accent btn--sm" id="compare-go" disabled>Compare <span class="arrow">→</span></button>';
            document.body.appendChild(bar);
            $('#compare-go', bar).addEventListener('click', function () {
                if (selected.length >= 2) window.location.href = solequest_ajax.home_url + '/compare/?shoes=' + selected.join(',');
            });
            $('#compare-clear', bar).addEventListener('click', function () {
                selected = [];
                $$('.compare-checkbox').forEach(function (c) { c.checked = false; });
                updateBar();
            });
        }
        if (cb.checked) {
            if (selected.length >= 3) { cb.checked = false; bar.animate && bar.animate([{ transform: 'translate(-50%,0) translateX(-6px)' }, { transform: 'translate(-50%,0) translateX(6px)' }, { transform: 'translate(-50%,0)' }], { duration: 250 }); return; }
            if (selected.indexOf(cb.value) === -1) selected.push(cb.value);
        } else {
            selected = selected.filter(function (s) { return s !== cb.value; });
        }
        updateBar();
    });

    onScroll();
})();
