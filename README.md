# SPK Metode AHP — Versi DEMO (Free)

Contoh aplikasi Sistem Pendukung Keputusan (SPK) dengan metode **Analytical Hierarchy
Process (AHP)**, dibuat dengan **PHP Native + MySQL**. Studi kasus: **Pemilihan Ponsel Terbaik**.

> ⚠️ Ini adalah **versi demo** dengan fitur terbatas.
> Untuk versi full / custom sesuai judul skripsi kamu, hubungi **SUKIDEV** — WA **0812-2737-4124**.

## Cara Instalasi (XAMPP)
1. Copy folder `spk-ahp-demo` ke `C:\xampp\htdocs\`
2. Jalankan **Apache** dan **MySQL** di XAMPP Control Panel
3. Buka `http://localhost/phpmyadmin` → tab **Import** → pilih file `database.sql` → **Go**
4. Buka `http://localhost/spk-ahp-demo`
5. Login: **admin** / **admin**

Jika user/password MySQL kamu berbeda, ubah di `config.php`. Butuh PHP 7.4 atau lebih baru.

## Fitur Versi Demo
- Login admin
- Data kriteria (maks. 3) & alternatif (maks. 3) — tambah & hapus
- Perbandingan berpasangan kriteria (skala Saaty 1–9)
- Perbandingan alternatif per kriteria
- Uji konsistensi otomatis (λmax, CI, RI, CR)
- Perhitungan AHP langkah demi langkah + hasil perangkingan

## Fitur Terkunci 🔒 (Versi Full)
Edit data, import Excel, cetak laporan PDF, export Excel, grafik,
manajemen user multi level, riwayat per periode, tanpa watermark, studi kasus sesuai skripsi.

## Rumus AHP
- Prioritas: normalisasi kolom matriks perbandingan, lalu rata-rata tiap baris
- Konsistensi: `CI = (λmax − n) / (n − 1)`, `CR = CI / RI` → valid jika **CR ≤ 0,1**
- Sintesis: `Skor_i = Σ (bobot kriteria × prioritas alternatif)` → skor terbesar = terbaik

---
© SUKIDEV — Jasa Pembuatan Website & Program Skripsi · WA 0812-2737-4124
