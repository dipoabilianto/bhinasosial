<?php

declare(strict_types=1);

namespace Database\Seeders;

use App\Models\System\Setting;
use Illuminate\Database\Seeder;

class MenuVisibilitySeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            // Dashboard
            'menu_dashboard' => '1',

            // Master Data
            'menu_master_data' => '1',
            'menu_master_data__profil_sekolah' => '1',
            'menu_master_data__tahun_akademik' => '1',
            'menu_master_data__semester' => '1',
            'menu_master_data__tingkat_kelas' => '1',
            'menu_master_data__jurusan' => '1',
            'menu_master_data__kompetensi_keahlian' => '1',
            'menu_master_data__kelas' => '1',
            'menu_master_data__kurikulum' => '1',
            'menu_master_data__mata_pelajaran' => '1',
            'menu_master_data__ruangan' => '1',

            // Master Management
            'menu_master_management' => '1',
            'menu_master_management__referensi_jabatan' => '1',
            'menu_master_management__guru' => '1',
            'menu_master_management__siswa' => '1',
            'menu_master_management__orang_tua' => '1',
            'menu_master_management__karyawan' => '1',
            'menu_master_management__jam_pelajaran' => '1',
            'menu_master_management__hari_sekolah' => '1',

            // Akademik
            'menu_akademik' => '1',
            'menu_akademik__rombel' => '1',
            'menu_akademik__penempatan_siswa' => '1',
            'menu_akademik__jadwal' => '1',
            'menu_akademik__absensi' => '1',
            'menu_akademik__nilai' => '1',
            'menu_akademik__grafik_nilai' => '1',
            'menu_akademik__nilai_akhir' => '1',
            'menu_akademik__kkm' => '1',
            'menu_akademik__pengampu_mapel' => '1',
            'menu_akademik__transkrip' => '1',

            // Website
            'menu_website' => '1',
            'menu_website__berita' => '1',
            'menu_website__agenda' => '1',
            'menu_website__prestasi' => '1',
            'menu_website__galeri' => '1',
            'menu_website__banner' => '1',
            'menu_website__faq' => '1',
            'menu_website__download' => '1',
            'menu_website__pengumuman' => '1',

            // Alumni
            'menu_alumni' => '1',

            // Surat
            'menu_surat' => '1',
            'menu_surat__surat' => '1',
            'menu_surat__template' => '1',

            // Inventaris
            'menu_inventaris' => '1',
            'menu_inventaris__barang' => '1',

            // PPDB
            'menu_ppdb' => '1',
            'menu_ppdb__pendaftaran' => '1',
            'menu_ppdb__gelombang' => '1',

            // Pengaturan
            'menu_pengaturan' => '1',
            'menu_pengaturan__lisensi' => '1',
            'menu_pengaturan__tampilan' => '1',
            'menu_pengaturan__visibilitas_menu' => '1',
            'menu_pengaturan__log_activity' => '1',
            'menu_pengaturan__backup' => '1',
        ];

        foreach ($defaults as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['group' => 'menu_visibility', 'value' => $value],
            );
        }

        $defaultPermissions = [
            'perm_menu_master_data' => 'master-data.read',
            'perm_menu_master_management' => 'master-management.read',
            'perm_menu_akademik' => 'academic.read',
            'perm_menu_website' => 'website.manage',
            'perm_menu_ppdb' => 'ppdb.manage',
            'perm_menu_pengaturan' => 'system.settings',
        ];

        foreach ($defaultPermissions as $key => $value) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['group' => 'menu_visibility', 'value' => $value],
            );
        }

        // Default read-only: all groups OFF
        $readOnlyKeys = [
            'readonly_menu_master_data',
            'readonly_menu_master_management',
            'readonly_menu_akademik',
            'readonly_menu_website',
            'readonly_menu_alumni',
            'readonly_menu_surat',
            'readonly_menu_inventaris',
            'readonly_menu_ppdb',
            'readonly_menu_pengaturan',
        ];

        foreach ($readOnlyKeys as $key) {
            Setting::updateOrCreate(
                ['key' => $key],
                ['group' => 'menu_visibility', 'value' => '0'],
            );
        }
    }
}
