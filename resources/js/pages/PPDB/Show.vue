<script setup>
import { router } from '@inertiajs/vue3';
import { ref } from 'vue';
import DashboardLayout from '@/layouts/DashboardLayout.vue';
import Button from 'primevue/button';
import Select from 'primevue/select';
import InputNumber from 'primevue/inputnumber';
import Textarea from 'primevue/textarea';
import Tag from 'primevue/tag';

defineOptions({ layout: DashboardLayout });

const props = defineProps({
    registration: Object,
});

const statusOptions = [
    { label: 'Pending', value: 'pending' },
    { label: 'Lulus Administrasi', value: 'lulus_administrasi' },
    { label: 'Tidak Lulus Administrasi', value: 'tidak_lulus_administrasi' },
    { label: 'Lulus Seleksi', value: 'lulus_seleksi' },
    { label: 'Tidak Lulus Seleksi', value: 'tidak_lulus_seleksi' },
    { label: 'Diterima', value: 'diterima' },
    { label: 'Ditolak', value: 'ditolak' },
    { label: 'Daftar Ulang', value: 'daftar_ulang' },
];

const newStatus = ref(props.registration.status);
const catatan = ref(props.registration.catatan || '');

const updateStatus = () => {
    router.put(`/ppdb/registrations/${props.registration.id}/status`, {
        status: newStatus.value,
        catatan: catatan.value,
    }, { preserveState: true });
};

const updateScore = () => {
    router.put(`/ppdb/registrations/${props.registration.id}/score`, {
        nilai_tes: nilaiTes.value,
        nilai_wawancara: nilaiWawancara.value,
        nilai_rata_rata_ijazah: nilaiIjazah.value,
    }, { preserveState: true });
};

const nilaiTes = ref(props.registration.nilai_tes || null);
const nilaiWawancara = ref(props.registration.nilai_wawancara || null);
const nilaiIjazah = ref(props.registration.nilai_rata_rata_ijazah || null);
</script>

