<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    protected $fillable = ['cliente_id', 'total', 'fecha'];

    // Relación con Cliente
    public function cliente()
    {
        return $this->belongsTo(Cliente::class, 'cliente_id');
    }

    // Relación con Productos (pivot)
   public function productos()
{
    return $this->belongsToMany(Producto::class, 'venta_producto', 'venta_id', 'producto_id')
                ->withPivot('cantidad', 'precio')
                ->withTimestamps();
}
}
