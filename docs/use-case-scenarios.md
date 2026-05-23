# Use Case Skenario — Sistem CAKRA.ID

Dokumen ini berisi **Use Case Skenario** untuk sistem CAKRA.ID, mengikuti format dari Praktikum 3 Use Case Diagram (Tabel 2 — Format Skenario Use Case).

Setiap skenario menjelaskan alur jalannya proses dari sisi **Aktor** dan **Sistem**, terdiri dari:
- **Skenario Normal** — alur jika sistem berjalan tanpa error
- **Skenario Alternatif** — alur jika sistem mengalami error atau kondisi tidak normal

Skenario inilah yang nanti menjadi landasan pembuatan **Sequence Diagram**.

---

## Pendefinisian Aktor

| Aktor | Deskripsi |
|---|---|
| **Admin (Petugas Desa)** | Pengguna utama sistem; staf desa yang bertanggung jawab mengelola arsip dinamis, petugas, dan laporan. Mengakses sistem dengan kredensial email + password. |
| **Sistem CAKRA.ID** | Aktor non-manusia yang mewakili task otomatis yang dijalankan sistem (hitung lifecycle, promosi kategori, generate nomor arsip). |

---

## Pendefinisian Use Case

Daftar lengkap 28 use case (diawali kata kerja sesuai konvensi UML):

### Autentikasi
| Kode | Use Case | Deskripsi Singkat |
|---|---|---|
| UC01 | Login | Admin masuk ke sistem dengan email & password |
| UC02 | Logout | Admin keluar dari sistem |

### Manajemen Arsip
| Kode | Use Case | Deskripsi Singkat |
|---|---|---|
| UC03 | Menambah Arsip | Menyimpan record arsip baru ke database |
| UC04 | Mengunggah Berkas Arsip | Melampirkan file PDF/gambar/dokumen (*extends* Menambah Arsip) |
| UC05 | Melihat Daftar Arsip | Menampilkan tabel arsip dengan paginasi |
| UC06 | Mencari Arsip | Pencarian berdasarkan nomor, jenis, atau pemohon (*extends* Melihat Daftar) |
| UC07 | Menyaring Arsip | Filter berdasarkan kategori atau tahun (*extends* Melihat Daftar) |
| UC08 | Mengurutkan Tabel Arsip | Sortir kolom asc/desc (*extends* Melihat Daftar) |
| UC09 | Melihat Detail Arsip | Menampilkan detail lengkap satu arsip |
| UC10 | Mengunduh Berkas Arsip | Mengunduh file lampiran arsip |
| UC11 | Menghapus Arsip | Menghapus arsip + file dari storage |

### Manajemen Petugas
| Kode | Use Case | Deskripsi Singkat |
|---|---|---|
| UC12 | Menambah Petugas | Mendaftarkan petugas baru |
| UC13 | Mengubah Petugas | Mengedit data petugas |
| UC14 | Menghapus Petugas | Menghapus petugas dari daftar |
| UC15 | Melihat Daftar Petugas | Menampilkan tabel petugas |

### Statistik & Laporan
| Kode | Use Case | Deskripsi Singkat |
|---|---|---|
| UC16 | Melihat Dasbor Statistik | Lihat statistik agregat di dasbor |
| UC17 | Melihat Laporan Tahunan | Pilih tahun & lihat statistik tahun tsb |
| UC18 | Memilih Bulan untuk Top Surat | Klik bulan di chart utk lihat top 5 jenis surat (*extends*) |
| UC19 | Mengekspor Laporan CSV | Unduh data arsip tahun X sebagai CSV (*extends*) |
| UC20 | Mengekspor Laporan PDF | Cetak/unduh PDF laporan tahun X (*extends*) |

