<?php

namespace App\Filament\Desk;

use App\Filament\Desk\VendorShareResource\Pages;
use App\Models\VendorShare;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class VendorShareResource extends Resource
{
    protected static ?string $model = VendorShare::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationLabel = 'Vendor portal';

    protected static ?string $modelLabel = 'Vendor Portal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('vendor')->label('Vendor')->required()->maxLength(180),
                Forms\Components\TextInput::make('order_no')->label('Order')->required()->maxLength(180),
                Forms\Components\Toggle::make('visible')->label('Visible'),
                Forms\Components\DatePicker::make('updated_on')->label('Updated'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('vendor')->label('Vendor')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('order_no')->label('Order')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('visible')->label('Visible')->boolean(),
                Tables\Columns\TextColumn::make('updated_on')->label('Updated')->date()->sortable(),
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
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
