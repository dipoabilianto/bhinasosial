import { ref, computed } from 'vue';

export function usePagination(meta) {
    const currentPage = computed(() => meta?.current_page ?? 1);
    const lastPage = computed(() => meta?.last_page ?? 1);
    const from = computed(() => meta?.from ?? 0);
    const to = computed(() => meta?.to ?? 0);
    const total = computed(() => meta?.total ?? 0);
    const hasPages = computed(() => lastPage.value > 1);
    const hasMorePages = computed(() => currentPage.value < lastPage.value);

    return {
        currentPage,
        lastPage,
        from,
        to,
        total,
        hasPages,
        hasMorePages,
    };
}
