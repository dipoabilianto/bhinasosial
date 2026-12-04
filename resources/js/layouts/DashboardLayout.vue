<script setup>
import { ref, computed, watch } from 'vue';
import { router, usePage } from '@inertiajs/vue3';
import Toast from 'primevue/toast';
import ConfirmDialog from 'primevue/confirmdialog';
import Select from 'primevue/select';
import { useConfirm } from 'primevue/useconfirm';
import { useToast } from '@/composables/useToast';
import SidebarMenu from '@/components/ui/SidebarMenu.vue';
import NotificationDropdown from '@/Components/NotificationDropdown.vue';
import UnlockDialog from '@/components/UnlockDialog.vue';
import { useAuth } from '@/composables/useAuth';

const page = usePage();
const user = page.props.auth?.user;
const { can, hasRole } = useAuth();
const pageOverrides = computed(() => page.props.page_overrides || []);
const canBypassLock = computed(() => hasRole('keylock') || can('keylock.bypass'));
const canGenerateKey = computed(() => can('keylock.generate'));
const sidebarOpen = ref(true);
const confirm = useConfirm();
const { showSuccess, showError, showWarning } = useToast();

const flash = computed(() => page.props.flash);
const logoUrl = computed(() => {
    const logo = page.props.school?.logo;
    if (!logo) return null;
    if (logo.startsWith('http')) return logo;
    return `/storage/${logo}`;
});

watch(flash, (val) => {
    if (val?.success) showSuccess(val.success);
    else if (val?.error) showError(val.error);
    else if (val?.warning) showWarning(val.warning);
}, { immediate: true });

const navigateTo = (path) => {
    if (path) {
        router.visit(path);
    }
};

const unlockDialogVisible = ref(false);
const unlockTarget = ref(null);

const handleLocked = (item) => {
    if (canBypassLock.value) {
        const separator = item.path.includes('?') ? '&' : '?';
        router.visit(`${item.path}${separator}view=1`);
    } else {
        unlockTarget.value = item;
        unlockDialogVisible.value = true;
    }
};

const handleUnlocked = () => {
    if (unlockTarget.value?.path) {
        const separator = unlockTarget.value.path.includes('?') ? '&' : '?';
        router.visit(`${unlockTarget.value.path}${separator}view=1`);
    }
    unlockTarget.value = null;
};

const handleUnlockClosed = () => {
    unlockTarget.value = null;
    router.visit('/dashboard');
};

const urlParams = new URLSearchParams(window.location.search);
const academicYearId = ref(
    Number(urlParams.get('academic_year_id') || localStorage.getItem('academic_year_id')) || null
);

router.on('before', (event) => {
    const year = localStorage.getItem('academic_year_id');
    if (year && event.detail?.visit) {
        if (!event.detail.visit.data) event.detail.visit.data = {};
        event.detail.visit.data.academic_year_id = year;
    }
});

const onChangeYear = () => {
    if (academicYearId.value) {
        localStorage.setItem('academic_year_id', academicYearId.value);
    } else {
        localStorage.removeItem('academic_year_id');
    }
    const params = { academic_year_id: academicYearId.value };
    router.get(window.location.pathname, params, { preserveState: true, preserveScroll: true });
};

const confirmLogout = () => {
    confirm.require({
        message: 'Yakin ingin keluar?',
        header: 'Konfirmasi',
        icon: 'pi pi-exclamation-triangle',
        rejectLabel: 'Batal',
        acceptLabel: 'Keluar',
        acceptClass: 'p-button-danger',
        accept: () => router.post('/logout'),
    });
};

