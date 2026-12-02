<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Verifikasi QR Dokumen — Portal e-KP UTM</title>
  <link rel="stylesheet" href="{{ asset('css/portal.css') }}?v={{ @filemtime(public_path('css/portal.css')) }}" />
</head>
<body class="login-page" style="justify-content:flex-start;padding-top:36px;">
  <div class="doc-paper" style="width:100%;max-width:960px;font-family:'Segoe UI',sans-serif;">
    <div class="doc-kop" style="font-family:'Times New Roman',serif;">
      <img src="{{ asset('images/logo-utm.png') }}" alt="Logo Universitas Trunojoyo Madura" />
      <div class="doc-kop-text">
        <h2>UNIVERSITAS TRUNOJOYO MADURA &mdash; FAKULTAS TEKNIK</h2>
        <h2>VERIFIKASI KEASLIAN DOKUMEN DIGITAL QR CODE</h2>
        <p>Program Studi S-1 Teknik Informatika &bull; Sistem Informasi Kerja Praktik</p>
      </div>
    </div>

    @include('documents.partials.verify_qr_content')
  </div>
</body>
</html>
