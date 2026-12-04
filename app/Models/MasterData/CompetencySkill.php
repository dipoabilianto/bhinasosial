<?php

declare(strict_types=1);

namespace App\Models\MasterData;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\SoftDeletes;

class CompetencySkill extends Model
{
    use HasFactory, SoftDeletes, Searchable;

    protected $fillable = [
        'department_id', 'kode', 'nama', 'deskripsi',
    ];

    protected array $searchable = [
        'kode', 'nama',
    ];

    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
