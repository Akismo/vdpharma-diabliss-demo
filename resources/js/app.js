import './bootstrap';
import '@fontsource-variable/inter';

/* ==========================================================================
   VD PHARMA — interactions globales (progressive enhancement)
   ========================================================================== */

document.documentElement.classList.add('js');

const prefersReducedMotion = () =>
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Header: état au défilement ------------------------------------------------ */
const header = document.querySelector('[data-site-header]');
if (header) {
    const onScroll = () => {
        header.classList.toggle('is-scrolled', window.scrollY > 8);
    };
    onScroll();
    window.addEventListener('scroll', onScroll, { passive: true });
}

/* Menu mobile --------------------------------------------------------------- */
const menuToggle = document.querySelector('[data-menu-toggle]');
const mobileNav = document.querySelector('[data-mobile-nav]');

if (menuToggle && mobileNav) {
    const setOpen = (open) => {
        mobileNav.classList.toggle('is-open', open);
        menuToggle.setAttribute('aria-expanded', String(open));
        menuToggle.setAttribute('aria-label', open ? 'Fermer le menu' : 'Ouvrir le menu');
        document.body.style.overflow = open ? 'hidden' : '';
    };

    menuToggle.addEventListener('click', () => {
        setOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
    });

    mobileNav.addEventListener('click', (event) => {
        if (event.target.closest('a')) setOpen(false);
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobileNav.classList.contains('is-open')) {
            setOpen(false);
            menuToggle.focus();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth > 920) setOpen(false);
    });
}

/* Révélation douce au défilement -------------------------------------------- */
const revealTargets = document.querySelectorAll('[data-reveal]');
if (revealTargets.length) {
    if (prefersReducedMotion() || !('IntersectionObserver' in window)) {
        revealTargets.forEach((el) => el.classList.add('is-visible'));
    } else {
        const observer = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            { rootMargin: '0px 0px -8% 0px', threshold: 0.08 }
        );
        revealTargets.forEach((el) => observer.observe(el));
    }
}

/* Galerie produit ----------------------------------------------------------- */
document.querySelectorAll('[data-gallery]').forEach((gallery) => {
    const main = gallery.querySelector('[data-gallery-main]');
    const thumbs = gallery.querySelectorAll('[data-gallery-thumb]');
    const zoomButton = gallery.querySelector('[data-gallery-zoom]');
    const frame = gallery.querySelector('[data-gallery-frame]');
    if (!main) return;

    thumbs.forEach((thumb) => {
        thumb.addEventListener('click', () => {
            const source = thumb.querySelector('img');
            if (!source) return;
            main.src = source.dataset.full || source.src;
            main.alt = source.alt;
            thumbs.forEach((t) => t.setAttribute('aria-pressed', 'false'));
            thumb.setAttribute('aria-pressed', 'true');
        });
    });

    if (zoomButton && frame) {
        zoomButton.addEventListener('click', () => {
            const zoomed = frame.classList.toggle('is-zoomed');
            zoomButton.setAttribute('aria-pressed', String(zoomed));
            zoomButton.setAttribute(
                'aria-label',
                zoomed ? 'Réduire la photo' : 'Agrandir la photo'
            );
        });
    }
});

/* Quantité ------------------------------------------------------------------ */
const formatXof = (value) =>
    String(Math.round(value)).replace(/\B(?=(\d{3})+(?!\d))/g, '\u00a0');

const updateOnlinePaymentTotal = (input) => {
    if (!input || !input.matches('[data-pay-quantity]')) return;
    const root = input.closest('[data-wa-root]') || document;
    const target = root.querySelector('[data-pay-total]');
    if (!target) return;

    const unitPrice = Number(input.dataset.unitPrice || 0);
    const currency = input.dataset.currency || 'XOF';
    const quantity = Math.max(1, Number(input.value || 1));
    target.textContent = `${formatXof(unitPrice * quantity)} ${currency}`;
};

document.querySelectorAll('[data-quantity]').forEach((widget) => {
    const input = widget.querySelector('input');
    if (!input) return;

    widget.querySelectorAll('[data-qty-step]').forEach((button) => {
        button.addEventListener('click', () => {
            const step = Number(button.dataset.qtyStep);
            const min = Number(input.min || 1);
            const max = Number(input.max || 99);
            const next = Math.min(max, Math.max(min, Number(input.value || min) + step));
            input.value = String(next);
            input.dispatchEvent(new Event('change', { bubbles: true }));
        });
    });

    input.addEventListener('input', () => updateOnlinePaymentTotal(input));
    input.addEventListener('change', () => updateOnlinePaymentTotal(input));
    updateOnlinePaymentTotal(input);
});

/* Lien WhatsApp : construit le message depuis les champs du bloc ------------- */
const buildWhatsAppLink = (root) => {
    const link = root.querySelector('[data-wa-link]');
    if (!link) return;

    const base = link.dataset.waBase;
    const pattern = link.dataset.waTemplate;
    if (!base || !pattern) return;

    const values = {};
    root.querySelectorAll('[data-wa-field]').forEach((field) => {
        values[field.dataset.waField] = field.value.trim();
    });

    const message = pattern.replace(/\{(\w+)\}/g, (match, key) => {
        const value = values[key];
        return value ? value : '';
    })
        // Supprime les lignes laissées vides (ex. « Commune : » sans valeur).
        .replace(/^[^\n:]+:[ \t]*$/gm, '')
        .replace(/\n{3,}/g, '\n\n')
        .trim();

    link.href = `${base}?text=${encodeURIComponent(message)}`;
};

