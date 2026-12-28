# Step Station

Aplikasi web toko sepatu untuk proyek UAS Pemrograman Web Bisnis. Dibuat dengan CodeIgniter 3, PHP 8.1, dan MySQL memakai pola MVC.

Repo kelompok: https://github.com/stepstation/stepstation

## Identitas kelompok

| Nama | NIM | Peran |
| --- | --- | --- |
| Agus Tri Tugiman | 2422500014 | Ketua |
| Andreas | 2422500001 | Anggota |
| Antonius | 2422500002 | Anggota |
| Nicky Calvindo | 2422500022 | Anggota |

## Konsep aplikasi

- Nama toko: Step Station
- Jenis usaha: E-Commerce Penjualan Sepatu
- Target pelanggan: Pecinta sepatu kasual dan olahraga
- Identitas warna: #458CC8 (biru terang) dan #FFFFFF (putih)

Produk yang dijual ada 9 sepatu dalam 3 kategori:

| Kategori | Produk |
| --- | --- |
| Sneakers Kasual | Nike Air Force 1 '07 White, Adidas Samba OG White Black, New Balance 530 White Silver |
| Sepatu Running | Nike Pegasus 41, Adidas Ultraboost Light, ASICS Gel-Kayano 31 |
| Klasik & Lifestyle | Puma Speedcat OG Black White, Converse Chuck Taylor All Star Low Black, Puma Suede Classic XXI Black White |

## Fitur wajib

Client Zone:

- Register, login, logout, dan profil pelanggan
- Katalog per kategori dan detail sepatu (nama, deskripsi, harga, foto, stok)
- Keranjang: tambah, ubah jumlah, hapus, dan hitung total
- Checkout: membuat pesanan dan detail pesanan, stok berkurang, dan ditolak jika stok tidak cukup
- Pembayaran: unggah bukti JPG, JPEG, PNG, atau PDF maksimal 2 MB per pesanan. Status menjadi Bayar dan bukti tidak bisa diunggah ulang.
- Histori pesanan: status pembayaran, lalu ekspedisi, no. resi, dan tanggal kirim setelah pesanan dibayar

Admin Zone:

- Login admin dan dashboard jumlah produk, pelanggan, dan pesanan
- Kelola kategori dan produk (tambah, ubah, hapus, tampil) serta lihat data pelanggan
- Daftar pesanan: item, total, dan badge status bayar dan kirim. Tombol kirim hanya tampil untuk pesanan berstatus Bayar.
- Cetak struk per pesanan
- Input dan ubah pengiriman, lihat data kirim, dan cetak surat jalan
- Laporan penjualan per periode: filter tanggal, tabel hasil, grand total, dan cetak. Laporan menghitung pesanan berstatus Bayar.

## Fitur tambahan

- Pencarian dan filter katalog: cari nama sepatu, pilih kategori, batasi harga minimum dan maksimum, dan urutkan dari harga termurah atau termahal.
- Galeri multi-gambar ber-slider: satu sepatu punya satu foto utama dan maksimal dua foto tambahan di tabel `produk_gambar`. Di halaman detail, foto berganti lewat tombol geser kiri-kanan atau foto kecil di bawahnya. Foto dikelola dari form produk di Admin Zone.

## Tabel dan relasi

Database `db_stepstation` berisi 11 tabel dengan 10 foreign key.

| Tabel | Isi | Foreign key |
| --- | --- | --- |
| `admin` | akun pengelola | tidak ada |
| `pelanggan` | akun pelanggan | tidak ada |
| `kategori` | kategori sepatu | tidak ada |
| `produk` | data sepatu, harga, dan stok | `kategori_id` ke `kategori.id_kategori` |
| `produk_gambar` | foto sepatu | `produk_id` ke `produk.id_produk` |
| `keranjang` | satu keranjang per pelanggan | `pelanggan_id` ke `pelanggan.id_pelanggan` |
| `keranjang_produk` | isi keranjang | `keranjang_id` ke `keranjang.id_keranjang`, `produk_id` ke `produk.id_produk` |
| `pesanan` | pesanan dan alamat kirim | `pelanggan_id` ke `pelanggan.id_pelanggan` |
| `pesanan_produk` | isi pesanan dan harga saat dibeli | `pesanan_id` ke `pesanan.id_pesanan`, `produk_id` ke `produk.id_produk` |
| `pembayaran` | satu pembayaran per pesanan | `pesanan_id` ke `pesanan.id_pesanan` |
| `pengiriman` | satu pengiriman per pesanan | `pesanan_id` ke `pesanan.id_pesanan` |

## Cara menjalankan di XAMPP

1. Clone repo ke folder htdocs. Lewati langkah ini jika folder `C:\xampp\htdocs\stepstation` sudah ada.

   ```
   git clone https://github.com/stepstation/stepstation.git C:\xampp\htdocs\stepstation
   ```

2. Nyalakan Apache dan MySQL di XAMPP Control Panel.
3. Buka http://localhost/phpmyadmin, lalu buat database kosong bernama `db_stepstation`.
4. Pilih database itu, buka menu Import, lalu impor file `database/db_stepstation.sql`.
5. Buka http://localhost/stepstation/ untuk toko dan http://localhost/stepstation/admin untuk admin.

Nama folder boleh diganti karena alamat aplikasi mengikuti nama foldernya. Koneksi database memakai user `root` tanpa password dan bisa diubah di `application/config/database.php`.

Akun demo:

| Peran | Login | Password |
| --- | --- | --- |
| Admin | admin | admin |
| Pelanggan | pelanggan@gmail.com | pelanggan |

## Pembagian tugas

| Anggota | Bagian |
| --- | --- |
| Nicky Calvindo | Database, tampilan client zone, katalog, fitur tambahan |
| Andreas | Register, login pelanggan, keranjang, checkout |
| Antonius | Pembayaran, upload bukti bayar, histori pesanan |
| Agus Tri Tugiman | Panel admin (dashboard, master data, pesanan, pengiriman, laporan) |

## Link Video Penjelasan

[isi link Google Drive]

## Sumber kode yang dipakai ulang

- CodeIgniter 3.1.13 sebagai framework
- AdminLTE 3.2.0 untuk Admin Zone, beserta jQuery 3.6.0, Bootstrap 4.6.1, dan Font Awesome Free 5.15.4 yang dipakainya
- Bootstrap 5.3.3 untuk Client Zone
- Pola materi PWB pertemuan 1-14 untuk struktur MVC, dengan perombakan total pada Client Zone

## Kendala yang dihadapi

- Ukuran asli foto sepatu berbeda-beda sehingga sebagian sepatu terpotong di katalog. Foto sekarang ditampilkan utuh di dalam kotak persegi.
- Struk, surat jalan, dan laporan tercetak terlalu kecil karena gaya cetak AdminLTE memakai ukuran kertas A3. Ukuran cetak diatur ulang ke A4 portrait.
- Tombol Ubah dan Hapus di keranjang terpotong pada layar ponsel. Isi keranjang sekarang disusun bertumpuk di layar kecil.
- Alamat aplikasi awalnya terikat pada satu nama folder. Alamat sekarang dibaca otomatis dari folder tempat aplikasi berjalan.