### Profil & Pengaturan
| Kode | Use Case | Deskripsi Singkat |
|---|---|---|
| UC21 | Mengubah Profil | Edit nama & email user |
| UC22 | Menghapus Akun | Hapus akun sendiri (irreversible) |
| UC23 | Mengubah Tampilan | Ubah preferensi tema (light/dark/system) |
| UC24 | Melihat Panduan Kategori | Halaman info aturan retensi arsip |

### Otomatisasi Sistem (Aktor: Sistem)
| Kode | Use Case | Deskripsi Singkat |
|---|---|---|
| UC25 | Menghitung Tanggal Lifecycle | Hitung `aktif_until` & `inaktif_until` saat arsip dibuat |
| UC26 | Mempromosikan Kategori Otomatis | Ubah kategori Aktif → Inaktif jika lewat 2 tahun |
| UC27 | Menghasilkan Nomor Arsip | Generate format `ARK/YYYY/DS-NNN` otomatis |
| UC28 | Menghitung Status Lifecycle | Hitung label Aktif/Inaktif/Kadaluarsa dari tanggal |

---

## Skenario Use Case (Tahap 4)

Berikut skenario detail untuk **7 use case utama**. Use case lain mengikuti pola yang sama.

---

### UC01 — Login

| | |
|---|---|
| **Nama Use Case** | Login |
| **Aktor** | Admin (Petugas Desa) |
| **Deskripsi** | Admin masuk ke sistem dengan kredensial yang valid |
| **Kondisi Awal** | Admin belum terotentikasi; berada di halaman login |
| **Kondisi Akhir** | Admin terotentikasi & redirect ke Dasbor |

**Skenario Normal:**

| Aktor | Sistem |
|---|---|
| 1. Membuka halaman `/login` | |
| | 2. Menampilkan form email & password |
| 3. Mengisi email & password lalu submit | |
| | 4. Memvalidasi kredensial ke tabel `users` |
| | 5. Membuat sesi & cookie |
| | 6. Redirect ke `/dashboard` |
| 7. Melihat halaman dasbor | |

**Skenario Alternatif A1 — Kredensial salah:**

| Aktor | Sistem |
|---|---|
| 3. Submit email/password salah | |
| | 4. Validasi gagal |
| | 5. Menampilkan pesan "Email atau password salah" |
| | 6. Tetap di halaman login |

**Skenario Alternatif A2 — Email kosong:**

| Aktor | Sistem |
|---|---|
| 3. Submit form dengan field email kosong | |
| | 4. Validasi `required` gagal di sisi browser & server |
| | 5. Menampilkan pesan "Email wajib diisi" |

---

### UC03 — Menambah Arsip

| | |
|---|---|
| **Nama Use Case** | Menambah Arsip |
| **Aktor** | Admin (Petugas Desa) |
| **Deskripsi** | Admin membuat record arsip baru dengan opsi upload berkas |
| **Kondisi Awal** | Admin sudah login; berada di halaman daftar arsip |
| **Kondisi Akhir** | Arsip tersimpan di DB; user diarahkan ke halaman detail arsip |

**Skenario Normal:**

| Aktor | Sistem |
|---|---|
| 1. Klik tombol "Tambah Arsip" | |
| | 2. Menampilkan form dengan nomor arsip auto-generated (UC27) |
| 3. Mengisi: jenis, kategori, data pemohon, petugas, tanggal | |
| 4. (Opsional) Mengunggah berkas (UC04) | |
| 5. Klik "Simpan Arsip" | |
| | 6. Memvalidasi semua field required |
| | 7. Menghitung `aktif_until` & `inaktif_until` (UC25) |
| | 8. Menyimpan record ke tabel `arsips` |
| | 9. Menyimpan file ke `storage/app/public/arsip/` (jika ada) |
| | 10. Redirect ke `/arsip/{id}` dengan flash "berhasil disimpan" |
| 11. Melihat halaman detail arsip | |

**Skenario Alternatif A1 — Validasi gagal:**

| Aktor | Sistem |
|---|---|
| 5. Submit form dengan field required kosong | |
| | 6. Validasi gagal |
| | 7. Kembalikan ke form dengan pesan error per field |
| | 8. Field yang sudah diisi tetap dipertahankan |

