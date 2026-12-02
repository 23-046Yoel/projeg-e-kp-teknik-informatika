@extends('layouts.app')
@section('title', 'Berita Acara KP-5 — ' . $kp->berita_acara_nomor)
@section('heading', 'Berita Acara Ujian Seminar KP (KP-5) & Nilai KP-6b')
@section('subheading', 'Dokumen berita acara seminar yang disahkan secara digital oleh Dosen Penguji')

@section('topbar_actions')
  <a href="{{ route('verifikasi.qr', $kp->berita_acara_qr) }}" class="btn btn-outline btn-sm no-print">Cek QR Publik</a>
  <button type="button" onclick="window.print()" class="btn btn-primary btn-sm no-print">Cetak / Simpan PDF</button>
@endsection

@section('content')
  <div class="doc-paper">
    <div class="doc-kop">
      <img src="{{ asset('images/logo-utm.png') }}" alt="Logo Universitas Trunojoyo Madura" />
      <div class="doc-kop-text">
        <h2>UNIVERSITAS TRUNOJOYO MADURA &mdash; FAKULTAS TEKNIK</h2>
        <h2>BERITA ACARA UJIAN SEMINAR KERJA PRAKTIK (KP-5 &amp; KP-6b)</h2>
        <p>Program Studi S-1 Teknik Informatika &bull; Jl. Raya Telang, Kamal, Bangkalan</p>
      </div>
    </div>

    <p style="text-align:center;margin-top:0;font-size:13px;">Nomor: <strong>{{ $kp->berita_acara_nomor }}</strong></p>

    <p style="font-size:13px;margin-bottom:10px;">
      <strong>Ditujukan Kepada:</strong> Yth. Koordinator Kerja Praktik ({{ $kp->koordinator?->name ?? 'Dwi Kuswanto, S.Pd., M.T.' }}) &amp; Arsip Akademik Program Studi S-1 Teknik Informatika UTM.
    </p>

    <table>
      <tr><th style="width:200px;">Mahasiswa</th><td><strong>{{ $kp->mahasiswa->name }}</strong> ({{ $kp->mahasiswa->identifier }})</td></tr>
      <tr><th>Judul Laporan KP</th><td>{{ $kp->judul_kp }}</td></tr>
      <tr><th>Instansi Mitra</th><td>{{ $kp->nama_instansi }}</td></tr>
      <tr><th>Dosen Pembimbing</th><td>{{ $kp->dosen?->name ?? 'Prof. Dr. Rima Tri Wahyuningrum, S.T., M.T.' }}</td></tr>
      <tr><th>Dosen Penguji Seminar</th><td>{{ $kp->dosen_penguji ?? $kp->dosen?->name ?? 'Prof. Dr. Rima Tri Wahyuningrum, S.T., M.T.' }}</td></tr>
      <tr><th>Pembimbing Lapangan Mitra</th><td>{{ $kp->mitra?->name ?? ($kp->nama_pembimbing_mitra ?: '-') }}</td></tr>
      <tr><th>Jadwal &amp; Ruang Seminar</th><td>{{ $kp->jadwal_seminar_at?->format('d M Y, H:i') }} WIB &bull; {{ $kp->ruang_seminar }}</td></tr>
      <tr><th>Nilai Lapangan (KP-6a)</th><td><strong>{{ $kp->nilai_lapangan }}</strong></td></tr>
      <tr><th>Nilai Seminar (KP-6b)</th><td><strong>{{ $kp->nilai_seminar }}</strong> (Materi: {{ $kp->nilai_seminar_rincian['materi'] ?? '-' }}, Sistematika: {{ $kp->nilai_seminar_rincian['sistematika'] ?? '-' }}, Presentasi: {{ $kp->nilai_seminar_rincian['presentasi'] ?? '-' }}, Tanya Jawab: {{ $kp->nilai_seminar_rincian['tanya_jawab'] ?? '-' }})</td></tr>
      <tr><th>Keterangan Hasil Ujian</th><td><strong>{{ $kp->catatan_revisi === 'Lulus seminar tanpa revisi.' ? 'LULUS SEMINAR TANPA REVISI' : 'LULUS SEMINAR DENGAN REVISI' }}</strong> &mdash; {{ $kp->catatan_revisi === 'Lulus seminar tanpa revisi.' ? 'Laporan siap dilanjutkan ke tahap e-Sign Pengesahan akhir.' : 'Mahasiswa wajib memperbaiki naskah sesuai catatan revisi di bawah ini sebelum pengesahan akhir.' }}</td></tr>
      <tr><th>Catatan Revisi</th><td>{{ $kp->catatan_revisi }}</td></tr>
    </table>

    <div class="flex-row" style="justify-content:space-between;align-items:flex-end;margin-top:24px;">
      <div class="qr-box">
        {!! \App\Support\QrSvg::render($kp->berita_acara_qr, 88) !!}
        <div class="qr-meta">
          <strong>e-Sign Berita Acara Sah</strong>
          Kode QR: {{ $kp->berita_acara_qr }}<br>
          Waktu e-Sign: {{ $kp->berita_acara_signed_at?->format('d M Y H:i') }} WIB
        </div>
      </div>

      <div style="text-align:right;font-size:13px;">
        Dosen Pembimbing &amp; Penguji,<br><br><br>
        <strong><u>{{ $kp->dosen?->name ?? 'Prof. Dr. Rima Tri Wahyuningrum, S.T., M.T.' }}</u></strong><br>
        NIP. {{ $kp->dosen?->identifier ?? '197805122005012001' }}
      </div>
    </div>
  </div>
@endsection
