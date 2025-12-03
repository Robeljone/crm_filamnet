<?php

namespace App\Filament\Resources\Activities\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
             TextColumn::make('Name')->searchable(),
              IconColumn::make('Status')
                ->boolean(),
            ])
            ->filters([
            Filter::make('Status')
                ->query(fn (Builder $query) => $query->where('Statsus', true)),
            SelectFilter::make('Status')
                ->options([
                    '1' => 'Active',
                    '2' => 'Passive'
                ]),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
