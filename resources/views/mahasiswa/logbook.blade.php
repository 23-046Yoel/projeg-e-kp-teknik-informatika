@extends('layouts.app')
@section('title', 'e-Logbook Bimbingan — Portal e-KP')
@section('heading', 'e-Logbook Bimbingan Kerja Praktik')
@section('subheading', 'Catat kegiatan mingguan KP dan unggah bukti lampiran untuk diperiksa Dosen Pembimbing, Pembimbing Lapangan, & Koordinator KP')

@section('content')
  @if(!$kp || in_array($kp->status, ['ditolak_sks', 'menunggu_surat']))
    <div class="alert alert-warning">
      Menu <strong>e-Logbook</strong> aktif setelah pengajuan disetujui Koordinator KP.
    </div>
  @else
    <div class="two-col">
      <div class="card">
        <div class="card-header">
          <div>
            <h3>Daftar Catatan e-Logbook Mingguan</h3>
            <p>Syarat menuju Seminar KP: minimal <strong>2 entri e-Logbook</strong> disetujui oleh Dosen &amp; Mitra + Nilai Lapangan (KP-6a) masuk.</p>
          </div>
          <span class="badge badge-info">Disetujui Penuh: {{ $kp->approvedLogbookCount() }} / 2</span>
        </div>

        <div class="table-wrap">
          <table>
            <thead>
              <tr>
                <th>Minggu</th>
                <th>Kegiatan &amp; Lampiran</th>
                <th>e-Approval Dosen</th>
                <th>e-Approval Mitra</th>
              </tr>
            </thead>
            <tbody>
              @forelse($kp->logbooks as $lb)
                <tr>
                  <td><strong>M-{{ $lb->minggu_ke }}</strong><br><small>{{ $lb->tanggal->format('d M Y') }}</small></td>
                  <td>
                    <strong>{{ $lb->judul_kegiatan }}</strong><br>
                    <small style="color:var(--text-muted);">{{ $lb->uraian }}</small>
                    @if($lb->lampiran_path)
                      <div class="flex-row" style="margin-top:6px;gap:6px;">
                        <button type="button" class="btn btn-outline btn-sm"
                          onclick="bukaPreview('Logbook M-{{ $lb->minggu_ke }} ({{ e($lb->lampiran_nama) }})', '{{ route('dokumen.logbook_file', $lb) }}', '{{ route('dokumen.logbook_file', [$lb, 'mode' => 'download']) }}')">
                          Preview Lampiran
                        </button>
                        <a href="{{ route('dokumen.logbook_file', [$lb, 'mode' => 'download']) }}" class="btn btn-outline btn-sm">Download</a>
                      </div>
                    @endif
                  </td>
                  <td>
                    @if($lb->approved_dosen_at)
                      <span class="badge badge-success">Disetujui</span><br>
                      <small>{{ $lb->catatan_dosen }}</small>
                    @else
                      <span class="badge badge-warning">Menunggu</span>
                    @endif
                  </td>
                  <td>
                    @if($lb->approved_mitra_at)
                      <span class="badge badge-success">Disetujui</span><br>
                      <small>{{ $lb->catatan_mitra }}</small>
                    @else
                      <span class="badge badge-warning">Menunggu</span>
                    @endif
                  </td>
                </tr>
              @empty
                <tr><td colspan="4" style="text-align:center;color:var(--text-soft);">Belum ada catatan e-Logbook. Silakan tambahkan di formulir sebelah kanan.</td></tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="card">
        <div class="card-header">
          <div>
            <h3>Tambah Entri e-Logbook Baru</h3>
            <p>Catat progres mingguan beserta lampiran bukti kegiatan/bimbingan.</p>
          </div>
        </div>

        <form method="POST" action="{{ route('mahasiswa.logbook.store') }}" enctype="multipart/form-data">
          @csrf
          <div class="form-group">
            <label>Minggu Ke- <span class="req">*</span></label>
            <input type="number" name="minggu_ke" min="1" max="16" class="form-control" value="{{ ($kp->logbooks->max('minggu_ke') ?? 0) + 1 }}" required />
          </div>
          <div class="form-group">
            <label>Tanggal Kegiatan <span class="req">*</span></label>
            <input type="date" name="tanggal" class="form-control" value="{{ now()->format('Y-m-d') }}" required />
          </div>
          <div class="form-group">
            <label>Judul Kegiatan / Bimbingan <span class="req">*</span></label>
            <input type="text" name="judul_kegiatan" class="form-control" placeholder="Contoh: Perancangan Database & API SIAKAD" required />
          </div>
          <div class="form-group">
            <label>Uraian Progres <span class="req">*</span></label>
            <textarea name="uraian" rows="3" class="form-control" placeholder="Jelaskan aktivitas KP atau revisi laporan yang dikerjakan..." required></textarea>
          </div>
          <div class="form-group">
            <label>Upload Lampiran Bukti / Foto / Scan Kartu (PDF/JPG/PNG/DOCX)</label>
            <input type="file" name="lampiran" class="form-control" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" />
            <div class="field-hint">Maksimal 5 MB. Dapat dipreview &amp; diunduh oleh Dospem, Mitra, dan Koordinator KP.</div>
          </div>
          <button type="submit" class="btn btn-primary btn-block">Simpan e-Logbook</button>
        </form>
      </div>
    </div>
    @include('partials.preview_modal')
  @endif
@endsection
