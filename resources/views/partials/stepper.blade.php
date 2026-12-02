@php
  $stage = $kp ? ($kp->statusMeta()['stage'] ?? 1) : 1;
  $isRejected = $kp && $kp->status === 'ditolak_sks';
  $isDone = $kp && $kp->status === 'selesai';
  $steps = [
    1 => ['title' => '1. Pengajuan', 'desc' => 'Formulir KP & Bukti SKS'],
    2 => ['title' => '2. ACC & Surat', 'desc' => 'e-Sign & Undangan Mitra'],
    3 => ['title' => '3. Pelaksanaan', 'desc' => 'e-Logbook & Nilai KP-6a'],
    4 => ['title' => '4. Seminar & Revisi', 'desc' => 'KP-6b, KP-5 & Laporan'],
    5 => ['title' => '5. Selesai', 'desc' => 'e-Dossier, SIAKAD & KP-7'],
  ];
@endphp

<div class="card">
  <div class="card-header">
    <div>
      <h3>Tahapan Pelaksanaan Kerja Praktik</h3>
      <p>Status kelengkapan administrasi dan akademik Anda saat ini.</p>
    </div>
    @if($kp)
      @php $meta = $kp->statusMeta(); @endphp
      <span class="badge badge-{{ $meta['badge'] }}">{{ $meta['label'] }}</span>
    @else
      <span class="badge badge-muted">Belum Mengajukan</span>
    @endif
  </div>

  <div class="stepper">
    @foreach($steps as $num => $info)
      @php
        $cls = '';
        if ($isRejected && $num === 1) {
            $cls = 'error';
        } elseif ($isDone || $num < $stage) {
            $cls = 'done';
        } elseif ($num === $stage) {
            $cls = 'current';
        }
      @endphp
      <div class="step-item {{ $cls }}">
        <div class="step-num">{{ $cls === 'done' ? '✓' : $num }}</div>
        <div class="step-title">{{ $info['title'] }}</div>
        <div class="step-desc">{{ $info['desc'] }}</div>
      </div>
    @endforeach
  </div>
</div>
