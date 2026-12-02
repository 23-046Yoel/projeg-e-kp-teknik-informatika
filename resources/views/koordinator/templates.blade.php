@extends('layouts.app')
@section('title', 'Kelola Berkas, Template & Periode — POV Koordinator KP')
@section('heading', 'Kelola Berkas KP, Template Laporan & Periode')
@section('subheading', 'Hanya Koordinator KP yang berwenang memperbarui berkas formulir, template resmi, dan periode KP')

@section('content')
  <div class="card">
    <div class="card-header">
      <div>
        <h3>Pengaturan Periode Akademik &amp; Batas Pengumpulan</h3>
        <p>Informasi ini ditampilkan di halaman Mahasiswa dan Dasbor Monitoring Koordinator KP.</p>
      </div>
    </div>

    <form method="POST" action="{{ route('koordinator.settings.update') }}">
      @csrf
      <div class="form-grid">
        <div class="form-group">
          <label>Periode Akademik Aktif <span class="req">*</span></label>
          <input type="text" name="periode_aktif" class="form-control" value="{{ old('periode_aktif', $periodeAktif) }}" required />
        </div>
        <div class="form-group">
          <label>Batas Akhir Pengumpulan Laporan <span class="req">*</span></label>
          <input type="text" name="batas_pengumpulan" class="form-control" value="{{ old('batas_pengumpulan', $batasPengumpulan) }}" required />
        </div>
      </div>
      <button type="submit" class="btn btn-primary btn-sm">Simpan Pengaturan Periode</button>
    </form>
  </div>

  @foreach($templates as $tpl)
    <div class="card">
      <div class="card-header">
        <div>
          <h3>{{ $tpl->judul }}</h3>
          <p>
            File aktif saat ini: <code>{{ $tpl->file_name }}</code>
            &bull; Diperbarui: {{ $tpl->updated_at?->format('d M Y H:i') }}
            @if($tpl->updater) oleh <strong>{{ $tpl->updater->name }}</strong> @endif
          </p>
        </div>
        <span class="badge badge-{{ $tpl->existsOnDisk() ? 'success' : 'danger' }}">
          {{ $tpl->existsOnDisk() ? 'Tersedia untuk Mahasiswa' : 'File Tidak Ditemukan' }}
        </span>
      </div>

      <form method="POST" action="{{ route('koordinator.templates.update', $tpl) }}" enctype="multipart/form-data">
        @csrf
        <div class="form-grid">
          <div class="form-group">
            <label>Judul Tampilan <span class="req">*</span></label>
            <input type="text" name="judul" class="form-control" value="{{ old('judul', $tpl->judul) }}" required />
          </div>
          <div class="form-group">
            <label>Keterangan Singkat <span class="req">*</span></label>
            <input type="text" name="deskripsi" class="form-control" value="{{ old('deskripsi', $tpl->deskripsi) }}" required />
          </div>
          <div class="form-group full">
            <label>Unggah File Pengganti (DOCX / DOC / PDF, opsional jika hanya ubah teks)</label>
            <input type="file" name="file" class="form-control" accept=".docx,.doc,.pdf" />
            <div class="field-hint">Maksimal 15 MB. Begitu disimpan, mahasiswa yang sudah disetujui KP langsung mengunduh versi terbaru ini.</div>
          </div>
        </div>
        <button type="submit" class="btn btn-success btn-sm">Simpan &amp; Perbarui Berkas</button>
      </form>
    </div>
  @endforeach
@endsection
