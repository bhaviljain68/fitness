<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LabPanel extends Model
{
    /** @use HasFactory<\Database\Factories\LabPanelFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'slug',
        'name',
    ];

    /**
     * @return HasMany<\App\Models\LabPanelParam, $this>
     */
    public function panelParams(): HasMany
    {
        return $this->hasMany(LabPanelParam::class);
    }

    /**
     * @return BelongsToMany<\App\Models\LabParam, $this, \Illuminate\Database\Eloquent\Relations\Pivot>
     */
    public function params(): BelongsToMany
    {
        return $this->belongsToMany(LabParam::class, 'lab_panel_params')
            ->withPivot('position')
            ->withTimestamps();
    }

    /**
     * @return HasMany<\App\Models\LabRun, $this>
     */
    public function runs(): HasMany
    {
        return $this->hasMany(LabRun::class);
    }
}
