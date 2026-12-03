<?php

namespace App\Filament\Books;

use App\Filament\Books\FarmComplianceRecordResource\Pages;
use App\Models\FarmComplianceRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class FarmComplianceRecordResource extends Resource
{
    protected static ?string $model = FarmComplianceRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Farm Compliance';

    protected static ?string $modelLabel = 'Farm Compliance';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('control_name')->label('Control')->required()->maxLength(180),
                Forms\Components\TextInput::make('rule_ref')->label('Rule reference')->required()->maxLength(180),
                Forms\Components\DatePicker::make('next_due')->label('Next due'),
                Forms\Components\DatePicker::make('opened_on')->label('Opened'),
                Forms\Components\DateTimePicker::make('window_start')->label('Window start'),
                Forms\Components\TextInput::make('sequence_no')->label('Sequence')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('control_name')->label('Control')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('rule_ref')->label('Rule reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('next_due')->label('Next due')->date()->sortable(),
                Tables\Columns\TextColumn::make('opened_on')->label('Opened')->date()->sortable(),
                Tables\Columns\TextColumn::make('window_start')->label('Window start')->date()->sortable(),
                Tables\Columns\TextColumn::make('sequence_no')->label('Sequence')->searchable()->sortable(),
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
