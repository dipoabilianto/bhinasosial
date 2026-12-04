<?php

declare(strict_types=1);

namespace App\Repositories\Inventory;

use App\Models\Inventory\InventoryItem;
use App\Repositories\BaseRepository;

class InventoryItemRepository extends BaseRepository
{
    protected function model(): string
    {
        return InventoryItem::class;
    }

    protected function searchableColumns(): array
    {
        return ['nama', 'kategori', 'ruang'];
    }

    protected function query(): \Illuminate\Database\Eloquent\Builder
    {
        return parent::query()->with('mutations.user:id,name');
    }
}
