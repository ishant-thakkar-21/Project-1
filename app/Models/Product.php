<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['product_name'];
    
    public function factoryStock()
    {
        return $this->hasOne(FactoryStock::class, 'product_id');
    }

    public function godownStock()
    {
        return $this->hasOne(GodownStock::class, 'product_id');
    }
}
