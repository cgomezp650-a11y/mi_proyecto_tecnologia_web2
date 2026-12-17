<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id_producto';
    
    protected $fillable = [
        'codigo',
        'nombre',
        'descripcion',
        'unidad_medida',
        'stock_minimo',
        'estado'
    ];
    
    protected $casts = [
        'estado' => 'boolean',
        'stock_minimo' => 'decimal:2'
    ];
    
    public function detalleCompras(): HasMany
    {
        return $this->hasMany(DetalleCompra::class, 'id_producto', 'id_producto');
    }
    
    public function detalleVentas(): HasMany
    {
        return $this->hasMany(DetalleVenta::class, 'id_producto', 'id_producto');
    }
    
    public function movimientos(): HasMany
    {
        return $this->hasMany(MovimientoInventario::class, 'id_producto', 'id_producto');
    }
    
    // Calcula el stock actual
    public function getStockActualAttribute()
    {
        $entradas = $this->movimientos()
            ->whereIn('tipo_movimiento', ['ENTRADA', 'AJUSTE_ENTRADA', 'DEVOLUCION'])
            ->sum('cantidad');
            
        $salidas = $this->movimientos()
            ->whereIn('tipo_movimiento', ['SALIDA', 'AJUSTE_SALIDA'])
            ->sum('cantidad');
            
        return $entradas - $salidas;
    }
}