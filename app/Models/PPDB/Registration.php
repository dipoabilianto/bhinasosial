<?php

declare(strict_types=1);

namespace App\Models\PPDB;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Registration extends Model
{
    use SoftDeletes, Searchable;

    protected $fillable = [
        'wave_id', 'nomor_pendaftaran', 'nomor_ujian',
        'nama_lengkap', 'panggilan', 'tempat_lahir', 'tanggal_lahir',
        'jenis_kelamin', 'agama', 'nik', 'nisn', 'anak_ke', 'jumlah_saudara',
        'alamat', 'rt_rw', 'kelurahan', 'kecamatan', 'kota', 'provinsi', 'kode_pos',
        'telepon', 'email', 'foto',
        'asal_sekolah', 'tahun_lulus', 'jalur_pendaftaran',
        'nama_ayah', 'nama_ibu', 'nama_wali', 'telepon_ortu',
        'pekerjaan_ayah', 'pekerjaan_ibu', 'penghasilan_ortu',
        'dokumen',
        'nilai_tes', 'nilai_wawancara', 'nilai_rata_rata_ijazah',
        'total_nilai', 'peringkat',
        'status', 'catatan', 'diterima_at', 'daftar_ulang_at',
    ];

    protected array $searchable = [
        'nama_lengkap', 'nomor_pendaftaran', 'nomor_ujian',
        'nik', 'nisn', 'asal_sekolah',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tahun_lulus' => 'integer',
            'dokumen' => 'array',
            'nilai_tes' => 'decimal:2',
            'nilai_wawancara' => 'decimal:2',
            'nilai_rata_rata_ijazah' => 'decimal:2',
            'total_nilai' => 'decimal:2',
            'diterima_at' => 'datetime',
            'daftar_ulang_at' => 'datetime',
        ];
    }

    public function wave(): BelongsTo
    {
        return $this->belongsTo(RegistrationWave::class, 'wave_id');
    }
}