<template>
    <div class="max-w-4xl space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <Button label="Kembali" icon="pi pi-arrow-left" severity="secondary" text
                    @click="router.get('/ppdb/registrations')" />
                <h1 class="text-2xl font-bold mt-2">{{ registration.nama_lengkap }}</h1>
                <p class="text-sm text-text-secondary">No. {{ registration.nomor_pendaftaran }}</p>
            </div>
            <Tag :value="registration.status" class="text-sm" />
        </div>

        <!-- Data Diri -->
        <div class="bg-surface-card rounded-xl border border-border p-6">
            <h2 class="font-semibold mb-4">Data Pribadi</h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><span class="text-text-secondary">Nama Lengkap</span><p class="font-medium">{{ registration.nama_lengkap }}</p></div>
                <div><span class="text-text-secondary">Panggilan</span><p class="font-medium">{{ registration.panggilan || '-' }}</p></div>
                <div><span class="text-text-secondary">Tempat, Tgl Lahir</span><p class="font-medium">{{ registration.tempat_lahir }}, {{ registration.tanggal_lahir }}</p></div>
                <div><span class="text-text-secondary">Jenis Kelamin</span><p class="font-medium">{{ registration.jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</p></div>
                <div><span class="text-text-secondary">Agama</span><p class="font-medium">{{ registration.agama || '-' }}</p></div>
                <div><span class="text-text-secondary">NIK/NISN</span><p class="font-medium">{{ registration.nik || '-' }} / {{ registration.nisn || '-' }}</p></div>
                <div><span class="text-text-secondary">Anak Ke</span><p class="font-medium">{{ registration.anak_ke || '-' }}</p></div>
                <div><span class="text-text-secondary">Jumlah Saudara</span><p class="font-medium">{{ registration.jumlah_saudara ?? '-' }}</p></div>
            </div>
        </div>

        <!-- Alamat -->
        <div class="bg-surface-card rounded-xl border border-border p-6">
            <h2 class="font-semibold mb-4">Alamat & Kontak</h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div class="col-span-2"><span class="text-text-secondary">Alamat</span><p class="font-medium">{{ registration.alamat || '-' }}</p></div>
                <div><span class="text-text-secondary">RT/RW</span><p class="font-medium">{{ registration.rt_rw || '-' }}</p></div>
                <div><span class="text-text-secondary">Kelurahan/Kecamatan</span><p class="font-medium">{{ registration.kelurahan }} / {{ registration.kecamatan }}</p></div>
                <div><span class="text-text-secondary">Kota/Provinsi</span><p class="font-medium">{{ registration.kota }} / {{ registration.provinsi }}</p></div>
                <div><span class="text-text-secondary">Telepon/Email</span><p class="font-medium">{{ registration.telepon || '-' }} / {{ registration.email || '-' }}</p></div>
            </div>
        </div>

        <!-- Pendidikan & Orang Tua -->
        <div class="bg-surface-card rounded-xl border border-border p-6">
            <h2 class="font-semibold mb-4">Pendidikan & Orang Tua</h2>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div><span class="text-text-secondary">Asal Sekolah</span><p class="font-medium">{{ registration.asal_sekolah || '-' }}</p></div>
                <div><span class="text-text-secondary">Tahun Lulus</span><p class="font-medium">{{ registration.tahun_lulus || '-' }}</p></div>
                <div><span class="text-text-secondary">Jalur</span><p class="font-medium">{{ registration.jalur_pendaftaran }}</p></div>
                <div><span class="text-text-secondary">Gelombang</span><p class="font-medium">{{ registration.wave?.nama || '-' }}</p></div>
                <div><span class="text-text-secondary">Ayah</span><p class="font-medium">{{ registration.nama_ayah || '-' }}</p></div>
                <div><span class="text-text-secondary">Ibu</span><p class="font-medium">{{ registration.nama_ibu || '-' }}</p></div>
                <div><span class="text-text-secondary">Wali</span><p class="font-medium">{{ registration.nama_wali || '-' }}</p></div>
                <div><span class="text-text-secondary">Telepon Ortu</span><p class="font-medium">{{ registration.telepon_ortu || '-' }}</p></div>
            </div>
        </div>

        <!-- Status -->
        <div class="bg-surface-card rounded-xl border border-border p-6">
            <h2 class="font-semibold mb-4">Update Status</h2>
            <div class="flex gap-4 items-end">
                <div class="flex-1">
                    <label class="block text-sm font-medium mb-1">Status</label>
                    <Select v-model="newStatus" :options="statusOptions" option-value="value" option-label="label" class="w-full" />
                </div>
                <Button label="Simpan Status" icon="pi pi-check" @click="updateStatus" />
                <Button v-if="registration.nomor_ujian" label="Cetak Kartu" icon="pi pi-print" severity="secondary"
                    @click="window.open(`/ppdb/kartu/${registration.id}`, '_blank')" />
            </div>
            <div class="mt-3">
                <label class="block text-sm font-medium mb-1">Catatan</label>
                <Textarea v-model="catatan" class="w-full" rows="2" placeholder="Catatan internal..." />
            </div>
        </div>

        <!-- Nilai -->
        <div class="bg-surface-card rounded-xl border border-border p-6">
            <h2 class="font-semibold mb-4">Nilai Seleksi</h2>
            <div class="grid grid-cols-3 gap-4 items-end">
                <div>
                    <label class="block text-sm font-medium mb-1">Nilai Tes</label>
                    <InputNumber v-model="nilaiTes" class="w-full" :min="0" :max="100" :decimal="2" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Nilai Wawancara</label>
                    <InputNumber v-model="nilaiWawancara" class="w-full" :min="0" :max="100" :decimal="2" />
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Rata-rata Ijazah</label>
                    <InputNumber v-model="nilaiIjazah" class="w-full" :min="0" :max="100" :decimal="2" />
                </div>
            </div>
            <div v-if="registration.total_nilai !== null" class="mt-3 text-sm">
                <strong>Total Nilai:</strong> {{ registration.total_nilai }}
                <span v-if="registration.peringkat" class="ml-4"><strong>Peringkat:</strong> {{ registration.peringkat }}</span>
            </div>
            <Button label="Simpan Nilai" icon="pi pi-save" @click="updateScore" class="mt-3" />
        </div>
    </div>
</template>
