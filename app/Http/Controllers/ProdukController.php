<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Produk;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->get('kategori');
        $status = $request->get('status');

        $query = Produk::query();
        
        if ($kategori && $kategori !== 'Semua Kategori') {
            $query->where('kategori', $kategori);
        }

        $produks = $query->paginate(10);
        $totalSku = Produk::count();
        $totalAman = Produk::whereRaw('stok > stok_minimum')->count();
        $totalKurang = Produk::whereRaw('stok <= stok_minimum')->count();

        return view('produk.index', compact('produks', 'totalSku', 'totalAman', 'totalKurang'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'kategori' => 'required|string',
            'satuan' => 'required|string',
            'stok' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
        ]);

        Produk::create($request->all());
        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan');
    }

    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'stok' => 'required|numeric|min:0',
            'stok_minimum' => 'required|numeric|min:0',
        ]);

        $produk->update($request->only(['stok', 'stok_minimum', 'nama', 'kategori', 'satuan']));
        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui');
    }

    public function destroy(Produk $produk)
    {
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
    }
}
