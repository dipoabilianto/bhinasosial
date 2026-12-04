<?php

declare(strict_types=1);

namespace App\Models\Alumni;

use App\Models\MasterData\Student;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Alumni extends Model
{
    use Searchable;

    protected $table = 'alumni';

    protected $fillable = [
        'student_id', 'tahun_lulus', 'status_setelah_lulus',
        'instansi', 'posisi', 'pendidikan_terakhir', 'universitas',
        'telepon', 'email', 'alamat', 'testimoni', 'tracer_at',
    ];

    protected array $searchable = [
        'instansi', 'posisi', 'universitas',
    ];

    protected function casts(): array
    {
        return [
            'tahun_lulus' => 'integer',
            'tracer_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
