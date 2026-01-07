<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PassBookConfig extends Model
{
    use HasFactory;

    protected $table = 'passbook_configs';

    protected $fillable = [
        'name',
        'status',
    ];
}
