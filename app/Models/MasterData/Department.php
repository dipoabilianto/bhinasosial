<?php

declare(strict_types=1);

namespace App\Models\MasterData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'kode', 'nama', 'deskripsi',
    ];

    protected array $searchable = [
        'kode', 'nama',
    ];

    public function competencySkills(): HasMany
    {
        return $this->hasMany(CompetencySkill::class);
    }

    public function subjects(): HasMany
    {
        return $this->hasMany(Subject::class);
    }
}
