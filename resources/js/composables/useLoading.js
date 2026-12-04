import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const isLoading = ref(false);
let initialized = false;

export function useLoading() {
    if (!initialized) {
        router.on('start', () => { isLoading.value = true; });
        router.on('finish', () => { isLoading.value = false; });
        initialized = true;
    }

    return { isLoading };
}
