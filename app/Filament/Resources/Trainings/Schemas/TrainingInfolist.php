<?php

namespace App\Filament\Resources\Trainings\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TrainingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('training_name'),
                TextEntry::make('slug'),
                TextEntry::make('training_description')
                    ->placeholder('-')
                    ->columnSpanFull(),
                TextEntry::make('start_date')
                    ->date(),
                TextEntry::make('end_date')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('required_hours')
                    ->numeric(),
                TextEntry::make('completed_hours')
                    ->numeric(),
                TextEntry::make('remaining_hours')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('user.name')
                    ->label('Created By'),

                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
