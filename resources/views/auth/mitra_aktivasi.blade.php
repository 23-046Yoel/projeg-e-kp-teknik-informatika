<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Aktivasi Akun Pembimbing Mitra — Portal e-KP UTM</title>
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}?v={{ @filemtime(public_path('css/portal.css')) }}" />
</head>
<body class="login-page">
  <div class="login-wrapper" style="max-width:540px;">
    <div class="login-box">
      <div class="login-header">
        <img src="{{ asset('images/logo-utm.png') }}" alt="Logo Universitas Trunojoyo Madura" />
        <div class="univ">Universitas Trunojoyo Madura</div>
        <h1>Pendaftaran Akun Pembimbing Mitra</h1>
        <div class="prodi">Daftar Mandiri Memakai Undangan / Kode Surat Pengantar KP &bull; Teknik Informatika</div>
      </div>

      @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
      @endif
      @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
      @endif
      @if($errors->any())
        <div class="alert alert-danger">
          <ul style="margin:0 0 0 18px;padding:0;">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        </div>
      @endif

      @if($invalidToken)
        <div class="alert alert-danger">
          Tautan undangan Pembimbing Mitra tidak valid atau belum diterbitkan. Gunakan formulir aktivasi manual dengan memasukkan <strong>Email Instansi</strong> dan <strong>Nomor / Kode Surat Pengantar</strong>, atau hubungi mahasiswa/Koordinator KP.
        </div>
      @endif

      @if($kp)
        <div class="alert alert-info" style="margin-bottom:14px;">
          <strong>Surat Pengantar Terverifikasi:</strong> {{ $kp->surat_pengantar_nomor }}<br>
          <strong>Instansi:</strong> {{ $kp->nama_instansi }} ({{ $kp->mitra?->email ?? $kp->email_instansi }})<br>
          <strong>Mahasiswa KP:</strong> {{ $kp->mahasiswa->name }} ({{ $kp->mahasiswa->identifier }})
        </div>

        @if($kp->mitra_activated_at)
          <div class="alert alert-success">
            Akun Pembimbing Lapangan untuk surat pengantar ini <strong>sudah aktif</strong> atas nama <strong>{{ $kp->mitra?->name }}</strong>. Silakan masuk langsung memakai email <code>{{ $kp->mitra?->email ?? $kp->email_instansi }}</code> dan kata sandi Anda di halaman Login.
          </div>
          <a href="{{ route('login') }}" class="btn btn-primary btn-block">Masuk ke Halaman Login</a>
        @else
          @auth
            <div class="alert alert-warning">
              Saat ini browser Anda sedang login sebagai <strong>{{ auth()->user()->name }} ({{ auth()->user()->roleLabel() }})</strong>. Menyelesaikan aktivasi di bawah akan otomatis mengalihkan sesi ke akun <strong>Pembimbing Mitra</strong>.
            </div>
          @endauth

          <form method="POST" action="{{ route('mitra.aktivasi.post', $token) }}">
            @csrf
            <div class="form-group">
              <label>Email Login Perusahaan</label>
              <input type="email" class="form-control" value="{{ $kp->mitra?->email ?? $kp->email_instansi }}" readonly />
              <div class="field-hint">Simpan email ini untuk login kembali pada kunjungan berikutnya.</div>
            </div>
            <div class="form-group">
              <label for="nama_pembimbing">Nama Lengkap Pembimbing Lapangan <span class="req">*</span></label>
              <input id="nama_pembimbing" name="nama_pembimbing" type="text" class="form-control" value="{{ old('nama_pembimbing', $kp->nama_pembimbing_mitra ?? $kp->mitra?->name) }}" placeholder="Contoh: Budi Santoso, S.Kom." required autofocus />
            </div>
            <div class="form-group">
              <label for="password">Buat Kata Sandi Baru <span class="req">*</span></label>
              <div style="position:relative;">
                <input id="password" name="password" type="password" class="form-control" style="padding-right:40px;" placeholder="Minimal 6 karakter" required />
                <button type="button" class="toggle-pw-btn" data-target="password" aria-label="Lihat kata sandi" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted);padding:4px;display:flex;align-items:center;">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
              </div>
            </div>
            <div class="form-group">
              <label for="password_confirmation">Ulangi Kata Sandi <span class="req">*</span></label>
              <div style="position:relative;">
                <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" style="padding-right:40px;" placeholder="Ketik ulang kata sandi" required />
                <button type="button" class="toggle-pw-btn" data-target="password_confirmation" aria-label="Lihat ulang kata sandi" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted);padding:4px;display:flex;align-items:center;">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                </button>
              </div>
            </div>
            <button type="submit" class="btn btn-success btn-block">Aktifkan Akun &amp; Masuk Dashboard Mitra</button>
          </form>
        @endif
      @else
        <p style="font-size:13px;color:var(--text-muted);margin-bottom:14px;">
          Masukkan <strong>Email Resmi Mitra</strong> dan <strong>Nomor Surat / Kode QR / Kode Akses</strong> yang tercantum pada Surat Pengantar KP mahasiswa untuk mengaktifkan akun pertama kali.
        </p>
        <form method="POST" action="{{ route('mitra.aktivasi.post') }}">
          @csrf
          <div class="form-group">
            <label for="email_instansi">Email Resmi Mitra <span class="req">*</span></label>
            <input id="email_instansi" name="email_instansi" type="email" class="form-control" value="{{ old('email_instansi') }}" placeholder="Contoh: hr@perusahaan.co.id" required autofocus />
          </div>
          <div class="form-group">
            <label for="kode_akses">Nomor Surat / Kode QR / Kode Akses Mitra <span class="req">*</span></label>
            <input id="kode_akses" name="kode_akses" type="text" class="form-control" value="{{ old('kode_akses') }}" placeholder="Contoh: B/121/UN46.3.4/KP/2026 atau MTR-XXXXXX" required />
          </div>
          <div class="form-group">
            <label for="nama_pembimbing">Nama Lengkap Pembimbing Lapangan <span class="req">*</span></label>
            <input id="nama_pembimbing" name="nama_pembimbing" type="text" class="form-control" value="{{ old('nama_pembimbing') }}" placeholder="Masukkan nama pembimbing lapangan" required />
          </div>
          <div class="form-group">
            <label for="password">Buat Kata Sandi Baru <span class="req">*</span></label>
            <div style="position:relative;">
              <input id="password" name="password" type="password" class="form-control" style="padding-right:40px;" placeholder="Minimal 6 karakter" required />
              <button type="button" class="toggle-pw-btn" data-target="password" aria-label="Lihat kata sandi" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted);padding:4px;display:flex;align-items:center;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
          </div>
          <div class="form-group">
            <label for="password_confirmation">Ulangi Kata Sandi <span class="req">*</span></label>
            <div style="position:relative;">
              <input id="password_confirmation" name="password_confirmation" type="password" class="form-control" style="padding-right:40px;" placeholder="Ketik ulang kata sandi" required />
              <button type="button" class="toggle-pw-btn" data-target="password_confirmation" aria-label="Lihat ulang kata sandi" style="position:absolute;right:10px;top:50%;transform:translateY(-50%);background:none;border:none;cursor:pointer;color:var(--text-muted);padding:4px;display:flex;align-items:center;">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
              </button>
            </div>
          </div>
          <button type="submit" class="btn btn-success btn-block">Verifikasi Surat &amp; Aktifkan Akun Mitra</button>
        </form>
      @endif

      <div class="login-footer-links">
        <a href="{{ route('login') }}">&larr; Kembali ke Halaman Login</a>
        <a href="{{ route('verifikasi.qr') }}">Cek Keaslian QR Surat</a>
      </div>
    </div>
  </div>
  <script>
    document.querySelectorAll('.toggle-pw-btn').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var input = document.getElementById(btn.getAttribute('data-target'));
        if (!input) return;
        var isHidden = input.type === 'password';
        input.type = isHidden ? 'text' : 'password';
        btn.style.color = isHidden ? 'var(--primary, #2563eb)' : 'var(--text-muted)';
      });
    });
  </script>
</body>
</html>
