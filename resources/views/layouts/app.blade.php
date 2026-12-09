<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>@yield('title', 'Portal e-KP — Teknik Informatika UTM')</title>
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}?v={{ @filemtime(public_path('css/portal.css')) }}" />
</head>
<body>
  <div class="app-shell">
    <aside class="sidebar" id="portalSidebar">
      <div class="sidebar-brand">
        <img src="{{ asset('images/logo-utm.png') }}" alt="Logo UTM" />
        <div>
          <div class="title">Sistem Informasi KP</div>
          <div class="subtitle">Teknik Informatika UTM</div>
        </div>
      </div>

      <div class="sidebar-nav-collapse">
      @auth
      <div class="user-panel">
        <div class="name">{{ auth()->user()->name }}</div>
        <div class="ident">{{ auth()->user()->identifier }} &bull; {{ auth()->user()->prodi }}</div>
        <span class="role-tag">{{ auth()->user()->roleLabel() }}</span>
      </div>

      <div class="nav-section">Navigasi</div>
      @if(auth()->user()->role === 'mahasiswa')
        <a href="{{ route('mahasiswa.dashboard') }}" class="nav-link {{ request()->routeIs('mahasiswa.dashboard') ? 'active' : '' }}">Ringkasan Progres</a>
        <a href="{{ route('mahasiswa.pengajuan') }}" class="nav-link {{ request()->routeIs('mahasiswa.pengajuan') ? 'active' : '' }}">1. Minta Surat Pengantar (TU)</a>
        <a href="{{ route('mahasiswa.surat_balasan') }}" class="nav-link {{ request()->routeIs('mahasiswa.surat_balasan') ? 'active' : '' }}">2. Balasan Mitra &amp; Ajukan Koordinator</a>
        <a href="{{ route('mahasiswa.logbook') }}" class="nav-link {{ request()->routeIs('mahasiswa.logbook') ? 'active' : '' }}">e-Logbook Bimbingan</a>
        <a href="{{ route('mahasiswa.seminar_revisi') }}" class="nav-link {{ request()->routeIs('mahasiswa.seminar_revisi') ? 'active' : '' }}">Seminar &amp; Upload Final</a>
        <a href="{{ route('mahasiswa.dokumen_akhir') }}" class="nav-link {{ request()->routeIs('mahasiswa.dokumen_akhir') ? 'active' : '' }}">e-Dossier &amp; KP-7</a>
      @elseif(auth()->user()->role === 'dosen')
        <a href="{{ route('dosen.dashboard') }}" class="nav-link {{ request()->routeIs('dosen.dashboard') ? 'active' : '' }}">Beranda Dosen</a>
        <a href="{{ route('dosen.logbook') }}" class="nav-link {{ request()->routeIs('dosen.logbook') ? 'active' : '' }}">Review e-Logbook</a>
        <a href="{{ route('dosen.pengesahan', ['fokus' => 'berkas']) }}" class="nav-link {{ request()->routeIs('dosen.pengesahan') && request('fokus') !== 'laporan' ? 'active' : '' }}">Review Berkas KP (3a–8)</a>
        <a href="{{ route('dosen.pengesahan', ['fokus' => 'laporan']) }}" class="nav-link {{ request()->routeIs('dosen.pengesahan') && request('fokus') === 'laporan' ? 'active' : '' }}">Review Laporan KP</a>
        <a href="{{ route('dosen.seminar') }}" class="nav-link {{ request()->routeIs('dosen.seminar') ? 'active' : '' }}">Seminar, KP-6b &amp; KP-5</a>
      @elseif(auth()->user()->role === 'mitra')
        <a href="{{ route('mitra.dashboard') }}" class="nav-link {{ request()->routeIs('mitra.dashboard') ? 'active' : '' }}">Beranda &amp; Surat Masuk</a>
        <a href="{{ route('mitra.logbook') }}" class="nav-link {{ request()->routeIs('mitra.logbook') ? 'active' : '' }}">Persetujuan Logbook</a>
        <a href="{{ route('mitra.berkas', ['fokus' => 'berkas']) }}" class="nav-link {{ request()->routeIs('mitra.berkas') && request('fokus') !== 'laporan' ? 'active' : '' }}">Review Berkas KP (3a–8)</a>
        <a href="{{ route('mitra.berkas', ['fokus' => 'laporan']) }}" class="nav-link {{ request()->routeIs('mitra.berkas') && request('fokus') === 'laporan' ? 'active' : '' }}">Review Laporan KP</a>
        <a href="{{ route('mitra.nilai') }}" class="nav-link {{ request()->routeIs('mitra.nilai') ? 'active' : '' }}">Penilaian Lapangan (KP-6a)</a>
      @elseif(auth()->user()->role === 'koordinator')
        <a href="{{ route('koordinator.dashboard') }}" class="nav-link {{ request()->routeIs('koordinator.dashboard') ? 'active' : '' }}">Monitoring KP Terpusat</a>
        <a href="{{ route('koordinator.pengajuan') }}" class="nav-link {{ request()->routeIs('koordinator.pengajuan', 'koordinator.surat') ? 'active' : '' }}">Pengajuan KP Masuk</a>
        <a href="{{ route('koordinator.acc') }}" class="nav-link {{ request()->routeIs('koordinator.acc') ? 'active' : '' }}">Mahasiswa Sudah Di-ACC KP</a>
        <a href="{{ route('koordinator.templates') }}" class="nav-link {{ request()->routeIs('koordinator.templates') ? 'active' : '' }}">Berkas, Template &amp; Periode</a>
      @elseif(auth()->user()->role === 'tu')
        <a href="{{ route('tu.dashboard') }}" class="nav-link {{ request()->routeIs('tu.dashboard') ? 'active' : '' }}">Dashboard TU (Surat Pengantar)</a>
      @endif

      <div class="nav-section">Verifikasi</div>
      <a href="{{ route('verifikasi.qr') }}" class="nav-link {{ request()->routeIs('verifikasi.qr') ? 'active' : '' }}">Cek QR Dokumen</a>
      @endauth

      <div class="sidebar-footer">
        @auth
        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-ghost btn-sm btn-block">Keluar Akun</button>
        </form>
        @if(app()->environment('local'))
        <form method="POST" action="{{ route('demo.reset') }}" onsubmit="return confirm('Reset semua data pengujian ke awal?')">
          @csrf
          <button type="submit" class="btn btn-outline btn-sm btn-block">Reset Data Awal</button>
        </form>
        @endif
        @endauth
      </div>
      </div>
    </aside>

    <div class="main-area">
      <header class="topbar">
        <div class="topbar-title-wrap">
          <button type="button" class="mobile-nav-btn no-print" onclick="document.getElementById('portalSidebar').classList.toggle('open')">Menu</button>
          <div>
            <h1>@yield('heading', 'Sistem Informasi Kerja Praktik')</h1>
            <p>@yield('subheading', 'Program Studi S-1 Teknik Informatika — Universitas Trunojoyo Madura')</p>
          </div>
        </div>
        <div class="flex-row">
          @yield('topbar_actions')
        </div>
      </header>

      <main class="content-body">
        @if(session('success'))
          <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
          <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if(session('info'))
          <div class="alert alert-info">{{ session('info') }}</div>
        @endif
        @if($errors->any())
          <div class="alert alert-danger">
            <strong>Mohon periksa kembali isian berikut:</strong>
            <ul style="margin:6px 0 0 18px;padding:0;">
              @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
              @endforeach
            </ul>
          </div>
        @endif

        @yield('content')
      </main>
    </div>
  </div>
</body>
</html>
