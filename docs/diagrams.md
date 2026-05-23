# Diagram Sistem CAKRA.ID

Dokumen ini berisi tiga diagram utama untuk sistem **CAKRA.ID** (Ceweng Arsip Kelola Rapi dan Amanah) — sistem kearsipan dinamis Desa Ceweng, Kec. Diwek, Kab. Jombang.

| # | Diagram | Format | File Sumber |
|---|---|---|---|
| 1 | Flowchart — Alur Sistem | Mermaid | [diagrams/flowchart.mmd](diagrams/flowchart.mmd) |
| 2 | Context Diagram (DFD Level 0) | PlantUML | [diagrams/context.puml](diagrams/context.puml) |
| 3 | Use Case Diagram (UML) | PlantUML | [diagrams/usecase.puml](diagrams/usecase.puml) |

**Cara melihat:**
- **Mermaid** (Flowchart) → GitHub auto-render, atau VSCode ekstensi *Markdown Preview Mermaid Support*
- **PlantUML** (Context & Use Case) → VSCode ekstensi *PlantUML* (`Alt+D`), IntelliJ plugin, atau paste ke [plantuml.com/plantuml](https://www.plantuml.com/plantuml/uml/)

---

## 1. Flowchart — Alur Sistem CAKRA.ID

Menggambarkan alur lengkap dari user membuka aplikasi sampai melakukan operasi utama (arsip, petugas, laporan).

```mermaid
flowchart TD
    Start([Pengguna buka aplikasi]) --> AuthCheck{Sudah login}
    AuthCheck -->|Tidak| Login[Halaman Login]
    Login --> Submit[Submit email dan password]
    Submit --> Verify{Valid}
    Verify -->|Tidak| Login
    Verify -->|Ya dengan 2FA| TwoFA[Halaman 2FA Challenge]
    TwoFA --> TwoFAVerify{Kode benar}
    TwoFAVerify -->|Tidak| TwoFA
    TwoFAVerify -->|Ya| Dashboard
    Verify -->|Ya tanpa 2FA| Dashboard
    AuthCheck -->|Ya| Dashboard[Dasbor Beranda]

    Dashboard --> Pilihan{Pilih Menu}

    Pilihan -->|Arsip| ArsipList[Daftar Arsip]
    ArsipList --> ArsipAksi{Aksi}
    ArsipAksi -->|Cari dan Filter| ArsipList
    ArsipAksi -->|Tambah| FormArsip[Form Tambah Arsip]
    FormArsip --> IsiData[Isi data dan upload file]
    IsiData --> SimpanArsip[(Simpan ke DB)]
    SimpanArsip --> HitungLifecycle[Hitung aktif_until dan inaktif_until]
    HitungLifecycle --> ArsipDetail[Detail Arsip]
    ArsipAksi -->|Lihat Detail| RefreshKategori[Refresh kategori dari tanggal]
    RefreshKategori --> ArsipDetail
    ArsipAksi -->|Unduh Berkas| Download[Stream file ke browser]
    ArsipAksi -->|Hapus| Confirm{Konfirmasi}
    Confirm -->|Ya| HapusArsip[(Hapus dan delete file)]
    HapusArsip --> ArsipList

    Pilihan -->|Petugas| PetugasList[Daftar Petugas]
    PetugasList --> PetugasCRUD[Tambah Edit Hapus Petugas]
    PetugasCRUD --> PetugasList

    Pilihan -->|Laporan| Laporan[Statistik dan Laporan]
    Laporan --> PilihTahun[Pilih tahun]
    PilihTahun --> ChartBulanan[Lihat chart bulanan dan top surat]
    ChartBulanan --> Export{Export}
    Export -->|CSV| CSV[Download CSV]
    Export -->|PDF| PDF[Buka HTML PDF auto print]

    Pilihan -->|Kategori| KategoriInfo[Panduan Kategori Arsip]
    Pilihan -->|Settings| Profile[Profil Keamanan Tampilan]
    Pilihan -->|Logout| Keluar([Keluar])
```

---

## 2. Context Diagram — PlantUML

Context Diagram (DFD Level 0) menggambarkan **sistem CAKRA.ID sebagai pusat** dengan **external entities** (Petugas, Pemohon, Pimpinan) di sekelilingnya. Setiap panah merepresentasikan **data flow** (input/output) antara sistem dan entitas eksternal.

Dibuat berdasarkan **7 langkah metodologi Context Diagram**:

1. **Define the System** — CAKRA.ID di pusat
2. **Identify External Entities** — Petugas Desa, Pemohon, Pimpinan
3. **View the Data Flows** — input/output (kredensial, data arsip, laporan, dll)
4. **Sketch the Diagram** — lingkaran sistem + kotak entitas + arrows
5. **Label the Components** — semua flow diberi keterangan jelas
6. **Review and Verify** — divalidasi dengan Use Case Diagram & ERD
7. **Maintain Stage** — file ini diupdate jika scope sistem berubah

**File sumber:** [diagrams/context.puml](diagrams/context.puml)

**Cara render:**
- **VSCode** → install ekstensi *PlantUML* lalu `Alt+D`
- **IntelliJ / PHPStorm** → install plugin *PlantUML Integration*
- **Online** → paste kode di [plantuml.com/plantuml](https://www.plantuml.com/plantuml/uml/)
- **CLI** → `java -jar plantuml.jar docs/diagrams/context.puml`

```plantuml
@startuml CAKRA-Context

title Context Diagram — Sistem CAKRA.ID

skinparam shadowing false
skinparam linetype polyline
skinparam ranksep 80
skinparam nodesep 100

skinparam rectangle {
    BackgroundColor #FEF9EE
    BorderColor #C9922A
    BorderThickness 1.5
    FontStyle bold
}
skinparam circle {
    BackgroundColor #E8F4EE
    BorderColor #1A4F30
    BorderThickness 2
    FontStyle bold
}

' === SYSTEM (di pusat) ===
circle "  Sistem  \n  CAKRA.ID  \n(Kearsipan Dinamis\n Desa Ceweng)" as Sistem

' === EXTERNAL ENTITIES (di sekeliling) ===
rectangle "Petugas Desa\n(Admin)" as Petugas
rectangle "Pemohon\n(Warga Desa)" as Pemohon
rectangle "Pimpinan\n(Kepala Desa)" as Pimpinan

' === DATA FLOWS ===
' Petugas Desa ↔ Sistem (bidirectional)
Petugas -[#216640]-> Sistem : Kredensial login,\ndata arsip & berkas,\ndata petugas,\npermintaan laporan
Sistem -[#216640]-> Petugas : Sesi terotentikasi,\ndaftar & detail arsip,\nstatistik dashboard,\nnotifikasi sistem

' Pemohon (Warga) ↔ Sistem (data subject)
Pemohon -[#c9922a]-> Sistem : Data identitas,\nkeperluan,\nberkas pendukung
Sistem -[#c9922a]-> Pemohon : Dokumen / surat\nyang dihasilkan

' Pimpinan ↔ Sistem (read-only stakeholder)
Pimpinan -[#1a6fa8]-> Sistem : Permintaan akses\nlaporan periodik
Sistem -[#1a6fa8]-> Pimpinan : Laporan CSV / PDF,\nstatistik tahunan

note bottom of Pemohon
  Pemohon tidak login langsung. Data
  identitas & keperluan mereka di-input
  oleh Petugas ke dalam record arsip.
end note

note top of Pimpinan
  Pimpinan (Kepala Desa) mengakses
  sistem untuk konsumsi laporan saja
  — read-only stakeholder.
end note

@enduml
```

### Penjelasan Data Flow

| Sumber → Tujuan | Tipe | Data |
|---|---|---|
| **Petugas → Sistem** | Input | Kredensial login, data arsip baru, berkas digital (PDF/JPG/DOC), CRUD petugas, permintaan filter/sortir, permintaan laporan tahunan |
| **Sistem → Petugas** | Output | Sesi otentikasi, daftar arsip terpaginasi, detail arsip, dashboard statistik, notifikasi sukses/error, file arsip unduhan |
| **Pemohon → Sistem** | Input (via Petugas) | Data identitas (NIK, nama, alamat, RT/RW), keperluan permohonan, berkas pendukung (KTP, KK) |
| **Sistem → Pemohon** | Output (via Petugas) | Dokumen/surat resmi hasil cetak (diserahkan via Petugas) |
| **Pimpinan → Sistem** | Input | Permintaan akses laporan periodik |
| **Sistem → Pimpinan** | Output | Laporan CSV/PDF, statistik tahunan, tren kearsipan |

> **Catatan boundary sistem:** Database MySQL, file storage lokal, dan layanan Cloudflare Tunnel **tidak digambarkan** sebagai external entity karena mereka adalah **infrastruktur internal** sistem CAKRA.ID — bukan entitas luar yang berinteraksi independen.

### Aturan Bisnis Penting

| Field | Aturan |
|---|---|
| `nomor_arsip` | Format `ARK/{tahun}/DS-{nomor urut 3 digit}`. Auto-generate, bisa override manual. |
| `kategori` | Enum: `Arsip Vital`, `Arsip Aktif`, `Arsip Inaktif`. |
| `aktif_until` | Auto-hitung = `tanggal_pembuatan + 2 tahun`. Null untuk Arsip Vital. |
| `inaktif_until` | Auto-hitung = `tanggal_pembuatan + 5 tahun`. Null untuk Arsip Vital. |
| Status Lifecycle | Dihitung di frontend dari tanggal: **Aktif** → **Inaktif** → **Kadaluarsa**. |
| File upload | Max 10 MB, format: `pdf, jpg, jpeg, png, doc, docx`. Disimpan di `storage/app/public/arsip/`. |

---

## 3. Use Case Diagram (UML) — PlantUML

Dibuat berdasarkan metodologi **Praktikum 3 Use Case Diagram**:

1. **Pendefinisian Aktor** — Admin (Petugas Desa) & Sistem CAKRA.ID
2. **Pendefinisian Use Case** — 33 use case, semua diawali kata kerja
3. **Penggambaran Diagram** — lihat PlantUML di bawah
4. **Pembuatan Skenario** — lihat [use-case-scenarios.md](use-case-scenarios.md)

**Konvensi yang dipakai (sesuai PDF):**
- **Use case:** kata kerja di awal frase (*Menambah*, *Melihat*, *Mengekspor*)
- **Aktor:** kata benda di awal frase (*Admin*, *Sistem*)
- **`<<include>>`** — panah ke use case yang DIBUTUHKAN (selalu dipanggil)
- **`<<extend>>`** — panah ke use case INDUK (yang ditambahkan, opsional)

**File sumber:** [diagrams/usecase.puml](diagrams/usecase.puml)

**Cara render:** (sama seperti Content Diagram di atas)

```plantuml
@startuml CAKRA-Usecase

left to right direction
skinparam packageStyle rectangle
skinparam shadowing false

' === TAHAP 1: PENDEFINISIAN AKTOR ===
actor "Admin\n(Petugas Desa)" as Admin
actor "Sistem\nCAKRA.ID" as Sistem << system >>

' === TAHAP 2 & 3: PENDEFINISIAN USE CASE + GAMBAR ===
rectangle "Sistem CAKRA.ID" {

    package "Autentikasi" {
        usecase "Login" as UC01
        usecase "Logout" as UC02
    }

    package "Manajemen Arsip" {
        usecase "Menambah Arsip" as UC03
        usecase "Mengunggah\nBerkas Arsip" as UC04
        usecase "Melihat\nDaftar Arsip" as UC05
        usecase "Mencari Arsip" as UC06
        usecase "Menyaring Arsip" as UC07
        usecase "Mengurutkan\nTabel Arsip" as UC08
        usecase "Melihat\nDetail Arsip" as UC09
        usecase "Mengunduh\nBerkas Arsip" as UC10
        usecase "Menghapus Arsip" as UC11
    }

    package "Manajemen Petugas" {
        usecase "Menambah Petugas" as UC12
        usecase "Mengubah Petugas" as UC13
        usecase "Menghapus Petugas" as UC14
        usecase "Melihat\nDaftar Petugas" as UC15
    }

    package "Statistik & Laporan" {
        usecase "Melihat\nDasbor Statistik" as UC16
        usecase "Melihat\nLaporan Tahunan" as UC17
        usecase "Memilih Bulan\nuntuk Top Surat" as UC18
        usecase "Mengekspor\nLaporan CSV" as UC19
        usecase "Mengekspor\nLaporan PDF" as UC20
    }

    package "Profil & Pengaturan" {
        usecase "Mengubah Profil" as UC21
        usecase "Menghapus Akun" as UC22
        usecase "Mengubah Tampilan" as UC23
        usecase "Melihat\nPanduan Kategori" as UC24
    }

    package "Otomatisasi Sistem" {
        usecase "Menghitung\nTanggal Lifecycle" as UC25
        usecase "Mempromosikan\nKategori Otomatis" as UC26
        usecase "Menghasilkan\nNomor Arsip" as UC27
        usecase "Menghitung\nStatus Lifecycle" as UC28
    }
}

' === ASOSIASI ADMIN ===
Admin --> UC01
Admin --> UC02
Admin --> UC03
Admin --> UC05
Admin --> UC09
Admin --> UC10
Admin --> UC11
Admin --> UC12
Admin --> UC13
Admin --> UC14
Admin --> UC15
Admin --> UC16
Admin --> UC17
Admin --> UC21
Admin --> UC22
Admin --> UC23
Admin --> UC24

' === ASOSIASI SISTEM ===
Sistem --> UC25
Sistem --> UC26
Sistem --> UC27
Sistem --> UC28

' === <<include>> — panah ke use case yang DIBUTUHKAN ===
UC03 ..> UC27 : <<include>>
UC03 ..> UC25 : <<include>>
UC09 ..> UC26 : <<include>>
UC05 ..> UC28 : <<include>>

' === <<extend>> — panah ke use case INDUK (opsional) ===
UC04 ..> UC03 : <<extend>>
UC06 ..> UC05 : <<extend>>
UC07 ..> UC05 : <<extend>>
UC08 ..> UC05 : <<extend>>
UC18 ..> UC17 : <<extend>>
UC19 ..> UC17 : <<extend>>
UC20 ..> UC17 : <<extend>>

@enduml
```

> **Lihat skenario lengkap (Tahap 4 metodologi):** [use-case-scenarios.md](use-case-scenarios.md) — berisi skenario normal + alternatif untuk 7 use case utama.

### Daftar Use Case Lengkap (28 use case)

> Lihat **deskripsi singkat & skenario detail** di [use-case-scenarios.md](use-case-scenarios.md).

| Kode | Nama Use Case | Aktor | Relasi |
|---|---|---|---|
| UC01 | Login | Admin | — |
| UC02 | Logout | Admin | — |
| UC03 | Menambah Arsip | Admin | *includes* UC25, UC27 |
| UC04 | Mengunggah Berkas Arsip | Admin | *extends* UC03 |
| UC05 | Melihat Daftar Arsip | Admin | *includes* UC28 |
| UC06 | Mencari Arsip | Admin | *extends* UC05 |
| UC07 | Menyaring Arsip | Admin | *extends* UC05 |
| UC08 | Mengurutkan Tabel Arsip | Admin | *extends* UC05 |
| UC09 | Melihat Detail Arsip | Admin | *includes* UC26 |
| UC10 | Mengunduh Berkas Arsip | Admin | — |
| UC11 | Menghapus Arsip | Admin | — |
| UC12 | Menambah Petugas | Admin | — |
| UC13 | Mengubah Petugas | Admin | — |
| UC14 | Menghapus Petugas | Admin | — |
| UC15 | Melihat Daftar Petugas | Admin | — |
| UC16 | Melihat Dasbor Statistik | Admin | — |
| UC17 | Melihat Laporan Tahunan | Admin | — |
| UC18 | Memilih Bulan untuk Top Surat | Admin | *extends* UC17 |
| UC19 | Mengekspor Laporan CSV | Admin | *extends* UC17 |
| UC20 | Mengekspor Laporan PDF | Admin | *extends* UC17 |
| UC21 | Mengubah Profil | Admin | — |
| UC22 | Menghapus Akun | Admin | — |
| UC23 | Mengubah Tampilan | Admin | — |
| UC24 | Melihat Panduan Kategori | Admin | — |
| UC25 | Menghitung Tanggal Lifecycle | Sistem | — |
| UC26 | Mempromosikan Kategori Otomatis | Sistem | — |
| UC27 | Menghasilkan Nomor Arsip | Sistem | — |
| UC28 | Menghitung Status Lifecycle | Sistem | — |

> **Catatan:** Autentikasi disederhanakan menjadi hanya **Login + Logout**. Fitur Reset Password, Verifikasi Email, 2FA, dan Ganti Password tidak dipakai di sistem ini.

---

## Catatan Tambahan

### Stack Teknologi
- **Backend**: PHP 8.4, Laravel 13, Laravel Fortify v1, Inertia v3
- **Frontend**: Vue 3, TypeScript, Laravel Wayfinder (typed routes)
- **Database**: MySQL
- **Auth**: Fortify (Login, Reset Password, Email Verification, 2FA) — Registrasi dimatikan
- **Hosting**: Cloudflare Tunnel (saat ini) — direkomendasikan migrasi ke VPS untuk produksi

### Otomatisasi yang Belum Ada
- **Scheduled Command** untuk auto-update kategori semua arsip — saat ini hanya update saat detail dibuka
- **Notifikasi email** ketika arsip mendekati kadaluarsa
- **Queue worker** untuk export PDF/CSV besar (saat ini sinkron)
