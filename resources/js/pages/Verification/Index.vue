<script setup>
import { ref } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Button from 'primevue/button';
import ToggleSwitch from 'primevue/toggleswitch';
import { useToast } from '@/composables/useToast';

defineOptions({ layout: DashboardLayout });

const page = usePage();
const { showSuccess, showError, showInfo } = useToast();

const props = defineProps({
    verification_enabled: Boolean,
    has_key: Boolean,
    logs: Array,
});

const enabled = ref(props.verification_enabled);
const currentKey = ref('');
const showKey = ref(false);
const generating = ref(false);

const formatDate = (date) => {
    const d = new Date(date);
    const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
    const months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    return `${days[d.getDay()]}, ${d.getDate()} ${months[d.getMonth()]} ${d.getFullYear()} ${String(d.getHours()).padStart(2, '0')}:${String(d.getMinutes()).padStart(2, '0')}:${String(d.getSeconds()).padStart(2, '0')}`;
};

const csrf = page.props.csrf_token || '';

const onToggle = async () => {
    try {
        const res = await fetch('/verification/toggle', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message);
        enabled.value = data.enabled;
        showSuccess(data.message);
        if (!enabled.value) {
            currentKey.value = '';
            showKey.value = false;
        }
        router.reload({ only: ['verification_enabled', 'has_key', 'logs'] });
    } catch (e) {
        showError(e.message || 'Gagal mengubah status');
    }
};

const generate = async () => {
    generating.value = true;
    try {
        const res = await fetch('/verification/generate', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': csrf,
            },
        });
        const data = await res.json();
        if (!res.ok) throw new Error(data.message);
        currentKey.value = data.key;
        showKey.value = true;
        showSuccess(data.message);
        router.reload({ only: ['verification_enabled', 'has_key', 'logs'] });
    } catch (e) {
        showError(e.message || 'Gagal generate key');
    } finally {
        generating.value = false;
    }
};

const copyKey = () => {
    if (currentKey.value) {
        navigator.clipboard.writeText(currentKey.value);
        showInfo('Key berhasil disalin');
    }
};
</script>

<template>
    <div class="space-y-6">
        <h1 class="text-2xl font-bold">Generate Key</h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Toggle Card -->
            <div class="card p-5 rounded-lg border border-surface">
                <h2 class="text-lg font-semibold mb-4">Status Verifikasi</h2>
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium">Aktifkan Verifikasi</p>
                        <p class="text-xs text-muted-color">
                            Saat aktif, key digunakan untuk verifikasi aksi sensitif
                        </p>
                    </div>
                    <ToggleSwitch v-model="enabled" @update:model-value="onToggle" />
                </div>
            </div>

            <!-- Key Card -->
            <div class="card p-5 rounded-lg border border-surface">
                <h2 class="text-lg font-semibold mb-4">Key Verifikasi</h2>

                <div v-if="!enabled" class="text-sm text-muted-color py-4 text-center">
                    Aktifkan verifikasi terlebih dahulu
                </div>

                <template v-else>
                    <div class="flex items-center gap-3 mb-4">
                        <div class="flex-1 font-mono text-2xl tracking-[0.3em] text-center py-3 bg-surface-hover rounded-lg select-all"
                            :class="showKey ? '' : 'text-muted-color/20'">
                            {{ showKey ? currentKey || '--------' : '••••••' }}
                        </div>
                        <Button
                            :icon="showKey ? 'pi pi-eye-slash' : 'pi pi-eye'"
                            severity="secondary"
                            outlined
                            size="small"
                            @click="showKey = !showKey"
                            v-tooltip.top="showKey ? 'Sembunyikan' : 'Lihat'"
                        />
                    </div>

                    <div class="flex gap-2">
                        <Button
                            label="Generate Key Baru"
                            icon="pi pi-refresh"
                            @click="generate"
                            :loading="generating"
                            class="flex-1"
                        />
                        <Button
                            v-if="currentKey"
                            label="Salin"
                            icon="pi pi-copy"
                            severity="secondary"
                            @click="copyKey"
                        />
                    </div>

                    <p class="text-xs text-muted-color mt-3">
                        Key akan otomatis digenerate ulang setiap kali digunakan untuk verifikasi
                    </p>
                </template>
            </div>
        </div>

        <!-- Activity Log -->
        <div class="card p-5 rounded-lg border border-surface">
            <h2 class="text-lg font-semibold mb-4">Riwayat Aktivitas</h2>

            <div v-if="!logs?.length" class="text-sm text-muted-color py-4 text-center">
                Belum ada aktivitas verifikasi
            </div>

            <div v-else class="space-y-2">
                <div v-for="log in logs" :key="log.id"
                    class="flex items-center justify-between py-2 px-3 rounded-lg bg-surface-hover/30">
                    <div class="flex items-center gap-3">
                        <i class="pi"
                            :class="{
                                'pi-check-circle text-green-500': log.event === 'approved' || log.event === 'enable' || log.event === 'generate',
                                'pi-times-circle text-red-500': log.event === 'rejected' || log.event === 'disable',
                                'pi-refresh text-blue-500': log.event === 'regenerate',
                                'pi-lock-open text-amber-500': log.event === 'unlock',
                            }">
                        </i>
                        <div>
                            <p class="text-sm">{{ log.description }}</p>
                            <p class="text-xs text-muted-color">{{ formatDate(log.created_at) }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
