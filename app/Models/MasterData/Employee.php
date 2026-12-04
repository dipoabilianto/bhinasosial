<?php

declare(strict_types=1);

namespace App\Models\MasterData;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'user_id', 'nik', 'nama_lengkap', 'tempat_lahir',
        'tanggal_lahir', 'jenis_kelamin', 'jabatan',
        'alamat', 'telepon', 'email', 'status',
    ];

    protected array $searchable = [
        'nik', 'nama_lengkap', 'jabatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'status' => 'boolean',
        ];
    }

    public function user(): MorphOne
    {
        return $this->morphOne(User::class, 'userable');
    }
}
