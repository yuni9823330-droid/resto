<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreMenuRequest;
use App\Http\Requests\UpdateMenuRequest;
use App\Models\Menu;
use Yajra\DataTables\Facades\DataTables;

class MenuController extends Controller
{
    public function index()
    {
        if (request()->ajax()) {
            $menus = Menu::query()->select(['id', 'name', 'price', 'stock', 'status', 'created_at']);

            return DataTables::of($menus)
                ->addIndexColumn()
                ->addColumn('price_formatted', fn ($row) => 'Rp '.number_format($row->price, 0, ',', '.'))
                ->addColumn('status_badge', function ($row) {
                    $map = [
                        Menu::STATUS_ACTIVE => '<span class="badge bg-success">Aktif</span>',
                        Menu::STATUS_OUT_OF_STOCK => '<span class="badge bg-warning text-dark">Habis</span>',
                        Menu::STATUS_INACTIVE => '<span class="badge bg-secondary">Nonaktif</span>',
                    ];

                    return $map[$row->status] ?? $row->status;
                })
                ->addColumn('actions', function ($row) {
                    return '
                        <a href="'.route('admin.menus.edit', $row->id).'" class="btn btn-sm btn-primary">
                            <i class="bi bi-pencil"></i> Edit
                        </a>
                        <form action="'.route('admin.menus.destroy', $row->id).'" method="POST" class="d-inline">
                            '.csrf_field().method_field('DELETE').'
                            <button type="button" class="btn btn-sm btn-danger delete-btn" data-name="'.$row->name.'">
                                <i class="bi bi-trash"></i> Hapus
                            </button>
                        </form>
                    ';
                })
                ->rawColumns(['status_badge', 'actions'])
                ->make(true);
        }

        return view('admin.menus.index');
    }

    public function create()
    {
        return view('admin.menus.create');
    }

    public function store(StoreMenuRequest $request)
    {
        Menu::create($request->validated());

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil ditambahkan.');
    }

    public function edit(Menu $menu)
    {
        return view('admin.menus.edit', compact('menu'));
    }

    public function update(UpdateMenuRequest $request, Menu $menu)
    {
        $menu->update($request->validated());

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil diperbarui.');
    }

    public function destroy(Menu $menu)
    {
        // Cek apakah menu pernah digunakan di pesanan aktif
        $hasActiveOrder = $menu->orderDetails()
            ->whereHas('order', fn ($q) => $q->whereNotIn('status', ['completed', 'cancelled']))
            ->exists();

        if ($hasActiveOrder) {
            return redirect()->route('admin.menus.index')
                ->with('error', 'Menu tidak bisa dihapus karena sedang digunakan dalam pesanan aktif.');
        }

        $menu->delete();

        return redirect()->route('admin.menus.index')
            ->with('success', 'Menu berhasil dihapus.');
    }
}
