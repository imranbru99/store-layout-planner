<?php

namespace App\Filament\Books;

use App\Filament\Books\StoreLayoutPlannerDiaryResource\Pages;
use App\Models\StoreLayoutPlannerDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StoreLayoutPlannerDiaryResource extends Resource
{
    protected static ?string $model = StoreLayoutPlannerDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Sablelane';

    protected static ?string $modelLabel = 'Diary · Sablelane';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('entry_title')->label('Entry')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('happened_at')->label('Time'),
                Forms\Components\DatePicker::make('follow_up_on')->label('Follow up'),
                Forms\Components\Toggle::make('closed_flag')->label('Closed'),
                Forms\Components\TextInput::make('witness_name')->label('Witness')->required()->maxLength(180),
                Forms\Components\TextInput::make('cost_impact')->label('Cost impact')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('entry_title')->label('Entry')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('happened_at')->label('Time')->date()->sortable(),
                Tables\Columns\TextColumn::make('follow_up_on')->label('Follow up')->date()->sortable(),
                Tables\Columns\IconColumn::make('closed_flag')->label('Closed')->boolean(),
                Tables\Columns\TextColumn::make('witness_name')->label('Witness')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('cost_impact')->label('Cost impact')->searchable()->sortable(),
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
