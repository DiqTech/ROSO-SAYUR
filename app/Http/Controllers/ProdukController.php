<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Produk;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $kategori = $request->get('kategori');
        $status   = $request->get('status');

        $query = Produk::query();

        if ($kategori && $kategori !== 'Semua Kategori') {
            $query->where('kategori', $kategori);
        }

        if ($status === 'aman') {
            $query->whereRaw('stok >= stok_minimum AND stok <= (stok_minimum * 3)');
        } elseif ($status === 'kurang') {
            $query->whereRaw('stok < stok_minimum');
        } elseif ($status === 'berlebih') {
            $query->whereRaw('stok > (stok_minimum * 3)');
        }

        $produks    = $query->paginate(10)->appends($request->query());
        $totalSku   = Produk::count();
        $totalAman  = Produk::whereRaw('stok >= stok_minimum AND stok <= (stok_minimum * 3)')->count();
        $totalKurang = Produk::whereRaw('stok < stok_minimum')->count();
        $kategoriList = Produk::select('kategori')->distinct()->pluck('kategori');

        return view('produk.index', compact('produks', 'totalSku', 'totalAman', 'totalKurang', 'kategoriList', 'status', 'kategori'));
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
        try {
            $produk->delete();
            return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus');
        } catch (\Illuminate\Database\QueryException $e) {
            // Memeriksa apakah kesalahan disebabkan oleh pelanggaran kunci ikatan (foreign key constraint)
            if ($e->getCode() == 23000) {
                return redirect()->route('produk.index')->with('error', 'Produk gagal dihapus karena masih terdapat riwayat Penjualan atau Permintaan yang berhubungan dengan produk ini.');
            }
            return redirect()->route('produk.index')->with('error', 'Terjadi kesalahan saat menghapus produk.');
        }
    }
}
