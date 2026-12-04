<script setup>
import { router } from '@inertiajs/vue3';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Button from 'primevue/button';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    profile: Object,
});
</script>

<template>
    <div class="space-y-4 max-w-3xl">
        <div class="flex items-center justify-between">
            <h1 class="text-2xl font-bold">Profil Sekolah</h1>
            <Button label="Edit Profil" icon="pi pi-pencil" @click="router.get('/school-profile/create')" />
        </div>

        <div v-if="!profile" class="bg-surface-card rounded-xl border border-border p-12 text-center">
            <i class="pi pi-building text-4xl text-muted-color mb-4"></i>
            <p class="text-muted-color">Profil sekolah belum diisi.</p>
            <Button label="Isi Profil Sekolah" icon="pi pi-plus" class="mt-4" @click="router.get('/school-profile/create')" />
        </div>

        <div v-else class="bg-surface-card rounded-xl border border-border p-6 space-y-6">
            <div class="flex items-center gap-4 pb-4 border-b border-border">
                <div class="w-16 h-16 bg-primary/10 rounded-xl flex items-center justify-center">
                    <i class="pi pi-building text-primary text-3xl"></i>
                </div>
                <div>
                    <h2 class="text-xl font-bold">{{ profile.nama_sekolah }}</h2>
                    <p class="text-sm text-muted-color">NPSN: {{ profile.npsn || '-' }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="text-xs text-muted-color uppercase tracking-wider">NSS</label>
                    <p>{{ profile.nss || '-' }}</p>
                </div>
                <div>
                    <label class="text-xs text-muted-color uppercase tracking-wider">Akreditasi</label>
                    <p>{{ profile.akreditasi || '-' }}</p>
                </div>
                <div>
                    <label class="text-xs text-muted-color uppercase tracking-wider">Email</label>
                    <p>{{ profile.email || '-' }}</p>
                </div>
                <div>
                    <label class="text-xs text-muted-color uppercase tracking-wider">Telepon</label>
                    <p>{{ profile.telepon || '-' }}</p>
                </div>
                <div>
                    <label class="text-xs text-muted-color uppercase tracking-wider">Website</label>
                    <p>{{ profile.website || '-' }}</p>
                </div>
                <div>
                    <label class="text-xs text-muted-color uppercase tracking-wider">Kepala Sekolah</label>
                    <p>{{ profile.kepala_sekolah || '-' }}</p>
                </div>
            </div>

            <div>
                <label class="text-xs text-muted-color uppercase tracking-wider">Alamat</label>
                <p>{{ profile.alamat || '-' }}, {{ profile.kelurahan || '' }}, {{ profile.kecamatan || '' }}, {{ profile.kota || '' }}, {{ profile.provinsi || '' }} {{ profile.kode_pos || '' }}</p>
            </div>

            <div v-if="profile.yayasan">
                <label class="text-xs text-muted-color uppercase tracking-wider">Yayasan</label>
                <p>{{ profile.yayasan }}</p>
            </div>

            <div v-if="profile.visi">
                <label class="text-xs text-muted-color uppercase tracking-wider">Visi</label>
                <p class="text-sm italic">{{ profile.visi }}</p>
            </div>

            <div v-if="profile.misi">
                <label class="text-xs text-muted-color uppercase tracking-wider">Misi</label>
                <p class="text-sm italic whitespace-pre-line">{{ profile.misi }}</p>
            </div>

            <div v-if="profile.sejarah">
                <label class="text-xs text-muted-color uppercase tracking-wider">Sejarah</label>
                <p class="text-sm whitespace-pre-line">{{ profile.sejarah }}</p>
            </div>

            <div v-if="profile.sosial_media?.length">
                <label class="text-xs text-muted-color uppercase tracking-wider">Media Sosial</label>
                <div class="flex flex-wrap gap-2 mt-1">
                    <span v-for="(url, platform) in profile.sosial_media" :key="platform"
                        class="text-xs bg-surface-hover px-2 py-1 rounded">
                        {{ platform }}: {{ url }}
                    </span>
                </div>
            </div>

            <div v-if="profile.google_maps">
                <label class="text-xs text-muted-color uppercase tracking-wider">Lokasi</label>
                <div class="mt-1 rounded-lg overflow-hidden border border-border">
                    <iframe :src="profile.google_maps" width="100%" height="250" style="border:0;" allowfullscreen loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</template>
