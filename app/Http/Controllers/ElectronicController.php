<?php
namespace App\Http\Controllers;

use App\Models\Electronic;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class ElectronicController extends Controller implements HasMiddleware // ← tambah ini
{
    public static function middleware(): array
    {
        return [
        new Middleware('permission:create electronics', only: ['create', 'store']),
        new Middleware('permission:edit electronics', only: ['edit', 'update']),
        new Middleware('permission:delete electronics', only: ['destroy']),
        ];
    }

    public function index()
    {
        $electronics = Electronic::latest()->get();
        return view('electronics.index', compact('electronics'));
    }

    public function create()
    {
        return view('electronics.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'brand'       => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
        ]);

        Electronic::create($validated);
        return redirect()->route('electronics.index')->with('status', 'Barang berhasil ditambahkan!');
    }

    public function edit(Electronic $electronic)
    {
        return view('electronics.edit', compact('electronic'));
    }

    public function update(Request $request, Electronic $electronic)
    {
        $validated = $request->validate([
            'nama_barang' => 'required|string|max:255',
            'brand'       => 'required|string|max:255',
            'stok'        => 'required|integer|min:0',
            'harga'       => 'required|numeric|min:0',
        ]);

        $electronic->update($validated);
        return redirect()->route('electronics.index')->with('status', 'Barang berhasil diperbarui!');
    }

    public function destroy(Electronic $electronic)
    {
        $electronic->delete();
        return redirect()->route('electronics.index')->with('status', 'Barang berhasil dihapus!');
    }
}