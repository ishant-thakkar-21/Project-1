<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryEntry extends Model
{
    use HasFactory;

    protected $fillable = [
        'purchase_date',
        'category',
        'invoice_no',
        'supplier_id',
        'code_id',
        'item_name',
        'customer_name',
        'mobile',
        'model_id',
        'imei',
        'storage_id',
        'color_id',
        'condition_id',
        'qty',
        'price',
        'total',
    ];

    // InventoryEntry model
    public function supplier()
    {
        return $this->belongsTo(DeviceMaster::class, 'supplier_id');
    }

    public function model()
    {
        return $this->belongsTo(DeviceMaster::class, 'model_id');
    }

    public function storage()
    {
        return $this->belongsTo(DeviceMaster::class, 'storage_id');
    }

    public function color()
    {
        return $this->belongsTo(DeviceMaster::class, 'color_id');
    }

    public function condition()
    {
        return $this->belongsTo(DeviceMaster::class, 'condition_id');
    }
}