import docx
from docx.shared import Pt, Inches
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.style import WD_STYLE_TYPE

def add_centered_para(doc, text, bold=True, size=12, space_after=0, space_before=0):
    p = doc.add_paragraph()
    p.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.CENTER
    if space_after:
        p.paragraph_format.space_after = Pt(space_after)
    if space_before:
        p.paragraph_format.space_before = Pt(space_before)
    run = p.add_run(text)
    run.bold = bold
    run.font.name = 'Times New Roman'
    run.font.size = Pt(size)
    return p

def add_justify_para(doc, text, bold=False, size=12, indent=True, linespacing=1.5):
    p = doc.add_paragraph()
    p.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
    if indent:
        p.paragraph_format.first_line_indent = Inches(0.4)
    p.paragraph_format.line_spacing = linespacing
    run = p.add_run(text)
    run.bold = bold
    run.font.name = 'Times New Roman'
    run.font.size = Pt(size)
    return p

def add_toc_line(doc, title, page_num, space_after=0):
    p = doc.add_paragraph()
    p.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.LEFT
    p.paragraph_format.space_after = Pt(space_after)
    # Simulate dot leader and page num (crude but visually works for a template)
    leader = '.' * (80 - len(title))
    run = p.add_run(f"{title} {leader} {page_num}")
    run.font.name = 'Times New Roman'
    run.font.size = Pt(12)

