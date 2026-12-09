@extends('layouts.app')
@section('title', 'Dasbor Pantau Terpusat — POV Koordinator KP')
@section('heading', 'Monitoring Kerja Praktik Terpusat')
@section('subheading', 'Periode Aktif: ' . \App\Models\KpSetting::getValue('periode_aktif', 'Semester Ganjil 2026/2027') . ' — Batas Pengumpulan: ' . \App\Models\KpSetting::getValue('batas_pengumpulan', '11 November 2026, Pukul 14.00 WIB'))

@section('topbar_actions')
  <a href="{{ route('koordinator.pengajuan') }}" class="btn btn-primary btn-sm">
    Pengajuan Masuk ({{ $stats['menunggu_surat'] }})
  </a>
  <a href="{{ route('koordinator.acc') }}" class="btn btn-outline btn-sm">
    Sudah Di-ACC ({{ $stats['berjalan'] + $stats['selesai'] }})
  </a>
@endsection

@section('content')
  @if(($stats['menunggu_surat'] ?? 0) > 0)
    <div id="kpNotifPopup" style="position:fixed;inset:0;background:rgba(15,23,42,0.55);z-index:9999;display:flex;align-items:center;justify-content:center;padding:16px;">
      <div style="background:#fff;border-radius:12px;max-width:440px;width:100%;padding:22px;box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <h3 style="margin:0 0 8px;color:#0f172a;">Notifikasi Pendaftar KP Baru</h3>
        <p style="margin:0 0 16px;color:#334155;font-size:14px;">
          Terdapat <strong>{{ $stats['menunggu_surat'] }}</strong> mahasiswa yang baru mendaftar KP dan menunggu validasi serta penerbitan Surat Pengantar (durasi maks. 1 minggu).
        </p>
        <div style="display:flex;gap:8px;justify-content:flex-end;">
          <button type="button" class="btn btn-outline btn-sm" onclick="document.getElementById('kpNotifPopup').style.display='none'">Tutup</button>
          <a href="{{ route('koordinator.pengajuan') }}" class="btn btn-primary btn-sm">Lihat Pengajuan Masuk &rarr;</a>
        </div>
      </div>
    </div>
    <div class="alert alert-warning" style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;margin-bottom:16px;">
      <div>
        <strong>Notifikasi Pendaftar KP Baru:</strong> Terdapat <strong>{{ $stats['menunggu_surat'] }}</strong> pengajuan KP menunggu validasi &amp; penerbitan Surat Pengantar (durasi maksimal 1 minggu).
      </div>
      <a href="{{ route('koordinator.pengajuan') }}" class="btn btn-primary btn-sm">Lihat Pengajuan Masuk &rarr;</a>
    </div>
  @endif
  <div class="guide-banner">
    <div>
      <div class="guide-banner-title">Ringkasan Alur Koordinator KP</div>
      <div class="guide-banner-text">
        Periksa pengajuan &amp; bukti SKS di menu <strong>Pengajuan KP Masuk</strong>, pantau berkas/logbook mahasiswa aktif di <strong>Mahasiswa Sudah Di-ACC KP</strong>, dan perbarui template/periode di menu <strong>Berkas, Template &amp; Periode</strong>.
      </div>
    </div>
    <a href="{{ route('koordinator.pengajuan') }}" class="btn btn-primary btn-sm">Periksa Antrean Masuk &rarr;</a>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="label">Total Pengajuan KP</div>
      <div class="value">{{ $stats['total'] }}</div>
      <div class="hint">Terdaftar di Portal e-KP</div>
    </div>
    <div class="stat-card">
      <div class="label">Menunggu Verifikasi &amp; ACC</div>
      <div class="value">{{ $stats['menunggu_surat'] }}</div>
      <div class="hint">Perlu cek bukti SKS &amp; surat mitra</div>
    </div>
    <div class="stat-card">
      <div class="label">Proses Berjalan</div>
      <div class="value">{{ $stats['berjalan'] }}</div>
      <div class="hint">e-Logbook, Seminar &amp; Pengesahan</div>
    </div>
    <div class="stat-card">
      <div class="label">Selesai &amp; Nilai Akhir Masuk</div>
      <div class="value">{{ $stats['selesai'] }}</div>
      <div class="hint">e-Dossier &amp; e-Kuitansi KP-7 terbit</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <h3>Monitoring Mahasiswa KP Real-Time</h3>
        <p>Pantau progres setiap mahasiswa mulai dari pengajuan, pelaksanaan, penilaian, hingga penerbitan e-Dossier.</p>
      </div>
    </div>

    <form method="GET" action="{{ route('koordinator.dashboard') }}" class="flex-row" style="margin-bottom:14px;">
      <input type="text" name="q" value="{{ $search }}" class="form-control" style="max-width:260px;" placeholder="Cari nama, NIM, atau mitra..." />
      <select name="status" class="form-control" style="max-width:240px;">
        <option value="">-- Semua Status --</option>
        @foreach(\App\Models\KpApplication::STATUS_META as $key => $meta)
          <option value="{{ $key }}" {{ $statusFilter === $key ? 'selected' : '' }}>{{ $meta['label'] }}</option>
        @endforeach
      </select>
      <button type="submit" class="btn btn-primary btn-sm">Filter</button>
      @if($search || $statusFilter)
        <a href="{{ route('koordinator.dashboard') }}" class="btn btn-outline btn-sm">Reset</a>
      @endif
    </form>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Mahasiswa</th>
            <th>Mitra &amp; Judul KP</th>
            <th>Nilai Akhir</th>
            <th>Status</th>
            <th>Aksi / Arsip</th>
          </tr>
        </thead>
        <tbody>
          @forelse($applications as $app)
            @php $meta = $app->statusMeta(); @endphp
            <tr>
              <td><strong>{{ $app->mahasiswa->name }}</strong><br><small style="color:var(--text-soft);">{{ $app->mahasiswa->identifier }}</small></td>
              <td><strong>{{ $app->nama_instansi }}</strong><br><small style="color:var(--text-muted);">{{ \Illuminate\Support\Str::limit($app->judul_kp, 65) }}</small></td>
              <td>
                @if($app->nilai_akhir_angka)
                  <strong>{{ $app->nilai_akhir_angka }} ({{ $app->nilai_akhir_huruf }})</strong><br>
                @else
                  <span style="color:var(--text-soft);">-</span>
                @endif
              </td>
              <td><span class="badge badge-{{ $meta['badge'] }}">{{ $meta['label'] }}</span></td>
              <td>
                @if($app->edossier_kode)
                  <div class="flex-row" style="gap:6px;">
                    <a href="{{ route('dokumen.edossier', $app) }}" class="btn btn-success btn-sm">e-Dossier</a>
                    <a href="{{ route('koordinator.berkas.show', $app) }}" class="btn btn-outline btn-sm">Berkas</a>
                  </div>
                @elseif($app->surat_pengantar_qr)
                  <a href="{{ route('koordinator.berkas.show', $app) }}" class="btn btn-outline btn-sm">Periksa Berkas</a>
                @elseif($app->status === 'menunggu_surat')
                  <a href="{{ route('koordinator.pengajuan') }}" class="btn btn-primary btn-sm">Verifikasi</a>
                @else
                  <span style="color:var(--text-soft);">-</span>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;color:var(--text-soft);">Data tidak ditemukan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @include('partials.logs', ['logs' => $logs])
@endsection
