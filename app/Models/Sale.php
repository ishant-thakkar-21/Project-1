<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    protected $fillable = [
        'date','customer_name','mobile','total_qty','total_amount'
    ];

    public function items()
    {
        return $this->hasMany(SaleItem::class);
    }
}