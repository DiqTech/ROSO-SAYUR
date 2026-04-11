# RANCANGAN DOKUMEN SKRIPSI (PRD)
**Judul:** Sistem Informasi Manajemen Inventaris dengan Prediksi Stok Menggunakan Algoritma Fuzzy Tsukamoto dan Integrasi Bot Telegram pada Roso Sayur

---

## BAB I: PENDAHULUAN
### 1.1 Latar Belakang
Permasalahan utama yang sering dihadapi oleh pelaku UMKM di bidang agribisnis dan ritel sayur-mayur (seperti Roso Sayur) adalah manajemen stok yang sulit diprediksi. Sayuran merupakan produk dengan masa simpan *(shelf-life)* yang sangat pendek. Kekurangan stok akan menyebabkan hilangnya potensi pendapatan *(loss of sales)*, sedangkan kelebihan stok akan mengakibatkan kerugian finansial akibat barang layu/busuk. Oleh karena itu, diperlukan sebuah sistem prediksi yang dapat merekomendasikan jumlah stok esok hari secara logis dan otomatis berdasarkan tren penjualan dan pesanan hari ini.

### 1.2 Rumusan Masalah
1. Bagaimana merancang dan membangun sistem informasi inventaris yang mempermudah pemilik Roso Sayur mengelola produk harian?
2. Bagaimana menerapkan algoritma logika Fuzzy Tsukamoto untuk memprediksi rekomendasi jumlah stok keesokan harinya?
3. Bagaimana mengintegrasikan sistem pusat dengan Bot Telegram agar pemilik dapat memberikan *input* pesanan secara seketika (*real-time*)?

### 1.3 Tujuan Penelitian
Membangun web-dashboard manajemen data produk terpusat yang dilengkapi asisten kalkulasi prediksi stok berbasis kecerdasan buatan (Logika Fuzzy Tsukamoto) yang terhubung langsung dengan kemudahan akses gawai melalui input Telegram.

---

## BAB II: LANDASAN TEORI
### 2.1 Logika Fuzzy Tsukamoto
Algoritma Tsukamoto merupakan salah satu penalaran Fuzzy yang menggunakan aturan baku bentuk IF-THEN. Setiap konsekuen pada aturan berbentuk himpunan fuzzy linear, di mana hasil inferensi berupa himpunan nilai tegas gabungan (Defuzzifikasi rata-rata terpusat / *Weighted Average*).

### 2.2 Arsitektur Webhook Telegram
Telegram Webhook digunakan untuk mengubah pola "tarik data" (*long-polling*) menjadi pola "dorong data" (*push*). Saat pesan dikirim oleh Admin/Pemilik ke bot, server Telegram akan langsung "mengetuk pintu" Webhook URL dari peladen (server) aplikasi ROSO SAYUR untuk mengirim format JSON pesanan secara instan.

### 2.3 Evaluasi Sistem (MAPE)
*Mean Absolute Percentage Error* (MAPE) dipilih sebagai instrumen pengujian tingkat akurasi sistem matematis ini, yang akan membandingkan hasil rekomendasi Stok *(Prediksi)* dengan jumlah barang yang benar-benar terjual pada esok harinya *(Aktual)*.

---

## BAB III: ANALISIS KEBUTUHAN DAN PERANCANGAN (PRD)

### 3.1 Spesifikasi Kebutuhan Fungsional (Functional Requirements)
- **FR_01 (Manajemen Produk):** Sistem dapat melakukan CRUD profil Sayuran, Buah, dan Sembako, lengkap dengan parameter parameter Stok Minimum untuk setiap SKU.
- **FR_02 (Telegram Integration):** Sistem hanya menerima instruksi dari 1 ID Chat (Tunggal). Terdapat fitur `/start`, `/input` pesanan dengan format `Nama Barang: Qty`, dan laporan `/prediksi`.
- **FR_03 (Auto-Fuzzy Tsukamoto):** Sistem harus dapat menghitung Nilai Z (Stok Besok) secara seketika setiap kali pesanan/penjualan masuk.
- **FR_04 (Evaluasi Akurasi):** Sistem harus dapat menghasilkan laporan validasi algoritma berdasarkan tingkat Error MAPE untuk dilampirkan atau diunduh sebagai PDF/Excel.

