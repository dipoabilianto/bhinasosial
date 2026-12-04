<?php

declare(strict_types=1);

namespace App\Models\Academic;

use App\Models\MasterData\Student;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Transcript extends Model
{
    use SoftDeletes, Searchable;

    protected $fillable = [
        'student_id', 'nomor_transkrip', 'file_pdf',
    ];

    protected array $searchable = [
        'nomor_transkrip',
    ];

    protected array $filterable = [
        'student_id',
    ];

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }
}
