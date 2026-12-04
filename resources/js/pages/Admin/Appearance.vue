<script setup>
import { ref, computed } from 'vue';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import { useAppearance } from '@/composables/useAppearance';
import { router, useForm } from '@inertiajs/vue3';
import Button from 'primevue/button';
import FileUpload from 'primevue/fileupload';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    appearance_primary_palette: { type: String, default: 'blue' },
    custom_colors: { type: Object, default: null },
    loginBackground: { type: Object, default: () => ({ type: 'solid', color: '#1e293b', image: null }) },
});

const { presets, applyPreset, applyCustomColors, getActiveColors } = useAppearance();
const selectedPreset = ref(props.appearance_primary_palette);
const isCustom = ref(false);
const saving = ref(false);

const colors = ref({
    primary: '#3b82f6',
    sidebar: '#1e3a5f',
    sidebarText: '#ffffff',
    accent: '#60a5fa',
});

const loginBgForm = useForm({
    login_background_type: props.loginBackground?.type || 'solid',
    login_background_color: props.loginBackground?.color || '#1e293b',
    login_background_image: null,
});

function initColors() {
    if (selectedPreset.value === '__custom__' && props.custom_colors) {
        colors.value = { ...props.custom_colors };
        isCustom.value = true;
        applyCustomColors(props.custom_colors);
        return;
    }
    const active = getActiveColors(selectedPreset.value);
    if (active) colors.value = { ...active };
}
initColors();

function selectPreset(key) {
    selectedPreset.value = key;
    isCustom.value = false;
    const active = getActiveColors(key);
    if (active) colors.value = { ...active };
    applyPreset(key);
    saving.value = true;
    router.post('/admin/appearance', { palette: key }, {
        preserveScroll: true,
        onSuccess: () => { saving.value = false; },
        onError: () => { saving.value = false; },
    });
}

function onColorChange() {
    selectedPreset.value = '__custom__';
    isCustom.value = true;
    applyCustomColors({ ...colors.value });
}

function saveCustom() {
    saving.value = true;
    router.post('/admin/appearance', {
        palette: '__custom__',
        custom_colors: JSON.stringify(colors.value),
    }, {
        preserveScroll: true,
        onSuccess: () => {
            saving.value = false;
            isCustom.value = false;
        },
        onError: () => { saving.value = false; },
    });
}

function isActivePreset(key) {
    return selectedPreset.value === key;
}

const presetEntries = computed(() =>
    Object.entries(presets).map(([key, val]) => ({ key, ...val }))
);

function saveLoginBackground() {
    loginBgForm.post('/admin/appearance', {
        preserveScroll: true,
    });
}

function onFileSelect(event) {
    const file = event.files?.[0];
    if (file) {
        loginBgForm.login_background_image = file;
    }
}
</script>

