<?php

namespace App\Filament\Resources\Trainings\Pages;

use App\Filament\Resources\Trainings\RelationManagers\AttendancesRelationManager;
use App\Filament\Resources\Trainings\TrainingResource;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ManageRelatedRecords;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Icons\Heroicon;

class ViewTraining extends ViewRecord
{
    protected static string $resource = TrainingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->icon(Heroicon::OutlinedPencilSquare),

            Action::make('attandances')
                ->label('Mng Attandances')
                ->url(function () {
                    // Dynamically get the relation manager index
                    $relationManagers = TrainingResource::getRelations();

                    $relationIndex = array_search(
                        AttendancesRelationManager::class,
                        $relationManagers
                    );

                    return TrainingResource::getUrl('edit', [
                        'record' => $this->getRecord(),
                        'relation' => $relationIndex !== false ? $relationIndex : 0
                    ]);
                })
                ->icon(Heroicon::OutlinedUsers)
                ->color('danger')
        ];
    }

    public function hasCombinedRelationManagerTabsWithContent(): bool
    {
        return true;
    }
}
