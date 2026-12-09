@extends('layouts.app')
@section('title', 'Seminar, KP-6b & e-Sign KP-5 — POV Dosen')
@section('heading', 'Seminar KP, Nilai (KP-6b) & Berita Acara (KP-5)')
@section('subheading', 'Input nilai ujian seminar, catatan revisi, serta pengesahan Berita Acara digital')

@section('content')
  @forelse($applications as $app)
    <div class="card">
      <div class="card-header">
        <div>
          <h3>{{ $app->mahasiswa->name }} ({{ $app->mahasiswa->identifier }})</h3>
          <p>
            {{ $app->judul_kp }} &bull;
            Jadwal Seminar: <strong>{{ $app->jadwal_seminar_at?->format('d M Y, H:i') }} WIB</strong> ({{ $app->ruang_seminar }})
          </p>
        </div>
        <span class="badge badge-{{ $app->statusMeta()['badge'] }}">{{ $app->statusMeta()['label'] }}</span>
      </div>

      @if($app->seminar_usulan_at || $app->status === 'seminar_terjadwal')
        <div style="background:var(--surface-alt, #f8fafc);border:1px solid var(--border, #e2e8f0);border-radius:10px;padding:12px 14px;margin-bottom:14px;">
          <div style="display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px;margin-bottom:8px;">
            <strong>Kesepakatan Jadwal Sidang / Seminar Dosen</strong>
            <div style="display:flex;gap:6px;">
              <span class="badge badge-{{ $app->seminar_acc_dosen ? 'success' : 'warning' }}">Dosen: {{ $app->seminar_acc_dosen ? 'ACC' : 'Menunggu' }}</span>
              <span class="badge badge-{{ $app->seminar_acc_mitra ? 'success' : 'warning' }}">Mitra: {{ $app->seminar_acc_mitra ? 'ACC' : 'Menunggu' }}</span>
            </div>
          </div>
          @if($app->seminar_usulan_at)
            <p style="margin:0 0 8px;font-size:13px;">
              Usulan Mahasiswa: <strong>{{ $app->seminar_usulan_at->format('d M Y, H:i') }} WIB</strong> di <strong>{{ $app->seminar_usulan_ruang }}</strong>
              @if($app->seminar_catatan_pengajuan) &bull; <em>{{ $app->seminar_catatan_pengajuan }}</em> @endif
            </p>
            <form method="POST" action="{{ route('dosen.seminar.acc_jadwal', $app) }}" style="display:flex;gap:8px;flex-wrap:wrap;align-items:end;">
              @csrf
              <div>
                <label style="font-size:12px;">Sesuaikan Tanggal/Jam (opsional)</label>
                <input type="datetime-local" name="seminar_usulan_at" class="form-control" value="{{ $app->seminar_usulan_at->format('Y-m-d\TH:i') }}" />
              </div>
              <div style="flex:1;min-width:180px;">
                <label style="font-size:12px;">Ruang / Link</label>
                <input type="text" name="seminar_usulan_ruang" class="form-control" value="{{ $app->seminar_usulan_ruang }}" />
              </div>
              <button type="submit" class="btn btn-success btn-sm">{{ $app->seminar_acc_dosen ? 'Perbarui & ACC Jadwal' : 'ACC Jadwal Seminar' }}</button>
              <button type="submit" formaction="{{ route('dosen.seminar.tolak_jadwal', $app) }}" class="btn btn-danger btn-sm" style="background:#dc2626;color:#fff;border-color:#dc2626;">Tolak / Atur Ulang</button>
            </form>
          @else
            <p style="margin:0;font-size:13px;color:var(--text-muted);">Mahasiswa belum mengajukan usulan jadwal seminar.</p>
          @endif
        </div>
      @endif

      @if($app->status === 'seminar_terjadwal')

        <form method="POST" action="{{ route('dosen.seminar.submit', $app) }}">
          @csrf
          <div class="form-grid">
            <div class="form-group">
              <label>Kemampuan Menyelesaikan Tugas — Bobot 35% (0–100) <span class="req">*</span></label>
              <input type="number" name="tugas" min="0" max="100" value="88" class="form-control" required />
            </div>
            <div class="form-group">
              <label>Tingkah Laku / Sikap — Bobot 25% (0–100) <span class="req">*</span></label>
              <input type="number" name="sikap" min="0" max="100" value="90" class="form-control" required />
            </div>
            <div class="form-group">
              <label>Kedisiplinan — Bobot 20% (0–100) <span class="req">*</span></label>
              <input type="number" name="disiplin" min="0" max="100" value="88" class="form-control" required />
            </div>
            <div class="form-group">
              <label>Laporan — Bobot 20% (0–100) <span class="req">*</span></label>
              <input type="number" name="laporan" min="0" max="100" value="86" class="form-control" required />
            </div>
            <div class="form-group full">
              <label>Hasil Ujian Seminar <span class="req">*</span></label>
              <select name="ada_revisi" class="form-control" onchange="const ta=this.closest('form').querySelector('[name=catatan_revisi]'); ta.required = (this.value === '1');">
                <option value="1" selected>Lulus dengan Revisi (Mahasiswa wajib unggah revisi laporan)</option>
                <option value="0">Lulus Tanpa Revisi (Langsung siap e-Sign Pengesahan jika laporan sudah diunggah)</option>
              </select>
            </div>
            <div class="form-group full">
              <label>Catatan Revisi Seminar (Opsional jika Tanpa Revisi)</label>
              <textarea name="catatan_revisi" rows="3" class="form-control" required>Lengkapi diagram BPMN To-Be dan lampiran hasil uji coba antarmuka pada Bab IV.</textarea>
            </div>
          </div>
          <button type="submit" class="btn btn-primary">Simpan Nilai KP-6b &amp; 1-Click e-Sign Berita Acara (KP-5)</button>
        </form>
      @else
        <div class="flex-row" style="justify-content:space-between;">
          <div>
            <strong>Nilai Ujian KP-6b:</strong> {{ $app->nilai_seminar }} &bull;
            <strong>Nomor BA:</strong> {{ $app->berita_acara_nomor }} (QR: <code>{{ $app->berita_acara_qr }}</code>)<br>
            <small>Catatan Revisi: {{ $app->catatan_revisi }}</small>
          </div>
          <a href="{{ route('dokumen.berita_acara', $app) }}" class="btn btn-outline btn-sm">Preview Berita Acara KP-5</a>
        </div>
      @endif
    </div>
  @empty
    <div class="alert alert-info">Belum ada mahasiswa dengan jadwal seminar aktif.</div>
  @endforelse
@endsection
