<?php

namespace App\Filament\Resources\Tasks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TasksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
             TextColumn::make('task_name.Name'),
             TextColumn::make('name'),
             IconColumn::make('status')
                    ->boolean()
            ])
            ->filters([
             Filter::make('status')
                ->query(fn (Builder $query) => $query->where('status', true)),
             SelectFilter::make('status')
                ->options([
                    '1' => 'Active',
                    '2' => 'Passive'
                ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
            ]);
    }
}
