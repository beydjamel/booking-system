<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    protected $fillable = [
        'service_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'notes',
        'booking_date',
        'start_time',
        'end_time',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
        ];
    }

    protected static function booted(): void
    {
        // المفتاح الفريد يمنع حجزين نشطين في الموعد نفسه.
        // عند الإلغاء يصبح NULL فيتحرر الموعد.
        static::saving(function (Booking $booking) {
            $booking->slot_key = $booking->status === 'cancelled'
                ? null
                : $booking->booking_date->format('Y-m-d') . '|' . substr($booking->start_time, 0, 5);
        });
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopeOnDate(Builder $query, string $date): Builder
    {
        return $query->whereDate('booking_date', $date)->orderBy('start_time');
    }

    public function scopeNotCancelled(Builder $query): Builder
    {
        return $query->where('status', '!=', 'cancelled');
    }
}