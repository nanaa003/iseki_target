import Swup from 'swup';
import SwupHeadPlugin from '@swup/head-plugin';

/* =====================================================
   ISEKI TARGET — POWERPOINT PAGE TRANSITION ENGINE
   ===================================================== */

/* ─── TRANSITION MAP ──────────────────────────────── */
var TR_CONFIG = {
    'fade':             { dur: 380 },
    'push-left':        { dur: 520 },
    'push-right':       { dur: 520 },
    'cube-left':        { dur: 650 },
    'cube-right':       { dur: 650 },
    'flip':             { dur: 560 },
    'wipe-up':          { dur: 620 },
    'reveal':           { dur: 520 },
    'curtain':          { dur: 580 },
    'curtain-reverse':  { dur: 580 },
    'glitch':           { dur: 500 },
    'shred':            { dur: 480 },
    'perspective':      { dur: 550 },
    'zoom-rotate':      { dur: 620 },
};

/* ─── RANDOM PICKER ──────────────────────────────── */
function pickRandom(arr) {
    return arr[Math.floor(Math.random() * arr.length)];
}

/* ─── ROUTE → TRANSITION POOLS ───────────────────── */
var TR_POOLS = {
    'dashboard→produksi': ['push-left', 'cube-left', 'curtain', 'shred', 'zoom-rotate', 'perspective', 'reveal'],
    'produksi→show':      ['cube-left', 'push-left', 'perspective', 'zoom-rotate', 'curtain', 'reveal'],
    'show→produksi':      ['cube-right', 'curtain-reverse', 'shred', 'push-right', 'glitch'],
    'produksi→dashboard': ['wipe-up', 'push-right', 'glitch', 'perspective', 'curtain-reverse', 'flip'],
    'show→dashboard':     ['flip', 'perspective', 'glitch', 'curtain-reverse', 'zoom-rotate'],
    '→dashboard':         ['push-right', 'wipe-up', 'flip', 'curtain'],
    '→produksi':          ['reveal', 'push-left', 'perspective', 'zoom-rotate', 'curtain'],
    '→show':              ['cube-left', 'push-left', 'curtain'],
    '__default__':        ['fade'],
};

function getPageType(url) {
    if (/\/produksi\/\d+/.test(url))  return 'show';
    if (/\/produksi/.test(url))       return 'produksi';
    if (/\/dashboard/.test(url))      return 'dashboard';
    return 'other';
}

function pickTransition(fromUrl, toUrl) {
    var from = getPageType(fromUrl);
    var to   = getPageType(toUrl);
    var key  = from + '→' + to;
    var pool = TR_POOLS[key] || TR_POOLS['→' + to] || TR_POOLS['__default__'];
    return pickRandom(pool);
}

/* ─── SNAPSHOT CAPTURE ────────────────────────────── */
function captureSnapshot() {
    var el = document.getElementById('swup-content');
    if (!el) return null;

    var copy = $__clone(el);
    copy.id  = 'swup-snapshot';

    document.body.appendChild(copy);
    return copy;
}

function $__clone(el) {
    var rect = el.getBoundingClientRect();
    var clone = el.cloneNode(true);
    clone.className = '';
    clone.style.cssText = [
        'position: fixed',
        'top: '    + Math.round(rect.top)    + 'px',
        'left: '   + Math.round(rect.left)   + 'px',
        'width: '  + Math.round(rect.width)  + 'px',
        'height: ' + Math.round(rect.height) + 'px',
        'z-index: 9990',
        'overflow: hidden',
        'pointer-events: none',
        'background: #f8f9fa',
        'margin: 0',
        'padding: 0',
        'box-shadow: none',
        'border: none',
    ].join('; ');
    return clone;
}

function removeSnapshot() {
    var snap = document.getElementById('swup-snapshot');
    if (snap) snap.remove();
}

/* ─── PROGRESS BAR ────────────────────────────────── */
function buildProgressBar() {
    if (document.getElementById('swup-progress-bar')) return;
    var bar = document.createElement('div');
    bar.id = 'swup-progress-bar';
    document.body.appendChild(bar);
}

function startProgress(timers) {
    var bar = document.getElementById('swup-progress-bar');
    if (!bar) return;
    bar.style.cssText = 'width:0%; opacity:1; transition:none;';
    timers.push(setTimeout(function () {
        bar.style.cssText = 'width:65%; opacity:1; transition:width 0.5s ease;';
    }, 20));
}

function doneProgress(timers) {
    var bar = document.getElementById('swup-progress-bar');
    if (!bar) return;
    bar.style.cssText = 'width:100%; opacity:1; transition:width 0.2s ease;';
    timers.push(setTimeout(function () {
        bar.style.cssText = 'width:100%; opacity:0; transition:opacity 0.35s ease;';
    }, 300));
}

/* ─── SCRIPT DEDUP ────────────────────────────────── */
var _executedScripts = new WeakSet();

function executePageScripts() {
    var content = document.getElementById('swup-content');
    if (!content) return;
    content.querySelectorAll('script').forEach(function (oldScript) {
        if (_executedScripts.has(oldScript)) return;
        _executedScripts.add(oldScript);

        var newScript = document.createElement('script');
        if (oldScript.src) {
            newScript.src = oldScript.src;
        } else {
            newScript.textContent = oldScript.textContent;
        }
        oldScript.parentNode.replaceChild(newScript, oldScript);
    });
}

