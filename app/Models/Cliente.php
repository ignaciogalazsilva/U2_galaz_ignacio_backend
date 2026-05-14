<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Modelo Eloquent: Cliente
 *
 * Representa a un cliente del banco. Mapea a la tabla `clientes`.
 */
class Cliente extends Model
{
    use HasFactory;

    protected $table = 'clientes';

    /**
     * Atributos asignables masivamente desde request validados.
     */
    protected $fillable = [
        'rut',
        'nombre',
        'apellido',
        'email',
        'telefono',
    ];

    /**
     * Casts para serialización JSON consistente.
     */
    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];
}
