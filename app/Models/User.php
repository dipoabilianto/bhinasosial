<?php

declare(strict_types=1);

namespace App\Models;

use App\Models\MasterData\Employee;
use App\Models\MasterData\Student;
use App\Models\MasterData\Teacher;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use App\Traits\Searchable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasFactory, HasRoles, Notifiable, Searchable;

    protected $fillable = [
        'name', 'username', 'email', 'password', 'is_active',
    ];

    protected array $searchable = [
        'name', 'username', 'email',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    public function userable(): MorphTo
    {
        return $this->morphTo();
    }

    public function isTeacher(): bool
    {
        return $this->userable_type === Teacher::class;
    }

    public function isStudent(): bool
    {
        return $this->userable_type === Student::class;
    }

    public function isEmployee(): bool
    {
        return $this->userable_type === Employee::class;
    }

    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'userable_id')
            ->where('userable_type', Teacher::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'userable_id')
            ->where('userable_type', Student::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
