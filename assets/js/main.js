document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('.menu-toggle');
    const nav = document.querySelector('.site-nav');
    const heroContent = document.querySelector('.hero-content');
    const heroVisual = document.querySelector('.hero-visual');

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const isOpen = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
        });

        document.addEventListener('click', (event) => {
            const isClickInside = toggle.contains(event.target) || nav.contains(event.target);
            if (!isClickInside && nav.classList.contains('is-open')) {
                nav.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            }
        });

        nav.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                nav.classList.remove('is-open');
                toggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    if (heroContent && heroVisual) {
        window.setTimeout(() => {
            heroContent.classList.add('is-visible');
            heroVisual.classList.add('is-visible');
        }, 120);
    }

    const scrollIndicator = document.querySelector('.hero-scroll');
    if (scrollIndicator) {
        window.setTimeout(() => {
            scrollIndicator.classList.add('is-visible');
        }, 500);
    }

    const revealItems = document.querySelectorAll('.reveal');
    if (revealItems.length) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    obs.unobserve(entry.target);
                }
            });
        }, { threshold: 0.15 });

        revealItems.forEach((item) => observer.observe(item));
    }

    const counters = document.querySelectorAll('.stat-card strong');
    if (counters.length) {
        const counterObserver = new IntersectionObserver((entries, obs) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) return;

                const el = entry.target;
                const target = parseInt(el.getAttribute('data-count'), 10);
                const suffix = target >= 1000 ? '+' : '';
                let current = 0;

                const duration = 900;
                const startTime = performance.now();

                const animate = (time) => {
                    const progress = Math.min((time - startTime) / duration, 1);
                    current = Math.floor(progress * target);
                    el.textContent = `${current}${suffix}`;
                    if (progress < 1) {
                        requestAnimationFrame(animate);
                    } else {
                        el.textContent = `${target}${suffix}`;
                    }
                };

                requestAnimationFrame(animate);
                obs.unobserve(el);
            });
        }, { threshold: 0.4 });

        counters.forEach((counter) => counterObserver.observe(counter));
    }
});
