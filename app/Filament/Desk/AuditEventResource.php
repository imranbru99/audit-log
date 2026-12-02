<?php

namespace App\Filament\Desk;

use App\Filament\Desk\AuditEventResource\Pages;
use App\Models\AuditEvent;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class AuditEventResource extends Resource
{
    protected static ?string $model = AuditEvent::class;

    protected static ?string $navigationIcon = 'heroicon-o-shield-check';

    protected static ?string $navigationLabel = 'Audit';

    protected static ?string $modelLabel = 'Audit Log';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('actor')->label('Who')->required()->maxLength(180),
                Forms\Components\TextInput::make('what')->label('What')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('at')->label('When'),
                Forms\Components\Textarea::make('change')->label('Change')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('actor')->label('Who')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('what')->label('What')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('at')->label('When')->date()->sortable(),
                Tables\Columns\TextColumn::make('change')->label('Change')->limit(40)->toggleable(),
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
