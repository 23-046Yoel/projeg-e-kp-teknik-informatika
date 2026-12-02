@extends('layouts.app')
@section('title', 'Dashboard Dosen — Portal e-KP')
@section('heading', 'Dashboard Dosen Pembimbing & Penguji')
@section('subheading', 'Pantau antrean e-Approval logbook, seminar KP terjadwal, dan e-Sign Lembar Pengesahan')

@section('content')
  <div class="guide-banner">
    <div>
      <div class="guide-banner-title">Tugas Dosen Pembimbing &amp; Penguji</div>
      <div class="guide-banner-text">
        <strong>1)</strong> Setujui bimbingan di <strong>Review e-Logbook</strong> (otomatis terbit jadwal seminar) &rarr;
        <strong>2)</strong> Input nilai ujian di <strong>Seminar, KP-6b &amp; KP-5</strong> &rarr;
        <strong>3)</strong> Periksa laporan final &amp; e-Sign di <strong>Verifikasi &amp; Pengesahan</strong>.
      </div>
    </div>
    <a href="{{ route('dosen.logbook') }}" class="btn btn-primary btn-sm">Review Logbook &rarr;</a>
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="label">Mahasiswa Bimbingan</div>
      <div class="value">{{ $applications->count() }}</div>
      <div class="hint">Aktif &amp; selesai bimbingan</div>
    </div>
    <div class="stat-card">
      <div class="label">Logbook Belum Di-Approve</div>
      <div class="value">{{ $pendingLogbooks }}</div>
      <div class="hint">Menunggu e-Approval Dosen</div>
    </div>
    <div class="stat-card">
      <div class="label">Seminar Terjadwal</div>
      <div class="value">{{ $applications->where('status', 'seminar_terjadwal')->count() }}</div>
      <div class="hint">Siap input KP-6b &amp; e-Sign KP-5</div>
    </div>
    <div class="stat-card">
      <div class="label">Menunggu e-Sign Pengesahan</div>
      <div class="value">{{ $applications->where('status', 'menunggu_pengesahan')->count() }}</div>
      <div class="hint">Revisi final sudah diunggah</div>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <h3>Daftar Mahasiswa Bimbingan &amp; Pengujian</h3>
        <p>Dosen melakukan persetujuan logbook, penilaian ujian seminar, dan tanda tangan digital di satu tempat.</p>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Mahasiswa</th>
            <th>Instansi &amp; Judul KP</th>
            <th>Logbook Disetujui</th>
            <th>Nilai (Mitra / Ujian)</th>
            <th>Status</th>
            <th>Aksi Cepat</th>
          </tr>
        </thead>
        <tbody>
          @forelse($applications as $app)
            @php $meta = $app->statusMeta(); @endphp
            <tr>
              <td><strong>{{ $app->mahasiswa->name }}</strong><br><small>{{ $app->mahasiswa->identifier }}</small></td>
              <td><strong>{{ $app->nama_instansi }}</strong><br><small>{{ $app->judul_kp }}</small></td>
              <td>{{ $app->approvedLogbookCount() }} / {{ $app->logbooks->count() }}</td>
              <td>KP-6a: <strong>{{ $app->nilai_lapangan ?? '-' }}</strong><br>KP-6b: <strong>{{ $app->nilai_seminar ?? '-' }}</strong></td>
              <td><span class="badge badge-{{ $meta['badge'] }}">{{ $meta['label'] }}</span></td>
              <td>
                @if($app->status === 'pelaksanaan')
                  <a href="{{ route('dosen.logbook') }}" class="btn btn-primary btn-sm">Review Logbook</a>
                @elseif($app->status === 'seminar_terjadwal')
                  <a href="{{ route('dosen.seminar') }}" class="btn btn-accent btn-sm">Input Nilai &amp; KP-5</a>
                @elseif($app->status === 'menunggu_pengesahan')
                  <a href="{{ route('dosen.pengesahan') }}" class="btn btn-success btn-sm">e-Sign Pengesahan</a>
                @elseif($app->status === 'selesai')
                  <a href="{{ route('dokumen.edossier', $app) }}" class="btn btn-outline btn-sm">Lihat e-Dossier</a>
                @else
                  <span style="color:var(--text-soft);font-size:0.8rem;">Menunggu tahap berikutnya</span>
                @endif
              </td>
            </tr>
          @empty
            <tr><td colspan="6" style="text-align:center;color:var(--text-soft);">Belum ada mahasiswa bimbingan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
