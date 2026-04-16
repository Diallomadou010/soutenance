<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Credit extends Model
{
    protected $fillable = [
        'client_id',
        'montant_total',
        'date_limite'
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function paiements()
    {
        return $this->hasMany(PaiementCredit::class);
    }

    // 💰 total payé
    public function getMontantPayeAttribute()
    {
        return $this->paiements->sum('montant');
    }

    // 📉 reste
    public function getResteAttribute()
    {
        return $this->montant_total - $this->montant_paye;
    }
}