# Panduan instalasi NutriPakar

NutriPakar adalah sistem pakar edukatif untuk menghitung BMI, BMR, TDEE, target nutrisi, dan rekomendasi menu harian untuk program bulking, cutting, atau maintenance. Aplikasi memakai PHP, MySQL, session PHP, dan Tailwind CSS melalui CDN.

## Persiapan

Pasang XAMPP dan Visual Studio Code. Jalankan Apache serta MySQL dari XAMPP Control Panel.

## Struktur proyek

Salin seluruh isi proyek ke folder `C:\xampp\htdocs\sistem-pakar-nutrisi`.

```text
sistem-pakar-nutrisi/
├── index.php                 # Beranda
├── kalkulator.php            # Form data pengguna
├── process.php               # Proses POST dan perhitungan
├── dasbor.php                # Hasil konsultasi dari session
├── panduan.php               # Cara penggunaan
├── logout.php                # Menghapus hasil session
├── layout.php                # Header, navigasi, footer, modal metode
├── db.php                    # Koneksi PDO MySQL
├── expert_system.php         # BMI, BMR, TDEE, dan forward chaining
├── ganti_makanan.php         # Daftar dan simpan makanan pengganti
├── assets/
│   └── logo-nutripakar.svg   # Logo situs
├── dataset_makanan.sql       # Database dan dataset makanan
└── PANDUAN_INSTALASI.md
```

## Impor database

Buka `http://localhost/phpmyadmin`. Pilih tab **Import**, lalu pilih file `dataset_makanan.sql` dari folder proyek. Klik **Import/Go**.

Impor ini membuat database `db_sistem_pakar` dan tabel `makanan`. Dataset terbaru berisi komponen menu terpisah, misalnya sumber karbohidrat, protein, sayur/buah, dan pelengkap. Jika sebelumnya pernah mengimpor versi dataset lama, impor ulang file terbaru agar struktur tabel sesuai.

## Konfigurasi koneksi

Buka `db.php`. Konfigurasi default XAMPP:

```php
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';
$db_name = 'db_sistem_pakar';
```

Jika password MySQL `root` berubah, sesuaikan nilai `$db_pass`.

## Menjalankan aplikasi

Buka:

```text
http://localhost/sistem-pakar-nutrisi/
```

Alur aplikasi:

```text
Beranda → Kalkulator → process.php → Dasbor
```

Di halaman Kalkulator, isi jenis kelamin, umur, tinggi, berat, aktivitas, tujuan program, lalu pilih opsi vegetarian jika diperlukan. Tombol hitung mengirim data dengan POST. `process.php` menghitung BMI, BMR, TDEE, target nutrisi, dan rekomendasi menu menggunakan forward chaining. Hasil disimpan sementara dalam PHP session lalu ditampilkan di Dasbor.

## Menghapus hasil

Pilih **Hapus sesi** di navigasi saat hasil konsultasi tersedia. Hasil dan input sementara akan hilang, lalu aplikasi kembali ke Kalkulator.

## Mengedit dataset makanan

Buka `http://localhost/phpmyadmin`, lalu pilih database `db_sistem_pakar` dan tabel `makanan`. Tambah atau ubah baris data melalui tab **Insert** atau **Edit**.

Pastikan nilai kolom tetap valid:

- `kategori`: `Sarapan`, `Makan Siang`, `Makan Malam`, atau `Camilan`.
- `tipe_sumber`: `Karbohidrat`, `Protein`, `Sayur/Buah`, atau `Pelengkap`.
- `halal`: `1` untuk bisa dipilih sistem.
- `vegetarian`: `1` agar bisa dipilih ketika opsi vegetarian diaktifkan.

Gunakan angka kalori, protein, karbohidrat, dan lemak per porsi standar secara konsisten. Data dataset awal bersifat contoh edukatif; verifikasi kandungan gizi sebelum digunakan untuk keputusan nyata.

## Metode dan logo

Tombol **Metode** di halaman Kalkulator dan Dasbor membuka popup rumus. BMR memakai persamaan Mifflin–St Jeor. TDEE memakai BMR dikalikan faktor aktivitas. Target kalori menyesuaikan bulking, cutting, atau maintenance. Popup juga menautkan sumber PubMed dan NCBI.

Logo NutriPakar tampil di navigasi, footer, dan beranda dari file `assets/logo-nutripakar.png`.

## Catatan

Perhitungan memakai persamaan Mifflin-St Jeor dan faktor aktivitas. Output adalah estimasi edukatif, bukan diagnosis atau pengganti konsultasi dokter maupun dietisien. Tailwind CSS dan font dimuat dari CDN, sehingga koneksi internet diperlukan agar tampilan lengkap muncul.
