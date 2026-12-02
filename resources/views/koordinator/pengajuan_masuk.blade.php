@extends('layouts.app')
@section('title', 'Pengajuan KP Masuk (Menunggu ACC) — POV Koordinator')
@section('heading', 'Pengajuan KP Masuk (Menunggu Verifikasi & ACC)')
@section('subheading', 'Periksa langsung berkas bukti SKS dan surat mitra yang diunggah mahasiswa, lalu tulis catatan keputusan')

@section('topbar_actions')
  <a href="{{ route('koordinator.acc') }}" class="btn btn-outline btn-sm">Lihat Mahasiswa Sudah Di-ACC &rarr;</a>
@endsection

@section('content')
  <div class="card">
    <div class="card-header">
      <div>
        <h3>Daftar Mahasiswa Baru Mengajukan KP (Belum Di-ACC)</h3>
        <p>Periksa berkas yang diunggah mahasiswa terlebih dahulu, lalu ketik catatan/komentar keputusan (alasan diterima atau ditolak).</p>
      </div>
      <span class="badge badge-warning">{{ $pending->count() }} Menunggu ACC</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Mahasiswa</th>
            <th>Instansi &amp; Judul KP</th>
            <th>Berkas Upload Mahasiswa</th>
            <th>Pemeriksaan &amp; Komentar Koordinator KP</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pending as $app)
            <tr>
              <td>
                <strong>{{ $app->mahasiswa->name }}</strong><br>
                <small>{{ $app->mahasiswa->identifier }}</small><br>
                <small style="color:var(--text-soft);">{{ $app->mahasiswa->prodi }}</small>
              </td>
              <td>
                <strong>{{ $app->nama_instansi }}</strong><br>
                <small>{{ $app->email_instansi }} &bull; {{ $app->alamat_instansi }}</small><br>
                <div style="margin-top:4px;"><strong>{{ $app->judul_kp }}</strong></div>
                <small style="color:var(--text-soft);">{{ $app->tanggal_mulai->format('d M Y') }} &ndash; {{ $app->tanggal_selesai->format('d M Y') }}</small>
              </td>
              <td>
                <div class="action-stack">
                  @if($app->bukti_sks_path)
                    <button type="button"
                      class="btn btn-outline btn-sm"
                      onclick="bukaPreview('Bukti SKS — {{ e($app->mahasiswa->name) }} ({{ e($app->bukti_sks_nama) }})', '{{ route('dokumen.lampiran', [$app, 'bukti-sks']) }}')">
                      Lihat Bukti SKS ({{ \Illuminate\Support\Str::limit($app->bukti_sks_nama, 20) }})
                    </button>
                  @else
                    <span class="badge badge-muted">Bukti SKS tidak ada</span>
                  @endif

                  @if($app->surat_konfirmasi_path)
                    <button type="button"
                      class="btn btn-outline btn-sm"
                      onclick="bukaPreview('Surat Mitra — {{ e($app->mahasiswa->name) }} ({{ e($app->surat_konfirmasi_nama) }})', '{{ route('dokumen.lampiran', [$app, 'surat-mitra']) }}')">
                      Lihat Surat Mitra ({{ \Illuminate\Support\Str::limit($app->surat_konfirmasi_nama, 20) }})
                    </button>
                  @else
                    <span class="badge badge-muted">Surat Mitra belum diunggah</span>
                  @endif
                </div>
              </td>
              <td style="min-width:290px;">
                <form method="POST" action="{{ route('koordinator.surat.sign', $app) }}">
                  @csrf
                  <label style="display:block;font-size:12px;font-weight:600;margin-bottom:4px;">
                    Catatan / Komentar untuk Mahasiswa:
                  </label>
                  <textarea name="catatan_koordinator" rows="2" class="form-control" style="font-size:12.5px;margin-bottom:8px;" placeholder="Ketik alasan diterima atau alasan ditolak untuk mahasiswa..."></textarea>

                  <label style="display:flex;align-items:center;gap:6px;font-size:12px;color:var(--text-muted);margin-bottom:8px;cursor:pointer;">
                    <input type="checkbox" required />
                    <span>Berkas bukti SKS &amp; lampiran sudah saya periksa</span>
                  </label>

                  <div class="flex-row" style="gap:6px;">
                    <button type="submit" formaction="{{ route('koordinator.surat.sign', $app) }}" class="btn btn-success btn-sm" style="flex:1;">
                      ACC &amp; Terbitkan Surat
                    </button>
                    <button type="submit" formaction="{{ route('koordinator.pengajuan.reject', $app) }}" class="btn btn-danger-outline btn-sm">
                      Tolak KP
                    </button>
                  </div>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" style="text-align:center;color:var(--text-soft);">Belum ada pengajuan KP baru yang menunggu verifikasi.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  @if($rejected->isNotEmpty())
  <div class="card">
    <div class="card-header">
      <div>
        <h3>Riwayat Pengajuan Ditolak / Menunggu Perbaikan</h3>
        <p>Mahasiswa yang pengajuannya ditolak dapat membaca catatan Anda dan mengunggah ulang berkasnya.</p>
      </div>
    </div>
    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Mahasiswa</th>
            <th>Instansi &amp; Judul</th>
            <th>Catatan Penolakan Koordinator</th>
          </tr>
        </thead>
        <tbody>
          @foreach($rejected as $rej)
            <tr>
              <td><strong>{{ $rej->mahasiswa->name }}</strong><br><small>{{ $rej->mahasiswa->identifier }}</small></td>
              <td>{{ $rej->nama_instansi }} &mdash; {{ $rej->judul_kp }}</td>
              <td><span class="badge badge-danger">Ditolak</span> {{ $rej->catatan_validasi }}</td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
  @endif

  <div id="previewModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.65);z-index:1000;align-items:center;justify-content:center;padding:20px;">
    <div style="background:#fff;border-radius:6px;max-width:860px;width:100%;max-height:90vh;display:flex;flex-direction:column;overflow:hidden;border:1px solid var(--border-strong);">
      <div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;background:var(--surface-alt);">
        <strong id="previewTitle" style="font-size:14px;color:var(--navy);">Preview Lampiran</strong>
        <div class="flex-row">
          <a id="previewNewTab" href="#" target="_blank" class="btn btn-outline btn-sm">Buka Tab Baru</a>
          <button type="button" onclick="tutupPreview()" class="btn btn-primary btn-sm">Tutup</button>
        </div>
      </div>
      <div id="previewBody" style="padding:16px;overflow:auto;text-align:center;background:#f8fafc;min-height:360px;"></div>
    </div>
  </div>

  <script>
    function bukaPreview(title, url) {
      document.getElementById('previewTitle').textContent = title;
      document.getElementById('previewNewTab').href = url;
      const body = document.getElementById('previewBody');
      if (title.toLowerCase().includes('.pdf')) {
        body.innerHTML = '<iframe src="' + url + '" style="width:100%;height:70vh;border:none;"></iframe>';
      } else {
        body.innerHTML = '<img src="' + url + '" alt="Lampiran Mahasiswa" style="max-width:100%;max-height:72vh;border:1px solid #cbd5e1;" />';
      }
      document.getElementById('previewModal').style.display = 'flex';
    }
    function tutupPreview() {
      document.getElementById('previewModal').style.display = 'none';
      document.getElementById('previewBody').innerHTML = '';
    }
  </script>
@endsection
