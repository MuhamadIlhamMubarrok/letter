import './bootstrap';
import Alpine from 'alpinejs';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import { animate, inView, scroll, stagger } from 'motion';
import { initHeroFlowerCanvas } from './flower-canvas';
import { freshFlowersVault } from './fresh-flowers-vault';
import './print-card-helpers';

window.Alpine = Alpine;
window.freshFlowersVault = freshFlowersVault;
Alpine.data('freshFlowersVault', freshFlowersVault);

// Export Framer Motion and Lenis globally
window.motion = { animate, inView, scroll, stagger };

// 1. INITIALIZE LENIS SMOOTH MOMENTUM SCROLL
let lenisInstance = null;
if (typeof window !== 'undefined') {
    lenisInstance = new Lenis({
        duration: 1.25,
        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)), // Exponential luxury easing
        orientation: 'vertical',
        gestureOrientation: 'vertical',
        smoothWheel: true,
        wheelMultiplier: 1.0,
        touchMultiplier: 1.4,
        infinite: false,
    });

    window.lenis = lenisInstance;

    // Synchronize Lenis with RequestAnimationFrame for butter-smooth 60/120Hz refresh rates
    function raf(time) {
        lenisInstance.raf(time);
        requestAnimationFrame(raf);
    }
    requestAnimationFrame(raf);

    // Smooth momentum scroll for internal anchor links (with floating navbar offset)
    document.addEventListener('click', (e) => {
        const anchor = e.target.closest('a[href*="#"]');
        if (!anchor) return;

        const href = anchor.getAttribute('href');
        if (!href || href === '#' || href.startsWith('javascript:')) return;

        try {
            const url = new URL(anchor.href, window.location.href);
            if (url.pathname === window.location.pathname && url.hash && url.hash.length > 1) {
                const targetEl = document.querySelector(url.hash);
                if (targetEl) {
                    e.preventDefault();
                    lenisInstance.scrollTo(targetEl, {
                        offset: -90, // Floating navbar clearance
                        duration: 1.3,
                        easing: (t) => Math.min(1, 1.001 - Math.pow(2, -10 * t)),
                    });
                }
            }
        } catch (err) {
            // Ignore malformed URLs
        }
    });
}

// 2. FRAMER MOTION SECTION & CARD TRANSITIONS
function initSectionMotion() {
    if (typeof window === 'undefined' || !window.motion) return;
    const { animate, inView, stagger } = window.motion;

    // Animate all sections as they enter the viewport
    const sections = document.querySelectorAll('main section, [data-motion="section"]');

    sections.forEach((section, index) => {
        // Skip hero section from hiding since it is immediately visible above the fold
        const isHero = index === 0 || section.classList.contains('hero-section');

        if (!isHero) {
            // Set initial state for below-the-fold sections
            section.style.opacity = '0';
            section.style.transform = 'translateY(36px)';
            section.style.willChange = 'opacity, transform';

            // Trigger Framer Motion reveal when section enters view
            inView(
                section,
                () => {
                    animate(
                        section,
                        { opacity: 1, transform: 'translateY(0px)' },
                        { duration: 0.85, ease: [0.22, 1, 0.36, 1] }
                    );

                    // Animate child cards / items with elegant stagger (skip dynamic Alpine fresh-flowers-vault to ensure silky 60/120fps scrolling)
                    const cards = section.id === 'fresh-flowers-vault'
                        ? []
                        : section.querySelectorAll('[data-motion-card], .motion-card, .grid > div, .stagger-item');

                    if (cards.length > 1 && cards.length <= 12) {
                        animate(
                            cards,
                            { opacity: [0, 1], transform: ['translateY(24px)', 'translateY(0px)'] },
                            {
                                delay: stagger(0.08, { startDelay: 0.1 }),
                                duration: 0.65,
                                ease: [0.22, 1, 0.36, 1],
                            }
                        );
                    }
                },
                { margin: '-60px 0px -40px 0px' }
            );
        } else {
            // For Hero: Animate smoothly on page load
            animate(
                section,
                { opacity: [0.3, 1], transform: ['translateY(18px)', 'translateY(0px)'] },
                { duration: 0.9, ease: [0.22, 1, 0.36, 1] }
            );
        }
    });

    // Animate explicit motion elements like badges, headings, CTA boxes
    const motionItems = document.querySelectorAll('[data-motion="fade-up"]');
    motionItems.forEach((el) => {
        el.style.opacity = '0';
        el.style.transform = 'translateY(28px)';
        inView(el, () => {
            animate(el, { opacity: 1, transform: 'translateY(0px)' }, { duration: 0.7, ease: [0.22, 1, 0.36, 1] });
        });
    });
}

