<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Category;
use App\Models\Stock;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'nom',
        'code_barre',
        'categorie_id',
        'prix_achat',
        'prix_vente',
        'unite',
        'actif'
    ];

    public function categorie()
    {
        return $this->belongsTo(Category::class, 'categorie_id');
    }

    public function stock()
    {
        return $this->hasOne(Stock::class, 'product_id');
    }
}