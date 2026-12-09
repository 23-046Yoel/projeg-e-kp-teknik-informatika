@extends('layouts.app')
@section('title', 'Surat Balasan Instansi (50:50) — Portal e-KP')
@section('heading', 'Surat Balasan Instansi (50:50)')
@section('subheading', 'Catat keputusan penerimaan atau penolakan dari instansi mitra (durasi maksimal pengurusan 1 minggu)')

@section('content')
  @if(!$kp)
    <div class="alert alert-warning">
      Anda belum memiliki pengajuan KP aktif. Silakan isi pengajuan terlebih dahulu di menu <strong>Pengajuan &amp; Surat KP</strong>.
    </div>
  @else
    <div class="card">
      <div class="card-header">
        <div>
          <h3>Surat Balasan Instansi (50:50) &amp; Batas Waktu 1 Minggu</h3>
          <p>
            Durasi maksimal pengajuan s.d. pengantaran surat ke instansi: <strong>1 Minggu</strong>
            @if($kp->surat_balasan_status === 'ditolak' && $kp->batas_surat_at)
              &bull; <span style="color:#dc2626;font-weight:600;">Ditolak: Jeda 3 hari s.d. {{ $kp->batas_surat_at->format('d M Y') }}</span>
            @elseif($kp->batas_surat_at)
              (Batas: <strong>{{ $kp->batas_surat_at->format('d M Y') }}</strong>)
            @endif
          </p>
        </div>
        <span class="badge badge-{{ $kp->surat_balasan_status === 'diterima' ? 'success' : ($kp->surat_balasan_status === 'ditolak' ? 'danger' : 'warning') }}">
          Balasan: {{ strtoupper($kp->surat_balasan_status ?? 'MENUNGGU') }}
        </span>
      </div>
      <form method="POST" action="{{ route('mahasiswa.surat_balasan.update') }}" style="display:flex;gap:10px;flex-wrap:wrap;align-items:end;">
        @csrf
        <div style="min-width:220px;">
          <label style="font-size:12px;">Keputusan Instansi (50:50)</label>
          <select name="surat_balasan_status" class="form-control" required>
            <option value="diterima" {{ $kp->surat_balasan_status === 'diterima' ? 'selected' : '' }}>Diterima oleh Instansi</option>
            <option value="ditolak" {{ $kp->surat_balasan_status === 'ditolak' ? 'selected' : '' }}>Ditolak oleh Instansi (Jeda 3 Hari)</option>
          </select>
        </div>
        <div style="flex:1;min-width:240px;">
          <label style="font-size:12px;">Catatan Surat Balasan (Opsional)</label>
          <input type="text" name="surat_balasan_catatan" class="form-control" value="{{ $kp->surat_balasan_catatan }}" placeholder="Contoh: Diterima di Divisi IT / Penuh..." />
        </div>
        <button type="submit" class="btn btn-primary btn-sm">Simpan Status Balasan</button>
      </form>
    </div>
  @endif
@endsection
