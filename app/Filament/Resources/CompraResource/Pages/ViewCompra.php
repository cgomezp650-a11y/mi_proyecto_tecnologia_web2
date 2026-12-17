<?php

namespace App\Filament\Resources\CompraResource\Pages;

use App\Filament\Resources\CompraResource;
use Filament\Resources\Pages\ViewRecord;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Infolists\Infolist;
use Filament\Infolists\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\RepeatableEntry;

class ViewCompra extends ViewRecord
{
    protected static string $resource = CompraResource::class;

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
                Section::make('Datos de la Compra')->schema([
                    TextEntry::make('id_compra')->label('N° Compra'),
                    TextEntry::make('proveedor.razon_social')->label('Proveedor'),
                    TextEntry::make('usuario.name')->label('Usuario'),
                    TextEntry::make('fecha_compra')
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
                            TextEntry::make('costo_unitario')
                                ->money('USD')
                                ->label('Costo Unit.'),
                            TextEntry::make('subtotal')
                                ->money('USD')
                                ->label('Subtotal'),
                        ])->columns(4),
                ]),
            ]);
    }
}