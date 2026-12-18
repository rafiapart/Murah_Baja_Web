import './bootstrap';
import Lenis from 'lenis';
import 'lenis/dist/lenis.css';
import { animate } from 'motion';

const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

if (!prefersReducedMotion) {
    const lenis = new Lenis({
        smoothWheel: true,
        autoRaf: false,
    });

    window.lenis = lenis;

    const raf = (time) => {
        lenis.raf(time);
        requestAnimationFrame(raf);
    };
    requestAnimationFrame(raf);
}

const animatePage = () => {
    if (prefersReducedMotion) return;

    const main = document.querySelector('main');
    if (main) {
        animate(main, { opacity: [0, 1], y: [8, 0] }, { duration: 0.28, ease: 'easeOut' });
    }

    document.querySelectorAll('button[type="submit"], nav a').forEach((element) => {
        element.addEventListener('pointerenter', () => {
            animate(element, { y: [0, -1] }, { duration: 0.12 });
        });
        element.addEventListener('pointerleave', () => {
            animate(element, { y: [-1, 0] }, { duration: 0.12 });
        });
    });
};

window.toggleSidebar = (open) => {
    const sidebar = document.getElementById('app-sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    if (!sidebar || !backdrop) return;

    if (open) {
        sidebar.classList.remove('-translate-x-full');
        backdrop.classList.remove('hidden');
        if (!prefersReducedMotion) {
            animate(backdrop, { opacity: [0, 1] }, { duration: 0.16 });
            animate(sidebar, { opacity: [0.72, 1] }, { duration: 0.16 });
        }
    } else {
        sidebar.classList.add('-translate-x-full');
        backdrop.classList.add('hidden');
    }
};

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', animatePage);
} else {
    animatePage();
}
