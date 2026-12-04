<?php

declare(strict_types=1);

namespace App\Models\Website;

use App\Models\User;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Post extends Model
{
    use SoftDeletes, Searchable;

    protected $fillable = [
        'judul', 'slug', 'konten', 'kategori',
        'cover_img', 'status', 'publish_at', 'author_id',
        'meta_title', 'meta_description',
    ];

    protected array $searchable = [
        'judul', 'konten',
    ];

    protected array $filterable = [
        'status', 'kategori',
    ];

    protected function casts(): array
    {
        return [
            'publish_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Post $post) {
            if (empty($post->slug)) {
                $post->slug = Str::slug($post->judul);
            }
            if (empty($post->author_id)) {
                $post->author_id = auth()->id();
            }
        });
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->where('publish_at', '<=', now());
    }
}
