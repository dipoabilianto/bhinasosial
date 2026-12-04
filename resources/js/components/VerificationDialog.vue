<script setup>
import { ref, onMounted } from 'vue';
import { usePage } from '@inertiajs/vue3';
import Dialog from 'primevue/dialog';
import Select from 'primevue/select';
import InputText from 'primevue/inputtext';
import Button from 'primevue/button';
import { useToast } from '@/composables/useToast';

const props = defineProps({
    visible: Boolean,
    actionDescription: { type: String, default: '' },
});

const emit = defineEmits(['update:visible', 'verified']);

const page = usePage();
const { showError } = useToast();

const approvers = ref([]);
const selectedApprover = ref(null);
const key = ref('');
const submitting = ref(false);
const loading = ref(false);

const fetchApprovers = async () => {
    if (page.props.auth?.approvers?.length) {
        approvers.value = page.props.auth.approvers;
        return;
    }
    loading.value = true;
    try {
        const res = await fetch('/api/approvers');
        const data = await res.json();
        approvers.value = data.approvers || [];
    } catch {
        showError('Gagal memuat daftar approver');
    } finally {
        loading.value = false;
    }
};

const submit = async () => {
    if (!selectedApprover.value) {
        showError('Pilih approver terlebih dahulu');
        return;
    }
    if (key.value.length !== 6) {
        showError('Key harus 6 karakter');
        return;
    }
    submitting.value = true;
    try {
        const res = await fetch('/api/verify-key', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': page.props.csrf_token || '',
            },
            body: JSON.stringify({
                approver_user_id: selectedApprover.value,
                key: key.value.toUpperCase(),
            }),
        });
        const data = await res.json();
        if (!res.ok) {
            showError(data.message || 'Verifikasi gagal');
            submitting.value = false;
            return;
        }
        emit('verified');
        emit('update:visible', false);
    } catch (e) {
        showError('Gagal terhubung ke server');
    } finally {
        submitting.value = false;
    }
};

const onClose = () => {
    selectedApprover.value = null;
    key.value = '';
    emit('update:visible', false);
};

onMounted(() => {
    fetchApprovers();
});
</script>

<template>
    <Dialog
        :visible="visible"
        @update:visible="onClose"
        header="Verifikasi Key"
        :modal="true"
        class="w-96"
    >
        <div class="space-y-4">
            <p v-if="actionDescription" class="text-sm text-muted-color">
                {{ actionDescription }}
            </p>

            <div>
                <label class="block text-sm font-medium mb-1">Pilih Approver</label>
                <Select
                    v-model="selectedApprover"
                    :options="approvers"
                    option-value="id"
                    option-label="name"
                    class="w-full"
                    placeholder="Pilih approver"
                    :loading="loading"
                />
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">
                    Masukkan Key <span class="text-red-500">*</span>
                </label>
                <InputText
                    v-model="key"
                    class="w-full font-mono text-center tracking-widest uppercase"
                    placeholder="XXXXXX"
                    maxlength="6"
                    autocomplete="off"
                    @keyup.enter="submit"
                />
                <p class="text-xs text-muted-color mt-1">
                    Minta key 6 karakter dari approver yang dipilih
                </p>
            </div>
        </div>

        <template #footer>
            <Button label="Batal" severity="secondary" @click="onClose" :disabled="submitting" />
            <Button label="Verifikasi &amp; Lanjutkan" @click="submit" :loading="submitting" />
        </template>
    </Dialog>
</template>
