<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingKursusApplication extends Model
{
    protected $fillable = [
        'kursus_id',
        'booking_user_id',
        'status', // 'pending_supervisor', 'pending_hod', 'pending_hod2', 'pending_kursusadmin', 'approved', 'rejected'
        'catatan_penyelia',
        'forwarded_hod_id',
        'catatan_hod',
        'forwarded_hod2_id',
        'catatan_hod2',
        'catatan_kursusadmin',
        'supervisor_reviewed_at',
        'hod_reviewed_at',
        'hod2_reviewed_at',
        'kursusadmin_reviewed_at',
        'keterangan_tugas',
        'is_kelulusan_penyelia',
        'is_pengakuan_benar',
        'is_bersetuju_syarat',
    ];

    protected $casts = [
        'is_kelulusan_penyelia' => 'boolean',
        'is_pengakuan_benar' => 'boolean',
        'is_bersetuju_syarat' => 'boolean',
        'supervisor_reviewed_at' => 'datetime',
        'hod_reviewed_at' => 'datetime',
        'hod2_reviewed_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(BookingUser::class, 'booking_user_id');
    }

    public function kursus(): BelongsTo
    {
        return $this->belongsTo(BookingKursus::class, 'kursus_id');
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