### 3.2 Variabel Fuzzy Dinamis
Berbeda dengan Fuzzy tradisional yang batasannya absolut/dikunci, sistem Roso Sayur menggunakan **Dinamis Auto-Adaptif** (mendeteksi skala otomatis).
*   **Variabel Input 1: Penjualan** (Turun, Stabil, Naik)
    * Minimal: `0`, Mid: `MaxPenjualan / 2`, Max: `MaxPenjualan`
*   **Variabel Input 2: Permintaan Telegram** (Rendah, Sedang, Tinggi)
    * Minimal: `0`, Mid: `MaxPermintaan / 2`, Max: `MaxPermintaan`
*   **Variabel Output: Rekomendasi Stok / Z** (Berkurang, Tetap, Bertambah)
    * Rentang Target: `Stok_Min` sampai `Stok_Max (3x Stok_Min)`

### 3.3 Rule Base (9 Aturan Inferensi)
Kaidah keputusan dibentuk dengan struktur:
1. `IF Penjualan NAIK AND Perm. TINGGI THEN Stok BERTAMBAH`
2. `IF Penjualan NAIK AND Perm. SEDANG THEN Stok TETAP`
3. `IF Penjualan NAIK AND Perm. RENDAH THEN Stok TETAP`
4. `IF Penjualan STABIL AND Perm. TINGGI THEN Stok TETAP`
5. `IF Penjualan STABIL AND Perm. SEDANG THEN Stok TETAP`
6. `IF Penjualan STABIL AND Perm. RENDAH THEN Stok BERKURANG`
7. `IF Penjualan TURUN AND Perm. TINGGI THEN Stok TETAP`
8. `IF Penjualan TURUN AND Perm. SEDANG THEN Stok BERKURANG`
9. `IF Penjualan TURUN AND Perm. RENDAH THEN Stok BERKURANG`

### 3.4 Desain Entity Relationship Diagram (ERD)
1. Tabel `produks` berhubungan *One-to-Many* dengan tabel `prediksis`.
2. Tabel `produks` berhubungan *One-to-Many* dengan tabel `evaluasis` (penyimpan riwayat error absolut).
3. Tabel `penjualans` dan `penjualan_details` memegang arsitektur *Header-Detail* untuk setruk belanja harian.
4. Tabel `permintaans` merekam riwayat chat harian dari webhook.

---

## BAB IV: HASIL IMPLEMENTASI DAN PEMBAHASAN

### 4.1 Konstruksi Modul Prediksi (Dashboard Web)
Dashboard web dibangun menggunakan kerangka kerja PHP modern dengan tema khusus *Material Design* & *Glassmorphism*. Data Prediksi Stok memiliki pemisahan kategori wawasan:
- **Badge Aman (Hijau):** Saat nilai `Z` (rekomendasi) selaras di batas aman tanpa penumpukan ekstrem.
- **Badge Kurang (Merah):** Jika stok saat ini sudah lebih rendah dari minimum ideal.
- **Badge Berlebih (Biru):** Saat inventaris > 150% dari angka rekomendasi perhitungan Tsukamoto. 

### 4.2 Pelaksanaan Algoritma (Proof of Testing)
Pada saat dijalankan secara simulatif (kondisi 800+ baris data), nilai Prediksi Tsukamoto mampu menekan keacakan sistem dan menghasilkan angka Target Stok yang selalu selaras dengan pergerakan permintaan. *Output* MAPE (Sistem Laporan Evaluasi) memberikan hasil uji kuantitatif bahwa prediksi berfungsi sesuai parameter kodingan Tsukamoto dinamis yang diimplementasikan.

### 4.3 Fungsionalitas Ekstra (Export)
Untuk pelaporan ke dosen pembimbing, diimplementasikan perpustakaan `DomPDF` untuk dokumen siap-cetak, dan `Maatwebsite/Excel` *(PHPSpreadsheet)* untuk kebutuhan konversi *raw data* bagi para penelaah (penguji sidang) yang ingin mengecek manual kalkulasinya.

---

## BAB V: KESIMPULAN
Penelitian dan pengembangan sistem ini membuktikan bahwa:
Algoritma Fuzzy Tsukamoto dapat dikolaborasikan dan diotomatisasi secara luar biasa menggunakan API bot Telegram *(Webhooks)* dan fitur web kontemporer. Kombinasi ini sangat revolusioner untuk pedagang eceran *sayur-mayur* harian karena mereka dapat fokus berada di sentra pasar untuk bertransaksi dan hanya perlu mengetik `/input` di WhatsApp/Telegram mereka, lalu membiarkan mesin kecerdasan di pusat Server mengkalkulasikan saran kulakan sayur keesokan harinya.
