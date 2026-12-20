document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile navigation & collapsible drawers
    document.querySelectorAll('[data-toggle-target]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const targetId = trigger.getAttribute('data-toggle-target');
            const target = targetId ? document.getElementById(targetId) : null;

            if (!target) {
                return;
            }

            const isHidden = target.classList.toggle('hidden');
            if (target.classList.contains('lg:flex')) {
                target.classList.toggle('flex', !isHidden);
            }
            trigger.setAttribute('aria-expanded', String(!isHidden));
        });
    });

    // 1b. Desktop Sidebar Collapse / Expand Toggle (persisted in localStorage)
    const SIDEBAR_STORAGE_KEY = 'gc_sidebar_collapsed';
    const collapseToggles = Array.from(document.querySelectorAll('[data-sidebar-collapse-toggle]'));

    if (collapseToggles.length > 0) {
        const syncSidebarCollapseState = (collapsed) => {
            document.documentElement.classList.toggle('sidebar-collapsed', collapsed);
            collapseToggles.forEach((btn) => {
                const label = collapsed ? 'Bentangkan sidebar' : 'Ciutkan sidebar';
                btn.setAttribute('aria-expanded', String(!collapsed));
                btn.setAttribute('aria-label', label);
                btn.setAttribute('title', label);
            });
        };

        let initialCollapsed = document.documentElement.classList.contains('sidebar-collapsed');
        try {
            initialCollapsed = window.localStorage.getItem(SIDEBAR_STORAGE_KEY) === '1';
        } catch {
            // Ignore storage access restrictions
        }
        syncSidebarCollapseState(initialCollapsed);

        collapseToggles.forEach((btn) => {
            btn.addEventListener('click', () => {
                const nextCollapsed = !document.documentElement.classList.contains('sidebar-collapsed');
                syncSidebarCollapseState(nextCollapsed);
                try {
                    window.localStorage.setItem(SIDEBAR_STORAGE_KEY, nextCollapsed ? '1' : '0');
                } catch {
                    // Ignore storage write restrictions
                }
            });
        });
    }

    // 2. Password show/hide toggle ("Tampilkan" / "Sembunyikan")
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const inputId = btn.getAttribute('data-password-toggle');
            const input = inputId ? document.getElementById(inputId) : null;

            if (!input) {
                return;
            }

            const showing = input.getAttribute('type') === 'text';
            input.setAttribute('type', showing ? 'password' : 'text');
            btn.textContent = showing ? 'Tampilkan' : 'Sembunyikan';
        });
    });

    // 3. Interactive Hero Slider (Beranda — 5 Slides, Pure Click Navigation: Arrows, 01–05 Bars & Left/Right Hero Area)
    document.querySelectorAll('[data-hero-slider]').forEach((slider) => {
        const slides = Array.from(slider.querySelectorAll('[data-hero-slide]'));
        const bars = Array.from(slider.querySelectorAll('[data-hero-bar]'));
        const counterEl = slider.querySelector('[data-hero-counter]');
        const titleEl = slider.querySelector('[data-hero-title]');
        const titlesHost = slider.querySelector('[data-hero-titles]');
        const prevBtn = slider.querySelector('[data-hero-prev]');
        const nextBtn = slider.querySelector('[data-hero-next]');

        if (slides.length <= 1) {
            return;
        }

        let titles = [];
        try {
            titles = JSON.parse(titlesHost?.getAttribute('data-hero-titles') || '[]');
        } catch {
            titles = [];
        }

        let activeIndex = 0;
        let initialized = false;

        const pad = (num) => String(num).padStart(2, '0');

        const goTo = (index, direction = 1) => {
            activeIndex = (index + slides.length) % slides.length;
            slider.style.setProperty('--hero-slide-offset', direction >= 0 ? '18px' : '-18px');

            // 1. Active slide
            slides.forEach((slide, idx) => {
                const isActive = idx === activeIndex;
                slide.classList.toggle('hidden', !isActive);
                if (isActive && initialized) {
                    slide.classList.remove('hero-slide-fade');
                    void slide.offsetWidth;
                    slide.classList.add('hero-slide-fade');
                }
            });

            // 2. Large counter (01 / 05 .. 05 / 05)
            if (counterEl) {
                counterEl.textContent = pad(activeIndex + 1);
            }

            // 3. Current slide title
            if (titleEl && titles[activeIndex]) {
                titleEl.textContent = titles[activeIndex];
            }

            // 4. Clickable progress bars (01–05)
            bars.forEach((bar, idx) => {
                const isActive = idx === activeIndex;
                const fill = bar.querySelector('[data-hero-bar-fill]');
                const label = bar.querySelector('[data-hero-bar-label]');
                fill?.classList.toggle('bg-[#2457d6]', isActive);
                fill?.classList.toggle('bg-white/20', !isActive);
                label?.classList.toggle('text-white', isActive);
                label?.classList.toggle('text-white/45', !isActive);
                bar.setAttribute('aria-current', isActive ? 'true' : 'false');
            });

            initialized = true;
        };

        prevBtn?.addEventListener('click', (event) => {
            event.stopPropagation();
            goTo(activeIndex - 1, -1);
        });

        nextBtn?.addEventListener('click', (event) => {
            event.stopPropagation();
            goTo(activeIndex + 1, 1);
        });

        bars.forEach((bar, idx) => {
            bar.addEventListener('click', (event) => {
                event.stopPropagation();
                const rawTarget = bar.getAttribute('data-hero-goto');
                const targetIndex = rawTarget !== null ? Number.parseInt(rawTarget, 10) : idx;
                if (Number.isNaN(targetIndex) || targetIndex === activeIndex) {
                    return;
                }
                goTo(targetIndex, targetIndex > activeIndex ? 1 : -1);
            });
        });

        slider.addEventListener('click', (event) => {
            if (
                event.target instanceof Element &&
                event.target.closest('a, button, input, select, textarea, [data-hero-controls]')
            ) {
                return;
            }

            if ((window.getSelection()?.toString().length ?? 0) > 0) {
                return;
            }

            const rect = slider.getBoundingClientRect();
            if (rect.width <= 0) {
                return;
            }

            if (event.clientX - rect.left < rect.width / 2) {
                goTo(activeIndex - 1, -1);
            } else {
                goTo(activeIndex + 1, 1);
            }
        });

        goTo(0, 1);
    });

    // 4b. Gentle Scroll-Reveal on Landing Page (respecting prefers-reduced-motion)
    const revealElements = Array.from(document.querySelectorAll('[data-reveal]'));
    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    if (revealElements.length > 0 && !prefersReducedMotion && 'IntersectionObserver' in window) {
        revealElements.forEach((el) => {
            const delay = el.getAttribute('data-reveal-delay');
            if (delay) {
                el.style.setProperty('--reveal-delay', `${delay}ms`);
            }
        });

        document.documentElement.classList.add('js-reveal-ready');

        const revealObserver = new IntersectionObserver(
            (entries, observer) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-revealed');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.12,
                rootMargin: '0px 0px -36px 0px',
            }
        );

        revealElements.forEach((el) => revealObserver.observe(el));
    }

    // 5. Gallery Category Filter Tabs & Lightbox Modal (/galeri)
    const filterButtons = Array.from(document.querySelectorAll('[data-gallery-filter]'));
    const galleryItems = Array.from(document.querySelectorAll('[data-gallery-category]'));

    if (filterButtons.length > 0 && galleryItems.length > 0) {
        filterButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const selected = button.getAttribute('data-gallery-filter') || 'all';

                filterButtons.forEach((b) => {
                    const active = b === button;
                    b.classList.toggle('bg-primary-600', active);
                    b.classList.toggle('text-white', active);
                    b.classList.toggle('border-primary-600', active);
                    b.classList.toggle('bg-white', !active);
                    b.classList.toggle('text-brand-500', !active);
                    b.classList.toggle('border-border-subtle', !active);
                });

                galleryItems.forEach((card) => {
                    const cat = card.getAttribute('data-gallery-category') || '';
                    card.classList.toggle('hidden', selected !== 'all' && cat !== selected);
                });
            });
        });
    }

    const lightbox = document.getElementById('portfolio-lightbox');
    if (lightbox) {
        const imgEl = document.getElementById('lightbox-image');
        const titleEl = document.getElementById('lightbox-title');
        const categoryEl = document.getElementById('lightbox-category');
        const descEl = document.getElementById('lightbox-description');

        document.querySelectorAll('[data-lightbox-open]').forEach((trigger) => {
            trigger.addEventListener('click', () => {
                if (imgEl) {
                    imgEl.setAttribute('src', trigger.getAttribute('data-image') || '');
                    imgEl.setAttribute('alt', trigger.getAttribute('data-title') || '');
                }
                if (titleEl) {
                    titleEl.textContent = trigger.getAttribute('data-title') || '';
                }
                if (categoryEl) {
                    categoryEl.textContent = trigger.getAttribute('data-category') || '';
                }
                if (descEl) {
                    descEl.textContent = trigger.getAttribute('data-description') || '';
                }
                lightbox.classList.remove('hidden');
                lightbox.classList.add('flex');
            });
        });

        const closeLightbox = () => {
            lightbox.classList.add('hidden');
            lightbox.classList.remove('flex');
        };

        document.querySelectorAll('[data-lightbox-close]').forEach((btn) => {
            btn.addEventListener('click', closeLightbox);
        });

        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && !lightbox.classList.contains('hidden')) {
                closeLightbox();
            }
        });
    }

    // 6. Executive Dashboard & Business Report Sales Trend Charts (Chart.js)
    const chartCanvases = Array.from(document.querySelectorAll('canvas[data-sales-chart]'));
    if (chartCanvases.length > 0) {
        import('chart.js/auto').then(({ default: Chart }) => {
            const currencyFmt = new Intl.NumberFormat('id-ID');

            chartCanvases.forEach((canvas) => {
                let labels = [];
                let readySeries = [];
                let customSeries = [];

                try {
                    labels = JSON.parse(canvas.getAttribute('data-chart-labels') || '[]');
                    readySeries = JSON.parse(canvas.getAttribute('data-chart-ready') || '[]');
                    customSeries = JSON.parse(canvas.getAttribute('data-chart-custom') || '[]');
                } catch {
                    return;
                }

                new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels,
                        datasets: [
                            {
                                label: 'Penjualan Ready Stock (Rp)',
                                data: readySeries,
                                borderColor: '#2457d6',
                                backgroundColor: 'rgba(36, 87, 214, 0.12)',
                                fill: true,
                                tension: 0.35,
                                borderWidth: 2.5,
                                pointRadius: 3,
                            },
                            {
                                label: 'Pesanan Custom Disetujui (Rp)',
                                data: customSeries,
                                borderColor: '#059669',
                                backgroundColor: 'rgba(5, 150, 105, 0.10)',
                                fill: true,
                                tension: 0.35,
                                borderWidth: 2.5,
                                pointRadius: 3,
                            },
                        ],
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        plugins: {
                            legend: {
                                position: 'top',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 8,
                                    font: {
                                        family: 'Inter, sans-serif',
                                        size: 12,
                                        weight: '600',
                                    },
                                },
                            },
                            tooltip: {
                                callbacks: {
                                    label: (ctx) => `${ctx.dataset.label}: Rp ${currencyFmt.format(Number(ctx.parsed.y || 0))}`,
                                },
                            },
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    callback: (val) => 'Rp ' + currencyFmt.format(Number(val)),
                                    font: {
                                        size: 11,
                                    },
                                },
                                grid: {
                                    color: '#f1f5f9',
                                },
                            },
                            x: {
                                ticks: {
                                    font: {
                                        size: 11,
                                    },
                                },
                                grid: {
                                    display: false,
                                },
                            },
                        },
                    },
                });
            });
        });
    }
});
