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
    menuLabel: { type: String, default: '' },
});

const emit = defineEmits(['update:visible', 'unlocked', 'closed']);

const page = usePage();
const { showError } = useToast();

const approvers = ref([]);
const selectedApprover = ref(null);
const key = ref('');
const submitting = ref(false);
const loading = ref(false);
const error = ref('');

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
        error.value = 'Pilih approver terlebih dahulu';
        return;
    }
    if (!key.value) {
        error.value = 'Masukkan key verifikasi';
        return;
    }
    error.value = '';
    submitting.value = true;
    try {
        const res = await fetch('/api/unlock-menu', {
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
            error.value = data.message || 'Key tidak valid';
            submitting.value = false;
            return;
        }
        key.value = '';
        emit('unlocked');
        emit('update:visible', false);
    } catch {
        error.value = 'Gagal terhubung ke server';
    } finally {
        submitting.value = false;
    }
};

const onClose = () => {
    key.value = '';
    error.value = '';
    selectedApprover.value = null;
    emit('closed');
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
        :header="'Buka Akses ' + menuLabel"
        :modal="true"
        :dismissable-mask="false"
        class="w-96"
    >
        <div class="space-y-4">
            <p class="text-sm text-muted-color">
                Masukkan key verifikasi dari approver untuk membuka akses ke menu ini.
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
                    :class="{ 'p-invalid': error }"
                    placeholder="XXXXXX"
                    maxlength="6"
                    autocomplete="off"
                    @keyup.enter="submit"
                />
                <small v-if="error" class="text-red-500 block mt-1">{{ error }}</small>
                <p class="text-xs text-muted-color mt-1">
                    Minta key 6 karakter dari approver yang dipilih
                </p>
            </div>
        </div>

        <template #footer>
            <Button label="Batal" severity="secondary" @click="onClose" :disabled="submitting" />
            <Button label="Buka Akses" @click="submit" :loading="submitting" />
        </template>
    </Dialog>
</template>
