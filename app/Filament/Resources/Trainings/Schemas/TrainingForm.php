<?php

namespace App\Filament\Resources\Trainings\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;
use Illuminate\Support\Facades\Auth;

class TrainingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('training_name')
                    ->live(onBlur: true)
                    ->afterStateUpdated(fn (string $state, callable $set) => $set('slug', str()->slug($state)))
                    ->required(),

                TextInput::make('slug')
                    ->disabled()
                    ->dehydrated()
                    ->required(),

                RichEditor::make('training_description')
                    ->columnSpanFull(),

                DatePicker::make('start_date')
                    ->required(),

                DatePicker::make('end_date'),

                TextInput::make('required_hours')
                    ->required()
                    ->numeric(),

                // TextInput::make('completed_hours')
                //     ->required()
                //     ->numeric()
                //     ->default(0),

                // TextInput::make('remaining_hours')
                //     ->numeric()
                //     ->default(0),

                   

            ]);
    }
}
