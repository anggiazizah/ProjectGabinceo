<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Preorder extends Model
{
    protected $table    = 'preorder';
    protected $fillable = [
        'kode', 'user_id', 'tanggal_pesan', 'alamat_antar', 'tanggal_antar', 'jam_antar',
        'catatan', 'status', 'metode_bayar', 'bukti_bayar', 'status_bayar', 'total',
        'catatan_admin', 'diproses_oleh', 'diproses_pada',
    ];

    public const STATUS = [
        'diajukan'  => ['Diajukan', 'warning text-dark'],
        'disetujui' => ['Disetujui', 'primary'],
        'ditolak'   => ['Ditolak', 'danger'],
        'diantar'   => ['Diantar', 'success'],
    ];

    public const STATUS_BAYAR = [
        'belum_bayar'         => ['Belum bayar', 'secondary'],
        'menunggu_verifikasi' => ['Menunggu verifikasi', 'warning text-dark'],
        'lunas'               => ['Lunas', 'success'],
        'ditolak'             => ['Bukti ditolak', 'danger'],
    ];

    public const METODE = [
        'transfer' => 'Transfer bank',
        'qris'     => 'QRIS',
        'cod'      => 'Bayar di tempat (COD)',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pesan' => 'date',
            'tanggal_antar' => 'date',
            'diproses_pada' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function diprosesOleh()
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function details()
    {
        return $this->hasMany(PreorderDetail::class);
    }

    public function getLabelStatusAttribute(): string
    {
        return self::STATUS[$this->status][0] ?? $this->status;
    }

    public function getBadgeStatusAttribute(): string
    {
        return self::STATUS[$this->status][1] ?? 'secondary';
    }

    public function getLabelBayarAttribute(): string
    {
        return self::STATUS_BAYAR[$this->status_bayar][0] ?? $this->status_bayar;
    }

    public function getBadgeBayarAttribute(): string
    {
        return self::STATUS_BAYAR[$this->status_bayar][1] ?? 'secondary';
    }

    public function getLabelMetodeAttribute(): string
    {
        return self::METODE[$this->metode_bayar] ?? $this->metode_bayar;
    }

    public function getJamAttribute(): string
    {
        return substr((string) $this->jam_antar, 0, 5);
    }

    /** Pembeli boleh upload bukti bila bukan COD, belum lunas, dan pesanan tidak ditolak. */
    public function bolehUploadBukti(): bool
    {
        return $this->metode_bayar !== 'cod'
            && $this->status !== 'ditolak'
            && in_array($this->status_bayar, ['belum_bayar', 'ditolak'], true);
    }
}
