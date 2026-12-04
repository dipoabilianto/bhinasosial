import { ref, onUnmounted } from 'vue';

export function useCountUp() {
    const countRef = ref(0);
    let animationId = null;

    function startCount(target, duration = 1500) {
        if (target <= 0) {
            countRef.value = 0;
            return;
        }

        const startTime = performance.now();
        const startValue = 0;

        function update(currentTime) {
            const elapsed = currentTime - startTime;
            const progress = Math.min(elapsed / duration, 1);

            const eased = 1 - Math.pow(1 - progress, 3);
            countRef.value = Math.floor(startValue + (target - startValue) * eased);

            if (progress < 1) {
                animationId = requestAnimationFrame(update);
            }
        }

        animationId = requestAnimationFrame(update);
    }

    function reset() {
        if (animationId) {
            cancelAnimationFrame(animationId);
            animationId = null;
        }
        countRef.value = 0;
    }

    onUnmounted(() => {
        if (animationId) {
            cancelAnimationFrame(animationId);
        }
    });

    return { countRef, startCount, reset };
}
