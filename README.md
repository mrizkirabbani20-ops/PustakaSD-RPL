# Sistem Informasi Pengelolaan Nilai Siswa Sekolah Dasar (Pustaka SD)

Aplikasi web manajemen akademik dan penilaian siswa tingkat Sekolah Dasar berbasis **Laravel 12** yang mendukung pengelolaan data master sekolah, penugasan guru kelas dan guru PJOK, pencatatan nilai beserta *audit trail*, perhitungan nilai akhir otomatis, hingga ekspor laporan nilai dan rapor siswa siap cetak dalam format PDF.

<p align="left">
  <img src="https://img.shields.io/badge/Laravel-12.x-FF2D20?style=flat-square&logo=laravel&logoColor=white" alt="Laravel 12">
  <img src="https://img.shields.io/badge/PHP-8.2%2B-777BB4?style=flat-square&logo=php&logoColor=white" alt="PHP 8.2+">
  <img src="https://img.shields.io/badge/Tailwind_CSS-v4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white" alt="Tailwind CSS v4">
  <img src="https://img.shields.io/badge/Vite-6.x-646CFF?style=flat-square&logo=vite&logoColor=white" alt="Vite 6">
  <img src="https://img.shields.io/badge/DomPDF-3.1-D9381E?style=flat-square" alt="Laravel DomPDF">
</p>

---

## Alur Proses Bisnis

```mermaid
flowchart LR
    A["Admin / Operator<br/>Data Master & Periode Aktif"] --> B["Admin / Operator<br/>Akun & Penugasan Guru"]
    B --> C{"Validasi Hak Akses<br/>Gate akses-penilaian"}
    C -->|"Guru Kelas / Guru PJOK"| D["Input & Ubah Nilai<br/>Harian, UTS, UAS"]
    D --> E["Audit Log & Kalkulasi<br/>nilai_akhir Otomatis"]
    E --> F["Rekap Nilai &<br/>Pratinjau Laporan"]
    F --> G["Ekspor PDF Laporan Nilai<br/>Admin & Kepala Sekolah"]
    F --> H["Cetak Rapor Siswa PDF<br/>Admin + Tabel rapors"]
```

---

## Fitur Utama Multi-Role

### 1. Admin / Operator (`admin`)
- **Dashboard Statistik Real-Time:** Menampilkan jumlah siswa aktif, guru aktif, jumlah kelas, jumlah mata pelajaran aktif, progres penilaian kelas, Tahun Ajaran & Semester aktif, serta log aktivitas terbaru.
- **Kelola Data Master:**
  - **Guru:** Tambah, ubah, cari berdasarkan nama/NIP/NUPTK, dan toggle status `Aktif` / `Nonaktif`.
  - **Siswa:** Tambah, ubah data (termasuk pindah kelas), cari berdasarkan nama/NIS/NISN, filter per kelas, dan toggle status `Aktif` / `Nonaktif`.
  - **Kelas:** Tambah dan ubah kelas (tingkat 1–6), serta proteksi hapus apabila kelas masih memiliki siswa aktif.
  - **Mata Pelajaran:** Tambah dan ubah mapel (`kode_mapel` unik), penanda `is_pjok`, dan toggle status aktif.
- **Kelola Periode Akademik:** Tambah Tahun Ajaran baru serta aktivasi eksklusif Tahun Ajaran dan Semester (`Ganjil` / `Genap`) sehingga hanya satu periode yang berstatus aktif.
- **Kelola Akun & Penugasan Guru:** Pembuatan akun untuk guru yang belum memiliki akun (`username` unik, role otomatis `guru`), toggle `status_aktif`, *reset password* ke password default (`password`), serta penugasan guru ke kelas dan mata pelajaran (mencegah duplikasi dan menandai `is_guru_kelas`).
- **Laporan & Cetak Rapor PDF:** Pratinjau laporan nilai (per Siswa / per Kelas / per Mata Pelajaran), ekspor Laporan Nilai PDF, serta pratinjau & Cetak Rapor Siswa PDF (KKM `75`, predikat `A ≥ 90`, `B 80–89`, `C 75–79`, `D < 75`) yang otomatis mencatat `tanggal_cetak` pada tabel `rapors`.

