<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <title>Surat Pengantar &amp; Undangan Pembimbing Mitra — Portal e-KP UTM</title>
</head>
<body style="margin:0;padding:24px;background:#f1f5f9;font-family:'Segoe UI',Arial,sans-serif;color:#1e293b;">
  <div style="max-width:620px;margin:0 auto;background:#ffffff;border:1px solid #cbd5e1;border-radius:8px;overflow:hidden;">
    <div style="background:#0f294a;color:#ffffff;padding:20px 24px;">
      <div style="font-size:12px;letter-spacing:0.6px;text-transform:uppercase;color:#cbd5e1;">
        Universitas Trunojoyo Madura &bull; Fakultas Teknik
      </div>
      <h2 style="margin:6px 0 0;font-size:18px;font-weight:700;">
        Surat Pengantar KP &amp; Pendaftaran Pembimbing Mitra
      </h2>
    </div>

    <div style="padding:24px;font-size:14px;line-height:1.65;">
      <p style="margin-top:0;">
        Yth. <strong>{{ $kp->nama_pembimbing_mitra ?: 'Pimpinan / Pembimbing Lapangan' }}</strong><br>
        <strong>{{ $kp->nama_instansi }}</strong>
      </p>

      <p>
        Dengan hormat, Program Studi S-1 Teknik Informatika Universitas Trunojoyo Madura memberitahukan bahwa mahasiswa berikut telah disetujui Koordinator KP untuk melaksanakan Kerja Praktik di instansi Anda:
      </p>

      <table style="width:100%;border-collapse:collapse;margin:14px 0;font-size:13.5px;">
        <tr>
          <td style="padding:7px 10px;border:1px solid #e2e8f0;background:#f8fafc;width:185px;"><strong>Nama / NIM Mahasiswa</strong></td>
          <td style="padding:7px 10px;border:1px solid #e2e8f0;">{{ $kp->mahasiswa->name }} ({{ $kp->mahasiswa->identifier }})</td>
        </tr>
        <tr>
          <td style="padding:7px 10px;border:1px solid #e2e8f0;background:#f8fafc;"><strong>Judul Kerja Praktik</strong></td>
          <td style="padding:7px 10px;border:1px solid #e2e8f0;">{{ $kp->judul_kp }}</td>
        </tr>
        <tr>
          <td style="padding:7px 10px;border:1px solid #e2e8f0;background:#f8fafc;"><strong>Periode KP</strong></td>
          <td style="padding:7px 10px;border:1px solid #e2e8f0;">{{ $kp->tanggal_mulai->format('d M Y') }} s.d. {{ $kp->tanggal_selesai->format('d M Y') }}</td>
        </tr>
        <tr>
          <td style="padding:7px 10px;border:1px solid #e2e8f0;background:#f8fafc;"><strong>Nomor Surat Pengantar</strong></td>
          <td style="padding:7px 10px;border:1px solid #e2e8f0;"><strong>{{ $kp->surat_pengantar_nomor }}</strong></td>
        </tr>
        <tr>
          <td style="padding:7px 10px;border:1px solid #e2e8f0;background:#f8fafc;"><strong>Kode QR &amp; Kode Akses</strong></td>
          <td style="padding:7px 10px;border:1px solid #e2e8f0;">
            <code>{{ $kp->surat_pengantar_qr }}</code> &bull; Kode Mitra: <strong><code>{{ $kp->mitra_invite_code }}</code></strong>
          </td>
        </tr>
      </table>

      @if($kp->mitra_activated_at)
        <div style="background:#f0fdf4;border:1px solid #86efac;padding:12px 14px;border-radius:6px;margin:16px 0;">
          Akun Pembimbing Lapangan Anda untuk email <strong>{{ $kp->mitra?->email ?? $kp->email_instansi }}</strong> sudah aktif. Silakan masuk melalui portal untuk menyetujui e-Logbook dan menginput nilai KP-6a mahasiswa di atas.
        </div>
        <p style="text-align:center;margin:20px 0;">
          <a href="{{ route('login') }}" style="display:inline-block;background:#0f294a;color:#ffffff;text-decoration:none;padding:11px 22px;border-radius:6px;font-weight:600;">
            Masuk ke Portal e-KP UTM
          </a>
        </p>
      @else
        <p>
          Untuk memantau kegiatan bimbingan (<strong>e-Logbook</strong>), memeriksa berkas/laporan, serta mengisi <strong>Nilai Lapangan (KP-6a)</strong>, silakan daftarkan akun Pembimbing Lapangan Anda satu kali melalui tombol di bawah ini:
        </p>

        <p style="text-align:center;margin:22px 0;">
          <a href="{{ $inviteUrl }}" style="display:inline-block;background:#16a34a;color:#ffffff;text-decoration:none;padding:12px 24px;border-radius:6px;font-weight:700;">
            Daftar &amp; Buat Password Akun Mitra
          </a>
        </p>

        <p style="font-size:12.5px;color:#475569;word-break:break-all;">
          Jika tombol tidak bisa diklik, salin dan buka tautan berikut di browser Anda:<br>
          <a href="{{ $inviteUrl }}" style="color:#1d4ed8;">{{ $inviteUrl }}</a>
        </p>

        <div style="background:#f8fafc;border:1px solid #cbd5e1;padding:10px 12px;border-radius:6px;font-size:12.5px;">
          <strong>Alternatif Daftar Manual:</strong> Buka halaman Login Portal e-KP &rarr; klik <em>Daftar / Aktivasi Pembimbing Mitra</em> &rarr; masukkan Email <strong>{{ $kp->email_instansi }}</strong> dan Kode Akses <strong>{{ $kp->mitra_invite_code ?? $kp->surat_pengantar_nomor }}</strong>.
        </div>
      @endif

      <hr style="border:none;border-top:1px solid #e2e8f0;margin:20px 0;">
      <p style="font-size:12px;color:#64748b;margin:0;">
        Keaslian surat pengantar digital ini dapat diverifikasi kapan saja di:<br>
        <a href="{{ $qrVerifyUrl }}" style="color:#0f294a;">{{ $qrVerifyUrl }}</a><br>
        Koordinator Kerja Praktik: {{ $kp->koordinator?->name ?? 'Dwi Kuswanto, S.Pd., M.T.' }}
      </p>
    </div>
  </div>
</body>
</html>
