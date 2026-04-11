<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Penjualan;
use App\Models\PenjualanDetail;
use App\Models\Produk;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $produks = Produk::all();
        $tanggal = $request->get('tanggal');
        
        $query = Penjualan::with('details.produk')->orderBy('tanggal', 'desc');
        if ($tanggal) {
            $query->whereDate('tanggal', $tanggal);
        }
        $riwayat = $query->paginate(10);
        
        return view('penjualan.index', compact('produks', 'riwayat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'produk_id' => 'required|exists:produks,id',
            'qty'       => 'required|numeric|min:0.1',
            'harga'     => 'nullable|numeric|min:0',
        ]);

        DB::transaction(function () use ($request) {
            $penjualan = Penjualan::firstOrCreate(
                ['tanggal' => Carbon::now()->toDateString()],
                ['total'   => 0]
            );

            $produk     = Produk::findOrFail($request->produk_id);
            $harga      = (float) ($request->harga ?? 0);
            $totalHarga = $harga * $request->qty;

            PenjualanDetail::create([
                'penjualan_id' => $penjualan->id,
                'produk_id'    => $produk->id,
                'qty'          => $request->qty,
                'harga'        => $harga,
            ]);

            $penjualan->increment('total', $totalHarga);
            $produk->decrement('stok', $request->qty);
        });

        return redirect()->route('penjualan.index')->with('success', 'Penjualan berhasil dicatat dan stok diperbarui.');
    }
}
