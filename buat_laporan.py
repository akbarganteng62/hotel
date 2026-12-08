import io
import math
import os
import textwrap
from docx import Document
from docx.shared import Inches, Pt
from PIL import Image, ImageDraw, ImageFont, ImageOps
from pygments import highlight
from pygments.formatters import ImageFormatter
from pygments.lexers import PhpLexer, TextLexer, get_lexer_for_filename

# ==========================================
# KONFIGURASI
# ==========================================
NAMA_FILE_WORD = "Semua_Kode_Laravel_Light_HD.docx"

# Folder sistem/library bawaan yang dilewati
FOLDER_DIABAIKAN = {
    "vendor",
    "node_modules",
    "storage",
    "bootstrap",
    "public",
    ".git",
    ".vscode",
    "tests",
}

# Ekstensi file kode yang akan di-screenshot
EKSTENSI_TARGET = (".php", ".blade.php", ".js", ".css")

# Pengaturan ukuran HD & pemecah halaman
UKURAN_FONT_KODE = 24       # Font besar & tajam di Word
MAKS_KARAKTER_BARIS = 95    # Bungkus baris yang terlalu panjang ke samping
LEBAR_KANVAS_HD = 1350      # Lebar gambar seragam (px)
MAKS_BARIS_PER_GAMBAR = 55  # Maksimal baris per gambar agar pas 1 halaman A4

# ==========================================
# SETUP DOKUMEN WORD
# ==========================================
doc = Document()
for section in doc.sections:
    section.top_margin = Inches(0.6)
    section.bottom_margin = Inches(0.6)
    section.left_margin = Inches(0.6)
    section.right_margin = Inches(0.6)

LEBAR_GAMBAR_DI_WORD = Inches(7.0)


def bungkus_baris_panjang(teks, batas_karakter):
    """Membungkus baris kode yang sangat panjang agar tidak memaksa gambar menyusut di Word."""
    hasil_baris = []
    for baris in teks.splitlines():
        if len(baris) <= batas_karakter:
            hasil_baris.append(baris)
        else:
            spasi_awal = len(baris) - len(baris.lstrip(" "))
            indentasi = " " * (spasi_awal + 4)
            potongan = textwrap.wrap(
                baris,
                width=batas_karakter,
                subsequent_indent=indentasi,
                break_long_words=False,
                break_on_hyphens=False,
            )
            hasil_baris.extend(potongan)
    return hasil_baris


def render_bagian_gambar(potongan_kode, lexer, baris_awal, label_header):
    """Merender satu potongan kode menjadi gambar HD tema terang lengkap dengan header."""
    # Menggunakan tema terang ('default' atau 'friendly' / 'xcode')
    formatter = ImageFormatter(
        style="default",
        font_size=UKURAN_FONT_KODE,
        line_numbers=True,
        line_number_start=baris_awal,
        line_number_bg="#f3f4f6",  # Latar nomor baris abu-abu sangat muda
        line_number_fg="#6b7280",  # Warna angka nomor baris abu-abu tua
        line_pad=8,
    )

    img_bytes = highlight(potongan_kode, lexer, formatter)
    code_img = Image.open(io.BytesIO(img_bytes))

    header_height = 60
    total_width = max(code_img.width, LEBAR_KANVAS_HD)
    total_height = code_img.height + header_height

    # Latar belakang putih bersih (#ffffff)
    final_img = Image.new("RGB", (total_width, total_height), color="#ffffff")
    draw = ImageDraw.Draw(final_img)

    # Kotak header abu-abu lembut (#f3f4f6)
    draw.rectangle([(0, 0), (total_width, header_height)], fill="#f3f4f6")

    try:
        font_header = ImageFont.truetype("arialbd.ttf", 22)
    except Exception:
        try:
            font_header = ImageFont.truetype("arial.ttf", 22)
        except Exception:
            font_header = ImageFont.load_default()

    # 3 titik jendela macOS + teks path file berwarna gelap (#1f2937)
    draw.ellipse((20, 21, 36, 37), fill="#ff5f56")
    draw.ellipse((46, 21, 62, 37), fill="#ffbd2e")
    draw.ellipse((72, 21, 88, 37), fill="#27c93f")
    draw.text((110, 17), label_header, fill="#1f2937", font=font_header)

    # Garis pemisah antara header dan isi kode
    draw.line(
        [(0, header_height - 1), (total_width, header_height - 1)],
        fill="#d1d5db",
        width=2,
    )

    final_img.paste(code_img, (0, header_height))

    # Tambahkan bingkai/border tipis abu-abu di sekeliling gambar agar batasnya jelas di kertas putih Word
    final_img = ImageOps.expand(final_img, border=2, fill="#d1d5db")

    img_stream = io.BytesIO()
    final_img.save(img_stream, format="PNG")
    img_stream.seek(0)
    return img_stream


def proses_file_ke_word(file_path):
    with open(file_path, "r", encoding="utf-8", errors="ignore") as f:
        kode_asli = f.read()

    if not kode_asli.strip():
        return

    daftar_baris = bungkus_baris_panjang(kode_asli, MAKS_KARAKTER_BARIS)
    total_baris = len(daftar_baris)
    total_bagian = math.ceil(total_baris / MAKS_BARIS_PER_GAMBAR)

    try:
        if file_path.endswith(".blade.php") or file_path.endswith(".php"):
            lexer = PhpLexer(startinline=True)
        else:
            lexer = get_lexer_for_filename(file_path)
    except Exception:
        lexer = TextLexer()

    clean_path = file_path.replace("\\", "/")

    # Judul heading di Word
    heading = doc.add_paragraph()
    run = heading.add_run(f"File: {clean_path}")
    run.bold = True
    run.font.size = Pt(11)

    for indeks_bagian in range(total_bagian):
        mulai = indeks_bagian * MAKS_BARIS_PER_GAMBAR
        selesai = mulai + MAKS_BARIS_PER_GAMBAR
        potongan_kode = "\n".join(daftar_baris[mulai:selesai])

        baris_awal = mulai + 1

        if total_bagian > 1:
            label_header = f"{clean_path}  (Bagian {indeks_bagian + 1}/{total_bagian})"
        else:
            label_header = clean_path

        img_stream = render_bagian_gambar(potongan_kode, lexer, baris_awal, label_header)
        doc.add_picture(img_stream, width=LEBAR_GAMBAR_DI_WORD)

        if indeks_bagian < total_bagian - 1:
            doc.add_page_break()

    doc.add_paragraph("")
    print(f"[OK] {clean_path} ({total_bagian} bagian)")


# ==========================================
# JALANKAN PEMINDAIAN SELURUH PROYEK
# ==========================================
if __name__ == "__main__":
    print("Memulai proses screenshot Tema Terang (HD) ke Word...\n")
    jumlah_file = 0

    for root, dirs, files in os.walk("."):
        dirs[:] = sorted([d for d in dirs if d not in FOLDER_DIABAIKAN])

        for file in sorted(files):
            if root == "." and file in ("artisan", "server.php"):
                continue

            if file.endswith(EKSTENSI_TARGET):
                clean_full_path = os.path.relpath(os.path.join(root, file), ".")
                try:
                    proses_file_ke_word(clean_full_path)
                    jumlah_file += 1
                except Exception as e:
                    print(f"[GAGAL] {clean_full_path}: {e}")

    doc.save(NAMA_FILE_WORD)
    print(f"\nSelesai! Total {jumlah_file} file tersimpan ke '{NAMA_FILE_WORD}'.")