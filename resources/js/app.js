import './bootstrap';

const onReady = (fn) => {
    if (document.readyState !== 'loading') {
        fn();
    } else {
        document.addEventListener('DOMContentLoaded', fn);
    }
};

onReady(() => {
    /* Sticky header state */
    const header = document.querySelector('[data-site-header]');
    const onScroll = () => {
        if (!header) return;
        header.classList.toggle('is-scrolled', window.scrollY > 12);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });

    /* Mobile navigation */
    const mobileNav = document.querySelector('[data-mobile-nav]');
    const openBtn = document.querySelector('[data-mobile-open]');
    const closeBtn = document.querySelector('[data-mobile-close]');

    const setMobileNav = (open) => {
        if (!mobileNav) return;
        mobileNav.classList.toggle('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
        openBtn?.setAttribute('aria-expanded', String(open));
    };

    openBtn?.addEventListener('click', () => setMobileNav(true));
    closeBtn?.addEventListener('click', () => setMobileNav(false));
    mobileNav?.querySelectorAll('a').forEach((link) => link.addEventListener('click', () => setMobileNav(false)));

    /* Search overlay */
    const searchPanel = document.querySelector('[data-search-panel]');
    const searchInput = searchPanel?.querySelector('input[type="search"]');
    const setSearch = (open) => {
        if (!searchPanel) return;
        searchPanel.classList.toggle('hidden', !open);
        document.body.classList.toggle('overflow-hidden', open);
        if (open) setTimeout(() => searchInput?.focus(), 60);
    };

    document.querySelectorAll('[data-search-open]').forEach((btn) => {
        btn.addEventListener('click', () => setSearch(true));
    });
    document.querySelectorAll('[data-search-close]').forEach((btn) => {
        btn.addEventListener('click', () => setSearch(false));
    });
    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape') {
            setSearch(false);
            setMobileNav(false);
            document.querySelector('[data-lightbox-overlay]')?.remove();
            document.body.classList.remove('overflow-hidden');
        }
        if (event.key === '/' && !['INPUT', 'TEXTAREA'].includes(document.activeElement?.tagName)) {
            event.preventDefault();
            setSearch(true);
        }
    });

    /* Hero slider */
    document.querySelectorAll('[data-hero-slider]').forEach((slider) => {
        const slides = Array.from(slider.querySelectorAll('[data-slide]'));
        const dots = Array.from(slider.querySelectorAll('[data-slide-dot]'));
        const prev = slider.querySelector('[data-slide-prev]');
        const next = slider.querySelector('[data-slide-next]');
        let index = 0;
        let timer = null;

        if (slides.length < 2) return;

        const show = (nextIndex) => {
            index = (nextIndex + slides.length) % slides.length;
            slides.forEach((slide, i) => {
                slide.classList.toggle('is-active', i === index);
                slide.setAttribute('aria-hidden', String(i !== index));
                slide.inert = i !== index;
            });
            dots.forEach((dot, i) => {
                dot.classList.toggle('is-active', i === index);
                dot.setAttribute('aria-selected', String(i === index));
            });
        };

        const start = () => {
            stop();
            timer = setInterval(() => show(index + 1), 7000);
        };
        const stop = () => timer && clearInterval(timer);

        prev?.addEventListener('click', () => { show(index - 1); start(); });
        next?.addEventListener('click', () => { show(index + 1); start(); });
        dots.forEach((dot, i) => dot.addEventListener('click', () => { show(i); start(); }));
        slider.addEventListener('mouseenter', stop);
        slider.addEventListener('mouseleave', start);
        show(0);
        start();
    });

    /* Scroll reveal */
    const reveals = document.querySelectorAll('.reveal');
    if (reveals.length) {
        if ('IntersectionObserver' in window) {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });

            reveals.forEach((el) => observer.observe(el));
        } else {
            reveals.forEach((el) => el.classList.add('is-visible'));
        }
    }

    /* Gallery lightbox */
    document.addEventListener('click', (event) => {
        const trigger = event.target.closest('[data-lightbox]');
        if (!trigger) return;
        event.preventDefault();

        const src = trigger.getAttribute('data-lightbox');
        const caption = trigger.getAttribute('data-caption') || '';
        const overlay = document.createElement('div');
        overlay.setAttribute('data-lightbox-overlay', '');
        overlay.className = 'fixed inset-0 z-[100] flex items-center justify-center bg-brand-950/95 p-4';
        overlay.innerHTML = `
            <button type="button" aria-label="Close" data-lightbox-close class="absolute right-5 top-5 rounded-full border border-white/20 p-2.5 text-white transition hover:bg-white/10">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 6 6 18M6 6l12 12"/></svg>
            </button>
            <figure class="max-h-[88vh] max-w-5xl">
                <img src="${src}" alt="${caption.replace(/"/g, '&quot;')}" class="max-h-[80vh] w-auto rounded-xl object-contain" />
                ${caption ? `<figcaption class="mt-4 text-center text-sm text-white/70">${caption}</figcaption>` : ''}
            </figure>`;
        overlay.addEventListener('click', (e) => {
            if (e.target === overlay || e.target.closest('[data-lightbox-close]')) {
                overlay.remove();
                document.body.classList.remove('overflow-hidden');
            }
        });
        document.body.appendChild(overlay);
        document.body.classList.add('overflow-hidden');
    });

    /* Copy to clipboard */
    document.querySelectorAll('[data-copy]').forEach((button) => {
        button.addEventListener('click', async () => {
            const value = button.getAttribute('data-copy');
            try {
                await navigator.clipboard.writeText(value);
                const original = button.innerHTML;
                button.textContent = 'Copied';
                setTimeout(() => { button.innerHTML = original; }, 1600);
            } catch (e) { /* clipboard unavailable */ }
        });
    });

    /* Confirmation dialogs */
    document.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.getAttribute('data-confirm') || 'Are you sure?';
            if (!window.confirm(message)) event.preventDefault();
        });
    });

    /* Flash dismissal */
    document.querySelectorAll('[data-dismiss]').forEach((btn) => {
        btn.addEventListener('click', () => btn.closest('[data-flash]')?.remove());
    });

    /* Back to top */
    const backTop = document.querySelector('[data-back-to-top]');
    if (backTop) {
        const toggleBackTop = () => backTop.classList.toggle('is-visible', window.scrollY > 600);
        toggleBackTop();
        window.addEventListener('scroll', toggleBackTop, { passive: true });
        backTop.addEventListener('click', () => window.scrollTo({ top: 0, behavior: 'smooth' }));
    }

    /* FAQ filters */
    document.querySelectorAll('[data-faq-filter]').forEach((button) => {
        button.addEventListener('click', () => {
            const category = button.getAttribute('data-faq-filter');
            document.querySelectorAll('[data-faq-filter]').forEach((b) => {
                b.classList.toggle('is-active', b === button);
                b.setAttribute('aria-pressed', String(b === button));
            });
            document.querySelectorAll('[data-faq-item]').forEach((item) => {
                item.classList.toggle('hidden', category !== 'all' && item.getAttribute('data-faq-item') !== category);
            });
        });
    });

    /* Admin sidebar */
    const adminSidebar = document.querySelector('[data-admin-sidebar]');
    document.querySelectorAll('[data-admin-toggle]').forEach((btn) => {
        btn.addEventListener('click', () => adminSidebar?.classList.toggle('is-open'));
    });

    /* File name preview */
    document.querySelectorAll('input[type="file"][data-file-preview]').forEach((input) => {
        input.addEventListener('change', () => {
            const label = document.querySelector(`[data-file-label="${input.id}"]`);
            if (label) label.textContent = input.files?.[0]?.name || 'No file selected';
        });
    });

    /* Announcement bar */
    const announcement = document.querySelector('[data-announcement]');
    if (announcement) {
        try {
            if (sessionStorage.getItem('nac-announcement-dismissed') === '1') {
                announcement.remove();
            }
        } catch (e) { /* storage unavailable */ }

        document.querySelectorAll('[data-announcement-close]').forEach((button) => {
            button.addEventListener('click', () => {
                announcement.remove();
                try { sessionStorage.setItem('nac-announcement-dismissed', '1'); } catch (e) { /* storage unavailable */ }
            });
        });
    }

    /* National coverage map */
    document.querySelectorAll('.state-path').forEach((path) => {
        const label = path.querySelector('title')?.textContent || path.getAttribute('data-state');
        path.setAttribute('tabindex', '0');
        path.setAttribute('role', 'link');
        path.setAttribute('aria-label', `View ${label} state profile`);

        const go = () => {
            const slug = path.getAttribute('data-state');
            if (slug) window.location.href = `/states/${slug}`;
        };

        path.addEventListener('click', go);
        path.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' || event.key === ' ') {
                event.preventDefault();
                go();
            }
        });
    });

    /* Rich content editor */
    document.querySelectorAll('[data-editor]').forEach((editor) => {
        const area = editor.querySelector('[data-editor-content]');
        const input = editor.querySelector('[data-editor-input]');
        if (!area || !input) return;

        const sync = () => { input.value = area.innerHTML.trim(); };
        area.addEventListener('input', sync);
        area.addEventListener('blur', sync);
        area.closest('form')?.addEventListener('submit', sync);

        editor.querySelectorAll('[data-editor-cmd]').forEach((button) => {
            button.addEventListener('click', () => {
                const command = button.getAttribute('data-editor-cmd');
                const value = button.getAttribute('data-editor-value') || null;
                area.focus();

                if (command === 'createLink') {
                    const url = window.prompt('Enter the link URL (including https://)');
                    if (!url) return;
                    document.execCommand('createLink', false, url);
                } else if (command === 'formatBlock') {
                    document.execCommand('formatBlock', false, value);
                } else {
                    document.execCommand(command, false, null);
                }

                sync();
            });
        });
    });

    /* Row action menus */
    document.querySelectorAll('[data-menu-toggle]').forEach((btn) => {
        btn.addEventListener('click', (event) => {
            event.stopPropagation();
            const menu = btn.parentElement?.querySelector('[data-menu]');
            document.querySelectorAll('[data-menu]').forEach((m) => { if (m !== menu) m.classList.add('hidden'); });
            menu?.classList.toggle('hidden');
        });
    });
    document.addEventListener('click', () => {
        document.querySelectorAll('[data-menu]').forEach((m) => m.classList.add('hidden'));
    });
});
