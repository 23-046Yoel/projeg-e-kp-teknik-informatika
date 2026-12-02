@extends('layouts.app')
@section('title', 'e-Kuitansi KP-7 — ' . $kp->kuitansi_nomor)
@section('heading', 'Tanda Terima Digital (e-Kuitansi KP-7)')
@section('subheading', 'Bukti sah penyelesaian pengumpulan laporan Kerja Praktik')

@section('topbar_actions')
  <a href="{{ route('verifikasi.qr', $kp->kuitansi_qr) }}" class="btn btn-outline btn-sm no-print">Cek QR Publik</a>
  <button type="button" onclick="window.print()" class="btn btn-primary btn-sm no-print">Cetak / Simpan PDF</button>
@endsection

@section('content')
  <div class="doc-paper">
    <div class="doc-kop">
      <img src="{{ asset('images/logo-utm.png') }}" alt="Logo Universitas Trunojoyo Madura" />
      <div class="doc-kop-text">
        <h2>UNIVERSITAS TRUNOJOYO MADURA &mdash; FAKULTAS TEKNIK</h2>
        <h2>TANDA TERIMA PENYERAHAN LAPORAN KERJA PRAKTIK (KP-7)</h2>
        <p>Program Studi S-1 Teknik Informatika &bull; Jl. Raya Telang, Kamal, Bangkalan</p>
      </div>
    </div>

    <p style="text-align:center;margin-top:0;font-size:13px;">Nomor Bukti Digital: <strong>{{ $kp->kuitansi_nomor }}</strong></p>

    <p>Telah diterima dan diarsipkan secara elektronik melalui Sistem Informasi Kerja Praktik Universitas Trunojoyo Madura seluruh kelengkapan Kerja Praktik atas nama:</p>

    <table>
      <tr><th style="width:200px;">Nama Mahasiswa</th><td><strong>{{ $kp->mahasiswa->name }}</strong></td></tr>
      <tr><th>NIM / Prodi</th><td>{{ $kp->mahasiswa->identifier }} &bull; {{ $kp->mahasiswa->prodi }}</td></tr>
      <tr><th>Judul KP</th><td>{{ $kp->judul_kp }}</td></tr>
      <tr><th>Kode Bundel e-Dossier</th><td><strong>{{ $kp->edossier_kode }}</strong></td></tr>
      <tr><th>Nilai Akhir SIAKAD</th><td><strong>{{ $kp->nilai_akhir_angka }} (Huruf Mutu: {{ $kp->nilai_akhir_huruf }})</strong></td></tr>
      <tr><th>Waktu Terbit</th><td>{{ $kp->siakad_pushed_at?->format('d M Y, H:i') }} WIB</td></tr>
    </table>

    <div class="flex-row" style="justify-content:space-between;align-items:flex-end;margin-top:26px;">
      <div class="qr-box">
        {!! \App\Support\QrSvg::render($kp->kuitansi_qr, 88) !!}
        <div class="qr-meta">
          <strong>Tanda Terima Digital Sah</strong>
          Nomor: {{ $kp->kuitansi_nomor }}<br>
          Kode QR: {{ $kp->kuitansi_qr }}<br>
          Terverifikasi Sistem e-KP
        </div>
      </div>

      <div style="text-align:right;font-size:13px;">
        Bangkalan, {{ $kp->siakad_pushed_at?->format('d M Y') }}<br>
        Koordinator KP Prodi Teknik Informatika,<br><br><br>
        <strong><u>{{ $kp->koordinator?->name ?? 'Dwi Kuswanto, S.Pd., M.T.' }}</u></strong><br>
        NIP. {{ $kp->koordinator?->identifier ?? '198203152008121002' }}
      </div>
    </div>
  </div>
@endsection
