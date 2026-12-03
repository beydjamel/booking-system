<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Availability extends Model
{
    protected $table = 'availability';

    protected $fillable = [
        'weekday',
        'is_open',
        'opens_at',
        'closes_at',
    ];

    protected function casts(): array
    {
        return [
            'is_open' => 'boolean',
            'weekday' => 'integer',
        ];
    }

    // 0 = الأحد ... 6 = السبت
    public static function forDate(\DateTimeInterface $date): ?self
    {
        return static::where('weekday', (int) $date->format('w'))->first();
    }
}