const menuItems = computed(() => {
    const verificationEnabled = page.props.auth?.user?.verification_enabled;

    const groups = [
        ...(verificationEnabled || canGenerateKey.value
            ? [{
                label: 'Generate Key', menuKey: 'menu_generate_key', icon: 'pi pi-shield',
                command: () => navigateTo('/verification'), path: '/verification',
            }]
            : []),
        {
            label: 'Dashboard', menuKey: 'menu_dashboard', icon: 'pi pi-home',
            command: () => navigateTo('/dashboard'), path: '/dashboard',
        },
        {
            label: 'Master Data', menuKey: 'menu_master_data', icon: 'pi pi-database',
            defaultPermission: 'master-data.read',
            items: [
                { label: 'Profil Sekolah', menuKey: 'menu_master_data__profil_sekolah', icon: 'pi pi-building', path: '/school-profile' },
                { label: 'Tahun Akademik', menuKey: 'menu_master_data__tahun_akademik', icon: 'pi pi-calendar', path: '/academic-years' },
                { label: 'Semester', menuKey: 'menu_master_data__semester', icon: 'pi pi-calendar-clock', path: '/semesters' },
                { label: 'Tingkat Kelas', menuKey: 'menu_master_data__tingkat_kelas', icon: 'pi pi-sort-numeric-up', path: '/grade-levels' },
                { label: 'Jurusan', menuKey: 'menu_master_data__jurusan', icon: 'pi pi-sitemap', path: '/departments' },
                { label: 'Kelas', menuKey: 'menu_master_data__kelas', icon: 'pi pi-th-large', path: '/school-classes' },
                { label: 'Mata Pelajaran', menuKey: 'menu_master_data__mata_pelajaran', icon: 'pi pi-book', path: '/subjects' },
                { label: 'Ruangan', menuKey: 'menu_master_data__ruangan', icon: 'pi pi-building-columns', path: '/rooms' },
            ],
        },
        {
            label: 'Master Management', menuKey: 'menu_master_management', icon: 'pi pi-users',
            defaultPermission: 'master-management.read',
            items: [
                { label: 'Referensi Jabatan', menuKey: 'menu_master_management__referensi_jabatan', icon: 'pi pi-id-card', path: '/ref-jabatan' },
                { label: 'Guru', menuKey: 'menu_master_management__guru', icon: 'pi pi-users', path: '/teachers' },
                { label: 'Siswa', menuKey: 'menu_master_management__siswa', icon: 'pi pi-user', path: '/students', locked: !pageOverrides.value?.includes('students') },
                { label: 'Jam Pelajaran', menuKey: 'menu_master_management__jam_pelajaran', icon: 'pi pi-clock', path: '/lesson-hours' },
                { label: 'Rombel', menuKey: 'menu_master_management__rombel', icon: 'pi pi-table', path: '/study-groups', locked: !pageOverrides.value?.includes('rombel') },
                { label: 'Penempatan Siswa', menuKey: 'menu_master_management__penempatan_siswa', icon: 'pi pi-user-plus', path: '/class-assignments', locked: !pageOverrides.value?.includes('penempatan_siswa') },
                { label: 'Jadwal', menuKey: 'menu_master_management__jadwal', icon: 'pi pi-clock', path: '/schedules', locked: !pageOverrides.value?.includes('jadwal') },
            ],
        },
        {
            label: 'Akademik', menuKey: 'menu_akademik', icon: 'pi pi-chart-bar',
            defaultPermission: 'academic.read',
            items: [
                { label: 'Absensi', menuKey: 'menu_akademik__absensi', icon: 'pi pi-check-circle', path: '/academic/attendances' },
                { label: 'Nilai', menuKey: 'menu_akademik__nilai', icon: 'pi pi-percentage', path: '/academic/scores' },
                { label: 'Grafik Nilai', menuKey: 'menu_akademik__grafik_nilai', icon: 'pi pi-chart-line', path: '/academic/scores/chart' },
                { label: 'Nilai Akhir', menuKey: 'menu_akademik__nilai_akhir', icon: 'pi pi-verified', path: '/academic/final-scores' },
                { label: 'KKM', menuKey: 'menu_akademik__kkm', icon: 'pi pi-check-square', path: '/academic/kkms' },
                { label: 'Pengampu Mapel', menuKey: 'menu_akademik__pengampu_mapel', icon: 'pi pi-user-edit', path: '/academic/teacher-subjects' },
                { label: 'Transkrip', menuKey: 'menu_akademik__transkrip', icon: 'pi pi-file', path: '/academic/transcripts' },
            ],
        },
        {
            label: 'Website', menuKey: 'menu_website', icon: 'pi pi-globe',
            defaultPermission: 'website.manage',
            items: [
                { label: 'Berita', menuKey: 'menu_website__berita', icon: 'pi pi-megaphone', path: '/website/posts' },
                { label: 'Agenda', menuKey: 'menu_website__agenda', icon: 'pi pi-calendar', path: '/website/agendas' },
                { label: 'Prestasi', menuKey: 'menu_website__prestasi', icon: 'pi pi-star', path: '/website/achievements' },
                { label: 'Galeri', menuKey: 'menu_website__galeri', icon: 'pi pi-images', path: '/website/galleries' },
                { label: 'Banner', menuKey: 'menu_website__banner', icon: 'pi pi-image', path: '/website/banners' },
                { label: 'FAQ', menuKey: 'menu_website__faq', icon: 'pi pi-question-circle', path: '/website/faqs' },
                { label: 'Download', menuKey: 'menu_website__download', icon: 'pi pi-download', path: '/website/downloads' },
                { label: 'Pengumuman', menuKey: 'menu_website__pengumuman', icon: 'pi pi-megaphone', path: '/website/announcements' },
            ],
        },
        {
            label: 'Alumni', menuKey: 'menu_alumni', icon: 'pi pi-graduation-cap',
            command: () => navigateTo('/alumni'), path: '/alumni',
        },
        {
            label: 'Surat', menuKey: 'menu_surat', icon: 'pi pi-envelope',
            items: [
                { label: 'Surat', menuKey: 'menu_surat__surat', icon: 'pi pi-file-pen', path: '/correspondence/letters' },
                { label: 'Template', menuKey: 'menu_surat__template', icon: 'pi pi-copy', path: '/correspondence/templates' },
            ],
        },
        {
            label: 'Inventaris', menuKey: 'menu_inventaris', icon: 'pi pi-box',
            items: [
                { label: 'Barang', menuKey: 'menu_inventaris__barang', icon: 'pi pi-cube', path: '/inventory/items' },
            ],
        },
        {
            label: 'PPDB', menuKey: 'menu_ppdb', icon: 'pi pi-graduation-cap',
            defaultPermission: 'ppdb.manage',
            items: [
                { label: 'Pendaftaran', menuKey: 'menu_ppdb__pendaftaran', icon: 'pi pi-list', path: '/ppdb/registrations' },
                { label: 'Gelombang', menuKey: 'menu_ppdb__gelombang', icon: 'pi pi-wave-pulse', path: '/ppdb/waves' },
            ],
        },
        {
            label: 'Pengaturan', menuKey: 'menu_pengaturan', icon: 'pi pi-cog',
            defaultPermission: 'system.settings',
            items: [
                { label: 'Roles', menuKey: 'menu_pengaturan__roles', icon: 'pi pi-shield', path: '/admin/roles' },
                { label: 'Users', menuKey: 'menu_pengaturan__users', icon: 'pi pi-users', path: '/admin/users' },
                { label: 'Tampilan', menuKey: 'menu_pengaturan__tampilan', icon: 'pi pi-palette', path: '/admin/appearance' },
                { label: 'Log Activity', menuKey: 'menu_pengaturan__log_activity', icon: 'pi pi-history', path: '/admin/activity-logs' },
                { label: 'Backup', menuKey: 'menu_pengaturan__backup', icon: 'pi pi-database', path: '/admin/backups' },
                { label: 'Lisensi', menuKey: 'menu_pengaturan__lisensi', icon: 'pi pi-key', path: '/admin/settings' },
            ],
        },
    ];

    if (canBypassLock.value) {
        groups.forEach(group => {
            if (group.items) {
                group.items.forEach(item => {
                    delete item.locked;
                });
            }
        });
    }

    return groups.filter(group => {
        if (group.defaultPermission && !can(group.defaultPermission)) return false;

        if (group.items) {
            const filtered = group.items.filter(sub =>
                !group.defaultPermission || can(group.defaultPermission)
            );
            group.items = filtered;
            return filtered.length > 0;
        }

        return true;
    });
});
</script>

