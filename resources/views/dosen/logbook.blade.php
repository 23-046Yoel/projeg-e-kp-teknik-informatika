@extends('layouts.app')
@section('title', 'Review e-Logbook — POV Dosen')
@section('heading', 'Review & Persetujuan Logbook Mahasiswa')
@section('subheading', 'Tinjau dan setujui catatan bimbingan mingguan mahasiswa bimbingan Anda')

@section('content')
  @forelse($applications as $app)
    <div class="card">
      <div class="card-header">
        <div>
          <h3>{{ $app->mahasiswa->name }} ({{ $app->mahasiswa->identifier }})</h3>
          <p>{{ $app->judul_kp }} &mdash; {{ $app->nama_instansi }}</p>
        </div>
        <span class="badge badge-info">Logbook Lolos Kedua Pihak: {{ $app->approvedLogbookCount() }} / 2</span>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Minggu</th>
              <th>Kegiatan &amp; Uraian</th>
              <th>Status Mitra</th>
              <th>Status Dosen &amp; Aksi e-Approval</th>
            </tr>
          </thead>
          <tbody>
            @forelse($app->logbooks as $lb)
              <tr>
                <td><strong>M-{{ $lb->minggu_ke }}</strong><br><small>{{ $lb->tanggal->format('d M Y') }}</small></td>
                <td>
                  <strong>{{ $lb->judul_kegiatan }}</strong><br><small>{{ $lb->uraian }}</small>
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
                  @if($lb->approved_mitra_at)
                    <span class="badge badge-success">Disetujui Mitra</span>
                  @else
                    <span class="badge badge-warning">Menunggu Mitra</span>
                  @endif
                </td>
                <td>
                  @if($lb->approved_dosen_at)
                    <span class="badge badge-success">Disetujui ({{ $lb->approved_dosen_at->format('d M') }})</span><br>
                    <small>{{ $lb->catatan_dosen }}</small>
                  @else
                    <form method="POST" action="{{ route('dosen.logbook.approve', $lb) }}" class="flex-row">
                      @csrf
                      <input type="text" name="catatan_dosen" class="form-control" style="max-width:220px;padding:6px 9px;" placeholder="Catatan pembimbing (opsional)" />
                      <button type="submit" class="btn btn-success btn-sm">e-Approve</button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="4" style="color:var(--text-soft);">Mahasiswa belum mengisi e-Logbook.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  @empty
    <div class="alert alert-info">Belum ada mahasiswa pada tahap pelaksanaan KP.</div>
  @endforelse
  @include('partials.preview_modal')
@endsection
