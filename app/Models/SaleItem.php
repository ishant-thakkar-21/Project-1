<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    protected $fillable = [
        'sale_id','category','code_id',
        'product_name','part_name',
        'model_id','imei',
        'qty','price','total'
    ];

    public function sale()
    {
        return $this->belongsTo(Sale::class);
    }

    public function model()
    {
        return $this->belongsTo(DeviceMaster::class, 'model_id');
    }
}