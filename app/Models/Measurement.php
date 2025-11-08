<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Measurement extends Model
{
    /** @use HasFactory<\Database\Factories\MeasurementFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'measured_at',
        'weight_kg',
        'waist_cm',
        'neck_cm',
        'chest_cm',
        'hips_cm',
        'shoulders_cm',
        'bicep_cm',
        'forearm_cm',
        'wrist_cm',
        'thigh_cm',
        'calf_cm',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'measured_at' => 'datetime',
            'weight_kg' => 'decimal:2',
            'waist_cm' => 'decimal:1',
            'neck_cm' => 'decimal:1',
            'chest_cm' => 'decimal:1',
            'hips_cm' => 'decimal:1',
            'shoulders_cm' => 'decimal:1',
            'bicep_cm' => 'decimal:1',
            'forearm_cm' => 'decimal:1',
            'wrist_cm' => 'decimal:1',
            'thigh_cm' => 'decimal:1',
            'calf_cm' => 'decimal:1',
        ];
    }

    /**
     * @return BelongsTo<\App\Models\User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
