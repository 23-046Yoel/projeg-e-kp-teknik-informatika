<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Penilaian Kerja Praktik (KP-6a &amp; KP-6b) — {{ $kp->mahasiswa->name }}</title>
  <style>
    @page { size: A4; margin: 16mm 18mm; }
    * { box-sizing: border-box; }
    body {
      font-family: "Times New Roman", Times, serif;
      color: #000;
      background: #e5e7eb;
      margin: 0;
      padding: 20px;
      font-size: 12pt;
      line-height: 1.35;
    }
    .toolbar {
      max-width: 210mm;
      margin: 0 auto 14px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      background: #0f172a;
      color: #fff;
      padding: 10px 16px;
      border-radius: 8px;
      font-family: system-ui, -apple-system, sans-serif;
      font-size: 13px;
    }
    .toolbar button, .toolbar a {
      background: #2563eb;
      color: #fff;
      border: 0;
      padding: 8px 14px;
      border-radius: 6px;
      font-weight: 600;
      cursor: pointer;
      text-decoration: none;
      font-size: 13px;
    }
    .toolbar a.secondary { background: #334155; margin-right: 8px; }
    .page {
      width: 210mm;
      min-height: 297mm;
      margin: 0 auto 20px;
      background: #fff;
      padding: 16mm 18mm;
      box-shadow: 0 4px 16px rgba(0,0,0,0.12);
    }
    .header-box {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 18px;
    }
    .header-box td {
      border: 1.5px solid #000;
      vertical-align: middle;
      text-align: center;
      padding: 8px 10px;
    }
    .header-logo { width: 110px; }
    .header-title {
      font-weight: bold;
      font-size: 13pt;
      line-height: 1.35;
    }
    .header-code {
      width: 115px;
      font-weight: bold;
      font-size: 12pt;
    }
    .header-code span {
      display: block;
      font-size: 18pt;
      margin-top: 2px;
    }
    .meta-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 14px;
      font-size: 12pt;
    }
    .meta-table td { padding: 3px 4px; vertical-align: top; }
    .meta-label { width: 155px; }
    .meta-sep { width: 16px; text-align: center; }
    .section-note { margin: 12px 0 10px; font-size: 11.5pt; }
    .score-table {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 16px;
      font-size: 11.5pt;
    }
    .score-table th, .score-table td {
      border: 1.5px solid #000;
      padding: 6px 8px;
    }
    .score-table th {
      text-align: center;
      font-weight: bold;
    }
    .center { text-align: center; }
    .bold { font-weight: bold; }
    .ttd-wrap {
      margin-top: 28px;
      display: flex;
      justify-content: flex-end;
    }
    .ttd-box {
      width: 260px;
      text-align: left;
      font-size: 11.5pt;
    }
    .ttd-space {
      height: 62px;
      display: flex;
      align-items: center;
      font-size: 10pt;
      color: #334155;
    }
    .footnote {
      margin-top: 20px;
      font-size: 9.5pt;
      color: #333;
      border-top: 1px dashed #999;
      padding-top: 8px;
    }
    @media print {
      body { background: #fff; padding: 0; }
      .toolbar { display: none !important; }
      .page { box-shadow: none; margin: 0; page-break-after: always; }
      .page:last-child { page-break-after: auto; }
    }
  </style>
</head>
<body>
@php
  $konversi = fn ($n) => $n === null ? '-' : \App\Services\KpWorkflowService::konversiHuruf((float) $n);
  $rLap = $kp->nilai_lapangan_rincian ?? [];
  $rDos = $kp->nilai_seminar_rincian ?? [];

  $kriteria = [
    ['key' => 'tugas', 'label' => 'Kemampuan menyelesaikan tugas', 'bobot' => '35%', 'w' => 0.35],
    ['key' => 'sikap', 'label' => 'Tingkah laku / sikap', 'bobot' => '25%', 'w' => 0.25],
    ['key' => 'disiplin', 'label' => 'Kedisiplinan', 'bobot' => '20%', 'w' => 0.20],
    ['key' => 'laporan', 'label' => 'Laporan', 'bobot' => '20%', 'w' => 0.20],
  ];
@endphp

  <div class="toolbar">
    <div><strong>Berkas Penilaian KP-6a &amp; KP-6b</strong> — {{ $kp->mahasiswa->name }} ({{ $kp->mahasiswa->nim_nip }})</div>
    <div>
      <a href="{{ url()->previous() }}" class="secondary">Kembali</a>
      <button onclick="window.print()">Download / Cetak PDF</button>
    </div>
  </div>

  {{-- HALAMAN 1: BERKAS KP-6a (PEMBIMBING LAPANGAN) --}}
  <div class="page">
    <table class="header-box">
      <tr>
        <td class="header-logo">
          <div style="width:68px;height:68px;margin:0 auto;border:2px solid #b45309;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:9pt;background:#fef08a;">
            UTM<br>TI
          </div>
        </td>
        <td class="header-title">
          PRODI TEKNIK INFORMATIKA<br>
          PENILAIAN KERJA PRAKTIK (KP)
        </td>
        <td class="header-code">
          BERKAS
          <span>KP-6a</span>
        </td>
      </tr>
    </table>

    <table class="meta-table">
      <tr>
        <td class="meta-label">Nama Mahasiswa</td>
        <td class="meta-sep">:</td>
        <td>{{ $kp->mahasiswa->name }}</td>
      </tr>
      <tr>
        <td class="meta-label">NIM</td>
        <td class="meta-sep">:</td>
        <td>{{ $kp->mahasiswa->nim_nip }}</td>
      </tr>
      <tr>
        <td class="meta-label">Perusahaan / Mitra</td>
        <td class="meta-sep">:</td>
        <td>{{ $kp->nama_perusahaan }}</td>
      </tr>
    </table>

    <div class="section-note">Penilaian Lapangan &amp; Bimbingan : (Diisi oleh Pembimbing Lapangan)</div>

    <table class="score-table">
      <thead>
        <tr>
          <th>Kriteria Penilaian</th>
          <th style="width:85px;">Bobot</th>
          <th style="width:120px;">Nilai (0 – 100)</th>
          <th style="width:130px;">Nilai Huruf **)</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td colspan="4" class="bold">Dari Perusahaan:</td>
        </tr>
        @foreach($kriteria as $row)
          @php $val = $rLap[$row['key']] ?? null; @endphp
          <tr>
            <td>{{ $row['label'] }}</td>
            <td class="center">{{ $row['bobot'] }}</td>
            <td class="center">{{ $val !== null ? $val : '-' }}</td>
            <td class="center">{{ $konversi($val) }}</td>
          </tr>
        @endforeach
        <tr>
          <td colspan="2" class="center bold">TOTAL</td>
          <td class="center bold">{{ $kp->nilai_lapangan !== null ? number_format((float) $kp->nilai_lapangan, 2) : '-' }}</td>
          <td class="center bold">{{ $konversi($kp->nilai_lapangan) }}</td>
        </tr>
        <tr>
          <td colspan="2" class="center bold">NILAI HURUF ***)</td>
          <td colspan="2" class="center bold">{{ $konversi($kp->nilai_lapangan) }}</td>
        </tr>
      </tbody>
    </table>

    <div class="ttd-wrap">
      <div class="ttd-box">
        Bangkalan, {{ $kp->nilai_lapangan_at?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y') }}<br>
        Pembimbing Lapangan,
        <div class="ttd-space">
          @if($kp->nilai_lapangan !== null)
            [Tervalidasi Digital di Portal e-KP]
          @endif
        </div>
        <strong><u>{{ $kp->mitra?->name ?? 'Pembimbing Lapangan' }}</u></strong>
      </div>
    </div>

    <div class="footnote">
      **) Nilai Huruf per kriteria mengacu pada konversi standar Prodi Teknik Informatika UTM.<br>
      ***) Nilai Huruf Total dihitung dari akumulasi bobot (35% + 25% + 20% + 20%).
    </div>
  </div>

  {{-- HALAMAN 2: BERKAS KP-6b (DOSEN PEMBIMBING) --}}
  <div class="page">
    <table class="header-box">
      <tr>
        <td class="header-logo">
          <div style="width:68px;height:68px;margin:0 auto;border:2px solid #b45309;border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:bold;font-size:9pt;background:#fef08a;">
            UTM<br>TI
          </div>
        </td>
        <td class="header-title">
          PRODI TEKNIK INFORMATIKA<br>
          PENILAIAN KERJA PRAKTIK (KP)
        </td>
        <td class="header-code">
          BERKAS
          <span>KP-6b</span>
        </td>
      </tr>
    </table>

    <table class="meta-table">
      <tr>
        <td class="meta-label">Nama Mahasiswa</td>
        <td class="meta-sep">:</td>
        <td>{{ $kp->mahasiswa->name }}</td>
      </tr>
      <tr>
        <td class="meta-label">NIM</td>
        <td class="meta-sep">:</td>
        <td>{{ $kp->mahasiswa->nim_nip }}</td>
      </tr>
      <tr>
        <td class="meta-label">Judul Kerja Praktik</td>
        <td class="meta-sep">:</td>
        <td>{{ $kp->judul_kp }}</td>
      </tr>
    </table>

    <div class="section-note">Penilaian Bimbingan &amp; Ujian Seminar KP : (Diisi oleh Dosen Pembimbing)</div>

    <table class="score-table">
      <thead>
        <tr>
          <th>Kriteria Penilaian</th>
          <th style="width:85px;">Bobot</th>
          <th style="width:120px;">Nilai (0 – 100)</th>
          <th style="width:130px;">Nilai Huruf **)</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td colspan="4" class="bold">Dari Dosen Pembimbing:</td>
        </tr>
        @foreach($kriteria as $row)
          @php $val = $rDos[$row['key']] ?? null; @endphp
          <tr>
            <td>{{ $row['label'] }}</td>
            <td class="center">{{ $row['bobot'] }}</td>
            <td class="center">{{ $val !== null ? $val : '-' }}</td>
            <td class="center">{{ $konversi($val) }}</td>
          </tr>
        @endforeach
        <tr>
          <td colspan="2" class="center bold">TOTAL</td>
          <td class="center bold">{{ $kp->nilai_seminar !== null ? number_format((float) $kp->nilai_seminar, 2) : '-' }}</td>
          <td class="center bold">{{ $konversi($kp->nilai_seminar) }}</td>
        </tr>
        <tr>
          <td colspan="2" class="center bold">NILAI HURUF ***)</td>
          <td colspan="2" class="center bold">{{ $konversi($kp->nilai_seminar) }}</td>
        </tr>
      </tbody>
    </table>

    @if($kp->nilai_akhir_angka !== null)
      <table class="score-table" style="margin-top:10px;">
        <tr>
          <td class="bold">Nilai Akhir Gabungan (40% Lapangan + 60% Dosen Pembimbing)</td>
          <td class="center bold" style="width:120px;">{{ number_format((float) $kp->nilai_akhir_angka, 2) }}</td>
          <td class="center bold" style="width:130px;">{{ $kp->nilai_akhir_huruf }}</td>
        </tr>
      </table>
    @endif

    <div class="ttd-wrap">
      <div class="ttd-box">
        Bangkalan, {{ $kp->nilai_seminar_at?->translatedFormat('d F Y') ?? now()->translatedFormat('d F Y') }}<br>
        Dosen Pembimbing,
        <div class="ttd-space">
          @if($kp->berita_acara_qr)
            [e-Sign QR: {{ $kp->berita_acara_qr }}]
          @endif
        </div>
        <strong><u>{{ $kp->dosen?->name ?? 'Dosen Pembimbing' }}</u></strong><br>
        NIP. {{ $kp->dosen?->nim_nip ?? '-' }}
      </div>
    </div>

    <div class="footnote">
      **) Nilai Huruf per kriteria mengacu pada konversi standar Prodi Teknik Informatika UTM.<br>
      ***) Nilai Huruf Total dihitung dari akumulasi bobot (35% + 25% + 20% + 20%).
    </div>
  </div>
</body>
</html>
