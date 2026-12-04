<?php

declare(strict_types=1);

namespace App\Models\MasterData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Traits\Searchable;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SchoolProfile extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia, Searchable;

    protected $fillable = [
        'nama_sekolah', 'npsn', 'nss', 'akreditasi', 'alamat',
        'kelurahan', 'kecamatan', 'kota', 'provinsi', 'kode_pos',
        'email', 'website', 'telepon', 'kepala_sekolah', 'yayasan',
        'visi', 'misi', 'sejarah', 'google_maps', 'sosial_media',
        'logo', 'favicon', 'status', 'transcript_config',
    ];

    protected array $searchable = [
        'nama_sekolah', 'npsn', 'nss',
    ];

    protected function casts(): array
    {
        return [
            'sosial_media' => 'array',
            'transcript_config' => 'array',
            'status' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('status', true);
    }
}
