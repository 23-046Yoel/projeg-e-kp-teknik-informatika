<div class="table-wrap" style="margin-top:10px;">
  <table>
    <thead>
      <tr>
        <th>Jenis Berkas / Dokumen</th>
        <th>Nama File / Status</th>
        <th style="width:210px;">Aksi (Preview &amp; Download)</th>
      </tr>
    </thead>
    <tbody>
      @if(empty($fokus))
      <tr>
        <td><strong>1. Bukti Syarat SKS</strong></td>
        <td>{{ $app->bukti_sks_nama ?? 'Belum diunggah' }}</td>
        <td>
          @if($app->bukti_sks_path)
            <div class="flex-row" style="gap:6px;">
              <button type="button" class="btn btn-outline btn-sm"
                onclick="bukaPreview('Bukti SKS — {{ e($app->mahasiswa->name) }} ({{ e($app->bukti_sks_nama) }})', '{{ route('dokumen.lampiran', [$app, 'bukti-sks']) }}', '{{ route('dokumen.lampiran', [$app, 'bukti-sks', 'mode' => 'download']) }}')">
                Preview
              </button>
              <a href="{{ route('dokumen.lampiran', [$app, 'bukti-sks', 'mode' => 'download']) }}" class="btn btn-outline btn-sm">Download</a>
            </div>
          @else
            <span class="badge badge-muted">Tidak ada file</span>
          @endif
        </td>
      </tr>
      <tr>
        <td><strong>2. Surat Konfirmasi Mitra</strong></td>
        <td>{{ $app->surat_konfirmasi_nama ?? 'Belum diunggah' }}</td>
        <td>
          @if($app->surat_konfirmasi_path)
            <div class="flex-row" style="gap:6px;">
              <button type="button" class="btn btn-outline btn-sm"
                onclick="bukaPreview('Surat Mitra — {{ e($app->mahasiswa->name) }} ({{ e($app->surat_konfirmasi_nama) }})', '{{ route('dokumen.lampiran', [$app, 'surat-mitra']) }}', '{{ route('dokumen.lampiran', [$app, 'surat-mitra', 'mode' => 'download']) }}')">
                Preview
              </button>
              <a href="{{ route('dokumen.lampiran', [$app, 'surat-mitra', 'mode' => 'download']) }}" class="btn btn-outline btn-sm">Download</a>
            </div>
          @else
            <span class="badge badge-muted">Tidak ada file</span>
          @endif
        </td>
      </tr>
      <tr>
        <td><strong>3. Lampiran e-Logbook</strong></td>
        <td>
          @php $lbFiles = $app->logbooks->whereNotNull('lampiran_path'); @endphp
          @if($lbFiles->isNotEmpty())
            {{ $lbFiles->count() }} file lampiran logbook terunggah
          @else
            Belum ada file lampiran di e-Logbook
          @endif
        </td>
        <td>
          @if($lbFiles->isNotEmpty())
            <div class="action-stack">
              @foreach($lbFiles as $lbf)
                <div class="flex-row" style="gap:4px;">
                  <button type="button" class="btn btn-outline btn-sm"
                    onclick="bukaPreview('Logbook M-{{ $lbf->minggu_ke }} ({{ e($lbf->lampiran_nama) }})', '{{ route('dokumen.logbook_file', $lbf) }}', '{{ route('dokumen.logbook_file', [$lbf, 'mode' => 'download']) }}')">
                    Preview M-{{ $lbf->minggu_ke }}
                  </button>
                  <a href="{{ route('dokumen.logbook_file', [$lbf, 'mode' => 'download']) }}" class="btn btn-outline btn-sm">Download</a>
                </div>
              @endforeach
            </div>
          @else
            <span class="badge badge-muted">Tidak ada file</span>
          @endif
        </td>
      </tr>
      @endif
      @if(empty($fokus) || $fokus === 'berkas')
      <tr>
        <td><strong>4. Berkas KP (KP-3a s.d. KP-8)</strong></td>
        <td>
          @if($app->berkas_kp_nama)
            <strong>{{ $app->berkas_kp_nama }}</strong><br>
            <small style="color:var(--text-soft);">Diunggah: {{ $app->berkas_kp_uploaded_at?->format('d M Y H:i') }}</small>
          @else
            Belum diunggah mahasiswa
          @endif
        </td>
        <td>
          @if($app->berkas_kp_path)
            <div class="flex-row" style="gap:6px;">
              <button type="button" class="btn btn-outline btn-sm"
                onclick="bukaPreview('Berkas KP — {{ e($app->mahasiswa->name) }} ({{ e($app->berkas_kp_nama) }})', '{{ route('dokumen.lampiran', [$app, 'berkas-kp']) }}', '{{ route('dokumen.lampiran', [$app, 'berkas-kp', 'mode' => 'download']) }}')">
                Preview
              </button>
              <a href="{{ route('dokumen.lampiran', [$app, 'berkas-kp', 'mode' => 'download']) }}" class="btn btn-outline btn-sm">Download</a>
            </div>
          @else
            <span class="badge badge-warning">Menunggu upload</span>
          @endif
        </td>
      </tr>
      @endif
      @if(empty($fokus) || $fokus === 'laporan')
      <tr>
        <td><strong>5. Laporan KP</strong></td>
        <td>
          @if($app->laporan_final_nama)
            <strong>{{ $app->laporan_final_nama }}</strong><br>
            <small style="color:var(--text-soft);">Diunggah: {{ $app->laporan_uploaded_at?->format('d M Y H:i') }}</small>
          @else
            Belum diunggah mahasiswa
          @endif
        </td>
        <td>
          @if($app->laporan_final_path)
            <div class="flex-row" style="gap:6px;">
              <button type="button" class="btn btn-outline btn-sm"
                onclick="bukaPreview('Laporan KP — {{ e($app->mahasiswa->name) }} ({{ e($app->laporan_final_nama) }})', '{{ route('dokumen.lampiran', [$app, 'laporan-final']) }}', '{{ route('dokumen.lampiran', [$app, 'laporan-final', 'mode' => 'download']) }}')">
                Preview
              </button>
              <a href="{{ route('dokumen.lampiran', [$app, 'laporan-final', 'mode' => 'download']) }}" class="btn btn-outline btn-sm">Download</a>
            </div>
          @else
            <span class="badge badge-warning">Menunggu upload</span>
          @endif
        </td>
      </tr>
      @endif
    </tbody>
  </table>
</div>
