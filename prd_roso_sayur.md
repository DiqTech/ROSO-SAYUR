# PRODUCT REQUIREMENT DOCUMENT (PRD)
## ROSO SAYUR
### PREDIKSI ADAPTIF KEBUTUHAN STOK SAYUR BERDASARKAN POLA PERMINTAAN KONSUMEN DAN RIWAYAT PENJUALAN HARIAN MENGGUNAKAN FUZZY TSUKAMOTO

---

# 1. OVERVIEW

## 1.1 Deskripsi Produk
ROSO SAYUR adalah sistem berbasis Web Dashboard dan Telegram Bot yang dirancang untuk membantu UMKM dalam mengelola dan memprediksi sayur secara cerdas menggunakan metode Fuzzy Tsukamoto.

## 1.2 Tujuan
- Mengurangi overstock (barang rusak)
- Menghindari understock (kehilangan penjualan)
- Mengotomatisasi pencatatan penjualan dan permintaan
- Memberikan rekomendasi stok berbasis data

## 1.3 User Roles
| Role | Deskripsi |
|------|----------|
| Owner | Akses penuh |
| Admin | Operasional |
| Bot | Input & notifikasi |

---

# 2. PROBLEM STATEMENT
- Tidak ada sistem prediksi stok
- Pencatatan manual
- Tidak ada integrasi data
- Tidak ada notifikasi real-time

---

# 3. SYSTEM ARCHITECTURE

User (Web / Telegram)
→ Backend (Laravel/PHP)
→ Database (MySQL)
→ Fuzzy Engine
→ Telegram Notification

---

# 4. FITUR SISTEM

## 4.1 Dashboard
- Stok Aman / Kurang / Berlebih
- Prediksi stok besok
- Grafik penjualan & permintaan
- Alert stok

## 4.2 Data Produk
- CRUD produk
- Kategori & satuan
- Stok & stok minimum
- Status otomatis

## 4.3 Penjualan
- Input multi produk
- Total otomatis
- Riwayat transaksi
- Filter tanggal

## 4.4 Input Permintaan (Telegram)
Format:
```
Bayam: 20
Cabai: 10
Tomat: 15
```
Fitur:
- Parsing otomatis
- Validasi input
- Penyimpanan data
- Reminder otomatis

## 4.5 Prediksi Stok
- Perhitungan Fuzzy Tsukamoto
- Output numerik
- Status stok
- Rekomendasi pembelian

## 4.6 Laporan
- Harian & mingguan
- Grafik tren
- Export PDF & Excel

---

# 5. FUZZY TSUKAMOTO

## 5.1 Variabel
- Input: Penjualan, Permintaan
- Output: Prediksi Stok

## 5.2 Rule
Contoh:
- IF Penjualan NAIK AND Permintaan TINGGI THEN BERTAMBAH
- IF Penjualan TURUN AND Permintaan RENDAH THEN BERKURANG

## 5.3 Defuzzifikasi
Z = Σ(αi * zi) / Σαi

---

# 6. BUSINESS FLOW
1. Input penjualan
2. Input permintaan
3. Simpan database
4. Proses fuzzy
5. Simpan hasil
6. Kirim notifikasi

---

# 7. DATABASE

## produk
- id
- nama
- kategori
- satuan
- stok
- stok_minimum

## penjualan
- id
- tanggal
- total

## penjualan_detail
- id
- penjualan_id
- produk_id
- qty

## permintaan
- id
- tanggal
- produk_id
- qty

## prediksi
- id
- tanggal
- produk_id
- hasil_prediksi
- status

## evaluasi
- id
- produk_id
- actual
- prediksi
- error
- mape

---

# 8. EVALUASI AKURASI

MAPE = (1/n) Σ |(Actual - Prediksi)/Actual| × 100%

Interpretasi:
- <10% = Sangat Akurat
- 10–20% = Baik
- >20% = Kurang

---

# 9. UI/UX
- Sidebar navigation
- Dashboard card
- Table data
- Chart (Chart.js)
- Progress bar
- Badge status

---

# 10. TELEGRAM BOT

Command:
- /start
- /input
- /prediksi
- /status

Reminder:
- Input harian
- Notifikasi stok

---

# 11. NON-FUNCTIONAL REQUIREMENTS
- Performance < 3 detik
- Security login
- UI sederhana
- Akses web & bot

---

# 12. TESTING
- Validasi input
- Uji fuzzy
- Uji CRUD
- Uji bot

---

# 13. TECHNOLOGY STACK
- Frontend: HTML, CSS, Bootstrap
- Backend: PHP / Laravel
- Database: MySQL
- Telegram Bot API
- Chart.js

---

# 14. SUCCESS METRIC
- Akurasi tinggi (MAPE rendah)
- Penurunan stok rusak
- Efisiensi stok meningkat

---

# END OF DOCUMENT