// Run section motion & interactive flower canvas once DOM is interactive
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', () => {
        initSectionMotion();
        initHeroFlowerCanvas();
    });
} else {
    initSectionMotion();
    initHeroFlowerCanvas();
}

// Shared autoplay + trimming helper for public digital letter & wedding templates
window.majaPlayStoryAudio = function (vm) {
    const audio = vm?.$refs?.bgAudio;
    if (!audio || vm.userPaused) return;

    const startSec = Number(vm.audioStartSec || 0);
    const endSec = vm.audioEndSec !== null && vm.audioEndSec !== undefined ? Number(vm.audioEndSec) : null;

    if (audio.readyState >= 1 && startSec > 0 && (audio.currentTime < startSec || (endSec !== null && audio.currentTime >= endSec))) {
        try { audio.currentTime = startSec; } catch (e) {}
    }

    const playPromise = audio.play();
    if (playPromise && typeof playPromise.then === 'function') {
        playPromise.then(() => {
            vm.isPlaying = true;
            if (typeof vm._cleanupAudioUnlock === 'function') {
                vm._cleanupAudioUnlock();
            }
        }).catch(() => {
            vm.isPlaying = false;
        });
    } else {
        vm.isPlaying = !audio.paused;
    }
};

window.majaToggleStoryAudio = function (vm) {
    const audio = vm?.$refs?.bgAudio;
    if (!audio) return;
    if (!audio.paused && vm.isPlaying) {
        vm.userPaused = true;
        audio.pause();
        vm.isPlaying = false;
        if (typeof vm._cleanupAudioUnlock === 'function') {
            vm._cleanupAudioUnlock();
        }
    } else {
        vm.userPaused = false;
        window.majaPlayStoryAudio(vm);
    }
};

window.majaInitStoryAudio = function (vm) {
    vm.userPaused = false;

    const bind = () => {
        const audio = vm?.$refs?.bgAudio;
        if (!audio) return;

        const startSec = Number(vm.audioStartSec || 0);
        const endSec = vm.audioEndSec !== null && vm.audioEndSec !== undefined ? Number(vm.audioEndSec) : null;

        audio.addEventListener('loadedmetadata', () => {
            if (startSec > 0 && audio.currentTime < startSec) {
                try { audio.currentTime = startSec; } catch (e) {}
            }
        });

        audio.addEventListener('timeupdate', () => {
            if (endSec !== null && audio.currentTime >= endSec) {
                audio.currentTime = startSec;
            }
        });

        audio.addEventListener('ended', () => {
            audio.currentTime = startSec;
            if (!vm.userPaused) {
                window.majaPlayStoryAudio(vm);
            }
        });

        audio.addEventListener('play', () => {
            vm.isPlaying = true;
        });

        audio.addEventListener('pause', () => {
            if (!audio.ended) {
                vm.isPlaying = false;
            }
        });

        const unlockEvents = ['pointerdown', 'touchstart', 'click', 'keydown'];
        const unlockHandler = () => {
            if (vm.userPaused) {
                cleanup();
                return;
            }
            if (audio.paused) {
                window.majaPlayStoryAudio(vm);
            } else {
                cleanup();
            }
        };

        const cleanup = () => {
            unlockEvents.forEach((evt) => window.removeEventListener(evt, unlockHandler, { capture: true }));
        };
        vm._cleanupAudioUnlock = cleanup;

        unlockEvents.forEach((evt) => window.addEventListener(evt, unlockHandler, { capture: true, passive: true }));
        window.addEventListener('start-story-music', () => {
            vm.userPaused = false;
            window.majaPlayStoryAudio(vm);
        });

        // Attempt immediate autoplay as soon as page loads / audio is ready
        window.majaPlayStoryAudio(vm);
        audio.addEventListener('canplay', () => {
            if (audio.paused && !vm.userPaused) {
                window.majaPlayStoryAudio(vm);
            }
        }, { once: true });
    };

    if (typeof vm.$nextTick === 'function') {
        vm.$nextTick(bind);
    } else {
        bind();
    }
};

// Start Alpine
Alpine.start();
