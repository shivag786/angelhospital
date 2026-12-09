<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Appointment extends Model
{
    public const STATUSES = ['pending', 'confirmed', 'completed', 'cancelled'];

    public const TIME_SLOTS = [
        '10:00 AM - 11:00 AM', '11:00 AM - 12:00 PM', '12:00 PM - 01:00 PM',
        '01:00 PM - 02:00 PM', '04:00 PM - 05:00 PM', '05:00 PM - 06:00 PM',
        '06:00 PM - 07:00 PM',
    ];

    protected $fillable = [
        'reference', 'name', 'phone', 'email', 'age', 'gender', 'speciality_id',
        'preferred_date', 'preferred_time', 'message', 'status', 'admin_note',
    ];

    protected function casts(): array
    {
        return ['preferred_date' => 'date'];
    }

    protected static function booted(): void
    {
        static::creating(function (Appointment $appointment) {
            if (empty($appointment->reference)) {
                do {
                    $ref = 'AMH-' . now()->format('ymd') . '-' . strtoupper(Str::random(4));
                } while (static::where('reference', $ref)->exists());
                $appointment->reference = $ref;
            }
        });
    }

    public function speciality(): BelongsTo
    {
        return $this->belongsTo(Speciality::class);
    }

    public function statusColor(): string
    {
        return match ($this->status) {
            'confirmed' => 'primary',
            'completed' => 'success',
            'cancelled' => 'danger',
            default => 'warning',
        };
    }
}
