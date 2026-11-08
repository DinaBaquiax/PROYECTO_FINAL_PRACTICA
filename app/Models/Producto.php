<?php

namespace App\Models;

class Producto extends Modelo
{
    protected $table = 'producto';
    protected $primaryKey = 'id_producto';

    const PREFIJOS = ['Teléfono' => 'TEL', 'Accesorio' => 'ACC', 'Repuesto' => 'REP'];

    public static function siguienteCodigo(string $categoria): string
    {
        $prefijo = self::PREFIJOS[$categoria];

        $ultimo = static::where('codigo', 'like', "$prefijo-%")->pluck('codigo')
                        ->map(fn ($c) => (int) substr($c, 4))->max();

        return sprintf('%s-%02d', $prefijo, ($ultimo ?? 0) + 1);
    }
}