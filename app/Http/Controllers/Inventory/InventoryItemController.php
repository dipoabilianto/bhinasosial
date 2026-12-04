<?php

declare(strict_types=1);

namespace App\Http\Controllers\Inventory;

use App\Http\Controllers\Controller;
use App\Http\Requests\IndexRequest;
use App\Models\Inventory\InventoryItem;
use App\Models\Inventory\StockMutation;
use App\Repositories\Inventory\InventoryItemRepository;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;

class InventoryItemController extends Controller
{
    public function __construct(
        private InventoryItemRepository $repository
    ) {}

    public function index(IndexRequest $request)
    {
        $items = $this->repository->getAll($request->validated());
        return Inertia::render('Inventory/Index', [
            'items' => $items,
        ]);
    }

    public function create()
    {
        return Inertia::render('Inventory/Form', [
            'item' => new InventoryItem,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => 'required|string|max:200',
            'kategori' => 'nullable|string|max:100',
            'ruang' => 'nullable|string|max:100',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'jumlah' => 'required|integer|min:0',
            'harga' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $item = InventoryItem::create($data);

        if ($data['jumlah'] > 0) {
            StockMutation::create([
                'item_id' => $item->id,
                'tipe' => 'masuk',
                'jumlah' => $data['jumlah'],
                'keterangan' => 'Stok awal',
                'user_id' => auth()->id(),
            ]);
        }

        return redirect()->to('/inventory/items')->with('success', 'Barang berhasil ditambahkan.');
    }

    public function edit(InventoryItem $item)
    {
        $item->load('mutations.user');
        return Inertia::render('Inventory/Form', [
            'item' => $item,
        ]);
    }

    public function update(Request $request, InventoryItem $item): RedirectResponse
    {
        $data = $request->validate([
            'nama' => 'required|string|max:200',
            'kategori' => 'nullable|string|max:100',
            'ruang' => 'nullable|string|max:100',
            'kondisi' => 'required|in:baik,rusak_ringan,rusak_berat',
            'jumlah' => 'required|integer|min:0',
            'harga' => 'nullable|numeric|min:0',
            'keterangan' => 'nullable|string',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        $item->update($data);

        return redirect()->to('/inventory/items')->with('success', 'Barang berhasil diperbarui.');
    }

    public function destroy(InventoryItem $item): RedirectResponse
    {
        $item->mutations()->delete();
        $item->delete();
        return redirect()->back()->with('success', 'Barang berhasil dihapus.');
    }

    public function mutation(Request $request, InventoryItem $item): RedirectResponse
    {
        $data = $request->validate([
            'tipe' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        if ($data['tipe'] === 'keluar' && $data['jumlah'] > $item->jumlah) {
            return redirect()->back()->withErrors(['jumlah' => 'Jumlah melebihi stok tersedia.']);
        }

        $item->decrement('jumlah', $data['tipe'] === 'keluar' ? $data['jumlah'] : -$data['jumlah']);

        StockMutation::create([
            'item_id' => $item->id,
            'tipe' => $data['tipe'],
            'jumlah' => $data['jumlah'],
            'keterangan' => $data['keterangan'],
            'user_id' => auth()->id(),
        ]);

        return redirect()->back()->with('success', 'Mutasi stok berhasil dicatat.');
    }
}
