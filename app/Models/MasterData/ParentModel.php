<?php

declare(strict_types=1);

namespace App\Models\MasterData;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\SoftDeletes;

class ParentModel extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $table = 'parents';

    protected $fillable = [
        'user_id', 'nik_ayah', 'nama_ayah', 'pekerjaan_ayah',
        'nik_ibu', 'nama_ibu', 'pekerjaan_ibu',
        'alamat', 'telepon', 'email',
    ];

    protected array $searchable = [
        'nama_ayah', 'nama_ibu', 'nik_ayah', 'nik_ibu',
    ];

    public function user(): MorphOne
    {
        return $this->morphOne(User::class, 'userable');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'parent_id');
    }
}
