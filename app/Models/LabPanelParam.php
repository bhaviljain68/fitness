<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabPanelParam extends Model
{
    /** @use HasFactory<\Database\Factories\LabPanelParamFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'lab_panel_id',
        'lab_param_id',
        'position',
    ];

    /**
     * @return BelongsTo<\App\Models\LabPanel, static>
     */
    public function panel(): BelongsTo
    {
        return $this->belongsTo(LabPanel::class, 'lab_panel_id');
    }

    /**
     * @return BelongsTo<\App\Models\LabParam, static>
     */
    public function param(): BelongsTo
    {
        return $this->belongsTo(LabParam::class, 'lab_param_id');
    }
}
