<?php

namespace App\Models;

class Venta extends Modelo
{
    protected $table = 'venta';
    protected $primaryKey = 'id_venta';
    protected $casts = ['fecha_venta' => 'date'];

    public function usuario() { return $this->belongsTo(User::class, 'id_usuario'); }

    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'detalle_venta', 'id_venta', 'id_producto')
                    ->withPivot('cantidad', 'precio_unitario');
    }
}