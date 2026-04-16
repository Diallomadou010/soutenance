<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $table = 'vente_produits';

    protected $fillable = [
        'vente_id',
        'product_id',
        'quantite',
        'prix',
        'total'
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}
