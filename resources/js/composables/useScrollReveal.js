import { animate } from 'motion';

export function useScrollReveal() {
    function observe(el, callback, threshold = 0.1) {
        if (!el) return;
        const observer = new IntersectionObserver(
            ([entry]) => {
                if (entry.isIntersecting) {
                    callback();
                    observer.disconnect();
                }
            },
            { threshold, rootMargin: '0px 0px -60px 0px' }
        );
        observer.observe(el);
    }

    function reveal(el, options = {}) {
        const {
            from = { opacity: 0, y: 40 },
            to = { opacity: 1, y: 0 },
            duration = 0.6,
            delay = 0,
            easing = [0.25, 0.1, 0.25, 1],
        } = options;

        if (!el) return;
        animate(el, from, { duration: 0 });
        observe(el, () => animate(el, to, { duration, delay, easing }));
    }

    function revealStagger(elements, options = {}) {
        const {
            from = { opacity: 0, y: 30 },
            to = { opacity: 1, y: 0 },
            duration = 0.5,
            staggerDelay = 0.08,
            easing = [0.25, 0.1, 0.25, 1],
        } = options;

        elements.forEach((el, i) => {
            if (!el) return;
            animate(el, from, { duration: 0 });
            observe(el, () =>
                animate(el, to, { duration, delay: i * staggerDelay, easing })
            );
        });
    }

    function revealFrom(el, direction = 'left', options = {}) {
        const {
            duration = 0.6,
            delay = 0,
            easing = [0.25, 0.1, 0.25, 1],
        } = options;

        const offsets = {
            left: { x: -40, y: 0 },
            right: { x: 40, y: 0 },
            up: { x: 0, y: 40 },
            down: { x: 0, y: -40 },
        };

        const offset = offsets[direction] || offsets.up;
        if (!el) return;

        animate(el, { opacity: 0, x: offset.x, y: offset.y }, { duration: 0 });
        observe(el, () =>
            animate(el, { opacity: 1, x: 0, y: 0 }, { duration, delay, easing })
        );
    }

    return { reveal, revealStagger, revealFrom };
}