<template>
    <div class="space-y-6 max-w-3xl">
        <div class="flex items-center gap-3">
            <i class="pi pi-palette text-primary text-2xl"></i>
            <div>
                <h1 class="text-2xl font-bold">Tampilan Aplikasi</h1>
                <p class="text-sm text-muted-color">Sesuaikan warna tema untuk tampilan dashboard.</p>
            </div>
        </div>

        <div class="bg-surface-card rounded-xl border border-border p-6 shadow-sm space-y-6">
            <!-- Preset Warna -->
            <div>
                <label class="block text-sm font-semibold text-color mb-3">Preset Warna</label>
                <div class="grid grid-cols-5 gap-2.5">
                    <div
                        v-for="entry in presetEntries"
                        :key="entry.key"
                        class="flex flex-col items-center gap-1.5 rounded-xl border-2 px-2 py-2.5 text-xs font-medium transition-all duration-200 cursor-pointer select-none"
                        :class="isActivePreset(entry.key)
                            ? 'border-primary bg-primary/5 text-primary ring-1 ring-primary/20'
                            : 'border-transparent bg-surface-hover text-muted-color hover:bg-surface-hover hover:border-surface-border'"
                        @click="selectPreset(entry.key)"
                    >
                        <span class="flex -space-x-1">
                            <span class="inline-block w-4 h-4 rounded-full border border-white/50" :style="{ backgroundColor: entry.primary }"></span>
                            <span class="inline-block w-4 h-4 rounded-full border border-white/50" :style="{ backgroundColor: entry.sidebar }"></span>
                            <span class="inline-block w-4 h-4 rounded-full border border-white/50" :style="{ backgroundColor: entry.accent }"></span>
                        </span>
                        <span class="text-center leading-tight">{{ entry.name }}</span>
                    </div>
                </div>
            </div>

            <!-- Color Pickers -->
            <div>
                <label class="block text-sm font-semibold text-color mb-3">Kustom Warna</label>
                <div class="grid grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-medium text-muted-color mb-1.5">Warna Utama</label>
                        <div class="flex items-center gap-2.5">
                            <input type="color" v-model="colors.primary" @input="onColorChange"
                                class="h-9 w-9 rounded-lg border border-surface-border cursor-pointer p-0.5 shrink-0 bg-transparent">
                            <input type="text" v-model="colors.primary" @input="onColorChange"
                                class="block w-full rounded-lg border border-surface-border px-3 py-1.5 text-xs font-mono shadow-sm focus:border-primary focus:ring-1 focus:ring-primary/20 bg-transparent text-color uppercase">
                        </div>
                        <p class="text-xs text-muted-color mt-1">Tombol, badge, link aktif</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-muted-color mb-1.5">Warna Sidebar</label>
                        <div class="flex items-center gap-2.5">
                            <input type="color" v-model="colors.sidebar" @input="onColorChange"
                                class="h-9 w-9 rounded-lg border border-surface-border cursor-pointer p-0.5 shrink-0 bg-transparent">
                            <input type="text" v-model="colors.sidebar" @input="onColorChange"
                                class="block w-full rounded-lg border border-surface-border px-3 py-1.5 text-xs font-mono shadow-sm focus:border-primary focus:ring-1 focus:ring-primary/20 bg-transparent text-color uppercase">
                        </div>
                        <p class="text-xs text-muted-color mt-1">Background sidebar kiri</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-muted-color mb-1.5">Teks Sidebar</label>
                        <div class="flex items-center gap-2.5">
                            <input type="color" v-model="colors.sidebarText" @input="onColorChange"
                                class="h-9 w-9 rounded-lg border border-surface-border cursor-pointer p-0.5 shrink-0 bg-transparent">
                            <input type="text" v-model="colors.sidebarText" @input="onColorChange"
                                class="block w-full rounded-lg border border-surface-border px-3 py-1.5 text-xs font-mono shadow-sm focus:border-primary focus:ring-1 focus:ring-primary/20 bg-transparent text-color uppercase">
                        </div>
                        <p class="text-xs text-muted-color mt-1">Warna teks di sidebar</p>
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-muted-color mb-1.5">Warna Aksen</label>
                        <div class="flex items-center gap-2.5">
                            <input type="color" v-model="colors.accent" @input="onColorChange"
                                class="h-9 w-9 rounded-lg border border-surface-border cursor-pointer p-0.5 shrink-0 bg-transparent">
                            <input type="text" v-model="colors.accent" @input="onColorChange"
                                class="block w-full rounded-lg border border-surface-border px-3 py-1.5 text-xs font-mono shadow-sm focus:border-primary focus:ring-1 focus:ring-primary/20 bg-transparent text-color uppercase">
                        </div>
                        <p class="text-xs text-muted-color mt-1">Hover, highlight</p>
                    </div>
                </div>
            </div>

            <!-- Live Preview -->
            <div>
                <label class="block text-sm font-semibold text-color mb-3">Pratinjau Sidebar</label>
                <div class="rounded-xl overflow-hidden border border-surface-border">
                    <div class="bg-surface-hover px-4 py-2 border-b border-surface-border">
                        <span class="text-xs font-semibold text-muted-color uppercase tracking-wider">Pratinjau</span>
                    </div>
                    <div class="flex h-44">
                        <div class="w-1/3 flex flex-col items-center justify-center gap-2 text-xs font-medium"
                            :style="{ backgroundColor: colors.sidebar, color: colors.sidebarText }">
                            <i class="pi pi-graduation-cap text-xl"></i>
                            <span>Sidebar</span>
                            <span class="text-xs opacity-60">Menu item</span>
                        </div>
                        <div class="flex-1 flex flex-col items-center justify-center gap-3 bg-surface-card">
                            <Button label="Tombol Utama" class="p-2 text-xs" :style="{ backgroundColor: colors.primary, borderColor: colors.primary }" />
                            <span class="text-xs font-medium" :style="{ color: colors.accent }">Teks Aksen</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Login Background -->
        <div class="bg-surface-card rounded-xl border border-border p-6 shadow-sm space-y-4">
            <div class="flex items-center gap-2">
                <i class="pi pi-lock text-primary text-xl"></i>
                <span class="font-semibold text-lg">Tampilan Halaman Login</span>
            </div>

            <div class="flex items-center gap-3">
                <label class="text-sm font-medium text-color">Tipe Background</label>
                <div class="flex gap-2">
                    <button type="button"
                        @click="loginBgForm.login_background_type = 'solid'"
                        class="px-4 py-1.5 text-sm rounded-lg border transition-all"
                        :class="loginBgForm.login_background_type === 'solid'
                            ? 'border-primary bg-primary/5 text-primary font-medium'
                            : 'border-border text-muted-color hover:border-primary/50'">
                        Solid
                    </button>
                    <button type="button"
                        @click="loginBgForm.login_background_type = 'image'"
                        class="px-4 py-1.5 text-sm rounded-lg border transition-all"
                        :class="loginBgForm.login_background_type === 'image'
                            ? 'border-primary bg-primary/5 text-primary font-medium'
                            : 'border-border text-muted-color hover:border-primary/50'">
                        Gambar
                    </button>
                </div>
            </div>

            <div v-if="loginBgForm.login_background_type === 'solid'" class="max-w-xs">
                <label class="block text-xs font-medium text-muted-color mb-1.5">Warna Background</label>
                <div class="flex items-center gap-2.5">
                    <input type="color" v-model="loginBgForm.login_background_color"
                        class="h-9 w-9 rounded-lg border border-surface-border cursor-pointer p-0.5 shrink-0 bg-transparent">
                    <input type="text" v-model="loginBgForm.login_background_color"
                        class="block w-full rounded-lg border border-surface-border px-3 py-1.5 text-xs font-mono shadow-sm focus:border-primary focus:ring-1 focus:ring-primary/20 bg-transparent text-color uppercase">
                </div>
            </div>

            <div v-else class="max-w-md">
                <label class="block text-xs font-medium text-muted-color mb-1.5">Upload Gambar Background</label>
                <FileUpload
                    mode="basic"
                    accept="image/*"
                    :maxFileSize="5242880"
                    chooseLabel="Pilih Gambar"
                    @select="onFileSelect"
                />
                <p class="text-xs text-muted-color mt-1">Format: JPG, PNG, WebP. Maks: 5MB</p>
                <div v-if="props.loginBackground?.image" class="mt-3">
                    <img :src="props.loginBackground.image" class="h-32 rounded-lg border border-border object-cover">
                </div>
                <small v-if="loginBgForm.errors.login_background_image" class="text-red-500">{{ loginBgForm.errors.login_background_image }}</small>
            </div>

            <div class="flex justify-end">
                <Button
                    label="Simpan Tampilan Login"
                    icon="pi pi-check"
                    :loading="loginBgForm.processing"
                    @click="saveLoginBackground"
                />
            </div>
        </div>

        <!-- Save -->
        <div class="flex justify-end">
            <Button
                v-if="isCustom"
                label="Simpan Pengaturan Kustom"
                icon="pi pi-check"
                :loading="saving"
                @click="saveCustom"
            />
        </div>
    </div>
</template>
