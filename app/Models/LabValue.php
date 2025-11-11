<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LabValue extends Model
{
    /** @use HasFactory<\Database\Factories\LabValueFactory> */
    use HasFactory;

    /**
     * @var list<string>
     */
    protected $fillable = [
        'lab_run_id',
        'lab_param_id',
        'value',
        'flag_high',
        'flag_low',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:4',
            'flag_high' => 'boolean',
            'flag_low' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<\App\Models\LabRun, static>
     */
    public function run(): BelongsTo
    {
        return $this->belongsTo(LabRun::class, 'lab_run_id');
    }

    /**
     * @return BelongsTo<\App\Models\LabParam, static>
     */
    public function param(): BelongsTo
    {
        return $this->belongsTo(LabParam::class, 'lab_param_id');
    }
}
