<?php

namespace App\Filament\Resources\VentaResource\Pages;

use App\Filament\Resources\VentaResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;

class ViewVenta extends ViewRecord
{
    protected static string $resource = VentaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            \Filament\Actions\EditAction::make(),
        ];
    }

    public function infolist(Infolist $infolist): Infolist
    {
        return $infolist
            ->schema([
                Section::make('Datos de la Venta')->schema([
                    TextEntry::make('id_venta')->label('N° Venta'),
                    TextEntry::make('cliente.nombre')->label('Cliente'),
                    TextEntry::make('usuario.name')->label('Vendedor'),
                    TextEntry::make('fecha_venta')
                        ->dateTime('d/m/Y H:i')
                        ->label('Fecha'),
                    TextEntry::make('numero_documento')->label('Documento'),
                    TextEntry::make('total')
                        ->money('USD')
                        ->label('Total'),
                    TextEntry::make('estado')
                        ->badge()
                        ->color(fn ($state) => match ($state) {
                            'REGISTRADA' => 'success',
                            'ANULADA' => 'danger',
                            default => 'gray',
                        }),
                ])->columns(2),

                Section::make('Detalle de Productos')->schema([
                    RepeatableEntry::make('detalles')
                        ->schema([
                            TextEntry::make('producto.nombre')->label('Producto'),
                            TextEntry::make('cantidad')->numeric(2)->label('Cantidad'),
                            TextEntry::make('precio_unitario')
                                ->money('USD')
                                ->label('Precio Unit.'),
                            TextEntry::make('subtotal')
                                ->money('USD')
                                ->label('Subtotal'),
                        ])->columns(4),
                ]),

                Section::make('Consumo PEPS (Lotes utilizados)')->schema([
                    RepeatableEntry::make('detalles')
                        ->schema([
                            RepeatableEntry::make('consumosPeps')
                                ->schema([
                                    TextEntry::make('detalleCompra.compra.fecha_compra')
                                        ->dateTime('d/m/Y')
                                        ->label('Fecha Lote'),
                                    TextEntry::make('detalleCompra.costo_unitario')
                                        ->money('USD')
                                        ->label('Costo Lote'),
                                    TextEntry::make('cantidad_consumida')
                                        ->numeric(2)
                                        ->label('Consumido'),
                                    TextEntry::make('subtotal_costo')
                                        ->money('USD')
                                        ->label('Costo Total'),
                                ])->columns(4),
                        ]),
                ])->visible(fn ($record) => $record->detalles->first()?->consumosPeps->isNotEmpty()),
            ]);
    }
}