document.querySelectorAll('[data-wa-root]').forEach((root) => {
    buildWhatsAppLink(root);
    root.querySelectorAll('[data-wa-field]').forEach((field) => {
        field.addEventListener('input', () => buildWhatsAppLink(root));
        field.addEventListener('change', () => buildWhatsAppLink(root));
    });
});

/* Année courante ------------------------------------------------------------ */
document.querySelectorAll('[data-current-year]').forEach((el) => {
    el.textContent = String(new Date().getFullYear());
});

/* Anti double-envoi --------------------------------------------------------
   Désactive les boutons de soumission une fois l'envoi lancé (le nom/valeur
   du bouton cliqué est déjà inclus dans les données du formulaire). */
document.querySelectorAll('form').forEach((form) => {
    if ((form.getAttribute('method') || 'get').toLowerCase() !== 'post') return;

    form.addEventListener('submit', () => {
        window.setTimeout(() => {
            form.querySelectorAll('button[type="submit"]').forEach((button) => {
                button.disabled = true;
            });
        }, 0);
    });
});

/* Vidéos immersives (Google Flow) ------------------------------------------
   - les vidéos « cliquer pour lire » utilisent les contrôles natifs ;
   - la vidéo d'ambiance en lecture automatique reste muette, respecte
     prefers-reduced-motion, se met en pause hors écran et dispose d'un
     bouton lecture/pause accessible. */
const flowVideos = document.querySelectorAll('[data-flow-video]');
if (flowVideos.length) {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');

    const syncFlowToggle = (root) => {
        const btn = root.querySelector('[data-flow-video-toggle]');
        const video = root.querySelector('[data-flow-video-el]');
        if (!btn || !video) return;
        const isPaused = video.paused;
        btn.dataset.state = isPaused ? 'paused' : 'playing';
        btn.setAttribute('aria-label', isPaused ? 'Lire la vidéo' : 'Mettre la vidéo en pause');
    };

    flowVideos.forEach((root) => {
        const video = root.querySelector('[data-flow-video-el]');
        if (!video) return;
        const btn = root.querySelector('[data-flow-video-toggle]');
        const isAutoplay = root.dataset.autoplay === '1';

        // Garantit la lecture sans son (autoplay autorisé sur mobile).
        video.muted = true;

        if (isAutoplay) {
            let userPaused = false;

            const tryPlay = () => {
                const promise = video.play();
                if (promise && typeof promise.catch === 'function') {
                    promise.catch(() => syncFlowToggle(root));
                }
            };

            if (reduceMotion.matches) {
                video.removeAttribute('autoplay');
                video.pause();
                userPaused = true;
            } else {
                tryPlay();
            }

            if (btn) {
                btn.addEventListener('click', () => {
                    if (video.paused) {
                        userPaused = false;
                        tryPlay();
                    } else {
                        userPaused = true;
                        video.pause();
                    }
                    syncFlowToggle(root);
                });
            }

            video.addEventListener('play', () => syncFlowToggle(root));
            video.addEventListener('pause', () => syncFlowToggle(root));
            syncFlowToggle(root);

            if ('IntersectionObserver' in window) {
                const observer = new IntersectionObserver(
                    (entries) => {
                        entries.forEach((entry) => {
                            if (entry.isIntersecting) {
                                if (!userPaused && !reduceMotion.matches && video.paused) {
                                    tryPlay();
                                }
                            } else if (!video.paused) {
                                video.pause();
                            }
                        });
                    },
                    { threshold: 0.2 }
                );
                observer.observe(root);
            }

            if (typeof reduceMotion.addEventListener === 'function') {
                reduceMotion.addEventListener('change', (event) => {
                    if (event.matches) {
                        userPaused = true;
                        video.pause();
                    }
                    syncFlowToggle(root);
                });
            }
        }

        // Une seule vidéo « cliquer pour lire » à la fois.
        video.addEventListener('play', () => {
            document.querySelectorAll('[data-flow-video-el]').forEach((other) => {
                if (other === video || other.paused) return;
                const otherRoot = other.closest('[data-flow-video]');
                if (otherRoot && otherRoot.dataset.autoplay === '1') return;
                other.pause();
            });
        });
    });
}

/* Visionneuse 3D ------------------------------------------------------------
   Chargée uniquement si un produit validé affiche le bloc : Three.js n'est
   jamais téléchargé sur les autres pages. */
const viewers = document.querySelectorAll('[data-viewer3d]');
if (viewers.length) {
    import('./viewer3d')
        .then(({ initViewer }) => viewers.forEach((el) => initViewer(el)))
        .catch(() => {
            viewers.forEach((el) => el.classList.add('viewer3d--fallback'));
        });
}