**Skenario Alternatif A2 — Nomor arsip duplikat:**

| Aktor | Sistem |
|---|---|
| 5. Submit dengan nomor arsip manual yang sudah ada | |
| | 6. Validasi `unique:arsips,nomor_arsip` gagal |
| | 7. Pesan error: "Nomor arsip sudah digunakan" |

**Skenario Alternatif A3 — File terlalu besar:**

| Aktor | Sistem |
|---|---|
| 4. Upload file > 10MB | |
| | 6. Validasi `max:10240` gagal |
| | 7. Pesan error: "Ukuran file maksimal 10 MB" |

---

### UC09 — Melihat Detail Arsip

| | |
|---|---|
| **Nama Use Case** | Melihat Detail Arsip |
| **Aktor** | Admin (Petugas Desa) |
| **Deskripsi** | Menampilkan informasi lengkap satu arsip; otomatis memperbarui kategori jika lewat batas |
| **Kondisi Awal** | Admin login; berada di daftar arsip |
| **Kondisi Akhir** | Halaman detail arsip tampil; kategori di DB terupdate jika perlu |

**Skenario Normal:**

| Aktor | Sistem |
|---|---|
| 1. Klik tombol "Detail" pada baris arsip | |
| | 2. GET `/arsip/{id}` |
| | 3. Mengambil record arsip dari DB |
| | 4. Menjalankan `refreshKategori()` (UC26) → cek apakah `aktif_until < today` |
| | 5. Jika ya, update kategori → "Arsip Inaktif" & simpan |
| | 6. Mengembalikan render halaman detail |
| 7. Melihat semua field arsip + tombol Unduh & Hapus | |

**Skenario Alternatif A1 — Arsip tidak ditemukan:**

| Aktor | Sistem |
|---|---|
| 1. Akses URL `/arsip/{id}` dengan ID tidak valid | |
| | 2. Model binding gagal |
| | 3. Tampilkan halaman 404 |

---

### UC11 — Menghapus Arsip

| | |
|---|---|
| **Nama Use Case** | Menghapus Arsip |
| **Aktor** | Admin (Petugas Desa) |
| **Deskripsi** | Menghapus arsip dari DB beserta file lampirannya |
| **Kondisi Awal** | Admin login; berada di halaman detail arsip |
| **Kondisi Akhir** | Arsip terhapus dari DB; file fisik terhapus dari storage |

**Skenario Normal:**

| Aktor | Sistem |
|---|---|
| 1. Klik tombol "Hapus Arsip" | |
| | 2. Menampilkan dialog konfirmasi browser |
| 3. Klik "OK" untuk konfirmasi | |
| | 4. DELETE `/arsip/{id}` |
| | 5. Menghapus file `file_path` dari `storage/public` |
| | 6. Menghapus record dari tabel `arsips` |
| | 7. Redirect ke `/arsip` dengan flash "telah dihapus" |
| 8. Melihat daftar arsip tanpa arsip tsb | |

**Skenario Alternatif A1 — User batal:**

| Aktor | Sistem |
|---|---|
| 3. Klik "Cancel" pada dialog | |
| | 4. Tidak ada aksi; tetap di halaman detail |

---

### UC17 — Melihat Laporan Tahunan

| | |
|---|---|
| **Nama Use Case** | Melihat Laporan Tahunan |
| **Aktor** | Admin (Petugas Desa) |
| **Deskripsi** | Melihat statistik arsip pada tahun yang dipilih |
| **Kondisi Awal** | Admin login |
| **Kondisi Akhir** | Halaman statistik tahun X tampil |

**Skenario Normal:**

