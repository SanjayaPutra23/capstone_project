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

    // 3. Demo account quick-fill on Login page
    document.querySelectorAll('[data-demo-email]').forEach((btn) => {
        btn.addEventListener('click', () => {
            const emailInput = document.getElementById('email');
            const passwordInput = document.getElementById('password');
            if (emailInput && passwordInput) {
                emailInput.value = btn.getAttribute('data-demo-email') || '';
                passwordInput.value = btn.getAttribute('data-demo-password') || 'password123';
                emailInput.focus();
            }
        });
    });

    // 4. Interactive Hero Slider (Beranda — 5 Slides with Figma Dot Pill & Arrow Controls)
    document.querySelectorAll('[data-hero-slider]').forEach((slider) => {
        const slides = Array.from(slider.querySelectorAll('[data-hero-slide]'));
        const dots = Array.from(slider.querySelectorAll('[data-hero-dot]'));
        const prevBtn = slider.querySelector('[data-hero-prev]');
        const nextBtn = slider.querySelector('[data-hero-next]');

        if (slides.length <= 1) {
            return;
        }

        let activeIndex = 0;
        let timer = null;
        let initialized = false;

        const goTo = (index) => {
            activeIndex = (index + slides.length) % slides.length;
            slides.forEach((slide, idx) => {
                const isActive = idx === activeIndex;
                slide.classList.toggle('hidden', !isActive);
                if (isActive && initialized) {
                    slide.classList.remove('hero-slide-fade');
                    void slide.offsetWidth;
                    slide.classList.add('hero-slide-fade');
                }
            });
            dots.forEach((dot, idx) => {
                const isActive = idx === activeIndex;
                dot.classList.toggle('bg-primary-600', isActive);
                dot.classList.toggle('w-8', isActive);
                dot.classList.toggle('bg-brand-300/50', !isActive);
                dot.classList.toggle('hover:bg-brand-200/75', !isActive);
                dot.classList.toggle('w-2.5', !isActive);
                dot.setAttribute('aria-current', isActive ? 'true' : 'false');
            });
            initialized = true;
        };

        const startAuto = () => {
            stopAuto();
            timer = window.setInterval(() => goTo(activeIndex + 1), 6500);
        };

        const stopAuto = () => {
            if (timer !== null) {
                window.clearInterval(timer);
                timer = null;
            }
        };

        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => {
                goTo(idx);
                startAuto();
            });
        });

        prevBtn?.addEventListener('click', () => {
            goTo(activeIndex - 1);
            startAuto();
        });

        nextBtn?.addEventListener('click', () => {
            goTo(activeIndex + 1);
            startAuto();
        });

        slider.addEventListener('mouseenter', stopAuto);
        slider.addEventListener('mouseleave', startAuto);

        goTo(0);
        startAuto();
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
