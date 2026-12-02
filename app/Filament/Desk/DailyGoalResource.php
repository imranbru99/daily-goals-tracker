<?php

namespace App\Filament\Desk;

use App\Filament\Desk\DailyGoalResource\Pages;
use App\Models\DailyGoal;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DailyGoalResource extends Resource
{
    protected static ?string $model = DailyGoal::class;

    protected static ?string $navigationIcon = 'heroicon-o-flag';

    protected static ?string $navigationLabel = 'Goals';

    protected static ?string $modelLabel = 'Daily Goals Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('goal')->label('Goal')->required()->maxLength(180),
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\Toggle::make('met')->label('Met'),
                Forms\Components\Textarea::make('miss_note')->label('If missed')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('goal')->label('Goal')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\IconColumn::make('met')->label('Met')->boolean(),
                Tables\Columns\TextColumn::make('miss_note')->label('If missed')->limit(40)->toggleable(),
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
