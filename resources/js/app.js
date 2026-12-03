import Alpine from 'alpinejs';

Alpine.data('fishPillNav', ({ initialIndex = -1, role = 'guest', isHome = false }) => ({
    activeIndex: initialIndex,
    role,
    isHome,
    pillFaded: false,
    lastY: 0,
    animateIndicator: false,
    indicatorLeft: 0,
    indicatorWidth: 0,
    indicatorVisible: false,
    slidingFromPrev: false,
    scrollSpyLockedUntil: 0,
    resizeObserver: null,

    init() {
        this.lastY = window.scrollY || 0;

        if (this.role === 'guest' && this.isHome && window.location.hash === '#aturan-lelang') {
            this.activeIndex = 1;
        }

        const applyInitialPosition = () => {
            let prevRaw = null;
            try {
                prevRaw = sessionStorage.getItem('fa_pill_prev');
                sessionStorage.removeItem('fa_pill_prev');
            } catch (_) {
            }

            if (prevRaw && this.activeIndex >= 0) {
                try {
                    const prev = JSON.parse(prevRaw);
                    if (
                        prev &&
                        prev.role === this.role &&
                        Date.now() - prev.ts < 5000 &&
                        typeof prev.left === 'number' &&
                        typeof prev.width === 'number' &&
                        prev.width > 0
                    ) {
                        this.slidingFromPrev = true;
                        this.animateIndicator = false;
                        this.indicatorLeft = prev.left;
                        this.indicatorWidth = prev.width;
                        this.indicatorVisible = true;

                        requestAnimationFrame(() => {
                            if (this.$refs.indicator) {
                                void this.$refs.indicator.offsetWidth;
                            }
                            requestAnimationFrame(() => {
                                this.slidingFromPrev = false;
                                this.animateIndicator = true;
                                this.updateIndicator(true);
                            });
                        });
                        return;
                    }
                } catch (_) {
                }
            }

            this.animateIndicator = false;
            this.updateIndicator(false);
            requestAnimationFrame(() => {
                this.animateIndicator = true;
            });
        };

        this.$nextTick(() => {
            applyInitialPosition();
        });

        if (document.fonts && document.fonts.ready) {
            document.fonts.ready.then(() => {
                if (!this.slidingFromPrev && this.activeIndex >= 0) {
                    this.updateIndicator(false);
                }
            });
        }

        const syncWithoutAnimation = () => {
            if (this.slidingFromPrev) return;
            this.animateIndicator = false;
            this.updateIndicator(false);
            requestAnimationFrame(() => {
                this.animateIndicator = true;
            });
        };

        window.addEventListener('resize', syncWithoutAnimation, { passive: true });
        window.addEventListener('pageshow', (event) => {
            if (event.persisted) {
                syncWithoutAnimation();
            }
        }, { passive: true });

        if (typeof ResizeObserver !== 'undefined' && this.$refs.pillTrack) {
            let lastTrackWidth = this.$refs.pillTrack.offsetWidth;
            this.resizeObserver = new ResizeObserver(() => {
                const nextWidth = this.$refs.pillTrack ? this.$refs.pillTrack.offsetWidth : 0;
                if (!this.slidingFromPrev && nextWidth > 0 && nextWidth !== lastTrackWidth) {
                    lastTrackWidth = nextWidth;
                    this.updateIndicator(false);
                }
            });
            this.resizeObserver.observe(this.$refs.pillTrack);
        }

        window.addEventListener('scroll', () => {
            const currentY = window.scrollY || 0;
            const spyLocked = Date.now() <= this.scrollSpyLockedUntil;

            if (currentY <= 16 || spyLocked) {
                this.pillFaded = false;
            } else if (currentY > this.lastY + 4) {
                this.pillFaded = true;
            } else if (currentY < this.lastY - 4) {
                this.pillFaded = false;
            }

            this.lastY = currentY;

            if (this.role === 'guest' && this.isHome && !spyLocked) {
                const rulesEl = document.getElementById('aturan-lelang');
                if (rulesEl) {
                    const rect = rulesEl.getBoundingClientRect();
                    const nearBottom = (window.innerHeight + currentY) >= (document.documentElement.scrollHeight - 40);
                    const nextIdx = (rect.top <= 180 || nearBottom) ? 1 : 0;
                    if (this.activeIndex !== nextIdx) {
                        this.activeIndex = nextIdx;
                        this.animateIndicator = true;
                        this.updateIndicator(false);
                    }
                }
            }
        }, { passive: true });
    },

    get indicatorStyle() {
        return `transform: translate3d(${this.indicatorLeft}px, 0, 0); width: ${this.indicatorWidth}px; opacity: ${this.indicatorVisible ? 1 : 0};`;
    },

    getTabEl(index) {
        if (!this.$refs.pillTrack || index < 0) return null;
        return this.$refs.pillTrack.querySelector(`[data-tab-index="${index}"]`);
    },

    updateIndicator(scrollIntoView = false) {
        const el = this.getTabEl(this.activeIndex);
        if (!el || el.offsetWidth <= 0) {
            this.indicatorVisible = false;
            this.indicatorWidth = 0;
            return;
        }

        this.indicatorLeft = el.offsetLeft;
        this.indicatorWidth = el.offsetWidth;
        this.indicatorVisible = true;

        if (scrollIntoView && typeof el.scrollIntoView === 'function') {
            el.scrollIntoView({ inline: 'nearest', block: 'nearest', behavior: 'smooth' });
        }
    },

    selectTab(index, event, anchorTarget = null) {
        const link = event && event.currentTarget ? event.currentTarget : null;
        const href = link ? (link.getAttribute('href') || '') : '';
        const hasModifier = event && (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey || event.button === 1);

        if (hasModifier) {
            return;
        }

        const isGuestInternalAnchor =
            this.role === 'guest' &&
            this.isHome &&
            (href === '#katalog' || href === '#aturan-lelang');

        if (!isGuestInternalAnchor) {
            const prevEl = this.getTabEl(this.activeIndex);
            const saveLeft = prevEl ? prevEl.offsetLeft : this.indicatorLeft;
            const saveWidth = prevEl ? prevEl.offsetWidth : this.indicatorWidth;

            if (saveWidth > 0) {
                try {
                    sessionStorage.setItem('fa_pill_prev', JSON.stringify({
                        role: this.role,
                        left: saveLeft,
                        width: saveWidth,
                        ts: Date.now(),
                    }));
                } catch (_) {
                }
            }
            return;
        }

        event.preventDefault();
        this.scrollSpyLockedUntil = Date.now() + 600;
        this.pillFaded = false;
        this.activeIndex = index;
        this.animateIndicator = true;
        this.updateIndicator(true);

        if (href === '#aturan-lelang' || anchorTarget === 'aturan-lelang') {
            const targetEl = document.getElementById('aturan-lelang');
            if (targetEl) {
                targetEl.scrollIntoView({ behavior: 'smooth', block: 'start' });
                history.replaceState(null, '', '#aturan-lelang');
            }
        } else if (href === '#katalog' || anchorTarget === 'katalog') {
            window.scrollTo({ top: 0, behavior: 'smooth' });
            if (window.location.hash) {
                history.replaceState(null, '', window.location.pathname + window.location.search);
            }
        }
    },
}));

window.Alpine = Alpine;

Alpine.start();
