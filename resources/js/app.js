const root = document.documentElement;
const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

/* Tema: gelap adalah default, pilihan disimpan di localStorage (dibaca skrip di <head>). */
function applyTheme(theme) {
    root.classList.toggle('dark', theme === 'dark');

    try {
        localStorage.setItem('theme', theme);
    } catch (error) {
        // Penyimpanan diblokir: tema tetap berlaku untuk halaman ini saja.
    }

    document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.setAttribute('aria-pressed', String(theme === 'dark'));
    });
}

function toggleTheme(event) {
    const next = root.classList.contains('dark') ? 'light' : 'dark';

    if (!document.startViewTransition || reducedMotion.matches) {
        applyTheme(next);
        return;
    }

    const rect = event.currentTarget.getBoundingClientRect();
    const x = rect.left + rect.width / 2;
    const y = rect.top + rect.height / 2;
    const radius = Math.hypot(Math.max(x, window.innerWidth - x), Math.max(y, window.innerHeight - y));

    root.classList.add('theme-reveal');
    const transition = document.startViewTransition(() => applyTheme(next));

    transition.ready
        .then(() => {
            root.animate(
                { clipPath: [`circle(0px at ${x}px ${y}px)`, `circle(${radius}px at ${x}px ${y}px)`] },
                { duration: 500, easing: 'ease-in-out', pseudoElement: '::view-transition-new(root)' },
            );
        })
        .catch(() => {});

    transition.finished.finally(() => root.classList.remove('theme-reveal'));
}

document.querySelectorAll('[data-theme-toggle]').forEach((button) => {
    button.setAttribute('aria-pressed', String(root.classList.contains('dark')));
    button.addEventListener('click', toggleTheme);
});

/* Animasi masuk saat digulir: elemen [data-reveal] diberi .is-visible sekali. */
const revealItems = document.querySelectorAll('[data-reveal]');

if (revealItems.length && 'IntersectionObserver' in window) {
    const observer = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        },
        { rootMargin: '0px 0px -10% 0px', threshold: 0.1 },
    );

    revealItems.forEach((item) => observer.observe(item));
} else {
    revealItems.forEach((item) => item.classList.add('is-visible'));
}

/* Menu navbar di layar sempit: tutup lewat Escape, klik di luar, atau saat layar melebar. */
const menu = document.getElementById('nav-menu');
const burger = document.querySelector('[data-nav-toggle]');

if (menu && burger) {
    const setMenu = (open) => {
        menu.dataset.open = String(open);
        burger.setAttribute('aria-expanded', String(open));
        burger.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    };

    burger.addEventListener('click', () => setMenu(menu.dataset.open !== 'true'));

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && menu.dataset.open === 'true') {
            setMenu(false);
            burger.focus();
        }
    });

    document.addEventListener('pointerdown', (event) => {
        if (menu.dataset.open === 'true' && !event.target.closest('.nav-pill')) {
            setMenu(false);
        }
    });

    window.matchMedia('(min-width: 64rem)').addEventListener('change', (event) => {
        if (event.matches) {
            setMenu(false);
        }
    });
}
