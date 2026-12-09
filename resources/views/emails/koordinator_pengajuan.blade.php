<!DOCTYPE html>
<html lang="id">
<head><meta charset="UTF-8"></head>
<body style="font-family:Arial,sans-serif;color:#1e293b;line-height:1.6;">
  <h2 style="color:#0f172a;">Notifikasi Pendaftar KP Baru — Portal e-KP UTM</h2>
  <p>Yth. Koordinator KP,</p>
  <p>Terdapat pengajuan Kerja Praktik baru yang menunggu validasi &amp; penerbitan Surat Pengantar (durasi maksimal proses 1 minggu):</p>
  <ul>
    <li><strong>Mahasiswa:</strong> {{ $kp->mahasiswa?->name }} ({{ $kp->mahasiswa?->identifier }})</li>
    <li><strong>Instansi / Mitra:</strong> {{ $kp->nama_mitra }} ({{ $kp->email_instansi }})</li>
    <li><strong>Judul KP:</strong> {{ $kp->judul_kp }}</li>
    <li><strong>SKS Tervalidasi:</strong> {{ $kp->sks_tervalidasi }} SKS</li>
  </ul>
  <p>Silakan buka Dashboard Koordinator KP untuk memeriksa berkas SKS dan menerbitkan Surat Pengantar KP.</p>
</body>
</html>
