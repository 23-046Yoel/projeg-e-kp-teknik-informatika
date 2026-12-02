@if($app->surat_pengantar_qr)
  @php
    $inviteUrl = $app->mitra_invite_token ? route('mitra.aktivasi', $app->mitra_invite_token) : route('mitra.aktivasi');
    $mitraEmail = $app->mitra?->email ?? $app->email_instansi;
  @endphp
  <div class="card no-print" style="border-left:4px solid var(--navy);">
    <div class="card-header">
      <div>
        <h3>Pratinjau Email Terkirim ke Mitra &amp; Kode Pendaftaran Akun</h3>
        <p>Sistem tidak membuat akun Mitra secara otomatis sebelum pembimbing perusahaan mendaftar sendiri memakai tautan atau kode surat di bawah.</p>
      </div>
      @if($app->mitra_activated_at)
        <span class="badge badge-success">Sudah Terdaftar &amp; Aktif ({{ $app->mitra?->name }})</span>
      @else
        <span class="badge badge-warning">Belum Daftar (Menunggu Pembimbing Mitra)</span>
      @endif
    </div>

    <div style="background:#f8fafc;border:1px solid var(--border);border-radius:6px;padding:14px;font-size:13px;line-height:1.6;">
      <div><strong>Kepada:</strong> {{ $app->nama_instansi }} &lt;<code>{{ $mitraEmail }}</code>&gt;</div>
      <div><strong>Subjek:</strong> [Portal e-KP TI UTM] Surat Pengantar KP {{ $app->surat_pengantar_nomor }} &mdash; {{ $app->mahasiswa->name }}</div>
      <hr style="border:none;border-top:1px solid var(--border);margin:10px 0;">
      <p style="margin:0 0 8px;">
        Yth. Pimpinan / Pembimbing Lapangan <strong>{{ $app->nama_instansi }}</strong>,<br>
        Mahasiswa kami <strong>{{ $app->mahasiswa->name }}</strong> ({{ $app->mahasiswa->identifier }}) telah disetujui melaksanakan Kerja Praktik periode
        {{ $app->tanggal_mulai->format('d M Y') }} s.d. {{ $app->tanggal_selesai->format('d M Y') }} dengan judul <em>"{{ $app->judul_kp }}"</em>.
      </p>
      @if($app->mitra_activated_at)
        <p style="margin:0;">
          Akun Pembimbing Lapangan Anda (<code>{{ $mitraEmail }}</code>) sudah aktif. Silakan masuk melalui <a href="{{ route('login') }}">{{ route('login') }}</a> memakai email &amp; kata sandi Anda untuk menyetujui e-Logbook dan mengisi nilai KP-6a.
        </p>
      @else
        <p style="margin:0 0 8px;">
          Untuk membuka dasbor Pembimbing Lapangan (e-Approval Logbook, Nilai KP-6a, &amp; Cek Berkas), silakan aktifkan akun Anda satu kali melalui tautan undangan berikut:
        </p>
        <div style="background:#fff;border:1px dashed var(--border-strong);padding:8px 10px;border-radius:4px;word-break:break-all;margin-bottom:8px;">
          <strong>Link Aktivasi Mitra:</strong> <a href="{{ $inviteUrl }}">{{ $inviteUrl }}</a>
        </div>
        <div>
          <strong>Atau aktivasi manual di menu Login</strong> memakai Email: <code>{{ $mitraEmail }}</code> &bull;
          Kode Akses: <code>{{ $app->mitra_invite_code ?? $app->surat_pengantar_nomor }}</code> / No. Surat: <code>{{ $app->surat_pengantar_nomor }}</code>
        </div>
      @endif
    </div>

    <div class="flex-row" style="margin-top:12px;gap:8px;flex-wrap:wrap;">
      @if(!$app->mitra_activated_at && $app->mitra_invite_token)
        <a href="{{ $inviteUrl }}" class="btn btn-primary btn-sm">Buka Halaman Daftar Mitra &rarr;</a>
      @endif
      @auth
        @if(auth()->user()->role === 'koordinator')
          <form method="POST" action="{{ route('koordinator.mitra.resend', $app) }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn btn-success btn-sm">Kirim Email ke Gmail Mitra</button>
          </form>
        @endif
      @endauth
      <a href="{{ route('dokumen.surat_pengantar', $app) }}" class="btn btn-outline btn-sm">Lihat Surat Pengantar QR</a>
    </div>
  </div>
@endif
