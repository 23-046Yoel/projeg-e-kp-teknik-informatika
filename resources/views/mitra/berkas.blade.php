@extends('layouts.app')
@section('title', 'Cek Berkas & Laporan KP — POV Mitra')
@section('heading', 'Pemeriksaan Berkas & Laporan KP Mahasiswa')
@section('subheading', 'Preview dan download seluruh berkas, lampiran logbook, serta laporan KP mahasiswa di instansi Anda')

@section('content')
  @forelse($applications as $app)
    <div class="card">
      <div class="card-header">
        <div>
          <h3>{{ $app->mahasiswa->name }} ({{ $app->mahasiswa->identifier }})</h3>
          <p>{{ $app->judul_kp }}</p>
        </div>
        @if($app->berkas_approved_mitra_at)
          <span class="badge badge-success">Sudah Diperiksa Mitra</span>
        @else
          <span class="badge badge-warning">Menunggu Pemeriksaan Mitra</span>
        @endif
      </div>

      @include('partials.berkas_review_table', ['app' => $app])

      <form method="POST" action="{{ route('mitra.berkas.acc', $app) }}" style="margin-top:16px;padding-top:14px;border-top:1px solid var(--border);">
        @csrf
        <div class="form-group">
          <label>Catatan / Komentar Pemeriksaan Berkas &amp; Laporan (Pembimbing Lapangan) <span class="req">*</span></label>
          <textarea name="catatan_berkas_mitra" rows="2" class="form-control" placeholder="Ketik komentar atau keterangan persetujuan berkas & laporan mahasiswa..." required>{{ old('catatan_berkas_mitra', $app->catatan_berkas_mitra) }}</textarea>
        </div>
        <button type="submit" class="btn btn-success btn-sm">Simpan Catatan &amp; Setujui Berkas (Mitra)</button>
      </form>
    </div>
  @empty
    <div class="alert alert-info">Belum ada mahasiswa magang aktif untuk diperiksa berkasnya.</div>
  @endforelse
  @include('partials.preview_modal')
@endsection
