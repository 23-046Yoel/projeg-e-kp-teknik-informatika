@php
  $templates = \App\Models\KpTemplate::orderBy('id')->get();
@endphp

<div class="card">
  <div class="card-header">
    <div>
      <h3>Berkas Formulir KP &amp; Template Resmi Laporan</h3>
      <p>Dikelola oleh Koordinator KP &bull; Tautan unduhan resmi Program Studi S-1 Teknik Informatika UTM.</p>
    </div>
    @if($kp && $kp->canDownloadTemplates())
      <span class="badge badge-success">Sudah Terbuka</span>
    @else
      <span class="badge badge-muted">Terkunci Sebelum Disetujui</span>
    @endif
  </div>

  @if($kp && $kp->canDownloadTemplates())
    <div class="alert alert-success" style="margin-bottom:12px;">
      Pengajuan KP Anda telah disetujui dan Surat Pengantar telah diterbitkan. Silakan unduh berkas KP dan template laporan resmi di bawah ini:
    </div>
    <table>
      @foreach($templates as $idx => $tpl)
        <tr>
          <td>
            <strong>{{ $idx + 1 }}. {{ $tpl->judul }}</strong><br>
            <small style="color:var(--text-soft);">
              File: <code>{{ $tpl->file_name }}</code> &bull; Diperbarui: {{ $tpl->updated_at?->format('d M Y H:i') }}
            </small>
          </td>
          <td style="text-align:right;width:185px;vertical-align:middle;">
            <a href="{{ route('mahasiswa.template.download', $tpl->slug) }}" class="btn btn-{{ $idx === 0 ? 'primary' : 'success' }} btn-sm">Unduh Berkas</a>
          </td>
        </tr>
      @endforeach
    </table>
  @else
    <div class="alert alert-info" style="margin-bottom:0;">
      Link unduh <strong>Berkas KP (KP-3a s.d. KP-8)</strong> dan <strong>Template Resmi Laporan KP</strong> akan otomatis muncul dan dapat diunduh di sini setelah pengajuan Anda disetujui dan Surat Pengantar diterbitkan oleh Koordinator KP.
    </div>
  @endif
</div>
