import Alpine from 'alpinejs';
import intersect from '@alpinejs/intersect';
import { animate, inView } from 'motion';

Alpine.plugin(intersect);
window.Alpine = Alpine;

// Lazy-loaded browser PDF trimmer (strictly keeps only pages 1-2 before uploading showcase PDF)
window.trimPdfToTwoPages = async function (file, maxPages = 2) {
    const { PDFDocument } = await import('pdf-lib');
    const arrayBuffer = await file.arrayBuffer();
    const srcDoc = await PDFDocument.load(arrayBuffer, { ignoreEncryption: true });
    const originalPages = srcDoc.getPageCount();

    if (originalPages <= maxPages) {
        return { file, originalPages, keptPages: originalPages, trimmed: false };
    }

    const outDoc = await PDFDocument.create();
    const indices = Array.from({ length: maxPages }, (_, idx) => idx);
    const copied = await outDoc.copyPages(srcDoc, indices);
    copied.forEach((page) => outDoc.addPage(page));

    const trimmedBytes = await outDoc.save();
    const baseName = file.name.replace(/\.pdf$/i, '');
    const trimmedFile = new File([trimmedBytes], `${baseName}-showcase-2hal.pdf`, {
        type: 'application/pdf',
        lastModified: Date.now(),
    });

    return { file: trimmedFile, originalPages, keptPages: maxPages, trimmed: true };
};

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
