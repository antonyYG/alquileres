<?php

namespace App\Models;

use App\Enum\CommercialStatusEnum;
use App\Enum\CommercialTypeEnum;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CommercialSpaces extends Model
{
    protected $primaryKey = 'cs_id';
    protected $fillable = [
        'cs_slug',
        'cs_code',
        'cs_floor',
        'cs_type',
        'cs_width',
        'cs_length',
        'cs_area',
        'cs_image_path',
        'cs_observations',
        'cs_status',
        'bui_id'
    ];
    protected $casts = [
        'cs_type' => CommercialTypeEnum::class,
        'cs_status' => CommercialStatusEnum::class
    ];
    protected $hidden = [
        'created_at',
        'updated_at'
    ];
    public function building(): BelongsTo{
        return $this->belongsTo(Building::class, 'bui_id', 'bui_id');
    }
}
