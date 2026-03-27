<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\Permintaan;
use App\Models\Produk;
use Illuminate\Support\Carbon;

class PermintaanController extends Controller
{
    public function index(Request $request)
    {
        $produks = Produk::all();
        $riwayat = Permintaan::with('produk')->orderBy('tanggal', 'desc')->paginate(10);
        return view('permintaan.index', compact('produks', 'riwayat'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'tanggal' => 'required|date',
            'produk_id' => 'required|exists:produks,id',
            'qty' => 'required|numeric|min:0.1',
        ]);

        Permintaan::create($request->all());

        return redirect()->route('permintaan.index')->with('success', 'Permintaan berhasil dicatat');
    }
}
