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

    protected $fillable = [
        'type',
        'category',
        'name',
        'developer',
        'url',
        'notes',
        'position',
    ];

    protected $casts = [
        'position' => 'integer',
    ];

    public function getTypeLabelAttribute(): string
    {
        return self::TYPES[$this->type] ?? $this->type;
    }
}
