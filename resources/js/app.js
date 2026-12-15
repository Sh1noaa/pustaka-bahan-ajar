import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';
import { animate, inView } from 'motion';

Alpine.plugin(intersect);
window.Alpine = Alpine;
Alpine.start();

// Smooth Motion-powered scroll reveal matching digisafepurwakarta easing curve
const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!prefersReducedMotion) {
    document.querySelectorAll('[data-reveal]').forEach((el) => {
        const delayMs = Number(el.getAttribute('data-reveal-delay') || 0);
        el.style.opacity = '0';
        el.style.transform = 'translateY(22px)';

        inView(
            el,
            () => {
                animate(
                    el,
                    { opacity: [0, 1], transform: ['translateY(22px)', 'translateY(0px)'] },
                    {
                        duration: 0.65,
                        delay: delayMs / 1000,
                        ease: [0.22, 1, 0.36, 1],
                    }
                );
            },
            { margin: '0px 0px -40px 0px' }
        );
    });
}
