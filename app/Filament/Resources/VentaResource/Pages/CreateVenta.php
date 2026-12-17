<?php

namespace App\Filament\Resources\VentaResource\Pages;

use App\Filament\Resources\VentaResource;
use App\Models\DetalleCompra;
use App\Models\DetalleVentaPeps;
use App\Models\MovimientoInventario;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateVenta extends CreateRecord
{
    protected static string $resource = VentaResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['id_usuario'] = auth()->id();
        return $data;
    }

    protected function afterCreate(): void
    {
        $venta = $this->record;

        DB::transaction(function () use ($venta) {
            $total = 0;

            foreach ($venta->detalles as $detalle) {
                // Calcular subtotal de venta
                $subtotal = round($detalle->cantidad * $detalle->precio_unitario, 2);
                $detalle->update(['subtotal' => $subtotal]);
                $total += $subtotal;
                $this->aplicarPeps($detalle);

                // Registrar movimiento de inventario (SALIDA)
                MovimientoInventario::create([
                    'id_producto' => $detalle->id_producto,
                    'id_usuario' => auth()->id(),
                    'tipo_movimiento' => 'SALIDA',
                    'fecha_movimiento' => $venta->fecha_venta,
                    'cantidad' => $detalle->cantidad,
                    'costo_unitario' => 0,
                    'observacion' => "Venta #{$venta->id_venta}",
                ]);
            }

            $venta->update(['total' => $total]);
        });
    }

    /**
     * Aplica el método PEPS (Primeras Entradas, Primeras Salidas)
     * Consumiendo los lotes más antiguos disponibles
     */
    private function aplicarPeps($detalleVenta): void
    {
        $cantidadRestante = $detalleVenta->cantidad;

        // Obtener lotes con stock disponible, ordenados por fecha (más antiguos primero)
        $lotes = DetalleCompra::where('id_producto', $detalleVenta->id_producto)
            ->whereHas('compra', function ($q) {
                $q->where('estado', 'REGISTRADA');
            })
            ->with('compra')
            ->get()
            ->sortBy(fn ($lote) => $lote->compra->fecha_compra)
            ->filter(fn ($lote) => $lote->stock_disponible > 0);

        foreach ($lotes as $lote) {
            if ($cantidadRestante <= 0) break;

            $stockDisponible = $lote->stock_disponible;
            $cantidadConsumir = min($cantidadRestante, $stockDisponible);

            DetalleVentaPeps::create([
                'id_detalle_venta' => $detalleVenta->id_detalle_venta,
                'id_detalle_compra' => $lote->id_detalle_compra,
                'cantidad_consumida' => $cantidadConsumir,
                'costo_unitario' => $lote->costo_unitario,
                'subtotal_costo' => round($cantidadConsumir * $lote->costo_unitario, 2),
            ]);

            $cantidadRestante -= $cantidadConsumir;
        }

        if ($cantidadRestante > 0) {
            DB::rollBack();
            throw new \Exception(
                "Stock insuficiente para el producto: {$detalleVenta->producto->nombre}. " .
                "Faltan {$cantidadRestante} unidades."
            );
        }
    }
}