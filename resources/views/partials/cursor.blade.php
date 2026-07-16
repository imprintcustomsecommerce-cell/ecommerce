{{--
    Custom animated cursor: an instant gold dot + a ring that trails with easing and
    swells over anything interactive. Deliberately limited to real pointer devices —
    it's hidden entirely on touch screens and when reduced motion is requested.
--}}
<style>
    /* Only fine-pointer devices get a custom cursor; touch users keep native behaviour. */
    @media (hover: hover) and (pointer: fine) {
        .ic-cursor-dot,
        .ic-cursor-ring {
            position: fixed;
            top: 0; left: 0;
            pointer-events: none;
            z-index: 99999;
            border-radius: 50%;
            will-change: transform;
            opacity: 0;
            transition: opacity .25s ease;
        }
        body.ic-cursor-ready .ic-cursor-dot,
        body.ic-cursor-ready .ic-cursor-ring { opacity: 1; }

        .ic-cursor-dot {
            width: 6px; height: 6px;
            margin: -3px 0 0 -3px;
            background: var(--gold);
            transition: opacity .25s ease, width .18s ease, height .18s ease, margin .18s ease;
        }
        .ic-cursor-ring {
            width: 34px; height: 34px;
            margin: -17px 0 0 -17px;
            border: 1.5px solid var(--gold);
            transition: opacity .25s ease,
                        width .25s cubic-bezier(.2,.9,.4,1.05),
                        height .25s cubic-bezier(.2,.9,.4,1.05),
                        margin .25s cubic-bezier(.2,.9,.4,1.05),
                        background .25s ease,
                        border-color .25s ease;
        }

        /* Over something clickable: ring swells and fills, dot tucks away inside it */
        .ic-cursor-ring.hot {
            width: 54px; height: 54px;
            margin: -27px 0 0 -27px;
            background: rgba(165,124,76,.16);
        }
        .ic-cursor-dot.hot { width: 0; height: 0; margin: 0; }

        /* Click feedback */
        .ic-cursor-ring.down {
            width: 26px; height: 26px;
            margin: -13px 0 0 -13px;
            background: rgba(165,124,76,.3);
        }

        html.ic-cursor-on, html.ic-cursor-on * { cursor: none !important; }
        /* ...but text fields keep their I-beam, otherwise typing feels broken. */
        html.ic-cursor-on input[type="text"],
        html.ic-cursor-on input[type="email"],
        html.ic-cursor-on input[type="tel"],
        html.ic-cursor-on input[type="url"],
        html.ic-cursor-on input[type="number"],
        html.ic-cursor-on input[type="search"],
        html.ic-cursor-on input[type="password"],
        html.ic-cursor-on textarea { cursor: auto !important; }
    }

    @media (prefers-reduced-motion: reduce) {
        .ic-cursor-dot, .ic-cursor-ring { display: none !important; }
    }
</style>

<div class="ic-cursor-ring" id="icCursorRing" aria-hidden="true"></div>
<div class="ic-cursor-dot" id="icCursorDot" aria-hidden="true"></div>

<script>
(function () {
    const fine = window.matchMedia('(hover: hover) and (pointer: fine)');
    const calm = window.matchMedia('(prefers-reduced-motion: reduce)');
    if (!fine.matches || calm.matches) return;

    const dot = document.getElementById('icCursorDot');
    const ring = document.getElementById('icCursorRing');
    if (!dot || !ring) return;

    document.documentElement.classList.add('ic-cursor-on');

    // Anything a visitor can act on gets the swell treatment.
    const HOT = 'a,button,input,textarea,select,label,summary,[role="button"],[onclick],' +
                '.product-card,.qv-btn,.add-cart-btn,.wishlist-btn,.filter-btn,.tab-btn,' +
                '.rw-item,.pd-thumb,.qv-thumb,.pd-nav,.rw-nav,.ctab,.nav-item';

    let mx = window.innerWidth / 2, my = window.innerHeight / 2;
    let rx = mx, ry = my, seen = false;

    window.addEventListener('mousemove', e => {
        mx = e.clientX; my = e.clientY;
        if (!seen) { // snap the ring on first sight so it doesn't fly in from the corner
            seen = true; rx = mx; ry = my;
            document.body.classList.add('ic-cursor-ready');
        }
    }, { passive: true });

    window.addEventListener('mouseover', e => {
        const hot = e.target instanceof Element && e.target.closest(HOT);
        ring.classList.toggle('hot', !!hot);
        dot.classList.toggle('hot', !!hot);
    }, { passive: true });

    window.addEventListener('mousedown', () => ring.classList.add('down'), { passive: true });
    window.addEventListener('mouseup', () => ring.classList.remove('down'), { passive: true });
    document.addEventListener('mouseleave', () => document.body.classList.remove('ic-cursor-ready'));
    document.addEventListener('mouseenter', () => document.body.classList.add('ic-cursor-ready'));

    (function frame() {
        rx += (mx - rx) * 0.18; // lerp = the ring lags slightly behind the dot
        ry += (my - ry) * 0.18;
        dot.style.transform = `translate(${mx}px, ${my}px)`;
        ring.style.transform = `translate(${rx}px, ${ry}px)`;
        requestAnimationFrame(frame);
    })();
})();
</script>
