@extends('layouts.app')
@section('title', 'Input Nilai Lapangan KP-6a — POV Mitra')
@section('heading', 'Penilaian Lapangan Mitra (KP-6a)')
@section('subheading', 'Input nilai kinerja lapangan mahasiswa; sistem memeriksa kelayakan seminar secara otomatis')

@section('content')
  @forelse($applications as $app)
    <div class="card">
      <div class="card-header">
        <div>
          <h3>{{ $app->mahasiswa->name }} ({{ $app->mahasiswa->identifier }})</h3>
          <p>{{ $app->judul_kp }} &bull; Logbook Disetujui: {{ $app->approvedLogbookCount() }} / 2</p>
        </div>
        @if($app->nilai_lapangan !== null)
          <span class="badge badge-success">Nilai KP-6a: {{ $app->nilai_lapangan }}</span>
        @else
          <span class="badge badge-warning">Belum Dinilai</span>
        @endif
      </div>

      @if($app->nilai_lapangan === null)
        <form method="POST" action="{{ route('mitra.nilai.submit', $app) }}">
          @csrf
          <div class="form-grid">
            <div class="form-group">
              <label>Kedisiplinan &amp; Etika Kerja (0–100) <span class="req">*</span></label>
              <input type="number" name="disiplin" min="0" max="100" value="90" class="form-control" required />
            </div>
            <div class="form-group">
              <label>Kemampuan Teknis / Implementasi (0–100) <span class="req">*</span></label>
              <input type="number" name="teknis" min="0" max="100" value="88" class="form-control" required />
            </div>
            <div class="form-group">
              <label>Kerja Sama Tim (0–100) <span class="req">*</span></label>
              <input type="number" name="kerjasama" min="0" max="100" value="90" class="form-control" required />
            </div>
            <div class="form-group">
              <label>Tanggung Jawab &amp; Penyelesaian Tugas (0–100) <span class="req">*</span></label>
              <input type="number" name="tanggung_jawab" min="0" max="100" value="92" class="form-control" required />
            </div>
          </div>
          <button type="submit" class="btn btn-success">Simpan Nilai Lapangan (KP-6a) &amp; Cek Kelayakan Seminar</button>
        </form>
      @else
        <div class="alert alert-success" style="margin-bottom:0;">
          Nilai Lapangan (KP-6a) sebesar <strong>{{ $app->nilai_lapangan }}</strong> telah direkam pada {{ $app->nilai_lapangan_at?->format('d M Y H:i') }}.
        </div>
        @if($app->seminar_usulan_at)
          <div style="background:var(--surface-alt, #f8fafc);border:1px solid var(--border, #e2e8f0);border-radius:10px;padding:12px 14px;margin-top:12px;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:10px;">
            <div>
              <strong>Usulan Jadwal Seminar Mahasiswa:</strong>
              {{ $app->seminar_usulan_at->format('d M Y, H:i') }} WIB ({{ $app->seminar_usulan_ruang }})
              <div style="margin-top:4px;display:flex;gap:6px;">
                <span class="badge badge-{{ $app->seminar_acc_dosen ? 'success' : 'warning' }}">Dosen: {{ $app->seminar_acc_dosen ? 'ACC' : 'Menunggu' }}</span>
                <span class="badge badge-{{ $app->seminar_acc_mitra ? 'success' : 'warning' }}">Mitra: {{ $app->seminar_acc_mitra ? 'ACC' : 'Menunggu' }}</span>
              </div>
            </div>
            @if(!$app->seminar_acc_mitra)
              <form method="POST" action="{{ route('mitra.seminar.acc_jadwal', $app) }}">
                @csrf
                <button type="submit" class="btn btn-primary btn-sm">ACC Jadwal Seminar</button>
              </form>
            @endif
          </div>
        @endif
      @endif
    </div>
  @empty
    <div class="alert alert-info">Belum ada mahasiswa magang yang siap dinilai.</div>
  @endforelse
@endsection
