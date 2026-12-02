<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PingResource\Pages;
use App\Models\Ping;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PingResource extends Resource
{
    protected static ?string $model = Ping::class;

    protected static ?string $navigationIcon = 'heroicon-o-bell';

    protected static ?string $navigationLabel = 'Pings';

    protected static ?string $modelLabel = 'Reminder App';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DateTimePicker::make('when_at')->label('When'),
                Forms\Components\TextInput::make('text')->label('Text')->required()->maxLength(180),
                Forms\Components\Toggle::make('done')->label('Done'),
                Forms\Components\Select::make('repeat')->label('Repeat')->options(['once' => 'Once', 'daily' => 'Daily', 'weekly' => 'Weekly'])->required(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('when_at')->label('When')->date()->sortable(),
                Tables\Columns\TextColumn::make('text')->label('Text')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('done')->label('Done')->boolean(),
                Tables\Columns\TextColumn::make('repeat')->label('Repeat')->badge()->searchable(),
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
