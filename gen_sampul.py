import docx
from docx.shared import Pt, Inches
from docx.enum.text import WD_ALIGN_PARAGRAPH

def add_centered_para(doc, text, bold=True, size=14, space_after=0, space_before=0):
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

def create_sampul():
    doc = docx.Document()
    
    # ---------------- PAGE 1 ----------------
    for _ in range(3):
        doc.add_paragraph()
        
    add_centered_para(doc, "PREDIKSI ADAPTIF KEBUTUHAN STOK SAYUR\nBERDASARKAN POLA PERMINTAAN KONSUMEN DAN\nRIWAYAT PENJUALAN HARIAN MENGGUNAKAN\nFUZZY TSUKAMOTO", size=14, bold=True, space_after=36)
    
    add_centered_para(doc, "Skripsi", size=14, bold=True, space_after=72)
    
    # Placeholder for Logo
    add_centered_para(doc, "[ LOGO UNIVERSITAS PAMULANG ]", size=12, bold=False, space_after=72)
    
    add_centered_para(doc, "Oleh:", size=12, bold=True, space_after=12)
    add_centered_para(doc, "Miftah\n[NIM ANDA]", size=12, bold=True, space_after=72)
    
    add_centered_para(doc, "PROGRAM STUDI TEKNIK INFORMATIKA\nFAKULTAS TEKNIK\nUNIVERSITAS PAMULANG\nTANGERANG SELATAN\n2026", size=14, bold=True)
    
    doc.add_page_break()

    # ---------------- PAGE 2 (Dalam) ----------------
    for _ in range(3):
        doc.add_paragraph()
        
    add_centered_para(doc, "PREDIKSI ADAPTIF KEBUTUHAN STOK SAYUR\nBERDASARKAN POLA PERMINTAAN KONSUMEN DAN\nRIWAYAT PENJUALAN HARIAN MENGGUNAKAN\nFUZZY TSUKAMOTO", size=14, bold=True, space_after=36)
    
    add_centered_para(doc, "Skripsi", size=14, bold=True, space_after=12)
    
    add_centered_para(doc, "Diajukan Untuk Melengkapi Salah Satu Syarat\nMemperoleh Gelar Sarjana", size=12, bold=False, space_after=48)
    
    # Placeholder for Logo
    add_centered_para(doc, "[ LOGO UNIVERSITAS PAMULANG ]", size=12, bold=False, space_after=48)
    
    add_centered_para(doc, "Oleh:", size=12, bold=True, space_after=12)
    add_centered_para(doc, "Miftah\n[NIM ANDA]", size=12, bold=True, space_after=48)
    
    add_centered_para(doc, "PROGRAM STUDI TEKNIK INFORMATIKA\nFAKULTAS TEKNIK\nUNIVERSITAS PAMULANG\nTANGERANG SELATAN\n2026", size=14, bold=True)

    doc.save('sampul.docx')

if __name__ == '__main__':
    create_sampul()
