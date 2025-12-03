<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Compra extends Model
{
    protected $fillable = [
        'usuario_id',
        'proveedor_id',
        'fecha',
        'total'
    ];
}
