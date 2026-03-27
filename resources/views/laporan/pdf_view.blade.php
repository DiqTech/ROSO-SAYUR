<!DOCTYPE html>
<html>
<head>
    <title>Laporan ROSO SAYUR</title>
    <style>
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 5px; text-align: left; }
    </style>
</head>
<body>
    <h2>Laporan Akurasi Prediksi (Fuzzy Tsukamoto)</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Prediksi (Z)</th>
                <th>Aktual Terjual</th>
                <th>MAPE (%)</th>
            </tr>
        </thead>
        <tbody>
            @foreach($evaluasis as $index => $eval)
            <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $eval->produk->nama ?? '-' }}</td>
                <td>{{ round($eval->prediksi, 2) }}</td>
                <td>{{ round($eval->actual, 2) }}</td>
                <td>{{ round($eval->mape, 2) }}%</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>
