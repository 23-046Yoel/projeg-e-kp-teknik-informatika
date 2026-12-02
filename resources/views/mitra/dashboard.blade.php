@extends('layouts.app')
@section('title', 'Dashboard Mitra — Portal e-KP')
@section('heading', 'Dashboard Pembimbing Lapangan (Mitra)')
@section('subheading', ($user->instansi ?? 'Mitra Industri') . ' — Surat Pengantar Otomatis, e-Approval Logbook, & Nilai Lapangan KP-6a')

@section('content')
  <div class="guide-banner">
    <div>
      <div class="guide-banner-title">Tugas Pembimbing Lapangan (Mitra)</div>
      <div class="guide-banner-text">
        <strong>1)</strong> Setujui kegiatan mingguan mahasiswa di menu <strong>Persetujuan Logbook</strong> &rarr;
        <strong>2)</strong> Input <strong>Nilai Lapangan (KP-6a, bobot 40%)</strong> &rarr;
        <strong>3)</strong> Periksa &amp; beri catatan pada menu <strong>Cek Berkas &amp; Laporan KP</strong>.
      </div>
    </div>
    <a href="{{ route('mitra.logbook') }}" class="btn btn-primary btn-sm">Review Logbook &rarr;</a>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="label">Mahasiswa Magang Aktif</div>
      <div class="value">{{ $applications->count() }}</div>
      <div class="hint">Surat pengantar diterima via email otomatis</div>
    </div>
    <div class="stat-card">
      <div class="label">Logbook Belum Di-Approve</div>
      <div class="value">{{ $applications->flatMap->logbooks->whereNull('approved_mitra_at')->count() }}</div>
      <div class="hint">Menunggu persetujuan mentor lapangan</div>
    </div>
    <div class="stat-card">
      <div class="label">KP-6a Sudah Dinilai</div>
      <div class="value">{{ $applications->whereNotNull('nilai_lapangan')->count() }}</div>
      <div class="hint">Tanpa lembar kertas &amp; stempel basah</div>
    </div>
    <div class="stat-card">
      <div class="label">Status Integrasi</div>
      <div class="value">100%</div>
      <div class="hint">Paperless via Portal e-KP UTM</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <h3>Daftar Mahasiswa &amp; Surat Pengantar Masuk (Auto-Dispatch Email)</h3>
        <p>Surat pengantar resmi ber-QR Code dari Koordinator KP otomatis tampil begitu diterbitkan.</p>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Mahasiswa</th>
            <th>No. Surat Pengantar &amp; Judul KP</th>
            <th>e-Logbook Mitra</th>
            <th>Nilai KP-6a</th>
            <th>Aksi</th>
          </tr>
        </thead>
        <tbody>
          @forelse($applications as $app)
            <tr>
              <td><strong>{{ $app->mahasiswa->name }}</strong><br><small>{{ $app->mahasiswa->identifier }}</small></td>
              <td>
                <span class="badge badge-info">{{ $app->surat_pengantar_nomor }}</span><br>
                <small>{{ $app->judul_kp }}</small>
              </td>
              <td>{{ $app->logbooks->whereNotNull('approved_mitra_at')->count() }} / {{ $app->logbooks->count() }} disetujui</td>
              <td><strong>{{ $app->nilai_lapangan ?? 'Belum diisi' }}</strong></td>
              <td>
                <div class="action-stack">
                  <a href="{{ route('dokumen.surat_pengantar', $app) }}" class="btn btn-outline btn-sm">Surat Pengantar QR</a>
                  <a href="{{ route('mitra.logbook') }}" class="btn btn-primary btn-sm">Approve Logbook</a>
                  <a href="{{ route('mitra.nilai') }}" class="btn btn-success btn-sm">Nilai KP-6a</a>
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;color:var(--text-soft);">Belum ada surat pengantar mahasiswa yang dikirim ke mitra.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
