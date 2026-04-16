<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{ 
    
    protected $table = 'ventes';

    protected $fillable = ['total', 'paye', 'reste', 'payment_method', 'status'];

    public function items()
    {
        return $this->hasMany(SaleItem::class, 'vente_id');
    }
}