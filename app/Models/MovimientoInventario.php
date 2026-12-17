<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MovimientoInventario extends Model
{
    protected $table = 'movimientos_inventario';
    protected $primaryKey = 'id_movimiento';
    
    protected $fillable = [
        'id_producto',
        'id_usuario',
        'tipo_movimiento',
        'fecha_movimiento',
        'cantidad',
        'costo_unitario',
        'observacion'
    ];
    
    protected $casts = [
        'fecha_movimiento' => 'datetime',
        'cantidad' => 'decimal:2',
        'costo_unitario' => 'decimal:2'
    ];
    
    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class, 'id_producto', 'id_producto');
    }
    
    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_usuario', 'id');
    }
}