### 2. Guru Kelas & Guru PJOK (`guru`)
- **Kelas & Siswa Ditangani:** Menampilkan daftar kelas dan mata pelajaran yang ditugaskan kepada guru login beserta daftar siswa aktif pada kelas terkait.
- **Input & Ubah Nilai Siswa:** Filter berdasarkan kelas, mata pelajaran, dan jenis penilaian (`Harian`, `UTS`, `UAS`) dengan validasi rentang nilai `0–100` (mendukung simpan per baris maupun simpan massal).
- **Penegakan Hak Akses:** Terlindungi *Gate* `akses-penilaian` dan `PenugasanGuru::cekHakAkses()` (Guru PJOK hanya dapat mengakses mata pelajaran dengan `is_pjok = true`).
- **Audit Log & Kalkulasi Otomatis:** Pencatatan `waktu_input` saat entri baru, serta `tanggal_update` dan entri ke tabel `audit_logs` saat nilai diubah, diikuti kalkulasi ulang `nilai_akhir` lewat `Penilaian::hitungNilaiAkhir()`.
- **Rekap Nilai & Keamanan Akun:** Tabel rekap nilai (`Harian`, `UTS`, `UAS`, `Nilai Akhir`, dan ketuntasan) khusus kelas/mapel wewenang guru, serta fitur modal **Ganti Password**.

### 3. Kepala Sekolah (`kepsek`)
- **Rekap Nilai Sekolah (*Read-Only*):** Pemantauan rekap nilai seluruh kelas, siswa, dan mata pelajaran lintas Tahun Ajaran dan Semester dilengkapi ringkasan rata-rata nilai sekolah dan ketuntasan KKM `75`.
- **Laporan & Cetak PDF:** Filter laporan sekolah (`Rekap Sekolah` / `Per Kelas` / `Per Mapel`), pratinjau di layar, dan ekspor dokumen Laporan Nilai PDF via DomPDF.

---

## Arsitektur & Teknologi

| Komponen | Teknologi / Paket | Keterangan |
| :--- | :--- | :--- |
| **Backend Framework** | Laravel Framework `^12.0` | Arsitektur MVC, *Middleware* role (`EnsureUserHasRole`), *Gate* otorisasi (`akses-penilaian`), dan *Service layer* (`PenilaianReportService`) |
| **Bahasa Pemrograman** | PHP `^8.2` | Eloquent ORM, validasi form, transaksi database, dan tipe data terstruktur |
| **Frontend & Bundler** | Blade + Vite `^6.0` | Template Blade modular (`layouts`, `components`), `laravel-vite-plugin ^1.2` |
| **Styling UI** | Tailwind CSS `^4.0` | `@tailwindcss/vite ^4.0` dengan desain konsisten (*sticky sidebar* & kustomisasi kontrol form) |
| **Database** | SQLite / MySQL | Default siap pakai dengan SQLite (`database/database.sqlite`), kompatibel penuh dengan MySQL/MariaDB |
| **Ekspor PDF** | `barryvdh/laravel-dompdf ^3.1` | Pembuatan berkas PDF Rapor Siswa & Laporan Nilai Sekolah |
| **Pengujian Otomatis** | PHPUnit `^11.5` | Pengujian fitur autentikasi, modul Admin, modul Guru, Audit Log, dan ekspor PDF |

---

## Persyaratan Sistem & Panduan Instalasi

### Persyaratan Sistem
- **PHP** >= 8.2 (dengan ekstensi `pdo_sqlite` / `pdo_mysql`, `mbstring`, `openssl`, `gd`/`dom` untuk DomPDF)
- **Composer** >= 2.x
- **Node.js** >= 18.x & **npm**

### Langkah Instalasi

