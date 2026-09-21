<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingKursusPeribadi extends Model
{
    protected $fillable = [
        'booking_user_id',
        'tajuk',
        'penganjur',
        'lokasi',
        'tarikh_mula',
        'tarikh_tamat',
        'is_dalam_sarawak',
        'keterangan_tugas',
        'pegawai_turut_serta',
        'katalog_path',
        'surat_jemputan_path',
        'sebut_harga_path',
        'status',
        'catatan_penyelia',
        'forwarded_hod_id',
        'catatan_hod',
        'forwarded_hod2_id',
        'catatan_hod2',
        'yuran',
        'catatan_kursusadmin',
        'supervisor_reviewed_at',
        'hod_reviewed_at',
        'hod2_reviewed_at',
        'kursusadmin_reviewed_at',
        'is_kelulusan_penyelia',
        'is_pengakuan_benar',
        'is_bersetuju_syarat',
    ];

    protected $casts = [
        'pegawai_turut_serta' => 'array',
        'is_kelulusan_penyelia' => 'boolean',
        'is_pengakuan_benar' => 'boolean',
        'is_bersetuju_syarat' => 'boolean',
        'supervisor_reviewed_at' => 'datetime',
        'yuran' => 'decimal:2',
        'is_dalam_sarawak' => 'boolean',
        'hod_reviewed_at' => 'datetime',
        'hod2_reviewed_at' => 'datetime',
        'kursusadmin_reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(BookingUser::class, 'booking_user_id');
    }

    public function forwardedHod(): BelongsTo
    {
        return $this->belongsTo(BookingUser::class, 'forwarded_hod_id');
    }

    public function forwardedHod2(): BelongsTo
    {
        return $this->belongsTo(BookingUser::class, 'forwarded_hod2_id');
    }
}