<?php

declare(strict_types=1);

namespace App\Models\Inventory;

use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class InventoryItem extends Model
{
    use SoftDeletes, Searchable;

    protected $table = 'inventory_items';

    protected $fillable = [
        'nama', 'kategori', 'ruang', 'kondisi', 'jumlah', 'harga', 'keterangan', 'status',
    ];

    protected array $searchable = [
        'nama', 'kategori', 'ruang',
    ];

    protected function casts(): array
    {
        return [
            'harga' => 'decimal:2',
            'jumlah' => 'integer',
        ];
    }

    public function mutations(): HasMany
    {
        return $this->hasMany(StockMutation::class, 'item_id');
    }
}
