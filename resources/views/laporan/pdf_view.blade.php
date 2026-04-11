<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Akurasi Prediksi ROSO SAYUR</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
            border-bottom: 2px solid #006b2c;
            padding-bottom: 10px;
        }
        .header h1 {
            color: #006b2c;
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0 0;
            color: #555;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th {
            background-color: #f7f9fb;
            padding: 10px;
            text-align: left;
            color: #191c1e;
        }
        td {
            padding: 8px 10px;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .footer {
            margin-top: 30px;
            font-size: 10px;
            text-align: center;
            color: #777;
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>ROSO SAYUR</h1>
        <p>Laporan Evaluasi Akurasi Prediksi Stok (Fuzzy Tsukamoto)</p>
        <p>Tanggal Cetak: {{ \Carbon\Carbon::now()->format('d M Y H:i') }}</p>
    </div>

    @php
        $totalApe = 0;
        $count = $evaluasis->count();
    @endphp

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Tanggal</th>
                <th>Produk</th>
                <th class="text-right">Prediksi (Z)</th>
                <th class="text-right">Aktual Terjual</th>
                <th class="text-right">Error |A-P|</th>
                <th class="text-right">% APE</th>
            </tr>
        </thead>
        <tbody>
            @forelse($evaluasis as $i => $ev)
            @php
                $error = abs($ev->actual - $ev->prediksi);
                $ape = $ev->actual > 0 ? ($error / $ev->actual * 100) : 0;
                $totalApe += $ape;
            @endphp
            <tr>
                <td class="text-center">{{ $i + 1 }}</td>
                <td>{{ $ev->created_at->format('d/m/Y') }}</td>
                <td>{{ $ev->produk->nama ?? '-' }}</td>
                <td class="text-right">{{ number_format($ev->prediksi, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($ev->actual, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($error, 0, ',', '.') }}</td>
                <td class="text-right">{{ number_format($ape, 2) }}%</td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Belum ada data evaluasi.</td>
            </tr>
            @endforelse
        </tbody>
        @if($count > 0)
        <tfoot>
            <tr>
                <th colspan="6" class="text-right">Rata-rata Akurasi Sistem (MAPE)</th>
                <th class="text-right">{{ number_format($totalApe / $count, 2) }}%</th>
            </tr>
        </tfoot>
        @endif
    </table>

    <div class="footer">
        <p>Dokumen ini dihasilkan secara otomatis oleh Sistem Digital Greenhouse ROSO SAYUR.</p>
    </div>

</body>
</html>
