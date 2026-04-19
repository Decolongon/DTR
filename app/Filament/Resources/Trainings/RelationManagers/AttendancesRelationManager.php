<?php

namespace App\Filament\Resources\Trainings\RelationManagers;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Actions\AssociateAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\DissociateAction;
use Filament\Actions\DissociateBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Enums\FiltersLayout;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class AttendancesRelationManager extends RelationManager
{
    protected static string $relationship = 'attendances';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('user_id')
                    ->required()
                    ->default(fn() => Auth::id()),
                    // ->disabled()
                    // ->dehydrated()
                    // ->numeric(),
                DatePicker::make('attendance_date')
                    ->required(),
                TimePicker::make('time_in')
                    ->seconds(false),

                TimePicker::make('time_out')
                    ->seconds(false),
            ]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema
            ->components([
                // TextEntry::make('user_id')
                //     ->numeric(),
                TextEntry::make('attendance_date')
                    ->date(),
                TextEntry::make('time_in')
                    ->time()
                    ->placeholder('-'),
                TextEntry::make('time_out')
                    ->time()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('attendance_date')
            ->columns([
                // TextColumn::make('user_id')
                //     ->numeric()
                //     ->sortable(),
                TextColumn::make('attendance_date')
                    ->date()
                    ->sortable(),
                TextColumn::make('time_in')
                    ->time()
                    ->sortable(),
                TextColumn::make('time_out')
                    ->time()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->columnManagerTriggerAction(
                fn(Action $action) => $action
                    // ->button()
                    ->slideOver()
                    ->label('Column Manager'),
            )
            ->modifyQueryUsing(fn(Builder $query) => $query->where('user_id', Auth::id()))
            ->filters([
                Filter::make('attendance_date_range')
                    ->form([
                        DatePicker::make('from_date')
                            ->label('From Date'),
                        DatePicker::make('to_date')
                            ->label('To Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from_date'],
                                fn(Builder $query, $date): Builder => $query->whereDate('attendance_date', '>=', $date),
                            )
                            ->when(
                                $data['to_date'],
                                fn(Builder $query, $date): Builder => $query->whereDate('attendance_date', '<=', $date),
                            );
                    })
                    ->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['from_date'] ?? null) {
                            $indicators['from_date'] = 'From: ' . $data['from_date'];
                        }
                        if ($data['to_date'] ?? null) {
                            $indicators['to_date'] = 'To: ' . $data['to_date'];
                        }
                        return $indicators;
                    }),

                // Filter by specific date
                Filter::make('attendance_date')
                    ->form([
                        DatePicker::make('date')
                            ->label('Attendance Date'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['date'],
                                fn(Builder $query, $date): Builder => $query->whereDate('attendance_date', $date),
                            );
                    })->indicateUsing(function (array $data): array {
                        $indicators = [];
                        if ($data['date'] ?? null) {
                            $indicators['date'] = 'Date: ' . $data['date'];
                        }
                        return $indicators;
                    })


            ])
            ->persistFiltersInSession()
            ->filtersTriggerAction(
                fn(Action $action) => $action
                    //->button()
                    ->slideOver()
                    ->label('Filter'),
            )
            ->deferLoading()
            ->striped()
            ->headerActions([
                Action::make('quickTimeIn')
                    ->label('Time In')
                    ->icon(Heroicon::OutlinedArrowRightOnRectangle)
                    ->color('success')
                    ->action(function () {
                        // Check if already timed in today
                        $now = now('Asia/Manila');

                        $existingAttendance = $this->getOwnerRecord()
                            ->attendances()
                            ->where('user_id', Auth::id())
                            ->whereDate('attendance_date', $now->toDateString())
                            ->first();

                        if ($existingAttendance) {
                            \Filament\Notifications\Notification::make()
                                ->warning()
                                ->title('Already timed in today!')
                                ->body('You have already recorded your time in for today.')
                                ->send();
                            return;
                        }

                        // Create new attendance record
                        $this->getOwnerRecord()->attendances()->create([
                            'user_id' => Auth::id(),
                            'attendance_date' => now()->toDateString(),
                            'time_in' => $now->toTimeString(),
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Time In Recorded')
                            ->body('Your time in has been recorded at ' . $now->format('h:i A'))
                            ->send();
                    }),

                Action::make('quickTimeOut')
                    ->label('Time Out')
                    ->icon(Heroicon::OutlinedArrowLeftOnRectangle)
                    ->color('danger')
                    ->modalHeading('Confirm Time Out')
                    ->modalDescription('Are you sure you want to record your time out? This action cannot be undone.')
                    ->modalSubmitActionLabel('Yes, Time Out')
                    ->modalCancelActionLabel('Cancel')
                    ->visible(function () {
                        // Check if user has timed in today
                        $now = now('Asia/Manila');

                        $attendance = $this->getOwnerRecord()
                            ->attendances()
                            ->where('user_id', Auth::id())
                            ->whereDate('attendance_date', $now->toDateString())
                            ->first();

                        // Only show Time Out button if time in exists AND time out is not yet recorded
                        return $attendance && !$attendance->time_out;
                    })
                    ->action(function () {
                        // Get current time in Philippines timezone
                        $now = now('Asia/Manila');

                        // Find today's attendance record for the logged-in user
                        $attendance = $this->getOwnerRecord()
                            ->attendances()
                            ->where('user_id', Auth::id())
                            ->whereDate('attendance_date', $now->toDateString())
                            ->first();

                        if (!$attendance) {
                            \Filament\Notifications\Notification::make()
                                ->warning()
                                ->title('No time in record found!')
                                ->body('You need to time in first before timing out.')
                                ->send();
                            return;
                        }

                        // Check if already timed out
                        if ($attendance->time_out) {
                            \Filament\Notifications\Notification::make()
                                ->warning()
                                ->title('Already timed out!')
                                ->body('You have already recorded your time out for today.')
                                ->send();
                            return;
                        }

                        // Update the attendance record with time out
                        $attendance->update([
                            'time_out' => $now->toTimeString(),
                        ]);

                        \Filament\Notifications\Notification::make()
                            ->success()
                            ->title('Time Out Recorded')
                            ->body('Your time out has been recorded at ' . $now->format('h:i A'))
                            ->send();
                    }),
                CreateAction::make()
                    ->label('Manual Entry'),
            ])
            ->recordActions([
                ViewAction::make(),

                ActionGroup::make([
                    EditAction::make(),
                    // DissociateAction::make(),
                    DeleteAction::make(),
                ])
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DissociateBulkAction::make(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
