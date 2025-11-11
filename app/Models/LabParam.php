<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LabParam extends Model
{
    /** @use HasFactory<\Database\Factories\LabParamFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'name',
        'unit',
        'ref_low',
        'ref_high',
    ];

    protected function casts(): array
    {
        return [
            'ref_low' => 'decimal:3',
            'ref_high' => 'decimal:3',
        ];
    }

    /**
     * @return HasMany<\App\Models\LabValue, static>
     */
    public function values(): HasMany
    {
        return $this->hasMany(LabValue::class);
    }

    /**
     * @return BelongsToMany<\App\Models\LabPanel, static, \Illuminate\Database\Eloquent\Relations\Pivot>
     */
    public function panels(): BelongsToMany
    {
        return $this->belongsToMany(LabPanel::class, 'lab_panel_params')
            ->withPivot('position')
            ->withTimestamps();
    }
}