1. **Clone repositori**
   ```bash
   git clone https://github.com/mrizkirabbani20-ops/Sistem-Informasi-Pengelolaan-Nilai-Siswa.git
   cd Sistem-Informasi-Pengelolaan-Nilai-Siswa
   ```

2. **Pasang dependensi PHP & Node.js**
   ```bash
   composer install
   npm install
   ```

3. **Konfigurasi file environment**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   > Secara default `.env.example` menggunakan SQLite (`DB_CONNECTION=sqlite`). Pastikan berkas `database/database.sqlite` tersedia jika memakai SQLite, atau sesuaikan konfigurasi `DB_*` apabila menggunakan MySQL.

4. **Jalankan migrasi & seeder database**
   ```bash
   php artisan migrate --seed
   ```

5. **Kompilasi aset frontend**
   ```bash
   npm run build
   ```

6. **Jalankan server pengembangan lokal**
   ```bash
   php artisan serve
   ```
   Buka aplikasi melalui peramban pada alamat `http://127.0.0.1:8000`.

---

## Akun Demo Pengujian

Hasil `DatabaseSeeder` menyediakan akun uji coba untuk seluruh peran pengguna:

| Peran (`role`) | Nama Pengguna | Username | Password |
| :--- | :--- | :--- | :--- |
| **Admin / Operator** | Administrator Sekolah | `admin` | `password` |
| **Guru Kelas (Wali Kelas 4A)** | Budi Santoso, S.Pd | `budi.santoso` | `password` |
| **Guru PJOK** | Hendra Wijaya, S.Pd | `guru.pjok` | `password` |
| **Kepala Sekolah** | Kepala Sekolah | `kepsek` | `password` |

---

## Struktur Direktori Penting

```text
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/           # AuthController (login berbasis username, logout, ganti password)
│   │   │   ├── Admin/          # Dashboard, Guru, Siswa, Kelas, Mapel, TahunAjaran, AkunGuru, PenugasanGuru, Laporan
│   │   │   ├── Guru/           # KelasSiswaController, NilaiController, RekapNilaiController
│   │   │   └── Kepsek/         # RekapNilaiController, LaporanController
│   │   └── Middleware/         # EnsureUserHasRole
│   ├── Models/                 # User, Guru, Siswa, Kelas, MataPelajaran, PenugasanGuru, TahunAjaran, Semester, Penilaian, DetailNilai, Rapor, AuditLog
│   ├── Providers/              # AppServiceProvider (Gate akses-penilaian)
│   └── Services/               # PenilaianReportService (rekap, statistik, agregasi rapor & laporan)
├── database/
│   ├── migrations/             # Skema relasional 12 tabel akademik & audit log
│   └── seeders/                # DatabaseSeeder (data demo sekolah, akun, penugasan, & sampel nilai)
├── resources/
│   ├── css/                    # Konfigurasi Tailwind CSS v4 & custom styling global
│   └── views/
│       ├── admin/              # Antarmuka modul Admin
│       ├── auth/               # Halaman login
│       ├── components/         # brand-logo, flash-alerts, navbar, sidebar
│       ├── guru/               # Antarmuka portal Guru
│       ├── kepsek/             # Antarmuka portal Kepala Sekolah
│       ├── layouts/            # app, guest, partials/head
│       └── pdf/                # Template PDF laporan-nilai & rapor-siswa
├── routes/
│   └── web.php                 # Definisi rute berbasis role & middleware autentikasi
├── tests/Feature/              # AuthAndRoleAccessTest, AdminModuleTest, GuruAndReportModuleTest
├── Diagram/                    # Diagram UML proyek (Use Case, Activity, Sequence, Class, Object, State Machine, Deployment)
└── SRS - Sistem Informasi Pengelolaan Nilai - PRL.docx
```

---

## Desain UI/UX (Figma)

Tautan file desain antarmuka (*editable frames*) seluruh 15 halaman aplikasi pada Figma:
- **Figma Design — RPL (Pustaka SD):** https://www.figma.com/design/J3PXQWD2gUCdnLEPzfBxJ4/RPL?node-id=223-1682
