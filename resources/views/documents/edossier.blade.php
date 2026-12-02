@extends('layouts.app')
@section('title', 'Bundel e-Dossier — ' . $kp->edossier_kode)
@section('heading', 'Bundel Arsip Digital (e-Dossier)')
@section('subheading', 'Rekapitulasi berkas kelengkapan Kerja Praktik terverifikasi QR Code')

@section('topbar_actions')
  <button type="button" onclick="window.print()" class="btn btn-primary btn-sm no-print">Cetak / Simpan PDF</button>
@endsection

@section('content')
  <div class="doc-paper">
    <div class="doc-kop">
      <img src="{{ asset('images/logo-utm.png') }}" alt="Logo Universitas Trunojoyo Madura" />
      <div class="doc-kop-text">
        <h2>UNIVERSITAS TRUNOJOYO MADURA &mdash; FAKULTAS TEKNIK</h2>
        <h2>ARSIP TERPADU KERJA PRAKTIK (e-DOSSIER)</h2>
        <p>Program Studi S-1 Teknik Informatika &bull; Jl. Raya Telang, Kamal, Bangkalan</p>
      </div>
    </div>

    <div class="alert alert-success" style="font-family:'Segoe UI',sans-serif;">
      Bundel arsip <strong>{{ $kp->edossier_kode }}</strong> telah lengkap dan nilai akhir telah disinkronkan ke SIAKAD.
    </div>

    <table>
      <tr><th style="width:210px;">Nama / NIM</th><td><strong>{{ $kp->mahasiswa->name }}</strong> ({{ $kp->mahasiswa->identifier }})</td></tr>
      <tr><th>Judul KP</th><td>{{ $kp->judul_kp }}</td></tr>
      <tr><th>Mitra Industri</th><td>{{ $kp->nama_instansi }} (Pembimbing: {{ $kp->mitra?->name ?? ($kp->nama_pembimbing_mitra ?: '-') }})</td></tr>
      <tr><th>Dosen Pembimbing</th><td>{{ $kp->dosen?->name }}</td></tr>
      <tr><th>Nilai Akhir SIAKAD</th><td><strong>{{ $kp->nilai_akhir_angka }} (Huruf Mutu: {{ $kp->nilai_akhir_huruf }})</strong> &mdash; Sinkron: {{ $kp->siakad_pushed_at?->format('d M Y H:i') }}</td></tr>
    </table>

    <h4 style="margin:18px 0 8px;">Daftar Dokumen dalam Bundel e-Dossier:</h4>
    <table>
      <thead>
        <tr>
          <th>Komponen Berkas</th>
          <th>Nomor / Keterangan</th>
          <th>Status Verifikasi</th>
        </tr>
      </thead>
      <tbody>
        <tr><td>1. Surat Pengantar KP</td><td>{{ $kp->surat_pengantar_nomor }}</td><td>QR: {{ $kp->surat_pengantar_qr }}</td></tr>
        <tr><td>2. Rekap e-Logbook Bimbingan</td><td>{{ $kp->logbooks->count() }} entri tercatat</td><td>Disetujui Dosen &amp; Mitra</td></tr>
        <tr><td>3. Lembar Nilai Lapangan (KP-6a)</td><td>Skor: {{ $kp->nilai_lapangan }} (bobot 40%)</td><td>Terverifikasi Pembimbing Mitra</td></tr>
        <tr><td>4. Berita Acara (KP-5) &amp; Nilai Seminar (KP-6b)</td><td>{{ $kp->berita_acara_nomor }} (Skor: {{ $kp->nilai_seminar }}, 60%)</td><td>QR: {{ $kp->berita_acara_qr }}</td></tr>
        <tr><td>5. Lembar Pengesahan &amp; Laporan Final</td><td>{{ $kp->laporan_final_nama }}</td><td>QR: {{ $kp->pengesahan_qr }}</td></tr>
      </tbody>
    </table>

    <div class="flex-row" style="justify-content:space-between;align-items:flex-end;margin-top:24px;">
      <div class="qr-box">
        {!! \App\Support\QrSvg::render($kp->edossier_qr, 88) !!}
        <div class="qr-meta">
          <strong>e-Dossier Terverifikasi</strong>
          Kode Paket: {{ $kp->edossier_kode }}<br>
          Kode QR: {{ $kp->edossier_qr }}<br>
          Tanggal Terbit: {{ $kp->edossier_packaged_at?->format('d M Y H:i') }} WIB
        </div>
      </div>

      <div class="flex-row no-print">
        <a href="{{ route('dokumen.kuitansi', $kp) }}" class="btn btn-success btn-sm">Lihat e-Kuitansi KP-7</a>
        <a href="{{ route('verifikasi.qr', $kp->edossier_qr) }}" class="btn btn-outline btn-sm">Cek QR Publik</a>
      </div>
    </div>
  </div>
@endsection
