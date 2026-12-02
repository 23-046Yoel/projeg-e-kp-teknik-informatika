@extends('layouts.app')
@section('title', 'Seminar, Berkas KP & Upload Laporan — Portal e-KP')
@section('heading', 'Seminar KP, Upload Berkas KP & Laporan')
@section('subheading', 'Unggah Berkas KP (KP-3a s.d. KP-8) serta Laporan KP agar dapat dipreview & diunduh Dospem, Mitra, dan Koordinator KP')

@section('content')
  @if(!$kp)
    <div class="alert alert-warning">Anda belum memiliki pengajuan KP aktif.</div>
  @else
    @include('partials.template_downloads', ['kp' => $kp])

    @if($kp->approvedLogbookCount() >= 2 && $kp->berkas_kp_path && $kp->laporan_final_path)
      <div class="two-col-even" style="margin-bottom:16px;">
        <div class="card">
          <div class="card-header">
            <div>
              <h3>1. Seminar Pembimbing Mitra</h3>
              <p>Jadwal &amp; dokumentasi seminar bersama Pembimbing Lapangan.</p>
            </div>
            <span class="badge badge-{{ $kp->seminar_acc_mitra ? 'success' : 'warning' }}">
              Mitra: {{ $kp->seminar_acc_mitra ? 'ACC' : 'Menunggu' }}
            </span>
          </div>
          <form method="POST" action="{{ route('mahasiswa.seminar_mitra.propose') }}" style="margin-bottom:12px;">
            @csrf
            <div class="form-group">
              <label>Tanggal &amp; Jam Seminar Mitra <span class="req">*</span></label>
              <input type="datetime-local" name="seminar_mitra_usulan_at" class="form-control"
                value="{{ old('seminar_mitra_usulan_at', $kp->seminar_mitra_usulan_at?->format('Y-m-d\TH:i')) }}" required />
            </div>
            <div class="form-group">
              <label>Tempat / Link Seminar Mitra <span class="req">*</span></label>
              <input type="text" name="seminar_mitra_usulan_ruang" class="form-control"
                value="{{ old('seminar_mitra_usulan_ruang', $kp->seminar_mitra_usulan_ruang) }}"
                placeholder="Contoh: Ruang Meeting Instansi / Zoom" required />
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Ajukan Jadwal Seminar Mitra</button>
          </form>
          @if($kp->seminar_acc_mitra)
            <form method="POST" action="{{ route('mahasiswa.seminar_dok.upload', 'mitra') }}" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label>Dokumentasi Seminar Mitra (Foto/PDF/DOCX)</label>
                <input type="file" name="dokumentasi" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required />
                @if($kp->seminar_mitra_dok_nama)
                  <small style="color:var(--success, #16a34a);">Terunggah: {{ $kp->seminar_mitra_dok_nama }}</small>
                @endif
              </div>
              <button type="submit" class="btn btn-outline btn-sm">Unggah Dokumentasi Mitra</button>
            </form>
          @else
            <div class="alert alert-info" style="margin-bottom:0;font-size:12px;">
              Upload dokumentasi seminar Mitra dibuka setelah jadwal Seminar Mitra di-ACC.
            </div>
          @endif
        </div>

        <div class="card">
          <div class="card-header">
            <div>
              <h3>2. Seminar Dosen Pembimbing</h3>
              <p>Jadwal &amp; dokumentasi seminar bersama Dosen Pembimbing.</p>
            </div>
            <span class="badge badge-{{ $kp->seminar_acc_dosen ? 'success' : 'warning' }}">
              Dosen: {{ $kp->seminar_acc_dosen ? 'ACC' : 'Menunggu' }}
            </span>
          </div>
          <form method="POST" action="{{ route('mahasiswa.seminar.propose') }}" style="margin-bottom:12px;">
            @csrf
            <div class="form-group">
              <label>Tanggal &amp; Jam Seminar Dosen <span class="req">*</span></label>
              <input type="datetime-local" name="seminar_usulan_at" class="form-control"
                value="{{ old('seminar_usulan_at', $kp->seminar_usulan_at?->format('Y-m-d\TH:i') ?? $kp->jadwal_seminar_at?->format('Y-m-d\TH:i')) }}" required />
            </div>
            <div class="form-group">
              <label>Ruang / Link Seminar Dosen <span class="req">*</span></label>
              <input type="text" name="seminar_usulan_ruang" class="form-control"
                value="{{ old('seminar_usulan_ruang', $kp->seminar_usulan_ruang ?? $kp->ruang_seminar) }}"
                placeholder="Contoh: Ruang Sidang Informatika / Zoom" required />
            </div>
            <button type="submit" class="btn btn-primary btn-sm">Ajukan Jadwal Seminar Dosen</button>
          </form>
          @if($kp->seminar_acc_dosen)
            <form method="POST" action="{{ route('mahasiswa.seminar_dok.upload', 'dosen') }}" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label>Dokumentasi Seminar Dosen (Foto/PDF/DOCX)</label>
                <input type="file" name="dokumentasi" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" required />
                @if($kp->seminar_dosen_dok_nama)
                  <small style="color:var(--success, #16a34a);">Terunggah: {{ $kp->seminar_dosen_dok_nama }}</small>
                @endif
              </div>
              <button type="submit" class="btn btn-outline btn-sm">Unggah Dokumentasi Dosen</button>
            </form>
          @else
            <div class="alert alert-info" style="margin-bottom:0;font-size:12px;">
              Upload dokumentasi seminar Dosen dibuka setelah jadwal Seminar Dosen di-ACC.
            </div>
          @endif
        </div>
      </div>
    @endif

    <div class="two-col-even">
      <div class="card">
        <div class="card-header">
          <div>
            <h3>Status Seminar &amp; Pemeriksaan 3 Pihak</h3>
            <p>Progres persetujuan e-Logbook, Berkas KP, Laporan, dan Jadwal Seminar.</p>
          </div>
        </div>

        <table>
          <tr>
            <th style="width:210px;">Prasyarat e-Logbook (&ge; 2)</th>
            <td>
              <span class="badge badge-{{ $kp->approvedLogbookCount() >= 2 ? 'success' : 'warning' }}">
                {{ $kp->approvedLogbookCount() }} / 2 Disetujui Dosen &amp; Mitra
              </span>
            </td>
          </tr>
          <tr>
            <th>Nilai Lapangan Mitra (KP-6a)</th>
            <td>
              @if($kp->nilai_lapangan !== null)
                <span class="badge badge-success">Sudah Masuk: {{ $kp->nilai_lapangan }}</span>
              @else
                <span class="badge badge-warning">Menunggu Input Pembimbing Lapangan</span>
              @endif
            </td>
          </tr>
          <tr>
            <th>Jadwal Seminar Otomatis</th>
            <td>
              @if($kp->jadwal_seminar_at)
                <strong>{{ $kp->jadwal_seminar_at->format('d M Y, H:i') }} WIB</strong><br>
                <small>{{ $kp->ruang_seminar }} &bull; Penguji: {{ $kp->dosen_penguji }}</small>
              @else
                <span style="color:var(--text-soft);">Otomatis terbit begitu logbook &amp; nilai KP-6a lengkap.</span>
              @endif
            </td>
          </tr>
          <tr>
            <th>Nilai Ujian (KP-6b) &amp; Berita Acara</th>
            <td>
              @if($kp->berita_acara_qr)
                <span class="badge badge-success">Nilai Seminar: {{ $kp->nilai_seminar }} &bull; KP-5 e-Signed</span>
                <div style="margin-top:8px;">
                  <a href="{{ route('dokumen.berita_acara', $kp) }}" class="btn btn-outline btn-sm">Lihat Berita Acara (KP-5)</a>
                </div>
              @else
                <span style="color:var(--text-soft);">Menunggu penilaian &amp; pengesahan Berita Acara Dosen Penguji.</span>
              @endif
            </td>
          </tr>
          <tr>
            <th>Review Berkas oleh Mitra</th>
            <td>
              @if($kp->berkas_approved_mitra_at)
                <span class="badge badge-success">Sudah Dicek &amp; Disetujui Mitra</span><br>
                <small>{{ $kp->catatan_berkas_mitra }}</small>
              @else
                <span class="badge badge-warning">Menunggu Pemeriksaan Mitra</span>
              @endif
            </td>
          </tr>
          <tr>
            <th>Review Berkas oleh Koordinator</th>
            <td>
              @if($kp->berkas_approved_koordinator_at)
                <span class="badge badge-success">Sudah Dicek &amp; Disetujui Koordinator</span><br>
                <small>{{ $kp->catatan_berkas_koordinator }}</small>
              @else
                <span class="badge badge-warning">Menunggu Pemeriksaan Koordinator KP</span>
              @endif
            </td>
          </tr>
        </table>

        @if($kp->status === 'pelaksanaan' && !$kp->isReadyForSeminar())
          <div class="alert alert-warning" style="margin-top:16px;">
            <strong>Pengingat Kelengkapan Seminar:</strong>
            Jadwal seminar otomatis baru terbit jika e-Logbook disetujui Dosen &amp; Mitra minimal 2 entri (saat ini {{ $kp->approvedLogbookCount() }}/2) dan Nilai Lapangan KP-6a dari Mitra sudah diinput.
          </div>
        @endif

        @if($kp->status === 'menunggu_revisi' && $kp->laporan_final_path)
          <div class="alert alert-danger" style="margin-top:16px;">
            <strong>Revisi Laporan Dikembalikan oleh Dosen Pembimbing:</strong><br>
            Silakan perbaiki naskah sesuai catatan revisi di bawah ini, lalu unggah ulang file laporan final Anda.
          </div>
        @endif

        @if($kp->catatan_revisi)
          <div class="alert alert-info" style="margin-top:16px;">
            <strong>Catatan Revisi dari Dosen Penguji / Pembimbing:</strong><br>
            {{ $kp->catatan_revisi }}
          </div>
        @endif
      </div>

      <div>
        <div class="card">
          <div class="card-header">
            <div>
              <h3>1. Upload Berkas KP Terisi (KP-3a s.d. KP-8)</h3>
              <p>Unggah berkas formulir KP yang telah Anda lengkapi agar bisa diperiksa 3 pihak.</p>
            </div>
          </div>

          @if($kp->canDownloadTemplates() && $kp->status !== 'selesai')
            <form method="POST" action="{{ route('mahasiswa.berkas.upload') }}" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label>File Berkas KP (DOCX / DOC / PDF / JPG / PNG) <span class="req">*</span></label>
                <input type="file" name="berkas_kp" class="form-control" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required />
              </div>
              <button type="submit" class="btn btn-primary btn-block">Unggah Berkas KP</button>
            </form>
          @endif

          @if($kp->berkas_kp_nama)
            <div class="alert alert-success" style="margin-top:12px;margin-bottom:0;">
              Terunggah: <strong>{{ $kp->berkas_kp_nama }}</strong>
              @if($kp->berkas_kp_path)
                <div class="flex-row" style="margin-top:8px;">
                  <button type="button" class="btn btn-outline btn-sm"
                    onclick="bukaPreview('Berkas KP ({{ e($kp->berkas_kp_nama) }})', '{{ route('dokumen.lampiran', [$kp, 'berkas-kp']) }}', '{{ route('dokumen.lampiran', [$kp, 'berkas-kp', 'mode' => 'download']) }}')">
                    Preview
                  </button>
                  <a href="{{ route('dokumen.lampiran', [$kp, 'berkas-kp', 'mode' => 'download']) }}" class="btn btn-outline btn-sm">Download</a>
                </div>
              @endif
            </div>
          @endif
        </div>

        <div class="card">
          <div class="card-header">
            <div>
              <h3>2. Upload Laporan KP (Draft / Revisi Final)</h3>
              <p>Dapat dilihat &amp; diunduh langsung oleh Dosen Pembimbing, Mitra, dan Koordinator KP.</p>
            </div>
          </div>

          @if($kp->canDownloadTemplates() && $kp->status !== 'selesai')
            <form method="POST" action="{{ route('mahasiswa.laporan.upload') }}" enctype="multipart/form-data">
              @csrf
              <div class="form-group">
                <label>Pilih File Laporan KP (PDF / DOC / DOCX) <span class="req">*</span></label>
                <input type="file" name="laporan_final" class="form-control" accept=".pdf,.doc,.docx" required />
              </div>
              <button type="submit" class="btn btn-success btn-block">Unggah Laporan KP</button>
            </form>
          @elseif($kp->status === 'selesai')
            <div class="alert alert-success">
              Laporan final (<strong>{{ $kp->laporan_final_nama }}</strong>) sudah disahkan dan dibundel ke <strong>{{ $kp->edossier_kode }}</strong>.
            </div>
            <a href="{{ route('mahasiswa.dokumen_akhir') }}" class="btn btn-success btn-block">Buka e-Dossier &amp; e-Kuitansi KP-7 &rarr;</a>
          @else
            <div class="alert alert-info">
              Form upload dibuka setelah pengajuan KP disetujui Koordinator KP.
            </div>
          @endif

          @if($kp->laporan_final_nama)
            <div class="alert alert-success" style="margin-top:12px;margin-bottom:0;">
              Laporan terunggah: <strong>{{ $kp->laporan_final_nama }}</strong> ({{ $kp->laporan_uploaded_at?->format('d M Y H:i') }})
              @if($kp->laporan_final_path)
                <div class="flex-row" style="margin-top:8px;">
                  <button type="button" class="btn btn-outline btn-sm"
                    onclick="bukaPreview('Laporan KP ({{ e($kp->laporan_final_nama) }})', '{{ route('dokumen.lampiran', [$kp, 'laporan-final']) }}', '{{ route('dokumen.lampiran', [$kp, 'laporan-final', 'mode' => 'download']) }}')">
                    Preview
                  </button>
                  <a href="{{ route('dokumen.lampiran', [$kp, 'laporan-final', 'mode' => 'download']) }}" class="btn btn-outline btn-sm">Download</a>
                </div>
              @endif
            </div>
          @endif
        </div>
      </div>
    </div>
    @include('partials.preview_modal')
  @endif
@endsection
