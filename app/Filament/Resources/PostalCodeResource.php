<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PostalCodeResource\Pages;
use App\Filament\Resources\PostalCodeResource\RelationManagers;
use App\Models\PostalCode;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class PostalCodeResource extends Resource
{
    protected static ?string $model = PostalCode::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make()
                    ->schema([
                        Forms\Components\TextInput::make('code')
                            ->required()
                            ->unique(ignoreRecord: true)
                            ->maxLength(255),
                        Forms\Components\Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'blocked' => 'Blocked',
                                'restricted' => 'Restricted',
                            ])
                            ->required()
                            ->default('active'),
                        Forms\Components\TextInput::make('extra_charge')
                            ->numeric()
                            ->default(0)
                            ->prefix('₹'),
                        Forms\Components\Textarea::make('message')
                            ->maxLength(65535)
                            ->columnSpanFull()
                            ->placeholder('Message to show to the user (optional)'),
                    ])->columns(3),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('code')
                    ->searchable(),
                Tables\Columns\TextColumn::make('status'),
                Tables\Columns\TextColumn::make('extra_charge')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListPostalCodes::route('/'),
            'create' => Pages\CreatePostalCode::route('/create'),
            'edit' => Pages\EditPostalCode::route('/{record}/edit'),
        ];
    }
}
