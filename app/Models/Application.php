<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Application extends Model
{
    public const TYPES = [
        'fans' => 'Aplikasi Buatan Fans',
        'official' => 'Aplikasi Resmi JKT48',
    ];

    public const CATEGORIES = [
        'Android App',
        'Web App',
        'Portal',
        'Game',
        'Bot Telegram',
        'Bot Discord',
        'Lainnya',
    ];

    public const STATUSES = [
        'active' => 'Aktif',
        'maintenance' => 'Pemeliharaan',
        'archived' => 'Diarsipkan',
        'discontinued' => 'Dihentikan',
    ];

    protected $fillable = [
        'type',
        'category',
        'name',
        'developer',
        'url',
        'status',
        'last_updated',
        'notes',
        'position',
    ];

    protected $casts = [
        'position' => 'integer',
        'last_updated' => 'date',
    ];

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUSES[$this->status] ?? $this->status;
    }
}
