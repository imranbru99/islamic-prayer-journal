<?php

namespace App\Filament\Desk;

use App\Filament\Desk\DuaPageResource\Pages;
use App\Models\DuaPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class DuaPageResource extends Resource
{
    protected static ?string $model = DuaPage::class;

    protected static ?string $navigationIcon = 'heroicon-o-heart';

    protected static ?string $navigationLabel = 'Journal';

    protected static ?string $modelLabel = 'Islamic Prayer Journal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('need_name')->label('Need')->required()->maxLength(180),
                Forms\Components\DatePicker::make('prayed_on')->label('Date'),
                Forms\Components\Toggle::make('after_salah')->label('After salah'),
                Forms\Components\Toggle::make('hands_raised')->label('Hands raised'),
                Forms\Components\Select::make('salah_name')->label('Salah')->options(['fajr' => 'Fajr', 'dhuhr' => 'Dhuhr', 'asr' => 'Asr', 'maghrib' => 'Maghrib', 'isha' => 'Isha'])->required(),
                Forms\Components\Toggle::make('private')->label('Private'),
                Forms\Components\Textarea::make('words')->label('Words')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('need_name')->label('Need')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('prayed_on')->label('Date')->date()->sortable(),
                Tables\Columns\IconColumn::make('after_salah')->label('After salah')->boolean(),
                Tables\Columns\IconColumn::make('hands_raised')->label('Hands raised')->boolean(),
                Tables\Columns\TextColumn::make('salah_name')->label('Salah')->badge()->searchable(),
                Tables\Columns\IconColumn::make('private')->label('Private')->boolean(),
                Tables\Columns\TextColumn::make('words')->label('Words')->limit(40)->toggleable(),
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
