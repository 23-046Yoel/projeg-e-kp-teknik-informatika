@extends('layouts.app')
@section('title', 'Mahasiswa Sudah Di-ACC KP — POV Koordinator')
@section('heading', 'Mahasiswa Sudah Di-ACC Melaksanakan KP')
@section('subheading', 'Daftar mahasiswa yang telah disetujui KP beserta Preview/Download seluruh berkas, logbook, dan laporannya')

@section('topbar_actions')
  <a href="{{ route('koordinator.pengajuan') }}" class="btn btn-primary btn-sm">Lihat Pengajuan Masuk &rarr;</a>
@endsection

@section('content')
  @if(isset($justSignedKp) && $justSignedKp)
    @include('partials.mitra_invite_preview', ['app' => $justSignedKp])
  @endif

  <div class="card">
    <div class="card-header">
      <div>
        <h3>Daftar Mahasiswa yang Sudah Di-ACC Melaksanakan KP</h3>
        <p>Klik <strong>Periksa Semua Berkas &amp; Laporan</strong> untuk preview/download e-Logbook, Berkas KP, Laporan KP, serta memberi catatan Koordinator.</p>
      </div>
      <span class="badge badge-success">{{ $approved->count() }} Mahasiswa Di-ACC</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Mahasiswa</th>
            <th>No. Surat Pengantar &amp; Mitra</th>
            <th>Berkas Upload Mahasiswa</th>
            <th>Progres &amp; Status</th>
            <th>Aksi &amp; Dokumen</th>
          </tr>
        </thead>
        <tbody>
          @forelse($approved as $app)
            @php $meta = $app->statusMeta(); @endphp
            <tr>
              <td>
                <strong>{{ $app->mahasiswa->name }}</strong><br>
                <small>{{ $app->mahasiswa->identifier }}</small><br>
                <span class="badge badge-success">Sudah Di-ACC KP</span>
              </td>
              <td>
                <strong>{{ $app->surat_pengantar_nomor }}</strong><br>
                <small>{{ $app->nama_instansi }} ({{ $app->email_instansi }})</small><br>
                @if($app->mitra_activated_at)
                  <span class="badge badge-success">Akun Mitra Aktif ({{ $app->mitra?->name }})</span><br>
                @elseif($app->mitra_invite_token)
                  <span class="badge badge-warning">Menunggu Aktivasi Mitra</span>
                  <small style="display:block;color:var(--text-soft);">Kode Akses: <code>{{ $app->mitra_invite_code }}</code></small>
                @endif
                <small style="color:var(--text-soft);">Di-ACC: {{ $app->surat_pengantar_signed_at?->format('d M Y H:i') }}</small>
                @if($app->mitra_activated_at)
                  <br><span class="badge badge-success">Akun Mitra Aktif</span>
                @elseif($app->mitra_invite_code)
                  <br><span class="badge badge-warning">Mitra Belum Aktivasi ({{ $app->mitra_invite_code }})</span>
                @endif
                @if($app->catatan_validasi)
                  <br><small style="color:var(--text-muted);"><strong>Catatan:</strong> {{ $app->catatan_validasi }}</small>
                @endif
              </td>
              <td>
                <small>
                  Bukti SKS: <strong>{{ $app->bukti_sks_path ? 'Ada' : '-' }}</strong> &bull;
                  Lampiran Logbook: <strong>{{ $app->logbooks->whereNotNull('lampiran_path')->count() }}</strong><br>
                  Berkas KP: <strong>{{ $app->berkas_kp_nama ?? 'Belum' }}</strong><br>
                  Laporan: <strong>{{ $app->laporan_final_nama ?? 'Belum' }}</strong>
                </small>
              </td>
              <td>
                <span class="badge badge-{{ $meta['badge'] }}">{{ $meta['label'] }}</span><br>
                <small style="color:var(--text-soft);">e-Logbook ACC: {{ $app->approvedLogbookCount() }} / {{ $app->logbooks->count() }}</small><br>
                <small style="color:var(--text-soft);">
                  Cek Berkas:
                  {{ $app->berkas_approved_koordinator_at ? 'Sudah Di-ACC Koordinator' : 'Belum Dicek' }}
                </small>
                @if($app->nilai_akhir_angka)
                  <br><small><strong>Nilai Akhir: {{ $app->nilai_akhir_angka }} ({{ $app->nilai_akhir_huruf }})</strong></small>
                @endif
              </td>
              <td>
                <div class="action-stack">
                  <a href="{{ route('koordinator.berkas.show', $app) }}" class="btn btn-primary btn-sm">Periksa Semua Berkas &amp; Laporan</a>
                  <a href="{{ route('dokumen.surat_pengantar', $app) }}" class="btn btn-outline btn-sm">Surat Pengantar QR</a>
                  @if($app->edossier_kode)
                    <a href="{{ route('dokumen.edossier', $app) }}" class="btn btn-success btn-sm">Bundel e-Dossier</a>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;color:var(--text-soft);">Belum ada mahasiswa yang di-ACC melaksanakan KP.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
