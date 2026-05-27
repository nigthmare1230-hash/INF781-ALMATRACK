<?php


namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Movement extends Model
{
    use HasFactory;

    /**
     * Campos del movimiento:
     * - producto: nombre o descripción del producto
     * - tipo: 'entrada' o 'salida'
     * - warehouse_id: almacén al que pertenece el movimiento
     * - user_id: quién registró el movimiento
     * - aprobado: si el movimiento fue aprobado por supervisor/admin
     */
    protected $fillable = [
        'producto',
        'tipo',
        'warehouse_id',
        'user_id',
        'aprobado',
    ];

    protected $casts = [
        'aprobado' => 'boolean',
    ];

    /**
     * Relación: el movimiento fue registrado por un usuario.
     */
    public function registradoPor()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
