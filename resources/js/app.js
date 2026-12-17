document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.getElementById('mobile-toggle');
    const navLinks = document.getElementById('navLinks');

    if (toggle && navLinks) {
        toggle.addEventListener('click', () => {
            const isOpen = navLinks.classList.toggle('open');
            toggle.setAttribute('aria-expanded', String(isOpen));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && navLinks.classList.contains('open')) {
                navLinks.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
                toggle.focus();
            }
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth > 768) {
                navLinks.classList.remove('open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });
    }

    // Admin mobile drawer
    const adminToggle = document.getElementById('admin-menu-toggle');
    const adminDrawer = document.getElementById('admin-drawer');
    const adminOverlay = document.getElementById('admin-drawer-overlay');
    const adminClose = document.getElementById('admin-drawer-close');

    if (adminToggle && adminDrawer) {
        const setAdminDrawer = (open) => {
            adminDrawer.classList.toggle('translate-x-0', open);
            adminDrawer.classList.toggle('translate-x-full', !open);
            adminDrawer.setAttribute('aria-hidden', String(!open));
            adminToggle.setAttribute('aria-expanded', String(open));
            if (adminOverlay) {
                adminOverlay.classList.toggle('hidden', !open);
            }
            document.body.style.overflow = open ? 'hidden' : '';
            if (open) {
                adminDrawer.classList.remove('invisible');
            } else {
                setTimeout(() => {
                    if (!adminDrawer.classList.contains('translate-x-0')) {
                        adminDrawer.classList.add('invisible');
                    }
                }, 300);
            }
        };

        adminToggle.addEventListener('click', () => {
            setAdminDrawer(adminDrawer.classList.contains('translate-x-full'));
        });
        adminClose?.addEventListener('click', () => setAdminDrawer(false));
        adminOverlay?.addEventListener('click', () => setAdminDrawer(false));
        adminDrawer.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setAdminDrawer(false));
        });
        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setAdminDrawer(false);
            }
        });
        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                setAdminDrawer(false);
            }
        });
    }

    // Password visibility toggles
    document.querySelectorAll('[data-pw-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const input = document.querySelector(btn.dataset.pwToggle);
            if (!input) {
                return;
            }
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            btn.setAttribute('aria-label', show ? btn.dataset.hideLabel || 'Hide password' : btn.dataset.showLabel || 'Show password');
            btn.querySelectorAll('.pw-icon-show, .pw-icon-hide').forEach((icon) => {
                icon.classList.toggle('hidden', icon.classList.contains(show ? 'pw-icon-show' : 'pw-icon-hide'));
            });
        });
    });

    // Reveal on scroll + stagger + stat counters
    const revealEls = document.querySelectorAll(
        '.card, .section-head, .lgrid > *, .stat, .stat-num, .timeline-item, .process-step'
    );
    if (revealEls.length && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }
                entry.target.classList.add('visible');
                const num = entry.target.querySelector('.stat-num[data-target]');
                if (num && !num.dataset.counted) {
                    animateCount(num);
                    num.dataset.counted = '1';
                }
                if (entry.target.classList.contains('stat-num') && entry.target.dataset.target && !entry.target.dataset.counted) {
                    animateCount(entry.target);
                    entry.target.dataset.counted = '1';
                }
                observer.unobserve(entry.target);
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -60px 0px' });

        revealEls.forEach((el) => {
            const hasReveal = ['reveal', 'reveal-left', 'reveal-right', 'reveal-zoom'].some((c) => el.classList.contains(c));
            if (!hasReveal) {
                el.classList.add('reveal');
            }
            observer.observe(el);
        });

        document.querySelectorAll('.reveal, .reveal-left, .reveal-right, .reveal-zoom').forEach((el) => observer.observe(el));
        document.querySelectorAll('.lgrid').forEach((g) => g.classList.add('stagger'));
    }

    function animateCount(el) {
        const target = el.dataset.target;
        if (!target) {
            return;
        }
        const suffix = el.dataset.suffix || '';
        if (!/^[\d.]+$/.test(target)) {
            el.textContent = target + suffix;
            return;
        }
        const numeric = parseFloat(target);
        const duration = 1400;
        const start = performance.now();
        const step = (now) => {
            const p = Math.min((now - start) / duration, 1);
            const current = numeric * (0.5 - Math.cos(Math.PI * p) / 2);
            el.textContent = (numeric % 1 === 0 ? Math.floor(current) : current.toFixed(1)) + suffix;
            if (p < 1) {
                requestAnimationFrame(step);
            } else {
                el.textContent = target + suffix;
            }
        };
        requestAnimationFrame(step);
    }

    // Subtle parallax on hero / page-hero / section-image backgrounds
    const parallaxEls = document.querySelectorAll('.page-hero, .section-image');
    if (parallaxEls.length && window.matchMedia('(min-width: 768px)').matches && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        window.addEventListener('scroll', () => {
            parallaxEls.forEach((el) => {
                const rect = el.getBoundingClientRect();
                if (rect.bottom > 0 && rect.top < window.innerHeight) {
                    const offset = rect.top * -0.15;
                    el.style.backgroundPosition = `center calc(50% + ${offset}px)`;
                }
            });
        }, { passive: true });
    }

    // Accordion
    document.querySelectorAll('.accordion-q').forEach((btn) => {
        btn.addEventListener('click', () => {
            btn.closest('.accordion-item').classList.toggle('open');
        });
    });

    document.querySelectorAll('[data-slideshow]').forEach((slideshow) => {
        const slides = [...slideshow.querySelectorAll('[data-slide]')];
        const dots = [...slideshow.querySelectorAll('[data-dot]')];

        if (slides.length < 2) {
            return;
        }

        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let current = slides.findIndex((slide) => slide.classList.contains('is-active'));
        let timer = null;

        if (current < 0) {
            current = 0;
        }

        const show = (index) => {
            current = (index + slides.length) % slides.length;
            slides.forEach((slide, i) => slide.classList.toggle('is-active', i === current));
            dots.forEach((dot, i) => dot.classList.toggle('is-active', i === current));
        };

        const stop = () => {
            if (timer !== null) {
                clearInterval(timer);
                timer = null;
            }
        };

        const start = () => {
            if (reducedMotion || timer !== null) {
                return;
            }
            timer = setInterval(() => show(current + 1), 7000);
        };

        dots.forEach((dot, i) => {
            dot.addEventListener('click', () => {
                show(i);
                stop();
                start();
            });
        });

        slideshow.addEventListener('mouseenter', stop);
        slideshow.addEventListener('mouseleave', start);
        slideshow.addEventListener('focusin', stop);
        slideshow.addEventListener('focusout', start);
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stop();
            } else {
                start();
            }
        });

        show(current);
        start();
    });
});
