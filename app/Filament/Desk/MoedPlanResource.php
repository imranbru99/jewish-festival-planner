<?php

namespace App\Filament\Desk;

use App\Filament\Desk\MoedPlanResource\Pages;
use App\Models\MoedPlan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MoedPlanResource extends Resource
{
    protected static ?string $model = MoedPlan::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';

    protected static ?string $navigationLabel = 'Festivals';

    protected static ?string $modelLabel = 'Jewish Festival Planner';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('festival_name')->label('Festival')->required()->maxLength(180),
                Forms\Components\DatePicker::make('starts_on')->label('Starts'),
                Forms\Components\TextInput::make('candles')->label('Candles')->required()->maxLength(180),
                Forms\Components\TextInput::make('shul_name')->label('Shul')->required()->maxLength(180),
                Forms\Components\TextInput::make('meal')->label('Meal')->required()->maxLength(180),
                Forms\Components\TextInput::make('guests')->label('Guests')->required()->maxLength(180),
                Forms\Components\Toggle::make('ready')->label('Ready'),
                Forms\Components\Textarea::make('plan')->label('Plan')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('festival_name')->label('Festival')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('starts_on')->label('Starts')->date()->sortable(),
                Tables\Columns\TextColumn::make('candles')->label('Candles')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('shul_name')->label('Shul')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('meal')->label('Meal')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('guests')->label('Guests')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('ready')->label('Ready')->boolean(),
                Tables\Columns\TextColumn::make('plan')->label('Plan')->limit(40)->toggleable(),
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
