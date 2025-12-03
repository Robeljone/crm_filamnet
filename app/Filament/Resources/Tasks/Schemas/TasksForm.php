<?php

namespace App\Filament\Resources\Tasks\Schemas;

use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Select;
use App\Models\Activity;
use Filament\Forms\Components\Repeater;
use Filament\Schemas\Components\Section;

class TasksForm
{
public static function configure(Schema $schema): Schema
{
    return $schema
        ->components([
            Section::make('Create a new Task and Form')
                ->description('Please enter the total number')
                ->schema([
                    TextInput::make('name')->required(),

                    Select::make('task_id')
                        ->label('Activity')
                        ->options(Activity::query()->pluck('name', 'id'))
                        ->searchable(),

                    TextInput::make('number_of_questions')
                        ->numeric()
                        ->label('Number of Questions')
                        ->required()
                        ->reactive()
                        ->afterStateUpdated(function ($state, callable $set) {
                            $items = [];

                            for ($i = 0; $i < (int) $state; $i++) {
                                $items[] = [
                                    'name' => '',
                                    'type' => '',
                                    'options' => '',
                                ];
                            }

                            $set('questions', $items); // 👈 FIXED
                        }),
                ])
                ->columns(3)
                ->columnSpanFull(),

            Repeater::make('questions')
                ->relationship('questions') // 👈 SAVE TO OTHER TABLE
                ->schema([
                    TextInput::make('name')->label('Question')->required(),

                    Select::make('type')
                        ->options([
                            'textarea' => 'Text Area',
                            'number' => 'Number',
                            'date' => 'Date',
                            'select' => 'Drop Down',
                        ]),

                    TextInput::make('options')->label('Drop Down Info'),
                ])
                ->columns(3)
                ->columnSpanFull(),
        ]);
}
}
