<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — Sistem Informasi Kerja Praktik (e-KP) UTM</title>
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}?v={{ @filemtime(public_path('css/portal.css')) }}" />
</head>
<body class="login-page">
  <div class="login-wrapper">
    <div class="login-box">
      <div class="login-header">
        <img src="{{ asset('images/logo-utm.png') }}" alt="Logo Universitas Trunojoyo Madura" />
        <div class="univ">Universitas Trunojoyo Madura</div>
        <h1>Sistem Informasi Kerja Praktik (e-KP)</h1>
        <div class="prodi">Program Studi S-1 Teknik Informatika &bull; Fakultas Teknik</div>
        <div class="login-pillars">
          <span class="login-pillar">1. Pengajuan &amp; Surat QR</span>
          <span class="login-pillar">2. e-Logbook &amp; Seminar</span>
          <span class="login-pillar">3. e-Dossier &amp; KP-7</span>
        </div>
      </div>

      @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
      @endif
      @if(session('info'))
        <div class="alert alert-info">{{ session('info') }}</div>
      @endif
      @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
      @endif

      <form method="POST" action="{{ route('login.post') }}">
        @csrf
        <div class="form-group">
          <label for="login">NIM / NIP / Email (Kampus &amp; Mitra) <span class="req">*</span></label>
          <input id="login" name="login" type="text" class="form-control" value="{{ old('login') }}" placeholder="Masukkan NIM, NIP, atau Email (Kampus / Mitra)" required autofocus />
        </div>
        <div class="form-group">
          <label for="password">Kata Sandi <span class="req">*</span></label>
          <input id="password" name="password" type="password" class="form-control" placeholder="Masukkan kata sandi" required />
        </div>
        <button type="submit" class="btn btn-primary btn-block">Masuk</button>
      </form>
    </div>

    <details class="demo-drawer">
      <summary>Akses Cepat Pengujian Sistem (4 POV &mdash; Sandi: password123)</summary>
      <table class="demo-table">
        @foreach($demoUsers as $u)
          <tr>
            <td>
              <strong>{{ $u->name }}</strong><br>
              <span style="color:var(--text-soft);">
                {{ $u->roleLabel() }} &bull; {{ $u->role === 'mitra' ? $u->email : $u->identifier }}
              </span>
            </td>
            <td style="text-align:right;width:85px;">
              <form method="POST" action="{{ route('demo.login') }}">
                @csrf
                <input type="hidden" name="user_id" value="{{ $u->id }}" />
                <button type="submit" class="btn btn-outline btn-sm">Masuk</button>
              </form>
            </td>
          </tr>
        @endforeach
      </table>
      @if(app()->environment('local'))
        <div style="margin-top:10px;text-align:right;">
          <form method="POST" action="{{ route('demo.reset') }}" onsubmit="return confirm('Kembalikan data pengujian ke kondisi awal?')">
            @csrf
            <button type="submit" class="btn btn-outline btn-sm">Reset Data Awal</button>
          </form>
        </div>
      @endif
    </details>
  </div>
</body>
</html>
