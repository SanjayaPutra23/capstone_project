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

    // 3. Interactive Hero Slider (Beranda — 5 Slides, Figma Controls, Mouse Drag & Touch Swipe)
    document.querySelectorAll('[data-hero-slider]').forEach((slider) => {
        const slides = Array.from(slider.querySelectorAll('[data-hero-slide]'));
        const dots = Array.from(slider.querySelectorAll('[data-hero-dot]'));
        const prevBtn = slider.querySelector('[data-hero-prev]');
        const nextBtn = slider.querySelector('[data-hero-next]');

        if (slides.length <= 1) {
            return;
        }

        const SWIPE_THRESHOLD = 45;
        let activeIndex = 0;
        let timer = null;
        let initialized = false;
        let isHovered = false;
        let isDragging = false;
        let isTouching = false;
        let startX = 0;
        let startY = 0;
        let deltaX = 0;
        let suppressNextClick = false;

        const goTo = (index, direction = 1) => {
            activeIndex = (index + slides.length) % slides.length;
            slider.style.setProperty('--hero-slide-offset', direction >= 0 ? '18px' : '-18px');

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

        const stopAuto = () => {
            if (timer !== null) {
                window.clearInterval(timer);
                timer = null;
            }
        };

        const startAuto = () => {
            stopAuto();
            if (isHovered || isDragging || isTouching) {
                return;
            }
            timer = window.setInterval(() => goTo(activeIndex + 1, 1), 6500);
        };

        const resetAutoAfterManualAction = () => {
            stopAuto();
            if (!isHovered && !isDragging && !isTouching) {
                startAuto();
            }
        };

        const isInteractiveTarget = (target) =>
            target instanceof Element &&
            Boolean(target.closest('a, button, input, textarea, select, label'));

        dots.forEach((dot, idx) => {
            dot.addEventListener('click', () => {
                if (idx === activeIndex) {
                    return;
                }
                goTo(idx, idx > activeIndex ? 1 : -1);
                resetAutoAfterManualAction();
            });
        });

        prevBtn?.addEventListener('click', () => {
            goTo(activeIndex - 1, -1);
            resetAutoAfterManualAction();
        });

        nextBtn?.addEventListener('click', () => {
            goTo(activeIndex + 1, 1);
            resetAutoAfterManualAction();
        });

        // Prevent native ghost-dragging of collage images or links
        slider.addEventListener('dragstart', (e) => {
            e.preventDefault();
        });

        // Suppress accidental click right after a mouse drag release
        slider.addEventListener(
            'click',
            (e) => {
                if (suppressNextClick) {
                    e.preventDefault();
                    e.stopPropagation();
                    suppressNextClick = false;
                }
            },
            true
        );

        // Desktop Mouse Click-and-Drag
        slider.addEventListener('mousedown', (e) => {
            if (e.button !== 0 || isInteractiveTarget(e.target)) {
                return;
            }
            isDragging = true;
            startX = e.clientX;
            startY = e.clientY;
            deltaX = 0;
            suppressNextClick = false;
            slider.classList.remove('cursor-grab');
            slider.classList.add('cursor-grabbing');
            stopAuto();
        });

        window.addEventListener('mousemove', (e) => {
            if (!isDragging) {
                return;
            }
            deltaX = e.clientX - startX;
            if (Math.abs(deltaX) > 8) {
                e.preventDefault();
            }
        });

        const finishMouseDrag = () => {
            if (!isDragging) {
                return;
            }
            isDragging = false;
            slider.classList.remove('cursor-grabbing');
            slider.classList.add('cursor-grab');

            if (Math.abs(deltaX) > 10) {
                suppressNextClick = true;
                window.setTimeout(() => {
                    suppressNextClick = false;
                }, 0);
            }

            if (deltaX <= -SWIPE_THRESHOLD) {
                goTo(activeIndex + 1, 1);
            } else if (deltaX >= SWIPE_THRESHOLD) {
                goTo(activeIndex - 1, -1);
            }

            deltaX = 0;
            resetAutoAfterManualAction();
        };

        window.addEventListener('mouseup', finishMouseDrag);
        window.addEventListener('blur', finishMouseDrag);

        // Mobile & Tablet Touch Swipe (preserving vertical page scroll)
        slider.addEventListener(
            'touchstart',
            (e) => {
                if (e.touches.length !== 1 || isInteractiveTarget(e.target)) {
                    return;
                }
                isTouching = true;
                isHovered = false;
                startX = e.touches[0].clientX;
                startY = e.touches[0].clientY;
                deltaX = 0;
                stopAuto();
            },
            { passive: true }
        );

        slider.addEventListener(
            'touchmove',
            (e) => {
                if (!isTouching || e.touches.length !== 1) {
                    return;
                }
                const currentX = e.touches[0].clientX;
                const currentY = e.touches[0].clientY;
                const dx = currentX - startX;
                const dy = currentY - startY;

                if (Math.abs(dx) > Math.abs(dy)) {
                    deltaX = dx;
                }
            },
            { passive: true }
        );

        const finishTouchSwipe = () => {
            if (!isTouching) {
                return;
            }
            isTouching = false;

            if (deltaX <= -SWIPE_THRESHOLD) {
                goTo(activeIndex + 1, 1);
            } else if (deltaX >= SWIPE_THRESHOLD) {
                goTo(activeIndex - 1, -1);
            }

            deltaX = 0;
            startAuto();
        };

        slider.addEventListener('touchend', finishTouchSwipe, { passive: true });
        slider.addEventListener('touchcancel', finishTouchSwipe, { passive: true });

        slider.addEventListener('mouseenter', () => {
            if (isTouching) {
                return;
            }
            isHovered = true;
            stopAuto();
        });

        slider.addEventListener('mouseleave', () => {
            isHovered = false;
            if (!isDragging && !isTouching) {
                startAuto();
            }
        });

        goTo(0, 1);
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
