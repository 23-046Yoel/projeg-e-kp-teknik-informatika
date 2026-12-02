<div id="previewModal" style="display:none;position:fixed;inset:0;background:rgba(15,23,42,0.65);z-index:1000;align-items:center;justify-content:center;padding:20px;">
  <div style="background:#fff;border-radius:6px;max-width:880px;width:100%;max-height:90vh;display:flex;flex-direction:column;overflow:hidden;border:1px solid var(--border-strong);">
    <div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;justify-content:space-between;align-items:center;background:var(--surface-alt);">
      <strong id="previewTitle" style="font-size:14px;color:var(--navy);">Preview Berkas</strong>
      <div class="flex-row">
        <a id="previewDownloadBtn" href="#" class="btn btn-success btn-sm">Download File</a>
        <a id="previewNewTab" href="#" target="_blank" class="btn btn-outline btn-sm">Tab Baru</a>
        <button type="button" onclick="tutupPreview()" class="btn btn-primary btn-sm">Tutup</button>
      </div>
    </div>
    <div id="previewBody" style="padding:18px;overflow:auto;text-align:center;background:#f8fafc;min-height:360px;"></div>
  </div>
</div>

<script>
  function bukaPreview(title, previewUrl, downloadUrl) {
    document.getElementById('previewTitle').textContent = title;
    document.getElementById('previewNewTab').href = previewUrl;
    document.getElementById('previewDownloadBtn').href = downloadUrl || (previewUrl + (previewUrl.includes('?') ? '&' : '?') + 'mode=download');
    const body = document.getElementById('previewBody');
    const lower = title.toLowerCase();

    if (lower.includes('.pdf')) {
      body.innerHTML = '<iframe src="' + previewUrl + '" style="width:100%;height:70vh;border:none;"></iframe>';
    } else if (lower.includes('.doc')) {
      body.innerHTML =
        '<div style="padding:36px 20px;">' +
        '<p style="font-size:14px;margin-bottom:14px;">File berformat <strong>Microsoft Word (.doc / .docx)</strong> tidak dapat dirender langsung di browser.</p>' +
        '<a href="' + document.getElementById('previewDownloadBtn').href + '" class="btn btn-success">Download File untuk Dibuka di Word</a>' +
        '</div>';
    } else {
      body.innerHTML = '<img src="' + previewUrl + '" alt="Preview Lampiran" style="max-width:100%;max-height:72vh;border:1px solid #cbd5e1;" />';
    }
    document.getElementById('previewModal').style.display = 'flex';
  }
  function tutupPreview() {
    document.getElementById('previewModal').style.display = 'none';
    document.getElementById('previewBody').innerHTML = '';
  }
</script>
