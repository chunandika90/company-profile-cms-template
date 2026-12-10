# Variasi website 3D interaktif + CMS yang nyambung

Catatan ide untuk proyek berikutnya dan bahan portofolio. Semua variasi memakai resep yang sama dengan template ini (CLAUDE-BRAIN.md bagian 5): figur isometrik dihitung di PHP, WebGL mentah hanya untuk logo, CSS 3D untuk panel, tanpa library.

Status tiap variasi ditulis jujur:

- **Ada di template**: sudah jalan di repo ini.
- **Pernah dibuat**: sudah jalan di proyek klien (sekolah), belum dipindah ke template.
- **Ide**: belum dibuat sama sekali.

## Pola yang membuat website dan CMS "nyambung"

Satu fungsi PHP di `web/shared/office.php` menggambar figurnya, dipanggil dari dua tempat:

```php
office_svg();                                                   // website: dekoratif, motion.js menghubungkannya ke panel
office_svg('cms', office_states(filled_keys()), $partsSaved);   // CMS: tiap benda tautan ke kolomnya, berwarna sesuai status
```

Tiap bagian isi (`CONTENT_SCHEMA`) punya satu benda di figur. Hubungannya selalu tiga:

1. **Website**: menyorot atau mengklik benda membuka isinya, dan sebaliknya.
2. **Form CMS**: field yang sedang diedit menyalakan bendanya di figur kecil, jadi admin tahu teks itu muncul di mana.
3. **Dasbor CMS**: benda yang isinya sudah lengkap berwarna penuh, yang masih default tampil garis putus-putus. Progres isi jadi gambar, bukan cuma angka.

Saat disimpan, benda yang berubah naik sedikit dan menyala warna pasir satu kali (1,1 dtk), lalu kembali ke warna statusnya. Kalau `prefers-reduced-motion`, gerak dan transisi jadi 0,01 ms, jadi yang terlihat hanya warna akhirnya.

Ketiganya sudah ada di template untuk variasi 1. `office.php` 5,2 KB (2,1 KB gzip), `cms.js` 1,2 KB (0,6 KB gzip), tanpa library.

## Variasi

### 1. Kantor isometrik — jasa, konsultan, agensi

Status: **Ada di template** (`web/shared/office.php`).

- Benda: papan nama = Umum, atap = Bagian atas, lantai = Tentang, ruang 01–03 = Layanan 1–3, pintu = Kontak.
- Website: panel layanan ↔ ruang: buka panel, ruangnya menyala dan atap terangkat.
- Form CMS: di CMS atap selalu terangkat supaya semua ruang terlihat. Kolom yang difokus menyalakan bendanya; klik benda membawa ke kolomnya.
- Dasbor CMS: gambar yang sama dengan status lengkap / sebagian / masih teks contoh, tiap benda menaut ke form.
- Tambahan yang masuk akal: jumlah ruang mengikuti jumlah layanan di CMS (sekarang tetap 3).

### 2. Gedung sekolah + halaman kegiatan — pendidikan, kursus, daycare

Status: **Pernah dibuat** (gedung 4 ruang per program, halaman dengan bendera, bus, kolam, panggung, pohon; ukuran di CLAUDE-BRAIN bagian 5).

- Website: ruang per program, benda di halaman per jenis kegiatan galeri. Foto disorot → bendanya bergerak (bendera naik, bus jalan).
- CMS: upload foto dengan kategori kegiatan → benda kategori itu muncul di halaman. Kategori tanpa foto tidak digambar.

### 3. Rak toko — UMKM, retail, katalog produk

Status: **Ide**.

- Website: rak isometrik, satu rak per kategori, kotak di rak = produk. Klik kotak → kartu produk. Kotak yang disorot maju sedikit dari rak.
- CMS: tambah produk → kotak baru masuk ke raknya. Produk ditandai habis → kotak jadi garis kosong. Dasbor: rak yang paling penuh dan paling kosong.
- Perlu: tabel produk (belum ada di template, sekarang isi hanya blok teks).

### 4. Jalur produksi — pabrik, katering, percetakan, logistik

Status: **Ide**.

- Website: konveyor isometrik dengan mesin per tahap. Barang bergerak dari tahap ke tahap saat bagian itu terlihat di layar; klik mesin → penjelasan tahap.
- CMS: daftar tahap yang urutannya bisa digeser; urutan mesin di konveyor ikut. Tambah tahap = tambah mesin.
- Reduced motion: barang diam di tiap tahap, tidak bergerak di konveyor.

### 5. Blok kota per cabang — properti, franchise, klinik dengan banyak cabang

Status: **Ide**.

- Website: petak kota isometrik, satu gedung per cabang, tinggi gedung tetap (bukan data palsu). Klik gedung → alamat, jam buka, tombol peta.
- CMS: tambah cabang → gedung "naik" dari tanah (tinggi 0 → penuh, 0,6 dtk). Cabang ditutup sementara → lampu jendela mati.

### 6. Lini masa tangga — perusahaan dengan sejarah panjang, yayasan

Status: **Ide** (tangga perkembangan di proyek sekolah bisa jadi dasarnya).

- Website: anak tangga isometrik per tahun, logo 3D berdiri di anak tangga tahun yang dipilih dan pindah dengan easing saat tahun diklik.
- CMS: tambah tahun → anak tangga baru di ujung. Dasbor: tahun tanpa foto ditandai.

### 7. Meja kafe — restoran, kafe, bakery

Status: **Ide**.

- Website: denah kafe isometrik, meja = kategori menu (kopi, makanan, kue). Klik meja → menu kategori itu di atas meja. Jam buka dari CMS menyalakan atau mematikan lampu kafe sesuai jam sekarang.
- CMS: menu per kategori, harga, tanda "habis hari ini" yang membuat piring di meja kosong.

## Untuk portofolio

Per variasi yang sudah jadi, siapkan:

- Klip 10–15 detik: sorot panel → benda bergerak, lalu edit di CMS → website berubah. Rekam juga versi reduced motion, karena itu jarang ada di portofolio orang lain.
- Angka yang diukur sendiri, bukan perkiraan: ukuran JS dan SVG (raw/gzip), jumlah request, tampil tanpa JavaScript atau tidak.
- Satu kalimat masalah klien dan bagaimana figurnya menjawab (contoh: admin sekolah tidak tahu teks yang diedit muncul di mana → ruang menyala di figur CMS).
- Nama klien dan data asli hanya kalau klien mengizinkan. Kalau tidak, pakai isi contoh dari template ini.

Urutan yang paling murah untuk dibuat berikutnya: jumlah ruang mengikuti jumlah layanan di CMS (variasi 1), lalu memindahkan gedung sekolah (variasi 2) ke pola `office_svg()` yang sama.
