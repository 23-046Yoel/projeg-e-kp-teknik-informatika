@extends('layouts.app')
@section('title', 'Pengajuan & Surat Pengantar KP — Portal e-KP')
@section('heading', 'Tahap 1: Pengajuan KP & Unggah Bukti SKS')
@section('subheading', 'Lengkapi usulan instansi mitra dan unggah bukti syarat SKS Anda untuk diperiksa Koordinator KP')

@section('content')
  @if($kp && $kp->status === 'ditolak_sks')
    <div class="alert alert-danger">
      <strong>Pengajuan Perlu Diperbaiki / Ditolak Koordinator KP:</strong> {{ $kp->catatan_validasi }}
    </div>
  @elseif($kp && $kp->status === 'menunggu_surat')
    <div class="alert alert-info">
      <strong>Pengajuan &amp; Bukti SKS Terkirim:</strong> Berkas Anda sedang diperiksa oleh Koordinator KP. Setelah disetujui, Surat Pengantar, Kode Undangan Mitra, serta tautan download Berkas &amp; Template KP akan terbuka otomatis.
    </div>
  @elseif($kp && $kp->surat_pengantar_qr)
    <div class="alert alert-success">
      <strong>Pengajuan Anda Sudah Di-ACC Koordinator KP!</strong>
      Nomor Surat: <strong>{{ $kp->surat_pengantar_nomor }}</strong> &bull; Tujuan: <code>{{ $kp->email_instansi }}</code>
      @if($kp->catatan_validasi)
        <br><strong>Catatan Koordinator KP:</strong> {{ $kp->catatan_validasi }}
      @endif
    </div>
  @endif

  <div class="requirements-strip">
    <div class="req-pill-card">
      <div class="req-pill-step">Syarat 1 &bull; Pengajuan Awal</div>
      <div class="req-pill-title">Minimal 80 SKS &amp; Status Aktif</div>
      <div class="req-pill-desc">Mahasiswa wajib mengunggah bukti Transkrip / KHS terbaru untuk diverifikasi langsung oleh Koordinator KP.</div>
    </div>
    <div class="req-pill-card">
      <div class="req-pill-step">Syarat 2 &bull; Menuju Seminar KP</div>
      <div class="req-pill-title">e-Logbook &amp; Nilai Lapangan (KP-6a)</div>
      <div class="req-pill-desc">Setelah di-ACC, isi e-Logbook hingga disetujui Dosen &amp; Mitra (min. 2 pada simulasi; prodi 6&ndash;8x) plus Nilai Mitra KP-6a.</div>
    </div>
    <div class="req-pill-card">
      <div class="req-pill-step">Syarat 3 &bull; Syarat Lulus KP</div>
      <div class="req-pill-title">Seminar, Pengesahan &amp; Nilai &ge; C</div>
      <div class="req-pill-desc">Ujian (KP-6b &amp; KP-5), unggah revisi final, disahkan e-Sign Dosen, dengan nilai gabungan (40% Mitra + 60% Seminar) minimal 55 (C).</div>
    </div>
  </div>

  <div class="two-col">
    <div class="card">
      <div class="card-header">
        <div>
          <h3>Formulir Pengajuan Tempat KP &amp; Bukti Syarat</h3>
          <p>Isi data mitra tujuan, rencana judul KP, lalu unggah file bukti SKS Anda.</p>
        </div>
        @if(!$kp)
          <span class="badge badge-muted">Belum Mengajukan</span>
        @elseif($kp->status === 'menunggu_surat')
          <span class="badge badge-warning">Menunggu Verifikasi</span>
        @elseif($kp->status === 'ditolak_sks')
          <span class="badge badge-danger">Perlu Perbaikan</span>
        @else
          <span class="badge badge-success">Sudah Di-ACC KP</span>
        @endif
      </div>

      @php $locked = $kp && !in_array($kp->status, ['ditolak_sks']); @endphp
      <form method="POST" action="{{ route('mahasiswa.pengajuan.store') }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
          <div class="form-section-title">A. Data Perusahaan Mitra &amp; Pembimbing Lapangan</div>

          <div class="form-group">
            <label>Nama Instansi Mitra <span class="req">*</span></label>
            <input type="text" name="nama_instansi" class="form-control" value="{{ old('nama_instansi', $kp->nama_instansi ?? '') }}" placeholder="Contoh: CV Trunodjoyo Smart Technology" {{ $locked ? 'readonly' : 'required' }} />
          </div>
          <div class="form-group">
            <label>Email Resmi Mitra (Tujuan Undangan) <span class="req">*</span></label>
            <input type="email" name="email_instansi" class="form-control" value="{{ old('email_instansi', $kp->email_instansi ?? '') }}" placeholder="Contoh: hr@perusahaan.co.id" {{ $locked ? 'readonly' : 'required' }} />
          </div>
          <div class="form-group full">
            <label>Nama Pembimbing Lapangan di Mitra (Opsional)</label>
            <input type="text" name="nama_pembimbing_mitra" class="form-control" value="{{ old('nama_pembimbing_mitra', $kp->nama_pembimbing_mitra ?? '') }}" placeholder="Contoh: Budi Santoso (akan menerima tautan pendaftaran akun setelah ACC)" {{ $locked ? 'readonly' : '' }} />
          </div>
          <div class="form-group full">
            <label>Alamat Lengkap Instansi Mitra <span class="req">*</span></label>
            <input type="text" name="alamat_instansi" class="form-control" value="{{ old('alamat_instansi', $kp->alamat_instansi ?? '') }}" placeholder="Contoh: Jl. Raya Telang No. 12, Kamal, Bangkalan" {{ $locked ? 'readonly' : 'required' }} />
          </div>

          <div class="form-section-title">B. Rencana &amp; Periode Kerja Praktik</div>

          <div class="form-group full">
            <label>Judul Rencana Kerja Praktik <span class="req">*</span></label>
            <input type="text" name="judul_kp" class="form-control" value="{{ old('judul_kp', $kp->judul_kp ?? '') }}" placeholder="Contoh: Sistem Informasi Monitoring Pembayaran UKT Berbasis Web" {{ $locked ? 'readonly' : 'required' }} />
          </div>
          <div class="form-group">
            <label>Tanggal Mulai KP <span class="req">*</span></label>
            <input type="date" name="tanggal_mulai" class="form-control" value="{{ old('tanggal_mulai', $kp?->tanggal_mulai?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" {{ $locked ? 'readonly' : 'required' }} />
          </div>
          <div class="form-group">
            <label>Tanggal Selesai KP <span class="req">*</span></label>
            <input type="date" name="tanggal_selesai" class="form-control" value="{{ old('tanggal_selesai', $kp?->tanggal_selesai?->format('Y-m-d') ?? now()->addDays(60)->format('Y-m-d')) }}" {{ $locked ? 'readonly' : 'required' }} />
          </div>

          <div class="form-section-title">C. Berkas Persyaratan (PDF / JPG / PNG / DOC / DOCX, Maks. 4 MB)</div>

          <div class="form-group">
            <label>Bukti Memenuhi Syarat SKS (&ge; 80 SKS / KHS) <span class="req">*</span></label>
            @if(!$locked)
              <input type="file" name="bukti_sks" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" {{ $kp?->bukti_sks_path ? '' : 'required' }} />
            @endif
            <div class="field-hint">
              @if($kp?->bukti_sks_nama)
                Terunggah: <strong>{{ $kp->bukti_sks_nama }}</strong>
                @if($kp->bukti_sks_path)
                  &bull; <a href="{{ route('dokumen.lampiran', [$kp, 'bukti-sks']) }}" target="_blank">Preview File</a>
                @endif
              @else
                Wajib unggah bukti transkrip / KHS untuk diperiksa Koordinator KP.
              @endif
            </div>
          </div>
          <div class="form-group">
            <label>Surat Konfirmasi Penerimaan Mitra (Opsional)</label>
            @if(!$locked)
              <input type="file" name="surat_konfirmasi" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" />
            @endif
            <div class="field-hint">
              @if($kp?->surat_konfirmasi_nama)
                Terunggah: <strong>{{ $kp->surat_konfirmasi_nama }}</strong>
                @if($kp->surat_konfirmasi_path)
                  &bull; <a href="{{ route('dokumen.lampiran', [$kp, 'surat-mitra']) }}" target="_blank">Preview File</a>
                @endif
              @else
                Unggah jika sudah memperoleh surat balasan resmi dari perusahaan.
              @endif
            </div>
          </div>
        </div>

        <div style="margin-top:16px;">
          @if(!$locked)
            <button type="submit" class="btn btn-primary">Kirim Pengajuan &amp; Bukti SKS ke Koordinator KP</button>
          @else
            <div class="flex-row">
              <span class="badge badge-info">Pengajuan sudah dikirim ke Koordinator KP</span>
              @if($kp->surat_pengantar_qr)
                <a href="{{ route('dokumen.surat_pengantar', $kp) }}" class="btn btn-success btn-sm">Buka Surat Pengantar (QR)</a>
              @endif
            </div>
          @endif
        </div>
      </form>
    </div>

    <div>
      <div class="card">
        <div class="card-header">
          <div>
            <h3>Status Surat Pengantar Ber-QR Code</h3>
            <p>Terbit otomatis setelah pengajuan disetujui Koordinator KP.</p>
          </div>
          @if($kp && $kp->surat_pengantar_qr)
            <span class="badge badge-success">Terbit</span>
          @else
            <span class="badge badge-muted">Belum Terbit</span>
          @endif
        </div>
        @if($kp && $kp->surat_pengantar_qr)
          <div class="qr-box" style="width:100%;">
            {!! \App\Support\QrSvg::render($kp->surat_pengantar_qr, 84) !!}
            <div class="qr-meta">
              <strong>{{ $kp->surat_pengantar_nomor }}</strong>
              Kode QR: <code>{{ $kp->surat_pengantar_qr }}</code><br>
              Tujuan Mitra: {{ $kp->email_instansi }}
              @if($kp->mitra_invite_code)
                <br>Kode Daftar Mitra: <code>{{ $kp->mitra_invite_code }}</code>
                ({{ $kp->mitra_activated_at ? 'Sudah Aktif' : 'Menunggu Pembimbing Mitra' }})
              @endif
            </div>
          </div>
          <div class="flex-row" style="margin-top:12px;">
            <a href="{{ route('dokumen.surat_pengantar', $kp) }}" class="btn btn-primary btn-sm">Preview &amp; Cetak Surat</a>
            <a href="{{ route('verifikasi.qr', $kp->surat_pengantar_qr) }}" class="btn btn-outline btn-sm">Cek QR Publik</a>
          </div>
        @else
          <div class="alert alert-info" style="margin-bottom:0;">
            Surat Pengantar ber-QR dan kode pendaftaran Mitra akan muncul di sini setelah berkas Anda diperiksa &amp; disetujui oleh Koordinator KP.
          </div>
        @endif
      </div>

      @include('partials.template_downloads', ['kp' => $kp])

      @if($kp && $kp->automationLogs->isNotEmpty())
        @include('partials.logs', ['logs' => $kp->automationLogs])
      @endif
    </div>
  </div>
@endsection
