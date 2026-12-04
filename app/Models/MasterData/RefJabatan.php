<?php

declare(strict_types=1);

namespace App\Models\MasterData;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;

class RefJabatan extends Model
{
    use Searchable;

    protected $table = 'ref_jabatan';

    protected $fillable = [
        'kode', 'nama', 'level', 'deskripsi', 'urutan', 'status', 'kategori',
    ];

    protected array $searchable = ['kode', 'nama'];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function scopeActive($query)
    {
        return $query->where('status', true)->orderBy('urutan');
    }
}
