<?php

namespace App\Filament\Resources\CompraResource\Pages;

use App\Filament\Resources\CompraResource;
use App\Models\MovimientoInventario;
use Filament\Resources\Pages\CreateRecord;
use Illuminate\Support\Facades\DB;

class CreateCompra extends CreateRecord
{
    protected static string $resource = CompraResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['id_usuario'] = auth()->id();
        return $data;
    }

    protected function afterCreate(): void
    {
        $compra = $this->record;

        DB::transaction(function () use ($compra) {
            $total = 0;

            foreach ($compra->detalles as $detalle) {
                $subtotal = round($detalle->cantidad * $detalle->costo_unitario, 2);
                $detalle->update(['subtotal' => $subtotal]);
                $total += $subtotal;
                MovimientoInventario::create([
                    'id_producto' => $detalle->id_producto,
                    'id_usuario' => auth()->id(),
                    'tipo_movimiento' => 'ENTRADA',
                    'fecha_movimiento' => $compra->fecha_compra,
                    'cantidad' => $detalle->cantidad,
                    'costo_unitario' => $detalle->costo_unitario,
                    'observacion' => "Compra #{$compra->id_compra} - Lote PEPS",
                ]);
            }

            $compra->update(['total' => $total]);
        });
    }
}