<?php

declare(strict_types=1);

namespace App\Models\Academic;

use App\Models\MasterData\GradeLevel;
use App\Models\MasterData\Subject;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Kkm extends Model
{
    use SoftDeletes, Searchable;

    protected $table = 'kkm';

    protected $fillable = [
        'subject_id', 'grade_level_id', 'nilai',
    ];

    protected array $filterable = [
        'subject_id', 'grade_level_id',
    ];

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function gradeLevel(): BelongsTo
    {
        return $this->belongsTo(GradeLevel::class);
    }
}