/* ─── REINIT HELPERS ──────────────────────────────── */
var ENTRANCE_CLASSES = [
    'entrance-bounce','entrance-slide','entrance-zoom','entrance-fade',
    'entrance-flip','entrance-left','entrance-rotate','entrance-light',
    'entrance-scaleUp','entrance-dropIn','entrance-elastic','entrance-spinIn',
    'entrance-swing','entrance-blurIn','entrance-floatUp','entrance-foldIn',
    'cnt-enter-curtain','cnt-enter-glitch','cnt-enter-shred',
    'cnt-enter-perspective','cnt-enter-zoom-rotate',
];

function reinitComponents() {
    document.querySelectorAll('.stagger-auto').forEach(function (el) {
        var type = el.dataset.stagger || 'bounce';
        el.classList.add('stagger-' + type);
    });
    document.querySelectorAll('.content-header .row').forEach(function (el) {
        el.classList.add('header-stagger');
    });
    document.querySelectorAll('.modal[data-swup-moved]').forEach(function (m) { m.remove(); });
    document.querySelectorAll('#swup-content .modal').forEach(function (m) {
        m.setAttribute('data-swup-moved', '');
        document.body.appendChild(m);
        try {
            if (window.bootstrap && window.bootstrap.Modal) {
                window.bootstrap.Modal.getOrCreateInstance(m);
            }
        } catch (_) {}
    });
}

function resetBodyState() {
    document.body.classList.remove('is-transitioning');
    document.body.style.overflow = '';
}

/* ─── TRANSITION STATE ────────────────────────────── */
var _visitId = 0;
var _state = {
    type:         'fade',
    snapshot:     null,
    exitDone:     false,
    contentReady: false,
    visitId:      0,
    timers:       [],
};

function clearAllTimers() {
    _state.timers.forEach(function (t) { clearTimeout(t); });
    _state.timers = [];
}

function abortCurrentTransition() {
    clearAllTimers();
    removeSnapshot();
    _state.snapshot     = null;
    _state.exitDone     = false;
    _state.contentReady = false;
    resetBodyState();
    var content = document.getElementById('swup-content');
    if (content) content.style.opacity = '';
}

function tryEnter() {
    if (_state.visitId !== _visitId) return;
    if (!_state.exitDone || !_state.contentReady) return;

    var content = document.getElementById('swup-content');
    if (!content) { abortCurrentTransition(); return; }

    removeSnapshot();
    _state.snapshot = null;

    ENTRANCE_CLASSES.forEach(function (c) { content.classList.remove(c); });
    content.className = content.className.replace(/cnt-enter-\S+/g, '').trim();
    content.style.opacity = '';

    void content.offsetWidth;
    content.classList.add('cnt-enter-' + _state.type);

    resetBodyState();
    doneProgress(_state.timers);

    var cfg = TR_CONFIG[_state.type] || TR_CONFIG['fade'];
    _state.timers.push(setTimeout(function () {
        if (_state.visitId !== _visitId) return;
        if (content) content.classList.remove('cnt-enter-' + _state.type);
    }, cfg.dur + 100));

    _state.exitDone     = false;
    _state.contentReady = false;
}

/* ─── BOOT ────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function () {
    buildProgressBar();
    reinitComponents();

    try {
        window._swup = new Swup({
            containers: ['#swup-content'],
            plugins: [new SwupHeadPlugin({ awaitAssets: true })],
            animateHistoryBrowsing: true,
        });

        if (window._swup && window._swup.hooks && typeof window._swup.hooks.on === 'function') {

            window._swup.hooks.on('visit:start', function (visit) {
                if (_state.exitDone === false && _state.snapshot !== null) {
                    abortCurrentTransition();
                }

                _visitId++;
                var fromUrl = window.location.href;
                var toUrl   = (visit && visit.to && visit.to.url) ? visit.to.url : '';

                _state.type         = pickTransition(fromUrl, toUrl);
                _state.exitDone     = false;
                _state.contentReady = false;
                _state.visitId      = _visitId;
                _state.timers       = [];

                startProgress(_state.timers);
                document.body.classList.add('is-transitioning');
                document.body.style.overflow = 'hidden';

                _state.snapshot = captureSnapshot();

                var content = document.getElementById('swup-content');
                if (content) content.style.opacity = '0';

                if (_state.snapshot) {
                    void _state.snapshot.offsetWidth;
                    _state.snapshot.classList.add('snap-exit-' + _state.type);

                    var cfg = TR_CONFIG[_state.type] || TR_CONFIG['fade'];
                    _state.timers.push(setTimeout(function () {
                        if (_state.visitId !== _visitId) return;
                        _state.exitDone = true;
                        tryEnter();
                    }, cfg.dur));
                } else {
                    _state.exitDone = true;
                    tryEnter();
                }
            });

            window._swup.hooks.on('content:replace', function () {
                if (_state.visitId !== _visitId) return;
                reinitComponents();
                executePageScripts();
                _state.contentReady = true;
                tryEnter();
            });

            window._swup.hooks.on('visit:end', function () {
                removeSnapshot();
                resetBodyState();
                var content = document.getElementById('swup-content');
                if (content) content.style.opacity = '';
            });
        }

    } catch (e) {
        console.warn('Swup init failed:', e);
        resetBodyState();
        var content = document.getElementById('swup-content');
        if (content) content.style.opacity = '';
    }
});