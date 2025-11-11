<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LabRun extends Model
{
    /** @use HasFactory<\Database\Factories\LabRunFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'lab_panel_id',
        'run_at',
        'provider',
        'pdf_path',
    ];

    protected function casts(): array
    {
        return [
            'run_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<\App\Models\User, static>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<\App\Models\LabPanel, static>
     */
    public function panel(): BelongsTo
    {
        return $this->belongsTo(LabPanel::class, 'lab_panel_id');
    }

    /**
     * @return HasMany<\App\Models\LabValue, static>
     */
    public function values(): HasMany
    {
        return $this->hasMany(LabValue::class);
    }
}
