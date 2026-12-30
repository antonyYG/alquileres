<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Building extends Model
{
    protected $primaryKey = 'bui_id';
    protected $fillable = [
        'bui_code',
        'bui_slug',
        'bui_name',
        'bui_address',
        'bui_floors',
        'bui_service_amount'
    ];
    protected $hidden = [
        'created_at',
        'updated_at'
    ];
    public function commercial_spaces(): HasMany{
        return $this->hasMany(CommercialSpaces::class, 'bui_id', 'bui_id');
    }
    public function getRouteKeyName(): string{
        return 'bui_slug';
    }
}
