<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Client extends Model
{
    protected $primaryKey = 'client_id';
    protected $fillable = [
        'cli_full_name',
        'cli_dni',
        'cli_phone',
        'cli_departament',
        'cli_province',
        'cli_district',
        'cli_address',
        'cli_file_dni',
        'cli_slug'
    ];
}
