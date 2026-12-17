<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductoResource\Pages;
use App\Models\Producto;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProductoResource extends Resource
{
    protected static ?string $model = Producto::class;
    protected static ?string $navigationIcon = 'heroicon-o-cube';
    protected static ?string $navigationGroup = 'Inventario';
    protected static ?string $navigationLabel = 'Productos';
    protected static ?string $modelLabel = 'Producto';

    public static function getRecordRouteKeyName(): string
    {
        return 'id_producto';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Datos del Producto')->schema([
                Forms\Components\TextInput::make('codigo')
                    ->required()
                    ->maxLength(30)
                    ->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('nombre')
                    ->required()
                    ->maxLength(150),
                Forms\Components\TextInput::make('unidad_medida')
                    ->required()
                    ->maxLength(30)
                    ->placeholder('Ej: Unidad, Caja, Litro'),
                Forms\Components\TextInput::make('stock_minimo')
                    ->numeric()
                    ->default(0)
                    ->minValue(0),
                Forms\Components\Textarea::make('descripcion')
                    ->rows(3)
                    ->columnSpanFull(),
                Forms\Components\Toggle::make('estado')
                    ->default(true)
                    ->label('Activo'),
            ])->columns(2),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('codigo')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('nombre')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('unidad_medida'),
                Tables\Columns\TextColumn::make('stock_minimo')
                    ->label('Stock Mín.')
                    ->numeric(2),
                Tables\Columns\TextColumn::make('stock_actual')
                    ->label('Stock Actual')
                    ->badge()
                    ->color(fn ($state) => match (true) {
                        $state <= 0 => 'danger',
                        $state <= $state = $state => 'warning',
                        default => 'success',
                    })
                    ->getStateUsing(fn ($record) => $record->stock_actual),
                Tables\Columns\IconColumn::make('estado')->boolean()->label('Activo'),
            ])
            ->defaultSort('nombre')
            ->filters([
                Tables\Filters\TernaryFilter::make('estado'),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProductos::route('/'),
            'create' => Pages\CreateProducto::route('/create'),
            'edit' => Pages\EditProducto::route('/{record}/edit'),
        ];
    }
}