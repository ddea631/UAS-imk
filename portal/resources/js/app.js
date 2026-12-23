import Alpine from 'alpinejs';

Alpine.data('navbar', (initialActive = '', isHome = false) => ({
    open: false,
    active: initialActive,
    isHome,
    observer: null,
    visible: new Set(),
    lockUntil: 0,

    init() {
        if (!this.isHome) {
            return;
        }

        this.resizeListener = () => this.observeSections();
        window.addEventListener('resize', this.resizeListener);
        this.observeSections();
    },

    destroy() {
        if (this.resizeListener) {
            window.removeEventListener('resize', this.resizeListener);
        }

        this.observer?.disconnect();
    },

    observeSections() {
        if (typeof IntersectionObserver === 'undefined') {
            return;
        }

        const sections = ['beranda', 'prodi', 'fasilitas']
            .map((id) => document.getElementById(id))
            .filter(Boolean);

        this.observer?.disconnect();
        this.visible = new Set();

        if (!sections.length) {
            return;
        }

        const headerHeight = this.$refs.header?.offsetHeight ?? 64;
        const lineTop = headerHeight + 13;

        this.observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        this.visible.add(entry.target.id);
                    } else {
                        this.visible.delete(entry.target.id);
                    }
                });

                if (Date.now() < this.lockUntil) {
                    return;
                }

                const current = ['beranda', 'prodi', 'fasilitas']
                    .filter((id) => this.visible.has(id))
                    .pop();

                this.active = current ?? 'beranda';
            },
            {
                rootMargin: `-${lineTop}px 0px -${Math.max(0, window.innerHeight - lineTop - 1)}px 0px`,
            },
        );

        sections.forEach((section) => this.observer.observe(section));
    },

    select(key) {
        this.open = false;

        if (!this.isHome) {
            return;
        }

        this.active = key;
        this.lockUntil = Date.now() + 900;
    },
}));

window.Alpine = Alpine;

Alpine.start();
