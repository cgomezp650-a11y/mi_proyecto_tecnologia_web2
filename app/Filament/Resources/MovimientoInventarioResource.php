<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MovimientoInventarioResource\Pages;
use App\Models\MovimientoInventario;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Get;

class MovimientoInventarioResource extends Resource
{
    protected static ?string $model = MovimientoInventario::class;
    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';
    protected static ?string $navigationGroup = 'Inventario';
    protected static ?string $navigationLabel = 'Movimientos';
    protected static ?string $modelLabel = 'Movimiento';

    public static function getRecordRouteKeyName(): string
    {
        return 'id_movimiento';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Datos del Movimiento')->schema([
                Forms\Components\Select::make('id_producto')
                    ->label('Producto')
                    ->relationship('producto', 'nombre')
                    ->required()
                    ->searchable()
                    ->preload(),
                Forms\Components\Select::make('tipo_movimiento')
                    ->required()
                    ->options([
                        'ENTRADA' => 'Entrada',
                        'SALIDA' => 'Salida',
                        'AJUSTE_ENTRADA' => 'Ajuste Entrada',
                        'AJUSTE_SALIDA' => 'Ajuste Salida',
                        'DEVOLUCION' => 'Devolución',
                    ]),
                Forms\Components\DateTimePicker::make('fecha_movimiento')
                    ->required()
                    ->default(now())
                    ->seconds(false),
                Forms\Components\TextInput::make('cantidad')
                    ->numeric()
                    ->required()
                    ->minValue(0.01),
                Forms\Components\TextInput::make('costo_unitario')
                    ->numeric()
                    ->default(0)
                    ->prefix('$'),
                Forms\Components\Textarea::make('observacion')
                    ->maxLength(255)
                    ->rows(2)
                    ->columnSpanFull(),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id_movimiento')->label('N°'),
                Tables\Columns\TextColumn::make('fecha_movimiento')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('producto.nombre')
                    ->searchable(),
                Tables\Columns\BadgeColumn::make('tipo_movimiento')
                    ->colors([
                        'success' => ['ENTRADA', 'AJUSTE_ENTRADA', 'DEVOLUCION'],
                        'danger' => ['SALIDA', 'AJUSTE_SALIDA'],
                    ]),
                Tables\Columns\TextColumn::make('cantidad')->numeric(2),
                Tables\Columns\TextColumn::make('costo_unitario')->money('USD'),
                Tables\Columns\TextColumn::make('usuario.name')
                    ->label('Usuario')
                    ->toggleable(),
            ])
            ->defaultSort('fecha_movimiento', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('tipo_movimiento')
                    ->options([
                        'ENTRADA' => 'Entrada',
                        'SALIDA' => 'Salida',
                        'AJUSTE_ENTRADA' => 'Ajuste Entrada',
                        'AJUSTE_SALIDA' => 'Ajuste Salida',
                        'DEVOLUCION' => 'Devolución',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMovimientoInventarios::route('/'),
            'create' => Pages\CreateMovimientoInventario::route('/create'),
            'view' => Pages\ViewMovimientoInventario::route('/{record}'),
        ];
    }

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $data['id_usuario'] = auth()->id();
        return $data;
    }
}