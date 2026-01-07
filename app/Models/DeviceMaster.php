<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DeviceMaster extends Model
{
    use HasFactory;

    protected $table = 'device_masters';

    protected $fillable = [
        'type',
        'value',
        'company_name',
    ];
}
