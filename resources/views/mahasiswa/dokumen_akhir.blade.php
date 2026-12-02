@extends('layouts.app')
@section('title', 'e-Dossier & e-Kuitansi KP-7 — Portal e-KP')
@section('heading', 'Bundel e-Dossier & Tanda Terima (KP-7)')
@section('subheading', 'Arsip digital kelengkapan KP, rekap nilai SIAKAD, dan bukti tanda terima KP-7')

@section('content')
  @if(!$kp || $kp->status !== 'selesai')
    <div class="alert alert-info">
      Bundel <strong>e-Dossier</strong> dan <strong>e-Kuitansi KP-7</strong> akan diterbitkan otomatis oleh sistem setelah Dosen Pembimbing melakukan <strong>e-Sign Lembar Pengesahan</strong>.
    </div>
  @else
    <div class="alert alert-success">
      <strong>Selamat! Pengumpulan KP Anda Selesai 100% Digital.</strong> Nilai akhir telah dikirim otomatis ke SIAKAD (<strong>Auto-Push</strong>).
    </div>

    <div class="two-col-even">
      <div class="card">
        <div class="card-header">
          <div>
            <h3>Hasil Auto-Packaging e-Dossier &amp; Nilai SIAKAD</h3>
            <p>Seluruh berkas KP digabung otomatis menjadi satu arsip terverifikasi QR Code.</p>
          </div>
          <span class="badge badge-success">{{ $kp->edossier_kode }}</span>
        </div>

        <table>
          <tr><th style="width:200px;">Nilai Lapangan (KP-6a — 40%)</th><td>{{ $kp->nilai_lapangan }}</td></tr>
          <tr><th>Nilai Seminar (KP-6b — 60%)</th><td>{{ $kp->nilai_seminar }}</td></tr>
          <tr><th>Nilai Akhir SIAKAD</th><td><strong>{{ $kp->nilai_akhir_angka }} (Huruf Mutu: {{ $kp->nilai_akhir_huruf }})</strong></td></tr>
          <tr><th>Status Push SIAKAD</th><td><span class="badge badge-success">Terkirim Otomatis ({{ $kp->siakad_pushed_at?->format('d M Y H:i') }})</span></td></tr>
          <tr><th>Isi Bundel e-Dossier</th><td>KP-5, KP-6a, KP-6b, Lembar Pengesahan e-Sign, &amp; {{ $kp->laporan_final_nama }}</td></tr>
        </table>

        <div class="flex-row" style="margin-top:16px;">
          <a href="{{ route('dokumen.edossier', $kp) }}" class="btn btn-primary">Lihat Bundel e-Dossier (QR)</a>
          <a href="{{ route('dokumen.kuitansi', $kp) }}" class="btn btn-success">Cetak / Unduh e-Kuitansi KP-7</a>
          <a href="{{ route('dokumen.laporan', $kp) }}" class="btn btn-outline">Unduh Laporan PDF</a>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div>
            <h3>Bukti Tanda Terima Digital (KP-7)</h3>
            <p>Nomor: {{ $kp->kuitansi_nomor }}</p>
          </div>
        </div>
        <div class="qr-box">
          {!! \App\Support\QrSvg::render($kp->kuitansi_qr, 96) !!}
          <div class="qr-meta">
            <strong>{{ $kp->kuitansi_nomor }}</strong>
            QR Verifikasi: {{ $kp->kuitansi_qr }}<br>
            Sah &amp; 100% Paperless (Tanpa Setor ke HIMA)
          </div>
        </div>
        <div style="margin-top:12px;">
          <a href="{{ route('verifikasi.qr', $kp->kuitansi_qr) }}" class="btn btn-outline btn-sm">Cek Keaslian QR Publik</a>
        </div>
      </div>
    </div>
  @endif
@endsection