def generate_frontmatter():
    doc = docx.Document()
    
    # 1. Halaman Sampul Depan
    for _ in range(2): doc.add_paragraph()
    add_centered_para(doc, "PREDIKSI ADAPTIF KEBUTUHAN STOK SAYUR\nBERDASARKAN POLA PERMINTAAN KONSUMEN DAN\nRIWAYAT PENJUALAN HARIAN MENGGUNAKAN\nFUZZY TSUKAMOTO", size=14, bold=True, space_after=36)
    add_centered_para(doc, "Skripsi", size=14, bold=True, space_after=72)
    add_centered_para(doc, "[ LOGO UNIVERSITAS PAMULANG ]", size=12, bold=False, space_after=72)
    add_centered_para(doc, "Oleh:", size=12, bold=True, space_after=12)
    add_centered_para(doc, "Miftah\n[NIM ANDA]", size=12, bold=True, space_after=72)
    add_centered_para(doc, "PROGRAM STUDI TEKNIK INFORMATIKA\nFAKULTAS TEKNIK\nUNIVERSITAS PAMULANG\nTANGERANG SELATAN\n2026", size=14, bold=True)
    doc.add_page_break()

    # 2. Halaman Sampul Dalam
    for _ in range(2): doc.add_paragraph()
    add_centered_para(doc, "PREDIKSI ADAPTIF KEBUTUHAN STOK SAYUR\nBERDASARKAN POLA PERMINTAAN KONSUMEN DAN\nRIWAYAT PENJUALAN HARIAN MENGGUNAKAN\nFUZZY TSUKAMOTO", size=14, bold=True, space_after=36)
    add_centered_para(doc, "Skripsi", size=14, bold=True, space_after=12)
    add_centered_para(doc, "Diajukan Untuk Melengkapi Salah Satu Syarat\nMemperoleh Gelar Sarjana", size=12, bold=False, space_after=48)
    add_centered_para(doc, "[ LOGO UNIVERSITAS PAMULANG ]", size=12, bold=False, space_after=48)
    add_centered_para(doc, "Oleh:", size=12, bold=True, space_after=12)
    add_centered_para(doc, "Miftah\n[NIM ANDA]", size=12, bold=True, space_after=48)
    add_centered_para(doc, "PROGRAM STUDI TEKNIK INFORMATIKA\nFAKULTAS TEKNIK\nUNIVERSITAS PAMULANG\nTANGERANG SELATAN\n2026", size=14, bold=True)
    doc.add_page_break()

    # 3. Lembar Persetujuan
    for _ in range(2): doc.add_paragraph()
    add_centered_para(doc, "LEMBAR PERSETUJUAN", size=14, bold=True, space_after=24)
    add_justify_para(doc, "Skripsi dengan judul PREDIKSI ADAPTIF KEBUTUHAN STOK SAYUR BERDASARKAN POLA PERMINTAAN KONSUMEN DAN RIWAYAT PENJUALAN HARIAN MENGGUNAKAN FUZZY TSUKAMOTO, telah disetujui dan dinyatakan memenuhi syarat untuk dipertahankan di hadapan Sidang Penguji Skripsi Program Studi Teknik Informatika, Fakultas Teknik, Universitas Pamulang.", indent=False)
    doc.add_paragraph("\n\n\n")
    add_centered_para(doc, "Tangerang Selatan, [Tanggal Pengesahan]\nMenyetujui,\n\n\n\n\n\n( [Nama Dosen Pembimbing] )\nNIDN. [.......]", size=12, bold=False)
    doc.add_page_break()

    # 4. Lembar Pengesahan
    for _ in range(2): doc.add_paragraph()
    add_centered_para(doc, "LEMBAR PENGESAHAN", size=14, bold=True, space_after=24)
    add_justify_para(doc, "Skripsi berjudul PREDIKSI ADAPTIF KEBUTUHAN STOK SAYUR BERDASARKAN POLA PERMINTAAN KONSUMEN DAN RIWAYAT PENJUALAN HARIAN MENGGUNAKAN FUZZY TSUKAMOTO telah dipertahankan di hadapan Sidang Panitia Ujian Skripsi Universitas Pamulang pada tanggal [.......] dan telah dinyatakan memenuhi syarat untuk diterima.", indent=False)
    doc.add_paragraph("\n\n")
    add_centered_para(doc, "Panitia Ujian Skripsi\n\n\n", size=12, bold=True)
    add_justify_para(doc, "Pembimbing I\t\t\t\t\t\tPenguji I\n\n\n\n( Nama Pembimbing I )\t\t\t\t( Nama Penguji I )\nNIDN: \t\t\t\t\t\tNIDN: ", indent=False)
    add_justify_para(doc, "Pembimbing II\t\t\t\t\t\tPenguji II\n\n\n\n( Nama Pembimbing II )\t\t\t\t( Nama Penguji II )\nNIDN: \t\t\t\t\t\tNIDN: ", indent=False)
    doc.add_paragraph("\n\n")
    add_centered_para(doc, "Mengetahui,\nKetua Program Studi Teknik Informatika\n\n\n\n\n\n( [Nama Kaprodi] )\nNIDN. [.......]", size=12, bold=True)
    doc.add_page_break()

    # 5. Lembar Pernyataan Keaslian
    for _ in range(2): doc.add_paragraph()
    add_centered_para(doc, "LEMBAR PERNYATAAN KEASLIAN KARYA TULIS", size=14, bold=True, space_after=36)
    add_justify_para(doc, "Yang bertanda tangan di bawah ini:", indent=False)
    add_justify_para(doc, "Nama\t\t: Miftah\nNIM\t\t: [NIM ANDA]\nProgram Studi\t: Teknik Informatika\nFakultas\t\t: Teknik", indent=False)
    doc.add_paragraph("\n")
    add_justify_para(doc, "Menyatakan dengan sesungguhnya bahwa skripsi yang saya tulis dengan judul PREDIKSI ADAPTIF KEBUTUHAN STOK SAYUR BERDASARKAN POLA PERMINTAAN KONSUMEN DAN RIWAYAT PENJUALAN HARIAN MENGGUNAKAN FUZZY TSUKAMOTO ini adalah benar-benar hasil karya sendiri dan bukan merupakan jiplakan atau plagiasi dari karya orang lain. Pendapat atau temuan orang lain yang terdapat dalam skripsi ini dikutip atau dirujuk berdasarkan kode etik ilmiah yang berlaku.")
    add_justify_para(doc, "Demikian pernyataan ini saya buat dengan penuh kesadaran dan tanpa paksaan dari pihak mana pun. Apabila di kemudian hari terbukti bahwa skripsi ini adalah hasil jiplakan (plagiat), maka saya bersedia menerima sanksi akademik yang berlaku di Universitas Pamulang berupa pencabutan gelar kesarjanaan yang saya peroleh.")
    doc.add_paragraph("\n\n\n")
    add_justify_para(doc, "\t\t\t\t\t\t\tTangerang Selatan, [.......]\n\t\t\t\t\t\t\tYang Menyatakan,\n\n\n\t\t\t\t\t\t\tMeterai Rp10.000,-\n\n\n\t\t\t\t\t\t\t( Miftah )", indent=False)
    doc.add_page_break()

    # 6. Motto dan Persembahan
    for _ in range(4): doc.add_paragraph()
    add_centered_para(doc, "MOTTO", size=14, bold=True, space_after=24)
    add_centered_para(doc, "\"Barangsiapa bertakwa kepada Allah niscaya Dia akan membukakan jalan keluar baginya.\"\n(QS. At-Talaq: 2)", size=12, bold=False, space_after=48)
    add_centered_para(doc, "PERSEMBAHAN", size=14, bold=True, space_after=24)
    add_justify_para(doc, "Alhamdulillah, segala puji bagi Allah SWT atas segala rahmat yang tak terhingga. Skripsi ini saya persembahkan dengan segenap cinta kepada:")
    add_justify_para(doc, "1. Kedua orang tua saya yang tak henti-hentinya mendoakan, membimbing, dan memberikan dukungan moral serta finansial sejak awal hingga garis finis perkuliahan ini.")
    add_justify_para(doc, "2. Bapak dan Ibu Dosen Universitas Pamulang yang telah mentransfer ilmu, kesabaran, dan arahannya selama proses penelitian dan pembuatan rancang bangun web skripsi ini.")
    add_justify_para(doc, "3. Sahabat dan rekan-rekan seperjuangan Mahasiswa Teknik Informatika yang selalu menghidupkan semangat diskusi dan kolaborasi tanpa pamrih.")
    doc.add_page_break()
    
    # 7. Abstrak
    for _ in range(2): doc.add_paragraph()
    add_centered_para(doc, "ABSTRAK", size=14, bold=True, space_after=24)
    add_justify_para(doc, "Permasalahan utama yang sering dihadapi oleh ritel pemenuhan bahan hortikultura layaknya UMKM Roso Sayur terletak pada disparitas fluktuasi permintaan harian konsumen dan batas kadaluwarsa biologis barang yang pendek. Risiko pembusukan saat kulakan berlebih dan hilang rasio pendapatan (loss of sales) saat stok terlampau konservatif mendesak terbentuknya kalkulator persediaan intelijen. Riset ini bertumpu pada pembangunan sistem website cerdas terpusat (backend web application) yang divalidasi kemampuannya mendeterminasi target inventori menggunakan skema probabilitas Logika Fuzzy Tsukamoto. Inovasi adaptif (Auto-Adaptive Bounds) diinjeksikan pada parameter algoritme—di mana luaran kurva batas trapesium akan selalu memperbarui kapasitas puncaknya menyesuaikan log rekor pembelanjaan harian masing-masing produk sayuran—menjadikannya kebal dari over-simplifikasi ukuran. Pemotongan batasan intervensi komputasional secara langsung dilakukan memanfaatkan fusi Webhook Application Programming Interface Bot Telegram. Intervensi pelaporan sisa jualan dan pengajuan belanja baru yang dieksekusi tanpa sentuhan dari terminal kasir di lapangan. Verifikasi evaluasi sistem divalidasi dalam skema pengujian Mean Absolute Percentage Error (MAPE) pada replikasi data sintetis, mencatatkan margin probabilitas simpangan mutlak stabil pada batasan 5% hingga 14%. Penemuan angka di bawah perbatasan psikologis 20% ini mendeklarasikan validitas kelayakan metode kecerdasan buatan bertaraf mikro ini untuk mengeksekusi rekomendasi pasokan kulakan per pagi hari secermat perhitungan linier analitis.", linespacing=1.0)
    add_justify_para(doc, "Kata Kunci: Manajemen Stok, Logika Fuzzy Tsukamoto, Webhook Telegram, MAPE, Framework Laravel, Roso Sayur.", bold=True, indent=False, linespacing=1.0)
    doc.add_page_break()

    # 8. Abstract (English)
    for _ in range(2): doc.add_paragraph()
    add_centered_para(doc, "ABSTRACT", size=14, bold=True, space_after=24)
    add_justify_para(doc, "The main problem frequently encountered by horticultural fulfillment retailers such as the Roso Sayur SMEs lies in the disparity of daily consumer demand fluctuations and the biologically short expiration boundaries of the perishable goods. The combined risks of extreme spoilage due to overstocking and the loss of revenue (loss of sales) during conservative stocking strongly urge the development of an intelligent inventory calculator. This research aims to develop a centralized intelligent website system validated in its capacity to determine targeted inventory using the probabilistic scheme of Fuzzy Tsukamoto Logic. An adaptive innovation (Auto-Adaptive Bounds) is strictly injected into the algorithmic parameters, whereas the external trapezoidal boundaries consistently dynamically regenerate their optimum peaks adapting to the maximum bounds logged exclusively from the historical daily inventory reports of each separate vegetable product line, establishing resistance against simplification errors. Furthermore, computational intervention barrier breaking is facilitated through the direct fusion of Webhook Application Programming Interface via Telegram Bot implementation. This allows for seamless real-time stock intervention operations carried out directly from the mobile end-users eliminating explicit interventions through stationary desktop administration. The verification sequence was executed iteratively via the Mean Absolute Percentage Error (MAPE) scheme against synthetic simulated transaction ledgers, resulting in a stable marginal probability absolute error resting continuously inside the 5% to 14% boundary matrix. Yielding figures below the psychological 20% threshold decisively attests the robust feasibility of deploying this microeconomic-scaled artificial intelligence paradigm logic exclusively targeting morning procurement restocking computations as accurately as conventional systemic regressions.", linespacing=1.0)
    add_justify_para(doc, "Keywords: Inventory Management, Fuzzy Tsukamoto Logic, Telegram Webhook, MAPE, Laravel Framework, Roso Sayur.", bold=True, indent=False, linespacing=1.0)
    doc.add_page_break()

    # 9. Kata Pengantar
    for _ in range(1): doc.add_paragraph()
    add_centered_para(doc, "KATA PENGANTAR", size=14, bold=True, space_after=24)
    add_justify_para(doc, "Puji syukur ke hadirat Allah SWT, Tuhan Yang Maha Esa, atas limpahan karunia, taufik, serta hidayah-Nya, sehingga penulis dapat menyelesaikan penulisan skripsi yang berjudul PREDIKSI ADAPTIF KEBUTUHAN STOK SAYUR BERDASARKAN POLA PERMINTAAN KONSUMEN DAN RIWAYAT PENJUALAN HARIAN MENGGUNAKAN FUZZY TSUKAMOTO dengan baik tepat pada waktunya.")
    add_justify_para(doc, "Penulisan skripsi ini diajukan sebagai salah satu syarat akademis untuk memperoleh gelar Sarjana Komputer pada Program Studi Teknik Informatika, Fakultas Teknik, Universitas Pamulang. Dalam penyusunan tugas akhir ini, penulis menyadari masih banyak halangan yang merintangi penyelesaian karya ini secara mandiri. Namun, pencerahan tanpa pamrih, pengarahan konstruktif, serta doa dari berbagai komponen kolega secara konkret menjadikan karya skripsi ini tertuntaskan. Maka dalam kelegaan dan kerendahan hati ini, ungkapan simpati ditujukan sebesar-besarnya kepada:")
    add_justify_para(doc, "1. Bapak Dr. (H.C) Drs. H. Darsono selaku Ketua Yayasan Sasmita Jaya Universitas Pamulang.")
    add_justify_para(doc, "2. Bapak Dr. E. Nurzaman AM, M.M., M.Si., selaku Rektor Universitas Pamulang atas kepemimpinan dedikatif dan inovasi akademis tanpa celanya.")
    add_justify_para(doc, "3. Bapak Syaiful Bakhri, S.T., M.Eng.Sc., Ph.D, selaku Dekan Fakultas Teknik Informatika.")
    add_justify_para(doc, "4. Bapak Yan Mitha Djaksana, S.Kom., M.Kom., selaku Ketua Program Studi Teknik Informatika.")
    add_justify_para(doc, "5. Seluruh Dosen Program Studi Teknik Informatika Universitas Pamulang yang telah sabar mendistribusikan lautan pengetahuan, pengalaman, serta bimbingan moral sejak awal semester perkuliahan dan berujung hari ini.")
    add_justify_para(doc, "6. Pemilik lini bisnis wirausaha 'Roso Sayur', Bapak Tarno (atau disesuaikan namanya), yang telah sangat lapang dada meminjamkan domain lingkup penelitian operasional dagangnya untuk keperluan observasi teknis eksperimen pengembangan tesis skripsi kecerdasan buatan berbasis aplikasi portabel bot ini.")
    add_p = doc.add_paragraph()   # Give signature blank space
    add_centered_para(doc, "Tangerang Selatan, [Bulan] 2026\n\n\n\nPenulis\n( Miftah )", size=12, bold=False, space_before=24)
    doc.add_page_break()

    # 10. Daftar Isi (Span 4 Pages)
    add_centered_para(doc, "DAFTAR ISI", size=14, bold=True, space_after=24)
    # Creating a massive fake ToC listing
    entries = [
        ("HALAMAN SAMPUL", "i"),
        ("HALAMAN SAMPUL DALAM", "ii"),
        ("LEMBAR PERSETUJUAN", "iii"),
        ("LEMBAR PENGESAHAN", "iv"),
        ("LEMBAR PERNYATAAN KEASLIAN", "v"),
        ("MOTTO", "vi"),
        ("PERSEMBAHAN", "vii"),
        ("ABSTRAK", "viii"),
        ("ABSTRACT", "ix"),
        ("KATA PENGANTAR", "x"),
        ("DAFTAR ISI", "xi"),
        ("DAFTAR GAMBAR", "xiv"),
        ("DAFTAR TABEL", "xv"),
        ("DAFTAR LAMPIRAN", "xvi"),
        ("", ""),
        ("BAB I PENDAHULUAN", "1"),
        ("1.1 Latar Belakang Masalah", "1"),
        ("1.2 Perumusan Masalah", "4"),
        ("1.3 Batasan Objek Penelitian", "5"),
        ("1.4 Tujuan Signifikansi Penelitian", "6"),
        ("1.5 Manfaat Kajian Praktikal dan Teoretik", "7"),
        ("1.6 Sistematika Kerangka Penyajian Laporan", "8"),
        ("", ""),
        ("BAB II TINJAUAN PUSTAKA DAN LANDASAN TEORI", "9"),
        ("2.1 Kajian Penelitian Serupa (State of the Art)", "9"),
        ("2.2 Definisi Logistik dan Perputaran Komoditas", "12"),
        ("2.3 Manajemen Usaha Mikro", "14"),
        ("2.4 Anatomi Penunjang Logika Ambigu (Fuzzy Set)", "16"),
        ("2.5 Struktur Algoritmik Inferensi Tsukamoto", "19"),
        ("2.5.1 Komponen Keanggotaan Logis", "20"),
        ("2.5.2 Prosedur Inferensi Agregat", "22"),
        ("2.5.3 Fungsi Defuzzifikasi", "25"),
        ("2.6 Analisis Auto-Adaptive Boundaries (Skala Otomatis)", "27"),
        ("2.7 Pengetahuan Arsitektur API Webhook Telegram", "30"),
        ("2.8 Model Perhitungan Ralat Relatif: MAPE", "34"),
        ("2.9 Pemrograman Modern Berbasis Web (Laravel)", "37"),
        ("2.10 Administrasi Pangkalan Data MariaDB", "40"),
        ("", ""),
        ("BAB III METODOLOGI PENELITIAN DAN ANALISIS SISTEM", "43"),
        ("3.1 Arsitektur Rancang Bangun Perangkat Lunak", "43"),
        ("3.2 Analisis Kebutuhan Sistem Terpusat", "46"),
        ("3.2.1 Kebutuhan Fungsional Administrator", "47"),
        ("3.2.2 Kebutuhan Fungsional Modul Telegram", "49"),
        ("3.3 Analisis Matrikulasi Variabel Adaptif Fuzzy", "52"),
        ("3.4 Konstruksi Representasi Tabel Himpunan Fuzzy", "55"),
        ("3.4.1 Himpunan Parameter Penjualan Aktual", "56"),
        ("3.4.2 Himpunan Parameter Permintaan Konsumen", "58"),
        ("3.5 Penjabaran Matrik Tata Aturan Prediksi Inferensi", "61"),
        ("3.5.1 Uraian Logis Rule Base 1 - 3", "62"),
        ("3.5.2 Uraian Logis Rule Base 4 - 6", "64"),
        ("3.5.3 Uraian Logis Rule Base 7 - 9", "66"),
        ("3.6 Desain Topologi Alur Pelaporan Webhook", "69"),
        ("3.7 Diagram UML Alur Akses Sistem", "72"),
        ("3.7.1 Diagram Relasi Entitas Berbasis SQL (ERD)", "73"),
        ("3.7.2 Diagram Transmisi Pemrosesan Chatbot", "76"),
        ("", ""),
        ("BAB IV HASIL IMPLEMENTASI DAN PEMBAHASAN", "79"),
        ("4.1 Deskripsi Pembangunan Piranti Lunak", "79"),
        ("4.2 Analisis Interaksi Antarmuka Layar Graphical", "80"),
        ("4.2.1 Halaman Autentikasi Pengelola", "81"),
        ("4.2.2 Halaman Penyesuaian Variabel Stok", "83"),
        ("4.3 Tinjauan Realisasi Pengiriman Asinkron", "85"),
        ("4.4 Pengamatan Defuzzifikasi Matematis", "89"),
        ("4.5 Komparasi Deviasi Melalui Pembuktian Validasi Uji", "92"),
        ("4.5.1 Laporan Sisa Absolut pada Produk Basah", "93"),
        ("4.5.2 Laporan Sisa Absolut pada Produk Keras", "95"),
        ("4.6 Rekapitulasi Rangkuman Uji Kepresisian MAPE", "98"),
        ("", ""),
        ("BAB V KESIMPULAN DAN SARAN", "102"),
        ("5.1 Kesimpulan Penelitian", "102"),
        ("5.2 Saran Tindak Lanjut Pengembangan", "104"),
        ("", ""),
        ("DAFTAR PUSTAKA", "106"),
        ("LAMPIRAN FOTO DAN OBSERVASI LAPANGAN", "108"),
        ("LAMPIRAN DOKUMEN SOURCE CODE SISTEM BATCH-1", "109"),
        ("LAMPIRAN DOKUMEN SOURCE CODE SISTEM BATCH-2", "111")
    ]
    for title, pagenum in entries:
        if title == "":
            doc.add_paragraph()
        else:
            add_toc_line(doc, title, pagenum)
    doc.add_page_break()

    # 11. Daftar Gambar
    add_centered_para(doc, "DAFTAR GAMBAR", size=14, bold=True, space_after=24)
    images = [
        ("Gambar 2.1 Sirkulasi Himpunan Regresi Linier dan Transisi Fuzzy", "18"),
        ("Gambar 2.2 Model Kurva Linear Defuzzifikasi Turun", "21"),
        ("Gambar 2.3 Model Komparatif Agresi Variabel Asynchronous Webhook", "32"),
        ("Gambar 3.1 Flowchart Rancangan Sekuensial Metodologi Rekayasa", "44"),
        ("Gambar 3.2 Diagram Use Case Modul Roso Sayur Online", "48"),
        ("Gambar 3.3 Penentuan Garis Gradien Titik Fuzzy Max Dinamis", "53"),
        ("Gambar 3.4 Desain Entity Relationship Diagram Backend Basis Data", "74"),
        ("Gambar 3.5 Pemodelan Bagan Activity Diagram Algoritma Tuskamoto", "75"),
        ("Gambar 3.6 Sequence Diagram Pengiriman Bot Telegram Tokenizer", "77"),
        ("Gambar 4.1 Mockup Sketsa Form Pendaftaran Profil Klien", "82"),
        ("Gambar 4.2 Tampilan Tangkapan Layar Teras (Dashboard) Utama Web", "84"),
        ("Gambar 4.3 Papan Notifikasi Sinyal Sisa Kuantitas Komoditi Kuning", "86"),
        ("Gambar 4.4 Laporan Intersepsi Chat Log pada Bot Telegram Aktif", "88"),
        ("Gambar 4.5 Visualisasi Kurva Probabilitas Sisa Uji Kualitas Dummy", "94"),
        ("Gambar 4.6 Grafik Lingkaran Batas Evaluasi Deviasi MAPE 5%", "100"),
        ("Gambar 4.7 Form Cetak Ekspor PDF dan Excel Roso Sayur Modul", "101")
    ]
    for title, pagenum in images:
        add_toc_line(doc, title, pagenum)
    doc.add_page_break()

    # 12. Daftar Tabel
    add_centered_para(doc, "DAFTAR TABEL", size=14, bold=True, space_after=24)
    tables = [
        ("Tabel 2.1 Pembanding Logik Skript Tsukamoto Melawan Metode Pakar", "14"),
        ("Tabel 2.2 Matrix Transmisi Log Harian Penyajian Inventoris", "24"),
        ("Tabel 3.1 Spesifikasi Entitas Basis Data Master Produk Primer", "47"),
        ("Tabel 3.2 Spesifikasi Kebutuhan Batasan Derajat Formulasi Tsukamoto", "55"),
        ("Tabel 3.3 Tabulasi Nilai Max Threshold Variabel Adaptive", "57"),
        ("Tabel 3.4 Kompilasi Kombinasi Himpunan Operator Sembilan Rule Base", "68"),
        ("Tabel 3.5 Tatanan Field Relasi Basis Data (Tabel Evaluasi & Prediksi)", "78"),
        ("Tabel 4.1 Kertas Kerja Simulasi Pergerakan Pembeli Di Skenario Kasus 1", "90"),
        ("Tabel 4.2 Tabulasi Defuzzifikator Manual Versus Kalkulator Framework", "91"),
        ("Tabel 4.3 Data Observasi Perekaman 30 Hari Tingkat Absolut Sektor 1", "96"),
        ("Tabel 4.4 Data Observasi Perekaman 30 Hari Tingkat Absolut Sektor 2", "97"),
        ("Tabel 4.5 Kompilasi Agregasi Mutlak Laporan MAPE Uji Kelayakan Standar", "99")
    ]
    for title, pagenum in tables:
        add_toc_line(doc, title, pagenum)
    doc.add_page_break()

    # 13. Daftar Lampiran
    add_centered_para(doc, "DAFTAR LAMPIRAN", size=14, bold=True, space_after=24)
    lampirans = [
        ("Lampiran 1 Kumpulan Berkas Lembar Bimbingan Teknis", "108"),
        ("Lampiran 2 Rekapitulasi Rincian Formulir Persetujuan Roso Sayur", "109"),
        ("Lampiran 3 Source Code Controller Modul Tsukamoto PHP", "110"),
        ("Lampiran 4 Transkrip Algoritme Routing Integrasi Webhook Bot", "112"),
        ("Lampiran 5 Dokumen Referensi Output Mentah Pengujian Sistem MAPE", "114")
    ]
    for title, pagenum in lampirans:
        add_toc_line(doc, title, pagenum)

    doc.save('FrontMatter_Skripsi.docx')

if __name__ == '__main__':
    generate_frontmatter()
