<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Producto extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombre',
        'categoria_id',
        'precio',
         'descripcion',  // nueva
    'existencias'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }

    public function ventas()
{
    return $this->belongsToMany(Venta::class, 'venta_producto', 'producto_id', 'venta_id')
                ->withPivot('cantidad', 'precio')
                ->withTimestamps();
}

}
