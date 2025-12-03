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
                Section::make('Create a new Task an form')
    ->description('Please enter the total number ')
    ->schema([
                       TextInput::make('name')
                    ->required(),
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
                        // Set repeater items dynamically based on this input
                        $items = [];
                        for ($i = 0; $i < (int) $state; $i++) {
                            $items[] = [
                                'question' => '',
                                'type' => '',
                                'option' => '',
                            ];
                        }

                        $set('Questions', $items);
                    })
    ])->columns(3)
    ->columnSpanFull(),
                            Repeater::make('Questions')
                    ->schema([
                        TextInput::make('question')->label('Question')->required(),
                                                Select::make('type')
    ->options([
        'textarea' => 'Text Area',
        'number' => 'Number',
        'date' => 'Date',
        'select'=>'Drop Down',
    ]),
                        TextInput::make('option')->label('Drop Down info'),
                    ])
                    ->columns(3)
                    ->columnSpanFull(),
            ]);
    }
}
