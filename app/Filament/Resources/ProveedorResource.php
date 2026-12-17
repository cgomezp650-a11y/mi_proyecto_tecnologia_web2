<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProveedorResource\Pages;
use App\Models\Proveedor;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProveedorResource extends Resource
{
    protected static ?string $model = Proveedor::class;
    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationGroup = 'Catálogos';
    protected static ?string $navigationLabel = 'Proveedores';
    protected static ?string $modelLabel = 'Proveedor';

    public static function getRecordRouteKeyName(): string
    {
        return 'id_proveedor';
    }

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make('Datos del Proveedor')->schema([
                Forms\Components\TextInput::make('razon_social')
                    ->required()
                    ->maxLength(150),
                Forms\Components\TextInput::make('nit')
                    ->maxLength(20)
                    ->unique(ignoreRecord: true),
                Forms\Components\TextInput::make('telefono')
                    ->tel()
                    ->maxLength(20),
                Forms\Components\TextInput::make('correo')
                    ->email()
                    ->maxLength(100),
                Forms\Components\TextInput::make('direccion')
                    ->maxLength(200)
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
                Tables\Columns\TextColumn::make('id_proveedor')
                    ->label('ID')
                    ->sortable(),
                Tables\Columns\TextColumn::make('razon_social')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nit')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('telefono')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('correo')
                    ->searchable()
                    ->toggleable(),
                Tables\Columns\IconColumn::make('estado')
                    ->boolean()
                    ->label('Activo'),
            ])
            ->defaultSort('razon_social')
            ->filters([
                Tables\Filters\TernaryFilter::make('estado')
                    ->label('Estado'),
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
            'index' => Pages\ListProveedors::route('/'),
            'create' => Pages\CreateProveedor::route('/create'),
            'edit' => Pages\EditProveedor::route('/{record}/edit'),
        ];
    }
}