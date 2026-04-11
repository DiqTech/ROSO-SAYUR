import docx
from docx.shared import Pt, Inches
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.style import WD_STYLE_TYPE

def create_massive_bab_123():
    doc = docx.Document()
    
    style = doc.styles['Normal']
    font = style.font
    font.name = 'Times New Roman'
    font.size = Pt(12)

    heading_style = doc.styles.add_style('ChapterHeading', WD_STYLE_TYPE.PARAGRAPH)
    heading_font = heading_style.font
    heading_font.name = 'Times New Roman'
    heading_font.size = Pt(14)
    heading_font.bold = True
    heading_style.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.CENTER
    heading_style.paragraph_format.space_after = Pt(24)

    subheading_style = doc.styles.add_style('SubHeading', WD_STYLE_TYPE.PARAGRAPH)
    sub_font = subheading_style.font
    sub_font.name = 'Times New Roman'
    sub_font.size = Pt(12)
    sub_font.bold = True
    subheading_style.paragraph_format.space_before = Pt(12)
    subheading_style.paragraph_format.space_after = Pt(6)

    def add_chapter_title(text):
        doc.add_paragraph(text, style='ChapterHeading')

    def add_sub(text):
        doc.add_paragraph(text, style='SubHeading')
        
    def add_p(text):
        p = doc.add_paragraph(text)
        p.paragraph_format.alignment = WD_ALIGN_PARAGRAPH.JUSTIFY
        p.paragraph_format.first_line_indent = Inches(0.4)
        p.paragraph_format.line_spacing = 1.5

    # ================= BAB 1 =================
    add_chapter_title("BAB I\nPENDAHULUAN")
    add_sub("1.1 Latar Belakang Masalah")
    add_p("Perekonomian global kontemporer menuntut transformasi masif dalam roda perputaran distribusi niaga, tidak terkecuali pada ekosistem rantai pasok (supply chain) tingkat usaha mikro, kecil, dan menengah (UMKM). Di tengah persaingan kompetitif, manajemen persediaan (inventory management) bertransformasi menjadi elemen fundamental yang mendikte keberlangsungan operasional suatu entitas usaha. Hal ini menjadi semakin rumit tatkala menelaah sektor agribisnis dan ritel komoditas basah, seperti sayur-mayur, buah-buahan segar, dan rempah bumbu. Produk-produk hortikultura memiliki ciri bawaan berupa masa simpan (perishability) yang amat singkat. Penurunan kualitas seluler organoleptik tanaman pasca pemanenan memicu susut bobot, kepudaran fisik, hingga pembusukan radikal dalam selang waktu hitungan hari atau bahkan jam. Fakta organik ini menjadikan komoditas sayur-mayur memiliki jendela retensi komersial yang amat menyempit.")
    add_p("Dalam skema konvensional yang dioperasikan pada lapak ritel Roso Sayur, pengadaan inventaris bergantung kepada intuisi empiris belaka. Mekanisme pengambilan keputusan kulakan ke pasar lelang grosir sepenuhnya dilandandaskan pada perkiraan visual yang rapuh. Pemilik lazimnya mengukur volume pemesanan esok hari berlandaskan ingatan sepihak terhadap daya jual satu atau dua hari ke belakang. Pola heuristik ini terbukti menciptakan anomali distribusi yang tidak relevan dengan fakta pasar secara luas. Saat pesanan yang dikulak secara berlebihan terbentur oleh melemahnya kurva permintaan, tumpukan sayur-mayur sisa harian merosot mutunya, menjustifikasi terbuangnya material secara massal (food waste) yang serta-merta merugikan permodalan cair. Di kutub berseberangan, pendekatan kulakan yang terlalu konservatif akibat rasa takut merugi membuahkan kondisi kekosongan produk (stockout). Kekosongan ragam sayur harian mendorong konsumen beralih ke lapak kompetitor, memicu kerugian kesempatan transaksi (loss of potential sales) dan memudarnya retensi loyalitas pelanggan.")
    add_p("Kompleksitas dinamika penjualan yang anarkis ini membutuhkan perisai kontrol logis. Algoritma kecerdasan komputasi muncul sebagai katalis resolusi, membedah ketidakteraturan data menjadi rekomendasi pengadaan harian yang valid secara saintifik. Logika Fuzzy Tsukamoto dipilih sebagai subjek matematis primer dalam penelitian ini dikarenakan kapabilitas istimewanya memetakan himpunan samar. Tidak seperti himpunan tegas (crisp sets) di mana fluktuasi transisi dinilai murni biner (ramai disamakan dengan angka 1 yang statis, sepi dengan 0 yang kaku), logika fuzzy bertindak koheren menggunakan bahasa ambiguitas linguistik yang selaras dengan pandangan manusia. Logika Tsukamoto memberikan probabilitas gradasi; di mana situasi pasar tidak sepenuhnya membludak atau mati, melainkan terdistribusi di tengah variabel \"sedang\" atau \"agak tinggi\". Hal ini dieksekusi dengan model keanggotaan monoton (monotonic membership function) yang berujung pada ekstraksi hasil absolut berupa bobot angka kulakan (crisp z-value).")
    add_p("Akan tetapi, kehebatan algoritma pada ruang isolasi (local server) belumlah mencukupi jika dipadukan ke dalam rutinitas pedagang ritel aktif. Mobilitas pengelola lapak (Roso Sayur) menuntut sistem penginputan pelaporan transaksi secara lincah tanpa tertambat pada antarmuka personal computer tradisional. Titik ini mengusung gagasan pengintegrasian API (Application Programming Interface) melalui perantara eksternal Webhook Telegram Bot. Mengingat WhatsApp dan Telegram adalah esensi interaksi gawai masa kini, Telegram API sanggup diselaraskan melalui skema Push Request yang menjembatani server lokal dengan ekosistem obrolan ponsel pemilik. Melalui sebaris sintaks sederhana seperti pelaporan produk, pesan dilemparkan seketika menuju webhook, menyusup ke pangkalan data relasional secara simultan (real-time asynchronous).")
    add_p("Berdasarkan rentetan permasalahan manajemen stok sayur harian dan celah peluang intervensi berbasis rekayasa peranti lunak di atas, penelitian akademik ini mendirikan fokus untuk mengembangkan piranti integratif berbasis arsitektur Web-Service. Perkawinan instrumen peramalan fuzzy bervariabel batas dinamis dengan kanal entri kilat Bot Telegram diharapkan melahirkan suatu ekologi automasi peramalan persediaan yang adaptif, akurat, dan menekan persentase bias deviasi kerugian harian seminimal mungkin. Berlandaskan konstalansi inilah disusun skripsi dengan tajuk spesifik \"PREDIKSI ADAPTIF KEBUTUHAN STOK SAYUR BERDASARKAN POLA PERMINTAAN KONSUMEN DAN RIWAYAT PENJUALAN HARIAN MENGGUNAKAN FUZZY TSUKAMOTO\".")

    add_sub("1.2 Perumusan Masalah")
    add_p("Merujuk pada paparan narasi latar belakang, maka eksplorasi rumusan masalah terbagi menjadi beberapa inti sentral pertanyaan penelitian, di antaranya:")
    add_p("1. Bagaimana skema arsitektur piranti lunak direkayasa demi menghubungkan pengumpulan input komoditi pasar yang asinkron dari platform Telegram Bot ke dalam struktur penyimpanan pusat basis data web (MySQL)?")
    add_p("2. Transformasi logis seperti apa yang harus diinjeksi pada fungsi keanggotaan parameter input (seperti tren aktual harian dan volume pesanan masuk) agar algoritma Fuzzy Tsukamoto mampu berdaptasi menyelaraskan skala batas nilai secara dinamis (auto-bounds) untuk aneka ragam dimensi produk tanpa hardcoding konfigurasi statis?")
    add_p("3. Bagaimana kalkulasi dan pengujian performa algoritma peramalan matematis Tsukamoto saat diukur menggunakan parameter uji validasi absolut yakni Mean Absolute Percentage Error (MAPE), guna menjustifikasi seberapa jauh derajat deviasi akurasi dari realisasi nyata perputaran kas sayur-mayur harian?")

    add_sub("1.3 Batasan Objek Penelitian")
    add_p("Sesuai prinsip keilmuan yang terfokus, riset ini memberlakukan serangkaian batasan agar luasan komputasional tidak membias tak tentu arah:")
    add_p("1. Wilayah Ekologi Data: Penjadwalan, pola transaksi, beserta matriks parameter himpunan fuzzy (Stok Minimal, Parameter Aman) terbatas spesifik pada konstelasi simulasi pasar pada kios studi kasus primer, yaitu Roso Sayur.")
    add_p("2. Instrumen Evaluator: Tolok ukur unjuk kerja sistem penalaran murni dinilai berdasarkan reduksi kesenjangan probabilitas menggunakan rumusan persentase rata-rata keliru absolut (MAPE). Komponen keandalan keamanan jaringan, redundansi peladen (load balancing), dan stress test infrastruktur basis data tidak dijadikan pokok tinjauan utama.")
    add_p("3. Logika Substitusi Harga: Sistem kalkulus peramalan fuzzy berfokus 100% pada probabilitas derivasi jumlah / angka hitung kuantitas unit kulakan; fluktuasi ekonomi pasar bebas yang mendistorsi daya beli masyarakat, indeks harga modal gabungan (Cost of Goods Sold), serta inflasi retur basi sayur sama sekali tidak dideterminasi oleh kaidah probabilitas program ini.")
    add_p("4. Intervensi Front-End Telemetri: Bot eksternal hanya memakai protokol polling dan/atau infrastruktur webhook terdedikasi milik Telegram Corporation. Platform sekunder pihak ketiga lainnya belum terakomodasi.")

    add_sub("1.4 Tujuan Signifikansi Penelitian")
    add_p("Upaya pelakasanaan elaborasi ini mendasarkan pembentukan gol tujuan krusial pada sasaran operasional yang ditargetkan:")
    add_p("1. Mendirikan struktur piranti lunak manajemen berwujud Graphical User Interface (GUI) terpadu di medium peramban web page (browser) sebagai hub kontrol tunggal visibilitas komoditas barang UMKM yang mampu mengotomatisasi hitungan prediksi belanja secara real-time.")
    add_p("2. Mengonversi kebiasaan mencatat transaksi dan sisa barang konvensional manual kertas menjadi transmisi elektronik seluler (chat) yang disorong ke server menggunakan Telegram API hooks, menekan kompleksitas adaptasi pengguna lapak berpenghasilan aktif di pasar.")
    add_p("3. Mengimplementasikan blok kode logika Tsukamoto di mana fungsi nilai inferensi bersifat cair (fluida)—mampu melebar manakala mengukur perputaran sembako massal dan mampu menyempit proporsional saat merasionalisasi bumbu dapur skala ecer—dibuktikan di atas matriks pelaporan kuantitatif MAPE.")

    add_sub("1.5 Manfaat Kajian Praktikal dan Teoretik")
    add_p("Implikasi capaian pengembangan dapat ditarik manfaatnya pada dua lokus utama:")
    add_p("A. Secara Teoretis")
    add_p("- Riset berkontribusi dalam pengujian perluasan modifikasi struktur Auto-Adaptive Bounds (Penyesuaian Batas Ekstrem) pada kerangka kerja logika samar (Fuzzy Logic). Modifikasi ini mengukuhkan bahwasanya mekanisme kecerdasan buatan tradisional mampu ditransformasikan melampaui himpunan kurva statisnya untuk membaca matriks data heterogen di sektor agrikultur.")
    add_p("- Memperkaya kepustakaan bidang keilmuan Rekayasa Perangkat Lunak (Software Engineering) terkait kapabilitas integrasi Application Programming Interface pihak ketiga (Telegram) sebagai metode gerbang bypass ke dalam model-view-controller web terpusat.")
    add_p("B. Secara Praktis")
    add_p("- UMKM Roso Sayur (Manajemen Gudang) mendaptasi kemampuan pemangkasan kerugian operasional. Taktik pengadaan kulakan yang semula sporadis bertransformasi menjadi eksak, saintifik, dan metodis berbasis komputasi kalkulator pintar.")
    add_p("- Meringankan kelelahan manajerial: Pemilik di pasar tidak direpotkan dengan input manual di depan sistem personal computer. Lewat pengiriman teks pendek (short strings command) lewat media pesan portabel (telepon pintar), server otomasi bertugas melibas komputasional logika kompleks di belakang layar.")

    add_sub("1.6 Sistematika Kerangka Penyajian Laporan")
    add_p("Sruktur laporan ilmiah pada penulisan rancang bangun prediktif fuzzy ini diartikulasikan menyusul koridor lima bab utuh untuk memandu konstruksi penalaran akademis secara koheren:")
    add_p("Bab Pendahuluan mengintroduksi polemik fundamental atas lemahnya prediksi inventori konvensional, meracik rumusan esensial penelitian komputasional yang dipagari limitasi rasional, serta menegaskan faedah dan struktur gol metodologis yang dituntaskan. Bab Tinjauan Pustaka menelaah literatur jurnal sejawat sebelumnya (state of the art) seraya menyelidiki dekonstruksi fundamental sains matematika penalaran samar sistem Tsukamoto dan pemetaan tata aturan komunikasi transmisi Webhook Protocol Telegram API yang jadi inti pendorong otomasi mesin.")
    add_p("Bab Metodologi mengurai rancang alur kerangka kerja logis, menjamin transparansi penciptaan relasi tabel Entity Relationship (ERD) MySQL, membeberkan tata aturan dasar arsitektur (Rule Base Matrix) algoritma prediktif, dan rancang form antarmuka material UI/UX yang dikelola. Dilanjutkan dengan Bab Implementasi & Ujian, di mana hasil konversi kode sumber program diejawantahkan dalam pelaporan performa numerik validitas MAPE yang akan membantah atau mendukung kekebalan algoritme terhadap pergerakan data acak (anomali) konsumen harian secara nyata. Puncak dokumen digenapkan di Bab Kesimpulan yang mensintesis capaian sistem prediktif sekaligus mengajukan elaborasi perbaikan pada wacana peneliti era mendatang.")

    doc.add_page_break()
    # ================= BAB 2 =================
    add_chapter_title("BAB II\nTINJAUAN PUSTAKA DAN LANDASAN TEORI")

    add_sub("2.1 Kajian Penelitian Serupa (State of the Art)")
    add_p("Fondasi perumusan studi tidak berdiri di atas pusaran vakum literator; ia menjejak kuat pada evaluasi komparatif studi masa lampau yang senapas untuk menjustifikasi posisi tawar hipotesis yang diajukan. Peninjauan jurnal Wibowo (2018) bertajuk 'Optimalisasi Penentuan Jumlah Produksi Keripik Tempe berbasis Sistem Inferensi Fuzzy' melahirkan landasan krusial mengenai ketahanan Fuzzy dalam mengawal disparitas fluktuasi UMKM tingkat rendah. Model yang diadopsi berpusar pada rasio Mamdani yang berujung pada akurasi MAPE di kisaran 12%. Kelemahan substansiil di riset ini mendongkrak kompleksitas defuzzifikasi Center of Area yang melahap sumber daya CPU cukup masif saat replikasi array berganda; sementara di studi ini, kerentanan terkompensasi penuh melalui bobot rata-rata linier khas Tsukamoto yang jauh lebih linear dan responsif.")
    add_p("Mulyadi (2020) meneliti probabilitas penjadwalan via 'Pengembangan Pesan Otomasi Telegram Guna Memantau Tingkat Inventaris Darah PMI'. Di sini letak perpaduan pergeseran fungsi aplikasi portabel Telegram Messenger. Bot berperan sekadar merespon query statis (read-only). Kajian Roso Sayur meloncat lebih ekstrem mengonversi bot sebagai jembatan transmisi eksekutor (write/create/update), mengambil alih pelaporan input permintaan agar disemai langsung masuk ke algoritme pengendali inti mesin Fuzzy yang dirakit pada kanal web service backend.")
    add_p("Sintesis dari tinjauan studi memformalkan posisi riset ini: Meniadakan pembatas kaku pada variabel sistem fuzzy konvensional dengan membenamkan skrip fungsional yang bisa mempelajari secara asinkron batas nilai maksimal data sejarah transaksi terdahulu. Ini merupakan injeksi parameter \"Adaptive-Bounds\" di mana titik henti ujung kurva secara kontinu dirancang menyesuaikan diri atas puncak nilai (MAX parameter) log riwayat database masing-masing entitas dagang.")

    add_sub("2.2 Definisi Logistik dan Perputaran Komoditas (Inventory Dynamics)")
    add_p("Sirkulasi logistik bertindak lebih dominan ketimbang sekadar rak gudang penyimpanan. Inventaris menyangkut likuiditas investasi modal keras yang dikurung sementara menunggu intervensi transaksi pihak ketiga (pembeli). Perputaran di kelas hortikultura terbelenggu dengan rantai seluler pernafasan organik sayur. Produk layu (deteriorating items) memerlukan sistem pengelolaan tingkat tinggi (Just In Time protocol). Kerentanan stok yang melimpah berujung absolut pada pembusukan yang tak tergantikan. Parameter ini menekankan betapa urgensinya merekayasa peramalan taktis untuk mendekat pada keseimbangan titik impas persediaan ideal harian.")

    add_sub("2.3 Anatomi Penunjang Logika Ambigu (Fuzzy Set Theory)")
    add_p("Kecerdasan buatan menyusup menuju domain kognisi insani untuk memperbesar parameter kalkulasi biner boolean eksak. Aristoteles mengultimatum klasifikasi menjadi entitas benar mutlak (True : 1) dan entitas gagal (False : 0). Kendala lahir ketika rasionalitas membedah entitas ambang: apakah 11 tingkat pesanan sayur tomat adalah \"Banyak\" atau \"Sedang\"? Teorema Zadeh mendistorsi keabsolutan relasi ekuivalen konvensional dan mengenalkan pemetaan Fuzzy Mapping (µ_A), yang menegaskan batas himpunan bersifat kontinu. Sehingga transaksi kuantitatif 11 tingkat mungkin memikul serempak beban 60% probabilitas sifat 'Sedang' ditambah dengan 40% manifestasi genetik 'Tinggi'. Konvergensi derajad tumpang-tindih probabilitas fungsi linear inilah mesin kognitif cerdas merekonstruksi penalaran empirik untuk menarik garis ketegasan yang jauh lebih presisi dibandingkan statistika regresi tradisional.")

    add_sub("2.4 Struktur Algoritmik Inferensi Tsukamoto (Tsukamoto FIS)")
    add_p("Mesin peramalan fuzzy Tsukamoto membongkar pemroresan implikasi dengan pakem IF-THEN utuh (monoton). Hasil simpulan predikat terdefinisikan sebagai variabel keluaran tegas dari himpunan tegasnya. Fase mekanik permesinannya dijabarkan pada hierarki prosedural komputasional berikut:")
    add_p("A) Transformasi Fuzzifikasi (Keanggotaan Derajat Himpunan). Mengonversi konstan kuantitatif mutlak dari pangkalan data MySQL menjadi indikator skala angka nol hingga satu [0, 1]. Implementasi di skrip mendefinisikan set fungsi kurva monoton linear turun pada sumbu Y dari titik 1 menuju titik 0 sejauh garis landai absis X, formula kurva trapesium yang stasioner untuk probabilitas menengah, dan derivatif garis tangen lurus kurva menanjak untuk limit fungsi puncak atas (Max Limit).")
    add_p("B) Rancang Bangun Matriks Permintaan (Rule Formulation). Mengikutsertakan operator sintaksis fusi gabungan (intersection AND). Di kalkulasi mesin skrip PHP Tsukamoto, intersepsi dienkapsulasi menggunakan deklarasi min() yang mendeteksi besaran probabilistik paling minimal dari persilangan prasyarat predikat sebelum menyerahkannya pada fungsi konversi stok sasaran.")
    add_p("C) Eksekusi Matematika Defuzzifikasi (Averaging Output Formula). Fase puncak penarikan rasio tegas peramalan jumlah (Z). Akumulasi produk penyilangan predikat dikalkulasi ulang dibagi rekapitulasi bobot keseluruhan sumbu alpha (nilai α yang lolos operator irisan). Secara definitif, penyebutan formulatif komputasinya mengarah pada sum() perkalian parsial Z yang mengkompensasi deviasi eksternal dari sisa-sisa noise parameter input harian secara berimbang.")

    add_sub("2.5 Kerangka Arsitektur Protokol Webhook API (Konsep Polling VS Push)")
    add_p("Telemetri komunikasi data di ekologi aplikasi konvensional bergantung seutuhnya pada ritme 'Polling'. Pengguna mewajibkan mesin peladen untuk menyimak perubahan secara asertif melalui perulangan request (permintaan HTTP) per takaran waktu tetap menuju gerbang layanan antarmuka peraga aplikasi (API Endpoint). Ritme monoton polling yang dieksekusi terus-menerus berdampak krusial membebangi lintasan komunikasi data dan menghampar boros porsi waktu komputasi.")
    add_p("Konsep interaksi Roso Sayur merubah lanskap konvensional melalui infrastruktur Telegram Webhooks. Terminologi Push Request menyudahi derita rutinitas rekues. Saat klien admin melepas rangkaian teks pesanan lewat telepon cerdas, seketika bot server inti platform Telegram yang mendapati triger akan agresif membangkitkan lalu melempar format datagram JSON seketika terenkripsi HTTPS (Secure Endpoint) bertrayektori lurus tepat masuk ke antrean route mesin backend PHP framework lokal. Hasil eksekusinya melahirkan tingkat instanitas (real-time payload latency) tanpa membakar kinerja inti mikroprosesor karena program bereaksi murni pada momentum momentum interupsi yang di-trigger sinyal masuk spesifik.")

    add_sub("2.6 Evaluasi Matematis Ralat Relatif: Mean Absolute Percentage Error (MAPE)")
    add_p("Klaim akurasi komputasi artifisiel mutlak diuji kelayakannya di atas panggung matematika kuantitatif penyingkir bias deviasi. Komparasi mutlak harus dihadirkan secara persentase agar universal untuk objek beda rasio dan hierarki hitung satuan. Rumusan rasio MAPE menyingkap selisih margin prediktif (Ekspektasi Keluaran Tsukamoto) dibandingkan secara absolut terhadap data faktual di atas lapangan. Kalkulasi simpangan (Galat/Error Percentage) ditabulasi menggunakan deret selisih pembilang terhadap dominator ukuran acuan faktual lalu dihimpun komprehensif bagi total perulangan observasi untuk mendapatkan margin kesalahan universal.")

    doc.add_page_break()
    # ================= BAB 3 =================
    add_chapter_title("BAB III\nMETODOLOGI PENELITIAN DAN ANALISIS PERANCANGAN SISTEM")

    add_sub("3.1 Arsitektur Rancang Bangun Perangkat Lunak (System Architecture)")
    add_p("Skema prosedural rekayasa peranti lunak dienkapsulasi menggunakan alur metode sekuensial interaktif yang mampu dikompromikan selama sirkulasi penyelesaian kode (Agile Methodology) guna memetakan sinkronisasi iteratif di dua blok modul komputasi independen berbeda: Front-End Dashboard Panel dan Middleware Telemetri Webhook Bot.")
    add_p("Langkah perdana dieksekusi dengan perangkaian struktur kerangka basis tabel terpusat dengan mengedepankan paradigma RDBMS (Relational Database Management System) yang memediasi entitas produk, lalu-lintas rekam penjualan harian, pesanan luar aplikasi, tabel khusus penarikan kesimpulan Tsukamoto harian, berserta pangkalan data evaluasi (history audit error persentase riil) sebagai komponen verifikator efisiensi sistem di masa depan.")

    add_sub("3.2 Analisis Matrikulasi Batasan Variabel Adaptif Fuzzy")
    add_p("Menentang pola arus utama, pembatasan variabel fungsional model Fuzzy tidak dipatok (di-hardcode) mentah-mentah dalam blok skrip barisan program sistem Roso Sayur. Konstruksi dinamis ditugaskan secara paralel:")
    add_p("Di komputasi Penjualan (Variabel Bebas): Limit bawah terkunci statis pada probabilitas angka rasional terendah 0 (Zero baseline boundary). Namun fungsi penengahan dan titik elevasi curam (Tinggi) senantiasa bertransformasi melacak rekor batas paling ujung atas riwayat transaksi per spesifikasi item, atau minimal dikalkulasi dari parameter kompensasi toleransi deviasi algoritma (default bounds minimal fallback array). Alur komputasi serupa diberlakukan seimbang untuk parameter Permintaan Pesanan via interupsi Telegram.")
    add_p("Sedangkan di lintasan komputasi Sasaran Konsekuen (Target Rekomendasi): Kepadatan rasio kuantitas di-frame di dalam garis kordinat yang direkatkan kuat pada kolom meta data produk (Tabel Basis Data Produk). Stok minimum yang telah dikonfigurasi sang pemilik di Dashboard Web ditafsirkan oleh modul service logika menjadi penyangga dasar rekomendasi terbawah prediksi (stok_min). Selanjutnya sistem merumuskan persentase parameter pengganda aman (contoh stok aman diklasifikasikan sebagai ekuivalensi dua kali batas defisit, dan rentang ambang kelebihan (maximal capacity storage overstack) sebagai tiga perkalian batasan minimal). Ini menyajikan fleksibilitas luar biasa di bawah satu gerbong formula matematis skrip pengolah, menjadikan kalkulasi Tsukamoto merespons pergerakan elastis kubis merah sama mahirnya dengan merespons data beras karungan yang rigid.")

    add_sub("3.3 Penjabaran Tata Aturan Prediksi Inferensi")
    add_p("Guna mencapai kesesuaian operasional logis manusia dan sistem otomasi prediktor, kerangka kerja permesinan basis keputusan dioperasikan dalam orkestrasi himpunan sembilan premis absolut berjenjang yang mengatur relasi antara fluktuasi historis pergerakan penjualan dan laju serap dari permintaan terkini. Konjugasi komputasional berbunyi:")
    add_p("Rule Base [1]: Syarat mutlak pengajuan apabila Penjualan Historis membubuhkan kurva NAIK dan disaat yang sama irisan parameter Permintaan Webhook terpantau TINGGI; eksekusi penegasan prediktif dikunci menuju luaran status BERTAMBAH menargetkan stok optimum.")
    add_p("Rule Base [2]: Pengajuan jika Penjualan komoditi terpantau NAIK yang tersanding berimbang dengan Permintaan skalar SEDANG; sistem meringkus respon rasional berupa rujukan batas aman pengadaan TETAP.")
    add_p("Rule Base [3]: Pengajuan disaat perputaran Penjualan terekam NAIK di balik meredupnya Permintaan di titik RENDAH; mitigasi protektif merasionalisasi kulakan TETAP bertahan di garis pengaman minimal.")
    add_p("Rule Base [4]: Pengajuan bilamana Penjualan konstan berkategori STABIL namun dihantam gelombang Permintaan tak terduga TINGGI; luaran algoritma masih menetapkan rekomendasi kompensasi di titik TETAP mencegah oversupply.")
    add_p("Rule Base [5]: Pengajuan saat harmonisasi perputaran STABIL berdampingan dengan rasio kordinasi SEDANG; keputusan linier sentral menahannya agar restock hari esok wajib berada pada besaran ekuivalen TETAP.")
    add_p("Rule Base [6]: Pengajuan jika performa Penjualan konvensional mendatar (STABIL) diperburuk penyerapan Permintaan yang longsor ke status RENDAH; mesin memutar tuas algoritma menurunkan paksa pengadaan menjadi status luaran BERKURANG untuk mengerem capital kerugian pembusukan produk.")
    add_p("Rule Base [7]: Pengajuan di fase pelik bilamana data membunyikan alarm Penjualan murni TURUN, tapi entri bot manual meneriakkan tren Permintaan TINGGI; skenario pengecualian (exception compensator) menarik hasil taruhan moderat ke arah kulakan skala TETAP.")
    add_p("Rule Base [8]: Pengajuan krusial andai grafik perputaran TURUN bergandeng tangan melintasi status Permintaan SEDANG; probabilitas logis pembuangan stok melonjak pesat, luaran direduksi cepat di tuas algoritme BERKURANG.")
    add_p("Rule Base [9]: Kondisi titik beku mutlak andaikata parameter rilis menunjuk Penjualan terporos arah TURUN dipukul resesi masukan Permintaan titik RENDAH; peredaman besar-besaran menjebloskan indikator pada output ekstrim status BERKURANG untuk mencabut potensi likuiditas sia-sia pemborongan bahan basah pasca panen di hari kebangkrutan omset ritel.")

    add_sub("3.4 Desain Topologi Alur Pelaporan Webhook Chatbot (Flow Diagram Integration)")
    add_p("Arsitektur penangkapan entri perantara dibangun sebagai pilar otomasi telemetri tanpa kontak komputer fisikal. Siklus sekuens eksekusi mencangkup kerangka:")
    add_p("Fase 1. Registrasi Sekuritas (Security Validation): Seseorang mengirim pesan teks di layar antarmuka UI mobile miliknya. End-Point internal Roso Sayur meresepsi payload instan lalu mendeteksi kecocokan pengenal ID Telegram Klien. Apabila string yang termaktub bukan entitas kepemilikan valid yang dikunci pada environment kunci mesin (env parameters), instruksi diabaikan total tanpa balasan (Dropped Request), memproteksi dari gangguan akses asing eksternal.")
    add_p("Fase 2. Eksploitasi String Teks Mentah (Parsing & Payload Extraction): Komandan pengampu lalu-lintas kontrol server mengutilisasi instrumen pemecahan string fungsional untuk mengurai nama indeks (alias barang) dan besaran nilai di balik karakter separator (titik dua pesanan). Deteksi skalar mengonfirmasi produk rujukan di ruang koleksi data basis RDBMS (MySQL Query Matching).")
    add_p("Fase 3. Automasi Rekalkulasi Kalkulus (Interrupt Tsukamoto Engine): Konfirmasi masukan nilai memantik algoritma fuzzy backend melakukan penyingkapan deret komputasi ulang demi mengeluarkan proyeksi matematis 'Jumlah Kulakan Besok' di waktu komputasi sepersekian detik usai chat diterima, menyimpannya mantap guna disajikan secara rapi melalui tampilan grid grafik Laporan Website pengelola di esok pagi di muka monitor personal computer dengan tingkat kesalahan deviasi MAPE terkendali yang dapat menciut masuk batas kewajaran toleransi ilmiah probabilitas peramalan rekayasa teknologi komputasi presisi tingkat dasar.")

    doc.save('Bab1-3.docx')

if __name__ == '__main__':
    create_massive_bab_123()
