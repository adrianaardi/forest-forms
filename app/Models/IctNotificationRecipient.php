<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * A person who gets an email when an ICT complaint in one of their categories is submitted.
 */
class IctNotificationRecipient extends Model
{
    /** The kategori_masalah values on the complaint form, with the label shown to people. */
    public const KATEGORI = [
        'CPU'      => 'CPU',
        'Monitor'  => 'Monitor',
        'Printer'  => 'Printer',
        'Scanner'  => 'Scanner',
        'Perisian' => 'Perisian',
        'Internet' => 'Internet',
        'ERMS'     => 'ERMS',
        'lain'     => 'Lain-lain',
    ];

    protected $table = 'ict_notification_recipients';

    protected $fillable = ['nama', 'emel', 'kategori', 'is_active'];

    protected $casts = [
        'kategori'  => 'array',
        'is_active' => 'boolean',
    ];

    /** Active recipients who watch this category. */
    public function scopeForCategory(Builder $query, ?string $kategori): Builder
    {
        if ($kategori === null || $kategori === '') {
            return $query->whereRaw('1 = 0');
        }

        return $query->where('is_active', true)->whereJsonContains('kategori', $kategori);
    }

    /** Category labels for display, e.g. ['CPU', 'Lain-lain']. */
    public function kategoriLabels(): array
    {
        return array_map(
            fn ($k) => self::KATEGORI[$k] ?? $k,
            (array) $this->kategori
        );
    }
}
