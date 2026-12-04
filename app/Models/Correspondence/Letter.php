<?php

declare(strict_types=1);

namespace App\Models\Correspondence;

use App\Models\User;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Letter extends Model
{
    use SoftDeletes, Searchable;

    protected $fillable = [
        'nomor_surat', 'template_id', 'tujuan', 'perihal', 'konten',
        'lampiran', 'status', 'jenis', 'pengirim_id',
        'tanggal_surat', 'tanggal_kirim',
    ];

    protected array $searchable = [
        'nomor_surat', 'perihal', 'tujuan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_surat' => 'datetime',
            'tanggal_kirim' => 'datetime',
        ];
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(LetterTemplate::class, 'template_id');
    }

    public function pengirim(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengirim_id');
    }
}
