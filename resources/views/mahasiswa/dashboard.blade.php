@extends('layouts.app')
@section('title', 'Dashboard Mahasiswa — Portal e-KP')
@section('heading', 'Dashboard Mahasiswa')
@section('subheading', 'Periode Aktif: ' . \App\Models\KpSetting::getValue('periode_aktif', 'Semester Ganjil 2026/2027') . ' — Batas Pengumpulan: ' . \App\Models\KpSetting::getValue('batas_pengumpulan', '11 November 2026, Pukul 14.00 WIB'))

@section('content')
  <div class="guide-banner">
    <div>
      <div class="guide-banner-title">Panduan Langkah Saat Ini</div>
      <div class="guide-banner-text">
        @if(!$kp)
          Silakan ajukan usulan tempat KP dan unggah bukti syarat SKS (&ge; 80 SKS) pada menu <strong>Pengajuan &amp; Surat KP</strong>.
        @elseif($kp->status === 'ditolak_sks')
          Pengajuan Anda dikembalikan oleh Koordinator KP. Perbaiki data/berkas Anda di menu <strong>Pengajuan &amp; Surat KP</strong>.
        @elseif($kp->status === 'menunggu_surat')
          Pengajuan Anda sedang diperiksa oleh Koordinator KP. Tunggu persetujuan untuk membuka Surat Pengantar dan unduhan berkas KP.
        @elseif($kp->status === 'pelaksanaan')
          Pengajuan sudah di-ACC! Unduh template berkas di bawah, isi minimal <strong>2 e-Logbook</strong>, dan unggah <strong>Berkas KP &amp; Draft Laporan</strong> di menu Seminar &amp; Upload Final.
        @elseif($kp->status === 'seminar_terjadwal')
          Jadwal Seminar KP Anda sudah terbit! Hadiri ujian seminar dan tunggu Dosen Penguji menginput Nilai KP-6b serta Berita Acara KP-5.
        @elseif($kp->status === 'menunggu_revisi')
          Unggah naskah <strong>Laporan KP Revisi Final</strong> sesuai catatan dosen di menu <strong>Seminar &amp; Upload Final</strong>.
        @elseif($kp->status === 'menunggu_pengesahan')
          Laporan final sudah terkirim dan sedang diperiksa Dosen Pembimbing untuk <strong>e-Sign Lembar Pengesahan</strong>.
        @elseif($kp->status === 'selesai')
          Seluruh rangkaian KP Anda telah selesai! Unduh <strong>Bundel e-Dossier</strong> dan <strong>e-Kuitansi KP-7</strong> di menu akhir.
        @endif
      </div>
    </div>
    @if(!$kp || in_array($kp->status, ['ditolak_sks', 'menunggu_surat']))
      <a href="{{ route('mahasiswa.pengajuan') }}" class="btn btn-primary btn-sm">Buka Pengajuan KP &rarr;</a>
    @elseif($kp->status === 'pelaksanaan')
      <a href="{{ route('mahasiswa.logbook') }}" class="btn btn-primary btn-sm">Isi e-Logbook &rarr;</a>
    @elseif(in_array($kp->status, ['seminar_terjadwal', 'menunggu_revisi', 'menunggu_pengesahan']))
      <a href="{{ route('mahasiswa.seminar_revisi') }}" class="btn btn-primary btn-sm">Buka Seminar &amp; Upload &rarr;</a>
    @elseif($kp->status === 'selesai')
      <a href="{{ route('mahasiswa.dokumen_akhir') }}" class="btn btn-success btn-sm">Buka e-Dossier &amp; KP-7 &rarr;</a>
    @endif
  </div>

  <div class="stats-grid">
    <div class="stat-card">
      <div class="label">Status Pengajuan KP</div>
      @if(!$kp)
        <div class="value-sm">Belum Diajukan</div>
        <div class="hint"><span class="badge badge-muted">Unggah bukti SKS saat ajukan KP</span></div>
      @elseif($kp->status === 'ditolak_sks')
        <div class="value-sm">Perlu Perbaikan</div>
        <div class="hint"><span class="badge badge-danger">Ditolak Koordinator KP</span></div>
      @elseif($kp->status === 'menunggu_surat')
        <div class="value-sm">Menunggu Verifikasi</div>
        <div class="hint"><span class="badge badge-warning">Diperiksa Koordinator KP</span></div>
      @else
        <div class="value-sm">Sudah Di-ACC</div>
        <div class="hint"><span class="badge badge-success">Disetujui Koordinator KP</span></div>
      @endif
    </div>
    <div class="stat-card">
      <div class="label">e-Logbook Disetujui</div>
      <div class="value">{{ $kp ? $kp->approvedLogbookCount() : 0 }} / 2</div>
      <div class="hint">Disetujui Dosen &amp; Mitra (minimal 2)</div>
    </div>
    <div class="stat-card">
      <div class="label">Nilai Mitra &amp; Seminar</div>
      <div class="value">{{ $kp?->nilai_lapangan ?? '-' }} / {{ $kp?->nilai_seminar ?? '-' }}</div>
      <div class="hint">KP-6a (Lapangan) &bull; KP-6b (Seminar)</div>
    </div>
    <div class="stat-card">
      <div class="label">Nilai Akhir SIAKAD</div>
      <div class="value">{{ $kp?->nilai_akhir_huruf ?? '-' }}</div>
      <div class="hint">{{ $kp?->nilai_akhir_angka ? 'Skor: ' . $kp->nilai_akhir_angka . ' (Auto-Push)' : 'Menunggu penyelesaian' }}</div>
    </div>
  </div>

  @include('partials.stepper', ['kp' => $kp])

  @include('partials.template_downloads', ['kp' => $kp])

  @if($kp && $kp->canDownloadTemplates())
    <div class="card">
      <div class="card-header">
        <div>
          <h3>Kelengkapan Upload &amp; Status Pemeriksaan 3 Pihak</h3>
          <p>Pastikan Logbook, Berkas KP, dan Laporan KP sudah diunggah dan disetujui Dosen Pembimbing, Pembimbing Lapangan, &amp; Koordinator KP.</p>
        </div>
        <a href="{{ route('mahasiswa.seminar_revisi') }}" class="btn btn-primary btn-sm">Unggah Berkas / Laporan &rarr;</a>
      </div>
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Berkas yang Diunggah</th>
              <th>Status File</th>
              <th>Dosen Pembimbing</th>
              <th>Pembimbing Lapangan</th>
              <th>Koordinator KP</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td><strong>1. e-Logbook &amp; Lampiran</strong></td>
              <td>{{ $kp->logbooks->count() }} entri tercatat</td>
              <td>{{ $kp->logbooks->whereNotNull('approved_dosen_at')->count() }} / {{ $kp->logbooks->count() }} ACC</td>
              <td>{{ $kp->logbooks->whereNotNull('approved_mitra_at')->count() }} / {{ $kp->logbooks->count() }} ACC</td>
              <td><span class="badge badge-info">Dipantau di Dasbor</span></td>
            </tr>
            <tr>
              <td><strong>2. Berkas KP (KP-3a s.d. KP-8)</strong></td>
              <td>
                @if($kp->berkas_kp_nama)
                  <span class="badge badge-success">{{ $kp->berkas_kp_nama }}</span>
                @else
                  <span class="badge badge-warning">Belum Diunggah</span>
                @endif
              </td>
              <td>{{ $kp->pengesahan_signed_at ? 'Disahkan' : 'Menunggu' }}</td>
              <td>{{ $kp->berkas_approved_mitra_at ? 'Disetujui (' . ($kp->catatan_berkas_mitra ?: 'OK') . ')' : 'Belum Dicek' }}</td>
              <td>{{ $kp->berkas_approved_koordinator_at ? 'Disetujui (' . ($kp->catatan_berkas_koordinator ?: 'OK') . ')' : 'Belum Dicek' }}</td>
            </tr>
            <tr>
              <td><strong>3. Laporan KP Final</strong></td>
              <td>
                @if($kp->laporan_final_nama)
                  <span class="badge badge-success">{{ $kp->laporan_final_nama }}</span>
                @else
                  <span class="badge badge-warning">Belum Diunggah</span>
                @endif
              </td>
              <td>{{ $kp->pengesahan_signed_at ? 'e-Sign Sah' : 'Menunggu Pengesahan' }}</td>
              <td>{{ $kp->berkas_approved_mitra_at ? 'Sudah Diperiksa' : 'Menunggu' }}</td>
              <td>{{ $kp->berkas_approved_koordinator_at ? 'Sudah Diperiksa' : 'Menunggu' }}</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  @endif

  <div class="two-col">
    <div class="card">
      <div class="card-header">
        <div>
          <h3>Ringkasan Data Kerja Praktik</h3>
          <p>Detail pengajuan, pembimbing, dan aksi berikutnya.</p>
        </div>
      </div>

      @if(!$kp)
        <div class="alert alert-info">
          Anda belum mengajukan usulan Kerja Praktik. Silakan isi formulir pengajuan KP dan unggah bukti syarat SKS Anda untuk diperiksa Koordinator KP.
        </div>
        <a href="{{ route('mahasiswa.pengajuan') }}" class="btn btn-primary">Mulai Pengajuan KP Sekarang &rarr;</a>
      @else
        <table>
          <tr><th style="width:180px;">Judul KP</th><td><strong>{{ $kp->judul_kp }}</strong></td></tr>
          <tr><th>Instansi Mitra</th><td>{{ $kp->nama_instansi }} ({{ $kp->email_instansi }})</td></tr>
          <tr><th>Periode</th><td>{{ $kp->tanggal_mulai->format('d M Y') }} &ndash; {{ $kp->tanggal_selesai->format('d M Y') }}</td></tr>
          <tr><th>Catatan Koordinator KP</th><td>{{ $kp->catatan_validasi ?? '-' }}</td></tr>
          <tr><th>Dosen Pembimbing</th><td>{{ $kp->dosen?->name ?? 'Prof. Dr. Rima Tri Wahyuningrum, S.T., M.T.' }}</td></tr>
          <tr><th>Pembimbing Lapangan</th><td>{{ $kp->mitra?->name ?? ($kp->nama_pembimbing_mitra ?: 'Menunggu Pembimbing Mitra mendaftar') }}</td></tr>
          <tr><th>Koordinator KP</th><td>{{ $kp->koordinator?->name ?? 'Dwi Kuswanto, S.Pd., M.T.' }}</td></tr>
          @if($kp->catatan_revisi)
            <tr><th>Catatan Revisi Dosen</th><td>{{ $kp->catatan_revisi }}</td></tr>
          @endif
        </table>

        @if($kp->status === 'pelaksanaan' && !$kp->isReadyForSeminar())
          <div class="alert alert-warning" style="margin-top:12px;">
            <strong>Pengingat Prasyarat Seminar:</strong>
            e-Logbook disetujui {{ $kp->approvedLogbookCount() }}/2 &bull; Nilai Lapangan KP-6a: {{ $kp->nilai_lapangan ?? 'Belum diinput Mitra' }}.
          </div>
        @elseif($kp->status === 'menunggu_revisi' && $kp->laporan_final_path)
          <div class="alert alert-danger" style="margin-top:12px;">
            <strong>Laporan Revisi Dikembalikan Dosen:</strong> Perbaiki naskah sesuai catatan revisi di atas lalu unggah ulang pada menu Seminar &amp; Upload Final.
          </div>
        @endif

        <div class="flex-row" style="margin-top:16px;">
          @if($kp->status === 'ditolak_sks')
            <a href="{{ route('mahasiswa.pengajuan') }}" class="btn btn-primary">Perbaiki / Cek Pengajuan</a>
          @elseif($kp->status === 'menunggu_surat')
            <a href="{{ route('mahasiswa.pengajuan') }}" class="btn btn-outline">Lihat Status Surat Pengantar</a>
          @elseif($kp->status === 'pelaksanaan')
            <a href="{{ route('mahasiswa.logbook') }}" class="btn btn-primary">Isi e-Logbook Mingguan &rarr;</a>
          @elseif(in_array($kp->status, ['seminar_terjadwal', 'menunggu_revisi', 'menunggu_pengesahan']))
            <a href="{{ route('mahasiswa.seminar_revisi') }}" class="btn btn-primary">Buka Menu Seminar &amp; Upload Final &rarr;</a>
          @elseif($kp->status === 'selesai')
            <a href="{{ route('mahasiswa.dokumen_akhir') }}" class="btn btn-success">Buka e-Dossier &amp; Unduh KP-7 &rarr;</a>
          @endif

          @if($kp->surat_pengantar_qr)
            <a href="{{ route('dokumen.surat_pengantar', $kp) }}" class="btn btn-outline">Lihat Surat Pengantar QR</a>
          @endif
        </div>
      @endif
    </div>

    <div>
      @include('partials.logs', ['logs' => $kp?->automationLogs ?? collect()])
    </div>
  </div>
@endsection
