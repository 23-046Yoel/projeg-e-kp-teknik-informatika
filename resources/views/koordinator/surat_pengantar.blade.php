@extends('layouts.app')
@section('title', '1-Click e-Sign Surat Pengantar — POV Koordinator KP')
@section('heading', 'Persetujuan Surat Pengantar KP')
@section('subheading', 'Daftar pengajuan mahasiswa yang telah memenuhi syarat SKS dan siap diterbitkan surat pengantarnya')

@section('content')
  <div class="card">
    <div class="card-header">
      <div>
        <h3>Antrean Pengajuan Lolos Validasi Berkas SKS</h3>
        <p>Tidak perlu cetak kertas, cap basah, atau menyerahkan hardcopy ke mahasiswa.</p>
      </div>
      <span class="badge badge-warning">{{ $pending->count() }} Menunggu Persetujuan</span>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Mahasiswa &amp; SKS</th>
            <th>Instansi &amp; Email Mitra</th>
            <th>Judul &amp; Periode KP</th>
            <th>Aksi 1-Click e-Sign</th>
          </tr>
        </thead>
        <tbody>
          @forelse($pending as $app)
            <tr>
              <td>
                <strong>{{ $app->mahasiswa->name }}</strong><br>
                <small>{{ $app->mahasiswa->identifier }}</small><br>
                <span class="badge badge-success">{{ $app->sks_tervalidasi }} SKS (Tervalidasi)</span>
              </td>
              <td>
                <strong>{{ $app->nama_instansi }}</strong><br>
                <small>{{ $app->email_instansi }}</small><br>
                <small style="color:var(--text-soft);">{{ $app->alamat_instansi }}</small>
              </td>
              <td>
                <strong>{{ $app->judul_kp }}</strong><br>
                <small>{{ $app->tanggal_mulai->format('d M Y') }} &ndash; {{ $app->tanggal_selesai->format('d M Y') }}</small><br>
                <small style="color:var(--text-soft);">
                  Bukti SKS: {{ $app->bukti_sks_nama ?? 'Tervalidasi Koordinator' }} &bull;
                  Surat Mitra: {{ $app->surat_konfirmasi_nama ?? '-' }}
                </small>
              </td>
              <td>
                <form method="POST" action="{{ route('koordinator.surat.sign', $app) }}">
                  @csrf
                  <button type="submit" class="btn btn-success btn-sm">1-Click e-Sign &amp; Kirim Email Mitra</button>
                </form>
              </td>
            </tr>
          @empty
            <tr><td colspan="4" style="text-align:center;color:var(--text-soft);">Tidak ada pengajuan yang menunggu tanda tangan surat pengantar.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

  <div class="card">
    <div class="card-header">
      <div>
        <h3>Riwayat Surat Pengantar Digital Terbit</h3>
        <p>Seluruh surat dilengkapi tanda tangan QR Code dan otomatis dikirim via email ke mitra.</p>
      </div>
    </div>

    <div class="table-wrap">
      <table>
        <thead>
          <tr>
            <th>Nomor Surat</th>
            <th>Mahasiswa</th>
            <th>Mitra Tujuan</th>
            <th>Waktu e-Sign &amp; Dispatch</th>
            <th>Preview</th>
          </tr>
        </thead>
        <tbody>
          @forelse($issued as $app)
            <tr>
              <td><strong>{{ $app->surat_pengantar_nomor }}</strong><br><small><code>{{ $app->surat_pengantar_qr }}</code></small></td>
              <td>{{ $app->mahasiswa->name }} ({{ $app->mahasiswa->identifier }})</td>
              <td>{{ $app->nama_instansi }}<br><small>{{ $app->email_instansi }}</small></td>
              <td>{{ $app->surat_pengantar_signed_at?->format('d M Y H:i') }}</td>
              <td><a href="{{ route('dokumen.surat_pengantar', $app) }}" class="btn btn-outline btn-sm">Lihat Surat QR</a></td>
            </tr>
          @empty
            <tr><td colspan="5" style="text-align:center;color:var(--text-soft);">Belum ada surat pengantar diterbitkan.</td></tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>
@endsection
