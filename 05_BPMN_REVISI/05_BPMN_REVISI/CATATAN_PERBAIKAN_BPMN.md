# CATATAN PERBAIKAN DIAGRAM BPMN (VERSI REVISI V2)

Folder `05_BPMN_REVISI/` berisi versi penyempurnaan dari BPMN As-Is dan BPMN To-Be (tanpa menimpa file asli pada `01_BPMN_AS_IS/` dan `02_BPMN_TO_BE/`) sesuai masukan review:

1. **Penamaan Task Menggunakan Pola *Kata Kerja + Kata Benda***  
   Seluruh label aktivitas diperingkas agar lebih standar BPMN, ringkas, dan tidak kepanjangan di kotak diagram Bizagi (contoh: *"Cetak Transkrip Nilai"*, *"Verifikasi Syarat SKS"*, *"Isi e-Logbook Mingguan"*, *"Paketkan Berkas e-Dossier"*).

2. **Penambahan Gateway (*Exclusive XOR* & *Parallel AND*) yang Sebelumnya Terlewat**
   - **Pada `bpmn_pengumpulan_kp_as_is_v2.bpmn`:**
     - Ditambahkan **Parallel Gateway (AND Split & Join)** pada cabang bimbingan paralel antara *Pembimbing Lapangan Mitra* dan *Dosen Pembimbing*.
     - Ditambahkan **Exclusive Gateway (XOR)** *"Berkas Lengkap?"* pada verifikasi berkas seminar oleh Koordinator KP.
     - Ditambahkan **Exclusive Gateway (XOR)** *"Revisi Disetujui?"* saat pemeriksaan revisi laporan oleh Dosen Pembimbing.
     - Ditambahkan **Parallel Gateway (AND Join)** *"Gabung Data Pengumpulan"* untuk menggabungkan jalur Google Form dan jalur fisik HIMA sebelum masuk ke proses rekonsiliasi data nilai.
   - **Pada `bpmn_pengumpulan_kp_to_be_v2.bpmn`:**
     - Ditambahkan **Exclusive Gateway (XOR)** *"Syarat Seminar Lengkap?"* setelah proses `Cek Prasyarat Seminar`.
     - Ditambahkan **Exclusive Gateway (XOR)** *"Revisi Disetujui?"* setelah `Verifikasi Revisi Laporan`.
     - Ditambahkan **Parallel Gateway (AND Split & Join)** *"Distribusikan Hasil Akhir"* dan *"Gabung Proses Selesai"* saat alur bercabang ke *Dashboard Pantau* dan *Unduh e-Kuitansi KP-7*.

---

### Cara Membuka di Bizagi Process Modeler
Sama seperti panduan di `03_LAPORAN_INTI/CARA_BUKA_DI_BIZAGI.md`:
1. Buka **Bizagi Modeler** → **File** → **Import** → **BPMN 2.0**.
2. Pilih `bpmn_pengumpulan_kp_as_is_v2.bpmn` atau `bpmn_pengumpulan_kp_to_be_v2.bpmn`.
