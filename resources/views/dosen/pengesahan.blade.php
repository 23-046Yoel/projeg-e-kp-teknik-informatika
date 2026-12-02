@extends('layouts.app')
@section('title', 'Verifikasi Berkas & Pengesahan — POV Dosen')
@section('heading', 'Verifikasi Berkas, Laporan & Pengesahan')
@section('subheading', 'Preview & download seluruh berkas mahasiswa sebelum melakukan pengesahan Lembar Pengesahan digital')

@section('content')
  @forelse($applications as $app)
    <div class="card">
      <div class="card-header">
        <div>
          <h3>{{ $app->mahasiswa->name }} ({{ $app->mahasiswa->identifier }})</h3>
          <p>{{ $app->judul_kp }} &mdash; {{ $app->nama_instansi }}</p>
        </div>
        <span class="badge badge-{{ $app->statusMeta()['badge'] }}">{{ $app->statusMeta()['label'] }}</span>
      </div>

      <table>
        <tr><th style="width:210px;">Catatan Revisi Seminar</th><td>{{ $app->catatan_revisi ?? '-' }}</td></tr>
        <tr>
          <th>Rekap Nilai (40% Mitra + 60% Ujian)</th>
          <td>Mitra (KP-6a): <strong>{{ $app->nilai_lapangan ?? '-' }}</strong> &bull; Ujian (KP-6b): <strong>{{ $app->nilai_seminar ?? '-' }}</strong></td>
        </tr>
        <tr>
          <th>Review Mitra / Koordinator</th>
          <td>
            Mitra: {{ $app->berkas_approved_mitra_at ? 'ACC (' . $app->catatan_berkas_mitra . ')' : 'Belum' }} &bull;
            Koordinator: {{ $app->berkas_approved_koordinator_at ? 'ACC (' . $app->catatan_berkas_koordinator . ')' : 'Belum' }}
          </td>
        </tr>
      </table>

      @include('partials.berkas_review_table', ['app' => $app, 'fokus' => request('fokus')])

      <div class="flex-row" style="margin-top:14px;align-items:flex-start;flex-wrap:wrap;gap:12px;">
        @if($app->status === 'menunggu_pengesahan')
          <form method="POST" action="{{ route('dosen.pengesahan.approve', $app) }}">
            @csrf
            <button type="submit" class="btn btn-success">1-Click e-Sign Lembar Pengesahan (Terbitkan e-Dossier &amp; Nilai Akhir)</button>
          </form>

          <details style="flex-basis:100%;margin-top:4px;">
            <summary style="cursor:pointer;color:var(--danger);font-size:13px;font-weight:600;">
              Tolak &amp; Kembalikan Naskah untuk Revisi Ulang
            </summary>
            <form method="POST" action="{{ route('dosen.pengesahan.reject', $app) }}" style="margin-top:8px;padding:12px;border:1px solid var(--danger-border);border-radius:6px;background:#fff5f5;">
              @csrf
              <div class="form-group" style="margin-bottom:8px;">
                <label style="font-size:12.5px;">Catatan Perbaikan untuk Mahasiswa <span class="req">*</span></label>
                <textarea name="catatan_revisi" rows="2" class="form-control" placeholder="Tuliskan bagian laporan atau lampiran yang wajib diperbaiki oleh mahasiswa..." required>{{ old('catatan_revisi') }}</textarea>
              </div>
              <button type="submit" class="btn btn-danger-outline btn-sm">
                Kembalikan ke Mahasiswa (Revisi Ulang)
              </button>
            </form>
          </details>
        @elseif($app->status === 'selesai')
          <span class="badge badge-success">Sudah Disahkan ({{ $app->pengesahan_signed_at?->format('d M Y H:i') }}) &bull; Nilai Akhir: {{ $app->nilai_akhir_angka }} ({{ $app->nilai_akhir_huruf }})</span>
          <a href="{{ route('dokumen.edossier', $app) }}" class="btn btn-primary btn-sm">Lihat e-Dossier</a>
        @else
          <span class="badge badge-warning">Menunggu tahapan seminar / upload laporan final selesai untuk e-Sign Pengesahan.</span>
        @endif
      </div>
    </div>
  @empty
    <div class="alert alert-info">Belum ada mahasiswa bimbingan aktif.</div>
  @endforelse
  @include('partials.preview_modal')
@endsection
