@extends('layouts.app')
@section('title', 'Dashboard TU — Penerbitan Surat Pengantar KP')
@section('heading', 'Dashboard Tata Usaha (TU) Prodi')
@section('subheading', 'Periksa bukti SKS (> 80 SKS) dan terbitkan Surat Pengantar KP resmi dari kampus')

@section('content')
  @if($pending->count() > 0)
    <div id="tuNotifPopup" style="position:fixed;inset:0;background:rgba(15,23,42,0.55);z-index:9999;display:flex;align-items:center;justify-content:center;padding:16px;">
      <div style="background:#fff;border-radius:12px;max-width:440px;width:100%;padding:22px;box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <h3 style="margin:0 0 8px;color:#0f172a;">Notifikasi Permintaan Surat Pengantar</h3>
        <p style="margin:0 0 16px;color:#334155;font-size:14px;">
          Terdapat <strong>{{ $pending->count() }}</strong> mahasiswa yang mengajukan permintaan Surat Pengantar KP dan menunggu ACC Tata Usaha.
        </p>
        <div style="display:flex;gap:8px;justify-content:flex-end;">
          <button type="button" class="btn btn-primary btn-sm" onclick="document.getElementById('tuNotifPopup').style.display='none'">Mengerti</button>
        </div>
      </div>
    </div>
  @endif

  <div class="card" style="margin-bottom:16px;">
    <div class="card-header">
      <div>
        <h3>Antrean Permintaan Surat Pengantar KP</h3>
        <p>Tugas TU: memverifikasi bukti SKS (&gt; 80 SKS) dan menerbitkan Surat Pengantar Kampus.</p>
      </div>
      <span class="badge badge-warning">{{ $pending->count() }} Menunggu TU</span>
    </div>

    @forelse($pending as $app)
      <div style="border:1px solid var(--border, #e2e8f0);border-radius:10px;padding:14px;margin-bottom:12px;">
        <div style="display:flex;justify-content:space-between;align-items:start;flex-wrap:wrap;gap:10px;">
          <div>
            <strong>{{ $app->mahasiswa->name }} ({{ $app->mahasiswa->identifier }})</strong><br>
            <small>{{ $app->nama_mitra }} &bull; {{ $app->judul_kp }}</small><br>
            <small>SKS: <strong>{{ $app->sks_tervalidasi }} SKS</strong></small>
          </div>
          <div style="display:flex;gap:6px;flex-wrap:wrap;">
            @if($app->bukti_sks_path)
              <a href="{{ route('dokumen.lampiran', [$app, 'bukti-sks']) }}" target="_blank" class="btn btn-outline btn-sm">Lihat Bukti SKS</a>
            @endif
            <form method="POST" action="{{ route('tu.surat.approve', $app) }}">
              @csrf
              <button type="submit" class="btn btn-success btn-sm">ACC &amp; Terbitkan Surat Pengantar</button>
            </form>
          </div>
        </div>
      </div>
    @empty
      <div class="alert alert-info" style="margin-bottom:0;">Belum ada permintaan Surat Pengantar KP yang menunggu TU.</div>
    @endforelse
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <h3>Surat Pengantar Kampus yang Sudah Diterbitkan</h3>
        <p>Daftar surat pengantar KP yang telah disetujui dan diterbitkan oleh Tata Usaha.</p>
      </div>
    </div>
    @if($issued->isEmpty())
      <div class="alert alert-info" style="margin-bottom:0;">Belum ada surat pengantar yang diterbitkan.</div>
    @else
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Mahasiswa</th>
              <th>Instansi Mitra</th>
              <th>Nomor Surat</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($issued as $app)
              <tr>
                <td><strong>{{ $app->mahasiswa->name }}</strong><br><small>{{ $app->mahasiswa->identifier }}</small></td>
                <td>{{ $app->nama_mitra }}</td>
                <td>{{ $app->surat_pengantar_nomor }}</td>
                <td>
                  <a href="{{ route('dokumen.surat_pengantar', $app) }}" target="_blank" class="btn btn-outline btn-sm">Lihat Surat</a>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @endif
  </div>
@endsection
