<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BookingKursus extends Model
{
    protected $table = 'booking_kursuses';

    protected $fillable = [
        'kod_kursus',
        'tajuk',
        'penganjur',
        'ringkasan',
        'sinopsis',
        'objektif',
        'syarat_tambahan',
        'lokasi',
        'tarikh_mula',
        'tarikh_tamat',
        'tarikh_buka_permohonan',
        'tarikh_tutup_permohonan',
        'jumlah_tempat',
        'yuran',
        'is_dalam_sarawak',
        'poster_path',
        'anjuran_bahagian',
        'anjuran_jabatan',
        'anjuran_kementerian',
        'created_by',
        'coordinators', 
        'modules',
        'forwarded_hod2_id',
        'catatan_hod2',
        'hod2_reviewed_at',
    ];

    protected $casts = [
        'tarikh_mula' => 'date',
        'tarikh_tamat' => 'date',
        'tarikh_buka_permohonan' => 'date',
        'tarikh_tutup_permohonan' => 'date',
        'jumlah_tempat' => 'integer',
        'yuran' => 'decimal:2',
        'is_dalam_sarawak' => 'boolean',
        'objektif' => 'array',
        'coordinators' => 'array',
        'modules' => 'array',
        'hod2_reviewed_at' => 'datetime',
    ];

    /**
     * Get the user (admin) who created this course.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(BookingUser::class, 'created_by');
    }

    /**
     * Get all user applications for this course.
     */
    public function applications(): HasMany
    {
        return $this->hasMany(BookingKursusApplication::class, 'kursus_id');
    }

    /**
     * Get the HOD2 assigned to review/approve this course.
     */
    public function forwardedHod2(): BelongsTo
    {
        return $this->belongsTo(BookingUser::class, 'forwarded_hod2_id');
    }
}