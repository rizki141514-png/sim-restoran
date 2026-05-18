<?php

namespace App\Http\Controllers;

use App\Models\Table;
use App\Http\Requests\StoreTableRequest;
use App\Http\Requests\UpdateTableRequest;
use Illuminate\Http\Request;

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::orderBy('table_number')->get();

        $summary = [
            'total'     => $tables->count(),
            'available' => $tables->where('status', 'available')->count(),
            'occupied'  => $tables->where('status', 'occupied')->count(),
            'reserved'  => $tables->where('status', 'reserved')->count(),
        ];

        return view('tables.index', compact('tables', 'summary'));
    }

    public function create()
    {
        return view('tables.create');
    }

    public function store(StoreTableRequest $request)
    {
        Table::create($request->validated());
        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil ditambahkan.');
    }

    public function edit(Table $table)
    {
        return view('tables.edit', compact('table'));
    }

    public function update(UpdateTableRequest $request, Table $table)
    {
        $table->update($request->validated());
        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil diperbarui.');
    }

    public function destroy(Table $table)
    {
        // Cek apakah masih ada order aktif
        $activeOrders = $table->orders()->whereNotIn('status', ['paid', 'cancelled'])->count();

        if ($activeOrders > 0) {
            return redirect()->route('admin.tables.index')
                ->with('error', "Tidak dapat menghapus meja \"{$table->table_number}\" karena masih memiliki {$activeOrders} pesanan aktif.");
        }

        $table->delete();
        return redirect()->route('admin.tables.index')->with('success', 'Meja berhasil dihapus.');
    }

    /**
     * AJAX: Update status meja secara cepat.
     */
    public function updateStatus(Request $request, Table $table)
    {
        $request->validate([
            'status' => 'required|in:available,occupied,reserved',
        ]);

        $table->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'status'  => $table->status,
            'message' => 'Status meja ' . $table->table_number . ' diubah ke ' . $table->status . '.',
        ]);
    }
}
