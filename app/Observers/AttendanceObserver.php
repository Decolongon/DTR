<?php

namespace App\Observers;

use App\Models\Attendance;

class AttendanceObserver
{
    /**
     * Handle the Attendance "created" event.
     */
    public function created(Attendance $attendance): void
    {
        $this->updateTrainingHours($attendance);
    }

    /**
     * Handle the Attendance "updated" event.
     */
    public function updated(Attendance $attendance): void
    {
        $this->updateTrainingHours($attendance);
    }

    /**
     * Handle the Attendance "deleted" event.
     */
    public function deleted(Attendance $attendance): void
    {
        //
    }

    /**
     * Handle the Attendance "restored" event.
     */
    public function restored(Attendance $attendance): void
    {
        //
    }

    /**
     * Handle the Attendance "force deleted" event.
     */
    public function forceDeleted(Attendance $attendance): void
    {
        //
    }

    private function updateTrainingHours(Attendance $attendance)
    {
        $training = $attendance->training;

        if ($training) {
            // Calculate total minutes from all attendances
            $totalMinutes = $training->attendances()
                ->whereNotNull('time_in')
                ->whereNotNull('time_out')
                ->get()
                ->sum(function ($att) {
                    $timeIn = \Carbon\Carbon::parse($att->time_in);
                    $timeOut = \Carbon\Carbon::parse($att->time_out);
                    return $timeIn->diffInMinutes($timeOut);
                });

            $completedHours = floor($totalMinutes / 60);
            $remainingHours = max(0, $training->required_hours - $completedHours);

            // Update the training record
            $training->update([
                'completed_hours' => $completedHours,
                'remaining_hours' => $remainingHours,
            ]);
        }
    }
}
