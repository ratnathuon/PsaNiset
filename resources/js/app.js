import { gsap } from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

document.addEventListener('DOMContentLoaded', () => {
    document.querySelector('[data-validation-summary]')?.focus();

    // Mobile menu toggle
    const mobileMenuToggle = document.querySelector('[data-mobile-menu-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');

    if (mobileMenuToggle && mobileMenu) {
        mobileMenuToggle.addEventListener('click', () => {
            const isHidden = mobileMenu.classList.toggle('hidden');
            mobileMenuToggle.setAttribute('aria-expanded', String(!isHidden));
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape' && !mobileMenu.classList.contains('hidden')) {
                mobileMenu.classList.add('hidden');
                mobileMenuToggle.setAttribute('aria-expanded', 'false');
                mobileMenuToggle.focus();
            }
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
                mobileMenuToggle.setAttribute('aria-expanded', 'false');
            });
        });
    }

    // Profile dropdown menu
    const profileDropdown = document.querySelector('[data-profile-dropdown]');
    const profileToggle = document.querySelector('[data-profile-menu-toggle]');
    const profileMenu = document.querySelector('[data-profile-menu]');
    const profileChevron = document.querySelector('[data-profile-chevron]');

    if (profileDropdown && profileToggle && profileMenu) {
        const closeProfileMenu = () => {
            profileMenu.classList.add('hidden');
            profileToggle.setAttribute('aria-expanded', 'false');
            profileChevron?.classList.remove('rotate-180');
        };

        profileToggle.addEventListener('click', (event) => {
            event.stopPropagation();
            const isHidden = profileMenu.classList.toggle('hidden');
            profileToggle.setAttribute('aria-expanded', String(!isHidden));
            profileChevron?.classList.toggle('rotate-180', !isHidden);

            if (!isHidden) {
                profileMenu.querySelector('[role="menuitem"]')?.focus();
            }
        });

        profileToggle.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowDown') {
                event.preventDefault();
                profileMenu.classList.remove('hidden');
                profileToggle.setAttribute('aria-expanded', 'true');
                profileMenu.querySelector('[role="menuitem"]')?.focus();
            }
        });

        profileMenu.addEventListener('keydown', (event) => {
            const items = Array.from(profileMenu.querySelectorAll('[role="menuitem"]'));
            const currentIndex = items.indexOf(document.activeElement);

            if (event.key === 'Escape') {
                closeProfileMenu();
                profileToggle.focus();
                return;
            }

            if (event.key === 'ArrowDown' || event.key === 'ArrowUp' || event.key === 'Home' || event.key === 'End') {
                event.preventDefault();

                const nextIndex = event.key === 'Home'
                    ? 0
                    : event.key === 'End'
                        ? items.length - 1
                        : (currentIndex + (event.key === 'ArrowDown' ? 1 : -1) + items.length) % items.length;

                items[nextIndex]?.focus();
            }
        });

        document.addEventListener('click', (event) => {
            if (!profileDropdown.contains(event.target)) {
                closeProfileMenu();
            }
        });

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                const menuWasOpen = !profileMenu.classList.contains('hidden');
                closeProfileMenu();

                if (menuWasOpen) {
                    profileToggle.focus();
                }
            }
        });
    }

    // Verify / Hero promotional banner carousel (auto-loop left -> right)
    const carousel = document.querySelector('[data-banner-carousel]');
    if (carousel) {
        const slides = Array.from(carousel.querySelectorAll('[data-banner-slide]'));
        const counter = carousel.querySelector('[data-banner-counter]');
        const prevBtn = carousel.querySelector('[data-banner-prev]');
        const nextBtn = carousel.querySelector('[data-banner-next]');
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let currentIndex = 0;
        let isAnimating = false;
        let autoTimer = null;

        const updateCounter = () => {
            if (counter) {
                counter.textContent = `${currentIndex + 1} / ${slides.length}`;
            }
        };

        const showSlide = (nextIdx, animate = true, direction = 1) => {
            const targetIndex = (nextIdx + slides.length) % slides.length;
            if (targetIndex === currentIndex && animate) return;
            if (isAnimating && animate) return;

            const currentSlide = slides[currentIndex];
            const nextSlide = slides[targetIndex];

            if (!animate || reducedMotion) {
                slides.forEach((slide, idx) => {
                    slide.classList.toggle('hidden', idx !== targetIndex);
                    gsap.set(slide, { clearProps: 'transform,opacity' });
                });
                currentIndex = targetIndex;
                updateCounter();
                return;
            }

            isAnimating = true;
            const outX = direction >= 0 ? 64 : -64;
            const inX = direction >= 0 ? -64 : 64;

            gsap.to(currentSlide, {
                x: outX,
                opacity: 0,
                duration: 0.35,
                ease: 'power2.in',
                onComplete: () => {
                    currentSlide.classList.add('hidden');
                    gsap.set(currentSlide, { clearProps: 'transform,opacity' });

                    nextSlide.classList.remove('hidden');
                    currentIndex = targetIndex;
                    updateCounter();

                    gsap.fromTo(
                        nextSlide,
                        { x: inX, opacity: 0 },
                        {
                            x: 0,
                            opacity: 1,
                            duration: 0.45,
                            ease: 'power3.out',
                            onComplete: () => {
                                gsap.set(nextSlide, { clearProps: 'transform,opacity' });
                                isAnimating = false;
                            },
                        }
                    );
                },
            });
        };

        const stopAutoLoop = () => {
            if (autoTimer) {
                window.clearInterval(autoTimer);
                autoTimer = null;
            }
        };

        const startAutoLoop = () => {
            if (reducedMotion || slides.length <= 1) return;
            stopAutoLoop();
            autoTimer = window.setInterval(() => {
                showSlide(currentIndex + 1, true, 1);
            }, 4500);
        };

        prevBtn?.addEventListener('click', () => {
            showSlide(currentIndex - 1, true, -1);
            startAutoLoop();
        });

        nextBtn?.addEventListener('click', () => {
            showSlide(currentIndex + 1, true, 1);
            startAutoLoop();
        });

        carousel.addEventListener('mouseenter', stopAutoLoop);
        carousel.addEventListener('mouseleave', startAutoLoop);

        showSlide(0, false);
        startAutoLoop();
    }

    // Wishlist heart toggle
    document.querySelectorAll('[data-favorite-btn]').forEach((button) => {
        button.addEventListener('click', (event) => {
            event.preventDefault();
            event.stopPropagation();

            const isPressed = button.getAttribute('aria-pressed') === 'true';
            const nextState = !isPressed;
            button.setAttribute('aria-pressed', String(nextState));

            const icon = button.querySelector('[data-heart-icon]');
            if (icon) {
                icon.classList.toggle('text-rose-500', nextState);
                icon.classList.toggle('fill-rose-500', nextState);
                icon.classList.toggle('text-slate-600', !nextState);
                icon.classList.toggle('fill-none', !nextState);
            }
        });
    });

    // Live search, campus, quick-pill, and category filtering
    const marketSection = document.getElementById('campus-market');
    const marketItems = Array.from(document.querySelectorAll('[data-market-item]'));
    const searchForm = document.querySelector('[data-hero-search-form]');
    const searchInput = document.querySelector('[data-hero-search-input]');
    const campusSelect = document.querySelector('[data-hero-campus-select]');
    const categoryButtons = Array.from(document.querySelectorAll('[data-category-filter]'));
    const quickFilterButtons = Array.from(document.querySelectorAll('[data-quick-filter]'));
    const resetButtons = Array.from(document.querySelectorAll('[data-reset-filters]'));
    const filterBanner = document.querySelector('[data-filter-status]');
    const filterBannerText = document.querySelector('[data-filter-status-text]');
    const emptyState = document.querySelector('[data-market-empty]');

    const state = {
        query: '',
        campus: 'all',
        category: 'all',
    };

    const updateCategoryHighlight = () => {
        categoryButtons.forEach((btn) => {
            const btnCategory = btn.getAttribute('data-category-filter');
            const isActive = state.category !== 'all' && btnCategory === state.category;
            btn.classList.toggle('ring-2', isActive);
            btn.classList.toggle('ring-[#026B4A]', isActive);
            btn.classList.toggle('bg-emerald-50/60', isActive);
        });
    };

    const applyFilters = (scrollToMarket = false) => {
        const normalizedQuery = state.query.trim().toLowerCase();
        const normalizedCampus = state.campus.toLowerCase();
        const normalizedCategory = state.category.toLowerCase();

        let visibleCount = 0;

        marketItems.forEach((card) => {
            const title = (card.getAttribute('data-title') || '').toLowerCase();
            const campus = (card.getAttribute('data-campus') || '').toLowerCase();
            const category = (card.getAttribute('data-category') || '').toLowerCase();

            const matchesQuery = !normalizedQuery || title.includes(normalizedQuery) || category.includes(normalizedQuery) || campus.includes(normalizedQuery);
            const matchesCampus = normalizedCampus === 'all' || campus.includes(normalizedCampus);
            const matchesCategory = normalizedCategory === 'all' || category === normalizedCategory;

            const isVisible = matchesQuery && matchesCampus && matchesCategory;
            card.classList.toggle('hidden', !isVisible);
            if (isVisible) {
                visibleCount += 1;
            }
        });

        const hasActiveFilter = normalizedQuery !== '' || normalizedCampus !== 'all' || normalizedCategory !== 'all';

        if (filterBanner && filterBannerText) {
            filterBanner.classList.toggle('hidden', !hasActiveFilter);
            if (hasActiveFilter) {
                const parts = [];
                if (normalizedQuery) parts.push(`"${state.query.trim()}"`);
                if (normalizedCampus !== 'all') parts.push(state.campus);
                if (normalizedCategory !== 'all') parts.push(state.category);
                filterBannerText.textContent = `Showing ${visibleCount} ${visibleCount === 1 ? 'item' : 'items'} for ${parts.join(' · ')}`;
            }
        }

        if (emptyState) {
            emptyState.classList.toggle('hidden', visibleCount > 0);
        }

        updateCategoryHighlight();

        if (scrollToMarket && marketSection) {
            marketSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }
    };

    const resetFilters = () => {
        state.query = '';
        state.campus = 'all';
        state.category = 'all';
        if (searchInput) searchInput.value = '';
        if (campusSelect) campusSelect.value = 'all';
        applyFilters(false);
    };

    searchForm?.addEventListener('submit', (event) => {
        event.preventDefault();
        state.query = searchInput?.value || '';
        state.campus = campusSelect?.value || 'all';
        applyFilters(true);
    });

    searchInput?.addEventListener('input', () => {
        state.query = searchInput.value;
        applyFilters(false);
    });

    campusSelect?.addEventListener('change', () => {
        state.campus = campusSelect.value;
        applyFilters(false);
    });

    categoryButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-category-filter') || 'all';
            if (target === 'freebies') {
                document.getElementById('free-items')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                return;
            }
            state.category = state.category === target ? 'all' : target;
            applyFilters(true);
        });
    });

    quickFilterButtons.forEach((btn) => {
        btn.addEventListener('click', () => {
            const target = btn.getAttribute('data-quick-filter') || '';
            if (target === 'free') {
                document.getElementById('free-items')?.scrollIntoView({ behavior: 'smooth', block: 'start' });
                return;
            }
            state.category = target;
            applyFilters(true);
        });
    });

    resetButtons.forEach((btn) => {
        btn.addEventListener('click', (event) => {
            event.preventDefault();
            resetFilters();
        });
    });

    // FAQ accordion
    document.querySelectorAll('[data-faq-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            const item = trigger.closest('[data-faq-item]');
            const panel = item?.querySelector('[data-faq-panel]');
            const icon = trigger.querySelector('[data-faq-icon]');
            if (!panel) return;

            const isExpanded = trigger.getAttribute('aria-expanded') === 'true';
            const nextExpanded = !isExpanded;

            trigger.setAttribute('aria-expanded', String(nextExpanded));
            panel.classList.toggle('hidden', !nextExpanded);
            if (icon) {
                icon.textContent = nextExpanded ? '−' : '+';
            }
        });
    });

    // Password visibility toggle
    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = button.parentElement?.querySelector('input');
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';

            const eyeOpen = button.querySelector('[data-eye-open]');
            const eyeClosed = button.querySelector('[data-eye-closed]');
            eyeOpen?.classList.toggle('hidden', isPassword);
            eyeClosed?.classList.toggle('hidden', !isPassword);
        });
    });

    // Campus bar left-to-right seamless GSAP loop
    const campusMarquee = document.querySelector('[data-campus-marquee]');
    const campusTrack = document.querySelector('[data-campus-track]');
    const campusSet = document.querySelector('[data-campus-set]');

    if (
        campusMarquee &&
        campusTrack &&
        campusSet &&
        !window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
        let campusTween = null;

        const initCampusLoop = () => {
            const setWidth = campusSet.getBoundingClientRect().width;
            if (!setWidth) return;

            const previousProgress = campusTween ? campusTween.progress() : 0;
            campusTween?.kill();

            campusTween = gsap.fromTo(
                campusTrack,
                { x: -setWidth },
                {
                    x: 0,
                    duration: 24,
                    ease: 'none',
                    repeat: -1,
                }
            );

            if (previousProgress > 0) {
                campusTween.progress(previousProgress);
            }
        };

        initCampusLoop();

        campusMarquee.addEventListener('mouseenter', () => {
            if (campusTween) {
                gsap.to(campusTween, { timeScale: 0, duration: 0.35, overwrite: true });
            }
        });

        campusMarquee.addEventListener('mouseleave', () => {
            if (campusTween) {
                gsap.to(campusTween, { timeScale: 1, duration: 0.35, overwrite: true });
            }
        });

        window.addEventListener('resize', initCampusLoop);
    }

    // How It Works dynamic subject-tracking GSAP scroll ribbon
    const ropeTimeline = document.querySelector('[data-rope-timeline]');
    const ropeSvg = document.querySelector('[data-rope-svg]');
    const ropeBgPath = document.querySelector('[data-rope-bg-path]');
    const ropeFill = document.querySelector('[data-rope-fill]');
    const ropeStitch = document.querySelector('[data-rope-stitch]');
    const ropeSteps = Array.from(document.querySelectorAll('[data-rope-step]'));
    const ropeSubjects = Array.from(document.querySelectorAll('[data-rope-subject]'));
    const ropeCta = ropeTimeline?.querySelector('[data-rope-cta]');

    if (ropeTimeline && ropeSvg && ropeBgPath && ropeFill && ropeSubjects.length > 0) {
        const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let ribbonScrollTween = null;
        let resizeTimer = null;

        const buildRibbonPath = () => {
            const timelineRect = ropeTimeline.getBoundingClientRect();
            const width = timelineRect.width;
            const height = timelineRect.height;

            if (!width || !height) return;

            ropeSvg.setAttribute('viewBox', `0 0 ${width} ${height}`);

            const strokeWidth = window.innerWidth >= 1024 ? 112 : 48;
            ropeBgPath.setAttribute('stroke-width', String(strokeWidth));
            ropeFill.setAttribute('stroke-width', String(strokeWidth));

            const points = [{ x: width * 0.14, y: -60 }];

            ropeSubjects.forEach((subject) => {
                const rect = subject.getBoundingClientRect();
                points.push({
                    x: rect.left - timelineRect.left + rect.width / 2,
                    y: rect.top - timelineRect.top + rect.height / 2,
                });
            });

            if (ropeCta) {
                const ctaRect = ropeCta.getBoundingClientRect();
                points.push({
                    x: ctaRect.left - timelineRect.left + ctaRect.width / 2,
                    y: ctaRect.top - timelineRect.top + 44,
                });
            } else {
                const lastPoint = points[points.length - 1];
                points.push({ x: lastPoint.x, y: height + 60 });
            }

            let pathD = `M ${points[0].x.toFixed(1)} ${points[0].y.toFixed(1)}`;
            for (let i = 0; i < points.length - 1; i += 1) {
                const p1 = points[i];
                const p2 = points[i + 1];
                const midY = ((p1.y + p2.y) / 2).toFixed(1);
                pathD += ` C ${p1.x.toFixed(1)} ${midY}, ${p2.x.toFixed(1)} ${midY}, ${p2.x.toFixed(1)} ${p2.y.toFixed(1)}`;
            }

            ropeBgPath.setAttribute('d', pathD);
            ropeFill.setAttribute('d', pathD);
            ropeStitch?.setAttribute('d', pathD);

            if (reducedMotion) {
                ropeFill.style.strokeDasharray = 'none';
                ropeFill.style.strokeDashoffset = '0';
                if (ropeStitch) {
                    ropeStitch.style.strokeDasharray = 'none';
                    ropeStitch.style.strokeDashoffset = '0';
                }
                return;
            }

            const totalLength = ropeFill.getTotalLength();
            const animatedPaths = ropeStitch ? [ropeFill, ropeStitch] : [ropeFill];

            animatedPaths.forEach((pathEl) => {
                pathEl.style.strokeDasharray = String(totalLength);
                pathEl.style.strokeDashoffset = String(totalLength);
            });

            ribbonScrollTween?.scrollTrigger?.kill();
            ribbonScrollTween?.kill();

            ribbonScrollTween = gsap.fromTo(
                animatedPaths,
                { strokeDashoffset: totalLength },
                {
                    strokeDashoffset: 0,
                    ease: 'none',
                    scrollTrigger: {
                        trigger: ropeTimeline,
                        start: 'top 65%',
                        end: ropeCta ? 'bottom 90%' : 'bottom 78%',
                        scrub: 0.7,
                    },
                }
            );
        };

        buildRibbonPath();

        if (!reducedMotion) {
            ropeSteps.forEach((step) => {
                const card = step.querySelector('[data-rope-card]');
                const subject = step.querySelector('[data-rope-subject]');
                const side = card?.getAttribute('data-side');
                const fromX = side === 'left' ? -40 : 40;

                if (card) {
                    gsap.fromTo(
                        card,
                        { x: fromX, y: 18, opacity: 0 },
                        {
                            x: 0,
                            y: 0,
                            opacity: 1,
                            duration: 0.65,
                            ease: 'power3.out',
                            scrollTrigger: {
                                trigger: step,
                                start: 'top 82%',
                                toggleActions: 'play none none reverse',
                            },
                        }
                    );
                }

                if (subject) {
                    gsap.fromTo(
                        subject,
                        { scale: 0.94, y: 16, opacity: 0 },
                        {
                            scale: 1,
                            y: 0,
                            opacity: 1,
                            duration: 0.65,
                            ease: 'power2.out',
                            scrollTrigger: {
                                trigger: step,
                                start: 'top 82%',
                                toggleActions: 'play none none reverse',
                            },
                        }
                    );
                }
            });

            if (ropeCta) {
                const ctaCard = ropeCta.querySelector('[data-rope-cta-card]');
                const ctaGlow = ropeCta.querySelector('[data-rope-cta-glow]');
                const ctaShine = ropeCta.querySelector('[data-rope-cta-shine]');
                const ctaDot = ropeCta.querySelector('[data-rope-cta-dot]');
                const ctaItems = Array.from(ropeCta.querySelectorAll('[data-rope-cta-item]'));
                const ctaHammer = ropeCta.querySelector('[data-cta-hammer]');
                const sparkRight = ropeCta.querySelector('[data-hammer-spark-right]');
                const sparkLeft = ropeCta.querySelector('[data-hammer-spark-left]');
                const pegRight = ropeCta.querySelector('[data-cta-peg-right]');
                const pegLeft = ropeCta.querySelector('[data-cta-peg-left]');

                const ctaTl = gsap.timeline({
                    scrollTrigger: {
                        trigger: ropeCta,
                        start: 'top 86%',
                        toggleActions: 'play none none reverse',
                    },
                });

                if (ctaGlow) {
                    ctaTl.fromTo(
                        ctaGlow,
                        { scale: 0.4, opacity: 0 },
                        { scale: 1.1, opacity: 1, duration: 0.8, ease: 'power2.out' },
                        0.05
                    );

                    gsap.to(ctaGlow, {
                        scale: 1.18,
                        opacity: 0.75,
                        duration: 2.4,
                        repeat: -1,
                        yoyo: true,
                        ease: 'sine.inOut',
                    });
                }

                if (ctaItems.length > 0) {
                    ctaTl.fromTo(
                        ctaItems,
                        { y: 18, opacity: 0 },
                        { y: 0, opacity: 1, duration: 0.55, stagger: 0.09, ease: 'power3.out' },
                        0.12
                    );
                }

                if (ctaDot) {
                    gsap.to(ctaDot, {
                        scale: 1.35,
                        opacity: 0.55,
                        duration: 1.4,
                        repeat: -1,
                        yoyo: true,
                        ease: 'sine.inOut',
                    });
                }

                if (ctaCard && ctaHammer) {
                    gsap.set(ctaCard, {
                        transformOrigin: '50% 8%',
                        rotation: 0,
                        y: 0,
                    });
                    gsap.set(ctaHammer, {
                        transformOrigin: '78% 82%',
                        opacity: 0,
                    });

                    const hammerTl = gsap.timeline({
                        paused: true,
                        repeat: -1,
                        repeatDelay: 4.5,
                    });

                    hammerTl
                        .set(ctaHammer, {
                            left: '82%',
                            top: -46,
                            scaleX: 1,
                            rotation: 28,
                            y: -16,
                            opacity: 0,
                        })
                        .to(ctaHammer, {
                            opacity: 1,
                            y: -4,
                            rotation: 44,
                            duration: 0.34,
                            ease: 'power2.out',
                        })
                        .to(ctaHammer, {
                            rotation: -28,
                            y: 12,
                            duration: 0.14,
                            ease: 'power4.in',
                        })
                        .addLabel('rightHit')
                        .to(
                            ctaCard,
                            {
                                rotation: 4.8,
                                y: 6,
                                duration: 0.48,
                                ease: 'elastic.out(1, 0.52)',
                            },
                            'rightHit'
                        );

                    if (sparkRight) {
                        hammerTl.fromTo(
                            sparkRight,
                            { scale: 0.3, opacity: 1 },
                            { scale: 1.35, opacity: 0, duration: 0.38, ease: 'power2.out' },
                            'rightHit'
                        );
                    }

                    if (pegRight) {
                        hammerTl
                            .to(pegRight, { y: 4, duration: 0.08, ease: 'power2.in' }, 'rightHit')
                            .to(pegRight, { y: 0, duration: 0.16, ease: 'power2.out' }, 'rightHit+=0.08');
                    }

                    hammerTl
                        .to(
                            ctaHammer,
                            {
                                rotation: 16,
                                y: -10,
                                duration: 0.22,
                                ease: 'power2.out',
                            },
                            'rightHit'
                        )
                        .to(
                            ctaHammer,
                            {
                                left: '10%',
                                scaleX: -1,
                                rotation: 34,
                                y: -26,
                                duration: 0.72,
                                ease: 'power2.inOut',
                            },
                            'rightHit+=0.26'
                        )
                        .to(
                            ctaCard,
                            {
                                rotation: 4.35,
                                duration: 0.65,
                                ease: 'sine.inOut',
                            },
                            'rightHit+=0.55'
                        )
                        .to(
                            ctaCard,
                            {
                                rotation: 4.75,
                                duration: 0.65,
                                ease: 'sine.inOut',
                            },
                            'rightHit+=1.2'
                        )
                        .to(
                            ctaHammer,
                            {
                                rotation: 46,
                                y: -34,
                                duration: 0.22,
                                ease: 'power2.out',
                            },
                            'rightHit+=1.64'
                        )
                        .to(
                            ctaHammer,
                            {
                                rotation: -26,
                                y: -6,
                                duration: 0.14,
                                ease: 'power4.in',
                            },
                            'rightHit+=1.86'
                        )
                        .addLabel('leftHit', 'rightHit+=2.0')
                        .to(
                            ctaCard,
                            {
                                rotation: 0,
                                y: 0,
                                duration: 0.68,
                                ease: 'elastic.out(1, 0.45)',
                            },
                            'leftHit'
                        );

                    if (sparkLeft) {
                        hammerTl.fromTo(
                            sparkLeft,
                            { scale: 0.3, opacity: 1 },
                            { scale: 1.35, opacity: 0, duration: 0.38, ease: 'power2.out' },
                            'leftHit'
                        );
                    }

                    if (pegLeft) {
                        hammerTl
                            .to(pegLeft, { y: 4, duration: 0.08, ease: 'power2.in' }, 'leftHit')
                            .to(pegLeft, { y: 0, duration: 0.16, ease: 'power2.out' }, 'leftHit+=0.08');
                    }

                    if (ctaShine) {
                        hammerTl.fromTo(
                            ctaShine,
                            { xPercent: -120, opacity: 0 },
                            { xPercent: 420, opacity: 1, duration: 0.95, ease: 'power2.inOut' },
                            'leftHit+=0.08'
                        );
                    }

                    hammerTl.to(
                        ctaHammer,
                        {
                            rotation: 20,
                            y: -28,
                            opacity: 0,
                            duration: 0.34,
                            ease: 'power2.in',
                        },
                        'leftHit+=0.18'
                    );

                    let isInView = false;
                    let isHoveringCta = false;

                    hammerTl.eventCallback('onRepeat', () => {
                        if (isHoveringCta) {
                            hammerTl.pause();
                        }
                    });

                    ropeCta.addEventListener('mouseenter', () => {
                        isHoveringCta = true;
                    });

                    ropeCta.addEventListener('mouseleave', () => {
                        isHoveringCta = false;
                        if (isInView && hammerTl.paused()) {
                            hammerTl.play();
                        }
                    });

                    ScrollTrigger.create({
                        trigger: ropeCta,
                        start: 'top 82%',
                        onEnter: () => {
                            isInView = true;
                            if (!isHoveringCta) {
                                hammerTl.play();
                            }
                        },
                        onEnterBack: () => {
                            isInView = true;
                            if (!isHoveringCta) {
                                hammerTl.play();
                            }
                        },
                        onLeave: () => {
                            isInView = false;
                            hammerTl.pause();
                        },
                        onLeaveBack: () => {
                            isInView = false;
                            hammerTl.pause();
                        },
                    });
                }
            }
        }

        window.addEventListener('load', () => {
            buildRibbonPath();
            ScrollTrigger.refresh();
        });

        window.addEventListener('resize', () => {
            window.clearTimeout(resizeTimer);
            resizeTimer = window.setTimeout(() => {
                buildRibbonPath();
                ScrollTrigger.refresh();
            }, 120);
        });
    }

    // Trust stats count-up / count-down GSAP ScrollTrigger animation
    const trustStats = document.querySelector('[data-trust-stats]');
    const statCounters = Array.from(document.querySelectorAll('[data-stat-counter]'));

    if (
        trustStats &&
        statCounters.length > 0 &&
        !window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
        statCounters.forEach((counter) => {
            const rawTo = counter.getAttribute('data-count-to') || '0';
            const fromVal = Number(counter.getAttribute('data-count-from') || 0);
            const toVal = Number(rawTo);
            const decimals = rawTo.includes('.') ? rawTo.split('.')[1].length : 0;
            const prefix = counter.getAttribute('data-prefix') || '';
            const suffix = counter.getAttribute('data-suffix') || '';

            const state = { value: fromVal };
            const renderValue = () => {
                const formatted =
                    decimals > 0
                        ? state.value.toLocaleString(undefined, {
                              minimumFractionDigits: decimals,
                              maximumFractionDigits: decimals,
                          })
                        : Math.round(state.value).toLocaleString();
                counter.textContent = `${prefix}${formatted}${suffix}`;
            };

            renderValue();

            gsap.to(state, {
                value: toVal,
                duration: 1.6,
                ease: 'power2.out',
                onUpdate: renderValue,
                scrollTrigger: {
                    trigger: trustStats,
                    start: 'top 85%',
                    once: true,
                },
            });
        });
    }

    // Marketplace & Full Shopping Cart (navbar drawer + /cart page + Add to cart buttons)
    const cartDropdown = document.querySelector('[data-cart-dropdown]');
    const cartToggle = document.querySelector('[data-cart-toggle]');
    const cartPanel = document.querySelector('[data-cart-panel]');
    const cartCountEl = document.querySelector('[data-cart-count]');
    const cartItemsEl = document.querySelector('[data-cart-items]');
    const cartEmptyEl = document.querySelector('[data-cart-empty]');
    const cartFooterEl = document.querySelector('[data-cart-footer]');
    const cartTotalEl = document.querySelector('[data-cart-total]');
    const cartClearBtn = document.querySelector('[data-cart-clear]');
    const fullCartPage = document.querySelector('[data-full-cart-page]');
    const fullCartItemsEl = document.querySelector('[data-full-cart-items]');
    const fullCartEmptyEl = document.querySelector('[data-full-cart-empty]');
    const fullCartBreadcrumbCountEl = document.querySelector('[data-full-cart-breadcrumb-count]');
    const fullCartCountLabelEl = document.querySelector('[data-full-cart-count-label]');
    const fullCartSellersEl = document.querySelector('[data-full-cart-sellers]');
    const fullCartSubtotalCountEl = document.querySelector('[data-full-cart-subtotal-count]');
    const fullCartSubtotalEl = document.querySelector('[data-full-cart-subtotal]');
    const fullCartTotalEl = document.querySelector('[data-full-cart-total]');
    const checkoutPage = document.querySelector('[data-checkout-page]');
    const checkoutItemsEl = document.querySelector('[data-checkout-items]');
    const checkoutEmptyEl = document.querySelector('[data-checkout-empty]');
    const checkoutCountLabelEl = document.querySelector('[data-checkout-count-label]');
    const checkoutSubtotalEl = document.querySelector('[data-checkout-subtotal]');
    const checkoutTotalEl = document.querySelector('[data-checkout-total]');
    const paymentPage = document.querySelector('[data-payment-page]');
    const confirmedPage = document.querySelector('[data-confirmed-page]');
    const orderPage = document.querySelector('[data-order-page]');
    const addToCartButtons = Array.from(document.querySelectorAll('[data-add-to-cart]'));

    if (cartDropdown || fullCartPage || checkoutPage || paymentPage || confirmedPage || orderPage || addToCartButtons.length > 0) {
        const CART_KEY = 'psanisit_cart';

        const loadCart = () => {
            try {
                const parsed = JSON.parse(window.localStorage.getItem(CART_KEY) || '[]');
                return Array.isArray(parsed) ? parsed : [];
            } catch {
                return [];
            }
        };

        let cart = loadCart();

        const saveCart = () => {
            try {
                window.localStorage.setItem(CART_KEY, JSON.stringify(cart));
            } catch {
                // Ignore storage quota errors
            }
        };

        const parsePrice = (priceText) => {
            const match = String(priceText).replace(/,/g, '').match(/\d+(?:\.\d+)?/);
            return match ? Number(match[0]) : 0;
        };

        const formatMoney = (amount) =>
            `$${Number(amount).toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2,
            })}`;

        const formatItemPrice = (priceText, qty = 1) => {
            const raw = String(priceText || '');
            const match = raw.replace(/,/g, '').match(/\d+(?:\.\d+)?/);
            if (match && raw.includes('$')) {
                return formatMoney(Number(match[0]) * qty);
            }
            return raw || '$0.00';
        };

        const renderFullCart = (totalQty, totalPrice) => {
            if (!fullCartPage) return;

            const itemLabel = `${totalQty} ${totalQty === 1 ? 'item' : 'items'}`;
            const uniqueSellers = new Set(
                cart.map((entry) => entry.seller || entry.campus || 'Verified Student')
            ).size;

            if (fullCartBreadcrumbCountEl) fullCartBreadcrumbCountEl.textContent = itemLabel;
            if (fullCartCountLabelEl) fullCartCountLabelEl.textContent = itemLabel;
            if (fullCartSellersEl) {
                fullCartSellersEl.textContent = `${uniqueSellers} verified ${uniqueSellers === 1 ? 'seller' : 'sellers'}`;
            }
            if (fullCartSubtotalCountEl) fullCartSubtotalCountEl.textContent = String(totalQty);
            if (fullCartSubtotalEl) fullCartSubtotalEl.textContent = formatMoney(totalPrice);
            if (fullCartTotalEl) fullCartTotalEl.textContent = formatMoney(totalPrice);
            if (fullCartEmptyEl) fullCartEmptyEl.classList.toggle('hidden', cart.length > 0);

            if (!fullCartItemsEl) return;

            fullCartItemsEl.replaceChildren();

            cart.forEach((item, index) => {
                const qty = item.qty || 1;
                const campusCode = item.campusCode || (item.campus || 'Campus').split(' ')[0];
                const condition = item.condition || 'Good';
                const seller = item.seller || 'Verified Student';
                const pickupSpot = item.pickupSpot || item.campus || 'Campus Meetup';

                const card = document.createElement('div');
                card.className = 'flex flex-col gap-4 rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-4 sm:flex-row sm:items-center sm:justify-between';

                const left = document.createElement('div');
                left.className = 'flex min-w-0 items-start gap-4';

                const img = document.createElement('img');
                img.src = item.image || '';
                img.alt = item.title || '';
                img.className = 'h-20 w-24 shrink-0 rounded-xl bg-white object-cover shadow-2xs';

                const details = document.createElement('div');
                details.className = 'min-w-0 flex-1';

                const badges = document.createElement('div');
                badges.className = 'flex flex-wrap items-center gap-1.5';

                const campusBadge = document.createElement('span');
                campusBadge.className = 'rounded-full bg-[#E2EBFA] px-2.5 py-0.5 text-[11px] font-bold text-[#0F1B2D]';
                campusBadge.textContent = campusCode;

                const condBadge = document.createElement('span');
                condBadge.className = 'rounded-full bg-[#D1F5E0] px-2.5 py-0.5 text-[11px] font-semibold text-[#006A4E]';
                condBadge.textContent = condition;

                badges.append(campusBadge, condBadge);

                const titleEl = document.createElement('h3');
                titleEl.className = 'mt-1.5 text-sm font-bold text-[#0F1B2D] sm:text-base';
                titleEl.textContent = item.title || '';

                const metaEl = document.createElement('p');
                metaEl.className = 'mt-0.5 text-xs text-slate-500';
                metaEl.textContent = `Seller: ${seller} · ${pickupSpot}`;

                const controls = document.createElement('div');
                controls.className = 'mt-3 flex flex-wrap items-center gap-3 text-xs';

                const stepper = document.createElement('div');
                stepper.className = 'inline-flex items-center rounded-xl border border-[#DCE6F5] bg-white px-1 py-0.5 shadow-2xs';

                const decBtn = document.createElement('button');
                decBtn.type = 'button';
                decBtn.setAttribute('aria-label', `Decrease quantity of ${item.title}`);
                decBtn.className = 'flex h-6 w-6 items-center justify-center rounded-lg font-bold text-slate-600 transition hover:bg-slate-100';
                decBtn.textContent = '−';
                decBtn.addEventListener('click', () => {
                    if (qty > 1) {
                        item.qty = qty - 1;
                    } else {
                        cart.splice(index, 1);
                    }
                    saveCart();
                    renderCart();
                });

                const qtySpan = document.createElement('span');
                qtySpan.className = 'min-w-6 text-center font-bold text-[#0F1B2D] tabular-nums';
                qtySpan.textContent = String(qty);

                const incBtn = document.createElement('button');
                incBtn.type = 'button';
                incBtn.setAttribute('aria-label', `Increase quantity of ${item.title}`);
                incBtn.className = 'flex h-6 w-6 items-center justify-center rounded-lg font-bold text-slate-300';
                incBtn.disabled = true;
                incBtn.textContent = '+';

                stepper.append(decBtn, qtySpan, incBtn);

                const saveLaterBtn = document.createElement('button');
                saveLaterBtn.type = 'button';
                saveLaterBtn.className = 'font-semibold text-[#006B4F] transition hover:underline';
                saveLaterBtn.textContent = item.savedForLater ? 'Saved' : 'Save for later';
                saveLaterBtn.addEventListener('click', () => {
                    item.savedForLater = !item.savedForLater;
                    saveCart();
                    renderCart();
                });

                const dot = document.createElement('span');
                dot.className = 'text-slate-300';
                dot.textContent = '·';

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'font-semibold text-rose-600 transition hover:text-rose-700 hover:underline';
                removeBtn.textContent = 'Remove';
                removeBtn.addEventListener('click', () => {
                    cart.splice(index, 1);
                    saveCart();
                    renderCart();
                });

                controls.append(stepper, saveLaterBtn, dot, removeBtn);
                details.append(badges, titleEl, metaEl, controls);
                left.append(img, details);

                const right = document.createElement('div');
                right.className = 'flex shrink-0 flex-row items-baseline justify-between gap-2 border-t border-[#DCE6F5] pt-3 sm:flex-col sm:items-end sm:border-t-0 sm:pt-0';

                const priceEl = document.createElement('span');
                priceEl.className = 'text-lg font-bold text-[#006B4F] tabular-nums';
                priceEl.textContent = formatItemPrice(item.price, qty);

                right.appendChild(priceEl);

                if (item.retail) {
                    const retailEl = document.createElement('span');
                    retailEl.className = 'text-[11px] text-slate-400';
                    retailEl.textContent = item.retail;
                    right.appendChild(retailEl);
                }

                card.append(left, right);
                fullCartItemsEl.appendChild(card);
            });
        };

        const renderCheckoutReview = (totalQty, totalPrice) => {
            if (!checkoutPage) return;

            const itemLabel = `${totalQty} ${totalQty === 1 ? 'item' : 'items'}`;
            const currency = cart[0]?.currency || 'USD';
            const formattedTotal = currency === 'KHR'
                ? `៛${Math.round(totalPrice).toLocaleString()}`
                : formatMoney(totalPrice);
            if (checkoutCountLabelEl) checkoutCountLabelEl.textContent = itemLabel;
            if (checkoutSubtotalEl) checkoutSubtotalEl.textContent = formattedTotal;
            if (checkoutTotalEl) checkoutTotalEl.textContent = formattedTotal;
            if (checkoutEmptyEl) checkoutEmptyEl.classList.toggle('hidden', cart.length > 0);

            if (!checkoutItemsEl) return;

            checkoutItemsEl.replaceChildren();

            cart.forEach((item, index) => {
                const qty = item.qty || 1;
                const campusCode = item.campusCode || (item.campus || 'Campus').split(' ')[0];
                const condition = item.condition || 'Good';
                const seller = item.seller || 'Verified Student';
                const pickupSpot = item.pickupSpot || item.campus || 'Campus Meetup';

                const card = document.createElement('div');
                card.className = 'flex items-center gap-3 rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-3';

                const img = document.createElement('img');
                img.src = item.image || '';
                img.alt = item.title || '';
                img.className = 'h-14 w-14 shrink-0 rounded-xl bg-white object-cover shadow-2xs';

                const body = document.createElement('div');
                body.className = 'min-w-0 flex-1';

                const badges = document.createElement('div');
                badges.className = 'flex flex-wrap items-center gap-1.5';

                const campusBadge = document.createElement('span');
                campusBadge.className = 'rounded-full bg-[#E2EBFA] px-2 py-0.5 text-[10px] font-bold text-[#0F1B2D]';
                campusBadge.textContent = campusCode;

                const condBadge = document.createElement('span');
                condBadge.className = 'rounded-full bg-[#D1F5E0] px-2 py-0.5 text-[10px] font-semibold text-[#006A4E]';
                condBadge.textContent = condition;

                badges.append(campusBadge, condBadge);

                const titleEl = document.createElement('p');
                titleEl.className = 'mt-1 truncate text-xs font-bold text-[#0F1B2D]';
                titleEl.textContent = item.title || '';

                const metaEl = document.createElement('p');
                metaEl.className = 'mt-0.5 truncate text-[11px] text-slate-500';
                metaEl.textContent = `Seller: ${seller} · ${pickupSpot}`;

                body.append(badges, titleEl, metaEl);

                const right = document.createElement('div');
                right.className = 'flex shrink-0 flex-col items-end gap-1';

                const priceEl = document.createElement('span');
                priceEl.className = 'text-sm font-bold text-[#006B4F] tabular-nums';
                priceEl.textContent = formatItemPrice(item.price, qty);

                const removeBtn = document.createElement('button');
                removeBtn.type = 'button';
                removeBtn.className = 'text-[11px] font-semibold text-rose-600 transition hover:underline';
                removeBtn.textContent = 'Remove';
                removeBtn.addEventListener('click', () => {
                    cart.splice(index, 1);
                    saveCart();
                    renderCart();
                });

                right.append(priceEl, removeBtn);
                card.append(img, body, right);
                checkoutItemsEl.appendChild(card);
            });
        };

        const renderCart = () => {
            const totalQty = cart.reduce((sum, item) => sum + (item.qty || 1), 0);
            const totalPrice = cart.reduce((sum, item) => sum + parsePrice(item.price) * (item.qty || 1), 0);

            if (cartCountEl) {
                cartCountEl.textContent = String(totalQty);
            }

            if (cartTotalEl) {
                cartTotalEl.textContent = `$${totalPrice.toLocaleString()}`;
            }

            if (cartEmptyEl) {
                cartEmptyEl.classList.toggle('hidden', cart.length > 0);
            }

            if (cartFooterEl) {
                cartFooterEl.classList.toggle('hidden', cart.length === 0);
            }

            if (cartItemsEl) {
                cartItemsEl.replaceChildren();

                cart.forEach((item, index) => {
                    const row = document.createElement('div');
                    row.className = 'flex items-center gap-3 py-3';

                    const img = document.createElement('img');
                    img.src = item.image || '';
                    img.alt = item.title || '';
                    img.className = 'h-11 w-14 shrink-0 rounded-lg bg-slate-100 object-cover';

                    const meta = document.createElement('div');
                    meta.className = 'min-w-0 flex-1';

                    const titleEl = document.createElement('p');
                    titleEl.className = 'truncate text-xs font-semibold text-slate-900';
                    titleEl.textContent = item.title || '';

                    const subEl = document.createElement('p');
                    subEl.className = 'mt-0.5 text-[11px] text-slate-500';
                    subEl.textContent = `${item.price} · Qty ${item.qty || 1}`;

                    meta.append(titleEl, subEl);

                    const removeBtn = document.createElement('button');
                    removeBtn.type = 'button';
                    removeBtn.setAttribute('data-cart-remove', String(index));
                    removeBtn.setAttribute('aria-label', `Remove ${item.title}`);
                    removeBtn.className = 'rounded-lg px-2 py-1 text-xs font-semibold text-slate-400 transition hover:bg-rose-50 hover:text-rose-600';
                    removeBtn.textContent = '×';

                    removeBtn.addEventListener('click', () => {
                        cart.splice(index, 1);
                        saveCart();
                        renderCart();
                    });

                    row.append(img, meta, removeBtn);
                    cartItemsEl.appendChild(row);
                });
            }

            renderFullCart(totalQty, totalPrice);
            renderCheckoutReview(totalQty, totalPrice);
        };

        renderCart();

        if (cartDropdown && cartToggle && cartPanel) {
            const closeCartPanel = () => {
                cartPanel.classList.add('hidden');
                cartToggle.setAttribute('aria-expanded', 'false');
            };

            cartToggle.addEventListener('click', (event) => {
                event.stopPropagation();
                const isHidden = cartPanel.classList.toggle('hidden');
                cartToggle.setAttribute('aria-expanded', String(!isHidden));
            });

            document.addEventListener('click', (event) => {
                if (!cartDropdown.contains(event.target)) {
                    closeCartPanel();
                }
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape') {
                    const panelWasOpen = !cartPanel.classList.contains('hidden');
                    closeCartPanel();

                    if (panelWasOpen) {
                        cartToggle.focus();
                    }
                }
            });
        }

        cartClearBtn?.addEventListener('click', () => {
            cart = [];
            saveCart();
            renderCart();
        });

        addToCartButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const title = button.getAttribute('data-item-title') || '';
                const price = button.getAttribute('data-item-price') || '';
                const campus = button.getAttribute('data-item-campus') || '';
                const campusCode = button.getAttribute('data-item-campus-code') || campus.split(' ')[0];
                const condition = button.getAttribute('data-item-condition') || 'Good';
                const seller = button.getAttribute('data-item-seller') || 'Verified Student';
                const pickupSpot = button.getAttribute('data-item-pickup') || campus;
                const retail = button.getAttribute('data-item-retail') || '';
                const image = button.getAttribute('data-item-image') || '';
                const listingId = button.getAttribute('data-item-id') || '';
                const sellerId = button.getAttribute('data-item-seller-id') || '';
                const currency = button.getAttribute('data-item-currency') || 'USD';

                const existing = cart.find((entry) => entry.listingId === listingId && listingId !== '');
                if (existing) {
                    existing.qty = 1;
                } else {
                    cart.push({
                        listingId,
                        sellerId,
                        currency,
                        title,
                        price,
                        campus,
                        campusCode,
                        condition,
                        seller,
                        pickupSpot,
                        retail,
                        image,
                        qty: 1,
                    });
                }

                saveCart();
                renderCart();

                const label = button.querySelector('[data-add-label]');
                if (label) {
                    const defaultText = button.getAttribute('data-default-label') || 'Add to cart';
                    label.textContent = 'Added!';
                    window.setTimeout(() => {
                        label.textContent = defaultText;
                    }, 1200);
                }
            });
        });

        if (checkoutPage) {
            const checkoutGroupNoteEl = checkoutPage.querySelector('[data-checkout-group-note]');
            const orderableItems = cart.filter((item) => item.listingId);
            if (orderableItems.length > 0) {
                const firstGroup = orderableItems[0];
                cart = orderableItems.filter((item) =>
                    String(item.sellerId) === String(firstGroup.sellerId) && item.currency === firstGroup.currency
                );
                const remainingCount = orderableItems.length - cart.length;
                if (remainingCount > 0 && checkoutGroupNoteEl) {
                    checkoutGroupNoteEl.textContent = `${remainingCount} other cart item(s) from different seller or currency groups will stay in your cart.`;
                    checkoutGroupNoteEl.classList.remove('hidden');
                }
            }

            renderCheckoutReview(
                cart.reduce((sum, item) => sum + (item.qty || 1), 0),
                cart.reduce((sum, item) => sum + parsePrice(item.price) * (item.qty || 1), 0),
            );

            const CHECKOUT_KEY = 'psanisit_checkout';
            const meetupSpotCards = Array.from(checkoutPage.querySelectorAll('[data-meetup-spot]'));
            const timeSlotButtons = Array.from(checkoutPage.querySelectorAll('[data-time-slot]'));
            const checkoutFields = Array.from(checkoutPage.querySelectorAll('[data-checkout-field]'));
            const continueBtn = checkoutPage.querySelector('[data-checkout-continue]');
            const checkoutForm = checkoutPage.querySelector('[data-checkout-form]');
            const timeSlotInput = checkoutPage.querySelector('[name="meetup_time_slot"]');
            const feedbackEl = checkoutPage.querySelector('[data-checkout-feedback]');
            const continueLabel = checkoutPage.querySelector('[data-checkout-button-label]');

            const loadCheckoutState = () => {
                try {
                    return JSON.parse(window.localStorage.getItem(CHECKOUT_KEY) || '{}') || {};
                } catch {
                    return {};
                }
            };

            const checkoutState = loadCheckoutState();

            const saveCheckoutState = () => {
                try {
                    window.localStorage.setItem(CHECKOUT_KEY, JSON.stringify(checkoutState));
                } catch {
                    // Ignore storage quota errors
                }
            };

            const applyMeetupSpotStyles = (selectedTitle) => {
                meetupSpotCards.forEach((card) => {
                    const isSelected = card.getAttribute('data-spot-title') === selectedTitle;
                    const radio = card.querySelector('input[type="radio"]');
                    if (radio) radio.checked = isSelected;
                    card.classList.toggle('border-[#006B4F]', isSelected);
                    card.classList.toggle('bg-[#E8F8EF]', isSelected);
                    card.classList.toggle('border-[#DCE6F5]', !isSelected);
                    card.classList.toggle('bg-[#EFF4FD]', !isSelected);
                });
            };

            const applyTimeSlotStyles = (selectedSlot) => {
                timeSlotButtons.forEach((btn) => {
                    const isSelected = btn.getAttribute('data-time-slot') === selectedSlot;
                    btn.setAttribute('aria-pressed', String(isSelected));
                    btn.classList.toggle('bg-[#006B4F]', isSelected);
                    btn.classList.toggle('text-white', isSelected);
                    btn.classList.toggle('shadow-2xs', isSelected);
                    btn.classList.toggle('border', !isSelected);
                    btn.classList.toggle('border-[#DCE6F5]', !isSelected);
                    btn.classList.toggle('bg-[#EFF4FD]', !isSelected);
                    btn.classList.toggle('text-[#0F1B2D]', !isSelected);
                });
            };

            checkoutFields.forEach((field) => {
                const key = field.getAttribute('data-checkout-field');
                if (key && checkoutState[key]) {
                    field.value = checkoutState[key];
                }
                field.addEventListener('input', () => {
                    if (key) {
                        checkoutState[key] = field.value;
                        saveCheckoutState();
                    }
                });
            });

            if (checkoutState.meetupSpot) {
                applyMeetupSpotStyles(checkoutState.meetupSpot);
            }

            if (checkoutState.timeSlot) {
                applyTimeSlotStyles(checkoutState.timeSlot);
                if (timeSlotInput) timeSlotInput.value = checkoutState.timeSlot;
            }

            meetupSpotCards.forEach((card) => {
                card.addEventListener('click', () => {
                    const title = card.getAttribute('data-spot-title') || '';
                    checkoutState.meetupSpot = title;
                    applyMeetupSpotStyles(title);
                    saveCheckoutState();
                });
            });

            timeSlotButtons.forEach((btn) => {
                btn.addEventListener('click', () => {
                    const slot = btn.getAttribute('data-time-slot') || '';
                    checkoutState.timeSlot = slot;
                    if (timeSlotInput) timeSlotInput.value = slot;
                    applyTimeSlotStyles(slot);
                    saveCheckoutState();
                });
            });

            checkoutForm?.addEventListener('submit', (event) => {
                const submitButton = event.submitter || continueBtn;
                const listingInputs = Array.from(checkoutForm.querySelectorAll('[data-listing-id-input]'));
                listingInputs.forEach((input) => input.remove());

                cart.filter((item) => item.listingId).forEach((item) => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'listing_ids[]';
                    input.value = item.listingId;
                    input.setAttribute('data-listing-id-input', '');
                    checkoutForm.appendChild(input);
                });

                if (!checkoutForm.querySelector('[name="listing_ids[]"]')) {
                    event.preventDefault();
                    window.location.assign('/cart');
                    return;
                }

                submitButton?.setAttribute('disabled', 'disabled');
                checkoutForm.setAttribute('aria-busy', 'true');
                if (continueLabel) continueLabel.textContent = 'Sending request…';
                if (feedbackEl) {
                    feedbackEl.textContent = 'Sending your reservation request…';
                    feedbackEl.classList.remove('hidden');
                }
                saveCheckoutState();
            });
        }

        if (orderPage) {
            const purchasedListingIds = new Set((orderPage.getAttribute('data-order-listing-ids') || '').split(',').filter(Boolean));
            try {
                const savedCart = JSON.parse(window.localStorage.getItem(CART_KEY) || '[]');
                const remainingCart = Array.isArray(savedCart)
                    ? savedCart.filter((item) => !purchasedListingIds.has(String(item.listingId || '')))
                    : [];
                window.localStorage.setItem(CART_KEY, JSON.stringify(remainingCart));
            } catch {
                // Keep the server order valid even when browser storage is unavailable.
            }
        }

        if (paymentPage) {
            const CHECKOUT_KEY = 'psanisit_checkout';
            const LAST_ORDER_KEY = 'psanisit_last_order';

            let checkoutState = {};
            try {
                checkoutState = JSON.parse(window.localStorage.getItem(CHECKOUT_KEY) || '{}') || {};
            } catch {
                checkoutState = {};
            }

            const paymentItemsEl = paymentPage.querySelector('[data-payment-items]');
            const paymentSubtotalEl = paymentPage.querySelector('[data-payment-subtotal]');
            const paymentTotalEl = paymentPage.querySelector('[data-payment-total]');
            const qrAmountEl = paymentPage.querySelector('[data-payment-qr-amount]');
            const buyerNameEl = paymentPage.querySelector('[data-payment-buyer-name]');
            const meetupSpotEl = paymentPage.querySelector('[data-payment-meetup-spot]');
            const timeSlotEl = paymentPage.querySelector('[data-payment-time-slot]');
            const methodCards = Array.from(paymentPage.querySelectorAll('[data-payment-method]'));
            const khqrPanel = paymentPage.querySelector('[data-khqr-panel]');
            const cashPanel = paymentPage.querySelector('[data-cash-panel]');
            const payBtnLabel = paymentPage.querySelector('[data-pay-btn-label]');
            const completeOrderBtn = paymentPage.querySelector('[data-complete-order]');
            const khqrTimerEl = paymentPage.querySelector('[data-khqr-timer]');

            const totalPrice = cart.reduce((sum, item) => sum + parsePrice(item.price) * (item.qty || 1), 0);

            if (paymentSubtotalEl) paymentSubtotalEl.textContent = formatMoney(totalPrice);
            if (paymentTotalEl) paymentTotalEl.textContent = formatMoney(totalPrice);
            if (qrAmountEl) qrAmountEl.textContent = formatMoney(totalPrice);

            if (buyerNameEl && checkoutState.fullName) buyerNameEl.textContent = checkoutState.fullName;
            if (meetupSpotEl && checkoutState.meetupSpot) meetupSpotEl.textContent = checkoutState.meetupSpot;
            if (timeSlotEl && checkoutState.timeSlot) timeSlotEl.textContent = checkoutState.timeSlot;

            if (paymentItemsEl) {
                paymentItemsEl.replaceChildren();
                if (cart.length === 0) {
                    const emptyNote = document.createElement('p');
                    emptyNote.className = 'rounded-xl bg-[#EFF4FD] px-3 py-3 text-center text-xs text-slate-500';
                    emptyNote.textContent = 'Your cart is empty.';
                    paymentItemsEl.appendChild(emptyNote);
                } else {
                    cart.forEach((item) => {
                        const row = document.createElement('div');
                        row.className = 'flex items-center justify-between gap-3 rounded-xl border border-[#DCE6F5] bg-[#EFF4FD] px-3 py-2.5';

                        const left = document.createElement('div');
                        left.className = 'min-w-0';

                        const title = document.createElement('p');
                        title.className = 'truncate text-xs font-bold text-[#0F1B2D]';
                        title.textContent = item.title || '';

                        const meta = document.createElement('p');
                        meta.className = 'text-[11px] text-slate-500';
                        meta.textContent = `Qty ${item.qty || 1} · ${item.campusCode || item.campus || 'Campus'}`;

                        left.append(title, meta);

                        const price = document.createElement('span');
                        price.className = 'shrink-0 text-xs font-bold text-[#006B4F] tabular-nums';
                        price.textContent = formatItemPrice(item.price, item.qty || 1);

                        row.append(left, price);
                        paymentItemsEl.appendChild(row);
                    });
                }
            }

            let selectedMethod = 'khqr';

            const applyPaymentMethod = (method) => {
                selectedMethod = method;
                methodCards.forEach((card) => {
                    const isSelected = card.getAttribute('data-payment-method') === method;
                    const radio = card.querySelector('input[type="radio"]');
                    if (radio) radio.checked = isSelected;
                    card.classList.toggle('border-[#006B4F]', isSelected);
                    card.classList.toggle('bg-[#E8F8EF]', isSelected);
                    card.classList.toggle('border-[#DCE6F5]', !isSelected);
                    card.classList.toggle('bg-[#EFF4FD]', !isSelected);
                });

                khqrPanel?.classList.toggle('hidden', method !== 'khqr');
                cashPanel?.classList.toggle('hidden', method !== 'cash');

                if (payBtnLabel) {
                    payBtnLabel.textContent = method === 'khqr' ? 'Confirm KHQR Payment' : 'Confirm Cash on Meetup';
                }
            };

            methodCards.forEach((card) => {
                card.addEventListener('click', () => {
                    const method = card.getAttribute('data-payment-method') || 'khqr';
                    applyPaymentMethod(method);
                });
            });

            if (khqrTimerEl) {
                let remainingSeconds = 15 * 60;
                window.setInterval(() => {
                    if (remainingSeconds <= 0) return;
                    remainingSeconds -= 1;
                    const mins = String(Math.floor(remainingSeconds / 60)).padStart(2, '0');
                    const secs = String(remainingSeconds % 60).padStart(2, '0');
                    khqrTimerEl.textContent = `${mins}:${secs}`;
                }, 1000);
            }

            completeOrderBtn?.addEventListener('click', () => {
                const orderId = `PSN-${Math.floor(100000 + Math.random() * 900000)}`;
                const orderSnapshot = {
                    orderId,
                    method: selectedMethod,
                    items: cart,
                    total: totalPrice,
                    buyer: checkoutState.fullName || 'Sokha Chan',
                    meetupSpot: checkoutState.meetupSpot || 'RUPP Hun Sen Library Entrance',
                    timeSlot: checkoutState.timeSlot || 'Today, 2:00 – 4:00 PM',
                    note: checkoutState.note || '',
                };

                try {
                    window.localStorage.setItem(LAST_ORDER_KEY, JSON.stringify(orderSnapshot));
                } catch {
                    // Ignore storage quota errors
                }

                cart = [];
                saveCart();
                renderCart();
            });
        }

        if (confirmedPage) {
            const LAST_ORDER_KEY = 'psanisit_last_order';
            let order = null;
            try {
                order = JSON.parse(window.localStorage.getItem(LAST_ORDER_KEY) || 'null');
            } catch {
                order = null;
            }

            const orderIdEl = confirmedPage.querySelector('[data-confirmed-order-id]');
            const methodEl = confirmedPage.querySelector('[data-confirmed-method]');
            const paymentStatusEl = confirmedPage.querySelector('[data-confirmed-payment-status]');
            const itemsEl = confirmedPage.querySelector('[data-confirmed-items]');
            const totalEl = confirmedPage.querySelector('[data-confirmed-total]');
            const spotEl = confirmedPage.querySelector('[data-confirmed-spot]');
            const slotEl = confirmedPage.querySelector('[data-confirmed-slot]');
            const buyerEl = confirmedPage.querySelector('[data-confirmed-buyer]');
            const noteEl = confirmedPage.querySelector('[data-confirmed-note]');
            const copyBtn = confirmedPage.querySelector('[data-copy-order-id]');
            const copyLabel = confirmedPage.querySelector('[data-copy-label]');

            const orderData = order || {
                orderId: 'PSN-104829',
                method: 'khqr',
                items: [],
                total: 0,
                buyer: 'Sokha Chan',
                meetupSpot: 'RUPP Hun Sen Library Entrance',
                timeSlot: 'Today, 2:00 – 4:00 PM',
                note: "Hi! I'll be near the Hun Sen Library steps wearing a white RUPP hoodie.",
            };

            if (orderIdEl) orderIdEl.textContent = orderData.orderId;
            if (methodEl) {
                methodEl.textContent =
                    orderData.method === 'cash'
                        ? 'Cash on Meetup (Pay in Person)'
                        : 'Paid via KHQR (Escrow Protected)';
            }
            if (paymentStatusEl) {
                paymentStatusEl.textContent = orderData.method === 'cash' ? 'Pay at Meetup' : 'Escrow Active';
            }
            if (totalEl) totalEl.textContent = formatMoney(orderData.total || 0);
            if (spotEl) spotEl.textContent = orderData.meetupSpot || 'RUPP Hun Sen Library Entrance';
            if (slotEl) slotEl.textContent = orderData.timeSlot || 'Today, 2:00 – 4:00 PM';
            if (buyerEl) buyerEl.textContent = orderData.buyer || 'Sokha Chan';
            if (noteEl) {
                noteEl.textContent = orderData.note
                    ? `Note: ${orderData.note}`
                    : 'Show your Order ID to the verified seller at meetup.';
            }

            if (itemsEl) {
                itemsEl.replaceChildren();
                const list = Array.isArray(orderData.items) ? orderData.items : [];
                if (list.length === 0) {
                    const emptyMsg = document.createElement('p');
                    emptyMsg.className = 'rounded-2xl bg-[#EFF4FD] px-4 py-6 text-center text-xs text-slate-500';
                    emptyMsg.textContent = 'Your reserved campus items will appear here after checkout.';
                    itemsEl.appendChild(emptyMsg);
                } else {
                    list.forEach((item) => {
                        const row = document.createElement('div');
                        row.className = 'flex items-center justify-between gap-3 rounded-2xl border border-[#DCE6F5] bg-[#EFF4FD] p-3.5';

                        const left = document.createElement('div');
                        left.className = 'flex min-w-0 items-center gap-3';

                        const img = document.createElement('img');
                        img.src = item.image || '';
                        img.alt = item.title || '';
                        img.className = 'h-12 w-14 shrink-0 rounded-xl bg-white object-cover';

                        const textWrap = document.createElement('div');
                        textWrap.className = 'min-w-0';

                        const title = document.createElement('p');
                        title.className = 'truncate text-sm font-bold text-[#0F1B2D]';
                        title.textContent = item.title || '';

                        const meta = document.createElement('p');
                        meta.className = 'truncate text-xs text-slate-500';
                        meta.textContent = `Qty ${item.qty || 1} · Seller: ${item.seller || 'Verified Student'}`;

                        textWrap.append(title, meta);
                        left.append(img, textWrap);

                        const price = document.createElement('span');
                        price.className = 'shrink-0 text-sm font-bold text-[#006B4F] tabular-nums';
                        price.textContent = formatItemPrice(item.price, item.qty || 1);

                        row.append(left, price);
                        itemsEl.appendChild(row);
                    });
                }
            }

            copyBtn?.addEventListener('click', () => {
                if (navigator.clipboard && orderIdEl) {
                    navigator.clipboard.writeText(orderIdEl.textContent || '');
                }
                if (copyLabel) {
                    copyLabel.textContent = 'Copied!';
                    window.setTimeout(() => {
                        copyLabel.textContent = 'Copy';
                    }, 1500);
                }
            });
        }
    }

    // Checkout 4-step process transition GSAP animation
    const checkoutStepper = document.querySelector('[data-checkout-stepper]');
    if (
        checkoutStepper &&
        !window.matchMedia('(prefers-reduced-motion: reduce)').matches
    ) {
        const STEP_STORAGE_KEY = 'psanisit_checkout_step';
        const currentStep = Number(checkoutStepper.getAttribute('data-current-step') || 1);
        const storedStep = Number(window.sessionStorage.getItem(STEP_STORAGE_KEY) || 0);
        const prevStep = storedStep > 0 ? storedStep : Math.max(1, currentStep - 1);

        try {
            window.sessionStorage.setItem(STEP_STORAGE_KEY, String(currentStep));
        } catch {
            // Ignore storage errors
        }

        const tl = gsap.timeline();

        if (currentStep > prevStep) {
            const prevBadge = checkoutStepper.querySelector(`[data-step-badge="${currentStep - 1}"]`);
            if (prevBadge) {
                tl.fromTo(
                    prevBadge,
                    { scale: 0.78 },
                    { scale: 1, duration: 0.35, ease: 'back.out(2)' }
                );
            }

            for (let s = prevStep; s < currentStep; s += 1) {
                const line = checkoutStepper.querySelector(`[data-step-line="${s}"]`);
                if (line) {
                    tl.fromTo(
                        line,
                        { scaleX: 0 },
                        { scaleX: 1, duration: 0.55, ease: 'power2.inOut' },
                        s === prevStep ? '<0.05' : '>'
                    );
                }
            }

            const activeBadge = checkoutStepper.querySelector(`[data-step-badge="${currentStep}"]`);
            const activeLabel = checkoutStepper.querySelector(`[data-step-label="${currentStep}"]`);

            if (activeBadge) {
                tl.fromTo(
                    activeBadge,
                    { scale: 0.7, opacity: 0.5 },
                    { scale: 1, opacity: 1, duration: 0.45, ease: 'back.out(2)' }
                );
            }

            if (activeLabel) {
                tl.fromTo(
                    activeLabel,
                    { x: -8, opacity: 0.4 },
                    { x: 0, opacity: 1, duration: 0.35, ease: 'power2.out' },
                    '<0.05'
                );
            }
        } else if (currentStep < prevStep) {
            const undoneLine = checkoutStepper.querySelector(`[data-step-line="${currentStep}"]`);
            const activeBadge = checkoutStepper.querySelector(`[data-step-badge="${currentStep}"]`);

            if (undoneLine) {
                tl.fromTo(
                    undoneLine,
                    { scaleX: 1 },
                    { scaleX: 0, duration: 0.45, ease: 'power2.out' }
                );
            }

            if (activeBadge) {
                tl.fromTo(
                    activeBadge,
                    { scale: 0.85 },
                    { scale: 1, duration: 0.35, ease: 'back.out(1.8)' },
                    '<0.1'
                );
            }
        } else {
            const activeBadge = checkoutStepper.querySelector(`[data-step-badge="${currentStep}"]`);
            if (activeBadge) {
                tl.fromTo(
                    activeBadge,
                    { scale: 0.85, opacity: 0.6 },
                    { scale: 1, opacity: 1, duration: 0.4, ease: 'back.out(1.8)' }
                );
            }
        }
    }

    // How It Works Step 06: Animated cartoon seller -> buyer handover loop
    const handoverScene = document.querySelector('[data-handover-scene]');
    if (handoverScene) {
        const seller = handoverScene.querySelector('[data-handover-seller]');
        const sellerArm = handoverScene.querySelector('[data-seller-arm]');
        const buyer = handoverScene.querySelector('[data-handover-buyer]');
        const buyerArm = handoverScene.querySelector('[data-buyer-arm]');
        const item = handoverScene.querySelector('[data-handover-item]');
        const pop = handoverScene.querySelector('[data-handover-pop]');
        const spark = handoverScene.querySelector('[data-handover-spark]');
        const stars = Array.from(document.querySelectorAll('[data-handover-star]'));

        if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
            gsap.set(seller, { x: 10, svgOrigin: '112 170' });
            gsap.set(buyer, { x: -10, svgOrigin: '248 170' });
            gsap.set(item, { x: 18, y: -3, svgOrigin: '162 85' });
            gsap.set([pop, spark], { opacity: 1, scale: 1, svgOrigin: '180 34' });
        } else {
            gsap.set(seller, { x: 0, y: 0, rotation: 0, svgOrigin: '112 170' });
            gsap.set(sellerArm, { rotation: 0, svgOrigin: '128 104' });
            gsap.set(buyer, { x: 0, y: 0, rotation: 0, svgOrigin: '248 170' });
            gsap.set(buyerArm, { rotation: -16, svgOrigin: '232 104' });
            gsap.set(item, { x: 0, y: 0, rotation: 0, opacity: 1, svgOrigin: '162 85' });
            gsap.set([pop, spark], { opacity: 0, scale: 0, svgOrigin: '180 34' });

            const handoverTl = gsap.timeline({
                repeat: -1,
                repeatDelay: 0.7,
                paused: true,
            });

            handoverTl
                // 1. Meet in the middle
                .to(seller, { x: 12, rotation: 2, svgOrigin: '112 170', duration: 0.55, ease: 'power2.out' }, 0)
                .to(sellerArm, { rotation: -6, svgOrigin: '128 104', duration: 0.55, ease: 'power2.out' }, 0)
                .to(buyer, { x: -12, rotation: -2, svgOrigin: '248 170', duration: 0.55, ease: 'power2.out' }, 0)
                .to(buyerArm, { rotation: 6, svgOrigin: '232 104', duration: 0.55, ease: 'power2.out' }, 0)
                .to(item, { x: 18, y: -5, rotation: 0, svgOrigin: '162 85', duration: 0.55, ease: 'power2.inOut' }, 0)

                // 2. Buyer receives books & seller relaxes
                .to(buyer, { x: 0, rotation: 0, svgOrigin: '248 170', duration: 0.55, ease: 'back.out(1.4)' }, 0.6)
                .to(buyerArm, { rotation: 0, svgOrigin: '232 104', duration: 0.55, ease: 'power2.out' }, 0.6)
                .to(item, { x: 36, y: 0, rotation: 0, svgOrigin: '162 85', duration: 0.55, ease: 'power2.inOut' }, 0.6)
                .to(seller, { x: 0, rotation: 0, svgOrigin: '112 170', duration: 0.55, ease: 'power2.out' }, 0.6)
                .to(sellerArm, { rotation: 18, svgOrigin: '128 104', duration: 0.55, ease: 'power2.out' }, 0.6)

                // 3. Celebration pop, sparkles & happy bounce
                .fromTo(
                    pop,
                    { scale: 0, opacity: 0, svgOrigin: '180 34' },
                    { scale: 1, opacity: 1, svgOrigin: '180 34', duration: 0.45, ease: 'back.out(2.2)' },
                    1.18
                )
                .fromTo(
                    spark,
                    { scale: 0.4, opacity: 0, svgOrigin: '180 34' },
                    { scale: 1.12, opacity: 1, svgOrigin: '180 34', duration: 0.4, ease: 'power2.out' },
                    1.22
                )
                .to([buyer, item], { y: -4, duration: 0.22, yoyo: true, repeat: 1, ease: 'power1.inOut' }, 1.28)
                .to(stars, { y: -4, duration: 0.22, stagger: 0.06, yoyo: true, repeat: 1, ease: 'power1.inOut' }, 1.32)

                // 4. Clean reset for next loop
                .to([pop, spark], { opacity: 0, scale: 0.8, svgOrigin: '180 34', duration: 0.35, ease: 'power1.in' }, 2.55)
                .to(item, { opacity: 0, duration: 0.2 }, 2.65)
                .set(item, { x: 0, y: 0, rotation: 0, svgOrigin: '162 85' })
                .to(sellerArm, { rotation: 0, svgOrigin: '128 104', duration: 0.25 }, 2.75)
                .to(buyerArm, { rotation: -16, svgOrigin: '232 104', duration: 0.25 }, 2.75)
                .to(item, { opacity: 1, duration: 0.25 }, 2.85);

            ScrollTrigger.create({
                trigger: handoverScene,
                start: 'top 90%',
                end: 'bottom 10%',
                onEnter: () => handoverTl.play(),
                onEnterBack: () => handoverTl.play(),
                onLeave: () => handoverTl.pause(),
                onLeaveBack: () => handoverTl.pause(),
            });
        }
    }

    // Item detail gallery thumbnail switcher
    const itemGallery = document.querySelector('[data-item-gallery]');
    if (itemGallery) {
        const mainImg = itemGallery.querySelector('[data-gallery-main]');
        const counter = itemGallery.querySelector('[data-gallery-counter]');
        const thumbs = Array.from(itemGallery.querySelectorAll('[data-gallery-thumb]'));

        thumbs.forEach((thumb) => {
            thumb.addEventListener('click', () => {
                const src = thumb.getAttribute('data-photo-src') || '';
                const position = thumb.getAttribute('data-photo-position') || 'object-center';
                const index = thumb.getAttribute('data-photo-index') || '1';
                const total = thumb.getAttribute('data-photo-total') || String(thumbs.length);

                if (mainImg && src) {
                    mainImg.src = src;
                    mainImg.className = `h-full w-full object-cover transition duration-300 ${position}`;
                }

                if (counter) {
                    counter.textContent = `${index}/${total} photos`;
                }

                thumbs.forEach((other) => {
                    const isActive = other === thumb;
                    other.classList.toggle('border-[#026B4A]', isActive);
                    other.classList.toggle('ring-2', isActive);
                    other.classList.toggle('ring-[#026B4A]/20', isActive);
                    other.classList.toggle('border-slate-200', !isActive);
                    other.classList.toggle('opacity-75', !isActive);
                });
            });
        });
    }

    // Item detail Buy now -> ensure item is in cart before navigating to /checkout
    document.querySelectorAll('[data-buy-now]').forEach((link) => {
        link.addEventListener('click', () => {
            const CART_KEY = 'psanisit_cart';
            let existingCart = [];
            try {
                const parsed = JSON.parse(window.localStorage.getItem(CART_KEY) || '[]');
                existingCart = Array.isArray(parsed) ? parsed : [];
            } catch {
                existingCart = [];
            }

            const title = link.getAttribute('data-item-title') || '';
            const price = link.getAttribute('data-item-price') || '';
            const campus = link.getAttribute('data-item-campus') || '';
            const campusCode = link.getAttribute('data-item-campus-code') || campus.split(' ')[0];
            const condition = link.getAttribute('data-item-condition') || 'Good';
            const seller = link.getAttribute('data-item-seller') || 'Verified Student';
            const pickupSpot = link.getAttribute('data-item-pickup') || campus;
            const retail = link.getAttribute('data-item-retail') || '';
            const image = link.getAttribute('data-item-image') || '';

            const found = existingCart.find((entry) => entry.title === title && entry.campus === campus);
            if (!found) {
                existingCart.push({
                    title,
                    price,
                    campus,
                    campusCode,
                    condition,
                    seller,
                    pickupSpot,
                    retail,
                    image,
                    qty: 1,
                });
                try {
                    window.localStorage.setItem(CART_KEY, JSON.stringify(existingCart));
                } catch {
                    // Ignore storage errors
                }
            }
        });
    });

    document.querySelectorAll('[data-copy-listing-url]').forEach((button) => {
        button.addEventListener('click', async () => {
            const listingUrl = button.getAttribute('data-copy-listing-url') || '';
            const feedback = button.parentElement?.querySelector('[data-copy-listing-feedback]');
            let copied = false;

            try {
                await navigator.clipboard.writeText(listingUrl);
                copied = true;
            } catch {
                const input = document.createElement('input');
                input.value = listingUrl;
                input.setAttribute('readonly', '');
                input.style.position = 'absolute';
                input.style.left = '-9999px';
                document.body.appendChild(input);
                input.select();
                copied = document.execCommand('copy');
                input.remove();
            }

            if (copied && feedback) {
                feedback.classList.remove('hidden');
            }
        });
    });

    // Auth split-screen character & floating chat bubble animation
    const authCharacter = document.querySelector('[data-auth-character]');

    if (authCharacter && !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
        const upper = authCharacter.querySelector('[data-auth-upper]');
        const head = authCharacter.querySelector('[data-auth-head]');
        const eyes = authCharacter.querySelector('[data-auth-eyes]');
        const phoneArm = authCharacter.querySelector('[data-auth-phone-arm]');
        const phoneGlow = authCharacter.querySelector('[data-auth-phone-glow]');
        const bubble = authCharacter.querySelector('[data-auth-bubble]');
        const dots = Array.from(authCharacter.querySelectorAll('[data-auth-dot]'));

        gsap.fromTo(
            authCharacter,
            { y: 18, opacity: 0 },
            { y: 0, opacity: 1, duration: 0.75, ease: 'power3.out' }
        );

        if (bubble) {
            gsap.fromTo(
                bubble,
                { scale: 0.65, opacity: 0, svgOrigin: '248 76' },
                { scale: 1, opacity: 1, svgOrigin: '248 76', duration: 0.6, delay: 0.25, ease: 'back.out(1.8)' }
            );

            gsap.to(bubble, {
                y: -7,
                rotation: 1.5,
                svgOrigin: '248 76',
                duration: 2.2,
                delay: 0.85,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
            });
        }

        if (upper) {
            gsap.to(upper, {
                y: -2.5,
                rotation: 0.9,
                svgOrigin: '126 176',
                duration: 2.6,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
            });
        }

        if (head) {
            gsap.fromTo(
                head,
                { rotation: -2.5, svgOrigin: '130 100' },
                { rotation: 3, svgOrigin: '130 100', duration: 3.0, repeat: -1, yoyo: true, ease: 'sine.inOut' }
            );
        }

        if (phoneArm) {
            gsap.fromTo(
                phoneArm,
                { rotation: -4, svgOrigin: '164 126' },
                { rotation: 3, svgOrigin: '164 126', duration: 2.3, repeat: -1, yoyo: true, ease: 'sine.inOut' }
            );
        }

        if (eyes) {
            gsap.timeline({ repeat: -1, repeatDelay: 3.4 })
                .to(eyes, { scaleY: 0.12, svgOrigin: '134 72', duration: 0.08, ease: 'power2.in' })
                .to(eyes, { scaleY: 1, svgOrigin: '134 72', duration: 0.1, ease: 'power2.out' });
        }

        if (dots.length > 0) {
            gsap.to(dots, {
                y: -4,
                opacity: 0.45,
                duration: 0.36,
                stagger: 0.14,
                repeat: -1,
                yoyo: true,
                repeatDelay: 0.4,
                ease: 'sine.inOut',
            });
        }

        if (phoneGlow) {
            gsap.to(phoneGlow, {
                opacity: 0.8,
                duration: 1.7,
                repeat: -1,
                yoyo: true,
                ease: 'sine.inOut',
            });
        }
    }
});
