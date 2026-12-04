import { useToast as usePrimeToast } from 'primevue/usetoast';

export function useToast() {
    const toast = usePrimeToast();

    function showSuccess(msg) {
        toast.add({ severity: 'success', summary: 'Berhasil', detail: msg, life: 5000 });
    }

    function showError(msg) {
        toast.add({ severity: 'error', summary: 'Gagal', detail: msg, life: 7000 });
    }

    function showWarning(msg) {
        toast.add({ severity: 'warn', summary: 'Peringatan', detail: msg, life: 6000 });
    }

    function showInfo(msg) {
        toast.add({ severity: 'info', summary: 'Informasi', detail: msg, life: 5000 });
    }

    return {
        showSuccess,
        showError,
        showWarning,
        showInfo,
    };
}
