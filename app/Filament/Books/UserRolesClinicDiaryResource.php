<?php

namespace App\Filament\Books;

use App\Filament\Books\UserRolesClinicDiaryResource\Pages;
use App\Models\UserRolesClinicDiary;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class UserRolesClinicDiaryResource extends Resource
{
    protected static ?string $model = UserRolesClinicDiary::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Diary · Swiftandco';

    protected static ?string $modelLabel = 'Diary · Swiftandco';

    protected static ?int $navigationSort = 6;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('next_step')->label('Next step')->required()->maxLength(180),
                Forms\Components\Textarea::make('diary_note')->label('Extra note')->rows(4)->columnSpanFull(),
                Forms\Components\DateTimePicker::make('happened_at')->label('Time'),
                Forms\Components\Toggle::make('closed_flag')->label('Closed'),
                Forms\Components\TextInput::make('minutes_spent')->label('Minutes')->numeric(),
                Forms\Components\TextInput::make('cost_impact')->label('Cost impact')->numeric(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('next_step')->label('Next step')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('diary_note')->label('Extra note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('happened_at')->label('Time')->date()->sortable(),
                Tables\Columns\IconColumn::make('closed_flag')->label('Closed')->boolean(),
                Tables\Columns\TextColumn::make('minutes_spent')->label('Minutes')->searchable()->sortable(),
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
