@extends('layouts.app')
@section('title', 'Periksa Berkas & Laporan — ' . $kp->mahasiswa->name)
@section('heading', 'Pemeriksaan Berkas, e-Logbook & Laporan Mahasiswa')
@section('subheading', $kp->mahasiswa->name . ' (' . $kp->mahasiswa->identifier . ') — ' . $kp->judul_kp)

@section('topbar_actions')
  <a href="{{ route('koordinator.acc') }}" class="btn btn-outline btn-sm">&larr; Kembali ke Daftar Sudah Di-ACC</a>
@endsection

@section('content')
  @if($kp->surat_pengantar_qr)
    @include('partials.mitra_invite_preview', ['app' => $kp])
  @endif

  <div class="card">
    <div class="card-header">
      <div>
        <h3>Seluruh Dokumen &amp; Lampiran yang Diunggah Mahasiswa</h3>
        <p>Koordinator KP dapat melakukan <strong>Preview</strong> maupun <strong>Download</strong> seluruh file yang diunggah mahasiswa.</p>
      </div>
      <span class="badge badge-{{ $kp->statusMeta()['badge'] }}">{{ $kp->statusMeta()['label'] }}</span>
    </div>

    @include('partials.berkas_review_table', ['app' => $kp])
  </div>

  @include('partials.mitra_invite_preview', ['app' => $kp])

  <div class="two-col">
    <div class="card">
      <div class="card-header">
        <div>
          <h3>Catatan e-Logbook Mahasiswa</h3>
          <p>Ringkasan progres mingguan dan persetujuan Dosen &amp; Pembimbing Lapangan.</p>
        </div>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Minggu</th>
              <th>Kegiatan</th>
              <th>Dosen / Mitra</th>
            </tr>
          </thead>
          <tbody>
            @forelse($kp->logbooks as $lb)
              <tr>
                <td><strong>M-{{ $lb->minggu_ke }}</strong><br><small>{{ $lb->tanggal->format('d M Y') }}</small></td>
                <td><strong>{{ $lb->judul_kegiatan }}</strong><br><small>{{ $lb->uraian }}</small></td>
                <td>
                  Dosen: {{ $lb->approved_dosen_at ? 'ACC' : 'Menunggu' }}<br>
                  Mitra: {{ $lb->approved_mitra_at ? 'ACC' : 'Menunggu' }}
                </td>
              </tr>
            @empty
              <tr><td colspan="3" style="color:var(--text-soft);">Belum ada catatan e-Logbook.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <div>
          <h3>Catatan &amp; Persetujuan Berkas (Koordinator KP)</h3>
          <p>Isi komentar/verifikasi setelah meninjau berkas &amp; laporan mahasiswa.</p>
        </div>
      </div>

      @if($kp->berkas_approved_koordinator_at)
        <div class="alert alert-success">
          Sudah diperiksa Koordinator pada {{ $kp->berkas_approved_koordinator_at->format('d M Y H:i') }}.
        </div>
      @endif

      <form method="POST" action="{{ route('koordinator.berkas.acc', $kp) }}">
        @csrf
        <div class="form-group">
          <label>Catatan / Komentar Pemeriksaan Koordinator KP <span class="req">*</span></label>
          <textarea name="catatan_berkas_koordinator" rows="3" class="form-control" placeholder="Ketik komentar kelengkapan berkas KP-3a s.d. KP-8 dan laporan mahasiswa..." required>{{ old('catatan_berkas_koordinator', $kp->catatan_berkas_koordinator) }}</textarea>
        </div>
        <button type="submit" class="btn btn-success btn-block">Simpan Catatan &amp; ACC Pemeriksaan Berkas</button>
      </form>
    </div>
  </div>
  @include('partials.preview_modal')
@endsection
