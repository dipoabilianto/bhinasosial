<?php

declare(strict_types=1);

namespace App\Models\MasterData;

use App\Models\Academic\Attendance;
use App\Models\Academic\ClassAssignment;
use App\Models\Academic\Score;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'user_id', 'parent_id', 'nis', 'nisn', 'nik',
        'nama_lengkap', 'panggilan', 'tempat_lahir', 'tanggal_lahir',
        'jenis_kelamin', 'agama', 'anak_ke', 'jumlah_saudara',
        'alamat', 'telepon', 'email', 'foto', 'status',
        'tanggal_masuk', 'tanggal_keluar',
    ];

    protected array $searchable = [
        'nis', 'nisn', 'nama_lengkap',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'tanggal_masuk' => 'date',
            'tanggal_keluar' => 'date',
        ];
    }

    public function user(): MorphOne
    {
        return $this->morphOne(User::class, 'userable');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(ParentModel::class, 'parent_id');
    }

    public function classAssignments(): HasMany
    {
        return $this->hasMany(ClassAssignment::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function scores(): HasMany
    {
        return $this->hasMany(Score::class);
    }
}
