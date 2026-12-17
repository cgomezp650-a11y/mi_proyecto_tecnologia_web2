<?php

namespace App\Filament\Resources;

use App\Filament\Resources\CompraResource\Pages;
use App\Models\Compra;
use App\Models\DetalleCompra;
use App\Models\MovimientoInventario;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class CompraResource extends Resource
{
    protected static ?string $model = Compra::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationGroup = 'Operaciones';
    protected static ?string $navigationLabel = 'Compras';
    protected static ?string $modelLabel = 'Compra';

    public static function getRecordRouteKeyName(): string
    {
        return 'id_compra';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Datos de la Compra')->schema([
                Forms\Components\Select::make('id_proveedor')
                    ->label('Proveedor')
                    ->relationship('proveedor', 'razon_social')
                    ->required()
                    ->searchable()
                    ->preload(),
                Forms\Components\DateTimePicker::make('fecha_compra')
                    ->required()
                    ->default(now())
                    ->seconds(false),
                Forms\Components\TextInput::make('numero_documento')
                    ->maxLength(50)
                    ->placeholder('Factura, Recibo, etc.'),
            ])->columns(3),

            Forms\Components\Section::make('Detalle de Productos (Lotes)')->schema([
                Forms\Components\Repeater::make('detalles')
                    ->relationship('detalles')
                    ->label('')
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
                            ->reactive()
                            ->afterStateUpdated(fn ($state, callable $set, callable $get) =>
                                $set('subtotal', round(($state ?? 0) * ($get('costo_unitario') ?? 0), 2))
                            ),
                        Forms\Components\TextInput::make('costo_unitario')
                            ->numeric()
                            ->required()
                            ->minValue(0)
                            ->prefix('$')
                            ->reactive()
                            ->afterStateUpdated(fn ($state, callable $set, callable $get) =>
                                $set('subtotal', round(($get('cantidad') ?? 0) * ($state ?? 0), 2))
                            ),
                        Forms\Components\TextInput::make('subtotal')
                            ->numeric()
                            ->disabled()
                            ->dehydrated()
                            ->prefix('$'),
                    ])
                    ->columns(4)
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
                Tables\Columns\TextColumn::make('id_compra')->label('N°')->sortable(),
                Tables\Columns\TextColumn::make('fecha_compra')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('proveedor.razon_social')
                    ->label('Proveedor')
                    ->searchable(),
                Tables\Columns\TextColumn::make('numero_documento')->toggleable(),
                Tables\Columns\TextColumn::make('total')
                    ->money('USD')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('estado')
                    ->colors([
                        'success' => 'REGISTRADA',
                        'danger' => 'ANULADA',
                    ]),
            ])
            ->defaultSort('fecha_compra', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('estado')
                    ->options([
                        'REGISTRADA' => 'Registrada',
                        'ANULADA' => 'Anulada',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCompras::route('/'),
            'create' => Pages\CreateCompra::route('/create'),
            'view' => Pages\ViewCompra::route('/{record}'),
            'edit' => Pages\EditCompra::route('/{record}/edit'),
        ];
    }
}