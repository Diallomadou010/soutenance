<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaiementCredit extends Model
{
    protected $fillable = [
        'credit_id',
        'montant',
        'date_paiement'
    ];

    public function credit()
    {
        return $this->belongsTo(Credit::class);
    }
}