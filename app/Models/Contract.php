<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $primaryKey = 'cont_id';

    protected $fillable = [
        'cont_slug',
        'cont_code',
        'cs_id',
        'cli_id',
        'user_id',
        'cont_signature_date',
        'cont_start_date',
        'cont_end_date',
        'cont_monthly_amount',
        'cont_guarantee_amount',
        'cont_payment_day',
        'cont_document_path',
        'cont_observations',
        'cont_status',
    ];

    public function commercialSpace()
    {
        return $this->belongsTo(CommercialSpaces::class, 'cs_id', 'cs_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class, 'cli_id', 'cli_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }


}
