/**
 * Nasi Cekot — Scrollytelling Engine
 * - Chapter Auto-Play with IntersectionObserver (~85vh compact triggers, 1 scroll per chapter)
 * - Chapter 1 auto-plays automatically on page load
 * - Label & description revealed ONLY after chapter frame animation finishes
 * - Letter-by-letter Fraunces typography choreography (stagger 40ms, cubic-bezier(.16,1,.3,1))
 * - Native Scroll Driver (passive: true, ZERO scroll hijacking, no preventDefault)
 * - Ultra-HD Canvas Rendering (Retina DPR, integer rounding, high smoothing)
 * - Interactive Clickable Chapter Stepper (01-06 indicators with min 44px touch target)
 * - 3D Tilt interactive cards in the final chapter ("PILIH")
 * - Centered scroll hint & slim bottom gradient progress bar
 */

export function initKatalogScroller() {
    const configEl = document.getElementById('nc-scroller-config');
    if (!configEl) return;

    let config;
    try {
        config = JSON.parse(configEl.textContent || '{}');
    } catch {
        return;
    }

    const navbar = document.getElementById('nc-navbar');
    const track = document.getElementById('cerita') || document.getElementById('nc-story-track') || document.querySelector('.nc-story-track');
    const sticky = document.getElementById('nc-story-sticky');
    const canvas = document.getElementById('nc-frame-canvas');
    const wordStage = document.getElementById('nc-giant-word-stage');
    const metaContainer = document.getElementById('nc-chapter-meta');
    const labelEl = document.getElementById('nc-chapter-label');
    const copyEl = document.getElementById('nc-chapter-copy');
    const progressFill = document.getElementById('nc-progress-fill');
    const scrollHint = document.getElementById('nc-scroll-hint');
    const pilihStage = document.getElementById('nc-pilih-stage');
    const particlesLayer = document.getElementById('nc-particles-layer');
    const stepPrevBtn = document.getElementById('nc-step-prev');
    const stepNextBtn = document.getElementById('nc-step-next');
    const stepperIndicator = document.getElementById('nc-stepper-indicator');
    const chapterNavBtns = document.querySelectorAll('[data-chapter-btn]');
    const sentinels = document.querySelectorAll('[data-chapter-sentinel]');

    const chapters = Array.isArray(config.chapters) ? config.chapters : [];

    function isDesktopMode() {
        return window.innerWidth >= 768 && Boolean(config.hasDesktop);
    }

    const frameUrls = (isDesktopMode() && config.desktopFrames && config.desktopFrames.length > 0)
        ? config.desktopFrames
        : (config.mobileFrames || config.desktopFrames || []);

    if (!track || !sticky || !canvas || frameUrls.length === 0 || chapters.length === 0) {
        document.documentElement.classList.add('nc-is-static');
        return;
    }

    document.documentElement.classList.remove('nc-is-static');

    // 1. Navbar Visibility (always visible at top so Lacak & menu links are immediately reachable)
    if (navbar) {
        navbar.classList.add('is-visible');
    }

    // Smooth Anchor Scroll
    document.querySelectorAll('a[href^="#"]').forEach((anchor) => {
        anchor.addEventListener('click', (e) => {
            const href = anchor.getAttribute('href');
            if (!href || href === '#') return;
            const target = document.querySelector(href);
            if (!target) return;
            e.preventDefault();
            const top = target.getBoundingClientRect().top + window.scrollY - 72;
            window.scrollTo({
                top: Math.max(0, top),
                behavior: 'smooth',
            });
        });
    });

    // 2. Magnetic Buttons
    const canHover = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    if (canHover) {
        document.querySelectorAll('[data-magnetic]').forEach((btn) => {
            btn.addEventListener('pointermove', (e) => {
                const rect = btn.getBoundingClientRect();
                const dx = (e.clientX - (rect.left + rect.width / 2)) * 0.18;
                const dy = (e.clientY - (rect.top + rect.height / 2)) * 0.18;
                const clampedX = Math.max(-6, Math.min(6, dx));
                const clampedY = Math.max(-5, Math.min(5, dy));
                btn.style.transform = `translate3d(${clampedX.toFixed(1)}px, ${clampedY.toFixed(1)}px, 0)`;
            });
            btn.addEventListener('pointerleave', () => {
                btn.style.transform = '';
            });
        });
    }

    // 3. 3D Tilt Cards in Final Chapter "PILIH" (Max 8 deg, no device orientation sensor)
    document.querySelectorAll('.nc-tilt-card').forEach((card) => {
        const MAX_DEG = 8;
        const applyTilt = (clientX, clientY) => {
            const rect = card.getBoundingClientRect();
            if (!rect.width || !rect.height) return;
            const nx = ((clientX - rect.left) / rect.width) * 2 - 1;
            const ny = ((clientY - rect.top) / rect.height) * 2 - 1;
            const rotY = Math.max(-MAX_DEG, Math.min(MAX_DEG, nx * MAX_DEG));
            const rotX = Math.max(-MAX_DEG, Math.min(MAX_DEG, -ny * MAX_DEG));
            card.style.transform = `perspective(700px) rotateX(${rotX.toFixed(2)}deg) rotateY(${rotY.toFixed(2)}deg) scale3d(1.02, 1.02, 1.02)`;
        };
        const resetTilt = () => {
            card.style.transform = 'perspective(700px) rotateX(0deg) rotateY(0deg) scale3d(1, 1, 1)';
        };

        if (canHover) {
            card.addEventListener('pointermove', (e) => {
                if (e.pointerType === 'mouse' || e.pointerType === 'pen') {
                    applyTilt(e.clientX, e.clientY);
                }
            });
            card.addEventListener('pointerleave', resetTilt);
        }
        card.addEventListener('touchmove', (e) => {
            if (e.touches && e.touches.length > 0) {
                applyTilt(e.touches[0].clientX, e.touches[0].clientY);
            }
        }, { passive: true });
        card.addEventListener('touchend', resetTilt, { passive: true });
        card.addEventListener('touchcancel', resetTilt, { passive: true });
    });

    // 4. Parallax Particles Layer
    const particleNodes = [];
    if (particlesLayer) {
        const specs = [
            { type: 'crumb', x: 14, y: 28, speed: -0.22 },
            { type: 'crumb', x: 84, y: 34, speed: -0.35 },
            { type: 'crumb', x: 22, y: 74, speed: -0.18 },
            { type: 'droplet', x: 76, y: 66, speed: -0.28 },
            { type: 'droplet', x: 30, y: 42, speed: -0.32 },
            { type: 'steam', x: 46, y: 36, speed: -0.42 },
            { type: 'steam', x: 56, y: 32, speed: -0.38 },
        ];
        specs.forEach((s) => {
            const el = document.createElement('span');
            el.className = `nc-particle nc-particle--${s.type}`;
            el.style.left = `${s.x}%`;
            el.style.top = `${s.y}%`;
            el.setAttribute('aria-hidden', 'true');
            particlesLayer.appendChild(el);
            particleNodes.push({ el, speed: s.speed, baseX: s.x });
        });
    }

    // 5. HD Canvas Engine (Retina DPR, Integer Rounding, High Smoothing)
    const ctx = canvas.getContext('2d', { alpha: false });
    const imageCache = new Array(frameUrls.length).fill(null);
    const loadingFlags = new Array(frameUrls.length).fill(false);

    let lastDrawnIndex = -1;
    let currentChapterIdx = -1;
    let autoPlayRafId = null;
    let activeRunId = 0;

    function resizeCanvas() {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        const w = sticky.clientWidth || window.innerWidth;
        const h = sticky.clientHeight || window.innerHeight;
        const targetW = Math.round(w * dpr);
        const targetH = Math.round(h * dpr);

        if (canvas.width !== targetW || canvas.height !== targetH) {
            canvas.width = targetW;
            canvas.height = targetH;
            canvas.style.width = w + 'px';
            canvas.style.height = h + 'px';
        }

        if (lastDrawnIndex >= 0 && imageCache[lastDrawnIndex]) {
            drawImageToCanvas(imageCache[lastDrawnIndex]);
        }
    }

    function drawImageToCanvas(img) {
        const bw = canvas.width;
        const bh = canvas.height;
        if (!bw || !bh) return;

        // Reset transform to identity so we paint at exact 1:1 hardware buffer pixels
        ctx.setTransform(1, 0, 0, 1, 0, 0);

        ctx.fillStyle = '#0F0A07';
        ctx.fillRect(0, 0, bw, bh);

        const iw = img.naturalWidth || img.width;
        const ih = img.naturalHeight || img.height;
        if (!iw || !ih) return;

        // Ensure maximum smoothing quality at all times
        ctx.imageSmoothingEnabled = true;
        ctx.imageSmoothingQuality = 'high';

        // Precise cover scaling with integer coordinate rounding (avoids blurry subpixel sampling)
        const scale = Math.max(bw / iw, bh / ih);
        const dw = Math.round(iw * scale);
        const dh = Math.round(ih * scale);
        const dx = Math.round((bw - dw) / 2);
        const dy = Math.round((bh - dh) / 2);

        ctx.drawImage(img, dx, dy, dw, dh);
    }

    function loadFrame(idx, onDone) {
        if (idx < 0 || idx >= frameUrls.length) return;
        if (imageCache[idx]) {
            if (typeof onDone === 'function') onDone(idx);
            return;
        }
        if (loadingFlags[idx]) return;
        loadingFlags[idx] = true;

        const img = new Image();
        const markLoaded = () => {
            imageCache[idx] = img;
            if (lastDrawnIndex === -1 || lastDrawnIndex === idx) {
                lastDrawnIndex = idx;
                drawImageToCanvas(img);
            }
            if (typeof onDone === 'function') onDone(idx);
        };

        if ('decode' in img) {
            img.src = frameUrls[idx];
            img.decode().then(markLoaded).catch(markLoaded);
        } else {
            img.onload = markLoaded;
            img.onerror = () => {
                loadingFlags[idx] = false;
            };
            img.src = frameUrls[idx];
        }
    }

    function findNearestLoadedFrame(desired) {
        if (imageCache[desired]) return desired;
        for (let offset = 1; offset <= 25; offset++) {
            if (desired - offset >= 0 && imageCache[desired - offset]) return desired - offset;
            if (desired + offset < frameUrls.length && imageCache[desired + offset]) return desired + offset;
        }
        return lastDrawnIndex >= 0 ? lastDrawnIndex : -1;
    }

    function drawFrameIndex(idx) {
        if (idx < 0 || idx >= frameUrls.length) return;
        const drawIdx = findNearestLoadedFrame(idx);
        if (drawIdx >= 0 && (drawIdx !== lastDrawnIndex || lastDrawnIndex === -1) && imageCache[drawIdx]) {
            lastDrawnIndex = drawIdx;
            drawImageToCanvas(imageCache[drawIdx]);
        }
    }

    function preloadChapter(chIdx) {
        if (chIdx < 0 || chIdx >= chapters.length) return;
        const ch = chapters[chIdx];
        const start = Number(ch.start) || 0;
        const end = Number(ch.end) || 0;
        for (let i = start; i <= end; i++) {
            loadFrame(i);
        }
    }

    function preloadFrames() {
        // Priority: load chapter 0 and chapter 1 immediately
        preloadChapter(0);
        preloadChapter(1);

        // Preload all frames in parallel so playback is 100% stutter-free
        const total = frameUrls.length;
        for (let i = 0; i < total; i++) {
            loadFrame(i);
        }
    }

    // 6. Letter-by-Letter Giant Typography (stagger 40ms, cubic-bezier(.16,1,.3,1))
    function createWordElement(word) {
        const el = document.createElement('div');
        el.className = 'nc-giant-word';
        const len = word.length;
        el.dataset.len = len <= 5 ? 'short' : len <= 7 ? 'medium' : 'long';
        el.setAttribute('aria-hidden', 'true');

        Array.from(word).forEach((char, idx) => {
            const mask = document.createElement('span');
            mask.className = 'nc-char-mask';

            const span = document.createElement('span');
            span.className = 'nc-char';
            span.style.transitionDelay = `${idx * 60}ms`;
            span.innerHTML = char === ' ' ? '&nbsp;' : char;

            mask.appendChild(span);
            el.appendChild(mask);
        });

        return el;
    }

    let activeWordEl = null;

    function setChapterWord(word) {
        if (!wordStage) return;
        if (activeWordEl) {
            const leaving = activeWordEl;
            leaving.classList.remove('is-active');
            leaving.classList.add('is-leaving');
            window.setTimeout(() => leaving.remove(), 750);
        }
        const nextEl = createWordElement(word);
        wordStage.appendChild(nextEl);
        void nextEl.offsetWidth;
        nextEl.classList.add('is-active');
        activeWordEl = nextEl;
    }

    // 7. Update Navigation Buttons
    function updateNavButtons(targetIdx) {
        chapterNavBtns.forEach((btn) => {
            const idx = parseInt(btn.getAttribute('data-chapter-btn'), 10);
            if (idx === targetIdx) {
                btn.classList.add('is-active');
            } else {
                btn.classList.remove('is-active');
            }
        });
    }

    // 8. CHAPTER AUTO-PLAY ENGINE (IntersectionObserver Triggered, ~2.0-2.4s Smooth Ease-Out)
    function setChapter(targetIdx, forceReplay = false) {
        if (targetIdx < 0 || targetIdx >= chapters.length) return;
        if (targetIdx === currentChapterIdx && !forceReplay) return;

        // Cleanly cancel any ongoing rAF animation and invalidate previous async run
        if (autoPlayRafId) {
            cancelAnimationFrame(autoPlayRafId);
            autoPlayRafId = null;
        }
        const runId = ++activeRunId;

        currentChapterIdx = targetIdx;
        const ch = chapters[targetIdx];
        if (!ch) return;

        const isFinalChapter = Boolean(ch.isFinal) || targetIdx === chapters.length - 1;

        // Update Nav Buttons & Stepper Indicator
        updateNavButtons(targetIdx);
        if (stepperIndicator) {
            stepperIndicator.textContent = `0${targetIdx + 1} / 0${chapters.length}`;
        }
        if (stepPrevBtn) {
            stepPrevBtn.disabled = targetIdx <= 0;
        }

        // Giant Word Letter-by-letter Transition
        setChapterWord(ch.word || '');

        // Depth Layering ("front" vs "behind" with mix-blend-mode: lighten)
        const isBehind = ch.depth === 'behind';
        sticky.classList.toggle('is-word-behind', isBehind);
        sticky.classList.toggle('is-word-front', !isBehind);
        sticky.classList.toggle('is-final-chapter', isFinalChapter);

        // MANDATORY TIMING & SYNC RULE:
        // Immediately hide description during frame animation and wait for runId match before populating text
        if (metaContainer) {
            metaContainer.classList.remove('is-revealed');
            metaContainer.style.opacity = '0';
        }
        sticky.classList.remove('has-meta-revealed');

        // Hide final chapter menu cards during animation
        if (pilihStage) {
            pilihStage.classList.remove('is-active');
        }

        // Calculate Target Frame Range
        const startFrame = Math.max(0, Math.min(frameUrls.length - 1, Number(ch.start) || 0));
        const endFrame = Math.max(0, Math.min(frameUrls.length - 1, Number(ch.end) || 0));

        // Preload current chapter and next chapter
        preloadChapter(targetIdx);
        if (targetIdx + 1 < chapters.length) {
            preloadChapter(targetIdx + 1);
        }

        // Determine starting frame
        const fromFrame = (lastDrawnIndex >= 0 && Math.abs(lastDrawnIndex - startFrame) < 30)
            ? lastDrawnIndex
            : startFrame;
        const toFrame = endFrame;

        const revealChapterMeta = () => {
            if (runId !== activeRunId) return;

            const activeChapter = chapters[targetIdx];
            if (!activeChapter) return;

            if (labelEl) {
                labelEl.textContent = activeChapter.label || `0${targetIdx + 1} / NASI CEKOT`;
            }
            if (copyEl) {
                copyEl.textContent = activeChapter.copy || '';
            }
            if (metaContainer) {
                metaContainer.style.opacity = '';
                metaContainer.classList.add('is-revealed');
            }
            sticky.classList.add('has-meta-revealed');

            // If final chapter ("PILIH"), reveal the 3D menu cards crisply
            if (pilihStage && isFinalChapter) {
                pilihStage.classList.add('is-active');
            }
        };

        // Draw start frame immediately
        drawFrameIndex(fromFrame);

        if (fromFrame === toFrame) {
            revealChapterMeta();
            return;
        }

        // Relaxed ~2.0–2.4s smooth motion across chapter frames
        const frameDistance = Math.abs(toFrame - fromFrame);
        const duration = Math.max(2000, Math.min(2400, Math.round(frameDistance * 58)));
        const startTime = performance.now();

        function step(now) {
            if (runId !== activeRunId) return;

            const elapsed = now - startTime;
            const p = Math.min(1, elapsed / duration);
            // EaseInOutSine: -(Math.cos(Math.PI * p) - 1) / 2
            const ease = -(Math.cos(Math.PI * p) - 1) / 2;
            const currentFrame = Math.round(fromFrame + (toFrame - fromFrame) * ease);

            drawFrameIndex(currentFrame);

            if (p < 1) {
                autoPlayRafId = requestAnimationFrame(step);
            } else {
                autoPlayRafId = null;
                drawFrameIndex(toFrame);
                revealChapterMeta();
            }
        }

        autoPlayRafId = requestAnimationFrame(step);
    }

    const activateChapter = setChapter;

    let isJumping = false;
    let jumpLockTimer = null;

    // Helper: Jump smoothly to chapter by index (1 press / 1 click = exact chapter)
    function jumpToChapter(targetIdx) {
        const clamped = Math.max(0, Math.min(chapters.length - 1, targetIdx));
        isJumping = true;
        if (jumpLockTimer) clearTimeout(jumpLockTimer);

        // Calculate exact scroll target inside the 100vh chapter track
        const trackRect = track.getBoundingClientRect();
        const targetScrollY = window.scrollY + trackRect.top + (clamped * window.innerHeight);

        window.scrollTo({
            top: Math.max(0, targetScrollY),
            behavior: 'smooth',
        });

        activateChapter(clamped, true);

        // Lock observer temporarily so smooth scrolling momentum doesn't skip chapters
        jumpLockTimer = setTimeout(() => {
            isJumping = false;
        }, 950);
    }

    // Centered Stepper Button Handlers (↑ / ↓ buttons)
    if (stepPrevBtn) {
        stepPrevBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (currentChapterIdx > 0) {
                jumpToChapter(currentChapterIdx - 1);
            }
        });
    }

    if (stepNextBtn) {
        stepNextBtn.addEventListener('click', (e) => {
            e.preventDefault();
            if (currentChapterIdx < chapters.length - 1) {
                jumpToChapter(currentChapterIdx + 1);
            } else {
                const menuSection = document.getElementById('menu');
                if (menuSection) {
                    const top = menuSection.getBoundingClientRect().top + window.scrollY - 72;
                    window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
                }
            }
        });
    }

    // Keyboard Navigation: ArrowDown/PageDown moves to next chapter, ArrowUp/PageUp moves to prev chapter
    window.addEventListener('keydown', (e) => {
        const tag = (e.target && e.target.tagName) || '';
        if (['INPUT', 'TEXTAREA', 'SELECT'].includes(tag)) return;

        const trackRect = track.getBoundingClientRect();
        const inHero = trackRect.top <= 120 && trackRect.bottom >= window.innerHeight * 0.3;
        if (!inHero) return;

        if (e.key === 'ArrowDown' || e.key === 'PageDown') {
            e.preventDefault();
            if (currentChapterIdx < chapters.length - 1) {
                jumpToChapter(currentChapterIdx + 1);
            } else {
                const menuSection = document.getElementById('menu');
                if (menuSection) {
                    const top = menuSection.getBoundingClientRect().top + window.scrollY - 72;
                    window.scrollTo({ top: Math.max(0, top), behavior: 'smooth' });
                }
            }
        } else if (e.key === 'ArrowUp' || e.key === 'PageUp') {
            e.preventDefault();
            if (currentChapterIdx > 0) {
                jumpToChapter(currentChapterIdx - 1);
            } else {
                window.scrollTo({ top: 0, behavior: 'smooth' });
            }
        }
    });

    // 9. IntersectionObserver for Chapter Auto-Play (100vh Sentinels)
    if ('IntersectionObserver' in window && sentinels.length > 0) {
        const observer = new IntersectionObserver((entries) => {
            if (isJumping) return;

            let bestIdx = -1;
            let maxRatio = 0.25;

            entries.forEach((entry) => {
                if (entry.isIntersecting && entry.intersectionRatio > maxRatio) {
                    maxRatio = entry.intersectionRatio;
                    bestIdx = parseInt(entry.target.getAttribute('data-chapter-sentinel'), 10);
                }
            });

            if (bestIdx !== -1) {
                activateChapter(bestIdx);
            }
        }, {
            root: null,
            rootMargin: '-15% 0px -15% 0px',
            threshold: [0.25, 0.5, 0.75],
        });

        sentinels.forEach((s) => observer.observe(s));
    }

    // Click handler for Chapter Navigation buttons (if present)
    chapterNavBtns.forEach((btn) => {
        btn.addEventListener('click', (e) => {
            e.preventDefault();
            const idx = parseInt(btn.getAttribute('data-chapter-btn'), 10);
            if (isNaN(idx)) return;
            jumpToChapter(idx);
        });
    });

    // 10. Native Passive Scroll Listener (Updates bottom progress, scroll hint, particles)
    function onScroll() {
        const trackRect = track.getBoundingClientRect();
        const maxScroll = trackRect.height - window.innerHeight;
        if (maxScroll > 0) {
            const scrolled = -trackRect.top;
            const progress = Math.max(0, Math.min(1, scrolled / maxScroll));

            // Bottom Progress Bar
            if (progressFill) {
                progressFill.style.transform = `scaleX(${progress.toFixed(4)})`;
            }

            // Scroll Hint (Centered, fades out smoothly as soon as user starts scrolling)
            if (scrollHint) {
                const y = window.scrollY || window.pageYOffset || scrolled;
                scrollHint.style.opacity = y > 24 ? '0' : '1';
            }

            // Parallax Particles Drift
            if (particleNodes.length > 0) {
                const driftPx = progress * 260;
                for (let i = 0; i < particleNodes.length; i++) {
                    const p = particleNodes[i];
                    const yOffset = driftPx * p.speed;
                    const xSway = Math.sin(progress * Math.PI * 4 + i) * 10;
                    p.el.style.transform = `translate3d(${xSway.toFixed(1)}px, ${yOffset.toFixed(1)}px, 0)`;
                }
            }

            // Fallback for browsers without IntersectionObserver
            if (!('IntersectionObserver' in window) && !isJumping) {
                const chapterCount = chapters.length;
                const activeIdx = Math.min(chapterCount - 1, Math.max(0, Math.floor(progress * chapterCount)));
                activateChapter(activeIdx);
            }
        }
    }

    // Initialize
    resizeCanvas();
    preloadFrames();

    // AUTO-PLAY CHAPTER 1 IMMEDIATELY ON PAGE LOAD!
    activateChapter(0, true);

    // Passive listeners: NEVER call preventDefault!
    window.addEventListener('scroll', onScroll, { passive: true });
    window.addEventListener('resize', () => {
        resizeCanvas();
        onScroll();
    }, { passive: true });
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initKatalogScroller);
} else {
    initKatalogScroller();
}
