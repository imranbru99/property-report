<?php

namespace App\Filament\Books;

use App\Filament\Books\PropertyReportRecordResource\Pages;
use App\Models\PropertyReportRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PropertyReportRecordResource extends Resource
{
    protected static ?string $model = PropertyReportRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Property Report';

    protected static ?string $modelLabel = 'Property Report';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('property_code')->label('Property code')->required()->maxLength(180),
                Forms\Components\TextInput::make('address_line')->label('Address')->required()->maxLength(180),
                Forms\Components\DatePicker::make('available_on')->label('Available'),
                Forms\Components\Select::make('property_state')->label('Property state')->options(['vacant' => 'Vacant', 'occupied' => 'Occupied', 'listed' => 'Listed', 'maintenance' => 'Maintenance'])->required(),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\TextInput::make('quantity_count')->label('Quantity')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('property_code')->label('Property code')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('address_line')->label('Address')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('available_on')->label('Available')->date()->sortable(),
                Tables\Columns\TextColumn::make('property_state')->label('Property state')->badge()->searchable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('quantity_count')->label('Quantity')->searchable()->sortable(),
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
