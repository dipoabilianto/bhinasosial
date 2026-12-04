import { useConfirm as usePrimeConfirm } from 'primevue/useconfirm';

export function useConfirm() {
    const confirm = usePrimeConfirm();

    const confirmDelete = (message, onAccept) => {
        confirm.require({
            message: message || 'Yakin ingin menghapus data ini?',
            header: 'Konfirmasi Hapus',
            icon: 'pi pi-exclamation-triangle',
            rejectLabel: 'Batal',
            acceptLabel: 'Hapus',
            acceptClass: 'p-button-danger',
            accept: onAccept,
        });
    };

    return { confirmDelete };
}