| Aktor | Sistem |
|---|---|
| 1. Klik menu "Statistik & Laporan" di sidebar | |
| | 2. GET `/laporan` (default tahun = sekarang) |
| | 3. Hitung ringkasan, monthly chart, perKategori, topSurat per bulan |
| | 4. Render halaman dengan data tahun default |
| 5. (Opsional) Pilih tahun lain di dropdown | |
| | 6. GET `/laporan?tahun=X` |
| | 7. Render ulang dengan data tahun X |

**Skenario Alternatif A1 — Tahun tanpa data:**

| Aktor | Sistem |
|---|---|
| 5. Pilih tahun yang belum ada arsipnya | |
| | 6. Semua metrik = 0; chart bar kosong; tabel "Belum ada data" |

---

### UC19 — Mengekspor Laporan CSV

| | |
|---|---|
| **Nama Use Case** | Mengekspor Laporan CSV |
| **Aktor** | Admin (Petugas Desa) |
| **Deskripsi** | Mengunduh daftar arsip tahun X sebagai file CSV |
| **Kondisi Awal** | Admin berada di halaman laporan tahunan |
| **Kondisi Akhir** | File `laporan-arsip-{tahun}.csv` ter-download |

**Skenario Normal:**

| Aktor | Sistem |
|---|---|
| 1. Klik tombol "Unduh Excel (CSV)" | |
| | 2. GET `/laporan/export/csv?tahun=X` |
| | 3. Ambil semua arsip tahun X dari DB |
| | 4. Stream CSV dengan UTF-8 BOM (kompatibel Excel) |
| | 5. Set header `Content-Disposition: attachment` |
| 6. Browser otomatis menyimpan file CSV | |

**Skenario Alternatif A1 — Tidak ada data:**

| Aktor | Sistem |
|---|---|
| 1. Export tahun yang kosong | |
| | 2. CSV hanya berisi header tanpa baris data |

---

### UC12 — Menambah Petugas

| | |
|---|---|
| **Nama Use Case** | Menambah Petugas |
| **Aktor** | Admin (Petugas Desa) |
| **Deskripsi** | Mendaftarkan petugas baru yang akan tampil di dropdown saat input arsip |
| **Kondisi Awal** | Admin login; di halaman daftar petugas |
| **Kondisi Akhir** | Petugas baru tersimpan di DB; tampil di daftar |

**Skenario Normal:**

| Aktor | Sistem |
|---|---|
| 1. Klik tombol "Tambah Petugas" | |
| | 2. Menampilkan form (nama, jabatan, telepon, email, status aktif) |
| 3. Mengisi nama (required) + field lain (opsional) | |
| 4. Centang "Aktif" jika petugas masih bertugas | |
| 5. Klik "Simpan" | |
| | 6. Validasi field |
| | 7. Simpan ke tabel `petugas` |
| | 8. Redirect ke `/petugas` dengan flash sukses |
| 9. Melihat petugas baru di daftar | |

**Skenario Alternatif A1 — Nama kosong:**

| Aktor | Sistem |
|---|---|
| 5. Submit dengan nama kosong | |
| | 6. Validasi `required` gagal |
| | 7. Pesan: "Nama wajib diisi" |

---

## Catatan Penting

1. **Autentikasi disederhanakan** — Sistem CAKRA.ID hanya memakai **Login + Logout**. Fitur Reset Password, Verifikasi Email, 2FA, dan Ganti Password tidak digunakan di sistem ini.
2. **Tidak ada Role-Based Access Control** — semua use case Admin dapat diakses oleh semua user terotentikasi.
3. **Skenario UC25–UC28** (Otomatisasi Sistem) tidak ditampilkan karena tidak melibatkan interaksi user — proses internal dipicu oleh use case lain via `<<include>>`.
4. **Sequence Diagram** untuk setiap skenario di atas akan dibuat pada praktikum berikutnya.

---

## Referensi
- Diagram: [diagrams/usecase.puml](diagrams/usecase.puml)
- Sumber metodologi: Praktikum 3 — Use Case Diagram (Tabel 2: Format Skenario Use Case)
