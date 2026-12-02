@extends('layouts.app')
@section('title', 'e-Approval Logbook Mitra — Portal e-KP')
@section('heading', 'Review & Persetujuan Logbook Lapangan')
@section('subheading', 'Tinjau dan setujui catatan kegiatan mingguan mahasiswa selama KP di perusahaan')

@section('content')
  @forelse($applications as $app)
    <div class="card">
      <div class="card-header">
        <div>
          <h3>{{ $app->mahasiswa->name }} ({{ $app->mahasiswa->identifier }})</h3>
          <p>{{ $app->judul_kp }}</p>
        </div>
        <span class="badge badge-{{ $app->statusMeta()['badge'] }}">{{ $app->statusMeta()['label'] }}</span>
      </div>

      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Minggu</th>
              <th>Kegiatan &amp; Uraian</th>
              <th>Status Dosen</th>
              <th>Status Mitra &amp; Aksi</th>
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
                  @if($lb->approved_dosen_at)
                    <span class="badge badge-success">Disetujui Dosen</span>
                  @else
                    <span class="badge badge-warning">Menunggu Dosen</span>
                  @endif
                </td>
                <td>
                  @if($lb->approved_mitra_at)
                    <span class="badge badge-success">Disetujui ({{ $lb->approved_mitra_at->format('d M') }})</span><br>
                    <small>{{ $lb->catatan_mitra }}</small>
                  @else
                    <form method="POST" action="{{ route('mitra.logbook.approve', $lb) }}" class="flex-row">
                      @csrf
                      <input type="text" name="catatan_mitra" class="form-control" style="max-width:220px;padding:6px 9px;" placeholder="Catatan mentor (opsional)" />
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
    <div class="alert alert-info">Belum ada mahasiswa magang aktif.</div>
  @endforelse
  @include('partials.preview_modal')
@endsection
