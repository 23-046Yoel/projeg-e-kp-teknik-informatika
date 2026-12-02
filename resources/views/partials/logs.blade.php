<div class="card">
  <div class="card-header">
    <div>
      <h3>Riwayat Aktivitas &amp; Integrasi Sistem</h3>
      <p>Catatan sinkronisasi SIAKAD, pengiriman email, dan pengesahan dokumen.</p>
    </div>
  </div>
  <div class="log-feed">
    @forelse($logs as $log)
      <div class="log-item {{ $log->status }}">
        <div class="time">{{ $log->kode_task }} &bull; {{ $log->created_at?->format('d M Y H:i') }}</div>
        <div class="msg">{{ $log->judul }}</div>
        <div class="detail">{{ $log->detail }}</div>
      </div>
    @empty
      <div style="color:var(--text-soft);font-size:13px;">Belum ada catatan aktivitas sistem.</div>
    @endforelse
  </div>
</div>
