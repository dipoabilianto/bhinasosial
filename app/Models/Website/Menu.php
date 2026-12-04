<?php

declare(strict_types=1);

namespace App\Models\Website;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Menu extends Model
{
    use Searchable;

    protected $fillable = [
        'nama', 'slug', 'icon', 'url', 'route', 'parent_id',
        'urutan', 'target', 'visibility', 'status',
    ];

    protected array $searchable = ['nama', 'slug'];

    public function children(): HasMany
    {
        return $this->hasMany(Menu::class, 'parent_id')->orderBy('urutan');
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')->orderBy('urutan');
    }

    public function scopeVisible($query, string $visibility = 'public')
    {
        return $query->where('visibility', $visibility);
    }
}
