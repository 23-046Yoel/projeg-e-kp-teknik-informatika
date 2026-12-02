# Portal e-KP Terpadu UTM (Laravel 10 — Model To-Be 4 POV)

Aplikasi web **Laravel 10** yang mengimplementasikan seluruh alur proses bisnis **To-Be** pada `BPMN_PENGUMPULAN_KERJA_PRAKTIK` dengan **4 POV Pengguna**:
1. **Mahasiswa** (`mahasiswa`)
2. **Dosen Pembimbing & Penguji** (`dosen`)
3. **Pembimbing Lapangan / Mitra Industri** (`mitra`)
4. **Koordinator KP** (`koordinator`)

---

## Cara Menjalankan di Windows / Laragon

### Cara Paling Cepat (1-Klik)
Klik dua kali file **`JALANKAN_PORTAL.bat`** di folder ini, lalu buka browser ke **`http://127.0.0.1:8000`**.

### Cara Manual via Terminal
```powershell
$env:Path = "C:\laragon\bin\php\php-8.1.10-Win32-vs16-x64;" + $env:Path
cd "c:\laragon\www\projeg To_be  sistem otw done\portal-ekp-laravel"
php artisan serve
```

> **Catatan Database:** Secara bawaan aplikasi sudah memakai SQLite (`database/database.sqlite`) dan sudah terisi data demo sehingga langsung jalan tanpa harus menyalakan MySQL. Jika ingin memakai MySQL Laragon, ubah `DB_CONNECTION=mysql` di `.env` lalu jalankan `php artisan migrate --seed`.

---

## Akun Demo (Semua Password: `password123`)

Di halaman Login juga tersedia tombol **Login Cepat Mode Demo** (1 klik langsung masuk ke POV masing-masing):

| Peran (POV) | Nama | Email | NIM / NIP | Keterangan Skenario Demo |
| :--- | :--- | :--- | :--- | :--- |
| **Mahasiswa (Mulai Awal)** | Yoel Flemming | `230411100046@student.trunojoyo.ac.id` | `230411100046` | 104 SKS (Lolos) — siap uji alur To-Be dari awal |
| **Mahasiswa (Uji Gagal SKS)** | Andi Pratama | `240411100099@student.trunojoyo.ac.id` | `240411100099` | 72 SKS — untuk demo *Auto-Reject* SIAKAD |
| **Mahasiswa (Tahap Logbook)** | Bima Sakti | `220411100058@student.trunojoyo.ac.id` | `220411100058` | 98 SKS — sudah ada antrean `e-Logbook` |
| **Mahasiswa (Sudah Lulus)** | Siti Aisyah | `220411100012@student.trunojoyo.ac.id` | `220411100012` | 112 SKS — contoh lengkap `e-Dossier` & `KP-7` |
| **Dosen Pembimbing & Penguji** | Prof. Dr. Rima Tri Wahyuningrum, S.T., M.T. | `rima.dosen@trunojoyo.ac.id` | `197805122005012001` | Review logbook, nilai `KP-6b`, `e-Sign KP-5`, & Pengesahan |
| **Pembimbing Lapangan (Mitra)** | Budi Santoso | `budi@trunodjoyo.co.id` | `MITRA-TRUNO-01` | Approval logbook & input nilai lapangan `KP-6a` |
| **Koordinator KP** | Dwi Kuswanto, S.Pd., M.T. | `dwi.koor@trunojoyo.ac.id` | `198203152008121002` | `1-Click e-Sign` Surat Pengantar & Dasbor Pantau Terpusat |

---

## Menjalankan Automated Test
```powershell
php artisan test
```
