<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VentaResource\Pages;
use App\Models\Venta;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;

class VentaResource extends Resource
{
    protected static ?string $model = Venta::class;
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationGroup = 'Operaciones';
    protected static ?string $navigationLabel = 'Ventas';
    protected static ?string $modelLabel = 'Venta';

    public static function getRecordRouteKeyName(): string
    {
        return 'id_venta';
    }

public static function form(Form $form): Form
{
    return $form->schema([
        Forms\Components\Section::make('Datos de la Venta')->schema([
            Forms\Components\Select::make('id_cliente')
                ->label('Cliente')
                ->relationship('cliente', 'nombre')
                ->required()
                ->searchable()
                ->preload(),
            Forms\Components\DateTimePicker::make('fecha_venta')
                ->required()
                ->default(now())
                ->seconds(false),
            Forms\Components\TextInput::make('numero_documento')
                ->maxLength(50),
        ])->columns(3),

        Forms\Components\Section::make('Detalle de Venta')
            ->schema([
                Forms\Components\Repeater::make('detalles')
                    ->relationship('detalles')
                    ->schema([
                        Forms\Components\Select::make('id_producto')
                            ->label('Producto')
                            ->relationship('producto', 'nombre')
                            ->required()
                            ->searchable()
                            ->preload()
                            ->columnSpan(2),
                        Forms\Components\TextInput::make('cantidad')
                            ->numeric()
                            ->required()
                            ->minValue(0.01)
                            ->suffix(fn ($record) => $record?->producto?->unidad_medida ?? ''),
                    ])
                    ->columns(3)
                    ->defaultItems(1)
                    ->addActionLabel('Agregar Producto')
                    ->collapsible(),
            ]),
    ]);
}

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id_venta')->label('N°')->sortable(),
                Tables\Columns\TextColumn::make('fecha_venta')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('cliente.nombre')
                    ->label('Cliente')
                    ->searchable(),
                Tables\Columns\TextColumn::make('usuario.name')
                    ->label('Vendedor')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('total')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('estado')
                    ->colors([
                        'success' => 'REGISTRADA',
                        'danger' => 'ANULADA',
                    ]),
            ])
            ->defaultSort('fecha_venta', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('estado')
                    ->options([
                        'REGISTRADA' => 'Registrada',
                        'ANULADA' => 'Anulada',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVentas::route('/'),
            'create' => Pages\CreateVenta::route('/create'),
            'view' => Pages\ViewVenta::route('/{record}'),
        ];
    }
}