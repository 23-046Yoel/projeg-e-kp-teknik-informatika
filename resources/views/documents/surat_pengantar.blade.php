@extends('layouts.app')
@section('title', 'Surat Pengantar Digital — ' . $kp->surat_pengantar_nomor)
@section('heading', 'Surat Pengantar Kerja Praktik')
@section('subheading', 'Dokumen pengantar resmi yang ditandatangani secara digital dan terverifikasi QR Code')

@section('topbar_actions')
  <a href="{{ route('verifikasi.qr', $kp->surat_pengantar_qr) }}" class="btn btn-outline btn-sm no-print">Cek QR Publik</a>
  <button type="button" onclick="window.print()" class="btn btn-primary btn-sm no-print">Cetak / Simpan PDF</button>
@endsection

@section('content')
  <div class="doc-paper">
    <div class="doc-kop">
      <img src="{{ asset('images/logo-utm.png') }}" alt="Logo Universitas Trunojoyo Madura" />
      <div class="doc-kop-text">
        <h2>KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI</h2>
        <h2>UNIVERSITAS TRUNOJOYO MADURA &mdash; FAKULTAS TEKNIK</h2>
        <p>Program Studi S-1 Teknik Informatika &bull; Jl. Raya Telang, Kamal, Bangkalan, Jawa Timur 69162</p>
      </div>
    </div>

    <p style="text-align:center;font-weight:700;text-decoration:underline;margin-bottom:4px;">SURAT PENGANTAR KERJA PRAKTIK</p>
    <p style="text-align:center;margin-top:0;font-size:13px;">Nomor: {{ $kp->surat_pengantar_nomor }}</p>

    <p>Kepada Yth.<br><strong>Pimpinan / HRD {{ $kp->nama_instansi }}</strong><br>{{ $kp->alamat_instansi }}</p>

    <p>Dengan hormat, kami menerangkan bahwa mahasiswa Program Studi S-1 Teknik Informatika Universitas Trunojoyo Madura di bawah ini telah memenuhi syarat akademik (&ge; 80 SKS tervalidasi Koordinator KP) untuk melaksanakan Kerja Praktik:</p>

    <table>
      <tr><th style="width:180px;">Nama Mahasiswa</th><td><strong>{{ $kp->mahasiswa->name }}</strong></td></tr>
      <tr><th>NIM / Status</th><td>{{ $kp->mahasiswa->identifier }} &bull; Status: Aktif (Terverifikasi Koordinator KP)</td></tr>
      <tr><th>Judul Rencana KP</th><td>{{ $kp->judul_kp }}</td></tr>
      <tr><th>Periode Pelaksanaan</th><td>{{ $kp->tanggal_mulai->format('d M Y') }} s.d. {{ $kp->tanggal_selesai->format('d M Y') }}</td></tr>
      <tr><th>Dosen Pembimbing</th><td>{{ $kp->dosen?->name ?? 'Prof. Dr. Rima Tri Wahyuningrum, S.T., M.T.' }}</td></tr>
    </table>

    <p style="margin-top:16px;">Surat ini ditandatangani secara elektronik (<em>e-Sign</em>) dan dikirimkan ke alamat email resmi instansi mitra <code>{{ $kp->email_instansi }}</code> melalui Sistem Informasi Kerja Praktik UTM.</p>

    <div class="flex-row" style="justify-content:space-between;align-items:flex-end;margin-top:24px;">
      <div class="qr-box">
        {!! \App\Support\QrSvg::render($kp->surat_pengantar_qr, 88) !!}
        <div class="qr-meta">
          <strong>Tanda Tangan Elektronik Sah</strong>
          Kode QR: {{ $kp->surat_pengantar_qr }}<br>
          Waktu e-Sign: {{ $kp->surat_pengantar_signed_at?->format('d M Y H:i') }} WIB
        </div>
      </div>

      <div style="text-align:right;font-size:13px;">
        Bangkalan, {{ $kp->surat_pengantar_signed_at?->format('d M Y') }}<br>
        Koordinator Kerja Praktik,<br><br><br>
        <strong><u>{{ $kp->koordinator?->name ?? 'Dwi Kuswanto, S.Pd., M.T.' }}</u></strong><br>
        NIP. {{ $kp->koordinator?->identifier ?? '198203152008121002' }}
      </div>
    </div>
  </div>

  @if($kp->mitra_invite_token && !$kp->mitra_activated_at)
    <div class="card no-print" style="max-width:820px;margin:16px auto 0;">
      <div class="card-header">
        <div>
          <h3>Undangan Akses Portal untuk Pembimbing Lapangan (Mitra)</h3>
          <p>Surat ini sekaligus membawa kode undangan agar Pembimbing Mitra dapat mengaktifkan akunnya di Portal e-KP.</p>
        </div>
        <span class="badge badge-warning">Kode Akses: {{ $kp->mitra_invite_code }}</span>
      </div>
      <div style="font-size:13px;">
        <strong>Email Login Mitra:</strong> <code>{{ $kp->mitra?->email ?? $kp->email_instansi }}</code><br>
        <strong>Tautan Aktivasi Pembimbing Mitra:</strong>
        <a href="{{ route('mitra.aktivasi', $kp->mitra_invite_token) }}" target="_blank">{{ route('mitra.aktivasi', $kp->mitra_invite_token) }}</a>
      </div>
    </div>
  @endif
@endsection
