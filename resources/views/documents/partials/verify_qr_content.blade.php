<div class="card">
  <div class="card-header">
    <div>
      <h3>Validasi Keaslian Tanda Tangan Elektronik (QR Code)</h3>
      <p>Pastikan Surat Pengantar, Berita Acara KP-5, Pengesahan, e-Dossier, dan e-Kuitansi KP-7 benar-benar diterbitkan resmi oleh Sistem e-KP UTM (menggantikan tanda tangan &amp; stempel basah).</p>
    </div>
  </div>

  <form method="GET" action="{{ route('verifikasi.qr') }}" class="flex-row" style="margin-bottom:16px;">
    <input type="text" name="kode" value="{{ $kode }}" class="form-control" style="flex:1;" placeholder="Masukkan / tempel kode QR (contoh: QR-SP-BIMA0058-1 atau QR-DOS-AISYAH12-2)" required />
    <button type="submit" class="btn btn-primary">Periksa Keaslian</button>
    @auth
      @if($kode !== '')
        <a href="{{ route('verifikasi.qr') }}" class="btn btn-outline">Reset</a>
      @endif
    @else
      <a href="{{ route('login') }}" class="btn btn-outline">Masuk Portal</a>
    @endauth
  </form>

  @if($kode !== '')
    @if($result)
      <div class="alert alert-success">
        <strong>DOKUMEN VALID &amp; TERVERIFIKASI ASLI!</strong><br>
        Jenis Dokumen: <strong>{{ $jenis }}</strong>
      </div>

      <div class="two-col" style="align-items:start;">
        <table>
          <tr><th style="width:190px;">Nomor / Kode Dokumen</th><td><strong>{{ $docMeta['nomor'] ?? '-' }}</strong></td></tr>
          <tr><th>Penanda Tangan Sah</th><td>{{ $docMeta['penanda_tangan'] ?? '-' }}</td></tr>
          <tr><th>Waktu Pengesahan</th><td>{{ $docMeta['waktu_sah'] ?? '-' }}</td></tr>
          <tr><th>Mahasiswa</th><td><strong>{{ $result->mahasiswa->name }}</strong> ({{ $result->mahasiswa->identifier }})</td></tr>
          <tr><th>Judul KP</th><td>{{ $result->judul_kp }}</td></tr>
          <tr><th>Instansi Mitra</th><td>{{ $result->nama_instansi }}</td></tr>
          <tr><th>Dosen Pembimbing</th><td>{{ $result->dosen?->name ?? '-' }}</td></tr>
          <tr><th>Koordinator KP</th><td>{{ $result->koordinator?->name ?? '-' }}</td></tr>
        </table>

        <div class="card" style="margin-bottom:0;">
          <div class="qr-box">
            {!! \App\Support\QrSvg::render($kode, 92) !!}
            <div class="qr-meta">
              <strong>Stempel QR Digital Sah</strong>
              Kode: <code>{{ $kode }}</code><br>
              Tautan Publik: <small>{{ route('verifikasi.qr', $kode) }}</small>
            </div>
          </div>

          @auth
            @if(!empty($docMeta['doc_route']) && (auth()->user()->role === 'koordinator' || in_array(auth()->id(), [$result->mahasiswa_id, $result->dosen_id, $result->mitra_id], true)))
              <div style="margin-top:12px;">
                <a href="{{ $docMeta['doc_route'] }}" class="btn btn-success btn-sm btn-block">Buka &amp; Cetak Dokumen Asli</a>
              </div>
            @endif
          @endauth
        </div>
      </div>
    @else
      <div class="alert alert-danger" style="margin-bottom:0;">
        Kode QR <code>{{ $kode }}</code> tidak ditemukan dalam basis data Portal e-KP UTM. Pastikan tidak ada salah ketik atau huruf kurang.
      </div>
    @endif
  @else
    <div class="alert alert-info" style="margin-bottom:0;">
      <strong>Cara Pakai:</strong> Masukkan kode QR yang tercetak di bawah kotak QR dokumen (atau klik tombol <strong>Cek QR</strong> pada daftar dokumen di bawah ini jika Anda sudah login). Pihak perusahaan mitra maupun bagian akademik juga dapat membuka halaman ini tanpa login untuk memeriksa keaslian surat/dokumen mahasiswa.
    </div>
  @endif
</div>

@auth
  <div class="card">
    <div class="card-header">
      <div>
        <h3>Daftar Kode QR Dokumen Terkait Akun Anda</h3>
        <p>Klik tombol <strong>Cek Keaslian</strong> untuk langsung memverifikasi kode QR dokumen yang sudah terbit.</p>
      </div>
      <span class="badge badge-info">{{ $availableQrs->count() }} Dokumen Ber-QR</span>
    </div>

    @if($availableQrs->isNotEmpty())
      <div class="table-wrap">
        <table>
          <thead>
            <tr>
              <th>Mahasiswa</th>
              <th>Jenis Dokumen</th>
              <th>Nomor / Kode</th>
              <th>Kode QR</th>
              <th style="width:220px;">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($availableQrs as $item)
              <tr>
                <td><strong>{{ $item['mahasiswa_nama'] }}</strong><br><small>{{ $item['mahasiswa_nim'] }}</small></td>
                <td>{{ $item['jenis'] }}</td>
                <td>{{ $item['nomor'] }}</td>
                <td><code>{{ $item['qr'] }}</code></td>
                <td>
                  <div class="flex-row" style="gap:6px;">
                    <a href="{{ route('verifikasi.qr', $item['qr']) }}" class="btn btn-primary btn-sm">Cek Keaslian</a>
                    @if(!empty($item['doc_url']))
                      <a href="{{ $item['doc_url'] }}" class="btn btn-outline btn-sm">Buka</a>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="alert alert-warning" style="margin-bottom:0;">
        Belum ada dokumen ber-QR Code yang terbit pada akun Anda. Kode QR akan terbit otomatis setelah Koordinator KP menyetujui Surat Pengantar KP, Dosen menandatangani Berita Acara Seminar (KP-5), serta saat pengesahan akhir (e-Dossier &amp; e-Kuitansi KP-7).
      </div>
    @endif
  </div>
@endauth
