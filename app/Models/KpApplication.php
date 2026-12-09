<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KpApplication extends Model
{
    use HasFactory;

    public const STATUS_META = [
        'ditolak_sks' => ['label' => 'Pengajuan Ditolak (Perlu Perbaikan)', 'badge' => 'danger', 'stage' => 1],
        'menunggu_surat' => ['label' => 'Menunggu Verifikasi & ACC Koordinator', 'badge' => 'warning', 'stage' => 2],
        'pelaksanaan' => ['label' => 'Di-ACC (Pelaksanaan & e-Logbook)', 'badge' => 'info', 'stage' => 3],
        'seminar_terjadwal' => ['label' => 'Seminar KP Terjadwal', 'badge' => 'purple', 'stage' => 4],
        'menunggu_revisi' => ['label' => 'Menunggu Upload Revisi Final', 'badge' => 'warning', 'stage' => 4],
        'menunggu_pengesahan' => ['label' => 'Menunggu e-Sign Pengesahan', 'badge' => 'info', 'stage' => 5],
        'selesai' => ['label' => 'Selesai (e-Dossier & SIAKAD)', 'badge' => 'success', 'stage' => 5],
    ];

    protected $fillable = [
        'mahasiswa_id',
        'dosen_id',
        'mitra_id',
        'koordinator_id',
        'nama_instansi',
        'alamat_instansi',
        'email_instansi',
        'nama_pembimbing_mitra',
        'judul_kp',
        'tanggal_mulai',
        'tanggal_selesai',
        'surat_konfirmasi_path',
        'surat_konfirmasi_nama',
        'berkas_kp_path',
        'berkas_kp_nama',
        'berkas_kp_uploaded_at',
        'catatan_berkas_mitra',
        'berkas_approved_mitra_at',
        'catatan_berkas_koordinator',
        'berkas_approved_koordinator_at',
        'bukti_sks_path',
        'bukti_sks_nama',
        'status',
        'sks_tervalidasi',
        'catatan_validasi',
        'surat_pengantar_nomor',
        'surat_pengantar_qr',
        'surat_pengantar_signed_at',
        'batas_surat_at',
        'surat_balasan_status',
        'surat_balasan_catatan',
        'email_mitra_dispatched_at',
        'mitra_invite_token',
        'mitra_invite_code',
        'mitra_activated_at',
        'nilai_lapangan',
        'nilai_lapangan_rincian',
        'nilai_lapangan_at',
        'jadwal_seminar_at',
        'ruang_seminar',
        'seminar_usulan_at',
        'seminar_usulan_ruang',
        'seminar_catatan_pengajuan',
        'seminar_acc_dosen',
        'seminar_acc_dosen_at',
        'seminar_acc_mitra',
        'seminar_acc_mitra_at',
        'seminar_mitra_usulan_at',
        'seminar_mitra_usulan_ruang',
        'seminar_mitra_dok_path',
        'seminar_mitra_dok_nama',
        'seminar_dosen_dok_path',
        'seminar_dosen_dok_nama',
        'dosen_penguji',
        'nilai_seminar',
        'nilai_seminar_rincian',
        'nilai_seminar_at',
        'catatan_revisi',
        'berita_acara_nomor',
        'berita_acara_qr',
        'berita_acara_signed_at',
        'laporan_final_path',
        'laporan_final_nama',
        'laporan_uploaded_at',
        'pengesahan_qr',
        'pengesahan_signed_at',
        'edossier_kode',
        'edossier_qr',
        'edossier_packaged_at',
        'nilai_akhir_angka',
        'nilai_akhir_huruf',
        'siakad_pushed_at',
        'kuitansi_nomor',
        'kuitansi_qr',
    ];

    protected $casts = [
        'tanggal_mulai' => 'date',
        'tanggal_selesai' => 'date',
        'surat_pengantar_signed_at' => 'datetime',
        'batas_surat_at' => 'datetime',
        'email_mitra_dispatched_at' => 'datetime',
        'mitra_activated_at' => 'datetime',
        'nilai_lapangan' => 'float',
        'nilai_lapangan_rincian' => 'array',
        'nilai_lapangan_at' => 'datetime',
        'jadwal_seminar_at' => 'datetime',
        'seminar_usulan_at' => 'datetime',
        'seminar_acc_dosen' => 'boolean',
        'seminar_acc_dosen_at' => 'datetime',
        'seminar_acc_mitra' => 'boolean',
        'seminar_acc_mitra_at' => 'datetime',
        'seminar_mitra_usulan_at' => 'datetime',
        'nilai_seminar' => 'float',
        'nilai_seminar_rincian' => 'array',
        'nilai_seminar_at' => 'datetime',
        'berita_acara_signed_at' => 'datetime',
        'laporan_uploaded_at' => 'datetime',
        'berkas_kp_uploaded_at' => 'datetime',
        'berkas_approved_mitra_at' => 'datetime',
        'berkas_approved_koordinator_at' => 'datetime',
        'pengesahan_signed_at' => 'datetime',
        'edossier_packaged_at' => 'datetime',
        'nilai_akhir_angka' => 'float',
        'siakad_pushed_at' => 'datetime',
    ];

    public function mahasiswa(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mahasiswa_id');
    }

    public function dosen(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dosen_id');
    }

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    public function koordinator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'koordinator_id');
    }

    public function logbooks(): HasMany
    {
        return $this->hasMany(Logbook::class)->orderBy('minggu_ke')->orderBy('id');
    }

    public function automationLogs(): HasMany
    {
        return $this->hasMany(AutomationLog::class)->latest('id');
    }

    public function statusMeta(): array
    {
        return self::STATUS_META[$this->status] ?? ['label' => $this->status, 'badge' => 'muted', 'stage' => 1];
    }

    public function approvedLogbookCount(): int
    {
        return $this->logbooks
            ->filter(fn (Logbook $lb) => $lb->approved_dosen_at !== null && $lb->approved_mitra_at !== null)
            ->count();
    }

    public function isReadyForSeminar(): bool
    {
        return $this->approvedLogbookCount() >= 2 && $this->nilai_lapangan !== null;
    }

    public function canDownloadTemplates(): bool
    {
        return in_array($this->status, [
            'pelaksanaan',
            'seminar_terjadwal',
            'menunggu_revisi',
            'menunggu_pengesahan',
            'selesai',
        ], true);
    }
}