<template>
    <div class="flex h-screen overflow-hidden bg-surface">
        <aside
            class="fixed inset-y-0 left-0 z-30 flex flex-col border-r shadow-md gpu gpu-will-change"
            :class="sidebarOpen ? 'w-64' : 'w-20'"
            :style="{
                backgroundColor: 'var(--app-sidebar-bg, var(--p-surface-card))',
                borderColor: 'var(--p-content-border-color)',
                transition: 'width 0.25s cubic-bezier(0.4, 0, 0.2, 1)',
            }"
        >
            <div class="flex items-center h-16 px-4 border-b border-border shrink-0"
                :class="{ 'justify-center': !sidebarOpen }"
                :style="{ borderColor: 'var(--p-content-border-color)' }">
                <div class="w-9 h-9 rounded-lg flex items-center justify-center shrink-0 overflow-hidden">
                    <img v-if="logoUrl" :src="logoUrl" alt="Logo" class="w-full h-full object-contain gpu">
                    <div v-else class="w-full h-full bg-primary flex items-center justify-center">
                        <i class="pi pi-graduation-cap text-primary-contrast text-lg"></i>
                    </div>
                </div>
                <span v-if="sidebarOpen" class="ml-3 font-semibold text-lg truncate gpu"
                    :style="{
                        color: 'var(--app-sidebar-text, var(--p-text-color))',
                        transition: 'opacity 0.2s ease',
                    }">
                    {{ $page.props.appName || 'Bhina Sosial' }}
                </span>
            </div>

            <div class="flex-1 overflow-y-auto overflow-x-hidden py-1.5">
                <SidebarMenu :items="menuItems" :collapsed="!sidebarOpen" @locked="handleLocked" />
            </div>

            <div class="border-t p-2 shrink-0" :style="{ borderColor: 'var(--p-content-border-color)' }">
                <div
                    class="flex items-center gap-3 px-3 py-2.5 rounded-lg cursor-pointer transition-colors duration-150"
                    :style="{ color: 'var(--app-sidebar-text, var(--p-text-color))' }"
                    @click="confirmLogout"
                >
                    <i class="pi pi-sign-out shrink-0" :style="{ color: 'var(--app-accent, #ef4444)' }"></i>
                    <span v-if="sidebarOpen" class="text-sm font-medium">Keluar</span>
                </div>
            </div>
        </aside>

        <div
            class="flex-1 flex flex-col gpu gpu-will-change"
            :class="sidebarOpen ? 'ml-64' : 'ml-20'"
            :style="{ transition: 'margin-left 0.25s cubic-bezier(0.4, 0, 0.2, 1)' }"
        >
            <header class="h-16 bg-surface-card/80 backdrop-blur-sm border-b border-border flex items-center justify-between px-6 sticky top-0 z-20 gpu">
                <div class="flex items-center gap-4">
                    <button @click="sidebarOpen = !sidebarOpen" class="p-2 rounded-lg hover:bg-surface-hover transition-colors duration-150">
                        <i :class="['pi text-lg', sidebarOpen ? 'pi-times' : 'pi-bars']"></i>
                    </button>
                    <div class="h-5 w-px bg-border hidden sm:block"></div>
                    <span class="text-sm text-text-secondary hidden sm:block">{{ page.component?.replace(/\//g, ' / ') || '' }}</span>
                </div>

                <div class="flex items-center gap-2.5">
                    <div :class="{ 'pulse-ay': !academicYearId }">
                        <Select v-model="academicYearId" :options="page.props.academic_years"
                            option-value="id" option-label="nama" placeholder="Tahun Ajaran"
                            show-clear class="w-44" @change="onChangeYear" />
                    </div>
                    <NotificationDropdown />
                    <div class="w-8 h-8 bg-primary/10 rounded-full flex items-center justify-center">
                        <i class="pi pi-user text-primary text-sm"></i>
                    </div>
                    <span class="text-sm font-medium truncate max-w-[140px]">{{ user?.name }}</span>
                </div>
            </header>

            <div v-if="!academicYearId"
                class="bg-amber-50 border-b border-amber-200 px-6 py-2 text-sm text-amber-800 flex items-center justify-center gap-2 sticky top-16 z-10">
                <i class="pi pi-exclamation-triangle text-amber-500"></i>
                <span>Silakan pilih <strong>Tahun Ajaran</strong> terlebih dahulu</span>
            </div>

            <main class="flex-1 overflow-y-auto p-6">
                <Transition name="page" mode="out-in">
                    <slot />
                </Transition>
            </main>
        </div>
    </div>

    <UnlockDialog
        v-model:visible="unlockDialogVisible"
        :menu-label="unlockTarget?.label || ''"
        @unlocked="handleUnlocked"
        @closed="handleUnlockClosed"
    />
    <Toast position="top-right" />
    <ConfirmDialog />
</template>

<style scoped>
@keyframes ay-pulse {
    0%, 100% {
        background-color: rgba(239, 68, 68, 0.15);
        box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4), inset 0 0 0 2px rgb(239, 68, 68);
    }
    50% {
        background-color: rgba(239, 68, 68, 0.3);
        box-shadow: 0 0 0 6px rgba(239, 68, 68, 0.6), inset 0 0 0 2px rgb(220, 38, 38);
    }
}
.pulse-ay :deep(.p-select) {
    animation: ay-pulse 1.2s ease-in-out infinite;
    border-color: rgb(239, 68, 68) !important;
}
</style>
